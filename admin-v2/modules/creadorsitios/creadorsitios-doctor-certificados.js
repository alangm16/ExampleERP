axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        button_quitar_imagen: false,
        imagen: null,
        id_curso: null,
        numero_iconos: 3,
        doctor: { NOMBRE: "" },
        certificados: [],
        certificado_a_editar: {},
        opcion_guardado: "",
        url: ""
    },
    mounted: async function() {
        $("#clevercloud-loanding").hide();
        if(id) {
            this.doctor.ID = id;
            await this.obtener_doctor();
            await this.obtener_certificados();
        }
        let foto_icono = new KTImageInput('imagen');
        foto_icono.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
        });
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
                        this.obtener_website();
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
        obtener_certificados: function() {
            let params =  {
                doctor: this.doctor.ID,
                tipo: "certificado"
            }
            axios
                .get(GLOBAL_APISERVER + '/private/creadorsitios/doctor/secciones/tipo/', { params })
                .then(response => {
                    let { data: certificados = [] } =  response.data;
                    this.certificados = certificados;
                    this.$nextTick(() => {
                        $('[data-toggle="tooltip"]').tooltip();
                    })
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_certificado: function(_id) {
            axios
            .get( GLOBAL_APISERVER + '/private/creadorsitios/doctor/seccion/?seccion='+_id )
            .then(response => {
                let { ID, IMAGEN, TITULO } = response.data.data;
                this.certificado_a_editar = { ID, IMAGEN, TITULO };
                this.imagen = IMAGEN;
                if(this.imagen) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }else {
                    $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                    $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                       .css("background-position", `center`); 
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nuevo_certificado:function(_op, _id){
            if (_op == "insertar") {
                this.certificado_a_editar = {};
                $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                    .css("background-position", `center`); 
                this.imagen = null;
                $("#modal-nuevo-certificado-label").html("Agregar certificado");
                this.certificado_a_editar.ID_DOCTOR = this.doctor.ID;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-certificado-label").html("Editar certificado");
                this.obtener_certificado(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-certificado").modal("show");
        },
        guardar_certificado: function() {
            if (this.opcion_guardado == "insertar") {
                this.certificado_a_editar.TIPO = "certificado";
                this.insertar_certificado();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_certificado();
            }
        },
        insertar_certificado: async function(opcion) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'warning', // a bootstrap color
                size: 'lg' //available custom sizes: sm|lg
            });
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.certificado_a_editar.IMAGEN = null;
            }else{
                await this.subir_imagen();
            }
            await axios.post(GLOBAL_APISERVER + '/private/creadorsitios/doctor/seccion/', this.certificado_a_editar
                ).then(response => {
                    if (response.data.response == "success") {
                        $("#modal-nuevo-certificado").modal("hide");
                        Swal.fire("¡Excelente!", "Certificado agregado", "success");
                        this.obtener_certificados();
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                    KTApp.unblockPage();
                })
                .catch(error => {
                    KTApp.unblockPage();
                    console.log(error);
                });
        },
        editar_certificado: async function(opcion) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'warning', // a bootstrap color
                size: 'lg' //available custom sizes: sm|lg
            });
            /*  console.log(this.certificado_a_editar) */
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.certificado_a_editar.IMAGEN = null;
            }else{
                await this.subir_imagen();
            }
            await axios.put(GLOBAL_APISERVER + '/private/creadorsitios/doctor/seccion/', this.certificado_a_editar
                ).then(response => {
                    if(response.data.response === "success"){
                        $("#modal-nuevo-certificado").modal("hide");
                        Swal.fire("¡Excelente!", "Certificado agregado", "success");
                        this.obtener_certificados();
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                    KTApp.unblockPage();
                })
                .catch(error => {
                    KTApp.unblockPage();
                    console.log(error);
                });
        },
        eliminar_certificado: async function(id) {
            Swal.fire({
                title: '¿Está seguro de eliminar este certificado?',
                text: "El certificado ya no se verá en el sitio",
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
                                Swal.fire("¡Excelente!", "Certificado eliminado", "success");
                                this.obtener_certificados();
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
        subir_imagen:function() {
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0 ) {
                //console.log("no files");
                return;
            }
            let imagen_curso = document.querySelector('[name="imagen"]').files;
            if (imagen_curso.length > 0) {
                formData.append('myFile', imagen_curso[0]);
            }

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    th.certificado_a_editar.IMAGEN = response.data.filename;
                }
                document.querySelector('[name="imagen"]').value = "";
            })
            .catch(function(error) {
                console.log(error);
                document.querySelector('[name="imagen"]').value = "";
            });
        },
    },
});