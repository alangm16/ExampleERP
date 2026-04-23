<?php
/**
 * Gestor de Sesiones para Blogui
 * Maneja el almacenamiento seguro de datos sensibles del usuario
 */

class BloguiSessionManager {
    
    /**
     * Inicializa la sesión si no está activa
     */
    public static function initSession() {
        $lifetime = 60 * 60 * 24 * 365; // 1 año
        $domain = $_SERVER['HTTP_HOST'];
        if (strpos($domain, ':') !== false) {
            $domain = explode(':', $domain)[0]; // Elimina el puerto si existe
        }
        
        // Detectar si es HTTPS dinámicamente
        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
                    $_SERVER['SERVER_PORT'] == 443 ||
                    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
        
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => $lifetime,
                'path' => '/',
                'domain' => $domain,
                'secure' => $isSecure, // Dinámico basado en el protocolo
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
        
        // 🔑 Reenviar cookie con nuevo lifetime en cada request (sintaxis clásica)
        if (!headers_sent()) {
            setcookie(
                session_name(),
                session_id(),
                time() + $lifetime,
                '/',
                $domain,
                $isSecure, // Dinámico
                true
            );
        }
    }
    
    
    /**
     * Establece los datos sensibles del usuario en la sesión
     * @param array $userData Datos del usuario del API
     */
    public static function setUserSession($userData) {
        self::initSession();
        
        // Convertir objeto stdClass a array si es necesario
        if (is_object($userData)) {
            $userData = (array) $userData;
        }
        
        // Datos sensibles que van a $_SESSION
        $_SESSION['login_blogui'] = true;
        $_SESSION['usuario'] = [
            'ID' => $userData['ID'] ?? null,
            'ID_INSTANCIA' => $userData['ID_INSTANCIA'] ?? null,
            'EMAIL' => $userData['EMAIL'] ?? null,
            'USUARIO' => $userData['USUARIO'] ?? null,
            'NOMBRE' => $userData['NOMBRE'] ?? null,
            'FOTO_PERFIL' => $userData['FOTO_PERFIL'] ?? null,
            'BIOGRAFIA' => $userData['BIOGRAFIA'] ?? null,
            'INSIGNIA' => $userData['INSIGNIA'] ?? null,
            'LINK_EXTERNO' => $userData['LINK_EXTERNO'] ?? null,
            'NOTIFICACIONES_EMAIL' => $userData['NOTIFICACIONES_EMAIL'] ?? false
        ];
        
        // Forzar escritura de sesión
        session_write_close();
        
        // Datos de conveniencia que van a localStorage y cookies
        $localStorageData = [
            'NOMBRE' => $userData['NOMBRE'] ?? 'Usuario',
            'FOTO_PERFIL' => $userData['FOTO_PERFIL'] ?? null,
            'BIOGRAFIA' => $userData['BIOGRAFIA'] ?? null,
            'INSIGNIA' => $userData['INSIGNIA'] ?? null,
            'LINK_EXTERNO' => $userData['LINK_EXTERNO'] ?? null,
            'NOTIFICACIONES_EMAIL' => $userData['NOTIFICACIONES_EMAIL'] ?? null
        ];
        
        $script = "<script>
            // Sincronizar datos de conveniencia con localStorage
            if (typeof localStorage !== 'undefined') {
                localStorage.setItem('usuario', JSON.stringify(" . json_encode($localStorageData) . "));
            }
            
            // Establecer cookie 'usuario' con datos de conveniencia
            const fechaSet = new Date();
            fechaSet.setFullYear(fechaSet.getFullYear() + 1);
            document.cookie = 'usuario=' + JSON.stringify(" . json_encode($localStorageData) . ") + '; path=/; expires=' + fechaSet.toUTCString() + '; SameSite=Lax';
        </script>";
        
        return $script;
    }
    
    /**
     * Obtiene los datos sensibles del usuario desde la sesión
     * @return array|null Datos del usuario o null si no hay sesión
     */
    public static function getUserSession() {
        self::initSession();
        
        if (isset($_SESSION['login_blogui']) && $_SESSION['login_blogui'] === true) {
            return $_SESSION['usuario'] ?? null;
        }
        
        return null;
    }
    
