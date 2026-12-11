<?php
declare(strict_types=1);

// Încărcare automată: App\Foo\Bar  ->  src/Foo/Bar.php
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

use App\Controllers\NewsletterController;
use App\Controllers\StiriController;
use App\Database;
use App\Response;
use App\Router;

$config = require __DIR__ . '/../src/config.php';

// ----- CORS: permite aplicației Angular să apeleze API-ul -----
header('Access-Control-Allow-Origin: ' . $config['cors_origin']);
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ----- Orice excepție netratată devine un răspuns JSON 500 -----
set_exception_handler(static function (Throwable $e) use ($config): void {
    error_log($e->getMessage());
    $details = $config['debug'] ? ['mesaj' => $e->getMessage()] : [];
    Response::error('Eroare internă de server', 500, $details);
});

// ----- Rute -----
$router = new Router();

$router->add('GET', '/', static fn(array $p) => Response::json([
    'api'       => 'PixelPulse',
    'versiune'  => '1.0',
    'endpoints' => [
        'GET /api/health',
        'GET /api/stiri',
        'GET /api/stiri/top',
        'GET /api/stiri/{id}',
        'POST /api/stiri',
        'PUT /api/stiri/{id}',
        'DELETE /api/stiri/{id}',
        'POST /api/newsletter',
    ],
]));

$router->add('GET', '/api/health', static function (array $p): void {
    Database::connection()->query('SELECT 1');
    Response::json(['status' => 'ok', 'baza_de_date' => 'conectat']);
});

// /api/stiri/top trebuie înregistrată înaintea lui /api/stiri/{id}
$router->add('GET',    '/api/stiri',        static fn(array $p) => (new StiriController())->index());
$router->add('GET',    '/api/stiri/top',    static fn(array $p) => (new StiriController())->top());
$router->add('GET',    '/api/stiri/{id}',   static fn(array $p) => (new StiriController())->show($p['id']));
$router->add('POST',   '/api/stiri',        static fn(array $p) => (new StiriController())->store());
$router->add('PUT',    '/api/stiri/{id}',   static fn(array $p) => (new StiriController())->update($p['id']));
$router->add('DELETE', '/api/stiri/{id}',   static fn(array $p) => (new StiriController())->destroy($p['id']));

$router->add('POST', '/api/newsletter', static fn(array $p) => (new NewsletterController())->subscribe());

// ----- Execută -----
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = $config['base_path'];
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
