axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data: function () {
		return {
			base: GLOBAL_REPOSERVER + '/public/foto_producto/',
			ArraydataImage: [],
		};

	},
	mounted: function () {
		this.init();
		this.verificar_variante();
        this.verificar_datos_adicionales();
	},
	methods: {
		moveArrayItemToNewIndex: function (arr, old_index, new_index) {
			arr.splice(new_index, 0, arr.splice(old_index, 1)[0]); 
		},
		MoveRigth: function (_id) {
			axios
				.put(GLOBAL_APISERVER + "/private/ecommerce/producto/foto/mover/?pos=derecha&foto=" + _id)
				.then(response => {
					if(response.data.response === 'success'){
						this.init();
					}
				})
				.catch(error => {
					console.log(error);
				});
		},
		MoveLeft: function (_id) {
			axios
				.put(GLOBAL_APISERVER + "/private/ecommerce/producto/foto/mover/?pos=izquierda&foto=" + _id)
				.then(response => {
					if(response.data.response === 'success'){
						this.init();
					}
				})
				.catch(error => {
					console.log(error);
				});
		},
		Delete: function (id) {
			this.ArraydataImage.splice(id, 1);
			console.log(this.ArraydataImage);
		},
		init: function () {
			let id_producto = this.$refs.id_producto.value;

			axios
				.get(GLOBAL_APISERVER + "/private/ecommerce/producto/fotos/?producto=" + id_producto)
				.then(response => {
					this.ArraydataImage = response.data.data;

				})
				.catch(error => {
					console.log(error);
				})
		},
         verificar_variante: async function() {
            var variantes = document.getElementById("variantes");
            let th = this;
            axios
            axios
                .get(GLOBAL_APISERVER + '/private/ecommerce/variantes_producto/?id=' + id_producto)
                .then(response => { 
                if(response.data.response == "error"){
        variantes.style.display = "none";
                }else{
        variantes.style.display = "block";
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        verificar_datos_adicionales: async function() {
            var datos = document.getElementById("datos");
            let th = this;
            axios
            .get(GLOBAL_APISERVER + "/private/ecommerce/caracteristicas/")
            .then(response =>{
                if(response.data.response == "error"){
        datos.style.display = "none";
                }else{
        datos.style.display = "block";
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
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

				// custom_alert("AVISO", "¿Quieres eliminar este archivo? " + _id, "warning", request_eliminar_archivo);
		},
		request_eliminar_archivo: function (_id) {
			console.log("ok");
			axios
				.delete(GLOBAL_APISERVER + "/private/ecommerce/producto/foto/?foto=" + _id)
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

		btn_agregar_fotos: function () {
			$("#clear-dropzone").click();
			$("#modal-subir-fotos").modal("show");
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
				.get(GLOBAL_APISERVER + "/private/ecommerce/producto/fotos/?producto=" + id_producto)
				.then(response => {
					$("#container-galeria").html("");
					$pic_number = 1;
					$.each(response.data, function (key, obj) {
						console.log(obj);
						if ($pic_number == 1) {
							strHtml = `
							<figure class="col-lg-4 col-md-6 col-sm-6 col-xs-12" itemprop="associatedMedia" itemscope="" itemtype="http://schema.org/ImageObject">
								<a target="_blank" href="` + GLOBAL_PUBLIC_REPO + `/foto_producto/` + obj.IMAGEN + `" itemprop="contentUrl" data-size="480x360">
									<img class="img-thumbnail img-fluid" src="` + GLOBAL_PUBLIC_REPO + `/foto_producto/` + obj.IMAGEN + `" itemprop="thumbnail">
									
								</a>
								<div class="form-group" style="text-align: center;">
										<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
											<button type="button" class="btn btn-sm btn-outline-primary btn-remove"  key="` + obj.ID + `"><i class="ft-trash"></i></button>
											<button type="button" class="btn btn-sm btn-outline-primary btn-right" key="` + obj.ID + `"><i class="ft-chevron-right"></i></button>
										</div>
									</div>
							  </figure>
						`;
						} else if ($pic_number == response.data.length) {
							strHtml = `
							<figure class="col-lg-4 col-md-6 col-sm-6 col-xs-12" itemprop="associatedMedia" itemscope="" itemtype="http://schema.org/ImageObject">
								<a target="_blank" href="` + GLOBAL_PUBLIC_REPO + `/foto_producto/` + obj.IMAGEN + `" itemprop="contentUrl" data-size="480x360">
									<img class="img-thumbnail img-fluid" src="` + GLOBAL_PUBLIC_REPO + `/foto_producto/` + obj.IMAGEN + `" itemprop="thumbnail">
									
								</a>
								<div class="form-group" style="text-align: center;">
										<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
											<button type="button" class="btn btn-sm btn-outline-primary btn-left" key="` + obj.ID + `"><i class="ft-chevron-left"></i></button>
											<button type="button" class="btn btn-sm btn-outline-primary btn-remove"  key="` + obj.ID + `"><i class="ft-trash"></i></button>
										</div>
									</div>
							  </figure>
						`;
						} else {
							strHtml = `
							<figure class="col-lg-4 col-md-6 col-sm-6 col-xs-12" itemprop="associatedMedia" itemscope="" itemtype="http://schema.org/ImageObject">
								<a target="_blank" href="` + GLOBAL_PUBLIC_REPO + `/foto_producto/` + obj.IMAGEN + `" itemprop="contentUrl" data-size="480x360">
									<img class="img-thumbnail img-fluid" src="` + GLOBAL_PUBLIC_REPO + `/foto_producto/` + obj.IMAGEN + `" itemprop="thumbnail">
									
								</a>
								<div class="form-group" style="text-align: center;">
										<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
											<button type="button" class="btn btn-sm btn-outline-primary btn-left" key="` + obj.ID + `"><i class="ft-chevron-left"></i></button>
											<button type="button" class="btn btn-sm btn-outline-primary btn-remove"  key="` + obj.ID + `"><i class="ft-trash"></i></button>
											<button type="button" class="btn btn-sm btn-outline-primary btn-right" key="` + obj.ID + `"><i class="ft-chevron-right"></i></button>
										</div>
									</div>
							  </figure>
						`;
						}
						$("#container-galeria").append(strHtml);
						$pic_number = $pic_number + 1;
					});
					this.listener_btn_remove();
					this.listener_btn_move();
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