<?php

use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/tasks',[TaskController::class,'storeTask'])->middleware('auth:sanctum');
Route::put('/tasks/{task}',[TaskController::class,'updateTask'])->middleware('auth:sanctum');
Route::delete('/tasks/{task}',[TaskController::class,'deleteTask'])->middleware('auth:sanctum');
Route::get('/tasks',[TaskController::class,'getTaskByStatus'])->middleware('auth:sanctum');
Route::get('/tasks/{task}',[TaskController::class,'getTask'])->middleware('auth:sanctum');