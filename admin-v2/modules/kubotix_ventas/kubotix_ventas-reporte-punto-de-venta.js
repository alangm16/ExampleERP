axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('check_empty', function (value) {
    if (!value) {
        return "-";
    }
    return value;
});

var app = new Vue({
    el: '#vue-content',
    data: {
        almacenes: [],
        almacen: null,
        fechas_disponibles: [],
        fecha_filtro: null,
        info: [], 
        ventas: [],
        mes_max: null,
        ventas_totales: 0,
        crecimiento_ventas: 0,
        ventas_promedio: 0,
        numero_ventas: 0,
        numero_devoluciones: 0,
        ganancias:0,
        valor_fecha: "",
        ingresos_totales: 0,
        productos: [],
        mas_vendidos: [],
        ventas_totales_mes_anterior: 0,
        ventas_productos:[],
        lista_ventas:[],
        lista_ordenes: [],
        total_de_registros: null,
        total_de_paginas: null,
        cantidad_de_registros: [10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,      
    },

    mounted: async function() {
        
        await this.get_data_fechas();
        await this.get_all_almacenes();
        const th = this;
        const fecha_predeterminada = th.fechas_recientes();
        const fecha_actual = moment(fecha_predeterminada).format('YYYY-MM');
        this.fecha_filtro = fecha_actual
        this.mes_max = moment(fecha_actual).format('YYYY-MM');
        appmodalTipoPago.fecha_filtro = this.fecha_filtro;
    
        if (this.fecha_filtro!== "Invalid date")
        {
            await this.cambiar_fechas({ target: { value: this.fecha_filtro } });
        }

    },
    methods: {

        fechas_recientes: function()
        {
            const fecha_mas_reciente = this.fechas_disponibles.reduce((fecha_maxima, fecha_actual) => {
                const momento_actual = moment(`${fecha_actual.anio}-${fecha_actual.mes}`, 'YYYY-MM');
                if (!fecha_maxima || momento_actual.isAfter(fecha_maxima)) {
                    return momento_actual.toDate();
                }
                return fecha_maxima;
            }, null);
    
            return fecha_mas_reciente;
        },

        get_data_ventas: async function()
        {
            await this.actualizar_todo();
            document.getElementById('date-input').value = this.valor_fecha
        },

        actualizar_todo: async function() 
        {
            bloquear_elemento('#kt_blockui_card', '#000000', null, 'primary', 'Procesando...');
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/estadisticas/mensuales/?month_year=${this.fecha_filtro}&almacen=${this.almacen}`);
            this.ventas = response.data.data;

            await this.operacion_neta();
            this.get_calcular_crecimiento_ventas();
            await this.grafica_ventas_tiempo();

            desbloquear_elemento('#kt_blockui_card');
        },

        cambiar_fechas: async function(date) 
        {
            this.valor_fecha = date.target ? date.target.value : this.fecha_filtro;
            if (this.valor_fecha)
            {
                this.fecha_filtro = moment(this.valor_fecha).format('MM-YYYY');
                await this.actualizar_todo();
                document.getElementById('date-input').value = this.valor_fecha;
            }
        },
        
        get_all_almacenes: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/all_almacenes/');
            if(response.data.response = "success")
                this.almacenes = response.data.data;
        },

        convertir_numero_a_moneda: function(_valor_numerico)
        {
            return global_numero_a_moneda_mxn(_valor_numerico);
        },

        get_calcular_crecimiento_ventas: function() {
            if (this.ventas_totales_mes_anterior === 0 && this.ventas_totales > 0) 
            {
                this.crecimiento_ventas = 100;
            } 
            else if (this.ventas_totales_mes_anterior === 0 && this.ventas_totales === 0) 
            {
                this.crecimiento_ventas = 0;
            } 
            else 
            {
                const crecimiento = ((this.ventas_totales - this.ventas_totales_mes_anterior) / this.ventas_totales_mes_anterior) * 100;
                this.crecimiento_ventas = parseFloat(crecimiento.toFixed(2));
            }
        },

        get_data_fechas: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/ventas/filtro_mensual/');
            if(response.data.response == "success")   
                this.fechas_disponibles = response.data.data;
            this.info = response.data.info_proyecto;
        }, 
    
        operacion_neta: async function(){
            const verificar_valor = (valor) => (valor === null || valor === undefined || valor === 0) ? 0 : valor;

            this.ventas_totales = verificar_valor(this.ventas.VENTAS_DIRECTAS);
            
            this.ventas_totales_mes_anterior = verificar_valor(this.ventas.VENTAS_MES_PASADO);
    
            this.ventas_promedio = verificar_valor(this.ventas.VENTAS_PROMEDIO);
            this.numero_ventas = verificar_valor(this.ventas.NUMERO_VENTAS);
            this.numero_devoluciones = verificar_valor(this.ventas.NUMERO_DEVOLUCIONES);
    
            const ventasDirectas = verificar_valor(this.ventas.VENTAS_DIRECTAS);
            const costosTotales = verificar_valor(this.ventas.COSTOS_TOTALES);
            this.ganancias = ventasDirectas - costosTotales;
    
            this.mas_vendidos = this.ventas.MAS_VENDIDOS || [];

        },
        
        abrir_modal_formas_pago: async function(_valor){
            appmodalTipoPago.colum_names = [];
            await appmodalTipoPago.agregar_datos(_valor, this.fecha_filtro);
        
            if(appmodalTipoPago.colum_names.length > 0) {
                $("#modalTipoPago").modal("show").on("shown.bs.modal", function() {
                    $(".scrollable-card-perfil-view").scrollTop(0);
                });
            }
            else
            {
                global_crear_swalfire_sin_accion('No hay datos', 'No hay datos para mostrar en este mes', 'info', 'Aceptar')
            }
        },

        abrir_modal_reporte: async function()
        {
            appModalReporte.info = this.info;
            appModalReporte.ingresos = this.ventas;
            appModalReporte.fecha_filtro = this.fecha_filtro;
            appModalReporte.mostrar_reporte();
        }, 
        
        cambiar_cantidad_registros: async function () { 
            if (this.registros_elegidos === -1) {
                this.registros_elegidos = this.total_de_registros;
            }        
            this.pagina_actual = 1;
            await this.obtener_reporte_venta();  
        },
    
        mover_pagina: async function (pagina) {
            if (pagina < 1 || pagina > this.total_de_paginas)
            {
                return;
            }
            this.pagina_actual = pagina;
            await this.obtener_reporte_venta();
            
            this.pagina_actual == this.total_de_paginas               
        },

        grafica_ventas_tiempo: async function () {
            const response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas_x_mes/?month_year=${this.fecha_filtro}&almacen=${this.almacen}`);
            const ventas_productos = response.data.data;
        
            const apexChart = "#grafica_ventas_tiempo";
                const options = {
                    series: [{
                        data: ventas_productos.TOTAL_VENDIDO,
                        name: "Ventas"
                    }],
                    chart: {
                        height: 350,
                        type: 'line',
                            zoom: {
                                enabled: false
                            }
                    },
                    dataLabels: { 	
                        enabled: true
                    },
                    stroke: {
                        curve: 'straight'
                    },
                    title: {
                        text: "Ventas por día"
                    },
                    grid: {
                        row: {
                            colors: ['#f3f3f3', 'transparent'], 
                            opacity: 0.5
                        },
                    },
                    xaxis: {
                        categories: ventas_productos.DIA,
                        title: {
                            text: 'Día del mes ' + this.fecha_filtro
                        }
                    },
                    yaxis: {
                        title: {
                            text: 'Ventas ($)'
                        }
                    },
                    colors: ["#1BC5BD"],
                    tooltip: {
                        enabled: true,
                        y: {
                            title: {
                                formatter: (seriesName) => "",
                            },
                            formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                                return 'Ventas: $' + _value.toLocaleString();  
                            }
                        }
                    },
                    legend: {
                        show: false
                    }
                };
        
                if (!this.chart) {
                    this.chart = new ApexCharts(document.querySelector(apexChart), options);
                    this.chart.render();
                } 
                else 
                {
                    this.chart.updateSeries([{ data: ventas_productos.TOTAL_VENDIDO }]);
                    this.chart.updateOptions({
                        xaxis: {
                            categories: ventas_productos.DIA,
                            title: {
                                text: 'Día del mes ' + this.fecha_filtro
                            }
                        }
                    });
                }                            
        },
    }
});

