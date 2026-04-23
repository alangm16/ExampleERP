axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('checkEmpty', function (value) {
    if (!value) {
        return "-";
    }
    return value;
});

Vue.filter('formatCurrency', function (value, currencyCode = 'USD', locale = 'en-US') {
    if (value === null) {
        value = 0; // Si el valor es nulo, establecerlo en 0
    }
    else if (typeof value !== 'number') {
        return value; // Si el valor no es numérico, retornarlo tal cual
    }

    const formattedValue = value.toLocaleString(locale, {
        style: 'currency',
        currency: currencyCode,
    });

    return formattedValue;
});
var app = new Vue({
    el: '#vue-content',
    data: {
        fechas_disponibles: [],
        fecha_filtro: null,
        fecha_inicio: null,
        fecha_fin: null,
        info: [],
        ventas: [],
        egresos: [],
        ventas_totales: 0,
        compras_totales: 0,
        ingresos_totales: 0,
        egresos_totales: 0,
        utilidad: 0,
        productos: [],
        ingresos_grafica: [],
        egresos_grafica: [],
        fechas_grafica: [],
        chart_grafica_ingresos_egresos: null,
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },
    mounted: async function(){
        this.get_configuraciones_generales();

        await this.get_data_fechas();
        const th = this;
        const fecha_default = th.encontrar_fecha_mas_reciente(); // Obtener la fecha más reciente
        this.fecha_filtro = moment(fecha_default).format('MM-YYYY');
        this.fecha_inicio = moment(fecha_default).format('MM-YYYY');
        this.fecha_fin = moment(fecha_default).format('MM-YYYY');


        appModalIngresos.fecha_filtro = this.fecha_filtro;


        $('#datepicker-inicio').datepicker({
            format: 'mm-yyyy', // Formato de año y mes
            minViewMode: 'months', // Ver solo meses
            startView: 'months', // Comenzar la vista en meses
            autoclose: true, // Cerrar automáticamente después de seleccionar
            language: "en-GB",
            orientation: "bottom auto",

            beforeShowMonth: function(date) {
                const selectedDate = moment(date);
                const isAvailable = th.fechas_disponibles.some(item =>
                        item.anio === selectedDate.format('YYYY') &&
                        item.mes === selectedDate.format('M')
                );
                return{
                        enabled: isAvailable,
                        classes: isAvailable ? '' : 'unavailable-month',
                };
            },

            beforeShowYear: function(date) {
                const selectedYear = moment(date).format('YYYY');
                const isAvailable = th.fechas_disponibles.some(item =>
                    item.anio === selectedYear
                );
                return{
                        enabled: isAvailable,
                        classes: isAvailable ? '' : 'unavailable-month',
                };
            },
        }).on('changeDate', async function(event) {
            let valor = moment(event.date);
            await th.handle_date_change_inicio(valor);
        });

        $('#datepicker-fin').datepicker({
            format: 'mm-yyyy', // Formato de año y mes
            minViewMode: 'months', // Ver solo meses
            startView: 'months', // Comenzar la vista en meses
            autoclose: true, // Cerrar automáticamente después de seleccionar
            language: "en-GB",
            orientation: "bottom auto",

            beforeShowMonth: function(date) {
                const selectedDate = moment(date);
                const isAvailable = th.fechas_disponibles.some(item =>
                        item.anio === selectedDate.format('YYYY') &&
                        item.mes === selectedDate.format('M')
                );
                return{
                        enabled: isAvailable,
                        classes: isAvailable ? '' : 'unavailable-month',
                };
            },

            beforeShowYear: function(date) {
                const selectedYear = moment(date).format('YYYY');
                const isAvailable = th.fechas_disponibles.some(item =>
                    item.anio === selectedYear
                );
                return{
                        enabled: isAvailable,
                        classes: isAvailable ? '' : 'unavailable-month',
                };
            },
        }).on('changeDate', async function(event) {
            let valor = moment(event.date);
            await th.handle_date_change_fin(valor);
        });

          // Establece la fecha más reciente del arreglo como valor por defecto
        $('#datepicker-inicio').datepicker('setDate', this.fecha_filtro);
        $('#datepicker-fin').datepicker('setDate', this.fecha_filtro);

        if(this.fecha_filtro != "Invalid date")
        {
            await this.get_data_ventas();
            await this.get_data_egresos();
            await this.operacion_neta();
        }
        
    },
    methods: {
        encontrar_fecha_mas_reciente() {
            const mostRecentDate = this.fechas_disponibles.reduce((maxDate, currentDate) => {
                const currentMoment = moment(`${currentDate.anio}-${currentDate.mes}`, 'YYYY-MM');
                if (!maxDate || currentMoment.isAfter(maxDate)) {
                    return currentMoment.toDate();
                }
                return maxDate;
            }, null);
      
            return mostRecentDate;
        },

        handle_date_change_inicio: async function(_date) 
        {
            this.fecha_inicio = _date.format('MM-YYYY');
        
            // Validar si la fecha_inicio es menor o igual a la fecha_fin
            if (this.fecha_inicio && this.fecha_fin) 
            {
                const [mes_inicio, anio_inicio] = this.fecha_inicio.split("-").map(Number);
                const [mes_final, anio_final] = this.fecha_fin.split("-").map(Number);
                const val_fecha_inicial = new Date(anio_inicio, mes_inicio - 1);
                const val_fecha_final = new Date(anio_final, mes_final - 1);

                if(val_fecha_inicial > val_fecha_final)
                {
                    Swal.fire({
                        title: "La fecha de inicio no puede ser mayor que la fecha final.",
                        icon: "error",
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) 
                        {
                            return;
                        }
                    });
                    
                }
                else
                {
                    bloquear_elemento('#kt_blockui_card', '#000000', null, 'primary', 'Procesando...');
            
                    await this.get_data_ventas();
                    await this.get_data_egresos();
                    await this.operacion_neta();
                    await this.grafica_ingresos_egresos();
                }
            }
            
        
            desbloquear_elemento('#kt_blockui_card');
        },
        
        handle_date_change_fin: async function(_date)
        {
            this.fecha_fin = _date.format('MM-YYYY');
        
            // Validar si la fecha_inicio es menor o igual a la fecha_fin
            if (this.fecha_inicio && this.fecha_fin) 
            {
                const [mes_inicio, anio_inicio] = this.fecha_inicio.split("-").map(Number);
                const [mes_final, anio_final] = this.fecha_fin.split("-").map(Number);
                const val_fecha_inicial = new Date(anio_inicio, mes_inicio - 1);
                const val_fecha_final = new Date(anio_final, mes_final - 1);

                if(val_fecha_inicial > val_fecha_final)
                {
                    Swal.fire({
                        title: "La fecha de inicio no puede ser mayor que la fecha final.",
                        icon: "error",
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) 
                        {
                            return;
                        }
                    });
                }
                else
                {
                    bloquear_elemento('#kt_blockui_card', '#000000', null, 'primary', 'Procesando...');
            
                    await this.get_data_ventas();
                    await this.get_data_egresos();
                    await this.operacion_neta();
                    await this.grafica_ingresos_egresos();
                }
            }
            
        
            desbloquear_elemento('#kt_blockui_card');
        },
        
        get_data_fechas: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/filtro_mensual/');
            if(response.data.data.length > 0)
                this.fechas_disponibles = response.data.data;
            this.info = response.data.info_proyecto;
        },
        get_data_ventas: async function(){
            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/estado_resultados/ingresos/?start_month_year=' + this.fecha_inicio+'&end_month_year=' + this.fecha_fin);
            this.ventas = response.data.data;
        },
        get_data_egresos: async function(){
            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/estado_resultados/egresos/?start_month_year=' + this.fecha_inicio+'&end_month_year=' + this.fecha_fin);
            this.egresos = response.data.data;
            Vue.nextTick(() => {
                app.$forceUpdate();
            });
        },
        operacion_neta: async function() {
            // Inicializar variables para los totales
            let ventas_directas_totales = 0;
            let ventas_generales_totales = 0;
            let ingresos_cuentas_totales = 0;
            let otros_ingresos_totales = 0;
            let ingresos_totales = 0;
            
            let total_compras = 0;
            let total_gastos_generales = 0;
            let total_otros_gastos = 0;
            let egresos_totales = 0;

            this.ingresos_grafica = [];
            this.egresos_grafica = [];
            this.fechas_grafica = [];
        
            // Calcular totales de ventas
            this.ventas.forEach(venta => {
                ventas_directas_totales += venta.VENTAS_DIRECTAS || 0;
                ventas_generales_totales += venta.VENTAS_GENERALES || 0;
                ingresos_cuentas_totales += venta.INGRESOS_CUENTAS || 0;
                otros_ingresos_totales += venta.OTROS_INGRESOS || 0;
                ingresos_totales += venta.TOTAL_INGRESOS || 0;
                this.ingresos_grafica.push(venta.TOTAL_INGRESOS);
                this.fechas_grafica.push(venta.FECHA);
            });
        
            // Calcular totales de egresos
            this.egresos.forEach(egreso => {
                total_compras += egreso.TOTAL_COMPRAS || 0;
                total_gastos_generales += egreso.TOTAL_GASTOS_GENERALES || 0;
                total_otros_gastos += egreso.TOTAL_OTROS_GASTOS || 0;
                egresos_totales += egreso.TOTAL_EGRESOS || 0;
                this.egresos_grafica.push(egreso.TOTAL_EGRESOS);
            });
        
            // Realizar cálculos finales
            this.ventas.VENTAS_DIRECTAS = ventas_directas_totales;
            this.ventas.VENTAS_GENERALES = ventas_generales_totales;
            this.ventas.TOTAL_INGRESOS = ingresos_totales;
            this.ventas.OTROS_INGRESOS = otros_ingresos_totales;
            this.ventas.INGRESOS_CUENTAS = ingresos_cuentas_totales;
            this.ventas_totales = ventas_directas_totales + ventas_generales_totales;
            this.compras_totales = total_compras;
            this.egresos.TOTAL_COMPRAS = total_compras;
            this.egresos.TOTAL_GASTOS_GENERALES = total_gastos_generales;
            this.egresos.TOTAL_OTROS_GASTOS = total_otros_gastos;
            this.egresos.TOTAL_EGRESOS = egresos_totales;
            this.ingresos_totales = ingresos_cuentas_totales + otros_ingresos_totales;
            this.egresos_totales = total_gastos_generales + total_otros_gastos;
            this.utilidad = (ventas_directas_totales + ventas_generales_totales + ingresos_cuentas_totales + otros_ingresos_totales) 
                            - (total_compras + total_gastos_generales + total_otros_gastos);
        },

        grafica_ingresos_egresos: async function () 
        {

            const apexChart = "#grafica_ingresos_egresos";
            var options = {
                series: [{
                    name: 'Ingresos',
                    type: 'column',
                    data: this.ingresos_grafica
                }, {
                    name: 'Egresos',
                    type: 'column',
                    data: this.egresos_grafica
                }, {
                    name: 'Utilidad',
                    type: 'line',
                    data: this.ingresos_grafica.map((ingreso, index) => ingreso - this.egresos_grafica[index])
                }],
                chart: {
                    height: 350,
                    type: 'line',
                    stacked: false
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    width: [1, 1, 4]
                },
                title: {
                    text: 'Ingresos y Egresos',
                    align: 'left',
                    offsetX: 110
                },
                xaxis: {
                    categories: this.fechas_grafica,
                },
                tooltip: {
                    fixed: {
                        enabled: true,
                        position: 'topLeft', // topRight, topLeft, bottomRight, bottomLeft
                        offsetY: 30,
                        offsetX: 60
                    },
                },
                legend: {
                    horizontalAlign: 'left',
                    offsetX: 40
                }
            };

            if (this.chart_grafica_ingresos_egresos) {
                this.chart_grafica_ingresos_egresos.destroy();
            }
    
            this.chart_grafica_ingresos_egresos = new ApexCharts(document.querySelector(apexChart), options);
            this.chart_grafica_ingresos_egresos.render();
        },

        abrir_modal_ingresos: async function(_valor){
            const [mesInicio, anioInicio] = this.fecha_inicio.split("-");
            const [mesFin, anioFin] = this.fecha_fin.split("-");
            const ultimoDia = new Date(anioFin, mesFin, 0).getDate(); // Obtiene el último día del mes
        
            let fechaInicial = `${anioInicio}-${mesInicio}-01`;
            let fechaFinal = `${anioFin}-${mesFin}-${ultimoDia < 10 ? "0" : ""}${ultimoDia}`;
            appModalIngresos.colum_names = [];
            await appModalIngresos.agregar_datos(_valor, fechaInicial, fechaFinal);
          
            if(appModalIngresos.colum_names.length > 0)
            {
                $("#modalIngresos").modal("show").on("shown.bs.modal", function() {
                    $(".scrollable-card-perfil-view").scrollTop(0);
                });
            }
            else
            {
                //Agregar mensaje de que no hay datos
                Swal.fire({
                title: 'No hay datos',
                text: 'No hay datos para mostrar en este mes',
                icon: 'info',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#5d78ff',
                })
            }
        },
        abrir_modal_reporte: async function()
        {
            appModalReporte.info = this.info;
            appModalReporte.ingresos = this.ventas;
            appModalReporte.egresos = this.egresos;
            appModalReporte.fecha_inicio = this.fecha_inicio;
            appModalReporte.fecha_fin = this.fecha_fin;
            appModalReporte.mostrar_reporte();
        },
        descargar_archivos: async function(){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.descargar_archivo_excel_resultados_egresos_ingresos();
            this.descargar_archivo_pdf_resultados("1");
            desbloquear_elemento('body');
        },
        descargar_archivo_excel_resultados_egresos_ingresos: async function(){
            appModalIngresos.info_empresa = this.info;
            const [mesInicio, anioInicio] = this.fecha_inicio.split("-");
            const [mesFin, anioFin] = this.fecha_fin.split("-");
            const ultimoDia = new Date(anioFin, mesFin, 0).getDate(); // Obtiene el último día del mes
        
            let fechaInicial = `${anioInicio}-${mesInicio}-01`;
            let fechaFinal = `${anioFin}-${mesFin}-${ultimoDia < 10 ? "0" : ""}${ultimoDia}`;
            appModalIngresos.generar_excel_resultados_egresos_ingresos(fechaInicial, fechaFinal);
        },
        descargar_archivo_pdf_resultados: async function(_opcion){
            const [mesInicio, anioInicio] = this.fecha_inicio.split("-");
            const [mesFin, anioFin] = this.fecha_fin.split("-");
            const ultimoDia = new Date(anioFin, mesFin, 0).getDate(); // Obtiene el último día del mes
        
            let fechaInicial = `${anioInicio}-${mesInicio}-01`;
            let fechaFinal = `${anioFin}-${mesFin}-${ultimoDia < 10 ? "0" : ""}${ultimoDia}`;
            appModalIngresos.generar_pdf_resultados_egresos_ingresos(fechaInicial, fechaFinal, _opcion);
        },
        get_configuraciones_generales: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/permisos_contabilidad/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = response.data.data.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR?? false;
            }
            else
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = false;
            }
        },
    },
});

