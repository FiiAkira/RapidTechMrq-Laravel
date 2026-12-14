<?php
    $rp = fn ($n) => \App\Models\Invoice::rupiah((int) $n);
    $modeInvoice = $mode === 'invoice';
    $rute = $modeInvoice ? 'admin.invoices.kalender' : 'admin.customers.kalender';
    $sebelum = $bulan->copy()->subMonthNoOverflow()->format('Y-m');
    $sesudah = $bulan->copy()->addMonthNoOverflow()->format('Y-m');
    $namaHari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $baru = fn ($inv) => substr((string) optional($servisPertama->get($inv->customer_id))->pertama, 0, 10) === $inv->tanggal->toDateString();
    $jumlahServis = fn ($inv) => (int) optional($servisPertama->get($inv->customer_id))->jumlah;
?>
<?php $__env->startSection('title', 'Kalender '.($modeInvoice ? 'Invoice' : 'Pelanggan')); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('admin._tab-tampilan', ['aktif' => 'kalender', 'mode' => $mode], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight"><?php echo e($bulan->locale('id')->translatedFormat('F Y')); ?></h1>
            <p class="text-sm text-brand-muted mt-1"><?php echo e($modeInvoice ? 'Klik tanggal untuk melihat nota servis di hari itu.' : 'Klik tanggal untuk melihat siapa saja yang servis di hari itu.'); ?></p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route($rute, ['bulan' => $sebelum])); ?>" title="Bulan sebelumnya" class="w-10 h-10 inline-flex items-center justify-center rounded-xl border border-brand-border text-brand-muted hover:text-white hover:border-blue-500 transition"><i class="fa-solid fa-chevron-left text-xs"></i></a>
            <a href="<?php echo e(route($rute)); ?>" class="px-4 h-10 inline-flex items-center whitespace-nowrap rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-white hover:border-blue-500 transition">Hari ini</a>
            <a href="<?php echo e(route($rute, ['bulan' => $sesudah])); ?>" title="Bulan berikutnya" class="w-10 h-10 inline-flex items-center justify-center rounded-xl border border-brand-border text-brand-muted hover:text-white hover:border-blue-500 transition"><i class="fa-solid fa-chevron-right text-xs"></i></a>
            <form method="GET" action="<?php echo e(route($rute)); ?>">
                <input type="month" name="bulan" value="<?php echo e($bulan->format('Y-m')); ?>" onchange="this.form.submit()" aria-label="Pilih bulan"
                    data-rt-month data-counts='<?php echo json_encode($perBulan, 15, 512) ?>'
                    class="h-10 px-3 rounded-xl bg-brand-card border border-brand-border text-sm text-brand-text focus:outline-none focus:border-blue-500 [color-scheme:dark]" />
            </form>
        </div>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        <?php
            $kartu = [
                ['Servis bulan ini', $ringkasan['servis'], 'fa-screwdriver-wrench', 'text-blue-400'],
                ['Hari ada servis', $ringkasan['hari_aktif'].' hari', 'fa-calendar-check', 'text-blue-400'],
                $modeInvoice
                    ? ['Pemasukan lunas', $rp($ringkasan['pemasukan']), 'fa-wallet', 'text-green-400']
                    : ['Pelanggan', $ringkasan['pelanggan'].' orang', 'fa-users', 'text-green-400'],
                $modeInvoice
                    ? ['Hari tersibuk', $ringkasan['tersibuk'] ? \Illuminate\Support\Carbon::parse($ringkasan['tersibuk'])->locale('id')->translatedFormat('d M') : '-', 'fa-fire', 'text-orange-400']
                    : ['Pelanggan baru', $ringkasan['baru'].' orang', 'fa-star', 'text-yellow-400'],
            ];
        ?>
        <?php $__currentLoopData = $kartu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$k, $v, $ikon, $w]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl border border-brand-border bg-brand-card p-4">
                <p class="text-[11px] text-brand-muted flex items-center gap-1.5"><i class="fa-solid <?php echo e($ikon); ?> <?php echo e($w); ?>"></i> <?php echo e($k); ?></p>
                <p class="text-lg sm:text-xl font-extrabold font-mono mt-1"><?php echo e($v); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">

        
        <div class="lg:col-span-2 rounded-2xl border border-brand-border bg-brand-card p-2 sm:p-4">
            <div class="grid grid-cols-7 gap-1 sm:gap-2 mb-1 sm:mb-2">
                <?php $__currentLoopData = $namaHari; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="text-center text-[10px] sm:text-[11px] font-mono font-semibold uppercase tracking-wider py-1 <?php echo e($i === 6 ? 'text-red-400/80' : 'text-brand-muted'); ?>"><?php echo e($h); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="grid grid-cols-7 gap-1 sm:gap-2">
                <?php for($hari = $awalGrid->copy(); $hari->lte($akhirGrid); $hari->addDay()): ?>
                    <?php
                        $kunci = $hari->toDateString();
                        $daftar = $perTanggal->get($kunci) ?? collect();
                        $n = $daftar->count();
                        $diBulan = $hari->isSameMonth($bulan);
                        $terpilih = $dipilih && $hari->isSameDay($dipilih);
                        $tingkat = $n === 0 ? '' : ($n / $maks > 0.66 ? 'bg-blue-600/30' : ($n / $maks > 0.33 ? 'bg-blue-600/20' : 'bg-blue-600/10'));
                        $adaBelum = $daftar->contains(fn ($i) => ! $i->lunas());
                        $adaBaru = $daftar->contains($baru);
                    ?>
                    <a href="<?php echo e(route($rute, ['bulan' => $bulan->format('Y-m'), 'tanggal' => $kunci])); ?>#detail"
                        aria-label="<?php echo e($hari->locale('id')->translatedFormat('d F Y')); ?>: <?php echo e($n); ?> servis"
                        class="relative flex flex-col min-h-[58px] sm:min-h-[96px] p-1.5 sm:p-2 rounded-lg sm:rounded-xl border transition
                               <?php echo e($terpilih ? 'border-blue-500 ring-2 ring-blue-500/40' : 'border-brand-border hover:border-blue-500/60'); ?>

                               <?php echo e($tingkat ?: 'bg-brand-dark'); ?> <?php echo e($diBulan ? '' : 'opacity-35'); ?>">
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-xs sm:text-sm font-bold font-mono leading-none
                                         <?php echo e($hari->isToday() ? 'w-6 h-6 -m-0.5 rounded-full bg-blue-600 text-white flex items-center justify-center' : ($hari->isSunday() ? 'text-red-400/80' : 'text-brand-text')); ?>"><?php echo e($hari->day); ?></span>
                            <?php if($n): ?>
                                <span class="hidden sm:inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-blue-600 text-white text-[10px] font-bold leading-none whitespace-nowrap shrink-0"><?php echo e($n); ?> servis</span>
                            <?php endif; ?>
                        </div>

                        <?php if($n): ?>
                            
                            <div class="sm:hidden flex-1 flex flex-col items-center justify-center">
                                <span class="text-base font-extrabold font-mono text-blue-300 leading-none"><?php echo e($n); ?></span>
                                <span class="flex gap-0.5 mt-1">
                                    <span class="w-1.5 h-1.5 rounded-full <?php echo e($adaBelum ? 'bg-orange-400' : 'bg-green-400'); ?>"></span>
                                    <?php if(! $modeInvoice && $adaBaru): ?><span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span><?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="hidden sm:flex flex-col gap-0.5 mt-1.5 min-w-0">
                                <?php $__currentLoopData = $daftar->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="flex items-center gap-1 text-[10px] leading-tight text-brand-text min-w-0">
                                        <span class="w-1.5 h-1.5 shrink-0 rounded-full <?php echo e($inv->lunas() ? 'bg-green-400' : 'bg-orange-400'); ?>"></span>
                                        <span class="truncate"><?php echo e($inv->customer->nama); ?></span>
                                        <?php if(! $modeInvoice && $baru($inv)): ?><i class="fa-solid fa-star text-yellow-400 text-[8px] shrink-0" title="Pelanggan baru"></i><?php endif; ?>
                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if($n > 2): ?>
                                    <span class="text-[10px] text-brand-muted">+<?php echo e($n - 2); ?> lainnya</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </a>
                <?php endfor; ?>
            </div>

            
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-3 px-1 text-[11px] text-brand-muted">
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-400"></span> Lunas</span>
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-orange-400"></span> Ada yang belum lunas</span>
                <?php if (! ($modeInvoice)): ?>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-star text-yellow-400 text-[9px]"></i> Pelanggan baru</span>
                <?php endif; ?>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-600/30 border border-brand-border"></span> Makin pekat = makin ramai</span>
            </div>
        </div>

        
        <aside id="detail" class="rounded-2xl border border-brand-border bg-brand-card p-5 lg:sticky lg:top-24 scroll-mt-28">
            <?php if(! $dipilih): ?>
                <div class="text-center py-8 text-brand-muted">
                    <i class="fa-regular fa-hand-pointer text-2xl mb-3"></i>
                    <p class="text-sm">Pilih tanggal di kalender untuk melihat servis di hari itu.</p>
                </div>
            <?php else: ?>
                <p class="text-[11px] font-mono uppercase tracking-widest text-brand-muted"><?php echo e($dipilih->locale('id')->translatedFormat('l')); ?></p>
                <h2 class="text-lg font-extrabold"><?php echo e($dipilih->locale('id')->translatedFormat('d F Y')); ?></h2>
                <p class="text-xs text-brand-muted mt-0.5 mb-4">
                    <?php echo e($hariIni->count()); ?> servis <?php if($hariIni->count()): ?> · <?php echo e($rp($hariIni->sum('total'))); ?> <?php endif; ?>
                </p>

                <?php $__empty_1 = true; $__currentLoopData = $hariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php if($modeInvoice): ?>
                        <a href="<?php echo e(route('admin.invoices.show', $inv)); ?>" class="block rounded-xl border border-brand-border bg-brand-dark p-3.5 mb-2 hover:border-blue-500/60 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-mono text-[11px] text-brand-muted"><?php echo e($inv->nomor); ?></p>
                                    <p class="text-sm font-bold truncate"><?php echo e($inv->customer->nama); ?></p>
                                    <p class="text-[11px] text-brand-muted truncate"><?php echo e($inv->perangkat); ?> · <?php echo e($inv->layanan); ?></p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="font-mono text-sm font-bold"><?php echo e($rp($inv->total)); ?></p>
                                    <p class="text-[10px] font-bold <?php echo e($inv->lunas() ? 'text-green-400' : 'text-orange-400'); ?>"><?php echo e($inv->lunas() ? 'Lunas' : 'Belum lunas'); ?></p>
                                </div>
                            </div>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('admin.customers.show', $inv->customer)); ?>" class="block rounded-xl border border-brand-border bg-brand-dark p-3.5 mb-2 hover:border-blue-500/60 transition">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 shrink-0 rounded-full bg-blue-600/15 text-blue-400 font-extrabold font-mono flex items-center justify-center"><?php echo e(strtoupper(mb_substr($inv->customer->nama, 0, 1))); ?></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold truncate"><?php echo e($inv->customer->nama); ?></p>
                                    <p class="text-[11px] text-brand-muted truncate"><?php echo e($inv->perangkat); ?> · <?php echo e($inv->layanan); ?></p>
                                </div>
                                <?php if($baru($inv)): ?>
                                    <span class="shrink-0 px-2 py-0.5 rounded-full bg-yellow-400/15 text-yellow-300 text-[10px] font-bold"><i class="fa-solid fa-star mr-0.5"></i> Baru</span>
                                <?php else: ?>
                                    <span class="shrink-0 px-2 py-0.5 rounded-full bg-blue-600/15 text-blue-300 text-[10px] font-bold">Langganan · <?php echo e($jumlahServis($inv)); ?>x</span>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-brand-muted mb-4">Tidak ada servis di tanggal ini.</p>
                <?php endif; ?>

                <?php if($dipilih->lte(today())): ?>
                    <a href="<?php echo e(route('admin.invoices.create', ['tanggal' => $dipilih->toDateString()])); ?>"
                        class="mt-3 flex items-center justify-center gap-2 py-2.5 rounded-xl border border-dashed border-brand-border text-xs font-semibold text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                        <i class="fa-solid fa-plus"></i> Buat invoice di tanggal ini
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </aside>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/calendar.blade.php ENDPATH**/ ?>