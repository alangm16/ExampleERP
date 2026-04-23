app.controller("form_wizard_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_suscriptor;
	var my_token = "b94de417c1b1875d5b01fb2633514563";

 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OK");
 		console.log(id_propiedad);
 	}

 	$scope.btn_siguiente = function(){
 		if ($("#txtNombre").val() == "") { alert("Es necesario escribir tu Nombre"); return;}
 		if ($("#txtEmail").val() == "") { alert("Es necesario escribir tu Email"); return;}
 		if ($("#txtCelular").val() == "") { alert("Es necesario escribir tu num"); return;}

 		$("#li-tab1").removeClass("active");
 		$("#li-tab2").addClass("active");

 		$("#tab1").hide();
 		$("#tab2").show();
 	}

	$scope.btn_enviar = function(){
		var opcion = "Opción de interés: "+$( "#cmbOpciones option:selected" ).text()+"<br/><br/>";
		var params = "?";

		console.log("OKI");


        if ($("#txtNombre").val() == "") { return; }
        if ($("#txtEmail").val() == "") { return; }
        if ($("#txtMensaje").val() == "") { return; }
        if ($("#cmbOpciones").val() == "") { return; }

        params = params + "nombre=" + $("#txtNombre").val();
        params = params + "&apellidos=";
        params = params + "&correo=" + $("#txtEmail").val();
        params = params + "&celular=" + $("#txtCelular").val();
        params = params + "&mensaje=" + opcion + $("#txtMensaje").val().replace(/\n/g, "<br/>");
		var http_request = {
			method: 'GET',
			url: global_apiserver + "/public/website/sendmail/"+params,
			 headers: {
				'token': my_token,
			},
		};
		$http(http_request).then(function(response) {
			if(response) { 
				$scope.respuesta = response.data;
				console.log(response.data);
				if (response.data.response == "ok") {
					//custom_notify("success", "¡Bien!", "Se han enviando tu mensaje. Te responderemos en breve.");
					// window.open("./gracias-por-tu-mensaje","_self");
					alert("Gracias por tu mensaje");
					location.reload();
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
