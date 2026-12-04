import { emptyBrief, normalizePhone, templateCopy, validateBrief, validEditableCopy } from './data.js';
import { checkDocument, prepareImport, readLabelledDocument } from './document.js';

const plain = value => value.replace(/\*\*|`/g, '').trim();
const key = value => plain(value).replace(/^\d+[.)]\s*/, '').toLowerCase();
const unquote = value => plain(value).replace(/^[“”"']|[“”"']\.?$/g, '').trim();
function fields(raw) {
    const result = {};
    for (const line of raw.split('\n')) {
        const match = plain(line).replace(/^[-*]\s+/, '').match(/^(.{1,65}?):\s*(.*)$/);
        if (match) result[key(match[1])] = match[2].trim();
    }
    return result;
}
function section(raw, pattern) {
    const headings = [...raw.matchAll(/^(#{1,6})\s+(.+)$/gm)];
    const start = headings.findIndex(heading => pattern.test(key(heading[2])));
    if (start < 0) return '';
    const heading = headings[start];
    const end = headings.slice(start + 1).find(next => next[1].length <= heading[1].length);
    return raw.slice(heading.index + heading[0].length, end?.index ?? raw.length).trim();
}

// Read labelled facts from the entire file before using AI for free-form prose.
export function readDirectDocument(raw) {
    checkDocument(raw);
    const result = readLabelledDocument(raw);
    const patch = result.patch;
    const values = fields(raw);
    if(values['warna utama']) {const accent=values['warna utama'].match(/#[a-f0-9]{6}/i);if(accent)patch.accent=accent[0];}
    const palette=(values['palet warna']||values.palette||'').toLowerCase();
    if(['clay','forest','ocean','indigo','rose','slate','auto'].includes(palette))patch.palette=palette;
    if (/belum diisi|belum tersedia/i.test(values['whatsapp bisnis'] || '')) {
        result.notices = result.notices.filter(notice => !notice.startsWith('Bagian whatsapp bisnis'));
    }
    const profile = section(raw, /^(profil usaha|tentang usaha)$/);
    if (profile) {
        const paragraphs = profile.split(/\n\s*\n/).filter(part => !/^\s*[-*#]/.test(part));
        const description = plain(paragraphs.join('\n\n'));
        if (description && description.length <= 1500) patch.description = description;
    }
    const catalog = section(raw, /^(katalog produk|produk \/ layanan|produk atau layanan)$/);
    if (!patch.items?.length && catalog) {
        const headings = [...catalog.matchAll(/^###\s+(?:\d+[.)]\s*)?(.+)$/gm)];
        if (headings.length > 8) result.notices.push('Website menampilkan maksimal 8 produk. Periksa pilihan produk melalui Edit detail.');
        patch.items = headings.slice(0, 8).map((heading, index) => {
            const data = fields(catalog.slice(heading.index + heading[0].length, headings[index + 1]?.index ?? catalog.length));
            const amount = (data.harga || '').match(/^Rp\s*(\d+(?:\.\d{3})*)\b/i);
            const unit = (data.harga || '').match(/\bper\s+.+$/i)?.[0];
            const parts = [data.isi ? `Isi: ${data.isi}` : '', unit ? `Harga ${unit}.` : '', data.deskripsi || ''].filter(Boolean);
            let description = '';
            for (const part of parts) {
                if ((description + ' ' + part).trim().length <= 180) description = [description, part].filter(Boolean).join(' ');
                else result.notices.push(`Sebagian rincian ${plain(heading[1])} perlu dilengkapi melalui Edit detail.`);
            }
            return { name: plain(heading[1]), price: amount ? Number(amount[1].replace(/\./g, '')) : null, description };
        });
    }
    if (!patch.hours) {
        const hours = Object.entries(fields(section(raw, /^jam operasional/))).filter(([name]) => /^(senin|selasa|rabu|kamis|jumat|sabtu|minggu)/.test(name));
        const text = hours.map(([day, value]) => `${day}: ${value}`).join(' · ');
        if (text && text.length <= 200) patch.hours = text;
    }
    if (patch.whatsapp && !normalizePhone(patch.whatsapp)) patch.whatsapp = '';
    // Relative schedules such as H-1 are prose, not fabricated calendar dates.
    if (patch.po && (!/^\d{4}-\d{2}-\d{2}$/.test(patch.po.deadline) || !/^\d{4}-\d{2}-\d{2}$/.test(patch.po.fulfillment))) delete patch.po;
    const opening = fields(section(raw, /^bagian pembuka$/));
    const headline = unquote(values['judul pembuka yang diinginkan'] || values.tagline || opening.judul || '');
    const summary = unquote(values['ringkasan pembuka'] || opening.deskripsi || '');
    const policy = section(raw, /^sistem pemesanan$/).split(/^###/m)[0];
    const policyLines = policy.split('\n').filter(line => /^\s*[-*]\s/.test(line)).map(line => plain(line).replace(/^[-*]\s*/, ''));
    let about = '';
    for (const line of policyLines) if ((about + '\n' + line).trim().length <= 600) about = [about, line].filter(Boolean).join('\n');
    return { ...result, hints: { headline: headline.length <= 90 ? headline : '', summary: summary.length <= 280 ? summary : '', about } };
}

export function makeImmediateDraft(rawPatch, hints = {}) {
    const prepared = prepareImport(rawPatch);
    const brief = Object.assign(emptyBrief(), { items: [] }, prepared.patch);
    if(brief.type==='service'&&!rawPatch.preset)brief.preset='clean';
    const notices = [...prepared.notices];
    if (!brief.name.trim()) { brief.name = 'Usaha Kamu'; notices.push('Nama sementara digunakan. Ganti nama usaha melalui Edit detail.'); }
    if (!brief.description.trim()) { brief.description = 'Informasi usaha belum ditambahkan. Lengkapi melalui Edit detail.'; notices.push('Deskripsi usaha masih berupa placeholder.'); }
    if (!normalizePhone(brief.whatsapp)) brief.whatsapp = '';
    if (brief.type === 'service' && !rawPatch.goal) brief.goal = 'consult';
    if (Object.keys(validateBrief(brief, false)).some(name => name === 'po' || name.startsWith('po.'))) {
        brief.po = { enabled:false, deadline:'', fulfillment:'', method:'' };
        notices.push('Jadwal kalender belum lengkap; dapat diatur lewat Edit detail.');
    }
    const errors = validateBrief(brief, false);
    if (Object.keys(errors).length) throw new Error(Object.values(errors)[0]);
    const generated = templateCopy(brief);
    const copy = { hero: { headline: hints.headline || generated.hero.headline, description: hints.summary || generated.hero.description }, about: { text: hints.about || generated.about.text } };
    if (!validEditableCopy(copy)) throw new Error('Teks website belum sesuai batas yang didukung. Periksa detail usaha.');
    return { brief, copy, notices, autoHeadline: !hints.headline };
}
