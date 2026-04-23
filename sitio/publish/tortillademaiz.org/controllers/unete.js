app.controller("controller_unete", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

 	// Inicializa GUI
	$scope.init = function () {
		smart_aside();
		

		
	}


	function smart_aside(){
		altura = $('#height_div').height();
		if(altura<700){
			$('.aside_contacto').hide();
			$('.aside_videos').hide();
			$('.aside_publicidad_2').hide();
		}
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
