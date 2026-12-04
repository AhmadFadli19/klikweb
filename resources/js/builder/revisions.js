import { clone, normalizePhone, validateBrief, validEditableCopy } from './data.js';

export { sanitizeConversation } from './data.js';

export function localRevision(message, brief, copy) {
    const result = {brief:clone(brief), copy:clone(copy), reply:'', changes:[]};
    const text = message.trim();
    if (/\bjangan\b/i.test(text)) return null;
    if (/\b(?:dan|serta)\b.*\b(?:ubah|ganti|harga|judul|tema|nama|deskripsi)\b/i.test(text)) return null;
    const contentCommand = /\b(harga|produk|layanan|nama|judul|deskripsi)\b/i.test(text);
    if(!contentCommand) {
        const palette=text.match(/(?:palet|palet warna|palette|warna)\s+(?:jadi\s+|ke\s+)?(terracotta|clay|forest|ocean|indigo|rose|slate)\b/i);
        const accent=text.match(/(?:warna utama|aksen|accent)\s+(?:jadi\s+|ke\s+)?(#[a-f0-9]{6})\b/i);
        const template=text.match(/(?:template|desain)\s+(?:jadi\s+|ke\s+)?(editorial|hangat|studio|profesional|impact|modern|tegas)\b/i);
        if(palette){result.brief.palette=palette[1].toLowerCase()==='terracotta'?'clay':palette[1].toLowerCase();result.brief.accent='';result.reply='Palet warna sudah diterapkan ke seluruh website dengan teks dan tombol yang tetap terbaca.';result.changes.push('palette');}
        if(accent){result.brief.accent=accent[1];result.reply='Warna utama sudah diperbarui. Warna teks tombol disesuaikan otomatis agar tetap terbaca.';result.changes.push('accent');}
        if(template){result.brief.preset=/impact|modern|tegas/i.test(template[1])?'bold':/studio|profesional/i.test(template[1])?'clean':'warm';result.reply='Template sudah diperbarui. Data usaha, produk, dan harga tetap dipertahankan.';result.changes.push('preset');}
    }
    const themes = text.match(/\b(gelap|terang|dark|light)\b/gi) || [];
    if (!contentCommand && themes.length === 1 && /ubah|ganti|pakai|buat|jadi|tema|tampilan/i.test(text)) {
        result.brief.theme = /gelap|dark/i.test(themes[0]) ? 'dark' : 'light';
        result.reply = `Sudah, tampilan website kamu sekarang ${result.brief.theme === 'dark' ? 'gelap' : 'terang'}. Isi dan harga tetap sama.`;
        result.changes.push('theme');
    }
    const presets = text.match(/\b(hangat|rapi)\b/gi) || [];
    if (!contentCommand && presets.length === 1 && /ubah|ganti|pakai|buat|jadi|desain|tampilan/i.test(text)) {
        result.brief.preset = /hangat/i.test(presets[0]) ? 'warm' : 'clean';
        result.reply = `Desainnya sudah memakai ${result.brief.preset === 'warm' ? 'Hangat' : 'Rapi'}.`;
        result.changes.push('preset');
    }
    const set = text.match(/^(?:tolong\s+)?(?:ubah|ganti)\s+(judul(?:\s+pembuka)?|nama(?:\s+usaha)?|deskripsi(?:\s+usaha)?|(?:nomor\s+)?whatsapp)(?:nya)?\s+(?:jadi|menjadi|ke|:)\s*[“"]?(.+?)[”"]?$/i);
    if (set) {
        const value = set[2].trim();
        if (/judul/i.test(set[1])) { result.copy.hero.headline = value; result.changes.push('headline'); }
        else if (/nama/i.test(set[1])) { result.brief.name = value; if (copy.hero.headline === brief.name) result.copy.hero.headline = value; result.changes.push('name'); }
        else if (/whatsapp/i.test(set[1])) { const phone=normalizePhone(value); if (!phone) throw new Error('Nomornya belum valid. Tulis nomor lengkap dengan awalan 08 atau +62.'); result.brief.whatsapp=phone; result.changes.push('whatsapp'); }
        else { result.brief.description=value; result.copy.hero.description=value.slice(0,280); if(copy.about.text === brief.description.slice(0,600)) result.copy.about.text=value.slice(0,600); result.changes.push('description'); }
        result.reply = 'Sudah aku ubah sesuai teks yang kamu kirim. Produk, harga, dan informasi lain tetap dipertahankan.';
    }
    const price = text.match(/^(?:tolong\s+)?(?:ubah|ganti)\s+harga\s+(.+?)\s+(?:jadi|menjadi|ke|:)\s*(?:rp\.?\s*)?(\d[\d.,]*)(?:\s*(ribu|rb|juta|jt))?[.!]?$/i);
    if (price) {
        const item = result.brief.items.find(item => item.name.toLowerCase() === price[1].trim().toLowerCase());
        if (!item) return null;
        const unit = /ribu|rb/i.test(price[3]||'') ? 1000 : /juta|jt/i.test(price[3]||'') ? 1000000 : 1;
        const value = unit === 1 ? Number(price[2].replace(/[.,]/g,'')) : Number(price[2].replace(',','.'))*unit;
        if (!Number.isInteger(value) || value < 0 || value > 1000000000) throw new Error('Harga belum valid. Pakai rupiah bulat, misalnya Rp500.000.');
        item.price = value;
        result.changes.push('item_price');
        result.reply = `Harga ${item.name} sudah diubah menjadi Rp${value.toLocaleString('id-ID')}. Layanan lain tidak berubah.`;
    }
    if (!result.changes.length) return null;
    if (Object.keys(validateBrief(result.brief,false)).length || !validEditableCopy(result.copy)) throw new Error('Perubahan belum sesuai batas website. Coba teks yang lebih singkat; draft sebelumnya tetap ada.');
    return result;
}

export const revisions = {
    previewOpen: false,
    chatPhase: '',
    revision: 1,
    openPreview() { this.previewOpen=true; this.$refs.previewDialog.showModal(); },
    closePreview() { this.previewOpen=false; this.$refs.previewDialog.close(); },
    scrollConversation() {
        this.$nextTick(() => { const log=this.$refs.chatScroll; if(log) log.scrollTop=log.scrollHeight; });
    },
    applyChatRevision(result) {
        if (result?.brief && !result.brief.media) result.brief.media=clone(this.brief.media||{logo:'',hero:'',heroAlt:''});
        if (!result || !validEditableCopy(result.copy) || Object.keys(validateBrief(result.brief,false)).length) throw new Error('Hasil revisi belum valid. Draft sebelumnya tetap ada.');
        this.brief=clone(result.brief);
        this.copy=clone(result.copy);
        if (result.changes?.includes('headline')) this.autoHeadline=false;
        this.revision++;
        this.refreshPreview();
        this.say(result.reply);
        this.save();
    },
    async reviseWithChat(message) {
        if (message.length>4000) { this.say('Permintaan revisi maksimal 4.000 karakter. Ringkas perubahan yang diinginkan, atau lampirkan MD baru.'); return; }
        this.busy=true;
        this.chatPhase='revise';
        try {
            const local=localRevision(message,this.brief,this.copy);
            if(local) { this.applyChatRevision(local); return; }
            if(!this.options.aiAvailable) { this.say('AI revisi belum aktif di server. Kamu tetap bisa meminta: “ubah judul jadi …”, “ubah harga Desain Logo jadi 500 ribu”, atau “buat tampilannya gelap”.'); return; }
            const current={...clone(this.brief),copy:clone(this.copy)};
            delete current.media;
            const response=await fetch(this.options.revisionEndpoint,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':this.options.csrf},body:JSON.stringify({message,current,history:this.conversationMessages.slice(0,-1).slice(-6).map(entry=>({role:entry.role,text:entry.text.slice(0,1000)}))}),signal:AbortSignal.timeout(75000)});
            const data=await response.json();
            if(!response.ok) throw new Error(data.message||'Revisi belum berhasil. Website sebelumnya tetap ada.');
            this.applyChatRevision(data);
        } catch(error) { this.say(error.name==='TimeoutError' ? 'Revisinya melewati batas waktu. Website sebelumnya tetap ada; coba permintaan yang lebih singkat.' : error.message); }
        finally { this.busy=false; this.chatPhase=''; this.scrollConversation(); }
    },
};
