@php
    // Nilai @section('...', '...') sudah di-escape sekali oleh Blade; dekode lalu biarkan {{ }} melakukan escaping akhir.
    $decode = static fn ($value) => html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    $pageTitle = trim($decode($__env->yieldContent('title', 'Beranda')));
    $siteName = $decode($siteSettings['site_name'] ?? 'Politeknik Pariwisata Indonesia');
    $metaDescription = trim($decode($__env->yieldContent('meta_description', $siteSettings['site_description'] ?? 'Portal resmi Politeknik Pariwisata Indonesia — pendidikan vokasi pariwisata dan perhotelan berstandar global.')));
    $canonical = trim($decode($__env->yieldContent('canonical', url()->current())));
    $ogImage = trim($decode($__env->yieldContent('og_image', asset('images/hero-campus.svg'))));
    $ogType = trim($decode($__env->yieldContent('og_type', 'website')));
    $transparentNav = request()->routeIs('home');
    $bodyClass = trim($decode($__env->yieldContent('body_class', '')));
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }} | {{ $siteName }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#0F2A44">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }} | {{ $siteName }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }} | {{ $siteName }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#F8FAFC] font-sans text-slate-800 antialiased {{ $bodyClass }}">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-[#C89B3C] focus:px-5 focus:py-3 focus:text-sm focus:font-bold focus:text-[#0F2A44]">
        Lewati ke konten utama
    </a>

    <x-navbar :transparent="$transparentNav" />

    <main id="konten-utama" class="{{ $transparentNav ? '-mt-20 lg:-mt-24' : 'pt-20 lg:pt-24' }}">
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
