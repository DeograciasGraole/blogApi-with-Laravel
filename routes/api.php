<?php

use App\Http\Controllers\Api\authController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\likeController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');

Route::apiResource('posts',PostController::class);


Route::apiResource('posts.comments',CommentController::class);
Route::apiResource('posts.likes',LikeController::class)->except('show');