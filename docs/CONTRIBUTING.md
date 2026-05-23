Contributing
============

Aturan kontribusi singkat
- Buat branch fitur: `git checkout -b feat/your-feature`
- Ikuti standar commit (mis. conventional commits direkomendasikan)
- Buka PR ke branch `main` atau `develop` (sesuai alur repo)

Local checks
- Jalankan `./vendor/bin/pint` untuk format kode PHP.
- Jalankan test suite: `./vendor/bin/pest`.

Review & CI
- Sertakan deskripsi fitur, langkah reproduksi, dan screenshot bila ada.
- PR akan dicek oleh CI (jika tersedia) dan reviewer.
