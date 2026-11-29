<?php

namespace App\Console\Commands\Concerns;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Throwable;

trait RunsDeploymentSteps
{
    /**
     * Apply the --public-path option if provided and ensure the webroot is writable.
     */
    protected function applyPublicPathOverride(): string
    {
        $override = $this->option('public-path');

        if (is_string($override) && trim($override) !== '') {
            $resolved = rtrim(trim($override), '/\\');
            $this->laravel->usePublicPath($resolved);
        }

        $publicPath = $this->laravel->publicPath();

        if (is_link($publicPath)) {
            throw new RuntimeException("Public path cannot be a symbolic link: {$publicPath}");
        }

        if (! is_dir($publicPath) && ! @mkdir($publicPath, 0755, true) && ! is_dir($publicPath)) {
            throw new RuntimeException("Could not create public directory: {$publicPath}");
        }

        if (! is_writable($publicPath)) {
            throw new RuntimeException("Public directory is not writable: {$publicPath}");
        }

        return $publicPath;
    }

    /**
     * Run a child Artisan command with a visible step header.
     */
    protected function runArtisanStep(string $label, string $command, array $arguments = []): bool
    {
        $this->info("==> {$label}");

        try {
            $exitCode = $this->call($command, $arguments);
        } catch (Throwable $exception) {
            $this->error("Step failed ({$command}): {$exception->getMessage()}");

            return false;
        }

        if ($exitCode !== SymfonyCommand::SUCCESS) {
            $this->error("Step failed ({$command}) with exit code {$exitCode}.");

            return false;
        }

        return true;
    }

    /**
     * Safely reset Spatie Permission caches without failing on uninitialized databases.
     */
    protected function resetPermissionCacheSafely(): void
    {
        $this->info('==> Resetting permission cache');

        try {
            $this->call('permission:cache-reset');
        } catch (Throwable $exception) {
            $this->warn("Skipping permission cache reset: {$exception->getMessage()}");
        }
    }

    /**
     * Publish an already-built frontend staging directory atomically into <publicPath>/build.
     */
    protected function publishFrontendFromStage(string $stageDir, string $publicPath): bool
    {
        $this->info('==> Publishing staged frontend assets atomically');

        try {
            $publishedCount = $this->publishStagedBuild($stageDir, $publicPath);
            $this->line("{$publishedCount} frontend assets verified.");

            return true;
        } catch (Throwable $exception) {
            $this->error("Frontend asset publication failed: {$exception->getMessage()}");

            return false;
        }
    }

    /**
     * Install Node dependencies, build Vite assets into staging, and publish them atomically.
     */
    protected function buildFrontendAssets(string $publicPath, ?string $nodeBin = null): bool
    {
        if (! function_exists('proc_open')) {
            $this->error("PHP's proc_open() is disabled on this host, so Artisan cannot spawn Node.js/pnpm directly. Build assets via TBL Deployer (--staged-build=<dir>) or pass --no-build to skip.");

            return false;
        }

        $this->info('==> Checking Node.js and package manager tooling');

        $env = $this->buildProcessEnvironment($nodeBin);

        $nodeCheck = $this->runExternalProcess(['node', '--version'], $env);
        if (! $nodeCheck['ok']) {
            $this->error('Node.js is not available in PATH.');

            return false;
        }

        $nodeVersion = trim($nodeCheck['output']);
        if (! $this->isSupportedNodeVersion($nodeVersion)) {
            $this->error("Vite requires Node 20.19+ or 22.12+ (found {$nodeVersion}).");

            return false;
        }

        $pnpmCheck = $this->runExternalProcess(['pnpm', '--version'], $env);
        $usePnpm = $pnpmCheck['ok'];

        if (! $usePnpm) {
            $npmCheck = $this->runExternalProcess(['npm', '--version'], $env);
            if (! $npmCheck['ok']) {
                $this->error('Neither pnpm nor npm is available in PATH.');

                return false;
            }
        }

        if ($usePnpm) {
            $this->info('==> Installing frontend dependencies (pnpm install)');
            $installResult = $this->runExternalProcess(
                ['pnpm', 'install', '--frozen-lockfile', '--prod=false'],
                array_merge($env, ['CI' => 'true']),
            );
        } else {
            $this->info('==> Installing frontend dependencies (npm install)');
            $installResult = $this->runExternalProcess(
                ['npm', 'install', '--no-audit', '--no-fund'],
                array_merge($env, ['CI' => 'true']),
            );
        }

        if (! $installResult['ok']) {
            $this->error('Frontend dependency installation failed.');

            return false;
        }

        $stageDir = storage_path('framework/deploy-build-' . Str::uuid());
        if (! @mkdir($stageDir, 0755, true) && ! is_dir($stageDir)) {
            $this->error("Failed to create frontend staging directory: {$stageDir}");

            return false;
        }

        try {
            $this->info('==> Building frontend assets (vite build)');
            $buildCommand = $usePnpm
                ? ['pnpm', 'exec', 'vite', 'build', '--outDir', $stageDir, '--emptyOutDir']
                : ['npx', 'vite', 'build', '--outDir', $stageDir, '--emptyOutDir'];

            $buildResult = $this->runExternalProcess($buildCommand, $env);
            if (! $buildResult['ok']) {
                $this->error('Frontend build failed.');

                return false;
            }

            return $this->publishFrontendFromStage($stageDir, $publicPath);
        } catch (Throwable $exception) {
            $this->error("Frontend asset publication failed: {$exception->getMessage()}");

            return false;
        } finally {
            $this->deleteDirectoryRecursively($stageDir);
        }
    }

