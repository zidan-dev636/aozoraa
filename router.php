<?php
// Local PHP development server router. Only static assets are exposed.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
if (strpos($path, "\0") !== false || strpos($path, '\\') !== false || preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $path)) { http_response_code(404); exit; }
if (preg_match('~^/\.|^/(?:app|database|php|api|scripts|dist)(?:/|$)|^/(?:config\.php|router\.php|reset-password\.php|README[^/]*|PANDUAN[^/]*|START\.bat|START-SERVER\.ps1|server-check\.php|STOP\.bat|\.htaccess)$~i', $path)) { http_response_code(404); exit; }
if (getenv('AOZORA_DATABASE_URL') && preg_match('~^/public/storage/((?:[a-zA-Z0-9_-]+/)*cloud_[a-f0-9]{32}\.(?:jpg|png|gif|webp))$~D',$path,$m)) { $_GET['path']=$m[1]; $_SERVER['REQUEST_URI']='/cloud-media?'.http_build_query($_GET); $path='/cloud-media'; }
if (preg_match('~^/(?:public|theme)/~', $path)) {
    $file = realpath(__DIR__ . $path);
    if ($file && is_file($file) && strpos($file, __DIR__ . DIRECTORY_SEPARATOR) === 0 && preg_match('~\.(?:css|js|mjs|png|jpe?g|gif|webp|ico|svg|woff2?|ttf|eot|otf|map|avif)$~i', $file)) return false;
    http_response_code(404); exit;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
require __DIR__ . '/index.php';
