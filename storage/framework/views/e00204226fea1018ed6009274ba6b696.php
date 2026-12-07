<?php
    $baru = ! $invoice->exists;
    $layananTerpilih = old('layanan', $invoice->layanan);
    $status = old('status_bayar', $invoice->status_bayar ?? 'lunas');
    $metode = old('metode_bayar', $invoice->metode_bayar);
    $items = old('items', $invoice->exists
        ? $invoice->items->map(fn ($i) => ['deskripsi' => $i->deskripsi, 'qty' => $i->qty, 'harga' => $i->harga, 'diskon' => $i->diskon])->all()
        : [['deskripsi' => '', 'qty' => 1, 'harga' => '']]);
    $customerId = old('customer_id', $pelanggan?->id);
    $ikonLayanan = [
        'Install Ulang OS' => 'fa-solid fa-arrow-rotate-right', 'Lisensi Windows' => 'fa-brands fa-windows',
        'Cleaning Internal' => 'fa-solid fa-wind', 'Cleaning + Repasta' => 'fa-solid fa-fire-flame-curved',
        'Ganti Baterai' => 'fa-solid fa-battery-quarter', 'Perbaikan Layar' => 'fa-solid fa-display', 'Servis Keyboard' => 'fa-solid fa-keyboard', 'Lainnya' => 'fa-solid fa-ellipsis',
    ];
    // Item cepat sesuai harga di website. Harga kosong = isi sendiri (tergantung unit).
    $itemCepat = [
        ['Install Ulang OS Windows', 100000], ['Lisensi Windows 11 Pro', 150000],
        ['Cleaning Internal', 50000], ['Cleaning + Repasta', 150000], ['Ganti Keyboard', ''], ['Diagnosa', 0],
    ];
    $input = 'w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm focus:outline-none focus:border-blue-500';
    $label = 'block text-xs font-semibold text-brand-muted mb-1.5';
?>
<?php $__env->startSection('title', $baru ? 'Invoice Baru' : 'Edit '.$invoice->nomor); ?>

