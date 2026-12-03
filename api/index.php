<?php
chdir(dirname(__DIR__));

// Vercel rewrite forwards the original path as a route capture.
$path = isset($_GET['__aoz_path']) ? '/'.ltrim((string)$_GET['__aoz_path'],'/') : (parse_url($_SERVER['REQUEST_URI'] ?? '/',PHP_URL_PATH) ?: '/');
unset($_GET['__aoz_path']);
// Return a minimal diagnostic without exposing database credentials or PHP errors.
if ($path === '/api/health' || $path === '/healthz') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $url = getenv('AOZORA_DATABASE_URL');
    $parts = $url ? parse_url($url) : false;
    $valid = is_array($parts) && isset($parts['host'], $parts['user'], $parts['path']) && in_array($parts['scheme'] ?? '', ['postgres', 'postgresql'], true);
    $files = is_file(__DIR__.'/../index.php') && is_file(__DIR__.'/../app/system/core/CodeIgniter.php');
    $connected = false;
    $schema = false;
    if ($valid && extension_loaded('pgsql')) {
        $quote = static function($v) { return "'".str_replace(["\\", "'"], ["\\\\", "\\'"], $v)."'"; };
        $dsn = 'host='.$quote($parts['host']).' port='.(int)($parts['port'] ?? 5432).' dbname='.$quote(rawurldecode(ltrim($parts['path'], '/'))).' user='.$quote(rawurldecode($parts['user'])).' password='.$quote(rawurldecode($parts['pass'] ?? '')).' sslmode=require connect_timeout=5';
        try {
            $conn = @pg_connect($dsn);
            $connected = $conn !== false;
            if ($connected) {
                $res = @pg_query($conn, "SELECT to_regclass('ci_sessions') IS NOT NULL AS ready");
                $schema = $res && pg_fetch_result($res, 0, 0) === 't';
                pg_close($conn);
            }
        } catch (Throwable $e) { /* Keep details private. */ }
    }
    $ok = $files && $connected && $schema;
    http_response_code($ok ? 200 : 503);
    echo json_encode(['ok'=>$ok,'app_files'=>$files,'database_url_configured'=>(bool)$url,'database_url_valid'=>$valid,'pgsql_available'=>extension_loaded('pgsql'),'database_connected'=>$connected,'session_table_exists'=>$schema]);
    exit;
}
if (!getenv('AOZORA_DATABASE_URL')) { error_log('[AOZORA] Missing database configuration'); http_response_code(503); exit('Service configuration incomplete.'); }
if (!extension_loaded('pgsql')) { error_log('[AOZORA] pgsql extension unavailable'); http_response_code(503); exit('Database driver unavailable.'); }

if (preg_match('~^/public/storage/((?:[a-zA-Z0-9_-]+/)*cloud_[a-f0-9]{32}\.(?:jpg|png|gif|webp))$~D',$path,$m)) { $path='/cloud-media'; $_GET['path']=$m[1]; }
elseif (preg_match('~^/(?:app|database|php|scripts|api|theme|public)(?:/|$)|^/\.~i',$path)) { http_response_code(404); exit; }
$_SERVER['SCRIPT_NAME']='/index.php'; $_SERVER['PHP_SELF']='/index.php'; $_SERVER['SCRIPT_FILENAME']=getcwd().'/index.php';
$_SERVER['REQUEST_URI']=$path.($_GET?'?'.http_build_query($_GET):''); $_SERVER['QUERY_STRING']=http_build_query($_GET);
try { require __DIR__.'/../index.php'; } catch (Throwable $e) { error_log('[AOZORA] Unhandled '.get_class($e).' in '.basename($e->getFile()).':'.$e->getLine()); http_response_code(500); echo 'Application error. Check runtime logs.'; }
