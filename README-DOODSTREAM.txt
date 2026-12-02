AOZORA - INTEGRASI DOODSTREAM
=================================
Framework asli: CodeIgniter 3.1.11 / PHP / MySQL.
Integrasi menggunakan iframe resmi, bukan API akun atau proxy video.

PENGGUNAAN
1. Upload video yang Anda miliki atau berhak distribusikan ke DoodStream.
2. Buka File Manager DoodStream, pilih video, lalu Get Link / Embed.
3. Login admin Aozora. Masuk Anime List, pilih judul, lalu tambah/edit video.
4. Pada tab Videos, tempel URL embed HTTPS atau kode iframe. Contoh format
   (contoh ID tidak nyata): https://dood.la/e/abc123
5. Gunakan Add More untuk server tambahan. Publish/Update.
6. Buka halaman episode/movie. Klik Play dan pilih server DoodStream.
   Reload memuat ulang server yang sedang dipilih.

Link /d/ standar pada domain DoodStream yang dikenali diubah menjadi /e/.
Untuk protected link atau domain baru gunakan URL embed asli dari File Manager.
Domain baru yang belum dikenali tetap diterima sebagai URL HTTP(S) biasa;
label mungkin Server N, bukan DoodStream. Jangan mengubah domain secara acak.
API key tidak diperlukan untuk iframe. Upload video dan sinkronisasi akun API
langsung dari admin belum termasuk. Tidak ada pengunduhan/proxy konten.

DEPLOY / UPDATE
- Backup semua file website dan database sebelum mengubahnya.
- Untuk update instalasi yang sudah berjalan, timpa enam file berikut saja:
  app/application/helpers/sk4_helper.php
  app/application/controllers/admin/Anime.php
  theme/backend/anime/video_create.php
  theme/backend/anime/video_edit.php
  theme/frontend/velixsnime/episode.php
  theme/frontend/velixsnime/movie.php
- Jangan menimpa config.php atau database aktif. Tidak perlu migrasi SQL.
- Untuk instalasi baru: upload isi folder ZIP ke document root hosting PHP
  dengan Apache rewrite, impor SQL bawaan menggunakan phpMyAdmin, lalu atur
  DB_HOST, DB_USER, DB_PASS, DB_NAME pada config.php.
- SQL asli tersedia di app/application/database_backup/velixsnime.sql.
  Simpan dump SQL di luar document root setelah import, dan jangan publikasikan.
- ZIP asli mempunyai dua salinan source yang identik; paket ini menyimpan
  satu salinan untuk menghindari kebingungan. SQL asli tetap disertakan.
- Gunakan HTTPS. Uji kompatibilitas framework lama pada versi PHP hosting;
  integrasi ini tidak meng-upgrade framework atau memperbaiki semua isu lama.
- Jaga kredensial database/admin; ganti kredensial default sebelum produksi.

VERIFIKASI
Enam file PHP yang diubah lulus php -l. Normalisasi URL diuji lokal.
Pemutaran video aktual, login, dan koneksi MySQL belum diuji pada hosting
karena tidak tersedia video aktif/akses akun/lingkungan server pengguna.
Jika iframe gagal, cek URL embed, status video, kebijakan embed penyedia,
HTTPS, dan apakah DoodStream dapat diakses dari jaringan pengunjung.

REFERENSI
https://help.doodstream.com/en/article/how-to-get-embed-code-altpnu/
https://doodstream.com/api-docs
