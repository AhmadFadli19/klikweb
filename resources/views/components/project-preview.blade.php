<dialog x-ref="projectDialog" class="kw-preview-dialog" aria-labelledby="project-preview-title" @click="if ($event.target === $el) $el.close()" @keydown.left.prevent="step(-1)" @keydown.right.prevent="step(1)">
    <div class="kw-preview-header">
        <div><p class="eyebrow-blue" x-text="current.label"></p><h2 id="project-preview-title" x-text="current.title"></h2></div>
        <button type="button" class="kw-preview-close" @click="$refs.projectDialog.close()" aria-label="Tutup pratinjau">✕</button>
    </div>
    <div class="kw-preview-scroll"><img :src="current.image" :alt="'Screenshot ' + current.title" width="1200" height="833"></div>
    <div class="kw-preview-footer">
        <div><p x-text="current.description"></p><small>Pratinjau berupa screenshot. Buka website untuk mencoba fiturnya.</small></div>
        <div class="kw-preview-actions"><button type="button" @click="step(-1)" aria-label="Karya sebelumnya">←</button><span x-text="(active + 1) + ' / ' + projects.length" aria-live="polite"></span><button type="button" @click="step(1)" aria-label="Karya berikutnya">→</button><a class="kw-button" :href="current.url" x-show="current.url" target="_blank" rel="noopener noreferrer">Buka website ↗</a></div>
    </div>
</dialog>
