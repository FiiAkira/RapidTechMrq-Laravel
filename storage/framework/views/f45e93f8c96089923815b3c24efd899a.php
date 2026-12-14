<?php $__env->startSection('title', 'Data Pelanggan'); ?>
<?php ($rp = fn ($n) => \App\Models\Invoice::rupiah((int) $n)); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('admin._tab-tampilan', ['aktif' => 'daftar', 'mode' => 'pelanggan'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Data Pelanggan</h1>
            <p class="text-sm text-brand-muted mt-1"><?php echo e($customers->total()); ?> pelanggan tersimpan otomatis dari invoice servis.</p>
        </div>

        
        <details class="relative sm:self-auto" <?php if($errors->has('sampai') || $errors->has('dari')): ?> open <?php endif; ?>>
            <summary class="list-none [&::-webkit-details-marker]:hidden cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-green-600 hover:bg-green-500 text-white text-sm font-semibold transition select-none">
                <i class="fa-solid fa-file-excel"></i> Export Excel <i class="fa-solid fa-chevron-down text-[10px] opacity-70"></i>
            </summary>
            <form method="GET" action="<?php echo e(route('admin.customers.export')); ?>"
                class="absolute right-0 z-30 mt-2 w-[min(20rem,calc(100vw-2rem))] rounded-2xl border border-brand-border bg-brand-card p-4 shadow-2xl shadow-black/50 flex flex-col gap-3">
                <div>
                    <p class="font-bold text-sm">Export data pelanggan</p>
                    <p class="text-xs text-brand-muted mt-0.5">File .xlsx berisi 2 sheet: daftar pelanggan dan riwayat servis. Kosongkan tanggal untuk semua data.</p>
                </div>
                <?php if($cari): ?>
                    <input type="hidden" name="q" value="<?php echo e($cari); ?>" />
                    <p class="text-xs rounded-lg bg-blue-600/15 text-blue-300 px-3 py-2">Hanya pelanggan yang cocok dengan "<strong><?php echo e($cari); ?></strong>".</p>
                <?php endif; ?>
                <div class="grid grid-cols-2 gap-2">
                    <label class="text-xs text-brand-muted flex flex-col gap-1">Servis dari
                        <input type="date" name="dari" value="<?php echo e(old('dari')); ?>" class="w-full px-2.5 py-2 rounded-lg bg-brand-dark border border-brand-border text-sm text-brand-text focus:outline-none focus:border-blue-500" />
                    </label>
                    <label class="text-xs text-brand-muted flex flex-col gap-1">Sampai
                        <input type="date" name="sampai" value="<?php echo e(old('sampai')); ?>" class="w-full px-2.5 py-2 rounded-lg bg-brand-dark border border-brand-border text-sm text-brand-text focus:outline-none focus:border-blue-500" />
                    </label>
                </div>
                <?php $__errorArgs = ['sampai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-red-400"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php $__errorArgs = ['dari'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-red-400"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <button class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-green-600 hover:bg-green-500 text-white text-sm font-semibold transition">
                    <i class="fa-solid fa-download"></i> Unduh Excel
                </button>
            </form>
        </details>
    </div>

    <form method="GET" class="relative mb-5">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-muted text-xs"></i>
        <input name="q" value="<?php echo e($cari); ?>" type="search" placeholder="Cari nama atau nomor WA..."
            class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-brand-card border border-brand-border text-sm focus:outline-none focus:border-blue-500" />
    </form>

    <?php if($customers->isEmpty()): ?>
        <div class="rounded-2xl border border-dashed border-brand-border p-12 text-center text-brand-muted">
            <i class="fa-solid fa-users text-2xl mb-3"></i>
            <p><?php echo e($cari ? 'Tidak ada pelanggan yang cocok.' : 'Pelanggan akan muncul di sini setelah invoice pertama dibuat.'); ?></p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group relative">
                <a href="<?php echo e(route('admin.customers.show', $c)); ?>" class="block h-full rounded-2xl border border-brand-border bg-brand-card p-5 hover:border-blue-500/50 transition">
                    <div class="flex items-center gap-3 pr-9">
                        <span class="w-11 h-11 rounded-full bg-blue-600/15 text-blue-400 font-extrabold font-mono flex items-center justify-center"><?php echo e(strtoupper(mb_substr($c->nama, 0, 1))); ?></span>
                        <span class="min-w-0">
                            <span class="block font-bold truncate"><?php echo e($c->nama); ?></span>
                            <span class="block text-xs font-mono text-brand-muted"><?php echo e($c->waTampil() ?? 'Tanpa nomor WA'); ?></span>
                        </span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 mt-4 text-center">
                        <div class="rounded-lg bg-brand-dark py-2">
                            <p class="text-base font-extrabold font-mono"><?php echo e($c->invoices_count); ?></p>
                            <p class="text-[10px] text-brand-muted">servis</p>
                        </div>
                        <div class="col-span-2 rounded-lg bg-brand-dark py-2">
                            <p class="text-sm font-extrabold font-mono mt-0.5"><?php echo e($rp($c->total_belanja)); ?></p>
                            <p class="text-[10px] text-brand-muted">total transaksi</p>
                        </div>
                    </div>
                    <?php if($c->servis_terakhir): ?>
                        <p class="text-[11px] text-brand-muted mt-3">Servis terakhir <?php echo e(\Illuminate\Support\Carbon::parse($c->servis_terakhir)->locale('id')->translatedFormat('d M Y')); ?></p>
                    <?php endif; ?>
                </a>
                
                <div class="absolute top-4 right-4">
                    <?php echo $__env->make('admin.customers._hapus', [
                        'customer' => $c,
                        'jumlah' => $c->invoices_count,
                        'total' => $c->total_belanja,
                        'kelas' => 'w-9 h-9 inline-flex items-center justify-center rounded-lg text-brand-muted hover:text-red-400 hover:bg-red-500/10 transition sm:opacity-0 sm:group-hover:opacity-100 focus-visible:opacity-100',
                        'isi' => '<i class="fa-solid fa-trash-can text-sm"></i>',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-6"><?php echo e($customers->links('partials.pagination')); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/customers/index.blade.php ENDPATH**/ ?>