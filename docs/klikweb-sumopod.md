# Sumopod AI — konfigurasi dan verifikasi lokal

Diperbarui 4 Desember 2026. Key pengguna disimpan hanya pada `.env` lokal yang diabaikan Git, dengan permission 0600. Tidak ada key di source, bundle frontend, dokumentasi, atau hasil pengujian. Tidak ada deployment produksi.

## Model dan tugas

| Tugas | ID model yang dikonfirmasi API Sumopod |
| --- | --- |
| Menyusun teks draft website | `gemini/gemini-3.8-flash` |
| Membaca dan mengekstrak MD/PRD | `gemini/gemini-3.8-flash` |

Pemilihan model berlangsung di server. Setelah permintaan prioritas kualitas, kedua tugas memakai Flash 3.8. Flash Lite 3.5 tetap tersedia sebagai pilihan manual untuk ekstraksi, dan telah lulus uji live pada konfigurasi sebelumnya. Tidak ada fallback model atau retry otomatis yang menambah panggilan tanpa tindakan pengguna. Chatbot FAQ lama masih terpisah; konfigurasi ini mengaktifkan generator website dan pembaca dokumen.

```dotenv
WEBSITE_BUILDER_PROVIDER=sumopod
SUMOPOD_API_KEY=
WEBSITE_BUILDER_MODEL=gemini/gemini-3.8-flash
WEBSITE_BUILDER_IMPORT_MODEL=gemini/gemini-3.8-flash
WEBSITE_BUILDER_ENDPOINT=https://ai.sumopod.com/v1/chat/completions
WEBSITE_BUILDER_CONNECT_TIMEOUT=10
WEBSITE_BUILDER_TIMEOUT=25
WEBSITE_BUILDER_MAX_TOKENS=2048
```

Isi SUMOPOD_API_KEY melalui konfigurasi privat server, kemudian jalankan `php artisan config:clear` (atau cache ulang konfigurasi pada proses deployment). Contoh tidak berisi credential. Import memakai batas output 4096 token, sementara generasi memakai WEBSITE_BUILDER_MAX_TOKENS yang dibatasi aplikasi ke 512–4096.

`StructuredDocumentClient` mendukung Sumopod Chat Completions dan integrasi Gemini langsung yang sebelumnya ada. Format Sumopod menggunakan Authorization Bearer dan `response_format.json_schema` dengan strict schema. Aplikasi tetap memvalidasi setiap output. Jawaban yang terpotong, bukan JSON, menambah field, atau tidak sesuai batas ditolak.

Credential hanya dapat dikirim ke endpoint resmi yang sesuai provider. Redirect dinonaktifkan. Endpoint, model, dan key tidak diterima dari browser. Respons error provider tidak diteruskan mentah ke pengguna atau log. Limiter dan CSRF tetap berlaku.

Satu request berisi satu percakapan baru; aplikasi tidak meneruskan ID riwayat atau data sesi lain. Parameter `store=false` tetap digunakan khusus integrasi Gemini langsung. Aplikasi tidak mengklaim parameter atau kebijakan retensi Gemini berlaku pada Sumopod.

## Bukti pengujian live

Daftar model `/v1/models` mengembalikan 200 dan kedua ID di atas. Pengujian fitur menggunakan informasi usaha fiktif, bukan informasi pelanggan:

- Flash: HTTP 200, `finish_reason=stop`, draft lolos `DraftSchemaValidator`, versi skema 1 dan satu item sesuai brief.
- Flash Lite: HTTP 200, `finish_reason=stop`, impor MD lolos validasi. Nama usaha, harga integer Rp150.000, serta tema gelap sesuai dokumen sumber.
- Waktu observasi satu fixture: 6,33 detik untuk draft dan 1,12 detik untuk impor. Angka ini bukan benchmark atau jaminan waktu layanan.

Metadata uji awal (Flash untuk draft, Lite untuk impor): [sumopod-live-results.json](sumopod-live-results.json). Uji tambahan impor Flash: [sumopod-flash-import-results.json](sumopod-flash-import-results.json). Metadata hanya berisi model, status, pemeriksaan fakta, token usage fixture, dan waktu; tidak ada key atau isi dokumen pengguna.

Pada percobaan awal terdapat cURL 28 **Resolving timed out** sebelum respons model. Waktu koneksi dinaikkan dari 5 ke 10 detik dengan total timeout tetap 25 detik, lalu kedua pengujian fitur berhasil. Satu probe JSON kecil ke Flash juga berhasil. Token diagnostik tidak valid dipakai untuk pemeriksaan jaringan tanpa mengirim key pengguna. Tidak ada retry otomatis yang dipasang untuk menyembunyikan kegagalan DNS.

Pemeriksaan browser mengonfirmasi tombol Buat Draft dengan AI dan Baca dengan AI aktif pada server lokal, tanpa request generasi tambahan. Tes mock terpisah memeriksa pemetaan model, header, schema, output terpotong, error yang mungkin memuat key, serta penolakan endpoint asing. Pemindaian source dan aset yang dapat dilacak Git menemukan 0 salinan key.

Tes live ini membuktikan dua fixture kecil, bukan seluruh kemungkinan PRD, semua ukuran dokumen, ketahanan beban, atau kualitas seluruh copy. Jalur error dan batas pemakaian tetap diuji dengan mock.

## Sumber resmi yang diperiksa

- [OpenAI-compatible API Sumopod](https://docs.sumopod.com/guides/ai/openai-compatible-api): base URL, format chat completions, dan autentikasi.
- [Using Sumopod AI in Your Application](https://docs.sumopod.com/guides/ai/use-ai-in-app): penyimpanan key di environment aplikasi.
- [Changing the AI Model](https://docs.sumopod.com/guides/ai/change-model): pemilihan ID model yang tersedia.

ID kedua model serta keberhasilan JSON schema juga diverifikasi langsung pada API menggunakan akun pengguna, tanpa menerbitkan credential.
