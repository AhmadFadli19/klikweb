import {
    emptyBrief,
    newItem,
    normalizePhone,
    safeHttps,
    validateBrief,
} from "./data.js";
export const MAX_DOCUMENT_CHARACTERS = 20000;
export const MAX_DOCUMENT_BYTES = 80000;
export function checkDocument(text) {
    if (typeof text !== "string" || !text.trim())
        throw new Error(
            "Dokumen masih kosong. Unggah atau tempel informasi usaha Anda.",
        );
    if (
        [...text].length > MAX_DOCUMENT_CHARACTERS ||
        new TextEncoder().encode(text).length > MAX_DOCUMENT_BYTES
    )
        throw new Error(
            "Dokumen terlalu panjang. Batasnya 20.000 karakter dan 80 KB. Bagi dokumen menjadi brief usaha; isi tidak dipotong otomatis.",
        );
    if (/[\x00-\x08\x0b\x0c\x0e-\x1f]/.test(text))
        throw new Error(
            "File bukan teks yang didukung. Gunakan Markdown atau teks UTF-8.",
        );
    return text;
}
export async function readDocumentFile(file) {
    if (!file || !/\.(md|markdown|txt)$/i.test(file.name))
        throw new Error(
            "Pilih file .md, .markdown, atau .txt. Untuk PRD, ekspor sebagai Markdown/teks terlebih dahulu.",
        );
    if (file.size > MAX_DOCUMENT_BYTES)
        throw new Error(
            "File melebihi 80 KB. Tidak ada isi yang dibaca sebagian atau dipotong.",
        );
    let text;
    try {
        text = new TextDecoder("utf-8", { fatal: true }).decode(
            await file.arrayBuffer(),
        );
    } catch {
        throw new Error(
            "File tidak menggunakan teks UTF-8 yang valid. Ekspor ulang sebagai Markdown atau teks.",
        );
    }
    return checkDocument(text);
}
const clean = (value) => value.replace(/^\s*\*\*|\*\*\s*$/g, "").trim();
const normal = (value) => clean(value).toLowerCase().replace(/\s+/g, " ");
export function readLabelledDocument(raw) {
    checkDocument(raw);
    const lines = raw.replace(/\r\n?/g, "\n").split("\n");
    const found = {},
        notices = [];
    for (let i = 0; i < lines.length; i++) {
        const line = lines[i].trim();
        const heading = line.match(/^#{1,6}\s+(.+?)\s*#*$/);
        if (heading) {
            let j = i + 1;
            while (j < lines.length && !/^#{1,6}\s/.test(lines[j].trim())) j++;
            found[normal(heading[1])] = lines
                .slice(i + 1, j)
                .join("\n")
                .trim();
        }
        const pair = line
            .replace(/^[-*]\s+/, "")
            .match(/^(.{1,60}?)\s*:\s*(.*)$/);
        if (pair) found[normal(pair[1])] = clean(pair[2].replace(/^\*\*/, ""));
    }
    const value = (aliases) =>
        aliases.map((a) => found[a]).find((v) => v?.trim()) || "";
    const patch = {};
    for (const [key, aliases, max] of [
        [
            "name",
            ["nama usaha", "nama perusahaan", "company name", "business name"],
            80,
        ],
        [
            "description",
            [
                "deskripsi usaha",
                "tentang usaha",
                "deskripsi",
                "business description",
            ],
            1500,
        ],
        [
            "audience",
            ["sasaran pelanggan", "target pelanggan", "target audience"],
            200,
        ],
        ["whatsapp", ["whatsapp bisnis", "nomor whatsapp", "whatsapp"], 40],
        [
            "area",
            ["lokasi / area layanan", "area layanan", "lokasi", "location"],
            200,
        ],
        ["hours", ["jam operasional", "operating hours"], 200],
        ["cta", ["teks tombol utama", "cta"], 60],
        ["accent", ["warna utama", "accent"], 7],
    ]) {
        const v = value(aliases);
        if ([...v].length > max)
            notices.push(
                `Bagian ${aliases[0]} melebihi ${max} karakter dan belum diterapkan. Ringkas atau gunakan pembacaan AI.`,
            );
        else if (v) patch[key] = v;
    }
    for (const [key, aliases, mapping] of [
        [
            "type",
            ["jenis usaha", "business type"],
            {
                produk: "product",
                "f&b": "product",
                product: "product",
                jasa: "service",
                layanan: "service",
                service: "service",
            },
        ],
        [
            "goal",
            ["tujuan utama"],
            {
                pesan: "order",
                "pesan lewat whatsapp": "order",
                order: "order",
                konsultasi: "consult",
                "konsultasi lewat whatsapp": "consult",
                consult: "consult",
            },
        ],
        [
            "preset",
            ["desain", "pilihan desain"],
            { hangat: "warm", warm: "warm", 'editorial hangat':'warm', rapi: "clean", clean: "clean", 'studio profesional':'clean', tegas:'bold', modern:'bold', impact:'bold', bold:'bold', 'impact modern':'bold' },
        ],
        [
            "theme",
            ["warna", "warna tampilan", "theme"],
            { gelap: "dark", dark: "dark", terang: "light", light: "light" },
        ],
        ['palette',['palet warna','palette'],{auto:'auto',terracotta:'clay',clay:'clay',forest:'forest',ocean:'ocean',indigo:'indigo',rose:'rose',slate:'slate'}],
        ['density',['jarak elemen','density'],{lega:'comfortable',comfortable:'comfortable',ringkas:'compact',compact:'compact'}],
        ['radius',['sudut elemen','radius'],{halus:'soft',soft:'soft',tegas:'square',square:'square'}],
    ]) {
        const v = normal(value(aliases));
        if (mapping[v]) patch[key] = mapping[v];
    }
    const itemSection = value([
        "produk",
        "produk / layanan",
        "produk atau layanan",
        "layanan",
        "products",
        "services",
    ]);
    if (itemSection) {
        const rows = itemSection
            .split("\n")
            .filter((l) => l.trim().startsWith("|"))
            .map((l) =>
                l
                    .trim()
                    .replace(/^\||\|$/g, "")
                    .split("|")
                    .map(clean),
            );
        const header = rows.findIndex((r) =>
            ["nama", "nama produk", "nama layanan", "name"].includes(
                normal(r[0]),
            ),
        );
        if (header >= 0) {
            const data = rows
                .slice(header + 1)
                .filter(
                    (r) => r[0] && !/^:?-+:?$/.test(r[0].replace(/\s/g, "")),
                );
            if (data.length > 8)
                notices.push(
                    `Dokumen berisi ${data.length} item; builder mendukung 8. Hanya 8 item pertama ditampilkan untuk ditinjau.`,
                );
            patch.items = data.slice(0, 8).map((r, index) => {
                const rawPrice = (r[1] || "").replace(/^rp\.?\s*/i, "").trim();
                const numeric = /^\d+(?:[. ]\d{3})*$/.test(rawPrice)
                    ? Number(rawPrice.replace(/[. ]/g, ""))
                    : null;
                if (
                    rawPrice &&
                    numeric === null &&
                    !/konfirmasi|kosong|^[-—]$|belum/i.test(rawPrice)
                )
                    notices.push(
                        `Harga item ${index + 1} belum dapat dibaca; isi sendiri di formulir.`,
                    );
                return { name: r[0], price: numeric, description: r[2] || "" };
            });
        }
    }
    const deadline = value(["batas pemesanan po", "deadline po"]);
    const fulfillment = value(["tanggal pemenuhan po"]);
    const method = value(["cara ambil / kirim", "cara ambil/kirim"]);
    if (deadline || fulfillment || method)
        patch.po = { enabled: true, deadline, fulfillment, method };
    if (!Object.keys(patch).length)
        notices.push(
            "Belum ditemukan bagian berlabel. Gunakan contoh MD, isi formulir, atau baca dengan AI bila sudah aktif.",
        );
    return { patch, notices };
}
// Applies only known, bounded fields. Unknown source fields cannot enter Alpine state.
export function prepareImport(patch) {
    if (!patch || typeof patch !== "object" || Array.isArray(patch))
        throw new Error("Hasil pembacaan dokumen tidak valid.");
    const result = {},
        notices = [];
    const candidate = emptyBrief();
    const limits = {
        name: 80,
        description: 1500,
        audience: 200,
        whatsapp: 40,
        area: 200,
        hours: 200,
    };
    for (const [key, max] of Object.entries(limits)) {
        if (patch[key] === undefined || patch[key] === "") continue;
        if (typeof patch[key] !== "string" || [...patch[key]].length > max)
            throw new Error(
                `Bagian ${key} tidak sesuai batas formulir. Perbaiki dokumen sebelum menerapkan.`,
            );
        result[key] = patch[key];
    }
    for (const [key, allowed] of Object.entries({
        type: ["product", "service"],
        goal: ["order", "consult"],
        preset: ["warm", "clean", "bold"],
        theme: ["light", "dark"],
        palette: ['auto','clay','forest','ocean','indigo','rose','slate'],
        density: ['comfortable','compact'],
        radius: ['soft','square'],
    })) {
        if (patch[key] === undefined || patch[key] === "") continue;
        if (!allowed.includes(patch[key]))
            throw new Error(
                "Pilihan jenis usaha atau desain dari dokumen tidak valid.",
            );
        result[key] = patch[key];
    }
    if (patch.items?.length) {
        // Media is never accepted from AI document extraction.
        if (!Array.isArray(patch.items) || patch.items.length > 8)
            throw new Error("Maksimal 8 produk atau layanan.");
        result.items = patch.items.map((i) => {
            if (
                !i ||
                typeof i.name !== "string" ||
                !i.name.trim() ||
                [...i.name].length > 80 ||
                typeof i.description !== "string" ||
                [...i.description].length > 180 ||
                (i.price !== null &&
                    (!Number.isInteger(i.price) ||
                        i.price < 0 ||
                        i.price > 1000000000))
            )
                throw new Error(
                    "Ada produk/layanan yang melebihi batas formulir. Periksa nama, harga, dan deskripsinya.",
                );
            return {
                ...newItem(),
                name: i.name,
                price: i.price,
                description: i.description,
            };
        });
    }
    for(const [key,max] of [['cta',60],['accent',7]]) {
        if(patch[key]===undefined||patch[key]==='')continue;
        if(typeof patch[key]!=='string'||patch[key].length>max||(key==='accent'&&!/^#[a-f0-9]{6}$/i.test(patch[key])))throw new Error('Parameter warna atau teks tombol tidak valid.');
        result[key]=patch[key];
    }
    if (patch.links?.length) {
        if (!Array.isArray(patch.links) || patch.links.length > 3)
            throw new Error("Maksimal 3 tautan.");
        result.links = patch.links.map((l) => {
            if (
                !l ||
                typeof l.label !== "string" ||
                !l.label.trim() ||
                l.label.length > 60 ||
                typeof l.url !== "string" ||
                l.url.length > 500 ||
                !safeHttps(l.url)
            )
                throw new Error(
                    "Tautan dokumen harus memakai HTTPS dengan label yang jelas.",
                );
            return { label: l.label, url: l.url };
        });
    }
    if (patch.po?.enabled) {
        const p = patch.po;
        if (
            p.enabled !== true ||
            typeof p.deadline !== "string" ||
            p.deadline.length > 10 ||
            typeof p.fulfillment !== "string" ||
            p.fulfillment.length > 10 ||
            typeof p.method !== "string" ||
            p.method.length > 200
        )
            throw new Error("Bagian PO tidak sesuai format.");
        result.po = {
            enabled: true,
            deadline: p.deadline,
            fulfillment: p.fulfillment,
            method: p.method,
        };
    }
    Object.assign(candidate, result);
    const errors = validateBrief(candidate);
    if (result.whatsapp && !normalizePhone(result.whatsapp))
        notices.push(
            "Nomor WhatsApp perlu diperbaiki di formulir sebelum membuat draft.",
        );
    if (Object.keys(errors).some((k) => k.startsWith("po.")))
        notices.push(
            "Jadwal atau cara pemenuhan PO belum lengkap. Lengkapi di formulir.",
        );
    return { patch: result, notices };
}
export const documentLabels = {
    name: "Nama usaha",
    description: "Deskripsi usaha",
    audience: "Sasaran pelanggan",
    whatsapp: "WhatsApp bisnis",
    area: "Area layanan",
    hours: "Jam operasional",
    type: "Jenis usaha",
    goal: "Tujuan utama",
    preset: "Desain",
    theme: "Warna tampilan",
    items: "Produk / layanan",
    po: "Pemesanan PO",
    links: "Tautan tambahan",
};
