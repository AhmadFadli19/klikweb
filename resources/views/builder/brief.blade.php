<section class="editor-section">
    <h3><button type="button" class="editor-section-toggle" @click="section = section === 1 ? -1 : 1" :aria-expanded="section === 1 || section === 0" aria-controls="brief-panel"><span><b>01</b> Ceritakan usaha Anda</span><span aria-hidden="true">+</span></button></h3>
    <div id="brief-panel" class="editor-fields" x-show="section === 1 || section === 0">
        <x-builder-field label="Nama usaha" field="name" model="brief.name" max="80" required />
        <div class="builder-field"><label for="field-type">Jenis usaha *</label><select id="field-type" x-model="brief.type" @change="changeType" aria-describedby="error-type" :aria-invalid="!!error('type')"><option value="product">Makanan, minuman, atau produk</option><option value="service">Jasa / layanan</option></select><p class="field-error" id="error-type" x-text="error('type')"></p></div>
        <x-builder-field label="Tentang usaha Anda" field="description" model="brief.description" max="1500" required multiline hint="Apa yang Anda tawarkan? Ceritakan hal yang memang ada di usaha Anda." />
        <x-builder-field label="Siapa pelanggan Anda?" field="audience" model="brief.audience" hint="Opsional. Misalnya warga sekitar atau pemilik usaha kecil." />
        <div class="builder-field"><label for="field-goal">Tujuan utama *</label><select id="field-goal" x-model="brief.goal" :aria-invalid="!!error('goal')" aria-describedby="error-goal"><option value="order" :disabled="brief.type === 'service'">Pesan produk lewat WhatsApp</option><option value="consult">Konsultasi lewat WhatsApp</option></select><p id="error-goal" class="field-error" x-text="error('goal')"></p></div>
        <x-builder-field label="WhatsApp bisnis" field="whatsapp" model="brief.whatsapp" max="40" type="tel" hint="Opsional. Gunakan nomor sendiri, diawali 08 atau +62. Kontak tidak ditampilkan jika dikosongkan." />
    </div>
</section>
