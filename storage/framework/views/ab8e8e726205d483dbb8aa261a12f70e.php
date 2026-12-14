<?php $__env->startSection('title', 'Postingan Galeri'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Postingan Galeri</h1>
            <p class="text-sm text-brand-muted mt-1"><?php echo e($posts->total()); ?> postingan · tampil di bagian Bukti Nyata Servis dan halaman /galeri</p>
        </div>
        <a href="<?php echo e(route('admin.posts.create')); ?>"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition shadow-md shadow-blue-600/30">
            <i class="fa-solid fa-plus"></i> Postingan Baru
        </a>
    </div>

    <?php if($posts->isEmpty()): ?>
        <div class="rounded-2xl border border-dashed border-brand-border p-12 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-600/15 flex items-center justify-center mb-4">
                <i class="fa-solid fa-camera text-blue-400 text-xl"></i>
            </div>
            <h2 class="font-bold">Belum ada postingan</h2>
            <p class="text-sm text-brand-muted mt-1 mb-5">Unggah foto hasil servis pertama. Selama galeri kosong, website memakai foto bawaan.</p>
            <a href="<?php echo e(route('admin.posts.create')); ?>" class="text-sm font-semibold text-blue-400 hover:underline">Buat postingan pertama</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="flex flex-col rounded-2xl border border-brand-border bg-brand-card overflow-hidden <?php echo e($post->tampil ? '' : 'opacity-60'); ?>">
                    <div class="relative aspect-square bg-brand-dark">
                        <img src="<?php echo e($post->fotoUrl()); ?>" alt="" loading="lazy" class="w-full h-full object-cover" />
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur text-[11px] font-semibold text-white">
                            <?php echo e($post->layanan); ?>

                        </span>
                        <?php if (! ($post->tampil)): ?>
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-orange-500/90 text-[11px] font-bold text-white">
                                <i class="fa-solid fa-eye-slash mr-1"></i>Disembunyikan
                            </span>
                        <?php endif; ?>
                        <?php if($post->foto_sebelum): ?>
                            <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur text-[11px] text-white">
                                <i class="fa-solid fa-code-compare mr-1"></i>Sebelum/Sesudah
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <p class="text-sm text-brand-text line-clamp-2 flex-1"><?php echo e($post->ringkasan(140)); ?></p>
                        <p class="text-[11px] text-brand-muted font-mono mt-2"><?php echo e($post->created_at->locale('id')->translatedFormat('d M Y, H:i')); ?></p>
                        <div class="mt-4 grid grid-cols-4 gap-2 text-xs">
                            <a href="<?php echo e(route('galeri.show', $post)); ?>" target="_blank" title="Lihat"
                                class="flex items-center justify-center py-2 rounded-lg border border-brand-border text-brand-muted hover:text-brand-text hover:border-blue-500 transition <?php echo e($post->tampil ? '' : 'pointer-events-none opacity-40'); ?>">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="<?php echo e(route('admin.posts.edit', $post)); ?>" title="Edit"
                                class="flex items-center justify-center py-2 rounded-lg border border-brand-border text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="POST" action="<?php echo e(route('admin.posts.toggle', $post)); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button title="<?php echo e($post->tampil ? 'Sembunyikan' : 'Tampilkan'); ?>"
                                    class="w-full flex items-center justify-center py-2 rounded-lg border border-brand-border text-brand-muted hover:text-orange-400 hover:border-orange-500 transition">
                                    <i class="fa-solid <?php echo e($post->tampil ? 'fa-eye-slash' : 'fa-eye'); ?>"></i>
                                </button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.posts.destroy', $post)); ?>"
                                data-konfirmasi
                                data-judul="Hapus postingan ini?"
                                data-pesan="Postingan dan <?php echo e($post->foto_sebelum ? 'kedua fotonya' : 'fotonya'); ?> akan hilang dari galeri website."
                                data-tombol="Ya, hapus postingan"
                                onsubmit="return confirm(this.dataset.pesan)">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <template data-detail>
                                    <div class="flex items-center gap-3 p-2.5 rounded-xl border border-brand-border bg-brand-dark/60">
                                        <img src="<?php echo e($post->fotoUrl()); ?>" alt="" class="w-16 h-16 rounded-lg object-cover shrink-0" />
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-semibold text-blue-400"><?php echo e($post->layanan); ?></p>
                                            <p class="text-sm text-brand-text line-clamp-2 mt-0.5"><?php echo e($post->ringkasan(90)); ?></p>
                                        </div>
                                    </div>
                                </template>
                                <button title="Hapus"
                                    class="w-full flex items-center justify-center py-2 rounded-lg border border-brand-border text-brand-muted hover:text-red-400 hover:border-red-500 transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-8"><?php echo e($posts->links('partials.pagination')); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/posts/index.blade.php ENDPATH**/ ?>