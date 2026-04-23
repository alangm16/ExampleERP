app.controller("propiedad_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

	$scope.obj_suscriptor;
	var my_token = "b94de417c1b1875d5b01fb2633514563";

 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OK");
 		console.log(id_propiedad);
 	}
	 $scope.btn_add_favoritos = function (_id) {
		let aux = JSON.parse(localStorage.getItem("tempItems"));
		let favoritos = JSON.parse(localStorage.getItem("favoritos"));
		let favoritosID = JSON.parse(localStorage.getItem("favoritosID"));
		if (favoritos === null) {
		  favoritos = [];
		}
		if (favoritosID === null) {
		  favoritosID = [];
		} 
		if (!inArray(_id, favoritosID)) {
		  aux.forEach((item) => {
			if (String(item.DATOS_GENERALES_PRODUCTO.ID) === String(_id)) {
			  let element = {
				id: item.DATOS_GENERALES_PRODUCTO.ID,
				image: item.DATOS_GENERALES_PRODUCTO.IMAGEN,
				name: item.DATOS_GENERALES_PRODUCTO.NOMBRE,
				price: item.DATOS_GENERALES_PRODUCTO.PRECIO,
				
			  };
			  favoritosID.push(_id);
			  localStorage.setItem("favoritosID", JSON.stringify(favoritosID));
			  favoritos.push(element);
			  localStorage.setItem("favoritos", JSON.stringify(favoritos));
			}
		  });
		} else {
		  let auxFavoritosID = [];
		  let auxFavoritos = [];
		  console.log(_id)
		  favoritosID.forEach(item =>{
			if (item !== _id) {
			  auxFavoritosID.push(item);
			}
		  })
		  favoritos.forEach(item =>{
			if (String(item.id) !== String(_id)) {
			  auxFavoritos.push(item);
			}
		  })
		  localStorage.setItem("favoritosID", JSON.stringify(auxFavoritosID));
		  localStorage.setItem("favoritos", JSON.stringify(auxFavoritos));
		}
		window.location.reload();
		$scope.barra_favoritos = JSON.parse(localStorage.getItem("favoritos"));
	  };
	 $scope.btn_add_favoritos_2 = function (_id) {
		
		let aux = JSON.parse(localStorage.getItem("tempItem"));
		let favoritos = JSON.parse(localStorage.getItem("favoritos"));
		let favoritosID = JSON.parse(localStorage.getItem("favoritosID"));
		if (favoritos === null) {
		  favoritos = [];
		}
		if (favoritosID === null) {
		  favoritosID = [];
		}
		
		if (!inArray(_id, favoritosID)) {
				
			if (aux.ID == _id) {
			  let element = {
				id: aux.ID,
				image: aux.IMAGEN,
				name: aux.NOMBRE,
				price: aux.PRECIO,
			  };
			  console.log(element);
			  favoritosID.push(_id);
			  localStorage.setItem("favoritosID", JSON.stringify(favoritosID));
			  favoritos.push(element);
			  localStorage.setItem("favoritos", JSON.stringify(favoritos));
			}
		  
		} else {
		  let auxFavoritosID = [];
		  let auxFavoritos = [];
		  console.log(_id)
		  favoritosID.forEach(item =>{
			if (item !== _id) {
			  auxFavoritosID.push(item);
			}
		  })
		  favoritos.forEach(item =>{
			if (String(item.id) !== String(_id)) {
			  auxFavoritos.push(item);
			}
		  })
		  localStorage.setItem("favoritosID", JSON.stringify(auxFavoritosID));
		  localStorage.setItem("favoritos", JSON.stringify(auxFavoritos));
		}
			window.location.reload();
		$scope.barra_favoritos = JSON.parse(localStorage.getItem("favoritos")); 
	  };
  
  
	  $scope.limpiarFavoritos = function (){
		localStorage.removeItem("favoritosID");
		localStorage.removeItem("favoritos");
		window.location.reload();
	  }
  
  
	  $scope.eliminarFavoritos = function (id){
		let favoritos = JSON.parse(localStorage.getItem("favoritos"));
		let favoritosID = JSON.parse(localStorage.getItem("favoritosID"));
		let auxFavoritosID = [];
		let auxFavoritos = [];
		favoritosID.forEach(item =>{
		  if (String(item) !== String(id)) {
			auxFavoritosID.push(item);
		  }
		})
		favoritos.forEach(item =>{
		  if (String(item.id) !== String(id)) {
			auxFavoritos.push(item);
		  }
		})
		localStorage.setItem("favoritosID", JSON.stringify(auxFavoritosID));
		localStorage.setItem("favoritos", JSON.stringify(auxFavoritos));
		window.location.reload();
	  }
	
	 $scope.btn_enviar_email = async function(){
		const email = $('#email_user').val();
		let mensaje = `Me gustaría recibir notificaciones sobre la propiedad: ${nombre_propiedad}`;
		let url = `${global_apiserver}/public/website/sendmail/?`;
		url += `nombre=&`
		url += `apellidos=&`
		url += `celular=&`
		url += `correo=${email}&`;
		url += `mensaje=${mensaje}`;
		const respEmail = await axios.get(url, { headers: { token : 'b94de417c1b1875d5b01fb2633514563' } });
		if(respEmail.data.response === 'ok') {
			Swal.fire({icon: 'info', title: '¡Excelente!', text: 'Gracias por contactarnos, te mantendremos informados.'})
		} else {
			Swal.fire({icon: 'error', title: '¡Algo salió mal!', text: 'Por favor, intente más tarde.'})
		}
	 }

	$scope.btn_agenda_cita = function(){
		var propiedad = "Propiedad de interés: <a href='http://terrafirme.com.mx/propiedad/"+id_propiedad+"'>"+id_propiedad+"</a><br/><br/>";
		var params = "?";
        if ($("#txt-nombre").val() == "") { return; }
        if ($("#txt-apellidos").val() == "") { return; }
        if ($("#txt-email").val() == "") { return; }
        /* if ($("#txt-celular").val() == "") { return; } */
        if ($("#txt-mensaje").val() == "") { return; }
        params = params + "nombre=" + $("#txt-nombre").val();
        params = params + "&apellidos=" + $("#txt-apellidos").val();
        params = params + "&correo=" + $("#txt-email").val();
		var celularValue = $("#txt-celular").val();
		if (celularValue !== "") {
			params = params + "&celular=" + celularValue;
		}
		else {
			params = params + "&celular=";
		}
		params = params + "&empresa=";
        params = params + "&mensaje=" + propiedad + $("#txt-mensaje").val().replace(/\n/g, "<br/>");
		var http_request = {
			method: 'GET',
			url: global_apiserver + "/public/website/sendmail/"+params,
			 headers: {
				'token': my_token,
			},
		};
		$http(http_request).then(function(response) {
			if(response) { 
				$scope.respuesta = response.data;
				console.log(response.data);
				if (response.data.response == "ok") {
					//custom_notify("success", "¡Bien!", "Se han enviando tu mensaje. Te responderemos en breve.");
					// window.open("./gracias-por-tu-mensaje","_self");
					alert("Gracias por tu mensaje");
					$('#name').val('');
					$('#lastname').val('');
					$('#email').val('');
					$('#telefono').val('');
					$('#message').val('');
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

	 $scope.btn_suscribir = function(){
 		// console.log($scope.obj_suscriptor);
 		$scope.obj_suscriptor.NOTAS = $('input:checkbox:checked').map( function () {
		    return $(this).val();
		}).get().join();
 		var http_request = {
 			method: 'POST',
 			url: global_apiserver + "/public/website/subscriptor/",
 			headers: {
				'token': "99e060813655a41254753b0d7d1c992a",
			},
			data: $scope.obj_suscriptor
 		};
 		$http(http_request).then(function(response) {
 			if(response) { 
		  		console.log(response.data);
		  		$scope.articulo = response.data.data;
		  		window.open("./gracias-por-suscribirte","_self")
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
