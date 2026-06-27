<?php
namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Material;
use App\Models\Quote;

/**
 * Controlador API RESTful para Materiales y Cálculos Dinámicos
 * Expone endpoints en formato JSON que pueden ser consumidos por el cliente Frontend vía AJAX/Fetch.
 */
class MaterialApiController extends Controller {

    /**
     * Endpoint: GET /api/materiales
     * Retorna el listado completo de materiales y componentes
     */
    public function getMateriales() {
        try {
            $materiales = Material::all();
            $this->json([
                'status' => 'success',
                'data'   => $materiales
            ]);
        } catch (\Exception $e) {
            $this->json([
                'status'  => 'error',
                'message' => 'Error al obtener catálogo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Endpoint: POST /api/cotizar
     * Calcula de forma interactiva y asíncrona el desglose del presupuesto del furgón térmico
     */
    public function calculate() {
        $data = $this->getRequestData();
        
        $largo = floatval($data['largo'] ?? 0);
        $ancho = floatval($data['ancho'] ?? 0);
        $alto = floatval($data['alto'] ?? 0);
        $aislamientoId = intval($data['aislamiento_id'] ?? 0);
        $unidadFrioId = intval($data['unidad_frio_id'] ?? 0);

        // Validación de parámetros de entrada
        if ($largo <= 0 || $ancho <= 0 || $alto <= 0 || $aislamientoId <= 0 || $unidadFrioId <= 0) {
            $this->json([
                'status'  => 'error',
                'message' => 'Parámetros de dimensiones o identificadores de componentes incorrectos.'
            ], 400);
            return;
        }

        try {
            // Invocar el cálculo del precio mediante la regla de negocio del Modelo
            $precioTotal = Quote::calculatePrice($largo, $ancho, $alto, $aislamientoId, $unidadFrioId);
            
            // Obtener detalles adicionales para armar un desglose detallado en el cliente
            $aislamiento = Material::findById($aislamientoId);
            $unidadFrio = Material::findById($unidadFrioId);
            
            $superficie = 2 * (($largo * $ancho) + ($largo * $alto) + ($ancho * $alto));
            $costoAislamiento = $superficie * $aislamiento['precio_base'];

            $this->json([
                'status' => 'success',
                'data'   => [
                    'dimensiones' => [
                        'largo' => $largo,
                        'ancho' => $ancho,
                        'alto'  => $alto,
                        'superficie_total_m2' => round($superficie, 2)
                    ],
                    'desglose' => [
                        'costo_aislamiento_paneles' => round($costoAislamiento, 2),
                        'costo_unidad_refrigeracion' => floatval($unidadFrio['precio_base']),
                        'costo_ensamblaje_estructura' => 1500.00
                    ],
                    'total_estimado' => $precioTotal
                ]
            ]);
        } catch (\Exception $e) {
            $this->json([
                'status'  => 'error',
                'message' => 'Error al calcular cotización: ' . $e->getMessage()
            ], 500);
        }
    }
}
