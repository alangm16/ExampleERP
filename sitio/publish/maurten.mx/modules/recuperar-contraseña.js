axios.defaults.headers.common['token'] = global_token;

var appResetPassword = new Vue(
{
    el: '#vue-reset-password',
    data:
    {
        pass: "",
        pass2: "",
        token_email: token_email,
        mostrar_password: false,
        mostrar_password2: false
    },
    mounted: function()
    {
        this.init();
    },
    methods:
    {
        init: function()
        {
            var self = this;
            $('#user-password').on('keyup', function()
            {
                var pswd = $(this).val();
                var num = false;
                var mayus = false;
                var letras = false;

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

                if(letras && mayus && num)
                {
                    $('#user-password').removeClass('is-invalid').addClass('is-valid');
                    $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                    $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                    $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                }
                else
                {
                    $('#user-password').removeClass('is-valid').addClass('is-invalid');
                }
            });
            
            $('#confirma-password').on('keyup', function()
            {
                var pswd = $(this).val();
                var first_pswd = $("#user-password").val();
                var match = false;
                var num = false;
                var mayus = false;
                var letras = false;

                if(pswd != first_pswd)
                {
                    $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                    match = false;
                }
                else
                {
                    $('#valida-pass').removeClass('invalid-feedback').addClass('valid-feedback');
                    match = true;
                }

                if(match)
                {
                    $('#confirma-password').removeClass('is-invalid').addClass('is-valid');
                    $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                }
                else
                {
                    $('#confirma-password').removeClass('is-valid').addClass('is-invalid');
                }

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

                if(letras && mayus && num)
                {
                    $('#user-password').removeClass('is-invalid').addClass('is-valid');
                    $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                    $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                    $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                }
                else
                {
                    $('#user-password').removeClass('is-valid').addClass('is-invalid');
                }
            });
        },

        validar_password: function(password)
        {
            if(password.length < 8)
            {
                return "La contraseña debe tener al menos 8 caracteres.";
            }
            if(!password.match(/[A-Z]/))
            {
                return "La contraseña debe contener al menos una letra mayúscula.";
            }
            if(!password.match(/\d/))
            {
                return "La contraseña debe contener al menos un número.";
            }
            return null;
        },

        reestablecer: async function()
        {
            if(!this.pass || this.pass === "")
            {
                global_crear_swalfire_sin_accion("Error", "Por favor ingresa una contraseña.", "warning", "Entendido");
                return;
            }

            let mensaje_error = this.validar_password(this.pass);

            if(mensaje_error)
            {
                global_crear_swalfire_sin_accion("Error", mensaje_error, "warning", "Entendido");
                return;
            }

            if(this.pass !== this.pass2)
            {
                global_crear_swalfire_sin_accion("Las contraseñas no coinciden", "Por favor verifica que ambas contraseñas sean iguales.", "warning", "Entendido");
                return;
            }

            let put_data = {
                TOKEN: this.token_email,
                PASSWORD: this.pass
            };

            let response = await axios.put(global_apiserver + "/public/usuarios/actualizar/password/usuario/", put_data, {
                headers: {
                    'token': token
                }
            }).catch(function(error)
            {
                let error_message = "Error al conectar con el servidor.";
                if(error.response && error.response.data)
                {
                    if(error.response.data.message)
                    {
                        error_message = error.response.data.message;
                    }
                    else if(error.response.data.title)
                    {
                        error_message = error.response.data.title;
                    }
                }
                Swal.fire(
                {
                    title: "Error",
                    text: error_message,
                    icon: "error",
                    confirmButtonText: "Ok"
                });
                return null;
            });

            if(!response)
            {
                return;
            }

            if(response.data && response.data.response === "success")
            {
                Swal.fire(
                {
                    title: "¡Éxito!",
                    text: "Contraseña cambiada correctamente. Serás redirigido al login.",
                    icon: "success",
                    confirmButtonText: "Ok",
                    timer: 2000,
                    timerProgressBar: true
                }).then(function()
                {
                    window.location = "./login";
                });
                setTimeout(function()
                {
                    window.location = "./login";
                }, 2000);
            }
            else
            {
                let mensaje_error = "Error desconocido";
                if(response.data && response.data.message)
                {
                    mensaje_error = response.data.message;
                }
                else if(response.data && response.data.title)
                {
                    mensaje_error = response.data.title;
                }
                Swal.fire(
                {
                    title: "Error",
                    text: mensaje_error,
                    icon: "error",
                    confirmButtonText: "Ok"
                });
            }
        }
    }
});