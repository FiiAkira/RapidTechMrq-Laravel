
<?php
    $adaInvoice = $jumlah > 0;
    $pesan = $adaInvoice
        ? "Semua {$jumlah} invoice milik pelanggan ini, beserta bukti pembayarannya, ikut terhapus permanen. Omzet di ringkasan invoice juga akan berkurang."
        : 'Pelanggan ini belum punya invoice, jadi tidak ada data servis yang ikut terhapus.';
?>
<form method="POST" action="<?php echo e(route('admin.customers.destroy', $customer)); ?>"
    data-konfirmasi
    data-judul="Hapus <?php echo e($customer->nama); ?>?"
    data-pesan="<?php echo e($pesan); ?>"
    data-tombol="<?php echo e($adaInvoice ? 'Hapus pelanggan & '.$jumlah.' invoice' : 'Ya, hapus pelanggan'); ?>"
    <?php if($adaInvoice): ?> data-ketik="HAPUS" <?php endif; ?>
    onsubmit="return confirm(this.dataset.pesan)">
    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
    <template data-detail>
        <div class="rounded-xl border border-brand-border bg-brand-dark/60 divide-y divide-brand-border text-sm">
            <div class="flex items-center gap-3 px-4 py-3">
                <span class="w-9 h-9 shrink-0 rounded-full bg-blue-600/15 text-blue-400 font-extrabold font-mono flex items-center justify-center"><?php echo e(strtoupper(mb_substr($customer->nama, 0, 1))); ?></span>
                <span class="min-w-0">
                    <span class="block font-semibold text-brand-text truncate"><?php echo e($customer->nama); ?></span>
                    <span class="block text-xs font-mono text-brand-muted"><?php echo e($customer->waTampil() ?? 'Tanpa nomor WA'); ?></span>
                </span>
            </div>
            <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                <span class="text-brand-muted">Invoice ikut terhapus</span>
                <span class="font-bold <?php echo e($adaInvoice ? 'text-red-400' : 'text-brand-text'); ?>"><?php echo e($jumlah); ?></span>
            </div>
            <?php if($adaInvoice): ?>
                <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                    <span class="text-brand-muted">Nilai transaksi</span>
                    <span class="font-bold text-brand-text"><?php echo e(\App\Models\Invoice::rupiah((int) $total)); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </template>
    <button type="submit" class="<?php echo e($kelas); ?>" title="Hapus pelanggan" aria-label="Hapus pelanggan <?php echo e($customer->nama); ?>"><?php echo $isi; ?></button>
</form>
<?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/customers/_hapus.blade.php ENDPATH**/ ?>