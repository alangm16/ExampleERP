/**
 * Utilidades de Sesión para Blogui
 * Maneja la sincronización de datos entre servidor y cliente
 */

class BloguiSessionUtils {
    
    /**
     * Obtiene los datos del usuario desde localStorage para UI
     * @returns {Object|null} Datos del usuario o null si no existen
     */
    static getUserUIData() {
        try {
            const userData = localStorage.getItem('usuario');
            return userData ? JSON.parse(userData) : null;
        } catch (error) {
            console.error('Error parsing user UI data:', error);
            return null;
        }
    }
    
    /**
     * Establece los datos del usuario en localStorage para UI
     * @param {Object} userData Datos del usuario
     */
    static setUserUIData(userData) {
        try {
            localStorage.setItem('usuario', JSON.stringify(userData));
        } catch (error) {
            console.error('Error setting user UI data:', error);
        }
    }
    
    /**
     * Limpia los datos del usuario del localStorage
     */
    static clearUserUIData() {
        try {
            localStorage.removeItem('usuario');
            localStorage.removeItem('usuario'); // Limpiar datos antiguos
        } catch (error) {
            console.error('Error clearing user UI data:', error);
        }
    }
    
    /**
     * Verifica si el usuario está autenticado (tiene datos en localStorage)
     * @returns {boolean}
     */
    static isAuthenticated() {
        // Acceder directamente a las variables globales de PHP
        if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID !== null) {
            return true;
        }
        return false;
    }
    
    /**
     * Obtiene un dato específico del usuario desde localStorage
     * @param {string} key Clave del dato
     * @returns {*} Valor del dato o null si no existe
     */
    static getUserData(key) {
        const userData = this.getUserUIData();
        return userData ? userData[key] : null;
    }
    
    /**
     * Obtiene el ID del usuario actual (prioridad: variables globales > localStorage)
     * @returns {number|null} ID del usuario o null si no está autenticado
     */
    static getCurrentUserId() {
        // Usar variable global de PHP si está disponible
        if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID !== null) {
            return window.BLOGUI_USER_ID;
        }
        return null;
    }
    
    /**
     * Obtiene el email del usuario actual
     * @returns {string|null} Email del usuario o null si no está autenticado
     */
    static getCurrentUserEmail() {
        // Usar variable global de PHP si está disponible
        if (typeof window.BLOGUI_USER_EMAIL !== 'undefined') {
            return window.BLOGUI_USER_EMAIL;
        }
        return null;
    }
    
    /**
     * Obtiene el nombre del usuario actual
     * @returns {string|null} Nombre del usuario o null si no está autenticado
     */
    static getCurrentUserName() {
        // Usar variable global de PHP si está disponible
        if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER && window.BLOGUI_USER.NOMBRE) {
            return window.BLOGUI_USER.NOMBRE;
        }
        
        // Fallback a localStorage
        try {
            const userData = JSON.parse(localStorage.getItem('usuario'));
            if (userData && userData.NOMBRE) {
                return userData.NOMBRE;
            }
        } catch (error) {
            console.error('Error getting user name from localStorage:', error);
        }
        
        return null;
    }
    
    /**
     * Obtiene la foto de perfil del usuario actual
     * @returns {string|null} URL de la foto o null si no está disponible
     */
    static getCurrentUserPhoto() {
        // Usar variable global de PHP si está disponible
        if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER && window.BLOGUI_USER.FOTO_PERFIL) {
            return window.BLOGUI_USER.FOTO_PERFIL;
        }
        
        // Fallback a localStorage
        try {
            const userData = JSON.parse(localStorage.getItem('usuario'));
            if (userData && userData.FOTO_PERFIL) {
                return userData.FOTO_PERFIL;
            }
        } catch (error) {
            console.error('Error getting user photo from localStorage:', error);
        }
        
        return null;
    }
    
    /**
     * Sincroniza los datos del usuario con el servidor
     * @returns {Promise<boolean>} true si la sincronización fue exitosa
     */
    static async syncUserData() {
        try {
            // Verificar si hay datos en localStorage
            const userData = this.getUserUIData();
            if (!userData || !userData.EMAIL) {
                return false;
            }
            
            // Hacer petición al servidor para verificar sesión
            const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${userData.EMAIL}`);
            
            if (response.data.response === 'success') {
                // Actualizar datos en localStorage
                const updatedData = response.data.data;
                const uiData = {
                    NOMBRE: updatedData.NOMBRE,
                    FOTO_PERFIL: updatedData.FOTO_PERFIL,
                    BIOGRAFIA: updatedData.BIOGRAFIA,
                    INSIGNIA: updatedData.INSIGNIA,
                    LINK_EXTERNO: updatedData.LINK_EXTERNO,
                    NOTIFICACIONES_EMAIL: updatedData.NOTIFICACIONES_EMAIL || false
                };
                
                this.setUserUIData(uiData);
                return true;
            }
            
            return false;
        } catch (error) {
            console.error('Error syncing user data:', error);
            return false;
        }
    }
    
    /**
     * Maneja el logout del usuario
     */
    static logout() {
        this.clearUserUIData();
        
        // Limpiar cookies
        const fecha = new Date();
        fecha.setFullYear(fecha.getFullYear() - 1);
        document.cookie = 'usuario=; path=/; expires=' + fecha.toUTCString() + '; SameSite=Lax';
        
        // Redirigir al login
        window.location.href = './login?logout=true';
    }
    
    /**
     * Verifica si la sesión del usuario sigue siendo válida
     * @returns {Promise<boolean>} true si la sesión es válida
     */
    static async validateSession() {
        try {
            const userData = this.getUserUIData();
            if (!userData || !userData.EMAIL) {
                return false;
            }
            
            // Hacer petición al servidor para validar sesión
            const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${userData.EMAIL}`);
            return response.data.response === 'success';
            
        } catch (error) {
            console.error('Error validating session:', error);
            return false;
        }
    }
    
    /**
     * Obtiene todos los datos del usuario en un solo objeto
     * @returns {Object} Objeto con todos los datos del usuario
     */
    static getAllUserData() {
        const data = {};
        
        // Datos sensibles desde variables globales
        if (typeof window.BLOGUI_USER_ID !== 'undefined') {
            data.ID = window.BLOGUI_USER_ID;
        }
        if (typeof window.BLOGUI_USER_EMAIL !== 'undefined') {
            data.EMAIL = window.BLOGUI_USER_EMAIL;
        }
        if (typeof window.BLOGUI_USER_INSTANCIA !== 'undefined') {
            data.ID_INSTANCIA = window.BLOGUI_USER_INSTANCIA;
        }
        
        // Datos de conveniencia desde localStorage
        // (NO incluir ID ni EMAIL desde localStorage)
        const uiData = this.getUserUIData();
        if (uiData) {
            // Solo copiar datos de conveniencia
            if (uiData.NOMBRE) data.NOMBRE = uiData.NOMBRE;
            if (uiData.FOTO_PERFIL) data.FOTO_PERFIL = uiData.FOTO_PERFIL;
            if (uiData.BIOGRAFIA) data.BIOGRAFIA = uiData.BIOGRAFIA;
            if (uiData.INSIGNIA) data.INSIGNIA = uiData.INSIGNIA;
            if (uiData.LINK_EXTERNO) data.LINK_EXTERNO = uiData.LINK_EXTERNO;
            if (uiData.NOTIFICACIONES_EMAIL) data.NOTIFICACIONES_EMAIL = uiData.NOTIFICACIONES_EMAIL;
        }
        
        return data;
    }
    
    /**
     * Establece la sesión PHP del usuario usando el BloguiSessionManager
     * @param {Object} userData Datos completos del usuario
     * @returns {Promise<boolean>} true si la sesión se estableció correctamente
     */
    static async setPHPSession(userData) {
        try {
            // Crear un objeto con la estructura que espera BloguiSessionManager
            const userDataForSession = {
                ID: userData.ID || userData.id,
                ID_INSTANCIA: userData.ID_INSTANCIA || userData.id_instancia,
                EMAIL: userData.EMAIL || userData.email,
                USUARIO: userData.USUARIO || userData.usuario,
                NOMBRE: userData.NOMBRE || userData.nombre,
                FOTO_PERFIL: userData.FOTO_PERFIL || userData.foto_perfil,
                BIOGRAFIA: userData.BIOGRAFIA || userData.biografia,
                INSIGNIA: userData.INSIGNIA || userData.insignia,
                LINK_EXTERNO: userData.LINK_EXTERNO || userData.link_externo,
                NOTIFICACIONES_EMAIL: userData.NOTIFICACIONES_EMAIL || userData.notificaciones_email || false
            };
            
            // Validar que los datos sensibles estén presentes
            if (!userDataForSession.ID || !userDataForSession.ID_INSTANCIA || !userDataForSession.EMAIL || !userDataForSession.USUARIO) {
                console.error('❌ ERROR - Faltan datos sensibles del usuario:', {
                    ID: userDataForSession.ID,
                    ID_INSTANCIA: userDataForSession.ID_INSTANCIA,
                    EMAIL: userDataForSession.EMAIL,
                    USUARIO: userDataForSession.USUARIO
                });
                
                // Intentar obtener los datos faltantes desde el API
                try {
                    const userResponse = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${userData.EMAIL || userData.email}`);
                    if (userResponse.data.response === 'success' && userResponse.data.data) {
                        const completeUser = userResponse.data.data;
                        userDataForSession.ID = completeUser.ID;
                        userDataForSession.ID_INSTANCIA = completeUser.ID_INSTANCIA;
                        userDataForSession.EMAIL = completeUser.EMAIL;
                        userDataForSession.USUARIO = completeUser.USUARIO;
                    }
                } catch (error) {
                    console.error('❌ Error al recuperar datos sensibles:', error);
                    return false;
                }
            }
            
            // Llamar al BloguiSessionManager para establecer la sesión
            const sessionResponse = await axios.post(`${global_apiserver}/public/blogui/set_session_manager/`, userDataForSession);
            
            if (sessionResponse.data.response === 'success') {
                
                // Ejecutar el script HTML devuelto por BloguiSessionManager
                if (sessionResponse.data.data.html_script) {
                    // Crear un elemento script temporal y ejecutarlo
                    const tempScript = document.createElement('div');
                    tempScript.innerHTML = sessionResponse.data.data.html_script;
                    document.body.appendChild(tempScript);
                    
                    // Ejecutar los scripts
                    const scripts = tempScript.querySelectorAll('script');
                    scripts.forEach(script => {
                        const newScript = document.createElement('script');
                        newScript.textContent = script.textContent;
                        document.body.appendChild(newScript);
                    });
                    
                    // Limpiar el elemento temporal
                    document.body.removeChild(tempScript);
                    
                }
                
                // Establecer directamente las variables globales en el contexto principal
                window.BLOGUI_USER = userDataForSession;
                window.BLOGUI_USER_ID = userDataForSession.ID;
                window.BLOGUI_USER_EMAIL = userDataForSession.EMAIL;
                window.BLOGUI_USER_INSTANCIA = userDataForSession.ID_INSTANCIA;
                
                return true;
            } else {
                console.warn('⚠️ No se pudo establecer la sesión PHP:', sessionResponse.data.message);
                return false;
            }
        } catch (error) {
            console.error('❌ Error al establecer sesión PHP:', error);
            return false;
        }
    }
}

// Función global para compatibilidad con código existente
window.getUserUIData = function() {
    return BloguiSessionUtils.getUserUIData();
};

window.setUserUIData = function(userData) {
    return BloguiSessionUtils.setUserUIData(userData);
};

window.clearUserUIData = function() {
    return BloguiSessionUtils.clearUserUIData();
};

window.isUserAuthenticated = function() {
    return BloguiSessionUtils.isAuthenticated();
};

window.logoutUser = function() {
    return BloguiSessionUtils.logout();
};

// Funciones adicionales para compatibilidad
window.getCurrentUserId = function() {
    return BloguiSessionUtils.getCurrentUserId();
};

window.getCurrentUserEmail = function() {
    return BloguiSessionUtils.getCurrentUserEmail();
};

window.getCurrentUserName = function() {
    return BloguiSessionUtils.getCurrentUserName();
};

window.getCurrentUserPhoto = function() {
    return BloguiSessionUtils.getCurrentUserPhoto();
};

window.getAllUserData = function() {
    return BloguiSessionUtils.getAllUserData();
};

window.setPHPSession = function(userData) {
    return BloguiSessionUtils.setPHPSession(userData);
};

// Función global para compatibilidad con código existente
window.BloguiSessionUtils = BloguiSessionUtils;

// Exportar para uso en módulos ES6
if (typeof module !== 'undefined' && module.exports) {
    module.exports = BloguiSessionUtils;
}
