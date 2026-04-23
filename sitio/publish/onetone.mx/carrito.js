app.controller("carrito_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.cantidad_en_carrito = 0;
	$scope.subtotal = 0;

 	// Inicializa GUI
 	$scope.init = function () {
 		 //console.log("AngularJS en Carrito :)");

 		if (!localStorage.getItem("carrito-fhat")) {
		  localStorage.setItem("carrito-fhat", JSON.stringify({}));
		}
		
 	}

 	$scope.draw_span_agregados = function () {
 		// console.log("AngularJS en Carrito OK");
 		var carrito = JSON.parse(localStorage.getItem('carrito-fhat'));
 		
 		/* $.each( carrito, function( key, value ){
		    $("#span-carrito-"+key).show();
		}); */
 	}

 	$scope.draw_header_carrito = function () {
 		// console.log("AngularJS en Carrito OK");
 		var carrito = JSON.parse(localStorage.getItem('carrito-fhat'));
 		console.log(carrito);

 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/ecommerce/carrito_variantes/",
 			headers: {
				'token': "e2bf1ec26fd48fca797d110f7a6665ed",
			},
			data:  JSON.stringify(Object.keys(carrito))
 		};
 		$http(http_request).then(function(response) {
 			//console.log(response);
			if(response.data) { 
				//console.log(response.data.data);
				Object.values(carrito).forEach(element => $scope.cantidad_en_carrito += element);

				$("#ul-carrito-header").html("");
				$("#ul-carrito-mobile-header").html("");

				$.each( response.data.data, function( i, value ){

		            var strHtml = `	<div class="single-item-function-1">
					                    <div class="single-item d-flex justify-content-between mb-4">
					                        <div class="item-left d-flex">
					                        	<a href="` +ref_rel+`producto/` + value.ID_PRODUCTO+`">
					                            	<div class="item-image image-1" style="background-image: url(`+global_reposerver + `/public/` + value.IMAGEN +`);"></div>
					                            </a>
					                            <div class="item-name align-self-center">
					                            	<a href="` +ref_rel+`producto/` + value.ID_PRODUCTO+`">
					                                	<h6 class="principal">`+ value.NOMBRE_VARIANTE +`</h6>
					                                	`+ carrito[value.ID] +` ítem(s)
					                                </a>
					                            </div>
					                        </div>
					                        <div class="item-right d-flex align-items-center">
					                            <div class="item-price">
					                                <h6 class="principal">$`+ carrito[value.ID]*value.PRECIO +`</h6>
					                            </div>
					                            <div class="item-icon trash-icon-1 btn_eliminar_de_carrito" key="`+value.ID+`">
					                                <i class="fa fa-trash-o"></i>
					                            </div>
					                        </div>
					                    </div>
					                </div>`;

		            $("#ul-carrito-header").append(strHtml);
		            $("#ul-carrito-mobile-header").append(strHtml);

					$scope.subtotal += value.PRECIO * carrito[value.ID];;
				});
		        
				listener_add_carrito();
				listener_btn_eliminar_de_carrito();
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

 	$scope.draw_carrito_checkout = function () {
 		// console.log("AngularJS en Carrito OK");
 		var carrito = JSON.parse(localStorage.getItem('carrito-fhat'));

 		console.log(JSON.stringify(Object.keys(carrito)));
 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/ecommerce/carrito_variantes/",
 			headers: {
				'token': "e2bf1ec26fd48fca797d110f7a6665ed",
			},
			data:  JSON.stringify(Object.keys(carrito))
 		};
 		$http(http_request).then(function(response) {
			if(response) { 
				// console.log(response.data);
				var subtotal = 0;
				Object.values(carrito).forEach(element => $scope.cantidad_en_carrito += element);

				$("#tbody-carrito-checkout").html("");
				// $("#ul-carrito-mobile-header").html("");

				$.each( response.data.data, function( i, value ){
					var total_producto = value.PRECIO * carrito[value.ID];
					var strHtml = `<div class="single-cart d-flex justify-content-between mb-5">
                                        <div class="cart-left d-flex" style="width: 300px;">
                                        	<a href="` +ref_rel+`producto/` + value.ID_PRODUCTO+`">
                                            	<div class="cart-image image1" style="background-image: url(`+global_reposerver + `/public/` + value.IMAGEN+`);"></div>
                                            </a>
                                            <div class="cart-text">
                                            	<a href="` +ref_rel+`producto/` + value.ID_PRODUCTO+`">
                                               		<h4 class="principal">`+value.NOMBRE_VARIANTE+`</h4>
                                               	</a>
                                            </div>
                                        </div>
                                        <div class="cart-center align-self-center">
                                            <div class="cart-quantity">
                                                <ul>
                                                    <li><span><i key="`+value.ID+`" class="ti-minus"></i></span></li>
                                                    <li><span class="principal" id="quantity-`+value.ID+`">`+carrito[value.ID]+`</span></li>
                                                    <li><span><i key="`+value.ID+`" class="ti-plus"></i></span></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="cart-right d-flex align-self-center">
                                            <div class="cart-price">
                                                <h4 class="principal">$`+total_producto+`</h4>
                                            </div>
                                            <div class="cart-icon mr-120 btn_eliminar_de_carrito" key="`+value.ID+`">
                                                <img src="assets/img/cart-tab-page/icon-1.png" alt="">
                                            </div>
                                        </div>
                                  </div> `;

		    		$("#tbody-carrito-checkout").append(strHtml);
		      
		            subtotal += value.PRECIO * carrito[value.ID];
				});

				$scope.subtotal = subtotal;
				listener_add_carrito();
				listener_btn_eliminar_de_carrito();
				listener_mas();
				listener_menos();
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

 	$scope.agregar_a_carrito = function(id_producto,cantidad){
 		console.log("Agregar a carrito producto: " + id_producto);
 		var carrito = JSON.parse(localStorage.getItem('carrito-fhat'));
 		//console.log(carrito);

 		if (carrito[id_producto] != null) {
 			carrito[id_producto] += cantidad;
 		}
 		else{
 			carrito[id_producto] = cantidad;
 		}
 		localStorage.setItem("carrito-fhat", JSON.stringify(carrito));
 		document.location.reload(true);
 	}

 	function listener_add_carrito(){
 		$(".add-carrito").click(function(){
 			var id_producto = $(this).attr("variant");
 			if ($(this).attr("cantidad")) {
 				var cantidad = parseInt($(this).attr("cantidad"));
 			} else {
 				var cantidad = 1;
 			}
 			var carrito = JSON.parse(localStorage.getItem('carrito-fhat'));
	 		//console.log(carrito);

	 		if (carrito[id_producto] != null) {
	 			carrito[id_producto] += cantidad;
	 		}
	 		else{
	 			carrito[id_producto] = cantidad;
	 		}
	 		localStorage.setItem("carrito-fhat", JSON.stringify(carrito));
	 		document.location.reload(true);
 		});
 	}

 	function listener_btn_eliminar_de_carrito(){
 		$( ".btn_eliminar_de_carrito" ).click(function() {
			//console.log("Eliminar de carrito producto: " + $(this).attr("key"));
			var carrito = JSON.parse(localStorage.getItem('carrito-fhat'));

			delete carrito[$(this).attr("key")];

			localStorage.setItem("carrito-fhat", JSON.stringify(carrito));

			document.location.reload(true);
		});
 	}

 	function listener_mas(){
 		$( ".ti-plus" ).click(function() {
 			var id = "#quantity-"+$(this).attr("key");
 			$(id).text(parseInt($(id).text())+1);
 			$scope.agregar_a_carrito($(this).attr("key"),1);
 		});
 	}

 	function listener_menos(){
 		$( ".ti-minus" ).click(function() {
 			var id = "#quantity-"+$(this).attr("key");
 			if ($(id).text() >= 2) {
 				$(id).text(parseInt($(id).text())-1);
 				var carrito = JSON.parse(localStorage.getItem('carrito-fhat'));
		 		carrito[$(this).attr("key")] -= 1;
		 		localStorage.setItem("carrito-fhat", JSON.stringify(carrito));
		 		document.location.reload(true);
		 	}
 		});
 	}

 }]);
