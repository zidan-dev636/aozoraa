# AOZORA Cinema — Vercel

1. Buat database Neon baru. Jalankan database/neon-init.sql sekali di Neon SQL Editor. Akun admin telah disiapkan dengan password yang diminta (lihat percakapan). Untuk database lama yang sudah kompatibel, gunakan database/neon-update-admin.sql saja; semua sesi akan diakhiri.
2. Upload project ke repositori GitHub private. Jangan unggah folder database (SQL memuat hash password; simpan lokal), php, .env, atau ZIP.
3. Import repositori di Vercel, Framework Preset Other, root folder yang memuat vercel.json. Build dan output mengikuti konfigurasi.
4. Tambahkan AOZORA_DATABASE_URL berisi connection string Neon direct/non-pooled dengan SSL. AOZORA_BASE_URL opsional, berisi URL HTTPS domain Vercel.
5. Deploy, lalu akses /admin/auth/login dengan username admin atau admin@admin.com.
6. Ganti password sebelum membuka akses publik.

Backend PHP memakai runtime komunitas vercel-php@0.7.4; deployment nyata belum diuji. Lihat README-VERCEL-PC.md untuk batasan dan pengujian.
