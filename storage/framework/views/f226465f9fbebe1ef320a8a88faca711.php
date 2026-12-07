
<?php
    $aktif = app()->getLocale();
    $ringkas = $ringkas ?? false;
?>
<?php if($ringkas): ?>
    <?php $lain = $aktif === 'en' ? 'id' : 'en'; ?>
    <a href="<?php echo e(\App\Support\Bahasa::url($lain)); ?>" hreflang="<?php echo e($lain); ?>" lang="<?php echo e($lain); ?>"
        title="<?php echo e($lain === 'en' ? 'Switch to English' : 'Ganti ke Bahasa Indonesia'); ?>"
        aria-label="<?php echo e($lain === 'en' ? 'Switch to English' : 'Ganti ke Bahasa Indonesia'); ?>"
        class="flex items-center justify-center gap-1 h-9 px-2.5 rounded-lg text-[11px] font-bold tracking-wide
               text-brand-muted hover:text-brand-text hover:bg-brand-border transition">
        <i class="fa-solid fa-globe text-xs text-brand-blue"></i><?php echo e(strtoupper($lain)); ?>

    </a>
<?php else: ?>
    <div class="flex items-center p-0.5 rounded-lg border border-brand-border text-[11px] font-bold tracking-wide"
        role="group" aria-label="<?php echo e($aktif === 'en' ? 'Language' : 'Bahasa'); ?>">
        <?php $__currentLoopData = \App\Support\Bahasa::DAFTAR; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kode => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($kode === $aktif): ?>
                <span aria-current="true" title="<?php echo e($nama); ?>"
                    class="px-2.5 py-1 rounded-md bg-blue-600 text-white"><?php echo e(strtoupper($kode)); ?></span>
            <?php else: ?>
                <a href="<?php echo e(\App\Support\Bahasa::url($kode)); ?>" hreflang="<?php echo e($kode); ?>" lang="<?php echo e($kode); ?>" title="<?php echo e($nama); ?>"
                    class="px-2.5 py-1 rounded-md text-brand-muted hover:text-brand-text transition"><?php echo e(strtoupper($kode)); ?></a>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/partials/pilih-bahasa.blade.php ENDPATH**/ ?>