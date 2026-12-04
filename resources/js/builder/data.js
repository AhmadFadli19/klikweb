import {visualErrors} from './visuals.js';
export const SCHEMA_VERSION = 1;
export const STORAGE_KEY = "klikweb.website-draft.v1";
export const MAX_AGE = 7 * 24 * 60 * 60 * 1000;
export const clone = (value) => JSON.parse(JSON.stringify(value));
export function sanitizeConversation(entries) {
    if (!Array.isArray(entries)) return [];
    return entries.filter(entry => entry && ['user','assistant'].includes(entry.role) && typeof entry.text === 'string')
        .slice(-40).map(entry => ({id: typeof entry.id === 'string' && /^[a-zA-Z0-9_-]{1,64}$/.test(entry.id) ? entry.id : crypto.randomUUID(), role:entry.role, text: entry.text.length > 4000 ? entry.text.slice(0,3900) + '\n… (pesan panjang tidak disimpan penuh)' : entry.text}));
}
export const newItem = () => ({
    id: `item-${globalThis.crypto.randomUUID()}`,
    name: "",
    price: null,
    description: "",
});
export function emptyBrief() {
    return {
        name: "",
        type: "product",
        description: "",
        audience: "",
        goal: "order",
        whatsapp: "",
        items: [newItem()],
        po: { enabled: false, deadline: "", fulfillment: "", method: "" },
        area: "",
        hours: "",
        links: [],
        preset: "warm",
        theme: "light",
        visualVersion: 1, palette: 'auto', accent: '', density: 'comfortable', radius: 'soft', cta: '',
        media: {logo:'',hero:'',heroAlt:''},
    };
}
export function exampleBrief() {
    return {
        name: "Dapur Sore",
        type: "product",
        description:
            "Dapur rumahan yang menerima pesanan risol sayur dan pastel untuk camilan sore. Dibuat berdasarkan pesanan, dengan pengambilan di area Depok.",
        audience: "Warga sekitar yang mencari camilan sore",
        goal: "order",
        whatsapp: "",
        items: [
            {
                id: "item-risol",
                name: "Risol sayur",
                price: 5000,
                description: "Risol dengan isian sayur. Tersedia per satuan.",
            },
            {
                id: "item-pastel",
                name: "Pastel",
                price: 6000,
                description: "Camilan sore yang dapat dipesan per satuan.",
            },
        ],
        po: { enabled: false, deadline: "", fulfillment: "", method: "" },
        area: "Area Depok",
        hours: "",
        links: [],
        preset: "warm",
        theme: "light",
        visualVersion: 1, palette: 'auto', accent: '', density: 'comfortable', radius: 'soft', cta: '',
        media: {logo:'',hero:'',heroAlt:''},
    };
}
export function templateCopy(brief) {
    return {
        schema_version: 1,
        hero: {
            headline: brief.name,
            description: brief.description.slice(0, 280),
        },
        about: {
            text:
                brief.description.length > 280
                    ? brief.description.slice(0, 600)
                    : "",
        },
        items: brief.items.map((i) => ({
            id: i.id,
            description: i.description || "",
        })),
    };
}
export function normalizePhone(value) {
    if (typeof value !== "string" || !/^\+?[0-9 ()-]+$/.test(value)) return "";
    let phone = value.replace(/[ ()+-]/g, "");
    if (phone.startsWith("08")) phone = `62${phone.slice(1)}`;
    return /^628[0-9]{7,11}$/.test(phone) ? phone : "";
}
export function safeHttps(value) {
    try {
        const url = new URL(value);
        return url.protocol === "https:" && !url.username && !url.password;
    } catch {
        return false;
    }
}
const text = (value, max, required = false) =>
    typeof value === "string" &&
    [...value].length <= max &&
    (!required || value.trim().length > 0);
const date = (value) =>
    typeof value === "string" &&
    /^\d{4}-\d{2}-\d{2}$/.test(value) &&
    !isNaN(Date.parse(value)) &&
    new Date(value).toISOString().slice(0, 10) === value;
