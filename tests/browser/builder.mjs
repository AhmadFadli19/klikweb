// Run against a local, migrated database populated with klikweb:refresh-content --apply.
// PLAYWRIGHT_MODULE can point to a temporary installation; no production dependency is needed.
import assert from "node:assert/strict";
import { mkdir, writeFile } from "node:fs/promises";
import { tmpdir } from "node:os";
import { join } from "node:path";
const { chromium } = await import(
    process.env.PLAYWRIGHT_MODULE || "playwright"
);
const base = process.env.BUILDER_BASE_URL || "http://127.0.0.1:8000";
const artifacts =
    process.env.ARTIFACT_DIR || join(tmpdir(), "klikweb-verification");
await mkdir(artifacts, { recursive: true });
const browser = await chromium.launch({
    headless: true,
    ...(process.env.BROWSER_BIN
        ? { executablePath: process.env.BROWSER_BIN }
        : {}),
});
const checks = [],
    errors = [];
const check = (name) => {
    checks.push(name);
    console.log("PASS", name);
};
const key = "klikweb.website-draft.v1";
const page = await browser.newPage({
    viewport: { width: 1440, height: 1000 },
    acceptDownloads: true,
});
page.setDefaultTimeout(10000);
page.on("pageerror", (e) => errors.push(e.message));
const screenshot = (name, fullPage = false) =>
    page.screenshot({
        path: join(artifacts, name + ".jpg"),
        type: "jpeg",
        quality: 75,
        fullPage,
    });
const noOverflow = async () =>
    assert.equal(
        await page.evaluate(
            () => document.documentElement.scrollWidth <= innerWidth,
        ),
        true,
    );
