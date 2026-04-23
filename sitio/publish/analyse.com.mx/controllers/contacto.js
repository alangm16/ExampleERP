app.controller("controller_contacto", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){


	$scope.add_subscriptor = function(){
		var http_request = {
			method: 'POST',
			url: global_apiserver + "/subscriptores/insert_subscriptor/",
			data: angular.toJson($scope.contacto),
		};
		$http(http_request).then(function(response) {
			if(response) { 
				$scope.respuesta = response.data;
				console.log(response.data);
				if (response.data.resultado == "ok") {
					//custom_notify("success", "¡Bien!", "Se han enviando tu mensaje. Te responderemos en breve.");
					alert("¡Bien! Te has subscripto correctamente. Espera nuestras noticias.");
				} else if (response.data.resultado == "invalido"){
					//custom_notify("warning", "Advertencia", response.data.mensaje);
					alert("Advertencia: " + response.data.mensaje)
					console.log(response.data);
				}
				else if (response.data.resultado == "error"){
					//custom_notify("error", "Error", response.data.mensaje);
					alert("Error " + response.data.mensaje);
					console.log(response.data);
				}
			} else {
				console.log("No hubo respuesta");
			}
		}, function(response) {
			console.log("Error al generar petición: " + response);
		});	
	}

}]);

axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        busqueda: '',
    },
    mounted:function(){
        this.init(); //init will execute at pageload
    },
    methods:{
        init:function(){
            console.log("ok VUE");
        },
        btn_contacto:function(){
            var params = "?";

            if ($("#txtNombre").val() == "") { return; }
            if ($("#txtEmail").val() == "") { return; }
            if ($("#txtMensaje").val() == "") { return; }

            params = params + "nombre=" + $("#txtNombre").val();
            params = params + "&apellidos=" +$("#txtApellidos").val();
            params = params + "&celular=" +$("#txtNumero").val();
            params = params + "&correo=" + $("#txtEmail").val();
            params = params + "&mensaje=" + $("#txtMensaje").val().replace(/\n/g, "<br/>");
            axios
                .get(
                    global_apiserver + "/public/website/sendmail/"+params
                )
                .then(response => {
                  console.log(response.data.data);
                  if (response.data.response == "ok"){
                    Swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success');
                    $("#txtNombre").val("");
                     $("#txtApellidos").val("");
                    $("#txtNumero").val("");
                    $("#txtEmail").val("");
                    $("#txtMensaje").val("");
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
        },
    },
})