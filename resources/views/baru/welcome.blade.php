{{-- Beranda tampilan baru "Meja Servis". Data & fitur sama dengan tampilan lama (resources/views/welcome.blade.php). --}}
@extends('layouts.site')

@php
    use App\Support\Bahasa;
    use App\Support\Usaha;

    $jumlahLaptop = Usaha::laptopDitangani();
    $videos = Usaha::video();

    $metaDesc = __('Servis laptop di Merauke: install ulang Windows, cleaning, repasta, ganti baterai, dan perbaikan layar. Diagnosa gratis, garansi 2 bulan, buka setiap hari 09.00-22.00 WIT.');
    $canon = secure_url(Bahasa::en() ? '/en' : '/');
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => 'RapidTech.mrq',
        'description' => $metaDesc,
        'url' => $canon,
        'image' => secure_url('/images/logo.png'),
        'telephone' => '+6282199547682',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jalur 2, Bambu Pemali',
            'addressLocality' => 'Merauke',
            'addressRegion' => 'Papua Selatan',
            'postalCode' => '99614',
            'addressCountry' => 'ID',
        ],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => -8.506302, 'longitude' => 140.392217],
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => '09:00',
            'closes' => '22:00',
        ]],
        'sameAs' => ['https://www.instagram.com/rapidtech_mrq'],
    ];
    $wa = fn (string $pesan) => 'https://wa.me/6282199547682?text='.rawurlencode(__($pesan));

    // Daftar harga (sama dengan kartu layanan di tampilan lama)
    $layanan = [
        ['nama' => 'Install Ulang OS', 'desk' => 'Windows 10 / 11 bersih. Termasuk driver dasar, aktivasi trial, dan setup awal.',
            'label' => 'Mulai dari', 'harga' => 'Rp 100k', 'pesan' => 'Halo RapidTech, saya mau order jasa Install Ulang OS', 'tombol' => 'Pesan Sekarang'],
        ['nama' => 'Lisensi Windows 11 Pro', 'desk' => 'Aktivasi permanen Windows 11 Pro original. Tidak akan expired dan tetap aktif setelah reset.',
            'label' => 'Harga', 'harga' => 'Rp 150k', 'pesan' => 'Halo RapidTech, saya mau order jasa Lisensi Windows 11 Pro', 'tombol' => 'Pesan Sekarang'],
        ['nama' => 'Cleaning Internal', 'desk' => 'Bersihkan debu di kipas, heatsink, dan komponen internal agar sirkulasi udara optimal.',
            'label' => 'Harga', 'harga' => 'Rp 50k', 'pesan' => 'Halo RapidTech, saya mau order jasa Cleaning Internal', 'tombol' => 'Pesan Sekarang'],
        ['nama' => 'Cleaning + Repasta', 'desk' => 'Cleaning menyeluruh ditambah penggantian thermal paste CPU/GPU untuk suhu optimal dan performa maksimal.',
            'label' => 'Harga', 'harga' => 'Rp 150k', 'coret' => 'Rp 200k', 'hemat' => '25%', 'unggulan' => true,
            'pesan' => 'Halo RapidTech, saya mau order jasa Cleaning dan Repasta', 'tombol' => 'Pesan Sekarang'],
        ['nama' => 'Ganti Baterai', 'desk' => 'Baterai cepat habis, menggembung, atau tidak mau mengisi. Kami cek kondisinya dulu, lalu carikan baterai yang cocok untuk tipe laptopmu.',
            'label' => 'Harga', 'harga' => 'Cek Unit', 'catatan' => 'Diagnosa gratis', 'pesan' => 'Halo RapidTech, saya mau tanya harga ganti baterai laptop', 'tombol' => 'Tanya Harga'],
        ['nama' => 'Perbaikan Layar', 'desk' => 'Layar bergaris, berkedip, retak, atau tidak tampil. Kami pastikan dulu sumber masalahnya di panel, kabel, atau komponen lain sebelum memberi harga.',
            'label' => 'Harga', 'harga' => 'Cek Unit', 'catatan' => 'Diagnosa gratis', 'pesan' => 'Halo RapidTech, saya mau tanya harga perbaikan layar laptop', 'tombol' => 'Tanya Harga'],
    ];

    $steps = [
        ['num' => '01', 'title' => 'Konsultasi', 'desc' => 'Ceritakan keluhan laptopmu via WhatsApp atau langsung datang ke tempat kami. Gratis, tanpa biaya diagnosa awal.'],
        ['num' => '02', 'title' => 'Diagnosa', 'desc' => 'Teknisi kami memeriksa kondisi hardware & software secara menyeluruh, lalu memberikan estimasi biaya sebelum pengerjaan dimulai.'],
        ['num' => '03', 'title' => 'Pengerjaan', 'desc' => 'Servis dikerjakan langsung oleh teknisi berpengalaman. Kamu bisa menunggu atau meninggalkan laptopmu — estimasi selesai dikirim via WA.'],
        ['num' => '04', 'title' => 'Selesai & Garansi', 'desc' => 'Laptop diserahkan kembali beserta laporan singkat hasil servis. Garansi 2 bulan berlaku: kalau masalah muncul karena pengerjaan kami, kami tanggung jawab.'],
    ];

    $values = [
        ['title' => 'Biaya disepakati di depan', 'desc' => 'Estimasi diberikan setelah diagnosa. Tidak ada pengerjaan sebelum kamu setuju.'],
        ['title' => 'Dikerjakan di tempat kami', 'desc' => 'Laptopmu tidak dioper ke pihak lain. Kamu boleh menunggu atau menitipkan.'],
        ['title' => 'Garansi 2 bulan', 'desc' => 'Kalau masalah muncul karena pengerjaan kami, kami perbaiki tanpa biaya.'],
    ];

    // TODO tim: isi 'foto' dengan path foto asli (misal /images/team/lutfi.jpg) dan 'peran'. Kalau kosong, tampil inisial.
    $crew = [
        ['name' => 'Naufal', 'peran' => '', 'foto' => null],
        ['name' => 'Lutfi', 'peran' => '', 'foto' => null],
        ['name' => 'Wawan', 'peran' => '', 'foto' => null],
        ['name' => 'Erza', 'peran' => '', 'foto' => null],
    ];

    $covered = [
        'Masalah yang muncul akibat pengerjaan kami, misalnya laptop jadi sering bluescreen setelah servis.',
        'Hasil servis yang tidak bertahan, misalnya suhu kembali panas tidak wajar setelah cleaning dan repasta.',
        'Instalasi atau aktivasi yang kami lakukan bermasalah dalam masa garansi.',
    ];
    $notCovered = [
        'Laptop jatuh, penyok, retak, atau terkena cairan setelah diambil.',
        'Kerusakan baru pada bagian yang tidak kami kerjakan.',
        'Masalah dari software atau virus yang terpasang setelah servis.',
    ];
    $dataPolicy = [
        'Kami tidak membuka file pribadimu di luar keperluan servis.',
        'Sebelum install ulang, kami tanyakan dulu data mana yang perlu diselamatkan.',
        'Laptopmu tidak dipinjamkan atau dipakai untuk keperluan lain.',
    ];

    // Foto bawaan kalau galeri admin masih kosong
    $gallery = [
        ['img' => '/images/gallery/1.jpeg', 'tag' => 'Cleaning Internal', 'caption' => 'Pembongkaran total laptop gaming — debu 2 tahun dibersihkan dari heatsink & kipas.', 'detail' => 'Suhu turun 18°C setelah proses cleaning'],
        ['img' => '/images/gallery/2.jpeg', 'tag' => 'Repasta CPU', 'caption' => 'Penggantian thermal paste CPU & GPU — laptop kembali dingin dan performa optimal.', 'detail' => 'Thermal paste premium grade diganti baru'],
        ['img' => '/images/gallery/3edit.jpeg', 'tag' => 'Install Ulang OS', 'caption' => 'Windows 11 Pro terinstal bersih dengan lisensi digital permanen. Laptop siap pakai.', 'detail' => 'Aktivasi Windows berhasil & permanen'],
        ['img' => '/images/gallery/4.jpeg', 'tag' => 'Selesai & Siap', 'caption' => 'Laptop dikembalikan dalam kondisi prima — bersih, terawat, dan siap digunakan kembali.', 'detail' => 'Garansi 2 bulan setelah servis'],
    ];
    try {
        $dbPosts = \App\Models\Post::tampil()->latest()->take(6)->get();
    } catch (\Throwable $e) {
        $dbPosts = collect();
    }

    $guide = [
        ['num' => '1', 'title' => 'Pilih Layanan', 'desc' => 'Telusuri daftar layanan di bagian Layanan & Harga. Pilih yang sesuai kebutuhan laptopmu: Install Ulang, Lisensi, Cleaning, paket Best Deal, ganti baterai, atau perbaikan layar.',
            'detail' => 'Tidak yakin butuh apa? Scroll ke atas dan baca deskripsi tiap layanan, atau langsung konsultasi dulu.'],
        ['num' => '2', 'title' => 'Klik Pesan & WA Otomatis', 'desc' => 'Tekan tombol "Pesan Sekarang" di kartu layanan pilihanmu. Kamu akan diarahkan ke WhatsApp dengan pesan terisi otomatis — tinggal kirim.',
            'detail' => 'Pastikan WhatsApp sudah terinstal di HP-mu agar proses redirect berjalan lancar.'],
        ['num' => '3', 'title' => 'Konfirmasi Jadwal', 'desc' => 'Tim kami akan membalas dan mengonfirmasi jadwal servis. Tersedia opsi antar-jemput laptop untuk wilayah Merauke (syarat & ketentuan berlaku).',
            'detail' => 'Jam operasional: Senin–Minggu, 09.00–22.00 WIT.'],
    ];

    $faqs = [
        ['id' => 'faq-1', 'q' => 'Berapa lama pengerjaan servis?', 'a' => 'Kebanyakan servis selesai dalam 1 sampai 5 jam. Masalah yang lebih berat bisa sampai 10 jam, tergantung jenis kerusakan dan antrean. Kamu akan dapat kabar via WhatsApp saat laptop sudah siap diambil.'],
        ['id' => 'faq-2', 'q' => 'Apakah lisensi Windows yang dijual original?', 'a' => 'Ya, lisensi yang kami pasang original. Lisensi berlaku permanen untuk laptopmu dan tidak hilang saat laptop di-reset. Kalau suatu saat perlu install ulang total, kode lisensinya sudah kami catat sehingga bisa dipasang lagi.'],
        ['id' => 'faq-3', 'q' => 'Di mana lokasi layanan RapidTech.mrq?', 'a' => 'Kami melayani wilayah Merauke dan sekitarnya dengan konsep rumahan (by home), bukan ruko. Ada dua titik rumah teknisi (Jalur 2 Bambu Pemali & Gg. Mandala 3 Spadem) agar kamu bisa pilih yang paling dekat, atau pakai layanan jemput / kurir.'],
        ['id' => 'faq-4', 'q' => 'Apakah bisa ganti baterai atau perbaiki layar?', 'a' => 'Bisa. Harganya tergantung tipe laptop dan suku cadang yang cocok, jadi kami cek unitmu dulu (gratis) lalu kirim estimasi biaya. Pengerjaan baru dimulai setelah kamu setuju.'],
        ['id' => 'faq-5', 'q' => 'Garansinya berlaku untuk apa saja?', 'a' => 'Garansi 2 bulan berlaku untuk masalah yang muncul akibat pengerjaan kami, misalnya laptop jadi sering bluescreen setelah servis. Kerusakan karena jatuh, penyok, atau terkena cairan tidak termasuk. Rinciannya ada di bagian Garansi & Data.'],
    ];

    // Data lokasi diambil dari config/rapidtech.php melalui App\Support\Usaha
    $lokasi = Usaha::lokasi();
    $pesanWa = rawurlencode(__('Halo RapidTech, saya mau konsultasi mengenai laptop saya'));
    $bukaSekarang = now()->hour >= 9 && now()->hour < 22;
