import { checkDocument, readDocumentFile } from './document.js';
import { makeImmediateDraft, readDirectDocument } from './direct.js';
import { speechInput } from './speech.js';

export const conversation = {
    chatText: '', attachmentText: '', attachmentName: '', conversationMessages: [],
    showWebsite: false, editorOpen: false, listening: false, voiceStatus: '',
    conversationInit() {
        this.showWebsite = !!this.copy;
        if (!this.conversationMessages.length) this.say(this.copy ? `Kita lanjutkan website ${this.brief.name}. Draft yang tersimpan sudah siap dibuka. Kamu bisa langsung minta revisi lewat chat, misalnya “ubah judul jadi …” atau “buat tampilannya terang”.` : 'Halo! Mau bikin website untuk usaha apa? Ceritakan idemu atau lampirkan MD. Nanti draftnya langsung muncul di percakapan ini.');
        this.scrollConversation();
        this.dictation = speechInput({ result: text => { this.chatText = text; }, state: active => { this.listening = active; }, error: text => { this.voiceStatus = text; } });
    },
    say(text, role = 'assistant') {
        this.conversationMessages.push({ id: crypto.randomUUID(), role, text });
        if (this.conversationMessages.length > 40) this.conversationMessages.shift();
        this.save();
        this.scrollConversation();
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
        if (this.busy || this.importBusy || this.publishBusy || this.mediaBusy) return;
        this.dictation.stop();
        const text = this.chatText.trim();
        const source = [this.attachmentText, text].filter(Boolean).join('\n\n');
        if (!source) return;
        try { checkDocument(source); } catch (error) { this.status = error.message; return; }
        this.status = '';
        this.say([text, this.attachmentName ? `Lampiran: ${this.attachmentName}` : ''].filter(Boolean).join('\n'), 'user');
        const labelled = readDirectDocument(source);
        const pastedBrief = labelled.patch.name && labelled.patch.description && (/^#{1,6}\s/m.test(source) || /^nama usaha\s*:/im.test(source));
        if (this.showWebsite && !this.attachmentText && !pastedBrief) {
            this.chatText = '';
            await this.reviseWithChat(text);
            return;
        }
        if (!this.attachmentText && /^(halo|hai|hi|hello|pagi|siang|sore|malam)[!.\s]*$/i.test(text)) {
            this.chatText = '';
            this.say('Halo! Ceritakan nama usaha dan apa yang kamu tawarkan. Kalau sudah punya brief, lampirkan MD-nya. Aku bantu jadikan draft website.');
            return;
        }
        if (!this.attachmentText && /^(apa (itu|yang bisa)|bagaimana (cara|mulai)|gimana (cara|mulai)|bisa apa|berapa (biaya|harga)|cara (pakai|mulai)|ada pertanyaan)/i.test(text)) {
            this.chatText='';
            this.say('Aku bantu membuat dan merevisi website usaha di KlikWeb. Kirim nama usaha dan ceritanya, atau lampirkan MD. Draft langsung muncul di chat dan bisa diterbitkan gratis. Untuk harga jasa khusus, hubungi tim lewat tombol WhatsApp di atas.');
            return;
        }
        try {
            const local = labelled;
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
            if (!this.detachPublication()) return;
            this.brief = result.brief;
            this.copy = result.copy;
            this.autoHeadline = result.autoHeadline;
            this.source = kind;
            this.errors = {};
            this.showWebsite = true;
            this.revision++;
            this.editorOpen = false;
            this.refreshPreview();
            this.save();
            this.status = [...new Set([...notices, ...local.notices.filter(notice => !notice.startsWith('Belum ditemukan')), ...result.notices])].join(' ');
            this.chatText = '';
            this.removeAttachment();
            this.discardImport();
            this.say(kind === 'ai' ? 'Website dari cerita kamu sudah siap. Periksa hasilnya, lalu pilih Hosting gratis untuk membagikan tautan.' : 'Website sudah dibuat dari informasi kamu. Periksa hasilnya, lalu pilih Hosting gratis. Detail dapat diubah kapan saja.');
            this.scrollConversation();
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
        this.previewOpen = false;
        this.$refs.previewDialog?.close();
        this.revision = 1;
        this.conversationMessages = [];
        this.say('Kirim cerita atau MD baru. Website akan langsung dibuat.');
    },
};
