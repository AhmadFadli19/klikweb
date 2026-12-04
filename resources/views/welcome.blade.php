<x-layouts.app>
    @php
        $showcase = $portfolios->take(3)->map(fn ($p) => [
            'title' => $p->title,
            'image' => $p->image_url,
            'description' => $p->short_description,
            'label' => $p->project_label,
            'url' => filter_var($p->url, FILTER_VALIDATE_URL) && parse_url($p->url, PHP_URL_SCHEME) === 'https' ? $p->url : null,
        ])->values();
    @endphp
    <div x-data="projectShowcase({{ \Illuminate\Support\Js::from($showcase) }})">
    <x-hero :settings="$settings ?? null" :portfolios="$portfolios ?? null" />
    <x-portfolio :portfolios="$portfolios ?? null" />
    <x-project-preview />
    </div>
    <x-builder-intro />
    <x-pricing />
    <x-process />
    <x-faq />
</x-layouts.app>
