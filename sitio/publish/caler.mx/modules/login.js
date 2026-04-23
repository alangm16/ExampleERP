axios.defaults.withCredentials = true;
// Verificar que global_apiserver esté definido
if (typeof global_apiserver === 'undefined') {
    console.error('global_apiserver no está definido. Verificando si apiserver.js se cargó correctamente...');
    // Intentar definir una URL por defecto
    var global_apiserver = 'https://dev.clevertechnology.com.mx/dev/jaimeel/clevercloud/api';
}
axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['sesion'] = global_sesion;
new Vue({
    el: '#login-vue-app',
    data: {
        auth: { email: '', password: '' },
        input_errors: { email: '', password: '' },
        visible_password: false,
        loading: false,
        server_error: ''
    },
    watch: {
        "auth.email": function(newValue){
            if(newValue && !newValue.match(/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)){
                this.input_errors.email = "El correo electrónico no es válido";
            } else {
                this.input_errors.email = "";
            }
        }
    },

    methods: {
        toggleVisiblePassword() {
            this.visible_password = !this.visible_password;
        },

        async login() {
            this.input_errors.email = "";
            this.input_errors.password = "";
            this.server_error = "";

            if (!this.auth.email) {
                this.input_errors.email = "El correo electrónico es obligatorio";
            }
            if (!this.auth.password) {
                this.input_errors.password = "La contraseña es obligatoria";
            }
            if (this.input_errors.email || this.input_errors.password) return;

            this.loading = true;
            try {
                const form = new FormData();
                form.append("email", this.auth.email);
                form.append("password", this.auth.password);
                
                const response = await axios.post(`${global_apiserver}/public/caler/login_password/`, form, { withCredentials: true } );

                this.loading = false;
                if (response.data.response === "success") {
                    Swal.fire({
                        title: "¡Sesión iniciada!",
                        text: "Sesión iniciada correctamente.",
                        icon: "success",
                        confirmButtonText: "Ok"
                    }).then(() => {
                        window.location.href = "./inicio"; 
                    });
                } else {
                    Swal.fire({
                        title: "¡Error!",
                        text: response.data.message || "No se pudo iniciar sesión.",
                        icon: "error",
                        confirmButtonText: "Ok"
                    });
                }
            } catch (error) {
                this.loading = false;
                Swal.fire({
                    title: "¡Error!",
                    text: "Ocurrió un error al conectar con el servidor.",
                    icon: "error",
                    confirmButtonText: "Ok"
                });
            }
        }
    }
});