Deployment
==========

Contoh langkah deploy (production)
1. Pull dari repository di server produksi.
2. Install dependensi PHP tanpa dev:
   - `composer install --no-dev --optimize-autoloader`
3. Install dan build assets:
   - `npm install`
   - `npm run build`
4. Set environment variables di server (database, `GROQ_API_KEY`, dll).
5. Jalankan migrasi secara paksa:
   - `php artisan migrate --force`
6. Buat storage link (hanya kalau perlu):
   - `php artisan storage:link`
7. Cache config & routes:
   - `php artisan config:cache`
   - `php artisan route:cache`
8. Restart PHP-FPM / web server (nginx, php-fpm) dan worker queue jika ada.

Notes
- Jika menggunakan queue untuk pekerjaan berat (mis. pemrosesan batch), jalankan supervisor untuk worker.
