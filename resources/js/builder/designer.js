import {templates,palettes,designColors,validImageData} from './visuals.js';

export async function prepareWebsiteImage(file,kind) {
    if(!file||!['image/png','image/jpeg','image/webp'].includes(file.type))throw new Error('Pilih PNG, JPG, atau WebP. Ekspor logo SVG/ICO menjadi PNG terlebih dahulu.');
    if(file.size>5*1024*1024)throw new Error('Ukuran gambar awal maksimal 5 MB.');
    const bitmap=await createImageBitmap(file);
    try {
        if(bitmap.width>12000||bitmap.height>12000)throw new Error('Dimensi gambar terlalu besar. Gunakan gambar di bawah 12.000 piksel.');
        let width=Math.min(kind==='logo'?512:1600,bitmap.width);
        const budget=kind==='logo'?120*1024:400*1024;
        for(let attempt=0;attempt<9;attempt++) {
            const canvas=document.createElement('canvas');
            canvas.width=Math.max(1,Math.round(width));canvas.height=Math.max(1,Math.round(width*bitmap.height/bitmap.width));
            const maxEdge=kind==='logo'?512:1600;
            if(canvas.height>maxEdge){canvas.width=Math.max(1,Math.round(canvas.width*maxEdge/canvas.height));canvas.height=maxEdge;}
            canvas.getContext('2d').drawImage(bitmap,0,0,canvas.width,canvas.height);
            const blob=await new Promise(resolve=>canvas.toBlob(resolve,kind==='logo'?'image/png':'image/webp',Math.max(.55,.86-attempt*.06)));
            if(blob&&blob.size<=budget) {
                const value=await new Promise((resolve,reject)=>{const reader=new FileReader();reader.onload=()=>resolve(reader.result);reader.onerror=()=>reject(new Error('Gambar belum dapat dibaca.'));reader.readAsDataURL(blob);});
                if(validImageData(value,kind==='logo'?131072:458752))return value;
            }
            width*=.78;
        }
        throw new Error('Gambar belum dapat diperkecil. Coba gambar yang lebih sederhana.');
    } finally {bitmap.close();}
}
export const designer = {
    templateOptions:templates,
    paletteOptions:palettes,
    designPanelOpen:false,
    mediaBusy:false,
    mediaStatus:'',
    designColors() {return designColors(this.brief);},
    paletteStyle(palette) {return `background:${palette.accent}`;},
    openDesigner() {this.openPreview();this.designPanelOpen=true;},
    choosePalette(id) {this.brief.palette=id;this.brief.accent='';},
    async selectImage(event,kind) {
        const file=event.target.files?.[0];event.target.value='';
        if(!file||this.mediaBusy)return;
        this.mediaBusy=true;this.mediaStatus='Mengoptimalkan gambar…';
        try {const value=await prepareWebsiteImage(file,kind);this.brief.media={logo:'',hero:'',heroAlt:'',...this.brief.media,[kind]:value};this.brief.visualVersion=1;this.mediaStatus=`${kind==='logo'?'Logo':'Foto utama'} siap. Perubahan masuk ke preview dan file HTML. Klik Perbarui website online jika sudah diterbitkan.`;this.refreshPreview();this.save();}
        catch(error){this.mediaStatus=error.message;}
        finally{this.mediaBusy=false;}
    },
    removeImage(kind) {this.brief.media={logo:'',hero:'',heroAlt:'',...this.brief.media,[kind]:''};this.mediaStatus='Gambar dilepas dari draft. Publikasi lama baru berubah setelah kamu memperbarui website online.';},
};
