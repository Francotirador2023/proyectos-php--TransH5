<?php
namespace App\Core;

// Cargar la configuración general de base de datos
require_once dirname(dirname(__DIR__)) . '/config/database.php';

/**
 * Capa de abstracción / Adaptador para la conexión de base de datos.
 * Encapsula la clase DatabaseConnection del config.
 */
class Database {
    /**
     * Retorna la conexión PDO activa
     * @return \PDO
     */
    public static function getConnection() {
        return \DatabaseConnection::getConnection();
    }
}
