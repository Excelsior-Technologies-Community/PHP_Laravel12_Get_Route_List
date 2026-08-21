<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RouteListController;
use App\Http\Controllers\ActivityLogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('simple-route', function () {
    return 'This is Simple Route Example of ItSolutionStuff.com';
})->name('simple-route');

Route::get('my-route', [TestController::class, 'index'])->name('my-route');

Route::view('my-view', 'index')->name('my-view');

Route::get('route-list', [RouteListController::class, 'index'])
    ->name('route-list');

Route::get('route-list/{index}', [RouteListController::class, 'show'])
    ->whereNumber('index')
    ->name('route-list.show');

Route::resource('users', UserController::class)
    ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
    ->withTrashed();

Route::post('users/{user}/restore', [UserController::class, 'restore'])
    ->name('users.restore');

Route::get('users/search/ajax', [UserController::class, 'searchAjax'])
    ->name('users.search.ajax');

Route::get('activity-log', [ActivityLogController::class, 'index'])
    ->name('activity.log');

Route::get('activity-log/{activity}', [ActivityLogController::class, 'show'])
    ->name('activity.log.show');

