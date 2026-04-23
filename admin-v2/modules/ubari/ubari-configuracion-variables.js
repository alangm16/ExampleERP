axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data: {
		vista_nueva_configuracion: true,
        id: null,
		precio_m2: '0.00',
        apartado: '0.00',
        enganche: '0.00',
        anualidad1: '0.00',
        anualidad2: '0.00',
	},
	mounted: function () {
		this.obtener_configuracion();
		//input masks
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus:false });
        $(".txt-porcentaje").inputmask({ alias : "currency", prefix: '', min: 0, max: 100, rightAlign: false, allowMinus:false});
	},
	methods: {
		obtener_configuracion: function () {
			axios
			.get(GLOBAL_APISERVER + '/private/ubari/configuracion/')
			.then(response => {
                console.log(response);
				if(response.data.response === "error") return;
                this.vista_nueva_configuracion = false;
				let { ID, PRECIO_M2, APARTADO, ENGANCHE, ANUALIDAD_1, ANUALIDAD_2} = response.data.data;
                this.id = ID;
                this.precio_m2 = PRECIO_M2;
                this.apartado = APARTADO;
                this.enganche = ENGANCHE;
                this.anualidad1 = ANUALIDAD_1;
                this.anualidad2 = ANUALIDAD_2;
			})
			.catch(e => {
				console.log(e);
			})
		},
		guardar_configuracion: function (opcion) {
			let th = this;
			let post_data = {
            	PRECIO_M2: parseFloat(this.precio_m2.replace("," , "")),
            	APARTADO: parseFloat(this.apartado.replace("," , "")),
            	ENGANCHE: parseFloat(this.enganche.replace("," , "")),
            	ANUALIDAD_1: parseFloat(this.anualidad1.replace("," , "")),
            	ANUALIDAD_2: parseFloat(this.anualidad2.replace("," , "")),
            }
            
            if(post_data.PRECIO_M2 <= 0) return toastr.error("El precio debe ser mayor a 0");
            if(post_data.APARTADO < 0) return toastr.error("El apartado debe ser mayor a 0");
            if(post_data.ENGANCHE <= 0) return toastr.error("El enganche debe ser mayor a 0");
            if(post_data.ANUALIDAD_1 < 0) return toastr.error("La Anualidad 1 debe ser mayor o igual a 0");
            if(post_data.ANUALIDAD_2 < 0) return toastr.error("La Anualidad 1 debe ser mayor o igual a 0");
            
            axios
            	.post(GLOBAL_APISERVER + '/private/ubari/configuracion/', post_data)
            	.then(response => {
            		 if(response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Configuración Guardada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
                            }
                        })
                    }
                    else {
                        toastr.error(response.data.message);
                    }
            	})
            	.catch(error => {
            		console.log(error);	
            	})
		},
		editar_configuracion: function (opcion) {
			let th = this;
			let put_data = {
                ID: this.id,
				PRECIO_M2: parseFloat(this.precio_m2.replace("," , "")),
                APARTADO: parseFloat(this.apartado.replace("," , "")),
                ENGANCHE: parseFloat(this.enganche.replace("," , "")),
                ANUALIDAD_1: parseFloat(this.anualidad1.replace("," , "")),
                ANUALIDAD_2: parseFloat(this.anualidad2.replace("," , "")),
            }
            if(put_data.PRECIO_M2 <= 0) return toastr.error("El precio debe ser mayor a 0");
            if(put_data.APARTADO < 0) return toastr.error("El apartado debe ser mayor a 0");
            if(put_data.ENGANCHE <= 0) return toastr.error("El enganche debe ser mayor a 0");
            if(put_data.ANUALIDAD_1 < 0) return toastr.error("La Anualidad 1 debe ser mayor o igual a 0");
            if(put_data.ANUALIDAD_2 < 0) return toastr.error("La Anualidad 2 debe ser mayor o igual a 0");

            axios
            	.put(GLOBAL_APISERVER + '/private/ubari/configuracion/', put_data)
            	.then(response => {
            		 if(response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Configuración Actualizada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
                            }
                        })
                    }
                    else {
                        toastr.error(response.data.message);
                    }
            	})
            	.catch(error => {
            		console.log(error)
            	})
		},
		opciones: function(opcion) {
    		//Actualizar y Seguir
    		if(opcion === 1) { return this.obtener_configuracion(); }

	    	//Guardar/Actualizar y Agregar Nuevo
    		if(opcion === 2) { return location.href ="./?view=ubari-configuracion-variables&menu=ubari-configuracion-variables"; }
    	
	    	//Guardar/Actualizar y Salir
    		if(opcion === 3) { location.href ="./?view=ubari-lotes&menu=ubari-lotes"; }
    	}
	},
	
});