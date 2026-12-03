<?php

use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route::apiResource('tasks', TaskController::class);
Route::middleware(["api.key", "throttle:30,1"])->group(function () {
    Route::apiResource("tasks", TaskController::class);
});
