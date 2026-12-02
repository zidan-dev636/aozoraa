<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$db = new SQLite3(__DIR__.'/database/velixsnime.sqlite', SQLITE3_OPEN_READWRITE);
echo "Masukkan email admin: "; $email = trim(fgets(STDIN));
echo "Masukkan password baru (tanpa batas panjang minimum, terlihat di terminal): "; $pass = rtrim(fgets(STDIN), "\r\n");
if ($pass === "") exit("Password tidak boleh kosong.\n");
$q=$db->prepare("UPDATE users SET password=:p WHERE email=:e AND role='admin'"); $q->bindValue(':p',password_hash($pass,PASSWORD_BCRYPT),SQLITE3_TEXT); $q->bindValue(':e',$email,SQLITE3_TEXT); $q->execute();
echo $db->changes() ? "Password berhasil diubah.\n" : "Email admin tidak ditemukan.\n";
