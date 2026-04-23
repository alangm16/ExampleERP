app.controller("controller_nosotros", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

 	// Inicializa GUI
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
