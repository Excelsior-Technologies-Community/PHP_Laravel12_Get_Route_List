<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('welcome');
});

// Define a simple GET route that returns a text message
Route::get('simple-route', function () {
    return 'This is Simple Route Example of ItSolutionStuff.com';
});
# Access URL: http://localhost:8000/simple-route

// Define a route that directly returns the Blade view 'index'
Route::view('my-route', 'index');
# Access URL: http://localhost:8000/my-route
Route::get('my-route', [TestController::class, 'index']);


Route::get('users', [UserController::class, 'index']);
Route::post('users', [UserController::class, 'post']);
Route::put('users/{id}', [UserController::class, 'update']);
Route::delete('users/{id}', [UserController::class, 'delete']);
