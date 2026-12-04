# Desain, palet, dan gambar — chat-v5

Setelah mengirim cerita atau MD, pilih **Desain & gambar** di kartu draft. Panel pengaturan berada di samping preview; di HP panel berada di atas preview. Perubahan tampil langsung tanpa panggilan AI. Untuk mengubah website yang sudah online, klik **Perbarui website online** sesudah menutup preview.

| Parameter | Pilihan dan penggunaan |
| --- | --- |
| Template | Editorial Hangat: kuliner, bakery, kerajinan; serif dan katalog dua kolom. Studio Profesional: jasa/company profile; judul tegas dan layanan berurutan. Impact Modern: digital/kreatif; hero kuat dan kartu katalog. |
| Palet | Otomatis mengikuti jenis usaha, atau Terracotta, Forest, Ocean, Indigo, Rose, Slate. Mengatur latar, teks, aksen, dan permukaan bersama-sama. |
| Warna utama | Pemilih warna kustom. Teks tombol memilih hitam/putih berdasarkan kontras; warna judul kecil dan fokus tetap terbaca. |
| Mode | Terang atau gelap, berlaku untuk seluruh halaman. |
| Jarak | Lega atau Ringkas. |
| Sudut | Halus atau Tegas. |
| Tombol utama | Maksimal 60 karakter; menuju katalog atau bagian kontak yang tersedia. |
| Logo | Identitas pada header serta favicon pada hosting/HTML unduhan. |
| Foto utama | Gambar hero dan deskripsi alternatif maksimal 120 karakter. Tanpa foto, tampilkan pilihan layanan/produk dari data nyata. |

AI berperan sebagai web designer dengan parameter yang benar-benar didukung aplikasi. AI menyesuaikan arahan visual dengan jenis usaha, mempertahankan fakta bisnis, dan tidak mengarang foto, portofolio, rating, harga, atau testimoni. Revisi lewat chat seperti `Ganti palet jadi forest`, `Ubah warna utama jadi #24564A`, dan `Ganti template jadi impact` juga tersedia. Permintaan kompleks memakai AI dengan konteks draft; gambar dan akses kelola publikasi tidak disertakan.

Tambahkan bagian berikut ke MD untuk memilih desain sejak awal:

```md
## Desain
Studio Profesional

## Palet warna
Indigo

## Warna tampilan
Terang

## Jarak elemen
Lega

## Sudut elemen
Halus

## Teks tombol utama
Jelajahi layanan
```

## Pengolahan gambar

PNG, JPG, WebP diterima melalui pemilih gambar, maksimal 5 MB per berkas awal. Logo dioptimalkan menjadi PNG maksimum 512 piksel dan 120 KiB; foto menjadi WebP maksimum 1.600 piksel dan 400 KiB. Metadata sumber tidak disalin. SVG, ICO, GIF, dan URL gambar eksternal tidak diterima; ekspor logo menjadi PNG dahulu.

Hasil optimasi berupa data URI di draft dan JSON publikasi privat di storage. Server memeriksa ukuran, MIME sebenarnya, dan dimensi gambar, dengan batas decoded logo 128 KiB/foto 448 KiB. Maksimum body publikasi 1 MiB. HTML unduhan mandiri menyertakan gambar tanpa ketergantungan file eksternal. Logo/foto menjadi publik saat pemilik menekan hosting. AI tidak menerima isi gambar; analisis gambar dan pengeditan gambar oleh AI belum tersedia.

Draft lama di browser dimigrasikan ke pengaturan desain baru. Publikasi lama tanpa `visualVersion: 1` tetap memakai renderer lama sampai pemilik memperbaruinya. Reset chat memulai usaha baru tanpa menghapus website yang sudah diterbitkan.

Build CSS/JS disertakan di Git. Tidak ada dependency atau migrasi database baru. Deployment: jalankan `bash scripts/deploy-hostinger.sh` dari repo hosting. Jangan reset atau menimpa file `.env`, storage publikasi, maupun perubahan lokal server.
