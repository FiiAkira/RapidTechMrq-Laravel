<?php $__env->startSection('title', 'Invoice Servis'); ?>
<?php $rp = fn ($n) => \App\Models\Invoice::rupiah($n); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('admin._tab-tampilan', ['aktif' => 'daftar', 'mode' => 'invoice'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Invoice Servis</h1>
            <p class="text-sm text-brand-muted mt-1">Nota servis dan riwayat pembayaran pelanggan.</p>
        </div>
        <a href="<?php echo e(route('admin.invoices.create')); ?>"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition shadow-md shadow-blue-600/30">
            <i class="fa-solid fa-plus"></i> Invoice Baru
        </a>
    </div>

    
    <?php
        $bulanIni = now()->locale('id')->translatedFormat('F Y');
        $semuaLunas = $ringkasan['belum'] === 0;
        // Kelas ditulis utuh (bukan dirangkai) supaya Tailwind pasti mengenalinya.
        $warna = [
            'biru' => ['ikon' => 'bg-blue-500/15 ring-blue-500/25 text-blue-400', 'glow' => 'bg-blue-500/10', 'hover' => 'hover:border-blue-500/40'],
            'hijau' => ['ikon' => 'bg-green-500/15 ring-green-500/25 text-green-400', 'glow' => 'bg-green-500/10', 'hover' => 'hover:border-green-500/40'],
            'oranye' => ['ikon' => 'bg-orange-500/15 ring-orange-500/25 text-orange-400', 'glow' => 'bg-orange-500/10', 'hover' => 'hover:border-orange-500/40'],
        ];
        $kartu = [
            ['Invoice bulan ini', $ringkasan['jumlah'], 'fa-receipt', 'biru', $bulanIni, null],
            ['Pemasukan lunas', $rp($ringkasan['omzet']), 'fa-sack-dollar', 'hijau', $bulanIni, null],
            ['Belum lunas', $ringkasan['belum'], $semuaLunas ? 'fa-circle-check' : 'fa-clock', $semuaLunas ? 'hijau' : 'oranye',
                $semuaLunas ? 'Semua tagihan sudah lunas' : 'Lihat daftarnya', $semuaLunas ? null : route('admin.invoices.index', ['status' => 'belum'])],
            ['Nilai belum lunas', $rp($ringkasan['nilai_belum']), 'fa-hand-holding-dollar', $semuaLunas ? 'hijau' : 'oranye',
                $semuaLunas ? 'Tidak ada piutang' : 'Total tagihan tertunda', $semuaLunas ? null : route('admin.invoices.index', ['status' => 'belum'])],
        ];
    ?>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
        <?php $__currentLoopData = $kartu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$k, $v, $ikon, $c, $hint, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <<?php echo e($url ? 'a' : 'div'); ?> <?php if($url): ?> href="<?php echo e($url); ?>" <?php endif; ?>
                class="group relative overflow-hidden rounded-2xl border border-brand-border bg-brand-card p-4 sm:p-5 transition <?php echo e($url ? $warna[$c]['hover'] : ''); ?>">
                <span aria-hidden="true" class="pointer-events-none absolute -top-10 -right-10 w-28 h-28 rounded-full blur-2xl <?php echo e($warna[$c]['glow']); ?>"></span>
                <div class="relative flex items-start justify-between gap-3">
                    <p class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-brand-muted leading-snug pt-1"><?php echo e($k); ?></p>
                    <span class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-xl ring-1 flex items-center justify-center <?php echo e($warna[$c]['ikon']); ?>">
                        <i class="fa-solid <?php echo e($ikon); ?> text-sm sm:text-base"></i>
                    </span>
                </div>
                <p class="relative text-xl sm:text-2xl font-extrabold font-mono tracking-tight mt-2 sm:mt-3 truncate"><?php echo e($v); ?></p>
                <p class="relative text-[11px] mt-1 truncate <?php echo e($semuaLunas && in_array($k, ['Belum lunas', 'Nilai belum lunas'], true) ? 'text-green-400' : 'text-brand-muted'); ?>">
                    <?php echo e($hint); ?>

                    <?php if($url): ?><i class="fa-solid fa-arrow-right text-[9px] ml-0.5 transition group-hover:translate-x-0.5"></i><?php endif; ?>
                </p>
            </<?php echo e($url ? 'a' : 'div'); ?>>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <form method="GET" class="flex flex-col sm:flex-row gap-2 mb-5">
        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-muted text-xs"></i>
            <input name="q" value="<?php echo e($cari); ?>" type="search" placeholder="Cari nomor invoice, nama, WA, atau laptop..."
                class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-brand-card border border-brand-border text-sm focus:outline-none focus:border-blue-500" />
        </div>
        <div class="flex gap-2">
            <?php $__currentLoopData = ['' => 'Semua', 'lunas' => 'Lunas', 'belum' => 'Belum lunas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button name="status" value="<?php echo e($v); ?>"
                    class="px-4 py-2.5 rounded-xl border text-sm font-semibold transition <?php echo e((string) $status === $v ? 'border-blue-500 bg-blue-600 text-white' : 'border-brand-border text-brand-muted hover:text-brand-text'); ?>"><?php echo e($t); ?></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </form>

    <?php if($invoices->isEmpty()): ?>
        <div class="rounded-2xl border border-dashed border-brand-border p-12 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-600/15 flex items-center justify-center mb-4">
                <i class="fa-solid fa-file-invoice text-blue-400 text-xl"></i>
            </div>
            <h2 class="font-bold"><?php echo e($cari || $status ? 'Tidak ada invoice yang cocok' : 'Belum ada invoice'); ?></h2>
            <p class="text-sm text-brand-muted mt-1 mb-5"><?php echo e($cari || $status ? 'Coba kata kunci lain.' : 'Buat nota pertama setelah servis selesai.'); ?></p>
            <?php if (! ($cari || $status)): ?>
                <a href="<?php echo e(route('admin.invoices.create')); ?>" class="text-sm font-semibold text-blue-400 hover:underline">Buat invoice pertama</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="rounded-2xl border border-brand-border bg-brand-card overflow-hidden">
            <div class="hidden md:grid grid-cols-12 gap-3 px-5 py-3 border-b border-brand-border text-[11px] font-semibold uppercase tracking-wider text-brand-muted">
                <span class="col-span-2">Nomor</span><span class="col-span-3">Pelanggan</span><span class="col-span-3">Laptop & layanan</span>
                <span class="col-span-2 text-right">Total</span><span class="col-span-2 text-right">Status</span>
            </div>
            <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.invoices.show', $inv)); ?>"
                    class="grid grid-cols-2 md:grid-cols-12 gap-x-3 gap-y-1 px-5 py-3.5 border-b border-brand-border last:border-0 hover:bg-blue-600/5 transition items-center">
                    <span class="md:col-span-2">
                        <span class="block font-mono text-sm font-semibold"><?php echo e($inv->nomor); ?></span>
                        <span class="block text-[11px] text-brand-muted"><?php echo e($inv->tanggal->locale('id')->translatedFormat('d M Y')); ?></span>
                    </span>
                    <span class="md:col-span-3 text-right md:text-left min-w-0">
                        <span class="block text-sm font-semibold truncate"><?php echo e($inv->customer->nama); ?></span>
                        <span class="block text-[11px] text-brand-muted font-mono"><?php echo e($inv->customer->waTampil() ?? '-'); ?></span>
                    </span>
                    <span class="md:col-span-3 min-w-0">
                        <span class="block text-sm truncate"><?php echo e($inv->perangkat); ?></span>
                        <span class="block text-[11px] text-brand-muted"><?php echo e($inv->layanan); ?></span>
                    </span>
                    <span class="md:col-span-2 text-right font-mono text-sm font-bold"><?php echo e($rp($inv->total)); ?></span>
                    <span class="col-span-2 md:col-span-2 md:text-right">
                        <?php if($inv->lunas()): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-500/15 text-green-400 text-[11px] font-bold"><i class="fa-solid fa-circle-check"></i> Lunas</span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-orange-500/15 text-orange-400 text-[11px] font-bold"><i class="fa-solid fa-hourglass-half"></i> Belum lunas</span>
                        <?php endif; ?>
                        <?php if($inv->bukti_bayar): ?>
                            <i class="fa-solid fa-paperclip text-brand-muted text-xs ml-1" title="Ada bukti pembayaran"></i>
                        <?php endif; ?>
                    </span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-6"><?php echo e($invoices->links('partials.pagination')); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/invoices/index.blade.php ENDPATH**/ ?>