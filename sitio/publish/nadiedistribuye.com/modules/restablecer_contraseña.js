axios.defaults.headers.common['token'] = global_token; // for all requests

var appSearch = new Vue(
{
    el: "#vue-content",
    data:
    {
        nombre_usuario: "",
        cliente: [],
        password: "",
        password2: "",
        id_usuario: "",
        password_visible1: false,
        password_visible2: false,
    },
    mounted: async function()
    {
        await this.get_detalles_usuario();
    },
    methods:
    {
        get_detalles_usuario: async function()
        {
            let response = await axios.get(global_apiserver + "/public/usuarios/get/usuario/?email=" + usuario);
            if(response.data.response === "success")
            {
                this.nombre_usuario = response.data.data.NOMBRE;
                this.id_usuario = response.data.data.ID;
                this.cliente = response.data.data;
            }
        },

        confirmar_cambio: async function()
        {
            if(this.password === this.password2)
            {
                let request_url = global_apiserver + "/public/nodum/update/usuario/password/";

				let data = {
                    ID: this.id_usuario,
                    password: this.password,
                };

                let response = await axios.put(request_url, data);

                if(response.data.response === "success")
                {
                    global_crear_swalfire_sin_accion(
                        response.data.title,
                        response.data.message,
                        response.data.response,
                        "OK"
                    );
                    setTimeout(() =>
                    {
                        Swal.close();
                    }, 3000);
                    window.location.href = "inicio";
                }
                else
                {
                    global_crear_swalfire_sin_accion(
                        response.data.title,
                        response.data.message,
                        response.data.response,
                        "OK"
                    );
                    setTimeout(() =>
                    {
                        Swal.close();
                    }, 5000);
                    this.password = "";
                    this.password2 = "";
                }
            }
            else
            {
                global_crear_swalfire_sin_accion(
                    "¡Error!",
                    "Las contraseñas no coinciden",
                    "error",
                    "OK"
                );
                this.password = "";
                this.password2 = "";
            }
        },

        toggle_password: function(field, visibility_var)
        {
            const input = document.getElementById(field);
            this[visibility_var] = !this[visibility_var];

            if(input.type === "password")
            {
                input.type = "text";
            }
            else
            {
                input.type = "password";
            }
        },
    },
});