<?php

use App\Http\Controllers\PagesController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', [PagesController::class, 'home'])->name('pages.home');

Route::get('/posts', function () {
    $posts = Post::with('category')
        ->latest()
        ->get();

    return view('posts.index', compact('posts'));
})->name('posts.index');
