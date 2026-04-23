app.controller("catalogo_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){


 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OKe");
 	}


 	$scope.cambiar_categoria = function (categoria) {
 		console.log("hi");
 		var params = { b:$("#txt-busqueda").val(), c:categoria, p1:$("#price-range").slider("values",0), p2:$("#price-range").slider("values",1) };
		var str = jQuery.param( params );

		location.href = "./catalogo?" + str;
 	}


	$scope.reelanzar_busqueda = function () {
 		var params = { b:$("#txt-busqueda").val(), c:$("#chk-categorias:checked").val(), p1:$("#price-range").slider("values",0), p2:$("#price-range").slider("values",1) };
		var str = jQuery.param( params );

		location.href = "./catalogo?" + str;
	}
	

 }]);