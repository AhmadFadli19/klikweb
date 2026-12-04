@props([
    'title' => 'KlikWeb — Website yang sesuai dengan usaha Anda',
    'metaDescription' => 'Buat draft landing page sendiri atau konsultasikan website khusus bersama KlikWeb. Lihat portofolio, susun informasi usaha, dan unduh hasil HTML.',
    'ogImage' => asset('images/logo/logo-klikweb.webp'),
    'ogType' => 'website',
])
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="sitemap" type="application/xml" href="{{ url('/sitemap.xml') }}">
    <link rel="icon" type="image/webp" href="{{ asset('images/logo/logo-klikweb.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo/logo-klikweb.webp') }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="KlikWeb">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <script type="application/ld+json">{!! \Illuminate\Support\Js::encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'KlikWeb', 'url' => config('app.url'), 'logo' => asset('images/logo/logo-klikweb.png')]) !!}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $head ?? '' }}
</head>
<body class="font-sans text-[#0F172A] bg-white antialiased">
    <a class="skip-link" href="#main-content">Langsung ke isi halaman</a>
    <x-navbar />
    <main id="main-content">{{ $slot }}</main>
    <x-footer />
    <x-whatsapp-widget />
    <x-support-chat />
</body>
</html>
