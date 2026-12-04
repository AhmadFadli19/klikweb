export const templates = [
    {id:'warm',name:'Editorial Hangat',for:'Kuliner, bakery & kerajinan',detail:'Judul serif, komposisi editorial, katalog dua kolom.'},
    {id:'clean',name:'Studio Profesional',for:'Jasa & company profile',detail:'Tipografi tegas, layanan terstruktur, ruang yang lega.'},
    {id:'bold',name:'Impact Modern',for:'Bisnis digital & kreatif',detail:'Hero kontras, judul kuat, katalog berbentuk kartu.'},
];
export const palettes = [
    {id:'clay',name:'Terracotta',accent:'#a85b40',page:'#faf6ef',ink:'#2e241e',surface:'#efe5d8',dark:'#241c18',darkInk:'#f6eee5',darkAccent:'#e5a589'},
    {id:'forest',name:'Forest',accent:'#3e6147',page:'#f5f7f0',ink:'#24352a',surface:'#e9eee2',dark:'#19241c',darkInk:'#eef3e8',darkAccent:'#b5d19b'},
    {id:'ocean',name:'Ocean',accent:'#176375',page:'#f4f9fa',ink:'#18323c',surface:'#e4f0f2',dark:'#11262d',darkInk:'#edf6f7',darkAccent:'#93d2dc'},
    {id:'indigo',name:'Indigo',accent:'#4b49a8',page:'#f7f7fc',ink:'#252642',surface:'#eaeaf5',dark:'#1b1d34',darkInk:'#f0f0fa',darkAccent:'#bcb9ff'},
    {id:'rose',name:'Rose',accent:'#a13d5f',page:'#fcf5f7',ink:'#412632',surface:'#f3e4ea',dark:'#2c1c25',darkInk:'#faedf3',darkAccent:'#eda9bf'},
    {id:'slate',name:'Slate',accent:'#34475a',page:'#f7f8fa',ink:'#202d39',surface:'#e9edf2',dark:'#17212b',darkInk:'#eef3f7',darkAccent:'#b4c8df'},
];
export function contrast(a,b) {
    const luminance=hex=>{const rgb=hex.match(/[a-f\d]{2}/gi).map(channel=>parseInt(channel,16)/255).map(channel=>channel<=.04045?channel/12.92:((channel+.055)/1.055)**2.4);return rgb[0]*.2126+rgb[1]*.7152+rgb[2]*.0722;};
    const values=[luminance(a),luminance(b)].sort((a,b)=>b-a);
    return (values[0]+.05)/(values[1]+.05);
}
const mix=(a,b,amount)=>'#'+a.match(/[a-f\d]{2}/gi).map((channel,index)=>Math.round(parseInt(channel,16)*(1-amount)+parseInt(b.slice(1+index*2,3+index*2),16)*amount).toString(16).padStart(2,'0')).join('');
export function recommendedPalette(brief) {
    const text=`${brief.name} ${brief.description}`.toLowerCase();
    if(/bakery|cafe|café|kopi|makanan|roti|kue|pastry|kerajinan/.test(text)) return 'clay';
    if(/taman|kebun|tanaman|alam|lingkungan/.test(text)) return 'forest';
    if(/bunga|fashion|kecantikan|salon/.test(text)) return 'rose';
    if(/desain|kreatif|studio|seni/.test(text)) return 'indigo';
    return brief.type==='service' ? 'slate' : 'ocean';
}
export function designColors(brief) {
    const palette=palettes.find(p=>p.id===(brief.palette==='auto'||!brief.palette?recommendedPalette(brief):brief.palette))||palettes[0];
    const dark=brief.theme==='dark';
    const page=dark?palette.dark:palette.page,ink=dark?palette.darkInk:palette.ink;
    const accent=/^#[0-9a-f]{6}$/i.test(brief.accent||'')?brief.accent:(dark?palette.darkAccent:palette.accent);
    const onAccent=contrast(accent,'#ffffff')>=contrast(accent,'#000000')?'#ffffff':'#000000';
    return {page,ink,accent,onAccent,muted:mix(page,ink,.76),surface:dark?mix(page,ink,.07):palette.surface,line:mix(page,ink,.2),controlLine:mix(page,ink,.56),eyebrow:contrast(accent,page)>=4.5?accent:ink,focus:contrast(accent,page)>=3?accent:ink,accentHover:mix(accent,onAccent==='#ffffff'?'#000000':'#ffffff',.08),palette:palette.id};
}
export function validImageData(value,maxBytes) {
    if(value==='') return true;
    if(typeof value!=='string'||value.length>Math.ceil(maxBytes*4/3)+80)return false;
    const match=value.match(/^data:image\/(png|jpeg|webp);base64,([A-Za-z0-9+/]+={0,2})$/);
    return !!match&&match[2].length%4===0&&match[2].length*3/4-(match[2].endsWith('==')?2:match[2].endsWith('=')?1:0)<=maxBytes;
}
export function visualErrors(brief) {
    const errors={};
    if(brief.visualVersion!==undefined&&brief.visualVersion!==1)errors.visualVersion='Versi desain tidak valid.';
    if(!['auto',...palettes.map(p=>p.id)].includes(brief.palette??'auto'))errors.palette='Pilih palet yang tersedia.';
    if(typeof(brief.accent??'')!=='string'||((brief.accent??'')!==''&&!/^#[0-9a-f]{6}$/i.test(brief.accent)))errors.accent='Warna utama harus berupa kode HEX enam digit.';
    if(!['comfortable','compact'].includes(brief.density??'comfortable'))errors.density='Pilih jarak Lega atau Ringkas.';
    if(!['soft','square'].includes(brief.radius??'soft'))errors.radius='Pilih sudut Halus atau Tegas.';
    if(typeof(brief.cta??'')!=='string'||[...(brief.cta??'')].length>60)errors.cta='Teks tombol maksimal 60 karakter.';
    if(brief.media!==undefined) {
        const media=brief.media;
        if(!media||typeof media!=='object'||Array.isArray(media)||Object.keys(media).some(key=>!['logo','hero','heroAlt'].includes(key))||!validImageData(media.logo??'',131072)||!validImageData(media.hero??'',458752)||typeof(media.heroAlt??'')!=='string'||[...(media.heroAlt??'')].length>120)errors.media='Gunakan gambar PNG/JPG/WebP yang sudah dioptimalkan melalui unggahan.';
    }
    return errors;
}
