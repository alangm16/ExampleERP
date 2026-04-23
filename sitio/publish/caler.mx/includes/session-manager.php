<?php
/**
 * Gestor de Sesiones para Caler - SOLO SESSION PHP
 * Maneja el almacenamiento seguro de datos sensibles del usuario en $_SESSION
 */

class CalerSessionManager {

    /**
     * Inicializa la sesión si no está activa, con parámetros seguros
     */
    public static function initSession() {
        $lifetime = 60 * 60 * 24 * 365; // 1 año
        $domain = $_SERVER['HTTP_HOST'];
        if (strpos($domain, ':') !== false) {
            $domain = explode(':', $domain)[0];
        }
        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
                    $_SERVER['SERVER_PORT'] == 443 ||
                    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => $lifetime,
                'path' => '/',
                'domain' => $domain,
                'secure' => $isSecure,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
        // Renovar la cookie de sesión en cada request (si no se han enviado headers)
        if (!headers_sent()) {
            setcookie(
                session_name(),
                session_id(),
                time() + $lifetime,
                '/',
                $domain,
                $isSecure,
                true
            );
        }
    }

    /**
     * Establece los datos sensibles del usuario en la sesión
     * @param array $userData Datos del usuario
     */
    public static function setUserSession($userData) {
        self::initSession();
        // Acepta array o stdClass
        if (is_object($userData)) {
            $userData = (array) $userData;
        }
        $_SESSION['login_caler'] = true;
        $_SESSION['caler_usuario'] = [
            'ID' => $userData['ID'] ?? $userData['ID_USUARIO'] ?? null,
            'ID_INSTANCIA' => $userData['ID_INSTANCIA'] ?? null,
            'EMAIL' => $userData['EMAIL'] ?? null,
            'USUARIO' => $userData['USUARIO'] ?? null,
            'NOMBRE' => $userData['NOMBRE'] ?? null,
            'APELLIDOS' => $userData['APELLIDOS'] ?? null,
            'TELEFONO' => $userData['TELEFONO'] ?? null,
            'EMPRESA' => $userData['EMPRESA'] ?? null,
            'HASH' => $userData['HASH'] ?? null,
            // Puedes agregar más campos si lo requiere tu proyecto
        ];

         // Guardar el tiempo de la última actividad
        $_SESSION['last_activity'] = time();

        session_write_close(); // Forzar escritura de sesión
        return true;
    }

    /**
     * Obtiene los datos sensibles del usuario desde la sesión
     * @return array|null
     */
    public static function getUserSession() {
        self::initSession();
        if (isset($_SESSION['login_caler']) && $_SESSION['login_caler'] === true) {
            return $_SESSION['caler_usuario'] ?? null;
        }
        return null;
    }

    /**
     * Verifica si el usuario está autenticado
     * @return bool
     */
    public static function isAuthenticated() {
        self::initSession();
        if (!isset($_SESSION['login_caler']) || $_SESSION['login_caler'] !== true) {
            return false;
        }
        if (!isset($_SESSION['caler_usuario']) || empty($_SESSION['caler_usuario'])) {
            return false;
        }
        $requiredFields = ['ID', 'EMAIL'];
        foreach ($requiredFields as $field) {
            if (!isset($_SESSION['caler_usuario'][$field]) || empty($_SESSION['caler_usuario'][$field])) {
                return false;
            }
        }
        return true;
    }

    /**
     * Verifica si la sesión expiró por inactividad
     * @param int $timeout Segundos de inactividad permitidos (ej. 900 = 15 min)
     * @return bool true si sigue activa, false si expiró
     */
    public static function validateInactivity($timeout = 60) {
        self::initSession();

        if (!isset($_SESSION['last_activity'])) {
            $_SESSION['last_activity'] = time();
            return true;
        }

        if ((time() - $_SESSION['last_activity']) > $timeout) {
            // Sesión expirada
            self::logout();
            return false;
        }

        // Refrescar tiempo de actividad
        $_SESSION['last_activity'] = time();
        return true;
    }

    /**
     * Valida la integridad de los datos de sesión
     * @return bool
     */
    public static function validateSessionIntegrity() {
        if (!self::isAuthenticated()) {
            return false;
        }
        $userData = $_SESSION['caler_usuario'];
        // Validar que ID sea numérico y mayor a 0
        if (!isset($userData['ID']) || !is_numeric($userData['ID']) || intval($userData['ID']) <= 0) {
            error_log("Caler: ID de usuario inválido: " . ($userData['ID'] ?? 'null'));
            return false;
        }
        // Validar formato de email
        if (!isset($userData['EMAIL']) || !filter_var($userData['EMAIL'], FILTER_VALIDATE_EMAIL)) {
            error_log("Caler: Email inválido: " . ($userData['EMAIL'] ?? 'null'));
            return false;
        }
        return true;
    }

    /**
     * Cierra la sesión del usuario
     */
    public static function logout() {
        self::initSession();
        session_unset();
        session_destroy();
        return true;
    }

    /**
     * Obtiene un dato específico de la sesión del usuario
     * @param string $key
     * @return mixed|null
     */
    public static function getUserData($key) {
        $userData = self::getUserSession();
        return $userData[$key] ?? null;
    }

    /**
 * Verificar si la sesión tiene más de 3 días y cerrarla automáticamente
 */
    public static function verificarExpiracion3Dias() {
        $userData = self::getUserSession();
        $hash = $userData['HASH'] ?? null;

        if (!$hash) return false;

        global $database;
        
        $sessionData = $database->select(
            "TBL_WEBSITE_SESIONES_PUBLICAS",
            "*",
            ["HASH" => $hash, "ACTIVA" => 1]
        );

        if (!empty($sessionData)) {
            $fechaCreacion = strtotime($sessionData[0]['FECHA_CREACION']);
            $ahora = time();
            $tresDias = 3 * 24 * 60 * 60; // 3 días en segundos

            // Si han pasado más de 3 días, cerrar automáticamente
            if (($ahora - $fechaCreacion) > $tresDias) {
                // Marcar como inactiva en BD
                $database->update(
                    "TBL_WEBSITE_SESIONES_PUBLICAS",
                    ["ACTIVA" => 0],
                    ["HASH" => $hash]
                );
                
                // Cerrar sesión PHP
                self::logout();
                return false; // Sesión expirada
            }
        }
        
        return true; // Sesión válida
    }
    

    
}
?>