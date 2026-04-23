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
    mounted: async function() {
        let th = this;
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
        $(".txt-porcentaje").inputmask({ alias : "numeric", min: 0, max: 100, rightAlign: false });
        $(".txt-numero").inputmask({ alias : "numeric", min: 1, rightAlign: false, allowMinus: false });
        this.dropzone_foto_proyecto = new Dropzone('#dropzone_foto_proyecto',{
                url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
                paramName: "myFile", // The name that will be used to transfer the file
                maxFiles: 1,
                maxFilesize:100,
                //addRemoveLinks: true,
                //autoQueue: false, // Make sure the files aren't queued until manually added
                headers: {
                    'token': GLOBAL_TOKEN
                },
                acceptedFiles: "image/*",
                success: function(file, response) { 
                    if(response.response === "ok") {
                        th.proyecto.IMAGEN_PRINCIPAL = response.filename;
                        $("#modal-foto-proyecto").modal("hide");
                    }else {
                        toastr.error(response.message);
                    }
                },
            });
        if(id) {
            this.vistaNuevoProyecto = false;
            this.proyecto.ID = id;
            await this.obtener_proyecto();
        }else {
            this.proyecto.MESES = 1;
        }

        $('#kt_daterangepicker_2').daterangepicker({
            buttonClasses: ' btn',
            applyClass: 'btn-primary',
            cancelClass: 'btn-secondary',
            startDate: moment('2022-01-01', 'YYYY-MM-DD').toDate(),
            endDate: moment('2022-02-01', 'YYYY-MM-DD').toDate(),
        }, function(start, end, label) {
            $('#kt_daterangepicker_2 .form-control').val( start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
            th.proyecto.PLAZO_ESTIMADO = start.format('YYYY-MM-DD');
            th.proyecto.PLAZO_ESTIMADO_FIN = end.format('YYYY-MM-DD');
        });
        $('#kt_daterangepicker_3').daterangepicker({
            buttonClasses: ' btn',
            applyClass: 'btn-primary',
            cancelClass: 'btn-secondary',
            startDate: moment('2022-01-01', 'YYYY-MM-DD').toDate(),
            endDate: moment('2022-02-01', 'YYYY-MM-DD').toDate(),
        }, function(start, end, label) {
            $('#kt_daterangepicker_3 .form-control').val( start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
            th.proyecto.CAMPANIA_ESTIMADO_INI = start.format('YYYY-MM-DD');
            th.proyecto.CAMPANIA_ESTIMADO_FIN = end.format('YYYY-MM-DD');
        });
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
        obtener_proyecto: async function() {
            await axios
                .get(GLOBAL_APISERVER + '/private/crowfounding/proyecto/?id=' + this.proyecto.ID)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.proyecto = response.data.data[0];
                    this.nombre_proyecto = this.proyecto.NOMBRE;
                    this.proyecto.ACTIVO = Number(this.proyecto.ACTIVO);
                    $('#kt_daterangepicker_2 .form-control').val(this.proyecto.PLAZO_ESTIMADO + ' / ' + this.proyecto.PLAZO_ESTIMADO_FIN);
                    $('#kt_daterangepicker_3 .form-control').val(this.proyecto.CAMPANIA_ESTIMADO_INI + ' / ' + this.proyecto.CAMPANIA_ESTIMADO_FIN);
                    this.obtener_website();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        generar_permalink: function () {
            this.proyecto.PERMALINK = (this.proyecto.NOMBRE.replace(/ /g, "_").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi,''));
            //$("#textPermalink").change();
            // obj_to_insert_update.PERMALINK = $("#textNombreProyecto").val().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[0-9`~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'');
        },
        guardar_proyecto: function(opcion) {
            this.proyecto.INVERSION_TOTAL = this.proyecto.INVERSION_TOTAL ? this.proyecto.INVERSION_TOTAL.replaceAll(",","") : 0;
            this.proyecto.CAPITAL_RECAUDADO = this.proyecto.CAPITAL_RECAUDADO ? this.proyecto.CAPITAL_RECAUDADO.replaceAll(",","") : 0;
            axios
                .post(GLOBAL_APISERVER + '/private/crowfounding/proyecto/', this.proyecto )
                .then(response => {
                    // console.log(this.proyecto);
                    // console.log(response.data);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("¡Excelente!", "Proyecto Guardado", "success");
                    if(opcion === 1) {
                        return location.href = "./?view=crowfounding-editar-proyecto&menu=crowfounding-proyectos&id=" + response.data.id;
                    }
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                })
        },
        editar_proyecto: function(opcion) {
            this.proyecto.INVERSION_TOTAL = this.proyecto.INVERSION_TOTAL ? this.proyecto.INVERSION_TOTAL.replaceAll(",","") : 0;
            this.proyecto.CAPITAL_RECAUDADO = this.proyecto.CAPITAL_RECAUDADO ? this.proyecto.CAPITAL_RECAUDADO.replaceAll(",","") : 0;

            axios
                .put(GLOBAL_APISERVER + '/private/crowfounding/proyecto/', this.proyecto )
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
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
            if(opcion === 2) { return location.href ="./?view=crowfounding-editar-proyecto&menu=crowfounding-proyectos"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=crowfounding-proyectos&menu=crowfounding-proyectos"; }
            
        },
    },
});