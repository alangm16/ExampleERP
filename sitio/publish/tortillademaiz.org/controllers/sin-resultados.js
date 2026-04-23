app.filter('parseDate', function() { 
	  return function(input) {
	    return new Date(input);
	  };
	});

app.controller("sin-resultados_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_articulos = {}
	$scope.busqueda = global_busqueda;
	
	$scope.categoria = global_categoria;
	$scope.ubicacion = global_ubicacion;
	

 	// Inicializa GUI
	$scope.init = function () {
		
 		//$( "#proyectos:first-child" ).html( "<p>Test</p>" );
 		
 		var http_request = {
	 		method: 'GET',
	 		url: global_apiserver + "/public/directorio-maiz/categoria_n2/?id=" + global_categoria,
	 		 headers: {
				'token': global_token,
			},
	 	};
		$http(http_request).then(function(response) {
			if(response) { 
				console.log(response.data);
				$scope.categoria = response.data.data.NOMBRE_CATEGORIA_N2;
			} else  {
				console.log("No hay datos");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});	
		
		var http_request2 = {
	 		method: 'GET',
	 		url: global_apiserver + "/public/directorio-maiz/ubicacion_n2/?id=" + global_ubicacion,
	 		 headers: {
				'token': global_token,
			},
	 	};
		$http(http_request2).then(function(response) {
			if(response) { 
				console.log(response.data);
				$scope.ubicacion = response.data.data.NOMBRE_UBICACION_N2;
			} else  {
				console.log("No hay datos");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});	
 	}

 	

}]);