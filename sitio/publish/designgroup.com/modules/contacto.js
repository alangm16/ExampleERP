axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        message: 'Hola Vue!',
        busqueda: '',
    },
    mounted: function()
    {
        this.init();
    },
    methods:
    {
        init: function()
        {
            console.log("ok VUE");
        },
        validarEmail: function(email)
        {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },
        enviar_mensaje: async function(e)
        {
            e.preventDefault();
            var params = "?";

            const nombre = this.$refs.contactName.value;
            const telefono = this.$refs.contactPhone.value;
            const email = this.$refs.contactEmail.value;
            const mensaje = this.$refs.contactMessage.value;

            let errorMessage = "";

            if(!nombre)
            {
                errorMessage += "El campo 'Nombre' es obligatorio.\n";
            }
            if(!telefono)
            {
                errorMessage += "El campo 'Teléfono' es obligatorio.\n";
            }
            if(!email)
            {
                errorMessage += "El campo 'Correo electrónico' es obligatorio.\n";
            }
            else if(!this.validarEmail(email))
            {
                errorMessage += "El formato del correo electrónico no es válido.\n";
            }
            if(!mensaje)
            {
                errorMessage += "El campo 'Comentarios' es obligatorio.\n";
            }

            if(errorMessage)
            {
                Swal.fire(
                {
                    title: '¡Error!',
                    text: errorMessage,
                    icon: 'error',
                    confirmButtonText: 'Continuar'
                });
                return;
            }

            params += "&nombre=" + nombre;
            params += "&apellidos=";
            params += "&celular=" + telefono;
            params += "&correo=" + email;
            params += "&mensaje=" + mensaje;

            respuesta = await axios.get(global_apiserver + "/public/website/sendmail/" + params);

            if(respuesta.data.response == "ok")
            {
                Swal.fire(
                {
                    title: '¡Gracias por contactarnos!',
                    text: 'Nos pondremos en contacto lo más pronto posible',
                    icon: 'success',
                    confirmButtonText: 'Continuar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        document.location.reload(true);
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    title: '¡Error!',
                    text: 'Ocurrió un error al enviar el mensaje',
                    icon: 'error',
                    confirmButtonText: 'Continuar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        document.location.reload(true);
                    }
                });
            }
        }
    }
});