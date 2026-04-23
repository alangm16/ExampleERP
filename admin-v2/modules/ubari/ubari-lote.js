axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data: {
		table: "",
		vistaNuevoLote: true,
		id_lote: null,
		nombre: "",
		manzana: "",
		lote: "",
		area: "",
		seccion: ""
	},
	mounted: function () {
		if(id_lote) {
			this.vistaNuevoLote = false;
			this.id_lote = id_lote;
			this.obtener_lote();
		}
		 //input masks
        $(".txt-metros-cuadrados").inputmask({ alias : "numeric", min: 0, rightAlign: false, groupSeparator: ',' });
        $(".txt-numero").inputmask({ alias : "numeric", min: 0, rightAlign: false, groupSeparator: ',' });
	},
	methods: {
		obtener_lote: function () {
			axios
			.get(GLOBAL_APISERVER + '/private/ubari/lote/?id_lote='+this.id_lote )
			.then(response => {
				if(!response.data) return toastr.error("Algo salio mal");
				let { NOMBRE, MANZANA, LOTE, AREA_M2, SECCION, ESTATUS } = response.data.data;
				this.nombre = NOMBRE;
				this.manzana = MANZANA;
				this.lote = LOTE;
				this.area = AREA_M2;
				this.seccion = SECCION;
			})
			.catch(e => {
				console.log(e);
			})
		},
		guardar_lote: function (opcion) {
			let th = this;
			let post_data = {
            	NOMBRE: this.nombre.trim(),
            	MANZANA: this.manzana,
            	LOTE: this.lote,
            	AREA_M2: this.area,
            	SECCION: this.seccion.trim(),
                ESTATUS: "disponible"
            }
            axios
            	.post(GLOBAL_APISERVER + '/private/ubari/lote/', post_data)
            	.then(response => {
            		 if(response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Lote Guardado",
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
		editar_lote: function (opcion) {
			let th = this;
			let put_data = {
				ID: this.id_lote,
            	NOMBRE: this.nombre.trim(),
            	MANZANA: this.manzana,
            	LOTE: this.lote,
            	AREA_M2: this.area,
            	SECCION: this.seccion.trim(),
            }
            axios
            	.put(GLOBAL_APISERVER + '/private/ubari/lote/', put_data)
            	.then(response => {
            		 if(response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Lote Actualizado",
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
    		if(opcion === 1) { return this.obtener_lote(); }

	    	//Guardar/Actualizar y Agregar Nuevo
    		if(opcion === 2) { return location.href ="./?view=ubari-lote&menu=ubari-lote"; }
    	
	    	//Guardar/Actualizar y Salir
    		if(opcion === 3) { location.href ="./?view=ubari-lotes&menu=ubari-lotes"; }
    	},
	},
	
});