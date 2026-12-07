@extends('layouts.site')
@section('title', $layanan ? __('Galeri :layanan', ['layanan' => __($layanan)]) : __('Galeri Bukti Nyata Servis'))
@section('description', __('Foto asli hasil servis laptop RapidTech.mrq di Merauke: cleaning, repasta, install ulang, ganti baterai, dan perbaikan layar.'))

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-12 pb-4">
        <div class="text-center mb-10">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full border border-blue-600/30 bg-blue-600/10 text-blue-400 text-xs font-mono font-medium tracking-widest uppercase">
                <i class="fa-solid fa-images text-[10px]"></i> {{ __('Galeri Hasil Kerja') }}
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">{{ __('Bukti Nyata Servis Kami') }}</h1>
            <p class="mt-3 text-brand-muted max-w-xl mx-auto">{{ __('Foto asli dari laptop pelanggan yang kami tangani. Klik postingan untuk melihat cerita lengkapnya.') }}</p>
        </div>

        @if (count($filter) > 1)
            <div class="flex gap-2 overflow-x-auto pb-2 mb-8 sm:justify-center -mx-4 px-4 sm:mx-0 sm:px-0">
                <a href="{{ \App\Support\Bahasa::route('galeri.index') }}"
                    class="shrink-0 px-4 py-2 rounded-full text-sm font-semibold border transition {{ $layanan ? 'border-brand-border text-brand-muted hover:text-brand-text' : 'border-blue-500 bg-blue-600 text-white' }}">{{ __('Semua') }}</a>
                @foreach ($filter as $f)
                    <a href="{{ \App\Support\Bahasa::route('galeri.index', ['layanan' => $f]) }}"
                        class="shrink-0 px-4 py-2 rounded-full text-sm font-semibold border transition {{ $layanan === $f ? 'border-blue-500 bg-blue-600 text-white' : 'border-brand-border text-brand-muted hover:text-brand-text' }}">{{ __($f) }}</a>
                @endforeach
            </div>
        @endif

        @if ($posts->isEmpty())
            <div class="rounded-2xl border border-dashed border-brand-border p-12 text-center text-brand-muted">
                <i class="fa-solid fa-camera text-2xl mb-3"></i>
                <p>{{ $layanan ? __('Belum ada postingan untuk :layanan.', ['layanan' => __($layanan)]) : __('Belum ada postingan.') }} {{ __('Sementara itu, lihat proses servis kami di') }}
                    <a href="https://www.instagram.com/rapidtech_mrq" class="text-blue-400 hover:underline" target="_blank" rel="noopener noreferrer">Instagram</a>.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 sm:gap-4">
                @foreach ($posts as $post)
                    @include('partials.post-card', ['post' => $post])
                @endforeach
            </div>
            <div class="mt-10">{{ $posts->links('partials.pagination') }}</div>
        @endif
    </section>
@endsection
