@extends('layouts.app')

@section('title', 'Contacts')

@section('hero')
    <section class="bg-forest relative overflow-hidden">
        <svg class="absolute bottom-0 left-0 w-full" viewBox="0 0 1200 120" preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg">
            <polygon points="0,120 0,80 180,40 360,70 520,25 700,60 880,15 1060,50 1200,30 1200,120" fill="#2C3B2D"
                opacity="0.5" />
            <polygon points="0,120 0,95 250,65 450,85 650,45 850,75 1050,50 1200,70 1200,120" fill="#1E2A1F" />
        </svg>
        <div class="relative z-10 max-w-5xl mx-auto px-5 py-14">
            <span class="tag text-xs font-semibold uppercase text-moss tracking-widest block mb-4">Me joindre</span>
            <h1 class="font-display text-5xl md:text-6xl font-black italic text-linen leading-tight">
                On se<br><span class="text-moss">parle ?</span>
            </h1>
        </div>
    </section>

@endsection

@section('content')
    <main class="max-w-5xl mx-auto px-5 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <div class="lg:col-span-7">
                <p class="text-stone leading-relaxed mb-8">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Debitis suscipit, aut eveniet illo facere
                    possimus architecto veniam ullam corrupti consequatur.
                </p>

                <!-- Contacts -->
                <div class="space-y-4">
                    <a href="mailto:xxx@xxx.com"
                        class="contact-item flex items-center gap-5 p-5 bg-linen border-l-4 border-fog rounded-r-xl group">
                        <div class="w-10 h-10 rounded-full bg-moss/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-moss" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="tag text-xs font-semibold uppercase text-stone tracking-widest mb-0.5">Mail</p>
                            <p
                                class="font-display font-bold italic text-forest group-hover:text-moss transition-colors duration-200">
                                xxx@xxx.com</p>
                        </div>
                    </a>

                    <a href="tel:xxxxxxxxx"
                        class="contact-item flex items-center gap-5 p-5 bg-linen border-l-4 border-fog rounded-r-xl group">
                        <div class="w-10 h-10 rounded-full bg-earth/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-earth" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="tag text-xs font-semibold uppercase text-stone tracking-widest mb-0.5">Téléphone</p>
                            <p
                                class="font-display font-bold italic text-forest group-hover:text-earth transition-colors duration-200">
                                xxx xxx xxx</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Bloc citation -->
            <aside class="lg:col-span-5">
                <div class="bg-forest rounded-xl p-6 h-full flex flex-col justify-between">
                    <blockquote class="font-display text-xl italic text-linen leading-relaxed mb-6">
                        "Les montagnes ne se souviennent pas de toi. C'est pour ça qu'il faut y retourner."
                    </blockquote>
                    <div class="flex flex-wrap gap-2">
                        <span
                            class="tag text-xs font-semibold uppercase px-2.5 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#wild-life</span>
                        <span
                            class="tag text-xs font-semibold uppercase px-2.5 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#vegan</span>
                        <span
                            class="tag text-xs font-semibold uppercase px-2.5 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#trek</span>
                    </div>
                </div>
            </aside>

        </div>
    </main>
@endsection
