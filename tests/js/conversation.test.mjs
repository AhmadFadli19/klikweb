import test from 'node:test';
import assert from 'node:assert/strict';
import { validateBrief } from '../../resources/js/builder/data.js';
import { makeImmediateDraft, readDirectDocument } from '../../resources/js/builder/direct.js';
import { renderLanding } from '../../resources/js/builder/renderer.js';
import { speechInput } from '../../resources/js/builder/speech.js';

test('a direct draft does not require contact or invent products', () => {
    const result = makeImmediateDraft({name:'Studio Uji', description:'Jasa desain.'});
    assert.equal(result.brief.whatsapp, '');
    assert.deepEqual(result.brief.items, []);
    assert.deepEqual(validateBrief(result.brief, false), {});
    assert.match(renderLanding(result.brief, result.copy), /#catalog, a\[href="#catalog"\]/);
    assert.equal(makeImmediateDraft({description:'Usaha baru.'}).brief.name, 'Usaha Kamu');
});

test('numbered bakery brief preserves product prices, unit, package and relative PO as prose', () => {
    const raw = '# Brief\n## 1. Profil usaha\n- **Nama usaha:** Bakery Uji\n- **Tagline:** Roti untuk harimu.\n\nBakery Uji adalah bakery rumahan.\n\n## 4. Katalog produk\n### 1. Cookies\n- **Harga:** Rp55.000 per kotak\n- **Isi:** 4 buah cookies\n- **Deskripsi:** Cookies cokelat.\n### 2. Custom Hampers\n- **Harga:** Hubungi kami untuk harga.\n- **Deskripsi:** Sesuai kebutuhan.\n## 5. Sistem pemesanan\n- **Batas pemesanan PO:** Sebelum 17.00 WIB, H-1.\n- **Pesanan khusus:** Konfirmasi H-3.\n';
    const local = readDirectDocument(raw);
    const result = makeImmediateDraft(local.patch, local.hints);
    assert.equal(result.brief.name,'Bakery Uji');
    assert.deepEqual(result.brief.items.map(item=>item.price), [55000,null]);
    assert.match(result.brief.items[0].description,/4 buah cookies/);
    assert.match(result.brief.items[0].description,/per kotak/);
    assert.equal(result.copy.hero.headline,'Roti untuk harimu.');
    assert.equal(result.brief.po.enabled,false);
    assert.match(result.copy.about.text,/H-1/);
    assert.match(result.copy.about.text,/H-3/);
});

test('dictation is editable text, keeps existing text, never sends, and releases microphone', () => {
    let session, text, state;
    class Recognition {
        constructor() { session = this; }
        start() {}
        abort() { this.aborted = true; }
    }
    const speech = speechInput({result: value => text = value, state: value => state = value, error: assert.fail}, Recognition);
    speech.start('Aku punya usaha');
    assert.equal(state, true);
    session.onresult({results:[[{transcript:'kue rumahan'}]]});
    assert.equal(text, 'Aku punya usaha kue rumahan');
    speech.stop();
    assert.equal(session.aborted, true);
    assert.equal(state, false);
    session.onresult({results:[[{transcript:'hasil terlambat'}]]});
    assert.equal(text, 'Aku punya usaha kue rumahan');
});

test('dictation has a clear unsupported-browser and permission-denied fallback', () => {
    let error, session;
    const callbacks = {error: value => error = value, state() {}, result() { assert.fail('Should not produce text'); }};
    speechInput(callbacks, null).start();
    assert.match(error, /belum tersedia/);
    class Recognition { constructor() { session = this; } start() {} abort() {} }
    speechInput(callbacks, Recognition).start();
    session.onerror({error:'not-allowed'});
    assert.match(error, /Izin mikrofon/);
});
