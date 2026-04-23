axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProyecto: true,
        proyecto: { IMAGEN_PRINCIPAL: "" },
        website_link_proyecto: "",
        nombre_proyecto: "",
        repo: GLOBAL_PUBLIC_REPO,
    },
    mounted:function() {
        let th = this;
        this.dropzone_foto_proyecto = new Dropzone('#dropzone_foto_proyecto',{
                url: GLOBAL_APISERVER + '/private/repository/upload_by_name_dir/', // Set the url for your upload script location
                paramName: "myFile", // The name that will be used to transfer the file
                maxFiles: 1,
                maxFilesize:100,
                resizeQuality: 0.6,
                resizeWidth: 800,
                //addRemoveLinks: true,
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
                    if(response.response === "ok") {
                        th.proyecto.IMAGEN_PRINCIPAL = response.filename;
                        $("#modal-foto-proyecto").modal("hide");
                    }else {
                        Swal.fire({
                            title: "Error",
                            text: response.message,
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                },
            });
        if(id) {
            this.vistaNuevoProyecto = false;
            this.proyecto.ID = id;
            this.obtener_proyecto();
        }
    },
    methods: {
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
        obtener_proyecto: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/?proyecto=' + this.proyecto.ID)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.proyecto = response.data.data;
                    this.nombre_proyecto = this.proyecto.NOMBRE_PROYECTO;
                    this.proyecto.ACTIVO = Number(this.proyecto.ACTIVO);
                    this.proyecto.TIPO_MAIZ = Number(this.proyecto.TIPO_MAIZ);
                    this.proyecto.ENTREGAS_DOMICILIO = Number(this.proyecto.ENTREGAS_DOMICILIO);
                    this.proyecto.ENVIOS = Number(this.proyecto.ENVIOS);
                    this.obtener_website();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        generar_permalink: function () {
            this.proyecto.PERMALINK = (this.proyecto.NOMBRE_PROYECTO.replace(/ /g, "_").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi,''));
            //$("#textPermalink").change();
            // obj_to_insert_update.PERMALINK = $("#textNombreProyecto").val().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[0-9`~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'');
        },
        guardar_proyecto: function(opcion) {
            axios
                .post(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/', this.proyecto )
                .then(response => {
                    if(response.data.response === "error") return toast.error(response.data.message);
                    Swal.fire("¡Excelente!", "Proyecto Guardado", "success");
                    if(opcion === 1) {
                        return location.href = "./?view=directorio-maiz-editar-proyecto&menu=directorio-maiz-proyectos&id=" + response.data.id;
                    }
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                })
        },
        editar_proyecto: function(opcion) {
            axios
                .put(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/', this.proyecto )
                .then(response => {
                    if(response.data.response === "error") return toast.error(response.data.message);
                    Swal.fire("¡Excelente!", "Proyecto actualizado", "success");
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                });
        },
        activar_desactivar_producto: function() {
            this.proyecto.ACTIVO = this.proyecto.ACTIVO ? 1 : 0;
            setTimeout(() => {
                this.editar_proyecto(1);
            }, 100)
        },
        agregar_foto: function() {
            $("#modal-foto-proyecto").modal("show");
            this.dropzone_foto_proyecto.removeAllFiles(true);
        },
        subir_foto: function() {
            let th = this;
            th.dropzone_fotos_proyecto.enqueueFiles(th.dropzone_fotos_proyecto.getFilesWithStatus(Dropzone.ADDED));    
        },
        opciones: function(opcion) {
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_proyecto(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=directorio-maiz-editar-proyecto&menu=directorio-maiz-proyectos"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=directorio-maiz&menu=directorio-maiz"; }
            
        },
    },
});