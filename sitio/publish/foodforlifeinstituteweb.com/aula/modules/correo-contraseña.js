app.controller("correo_contrasenia_controller", ['$scope', '$compile', '$window', '$http', '$document', function($scope, $compile, $window, $http, $document)
{
    $scope.correo = "";
    $scope.link_token = "";
    $scope.email_instancia = "";
    $scope.id_template = "";
    $scope.titulo = "";
    // Inicializa GUI
    $scope.init = function()
    {
        console.log("AngularJS OK");
        //console.log($scope.correo);
        //console.log("token"+token);
    }
    $scope.verificar = function()
    {
        console.log($scope.correo);
        var http_request = {
            method: 'GET',
            url: global_apiserver + "/public/usuarios/get/usuario/?email=" + $scope.correo,
            headers:
            {
                'token': token,
            },
        };
        $http(http_request).then(function(response)
        {
            if(response.data.response === "success")
            {
                //console.log(response.data);
                $scope.link_token = response.data.data.LINK_TOKEN;
                $scope.email_instancia = response.data.data.EMAIL_INSTANCIA;
                $scope.id_template = response.data.data.ID_TEMPLATE_MAILJET;
                $scope.titulo = response.data.data.TITULO;
                console.log($scope.titulo);
                $scope.enviar();
            }
            else
            {
                Swal.fire("Atención!", "Correo no registrado", "error").then(result =>
                {
                    window.location = "./correo-contraseña";
                });
                console.log("No hay datos");
            }
        }, function(response)
        {
            console.log("Error al generar petición: " + response);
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
                else
                {}
            })
        });
    }
    $scope.enviar = function()
    {
        console.log($scope.correo);
        var http_request2 = {
            method: 'GET',
            url: global_apiserver + "/public/usuarios/recuperapass/usuarios/publicos/?email=" + $scope.correo +
                "&link=" + $scope.link_token + "&titulo=" + $scope.titulo + "&template=" + $scope.id_template +
                "&einstancia=" + $scope.email_instancia,
            headers:
            {
                'token': token,
            },
        };
        $http(http_request2).then(function(response)
        {
            if(response)
            {
                //console.log(response.data);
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
                        window.location = "../inicio";
                    }
                    else
                    {}
                })
            }
            else
            {
                console.log("No hay datos");
            }
        }, function(response)
        {
            console.log("Error al generar petición: " + response);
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
                    window.location = "../inicio";
                }
                else
                {}
            })
        });
    }
}]);
