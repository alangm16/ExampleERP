axios.defaults.headers.common['token'] = global_token; // for all requests

let registro = new Vue({
    el: '#vue-app-registro',
    data: {
        nombre: '',
        usuario: '',
        email: '',
        password: '',
        password_confirm: '',
        sexo: '',
        fecha_nacimiento: '',
        telefono: '',
        edadCheck: false,
        terminosCheck: false,
        mostrarModalTerminos: false,
        seccionActiva: 'TyC',
        input_errors: {},
        is_visible: {
            password: false,
            password_confirm: false
        }
    },
    computed: {
        fechaMaxima: function() {
            const hoy = new Date();
            const año = hoy.getFullYear();
            const mes = String(hoy.getMonth() + 1).padStart(2, '0');
            const dia = String(hoy.getDate()).padStart(2, '0');
            return `${año}-${mes}-${dia}`;
        }
    },
    watch: {
        usuario: async function(newValue) {
            if (newValue.match(/\s+$/) || (!newValue.match(/^[a-z_A-Z0-9]+$/) && !newValue.match(/^@{1}[a-z_A-Z0-9]+$/))) {
                this.input_errors.usuario = "El nombre de usuario no es válido";
            } else {
                if (newValue.match(/^[a-z_A-Z0-9]+$/)) {
                    this.usuario = `@${newValue}`;
                }
                await this.checkUser(); // Llamada para validar el usuario en tiempo real
            }
        },
        telefono: function(newValue) {
            // Solo permitir números
            this.telefono = newValue.replace(/[^0-9]/g, '');
        }
    },
    methods: {
        validarFormulario: function() {
            // Resetear errores
            this.input_errors = {};

            // Verificar cada campo manualmente
            if (!this.nombre.trim()) {
                this.input_errors.nombre = "El nombre no puede estar en blanco";
            }

            if (!this.email.match(/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/)) {
                this.input_errors.email = "El correo electrónico no es válido";
            }

            if (!this.password.match(/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/)) {
                this.input_errors.password = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número";
            }

            if (this.password !== this.password_confirm) {
                this.input_errors.password_confirm = "Las contraseñas no coinciden";
            }

            // Validar checkbox de Soy mayor de edad
            if (!this.edadCheck) {
                this.input_errors.edadCheck = "Debes confirmar que eres mayor de edad";
            } else {
                // Si marco "Soy mayor de edad", verificar que la fecha de nacimiento coincida
                if (this.fecha_nacimiento) {
                    const fechaNac = new Date(this.fecha_nacimiento);
                    const hoy = new Date();
                    let edad = hoy.getFullYear() - fechaNac.getFullYear();
                    const mesActual = hoy.getMonth() - fechaNac.getMonth();
                    
                    // Ajustar si aun no ha cumplido años este año
                    if (mesActual < 0 || (mesActual === 0 && hoy.getDate() < fechaNac.getDate())) {
                        edad--;
                    }
                    
                    // Si tiene menos de 18 años pero marco "Soy mayor de edad"
                    if (edad < 18) {
                        this.input_errors.edadCheck = "Tu fecha de nacimiento indica que eres menor de edad";
                    }
                }
            }

            if (!this.terminosCheck) {
                this.input_errors.terminosCheck = "Debes aceptar los términos y condiciones para continuar";
            }

            if (!this.usuario.match(/^@{1}[a-z_A-Z0-9]+$/)) {
                this.input_errors.usuario = "El nombre de usuario no es válido";
            }
    
            // Validar sexo
            if (!this.sexo || this.sexo === '') {
                this.input_errors.sexo = "Debes seleccionar tu sexo";
            }
            
            // Validar fecha de nacimiento
            if (!this.fecha_nacimiento || this.fecha_nacimiento === '') {
                this.input_errors.fecha_nacimiento = "La fecha de nacimiento es obligatoria";
            } else {
                // Validar edad mínima (18 años)
                const fechaNac = new Date(this.fecha_nacimiento);
                const hoy = new Date();
                let edad = hoy.getFullYear() - fechaNac.getFullYear();
                const mesActual = hoy.getMonth() - fechaNac.getMonth();
                
                if (mesActual < 0 || (mesActual === 0 && hoy.getDate() < fechaNac.getDate())) {
                    edad--;
                }
                
                if (edad < 18) {
                    this.input_errors.fecha_nacimiento = "Debes ser mayor de edad (18 años) para registrarte";
                }
            }
            
            // Validar teléfono
            if (!this.telefono || this.telefono.trim() === '') {
                this.input_errors.telefono = "El teléfono es obligatorio";
            } else {
                const telefonoLimpio = this.telefono.replace(/\D/g, ''); // Solo números
                
                // Validar longitud mínima
                if (telefonoLimpio.length < 10) {
                    this.input_errors.telefono = "El teléfono debe tener al menos 10 dígitos";
                } 
                // Validar longitud máxima (15 es el máximo internacional)
                else if (telefonoLimpio.length > 15) {
                    this.input_errors.telefono = "El teléfono no puede tener más de 15 dígitos";
                }
                // Validar que no sea todo ceros o números repetidos
                else if (/^(\d)\1+$/.test(telefonoLimpio)) {
                    this.input_errors.telefono = "El teléfono no es válido";
                }
            }

            // Retornar falso si hay errores
            return Object.keys(this.input_errors).length === 0;
        },

        registrar: async function(e) {
            e.preventDefault();

            if (!this.validarFormulario()) {
                // Construir mensaje con los errores especificos
                let erroresHTML = '<ul style="text-align: left; margin: 10px 0; padding-left: 20px; font-size: 14px;">';
                
                // Mostrar hasta los primeros 3 errores
                const errores = Object.values(this.input_errors).slice(0, 3);
                errores.forEach(error => {
                    erroresHTML += `<li style="margin: 5px 0;">${error}</li>`;
                });
                erroresHTML += '</ul>';
                
                // Si hay más de 3 errores, indicarlo
                if (Object.keys(this.input_errors).length > 3) {
                    erroresHTML += '<p style="font-size: 12px; margin-top: 10px; font-style: italic;">...y otros errores</p>';
                }
                
                Swal.fire({
                    title: '<strong>Revisa el formulario</strong>',
                    html: erroresHTML,
                    icon: 'error',
                    toast: true,
                    position: 'top-right',
                    showConfirmButton: false,
                    timer: 6000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-content',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
                
                return;
            }

            try {
                const post_data = {
                    nombre: this.nombre,
                    usuario: this.usuario.replace('@', ''),
                    email: this.email,
                    password: this.password,
                    password_confirm: this.password_confirm,
                    sexo: this.sexo,
                    fecha_nacimiento: this.fecha_nacimiento,
                    telefono: this.telefono
                };

                console.log('Datos a enviar:', post_data);

                let response = await axios.post(`${global_apiserver}/public/blogui/confirmacion_cuenta`, post_data);

                console.log('Respuesta del servidor:', response);

                if (response.data.response === 'success') {
                    Swal.fire({
                        title: '<strong>¡Registro realizado exitosamente!</strong>',
                        html: '<p>Iniciando sesión automáticamente...</p>',
                        icon: 'success',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 2000,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    }).then((result) => {
                        e.target.reset();
                        // Hacer login automático después del registro exitoso
                        this.loginAutomatico(post_data);
                    });
                } else {
                    Swal.fire({
                        title: '<strong>Error en el Registro</strong>',
                        // text: response.data.message || 'Hubo un problema al registrarte. Por favor, intenta nuevamente.',
                        html: `<p>${response.data.message || 'Hubo un problema al registrarte. Por favor, intenta nuevamente.'}</p>`,
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 5000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D', // Fondo coral para error
                        color: '#ffffff' // Texto blanco
                    });
                }
            } catch (err) {
                console.error('Error al realizar la solicitud:', err);
                if (err.response) {
                    Swal.fire({
                        title: '<strong>Error en el Registro</strong>',
                        hmtl: `<p>Error del servidor: ${err.response.data.message || 'Hubo un problema al registrarte. Por favor, intenta nuevamente.'}<p>`,
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 5000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D', // Fondo coral para error
                        color: '#ffffff' // Texto blanco
                    });
                } else {
                    Swal.fire({
                        title: '<strong>Error de Conexión</strong>',
                        html: '<p>No se pudo establecer conexión con el servidor. Verifica tu red e intenta nuevamente.</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 5000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D', // Fondo coral para error
                        color: '#ffffff' // Texto blanco
                    });
                }
            }
        },

        checkUser: async function() {
            const usuario = this.usuario.replace('@', '');
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/validar?u=${usuario}`);
                if (response.data.response === 'error') {
                    this.input_errors.usuario = `El nombre de usuario ingresado ya existe, puedes usar @${response.data.usuario}`;
                } else {
                    this.input_errors.usuario = "";
                }
            } catch (err) {
                console.error('Error al validar el usuario:', err);
                this.input_errors.usuario = "Error al validar el usuario, intenta nuevamente.";
            }
            this.$forceUpdate();
        },

        toggleVisiblePassword: function(id) {
            if (id === "password") {
                this.is_visible.password = !this.is_visible.password;
            } else if (id === "password_confirm") {
                this.is_visible.password_confirm = !this.is_visible.password_confirm;
            }
        },
        handlerGoogle: async function(data){
            try {
                // Usar la misma API que tu login normal
                const url = `${global_apiserver}/public/blogui/usuarios/google`;
                const res = await axios.post(url, {code:data.code});
                
                if(res.data.response === 'success'){
                    const usuario = res.data.data;
                    
                    // Crear sesión usando tu sistema PHP existente (igual que el login)
                    await this.crearSesionGoogle(usuario);
                }else{
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: `<p>${res.data.message || 'Error en la autenticación con Google'}</p>`,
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
                console.error('Error en handlerGoogle:', error);
                Swal.fire({
                    title: '<strong>Error de conexión</strong>',
                    html: '<p>No se pudo completar la autenticación con Google. Intenta nuevamente.</p>',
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

        // Nuevo método para crear sesión usando tu sistema PHP (igual que en login.js)
        crearSesionGoogle: async function(usuario) {
            try {
                // Crear un formulario temporal para enviar al login.php
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = './login';
                form.style.display = 'none';
                
                // Agregar campos necesarios para el login
                const emailField = document.createElement('input');
                emailField.type = 'hidden';
                emailField.name = 'email';
                emailField.value = usuario.EMAIL;
                
                const sessionField = document.createElement('input');
                sessionField.type = 'hidden';
                sessionField.name = 'sessionPersist';
                sessionField.value = '0'; // Por defecto no recordar sesión en registro
                
                // Campo especial para identificar que es login de Google
                const googleField = document.createElement('input');
                googleField.type = 'hidden';
                googleField.name = 'googleLogin';
                googleField.value = '1';
                
                // Campo para los datos del usuario de Google
                const userDataField = document.createElement('input');
                userDataField.type = 'hidden';
                userDataField.name = 'googleUserData';
                userDataField.value = JSON.stringify(usuario);
                
                form.appendChild(emailField);
                form.appendChild(sessionField);
                form.appendChild(googleField);
                form.appendChild(userDataField);
                
                document.body.appendChild(form);
                form.submit();
                
            } catch (error) {
                console.error('Error creando sesión:', error);
                // En caso de error, usar replaceToCategories como fallback
                await replaceToCategories({user: usuario, to: globalThis.page_to});
            }
        },
        // Método para hacer login automático después del registro
        loginAutomatico: async function(datosRegistro) {
            try {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = './login';
                form.style.display = 'none';

                const emailInput = document.createElement('input');
                emailInput.type = 'hidden';
                emailInput.name = 'email';
                emailInput.value = datosRegistro.email;

                const passwordInput = document.createElement('input');
                passwordInput.type = 'hidden';
                passwordInput.name = 'password';
                passwordInput.value = this.password;

                const sessionPersistInput = document.createElement('input');
                sessionPersistInput.type = 'hidden';
                sessionPersistInput.name = 'sessionPersist';
                sessionPersistInput.value = '1';

                form.appendChild(emailInput);
                form.appendChild(passwordInput);
                form.appendChild(sessionPersistInput);
                document.body.appendChild(form);
                form.submit();
            } catch (error) {
                console.error('Error en login automático:', error);
                window.location.href = './login';
            }
        },

        handleGoogleButton: function(e){
            e.preventDefault()
            this.client.requestCode(); 
        },

        mostrarTerminos: function(e) {
            e.preventDefault();
            this.seccionActiva = 'TyC';
            this.mostrarModalTerminos = true;
        },

        cerrarModalTerminos: function() {
            this.mostrarModalTerminos = false;
        },

        aceptarTerminos: function() {
            this.terminosCheck = true;
            this.mostrarModalTerminos = false;
            this.input_errors.terminosCheck = "";
        }
    },
    mounted() {
        this.client = google.accounts.oauth2.initCodeClient({
            client_id: "174317571218-mpkgu7bbciieo7a0arood8mvihf9fm90.apps.googleusercontent.com",
            scope: "openid email profile",
            ux_mode: "popup",
            redirect_uri: "postmessage",  // Usar postmessage en lugar de una URL
            callback: this.handlerGoogle
        });
    }
});
