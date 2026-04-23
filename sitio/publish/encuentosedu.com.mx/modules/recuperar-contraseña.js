axios.defaults.headers.common['token'] = global_token;
var appModalRegistro = new Vue(
{
    el: '#vue-course',
    data:
    {
        pass: '',
        pass2: '',
        t: token_email,
        validPass: false,
        checkPass: false,
        email_instancia: '',
        id_template: '',
        titulo: '',
        mostrar_password: false,
        mostrar_password_confirm: false,
        icono_password: 'fas fa-eye',
        icono_password_confirm: 'fas fa-eye'
    },
    mounted: async function()
    {
        let th = this;
        await this.formularioRegistro();
        $('#user-password:input[type=password]').keyup(function()
        {
            var pswd = $(this).val();
            //console.log(pswd);
            // valida longitud
            if(pswd.length < 8)
            {
                $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                num = false;
            }
            else
            {
                $('#valida-longitud').removeClass('invalid-feedback').addClass('valid-feedback');
                num = true;
            }
            // valida mayúscula
            if(pswd.match(/[A-Z]/) == null)
            {
                $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                mayus = false;
            }
            else
            {
                $('#valida-mayuscula').removeClass('invalid-feedback').addClass('valid-feedback');
                mayus = true;
            }
            //valida numero
            if(pswd.match(/\d/) == null)
            {
                $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                letras = false;
            }
            else
            {
                $('#valida-numero').removeClass('invalid-feedback').addClass('valid-feedback');
                letras = true;
            }
            //valida passwords
            if(letras && mayus && num)
            {
                appModalRegistro.validPass = true;
            }
            else
            {
                appModalRegistro.validPass = false;
            }
        });
        $('#confirma-password:input[type=password]').keyup(function()
        {
            var pswd = $(this).val();
            var first_pswd = $("#user-password").val();
            if(pswd != first_pswd)
            {
                $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                match = false;
                appModalRegistro.checkPass = false;
            }
            else
            {
                $('#valida-pass').removeClass('invalid-feedback').addClass('valid-feedback');
                match = true;
                appModalRegistro.checkPass = true;
            }
        });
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
        togglePassword(field)
        {
            if(field === 'password')
            {
                this.mostrar_password = !this.mostrar_password;
                this.icono_password = this.mostrar_password ? 'fas fa-eye-slash' : 'fas fa-eye';
            }
            else
            {
                this.mostrar_password_confirm = !this.mostrar_password_confirm;
                this.icono_password_confirm = this.mostrar_password_confirm ? 'fas fa-eye-slash' : 'fas fa-eye';
            }
        },
        reestablecer: async function()
        {
            let send_data = {
                TOKEN: this.t,
                PASSWORD: this.pass
            }
            const response = await axios.put(`${global_apiserver}/public/usuarios/password/usuarios/publico/`, send_data);
            //console.log(response.data.response);
            try
            {
                if(response.data.response == "success")
                {
                    Swal.fire(
                    {
                        title: "Exitoso!",
                        text: "Contraseña cambiada",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result =>
                    {
                        if(result.isConfirmed)
                        {
                            window.location = "./inicio";
                        }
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
                            window.location = "./correo-contraseña";
                        }
                    })
                }
            }
            catch (error)
            {
                console.log(error);
            }
        }
    }
});