axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
    data:{
        componente: "",
        detalle: "",
		situacion: "",
		op_situacion_selected: {selected: null},
		situaciones: [],
		prueba: [],
        id_foto: 0,
		activo: false,
		newSituacion: false,
		situacionNew: "",
		situacion_seleccionada: "",
		select_tipo: "",
		tipos: [],
		situacions: [],
		base: GLOBAL_REPOSERVER + '/visus_fotos/',
		ArraydataImage: [],
    },
	/* data: function () {
		return {
			
		};
	}, */
	mounted: async function () {
		let th = this;
		await this.obtener_Situacion();
		await this.obtener_Tipo();
		

		this.$nextTick(() => {
			$('#situacion').select2({
				placeholder: 'Selecciona una situacion',
				allowClear: true
			});
			$('#situacion').on("change", function (e) { 
				th.situacion_seleccionada = $(this).val();
				if(!$(this).val()) {
					th.situacion_seleccionada = "";
				}
			});
		});

		this.$nextTick(() => {
			$('#select_tipoo').select2({
				placeholder: 'Selecciona un tipo',
				allowClear: true
			});
			$('#select_tipoo').on("change", function (e) { 
				th.select_tipo = $(this).val();
				if(!$(this).val()) {
					th.select_tipo = "";
				}
			});
		});

		this.init();
		this.verificar_variante();
        this.verificar_datos_adicionales();
	},
	methods: {
		moveArrayItemToNewIndex: function (arr, old_index, new_index) {
			arr.splice(new_index, 0, arr.splice(old_index, 1)[0]); 
		},

		Delete: function (id) {
			this.ArraydataImage.splice(id, 1);
			console.log(this.ArraydataImage);
		},
		init: function () {
			let id_producto = this.$refs.id_producto.value;

			axios
				.get(GLOBAL_APISERVER + "/private/vindgroup/wtg/fotos/")
				.then(response => {
					console.log(response);
					this.ArraydataImage = response.data.data;
					this.situaciones = response.data.situaciones;
					this.prueba = this.situaciones.map(function(x){
						return x.SITUACION;
					})

				})
				.catch(error => {
					console.log(error);
				})
		},
        //  verificar_variante: async function() {
        //     var variantes = document.getElementById("variantes");
        //     let th = this;
        //     axios
        //     axios
        //         .get(GLOBAL_APISERVER + '/private/ecommerce/variantes_producto/?id=' + id_producto)
        //         .then(response => { 
        //         if(response.data.response == "error"){
        // variantes.style.display = "none";
        //         }else{
        // variantes.style.display = "block";
        //         }
        //     })
        //     .catch(function (error) {
        //         console.log(error);
        //     });
        // },
        // verificar_datos_adicionales: async function() {
        //     var datos = document.getElementById("datos");
        //     let th = this;
        //     axios
        //     .get(GLOBAL_APISERVER + "/private/ecommerce/caracteristicas/")
        //     .then(response =>{
        //         if(response.data.response == "error"){
        // datos.style.display = "none";
        //         }else{
        // datos.style.display = "block";
        //         }
        //     })
        //     .catch(function (error) {
        //         console.log(error);
        //     });
        // },
		listener_btn_remove: function (_id) {
			let th = this;
		    Swal.fire({
		        title: "Atención",
		        text: "¿Seguro que deseas eliminar esta imagen?",
		        icon: "warning",
		        showCancelButton: true,
		        confirmButtonText: "Si, borrar"
		    }).then(function(result) {
		        if (result.value) {
		        	console.log(th);
		        	th.request_eliminar_archivo(_id);
		        	
		        }
		    });
			    console.log("hola");
		},
        listener_btn_editar: function (_id) {
			let th = this;
		    Swal.fire({
		        title: "Atención",
		        text: "¿Deseas editar esta imagen?",
		        icon: "warning",
		        showCancelButton: true,
		        confirmButtonText: "Si, editar"
		    }).then(function(result) {
		        if (result.value) {
		        	console.log(th);
		        	th.btn_editar_fotos(_id);
		        	
		        }
		    });

							        	
			    console.log("hola");
		},
		request_eliminar_archivo: function (_id) {
			console.log("ok");
			axios
				.delete(GLOBAL_APISERVER + "/private/vindgroup/wtg/foto/elimiar/?foto=" + _id)
				.then(response => {
					if (response.data.response === "success") {
						Swal.fire("Eliminado!", "Esta imagen fue eliminada", "success");
						this.init();
					} else {
						toastr.error(response.data.message);
					}
				})
				.catch(error => {
					console.log(error);
				});
		},
		obtener_data_wtg: async function(_id){
			await axios
				.get(GLOBAL_APISERVER + "/private/vindgroup/wtg/fotos/info/?id=" + _id )
				.then(response => {
					this.op_situacion_selected = response.data.data[0].SITUACION;
					this.detalle = response.data.data[0].DETALLE;
					this.componente = response.data.data[0].TIPO_COMPONENTE;
					$("#textComponente").val(this.componente);
					$("#textDetalle").val(this.detalle);
					$("#select_situacion").val(this.op_situacion_selected);
					$("#modal-editar-fotos").modal("show");
				})
				.catch(error => {
					console.log(error);
				});
		},
		filtrar_imagenes: async function(){
			let th = this;
			await axios.get(GLOBAL_APISERVER + "/private/vindgroup/filtro/clasificadas/?situacion=" + this.situacion_seleccionada +"&tipo="+ this.select_tipo)
			.then(response => {
				console.log(response);
				this.ArraydataImage = response.data.fotos;

			})
			.catch(error => {
				console.log(error);
			});
		},
		obtener_Tipo: async function(){
			let th = this;
			await axios.get(GLOBAL_APISERVER + "/private/vindgroup/filtro/tipo/componente/")
			.then(response => {
				this.tipos = response.data;
				console.log(response);

			}).catch(error => {
				console.log(error);
			});
		},
		obtener_Situacion: async function(){
			let th = this;
			await axios.get(GLOBAL_APISERVER + "/private/vindgroup/filtro/situacion/")
			.then(response => {
				this.situacions = response.data;
				console.log(response);
				
			}).catch(error => {
				console.log(error);
			});
		},
        request_editar_archivo: function () {
			let situacion = "";
			this.newSituacion ? situacion = this.situacionNew : situacion = this.op_situacion_selected; 
			axios
				.post(GLOBAL_APISERVER + "/private/vindgroup/wtg/foto/editar/?foto=" + this.id_foto + "&detalle=" + this.detalle + "&componente=" + this.componente + "&situacion=" + situacion)
				.then(response => {
					if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Esta imagen fue editada correctamente",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                //th.opciones(opcion);
                            }
                        })
                        this.init();
					} else {
						toastr.error(response.data.message);
					}
				})
				.catch(error => {
					console.log(error);
				});
		},

		btn_agregar_fotos: function () {
			$("#clear-dropzone").click();
			$("#modal-subir-fotos").modal("show");
		},
        btn_editar_fotos: async function (_id) {
			await this.obtener_data_wtg(_id);
            this.id_foto = _id
			this.newSituacion = false;
        },

		descargar_archivo: function () {


		},
		eliminar_archivo: function () {
			$scope.obj_request = angular.toJson({
				"ID_PAQUETE": id_paquete,
				"ID_ARCHIVO": id_archivo
			});

		},
		draw_galeria: function () {
			axios
				.get(GLOBAL_APISERVER + "/private/vindgroup/wtg/fotos/")
				.then(response => {
					this.situaciones = response.data.situaciones;
					$("#container-galeria").html("");
					$pic_number = 1;
					$.each(response.data, function (key, obj) {
						console.log(obj);
						if ($pic_number == 1) {
							strHtml = `
							<figure class="col-lg-4 col-md-6 col-sm-6 col-xs-12" itemprop="associatedMedia" itemscope="" itemtype="http://schema.org/ImageObject">
								<a target="_blank" href="` + GLOBAL_PUBLIC_REPO + obj.ARCHIVO+ `" itemprop="contentUrl" data-size="480x360">
									<img class="img-thumbnail img-fluid" src="` + GLOBAL_PUBLIC_REPO + obj.ARCHIVO + `" itemprop="thumbnail">
									
								</a>
								<div class="form-group" style="text-align: center;">
										<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
											<button type="button" class="btn btn-sm btn-outline-primary btn-remove"  key="` + obj.ID + `"><i class="ft-trash"></i></button>
											<button type="button" class="btn btn-sm btn-outline-primary btn-edit" key="` + obj.ID + `"><i class="fas fa-edit"></i></button>
										</div>
									</div>
							  </figure>
						`;
						} 
                        // else if ($pic_number == response.data.length) {
						// 	strHtml = `
						// 	<figure class="col-lg-4 col-md-6 col-sm-6 col-xs-12" itemprop="associatedMedia" itemscope="" itemtype="http://schema.org/ImageObject">
						// 		<a target="_blank" href="` + GLOBAL_PUBLIC_REPO + obj.ARCHIVO + `" itemprop="contentUrl" data-size="480x360">
						// 			<img class="img-thumbnail img-fluid" src="` + GLOBAL_PUBLIC_REPO + obj.ARCHIVO + `" itemprop="thumbnail">
									
						// 		</a>
						// 		<div class="form-group" style="text-align: center;">
						// 				<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
						// 					<button type="button" class="btn btn-sm btn-outline-primary btn-left" key="` + obj.ID + `"><i class="ft-chevron-left"></i></button>
						// 					<button type="button" class="btn btn-sm btn-outline-primary btn-remove"  key="` + obj.ID + `"><i class="ft-trash"></i></button>
						// 				</div>
						// 			</div>
						// 	  </figure>
						// `;
						// } else {
						// 	strHtml = `
						// 	<figure class="col-lg-4 col-md-6 col-sm-6 col-xs-12" itemprop="associatedMedia" itemscope="" itemtype="http://schema.org/ImageObject">
						// 		<a target="_blank" href="` + GLOBAL_PUBLIC_REPO + obj.ARCHIVO + `" itemprop="contentUrl" data-size="480x360">
						// 			<img class="img-thumbnail img-fluid" src="` + GLOBAL_PUBLIC_REPO + obj.ARCHIVO + `" itemprop="thumbnail">
									
						// 		</a>
						// 		<div class="form-group" style="text-align: center;">
						// 				<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
						// 					<button type="button" class="btn btn-sm btn-outline-primary btn-left" key="` + obj.ID + `"><i class="ft-chevron-left"></i></button>
						// 					<button type="button" class="btn btn-sm btn-outline-primary btn-remove"  key="` + obj.ID + `"><i class="ft-trash"></i></button>
						// 					<button type="button" class="btn btn-sm btn-outline-primary btn-right" key="` + obj.ID + `"><i class="ft-chevron-right"></i></button>
						// 				</div>
						// 			</div>
						// 	  </figure>
						// `;
						// }
						$("#container-galeria").append(strHtml);
						$pic_number = $pic_number + 1;
					});
					this.listener_btn_remove();
					// this.listener_btn_move();
				})
				.catch(error => {
					console.log(error);
				});

		},
	}
});

