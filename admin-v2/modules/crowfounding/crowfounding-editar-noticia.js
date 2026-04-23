axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaNoticia: true,
        noticia: { IMAGEN: "" },
        ID: "",
        TITULO: "",
        FECHA_CREACION: "",
        DESCRIPCION: "",
        repo: GLOBAL_PUBLIC_REPO,
    },
    mounted: function() {
        let th = this;
        let imagen_noticia = new KTImageInput('imagen');
        imagen_noticia.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image': '' });
            $("#image-wrapper").css("background-position", `center`);
        });

        if (id) {
            this.vistaNuevaNoticia = false;
            this.noticia.ID = id;
            this.obtener_noticia();
        } else {

        }
        let arrows;
        if (KTUtil.isRTL()) {
            arrows = {
                leftArrow: '<i class="la la-angle-right"></i>',
                rightArrow: '<i class="la la-angle-left"></i>'
            }
        } else {
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
        }
    },
    methods: {

        obtener_noticia: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/crowfounding/noticia/buscar/?id=' + this.noticia.ID)
                .then(response => {
                    if (response.data.response === "error") return;
                    this.noticia = response.data.data[0];                   
                    this.TITULO = this.noticia.TITULO;
                    this.FECHA_CREACION = this.noticia.FECHA_CREACION;
                    this.DESCRIPCION = this.noticia.DESCRIPCION;
                    this.IMAGEN = this.noticia.IMAGEN;
                    if (this.IMAGEN !== null) {
                        //console.log(this.IMAGEN);
                        $("#imagen").css({ 'background-image': `` });
                        $("#image-wrapper").css('background-image', `url('${GLOBAL_PUBLIC_REPO}/${this.IMAGEN}')`)
                            .css('background-position', `center`).css('background-size', `cover`);
                            
                    }
                })
                .catch(error => {
                    console.log(error);
                });
        },


        guardar_noticia: async function(opcion) {

            await this.subir_imagen();


            axios
                .post(GLOBAL_APISERVER + '/private/crowfounding/noticia/', this.noticia)
                .then(response => {
                    // console.log(this.noticia);
                    // console.log(response.data);
                    if (response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("¡Excelente!", "Noticia Guardada", "success");
                    if (opcion === 1) {
                        return location.href = "./?view=crowfounding-editar-noticia&menu=crowfounding-noticia&id=" + response.data.id;
                    }
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                })
        },
        editar_noticia: async function(opcion) {

            await this.subir_imagen();

            axios
                .put(GLOBAL_APISERVER + '/private/crowfounding/noticia/editar/', this.noticia)
                .then(response => {
                    if (response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("¡Excelente!", "Noticia actualizada", "success");
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                });
        },
        subir_imagen: function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_noticia = document.querySelector('[name="imagen"]').files;
            if (imagen_noticia.length > 0) {
                formData.append('myFile', imagen_noticia[0]);
            }

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.noticia.IMAGEN = response.data.filename;
                        //console.log(th.imagen);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        opciones: function(opcion) {
            //Actualizar y Seguir
            if (opcion === 1) { return this.obtener_noticia(); }

            //Guardar/Actualizar y Agregar Nuevo
            if (opcion === 2) { return location.href = "./?view=crowfounding-editar-noticia&menu=crowfounding-noticia"; }

            //Guardar/Actualizar y Salir
            if (opcion === 3) { location.href = "./?view=crowfounding-noticias&menu=crowfounding-noticias"; }

        },
    },
});