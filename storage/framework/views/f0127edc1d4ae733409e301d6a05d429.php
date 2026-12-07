<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
    <div class="min-h-[80vh] flex items-center justify-center">
        <div class="w-full max-w-sm">
            <div class="flex flex-col items-center mb-8">
                <img src="/images/logo.png" alt="RapidTech.mrq" class="w-14 h-14 rounded-2xl object-cover mb-4" />
                <h1 class="text-2xl font-extrabold tracking-tight">Masuk Admin</h1>
                <p class="text-sm text-brand-muted mt-1">Kelola invoice, pelanggan, dan galeri</p>
            </div>

            <form method="POST" action="<?php echo e(route('admin.login.submit')); ?>"
                class="rounded-2xl border border-brand-border bg-brand-card p-6 flex flex-col gap-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="email" class="block text-xs font-semibold text-brand-muted mb-1.5">Email</label>
                    <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm focus:outline-none focus:border-blue-500" />
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold text-brand-muted mb-1.5">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm focus:outline-none focus:border-blue-500" />
                </div>
                <label class="flex items-center gap-2 text-xs text-brand-muted">
                    <input type="checkbox" name="ingat" value="1" class="rounded"> Ingat saya di perangkat ini
                </label>

                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-red-400 flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-red-400 flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <button class="mt-2 w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition">
                    Masuk
                </button>
            </form>

            <p class="text-center mt-6">
                <a href="/" class="text-xs text-brand-muted hover:text-brand-text"><i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke website</a>
            </p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/login.blade.php ENDPATH**/ ?>