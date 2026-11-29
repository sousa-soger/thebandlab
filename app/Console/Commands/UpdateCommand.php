<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\RunsDeploymentSteps;
use Illuminate\Console\Command;

class UpdateCommand extends Command
{
    use RunsDeploymentSteps;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update
        {--no-migrate : Skip running database migrations}
        {--no-build : Skip installing Node dependencies and building frontend assets}
        {--no-optimize : Skip caching config, routes, views, and Filament components}
        {--no-down : Do not put the application into maintenance mode}
        {--seed : Run database seeders after migrating}
        {--fresh-cache : Clear all application and Filament caches before rebuilding}
        {--no-queue-restart : Skip restarting queue workers}
        {--no-filament-assets : Skip refreshing Filament assets}
        {--staged-build= : Publish an already-built Vite output directory without spawning Node/npm/pnpm}
        {--public-path= : Override the public webroot directory}
        {--node-bin= : Prepend a Node.js binary directory to PATH for frontend builds}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run post-sync update tasks for an existing deployment';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $publicPath = $this->applyPublicPathOverride();

        if (! $this->option('no-down') && ! $this->laravel->isDownForMaintenance()) {
            if (! $this->runArtisanStep('Entering maintenance mode', 'down', ['--retry' => 60])) {
                return self::FAILURE;
            }
        }

        if (! $this->option('no-filament-assets')) {
            if (! $this->runArtisanStep('Refreshing Filament assets', 'filament:assets')) {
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

        if ($this->option('fresh-cache')) {
            if (! $this->runArtisanStep('Clearing all Laravel caches', 'optimize:clear')) {
                return self::FAILURE;
            }

            if (! $this->runArtisanStep('Clearing Filament caches', 'filament:optimize-clear')) {
                return self::FAILURE;
            }
        } else {
            if (! $this->runArtisanStep('Clearing config cache', 'config:clear')) {
                return self::FAILURE;
            }

            if (! $this->runArtisanStep('Clearing route cache', 'route:clear')) {
                return self::FAILURE;
            }

            if (! $this->runArtisanStep('Clearing view cache', 'view:clear')) {
                return self::FAILURE;
            }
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

        if (! $this->option('no-queue-restart')) {
            if (! $this->runArtisanStep('Restarting queue workers', 'queue:restart')) {
                return self::FAILURE;
            }
        }

        if (! $this->option('no-down') && $this->laravel->isDownForMaintenance()) {
            if (! $this->runArtisanStep('Leaving maintenance mode', 'up')) {
                return self::FAILURE;
            }
        }

        $this->info('Application update completed.');

        return self::SUCCESS;
    }
}
