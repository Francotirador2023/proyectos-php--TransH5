<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Quote;
use App\Models\Material;

/**
 * Controlador de Cotizaciones
 * Procesa listados, creación física, validación de formularios y actualización de estados.
 */
class QuoteController extends Controller {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Control de Acceso: Redirigir si no hay sesión
        if (!isset($_SESSION['user'])) {
            $this->redirect('login');
        }
    }

    /**
     * Muestra la lista histórica de cotizaciones
     */
    public function index() {
        $quotes = Quote::all();
        $this->render('quotes/index', [
            'quotes' => $quotes,
            'user'   => $_SESSION['user']
        ]);
    }

    /**
     * Muestra el formulario para crear una cotización
     */
    public function showCreate() {
        $aislamientos = Material::getByCategory('aislamiento');
        $unidadesFrio = Material::getByCategory('unidad_frio');
        $csrfToken = $this->generateCsrfToken();

        $this->render('quotes/create', [
            'aislamientos' => $aislamientos,
            'unidadesFrio' => $unidadesFrio,
            'csrfToken'    => $csrfToken,
            'error'        => null
        ]);
    }

    /**
     * Procesa el envío del formulario para registrar una cotización
     */
    public function create() {
        $data = $this->getRequestData();
        $csrfTokenReceived = $data['csrf_token'] ?? '';

        // Validar CSRF
        if (!$this->validateCsrfToken($csrfTokenReceived)) {
            $this->redirect('quotes/create');
            return;
        }

        // Validación Backend estricta (Buenas prácticas de desarrollo)
        $errors = [];
        if (empty($data['cliente_nombre'])) {
            $errors[] = "El nombre del cliente es requerido.";
        }
        if (empty($data['cliente_telefono'])) {
            $errors[] = "El teléfono de contacto es requerido.";
        }
        if (empty($data['furgon_largo']) || floatval($data['furgon_largo']) <= 0) {
            $errors[] = "El largo del furgón debe ser un valor positivo.";
        }
        if (empty($data['furgon_ancho']) || floatval($data['furgon_ancho']) <= 0) {
            $errors[] = "El ancho del furgón debe ser un valor positivo.";
        }
        if (empty($data['furgon_alto']) || floatval($data['furgon_alto']) <= 0) {
            $errors[] = "El alto del furgón debe ser un valor positivo.";
        }
        if (empty($data['material_aislamiento_id'])) {
            $errors[] = "Debe seleccionar un tipo de aislamiento térmico.";
        }
        if (empty($data['unidad_frio_id'])) {
            $errors[] = "Debe seleccionar una unidad de refrigeración.";
        }

        if (!empty($errors)) {
            $aislamientos = Material::getByCategory('aislamiento');
            $unidadesFrio = Material::getByCategory('unidad_frio');
            $csrfToken = $this->generateCsrfToken();
            
            $this->render('quotes/create', [
                'aislamientos' => $aislamientos,
                'unidadesFrio' => $unidadesFrio,
                'csrfToken'    => $csrfToken,
                'error'        => implode("<br>", $errors)
            ]);
            return;
        }

        // Asignar el ID de sesión del usuario logueado como vendedor de la cotización
        $data['usuario_id'] = $_SESSION['user']['id'];

        try {
            Quote::create($data);
            $this->redirect('quotes');
        } catch (\Exception $e) {
            $aislamientos = Material::getByCategory('aislamiento');
            $unidadesFrio = Material::getByCategory('unidad_frio');
            $csrfToken = $this->generateCsrfToken();
            
            $this->render('quotes/create', [
                'aislamientos' => $aislamientos,
                'unidadesFrio' => $unidadesFrio,
                'csrfToken'    => $csrfToken,
                'error'        => "Error de persistencia: " . $e->getMessage()
            ]);
        }
    }

    /**
     * Actualiza el estado de la cotización (Aprobada / Rechazada)
     */
    public function updateStatus() {
        $data = $this->getRequestData();
        $id = $data['id'] ?? null;
        $status = $data['status'] ?? null;

        if ($id && in_array($status, ['Aprobado', 'Rechazado'])) {
            Quote::updateStatus($id, $status);
        }

        $this->redirect('quotes');
    }
}
