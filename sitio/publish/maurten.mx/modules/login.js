axios.defaults.headers.common['token'] = global_token;

var appLogin = new Vue(
{
    el: '#vue-login',
    data:
    {
        mostrar_password: false,
        mostrar_reset_password: false,
        email_reset: '',
        mensaje_reset: '',
        mensaje_reset_tipo: '',
        enviando_reset: false
    },
    methods:
    {
        volver_login: function()
        {
            this.mostrar_reset_password = false;
            this.email_reset = '';
            this.mensaje_reset = '';
            this.mensaje_reset_tipo = '';
        },

        recuperar_password: async function()
        {
            if(!this.email_reset || this.email_reset.trim() === '')
            {
                this.mensaje_reset = 'Por favor ingresa tu correo electrónico';
                this.mensaje_reset_tipo = 'error';
                return;
            }

            this.enviando_reset = true;
            this.mensaje_reset = '';
            this.mensaje_reset_tipo = '';

            let response = await axios.get(global_apiserver + '/public/usuarios/recuperar/password/usuario/?email=' + encodeURIComponent(this.email_reset));

            if(response.data.response == "success")
            {
                this.mensaje_reset = 'Se ha enviado un correo electrónico con las instrucciones para recuperar tu contraseña';
                this.mensaje_reset_tipo = 'success';
                global_crear_swalfire_sin_accion(response.data.title || "Correo enviado correctamente", response.data.message || "Se ha enviado un correo electrónico con las instrucciones para recuperar tu contraseña", response.data.response || "success", "Entendido");
                setTimeout(() => {
                    this.volver_login();
                }, 3000);
            }
            else
            {
                this.mensaje_reset = response.data.message || 'No se pudo enviar el correo. Verifica tu correo electrónico';
                this.mensaje_reset_tipo = 'error';
                toastr.error(this.mensaje_reset);
            }

            this.enviando_reset = false;
        }
    }
});

