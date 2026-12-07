@extends('layouts.admin')
@php
    $baru = ! $post->exists;
    $ikonLayanan = [
        'Install Ulang OS' => 'fa-solid fa-arrow-rotate-right',
        'Lisensi Windows' => 'fa-brands fa-windows',
        'Cleaning Internal' => 'fa-solid fa-wind',
        'Cleaning + Repasta' => 'fa-solid fa-fire-flame-curved',
        'Ganti Baterai' => 'fa-solid fa-battery-quarter',
        'Perbaikan Layar' => 'fa-solid fa-display',
        'Servis Keyboard' => 'fa-solid fa-keyboard',
        'Lainnya' => 'fa-solid fa-ellipsis',
    ];
    $layananTerpilih = old('layanan', $post->layanan);
@endphp
@section('title', $baru ? 'Postingan Baru' : 'Edit Postingan')

@push('head')
    <link rel="stylesheet" href="/vendor/cropperjs/cropper.min.css" />
    <style>
        /* Bingkai editor: kotak 1:1, sama dengan kartu galeri di website */
        #editor-stage .cropper-view-box { outline: 2px solid #3B82F6; outline-color: rgba(59, 130, 246, .9); }
        #editor-stage .cropper-modal { background-color: #000; opacity: .65; }
        #editor-stage .cropper-dashed { border-color: rgba(255, 255, 255, .35); }
        #editor-stage .cropper-bg { background: #0D0F14; }
        .dropzone.is-over { border-color: #3B82F6 !important; background-color: rgba(59, 130, 246, .08) !important; }
    </style>
@endpush

@section('content')
    <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-text mb-6">
        <i class="fa-solid fa-arrow-left text-xs"></i> Semua postingan
    </a>
    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-8">{{ $baru ? 'Postingan Baru' : 'Edit Postingan' }}</h1>

    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-xl border border-red-500/30 bg-red-500/10 text-red-300 text-sm">
            <p class="font-semibold mb-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> Periksa lagi isian berikut:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="form-post" method="POST" enctype="multipart/form-data"
        action="{{ $baru ? route('admin.posts.store') : route('admin.posts.update', $post) }}"
        class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        @csrf
        @unless ($baru) @method('PUT') @endunless

        {{-- ============ Kolom foto ============ --}}
        <div class="lg:col-span-3 flex flex-col gap-5">

            {{-- Foto utama --}}
            <div class="rounded-2xl border border-brand-border bg-brand-card p-5">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Foto utama <span class="text-red-400">*</span></label>
                        <p class="text-xs text-brand-muted">Foto hasil servis. Dipotong kotak 1:1, sama dengan tampilan di galeri.</p>
                    </div>
                    <button type="button" data-edit="foto"
                        class="btn-edit shrink-0 {{ $post->foto ? '' : 'hidden' }} inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-brand-border text-xs font-semibold text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                        <i class="fa-solid fa-crop-simple"></i> Atur posisi
                    </button>
                </div>

                <div data-drop="foto" tabindex="0" role="button" aria-label="Pilih atau tarik foto utama"
                    class="dropzone group relative mx-auto w-full max-w-md aspect-square rounded-xl border-2 border-dashed border-brand-border hover:border-blue-500 bg-brand-dark overflow-hidden cursor-pointer transition focus:outline-none focus:border-blue-500">
                    <img data-preview="foto" src="{{ $post->foto ? $post->fotoUrl() : '' }}" alt=""
                        class="absolute inset-0 w-full h-full object-cover {{ $post->foto ? '' : 'hidden' }}" />
                    <div data-placeholder="foto" class="absolute inset-0 flex flex-col items-center justify-center text-center px-6 text-brand-muted {{ $post->foto ? 'hidden' : '' }}">
                        <i class="fa-solid fa-cloud-arrow-up text-3xl mb-3 group-hover:text-blue-400 transition"></i>
                        <span class="text-sm font-semibold text-brand-text">Tarik foto ke sini</span>
                        <span class="text-xs mt-1">atau klik untuk memilih dari perangkat</span>
                        <span class="text-[11px] mt-3 font-mono">JPG, PNG, WebP · maks 8 MB</span>
                    </div>
                    <div data-overlay="foto" class="absolute inset-0 hidden items-center justify-center bg-blue-600/25 backdrop-blur-[1px] text-white font-semibold text-sm pointer-events-none">
                        <span><i class="fa-solid fa-arrow-down mr-2"></i>Lepaskan untuk mengunggah</span>
                    </div>
                    @if ($post->foto)
                        <span data-ganti="foto" class="absolute bottom-3 right-3 px-3 py-1.5 rounded-lg bg-black/70 text-white text-xs font-semibold pointer-events-none">
                            <i class="fa-solid fa-arrows-rotate mr-1"></i> Ganti foto
                        </span>
                    @endif
                </div>
                <p data-error="foto" class="hidden mt-3 text-xs text-red-400"></p>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" tabindex="-1" />
            </div>

            {{-- Foto sebelum --}}
            <div class="rounded-2xl border border-brand-border bg-brand-card p-5">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Foto sebelum servis <span class="text-brand-muted font-normal">(opsional)</span></label>
                        <p class="text-xs text-brand-muted">Kalau diisi, pengunjung bisa menggeser antara foto sebelum dan sesudah. Atur posisinya sejajar dengan foto utama.</p>
                    </div>
                    <button type="button" data-edit="foto_sebelum"
                        class="btn-edit shrink-0 {{ $post->foto_sebelum ? '' : 'hidden' }} inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-brand-border text-xs font-semibold text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                        <i class="fa-solid fa-crop-simple"></i> Atur posisi
                    </button>
                </div>
                <div class="flex items-center gap-4">
                    <div data-drop="foto_sebelum" tabindex="0" role="button" aria-label="Pilih atau tarik foto sebelum servis"
                        class="dropzone group relative w-32 h-32 shrink-0 rounded-xl border-2 border-dashed border-brand-border hover:border-blue-500 bg-brand-dark overflow-hidden cursor-pointer transition focus:outline-none focus:border-blue-500">
                        <img data-preview="foto_sebelum" src="{{ $post->fotoSebelumUrl() ?? '' }}" alt=""
                            class="absolute inset-0 w-full h-full object-cover {{ $post->foto_sebelum ? '' : 'hidden' }}" />
                        <div data-placeholder="foto_sebelum" class="absolute inset-0 flex flex-col items-center justify-center text-brand-muted {{ $post->foto_sebelum ? 'hidden' : '' }}">
                            <i class="fa-solid fa-plus text-xl group-hover:text-blue-400 transition"></i>
                            <span class="text-[10px] mt-1.5">Tarik / klik</span>
                        </div>
                        <div data-overlay="foto_sebelum" class="absolute inset-0 hidden items-center justify-center bg-blue-600/25 text-white pointer-events-none">
                            <i class="fa-solid fa-arrow-down"></i>
                        </div>
                    </div>
                    <div class="text-xs text-brand-muted">
                        <p>Contoh: kipas penuh debu sebelum cleaning.</p>
                        @if ($post->foto_sebelum)
                            <label class="inline-flex items-center gap-2 mt-3 text-red-300 cursor-pointer">
                                <input type="checkbox" name="hapus_foto_sebelum" value="1"> Hapus foto sebelum
                            </label>
                        @endif
                    </div>
                </div>
                <p data-error="foto_sebelum" class="hidden mt-3 text-xs text-red-400"></p>
                <input id="foto_sebelum" name="foto_sebelum" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" tabindex="-1" />
            </div>
        </div>

        {{-- ============ Kolom isi ============ --}}
        <div class="lg:col-span-2 flex flex-col gap-5">
            <div class="rounded-2xl border border-brand-border bg-brand-card p-5 flex flex-col gap-6">

                {{-- Jenis layanan: kartu pilihan --}}
                <fieldset>
                    <legend class="block text-sm font-bold mb-3">Jenis layanan <span class="text-red-400">*</span></legend>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach (\App\Models\Post::LAYANAN as $i => $l)
                            <label class="relative cursor-pointer {{ $loop->last && $loop->count % 2 === 1 ? 'col-span-2' : '' }}">
                                <input type="radio" name="layanan" value="{{ $l }}" class="peer sr-only" @checked($layananTerpilih === $l) @if ($i === 0) required @endif>
                                <span class="flex items-center gap-2.5 h-full px-3 py-2.5 rounded-xl border border-brand-border bg-brand-dark text-xs font-semibold text-brand-muted
                                             transition hover:border-blue-500/60 hover:text-brand-text
                                             peer-checked:border-blue-500 peer-checked:bg-blue-600/15 peer-checked:text-white
                                             peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500/60">
                                    <span class="w-7 h-7 shrink-0 rounded-lg bg-blue-600/15 flex items-center justify-center">
                                        <i class="{{ $ikonLayanan[$l] ?? 'fa-solid fa-tag' }} text-blue-400 text-[13px]"></i>
                                    </span>
                                    <span class="leading-tight">{{ $l }}</span>
                                </span>
                                <i class="fa-solid fa-circle-check absolute top-1.5 right-1.5 text-blue-400 text-[11px] opacity-0 peer-checked:opacity-100 transition"></i>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="caption" class="block text-sm font-bold">Caption <span class="text-red-400">*</span></label>
                        <span id="caption-count" class="text-[11px] font-mono text-brand-muted">0 / 2200</span>
                    </div>
                    <textarea id="caption" name="caption" rows="8" maxlength="2200" required
                        placeholder="Ceritakan masalahnya, apa yang dikerjakan, dan hasilnya. Contoh: Laptop ASUS ROG sering mati sendiri karena overheat. Kami bongkar, bersihkan debu 2 tahun, ganti thermal paste. Suhu turun dari 95°C ke 72°C."
                        class="w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm leading-relaxed focus:outline-none focus:border-blue-500">{{ old('caption', $post->caption) }}</textarea>
                    <p class="text-[11px] text-brand-muted mt-1.5">Baris baru akan tetap tampil seperti yang kamu ketik.</p>
                </div>

                {{-- Caption English: tampil di website versi /en. Boleh kosong. --}}
                <details class="group rounded-xl border border-brand-border bg-brand-dark/40" @if (old('caption_en', $post->caption_en)) open @endif>
                    <summary class="flex items-center gap-2.5 px-3.5 py-3 cursor-pointer select-none list-none">
                        <span class="w-7 h-7 shrink-0 rounded-lg bg-blue-500/15 text-blue-400 text-[10px] font-extrabold flex items-center justify-center">EN</span>
                        <span class="flex-1 min-w-0">
                            <span class="block text-sm font-semibold">Caption English <span class="font-normal text-brand-muted">(opsional)</span></span>
                            <span class="block text-[11px] text-brand-muted">Tampil di website versi English. Kalau kosong, caption Indonesia yang dipakai.</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-brand-muted transition group-open:rotate-180"></i>
                    </summary>
                    <div class="px-3.5 pb-3.5">
                        <div class="flex justify-end mb-1.5"><span id="caption-en-count" class="text-[11px] font-mono text-brand-muted">0 / 2200</span></div>
                        <textarea id="caption_en" name="caption_en" rows="6" maxlength="2200" lang="en"
                            placeholder="Example: The ASUS ROG kept shutting down because it was overheating. We cleaned out two years of dust and replaced the thermal paste. Temperatures dropped from 95°C to 72°C."
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm leading-relaxed focus:outline-none focus:border-blue-500">{{ old('caption_en', $post->caption_en) }}</textarea>
                        @error('caption_en')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </details>

                <label class="flex items-start gap-3 p-3 rounded-xl bg-brand-dark border border-brand-border cursor-pointer">
                    <input type="checkbox" name="tampil" value="1" class="mt-0.5" @checked(old('_token') ? old('tampil') : $post->tampil)>
                    <span>
                        <span class="block text-sm font-semibold">Tampilkan di galeri</span>
                        <span class="block text-[11px] text-brand-muted">Matikan untuk menyimpan sebagai draft tersembunyi.</span>
                    </span>
                </label>

                @unless ($baru)
                    <p class="text-[11px] text-brand-muted font-mono break-all">Link: {{ route('galeri.show', $post) }}</p>
                @endunless
            </div>

            <button id="btn-submit" class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition shadow-md shadow-blue-600/30 disabled:opacity-60 disabled:cursor-wait">
                <i class="fa-solid {{ $baru ? 'fa-paper-plane' : 'fa-floppy-disk' }} mr-1.5"></i>
                <span>{{ $baru ? 'Terbitkan' : 'Simpan Perubahan' }}</span>
            </button>
        </div>
    </form>

    {{-- ============ Modal editor foto ============ --}}
    <div id="editor" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-6 bg-black/80 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="editor-title">
        <div class="w-full max-w-xl max-h-full overflow-y-auto rounded-2xl border border-brand-border bg-brand-card shadow-2xl">
            <div class="flex items-center justify-between px-5 py-4 border-b border-brand-border">
                <div>
                    <h2 id="editor-title" class="text-base font-bold">Atur foto</h2>
                    <p class="text-[11px] text-brand-muted">Geser foto untuk mengatur posisi. Scroll atau cubit untuk zoom.</p>
                </div>
                <button type="button" data-aksi="batal" aria-label="Tutup" class="w-9 h-9 rounded-lg text-brand-muted hover:text-white hover:bg-white/5">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div id="editor-stage" class="relative w-full aspect-square bg-black">
                <img id="editor-img" alt="" class="block max-w-full" />
            </div>

            <div class="px-5 py-4 flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-magnifying-glass-minus text-brand-muted text-sm"></i>
                    <input id="editor-zoom" type="range" min="1" max="4" step="0.01" value="1" aria-label="Zoom" class="flex-1 accent-blue-500" />
                    <i class="fa-solid fa-magnifying-glass-plus text-brand-muted text-sm"></i>
                </div>
                <div class="grid grid-cols-4 gap-2 text-xs font-semibold">
                    <button type="button" data-aksi="putar-kiri" class="flex flex-col items-center gap-1 py-2.5 rounded-xl border border-brand-border text-brand-muted hover:text-white hover:border-blue-500 transition">
                        <i class="fa-solid fa-rotate-left text-base"></i> Putar kiri
                    </button>
                    <button type="button" data-aksi="putar-kanan" class="flex flex-col items-center gap-1 py-2.5 rounded-xl border border-brand-border text-brand-muted hover:text-white hover:border-blue-500 transition">
                        <i class="fa-solid fa-rotate-right text-base"></i> Putar kanan
                    </button>
                    <button type="button" data-aksi="balik" class="flex flex-col items-center gap-1 py-2.5 rounded-xl border border-brand-border text-brand-muted hover:text-white hover:border-blue-500 transition">
                        <i class="fa-solid fa-arrows-left-right text-base"></i> Cermin
                    </button>
                    <button type="button" data-aksi="reset" class="flex flex-col items-center gap-1 py-2.5 rounded-xl border border-brand-border text-brand-muted hover:text-white hover:border-blue-500 transition">
                        <i class="fa-solid fa-arrow-rotate-left text-base"></i> Reset
                    </button>
                </div>
            </div>

            <div class="flex gap-3 px-5 py-4 border-t border-brand-border">
                <button type="button" data-aksi="batal" class="flex-1 py-2.5 rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-white transition">Batal</button>
                <button type="button" data-aksi="terapkan" class="flex-[2] py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition">
                    <i class="fa-solid fa-check mr-1.5"></i> Pakai foto ini
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="/vendor/cropperjs/cropper.min.js"></script>
    <script>
    (function () {
        var MAKS_MB = 8;
        var SISI = 1600; // sama dengan batas di server (FotoGaleri::SISI_MAKS)
        var TIPE = ['image/jpeg', 'image/png', 'image/webp'];

        // Status per input: file asli (untuk "Atur posisi" lagi) dan file hasil crop yang akan dikirim.
        var state = {
            foto: { asli: null, hasil: null, urlLama: @json($post->foto ? $post->fotoUrl() : null) },
            foto_sebelum: { asli: null, hasil: null, urlLama: @json($post->fotoSebelumUrl()) },
        };

        var $ = function (sel, root) { return (root || document).querySelector(sel); };
        var editor = $('#editor'), editorImg = $('#editor-img'), zoom = $('#editor-zoom');
        var cropper = null, target = null, rasioDasar = 1, urlEditor = null, cermin = 1;

        // ---------- Browser jangan membuka/mengunduh file yang dijatuhkan di luar area ----------
        ['dragover', 'drop'].forEach(function (ev) {
            window.addEventListener(ev, function (e) { e.preventDefault(); });
        });

        function setFiles(input, file) {
            var dt = new DataTransfer();
            if (file) dt.items.add(file);
            input.files = dt.files;
        }

        function tampilError(key, pesan) {
            var el = $('[data-error="' + key + '"]');
            el.textContent = pesan || '';
            el.classList.toggle('hidden', !pesan);
        }

        function validasi(key, file) {
            if (!file) return false;
            if (TIPE.indexOf(file.type) === -1) { tampilError(key, 'Format harus JPG, PNG, atau WebP.'); return false; }
            if (file.size > MAKS_MB * 1024 * 1024) { tampilError(key, 'Ukuran foto maksimal ' + MAKS_MB + ' MB.'); return false; }
            tampilError(key, '');
            return true;
        }

        function terimaFile(key, file) {
            if (!validasi(key, file)) return;
            state[key].asli = file;
            bukaEditor(key, URL.createObjectURL(file));
        }

        // ---------- Area upload: klik, keyboard, drag & drop ----------
        document.querySelectorAll('[data-drop]').forEach(function (zona) {
            var key = zona.dataset.drop;
            var input = document.getElementById(key);
            var overlay = $('[data-overlay="' + key + '"]');
            var hitung = 0;

            zona.addEventListener('click', function () { input.click(); });
            zona.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
            });
            zona.addEventListener('dragenter', function (e) {
                e.preventDefault(); hitung++;
                zona.classList.add('is-over'); overlay.classList.replace('hidden', 'flex');
            });
            zona.addEventListener('dragleave', function () {
                if (--hitung <= 0) { hitung = 0; zona.classList.remove('is-over'); overlay.classList.replace('flex', 'hidden'); }
            });
            zona.addEventListener('drop', function (e) {
                e.preventDefault(); hitung = 0;
                zona.classList.remove('is-over'); overlay.classList.replace('flex', 'hidden');
                var file = e.dataTransfer && e.dataTransfer.files[0];
                if (file) terimaFile(key, file);
            });

            input.addEventListener('change', function () {
                var file = input.files[0];
                // Kembalikan isi input ke hasil sebelumnya; file baru baru dipakai setelah "Pakai foto ini".
                setFiles(input, state[key].hasil);
                if (file) terimaFile(key, file);
            });
        });

        // "Atur posisi": pakai file asli kalau ada, kalau tidak ambil foto yang sudah tersimpan.
        document.querySelectorAll('[data-edit]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.dataset.edit, s = state[key];
                if (s.asli) return bukaEditor(key, URL.createObjectURL(s.asli));
                if (!s.urlLama) return;
                btn.disabled = true;
                fetch(s.urlLama).then(function (r) { return r.blob(); }).then(function (blob) {
                    s.asli = new File([blob], 'foto-lama.jpg', { type: blob.type || 'image/jpeg' });
                    bukaEditor(key, URL.createObjectURL(s.asli));
                }).catch(function () {
                    tampilError(key, 'Foto lama tidak bisa dimuat. Unggah ulang fotonya.');
                }).finally(function () { btn.disabled = false; });
            });
        });

        // ---------- Editor (Cropper.js) ----------
        function bukaEditor(key, url) {
            target = key; cermin = 1;
            if (urlEditor) URL.revokeObjectURL(urlEditor);
            urlEditor = url;
            $('#editor-title').textContent = key === 'foto' ? 'Atur foto utama' : 'Atur foto sebelum servis';
            editor.classList.replace('hidden', 'flex');
            document.body.style.overflow = 'hidden';
            if (cropper) { cropper.destroy(); cropper = null; }
            editorImg.onload = function () {
                cropper = new Cropper(editorImg, {
                    aspectRatio: 1,          // kotak 1:1 seperti kartu galeri
                    viewMode: 3,             // foto selalu menutupi bingkai, tidak ada sisi kosong
                    dragMode: 'move',        // geser fotonya, bukan bingkainya
                    autoCropArea: 1,
                    cropBoxMovable: false,
                    cropBoxResizable: false,
                    toggleDragModeOnDblclick: false,
                    guides: true, center: true, highlight: false, background: false,
                    ready: function () { hitungRasioDasar(); zoom.value = 1; },
                    zoom: function (e) {
                        var v = e.detail.ratio / rasioDasar;
                        if (v < 1) { e.preventDefault(); cropper.zoomTo(rasioDasar); v = 1; }
                        zoom.value = Math.min(4, v);
                    },
                });
            };
            editorImg.src = url;
        }

        function hitungRasioDasar() {
            var img = cropper.getImageData();
            rasioDasar = img.width / img.naturalWidth;
        }

        function tutupEditor() {
            editor.classList.replace('flex', 'hidden');
            document.body.style.overflow = '';
            if (cropper) { cropper.destroy(); cropper = null; }
            target = null;
        }

        zoom.addEventListener('input', function () {
            if (cropper) cropper.zoomTo(rasioDasar * parseFloat(zoom.value));
        });

        function putar(derajat) {
            cropper.rotate(derajat);
            // Setelah diputar, ukur ulang supaya foto tetap menutupi bingkai.
            var c = cropper.getContainerData(), d = cropper.getCanvasData();
            var perlu = Math.max(c.width / d.width, c.height / d.height);
            if (perlu > 1) cropper.zoomTo(cropper.getImageData().width / cropper.getImageData().naturalWidth * perlu);
            var cb = cropper.getCropBoxData(), cv = cropper.getCanvasData();
            cropper.setCanvasData({ left: cb.left + (cb.width - cv.width) / 2, top: cb.top + (cb.height - cv.height) / 2 });
            hitungRasioDasar(); zoom.value = 1;
        }

        editor.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-aksi]');
            if (!btn || !cropper && btn.dataset.aksi !== 'batal') return;
            switch (btn.dataset.aksi) {
                case 'putar-kiri': putar(-90); break;
                case 'putar-kanan': putar(90); break;
                case 'balik': cermin = -cermin; cropper.scaleX(cermin); break;
                case 'reset': cermin = 1; cropper.reset(); hitungRasioDasar(); zoom.value = 1; break;
                case 'batal': tutupEditor(); break;
                case 'terapkan': terapkan(btn); break;
            }
        });
        editor.addEventListener('click', function (e) { if (e.target === editor) tutupEditor(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && target) tutupEditor(); });

        function terapkan(btn) {
            var key = target, data = cropper.getData(true);
            var sisi = Math.max(1, Math.min(SISI, data.width));
            var canvas = cropper.getCroppedCanvas({
                width: sisi, height: sisi, fillColor: '#fff',
                imageSmoothingEnabled: true, imageSmoothingQuality: 'high',
            });
            btn.disabled = true;
            canvas.toBlob(function (blob) {
                btn.disabled = false;
                var file = new File([blob], key + '.jpg', { type: 'image/jpeg' });
                state[key].hasil = file;
                setFiles(document.getElementById(key), file);

                var img = $('[data-preview="' + key + '"]');
                img.src = URL.createObjectURL(blob);
                img.classList.remove('hidden');
                $('[data-placeholder="' + key + '"]').classList.add('hidden');
                $('[data-edit="' + key + '"]').classList.remove('hidden');
                if (key === 'foto_sebelum') {
                    var hapus = document.querySelector('input[name=hapus_foto_sebelum]');
                    if (hapus) hapus.checked = false;
                }
                tutupEditor();
            }, 'image/jpeg', 0.92);
        }

        // ---------- Lain-lain ----------
        var cap = $('#caption'), cnt = $('#caption-count');
        function hitungCaption() { cnt.textContent = cap.value.length + ' / 2200'; }
        cap.addEventListener('input', hitungCaption); hitungCaption();
        var capEn = $('#caption_en'), cntEn = $('#caption-en-count');
        function hitungCaptionEn() { cntEn.textContent = capEn.value.length + ' / 2200'; }
        capEn.addEventListener('input', hitungCaptionEn); hitungCaptionEn();

        $('#form-post').addEventListener('submit', function (e) {
            if (@json($baru) && !state.foto.hasil) {
                e.preventDefault();
                tampilError('foto', 'Pilih foto utama dulu.');
                $('[data-drop="foto"]').scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            var b = $('#btn-submit'); b.disabled = true; b.querySelector('span').textContent = 'Mengunggah...';
        });
    })();
    </script>
@endpush
