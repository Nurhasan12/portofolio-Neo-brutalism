Development Guide
=================

Running the app locally
- Jalankan server PHP built-in:

```
php artisan serve
```

- Jalankan asset dev server (Vite):

```
npm run dev
```

Testing
- Unit & feature tests menggunakan Pest/Laravel:

```
./vendor/bin/pest
```

Code style & linting
- Gunakan `pint` untuk format kode PHP (tersedia dalam repo):

```
./vendor/bin/pint
```

Livewire notes
- Komponen utama admin ada di `app/Livewire/admin/Certificates.php`.
- Blade view terkait di `resources/views/livewire/admin/certificates.blade.php`.
- Perubahan state Livewire dimiliki di server-side; gunakan browser devtools dan Laravel logs untuk debug.

Debugging
- Periksa log Laravel: `storage/logs/laravel.log`
- Untuk masalah dependensi Composer, jalankan `composer diagnose`.
