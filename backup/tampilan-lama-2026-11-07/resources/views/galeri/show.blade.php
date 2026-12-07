@extends('layouts.site')
@section('title', __($post->layanan).': '.$post->ringkasan(50))
@section('description', $post->ringkasan(155))
@section('og_type', 'article')
@section('og_image', $post->fotoUrl())

@php
    $link = \App\Support\Bahasa::route('galeri.show', $post);
    $teksShare = $post->ringkasan(120)."\n\n".__('Lihat hasil servis RapidTech.mrq: :link', ['link' => $link]);
    $teksOrder = __('Halo RapidTech, saya lihat postingan ":layanan" di website (:link). Laptop saya juga mau diservis seperti ini.', ['layanan' => __($post->layanan), 'link' => $link]);
@endphp

@section('content')
    <section class="max-w-6xl mx-auto px-0 sm:px-6 pt-0 sm:pt-10">
        {{-- HP: bilah kembali yang selalu terlihat saat menggulir --}}
        <div class="sm:hidden sticky top-16 z-30 flex items-center gap-3 px-3 py-2.5 border-b border-brand-border bg-brand-dark/90 backdrop-blur">
            <a href="{{ \App\Support\Bahasa::route('galeri.index') }}" data-kembali aria-label="{{ __('Kembali') }}"
                class="w-10 h-10 shrink-0 inline-flex items-center justify-center rounded-xl border border-brand-border bg-brand-card text-brand-text active:scale-95 transition">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div class="min-w-0">
                <p class="text-sm font-bold leading-tight">{{ __('Kembali') }}</p>
                <p class="text-[11px] text-brand-muted truncate">{{ __('Galeri') }} · {{ __($post->layanan) }}</p>
            </div>
            <a href="{{ \App\Support\Bahasa::route('galeri.index') }}" class="ml-auto shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-blue-400 hover:bg-blue-600/10">
                <i class="fa-solid fa-table-cells-large"></i> {{ __('Semua') }}
            </a>
        </div>

        {{-- Desktop --}}
        <a href="{{ \App\Support\Bahasa::route('galeri.index') }}" data-kembali class="hidden sm:inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-text mb-6">
            <i class="fa-solid fa-arrow-left text-xs"></i> {{ __('Kembali') }}
        </a>

        <article class="grid grid-cols-1 lg:grid-cols-5 sm:rounded-2xl border-y sm:border border-brand-border bg-brand-card overflow-hidden">

            {{-- Foto (dengan slider sebelum/sesudah kalau ada) --}}
            <div class="lg:col-span-3 relative bg-black select-none" id="foto-wrap">
                <img src="{{ $post->fotoUrl() }}" alt="{{ $post->ringkasan(100) }}"
                    class="w-full aspect-square object-cover" />

                @if ($post->foto_sebelum)
                    <img id="foto-sebelum" src="{{ $post->fotoSebelumUrl() }}" alt="{{ __('Kondisi sebelum servis') }}"
                        class="absolute inset-0 w-full h-full object-cover" style="clip-path: inset(0 50% 0 0)" />
                    <div id="garis" class="absolute inset-y-0 w-0.5 bg-white/90 shadow pointer-events-none" style="left:50%">
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white text-blue-700 flex items-center justify-center shadow-lg">
                            <i class="fa-solid fa-left-right text-sm"></i>
                        </div>
                    </div>
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/65 text-white text-[11px] font-bold uppercase tracking-wide">{{ __('Sebelum') }}</span>
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-blue-600/90 text-white text-[11px] font-bold uppercase tracking-wide">{{ __('Sesudah') }}</span>
                    <input id="geser" type="range" min="0" max="100" value="50" aria-label="{{ __('Geser untuk membandingkan sebelum dan sesudah') }}"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-ew-resize" />
                @endif
            </div>

            {{-- Panel postingan --}}
            <div class="lg:col-span-2 flex flex-col">
                <header class="flex items-center gap-3 px-5 py-4 border-b border-brand-border">
                    <img src="/images/logo.png" alt="" class="w-9 h-9 rounded-full object-cover ring-2 ring-blue-500/40" />
                    <div class="leading-tight">
                        <p class="text-sm font-bold">rapidtech.mrq</p>
                        <p class="text-[11px] text-brand-muted">{{ __('Merauke, Papua Selatan') }}</p>
                    </div>
                    <a href="{{ \App\Support\Bahasa::route('galeri.index', ['layanan' => $post->layanan]) }}"
                        class="ml-auto px-2.5 py-1 rounded-full border border-blue-600/30 bg-blue-600/10 text-blue-400 text-[11px] font-semibold hover:bg-blue-600/20 transition">
                        {{ __($post->layanan) }}
                    </a>
                </header>

                <div class="px-5 py-5 flex-1">
                    <p class="text-sm leading-relaxed text-brand-text whitespace-pre-line">{{ $post->captionTampil() }}</p>
                    <p class="mt-4 text-[11px] font-mono uppercase tracking-wider text-brand-muted">
                        {{ $post->created_at->locale(app()->getLocale())->translatedFormat(\App\Support\Bahasa::en() ? 'F j, Y' : 'd F Y') }}
                    </p>
                </div>

                {{-- Aksi share --}}
                <div class="px-5 py-4 border-t border-brand-border">
                    <div class="flex items-center gap-2">
                        <button type="button" id="btn-share"
                            class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 rounded-xl border border-brand-border text-sm font-semibold hover:border-blue-500 hover:text-blue-400 transition">
                            <i class="fa-regular fa-paper-plane"></i> {{ __('Bagikan') }}
                        </button>
                        <a href="https://wa.me/?text={{ rawurlencode($teksShare) }}" target="_blank" rel="noopener noreferrer" title="{{ __('Kirim ke WhatsApp') }}"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-xl border border-brand-border text-green-400 hover:border-green-500 transition">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                        </a>
                        <button type="button" id="btn-copy" title="{{ __('Salin link') }}"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-xl border border-brand-border text-brand-muted hover:text-brand-text hover:border-blue-500 transition">
                            <i class="fa-solid fa-link"></i>
                        </button>
                    </div>
                    <p id="copy-info" class="hidden mt-2 text-xs text-green-400"><i class="fa-solid fa-check mr-1"></i>{{ __('Link disalin') }}</p>

                    <a href="https://wa.me/6282199547682?text={{ rawurlencode($teksOrder) }}" target="_blank" rel="noopener noreferrer"
                        class="mt-3 w-full inline-flex items-center justify-center gap-2 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition shadow-md shadow-blue-600/30">
                        <i class="fa-brands fa-whatsapp"></i> {{ __('Mau servis seperti ini') }}
                    </a>
                </div>
            </div>
        </article>

        @if ($lainnya->isNotEmpty())
            <div class="px-4 sm:px-0 mt-14">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-extrabold tracking-tight">{{ __('Postingan lainnya') }}</h2>
                    <a href="{{ \App\Support\Bahasa::route('galeri.index') }}" class="text-sm text-blue-400 hover:underline">{{ __('Lihat semua') }}</a>
                </div>
                <div class="grid grid-cols-3 gap-2 sm:gap-4">
                    @foreach ($lainnya as $p)
                        @include('partials.post-card', ['post' => $p])
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            // Tombol kembali: kalau datang dari halaman website ini (beranda / galeri), kembali ke posisi
            // sebelumnya. Kalau dibuka dari link yang dibagikan, arahkan ke halaman galeri.
            document.querySelectorAll('[data-kembali]').forEach(function (a) {
                a.addEventListener('click', function (e) {
                    try {
                        if (document.referrer && new URL(document.referrer).origin === location.origin && history.length > 1) {
                            e.preventDefault();
                            history.back();
                        }
                    } catch (err) {}
                });
            });

            var link = @json($link);
            var judul = @json(__($post->layanan).' · RapidTech.mrq');
            var teks = @json($post->ringkasan(120));

            function salin() {
                var info = document.getElementById('copy-info');
                var tampil = function () { info.classList.remove('hidden'); setTimeout(function () { info.classList.add('hidden'); }, 2000); };
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(link).then(tampil);
                } else {
                    var t = document.createElement('textarea'); t.value = link; document.body.appendChild(t);
                    t.select(); document.execCommand('copy'); t.remove(); tampil();
                }
            }

            document.getElementById('btn-copy').addEventListener('click', salin);
            document.getElementById('btn-share').addEventListener('click', function () {
                // HP: buka menu share bawaan (WA, IG Story, Telegram, dll). Laptop: salin link.
                if (navigator.share) {
                    navigator.share({ title: judul, text: teks, url: link }).catch(function () {});
                } else {
                    salin();
                }
            });

            var geser = document.getElementById('geser');
            if (geser) {
                var sebelum = document.getElementById('foto-sebelum');
                var garis = document.getElementById('garis');
                geser.addEventListener('input', function () {
                    sebelum.style.clipPath = 'inset(0 ' + (100 - geser.value) + '% 0 0)';
                    garis.style.left = geser.value + '%';
                });
            }
        })();
    </script>
@endpush
