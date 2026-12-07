/*
 * RapidTech admin: modal konfirmasi dan toast notifikasi buatan sendiri,
 * pengganti confirm() bawaan browser.
 *
 *   <form data-konfirmasi
 *         data-judul="Hapus invoice?"
 *         data-pesan="Penjelasan singkat apa yang akan terjadi."
 *         data-tombol="Ya, hapus"
 *         onsubmit="return confirm(this.dataset.pesan)">   <- cadangan kalau JS gagal dimuat
 *       <template data-detail> ...ringkasan data yang akan dihapus... </template>
 *   </form>
 *
 *   Opsional data-ketik="HAPUS": tombol hapus baru aktif setelah kata itu diketik.
 *   Dipakai untuk penghapusan yang ikut membawa banyak data lain.
 *
 *   RapidUI.toast('Pesan', 'sukses' | 'hapus' | 'info')
 *
 * Modal dicegat di fase capture, jadi confirm() cadangan di atas tidak ikut muncul.
 */
(function () {
    'use strict';

    function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : String(t); return d.innerHTML; }

    // ------------------------------------------------------------------
    // Modal konfirmasi
    // ------------------------------------------------------------------
    var modal = null, formAktif = null, fokusSebelum = null, mengirim = false;

    function buatModal() {
        modal = document.createElement('div');
        modal.className = 'rt-modal fixed inset-0 z-[60] hidden items-end sm:items-center justify-center p-0 sm:p-4';
        modal.setAttribute('role', 'alertdialog');
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('aria-labelledby', 'rt-modal-judul');
        modal.setAttribute('aria-describedby', 'rt-modal-pesan');
        modal.innerHTML =
            '<div class="rt-modal-latar absolute inset-0 bg-black/70 backdrop-blur-sm" data-batal></div>' +
            '<div class="rt-modal-kartu relative w-full sm:max-w-md rounded-t-3xl sm:rounded-2xl border border-brand-border bg-brand-card shadow-2xl shadow-black/50 overflow-hidden">' +
                '<div class="sm:hidden mx-auto mt-2.5 h-1 w-10 rounded-full bg-brand-border"></div>' +
                '<div class="px-6 pt-6 pb-5 text-center">' +
                    '<div class="rt-modal-ikon mx-auto mb-4 w-14 h-14 rounded-full flex items-center justify-center bg-red-500/15 text-red-400 ring-8 ring-red-500/5">' +
                        '<i class="fa-solid fa-trash-can text-xl"></i>' +
                    '</div>' +
                    '<h2 id="rt-modal-judul" class="text-lg font-bold text-brand-text"></h2>' +
                    '<p id="rt-modal-pesan" class="mt-1.5 text-sm text-brand-muted leading-relaxed"></p>' +
                    '<div data-slot-detail class="mt-4 text-left"></div>' +
                    '<label data-slot-ketik class="hidden mt-4 text-left">' +
                        '<span class="block text-xs text-brand-muted mb-1.5">Ketik <b data-kata class="font-mono text-red-400"></b> untuk melanjutkan</span>' +
                        '<input type="text" autocomplete="off" autocapitalize="characters" spellcheck="false" ' +
                            'class="w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm font-mono tracking-widest text-brand-text focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/30" />' +
                    '</label>' +
                    '<p class="mt-4 inline-flex items-center gap-1.5 text-[11px] font-semibold text-red-400/90">' +
                        '<i class="fa-solid fa-triangle-exclamation"></i> Tindakan ini tidak bisa dibatalkan.' +
                    '</p>' +
                '</div>' +
                '<div class="flex flex-col-reverse sm:flex-row gap-2.5 px-6 pb-6">' +
                    '<button type="button" data-batal class="sm:flex-1 py-3 sm:py-2.5 rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-brand-text hover:bg-white/5 transition">Batal</button>' +
                    '<button type="button" data-ya class="sm:flex-[1.6] inline-flex items-center justify-center gap-2 px-4 py-3 sm:py-2.5 whitespace-nowrap rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-bold transition focus:outline-none focus:ring-2 focus:ring-red-500/50 disabled:opacity-70 disabled:cursor-wait">' +
                        '<i class="fa-solid fa-trash-can text-xs"></i> <span data-teks-ya>Hapus</span>' +
                    '</button>' +
                '</div>' +
            '</div>';
        document.body.appendChild(modal);

        modal.addEventListener('click', function (e) {
            if (e.target.closest('[data-batal]')) tutup();
            else if (e.target.closest('[data-ya]')) lanjutkan();
        });
        var isian = modal.querySelector('[data-slot-ketik] input');
        isian.addEventListener('input', cekKetik);
        isian.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); if (!modal.querySelector('[data-ya]').disabled) lanjutkan(); }
        });
        modal.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { e.preventDefault(); tutup(); return; }
            if (e.key !== 'Tab') return;
            // Fokus tetap di dalam modal
            var tombol = Array.prototype.filter.call(modal.querySelectorAll('button, input'), function (x) { return !x.disabled && x.offsetParent !== null; });
            var awal = tombol[0], akhir = tombol[tombol.length - 1];
            if (e.shiftKey && document.activeElement === awal) { e.preventDefault(); akhir.focus(); }
            else if (!e.shiftKey && document.activeElement === akhir) { e.preventDefault(); awal.focus(); }
        });
    }

    // Kelas 'hidden'/'flex' ditukar langsung: atribut hidden kalah oleh kelas .flex dari Tailwind.
    function tampil(ya) { modal.classList.toggle('hidden', !ya); modal.classList.toggle('flex', ya); }
    function terbuka() { return modal.classList.contains('flex'); }

    function cekKetik() {
        var kata = formAktif && formAktif.dataset.ketik;
        var isian = modal.querySelector('[data-slot-ketik] input');
        modal.querySelector('[data-ya]').disabled = !!kata && isian.value.trim().toUpperCase() !== kata.toUpperCase();
    }

    function buka(form) {
        if (!modal) buatModal();
        formAktif = form;
        fokusSebelum = document.activeElement;

        modal.querySelector('#rt-modal-judul').textContent = form.dataset.judul || 'Yakin ingin menghapus?';
        modal.querySelector('#rt-modal-pesan').textContent = form.dataset.pesan || '';
        modal.querySelector('[data-teks-ya]').textContent = form.dataset.tombol || 'Hapus';

        var slot = modal.querySelector('[data-slot-detail]');
        var tpl = form.querySelector('template[data-detail]');
        slot.innerHTML = '';
        if (tpl) slot.appendChild(tpl.content.cloneNode(true));
        slot.hidden = !tpl;

        var ya = modal.querySelector('[data-ya]');
        ya.firstChild.className = 'fa-solid fa-trash-can text-xs';
        ya.classList.remove('disabled:cursor-wait'); ya.classList.add('disabled:cursor-not-allowed');
        modal.querySelector('button[data-batal]').disabled = false;
        mengirim = false;

        var ketik = modal.querySelector('[data-slot-ketik]');
        ketik.classList.toggle('hidden', !form.dataset.ketik);
        ketik.classList.toggle('block', !!form.dataset.ketik);
        ketik.querySelector('[data-kata]').textContent = form.dataset.ketik || '';
        ketik.querySelector('input').value = '';
        cekKetik();

        tampil(true);
        document.documentElement.style.overflow = 'hidden';
        requestAnimationFrame(function () { modal.classList.add('rt-buka'); });
        // Fokus awal di "Batal" (atau kolom ketik): menekan Enter tanpa sengaja tidak langsung menghapus.
        (form.dataset.ketik ? ketik.querySelector('input') : modal.querySelector('button[data-batal]')).focus();
    }

    function tutup() {
        if (!modal || !terbuka() || mengirim) return;
        modal.classList.remove('rt-buka');
        document.documentElement.style.overflow = '';
        setTimeout(function () { if (!modal.classList.contains('rt-buka')) tampil(false); }, 180);
        if (fokusSebelum && fokusSebelum.focus) fokusSebelum.focus();
        formAktif = null;
    }

    function lanjutkan() {
        if (!formAktif || mengirim) return;
        var ya = modal.querySelector('[data-ya]');
        if (ya.disabled) return;
        mengirim = true;
        ya.disabled = true;
        ya.classList.remove('disabled:cursor-not-allowed'); ya.classList.add('disabled:cursor-wait');
        ya.firstChild.className = 'fa-solid fa-spinner fa-spin text-xs';
        modal.querySelector('[data-teks-ya]').textContent = 'Menghapus...';
        modal.querySelector('button[data-batal]').disabled = true;
        // form.submit() tidak memicu event submit lagi, jadi tidak berulang.
        HTMLFormElement.prototype.submit.call(formAktif);
    }

    document.addEventListener('submit', function (e) {
        var form = e.target.closest('form[data-konfirmasi]');
        if (!form) return;
        e.preventDefault();
        e.stopPropagation(); // fase capture: confirm() cadangan di onsubmit tidak jalan
        buka(form);
    }, true);

    // Kembali lewat tombol Back setelah menghapus: halaman dari cache tidak boleh menyisakan modal "Menghapus..."
    window.addEventListener('pageshow', function (e) {
        if (e.persisted && modal) {
            mengirim = false;
            modal.querySelectorAll('button').forEach(function (b) { b.disabled = false; });
            modal.classList.remove('rt-buka'); tampil(false);
            document.documentElement.style.overflow = '';
        }
    });

    // ------------------------------------------------------------------
    // Toast notifikasi
    // ------------------------------------------------------------------
    var GAYA = {
        sukses: { ikon: 'fa-circle-check', warna: 'text-green-400', garis: 'bg-green-500' },
        hapus: { ikon: 'fa-trash-can', warna: 'text-red-400', garis: 'bg-red-500' },
        info: { ikon: 'fa-circle-info', warna: 'text-blue-400', garis: 'bg-blue-500' },
    };
    var DURASI = 4500;

    function wadahToast() {
        var w = document.getElementById('rt-toasts');
        if (!w) {
            w = document.createElement('div');
            w.id = 'rt-toasts';
            w.className = 'fixed z-[70] top-20 inset-x-4 sm:inset-x-auto sm:right-6 sm:w-96 flex flex-col gap-2.5 pointer-events-none print:hidden';
            w.setAttribute('aria-live', 'polite');
            document.body.appendChild(w);
        }
        return w;
    }

    function pasangToast(t) {
        if (t.dataset.rtSiap) return;
        t.dataset.rtSiap = '1';
        var garis = t.querySelector('[data-garis]');
        var sisa = DURASI, mulai = Date.now(), timer = null;

        function hilang() {
            clearTimeout(timer);
            t.classList.add('rt-toast-keluar');
            setTimeout(function () { t.remove(); }, 250);
        }
        function jalan() {
            mulai = Date.now();
            timer = setTimeout(hilang, sisa);
            if (garis) { garis.style.transition = 'transform ' + sisa + 'ms linear'; garis.style.transform = 'scaleX(0)'; }
        }
        function jeda() {
            clearTimeout(timer);
            sisa -= Date.now() - mulai;
            if (garis) {
                var skala = garis.getBoundingClientRect().width / garis.parentNode.getBoundingClientRect().width;
                garis.style.transition = 'none'; garis.style.transform = 'scaleX(' + skala + ')';
            }
        }

        t.addEventListener('mouseenter', jeda);
        t.addEventListener('mouseleave', jalan);
        t.querySelector('[data-tutup-toast]').addEventListener('click', hilang);
        requestAnimationFrame(function () { requestAnimationFrame(jalan); });
    }

    function toast(pesan, jenis) {
        var g = GAYA[jenis] || GAYA.sukses;
        var t = document.createElement('div');
        t.className = 'rt-toast pointer-events-auto relative overflow-hidden flex items-start gap-3 pl-4 pr-2 py-3.5 rounded-2xl border border-brand-border bg-brand-card shadow-2xl shadow-black/50';
        t.setAttribute('role', 'status');
        t.innerHTML =
            '<i class="fa-solid ' + g.ikon + ' ' + g.warna + ' mt-0.5"></i>' +
            '<p class="flex-1 text-sm text-brand-text leading-snug">' + esc(pesan) + '</p>' +
            '<button type="button" data-tutup-toast aria-label="Tutup" class="-my-1 w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg text-brand-muted hover:text-brand-text hover:bg-white/5 transition"><i class="fa-solid fa-xmark text-xs"></i></button>' +
            '<span data-garis class="absolute left-0 bottom-0 h-0.5 w-full origin-left ' + g.garis + '"></span>';
        wadahToast().appendChild(t);
        pasangToast(t);
    }

    function mulaiToast() { document.querySelectorAll('#rt-toasts .rt-toast').forEach(pasangToast); }

    window.RapidUI = window.RapidUI || {};
    window.RapidUI.toast = toast;
    window.RapidUI.konfirmasi = buka;

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulaiToast);
    else mulaiToast();
})();
