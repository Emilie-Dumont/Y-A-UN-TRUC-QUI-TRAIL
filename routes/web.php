<?php

use App\Http\Controllers\PagesController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', [PagesController::class, 'home'])->name('pages.home');

Route::get('/posts', function () {
    $posts = Post::with('category')
        ->latest()
        ->get();

    return view('posts.index', compact('posts'));
})->name('posts.index');

Route::get('/posts/{id}/{slug}', function (int $id, string $slug) {
    // Retrouve le post grâce à son id (ou affiche une page 404 s'il n'existe pas)
    $post = Post::with(['category', 'tags'])->find($id);
    if (! $post) {
        abort(404);   // le post n'existe pas : page 404
    }

    // Si le slug de l'adresse ne correspond pas au titre du post, je redirige vers l'adresse correcte, pour qu'un post n'ait qu'une seule adresse valide.
    if ($slug !== Str::slug($post->title)) {
        return redirect()->route('posts.show', [$post->id, Str::slug($post->title)], 301);
    }

    // 3 autres posts pour la sidebar « Autres récits »
    $otherPosts = Post::where('id', '!=', $id)
        ->latest()
        ->take(3)
        ->get();

    return view('posts.show', compact('post', 'otherPosts'));
})->name('posts.show');
