<div align="center">

# 🎬 AOZORA CINEMA

**Film & Series Streaming Management System**

Platform katalog dan streaming film berbasis PHP dengan dashboard admin, dukungan Movie dan Serial TV, serta integrasi video embed.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Neon-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)
![Vercel](https://img.shields.io/badge/Vercel-Deployment-000000?style=for-the-badge&logo=vercel&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-Local-003B57?style=for-the-badge&logo=sqlite&logoColor=white)

[🌐 Live Website](https://aozora.den-zidan.my.id/) · [GitHub Repository](https://github.com/zidan-dev636/aozoraa)

</div>

---

## 📖 Tentang Proyek

AOZORA Cinema adalah aplikasi pengelolaan katalog film dan serial TV berbasis CodeIgniter. Aplikasi mendukung pengelolaan kategori, genre, poster, deskripsi, episode, dan sumber pemutaran video melalui dashboard administrator. Dapat dijalankan secara lokal menggunakan PHP Portable dan SQLite atau di-deploy ke Vercel dengan Neon PostgreSQL.

## ✨ Fitur

- Katalog film dan serial TV dengan 16 kategori dan 25 genre bawaan pada instalasi baru.
- Pemilihan satu kategori dan beberapa genre untuk setiap judul.
- Dashboard admin untuk menambah, mengedit, dan mengelola film serta video.
- Movie tanpa pengisian episode manual dan Serial TV dengan banyak episode (patch Movie terbaru).
- Dukungan URL embed, iframe DoodStream, dan beberapa server pemutaran.
- Tema sky blue dengan mode terang dan gelap.
- Kompresi thumbnail di browser dan validasi ukuran upload (patch terbaru).
- Sitemap dan URL berbasis slug.
- Database lokal SQLite dan database cloud Neon PostgreSQL.
- Endpoint diagnostik `/healthz`.

## 🛠️ Teknologi

| Komponen | Teknologi |
| --- | --- |
| Backend | PHP 8.3, CodeIgniter 3 |
| Frontend | HTML, CSS, JavaScript, tema Velixsnime |
| Database lokal | SQLite |
| Database produksi | Neon PostgreSQL |
| Build aset | Node.js |
| Hosting | Vercel dengan runtime komunitas `vercel-php@0.7.4` |
| Video | URL embed / iframe |

## 📂 Struktur Proyek

```text
aozoraa/
├── api/index.php             # Entry point Vercel
├── app/
│   ├── application/          # Controller, model, konfigurasi
│   └── system/               # Core CodeIgniter
├── database/                 # SQL inisialisasi dan SQLite lokal
├── scripts/build-static.cjs  # Build aset statis
├── theme/                    # Tema frontend dan backend
├── .env.example              # Contoh environment variables
├── config.php                # Konfigurasi aplikasi
├── index.php                 # Entry point aplikasi
├── router.php                # Router lokal
├── START.bat                 # Menjalankan server Windows
└── vercel.json               # Konfigurasi deployment
```

Folder database merupakan bagian paket distribusi lokal dan tidak harus tersedia pada repository publik.

## 🚀 Instalasi Lokal (Windows)

1. Clone repository atau ekstrak paket source code lengkap.

   ```bash
   git clone https://github.com/zidan-dev636/aozoraa.git
   cd aozoraa
   ```

2. Unduh [PHP Portable 8.3 x64 NTS](https://windows.php.net/download/) dan ekstrak ke folder `php/` sehingga `php/php.exe` tersedia. Aktifkan ekstensi yang dibutuhkan, termasuk SQLite untuk mode lokal.
3. Siapkan database SQLite dari paket lokal tepercaya apabila tidak disertakan dalam repository.
4. Jalankan `START.bat` dan buka alamat yang ditampilkan (biasanya `http://127.0.0.1:8095`).
5. Buka `/admin/auth/login` dan gunakan akun admin yang telah disiapkan. Ganti password sebelum publikasi.

## ☁️ Deployment ke Vercel

### 1. Database Neon

- Buat database baru di [Neon](https://neon.com/).
- Jalankan `database/neon-init.sql` dari paket lokal melalui SQL Editor untuk instalasi baru saja.
- Salin connection string PostgreSQL direct/non-pooled dengan SSL.
- Untuk instalasi yang sudah berjalan, backup database dan jangan mengulang inisialisasi SQL.

### 2. Environment Variables

Tambahkan pada **Vercel → Project Settings → Environment Variables**:

| Variable | Keterangan |
| --- | --- |
| `AOZORA_DATABASE_URL` | Connection string Neon PostgreSQL |
| `AOZORA_BASE_URL` | URL HTTPS website (opsional sesuai konfigurasi bawaan) |

Contoh placeholder, bukan kredensial aktif:

```env
AOZORA_DATABASE_URL=postgresql://USER:PASSWORD@HOST/DATABASE?sslmode=require
AOZORA_BASE_URL=https://your-project.vercel.app
```

### 3. Deploy

1. Import repository GitHub ke [Vercel](https://vercel.com/).
2. Pilih Framework Preset **Other**.
3. Gunakan root directory yang memuat `vercel.json`.
4. Gunakan konfigurasi build bawaan: `node scripts/build-static.cjs`, output `dist`.
5. Klik Deploy.
6. Periksa `/healthz`, lalu buka `/admin/auth/login`.

Runtime PHP yang digunakan adalah runtime komunitas; kompatibilitas deployment perlu diuji. Database lokal dan cloud tidak otomatis tersinkronisasi.

## 🎞️ Cara Menambahkan Film dan Serial

1. Login ke dashboard admin.
2. Buka **Kelola Film → Tambah Film**.
3. Isi judul, kategori, genre, poster, dan deskripsi, lalu simpan.
4. Buka **Daftar Film → List Video → New Video**.
5. Pilih tipe video:

| Tipe | Pengaturan |
| --- | --- |
| Movie | Masukkan URL embed; tidak perlu mengisi episode apabila patch Movie telah terpasang. |
| Serial TV / Series | Masukkan nomor episode dan URL embed video. |

6. Tambahkan server video lain jika diperlukan, lalu Publish.

Kategori katalog dan tipe pemutaran video merupakan pengaturan yang terpisah. Gunakan hanya URL video yang Anda miliki atau berhak distribusikan. Integrasi DoodStream menggunakan embed, bukan upload melalui API akun atau proxy video.

## 🩹 Troubleshooting

| Masalah | Pemeriksaan |
| --- | --- |
| HTTP 413 | Kompres thumbnail sebelum submit; pastikan patch upload terpasang. |
| HTTP 404 streaming | Periksa slug, tipe video, dan ketersediaan episode. |
| HTTP 500 | Periksa Runtime Logs Vercel dan hasil `/healthz`. |
| Movie tidak tampil | Pastikan patch Movie terpasang dan video berhasil disimpan. |
| Database gagal terhubung | Periksa environment variable, SSL, dan konfigurasi Neon. |
| Video embed gagal | Periksa URL embed, status video, HTTPS, dan kebijakan penyedia. |

## 🔒 Keamanan

- Jangan commit `.env`, kredensial, database aktif, dump SQL berisi data sensitif, atau file backup ZIP.
- Ganti password admin bawaan sebelum membuka akses publik.
- Gunakan HTTPS dan backup database secara berkala.
- Nonaktifkan endpoint diagnostik apabila sudah tidak diperlukan.
- Lakukan audit keamanan dan pengujian end-to-end sebelum penggunaan produksi.

## 📚 Dokumentasi Tambahan

Dokumen berikut tersedia dalam paket source code apabila disertakan dalam repository:

- `README-CINEMA.md` — panduan aplikasi Cinema.
- `README-VERCEL.md` — deployment Vercel.
- `README-VERCEL-PC.md` — panduan Windows dan Vercel.
- `README-DOODSTREAM.txt` — integrasi video embed.

## 📌 Status Pengembangan

Proyek dalam pengembangan. Patch Movie dan upload 413 tersedia secara terpisah; fitur terkait memerlukan pemasangan patch tersebut. Keberhasilan seluruh alur login, CRUD, dan pemutaran video perlu diverifikasi pada deployment aktif.

## 🤝 Kontribusi

Laporan bug dan saran pengembangan dapat diajukan melalui GitHub Issues apabila tersedia. Sertakan langkah reproduksi dan pesan error tanpa kredensial atau data sensitif.

## ⚖️ Lisensi & Hak Cipta

Lisensi proyek belum dinyatakan dalam README ini. Hak cipta framework, tema, dan komponen pihak ketiga mengikuti ketentuan masing-masing. AOZORA Cinema ditujukan untuk pengelolaan konten milik sendiri, berlisensi, atau domain publik; tidak menyediakan sumber film otomatis.

---

<div align="center">

**AOZORA CINEMA**

Maintained by [zidan-dev636](https://github.com/zidan-dev636)

⭐ Star repository ini jika bermanfaat.

</div>