    /**
     * Verifica si el usuario está autenticado
     * @param bool $allowPartialDuringOAuth Permitir sesiones parciales durante OAuth
     * @return bool
     */
    public static function isAuthenticated($allowPartialDuringOAuth = false) {
        self::initSession();
        
        // Forzar que $_SESSION['usuario'] sea array si es stdClass
        if (isset($_SESSION['usuario']) && is_object($_SESSION['usuario'])) {
            $_SESSION['usuario'] = (array)$_SESSION['usuario'];
        }
        
        // Verificar que existe la sesión básica
        if (!isset($_SESSION['login_blogui']) || $_SESSION['login_blogui'] !== true) {
            return false;
        }
        
        // Durante OAuth, ser más tolerante
        if ($allowPartialDuringOAuth) {
            $isOAuthProcess = isset($_GET['code']) || isset($_GET['state']) || 
                             (isset($_REQUEST['view']) && $_REQUEST['view'] === 'login');
            if ($isOAuthProcess) {
                return true; // Permitir sesión parcial durante OAuth
            }
        }
        
        // Verificar que existen datos de usuario
        if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario'])) {
            // NO limpiar automáticamente, solo retornar false
            return false;
        }
        
        // Verificar que los datos críticos están presentes
        $requiredFields = ['ID', 'EMAIL'];
        foreach ($requiredFields as $field) {
            if (!isset($_SESSION['usuario'][$field]) || empty($_SESSION['usuario'][$field])) {
                // NO limpiar automáticamente, solo retornar false
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Valida la integridad de los datos de sesión
     * @return bool True si los datos son válidos, False si hay problemas
     */
    public static function validateSessionIntegrity() {
        if (!self::isAuthenticated()) {
            return false;
        }
        
        $userData = $_SESSION['usuario'];
        
        // Validar que ID sea numérico y mayor a 0
        if (!isset($userData['ID']) || !is_numeric($userData['ID']) || intval($userData['ID']) <= 0) {
            error_log("BlogUI: ID de usuario inválido: " . ($userData['ID'] ?? 'null'));
            return false;
        }
        
        // Validar formato de email
        if (!isset($userData['EMAIL']) || !filter_var($userData['EMAIL'], FILTER_VALIDATE_EMAIL)) {
            error_log("BlogUI: Email inválido: " . ($userData['EMAIL'] ?? 'null'));
            return false;
        }
        
        return true;
    }
    
    /**
     * Cierra la sesión del usuario
     */
    public static function logout() {
        self::initSession();
        
        // Limpiar sesión
        session_unset();
        session_destroy();
        
        // Generar script para limpiar localStorage y cookie
        $script = "<script>
            // Limpiar localStorage
            if (typeof localStorage !== 'undefined') {
                localStorage.removeItem('usuario');
            }
            
            // Limpiar cookie
            const fechaLogout = new Date();
            fechaLogout.setFullYear(fechaLogout.getFullYear() - 1);
            document.cookie = 'usuario=; path=/; expires=' + fechaLogout.toUTCString() + '; SameSite=Lax';
            
            // Limpiar variables globales
            if (typeof window !== 'undefined') {
                window.BLOGUI_USER = null;
                window.BLOGUI_USER_ID = null;
                window.BLOGUI_USER_EMAIL = null;
                window.BLOGUI_USER_INSTANCIA = null;
                window.BLOGUI_SESSION_READY = false;
            }
            
        </script>";
        
        return $script;
    }
    
    /**
     * Obtiene un dato específico de la sesión del usuario
     * @param string $key Clave del dato
     * @return mixed|null Valor del dato o null si no existe
     */
    public static function getUserData($key) {
        $userData = self::getUserSession();
        return $userData[$key] ?? null;
    }
    
    /**
     * Genera el script JavaScript para sincronizar datos de sesión con localStorage
     * @return string Script JavaScript
     */
    public static function generateSyncScript() {
        if (!self::isAuthenticated()) {
            return '';
        }
        
        // Validar integridad antes de sincronizar
        if (!self::validateSessionIntegrity()) {
            error_log("BlogUI: Datos de sesión inválidos, no sincronizando");
            return self::generateLogoutScript();
        }
        
        $userData = self::getUserSession();
        
        if (!$userData) {
            return self::generateLogoutScript();
        }
        
        // Asegurar que $_SESSION['usuario'] sea un array
        if (isset($_SESSION['usuario']) && is_object($_SESSION['usuario'])) {
            $_SESSION['usuario'] = (array)$_SESSION['usuario'];
        }
        
        $localStorageData = [
            'ID' => $_SESSION['usuario']['ID'] ?? null,
            'ID_INSTANCIA' => $_SESSION['usuario']['ID_INSTANCIA'] ?? null,
            'EMAIL' => $_SESSION['usuario']['EMAIL'] ?? null,
            'USUARIO' => $_SESSION['usuario']['USUARIO'] ?? null,
            'NOMBRE' => $_SESSION['usuario']['NOMBRE'] ?? null,
            'FOTO_PERFIL' => $_SESSION['usuario']['FOTO_PERFIL'] ?? null,
            'BIOGRAFIA' => $_SESSION['usuario']['BIOGRAFIA'] ?? null,
            'INSIGNIA' => $_SESSION['usuario']['INSIGNIA'] ?? null,
            'LINK_EXTERNO' => $_SESSION['usuario']['LINK_EXTERNO'] ?? null
        ];
        
        return "<script>
            // Sincronizar datos de sesión con localStorage y cookie para UI
            if (typeof localStorage !== 'undefined') {
                localStorage.setItem('usuario', JSON.stringify(" . json_encode($localStorageData) . "));
            }
            
            // Establecer cookie 'usuario' con datos de conveniencia
            const fechaSync = new Date();
            fechaSync.setFullYear(fechaSync.getFullYear() + 1);
            document.cookie = 'usuario=' + JSON.stringify(" . json_encode($localStorageData) . ") + '; path=/; expires=' + fechaSync.toUTCString() + '; SameSite=Lax';
        </script>";
    }
    
    /**
     * Genera script de logout forzado
     * @return string Script JavaScript para logout
     */
    private static function generateLogoutScript() {
        return "<script>
            console.warn('BlogUI: Sesión inválida detectada, cerrando sesión...');
            
            // Limpiar localStorage
            if (typeof localStorage !== 'undefined') {
                localStorage.removeItem('usuario');
            }
            
            // Limpiar cookie
            const fechaLogout = new Date();
            fechaLogout.setFullYear(fechaLogout.getFullYear() - 1);
            document.cookie = 'usuario=; path=/; expires=' + fechaLogout.toUTCString() + '; SameSite=Lax';
            
            // Limpiar variables globales
            window.BLOGUI_USER = null;
            window.BLOGUI_USER_ID = null;
            window.BLOGUI_USER_EMAIL = null;
            window.BLOGUI_USER_INSTANCIA = null;
            window.BLOGUI_SESSION_READY = false;
            
            // Redirigir al login después de un breve delay
            setTimeout(() => {
                if (typeof BloguiSessionUtils !== 'undefined' && BloguiSessionUtils.logout) {
                    BloguiSessionUtils.logout();
                } else {
                    window.location.href = './login?logout=true';
                }
            }, 1000);
        </script>";
    }
    
    /**
     * Genera variables JavaScript globales para el usuario autenticado
     * @return string Script JavaScript con variables globales
     */
    public static function generateUserVarsScript() {
        if (!self::isAuthenticated()) {
            return "<script>
                // Usuario no autenticado
                window.BLOGUI_USER = null;
                window.BLOGUI_USER_ID = null;
                window.BLOGUI_USER_EMAIL = null;
                window.BLOGUI_USER_INSTANCIA = null;
                window.BLOGUI_SESSION_READY = false;
            </script>";
        }
        
        // Validar integridad antes de generar variables
        if (!self::validateSessionIntegrity()) {
            return self::generateLogoutScript();
        }
        
        $userData = self::getUserSession();
        
        if (!$userData) {
            return self::generateLogoutScript();
        }
        
        // Obtener datos de conveniencia desde localStorage o establecer valores por defecto
        $localStorageData = [
            'NOMBRE' => $_SESSION['usuario']['NOMBRE'] ?? 'Usuario',
            'FOTO_PERFIL' => $_SESSION['usuario']['FOTO_PERFIL'] ?? null,
            'BIOGRAFIA' => $_SESSION['usuario']['BIOGRAFIA'] ?? null,
            'INSIGNIA' => $_SESSION['usuario']['INSIGNIA'] ?? null,
            'LINK_EXTERNO' => $_SESSION['usuario']['LINK_EXTERNO'] ?? null,
            'NOTIFICACIONES_EMAIL' => $_SESSION['usuario']['NOTIFICACIONES_EMAIL'] ?? false
        ];
        
        return "<script>
            // Preservar variables globales existentes si ya fueron establecidas por session-utils.js
            const existingUserData = window.BLOGUI_USER || {};
            const existingUserId = window.BLOGUI_USER_ID;
            const existingUserEmail = window.BLOGUI_USER_EMAIL;
            const existingUserInstancia = window.BLOGUI_USER_INSTANCIA;
            
            // Variables globales del usuario autenticado (preservar datos existentes)
            window.BLOGUI_USER = {
                ..." . json_encode($userData) . ",
                ...existingUserData
            };
            
            // Preservar ID, EMAIL e ID_INSTANCIA si ya existen, sino usar datos de sesión
            window.BLOGUI_USER_ID = existingUserId || " . json_encode($userData['ID']) . ";
            window.BLOGUI_USER_EMAIL = existingUserEmail || " . json_encode($userData['EMAIL']) . ";
            window.BLOGUI_USER_INSTANCIA = existingUserInstancia || " . json_encode($userData['ID_INSTANCIA']) . ";
            
            // Función helper para obtener ID del usuario
            window.getCurrentUserId = function() {
                return window.BLOGUI_USER_ID;
            };
            
            // Función helper para verificar si está autenticado
            window.isUserAuthenticated = function() {
                return window.BLOGUI_USER !== null && window.BLOGUI_USER_ID !== null;
            };
            
            // Sincronizar datos de conveniencia con localStorage y cookie
            if (typeof localStorage !== 'undefined') {
                localStorage.setItem('usuario', JSON.stringify(" . json_encode($localStorageData) . "));
            }
            
            // Establecer cookie 'usuario' con datos de conveniencia
            const fechaVars = new Date();
            fechaVars.setFullYear(fechaVars.getFullYear() + 1);
            document.cookie = 'usuario=' + JSON.stringify(" . json_encode($localStorageData) . ") + '; path=/; expires=' + fechaVars.toUTCString() + '; SameSite=Lax';
        </script>";
    }
    
    /**
     * Genera solo el contenido JavaScript sin etiquetas script (para uso interno)
     * @return string Contenido JavaScript sin etiquetas script
     */
    public static function generateUserVarsContent() {
        if (!self::isAuthenticated()) {
            return "
                // Usuario no autenticado
                window.BLOGUI_USER = null;
                window.BLOGUI_USER_ID = null;
                window.BLOGUI_USER_EMAIL = null;
                window.BLOGUI_USER_INSTANCIA = null;
                window.BLOGUI_SESSION_READY = false;
            ";
        }
        
        // Validar integridad antes de generar variables
        if (!self::validateSessionIntegrity()) {
            return "
                console.warn('BlogUI: Sesión inválida detectada, cerrando sesión...');
                
                // Limpiar variables globales
                window.BLOGUI_USER = null;
                window.BLOGUI_USER_ID = null;
                window.BLOGUI_USER_EMAIL = null;
                window.BLOGUI_USER_INSTANCIA = null;
                window.BLOGUI_SESSION_READY = false;
                
                // Redirigir al login
                setTimeout(() => {
                    if (typeof BloguiSessionUtils !== 'undefined' && BloguiSessionUtils.logout) {
                        BloguiSessionUtils.logout();
                    } else {
                        window.location.href = './login?logout=true';
                    }
                }, 1000);
            ";
        }
        
        $userData = $_SESSION['usuario'] ?? null;
        
        if (!$userData) {
            return "
                // Usuario no autenticado
                window.BLOGUI_USER = null;
                window.BLOGUI_USER_ID = null;
                window.BLOGUI_USER_EMAIL = null;
                window.BLOGUI_USER_INSTANCIA = null;
                window.BLOGUI_SESSION_READY = false;
            ";
        }
        
        // Obtener datos de conveniencia desde localStorage o establecer valores por defecto
        $localStorageData = [
            'NOMBRE' => $_SESSION['usuario']['NOMBRE'] ?? 'Usuario',
            'FOTO_PERFIL' => $_SESSION['usuario']['FOTO_PERFIL'] ?? null,
            'BIOGRAFIA' => $_SESSION['usuario']['BIOGRAFIA'] ?? null,
            'INSIGNIA' => $_SESSION['usuario']['INSIGNIA'] ?? null,
            'LINK_EXTERNO' => $_SESSION['usuario']['LINK_EXTERNO'] ?? null,
            'NOTIFICACIONES_EMAIL' => $_SESSION['usuario']['NOTIFICACIONES_EMAIL'] ?? false
        ];
        
        return "
            // Variables globales del usuario autenticado
            window.BLOGUI_USER = " . json_encode($userData) . ";
            window.BLOGUI_USER_ID = " . json_encode($userData['ID']) . ";
            window.BLOGUI_USER_EMAIL = " . json_encode($userData['EMAIL']) . ";
            window.BLOGUI_USER_INSTANCIA = " . json_encode($userData['ID_INSTANCIA'] ?? null) . ";
            window.BLOGUI_SESSION_READY = true;
            
            // Función helper para obtener ID del usuario
            window.getCurrentUserId = function() {
                return window.BLOGUI_USER_ID;
            };
            
            // Función helper para verificar si está autenticado
            window.isUserAuthenticated = function() {
                return window.BLOGUI_USER !== null && window.BLOGUI_USER_ID !== null;
            };
            
            // Sincronizar datos de conveniencia con localStorage y cookie
            if (typeof localStorage !== 'undefined') {
                localStorage.setItem('usuario', JSON.stringify(" . json_encode($localStorageData) . "));
            }
            
            // Establecer cookie 'usuario' con datos de conveniencia
            const fechaVars = new Date();
            fechaVars.setFullYear(fechaVars.getFullYear() + 1);
            document.cookie = 'usuario=' + JSON.stringify(" . json_encode($localStorageData) . ") + '; path=/; expires=' + fechaVars.toUTCString() + '; SameSite=Lax';
        ";
    }
}
?>