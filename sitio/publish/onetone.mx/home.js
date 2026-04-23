app.controller("home_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
	$scope.obj_suscriptor = {};
	var my_token = "e2bf1ec26fd48fca797d110f7a6665ed";
	var width = $(window).width();

	// Inicializa GUI
 	$scope.init = function () {
 		 console.log("AngularJS OK home");
 		 $( "body" ).addClass( "home-page-2" );	
 		 $("#video").css("width", width);
 		 //$(".header-item").css("color","white");
 		 //$("#logo").attr("src",ref_rel+"assets/img/from-here-and-there/logo-2.png");
 		 listener_suscribir();
 	}

 	function listener_suscribir(){
		$( "#suscribir" ).click(function() {
			$scope.obj_suscriptor.EMAIL = $("#txt-email").val();
			console.log($scope.obj_suscriptor.EMAIL);
	 		var http_request = {
	 			method: 'POST',
	 			url: global_apiserver + "/public/website/subscriptor/",
	 			headers: {
					'token': global_token,
				},
				data: $scope.obj_suscriptor
	 		};
	 		$http(http_request).then(function(response) {
	 			if(response) { 
			  		console.log(response.data);
			  		if (response.data.response == "success") {
			  			alert("Gracias por suscribirte");
			  		} else {
			  			alert("Correo ya suscrito");
			  		}
			  		//window.open("../gracias-por-suscribirte","_self")
			  	}
			  	else {
			  		console.log("No hay datos");
			  		alert("Hubo un error al intentar suscribirte, por favor ponte en contacto con el administrador del sitio");
			  	}
			},function(response) {
			 	console.log("Error al generar petición: " + response);
			  	alert("Hubo un error al intentar suscribirte, por favor ponte en contacto con el administrador del sitio");
			});
	    });
    }

}]);