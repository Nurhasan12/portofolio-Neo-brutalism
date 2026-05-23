Setup & Konfigurasi
====================

Persyaratan lingkungan
- PHP 8.1+ (sesuaikan dengan `composer.json`)
- Composer
- Node.js 16+ dan npm
- Ekstensinya: `fileinfo`, `mbstring`, `openssl`, `pdo`, `tokenizer`

Langkah instalasi (development)
1. Clone repo dan masuk ke direktori proyek.
2. Install dependensi PHP
   - `composer install`
3. Install dependensi JS
   - `npm install`
4. Salin file environment
   - `cp .env.example .env` dan isi `APP_KEY`, database, serta kunci API.
   - Untuk Groq: set `GROQ_API_KEY`
   - (opsional) OpenRouter: `OPENROUTER_API_KEY`
   - (opsional) Anthropic: `ANTHROPIC_API_KEY`
5. Generate app key
   - `php artisan key:generate`
6. Buat storage link
   - `php artisan storage:link`
7. Jalankan migrasi
   - `php artisan migrate`

PDF parsing
- Proyek menggunakan `smalot/pdfparser` untuk ekstraksi teks dari PDF. Install:

```
composer require smalot/pdfparser
```

Jika `composer require` gagal:
- Periksa versi PHP dan ekstensi yang diperlukan.
- Lihat output `composer` untuk pesan tentang dependensi native.

Environment variables penting
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `GROQ_API_KEY` — kunci API Groq (digunakan sebagai provider utama)
- `OPENROUTER_API_KEY` — (opsional) kunci OpenRouter
- `ANTHROPIC_API_KEY` — (opsional) kunci Anthropic

Storage
- File sertifikat disimpan di disk `public` pada folder `certificates`.
- Pastikan `php artisan storage:link` dijalankan sehingga `Storage::url()` menghasilkan URL publik.
