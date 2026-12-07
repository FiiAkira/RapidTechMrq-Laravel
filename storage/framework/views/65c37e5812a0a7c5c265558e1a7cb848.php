<?php if($paginator->hasPages()): ?>
    <nav class="flex items-center justify-center gap-3 text-sm" aria-label="<?php echo e(__('Halaman')); ?>">
        <?php if($paginator->onFirstPage()): ?>
            <span class="px-4 py-2 rounded-xl border border-brand-border text-brand-muted opacity-40"><?php echo e(__('Sebelumnya')); ?></span>
        <?php else: ?>
            <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="px-4 py-2 rounded-xl border border-brand-border text-brand-text hover:border-blue-500 transition"><?php echo e(__('Sebelumnya')); ?></a>
        <?php endif; ?>
        <span class="text-brand-muted font-mono text-xs"><?php echo e($paginator->currentPage()); ?> / <?php echo e($paginator->lastPage()); ?></span>
        <?php if($paginator->hasMorePages()): ?>
            <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="px-4 py-2 rounded-xl border border-brand-border text-brand-text hover:border-blue-500 transition"><?php echo e(__('Berikutnya')); ?></a>
        <?php else: ?>
            <span class="px-4 py-2 rounded-xl border border-brand-border text-brand-muted opacity-40"><?php echo e(__('Berikutnya')); ?></span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
<?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/partials/pagination.blade.php ENDPATH**/ ?>