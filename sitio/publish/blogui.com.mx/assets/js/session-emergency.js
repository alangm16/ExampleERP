/**
 * Script de emergencia para detectar y corregir sesiones inconsistentes
 * Debe cargarse después de session-utils.js
 */

// Función para detectar problemas de sesión y ejecutar limpieza de emergencia
window.BloguiEmergencySession = {
    
    // Detectar si hay una sesión corrupta
    detectCorruptedSession: function() {
        // 1. La fuente de la verdad para el estado de login.
        const isUserLoggedIn = window.BLOGUI_IS_LOGGED_IN;
        
        // 2. La existencia de los datos globales en JS.
        const hasValidGlobals = window.BLOGUI_USER_ID && window.BLOGUI_USER_EMAIL;
    
        // La sesión es corrupta solo si la bandera de login es TRUE
        // pero no existen los datos de usuario en las variables globales.
        if (isUserLoggedIn && !hasValidGlobals) {
            console.warn('🚨 SESIÓN CORRUPTA DETECTADA: La bandera de login es true pero faltan las variables globales.');
            return true;
        }
        
        // En cualquier otro caso (no logueado, o logueado con datos), todo está bien.
        return false;
    },
    
    // Ejecutar limpieza de emergencia
    executeEmergencyCleanup: function() {
        console.log('🧹 EJECUTANDO LIMPIEZA DE EMERGENCIA...');
        
        try {
            // Limpiar localStorage
            if (typeof localStorage !== 'undefined') {
                localStorage.removeItem('usuario');
                console.log('✅ localStorage limpiado');
            }
            
            // Limpiar cookies de usuario
            const fechaLogout = new Date();
            fechaLogout.setFullYear(fechaLogout.getFullYear() - 1);
            document.cookie = 'usuario=; path=/; expires=' + fechaLogout.toUTCString() + '; SameSite=Lax';
            console.log('✅ Cookies limpiadas');
            
            // Limpiar variables globales
            window.BLOGUI_USER = null;
            window.BLOGUI_USER_ID = null;
            window.BLOGUI_USER_EMAIL = null;
            window.BLOGUI_USER_INSTANCIA = null;
            window.BLOGUI_SESSION_READY = false;
            console.log('✅ Variables globales limpiadas');
            
            return true;
        } catch (error) {
            console.error('❌ Error durante limpieza de emergencia:', error);
            return false;
        }
    },
    
    // Mostrar alerta y redirigir
    showEmergencyAlert: function() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Sesión inconsistente detectada',
                html: 'Se detectó un problema con tu sesión.<br>Serás redirigido al inicio de sesión para corregirlo.',
                showConfirmButton: true,
                confirmButtonText: 'Continuar',
                timer: 5000,
                timerProgressBar: true,
                allowOutsideClick: false
            }).then(() => {
                this.redirectToLogin('true');
            });
        } else {
            // Fallback si no hay SweetAlert
            alert('Sesión inconsistente detectada. Serás redirigido al inicio de sesión.');
            this.redirectToLogin('true');
        }
    },
    
    // Redirigir al login
    redirectToLogin: function(reason = 'true') {
        const loginUrl = './login?logout=' + reason;
        console.log('🔄 Redirigiendo a:', loginUrl);
        window.location.href = loginUrl;
    },
//...
    
    // Verificar integridad completa de la sesión
    verifySessionIntegrity: function() {
        return new Promise((resolve) => {
            // Verificar que las variables globales estén definidas y sean válidas
            if (!window.BLOGUI_USER_ID || !window.BLOGUI_USER_EMAIL || !window.BLOGUI_USER) {
                resolve(false);
                return;
            }
            
            resolve(true);
        });
    },
    
    // Función principal para ejecutar todas las verificaciones
    runEmergencyCheck: function() {
        console.log('🔍 Ejecutando verificación de emergencia...');
        
        // Verificación básica de sesión corrupta
        if (this.detectCorruptedSession()) {
            console.warn('🚨 Sesión corrupta detectada - ejecutando limpieza');
            this.executeEmergencyCleanup();
            this.showEmergencyAlert();
            return;
        }
        
        // Si hay indicios de usuario logueado, verificar integridad
        if (window.BLOGUI_USER_ID || document.cookie.includes('PHPSESSID')) {
            this.verifySessionIntegrity().then((isValid) => {
                if (!isValid) {
                    console.warn('🚨 Integridad de sesión fallida - ejecutando limpieza');
                    this.executeEmergencyCleanup();
                    this.showEmergencyAlert();
                } else {
                    console.log('✅ Integridad de sesión verificada correctamente');
                }
            });
        }
    }
};

// Auto-ejecutar verificación cuando se carga el script
document.addEventListener('DOMContentLoaded', function() {
    // Esperar un poco para que se carguen otras dependencias
    setTimeout(() => {
        // Solo ejecutar si parece que debería haber una sesión activa
        if (window.BLOGUI_IS_LOGGED_IN === true) {
            window.BloguiEmergencySession.runEmergencyCheck();
        }
    }, 1000);
});

// Exportar función de verificación manual
window.checkEmergencyLogout = function() {
    return window.BloguiEmergencySession.detectCorruptedSession();
};