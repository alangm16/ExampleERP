app.controller("recuperar_contrasenia_controller", ['$scope', '$compile', '$window', '$http', '$document', function ($scope, $compile, $window, $http, $document)
{

    $scope.pass = "";
    $scope.pass2 = ""
    $scope.t = token_email;
    $scope.resultado = "";

    $scope.init = function()
    {
        console.log("AngularJS OK");
        $('#user-password:input[type=password]').keyup(function()
        {
            var pswd = $(this).val();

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
        $('#confirma-password:input[type=password]').keyup(function()
        {
            var pswd = $(this).val();
            var first_pswd = $("#user-password").val();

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
    };

    function validarPassword(password)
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
    }

    $scope.reestablecer = function()
    {

        let mensajeError = validarPassword($scope.pass);

        if(mensajeError)
        {
            Swal.fire(
            {
                toast: true,
                position: "top-end",
                icon: "warning",
                title: mensajeError,
                showConfirmButton: false,
                timer: 3000
            });
            return;
        }

        if($scope.pass !== $scope.pass2)
        {
            Swal.fire(
            {
                toast: true,
                position: "top-end",
                icon: "warning",
                title: "Las contraseñas no coinciden.",
                showConfirmButton: false,
                timer: 3000
            });
            return;
        }

        let put_data = {
            TOKEN: $scope.t,
            PASSWORD: $scope.pass
        };
        var http_request = {
            method: 'PUT',
            url: global_apiserver + "/public/usuarios/password/usuarios/publico/",
            data: put_data,
            headers:
            {
                'token': token,
            },
        };
        $http(http_request).then(function(response)
        {
            if(response.data && response.data.response === "success")
            {
                $scope.resultado = response.data.data;
                Swal.fire(
                {
                    title: "¡Éxito!",
                    text: "Contraseña cambiada correctamente.",
                    icon: "success",
                    confirmButtonText: "Ok"
                }).then(result =>
                {
                    if(result.isConfirmed)
                    {
                        window.location = "./login";
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    title: "Error",
                    text: response.data.message || "Error desconocido",
                    icon: "error",
                    confirmButtonText: "Ok"
                })
            }
        }, function(error)
        {
            let errorMessage = error.data && error.data.message ? error.data.message : "Error al conectar con el servidor.";
            Swal.fire(
            {
                title: "Error",
                text: errorMessage,
                icon: "error",
                confirmButtonText: "Ok"
            }).then(result =>
            {
                if(result.isConfirmed)
                {
                    window.location = "./correo-contraseña";
                }
            });
        });
    };
}]);
