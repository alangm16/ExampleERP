axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        button_quitar_imagen: false,
        imagen: null,
        doctor: { NOMBRE: "" },
        banners: [],
        banner_a_editar: {},
        opcion_guardado: "",
        url: ""
    },
    mounted: async function() {
        $("#clevercloud-loanding").hide();
        if(id) {
            this.doctor.ID = id;
            await this.obtener_doctor();
            await this.obtener_website();
            this.obtener_banners();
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
        obtener_banners: function() {
            let params =  {
                doctor: this.doctor.ID,
                tipo: "banner"
            }
            axios
                .get(GLOBAL_APISERVER + '/private/creadorsitios/doctor/secciones/tipo/', { params })
                .then(response => {
                    let { data: banners = [] } =  response.data;
                    this.banners = banners;
                    this.$nextTick(() => {
                        $('[data-toggle="tooltip"]').tooltip();
                    })
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_banner: function(_id) {
            axios
            .get( GLOBAL_APISERVER + '/private/creadorsitios/doctor/seccion/?seccion='+_id )
            .then(response => {
                let { ID, IMAGEN, TITULO, VALUE } = response.data.data;
                let value = JSON.parse(VALUE);
                this.banner_a_editar = { ID, IMAGEN, TITULO };
                if (value.TEXTO_BOTON) this.banner_a_editar.TEXTO_BOTON = value.TEXTO_BOTON;
                if (value.LINK) this.banner_a_editar.LINK = value.LINK;
                if (value.SUBTITULO) this.banner_a_editar.SUBTITULO = value.SUBTITULO;
                if (value.COLOR_TITLE) this.banner_a_editar.COLOR_TITLE = value.COLOR_TITLE;
                if (value.COLOR_SUBTITLE) this.banner_a_editar.COLOR_SUBTITLE = value.COLOR_SUBTITLE;
                if (value.COLOR_BOTON) this.banner_a_editar.COLOR_BOTON = value.COLOR_BOTON;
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
        show_modal_nuevo_banner:function(_op, _id){
            if (_op == "insertar") {
                this.banner_a_editar = {COLOR_TITLE: "#29E09A", COLOR_SUBTITLE: "#29E09A", COLOR_BOTON: "#29E09A"};
                $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                    .css("background-position", `center`); 
                this.imagen = null;
                $("#modal-nuevo-banner-label").html("Agregar banner");
                this.banner_a_editar.ID_DOCTOR = this.doctor.ID;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-banner-label").html("Editar banner");
                this.obtener_banner(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-banner").modal("show");
        },
        guardar_banner: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_banner();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_banner();
            }
        },
        insertar_banner: async function(opcion) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'warning', // a bootstrap color
                size: 'lg' //available custom sizes: sm|lg
            });
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.banner_a_editar.IMAGEN = null;
            }else{
                await this.subir_imagen();
            }
            let { TITULO, TEXTO_BOTON, LINK, SUBTITULO, COLOR_TITLE, COLOR_SUBTITLE, COLOR_BOTON } = this.banner_a_editar;
            let value = {
                TEXTO_BOTON: TEXTO_BOTON ? TEXTO_BOTON : null,
                LINK: LINK ? LINK : null,
                SUBTITULO: SUBTITULO ? SUBTITULO : null,
                COLOR_TITLE: COLOR_TITLE ? COLOR_TITLE : null,
                COLOR_SUBTITLE: COLOR_SUBTITLE ? COLOR_SUBTITLE : null,
                COLOR_BOTON: COLOR_BOTON ? COLOR_BOTON : null,
            }
            let post_data = {
                ID_DOCTOR: this.doctor.ID,
                IMAGEN: this.banner_a_editar.IMAGEN,
                TITULO: TITULO,
                VALUE: JSON.stringify(value),
                TIPO: "banner"
            }
            await axios.post(GLOBAL_APISERVER + '/private/creadorsitios/doctor/seccion/', post_data
                ).then(response => {
                    if (response.data.response == "success") {
                        $("#modal-nuevo-banner").modal("hide");
                        Swal.fire("¡Excelente!", "banner agregado", "success");
                        this.obtener_banners();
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
        editar_banner: async function(opcion) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'warning', // a bootstrap color
                size: 'lg' //available custom sizes: sm|lg
            });
           /*  console.log(this.banner_a_editar) */
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.banner_a_editar.IMAGEN = null;
            }else{
                await this.subir_imagen();
            }
            let { ID, TITULO, TEXTO_BOTON, LINK, SUBTITULO, COLOR_TITLE, COLOR_SUBTITLE, COLOR_BOTON } = this.banner_a_editar;
            let value = {
                TEXTO_BOTON: TEXTO_BOTON ? TEXTO_BOTON : null,
                LINK: LINK ? LINK : null,
                SUBTITULO: SUBTITULO ? SUBTITULO : null,
                COLOR_TITLE: COLOR_TITLE ? COLOR_TITLE : null,
                COLOR_SUBTITLE: COLOR_SUBTITLE ? COLOR_SUBTITLE : null,
                COLOR_BOTON: COLOR_BOTON ? COLOR_BOTON : null,
            }
            let post_data = {
                ID: ID,
                ID_DOCTOR: this.doctor.ID,
                IMAGEN: this.banner_a_editar.IMAGEN,
                TITULO: TITULO,
                VALUE: JSON.stringify(value),
            }
            await axios.put(GLOBAL_APISERVER + '/private/creadorsitios/doctor/seccion/', post_data
                ).then(response => {
                    if(response.data.response === "success"){
                        $("#modal-nuevo-banner").modal("hide");
                        Swal.fire("¡Excelente!", "banner actualizado", "success");
                        this.obtener_banners();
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
        eliminar_banner: async function(id) {
            Swal.fire({
                title: '¿Está seguro de eliminar este banner?',
                text: "El banner ya no se verá en el sitio",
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
                                Swal.fire("¡Excelente!", "banner eliminado", "success");
                                this.obtener_banners();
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
                    th.banner_a_editar.IMAGEN = response.data.filename;
                }
                document.querySelector('[name="imagen"]').value = "";
            })
            .catch(function(error) {
                console.log(error);
                document.querySelector('[name="imagen"]').value = "";
            });
        },
        formatear_nombre_key: function (op) {
            let res = "";
            switch (op) {
                case "TEXTO_BOTON":
                    res = "Texto botón";
                break;
                case "LINK":
                    res = "Link";
                break;
                case "SUBTITULO":
                    res = "Subtítulo";
                break;
                case "COLOR_TITLE":
                    res = "Color del título";
                break;
                case "COLOR_SUBTITLE":
                    res = "Color del subtítulo";
                break;
                case "COLOR_BOTON":
                    res = "Color del botón";
                break;
                default:
                    res = ""
                    break;
            }
            return res;
        }
    },
});