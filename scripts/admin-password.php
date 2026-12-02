<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
echo "Email admin [admin@admin.com]: ";
$email=trim(fgets(STDIN)); if ($email==='') $email='admin@admin.com';
if (!filter_var($email,FILTER_VALIDATE_EMAIL)) exit("Email tidak valid.\n");
echo "Password baru (gunakan password kuat; input terlihat): ";
$password=rtrim(fgets(STDIN),"\r\n"); if ($password==='') exit("Password tidak boleh kosong.\n");
$hash=password_hash($password,PASSWORD_BCRYPT);
$q=function($v){return "'".str_replace("'","''",$v)."'";};
echo "\nSalin SQL berikut ke Neon SQL Editor:\n\nUPDATE users SET password = ".$q($hash)." WHERE email = ".$q($email).";\nDELETE FROM ci_sessions;\n";
