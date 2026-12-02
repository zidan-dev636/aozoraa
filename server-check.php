<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
foreach (['sqlite3','mbstring','gd','curl','openssl','fileinfo'] as $e) { if (!extension_loaded($e)) exit(1); }
$db = new SQLite3(__DIR__.'/database/velixsnime.sqlite', SQLITE3_OPEN_READWRITE);
if ($db->querySingle('PRAGMA integrity_check') !== 'ok') exit(2);
