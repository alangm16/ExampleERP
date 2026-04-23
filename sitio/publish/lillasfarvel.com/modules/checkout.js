app.controller("checkout_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_orden = {};

 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OK");
 		$scope.obj_orden.PAIS = "México";
 	}


 	$scope.btn_aplicar_cupon = function(){
 		var http_request = {
 			method: 'GET',
 			url: global_apiserver + "/public/ecommerce/cupon/?cupon="+$("#txtCupon").val(),
 			headers: {
				'token': "febf223057560049f278c5666b4a01a4",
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
					var subtotal = parseFloat($("#btn_ordenar").attr("subtotal"));
					var descuento = 0;


					if (subtotal >= parseFloat(cupon.MINIMO_COMPRA)) {

						$scope.obj_orden.CUPON = cupon.CUPON;

						var total = parseFloat($("#btn_ordenar").attr("subtotal"));

						if (cupon.TIPO == "cantidad") {
							descuento = cupon.VALOR;
							total = total - descuento;
							$("#span-descuento").html('<span class="kreen-Price-currencySymbol">$</span>' + descuento.toString());
							$("#tr-descuento").show();
							$("#span-total").html('<span class="kreen-Price-currencySymbol">$</span>' + total.toString());
							$("#msj-cupon").html("Cupón aplicado. -$" + cupon.VALOR.toString());
						}
						else if (cupon.TIPO == "porcentaje"){
							descuento = subtotal * (cupon.VALOR / 100);
							total = total - descuento;
							$("#span-descuento").html('<span class="kreen-Price-currencySymbol">$</span>' + descuento.toString());
							$("#tr-descuento").show();
							$("#span-total").html('<span class="kreen-Price-currencySymbol">$</span>' + total.toString());
							$("#msj-cupon").html("Cupón aplicado. -" + cupon.VALOR.toString() + "%");
						}
					}
					else{
						$("#msj-cupon").html("El mínimo de compra para este cupón es de $" + cupon.MINIMO_COMPRA);
					}

					
					console.log(response.data);
					console.log($("#btn_ordenar").attr("subtotal"));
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


 	$scope.btn_crear_orden = function(){
 		$scope.obj_orden.PAGO_CON = "MercadoPago";
 		$scope.obj_orden.PRODUCTOS = localStorage.getItem("carrito");
 		var costos_extra = [];
 		if ($("#op-envio-normal:checked").length) {
 			costos_extra.push("envio-normal");
 		}
 		else if ($("#op-envio-express:checked").length){
 			costos_extra.push("envio-express");
 		}
 		if ($("#op-envio-regalo:checked").length) {
 			costos_extra.push("regalo");	
 		}
 		$scope.obj_orden.COSTOS_EXTRA = JSON.stringify(costos_extra);
 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/ecommerce/ordenar/",
 			headers: {
				'token': "febf223057560049f278c5666b4a01a4",
			},
			data:  JSON.stringify($scope.obj_orden)
 		};
 		$http(http_request).then(function(response) {
			if(response) { 
				console.log(response.data);
				if (response.data.response == "success") {
					// alert("./pagar?orden="+response.data.id);
					localStorage.setItem("carrito", JSON.stringify({}));
					location.href = "./pagar?orden="+response.data.id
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

 }]);
