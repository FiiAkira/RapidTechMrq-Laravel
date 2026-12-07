
<?php
    $rp = fn ($n) => \App\Models\Invoice::rupiah($n);
    $tgl = fn ($d) => $d?->locale('id')->translatedFormat('d F Y');
    $lunas = $invoice->lunas();
    $label = 'font-size:10px; font-weight:700; letter-spacing:.12em; color:#94A3B8; text-transform:uppercase; line-height:14px;';
    // Harga coret. Garisnya dibuat dari elemen sendiri, bukan text-decoration:
    // html2canvas menggambar line-through terlalu rendah sehingga di PNG/PDF terlihat seperti garis bawah.
    $coret = fn (string $teks, string $warna) => '<span style="position:relative; display:inline-block;">'.e($teks)
        .'<span style="position:absolute; left:-1px; right:-1px; top:50%; height:1px; background:'.$warna.';"></span></span>';
?>
<div id="nota" class="nota relative bg-white text-slate-800 overflow-hidden" style="width:720px; font-family: Inter, system-ui, sans-serif;">

    <div style="height:6px; background: linear-gradient(90deg, #1D4ED8, #3B82F6 60%, #60A5FA);"></div>

    <div style="padding: 30px 40px 26px;">

        
        <div class="flex items-center justify-between" style="gap:24px;">
            <div class="flex items-center" style="gap:14px;">
                <img src="/images/logo.png" alt="" crossorigin="anonymous" style="width:50px;height:50px;border-radius:12px;object-fit:cover;" />
                <div>
                    <p style="font-size:21px; font-weight:800; letter-spacing:-.02em; line-height:26px; color:#0F172A;">Rapid<span style="color:#2563EB;">Tech</span><span style="color:#94A3B8; font-weight:500;">.mrq</span></p>
                    <p style="font-size:11px; color:#64748B; line-height:16px;">Jasa Servis Laptop &amp; Komputer · Merauke, Papua Selatan</p>
                </div>
            </div>
            <div style="text-align:right;">
                <p style="font-size:24px; font-weight:800; letter-spacing:.1em; color:#1D4ED8; line-height:28px;">INVOICE</p>
                <p style="font: 600 13px/18px 'JetBrains Mono', monospace; color:#0F172A; margin-top:4px;"><?php echo e($invoice->nomor); ?></p>
            </div>
        </div>

        
        <div class="flex" style="margin-top:24px; border:1px solid #E2E8F0; border-radius:12px; overflow:hidden;">
            <div style="flex:1; padding:14px 16px;">
                <p style="<?php echo e($label); ?>">Ditagihkan kepada</p>
                <p style="font-size:14px; font-weight:700; color:#0F172A; line-height:20px; margin-top:6px;"><?php echo e($invoice->customer->nama); ?></p>
                <p style="font: 12px/18px 'JetBrains Mono', monospace; color:#475569;"><?php echo e($invoice->customer->wa ? 'WA '.$invoice->customer->waTampil() : '-'); ?></p>
            </div>
            <div style="flex:1; padding:14px 16px; border-left:1px solid #E2E8F0;">
                <p style="<?php echo e($label); ?>">Perangkat</p>
                <p style="font-size:14px; font-weight:700; color:#0F172A; line-height:20px; margin-top:6px;"><?php echo e($invoice->perangkat); ?></p>
                <p style="font-size:12px; color:#475569; line-height:18px;"><?php echo e($invoice->layanan); ?></p>
            </div>
            <div style="width:190px; padding:14px 16px; border-left:1px solid #E2E8F0; background:#F8FAFC;">
                <div class="flex justify-between" style="font-size:11px; line-height:20px;">
                    <span style="color:#94A3B8;">Tanggal</span><span style="color:#0F172A; font-weight:600;"><?php echo e($invoice->tanggal->locale('id')->translatedFormat('d M Y')); ?></span>
                </div>
                <div class="flex justify-between" style="font-size:11px; line-height:20px;">
                    <span style="color:#94A3B8;">Teknisi</span><span style="color:#0F172A; font-weight:600;"><?php echo e($invoice->teknisi ?: '-'); ?></span>
                </div>
                <?php if($invoice->garansi_sampai): ?>
                    <div class="flex justify-between" style="font-size:11px; line-height:20px;">
                        <span style="color:#94A3B8;">Garansi s/d</span><span style="color:#15803D; font-weight:600;"><?php echo e($invoice->garansi_sampai->locale('id')->translatedFormat('d M Y')); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="flex" style="gap:12px; margin-top:12px;">
            <div style="flex:1; background:#F8FAFC; border-radius:10px; padding:12px 14px;">
                <p style="<?php echo e($label); ?>">Kerusakan / kendala</p>
                <p style="font-size:12px; color:#334155; margin-top:5px; line-height:18px; white-space:pre-line;"><?php echo e($invoice->keluhan); ?></p>
            </div>
            <?php if($invoice->pengerjaan): ?>
                <div style="flex:1; background:#EFF6FF; border-radius:10px; padding:12px 14px;">
                    <p style="<?php echo e($label); ?> color:#60A5FA;">Yang dikerjakan</p>
                    <p style="font-size:12px; color:#1E3A8A; margin-top:5px; line-height:18px; white-space:pre-line;"><?php echo e($invoice->pengerjaan); ?></p>
                </div>
            <?php endif; ?>
        </div>

        
        <?php
            $kolom = [
                ['No', 'width:34px;', 'left'],
                ['Keterangan', 'flex:1;', 'left'],
                ['Qty', 'width:50px;', 'center'],
                ['Harga', 'width:118px;', 'right'],
                ['Subtotal', 'width:124px;', 'right'],
            ];
        ?>
        <div style="margin-top:20px;">
            <div class="flex" style="padding:10px 14px; background:#F1F5F9; border-radius:8px;">
                <?php $__currentLoopData = $kolom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$judul, $lebar, $rata]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span style="<?php echo e($lebar); ?> text-align:<?php echo e($rata); ?>; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#64748B; line-height:14px;"><?php echo e($judul); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__currentLoopData = $invoice->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex" style="padding:11px 14px; border-bottom:1px solid #F1F5F9; font-size:12px;">
                    <span style="width:34px; color:#94A3B8; line-height:18px;"><?php echo e($i + 1); ?></span>
                    <span style="flex:1; color:#0F172A; font-weight:500; line-height:18px; padding-right:8px;">
                        <?php echo e($item->deskripsi); ?>

                        <?php if($item->adaDiskon()): ?>
                            <span style="display:block; margin-top:4px; line-height:14px;">
                                <span style="display:inline-block; padding:1px 7px; border-radius:999px; background:#DCFCE7; color:#15803D; font-size:10px; font-weight:700; line-height:14px;">Diskon <?php echo e($rp($item->diskon)); ?><?php echo e($item->qty > 1 ? ' / unit' : ''); ?></span>
                            </span>
                        <?php endif; ?>
                    </span>
                    <span style="width:50px; text-align:center; color:#475569; line-height:18px;"><?php echo e($item->qty); ?></span>
                    <span style="width:118px; text-align:right; color:#475569; line-height:18px;">
                        <?php if($item->adaDiskon()): ?>
                            <span style="display:block; font-size:10px; line-height:14px; color:#94A3B8;"><?php echo $coret($rp($item->harga), '#94A3B8'); ?></span>
                            <span style="display:block; color:#0F172A; font-weight:600; line-height:18px;"><?php echo e($rp($item->hargaAkhir())); ?></span>
                        <?php else: ?>
                            <?php echo e($rp($item->harga)); ?>

                        <?php endif; ?>
                    </span>
                    <span style="width:124px; text-align:right; color:#0F172A; font-weight:600; line-height:18px;"><?php echo e($rp($item->subtotal())); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <?php
            $warnaStempel = $lunas ? '#16A34A' : '#DC2626';
            $teksStempel = $lunas ? 'LUNAS' : 'BELUM LUNAS';
            $lebarStempel = $lunas ? 128 : 196;
            $lebarSvg = $lebarStempel + 16;
            $tinggiSvg = 40 + (int) ceil($lebarStempel * 0.15); // ruang ekstra untuk kemiringan
            $yKotak = ($tinggiSvg - 36) / 2;
        ?>
        <div class="flex items-center justify-between" style="margin-top:18px; gap:20px;">
            <div class="flex items-center" style="gap:18px;">
                <div style="font-size:12px; line-height:22px;">
                    <p><span style="color:#94A3B8; display:inline-block; width:58px;">Status</span><strong style="color:<?php echo e($warnaStempel); ?>;"><?php echo e($lunas ? 'Lunas' : 'Belum lunas'); ?></strong></p>
                    <p><span style="color:#94A3B8; display:inline-block; width:58px;">Metode</span><span style="color:#0F172A;"><?php echo e($invoice->metode_bayar ?: '-'); ?></span></p>
                </div>
                
                <svg width="<?php echo e($lebarSvg); ?>" height="<?php echo e($tinggiSvg); ?>" viewBox="0 0 <?php echo e($lebarSvg); ?> <?php echo e($tinggiSvg); ?>" aria-label="<?php echo e($teksStempel); ?>" style="opacity:.8; flex-shrink:0;">
                    <g transform="rotate(-8 <?php echo e($lebarSvg / 2); ?> <?php echo e($tinggiSvg / 2); ?>)">
                        <rect x="8" y="<?php echo e($yKotak); ?>" width="<?php echo e($lebarStempel); ?>" height="36" rx="8" fill="none" stroke="<?php echo e($warnaStempel); ?>" stroke-width="2.5" />
                        <text x="<?php echo e($lebarSvg / 2); ?>" y="<?php echo e($yKotak + 24); ?>" text-anchor="middle" fill="<?php echo e($warnaStempel); ?>"
                            font-family="JetBrains Mono, Consolas, monospace" font-size="17" font-weight="800" letter-spacing="3"><?php echo e($teksStempel); ?></text>
                    </g>
                </svg>
            </div>
            <div style="width:250px; background:linear-gradient(135deg,#1D4ED8,#2563EB); color:#fff; border-radius:12px; padding:14px 18px;">
                <p style="font-size:10px; font-weight:700; letter-spacing:.14em; opacity:.75; text-transform:uppercase; line-height:14px;">Total</p>
                <p style="font-size:24px; font-weight:800; letter-spacing:-.01em; line-height:32px; margin-top:2px;"><?php echo e($rp($invoice->total)); ?></p>
                <?php if($invoice->totalDiskon() > 0): ?>
                    <p style="margin-top:6px; font-size:11px; line-height:18px;">
                        <span style="opacity:.7;"><?php echo $coret($rp($invoice->totalNormal()), '#FFFFFF'); ?></span>
                        <span style="display:inline-block; margin-left:6px; padding:0 8px; border-radius:999px; background:rgba(255,255,255,.18); font-weight:700; line-height:18px;">Hemat <?php echo e($rp($invoice->totalDiskon())); ?></span>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        
        <?php if($invoice->garansi_sampai): ?>
            <div style="margin-top:18px; border:1px dashed #86EFAC; background:#F0FDF4; border-radius:10px; padding:11px 14px;">
                <p style="font-size:12px; font-weight:700; color:#15803D; line-height:18px;">Garansi servis <?php echo e(\App\Models\Invoice::GARANSI_BULAN); ?> bulan, berlaku sampai <?php echo e($tgl($invoice->garansi_sampai)); ?></p>
                <p style="font-size:11px; color:#166534; margin-top:2px; line-height:16px;">
                    Menanggung masalah yang muncul akibat pengerjaan kami. Tidak termasuk kerusakan karena jatuh, penyok, terkena cairan,
                    atau bagian yang tidak kami kerjakan. Simpan nota ini untuk klaim garansi.
                </p>
            </div>
        <?php endif; ?>

        
        <div class="flex items-end justify-between" style="margin-top:24px; gap:24px;">
            <div>
                <p style="font-size:12px; color:#0F172A; font-weight:600; line-height:18px;">Terima kasih telah mempercayakan laptop Anda kepada kami.</p>
                <p style="font-size:11px; color:#64748B; line-height:18px; margin-top:2px;">Instagram: <span style="color:#2563EB; font-weight:600;">@rapidtech_mrq</span></p>
            </div>
            <div style="width:150px; text-align:center;">
                <p style="font-size:10px; color:#94A3B8; line-height:14px;">Hormat kami,</p>
                <div style="height:30px;"></div>
                <p style="font-size:12px; font-weight:700; color:#0F172A; line-height:18px; border-top:1px solid #CBD5E1; padding-top:5px;"><?php echo e($invoice->teknisi ?: 'RapidTech.mrq'); ?></p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/admin/invoices/_nota.blade.php ENDPATH**/ ?>