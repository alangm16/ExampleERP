app.controller("home_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	var my_token = "9246a74dbd2d313504a11fcc7f035a81";

 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OK");
 		$scope.get_imagenes();
 	}

 	function get_url_img(instagram_url, index){
 		var http_request = {
 			method: 'GET',
 			url: "https://graph.facebook.com/v8.0/instagram_oembed?url=" + instagram_url + "&access_token=754242365389568|40464b620ac949a7bf111ad710873ad1"
 		};
 		$http(http_request).then(function(response) {
 			if(response) { 
 				console.log(response.data);
 				$scope.instagram[index].INSTAGRAM_IMG = response.data.thumbnail_url;
 				console.log(index + ": " + $scope.instagram[index].INSTAGRAM_IMG);
 			} else  {
 				console.log("No hay datos");
 			}
 		}, function(response) {
 			console.log("Error al generar petición: " + response);
 		});
 	}

 	$scope.get_imagenes = function (){
 		var http_request = {
 			method: 'GET',
 			headers: {
    				'token': my_token
				},
 			url: global_apiserver + "/public/website/instagram/"
 		};
 		$http(http_request).then(function(response) {
 			// $('#universal').val("");
 			if(response) { 
 				$scope.instagram = response.data.data;
 				for (var i = 0; i < $scope.instagram.length; i++) {
 					get_url_img($scope.instagram[i].INSTAGRAM_LINK, i);
 				}
 				console.log("insta");
 				console.log($scope.instagram);
 			} else  {
 				console.log("No hay datos");
 			}
 		}, function(response) {
 			console.log("Error al generar petición: " + response);
 		});
 	}	

 }]);