export function validateBrief(b, requirePhone = true) {
    const errors = {};
    if (!b || typeof b !== "object")
        return { name: "Informasi usaha tidak valid." };
    if (!text(b.name, 80, true))
        errors.name = "Isi nama usaha, maksimal 80 karakter.";
    if (!["product", "service"].includes(b.type))
        errors.type = "Pilih jenis usaha.";
    if (!text(b.description, 1500, true))
        errors.description = "Ceritakan usaha Anda, maksimal 1.500 karakter.";
    if (!text(b.audience, 200))
        errors.audience = "Sasaran pelanggan maksimal 200 karakter.";
    if (!["order", "consult"].includes(b.goal))
        errors.goal = "Pilih tujuan utama.";
    if (
        !text(b.whatsapp, 40) ||
        (requirePhone && !normalizePhone(b.whatsapp)) ||
        (b.whatsapp && !normalizePhone(b.whatsapp))
    )
        errors.whatsapp =
            "Isi nomor WhatsApp Indonesia yang valid, diawali 08 atau +62.";
    if (!["light", "dark"].includes(b.theme ?? "light"))
        errors.theme = "Pilih warna Terang atau Gelap.";
    if (!["warm", "clean", "bold"].includes(b.preset))
        errors.preset = "Pilih Editorial Hangat, Studio Profesional, atau Impact Modern.";
    if (!Array.isArray(b.items) || b.items.length > 8)
        errors.items = "Maksimal 8 produk atau layanan.";
    else {
        const ids = new Set();
        b.items.forEach((i, index) => {
            if (
                !i ||
                !text(i.id, 64, true) ||
                !/^[a-zA-Z0-9_-]+$/.test(i.id) ||
                ids.has(i.id)
            )
                errors[`items.${index}.id`] = "Identitas item tidak valid.";
            ids.add(i?.id);
            if (!text(i?.name, 80, true))
                errors[`items.${index}.name`] =
                    "Isi nama item, maksimal 80 karakter.";
            if (
                i?.price !== null &&
                (!Number.isInteger(i?.price) ||
                    i.price < 0 ||
                    i.price > 1000000000)
            )
                errors[`items.${index}.price`] =
                    "Harga berupa rupiah bulat, antara 0–1 miliar. Kosongkan jika belum pasti.";
            if (!text(i?.description, 180))
                errors[`items.${index}.description`] =
                    "Deskripsi item maksimal 180 karakter.";
        });
    }
    if (!b.po || typeof b.po.enabled !== "boolean")
        errors.po = "Informasi PO tidak valid.";
    else {
        if (!text(b.po.method, 200))
            errors["po.method"] = "Cara ambil/kirim maksimal 200 karakter.";
        if (!text(b.po.deadline, 10) || !text(b.po.fulfillment, 10))
            errors.po = "Tanggal tidak valid.";
        if (b.po.enabled) {
            if (!date(b.po.deadline))
                errors["po.deadline"] = "Isi batas pemesanan PO.";
            if (!date(b.po.fulfillment))
                errors["po.fulfillment"] = "Isi tanggal pemenuhan PO.";
            if (!text(b.po.method, 200, true))
                errors["po.method"] = "Jelaskan cara ambil atau kirim pesanan.";
            if (
                date(b.po.deadline) &&
                date(b.po.fulfillment) &&
                b.po.fulfillment < b.po.deadline
            )
                errors["po.fulfillment"] =
                    "Tanggal pemenuhan harus setelah atau sama dengan batas pemesanan.";
        }
    }
    for (const field of ["area", "hours"])
        if (!text(b[field], 200)) errors[field] = "Maksimal 200 karakter.";
    if (!Array.isArray(b.links) || b.links.length > 3)
        errors.links = "Maksimal tiga tautan tambahan.";
    else
        b.links.forEach((link, index) => {
            if (!text(link?.label, 60, true))
                errors[`links.${index}.label`] = "Isi label tautan.";
            if (!text(link?.url, 500, true) || !safeHttps(link.url))
                errors[`links.${index}.url`] =
                    "Gunakan URL HTTPS tanpa kredensial.";
        });
    return {...errors,...visualErrors(b)};
}
function exactKeys(value, keys) {
    return (
        value &&
        typeof value === "object" &&
        !Array.isArray(value) &&
        Object.keys(value).length === keys.length &&
        keys.every((k) => Object.hasOwn(value, k))
    );
}
export function validCopy(c, items) {
    const plain = (v, max, required = false) =>
        text(v, max, required) && !/[<>]/.test(v);
    return (
        exactKeys(c, ["schema_version", "hero", "about", "items"]) &&
        c.schema_version === 1 &&
        exactKeys(c.hero, ["headline", "description"]) &&
        plain(c.hero.headline, 90, true) &&
        plain(c.hero.description, 280, true) &&
        exactKeys(c.about, ["text"]) &&
        plain(c.about.text, 600) &&
        Array.isArray(c.items) &&
        c.items.length === items.length &&
        c.items.every((i) => exactKeys(i, ["id", "description"])) &&
        new Set(c.items.map((i) => i.id)).size === items.length &&
        c.items.every(
            (i) =>
                exactKeys(i, ["id", "description"]) &&
                items.some((item) => item.id === i.id) &&
                plain(i.description, 180),
        )
    );
}
// User-edited copy may contain angle brackets. It is always escaped by the renderer.
export function validEditableCopy(c) {
    return (
        exactKeys(c, ["hero", "about"]) &&
        exactKeys(c.hero, ["headline", "description"]) &&
        text(c.hero.headline, 90, true) &&
        text(c.hero.description, 280, true) &&
        exactKeys(c.about, ["text"]) &&
        text(c.about.text, 600)
    );
}
export function restoreEnvelope(raw, now = Date.now()) {
    let s;
    try {
        s = JSON.parse(raw);
    } catch {
        throw new Error(
            "Draft tersimpan rusak. Hapus draft untuk mulai ulang.",
        );
    }
    if (s?.schema_version !== SCHEMA_VERSION)
        throw new Error(
            "Format draft tidak kompatibel. Hapus draft untuk mulai ulang.",
        );
    const updated = Date.parse(s.updated_at);
    if (
        !Number.isFinite(updated) ||
        updated > now + 60000 ||
        now - updated > MAX_AGE
    )
        throw new Error(
            "Draft telah kedaluwarsa setelah 7 hari. Hapus draft untuk mulai ulang.",
        );
    // Migrate drafts created before the color choice existed.
    if (s.brief && s.brief.theme === undefined) s.brief.theme = "light";
    if (s.brief) {
        const defaults=emptyBrief();
        for(const key of ['visualVersion','palette','accent','density','radius','cta','media']) if(s.brief[key]===undefined)s.brief[key]=clone(defaults[key]);
        if(Object.keys(visualErrors(s.brief)).length)throw new Error('Pengaturan desain draft tidak valid. Hapus draft untuk mulai ulang.');
    }
    if (s.autoHeadline !== undefined && typeof s.autoHeadline !== "boolean")
        throw new Error("Pengaturan judul draft tidak valid.");
    // Incomplete briefs may be saved, but must never be rendered before full validation.
    if (
        !s.brief ||
        typeof s.brief !== "object" ||
        !Array.isArray(s.brief.items) ||
        s.brief.items.length > 8 ||
        !Array.isArray(s.brief.links) ||
        s.brief.links.length > 3 ||
        !s.brief.po ||
        !["warm", "clean", "bold"].includes(s.brief.preset) ||
        !["light", "dark"].includes(s.brief.theme)
    )
        throw new Error(
            "Draft tersimpan rusak. Hapus draft untuk mulai ulang.",
        );
    const limits = {
        name: 80,
        description: 1500,
        audience: 200,
        whatsapp: 40,
        area: 200,
        hours: 200,
    };
    if (
        Object.entries(limits).some(([k, max]) => !text(s.brief[k], max)) ||
        !["product", "service"].includes(s.brief.type) ||
        !["order", "consult"].includes(s.brief.goal) ||
        new Set(s.brief.items.map((i) => i?.id)).size !==
            s.brief.items.length ||
        s.brief.items.some(
            (i) =>
                !i ||
                !text(i.id, 64, true) ||
                !/^[a-zA-Z0-9_-]+$/.test(i.id) ||
                !text(i.name, 80) ||
                !text(i.description, 180),
        ) ||
        s.brief.links.some((l) => !l || !text(l.label, 60) || !text(l.url, 500))
    ) {
        throw new Error(
            "Draft tersimpan rusak. Hapus draft untuk mulai ulang.",
        );
    }
    const blank = emptyBrief();
    for (const key of Object.keys(blank)) {
        if (
            !Object.hasOwn(s.brief, key) ||
            typeof s.brief[key] !== typeof blank[key]
        )
            throw new Error(
                "Draft tersimpan rusak. Hapus draft untuk mulai ulang.",
            );
    }
    if (
        s.brief.items.some(
            (i) =>
                !i ||
                typeof i.id !== "string" ||
                typeof i.name !== "string" ||
                typeof i.description !== "string" ||
                (i.price !== null && typeof i.price !== "number"),
        ) ||
        s.brief.links.some(
            (l) =>
                !l || typeof l.url !== "string" || typeof l.label !== "string",
        ) ||
        typeof s.brief.po.enabled !== "boolean" ||
        ["deadline", "fulfillment", "method"].some(
            (k) => typeof s.brief.po[k] !== "string",
        )
    )
        throw new Error(
            "Draft tersimpan rusak. Hapus draft untuk mulai ulang.",
        );
    if (
        s.copy !== null &&
        (!validEditableCopy(s.copy) || !["ai", "template"].includes(s.source))
    )
        throw new Error(
            "Isi draft tersimpan tidak valid. Hapus draft untuk mulai ulang.",
        );
    // Rebuild only known fields; no arbitrary properties from storage enter Alpine state.
    return {
        brief: Object.fromEntries(
            Object.keys(blank).map((k) => [k, s.brief[k]]),
        ),
        copy: s.copy,
        source: s.source,
        autoHeadline: s.autoHeadline ?? s.copy?.hero.headline === s.brief.name,
        conversation: sanitizeConversation(s.conversation),
    };
}
export const rupiah = (value) =>
    `Rp${new Intl.NumberFormat("id-ID").format(value)}`;
