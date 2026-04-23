app.filter('parseDate', function() {
	  return function(input) {
	    return new Date(input);
	  };
	});

app.controller("categorias_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	// $scope.obj_subcategorias = {};
	$scope.obj_articulos = {}
	// $scope.valor_subcategoria = "";

 	// Inicializa GUI
 	$scope.init = function () {
 		// $scope.llenar_subcategorias();
 		$scope.llenar_articulos();
 		//$scope.filtro_subcategoria(sub);
 	}

 	// $scope.llenar_subcategorias = function() {
 	// 	var http_request = {
	 // 		method: 'GET',
	 // 		url: global_apiserver + "/categorias/get_by_idcat/?id=" + cat,
	 // 	};
		// //console.log(http_request);
		// $http(http_request).then(function(response) {
		// 	if(response) { 
		// 		$scope.obj_subcategorias = response.data;
		// 		console.log(response.data);
		// 	} else  {
		// 		console.log("No hay datos");
		// 	}
		// }, function(response) {
		// 	console.log("Error al generar petición: " + response);
		// });
 	// }



 	$scope.llenar_articulos = function() {
 		var http_request = {
	 		method: 'GET',
	 		url: global_apiserver + "/public/blog/articulos/bycategoria/?categoria=" + cat,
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
 	/*$scope.filtro_subcategoria = function(subcategoria) {
 		$scope.valor_subcategoria = subcategoria;
 		console.log($scope.valor_subcategoria);
 	}*/
}]);