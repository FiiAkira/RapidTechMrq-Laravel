/*
 * RapidTech admin UI: dropdown, date picker, dan month picker buatan sendiri
 * pengganti tampilan bawaan browser.
 *
 *   <select data-rt-select>             -> dropdown pilihan
 *   <input type="date"  data-rt-date>   -> pemilih tanggal (kalender)
 *   <input type="month" data-rt-month>  -> pemilih bulan (opsional data-counts='{"2026-10":3}')
 *
 * Elemen aslinya tetap ada (disembunyikan) sehingga form, validasi server, dan
 * script lain yang membaca nilainya tetap bekerja. Kalau file ini gagal dimuat,
 * elemen bawaan browser otomatis tampil seperti biasa.
 */
(function () {
    'use strict';

    var BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    var BULAN_PENDEK = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var HARI_KOLOM = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

    var TRIGGER = 'w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm text-left text-brand-text ' +
        'hover:border-blue-500/60 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition';
    var PANEL = 'absolute z-50 mt-2 rounded-2xl border border-brand-border bg-brand-card shadow-2xl shadow-black/50 overflow-hidden';

    var terbuka = null; // panel yang sedang terbuka (hanya boleh satu)

    function el(tag, cls, html) {
        var e = document.createElement(tag);
        if (cls) e.className = cls;
        if (html != null) e.innerHTML = html;
        return e;
    }
    function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : String(t); return d.innerHTML; }
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function keIso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
    function dariIso(s) {
        var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || '');
        return m ? new Date(+m[1], +m[2] - 1, +m[3]) : null;
    }
    function samaHari(a, b) { return a && b && a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate(); }
    function picu(input) { input.dispatchEvent(new Event('input', { bubbles: true })); input.dispatchEvent(new Event('change', { bubbles: true })); }

    // ---------- buka / tutup panel ----------
    function buka(komponen) {
        if (terbuka && terbuka !== komponen) tutup(terbuka);
        komponen.panel.classList.remove('hidden');
        komponen.tombol.setAttribute('aria-expanded', 'true');
        komponen.chevron && komponen.chevron.classList.add('rotate-180');
        // Buka ke atas kalau ruang di bawah tidak cukup
        komponen.panel.style.top = ''; komponen.panel.style.bottom = '';
        var r = komponen.tombol.getBoundingClientRect(), tinggi = komponen.panel.offsetHeight;
        if (r.bottom + tinggi + 16 > window.innerHeight && r.top > tinggi + 16) {
            komponen.panel.style.bottom = '100%'; komponen.panel.classList.add('mb-2'); komponen.panel.classList.remove('mt-2');
        } else {
            komponen.panel.classList.add('mt-2'); komponen.panel.classList.remove('mb-2');
        }
        terbuka = komponen;
        komponen.saatBuka && komponen.saatBuka();
    }
    function tutup(komponen, fokusKembali) {
        if (!komponen) return;
        komponen.panel.classList.add('hidden');
        komponen.tombol.setAttribute('aria-expanded', 'false');
        komponen.chevron && komponen.chevron.classList.remove('rotate-180');
        if (terbuka === komponen) terbuka = null;
        if (fokusKembali) komponen.tombol.focus();
    }
    document.addEventListener('mousedown', function (e) {
        if (terbuka && !terbuka.wadah.contains(e.target)) tutup(terbuka);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && terbuka) { e.stopPropagation(); tutup(terbuka, true); }
    }, true);

    function bungkus(asli, tambahanKelas) {
        var wadah = el('div', 'relative ' + (tambahanKelas || ''));
        asli.parentNode.insertBefore(wadah, asli);
        wadah.appendChild(asli);
        return wadah;
    }

    // =====================================================================
    // 1. Dropdown pilihan  <select data-rt-select>
    // =====================================================================
    function pasangSelect(select) {
        var wadah = bungkus(select, select.dataset.rtClass);
        select.classList.add('hidden');
        select.setAttribute('tabindex', '-1');

        var id = (select.id || 'rt') + '-daftar';
        var tombol = el('button', TRIGGER);
        tombol.type = 'button';
        tombol.setAttribute('aria-haspopup', 'listbox');
        tombol.setAttribute('aria-expanded', 'false');
        tombol.setAttribute('aria-controls', id);
        var label = document.querySelector('label[for="' + select.id + '"]');
        if (label) { label.setAttribute('for', ''); label.addEventListener('click', function () { tombol.focus(); }); tombol.setAttribute('aria-label', label.textContent.trim()); }
        var isi = el('span', 'flex-1 min-w-0 flex items-center gap-2.5');
        var chevron = el('i', 'fa-solid fa-chevron-down text-[11px] text-brand-muted transition-transform duration-200');
        tombol.appendChild(isi); tombol.appendChild(chevron);
        wadah.appendChild(tombol);

        var panel = el('div', PANEL + ' hidden left-0 right-0 p-1.5');
        var daftar = el('ul', 'max-h-72 overflow-y-auto');
        daftar.id = id;
        daftar.setAttribute('role', 'listbox');
        panel.appendChild(daftar);
        wadah.appendChild(panel);

        var opsi = Array.prototype.slice.call(select.options);
        var aktif = 0;

        function tampilanOpsi(o, kecil) {
            var ikon;
            if (o.dataset.avatar) {
                ikon = '<span class="' + (kecil ? 'w-6 h-6 text-[11px]' : 'w-7 h-7 text-xs') + ' shrink-0 rounded-full bg-blue-600/20 text-blue-300 font-extrabold font-mono flex items-center justify-center">' + esc(o.dataset.avatar) + '</span>';
            } else if (o.dataset.icon) {
                ikon = '<span class="' + (kecil ? 'w-6 h-6' : 'w-7 h-7') + ' shrink-0 rounded-full bg-brand-border/60 text-brand-muted flex items-center justify-center"><i class="' + esc(o.dataset.icon) + ' text-[11px]"></i></span>';
            } else ikon = '';
            var hint = o.dataset.hint ? '<span class="block text-[11px] text-brand-muted truncate">' + esc(o.dataset.hint) + '</span>' : '';
            return ikon + '<span class="min-w-0"><span class="block truncate ' + (o.value === '' ? 'text-brand-muted' : '') + '">' + esc(o.text) + '</span>' + (kecil ? '' : hint) + '</span>';
        }

        function render() {
            daftar.innerHTML = '';
            opsi.forEach(function (o, i) {
                if (o.disabled && o.value === '' && o.hidden) return;
                var li = el('li', 'flex items-center gap-2.5 px-2.5 py-2 rounded-xl text-sm cursor-pointer select-none transition-colors');
                li.id = id + '-' + i;
                li.setAttribute('role', 'option');
                li.dataset.i = i;
                li.innerHTML = tampilanOpsi(o, false) + '<i class="fa-solid fa-check ml-auto text-blue-400 text-xs ' + (o.selected ? '' : 'invisible') + '"></i>';
                li.setAttribute('aria-selected', o.selected ? 'true' : 'false');
                li.addEventListener('mousemove', function () { sorot(i); });
                li.addEventListener('click', function () { pilih(i); });
                daftar.appendChild(li);
            });
            isi.innerHTML = tampilanOpsi(opsi[select.selectedIndex] || opsi[0], true);
        }

        function sorot(i) {
            aktif = Math.max(0, Math.min(opsi.length - 1, i));
            daftar.querySelectorAll('[role=option]').forEach(function (li) {
                var on = +li.dataset.i === aktif;
                li.classList.toggle('bg-blue-600/15', on);
                li.classList.toggle('text-white', on);
            });
            var li = document.getElementById(id + '-' + aktif);
            if (li) { tombol.setAttribute('aria-activedescendant', li.id); li.scrollIntoView({ block: 'nearest' }); }
        }

        function pilih(i) {
            select.selectedIndex = i;
            picu(select);
            render();
            tutup(komponen, true);
        }

        var komponen = { wadah: wadah, tombol: tombol, panel: panel, chevron: chevron, saatBuka: function () { sorot(select.selectedIndex); } };

        tombol.addEventListener('click', function () { panel.classList.contains('hidden') ? buka(komponen) : tutup(komponen); });

        var ketikan = '', timerKetik = null;
        tombol.addEventListener('keydown', function (e) {
            var tutupan = panel.classList.contains('hidden');
            if (['ArrowDown', 'ArrowUp', 'Enter', ' '].indexOf(e.key) > -1) e.preventDefault();
            if (tutupan && ['ArrowDown', 'ArrowUp', 'Enter', ' '].indexOf(e.key) > -1) { buka(komponen); return; }
            if (e.key === 'ArrowDown') sorot(aktif + 1);
            else if (e.key === 'ArrowUp') sorot(aktif - 1);
            else if (e.key === 'Home') { e.preventDefault(); sorot(0); }
            else if (e.key === 'End') { e.preventDefault(); sorot(opsi.length - 1); }
            else if ((e.key === 'Enter' || e.key === ' ') && !tutupan) pilih(aktif);
            else if (e.key === 'Tab' && !tutupan) tutup(komponen);
            else if (e.key.length === 1 && /\S/.test(e.key)) {
                // Ketik huruf untuk melompat ke pilihan (misalnya "l" -> Lutfi)
                ketikan += e.key.toLowerCase(); clearTimeout(timerKetik);
                timerKetik = setTimeout(function () { ketikan = ''; }, 600);
                var cocok = opsi.findIndex(function (o) { return o.text.toLowerCase().indexOf(ketikan) === 0; });
                if (cocok > -1) { tutupan ? (select.selectedIndex = cocok, picu(select), render()) : sorot(cocok); }
            }
        });

        select.addEventListener('change', render);
        render();
    }

    // =====================================================================
    // 2. Pemilih tanggal  <input type="date" data-rt-date>
    // =====================================================================
    function pasangTanggal(input) {
        var maks = dariIso(input.getAttribute('max'));
        var min = dariIso(input.getAttribute('min'));
        var wadah = bungkus(input, input.dataset.rtClass);
        input.type = 'hidden';

        var tombol = el('button', TRIGGER);
        tombol.type = 'button';
        tombol.setAttribute('aria-haspopup', 'dialog');
        tombol.setAttribute('aria-expanded', 'false');
        var label = document.querySelector('label[for="' + input.id + '"]');
        if (label) { label.setAttribute('for', ''); label.addEventListener('click', function () { tombol.focus(); }); tombol.setAttribute('aria-label', label.textContent.trim()); }
        var teks = el('span', 'flex-1 min-w-0 truncate');
        tombol.appendChild(el('i', 'fa-regular fa-calendar text-blue-400'));
        tombol.appendChild(teks);
        var chevron = el('i', 'fa-solid fa-chevron-down text-[11px] text-brand-muted transition-transform duration-200');
        tombol.appendChild(chevron);
        wadah.appendChild(tombol);

        var panel = el('div', PANEL + ' hidden left-0 w-[19rem] p-3');
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-label', 'Pilih tanggal');
        wadah.appendChild(panel);

        var hariIni = new Date(); hariIni.setHours(0, 0, 0, 0);
        var lihat = null, fokus = null;

        function bolehDipilih(d) { return !(maks && d > maks) && !(min && d < min); }

        function tulisTombol() {
            var d = dariIso(input.value);
            teks.innerHTML = d
                ? esc(HARI[d.getDay()] + ', ' + d.getDate() + ' ' + BULAN_PENDEK[d.getMonth()] + ' ' + d.getFullYear())
                : '<span class="text-brand-muted">Pilih tanggal</span>';
        }

        function render() {
            var th = lihat.getFullYear(), bl = lihat.getMonth();
            var terpilih = dariIso(input.value);
            var awal = new Date(th, bl, 1);
            var geser = (awal.getDay() + 6) % 7; // Senin = kolom pertama
            var mulai = new Date(th, bl, 1 - geser);
            var bisaMaju = !maks || new Date(th, bl + 1, 1) <= maks;
            var bisaMundur = !min || new Date(th, bl, 0) >= min;

            var h = '<div class="flex items-center justify-between mb-2">' +
                '<button type="button" data-nav="-1" class="w-8 h-8 rounded-lg text-brand-muted hover:text-white hover:bg-white/5 disabled:opacity-30 disabled:pointer-events-none" ' + (bisaMundur ? '' : 'disabled') + ' aria-label="Bulan sebelumnya"><i class="fa-solid fa-chevron-left text-xs"></i></button>' +
                '<p class="text-sm font-bold">' + BULAN[bl] + ' ' + th + '</p>' +
                '<button type="button" data-nav="1" class="w-8 h-8 rounded-lg text-brand-muted hover:text-white hover:bg-white/5 disabled:opacity-30 disabled:pointer-events-none" ' + (bisaMaju ? '' : 'disabled') + ' aria-label="Bulan berikutnya"><i class="fa-solid fa-chevron-right text-xs"></i></button>' +
                '</div><div class="grid grid-cols-7 gap-1 mb-1">';
            HARI_KOLOM.forEach(function (n, i) { h += '<span class="text-center text-[10px] font-mono font-semibold uppercase py-1 ' + (i === 6 ? 'text-red-400/80' : 'text-brand-muted') + '">' + n + '</span>'; });
            h += '</div><div class="grid grid-cols-7 gap-1" role="grid">';
            for (var i = 0; i < 42; i++) {
                var d = new Date(mulai.getFullYear(), mulai.getMonth(), mulai.getDate() + i);
                var luar = d.getMonth() !== bl, boleh = bolehDipilih(d), pilih = samaHari(d, terpilih), ini = samaHari(d, hariIni), fk = samaHari(d, fokus);
                var kelas = 'h-9 rounded-lg text-xs font-semibold font-mono transition ';
                if (pilih) kelas += 'bg-blue-600 text-white shadow-md shadow-blue-600/30 ';
                else if (!boleh) kelas += 'text-brand-muted/40 line-through cursor-not-allowed ';
                else kelas += (luar ? 'text-brand-muted/50 ' : (d.getDay() === 0 ? 'text-red-400/90 ' : 'text-brand-text ')) + 'hover:bg-blue-600/15 hover:text-white ';
                if (ini && !pilih) kelas += 'ring-1 ring-blue-500/70 ';
                if (fk) kelas += 'outline outline-2 outline-blue-400 ';
                h += '<button type="button" data-hari="' + keIso(d) + '" class="' + kelas + '" ' + (boleh ? '' : 'disabled') + ' tabindex="' + (fk ? '0' : '-1') + '" aria-label="' + HARI[d.getDay()] + ', ' + d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear() + '"' + (pilih ? ' aria-selected="true"' : '') + '>' + d.getDate() + '</button>';
            }
            h += '</div><div class="flex items-center justify-between mt-3 pt-3 border-t border-brand-border">' +
                '<button type="button" data-cepat="kemarin" class="text-xs font-semibold text-brand-muted hover:text-white">Kemarin</button>' +
                '<button type="button" data-cepat="hari-ini" class="px-3 py-1.5 rounded-lg bg-blue-600/15 text-blue-300 text-xs font-bold hover:bg-blue-600/25">Hari ini</button>' +
                '</div>';
            panel.innerHTML = h;
        }

        function pilihTanggal(d) {
            if (!bolehDipilih(d)) return;
            input.value = keIso(d);
            picu(input);
            tulisTombol();
            tutup(komponen, true);
        }

        var komponen = {
            wadah: wadah, tombol: tombol, panel: panel, chevron: chevron,
            saatBuka: function () {
                fokus = dariIso(input.value) || (maks && hariIni > maks ? maks : hariIni);
                lihat = new Date(fokus.getFullYear(), fokus.getMonth(), 1);
                render();
                var b = panel.querySelector('[data-hari="' + keIso(fokus) + '"]'); b && b.focus();
            },
        };

        tombol.addEventListener('click', function () { panel.classList.contains('hidden') ? buka(komponen) : tutup(komponen); });
        tombol.addEventListener('keydown', function (e) { if (e.key === 'ArrowDown') { e.preventDefault(); buka(komponen); } });

        panel.addEventListener('click', function (e) {
            var nav = e.target.closest('[data-nav]'), hari = e.target.closest('[data-hari]'), cepat = e.target.closest('[data-cepat]');
            if (nav) { lihat = new Date(lihat.getFullYear(), lihat.getMonth() + (+nav.dataset.nav), 1); fokus = new Date(lihat); render(); }
            else if (hari) pilihTanggal(dariIso(hari.dataset.hari));
            else if (cepat) {
                var d = new Date(hariIni); if (cepat.dataset.cepat === 'kemarin') d.setDate(d.getDate() - 1);
                pilihTanggal(d);
            }
        });
        panel.addEventListener('keydown', function (e) {
            var langkah = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[e.key];
            if (langkah) {
                e.preventDefault();
                fokus = new Date(fokus.getFullYear(), fokus.getMonth(), fokus.getDate() + langkah);
                lihat = new Date(fokus.getFullYear(), fokus.getMonth(), 1);
                render();
                var b = panel.querySelector('[data-hari="' + keIso(fokus) + '"]'); b && b.focus();
            } else if (e.key === 'Enter' && e.target.dataset.hari) {
                e.preventDefault(); pilihTanggal(dariIso(e.target.dataset.hari));
            }
        });

        tulisTombol();
    }

    // =====================================================================
    // 3. Pemilih bulan  <input type="month" data-rt-month data-counts='{...}'>
    // =====================================================================
    function pasangBulan(input) {
        var jumlah = {};
        try { jumlah = JSON.parse(input.dataset.counts || '{}') || {}; } catch (e) { jumlah = {}; }
        var wadah = bungkus(input, input.dataset.rtClass);
        input.type = 'hidden';

        var tombol = el('button', 'h-10 inline-flex items-center gap-2.5 px-3.5 rounded-xl bg-brand-card border border-brand-border text-sm font-semibold text-brand-text hover:border-blue-500/60 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition whitespace-nowrap');
        tombol.type = 'button';
        tombol.setAttribute('aria-haspopup', 'dialog');
        tombol.setAttribute('aria-expanded', 'false');
        tombol.setAttribute('aria-label', input.getAttribute('aria-label') || 'Pilih bulan');
        var teks = el('span');
        var chevron = el('i', 'fa-solid fa-chevron-down text-[11px] text-brand-muted transition-transform duration-200');
        tombol.appendChild(el('i', 'fa-regular fa-calendar text-blue-400'));
        tombol.appendChild(teks);
        tombol.appendChild(chevron);
        wadah.appendChild(tombol);

        var panel = el('div', PANEL + ' hidden right-0 w-72 p-3');
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-label', 'Pilih bulan');
        wadah.appendChild(panel);

        var sekarang = new Date(), tahun;
        function nilai() { var m = /^(\d{4})-(\d{2})$/.exec(input.value || ''); return m ? { th: +m[1], bl: +m[2] - 1 } : { th: sekarang.getFullYear(), bl: sekarang.getMonth() }; }
        function tulisTombol() { var v = nilai(); teks.textContent = BULAN[v.bl] + ' ' + v.th; }

        function render() {
            var v = nilai();
            var totalTahun = 0;
            for (var k in jumlah) if (k.indexOf(tahun + '-') === 0) totalTahun += jumlah[k];
            var h = '<div class="flex items-center justify-between mb-3">' +
                '<button type="button" data-tahun="-1" class="w-8 h-8 rounded-lg text-brand-muted hover:text-white hover:bg-white/5" aria-label="Tahun sebelumnya"><i class="fa-solid fa-chevron-left text-xs"></i></button>' +
                '<p class="text-center leading-tight"><span class="block text-sm font-bold font-mono">' + tahun + '</span><span class="block text-[10px] text-brand-muted">' + totalTahun + ' servis</span></p>' +
                '<button type="button" data-tahun="1" class="w-8 h-8 rounded-lg text-brand-muted hover:text-white hover:bg-white/5" aria-label="Tahun berikutnya"><i class="fa-solid fa-chevron-right text-xs"></i></button>' +
                '</div><div class="grid grid-cols-3 gap-1.5">';
            for (var b = 0; b < 12; b++) {
                var kunci = tahun + '-' + pad(b + 1), n = jumlah[kunci] || 0;
                var pilih = v.th === tahun && v.bl === b, ini = sekarang.getFullYear() === tahun && sekarang.getMonth() === b;
                var kelas = 'relative flex flex-col items-center justify-center h-14 rounded-xl text-xs font-semibold transition ';
                kelas += pilih ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 ' : 'bg-brand-dark text-brand-text hover:bg-blue-600/15 hover:text-white ';
                if (ini && !pilih) kelas += 'ring-1 ring-blue-500/70 ';
                h += '<button type="button" data-bulan="' + kunci + '" class="' + kelas + '" aria-label="' + BULAN[b] + ' ' + tahun + ', ' + n + ' servis"' + (pilih ? ' aria-current="true"' : '') + '>' +
                    BULAN_PENDEK[b] +
                    '<span class="mt-0.5 text-[10px] font-mono ' + (n ? (pilih ? 'text-blue-100' : 'text-blue-300') : (pilih ? 'text-blue-200/70' : 'text-brand-muted/50')) + '">' + (n ? n + ' servis' : '-') + '</span></button>';
            }
            h += '</div><button type="button" data-ke-sekarang class="mt-3 w-full py-2 rounded-lg bg-blue-600/15 text-blue-300 text-xs font-bold hover:bg-blue-600/25">Bulan ini</button>';
            panel.innerHTML = h;
        }

        function pilihBulan(kunci) {
            if (input.value === kunci) { tutup(komponen, true); return; }
            input.value = kunci;
            tulisTombol();
            tutup(komponen);
            picu(input);
        }

        var komponen = {
            wadah: wadah, tombol: tombol, panel: panel, chevron: chevron,
            saatBuka: function () {
                tahun = nilai().th; render();
                var b = panel.querySelector('[aria-current]'); b && b.focus();
            },
        };
        tombol.addEventListener('click', function () { panel.classList.contains('hidden') ? buka(komponen) : tutup(komponen); });
        panel.addEventListener('click', function (e) {
            var t = e.target.closest('[data-tahun]'), b = e.target.closest('[data-bulan]');
            if (t) { tahun += +t.dataset.tahun; render(); }
            else if (b) pilihBulan(b.dataset.bulan);
            else if (e.target.closest('[data-ke-sekarang]')) pilihBulan(sekarang.getFullYear() + '-' + pad(sekarang.getMonth() + 1));
        });
        panel.addEventListener('keydown', function (e) {
            var langkah = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -3, ArrowDown: 3 }[e.key];
            if (!langkah || !e.target.dataset.bulan) return;
            e.preventDefault();
            var semua = Array.prototype.slice.call(panel.querySelectorAll('[data-bulan]'));
            var i = semua.indexOf(e.target) + langkah;
            if (i < 0) { tahun--; render(); i += 12; } else if (i > 11) { tahun++; render(); i -= 12; }
            panel.querySelectorAll('[data-bulan]')[i].focus();
        });

        tulisTombol();
    }

    function pasangSemua(root) {
        (root || document).querySelectorAll('select[data-rt-select]:not([data-rt-siap])').forEach(function (s) { s.dataset.rtSiap = '1'; pasangSelect(s); });
        (root || document).querySelectorAll('input[data-rt-date]:not([data-rt-siap])').forEach(function (s) { s.dataset.rtSiap = '1'; pasangTanggal(s); });
        (root || document).querySelectorAll('input[data-rt-month]:not([data-rt-siap])').forEach(function (s) { s.dataset.rtSiap = '1'; pasangBulan(s); });
    }

    window.RapidUI = { pasang: pasangSemua };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { pasangSemua(); });
    else pasangSemua();
})();
