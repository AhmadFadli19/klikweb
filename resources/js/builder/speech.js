// Speech recognition is owned by the browser. Audio never goes to KlikWeb's backend.
export function speechInput(callbacks, Recognition = globalThis.SpeechRecognition || globalThis.webkitSpeechRecognition) {
    let recognition = null;
    let active = false;
    return {
        start(initial = '') {
            if (!Recognition) {
                callbacks.error('Dikte belum tersedia di browser ini. Kamu tetap bisa mengetik atau melampirkan MD. Coba Chrome dengan izin mikrofon.');
                return;
            }
            if (active) return;
            try {
                const session = new Recognition();
                recognition = session;
                active = true;
                session.lang = 'id-ID';
                session.continuous = true;
                session.interimResults = true;
                session.onresult = event => {
                    if (!active || recognition !== session) return;
                    const text = Array.from(event.results, result => result[0].transcript).join(' ');
                    callbacks.result([initial.trim(), text.trim()].filter(Boolean).join(' '));
                };
                session.onend = () => { if (recognition === session) { active = false; callbacks.state(false); } };
                session.onerror = event => {
                    if (event.error === 'aborted') return;
                    callbacks.error(event.error === 'not-allowed' || event.error === 'service-not-allowed'
                        ? 'Izin mikrofon belum diberikan. Izinkan mikrofon dari pengaturan browser atau lanjut mengetik.'
                        : 'Dikte berhenti atau belum tersambung. Periksa koneksi dan mikrofon; teks yang sudah muncul tetap bisa diedit.');
                    active = false;
                    callbacks.state(false);
                };
                callbacks.state(true);
                session.start();
            } catch {
                active = false;
                callbacks.state(false);
                callbacks.error('Mikrofon belum bisa dimulai. Coba lagi atau lanjut mengetik.');
            }
        },
        stop() {
            active = false;
            recognition?.abort();
            recognition = null;
            callbacks.state(false);
        },
    };
}
