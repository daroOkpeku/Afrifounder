<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:api');



Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'Register');
    Route::post('login', 'login');
});



Route::middleware('auth:api')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('logout',  'logout');
        Route::get('fetchuserdata', 'fetchuserdata');
    });


    Route::controller(TaskController::class)->group(function () {
        Route::post('createtask', 'createtask');
        Route::get('fetchalltask', 'fetchalltask');
        Route::get('fetchtask', 'fetchtask');
        Route::put('edittask', 'edittask');
        Route::delete('deletetask', 'deletetask');
    });
});
