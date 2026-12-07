{{-- Pemilih bahasa ID / EN (tampilan baru). Link biasa supaya bisa dibuka di tab baru dan terbaca Google. --}}
@php $aktif = app()->getLocale(); @endphp
<span class="bahasa" role="group" aria-label="{{ $aktif === 'en' ? 'Language' : 'Bahasa' }}">
    @foreach (\App\Support\Bahasa::DAFTAR as $kode => $nama)
        @if ($kode === $aktif)
            <span aria-current="true" title="{{ $nama }}">{{ strtoupper($kode) }}</span>
        @else
            <a href="{{ \App\Support\Bahasa::url($kode) }}" hreflang="{{ $kode }}" lang="{{ $kode }}" title="{{ $nama }}">{{ strtoupper($kode) }}</a>
        @endif
    @endforeach
</span>
