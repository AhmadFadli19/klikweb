import {
    normalizePhone,
    orderMessage,
    rupiah,
    validateBrief,
    validEditableCopy,
} from "./data.js";
import {applyVisualDesign} from './template-visuals.js';
export const escapeHtml = (value) =>
    String(value ?? "").replace(
        /[&<>"']/g,
        (c) =>
            ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;",
            })[c],
    );
export const jsonForHtml = (value) =>
    JSON.stringify(value).replace(
        /[<>&\u2028\u2029]/g,
        (c) => `\\u${c.charCodeAt(0).toString(16).padStart(4, "0")}`,
    );
const styles = `
body{--page:#faf7f0;--ink:#2f3328;--muted:#53594b;--accent:#3e5138;--accent-hover:#2f422a;--on-accent:#fff;--eyebrow:#53634a;--line:#d8d6cb;--control-line:#aaa99c;--surface:#efeee5;--soft:#eeece3;--focus:#2563eb;color-scheme:light}
body.clean{--page:#fff;--ink:#142633;--muted:#475b66;--accent:#194d5b;--accent-hover:#103b47;--eyebrow:#245b68;--line:#d5dfe3;--control-line:#8b9fa8;--surface:#edf3f5;--soft:#e7eff2}
body.dark{--page:#1c211b;--ink:#f4f0e6;--muted:#c0c7b7;--accent:#c1d4a8;--accent-hover:#d4e4bf;--on-accent:#1c211b;--eyebrow:#bdcda9;--line:#4b5745;--control-line:#77876d;--surface:#293126;--soft:#35402f;--focus:#9fc5ff;color-scheme:dark}
body.clean.dark{--page:#111d27;--ink:#eef4f8;--muted:#bdccd5;--accent:#91d2df;--accent-hover:#b0e1e9;--on-accent:#102630;--eyebrow:#a7dbe6;--line:#425562;--control-line:#708b9c;--surface:#1d303e;--soft:#2a4152}

*{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:24px}body{margin:0;background:var(--page);color:var(--ink);font:16px/1.65 system-ui,-apple-system,sans-serif;overflow-wrap:anywhere}a{color:inherit}button,input{font:inherit}button,a,input{touch-action:manipulation}button,a{min-height:44px}button{cursor:pointer}a:focus-visible,button:focus-visible,input:focus-visible{outline:3px solid var(--focus);outline-offset:4px}h1,h2,h3,p{margin:0}h1,h2{font-family:Georgia,serif;font-weight:500;line-height:1.08;letter-spacing:-.035em}h1{font-size:clamp(38px,6vw,76px);max-width:850px}h2{font-size:clamp(30px,4vw,46px)}h3{font-size:20px;line-height:1.3}.wrap{max-width:1100px;margin:auto;padding:0 28px}.header{display:flex;align-items:center;justify-content:space-between;gap:24px;min-height:96px;border-bottom:1px solid var(--line)}.brand{font-weight:750;text-decoration:none;font-size:21px;display:flex;align-items:center;gap:12px}.initial{width:40px;height:40px;background:var(--accent);color:var(--on-accent);display:grid;place-items:center;border-radius:50%;font-family:Georgia,serif}.nav{display:flex;gap:24px;align-items:center}.nav a{text-decoration:none;display:flex;align-items:center}.hero{padding:88px 0 72px;position:relative}.eyebrow{text-transform:uppercase;font:700 12px/1.4 system-ui,sans-serif;letter-spacing:.16em;color:var(--eyebrow);margin-bottom:24px}.hero p{max-width:630px;font-size:18px;margin:28px 0;color:var(--muted)}.button{display:inline-flex;align-items:center;justify-content:center;gap:12px;padding:12px 24px;background:var(--accent);color:var(--on-accent);border:1px solid transparent;border-radius:6px;text-decoration:none;font-weight:650}.button:hover{background:var(--accent-hover)}.button:disabled{opacity:.55;cursor:default}.quiet{background:transparent;border-color:var(--line);color:var(--ink)}.quiet:hover{background:var(--soft)}.section{padding:56px 0;border-top:1px solid var(--line)}.section-head{display:flex;justify-content:space-between;align-items:end;gap:24px;margin-bottom:30px}.section-head p{max-width:320px;color:var(--muted)}.items{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 40px}.item{display:grid;grid-template-columns:1fr auto;align-content:start;gap:12px 20px;padding:28px 0;border-top:1px solid var(--line)}.item p{color:var(--muted);font-size:15px;margin-top:8px}.price{font-weight:700;white-space:nowrap}.quantity{grid-column:1/-1;display:flex;align-items:center;gap:12px;font-size:14px}.quantity input{width:76px;min-height:44px;border:1px solid var(--control-line);border-radius:4px;padding:8px;background:transparent;color:inherit}.order{margin-top:24px;padding:24px;background:var(--surface);border-radius:8px}.order p{font-size:14px;color:var(--muted);margin-bottom:16px}.prose{max-width:740px;white-space:pre-line;margin-top:24px}.details{display:grid;grid-template-columns:1fr 1fr;gap:40px}.details p{margin-top:14px;white-space:pre-line}.links{display:flex;flex-wrap:wrap;gap:16px;margin-top:20px}.footer{border-top:1px solid var(--line);margin-top:24px;padding:28px 0;font-size:14px;color:var(--muted)}.clean{background:var(--page);color:var(--ink)}.clean h1,.clean h2{font-family:system-ui,sans-serif;font-weight:750;letter-spacing:-.045em}.clean .hero{display:grid;grid-template-columns:1.7fr 1fr;gap:48px;align-items:end;padding:80px 0}.clean .hero p{font-size:17px;margin:0 0 24px}.clean .hero .eyebrow{color:var(--eyebrow)}.clean .initial,.clean .button{background:var(--accent);border-radius:2px}.clean .button:hover{background:var(--accent-hover)}.clean .items{grid-template-columns:1fr;gap:0}.clean .item{grid-template-columns:1fr auto;padding:30px 0}.clean .item p{max-width:680px}.clean .section-head{align-items:start}.clean .order{background:var(--surface);border-radius:2px}.clean .header,.clean .section,.clean .item,.clean .footer{border-color:var(--line)}.clean .quiet{background:var(--page);color:var(--accent);border-color:var(--accent)}.clean .quiet:hover{background:var(--soft);color:var(--ink)}.clean .eyebrow{color:var(--eyebrow)}.note{font-size:14px;padding:12px 28px;text-align:center;background:var(--surface);color:var(--muted)}.clean .note{background:var(--surface)}#order-message{white-space:pre-wrap;font-size:14px;line-height:1.7;margin:16px 0;max-width:100%}.hidden{display:none!important}@media(max-width:600px){.wrap{padding:0 22px}.header{min-height:80px;gap:16px;flex-wrap:wrap;padding-top:16px;padding-bottom:12px}.brand{font-size:18px}.nav{gap:18px;font-size:14px}.hero,.clean .hero{display:block;padding:52px 0 44px}.clean .hero p{margin-top:24px}.hero p{font-size:16px}.items,.details{grid-template-columns:1fr}.section{padding:36px 0}.section-head{display:block}.section-head p{margin-top:16px}.item{gap:12px}.price{white-space:normal;font-size:14px}.order{padding:20px}.button{width:100%}.nav a{min-height:36px}.details{gap:28px}}@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*{animation:none!important;transition:none!important}}
`;
function landingRuntime(helpers) {
    const { normalizePhone, orderMessage } = helpers;
    const state = JSON.parse(
        document.getElementById("website-data").textContent,
    );
    const { brief, preview, example } = state;
    const quantities = {};
    document.querySelectorAll("[data-quantity]").forEach((input) =>
        input.addEventListener("input", () => {
            const n = Number(input.value);
            quantities[input.dataset.quantity] = Number.isInteger(n)
                ? Math.min(99, Math.max(0, n))
                : 0;
            input.value = quantities[input.dataset.quantity];
            document.getElementById("order-message").textContent = "";
            document.getElementById("send-order").classList.add("hidden");
        }),
    );
    document.querySelectorAll("[data-service]").forEach((button) =>
        button.addEventListener("click", () => {
            Object.keys(quantities).forEach((k) => delete quantities[k]);
            quantities[button.dataset.service] = 1;
            showMessage();
        }),
    );
    function showMessage() {
        const message = orderMessage(brief, quantities);
        const output = document.getElementById("order-message");
        output.textContent =
            message || "Pilih jumlah minimal satu item terlebih dahulu.";
        if (preview) {
            parent.postMessage({ type: "klikweb:order", quantities }, "*");
        } else if (message && !example) {
            const link = document.getElementById("send-order");
            link.href = `https://wa.me/${normalizePhone(brief.whatsapp)}?text=${encodeURIComponent(message)}`;
            link.classList.remove("hidden");
        }
        if (!preview)
            document
                .getElementById("order")
                .scrollIntoView({ behavior: "auto", block: "center" });
    }
    document
        .getElementById("prepare-order")
        ?.addEventListener("click", showMessage);
    document.querySelectorAll("[data-external]").forEach((link) =>
        link.addEventListener("click", (event) => {
            if (preview) {
                event.preventDefault();
                parent.postMessage(
                    {
                        type: "klikweb:link",
                        index: Number(link.dataset.external),
                    },
                    "*",
                );
            }
        }),
    );
}
export function renderLanding(brief, copy, options = {}) {
    const html = renderLandingDocument(brief, copy, options);
    const noItems = brief.items.length === 0;
    const noPhone = !normalizePhone(brief.whatsapp);
    const noContact = noPhone && !brief.area && !brief.hours && !brief.links.length;
    const optionalStyles = [
        noItems ? '#catalog, a[href="#catalog"] { display:none !important }' : '',
        noPhone ? '.order, .quantity, #contact .details > div:last-child { display:none !important }' : '',
        noContact ? '#contact, a[href="#contact"] { display:none !important }' : '',
    ].join('\n');
    return applyVisualDesign(html.replace('</style>', `${optionalStyles}</style>`),brief,copy,escapeHtml,options);
}

