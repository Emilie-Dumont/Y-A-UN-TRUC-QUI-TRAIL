{{-- Carte d'un produit : attend une variable $product --}}
<article class="bg-linen border border-fog rounded-xl overflow-hidden card-lift group flex flex-col">
    <div class="h-40 bg-stone/40 relative overflow-hidden flex-shrink-0">
        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 300 160" xmlns="http://www.w3.org/2000/svg"
            preserveAspectRatio="xMidYMid slice">
            <rect width="300" height="160" fill="#3D5040" />
            <circle cx="60" cy="40" r="60" fill="#2C3B2D" opacity="0.7" />
            <circle cx="220" cy="100" r="80" fill="#4A6040" opacity="0.6" />
        </svg>
        <span
            class="absolute top-3 left-3 tag text-xs font-semibold uppercase px-2.5 py-1 bg-moss text-forest rounded-sm">{{ $product->category->name }}</span>
    </div>
    <div class="p-5 flex flex-col flex-1">
        <h2
            class="font-display text-lg font-bold italic leading-snug mb-2 group-hover:text-moss transition-colors duration-200">
            {{ $product->name }}
        </h2>
        <p class="text-stone text-sm leading-relaxed mb-4 line-clamp-3">
            {{ $product->description }}
        </p>
        <div class="flex items-center justify-between mt-auto">
            <span
                class="font-display text-xl font-bold text-earth">{{ number_format($product->price, 2, ',', ' ') }}&nbsp;€</span>
            <a href="{{ route('products.show', [$product->id, Str::slug( $product->name )]) }}"
                class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                Voir
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</article>
