axios.defaults.withCredentials = true;
if (typeof global_apiserver === 'undefined') {
    var global_apiserver = 'https://dev.clevertechnology.com.mx/dev/jaimeel/clevercloud/api';
}

axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['sesion'] = global_sesion;

new Vue({
    el: '#appPerfil',
    data: {
        perfil: {
            NOMBRE: '',
            APELLIDOS: '',
            USUARIO: '',
            EMAIL: '',
            TELEFONO: '',
            EMPRESA: ''
        },
        errores: {
            NOMBRE: "",
            USUARIO: "",
            TELEFONO: ""
        },
        cargando: true
    },

    computed: {
        formularioValido() {
            const nombreValido = this.perfil.NOMBRE.trim().length > 0;
            const usuarioValido = this.perfil.USUARIO.trim().length > 0;
            const telefonoValido = this.perfil.TELEFONO ? /^\d{10}$/.test(this.perfil.TELEFONO) : true;
            
            return nombreValido && usuarioValido && telefonoValido && !this.errores.NOMBRE && !this.errores.USUARIO && !this.errores.TELEFONO;
        }
    },
    methods: {
        validarNombre() {
            this.errores.NOMBRE = this.perfil.NOMBRE.trim().length > 0 ? "" : "El nombre es obligatorio.";
        },
        
        validarUsuario() {
            this.errores.USUARIO = this.perfil.USUARIO.trim().length > 0 ? "" : "El usuario es obligatorio.";
        },
        
        soloNumeros() {
            this.perfil.TELEFONO = this.perfil.TELEFONO.replace(/\D/g, '').slice(0, 10);
        },
        
        validarTelefono() {
            if (this.perfil.TELEFONO && this.perfil.TELEFONO.length > 0) {
                this.errores.TELEFONO = this.perfil.TELEFONO.length === 10 ? "" : "Teléfono debe tener 10 dígitos.";
            } else {
                this.errores.TELEFONO = "";
            }
        },
        
        async actualizarPerfil() {
            this.validarNombre();
            this.validarUsuario();
            this.validarTelefono();
            
            if (!this.formularioValido) {
                Swal.fire('Error', 'Revisa los campos obligatorios.', 'error');
                return;
            }
            
            try {
                Swal.fire({
                    title: 'Guardando...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                const response = await axios.post(
                    `${global_apiserver}/public/caler/editar-perfil/`,
                    {
                        nombre: this.perfil.NOMBRE.trim(),
                        apellidos: this.perfil.APELLIDOS.trim(),
                        usuario: this.perfil.USUARIO.trim(),
                        telefono: this.perfil.TELEFONO || "",
                        empresa: this.perfil.EMPRESA.trim() || ""
                    },
                    {
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        withCredentials: true
                    }
                );
                
                const data = response.data;
                
                if (data.response === 'success') {
                    Object.assign(userData, {
                        NOMBRE: this.perfil.NOMBRE.trim(),
                        APELLIDOS: this.perfil.APELLIDOS.trim(),
                        USUARIO: this.perfil.USUARIO.trim(),
                        EMAIL: this.perfil.EMAIL,
                        TELEFONO: this.perfil.TELEFONO || '',
                        EMPRESA: this.perfil.EMPRESA.trim() || ''
                    });
                    
                    this.perfil = { ...userData };
                    
                    const evento = new CustomEvent('userDataUpdated', {
                        detail: { userData: { ...userData }, source: 'perfil' }
                    });
                    window.dispatchEvent(evento);
                    
                    this.actualizarSesionServidor();

                    Swal.fire({
                        icon: 'success',
                        title: 'Perfil actualizado',
                        text: 'Tus datos han sido guardados correctamente',
                        showConfirmButton: true,
                    });
                } else {
                    Swal.fire('Error', data.message || 'No se pudo actualizar el perfil.', 'error');
                }
                
            } catch (error) {
                let errorMessage = 'Error al conectar con el servidor.';
                if (error.response && error.response.data && error.response.data.message) {
                    errorMessage = error.response.data.message;
                }
                
                Swal.fire('Error', errorMessage, 'error');
            }
        },
        
        async actualizarSesionServidor() {
            try {
                await axios.post(`${global_apiserver}/public/caler/refrescar-sesion/`, {}, 
                    { withCredentials: true });
                this.actualizarHeaderDinamicamente();
            } catch (error) {
                // Error silencioso en actualización de sesión
            }
        },
        
        actualizarHeaderDinamicamente() {
            try {
                const primerNombre = this.perfil.NOMBRE.trim();
                const primeraInicial = primerNombre.charAt(0).toUpperCase();
                
                const userToggle = document.getElementById('kt_quick_user_toggle');
                if (userToggle) {
                    const nameSpan = userToggle.querySelector('span.text-white.font-weight-bolder');
                    if (nameSpan) nameSpan.textContent = primerNombre;
                }
                
                const avatarLabel = document.querySelector('#kt_quick_user_toggle .symbol-label.font-size-h5');
                if (avatarLabel) {
                    avatarLabel.textContent = primeraInicial;
                }
                
                window.dispatchEvent(new CustomEvent('headerUserUpdated', {
                    detail: {
                        nombre: primerNombre,
                        inicial: primeraInicial,
                        perfil: this.perfil
                    }
                }));
                
            } catch (error) {
                // Error silencioso en actualización de header
            }
        },
        
        async cargarPerfil() {
            try {
                this.cargando = true;
                
                const response = await axios.get(
                    `${global_apiserver}/public/caler/obtener-perfil/`,
                    { withCredentials: true }
                );
                
                const data = response.data;
                
                if (data.response === 'success' && data.data) {
                    this.perfil = {
                        NOMBRE: data.data.NOMBRE || '',
                        APELLIDOS: data.data.APELLIDOS || '',
                        USUARIO: data.data.USUARIO || '',
                        EMAIL: data.data.EMAIL || '',
                        TELEFONO: data.data.TELEFONO || '',
                        EMPRESA: data.data.EMPRESA || ''
                    };
                    
                    Object.assign(userData, this.perfil);
                    
                    if (this.perfil.NOMBRE) this.validarNombre();
                    if (this.perfil.USUARIO) this.validarUsuario();
                    if (this.perfil.TELEFONO) this.validarTelefono();
                    
                } else {
                    Swal.fire('Error', data.message || 'No se pudo cargar el perfil.', 'error');
                }
                
            } catch (error) {
                Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
            } finally {
                this.cargando = false;
            }
        }
    },
    
    mounted() {
        this.cargarPerfil();
    }
});