app.controller("tienda_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){


 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OK");
 	}


 	$scope.cambiar_categoria = function (categoria) {
 		var params = { b:$("#txt-busqueda").val(), c:categoria, p1:$("#pmin").html().replace("$", "").trim(), p2:$("#pmax").html().replace("$", "").trim() };
		var str = jQuery.param( params );

		location.href = "./tienda?" + str;
 	}


	$scope.reelanzar_busqueda = function () {
 		var params = { b:$("#txt-busqueda").val(), c:$("#chk-categorias:checked").val(), p1:$("#pmin").html().replace("$", "").trim(), p2:$("#pmax").html().replace("$", "").trim() };
		var str = jQuery.param( params );

		location.href = "./tienda?" + str;
	}

 }]);
