axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data:{        		
		base: GLOBAL_PUBLIC_REPO + '/',
	    ArraydataImage: [],
		busqueda: ""

	},
	mounted: function () {
		this.init();
	},
	methods: {
		Delete: function (id) {
			console.log(id);
			this.ArraydataImage.splice(id, 1);
			console.log(this.ArraydataImage);
		},
		init: function () {
			axios
			.get(GLOBAL_APISERVER + "/private/zonaepi/fotos/")
			.then(response => {
				this.ArraydataImage = response.data.data;
                this.busqueda = "";

			})
			.catch(error => {
				console.log(error);
			})
		},
        ejecutar_busqueda: function (){
            axios
			.get(GLOBAL_APISERVER + "/private/zonaepi/buscar_fotos/?busqueda="+this.busqueda)
			.then(response => {
                if (response.data.data.length == 0){
                    return toastr.error("No se encontraron resultados para la busqueda.");
                }
                else{
                    this.ArraydataImage = response.data.data;
                }				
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
					console.log(th);
					th.request_eliminar_archivo(_id);

				}
			});

				// custom_alert("AVISO", "¿Quieres eliminar este archivo? " + _id, "warning", request_eliminar_archivo);
			},
        request_eliminar_archivo: function (_id) {
            console.log("ok");
            axios
            .post(GLOBAL_APISERVER + "/private/zonaepi/delete_foto/?foto=" + _id)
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
        editarFoto: async function(_id, _titulo,_subtitulo)
        {
            console.log(_id);				
            let put_data = {
                ID: _id,
                TITULO: _titulo,
                SUBTITULO: _subtitulo
            }
            axios
            .put(GLOBAL_APISERVER + "/private/zonaepi/foto/info/", put_data)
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

		}
	});

"use strict";
// Class definition

var KTDropzoneDemo = function () {
	// Private functions
	var demo1 = function () {
		// multiple file upload
		$('#kt_dropzone_2').dropzone({            
			url: GLOBAL_APISERVER + '/public/repository/upload_zonaepi/', // Set the url for your upload script location
			paramName: "myFile", // The name that will be used to transfer the file
			maxFiles: 100,
			maxFilesize: 10, // MB
			addRemoveLinks: true,
			headers: {
				"token": GLOBAL_TOKEN,
				"sesion": GLOBAL_SESION
			},
            success : function(file, response) { 
                console.log(response);                
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                }else{
                    
                }
                KTApp.unblockPage();
            },
			init: function () {
				var e = this;
				$("#clear-dropzone").on("click", function () {
					e.removeAllFiles()
				}),
				this.on("sending", function (file, xhr, formData) {
						//formData.append("id_sitio", id_sitio);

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