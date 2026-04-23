axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",        
        total_de_resultados:"" 
    },
    mounted: function function_name() {
        if (global_busqueda !== null) { this.busqueda = global_busqueda; }        
    },
    methods: {
        ejecutar_busqueda: function(){            
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);            
            window.location.href = _url;
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        tecnicos: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
        asignaciones: [],
        reporte: "",
        tecnico: []
    },
    mounted: function(){        
        this.get_tecnicos();
    },
    methods: {
        cerrarModal: async function (){
            $("#modal-imprimir").modal("hide");
        },
        mostrarAsignaciones: async function(id){
            console.log("hola alberto",id);
                await axios
                .get( GLOBAL_APISERVER + "/private/zonaepi/get_asignaciones_by_colaborador/?tecnico="+id)
                .then(response => {
                    console.log(response); 
                    this.asignaciones = response.data.asignaciones; 
                    this.tecnico = response.data.tecnico;               
                })
                .catch(error => {
                    console.log(error);
                });
                if(this.asignaciones.length==0){                                 
                    return toastr.error("No hay asignaciones para este técnico");
                }
                else{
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
                        <td rowspan="2" colspan="2" class="title">ASIGNACIÓN DE EQUIPOS DE PROTECCIÓN (EPPs Y EPCs)</td>
                        <td class="restrictions">Actualización: ${hoy}</td>  
                    </tr>
                    <tr>
                       <td class="restrictions">Página 1 de 1</td>
                    </tr>  
                </table>
                <br>        
                <table>
                    <tr> 
                        <th class="left">Nombre del técnico</th>
                        <td class="campo">${th.tecnico.NOMBRE}</td>
                        <th class="left" >Email del tecnico:</th>
                        <td class="campo">${th.tecnico.EMAIL}</td>
                    </tr>
                    <tr>
                        <th colspan"2" class="left">Teléfono del técnico:</th>
                        <td class="espacio">${th.tecnico.TELEFONO}</td>
                        <th colspan"2" class="left">Cantidad de EPPs/EPCs :</th>
                        <td class="espacio">${th.asignaciones.length}</td>
                    
                </table>
                <br>
                <table>
                    <tr>
                        <th class="background">ITEM</th>
                        <th class="background">NOMBRE</th>
                        <th class="background">MARCA</th>
                        <th class="background">MODELO</th>
                        <th class="restrictions background horas">NÚMERO DE SERIE</th>                                                                        
                        <th class="restrictions background horas">PRÓXIMA INSPECCCIÓN</th>
                        <th class="restrictions background horas">NOMBRE DEL PROYECTO</th>
                        <th class="restrictions background horas">NOMBRE DEL PARQUE</th>
                        <th class="restrictions background horas">INICIO ASIGNACION</th>
                        <th class="restrictions background horas">FIN ASIGNACION</th>
                    </tr>`;
                this.asignaciones.forEach((equipo, index) => {
                    if (equipo.FECHA_INICIO == null){
                        equipo.FECHA_INICIO = "No Aplica";
                    }
                    if (equipo.FECHA_FIN == null){
                        equipo.FECHA_FIN = "No Aplica";
                    }
                    if (equipo.ID_EQUIPO_CONSUMIBLE){
                        equipo.equipo.NUMERO_SERIE = "N/A";
                        equipo.equipo.PROXIMA_INSPECCION = "N/A";
                        equipo.NOMBRE_PROYECTO = "Cantidad: " + equipo.equipo.CANTIDAD;
                    }
                    reporte += `
                        <tr>                    
                            <td class="espacio">${index+1}</td>
                            <td class="espacio">${equipo.equipo.NOMBRE}</td>
                            <td class="espacio">${equipo.equipo.MARCA}</td>
                            <td class="espacio">${equipo.equipo.MODELO}</td>
                            <td class="espacio">${equipo.equipo.NUMERO_SERIE}</td>                
                            <td class="espacio">${equipo.equipo.PROXIMA_INSPECCION}</td>
                            <td class="espacio">${equipo.NOMBRE_PROYECTO}</td>
                            <td class="espacio">${equipo.NOMBRE_PARQUE}</td>
                            <td class="espacio">${equipo.FECHA_INICIO}</td>
                            <td class="espacio">${equipo.FECHA_FIN}</td>
                        </tr>`;
                });
                reporte+=`</table>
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
                        <td colspan="2" class="espacio">${th.tecnico.NOMBRE}</td>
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
                }


        },
        get_tecnicos: async function() {
            let th = this;

            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_tecnicos/?p='+th.pagina_actual)
                th.tecnicos = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/buscar/tecnicos/?b='+global_busqueda+'&p='+th.pagina_actual)                
                th.tecnicos = response.data.data;
                appSearch.total_de_resultados = response.data.total;                
            }
            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
            // console.log(th.total_de_paginas);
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