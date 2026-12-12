export default function klikwebHelp() {
    return {
        open: false, input: '', pending: false,
        options: {},
        init() { this.options = JSON.parse(this.$el.dataset.options); },
        messages: [{role:'assistant', text:'Halo! Aku bantu pertanyaan seputar KlikWeb. Mau tahu layanan, proses pembuatan website, atau cara konsultasi?'}],
        async send(question = null) {
            const message = (question || this.input).trim();
            if (!message || message.length > 1000 || this.pending) return;
            this.messages.push({role:'user', text:message});
            this.input = '';
            this.pending = true;
            try {
                const options = this.options;
                const response = await fetch(options.endpoint, {method:'POST', credentials:'same-origin', headers:{'Content-Type':'application/json', Accept:'application/json','X-CSRF-TOKEN':options.csrf}, body:JSON.stringify({message}), signal:AbortSignal.timeout(15000)});
                const data = await response.json();
                if (!response.ok) throw new Error(response.status === 429 ? 'Terlalu banyak pertanyaan sekaligus. Tunggu sebentar atau lanjutkan lewat WhatsApp.' : 'Bantuan belum tersambung. Coba lagi atau hubungi tim lewat WhatsApp.');
                this.messages.push({role:'assistant',text:data.reply});
            } catch(error) { this.messages.push({role:'assistant',text:error.name === 'TimeoutError' ? 'Koneksi melewati batas waktu. Coba lagi atau lanjutkan lewat WhatsApp.' : error.message}); }
            finally {
                this.pending = false;
                if (this.messages.length > 40) this.messages.splice(0, this.messages.length - 40);
                this.$nextTick(() => { this.$refs.helpLog.scrollTop = this.$refs.helpLog.scrollHeight; });
            }
        },
    };
}
