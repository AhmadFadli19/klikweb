import { newItem, validateBrief, templateCopy, clone } from './data.js';
import { checkDocument, readDocumentFile, readLabelledDocument } from './document.js';
import { speechInput } from './speech.js';

export function missingQuestion(brief) {
    const errors = validateBrief(brief);
    if (errors.name) return { field: 'name', text: 'Apa nama usaha kamu? Kalau belum punya, tulis nama sementara yang ingin kamu pakai.' };
    if (errors.description) return { field: 'description', text: 'Ceritakan singkat usaha kamu. Kamu menawarkan apa, dan siapa yang ingin kamu bantu?' };
    if (Object.keys(errors).some(key => key.startsWith('items'))) return { field: 'items', text: 'Sebutkan produk atau jasa yang ingin ditampilkan. Pisahkan dengan koma, misalnya: katering harian, nasi kotak. Harga boleh ditambahkan nanti.' };
    if (errors.whatsapp) return { field: 'whatsapp', text: 'Nomor WhatsApp bisnisnya berapa? Nomor ini akan tampil di website. Pakai awalan 08 atau +62, atau pilih “Isi nanti” untuk melihat draft dulu.' };
    if (Object.keys(errors).length) return { field: 'details', text: 'Ada rincian yang perlu diperiksa, misalnya tanggal PO atau tautan. Buka “Edit detail” untuk memperbaikinya, lalu pilih “Perbarui draft”.' };
    return null;
}