export function orderMessage(brief, quantities = {}) {
    // Keep this function self-contained: it also runs inside the standalone export.
    const rupiah = (value) =>
        `Rp${new Intl.NumberFormat("id-ID").format(value)}`;
    if (brief.type === "service" || brief.goal === "consult") {
        const chosen = brief.items.filter((i) => Number(quantities[i.id]) > 0);
        return `Halo ${brief.name}, saya ingin berkonsultasi tentang ${chosen.length ? chosen.map((i) => i.name).join(", ") : "layanan Anda"}. Mohon informasi lebih lanjut.`;
    }
    const selected = brief.items
        .map((i) => ({ ...i, quantity: Number(quantities[i.id] || 0) }))
        .filter(
            (i) =>
                Number.isInteger(i.quantity) &&
                i.quantity > 0 &&
                i.quantity <= 99,
        );
    if (!selected.length) return "";
    const unknown = selected.some((i) => i.price === null);
    const priced = selected.filter((i) => i.price !== null);
    const subtotal = priced.reduce((sum, i) => sum + i.quantity * i.price, 0);
    return `Halo ${brief.name}, saya ingin memesan:\n${selected.map((i) => `- ${i.name}, ${i.quantity} x ${i.price === null ? "Harga dikonfirmasi penjual" : rupiah(i.price)}`).join("\n")}\n${priced.length ? `Subtotal ${unknown ? "item berharga" : "produk"}: ${rupiah(subtotal)}\n` : ""}${unknown ? "Harga item lainnya belum termasuk dan perlu dikonfirmasi.\n" : ""}${brief.po.enabled ? `PO: batas pesan ${brief.po.deadline}, pemenuhan ${brief.po.fulfillment}. ${brief.po.method}\n` : ""}Mohon konfirmasi ketersediaan dan biaya pengiriman.`;
}
export function whatsappUrl(brief, message) {
    const phone = normalizePhone(brief.whatsapp);
    return phone && message
        ? `https://wa.me/${phone}?text=${encodeURIComponent(message)}`
        : "";
}
export function filename(name) {
    return `${
        name
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, "-")
            .replace(/^-|-$/g, "")
            .slice(0, 60) || "website"
    }.html`;
}

