Modul & Fitur Utama
====================

1) Autentikasi & Authorization
- Laravel Fortify digunakan untuk otentikasi. Periksa `app/Actions/Fortify` dan `app/Providers/FortifyServiceProvider.php`.

2) Proyek
- Model: `app/Models/Project.php`
- Migration: `database/migrations/2026_05_17_071329_create_projects_table.php`
- Views publik: `resources/views/pages` (lihat halaman proyek untuk tampilan publik)
- Admin: CRUD melalui Livewire atau Controllers (periksa `app/Http/Controllers` dan `resources/views/livewire`)

3) Sertifikat
- Model: `app/Models/CertificatesModel.php`
- Livewire component: `app/Livewire/admin/Certificates.php`
- View admin: `resources/views/livewire/admin/certificates.blade.php`
- Penyimpanan file: `storage/app/public/certificates`

4) Profil Pengguna
- Model: `app/Models/User.php`
- Validasi profile di `app/Concerns/ProfileValidationRules.php`

5) Integrasi AI
- Layanan ekstraksi teks ada pada Livewire component; provider dikonfigurasikan di `config/services.php`.
- Pastikan API keys di `.env`.

6) Jobs / Queues (jika ada)
- Jika ekstraksi atau pemrosesan besar di-offload, konfigurasi queue berada di `config/queue.php`.

7) Testing
- Tests ada di folder `tests/` menggunakan Pest.
