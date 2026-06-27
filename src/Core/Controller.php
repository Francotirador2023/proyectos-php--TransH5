<?php
namespace App\Core;

/**
 * Controlador Base (Superclase)
 * Proporciona métodos para renderizar vistas con layouts, retornar JSON y utilidades de seguridad (CSRF).
 */
class Controller {
    
    /**
     * Renderiza una vista HTML inyectándola en el layout común
     */
    protected function render($view, $data = []) {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $baseDir = dirname($scriptName);
        $baseDir = str_replace('\\', '/', $baseDir);
        $baseDir = ($baseDir === '/' || $baseDir === '\\' || $baseDir === '.') ? '' : $baseDir;

        $data['baseDir'] = $baseDir;

        // Extraer los datos para que estén accesibles como variables en la vista
        extract($data);

        // Iniciar almacenamiento en búfer de la vista específica
        ob_start();
        $viewFile = dirname(__DIR__) . "/Views/{$view}.php";
        
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "<p style='color:red;'>Error: Vista <b>{$view}</b> no encontrada.</p>";
        }
        
        $content = ob_get_clean();

        // Renderizar el layout global con el contenido inyectado
        require dirname(__DIR__) . "/Views/layout/header.php";
        echo $content;
        require dirname(__DIR__) . "/Views/layout/footer.php";
    }

    /**
     * Retorna una respuesta JSON estructurada para consumo de APIs
     */
    protected function json($data, $statusCode = 200) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Redirección HTTP que respeta dinámicamente la carpeta de ejecución actual
     */
    protected function redirect($path) {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $baseDir = dirname($scriptName);
        $baseDir = str_replace('\\', '/', $baseDir);
        
        $path = ltrim($path, '/');
        if ($baseDir === '/' || $baseDir === '\\' || $baseDir === '.') {
            header("Location: /{$path}");
        } else {
            header("Location: {$baseDir}/{$path}");
        }
        exit;
    }

    /**
     * Retorna el cuerpo de la petición (soporta formularios y peticiones JSON)
     */
    protected function getRequestData() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (stripos($contentType, 'application/json') !== false) {
                $rawBody = file_get_contents('php://input');
                return json_decode($rawBody, true) ?? [];
            }
            return $_POST;
        }
        return $_GET;
    }

    /**
     * Genera y almacena un token CSRF único en la sesión del usuario para formularios
     */
    protected function generateCsrfToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Valida el token CSRF enviado para prevenir vulnerabilidades de falsificación
     */
    protected function validateCsrfToken($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
