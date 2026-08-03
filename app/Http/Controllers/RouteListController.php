<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

class RouteListController extends Controller
{
    public function __invoke()
    {
        $routes = Route::getRoutes();
        $displayRoutes = [];

        foreach ($routes as $route) {
            $displayRoutes[] = [
                'methods' => $route->methods(),
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'action' => $this->formatAction($route->getAction()),
                'middleware' => $route->gatherMiddleware(),
            ];
        }

        usort($displayRoutes, fn ($a, $b) => $a['uri'] <=> $b['uri']);

        return view('route-list', ['routes' => $displayRoutes]);
    }

    protected function formatAction(array $action): string
    {
        if (isset($action['controller']) && is_string($action['controller'])) {
            $parts = explode('@', $action['controller']);
            return end($parts);
        }

        if (isset($action['uses']) && is_string($action['uses'])) {
            $parts = explode('@', $action['uses']);
            return end($parts);
        }

        if (isset($action['controller']) || isset($action['uses'])) {
            return 'Closure';
        }

        return 'Unknown';
    }
}
