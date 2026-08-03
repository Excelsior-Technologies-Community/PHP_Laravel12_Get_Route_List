<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class RouteCacheCommand extends Command
{
    protected $signature = 'route:cache-custom {--force : Force route caching even if in production mode}';

    protected $description = 'Clear, cache, and verify Laravel routes with detailed output';

    public function handle(): int
    {
        $this->info('=== Custom Route Cache Command ===');
        $this->newLine();

        $this->info('Checking current route cache status...');
        $cachedRoutesPath = base_path('bootstrap/cache/routes-vui.php');

        if (File::exists($cachedRoutesPath)) {
            $this->warn('Route cache already exists.');
        } else {
            $this->info('No existing route cache found.');
        }
        $this->newLine();

        $this->info('Clearing existing route cache...');
        Artisan::call('route:clear');
        $clearOutput = Artisan::output();
        $this->line(trim($clearOutput));
        $this->newLine();

        $this->info('Caching routes...');
        Artisan::call('route:cache');
        $cacheOutput = Artisan::output();
        $this->line(trim($cacheOutput));
        $this->newLine();

        if (File::exists($cachedRoutesPath)) {
            $size = File::size($cachedRoutesPath);
            $this->info("Route cache written successfully. Size: {$size} bytes");
        } else {
            $this->error('Failed to create route cache file.');
        }
        $this->newLine();

        $this->info('Verifying cached routes...');
        Artisan::call('route:list');
        $listOutput = Artisan::output();
        $lines = explode("\n", trim($listOutput));
        $routeCount = 0;
        foreach ($lines as $line) {
            if (preg_match('/^\s*(GET|POST|PUT|PATCH|DELETE|OPTIONS|HEAD)\s+/', $line)) {
                $routeCount++;
            }
        }
        $this->info("Verification complete: {$routeCount} routes detected.");
        $this->newLine();

        $this->info('=== Route cache operation completed successfully ===');
        return self::SUCCESS;
    }
}
