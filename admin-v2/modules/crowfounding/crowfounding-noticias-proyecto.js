axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        button_quitar_imagen: false,
        imagen: null,
        id_curso: null,
        numero_iconos: 3,
        proyecto: { NOMBRE: "" },
        noticias: [],
        noticia_a_editar: {},
        opcion_guardado: "",
        url: "",
        website_link_proyecto: "",
    },
    mounted: async function() {
        if(id) {
            this.proyecto.ID = id;
            await this.obtener_proyecto();
            await this.obtener_noticias();
        }
        let foto_icono = new KTImageInput('imagen');
        foto_icono.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
        });
        $("#clevercloud-loanding").hide();
    },
    methods: {
        obtener_website: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/website/sitio/')
                .then(response => {
                    if(response.data.response === "error") return;
                    let link = (response.data.data.LINK_ARTICULO + this.proyecto.PERMALINK).replace("articulo", "proyecto");
                    this.website_link_proyecto = link;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_proyecto: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/crowfounding/proyecto/?id=' + this.proyecto.ID)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.proyecto = response.data.data[0];
                    this.nombre_proyecto = this.proyecto.NOMBRE;
                    this.proyecto.ACTIVO = Number(this.proyecto.ACTIVO);
                    this.obtener_website();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        generar_permalink: function () {
            this.proyecto.PERMALINK = (this.proyecto.NOMBRE.replace(/ /g, "_").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi,''));
        },
        obtener_noticias: async function() {
            try {
                let params = {
                    proyecto: this.proyecto.ID
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/noticias/`, { params });
                let { data: noticias = [] } =  response.data;
                this.noticias = noticias;
            } catch (error) {
                console.log(error);
            }   
        },
        obtener_noticia: async function(_id) {
            try {
                let params = {
                    proyecto: this.proyecto.ID,
                    noticia: _id
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/noticia/`, { params })
                let { ID, TITULO, DESCRIPCION, IMAGEN } = response.data.data;
                //procederemos a recortar la fecha para que se visualize en el unput
                let fechaT=response.data.data.FECHA_CREACION;
                let fechaU= fechaT.indexOf(' ');
                let FECHA_CREACION= fechaT.substring(0,fechaU);
            
                this.noticia_a_editar = { ID, TITULO,FECHA_CREACION, DESCRIPCION, IMAGEN };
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
            } catch (error) {
                console.log(error);
            }
        },
        show_modal_nuevo_noticia:function(_op, _id){
            if (_op == "insertar") {
                this.noticia_a_editar = {};
                $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                    .css("background-position", `center`); 
                this.imagen = null;
                $("#modal-nuevo-noticia-label").text("Agregar noticia");
                $("#modal-nuevo-noticia-boton").text("Guardar");
                this.noticia_a_editar.ID_PROYECTO = this.proyecto.ID;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-noticia-label").text("Editar noticia");
                $("#modal-nuevo-noticia-boton").text("Actualizar");
                this.obtener_noticia(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-noticia").modal("show");
        },
        guardar_noticia: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_noticia();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_noticia();
            }
        },
        insertar_noticia: async function() {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'warning', // a bootstrap color
                    size: 'lg' //available custom sizes: sm|lg
                });
                if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                    this.imagen = null;
                    this.noticia_a_editar.IMAGEN = null;
                }else{
                    await this.subir_imagen();
                }
                let response = await axios.post(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/noticia/`, this.noticia_a_editar);
                if (response.data.response == "success") {
                    $("#modal-nuevo-noticia").modal("hide");
                    Swal.fire("¡Excelente!", "Noticia agregado", "success");
                    this.obtener_noticias();
                }
                else{
                    toastr.error(response.data.message);
                }
                KTApp.unblockPage();
            } catch (error) {
                KTApp.unblockPage();
                console.log(error);   
            }
        },
        editar_noticia: async function() {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'warning', // a bootstrap color
                    size: 'lg' //available custom sizes: sm|lg
                });
                if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                    this.imagen = null;
                    this.noticia_a_editar.IMAGEN = null;
                }else{
                    await this.subir_imagen();
                }
                let response = await axios.put(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/noticia/`, this.noticia_a_editar)
                if(response.data.response === "success"){
                    $("#modal-nuevo-noticia").modal("hide");
                    Swal.fire("¡Excelente!", "Noticia actualizada", "success");
                    this.obtener_noticias();
                }
                else {
                    toastr.error(response.data.message);
                }
                KTApp.unblockPage();
            } catch (error) {
                KTApp.unblockPage();
                console.log(error);
            }
        },
        eliminar_noticia: async function(id) {
            try {
                let result = await Swal.fire({
                    title: '¿Está seguro de eliminar este noticia?',
                    text: "El noticia ya no se verá en el sitio",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar'
                  });
                if (result.isConfirmed) {
                    let params = {
                        proyecto: this.proyecto.ID,
                        noticia: id
                    }
                    let response = await axios.delete(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/noticia/`, { params });
                    if(response.data.response === "success"){
                        Swal.fire("¡Excelente!", "Noticia eliminado", "success");
                        this.obtener_noticias();
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                }
            } catch (error) {
                console.log(error);
            }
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
                    th.noticia_a_editar.IMAGEN = response.data.filename;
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