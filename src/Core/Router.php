<?php
namespace App\Core;

/**
 * Enrutador de peticiones HTTP
 * Mapea las URIs a los métodos del Controlador respectivo de forma dinámica.
 * Diseñado para ser resiliente a ejecuciones dentro de subcarpetas (WampServer/XAMPP).
 */
class Router {
    private $routes = [];

    /**
     * Registra una ruta GET
     */
    public function get($path, $handler) {
        $this->routes['GET'][$this->formatPath($path)] = $handler;
    }

    /**
     * Registra una ruta POST
     */
    public function post($path, $handler) {
        $this->routes['POST'][$this->formatPath($path)] = $handler;
    }

    /**
     * Limpia y estandariza la ruta
     */
    private function formatPath($path) {
        $path = trim($path, '/');
        return $path === '' ? '/' : $path;
    }

    /**
     * Resuelve la petición HTTP actual y llama al controlador correspondiente
     */
    public function resolve() {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        
        // Estandarizar la URI ignorando subcarpetas físicas (por ejemplo: /propuestas/proyectos php/public/...)
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $baseDir = dirname($scriptName); // ej: /propuestas/proyectos php/public
        
        // Si el directorio base no es el root, removerlo del inicio de la URI
        if ($baseDir !== '/' && $baseDir !== '\\') {
            $baseDir = str_replace('\\', '/', $baseDir);
            if (strpos($uri, $baseDir) === 0) {
                $uri = substr($uri, strlen($baseDir));
            }
        }
        
        // Remover 'index.php' de la URI si se incluye de manera explícita
        if (strpos($uri, '/index.php') === 0) {
            $uri = substr($uri, 10);
        } elseif (strpos($uri, 'index.php') === 0) {
            $uri = substr($uri, 9);
        }
        
        $uri = $this->formatPath($uri);
        $handler = $this->routes[$method][$uri] ?? null;

        if (!$handler) {
            http_response_code(404);
            // Mensaje estilizado para rutas no encontradas
            echo "<div style='font-family:sans-serif; text-align:center; padding:50px;'>";
            echo "<h1 style='color:#ef4444; font-size:48px; margin-bottom:10px;'>404</h1>";
            echo "<p style='color:#64748b; font-size:18px;'>La ruta <b>/" . htmlspecialchars($uri) . "</b> no se encuentra en el servidor.</p>";
            echo "<a href='dashboard' style='color:#2563eb; text-decoration:none; font-weight:bold;'>Ir al Dashboard</a>";
            echo "</div>";
            return;
        }

        // Ejecutar el controlador si el handler es un array [Clase, Metodo]
        if (is_array($handler)) {
            $controllerClass = $handler[0];
            $action = $handler[1];

            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();
                if (method_exists($controller, $action)) {
                    $controller->$action();
                    return;
                }
            }
        }

        http_response_code(500);
        echo "500 Internal Server Error - Error al procesar la ruta.";
    }
}
