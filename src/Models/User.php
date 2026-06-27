<?php
namespace App\Models;

use App\Core\Database;

/**
 * Modelo de Usuario
 * Representa las operaciones y consultas a la tabla 'usuarios'.
 */
class User {

    /**
     * Busca un usuario por su nombre de usuario en la base de datos
     */
    public static function findByUsername($username) {
        $db = Database::getConnection();
        // Sentencia preparada para mitigar inyecciones SQL
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1");
        $stmt->execute([':usuario' => $username]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Valida el inicio de sesión comparando la contraseña cifrada
     */
    public static function login($username, $password) {
        $user = self::findByUsername($username);
        
        // Uso de password_verify para comparar de forma segura el hash de bcrypt
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']); // Evitar almacenar el hash en sesión por seguridad
            return $user;
        }
        
        return null;
    }
}
