<x-layouts.app>
    <x-hero :settings="$settings ?? null" :portfolios="$portfolios ?? null" />
    <x-portfolio :portfolios="$portfolios ?? null" />
    <x-builder-intro />
    <x-pricing />
    <x-process />
    <x-faq />
</x-layouts.app>
