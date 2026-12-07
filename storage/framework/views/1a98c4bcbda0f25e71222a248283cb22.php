<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> · RapidTech.mrq</title>
    
    <script>try { if (localStorage.getItem('rapidtech-theme') === 'light') document.documentElement.classList.add('light'); } catch (e) {}</script>
    <?php echo $__env->make('partials.head-assets', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <style>
        /* ===== Mode terang: aksen pastel (dibuat untuk latar gelap) dibuat lebih pekat ===== */
        html.light .text-blue-100 { color: #DBEAFE; }
        html.light .text-blue-200 { color: #1E40AF; }
        html.light .text-blue-300 { color: #1D4ED8; }
        html.light .text-blue-400 { color: #2563EB; }
        html.light .text-green-300, html.light .text-green-400 { color: #15803D; }
        html.light .text-orange-300, html.light .text-orange-400 { color: #C2410C; }
        html.light .text-yellow-300, html.light .text-yellow-400 { color: #B45309; }
        html.light .text-red-300, html.light .text-red-400 { color: #DC2626; }
        html.light .text-red-400\/80, html.light .text-red-400\/90 { color: rgba(220, 38, 38, .85); }
        html.light .hover\:text-blue-400:hover, html.light .group:hover .group-hover\:text-blue-400 { color: #2563EB; }
        html.light .hover\:text-red-400:hover { color: #DC2626; }
        html.light .hover\:text-orange-400:hover { color: #C2410C; }
        /* Teks putih di atas latar transparan/tipis -> gelap. Teks putih di tombol solid tetap putih. */
        html.light .hover\:text-white:hover { color: #0F172A; }
        html.light .peer:checked ~ .peer-checked\:text-white { color: #1E3A8A; }
        html.light .peer:checked ~ .peer-checked\:text-green-300 { color: #15803D; }
        html.light .peer:checked ~ .peer-checked\:text-orange-300 { color: #C2410C; }
        html.light .bg-blue-600\/15.text-white { color: #1E3A8A; }
        html.light .hover\:bg-white\/5:hover { background-color: rgba(15, 23, 42, .06); }
        html.light .shadow-black\/50 { --tw-shadow-color: rgba(15, 23, 42, .15); }
        /* Tombol tema */
        .rt-ikon-terang { display: none; }
        html.light .rt-ikon-terang { display: inline; }
        html.light .rt-ikon-gelap { display: none; }

        /* ===== Modal konfirmasi ===== */
        .rt-modal-latar { opacity: 0; transition: opacity .18s ease; }
        .rt-modal-kartu { opacity: 0; transform: translateY(24px) scale(.97); transition: opacity .18s ease, transform .22s cubic-bezier(.2, .9, .3, 1.2); }
        .rt-modal.rt-buka .rt-modal-latar { opacity: 1; }
        .rt-modal.rt-buka .rt-modal-kartu { opacity: 1; transform: none; }
        .rt-modal.rt-buka .rt-modal-ikon { animation: rt-goyang .5s ease .12s; }
        @keyframes rt-goyang { 0%, 100% { transform: rotate(0); } 25% { transform: rotate(-10deg); } 50% { transform: rotate(8deg); } 75% { transform: rotate(-4deg); } }
        html.light .rt-modal-latar { background-color: rgba(15, 23, 42, .45); }

        /* ===== Toast notifikasi ===== */
        .rt-toast { animation: rt-toast-masuk .3s cubic-bezier(.2, .9, .3, 1.15); }
        .rt-toast-keluar { opacity: 0; transform: translateX(16px); transition: opacity .25s ease, transform .25s ease; }
        @keyframes rt-toast-masuk { from { opacity: 0; transform: translateY(-12px) scale(.96); } }
        @media (prefers-reduced-motion: reduce) {
            .rt-modal-latar, .rt-modal-kartu, .rt-toast, .rt-toast-keluar { transition: none !important; animation: none !important; }
            .rt-modal.rt-buka .rt-modal-ikon { animation: none; }
        }
    </style>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="min-h-screen bg-brand-dark text-brand-text font-sans antialiased">
    <?php if(auth()->guard()->check()): ?>
        <?php
            $menu = [
                ['route' => 'admin.invoices.index', 'aktif' => 'admin.invoices.*', 'ikon' => 'fa-file-invoice', 'label' => 'Invoice'],
                ['route' => 'admin.customers.index', 'aktif' => 'admin.customers.*', 'ikon' => 'fa-users', 'label' => 'Pelanggan'],
                ['route' => 'admin.posts.index', 'aktif' => 'admin.posts.*', 'ikon' => 'fa-images', 'label' => 'Galeri'],
            ];
        ?>
        <header class="sticky top-0 z-40 border-b border-brand-border bg-brand-dark/90 backdrop-blur print:hidden">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                <a href="<?php echo e(route('admin.invoices.index')); ?>" class="flex items-center gap-2.5 shrink-0">
                    <img src="/images/logo.png" alt="RapidTech.mrq" class="w-8 h-8 rounded-lg object-cover" />
                    <span class="font-extrabold tracking-tight">Rapid<span class="text-brand-blue">Tech</span>
                        <span class="ml-1 px-2 py-0.5 rounded-md bg-blue-600/15 text-blue-400 text-[10px] font-mono uppercase tracking-widest align-middle">Admin</span>
                    </span>
                </a>
                <nav class="hidden md:flex items-center gap-1 text-sm">
                    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($m['route'])); ?>"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg transition <?php echo e(request()->routeIs($m['aktif']) ? 'bg-blue-600/15 text-blue-300 font-semibold' : 'text-brand-muted hover:text-brand-text hover:bg-brand-card'); ?>">
                            <i class="fa-solid <?php echo e($m['ikon']); ?> text-xs"></i> <?php echo e($m['label']); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>
                <div class="flex items-center gap-1 sm:gap-2 text-sm">
                    <button type="button" data-ganti-tema title="Ganti mode terang/gelap" aria-label="Ganti mode terang/gelap"
                        class="w-9 h-9 inline-flex items-center justify-center rounded-lg text-brand-muted hover:text-brand-text hover:bg-brand-card transition">
                        <i class="fa-solid fa-moon rt-ikon-gelap"></i><i class="fa-solid fa-sun text-yellow-400 rt-ikon-terang"></i>
                    </button>
                    <a href="/" target="_blank" title="Buka website"
                        class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-lg text-brand-muted hover:text-brand-text hover:bg-brand-card transition">
                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                    </a>
                    <span class="hidden lg:inline text-brand-muted px-2"><?php echo e(auth()->user()->name); ?></span>
                    <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-brand-muted hover:text-red-400 hover:bg-red-500/10 transition">
                            <i class="fa-solid fa-right-from-bracket text-xs"></i> <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
            
            <nav class="md:hidden flex border-t border-brand-border text-xs">
                <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($m['route'])); ?>"
                        class="flex-1 flex flex-col items-center gap-1 py-2.5 <?php echo e(request()->routeIs($m['aktif']) ? 'text-blue-400 font-semibold' : 'text-brand-muted'); ?>">
                        <i class="fa-solid <?php echo e($m['ikon']); ?>"></i> <?php echo e($m['label']); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </header>
    <?php endif; ?>

    <?php if(auth()->guard()->guest()): ?>
        <button type="button" data-ganti-tema title="Ganti mode terang/gelap" aria-label="Ganti mode terang/gelap"
            class="fixed top-4 right-4 z-40 w-10 h-10 inline-flex items-center justify-center rounded-xl border border-brand-border bg-brand-card text-brand-muted hover:text-brand-text transition">
            <i class="fa-solid fa-moon rt-ikon-gelap"></i><i class="fa-solid fa-sun text-yellow-400 rt-ikon-terang"></i>
        </button>
    <?php endif; ?>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 print:p-0 print:max-w-none">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <div id="rt-toasts" aria-live="polite"
        class="fixed z-[70] top-20 inset-x-4 sm:inset-x-auto sm:right-6 sm:w-96 flex flex-col gap-2.5 pointer-events-none print:hidden">
        <?php if(session('status')): ?>
            <?php
                $hapus = str_contains(session('status'), 'dihapus');
                $ikon = $hapus ? 'fa-trash-can text-red-400' : 'fa-circle-check text-green-400';
            ?>
            <div role="status" class="rt-toast pointer-events-auto relative overflow-hidden flex items-start gap-3 pl-4 pr-2 py-3.5 rounded-2xl border border-brand-border bg-brand-card shadow-2xl shadow-black/50">
                <i class="fa-solid <?php echo e($ikon); ?> mt-0.5"></i>
                <p class="flex-1 text-sm text-brand-text leading-snug"><?php echo e(session('status')); ?></p>
                <button type="button" data-tutup-toast aria-label="Tutup"
                    class="-my-1 w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg text-brand-muted hover:text-brand-text hover:bg-white/5 transition">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
                <span data-garis class="absolute left-0 bottom-0 h-0.5 w-full origin-left <?php echo e($hapus ? 'bg-red-500' : 'bg-green-500'); ?>"></span>
            </div>
        <?php endif; ?>
    </div>
    <script>
        document.querySelectorAll('[data-ganti-tema]').forEach(function (b) {
            b.addEventListener('click', function () {
                var terang = document.documentElement.classList.toggle('light');
                try { localStorage.setItem('rapidtech-theme', terang ? 'light' : 'dark'); } catch (e) {}
            });
        });
    </script>
    <script src="/js/admin-ui.js" defer></script>
    <script src="/js/admin-dialog.js" defer></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/layouts/admin.blade.php ENDPATH**/ ?>