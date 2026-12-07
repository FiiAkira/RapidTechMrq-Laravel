{{-- Kartu postingan galeri (tampilan baru). Variabel: $post --}}
<a href="{{ \App\Support\Bahasa::route('galeri.show', $post) }}" class="kartu-karya">
    <span class="kartu-karya__foto">
        <img src="{{ $post->fotoUrl() }}" alt="{{ $post->ringkasan(100) }}" loading="lazy" />
        <span class="kartu-karya__tag">{{ __($post->layanan) }}</span>
        @if ($post->foto_sebelum)
            <span class="kartu-karya__banding" title="{{ __('Ada foto sebelum/sesudah') }}"><i class="fa-solid fa-code-compare" aria-hidden="true"></i><span class="sr-only">{{ __('Ada foto sebelum/sesudah') }}</span></span>
        @endif
    </span>
    <span class="kartu-karya__teks">{{ $post->ringkasan(110) }}</span>
</a>
