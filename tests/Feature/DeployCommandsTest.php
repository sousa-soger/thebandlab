<?php

namespace Tests\Feature;

use App\Console\Commands\UpdateCommand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Tests\TestCase;

class DeployCommandsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private string $tempRoot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'tbl-deploy-test-' . uniqid('', true);
        File::ensureDirectoryExists($this->tempRoot);
    }

    protected function tearDown(): void
    {
        $tracker = storage_path('framework/deploy-assets.json');
        if (is_file($tracker)) {
            @unlink($tracker);
        }

        if (is_dir($this->tempRoot)) {
            File::deleteDirectory($this->tempRoot);
        }

        parent::tearDown();
    }

    public function test_deploy_command_runs_with_skip_flags_and_public_path_override(): void
    {
        $customPublic = $this->tempRoot . DIRECTORY_SEPARATOR . 'public_html';
        File::ensureDirectoryExists($customPublic);
        $originalPublic = $this->app->publicPath();

        try {
            $this->artisan('deploy', [
                '--no-migrate' => true,
                '--no-build' => true,
                '--no-optimize' => true,
                '--no-storage-link' => true,
                '--no-filament-assets' => true,
                '--seed' => true,
                '--public-path' => $customPublic,
            ])
                ->expectsOutputToContain('Initial deployment tasks completed.')
                ->assertExitCode(0);

            $this->assertSame($customPublic, $this->app->publicPath());
            $this->assertDatabaseHas('labs', ['slug' => 'tbl']);
        } finally {
            $this->app->usePublicPath($originalPublic);
        }
    }

    public function test_update_command_runs_with_skip_flags_and_fresh_cache(): void
    {
        $customPublic = $this->tempRoot . DIRECTORY_SEPARATOR . 'public_html_update';
        File::ensureDirectoryExists($customPublic);
        $originalPublic = $this->app->publicPath();

        try {
            $this->artisan('update', [
                '--no-migrate' => true,
                '--no-build' => true,
                '--no-optimize' => true,
                '--no-down' => true,
                '--no-filament-assets' => true,
                '--no-queue-restart' => true,
                '--fresh-cache' => true,
                '--public-path' => $customPublic,
            ])
                ->expectsOutputToContain('Application update completed.')
                ->assertExitCode(0);
        } finally {
            $this->app->usePublicPath($originalPublic);
        }
    }

    public function test_publish_staged_build_publishes_atomically_and_cleans_obsolete_assets(): void
    {
        $command = $this->app->make(UpdateCommand::class);
        $stageOne = $this->tempRoot . DIRECTORY_SEPARATOR . 'stage-1';
        $stageTwo = $this->tempRoot . DIRECTORY_SEPARATOR . 'stage-2';
        $publicRoot = $this->tempRoot . DIRECTORY_SEPARATOR . 'web';
        File::ensureDirectoryExists($stageOne . DIRECTORY_SEPARATOR . 'assets');
        File::ensureDirectoryExists($stageTwo . DIRECTORY_SEPARATOR . 'assets');
        File::ensureDirectoryExists($publicRoot);

        file_put_contents($stageOne . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'app-111.js', 'console.log(1);');
        file_put_contents($stageOne . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'app-111.css', 'body{}');
        file_put_contents($stageOne . DIRECTORY_SEPARATOR . 'manifest.json', json_encode([
            'resources/js/app.js' => [
                'file' => 'assets/app-111.js',
                'css' => ['assets/app-111.css'],
                'isEntry' => true,
            ],
        ], JSON_THROW_ON_ERROR));

        $countOne = $command->publishStagedBuild($stageOne, $publicRoot);
        $this->assertSame(3, $countOne);
        $this->assertFileExists($publicRoot . '/build/assets/app-111.js');
        $this->assertFileExists($publicRoot . '/build/manifest.json');

        file_put_contents($stageTwo . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'app-222.js', 'console.log(2);');
        file_put_contents($stageTwo . DIRECTORY_SEPARATOR . 'manifest.json', json_encode([
            'resources/js/app.js' => [
                'file' => 'assets/app-222.js',
                'isEntry' => true,
            ],
        ], JSON_THROW_ON_ERROR));

        $countTwo = $command->publishStagedBuild($stageTwo, $publicRoot);
        $this->assertSame(2, $countTwo);
        $this->assertFileExists($publicRoot . '/build/assets/app-222.js');
        $this->assertFileDoesNotExist($publicRoot . '/build/assets/app-111.js');
        $this->assertFileDoesNotExist($publicRoot . '/build/assets/app-111.css');
    }

    public function test_publish_staged_build_rejects_broken_manifest_without_overwriting_existing_manifest(): void
    {
        $command = $this->app->make(UpdateCommand::class);
        $stageValid = $this->tempRoot . DIRECTORY_SEPARATOR . 'stage-valid';
        $stageBroken = $this->tempRoot . DIRECTORY_SEPARATOR . 'stage-broken';
        $publicRoot = $this->tempRoot . DIRECTORY_SEPARATOR . 'web-broken';
        File::ensureDirectoryExists($stageValid . DIRECTORY_SEPARATOR . 'assets');
        File::ensureDirectoryExists($stageBroken);
        File::ensureDirectoryExists($publicRoot);

        file_put_contents($stageValid . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'app.js', 'console.log(1);');
        $validManifest = json_encode([
            'resources/js/app.js' => [
                'file' => 'assets/app.js',
                'isEntry' => true,
            ],
        ], JSON_THROW_ON_ERROR);
        file_put_contents($stageValid . DIRECTORY_SEPARATOR . 'manifest.json', $validManifest);

        $command->publishStagedBuild($stageValid, $publicRoot);

        file_put_contents($stageBroken . DIRECTORY_SEPARATOR . 'manifest.json', json_encode([
            'resources/js/app.js' => [
                'file' => 'assets/missing.js',
                'isEntry' => true,
            ],
        ], JSON_THROW_ON_ERROR));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Missing asset referenced in manifest');

        try {
            $command->publishStagedBuild($stageBroken, $publicRoot);
        } finally {
            $this->assertSame($validManifest, file_get_contents($publicRoot . '/build/manifest.json'));
        }
    }

    public function test_update_command_publishes_from_staged_build_without_running_node(): void
    {
        $stageDir = $this->tempRoot . DIRECTORY_SEPARATOR . 'staged-vite';
        $publicRoot = $this->tempRoot . DIRECTORY_SEPARATOR . 'public_html_staged';
        File::ensureDirectoryExists($stageDir . DIRECTORY_SEPARATOR . 'assets');
        File::ensureDirectoryExists($publicRoot);

        file_put_contents($stageDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'app-333.js', 'console.log(3);');
        file_put_contents($stageDir . DIRECTORY_SEPARATOR . 'manifest.json', json_encode([
            'resources/js/app.js' => [
                'file' => 'assets/app-333.js',
                'isEntry' => true,
            ],
        ], JSON_THROW_ON_ERROR));

        $originalPublic = $this->app->publicPath();

        try {
            $this->artisan('update', [
                '--staged-build' => $stageDir,
                '--no-migrate' => true,
                '--no-optimize' => true,
                '--no-down' => true,
                '--no-filament-assets' => true,
                '--no-queue-restart' => true,
                '--public-path' => $publicRoot,
            ])
                ->expectsOutputToContain('2 frontend assets verified.')
                ->expectsOutputToContain('Application update completed.')
                ->assertExitCode(0);

            $this->assertFileExists($publicRoot . '/build/assets/app-333.js');
            $this->assertFileExists($publicRoot . '/build/manifest.json');
        } finally {
            $this->app->usePublicPath($originalPublic);
        }
    }

    public function test_publish_staged_build_supports_build_symlink_inside_base_path_and_rejects_external_symlink(): void
    {
        $command = $this->app->make(UpdateCommand::class);
        $stageDir = $this->tempRoot . DIRECTORY_SEPARATOR . 'stage-symlink';
        File::ensureDirectoryExists($stageDir . DIRECTORY_SEPARATOR . 'assets');
        file_put_contents($stageDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'app-444.js', 'console.log(4);');
        file_put_contents($stageDir . DIRECTORY_SEPARATOR . 'manifest.json', json_encode([
            'resources/js/app.js' => [
                'file' => 'assets/app-444.js',
                'isEntry' => true,
            ],
        ], JSON_THROW_ON_ERROR));

        $internalTarget = storage_path('framework/test-build-target-' . uniqid('', true));
        $externalTarget = $this->tempRoot . DIRECTORY_SEPARATOR . 'outside-target';
        $publicWithInternalLink = $this->tempRoot . DIRECTORY_SEPARATOR . 'web-internal-link';
        $publicWithExternalLink = $this->tempRoot . DIRECTORY_SEPARATOR . 'web-external-link';
        File::ensureDirectoryExists($internalTarget);
        File::ensureDirectoryExists($externalTarget);
        File::ensureDirectoryExists($publicWithInternalLink);
        File::ensureDirectoryExists($publicWithExternalLink);

        try {
            $internalLink = $publicWithInternalLink . DIRECTORY_SEPARATOR . 'build';
            $externalLink = $publicWithExternalLink . DIRECTORY_SEPARATOR . 'build';

            if (! @symlink($internalTarget, $internalLink) || ! @symlink($externalTarget, $externalLink)) {
                $this->markTestSkipped('Symlink creation requires elevated privileges on this Windows host.');
            }

            $count = $command->publishStagedBuild($stageDir, $publicWithInternalLink);
            $this->assertSame(2, $count);
            $this->assertFileExists($internalTarget . '/assets/app-444.js');

            $this->expectException(RuntimeException::class);
            $this->expectExceptionMessage('Unexpected symbolic link at build directory');
            $command->publishStagedBuild($stageDir, $publicWithExternalLink);
        } finally {
            @unlink($publicWithInternalLink . DIRECTORY_SEPARATOR . 'build');
            @unlink($publicWithExternalLink . DIRECTORY_SEPARATOR . 'build');
            if (is_dir($internalTarget)) {
                File::deleteDirectory($internalTarget);
            }
        }
    }
}
