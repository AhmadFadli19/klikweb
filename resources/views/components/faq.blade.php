<section id="faq" class="kw-section"><div class="kw-container kw-faq-grid"><div class="kw-faq-intro" x-data="{
    open:false, input:'', busy:false, messages:[],
    async send() {
        const text=this.input.trim(); if(!text || this.busy) return;
        this.messages.push({role:'user',text}); this.input=''; this.busy=true;
        try { const r=await fetch('{{ route('api.chat') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({message:text})}); if(!r.ok) throw new Error(); const d=await r.json(); this.messages.push({role:'bot',text:d.reply}); }
        catch { this.messages.push({role:'bot',text:'Asisten belum dapat menjawab. Hubungi tim KlikWeb melalui bagian kontak.'}); }
        finally { this.busy=false; this.$nextTick(()=>{this.$refs.chat.scrollTop=this.$refs.chat.scrollHeight;}); }
    }
}"><p class="eyebrow-blue">05 / PERTANYAAN UMUM</p><h2>Sebelum Anda<br>mulai.</h2><p>Temukan jawaban tentang layanan dan proses pengerjaan website. Masih ada pertanyaan? Gunakan asisten atau hubungi tim.</p><button type="button" class="kw-button secondary" @click="open=!open" :aria-expanded="open" aria-controls="faq-assistant" style="margin-top:24px">Tanya Asisten KlikWeb</button><div id="faq-assistant" x-show="open" x-cloak><div class="kw-chat-body" x-ref="chat" role="log" aria-live="polite"><p>Halo, ada yang ingin Anda tanyakan tentang layanan KlikWeb?</p><template x-for="(message,index) in messages" :key="index"><div><strong x-text="message.role==='user'?'Anda':'Asisten'"></strong><p x-show="message.role==='user'" x-text="message.text"></p><p x-show="message.role==='bot'" x-text="message.text"></p></div></template><p x-show="busy">Menyiapkan jawaban…</p></div><form class="kw-chat-form" @submit.prevent="send"><label for="faq-question" class="sr-only">Pertanyaan Anda</label><input id="faq-question" x-model="input" maxlength="1000" required placeholder="Tulis pertanyaan Anda"><button class="kw-button" :disabled="busy" type="submit">Kirim</button></form></div></div><div class="kw-faq-items">
@foreach([
    ['Bagaimana cara memulai website di KlikWeb?', 'Klik Hubungi Kami untuk berkonsultasi melalui WhatsApp. Ceritakan usaha, tujuan website, dan contoh yang disukai. Tim KlikWeb akan membantu menentukan langkah berikutnya.'],
    ['Apakah website langsung online?', 'Publikasi dibahas bersama tim setelah kebutuhan dan hasil website ditinjau. Website yang sudah terbit tetap dapat dibuka.'],
    ['Apakah saya perlu menyiapkan brief?', 'Tidak harus. Ceritakan usaha dan kebutuhan Anda lewat WhatsApp. Jika sudah punya brief, Anda boleh membagikannya saat konsultasi.'],
    ['Bisakah isi website diedit?', 'Bisa dibahas saat konsultasi. Cara mengelola konten bergantung pada kebutuhan dan ruang lingkup website yang disepakati.'],
    ['Berapa biaya dan lama pengerjaan khusus?', 'Biaya dan jadwal mengikuti ruang lingkup, kesiapan konten, serta fitur yang disepakati. Hubungi tim untuk mendiskusikan kebutuhan dan mendapatkan penawaran.'],
] as [$question,$answer])<details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>@endforeach
</div></div></section>
