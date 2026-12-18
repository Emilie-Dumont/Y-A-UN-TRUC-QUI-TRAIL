@extends('layouts.app')

@section('title', $product->name)

@section('hero')
    <div class="bg-stone/40 relative overflow-hidden" style="height: 260px;">
        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1000 260" xmlns="http://www.w3.org/2000/svg"
            preserveAspectRatio="xMidYMid slice">
            <rect width="1000" height="260" fill="#3D5040" />
            <circle cx="120" cy="70" r="150" fill="#2C3B2D" opacity="0.7" />
            <circle cx="600" cy="40" r="190" fill="#4A6040" opacity="0.5" />
            <circle cx="880" cy="120" r="140" fill="#3A5035" opacity="0.6" />
        </svg>
        <div class="absolute bottom-5 left-5 z-10">
            <nav aria-label="Fil d'Ariane">
                <ol class="flex items-center gap-2 text-xs">
                    <li><a href="{{ route('products.index') }}"
                            class="tag font-semibold uppercase text-moss hover:text-linen transition-colors">Produits</a>
                    </li>
                    <li class="text-fog/40">/</li>
                    <li class="tag font-semibold uppercase text-fog/70 truncate">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-5xl mx-auto px-5 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            {{-- FICHE PRODUIT --}}
            <article class="lg:col-span-8">
                <div class="mb-8">
                    <span
                        class="tag text-xs font-semibold uppercase px-2.5 py-1 bg-moss/15 text-stone rounded-sm border border-moss/25 inline-block mb-4">{{ $product->category->name }}</span>
                    <h1 class="font-display text-4xl md:text-5xl font-black italic leading-tight text-forest mb-4">
                        {{ $product->name }}
                    </h1>
                    <p class="font-display text-3xl font-bold text-earth mb-4">
                        {{ number_format($product->price, 2, ',', ' ') }}&nbsp;€</p>
                    <div class="w-12 h-1 bg-moss rounded-full"></div>
                </div>

                <div class="space-y-5 text-stone leading-relaxed">
                    <p>
                        {{ $product->description }}
                    </p>
                </div>
                <div class="mt-10 pt-6 border-t border-fog">
                    <a href="{{ route('products.index') }}"
                        class="inline-flex items-center gap-2 tag text-xs font-semibold uppercase text-stone hover:text-forest transition-colors duration-200 group">
                        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform duration-200" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                        Retour aux produits
                    </a>
                </div>
            </article>
            {{-- SIDEBAR --}}
            <aside class="lg:col-span-4 space-y-5">
                <div class="sticky top-5 space-y-5">
                    {{-- Autres produits --}}
                    <div class="bg-linen border border-fog rounded-xl p-5">
                        <p class="tag text-xs font-semibold uppercase text-stone tracking-widest mb-4">Vous aimerez
                            aussi</p>
                        <ul class="space-y-3">
                            @foreach ($otherProducts as $otherProduct)
                                <li>
                                    <a href="{{ route('products.show', [$otherProduct->id, Str::slug($otherProduct->name)]) }}"
                                        class="block group py-2 border-b border-fog last:border-0">
                                        <span
                                            class="font-display text-sm font-bold italic text-forest group-hover:text-moss transition-colors duration-150 block leading-snug">
                                            {{ $otherProduct->name }}
                                        </span>
                                        <span class="tag text-xs font-medium uppercase text-stone mt-0.5 block">
                                            {{ number_format($otherProduct->price, 2, ',', ' ') }}&nbsp;€
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