var appModalIngresos = new Vue({
    el: '#modalIngresos',
    data: {
        productos: [],
        colum_names: [],
        
        egresos_excel:[],
        ingresos_excel:[],
        fecha_inicio:null,
        fecha_fin:null,
        info_empresa: [],
        utilidad:0,
        //excel
        productos_excel: [],
        arreglo_columna: [],

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10,15, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,

        check: "",
        nom_modal: "",

        //pdf
        utilidad: [],
        GRL_NOMBRE_EMPRESA: null,
        GRL_LOGO_DOCUMENTOS: null,
    },
    mounted: async function(){
        let th = this;
        $("#modalIngresos").on("hidden.bs.modal", function () {
            th.reiniciar_filtros();
        });
    },
    methods: {
        agregar_datos: async function (_datos, _fechaInicial, _fechaFinal) {
            switch (_datos)
            {
                case "VENTAS_DIRECTAS":
                            $(".scrollable-card-perfil-view").scrollTop(0);
                            this.pagina_actual = 1;
                            await this.get_total_ventas_ticket(_fechaInicial, _fechaFinal);
                            await this.filtrar_ventas_ticket(_fechaInicial, _fechaFinal);
                            this.arreglo_columna = "20,50,20,20,20";
                            this.check = _datos;
                            this.nom_modal = "Por punto de venta";
                        break;

                case "VENTAS_GENERALES":
                            await this.get_total_ventas_generales(_fechaInicial, _fechaFinal);
                            await this.filtrar_ventas_generales(_fechaInicial, _fechaFinal);
                            this.arreglo_columna = "20,50,50,20,20";
                            this.check = _datos;
                            this.nom_modal = "Por órdenes de venta";
                        break;

                case "INGRESOS_CUENTAS":
                            await this.get_total_ingresos_cuentas(_fechaInicial, _fechaFinal);
                            await this.filtrar_ingresos_cuentas(_fechaInicial, _fechaFinal);
                            this.arreglo_columna = "50,50,50,50";
                            this.check = _datos;
                            this.nom_modal = "Por cuentas por cobrar";
                        break;

                case "INGRESOS_OTROS":
                            await this.get_total_ingresos_otros(_fechaInicial, _fechaFinal);
                            await this.filtrar_ingresos_otros(_fechaInicial, _fechaFinal);
                            this.arreglo_columna = "10,50,20,20";
                            this.check = _datos;
                            this.nom_modal = "Ingresos directos";
                        break;

                case "COMPRAS":
                            await this.get_total_compras(_fechaInicial, _fechaFinal);
                            await this.filtrar_compras(_fechaInicial, _fechaFinal);
                            this.arreglo_columna = "20,50,50,20,20";
                            this.check = _datos;
                            this.nom_modal = "Por órdenes de compra";
                        break;

                case "GASTOS_GENERALES":
                            await this.get_total_gastos_generales(_fechaInicial, _fechaFinal);
                            await this.filtrar_gastos_generales(_fechaInicial, _fechaFinal);
                            this.arreglo_columna = "50,50,50,50";
                            this.check = _datos;
                            this.nom_modal = "Por cuentas por pagar";
                        break;

                case "OTRO_GASTOS":
                            await this.get_total_otro_gastos(_fechaInicial, _fechaFinal);
                            await this.filtrar_otro_gastos(_fechaInicial, _fechaFinal);
                            this.arreglo_columna = "50,50,50,50";
                            this.check = _datos;
                            this.nom_modal = "Egresos directos";
                        break;

                case "VENTAS_PRODUCTOS":
                            $(".scrollable-card-perfil-view").scrollTop(0);
                            this.pagina_actual = 1;
                            await this.get_total_ventas_productos(this.fecha_inicio, this.fecha_fin);
                            await this.filtrar_ventas_productos(this.fecha_inicio, this.fecha_fin);
                            this.arreglo_columna = "50,20,20,20";
                            this.check = _datos;
                            this.nom_modal = "Ventas por productos";
                        break;

                default:              
            }
        },

        get_total_ventas_ticket: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingreso/venta/ticket/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            this.total_de_registros = parseInt(response.data.NUM_VENTAS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
            
        },

        filtrar_ventas_ticket: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingreso/venta/ticket/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        get_total_ventas_generales: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/ventas_generales/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            this.total_de_registros = parseInt(response.data.NUM_REGISTROS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
        },

        filtrar_ventas_generales: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/ventas_generales/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);
        },

        get_total_ingresos_cuentas: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/cuentas_sin_orden/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
            this.total_de_registros = parseInt(response.data.NUM_REGISTROS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_ingresos_cuentas: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/cuentas_sin_orden/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);
        },

        get_total_ingresos_otros: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/directos/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            this.total_de_registros = parseInt(response.data.NUM_REGISTROS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
        },

        filtrar_ingresos_otros: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/directos/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
            
            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);
        },

        get_total_compras: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/pagos_x_compras/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            this.total_de_registros = parseInt(response.data.NUM_REGISTROS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
        },

        filtrar_compras: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/pagos_x_compras/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);
        },

        get_total_gastos_generales: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/gastos_generales/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            this.total_de_registros = parseInt(response.data.NUM_REGISTROS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
        },

        filtrar_gastos_generales: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/gastos_generales/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);
        },

        get_total_otro_gastos: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/directos/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            this.total_de_registros = parseInt(response.data.NUM_REGISTROS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
        },

        filtrar_otro_gastos: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/directos/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);
        },

        get_total_ventas_productos: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingreso/venta/producto/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            this.total_de_registros = parseInt(response.data.NUM_VENTAS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;
        },

        filtrar_ventas_productos: async function (_fechaInicial, _fechaFinal) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingreso/venta/producto/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.fecha_inicio = _fechaInicial;
            this.fecha_fin = _fechaFinal;

            if(this.productos.length > 0)
                this.colum_names = Object.keys(this.productos[0]);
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
                        this.get_total_ventas_ticket(this.fecha_inicio, this.fecha_fin);
                    break;

                case "VENTAS_GENERALES":
                        this.get_total_ventas_generales(this.fecha_inicio, this.fecha_fin);
                    break;

                case "INGRESOS_CUENTAS":
                        this.get_total_ingresos_cuentas(this.fecha_inicio, this.fecha_fin);
                    break;

                case "INGRESOS_OTROS":
                        this.get_total_ingresos_otros(this.fecha_inicio, this.fecha_fin);
                    break;

                case "COMPRAS":
                        this.get_total_compras(this.fecha_inicio, this.fecha_fin);
                    break;

                case "GASTOS_GENERALES":
                        this.get_total_gastos_generales(this.fecha_inicio, this.fecha_fin);
                    break;

                case "OTRO_GASTOS":
                        this.get_total_otro_gastos(this.fecha_inicio, this.fecha_fin);
                    break;

                case "VENTAS_PRODUCTOS":
                        this.get_total_ventas_productos(this.fecha_inicio, this.fecha_fin);
                    break;
                    
                default:
            }

        },
        generar_excel: async function () 
        {
            let th = this;
            toastr.success("En breve se descargará el excel con el reporte " + appModalIngresos.nom_modal);
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let response = null;
            if(this.nom_modal =="Por punto de venta")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingreso/venta/ticket/?fecha_inicio=${this.fecha_inicio}&fecha_fin=${this.fecha_fin}`);
            }
            else if (this.nom_modal =="Por órdenes de venta")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/ventas_generales/?fecha_inicio=${this.fecha_inicio}&fecha_fin=${this.fecha_fin}`);
            }
            else if (this.nom_modal =="Por cuentas por cobrar")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/cuentas_sin_orden/?fecha_inicio=${this.fecha_inicio}&fecha_fin=${this.fecha_fin}`);
            }
            else if (this.nom_modal =="Ingresos directos")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingresos/directos/?fecha_inicio=${this.fecha_inicio}&fecha_fin=${this.fecha_fin}`);
            }
            else if (this.nom_modal =="Por órdenes de compra")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/pagos_x_compras/?fecha_inicio=${this.fecha_inicio}&fecha_fin=${this.fecha_fin}`);
            }
            else if (this.nom_modal =="Por cuentas por pagar")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/gastos_generales/?fecha_inicio=${this.fecha_inicio}&fecha_fin=${this.fecha_fin}`);
            }
            else if (this.nom_modal =="Egresos directos")
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/egresos/directos/?fecha_inicio=${this.fecha_inicio}&fecha_fin=${this.fecha_fin}`);
            }
            else if (this.nom_modal =="Ventas por productos")
            {
             response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/estado_resultados/ingreso/venta/producto/?fecha_inicio=${this.fecha_inicio}&fecha_fin=${this.fecha_fin}`);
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
                        nombreArchivo = `Reporte ${appModalIngresos.nom_modal} ${dia}-${mes}-${anio}`;
                        await TableToExcel.convert(table, { 
                            name: nombreArchivo + ".xlsx",
                            sheet: {
                                name: 'Reporte' 
                            }
                        });
                    });
            }
            else {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    comfirmButtonText: "OK"
                })
            }
        
            desbloquear_elemento('body');
        },
        generar_excel_resultados_egresos_ingresos: async function(_fechaInicial, _fechaFinal)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            
            let response = await axios.get(GLOBAL_APISERVER +`/private/kubotix/contabilidad/estado_resultados/reporte_categorias/excel/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            if(response.data.response == "success")
            {
                this.ingresos_excel =  response.data.data[0];
                this.egresos_excel =  response.data.data[1];
                this.fecha_inicio = response.data.fecha_inicial;
                this.fecha_fin = response.data.fecha_final;
                this.calcular_utilidad(this.ingresos_excel,  this.egresos_excel);
                toastr.success("En breve se descargará el excel con el Reporte de Ingresos-Egresos");
                this.$nextTick(async function () {
                        let table = document.getElementById("tabla-estado-resultados");
                        const fechaActual = new Date();
                        const dia = fechaActual.getDate().toString().padStart(2, '0');
                        const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
                        const anio = fechaActual.getFullYear().toString().slice(-2);
                        nombreArchivo = `Reporte_Ingresos-Egresos_ ${dia}-${mes}-${anio}`;
                        await TableToExcel.convert(table, { 
                            name: nombreArchivo + ".xlsx",
                            sheet: {
                                    name: 'Reporte Ingresos-Egresos' 
                            }
                        });
                });
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    comfirmButtonText: "OK"
                })
            }
        
            desbloquear_elemento('body');
        },
        generar_pdf_resultados_egresos_ingresos: async function(_fechaInicial, _fechaFinal, _opcion)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/general/documentos/all_variables/`);
            
            if(!response.data.data || !response.data.data.GRL_NOMBRE_EMPRESA || !response.data.data.GRL_LOGO_DOCUMENTOS)
            {
                Swal.fire({
                    title: "Error al cargar datos para generar el PDF",
                    html: "No pudieron encontrarse los datos para generar el PDF",
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        return;
                    }
                });
            }
            else
            {
                this.GRL_NOMBRE_EMPRESA =  response.data.data.GRL_NOMBRE_EMPRESA?? null;
                this.GRL_LOGO_DOCUMENTOS =  response.data.data.GRL_LOGO_DOCUMENTOS?? null;
                appModalPdf.obtener_info_utilidades(_fechaInicial, _fechaFinal, _opcion);
            }
            
        
            desbloquear_elemento('body');
        },
        calcular_utilidad(_ingresos, _egresos)
        {
            let total_ingreso = 0;
            let total_egreso = 0;
            if (Array.isArray(_ingresos)) 
            {
                total_ingreso = _ingresos.reduce((total, elemento) => 
                {
                    if (Array.isArray(elemento)) 
                    {
                        elemento.forEach((subElemento) => {
                        total += parseFloat(subElemento.MONTO_TOTAL) || 0;
                        });
                    } 
                    else 
                    {
                        total += parseFloat(elemento.MONTO_TOTAL) || 0;
                    }
                    return total;
                }, 0);
            }
            if (Array.isArray(_egresos)) 
            {
                total_egreso = _egresos.reduce((total, elemento) => 
                {
                    if (Array.isArray(elemento)) 
                    {
                        elemento.forEach((subElemento) => {
                        total += parseFloat(subElemento.MONTO_TOTAL) || 0;
                        });
                    }
                    else
                    {
                        total += parseFloat(elemento.MONTO_TOTAL) || 0;
                    }
                    return total;
                }, 0);
            }

            this.utilidad = total_ingreso - total_egreso;
        },

        cambiar_cantidad_registros: async function () {

            this.ir_inicio_productos();
            switch (this.check)
            {
                case "VENTAS_DIRECTAS":
                        await this.filtrar_ventas_ticket(this.fecha_inicio, this.fecha_fin);
                    break;
                case "VENTAS_GENERALES":
                        await this.filtrar_ventas_generales(this.fecha_inicio, this.fecha_fin);
                    break;
                case "INGRESOS_CUENTAS":
                        await this.filtrar_ingresos_cuentas(this.fecha_inicio, this.fecha_fin);
                    break;
                case "INGRESOS_OTROS":
                        await this.filtrar_ingresos_otros(this.fecha_inicio, this.fecha_fin);
                    break;
                case "COMPRAS":
                        await this.filtrar_compras(this.fecha_inicio, this.fecha_fin);
                    break;
                case "GASTOS_GENERALES":
                        await this.filtrar_gastos_generales(this.fecha_inicio, this.fecha_fin);
                    break;
                case "OTRO_GASTOS":
                        await this.filtrar_otro_gastos(this.fecha_inicio, this.fecha_fin);
                    break;
                case "VENTAS_PRODUCTOS":
                        await this.filtrar_ventas_productos(this.fecha_inicio, this.fecha_fin);
                    break;
                default:
            }
        },

        mover_pagina: async function (_p) {
            // bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            switch (this.check)
            {
                case "VENTAS_DIRECTAS":
                        await this.filtrar_ventas_ticket(this.fecha_inicio, this.fecha_fin);
                    break;
                case "VENTAS_GENERALES":
                        await this.filtrar_ventas_generales(this.fecha_inicio, this.fecha_fin);
                    break;
                case "INGRESOS_CUENTAS":
                        await this.filtrar_ingresos_cuentas(this.fecha_inicio, this.fecha_fin);
                    break;
                case "INGRESOS_OTROS":
                        await this.filtrar_ingresos_otros(this.fecha_inicio, this.fecha_fin);
                    break;
                case "COMPRAS":
                        await this.filtrar_compras(this.fecha_inicio, this.fecha_fin);
                    break;
                case "GASTOS_GENERALES":
                        await this.filtrar_gastos_generales(this.fecha_inicio, this.fecha_fin);
                    break;
                case "OTRO_GASTOS":
                        await this.filtrar_otro_gastos(this.fecha_inicio, this.fecha_fin);
                    break;
                case "VENTAS_PRODUCTOS":
                        await this.filtrar_ventas_productos(this.fecha_inicio, this.fecha_fin);
                    break;
                default:
            }

        },
  }
});

