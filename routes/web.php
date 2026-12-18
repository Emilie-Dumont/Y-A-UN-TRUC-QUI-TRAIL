<?php

use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::get('/', [PagesController::class, 'home'])->name('pages.home');
Route::get('/posts', function () {
    $posts = Post::with('category')
        ->latest()
        ->get();

    return view('posts.index', compact('posts'));
})->name('posts.index');
