{{-- Detail postingan galeri, tampilan baru --}}
@extends('layouts.site')
@section('title', __($post->layanan).': '.$post->ringkasan(50))
@section('description', $post->ringkasan(155))
@section('og_type', 'article')
@section('og_image', $post->fotoUrl())

@php
    $link = \App\Support\Bahasa::route('galeri.show', $post);
    $galeri = \App\Support\Bahasa::route('galeri.index');
    $teksShare = $post->ringkasan(120)."\n\n".__('Lihat hasil servis RapidTech.mrq: :link', ['link' => $link]);
    $teksOrder = __('Halo RapidTech, saya lihat postingan ":layanan" di website (:link). Laptop saya juga mau diservis seperti ini.', ['layanan' => __($post->layanan), 'link' => $link]);
@endphp

@section('content')
    {{-- HP: bilah kembali yang selalu terlihat saat menggulir --}}
    <div class="bilah-kembali">
        <a href="{{ $galeri }}" data-kembali class="tombol-ikon" aria-label="{{ __('Kembali') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
        </a>
        <div class="bilah-kembali__teks">
            <strong>{{ __('Kembali') }}</strong>
            <span>{{ __('Galeri') }}, {{ __($post->layanan) }}</span>
        </div>
        <a href="{{ $galeri }}" class="tombol tombol--garis tombol--kecil">{{ __('Semua') }}</a>
    </div>

    <section class="wadah" style="padding-block: var(--s-6) var(--s-9);">
        <a href="{{ $galeri }}" data-kembali class="kembali-desktop">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
            {{ __('Kembali') }}
        </a>

        <article class="postingan">
            <div class="postingan__foto" id="foto-wrap">
                <img src="{{ $post->fotoUrl() }}" alt="{{ $post->ringkasan(100) }}" />
                @if ($post->foto_sebelum)
                    <img id="foto-sebelum" class="postingan__sebelum" src="{{ $post->fotoSebelumUrl() }}" alt="{{ __('Kondisi sebelum servis') }}" style="clip-path: inset(0 50% 0 0)" />
                    <div id="garis" class="postingan__garis" style="left:50%">
                        <span class="postingan__pegangan"><i class="fa-solid fa-left-right" aria-hidden="true"></i></span>
                    </div>
                    <span class="postingan__label postingan__label--sebelum">{{ __('Sebelum') }}</span>
                    <span class="postingan__label postingan__label--sesudah">{{ __('Sesudah') }}</span>
                    <input id="geser" class="postingan__geser" type="range" min="0" max="100" value="50" aria-label="{{ __('Geser untuk membandingkan sebelum dan sesudah') }}" />
                @endif
            </div>

            <div class="postingan__panel">
                <header class="postingan__kepala">
                    <img src="/images/logo.png" alt="" />
                    <div>
                        <strong>rapidtech.mrq</strong>
                        <small>{{ __('Merauke, Papua Selatan') }}</small>
                    </div>
                    <a href="{{ \App\Support\Bahasa::route('galeri.index', ['layanan' => $post->layanan]) }}" class="tag-layanan">{{ __($post->layanan) }}</a>
                </header>

                <div class="postingan__caption">
                    <p class="postingan__teks">{{ $post->captionTampil() }}</p>
                    <time class="postingan__tanggal" datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->locale(app()->getLocale())->translatedFormat(\App\Support\Bahasa::en() ? 'F j, Y' : 'd F Y') }}</time>
                </div>

                <div class="postingan__aksi">
                    <div class="postingan__baris">
                        <button type="button" id="btn-share" class="tombol tombol--garis tombol--kecil">
                            <i class="fa-regular fa-paper-plane" aria-hidden="true"></i> {{ __('Bagikan') }}
                        </button>
                        <a href="https://wa.me/?text={{ rawurlencode($teksShare) }}" target="_blank" rel="noopener noreferrer" class="tombol-ikon" title="{{ __('Kirim ke WhatsApp') }}" aria-label="{{ __('Kirim ke WhatsApp') }}">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        </a>
                        <button type="button" id="btn-copy" class="tombol-ikon" title="{{ __('Salin link') }}" aria-label="{{ __('Salin link') }}">
                            <i class="fa-solid fa-link" aria-hidden="true"></i>
                        </button>
                    </div>
                    <p id="copy-info" class="postingan__info" role="status" hidden><i class="fa-solid fa-check" aria-hidden="true"></i> {{ __('Link disalin') }}</p>
                    <a href="https://wa.me/6282199547682?text={{ rawurlencode($teksOrder) }}" target="_blank" rel="noopener noreferrer" class="tombol tombol--oranye">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> {{ __('Mau servis seperti ini') }}
                    </a>
                </div>
            </div>
        </article>

        @if ($lainnya->isNotEmpty())
            <div style="margin-top: var(--s-8);">
                <div class="galeri-bawah" style="margin: 0 0 var(--s-5); padding: 0; border: 0;">
                    <h2 class="judul-kecil">{{ __('Postingan lainnya') }}</h2>
                    <a href="{{ $galeri }}" class="tautan">{{ __('Lihat semua') }}</a>
                </div>
                <div class="grid-karya">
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
            // Kembali: kalau datang dari website ini, kembali ke posisi sebelumnya. Kalau dari link yang dibagikan, ke galeri.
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
                var tampil = function () { info.hidden = false; setTimeout(function () { info.hidden = true; }, 2000); };
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(link).then(tampil);
                } else {
                    var t = document.createElement('textarea'); t.value = link; document.body.appendChild(t);
                    t.select(); document.execCommand('copy'); t.remove(); tampil();
                }
            }
            document.getElementById('btn-copy').addEventListener('click', salin);
            document.getElementById('btn-share').addEventListener('click', function () {
                if (navigator.share) navigator.share({ title: judul, text: teks, url: link }).catch(function () {});
                else salin();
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