export const conversation = {
    chatText: '',
    attachmentText: '',
    attachmentName: '',
    conversationMessages: [],
    questionField: '',
    showWebsite: false,
    editorOpen: false,
    listening: false,
    voiceStatus: '',
    conversationInit() {
        this.showWebsite = !!this.copy;
        this.say(this.copy ? 'Draft sebelumnya sudah dipulihkan. Kamu bisa minta ubah warna, kirim cerita baru, atau buka Edit detail untuk menyesuaikan isinya.' : 'Halo! Ceritakan usaha kamu dan website yang kamu inginkan. Belum punya pengalaman bikin website? Kita mulai pelan-pelan dari ceritamu.');
        this.dictation = speechInput({
            result: text => { this.chatText = text; },
            state: active => { this.listening = active; },
            error: text => { this.voiceStatus = text; },
        });
    },
    say(text, role = 'assistant') {
        this.conversationMessages.push({ id: crypto.randomUUID(), role, text });
        if (this.conversationMessages.length > 60) this.conversationMessages.shift();
        this.$nextTick(() => this.$refs.conversationEnd?.scrollIntoView({ block: 'nearest', behavior: 'smooth' }));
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
            this.status = 'Dokumen siap. Periksa isinya atau tambahkan cerita, lalu kirim.';
        } catch (error) { this.status = error.message; }
    },
    removeAttachment() { this.attachmentText = ''; this.attachmentName = ''; },
    async submitStory() {
        if (this.busy || this.importBusy || this.importResult) return;
        this.dictation.stop();
        const text = this.chatText.trim();
        if (!text && !this.attachmentText) return;
        try { checkDocument([this.attachmentText, text].filter(Boolean).join('\n\n')); }
        catch (error) { this.status = error.message; return; }
        this.status = '';
        this.say([text, this.attachmentName ? `Lampiran: ${this.attachmentName}` : ''].filter(Boolean).join('\n'), 'user');
        const theme = text.match(/^(?:tolong |ubah |ganti |pakai |jadi |warna |tema |tampilan )*(gelap|terang|dark|light)[.!]?$/i);
        const preset = text.match(/^(?:tolong |ubah |ganti |pakai |jadi |desain )*(hangat|rapi)[.!]?$/i);
        if (!this.attachmentText && (theme || preset)) {
            if (theme) this.brief.theme = /gelap|dark/i.test(theme[1]) ? 'dark' : 'light';
            if (preset) this.brief.preset = /rapi/i.test(preset[1]) ? 'clean' : 'warm';
            this.chatText = '';
            this.say('Tampilannya sudah diubah. Kamu bisa melanjutkan cerita atau melihat hasilnya di preview.');
            return;
        }
        if (this.questionField && this.questionField !== 'details' && !this.attachmentText) {
            const field = this.questionField;
            const candidate = clone(this.brief);
            if (field === 'items') candidate.items = text.split(/[,\n]+/).map(name => ({ ...newItem(), name: name.trim() })).filter(item => item.name);
            else candidate[field] = text;
            const errors = validateBrief(candidate);
            const problem = Object.entries(errors).find(([key]) => key === field || key.startsWith(`${field}.`));
            if (problem) { this.say(problem[1]); return; }
            this.brief = candidate;
            this.chatText = '';
            await this.continueConversation();
            return;
        }
        const source = [this.attachmentText, text].filter(Boolean).join('\n\n');
        this.documentText = source;
        if (this.options.aiAvailable) {
            await this.readAiDocument();
        } else {
            try {
                const result = readLabelledDocument(source);
                if (Object.keys(result.patch).length) this.stageImport(result.patch, 'local', result.notices);
                else if ([...source].length <= 1500) this.stageImport({ description: source }, 'local');
                else throw new Error('Pembacaan cerita otomatis belum aktif. Gunakan dokumen berlabel seperti “Nama usaha:” dan “Deskripsi usaha:”, atau ringkas cerita menjadi maksimal 1.500 karakter.');
            } catch (error) { this.importStatus = error.message; }
        }
        if (!this.importResult) {
            this.say(this.importStatus || 'Cerita belum berhasil dibaca. Isi kamu tetap ada; coba kirim lagi.');
            return;
        }
        this.say('Ini informasi yang terbaca dari ceritamu. Periksa dulu, terutama nama, produk, nomor, dan harga. Setelah cocok, kita lanjutkan.');
        this.chatText = '';
        this.removeAttachment();
    },
    async acceptStory() {
        if (!this.importResult || this.busy || this.importBusy) return;
        this.applyDocument();
        this.status = '';
        await this.continueConversation();
    },
    reviseStory() {
        this.chatText = this.documentText;
        this.discardImport();
        this.say('Silakan perbaiki cerita di kolom pesan, lalu kirim lagi.');
        this.$nextTick(() => this.$refs.storyInput?.focus());
    },
    async continueConversation() {
        const question = missingQuestion(this.brief);
        this.questionField = question?.field || '';
        if (question) {
            this.say(question.text);
            if (question.field === 'details') this.editorOpen = true;
            return;
        }
        await this.buildFromConversation();
    },
    async buildFromConversation() {
        if (this.busy || this.importBusy) return;
        if (Object.keys(validateBrief(this.brief)).length) { await this.continueConversation(); return; }
        this.showWebsite = true;
        this.questionField = '';
        // Always keep a usable template when AI is slow, unavailable, or at its quota.
        this.createTemplate();
        this.tab = 'edit';
        if (this.options.aiAvailable) {
            await this.generate();
            this.tab = 'edit';
        }
        this.say(this.source === 'ai' ? 'Draft website kamu sudah siap. Periksa isinya di preview. Mau tampilan gelap atau lebih rapi? Tulis saja di sini, atau buka Edit detail.' : 'Draft awal sudah siap dari informasi kamu. Kamu bisa mencoba warna gelap/terang, mengedit detail, lalu mengunduh hasilnya.');
    },
    skipPhone() {
        const remaining = validateBrief(this.brief, false);
        if (Object.keys(remaining).length) { this.continueConversation(); return; }
        const copy = templateCopy(this.brief);
        this.copy = { hero: copy.hero, about: copy.about };
        this.source = 'template';
        this.showWebsite = true;
        this.tab = 'preview';
        this.refreshPreview();
        this.save();
        this.say('Ini preview awal tanpa nomor kontak. Isi nomor WhatsApp nanti lewat percakapan ini agar tombol kontak dan unduhan bisa digunakan.');
    },
    resetConversation() {
        this.dictation?.stop();
        this.chatText = '';
        this.removeAttachment();
        this.questionField = '';
        this.showWebsite = false;
        this.editorOpen = false;
        this.conversationMessages = [];
        this.say('Kita mulai lagi. Ceritakan usaha yang ingin kamu buatkan website.');
    },
};