@endphp

@section('judul_penuh', 'RapidTech.mrq – '.__('Servis Laptop Merauke'))
@section('description', $metaDesc)
@section('canonical', $canon)
@section('og_image', secure_url('/images/logo.png'))

@push('kepala')
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
@endpush

@section('content')

    {{-- ============================== Pembuka ============================== --}}
    <section class="wadah pembuka" aria-labelledby="judul-pembuka">
        <div class="pembuka__teks">
            <span class="selotip">{{ __('Servis laptop di Merauke') }}</span>
            <h1 id="judul-pembuka" class="judul-besar">{{ __('Laptop rewel? Bawa ke meja kami.') }}</h1>
            <p class="pembuka__lead">{{ __('Lambat, cepat panas, atau Windows bermasalah? Kami cek gratis, jelaskan masalahnya, dan sebutkan biayanya sebelum mulai bekerja.') }}</p>
            <ul class="keluhan" aria-label="{{ __('Keluhan yang sering kami tangani') }}">
                @foreach (['Laptop Lambat', 'Overheat', 'Instal / Repair OS', 'Baterai Drop', 'Layar Rusak'] as $keluhan)
                    <li>{{ __($keluhan) }}</li>
                @endforeach
            </ul>
            <div class="pembuka__aksi">
                <a href="#services" class="tombol tombol--oranye">{{ __('Lihat daftar harga') }}</a>
                <a href="https://wa.me/6282199547682?text={{ rawurlencode(__('Halo RapidTech, saya mau konsultasi dulu')) }}" target="_blank" rel="noopener noreferrer" class="tombol tombol--garis">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> {{ __('Hubungi via WhatsApp') }}
                </a>
            </div>
        </div>

        <figure class="pembuka__foto">
            <img src="/images/gallery/1.jpeg" width="1280" height="720" fetchpriority="high"
                alt="{{ __('Motherboard laptop gaming yang dibongkar dan dibersihkan di meja servis RapidTech') }}" />
            <span class="selotip label-foto label-foto--1">{{ __('Foto asli dari meja kami') }}</span>
            <span class="selotip label-foto label-foto--2">{{ __('Debu 2 tahun, beres') }}</span>
            <span class="selotip label-foto label-foto--3">{{ __('Suhu turun 18°C') }}</span>
        </figure>

        <dl class="fakta">
            <div>
                <dt class="angka" data-laptop-ditangani>{{ $jumlahLaptop }}</dt>
                <dd>{{ __('Laptop Ditangani') }}</dd>
            </div>
            @foreach ([['1-5j', 'Umumnya Selesai'], ['2 Bln', 'Garansi Servis']] as [$nilai, $label])
                <div>
                    <dt class="angka">{{ __($nilai) }}</dt>
                    <dd>{{ __($label) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- ============================== Daftar harga ============================== --}}
    <section id="services" class="bagian alas" aria-labelledby="judul-harga">
        <div class="wadah">
            <div class="kepala-bagian kepala-bagian--sisi">
                <h2 id="judul-harga" class="judul-bagian">{{ __('Daftar harga') }}</h2>
                <p class="teks-pendukung">
                    {{ __('Harga transparan, tanpa biaya tersembunyi. Semua layanan bergaransi 2 bulan,') }}
                    <a href="#garansi" class="tautan">{{ __('lihat ketentuannya') }}</a>.
                </p>
            </div>

            <ul class="daftar-harga">
                @foreach ($layanan as $l)
                    <li class="harga-baris {{ ! empty($l['unggulan']) ? 'harga-baris--unggulan' : '' }}">
                        @if (! empty($l['unggulan']))
                            <span class="selotip">{{ __('Best Deal, hemat :n', ['n' => $l['hemat']]) }}</span>
                        @endif
                        <div class="harga-baris__atas">
                            <h3 class="judul-kecil">{{ __($l['nama']) }}</h3>
                            <span class="harga-baris__titik" aria-hidden="true"></span>
                            <p class="harga-baris__harga">
                                <small>{{ __($l['label']) }}</small>
                                @if (! empty($l['coret']))<span class="harga-baris__coret">{{ $l['coret'] }}</span>@endif
                                <span class="harga-baris__nilai {{ str_starts_with($l['harga'], 'Rp') ? '' : 'harga-baris__nilai--teks' }}">{{ __($l['harga']) }}</span>
                            </p>
                        </div>
                        <div class="harga-baris__bawah">
                            <div>
                                <p>{{ __($l['desk']) }}</p>
                                @if (! empty($l['catatan']))<p class="harga-baris__catatan">{{ __($l['catatan']) }}</p>@endif
                            </div>
                            <button type="button" data-buka-wa data-layanan="{{ $l['nama'] }}"
                                class="tombol tombol--kecil {{ $l['tombol'] === 'Pesan Sekarang' ? 'tombol--oranye' : 'tombol--garis tombol--terang' }}">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> {{ __($l['tombol']) }}
                            </button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ============================== Alur servis ============================== --}}
    <section id="how" class="bagian wadah" aria-labelledby="judul-alur">
        <div class="nota">
            <div class="nota__badan">
                <h2 id="judul-alur" class="judul-bagian">{{ __('Servis Mudah, Tanpa Ribet') }}</h2>
                <p class="teks-pendukung">{{ __('Cukup 4 langkah dan laptopmu kembali prima — semua dikerjakan langsung di tempat kami.') }}</p>
                <ol class="langkah">
                    @foreach ($steps as $step)
                        <li>
                            <span class="langkah__no" aria-hidden="true">{{ $step['num'] }}</span>
                            <h3 class="judul-kecil">{{ __($step['title']) }}</h3>
                            <p>{{ __($step['desc']) }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
            <aside class="nota__sobekan" aria-label="{{ __('Mulai konsultasi') }}">
                <p>{{ __('Siap mulai? Konsultasi pertama gratis — tidak ada kewajiban servis.') }}</p>
                <a href="{{ $wa('Halo RapidTech, saya mau konsultasi dulu') }}" target="_blank" rel="noopener noreferrer" class="tombol tombol--oranye">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> {{ __('Mulai Konsultasi Gratis') }}
                </a>
                <small>{{ __('Setiap servis dapat nota. Simpan nota itu untuk klaim garansi 2 bulan.') }}</small>
            </aside>
        </div>
    </section>

    {{-- ============================== Tentang kami ============================== --}}
    <section id="about" class="bagian wadah tentang" aria-labelledby="judul-tentang">
        <div class="tentang__teks">
            <h2 id="judul-tentang" class="judul-bagian">{{ __('Teknisi Lokal Merauke, Kerjanya Bisa Kamu Pantau') }}</h2>
            <p class="teks-pendukung">{{ __('RapidTech.mrq adalah tim kecil teknisi laptop yang berbasis di Jalur 2, Bambu Pemali, Merauke. Sudah :n laptop kami tangani, dari yang sekadar lambat sampai yang harus dibongkar total.', ['n' => $jumlahLaptop]) }}</p>
            <p class="teks-pendukung">{{ __('Cara kerja kami sederhana: jelaskan masalahnya sebelum mengerjakan, sebutkan biayanya sebelum membongkar, dan kabari kamu lewat WhatsApp sampai laptop siap diambil.') }}</p>
            <dl class="nilai">
                @foreach ($values as $v)
                    <div>
                        <dt>{{ __($v['title']) }}</dt>
                        <dd>{{ __($v['desc']) }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div>
            <h3 class="judul-kecil">{{ __('Orang di balik servisnya') }}</h3>
            <p class="teks-pendukung">{{ __('Kenalan dulu dengan tim yang akan menangani laptopmu.') }}</p>
            <ul class="tim">
                @foreach ($crew as $c)
                    <li>
                        <span class="selotip">{{ $c['name'] }}</span>
                        @if ($c['foto'])
                            <img src="{{ $c['foto'] }}" alt="{{ __('Foto') }} {{ $c['name'] }}" loading="lazy" class="tim__foto" />
                        @else
                            <span class="tim__inisial" aria-hidden="true">{{ strtoupper(substr($c['name'], 0, 1)) }}</span>
                        @endif
                        <span class="tim__peran">{{ $c['peran'] ? __($c['peran']) : __('Tim RapidTech') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ============================== Garansi & data ============================== --}}
    {{-- PENTING: semua janji di bagian ini harus dikonfirmasi tim sebelum deploy. --}}
    <section id="garansi" class="bagian garansi" aria-labelledby="judul-garansi">
        <div class="wadah">
            <div class="kepala-bagian kepala-bagian--sisi">
                <h2 id="judul-garansi" class="judul-bagian">{{ __('Garansi 2 Bulan untuk Pekerjaan Kami') }}</h2>
                <p class="teks-pendukung">{{ __('Kami menanggung apa yang kami kerjakan. Supaya adil untuk dua pihak, ini batasannya.') }}</p>
            </div>

            <div class="garansi__kolom">
                <div>
                    <h3 class="judul-kecil garansi__judul"><span class="tanda tanda--ya" aria-hidden="true"><i class="fa-solid fa-check"></i></span>{{ __('Ditanggung garansi') }}</h3>
                    <ul class="daftar-garansi">
                        @foreach ($covered as $line)<li>{{ __($line) }}</li>@endforeach
                    </ul>
                    <p class="garansi__catatan">{{ __('Untuk suku cadang (baterai, layar), ketentuan garansinya kami sampaikan saat servis.') }}</p>
                </div>
                <div>
                    <h3 class="judul-kecil garansi__judul"><span class="tanda tanda--tidak" aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>{{ __('Tidak ditanggung') }}</h3>
                    <ul class="daftar-garansi">
                        @foreach ($notCovered as $line)<li>{{ __($line) }}</li>@endforeach
                    </ul>
                    <div class="klaim">
                        <strong>{{ __('Cara klaim') }}</strong>
                        <p>{{ __('Chat kami di WhatsApp, ceritakan kendalanya, lalu bawa laptopnya. Kalau masuk garansi, kami perbaiki tanpa biaya.') }}</p>
                    </div>
                </div>
            </div>

            <div class="data-aman">
                <h3 class="judul-kecil"><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ __('Keamanan datamu') }}</h3>
                <ul>
                    @foreach ($dataPolicy as $line)<li>{{ __($line) }}</li>@endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ============================== Galeri ============================== --}}
    <section id="gallery" class="bagian wadah" aria-labelledby="judul-galeri">
        <div class="kepala-bagian kepala-bagian--sisi">
            <h2 id="judul-galeri" class="judul-bagian">{{ __('Bukti Nyata Servis Kami') }}</h2>
            <p class="teks-pendukung">{{ __('Setiap laptop yang masuk ditangani dengan serius — ini sebagian hasil kerja kami.') }}</p>
        </div>

        @if ($dbPosts->isNotEmpty())
            <div class="grid-karya">
                @foreach ($dbPosts as $post)
                    @include('partials.post-card', ['post' => $post])
                @endforeach
            </div>
        @else
            <div class="grid-karya grid-karya--4">
                @foreach ($gallery as $item)
                    <figure class="kartu-karya">
                        <span class="kartu-karya__foto">
                            <img src="{{ $item['img'] }}" alt="{{ __($item['caption']) }}" loading="lazy" />
                            <span class="kartu-karya__tag">{{ __($item['tag']) }}</span>
                        </span>
                        <figcaption>
                            <span class="kartu-karya__teks">{{ __($item['caption']) }}</span>
                            <span class="kartu-karya__detail">{{ __($item['detail']) }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @endif

        <div class="galeri-bawah">
            <p>{{ __('Mau lihat proses servis lebih lengkap? Follow Instagram kami.') }}</p>
            <div class="pembuka__aksi">
                @if ($dbPosts->isNotEmpty())
                    <a href="{{ Bahasa::route('galeri.index') }}" class="tombol tombol--tinta tombol--kecil">{{ __('Lihat semua postingan') }}</a>
                @endif
                <a href="https://www.instagram.com/rapidtech_mrq" target="_blank" rel="noopener noreferrer" class="tombol tombol--garis tombol--kecil">
                    <i class="fa-brands fa-instagram" aria-hidden="true"></i> @rapidtech_mrq
                </a>
            </div>
        </div>
    </section>

    {{-- ============================== Sorotan RapidTech.mrq ============================== --}}
    <section id="video" class="bagian alas video-desktop-only" aria-labelledby="judul-video">
        <div class="wadah">
            <div class="kepala-bagian kepala-bagian--sisi">
                <h2 id="judul-video" class="judul-bagian">{{ __('Sorotan RapidTech.mrq') }}</h2>
                <p class="teks-pendukung">{{ __('Tonton langsung cuplikan video dari RapidTech.mrq di sini tanpa perlu membuka aplikasi lain.') }}</p>
            </div>

            @if ($videos !== [])
                <div class="video-grid">
                    @foreach ($videos as $i => $v)
                        <article class="video-kartu">
                            <div class="video-kartu__media {{ $v['tipe'] === 'instagram' ? 'video-kartu__media--ig' : '' }}">
                                @if ($v['tipe'] === 'file')
                                    <video src="{{ $v['src'] }}" controls playsinline preload="metadata"></video>
                                @else
                                    <iframe src="{{ $v['src'] }}" title="{{ $v['judul'] ? __($v['judul']) : __('Sorotan RapidTech.mrq').' #'.($i + 1) }}" loading="lazy"
                                        width="100%" height="100%" scrolling="no" allowtransparency="true" frameborder="0"
                                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowfullscreen></iframe>
                                @endif
                            </div>
                            @if ($v['judul'] || $v['kategori'])
                                <div class="video-kartu__info">
                                    @if ($v['kategori'])
                                        <span class="video-kartu__tag">{{ __($v['kategori']) }}</span>
                                    @endif
                                    @if ($v['judul'])
                                        <h3 class="video-kartu__judul">{{ __($v['judul']) }}</h3>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>

                <div class="galeri-bawah">
                    <p>{{ __('Ingin lihat konten lainnya? Kunjungi Instagram kami.') }}</p>
                    <a href="https://www.instagram.com/rapidtech_mrq" target="_blank" rel="noopener noreferrer" class="tombol tombol--garis tombol--kecil">
                        <i class="fa-brands fa-instagram" aria-hidden="true"></i> @rapidtech_mrq
                    </a>
                </div>
            @else
                <div class="video-kosong">
                    <div>
                        <h3 class="judul-kecil">{{ __('Sorotan video RapidTech.mrq') }}</h3>
                        <p>{{ __('Video dari @rapidtech_mrq akan tampil di sini dan bisa diputar langsung tanpa keluar dari website.') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- ============================== Panduan website ============================== --}}
    <section id="guide" class="bagian wadah" aria-labelledby="judul-panduan">
        <div class="kepala-bagian">
            <h2 id="judul-panduan" class="judul-bagian">{{ __('Pesan Layanan Lewat Website') }}</h2>
            <p class="teks-pendukung">{{ __('Cukup 3 langkah sederhana — dari pilih layanan sampai jadwal servis dikonfirmasi.') }}</p>
        </div>
        <ol class="panduan__daftar">
            @foreach ($guide as $g)
                <li>
                    <span class="panduan__no">{{ __('Langkah :n', ['n' => $g['num']]) }}</span>
                    <h3 class="judul-kecil">{{ __($g['title']) }}</h3>
                    <p>{{ __($g['desc']) }}</p>
                    <small>{{ __($g['detail']) }}</small>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- ============================== FAQ ============================== --}}
    <section id="faq" class="bagian wadah tanya" aria-labelledby="judul-faq">
        <div class="tanya__kiri">
            <h2 id="judul-faq" class="judul-bagian">{{ __('Pertanyaan yang Sering Ditanya') }}</h2>
            <p class="teks-pendukung">{{ __('Belum ketemu jawaban? Langsung tanya via WhatsApp.') }}</p>
            <div class="kotak-wa">
                <strong>{{ __('Masih ada pertanyaan?') }}</strong>
                <p>{{ __('Kami siap membantu via WhatsApp.') }}</p>
                <a href="{{ $wa('Halo RapidTech, saya punya pertanyaan') }}" target="_blank" rel="noopener noreferrer" class="tombol tombol--oranye tombol--kecil">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> {{ __('Tanya Sekarang') }}
                </a>
            </div>
        </div>
        <div>
            @foreach ($faqs as $faq)
                <details class="tanya-item" id="{{ $faq['id'] }}">
                    <summary>{{ __($faq['q']) }}<span class="tanya-item__ikon" aria-hidden="true"></span></summary>
                    <p class="tanya-item__jawab">{{ __($faq['a']) }}</p>
                </details>
            @endforeach
        </div>
    </section>

    {{-- ============================== Lokasi ============================== --}}
    <section id="location" class="bagian wadah" aria-labelledby="judul-lokasi">
        <div class="kepala-bagian kepala-bagian--sisi">
            <h2 id="judul-lokasi" class="judul-bagian">{{ __('Kunjungi Tempat Servis Kami') }}</h2>
            <p class="teks-pendukung">{{ __('Saat ini layanan kami masih berbasis rumahan (bukan ruko). Dua titik di peta adalah rumah teknisi kami — bukan cabang toko — supaya kamu bisa titip laptop di lokasi yang paling dekat.') }}</p>
        </div>

        <div class="lokasi-info">
            <i class="fa-solid fa-house-laptop" aria-hidden="true"></i>
            <div>
                <strong>{{ __('Usaha rumahan, bukan ruko / cabang:') }}</strong>
                {{ __('Untuk menjaga biaya servis tetap terjangkau, pengerjaan masih dilakukan dari rumah masing-masing teknisi. Foto rumah tempat penitipan tersedia di setiap titik lokasi agar kamu yakin datang ke alamat yang tepat.') }}
            </div>
        </div>

        <div class="lokasi__grid">
            <div class="lokasi__peta">
                <div id="rapidtech-map" role="region" aria-label="{{ __('Peta lokasi RapidTech.mrq') }}"></div>
                <span class="selotip lokasi__jumlah">{{ count($lokasi) }} {{ __('Rumah Teknisi') }}</span>
            </div>

            <div class="lokasi__daftar">
                @foreach ($lokasi as $i => $l)
                    <article class="lokasi-kartu" data-lokasi="{{ $i }}" role="button" tabindex="0"
                        aria-label="{{ __('Tampilkan :nama di peta', ['nama' => $l['nama']]) }}">
                        <div class="lokasi-kartu__atas">
                            <span class="lokasi-kartu__no" aria-hidden="true">{{ $i + 1 }}</span>
                            <div>
                                <span class="lokasi-kartu__tag">{{ __('Rumah Teknisi') }} · {{ $l['kontak'] }}</span>
                                <h3 class="judul-kecil">{{ $l['nama'] }}</h3>
                                <p class="lokasi-kartu__alamat">{{ $l['alamat'] }}</p>
                                @if ($l['patokan'] !== '')
                                    <p class="lokasi-kartu__patokan">{{ __('Patokan:') }} {{ $l['patokan'] }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="lokasi-kartu__aksi">
                            <a href="https://wa.me/{{ $l['wa'] }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer" class="kontak-wa">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                <span><strong>{{ $l['kontak'] }}</strong><span>{{ $l['wa_tampil'] }}</span></span>
                            </a>
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $l['lat'] }},{{ $l['lng'] }}" target="_blank" rel="noopener noreferrer"
                                class="tombol tombol--tinta tombol--kecil" title="{{ __('Rute Google Maps ke :nama', ['nama' => $l['nama']]) }}">
                                <i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i> {{ __('Rute') }}
                            </a>
                        </div>
                    </article>
                @endforeach

                <div class="jam">
                    <span class="jam__label">{{ __('Jam Operasional') }}</span>
                    <span class="jam__hari">{{ __('Senin – Minggu') }}</span>
                    <span>{{ __('09.00 – 22.00 WIT') }}</span>
                    <span class="status" data-status="singkat" data-buka="{{ $bukaSekarang ? 1 : 0 }}">
                        <span class="status__titik"></span>
                        <span data-status-teks>{{ $bukaSekarang ? __('Buka sampai 22.00') : __('Tutup, buka lagi 09.00') }}</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================== Ajakan akhir ============================== --}}
    <section id="contact" class="bagian ajakan" aria-labelledby="judul-ajakan">
        <div class="wadah ajakan__isi">
            <h2 id="judul-ajakan" class="judul-besar">{{ __('Masih bingung? Tanyakan masalah laptopmu, gratis.') }}</h2>
            <p>{{ __('Tim teknisi kami siap menjawab pertanyaanmu — tidak ada biaya konsultasi, tidak ada kewajiban lanjut servis.') }}</p>
            <button type="button" class="tombol tombol--tinta" data-buka-wa>
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> {{ __('Hubungi Tim Kami') }}
            </button>
            <small>{{ __('Konsultasi gratis, tanpa kewajiban lanjut servis') }}</small>
        </div>
    </section>
