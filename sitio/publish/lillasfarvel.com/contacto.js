app.controller("contacto_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	var my_token = "febf223057560049f278c5666b4a01a4";

	// Inicializa GUI
 	$scope.init = function () {
 		 console.log("AngularJS en contacto OK");
 		 // $scope.get_imagenes(); 		
 	}

	$scope.btn_contacto = function(){
		// console.log("entra");
		var params = "?";
        if ($("#txtName").val() == "") { return; }
        // if ($("#txtLastname").val() == "") { return; }
        if ($("#txtEmail").val() == "") { return; }
        if ($("#txtMessage").val() == "") { return; }
        params = params + "nombre=" + $("#txtName").val();
        // params = params + "&apellidos=" + $("#txtLastname").val();
        params = params + "&correo=" + $("#txtEmail").val();
        params = params + "&celular=" + $("#txtPhone").val();
        params = params + "&mensaje=" + $("#txtMessage").val().replace(/\n/g, "<br/>");
		var http_request = {
			method: 'GET',
			url: global_apiserver + "/public/website/sendmail/"+params,
			 headers: {
				'token': "febf223057560049f278c5666b4a01a4	",
			},
		};
		$http(http_request).then(function(response) {
			if(response) { 
				$scope.respuesta = response.data;
				// console.log(response.data);
				if (response.data.response == "ok") {
					//custom_notify("success", "¡Bien!", "Se han enviando tu mensaje. Te responderemos en breve.");
					//window.open("./gracias-por-tu-mensaje","_self");
					alert("Gracias por tu mensaje");
					$('#name').val('');
					$('#lastname').val('');
					$('#email').val('');
					$('#telefono').val('');
					$('#message').val('');
				} else if (response.data.resultado == "invalido"){
					//custom_notify("warning", "Advertencia", response.data.mensaje);
					alert("Advertencia: " + response.data.mensaje)
					// console.log(response.data);
				}
				else if (response.data.resultado == "error"){
					//custom_notify("error", "Error", response.data.mensaje);
					alert("Error " + response.data.mensaje);
					// console.log(response.data);
				}
			} else {
				console.log("No hubo respuesta");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});
	} 	

	$scope.btn_suscribir = function(){
		console.log("suscrito");
		console.log($("#subs-mail").val());
 		//$scope.obj_suscriptor.NOTAS = $('input:checkbox:checked').map( function () {
		    //return $(this).val();
		//}).get().join();
		var request_body = {
                EMAIL:$("#subs-mail").val(),
                NOTAS:"Se suscribio a través del sitio"
            }
        console.log(request_body);
 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/website/subscriptor/",
 			headers: {
				'token': "febf223057560049f278c5666b4a01a4",
			},
			data: request_body
 		};
 		$http(http_request).then(function(response) {
 			if(response) { 
		  		// console.log(response.data);
		  		alert("Gracias por suscribirte");
		  		//$scope.articulo = response.data.data;
		  		//window.open("./gracias-por-suscribirte","_self")
		  	}
		  	else {
		  		console.log("No hay datos");
		  		alert("Hubo un error al intentar suscribirte, por favor ponte en contacto con el administrador del sitio");
		  	}
		  }, function(response) {
		  	console.log("Error al generar petición: " + response);
		  	alert("Hubo un error al intentar suscribirte, por favor ponte en contacto con el administrador del sitio");
		  });
	}

 	// function get_url_img(instagram_url, index){
 	// 	var http_request = {
 	// 		method: 'GET',
 	// 		url: "https://graph.facebook.com/v8.0/instagram_oembed?url=" + instagram_url + "&access_token=754242365389568|40464b620ac949a7bf111ad710873ad1"
 	// 	};
 	// 	$http(http_request).then(function(response) {
 	// 		if(response) { 
 	// 			console.log(response.data);
 	// 			$scope.instagram[index].INSTAGRAM_IMG = response.data.thumbnail_url;
 	// 			console.log(index + ": " + $scope.instagram[index].INSTAGRAM_IMG);
 	// 		} else  {
 	// 			console.log("No hay datos");
 	// 		}
 	// 	}, function(response) {
 	// 		console.log("Error al generar petición: " + response);
 	// 	});
 	// }

 	// $scope.get_imagenes = function (){
 	// 	var http_request = {
 	// 		method: 'GET',
 	// 		headers: {
  //   				'token': my_token
		// 		},
 	// 		url: global_apiserver + "/public/website/instagram/"
 	// 	};
 	// 	$http(http_request).then(function(response) {
 	// 		// $('#universal').val("");
 	// 		if(response) { 
 	// 			$scope.instagram = response.data.data;
 	// 			for (var i = 0; i < $scope.instagram.length; i++) {
 	// 				get_url_img($scope.instagram[i].INSTAGRAM_LINK, i);
 	// 			}
 	// 			console.log("insta");
 	// 			console.log($scope.instagram);
 	// 		} else  {
 	// 			console.log("No hay datos");
 	// 		}
 	// 	}, function(response) {
 	// 		console.log("Error al generar petición: " + response);
 	// 	});
 	// }	

}]);