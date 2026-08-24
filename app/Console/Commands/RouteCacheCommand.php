<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class RouteCacheCommand extends Command
{
    protected $signature = 'route:cache-custom';

    protected $description = 'Clear, cache and verify Laravel routes';

    public function handle(): int
    {
        $this->info('==========================================');
        $this->info('       CUSTOM ROUTE CACHE MANAGER');
        $this->info('==========================================');
        $this->newLine();

        /*
        |--------------------------------------------------------------------------
        | Current cache status
        |--------------------------------------------------------------------------
        */

        $cachedRoutes = $this->getCachedRouteFiles();

        if (!empty($cachedRoutes)) {
            $this->info('Route cache status: ACTIVE');

            foreach ($cachedRoutes as $file) {
                $this->line(
                    'Cache file: ' . $file
                );

                $this->line(
                    'Size: ' . File::size($file) . ' bytes'
                );
            }
        } else {
            $this->warn('Route cache status: NOT CACHED');
        }

        $this->newLine();

        /*
        |--------------------------------------------------------------------------
        | Clear existing cache
        |--------------------------------------------------------------------------
        */

        $this->info('Clearing existing route cache...');

        $clearExitCode = Artisan::call('route:clear');

        $clearOutput = trim(Artisan::output());

        if ($clearOutput !== '') {
            $this->line($clearOutput);
        }

        if ($clearExitCode !== Command::SUCCESS) {
            $this->error('Failed to clear route cache.');

            return self::FAILURE;
        }

        $this->newLine();

        /*
        |--------------------------------------------------------------------------
        | Cache routes
        |--------------------------------------------------------------------------
        */

        $this->info('Creating route cache...');

        $cacheExitCode = Artisan::call('route:cache');

        $cacheOutput = trim(Artisan::output());

        if ($cacheOutput !== '') {
            $this->line($cacheOutput);
        }

        if ($cacheExitCode !== Command::SUCCESS) {
            $this->error('Failed to create route cache.');

            return self::FAILURE;
        }

        $this->newLine();

        /*
        |--------------------------------------------------------------------------
        | Verify
        |--------------------------------------------------------------------------
        */

        $cachedRoutes = $this->getCachedRouteFiles();

        if (!empty($cachedRoutes)) {
            $this->info('Route cache created successfully.');

            foreach ($cachedRoutes as $file) {
                $this->line(
                    'Cache file: ' . $file
                );

                $this->line(
                    'Size: ' . File::size($file) . ' bytes'
                );
            }
        } else {
            $this->error(
                'Route cache file was not found after caching.'
            );

            return self::FAILURE;
        }

        $this->newLine();

        /*
        |--------------------------------------------------------------------------
        | Route verification
        |--------------------------------------------------------------------------
        */

        $this->info('Verifying registered routes...');

        $listExitCode = Artisan::call('route:list');

        if ($listExitCode !== Command::SUCCESS) {
            $this->error('Route verification failed.');

            return self::FAILURE;
        }

        $listOutput = Artisan::output();

        $lines = explode(
            PHP_EOL,
            trim($listOutput)
        );

        $routeCount = 0;

        foreach ($lines as $line) {
            if (
                preg_match(
                    '/^\s*(GET|POST|PUT|PATCH|DELETE|OPTIONS|HEAD)(\||\s+)/',
                    $line
                )
            ) {
                $routeCount++;
            }
        }

        $this->info(
            "Verification complete: {$routeCount} routes detected."
        );

        $this->newLine();

        $this->info(
            'Route cache operation completed successfully.'
        );

        return self::SUCCESS;
    }

    /**
     * Find Laravel route cache files.
     */
    protected function getCachedRouteFiles(): array
    {
        return File::glob(
            base_path('bootstrap/cache/routes-*.php')
        );
    }
}
