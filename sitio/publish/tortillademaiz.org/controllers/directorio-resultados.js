app.filter('parseDate', function() { 
	return function(input) {
		return new Date(input);
	};
});

app.controller("directorio_resultados_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_articulos = {};
	$scope.busqueda = global_busqueda;
	$scope.categoria = global_categoria;
	$scope.ubicacion = global_ubicacion;
	$scope.url = ""
	$scope.resultados=8;
	//$scope.date =

	$scope.categoria_visible = "";
	$scope.ubicacion_visible = "";

 	// Inicializa GUI
 	$scope.init = function () {
 		//$( "#proyectos:first-child" ).html( "<p>Test</p>" );
 		$scope.llenar_articulos(); 	
 		$scope.detectar_movil(); 	
 		var http_request = {
 			method: 'GET',
 			url: global_apiserver + "/public/directorio-maiz/categoria_n2/?id=" + global_categoria,
 			headers: {
 				'token': global_token,
 			},
 		};
 		$http(http_request).then(function(response) {
 			if(response && response.data.response === "success") { 
				//console.log(response.data);
				$scope.categoria = response.data.data.NOMBRE_CATEGORIA_N2;
			} else  {
				//console.log("No hay datos");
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
 			if(response && response.data.response === "success") { 
				//console.log(response.data);
				$scope.ubicacion = response.data.data.NOMBRE_UBICACION_N2;
			} else  {
				//console.log("No hay datos");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});	
 	}

 	$scope.ver_proyecto = function(ref_rel, index, permalink, categoria, ubicacion) {
	//console.log(ref_rel);
	//	console.log(index);
	//console.log(categoria);
	//console.log(ubicacion);
	let url = ref_rel + permalink ;
	if(global_categoria !== '' &&  global_ubicacion === '') {
		url += `?cat=${$scope.categoria}&ubi=${$scope.ubicacion}&art=${permalink}`;
	}
	else if(global_categoria === '' &&  global_ubicacion !== '') {
		url += `?cat=${$scope.categoria}&ubi=${$scope.ubicacion}&art=${permalink}`;

	}
	else if(global_categoria !== '' &&  global_ubicacion !== '') {
		url += `?cat=${$scope.categoria}&ubi=${$scope.ubicacion}&art=${permalink}`;
	}
	window.location = url;

}

$scope.llenar_articulos = function() {
	if ($scope.busqueda == "") {
		$scope.busqueda = "Todos";
	}
	if ($scope.categoria == "") {
		$scope.categoria = "Cualquiera";
	}
	if ($scope.ubicacion == "") {
		$scope.ubicacion = "Cualquiera";
	}

	var http_request3 = {
		method: 'GET',
		url: global_apiserver + "/public/directorio-maiz/proyectos/search/?b=" + global_busqueda + "&cat=" + global_categoria + "&ubi=" + global_ubicacion,
		headers: {
			'token': global_token,
		},
	};
	$(".forma-parte-del-directorio").hide();
	$http(http_request3).then(function(response) {
		if(response) { 
			if(response.data.data.length==0){
				window.location = './?view=sin-resultados&b='+$scope.busqueda+'&cat='+$scope.categoria+'&ubi='+$scope.ubicacion;
			}
			response.data.data.sort((a, b) => {
				return a.NOMBRE_PROYECTO.localeCompare(b.NOMBRE_PROYECTO);
			});
			$scope.obj_articulos = response.data.data;
			for (var i = 0; i < $scope.obj_articulos.length; i++) {
				var temp = document.createElement("div");
				temp.innerHTML = $scope.obj_articulos[i].DESCRIPCION_PROYECTO;
				$scope.obj_articulos[i].DESCRIPCION_PROYECTO = temp.textContent || temp.innerText || "";
			}
					console.log($scope.obj_articulos);
				   console.log($scope.obj_articulos.length);
				   $(".forma-parte-del-directorio").show();
				} else  {
					console.log("No hay datos");
				}
			}, function(response) {
				console.log("Error al generar petición: " + response);
			});	
}
$scope.detectar_movil=function()
{
	if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
		$scope.resultados=5;
	}
}
}]);