axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        parque: "",
        estado: "",
        parques: [],
        estados: [],
        envioCorreo: false        
    },
    mounted: function function_name() {    
        this.obtener_parques();
        this.obtener_estados();
        if (global_busqueda !== null) { this.busqueda = global_busqueda; }  
        if (global_parque !== null) { this.parque = global_parque; }       
        if (global_estado !== null) { this.estado = global_estado; }            
    },
    methods: {
        obtener_parques: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_parques_filtro_superadmin/');            
            this.parques = response.data.data;            
        },
        obtener_estados: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_estados_equipos_proteccion/');
            if(response.data.response === "ok"){
                this.estados = response.data.data;
            }
            else{
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                })
            }            
            
        },
        ejecutar_busqueda: function(){
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);     
            _url.searchParams.set('parq', this.parque);       
            _url.searchParams.set('estado', this.estado);       
            window.location.href = _url;
        },        
        descargar_excel: async function()
        {
            app.exportar_excel_reporte();
        },
        corte_de_caja: async function(){

            await Swal.fire({
                title: "¿Desea notificar vía correo electrónico?",
                text: "Se notificará a los técnicos que tengan asignado un equipo caducado ",
                icon: "success",
                showCancelButton: true,
                comfirmButtonText: "Si",
                cancelButtonText: "No"
            }).then(result => {
                if (result.isConfirmed) {
                    this.envioCorreo = true;
                }
            })

            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/corte_de_caja/equipos_caducados/?envioCorreo='+this.envioCorreo);       
            app.equipos_caducados = response.data.data;   

            if(response.response === "error"){
                return toastr.error(response.data.message);  
            }
            
            if(response.data.correoFaltante && response.data.envioCorreo){
                Swal.fire({
                    title: "Correo electrónico faltante",
                    text: "No se cuenta con el correo electrónico de uno o más técnicos que tiene asignado un equipo caducado. Por lo que no se pudo enviar la notificación.",
                    icon: "warning",
                    comfirmButtonText: "Ok"
                })
            }
            else if(response.data.envioCorreo){
                Swal.fire({
                    title: "¡Correos enviados con éxito!",
                    text: "Se le ha notificado a los técnicos de la caducidad de los equipos.",
                    icon: "success",
                    comfirmButtonText: "Ok"
                })
            }

            let nombre_archivo_2 = "Equipos de Protección caducados o próximos a caducar";           
            
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombre_archivo_2 += `_${dia}-${mes}-${anio}`;

                toastr.success("En breve se descargará el excel del reporte de Equipos de Protección");
                this.$nextTick(() => {
                let tabla_reporte = document.getElementById("datatable-equipos-caducados-excel");

                // Exportar la segunda tabla en la segunda hoja
            TableToExcel.convert(tabla_reporte, {
                name: nombre_archivo_2 + ".xlsx",
                sheet: {
                    name: 'Equipos de Protección',
                },
            });
            })  

            this.envioCorreo = false;
        
        }

    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        equipos_proteccion: [],
        equipos_caducados: [],
        equipos_proteccion_excel: [],
        archivosUp: [],
        proveedores: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
        hoy: "",        
        observaciones: "",
        folio: "",
        fecha_devolucion: "",
        dropzone_files_requi: "",
        dropzone_files_mantenimiento: "",
        dropzone_files_retorno: "",
        proveedor: "",
        global_repo: "",
        id: 0,
        nuevaFI: "",
        //colum_excel: [10, 60, 30, 25, 35, 35, 20, 20]
        colum_excel: [10, 30, 30, 30, 30, 30, 30,30, 30, 30, 30, 30, 30, 10],
        informacion_mantenimiento_comp: [], //se guardan certificados y mas datos del historial de mantenimiento (segun el equipo)
        informacion_mantenimiento: [], //datos filtrados
        fechas_historial_mant: [], //las fechas que se muestran en el select
        fecha_filtro: "", //para filtrar certificados por fecha

    },
    mounted: function(){        
        this.get_all_equipos_proteccion();
        this.obtener_parques();        
        this.check_necesita_revision_eppepc();
        this.chec_previa_asignacion();
        
        $('#datepicker2').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        });
        let th = this;
        this.global_repo = GLOBAL_PUBLIC_REPO;


        // DROPZONE FILE
        this.dropzone_files_requi = new Dropzone('#dropzone_archivos',{
            url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/', // Set the url for your upload script location
            paramName: "myfile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: false,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "",
            success : function(file, response) { 
                console.log(response);
                th.archivosUp.push({FILENAME: response.filename, NAME: response.name});
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                }else{
                    
                }
                KTApp.unblockPage();
            }
        });
        this.dropzone_files_mantenimiento = new Dropzone('#dropzone_archivos_mantenimiento',{
            url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/', // Set the url for your upload script location
            paramName: "myfile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: false,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "",
            success : function(file, response) { 
                console.log(response);
                th.archivosUp.push({FILENAME: response.filename, NAME: response.name});
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                }else{
                    
                }
                KTApp.unblockPage();
            }
        });
        this.dropzone_files_retorno = new Dropzone('#dropzone_archivos_retorno',{
            url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/', // Set the url for your upload script location
            paramName: "myfile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: false,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "",
            success : function(file, response) { 
                console.log(response);
                th.archivosUp.push({FILENAME: response.filename, NAME: response.name});
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                }else{
                    
                }
                KTApp.unblockPage();
            }
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone_files_requi.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });
   
    },
    methods: {       
        chec_previa_asignacion: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/check_asignacion_previa/');                                       
        },

        obtener_parques: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_parques_filtro_superadmin/');            
            this.parques = response.data.data;                    
        },

        check_necesita_revision_eppepc: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/check_necesita_revision_eppepc/');
        },
        
        cerrarModal: async function (){
            $("#modal-mantenimiento").modal("hide");
            $("#modal-baja-equipo").modal("hide");
            $("#modal-retorno-equipo").modal("hide");
            Dropzone.forElement('#dropzone_archivos').removeAllFiles(true);
        },
        eliminar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_files_requi.removeAllFiles(true);
            this.archivosUp = [];
        },
        get_all_equipos_proteccion: async function() {
            let th = this;
            let response3 = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/proveedores_mantenimiento/');  
            this.proveedores = response3.data.data;          
            let response1 = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/check_caducidad_eppepc/');
            console.log(response1, response3);
            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/equipos_proteccion/?p='+th.pagina_actual+'&parq='+global_parque+'&estado='+global_estado)
                th.equipos_proteccion = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/buscar/equipos_proteccion/?b='+global_busqueda+'&p='+th.pagina_actual+'&parq='+global_parque+'&estado='+global_estado)
                th.equipos_proteccion = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            // th.equipos_proteccion.forEach((e,index) => {

                
            // });
            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
            // console.log(th.total_de_paginas);
        },
        modal_retorno_equipo: async function (id){
            $("#modal-retorno-equipo").modal("show");
            console.log(id);
            this.id = id;
        },
        
        // Método para enviar la solicitud al servidor para cambiar el estado a no utilizable
        cambiar_estado_no_utilizable: async function (id) {
            this.id = id;
    
            if (this.archivosUp.length != 0) {
                console.log("archivos presentes");
                this.data = {
                    OBSERVACIONES: this.observaciones,
                    ID: this.id,
                    ARCHIVO: this.archivosUp[0].FILENAME,
                    NOMBRE_ARCHIVO: this.archivosUp[0].NAME,
                    ACCION: "no utilizable"
                }
            } else {
                console.log("sin archivos");
                this.data = {
                    OBSERVACIONES: this.observaciones,
                    ID: this.id,
                    ACCION: "no utilizable"
                }
            }
            
            let response2 = await axios.put(GLOBAL_APISERVER + '/private/zonaepi/mandar_mantenimiento/', this.data);
            console.log(response2);
            if (response2.response === "error") {
                return toastr.error(response2.data.message); // Manejo de error
            } else {
                Swal.fire({
                    title: "¡Actualizado!",
                    text: "El estado del equipo ha sido cambiado a No Utilizable",
                    icon: "success",
                    confirmButtonText: "Ok"
                }).then(result => {
                    console.log(result);
                    if (result.isConfirmed) {
                        location.reload();
                    }
                })
            }
        },

        ////////////////////////////////
        modal_baja_equipo: async function (id){
            $("#modal-baja-equipo").modal("show");
            console.log(id);
            this.id = id;
        },
        eliminar_equipo: async function (id){
            this.id = id;
            Swal.fire({
                title: "Confirmación",
                text: "¿Estas seguro de archivar el equipo?",
                icon: "warning",
                comfirmButtonText: "Ok"
            }).then(result => {
                console.log(result);
                if (result.isConfirmed) {
                    this.archivar_equipo(this.id);
                    // location.reload();
                }
            })
        },
        archivar_equipo: async function (id){
            let response2 = await axios.post(GLOBAL_APISERVER + '/private/zonaepi/archivar/equipo_proteccion/?id='+id);
            console.log(response2);
            if(response2.response === "error"){
                return toastr.error(response2.data.message);  
            }
            else{
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Equipo archivado",
                    icon: "success",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    console.log(result);
                    if (result.isConfirmed) {                        
                        location.reload();
                    }
                })
            }
        },
        baja_equipo_manteniemiento: async function (){
            if (this.observaciones == ""){
                return toastr.error("Se debe de ingresar un motivo de la baja");
            }
            else{
                console.log(this.id);
                Swal.fire({
                    title: "Confirmación",
                    text: "¿Estas seguro de dar de baja el equipo?",
                    icon: "warning",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    console.log(result);
                    if (result.isConfirmed) {
                        this.baja_equipo(this.id);
                        // location.reload();
                    }
                })
            }
        },
        baja_equipo: async function (id){
            this.id = id;
            
            if (this.archivosUp.length != 0){
                console.log("alberto");
                this.data = {
                    OBSERVACIONES: this.observaciones,
                    ID: this.id,                                        
                    ARCHIVO: this.archivosUp[0].FILENAME,
                    NOMBRE_ARCHIVO: this.archivosUp[0].NAME,
                    ACCION: "baja de equipo"
                }
            }
            else{
                console.log("ojeda");
                this.data = {
                    OBSERVACIONES: this.observaciones,
                    ID: this.id,                                                          
                    ACCION: "baja de equipo"
                }
            }
            let response2 = await axios.put(GLOBAL_APISERVER + '/private/zonaepi/mandar_mantenimiento/',this.data);
            console.log(response2);
            if(response2.response === "error"){
                return toastr.error(response.data.message);  
            }
            else{
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Se dio de baja el Equipo",
                    icon: "success",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    console.log(result);
                    if (result.isConfirmed) {                        
                        location.reload();
                    }
                })
            }
        },
        
        modalMantenimiento: async function (id){
            $("#modal-mantenimiento").modal("show");
            const ahora = new Date();
            const año = ahora.getFullYear();
            const mes = String(ahora.getMonth() + 1).padStart(2, '0');
            const dia = String(ahora.getDate()).padStart(2, '0');
            const milisegundos = String(ahora.getTime() % 100).padStart(2, '0');

            this.folio = `${año}${mes}${dia}${milisegundos}`;
            this.id = id;
        }, 
        mover_pagina: function(_p){
            var _url = new URL(window.location.href);
            _url.searchParams.set('p', _p);
            window.location.href = _url;
        },
        format_date(_f){
            if (_f) {
                return moment(String(_f)).format('DD/MM/YYYY')
            }
        },
        exportar_excel_reporte: async function()
        {     
            let th = this;

            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/equipos_proteccion/descarga_excel/?b='+global_busqueda+'&parq='+global_parque+'&estado='+global_estado)
            th.equipos_proteccion_excel = response.data.data;            

            //establecer el nombre del archivo
            let nombre_archivo_2 = "Equipos de Protección";

            if(global_parque){
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/parque/?id='+global_parque);
                nombre_archivo_2 += "_"+response.data.data.NOMBRE;                
            }
            if(global_estado){
                nombre_archivo_2 += "_"+global_estado;
            }            
            
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombre_archivo_2 += `_${dia}-${mes}-${anio}`;

                toastr.success("En breve se descargará el excel del reporte de Equipos de Protección");
                this.$nextTick(() => {
                let tabla_reporte = document.getElementById("datatable-equipos-excel");
                // Exportar la segunda tabla en la segunda hoja
                TableToExcel.convert(tabla_reporte, {
                    name: nombre_archivo_2 + ".xlsx",
                    sheet: {
                        name: 'Equipos de Protección',
                    },
                });
                })            
        },
        ver_certificados_mantenimiento: async function(equipo_id)
        {
            this.informacion_mantenimiento = [];//para que cargue datos nuevos
            await this.get_all_historial_mantenimiento(equipo_id);

            $("#modal-certificados-equipo").modal("show");
        },
        get_all_historial_mantenimiento: async function(id)
        {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando datos...'
            });

            let response_certificados = await axios.get(`${GLOBAL_APISERVER}/private/zonaepi/get_certificados_by_equipo/?equipo_id=` + id);
            
            this.informacion_mantenimiento_comp = response_certificados.data.data;

            this.informacion_mantenimiento = [...this.informacion_mantenimiento_comp]; //en un inicio le cargo los datos completos

            this.fechas_historial_mant = [...new Set(this.informacion_mantenimiento_comp.map(item => item.FECHA_RETORNO))];//para que no muestre las fechas repetidas, en caso de que haya mas de 1 registro
            
            KTApp.unblockPage();
        },
        filtrar_datos_mantenimiento: function() 
        {
            if (this.fecha_filtro) 
            {
                this.informacion_mantenimiento = this.informacion_mantenimiento_comp.filter(item => item.FECHA_RETORNO === this.fecha_filtro); //aqui los filtro por fecha
            } 
            else 
            {
                this.informacion_mantenimiento = [...this.informacion_mantenimiento_comp]; //si no se selecciona fecha, muestro todos
            }
        },
        descargar_archivo: async function(archivo, nombre)
        {
            axios({
                url: GLOBAL_PUBLIC_REPO+"/"+archivo,
                method: 'GET',
                responseType: 'blob'
            })
            .then((response) => {
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', nombre);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            })
        },

    },
});