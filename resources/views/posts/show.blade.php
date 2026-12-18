@extends('layouts.app')

@section('title', $post->title)

@section('hero')
    {{-- Bandeau image + fil d'Ariane --}}
    <div class="bg-stone/40 relative overflow-hidden" style="height: 260px;">
        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1000 260" xmlns="http://www.w3.org/2000/svg"
            preserveAspectRatio="xMidYMid slice">
            <rect width="1000" height="260" fill="#3D5040" />
            <circle cx="100" cy="80" r="140" fill="#2C3B2D" opacity="0.8" />
            <circle cx="500" cy="30" r="180" fill="#4A6040" opacity="0.6" />
            <circle cx="850" cy="100" r="160" fill="#3A5035" opacity="0.7" />
            <polygon points="350,260 480,90 610,260" fill="#2C3B2D" opacity="0.6" />
            <polygon points="550,260 700,60 850,260" fill="#3A5035" opacity="0.5" />
            <polygon points="100,260 250,110 400,260" fill="#2C3B2D" opacity="0.5" />
        </svg>
        {{-- Breadcrumb sur l'image --}}
        <div class="absolute bottom-5 left-5 z-10">
            <nav aria-label="Fil d'Ariane">
                <ol class="flex items-center gap-2 text-xs">
                    <li><a "href="{{ route('posts.index') }}"
                            class="tag font-semibold uppercase text-moss hover:text-linen transition-colors">Blog</a></li>
                    <li class="text-fog/40">/</li>
                    <li class="tag font-semibold uppercase text-fog/70 truncate">{{ $post->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    {{-- Article + sidebar --}}
    <div class="max-w-5xl mx-auto px-5 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            {{-- ARTICLE --}}
            <article class="lg:col-span-8">
                <div class="mb-8">
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach ($post->tags as $tag)
                            <span
                                class="tag text-xs font-semibold uppercase px-2.5 py-1 bg-moss/15 text-stone rounded-sm border border-moss/25">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                    <h1 class="font-display text-4xl md:text-5xl font-black italic leading-tight text-forest mb-4">
                        {{ $post->title }}
                    </h1>
                    <div class="w-12 h-1 bg-moss rounded-full"></div>
                </div>

                <div class="prose-nature">
                    {!! $post->content !!}
                </div>

                <div class="mt-10 pt-6 border-t border-fog">
                    <a href="{{ route('posts.index') }}"
                        class="inline-flex items-center gap-2 tag text-xs font-semibold uppercase text-stone hover:text-forest transition-colors duration-200 group">
                        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform duration-200" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                        Retour au blog
                    </a>
                </div>
            </article>

            {{-- SIDEBAR --}}
            <aside class="lg:col-span-4 space-y-5">
                <div class="sticky top-5 space-y-5">

                    {{-- Widget autres posts --}}
                    <div class="bg-forest rounded-xl p-5">
                        <p class="tag text-xs font-semibold uppercase text-moss tracking-widest mb-4">Autres récits</p>
                        <ul class="space-y-3">
                            @foreach ($otherPosts as $otherPost)
                                <li>
                                    <a href="{{ route('posts.show', [$otherPost->id, Str::slug($otherPost->title)]) }}"
                                        class="block group py-2 border-b border-fog/10 last:border-0">
                                        <span
                                            class="font-display text-sm font-bold italic text-linen group-hover:text-moss transition-colors duration-150 block leading-snug">{{ $otherPost->title }}</span>
                                        <span
                                            class="tag text-xs font-medium uppercase text-fog/40 mt-0.5 block">{{ $otherPost->category->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                  {{-- Widget éco --}}
                    <div class="bg-moss/10 border border-moss/25 rounded-xl p-5">
                        <svg class="w-6 h-6 text-moss mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 3C7 3 3 7 3 12c0 3.3 1.7 6.2 4.2 7.9M12 3c5 0 9 4 9 9 0 3.3-1.7 6.2-4.2 7.9M12 3v18M3 12h18" />
                        </svg>
                        <p class="font-display text-sm font-bold italic text-forest leading-snug mb-1">Voyager
                            léger,<br>laisser peu.</p>
                        <p class="text-xs text-stone leading-relaxed">Chaque récit respecte la règle du zéro déchet en
                            randonnée.</p>
                    </div>

                </div>
            </aside>

        </div>
    </div>
@endsection
