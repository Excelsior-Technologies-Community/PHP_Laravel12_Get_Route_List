<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Route;

class HealthCheckController extends Controller
{
    public function __invoke()
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'queue' => $this->checkQueue(),
            'routes' => $this->checkRoutes(),
        ];

        $healthy = collect($checks)->every(fn ($check) => $check['healthy']);

        return response()->json([
            'status' => $healthy ? 'ok' : 'error',
            'timestamp' => now()->toIso8601String(),
            'checks' => $checks,
        ], $healthy ? 200 : 503);
    }

    protected function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();
            return ['healthy' => true, 'message' => 'Database connection is working.'];
        } catch (\Exception $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }

    protected function checkCache(): array
    {
        try {
            $key = 'health-check-' . now()->timestamp;
            Cache::put($key, 'test', 60);
            $value = Cache::get($key);
            Cache::forget($key);
            return ['healthy' => $value === 'test', 'message' => $value === 'test' ? 'Cache is working.' : 'Cache write/read failed.'];
        } catch (\Exception $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }

    protected function checkQueue(): array
    {
        try {
            Queue::size('');
            return ['healthy' => true, 'message' => 'Queue connection is available.'];
        } catch (\Exception $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }

    protected function checkRoutes(): array
    {
        $count = count(Route::getRoutes());
        return ['healthy' => true, 'message' => "{$count} routes registered."];
    }
}
