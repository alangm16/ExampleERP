axios.defaults.withCredentials = true;

if (typeof global_apiserver === 'undefined') {
    var global_apiserver = 'https://dev.clevertechnology.com.mx/dev/jaimeel/clevercloud/api';
}

axios.defaults.headers.common['token'] = global_token;

let appasesorias = new Vue({
    el: '#appcontacto',
    data: {
        heroVisible: false,
        ubicacionVisible: false,
        mensajeVisible: false,
        mobileMenuOpen: false,
        
        userInfo: {
            NOMBRE: '',
            APELLIDOS: '',
            EMAIL: '',
            TELEFONO: '',
            EMPRESA: ''
        },
        
        servicio: '',
        mensaje: '',
        mensajeEnviado: false,

        errores: {
            nombre: '',
            correo: '',
            telefono: '',
            servicio: '',
            mensaje: ''
        },

        infocontactos: [
            {
                icono: 'fas fa-phone',
                title: "Teléfono",
                items: [
                    "+52 (55) 5537 0858",
                    "+52 (55) 8765 4321"
                ]
            },
            {
                icono: 'fas fa-envelope',
                title: "Correo Electrónico",
                items: [
                    "contacto@calerconsultoria.com",
                    "caler@eninfinitum.com"
                ]
            },
            {
                icono: 'fas fa-map-marker-alt',
                title: "Dirección",
                items: [
                    "Calle Casma 690, Col. Lindavista",
                    "Ciudad de México, CDMX, 07300",
                    "México"
                ]
            }
        ],
    },
    computed: {
        nombre() {
            return `${this.userInfo.NOMBRE || ''} ${this.userInfo.APELLIDOS || ''}`.trim();
        },
        correo() {
            return this.userInfo.EMAIL || '';
        },
        telefono() {
            return this.userInfo.TELEFONO || '';
        },
        organizacion() {
            return this.userInfo.EMPRESA || '';
        },
        
        formularioValido() {
            const nombreValido = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(this.nombre.trim());
            const correoValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.correo.trim());
            const telefonoValido = /^\d{10}$/.test(this.telefono.trim());
            const mensajeValido = this.mensaje.trim().length > 9;
            const servicioValido = this.servicio.trim() !== "";

            return nombreValido && correoValido && telefonoValido && mensajeValido && servicioValido;
        }
    },
    mounted() {
        this.setupScrollAnimations();
        this.heroVisible = true;
        this.ubicacionVisible = true;

        this.$nextTick(() => {
            this.leerParametrosURL();
        });

        // Cargar datos del usuario desde el servidor
        this.cargarDatosUsuario();
        
        // Escuchar actualizaciones del perfil
        window.addEventListener('userDataUpdated', (event) => {
            console.log('EVENTO userDataUpdated recibido en contacto:', event.detail);
            this.updateUserInfo(event.detail.userData);
            console.log('Datos actualizados en contacto:', this.userInfo);
        });
    },
    methods: {
        async cargarDatosUsuario() {
            // Si hay userData de la sesión, usarlo temporalmente
            if (userData) {
                console.log('Contacto - usando userData de sesión:', userData);
                this.updateUserInfo(userData);
            }
            
            // Intentar obtener datos actualizados del servidor
            try {
                console.log('Contacto - cargando datos desde el servidor...');
                
                const response = await axios.get(
                    `${global_apiserver}/public/caler/obtener-perfil/`,
                    { withCredentials: true }
                );
                
                const data = response.data;
                console.log('Contacto - respuesta del servidor obtener-perfil:', data);
                
                if (data.response === 'success' && data.data) {
                    // Actualizar con datos del servidor
                    this.updateUserInfo(data.data);
                    
                    // Actualizar userData global también
                    if (typeof userData !== 'undefined') {
                        Object.assign(userData, data.data);
                    }
                    
                    console.log('Contacto - datos cargados desde servidor:', this.userInfo);
                } else {
                    console.log('Contacto - no se pudieron cargar datos del servidor:', data.message);
                }
                
            } catch (error) {
                console.error('Contacto - error cargando datos del servidor:', error);
                // No mostrar error al usuario, solo usar datos de sesión si están disponibles
            }
        },
        
        updateUserInfo(newData) {
            if (newData) {
                console.log('Actualizando userInfo de contacto con:', newData);
                const oldData = { ...this.userInfo };
                Object.assign(this.userInfo, {
                    NOMBRE: newData.NOMBRE || '',
                    APELLIDOS: newData.APELLIDOS || '',
                    EMAIL: newData.EMAIL || '',
                    TELEFONO: newData.TELEFONO || '',
                    EMPRESA: newData.EMPRESA || ''
                });
                console.log('userInfo actualizado de:', oldData, 'a:', this.userInfo);
            }
        },
        leerParametrosURL() {
            const urlParams = new URLSearchParams(window.location.search);
            const servicio = urlParams.get('servicio');
            const mensaje = urlParams.get('mensaje');

            if (servicio) this.servicio = servicio;
            if (mensaje) this.mensaje = mensaje;

            this.$forceUpdate();
        },
        toggleMobileMenu() {
            this.mobileMenuOpen = !this.mobileMenuOpen;
        },
        setupScrollAnimations() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const sectionIndex = Array.from(document.querySelectorAll('section')).indexOf(entry.target);
                        switch (sectionIndex) {
                            case 1:
                                this.mensajeVisible = true;
                                break;
                            case 2:
                                this.ubicacionVisible = true;
                                break;
                        }
                    }
                });
            }, { threshold: 0.3 });

            document.querySelectorAll('section').forEach(section => observer.observe(section));
        },
        validarformulario() {
            if (!this.nombre || !this.correo || !this.telefono || !this.mensaje) {
                Swal.fire('Error', 'Todos los campos son obligatorios', 'error');
                return;
            }

            const params = new URLSearchParams();
            params.append("nombre", this.nombre);
            params.append("correo", this.correo);
            params.append("celular", this.telefono);
            params.append("mensaje", this.mensaje);
            params.append("empresa", this.organizacion);
            params.append("servicio", this.servicio);

            axios.get(global_apiserver + "/public/caler/sendmail/?" + params.toString())
                .then(response => {
                    console.log("RESPUESTA DEL SERVIDOR:", response.data);
                    if (response.data.response === "ok") {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Gracias por contactarnos!',
                            text: 'Nos comunicaremos contigo muy pronto.',
                            showConfirmButton: true,
                        });

                        this.nombre = "";
                        this.correo = "";
                        this.telefono = "";
                        this.organizacion = "";
                        this.servicio = "";
                        this.mensaje = "";
                    } else {
                        Swal.fire('Error', response.data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error("ERROR AXIOS:", error);
                    Swal.fire('Error', 'No se pudo enviar el mensaje', 'error');
                });
        },
        validarNombre() {
            this.errores.nombre = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(this.nombre.trim())
                ? ''
                : 'Nombre inválido o vacío.';
        },
        validarCorreo() {
            const correoLimpio = this.correo.trim();
            const regexCorreo = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

            this.errores.correo = regexCorreo.test(correoLimpio)
                ? ''
                : 'Ingresa un correo electrónico válido (ej. nombre@dominio.com).';
        },
        soloNumeros() {
            this.telefono = this.telefono.replace(/\D/g, '').slice(0, 10);
        },
        validarTelefono() {
            this.errores.telefono = this.telefono.length === 10
                ? ''
                : 'Teléfono inválido. Usa 10 dígitos.';
        },
        validarServicio() {
            this.errores.servicio = this.servicio.trim() !== ''
                ? ''
                : 'Selecciona un servicio.';
        },
        validarMensaje() {
            this.errores.mensaje = this.mensaje.trim().length > 9
                ? ''
                : 'El mensaje no puede quedar vacío ni tener menos de 10 letras.';
        },
    }
});
