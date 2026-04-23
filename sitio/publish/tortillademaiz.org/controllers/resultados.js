app.filter('parseDate', function() {
	  return function(input) {
	    return new Date(input);
	  };
	});

app.controller("resultados_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_articulos = {}
	$scope.busqueda = global_busqueda;

 	// Inicializa GUI
 	$scope.init = function () {
 		$scope.llenar_articulos();
 		//$scope.filtro_subcategoria(sub);
 	}

 	$scope.llenar_articulos = function() {
 		var http_request = {
	 		method: 'GET',
	 		url: global_apiserver + "/public/blog/articulos/search/?b=" + $scope.busqueda,
	 		 headers: {
				'token': global_token,
			},
	 	};
		//console.log(http_request);
		$http(http_request).then(function(response) {
			if(response) { 
				$scope.obj_articulos = response.data.data;
				console.log(response.data);
			} else  {
				console.log("No hay datos");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});	
 	}

}]);