<?php $__env->startSection('content'); ?>
    <a href="<?php echo e($baru ? route('admin.invoices.index') : route('admin.invoices.show', $invoice)); ?>" class="inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-text mb-6">
        <i class="fa-solid fa-arrow-left text-xs"></i> <?php echo e($baru ? 'Semua invoice' : 'Kembali ke invoice'); ?>

    </a>
    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-1"><?php echo e($baru ? 'Invoice Servis Baru' : 'Edit Invoice'); ?></h1>
    <p class="text-sm text-brand-muted mb-8"><?php echo e($baru ? 'Nomor invoice dibuat otomatis saat diterbitkan.' : $invoice->nomor.' · nomor tidak berubah saat diedit.'); ?></p>

    <?php if($errors->any()): ?>
        <div class="mb-6 px-4 py-3 rounded-xl border border-red-500/30 bg-red-500/10 text-red-300 text-sm">
            <p class="font-semibold mb-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> Periksa lagi isian berikut:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                <?php $__currentLoopData = collect($errors->all())->unique(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($e); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <p class="text-[11px] mt-2 opacity-80">Kalau tadi kamu memilih bukti pembayaran, pilih ulang filenya.</p>
        </div>
    <?php endif; ?>

    <form id="form-invoice" method="POST" enctype="multipart/form-data" novalidate
        action="<?php echo e($baru ? route('admin.invoices.store') : route('admin.invoices.update', $invoice)); ?>"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start pb-28">
        <?php echo csrf_field(); ?>
        <?php if (! ($baru)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

        <div class="lg:col-span-2 flex flex-col gap-5">

            
            <section class="rounded-2xl border border-brand-border bg-brand-card p-5 sm:p-6">
                <h2 class="flex items-center gap-2 text-sm font-bold mb-4"><span class="w-6 h-6 rounded-lg bg-blue-600/15 text-blue-400 text-xs font-mono flex items-center justify-center">1</span> Pelanggan</h2>
                <input type="hidden" name="customer_id" id="customer_id" value="<?php echo e($customerId); ?>">

                <div id="cari-wrap" class="relative mb-4 <?php echo e($customerId ? 'hidden' : ''); ?>">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-muted text-xs"></i>
                    <input id="cari-pelanggan" type="search" autocomplete="off" placeholder="Cari pelanggan lama (nama atau nomor WA)..."
                        class="<?php echo e($input); ?> pl-9" />
                    <div id="hasil-cari" class="hidden absolute z-30 left-0 right-0 mt-1 rounded-xl border border-brand-border bg-brand-card shadow-2xl overflow-hidden"></div>
                </div>

                <div id="pelanggan-lama" class="<?php echo e($customerId ? 'flex' : 'hidden'); ?> items-center gap-3 mb-4 px-3.5 py-2.5 rounded-xl border border-blue-500/40 bg-blue-600/10">
                    <i class="fa-solid fa-user-check text-blue-400"></i>
                    <span class="text-xs text-blue-200 flex-1"><strong>Pelanggan lama.</strong> <span id="info-lama"><?php echo e($pelanggan ? $pelanggan->invoices()->count().'x servis sebelumnya' : ''); ?></span>. Perubahan nama/WA akan memperbarui datanya.</span>
                    <button type="button" id="ganti-pelanggan" class="text-xs font-semibold text-blue-300 hover:underline shrink-0">Ganti</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama" class="<?php echo e($label); ?>">Nama pelanggan <span class="text-red-400">*</span></label>
                        <input id="nama" name="nama" required maxlength="100" value="<?php echo e(old('nama', $pelanggan?->nama)); ?>" class="<?php echo e($input); ?>" placeholder="Contoh: Andi Saputra" />
                    </div>
                    <div>
                        <label for="wa" class="<?php echo e($label); ?>">Nomor WhatsApp</label>
                        <input id="wa" name="wa" inputmode="tel" maxlength="20" value="<?php echo e(old('wa', $pelanggan?->waTampil())); ?>" class="<?php echo e($input); ?> font-mono" placeholder="0812-3456-7890" />
                        <p class="text-[11px] text-brand-muted mt-1">Dipakai untuk mengenali pelanggan yang datang lagi.</p>
                    </div>
                </div>
            </section>

            
            <section class="rounded-2xl border border-brand-border bg-brand-card p-5 sm:p-6">
                <h2 class="flex items-center gap-2 text-sm font-bold mb-4"><span class="w-6 h-6 rounded-lg bg-blue-600/15 text-blue-400 text-xs font-mono flex items-center justify-center">2</span> Perangkat &amp; kendala</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                    <div class="sm:col-span-2">
                        <label for="perangkat" class="<?php echo e($label); ?>">Laptop (merek &amp; tipe) <span class="text-red-400">*</span></label>
                        <input id="perangkat" name="perangkat" required maxlength="150" value="<?php echo e(old('perangkat', $invoice->perangkat)); ?>" class="<?php echo e($input); ?>" placeholder="Contoh: ASUS VivoBook 14 X415" />
                    </div>
                    <div>
                        <label for="tanggal" class="<?php echo e($label); ?>">Tanggal servis <span class="text-red-400">*</span></label>
                        <input id="tanggal" name="tanggal" type="date" data-rt-date required max="<?php echo e(today()->toDateString()); ?>" value="<?php echo e(old('tanggal', $invoice->tanggal?->toDateString())); ?>" class="<?php echo e($input); ?>" />
                    </div>
                </div>

                <fieldset class="mb-5">
                    <legend class="<?php echo e($label); ?>">Jenis layanan <span class="text-red-400">*</span></legend>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <?php $__currentLoopData = \App\Models\Post::LAYANAN; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="layanan" value="<?php echo e($l); ?>" class="peer sr-only" <?php if($layananTerpilih === $l): echo 'checked'; endif; ?>>
                                <span class="flex items-center gap-2 h-full px-2.5 py-2 rounded-xl border border-brand-border bg-brand-dark text-[11px] font-semibold text-brand-muted transition
                                             hover:border-blue-500/60 hover:text-brand-text peer-checked:border-blue-500 peer-checked:bg-blue-600/15 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500/60">
                                    <i class="<?php echo e($ikonLayanan[$l]); ?> text-blue-400 w-4 text-center"></i>
                                    <span class="leading-tight"><?php echo e($l); ?></span>
                                </span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </fieldset>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="keluhan" class="<?php echo e($label); ?>">Kerusakan / kendala <span class="text-red-400">*</span></label>
                        <textarea id="keluhan" name="keluhan" rows="4" required maxlength="2000" class="<?php echo e($input); ?>" placeholder="Contoh: Laptop sering mati sendiri saat dipakai lama, kipas berisik."><?php echo e(old('keluhan', $invoice->keluhan)); ?></textarea>
                    </div>
                    <div>
                        <label for="pengerjaan" class="<?php echo e($label); ?>">Deskripsi pengerjaan</label>
                        <textarea id="pengerjaan" name="pengerjaan" rows="4" maxlength="3000" class="<?php echo e($input); ?>" placeholder="Contoh: Bongkar total, bersihkan kipas & heatsink, ganti thermal paste. Suhu turun dari 95°C ke 70°C."><?php echo e(old('pengerjaan', $invoice->pengerjaan)); ?></textarea>
                    </div>
                </div>

                <div class="mt-4 sm:max-w-xs">
                    <label for="teknisi" class="<?php echo e($label); ?>">Teknisi</label>
                    <select id="teknisi" name="teknisi" data-rt-select class="<?php echo e($input); ?>">
                        <option value="" data-icon="fa-solid fa-user-slash">Tidak dicantumkan</option>
                        <?php $__currentLoopData = \App\Models\Invoice::TEKNISI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($t); ?>" data-avatar="<?php echo e(mb_substr($t, 0, 1)); ?>" data-hint="Teknisi RapidTech" <?php if(old('teknisi', $invoice->teknisi) === $t): echo 'selected'; endif; ?>><?php echo e($t); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </section>

            
            <section class="rounded-2xl border border-brand-border bg-brand-card p-5 sm:p-6">
                <h2 class="flex items-center gap-2 text-sm font-bold mb-4"><span class="w-6 h-6 rounded-lg bg-blue-600/15 text-blue-400 text-xs font-mono flex items-center justify-center">3</span> Rincian biaya</h2>

                <div class="hidden sm:grid grid-cols-12 gap-2 px-1 mb-2 text-[11px] font-semibold text-brand-muted">
                    <span class="col-span-6">Keterangan</span><span class="col-span-1 text-center">Qty</span><span class="col-span-2">Harga (Rp)</span><span class="col-span-2 text-right">Subtotal</span><span></span>
                </div>
                <div id="items" class="flex flex-col gap-2"></div>
                <p class="mt-2 px-1 text-[11px] text-brand-muted"><i class="fa-solid fa-tag text-green-400 mr-1"></i>Klik <b>Diskon</b> di bawah item untuk memberi potongan. Bisa nominal (<span class="font-mono">50.000</span>) atau persen (<span class="font-mono">10%</span>). Di nota, harga lama tampil dicoret.</p>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <button type="button" id="tambah-item" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-dashed border-brand-border text-xs font-semibold text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                        <i class="fa-solid fa-plus"></i> Tambah item
                    </button>
                    <span class="text-[11px] text-brand-muted ml-1">Cepat:</span>
                    <?php $__currentLoopData = $itemCepat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$d, $h]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="item-cepat px-2.5 py-1.5 rounded-lg bg-brand-dark border border-brand-border text-[11px] text-brand-muted hover:text-brand-text hover:border-blue-500/60 transition"
                            data-deskripsi="<?php echo e($d); ?>" data-harga="<?php echo e($h); ?>"><?php echo e($d); ?></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        </div>

        
        <aside id="pembayaran" class="flex flex-col gap-5 lg:sticky lg:top-24">
            <section class="rounded-2xl border border-brand-border bg-brand-card p-5 sm:p-6">
                <h2 class="flex items-center gap-2 text-sm font-bold mb-4"><span class="w-6 h-6 rounded-lg bg-blue-600/15 text-blue-400 text-xs font-mono flex items-center justify-center">4</span> Pembayaran</h2>

                <div class="grid grid-cols-2 gap-2 mb-4">
                    <?php $__currentLoopData = ['lunas' => ['Lunas', 'fa-circle-check', 'peer-checked:border-green-500 peer-checked:bg-green-500/15 peer-checked:text-green-300'], 'belum' => ['Belum lunas', 'fa-hourglass-half', 'peer-checked:border-orange-500 peer-checked:bg-orange-500/15 peer-checked:text-orange-300']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => [$t, $ikon, $w]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="status_bayar" value="<?php echo e($v); ?>" class="peer sr-only" <?php if($status === $v): echo 'checked'; endif; ?>>
                            <span class="flex items-center justify-center gap-2 py-2.5 rounded-xl border border-brand-border bg-brand-dark text-xs font-bold text-brand-muted transition
                                         <?php echo e($w); ?>">
                                <i class="fa-solid <?php echo e($ikon); ?>"></i> <?php echo e($t); ?>

                            </span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div id="metode-wrap" class="mb-5">
                    <p class="<?php echo e($label); ?>">Metode pembayaran</p>
                    <div class="grid grid-cols-3 gap-2">
                        <?php $__currentLoopData = \App\Models\Invoice::METODE; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_bayar" value="<?php echo e($m); ?>" class="peer sr-only" <?php if($metode === $m): echo 'checked'; endif; ?>>
                                <span class="block text-center py-2 rounded-lg border border-brand-border bg-brand-dark text-xs font-semibold text-brand-muted transition
                                             peer-checked:border-blue-500 peer-checked:bg-blue-600/15 peer-checked:text-white"><?php echo e($m); ?></span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <p class="text-xs font-semibold text-brand-muted">Bukti pembayaran</p>
                        <span class="text-[10px] text-brand-muted"><i class="fa-solid fa-lock mr-1"></i>Disimpan privat</span>
                    </div>
                    <input id="bukti_bayar" name="bukti_bayar" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" tabindex="-1">
                    <input id="bukti-kamera" type="file" accept="image/*" capture="environment" class="sr-only" tabindex="-1">

                    <div id="bukti-preview" class="<?php echo e($invoice->bukti_bayar ? '' : 'hidden'); ?> relative mb-2 rounded-xl overflow-hidden border border-brand-border bg-brand-dark">
                        <img id="bukti-img" src="<?php echo e($invoice->bukti_bayar ? route('admin.invoices.bukti', $invoice) : ''); ?>" alt="Bukti pembayaran" class="w-full max-h-64 object-contain" />
                        <button type="button" id="bukti-hapus" title="Hapus bukti" class="absolute top-2 right-2 w-8 h-8 rounded-lg bg-black/70 text-white hover:bg-red-600 transition">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <?php if (! ($baru)): ?>
                        <input type="hidden" name="hapus_bukti" id="hapus_bukti" value="0">
                    <?php endif; ?>

                    <div id="bukti-drop" class="grid grid-cols-2 gap-2 rounded-xl">
                        <button type="button" id="btn-unggah" class="flex flex-col items-center gap-1.5 py-4 rounded-xl border-2 border-dashed border-brand-border text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                            <i class="fa-solid fa-file-arrow-up text-lg"></i>
                            <span class="text-[11px] font-semibold">Unggah screenshot</span>
                        </button>
                        <button type="button" id="btn-kamera" class="flex flex-col items-center gap-1.5 py-4 rounded-xl border-2 border-dashed border-brand-border text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                            <i class="fa-solid fa-camera text-lg"></i>
                            <span class="text-[11px] font-semibold">Ambil foto</span>
                        </button>
                    </div>
                    <p class="text-[11px] text-brand-muted mt-2">Bisa juga tarik file ke sini. Bukti tidak ikut tercetak di nota.</p>
                    <p id="bukti-error" class="hidden text-xs text-red-400 mt-2"></p>
                </div>
            </section>
        </aside>

        
        <div class="fixed bottom-0 inset-x-0 z-30 border-t border-brand-border bg-brand-dark/95 backdrop-blur">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] text-brand-muted font-mono uppercase tracking-widest">Total</p>
                    <p id="total" class="text-xl sm:text-2xl font-extrabold font-mono">Rp 0</p>
                    <p id="hemat" class="hidden text-[11px] font-semibold text-green-400"></p>
                </div>
                <button type="button" id="btn-periksa" class="inline-flex items-center gap-2 px-5 sm:px-7 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition shadow-md shadow-blue-600/30">
                    <i class="fa-solid fa-clipboard-check"></i> <?php echo e($baru ? 'Periksa & Terbitkan' : 'Periksa & Simpan'); ?>

                </button>
            </div>
        </div>
    </form>

    
    <div id="konfirmasi" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="konfirmasi-judul">
        <div class="w-full max-w-lg max-h-full overflow-y-auto rounded-2xl border border-brand-border bg-brand-card shadow-2xl">
            <div class="px-6 py-5 border-b border-brand-border">
                <h2 id="konfirmasi-judul" class="text-lg font-bold"><?php echo e($baru ? 'Terbitkan invoice?' : 'Simpan perubahan?'); ?></h2>
                <p class="text-xs text-brand-muted mt-1">Periksa sekali lagi. Data pelanggan akan <?php echo e($baru ? 'tersimpan' : 'diperbarui'); ?> otomatis.</p>
            </div>
            <div id="ringkasan" class="px-6 py-5 text-sm flex flex-col gap-3"></div>
            <div class="flex gap-3 px-6 py-4 border-t border-brand-border">
                <button type="button" data-tutup class="flex-1 py-2.5 rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-white transition">Ubah lagi</button>
                <button type="button" id="btn-konfirmasi" class="flex-[2] py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition disabled:opacity-60">
                    <i class="fa-solid fa-check mr-1.5"></i> <?php echo e($baru ? 'Konfirmasi & Terbitkan' : 'Konfirmasi & Simpan'); ?>

                </button>
            </div>
        </div>
    </div>

    
    <div id="kamera" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/85" role="dialog" aria-modal="true">
        <div class="w-full max-w-lg rounded-2xl border border-brand-border bg-brand-card overflow-hidden">
            <video id="kamera-video" autoplay playsinline muted class="w-full bg-black aspect-[4/3] object-cover"></video>
            <div class="flex gap-3 p-4">
                <button type="button" id="kamera-tutup" class="flex-1 py-2.5 rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-white">Batal</button>
                <button type="button" id="kamera-jepret" class="flex-[2] py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold"><i class="fa-solid fa-camera mr-1.5"></i> Ambil foto</button>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var rp = function (n) { return 'Rp ' + (Number(n) || 0).toLocaleString('id-ID'); };
    var esc = function (t) { var d = document.createElement('div'); d.textContent = t == null ? '' : String(t); return d.innerHTML; };
    var form = $('#form-invoice');

    // ================= Rincian biaya =================
    var wadah = $('#items'), urut = 0;
    var awal = <?php echo json_encode(array_values($items), 15, 512) ?>;

    function baris(data) {
        var i = urut++;
        var el = document.createElement('div');
        el.className = 'item-row grid grid-cols-12 gap-2 items-center p-2 sm:p-1 rounded-xl sm:rounded-none bg-brand-dark sm:bg-transparent border border-brand-border sm:border-0';
        el.innerHTML =
            '<input name="items[' + i + '][deskripsi]" maxlength="150" placeholder="Contoh: Ganti thermal paste" class="i-desk col-span-12 sm:col-span-6 px-3 py-2 rounded-lg bg-brand-dark border border-brand-border text-sm focus:outline-none focus:border-blue-500">' +
            '<input name="items[' + i + '][qty]" type="number" min="1" max="999" value="1" class="i-qty col-span-2 sm:col-span-1 px-2 py-2 rounded-lg bg-brand-dark border border-brand-border text-sm text-center focus:outline-none focus:border-blue-500">' +
            '<input type="text" inputmode="numeric" placeholder="0" class="i-harga-tampil col-span-5 sm:col-span-2 px-3 py-2 rounded-lg bg-brand-dark border border-brand-border text-sm font-mono focus:outline-none focus:border-blue-500">' +
            '<input type="hidden" name="items[' + i + '][harga]" class="i-harga">' +
            '<span class="i-sub col-span-4 sm:col-span-2 whitespace-nowrap text-right text-xs sm:text-sm font-mono text-brand-text">Rp 0</span>' +
            '<button type="button" title="Hapus item" class="i-hapus col-span-1 h-8 rounded-lg text-brand-muted hover:text-red-400 hover:bg-red-500/10 transition"><i class="fa-solid fa-trash-can text-xs"></i></button>' +
            // ---- Diskon ----
            '<input type="hidden" name="items[' + i + '][diskon]" class="i-diskon" value="0">' +
            '<div class="col-span-12 -mt-0.5">' +
                '<button type="button" class="i-buka-diskon inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[11px] font-semibold text-brand-muted hover:text-green-400 hover:bg-green-500/10 transition">' +
                    '<i class="fa-solid fa-tag text-[10px]"></i> Diskon</button>' +
                '<div class="i-diskon-panel hidden flex-wrap items-center gap-x-2 gap-y-1.5 px-2.5 py-2 rounded-lg border border-dashed border-green-500/40 bg-green-500/5">' +
                    '<i class="fa-solid fa-tag text-green-400 text-xs"></i>' +
                    '<span class="text-[11px] font-semibold text-brand-muted">Potongan / unit</span>' +
                    '<input type="text" inputmode="decimal" placeholder="50.000 / 10%" class="i-diskon-tampil w-28 px-2.5 py-1.5 rounded-md bg-brand-dark border border-brand-border text-xs font-mono focus:outline-none focus:border-green-500">' +
                    '<span class="flex gap-1">' +
                        ['25000', '50000', '10%'].map(function (v) {
                            return '<button type="button" class="i-diskon-cepat px-2 py-1 rounded-md border border-brand-border text-[10px] font-semibold text-brand-muted hover:text-green-400 hover:border-green-500/60 transition" data-nilai="' + v + '">' +
                                (v.indexOf('%') > -1 ? v : 'Rp ' + (v / 1000) + 'rb') + '</button>';
                        }).join('') +
                    '</span>' +
                    '<span class="i-diskon-info text-[11px] font-semibold sm:ml-auto"></span>' +
                    '<button type="button" title="Hapus diskon" class="i-tutup-diskon w-6 h-6 inline-flex items-center justify-center rounded-md text-brand-muted hover:text-red-400 hover:bg-red-500/10 transition"><i class="fa-solid fa-xmark text-[10px]"></i></button>' +
                '</div>' +
            '</div>';
        $('.i-desk', el).value = data.deskripsi || '';
        $('.i-qty', el).value = data.qty || 1;
        setHarga(el, data.harga);
        if (Number(data.diskon) > 0) { bukaDiskon(el, false); setDiskon(el, data.diskon); }
        wadah.appendChild(el);
        hitung();
        return el;
    }

    function setHarga(el, nilai) {
        var angka = String(nilai == null ? '' : nilai).replace(/\D/g, '');
        $('.i-harga', el).value = angka;
        $('.i-harga-tampil', el).value = angka === '' ? '' : Number(angka).toLocaleString('id-ID');
    }

    // ---- Diskon per item: angka biasa = rupiah, diakhiri % = persen dari harga ----
    function bukaDiskon(el, fokus) {
        $('.i-buka-diskon', el).classList.add('hidden');
        $('.i-diskon-panel', el).classList.replace('hidden', 'flex');
        if (fokus) $('.i-diskon-tampil', el).focus();
    }
    function tutupDiskon(el) {
        $('.i-diskon-panel', el).classList.replace('flex', 'hidden');
        $('.i-buka-diskon', el).classList.remove('hidden');
        setDiskon(el, '');
    }
    function setDiskon(el, nilai) {
        var s = String(nilai == null ? '' : nilai).trim(), tampil = $('.i-diskon-tampil', el);
        if (s.indexOf('%') > -1) {
            var p = parseFloat(s.replace(',', '.').replace(/[^\d.]/g, ''));
            el.dataset.persen = isNaN(p) ? '' : Math.min(p, 100);
            tampil.value = s;
        } else {
            delete el.dataset.persen;
            var angka = s.replace(/\D/g, '');
            $('.i-diskon', el).value = angka || '0';
            tampil.value = angka === '' ? '' : Number(angka).toLocaleString('id-ID');
        }
    }
    function nilaiDiskon(el, harga) {
        if (el.dataset.persen !== undefined) {
            var d = el.dataset.persen === '' ? 0 : Math.round(harga * Number(el.dataset.persen) / 100);
            $('.i-diskon', el).value = d;
            return d;
        }
        return parseInt($('.i-diskon', el).value, 10) || 0;
    }

    function hitung() {
        var total = 0, normal = 0;
        wadah.querySelectorAll('.item-row').forEach(function (el) {
            var q = parseInt($('.i-qty', el).value, 10) || 0, h = parseInt($('.i-harga', el).value, 10) || 0;
            var d = nilaiDiskon(el, h), lebih = d > h, akhir = Math.max(0, h - d);
            var info = $('.i-diskon-info', el), sub = $('.i-sub', el);
            el.classList.toggle('i-diskon-salah', lebih);
            if (d > 0) {
                sub.innerHTML = '<s class="block text-[10px] leading-tight text-brand-muted">' + rp(q * h) + '</s><span class="text-green-400">' + rp(q * akhir) + '</span>';
                info.className = 'i-diskon-info text-[11px] font-semibold sm:ml-auto ' + (lebih ? 'text-red-400' : 'text-green-400');
                info.innerHTML = lebih ? '<i class="fa-solid fa-circle-exclamation mr-1"></i>Potongan melebihi harga'
                    : '<s class="text-brand-muted font-normal">' + rp(h) + '</s> → ' + rp(akhir) + (h ? ' · hemat ' + Math.round(d / h * 100) + '%' : '');
            } else {
                sub.textContent = rp(q * h);
                info.textContent = '';
            }
            total += q * akhir;
            normal += q * h;
        });
        $('#total').textContent = rp(total);
        var hemat = $('#hemat');
        hemat.classList.toggle('hidden', normal <= total);
        hemat.innerHTML = 'Hemat ' + rp(normal - total) + '<span class="hidden sm:inline"> dari <s class="font-normal opacity-80">' + rp(normal) + '</s></span>';
        return total;
    }

    wadah.addEventListener('input', function (e) {
        var el = e.target.closest('.item-row');
        if (e.target.classList.contains('i-harga-tampil')) {
            var pos = e.target.value.length - e.target.selectionStart;
            setHarga(el, e.target.value);
            e.target.setSelectionRange(e.target.value.length - pos, e.target.value.length - pos);
        }
        if (e.target.classList.contains('i-diskon-tampil')) {
            var persen = e.target.value.indexOf('%') > -1, pos2 = e.target.value.length - e.target.selectionStart;
            setDiskon(el, e.target.value);
            if (!persen) e.target.setSelectionRange(e.target.value.length - pos2, e.target.value.length - pos2);
        }
        hitung();
    });
    wadah.addEventListener('click', function (e) {
        var el = e.target.closest('.item-row');
        if (e.target.closest('.i-buka-diskon')) { bukaDiskon(el, true); return; }
        if (e.target.closest('.i-tutup-diskon')) { tutupDiskon(el); hitung(); return; }
        var cepat = e.target.closest('.i-diskon-cepat');
        if (cepat) { setDiskon(el, cepat.dataset.nilai); hitung(); return; }
        if (!e.target.closest('.i-hapus')) return;
        var rows = wadah.querySelectorAll('.item-row');
        var el = e.target.closest('.item-row');
        if (rows.length === 1) { $('.i-desk', el).value = ''; setHarga(el, ''); $('.i-qty', el).value = 1; tutupDiskon(el); }
        else el.remove();
        hitung();
    });
    $('#tambah-item').addEventListener('click', function () { $('.i-desk', baris({})).focus(); });
    document.querySelectorAll('.item-cepat').forEach(function (b) {
        b.addEventListener('click', function () {
            // Pakai baris kosong pertama kalau ada, kalau tidak tambah baris baru
            var kosong = Array.prototype.find.call(wadah.querySelectorAll('.item-row'), function (el) { return !$('.i-desk', el).value.trim(); });
            var el = kosong || baris({});
            $('.i-desk', el).value = b.dataset.deskripsi;
            setHarga(el, b.dataset.harga);
            hitung();
            // Harga tergantung unit (misalnya keyboard): langsung arahkan ke kolom harga
            if (b.dataset.harga === '') $('.i-harga-tampil', el).focus();
        });
    });
    (awal.length ? awal : [{}]).forEach(baris);

    // ================= Pelanggan lama =================
    var cari = $('#cari-pelanggan'), hasil = $('#hasil-cari'), timer = null;
    var URL_CARI = <?php echo json_encode(route('admin.customers.cari'), 15, 512) ?>;

    function pilihPelanggan(p) {
        $('#customer_id').value = p.id;
        $('#nama').value = p.nama;
        $('#wa').value = p.wa || '';
        $('#info-lama').textContent = p.servis + 'x servis sebelumnya' + (p.perangkat ? ', terakhir ' + p.perangkat : '');
        $('#pelanggan-lama').classList.replace('hidden', 'flex');
        $('#cari-wrap').classList.add('hidden');
        hasil.classList.add('hidden');
        cari.value = '';
        if (!$('#perangkat').value && p.perangkat) $('#perangkat').value = p.perangkat;
    }
    $('#ganti-pelanggan').addEventListener('click', function () {
        $('#customer_id').value = '';
        $('#nama').value = ''; $('#wa').value = '';
        $('#pelanggan-lama').classList.replace('flex', 'hidden');
        $('#cari-wrap').classList.remove('hidden');
        cari.focus();
    });
    cari.addEventListener('input', function () {
        clearTimeout(timer);
        var q = cari.value.trim();
        if (q.length < 2) { hasil.classList.add('hidden'); return; }
        timer = setTimeout(function () {
            fetch(URL_CARI + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (!data.length) {
                        hasil.innerHTML = '<p class="px-4 py-3 text-xs text-brand-muted">Belum ada pelanggan dengan nama/nomor itu. Isi data di bawah untuk pelanggan baru.</p>';
                    } else {
                        hasil.innerHTML = data.map(function (p, i) {
                            return '<button type="button" data-i="' + i + '" class="w-full text-left px-4 py-2.5 flex items-center gap-3 hover:bg-blue-600/10 border-b border-brand-border last:border-0">' +
                                '<span class="w-8 h-8 rounded-full bg-blue-600/15 text-blue-400 text-xs font-bold flex items-center justify-center">' + esc(p.nama.charAt(0).toUpperCase()) + '</span>' +
                                '<span class="flex-1 min-w-0"><span class="block text-sm font-semibold truncate">' + esc(p.nama) + '</span>' +
                                '<span class="block text-[11px] text-brand-muted font-mono">' + esc(p.wa || 'tanpa WA') + ' · ' + p.servis + 'x servis</span></span></button>';
                        }).join('');
                        hasil.querySelectorAll('[data-i]').forEach(function (b) {
                            b.addEventListener('click', function () { pilihPelanggan(data[b.dataset.i]); });
                        });
                    }
                    hasil.classList.remove('hidden');
                });
        }, 250);
    });
    document.addEventListener('click', function (e) { if (!e.target.closest('#cari-wrap')) hasil.classList.add('hidden'); });

    // ================= Pembayaran =================
    function sinkronStatus() {
        var lunas = form.querySelector('input[name=status_bayar]:checked')?.value === 'lunas';
        $('#metode-wrap').style.opacity = lunas ? '1' : '.5';
    }
    form.querySelectorAll('input[name=status_bayar]').forEach(function (r) { r.addEventListener('change', sinkronStatus); });
    sinkronStatus();

    var buktiInput = $('#bukti_bayar');
    function setBukti(file) {
        var err = $('#bukti-error');
        if (file && !/^image\/(jpeg|png|webp)$/.test(file.type)) { err.textContent = 'Bukti harus berupa gambar JPG, PNG, atau WebP.'; err.classList.remove('hidden'); return; }
        if (file && file.size > 8 * 1024 * 1024) { err.textContent = 'Ukuran bukti maksimal 8 MB.'; err.classList.remove('hidden'); return; }
        err.classList.add('hidden');
        var dt = new DataTransfer();
        if (file) dt.items.add(file);
        buktiInput.files = dt.files;
        if (file) {
            $('#bukti-img').src = URL.createObjectURL(file);
            $('#bukti-preview').classList.remove('hidden');
            if ($('#hapus_bukti')) $('#hapus_bukti').value = '0';
        }
    }
    $('#btn-unggah').addEventListener('click', function () { buktiInput.click(); });
    buktiInput.addEventListener('change', function () { setBukti(buktiInput.files[0]); });
    $('#bukti-kamera').addEventListener('change', function (e) { setBukti(e.target.files[0]); e.target.value = ''; });
    $('#bukti-hapus').addEventListener('click', function () {
        setBukti(null);
        $('#bukti-preview').classList.add('hidden');
        $('#bukti-img').src = '';
        if ($('#hapus_bukti')) $('#hapus_bukti').value = '1';
    });

    // Tarik & lepas file bukti
    ['dragover', 'drop'].forEach(function (ev) { window.addEventListener(ev, function (e) { e.preventDefault(); }); });
    var zona = $('#pembayaran');
    zona.addEventListener('drop', function (e) { var f = e.dataTransfer && e.dataTransfer.files[0]; if (f) setBukti(f); });

    // Kamera: HP pakai aplikasi kamera bawaan, laptop pakai webcam
    var stream = null, modalKamera = $('#kamera'), video = $('#kamera-video');
    var layarSentuh = window.matchMedia('(pointer: coarse)').matches;
    $('#btn-kamera').addEventListener('click', function () {
        if (layarSentuh || !(navigator.mediaDevices && navigator.mediaDevices.getUserMedia)) {
            $('#bukti-kamera').click();
            return;
        }
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false }).then(function (s) {
            stream = s; video.srcObject = s;
            modalKamera.classList.replace('hidden', 'flex');
        }).catch(function () {
            $('#bukti-kamera').click(); // izin ditolak / tidak ada kamera: pakai pemilih file
        });
    });
    function tutupKamera() {
        if (stream) stream.getTracks().forEach(function (t) { t.stop(); });
        stream = null; modalKamera.classList.replace('flex', 'hidden');
    }
    $('#kamera-tutup').addEventListener('click', tutupKamera);
    $('#kamera-jepret').addEventListener('click', function () {
        var c = document.createElement('canvas');
        c.width = video.videoWidth; c.height = video.videoHeight;
        c.getContext('2d').drawImage(video, 0, 0);
        c.toBlob(function (b) {
            setBukti(new File([b], 'bukti-kamera.jpg', { type: 'image/jpeg' }));
            tutupKamera();
        }, 'image/jpeg', 0.9);
    });

    // ================= Konfirmasi =================
    var modal = $('#konfirmasi');
    function wajib() {
        var masalah = [];
        if (!$('#nama').value.trim()) masalah.push('Nama pelanggan');
        if (!$('#perangkat').value.trim()) masalah.push('Laptop (merek & tipe)');
        if (!$('#tanggal').value) masalah.push('Tanggal servis');
        if (!form.querySelector('input[name=layanan]:checked')) masalah.push('Jenis layanan');
        if (!$('#keluhan').value.trim()) masalah.push('Kerusakan / kendala');
        var adaItem = false;
        wadah.querySelectorAll('.item-row').forEach(function (el) {
            if ($('.i-desk', el).value.trim() && $('.i-harga', el).value !== '') adaItem = true;
        });
        if (!adaItem) masalah.push('Minimal satu rincian biaya (keterangan + harga)');
        hitung();
        wadah.querySelectorAll('.item-row.i-diskon-salah').forEach(function (el) {
            masalah.push('Diskon melebihi harga: ' + ($('.i-desk', el).value.trim() || 'item tanpa keterangan'));
        });
        var lunas = form.querySelector('input[name=status_bayar]:checked')?.value === 'lunas';
        if (lunas && !form.querySelector('input[name=metode_bayar]:checked')) masalah.push('Metode pembayaran');
        return masalah;
    }

    $('#btn-periksa').addEventListener('click', function () {
        var masalah = wajib(), r = $('#ringkasan');
        if (masalah.length) {
            r.innerHTML = '<div class="px-4 py-3 rounded-xl border border-red-500/30 bg-red-500/10 text-red-300 text-xs"><p class="font-semibold mb-1">Lengkapi dulu:</p><ul class="list-disc list-inside">' +
                masalah.map(function (m) { return '<li>' + esc(m) + '</li>'; }).join('') + '</ul></div>';
            $('#btn-konfirmasi').classList.add('hidden');
        } else {
            var lunas = form.querySelector('input[name=status_bayar]:checked').value === 'lunas';
            var metode = form.querySelector('input[name=metode_bayar]:checked');
            var items = '', totalNormal = 0;
            wadah.querySelectorAll('.item-row').forEach(function (el) {
                var d = $('.i-desk', el).value.trim(); if (!d) return;
                var q = parseInt($('.i-qty', el).value, 10) || 1, h = parseInt($('.i-harga', el).value, 10) || 0;
                var dk = parseInt($('.i-diskon', el).value, 10) || 0;
                items += '<li class="flex justify-between gap-3"><span class="truncate">' + esc(d) + (q > 1 ? ' × ' + q : '') +
                    (dk ? ' <span class="text-[10px] font-semibold text-green-400">-' + rp(dk) + '</span>' : '') + '</span>' +
                    '<span class="font-mono shrink-0 text-right">' + (dk ? '<s class="text-brand-muted mr-1.5">' + rp(q * h) + '</s>' : '') + rp(q * (h - dk)) + '</span></li>';
                totalNormal += q * h;
            });
            var totalAkhir = hitung();
            var baris2 = function (k, v) { return '<div class="flex justify-between gap-4"><span class="text-brand-muted">' + k + '</span><span class="text-right font-semibold">' + v + '</span></div>'; };
            r.innerHTML =
                baris2('Pelanggan', esc($('#nama').value) + ($('#customer_id').value ? ' <span class="text-[10px] text-blue-400 font-normal">(lama)</span>' : ' <span class="text-[10px] text-green-400 font-normal">(baru)</span>')) +
                baris2('WhatsApp', esc($('#wa').value || '-')) +
                baris2('Laptop', esc($('#perangkat').value)) +
                baris2('Layanan', esc(form.querySelector('input[name=layanan]:checked').value)) +
                '<div class="h-px bg-brand-border my-1"></div><ul class="flex flex-col gap-1 text-xs">' + items + '</ul>' +
                (totalNormal > totalAkhir ? '<div class="flex justify-between text-xs pt-2 border-t border-brand-border"><span class="text-brand-muted">Total diskon</span><span class="font-mono font-semibold text-green-400">-' + rp(totalNormal - totalAkhir) + '</span></div>' : '') +
                '<div class="flex justify-between items-baseline pt-2 border-t border-brand-border"><span class="text-brand-muted">Total</span><span class="text-xl font-extrabold font-mono">' + rp(totalAkhir) + '</span></div>' +
                baris2('Pembayaran', lunas ? '<span class="text-green-400">Lunas</span> · ' + esc(metode ? metode.value : '') : '<span class="text-orange-400">Belum lunas</span>') +
                baris2('Bukti bayar', buktiInput.files.length || !$('#bukti-preview').classList.contains('hidden') ? 'Terlampir' : '<span class="text-brand-muted">Tidak ada</span>');
            $('#btn-konfirmasi').classList.remove('hidden');
        }
        modal.classList.replace('hidden', 'flex');
    });
    modal.addEventListener('click', function (e) { if (e.target === modal || e.target.closest('[data-tutup]')) modal.classList.replace('flex', 'hidden'); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { modal.classList.replace('flex', 'hidden'); tutupKamera(); } });

    $('#btn-konfirmasi').addEventListener('click', function () {
        // Buang baris yang benar-benar kosong sebelum dikirim
        wadah.querySelectorAll('.item-row').forEach(function (el) {
            if (!$('.i-desk', el).value.trim() && $('.i-harga', el).value === '' && wadah.children.length > 1) el.remove();
        });
        this.disabled = true;
        this.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5"></i> Menyimpan...';
        form.submit();
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/invoices/form.blade.php ENDPATH**/ ?>