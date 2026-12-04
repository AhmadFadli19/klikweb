import assert from "node:assert/strict";
import { mkdir, writeFile } from "node:fs/promises";
import { join } from "node:path";
import { tmpdir } from "node:os";
const { chromium } = await import(
    process.env.PLAYWRIGHT_MODULE || "playwright"
);
const browser = await chromium.launch({
    headless: true,
    ...(process.env.BROWSER_BIN
        ? { executablePath: process.env.BROWSER_BIN }
        : {}),
});
const page = await browser.newPage({
    viewport: { width: 1440, height: 1000 },
    acceptDownloads: true,
});
page.setDefaultTimeout(10000);
const artifacts =
    process.env.ARTIFACT_DIR || join(tmpdir(), "klikweb-personalization");
await mkdir(artifacts, { recursive: true });
const errors = [],
    checks = [];
page.on("pageerror", (e) => errors.push(e.message));
const pass = (name) => {
    checks.push(name);
    console.log("PASS", name);
};
const base = process.env.BUILDER_BASE_URL || "http://127.0.0.1:8000";
const frame = () => page.frameLocator("iframe");
const heading = async (name) => {
    await frame().getByRole("heading", { name, exact: true }).first().waitFor();
};
const panel = async (number) => {
    const b = page.getByRole("button", { name: new RegExp(`^0${number} `) });
    if ((await b.getAttribute("aria-expanded")) !== "true") await b.click();
};
try {
    await page.goto(base + "/buat-website", { waitUntil: "networkidle" });
    await page.getByLabel("Nama usaha").fill("PT Sinar Jaya");
    await heading("PT Sinar Jaya");
    assert.match(await frame().locator(".brand").innerText(), /PT Sinar Jaya/);
    assert.equal(await frame().locator(".footer").innerText(), "PT Sinar Jaya");
    assert.equal(
        await page.getByRole("button", { name: /Unduh HTML/ }).isEnabled(),
        false,
    );
    pass(
        "typed business name updates brand, headline and footer before generation",
    );
    await panel(4);
    const palettes = {
        warm: { light: "rgb(250, 247, 240)", dark: "rgb(28, 33, 27)" },
        clean: { light: "rgb(255, 255, 255)", dark: "rgb(17, 29, 39)" },
    };
    for (const preset of ["warm", "clean"])
        for (const theme of ["light", "dark"]) {
            await page.locator(`input[name=preset][value=${preset}]`).check();
            await page.locator(`input[name=theme][value=${theme}]`).check();
            await page.waitForTimeout(250);
            const colors = await frame()
                .locator("body")
                .evaluate((body) => {
                    const luminance = (rgb) => {
                        const v = rgb
                            .match(/[\d.]+/g)
                            .slice(0, 3)
                            .map((n) => Number(n) / 255)
                            .map((n) =>
                                n <= 0.04045
                                    ? n / 12.92
                                    : ((n + 0.055) / 1.055) ** 2.4,
                            );
                        return v[0] * 0.2126 + v[1] * 0.7152 + v[2] * 0.0722;
                    };
                    const contrast = (a, b) => {
                        const [x, y] = [luminance(a), luminance(b)].sort(
                            (a, b) => b - a,
                        );
                        return (x + 0.05) / (y + 0.05);
                    };
                    const bg = getComputedStyle(body).backgroundColor;
                    const button = getComputedStyle(
                        document.querySelector(".hero .button"),
                    );
                    const muted = getComputedStyle(
                        document.querySelector(".hero p"),
                    ).color;
                    return {
                        bg,
                        textRatio: contrast(getComputedStyle(body).color, bg),
                        mutedRatio: contrast(muted, bg),
                        buttonRatio: contrast(
                            button.color,
                            button.backgroundColor,
                        ),
                    };
                });
            assert.equal(colors.bg, palettes[preset][theme]);
            assert.ok(
                colors.textRatio >= 4.5 &&
                    colors.mutedRatio >= 4.5 &&
                    colors.buttonRatio >= 4.5,
                JSON.stringify(colors),
            );
        }
    pass(
        "four layout/theme combinations visibly change the palette with WCAG text contrast",
    );
    await page.getByRole("button", { name: "Isi contoh", exact: true }).click();
    await page.getByLabel("WhatsApp bisnis").fill("081200000000");
    await page
        .getByRole("button", { name: "Buat draft template", exact: true })
        .click();
    await panel(1);
    await page.getByLabel("Nama usaha").fill("Kedai Senja");
    await heading("Kedai Senja");
    await panel(4);
    await page.getByLabel("Judul pembuka").fill("Camilan untuk setiap hari.");
    await heading("Camilan untuk setiap hari.");
    await panel(1);
    await page.getByLabel("Nama usaha").fill("Kedai Baru");
    await page.waitForTimeout(250);
    await heading("Camilan untuk setiap hari.");
    await panel(4);
    await page.getByLabel("Judul otomatis").check();
    await heading("Kedai Baru");
    await page.locator("input[name=theme][value=dark]").check();
    await page.waitForTimeout(250);
    const downloaded = page.waitForEvent("download");
    await page.getByRole("button", { name: /Unduh HTML/ }).click();
    const d = await downloaded;
    const exportPath = join(artifacts, "dark.html");
    await d.saveAs(exportPath);
    const offline = await browser.newContext({
        offline: true,
        viewport: { width: 360, height: 800 },
    });
    const exported = await offline.newPage();
    await exported.goto("file://" + exportPath);
    assert.equal(
        await exported
            .locator("body")
            .evaluate((e) => getComputedStyle(e).backgroundColor),
        "rgb(28, 33, 27)",
    );
    assert.equal(await exported.locator("h1").innerText(), "Kedai Baru");
    await offline.close();
    await page.reload({ waitUntil: "networkidle" });
    assert.equal(
        await page.evaluate(() => Alpine.$data(document.body).brief.theme),
        "dark",
    );
    assert.equal(
        await page.evaluate(() => Alpine.$data(document.body).autoHeadline),
        true,
    );
    pass(
        "automatic title, manual override, persisted color and offline dark HTML",
    );
    const md =
        "# PRD\nNama usaha: Sinar Akuntansi\nJenis usaha: jasa\nWarna tampilan: gelap\nDesain: rapi\nWhatsApp bisnis: 081200000000\n## Deskripsi usaha\nPembukuan untuk usaha kecil.\n## Produk / layanan\n| Nama | Harga | Deskripsi |\n| --- | --- | --- |\n| Pembukuan bulanan | 150.000 | Pencatatan bulanan. |\n## Lokasi\nDepok\n";
    await page.locator(".document-import>summary").click();
    await page
        .locator("#brief-file")
        .setInputFiles({
            name: "rencana.md",
            mimeType: "text/markdown",
            buffer: Buffer.from(md),
        });
    await page.waitForFunction(value=>document.getElementById('brief-document').value===value, md);
    assert.equal(await page.getByLabel("Isi dokumen lengkap").inputValue(), md);
    await page
        .getByRole("button", { name: "Baca bagian berlabel", exact: true })
        .click();
    await page
        .getByRole("region", { name: "Tinjau informasi dokumen" })
        .waitFor();
    assert.equal(
        await page.getByLabel("Nama usaha").inputValue(),
        "Kedai Baru",
    );
    assert.match(
        await page.locator(".document-review").innerText(),
        /Sinar Akuntansi|150.000/,
    );
    await page
        .getByRole("button", { name: "Terapkan ke formulir", exact: true })
        .click();
    assert.equal(
        await page.getByLabel("Nama usaha").inputValue(),
        "Sinar Akuntansi",
    );
    await page
        .getByRole("button", { name: "Buat draft template", exact: true })
        .click();
    await heading("Sinar Akuntansi");
    assert.equal(await frame().locator("body.clean.dark").count(), 1);
    await page.screenshot({
        path: join(artifacts, "import-dark-desktop.jpg"),
        type: "jpeg",
        quality: 80,
    });
    pass("complete Markdown upload is reviewed before replacing form fields");
    // Test provider-independent UI using explicit mock fixtures, not a live AI call.
    const document =
        "# PRD Sinar Akuntansi\nPembukuan bulanan Rp150.000\n" +
        "Detail informasi. ".repeat(200) +
        "AKHIR-DOKUMEN";
    await page.getByLabel("Isi dokumen lengkap").fill(document);
    await page.evaluate(
        () => (Alpine.$data(document.body).options.aiAvailable = true),
    );
    await page.route("**/api/website-briefs/import", async (route) => {
        assert.equal(route.request().postDataJSON().document, document);
        await route.fulfill({
            json: {
                source: "ai",
                brief: {
                    name: "Sinar Akuntansi",
                    description: "Pembukuan untuk usaha kecil.",
                    type: "service",
                    preset: "clean",
                    theme: "dark",
                    items: [
                        {
                            name: "Pembukuan bulanan",
                            price: 150000,
                            description: "Pencatatan bulanan.",
                        },
                    ],
                },
            },
        });
    });
    await page
        .getByRole("button", { name: "Baca dengan AI", exact: true })
        .click();
    await page
        .getByText("Hasil pembacaan AI — periksa dengan dokumen asli.", {
            exact: true,
        })
        .waitFor();
    assert.equal(
        await page.getByLabel("Isi dokumen lengkap").inputValue(),
        document,
    );
    await page.unroute("**/api/website-briefs/import");
    await page.route("**/api/website-briefs/import", (route) =>
        route.fulfill({
            status: 504,
            json: { message: "Fixture: gagal membaca dokumen." },
        }),
    );
    await page
        .getByRole("button", { name: "Baca dengan AI", exact: true })
        .click();
    await page.getByText("Fixture: gagal membaca dokumen.").waitFor();
    assert.equal(
        await page.getByLabel("Isi dokumen lengkap").inputValue(),
        document,
    );
    assert.equal(
        await page.getByLabel("Nama usaha").inputValue(),
        "Sinar Akuntansi",
    );
    pass(
        "AI mock receives the full document; failure preserves document and form",
    );
    await page.getByLabel("Isi dokumen lengkap").fill("x".repeat(20001));
    await page
        .getByRole("button", { name: "Baca bagian berlabel", exact: true })
        .click();
    assert.match(
        await page.locator(".document-feedback").innerText(),
        /tidak dipotong/,
    );
    assert.equal(
        (await page.getByLabel("Isi dokumen lengkap").inputValue()).length,
        20001,
    );
    await page.setViewportSize({ width: 360, height: 900 });
    assert.equal(
        await page.evaluate(
            () => document.documentElement.scrollWidth <= innerWidth,
        ),
        true,
    );
    await page.screenshot({
        path: join(artifacts, "import-mobile.jpg"),
        type: "jpeg",
        quality: 80,
    });
    await page.getByRole("tab", { name: "Lihat preview" }).click();
    await page.screenshot({
        path: join(artifacts, "dark-mobile.jpg"),
        type: "jpeg",
        quality: 80,
    });
    assert.deepEqual(errors, []);
    pass(
        "oversized documents are rejected intact, mobile layout has no overflow or script errors",
    );
    await writeFile(
        join(artifacts, "personalization-results.json"),
        JSON.stringify({ checks, errors }, null, 2),
    );
    console.log("Artifacts:", artifacts);
} catch (error) {
    console.error("Browser errors:", errors);
    await page.screenshot({
        path: join(artifacts, "failure.png"),
        fullPage: true,
    });
    throw error;
} finally {
    await browser.close();
}
