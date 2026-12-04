import {
    clone,
    emptyBrief,
    exampleBrief,
    filename,
    newItem,
    previewState,
    orderMessage,
    restoreEnvelope,
    safeHttps,
    STORAGE_KEY,
    templateCopy,
    validCopy,
    validEditableCopy,
    validateBrief,
    whatsappUrl,
} from "./data.js";
import {
    checkDocument,
    readDocumentFile,
    readLabelledDocument,
    prepareImport,
    documentLabels,
} from "./document.js";
import { renderLanding } from "./renderer.js";
import { conversation } from './conversation.js';
import { publishing } from './publishing.js';
import { revisions, sanitizeConversation } from './revisions.js';
import {designer} from './designer.js';
export default function websiteBuilder() {
    return {
        ...conversation,
        ...publishing,
        ...revisions,
        ...designer,
        brief: emptyBrief(),
        copy: null,
        autoHeadline: true,
        livePreview: false,
        displayBrief: null,
        source: "",
        tab: "edit",
        device: "desktop",
        section: 1,
        busy: false,
        documentName: "",
        documentText: "",
        importBusy: false,
        importStatus: "",
        importResult: null,
        importSource: "",
        importNotices: [],
        errors: {},
        status: "",
        storageStatus: "Draft akan disimpan di perangkat ini.",
        restoreBlocked: false,
        previewHtml: "",
        previewError: "",
        orderOpen: false,
        message: "",
        orderUrl: "",
        externalUrl: "",
        init() {
            this.options = JSON.parse(this.$el.dataset.options);
            try {
                const saved = localStorage.getItem(STORAGE_KEY);
                if (saved) {
                    try {
                        const restored = restoreEnvelope(saved);
                        this.brief = restored.brief;
                        this.copy = restored.copy;
                        this.source = restored.source;
                        this.autoHeadline = restored.autoHeadline;
                        this.conversationMessages = restored.conversation;
                        this.storageStatus =
                            "Draft dipulihkan dari perangkat ini.";
                    } catch (error) {
                        this.restoreBlocked = true;
                        this.storageStatus = error.message;
                    }
                }
            } catch {
                this.storageStatus =
                    "Penyimpanan browser tidak tersedia. Draft hanya ada selama halaman ini terbuka.";
            }
            this.refreshPreview();
            this.$watch("brief.name", (value) => {
                if (
                    this.autoHeadline &&
                    this.copy &&
                    this.copy.hero.headline !== value
                )
                    this.copy.hero.headline = value;
            });
            this.$watch("autoHeadline", () => {
                if (this.autoHeadline && this.copy)
                    this.copy.hero.headline = this.brief.name;
                this.changed();
            });
            this.$watch("brief", () => this.changed());
            this.$watch("copy", () => this.changed());
            this.onMessage = (event) => {
                if (
                    event.source !== this.$refs.preview?.contentWindow ||
                    !event.data ||
                    this.previewError
                )
                    return;
                const brief = this.ready ? this.brief : this.displayBrief;
                if (event.data.type === 'klikweb:contact' && this.ready) {
                    this.message=`Halo ${brief.name}, saya ingin menanyakan informasi lebih lanjut mengenai usaha Anda.`;
                    this.orderUrl=whatsappUrl(brief,this.message);
                    this.externalUrl='';
                    if(this.orderUrl)this.openOrder();
                } else if (event.data.type === "klikweb:order") {
                    const quantities = {};
                    for (const item of brief.items) {
                        const q = event.data.quantities?.[item.id];
                        quantities[item.id] =
                            Number.isInteger(q) && q >= 0 && q <= 99 ? q : 0;
                    }
                    this.message = orderMessage(brief, quantities);
                    if (!this.message) {
                        this.status =
                            "Pilih jumlah minimal satu item di preview.";
                        return;
                    }
                    this.orderUrl = this.ready
                        ? whatsappUrl(brief, this.message)
                        : "";
                    this.externalUrl = "";
                    this.openOrder();
                } else if (
                    event.data.type === "klikweb:link" &&
                    this.ready &&
                    Number.isInteger(event.data.index)
                ) {
                    const link = brief.links[event.data.index];
                    if (link && safeHttps(link.url)) {
                        this.externalUrl = link.url;
                        this.message = `Buka tautan ${link.label}?`;
                        this.orderUrl = "";
                        this.openOrder();
                    }
                }
            };
            window.addEventListener("message", this.onMessage);
            this.conversationInit();
            this.publishingInit();
        },
        destroy() {
            this.dictation?.stop();
            window.removeEventListener("message", this.onMessage);
            clearTimeout(this.saveTimer);
        },
        changed() {
            clearTimeout(this.saveTimer);
            this.saveTimer = setTimeout(() => {
                this.refreshPreview();
                this.save();
            }, 120);
        },
        save() {
            if (this.restoreBlocked) return;
            try {
                localStorage.setItem(
                    STORAGE_KEY,
                    JSON.stringify({
                        schema_version: 1,
                        updated_at: new Date().toISOString(),
                        brief: this.brief,
                        copy: this.copy,
                        source: this.source,
                        autoHeadline: this.autoHeadline,
                        conversation: sanitizeConversation(this.conversationMessages),
                    }),
                );
                this.storageStatus =
                    "Draft disimpan di perangkat ini · berlaku 7 hari.";
            } catch {
                this.storageStatus =
                    "Draft belum tersimpan: penyimpanan browser tidak tersedia atau penuh. Tetap bisa digunakan selama halaman ini terbuka.";
            }
        },
        refreshPreview() {
            try {
                const display = previewState(this.brief, this.copy);
                this.displayBrief = display.brief;
                this.livePreview = !display.example;
                this.previewHtml = renderLanding(display.brief, display.copy, {
                    preview: true,
                    example: display.example,
                    incomplete: display.incomplete,
                });
                this.previewError = "";
            } catch {
                this.previewError =
                    "Lengkapi atau perbaiki informasi untuk memperbarui preview. Isi Anda tetap tersimpan.";
                this.previewHtml = "";
            }
        },
        error(key) {
            return this.errors[key]?.[0] || "";
        },
        validate() {
            this.errors = Object.fromEntries(
                Object.entries(validateBrief(this.brief, false)).map(([k, v]) => [
                    k,
                    [v],
                ]),
            );
            if (Object.keys(this.errors).length) {
                this.status = "Ada informasi yang perlu diperbaiki.";
                this.tab = "edit";
                this.section = 0;
                this.$nextTick(() =>
                    this.$el.querySelector('[aria-invalid="true"]')?.focus(),
                );
                return false;
            }
            return true;
        },
        loadExample() {
            this.autoHeadline = true;
            this.brief = exampleBrief();
            this.copy = null;
            this.source = "";
            this.errors = {};
            this.section = 1;
            this.status =
                "Contoh usaha fiktif telah diisi. Masukkan nomor WhatsApp bisnis Anda sebelum membuat draft.";
            this.refreshPreview();
            this.save();
        },
        invalidateImport() {
            this.importResult = null;
            this.importStatus = "";
        },
        async selectDocument(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.invalidateImport();
            try {
                const text = await readDocumentFile(file);
                this.documentText = text;
                this.documentName = file.name;
                this.importStatus =
                    "Dokumen dibaca lengkap di perangkat ini. Pilih cara membaca informasinya.";
            } catch (error) {
                this.importStatus = error.message;
            }
            event.target.value = "";
        },
        stageImport(raw, source, notices = []) {
            const prepared = prepareImport(raw);
            if (!Object.keys(prepared.patch).length) {
                this.importResult = null;
                this.importStatus =
                    notices.join(" ") ||
                    "Belum ada informasi yang dapat diterapkan. Periksa label pada dokumen.";
                return;
            }
            this.importResult = prepared.patch;
            this.importSource = source;
            this.importNotices = [...notices, ...prepared.notices];
            this.importStatus =
                "Informasi siap ditinjau. Formulir Anda belum berubah.";
        },
        readLocalDocument() {
            this.importResult = null;
            try {
                const result = readLabelledDocument(this.documentText);
                this.stageImport(result.patch, "local", result.notices);
            } catch (error) {
                this.importStatus = error.message;
            }
        },
        async readAiDocument() {
            if (this.importBusy || this.busy) return;
            try {
                checkDocument(this.documentText);
            } catch (error) {
                this.importStatus = error.message;
                return;
            }
            this.importBusy = true;
            this.importResult = null;
            this.importStatus = "Membaca seluruh dokumen…";
            try {
                const response = await fetch(this.options.importEndpoint, {
                    method: "POST",
                    credentials: "same-origin",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                        "X-CSRF-TOKEN": this.options.csrf,
                    },
                    body: JSON.stringify({ document: this.documentText }),
                    signal: AbortSignal.timeout(75000),
                });
                const data = await response.json();
                if (!response.ok)
                    throw new Error(
                        data.message ||
                            "Dokumen belum dapat dibaca. Formulir Anda tetap ada.",
                    );
                this.stageImport(data.brief, "ai", [
                    ...(Array.isArray(data.notices) ? data.notices.filter(notice => typeof notice === 'string') : []),
                    "Periksa nama, nomor, harga, dan jadwal dengan dokumen asli. Builder mendukung maksimal 8 item dan 3 tautan.",
                ]);
            } catch (error) {
                this.importStatus =
                    error.name === "TimeoutError"
                        ? "Pembacaan melewati batas waktu. Dokumen dan formulir tetap ada; coba lagi."
                        : error.message;
            } finally {
                this.importBusy = false;
            }
        },
        applyDocument() {
            if (!this.importResult) return;
            const patch = clone(this.importResult);
            if (patch.type && !patch.goal)
                patch.goal = patch.type === "service" ? "consult" : "order";
            Object.assign(this.brief, patch);
            this.copy = null;
            this.source = "";
            this.autoHeadline = true;
            this.errors = {};
            this.section = 0;
            this.tab = "edit";
            this.status =
                "Informasi dokumen diterapkan. Periksa kolom yang belum lengkap, lalu buat draft.";
            this.discardImport();
            this.refreshPreview();
            this.save();
        },
        discardImport() {
            this.importResult = null;
            this.importStatus = "";
            this.importNotices = [];
            this.documentText = "";
            this.documentName = "";
        },
        get importFields() {
            const enumLabels = {
                product: "Produk",
                service: "Jasa",
                order: "Pesan lewat WhatsApp",
                consult: "Konsultasi lewat WhatsApp",
                warm: "Hangat",
                clean: "Rapi",
                light: "Terang",
                dark: "Gelap",
            };
            return Object.entries(this.importResult || {}).map(
                ([key, value]) => ({
                    key,
                    label: documentLabels[key],
                    value:
                        key === "items"
                            ? value
                                  .map(
                                      (i) =>
                                          `${i.name} — ${i.price === null ? "Harga belum diketahui" : "Rp" + i.price.toLocaleString("id-ID")}${i.description ? " · " + i.description : ""}`,
                                  )
                                  .join("\n")
                            : key === "links"
                              ? value
                                    .map((l) => `${l.label}: ${l.url}`)
                                    .join("\n")
                              : key === "po"
                                ? `Batas pesan: ${value.deadline || "Belum diisi"}\nPemenuhan: ${value.fulfillment || "Belum diisi"}\n${value.method}`
                                : enumLabels[value] || value,
                }),
            );
        },
        changeType() {
            this.brief.goal =
                this.brief.type === "service" ? "consult" : "order";
            this.brief.preset =
                this.brief.type === "service" ? "clean" : "warm";
        },
        addItem() {
            if (this.brief.items.length < 8) this.brief.items.push(newItem());
        },
        removeItem(index) {
            if (this.brief.items.length > 1) this.brief.items.splice(index, 1);
        },
        moveItem(index, offset) {
            const target = index + offset;
            if (target >= 0 && target < this.brief.items.length) {
                const [item] = this.brief.items.splice(index, 1);
                this.brief.items.splice(target, 0, item);
            }
        },
        async generate() {
            if (this.busy || this.mediaBusy || !this.validate()) return;
            this.busy = true;
            this.status = "Sedang menyusun teks draft…";
            const submitted = clone(this.brief);
            const {media, ...textBrief} = submitted;
            try {
                const response = await fetch(this.options.endpoint, {
                    method: "POST",
                    credentials: "same-origin",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                        "X-CSRF-TOKEN": this.options.csrf,
                    },
                    body: JSON.stringify(textBrief),
                    signal: AbortSignal.timeout(75000),
                });
                let data;
                try {
                    data = await response.json();
                } catch {
                    throw new Error(
                        response.status === 419
                            ? "Sesi halaman berakhir. Muat ulang halaman; draft tersimpan dapat dipulihkan."
                            : "Layanan belum dapat membuat draft. Silakan coba lagi.",
                    );
                }
                if (!response.ok) {
                    if (data.errors) {
                        this.errors = data.errors;
                        this.section = 0;
                        this.tab = "edit";
                    }
                    throw new Error(
                        data.message || "Draft belum dapat dibuat. Coba lagi.",
                    );
                }
                if (!validCopy(data.copy, submitted.items))
                    throw new Error(
                        "Hasil AI tidak sesuai format. Draft sebelumnya tetap ada.",
                    );
                this.brief = submitted;
                const descriptions = new Map(
                    data.copy.items.map((i) => [i.id, i.description]),
                );
                this.brief.items.forEach((i) => {
                    i.description = descriptions.get(i.id);
                });
                this.autoHeadline = false;
                this.source = "ai";
                this.copy = { hero: data.copy.hero, about: data.copy.about };
                this.status = "Draft AI siap. Periksa isi sebelum mengunduh.";
                this.tab = "preview";
                this.section = 4;
                this.refreshPreview();
                this.save();
            } catch (error) {
                this.status =
                    error.name === "TimeoutError"
                        ? "Layanan AI tidak merespons tepat waktu. Coba lagi; isi Anda tetap ada."
                        : error.message;
            } finally {
                this.busy = false;
            }
        },
        createTemplate() {
            if (this.busy || !this.validate()) return;
            const c = templateCopy(this.brief);
            this.autoHeadline = true;
            this.source = "template";
            this.copy = { hero: c.hero, about: c.about };
            this.status = "Draft template siap — tanpa generasi AI.";
            this.tab = "preview";
            this.section = 4;
            this.refreshPreview();
            this.save();
        },
        download() {
            if (
                !this.copy ||
                !this.validate() ||
                !validEditableCopy(this.copy)
            ) {
                this.status =
                    "Periksa informasi dan teks draft sebelum mengunduh.";
                return;
            }
            try {
                const html = renderLanding(clone(this.brief), clone(this.copy));
                const url = URL.createObjectURL(
                    new Blob([html], { type: "text/html;charset=utf-8" }),
                );
                const link = document.createElement("a");
                link.href = url;
                link.download = filename(this.brief.name);
                document.body.append(link);
                link.click();
                link.remove();
                setTimeout(() => URL.revokeObjectURL(url), 10000);
                this.status =
                    "File HTML diunduh. Buka file di browser untuk melihat hasilnya. Website belum dipublikasikan online.";
            } catch {
                this.status =
                    "Unduhan belum berhasil. Draft tetap ada; silakan coba lagi.";
            }
        },
        erase() {
            if (!this.detachPublication()) return;
            this.resetConversation();
            clearTimeout(this.saveTimer);
            this.autoHeadline = true;
            this.brief = emptyBrief();
            this.copy = null;
            this.source = "";
            this.errors = {};
            this.section = 1;
            this.tab = "edit";
            this.orderOpen = false;
            this.discardImport();
            this.restoreBlocked = true; // Avoid immediately saving an empty draft through watchers.
            this.$nextTick(() => {
                clearTimeout(this.saveTimer);
                try {
                    localStorage.removeItem(STORAGE_KEY);
                    this.restoreBlocked = false;
                    this.storageStatus =
                        "Draft telah dihapus dari perangkat ini.";
                } catch {
                    this.storageStatus =
                        "Draft di layar dihapus, tetapi browser menolak penghapusan penyimpanan. Hapus data situs melalui pengaturan browser.";
                }
                this.refreshPreview();
            });
            this.status = "Mulai lagi dengan informasi usaha Anda.";
        },
        openOrder() {
            this.returnFocus = document.activeElement;
            this.resumePreview = this.previewOpen;
            if (this.resumePreview) this.closePreview();
            this.orderOpen = true;
            this.$nextTick(() => this.$refs.closeOrder.focus());
        },
        closeOrder() {
            this.orderOpen = false;
            if (this.resumePreview) { this.resumePreview=false; this.openPreview(); }
            else this.returnFocus?.focus();
        },
        trapDialog(event) {
            const all = [
                ...this.$refs.dialog.querySelectorAll("button,a[href]"),
            ].filter((el) => el.offsetParent !== null);
            const first = all[0],
                last = all.at(-1);
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },
        get consultationUrl() {
            const url = new URL(
                this.options.consultation,
                window.location.href,
            );
            if (url.hostname === "wa.me" && this.brief.name.trim()) {
                const text = `Halo KlikWeb, saya ingin dibantu mengembangkan website.\nUsaha: ${this.brief.name}\nTentang: ${this.brief.description.slice(0, 700)}\nProduk/layanan: ${this.brief.items
                    .map((i) => i.name)
                    .filter(Boolean)
                    .join(", ")}\nSaya sudah menyusun brief di Buat Website.`;
                url.searchParams.set("text", text);
            }
            return url.href;
        },
        get ready() {
            return (
                !this.mediaBusy &&
                !!this.copy &&
                !Object.keys(validateBrief(this.brief, false)).length &&
                validEditableCopy(this.copy)
            );
        },
    };
}
