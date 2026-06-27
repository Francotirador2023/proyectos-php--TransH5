<?php
namespace App\Models;

use App\Core\Database;

/**
 * Modelo de Materiales/Equipamiento
 * Maneja las consultas del catálogo de materiales y unidades de refrigeración.
 */
class Material {

    /**
     * Retorna todo el catálogo de componentes ordenado por categoría
     */
    public static function all() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM materiales ORDER BY categoria, nombre");
        return $stmt->fetchAll();
    }

    /**
     * Busca un material/componente específico por su ID
     */
    public static function findById($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM materiales WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Filtra los materiales por una categoría específica
     */
    public static function getByCategory($category) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM materiales WHERE categoria = :categoria ORDER BY nombre");
        $stmt->execute([':categoria' => $category]);
        return $stmt->fetchAll();
    }
}
