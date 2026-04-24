<?php
/**
 * GymPro SaaS — Front Controller
 * Todas las peticiones pasan por aquí via .htaccess
 */

// Autoload
require_once __DIR__ . '/../app/Core/Autoloader.php';

use App\Core\Session;
use App\Core\Database;
use App\Core\Router;

// Configuración
$appConfig = require __DIR__ . '/../config/app.php';
date_default_timezone_set($appConfig['timezone']);

if ($appConfig['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// Iniciar sesión
Session::start();

// Verificar instalación — si no hay SuperAdmin, forzar instalador
try {
    $db = Database::getInstance();
    $superadmin = $db->fetch(
        "SELECT COUNT(*) AS total FROM usuarios u JOIN roles r ON u.rol_id = r.id WHERE r.nombre = 'superadmin'"
    );

    $uri = '/' . trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

    if ((!$superadmin || $superadmin->total == 0) && !str_starts_with($uri, '/installer')) {
        header('Location: /installer');
        exit;
    }
} catch (\PDOException $e) {
    // DB no existe — redirigir al instalador
    $uri = '/' . trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if (!str_starts_with($uri, '/installer')) {
        header('Location: /installer');
        exit;
    }
}

// Cargar rutas
$router = new Router();
require __DIR__ . '/../routes/web.php';

// Despachar
$router->dispatch(
    $_SERVER['REQUEST_URI'],
    $_SERVER['REQUEST_METHOD']
);