function renderLandingDocument(
    brief,
    copy,
    { preview = false, example = false, incomplete = false } = {},
) {
    if (
        Object.keys(validateBrief(brief, false))
            .length ||
        !validEditableCopy(copy)
    )
        throw new Error(
            "Lengkapi informasi dan periksa teks sebelum membuka hasil.",
        );
    const e = escapeHtml;
    const service = brief.type === "service" || brief.goal === "consult";
    const label = service ? "Layanan" : "Menu & produk";
    const dateLabel = (value) =>
        new Intl.DateTimeFormat("id-ID", {
            dateStyle: "long",
            timeZone: "UTC",
        }).format(new Date(`${value}T00:00:00Z`));
    const items = brief.items
        .map(
            (item, index) =>
                `<article class="item"><div><p class="eyebrow">${String(index + 1).padStart(2, "0")}</p><h3>${e(item.name)}</h3>${item.description ? `<p>${e(item.description)}</p>` : ""}</div><span class="price">${item.price === null ? "Harga dikonfirmasi" : e(rupiah(item.price))}</span>${service ? `<div class="quantity"><button class="button quiet" data-service="${e(item.id)}">Konsultasikan layanan ini</button></div>` : `<label class="quantity">Jumlah ${e(item.name)}<input type="number" min="0" max="99" step="1" value="0" data-quantity="${e(item.id)}"></label>`}</article>`,
        )
        .join("");
    const {media, ...runtimeBrief} = brief;
    const state = jsonForHtml({ brief: runtimeBrief, preview, example });
    const runtime = `(${landingRuntime.toString()})({orderMessage:${orderMessage.toString()},normalizePhone:${normalizePhone.toString()}});`;
    return `<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="${e(copy.hero.description)}"><meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'unsafe-inline'; script-src 'unsafe-inline'; base-uri 'none'; form-action 'none'"><title>${e(brief.name)}</title><style>${styles}</style></head><body class="${brief.preset === "clean" ? "clean" : "warm"}${brief.theme === "dark" ? " dark" : ""}">${example ? '<div class="note">Contoh usaha fiktif · nomor kontak belum diisi</div>' : preview && incomplete ? '<div class="note">Pratinjau sementara · lengkapi informasi sebelum membuat draft</div>' : ""}<div class="wrap"><header class="header"><a class="brand" href="#home"><span class="initial" aria-hidden="true">${e([...brief.name][0]?.toUpperCase())}</span>${e(brief.name)}</a><nav class="nav" aria-label="Navigasi utama"><a href="#catalog">${label}</a><a href="#contact">Kontak</a></nav></header><main id="home"><section class="hero"><div><div class="eyebrow">${e(brief.name)}${brief.area ? ` / ${e(brief.area)}` : ""}</div><h1>${e(copy.hero.headline)}</h1></div><div><p>${e(copy.hero.description)}</p><a class="button" href="#catalog">${service ? "Temukan layanan Anda" : "Lihat menu & pesan"} <span aria-hidden="true">↗</span></a></div></section>${copy.about.text ? `<section class="section"><p class="eyebrow">Tentang kami</p><h2>Kenali ${e(brief.name)}.</h2><p class="prose">${e(copy.about.text)}</p></section>` : ""}<section class="section" id="catalog"><div class="section-head"><div><p class="eyebrow">${service ? "Yang dapat kami bantu" : "Pilihan untuk Anda"}</p><h2>${label}.</h2></div><p>${service ? "Pilih layanan untuk memulai percakapan mengenai kebutuhan Anda." : "Pilih jumlah, periksa rincian, lalu lanjutkan percakapan di WhatsApp."}</p></div><div class="items">${items}</div><div class="order" id="order"><h3>${service ? "Mulai dengan percakapan." : "Pesan sesuai kebutuhan Anda."}</h3><p>${service ? "Diskusikan ruang lingkup, jadwal, dan biaya bersama kami." : "Ketersediaan dan biaya pengiriman dikonfirmasi penjual."}</p><button class="button" id="prepare-order">${service ? "Siapkan pesan konsultasi" : "Periksa pesan pesanan"}</button><p id="order-message" role="status"></p><a class="button hidden" id="send-order" target="_blank" rel="noopener noreferrer">Buka WhatsApp</a><p>Membuka WhatsApp belum mengirim pesan. Anda dapat memeriksa dan mengirimnya sendiri.</p></div></section>${brief.po.enabled ? `<section class="section"><p class="eyebrow">Pemesanan PO</p><h2>Catat jadwalnya.</h2><div class="details"><p>Batas pemesanan<br><strong>${e(dateLabel(brief.po.deadline))}</strong></p><p>Tanggal pemenuhan<br><strong>${e(dateLabel(brief.po.fulfillment))}</strong></p></div><p class="prose">${e(brief.po.method)}</p></section>` : ""}<section class="section" id="contact"><p class="eyebrow">Tetap terhubung</p><h2>Mari bicara.</h2><div class="details"><div>${brief.area ? `<p>Lokasi / area layanan<br><strong>${e(brief.area)}</strong></p>` : ""}${brief.hours ? `<p>Jam operasional<br><strong>${e(brief.hours)}</strong></p>` : ""}</div><div><p>WhatsApp<br><strong>${e(brief.whatsapp || "Isi nomor Anda di editor")}</strong></p><a class="button quiet" href="#order">Siapkan pesan</a></div></div>${brief.links.length ? `<div class="links">${brief.links.map((l, i) => `<a href="${e(l.url)}" data-external="${i}" target="_blank" rel="noopener noreferrer">${e(l.label)} ↗</a>`).join("")}</div>` : ""}</section></main><footer class="footer">${e(brief.name)}</footer></div><script type="application/json" id="website-data">${state}</script><script>${runtime}</script></body></html>`;
}
