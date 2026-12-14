/* RapidTech.mrq · perilaku tampilan publik "Meja Servis".
 * Tema gelap/terang, menu HP, modal pilih tim WhatsApp, status buka/tutup (WIT).
 * Teks yang berubah lewat JavaScript diambil dari window.RT_TEKS (ikut bahasa halaman).
 */
(function () {
    'use strict';

    var TEKS = window.RT_TEKS || {};
    var KUNCI_TEMA = 'rapidtech-theme'; // sama dengan halaman admin

    // ---------- Tema ----------
    function simpanTema(nilai) { try { localStorage.setItem(KUNCI_TEMA, nilai); } catch (e) {} }
    function perbaruiLabelTema() {
        var gelap = document.documentElement.classList.contains('gelap');
        document.querySelectorAll('[data-ganti-tema]').forEach(function (b) {
            b.setAttribute('aria-pressed', gelap ? 'true' : 'false');
            var label = b.querySelector('[data-label-tema]');
            if (label) label.textContent = gelap ? TEKS.modeTerang : TEKS.modeGelap;
        });
    }
    document.querySelectorAll('[data-ganti-tema]').forEach(function (b) {
        b.addEventListener('click', function () {
            var gelap = document.documentElement.classList.toggle('gelap');
            simpanTema(gelap ? 'dark' : 'light');
            perbaruiLabelTema();
        });
    });
    perbaruiLabelTema();

    // ---------- Menu HP ----------
    var tombolMenu = document.querySelector('[data-menu]');
    var menu = document.getElementById('menu-hp');
    function aturMenu(buka) {
        if (!menu || !tombolMenu) return;
        menu.hidden = !buka;
        tombolMenu.setAttribute('aria-expanded', buka ? 'true' : 'false');
        // Atribut hidden diatur langsung karena ikon berupa SVG (properti .hidden hanya ada di elemen HTML)
        tombolMenu.querySelector('.ikon-buka').toggleAttribute('hidden', buka);
        tombolMenu.querySelector('.ikon-tutup').toggleAttribute('hidden', !buka);
    }
    if (tombolMenu && menu) {
        tombolMenu.addEventListener('click', function () { aturMenu(menu.hidden); });
        menu.querySelectorAll('a[href*="#"]').forEach(function (a) { a.addEventListener('click', function () { aturMenu(false); }); });
        window.addEventListener('resize', function () { if (window.innerWidth >= 1100) aturMenu(false); });
    }

    // ---------- Modal pesan layanan & pilih tim WhatsApp ----------
    var modal = document.getElementById('modal-wa');
    var pilihLayanan = document.getElementById('modal-wa-layanan');
    var bungkusAlamat = document.getElementById('modal-wa-alamat-wrap');
    var inputAlamat = document.getElementById('modal-wa-alamat');

    function metodeTerpilih() {
        var radio = modal ? modal.querySelector('input[name="wa_metode"]:checked') : null;
        return radio ? radio.value : 'antar';
    }

    function perbaruiLinkWa() {
        if (!modal) return;
        var layanan = pilihLayanan ? pilihLayanan.value : 'Konsultasi Umum';
        var metode = metodeTerpilih();
        var alamat = inputAlamat ? inputAlamat.value.trim() : '';

        if (bungkusAlamat) {
            bungkusAlamat.hidden = (metode === 'antar');
        }

        var labelMetode = metode === 'jemput'
            ? (TEKS.waMetodeJemput || 'Jemput / Take Away oleh tim RapidTech')
            : (metode === 'kurir'
                ? (TEKS.waMetodeKurir || 'Kirim via kurir / ojek online')
                : (TEKS.waMetodeAntar || 'Antar sendiri ke rumah teknisi'));

        var baris = [];
        if (layanan && layanan !== 'Konsultasi Umum') {
            baris.push((TEKS.waSalamLayanan || 'Halo RapidTech, saya mau pesan layanan:') + ' ' + layanan);
        } else {
            baris.push(TEKS.waSalamKonsul || 'Halo RapidTech, saya mau konsultasi mengenai laptop saya.');
        }
        baris.push((TEKS.waLabelMetode || 'Metode pengantaran') + ': ' + labelMetode);
        if (metode !== 'antar' && alamat) {
            baris.push((TEKS.waLabelAlamat || 'Alamat / Patokan') + ': ' + alamat);
        }

        var teks = encodeURIComponent(baris.join('\n'));
        modal.querySelectorAll('[data-wa-link]').forEach(function (a) {
            var phone = a.getAttribute('data-phone');
            if (phone) a.href = 'https://wa.me/' + phone + '?text=' + teks;
        });
    }

    function bukaModalWa(layanan) {
        if (!modal) return;
        if (pilihLayanan) {
            pilihLayanan.value = layanan || 'Konsultasi Umum';
        }
        perbaruiLinkWa();
        if (typeof modal.showModal === 'function') modal.showModal();
        else modal.setAttribute('open', '');
        aturMenu(false);
    }

    if (modal) {
        document.querySelectorAll('[data-buka-wa]').forEach(function (b) {
            b.addEventListener('click', function (e) {
                if (b.tagName === 'A') e.preventDefault();
                bukaModalWa(b.getAttribute('data-layanan'));
            });
        });
        if (pilihLayanan) pilihLayanan.addEventListener('change', perbaruiLinkWa);
        if (inputAlamat) inputAlamat.addEventListener('input', perbaruiLinkWa);
        modal.querySelectorAll('input[name="wa_metode"]').forEach(function (r) {
            r.addEventListener('change', perbaruiLinkWa);
        });
        modal.querySelectorAll('[data-tutup-wa]').forEach(function (b) {
            b.addEventListener('click', function () { modal.close ? modal.close() : modal.removeAttribute('open'); });
        });
        // Klik di luar kotak menutup modal
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.close();
        });
        perbaruiLinkWa();
    }
    // Dipakai halaman lama dan tombol lain yang memanggil fungsi global
    window.openWaModal = function (layanan) { bukaModalWa(layanan); };

    // ---------- Angka "Laptop Ditangani" realtime ----------
    var elemenAngka = document.querySelectorAll('[data-laptop-ditangani]');
    function perbaruiStatistik() {
        if (!elemenAngka.length || typeof fetch !== 'function') return;
        fetch('/statistik.json', { cache: 'no-store' })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) {
                if (!data || typeof data.laptop_ditangani !== 'number') return;
                elemenAngka.forEach(function (el) {
                    el.textContent = String(data.laptop_ditangani);
                });
            })
            .catch(function () {});
    }
    if (elemenAngka.length) {
        setInterval(perbaruiStatistik, 30000);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) perbaruiStatistik();
        });
    }

    // ---------- Status buka / tutup (jam WIT, UTC+9) ----------
    function perbaruiStatus() {
        var now = new Date();
        var wit = new Date(now.getTime() + now.getTimezoneOffset() * 60000 + 9 * 3600000);
        var jam = wit.getHours();
        var buka = jam >= 9 && jam < 22;
        document.querySelectorAll('[data-status]').forEach(function (el) {
            el.setAttribute('data-buka', buka ? '1' : '0');
            var teks = el.querySelector('[data-status-teks]');
            if (!teks) return;
            var jenis = el.getAttribute('data-status') || 'singkat';
            teks.textContent = buka
                ? (jenis === 'kaki' ? TEKS.melayani : TEKS.bukaSampai)
                : (jenis === 'kaki' ? TEKS.sedangTutup : TEKS.tutupBukaLagi);
        });
    }
    perbaruiStatus();
    setInterval(perbaruiStatus, 60000);
})();