    /**
     * Validate a staged Vite build output and atomically publish it to <publicPath>/build.
     */
    public function publishStagedBuild(string $stageDir, string $publicPath): int
    {
        if (! is_dir($stageDir) || is_link($stageDir)) {
            throw new RuntimeException("Invalid staging build directory: {$stageDir}");
        }

        $files = $this->collectStagedFiles($stageDir);
        $fileSet = array_flip($files);

        $manifestRelPath = match (true) {
            isset($fileSet['manifest.json']) => 'manifest.json',
            isset($fileSet['.vite/manifest.json']) => '.vite/manifest.json',
            default => throw new RuntimeException('Missing Vite manifest.json in build output.'),
        };

        $manifestFullPath = $stageDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $manifestRelPath);
        $manifestRaw = file_get_contents($manifestFullPath);
        if ($manifestRaw === false) {
            throw new RuntimeException("Unable to read {$manifestRelPath}.");
        }

        $manifest = json_decode($manifestRaw, true);
        if (! is_array($manifest) || $manifest === []) {
            throw new RuntimeException("Invalid Vite {$manifestRelPath}.");
        }

        $hasEntry = false;
        foreach ($manifest as $entry) {
            if (! is_array($entry)) {
                throw new RuntimeException("Malformed entry in {$manifestRelPath}.");
            }

            if (! empty($entry['isEntry'])) {
                $hasEntry = true;
            }

            $references = array_merge(
                isset($entry['file']) ? [(string) $entry['file']] : [],
                array_map('strval', $entry['css'] ?? []),
                array_map('strval', $entry['assets'] ?? []),
            );
            foreach ($references as $ref) {
                if (! isset($fileSet[$ref])) {
                    throw new RuntimeException("Missing asset referenced in manifest: {$ref}");
                }
            }

            $imports = array_merge(
                array_map('strval', $entry['imports'] ?? []),
                array_map('strval', $entry['dynamicImports'] ?? []),
            );
            foreach ($imports as $importKey) {
                if (! array_key_exists($importKey, $manifest)) {
                    throw new RuntimeException("Missing manifest import entry: {$importKey}");
                }
            }
        }

        if (! $hasEntry) {
            throw new RuntimeException('Missing Vite entry point in manifest.');
        }

        $buildRoot = $this->resolveBuildRoot($publicPath);

        // Always publish manifest.json last so clients never see a manifest before its assets exist.
        usort($files, static fn (string $a, string $b): int => ($a === $manifestRelPath ? 1 : 0) <=> ($b === $manifestRelPath ? 1 : 0));

