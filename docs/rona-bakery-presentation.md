# Rona Bakery — halaman presentasi

Halaman mandiri dibuat langsung dari brief Rona Bakery yang diberikan pemilik. File `public/demo/rona-bakery/index.html` memuat CSS dan JavaScript sendiri, tanpa build, API AI, font luar, foto produk, atau database. Bisa dibuka offline dan dipindahkan ke hosting statis.

Alamat setelah release diperbarui: `https://klikweb.blog/demo/rona-bakery/index.html`.

Tujuh produk, harga, satuan, isi paket, jadwal PO H-1 pukul 17.00 WIB, kebutuhan custom H-3, jam operasional, dan ketentuan pengiriman mengikuti brief. Filter kategori, FAQ, menu HP, dan penyusunan pesan contoh dapat dicoba. Karena nomor WhatsApp belum diberikan, tidak ada tautan WhatsApp aktif; status draft dan pemesanan belum aktif dinyatakan di halaman. Ini halaman presentasi khusus, bukan bukti alur generasi AI builder telah selesai.

Update pada SSH Hostinger:

```sh
cd ~/domains/klikweb.blog/public_html
git fetch origin
git merge --ff-only origin/main
php artisan optimize:clear
```

Jika salah satu perintah Git gagal, jangan menghapus upload atau mereset repo. Tidak ada migrasi, pemasangan paket, atau konfigurasi key tambahan untuk halaman ini. Sebelum dipakai menerima pesanan pelanggan, tambahkan nomor resmi yang dikonfirmasi pemilik dan aktifkan tautan kontaknya.
