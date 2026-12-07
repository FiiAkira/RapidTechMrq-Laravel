{{-- Kartu grid gaya Instagram. Variabel: $post --}}
<a href="{{ \App\Support\Bahasa::route('galeri.show', $post) }}"
    class="group relative block aspect-square overflow-hidden rounded-xl sm:rounded-2xl bg-brand-card border border-brand-border">
    <img src="{{ $post->fotoUrl() }}" alt="{{ $post->ringkasan(100) }}" loading="lazy"
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
    <span class="absolute top-2 left-2 sm:top-3 sm:left-3 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full bg-black/60 backdrop-blur text-[10px] sm:text-[11px] font-semibold text-white">
        {{ __($post->layanan) }}
    </span>
    @if ($post->foto_sebelum)
        <span class="absolute top-2 right-2 sm:top-3 sm:right-3 w-7 h-7 rounded-full bg-black/60 backdrop-blur flex items-center justify-center text-white text-xs" title="{{ __('Ada foto sebelum/sesudah') }}">
            <i class="fa-solid fa-code-compare"></i>
        </span>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
        <p class="text-white text-xs sm:text-sm leading-snug line-clamp-2">{{ $post->ringkasan(110) }}</p>
    </div>
</a>
