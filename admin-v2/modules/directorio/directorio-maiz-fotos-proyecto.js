axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proyecto: {},
        repo: GLOBAL_PUBLIC_REPO,
        website_link_proyecto: "",
        fotos: [],
        dropzone_fotos_proyecto: "",
        estatus_subida: { archivosNoSubidos: 0, archivosSubidos: 0, archivosCargados: 0}
    },
    mounted:function() {
        let th = this;
        if(id) {
            console.log(id)
            this.proyecto.ID = id;
            this.obtener_proyecto();
            this.obtener_fotos_proyecto();
            this.dropzone_fotos_proyecto = new Dropzone('#dropzone_fotos_proyecto',{
                url: GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/fotos/upload/', // Set the url for your upload script location
                paramName: "file", // The name that will be used to transfer the file
                maxFiles: 10,
                maxFilesize:100,
                addRemoveLinks: true,
                resizeQuality: 0.6,
                resizeWidth: 800,

                //autoQueue: false, // Make sure the files aren't queued until manually added
                headers: {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },
                acceptedFiles: "image/*",
                renameFile: function(file){
                    let nName = file.name + ".webp";
                    return nName;
                },
                success: function(file, response) { 
                    if(response.response === "error") {
                        th.estatus_subida.archivosNoSubidos += 1; 
                    }else {
                        th.estatus_subida.archivosSubidos += 1;    
                    }
                    th.estatus_subida.archivosCargados += 1;    
                },
                complete: function() {
                    if(th.dropzone_fotos_proyecto.files.length === th.estatus_subida.archivosCargados) {
                        th.hide_modal_fotos();
                        KTApp.unblockPage();
                    }
                },
                sending: function(file, xhr, formData) {
                    KTApp.blockPage({
                      overlayColor: 'red',
                      state: 'warning', // a bootstrap color
                      size: 'lg' //available custom sizes: sm|lg
                    });
                    formData.append("id_proyecto", th.proyecto.ID); 
                }
            });
        }
    },
    methods: {
        obtener_proyecto: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/?proyecto=' + this.proyecto.ID)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { NOMBRE_PROYECTO, PERMALINK } = response.data.data;
                    this.proyecto.NOMBRE_PROYECTO = NOMBRE_PROYECTO;
                    this.proyecto.PERMALINK = PERMALINK;
                    this.obtener_website();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_website: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/website/sitio/')
                .then(response => {
                    if(response.data.response === "error") return;
                    let link = (response.data.data.LINK_ARTICULO + this.proyecto.PERMALINK).replace("articulo", "directoriodelmaiz");
                    this.website_link_proyecto = link;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_fotos_proyecto: function() {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            axios
                .get(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/fotos/?proyecto=' + this.proyecto.ID)
                .then(response => {
                    if(response.data.response === "error") {
                        if (response.data.message !== "No se encuentran datos con estos parámetros") {
                            KTApp.unblockPage();
                            return;
                        }
                    }
                    this.fotos = response.data.data;
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        mover_foto: function(_pos, _foto) {
            axios
                .put(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/foto/mover/?pos=' + _pos + '&foto=' + _foto)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.obtener_fotos_proyecto();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        eliminar_foto: function(_foto) {
            Swal.fire({
                title: "Aviso",
                text: "¿Estás seguro de eliminar este archivo?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminar!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then((result) => {
                    if (result.value) {
                        axios
                            .put(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/borrar/foto/?foto=' + _foto)
                            .then(response => {
                                if(response.data.response === "error") return toastr.error(response.data.message);
                                toastr.success("Foto eliminada");
                                this.obtener_fotos_proyecto();
                            })
                            .catch(error => {
                                console.log(error);
                            });
                    }
                });
        },

        eliminar_fotos_todas: function() {
            Swal.fire({
                title: "Aviso",
                text: "¿Estás seguro de eliminar las fotos?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminar!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then((result) => {
                    if (result.value) {
                        axios
                            .put(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/eliminar/fotos/?proyecto=' + id)
                            .then(response => {
                                if(response.data.response === "error") return toastr.error(response.data.message);
                                toastr.success("Fotos eliminadas");
                                this.obtener_fotos_proyecto();
                            })
                            .catch(error => {
                                console.log(error);
                            });
                    }
                });
        },

        agregar_fotos: function() {
            $("#modal-fotos-proyecto").modal("show");
            this.dropzone_fotos_proyecto.removeAllFiles(true);
        },
        hide_modal_fotos: function() {
            $("#modal-fotos-proyecto").modal("hide");
            this.obtener_fotos_proyecto();
            if(this.estatus_subida.archivosCargados === this.estatus_subida.archivosSubidos) {
                toastr.success("Imagenes Subidas");
            }else {
                toastr.warning("Algunas imagenes no pudieron ser subidas subidas");
            }
            this.estatus_subida.archivosSubidos = 0;
            this.estatus_subida.archivosNoSubidos = 0;
            this.estatus_subida.archivosCargados = 0;
        }
    },
});
