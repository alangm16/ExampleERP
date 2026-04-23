app.controller("footer_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_suscriptor;

 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OK");
 	}


	$scope.btn_contacto = function(){
		var params = "?";
        if ($("#txt-nombre").val() == "") { return; }
        if ($("#txt-apellidos").val() == "") { return; }
        if ($("#txt-email").val() == "") { return; }
        if ($("#txt-celular").val() == "") { return; }
        if ($("#txt-mensaje").val() == "") { return; }
        params = params + "nombre=" + $("#txt-nombre").val();
        params = params + "&apellidos=" + $("#txt-apellidos").val();
        params = params + "&correo=" + $("#txt-email").val();
        params = params + "&celular=" + $("#txt-celular").val();
        params = params + "&mensaje=" + $("#txt-mensaje").val().replace(/\n/g, "<br/>");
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
					window.open("./gracias-por-tu-mensaje","_self");
					// alert("Gracias por tu mensaje");
					$('#name').val('');
					$('#lastname').val('');
					$('#email').val('');
					$('#telefono').val('');
					$('#message').val('');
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
	}


 }]);
