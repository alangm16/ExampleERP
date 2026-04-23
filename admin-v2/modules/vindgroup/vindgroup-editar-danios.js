axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 
function crear_ventana(_title, _message, _icon, _nombre)
{ 
    Swal.fire({
        title: _title,
        html: _message,
        icon: _icon,
        showCancelButton: false,
        confirmButtonColor: '#550000',
        confirmButtonText: 'OK',
        allowOutsideClick: false
    }).then((result) => {
            if(_icon == "success")
            {
                window.location.href = "./?view=vindgroup-detalle-proyecto-palas&id="+ID_PROYECTO+"&nombre_proyecto="+_nombre;
                //agregar id de proyecto y nombre de proyecto
        
            }
            else
            {
                window.location.href = "./?view=vindgroup-proyectos-tecnico";
                window.history.pushState(null, null, "./");
            }

    });
}

var app = new Vue({
    el: '#vue-content',
    data: {
        drag: false,
        proyect: {},
        id: null,
        nombre: "",
        REPO: "",

        herramientas: [],
        consumibles:[], 
        sustancias: [],      
        telas: [],
        categorias_daños: [],
        preguntas_checklist: [],

        id_proceso: 0,
        id_evidencia: 0,
        index_proceso: 0,
        index_evidencia: 0,

        procesos: [],
        imagenes_evidencias: [],
        id_pregunta: "",

        datos_agravio: {            
            HERRAMIENTAS_COMPLETADO: 0,
            DANIO_COMPLETADO: 0,
            INSUMOS_COMPLETADO: 0,
            MATERIA_COMPLETADO: 0,
            NO_REPARACION: "",
            SERIE: "",
            TIPO_REPARACION: "",
            HUMEDAD_RELATIVA: "",
            TEMPERATURA_AMBIENTE: "",
            CATEGORIZACION_DANIOS: "",
            PROFUNDIDAD: "",
            POSICION: "",
            RADIO_INICIO: "",
            RADIO_FIN: "",
            DIMENSIONES: "",
            BORDE: "",   
            ALTURA_AERO: "",
            LONGITUD_AERO: "",
            FABRICANTE_AERO: "",
            COMPONENTE_AERO: "", 
        },

        btn_guardar_disabled: false,

        //drag
        indice_anterior: null,
        elementos_anteriores: [],

    },
    updated() 
    {
        this.$nextTick(() => 
        {
            $('[data-toggle="popover"]').popover('dispose');
            $('[data-toggle="popover"]').popover();
        });
    },
    mounted: function () { // init
        let th = this;
        this.obtener_preguntas_checklist();
        this.REPO = GLOBAL_PUBLIC_REPO + "/";
        if (ID_DANIO)
        {
            this.id = ID_DANIO;
            this.obtener_info_agravio();          
        }
        else
        {
            this.obtener_info_danios();
        }
    },
    methods: {

        btn_agregar_fotos: async function (id_evidencia, id_proceso, index, index_evi, _id_pregunta)
        {            
            let th = this;
            this.id_evidencia = id_evidencia;
            this.id_proceso = id_proceso;
            this.index_evidencia = index_evi;
            this.index_proceso = index;
            await this.obtner_imagenes_por_aero(_id_pregunta);
            $("#modal-subir-fotos").modal("show");
        },

        btn_fotos_evidencia: function(id_evidencia, id_proceso, index, index_evi){
            let th = this;

            this.id_evidencia = id_evidencia;
            this.id_proceso = id_proceso;
            this.index_evidencia = index_evi;
            this.index_proceso = index;

            if(this.procesos[this.index_proceso].EVIDENCIA_FOTOGRAFICA[this.index_evidencia].IMAGENES.length == 0 || !(this.procesos[this.index_proceso].EVIDENCIA_FOTOGRAFICA[this.index_evidencia].IMAGENES.find(imagen => imagen.ARCHIVADO == 0))){
                return toastr.error("No se cuenta con evidencia fotográfica.")
            }
            $('#modal-fotos-evidencia').modal("show");
        },

        asignar_foto: function (foto){            
            foto.ID_PROCESO = this.id_proceso;
            foto.ID_EVIDENCIA = this.id_evidencia;
            foto.PRINCIPAL = 0;

            const imagenRepetida = this.procesos[this.index_proceso].EVIDENCIA_FOTOGRAFICA[this.index_evidencia].IMAGENES.find((imagen) => {
                return imagen.EVIDENCIA === foto.EVIDENCIA && imagen.ARCHIVADO === foto.ARCHIVADO;
            });
            
            if (imagenRepetida) {
                return toastr.error("Imagen duplicada.");
            }
            
            this.procesos[this.index_proceso].EVIDENCIA_FOTOGRAFICA[this.index_evidencia].IMAGENES.push({...foto});
            return toastr.success("Se añadió correctamente.");
        },    
        
        // asignar_foto_principal: async function (foto){

        //     const imagenPrincipal = this.procesos[this.index_proceso].EVIDENCIA_FOTOGRAFICA[this.index_evidencia].IMAGENES.find(imagen => imagen.PRINCIPAL == 1);

        //     if (imagenPrincipal) {
        //         imagenPrincipal.PRINCIPAL = 0;
        //     }

        //     const imagenEncontrada = this.procesos[this.index_proceso].EVIDENCIA_FOTOGRAFICA[this.index_evidencia].IMAGENES.find((imagen) => imagen === foto);

        //     if (imagenEncontrada) {
        //         imagenEncontrada.PRINCIPAL = 1;
        //     }

        //     return toastr.success("Se ha asignado como imagen principal de la evidencia.");
        // },

        eliminar_foto: async function (foto){
            const imagenEncontrada = this.procesos[this.index_proceso].EVIDENCIA_FOTOGRAFICA[this.index_evidencia].IMAGENES.find((imagen) => imagen === foto);

            if (imagenEncontrada) {
                imagenEncontrada.ARCHIVADO = 1;
            }

            return toastr.warning("Se ha eliminado la imagen de las evidencias.");
        },

        obtener_info_agravio: async function(){
            let response = await axios.get(GLOBAL_APISERVER + `/private/vindgroup/reparaciones/palas/agravio/?ID_COMPONENTE_AEROGENERADOR=${ID_COMPONENTE_AEROGENERADOR}&ID_PROYECTO=${ID_PROYECTO}&ID_DANIO=${ID_DANIO}`);
            if (response.data.response === "error"){
                crear_ventana(response.data.title, response.data.message, response.data.response);
            }
            this.proyect = response.data.data.INFO_PROYECTO[0]; 
            this.herramientas = response.data.data.HERRAMIENTAS;
            this.sustancias = response.data.data.SUSTANCIAS;
            this.telas = response.data.data.TELAS;
            this.consumibles = response.data.data.CONSUMIBLES;  
            this.procesos = response.data.data.PROCESOS;
            
            this.datos_agravio = response.data.data.GENERALES;
            this.obtener_categorias_daños();
            this.agregar_id_pregunta();            
            
        },

        obtener_info_danios: async function (){
            this.obtener_herramientas();
            this.obtener_sustancias();
            this.obtener_telas();
            this.obtener_consumibles();
            this.obtener_categorias_daños();
            this.obtener_info_proyecto();
            this.obtener_procesos();
        },

        obtener_procesos: async function (){
            let response = await axios.get(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/catalogo_procesos/?id_proyecto='+ID_PROYECTO+'&id_componente='+ID_COMPONENTE_AEROGENERADOR);
            this.procesos = response.data.data;
            // this.imagenes_evidencias = response.data.imagenes;
            this.agregar_id_pregunta();
        },

        obtener_info_proyecto: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/vindgroup/reparaciones/palas/agravio/info_proyecto/?ID_COMPONENTE_AEROGENERADOR=${ID_COMPONENTE_AEROGENERADOR}&ID_PROYECTO=${ID_PROYECTO}`);
            this.proyect = response.data.data[0];

        },
        obtener_herramientas: async function (){
            let response = await axios.get(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/catalogo_herramientas/');
            this.herramientas = response.data.data;
        },

        obtener_sustancias: async function (){
            let response = await axios.get(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/catalogo_sustancias/');
            this.sustancias = response.data.data;
        },

        obtener_telas: async function (){
            let response = await axios.get(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/catalogo_telas/');
            this.telas = response.data.data;
        },

        obtener_consumibles: async function (){
            let response = await axios.get(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/catalogo_consumibles/');
            this.consumibles = response.data.data;
        },

        obtener_categorias_daños: async function (){
            let response = await axios.get(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/catalogo_categorizaciones/');
            this.categorias_daños = response.data.data;
        },
        obtener_preguntas_checklist: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/catalogo_checklist/?ID_PROYECTO='+ ID_PROYECTO +'&ID_AEROGENERADOR='+ID_AEROGENERADOR);
            this.preguntas_checklist = response.data.data;
        },
        obtner_imagenes_por_aero: async function (_id_pregunta)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/evidencias/procesos/?ID_PREGUNTA='+ _id_pregunta);
            this.imagenes_evidencias = response.data.data;
            this.id_pregunta = _id_pregunta;
        },
        agregar_id_pregunta: function (){
            this.procesos.forEach(proceso => {
                let pregunta = this.preguntas_checklist.find(pregunta => pregunta.PREGUNTA == proceso.NOMBRE);
                if(pregunta){
                    proceso.ID_PREGUNTA = pregunta.ID;
                }
            });
        },

        guardar_danio: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            

            let nuevosProcesos = this.procesos.map((proceso, index) => (
                {
                    ID_INSTANCIA: proceso.ID_INSTANCIA,
                    ID_PROYECTO: ID_PROYECTO,
                    ID_COMPONENTE_AEROGENERADOR: ID_COMPONENTE_AEROGENERADOR,
                    ID_DANIO: ID_DANIO,
                    ID_PROCESO: proceso.ID_PROCESO,
                    ORDEN: index + 1,
                    PROCESOS: proceso.NOMBRE
                }
            ));

            let send_data = {
                DATA_GENERAL: {
                    "ID_COMPONENTE_AEROGENERADOR": ID_COMPONENTE_AEROGENERADOR,
                    "ID_PROYECTO": ID_PROYECTO,
                    "ID": ID_DANIO //ID del daño, es null si no existe y se hará inserción en lugar de actualización
                },
                DATA_AGRAVIO: this.datos_agravio,
                DATA_HERRAMIENTAS: this.herramientas,
                DATA_SUSTANCIAS: this.sustancias,
                DATA_TELAS: this.telas,
                DATA_CONSUMIBLES: this.consumibles,
                PROCESOS: this.procesos,
                NUEVO_ORDEN: nuevosProcesos,
            }

            let response = null;
            if(!ID_DANIO)
            {
                //Insertar
                response = await axios.post(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/agravio/', send_data);
            }
            else
            {
                //Actualizar
                response = await axios.put(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/palas/agravio/', send_data);
            }
            crear_ventana(response.data.title, response.data.message, response.data.response, this.proyect.NOMBRE_PROYECTO);
            this.btn_guardar_disabled = true;
            KTApp.unblockPage();
            
        },
        acompletar_danio: async function (_variable_proceso, _variable_index){
            Swal.fire({
                title: '¿Estás seguro que deseas marcar como completado?',
                text: "El cambio surtirá efecto cuando se presione el botón de guardar.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: 'primary',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, completar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    if(_variable_index == 'falso')
                    {
                        this.datos_agravio[_variable_proceso] = 1;
                    }
                    else
                    {
                        this.procesos[_variable_index][_variable_proceso] = 1;
                    }
                }
            });
        },
        agregar_evidencia: function()
        {
            $("#modalDropzone").modal("show");
        },
        inicio_drag: function(_event)
        {
            this.indice_anterior = _event.oldIndex;
            this.elementos_anteriores = [...this.procesos];

        },
        final_drag: function(_event)
        {
            //verificar si se movió el elemento
            if(this.indice_anterior != _event.newIndex)
            {
                const nuevo_indice = _event.newIndex;
                let th = this;
    
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¿Deseas mover este proceso a la posición " + (nuevo_indice + 1) + "?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, mover',
                    cancelButtonText: 'No, cancelar'
                }).then((result) => {
                    if (result.isConfirmed) 
                    {
                        console.log("Elemento movido");
                    }
                    else
                    {
                        th.procesos.splice(nuevo_indice, 1);
                        th.procesos.splice(th.indice_anterior, 0, th.elementos_anteriores[th.indice_anterior]);
                    }
                });
            }
        }

    },
    components: {
        draggable: vuedraggable
    }
});

var appmodalDropzone = new Vue({
    el: '#modalDropzone',
    data: {
        list_imagenes: [],
        dropzone_image: null,

    },
    mounted: function () { // init
        let th = this;
        this.get_generic_dropzone();

        //cuando se cierre el modal
        $('#modalDropzone').on('hidden.bs.modal', function (e) {
            th.limpirar_dropzone();
        });
    },
    methods: {
        get_generic_dropzone: function()
        {
            let th = this;
            let uploadedFilesCount = 0;
            // this.dropzone_image.autoDiscover = false;
            this.dropzone_image = new Dropzone (  "#dropzone_imagenes",
                                                    {
                                                        url: GLOBAL_APISERVER + "/public/repository/upload/",
                                                        paramName: "myFile",
                                                        autoProcessQueue: true,
                                                        acceptedFiles: ".jpg, .png, .jpeg",
                                                        // maxFiles: 1,
                                                        addRemoveLinks: true,
                                                        dictRemoveFile: "Quitar archivo",
                                                        dictInvalidFileType: "Tipo de archivo no válido",
                                                        headers: {
                                                            'token': GLOBAL_TOKEN,
                                                            'sesion': GLOBAL_SESION
                                                        },
                                                        success: function(file, response)
                                                        {
                                                            if(response.filename) 
                                                            {
                                                                th.guardar_evidencias(response.filename);                                                                
                                                            }
                                                        }
                                                    }
            );
        },
        guardar_evidencias: async function(_filename)
        {
            let response = await axios.post(GLOBAL_APISERVER + '/private/vindgroup/reparaciones/insertar/evidencia/checklist/?ID_PREGUNTA='+app.id_pregunta+'&ID_PROYECTO='+ ID_PROYECTO +'&EVIDENCIA='+_filename);
            if (response.data.response === "error")
            {
                Swal.fire({
                    title: response.data.title,
                    text: response.data.message,
                    icon: response.data.response,
                    confirmButtonText: 'Ok'
                }).then(result => {
                    if (result.isConfirmed) {
                        //limpiar dropzone
                        this.dropzone_image.removeAllFiles();
                    }
                });
            }
        },
        limpirar_dropzone: function()
        {
            this.dropzone_image.removeAllFiles();
            app.obtner_imagenes_por_aero(app.id_pregunta);
        }


    },
});
