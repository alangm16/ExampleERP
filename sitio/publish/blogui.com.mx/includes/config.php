<?php
/**
 * Configuración de rutas para Blogui
 * Define las rutas absolutas para evitar problemas de inclusión
 */

// Definir la ruta raíz del proyecto
define('BLOGUI_ROOT', dirname(__DIR__));

// Definir rutas a directorios importantes
define('BLOGUI_INCLUDES', BLOGUI_ROOT . '/includes');
define('BLOGUI_MODULES', BLOGUI_ROOT . '/modules');
define('BLOGUI_ASSETS', BLOGUI_ROOT . '/assets');

// Función para incluir archivos de manera segura
function blogui_require_once($file_path) {
    if (file_exists($file_path)) {
        require_once $file_path;
        return true;
    } else {
        error_log("Blogui: No se pudo incluir el archivo: " . $file_path);
        return false;
    }
}

// Función para verificar si un archivo existe
function blogui_file_exists($file_path) {
    return file_exists($file_path);
}
?>
