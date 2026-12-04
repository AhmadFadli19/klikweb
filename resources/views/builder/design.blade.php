<section class="editor-section">
    <h3><button type="button" class="editor-section-toggle" @click="section = section === 4 ? -1 : 4" :aria-expanded="section === 4 || section === 0" aria-controls="design-panel"><span><b>04</b> Desain & teks halaman</span><span aria-hidden="true">+</span></button></h3>
    <div id="design-panel" class="editor-fields" x-show="section === 4 || section === 0" x-cloak>
        <fieldset><legend class="field-heading">Pilih karakter desain</legend><div class="preset-options">
            <label class="preset warm-preset" :class="{'selected':brief.preset==='warm'}"><input type="radio" name="preset" value="warm" x-model="brief.preset"><span class="preset-sample">Aa<span>Menu pilihan.</span></span><strong>Hangat</strong><small>Judul serif, katalog dua kolom.</small></label>
            <label class="preset clean-preset" :class="{'selected':brief.preset==='clean'}"><input type="radio" name="preset" value="clean" x-model="brief.preset"><span class="preset-sample">Aa<span>Solusi Anda.</span></span><strong>Rapi</strong><small>Judul tegas, layanan berurutan.</small></label>
        </div></fieldset>
        <button type="button" class="text-button" @click="openDesigner">Buka 3 template, palet warna & unggah gambar ↗</button>
        <fieldset class="theme-options"><legend class="field-heading">Warna tampilan</legend><p class="field-hint">Berlaku untuk seluruh halaman dan HTML unduhan.</p><div class="theme-choices">
            <label class="theme-choice" :class="{'selected':brief.theme==='light'}"><input type="radio" name="theme" value="light" x-model="brief.theme"><span class="theme-swatch light-swatch" aria-hidden="true">Aa</span><span><strong>Terang</strong><small>Latar cerah, teks gelap.</small></span></label>
            <label class="theme-choice" :class="{'selected':brief.theme==='dark'}"><input type="radio" name="theme" value="dark" x-model="brief.theme"><span class="theme-swatch dark-swatch" aria-hidden="true">Aa</span><span><strong>Gelap</strong><small>Latar gelap, teks terang.</small></span></label>
        </div></fieldset>
        <template x-if="copy"><div class="editor-fields"><p class="field-hint">Perubahan langsung masuk ke preview dan unduhan, tanpa memanggil AI lagi.</p>
            <label class="checkbox-label"><input type="checkbox" x-model="autoHeadline"> Judul otomatis</label>
            <div class="builder-field"><label for="field-copy.headline">Judul pembuka *</label><input id="field-copy.headline" x-model="copy.hero.headline" @input="autoHeadline=false" maxlength="90" required aria-describedby="headline-hint"><p class="field-hint" id="headline-hint">Judul otomatis mengikuti nama usaha. Menulis judul sendiri menonaktifkan penyesuaian otomatis. Aktifkan kembali pilihan di atas untuk memakai nama usaha.</p></div>
            <x-builder-field label="Ringkasan pembuka" field="copy.description" model="copy.hero.description" max="280" required multiline />
            <x-builder-field label="Tentang usaha" field="copy.about" model="copy.about.text" max="600" multiline hint="Kosongkan untuk menyembunyikan bagian ini." />
        </div></template>
        <p class="field-hint" x-show="!copy">Buat draft terlebih dahulu untuk mengedit teks pembuka.</p>
    </div>
</section>
