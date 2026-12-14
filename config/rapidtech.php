<?php

/*
|--------------------------------------------------------------------------
| Data usaha RapidTech.mrq
|--------------------------------------------------------------------------
|
| Satu tempat untuk data yang dipakai beranda (tampilan lama & baru), pop-up pemesanan,
| dan penghitung "Laptop Ditangani". Ubah di sini, semua halaman ikut berubah.
|
*/

return [

    // Tim yang bisa dihubungi lewat WhatsApp (urutan = urutan tampil).
    'tim' => [
        ['name' => 'Naufal', 'phone' => '6282199547682', 'display' => '0821-9954-7682'],
        ['name' => 'Lutfi', 'phone' => '6282190960318', 'display' => '0821-9096-0318'],
        ['name' => 'Wawan', 'phone' => '6289526504098', 'display' => '0895-2650-4098'],
        ['name' => 'Erza', 'phone' => '6281248779242', 'display' => '0812-4877-9242'],
    ],

    /*
    | Titik layanan. Ini RUMAH anggota tim (usaha masih rumahan), bukan ruko dan bukan cabang.
    |
    | 'foto' : foto tampak depan rumah tempat penitipan laptop, supaya pelanggan yakin datang ke
    |          tempat yang benar. Simpan file-nya di public/images/lokasi/ dengan nama di bawah.
    |          Selama file belum ada, website menampilkan kotak "foto segera ditambahkan".
    | 'patokan' : ciri rumah / patokan singkat (boleh dikosongkan).
    */
    'lokasi' => [
        [
            'nama' => 'Jalur 2, Bambu Pemali',
            'alamat' => 'Kelurahan Bambu Pemali, Distrik Merauke, Kabupaten Merauke, Papua Selatan 99616',
            'lat' => -8.506294449642962,
            'lng' => 140.3921576150726,
            'kontak' => 'Naufal',
            'wa' => '6282199547682',
            'wa_tampil' => '0821-9954-7682',
            'foto' => '/images/lokasi/bambu-pemali.jpg',
            'patokan' => '',
        ],
        [
            'nama' => 'Gg. Mandala 3, Spadem',
            'alamat' => 'Kelurahan Muli, Distrik Merauke, Kabupaten Merauke, Papua Selatan 99611',
            'lat' => -8.522332,
            'lng' => 140.409316,
            'kontak' => 'Lutfi',
            'wa' => '6282190960318',
            'wa_tampil' => '0821-9096-0318',
            'foto' => '/images/lokasi/spadem.jpg',
            'patokan' => '',
        ],
    ],

    /*
    | Penghitung "Laptop Ditangani" di beranda = laptop_awal + jumlah invoice di admin.
    | laptop_awal = laptop yang sudah ditangani SEBELUM invoice dicatat di admin.
    | Setiap invoice baru otomatis menambah angka di website (tidak perlu diisi manual lagi).
    */
    'statistik' => [
        'laptop_awal' => (int) env('RAPIDTECH_LAPTOP_AWAL', 41),
    ],

    /*
    | Pilihan cara laptop sampai ke kami, dipakai pop-up "Pesan Sekarang" & "Hubungi Tim Kami".
    | Teks ditulis dalam Bahasa Indonesia; terjemahan English ada di lang/en.json.
    */
    'antar' => [
        'catatan_biaya' => 'Biaya jemput/antar menyesuaikan jarak dan dikonfirmasi tim lewat WhatsApp sebelum berangkat.',
    ],

    /*
    | Video sorotan dari Instagram.
    |
    | - Jika file MP4 ada di public/videos/ (vid-1.mp4 .. vid-4.mp4), website otomatis
    |   memutar video murni (<video>) tanpa border/tulisan Instagram.
    | - Jika file MP4 belum ada, website otomatis memakai embed dari link Instagram di bawah.
    */
    'video' => [
        [
            'file' => '/videos/vid-1.mp4',
            'instagram' => 'https://www.instagram.com/reel/DfldUKHCHvw/?cnvx=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==',
        ],
        [
            'file' => '/videos/vid-2.mp4',
            'instagram' => 'https://www.instagram.com/reel/DftgwjmiGrr/?jplx=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==',
        ],
        [
            'file' => '/videos/vid-3.mp4',
            'instagram' => 'https://www.instagram.com/reel/DgAoOKUizwE/?hvrq=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==',
        ],
        [
            'file' => '/videos/vid-4.mp4',
            'instagram' => 'https://www.instagram.com/reel/DgmVUHDCpLr/?evlk=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==',
        ],
    ],
];
