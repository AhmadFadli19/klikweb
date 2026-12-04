import test from 'node:test';
import assert from 'node:assert/strict';
import { emptyBrief, exampleBrief } from '../../resources/js/builder/data.js';
import { missingQuestion } from '../../resources/js/builder/conversation.js';
import { speechInput } from '../../resources/js/builder/speech.js';

test('conversation asks for one missing fact at a time without inventing items or contact', () => {
    const brief = emptyBrief();
    assert.equal(missingQuestion(brief).field, 'name');
    brief.name = 'Usaha Baru';
    assert.equal(missingQuestion(brief).field, 'description');
    brief.description = 'Jasa merapikan taman.';
    assert.equal(missingQuestion(brief).field, 'items');
    const ready = exampleBrief();
    assert.equal(missingQuestion(ready).field, 'whatsapp');
    ready.whatsapp = '081200000000';
    assert.equal(missingQuestion(ready), null);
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
