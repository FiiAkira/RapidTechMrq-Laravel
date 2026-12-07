{{-- Galeri publik, tampilan baru --}}
@extends('layouts.site')
@section('title', $layanan ? __('Galeri :layanan', ['layanan' => __($layanan)]) : __('Galeri Bukti Nyata Servis'))
@section('description', __('Foto asli hasil servis laptop RapidTech.mrq di Merauke: cleaning, repasta, install ulang, ganti baterai, dan perbaikan layar.'))

@section('content')
    <section class="bagian wadah" aria-labelledby="judul-galeri">
        <div class="kepala-bagian kepala-bagian--sisi">
            <h1 id="judul-galeri" class="judul-bagian">{{ __('Bukti Nyata Servis Kami') }}</h1>
            <p class="teks-pendukung">{{ __('Foto asli dari laptop pelanggan yang kami tangani. Klik postingan untuk melihat cerita lengkapnya.') }}</p>
        </div>

        @if (count($filter) > 1)
            <nav class="saringan" aria-label="{{ __('Saring berdasarkan layanan') }}">
                <a href="{{ \App\Support\Bahasa::route('galeri.index') }}" @if (! $layanan) aria-current="page" @endif>{{ __('Semua') }}</a>
                @foreach ($filter as $f)
                    <a href="{{ \App\Support\Bahasa::route('galeri.index', ['layanan' => $f]) }}" @if ($layanan === $f) aria-current="page" @endif>{{ __($f) }}</a>
                @endforeach
            </nav>
        @endif

        @if ($posts->isEmpty())
            <div class="kosong">
                <p>{{ $layanan ? __('Belum ada postingan untuk :layanan.', ['layanan' => __($layanan)]) : __('Belum ada postingan.') }}
                    {{ __('Sementara itu, lihat proses servis kami di') }}
                    <a href="https://www.instagram.com/rapidtech_mrq" class="tautan" target="_blank" rel="noopener noreferrer">Instagram</a>.</p>
            </div>
        @else
            <div class="grid-karya">
                @foreach ($posts as $post)
                    @include('partials.post-card', ['post' => $post])
                @endforeach
            </div>
            {{ $posts->links('partials.pagination') }}
        @endif
    </section>
@endsection
