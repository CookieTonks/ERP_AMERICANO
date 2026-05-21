<?php
// BORRAR ESTE ARCHIVO DESPUES DE USAR
define('LARAVEL_START', microtime(true));

$secret = $_GET['key'] ?? '';
if ($secret !== 'cambia-esta-clave-secreta') {
    http_response_code(403);
    die('Forbidden');
}

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$command = $_GET['cmd'] ?? 'migrate --force';

ob_start();
$kernel->call($command);
$output = ob_get_clean();

echo '<pre>' . htmlspecialchars($output) . '</pre>';
