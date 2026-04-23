app.controller("producto_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	var quantity = 1;
	// Inicializa GUI
	$scope.init = function () {
		console.log("AngularJS OK en producto :)");
		$( "body" ).addClass( "cart-page" );
		$("#header").css("background-color","white");
		$("#header").css("position","relative");
		$("#header").css("border-style","solid");
		$("#header").css("border-color","white white #dca378 white");
		$("#details").css('width', "3000px");
		$("#details").css('font-family', "");
		$("#details").css('font-weight', "");
		listener_change_size();
	}

	$scope.mas = function() {
		quantity = quantity+1;
		$("#quantity").text(quantity);
		$("#add_cart").attr("cantidad", quantity);
	}

	$scope.menos = function() {
		if (quantity >= 2) {
			quantity = quantity-1;
			$("#quantity").text(quantity);
		}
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
			    $("#add_cart").attr("variant",$(this).attr("variant"));
			}
		});
 	}
}]);