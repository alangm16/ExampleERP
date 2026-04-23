/* app.controller("inicio_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS NO");
 	}
 }]); */

 function addProducto(id){
	let producto = {ID: id, CANTIDAD: 1};
	bus.$emit('add-to-carrito',JSON.stringify(producto));
}