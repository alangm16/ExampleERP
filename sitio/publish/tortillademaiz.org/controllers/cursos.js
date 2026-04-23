app.controller("cursos_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.cursos = {};
	$scope.location = window.location.href;


 	// Inicializa GUI
 	$scope.init = function () {
 		$scope.llenar_cursos();
 	}

 	$scope.llenar_cursos = function() {
 		var http_request = {
	 		method: 'GET',
	 		url: global_apiserver + "/cursos/get_all/",
	 	};
		//console.log(http_request);
		$http(http_request).then(function(response) {
			if(response) { 
				$scope.cursos = response.data;
				console.log(response.data);
			} else {
				console.log("No hay datos");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});
 	}

	$scope.ir = function(id){
		$scope.location = $scope.location.slice(0, -1);
		location.href= $scope.location+"&id="+id;
	}


}]);