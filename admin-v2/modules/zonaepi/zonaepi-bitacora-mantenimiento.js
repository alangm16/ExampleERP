axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        fecha:  "",
        total_de_resultados:""        
    },
    mounted: function function_name() {
        if (global_busqueda !== null) { this.busqueda = global_busqueda; }
        if (global_fecha !== null) { this.fecha = global_fecha; }
        $("input[name='fecha']").val(this.fecha);
    },
    methods: {
        ejecutar_busqueda: function(){
            this.fecha = $("input[name='fecha']").val();
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);
            _url.searchParams.set('f', this.fecha);
            window.location.href = _url;
        },
        limpiar_date: function(){
            $("input[name='fecha']").val("");
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        asignaciones: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
        asignacion: [],
        reporte: "",
        tecnico: []
    },
    mounted: function(){
        $('#datepicker').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        });
        this.repo= GLOBAL_PUBLIC_REPO;
        this.get_all_asignaciones();
    },
    methods: {
        download: function(archivoN) {
            // console.log(archivoN, this.repo);
            axios({
                  url: this.repo+"/"+archivoN,
                  method: 'GET',
                  responseType: 'blob'
            })
                  .then((response) => {
                    // console.log(response);
                    const t = response.config.url.split('.');
                    const ts = t[t.length-1];
                    const tipo = response.data.type.split('/');
                    const typed = tipo[1];
                    console.log(typed, ts);
                        const url = window.URL
                              .createObjectURL(new Blob([response.data]));
                        const link = document.createElement('a');
                        link.href = url;
                        link.setAttribute('download', 'bitacora_mantenimiento.'+ts);
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                  })
                },
        mostrarAsignaciones: async function (a){
            console.log(a);
            await axios
            .get( GLOBAL_APISERVER + "/private/zonaepi/buscar_por_asignacion/?tecnico="+a.ID_TECNICO+"&fc="+a.FECHA_CREACION)
            .then(response => {
                console.log(response); 
                this.asignacion = response.data.asignacion; 
                this.tecnico = response.data.tecnico;               
            })
            .catch(error => {
                console.log(error);
            });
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
                <td class="restrictions">Actualización: 15/02/2023</td>  
            </tr>
            <tr>
               <td class="restrictions">Página 1 de 1</td>
            </tr>  
        </table>
        <br>        
        <table>
            <tr> 
                <th colspan="2" class="left">Fecha de inicio de la asignación:</th>
                <td colspan="2" class="campo">${th.asignacion[0].FECHA_INICIO}</td>
                
            </tr>
            <tr> 
                <th colspan="2" class="left">Fecha de fin de la asignación:</th>
                <td colspan="2" class="campo">${th.asignacion[0].FECHA_FIN}</td>
                
            </tr>
            <tr> 
                <th  colspan="2" class="left" >Nombre del proyecto:</th>
                <td colspan="2" class="campo">${th.asignacion[0].NOMBRE_PROYECTO}</td>
            </tr>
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
                <th class="restrictions background horas">FECHA DE FABRICACIÓN</th>
                <th class="restrictions background horas">FECHA DE COMPRA</th>
                <th class="restrictions background horas">FECHA DE CADUCIDAD</th>
                <th class="restrictions background horas">PRÓXIMA INSPECCCIÓN</th>
            </tr>`;
        this.asignacion.forEach((equipo, index) => {
            reporte += `
                <tr>                    
                    <td class="espacio">${index+1}</td>
                    <td class="espacio">${equipo.equipo.NOMBRE}</td>
                    <td class="espacio">${equipo.equipo.MARCA}</td>
                    <td class="espacio">${equipo.equipo.MODELO}</td>
                    <td class="espacio">${equipo.equipo.NUMERO_SERIE}</td>
                    <td class="espacio">${equipo.equipo.FECHA_FABRICACION}</td>
                    <td class="espacio">${equipo.equipo.FECHA_COMPRA}</td>
                    <td class="espacio">${equipo.equipo.FECHA_CADUCIDAD}</td>                
                    <td class="espacio">${equipo.equipo.PROXIMA_INSPECCION}</td>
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
        },
        get_all_asignaciones: async function() {
            let th = this;

            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_bitacora_mantenimiento/?p='+th.pagina_actual+'&f='+global_fecha)
                th.asignaciones = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/buscar/bitacora_mantenimiento/?b='+global_busqueda+'&p='+th.pagina_actual+'&f='+global_fecha)                
                th.asignaciones = response.data.data;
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
        getTipoClass(item) {
            const tipo = item.toLowerCase();
            
            const clasesEstilo = {
              'mantenimiento': 'retorno-span',
              'retorno de mantenimiento': 'completado-span',
              'no utilizable': 'no-utilizable-span'
            };
            
            return clasesEstilo[tipo] || 'default-span';
          }
    },
});