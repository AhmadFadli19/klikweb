<section id="faq" class="kw-section"><div class="kw-container kw-faq-grid"><div class="kw-faq-intro" x-data="{
    open:false, input:'', busy:false, messages:[],
    async send() {
        const text=this.input.trim(); if(!text || this.busy) return;
        this.messages.push({role:'user',text}); this.input=''; this.busy=true;
        try { const r=await fetch('{{ route('api.chat') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({message:text})}); if(!r.ok) throw new Error(); const d=await r.json(); this.messages.push({role:'bot',text:d.reply}); }
        catch { this.messages.push({role:'bot',text:'Asisten belum dapat menjawab. Hubungi tim KlikWeb melalui bagian kontak.'}); }
        finally { this.busy=false; this.$nextTick(()=>{this.$refs.chat.scrollTop=this.$refs.chat.scrollHeight;}); }
    }
}"><p class="eyebrow-blue">05 / PERTANYAAN UMUM</p><h2>Sebelum Anda<br>mulai.</h2><p>Temukan jawaban tentang draft mandiri dan pengerjaan khusus. Masih ada pertanyaan? Gunakan asisten atau hubungi tim.</p><button type="button" class="kw-button secondary" @click="open=!open" :aria-expanded="open" aria-controls="faq-assistant" style="margin-top:24px">Tanya Asisten KlikWeb</button><div id="faq-assistant" x-show="open" x-cloak><div class="kw-chat-body" x-ref="chat" role="log" aria-live="polite"><p>Halo, ada yang ingin Anda tanyakan tentang layanan KlikWeb?</p><template x-for="(message,index) in messages" :key="index"><div><strong x-text="message.role==='user'?'Anda':'Asisten'"></strong><p x-show="message.role==='user'" x-text="message.text"></p><p x-show="message.role==='bot'" x-html="message.text"></p></div></template><p x-show="busy">Menyiapkan jawaban…</p></div><form class="kw-chat-form" @submit.prevent="send"><label for="faq-question" class="sr-only">Pertanyaan Anda</label><input id="faq-question" x-model="input" maxlength="1000" required placeholder="Tulis pertanyaan Anda"><button class="kw-button" :disabled="busy" type="submit">Kirim</button></form></div></div><div class="kw-faq-items">
@foreach([
    ['Apa yang bisa dibuat melalui Buat Website?', 'Satu landing page untuk produk, makanan/minuman, atau jasa sederhana. Anda mengisi brief, memilih desain, memeriksa draft, lalu mengunduh HTML. Fitur ini belum mencakup pembayaran, stok, akun pelanggan, atau aplikasi khusus.'],
    ['Apakah hasilnya langsung online?', 'Hasilnya berupa preview dan file HTML. File dapat dibuka di browser. Agar dapat diakses publik melalui alamat website, diperlukan hosting dan publikasi terpisah. Tim KlikWeb dapat membantu mendiskusikan kebutuhan tersebut.'],
    ['Apakah harga dan informasi usaha dibuat oleh AI?', 'Harga, nomor WhatsApp, produk, jadwal, dan tautan berasal dari informasi Anda. AI membantu menyusun teks pembuka dan deskripsi. Selalu periksa hasilnya. Mode template dapat dipakai tanpa generasi AI.'],
    ['Bisakah isi website diedit?', 'Ya. Di builder, teks, harga, produk, kontak, dan pilihan desain dapat diubah sebelum mengunduh tanpa generasi ulang. Draft disimpan selama 7 hari di browser dan perangkat yang sama. Untuk website khusus, kemampuan pengelolaan konten disepakati sesuai kebutuhan.'],
    ['Berapa biaya dan lama pengerjaan khusus?', 'Biaya dan jadwal mengikuti ruang lingkup, kesiapan konten, serta fitur yang disepakati. Hubungi tim untuk mendiskusikan kebutuhan dan mendapatkan penawaran.'],
] as [$question,$answer])<details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>@endforeach
</div></div></section>
