@props([
    'title' => 'KlikWeb - Jasa Pembuatan Website Profesional & Terpercaya Indonesia',
    'metaDescription' => 'KlikWeb (KlikWeb Dev) membantu bisnis, perusahaan, dan UMKM memiliki website profesional berkinerja tinggi, responsif, cepat (90%+), dan siap meningkatkan kredibilitas di Google Search Console.',
    'ogImage' => asset('images/logo/logo-klikweb.png'),
    'ogType' => 'website',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    <!-- Official KlikWeb Favicon & Touch Icon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-klikweb.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo/logo-klikweb.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo/logo-klikweb.png') }}">

    <!-- High SEO Meta Tags for Google Console & Top Ranking -->
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="KlikWeb, KlikWeb Dev, klikweb.blog, Jasa Pembuatan Website, Jasa Web Developer Jakarta, Jasa Bikin Website Profesional, Web Developer Indonesia, Website Murah Kencang, KlikWeb Digital">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="KlikWeb Dev">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

    <!-- Open Graph / Facebook Meta -->
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="KlikWeb">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Twitter Card Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Preload Critical Hero LCP Assets (Reduces FCP/LCP for 90%+ PageSpeed) -->
    <link rel="preload" as="image" href="{{ asset('images/compro/logo.png') }}" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('images/compro/home2.png') }}" fetchpriority="high">

    <!-- Preconnect & Asynchronous Non-Blocking Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    </noscript>

    <!-- JSON-LD Global Organization & Website Structured Data -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Organization",
      "name": "KlikWeb",
      "alternateName": "KlikWeb Dev",
      "url": "https://klikweb.blog",
      "logo": "{{ asset('images/logo/logo-klikweb.png') }}",
      "contactPoint": {
        "@@type": "ContactPoint",
        "email": "klikweb26@gmail.com",
        "contactType": "customer service"
      },
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Jl. Kebon Bawang III No. 40, Kebon Bawang, Tanjung Priok",
        "addressLocality": "Jakarta Utara",
        "addressRegion": "DKI Jakarta",
        "countryName": "Indonesia"
      },
      "sameAs": [
        "https://www.instagram.com/klikwebdev?igsi=a2R4Zjg2djU5c3B0"
      ]
    }
    </script>

    <!-- JSON-LD Google Sitelinks Navigation Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "ItemList",
      "itemListElement": [
        {
          "@@type": "SiteNavigationElement",
          "position": 1,
          "name": "Beranda",
          "url": "https://klikweb.blog/#home"
        },
        {
          "@@type": "SiteNavigationElement",
          "position": 2,
          "name": "Portofolio Website",
          "url": "https://klikweb.blog/#portfolio"
        },
        {
          "@@type": "SiteNavigationElement",
          "position": 3,
          "name": "Layanan Web",
          "url": "https://klikweb.blog/#services"
        },
        {
          "@@type": "SiteNavigationElement",
          "position": 4,
          "name": "Harga & Paket",
          "url": "https://klikweb.blog/#pricing"
        },
        {
          "@@type": "SiteNavigationElement",
          "position": 5,
          "name": "Tentang KlikWeb",
          "url": "https://klikweb.blog/#about"
        },
        {
          "@@type": "SiteNavigationElement",
          "position": 6,
          "name": "Konsultasi Gratis",
          "url": "https://klikweb.blog/#contact"
        }
      ]
    }
    </script>

    <!-- Vite Compiled Assets -->
    @vite(['resources/css/app.css'])

    {{ $head ?? '' }}
</head>
<body class="font-sans text-[#0F172A] bg-white antialiased">
    <x-navbar />
    <main>
        {{ $slot }}
    </main>
    <x-footer />
    <x-chatbot />

    <!-- Defer Non-Critical JavaScript to End of Body for 0 Blocking Time -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>