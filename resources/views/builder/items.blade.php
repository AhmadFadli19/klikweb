<section class="editor-section">
    <h3><button type="button" class="editor-section-toggle" @click="section = section === 2 ? -1 : 2" :aria-expanded="section === 2 || section === 0" aria-controls="items-panel"><span><b>02</b> Produk atau layanan <small x-text="brief.items.length + '/8'"></small></span><span aria-hidden="true">+</span></button></h3>
    <div id="items-panel" class="editor-fields" x-show="section === 2 || section === 0" x-cloak>
        <p class="field-hint">Harga boleh dikosongkan jika perlu dikonfirmasi. Urutan di sini mengikuti urutan pada website.</p>
        <p class="field-error" x-text="error('items')"></p>
        <template x-for="(item, index) in brief.items" :key="item.id">
            <fieldset class="item-editor"><legend x-text="'Item ' + (index + 1)"></legend>
                <div class="builder-field"><label :for="'item-name-' + item.id">Nama *</label><input :id="'item-name-' + item.id" type="text" maxlength="80" x-model="item.name" required :aria-invalid="!!error('items.'+index+'.name')" :aria-describedby="'error-name-' + item.id"><p class="field-error" :id="'error-name-'+item.id" x-text="error('items.'+index+'.name')"></p></div>
                <div class="builder-field"><label :for="'item-price-'+item.id">Harga (Rp)</label><input :id="'item-price-'+item.id" type="number" min="0" max="1000000000" step="1" inputmode="numeric" :value="item.price ?? ''" @input="item.price = $event.target.value === '' ? null : Number($event.target.value)" :aria-invalid="!!error('items.'+index+'.price')" :aria-describedby="'error-price-'+item.id"><p class="field-error" :id="'error-price-'+item.id" x-text="error('items.'+index+'.price')"></p></div>
                <div class="builder-field"><label :for="'item-description-'+item.id">Deskripsi singkat</label><textarea :id="'item-description-'+item.id" maxlength="180" rows="2" x-model="item.description" :aria-invalid="!!error('items.'+index+'.description')" :aria-describedby="'error-description-'+item.id"></textarea><p class="field-error" :id="'error-description-'+item.id" x-text="error('items.'+index+'.description')"></p></div>
                <div class="item-editor-actions"><button type="button" @click="moveItem(index,-1)" :disabled="index===0" :aria-label="'Naikkan ' + (item.name || 'item')">↑ Naik</button><button type="button" @click="moveItem(index,1)" :disabled="index===brief.items.length-1" :aria-label="'Turunkan ' + (item.name || 'item')">↓ Turun</button><button type="button" @click="removeItem(index)" :disabled="brief.items.length===1" class="danger" :aria-label="'Hapus ' + (item.name || 'item')">Hapus</button></div>
            </fieldset>
        </template>
        <button type="button" class="kw-button secondary" @click="addItem" :disabled="brief.items.length >= 8">+ Tambah item</button>
    </div>
</section>
