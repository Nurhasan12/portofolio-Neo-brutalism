Portofolio App
================

Ringkasan singkat proyek: aplikasi Laravel + Livewire untuk mengelola sertifikat (unggah, ekstraksi teks via AI, simpan metadata, hapus file).

Fitur utama
- Upload sertifikat PDF (otomatis via ekstraksi teks atau input manual)
- Integrasi provider AI (Groq utama; scaffolding untuk OpenRouter/Anthropic)
- Penyimpanan file di disk `public` (folder `certificates`)
- UI admin berbasis Livewire untuk manajemen sertifikat

Teknologi
- PHP (Laravel)
- Livewire
- Vite (assets)
- Groq / OpenRouter / Anthropic (opsional) untuk ekstraksi teks

Quickstart (development)
1. Clone repository
   - `git clone <repo-url>`
2. Install PHP dependensi
   - `composer install`
3. Install Node dependensi dan bangun assets
   - `npm install`
   - `npm run dev` (atau `npm run build` untuk produksi)
4. Salin file environment
   - `cp .env.example .env` lalu isi nilai environment (lihat `docs/setup.md`)
5. Buat symbolic link storage
   - `php artisan storage:link`
6. Jalankan migrasi
   - `php artisan migrate`
7. Jalankan server
   - `php artisan serve`

Menjalankan test
- `./vendor/bin/pest` atau `php artisan test`

Dokumentasi lengkap ada di folder `docs/`.

Dokumentasi tambahan (seluruh proyek)
- `docs/overview.md` — gambaran umum aplikasi dan tujuan fitur.
- `docs/modules.md` — penjelasan modul utama (Projects, Certificates, Users, Livewire components, Actions).
- `docs/routes.md` — daftar route penting dan tujuan mereka.
- `docs/commands.md` — perintah yang sering dipakai selama development dan deployment.
- `docs/troubleshooting.md` — masalah umum dan cara memperbaikinya.

Jika Anda butuh bantuan tambahan untuk konfigurasi provider AI atau instalasi dependensi native, lihat `docs/setup.md`.
