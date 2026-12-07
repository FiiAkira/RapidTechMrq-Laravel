<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') · RapidTech.mrq</title>
    <meta name="description" content="@yield('description')" />
    <link rel="canonical" href="@yield('canonical', url()->current())" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    @include('partials.hreflang')
    <meta property="og:site_name" content="RapidTech.mrq" />
    <meta property="og:title" content="@yield('title')" />
    <meta property="og:description" content="@yield('description')" />
    <meta property="og:url" content="@yield('canonical', url()->current())" />
    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))" />
    <meta name="twitter:card" content="summary_large_image" />
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-brand-dark text-brand-text font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-brand-border bg-brand-dark/85 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ \App\Support\Bahasa::route('home') }}" class="flex items-center gap-2.5">
                <img src="/images/logo.png" alt="RapidTech.mrq Logo" class="w-8 h-8 rounded-lg object-cover" />
                <span class="font-extrabold tracking-tight">Rapid<span class="text-brand-blue">Tech</span><span class="text-brand-muted font-normal">.mrq</span></span>
            </a>
            <nav class="flex items-center gap-1 text-sm">
                <a href="{{ \App\Support\Bahasa::route('home') }}#services" class="hidden sm:inline-flex px-3 py-2 rounded-lg text-brand-muted hover:text-brand-text transition">{{ __('Layanan') }}</a>
                <a href="{{ \App\Support\Bahasa::route('galeri.index') }}" class="hidden sm:inline-flex px-3 py-2 rounded-lg text-brand-muted hover:text-brand-text transition">{{ __('Galeri') }}</a>
                <div class="mx-1">@include('partials.pilih-bahasa', ['ringkas' => true])</div>
                <a href="https://wa.me/6282199547682?text={{ rawurlencode(__('Halo RapidTech, saya mau konsultasi dulu')) }}" target="_blank" rel="noopener noreferrer"
                    class="ml-1 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold transition">
                    <i class="fa-brands fa-whatsapp"></i> {{ __('Konsultasi') }}
                </a>
            </nav>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="border-t border-brand-border mt-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-brand-muted">
            <p>&copy; {{ date('Y') }} RapidTech.mrq · Jalur 2, Bambu Pemali, Merauke</p>
            <div class="flex items-center gap-4">
                <a href="https://www.instagram.com/rapidtech_mrq" target="_blank" rel="noopener noreferrer" class="hover:text-brand-text"><i class="fa-brands fa-instagram mr-1"></i>@rapidtech_mrq</a>
                <a href="{{ \App\Support\Bahasa::route('home') }}" class="hover:text-brand-text">{{ __('Beranda') }}</a>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
