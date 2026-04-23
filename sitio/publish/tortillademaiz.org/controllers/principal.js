app.controller("principal_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
	$scope.articulos_destacados = {};
	$scope.url = "";
	$scope.contacto = {};


 	// Inicializa GUI
 	$scope.init = function () {
 		
 	}

 	$scope.redireccionar = function(link, id) {
 		var http_request = {
 			method: 'GET',
 			headers: {
				'token': global_token,
			},
 			url: global_apiserver + "/public/publicidad/anuncio/click/?id=" + id,
 		};
 		$http(http_request).then(function(response) {
 			console.log(response);
 			if(response.data.response == "ok") { 
 				window.open(link, '_blank');
 			} else {
 				console.log("No hay datos");
 			}
 		}, function(response) {
 			console.log("Error al generar petición: " + response);
 		});
 	}

	$scope.btn_contacto = function(){
		var params = "?";
        if ($("#name").val() == "") { return; }
        if ($("#lastname").val() == "") { return; }
        if ($("#email").val() == "") { return; }
        if ($("#message").val() == "") { return; }
        params = params + "nombre=" + $("#name").val();
        params = params + "&apellidos=" + $("#lastname").val();
        params = params + "&correo=" + $("#email").val();
        params = params + "&celular=" + $("#telefono").val();
        params = params + "&recaptcha=" + $("#recaptcha").val();
        params = params + "&mensaje=" + $("#message").val().replace(/\n/g, "<br/>");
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
					$scope.add_subscriptor();
					window.open("./gracias-por-tu-mensaje","_self");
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

	$scope.add_subscriptor = function(){
		var http_request = {
			method: 'POST',
			url: global_apiserver + "/subscriptores/insert_subscriptor/",
			data: angular.toJson($scope.contacto),
		};
		$http(http_request).then(function(response) {
			if(response) { 
				$scope.respuesta = response.data;
				console.log(response.data);
				if (response.data.resultado == "ok") {
					//custom_notify("success", "¡Bien!", "Se han enviando tu mensaje. Te responderemos en breve.");
					//alert("¡Bien! Te has subscripto correctamente. Espera nuestras noticias.");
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
