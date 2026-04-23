app.controller("controller_directorio_unete", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.respuesta = {};

	$scope.btn_directorio_unete = function(){
		var params = "?";
        if ($("#txt-nombre-proyecto").val() == "") { return; }
        if ($("#txt-descripcion").val() == "") { return; }
        if ($("#txt-persona-contacto").val() == "") { return; }
        if ($("#txt-telefono").val() == "") { return; }
        if ($("#txt-correo").val() == "") { return; }

        params = params + "nombre=" + $("#txt-persona-contacto").val();
        params = params + "&apellidos=''";
        params = params + "&correo=" + $("#txt-correo").val();
        params = params + "&celular=" + $("#txt-telefono").val();
        params = params + "&recaptcha=" + $("#txt-recaptcha").val();
        params = params + "&mensaje=" + $("#txt-nombre-proyecto").val() + "<br/>" + $("#txt-descripcion").val().replace(/\n/g, "<br/>");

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
					//$scope.add_subscriptor();
					window.open("./gracias-por-registrarte","_self");
					$('#nombre-proyecto').val('');
					$('#descripcion').val('');
					$('#persona-contacto').val('');
					$('#telefono').val('');
					$('#correo').val('');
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
