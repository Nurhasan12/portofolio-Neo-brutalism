API & Integrasi
================

Routes / Endpoints
- UI admin utama dikelola oleh Livewire component; tidak ada API REST khusus untuk sertifikat kecuali aksi Livewire.
- Untuk mengunduh file sertifikat, gunakan URL yang dihasilkan `Storage::url($file_path)`.

Ekstraksi teks (AI)
- Provider utama: Groq (`GROQ_API_KEY`), dengan fallback scaffolding untuk OpenRouter dan Anthropic.
- Payload yang dikirim ke provider berisi teks mentah hasil parse PDF (jika ada) dan instruksi prompt untuk mengekstrak fields: `name`, `holder_name`, `organizer_name`, `credential_id`, `issued_at`, `expired_at`.
- Response harus dinormalisasi ke JSON sebelum disimpan.

Validasi & Error Handling
- Komponen Livewire menampilkan `error` message apabila proses ekstraksi atau penyimpanan gagal.
- Untuk diagnosis provider AI, periksa log (`storage/logs/laravel.log`) — ekstraksi menulis HTTP status dan body response saat error.
