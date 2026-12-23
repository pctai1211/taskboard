<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProjectCommentController;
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

// Comment: liệt kê và tạo mới cần biết "cha" (task hay project) → URL lồng nhau
Route::apiResource('tasks.comments', TaskCommentController::class)->only(['index', 'store']);
Route::apiResource('projects.comments', ProjectCommentController::class)->only(['index', 'store']);

// Xoá chỉ cần id của comment → một route duy nhất, dùng chung cho mọi loại cha
Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
