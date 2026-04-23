app.controller("buscador_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){


 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OK");
 		$( "body" ).addClass( "shop-page" );
 		$("#header").css("background-color","white");
 		$("#header").css("position","relative");
 		$("#header").css("border-style","solid");
 		$("#header").css("border-color","white white var(--main-color-one) white");
 		listener_change_size();
 	}

 	function listener_change_size() {
 		$("li").click(function(){
 			var key = $(this).attr("key");
			// If this isn't already active
			if (!$(this).hasClass("active")) {
			// Remove the class from anything that is active
				$(".sizes_"+key+".active").removeClass("active");
			    // And make this active
			    $(this).addClass("active");
			    $("#add-carrito-"+key).attr("variant",$(this).attr("variant"));
			}
		});
 	}

 	$scope.cambiar_categoria = function (categoria, actual) {
 		if (categoria == actual) {
 			var params = { b:$("#txt-busqueda").val(), p1:$("#pmin").html().replace("$", "").trim(), p2:$("#pmax").html().replace("$", "").trim() };
 		} else {
			var params = { b:$("#txt-busqueda").val(), c:categoria, p1:$("#pmin").html().replace("$", "").trim(), p2:$("#pmax").html().replace("$", "").trim() };
 		}

 		var str = jQuery.param( params );

 		location.href = "./productos?" + str;
 	}

 	$scope.reelanzar_busqueda = function () {
 		var params = { b:$("#txt-busqueda").val(), c:$("#chk-categorias:checked").val(), p1:$("#pmin").val().substring(2, 10), p2:$("#pmax").val().substring(2, 10)};
		var str = jQuery.param( params );
		//console.log(str);
		location.href = "./productos?" + str;
	}

 }]);
