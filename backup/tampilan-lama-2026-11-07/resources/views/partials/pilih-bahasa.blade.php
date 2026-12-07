{{-- Pemilih bahasa ID / EN. Link biasa (bukan JavaScript), jadi bisa dibuka di tab baru dan terbaca Google.
     Parameter opsional: $ringkas = true -> satu tombol kecil berisi kode bahasa lainnya (untuk header HP). --}}
@php
    $aktif = app()->getLocale();
    $ringkas = $ringkas ?? false;
@endphp
@if ($ringkas)
    @php $lain = $aktif === 'en' ? 'id' : 'en'; @endphp
    <a href="{{ \App\Support\Bahasa::url($lain) }}" hreflang="{{ $lain }}" lang="{{ $lain }}"
        title="{{ $lain === 'en' ? 'Switch to English' : 'Ganti ke Bahasa Indonesia' }}"
        aria-label="{{ $lain === 'en' ? 'Switch to English' : 'Ganti ke Bahasa Indonesia' }}"
        class="flex items-center justify-center gap-1 h-9 px-2.5 rounded-lg text-[11px] font-bold tracking-wide
               text-brand-muted hover:text-brand-text hover:bg-brand-border transition">
        <i class="fa-solid fa-globe text-xs text-brand-blue"></i>{{ strtoupper($lain) }}
    </a>
@else
    <div class="flex items-center p-0.5 rounded-lg border border-brand-border text-[11px] font-bold tracking-wide"
        role="group" aria-label="{{ $aktif === 'en' ? 'Language' : 'Bahasa' }}">
        @foreach (\App\Support\Bahasa::DAFTAR as $kode => $nama)
            @if ($kode === $aktif)
                <span aria-current="true" title="{{ $nama }}"
                    class="px-2.5 py-1 rounded-md bg-blue-600 text-white">{{ strtoupper($kode) }}</span>
            @else
                <a href="{{ \App\Support\Bahasa::url($kode) }}" hreflang="{{ $kode }}" lang="{{ $kode }}" title="{{ $nama }}"
                    class="px-2.5 py-1 rounded-md text-brand-muted hover:text-brand-text transition">{{ strtoupper($kode) }}</a>
            @endif
        @endforeach
    </div>
@endif
