<?php
/**
 * Configuración de rutas para Caler
 * Define las rutas absolutas para evitar problemas de inclusión
 */

// Definir la ruta raíz del proyecto
define('CALER_ROOT', dirname(__DIR__));

// Definir rutas a directorios importantes
define('CALER_INCLUDES', CALER_ROOT . '/includes');
define('CALER_MODULES', CALER_ROOT . '/modules');
define('CALER_ASSETS', CALER_ROOT . '/assets');

// Función para incluir archivos de manera segura
function caler_require_once($file_path) {
    if (file_exists($file_path)) {
        require_once $file_path;
        return true;
    } else {
        error_log("Caler: No se pudo incluir el archivo: " . $file_path);
        return false;
    }
}

// Función para verificar si un archivo existe
function caler_file_exists($file_path) {
    return file_exists($file_path);
}
?>