<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $site['brief']['name'] }} — KlikWeb</title><meta name="description" content="{{ $site['copy']['hero']['description'] }}"><meta name="robots" content="noindex, nofollow">
    @if(!empty($site['brief']['media']['logo']))
        <link rel="icon" href="{{ $site['brief']['media']['logo'] }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="published-body" x-data="publishedWebsite" data-site="{{ json_encode($site) }}"><header class="published-bar"><span>{{ $site['brief']['name'] }}</span><a href="{{ route('builder.index') }}" target="_blank" rel="noopener noreferrer">Buat websitemu dengan KlikWeb ↗</a></header><iframe x-ref="publishedFrame" title="Website {{ $site['brief']['name'] }}" sandbox="allow-scripts allow-popups allow-popups-to-escape-sandbox" referrerpolicy="no-referrer"></iframe><noscript><h1>{{ $site['brief']['name'] }}</h1><p>{{ $site['brief']['description'] }}</p><p>Aktifkan JavaScript untuk melihat website.</p></noscript></body></html>
