// Verificar que global_apiserver esté definido
if (typeof global_apiserver === 'undefined') {
    console.error('global_apiserver no está definido. Verificando si apiserver.js se cargó correctamente...');
    var global_apiserver = 'https://dev.clevertechnology.com.mx/dev/jaimeel/clevercloud/api';
}
axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['sesion'] = global_sesion;
new Vue({
    el: '#registro-vue-app',
    data: {
        form: {
            nombre: '',
            apellidos: '',
            usuario: '',
            email: '',
            telefono: '',
            password: ''
        },
        errores: {
            nombre: '',
            usuario: '',
            email: '',
            password: ''
        },
        ver_password: false,
        cargando: false,
        server_error: '',
        exito: ''
    },
    watch: {
        "form.email": function(val){
            if (val && !val.match(/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)) {
                this.errores.email = "El correo electrónico no es válido";
            } else {
                this.errores.email = "";
            }
        }
    },
    methods: {
        validarCampos() {
            this.errores = {nombre:'', apellidos:'', usuario:'', email:'', password:''};
            let ok = true;
            if (!this.form.nombre) {
                this.errores.nombre = "El nombre es obligatorio";
                ok = false;
            }
            if (!this.form.apellidos) {
                this.errores.apellidos = "Los apellidos son obligatorios";
                ok = false;
            }
            if (!this.form.usuario) {
                this.errores.usuario = "El usuario es obligatorio";
                ok = false;
            }
            if (!this.form.email) {
                this.errores.email = "El correo electrónico es obligatorio";
                ok = false;
            }
            if (!this.form.telefono) {
                this.errores.telefono = "El teléfono es obligatorio";
                ok = false;
            } else if (!/^\d{10}$/.test(this.form.telefono)) {
                this.errores.telefono = "El teléfono debe tener exactamente 10 dígitos";
                ok = false;
            }
            const password = this.form.password;
            if (!password) {
                this.errores.password = "La contraseña es obligatoria";
                ok = false;
            } else if (
                password.length < 8 ||
                !/[a-z]/.test(password) ||
                !/[A-Z]/.test(password) ||
                !/[0-9]/.test(password)
            ) {
                this.errores.password = "La contraseña debe tener al menos 8 caracteres, una minúscula, una mayúscula y un número";
                ok = false;
            }
            return ok;
        },
        async verificarLead() {
            if (!this.form.email) return;

            try {
                const resp = await axios.get(`${global_apiserver}/public/caler/verificar_lead/`, {
                params: { email: this.form.email }
                });

                const mensaje = resp.data.message?.toLowerCase() || '';

                // Caso 1: cuenta completa (usuario + lead)
                if (mensaje.includes('cuenta ya registrada')) {
                Swal.fire({
                    icon: "error",
                    title: "Cuenta existente",
                    text: "Cuenta ya registrada, ingrese un nuevo correo.",
                    confirmButtonText: "Ok"
                });
                this.form.email = '';
                this.lead_existente = false;
                return;
                }

                // Caso 2: ya tiene usuario
                if (mensaje.includes('ya tiene una cuenta')) {
                Swal.fire({
                    icon: "warning",
                    title: "Cuenta ya registrada",
                    text: "Este correo ya tiene una cuenta activa. Por favor, inicia sesión.",
                    confirmButtonText: "Ir al login"
                }).then(() => {
                    window.location.href = "./login";
                });
                this.lead_existente = false;
                return;
                }

                // Caso 3: lead existente (sin usuario)
                if (mensaje.includes('lead existente')) {
                Swal.fire({
                    icon: "info",
                    title: "Correo pre-registrado",
                    text: "Este correo fue registrado por un administrador. Completa los datos faltantes para finalizar tu registro.",
                    confirmButtonText: "Continuar"
                });

                const lead = resp.data.data || {};
                if (lead.NOMBRE) this.form.nombre = lead.NOMBRE;
                if (lead.TELEFONO) this.form.telefono = lead.TELEFONO;
                if (lead.EMPRESA) this.form.empresa = lead.EMPRESA;

                this.lead_existente = true;
                return;
                }

                // Caso 4: correo nuevo
                this.lead_existente = false;

            } catch (e) {
                console.error("Error verificando correo o lead:", e);
            }
        },

        async registrar() {
            this.server_error = '';
            this.exito = '';
            if (!this.validarCampos()) return;

            this.cargando = true;
            try {
                const formData = new FormData();
                for (let campo in this.form) {
                    formData.append(campo, this.form[campo]);
                }
                const resp = await axios.post(`${global_apiserver}/public/caler/registrarse/`, formData);
                this.cargando = false;
                if (resp.data.response === "success") {
                    Swal.fire({
                        title: "¡Registro exitoso!",
                        text: "Tu cuenta fue creada correctamente. Ahora puedes iniciar sesión.",
                        icon: "success",
                        confirmButtonText: "Ok"
                    }).then(() => {
                        window.location.href = "./login";
                    });
                } else {
                    Swal.fire({
                        title: "¡Error!",
                        text: resp.data.message || "No se pudo completar el registro.",
                        icon: "error",
                        confirmButtonText: "Ok"
                    });
                }
            } catch (e) {
                this.cargando = false;
                Swal.fire({
                    title: "¡Error!",
                    text: "Error de conexión. Intenta más tarde.",
                    icon: "error",
                    confirmButtonText: "Ok"
                });
            }
        }
    }
});
