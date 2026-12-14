{{-- Layout publik tampilan baru "Meja Servis". Dipakai beranda dan galeri.
     Section: judul_penuh | title, description, canonical, og_type, og_image, content. Stack: kepala, scripts. --}}
@php
    use App\Support\Bahasa;
    use App\Support\Usaha;

    $judulHalaman = $__env->hasSection('judul_penuh')
        ? $__env->yieldContent('judul_penuh')
        : $__env->yieldContent('title').' · RapidTech.mrq';
    $home = Bahasa::route('home');
    $sekarang = now(); // zona waktu aplikasi: Asia/Jayapura (WIT)
    $bukaSekarang = $sekarang->hour >= 9 && $sekarang->hour < 22;

    $nav = [
        ['#services', 'Layanan'], ['#how', 'Cara Kerja'], ['#about', 'Tentang Kami'],
        ['#gallery', 'Galeri'], ['#faq', 'FAQ'], ['#location', 'Lokasi'],
    ];
    $tim = Usaha::tim();
    $layananModal = [
        'Konsultasi Umum',
        'Install Ulang OS',
        'Lisensi Windows 11 Pro',
        'Cleaning Internal',
        'Cleaning + Repasta',
        'Ganti Baterai',
        'Perbaikan Layar',
    ];
    $rtTeks = [
        'modeTerang' => __('Mode Terang'),
        'modeGelap' => __('Mode Gelap'),
        'bukaSampai' => __('Buka sampai 22.00'),
        'tutupBukaLagi' => __('Tutup, buka lagi 09.00'),
        'melayani' => __('Melayani area Merauke & sekitarnya'),
        'sedangTutup' => __('Sedang Tutup'),
        'chat' => __('Chat'),
        'rute' => __('Rute'),
        'perbesarFoto' => __('Klik foto untuk perbesar'),
        'waSalamLayanan' => __('Halo RapidTech, saya mau pesan layanan:'),
        'waSalamKonsul' => __('Halo RapidTech, saya mau konsultasi mengenai laptop saya.'),
        'waLabelMetode' => __('Metode pengantaran'),
        'waLabelAlamat' => __('Alamat / Patokan'),
        'waMetodeAntar' => __('Antar sendiri ke rumah teknisi'),
        'waMetodeJemput' => __('Jemput / Take Away oleh tim RapidTech'),
        'waMetodeKurir' => __('Kirim via kurir / ojek online'),
    ];
    $versiCss = @filemtime(public_path('css/situs.css')) ?: 1;
    $versiJs = @filemtime(public_path('js/situs.js')) ?: 1;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{!! $judulHalaman !!}</title>
    <meta name="description" content="@yield('description')" />
    <link rel="canonical" href="@yield('canonical', url()->current())" />
    @include('partials.hreflang')
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:site_name" content="RapidTech.mrq" />
    <meta property="og:title" content="{!! $judulHalaman !!}" />
    <meta property="og:description" content="@yield('description')" />
    <meta property="og:url" content="@yield('canonical', url()->current())" />
    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="theme-color" content="#1D4A44" />
    <link rel="icon" type="image/png" href="/images/logo.png" />

    {{-- Tema disetel sebelum halaman tampil supaya tidak berkedip --}}
    <script>try { if (localStorage.getItem('rapidtech-theme') === 'dark') document.documentElement.classList.add('gelap'); } catch (e) {}</script>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..900&family=Permanent+Marker&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="/css/situs.css?v={{ $versiCss }}" />
    @stack('kepala')
