<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

class RouteListController extends Controller
{
    /**
     * Display route dashboard.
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
            ->filter(fn($route) => !empty($route['name']))
            ->groupBy('name')
            ->filter(fn($routes) => $routes->count() > 1)
            ->map(fn($routes) => $routes->count())
            ->toArray();

        $duplicateRouteUris = collect($allRoutes)
            ->groupBy(function ($route) {
                return implode('|', $route['methods'])
                    . '|'
                    . $route['uri'];
            })
            ->filter(fn($routes) => $routes->count() > 1)
            ->map(fn($routes) => $routes->count())
            ->toArray();

        $unnamedControllerRoutes = collect($allRoutes)
            ->filter(function ($route) {
                return !$route['is_closure']
                    && empty($route['name']);
            })
            ->count();

        $routesWithoutMiddleware = collect($allRoutes)
            ->filter(
                fn($route) => empty($route['middleware'])
            )
            ->count();

        $routeHealthIssues =
            count($duplicateRouteNames)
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
                ->filter(
                    fn($route) => !empty($route['middleware'])
                )
                ->count(),

            'named' => collect($allRoutes)
                ->filter(
                    fn($route) => !empty($route['name'])
                )
                ->count(),

            'closure' => collect($allRoutes)
                ->filter(
                    fn($route) => $route['is_closure']
                )
                ->count(),

            'unnamed_controller' => $unnamedControllerRoutes,

            'without_middleware' => $routesWithoutMiddleware,

            'duplicate_names' => count($duplicateRouteNames),

            'duplicate_uris' => count($duplicateRouteUris),

            'health_issues' => $routeHealthIssues,
        ];

        /*
        |--------------------------------------------------------------------------
        | Apply Filters
        |--------------------------------------------------------------------------
        */

        $routes = $this->applyFilters(
            $allRoutes,
            $request,
            $duplicateRouteNames,
            $duplicateRouteUris
        );

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        $sort = $request->query('sort', 'uri');

        $direction = strtolower(
            $request->query('direction', 'asc')
        );

