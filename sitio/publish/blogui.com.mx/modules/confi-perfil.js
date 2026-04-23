let bloqueoActivo = false;
let tiempoBloqueo = null;
let maxIntentos = 5;
axios.defaults.headers.common['token'] = global_token; // for all request
if (typeof window.GLOBAL_SESION !== 'undefined') {
    axios.defaults.headers.common['sesion'] = window.GLOBAL_SESION;
}

let appPerfil = new Vue({
    el: '#appPerfil',
    data: {
        highlightedFields: [],
        global_apiserver: window.global_apiserver || '/api',
        global_reposerver: window.global_reposerver || '',
        intentosPassword: 0,
        usuario: {
            ID: '',
            NOMBRE: '',
            EMAIL: '',
            USUARIO: '',
            BIOGRAFIA: '',
            FOTO_PERFIL: '',
            LINK_EXTERNO: '',
            NOTIFICACIONES_EMAIL: null,
            SEXO: 'PREFIERO_NO_DECIR',
            FECHA_NACIMIENTO: null,
            TELEFONO: null    
        },
        opcionesRedes: [],
        redes: [],
        hasDirtyRedesSociales: false,

        modalRecuperacionVisible: false,
        recuperacion: {
            email: '',
            token: ''
        },
        password_requirements: {
            length: false,
            uppercase: false,
            lowercase: false,
            number: false
        },
        mostrarPasswordNueva: false,
        mostrarPasswordConfirm: false,
        current_intent_token: 0,
        password: '',
        password_nueva: '',
        password_confirm: '',
        fotoPerfilPut: null,
        seccionActiva: '',
        cargando: false,
        cropper: null,
        modalVisible: false,
        modalVisible2: false,
        archivoSeleccionado: null,
        fotoPreview: null,

        token: null,
        tokenCambioPassword: null,
        password: '',
        password_nueva: '',
        password_confirm: '',
        passwordValidada: false,
        passwordError: '',
        cargando: false,
        intentosPassword: 0,
        input_errors: {
            password_nueva: '',
            password_confirm: ''
        },

        usuarioCargado: false,
        existingFotoPerfil: null,
        wordCount: 0,
        maxLength: null,
        defaultProfileImage: './assets/images/perfil.svg',
        mostrarPassword: false,
        passwordValidada: false,
        passwordError: '',
        isPasswordTyping: false,
        isPasswordConfirm: false,
        token: '',
        tokenCambioPassword: null,
        input_errors: {
            password: '',
            password_nueva: '',
            password_confirm: ''
        },
        esUsuarioNormal: true,
        esUsuarioActivo: true,
        cargado: false,
        opcionSeleccionada: '',
        inCheckout: false,
        insignia: 0,
        insigniaEstado: 'no_solicitada',
        insigniaCargando: false,
        insigniaSolicitando: false,
        insigniaError: null, 
    },

    created() {
        if (typeof window.global_apiserver !== 'undefined') {
            this.global_apiserver = window.global_apiserver;
        }

        if (typeof window.global_reposerver !== 'undefined') {
            this.global_reposerver = window.global_reposerver;
        }

        this.suppressConsoleMessages();
    }, 

    mounted() {
        try{
            this.getRedesociales();
            this.redes.forEach((red, index) => {
                this.actualizarIcono(index);
            });

            this.modalVisible2 = false;
            document.body.style.overflow = '';
            // Verificar si las variables de sesión ya están disponibles
            if (window.isBloguiSessionReady()) {
                try{
                    this.getUser();
                }catch(e){
                    console.error('Error al obtener datos del usuario en el montaje:', e);
                }
            } else {
                // Esperar a que las variables de sesión estén disponibles
                window.waitForBloguiSession(() => {
                    this.getUser();
                });
            }

            this.$watch('usuario.BIOGRAFIA', () => {
                this.checkWordCount();
                this.ajustarAltura();
            });

            this.ajustarAltura();

            window.addEventListener('resize', () => {
                if (!this.modalVisible && !this.modalVisible2) {
                    document.body.style.overflow = '';
                }
            });

            window.addEventListener('beforeunload', () => {
                document.body.style.overflow = '';
            });
            this.checkHighlightFromURL();
        }catch(e){
            console.error('Error en el método mounted:', e);
        } 
    }, 
    watch: {
        

        "password": function (newValue) {
            this.isPasswordTyping = newValue && newValue.length > 0;
        },
        "password_nueva": function (newValue) {
            this.validarPasswordRequisitos(newValue);
            this.isPasswordTyping = newValue && newValue.length > 0;

            if (this.password_confirm && this.password_confirm.length > 0) {
                this.checkPasswordConfirm(newValue);
            }
        },
        "password_confirm": function (newValue) {
            if (!this.password_confirm || this.password_confirm.length == 0 || newValue === this.password_nueva) {
                this.isPasswordConfirm = false;
            } else {
                this.isPasswordConfirm = true;
            }
        },
        "usuario.LINK_EXTERNO": function (newValue) {
            if (newValue && newValue.trim() !== '' && !newValue.startsWith('http://') && !newValue.startsWith('https://')) {
                // Solo formatear si no empieza con http y no está vacío
                this.$nextTick(() => {
                    if (newValue.includes('.') && !newValue.includes('://')) {
                        this.usuario.LINK_EXTERNO = 'https://' + newValue;
                    }
                });
            }
        },

        // Watcher para detectar cambios en el usuario
        'usuario': {
            handler(newVal, oldVal) {
                if (newVal && oldVal) {
                    // Solo ejecutar si realmente hay cambios
                    if (JSON.stringify(newVal) !== JSON.stringify(oldVal)) {
                        console.log('Usuario actualizado, refrescando interfaz...');
                        this.$nextTick(() => {
                            this.checkWordCount();
                            this.ajustarAltura();
                        });
                    }
                }
            },
            deep: true
        }
    },
    computed: {
        mensajeLabel: function() {
            if (!this.opcionSeleccionada) {
            return 'Seleccione una opción';
            }

            if (!this.passwordValidada) {
            return 'Ingrese su contraseña actual';
            }

            if (this.opcionSeleccionada === 'password') {
            return 'Está a punto de cambiar su contraseña';
            }
            if (this.opcionSeleccionada === 'checkout') {
            return 'Está a punto de eliminar su cuenta';
            }

            return '';
        },
        insigniaOtorgada: function() {
            return Number(this.insignia) === 2;
        },
        puedeSolicitarInsignia: function() {
            return [0, 3].includes(Number(this.insignia)) && !this.insigniaError;
        },
        textoEstadoInsignia: function() {
            const estado = this.insigniaEstado || this.mapInsigniaEstado(this.insignia);

            if (estado === 'pendiente') {
                return 'Estado: pendiente';
            }

            if (estado === 'otorgada') {
                return 'Estado: otorgada';
            }

            if (estado === 'rechazada') {
                return 'Estado: rechazada';
            }

            return 'Estado: no solicitada';
        },
        descripcionInsignia: function() {
            const estado = this.insigniaEstado || this.mapInsigniaEstado(this.insignia);

            if (estado === 'pendiente') {
                return 'Tu solicitud está en revisión.';
            }

            if (estado === 'otorgada') {
                return 'Tu perfil cuenta con insignia.';  
            }

            if (estado === 'rechazada') {
                return 'Tu solicitud fue rechazada. Puedes volver a solicitarla.';
            }

            return 'Puedes solicitar una insignia para tu cuenta.';
        },
        mostrarBadgeInsignia: function() {
            return Number(this.insignia) === 2 && !this.insigniaError;
        },
        mostrarBotonSolicitar: function() {
            return this.puedeSolicitarInsignia;
        },
        mostrarBotonCancelar: function() {
            return this.insigniaEstado === 'pendiente' && !this.insigniaError;
        }
    },
    methods: {
        // Funcion para mostrar alertas de error
        mostrarError(mensaje) {
            Swal.fire({
                title: '<strong>Error</strong>',
                html: `<p>${mensaje}</p>`,
                icon: 'error',
                showConfirmButton: false,
                toast: true,
                position: 'top-right',
                timer: 5000,
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-text',
                },
                background: '#F1928D',
                color: '#ffffff'
            });
        },
        // Helpers para iconos SVG especiales (e.g., svg:wattpad, svg:onlyfans)
        isSvgIcon(icono) {
            return typeof icono === 'string' && icono.indexOf('svg:') === 0;
        },
        getSvgKey(icono) {
            if (!this.isSvgIcon(icono)) {
                return '';
            }
            return (icono.split(':')[1] || '').toLowerCase();
        },
        getSvgClass(icono) {
            const key = this.getSvgKey(icono);
            return key ? `svg-icon--${key}` : '';
        },
        crearTarjetaDesdeApi(red) {
            const enlaceCompleto = (red.ENLACE || '').trim();
            const dominio = red.DOMINIO || '';
            const dominioBase = this.normalizarDominio(dominio);
            const regla = this.getReglaRed(red.NOMBRE);
            const prefijo = regla.prefix || '';
            const username = this.extraerUsername(enlaceCompleto, dominio);

            return {
                idRegistro: red.ID,
                tempId: null,
                selectedRed: red.NOMBRE,
                enlaceTemporal: username,
                enlace: enlaceCompleto,
                prefijoVisual: dominioBase + '/' + prefijo,
                activo: red.ACTIVO == 1,
                icono: red.ICONO,
                placeholder: 'tu_usuario',
                dirty: false,
                saving: false,
                error: null,
                original: {
                    selectedRed: red.NOMBRE,
                    enlaceTemporal: username
                }
            };
        },
        crearTarjetaPorDefecto() {
            if (!this.opcionesRedes.length) {
                return {
                    idRegistro: null,
                    tempId: Date.now(),
                    selectedRed: '',
                    enlaceTemporal: '',
                    enlace: '',
                    activo: false,
                    icono: '',
                    placeholder: '',
                    dirty: false,
                    saving: false,
                    error: null,
                    original: {
                        selectedRed: '',
                        enlaceTemporal: ''
                    }
                };
            }

            const opcion = this.opcionesRedes[0];
            const dominioBase = this.normalizarDominio(opcion.DOMINIO);

            return {
                idRegistro: null,
                tempId: Date.now(),
                selectedRed: opcion.NOMBRE,
                enlaceTemporal: '',
                enlace: '',
                prefijoVisual: dominioBase + '/',
                activo: false,
                icono: opcion.ICONO,
                placeholder: 'tu_usuario',
                dirty: false,
                saving: false,
                error: null,
                original: {
                    selectedRed: opcion.NOMBRE,
                    enlaceTemporal: ''
                }
            };
        },
        esRedDirty(red) {
            if (!red || !red.original) {
                return false;
            }

            const enlaceActual = (red.enlaceTemporal ?? '').trim();
            const enlaceOriginal = (red.original.enlaceTemporal ?? '').trim();

            return (
                red.selectedRed !== red.original.selectedRed ||
                enlaceActual !== enlaceOriginal
            );
        },
        actualizarEstadoDirtyRedes() {
            this.hasDirtyRedesSociales = this.redes.some(red => red && red.dirty);
        },
        onRedSelectChange(index, value) {
            const red = this.redes[index];
            if (!red) {
                return;
            }

            if (typeof value !== 'undefined') {
                red.selectedRed = value;
            }

            this.actualizarIcono(index);
            red.dirty = this.esRedDirty(red);
            red.error = null;
            this.actualizarEstadoDirtyRedes();
        },
        onEnlaceInput(value, index) {
            const red = this.redes[index];
            if (!red) {
                return;
            }

            if (typeof value !== 'undefined') {
                red.enlaceTemporal = value;
            }

            red.dirty = this.esRedDirty(red);
            red.error = null;
            this.actualizarEstadoDirtyRedes();
        },
        establecerOriginal(red) {
            red.original = {
                selectedRed: red.selectedRed,
                enlaceTemporal: (red.enlaceTemporal ?? '').trim()
            };
            red.dirty = false;
            this.actualizarEstadoDirtyRedes();
        },
        getRedesociales: async function () {
            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/redes-sociales/`);
        
                if (response.data && response.data.response === "success") {
                    this.opcionesRedes = response.data.data;
                    
                    // Cargar las redes sociales del usuario
                    await this.getRedesUsuario();
                    
                    console.log('Redes sociales cargadas:', response.data);
                } else {
                    console.error('Error al obtener las redes sociales:', response.data.message);
                }
            } catch (error) {
                console.error('Error en la petición para obtener redes sociales:', error);
            }
        },

        getRedesUsuario: async function () {
            try {
                if (!window.BLOGUI_USER_ID) {
                    console.warn('ID de usuario no disponible');
                    return;
                }
    
                const response = await axios.get(`${global_apiserver}/public/blogui/redes-sociales/usuario/?usuarioId=${window.BLOGUI_USER_ID}`);
    
                if (response.data && response.data.response === "success") {
                    if (Array.isArray(response.data.data) && response.data.data.length > 0) {
                        this.redes = response.data.data.map(red => this.crearTarjetaDesdeApi(red));
                    } else if (this.opcionesRedes.length > 0) {
                        this.redes = [this.crearTarjetaPorDefecto()];
                    } else {
                        this.redes = [];
                    }
                    this.actualizarEstadoDirtyRedes();
                } else {
                    console.error('Error al obtener las redes del usuario:', response.data.message);
                    this.redes = this.opcionesRedes.length > 0 ? [this.crearTarjetaPorDefecto()] : [];
                    this.actualizarEstadoDirtyRedes();
                }
            } catch (error) {
                console.error('Error en la petición para obtener redes del usuario:', error);
                this.redes = this.opcionesRedes.length > 0 ? [this.crearTarjetaPorDefecto()] : [];
                this.actualizarEstadoDirtyRedes();
            }
        },

        normalizarDominio(dominio) {
            if (!dominio) return '';

            return dominio
                // elimina placeholders tipo /@tu-usuario, /tu-usuario, etc
                .replace(/\/@?(tu-usuario|tu-perfil|usuario|perfil|tu-canal|tu-servidor)\/?$/i, '')
                // elimina slash final sobrante
                .replace(/\/$/, '');
        },

        getReglaRed(nombre) {
            const reglas = {
                'Facebook':   { prefix: '' },
                'Instagram':  { prefix: '' },
                'Reddit':     { prefix: '' },
                'Wattpad':    { prefix: '' },
                'Substack':   { prefix: '' },
                'Twitter':    { prefix: '' },
                'Kick':       { prefix: '' },
                'Behance':    { prefix: '' },
                'Github':     { prefix: '' },
                'Patreon':    { prefix: '' },
                'Twitch':     { prefix: '' },
                'Goodreads':  { prefix: '' },
                'OnlyFans':   { prefix: '' },

                'Tiktok':     { prefix: '@' },
                'Medium':     { prefix: '@' },

                'YouTube':    { prefix: '' },
                'LinkedIn':   { prefix: '' },

                'Discord':    { prefix: '' },

                'Spotify':    { prefix: '' },
                'Apple Music':{ prefix: '' },

                'Sitio web':  { requireUrl: true }
            };

            return reglas[nombre] || { prefix: '' };
        },

        esUrlCompleta(valor) {
            return /^https?:\/\//i.test(valor);
        },

        extraerUsername(url, dominio) {
            if (!url) return '';

            try {
                const dominioBase = this.normalizarDominio(dominio)
                    .replace('https://', '')
                    .replace('http://', '')
                    .replace(/\./g, '\\.');

                const regex = new RegExp(`${dominioBase}\/(?:@|in\/|c\/|usuarios\/)?([^\/?#]+)`, 'i');
                const match = url.match(regex);

                return match ? match[1] : url;
            } catch {
                return url;
            }
        },

        agregarRed() {
            if (this.redes.length < 5) {
                if (this.opcionesRedes.length > 0) {
                    this.redes.push(this.crearTarjetaPorDefecto());
                    this.actualizarIcono(this.redes.length - 1);
                    this.actualizarEstadoDirtyRedes();
                } else {
                    console.error('No hay redes disponibles para agregar.');
                }
            }
        },

        // Función para actualizar el ícono cuando se cambia el select
        actualizarIcono(index) {
            const redSeleccionada = this.redes[index].selectedRed;
            const redOption = this.opcionesRedes.find(red => red.NOMBRE === redSeleccionada);
            const regla = this.getReglaRed(redSeleccionada);
            const prefijo = regla.prefix || '';
            
            if (redOption) {
                const dominioBase = this.normalizarDominio(redOption.DOMINIO);
                this.redes[index].icono = redOption.ICONO;
                this.redes[index].prefijoVisual = dominioBase + '/' + prefijo;
                this.redes[index].placeholder = 'tu_usuario';
            }
            if (this.redes[index].selectedRed === 'Sitio web'){
                this.redes[index].placeholder = 'https://tusitio.com';
            }
            console.log(this.redes[index]);
        },

        async guardarEnlace(index) {
            const red = this.redes[index];

            if (!red) {
                return false;
            }

            if (red.saving) {
                return false;
            }

            const valorInput = red.enlaceTemporal ? red.enlaceTemporal.trim() : '';
            const redOption = this.opcionesRedes.find(op => op.NOMBRE === red.selectedRed);

            if (!redOption) {
                red.error = "Red social seleccionada no válida.";
                this.actualizarEstadoDirtyRedes();
                return false;
            }

            if (!valorInput) {
                red.error = "Debes ingresar un usuario o enlace válido.";
                return false;
            }

            const regla = this.getReglaRed(red.selectedRed);

            //Sitio web personalizado
            if (regla.requireUrl) {
                if (!this.esUrlCompleta(valorInput)) {
                    red.error = "Debes ingresar un enlace completo (https://...)";
                    return false;
                }
                enlaceFinal = valorInput;
            } 
            //Resto de redes
            else {
                if (this.esUrlCompleta(valorInput)) {
                    enlaceFinal = valorInput; // pegaron URL completa
                } else {
                    const dominioBase = this.normalizarDominio(redOption.DOMINIO);
                    const prefijo = regla.prefix || '';
                    enlaceFinal = `${dominioBase}/${prefijo}${valorInput}`;
                    console.log('Dominio:', dominioBase);
                    console.log('Prefijo original:', regla.prefix);
                    console.log('Prefijo:', prefijo);
                    console.log('Red:', red.selectedRed);
                }
            }

            red.saving = true;
            red.error = null;

            const payload = {
                usuarioId: window.BLOGUI_USER_ID,
                redes: [
                    {
                        idRedSocial: redOption.ID,
                        enlaceTemporal: enlaceFinal,
                        registroId: red.idRegistro,
                        activo: true,
                        orden: index + 1
                    }
                ]
            };

            try {
                const response = await axios.post(`${global_apiserver}/public/blogui/redes-sociales/guardar`, payload);

                if (response.data.response === "success") {
                    if (!red.idRegistro && response.data.insertedIds && response.data.insertedIds.length > 0) {
                        red.idRegistro = response.data.insertedIds[0];
                        red.tempId = null;
                    }

                    red.enlace = enlaceFinal;
                    red.enlaceTemporal = this.esUrlCompleta(enlaceFinal)
                        ? this.extraerUsername(enlaceFinal, redOption.DOMINIO)
                        : red.enlaceTemporal;
                    this.establecerOriginal(red);
                    red.activo = true;

                    red.error = null;
                    return true;
                }

                red.error = response.data.message || "No se pudo guardar la red social.";
                red.dirty = true;
                return false;
            } catch (error) {
                console.error("Error en la petición al backend:", error);
                red.error = "Error en la red. No se pudo guardar.";
                red.dirty = true;
                return false;
            } finally {
                red.saving = false;
                this.actualizarEstadoDirtyRedes();
            }
        },
        async guardarRedesPendientes() {
            const redesDirty = this.redes
                .map((red, index) => ({ red, index }))
                .filter(item => item.red && item.red.dirty);

            if (!redesDirty.length) {
                return { total: 0, guardadas: 0, fallidas: 0 };
            }

            let guardadas = 0;
            let fallidas = 0;

            for (const item of redesDirty) {
                const guardada = await this.guardarEnlace(item.index);
                if (guardada) {
                    guardadas += 1;
                } else {
                    fallidas += 1;
                }
            }

            if (fallidas > 0) {
                await Swal.fire({
                    title: '<strong>Error</strong>',
                    html: `<p>No se ${fallidas === 1 ? 'pudo guardar la red social seleccionada' : 'pudieron guardar algunas redes sociales'}. Revisa los campos y vuelve a intentarlo.</p>`,
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 4000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
                const error = new Error('No se pudieron guardar todas las redes sociales.');
                error.swalMostrado = true;
                throw error;
            }

            return { total: redesDirty.length, guardadas, fallidas };
        },
        async eliminarRed(index) {
            const red = this.redes[index];
            console.log(this.redes[index].activo);
            if (!red) {
                return;
            }

            const requiereConfirmacion = red.activo || !!red.idRegistro;

            if (requiereConfirmacion) {
                try {
                    const result = await Swal.fire({
                        title: '¿Quieres eliminar esta red social?',
                        text: 'Esta acción desactivará la red seleccionada.',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        allowOutsideClick: false,
                        customClass: {
                            confirmButton: 'swal2-confirm-button-coral',
                            cancelButton: 'swal2-cancel-button-default'
                        }
                    });

                    if (!result.isConfirmed) {
                        return;
                    }
                } catch (error) {
                    console.error('No fue posible mostrar la confirmación:', error);
                    return;
                }
            }

            if (!red.idRegistro) {
                this.redes.splice(index, 1);
                if (this.redes.length === 0 && this.opcionesRedes.length > 0) {
                    this.redes.push(this.crearTarjetaPorDefecto());
                }
                this.actualizarEstadoDirtyRedes();
                return;
            }

            const payload = {
                usuarioId: window.BLOGUI_USER_ID,
                registroId: red.idRegistro
            };

            axios.post(`${global_apiserver}/public/blogui/redes-sociales/eliminar`, payload)
                .then(response => {
                    if (response.data.response === "success") {
                        this.redes.splice(index, 1);
                        if (this.redes.length === 0 && this.opcionesRedes.length > 0) {
                            this.redes.push(this.crearTarjetaPorDefecto());
                        }
                        this.actualizarEstadoDirtyRedes();
                    } else {
                        console.error("Error al eliminar la red social:", response.data.message || response.data.error);
                        alert("No se pudo eliminar la red social.");
                    }
                })
                .catch(error => {
                    console.error("Error en la petición al eliminar la red social:", error);
                    alert("Error en la red. No se pudo eliminar la red social.");
                });
        },

        // ====== Navegar ======
        volverMenu() {
            window.location.href = 'configuracion';
        },

        // ====== Metodos data ======
        async getUser() {
            try {
                const response = await axios.get(
                    `${global_apiserver}/public/blogui/usuario/?EMAIL=${BLOGUI_USER_EMAIL}`,
                    { timeout: 10000 }
                );

                if (!window.isUserAuthenticated()) {
                    console.warn('Usuario no autenticado, usando datos mínimos');
                }

                let userData;
                try{
                    if (response.data.response === "success") {
                        userData = {
                            ID: window.BLOGUI_USER_ID,
                            EMAIL: window.BLOGUI_USER_EMAIL,
                            ID_INSTANCIA: window.BLOGUI_USER_INSTANCIA,
                            NOMBRE: response.data.data?.NOMBRE || window.BLOGUI_USER?.NOMBRE || 'Anónimo',
                            USUARIO: response.data.data?.USUARIO || window.BLOGUI_USER?.USUARIO || 'Desconocido',
                            FOTO_PERFIL: response.data.data?.FOTO_PERFIL || null,
                            BIOGRAFIA: window.BLOGUI_USER?.BIOGRAFIA || '',
                            LINK_EXTERNO: response.data.data?.LINK_EXTERNO || window.BLOGUI_USER?.LINK_EXTERNO || '',
                            NOTIFICACIONES_EMAIL: response.data.data?.NOTIFICACIONES_EMAIL == "1",
                            VERIFICADO:String(response.data.data?.VERIFICADO ?? '0'),
                            ACTIVO: response.data.data?.ACTIVO ?? 1,
                            SEXO: response.data.data?.SEXO || 'PREFIERO_NO_DECIR',
                            FECHA_NACIMIENTO: response.data.data?.FECHA_NACIMIENTO || null,
                            TELEFONO: response.data.data?.TELEFONO || null
                        };
                    } else {
                        // Si el usuario no se encuentra, usar datos por defecto
                        userData = {
                            ID: window.BLOGUI_USER_ID,
                            EMAIL: window.BLOGUI_USER_EMAIL,
                            ID_INSTANCIA: window.BLOGUI_USER_INSTANCIA,
                            NOMBRE: window.BLOGUI_USER?.NOMBRE || 'Anónimo',
                            USUARIO: window.BLOGUI_USER?.USUARIO || 'Desconocido',
                            FOTO_PERFIL: null,
                            BIOGRAFIA: window.BLOGUI_USER?.BIOGRAFIA || '',
                            LINK_EXTERNO: window.BLOGUI_USER?.LINK_EXTERNO || '',
                            NOTIFICACIONES_EMAIL: true,
                            VERIFICADO: window.BLOGUI_USER?.VERIFICADO || null,
                            ACTIVO: 0, // Usuario inactivo
                            SEXO: 'PREFIERO_NO_DECIR',
                            FECHA_NACIMIENTO: null,
                            TELEFONO: null
                        };
                    }
                } catch{
                    window.location.href = window.location.href.split('?')[0] + '?refresh=' + new Date().getTime();
                }

                this.usuario = userData;
                this.esUsuarioActivo = userData.ACTIVO == 1;

                try {
                    await this.esUsuarioDeGoogle(userData.ID);
                } catch (e) {
                    console.error('Error en esUsuarioDeGoogle:', e);
                }

                this.fotoPerfil = this.defaultProfileImage;

                if (this.usuario.FOTO_PERFIL) {
                    if (this.global_reposerver) {
                        this.fotoPerfil = `${this.global_reposerver}/public/${this.usuario.FOTO_PERFIL}`;
                    } else if (
                        this.usuario.FOTO_PERFIL.startsWith('http') ||
                        this.usuario.FOTO_PERFIL.startsWith('./')
                    ) {
                        this.fotoPerfil = this.usuario.FOTO_PERFIL;
                    } else {
                        this.fotoPerfil = `./assets/images/${this.usuario.FOTO_PERFIL}`;
                    }
                }

                await this.cargarInsignia();

            } catch (error) {
                console.error('Error crítico en getUser:', error);

                this.usuario = {
                    ID: window.BLOGUI_USER_ID,
                    EMAIL: window.BLOGUI_USER_EMAIL,
                    ID_INSTANCIA: window.BLOGUI_USER_INSTANCIA,
                    NOMBRE: window.BLOGUI_USER?.NOMBRE || 'Anónimo',
                    USUARIO: window.BLOGUI_USER?.USUARIO || 'Desconocido',
                    FOTO_PERFIL: null,
                    BIOGRAFIA: window.BLOGUI_USER?.BIOGRAFIA || '',
                    INSIGNIA: window.BLOGUI_USER?.INSIGNIA || '',
                    LINK_EXTERNO: window.BLOGUI_USER?.LINK_EXTERNO || '',
                    NOTIFICACIONES_EMAIL: true,
                    VERIFICADO: window.BLOGUI_USER?.VERIFICADO || null,
                    ACTIVO: 0
                };

                this.esUsuarioActivo = false;
                this.fotoPerfil = this.defaultProfileImage;
                this.insignia = 0;
                this.insigniaEstado = 'no_solicitada';
                this.insigniaError = null;
                this.cargarInsignia();

            } finally {
                
                this.cargado = true;
                this.$nextTick(() => {
                });
            }
        },
        mapInsigniaEstado(valor) {
            switch (Number(valor)) {
                case 1:
                    return 'pendiente';
                case 2:
                    return 'otorgada';
                case 3:
                    return 'rechazada';
                default:
                    return 'no_solicitada';
            }
        },
        async cargarInsignia() {
            const usuarioId = this.usuario?.ID || window.BLOGUI_USER_ID;

            if (!usuarioId || Number(usuarioId) <= 0) {
                this.insigniaError = 'No se pudo obtener la insignia.';
                return;
            }

            this.insigniaCargando = true;
            this.insigniaError = null;

            try {
                const response = await axios.get(
                    `${this.global_apiserver}/public/blogui/usuarios/${encodeURIComponent(usuarioId)}/insignia`
                );

                if (response.data && response.data.response === 'success' && response.data.data) {
                    const insigniaValor = Number(response.data.data.insignia);
                    this.insignia = Number.isNaN(insigniaValor) ? 0 : insigniaValor;
                    this.insigniaEstado = response.data.data.estado || this.mapInsigniaEstado(this.insignia);
                } else {
                    this.insigniaError = response.data?.message || 'No se pudo obtener la insignia.';
                }
            } catch (error) {
                console.error('Error al obtener estado de insignia:', error);
                this.insigniaError = 'No se pudo obtener la insignia.';
            } finally {
                this.insigniaCargando = false;
            }
        },
        obtenerHashSesion() {
            if (this.usuario && this.usuario.HASH) {
                return this.usuario.HASH;
            }
            if (window.BLOGUI_USER && window.BLOGUI_USER.HASH) {
                return window.BLOGUI_USER.HASH;
            }
            if (window.BLOGUI_USER_HASH) {
                return window.BLOGUI_USER_HASH;
            }
            if (window.BLOGUI_SESSION_HASH) {
                return window.BLOGUI_SESSION_HASH;
            }
            if (window.GLOBAL_SESION) {
                return window.GLOBAL_SESION;
            }
            if (typeof document !== 'undefined' && document.cookie) {
                const cookies = document.cookie.split(';');
                for (let i = 0; i < cookies.length; i++) {
                    const cookie = cookies[i].trim();
                    if (cookie.startsWith('sesion=')) {
                        return cookie.substring(7);
                    }
                }
            }
            return null;
        },
        async solicitarInsignia() {
            if (!this.puedeSolicitarInsignia || this.insigniaSolicitando) {
                return;
            }

            this.insigniaSolicitando = true;
            this.insigniaError = null;

            const payload = {
                usuarioId: window.BLOGUI_USER_ID
            };

            try {
                const response = await axios.post(
                    `${this.global_apiserver}/public/blogui/insignia/solicitar`,
                    payload
                );

                if (response.data && response.data.response === 'success') {
                    const insigniaValor = Number(response.data.data?.insignia);
                    this.insignia = Number.isNaN(insigniaValor) ? 1 : insigniaValor;
                    this.insigniaEstado = response.data.data?.estado || this.mapInsigniaEstado(this.insignia);

                    Swal.fire({
                        title: '<strong>Solicitud enviada</strong>',
                        html: '<p>Solicitud enviada.</p>',
                        icon: 'success',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });

                    await this.cargarInsignia();
                } else {
                    const mensaje = response.data?.message || response.data?.title || 'No se pudo solicitar la insignia.';
                    this.insigniaError = mensaje;
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: `<p>${mensaje}</p>`,
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            } catch (error) {
                let mensajeError = 'No se pudo solicitar la insignia. Intenta nuevamente.';
                if (error.response && error.response.data) {
                    mensajeError = error.response.data.message || error.response.data.title || mensajeError;
                }
                
                await this.cargarInsignia();
                
                const estadoActual = this.insigniaEstado || this.mapInsigniaEstado(this.insignia);
                if (estadoActual === 'pendiente') {
                    Swal.fire({
                        title: '<strong>Solicitud enviada</strong>',
                        html: '<p>La solicitud se registró correctamente. Estado: pendiente.</p>',
                        icon: 'success',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                    this.insigniaError = null;
                } else {
                    this.insigniaError = mensajeError;
                Swal.fire({
                    title: '<strong>Error</strong>',
                        html: `<p>${mensajeError}</p>`,
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
                }
            } finally {
                this.insigniaSolicitando = false;
                if(this.insigniaEstado !== 'pendiente')
                {
                    this.insigniaEstado = this.mapInsigniaEstado(this.insignia);
                }
            }
        },
        async cancelarInsignia() {
            if (this.insigniaEstado !== 'pendiente' || this.insigniaSolicitando) {
                return;
            }

            this.insigniaSolicitando = true;
            this.insigniaError = null;

            const payload = {
                usuarioId: window.BLOGUI_USER_ID
            };

            try {
                const response = await axios.post(
                    `${this.global_apiserver}/public/blogui/insignia/cancelar`,
                    payload
                );

                if (response.data && response.data.response === 'success') {
                    const insigniaValor = Number(response.data.data?.insignia);
                    this.insignia = Number.isNaN(insigniaValor) ? 0 : insigniaValor;
                    this.insigniaEstado = response.data.data?.estado || this.mapInsigniaEstado(this.insignia);

                    Swal.fire({
                        title: '<strong>Solicitud cancelada</strong>',
                        html: '<p>Se canceló la solicitud de insignia.</p>',
                        icon: 'success',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });

                    await this.cargarInsignia();
                } else {
                    const mensaje = response.data?.message || response.data?.title || 'No se pudo cancelar la solicitud de insignia.';
                    this.insigniaError = mensaje;
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: `<p>${mensaje}</p>`,
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            } catch (error) {
                let mensajeError = 'No se pudo cancelar la solicitud de insignia. Intenta nuevamente.';
                if (error.response && error.response.data) {
                    mensajeError = error.response.data.message || error.response.data.title || mensajeError;
                }
                this.insigniaError = mensajeError;
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: `<p>${mensajeError}</p>`,
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
            } finally {
                this.insigniaSolicitando = false;
                this.insigniaEstado = this.mapInsigniaEstado(this.insignia);
            }
        },
        async esUsuarioDeGoogle(ID) {
            try {
                const response = await axios.get(
                `${global_apiserver}/public/blogui/usuario/hasPassword/?id_usuario=${ID}`
                );
                this.hasPassword = response.data.data.hasPassword;//el endpoint retorna true o false, no hace falta conversión
                this.esUsuarioNormal = this.hasPassword;
            } catch (error) {
                console.error('Error al verificar si el usuario es de Google:', error);
            }
        },
        // ====== Correo electronico msj ======
        mostrarMensajeEmail() {
            Swal.fire({
                title: '<strong>Atención</strong>',
                html: '<p>No se puede modificar el correo electrónico.</p>',
                icon: 'warning',
                showConfirmButton: false,
                toast: true,
                position: 'top-right',
                timer: 4000,
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-text',
                    confirmButton: 'swal2-custom-button',
                },
                background: '#F1928D',
                color: '#ffffff'
            });
        },

        // ====== Reenviar correo de verificación ======
        async reenviarCorreoVerificacion() {
            try {
                this.cargando = true;

                // Obtener el email del usuario
                const email = this.usuario.EMAIL || window.BLOGUI_USER_EMAIL;

                if (!email) {
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>No se pudo obtener la información del usuario</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                    return;
                }

                // Construir la URL base para el link de verificación
                let baseUrl = window.location.toString()
                    .replace("#", "")
                    .replace(/\/confi-perfil.*/, '');

                let link = baseUrl + "/verificar?";

                // URL para reenviar el correo de verificación
                const urlReenvio = `${this.global_apiserver}/public/blogui/reenviar_verificacion`;

                const datos = {
                    email: email,
                    link: link,
                    titulo: 'Blogui'
                };

                const response = await axios.post(urlReenvio, datos);

                if (response.data.response === "success") {
                    Swal.fire({
                        title: '<strong>Correo enviado</strong>',
                        html: '<p>Se ha reenviado el correo de verificación a tu email</p>',
                        icon: 'success',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                } else {
                    console.log(response.data);

                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>No se pudo reenviar el correo. Intenta nuevamente más tarde.</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            } catch (error) {
                console.error('Error al reenviar correo de verificación:', error);
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>Ocurrió un problema al reenviar el correo. Intenta nuevamente más tarde.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
            } finally {
                this.cargando = false;
            }
        },

        // ====== Biografia ======
        ajustarAltura() {
            this.$nextTick(() => {
                const textarea = this.$refs.bio;
                textarea.style.height = 'auto';
                textarea.style.height = `${textarea.scrollHeight}px`;
            });
        },

        ajustarAltura() {
            const textarea = this.$refs.bio;
            if (textarea) {
                textarea.style.height = "auto"; // Resetear altura
                textarea.style.height = textarea.scrollHeight + "px"; // Ajustar a contenido
            }
        },

        checkWordCount() {
            const bio = this.usuario.BIOGRAFIA || '';
            const words = bio.trim().split(/\s+/).filter(Boolean);
            this.wordCount = words.length;
            if (this.wordCount >= 36) {
                this.usuario.BIOGRAFIA = words.slice(0, 35).join(' ');
                this.maxLength = this.usuario.BIOGRAFIA.length;
            } else {
                this.maxLength = null;
            }
        },

        validarLinkExterno() {
            if (this.usuario.LINK_EXTERNO && this.usuario.LINK_EXTERNO.trim() !== '') {
                let link = this.usuario.LINK_EXTERNO.trim();

                // Si no tiene protocolo, agregar https://
                if (!link.startsWith('http://') && !link.startsWith('https://')) {
                    link = 'https://' + link;
                }

                try {
                    const url = new URL(link);
                    return url.hostname && url.hostname.includes('.');
                } catch (e) {
                    return false;
                }
            }
            return true;
        },

        formatearLinkExterno() {
            if (this.usuario.LINK_EXTERNO && this.usuario.LINK_EXTERNO.trim() !== '') {
                let link = this.usuario.LINK_EXTERNO.trim();
                if (!link.startsWith('http://') && !link.startsWith('https://')) {
                    this.usuario.LINK_EXTERNO = 'https://' + link;
                }
            }
        },

        // ====== Metodos de manejo img ======
        seleccionarFoto() {
            this.$refs.fileInput.click();
        },

        procesarFoto(event) {
            this.actualizarFotoPerfil(event);
        },

        async actualizarFotoPerfil(event) {
            try {
                const file = event.target.files[0];
                if (!file) {
                    console.error('No se seleccionó ningún archivo');
                    return;
                }

                // Validar tipo de archivo
                if (!file.type.startsWith('image/')) {
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>Por favor selecciona un archivo de imagen válido</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                    return;
                }

                // Validar tamaño (máximo 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>La imagen es demasiado grande. Máximo 5MB</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                    return;
                }

                // Crear preview
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.fotoPreview = e.target.result;
                };
                reader.readAsDataURL(file);

                // Guardar el archivo para el cropper
                this.archivoSeleccionado = file;

                // Abrir modal de recorte
                await this.abrirModalAjuste();

            } catch (error) {
                console.error('Error al procesar la foto:', error);
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>Ocurrió un problema al procesar la imagen</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
            }
        },

        // ====== Método para eliminar foto de perfil ======
        async eliminarFotoPerfil() {
            try {
                // Confirmar eliminación
                const result = await Swal.fire({
                    title: '¿Estás seguro?',
                    text: '¿Quieres eliminar tu foto de perfil?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#F1928D',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                });

                if (result.isConfirmed) {
                    this.fotoPerfilPut = "DELETE"; // Marca especial para indicar que se debe eliminar
                    this.usuario.FOTO_PERFIL = null;

                    // Actualizar la interfaz inmediatamente
                    this.actualizarImagenEnInterfaz();

                    // Actualizar las variables globales
                    if (window.BLOGUI_USER) {
                        window.BLOGUI_USER.FOTO_PERFIL = null;
                    }

                    // Actualizar en localStorage solo datos de conveniencia (no sensibles)
                    let usuario = JSON.parse(localStorage.getItem('usuario') || '{}');
                    if (usuario) {
                        usuario.NOMBRE = window.BLOGUI_USER?.NOMBRE || usuario.NOMBRE;
                        usuario.FOTO_PERFIL = null;
                        usuario.BIOGRAFIA = window.BLOGUI_USER?.BIOGRAFIA || usuario.BIOGRAFIA;
                        usuario.LINK_EXTERNO = window.BLOGUI_USER?.LINK_EXTERNO || usuario.LINK_EXTERNO;
                        localStorage.setItem('usuario', JSON.stringify(usuario));
                    }

                    // Guardar cambios en la base de datos
                    await this.guardarCambios(true);

                    // Notificar al usuario
                    Swal.fire({
                        title: 'Imagen eliminada',
                        text: 'Tu foto de perfil ha sido eliminada correctamente',
                        icon: 'success',
                        confirmButtonColor: '#F1928D',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-pink'
                        }
                    });
                }
            } catch (error) {
                console.error('Error al eliminar foto de perfil:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo eliminar la foto de perfil. Intenta nuevamente.',
                    icon: 'error',
                    confirmButtonColor: '#F1928D'
                });
            }
        },

        // ====== Metodo para subir foto ======
        async subirFotoPerfil() {
            try {
                if (!this.usuario.FOTO_PERFIL || typeof this.usuario.FOTO_PERFIL !== 'string') {
                    console.error("No hay imagen procesada para subir");
                    return null;
                }

                // Si es una imagen recortada (data URL)
                if (this.usuario.FOTO_PERFIL.startsWith('data:image/')) {
                    const formData = new FormData();

                    // Convertir data URL a blob
                    const response = await fetch(this.usuario.FOTO_PERFIL);
                    const blob = await response.blob();

                    // Crear archivo
                    const file = new File([blob], "perfil_recortado.png", { type: "image/png" });

                    // Comprimir si es necesario
                    let archivoFinal = file;
                    if (file.size > 500000) {
                        archivoFinal = await this.comprimirImg(file);
                    }

                    formData.append('myFile', archivoFinal);

                    // Subir al repositorio
                    const uploadResponse = await axios.post(this.global_apiserver + '/public/repository/upload/', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    });

                    if (uploadResponse.data.response === "ok") {
                        const nombreArchivo = uploadResponse.data.filename;

                        // Actualizar variables
                        this.fotoPerfilPut = nombreArchivo;
                        this.usuario.FOTO_PERFIL = nombreArchivo;

                        // Actualizar variables globales
                        if (window.BLOGUI_USER) {
                            window.BLOGUI_USER.FOTO_PERFIL = nombreArchivo;
                        }

                        console.log('Foto subida correctamente:', nombreArchivo);
                        return nombreArchivo;
                    } else {
                        throw new Error('Error en respuesta del servidor de upload');
                    }
                }

                return null;

            } catch (error) {
                console.error("Error al subir la imagen:", error);
                throw error;
            }
        },

        dataURLToBlob: function (dataURL) {
            const byteString = atob(dataURL.split(',')[1]);
            const arrayBuffer = new ArrayBuffer(byteString.length);
            const uintArray = new Uint8Array(arrayBuffer);

            for (let i = 0; i < byteString.length; i++) {
                uintArray[i] = byteString.charCodeAt(i);
            }

            return new Blob([uintArray], { type: 'image/png' });
        },

        comprimirImg(elementFile) {
            return new Promise((resolve, reject) => {
                const canvas = document.createElement("canvas");
                const nva_imagen = new Image();

                nva_imagen.onload = () => {
                    canvas.width = nva_imagen.width;
                    canvas.height = nva_imagen.height;
                    canvas.getContext("2d").drawImage(nva_imagen, 0, 0);
                    canvas.toBlob(
                        (blob) => {
                            if (blob === null) {
                                return reject(blob);
                            } else {
                                resolve(blob)
                            }
                        }, "image/webp", 0.5);
                }
                nva_imagen.src = URL.createObjectURL(elementFile)
            })
        },

        // ====== Metodo para el recorte de img ======
        async abrirModalAjuste() {
            // Asegúrate de que el cropper existente se destruya primero
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }

            const modalElement = document.querySelector('.modal-2');
            if (modalElement) {
                modalElement.style.cssText = '';
                modalElement.querySelector('.modal-content').style.cssText = '';
            }

            this.modalVisible2 = true;

            document.querySelectorAll('.modal-1 button').forEach(el => {
                el.setAttribute('disabled', 'disabled');
            });

            // Agregar clase al body para evitar scroll
            document.body.style.overflow = 'hidden';

            setTimeout(() => {
                const modal = document.querySelector('.modal-2');
                if (modal) {
                    modal.style.display = 'flex';
                    modal.style.alignItems = 'center';
                    modal.style.justifyContent = 'center';

                    const image = document.getElementById('imagecrop');
                    if (image) {
                        if (image.complete) {
                            this.initCropper();
                        } else {
                            image.onload = () => this.initCropper();
                        }
                    }
                }
            }, 100);
        },

        initCropper() {
            if (this.cropper) {
                this.cropper.destroy();
            }

            const image = document.getElementById('imagecrop');

            // Esperar a que la imagen esté cargada para inicializar el cropper
            if (image.complete) {
                this.setupCropper(image);
            } else {
                image.onload = () => this.setupCropper(image);
            }
        },

        setupCropper(image) {
            this.cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 2,
                dragMode: 'crop',
                autoCropArea: 0.8,
                cropBoxMovable: true,
                cropBoxResizable: true,
                guides: false,
                background: true,
                center: true,
                highlight: false,
                modal: true,
                zoomable: true,
                scalable: false,
                rotatable: true,
                responsive: true,
                restore: false,
                minCropBoxWidth: 100,
                minCropBoxHeight: 100,
                toggleDragModeOnDblclick: false,
                checkOrientation: true,
                checkCrossOrigin: false,
                zoomOnWheel: false
            });

            this.setupCropperButtons();
        },

        setupCropperButtons() {
            const rotateLeftButton = document.getElementById("rotateLeft");
            const rotateRightButton = document.getElementById("rotateRight");
            const zoomInButton = document.getElementById("zoomIn");
            const zoomOutButton = document.getElementById("zoomOut");
            const closeCrop = document.getElementById("closeCrop");

            if (rotateLeftButton) {
                rotateLeftButton.addEventListener("click", () => this.rotateLeft());
            }
            if (rotateRightButton) {
                rotateRightButton.addEventListener("click", () => this.rotateRight());
            }
            if (zoomInButton) {
                zoomInButton.addEventListener("click", () => this.zoomIn());
            }
            if (zoomOutButton) {
                zoomOutButton.addEventListener("click", () => this.zoomOut());
            }
            if (closeCrop) {
                closeCrop.addEventListener("click", () => this.CerrarModal2());
            }
        },

        rotateLeft() {
            if (this.cropper) {
                this.cropper.rotate(-45);
            }
        },

        rotateRight() {
            if (this.cropper) {
                this.cropper.rotate(45);
            }
        },

        zoomIn() {
            if (this.cropper) {
                const cropBoxData = this.cropper.getCropBoxData();
                const newWidth = cropBoxData.width * 0.9;
                const newHeight = cropBoxData.height * 0.9;

                this.cropper.setCropBoxData({
                    width: newWidth,
                    height: newHeight,
                    left: cropBoxData.left + (cropBoxData.width - newWidth) / 2,
                    top: cropBoxData.top + (cropBoxData.height - newHeight) / 2
                });
            }
        },

        zoomOut() {
            if (this.cropper) {
                const cropBoxData = this.cropper.getCropBoxData();
                const containerData = this.cropper.getContainerData();

                let newWidth = cropBoxData.width * 1.1;
                let newHeight = cropBoxData.height * 1.1;

                newWidth = Math.min(newWidth, containerData.width);
                newHeight = Math.min(newHeight, containerData.height);

                this.cropper.setCropBoxData({
                    width: newWidth,
                    height: newHeight,
                    left: cropBoxData.left - (newWidth - cropBoxData.width) / 2,
                    top: cropBoxData.top - (newHeight - cropBoxData.height) / 2
                });
            }
        },

        guardarRecorte: async function () {
            if (!this.cropper) {
                console.error("Cropper no está inicializado.");
                document.body.style.overflow = '';
                Swal.fire({
                    title: 'Error',
                    text: 'La herramienta de recorte no está disponible',
                    icon: 'error',
                    confirmButtonColor: '#F1928D'
                });
                return;
            }

            try {

                const canvas = this.cropper.getCroppedCanvas({
                    width: 300,
                    height: 300,
                    fillColor: '#fff',
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high'
                });

                if (!canvas) {
                    console.error("No se pudo generar el canvas recortado.");
                    Swal.close();
                    return;
                }

                const croppedImage = canvas.toDataURL("image/png");

                // Actualizar las variables del componente
                this.usuario.FOTO_PERFIL = croppedImage;
                this.fotoPerfil = croppedImage;

                // Destruir el cropper
                if (this.cropper) {
                    this.cropper.destroy();
                    this.cropper = null;
                }

                console.log("Imagen recortada guardada");

                // Subir la foto de perfil
                const nombreArchivo = await this.subirFotoPerfil();

                if (nombreArchivo) {
                    // Actualizar fotoPerfilPut con el nombre del archivo subido
                    this.fotoPerfilPut = nombreArchivo;

                    // Actualizar la interfaz inmediatamente
                    this.actualizarImagenEnInterfaz();

                    // Cerrar modal
                    this.modalVisible2 = false;
                    document.querySelectorAll('.modal-1 button').forEach(el => {
                        el.removeAttribute('disabled');
                    });
                    document.body.style.overflow = '';

                    // Mostrar mensaje de éxito
                    Swal.fire({
                        title: 'Imagen actualizada',
                        text: 'Tu foto de perfil ha sido actualizada correctamente',
                        icon: 'success',
                        confirmButtonColor: '#F1928D',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-pink'
                        }
                    }).then(() => {
                        // Guardar cambios en la base de datos
                        this.guardarCambios(true);
                    });
                } else {
                    throw new Error('No se pudo subir la imagen');
                }

            } catch (error) {
                console.error("Error al guardar el recorte:", error);
                document.body.style.overflow = '';
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo procesar la imagen. Intenta nuevamente.',
                    icon: 'error',
                    confirmButtonColor: '#F1928D'
                });
            }
        },

        actualizarImagenEnInterfaz: function () {
            try {
                const imageInputElement = document.querySelector('.image-input');
                if (!imageInputElement) {
                    console.warn('Elemento de imagen no encontrado');
                    return;
                }

                let imageUrl = '';

                // Determinar qué imagen mostrar
                if (this.fotoPerfilPut && this.fotoPerfilPut !== "DELETE") {
                    // Nueva imagen subida
                    if (this.global_reposerver) {
                        imageUrl = `${this.global_reposerver}/public/${this.fotoPerfilPut}`;
                    } else {
                        imageUrl = `./assets/images/${this.fotoPerfilPut}`;
                    }
                } else if (this.usuario.FOTO_PERFIL && this.usuario.FOTO_PERFIL !== "DELETE") {
                    // Imagen existente del usuario
                    if (this.usuario.FOTO_PERFIL.startsWith('data:image/')) {
                        // Es una data URL (imagen recortada)
                        imageUrl = this.usuario.FOTO_PERFIL;
                    } else if (this.global_reposerver) {
                        // Es un nombre de archivo
                        imageUrl = `${this.global_reposerver}/public/${this.usuario.FOTO_PERFIL}`;
                    } else {
                        imageUrl = `./assets/images/${this.usuario.FOTO_PERFIL}`;
                    }
                } else {
                    // Imagen por defecto
                    imageUrl = this.defaultProfileImage;
                }

                // Actualizar el CSS
                imageInputElement.style.backgroundImage = `url(${imageUrl})`;

                // Forzar actualización de la interfaz
                this.$forceUpdate();

                console.log('Imagen de interfaz actualizada:', imageUrl);

            } catch (error) {
                console.error('Error al actualizar imagen en interfaz:', error);
                // Fallback a imagen por defecto
                const imageInputElement = document.querySelector('.image-input');
                if (imageInputElement) {
                    imageInputElement.style.backgroundImage = `url(${this.defaultProfileImage})`;
                }
            }
        },

        // Método para forzar la actualización de la interfaz
        forzarActualizacionInterfaz() {
            // Forzar la reactividad de Vue
            this.$forceUpdate();

            // Actualizar elementos específicos de la interfaz
            this.$nextTick(() => {
                // Actualizar el contador de palabras
                this.checkWordCount();

                // Ajustar altura del textarea
                this.ajustarAltura();

                // Actualizar la imagen de perfil si es necesario
                if (this.usuario.FOTO_PERFIL && this.global_reposerver) {
                    this.fotoPerfil = this.global_reposerver + '/public/' + this.usuario.FOTO_PERFIL;
                } else if (this.usuario.FOTO_PERFIL === null) {
                    this.fotoPerfil = this.defaultProfileImage;
                }
            });
        },

        // ====== Modal ======
        abrirModal() {
            this.modalVisible = true;
        },

        cerrarModal() {
            this.modalVisible = false;
        },

        confirmarCerrarModal() {
            Swal.fire({
                title: '¿Estás seguro?',
                text: 'Los cambios en la imagen no se guardarán',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F1928D',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'Cancelar',
                customClass: {
                    popup: 'my-custom-modal-class',
                    icon: 'my-custom-warning-icon'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.CerrarModal2();
                }
            });
        },

        CerrarModal2() {
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }

            this.modalVisible2 = false;

            // Restaurar overflow
            document.body.style.overflow = '';

            document.querySelectorAll('.modal-1 button').forEach(el => {
                el.removeAttribute('disabled');
            });
        },

        cerrarModalRecorte() {
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }

            this.modalVisible2 = false;
            this.fotoPreview = null;
            this.archivoSeleccionado = null;

            // Limpiar input de archivo
            this.limpiarInputArchivo();

            // Restaurar overflow
            document.body.style.overflow = '';

            // Rehabilitar botones del modal principal
            document.querySelectorAll('.modal-1 button').forEach(el => {
                el.removeAttribute('disabled');
            });
        },

        // ====== Metodo para actualizar perfil ======
        async guardarCambios(esFoto = false) {
            if (typeof esFoto === 'object' && esFoto && esFoto.type === 'click') {
                esFoto = false;
            }

            try {
                this.cargando = true;

                if (this.hasDirtyRedesSociales) {
                    await this.guardarRedesPendientes();
                }

                await this.ActualizarPerfil(esFoto);
            } catch (error) {
                console.error('Error al guardar cambios:', error);
                if (!error.swalMostrado) {
                    await Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>Ocurrió un problema al guardar tus cambios. Intenta nuevamente.</p>',
                        icon: 'error',
                        showConfirmButton: true,
                        confirmButtonText: 'Entendido',
                        confirmButtonColor: '#F1928D',
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            } finally {
                this.cargando = false;
            }
        },

        async ActualizarPerfil(esFoto = false) {
            try {
                // Usar variables globales para datos sensibles
                if (!window.isUserAuthenticated()) {
                    console.error('Usuario no autenticado');
                    return;
                }

                let usuario = {
                    ID: window.BLOGUI_USER_ID,
                    EMAIL: window.BLOGUI_USER_EMAIL,
                    ID_INSTANCIA: window.BLOGUI_USER_INSTANCIA,
                    NOMBRE: window.BLOGUI_USER?.NOMBRE || null,
                    USUARIO: window.BLOGUI_USER?.USUARIO || null,
                    FOTO_PERFIL: window.BLOGUI_USER?.FOTO_PERFIL || null,
                    BIOGRAFIA: window.BLOGUI_USER?.BIOGRAFIA || null,
                    LINK_EXTERNO: window.BLOGUI_USER?.LINK_EXTERNO || null,
                    NOTIFICACIONES_EMAIL: this.usuario.NOTIFICACIONES_EMAIL
                };

                const [responseUser, responseUsuarios] = await Promise.all([
                    axios.get(`${this.global_apiserver}/public/blogui/usuario/?EMAIL=${usuario.EMAIL}`),
                    axios.get(`${this.global_apiserver}/public/blogui/usuarios/`)
                ]);

                usuario = responseUser.data.data;
                let busqueda_usuarios = responseUsuarios.data.data;

                const user_enviar = this.usuario.USUARIO;
                let usuarioEnUso = false;

                // Check if username is already in use
                if (Array.isArray(busqueda_usuarios)) {
                    busqueda_usuarios.forEach(user => {
                        if (user_enviar === user.USUARIO && user_enviar !== usuario.USUARIO) {
                            usuarioEnUso = true;
                            Swal.fire({
                                title: '<strong>Error</strong>',
                                html: '<p>El nombre de usuario está en uso, por favor elige otro.</p>',
                                icon: 'error',
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 4000,
                                customClass: {
                                    popup: 'swal2-custom-popup',
                                    title: 'swal2-custom-title',
                                    htmlContainer: 'swal2-custom-content',
                                },
                                background: '#F1928D',
                                color: '#ffffff'
                            });
                        }
                    });
                } else {
                    console.error('Error: la búsqueda de usuarios no es un arreglo', busqueda_usuarios);
                    return;
                }

                // Verificar si el perfil demográfico ya está completo en BD
                const perfilDemograficoCompleto = usuario.PERFIL_DEMOGRAFICO_COMPLETO === true || usuario.PERFIL_DEMOGRAFICO_COMPLETO === 1;

                // Si el perfil NO esta completo, validar que esté enviando datos demográficos
                if (!perfilDemograficoCompleto) {
                            
                    // Validar SEXO
                    if (this.usuario.SEXO === 'PREFIERO_NO_DECIR' || !this.usuario.SEXO) {
                        this.mostrarError('Debes seleccionar tu sexo');
                        return;
                    }

                    // Validar FECHA_NACIMIENTO
                    if (!this.usuario.FECHA_NACIMIENTO || this.usuario.FECHA_NACIMIENTO === '2000-01-01') {
                        this.mostrarError('Debes seleccionar tu fecha de nacimiento');
                        return;
                    }

                    // Validar EDAD MÍNIMA (18 años)
                    const hoy = new Date();
                    const nacimiento = new Date(this.usuario.FECHA_NACIMIENTO);
                    let edad = hoy.getFullYear() - nacimiento.getFullYear();
                    const mes = hoy.getMonth() - nacimiento.getMonth();
                    
                    // Ajustar si aun no ha cumplido años este año
                    if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
                        edad--;
                    }
                    
                    if (edad < 18) {
                        this.mostrarError(`Debes ser mayor de edad (18 años) para completar tu perfil. Tienes ${edad} año${edad !== 1 ? 's' : ''}.`);
                        return;
                    }

                    // Validar TELEFONO
                    if (!this.usuario.TELEFONO || this.usuario.TELEFONO.trim() === '') {
                        this.mostrarError('El teléfono es obligatorio');
                        return;
                    }

                    const telefonoLimpio = this.usuario.TELEFONO.replace(/\D/g, '');
                    if (telefonoLimpio.length < 10) {
                        this.mostrarError('El teléfono debe tener al menos 10 dígitos');
                        return;
                    }

                    if (telefonoLimpio.length > 15) {
                        this.mostrarError('El teléfono no puede tener más de 15 dígitos');
                        return;
                    }
                }

                // Validar biografía SOLO si tiene contenido (es decir que n esta vacía)
                const biografiaTexto = this.usuario.BIOGRAFIA.trim();

                if (biografiaTexto !== '') {
                        const wordCount = biografiaTexto.split(/\s+/).filter(Boolean).length;
                        
                        if (wordCount < 10) {
                            await Swal.fire({
                                title: '<strong>ERROR</strong>',
                                html: '<p>La biografía debe tener al menos 10 palabras.</p>',
                                icon: 'error',
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-right',
                                timer: 4000,
                                customClass: {
                                    popup: 'swal2-custom-popup',
                                    title: 'swal2-custom-title',
                                    htmlContainer: 'swal2-custom-text',
                                    confirmButton: 'swal2-custom-button',
                                },
                                background: '#F1928D',
                                color: '#ffffff'
                            });
                            return;
                        }
                    }

                this.formatearLinkExterno();

                if (!this.validarLinkExterno()) {
                    await Swal.fire({
                        title: '<strong>ERROR</strong>',
                        html: '<p>El link externo debe tener un formato válido (ej: https://ejemplo.com).</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 4000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                    return;
                }

                // Manejo mejorado de la foto de perfil
                let fotoPerfil;
                if (this.fotoPerfilPut === "DELETE") {
                    fotoPerfil = null;
                } else if (this.fotoPerfilPut !== null) {
                    fotoPerfil = this.fotoPerfilPut;
                } else {
                    fotoPerfil = usuario.FOTO_PERFIL || null;
                }

                let payload = {
                    ID: usuario.ID,
                    NOMBRE: this.usuario.NOMBRE,
                    USUARIO: user_enviar,
                    BIOGRAFIA: this.usuario.BIOGRAFIA,
                    FOTO_PERFIL: fotoPerfil,
                    LINK_EXTERNO: this.usuario.LINK_EXTERNO,
                    NOTIFICACIONES_EMAIL: this.usuario.NOTIFICACIONES_EMAIL,
                    SEXO: this.usuario.SEXO,
                    FECHA_NACIMIENTO: this.usuario.FECHA_NACIMIENTO,
                    TELEFONO: this.usuario.TELEFONO
                };

                console.log('Payload completo:', payload);

                if (!usuarioEnUso) {
                    if (!payload.NOMBRE || !payload.USUARIO) {
                        await Swal.fire({
                            title: '<strong>Error</strong>',
                            html: '<p>El nombre y el usuario no pueden estar vacíos.</p>',
                            icon: 'error',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 4000,
                            customClass: {
                                popup: 'swal2-custom-popup',
                                title: 'swal2-custom-title',
                                htmlContainer: 'swal2-custom-text',
                                confirmButton: 'swal2-custom-button',
                            },
                            background: '#F1928D',
                            color: '#ffffff'
                        });
                    } else {
                        const respSubInfo = await axios.put(`${global_apiserver}/public/blogui/actualizarInfo_profile/`, payload);

                        if (respSubInfo.data.response === "success") {
                            console.log('Perfil actualizado correctamente');

                            // En lugar de usar el endpoint, crear sesión directamente en PHP
                            await this.actualizarSesionPHP(payload);

                            // Actualizar las variables globales con los nuevos datos
                            if (window.BLOGUI_USER) {
                                window.BLOGUI_USER.NOMBRE = payload.NOMBRE;
                                window.BLOGUI_USER.USUARIO = payload.USUARIO;
                                window.BLOGUI_USER.BIOGRAFIA = payload.BIOGRAFIA;
                                window.BLOGUI_USER.FOTO_PERFIL = payload.FOTO_PERFIL;
                                window.BLOGUI_USER.LINK_EXTERNO = payload.LINK_EXTERNO;
                                window.BLOGUI_USER.NOTIFICACIONES_EMAIL = payload.NOTIFICACIONES_EMAIL;
                                window.BLOGUI_USER.SEXO = payload.SEXO;
                                window.BLOGUI_USER.FECHA_NACIMIENTO = payload.FECHA_NACIMIENTO;
                                window.BLOGUI_USER.TELEFONO = payload.TELEFONO;
                            }

                            // Actualizar localStorage solo con datos de conveniencia
                            let usuarioLocal = JSON.parse(localStorage.getItem('usuario') || '{}');
                            usuarioLocal.NOMBRE = payload.NOMBRE;
                            usuarioLocal.FOTO_PERFIL = payload.FOTO_PERFIL;
                            usuarioLocal.BIOGRAFIA = payload.BIOGRAFIA;
                            usuarioLocal.LINK_EXTERNO = payload.LINK_EXTERNO;
                            usuarioLocal.NOTIFICACIONES_EMAIL = payload.NOTIFICACIONES_EMAIL;
                            usuarioLocal.SEXO = payload.SEXO;
                            usuarioLocal.FECHA_NACIMIENTO = payload.FECHA_NACIMIENTO;
                            usuarioLocal.TELEFONO = payload.TELEFONO;
                            localStorage.setItem('usuario', JSON.stringify(usuarioLocal));

                            // Actualizar el estado local del componente
                            this.usuario.NOMBRE = payload.NOMBRE;
                            this.usuario.USUARIO = payload.USUARIO;
                            this.usuario.BIOGRAFIA = payload.BIOGRAFIA;
                            this.usuario.FOTO_PERFIL = payload.FOTO_PERFIL;
                            this.usuario.LINK_EXTERNO = payload.LINK_EXTERNO;
                            this.usuario.NOTIFICACIONES_EMAIL = payload.NOTIFICACIONES_EMAIL;
                            this.usuario.SEXO = payload.SEXO;
                            this.usuario.FECHA_NACIMIENTO = payload.FECHA_NACIMIENTO;
                            this.usuario.TELEFONO = payload.TELEFONO;
                            // Actualizar la foto de perfil visible
                            if (payload.FOTO_PERFIL && this.global_reposerver) {
                                this.fotoPerfil = this.global_reposerver + '/public/' + payload.FOTO_PERFIL;
                            } else if (payload.FOTO_PERFIL === null) {
                                this.fotoPerfil = this.defaultProfileImage;
                            }
                            // Mostrar mensaje de éxito solo cuando no es actualización de foto
                            if (!esFoto) {
                                await Swal.fire({
                                    title: '<strong>Correcto</strong>',
                                    html: '<p>Se han actualizado tus datos correctamente</p>',
                                    icon: 'success',
                                    showConfirmButton: false,
                                    toast: true,
                                    position: 'top-right',
                                    timer: 3000,
                                    customClass: {
                                        popup: 'swal2-custom-popup',
                                        title: 'swal2-custom-title',
                                        htmlContainer: 'swal2-custom-text',
                                        confirmButton: 'swal2-custom-button',
                                    },
                                    background: '#F1928D',
                                    color: '#ffffff'
                                });
                            }

                            location.reload();
                        } else {
                            console.error('Error al actualizar los datos del usuario en la base de datos');
                            Swal.fire({
                                title: '<strong>Error</strong>',
                                html: `<p>${respSubInfo.data.message || 'Ocurrió un problema al actualizar el perfil. Intenta nuevamente más tarde.'}</p>`,
                                icon: 'error',
                                showConfirmButton: true,
                                customClass: {
                                    popup: 'swal2-custom-popup',
                                    title: 'swal2-custom-title',
                                },
                                background: '#F1928D',
                                color: '#ffffff'
                            });
                        }
                    }
                } else {
                    console.log('No se puede proceder, el nombre de usuario está en uso.');
                }
            } catch (error) {
                console.error('Error en ActualizarPerfil:', error);
            }
        },

        limitarTelefono() {
            // Eliminar todos los caracteres que no sean dígitos, +, -, espacio o paréntesis
            this.usuario.TELEFONO = this.usuario.TELEFONO.replace(/[^\d+\-() ]/g, '');
            
            // Extraer solo los dígitos para contar
            const soloDigitos = this.usuario.TELEFONO.replace(/\D/g, '');
            
            // Si hay más de 15 dígitos, recortar
            if (soloDigitos.length > 15) {
                // Mantener solo los primeros 15 dígitos
                let contador = 0;
                let resultado = '';
                for (let char of this.usuario.TELEFONO) {
                    if (/\d/.test(char)) {
                        if (contador < 15) {
                            resultado += char;
                            contador++;
                        }
                    } else {
                        resultado += char;
                    }
                }
                this.usuario.TELEFONO = resultado;
            }
        },

        // ====== Seccion de contraseña actual  ======
        togglePassword() {
            this.mostrarPassword = !this.mostrarPassword;
            this.$nextTick(() => { });
        },

        togglePasswordNueva() {
            this.mostrarPasswordNueva = !this.mostrarPasswordNueva;
            this.$nextTick(() => { });
        },

        togglePasswordConfirm() {
            this.mostrarPasswordConfirm = !this.mostrarPasswordConfirm;
            this.$nextTick(() => { });
        },

        validarPasswordRequisitos(password) {
            return true;
        },

        // Validación de requisitos de contraseña
        validarPasswordRequisitos(password) {
            this.password_requirements.length = password.length >= 8;
            this.password_requirements.uppercase = /[A-Z]/.test(password);
            this.password_requirements.lowercase = /[a-z]/.test(password);
            this.password_requirements.number = /\d/.test(password);
        },

        validarPasswordRequisitosTotales() {
            let requirements = this.password_requirements;
            return Object.values(requirements).every(value => value === true);
        },

        // Métodos para mostrar/ocultar requisitos
        mostrarPasswordRequisitos() {
            this.isPasswordTyping = true;
            this.isPasswordConfirm = false;
            this.input_errors.password_nueva = "";
            this.input_errors.password_confirm = "";
        },

        ocultarPasswordRequisitos() {
            if (this.password_confirm && this.password_confirm.length > 0) {
                this.checkPasswordConfirm(this.password_nueva);
            } else {
                this.isPasswordConfirm = false;
            }
            setTimeout(() => {
                this.isPasswordTyping = false;
            }, 100);
        },

        checkPasswordConfirm(newValue) {
            if (newValue !== this.password_confirm) {
                this.isPasswordConfirm = true;
            } else {
                this.isPasswordConfirm = false;
            }
        },

        generarToken() {
            if (!this.usuario || !this.usuario.ID) {
                console.error('No se puede generar token: ID de usuario no disponible');
                return Promise.reject('ID de usuario no disponible');
            }

            this.cargando = true;

            const url = `${this.global_apiserver}/public/blogui/usuarios/token/?email=${this.usuario.EMAIL}&accion=generar`;
            console.log('Generando token para usuario ID:', this.usuario.EMAIL);

            return axios.get(url)
                .then(response => {
                    //console.log('Respuesta del servidor:', response.data);
                    this.cargando = false;

                    if (response.data && (response.data.status === 'success' || response.data.response === 'success')) {
                        if (response.data.data && response.data.data.expira_en) {
                            this.tokenExpiracion = response.data.data.expira_en;
                        }

                        if (response.data.data && response.data.data.token) {
                            this.token = response.data.data.token;
                            //console.log('Token almacenado correctamente:', this.token);

                            if (response.data.token) {
                                this.token = response.data.token;
                                //console.log('Token almacenado desde response.data.token:', this.token);
                            } else {
                                this.token = 'token_generado_' + new Date().getTime();
                                //console.log('Token temporal generado:', this.token);
                            }
                        }

                        // Mensaje sobre generación exitosa

                        return response.data;
                    } else {
                        console.error('Estructura de respuesta inesperada:', response.data);

                        if (response.data && response.data.response === 'success') {

                            this.token = 'token_generado_' + new Date().getTime();
                            //console.log('Token temporal generado en respuesta ambigua:', this.token);
                            return response.data;
                        }
                        throw new Error('Error en la respuesta del servidor');
                    }
                })
                .catch(error => {
                    console.error('Error al generar token:', error);
                    this.cargando = false;

                    // Mostrar notificación de error
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>Ocurrió un problema al generar el token de seguridad. Intente nuevamente más tarde.</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                        }
                    });

                    return Promise.reject(error);
                });
        },

        consultarToken(email) {
            const url = `${this.global_apiserver}/public/blogui/usuarios/token/?email=${email}`;

            //console.log('URL para consultar token:', url);

            return axios.get(url)
                .then(response => {
                    //console.log('Token consultado exitosamente:', response.data);

                    if (response.data && response.data.token) {
                        this.token = response.data.token;
                    } else if (response.data && response.data.data && response.data.data.token) {
                        this.token = response.data.data.token;
                    }

                    //console.log('Token almacenado:', this.token);
                    return response.data;
                })
                .catch(error => {
                    console.error('Error al consultar token:', error);

                    // Mostrar información más detallada sobre el error
                    if (error.response) {
                        console.log('Respuesta de error:', error.response.data);
                        console.log('Estado de error:', error.response.status);
                        console.log('Cabeceras de error:', error.response.headers);
                    }

                    return Promise.reject(error);
                });
        },

        verificarPassword() {
            // Si ya está bloqueado, mostrar mensaje y no proceder
            if (bloqueoActivo) {
                Swal.fire({
                    title: '<strong>ATENCIÓN</strong>',
                    html: '<p>Demasiados intentos fallidos. Por favor, espere un minuto antes de intentar nuevamente.</p>',
                    icon: 'warning',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 4000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
                return;
            }

            // Si la contraseña ya fue validada, verificar nueva contraseña
            if (this.passwordValidada) {
                if (!this.password_nueva) {
                    this.input_errors.password_nueva = "Debe ingresar una nueva contraseña";
                    return;
                }

                if (!this.password_confirm) {
                    this.input_errors.password_confirm = "Debe confirmar su nueva contraseña";
                    return;
                }

                if (this.password_nueva !== this.password_confirm) {
                    //this.input_errors.password_confirm = "Las contraseñas no coinciden";
                    return;
                }

                if (!this.token) {
                    //console.log("No hay token, generando uno nuevo antes de cambiar la contraseña");
                    this.generarToken()
                        .then(() => {
                            //console.log("Token generado, listo para procesar cambio de contraseña");
                            this.cambiarPassword();
                        })
                        .catch(error => {
                            console.error("Error al generar token previo al cambio de contraseña:", error);
                            Swal.fire({
                                title: '<strong>Error</strong>',
                                html: '<p>No se pudo generar el token de seguridad. Intente nuevamente.</p>',
                                icon: 'error',
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-right',
                                timer: 3000,
                                customClass: {
                                    popup: 'swal2-custom-popup',
                                    title: 'swal2-custom-title',
                                },
                                background: '#F1928D',
                                color: '#ffffff'
                            });
                        });
                } else {
                    //console.log("Token existente, procesando cambio de contraseña");
                    this.cambiarPassword();
                }
                return;
            }

            if (!this.password) {
                this.passwordError = 'Debe ingresar su contraseña actual';
                return;
            }

            this.cargando = true;

            // Obtener el email del usuario
            let email = this.usuario.EMAIL;

            if (!email) {
                // Fallback a variables globales si no está en this.usuario
                if (window.BLOGUI_USER_EMAIL) {
                    email = window.BLOGUI_USER_EMAIL;
                } else {
                    this.passwordError = 'No se pudo recuperar la información del usuario';
                    this.cargando = false;
                    return;
                }
            }

            const url = `${this.global_apiserver}/public/blogui/login/usuarios/blogui/`;

            const datos = {
                email: email,
                pass: this.password
            };

            console.log('Verificando credenciales...');

            axios.get(`${url}?${new URLSearchParams(datos).toString()}`)
                .then(response => {
                    console.log('Verificación completada');
                    this.cargando = false;

                    if (response.data && (response.data.response === 'success' || response.data.token)) {
                        this.intentosPassword = 0;
                        this.passwordValidada = true;
                        if(this.opcionSeleccionada==='checkout'){
                            this.inCheckout=true;
                        }
                        this.passwordError = '';

                        //console.log('Consultando si existe un token para el email:', email);
                        this.consultarToken(email)
                            .then(tokenData => {
                                //console.log('Token consultado exitosamente:', tokenData);

                                if (tokenData && (tokenData.token || (tokenData.data && tokenData.data.token))) {
                                    this.token = tokenData.token || tokenData.data.token;
                                    //console.log('Token existente encontrado:', this.token);

                                    const mensaje = this.opcionSeleccionada === 'password' 
                                        ? 'Contraseña válida. Ahora puede crear su nueva contraseña.'
                                        : 'Contraseña válida. Puede proceder con la eliminación de su cuenta.';
                                    
                                    Swal.fire({
                                        title: '<strong>CORRECTO</strong>',
                                        html: `<p>${mensaje}</p>`,
                                        icon: 'success',
                                        showConfirmButton: false,
                                        toast: true,
                                        position: 'top-right',
                                        timer: 4000,
                                        customClass: {
                                            popup: 'swal2-custom-popup',
                                            title: 'swal2-custom-title',
                                            htmlContainer: 'swal2-custom-text',
                                        },
                                        background: '#F1928D',
                                        color: '#ffffff'
                                    });
                                } else {
                                    return this.generarToken();
                                }
                            })
                            .catch(error => {
                                console.log('No se encontró token existente o error en consulta:', error);
                                console.log('Intentando generar un nuevo token...');

                                return this.generarToken();
                            })
                            .then(tokenData => {

                                if (tokenData) {
                                    const mensaje = this.opcionSeleccionada === 'password' 
                                        ? 'Contraseña válida. Ahora puede crear su nueva contraseña.'
                                        : 'Contraseña válida. Puede proceder con la eliminación de su cuenta.';

                                    Swal.fire({
                                        title: '<strong>CORRECTO</strong>',
                                        html: `<p>${mensaje}</p>`,
                                        icon: 'success',
                                        showConfirmButton: false,
                                        toast: true,
                                        position: 'top-right',
                                        timer: 4000,
                                        customClass: {
                                            popup: 'swal2-custom-popup',
                                            title: 'swal2-custom-title',
                                            htmlContainer: 'swal2-custom-text',
                                        },
                                        background: '#F1928D',
                                        color: '#ffffff'
                                    });
                                }

                                if (this.opcionSeleccionada === 'password') {
                                    setTimeout(() => {
                                        document.querySelector('.configPerfil-nueva-pass input').focus();
                                    }, 100);
                                }
                            })
                            .catch(error => {
                                console.error('Error al procesar tokens:', error);

                                const mensaje = this.opcionSeleccionada === 'password' 
                                    ? 'Contraseña válida. Ahora puede crear su nueva contraseña.'
                                    : 'Contraseña válida. Puede proceder con la eliminación de su cuenta.';

                                Swal.fire({
                                    title: '<strong>CORRECTO</strong>',
                                    html: `<p>${mensaje}</p>` +
                                        '<p>No se pudo generar el token de seguridad, intente de nuevo.</p>',
                                    icon: 'success',
                                    showConfirmButton: false,
                                    toast: true,
                                    position: 'top-right',
                                    timer: 4000,
                                    customClass: {
                                        popup: 'swal2-custom-popup',
                                        title: 'swal2-custom-title',
                                        htmlContainer: 'swal2-custom-text',
                                    },
                                    background: '#F1928D',
                                    color: '#ffffff'
                                });

                                if (this.opcionSeleccionada === 'password') {
                                    setTimeout(() => {
                                        document.querySelector('.configPerfil-nueva-pass input').focus();
                                    }, 100);
                                }
                            });
                    } else {
                        this.intentosPassword++;

                        Swal.fire({
                            title: '<strong>Error</strong>',
                            html: '<p>Contraseña inválida. Vuelva a ingresar su contraseña.</p>',
                            icon: 'error',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                                popup: 'swal2-custom-popup',
                                title: 'swal2-custom-title',
                            },
                            background: '#F1928D',
                            color: '#ffffff'
                        });

                        // Si se alcanzó el límite de intentos, bloquear temporalmente
                        if (this.intentosPassword >= maxIntentos) {
                            this.bloquearVerificacion();
                        }
                    }
                })
                .catch(error => {
                    console.error('Error en la verificación');
                    this.cargando = false;
                    this.passwordError = 'Error al verificar la contraseña. Intente nuevamente.';

                    // Mostrar notificación de error
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>Ocurrió un problema al verificar la contraseña. Intente nuevamente más tarde.</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                });
        },

        bloquearVerificacion() {
            bloqueoActivo = true;

            Swal.fire({
                title: '<strong>ATENCIÓN</strong>',
                html: '<p>Demasiados intentos fallidos. Por favor, espere un minuto antes de intentar nuevamente.</p>',
                icon: 'warning',
                showConfirmButton: false,
                toast: true,
                position: 'top-right',
                timer: 4000,
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-text',
                },
                background: '#F1928D',
                color: '#ffffff'
            });

            // Desbloquear después de 1 minuto
            setTimeout(() => {
                bloqueoActivo = false;
                this.intentosPassword = 0;
            }, 60000);
        },

        // ====== Recuperar contraseña  ======
        bloquearVerificacion() {
            bloqueoActivo = true;

            // Mostrar alerta de bloqueo
            Swal.fire({
                title: '<strong>ATENCIÓN</strong>',
                html: '<p>Demasiados intentos fallidos. Por favor, espere un minuto antes de intentar nuevamente.</p>',
                icon: 'warning',
                showConfirmButton: false,
                toast: true,
                position: 'top-right',
                timer: 60000,
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-text',
                },
                background: '#F1928D',
                color: '#ffffff'
            });

            // Establecer temporizador para desbloquear después de 60 segundos
            tiempoBloqueo = setTimeout(() => {
                bloqueoActivo = false;
                this.intentosPassword = 0;

                Swal.fire({
                    title: '<strong>DESBLOQUEO</strong>',
                    html: '<p>Ya puede intentar nuevamente.</p>',
                    icon: 'info',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
            }, 60000);
        },


        enviarEmailRecuperacion: async function () {
            // Obtener el email del usuario desde variables globales
            const email = this.usuario.EMAIL || window.BLOGUI_USER_EMAIL;

            if (!email) {
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>No se pudo recuperar la información del usuario</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
                return;
            }

            try {
                let baseUrl = window.location.toString()
                    .replace("#", "")
                    .replace(/\/reset\?{0,1}.*/, '')
                    .replace(/\/confi-perfil(?=\/|$)/, '/login');

                let link = baseUrl + "/reset?";

                // URL para validar que el email existe
                const urlValidaEmail = `${this.global_apiserver}/public/usuarios/get/usuario/?email=${email}`;

                // URL para enviar el correo de recuperación
                const urlRecupera = `${this.global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=${email}&template=${6518999}&link=${link}&titulo=${'Blogui'}&tipo=recupera`;

                this.cargando = true;

                // Validar que el email existe
                const responseValidar = await axios.get(urlValidaEmail);

                if (responseValidar.data.response === "error") {
                    this.cargando = false;
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>No se encontró una cuenta asociada con este email</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                    return;
                }

                // Enviar el correo de recuperación
                const responseRecupera = await axios.get(urlRecupera);

                this.cargando = false;

                if (responseRecupera.data.response === "success") {
                    if (responseRecupera.data.token) {
                        console.log('Token de recuperación:', responseRecupera.data.token);

                        const resetUrlCompleto = `${link}token=${responseRecupera.data.token}`;
                        console.log('URL completo de recuperación:', resetUrlCompleto);
                    } else {
                        console.log('No se encontró el token en la respuesta');
                        console.log('Respuesta completa:', responseRecupera.data);
                    }

                    // Notificación de éxito
                    Swal.fire({
                        title: '<strong>Email enviado</strong>',
                        html: '<p>Se ha enviado un email a tu correo electrónico con instrucciones para cambiar tu contraseña</p>',
                        icon: 'success',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                } else {
                    // Notificación de error
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>No se pudo enviar el email. Por favor, intente nuevamente más tarde.</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            } catch (error) {
                this.cargando = false;
                console.error('Error al enviar email de recuperación:', error);

                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>Ocurrió un problema al enviar el email. Por favor, intente nuevamente más tarde.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
            }
        },

        // ====== Cambiar contraseña  ======
        cambiarPassword() {
            // Validamos los requisitos de contraseña primero
            if (!this.validarPasswordRequisitosTotales()) {
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>La contraseña no cumple con los requisitos mínimos</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D'
                });
                return;
            }

            if (this.password_nueva !== this.password_confirm) {
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>Las contraseñas no coinciden</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D'
                });
                return;
            }

            this.cargando = true;

            const usuarioID = this.usuario && this.usuario.ID
                ? this.usuario.ID
                : window.BLOGUI_USER_ID;

            const email = this.usuario && this.usuario.EMAIL
                ? this.usuario.EMAIL
                : window.BLOGUI_USER_EMAIL;

            if (!usuarioID) {
                this.cargando = false;
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>No se pudo obtener la información del usuario</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D'
                });
                return;
            }

            const realizarCambioPassword = (token) => {
                const url = `${this.global_apiserver}/public/blogui/password/usuarios/blogui/`;

                const datosPassword = {
                    TOKEN: token,
                    PASSWORD: this.password_nueva
                };

                axios.put(url, datosPassword)
                    .then(response => {
                        this.cargando = false;
                        //console.log('Respuesta de cambio de contraseña:', response.data);

                        if (response.data && (response.data.status === 'success' || response.data.response === 'success')) {
                            this.password = '';
                            this.password_nueva = '';
                            this.password_confirm = '';
                            this.passwordValidada = false;
                            this.token = '';

                            // Enviar correo de confirmación
                            this.enviarCorreoConfirmacion();

                            // Notificación de éxito
                            Swal.fire({
                                title: '<strong>ÉXITO</strong>',
                                html: '<p>Tu contraseña ha sido actualizada correctamente.</p>',
                                icon: 'success',
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-right',
                                timer: 4000,
                                customClass: {
                                    popup: 'swal2-custom-popup',
                                    title: 'swal2-custom-title',
                                    htmlContainer: 'swal2-custom-text',
                                },
                                background: '#F1928D'
                            });
                        } else {
                            // Notificación de error
                            Swal.fire({
                                title: '<strong>Error</strong>',
                                html: '<p>No se pudo actualizar la contraseña. Por favor, intente nuevamente.</p>',
                                icon: 'error',
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-right',
                                timer: 4000,
                                customClass: {
                                    popup: 'swal2-custom-popup',
                                    title: 'swal2-custom-title',
                                    htmlContainer: 'swal2-custom-text',
                                },
                                background: '#F1928D'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error al cambiar la contraseña:', error);
                        if (error.response) {
                            console.log('Respuesta de error:', error.response.data);
                            console.log('Estado de error:', error.response.status);
                            console.log('Cabeceras de error:', error.response.headers);
                        }
                        this.cargando = false;

                        // Notificación de error
                        Swal.fire({
                            title: '<strong>Error</strong>',
                            html: '<p>Ocurrió un problema al actualizar la contraseña. Por favor, intente nuevamente más tarde.</p>',
                            icon: 'error',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                                popup: 'swal2-custom-popup',
                                title: 'swal2-custom-title',
                                htmlContainer: 'swal2-custom-text',
                            },
                            background: '#F1928D'
                        });
                    });
            };

            if (this.token) {
                realizarCambioPassword(this.token);
                return;
            }

            if (email) {
                //console.log('Consultando si existe un token para el email:', email);

                this.consultarToken(email)
                    .then(tokenData => {
                        //console.log('Resultado de consulta de token:', tokenData);

                        if (tokenData && (tokenData.token || (tokenData.data && tokenData.data.token))) {
                            this.token = tokenData.token || (tokenData.data && tokenData.data.token);
                            //console.log('Token existente encontrado mediante consulta:', this.token);

                            realizarCambioPassword(this.token);
                        } else {
                            console.log('No se encontró token válido en la consulta, generando uno nuevo');

                            return this.generarToken()
                                .then(response => {
                                    let tokenValue = '';

                                    if (response && response.data && response.data.token) {
                                        tokenValue = response.data.token;
                                        this.token = tokenValue;
                                        console.log('Nuevo token generado correctamente:', tokenValue);
                                    } else if (response && response.token) {
                                        tokenValue = response.token;
                                        this.token = tokenValue;
                                        console.log('Nuevo token generado (formato alternativo):', tokenValue);
                                    } else {
                                        console.log('Respuesta exitosa pero no se encontró token en el formato esperado:', response);
                                        tokenValue = 'token_generado_' + new Date().getTime();
                                        this.token = tokenValue;
                                        console.log('Token temporal generado:', tokenValue);
                                    }

                                    realizarCambioPassword(tokenValue);
                                })
                                .catch(error => {
                                    console.error('Error al generar token:', error);
                                    this.cargando = false;
                                    Swal.fire({
                                        title: '<strong>Error</strong>',
                                        html: '<p>No se pudo generar el token de seguridad. Por favor, intente nuevamente.</p>',
                                        icon: 'error',
                                        showConfirmButton: false,
                                        toast: true,
                                        position: 'top-right',
                                        timer: 3000,
                                        customClass: {
                                            popup: 'swal2-custom-popup',
                                            title: 'swal2-custom-title',
                                            htmlContainer: 'swal2-custom-text',
                                        },
                                        background: '#F1928D'
                                    });
                                });
                        }
                    })
                    .catch(error => {
                        console.log('Error al consultar token existente:', error);
                        console.log('Intentando generar un nuevo token...');

                        this.generarToken()
                            .then(response => {
                                let tokenValue = '';

                                if (response && response.data && response.data.token) {
                                    tokenValue = response.data.token;
                                    this.token = tokenValue;
                                    console.log('Token generado correctamente después de error en consulta:', tokenValue);
                                } else if (response && response.token) {
                                    tokenValue = response.token;
                                    this.token = tokenValue;
                                    console.log('Token generado (formato alternativo) después de error en consulta:', tokenValue);
                                } else {
                                    console.log('Respuesta exitosa pero formato de token inesperado:', response);
                                    tokenValue = 'token_generado_' + new Date().getTime();
                                    this.token = tokenValue;
                                    console.log('Token temporal generado después de error en consulta:', tokenValue);
                                }

                                realizarCambioPassword(tokenValue);
                            })
                            .catch(generarError => {
                                console.error('Error al generar token para cambio de contraseña:', generarError);
                                this.cargando = false;

                                Swal.fire({
                                    title: '<strong>Error</strong>',
                                    html: '<p>No se pudo generar el token de seguridad. Por favor, intente nuevamente.</p>',
                                    icon: 'error',
                                    showConfirmButton: false,
                                    toast: true,
                                    position: 'top-right',
                                    timer: 3000,
                                    customClass: {
                                        popup: 'swal2-custom-popup',
                                        title: 'swal2-custom-title',
                                        htmlContainer: 'swal2-custom-text',
                                    },
                                    background: '#F1928D'
                                });
                            });
                    });
            } else {
                console.log('No se pudo obtener email para consultar token existente, generando uno nuevo...');

                this.generarToken()
                    .then(response => {
                        let tokenValue = '';

                        if (response && response.data && response.data.token) {
                            tokenValue = response.data.token;
                            this.token = tokenValue;
                            console.log('Token obtenido correctamente:', tokenValue);
                        } else if (response && response.token) {
                            tokenValue = response.token;
                            this.token = tokenValue;
                            console.log('Token obtenido (formato alternativo):', tokenValue);
                        } else {
                            console.log('Respuesta exitosa pero no se encontró token en el formato esperado:', response);
                            tokenValue = 'token_generado_' + new Date().getTime();
                            this.token = tokenValue;
                            console.log('Token temporal generado:', tokenValue);
                        }

                        realizarCambioPassword(tokenValue);
                    })
                    .catch(error => {
                        console.error('Error al generar token para cambio de contraseña:', error);
                        this.cargando = false;

                        Swal.fire({
                            title: '<strong>Error</strong>',
                            html: '<p>No se pudo generar el token de seguridad. Por favor, intente nuevamente.</p>',
                            icon: 'error',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                                popup: 'swal2-custom-popup',
                                title: 'swal2-custom-title',
                                htmlContainer: 'swal2-custom-text',
                            },
                            background: '#F1928D'
                        });
                    });
            }
        },


        // ====== Enviar correo de confirmación ======
        enviarCorreoConfirmacion() {
            let correo = '';
            let nombre = 'Usuario';

            if (this.usuario && this.usuario.EMAIL) {
                correo = this.usuario.EMAIL;
                nombre = this.usuario.NOMBRE || nombre;
            } else if (window.BLOGUI_USER_EMAIL) {
                // Fallback a variables globales
                correo = window.BLOGUI_USER_EMAIL;
                nombre = window.BLOGUI_USER?.NOMBRE || nombre;
            } else {
                console.error('No se puede enviar correo de confirmación: correo electrónico no disponible');
                return;
            }

            //console.log('Enviando correo de confirmación a:', correo, 'Nombre:', nombre);

            const params = new URLSearchParams();
            params.append('correo', correo);
            params.append('nombre', nombre);

            axios.post(`${this.global_apiserver}/public/blogui/confirmacion-email/`, params)
                .then(response => {
                    //console.log('Correo de confirmación enviado:', response.data);
                })
                .catch(error => {
                    console.error('Error al enviar correo de confirmación:', error);
                    if (error.response) {
                        console.log('Respuesta de error:', error.response.data);
                        console.log('Estado de error:', error.response.status);
                    }
                });
        },
        // ====== Método para actualizar sesión después de cambiar foto ======
        async actualizarSesionDespuesDeFoto() {
            try {
                // Crear un formulario temporal y enviarlo a confi-perfil.php
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href;
                form.style.display = 'none';

                // Agregar campos necesarios para actualizar solo la foto
                const campos = {
                    'actualizarSesion': '1',
                    'ID': window.BLOGUI_USER_ID,
                    'EMAIL': window.BLOGUI_USER_EMAIL,
                    'ID_INSTANCIA': window.BLOGUI_USER_INSTANCIA,
                    'NOMBRE': window.BLOGUI_USER?.NOMBRE || null,
                    'USUARIO': window.BLOGUI_USER?.USUARIO || null,
                    'FOTO_PERFIL': this.fotoPerfilPut, // Usar la nueva foto
                    'BIOGRAFIA': window.BLOGUI_USER?.BIOGRAFIA || null,
                    'LINK_EXTERNO': window.BLOGUI_USER?.LINK_EXTERNO || null,
                    'NOTIFICACIONES_EMAIL': window.BLOGUI_USER?.NOTIFICACIONES_EMAIL || null
                };

                Object.entries(campos).forEach(([key, value]) => {
                    if (value !== null && value !== undefined) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = value;
                        form.appendChild(input);
                    }
                });

                // Enviar formulario
                document.body.appendChild(form);
                form.submit();

            } catch (error) {
                console.error('Error al actualizar sesión después de foto:', error);
                // Fallback: recargar la página para que se actualice la sesión
                location.reload();
            }
        },

        // ====== Método para actualizar sesión PHP ======
        async actualizarSesionPHP(payload) {
            try {
                // Crear un formulario temporal y enviarlo a confi-perfil.php
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href;
                form.style.display = 'none';

                // Agregar campos necesarios
                const campos = {
                    'actualizarSesion': '1',
                    'ID': window.BLOGUI_USER_ID,
                    'EMAIL': window.BLOGUI_USER_EMAIL,
                    'ID_INSTANCIA': window.BLOGUI_USER_INSTANCIA,
                    'NOMBRE': payload.NOMBRE,
                    'USUARIO': payload.USUARIO,
                    'FOTO_PERFIL': payload.FOTO_PERFIL,
                    'BIOGRAFIA': payload.BIOGRAFIA,
                    'LINK_EXTERNO': payload.LINK_EXTERNO,
                    'NOTIFICACIONES_EMAIL': payload.NOTIFICACIONES_EMAIL
                };

                Object.entries(campos).forEach(([key, value]) => {
                    if (value !== null && value !== undefined) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = value;
                        form.appendChild(input);
                    }
                });

                // Enviar formulario
                document.body.appendChild(form);
                form.submit();

            } catch (error) {
                console.error('Error al actualizar sesión PHP:', error);
                // Fallback: recargar la página para que se actualice la sesión
                location.reload();
            }
        },

        // ====== Método para actualizar sesión después de cambiar foto ======
        async actualizarSesionDespuesDeFoto() {
            try {
                // Crear un formulario temporal y enviarlo a confi-perfil.php
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href;
                form.style.display = 'none';

                // Agregar campos necesarios para actualizar solo la foto
                const campos = {
                    'actualizarSesion': '1',
                    'ID': window.BLOGUI_USER_ID,
                    'EMAIL': window.BLOGUI_USER_EMAIL,
                    'ID_INSTANCIA': window.BLOGUI_USER_INSTANCIA,
                    'NOMBRE': window.BLOGUI_USER?.NOMBRE || null,
                    'USUARIO': window.BLOGUI_USER?.USUARIO || null,
                    'FOTO_PERFIL': this.fotoPerfilPut, // Usar la nueva foto
                    'BIOGRAFIA': window.BLOGUI_USER?.BIOGRAFIA || null,
                    'LINK_EXTERNO': window.BLOGUI_USER?.LINK_EXTERNO || null,
                    'NOTIFICACIONES_EMAIL': window.BLOGUI_USER?.NOTIFICACIONES_EMAIL || null
                };

                Object.entries(campos).forEach(([key, value]) => {
                    if (value !== null && value !== undefined) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = value;
                        form.appendChild(input);
                    }
                });

                // Enviar formulario
                document.body.appendChild(form);
                form.submit();

            } catch (error) {
                console.error('Error al actualizar sesión después de foto:', error);
                // Fallback: recargar la página para que se actualice la sesión
                location.reload();
            }
        },

        // ====== Método para actualizar sesión PHP ======
        async actualizarSesionPHP(payload) {
            try {
                // Crear un formulario temporal y enviarlo a confi-perfil.php
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href;
                form.style.display = 'none';

                // Agregar campos necesarios
                const campos = {
                    'actualizarSesion': '1',
                    'ID': window.BLOGUI_USER_ID,
                    'EMAIL': window.BLOGUI_USER_EMAIL,
                    'ID_INSTANCIA': window.BLOGUI_USER_INSTANCIA,
                    'NOMBRE': payload.NOMBRE,
                    'USUARIO': payload.USUARIO,
                    'FOTO_PERFIL': payload.FOTO_PERFIL,
                    'BIOGRAFIA': payload.BIOGRAFIA,
                    'LINK_EXTERNO': payload.LINK_EXTERNO,
                    'NOTIFICACIONES_EMAIL': payload.NOTIFICACIONES_EMAIL
                };

                Object.entries(campos).forEach(([key, value]) => {
                    if (value !== null && value !== undefined) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = value;
                        form.appendChild(input);
                    }
                });

                // Enviar formulario
                document.body.appendChild(form);
                form.submit();

            } catch (error) {
                console.error('Error al actualizar sesión PHP:', error);
                // Fallback: recargar la página para que se actualice la sesión
                location.reload();
            }
        },

        // ====== Ocultar console logs heredados  ======
        suppressConsoleMessages() {
            const originalConsoleLog = console.log;
            console.log = function (...args) {
                if (typeof args[0] === 'string' && (
                    args[0] === 'Respuesta de la API: ' ||
                    args[0].startsWith('foto perfil nav= ') ||
                    args[0].startsWith('se agrego imagen buena= ') ||
                    args[0] === 'Verificando credenciales...' ||
                    args[0] === 'Verificación completada'
                )) {
                    return;
                }
                originalConsoleLog.apply(console, args);
            };
        },

        limpiarInputArchivo() {
            if (this.$refs.fileInput) {
                this.$refs.fileInput.value = '';
            }
        },
        async eliminarCuenta(tipo) {
            try {
                // Confirmación rápida antes de ejecutar
                const result = await Swal.fire({
                title: "¿Estás seguro?",
                text: tipo === "temporal"
                    ? "Darás de baja temporalmente tu cuenta."
                    : "Eliminarás tu cuenta de forma permanente. Esta acción no se puede deshacer.",
                showCancelButton: true,
                confirmButtonColor: "#e87979",
                cancelButtonColor: "#6c757d",
                confirmButtonText: tipo === "temporal" ? "Sí, dar de baja" : "Sí, eliminar",
                cancelButtonText: "Cancelar"
                });

                if (!result.isConfirmed) return;

                // Ejecutar petición al servidor
                const response = await axios.post(
                    `${global_apiserver}/public/blogui/usuario/eliminarCuenta/`,
                    new URLSearchParams({
                        id_usuario: this.usuario.ID,
                        tipo: tipo   // "temporal" o "permanente"
                    })
                );

                if (response.data.response === "success") {
                    await Swal.fire({
                        title: "Éxito",
                        text: response.data.message,
                        confirmButtonColor: "#e87979"
                    });
                    // Redirigir al logout
                    window.location.href = "./login?logout=true";
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message,
                        confirmButtonColor: "#e87979"
                    });
                }
            } catch (error) {
                console.error("Error eliminando cuenta:", error);
                Swal.fire({
                icon: "error",
                title: "Error",
                text: "Hubo un problema al eliminar la cuenta",
                confirmButtonColor: "#e87979"
                });
            }
        },
        async darBajaTemporal() {
            const result = await Swal.fire({
                title: "¿Dar de baja temporalmente?",
                html: `
                <p style="text-align:left; font-size:14px; color:black; font-weight:normal;">
                    - Se eliminará tu <b style="color:black; font-weight:bold; font-size:14px;">nombre y foto de perfil</b>, pero las demás personas seguirán viendo tus <b style="color:black; font-weight:bold; font-size:14px;">comentarios y bloguis</b>.<br>
                    - <b style="color:black; font-weight:bold; font-size:14px;">No podrán mencionarte</b> ni entrar en tu perfil.<br>
                    - Cuando vuelvas a iniciar sesión, <b style="color:black; font-weight:bold; font-size:14px;">
                    no podrás comentar, dar like, seguir, guardar bloguis o abrir chats</b>,
                    pero en la configuración del perfil siempre podrás <b style="color:black; font-weight:bold; font-size:14px;">reactivar la cuenta</b>.
                </p>
                `,
                showCancelButton: true,
                confirmButtonColor: "#e87979",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, dar de baja",
                cancelButtonText: "Cancelar"
            });

            if (result.isConfirmed) {
                await this.eliminarCuenta("temporal");
            }
        },

        async eliminarCuentaPermanente() {
            const result = await Swal.fire({
                title: "¿Eliminar cuenta permanentemente?",
                html: `
                <p style="text-align:center; font-size:14px; color:black; font-weight:normal;">
                    ⚠️ Este es un <b style="color:black; font-weight:bold; font-size:14px;">cambio irreversible</b>.<br><br>
                    - Se eliminará <b style="color:black; font-weight:bold; font-size:14px;">todo lo relacionado a tu usuario</b> permanentemente.<br>
                    - No podrás recuperar tu cuenta ni tus datos después de esta acción.
                </p>
                `,
                showCancelButton: true,
                confirmButtonColor: "#e87979",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, eliminar definitivamente",
                cancelButtonText: "Cancelar"
            });

            if (result.isConfirmed) {
                await this.eliminarCuenta("permanente");
            }
        },

        async reactivarCuenta(){
            try {
                // Confirmación rápida antes de ejecutar
                const result = await Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Estás a punto de reactivar tu cuenta",
                    showCancelButton: true,
                    confirmButtonColor: "#e87979",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Reactivar",
                    cancelButtonText: "Cancelar"
                });

                if (!result.isConfirmed) return;
                try{
                    await this.getUser();
                } catch{
                    return
                }
                // Ejecutar petición al servidor
                const response = await axios.post(
                    `${global_apiserver}/public/blogui/usuario/altaCuenta/`,
                    new URLSearchParams({
                        id_usuario: this.usuario.ID,
                    })
                );

                if (response.data.response === "success") {
                    await Swal.fire({
                        title: "Éxito",
                        text: response.data.message,
                        confirmButtonColor: "#e87979"
                    });
                    // Redirigir al inicio
                    window.location.href = "./inicio";
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message + ' ' + response.data.data.id_usuario,
                        confirmButtonColor: "#e87979"
                    });
                }
            } catch (error) {
                console.error("Error eliminando cuenta:", error);
                Swal.fire({
                icon: "error",
                title: "Error",
                text: "Hubo un problema al eliminar la cuenta",
                confirmButtonColor: "#e87979"
                });
            }
        },
        
        checkHighlightFromURL() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('fromModal') === 'true') {
                const highlight = params.get('highlight');
                if (highlight) {
                    this.highlightedFields = highlight.split(',').map(f => f.trim().toLowerCase());
                    
                    this.$nextTick(() => {
                        const primerCampo = document.querySelector('.field-highlight');
                        if (primerCampo) {
                            primerCampo.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    });
                }
            }
        },

        isHighlighted(fieldName) {
            return this.highlightedFields.includes(fieldName.toLowerCase());
        }
    },
});
