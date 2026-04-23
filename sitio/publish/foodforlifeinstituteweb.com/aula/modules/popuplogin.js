axios.defaults.headers.common['token'] = global_token; // for all requests

var appPopupLogin = new Vue(
{
    el: "#vue-login",
    data:
    {
        email: "",
        pass: "",
        loginInfo: "",
        //
        nombre: "",
        apellido: "",
        telefono: "",
        fecha_nac: "",
        passRegistro: "",
        repeatPassRegistro: "",
        registerInfo: "",
        validaciones: []
    },
    watch:
    {
        passRegistro:
        {
            handler(_newValue, _oldValue)
            {
                this.validarPass();
            }
        }
    },

    mounted: function() {},

    methods:
    {
        login: function()
        {
            this.loginInfo = "";
            axios.get(`${global_apiserver}/public/usuarios/login/usuarios/publicos/?email=${this.email}&pass=${this.pass}`)
                .then(response =>
                {
                    console.log(response);
                    if(response.data.response == "success")
                    {
                        document.querySelector("#login").submit();
                    }
                    else
                    {
                        this.loginInfo = response.data.message;
                    }
                })
                .catch(error =>
                {
                    console.log(error);
                });
        },

        register: async function()
        {
            this.registerInfo = "";
            //valida campos vacíos
            if(this.nombre.trim() === "" || this.email.trim() === "" ||
                this.telefono.trim() === "" || this.apellido.trim() === "" ||
                this.fecha_nac.trim() === "" || this.passRegistro.trim() === "")
            {
                this.registerInfo = "Por favor, llena todos los campos.";
                return;
            }
            let responseEmail = await axios.get(`${global_apiserver}/public/webinars/usuario_validar/?email=${this.email}`);
            //email ocupado, informa y regresa
            if(responseEmail.data.validacion == true)
            {
                this.registerInfo = "Este email ya fue usado. Por favor, intenta con otro.";
                return;
            }
            let postData = {
                NOMBRE: this.nombre.trim(),
                EMAIL: this.email.trim(),
                TELEFONO: this.telefono.trim(),
                APELLIDOS: this.apellido.trim(),
                FECHA_NACIMIENTO: this.fecha_nac.trim(),
                PASSWORD: this.passRegistro.trim(),
            }
            axios.post(`${global_apiserver}/public/webinars/cliente/`, postData)
                .then(response =>
                {
                    console.log(response);
                    if(response.data.response == "success")
                    {
                        Swal.fire(
                            {
                                title: "¡Excelente!",
                                text: "Se ha registrado tu usuario.",
                                icon: "success",
                            })
                            .then(() =>
                            {
                                this.togglePopup();
                            });
                    }
                    else
                    {
                        this.registerInfo = response.data.message;
                    }
                })
                .catch(error =>
                {
                    console.log(error);
                });
        },

        cerrarPopup: function()
        {
            if(popup == "login")
            {
                document.querySelector("#overlay").classList.remove('active');
                document.querySelector("#popup").classList.remove('active');
            }
            else
            {
                document.querySelector("#overlay-registro").classList.remove('active');
                document.querySelector("#popup-registro").classList.remove('active');
            }
        },

        togglePopup: function()
        {
            if(popup == "login")
            {
                document.querySelector("#overlay").classList.remove('active');
                document.querySelector("#popup").classList.remove('active');
                document.querySelector("#overlay-registro").classList.add('active');
                document.querySelector("#popup-registro").classList.add('active');
                popup = "registro";
            }
            else
            {
                document.querySelector("#overlay-registro").classList.remove('active');
                document.querySelector("#popup-registro").classList.remove('active');
                document.querySelector("#overlay").classList.add('active');
                document.querySelector("#popup").classList.add('active');
                popup = "login";
            }
        },

        validarPass: function()
        {
            this.validaciones.splice(0, this.validaciones.length);
            //valida longitud
            if(this.passRegistro.length < 8)
            {
                this.validaciones.push("Al menos 8 letras de longitud");
            }
            //valida mayúscula
            if(this.passRegistro.match(/[A-Z]/) == null)
            {
                this.validaciones.push("Al menos una letra mayúscula");
            }
            //valida número
            if(this.passRegistro.match(/\d/) == null)
            {
                this.validaciones.push("Al menos un número");
            }
        }
    }
})