        $allowedSorts = [
            'uri',
            'name',
            'method',
            'controller',
        ];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'uri';
        }

        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        usort(
            $routes,
            function ($a, $b) use ($sort, $direction) {
                switch ($sort) {
                    case 'name':
                        $first = $a['name'] ?? '';
                        $second = $b['name'] ?? '';
                        break;

                    case 'method':
                        $first = implode(
                            ',',
                            $a['methods']
                        );

                        $second = implode(
                            ',',
                            $b['methods']
                        );
                        break;

                    case 'controller':
                        $first = $a['controller'] ?? '';
                        $second = $b['controller'] ?? '';
                        break;

                    case 'uri':
                    default:
                        $first = $a['uri'] ?? '';
                        $second = $b['uri'] ?? '';
                        break;
                }

                $comparison = strcasecmp(
                    (string) $first,
                    (string) $second
                );

                return $direction === 'desc'
                    ? -$comparison
                    : $comparison;
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $allowedPerPage = [
            5,
            10,
            25,
            50,
            100,
        ];

        $perPage = (int) $request->query(
            'per_page',
            10
        );

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        /*
        |--------------------------------------------------------------------------
        | FIX:
        | Do NOT use:
        | LengthAwarePaginator::resolveCurrentPage()
        |
        | Read page directly from the request.
        |--------------------------------------------------------------------------
        */

        $currentPage = (int) $request->query(
            'page',
            1
        );

        if ($currentPage < 1) {
            $currentPage = 1;
        }

        $total = count($routes);

        $items = array_slice(
            $routes,
            ($currentPage - 1) * $perPage,
            $perPage
        );

        $paginator = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Middleware Options
        |--------------------------------------------------------------------------
        */

        $middlewareOptions = collect($allRoutes)
            ->flatMap(
                fn($route) => $route['middleware']
            )
            ->unique()
            ->sort()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Controller Options
        |--------------------------------------------------------------------------
        */

        $controllerOptions = collect($allRoutes)
            ->map(
                fn($route) => $route['controller']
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

        $methodStatistics = [];

        foreach (
            [
                'GET',
                'POST',
                'PUT',
                'PATCH',
                'DELETE',
                'OPTIONS',
                'HEAD',
            ] as $httpMethod
        ) {
            $methodStatistics[$httpMethod] =
                $this->countRoutesByMethod(
                    $allRoutes,
                    $httpMethod
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view('route-list', [
            'routes' => $paginator,

            'statistics' => $statistics,

            'middlewareOptions' => $middlewareOptions,

            'controllerOptions' => $controllerOptions,

            'duplicateRouteNames' => $duplicateRouteNames,

            'duplicateRouteUris' => $duplicateRouteUris,

            'methodStatistics' => $methodStatistics,

            'sort' => $sort,

            'direction' => $direction,

            'perPage' => $perPage,
        ]);
    }

    /**
     * Export currently filtered routes as CSV.
     */
    public function exportCsv(Request $request)
    {
        $routes = $this->getFilteredAndSortedRoutes(
            $request
        );

        $filename =
            'routes-' .
            now()->format('Y-m-d-H-i-s') .
            '.csv';

        return response()->streamDownload(
            function () use ($routes) {
                $handle = fopen('php://output', 'w');

                fputcsv(
                    $handle,
                    [
                        'Method',
                        'URI',
                        'Name',
                        'Action',
                        'Controller',
                        'Middleware',
                        'Domain',
                        'Parameters',
                        'Route Type',
                    ]
                );

                foreach ($routes as $route) {
                    fputcsv(
                        $handle,
                        [
                            implode(
                                ', ',
                                $route['methods']
                            ),

                            $route['uri'],

                            $route['name'] ?? '',

                            $route['action'],

                            $route['controller'],

                            implode(
                                ', ',
                                $route['middleware']
                            ),

                            $route['domain'] ?? '',

                            implode(
                                ', ',
                                $route['parameters']
                            ),

                            $route['is_closure']
                                ? 'Closure'
                                : 'Controller',
                        ]
                    );
                }

                fclose($handle);
            },
            $filename,
            [
                'Content-Type' =>
                'text/csv; charset=UTF-8',
            ]
        );
    }

    /**
     * Export currently filtered routes as JSON.
     */
    public function exportJson(Request $request)
    {
        $routes = $this->getFilteredAndSortedRoutes(
            $request
        );

        $exportRoutes = collect($routes)
            ->map(function ($route) {
                return [
                    'methods' => $route['methods'],
                    'uri' => $route['uri'],
                    'name' => $route['name'],
                    'action' => $route['action'],
                    'controller' => $route['controller'],
                    'middleware' => $route['middleware'],
                    'domain' => $route['domain'],
                    'parameters' => $route['parameters'],
                    'route_type' =>
                    $route['is_closure']
                        ? 'Closure'
                        : 'Controller',
                ];
            })
            ->values();

        $filename =
            'routes-' .
            now()->format('Y-m-d-H-i-s') .
            '.json';

        return response()
            ->json($exportRoutes)
            ->withHeaders([
                'Content-Disposition' =>
                'attachment; filename="' .
                    $filename .
                    '"',
            ]);
    }

    /**
     * Print currently filtered routes.
     */
    public function print(Request $request)
    {
        $routes = $this->getFilteredAndSortedRoutes(
            $request
        );

        return view(
            'route-print',
            [
                'routes' => $routes,
                'generatedAt' => now(),
            ]
        );
    }

    /**
     * Route cache manager page.
     */
    public function cacheManager()
    {
        $cacheFiles = $this->getRouteCacheFiles();

        $cached = !empty($cacheFiles);

        $cacheSize = 0;

        foreach ($cacheFiles as $file) {
            if (File::exists($file)) {
                $cacheSize += File::size($file);
            }
        }

        $closureRoutes = collect(
            $this->getFormattedRoutes()
        )
            ->filter(
                fn($route) => $route['is_closure']
            )
            ->values();

        return view(
            'route-cache',
            [
                'cached' => $cached,

                'cacheFiles' => $cacheFiles,

                'cacheSize' => $cacheSize,

                'closureRoutes' => $closureRoutes,
            ]
        );
    }

    /**
     * Clear route cache.
     */
    public function clearRouteCache()
    {
        $exitCode = Artisan::call(
            'route:clear'
        );

        $output = trim(
            Artisan::output()
        );

        if ($exitCode === 0) {
            return redirect()
                ->route('route-cache')
                ->with(
                    'success',
                    $output !== ''
                        ? $output
                        : 'Route cache cleared successfully.'
                );
        }

        return redirect()
            ->route('route-cache')
            ->with(
                'error',
                $output !== ''
                    ? $output
                    : 'Unable to clear route cache.'
            );
    }

    /**
     * Create route cache.
     */
    public function cacheRoutes()
    {
        /*
        |--------------------------------------------------------------------------
        | Closure routes cannot be cached.
        |--------------------------------------------------------------------------
        */

        $closureRoutes = collect(
            $this->getFormattedRoutes()
        )
            ->filter(
                fn($route) => $route['is_closure']
            );

        if ($closureRoutes->isNotEmpty()) {
            $names = $closureRoutes
                ->map(
                    fn($route) => $route['uri']
                )
                ->implode(', ');

            return redirect()
                ->route('route-cache')
                ->with(
                    'error',
                    'Route cache cannot be created because Closure routes exist: ' .
                        $names .
                        '. Convert them to controller routes first.'
                );
        }

        $exitCode = Artisan::call(
            'route:cache'
        );

        $output = trim(
            Artisan::output()
        );

        if ($exitCode === 0) {
            return redirect()
                ->route('route-cache')
                ->with(
                    'success',
                    $output !== ''
                        ? $output
                        : 'Routes cached successfully.'
                );
        }

        return redirect()
            ->route('route-cache')
            ->with(
                'error',
                $output !== ''
                    ? $output
                    : 'Unable to cache routes.'
            );
    }

    /**
     * Show route details.
     */
    public function show(int $index)
    {
        $routes = $this->getFormattedRoutes();

        $route = collect($routes)
            ->firstWhere(
                'route_index',
                $index
            );

        if (!$route) {
            abort(
                404,
                'Route not found.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Duplicate Name
        |--------------------------------------------------------------------------
        */

        $duplicateNameCount = 0;

        if (!empty($route['name'])) {
            $duplicateNameCount = collect($routes)
                ->where(
                    'name',
                    $route['name']
                )
                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | Duplicate URI
        |--------------------------------------------------------------------------
        */

        $routeKey =
            implode(
                '|',
                $route['methods']
            )
            . '|'
            . $route['uri'];

        $duplicateUriCount = collect($routes)
            ->filter(function ($item) use ($routeKey) {
                return implode(
                    '|',
                    $item['methods']
                )
                    . '|'
                    . $item['uri']
                    === $routeKey;
            })
            ->count();

        $hasHealthIssue =
            $duplicateNameCount > 1
            || $duplicateUriCount > 1;

        return view(
            'route-details',
            [
                'route' => $route,

                'duplicateNameCount' =>
                $duplicateNameCount,

                'duplicateUriCount' =>
                $duplicateUriCount,

                'hasHealthIssue' =>
                $hasHealthIssue,
            ]
        );
    }

    /**
     * Apply route filters.
     */
    protected function applyFilters(
        array $routes,
        Request $request,
        array $duplicateRouteNames,
        array $duplicateRouteUris
    ): array {
        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        $search = trim(
            (string) $request->query('search')
        );

        if ($search !== '') {
            $searchLower = strtolower($search);

            $routes = array_filter(
                $routes,
                function ($route) use ($searchLower) {
                    return
                        str_contains(
                            strtolower($route['uri']),
                            $searchLower
                        )
                        ||
                        str_contains(
                            strtolower(
                                $route['name'] ?? ''
                            ),
                            $searchLower
                        )
                        ||
                        str_contains(
                            strtolower(
                                $route['action']
                            ),
                            $searchLower
                        )
                        ||
                        str_contains(
                            strtolower(
                                $route['controller']
                            ),
                            $searchLower
                        )
                        ||
                        str_contains(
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
        | HTTP Method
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

        if (
            in_array(
                $method,
                $allowedMethods,
                true
            )
        ) {
            $routes = array_filter(
                $routes,
                function ($route) use ($method) {
                    return in_array(
                        $method,
                        $route['methods'],
                        true
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Middleware
        |--------------------------------------------------------------------------
        */

        $middleware = trim(
            (string) $request->query('middleware')
        );

        if ($middleware !== '') {
            $routes = array_filter(
                $routes,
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
        | Controller
        |--------------------------------------------------------------------------
        */

        $controller = trim(
            (string) $request->query('controller')
        );

        if ($controller !== '') {
            $routes = array_filter(
                $routes,
                function ($route) use ($controller) {
                    return str_contains(
                        strtolower(
                            $route['controller']
                        ),
                        strtolower($controller)
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Health
        |--------------------------------------------------------------------------
        */

        $health = $request->query('health');

        if ($health === 'issues') {
            $routes = array_filter(
                $routes,
                function ($route) use (
                    $duplicateRouteNames,
                    $duplicateRouteUris
                ) {
                    $duplicateName =
                        !empty($route['name'])
                        &&
                        isset(
                            $duplicateRouteNames[$route['name']]
                        );

                    $uriKey =
                        implode(
                            '|',
                            $route['methods']
                        )
                        . '|'
                        . $route['uri'];

                    $duplicateUri =
                        isset(
                            $duplicateRouteUris[$uriKey]
                        );

                    return
                        $duplicateName
                        || $duplicateUri;
                }
            );
        }

        if ($health === 'unnamed') {
            $routes = array_filter(
                $routes,
                fn($route) =>
                !$route['is_closure']
                    && empty($route['name'])
            );
        }

        if ($health === 'no-middleware') {
            $routes = array_filter(
                $routes,
                fn($route) =>
                empty($route['middleware'])
            );
        }

        return array_values($routes);
    }

    /**
     * Get filtered + sorted routes.
     */
    protected function getFilteredAndSortedRoutes(
        Request $request
    ): array {
        $allRoutes = $this->getFormattedRoutes();

        $duplicateRouteNames = collect($allRoutes)
            ->filter(fn($route) => !empty($route['name']))
            ->groupBy('name')
            ->filter(fn($routes) => $routes->count() > 1)
            ->map(fn($routes) => $routes->count())
            ->toArray();

        $duplicateRouteUris = collect($allRoutes)
            ->groupBy(function ($route) {
                return implode('|', $route['methods'])
                    . '|'
                    . $route['uri'];
            })
            ->filter(fn($routes) => $routes->count() > 1)
            ->map(fn($routes) => $routes->count())
            ->toArray();

        $routes = $this->applyFilters(
            $allRoutes,
            $request,
            $duplicateRouteNames,
            $duplicateRouteUris
        );

        $sort = $request->query(
            'sort',
            'uri'
        );

        $direction = strtolower(
            $request->query(
                'direction',
                'asc'
            )
        );

        $allowedSorts = [
            'uri',
            'name',
            'method',
            'controller',
        ];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'uri';
        }

        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        usort(
            $routes,
            function ($a, $b) use (
                $sort,
                $direction
            ) {
                switch ($sort) {
                    case 'name':
                        $first =
                            $a['name'] ?? '';

                        $second =
                            $b['name'] ?? '';

                        break;

                    case 'method':
                        $first =
                            implode(
                                ',',
                                $a['methods']
                            );

                        $second =
                            implode(
                                ',',
                                $b['methods']
                            );

                        break;

                    case 'controller':
                        $first =
                            $a['controller'] ?? '';

                        $second =
                            $b['controller'] ?? '';

                        break;

                    case 'uri':
                    default:
                        $first =
                            $a['uri'] ?? '';

                        $second =
                            $b['uri'] ?? '';

                        break;
                }

                $result = strcasecmp(
                    (string) $first,
                    (string) $second
                );

                return $direction === 'desc'
                    ? -$result
                    : $result;
            }
        );

        return $routes;
    }

    /**
     * Convert Laravel RouteCollection into UI array.
     */
    protected function getFormattedRoutes(): array
    {
        $routes = [];

        foreach (
            Route::getRoutes()
            as $index => $route
        ) {
            $action = $route->getAction();

            $controller =
                $this->getControllerName(
                    $action
                );

            $routes[] = [
                'route_index' => $index,

                'methods' =>
                $route->methods(),

                'uri' =>
                $route->uri(),

                'name' =>
                $route->getName(),

                'action' =>
                $this->formatAction(
                    $action
                ),

                'controller' =>
                $controller,

                'middleware' =>
                $route->gatherMiddleware(),

                'domain' =>
                $route->getDomain(),

                'parameters' =>
                $route->parameterNames(),

                'is_closure' =>
                $this->isClosureRoute(
                    $action
                ),
            ];
        }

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
     * Format route action.
     */
    protected function formatAction(
        array $action
    ): string {
        if (
            isset($action['controller'])
            &&
            is_string(
                $action['controller']
            )
        ) {
            return $action['controller'];
        }

        if (
            isset($action['uses'])
            &&
            is_string(
                $action['uses']
            )
        ) {
            return $action['uses'];
        }

        if (
            isset($action['uses'])
            &&
            $action['uses'] instanceof \Closure
        ) {
            return 'Closure';
        }

        return 'Unknown';
    }

    /**
     * Get controller name.
     */
    protected function getControllerName(
        array $action
    ): string {
        if (
            isset($action['controller'])
            &&
            is_string(
                $action['controller']
            )
        ) {
            $controller =
                $action['controller'];

            if (
                str_contains(
                    $controller,
                    '@'
                )
            ) {
                return explode(
                    '@',
                    $controller
                )[0];
            }

            return $controller;
        }

        if (
            isset($action['uses'])
            &&
            is_string(
                $action['uses']
            )
            &&
            str_contains(
                $action['uses'],
                '@'
            )
        ) {
            return explode(
                '@',
                $action['uses']
            )[0];
        }

        if (
            isset($action['uses'])
            &&
            $action['uses'] instanceof \Closure
        ) {
            return 'Closure';
        }

        return '—';
    }

    /**
     * Determine whether route uses Closure.
     */
    protected function isClosureRoute(
        array $action
    ): bool {
        return isset($action['uses'])
            &&
            $action['uses'] instanceof \Closure;
    }

    /**
     * Count routes by HTTP method.
     */
    protected function countRoutesByMethod(
        array $routes,
        string $method
    ): int {
        return collect($routes)
            ->filter(
                fn($route) =>
                in_array(
                    $method,
                    $route['methods'],
                    true
                )
            )
            ->count();
    }

    /**
     * Count routes by multiple methods.
     */
    protected function countRoutesByMethods(
        array $routes,
        array $methods
    ): int {
        return collect($routes)
            ->filter(
                function ($route) use ($methods) {
                    return collect(
                        $route['methods']
                    )
                        ->intersect($methods)
                        ->isNotEmpty();
                }
            )
            ->count();
    }

    /**
     * Get route cache files.
     */
    protected function getRouteCacheFiles(): array
    {
        return File::glob(
            base_path('bootstrap/cache/routes-*.php')
        );
    }
}
