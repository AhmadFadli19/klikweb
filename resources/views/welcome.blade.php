<x-layouts.app>
    <x-hero :settings="$settings ?? null" />
    <x-about />
    <x-services />
    <x-industry-solutions />
    <x-pricing />
    <x-impact />
    <x-why-us />
    <x-process />
    <x-faq />
    <x-portfolio :portfolios="$portfolios ?? null" />
    <x-cta />
</x-layouts.app>
