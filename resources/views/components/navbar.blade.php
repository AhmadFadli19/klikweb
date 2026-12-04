<nav class="kw-nav" aria-label="Navigasi utama" x-data="{open:false}" @keydown.escape.window="open=false">
    <div class="kw-container kw-nav-inner">
        <a href="{{ route('home') }}" aria-label="KlikWeb — Beranda"><img src="{{ asset('images/logo/logo-klikweb.png') }}" width="136" height="40" alt="KlikWeb"></a>
        <div class="kw-desktop-links"><a href="{{ route('home') }}#portfolio">Portofolio</a><a href="{{ route('home') }}#pricing">Layanan</a><a href="{{ route('home') }}#faq">FAQ</a><a href="{{ route('home') }}#contact">Konsultasi</a><a class="kw-button" href="{{ route('builder.index') }}">Buat Website <span aria-hidden="true">↗</span></a></div>
        <button type="button" class="kw-menu-toggle" aria-controls="kw-mobile-menu" :aria-expanded="open" @click="open=!open" x-text="open ? 'Tutup ×' : 'Menu ☰'">Menu</button>
    </div>
    <div id="kw-mobile-menu" class="kw-mobile-menu" x-show="open" x-cloak @click.outside="open=false"><a href="{{ route('home') }}#portfolio" @click="open=false">Portofolio</a><a href="{{ route('home') }}#pricing" @click="open=false">Layanan</a><a href="{{ route('home') }}#faq" @click="open=false">FAQ</a><a href="{{ route('home') }}#contact" @click="open=false">Konsultasi</a><a class="kw-button" href="{{ route('builder.index') }}">Buat Website ↗</a></div>
</nav>
