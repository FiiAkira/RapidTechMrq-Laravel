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

    // ---------- Modal pilih tim WhatsApp ----------
    var modal = document.getElementById('modal-wa');
    if (modal) {
        document.querySelectorAll('[data-buka-wa]').forEach(function (b) {
            b.addEventListener('click', function () {
                if (typeof modal.showModal === 'function') modal.showModal();
                else modal.setAttribute('open', '');
                aturMenu(false);
            });
        });
        modal.querySelectorAll('[data-tutup-wa]').forEach(function (b) {
            b.addEventListener('click', function () { modal.close ? modal.close() : modal.removeAttribute('open'); });
        });
        // Klik di luar kotak menutup modal
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.close();
        });
    }
    // Dipakai halaman lama dan tombol lain yang memanggil fungsi global
    window.openWaModal = function () { if (modal && modal.showModal) modal.showModal(); };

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
