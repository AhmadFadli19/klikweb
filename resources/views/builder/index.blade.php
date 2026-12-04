<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Susun informasi usaha, buat draft landing page, sesuaikan tampilannya, lalu unduh HTML melalui KlikWeb.">
    <title>Buat Website — KlikWeb</title>
    <link rel="icon" href="{{ asset('images/logo/logo-klikweb.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="builder-body" x-data="websiteBuilder" data-options="{{ json_encode(['endpoint' => route('builder.store'), 'importEndpoint' => route('builder.import'), 'csrf' => csrf_token(), 'aiAvailable' => $aiAvailable, 'consultation' => $consultation]) }}">
    <a href="#builder-editor" class="skip-link">Langsung ke editor</a>
    <header class="builder-header">
        <a href="{{ route('home') }}" aria-label="Kembali ke beranda KlikWeb"><img src="{{ asset('images/logo/logo-klikweb.png') }}" alt="KlikWeb" width="124" height="36"></a>
        <span class="builder-divider" aria-hidden="true"></span><span class="builder-header-title">Buat Website</span>
        <a href="{{ $consultation }}" :href="consultationUrl" target="_blank" rel="noopener noreferrer" class="builder-help">Butuh bantuan? <span aria-hidden="true">↗</span></a>
    </header>
    <main class="builder-main">
        <div class="builder-intro"><div><p class="eyebrow-blue">DARI CERITA USAHA, JADI HALAMAN WEB</p><h1>Mulai dari usaha Anda.</h1><p>Isi informasinya. Lihat draftnya. Buat terasa seperti milik Anda.</p></div><div class="builder-steps" aria-label="Langkah pembuatan"><span><b>1</b> Isi informasi</span><i aria-hidden="true">→</i><span><b>2</b> Sesuaikan</span><i aria-hidden="true">→</i><span><b>3</b> Unduh HTML</span></div></div>
        <div class="builder-mobile-tabs" role="tablist" aria-label="Tampilan builder">
            <button id="tab-edit" type="button" role="tab" :aria-selected="tab === 'edit'" aria-controls="builder-editor" :tabindex="tab === 'edit' ? 0 : -1" @click="tab = 'edit'" @keydown.arrow-right.prevent="tab='preview'; $refs.previewTab.focus()" x-ref="editTab">Edit informasi</button>
            <button id="tab-preview" type="button" role="tab" :aria-selected="tab === 'preview'" aria-controls="builder-preview" :tabindex="tab === 'preview' ? 0 : -1" @click="tab = 'preview'" @keydown.arrow-left.prevent="tab='edit'; $refs.editTab.focus()" x-ref="previewTab">Lihat preview</button>
        </div>
        <div role="status" aria-live="polite" class="builder-status" x-show="status" x-text="status" x-cloak></div>
        <div class="builder-workspace">
            <section id="builder-editor" aria-label="Editor informasi usaha" class="builder-editor" :class="{ 'mobile-hidden': tab !== 'edit' }" :inert="busy">
                <div class="editor-heading"><div><h2>Informasi usaha</h2><p>Kolom bertanda * wajib diisi.</p></div><button type="button" class="text-button" @click="loadExample">Isi contoh</button></div>
                @include('builder.import')
                <form @submit.prevent="generate" novalidate>
                    @include('builder.brief')
                    @include('builder.items')
                    @include('builder.details')
                    @include('builder.design')
                    <div class="generation-actions">
                        <p>Informasi usaha dan deskripsi item dikirim ke layanan AI untuk menyusun konten. Periksa kembali hasilnya.</p>
                        @unless($aiAvailable)<div class="builder-notice">Generasi AI belum aktif. Anda tetap dapat membuat dan mengunduh draft template.</div>@endunless
                        <button class="kw-button" type="submit" :disabled="busy || !options.aiAvailable" x-text="busy ? 'Menyusun draft…' : (copy ? 'Susun ulang dengan AI' : 'Buat Draft dengan AI')"></button>
                        <button class="kw-button secondary" type="button" @click="createTemplate" :disabled="busy">Buat draft template</button>
                        <p class="field-hint">Template memakai informasi Anda langsung, tanpa generasi AI. Menyusun ulang dengan AI akan mengganti teks draft.</p>
                    </div>
                </form>
                <div class="draft-storage"><p x-text="storageStatus"></p><p>Hanya di browser ini, tanpa sinkronisasi akun.</p><button type="button" class="text-button danger" @click="erase">Hapus Draft</button></div>
            </section>
            <section id="builder-preview" aria-label="Preview website" class="builder-preview" :class="{ 'mobile-hidden': tab !== 'preview' }">
                <div class="preview-toolbar"><div><span class="preview-dot" aria-hidden="true"></span><strong x-text="copy ? (source === 'ai' ? 'Draft AI' : 'Draft template') : (livePreview ? 'Preview langsung' : 'Contoh')"></strong><span class="preview-source" x-show="source === 'template'">tanpa generasi AI</span></div><div class="device-switch" aria-label="Lebar preview"><button type="button" @click="device='desktop'" :aria-pressed="device==='desktop'">Desktop</button><button type="button" @click="device='mobile'" :aria-pressed="device==='mobile'">HP</button></div></div>
                <div class="preview-canvas" :class="{ 'phone': device === 'mobile' }" :aria-busy="busy">
                    <div class="preview-browser"><span aria-hidden="true">● ● ●</span><span x-text="livePreview ? (brief.name || 'Nama usaha Anda') : 'Dapur Sore · contoh usaha fiktif'"></span></div>
                    <p class="preview-error" x-show="previewError" x-text="previewError" x-cloak></p>
                    <iframe title="Preview landing page usaha" x-ref="preview" sandbox="allow-scripts" :srcdoc="previewHtml" x-show="!previewError"></iframe>
                    <div class="generation-overlay" x-show="busy" x-cloak><span class="loading-ring" aria-hidden="true"></span><p>Menyusun teks berdasarkan cerita usaha Anda…</p></div>
                </div>
                <div class="preview-bottom"><div><strong x-text="copy ? 'Sudah sesuai dengan usaha Anda?' : 'Mulai dengan contoh, lanjutkan dengan cerita Anda.'"></strong><p>Unduh satu file HTML. Buka di browser; publikasi online dilakukan terpisah.</p></div><button type="button" class="kw-button" @click="download" :disabled="!ready || busy">Unduh HTML <span aria-hidden="true">↓</span></button></div>
                <p class="preview-footnote">Preview HP membatasi lebar halaman ke 360 px (atau menyesuaikan layar Anda). Gambar dan unggah logo belum tersedia pada versi ini.</p>
            </section>
        </div>
    </main>
    <div class="builder-modal-backdrop" x-show="orderOpen" x-cloak @click.self="closeOrder" @keydown.escape.window="if(orderOpen) closeOrder()">
        <section class="builder-modal" role="dialog" aria-modal="true" aria-labelledby="order-title" x-ref="dialog" @keydown.tab="trapDialog($event)">
            <div class="editor-heading"><h2 id="order-title">Periksa sebelum melanjutkan</h2><button type="button" class="text-button" x-ref="closeOrder" @click="closeOrder">Tutup</button></div>
            <p class="message-preview" x-text="message"></p>
            <template x-if="orderUrl"><a class="kw-button" :href="orderUrl" target="_blank" rel="noopener noreferrer">Buka WhatsApp ↗</a></template>
            <template x-if="externalUrl"><a class="kw-button" :href="externalUrl" target="_blank" rel="noopener noreferrer">Buka tautan ↗</a></template>
            <p class="field-hint" x-show="!externalUrl" x-text="orderUrl ? 'Membuka WhatsApp belum mengirim pesan. Periksa dan kirim sendiri di WhatsApp.' : 'Ini contoh usaha fiktif. Isi nomor bisnis Anda dan buat draft untuk mengaktifkan WhatsApp.'"></p>
        </section>
    </div>
    <noscript><p class="builder-status">Aktifkan JavaScript untuk menggunakan formulir, preview, dan unduhan.</p></noscript>
</body>
</html>
