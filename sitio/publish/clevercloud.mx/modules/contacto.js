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
        enviar_mensaje: function(e) {
            e.preventDefault();
            var params = "?";
            if ($("#servicios").val() == "") {
                return;
            }
            if ($("#tipoEmpresas").val() == "") {
                return;
            }
            if ($("#presupuesto").val() == "") {
                return;
            }
            if ($("#txtNombre").val() == "") {
                return;
            }
            if ($("#txtEmail").val() == "") {
                return;
            }
            if ($("#txtMensaje").val() == "") {
                return;
            }

            params += "&nombre=" + $("#txtNombre").val();
            params += "&apellidos=";
            params += "&celular=" + $("#txtTelefono").val();
            params += "&correo=" + $("#txtEmail").val();
            params += "&mensaje=" + $("#txtMensaje").val().replace(/\n/g, "<br/>") + "<br/>Servicios: " + $("#servicios").val() + "<br/>Tipo de Empresa: " + $("#tipoEmpresas").val() + "<br/>Presupuesto: " + $("#presupuesto").val();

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