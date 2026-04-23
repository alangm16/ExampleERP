app.controller("aside_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
	
	$scope.contacto = {};
	$scope.respuesta = {};
	$scope.videos ="";
	$scope.articulos_destacados="";
	$scope.publicidad = {};
	$scope.lateral = "";
	$scope.url = "";

 	// Inicializa GUI
 	$scope.init = function () {
 		$scope.contenido_aside();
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
					if (typeof id_articulo !== 'undefined'){
						window.open("../gracias-por-tu-mensaje","_self");
					}
					else{
						window.open("./gracias-por-tu-mensaje","_self");	
					}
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
					alert("¡Bien! Te has subscripto correctamente. Espera nuestras noticias.");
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

 	$scope.contenido_aside = function(){
 		$( window ).load(function() {
 			tam = parseInt($(".height_div").height()) - 200;
 			// alert(tam);
            if (tam > 0 && tam < 460 ) {
	 			$('.aside_publicidad_1').show();
	 			$('.aside_notas_destacadas').hide();
	 			$('.aside_dona').hide();
	 			$('.aside_videos').hide();
	 			$('.aside_publicidad_2').hide();
	 			$('.aside_contacto').hide();
	 		} else if(tam >= 460 && tam < 1093) {
	 			$('.aside_publicidad_1').show();
	 			$('.aside_notas_destacadas').hide();
	 			$('.aside_dona').hide();
	 			$('.aside_videos').hide();
	 			$('.aside_publicidad_2').hide();
	 			$('.aside_contacto').hide();
	 		} else if(tam >= 1093 && tam < 1613) {
	 			$('.aside_publicidad_1').show();
	 			$('.aside_notas_destacadas').show();
	 			$('.aside_dona').hide();
	 			$('.aside_videos').hide();
	 			$('.aside_publicidad_2').hide();
	 			$('.aside_contacto').hide();
	 		} else if(tam >= 1613 && tam < 2133) {
	 			$('.aside_publicidad_1').show();
	 			$('.aside_notas_destacadas').show();
	 			$('.aside_dona').show();
	 			$('.aside_videos').hide();
	 			$('.aside_publicidad_2').hide();
	 			$('.aside_contacto').hide();
	 		} else if(tam >= 2133 && tam < 2600){
	 			$('.aside_publicidad_1').show();
	 			$('.aside_notas_destacadas').show();
	 			$('.aside_dona').show();
	 			$('.aside_videos').show();
	 			$('.aside_publicidad_2').hide();
	 			$('.aside_contacto').hide();
	 		} else if (tam >= 2600 ) {
	 			$('.aside_publicidad_1').show();
	 			$('.aside_notas_destacadas').show();
	 			$('.aside_dona').show();
	 			$('.aside_videos').show();
	 			$('.aside_publicidad_2').show();
	 			$('.aside_contacto').hide();	
	 		} else if (tam >= 3100 ) {
	 			$('.aside_publicidad_1').show();
	 			$('.aside_notas_destacadas').show();
	 			$('.aside_dona').show();
	 			$('.aside_videos').show();
	 			$('.aside_publicidad_2').show();
	 			$('.aside_contacto').show();	
	 		}
        });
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

 }]);