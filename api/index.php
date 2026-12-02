<?php
chdir(dirname(__DIR__));
if (!getenv('AOZORA_DATABASE_URL')) { http_response_code(503); exit('Configure AOZORA_DATABASE_URL in Vercel.'); }
// Vercel rewrite forwards the original path as a route capture.
$path = isset($_GET['__aoz_path']) ? '/'.ltrim((string)$_GET['__aoz_path'],'/') : (parse_url($_SERVER['REQUEST_URI'] ?? '/',PHP_URL_PATH) ?: '/');
unset($_GET['__aoz_path']);
if (preg_match('~^/public/storage/((?:[a-zA-Z0-9_-]+/)*cloud_[a-f0-9]{32}\.(?:jpg|png|gif|webp))$~D',$path,$m)) { $path='/cloud-media'; $_GET['path']=$m[1]; }
elseif (preg_match('~^/(?:app|database|php|scripts|api|theme|public)(?:/|$)|^/\.~i',$path)) { http_response_code(404); exit; }
$_SERVER['SCRIPT_NAME']='/index.php'; $_SERVER['PHP_SELF']='/index.php'; $_SERVER['SCRIPT_FILENAME']=getcwd().'/index.php';
$_SERVER['REQUEST_URI']=$path.($_GET?'?'.http_build_query($_GET):''); $_SERVER['QUERY_STRING']=http_build_query($_GET);
require 'index.php';
