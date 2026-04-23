axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        busqueda: '',
        limite: 0,
        global_repo: ''
    },
    mounted: function() {

        let th = this;
        th.global_repo = global_reposerver;

        this.init();
        this.getInscritosWebinar();
    },
    methods: {
        init: function() {
            console.log("ok VUE");
        },
        validarEmail: function(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },
        getInscritosWebinar: async function(){
            let response = await axios.get(global_apiserver + '/public/website/get_limit_webinar/');            
            this.limite = parseInt(response.data.data[0][0]);     
            this.limite = 150-parseInt(this.limite);     
        },
        enviar_mensaje: function(e) {            
                
            Swal.fire({
                title: 'Cargando...',
                text: 'Por favor espera mientras procesamos tu solicitud.',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();  // Mostrar spinner de carga
                }
            });

            if(this.limite == 0 || this.limite == '0'){
                Swal.fire({
                    title: '¡Límite de registros!',
                    text: 'Ya no se permiten registros a este webinar.',
                    icon: 'warning',
                    confirmButtonText: 'Continuar',
                    allowOutsideClick: false,
                    customClass: {
                        confirmButton: 'custom-button'  // Clase personalizada
                    }
                })
                return;
            }
            console.log("hola alberto");
            e.preventDefault();        
            var params = "?";
            // Obtener valores de los campos
            const nombre = this.$refs.contactName.value;
            const telefono = this.$refs.contactPhone.value;
            const email = this.$refs.contactEmail.value;
            const validacion = this.$refs.tyc.checked;
            console.log(validacion);
            const mensaje = "";

            // Variables para mensajes de error
            let errorMessage = "";

            // Validar cada campo
            if (!nombre) {
                errorMessage += "El campo 'Nombre' es obligatorio.\n";
            }
            if (!telefono) {
                errorMessage += "El campo 'Teléfono' es obligatorio.\n";
            }
            if (!email) {
                errorMessage += "El campo 'Correo electrónico' es obligatorio.\n";
            } else if (!this.validarEmail(email)) {
                errorMessage += "El formato del correo electrónico no es válido.\n";
            }
            if (!validacion) {
                errorMessage += "Debe de aceptar los términos y condiciones.\n";
            }
            if (errorMessage) {
                alert(errorMessage);
                Swal.close();
                return;
            }

            params += "&nombre=" + nombre;
            params += "&apellidos=";
            params += "&celular=" + telefono;
            params += "&correo=" + email;
            params += "&mensaje=" + mensaje;

            console.log(params);
            axios
            .get(
                global_apiserver + "/public/website/sendmail_webinars/" + params
            )
            .then(response => {
                console.log(response);
                if (response.data.response == "ok") {
                    window.location.href = "./gracias-por-registrarte";
                }
            })
            .catch(error => {
                console.log(error);
            })
            
            
        }
    }
});