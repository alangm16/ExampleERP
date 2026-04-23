axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
axios.defaults.headers.common['reposerver'] = GLOBAL_PUBLIC_REPO;

var app = new Vue({
	el: "#vue-content",
	data () {
		return {
			base: GLOBAL_REPOSERVER + '/public/foto_producto/',
			ArraydataImage: [],
			ArraydataCategorias: [],
			categoriaSeleccionada: null,
		};
	},
	mounted: function () {
		this.init();
	},
	methods: {
		imprimirSeleccion() {
		  console.log('Valor seleccionado:', this.categoriaSeleccionada);
		},
		moveArrayItemToNewIndex: function (arr, old_index, new_index) {
			arr.splice(new_index, 0, arr.splice(old_index, 1)[0]); 
		},
		MoveRigth: function (_id) {
			axios
			.put(GLOBAL_APISERVER + "/private/website/foto/mover/?pos=derecha&foto=" + _id)
			.then(response => {
				this.init();
			})
			.catch(error => {
				console.log(error);
			});
		},
		MoveLeft: function (_id) {
			axios
			.put(GLOBAL_APISERVER + "/private/website/foto/mover/?pos=izquierda&foto=" + _id)
			.then(response => {
				this.init();
			})
			.catch(error => {
				console.log(error);
			});
		},
		Delete: function (id) {
			this.ArraydataImage.splice(id, 1);
		},
		init: function () {
			axios
			.get(GLOBAL_APISERVER + "/private/website/fotos/")
			.then(response => {
				this.ArraydataImage = response.data.data;

			})
			.catch(error => {
				console.log(error);
			})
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
					th.request_eliminar_archivo(_id);

				}
			});

				// custom_alert("AVISO", "¿Quieres eliminar este archivo? " + _id, "warning", request_eliminar_archivo);
			},
			request_eliminar_archivo: function (_id) {
				axios
				.delete(GLOBAL_APISERVER + "/private/website/foto/?foto=" + _id)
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
				this.obtener_categorias();
			},

			obtener_categorias: function () {
				axios
				.get(GLOBAL_APISERVER + "/private/website/categorias/")
				.then(response => {
					this.ArraydataCategorias = response.data.data;
				})
				.catch(error => {
					console.log(error);
				})
			},

			descargar_archivo: function () {


			},
			eliminar_archivo: function () {
				$scope.obj_request = angular.toJson({
					"ID_PAQUETE": id_paquete,
					"ID_ARCHIVO": id_archivo
				});

			},
			editarFoto: async function(_id, _titulo,_subtitulo)
			{
				console.log(_id);				
				let put_data = {
					ID: _id,
					TITULO: _titulo,
					SUBTITULO: _subtitulo
				}
				axios
				.put(GLOBAL_APISERVER + "/private/website/foto/info/", put_data)
				.then(response => {
					if(response.data.response === "success"){
						this.init();
						Swal.fire({
							title: "¡Excelente!",
							text: "Se han guardado tus cambios.",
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
				.catch(function(error){
					console.log(error);
				});
			},
			draw_galeria: function () {
				axios
				.get(GLOBAL_APISERVER + "/private/wehsite/fotos/")
				.then(response => {
					$("#container-galeria").html("");
					$pic_number = 1;
					$.each(response.data, function (key, obj) {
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
var categoriaSelected = "0";
var KTDropzoneDemo = function () {
	// Private functions
	var demo1 = function () {
		categoriaSelected = app.categoriaSeleccionada;
		// multiple file upload
		$('#kt_dropzone_2').dropzone({
			url: GLOBAL_APISERVER + '/private/website/fotos/upload/', // Set the url for your upload script location
			paramName: "file", // The name that will be used to transfer the file
			maxFiles: 10,
			maxFilesize: 10, // MB
			addRemoveLinks: true,
			headers: {
				"token": GLOBAL_TOKEN,
				"sesion": GLOBAL_SESION
			},
			accept: function (file, done) {
					done();
			},
			init: function () {
				var e = this;
				$("#clear-dropzone").on("click", function () {
					e.removeAllFiles()
				}),
				this.on("sending", function (file, xhr, formData) {
					categoriaSelected = app.categoriaSeleccionada;
					formData.append("id_categoria", categoriaSelected);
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
	KTDropzoneDemo.init();
	app.init();
});

$('#modal-subir-fotos').on('hidden.bs.modal', function () { //funcion de Jquery para escuchar un evento
	app.init(); //cuando se esconda un modal se recargue la pagina
});