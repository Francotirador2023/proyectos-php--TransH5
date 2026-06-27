<?php
// Configurar almacenamiento de sesiones local para evitar problemas de permisos de escritura en Windows (WampServer)
$sessionPath = dirname(__DIR__) . '/sessions';
if (!file_exists($sessionPath)) {
    mkdir($sessionPath, 0777, true);
}
session_save_path($sessionPath);

// ========================================================
// PUNTO DE ENTRADA ÚNICO (FRONT CONTROLLER)
// ========================================================

// 🔒 Establecer directivas de seguridad básicas mediante Cabeceras HTTP
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Iniciar Autocargador PSR-4 nativo de la aplicación
require_once dirname(__DIR__) . '/src/Core/Autoloader.php';
\App\Core\Autoloader::register();

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\QuoteController;
use App\Controllers\Api\MaterialApiController;

$router = new Router();

// ========================================================
// CONFIGURACIÓN DE RUTA DE LA APLICACIÓN
// ========================================================

// Autenticación
$router->get('/', [AuthController::class, 'showLogin']);
$router->get('login', [AuthController::class, 'showLogin']);
$router->post('login', [AuthController::class, 'login']);
$router->get('logout', [AuthController::class, 'logout']);

// Panel de Control
$router->get('dashboard', [DashboardController::class, 'index']);

// Cotizaciones de Furgones Refrigerados
$router->get('quotes', [QuoteController::class, 'index']);
$router->get('quotes/create', [QuoteController::class, 'showCreate']);
$router->post('quotes/create', [QuoteController::class, 'create']);
$router->post('quotes/update-status', [QuoteController::class, 'updateStatus']);

// Endpoints de la API RESTful (Servicios Web en JSON)
$router->get('api/materiales', [MaterialApiController::class, 'getMateriales']);
$router->post('api/cotizar', [MaterialApiController::class, 'calculate']);

// Resolver y despachar la ruta actual
$router->resolve();
