@extends('layouts.app')

@section('title', 'Produits')

@section('hero')
    <section class="bg-forest relative overflow-hidden">
        <svg class="absolute bottom-0 left-0 w-full" viewBox="0 0 1200 180" preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg">
            <polygon
                points="0,180 0,120 100,80 200,100 320,40 440,90 520,20 600,60 700,10 820,55 920,30 1020,70 1100,45 1200,80 1200,180"
                fill="#3D5040" opacity="0.6" />
            <polygon
                points="0,180 0,140 150,100 280,120 380,70 480,110 580,50 680,85 780,40 900,75 1020,55 1120,90 1200,65 1200,180"
                fill="#2C3B2D" />
        </svg>
        <div class="relative z-10 max-w-5xl mx-auto px-5 pt-16 pb-28">
            <div class="flex flex-wrap gap-2 mb-5">
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#wild-life</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#vegan-style</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#mountains</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#trek</span>
            </div>
            <h1 class="font-display text-5xl md:text-6xl font-black italic text-linen leading-none mb-4">
                Notre <span class="text-moss">boutique.</span>
            </h1>
            <p class="text-fog/70 max-w-md text-base leading-relaxed">
                Le matériel testé sur les sentiers, choisi pour durer et respecter ce qu'on traverse.
            </p>
        </div>
    </section>
@endsection

@section('content')
    <div class="max-w-5xl mx-auto px-5 pt-10 pb-5 flex items-center gap-4">
        <span class="tag text-xs font-semibold uppercase text-stone tracking-widest">Tous les produits</span>
        <div class="flex-1 h-px bg-forest/15"></div>
    </div>

    {{--GRILLE PRODUITS--}}
    <main class="max-w-5xl mx-auto px-5 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($products as $product)
                @include('partials.product-card', compact('product'))
            @endforeach
        </div>
    </main>
@endsection
