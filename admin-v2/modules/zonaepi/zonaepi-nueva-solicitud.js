axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.component('v-select', VueSelect.VueSelect);

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        tipos_solicitud: [
            { ID: 0, RAZON_SOCIAL: 'EPIs' },
            { ID: 1, RAZON_SOCIAL: 'Ropa trabajo' }
        ],
        solicitudes: false,
        cantidades_fijas: false,
        formulario: false,
        cantidad: 0,
        campo_restante: {
            NOMBRE: false,
            CORREO: false,
            AREA: false,
            OTRO_AREA: false,
            SITIO: false,
            JEFE: false,
            SITUACION: false,
            PERIORICIDAD: false,
            PRIMER_VISITA: false,
            VISITA: false,
            OTRO_VISITA: false,
            ACTIVIDAD: false
        },
        ajeno: {
            NOMBRE: '',
            CORREO: '',
            AREA: '',
            OTRO_AREA: '',
            SITIO: '',
            JEFE: '',
            SITUACION: '',
            PERIORICIDAD: '',
            PRIMER_VISITA: '',
            VISITA: '',
            OTRO_VISITA: '',
            ACTIVIDAD: ''
        },
        nombre_solicitante: "",
        folio: "",
        areas: [],        
        epis: [],
        ropa: [],
        sitios: [],                         
        eppepc_encontrados: [],          
        eppepc_selected: [],                        
        colaboradores: [],  
        usuario: [],
        articulos_solicitados: [],      
        eppepc_asig: 0,
        vista_mostrar: 0,
        colum_excel: [5, 25, 25, 30, 40, 10, 10, 50],   
    },
    mounted: async function(){
        let th = this; 

        await th.info_usuario();     
        await th.buscar_catalogos();
        
        await th.crear_folio();

        $("#datatable-colaboradores").on("click", ".agregar_articulo", function() {
            let self_input = $(this);
            let puesto = $(this)[0];
            let id = $(puesto).attr("key");            
            th.seleccionar_eppepc(id);
        });
    },
    methods: {
        info_usuario: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/informacion/usuario_panel/')
            this.usuario = response.data.data;

            if(this.usuario.EMAIL == "solicitudes_visita@enel.com.mx"){
                this.solicitudes = true;
                this.vista_mostrar = 1;
            }
            if(this.usuario.EMAIL == "solicitudes_sitio@enel.com.mx"){
                this.solicitudes = true;
                this.vista_mostrar = 1;
                this.cantidades_fijas = true;
            }

        },
        buscar_catalogos: async function (){       
            if(this.table != "") this.table.destroy();                 
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/solicitudes/catalogos/")
                .then(response => {                                            
                    console.log(response);  
                    this.epis = response.data.data.EPIS;
                    this.ropa = response.data.data.ROPA;
                    this.sitios = response.data.data.SITIOS;        
                    this.areas = response.data.data.AREAS;                                
                })
            .catch(error => {
                console.log(error);
            })
            if(this.vista_mostrar == 0){
                this.buildTable(this.epis);
            }
            else{
                this.buildTable(this.ropa);
            }
        },
        buildTable: function(arr){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.table = $('#datatable-colaboradores').DataTable({
                responsive: true,
                data: arr,
                columns: [
                    {data: 'NOMBRE'},                    
                    {data: 'TALLAS'},
                    {
                        data: 'ID',
                        className: "dt-center",
                        render: function(data, type, full, meta) { 
                            // Serializa el objeto 'full' y lo convierte en una cadena JSON
                            var fullDataString = JSON.stringify(full);
                    
                            return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 agregar_articulo" key='${fullDataString}' data-toggle="tooltip" data-placement="top" data-original-title="Editar colaborador">
                                <i class="fas fa-plus"></i>
                            </a>`;
                        }
                    },
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron proyectos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                pageLength: 7
            });
            KTApp.unblockPage();
        },
        seleccionar_eppepc: async function(eppepc){  
            console.log(JSON.parse(eppepc));
            eppepc = JSON.parse(eppepc);
            eppepc.SITIO = [];
            if(eppepc.TALLAS != ""){
                let arr = eppepc.TALLAS.split(',');
                eppepc.TALLAS = arr.map(function(item){
                    return item.trim();
                });
            }
            if (!this.articulos_solicitados.some(obj => obj.ID === eppepc.ID)) {                                 
                this.articulos_solicitados.push(eppepc);                
                toastr.success("Artículo seleccionado");  
            }
            else if(this.articulos_solicitados.some(obj => obj.ID === eppepc.ID) && eppepc.TALLAS == ""){
                toastr.error("Este artículo ya ha sido seleccionado");
            }  
            else if(this.articulos_solicitados.some(obj => obj.ID === eppepc.ID) && eppepc.TALLAS != ""){
                this.articulos_solicitados.push(eppepc);                
                toastr.success("Artículo seleccionado"); 
            } 
        },
        show_modal_buscar_eppepc: async function(){
            $("#modal-buscar-eppepc").modal("show");            
        },
        show_modal_formulario: async function(){

            this.formulario = true;

            $("#modal-formulario").modal("show");            
        },
        generarSolicitud: async function(){

            console.log(this.solicitudes, this.cantidades_fijas);

            if (this.articulos_solicitados.length === 0) {
                return toastr.warning("No se han seleccionado artículos para solicitar.");
            }
            
            if (this.cantidades_fijas == true && this.nombre_solicitante == ''){
                return toastr.warning("Ingrese el nombre de la persona solicitante.");
            }
            
            // this.solicitudes ? this.show_modal_formulario() : this.guardarMaster();

            if(this.solicitudes == true && this.cantidades_fijas == false){
                this.show_modal_formulario();
            }
            else if(this.solicitudes == true && this.cantidades_fijas == true){
                this.guardarMaster();
            }
            else{
                this.guardarMaster();
            }

        },
        guardarMaster: async function(){  
            if(this.articulos_solicitados.length == 0){
                return toastr.warning("No se han seleccionado artículos para solicitar.");
            }

            this.articulos_solicitados.forEach(articulo => {
                if (articulo.NOMBRE === undefined || articulo.NOMBRE === '') {                                        
                    return toastr.warning("Debe ingresar un nombre para cada artículo."); ;
                }
            });
        
            let th = this;  

            toastr.success("En breve se descargará el excel de la solicitud.");

            let send_data = {
                TIPO_SOLICITUD: this.vista_mostrar,
                ARTICULOS: this.articulos_solicitados,
                FORMULARIO: this.formulario,
                RESPUESTAS: this.ajeno,
                SOLICITANTE: this.nombre_solicitante,
                FOLIO: this.folio
            };
            
            const request_url = new URL(GLOBAL_APISERVER + '/private/zonaepi/solicitudes/nueva_solicitud/');
            let response = await axios.post(request_url, send_data)
            
            //Despliegue de información de la respuesta del servicio al guardar
            Swal.fire({
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                showCancelButton: false,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
                allowOutsideClick: false
            }).then(result => {
                if (result.isConfirmed) {
                    location.reload();
                }
            })          

            let nombre_archivo_2 = "Solicitud";       
            
            if(this.vista_mostrar == 0){
                nombre_archivo_2 += " de EPIs";
            }
            else{
                nombre_archivo_2 += " de Ropa de Trabajo";
            }
            
            nombre_archivo_2 += " para " + this.usuario.NOMBRE + " " + new Date().toISOString().slice(0, 10);
            
            this.$nextTick(() => {

                let tabla_reporte = document.getElementById("datatable-solicitud-excel");
                
                $('#datatable-solicitud-excel').find('tr').css('border', '1px solid #000');
                // Exportar la segunda tabla en la segunda hoja
                TableToExcel.convert(tabla_reporte, {
                    name: nombre_archivo_2 + ".xlsx",
                    sheet: {
                        name: 'Solicitud',
                    },
                });
            });        
        },
        guardarAjeno: async function(){  
            if(this.articulos_solicitados.length == 0){
                return toastr.warning("No se han seleccionado artículos para solicitar.");
            }

            for (const articulo of this.articulos_solicitados) {
                if (articulo.NOMBRE === undefined || articulo.NOMBRE === '') {                                        
                    toastr.warning("Debe ingresar un nombre para cada artículo.");
                    return; 
                }
                if (articulo.CANTIDAD === undefined){
                    toastr.warning("Debe ingresar una cantidad para cada artículo.");
                    return; 
                }
                if (articulo.CANTIDAD === 0 || articulo.CANTIDAD === '0'){
                    toastr.warning("No se pueden realizar solicitudes de " + articulo.NOMBRE + " para este sitio.");
                    return; 
                }
            }

            let hasEmptyField = false;

            for (let key in this.ajeno) {
                if (key === 'OTRO_AREA' && this.ajeno.AREA != '**OTRA**') {
                    continue;
                }
                if (key === 'OTRO_VISITA' && this.ajeno.VISITA != '*Otro') {
                    continue;
                }
            
                if (this.ajeno[key] === '') {
                    this.campo_restante[key] = true;
                    hasEmptyField = true;
                }
                else{
                    this.campo_restante[key] = false;
                    hasEmptyField = false;
                }
            }

            console.log(hasEmptyField);
            
            if(!hasEmptyField){
                let th = this;  

                toastr.success("En breve se descargará el excel de la solicitud.");
    
                let send_data = {
                    TIPO_SOLICITUD: this.vista_mostrar,
                    ARTICULOS: this.articulos_solicitados,
                    FORMULARIO: this.formulario,
                    RESPUESTAS: this.ajeno,
                    FOLIO: this.folio
                };
                
                const request_url = new URL(GLOBAL_APISERVER + '/private/zonaepi/solicitudes/nueva_solicitud/');
                let response = await axios.post(request_url, send_data)
                
                //Despliegue de información de la respuesta del servicio al guardar
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then(result => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                })          
    
                let nombre_archivo_2 = "Solicitud";       
                
                if(this.vista_mostrar == 0){
                    nombre_archivo_2 += " de EPIs";
                }
                else{
                    nombre_archivo_2 += " de Ropa de Trabajo";
                }
                
                nombre_archivo_2 += " para " + this.usuario.NOMBRE + " " + new Date().toISOString().slice(0, 10);
                
                this.$nextTick(() => {
    
                    let tabla_reporte = document.getElementById("datatable-solicitud-excel");
                    
                    $('#datatable-solicitud-excel').find('tr').css('border', '1px solid #000');
                    // Exportar la segunda tabla en la segunda hoja
                    TableToExcel.convert(tabla_reporte, {
                        name: nombre_archivo_2 + ".xlsx",
                        sheet: {
                            name: 'Solicitud',
                        },
                    });
                });      
            }     
          
        },
        cantidadFija: async function(_id_ropa, _id_sitio, index){            
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/solicitudes/cantidad_contractual/?id_ropa='+_id_ropa.ID+'&id_sitio='+_id_sitio.ID);
            this.cantidad = response.data.cantidad;
            this.articulos_solicitados[index].CANTIDAD = 0;
            this.$forceUpdate();
            if(this.cantidad == "0") return toastr.error("No se puede realizar solicitudes de este artículo en este sitio.");

        },
        eliminar_EPI: async function(index){
            this.articulos_solicitados.splice(index,1);
        },
        vaciar_encontrados: async function(){                        
            this.articulos_solicitados = []; 
            this.eppepc_asig = 0;              
        }, 
        limpiarRestantes: async function(){
            this.campo_restante = {
                NOMBRE: false,
                CORREO: false,
                AREA: false,
                OTRO_AREA: false,
                SITIO: false,
                JEFE: false,
                SITUACION: false,
                PERIORICIDAD: false,
                PRIMER_VISITA: false,
                VISITA: false,
                OTRO_VISITA: false,
                ACTIVIDAD: false
            }
        },
        agregarFilaVacia: function() {
            toastr.success("Agregar  artículo");  
            try {
                let filaVacia = {
                    EDITANDOTALLAS: "",
                    ID: Date.now(),
                    SITIO: [],
                    RAZON_SOCIAL : "",
                    EDITANDONOMBRE: ""
                    
                };
                response = axios.get( GLOBAL_APISERVER + "/private/zonaepi/solicitudes/catalogos/")
                .then(response => {                                            
                    this.sitios = response.data.data.SITIOS; 
                })
                this.articulos_solicitados.push(filaVacia);
            } catch (error) {
                console.error("Error al agregar fila vacía:", error);
            }
        },
        recargar_pagina: async function (){
            location.href = "./?view=zonaepi-asignar-equipo";    
        },
        crear_folio: function() {
            const ahora = new Date();
            const año = String(ahora.getFullYear()).slice(-2);
            const mes = String(ahora.getMonth() + 1).padStart(2, '0');
            const dia = String(ahora.getDate()).padStart(2, '0');
            const milisegundos = String(ahora.getMilliseconds()).padStart(4, '0');
            this.folio = `${año}${mes}${dia}${milisegundos}`;
        }
    }
});