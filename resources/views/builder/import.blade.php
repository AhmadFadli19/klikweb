<details class="document-import">
    <summary>Sudah punya brief atau PRD? <span>Impor dokumen</span></summary>
    <div class="document-import-body">
        <p class="field-hint">Unggah hasil AI atau dokumen Anda dalam .md, .markdown, atau .txt. Maksimal 20.000 karakter / 80 KB. PDF dan Word perlu diekspor sebagai teks terlebih dahulu.</p>
        <div class="builder-field"><label for="brief-file">Pilih dokumen</label><input id="brief-file" type="file" accept=".md,.markdown,.txt,text/plain,text/markdown" @change="selectDocument($event)" :disabled="importBusy"><p class="field-hint" x-text="documentName"></p></div>
        <div class="builder-field"><label for="brief-document">Isi dokumen lengkap</label><textarea id="brief-document" x-model="documentText" @input="invalidateImport" rows="7" placeholder="Tempel brief atau PRD Anda di sini…" :disabled="importBusy" aria-describedby="document-hint"></textarea><p class="field-hint" id="document-hint"><span x-text="[...documentText].length.toLocaleString('id-ID')"></span> karakter · dokumen asli tidak disimpan dalam draft browser.</p></div>
        <p class="field-hint">Pembacaan bagian berlabel berlangsung di perangkat ini. Jika memilih AI, seluruh isi dokumen dikirim ke layanan AI. Jangan sertakan rahasia, API key, atau data pelanggan.</p>
        <div class="document-actions"><button type="button" class="kw-button secondary" @click="readLocalDocument" :disabled="importBusy">Baca bagian berlabel</button><button type="button" class="kw-button" @click="readAiDocument" :disabled="importBusy || !options.aiAvailable" x-text="importBusy?'Membaca dokumen…':'Baca dengan AI'"></button></div>
        @unless($aiAvailable)<p class="field-hint">AI belum aktif. Gunakan bagian berlabel seperti pada contoh MD.</p>@endunless
        <a href="{{ asset('examples/brief-website.md') }}" download class="text-button">Unduh contoh MD untuk diisi sendiri atau melalui AI ↓</a>
        <p class="document-feedback" role="status" aria-live="polite" x-show="importStatus" x-text="importStatus"></p>
        <template x-if="importResult"><section class="document-review" aria-label="Tinjau informasi dokumen">
            <h3>Tinjau sebelum menerapkan</h3><p class="field-hint" x-text="importSource==='ai'?'Hasil pembacaan AI — periksa dengan dokumen asli.':'Pembacaan bagian berlabel — tanpa AI.'"></p>
            <dl><template x-for="field in importFields" :key="field.key"><div><dt x-text="field.label"></dt><dd x-text="field.value"></dd></div></template></dl>
            <template x-for="(notice,index) in importNotices" :key="index"><p class="field-hint" x-text="notice"></p></template>
            <p class="field-hint">Hanya bagian yang ditemukan akan mengganti kolom terkait. Teks draft sebelumnya akan dibuat ulang dari formulir; unduh dulu jika ingin menyimpan versi lama.</p>
            <div class="document-actions"><button type="button" class="kw-button" @click="applyDocument">Terapkan ke formulir</button><button type="button" class="text-button" @click="discardImport">Batal</button></div>
        </section></template>
    </div>
</details>
