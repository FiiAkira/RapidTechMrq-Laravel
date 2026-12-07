<?php $__env->startSection('title', 'Invoice '.$invoice->nomor); ?>

<?php
    $rp = fn ($n) => \App\Models\Invoice::rupiah($n);
    $c = $invoice->customer;
    $pesan = 'Halo '.$c->nama.', berikut nota servis RapidTech.mrq nomor '.$invoice->nomor.' untuk '.$invoice->perangkat.'. '
        .'Total '.$rp($invoice->total)
        .($invoice->totalDiskon() > 0 ? ' setelah diskon '.$rp($invoice->totalDiskon()) : '')
        .' ('.($invoice->lunas() ? 'lunas' : 'belum lunas').'). '
        .($invoice->garansi_sampai ? 'Garansi berlaku sampai '.$invoice->garansi_sampai->locale('id')->translatedFormat('d F Y').'. ' : '')
        .'Terima kasih!';
?>

<?php $__env->startPush('head'); ?>
    <style>
        /* html2canvas mengukur baseline font dengan elemen sementara (body > div > img).
           Aturan Tailwind "img { display:block; vertical-align:middle }" membuat ukurannya salah
           sehingga semua teks di PNG/PDF turun beberapa px. Elemen halaman ini tidak ada yang
           cocok dengan selector ini, jadi aman. */
        body > div > img { display: inline !important; vertical-align: baseline !important; }

        @media print {
            @page { size: A4 portrait; margin: 10mm; }
            body { background: #fff !important; }
            body * { visibility: hidden; }
            #nota, #nota * { visibility: visible; }
            #nota-skala { transform: none !important; height: auto !important; }
            #nota { position: absolute; left: 0; top: 0; }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="print:hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <a href="<?php echo e(route('admin.invoices.index')); ?>" class="inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-text mb-2">
                <i class="fa-solid fa-arrow-left text-xs"></i> Semua invoice
            </a>
            <h1 class="text-2xl font-extrabold tracking-tight font-mono"><?php echo e($invoice->nomor); ?></h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('admin.invoices.edit', $invoice)); ?>"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                <i class="fa-solid fa-pen text-xs"></i> Edit
            </a>
            <form method="POST" action="<?php echo e(route('admin.invoices.destroy', $invoice)); ?>"
                data-konfirmasi
                data-judul="Hapus invoice ini?"
                data-pesan="Invoice dan bukti pembayarannya akan dihapus permanen. Data pelanggan tetap tersimpan."
                data-tombol="Ya, hapus invoice"
                onsubmit="return confirm(this.dataset.pesan)">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <template data-detail>
                    <div class="rounded-xl border border-brand-border bg-brand-dark/60 divide-y divide-brand-border text-sm">
                        <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                            <span class="text-brand-muted">Nomor</span>
                            <span class="font-mono font-semibold text-brand-text"><?php echo e($invoice->nomor); ?></span>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                            <span class="text-brand-muted">Pelanggan</span>
                            <span class="font-semibold text-brand-text text-right truncate"><?php echo e($invoice->customer->nama); ?></span>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                            <span class="text-brand-muted">Perangkat</span>
                            <span class="text-brand-text text-right truncate"><?php echo e($invoice->perangkat); ?></span>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                            <span class="text-brand-muted">Total</span>
                            <span class="font-bold text-brand-text"><?php echo e(\App\Models\Invoice::rupiah($invoice->total)); ?></span>
                        </div>
                    </div>
                </template>
                <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-red-400 hover:border-red-500 transition">
                    <i class="fa-solid fa-trash text-xs"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        
        <div class="lg:col-span-2 print:col-span-3">
            <div class="print:hidden grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
                <button type="button" data-export="png" class="inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition">
                    <i class="fa-solid fa-image"></i> Unduh Gambar
                </button>
                <button type="button" data-export="pdf" class="inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition">
                    <i class="fa-solid fa-file-pdf"></i> Unduh PDF
                </button>
                <button type="button" data-export="wa" class="inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-green-600 hover:bg-green-500 text-white text-sm font-bold transition">
                    <i class="fa-brands fa-whatsapp"></i> Kirim ke WA
                </button>
                <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 py-2.5 rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-brand-text hover:border-blue-500 transition">
                    <i class="fa-solid fa-print"></i> Cetak
                </button>
            </div>
            <p id="export-info" class="print:hidden hidden mb-3 text-xs text-brand-muted"></p>

            
            <div id="nota-bingkai" class="rounded-2xl overflow-hidden border border-brand-border bg-white print:border-0 print:rounded-none">
                <div id="nota-skala" style="transform-origin: top left;">
                    <?php echo $__env->make('admin.invoices._nota', ['invoice' => $invoice], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        </div>

        
        <aside class="print:hidden flex flex-col gap-5">
            <div class="rounded-2xl border border-brand-border bg-brand-card p-5">
                <p class="text-[11px] font-mono uppercase tracking-widest text-brand-muted mb-3">Pelanggan</p>
                <a href="<?php echo e(route('admin.customers.show', $c)); ?>" class="flex items-center gap-3 group">
                    <span class="w-10 h-10 rounded-full bg-blue-600/15 text-blue-400 font-extrabold font-mono flex items-center justify-center"><?php echo e(strtoupper(mb_substr($c->nama, 0, 1))); ?></span>
                    <span class="min-w-0">
                        <span class="block text-sm font-bold group-hover:text-blue-400 transition truncate"><?php echo e($c->nama); ?></span>
                        <span class="block text-xs font-mono text-brand-muted"><?php echo e($c->waTampil() ?? 'Tanpa nomor WA'); ?></span>
                    </span>
                    <i class="fa-solid fa-chevron-right text-xs text-brand-muted ml-auto"></i>
                </a>
                <a href="<?php echo e(route('admin.invoices.create', ['pelanggan' => $c->id])); ?>"
                    class="mt-4 flex items-center justify-center gap-2 py-2 rounded-lg border border-brand-border text-xs font-semibold text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                    <i class="fa-solid fa-plus"></i> Servis baru untuk pelanggan ini
                </a>
            </div>

            <div class="rounded-2xl border border-brand-border bg-brand-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-[11px] font-mono uppercase tracking-widest text-brand-muted">Bukti pembayaran</p>
                    <span class="text-[10px] text-brand-muted"><i class="fa-solid fa-lock mr-1"></i>Privat</span>
                </div>
                <?php if($invoice->bukti_bayar): ?>
                    <a href="<?php echo e(route('admin.invoices.bukti', $invoice)); ?>" target="_blank" class="block rounded-xl overflow-hidden border border-brand-border bg-brand-dark">
                        <img src="<?php echo e(route('admin.invoices.bukti', $invoice)); ?>" alt="Bukti pembayaran <?php echo e($invoice->nomor); ?>" class="w-full max-h-80 object-contain" />
                    </a>
                    <p class="text-[11px] text-brand-muted mt-2">Klik untuk melihat ukuran penuh. Tidak ikut tercetak di nota.</p>
                <?php else: ?>
                    <p class="text-sm text-brand-muted">Belum ada bukti pembayaran.</p>
                    <a href="<?php echo e(route('admin.invoices.edit', $invoice)); ?>#pembayaran" class="inline-block mt-2 text-xs font-semibold text-blue-400 hover:underline">Tambahkan lewat Edit</a>
                <?php endif; ?>
            </div>

            <?php if($riwayat->isNotEmpty()): ?>
                <div class="rounded-2xl border border-brand-border bg-brand-card p-5">
                    <p class="text-[11px] font-mono uppercase tracking-widest text-brand-muted mb-3">Servis sebelumnya</p>
                    <div class="flex flex-col divide-y divide-brand-border">
                        <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('admin.invoices.show', $r)); ?>" class="py-2.5 flex items-center justify-between gap-3 hover:text-blue-400 transition">
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold truncate"><?php echo e($r->perangkat); ?> · <?php echo e($r->layanan); ?></span>
                                    <span class="block text-[11px] text-brand-muted font-mono"><?php echo e($r->nomor); ?> · <?php echo e($r->tanggal->locale('id')->translatedFormat('d M Y')); ?></span>
                                </span>
                                <span class="text-xs font-mono shrink-0"><?php echo e($rp($r->total)); ?></span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </aside>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="/vendor/html2canvas/html2canvas.min.js"></script>
    <script src="/vendor/jspdf/jspdf.umd.min.js"></script>
    <script>
    (function () {
        var nota = document.getElementById('nota');
        var skala = document.getElementById('nota-skala');
        var bingkai = document.getElementById('nota-bingkai');
        var info = document.getElementById('export-info');
        var NOMOR = <?php echo json_encode($invoice->nomor, 15, 512) ?>;
        var WA = <?php echo json_encode($c->wa, 15, 512) ?>;
        var PESAN = <?php echo json_encode($pesan, 15, 512) ?>;
        var LEBAR = 720;

        // Perkecil nota agar muat di layar HP, tanpa mengubah ukuran aslinya.
        function sesuaikan() {
            var s = Math.min(1, bingkai.clientWidth / LEBAR);
            skala.style.transform = s < 1 ? 'scale(' + s + ')' : 'none';
            bingkai.style.height = s < 1 ? (nota.offsetHeight * s) + 'px' : '';
        }
        window.addEventListener('resize', sesuaikan);
        sesuaikan();
        document.fonts && document.fonts.ready.then(sesuaikan);

        function tampilInfo(t) { info.textContent = t || ''; info.classList.toggle('hidden', !t); }

        function render() {
            return html2canvas(nota, {
                scale: 2,
                backgroundColor: '#ffffff',
                useCORS: true,
                windowWidth: 1280,
                onclone: function (doc) {
                    var s = doc.getElementById('nota-skala');
                    if (s) s.style.transform = 'none';
                },
            });
        }

        function unduh(blob, nama) {
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob); a.download = nama;
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(function () { URL.revokeObjectURL(a.href); }, 4000);
        }

        function keBlob(canvas) {
            return new Promise(function (ok) { canvas.toBlob(ok, 'image/png'); });
        }

        function buatPdf(canvas) {
            var pdf = new window.jspdf.jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
            var lebar = 190, tinggi = canvas.height * lebar / canvas.width;
            if (tinggi > 277) { lebar = lebar * 277 / tinggi; tinggi = 277; }
            pdf.setProperties({ title: 'Invoice ' + NOMOR, author: 'RapidTech.mrq' });
            pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', (210 - lebar) / 2, 10, lebar, tinggi);
            return pdf;
        }

        document.querySelectorAll('[data-export]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var jenis = btn.dataset.export, label = btn.innerHTML;
                btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyiapkan...';
                render().then(function (canvas) {
                    if (jenis === 'pdf') {
                        buatPdf(canvas).save('Invoice-' + NOMOR + '.pdf');
                        tampilInfo('PDF tersimpan di folder unduhan.');
                        return;
                    }
                    return keBlob(canvas).then(function (blob) {
                        var file = new File([blob], 'Invoice-' + NOMOR + '.png', { type: 'image/png' });
                        if (jenis === 'wa') {
                            // HP: bagikan gambar langsung ke WhatsApp lewat menu share bawaan.
                            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                                return navigator.share({ files: [file], text: PESAN }).catch(function () {});
                            }
                            // Laptop: unduh gambar, lalu buka chat WA pelanggan untuk dilampirkan manual.
                            unduh(blob, file.name);
                            var url = 'https://wa.me/' + (WA || '') + '?text=' + encodeURIComponent(PESAN);
                            window.open(url, '_blank', 'noopener');
                            tampilInfo('Gambar nota sudah diunduh. Lampirkan file ' + file.name + ' di chat WhatsApp yang terbuka.');
                            return;
                        }
                        unduh(blob, file.name);
                        tampilInfo('Gambar nota tersimpan di folder unduhan.');
                    });
                }).catch(function (e) {
                    console.error(e);
                    tampilInfo('Gagal membuat file. Coba muat ulang halaman, atau pakai tombol Cetak lalu pilih "Simpan sebagai PDF".');
                }).finally(function () {
                    btn.disabled = false; btn.innerHTML = label;
                });
            });
        });
    })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/invoices/show.blade.php ENDPATH**/ ?>