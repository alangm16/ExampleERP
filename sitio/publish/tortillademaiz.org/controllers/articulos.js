app.controller("ver_articulo", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
	
	$scope.obj_registro = {};
	$scope.obj_comments =={};
	$scope.articulo = {};
	$scope.here = "";
	var titulo = "Lee nuestro nuevo artículo en el siguiente enlace";

 	// Inicializa GUI
 	$scope.init = function () {
 		$scope.here = window.location.href;
 		$scope.llena_articulo();
 		console.log("Angular ok");	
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

 	$scope.llena_articulo = function () {
 		var http_request = {
 			method: 'GET',
 			url: global_apiserver + "/public/blog/articulo/?articulo=" + id_articulo,
 			headers: {
				'token': global_token,
			},
 		};
 		$http(http_request).then(function(response) {
 			if(response) { 
		  		console.log(response.data);
		  		$scope.articulo = response.data.data;
		  		$scope.etiquetas = $scope.articulo.ETIQUETAS.split(",");
		  		titulo = $scope.articulo.TITULO_ARTICULO;
		  	}
		  	else {
		  		console.log("No hay datos");
		  	}
		  }, function(response) {
		  	console.log("Error al generar petición: " + response);
		  });
 	}

 	$scope.share_f = function(){
 		url = window.location.href;
 		FB.init({
 			appId      : '259557592009019',
 			cookie     : true,
 			xfbml      : true,
 			version    : 'v4.0'
 		});
 		FB.ui({
 			method: 'share',
 			href: url
 		}, function(response){});
 	}


 	$scope.share_t = function(){
 		share_twitter ="https://twitter.com/intent/tweet?url="+$scope.here +"&amp;text=" + titulo;
		window.open(share_twitter,'_blank'); 	
		//console.log(share_twitter);	
 	}


 	$scope.share_w = function(){
 		share_whatsapp = "whatsapp://send?text="+$scope.here;
 		window.open(share_whatsapp,'_blank'); 
 	}


 	$scope.btn_suscribir = function(){
 		// console.log($scope.obj_suscriptor);
 		$scope.obj_suscriptor.NOTAS = $('input:checkbox:checked').map( function () {
		    return $(this).val();
		}).get().join();
 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/website/subscriptor_mail/",
 			headers: {
				'token': global_token,
			},
			data: $scope.obj_suscriptor
 		};
		 
 		$http(http_request).then(function(response) {
			//console.log(response);
 			if(response) { 
		  		console.log(response.data);
		  		$scope.articulo = response.data.data;
		  		window.open("../gracias-por-suscribirte","_self")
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


 }]);