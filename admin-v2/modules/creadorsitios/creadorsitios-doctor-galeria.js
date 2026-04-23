axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        doctor: { NOMBRE: "" },
        fotos_galeria: [],
        repo: GLOBAL_PUBLIC_REPO,
        dropzone_galeria_doctor: "",
        estatus_subida: { archivosNoSubidos: 0, archivosSubidos: 0, archivosCargados: 0},
        url: ""
    },
    mounted:function() {
        let th = this;
        if(id) {
            this.doctor.ID = id;
            this.obtener_doctor();
            this.obtener_website();
            this.obtener_fotos_galeria();
            this.dropzone_galeria_doctor = new Dropzone('#dropzone_galeria_doctores',{
                url: GLOBAL_APISERVER + '/private/creadorsitios/doctor/fotos/upload/', // Set the url for your upload script location
                paramName: "file", // The name that will be used to transfer the file
                maxFiles: 10,
                maxFilesize:100,
                addRemoveLinks: true,
                //autoQueue: false, // Make sure the files aren't queued until manually added
                headers: {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },
                acceptedFiles: "image/*",
                success: function(file, response) { 
                    if(response.response === "error") {
                        th.estatus_subida.archivosNoSubidos += 1; 
                    }else {
                        th.estatus_subida.archivosSubidos += 1;    
                    }
                    th.estatus_subida.archivosCargados += 1;    
                },
                complete: function() {
                    if(th.dropzone_galeria_doctor.files.length === th.estatus_subida.archivosCargados) {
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
                    formData.append("id_doctor", th.doctor.ID); 
                    formData.append("tipo", "galeria"); 
                }
            });
        }
        $("#clevercloud-loanding").hide();
    },
    methods: {
        obtener_doctor: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/creadorsitios/doctor/?doctor=' + this.doctor.ID)
                .then(response => {
                    if(response.data.response === "success") {
                        let doctor = {};
                        [ 'ID', 'NOMBRE', 'SITIO', 'KEY'].forEach(prop => doctor[prop] = response.data.data[prop]);
                        this.doctor = {...doctor};
                    };
                })
        },
        obtener_website: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/website/sitio/')
                .then(response => {
                    if(response.data.response === "error") return;
                    let link = response.data.data.LINK_HOME + this.doctor.KEY + '/inicio/' + this.doctor.SITIO;
                    this.url = link;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_fotos_galeria: function() {
            let params =  {
                doctor: this.doctor.ID,
                tipo: "galeria"
            }
            axios
                .get(GLOBAL_APISERVER + '/private/creadorsitios/doctor/secciones/tipo/', { params })
                .then(response => {
                    let { data: galerias = [] } =  response.data;
                    this.fotos_galeria = galerias;
                    this.$nextTick(() => {
                        $('[data-toggle="tooltip"]').tooltip();
                    })
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        eliminar_foto: async function(id) {
            Swal.fire({
                title: '¿Está seguro de eliminar este galeria?',
                text: "La imagen ya no se mostrara en la galeria",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                    axios
                        .delete(GLOBAL_APISERVER + '/private/creadorsitios/doctor/seccion/?seccion=' + id)
                        .then(response => {
                            if(response.data.response === "success"){
                                Swal.fire("¡Excelente!", "Imágen eliminada", "success");
                                this.obtener_fotos_galeria();
                            }
                            else {
                                toastr.error(response.data.message);
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        });
                }
              });
        },
        agregar_fotos: function() {
            $("#modal-galeria").modal("show");
            this.dropzone_galeria_doctor.removeAllFiles(true);
        },
        hide_modal_fotos: function() {
            $("#modal-galeria").modal("hide");
            this.obtener_fotos_galeria();
            if(this.estatus_subida.archivosCargados === this.estatus_subida.archivosSubidos) {
                toastr.success("Imagenes Subidas");
            }else {
                toastr.warning("Algunas imagenes no pudieron ser subidas subidas");
            }
            this.estatus_subida.archivosSubidos = 0;
            this.estatus_subida.archivosNoSubidos = 0;
            this.estatus_subida.archivosCargados = 0;
        }
    }
});