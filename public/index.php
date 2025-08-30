<?php
define('BASE_PATH', dirname(__DIR__));

require_once dirname(__DIR__) . '/core/Database.php';

try {
    $pdo = Database::connect();
    echo "✅ الاتصال بقاعدة البيانات ناجح!";
} catch (PDOException $e) {
    echo "❌ فشل الاتصال بقاعدة البيانات: " . $e->getMessage();
}
session_start();

// define('BASE_PATH', dirname(__DIR__));

$config = require BASE_PATH . '/config/config.php';

spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . '/core/' . $class . '.php',
        BASE_PATH . '/app/controllers/' . $class . '.php',
        BASE_PATH . '/app/models/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) { require_once $path; return; }
    }
});

$router = new Router($config);

require BASE_PATH . '/routes/web.php';

$router->dispatch(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), $_SERVER['REQUEST_METHOD']);
