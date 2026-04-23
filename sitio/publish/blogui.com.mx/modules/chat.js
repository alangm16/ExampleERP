axios.defaults.headers.common['token'] = global_token; // for all requests

let sharedState = {
    isMobile: window.innerWidth <= 884 ? 1 : 0,
    selectedConversation: null
}

let appModal = new Vue({
    el: '#vue-modal',
    data: {
        showUserModal: false,
        allUsers: [],
        searchQuery: '',
        sharedState: sharedState,
    },
    computed: {
        filteredUsers() {
            // Copiado de appChat.filteredUsers
            const userId = Number(appChat.usuario.ID);
            const alreadyTalkingTo = new Set();
            appChat.conversations.forEach(c => {
                const id1 = Number(c.ID_USUARIO_1);
                const id2 = Number(c.ID_USUARIO_2);
                alreadyTalkingTo.add(id1 === userId ? id2 : id1);
            });
            const search = this.searchQuery.trim().toLowerCase();
            return this.allUsers.filter(u => {
                const id = Number(u.ID);
                const nombre = u.NOMBRE?.toLowerCase() || '';
                const usuario = u.USUARIO?.toLowerCase() || '';
                const match = nombre.includes(search) || usuario.includes(search);
                return id !== userId && !alreadyTalkingTo.has(id) && match;
            });
        }
    },
    methods: {
        openModal(users) {
            this.allUsers = users;
            this.showUserModal = true;
            this.searchQuery = '';
        },
        closeModal() {
            this.showUserModal = false;
        },
        async selectUser(user) {
            try {
                // Cerrar modal primero
                this.closeModal();
                // Crear conversación con el usuario seleccionado
                const result = await appChat.createConversation(user);

                if (result && result.conversationId) {
                    // Si se creó la conversación exitosamente, crear objeto temporal con el ID real
                    const newConversation = {
                        id: result.conversationId,
                        image: user.FOTO_PERFIL || './assets/images/perfil.svg',
                        name: user.NOMBRE,
                        authorLastMessage: '',
                        lastMessage: '',
                        lastMessageTime: appChat.formatTime(new Date().toISOString()),
                        otherUserId: user.ID,
                        oficial: Number(user.OFICIAL) || 0
                    };
                    appChat.selectConversation(newConversation);
                } else if (result && result.existingConversationId) {
                    // Si la conversación ya existía, buscarla en la lista actual
                    await appChat.getConversations(true);
                    const existingConv = appChat.conversations.find(c => c.id === result.existingConversationId);
                    if (existingConv) {
                        appChat.selectConversation(existingConv);
                    }
                }
            } catch (error) {
                console.error('Error al seleccionar usuario:', error);
                // Solo mostrar alert para errores reales, no para conversaciones existentes
                if (!(error.response && error.response.status === 409)) {
                    alert("No se pudo crear la conversación. Por favor intenta de nuevo.");
                }
            }
        }
    }
});

