import { checkDocument, readDocumentFile } from './document.js';
import { makeImmediateDraft, readDirectDocument } from './direct.js';
import { speechInput } from './speech.js';

export const conversation = {
    chatText: '', attachmentText: '', attachmentName: '', conversationMessages: [],
    showWebsite: false, editorOpen: false, listening: false, voiceStatus: '',
    conversationInit() {
        this.showWebsite = !!this.copy;
        this.say(this.copy ? 'Website sebelumnya sudah dipulihkan. Edit detailnya atau pilih Hosting gratis untuk menerbitkan.' : 'Ceritakan usahamu atau lampirkan MD. Website akan langsung dibuat. Setelah hasilnya terlihat, kamu bisa mengedit, mengunduh, atau memilih Hosting gratis.');
        this.dictation = speechInput({ result: text => { this.chatText = text; }, state: active => { this.listening = active; }, error: text => { this.voiceStatus = text; } });
    },
    say(text, role = 'assistant') {
        this.conversationMessages.push({ id: crypto.randomUUID(), role, text });
        if (this.conversationMessages.length > 60) this.conversationMessages.shift();
        this.$nextTick(() => this.$refs.conversationEnd?.scrollIntoView({ block:'nearest', behavior:'smooth' }));
    },
    toggleVoice() {
        this.voiceStatus = '';
        if (this.listening) this.dictation.stop();
        else this.dictation.start(this.chatText);
    },
    async attachStory(event) {
        const file = event.target.files?.[0];
        event.target.value = '';
        if (!file) return;
        try {
            this.attachmentText = await readDocumentFile(file);
            this.attachmentName = file.name;
            this.status = 'Dokumen siap. Tekan Buat website untuk langsung melihat hasil.';
        } catch (error) { this.status = error.message; }
    },
    removeAttachment() { this.attachmentText = ''; this.attachmentName = ''; },
    async submitStory() {
        if (this.busy || this.importBusy || this.publishBusy) return;
        this.dictation.stop();
        const text = this.chatText.trim();
        const source = [this.attachmentText, text].filter(Boolean).join('\n\n');
        if (!source) return;
        try { checkDocument(source); } catch (error) { this.status = error.message; return; }
        this.status = '';
        this.say([text, this.attachmentName ? `Lampiran: ${this.attachmentName}` : ''].filter(Boolean).join('\n'), 'user');
        const theme = text.match(/^(?:tolong |ubah |ganti |pakai |jadi |warna |tema |tampilan )*(gelap|terang|dark|light)[.!]?$/i);
        const preset = text.match(/^(?:tolong |ubah |ganti |pakai |jadi |desain )*(hangat|rapi)[.!]?$/i);
        if (this.showWebsite && !this.attachmentText && (theme || preset)) {
            if (theme) this.brief.theme = /gelap|dark/i.test(theme[1]) ? 'dark' : 'light';
            if (preset) this.brief.preset = /rapi/i.test(preset[1]) ? 'clean' : 'warm';
            this.chatText = '';
            this.say('Tampilannya sudah diubah. Pilih Perbarui website online jika ingin menerapkan perubahan ke tautan publik.');
            return;
        }
        try {
            const local = readDirectDocument(source);
            let patch = local.patch;
            let kind = 'template';
            const notices = [];
            if (!(patch.name && patch.description) && this.options.aiAvailable) {
                this.documentText = source;
                await this.readAiDocument();
                if (this.importResult) {
                    patch = this.importResult;
                    kind = 'ai';
                    notices.push(...this.importNotices);
                } else notices.push(`${this.importStatus} Draft template digunakan dari informasi yang tersedia.`);
            }
            if (!patch.description && source.length <= 1500) patch.description = source;
            if (!patch.description && !patch.name) throw new Error('Cerita belum dapat dipahami. Gunakan heading Nama usaha dan Deskripsi usaha, atau ringkas ceritamu. File asli tetap ada.');
            const result = makeImmediateDraft(patch, local.hints);
            this.brief = result.brief;
            this.copy = result.copy;
            this.autoHeadline = result.autoHeadline;
            this.source = kind;
            this.errors = {};
            this.showWebsite = true;
            this.editorOpen = false;
            this.refreshPreview();
            this.save();
            this.status = [...new Set([...notices, ...local.notices.filter(notice => !notice.startsWith('Belum ditemukan')), ...result.notices])].join(' ');
            this.chatText = '';
            this.removeAttachment();
            this.discardImport();
            this.say(kind === 'ai' ? 'Website dari cerita kamu sudah siap. Periksa hasilnya, lalu pilih Hosting gratis untuk membagikan tautan.' : 'Website sudah dibuat dari informasi kamu. Periksa hasilnya, lalu pilih Hosting gratis. Detail dapat diubah kapan saja.');
            this.$nextTick(() => { if (window.innerWidth < 900) this.$refs.websiteResult?.scrollIntoView({block:'start', behavior:'smooth'}); });
        } catch (error) { this.importResult = null; this.status = error.message; }
    },
    buildFromConversation() {
        if (this.busy || this.importBusy || !this.validate()) { this.editorOpen = true; return; }
        this.showWebsite = true;
        if (!this.copy) this.createTemplate();
        this.refreshPreview();
        this.save();
        this.status = 'Detail diperbarui. Pilih Perbarui website online untuk menerapkan perubahan pada tautan yang sudah diterbitkan.';
    },
    resetConversation() {
        this.dictation?.stop();
        this.chatText = '';
        this.removeAttachment();
        this.showWebsite = false;
        this.editorOpen = false;
        this.conversationMessages = [];
        this.say('Kirim cerita atau MD baru. Website akan langsung dibuat.');
    },
};
