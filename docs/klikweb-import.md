# Personalisasi dan impor Markdown/PRD

Ditambahkan 4 Desember 2026 berdasarkan permintaan pengguna. Semuanya berada pada `/buat-website`.

## Nama dan warna langsung

Nama usaha langsung tampil pada brand, inisial, judul awal, dan footer preview ketika diketik, sebelum memanggil AI atau membuat draft. Formulir yang belum lengkap memakai placeholder yang jelas berlabel pratinjau sementara. Placeholder tidak dapat diunduh sebagai draft valid.

Pada draft template, **Judul otomatis** mengikuti nama usaha. Menulis judul sendiri menonaktifkan pengaturan otomatis agar teks pilihan pengguna tidak tertimpa. Aktifkan lagi untuk kembali memakai nama usaha. Headline hasil AI dipertahankan sebagai teks khusus, sementara brand/footer tetap mengikuti nama yang diketik.

**Hangat/Rapi** mengatur tipografi dan susunan. **Terang/Gelap** mengatur seluruh palet: latar, teks, tombol, garis, katalog, bidang input, dan footer. Empat kombinasi tersedia tanpa memanggil AI. Pilihan yang sama ikut ke HTML mandiri dan draft browser. Draft lama yang belum mempunyai field theme dipulihkan sebagai Terang; tidak perlu menghapus draft lama.

## Dokumen hasil AI atau PRD

1. Buka **Sudah punya brief atau PRD? Impor dokumen**.
2. Pilih `.md`, `.markdown`, `.txt` UTF-8, atau tempel teks dari AI.
3. Isi asli tampil lengkap dan jumlah karakter terlihat. Batas 20.000 karakter serta 80.000 byte (80 KB); file terlalu besar ditolak, tidak dipotong diam-diam. PDF/Word perlu diekspor menjadi Markdown/teks.
4. Pilih **Baca bagian berlabel** untuk pembacaan lokal tanpa AI, atau **Baca dengan AI** untuk dokumen bebas jika key server sudah tersedia.
5. Tinjau informasi, nomor, harga, dan tanggal dengan dokumen asli. Formulir tidak berubah sebelum **Terapkan ke formulir**.
6. Bagian yang ditemukan mengganti kolom terkait; kolom lain dipertahankan. Teks draft sebelumnya direset agar tidak membawa copy usaha lama. Unduh versi lama terlebih dahulu bila diperlukan.
7. Lengkapi informasi yang belum ada, buat draft, lalu edit dan unduh seperti biasa.

**Batal**, penerapan dokumen, atau Hapus Draft membersihkan dokumen asal dari state halaman. File asal tidak disimpan di server atau localStorage. Informasi yang sudah diterapkan ke formulir mengikuti aturan penyimpanan draft lokal yang sama. Jika pengguna mengubah isi dokumen setelah hasil dibaca, hasil tinjauan lama dibatalkan agar tidak menerapkan pembacaan yang sudah tidak cocok.

Mode lokal mengenali label atau heading seperti Nama usaha, Deskripsi usaha, WhatsApp bisnis, Lokasi, Jam operasional, Jenis usaha, Desain, dan Warna tampilan. Katalog dapat memakai tabel Nama | Harga | Deskripsi. Kolom terlalu panjang tidak diterapkan dan diberi penjelasan; dokumen asli tetap utuh. Lebih dari delapan item diberi pemberitahuan agar pengguna menentukan mana yang akan dipakai.

Gunakan [contoh MD](../public/examples/brief-website.md), yang juga tersedia melalui tombol unduh di builder. Berikan contoh ini kepada AI Anda agar hasilnya mudah diimpor secara lokal. Contoh instruksi kepada AI:

> Baca seluruh sumber yang saya berikan. Susun brief mengikuti heading dan tabel contoh Markdown ini. Isi hanya informasi yang dinyatakan; biarkan bagian yang belum diketahui kosong. Jangan menebak harga, nomor, jadwal, alamat, atau klaim bisnis. Beri tahu saya informasi apa yang masih perlu dilengkapi. Gunakan deskripsi spesifik usaha dengan bahasa Indonesia yang ringkas.

## Pembacaan AI dan batas keamanan

`POST /api/website-briefs/import` menerima teks lengkap, tanpa unggahan file biner. Endpoint memakai CSRF, tidak menyimpan dokumen, serta berbagi batas 3/menit dan 20/jam dengan generasi draft, per sesi dan IP. Batas body transport impor 128 KiB untuk menampung JSON-escaped text; field document tetap dibatasi 20.000 karakter. Endpoint generasi tetap 32 KiB.

`StructuredDocumentClient` menangani transport provider yang dipakai generator dan importer; lokal kini memakai Sumopod. `WebsiteBriefImporter` memakai prompt dan skema terpisah. Model diminta membaca seluruh dokumen sebagai data, mengabaikan instruksi yang mencoba mengubah aturan, dan mengembalikan informasi terstruktur. Output impor dibatasi 4096 token dan divalidasi kembali; output tidak lengkap atau tidak sesuai ditolak, bukan ditampilkan sebagai sukses.

Nama usaha/item, URL, harga, nomor dan tanggal hasil ekstraksi diperiksa terhadap sumber. Pemeriksaan ini membantu menolak informasi yang tidak ditemukan; pengguna tetap harus memeriksa makna dan kecocokan detailnya. Tidak ada jaminan bahwa semua kalimat AI benar hanya karena lolos skema.

Pembacaan lokal tidak mengirim dokumen ke backend/provider. Pembacaan AI mengirim seluruh teks setelah tombolnya ditekan; UI menjelaskannya sebelum tindakan. Jangan menyertakan secret/API key atau data pelanggan. Timeout/error tidak menghapus dokumen dan formulir.

Dokumen tidak diubah menjadi HTML mentah, dieksekusi sebagai kode, atau dipakai untuk mengambil URL. Renderer tetap memakai dua desain terkurasi dengan empat pilihan kombinasi warna. Tidak ada penambahan statistik/testimoni/gambar palsu atau dekorasi AI otomatis dari dokumen.

Impor AI live melalui Sumopod Flash Lite sudah diuji dengan dokumen fiktif kecil dan validasi fakta. Mode lokal memakai file MD nyata; kegagalan dan kasus lain diuji terpisah dengan mock. Lihat [bukti Sumopod](klikweb-sumopod.md).
