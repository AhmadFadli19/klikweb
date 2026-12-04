import test from 'node:test';
import assert from 'node:assert/strict';
import {palettes,contrast,designColors,visualErrors} from '../../resources/js/builder/visuals.js';
import {exampleBrief,templateCopy,restoreEnvelope} from '../../resources/js/builder/data.js';
import {renderLanding} from '../../resources/js/builder/renderer.js';
import {localRevision,revisions} from '../../resources/js/builder/revisions.js';
import {readDirectDocument,makeImmediateDraft} from '../../resources/js/builder/direct.js';
const copyFor=brief=>{const {hero,about}=templateCopy(brief);return {hero,about};};
const png='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII=';
test('all curated palettes and custom accents keep readable text and buttons in both modes',()=>{
    for(const palette of palettes)for(const theme of ['light','dark'])for(const accent of ['', '#ffffff','#000000','#777777','#ffff00']){
        const colors=designColors({palette:palette.id,theme,accent});
        assert.ok(contrast(colors.ink,colors.page)>=4.5);
        assert.ok(contrast(colors.muted,colors.page)>=4.5);
        assert.ok(contrast(colors.accent,colors.onAccent)>=4.5);
        assert.ok(contrast(colors.accentHover,colors.onAccent)>=4.5);
        assert.ok(contrast(colors.eyebrow,colors.page)>=4.5);
        assert.ok(contrast(colors.focus,colors.page)>=3);
    }
});
test('three templates export uploaded logo, favicon and hero without external assets or duplicated runtime media',()=>{
    for(const preset of ['warm','clean','bold']){
        const b={...exampleBrief(),preset,palette:'rose',media:{logo:png,hero:png,heroAlt:'Foto "usaha" & produk'},radius:'square',density:'compact',cta:'Lihat pilihan kami'};
        const html=renderLanding(b,copyFor(b));
        assert.match(html,new RegExp(`<body class="${preset}`));
        assert.match(html,/img-src data:/);assert.match(html,/<link rel="icon" href="data:image\/png/);
        assert.match(html,/class="brand-logo"/);assert.match(html,/class="design-photo"/);
        assert.match(html,/alt="Foto &quot;usaha&quot; &amp; produk"/);
        assert.match(html,/--radius:2px;--space:40px/);assert.match(html,/Lihat pilihan kami/);
        const runtime=html.match(/<script type="application\/json"[^>]*>([\s\S]*?)<\/script>/)?.[1];
        assert.ok(runtime);assert.equal(runtime.includes('data:image'),false);
        assert.doesNotMatch(html,/<(?:img|link)[^>]+(?:src|href)="https?:/);
    }
    const b=exampleBrief();delete b.visualVersion;
    assert.doesNotMatch(renderLanding(b,copyFor(b)),/design-hero-copy/);
});
test('designer input rejects executable images, invalid colors and unsupported parameters',()=>{
    assert.deepEqual(visualErrors(exampleBrief()),{});
    for(const media of [{logo:'data:image/svg+xml;base64,PHN2Zz4='},{hero:'https://example.com/a.jpg'},{hero:'data:image/png;base64,'+'A'.repeat(700000)},{script:'alert(1)'}])assert.ok(visualErrors({...exampleBrief(),media}).media);
    assert.ok(visualErrors({...exampleBrief(),accent:'red;background:url(x)'}).accent);
    assert.ok(visualErrors({...exampleBrief(),density:'unlimited'}).density);
});
test('chat design revisions and draft restore preserve uploaded images and facts',()=>{
    const b={...exampleBrief(),media:{logo:png,hero:png,heroAlt:'Foto usaha'}};const copy=copyFor(b);
    for(const [message,field,value] of [['Ganti palet jadi forest','palette','forest'],['Ubah warna utama jadi #777777','accent','#777777'],['Ganti template jadi impact','preset','bold']]){
        const result=localRevision(message,b,copy);assert.equal(result.brief[field],value);assert.deepEqual(result.brief.items,b.items);assert.deepEqual(result.brief.media,b.media);
    }
    const state={brief:b,copy,refreshPreview(){},say(){},save(){},revision:1};
    const fromAI=structuredClone(b);delete fromAI.media;
    revisions.applyChatRevision.call(state,{brief:fromAI,copy,reply:'Selesai',changes:[]});
    assert.deepEqual(state.brief.media,b.media);
    const restored=restoreEnvelope(JSON.stringify({schema_version:1,updated_at:new Date().toISOString(),brief:b,copy,source:"template"}));
    assert.deepEqual(restored.brief.media,b.media);
});
test('a Markdown brief can select explicit design parameters without a model request',()=>{
    const document='# Nama usaha\nStudio Uji\n## Deskripsi usaha\nJasa desain untuk bisnis kecil.\n## Jenis usaha\nJasa\n## Desain\nImpact Modern\n## Palet warna\nForest\n## Warna utama\n#24564A\n## Jarak elemen\nRingkas\n## Sudut elemen\nTegas\n## Teks tombol utama\nKenali studio kami';
    const parsed=readDirectDocument(document);const {brief}=makeImmediateDraft(parsed.patch,parsed.hints);
    assert.equal(brief.preset,'bold');assert.equal(brief.palette,'forest');assert.equal(brief.accent,'#24564A');
    assert.equal(brief.density,'compact');assert.equal(brief.radius,'square');assert.equal(brief.cta,'Kenali studio kami');
});
