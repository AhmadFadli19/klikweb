import { renderLanding } from './renderer.js';
import { clone } from './data.js';
const KEY = 'klikweb.published-site.v1';
export const publishing = {
    publishBusy: false,
    publishStatus: '',
    publishedUrl: '',
    publication: null,
    publishingInit() {
        try {
            const value = JSON.parse(localStorage.getItem(KEY));
            if (/^[0-9a-hjkmnp-tv-z]{26}$/.test(value?.id) && /^[a-f0-9]{64}$/.test(value.edit_token)) {
                this.publication = { id: value.id, edit_token: value.edit_token };
                this.publishedUrl = new URL(`/s/${value.id}`, location.origin).href;
            }
        } catch { /* Publication controls can still work for this tab. */ }
    },
    async publishWebsite() {
        if (!this.ready || this.publishBusy || this.busy || this.importBusy) return;
        this.publishBusy = true;
        this.publishStatus = 'Menerbitkan halaman kamu…';
        const payload = { ...clone(this.brief), copy: clone(this.copy), ...(this.publication ? {site_id: this.publication.id, edit_token: this.publication.edit_token} : {}) };
        try {
            const response = await fetch(this.options.publishEndpoint, { method: 'POST', credentials: 'same-origin', headers: {'Content-Type':'application/json', Accept:'application/json', 'X-CSRF-TOKEN':this.options.csrf}, body: JSON.stringify(payload), signal: AbortSignal.timeout(35000) });
            const data = await response.json();
            if (!response.ok) throw new Error(response.status === 429 ? 'Batas publikasi sementara tercapai. Tunggu sesuai batas layanan atau hubungi tim KlikWeb; draft kamu tetap ada.' : response.status === 419 ? 'Sesi halaman berakhir. Muat ulang halaman, lalu coba terbitkan lagi.' : data.message || 'Website belum berhasil diterbitkan. Draft kamu tetap ada.');
            this.publication = {id:data.id, edit_token:data.edit_token};
            this.publishedUrl = new URL(`/s/${data.id}`, location.origin).href;
            this.publishStatus = 'Website sudah online. Buka atau salin tautan untuk membagikannya.';
            this.$nextTick(() => this.$refs.publishedInfo?.scrollIntoView({block:'nearest', behavior:'smooth'}));
            try { localStorage.setItem(KEY, JSON.stringify(this.publication)); }
            catch { this.publishStatus += ' Browser tidak dapat menyimpan akses kelola; jangan tutup tab ini sebelum selesai mengelola publikasi.'; }
        } catch (error) { this.publishStatus = error.name === 'TimeoutError' ? 'Proses melewati batas waktu. Periksa tautan jika sudah tersedia, atau coba lagi.' : error.message; }
        finally { this.publishBusy = false; }
    },
    async unpublishWebsite() {
        if (!this.publication || this.publishBusy) return;
        this.publishBusy = true;
        try {
            const response = await fetch(`${this.options.publishEndpoint}/${this.publication.id}`, {method:'DELETE', credentials:'same-origin', headers:{'Content-Type':'application/json', Accept:'application/json','X-CSRF-TOKEN':this.options.csrf}, body:JSON.stringify({edit_token:this.publication.edit_token})});
            if (!response.ok && response.status !== 404) throw new Error('Publikasi belum dapat dibatalkan. Coba lagi.');
            this.publication = null;
            this.publishedUrl = '';
            try { localStorage.removeItem(KEY); } catch { /* Current tab controls were cleared. */ }
            this.publishStatus = 'Publikasi dibatalkan. Draft di perangkat kamu tetap ada.';
        } catch (error) { this.publishStatus = error.message; }
        finally { this.publishBusy = false; }
    },
    async copyPublishedLink() {
        try { await navigator.clipboard.writeText(this.publishedUrl); this.publishStatus = 'Tautan disalin.'; }
        catch { this.publishStatus = 'Pilih dan salin tautan yang tampil di atas.'; }
    },
};
export function publishedWebsite() {
    return { init() { const site = JSON.parse(this.$el.dataset.site); this.$refs.publishedFrame.srcdoc = renderLanding(site.brief, site.copy); } };
}
