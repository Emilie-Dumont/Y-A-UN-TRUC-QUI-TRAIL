  {{-- Carte d'un post : attend une variable $post --}}
  <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
      <span
          class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">{{ $post->category->name }}</span>
      <h2
          class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
          {{ $post->title }}
      </h2>
      <p class="text-stone text-sm leading-relaxed mb-4">
          {{-- On utilise la fonction Str::limit pour tronquer le contenu du post à 120 caractères, et strip_tags pour enlever les balises HTML --}}
          {{ Str::limit(strip_tags($post->content), 120) }}
      </p>
      <a href="{{ route('posts.show', [$post->id, Str::slug($post->title)]) }}"
          class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
          Lire
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
          </svg>
      </a>
  </article>