const state = () => page.evaluate(() => Alpine.$data(document.body));
async function startTemplate() {
    await page.goto(base + "/buat-website", { waitUntil: "networkidle" });
    await page.getByRole("button", { name: "Isi contoh", exact: true }).click();
    await page.getByLabel("WhatsApp bisnis").fill("081200000000");
    await page
        .getByRole("button", { name: "Buat draft template", exact: true })
        .click();
    await page.waitForFunction(() => Alpine.$data(document.body).ready);
    // Wait for the debounced state save to finish replacing the frame.
    await page.waitForTimeout(400);
}
try {
    for (const width of [360, 768, 1440]) {
        await page.setViewportSize({ width, height: 900 });
        const response = await page.goto(base + "/", {
            waitUntil: "networkidle",
        });
        assert.equal(response.status(), 200);
        await noOverflow();
        for (const image of await page.locator("img").all()) {
            await image.scrollIntoViewIfNeeded();
            await page.waitForFunction(
                (img) => img.complete && img.naturalWidth > 0,
                await image.elementHandle(),
            );
        }
        await page.evaluate(() =>
            window.scrollTo({ top: 0, behavior: "instant" }),
        );
        if (width === 360) {
            await page.getByRole("button", { name: /Menu/ }).click();
            await page
                .locator("#kw-mobile-menu")
                .getByRole("link", { name: "Portofolio", exact: true })
                .click();
            await page.locator("#kw-mobile-menu").waitFor({ state: "hidden" });
        }
        await screenshot(`home-${width}`, true);
        for (const path of [
            "/portfolios",
            "/portfolio/beskabean-cafe-roastery",
            "/buat-website",
        ]) {
            const r = await page.goto(base + path, {
                waitUntil: "networkidle",
            });
            assert.equal(r.status(), 200);
            await noOverflow();
            await screenshot(
                `${path.includes("buat-website") ? "builder-before" : path.includes("beskabean") ? "portfolio-detail" : "portfolio"}-${width}`,
            );
        }
        check(`home, portfolio, detail and builder at ${width}px`);
    }
    await page.setViewportSize({ width: 1440, height: 1000 });
    await startTemplate();
    let frame = page.frameLocator("iframe");
    await frame.getByLabel("Jumlah Risol sayur").fill("2");
    await frame
        .getByRole("button", { name: "Periksa pesan pesanan", exact: true })
        .click();
    await page.getByRole("dialog").waitFor();
    assert.match(
        await page.locator(".message-preview").innerText(),
        /Rp10.000/,
    );
    assert.match(
        await page
            .getByRole("link", { name: /Buka WhatsApp/ })
            .getAttribute("href"),
        /^https:\/\/wa.me\/6281200000000/,
    );
    await page.getByRole("button", { name: "Tutup", exact: true }).focus();
    await page.keyboard.press("Escape");
    await page.getByRole("dialog").waitFor({ state: "hidden" });
    check("template catalog, WhatsApp number/message and keyboard close");
    await page.getByRole("button", { name: /02 Produk atau layanan/ }).click();
    await page.getByLabel("Harga (Rp)", { exact: true }).first().fill("7000");
    await page.waitForTimeout(400);
    await frame.getByText("Rp7.000", { exact: true }).waitFor();
    const downloaded = page.waitForEvent("download");
    await page.getByRole("button", { name: /Unduh HTML/ }).click();
    const download = await downloaded;
    const exportPath = join(artifacts, "dapur-sore.html");
    await download.saveAs(exportPath);
    assert.equal(download.suggestedFilename(), "dapur-sore.html");
    await screenshot("builder-after-1440");
    await page.reload({ waitUntil: "networkidle" });
    assert.equal(
        await page.getByLabel("Nama usaha").inputValue(),
        "Dapur Sore",
    );
    const offline = await browser.newContext({
        offline: true,
        viewport: { width: 360, height: 800 },
    });
    const exported = await offline.newPage();
    exported.on("pageerror", (e) => errors.push("export: " + e.message));
    await exported.goto("file://" + exportPath);
    await exported.getByLabel("Jumlah Risol sayur").fill("2");
    await exported
        .getByRole("button", { name: "Periksa pesan pesanan" })
        .click();
    assert.match(
        await exported.locator("#order-message").innerText(),
        /Rp14.000/,
    );
    assert.equal(
        await exported.evaluate(
            () => document.documentElement.scrollWidth <= innerWidth,
        ),
        true,
    );
    await exported.screenshot({
        path: join(artifacts, "export-mobile.jpg"),
        fullPage: true,
        type: "jpeg",
        quality: 75,
    });
    await offline.close();
    check(
        "edited prices update preview/export; draft restore; file:// works offline",
    );
    for (const width of [360, 768, 1440]) {
        await page.setViewportSize({ width, height: 900 });
        if (width === 360) {
            await page.getByRole("tab", { name: "Lihat preview" }).click();
            await page.getByRole("button", { name: "HP", exact: true }).click();
            assert.ok(
                (await page.locator("iframe").boundingBox()).width <= 360,
            );
        }
        await noOverflow();
        await screenshot(`builder-after-${width}`);
        check(`generated draft at ${width}px`);
    }
    await page.setViewportSize({ width: 1440, height: 1000 });
    await page.getByRole("button", { name: /01 Ceritakan/ }).click();
    await page.getByLabel(/Jenis usaha/).selectOption("service");
    await page
        .getByRole("button", { name: "Buat draft template", exact: true })
        .click();
    await page.waitForTimeout(400);
    frame = page.frameLocator("iframe");
    assert.equal(await frame.locator("[data-quantity]").count(), 0);
    assert.equal(await frame.locator("body.clean").count(), 1);
    await frame
        .getByRole("button", { name: "Konsultasikan layanan ini" })
        .first()
        .click();
    await page.getByRole("dialog").waitFor();
    assert.match(
        await page.locator(".message-preview").innerText(),
        /berkonsultasi/,
    );
    await page.getByRole("button", { name: "Tutup", exact: true }).focus();
    await page.keyboard.press("Escape");
    check("Rapi service preset and consultation without a shopping cart");
    await page.getByRole("button", { name: /03 Cara pesan/ }).click();
    await page.getByLabel("Usaha saya menerima pre-order").check();
    await page
        .getByRole("button", { name: "Buat draft template", exact: true })
        .click();
    assert.equal(
        await page.locator("#field-po\\.deadline").getAttribute("aria-invalid"),
        "true",
    );
    check("missing PO dates prevent draft creation");
    await page
        .getByRole("button", { name: "Hapus Draft", exact: true })
        .click();
    await page.waitForTimeout(400);
    assert.equal(
        await page.evaluate((k) => localStorage.getItem(k), key),
        null,
    );
    await page.evaluate((k) => localStorage.setItem(k, "{broken"), key);
    await page.reload({ waitUntil: "networkidle" });
    assert.match(
        await page.locator(".draft-storage").innerText(),
        /rusak|kompatibel/,
    );
    await page
        .getByRole("button", { name: "Hapus Draft", exact: true })
        .click();
    check("delete draft and corrupted storage recovery");
    // Browser-level AI responses are fixtures. Backend provider integration is tested with Http::fake.
    await startTemplate();
    await page.evaluate(() => {
        const d = Alpine.$data(document.body);
        d.options.aiAvailable = true;
    });
    await page.route("**/api/website-drafts", async (route) => {
        const b = route.request().postDataJSON();
        await route.fulfill({
            json: {
                source: "ai",
                copy: {
                    schema_version: 1,
                    hero: {
                        headline: "Draft AI fixture untuk uji",
                        description: "Deskripsi fixture pengujian.",
                    },
                    about: { text: "" },
                    items: b.items.map((i) => ({
                        id: i.id,
                        description: i.description,
                    })),
                },
            },
        });
    });
    await page.getByRole("button", { name: /Susun ulang dengan AI/ }).click();
    await page
        .getByText("Draft AI siap. Periksa isi sebelum mengunduh.")
        .waitFor();
    assert.equal(
        await page.evaluate(() => Alpine.$data(document.body).source),
        "ai",
    );
    await page.unroute("**/api/website-drafts");
    await page.route("**/api/website-drafts", (route) =>
        route.fulfill({
            status: 504,
            json: { message: "Fixture: layanan tidak merespons tepat waktu." },
        }),
    );
    await page.getByRole("button", { name: /Susun ulang dengan AI/ }).click();
    await page
        .getByText("Fixture: layanan tidak merespons tepat waktu.")
        .waitFor();
    assert.equal(
        await page.getByLabel("Nama usaha").inputValue(),
        "Dapur Sore",
    );
    assert.equal(
        await page.evaluate(
            () => Alpine.$data(document.body).copy.hero.headline,
        ),
        "Draft AI fixture untuk uji",
    );
    check("mock AI success and timeout preserve the previous draft");
    await page.unroute("**/api/website-drafts");
    // User HTML must remain text in the production bundle and independent file.
    await page.getByRole("button", { name: /01 Ceritakan/ }).click();
    await page
        .getByLabel("Nama usaha")
        .fill("</script><script>globalThis.pwned=1</script>");
    await page
        .getByRole("button", { name: "Buat draft template", exact: true })
        .click();
    await page.waitForTimeout(400);
    assert.equal(
        await page.frameLocator("iframe").locator("script").count(),
        2,
    );
    assert.equal(
        await page
            .frameLocator("iframe")
            .locator("body")
            .evaluate(() => globalThis.pwned),
        undefined,
    );
    const xssDownload = page.waitForEvent("download");
    await page.getByRole("button", { name: /Unduh HTML/ }).click();
    const xssFile = await xssDownload;
    const xssPath = join(artifacts, "escaped.html");
    await xssFile.saveAs(xssPath);
    const xssPage = await browser.newPage();
    xssPage.on("pageerror", (e) => errors.push("xss: " + e.message));
    await xssPage.goto("file://" + xssPath);
    assert.equal(await xssPage.evaluate(() => globalThis.pwned), undefined);
    await xssPage.close();
    check("script terminators remain inert in preview and exported HTML");
    const blocked = await browser.newContext();
    await blocked.addInitScript(() => {
        Object.defineProperty(window, "localStorage", {
            get() {
                throw new DOMException("Denied", "SecurityError");
            },
        });
    });
    const blockedPage = await blocked.newPage();
    blockedPage.on("pageerror", (e) => errors.push("storage: " + e.message));
    await blockedPage.goto(base + "/buat-website");
    await blockedPage
        .getByRole("button", { name: "Isi contoh", exact: true })
        .click();
    await blockedPage.getByLabel("WhatsApp bisnis").fill("081200000000");
    await blockedPage
        .getByRole("button", { name: "Buat draft template", exact: true })
        .click();
    await blockedPage.waitForTimeout(400);
    assert.match(
        await blockedPage.locator(".draft-storage").innerText(),
        /belum tersimpan/,
    );
    assert.equal(
        await blockedPage
            .getByRole("button", { name: /Unduh HTML/ })
            .isEnabled(),
        true,
    );
    await blocked.close();
    check("builder remains usable when localStorage is denied");
    assert.deepEqual(errors, []);
    check("no JavaScript console exceptions");
    await writeFile(
        join(artifacts, "results.json"),
        JSON.stringify({ checks, errors }, null, 2),
    );
    console.log("Artifacts:", artifacts);
} catch (error) {
    console.error("Browser errors:", errors);
    await screenshot("failure", true);
    throw error;
} finally {
    await browser.close();
}
