<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Ceritakan usaha kamu lewat teks, dokumen, atau dikte. KlikWeb membantu menyusun draft website langkah demi langkah.">
    <title>Buat Website — KlikWeb</title>
    <link rel="icon" href="{{ asset('images/logo/logo-klikweb.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="builder-body conversation-body" x-data="websiteBuilder" data-options="{{ json_encode(['endpoint' => route('builder.store'), 'importEndpoint' => route('builder.import'), 'publishEndpoint' => route('builder.publish'), 'csrf' => csrf_token(), 'aiAvailable' => $aiAvailable, 'consultation' => $consultation]) }}">
    <a href="#story-input" class="skip-link">Langsung ke cerita usaha</a>
    <header class="builder-header">
        <a href="{{ route('home') }}" aria-label="Kembali ke beranda KlikWeb"><img src="{{ asset('images/logo/logo-klikweb.png') }}" alt="KlikWeb" width="124" height="36"></a>
        <span class="builder-divider" aria-hidden="true"></span><span class="builder-header-title">Ruang usaha kamu</span>
        <button type="button" class="text-button" @click="erase" :disabled="busy || importBusy || publishBusy">Mulai ulang</button>
    </header>
    <main class="conversation-main" :class="{'has-preview': showWebsite}">
        <section class="conversation-column" aria-label="Percakapan pembuatan website">
            <div class="conversation-welcome" x-show="!showWebsite">
                <p class="eyebrow-blue">MULAI DARI CERITA KAMU</p>
                <h1>Usahanya kamu.<br>Websitenya, kita mulai bersama.</h1>
                <p>Belum pernah bikin website? Cukup ceritakan idemu. Kami bantu menyusun langkah berikutnya.</p>
            </div>
            <div class="conversation-thread" role="log" aria-label="Percakapan" aria-live="polite" :aria-busy="busy || importBusy">
                <template x-for="entry in conversationMessages" :key="entry.id"><article class="conversation-message" :class="entry.role"><span class="conversation-author" x-text="entry.role === 'user' ? 'Kamu' : 'KlikWeb'"></span><p x-text="entry.text"></p></article></template>
                <section class="conversation-review" x-show="importResult" x-cloak aria-label="Tinjau informasi yang terbaca">
                    <h2>Sudah sesuai ceritamu?</h2>
                    <dl><template x-for="field in importFields" :key="field.key"><div><dt x-text="field.label"></dt><dd x-text="field.value"></dd></div></template></dl>
                    <template x-for="notice in importNotices"><p class="field-hint" x-text="notice"></p></template>
                    <div class="conversation-actions"><button type="button" class="kw-button" @click="acceptStory" :disabled="busy || importBusy">Ya, lanjutkan →</button><button type="button" class="text-button" @click="reviseStory">Perbaiki cerita</button></div>
                </section>
                <p class="conversation-working" x-show="busy || importBusy" x-cloak role="status"><span class="loading-ring" aria-hidden="true"></span><span x-text="importBusy ? 'Membaca cerita kamu…' : 'Menyiapkan draft website…'"></span></p>
                <button type="button" class="text-button" x-show="questionField === 'whatsapp' && !showWebsite" @click="skipPhone" x-cloak>Isi nomor nanti, lihat draft dulu →</button>
                <div x-ref="conversationEnd"></div>
            </div>
            <form class="story-composer" @submit.prevent="submitStory">
                <div class="story-attachment" x-show="attachmentName" x-cloak><details><summary><span x-text="attachmentName"></span> · Lihat isi</summary><pre x-text="attachmentText"></pre></details><button type="button" aria-label="Lepas lampiran" @click="removeAttachment">×</button></div>
                <label for="story-input" class="sr-only">Ceritakan usaha atau jawab pertanyaan KlikWeb</label>
                <textarea id="story-input" x-ref="storyInput" x-model="chatText" rows="3" maxlength="20000" placeholder="Contoh: Aku mau mulai usaha kue rumahan bernama Dapur Rani. Ingin website sederhana untuk menampilkan menu dan menerima pesanan…" :disabled="busy || importBusy || !!importResult" @keydown.enter="if (!$event.shiftKey && !$event.isComposing) { $event.preventDefault(); submitStory(); }"></textarea>
                <div class="story-composer-tools"><div class="story-input-tools">
                    <button type="button" class="story-icon-button" @click="$refs.storyFile.click()" aria-label="Lampirkan dokumen Markdown atau teks" :disabled="busy || importBusy || !!importResult"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M8 13.5 15 6.5a3 3 0 0 1 4.2 4.2l-9 9A5 5 0 0 1 3.1 12.6L13 2.7M7 14.5l8-8"/></svg><span>Lampirkan MD</span></button>
                    <input x-ref="storyFile" type="file" accept=".md,.markdown,.txt" @change="attachStory($event)" class="sr-only" tabindex="-1" aria-label="Pilih dokumen cerita usaha">
                    <button type="button" class="story-icon-button" :class="{'is-listening': listening}" @click="toggleVoice" :aria-pressed="listening" aria-label="Dikte cerita usaha" :disabled="busy || importBusy || !!importResult"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10v2a7 7 0 0 0 14 0v-2M12 19v3m-4 0h8"/></svg><span x-text="listening ? 'Selesai dikte' : 'Dikte'"></span></button>
                </div><button type="submit" class="story-send" :disabled="busy || importBusy || !!importResult || (!chatText.trim() && !attachmentText)" aria-label="Kirim cerita">↑</button></div>
            </form>
            <p class="story-privacy" x-show="!listening">Enter untuk kirim · Shift + Enter untuk baris baru. Cerita dikirim ke layanan AI saat kamu mengirim jika AI aktif.</p>
            <p class="story-privacy" x-show="listening" x-cloak>Dikte aktif lewat layanan browser. Tekan Selesai dikte, periksa teks, lalu kirim sendiri.</p>
            <p role="status" class="conversation-notice" x-show="voiceStatus" x-text="voiceStatus" x-cloak></p>
            <p role="status" class="conversation-notice" x-show="status" x-text="status" x-cloak></p>
            @unless($aiAvailable)<p class="conversation-notice">AI belum aktif di server ini. Kamu tetap bisa bercerita; kami akan menanyakan detail satu per satu dan membuat draft template.</p>@endunless
            <div class="conversation-bottom-actions"><button type="button" class="text-button" x-show="showWebsite || questionField" @click="editorOpen=!editorOpen" :aria-expanded="editorOpen" x-text="editorOpen ? 'Tutup detail' : 'Edit detail'" x-cloak></button><span x-text="storageStatus"></span></div>
            <section id="builder-editor" class="conversation-detail-editor" x-show="editorOpen" :inert="busy || importBusy" x-cloak aria-label="Edit detail website"><form @submit.prevent="buildFromConversation" novalidate>
                @include('builder.brief')
                @include('builder.items')
                @include('builder.details')
                @include('builder.design')
                <div class="generation-actions"><button class="kw-button" type="submit" :disabled="busy || importBusy">Perbarui draft</button><p class="field-hint">Periksa kembali isi sebelum membagikan website kamu.</p></div>
            </form></section>
        </section>
        <section id="builder-preview" class="conversation-preview" x-show="showWebsite" x-cloak aria-label="Preview website">
            <div class="preview-toolbar"><strong>Website kamu</strong><div class="device-switch" aria-label="Lebar preview"><button type="button" @click="device='desktop'" :aria-pressed="device==='desktop'">Desktop</button><button type="button" @click="device='mobile'" :aria-pressed="device==='mobile'">HP</button></div></div>
            <div class="conversation-design-tools" role="group" aria-label="Sesuaikan tampilan"><button type="button" @click="brief.theme='light'" :aria-pressed="brief.theme==='light'">☀ Terang</button><button type="button" @click="brief.theme='dark'" :aria-pressed="brief.theme==='dark'">◐ Gelap</button><span aria-hidden="true">·</span><button type="button" @click="brief.preset='warm'" :aria-pressed="brief.preset==='warm'">Hangat</button><button type="button" @click="brief.preset='clean'" :aria-pressed="brief.preset==='clean'">Rapi</button></div>
            <div class="preview-canvas" :class="{'phone': device === 'mobile'}" :aria-busy="busy"><div class="preview-browser"><span aria-hidden="true">● ● ●</span><span x-text="brief.name || 'Website kamu'"></span></div><p class="preview-error" x-show="previewError" x-text="previewError" x-cloak></p><iframe title="Preview landing page usaha" x-ref="preview" sandbox="allow-scripts" :srcdoc="previewHtml" x-show="!previewError"></iframe></div>
            <div class="conversation-publish"><h2>Siap dibagikan?</h2><p>Terbitkan gratis dengan alamat KlikWeb. Nama usaha, katalog, dan kontak yang kamu isi akan terlihat publik.</p><button type="button" class="kw-button" @click="publishWebsite" :disabled="!ready || busy || importBusy || publishBusy" x-text="publishBusy ? 'Menerbitkan…' : (publishedUrl ? 'Perbarui website online' : 'Terbitkan gratis ↗')"></button><p class="field-hint" x-show="!ready">Lengkapi nomor WhatsApp dan detail yang diperlukan sebelum menerbitkan.</p><div class="published-result" x-show="publishedUrl" x-cloak><a :href="publishedUrl" target="_blank" rel="noopener noreferrer" x-text="publishedUrl"></a><div class="conversation-actions"><button type="button" class="text-button" @click="copyPublishedLink">Salin tautan</button><button type="button" class="text-button danger" @click="unpublishWebsite" :disabled="publishBusy">Batalkan publikasi</button></div><p class="field-hint">Kelola publikasi dari browser ini. Simpan tautannya; menghapus draft tidak menghapus website online.</p></div><p role="status" x-text="publishStatus"></p></div>
            <div class="preview-bottom"><div><strong>Mau simpan filenya juga?</strong><p>Unduh satu file HTML yang dapat dibuka di browser.</p></div><button type="button" class="kw-button secondary" @click="download" :disabled="!ready || busy || importBusy">Unduh HTML ↓</button></div>
        </section>
    </main>
    <div class="builder-modal-backdrop" x-show="orderOpen" x-cloak @click.self="closeOrder" @keydown.escape.window="if(orderOpen) closeOrder()"><section class="builder-modal" role="dialog" aria-modal="true" aria-labelledby="order-title" x-ref="dialog" @keydown.tab="trapDialog($event)"><div class="editor-heading"><h2 id="order-title">Periksa sebelum melanjutkan</h2><button type="button" class="text-button" x-ref="closeOrder" @click="closeOrder">Tutup</button></div><p class="message-preview" x-text="message"></p><template x-if="orderUrl"><a class="kw-button" :href="orderUrl" target="_blank" rel="noopener noreferrer">Buka WhatsApp ↗</a></template><template x-if="externalUrl"><a class="kw-button" :href="externalUrl" target="_blank" rel="noopener noreferrer">Buka tautan ↗</a></template><p class="field-hint" x-show="!externalUrl" x-text="orderUrl ? 'Periksa lalu kirim sendiri di WhatsApp.' : 'Isi nomor WhatsApp bisnis agar tombol kontak dapat digunakan.'"></p></section></div>
    <x-support-chat />
    <x-whatsapp-widget />
    <noscript><p class="builder-status">Aktifkan JavaScript untuk bercerita dan melihat draft website.</p></noscript>
</body>
</html>
