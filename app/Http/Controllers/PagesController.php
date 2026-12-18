<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PagesController extends Controller
{
    // Page d'accueil : pour l'instant, renvoie simplement la vue
    public function home(): View
    {
        return view('pages.home');
    }
}
