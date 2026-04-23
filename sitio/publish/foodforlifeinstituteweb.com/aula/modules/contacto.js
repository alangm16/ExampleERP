axios.defaults.headers.common['token'] = global_token; // for all requests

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
        this.init(); //init will execute at pageload
    },

    methods:
    {
        init: function()
        {
            console.log("ok VUE");
        },

        enviar_mensaje: function()
        {
            var params = "?";
            if($("#txtNombre").val() == "")
            {
                return;
            }
            if($("#txtEmail").val() == "")
            {
                return;
            }
            if($("#txtMensaje").val() == "")
            {
                return;
            }
            params = params + "nombre=" + $("#txtNombre").val();
            params = params + "&apellidos=" + $("#txtApellidos").val();
            params = params + "&celular=" + $("#txtNumero").val();
            params = params + "&correo=" + $("#txtEmail").val();
            params = params + "&mensaje=" + $("#txtMensaje").val().replace(/\n/g, "<br/>");
            axios.get(global_apiserver + "/public/website/sendmail/" + params)
                .then(response =>
                {
                    console.log(response.data.data);
                    if(response.data.response == "ok")
                    {
                        Swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success');
                        $("#txtNombre").val("");
                        $("#txtApellidos").val("");
                        $("#txtNumero").val("");
                        $("#txtEmail").val("");
                        $("#txtMensaje").val("");
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                })
        },
    },
})
