<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Buat dan revisi website lewat percakapan dengan KlikWeb. Kirim cerita atau MD, lihat draft, lalu hosting gratis.">
    <meta name="klikweb-studio" content="chat-v3">
    <title>Chat & Buat Website — KlikWeb</title>
    <link rel="icon" href="{{ asset('images/logo/logo-klikweb.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="builder-body chat-builder" x-data="websiteBuilder" data-options="{{ json_encode(['endpoint' => route('builder.store'), 'importEndpoint' => route('builder.import'), 'revisionEndpoint' => route('builder.revise'), 'publishEndpoint' => route('builder.publish'), 'csrf' => csrf_token(), 'aiAvailable' => $aiAvailable, 'consultation' => $consultation]) }}">
    <a href="#story-input" class="skip-link">Langsung ke pesan</a>
    <header class="builder-header studio-header">
        <a href="{{ route('home') }}" aria-label="Beranda KlikWeb"><img src="{{ asset('images/logo/logo-klikweb.png') }}" alt="KlikWeb" width="116" height="36"></a>
        <span class="studio-header-title">Website Studio</span>
        <div class="studio-header-actions"><button type="button" class="studio-header-button" @click="window.dispatchEvent(new Event('klikweb:help'))" aria-label="Bantuan KlikWeb">?</button><a class="studio-wa" href="{{ $consultation }}" target="_blank" rel="noopener noreferrer" aria-label="Konsultasi lewat WhatsApp"><x-whatsapp-icon /><span>Konsultasi</span></a><button type="button" class="studio-reset" @click="erase" :disabled="busy || importBusy || publishBusy" aria-label="Mulai ulang percakapan"><span aria-hidden="true">＋</span><span>Mulai ulang</span></button></div>
    </header>
    <main class="studio-shell">
        <section class="studio-chat" aria-label="Chat pembuatan website">
            <div class="studio-scroll" x-ref="chatScroll"><div class="studio-thread">
                <div class="studio-welcome" x-show="!showWebsite && conversationMessages.length <= 1">
                    <span class="studio-mark" aria-hidden="true">K</span><h1>Mau bikin website apa?</h1><p>Ceritakan usahamu. Kita buat draftnya, lalu sempurnakan lewat chat.</p>
                </div>
                <div class="studio-messages" role="log" aria-label="Riwayat percakapan" aria-live="polite" :aria-busy="busy || importBusy">
                    <template x-for="entry in conversationMessages" :key="entry.id"><article class="studio-message" :class="entry.role"><span class="studio-avatar" x-show="entry.role === 'assistant'" aria-hidden="true">K</span><div><span class="studio-author" x-text="entry.role === 'user' ? 'Kamu' : 'KlikWeb'"></span><p x-text="entry.text"></p></div></article></template>
                </div>
                <p class="studio-working" x-show="busy || importBusy" x-cloak role="status"><span class="loading-ring" aria-hidden="true"></span><span x-text="chatPhase === 'revise' ? 'Sedang menyesuaikan draft kamu…' : 'Sedang membuat website dari ceritamu…'"></span></p>
                <article class="studio-artifact" id="website-result" x-show="showWebsite" x-cloak aria-label="Draft website saat ini">
                    <div class="artifact-top"><span><i aria-hidden="true"></i> Draft website</span><span x-text="brief.name"></span></div>
                    <button type="button" class="artifact-cover" :class="{'theme-dark':brief.theme === 'dark','preset-clean':brief.preset === 'clean'}" @click="openPreview" aria-label="Buka preview website"><span class="artifact-brand" x-text="brief.name"></span><strong x-text="copy?.hero.headline || brief.name"></strong><span class="artifact-summary" x-text="copy?.hero.description || brief.description"></span><span class="artifact-open">Buka preview <span aria-hidden="true">↗</span></span></button>
                    <div class="artifact-controls"><button type="button" class="kw-button secondary" @click="openPreview" x-ref="previewTrigger">Lihat draft ↗</button><button type="button" class="kw-button" @click="publishWebsite" :disabled="!ready || busy || importBusy || publishBusy" x-text="publishBusy ? 'Menerbitkan…' : (publishedUrl ? 'Perbarui website online' : 'Hosting gratis ↗')"></button></div>
                    <p class="artifact-hint">Periksa isi sebelum hosting. Informasi yang diterbitkan bisa dilihat publik.</p>
                    <div class="studio-published" x-ref="publishedInfo" x-show="publishedUrl" x-cloak><span>Website kamu sudah online</span><a :href="publishedUrl" target="_blank" rel="noopener noreferrer" x-text="publishedUrl"></a><div><button type="button" class="text-button" @click="copyPublishedLink">Salin tautan</button><button type="button" class="text-button danger" @click="unpublishWebsite" :disabled="publishBusy">Batalkan publikasi</button></div></div>
                    <p class="studio-publish-status" role="status" x-show="publishStatus" x-text="publishStatus" x-cloak></p>
                    <div class="artifact-detail-actions"><button type="button" class="text-button" @click="editorOpen=!editorOpen" :aria-expanded="editorOpen" x-text="editorOpen ? 'Tutup detail' : 'Edit detail manual'"></button><button type="button" class="text-button" @click="download" :disabled="!ready || busy || importBusy">Unduh HTML ↓</button></div>
                </article>
                <div class="studio-revision-hints" x-show="showWebsite" x-cloak aria-label="Contoh revisi lewat chat"><span>Mau disesuaikan?</span><button type="button" @click="chatText='Ubah judul jadi '; $refs.storyInput.focus()">Ubah judul</button><button type="button" @click="chatText='Ubah harga '+(brief.items[0]?.name || 'produk')+' jadi '; $refs.storyInput.focus()">Ubah harga</button><button type="button" @click="chatText=brief.theme === 'dark' ? 'Buat tampilannya terang' : 'Buat tampilannya gelap'; submitStory()" :disabled="busy || importBusy || publishBusy">Ganti tema</button></div>
                <section id="builder-editor" class="conversation-detail-editor" x-show="editorOpen" :inert="busy || importBusy" x-cloak aria-label="Edit detail website"><form @submit.prevent="buildFromConversation" novalidate>
                    @include('builder.brief')
                    @include('builder.items')
                    @include('builder.details')
                    @include('builder.design')
                    <div class="generation-actions"><button class="kw-button" type="submit" :disabled="busy || importBusy">Perbarui draft</button></div>
                </form></section>
                <p role="status" class="conversation-notice" x-show="status" x-text="status" x-cloak></p>
            </div></div>
            <div class="studio-composer-wrap"><div class="studio-composer-inner">
                <form class="story-composer" @submit.prevent="submitStory">
                    <div class="story-attachment" x-show="attachmentName" x-cloak><details><summary><span x-text="attachmentName"></span> · Lihat isi</summary><pre x-text="attachmentText"></pre></details><button type="button" aria-label="Lepas lampiran" @click="removeAttachment">×</button></div>
                    <label for="story-input" class="sr-only">Pesan untuk KlikWeb</label><textarea id="story-input" x-ref="storyInput" x-model="chatText" rows="2" maxlength="20000" :placeholder="showWebsite ? 'Minta perubahan, misalnya: ubah harga Desain Logo jadi 500 ribu…' : 'Ceritakan usahamu atau lampirkan brief MD…'" :disabled="busy || importBusy" @keydown.enter="if (!$event.shiftKey && !$event.isComposing) { $event.preventDefault(); submitStory(); }"></textarea>
                    <div class="story-composer-tools"><div class="story-input-tools"><button type="button" class="story-icon-button" @click="$refs.storyFile.click()" aria-label="Lampirkan dokumen Markdown atau teks" :disabled="busy || importBusy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M8 13.5 15 6.5a3 3 0 0 1 4.2 4.2l-9 9A5 5 0 0 1 3.1 12.6L13 2.7M7 14.5l8-8"/></svg><span>Lampirkan MD</span></button><input x-ref="storyFile" type="file" accept=".md,.markdown,.txt" @change="attachStory($event)" class="sr-only" tabindex="-1" aria-label="Pilih dokumen cerita usaha"><button type="button" class="story-icon-button" :class="{'is-listening':listening}" @click="toggleVoice" :aria-pressed="listening" aria-label="Dikte cerita usaha" :disabled="busy || importBusy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10v2a7 7 0 0 0 14 0v-2M12 19v3m-4 0h8"/></svg><span x-text="listening ? 'Selesai dikte' : 'Dikte'"></span></button></div><button type="submit" class="studio-send" :disabled="busy || importBusy || publishBusy || (!chatText.trim() && !attachmentText)" aria-label="Kirim pesan"><span x-text="busy || importBusy ? '…' : '↑'" aria-hidden="true">↑</span></button></div>
                </form>
                <p class="studio-composer-note" x-show="!listening">Percakapan & draft disimpan 7 hari di browser ini. Pesan dan data draft dikirim ke AI saat diperlukan.</p><p class="studio-composer-note" x-show="listening" x-cloak>Dikte aktif lewat layanan browser. Periksa teks sebelum mengirim.</p><p role="status" class="studio-voice-status" x-show="voiceStatus" x-text="voiceStatus" x-cloak></p>
                @unless($aiAvailable)<p class="studio-composer-note">AI belum aktif di server ini. MD berlabel dan revisi dasar tetap dapat digunakan.</p>@endunless
            </div></div>
        </section>
    </main>
    <dialog class="studio-preview-dialog" x-ref="previewDialog" @close="previewOpen=false" @click="if($event.target === $el) closePreview()" aria-labelledby="preview-title"><header class="studio-preview-header"><div><span>Preview website</span><h2 id="preview-title" x-text="brief.name"></h2></div><div><button type="button" class="text-button" @click="download" :disabled="!ready || busy">Unduh HTML ↓</button><button type="button" class="studio-dialog-close" @click="closePreview" aria-label="Tutup preview">×</button></div></header><section id="builder-preview" class="studio-preview-content" aria-label="Preview website"><div class="studio-preview-tools"><div class="conversation-design-tools" role="group" aria-label="Sesuaikan tampilan"><button type="button" @click="brief.theme='light'" :aria-pressed="brief.theme==='light'">☀ Terang</button><button type="button" @click="brief.theme='dark'" :aria-pressed="brief.theme==='dark'">◐ Gelap</button><button type="button" @click="brief.preset='warm'" :aria-pressed="brief.preset==='warm'">Hangat</button><button type="button" @click="brief.preset='clean'" :aria-pressed="brief.preset==='clean'">Rapi</button></div><div class="device-switch" aria-label="Lebar preview"><button type="button" @click="device='desktop'" :aria-pressed="device==='desktop'">Desktop</button><button type="button" @click="device='mobile'" :aria-pressed="device==='mobile'">HP</button></div></div><div class="preview-canvas" :class="{'phone':device === 'mobile'}"><p class="preview-error" x-show="previewError" x-text="previewError" x-cloak></p><iframe title="Preview landing page usaha" x-ref="preview" sandbox="allow-scripts" :srcdoc="previewHtml" x-show="!previewError"></iframe></div><p class="studio-preview-note">Perubahan di sini masuk ke draft. Pilih Perbarui website online di chat untuk memperbarui tautan publik.</p></section></dialog>
    <div class="builder-modal-backdrop" x-show="orderOpen" x-cloak @click.self="closeOrder" @keydown.escape.window="if(orderOpen) closeOrder()"><section class="builder-modal" role="dialog" aria-modal="true" aria-labelledby="order-title" x-ref="dialog" @keydown.tab="trapDialog($event)"><div class="editor-heading"><h2 id="order-title">Periksa sebelum melanjutkan</h2><button type="button" class="text-button" x-ref="closeOrder" @click="closeOrder">Tutup</button></div><p class="message-preview" x-text="message"></p><template x-if="orderUrl"><a class="kw-button" :href="orderUrl" target="_blank" rel="noopener noreferrer">Buka WhatsApp ↗</a></template><template x-if="externalUrl"><a class="kw-button" :href="externalUrl" target="_blank" rel="noopener noreferrer">Buka tautan ↗</a></template></section></div>
    <x-support-chat />
    <noscript><p class="builder-status">Aktifkan JavaScript untuk membuat website melalui chat.</p></noscript>
</body>
</html>
