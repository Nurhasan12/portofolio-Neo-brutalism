Routes Penting
===============

Frontend (publik)
- `/` — halaman utama (`resources/views/welcome.blade.php` atau Livewire landing page `app/Livewire/LandingPage.php`).
- `/projects` — daftar proyek (implementasi mungkin di routes/web.php sebagai route ke controller atau Livewire).

Admin
- Prefix `/admin` atau route yang dilindungi middleware `auth` untuk mengakses Livewire admin components.
- Livewire component untuk sertifikat didaftarkan di view admin; lihat `routes/web.php` untuk rute spesifik.

API / File
- File sertifikat disajikan via storage public URL: `Storage::url($file_path)`.

Untuk melihat semua route

```
php artisan route:list
```
