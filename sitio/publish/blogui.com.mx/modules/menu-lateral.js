// Función para obtener el ID del usuario actual
function getCurrentUserId() {
    // Usar la variable global generada por PHP
    if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID !== null) {
        return window.BLOGUI_USER_ID;
    }
    // Si no existe, loguear y no mostrar notificación
    console.warn('No hay sesión PHP activa para notificaciones de chat.');
    return null;
}

async function checkNewMessages() {
    try {
        const userId = await getCurrentUserId();
        
        if (!userId) {
            console.log('No user ID found');
            return;
        }
        
        // Check if global_apiserver is defined
        if (typeof global_apiserver === 'undefined') {
            console.error('global_apiserver is not defined');
            return;
        }
        
        // Use axios which already has the token configured globally
        const response = await axios.get(global_apiserver + '/public/blogui/user/has-new-messages?id_usuario=' + userId);
        const data = response.data;
        
        const notificationDot = document.getElementById('chat-notification-dot');
        
        if (data && data.response === 'success') {
            if (notificationDot) {
                if (data.has_new_messages) {
                    notificationDot.style.display = 'block';
                    console.log('Showing notification dot');
                } else {
                    notificationDot.style.display = 'none';
                    console.log('Hiding notification dot');
                }
            } else {
                console.log('Notification dot element not found in DOM');
            }
        } else if (data && data.response === 'error') {
            console.error('API error:', data.message || 'Unknown error');
        } else {
            console.error('Unexpected API response:', data);
        }
    } catch (error) {
        console.error('Error checking new messages:', error);
    }
}

function hideNewMessageNotification() {
    const notificationDot = document.getElementById('chat-notification-dot');
    if (notificationDot) {
        notificationDot.style.display = 'none';
        console.log('Chat notification hidden manually');
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing chat notifications...');
    // Esperar a que la sesión PHP esté lista antes de hacer cualquier comprobación
    window.waitForBloguiSession(function() {
        // Initial check
        checkNewMessages();
        // Check every 30 segundos
        setInterval(checkNewMessages, 30000);
        // Hide notification when user clicks on chat
        const chatMenu = document.getElementById('chatMenu');
        if (chatMenu) {
            chatMenu.addEventListener('click', function() {
                setTimeout(hideNewMessageNotification, 500);
            });
        }
    });
}); 