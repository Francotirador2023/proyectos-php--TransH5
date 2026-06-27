<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

/**
 * Controlador de Autenticación
 * Gestiona el inicio de sesión, el cierre y la protección contra ataques CSRF.
 */
class AuthController extends Controller {

    /**
     * Muestra la vista de Login
     */
    public function showLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Si ya está autenticado, redirigir al panel de administración
        if (isset($_SESSION['user'])) {
            $this->redirect('dashboard');
        }

        $csrfToken = $this->generateCsrfToken();
        $this->render('auth/login', ['csrfToken' => $csrfToken, 'error' => null]);
    }

    /**
     * Procesa la petición POST de inicio de sesión
     */
    public function login() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $data = $this->getRequestData();
        $csrfTokenReceived = $data['csrf_token'] ?? '';

        // Validar token CSRF para seguridad
        if (!$this->validateCsrfToken($csrfTokenReceived)) {
            $newToken = $this->generateCsrfToken();
            $this->render('auth/login', [
                'csrfToken' => $newToken,
                'error' => 'Falsificación de petición detectada (Token CSRF inválido).'
            ]);
            return;
        }

        $username = trim($data['usuario'] ?? '');
        $password = trim($data['password'] ?? '');

        // Validar credenciales
        $user = User::login($username, $password);

        if ($user) {
            // Guardar usuario en sesión
            $_SESSION['user'] = $user;
            
            // Regenerar ID de sesión para prevenir Session Hijacking
            session_regenerate_id(true);

            $this->redirect('dashboard');
        } else {
            $newToken = $this->generateCsrfToken();
            $this->render('auth/login', [
                'csrfToken' => $newToken,
                'error' => 'Las credenciales ingresadas son incorrectas.'
            ]);
        }
    }

    /**
     * Cierra la sesión activa y destruye las cookies de sesión
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
        $this->redirect('login');
    }
}