        foreach ($files as $relPath) {
            $source = $stageDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);
            $destination = $this->resolveSafeDestination($buildRoot, $relPath);

            $sourceHash = hash_file('sha256', $source);
            if ($sourceHash === false) {
                throw new RuntimeException("Unable to hash staged asset: {$relPath}");
            }

            if (is_file($destination) && hash_file('sha256', $destination) === $sourceHash) {
                continue;
            }

            $this->ensureDirectorySafe(dirname($destination));
            $tempFile = $destination . '.' . Str::uuid() . '.tmp';

            if (! @copy($source, $tempFile)) {
                @unlink($tempFile);
                throw new RuntimeException("Failed to copy asset to {$destination}");
            }

            @chmod($tempFile, 0644);
            if (! @rename($tempFile, $destination)) {
                @unlink($tempFile);
                throw new RuntimeException("Failed to move staged asset into place: {$destination}");
            }
        }

        $trackerPath = $this->assetTrackerPath();
        $previousAssets = $this->readTrackedAssets($trackerPath);

        foreach ($previousAssets as $oldRelPath) {
            if (isset($fileSet[$oldRelPath])) {
                continue;
            }

            $oldTarget = $this->resolveSafeDestination($buildRoot, $oldRelPath);
            if (is_file($oldTarget)) {
                @unlink($oldTarget);
                $this->pruneEmptyDirectories(dirname($oldTarget), $buildRoot);
            }
        }

        $this->writeTrackedAssets($trackerPath, $files);

        return count($files);
    }

    /**
     * Build environment variables with an optional Node.js binary directory prepended to PATH.
     *
     * @return array<string, string>
     */
    protected function buildProcessEnvironment(?string $nodeBin = null): array
    {
        $env = [];

        if (is_string($nodeBin) && trim($nodeBin) !== '') {
            $currentPath = getenv('PATH');
            $env['PATH'] = rtrim(trim($nodeBin), '/\\') . ($currentPath ? PATH_SEPARATOR . $currentPath : '');
        }

        return $env;
    }

    /**
     * Execute an external command and stream its stdout/stderr to the Artisan console.
     *
     * @param  list<string>  $command
     * @param  array<string, string>  $env
     * @return array{ok: bool, output: string}
     */
    protected function runExternalProcess(array $command, array $env = []): array
    {
        $buffer = '';

        $result = Process::path(base_path())
            ->env($env)
            ->forever()
            ->run($command, function (string $type, string $chunk) use (&$buffer): void {
                $buffer .= $chunk;
                $this->output->write($chunk);
            });

        return [
            'ok' => $result->successful(),
            'output' => $buffer,
        ];
    }

    protected function isSupportedNodeVersion(string $versionOutput): bool
    {
        if (! preg_match('/v?(\d+)\.(\d+)/', $versionOutput, $matches)) {
            return false;
        }

        $major = (int) $matches[1];
        $minor = (int) $matches[2];

        return ($major === 20 && $minor >= 19)
            || ($major === 22 && $minor >= 12)
            || $major > 22;
    }

    /**
     * @return list<string>
     */
    protected function collectStagedFiles(string $stageDir): array
    {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($stageDir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST,
        );

        foreach ($iterator as $item) {
            /** @var \SplFileInfo $item */
            $fullPath = $item->getPathname();
            if ($item->isLink() || is_link($fullPath)) {
                throw new RuntimeException("Unexpected symlink in staged build: {$fullPath}");
            }

            if ($item->isDir()) {
                continue;
            }

            if (! $item->isFile()) {
                throw new RuntimeException("Unsupported staged build entry: {$fullPath}");
            }

            $relative = str_replace('\\', '/', substr($fullPath, strlen($stageDir) + 1));
            $this->assertSafeRelativePath($relative);
            $files[] = $relative;
        }

        sort($files);

        return $files;
    }

    protected function assertSafeRelativePath(string $relative): void
    {
        $parts = explode('/', $relative);
        foreach ($parts as $part) {
            if ($part === '' || $part === '.' || $part === '..' || preg_match('/[\\\\:\x00-\x1f]/', $part)) {
                throw new RuntimeException("Invalid staged asset path: {$relative}");
            }
        }
    }

    protected function resolveSafeDestination(string $buildRoot, string $relative): string
    {
        $this->assertSafeRelativePath($relative);
        $current = $buildRoot;

        foreach (explode('/', $relative) as $part) {
            $current .= DIRECTORY_SEPARATOR . $part;
            if (is_link($current)) {
                throw new RuntimeException("Unexpected symbolic link in build directory: {$current}");
            }
        }

        return $current;
    }

    protected function resolveBuildRoot(string $publicPath): string
    {
        $buildRoot = $publicPath . DIRECTORY_SEPARATOR . 'build';

        if (! is_link($buildRoot)) {
            $this->ensureDirectorySafe($buildRoot);

            return $buildRoot;
        }

        $resolved = realpath($buildRoot);
        if ($resolved === false || ! is_dir($resolved)) {
            throw new RuntimeException("Unexpected symbolic link at build directory: {$buildRoot}");
        }

        $allowedBases = array_filter([realpath(base_path()), realpath($publicPath)], 'is_string');
        $normalizedTarget = str_replace('\\', '/', rtrim($resolved, '/\\'));
        $isAllowed = false;

        foreach ($allowedBases as $allowedBase) {
            $normalizedBase = str_replace('\\', '/', rtrim($allowedBase, '/\\'));
            if ($normalizedTarget === $normalizedBase || str_starts_with($normalizedTarget, $normalizedBase . '/')) {
                $isAllowed = true;
                break;
            }
        }

        if (! $isAllowed) {
            throw new RuntimeException("Unexpected symbolic link at build directory: {$buildRoot}");
        }

        return $resolved;
    }

    protected function ensureDirectorySafe(string $directory): void
    {
        if (is_link($directory)) {
            throw new RuntimeException("Unexpected symbolic link at directory: {$directory}");
        }

        if (! is_dir($directory) && ! @mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException("Could not create directory: {$directory}");
        }
    }

    protected function assetTrackerPath(): string
    {
        return storage_path('framework/deploy-assets.json');
    }

    /**
     * @return list<string>
     */
    protected function readTrackedAssets(string $trackerPath): array
    {
        if (! is_file($trackerPath)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($trackerPath), true);
        if (! is_array($decoded) || ! isset($decoded['assets']) || ! is_array($decoded['assets'])) {
            return [];
        }

        return array_values(array_filter($decoded['assets'], 'is_string'));
    }

    /**
     * @param  list<string>  $assets
     */
    protected function writeTrackedAssets(string $trackerPath, array $assets): void
    {
        $this->ensureDirectorySafe(dirname($trackerPath));
        $tempFile = $trackerPath . '.' . Str::uuid() . '.tmp';
        $payload = json_encode(['assets' => array_values($assets)], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);

        if (@file_put_contents($tempFile, $payload) === false) {
            @unlink($tempFile);
            throw new RuntimeException("Unable to write asset tracker: {$trackerPath}");
        }

        if (! @rename($tempFile, $trackerPath)) {
            @unlink($tempFile);
            throw new RuntimeException("Unable to update asset tracker: {$trackerPath}");
        }
    }

    protected function pruneEmptyDirectories(string $directory, string $stopAt): void
    {
        $normalizedStop = rtrim($stopAt, '/\\');

        while (rtrim($directory, '/\\') !== $normalizedStop && is_dir($directory)) {
            $entries = @scandir($directory);
            if (! is_array($entries) || count($entries) > 2) {
                break;
            }

            if (! @rmdir($directory)) {
                break;
            }

            $directory = dirname($directory);
        }
    }

    protected function deleteDirectoryRecursively(string $directory): void
    {
        if (! is_dir($directory)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($iterator as $item) {
            /** @var \SplFileInfo $item */
            if ($item->isDir() && ! $item->isLink()) {
                @rmdir($item->getPathname());
            } else {
                @unlink($item->getPathname());
            }
        }

        @rmdir($directory);
    }
}
