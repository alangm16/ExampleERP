app.controller("curso_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
	
	$scope.obj_registro = {};
	$scope.obj_comments =={};
	$scope.articulo = {};

 	// Inicializa GUI
	$scope.init = function () {
		$scope.get_curso();
	}

	$scope.get_curso = function(){
		var http_request = {
			method: 'GET',
			url: global_apiserver + "/cursos/get_by_id/?id="+global_id_curso,
		};
		$http(http_request).then(function(response) {
			if(response) {
		  		//console.log(response.data);
			    $scope.curso = response.data;
			    //$('#cursos_politicas').append($scope.pol);
			    //console.log($scope.curso[0].CONTENIDO);
			    $('.curso_contenido').append($scope.curso[0].CONTENIDO);
			    $('.curso_recom').append($scope.curso[0].RECOMENDACIONES);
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
	        url: global_apiserver + "/comentarios/insert_comentarios/",
	        data: angular.toJson($scope.obj_registro)
	    };
	    $http(http_request).then(function(response) {
	      if(response.data) { 
	      	//console.log(response);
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