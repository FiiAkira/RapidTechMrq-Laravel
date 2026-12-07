
<link rel="icon" type="image/png" href="/images/logo.png" />
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    // Warna latar/teks memakai variabel CSS supaya bisa ditukar mode terang/gelap
                    brand: {
                        blue: '#3B82F6', blueDim: '#1D4ED8',
                        dark: 'rgb(var(--rt-dark) / <alpha-value>)',
                        card: 'rgb(var(--rt-card) / <alpha-value>)',
                        border: 'rgb(var(--rt-border) / <alpha-value>)',
                        muted: 'rgb(var(--rt-muted) / <alpha-value>)',
                        text: 'rgb(var(--rt-text) / <alpha-value>)',
                    }
                },
                fontFamily: {
                    sans: ['Inter', 'system-ui', 'sans-serif'],
                    mono: ['JetBrains Mono', 'monospace'],
                },
            }
        }
    }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<style>
    /* Palet gelap (bawaan) */
    :root { --rt-dark: 13 15 20; --rt-card: 19 22 30; --rt-border: 30 35 48; --rt-muted: 107 114 128; --rt-text: 226 232 240; color-scheme: dark; }
    /* Palet terang (aktif kalau <html class="light">, dipakai di panel admin) */
    html.light { --rt-dark: 241 245 249; --rt-card: 255 255 255; --rt-border: 226 232 240; --rt-muted: 100 116 139; --rt-text: 15 23 42; color-scheme: light; }
    body { background-color: rgb(var(--rt-dark)); transition: background-color .3s ease; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>
<?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/partials/head-assets.blade.php ENDPATH**/ ?>