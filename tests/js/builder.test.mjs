import test from "node:test";
import assert from "node:assert/strict";
import {
    exampleBrief,
    templateCopy,
    normalizePhone,
    validateBrief,
    validCopy,
    restoreEnvelope,
    MAX_AGE,
    orderMessage,
    whatsappUrl,
    filename,
} from "../../resources/js/builder/data.js";
import {
    renderLanding,
    jsonForHtml,
} from "../../resources/js/builder/renderer.js";
const brief = () => ({ ...exampleBrief(), whatsapp: "081200000000" });
const copy = (b) => {
    const c = templateCopy(b);
    return { hero: c.hero, about: c.about };
};
test("phone normalization and dangerous input", () => {
    assert.equal(normalizePhone("0812-0000-0000"), "6281200000000");
    assert.equal(normalizePhone("+62 812 0000 0000"), "6281200000000");
    assert.equal(normalizePhone("0812<script>00000000"), "");
});
test("PO validation and integer rupiah", () => {
    const b = brief();
    b.po.enabled = true;
    b.items[0].price = 1.5;
    const e = validateBrief(b);
    assert.ok(e["po.deadline"]);
    assert.ok(e["po.fulfillment"]);
    assert.ok(e["items.0.price"]);
    b.po = {
        enabled: true,
        deadline: "2026-12-05",
        fulfillment: "2026-12-06",
        method: "Ambil sendiri",
    };
    b.items[0].price = 0;
    assert.deepEqual(validateBrief(b), {});
    b.po.deadline = "2026-02-31";
    assert.ok(validateBrief(b)["po.deadline"]);
});
test("response mapping uses stable IDs and rejects duplicates, extras and HTML", () => {
    const b = brief(),
        c = templateCopy(b);
    c.items.reverse();
    assert.ok(validCopy(c, b.items));
    c.items[1].id = c.items[0].id;
    assert.equal(validCopy(c, b.items), false);
    c.items = templateCopy(b).items;
    c.hero.price = 1;
    assert.equal(validCopy(c, b.items), false);
    delete c.hero.price;
    c.hero.headline = "<b>Hi</b>";
    assert.equal(validCopy(c, b.items), false);
});
test("partial prices produce an explicit subtotal and unknown price", () => {
    const b = brief();
    b.items[1].price = null;
    const message = orderMessage(b, { "item-risol": 2, "item-pastel": 1 });
    assert.match(message, /Subtotal item berharga: Rp10.000/);
    assert.match(message, /Harga dikonfirmasi penjual/);
    assert.match(message, /belum termasuk/);
    assert.match(message, /biaya pengiriman/);
    assert.match(
        whatsappUrl(b, message),
        /^https:\/\/wa.me\/6281200000000\?text=/,
    );
    assert.equal(orderMessage(b, {}), "");
    assert.equal(orderMessage(b, { "item-risol": 100 }), "");
});
test("service consultations do not use product quantities", () => {
    const b = brief();
    b.type = "service";
    b.goal = "consult";
    const message = orderMessage(b, { "item-risol": 1 });
    assert.match(message, /berkonsultasi tentang Risol sayur/);
    assert.doesNotMatch(message, /Subtotal|x Rp/);
    const html = renderLanding(b, copy(b));
    assert.doesNotMatch(html, /data-quantity="/);
    assert.match(html, /data-service="item-risol"/);
});
test("user text and script terminators are escaped in independent HTML", () => {
    const b = brief();
    b.name = "</script><script>globalThis.pwned=1</script>";
    b.items[0].description = "<img src=x onerror=alert(1)>";
    const html = renderLanding(b, copy(b));
    assert.match(html, /&lt;\/script&gt;/);
    assert.doesNotMatch(html, /<script>globalThis.pwned/);
    assert.doesNotMatch(html, /<img src=x/);
    assert.doesNotMatch(jsonForHtml(b), /<\/script>/);
    assert.doesNotMatch(html, /https:\/\/cdn|GEMINI_API_KEY|website-drafts/);
});
test("preview sandbox uses separate shell and export follows edited prices", () => {
    const b = brief();
    b.items[0].price = 7000;
    const html = renderLanding(b, copy(b), { preview: true });
    assert.match(html, /Rp7.000/);
    assert.match(html, /postMessage/);
    assert.match(html, /<style>/);
    assert.match(html, /Content-Security-Policy/);
});
test("restore rejects corrupt, expired and incompatible state", () => {
    const b = brief(),
        state = {
            schema_version: 1,
            updated_at: new Date().toISOString(),
            brief: b,
            copy: copy(b),
            source: "template",
        };
    assert.deepEqual(restoreEnvelope(JSON.stringify(state)).brief, b);
    assert.throws(() => restoreEnvelope("{broken"));
    assert.throws(() =>
        restoreEnvelope(JSON.stringify({ ...state, schema_version: 2 })),
    );
    assert.throws(() =>
        restoreEnvelope(
            JSON.stringify({
                ...state,
                updated_at: new Date(Date.now() - MAX_AGE - 1000).toISOString(),
            }),
        ),
    );
    assert.throws(() =>
        restoreEnvelope(
            JSON.stringify({ ...state, brief: { ...b, items: null } }),
        ),
    );
    assert.throws(() =>
        restoreEnvelope(
            JSON.stringify({ ...state, copy: { ...state.copy, script: "x" } }),
        ),
    );
});
test("filename is sanitized and links reject unsafe protocols", () => {
    assert.equal(filename("../../evil<script>"), "evil-script.html");
    const b = brief();
    b.links = [{ label: "X", url: "javascript:alert(1)" }];
    assert.ok(validateBrief(b)["links.0.url"]);
    assert.throws(() => renderLanding(b, copy(b)));
});

test("live name preview uses placeholders without inventing products or enabling export", async () => {
    const { emptyBrief, previewState } =
        await import("../../resources/js/builder/data.js");
    const b = emptyBrief();
    b.name = "PT Sinar Jaya";
    b.theme = "dark";
    b.preset = "clean";
    const display = previewState(b, null);
    assert.equal(display.copy.hero.headline, "PT Sinar Jaya");
    assert.equal(display.example, false);
    assert.equal(display.incomplete, true);
    assert.equal(display.brief.items[0].name, "Nama produk Anda");
    const html = renderLanding(display.brief, display.copy, {
        preview: true,
        incomplete: true,
    });
    assert.match(html, /class="clean dark"/);
    assert.match(html, /Pratinjau sementara/);
    assert.doesNotMatch(html, /Risol|Dapur Sore/);
    assert.throws(() => renderLanding(b, display.copy));
});
test("all palette/layout combinations export the selected theme and reject arbitrary values", () => {
    for (const preset of ["warm", "clean"])
        for (const theme of ["light", "dark"]) {
            const b = brief();
            b.preset = preset;
            b.theme = theme;
            const html = renderLanding(b, copy(b));
            assert.ok(
                html.includes(
                    `class="${preset}${theme === "dark" ? " dark" : ""}"`,
                ),
            );
        }
    const b = brief();
    b.theme = "javascript:bad";
    assert.ok(validateBrief(b).theme);
    assert.throws(() => renderLanding(b, copy(b)));
});
test("older drafts migrate to light and infer automatic template headlines", () => {
    const b = brief();
    delete b.theme;
    const restored = restoreEnvelope(
        JSON.stringify({
            schema_version: 1,
            updated_at: new Date().toISOString(),
            brief: b,
            copy: copy(b),
            source: "template",
        }),
    );
    assert.equal(restored.brief.theme, "light");
    assert.equal(restored.autoHeadline, true);
});
