<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function reply(Request $request)
    {
        $input = $request->validate(['message' => ['required', 'string', 'max:1000']]);
        $message = mb_strtolower(trim($input['message']));
        // Replies come only from product facts. User text is never executed or sent to a general-purpose model.
        $scoped = preg_match('/\b(klikweb|website|web|builder|portofolio|hosting|domain|html|markdown|md|prd|dikte|vn|mikrofon)\b/u', $message);
        $shortQuestion = preg_match('/^(halo|hai|hi|help|bantuan|harga|berapa (biaya|harganya)|cara mulai|layanan|kontak|konsultasi|bisa apa|apa itu klikweb)[?!.\s]*$/u', $message);
        $reply = 'Aku membantu pertanyaan seputar KlikWeb: cara membuat website, layanan, portofolio, publikasi, dan konsultasi. Coba tanyakan “Bagaimana mulai bikin website di KlikWeb?”.';
        if ($scoped || $shortQuestion) {
            if (preg_match('/harga|biaya|bayar|paket|tarif|berapa lama|jadwal/u', $message)) {
                $reply = 'Draft template, unduhan HTML, dan publikasi di alamat klikweb.blog/s/kode-unik tersedia gratis pada versi awal ini. Biaya dan jadwal pengerjaan khusus, domain sendiri, atau kebutuhan tambahan disesuaikan dengan ruang lingkup. Hubungi tim KlikWeb melalui WhatsApp untuk penawaran.';
            } elseif (preg_match('/hosting|terbit|online|publikasi|domain/u', $message)) {
                $reply = 'Setelah website muncul, periksa isinya lalu pilih Hosting gratis. Kamu mendapatkan tautan klikweb.blog/s/kode-unik yang bisa dibagikan. Kontak yang belum diisi tidak ditampilkan. Gunakan Perbarui website online setelah mengedit, atau Batalkan publikasi untuk menonaktifkannya. Akses kelola disimpan di browser yang sama. Domain sendiri belum dipasang otomatis; konsultasikan lewat WhatsApp.';
            } elseif (preg_match('/portofolio|contoh|karya/u', $message)) {
                $reply = 'Karya pilihan KlikWeb meliputi Beskabean, Alfian Mahendra & Partners, dan Foundly UPNVJ. Kamu bisa melihat screenshot dan membuka website aslinya dari beranda. Contoh tersebut bukan hasil otomatis builder. Karya lain tersedia di halaman portofolio.';
            } elseif (preg_match('/markdown|\bmd\b|dokumen|prd|upload|unggah|lampir/u', $message)) {
                $reply = 'Di Buat Website, pilih Lampirkan MD untuk file .md, .markdown, atau .txt UTF-8. Batasnya 20.000 karakter dan 80 KB. Tambahkan cerita jika perlu, lalu kirim. Periksa informasi yang terbaca sebelum melanjutkan. PDF/Word perlu diekspor ke Markdown atau teks dahulu.';
            } elseif (preg_match('/suara|dikte|mikrofon|\bvn\b/u', $message)) {
                $reply = 'Tekan Dikte di kolom cerita, izinkan mikrofon, lalu bicara. Suara berubah menjadi teks yang bisa kamu periksa sebelum mengirim. Dukungan bergantung pada browser; jika belum tersedia kamu tetap bisa mengetik atau melampirkan MD. Pengenalan suara memakai layanan browser.';
            } elseif (preg_match('/kontak|konsultasi|whatsapp|admin|manusia/u', $message)) {
                $reply = 'Untuk konsultasi langsung dengan tim KlikWeb, tekan tombol berlogo WhatsApp. Ceritakan kebutuhan, contoh tampilan yang diinginkan, dan kapan website dibutuhkan. Pesan baru terkirim setelah kamu mengirimnya sendiri di WhatsApp.';
            } elseif (preg_match('/edit|ubah|warna|desain/u', $message)) {
                $reply = 'Kamu bisa meminta tampilan gelap/terang atau desain hangat/rapi lewat percakapan. Pilihan yang sama tersedia di preview. Gunakan Edit detail untuk mengubah nama, produk, harga, dan teks. Setelah selesai, perbarui publikasi agar perubahan tampil pada tautan online.';
            } elseif (preg_match('/simpan|draft|browser|akun/u', $message)) {
                $reply = 'Draft disimpan di browser yang sama selama tujuh hari sejak perubahan terakhir. Saat ini belum ada akun atau sinkronisasi antarperangkat. Cerita mentah dan lampiran tidak disimpan sebagai riwayat percakapan. Website yang kamu terbitkan disimpan terpisah di server hingga publikasinya dibatalkan.';
            } else {
                $reply = 'KlikWeb membantu usaha membuat halaman website awal dan menyediakan jasa pengerjaan khusus. Di Buat Website, kirim cerita atau MD, lalu website langsung ditampilkan. Kamu bisa mengedit detail, mengunduh HTML, atau memilih Hosting gratis untuk menerbitkan tautan. Untuk kebutuhan lebih lanjut, hubungi tim lewat WhatsApp.';
            }
        }

        return response()->json(['reply' => $reply])->header('Cache-Control', 'no-store');
    }
}
