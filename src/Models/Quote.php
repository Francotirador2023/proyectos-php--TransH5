<?php
namespace App\Models;

use App\Core\Database;

/**
 * Modelo de Cotizaciones
 * Maneja los cálculos de ingeniería para cotizaciones y las sentencias SQL correspondientes.
 */
class Quote {

    /**
     * Retorna todas las cotizaciones con el detalle cruzado del vendedor y componentes
     */
    public static function all() {
        $db = Database::getConnection();
        $sql = "SELECT c.*, 
                       u.nombre as vendedor_nombre,
                       m1.nombre as aislamiento_nombre,
                       m2.nombre as unidad_frio_nombre
                FROM cotizaciones c
                JOIN usuarios u ON c.usuario_id = u.id
                JOIN materiales m1 ON c.material_aislamiento_id = m1.id
                JOIN materiales m2 ON c.unidad_frio_id = m2.id
                ORDER BY c.created_at DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene indicadores y KPI agregados para el panel de control
     */
    public static function getStats() {
        $db = Database::getConnection();
        
        $totalQuotes = $db->query("SELECT COUNT(*) FROM cotizaciones")->fetchColumn();
        $totalRevenue = $db->query("SELECT SUM(precio_estimado) FROM cotizaciones WHERE estado = 'Aprobado'")->fetchColumn() ?: 0.00;
        $pendingQuotes = $db->query("SELECT COUNT(*) FROM cotizaciones WHERE estado = 'Pendiente'")->fetchColumn();
        $approvedQuotes = $db->query("SELECT COUNT(*) FROM cotizaciones WHERE estado = 'Aprobado'")->fetchColumn();

        return [
            'total_quotes' => $totalQuotes,
            'total_revenue' => $totalRevenue,
            'pending_quotes' => $pendingQuotes,
            'approved_quotes' => $approvedQuotes
        ];
    }

    /**
     * Registra una nueva cotización calculando automáticamente su coste estimado
     */
    public static function create($data) {
        $db = Database::getConnection();
        
        // Calcular el costo total en base a dimensiones y componentes de refrigeración
        $precioEstimado = self::calculatePrice(
            $data['furgon_largo'],
            $data['furgon_ancho'],
            $data['furgon_alto'],
            $data['material_aislamiento_id'],
            $data['unidad_frio_id']
        );

        $sql = "INSERT INTO cotizaciones 
                (cliente_nombre, cliente_telefono, furgon_largo, furgon_ancho, furgon_alto, temperatura_requerida, material_aislamiento_id, unidad_frio_id, precio_estimado, usuario_id) 
                VALUES 
                (:cliente_nombre, :cliente_telefono, :furgon_largo, :furgon_ancho, :furgon_alto, :temperatura_requerida, :material_aislamiento_id, :unidad_frio_id, :precio_estimado, :usuario_id)";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':cliente_nombre'          => htmlspecialchars(strip_tags($data['cliente_nombre'])),
            ':cliente_telefono'        => htmlspecialchars(strip_tags($data['cliente_telefono'])),
            ':furgon_largo'            => floatval($data['furgon_largo']),
            ':furgon_ancho'            => floatval($data['furgon_ancho']),
            ':furgon_alto'             => floatval($data['furgon_alto']),
            ':temperatura_requerida'   => htmlspecialchars(strip_tags($data['temperatura_requerida'])),
            ':material_aislamiento_id' => intval($data['material_aislamiento_id']),
            ':unidad_frio_id'          => intval($data['unidad_frio_id']),
            ':precio_estimado'         => $precioEstimado,
            ':usuario_id'              => intval($data['usuario_id'])
        ]);

        return $db->lastInsertId();
    }

    /**
     * Algoritmo de cálculo de precio estimado de furgón térmico
     * 1. Superficie de caja térmica (en m²) = 2 * (L*W + L*H + W*H)
     * 2. Costo aislamiento = Superficie * Precio base del Panel seleccionado
     * 3. Costo motor = Precio de Unidad de Frío seleccionada
     * 4. Estructura y mano de obra = Costo fijo ($1,500.00)
     */
    public static function calculatePrice($largo, $ancho, $alto, $aislamientoId, $unidadFrioId) {
        $aislamiento = Material::findById($aislamientoId);
        $unidadFrio = Material::findById($unidadFrioId);

        if (!$aislamiento || !$unidadFrio) {
            throw new \Exception("Componentes no encontrados en la base de datos.");
        }

        // 1. Superficie en metros cuadrados del furgón
        $superficie = 2 * (($largo * $ancho) + ($largo * $alto) + ($ancho * $alto));

        // 2. Costo del aislamiento térmico
        $costoAislamiento = $superficie * $aislamiento['precio_base'];

        // 3. Costo del motor de frío
        $costoUnidadFrio = $unidadFrio['precio_base'];

        // 4. Mano de obra calificada, perfiles de aluminio y ensamblaje local
        $costoFijoEnsamblaje = 1500.00;

        return round($costoAislamiento + $costoUnidadFrio + $costoFijoEnsamblaje, 2);
    }

    /**
     * Actualiza el estado de una cotización (Aprobada / Rechazada)
     */
    public static function updateStatus($id, $status) {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE cotizaciones SET estado = :estado WHERE id = :id");
        return $stmt->execute([
            ':estado' => $status,
            ':id'     => intval($id)
        ]);
    }
}
