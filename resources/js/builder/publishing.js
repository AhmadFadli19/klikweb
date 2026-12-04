import { renderLanding } from './renderer.js';
import { clone } from './data.js';
const KEY = 'klikweb.published-site.v1';
const ARCHIVE_KEY = 'klikweb.published-sites.v1';
const validPublication = value => /^[0-9a-hjkmnp-tv-z]{26}$/.test(value?.id) && /^[a-f0-9]{64}$/.test(value?.edit_token);
export const publishing = {
    publishBusy: false,
    publishStatus: '',
    publishedUrl: '',
    publication: null,
    savedPublications: [],
    publicationManagerStatus: '',
    publishingInit() {
        try {
            const saved = JSON.parse(localStorage.getItem(ARCHIVE_KEY));
            this.savedPublications = Array.isArray(saved) ? saved.filter(validPublication).map(site => ({id:site.id,edit_token:site.edit_token,name:typeof site.name === 'string' ? site.name.slice(0,80) : 'Website tersimpan'})) : [];
        } catch { /* A damaged archive must not hide an existing publication capability. */ }
        try {
            const value = JSON.parse(localStorage.getItem(KEY));
            if (validPublication(value)) {
                this.publication = { id:value.id, edit_token:value.edit_token, name:typeof value.name === 'string' ? value.name.slice(0,80) : 'Website tersimpan' };
                if (this.copy) this.publishedUrl = this.publicationUrl(value.id);
                this.rememberPublication(this.publication);
                if (!this.copy) this.detachPublication();
            }
        } catch { /* Publication controls can still work for this tab. */ }
    },
    publicationUrl(id) { return new URL(`/s/${id}`, location.origin).href; },
    rememberPublication(site) {
        const value={id:site.id,edit_token:site.edit_token,name:site.name || 'Website tersimpan'};
        this.savedPublications = [value,...this.savedPublications.filter(saved=>saved.id!==site.id)];
        localStorage.setItem(ARCHIVE_KEY,JSON.stringify(this.savedPublications));
    },
    detachPublication() {
        if (this.publication) {
            try { this.rememberPublication(this.publication); localStorage.removeItem(KEY); }
            catch { this.status='Akses kelola website lama belum bisa disimpan. Izinkan penyimpanan browser sebelum memulai chat baru.'; return false; }
        }
        this.publication=null;
        this.publishedUrl='';
        this.publishStatus='';
        return true;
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
            this.publication = {id:data.id, edit_token:data.edit_token, name:this.brief.name};
            this.publishedUrl = new URL(`/s/${data.id}`, location.origin).href;
            this.publishStatus = 'Website sudah online. Buka atau salin tautan untuk membagikannya.';
            this.scrollConversation();
            try { this.rememberPublication(this.publication); localStorage.setItem(KEY, JSON.stringify(this.publication)); }
            catch { this.publishStatus += ' Browser tidak dapat menyimpan akses kelola; jangan tutup tab ini sebelum selesai mengelola publikasi.'; }
        } catch (error) { this.publishStatus = error.name === 'TimeoutError' ? 'Proses melewati batas waktu. Periksa tautan jika sudah tersedia, atau coba lagi.' : error.message; }
        finally { this.publishBusy = false; }
    },
    async unpublishWebsite() {
        if (!this.publication || this.publishBusy) return;
        const id=this.publication.id;
        this.publishBusy = true;
        try {
            const response = await fetch(`${this.options.publishEndpoint}/${this.publication.id}`, {method:'DELETE', credentials:'same-origin', headers:{'Content-Type':'application/json', Accept:'application/json','X-CSRF-TOKEN':this.options.csrf}, body:JSON.stringify({edit_token:this.publication.edit_token})});
            if (!response.ok && response.status !== 404) throw new Error('Publikasi belum dapat dibatalkan. Coba lagi.');
            this.publication = null;
            this.publishedUrl = '';
            this.savedPublications = this.savedPublications.filter(site=>site.id!==id);
            try { localStorage.removeItem(KEY); localStorage.setItem(ARCHIVE_KEY,JSON.stringify(this.savedPublications)); } catch { /* Current tab controls were cleared. */ }
            this.publishStatus = 'Publikasi dibatalkan. Draft di perangkat kamu tetap ada.';
        } catch (error) { this.publishStatus = error.message; }
        finally { this.publishBusy = false; }
    },
    async removeSavedPublication(site) {
        if(this.publishBusy) return;
        if(this.publication?.id===site.id) { await this.unpublishWebsite(); this.publicationManagerStatus=this.publishStatus; return; }
        this.publishBusy=true;
        this.publicationManagerStatus='Membatalkan publikasi…';
        try {
            const response=await fetch(`${this.options.publishEndpoint}/${site.id}`,{method:'DELETE',credentials:'same-origin',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':this.options.csrf},body:JSON.stringify({edit_token:site.edit_token})});
            if(!response.ok&&response.status!==404) throw new Error('Website belum dapat dinonaktifkan. Coba lagi.');
            this.savedPublications=this.savedPublications.filter(saved=>saved.id!==site.id);
            try { localStorage.setItem(ARCHIVE_KEY,JSON.stringify(this.savedPublications)); } catch { /* Controls remain available for this tab. */ }
            this.publicationManagerStatus='Publikasi dibatalkan.';
        } catch(error) { this.publicationManagerStatus=error.message; }
        finally { this.publishBusy=false; }
    },
    async copyPublishedLink() {
        try { await navigator.clipboard.writeText(this.publishedUrl); this.publishStatus = 'Tautan disalin.'; }
        catch { this.publishStatus = 'Pilih dan salin tautan yang tampil di atas.'; }
    },
};
export function publishedWebsite() {
    return { init() { const site = JSON.parse(this.$el.dataset.site); this.$refs.publishedFrame.srcdoc = renderLanding(site.brief, site.copy); } };
}
