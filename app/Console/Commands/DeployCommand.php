<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\RunsDeploymentSteps;
use Illuminate\Console\Command;

class DeployCommand extends Command
{
    use RunsDeploymentSteps;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deploy
        {--no-migrate : Skip running database migrations}
        {--no-build : Skip installing Node dependencies and building frontend assets}
        {--no-optimize : Skip caching config, routes, views, and Filament components}
        {--no-storage-link : Skip creating the public storage symlink}
        {--no-key : Skip generating APP_KEY when empty}
        {--seed : Run database seeders after migrating}
        {--no-filament-assets : Skip publishing Filament assets}
        {--staged-build= : Publish an already-built Vite output directory without spawning Node/npm/pnpm}
        {--public-path= : Override the public webroot directory}
        {--node-bin= : Prepend a Node.js binary directory to PATH for frontend builds}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run initial deployment tasks for the application';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $publicPath = $this->applyPublicPathOverride();

        if (! is_file(base_path('.env'))) {
            $this->error('Missing .env file in application root. Create .env before running php artisan deploy.');

            return self::FAILURE;
        }

        if (empty(config('app.key')) && ! $this->option('no-key')) {
            if (! $this->runArtisanStep('Generating application key', 'key:generate', ['--force' => true])) {
                return self::FAILURE;
            }
        }

        if (! $this->option('no-storage-link')) {
            $storageLink = $publicPath . DIRECTORY_SEPARATOR . 'storage';
            if (! file_exists($storageLink) && ! is_link($storageLink)) {
                if (! $this->runArtisanStep('Creating storage symlink', 'storage:link')) {
                    return self::FAILURE;
                }
            } else {
                $this->line('==> Storage symlink already exists, skipping');
            }
        }

        if (! $this->option('no-filament-assets')) {
            if (! $this->runArtisanStep('Publishing Filament assets', 'filament:assets')) {
                return self::FAILURE;
            }
        }

        $stagedBuild = $this->option('staged-build');
        if (is_string($stagedBuild) && trim($stagedBuild) !== '') {
            if (! $this->publishFrontendFromStage(trim($stagedBuild), $publicPath)) {
                return self::FAILURE;
            }
        } elseif (! $this->option('no-build')) {
            $nodeBin = is_string($this->option('node-bin')) ? $this->option('node-bin') : null;
            if (! $this->buildFrontendAssets($publicPath, $nodeBin)) {
                return self::FAILURE;
            }
        }

        if (! $this->runArtisanStep('Clearing bootstrap caches', 'optimize:clear')) {
            return self::FAILURE;
        }

        if (! $this->runArtisanStep('Clearing Filament caches', 'filament:optimize-clear')) {
            return self::FAILURE;
        }

        if (! $this->option('no-migrate')) {
            if (! $this->runArtisanStep('Running database migrations', 'migrate', ['--force' => true, '--no-interaction' => true])) {
                return self::FAILURE;
            }
        }

        if ($this->option('seed')) {
            if (! $this->runArtisanStep('Seeding database', 'db:seed', ['--force' => true, '--no-interaction' => true])) {
                return self::FAILURE;
            }
        }

        $this->resetPermissionCacheSafely();

        if (! $this->option('no-optimize')) {
            if (! $this->runArtisanStep('Caching Laravel config, routes, and views', 'optimize')) {
                return self::FAILURE;
            }

            if (! $this->runArtisanStep('Caching Filament components and icons', 'filament:optimize')) {
                return self::FAILURE;
            }
        }

        if ($this->laravel->isDownForMaintenance()) {
            if (! $this->runArtisanStep('Leaving maintenance mode', 'up')) {
                return self::FAILURE;
            }
        }

        $this->info('Initial deployment tasks completed.');

        return self::SUCCESS;
    }
}
