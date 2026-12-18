@extends('layouts.app')

@section('title', 'Qui je suis')

@section('hero')
    <section class="bg-bark relative overflow-hidden">
        <svg class="absolute bottom-0 left-0 w-full opacity-30" viewBox="0 0 1200 100" preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg">
            <polygon points="0,100 0,60 200,30 400,55 600,15 800,45 1000,20 1200,50 1200,100" fill="#2C3B2D" />
        </svg>
        <div class="relative z-10 max-w-5xl mx-auto px-5 py-14 flex flex-col md:flex-row items-start md:items-end gap-8">
            <div class="flex-1">
                <span class="tag text-xs font-semibold uppercase text-moss tracking-widest block mb-4">À propos</span>
                <h1 class="font-display text-5xl md:text-6xl font-black italic text-linen leading-tight">
                    Qui je<br><span class="text-moss">suis…</span>
                </h1>
            </div>
            <!-- Médaillon décoratif -->
            <div
                class="w-32 h-32 rounded-full border-4 border-moss/40 bg-forest/60 flex items-center justify-center flex-shrink-0">
                <svg class="w-14 h-14 text-moss" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
        </div>
    </section>

@endsection

@section('content')
    <main class="max-w-5xl mx-auto px-5 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <div class="lg:col-span-7 space-y-5 text-stone leading-relaxed">
                <p class="text-lg">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Debitis suscipit, aut eveniet illo facere
                    possimus architecto veniam ullam corrupti consequatur, animi laudantium, quaerat sint sapiente libero
                    nostrum impedit. Vitae, reiciendis.
                </p>
                <p>
                    Debitis enim illum quidem minus iusto voluptates quibusdam delectus vero illo nulla quos ratione nemo,
                    ipsa natus odit voluptas expedita rerum repellat tempore libero! Maxime, nesciunt?
                </p>
                <p>
                    Aut consectetur laudantium sunt optio harum doloribus accusantium eligendi nulla. Quidem, labore eos
                    sequi expedita, dicta iure deleniti eius, debitis quisquam magnam officiis!
                </p>
                <div class="pt-4">
                    <a href="{{ route('contacts') }}"
                        class="inline-flex items-center gap-2 tag text-xs font-semibold uppercase bg-forest text-linen px-5 py-3 rounded-sm hover:bg-bark transition-colors duration-200 group">
                        Me contacter
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform duration-200" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Valeurs -->
            <aside class="lg:col-span-5 space-y-4">
                <div class="bg-moss/10 border border-moss/20 rounded-xl p-5">
                    <p class="tag text-xs font-semibold uppercase text-moss tracking-widest mb-4">Mes engagements</p>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-moss mt-2 flex-shrink-0"></span>
                            <span class="text-sm text-stone leading-relaxed">Randonnée sans laisser de traces</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-moss mt-2 flex-shrink-0"></span>
                            <span class="text-sm text-stone leading-relaxed">Alimentation 100% végétale en bivouac</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-moss mt-2 flex-shrink-0"></span>
                            <span class="text-sm text-stone leading-relaxed">Observation sans déranger la faune</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-moss mt-2 flex-shrink-0"></span>
                            <span class="text-sm text-stone leading-relaxed">Matériel éco-responsable et durable</span>
                        </li>
                    </ul>
                </div>
            </aside>

        </div>
    </main>
@endsection
