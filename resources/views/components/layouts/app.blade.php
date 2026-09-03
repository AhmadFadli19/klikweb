@props([
    'title' => 'KlikWeb - Jasa Pembuatan Website Profesional & Terpercaya Indonesia',
    'metaDescription' => 'KlikWeb (KlikWeb Dev) membantu perusahaan, kantor hukum, konsultan, e-commerce, dan UMKM membangun website profesional berkinerja tinggi, super cepat (95%+ PageSpeed), responsif, dan siap berada di peringkat teratas Google.',
    'ogImage' => asset('images/logo/logo-klikweb.webp'),
    'ogType' => 'website',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    <!-- Official KlikWeb Favicon & Touch Icon (.webp High Performance) -->
    <link rel="icon" type="image/webp" href="{{ asset('images/logo/logo-klikweb.webp') }}">
    <link rel="shortcut icon" type="image/webp" href="{{ asset('images/logo/logo-klikweb.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo/logo-klikweb.webp') }}">

    <!-- High SEO Meta Tags for Google Console & Top Ranking -->
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="KlikWeb, KlikWeb Dev, klikweb.blog, Jasa Pembuatan Website, Jasa Web Developer Jakarta, Jasa Bikin Website Profesional, Web Developer Indonesia, Website Murah Kencang, KlikWeb Digital, Buat Website Company Profile, Jasa Website E-Commerce, Website UMKM Indonesia">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="KlikWeb Dev">
    <meta name="geo.region" content="ID-JK">
    <meta name="geo.placename" content="Jakarta Utara">
    <meta name="geo.position" content="-6.1214;106.8925">
    <meta name="ICBM" content="-6.1214, 106.8925">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

    <!-- Open Graph / Facebook Meta -->
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="KlikWeb">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Card Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Preload Critical Hero WebP/PNG Assets (Ultra Fast FCP/LCP for 95%+ PageSpeed) -->
    <link rel="preload" as="image" href="{{ asset('images/compro/logo.webp') }}" type="image/webp" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('images/compro/homeheader.png') }}" type="image/png" fetchpriority="high">

    <!-- Preconnect & Non-Blocking Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    </noscript>

    <!-- JSON-LD Global LocalBusiness & Rating Schema (⭐️ 5.0 Rating on Google) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "LocalBusiness",
      "name": "KlikWeb",
      "alternateName": "KlikWeb Dev - Jasa Pembuatan Website",
      "image": "{{ asset('images/logo/logo-klikweb.webp') }}",
      "@@id": "https://klikweb.blog/#organization",
      "url": "https://klikweb.blog",
      "telephone": "+6281285244048",
      "priceRange": "$$",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Jl. Kebon Bawang III No. 40, Kebon Bawang, Tanjung Priok",
        "addressLocality": "Jakarta Utara",
        "addressRegion": "DKI Jakarta",
        "postalCode": "14320",
        "addressCountry": "ID"
      },
      "geo": {
        "@@type": "GeoCoordinates",
        "latitude": -6.1214,
        "longitude": 106.8925
      },
      "openingHoursSpecification": {
        "@@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"
        ],
        "opens": "00:00",
        "closes": "23:59"
      },
      "aggregateRating": {
        "@@type": "AggregateRating",
        "ratingValue": "5.0",
        "reviewCount": "48"
      },
      "sameAs": [
        "https://www.instagram.com/klikwebdev?igsi=a2R4Zjg2djU5c3B0"
      ]
    }
    </script>

    <!-- JSON-LD Google WebSite & Sitelinks SearchBox Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "WebSite",
      "name": "KlikWeb",
      "url": "https://klikweb.blog",
      "potentialAction": {
        "@@type": "SearchAction",
        "target": {
          "@@type": "EntryPoint",
          "urlTemplate": "https://klikweb.blog/portfolios?search={search_term_string}"
        },
        "query-input": "required name=search_term_string"
      }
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
          "url": "https://klikweb.blog/portfolios"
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
          "name": "Proses Kerja",
          "url": "https://klikweb.blog/#process"
        },
        {
          "@@type": "SiteNavigationElement",
          "position": 6,
          "name": "Konsultasi Gratis WA",
          "url": "https://klikweb.blog/#contact"
        }
      ]
    }
    </script>

    <!-- Vite Compiled CSS & Local Alpine.js Bundle -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $head ?? '' }}
</head>
<body class="font-sans text-[#0F172A] bg-white antialiased">
    <x-navbar />
    <main>
        {{ $slot }}
    </main>
    <x-footer />
    <x-whatsapp-widget />
</body>
</html>