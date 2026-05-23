Troubleshooting & Known Issues
=============================

1) `composer require smalot/pdfparser` gagal
- Penyebab umum: versi PHP tidak cocok, ekstensi PHP yang dibutuhkan tidak terpasang, atau repo/packagist unreachable.
- Solusi: jalankan `composer diagnose`, pastikan PHP >= 8.1, dan pasang ekstensi `fileinfo`, `mbstring`.

2) File tidak muncul/terhapus setelah `deleteCertificate`
- Pastikan storage link dibuat: `php artisan storage:link`.
- Periksa path yang disimpan di DB (`file_path`) dan cek `storage/app/public/certificates`.

3) Ekstraksi AI gagal (401 Unauthorized)
- Periksa nilai API key di `.env` dan `config/services.php`.
- Lihat `storage/logs/laravel.log` untuk badan respons HTTP dan pesan error.

4) Livewire state tidak update di UI
- Pastikan event emitted atau properti public di component Livewire di-update.
- Gunakan browser console dan network tab untuk melihat request Livewire.

5) Migrasi gagal
- Baca pesan error dan periksa koneksi DB serta hak akses user DB.
