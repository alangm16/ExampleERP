axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        busqueda: '',
    },
    mounted: function() {
        this.init();
    },
    methods: {
        init: function() {
            console.log("ok VUE");
        },
        validarEmail: function(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },
        enviar_mensaje: function(e) {
            console.log("hola alberto");
            e.preventDefault();        
            var params = "?";
            // Obtener valores de los campos
            const nombre = this.$refs.contactName.value;
            const telefono = this.$refs.contactPhone.value;
            const email = this.$refs.contactEmail.value;
            const mensaje = this.$refs.contactMessage.value;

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
            if (!mensaje) {
                errorMessage += "El campo 'Comentarios' es obligatorio.\n";
            }

            // Si hay errores, mostrar mensaje y no enviar
            if (errorMessage) {
                alert(errorMessage);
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
                    global_apiserver + "/public/website/sendmail/" + params
                )
                .then(response => {
                    console.log(response);
                    if (response.data.response == "ok") {
                        Swal.fire({
                            title: '¡Gracias por contactarnos!',
                            text: 'Nos pondremos en contacto lo más pronto posible',
                            icon: 'success',
                            confirmButtonText: 'Continuar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.location.reload(true);
                            }
                        });
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        }
    }
});