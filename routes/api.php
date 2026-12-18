<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::apiResource('projects', ProjectController::class);

Route::apiResource('tasks', TaskController::class);
Route::apiResource('tags', TagController::class);

Route::apiResource('tasks.comments', TaskCommentController::class)->shallow()->only(['index', 'store', 'destroy']);