</head>
<body>
    <a href="#isi" class="sr-only">{{ __('Langsung ke isi') }}</a>

    <header class="kepala">
        <div class="wadah kepala__isi">
            <a href="{{ $home }}" class="merek" aria-label="RapidTech.mrq, {{ __('Beranda') }}">
                <img src="/images/logo.png" alt="" width="36" height="36" />
                <span class="merek__nama">RapidTech<span>.mrq</span></span>
            </a>

            <nav class="kepala__nav" aria-label="{{ __('Navigasi') }}">
                @foreach ($nav as [$href, $label])
                    <a href="{{ $home.$href }}">{{ __($label) }}</a>
                @endforeach
            </nav>

            <div class="kepala__aksi">
                <span class="status kepala__status" data-status="singkat" data-buka="{{ $bukaSekarang ? 1 : 0 }}">
                    <span class="status__titik"></span>
                    <span data-status-teks>{{ $bukaSekarang ? __('Buka sampai 22.00') : __('Tutup, buka lagi 09.00') }}</span>
                </span>
                <span class="kepala__bahasa">@include('partials.pilih-bahasa')</span>
                <button type="button" class="tombol-ikon kepala__tema" data-ganti-tema aria-label="{{ __('Ganti tema terang/gelap') }}" aria-pressed="false">
                    <svg class="ikon-bulan" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg class="ikon-matahari" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>
                <button type="button" class="tombol tombol--oranye tombol--kecil kepala__wa" data-buka-wa>
                    <i class="fa-brands fa-whatsapp"></i> {{ __('Chat tim kami') }}
                </button>
                <button type="button" class="tombol-ikon kepala__menu" data-menu aria-expanded="false" aria-controls="menu-hp" aria-label="{{ __('Buka menu') }}">
                    <svg class="ikon-buka" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg class="ikon-tutup" hidden width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
        </div>

        <div id="menu-hp" class="menu-hp" hidden>
            <div class="wadah menu-hp__isi">
                @foreach ($nav as [$href, $label])
                    <a href="{{ $home.$href }}">{{ __($label) }}</a>
                @endforeach
                <div class="menu-hp__bawah">
                    <button type="button" class="tombol tombol--oranye tombol--kecil" data-buka-wa>
                        <i class="fa-brands fa-whatsapp"></i> {{ __('Chat tim kami') }}
                    </button>
                    @include('partials.pilih-bahasa')
                    <button type="button" class="tombol tombol--garis tombol--kecil" data-ganti-tema aria-pressed="false">
                        <span data-label-tema>{{ __('Mode Gelap') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main id="isi">@yield('content')</main>

    <footer class="kaki">
        <div class="wadah kaki__isi">
            <div>
                <a href="{{ $home }}" class="merek">
                    <img src="/images/logo.png" alt="" width="36" height="36" />
                    <span class="merek__nama">RapidTech<span>.mrq</span></span>
                </a>
                <p class="kaki__desk">{{ __('Jasa servis laptop profesional untuk wilayah Merauke dan sekitarnya. Cepat, tuntas, dan bergaransi.') }}</p>
                <div class="kaki__sosial">
                    <button type="button" data-buka-wa aria-label="{{ __('Hubungi tim via WhatsApp') }}" title="{{ __('Pilih tim yang ingin dihubungi') }}">
                        <i class="fa-brands fa-whatsapp"></i>
                    </button>
                    <a href="https://www.instagram.com/rapidtech_mrq" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>
            </div>

            <div>
                <p class="kaki__judul">{{ __('Navigasi') }}</p>
                <ul class="kaki__daftar">
                    @foreach ([['#services', 'Layanan & Harga'], ['#how', 'Cara Kerja'], ['#about', 'Tentang Kami'], ['#garansi', 'Garansi & Data'], ['#guide', 'Panduan Website'], ['#faq', 'FAQ'], ['#contact', 'Butuh Bantuan']] as [$href, $label])
                        <li><a href="{{ $home.$href }}">{{ __($label) }}</a></li>
                    @endforeach
                    <li><a href="{{ Bahasa::route('galeri.index') }}">{{ __('Galeri Bukti Nyata Servis') }}</a></li>
                </ul>
            </div>

            <div>
                <p class="kaki__judul">{{ __('Layanan') }}</p>
                <ul class="kaki__daftar">
                    @foreach (['Install Ulang OS', 'Lisensi Windows 11 Pro', 'Cleaning Internal', 'Cleaning + Repasta', 'Ganti Baterai', 'Perbaikan Layar', 'Servis Keyboard'] as $svc)
                        <li>{{ __($svc) }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="jam">
                <span class="jam__label">{{ __('Jam Operasional') }}</span>
                <span class="jam__hari">{{ __('Senin – Minggu') }}</span>
                <span>{{ __('09.00 – 22.00 WIT') }}</span>
                <span class="status" data-status="kaki" data-buka="{{ $bukaSekarang ? 1 : 0 }}">
                    <span class="status__titik"></span>
                    <span data-status-teks>{{ $bukaSekarang ? __('Melayani area Merauke & sekitarnya') : __('Sedang Tutup') }}</span>
                </span>
            </div>
        </div>
        <div class="kaki__bawah">
            <div class="wadah">
                <span>&copy; {{ date('Y') }} RapidTech.mrq. {{ __('Hak cipta dilindungi.') }}</span>
                @include('partials.pilih-bahasa')
                <span>{{ __('Merauke, Papua Selatan') }}</span>
            </div>
        </div>
    </footer>

    {{-- Modal pesan layanan / pilih tim WhatsApp (dengan opsi antar-jemput & kurir) --}}
    <dialog id="modal-wa" class="modal-wa" aria-labelledby="modal-wa-judul">
        <div class="modal-wa__isi">
            <div class="modal-wa__kepala">
                <div>
                    <h2 id="modal-wa-judul" class="judul-kecil">{{ __('Pesan & Hubungi Tim') }}</h2>
                    <p>{{ __('Konsultasi gratis — bisa antar sendiri, jemput di tempat, atau via kurir') }}</p>
                </div>
                <button type="button" class="tombol-ikon" data-tutup-wa aria-label="{{ __('Tutup pop-up') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <div class="modal-wa__form">
                <label class="modal-wa__field">
                    <span class="modal-wa__label">{{ __('Keperluan / Layanan') }}</span>
                    <select id="modal-wa-layanan" class="modal-wa__input">
                        @foreach ($layananModal as $itemLayanan)
                            <option value="{{ $itemLayanan }}">{{ __($itemLayanan) }}</option>
                        @endforeach
                    </select>
                </label>

                <fieldset class="modal-wa__fieldset">
                    <legend class="modal-wa__label">{{ __('Cara Pengantaran Laptop (Take Away)') }}</legend>
                    <div class="opsi-antar">
                        <label class="opsi-antar__item">
                            <input type="radio" name="wa_metode" value="antar" checked />
                            <span>
                                <strong><i class="fa-solid fa-house-laptop" aria-hidden="true"></i> {{ __('Antar Sendiri') }}</strong>
                                <small>{{ __('Bawa langsung ke rumah teknisi (Bambu Pemali / Spadem)') }}</small>
                            </span>
                        </label>
                        <label class="opsi-antar__item">
                            <input type="radio" name="wa_metode" value="jemput" />
                            <span>
                                <strong><i class="fa-solid fa-motorcycle" aria-hidden="true"></i> {{ __('Jemput / Take Away Tim') }}</strong>
                                <small>{{ __('Sibuk? Tim kami datang jemput laptop ke tempatmu') }}</small>
                            </span>
                        </label>
                        <label class="opsi-antar__item">
                            <input type="radio" name="wa_metode" value="kurir" />
                            <span>
                                <strong><i class="fa-solid fa-box" aria-hidden="true"></i> {{ __('Kirim via Kurir / Ojol') }}</strong>
                                <small>{{ __('Kirim lewat ojek online atau kurir lokal ke titik terdekat') }}</small>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <div id="modal-wa-alamat-wrap" class="modal-wa__alamat" hidden>
                    <label class="modal-wa__field">
                        <span class="modal-wa__label">{{ __('Alamat / Patokan Penjemputan (opsional)') }}</span>
                        <input id="modal-wa-alamat" type="text" class="modal-wa__input"
                            placeholder="{{ __('Contoh: Jl. Brawijaya, dekat ...') }}" />
                    </label>
                    <p class="modal-wa__info">{{ __(config('rapidtech.antar.catatan_biaya')) }}</p>
                </div>
            </div>

            <div>
                <p class="modal-wa__label modal-wa__label--tim">{{ __('Pilih teknisi untuk kirim ke WhatsApp:') }}</p>
                <ul class="daftar-tim">
                    @foreach ($tim as $anggota)
                        <li>
                            <a href="https://wa.me/{{ $anggota['phone'] }}?text={{ rawurlencode(__('Halo RapidTech, saya mau konsultasi mengenai laptop saya')) }}"
                                data-wa-link data-phone="{{ $anggota['phone'] }}" target="_blank" rel="noopener noreferrer">
                                <span class="daftar-tim__inisial" aria-hidden="true">{{ strtoupper(substr($anggota['name'], 0, 1)) }}</span>
                                <span><strong>{{ $anggota['name'] }}</strong><span>{{ $anggota['display'] }}</span></span>
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <p class="modal-wa__catatan">{{ __('Nomormu hanya dipakai untuk urusan servis') }}</p>
        </div>
    </dialog>

    <script>window.RT_TEKS = @json($rtTeks);</script>
    <script src="/js/situs.js?v={{ $versiJs }}" defer></script>
    @stack('scripts')
</body>
</html>
