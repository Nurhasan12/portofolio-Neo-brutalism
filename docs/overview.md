Overview Proyek
===============

Deskripsi singkat
-----------------
Ini adalah situs portofolio berbasis Laravel yang menyediakan backend admin untuk memanage konten (proyek, sertifikat, profil pengguna) serta fitur integrasi AI untuk ekstraksi data dari dokumen (sertifikat PDF). Aplikasi menggunakan Livewire untuk interaktivitas pada sisi frontend tanpa banyak JavaScript kustom.

Tujuan proyek
------------
- Menyediakan cara mudah bagi pemilik portofolio untuk mengunggah dan mengelola bukti sertifikasi dan proyek.
- Menyajikan halaman publik yang menampilkan proyek dan informasi profil.
- Menyediakan admin UI yang responsif untuk CRUD konten.

Pengguna utama
--------------
- Admin (pemilik) — mengelola proyek, sertifikat, dan konten situs.
- Pengunjung publik — melihat halaman portofolio.

Area fungsional utama
---------------------
- Autentikasi: Laravel Fortify digunakan untuk handle login/registration/admin access.
- Management Proyek: CRUD project entries (`app/Models/Project.php`, migrations, views).
- Management Sertifikat: Upload PDF, ekstraksi teks via AI, simpan metadata, hapus file (`app/Livewire/admin/Certificates.php`).
- Profil pengguna: Model `User.php` dan pengaturan profil di Livewire/Controllers.
- Integrasi AI: Service untuk mengirim teks ke Groq/OpenRouter/Anthropic dan menerima JSON terstruktur.
