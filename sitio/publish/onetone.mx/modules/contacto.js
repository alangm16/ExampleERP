app.controller("contacto_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
	$scope.obj_suscriptor = {};
	// Inicializa GUI
 	$scope.init = function () {
 		 console.log("AngularJS OK en contacto :)");
 		 $( "body" ).addClass( "contact-us-page" );
 		 listener_send_mail_to_admin();
 		 listener_suscribir();
 	}

 	function listener_send_mail_to_admin(){
		$( "#send" ).click(function() {
			if ($("#txt-nombre").val() && $("#txt-email").val() && $("#txt-descripcion").val()) {

				var params = "?";

				var mensaje = "Un cliente se ha puesto en contacto: ";

				params = params + "nombre=" + $("#txt-nombre").val();
				params = params + "&correo=" + $("#txt-email").val();
				params = params + "&celular=" + $("#txt-celular").val();
				params = params + "&mensaje=" + mensaje + $("#txt-descripcion").val();


				var http_request = {
					method: 'GET',
					url: global_apiserver + "/public/website/sendmail/"+params,
					 headers: {
						'token': global_token,
					},
				};
				$http(http_request).then(function(response) {
					if(response) { 
						$scope.respuesta = response.data;
						console.log(response.data);
						if (response.data.response == "ok") {
							//custom_notify("success", "¡Bien!", "Se han enviando tu mensaje. Te responderemos en breve.");
							// window.open("./gracias-por-tu-mensaje","_self");
							alert("Correo enviado");
							location.href = "./contacto?";
						} else if (response.data.resultado == "invalido"){
							//custom_notify("warning", "Advertencia", response.data.mensaje);
							alert("Advertencia: " + response.data.mensaje)
							console.log(response.data);
						}
						else if (response.data.resultado == "error"){
							//custom_notify("error", "Error", response.data.mensaje);
							alert("Error " + response.data.mensaje);
							console.log(response.data);
						}
					} else {
						console.log("No hubo respuesta");
					}
				}, function(response) {
					console.log("Error al generar petición: " + response);
				});
			} else {
				console.log("Faltan datos");
			}
		});
	}

	function listener_suscribir(){
		$( "#suscribir" ).click(function() {
			$scope.obj_suscriptor.EMAIL = $("#txt-email-sus").val();
			console.log($scope.obj_suscriptor.EMAIL);
	 		var http_request = {
	 			method: 'POST',
	 			url: global_apiserver + "/public/website/subscriptor/",
	 			headers: {
					'token': global_token,
				},
				data: $scope.obj_suscriptor
	 		};
	 		$http(http_request).then(function(response) {
	 			if(response) { 
			  		console.log(response.data);
			  		if (response.data.response == "success") {
			  			alert("Gracias por suscribirte");
			  		} else {
			  			alert("Correo ya suscrito");
			  		}
			  		//window.open("../gracias-por-suscribirte","_self")
			  	}
			  	else {
			  		console.log("No hay datos");
			  		alert("Hubo un error al intentar suscribirte, por favor ponte en contacto con el administrador del sitio");
			  	}
			},function(response) {
			 	console.log("Error al generar petición: " + response);
			  	alert("Hubo un error al intentar suscribirte, por favor ponte en contacto con el administrador del sitio");
			});
	    });
    }

}]);