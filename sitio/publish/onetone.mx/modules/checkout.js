app.controller("checkout_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_orden = {};

	// Inicializa GUI
 	$scope.init = function () {
 		 console.log("AngularJS OK checkout :)");
 		 console.log($("#op-envio-regalo:checked").length);
 		 $( "body" ).addClass( "cart-tab-page" );
 		 listener_continuar();
 		 $scope.obj_orden.PAIS = "México";
 		 console.log(localStorage.getItem("carrito-fhat"));
 	}

 	$scope.btn_aplicar_cupon = function(){
 		console.log($("#txtCupon").val());
 		var http_request = {
 			method: 'GET',
 			url: global_apiserver + "/public/ecommerce/cupon/?cupon="+$("#txtCupon").val(),
 			headers: {
				'token': "e2bf1ec26fd48fca797d110f7a6665ed",
			}
 		};
 		$http(http_request).then(function(response) {
 			/*
 				- Validar si cumple el mínimo de compra
				- Agregar registro de DESCUENTO después de SUBTOTAL
				- Restar descuento al TOTAL
			*/
			if(response) { 
				if (response.data.response == "success") {
					var cupon = response.data.data;
					var subtotal = parseFloat($("#continue").attr("subtotal"));
					var descuento = 0;


					if (subtotal >= parseFloat(cupon.MINIMO_COMPRA)) {

						$scope.obj_orden.CUPON = cupon.CUPON;

						var total = parseFloat($("#continue").attr("subtotal"));

						if (cupon.TIPO == "cantidad") {
							descuento = cupon.VALOR;
							total = total - descuento;
							$("#descuento").text('-$' + descuento.toString());
							$("#estimacion-subtotal").text('$' + (total+170).toString() + '.00');
							//$("#span-descuento").html('<span class="kreen-Price-currencySymbol">$</span>' + descuento.toString());
							//$("#span-total").html('<span class="kreen-Price-currencySymbol">$</span>' + total.toString());
							//$("#msj-cupon").html("Cupón aplicado. -$" + cupon.VALOR.toString());
						}
						else if (cupon.TIPO == "porcentaje"){
							descuento = subtotal * (cupon.VALOR / 100);
							total = total - descuento;
							$("#descuento").text('-$' + descuento.toString());
							$("#estimacion-subtotal").text('$' + (total+170).toString() + '.00');
							//$("#span-descuento").html('<span class="kreen-Price-currencySymbol">$</span>' + descuento.toString());
							//$("#span-total").html('<span class="kreen-Price-currencySymbol">$</span>' + total.toString());
							//$("#msj-cupon").html("Cupón aplicado. -" + cupon.VALOR.toString() + "%");
						}

						$("#cupon_valido").show();
					}
					else{
						$("#minimo_compra").html("El mínimo de compra para este cupón es de $" + cupon.MINIMO_COMPRA);
					}

					
					console.log(response.data);
					console.log($("#continue").attr("subtotal"));
				}
				else if (response.data.response == "error"){
					// alert("Error: " + response.data.message);
					$("#msj-cupon").html("No pudimos encontrar este cupón.");
					console.log(response.data);
				}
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

 	function listener_continuar(){
 		$( "#continue" ).click(function() {
			if ($(".tab-one").hasClass("active")) {
				$(".tab-one").removeClass("active");
				$(".tab-one-content").removeClass("current");
				$(".tab-one-content").removeClass("active");
				$(".tab-second-content").addClass("current");
				$(".tab-second-content").addClass("active");
				$(".tab-second").addClass("active");
			}
			else if ($(".tab-second").hasClass("active")) {
				$scope.obj_orden.PAGO_CON = "MercadoPago";
 				$scope.obj_orden.PRODUCTOS = localStorage.getItem("carrito-fhat");
 				var costos_extra = [];
 				costos_extra.push("envio-normal");
 				if ($("#op-envio-regalo:checked").length) {
		 			costos_extra.push("regalo");	
		 		}
 				$scope.obj_orden.COSTOS_EXTRA = JSON.stringify(costos_extra);
 				var http_request = {
		 			method: 'POST',
		 			url: global_apiserver + "/public/ecommerce/ordenar_variantes/",
		 			headers: {
						'token': "e2bf1ec26fd48fca797d110f7a6665ed",
					},
					data:  JSON.stringify($scope.obj_orden)
		 		};
		 		$http(http_request).then(function(response) {
					if(response) { 
						console.log($scope.obj_orden.PRODUCTOS);
						if (response.data.response == "success") {
							// alert("./pagar?orden="+response.data.id);
							localStorage.setItem("carrito", JSON.stringify({}));
							$("#orden").val(response.data.id);
							$("#validate_delivery").click();
						}
						else if (response.data.response == "error"){
							alert("Error: " + response.data.message);
							console.log(response.data);
						}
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
			
		});
 	}

}]);