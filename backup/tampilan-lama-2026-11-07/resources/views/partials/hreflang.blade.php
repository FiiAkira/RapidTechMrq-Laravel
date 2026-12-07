{{-- Memberi tahu Google bahwa halaman ini punya versi Indonesia dan English. --}}
<link rel="alternate" hreflang="id" href="{{ \App\Support\Bahasa::url('id') }}" />
<link rel="alternate" hreflang="en" href="{{ \App\Support\Bahasa::url('en') }}" />
<link rel="alternate" hreflang="x-default" href="{{ \App\Support\Bahasa::url('id') }}" />
<meta property="og:locale" content="{{ \App\Support\Bahasa::ogLocale() }}" />
<meta property="og:locale:alternate" content="{{ \App\Support\Bahasa::en() ? 'id_ID' : 'en_US' }}" />
