<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class RouteListController extends Controller
{
    /**
     * Display all application routes with
     * statistics, advanced filtering and
     * route health analysis.
     */
    public function index(Request $request)
    {
        $allRoutes = $this->getFormattedRoutes();

        /*
        |--------------------------------------------------------------------------
        | Route Health Analysis
        |--------------------------------------------------------------------------
        */

        $duplicateRouteNames = collect($allRoutes)
            ->filter(fn ($route) => !empty($route['name']))
            ->groupBy('name')
            ->filter(fn ($routes) => $routes->count() > 1)
            ->map(fn ($routes) => $routes->count())
            ->toArray();

        $duplicateRouteUris = collect($allRoutes)
            ->groupBy(function ($route) {
                return implode('|', $route['methods']) . '|' . $route['uri'];
            })
            ->filter(fn ($routes) => $routes->count() > 1)
            ->map(fn ($routes) => $routes->count())
            ->toArray();

        $unnamedControllerRoutes = collect($allRoutes)
            ->filter(function ($route) {
                return !$route['is_closure']
                    && empty($route['name']);
            })
            ->count();

        $routesWithoutMiddleware = collect($allRoutes)
            ->filter(fn ($route) => empty($route['middleware']))
            ->count();

        $routeHealthIssues = count($duplicateRouteNames)
            + count($duplicateRouteUris);

        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $statistics = [
            'total' => count($allRoutes),

            'get' => $this->countRoutesByMethod(
                $allRoutes,
                'GET'
            ),

            'post' => $this->countRoutesByMethod(
                $allRoutes,
                'POST'
            ),

            'put_patch' => $this->countRoutesByMethods(
                $allRoutes,
                ['PUT', 'PATCH']
            ),

            'delete' => $this->countRoutesByMethod(
                $allRoutes,
                'DELETE'
            ),

            'middleware' => collect($allRoutes)
                ->filter(fn ($route) => !empty($route['middleware']))
                ->count(),

            'named' => collect($allRoutes)
                ->filter(fn ($route) => !empty($route['name']))
                ->count(),

            'closure' => collect($allRoutes)
                ->filter(fn ($route) => $route['is_closure'])
                ->count(),

            'unnamed_controller' => $unnamedControllerRoutes,

            'without_middleware' => $routesWithoutMiddleware,

            'duplicate_names' => count($duplicateRouteNames),

            'duplicate_uris' => count($duplicateRouteUris),

            'health_issues' => $routeHealthIssues,
        ];

        /*
        |--------------------------------------------------------------------------
        | Search Filter
        |--------------------------------------------------------------------------
        */

        $search = trim(
            (string) $request->query('search')
        );

        if ($search !== '') {
            $searchLower = strtolower($search);

            $allRoutes = array_filter(
                $allRoutes,
                function ($route) use ($searchLower) {
                    return str_contains(
                        strtolower($route['uri']),
                        $searchLower
                    )
                        || str_contains(
                            strtolower($route['name'] ?? ''),
                            $searchLower
                        )
                        || str_contains(
                            strtolower($route['action']),
                            $searchLower
                        )
                        || str_contains(
                            strtolower($route['controller']),
                            $searchLower
                        )
                        || str_contains(
                            strtolower(
                                implode(
                                    ', ',
                                    $route['middleware']
                                )
                            ),
                            $searchLower
                        );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | HTTP Method Filter
        |--------------------------------------------------------------------------
        */

        $method = strtoupper(
            (string) $request->query('method')
        );

        $allowedMethods = [
            'GET',
            'POST',
            'PUT',
            'PATCH',
            'DELETE',
            'OPTIONS',
            'HEAD',
        ];

        if (in_array($method, $allowedMethods, true)) {
            $allRoutes = array_filter(
                $allRoutes,
                function ($route) use ($method) {
                    return in_array(
                        $method,
                        $route['methods'],
                        true
                    );
                }
            );
        } else {
            $method = '';
        }

        /*
        |--------------------------------------------------------------------------
        | Middleware Filter
        |--------------------------------------------------------------------------
        */

        $middleware = trim(
            (string) $request->query('middleware')
        );

        if ($middleware !== '') {
            $allRoutes = array_filter(
                $allRoutes,
                function ($route) use ($middleware) {
                    return in_array(
                        $middleware,
                        $route['middleware'],
                        true
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Controller Filter
        |--------------------------------------------------------------------------
        */

        $controller = trim(
            (string) $request->query('controller')
        );

        if ($controller !== '') {
            $allRoutes = array_filter(
                $allRoutes,
                function ($route) use ($controller) {
                    return str_contains(
                        strtolower($route['controller']),
                        strtolower($controller)
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Health Filter
        |--------------------------------------------------------------------------
        */

        $health = $request->query('health');

        if ($health === 'issues') {
            $allRoutes = array_filter(
                $allRoutes,
                function ($route) use (
                    $duplicateRouteNames,
                    $duplicateRouteUris
                ) {
                    $duplicateName =
                        !empty($route['name'])
                        && isset(
                            $duplicateRouteNames[$route['name']]
                        );

                    $uriKey =
                        implode('|', $route['methods'])
                        . '|'
                        . $route['uri'];

                    $duplicateUri =
                        isset($duplicateRouteUris[$uriKey]);

                    return $duplicateName || $duplicateUri;
                }
            );
        }

        if ($health === 'unnamed') {
            $allRoutes = array_filter(
                $allRoutes,
                fn ($route) =>
                    !$route['is_closure']
                    && empty($route['name'])
            );
        }

        if ($health === 'no-middleware') {
            $allRoutes = array_filter(
                $allRoutes,
                fn ($route) =>
                    empty($route['middleware'])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Reset Indexes
        |--------------------------------------------------------------------------
        */

        $routes = array_values($allRoutes);

        /*
        |--------------------------------------------------------------------------
        | Middleware Options
        |--------------------------------------------------------------------------
        */

        $middlewareOptions = collect(
            $this->getFormattedRoutes()
        )
            ->flatMap(
                fn ($route) => $route['middleware']
            )
            ->unique()
            ->sort()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Controller Options
        |--------------------------------------------------------------------------
        */

        $controllerOptions = collect(
            $this->getFormattedRoutes()
        )
            ->map(
                fn ($route) => $route['controller']
            )
            ->filter()
            ->unique()
            ->sort()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Method Statistics
        |--------------------------------------------------------------------------
        */

        $methodStatistics = [
            'GET' => $this->countRoutesByMethod(
                $this->getFormattedRoutes(),
                'GET'
            ),

            'POST' => $this->countRoutesByMethod(
                $this->getFormattedRoutes(),
                'POST'
            ),

            'PUT' => $this->countRoutesByMethod(
                $this->getFormattedRoutes(),
                'PUT'
            ),

            'PATCH' => $this->countRoutesByMethod(
                $this->getFormattedRoutes(),
                'PATCH'
            ),

            'DELETE' => $this->countRoutesByMethod(
                $this->getFormattedRoutes(),
                'DELETE'
            ),

            'OPTIONS' => $this->countRoutesByMethod(
                $this->getFormattedRoutes(),
                'OPTIONS'
            ),

            'HEAD' => $this->countRoutesByMethod(
                $this->getFormattedRoutes(),
                'HEAD'
            ),
        ];

        return view('route-list', [
            'routes' => $routes,
            'statistics' => $statistics,
            'middlewareOptions' => $middlewareOptions,
            'controllerOptions' => $controllerOptions,
            'duplicateRouteNames' => $duplicateRouteNames,
            'duplicateRouteUris' => $duplicateRouteUris,
            'methodStatistics' => $methodStatistics,
        ]);
    }

    /**
     * Display detailed information about one route.
     */
    public function show(int $index)
    {
        $routes = $this->getFormattedRoutes();

        if (!isset($routes[$index])) {
            abort(404, 'Route not found.');
        }

        $route = $routes[$index];

        /*
        |--------------------------------------------------------------------------
        | Duplicate Detection For Detail Page
        |--------------------------------------------------------------------------
        */

        $duplicateNameCount = 0;

        if (!empty($route['name'])) {
            $duplicateNameCount = collect($routes)
                ->where('name', $route['name'])
                ->count();
        }

        $routeKey = implode('|', $route['methods'])
            . '|'
            . $route['uri'];

        $duplicateUriCount = collect($routes)
            ->filter(function ($item) use ($routeKey) {
                return implode('|', $item['methods'])
                    . '|'
                    . $item['uri'] === $routeKey;
            })
            ->count();

        $hasHealthIssue =
            $duplicateNameCount > 1
            || $duplicateUriCount > 1;

        return view('route-details', [
            'route' => $route,
            'duplicateNameCount' => $duplicateNameCount,
            'duplicateUriCount' => $duplicateUriCount,
            'hasHealthIssue' => $hasHealthIssue,
        ]);
    }

    /**
     * Convert Laravel RouteCollection into
     * an easy-to-use array for the UI.
     */
    protected function getFormattedRoutes(): array
    {
        $routes = [];

        foreach (Route::getRoutes() as $route) {
            $action = $route->getAction();

            $controller = $this->getControllerName(
                $action
            );

            $routes[] = [
                'methods' => $route->methods(),

                'uri' => $route->uri(),

                'name' => $route->getName(),

                'action' => $this->formatAction(
                    $action
                ),

                'controller' => $controller,

                'middleware' => $route->gatherMiddleware(),

                'domain' => $route->getDomain(),

                'parameters' => $route->parameterNames(),

                'is_closure' => $this->isClosureRoute(
                    $action
                ),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Sort Routes Alphabetically
        |--------------------------------------------------------------------------
        */

        usort(
            $routes,
            function ($a, $b) {
                return strcasecmp(
                    $a['uri'],
                    $b['uri']
                );
            }
        );

        return $routes;
    }

    /**
     * Format the route action.
     */
    protected function formatAction(array $action): string
    {
        if (
            isset($action['controller'])
            && is_string($action['controller'])
        ) {
            return $action['controller'];
        }

        if (
            isset($action['uses'])
            && is_string($action['uses'])
        ) {
            return $action['uses'];
        }

        if (
            isset($action['uses'])
            && $action['uses'] instanceof \Closure
        ) {
            return 'Closure';
        }

        return 'Unknown';
    }

    /**
     * Get the controller class name.
     */
    protected function getControllerName(array $action): string
    {
        if (
            isset($action['controller'])
            && is_string($action['controller'])
        ) {
            $controller = $action['controller'];

            if (str_contains($controller, '@')) {
                return explode('@', $controller)[0];
            }

            return $controller;
        }

        if (
            isset($action['uses'])
            && is_string($action['uses'])
            && str_contains($action['uses'], '@')
        ) {
            return explode(
                '@',
                $action['uses']
            )[0];
        }

        if (
            isset($action['uses'])
            && $action['uses'] instanceof \Closure
        ) {
            return 'Closure';
        }

        return '—';
    }

    /**
     * Determine whether a route uses a Closure.
     */
    protected function isClosureRoute(array $action): bool
    {
        return isset($action['uses'])
            && $action['uses'] instanceof \Closure;
    }

    /**
     * Count routes by one HTTP method.
     */
    protected function countRoutesByMethod(
        array $routes,
        string $method
    ): int {
        return collect($routes)
            ->filter(
                fn ($route) =>
                    in_array(
                        $method,
                        $route['methods'],
                        true
                    )
            )
            ->count();
    }

    /**
     * Count routes by multiple HTTP methods.
     */
    protected function countRoutesByMethods(
        array $routes,
        array $methods
    ): int {
        return collect($routes)
            ->filter(
                function ($route) use ($methods) {
                    return collect($route['methods'])
                        ->intersect($methods)
                        ->isNotEmpty();
                }
            )
            ->count();
    }
}