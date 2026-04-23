axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data: {
		dropzone_planos: '',
        planos: [],
        nuevos_planos: [],
        repo: GLOBAL_PUBLIC_REPO,
        id_producto:""
	},
	mounted: function () {
        let th = this;
		this.obtener_planos();
        this.dropzone_planos = new Dropzone ('#dropzone_planos', {
            url:  GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            maxFilesize: 10, // MB
            method: "POST",
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "image/*",
            init: function () {
                var e = this;
                $("#clear-dropzone").on("click", function () {
                        e.removeAllFiles()
                    }),
                    this.on("sending", function (file, xhr, formData) {
                        formData.append("id_producto", th.id_producto);

                    })
            },
            success : async function(file, response) { 
                console.log(response);
                if(response.response === "ok") {
                    let plano = {
                        IMAGEN: response.filename
                    };
                    await th.guardar_plano(plano)
                }else{
                    toastr.error("No se ha podido subir los planos");
                }
            }
        });
        $('#modal-subir-planos').on('hidden.bs.modal', function () { //funcion de Jquery para escuchar un evento
            th.obtener_planos(); //cuando se esconda un modal se recargue la pagina
            th.dropzone_planos.removeAllFiles(true);
        });
	},
	methods: {
		obtener_planos: function () {
			axios
			.get(GLOBAL_APISERVER + '/private/ubari/planos/')
			.then(response => {
				if(response.data.response === "error") return;
                this.planos = response.data.data;
			})
			.catch(e => {
				console.log(e);
			})
		},
		guardar_plano: function (plano) {
            axios
            	.post(GLOBAL_APISERVER + '/private/ubari/plano/', plano)
            	.then(response => {
            		if(response.data.response === "error") return toastr.error("No se pudo subir el plano");
                    return toastr.success("Plano guardado");
            	})
            	.catch(error => {
            		console.log(error);	
            	});
		},
        listener_btn_remove: function (_id) {
            let th = this;
            Swal.fire({
                title: "Atención",
                text: "¿Seguro que deseas eliminar esta plano?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, borrar"
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_plano(_id);
                }
            });                
        },
        eliminar_plano: function(plano) {
            axios
                .delete(GLOBAL_APISERVER + '/private/ubari/plano/?plano='+plano)
                .then(response => {
                    if(response.data.response === "error") return toastr.error("No se pudo eliminar el plano");
                    Swal.fire("Eliminado!", "Esta plano fue eliminado", "success");
                    this.obtener_planos();
                })
                .catch(error => {
                    console.log(error); 
                })

        },
        btn_agregar_planos: function () {
            $("#modal-subir-planos").modal("show");
        },
	},
	
});