let appChat = new Vue({
    el: "#vue-chats",
    data: {
        conversations: [],
        allUsers: [],
        currentConversation: sharedState.selectedConversation,
        isMobile: sharedState.isMobile,
        selectedConversation: sharedState.selectedConversation,
        sharedState: sharedState,
        global_apiserver: window.global_apiserver || '/api', 
        global_reposerver: window.global_reposerver || '', 
        usuario: {
            ID: '',
            NOMBRE: '',
            EMAIL: '',
            USUARIO: '',
            BIOGRAFIA: '',
            FOTO_PERFIL: ''
        },
        searchQuery: '',
        isLoadingConversations: true,
        isNotSilentLoading: true,
        lastConversationsUpdate: 0,
        esUsuarioActivo: false,
        verificandoUsuario: true,
    },
    mounted: async function() {
        await this.getEsUsuarioActivo();
        
        // Solo quitar la clase hidden-contenido cuando la verificación esté completa
        if (!this.verificandoUsuario) {
            const chatMain = document.querySelector('.chat');
            if (chatMain) {
                chatMain.classList.remove('hidden-contenido');
            }
        }
        
        window.waitForBloguiSession(async () => {
            // Primero obtener datos del usuario
            await this.getUser();
            
            // Luego obtener conversaciones y usuarios en paralelo
            await Promise.all([
                this.getConversations(false),
                this.getUsers()
            ]);
            
            // Refrescar conversaciones después de obtener datos actualizados del usuario
            this.refreshConversationsIfNeeded();
            
            // Detectar si viene de una notificación de chat (?with=userId)
            const urlParams = new URLSearchParams(window.location.search);
            const withUserId = urlParams.get('with');
            if (withUserId && this.conversations.length > 0) {
                const targetConversation = this.conversations.find(conv => {
                    return conv.otherUserId == withUserId;
                });
                if (targetConversation) {
                    this.selectConversation(targetConversation);
                    window.history.replaceState({}, '', window.location.pathname);
                }
            }
            
            window.addEventListener("resize", this.checkIsMobile);
            this.setupPolling();
        });
        // this.verificarTutorialChat();
    },
    beforeDestroy: function() {
        window.removeEventListener("resize", this.checkIsMobile);
        if (this.pollingInterval) {
            clearInterval(this.pollingInterval);
        }
    },
    computed: {
        filteredUsers() {
            const userId = Number(this.usuario.ID);
            const alreadyTalkingTo = new Set();

            this.conversations.forEach(c => {
                const id1 = Number(c.ID_USUARIO_1);
                const id2 = Number(c.ID_USUARIO_2);
                alreadyTalkingTo.add(id1 === userId ? id2 : id1);
            });

            const search = this.searchQuery.trim().toLowerCase();

            return this.allUsers.filter(u => {
                const id = Number(u.ID);
                const nombre = u.NOMBRE?.toLowerCase() || '';
                const usuario = u.USUARIO?.toLowerCase() || '';
                const match = nombre.includes(search) || usuario.includes(search);
                return id !== userId && !alreadyTalkingTo.has(id) && match;
            });
        }
    },
    watch: {
        'usuario.ID': function(newId, oldId) {
            // Solo ejecutar si el ID cambió de undefined/null a un valor válido
            if (newId && newId !== 'undefined' && (!oldId || oldId === 'undefined')) {
                this.getConversations(false);
                this.getUsers();
            }
        },
        'verificandoUsuario': function(newVal, oldVal) {
            // Cuando termine la verificación, quitar la clase hidden-contenido
            if (!newVal && oldVal) {
                const chatMain = document.querySelector('.chat');
                if (chatMain) {
                    chatMain.classList.remove('hidden-contenido');
                }
            }
        }
    },
    methods: {
        async getUser() {
            try {
                let userId = window.BLOGUI_USER_ID;
                if (!userId) {
                    Swal.fire({
                        title: '<strong>¡Debes iniciar sesión!</strong>',
                        showConfirmButton: true,
                        confirmButtonText: 'Iniciar sesión',
                        customClass: {
                            popup: 'swal-alertasesion-bg',
                            confirmButton: 'swal-alerta-sesion-confirm'
                        },
                        didOpen: () => { document.activeElement.blur(); }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = './login';
                        }
                    });
                    return;
                }
                
                // Obtener información actualizada del usuario desde el API
                try {
                    const response = await axios.get(`${this.global_apiserver}/public/blogui/usuario/?ID=${userId}`);
                    if (response.data.response === 'success' && response.data.data) {
                        const userData = response.data.data;
                        this.usuario = {
                            ID: userId,
                            EMAIL: userData.EMAIL || '',
                            NOMBRE: userData.NOMBRE || null,
                            FOTO_PERFIL: userData.FOTO_PERFIL || null,
                            BIOGRAFIA: userData.BIOGRAFIA || null,
                            INSIGNIA: userData.INSIGNIA || null,
                            LINK_EXTERNO: userData.LINK_EXTERNO || null
                        };
                        // Actualizar también las variables globales
                        window.BLOGUI_USER = userData;
                        return;
                    }
                } catch (apiError) {
                    // Si falla el API, usar datos locales como fallback
                }
                
                // Fallback a datos locales si el API falla
                this.usuario = {
                    ID: userId,
                    EMAIL: window.BLOGUI_USER_EMAIL || '',
                    NOMBRE: window.BLOGUI_USER?.NOMBRE || null,
                    FOTO_PERFIL: window.BLOGUI_USER?.FOTO_PERFIL || null,
                    BIOGRAFIA: window.BLOGUI_USER?.BIOGRAFIA || null,
                    INSIGNIA: window.BLOGUI_USER?.INSIGNIA || null,
                    LINK_EXTERNO: window.BLOGUI_USER?.LINK_EXTERNO || null
                };
            } catch (error) {
                console.error('Error al obtener usuario:', error);
            }
        },
        async getEsUsuarioActivo(){
            this.verificandoUsuario = true;
            
            // Verificar si hay sesión antes de hacer la consulta
            if (window.BLOGUI_USER_EMAIL) {
                try{
                    let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                    const esUsuarioActivo=responseUser.data.data.ACTIVO==1 ?? true;
                    this.esUsuarioActivo = esUsuarioActivo;
                    
                    if (!esUsuarioActivo){
                        this.verificandoUsuario = false;
                        window.location.href = "./404";
                        return false;
                    }
                } catch {
                    this.verificandoUsuario = false;
                    window.location.href = "./404";
                    return false;
                }
            } else {
                this.esUsuarioActivo = true;
            }
            
            this.verificandoUsuario = false;
            return this.esUsuarioActivo;
        },
        async getUsers() {
            try {
                let userId = this.usuario.ID;
                if (!userId) {
                    Swal.fire({
                        title: '<strong>¡Debes iniciar sesión!</strong>',
                        showConfirmButton: true,
                        confirmButtonText: 'Iniciar sesión',
                        customClass: {
                            popup: 'swal-alertasesion-bg',
                            confirmButton: 'swal-alerta-sesion-confirm'
                        },
                        didOpen: () => { document.activeElement.blur(); }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = './login';
                        }
                    });
                    return;
                }
                
                // Usar el nuevo endpoint optimizado que ya filtra usuarios bloqueados
                const response = await axios.get(`${this.global_apiserver}/public/blogui/usuarios/all?usuario_id=${userId}`);
                
                if (response.data && response.data.data) {
                    this.allUsers = response.data.data.map(u => ({
                        ...u,
                        FOTO_PERFIL: u.FOTO_PERFIL
                            ? `${this.global_reposerver}/public/${u.FOTO_PERFIL}`
                            : './assets/images/perfil.svg'
                    }));
                }
            } catch (error) {
                console.error("Error al cargar usuarios:", error);
            }
        },
        actualizarInsigniasConversaciones: async function(conversaciones)
        {
            if(!conversaciones || conversaciones.length === 0)
            {
                return;
            }

            const usuariosIdsUnicos = [...new Set(conversaciones.map(conv => conv.otherUserId).filter(id => id))];

            if(usuariosIdsUnicos.length === 0)
            {
                return;
            }

            try
            {
                const insigniasPromises = usuariosIdsUnicos.map(async (usuarioId) =>
                {
                    try
                    {
                        const response = await axios.get(`${this.global_apiserver}/public/blogui/usuarios/${usuarioId}/insignia`, {withCredentials: true});
                        if(response.data && response.data.response === 'success' && response.data.data)
                        {
                            return {
                                usuarioId: usuarioId,
                                insignia: String(response.data.data.insignia || 0)
                            };
                        }
                        return {usuarioId: usuarioId, insignia: '0'};
                    }
                    catch(error)
                    {
                        return {usuarioId: usuarioId, insignia: '0'};
                    }
                });

                const insigniasResultados = await Promise.all(insigniasPromises);
                const insigniasMap = new Map();

                insigniasResultados.forEach(resultado =>
                {
                    insigniasMap.set(resultado.usuarioId, resultado.insignia);
                });

                conversaciones.forEach(conversacion =>
                {
                    if(conversacion.otherUserId)
                    {
                        const insignia = insigniasMap.get(conversacion.otherUserId) || '0';
                        conversacion.insignia = insignia;
                    }
                });
            }
            catch(error)
            {
            }
        },
        async refreshConversationsIfNeeded() {
            // Verificar si hay conversaciones con nombres incorrectos y refrescarlas
            const needsRefresh = this.conversations.some(conv => {
                // Si el nombre de la conversación es igual al nombre del usuario actual, 
                // probablemente hay un error en la identificación
                return conv.name === this.usuario.NOMBRE;
            });
            
            if (needsRefresh) {
                await this.getConversations(true);
            }
        },
        async getConversations(silent = false) {
            try {
                let userId = this.usuario.ID || window.BLOGUI_USER_ID;
                if (!userId) {
                    // Solo mostrar alert si no estamos en modo silencioso (evitar alert durante carga inicial)
                    if (!silent) {
                        Swal.fire({
                            title: '<strong>¡Debes iniciar sesión!</strong>',
                            showConfirmButton: true,
                            confirmButtonText: 'Iniciar sesión',
                            customClass: {
                                popup: 'swal-alertasesion-bg',
                                confirmButton: 'swal-alerta-sesion-confirm'
                            },
                            didOpen: () => { document.activeElement.blur(); }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = './login';
                            }
                        });
                    }
                    return;
                }
                if (!silent) {
                    this.isNotSilentLoading=silent
                }
                this.isLoadingConversations = true;
                const response = await axios.get(
                    `${this.global_apiserver}/public/blogui/user/conversaciones?id_usuario=${userId}`
                );
                
                if (response.data.response === 'success') {
                    const freshConversations = [];
                    
                    for (const c of response.data.data) {
                        if (c.ID_ULTIMO_MENSAJE && c.ULTIMO_MENSAJE) {
                            let lastMessage = c.ULTIMO_MENSAJE.CONTENIDO;
                            
                            const isUser1 = parseInt(c.ID_USUARIO_1) === parseInt(userId);
                            
                            const otherUserPhoto = isUser1 ? c.FOTO_USUARIO_2 : c.FOTO_USUARIO_1;
                            let profileImage = './assets/images/perfil.svg';
                            if (otherUserPhoto) {
                                if (otherUserPhoto.startsWith('http')) {
                                    profileImage = otherUserPhoto;
                                } else {
                                    profileImage = global_reposerver + '/public/' + otherUserPhoto;
                                }
                            }

                            // Determinar el nombre del otro usuario basado en IDs, no en nombres
                            const otherUserName = isUser1 ? c.NOMBRE_USUARIO_2 : c.NOMBRE_USUARIO_1;
                            const otherUserId = isUser1 ? c.ID_USUARIO_2 : c.ID_USUARIO_1;
                            const otherUserOficial = isUser1 ? (c.OFICIAL_USUARIO_2 || 0) : (c.OFICIAL_USUARIO_1 || 0);
                            
                            freshConversations.push({
                                id: c.ID,
                                image: profileImage,
                                name: otherUserName,
                                authorLastMessage: c.ULTIMO_MENSAJE ? c.ULTIMO_MENSAJE.AUTOR_ULTIMO_MENSAJE : otherUserName,
                                lastMessage: lastMessage,
                                lastMessageTime: this.formatTime(c.FECHA_ACTUALIZACION),
                                unreadCount: c.MENSAJES_NO_LEIDOS || 0,
                                isBlocked: c.BLOQUEADO || false,
                                otherUserId: otherUserId,
                                oficial: Number(otherUserOficial) || 0
                            });
                        }
                    }

                    // Merge incremental como ya lo tienes
                    for (let i = 0; i < freshConversations.length; i++) {
                        const fresh = freshConversations[i];
                        const existingIndex = this.conversations.findIndex(c => c.id === fresh.id);

                        if (existingIndex !== -1) {
                            Object.assign(this.conversations[existingIndex], fresh);
                            if (existingIndex !== i) {
                                const [item] = this.conversations.splice(existingIndex, 1);
                                this.conversations.splice(i, 0, item);
                            }
                        } else {
                            this.conversations.splice(i, 0, fresh);
                        }
                    }
                    for (let i = this.conversations.length - 1; i >= 0; i--) {
                        if (!freshConversations.some(fc => fc.id === this.conversations[i].id)) {
                            this.conversations.splice(i, 1);
                        }
                    }

                    const oficialMap = new Map();
                    freshConversations.forEach(conv => {
                        if(conv.otherUserId)
                        {
                            oficialMap.set(conv.otherUserId, conv.oficial);
                        }
                    });

                    this.conversations.forEach(conv => {
                        if(conv.otherUserId && oficialMap.has(conv.otherUserId))
                        {
                            conv.oficial = oficialMap.get(conv.otherUserId);
                        }
                    });
                }
            } catch (error) {
                console.error("Error fetching user data:", error);
            } finally {
                if (!silent) {
                    !this.isNotSilentLoading; // Reset loading state
                }
            }
        },

        async createConversation(usuario) {
            // Verifica si ya existe la conversación en el frontend
            const exists = this.conversations.some(
                c => c.name === usuario.NOMBRE
            );
            if (exists) {
                const existingConv = this.conversations.find(c => c.name === usuario.NOMBRE);
                this.selectConversation(existingConv);
                return { existingConversationId: existingConv.id };
            }
            
            try {
                this.isLoadingConversations = true;
                
                // Obtener ID de usuario con fallbacks
                let userId = this.usuario.ID;
                
                if (!userId) {
                    Swal.fire({
                        title: '<strong>¡Debes iniciar sesión!</strong>',
                        showConfirmButton: true,
                        confirmButtonText: 'Iniciar sesión',
                        customClass: {
                            popup: 'swal-alertasesion-bg',
                            confirmButton: 'swal-alerta-sesion-confirm'
                        },
                        didOpen: () => { document.activeElement.blur(); }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = './login';
                        }
                    });
                    return null;
                }
                
                const payload = {
                    ID_USUARIO_1: +userId,
                    ID_USUARIO_2: +usuario.ID
                };
                
                const res = await axios.post(`${this.global_apiserver}/public/blogui/conversaciones`, payload);
                
                if (res.data.response === "success") {
                    // Conversación creada exitosamente
                    const conversationId = res.data.data.conversation_id;
                    
                    // Actualizar lista de conversaciones en segundo plano
                    setTimeout(() => {
                        this.getConversations(true);
                    }, 1000);
                    
                    return { conversationId: conversationId };
                } else {
                    throw new Error(res.data.message || "No se pudo crear la conversación");
                }
                
            } catch (err) {
                console.error('Error creating conversation:', err);
                
                // Manejar error 409 específicamente (conversación ya existe)
                if (err.response && err.response.status === 409) {
                    const responseData = err.response.data;
                    
                    if (responseData.error_code === "CONVERSATION_ALREADY_EXISTS" && responseData.data?.conversation_id) {
                        // La conversación ya existe, obtener su ID
                        const existingConversationId = responseData.data.conversation_id;
                        
                        // Actualizar lista de conversaciones para obtener la conversación existente
                        await this.getConversations(true);
                        
                        // Buscar la conversación en la lista actualizada
                        const existingConv = this.conversations.find(c => c.id === existingConversationId);
                        
                        if (existingConv) {
                            // Si se encuentra en la lista, seleccionarla
                            this.selectConversation(existingConv);
                            return { existingConversationId: existingConversationId };
                        } else {
                            // Si no se encuentra en la lista (conversación sin mensajes), crear objeto temporal
                            const tempConversation = {
                                id: existingConversationId,
                                image: usuario.FOTO_PERFIL || './assets/images/perfil.svg',
                                name: usuario.NOMBRE,
                                authorLastMessage: '',
                                lastMessage: '',
                                lastMessageTime: this.formatTime(new Date().toISOString()),
                                otherUserId: usuario.ID,
                                oficial: Number(usuario.OFICIAL) || 0
                            };

                            if(usuario.ID)
                            {
                                try
                                {
                                    tempConversation.oficial = Number(usuario.OFICIAL) || 0;
                                }
                                catch(error)
                                {
                                }
                            }
                            
                            this.selectConversation(tempConversation);
                            return { conversationId: existingConversationId };
                        }
                    }
                }
                
                // Para otros tipos de errores
                console.error('Error al crear conversación:', err);
                alert("No se pudo crear la conversación.");
                return null;
                
            } finally {
                this.isLoadingConversations = false;
            }
        },
        formatTime: function(dateString) {
            if (!dateString) return '';
            
            const date = new Date(dateString);
            const now = new Date();
            const diff = now - date;
            
            // Si es del mismo día, mostrar hora
            if (date.toDateString() === now.toDateString()) {
                return date.toLocaleTimeString('es-ES', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });
            }
            
            // Si es de ayer
            const yesterday = new Date(now);
            yesterday.setDate(yesterday.getDate() - 1);
            if (date.toDateString() === yesterday.toDateString()) {
                return 'Ayer';
            }
            
            // Si es de esta semana
            const diffDays = Math.floor(diff / (1000 * 60 * 60 * 24));
            if (diffDays < 7) {
                return date.toLocaleDateString('es-ES', { weekday: 'short' });
            }
            
            // Si es más antiguo, mostrar fecha
            return date.toLocaleDateString('es-ES', { 
                day: '2-digit', 
                month: '2-digit' 
            });
        },
        async selectConversation(conversation) {
            // if (this.currentConversation && this.currentConversation.id === conversation.id) return;
            
            appMessages.currentPage = 1;
            appMessages.hasLoadedAll = false;
            appMessages.messages = [];
            appMessages.isLoading = false;

            this.currentConversation = conversation;  
            this.selectedConversation = true;
            sharedState.selectedConversation = conversation;
            
            // Pasar información de bloqueo a appMessages
            appMessages.isConversationBlocked = conversation.isBlocked || false;
            
            setTimeout(() => {
                if (appMessages.messages.length === 0) {
                    appMessages.currentConversation = conversation;
                    appMessages.selectedConversation = true;
                    appMessages.isLoading = false;
                    appMessages.loadMessages(1, false);
                }
            }, 300);
            
            // Marcar notificación de chat como vista cuando se abre la conversación
            try {
                const currentUserId = this.usuario.ID || window.BLOGUI_USER_ID;
                const otherUserId = conversation.otherUserId;
                
                if (currentUserId && otherUserId) {
                    axios.put(`${this.global_apiserver}/public/blogui/user/notifications/chat-seen`, {
                        id_usuario: currentUserId,
                        from_user: otherUserId
                    }).catch(() => {});
                }
            } catch (e) {
                console.log('Error marking chat notification as seen:', e);
            }
        },
        checkIsMobile: function() {
            this.isMobile = window.innerWidth <= 884 ? 1 : 0;
            sharedState.isMobile = this.isMobile;
            appMessages.isMobile = this.isMobile;
        },
        setupPolling: function() {
            this.pollingInterval = setInterval(() => {
                // Obtener timestamp actual
                const now = Date.now();
                const timeSinceLastUpdate = now - (this.lastConversationsUpdate || 0);
                
                // Actualizar siempre, pero ajustar frecuencia según estado
                const shouldUpdate = !appMessages.currentConversation || timeSinceLastUpdate > 40000;
                
                if (shouldUpdate) {
                    this.getConversations(true);
                    this.lastConversationsUpdate = now;
                    
                    // Verificar si necesitamos refrescar conversaciones por nombres incorrectos
                    this.refreshConversationsIfNeeded();
                }
            }, 30000);
        },
        openUserModal() {
            appModal.openModal(this.allUsers);
        },
        async verificarTutorialChat() {
            return;
            const chatTutorialKey = 'tutorial_chat_v1';
            const idUsuario = window.BLOGUI_USER_ID;
            if (!idUsuario) return;

            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${idUsuario}`);
                if (response.data.response === 'success') {
                    const user = response.data.data;
                    let vistos = {};
                    if (user.TUTORIALES_VISTOS) {
                        try {
                            vistos = typeof user.TUTORIALES_VISTOS === 'string' 
                                ? JSON.parse(user.TUTORIALES_VISTOS) 
                                : user.TUTORIALES_VISTOS;
                        } catch (e) {
                            vistos = {};
                        }
                    }
                    
                    if (!vistos || !vistos[chatTutorialKey]) {
                        setTimeout(() => {
                            this.iniciarTutorialChat(chatTutorialKey);
                        }, 1500); // Un pequeño delay para que el usuario vea primero sus chats
                    }
                }
            } catch (e) { console.error("Error tutorial chat:", e); }
        },

iniciarTutorialChat() {
    return;
    if (!window.driver || !window.driver.js) return;
    const driver = window.driver.js.driver;
    
    const stepsList = [
        { 
            popover: { title: 'Conecta con la comunidad', description: 'Este es tu espacio de Chat para conectar con otros escritores en tiempo real.', side: 'center', align: 'center' } 
        },
        { 
            element: '.chat__conversations', 
            popover: { title: 'Tus conversaciones', description: 'Aquí aparecerán todos tus chats activos ordenados por los más recientes.', side: 'right', align: 'start' } 
        },
        { 
            element: '.chat__add-button', 
            popover: { 
                title: 'Inicia una conversación', 
                description: 'Haz clic en el botón "+" para buscar usuarios y comenzar una nueva charla.', 
                side: 'right', 
                align: 'center',
                onNextClick: () => {
                    this.openUserModal(); 
                    setTimeout(() => { driverObj.moveNext(); }, 400); 
                }
            }
        },
        { 
            element: '.chat-modal__box', 
            popover: { 
                title: 'Elige a tu compañero', 
                description: 'Busca por nombre o selecciona a alguien de la lista para empezar a escribir.', 
                side: 'right', 
                align: 'start',
                onNextClick: () => {
                    const demoConv = {
                        id: 'demo-tutorial',
                        name: 'Blogui Amigo (Demo)',
                        image: './assets/images/perfil.svg',
                        lastMessage: '¡Hola! Bienvenido al chat.',
                        authorLastMessage: 'Blogui Amigo',
                        lastMessageTime: 'Ahora',
                        unreadCount: 0
                    };
                    this.conversations.unshift(demoConv);
                    this.selectConversation(demoConv);
                    appModal.closeModal(); 
                    setTimeout(() => { driverObj.moveNext(); }, 300);
                }
            }
        },
        { 
            element: '.chat__input-text', 
            popover: { 
                title: 'Tu voz cuenta', 
                description: 'Escribe tu mensaje aquí. Puedes compartir tus ideas y pensamientos.', 
                side: 'top', 
                align: 'center',
                offset: 20 
            } 
        },
        { 
element: '.chat__emoji-button, .chat__emoji-icon, [class*="emoji"]', 
    popover: { 
        title: 'Expresa tus emociones', 
        description: '¡No olvides los emojis! Dale vida a tus mensajes con un toque de color y sentimiento.', 
        side: 'top', 
        align: 'center',
        offset: 25
            } 
        },
        { 
            element: '.chat__send-button', 
            popover: { 
                title: '¡Envíalo!', 
                description: 'Dale clic a enviar para comenzar la magia.', 
                side: 'top', 
                align: 'end'
            } 
        }
    ];

    const driverObj = driver({
        showProgress: false, // Desactivamos el texto feo nativo
        animate: true,
        overlayColor: 'rgba(0, 0, 0, 0.95)',
        stagePadding: 5,
        doneBtnText: '¡Entendido!',
        nextBtnText: 'Siguiente',
        prevBtnText: 'Anterior',
        steps: stepsList,
        onCloseClick: () => {
            this.conversations = this.conversations.filter(c => c.id !== 'demo-tutorial');
            appModal.closeModal();
            driverObj.destroy();
        },
        onNextClick: () => {
            const currentIndex = driverObj.getActiveIndex();
            if (currentIndex === stepsList.length - 1) {
                this.conversations = this.conversations.filter(c => c.id !== 'demo-tutorial');
                appModal.closeModal();
                axios.put(`${global_apiserver}/public/blogui/usuario/tutorial-visto`, {
                    id_usuario: window.BLOGUI_USER_ID,
                    tutorial_key: 'tutorial_chat_v1'
                });
                driverObj.destroy();
            } else {
                driverObj.moveNext();
            }
        },
        onPopoverRendered: (popover) => {
            const description = popover.wrapper.querySelector('.driver-popover-description');
            const footer = popover.wrapper.querySelector('.driver-popover-footer');
            if (description && footer) {
                const existingDots = popover.wrapper.querySelector('.custom-driver-dots');
                if (existingDots) existingDots.remove();
                const dotsContainer = document.createElement('div');
                dotsContainer.className = 'custom-driver-dots';
                const currentStepIndex = driverObj.getActiveIndex(); 
                stepsList.forEach((_, index) => {
                    const dot = document.createElement('div');
                    dot.className = 'custom-driver-dot';
                    if (index === currentStepIndex) dot.classList.add('active');
                    dotsContainer.appendChild(dot);
                });
                description.parentNode.insertBefore(dotsContainer, footer);
                const prevBtn = popover.wrapper.querySelector('.driver-popover-prev-btn');
                if (prevBtn) {
                    prevBtn.style.visibility = currentStepIndex === 0 ? 'hidden' : 'visible';
                }
            }
        },
        onDestroyStarted: () => {
            this.conversations = this.conversations.filter(c => c.id !== 'demo-tutorial');
            appModal.closeModal();
            driverObj.destroy();
        }
    });

    driverObj.drive();
}
    }
});

let appMessages = new Vue({
    el: "#vue-messages",
    data: {
        messages: [],
        isMobile: sharedState.isMobile,
        currentConversation: null,
        sharedState: sharedState,
        newMessage: '',
        currentPage: 1,
        totalPages: 0,
        isLoading: false,
        isLoadingMore: false,
        realtimePollingInterval: null,
        lastMessageId: null,
        showEmojiPanel: false,
        esUsuarioActivo: false,
        verificandoUsuario: true,
        otherUserInactive: false,
        isConversationBlocked: false,
        emojis: ['😀', '😁', '😂', '🤣', '😃', '😄', '😅', '😆', '😉', '😊', '😋', '😎', '😍', '😘', '🥰', '😗', '😙', '😚', '🙂', '🤗', '🤩', '🤔', '🤨', '😐', '😑', '😶', '🙄', '😏', '😣', '😥', '😮', '🤐', '😯', '😪', '😫', '😴', '😌', '😛', '😜', '😝', '🤤', '😒', '😓', '😔', '😕', '🙃', '🤑', '😲', '☹️', '🙁', '😖', '😞', '😟', '😤', '😢', '😭', '😦', '😧', '😨', '😩', '🤯', '😬', '😰', '😱', '🥵', '🥶', '😳', '🤪', '😵', '😡', '😠', '🤬', '😷', '🤒', '🤕']
    },
    mounted: async function() {
        this.esUsuarioActivo = await appChat.getEsUsuarioActivo();
        // Sincronizar verificandoUsuario con appChat
        this.verificandoUsuario = appChat.verificandoUsuario;
        window.waitForBloguiSession(() => {
            this.checkIsMobile();
            window.addEventListener("resize", this.checkIsMobile);
            window.addEventListener("resize", this.updateContainerHeight);

            // Cargar usuario inmediatamente sin esperar variables de sesión
            appChat.getUser();

            // Watch for changes to the shared state's selectedConversation
            this.$watch('sharedState.selectedConversation', async (newVal, oldVal) => {
                // Limpiar listener de scroll anterior
                this.removeScrollListener();
                // Clear previous realtime polling
                this.stopRealtimePolling();
                if (newVal) {
                    this.isLoading = true;
                    this.currentConversation = newVal;
                    this.messages = [];

                    await this.loadMessages(1, false);
                    // Hacer scroll al final después de cargar los mensajes
                    this.$nextTick(() => {
                        setTimeout(() => {
                            this.scrollToBottom();
                        }, 100);
                    });

                    setTimeout(() => {
                        this.markAllMessagesAsSeen();
                    }, 1500);
                    // Start realtime polling for new messages
                    this.startRealtimePolling();
                } else {
                    this.currentConversation = null;
                    this.messages = [];
                    // Limpiar listener de scroll si no hay conversación
                    this.removeScrollListener();
                }
            });

            setTimeout(() => {
                this.updateContainerHeight();
                this.setupScrollListener();

                if (this.sharedState.selectedConversation) {
                    this.isLoading = false;
                    this.currentConversation = this.sharedState.selectedConversation;
                    this.loadMessages(1, false).then(() => {
                        // Hacer scroll al final después de cargar los mensajes iniciales
                        this.$nextTick(() => {
                            setTimeout(() => {
                                this.scrollToBottom();
                            }, 200);
                        });
                    });
                }
            }, 200);
        });
    },
    beforeDestroy: function() {
        window.removeEventListener("resize", this.checkIsMobile);
        window.removeEventListener("resize", this.updateContainerHeight);
        this.removeScrollListener();
        this.stopRealtimePolling();
    },
    watch: {
        verificandoUsuario: function(newVal, oldVal) {
            // Sincronizar con appChat cuando cambie
            if (window.appChat && window.appChat.verificandoUsuario !== newVal) {
                window.appChat.verificandoUsuario = newVal;
            }
        }
    },
    computed: {},
    methods: {
        checkIsMobile: function() {
            this.isMobile = window.innerWidth <= 884 ? 1 : 0;
        },
        startRealtimePolling: function() {
            this.stopRealtimePolling();

            // start polling every 2 seconds
            this.realtimePollingInterval = setInterval(() => {
                if (this.currentConversation && this.messages.length > 0) {
                    this.pollNewMessages();
                }
            }, 2000);
        },

        stopRealtimePolling: function() {
            if (this.realtimePollingInterval) {
                clearInterval(this.realtimePollingInterval);
                this.realtimePollingInterval = null;
            }
        },
        returnToConversations: function() {
            const messagesContainer = document.querySelector('.chat__conversation-messages');
            if (messagesContainer && this.handleScroll) {
                messagesContainer.removeEventListener('scroll', this.handleScroll);
            }
            // Stop realtime polling when leaving conversation
            this.stopRealtimePolling();
            
            sharedState.selectedConversation = null;
            this.currentConversation = null;
            this.messages = [];
            this.currentPage = 1;
            this.totalPages = 0;
            this.isLoading = false;
            this.isLoadingMore = false;
            
            appChat.currentConversation = null;
            appChat.selectedConversation = false;
            // Forzar actualización inmediata de conversaciones al cerrar
            setTimeout(() => {
                appChat.getConversations(true);
            }, 500);
        },
        handleKeyPress: function(event) {
            if (event.key === 'Enter') {
                this.handleSendMessage();
            }
        },
        handleSendMessage: function() {
            if (this.newMessage.trim()) {
                // Verificar si la conversación está bloqueada
                if (this.isConversationBlocked) {
                    Swal.fire({
                        title: 'Conversación bloqueada',
                        text: 'No puedes enviar mensajes a este usuario. La conversación está bloqueada.',
                        icon: 'warning',
                        confirmButtonText: 'Entendido'
                    });
                    this.newMessage = '';
                    return;
                }
                
                const messageToSend = this.newMessage.trim();
                this.newMessage = '';
                this.sendMessage(messageToSend);
            }
        },
        async pollNewMessages() {
            try {
                if (!this.currentConversation || this.messages.length === 0) {
                    return;
                }

                const realMessages = this.messages.filter(msg => !String(msg.id).startsWith('temp-'));

                if (realMessages.length === 0) {
                    return;
                }

                // Get the ID of the last message we have
                const lastRealMessage = realMessages[realMessages.length - 1];
                if (!lastRealMessage || !lastRealMessage.id) {
                    return;
                }

                const conversationId = this.currentConversation.id;
                const lastMessageId = lastRealMessage.id;
                const api = global_apiserver;
                const userId = window.BLOGUI_USER_ID;

                // Call endpoint nuevos/mensajes to get only new messages
                const url = `${api}/public/blogui/user/conversaciones/${conversationId}/mensajes/nuevos?last_message_id=${lastMessageId}&id_usuario=${userId}`;
                const response = await axios.get(url);

                if (response.data.response !== 'success' || response.data.data.length === 0) {
                    return;
                }

                const newMessages = response.data.data;

                // get current user data
                if (!window.isUserAuthenticated()) return;
                const currentUserId = window.BLOGUI_USER_ID;

                // Format new messages
                const formattedNewMessages = newMessages.map(msg => {
                    let profileImage = './assets/images/perfil.svg';
                    if (msg.FOTO_AUTOR) {
                        if (msg.FOTO_AUTOR.startsWith('http')) {
                            profileImage = msg.FOTO_AUTOR;
                        } else {
                            profileImage = global_reposerver + '/public/' + msg.FOTO_AUTOR;
                        }
                    }

                    return {
                        id: msg.ID,
                        sender: msg.NOMBRE_AUTOR,
                        text: msg.CONTENIDO,
                        time: this.formatMessageTime(msg.FECHA_CREACION),
                        image: profileImage,
                        isCurrentUser: msg.AUTHOR == currentUserId,
                        authorId: msg.AUTHOR,
                        visto: msg.VISTO
                    };
                });
                
                // Verificar que no se agreguen mensajes duplicados
                const existingMessageIds = new Set(this.messages.map(msg => msg.id));
                const trulyNewMessages = formattedNewMessages.filter(msg => !existingMessageIds.has(msg.id));
                
                // Solo agregar mensajes que realmente son nuevos
                if (trulyNewMessages.length > 0) {
                    this.messages.push(...trulyNewMessages);
                }
                // Actualizar conversaciones cuando hay mensajes nuevos de otros usuarios
                const messagesFromOthers = trulyNewMessages.filter(msg => !msg.isCurrentUser);
                if (messagesFromOthers.length > 0) {
                    this.markAllMessagesAsSeen();
                    const lastMessageFromOther = messagesFromOthers[messagesFromOthers.length - 1];
                     // Actualizar la conversación en la lista
                    this.updateConversationWithNewMessage(
                        conversationId,
                        lastMessageFromOther.text,
                        lastMessageFromOther.sender,
                        lastMessageFromOther.time,
                        true
                    );
                }


                // Scroll to bottom to show new messages
                this.$nextTick(() => {
                    setTimeout(() => {
                        this.scrollToBottom();
                    }, 100);
                });

                // Mark new messages as seen if they are from other users
                const hasUnseenMessages = trulyNewMessages.some(msg => !msg.isCurrentUser && msg.visto === 0);
                if (hasUnseenMessages) {
                    setTimeout(() => {
                        this.markAllMessagesAsSeen();
                    }, 1000);
                }

            } catch (error) {
                console.log('Polling error (normal):', error.message);
            }
        },

        updateConversationWithNewMessage(conversationId, messageText, authorName, messageTime, isActiveConversation = false) {
            const conversation = appChat.conversations.find(c => c.id === conversationId);

            if (conversation) {
                conversation.lastMessage = messageText;
                conversation.authorLastMessage = authorName;
                conversation.lastMessageTime = messageTime;
                
                if (!isActiveConversation && (!this.currentConversation || this.currentConversation.id !== conversationId)) {
                    conversation.unreadCount = (conversation.unreadCount || 0) + 1;
                }
            }

            const index = appChat.conversations.indexOf(conversation);
            if (index > 0) {
                appChat.conversations.splice(index, 1);
                appChat.conversations.unshift(conversation);
            }

            appChat.$forceUpdate();
        },

        toggleEmojiPanel: function() {
            this.showEmojiPanel = !this.showEmojiPanel;
        },

        addEmoji: function(emoji) {
            this.newMessage += emoji;
            this.showEmojiPanel = false;
        },

        handleFileUpload: function() {
            this.$nextTick(() => {
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.click();
                }
            });
        },

        onFileSelected: function(event) {
            const file = event.target.files[0];
            if (!file) return;

            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'text/plain'];
            if (!allowedTypes.includes(file.type)) {
                alert('Tipo de archivo no permitido. Solo se permiten imágenes, PDF y archivos de texto.');
                return;
            }

            const maxSize = 5 * 1024 * 1024; // 5MB
            if (file.size > maxSize) {
                alert('El archivo es demasiado grande. Máximo 5MB.');
                return;
            }

            this.uploadFile(file);

            event.target.value = '';
        },

        async uploadFile(file) {
        let tempId;
        
        try {
            if (!this.currentConversation) return;

            if (!window.isUserAuthenticated()) return;
            const currentUserId = window.BLOGUI_USER_ID;
            const userData = {
                data: {
                    data: {
                        ID: window.BLOGUI_USER_ID,
                        NOMBRE: window.BLOGUI_USER?.NOMBRE || 'Usuario',
                        FOTO_PERFIL: window.BLOGUI_USER?.FOTO_PERFIL || null
                    }
                }
            };
            const conversationId = this.currentConversation.id;

            const formData = new FormData();
            formData.append('file', file);
            
            const additionalData = {
                id_usuario: currentUserId,
                descripcion: `Archivo subido en conversación ${conversationId}`,
                tipo: 'chat'
            };
            formData.append('data', JSON.stringify(additionalData));

            // Mensaje temporal mientras se sube el archivo
            tempId = 'temp-' + Date.now();
            const newMsg = {
                id: tempId,
                sender: userData.data.data.NOMBRE,
                text: `📎 Subiendo archivo: ...`,
                time: new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' }),
                image: userData.data.data.FOTO_PERFIL ? global_reposerver + '/public/' + userData.data.data.FOTO_PERFIL : './assets/images/perfil.svg',
                isCurrentUser: true,
                authorId: currentUserId,
                visto: 0,
                isUploading: true
            };
            this.messages.push(newMsg);
            this.$nextTick(() => this.scrollToBottom());

            const response = await axios.post(
                `${global_apiserver}/public/blogui/upload`,
                formData,
                {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }
            );

            if (response.data.response === 'success') {
                const messageContent = JSON.stringify({
                    type: 'file',
                    file_path: response.data.data.url.replace(window.location.origin, ''),
                    original_name: file.name,
                    file_type: file.type,
                    file_size: file.size,
                    archivo_id: response.data.data.id
                });

                // Enviar mensaje con el archivo al chat
                const messageResponse = await axios.post(`${global_apiserver}/public/blogui/user/conversaciones/${conversationId}/mensajes`, {
                    author: currentUserId,
                    contenido: messageContent
                });

                if (messageResponse.data.response === 'success') {
                    // Reemplazar mensaje temporal con el mensaje real
                    const tempIndex = this.messages.findIndex(msg => msg.id === tempId);
                    if (tempIndex !== -1) {
                        this.messages[tempIndex] = {
                            id: messageResponse.data.data.id,
                            sender: userData.data.data.NOMBRE,
                            text: `📎 ${file.name}`,
                            filePath: response.data.data.url,
                            fileName: file.name,
                            fileType: file.type,
                            time: new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' }),
                            image: userData.data.data.FOTO_PERFIL ? global_reposerver + '/public/' + userData.data.data.FOTO_PERFIL : './assets/images/perfil.svg',
                            isCurrentUser: true,
                            authorId: currentUserId,
                            visto: 0,
                            isFile: true
                        };
                    }

                    // Actualizar conversación
                    this.updateConversationOptimista(conversationId, `📎 ${file.name}`, userData.data.data.NOMBRE);
                } else {
                    throw new Error(messageResponse.data.message || 'Error al crear mensaje');
                }
            } else {
                throw new Error(response.data.message || 'Error al subir archivo');
            }

        } catch (error) {
            console.error('Error al subir archivo:', error);
            
            // Remover mensaje temporal en caso de error
            if (tempId) {
                const tempIndex = this.messages.findIndex(msg => msg.id === tempId);
                if (tempIndex !== -1) {
                    this.messages.splice(tempIndex, 1);
                }
            }
            
            // Mostrar error específico
            if (error.response && error.response.data && error.response.data.message) {
                alert(`Error al subir archivo: ${error.response.data.message}`);
            } else {
                alert("Error al subir el archivo. Por favor intenta de nuevo.");
            }
        }
    },

        async loadMessages(page = 1, appendPrevious = false) {
            if (this.isLoading) {
                return;
            }
            
            this.isLoading = true;
            
            try {
                if (!this.currentConversation) {
                    this.messages = [];
                    return;
                }
                
                const conversationId = this.currentConversation.id;
                const limit = 30;
                const api = global_apiserver;
                const userId = window.BLOGUI_USER_ID;
                const url = `${api}/public/blogui/user/conversaciones/${conversationId}/mensajes?page=${page}&limit=${limit}&id_usuario=${userId}`;
                
                const response = await axios.get(url);
                if (response.data.response !== 'success' || !response.data.data) {
                    return;
                }
                
                const apiMessages = response.data.data;

                if (!window.isUserAuthenticated()) return;
                const currentUserId = window.BLOGUI_USER_ID;
                // Después de formatear mensajes checamos si la cuenta del otro autor está desactivada o eliminada
                this.otherUserInactive = apiMessages.some(msg => {
                    return (msg.AUTHOR != currentUserId && msg.ACTIVO_AUTOR == 0);
                });

                // Format messages for display
                const formattedMessages = apiMessages.map(msg => {
                    let profileImage = './assets/images/perfil.svg';
                    if (msg.FOTO_AUTOR) {
                        if (msg.FOTO_AUTOR.startsWith('http')) {
                            profileImage = msg.FOTO_AUTOR;
                        } else {
                            profileImage = global_reposerver + '/public/' + msg.FOTO_AUTOR;
                        }
                    }

                    // Verificar si el mensaje es un archivo
                    let isFile = false;
                    let fileName = '';
                    let filePath = '';
                    let messageText = msg.CONTENIDO || '';

                    try {
                        const contentData = JSON.parse(msg.CONTENIDO);
                        if (contentData.type === 'file') {
                            isFile = true;
                            fileName = contentData.original_name;
                            // Usar la URL completa si está disponible, sino construir con global_reposerver
                            filePath = contentData.file_path.startsWith('http') 
                                ? contentData.file_path 
                                : window.location.origin + contentData.file_path;
                            messageText = `📎 ${fileName}`;
                        }
                    } catch (e) {
                        // No es JSON, es texto normal
                    }
                    
                    return {
                        id: msg.ID,
                        sender: msg.NOMBRE_AUTOR,
                        text: messageText,
                        time: this.formatMessageTime(msg.FECHA_CREACION),
                        image: profileImage,
                        isCurrentUser: (msg.ID_REMITENTE || msg.AUTHOR) == currentUserId,
                        authorId: msg.AUTHOR,
                        visto: msg.VISTO,
                        isFile: isFile,
                        fileName: fileName,
                        filePath: filePath
                    };
                });
                // Update message array
                if (appendPrevious) {
                    // Add older messages at the beginning
                    this.messages = [...formattedMessages, ...this.messages];
                } else {
                    // Replace all messages
                    this.messages = formattedMessages;
                    // Hacer scroll al final cuando se cargan mensajes nuevos
                    this.$nextTick(() => {
                        setTimeout(() => {
                            this.scrollToBottom();
                        }, 100);
                    });
                }
                
                // Update pagination info
                if (response.data.pagination) {
                    const pagination = response.data.pagination;
                    this.currentPage = pagination.current_page;
                    this.totalPages = pagination.total_pages;
                }
                
                // Mark messages as seen if needed
                if (this.messages.some(msg => !msg.isCurrentUser && msg.visto === 0)) {
                    this.markAllMessagesAsSeen();
                }
                
            } catch (error) {
                // Silent error handling
            } finally {
                // Reset loading state
                this.isLoading = false;
                
                // Hide loading indicators
                const indicators = document.querySelectorAll('.chat__loading-indicator, .chat__loading-top');
                indicators.forEach(el => {
                    if (el) el.style.display = 'none';
                });
            }
            // Después de actualizar los mensajes y hacer scroll
            this.$nextTick(() => {
                this.setupScrollListener();
            });
        },
        async markAllMessagesAsSeen() {
            try {
                if (!this.currentConversation) {
                    return;
                }
                
                if (!window.isUserAuthenticated()) return;
                const conversationId = this.currentConversation.id;
                const currentUserId = window.BLOGUI_USER_ID;
                
                // Llamar al endpoint para marcar mensajes como vistos
                await axios.put(`${global_apiserver}/public/blogui/user/conversaciones/${conversationId}/mensajes/visto`, {
                    id_usuario: currentUserId
                });
                
                // Actualizar estado local de mensajes
                this.messages = this.messages.map(message => {
                    if (!message.isCurrentUser) {
                        message.visto = 1;
                    }
                    return message;
                });
                
                // Actualizar el contador de no leídos en la conversación actual
                const conversationIndex = appChat.conversations.findIndex(conv => conv.id === conversationId);
                if (conversationIndex !== -1) {
                    appChat.conversations[conversationIndex].unreadCount = 0;
                    appChat.$forceUpdate();
                }
                
            } catch (error) {
                console.error("Error marking messages as seen:", error);
            }
        },
        async loadMoreMessages() {
            if (this.isLoading || this.isLoadingMore) return;
            if (this.currentPage >= this.totalPages) return;
            const messagesContainer = document.querySelector('.chat__conversation-messages');
            // Encuentra el primer mensaje visible
            let firstMsg = null;
            let firstMsgId = null;
            let firstMsgOffset = 0;
            if (messagesContainer) {
                const children = Array.from(messagesContainer.children);
                firstMsg = children.find(child => child.classList.contains('message-container'));
                if (firstMsg) {
                    firstMsgId = firstMsg.getAttribute('data-id');
                    firstMsgOffset = firstMsg.getBoundingClientRect().top - messagesContainer.getBoundingClientRect().top;
                }
            }
            this.isLoadingMore = true;
            try {
                const nextPage = this.currentPage + 1;
                await this.loadMessages(nextPage, true);
                this.$nextTick(() => {
                    const messagesContainerAfter = document.querySelector('.chat__conversation-messages');
                    if (messagesContainerAfter && firstMsgId) {
                        const newFirstMsg = messagesContainerAfter.querySelector(`[data-id='${firstMsgId}']`);
                        if (newFirstMsg) {
                            const newOffset = newFirstMsg.getBoundingClientRect().top - messagesContainerAfter.getBoundingClientRect().top;
                            messagesContainerAfter.scrollTop += newOffset - firstMsgOffset;
                        }
                    }
                });
            } finally {
                this.isLoadingMore = false;
            }
        },
        setupScrollListener() {
            setTimeout(() => {
                const messagesContainer = document.querySelector('.chat__conversation-messages');
                if (!messagesContainer) {
                    return;
                }
                // Eliminar listener previo para evitar duplicados
                this.removeScrollListener();
                // Crear función de scroll con debounce
                this.handleScroll = this.debounce((event) => {
                    const container = event.target;
                    
                    // Detectar cuando estamos cerca del inicio para cargar mensajes antiguos
                    if (container.scrollTop <= 100 && !this.isLoading) {
                        // Solo cargar si hay más páginas disponibles
                        if (this.currentPage < this.totalPages) {
                            this.loadMoreMessages();
                        }
                    }
                }, 100);
                
                // Agregar el nuevo listener
                messagesContainer.addEventListener('scroll', this.handleScroll, { passive: true });
            }, 100);
        },
        removeScrollListener() {
            const messagesContainer = document.querySelector('.chat__conversation-messages');
            if (messagesContainer && this.handleScroll) {
                messagesContainer.removeEventListener('scroll', this.handleScroll);
                this.handleScroll = null;
            }
        },
        debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },
        formatMessageTime: function(dateString) {
            if (!dateString) return '';
            
            const date = new Date(dateString);
            const now = new Date();
            
            // Si es del mismo día, mostrar solo la hora
            if (date.toDateString() === now.toDateString()) {
                return date.toLocaleTimeString('es-ES', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });
            }
            
            // Si es de ayer
            const yesterday = new Date(now);
            yesterday.setDate(yesterday.getDate() - 1);
            if (date.toDateString() === yesterday.toDateString()) {
                return 'Ayer ' + date.toLocaleTimeString('es-ES', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });
            }
            
            // Si es más antiguo, mostrar fecha y hora
            return date.toLocaleDateString('es-ES', { 
                day: '2-digit', 
                month: '2-digit' 
            }) + ' ' + date.toLocaleTimeString('es-ES', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
        },        
        scrollToBottom() {
            this.$nextTick(() => {
                const messagesContainer = this.$refs.messagesContainer || document.querySelector('.chat__conversation-messages');
                if (messagesContainer) {
                    // Forzar el scroll al final con una pequeña demora para asegurar que el DOM esté actualizado
                    setTimeout(() => {
                        messagesContainer.scrollTop = messagesContainer.scrollHeight;
                        // Verificar que realmente se hizo scroll al final
                        if (messagesContainer.scrollTop < messagesContainer.scrollHeight - 10) {
                            messagesContainer.scrollTop = messagesContainer.scrollHeight;
                        }
                    }, 50);
                }
            });
        },
        updateConversationOptimista(conversationId, messageText, authorName, isNewConversation = false) {
            const conv = appChat.conversations.find(c => c.id === conversationId);
            
            if (conv) {
                // Actualizar conversación existente
                conv.lastMessage = messageText;
                conv.authorLastMessage = authorName;
                conv.lastMessageTime = new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
                
                // Mover al principio de la lista
                const index = appChat.conversations.indexOf(conv);
                if (index > 0) {
                    appChat.conversations.splice(index, 1);
                    appChat.conversations.unshift(conv);
                }
            } else if (isNewConversation && this.currentConversation) {
                // Si no existe en la lista y es una conversación nueva, agregarla
                const newConversationForList = {
                    id: conversationId,
                    image: this.currentConversation.image,
                    name: this.currentConversation.name,
                    authorLastMessage: authorName,
                    lastMessage: messageText,
                    lastMessageTime: new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' }),
                };
                
                // Agregar al principio de la lista
                appChat.conversations.unshift(newConversationForList);
            }
        },
        refreshConversationsIfNeeded(conversationId) {
            // Solo refrescar si la conversación no está en el primer puesto
            const firstConv = appChat.conversations[0];
            if (!firstConv || firstConv.id !== conversationId) {
                if (typeof appChat.getConversations === 'function') {
                    setTimeout(() => {
                        appChat.getConversations(true);
                    }, 500);
                }
            }
        },
        async sendMessage(messageText) {
            try {
                if (!messageText.trim() || !this.currentConversation) return;
                if (!window.isUserAuthenticated()) return;
                
                // Verificar si la conversación está bloqueada
                if (this.isConversationBlocked) {
                    Swal.fire({
                        title: 'Conversación bloqueada',
                        text: 'No puedes enviar mensajes a este usuario. La conversación está bloqueada.',
                        icon: 'warning',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                const currentUserId = window.BLOGUI_USER_ID;
                const userData = {
                    data: {
                        data: {
                            ID: window.BLOGUI_USER_ID,
                            NOMBRE: window.BLOGUI_USER?.NOMBRE || 'Usuario',
                            FOTO_PERFIL: window.BLOGUI_USER?.FOTO_PERFIL || null
                        }
                    }
                };
                const conversationId = this.currentConversation.id;
                
                // Verificar si es una conversación nueva (sin mensajes previos)
                const isNewConversation = this.messages.length === 0;
                
                // Mensaje 
                const tempId = 'temp-' + Date.now(); // ID temporal
                const newMsg = {
                    id: tempId,
                    sender: userData.data.data.NOMBRE,
                    text: messageText,
                    time: new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' }),
                    image: userData.data.data.FOTO_PERFIL ? global_reposerver + '/public/' + userData.data.data.FOTO_PERFIL : './assets/images/perfil.svg',
                    isCurrentUser: true,
                    authorId: currentUserId,
                    visto: 0
                };
                this.messages.push(newMsg);
                // Hacer scroll al final inmediatamente después de agregar el mensaje
                this.$nextTick(() => {
                    setTimeout(() => {
                        this.scrollToBottom();
                    }, 50);
                });

                // Envía al backend
                const response = await axios.post(`${global_apiserver}/public/blogui/user/conversaciones/${conversationId}/mensajes`, {
                    author: currentUserId,
                    contenido: messageText
                });

                if (response.data.response === 'success') {
                    // Reemplazar mensaje temporal con ID real
                    const tempIndex = this.messages.findIndex(msg => msg.id === tempId);
                    if (tempIndex !== -1 && response.data.data && response.data.data.id) {
                        this.messages[tempIndex].id = response.data.data.id;
                    }
                    // Actualizar la conversación en la lista (esto maneja tanto nuevas como existentes)
                    this.updateConversationOptimista(conversationId, messageText, userData.data.data.NOMBRE, isNewConversation);
                    
                    // Solo refrescar si no es una conversación nueva (para evitar duplicados)
                    if (!isNewConversation) {
                        this.refreshConversationsIfNeeded(conversationId);
                    }
                } else {
                    this.messages.pop();
                    alert(`Error: ${response.data.message}`);
                }
            } catch (error) {
                this.messages.pop();
                alert("Error al enviar el mensaje. Por favor intenta de nuevo.");
            }
        },
        updateContainerHeight: function() {
            this.$nextTick(() => {
                setTimeout(() => {
                    const messagesContainer = document.querySelector('.chat__conversation-messages');
                    const chatContainer = document.querySelector('.chat__messages');
                    const header = document.querySelector('.chat__conversation-header');
                    const input = document.querySelector('.chat__input');
                    
                    if (messagesContainer && chatContainer && header && input) {
                        // Forzar recálculo de dimensiones
                        const windowHeight = window.innerHeight;
                        const headerHeight = header.getBoundingClientRect().height;
                        const inputHeight = input.getBoundingClientRect().height;
                        
                        // Calcular altura disponible
                        let containerHeight;
                        if (this.isMobile) {
                            containerHeight = windowHeight - headerHeight - inputHeight - 40;
                        } else {
                            containerHeight = windowHeight - headerHeight - inputHeight - 120;
                        }
                        
                        // Aplicar altura mínima
                        const finalHeight = Math.max(200, containerHeight);
                        
                        // Aplicar estilos directamente
                        messagesContainer.style.height = finalHeight + 'px';
                        messagesContainer.style.overflowY = 'auto';
                        messagesContainer.style.overflowX = 'hidden';
                        
                        // Reconfigurar listener de scroll
                        this.setupScrollListener();
                        
                        // Aplicar scroll al final si es necesario
                        if (this.messages.length > 0 && !this.isInitialScrollDone) {
                            this.scrollToBottom();
                            this.isInitialScrollDone = true;
                        }
                    }
                }, 50);
            });
        },
    },
});