var appmodalTipoPago = new Vue({
    el: '#modalTipoPago',
    data: {
        productos: [],
        colum_names: [],
        fecha_periodo: [],
        fecha_filtro: null,
        productos_excel: [],
        arreglo_columna: [],
        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [10, 15, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
        tipo_pago: null,
        check: "",
        nom_modal: "",
    },
    mounted: async function(){

        let th = this;
        $("#modalTipoPago").on("hidden.bs.modal", function () {
            th.reiniciar_filtros();
        });
    },
    methods: {

        agregar_datos: async function (datos, fecha) {
            switch (datos)
            {
                case "VENTAS_DIRECTAS":
                            $(".scrollable-card-perfil-view").scrollTop(0);
                            this.pagina_actual = 1;
                            this.tipo_pago = 'EFECTIVO';
                            await this.get_ventas_tipo_pago(fecha);
                            await this.filtrar_ventas_tipo_pago(fecha);
                            this.arreglo_columna = "20,50,20,20,20,20";
                            this.check = datos;
                            this.nom_modal = "Por pago en efectivo";
                        break;       
                    
                case "VENTAS_TARJETA":
                            $(".scrollable-card-perfil-view").scrollTop(0);
                            this.pagina_actual = 1;
                            this.tipo_pago = 'TARJETA';
                            await this.get_ventas_tipo_pago(fecha);
                            await this.filtrar_ventas_tipo_pago(fecha);
                            this.arreglo_columna = "20,50,20,20,20,20";
                            this.check = datos;
                            this.nom_modal = "Por pago en tarjeta";
                        break; 
                        
                case "VENTAS_TRANSFERENCIA":
                            $(".scrollable-card-perfil-view").scrollTop(0);
                            this.pagina_actual = 1;
                            this.tipo_pago = 'TRANSFERENCIA';
                            await this.get_ventas_tipo_pago(fecha);
                            await this.filtrar_ventas_tipo_pago(fecha);
                            this.arreglo_columna = "20,50,20,20,20,20";
                            this.check = datos;
                            this.nom_modal = "Por pago en transferencia";
                        break;
                        
                default:              
            }
        },

        get_ventas_tipo_pago: async function (fecha) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/mensuales/tipo_pago/?month_year=${fecha}&tipo_pago=${this.tipo_pago}&almacen=${app.almacen}`);
            this.total_de_registros = parseInt(response.data.NUM_VENTAS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_filtro = fecha;     
        },
        
        filtrar_ventas_tipo_pago: async function (fecha) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/mensuales/tipo_pago/?month_year=${fecha}&tipo_pago=${this.tipo_pago}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}&almacen=${app.almacen}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_filtro = fecha;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);

            $(".scrollable-card-perfil-view").scrollTop(0);
        },
        
        reiniciar_filtros: async function () {
            this.pagina_actual = 1;
            this.registros_elegidos = 10;
            this.total_de_registros = 0;
            this.total_de_paginas = null;
            this.productos = [];
        },

        ir_inicio_productos: async function () {
            this.pagina_actual = 1;

            switch (this.check) 
            {
                case "VENTAS_DIRECTAS":
                        this.get_ventas_tipo_pago(this.fecha_filtro, this.tipo_pago);
                    break;

                case "VENTAS_TARJETA":
                        this.get_ventas_tipo_pago(this.fecha_filtro, this.tipo_pago);
                    break;
                
                case "VENTAS_TRANSFERENCIA":
                        this.get_ventas_tipo_pago(this.fecha_filtro, this.tipo_pago);
                    break;

                default:
            }
        },

        generar_excel: async function () 
        {
            let th = this;
            toastr.success("En breve se descargará el excel con el reporte " + appmodalTipoPago.nom_modal);
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let response = null;
            if(this.nom_modal =="Por pago en efectivo")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/mensuales/tipo_pago/?month_year=${this.fecha_filtro}&tipo_pago=${this.tipo_pago}&almacen=${app.almacen}`);
            }
            else if (this.nom_modal =="Por pago en tarjeta")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/mensuales/tipo_pago/?month_year=${this.fecha_filtro}&tipo_pago=${this.tipo_pago}&almacen=${app.almacen}`);
            }
            else if (this.nom_modal =="Por pago en transferencia")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/mensuales/tipo_pago/?month_year=${this.fecha_filtro}&tipo_pago=${this.tipo_pago}&almacen=${app.almacen}`);
            }                   
            
            if(response.data.response == "success")
            {
                this.productos_excel = response.data.data;
            
                    th.$nextTick(async function () {
                        let table = document.getElementById("tabla-productos-x-cliente");
                        const fechaActual = new Date();
                        const dia = fechaActual.getDate().toString().padStart(2, '0');
                        const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
                        const anio = fechaActual.getFullYear().toString().slice(-2);
                        nombreArchivo = `Reporte ${appmodalTipoPago.nom_modal} ${dia}-${mes}-${anio}`;
                        await TableToExcel.convert(table, { 
                            name: nombreArchivo + ".xlsx",
                            sheet: {
                                name: 'Reporte' 
                            }
                        });
                    });
            }
            else 
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "OK")                
            }
        
            desbloquear_elemento('body');
        },

        cambiar_cantidad_registros: async function () {

            this.ir_inicio_productos();
            switch (this.check)
            {
                case "VENTAS_DIRECTAS":
                        await this.filtrar_ventas_tipo_pago(this.fecha_filtro);
                    break;
                case "VENTAS_TARJETA":
                        await this.filtrar_ventas_tipo_pago(this.fecha_filtro);
                    break;
                case "VENTAS_TRANSFERENCIA":
                        await this.filtrar_ventas_tipo_pago(this.fecha_filtro);
                    break;               
                        
                default:
            }
        },

        mover_pagina: async function (_p) {
            this.pagina_actual = _p;
            switch (this.check)
            {
                case "VENTAS_DIRECTAS":
                        await this.filtrar_ventas_tipo_pago(this.fecha_filtro);
                    break;
                case "VENTAS_TARJETA":
                        await this.filtrar_ventas_tipo_pago(this.fecha_filtro);
                    break;
                case "VENTAS_TRANSFERENCIA":
                        await this.filtrar_ventas_tipo_pago(this.fecha_filtro);
                    break;    

                default:
            }
        },
    }
});