"use strict";
// Class definition

var KTDropzoneDemo = function () {
	// Private functions
	var demo1 = function () {
		// multiple file upload
		$('#kt_dropzone_2').dropzone({
			url: GLOBAL_APISERVER + '/private/ecommerce/producto/fotos/upload/', // Set the url for your upload script location
			paramName: "file", // The name that will be used to transfer the file
			maxFiles: 10,
			maxFilesize: 10, // MB
			addRemoveLinks: true,
			headers: {
				"token": GLOBAL_TOKEN,
				"sesion": GLOBAL_SESION
			},
			accept: function (file, done) {
				if (file.name == "justinbieber.jpg") {
					done("Naha, you don't.");
				} else {
					done();
				}
			},
			init: function () {
				var e = this;
				$("#clear-dropzone").on("click", function () {
						e.removeAllFiles()
					}),
					this.on("sending", function (file, xhr, formData) {
						formData.append("id_producto", id_producto);

					})
			}
		});
	}
	return {
		// public functions
		init: function () {
			demo1();
		}
	};
}();

KTUtil.ready(function () {
	KTDropzoneDemo.init();
});

$('#refresh').click(function () {
	app.init();
});

$('#modal-subir-fotos').on('hidden.bs.modal', function () { //funcion de Jquery para escuchar un evento
	app.init(); //cuando se esconda un modal se recargue la pagina
});

$('#modal-editar-fotos').on('hidden.bs.modal', async function () { //funcion de Jquery para escuchar un evento
	app.init(); //cuando se esconda un modal se recargue la pagina
});