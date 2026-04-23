app.controller("pago_pendiente_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_orden = {};

	// Inicializa GUI
 	$scope.init = function () {
 		 console.log("AngularJS OK en pagar :)");
 		 $( "body" ).addClass( "cart-tab-page" );
 	}

}]);