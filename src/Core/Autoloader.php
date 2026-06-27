<?php
namespace App\Core;

/**
 * Autocargador compatible con el estándar PSR-4
 * Registra de forma dinámica las clases cargadas bajo el namespace App\
 */
class Autoloader {
    public static function register() {
        spl_autoload_register(function ($class) {
            // El prefijo del namespace de nuestra aplicación
            $prefix = 'App\\';

            // Carpeta base correspondiente al prefijo del namespace (src/)
            $baseDir = dirname(__DIR__) . '/';

            // ¿La clase utiliza este prefijo de namespace?
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) {
                // No utiliza nuestro prefijo de namespace, dejamos que otros autoloaders lo busquen
                return;
            }

            // Obtener el nombre relativo de la clase
            $relativeClass = substr($class, $len);

            // Reemplazar el separador de namespace por el separador de directorios e incorporar la extensión .php
            $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

            // Si el archivo existe, cargarlo
            if (file_exists($file)) {
                require $file;
            }
        });
    }
}