var appModalReporte = new Vue({
    el: "#vue-modal-imprimir-reporte-utilidad", 
    data: {
        reporte: "",
        info: [],
        ingresos : [],
        egresos: [],
        fecha_inicio: null,
        fecha_fin: null
    },
    mounted: function () {
    },
  
    methods: {
          mostrar_reporte: async function () {
            let th = this;
  
            const [mesInicio, anioInicio] = this.fecha_inicio.split("-");
            const [mesFin, anioFin] = this.fecha_fin.split("-");
            const ultimoDia = new Date(anioFin, mesFin, 0).getDate(); // Obtiene el último día del mes
        
            let fechaInicial = `01/${mesInicio}/${anioInicio}`;
            let fechaFinal = `${ultimoDia < 10 ? "0" : ""}${ultimoDia}/${mesFin}/${anioFin}`;
            
            let fecha_periodo = `Del ${fechaInicial} al ${fechaFinal}`;
  
            let clase_utilidad ="";
            let utilidad = this.ingresos.TOTAL_INGRESOS - this.egresos.TOTAL_EGRESOS;
            if(utilidad == 0){
              clase_utilidad = "color-black";
            }
            else if(utilidad > 0){
              clase_utilidad = "color-green";
            }
            else if(utilidad < 0){
              clase_utilidad = "color-red";
            }
  
            let class_movimiento_ingresos = "";
            if(this.ingresos.TOTAL_INGRESOS == 0){
              class_movimiento_ingresos = "color-black";
            }
            else if(this.ingresos.TOTAL_INGRESOS > 0){
              class_movimiento_ingresos = "color-blue";
            }
  
            let class_movimiento_egresos = "";
  
            if(this.egresos.TOTAL_EGRESOS == 0){
              class_movimiento_egresos = "color-black";
            }
            else if(this.egresos.TOTAL_EGRESOS > 0){
              class_movimiento_egresos = "color-blue";
            }
  
            let reporte =  `
            <style>
                ${this.get_estilo_remision()}
            </style>
            <div class="reporte">
              <div class="contenedor">
                  <div class="encab_orden">
                      <div class="encab_orden_colum">
                          <div class="encab_orden_contenido1">
                              <h2 class="encab_orden_titulo">Reporte de utilidad mensual <span>${fecha_periodo}</span></h2>
                          </div>
                          </div>
                      <div class="encab_orden_colum">
                          <div class="encab_orden_contenido2">
                              <h2 class="encab_orden_empresa">
                              ${this.info.TITULO}
                              </h2>
                          </div>
                      </div>
                  </div>
              
                  <ul class="lista_report">
                      <li>
                          <h2>Ingresos</h2>
                          <div class="tbl_info">
                              <table class="tbl_ingresos">
                                  <thead>
                                      <tr>
                                          <td colspan="2">Concepto</td>
                                          <td>Monto</td>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      <tr>
                                          <td>+</td>
                                          <td>Por punto de venta:</td>
                                          <td>${this.ingresos.VENTAS_DIRECTAS ? this.ingresos.VENTAS_DIRECTAS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr>
                                      <tr>
                                          <td>+</td>
                                          <td>Por órdenes de venta:</td>
                                          <td>${this.ingresos.VENTAS_GENERALES ? this.ingresos.VENTAS_GENERALES.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr> 
                                      <tr>
                                          <td>+</td>
                                          <td>Por cuentas por cobrar:</td>
                                          <td>${this.ingresos.INGRESOS_CUENTAS ? this.ingresos.INGRESOS_CUENTAS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr>
                                      <tr>
                                          <td>+</td>    
                                          <td>Ingresos directos:</td>
                                          <td>${this.ingresos.OTROS_INGRESOS ? this.ingresos.OTROS_INGRESOS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr>
                                  </tbody>
                                  <tfoot>
                                      <tr>
                                          <td colspan="2"> Total ingresos:</td>
                                          <td class="${class_movimiento_ingresos}">${this.ingresos.TOTAL_INGRESOS ? this.ingresos.TOTAL_INGRESOS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "$0.00"}</td>
                                      </tr>
                                  </tfoot>
                              </table>
                          </div>
                      </li>
                      <li>
                          <h2>Egresos</h4>
                          <div class="tbl_info">
                              <table class="tbl_egresos">
                                  <thead>
                                      <tr>
                                          <td colspan="2">Concepto</td>
                                          <td>Monto</td>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      <tr>
                                          <td>+</td>
                                          <td>Por órdenes de compra:</td>
                                          <td>${this.egresos.TOTAL_COMPRAS ? this.egresos.TOTAL_COMPRAS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"} </td>
                                      </tr>
                                      <tr>
                                          <td>+</td> 
                                          <td>Por cuentas por pagar:</td>
                                          <td>${this.egresos.TOTAL_GASTOS_GENERALES ? this.egresos.TOTAL_GASTOS_GENERALES.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr> 
                                      <tr>
                                          <td>+</td>    
                                          <td>Egresos directos:</td>
                                          <td>${this.egresos.TOTAL_OTROS_GASTOS ? this.egresos.TOTAL_OTROS_GASTOS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr>
                                  </tbody>
                                  <tfoot>
                                      <tr>
                                          <td colspan="2"> Total egresos:</td>
                                          <td class="${class_movimiento_egresos}">${this.egresos.TOTAL_EGRESOS ? this.egresos.TOTAL_EGRESOS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "$0.00"}</td>
                                      </tr>
                              </table>
                          </div>
                      </li>
                      <li>
                          <h2>Utilidad</h4>
                          <div class="tbl_info">
                              <table class="tbl_utilidad">
                                  <thead>
                                      <tr>
                                          <td colspan="2">Concepto</td>
                                          <td>Monto</td>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      <tr>
                                          <td>+</td>
                                          <td>Total ingresos:</td>
                                          <td>${this.ingresos.TOTAL_INGRESOS ? this.ingresos.TOTAL_INGRESOS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr>
                                      <tr>
                                          <td>-</td>
                                          <td>Total egresos:</td>
                                          <td>${this.egresos.TOTAL_EGRESOS ? this.egresos.TOTAL_EGRESOS.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr>
                                  </tbody>
                                  <tfoot>
                                      <tr>
                                          <td colspan="2"> Utilidad:</td>
                                          
                                          <td class="${clase_utilidad}">${utilidad ? utilidad.toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : "-"}</td>
                                      </tr>
                                  </tfoot>
              
                              </table>
                          </div>
                  </ul>
              
              </div>
            </div>`;
  
            this.reporte = reporte;
        
            $("#vue-modal-imprimir-reporte-utilidad").modal("show");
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
              
              body{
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
              .encab_orden{
                  display: flex;
                  height: 13%;
                  width: 100%;
              }
              .encab_orden_colum{
                  display: flex;
                  flex-direction: column;
                  width: 50%;
                  height: 100%;
              }
              .encab_orden_titulo{
                  font-size: 20px;
                  font-weight: bold;
                  margin-left: 5%;
              }
              .encab_orden_titulo span{
                  display: flex;
                  flex-direction: row;
                  justify-content: space-between;
                  width: 100%;
                  margin-top: 5px;
                  font-size: 18px;
                  font-weight: bold;
                  opacity: .6;
                  text-align: center;
              
              }
              .encab_orden_contenido1{
                  display: inline-flex;
                  flex-direction: column;
                  width: 100%;
                  height: 100%;
                  margin-top: 10%;
              }
              .encab_orden_contenido2{
                  display: inline-flex;
                  flex-direction: column;
                  width: 100%;
                  height: 100%;
                  align-items: end;
                  margin-top: 10%;
              }
              .encab_orden_empresa{
                  font-size: 22px;
                  margin-right: 5%;
                  font-weight: 600;
                  margin-bottom: 5px;
              }
              .encab_orden_empresa_direccion{
                  font-size: 13px;
                  margin-right: 5%;
                  width: 80%;
                  margin-bottom: 10%;
                  text-align: end;
                  color: #7e7e7e;
                  opacity: 0;
              }
              
              /* -----------Reporte---------- */
              .lista_report{
                  display: flex;
                  flex-direction: column;
                  width: 95%;
                  height: 85%;
                  padding-top: 0px;
                  margin: 0px;
                  border-top: #adadad solid 1px;
              }
              .lista_report li {
                  width: 95%;
                  height: 50%;
                  border-bottom: 2px solid #92929246;
                  align-items: center;
              }
              .lista_report li:last-child{
                  border-bottom: none;
              }
              /* -----------Tabla Ingresos---------- */
              .tbl_ingresos{
                  width: 100%;
                  height: 100%;
                  border-collapse: collapse;
              }
              .tbl_ingresos tfoot td{
                  border-top: #030202 1px solid;
              }
              
              .tbl_ingresos thead td{
                  font-size: 1em;
                  font-weight: bold;
                  border-bottom: #030202 1px solid;
              }
              
              .tbl_ingresos thead td:first-child{
                  width: 80%;
                  text-align: left;
              }
              .tbl_ingresos thead td:last-child{
                  width: 20%;
                  text-align: center;
              }
              .tbl_ingresos tbody td:first-child{
                  text-align: left;
                  font-weight: bold;
                  width: 3%;
                  text-align: center;
              }
              .tbl_ingresos tbody td:last-child{
                  text-align: center;
                  width: 3%;
              }
              .tbl_ingresos tfoot td:nth-child(1){
                  font-weight: bold;
                  font-size: 1.2em;
                  text-align: right;
              }
              .tbl_ingresos tfoot td:nth-child(2){
                  font-weight: bold;
                  text-align: center;
              }
              
              /* -----------Tabla Egresos---------- */
              .tbl_egresos{
                  width: 100%;
                  height: 100%;
                  border-collapse: collapse;
              }
              .tbl_egresos tfoot td{
                  border-top: #030202 1px solid;
              }
              
              .tbl_egresos thead td{
                  font-size: 1em;
                  font-weight: bold;
                  border-bottom: #030202 1px solid;
              }
              
              .tbl_egresos thead td:first-child{
                  width: 80%;
                  text-align: left;
              }
              .tbl_egresos thead td:last-child{
                  width: 20%;
                  text-align: center;
              }
              .tbl_egresos tbody td:first-child{
                  text-align: left;
                  font-weight: bold;
                  width: 3%;
                  text-align: center;
              }
              .tbl_egresos tbody td:last-child{
                  text-align: center;
                  width: 3%;
              }
              .tbl_egresos tfoot td:nth-child(1){
                  font-weight: bold;
                  font-size: 1.2em;
                  text-align: right;
              }
              .tbl_egresos tfoot td:nth-child(2){
                  font-weight: bold;
                  text-align: center;
              }
              
              /* -----------Tabla utilidad---------- */
              .tbl_utilidad{
                  width: 100%;
                  height: 100%;
                  border-collapse: collapse;
              }
              .tbl_utilidad tfoot td{
                  border-top: #030202 1px solid;
              }
              
              .tbl_utilidad thead td{
                  font-size: 1em;
                  font-weight: bold;
                  border-bottom: #030202 1px solid;
              }
              
              .tbl_utilidad thead td:first-child{
                  width: 80%;
                  text-align: left;
              }
              .tbl_utilidad thead td:last-child{
                  width: 20%;
                  text-align: center;
              }
              .tbl_utilidad tbody td:first-child{
                  text-align: left;
                  font-weight: bold;
                  width: 3%;
                  text-align: center;
              }
              .tbl_utilidad tbody td:last-child{
                  text-align: center;
                  width: 3%;
              }
              .tbl_utilidad tfoot td:nth-child(1){
                  font-weight: bold;
                  font-size: 1.2em;
                  text-align: right;
              }
              .tbl_utilidad tfoot td:nth-child(2){
                  font-weight: bold;
                  text-align: center;
              }
              .color-black{
                color: #000000;
              }
              .color-green{
                  color: #00a65a;
              }
              .color-red{
                  color: #dd4b39;
              }
              .color-blue{
                  color: #3699FF;
              }
            `;
        }
    }
  });

var appModalPdf = new Vue({
	el: '#modal-ver-pdf',
	data: {
    utilidad: [],
    docDefinition: {},
    total_ingresos: 0,
    total_egresos: 0,
    logo_empresa: null,
    nombre_empresa: null,
    fecha_inicio: null,
    fecha_fin: null,
    },
    mounted: function () {
        let th = this;
        $('#modal-ver-pdf').on('hidden.bs.modal', function (){
            th.limpiarCampoGeneradorPDF();
        });
    },
    methods: {
        obtener_info_utilidades: async function (_fechaInicial, _fechaFinal, _opcion)
        {
            let response = await axios.get(GLOBAL_APISERVER +`/private/kubotix/contabilidad/estado_resultados/reporte_categorias/pdf/?fecha_inicio=${_fechaInicial}&fecha_fin=${_fechaFinal}`);
            if(response.data.response == "success")
            {
                this.utilidad = response.data.data;
                this.fecha_inicio = response.data.fecha_inicial;
                this.fecha_fin = response.data.fecha_final;
                this.logo_empresa = appModalIngresos.GRL_LOGO_DOCUMENTOS != "false" ? await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+appModalIngresos.GRL_LOGO_DOCUMENTOS) : null;
                this.nombre_empresa = appModalIngresos.GRL_NOMBRE_EMPRESA?? null;
                
                await this.abrir_modal(_opcion);
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                });
            }
        },
        crear_pdf: async function () {
            let th = this;
            this.docDefinition = {             
                    // Metadatos de la información del documento
                    info: {
                        title: "Estado de resultados",
                        author: "System",
                        subject: "-",
                        keywords: "-",
                        creator: "-",
                        producer: "pdfmake-0.2.6",
                        creationDate: new Date(),
                        modDate: new Date()
                    },
                    // Otras propiedades
                    compress: false,
                    version: "1.7",
                    userPassword: "",
                    ownerPassword: "123",
                    
                    permissions: {
                        printing: "highResolution",
                        modifying: false,
                        copying: false,
                        annotating: true,
                        fillingForms: true,
                        contentAccessibility: false,
                        documentAssembly: false,
                        exttractingPages: false,
                        digitalSigning: false
                    },
            
                    pageSize: "LETTER",
                    pageOrientation: "portrait",
                    // left, top, right, bottom
                    pageMargins: [50, 80, 54, 54],

                    defaultStyle: {
                        font: "Roboto",
                        fontSize: 12,
                        color: "#404040",
                        normal: true,
                        bold: false,
                        italics: false,
                        bolditalics: false
                    },
                
                
                    styles: {
                        "text-left": {
                            alignment: "left"
                        },
                        "text-center": {
                            alignment: "center"
                        },
                        "text-right": {
                            alignment: "right"
                        },
                        tableExample: {
                            margin: [50, 20, 50, 0],
                        },
                        tableStyle: {
                            border: undefined 
                        },
                        color_fondo: {
                            fillColor: '#f0f8ff',
                        }
                    },

                    images: {
                        
                    },
                
                    // Document Header
                    header: function(currentPage, pageCount) {
                        return [
                                {
                                    style: 'tableExample',
                                    table: {
                                    border: [false, false, false, false],
                                    widths: [80, 325, "*"],
                                    body: [
                                            [
                                                th.logo_empresa?{image: 'logo_empresa', fit: [80, 80],absolutePosition: { x: 60, y: 25 },  style: 'tableHeader', rowSpan: 2, border: [false, false, false, false]} : {text: "", style: 'tableHeader', alignment: 'center', bold: true, margin: [60, 80, 25, 80], fontSize: 14, rowSpan: 2, border: [false, false, false, false]},
                                                {text: th.nombre_empresa, style: 'tableHeader', alignment: 'center', bold: true, margin: [0, 20, 0, 200], fontSize: 14, rowSpan: 2, border: [false, false, false, false]},
                                                {
                                                    text: [
                                                            {text: 'Fecha: ', bold: false}, 
                                                            {text: `${new Date().toLocaleDateString()}`, bold: true}
                                                    ], 
                                                    style: 'tableHeader', alignment: 'right', fontSize: 9, margin: [0, 5, 0, 5],border: [false, false, false, false]
                                                }
                                            ],
                                            [
                                                '',
                                                '',
                                                {
                                                    text: [
                                                            {text: 'Página: ', bold: false},
                                                            {text: currentPage.toString(), bold: true}, 
                                                            {text: ' de ', bold: false}, 
                                                            {text: pageCount.toString(), bold: true}
                                                    ], 
                                                    style: 'tableHeader', alignment: 'right', fontSize: 9, margin: [0, 5, 0, 5], border: [false, false, false, false]
                                                }

                                            ],
                                    ]
                                    },
                                },  
                            ]
                        
                    },
                    content: [
                                //TITULAR
                                [
                                    {   
                                        table:
                                        {
                                                widths: ["*"],
                                                body: [
                                                        [
                                                            {
                                                                text: "ESTADO DE RESULTADOS",
                                                                margin: [0, 0, 0, 0],
                                                                fontSize: 12,
                                                                bold: true,
                                                                alignment: "center",
                                                                border: [false, false, false, false],
                                                            },
                                                        ],
                                                        [
                                                            {
                                                                text: "Del " + th.fecha_inicio + " al " + th.fecha_fin,
                                                                margin: [0, 0, 0, 0],
                                                                fontSize: 12,
                                                                bold: true,
                                                                alignment: "center",
                                                                border: [false, false, false, false],
                                                            },
                                                        ]
                                                ]
                                        },
                                    }
                                ],

                                //INGRESOS
                                [
                                    {
                                        table:
                                        {
                                            widths: [35, 160, "*", 110],
                                            headerRows: 2,
                                            body: [
                                                [
                                                    {
                                                        text: "Ingresos",
                                                        margin: [0, 0, 0, 0],
                                                        fontSize: 11,
                                                        bold: true,
                                                        alignment: "center",
                                                        border: [false, false, false, false],
                                                        colSpan: 4,
                                                        color: "#3699FF",
                                                        fillColor: '#D0E5F7',
                                                    },
                                                    '', '', ''
                                                ],
                                                [
                                                    {
                                                        text: "Concepto",
                                                        margin: [0, 0, 0, 0],
                                                        fontSize: 10,
                                                        bold: true,
                                                        alignment: "center",
                                                        border: [false, false, false, true],
                                                        colSpan: 3
                                                    },
                                                    '',
                                                    '',
                                                    {
                                                        text: "Importe",
                                                        margin: [0, 0, 0, 0],
                                                        fontSize: 10,
                                                        bold: true,
                                                        alignment: "center",
                                                        border: [false, false, false, true],
                                                    },
                                                ],
                                                ...this.crear_tabla_ingresos(),
                                            ]
                                        },
                                    }
                                ],

                                //EGRESOS
                                [
                                    {
                                        table:
                                        {
                                            widths: [35, 160, "*", 110],
                                            headerRows: 2,
                                            body:   [
                                                        [
                                                            {
                                                                text: "Egresos",
                                                                margin: [0, 0, 0, 0],
                                                                fontSize: 11,
                                                                bold: true,
                                                                alignment: "center",
                                                                border: [false, false, false, false],
                                                                colSpan: 4,
                                                                color: "#3699FF",
                                                                fillColor: '#D0E5F7',
                                                            },
                                                            '', '', ''
                                                        ],
                                                        [
                                                            {
                                                                text: "Concepto",
                                                                margin: [0, 0, 0, 0],
                                                                fontSize: 10,
                                                                bold: true,
                                                                alignment: "center",
                                                                border: [false, false, false, true],
                                                                colSpan: 3
                                                            },
                                                            '',
                                                            '',
                                                            {
                                                                text: "Importe",
                                                                margin: [0, 0, 0, 0],
                                                                fontSize: 10,
                                                                bold: true,
                                                                alignment: "center",
                                                                border: [false, false, false, true],
                                                            },
                                                        ],
                                                        ...this.crear_tabla_egresos(),
                                                    ]
                                        },
                                    }
                                ],

                                // UTILIDAD BRUTA
                                [
                                    {
                                        table: 
                                        {
                                            widths: [35, 160, "*", 110],
                                            headerRows: 2,
                                            body: [
                                                    [
                                                        {
                                                            text: "Utilidad",
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 11,
                                                            bold: true,
                                                            alignment: "center",
                                                            border: [false, false, false, false],
                                                            colSpan: 4,
                                                            color: "#3699FF",
                                                            fillColor: '#D0E5F7',
                                                        },
                                                        '', '', ''
                                                    ],
                                                    [
                                                        {
                                                            text: "Concepto",
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 10,
                                                            bold: true,
                                                            alignment: "center",
                                                            border: [false, false, false, true],
                                                            colSpan: 3
                                                        },
                                                        '',
                                                        '',
                                                        {
                                                            text: "Importe",
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 10,
                                                            bold: true,
                                                            alignment: "center",
                                                            border: [false, false, false, true],
                                                        },
                                                    ],

                                                    //Ingresos
                                                    [
                                                        {
                                                            text: "+",
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 9,
                                                            bold: true,
                                                            alignment: "center",
                                                            border: [false, false, false, false],
                                                        },
                                                        {
                                                            text: "Total de ingresos",
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 9,
                                                            bold: false,
                                                            alignment: "left",
                                                            border: [false, false, false, false],
                                                            colSpan: 2,
                                                        },
                                                        '',
                                                        {
                                                            text: th.convetir_a_moneda(th.total_ingresos),
                                                            border: [false, false, false, false],
                                                            fontSize: 9,
                                                            bold: false,
                                                            alignment: "right",
                                                        }
                                                    ],

                                                    //Egresos
                                                    [
                                                        {
                                                            text: "-",
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 9,
                                                            bold: true,
                                                            alignment: "center",
                                                            border: [false, false, false, false],
                                                        },
                                                        {
                                                            text: "Total de egresos",
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 9,
                                                            bold: false,
                                                            alignment: "left",
                                                            border: [false, false, false, false],
                                                            colSpan: 2,
                                                        },
                                                        '',
                                                        {
                                                            text: th.convetir_a_moneda(th.total_egresos),
                                                            border: [false, false, false, false],
                                                            fontSize: 9,
                                                            bold: false,
                                                            alignment: "right",
                                                        }
                                                    ],

                                                    //Utilidad bruta
                                                    [
                                                        {
                                                            text: '=',
                                                            border: [false, false, false, false],
                                                            alignment: "center",
                                                            bold: true,
                                                        },
                                                        {
                                                            text: "",
                                                            border: [false, false, false, false],
                                                        },
                                                        {
                                                            text: "Utilidad",
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 9,
                                                            bold: true,
                                                            alignment: "right",
                                                            border: [false, true, false, false],
                                                        },
                                                        {
                                                            text: th.convetir_a_moneda((parseFloat(th.total_ingresos) - parseFloat(th.total_egresos))),
                                                            margin: [0, 0, 0, 0],
                                                            fontSize: 9,
                                                            bold: true,
                                                            alignment: "right",
                                                            border: [false, true, false, false],
                                                            color: (th.total_ingresos.toFixed(2) - th.total_egresos.toFixed(2)) > 0 ? '#2CB400' : '#FF0000',
                                                            fillColor: (th.total_ingresos.toFixed(2) - th.total_egresos.toFixed(2)) > 0 ? '#BEE6B2' : '#FF9C9C',
                                                        }
                                                    ],
                                            ]
                                        },
                                    }
                                ],
                        
                        
                    ], 

                    footer: function(currentPage, pageCount)
                    {
                        return {
                
                            columns: 
                            [
                                {
                                    stack: [
                                        {
                                            text: `${th.nombre_empresa} © ${new Date().getFullYear()}`,
                                            margin: [50, 21, 0, 0],
                                            
                                            fontSize: 7.5,
                                            color: "#404040",
                                            normal: true,
                                            bold: true,
                                            italics: false,
                                            bolditalics: false
                                        }
                                    ],
                                    width: "*",
                                    style: "text-left"
                                },
                                
                                {
                                    stack: [
                                        {
                                            text: "Página " + currentPage.toString() + " de " + pageCount.toString(),
                                            // left, top, right, bottom
                                            margin: [0, 21, 50, 0],
                                            
                                            fontSize: 7.5,
                                            color: "#404040",
                                            normal: true,
                                            bold: true,
                                            italics: false,
                                            bolditalics: false
                                        }
                                    ],
                                    width: "*",
                                    style: "text-right"
                                }
                            ]
                        }
                    }
            };

            if(th.logo_empresa)
            {
                this.docDefinition.images.logo_empresa = th.logo_empresa;
            }
        },
        abrir_modal: async function (_opcion)
        {
            if(_opcion == "1")
            {
                await this.crear_pdf();
                this.downloadPdf();
            }
            else 
            {

                await this.crear_pdf();
                this.renderPdf();
                // KTApp.unblock('#modal-ver-palas .modal-content');
                $('#modal-ver-pdf').modal('show');
            }
        },
        limpiarCampoGeneradorPDF: function () {
          // $('#campoGeneradorPDF').src = "";
            Vue.nextTick(() => {
                const iframePreviewPdf = document.querySelector("#campoGeneradorPDF");
                iframePreviewPdf.src = "";
            });
        },
        covertidor_base64: function (url) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'Anonymous';
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width;
                    canvas.height = img.height;
                
                    const context = canvas.getContext('2d');
                    context.drawImage(img, 0, 0, img.width, img.height);
                
                    const base64 = canvas.toDataURL('image/png');
                    resolve(base64);
                };
            
                img.onerror = (error) => {
                    reject(error);
                };

                img.src = url;
            });
        },
        renderPdf: async function () {
            const pdfDocument = pdfMake.createPdf(this.docDefinition);

            pdfDocument.getBlob((blob) => {
                const dataUrl = URL.createObjectURL(blob);
                document.querySelector("#iframePreviewPdf").src = dataUrl;
            });
        },
        downloadPdf: async function () {
            await this.crear_pdf(true);
        
            const pdfDocument = pdfMake.createPdf(this.docDefinition);
            //generar nombre de archivo de acuerdo 
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            let nombre_archivo = "Estado de resultados_" + dia +"-"+ mes +"-"+ anio + ".pdf";
            
            pdfDocument.getBlob((blob) => {
                const file = new Blob([blob], {type: "application/octet-stream"});
                const a = document.createElement("a");
                a.href = URL.createObjectURL(file);
                a.target = "_blank";
                a.download = nombre_archivo;
                a.click();
            });
        },
        convetir_a_moneda: function (numero) {
            numero = parseFloat(numero);

            return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(numero);
        },
        crear_tabla_ingresos: function () 
        {
            let th = this;
            let tabla_ingresos = [];
            
            let ingresos = this.utilidad.INGRESO;
            
            if (ingresos.length == 0) 
            {
                this.total_ingresos = 0;
                let fila_ingresos = [
                    {
                        text: "No hay ingresos registrados",
                        margin: [0, 0, 0, 0],
                        fontSize: 12,
                        bold: false,
                        alignment: "center",
                        border: [false, false, false, false],
                        colSpan: 4,
                        opacity: 0.5
                    },
                    '',
                    '',
                    '',
                ];

                tabla_ingresos.push([...fila_ingresos]);

                return tabla_ingresos;
            }
            else
            {
                let total_ingresos = 0;
                for (const categoria in ingresos)
                {
                    let fila_categoria = [
                        {
                            text: "+",
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "center",
                            border: [false, false, false, false],
                            style: 'color_fondo'
                        },
                        {
                            text: categoria,
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: false,
                            alignment: "left",
                            border: [false, false, false, false],
                            colSpan: 3,
                            style: 'color_fondo'
                        },
                        '',
                        '',
                    ];
                    tabla_ingresos.push([...fila_categoria]);

                    let monto_categoria = 0;
                    ingresos[categoria].forEach(obj => {
                        
                        let fila_ingreso = [
                            {
                                text: '',
                                border: [false, false, false, false],
                                style: 'color_fondo'
                            },
                            {
                                text: "",
                                border: [false, false, false, false],
                                style: 'color_fondo'
                            },
                            {
                                text:  obj.CATEGORIA_SECUNDARIA,
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                alignment: "left",
                                border: [false, false, false, false],
                                style: 'color_fondo'
                            },
                            {
                                text: th.convetir_a_moneda(obj.MONTO_TOTAL),
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                alignment: "right",
                                border: [false, false, false, false],
                                style: 'color_fondo'
                            }
                        ];

                        tabla_ingresos.push([...fila_ingreso]);
                        monto_categoria += parseFloat(obj.MONTO_TOTAL);
                    });
                    let fila_total_categoria = [
                        {
                            text: '',
                            border: [false, false, false, false],
                            style: 'color_fondo'
                        },
                        {
                            text: "",
                            border: [false, false, false, false],
                            style: 'color_fondo'
                        },
                        {
                            text: "Total",
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "right",
                            border: [false, true, false, false],
                            style: 'color_fondo'
                        },
                        {
                            text: th.convetir_a_moneda(monto_categoria),
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "right",
                            border: [false, true, false, false],
                            style: 'color_fondo'
                        }
                    ];

                    tabla_ingresos.push([...fila_total_categoria]);
                    total_ingresos += parseFloat(monto_categoria);
                }
                let fila_total_ingresos = [
                    {
                        text: '=',
                        border: [false, false, false, false],
                        alignment: "center",
                        bold: true,
                    },
                    {
                        text: "",
                        border: [false, false, false, false],
                    },
                    {
                        text: "Total de ingresos",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "right",
                        border: [false, true, false, false],
                    },
                    {
                        text: th.convetir_a_moneda(total_ingresos),
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "right",
                        border: [false, true, false, false],
                    }
                ];

                this.total_ingresos = total_ingresos;
                tabla_ingresos.push([...fila_total_ingresos]);
                return tabla_ingresos;
            }
        },
        crear_tabla_egresos: function () 
        {
            let th = this;
            let tabla_egresos = [];
            
            let egresos = this.utilidad.EGRESO;
            
            if (egresos.length == 0)
            {
                this.total_egresos = 0;
                let fila_egresos = [
                    {
                        text: "No hay egresos registrados",
                        margin: [0, 0, 0, 0],
                        fontSize: 12,
                        bold: false,
                        alignment: "center",
                        border: [false, false, false, false],
                        colSpan: 4,
                        opacity: 0.5
                    },
                    '',
                    '',
                    '',
                ];

                tabla_egresos.push([...fila_egresos]);
                return tabla_egresos;
            }
            else
            {
                let total_egresos = 0;
                for (const categoria in egresos)
                {
                    let fila_categoria = [
                        {
                            text: "+",
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "center",
                            border: [false, false, false, false],
                            style: 'color_fondo'
                        },
                        {
                            text: categoria,
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: false,
                            alignment: "left",
                            border: [false, false, false, false],
                            colSpan: 3,
                            style: 'color_fondo'
                        },
                        '',
                        '',
                    ];
                    tabla_egresos.push([...fila_categoria]);
                    let monto_categoria = 0;
                    egresos[categoria].forEach(obj => {
                    
                        let fila_egreso = [
                            {
                                text: '',
                                border: [false, false, false, false],
                                style: 'color_fondo'
                            },
                            {
                                text: "",
                                border: [false, false, false, false],
                                style: 'color_fondo'
                            },
                            
                            {
                                text:  obj.CATEGORIA_SECUNDARIA,
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                alignment: "left",
                                border: [false, false, false, false],
                                style: 'color_fondo'
                            },
                            {
                                text: th.convetir_a_moneda(obj.MONTO_TOTAL),
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                alignment: "right",
                                border: [false, false, false, false],
                                style: 'color_fondo'
                            }
                        ];
                        tabla_egresos.push([...fila_egreso]);
                        monto_categoria += parseFloat(obj.MONTO_TOTAL);
                    });

                    let fila_total_categoria = [
                        {
                            text: '',
                            border: [false, false, false, false],
                            style: 'color_fondo'
                        },
                        {
                            text: "",
                            border: [false, false, false, false],
                            style: 'color_fondo'
                        },
                        
                        {
                            text: "Total",
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "right",
                            border: [false, true, false, false],
                            style: 'color_fondo'
                        },
                        {
                            text: th.convetir_a_moneda(monto_categoria),
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "right",
                            border: [false, true, false, false],
                            style: 'color_fondo'
                        }
                    ];
                    tabla_egresos.push([...fila_total_categoria]);
                    total_egresos += parseFloat(monto_categoria);
                }

                let fila_total_egresos = [
                    {
                        text: '=',
                        border: [false, false, false, false],
                        alignment: "center",
                        bold: true,
                    },
                    {
                        text: "",
                        border: [false, false, false, false],
                    },
                    
                    {
                        text: "Total de egresos",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "right",
                        border: [false, true, false, false],
                    },
                    {
                        text: th.convetir_a_moneda(total_egresos),
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "right",
                        border: [false, true, false, false],
                    }
                ];
                
                this.total_egresos = total_egresos;
                tabla_egresos.push([...fila_total_egresos]);
                return tabla_egresos;

            }
        
        }
    },
});
