<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Product;
use Illuminate\View\View;

class PagesController extends Controller
{
    // Page d'accueil : les 3 derniers posts et les 3 derniers produits
    public function home(): View
    {
        $latestPosts = Post::with('category')->latest()->take(3)->get();
        $latestProducts = Product::with('category')->latest()->take(3)->get();

        return view('pages.home', compact('latestPosts', 'latestProducts'));
    }
}
