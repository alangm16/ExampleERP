app.controller("carrito_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.cantidad_en_bolsa = 0;
	$scope.subtotal = 0;
	$scope.producto_en_carrito = false;

 	// Inicializa GUI
 	$scope.init = function () {
 		// console.log("AngularJS en Carrito OK");
 		if (!localStorage.getItem("carrito")) {
		  localStorage.setItem("carrito", JSON.stringify({}));
		}
 	}

 	$scope.validar_producto_en_carrito = function(id_producto) {
 		if (localStorage.getItem("carrito")) {
 			var carrito = JSON.parse(localStorage.getItem('carrito'));
 			if (carrito[id_producto] != null) {
 				$scope.producto_en_carrito = true;	
 			}
 		}
 	}

 	$scope.draw_span_agregados = function () {
 		// console.log("AngularJS en Carrito OK");
 		var carrito = JSON.parse(localStorage.getItem('carrito'));

 		$.each( carrito, function( key, value ){
		    $("#span-bolsa-"+key).show();
		});
 	}

 	$scope.draw_header_carrito = function () {
 		// console.log("AngularJS en Carrito OK");
 		var carrito = JSON.parse(localStorage.getItem('carrito'));


 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/ecommerce/carrito/",
 			headers: {
				'token': "febf223057560049f278c5666b4a01a4",
			},
			data:  JSON.stringify(Object.keys(carrito))
 		};
 		$http(http_request).then(function(response) {
			if(response) { 
				// console.log(response.data);
				var subtotal = 0;
				$scope.cantidad_en_bolsa = response.data.data.length;

				$("#ul-carrito-header").html("");
				$("#ul-carrito-mobile-header").html("");

				$.each( response.data.data, function( i, value ){
				    var strHtml = `<li class="kreen-mini-cart-item mini_cart_item">
		                <a class="remove remove_from_cart_button btn_eliminar_de_carrito" key="`+value.ID+`">×</a>
		                <a href="` +ref_rel+`producto/` + value.PERMALINK+`">
		                    <img src="`+global_reposerver + `/public/` + value.IMAGEN+`" class="attachment-kreen_thumbnail size-kreen_thumbnail" alt="img" width="600" height="778">`+value.NOMBRE+`
		                </a>
		                <span class="quantity">
		                	`+carrito[value.ID]+` × 
		                	<span class="kreen-Price-amount amount">
		                		<spanclass="kreen-Price-currencySymbol">$</span>
		                		`+value.PRECIO+`
		                	</span>
		                </span>
		            </li>`;

		            $("#ul-carrito-header").append(strHtml);
		            $("#ul-carrito-mobile-header").append(strHtml);

		            subtotal += value.PRECIO_FLOAT * carrito[value.ID];
				});

				$scope.subtotal = subtotal;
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
 		var carrito = JSON.parse(localStorage.getItem('carrito'));


 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/ecommerce/carrito/",
 			headers: {
				'token': "febf223057560049f278c5666b4a01a4",
			},
			data:  JSON.stringify(Object.keys(carrito))
 		};
 		$http(http_request).then(function(response) {
			if(response) { 
				// console.log(response.data);
				var subtotal = 0;
				$scope.cantidad_en_bolsa = response.data.data.length;

				$("#tbody-carrito-checkout").html("");
				// $("#ul-carrito-mobile-header").html("");

				$.each( response.data.data, function( i, value ){
					var total_producto = value.PRECIO_FLOAT * carrito[value.ID];
                    var strHtml = `<tr class="cart_item">
                                        <td class="product-name" width="85%">
                                            `+value.NOMBRE+`&nbsp; <strong class="product-quantity">×
                                            `+carrito[value.ID]+`</strong></td>
                                        <td class="product-total">
                                            <span class="kreen-Price-amount amount"><span
                                                    class="kreen-Price-currencySymbol">$</span>`+total_producto+`</span></td>
                                    </tr>`;

		    		$("#tbody-carrito-checkout").append(strHtml);
		      
		            subtotal += value.PRECIO_FLOAT * carrito[value.ID];
				});

				$scope.subtotal = subtotal;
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

 	$scope.draw_carrito = function () {
 		// console.log("AngularJS en Carrito OK");
 		var carrito = JSON.parse(localStorage.getItem('carrito'));


 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/ecommerce/carrito/",
 			headers: {
				'token': "febf223057560049f278c5666b4a01a4",
			},
			data:  JSON.stringify(Object.keys(carrito))
 		};
 		$http(http_request).then(function(response) {
			if(response) { 
				// console.log(response.data);
				var subtotal = 0;
				$scope.cantidad_en_bolsa = response.data.data.length;

				$("#tbody-carrito").html("");
				// $("#ul-carrito-mobile-header").html("");

				$.each( response.data.data, function( i, value ){
					var total_producto = value.PRECIO_FLOAT * carrito[value.ID];
				    var strHtml = `<tr class="kreen-cart-form__cart-item cart_item">
                                    <td class="product-remove">
                                        <a class="remove btn_eliminar_de_carrito" aria-label="Remove this item" key="`+value.ID+`">×</a></td>
                                    <td class="product-thumbnail">
                                        <a><img
                                                src="`+global_reposerver + `/public/` + value.IMAGEN+`"
                                                class="attachment-kreen_thumbnail size-kreen_thumbnail"
                                                alt="img" width="600" height="778"></a></td>
                                    <td class="product-name" data-title="Product">
                                        <a>`+value.NOMBRE+`</a></td>
                                    <td class="product-price" data-title="Price">
                                        <span class="kreen-Price-amount amount"><span
                                                class="kreen-Price-currencySymbol">$</span>`+value.PRECIO+`</span></td>
                                    <td class="product-quantity" data-title="Quantity">
                                        <div class="quantity">
                                            <span class="qty-label">Cantidad:</span>
                                            <div class="control">
                                                <a class="btn-number qtyminus cantidad-menos">-</a>
                                                <input type="text"
                                                       value="`+carrito[value.ID]+`" title="Qty" class="input-qty input-text qty text">
                                                <a class="btn-number qtyplus cantidad-mas">+</a>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="product-subtotal" data-title="Total">
                                        <span class="kreen-Price-amount amount"><span
                                                class="kreen-Price-currencySymbol">$</span>`+total_producto+`</span></td>
                                </tr>`;

		    		$("#tbody-carrito").append(strHtml);
		      
		            subtotal += value.PRECIO_FLOAT * carrito[value.ID];
				});

				$scope.subtotal = subtotal;
				listener_btn_eliminar_de_carrito()

				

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

 	$scope.agregar_a_carrito = function(id_producto){
 		// console.log("Agregar a carrito producto: " + id_producto);
 		var carrito = JSON.parse(localStorage.getItem('carrito'));

 		if (carrito[id_producto] != null) {
 			carrito[id_producto] += 1;
 		}
 		else{
 			carrito[id_producto] = 1;
 		}
 		localStorage.setItem("carrito", JSON.stringify(carrito));
 		document.location.reload(true);
 	}
 	

 	function listener_btn_eliminar_de_carrito(){
 		$( ".btn_eliminar_de_carrito" ).click(function() {
			// console.log("Eliminar de carrito producto: " + $(this).attr("key"));
			var carrito = JSON.parse(localStorage.getItem('carrito'));

			delete carrito[$(this).attr("key")];

			localStorage.setItem("carrito", JSON.stringify(carrito));

			document.location.reload(true);
		});
 	}

 }]);
