axios.defaults.headers.common['token'] = global_token;

var appModalRegistro = new Vue(
{
    el: '#vue-course',
    data:
    {
        correo: '',
        link_token: '',
        email_instancia: '',
        id_template: '',
        titulo: ''
    },

    mounted: async function()
    {
        let th = this;
        await this.formularioRegistro();
    },

    methods:
    {
        formularioRegistro: async function()
        {
            // const btnRegistro = document.querySelector("#btnRegistro")
            // const btnRegistroMobile = document.querySelector("#btnRegistroMobile")
            const btnSesion = document.querySelector("#btnSesion")
            const btnSesionMobile = document.querySelector("#btnSesionMobile")
            const btncerrar = document.querySelector("#btncerrar")
            const btncerrar2 = document.querySelector("#btncerrar2")
            const btncerrar3 = document.querySelector("#btncerrar3")
            const btncerrar4 = document.querySelector("#btncerrar4")
            const modal = document.querySelector("#modal")
            const modal2 = document.querySelector("#modal2")
            const modal3 = document.querySelector("#modal3")
            const modal4 = document.querySelector("#modal4")
            btnSesion.addEventListener("click", () =>
            {
                modal.showModal();
            })
            // btnRegistro.addEventListener("click",()=>{modal2.showModal();})
            btnSesionMobile.addEventListener("click", () =>
            {
                modal3.showModal();
            })
            // btnRegistroMobile.addEventListener("click",()=>{modal4.showModal();})
            btncerrar.addEventListener("click", () =>
            {
                modal.close();
            })
            btncerrar2.addEventListener("click", () =>
            {
                modal2.close();
            })
            btncerrar3.addEventListener("click", () =>
            {
                modal3.close();
            })
            btncerrar4.addEventListener("click", () =>
            {
                modal4.close();
            })
        },

        verificar: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/usuarios/get/usuario/?email=` + this.correo);
            console.log(response.data.response);
            try
            {
                if(response.data.response == "success")
                {
                    this.link_token = response.data.data.LINK_TOKEN;
                    this.email_instancia = response.data.data.EMAIL_INSTANCIA;
                    this.id_template = response.data.data.ID_TEMPLATE_MAILJET;
                    this.titulo = response.data.data.TITULO;
                    console.log(this.titulo);
                    this.enviar();
                }
                else
                {
                    Swal.fire("Atención!", "Correo no registrado", "error").then(result =>
                    {
                        window.location = "./correo-contraseña";
                    });
                }
            }
            catch (error)
            {
                console.log(error);
            }
        },

        enviar: async function()
        {
            const response = await axios.get(global_apiserver + "/public/usuarios/recuperapass/usuarios/publicos/?email=" + this.correo + "&link=" + this.link_token + "&titulo=" + this.titulo + "&template=" + this.id_template + "&einstancia=" + this.email_instancia);
            try
            {
                if(response.data.response == "success")
                {
                    Swal.fire(
                    {
                        title: "¡Excelente!",
                        text: "Se te ha enviado un correo para recuperar tu contraseña",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result =>
                    {
                        if(result.isConfirmed)
                        {
                            window.location = "./inicio";
                        }
                        else
                        {}
                    })
                }
                else
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Error al generar petición: " + response,
                        icon: "error",
                        comfirmButtonText: "Ok"
                    }).then(result =>
                    {
                        if(result.isConfirmed)
                        {
                            window.location = "./inicio";
                        }
                        else
                        {}
                    })
                }
            }
            catch (error)
            {
                Swal.fire(
                {
                    title: "Error",
                    text: "Error al generar petición: " + error,
                    icon: "error",
                    comfirmButtonText: "Ok"
                }).then(result =>
                {
                    if(result.isConfirmed)
                    {
                        window.location = "./correo-contraseña";
                    }
                    else
                    {}
                })
            }
        }
    }
});