@endsection

    {{-- Lightbox zoom foto rumah di peta --}}
    <dialog id="foto-lokasi-modal" class="modal-foto" aria-labelledby="foto-lokasi-judul">
        <div class="modal-foto__isi">
            <button type="button" class="modal-foto__tutup" data-tutup-foto aria-label="{{ __('Tutup pop-up') }}">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
            <img id="foto-lokasi-img" src="" alt="" />
            <div class="modal-foto__ket">
                <strong id="foto-lokasi-judul"></strong>
                <span id="foto-lokasi-alamat"></span>
            </div>
        </div>
    </dialog>

@push('scripts')
    <script>
        // Peta Leaflet: dua titik layanan. Kartu lokasi dan penanda saling terhubung.
        window.addEventListener('load', function () {
            var lokasi = @json($lokasi);
            var pesanWa = @json($pesanWa);
            var TEKS = window.RT_TEKS || {};
            var fotoModal = document.getElementById('foto-lokasi-modal');
            var fotoImg = document.getElementById('foto-lokasi-img');
            var fotoJudul = document.getElementById('foto-lokasi-judul');
            var fotoAlamat = document.getElementById('foto-lokasi-alamat');

            function bukaFotoLokasi(src, judul, alamat) {
                if (!fotoModal || !fotoImg) return;
                fotoImg.src = src;
                fotoImg.alt = judul || '';
                if (fotoJudul) fotoJudul.textContent = judul || '';
                if (fotoAlamat) fotoAlamat.textContent = alamat || '';
                if (typeof fotoModal.showModal === 'function') fotoModal.showModal();
                else fotoModal.setAttribute('open', '');
            }
            if (fotoModal) {
                fotoModal.querySelectorAll('[data-tutup-foto]').forEach(function (b) {
                    b.addEventListener('click', function () { fotoModal.close ? fotoModal.close() : fotoModal.removeAttribute('open'); });
                });
                fotoModal.addEventListener('click', function (e) {
                    if (e.target === fotoModal) fotoModal.close();
                });
            }

            var el = document.getElementById('rapidtech-map');
            if (typeof L === 'undefined' || !el) return;

            var map = L.map(el, { zoomControl: true, scrollWheelZoom: false });
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                maxZoom: 19,
            }).addTo(map);

            function esc(t) {
                return String(t).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; });
            }
            function ikon(nomor, aktif) {
                return L.divIcon({
                    className: '',
                    html: '<div class="pin' + (aktif ? ' pin--aktif' : '') + '"><span class="pin__badan"></span><span class="pin__no">' + nomor + '</span></div>',
                    iconSize: [38, 38], iconAnchor: [19, 38], popupAnchor: [0, -40],
                });
            }
            function popup(l, i) {
                var rute = 'https://www.google.com/maps/dir/?api=1&destination=' + l.lat + ',' + l.lng;
                var wa = 'https://wa.me/' + l.wa + '?text=' + pesanWa;
                var foto = l.foto
                    ? '<button type="button" class="popup-lokasi__foto-btn" data-zoom-lokasi="' + i + '">' +
                      '<img class="popup-lokasi__foto" src="' + esc(l.foto) + '" alt="' + esc(l.nama) + '" />' +
                      '<span class="popup-lokasi__zoom"><i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i> ' + esc(TEKS.perbesarFoto || 'Perbesar') + '</span></button>'
                    : '';
                return '<div class="popup-lokasi">' + foto + '<strong>' + esc(l.nama) + '</strong><p>' + esc(l.alamat) + '</p>' +
                    '<div class="popup-lokasi__aksi">' +
                    '<a class="popup-lokasi__wa" href="' + wa + '" target="_blank" rel="noopener noreferrer">' + esc(TEKS.chat) + ' ' + esc(l.kontak) + '</a>' +
                    '<a class="popup-lokasi__rute" href="' + rute + '" target="_blank" rel="noopener noreferrer">' + esc(TEKS.rute) + '</a>' +
                    '</div></div>';
            }

            map.on('popupopen', function (e) {
                var btn = e.popup.getElement().querySelector('[data-zoom-lokasi]');
                if (!btn) return;
                btn.addEventListener('click', function () {
                    var idx = parseInt(btn.getAttribute('data-zoom-lokasi'), 10);
                    var item = lokasi[idx];
                    if (item && item.foto) {
                        bukaFotoLokasi(item.foto, item.nama + ' (' + item.kontak + ')', item.alamat);
                    }
                });
            });

            var kartu = document.querySelectorAll('.lokasi-kartu');
            var aktif = -1;
            var penanda = lokasi.map(function (l, i) {
                var m = L.marker([l.lat, l.lng], { icon: ikon(i + 1, false) }).addTo(map);
                m.bindPopup(popup(l, i), { maxWidth: 300, autoPanPadding: [24, 24] });
                m.on('click', function () { pilih(i, false); });
                return m;
            });
            function pilih(i, geser) {
                aktif = i;
                penanda.forEach(function (m, j) { m.setIcon(ikon(j + 1, j === i)); m.setZIndexOffset(j === i ? 1000 : 0); });
                kartu.forEach(function (k, j) { k.classList.toggle('is-active', j === i); });
                if (geser) { map.flyTo([lokasi[i].lat, lokasi[i].lng], 16, { duration: 0.6 }); penanda[i].openPopup(); }
            }
            kartu.forEach(function (k, i) {
                k.addEventListener('click', function (e) { if (!e.target.closest('a')) pilih(i, true); });
                k.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pilih(i, true); } });
            });
            function semua() {
                map.fitBounds(L.latLngBounds(lokasi.map(function (l) { return [l.lat, l.lng]; })), { padding: [50, 50], maxZoom: 16 });
            }
            semua();
            new IntersectionObserver(function (entries, obs) {
                if (entries[0].isIntersecting) { map.invalidateSize(); if (aktif === -1) semua(); obs.disconnect(); }
            }, { threshold: 0.1 }).observe(el);
        });
    </script>
@endpush