var appModalReporte = new Vue({
    el: "#vue-modal-imprimir-reporte", 
    data: {
        reporte: "",
        info: [],
        ingresos: [],
        fecha_filtro: null,
    },

    methods: {  

        get_ventas_totales_reporte: async function (fecha) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/reporte/mensual/?month_year=${fecha}&almacen=${app.almacen}`);
            this.total_de_registros = parseInt(response.data.NUM_VENTAS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_filtro = fecha;
            
        },

        filtrar_ventas_reporte: async function (fecha) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/reporte/mensual/?month_year=${fecha}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}&almacen=${app.almacen}`);    
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_filtro = fecha;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);

            $(".scrollable-card-perfil-view").scrollTop(0);
        },
        
        mostrar_reporte: async function () {
            let th = this;
            
            const [mes, anio] = this.fecha_filtro.split("-");
            const ultimoDia = new Date(anio, mes, 0).getDate();
        
            let fechaInicial = `01/${mes}/${anio}`;
            let fechaFinal = `${ultimoDia < 10 ? "0" : ""}${ultimoDia}/${mes}/${anio}`;
        
            let fecha_periodo = `Del ${fechaInicial} al ${fechaFinal}`;
        
            // Llamar a la función para obtener el total de ventas por mes
            await this.get_ventas_totales_reporte(this.fecha_filtro);
        
            // Llamar a la función para filtrar las ventas por mes
            await this.filtrar_ventas_reporte(this.fecha_filtro);
            
            let reporte = `
                <style>
                    ${th.get_estilo_remision()}
                </style>
                <div class="reporte">
                    <div class="contenedor">
                        <div class="encab_orden">
                            <div class="encab_orden_colum">
                                <div class="encab_orden_contenido1">
                                    <h2 class="encab_orden_titulo">Reporte de punto de venta del mes <span>${fecha_periodo}</span></h2>
                                </div>
                            </div>
                            <div class="encab_orden_colum">
                                <div class="encab_orden_contenido2">
                                    <h2 class="encab_orden_empresa">${th.info.TITULO}</h2>
                                </div>
                            </div>
                        </div>
                        <ul class="lista_report">
                            <li>
                                <h2> Reporte del mes </h2>
                                    <table class="tbl_ingresos">
                                        <thead>
                                            <tr>
                                                <td>TICKET</td>
                                                <td>CLIENTE</td>
                                                <td>ALMACEN</td>
                                                <td>PAGO</td>
                                                <td>MONTO</td>
                                                <td>FECHA CREACION</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${th.productos.map(reporte => `
                                                <tr> 
                                                    <td>${reporte.TICKET}</td>
                                                    <td>${reporte.CLIENTE ? reporte.CLIENTE : '-'}</td>
                                                    <td>${reporte.ALMACEN}</td>
                                                    <td>${reporte.PAGO}</td>
                                                    <td>${reporte.MONTO}</td>
                                                    <td>${reporte.FECHA_CREACION}</td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4">Total de ventas:</td>
                                                <td style="color: blue;">${global_numero_a_moneda_mxn(this.ingresos.VENTAS_DIRECTAS)}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            `;
            th.reporte = reporte;
        
            $("#vue-modal-imprimir-reporte").modal("show");
        },
        

        imprimir: async function () {
            await  $('#reporte').printThis({
                        importCSS: true,
                        importStyle: false,
                        style: '@page { size: Letter  portrait; }',
                        printDelay: 1000, 
                    });
        },

        get_estilo_remision: function() 
        {
            return `
                
                @page {
                    size: letter;
                }
                @media print and (color) {
                    * {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                }
        
                @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;600;700&display=swap');
        
                body {
                    margin: 0;
                }
                .contenedor {
                    position: static;
                    height:  27.94cm;
                    width: 21.59cm;
                    margin: auto;
                    page-break-before: always;
                    page-break-after: always;
                    page-break-inside: avoid;
                    font-family: 'Poppins', sans-serif;   
                }
            
                /* -----------Encabezado---------- */
                .encab_orden {
                    display: flex;
                    height: 13%;
                    width: 100%;
                }
                .encab_orden_colum {
                    display: flex;
                    flex-direction: column;
                    width: 50%;
                    height: 100%;
                }
                .encab_orden_titulo {
                    font-size: 20px;
                    font-weight: bold;
                    margin-left: 5%;
                }
                .encab_orden_titulo span {
                    display: flex;
                    flex-direction: row;
                    justify-content: space-between;
                    width: 100%;
                    font-weight: bold;
                    margin-top: 5px;
                    font-size: 18px;
                    font-weight: bold;
                    opacity: .6;
                    text-align: center;    
                }
                .encab_orden_contenido1  {
                    display: inline-flex;
                    flex-direction: column;
                    width: 100%;
                    height: 100%;
                    margin-top: 10%;
                }
                .encab_orden_contenido2 {
                    display: inline-flex;
                    flex-direction: column;
                    width: 100%;
                    height: 100%;
                    align-items: end;
                    margin-top: 10%;
                }
                .encab_orden_empresa {
                    font-size: 22px;
                    margin-right: 5%;
                    font-weight: 600;
                    margin-bottom: 5px;
                }
                .encab_orden_empresa_direccion {
                    font-size: 13px;
                    margin-right: 5%;
                    width: 80%;
                    margin-bottom: 10%;
                    text-align: end;
                    color: #7e7e7e;
                    opacity: 0;
                }
            
                /* -----------Tabla Ingresos---------- */
                .tbl-wrapper {
                    overflow-x: auto;
                    width: 100%;
                    display: flex; 
                    justify-content: center;
                }              
                .tbl_ingresos {
                    width: 800px; 
                    border-collapse: collapse;
                    margin: 0 auto; 
                }           
                .tbl_ingresos th {
                    width: 100%; 
                    background-color: #f2f2f2;
                }     
                .tbl_ingresos th,
                .tbl_ingresos td {
                    padding: 8px;
                    text-align: center; 
                    border-bottom: 1px solid #dddddd;
                    border-right: none; 
                }          
                .tbl_ingresos tbody td:last-child {
                    border-right: none; 
                }            
                .tbl_ingresos tbody tr:last-child td {
                    border-bottom: none; 
                }
                .tbl_ingresos tfoot td {
                    font-weight: bold;
                    border-top: 2px solid #000; 
                }
            `;
        }
    }
});