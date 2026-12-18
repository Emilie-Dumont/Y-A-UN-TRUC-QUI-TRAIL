<?php

use App\Http\Controllers\PagesController;
use App\Models\Post;
use App\Models\Product;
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


Route::get('/products', function () {
    $products = Product::with('category')
        ->latest()
        ->get();

    return view('products.index', compact('products'));
})->name('products.index');

Route::get('/products/{id}/{slug}', function (int $id, string $slug) {
    // Retrouve le produit grâce à son id (ou affiche une page 404 s'il n'existe pas)
    $product = Product::with('category')->find($id);
    if (! $product) {
        abort(404);   // le post n'existe pas : page 404
    }

    // Si le slug de l'adresse ne correspond pas au titre du produit, je redirige vers l'adresse correcte, pour qu'un produit n'ait qu'une seule adresse valide.
   if ($slug !== Str::slug($product->name)) {
    return redirect()->route('products.show', [$product->id, Str::slug($product->name)], 301);
}

    // 3 autres produits pour la sidebar « Autres récits »
    $otherProducts = Product::where('id', '!=', $id)
        ->latest()
        ->take(3)
        ->get();

    return view('products.show', compact('product', 'otherProducts'));
})->name('products.show');

// Pages statiques : pas de données, juste une vue
Route::get('/qui-je-suis', function () {
    return view('pages.about');
})->name('about');

Route::get('/contacts', function () {
    return view('pages.contacts');
})->name('contacts');