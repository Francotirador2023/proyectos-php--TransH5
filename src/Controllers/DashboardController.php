<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Quote;

/**
 * Controlador del Panel Administrativo (Dashboard)
 * Resguarda el acceso mediante sesión y recopila KPIs para mostrarlos en el panel.
 */
class DashboardController extends Controller {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Control de Acceso: Redirigir si no hay sesión activa
        if (!isset($_SESSION['user'])) {
            $this->redirect('login');
        }
    }

    /**
     * Muestra la pantalla principal con métricas financieras e inventario
     */
    public function index() {
        $stats = Quote::getStats();
        $this->render('dashboard', [
            'stats' => $stats,
            'user'  => $_SESSION['user']
        ]);
    }
}
