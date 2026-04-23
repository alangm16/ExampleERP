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
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        equipos_proteccion: [],
        equipos_proteccion_excel: [],
        equipos_caducados: [],
        equipo: [],
        archivosUp: [],
        proveedores: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
        hoy: "",        
        observaciones: "",
        fecha_devolucion: "",
        dropzone_files_requi: "",
        dropzone_files_mantenimiento: "",
        dropzone_files_retorno: "",
        proveedor: "",
        global_repo: "",
        id: 0,
        cantidad: 0,
        cantidad_base: 0,
        nuevaFI: "",
        reporte: "",
        colaborador_selected: [],
        //colum_excel: [10, 10, 35, 30, 30, 20, 30]
        colum_excel: [10, 30, 30, 30, 30, 30, 30, 30, 10]
    },
    mounted: function(){        
        this.get_all_equipos_genericos();
        this.obtener_parques();        
        $('#datepicker2').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        });
        let th = this;
        this.global_repo = GLOBAL_PUBLIC_REPO;
   
    },
    methods: {  
        buscar_tecnicos: async function(equipo, id, parque, cantidad){
            this.equipo = equipo;
            this.id = id;
            this.id_parque = parque;
            this.cantidad_base = cantidad;
            $("#modal-buscar-tecnico").modal("show");
            await axios.get(GLOBAL_APISERVER + "/private/zonaepi/search_tecnicos/")
            .then(response => {
                console.log(response);
                this.colaboradores = response.data;
                this.selector = $("#select_colaborador");
                this.selector.empty();
                var option = $("<option>").val("").text("Seleccióna un colaborador");
                this.selector.append(option);
                this.selector.selectpicker("refresh");
                this.colaboradores.forEach(colaborador => {
                    var option = $("<option>").val(colaborador.ID).text(colaborador.NOMBRE);
                    this.selector.append(option);
                    this.selector.selectpicker("refresh");
                });                
                
            }).catch(error => {
                console.log(error);
            });
        },    
        obtener_parques: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_parques_filtro_superadmin/');            
            this.parques = response.data.data;                    
        },
        cerrarModal: async function (){
            $("#modal-mantenimiento").modal("hide");
            $("#modal-baja-equipo").modal("hide");
            $("#modal-retorno-equipo").modal("hide");
            Dropzone.forElement('#dropzone_archivos').removeAllFiles(true);
        },
        get_all_equipos_genericos: async function() {
            let th = this;
            let response3 = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/proveedores_mantenimiento/');  
            this.proveedores = response3.data.data;          
            let response1 = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/check_caducidad_eppepc/');
            console.log(response1, response3);
            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/equipos_genericos/?p='+th.pagina_actual+'&parq='+global_parque)
                th.equipos_proteccion = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/buscar/equipos_genericos/?b='+global_busqueda+'&p='+th.pagina_actual+'&parq='+global_parque)
                th.equipos_proteccion = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            // th.equipos_proteccion.forEach((e,index) => {

                
            // });
            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
            // console.log(th.total_de_paginas);
        },        
        baja_equipo: async function (id){
            this.id = id;
            Swal.fire({
                title: "¡Advertencia!",
                text: "¿Estas segúro que deseas archivar este equipo?",
                icon: "warning",
                comfirmButtonText: "Ok"
            }).then(result => {                
                if (result.isConfirmed) {                        
                    let response2 = axios.post(GLOBAL_APISERVER + '/private/zonaepi/archivar/equipo_generico/?id='+this.id);
                    console.log(response2);
                    if(response2.response === "error"){
                        return toastr.error(response.data.message);  
                    }
                    else{
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Se ha archivado el Equipo",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            console.log(result);
                            if (result.isConfirmed) {                        
                                location.reload();
                            }
                        })
                    }
                }
            })
        },
        ingresar_equipo: async function (id){
            let response2 = await axios.post(GLOBAL_APISERVER + '/private/zonaepi/ingresar/equipo_generico/?cantidad='+this.cantidad+'&id='+this.id);
            console.log(response2);
            if(response2.response === "error"){
                return toastr.error(response.data.message);  
            }
            else{
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Se ha ingresado la cantidad deseada.",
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
        asignar_equipo: async function (){
            let th = this;          

            if(this.colaborador_selected.length == 0) return toastr.error("Selecciona un técnico");
            if(this.cantidad == 0 || this.cantidad == "0") return toastr.error("Indica la cantidad que será asignada");
            if(parseInt(this.cantidad) < 0) return toastr.error("La cantidad asignada no puede ser negativa");            
            if(parseInt(this.cantidad) > parseInt(this.cantidad_base)) return toastr.error("La cantidad asignada no se encuentra disponible.");            

            let post_data = {
                ID_PARQUE: this.id_parque,
                ID_TECNICO: this.colaborador_selected,
                ID: this.id,
                CANTIDAD: this.cantidad
            }  

            console.log(post_data);
            axios
            .post(GLOBAL_APISERVER + "/private/zonaepi/insert_asignacion_generico_tecnico/", post_data)
            .then(response => {
                console.log(response);
                if(response.data.response === "error"){
                    return toastr.error(response.data.message);  
                }                         
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Asignación de Equipo Genérico completada",
                    icon: "success",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    if (result.isConfirmed) {
                        // location.reload();
                        th.modal_reporte();                        
                    }
                })
            })
            .catch(error => {
                console.log(error);
            })
        },
        modal_reporte: async function() {
            let th = this;
            this.reporte = "";

            //====== Generación de fecha actual =======
                let today = new Date();
                const opciones = { year: 'numeric', month: 'long', day: 'numeric' };            
                let hoy = today.toLocaleDateString('es-MX', opciones);
                hoy[0].toUpperCase() + hoy.substring(1);
                console.log(hoy);
            //=========================================

            //====== Obtener información general reporte ======
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/buscar_tecnico/?id='+this.colaborador_selected);            
                this.tecnico_selected = response.data;

                let response2 = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/parque/?id='+this.id_parque);
                this.parque_equipo = response2.data.data;

            //=====================================================

            let reporte = `
            <div class="reporte">
            <table>
                <tr>
                    <th  rowspan="4"> <img style="width:70px;" src="./assets/images/enel_logo.png" alt=""></th>
                    <th rowspan="2" colspan="2" class="title"> SISTEMA DE GESTIÓN INTEGRAL</th>
                    <td class="restrictions">Código: 1</td>
                
                </tr>
                <tr>
                    <td class="restrictions">Versión: 00</td>
                
                </tr>
                <tr>
                    <td rowspan="2" colspan="2" class="title">ASIGNACIÓN DE EQUIPOS GENÉRICOS</td>
                    <td class="restrictions">Actualización: 05/12/2023</td>  
                </tr>
                <tr>
                <td class="restrictions">Página 1 de 1</td>
                </tr>  
            </table>
            <br>        
            <table>
                <tr> 
                    <th colspan="2" class="left">Fecha de asignación:</th>
                    <td colspan="2" class="campo">${hoy}</td>
                    
                </tr>
                <tr> 
                    <th colspan="2" class="left">Nombre del parque:</th>
                    <td colspan="2" class="campo">${th.parque_equipo.NOMBRE}</td>                
                </tr>
                <tr> 
                    <th class="left">Nombre del técnico</th>
                    <td class="campo">${th.tecnico_selected[0].NOMBRE}</td>
                    <th class="left" >Email del tecnico:</th>
                    <td class="campo">${th.tecnico_selected[0].EMAIL}</td>
                </tr>
                <tr>
                    <th colspan"2" class="left">Teléfono del técnico:</th>
                    <td class="espacio">${th.tecnico_selected[0].TELEFONO}</td>
                    <th colspan"2" class="left">Cantidad:</th>
                    <td class="espacio">${th.cantidad}</td>
                
            </table>
            <br>
            <table>
                <tr>
                    <th class="background">ITEM</th>
                    <th class="background">NOMBRE</th>
                    <th class="background">MARCA</th>
                    <th class="background">MODELO</th>
                </tr>
                    <tr>                    
                        <td class="espacio">1</td>
                        <td class="espacio">${th.equipo.NOMBRE}</td>
                        <td class="espacio">${th.equipo.MARCA}</td>
                        <td class="espacio">${th.equipo.MODELO}</td>
                    </tr>
            </table>
            <br>
            <table>
                <tr>
                    <th colspan="9">RESPONSABLE</th>
                </tr>
            </table>
            <table>
            <tr>
                <th class="background">Fecha</th>
                <th colspan="2" class="background">Técnico</th>
            </tr>
            <tr>
                <td class="espacio">${hoy}</td>
                <td colspan="2" class="espacio">${th.tecnico_selected[0].NOMBRE}</td>
            </tr>
            <tr>
                <td class="espacio">Firma</td>
                <td class="espacio"rowspan="2" > </td>
            </tr>
            </table>
            </div>    
            `;

            this.reporte=reporte;
            $("#modal-imprimir").modal("show");

        },
        recargar_pagina: async function (){
            location.reload();    
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: "./assets/css/style.doc.zona.epi.css",
                base: true,
            });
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
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/equipos_genericos/descarga_excel/?b='+global_busqueda+'&parq='+global_parque)
            th.equipos_proteccion_excel = response.data.data;

            //establecer el nombre del archivo
            let nombre_archivo_2 = "Equipos Genéricos";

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

                toastr.success("En breve se descargará el excel del reporte de Equipos genéricos");
                this.$nextTick(() => {
                let tabla_reporte = document.getElementById("datatable-equipos-excel");
                // Exportar la segunda tabla en la segunda hoja
                TableToExcel.convert(tabla_reporte, {
                    name: nombre_archivo_2 + ".xlsx",
                    sheet: {
                        name: 'Equipos Genéricos',
                    },
                });
                })            
            
        },      
    },
});