// A safe visual preview may use labelled placeholders while the actual form is incomplete.
// It never upgrades those placeholders into a downloadable draft.
export function previewState(brief, copy) {
    const written = !!(
        brief.name.trim() ||
        brief.description.trim() ||
        brief.items.some((i) => i.name.trim())
    );
    if (!written && !copy) {
        const b = exampleBrief();
        b.preset = brief.preset;
        b.theme = brief.theme;
        return {
            brief: b,
            copy: {
                hero: {
                    headline: "Camilan untuk menemani sore Anda.",
                    description:
                        "Risol sayur dan pastel dari dapur rumahan. Dibuat berdasarkan pesanan, dengan pengambilan di area Depok.",
                },
                about: { text: "" },
            },
            example: true,
            incomplete: false,
        };
    }
    const b = clone(brief);
    const incomplete =
        !copy ||
        !!Object.keys(validateBrief(brief, false)).length ||
        !validEditableCopy(copy);
    b.name = b.name.trim() || "Nama usaha Anda";
    b.description =
        b.description.trim() ||
        "Tambahkan deskripsi usaha Anda untuk menampilkan penawaran di sini.";
    b.whatsapp = normalizePhone(b.whatsapp) ? b.whatsapp : "";
    b.items = b.items.map((i) => ({
        ...i,
        name:
            i.name.trim() ||
            (b.type === "service" ? "Nama layanan Anda" : "Nama produk Anda"),
        price:
            Number.isInteger(i.price) && i.price >= 0 && i.price <= 1000000000
                ? i.price
                : null,
    }));
    b.links = b.links.filter((l) => l.label.trim() && safeHttps(l.url));
    if (
        Object.keys(validateBrief(b, false)).some(
            (k) => k === "po" || k.startsWith("po."),
        )
    )
        b.po = { enabled: false, deadline: "", fulfillment: "", method: "" };
    const c = copy ? clone(copy) : templateCopy(b);
    c.hero.headline = c.hero.headline.trim() || b.name;
    c.hero.description =
        c.hero.description.trim() || b.description.slice(0, 280);
    return {
        brief: b,
        copy: { hero: c.hero, about: c.about },
        example: false,
        incomplete,
    };
}
