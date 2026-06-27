<?php
// Configuración de la Base de Datos con Auto-detección Resiliente
// Este mecanismo intenta conectarse de forma inteligente en los puertos habituales
// (3306 y 3308) y contraseñas comunes de desarrollo (vacía y "1234").

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'transfrio_h5');
define('DB_USER', 'root');

class DatabaseConnection {
    private static $instance = null;

    /**
     * Retorna una instancia única de la conexión PDO (Patrón Singleton)
     */
    public static function getConnection() {
        if (self::$instance === null) {
            $cacheFile = __DIR__ . '/db_cache.json';
            $workingConfig = null;

            // 1. Intentar conectar usando la última configuración exitosa en caché (conexión instantánea)
            if (file_exists($cacheFile)) {
                $cached = json_decode(file_get_contents($cacheFile), true);
                if ($cached && isset($cached['host'], $cached['port'], $cached['pass'])) {
                    try {
                        $dsn = "mysql:host=" . $cached['host'] . ";port=" . $cached['port'] . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                        $options = [
                            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                            PDO::ATTR_EMULATE_PREPARES   => false,
                        ];
                        self::$instance = new PDO($dsn, DB_USER, $cached['pass'], $options);
                        return self::$instance;
                    } catch (PDOException $e) {
                        // Si falla la conexión cacheada (e.g. si cambió el entorno), ignoramos y ejecutamos auto-detección
                    }
                }
            }

            // 2. Si no hay caché o falló, ejecutar el ciclo de auto-detección
            $attempts = [
                ['host' => '127.0.0.1', 'port' => '3306', 'pass' => ''],
                ['host' => '127.0.0.1', 'port' => '3308', 'pass' => ''],
                ['host' => '127.0.0.1', 'port' => '3306', 'pass' => '1234'],
                ['host' => '127.0.0.1', 'port' => '3308', 'pass' => '1234'],
                ['host' => 'db',        'port' => '3306', 'pass' => ''], // Entorno Docker
            ];

            $lastException = null;

            foreach ($attempts as $attempt) {
                try {
                    $dsn = "mysql:host=" . $attempt['host'] . ";port=" . $attempt['port'] . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                    $options = [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false, // Usa sentencias preparadas reales del motor
                    ];
                    
                    self::$instance = new PDO($dsn, DB_USER, $attempt['pass'], $options);
                    $workingConfig = $attempt;
                    break; // Conexión exitosa, detenemos los intentos
                } catch (PDOException $e) {
                    $lastException = $e;
                }
            }

            if (self::$instance === null) {
                // Si falla en todos los puertos y contraseñas comunes, arroja el error correspondiente
                throw new Exception("No se pudo establecer la conexión a la base de datos 'transfrio_h5'. " . 
                    "Por favor, verifica que MySQL esté encendido y que el esquema sql haya sido importado. " . 
                    "Detalle: " . $lastException->getMessage());
            }

            // 3. Guardar la configuración que funcionó en un archivo de caché para acelerar las siguientes peticiones
            if ($workingConfig !== null) {
                @file_put_contents($cacheFile, json_encode($workingConfig));
            }
        }
        
        return self::$instance;
    }
}
