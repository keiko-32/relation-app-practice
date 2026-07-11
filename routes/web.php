<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;


// 投稿一覧画面
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// 投稿詳細画面(GET)
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
