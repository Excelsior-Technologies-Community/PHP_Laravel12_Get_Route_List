<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RouteListController;
use App\Http\Controllers\ActivityLogController;

/*
|--------------------------------------------------------------------------
| Basic Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [
    TestController::class,
    'welcome'
])->name('home');

Route::get('simple-route', [
    TestController::class,
    'simpleRoute'
])->name('simple-route');

Route::get(
    'my-route',
    [TestController::class, 'index']
)->name('my-route');

Route::view(
    'my-view',
    'index'
)->name('my-view');

/*
|--------------------------------------------------------------------------
| Route List
|--------------------------------------------------------------------------
*/

Route::get(
    'route-list',
    [RouteListController::class, 'index']
)->name('route-list');

Route::get(
    'route-list/{index}',
    [RouteListController::class, 'show']
)
    ->whereNumber('index')
    ->name('route-list.show');

/*
|--------------------------------------------------------------------------
| Route Export
|--------------------------------------------------------------------------
*/

Route::get(
    'route-list/export/csv',
    [RouteListController::class, 'exportCsv']
)->name('route-list.export.csv');

Route::get(
    'route-list/export/json',
    [RouteListController::class, 'exportJson']
)->name('route-list.export.json');

/*
|--------------------------------------------------------------------------
| Route Print
|--------------------------------------------------------------------------
*/

Route::get(
    'route-list/print',
    [RouteListController::class, 'print']
)->name('route-list.print');

/*
|--------------------------------------------------------------------------
| Route Cache Manager
|--------------------------------------------------------------------------
*/

Route::get(
    'route-cache',
    [RouteListController::class, 'cacheManager']
)->name('route-cache');

Route::post(
    'route-cache/clear',
    [RouteListController::class, 'clearRouteCache']
)->name('route-cache.clear');

Route::post(
    'route-cache/cache',
    [RouteListController::class, 'cacheRoutes']
)->name('route-cache.cache');

/*
|--------------------------------------------------------------------------
| Users
|--------------------------------------------------------------------------
*/

Route::resource(
    'users',
    UserController::class
)
    ->only([
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy'
    ])
    ->withTrashed();

Route::post(
    'users/{user}/restore',
    [UserController::class, 'restore']
)->name('users.restore');

Route::get(
    'users/search/ajax',
    [UserController::class, 'searchAjax']
)->name('users.search.ajax');

/*
|--------------------------------------------------------------------------
| Activity Log
|--------------------------------------------------------------------------
*/

Route::get(
    'activity-log',
    [ActivityLogController::class, 'index']
)->name('activity.log');

Route::get(
    'activity-log/{activity}',
    [ActivityLogController::class, 'show']
)->name('activity.log.show');
