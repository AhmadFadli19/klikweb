# Google AI: authorization key, Argon, dan Carbon

Diperiksa 4 Desember 2026. Key Google disimpan hanya pada `.env` lokal yang diabaikan Git. Awalan `AQ.` adalah format authorization key Google yang sah; pemeriksaan awalan yang sebelumnya menolak format ini sudah diperbaiki pada transport builder.

## Hasil aktual

- Daftar model resmi Google: HTTP 200. Argon, Carbon, dan Neon tercantum.
- Uji generasi dan impor MD dengan `gemini-4-argon`: HTTP 404. Google menyatakan Argon tidak lagi tersedia untuk pengguna baru dan meminta memakai `gemini-4-carbon`.
- Uji fixture yang sama dengan `gemini-4-carbon`: HTTP 429. Respons menyebut kuota Free Tier 0 input token/menit dan 0 request/hari.
- Tidak ada hasil draft/impor Google yang diklaim berhasil. Tidak ada retry atau perpindahan provider otomatis.

Karena akses generasi Google belum tersedia pada proyek ini, provider lokal aktif tetap Sumopod: Flash 3.8 untuk draft serta impor, yang sudah lulus pengujian live sebelumnya. Key Google tetap siap dipakai setelah pemilik mengatur billing/kuota pada proyek Google yang sesuai. Pengaturan billing tidak diubah oleh Codex.

## Konfigurasi setelah kuota siap

```dotenv
GEMINI_API_KEY=
WEBSITE_BUILDER_PROVIDER=gemini
WEBSITE_BUILDER_MODEL=gemini-4-carbon
WEBSITE_BUILDER_IMPORT_MODEL=gemini-4-carbon
WEBSITE_BUILDER_ENDPOINT=https://generativelanguage.googleapis.com/v1beta/interactions
WEBSITE_BUILDER_THINKING_LEVEL=low
WEBSITE_BUILDER_MAX_TOKENS=4096
```

Isi key di konfigurasi privat, lalu `php artisan config:clear`. Jangan menambahkan konfigurasi Google ini bersamaan dengan model Sumopod berawalan `gemini/` pada provider Google langsung. Pilihan thinking di server menerima low, medium, high dan tidak diterima dari browser.

Transport Google memakai header `x-goog-api-key`, schema, `store=false`, serta pemeriksaan output yang sama ketatnya dengan provider lainnya. Default model ketika memilih provider Google tanpa override kini Carbon. Aplikasi tidak akan mencoba billing, mengganti paket, atau menjalankan retry/fallback tersembunyi.

## Model AI, login pengguna, dan SSH

Key ini dipakai backend untuk model AI. Login Google pengguna memerlukan konfigurasi Google Identity/OAuth tersendiri. Prototipe builder saat ini belum memerlukan akun pengguna dan dapat diintegrasikan ke sistem auth pemilik pada pengembangan berikutnya. SSH dipakai untuk akses/deployment server, bukan untuk mengidentifikasi pengguna produk. Integrasi login atau koneksi SSH tidak dilakukan pada perubahan ini. Chatbot legacy tetap integrasi terpisah.

## Sumber resmi

- [Gemini API keys](https://aistudio.google.com/docs/api-key): standard key dan authorization key; prefix bukan alasan menolak key.
- [Gemini 4 Argon](https://aistudio.google.com/docs/models/gemini-4-argon): status deprecation dan pengalihan ke Carbon mulai 15 Desember 2026. Penolakan untuk pengguna baru juga dikonfirmasi API saat pengujian.
- [Interactions API](https://aistudio.google.com/api-reference/interactions-api/create-interaction): konfigurasi thinking dan output terstruktur.
- [Sign in with Google](https://developers.google.com/identity/gsi/web/guides/overview): autentikasi pengguna yang terpisah dari key model AI.
