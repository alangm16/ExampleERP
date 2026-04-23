axios.defaults.headers.common['token'] = "5a04e4a8893ad0d82834a3561074f6f3959"; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
// axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-content',
    data:
    {
        nombre_usuario: "",
        cliente: [],
        password: "",
        password2: "",
        id_usuario: "",
        showPassword: false,
        showPassword2: false
    },
    mounted: function()
    {
        this.get_detalles_usuario();
    },
    computed:
    {
        hasUppercase()
        {
            return /[A-Z]/.test(this.password);
        },
        hasLowercase()
        {
            return /[a-z]/.test(this.password);
        },
        hasNumber()
        {
            return /[0-9]/.test(this.password);
        },
        hasSpecialChar()
        {
            return /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?`~]/.test(this.password);
        },
        isLongEnough()
        {
            return this.password.length >= 8;
        },
        isPasswordValid()
        {
            return this.hasUppercase && this.hasLowercase && this.hasNumber && this.hasSpecialChar && this.isLongEnough && this.password === this.password2;
        }
    },
    methods:
    {
        get_detalles_usuario: async function()
        {
            let response = await axios.get(global_apiserver + '/public/usuarios/get/usuario/?email=' + usuario);
            if(response.data.response == "success")
            {
                this.nombre_usuario = response.data.data.NOMBRE;
                this.id_usuario = response.data.data.ID;
                this.cliente = response.data.data;
                console.log(this.cliente);
            }
            console.log(response.data.data);
        },

        confirmarCambio: async function()
        {
            if(this.password === this.password2)
            {
                console.log("entre");
                try
                {
                    const request_url = new URL(global_apiserver + '/public/nodum/update/usuario/password/');
                    let data = {
                        ID: this.id_usuario,
                        password: this.password
                    };
                    let response = null;
                    response = await axios.put(request_url, data);
                    if(response.data.response == "success")
                    {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                        setTimeout(() =>
                        {
                            Swal.close();
                        }, 3000);
                        window.location.href = 'inicio';
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                        setTimeout(() =>
                        {
                            Swal.close();
                        }, 1500);
                    }
                }
                catch (error)
                {
                    global_crear_swalfire_sin_accion("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
                }
            }
            else
            {
                global_crear_swalfire_sin_accion("¡Error!", "Las contraseñas no coinciden", "error", 'OK');
            }
            this.password = "";
            this.password2 = "";
            console.log(this.password);
        },

        togglePasswordVisibility()
        {
            this.showPassword = !this.showPassword;
        },

        togglePasswordVisibility2()
        {
            this.showPassword2 = !this.showPassword2;
        }
    }
});