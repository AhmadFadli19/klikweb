<section class="editor-section">
    <h3><button type="button" class="editor-section-toggle" @click="section = section === 3 ? -1 : 3" :aria-expanded="section === 3 || section === 0" aria-controls="details-panel"><span><b>03</b> Cara pesan & informasi lain</span><span aria-hidden="true">+</span></button></h3>
    <div id="details-panel" class="editor-fields" x-show="section === 3 || section === 0" x-cloak>
        <label class="checkbox-label"><input type="checkbox" x-model="brief.po.enabled"> Usaha saya menerima pre-order (PO)</label>
        <div x-show="brief.po.enabled" class="editor-fields po-fields">
            <x-builder-field label="Batas pemesanan PO" field="po.deadline" model="brief.po.deadline" type="date" max="10" />
            <x-builder-field label="Tanggal pemenuhan PO" field="po.fulfillment" model="brief.po.fulfillment" type="date" max="10" />
            <x-builder-field label="Cara ambil / kirim" field="po.method" model="brief.po.method" hint="Misalnya diambil di toko, atau dikirim setelah konfirmasi ongkir." />
        </div>
        <x-builder-field label="Lokasi / area layanan" field="area" model="brief.area" hint="Opsional. Alamat lengkap tidak wajib." />
        <x-builder-field label="Jam operasional" field="hours" model="brief.hours" hint="Opsional. Tuliskan jadwal usaha Anda." />
        <div><h4 class="field-heading">Tautan tambahan</h4><p class="field-hint">Opsional, maksimal tiga tautan HTTPS.</p></div>
        <template x-for="(link,index) in brief.links" :key="index"><fieldset class="item-editor"><legend x-text="'Tautan '+(index+1)"></legend>
            <div class="builder-field"><label :for="'link-label-'+index">Label</label><input :id="'link-label-'+index" x-model="link.label" maxlength="60" :aria-invalid="!!error('links.'+index+'.label')" :aria-describedby="'error-label-'+index"><p class="field-error" :id="'error-label-'+index" x-text="error('links.'+index+'.label')"></p></div>
            <div class="builder-field"><label :for="'link-url-'+index">URL HTTPS</label><input :id="'link-url-'+index" type="url" x-model="link.url" maxlength="500" :aria-invalid="!!error('links.'+index+'.url')" :aria-describedby="'error-url-'+index"><p class="field-error" :id="'error-url-'+index" x-text="error('links.'+index+'.url')"></p></div>
            <button type="button" class="text-button danger" @click="brief.links.splice(index,1)">Hapus tautan</button>
        </fieldset></template>
        <button type="button" class="kw-button secondary" @click="brief.links.push({label:'',url:''})" :disabled="brief.links.length >= 3">+ Tambah tautan</button>
    </div>
</section>
