app.controller("recuperar_contrasenia_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.pass="";
	$scope.pass2=""
	$scope.t=token_email;
	$scope.resultado="";
 	// Inicializa GUI
 	$scope.init = function () {
                console.log("AngularJS OK");
                 $('#user-password:input[type=password]').keyup(function() {
            var pswd = $(this).val();
                // valida longitud
                if ( pswd.length < 8 ) {
                    $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                    num=false;
                } else {
                    $('#valida-longitud').removeClass('invalid-feedback').addClass('valid-feedback');
                    num=true;
                }
                // valida mayúscula
                if ( pswd.match(/[A-Z]/) == null) {
                    $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                    mayus=false;

                } else {
                    $('#valida-mayuscula').removeClass('invalid-feedback').addClass('valid-feedback');
                    mayus=true;
                }
                //valida numero
                if ( pswd.match(/\d/) == null) {
                    $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                    letras=false;
                } else {
                    $('#valida-numero').removeClass('invalid-feedback').addClass('valid-feedback');
                    letras=true;
                }
                //valida passwords
                if(letras&&mayus&&num){
                  $('#user-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
              }
              else{
                  $('#user-password').removeClass('is-valid').addClass('is-invalid');
              }
          });
        $('#confirma-password:input[type=password]').keyup(function() {
            var pswd = $(this).val();
            var first_pswd = $("#user-password").val();
               // pass_cumple_condiciones = true;
               if ( pswd != first_pswd) {
                $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                match=false;
            } else {
                $('#valida-pass').removeClass('invalid-feedback').addClass('valid-feedback');
                match=true;
            }
                //valida passwords
                if(match){
                  $('#confirma-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
              }
              else{
                  $('#confirma-password').removeClass('is-valid').addClass('is-invalid');
              }
                // valida longitud
                if ( pswd.length < 8 ) {
                    $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                    num=false;
                } else {
                    $('#valida-longitud').removeClass('invalid-feedback').addClass('valid-feedback');
                    num=true;
                }
                // valida mayúscula
                if ( pswd.match(/[A-Z]/) == null) {
                    $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                    mayus=false;

                } else {
                    $('#valida-mayuscula').removeClass('invalid-feedback').addClass('valid-feedback');
                    mayus=true;
                }
                //valida numero
                if ( pswd.match(/\d/) == null) {
                    $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                    letras=false;
                } else {
                    $('#valida-numero').removeClass('invalid-feedback').addClass('valid-feedback');
                    letras=true;
                }
                //valida passwords
                if(letras&&mayus&&num){
                  $('#user-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
              }
              else{
                  $('#user-password').removeClass('is-valid').addClass('is-invalid');
              }
          });
 	}
 	$scope.reestablecer=function()
 	{
 		console.log($scope.pass);
 		console.log($scope.t);
 		let put_data=
 		{
 			TOKEN: $scope.t,
 			PASSWORD: $scope.pass
 		}
 			var http_request = {
	 		method: 'PUT',
	 		url: global_apiserver + "/public/usuarios/password/usuarios/publico/",
	 		data: put_data,
	 		 headers: {
				'token': token,
			},
	 	};
	 	console.log(http_request);
		$http(http_request).then(function(response) {
			if(response) { 
				//console.log(response.data);
				$scope.resultado = response.data.data;
				 Swal.fire({
                                title: "Exitoso!",
                                text: "Contraseña cambiada",
                                icon: "success",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                     window.location = "./login";
                                }else{
                                }
                            })
			} else  {
				console.log("No hay datos");
			}
		}, function(response) {

			console.log("Error al generar petición: " + response);
			Swal.fire({
                                title: "Error",
                                text: "Error al generar petición: " + response,
                                icon: "error",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                     window.location = "./correo-contraseña";
                                }else{
                                }
                            })
		});	

 	}
 }]);
