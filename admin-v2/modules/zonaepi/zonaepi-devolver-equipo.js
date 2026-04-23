axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests



var app = new Vue({
    el: '#vue-content',
    data: {
        termino_tecnico: "",        
        band_tec: false,        
        tecnicos_encontrados: [],
        asignaciones_encontrados: [],
        tecnico_selected: {},
        asignacion_selected: {},
        eppepc_selected: [],
        nombre_proyecto: "",
        reporte: "",
        comentario: "",
        fechaFormateada: "",
        colaborador_selected: [],
        colaboradores: [],
        devoluciones: []
    },
    mounted: async function(){
        if(id){
            this.seleccionar_tecnico(id);
        }
    },
    methods: {
        cancelar: async function (){
            this.tecnicos_encontrados = [];
            this.asignaciones_encontrados = [];
            this.tecnico_selected = [];
            this.asignacion_selected = [];
            this.eppepc_selected = [];
        },
        show_modal_buscar_tecnico: async function(){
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
        buscar_tecnico: async function (){
            if(!this.termino_tecnico) return toastr.error("Escribe un término para buscar técnico");
            let th = this;           
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/search_tecnico/?b="+this.termino_tecnico)
                .then(response => {                    
                    if(response.response === "error") return;  
                    this.tecnicos_encontrados = response.data;
                    if(this.tecnicos_encontrados.length==0){
                        this.band_tec = false;
                        return toastr.error("No hubo resultados para esta búsqueda");
                    }
                    this.band_tec = true;
                })
            .catch(error => {
                console.log(error);
            });
        },
        seleccionar_tecnico: async function(tecnico){  
            console.log(tecnico);
            if (tecnico == ""){
                toastr.error("Selecciona un Colaborador");  
            }
            else{
                await axios.get( GLOBAL_APISERVER + "/private/zonaepi/buscar_tecnico/?id="+tecnico)
                .then(response => {         
                    this.tecnico_selected = response.data[0];
                })
                .catch(error => {
                    console.log(error);
                })            
                this.buscar_asignaciones();
                toastr.success("Colaborador seleccionado");   
            }      
        },
        buscar_asignaciones: async function (){            
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/search_asignaciones_tecnico/?idTec="+this.tecnico_selected.ID)
                .then(response => {         
                    // console.log(response);
                    $("#modal-buscar-tecnico").modal("hide");     
                    if(response.response === "error") return;    
                    this.asignaciones_encontrados = response.data;
                    if(this.asignaciones_encontrados.length==0){                                 
                        return toastr.error("No hay asignaciones para este técnico");
                    }                                                                                                              
                })
            .catch(error => {
                console.log(error);
            })
            if (id_equipo){
                let equipo = this.asignaciones_encontrados.find(element => element.ID == id_equipo);    
                let index = this.asignaciones_encontrados.findIndex(element => element.ID == id_equipo); 
                this.$nextTick(function () {
                    document.querySelector("#check"+index).checked = true;
                });                                                   
                this.devolverenGrupo(equipo);
            }
        },
        recargar_pagina: async function (){
            location.href = "./?view=zonaepi-devolver-equipo";    
        },
        devolver_equipo: async function(){  
            if(this.devoluciones.length == 0){
                Swal.fire({
                    title: 'Error',
                    text: 'Seleccione un equipo para devolver',
                    icon: 'error',
                    showConfirmButton: true,
                    textConfirmButton: 'Aceptar'
                });
            }
            else{
            console.log(this.devoluciones.length);            
            $("#modal-comentario").modal("show");
            }
        },   
        mantenimientoEquipo: async function(asignacion){
            console.log("Hola Alberto",asignacion);
        },
        devolverenGrupo: async function(asignacion){
            console.log(asignacion);
            if(this.devoluciones.includes(asignacion)){                
                this.devoluciones = this.devoluciones.filter(function(value){
                    return value != asignacion;
                })                
                console.log("ya lo contiene", this.devoluciones);
            }
            else{
                this.devoluciones.push(asignacion);
                console.log(this.devoluciones);
            }            
        },
        completar_devolucion: async function(){
            this.$forceUpdate();
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            this.fechaFormateada = `${year}-${month}-${day}`;    
            console.log(this.fechaFormateada);
            if (this.comentario != ""){
                this.devoluciones.forEach(element => {
                    if (element.COMENTARIO == undefined){
                        element.COMENTARIO = "";
                    }
                    element.COMENTARIO = element.COMENTARIO.concat(' - ', this.comentario);
                });
            }
            else{
                this.devoluciones.forEach(element => {
                    if (element.COMENTARIO == undefined){
                        element.COMENTARIO = "";
                    }            
                });
            }
            let post_data = this.devoluciones;
            console.log(post_data);
            await axios.put( GLOBAL_APISERVER + "/private/zonaepi/devolver_equipo/",post_data)
                .then(response => {         
                    console.log(response);
                    if(response.response === "error") return;        
                    $("#modal-comentario").modal("hide");                
                    this.modal_reporte();           
                })
            .catch(error => {
                console.log(error);
            })
        }, 
        modal_reporte: async function() {
            let th = this;
            this.reporte = "";
            let today = new Date();
            const opciones = { year: 'numeric', month: 'long', day: 'numeric' };            
            let hoy = today.toLocaleDateString('es-MX', opciones);
            hoy[0].toUpperCase() + hoy.substring(1);
            console.log(hoy);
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
                <td rowspan="2" colspan="2" class="title">DEVOLUCIÓN DE EQUIPOS DE PROTECCIÓN (EPPs Y EPCs)</td>
                <td class="restrictions">Actualización: 15/02/2023</td>  
            </tr>
            <tr>
               <td class="restrictions">Página 1 de 1</td>
            </tr>  
        </table>
        <br>        
        <table>
            <tr> 
                <th colspan="2" class="left">Nombre del parque:</th>
                <td colspan="2" class="campo">${th.tecnico_selected.NOMBRE_PARQUE}</td>                
            </tr>
            <tr> 
                <th class="left">Nombre del técnico</th>
                <td class="campo">${th.tecnico_selected.NOMBRE}</td>
                <th class="left" >Email del tecnico:</th>
                <td class="campo">${th.tecnico_selected.EMAIL}</td>
            </tr>
            <tr>
                <th colspan"2" class="left">Teléfono del técnico:</th>
                <td class="espacio">${th.tecnico_selected.TELEFONO}</td>
                <th colspan"2" class="left">Cantidad de EPPs/EPCs :</th>
                <td class="espacio">1</td>
            
        </table>
        <br>
        <table>
            <tr>
                <th class="background">ITEM</th>
                <th class="background">NOMBRE</th>
                <th class="background">MARCA</th>
                <th class="background">MODELO</th>
                <th class="background">NÚMERO DE SERIE</th>                
                <th class="background">COMENTARIO</th>
                <th class="background">INICIO DE ASIGNACIÓN</th>
                <th class="background">FIN DE ASIGNACIÓN</th>
                <th class="background">NOMBRE DEL PROYECTO</th>
            </tr>`;        
            this.devoluciones.forEach((devolucion, index) =>{
                reporte += `
                <tr>                    
                    <td class="espacio">${index+1}</td>
                    <td class="espacio">${devolucion.NOMBRE}</td>
                    <td class="espacio">${devolucion.MARCA}</td>
                    <td class="espacio">${devolucion.MODELO}</td>
                    <td class="espacio">${devolucion.NUMERO_SERIE}</td>
                    <td class="espacio">${devolucion.COMENTARIO}</td>
                    <td class="espacio">${devolucion.FECHA_INICIO}</td>
                    <td class="espacio">${th.fechaFormateada}</td>
                    <td class="espacio">${devolucion.NOMBRE_PROYECTO}</td>                    
                </tr>`;    
            })
    
        reporte+=`</table>
        <br>
        <table>
            <tr>
                <th colspan="9">RESPONSABLE</th>
            </tr>
        </table>
        <table>
            <tr>
                <th class="background">Fecha de devolución</th>
                <th colspan="2" class="background">Técnico</th>
            </tr>
            <tr>
                <td class="espacio">${hoy}</td>
                <td colspan="2" class="espacio">${th.tecnico_selected.NOMBRE}</td>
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
    },
});