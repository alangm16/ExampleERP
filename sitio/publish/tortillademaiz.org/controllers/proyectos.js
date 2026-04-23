app.controller("ver_proyecto", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
	
	$scope.obj_registro = {};
	$scope.obj_comments =={};
	$scope.articulo = {};
	$scope.here = "";
	$scope.imagenes = [];
	var titulo = "Lee nuestro nuevo artículo en el siguiente enlace"; 
	var orden_img = 0;
	var orden_max = 0;
	var imagenes = {};
	$scope.articuloCatUbi = {};

 	// Inicializa GUI
 	$scope.init = function () {
 		$scope.here = window.location.href;
 		$scope.llena_proyecto();
 		console.log("Angular ok :)");	
 		$("iframe").css( "width", "95%" );
 		$("iframe").css( "margin", "10px" );
 		$("iframe").css( "height", "230px" );
 		$("#descripcion").contents().css("line-height", "16px");

 		var http_request = {
 			method: 'GET',
 			url: global_apiserver + "/public/directorio-maiz/proyecto/fotos/?proyecto=" + $("#id-proyecto").attr("key"),
 			headers: {
				'token': global_token,
			},
 		};
 		$http(http_request).then(async function(response) {
 			if(response) { 
		  		imagenes = response.data.data;
		  		// imagenes.push({ORDEN:0, IMAGEN:$scope.articulo.IMAGEN_PRINCIPAL});
		 		//console.log(imagenes.length);
		 		//console.log(imagenes);
		 		$scope.imagenes = imagenes;
		 	//	console.log($scope.imagenes);
		 		setTimeout(() => {
		 			$scope.initSlick();
		 		},1000);
		 		orden_max = imagenes.length-1;
		 	}
		 	else {
		  		console.log("No hay datos");
		  	}
		}, function(response) {
		  	console.log("Error al generar petición: " + response);
		});
		
 	}

 	$scope.initSlick = function() {
 		$(".proyectos-carrusel").slick({
 			dots: true,
 			slidesToShow: 1,
 			centerPadding: '0px',
 			adaptiveHeight: true,
 			autoplay: true,
 			infinite: true,
  			autoplaySpeed: 2000,
  			speed: 500,
 			prevArrow: '<a href="" class="slick-prev" style="left: 8px; z-index:3"><i id="btn-img-left" class="fa fa-chevron-left" style="color: #f7f2f3; font-size: 15px"></i></a>',
			nextArrow: '<a herf="" class="slick-next" style="right: -1px; z-index:3"><i id="btn-img-right" class="fa fa-chevron-right" style="color: #f7f2f3; font-size: 15px"></i></a>',
 		});
 	}

 	$scope.img_left = function(){
 		orden_img--;
 		if (orden_img < 0) { orden_img = orden_max;}
 		$("#img-proyecto").attr("src",global_public_repo+"/foto_proyecto/"+imagenes[orden_img].IMAGEN);
 	}

	$scope.img_right = function(){
 		orden_img++;
 		if (orden_img > orden_max) { orden_img = 0;}
 		$("#img-proyecto").attr("src",global_public_repo+"/foto_proyecto/"+imagenes[orden_img].IMAGEN);
	}

 	$scope.redireccionar = function(link, id) {
 		var http_request = {
 			method: 'GET',
 			headers: {
				'token': global_token,
			},
 			url: global_apiserver + "/public/publicidad/anuncio/click/?id=" + id,
 		};
 		$http(http_request).then(function(response) {
 			//console.log(response);
 			if(response.data.response == "ok") { 
 				window.open(link, '_blank');
 			} else {
 				console.log("No hay datos");
 			}
 		}, function(response) {
 			console.log("Error al generar petición: " + response);
 		});
 	}

 	$scope.llena_proyecto = function () {
 		var http_request = {
 			method: 'GET',
 			url: global_apiserver + "/public/directorio-maiz/proyecto/?proyecto=" + id_proyecto,
 			headers: {
				'token': global_token,
			},
 		};
 		$http(http_request).then(async function(response) {
 			if(response) { 
		  	//	console.log(response.data);
		  		$scope.articulo = response.data.data;
		  		//$scope.etiquetas = $scope.articulo.ETIQUETAS.split(",");
		  		titulo = $scope.articulo.NOMBRE_PROYECTO;
		  		$scope.traer_categorias_ubicaciones();
		  	}
		  	else {
		  		console.log("No hay datos");
		  	}
		  }, function(response) {
		  	console.log("Error al generar petición: " + response);
		  });
 	}

 	$scope.share_f = function(){
 		url = window.location.href;
 		FB.init({
 			appId      : '259557592009019',
 			cookie     : true,
 			xfbml      : true,
 			version    : 'v4.0'
 		});
 		FB.ui({
 			method: 'share',
 			href: url
 		}, function(response){});
 	}


 	$scope.share_t = function(){
 		share_twitter ="https://twitter.com/intent/tweet?url="+$scope.here +"&amp;text=" + titulo;
		window.open(share_twitter,'_blank'); 	
		//console.log(share_twitter);	
 	}


 	$scope.share_w = function(){
 		share_whatsapp = "whatsapp://send?text="+$scope.here;
 		window.open(share_whatsapp,'_blank'); 
 	}


 	$scope.btn_suscribir = function(){
 		// console.log($scope.obj_suscriptor);
 		$scope.obj_suscriptor.NOTAS = $('input:checkbox:checked').map( function () {
		    return $(this).val();
		}).get().join();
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
		  		//console.log(response.data);
		  		$scope.articulo = response.data.data;
		  		window.open("../gracias-por-suscribirte","_self")
		  	}
		  	else {
		  		console.log("No hay datos");
		  		alert("Hubo un error al intentar suscribirte, por favor ponte en contacto con el administrador del sitio");
		  	}
		  }, function(response) {
		  	console.log("Error al generar petición: " + response);
		  	alert("Hubo un error al intentar suscribirte, por favor ponte en contacto con el administrador del sitio");
		  });
    }
        	
     $scope.traer_categorias_ubicaciones = async function () {
     		var http_request = {
     			method: 'GET',
     			url: global_apiserver + "/public/directorio-maiz/proyecto/cat_ubi/?proyecto=" + id_proyecto,
     			headers: {
    				'token': global_token,
    			},
     		};
     		await $http(http_request).then(async function(response) {
     			if(response) { 
    		  		//console.log(response.data);
    		  		$scope.articuloCatUbi = response.data.data;
    		  	}
    		  	else {
    		  		console.log("No hay datos");
    		  	}
    		  }, function(response) {
    		  	console.log("Error al generar petición: " + response);
    		  });
			if(global_categoria && global_ubicacion) {
				await $scope.get_id_categroria_n2(global_categoria);
				await $scope.get_id_ubicacion_n2(global_ubicacion);
				return;
			}
			else if(global_categoria) {
				await $scope.get_id_categroria_n2(global_categoria);
				return;
			}
			else if(global_ubicacion) {
				await $scope.get_id_ubicacion_n2(global_ubicacion);
				return;
			}
     	}

	$scope.get_id_categroria_n2 = function(nombre) {
		var http_request = {
			method: 'GET',
			url: global_apiserver + "/public/directorio-maiz/cat_n2_by_nombre/?nombre=" + nombre,
			headers: {
			   'token': global_token,
		   },
		};
		$http(http_request).then(async function(response) {
			if(response) { 
			//	console.log(response);
				$scope.articuloCatUbi.NOMBRE_CATEGORIA_N1 = response.data.id ? response.data.id : nombre;
			 }
			 else {
				 console.log("No hay datos");
				 
			 }
		 }, function(response) {
			 console.log("Error al generar petición: " + response);
		 });
		 
	}
	$scope.get_id_ubicacion_n2 = function(nombre) {
		var http_request = {
			method: 'GET',
			url: global_apiserver + "/public/directorio-maiz/ubi_n2_by_nombre/?nombre=" + nombre,
			headers: {
			   'token': global_token,
		   },
		};
		$http(http_request).then(async function(response) {
			if(response) { 
				//console.log(response);
				if(response.data.data.id) {
					$scope.articuloCatUbi.ID_UBICACION_N2 = response.data.data.id;
					$scope.articuloCatUbi.NOMBRE_UBICACION_N2 = nombre;
				}
			 }
			 else {
				 console.log("No hay datos");
			 }
		 }, function(response) {
			 console.log("Error al generar petición: " + response);
		 });
	}
 }]);