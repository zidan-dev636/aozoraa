/*<?php

// Debugging Vercel
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', '/dev/stderr');
ini_set('display_errors', '0');

error_log('[AOZORA] PHP Version: ' . PHP_VERSION);
error_log('[AOZORA] PostgreSQL: ' .
    (extension_loaded('pgsql') ? 'AVAILABLE' : 'NOT AVAILABLE'));

register_shutdown_function(function () {
    $error = error_get_last();

    if ($error && in_array($error['type'], [
        E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR
    ])) {
        error_log('[AOZORA FATAL] ' . $error['message']
            . ' in ' . $error['file']
            . ' on line ' . $error['line']);
    }
});

chdir(dirname(__DIR__));

if (!getenv('AOZORA_DATABASE_URL')) {
    error_log('[AOZORA] DATABASE_URL NOT FOUND');
    http_response_code(503);
    exit('Configure AOZORA_DATABASE_URL in Vercel.');
}

error_log('[AOZORA] DATABASE_URL FOUND');

// Vercel rewrite
$path = isset($_GET['__aoz_path'])
    ? '/' . ltrim((string) $_GET['__aoz_path'], '/')
    : (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

unset($_GET['__aoz_path']);

if (preg_match('~^/public/storage/((?:[a-zA-Z0-9_-]+/)*cloud_[a-f0-9]{32}\.(?:jpg|png|gif|webp))$~D', $path, $m)) {
    $path = '/cloud-media';
    $_GET['path'] = $m[1];
} elseif (preg_match('~^/(?:app|database|php|scripts|api|theme|public)(?:/|$)|^/\.~i', $path)) {
    http_response_code(404);
    exit;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = getcwd() . '/index.php';

$_SERVER['REQUEST_URI'] = $path
    . ($_GET ? '?' . http_build_query($_GET) : '');

$_SERVER['QUERY_STRING'] = http_build_query($_GET);

error_log('[AOZORA] Loading main application');

try {
    require 'index.php';
} catch (Throwable $e) {
    error_log('[AOZORA EXCEPTION] ' . $e->getMessage()
        . ' in ' . $e->getFile()
        . ' on line ' . $e->getLine());

    http_response_code(500);
    exit('Internal Server Error');
}*/

<?php

http_response_code(200);
header('Content-Type: text/plain');

echo "PHP Runtime: OK\n";
echo "PHP Version: " . PHP_VERSION . "\n";

echo "PostgreSQL: " .
    (extension_loaded('pgsql') ? 'OK' : 'MISSING') . "\n";

echo "Database ENV: " .
    (getenv('AOZORA_DATABASE_URL') ? 'OK' : 'MISSING') . "\n";

echo "Main index.php: " .
    (is_file(dirname(__DIR__) . '/index.php') ? 'OK' : 'MISSING') . "\n";