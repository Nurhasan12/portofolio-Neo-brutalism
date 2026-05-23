Arsitektur & Struktur Kode
==========================

Gambaran umum
- Aplikasi dibangun di atas Laravel (MVC) dengan Livewire untuk interaktivitas frontend tanpa banyak JS kustom.

Komponen utama
- `app/Livewire/admin/Certificates.php` — Livewire component untuk upload, ekstraksi, simpan, dan hapus sertifikat.
- `app/Models/CertificatesModel.php` — Model Eloquent untuk table `certificates`.
- `resources/views/livewire/admin/certificates.blade.php` — UI admin yang menampilkan kartu sertifikat, form upload, dan aksi.
- `database/migrations/` — definisi skema tabel (lihat `2026_05_23_065030_certificates.php` dan migration penambahan `organizer_name`).

Integrasi eksternal
- Provider AI: logika integrasi ada pada service layer / helper di component (memanggil Groq atau provider lain). Hasil ekstraksi dinormalisasi ke JSON.

Penyimpanan file
- Sertifikat disimpan di `storage/app/public/certificates` dan diakses lewat `Storage::disk('public')->url($path)`.

Status sertifikat
- Model menyediakan helper `isExpired()`, `isExpiringSoon()` (2 bulan ke depan), dan `isValid()` untuk klasifikasi status.
