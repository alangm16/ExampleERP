app.controller("ver_articulo", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
	
	$scope.obj_registro = {};
	$scope.obj_documento = {};
	$scope.obj_comments ={};
	$scope.test = "Hola :)";

 	// Inicializa GUI
	$scope.init = function () {
		var http_request = {
			method: 'GET',
			url: "http://codeart.mx/dev/cleverblog/api/articulos/get_article_by_id/?id="+global_id_documento,
		};
		$http(http_request).then(function(response) {
			if(response) { 
		  		console.log(response.data);
			    $scope.obj_documento = response.data;
			}
			else {
			    console.log("No hay datos");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});
		var http_request = {
			method: 'GET',
			url: "http://codeart.mx/dev/cleverblog/api/comentarios/get_article_comments/?id="+global_id_documento,
		};
		$http(http_request).then(function(response) {
			if(response) { 
		  		console.log(response.data);
			    $scope.obj_comments = response.data;
			}
			else {
			    console.log("No hay datos");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});

		}


	$scope.btn_guardar = function(){		
		$scope.obj_registro.ID_ARTICULO= global_id_documento;
	 	var http_request = {
	    	method: 'POST',
	        url: "http://codeart.mx/dev/cleverblog/api/comentarios/insert_comentarios/",
	        data: angular.toJson($scope.obj_registro)
	    };
	    $http(http_request).then(function(response) {
	      if(response.data) { 
	      	console.log(response);
	      	 $window.location.reload();
	        if (response.data.resultado == "ok") {
	           //notify("Éxito", "Se han guardado los cambios", "success");
	           custom_notify("success", "¡Bien!", "Se han guardado los cambios correctamente");
	           $('#modal-registro').attr("closing", "force_closing");
	           $('#modal-registro').modal('hide');
	        }
	        else if (response.data.resultado == "invalido"){
	        	custom_notify("warning", "Advertencia", response.data.mensaje);
	          	console.log(response.data);
	        }
	        else if (response.data.resultado == "error"){
	          custom_notify("error", "Error", response.data.mensaje);
	          console.log(response.data);
	        }
	      } 
	      else  {
	        console.log("No hay datos");
	      }
	    },function(response) {
	      console.log(response);
	    });
	}

}]);