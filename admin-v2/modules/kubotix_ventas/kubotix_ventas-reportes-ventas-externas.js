axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
function obtener_fechas()
{
    const añoActual = new Date().getFullYear();
    const fechaInicial = añoActual + "-01-01";
    const fechaFinal = añoActual + "-12-31";
    return [fechaInicial, fechaFinal];
}

var app = new Vue({
    el: '#vue-content',
    data: {
        info: [],
        iniciales: [],
        correo: [],
        fecha_inicial: "",
        fecha_final: "",
    },
    mounted: async function(){
        await this.get_datos_negocio();
        [this.fecha_inicial, this.fecha_final] = obtener_fechas();
    },
    methods: {
        get_datos_negocio: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/documentos/all_variables/');
            this.info = response.data.data.GRL_NOMBRE_EMPRESA ?? null;

            if (response.data.data.GRL_NOMBRE_EMPRESA) {
                let iniciales = response.data.data.GRL_NOMBRE_EMPRESA.split(' ').map(word => word.charAt(0)+ '.').join('');
                this.iniciales = iniciales.toUpperCase();
            }
            else
            {
                this.iniciales = null;
            }

            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/ventas/documento_orden_venta/all_variables/');
            this.correo = response.data.data.CORREO_CONTACTO;
        },
        
        ejecutar_busqueda:async function()
        {
            if(this.fecha_inicial == "" || this.fecha_final == "")
            {
                return toastr.error("Debe seleccionar un rango de fechas para realizar la búsqueda.");
            } 
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appAnalisis.busqueda = true;
            appAnalisis.fecha_inicial = this.fecha_inicial;
            appAnalisis.fecha_final = this.fecha_final;
            await appAnalisis.grafica_productos_mas_vendidos();
            await appAnalisis.grafica_recaudacion_mes();
            await appAnalisis.grafica_productos_menos_vendidos();
            await appAnalisis.filtrar_ventas_clientes();
            await appAnalisis.grafica_ventas_semana();
            await appAnalisis.filtrar_empleados();
            await appAnalisis.get_total_ventas_clientes();
            await appAnalisis.filtrar_ventas_clientes();
            await appAnalisis.recaudacion_y_tarifas();
            await appAnalisis.filtrar_ventas_externas();
            await appAnalisis.get_caracteristicas();
            await appAnalisis.get_hallazgos();
            await appAnalisis.filtrar_hallazgos();
            await appAnalisis.get_detalles_caracteristica();
            await appAnalisis.grafica_de_area();
            await appAnalisis.grafica_de_pastel();
            desbloquear_elemento('body');
        }
    },
});

var appAnalisis = new Vue({
    el: '#view_tab_analisis',
    data: {
        fecha_inicial: "", 
        fecha_final: "",

        ven_empleado: [],
        ven_clientes: [],
        ven_externas: [],
        ven_hallazgos: [],
        caracteristicas: [],
        caracteristicas_completas: [],
        detalles_caracteristica: [],
        detalle_seleccionado: null,
        caracteristica_seleccionada: null,
        datos_grafica_de_pastel: [],
        datos_grafica_de_area: [],

        total_de_registros: 0,
        total_de_registros_ventas: 0,
        total_de_registros_hallazgos: 0,

        total_de_paginas: null,
        total_de_paginas_ventas: null,
        total_de_paginas_hallazgos: null,

        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        cantidad_registros_elegida_ventas: 10,
        cantidad_registros_elegida_hallazgos: 10,

        pagina_actual: 1,
        pagina_actual_ventas: 1,
        pagina_actual_hallazgos: 1,

        busqueda: false,
        chart_producto_mas_vendido: null,
        chart_producto_menos_vendido: null,
        chart_recaudacion_mes: null,
        chart_ventas_semana: null,
        chart_grafica_de_area: null,
        chart_grafica_de_pastel: null,

        info_variables: [],
        info_variables_caracteristicas: [],

        grafica_de_area_caracteristica: "",
        grafica_de_pastel_caracteristica: "",
    },
    mounted: async function(){
        [this.fecha_inicial, this.fecha_final] = obtener_fechas();
        this.grafica_recaudacion_mes();
        this.grafica_ventas_semana();
        this.grafica_productos_mas_vendidos();
        this.grafica_productos_menos_vendidos();
        this.filtrar_empleados();
        this.get_total_ventas_clientes();
        this.filtrar_ventas_clientes();
        this.recaudacion_y_tarifas();
        this.filtrar_ventas_externas();
        this.get_caracteristicas();
        this.get_hallazgos();
        this.filtrar_hallazgos();
        this.get_detalles_caracteristica();
        this.grafica_de_area();
        this.grafica_de_pastel();
    },
    computed: {
        caracteristicas_limpiadas()
        {
            return this.caracteristicas.map(caracteristica => caracteristica.replace(/`/g, ''));
        }
    },
    methods: {
        grafica_recaudacion_mes: async function () 
        {
            if(this.busqueda)
                this.chart_recaudacion_mes.destroy();
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/recaudaccion_por_mes/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}`);
            let recaudacion = response.data.data;

            const apexChart = "#grafica_recaudacion_mes";
            var options = {
                series: [{
                    data: recaudacion.RECAUDACION_MES,
                    name: ""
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
                /*title: {
                    text: "Recaudacion por mes"
                },*/
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'], 
                        opacity: 0.5
                    },
                },
                xaxis: {
                    categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                },
                yaxis: {
                    labels: {
                        formatter: function (value) {
                            return `$${value}`;
                        }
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
                            return 'Total: $' + _value.toFixed(2);
                        }
                    }
                },
                legend: {
                    show: false
                }
            };
    
            this.chart_recaudacion_mes = new ApexCharts(document.querySelector(apexChart), options);
            this.chart_recaudacion_mes.render();
        },

        grafica_ventas_semana: async function () {
            if(this.busqueda)
                this.chart_ventas_semana.destroy();
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/ventas_semanal/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}`);
            let ventas = response.data.data;

            const apexChart = "#grafica_ventas_semana";
            var options = {
                series: [{
                    data: ventas.VENTAS_SEMANAL,
                    name: ""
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
                // title: {
                //     text: "Ventas por semana"
                // },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'], 
                        opacity: 0.5
                    },
                },
                xaxis: {
                    categories: ['LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO', 'DOMINGO'],
                },
                colors: ["#1BC5BD"],
                tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Ventas: ' + _value.toFixed(2);
                        }
                    }
                },
                legend: {
                    show: false
                }
            };
    
            this.chart_ventas_semana = new ApexCharts(document.querySelector(apexChart), options);
            this.chart_ventas_semana.render();
        },

        grafica_productos_mas_vendidos: async function ()
        {
            if(this.busqueda)
                this.chart_producto_mas_vendido.destroy();
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/productos_mas_vendidos/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}`);
            let productos_mas_vendidos = response.data.data;

            const apexChart = "#grafica_productos_mas_vendidos";
            var options = {
                series: [{
                    data: productos_mas_vendidos.TOTAL_VENTAS
                }],
                chart: {
                type: 'bar',
                height: 350
              },
              plotOptions: {
                bar: {
                  borderRadius: 4,
                  horizontal: true,
                }
              },
              dataLabels: {
                enabled: true
              },
              title: {
                text: 'Productos mas vendidos'
              },
              xaxis: {
                categories: productos_mas_vendidos.PRODUCTO,
              },
              tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Vendidos: ' + _value ;
                        }
                    }
                },
                legend: {
                    show: false
                }
            };

            this.chart_producto_mas_vendido = new ApexCharts(document.querySelector(apexChart), options);
            this.chart_producto_mas_vendido.render();
        },

        grafica_productos_menos_vendidos: async function () 
        {
            if(this.busqueda)
                this.chart_producto_menos_vendido.destroy();

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/productos_menos_vendidos/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}`);
            let productos_menos_vendidos = response.data.data;

            const apexChart = "#grafica_productos_menos_vendidos";
            var options = {
                series: [{
                data: productos_menos_vendidos.TOTAL_VENTAS
              }],
                chart: {
                type: 'bar',
                height: 350
              },
              plotOptions: {
                bar: {
                  borderRadius: 4,
                  horizontal: true,
                }
              },
              dataLabels: {
                enabled: true
              },
              title: {
                text: 'Productos menos vendidos'
              },
              xaxis: {
                categories: productos_menos_vendidos.PRODUCTO,
              },
              tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Ventas: ' + _value ;
                        }
                    }
                },
                legend: {
                    show: false
                }
            };
    
            this.chart_producto_menos_vendido = new ApexCharts(document.querySelector(apexChart), options);
            this.chart_producto_menos_vendido.render();
        },

        filtrar_empleados: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/ventas_x_empleado/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}`);
            this.ven_empleado = response.data.data;
        },
        
        get_total_ventas_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/ventas_externas/estadisticas/ventas_x_clientes/?fecha_inicial=' + this.fecha_inicial + '&fecha_final=' + this.fecha_final);
            this.total_de_registros = parseInt(response.data.total);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_ventas_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/ventas_x_clientes/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.ven_clientes = response.data.data;
        },

        ir_inicio: async function()
        { 
            this.pagina_actual = 1;
            await this.get_total_ventas_clientes();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_ventas_clientes();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ventas_clientes(this.fecha_inicial, this.fecha_final);
            desbloquear_elemento('body');
        },    

        recaudacion_y_tarifas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/ventas_externas/estadisticas/recaudacion_y_tarifas/?fecha_inicial=' + this.fecha_inicial + '&fecha_final=' + this.fecha_final);
            this.total_de_registros_ventas = parseInt(response.data.data.total || 0);
            this.total_de_paginas_ventas = this.cantidad_registros_elegida_ventas ? Math.ceil(this.total_de_registros_ventas / this.cantidad_registros_elegida_ventas) : 1;
        },

        filtrar_ventas_externas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/recaudacion_y_tarifas/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&pagina=${this.pagina_actual_ventas}&registros_pagina=${this.cantidad_registros_elegida_ventas}`);
            this.ven_externas = response.data.data.data || [];
        },

        ir_inicio_ventas: async function()
        {
            this.pagina_actual_ventas = 1;
            await this.recaudacion_y_tarifas();
        },

        cambiar_cantidad_registros_ventas: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio_ventas();
            await this.filtrar_ventas_externas();
            desbloquear_elemento('body');
        },

        mover_pagina_ventas: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual_ventas = _p;
            await this.filtrar_ventas_externas(this.fecha_inicial, this.fecha_final);
            desbloquear_elemento('body');
        },

        limpiar_detalle: async function()
        {
            this.detalle_seleccionado = null;
        },

        get_caracteristicas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/caracteristicas/`);
            let data = response.data.data || {};
            this.caracteristicas = data.caracteristicas ? data.caracteristicas.split(',') : [];
            this.caracteristicas_completas = data.caracteristicas_completas ? data.caracteristicas_completas.split(',') : [];
        },

        get_detalles_caracteristica: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/detalles_caracteristicas/?caracteristica=${this.caracteristica_seleccionada}`);
            this.detalles_caracteristica = response.data.data.data || [];
        },

        get_hallazgos: async function()
        {
            this.pagina_actual_hallazgos = 1;

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/hallazgos/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&pagina=${this.pagina_actual_hallazgos}&registros_pagina=${this.cantidad_registros_elegida_hallazgos}&caracteristica=${this.caracteristica_seleccionada}&detalle=${this.detalle_seleccionado}`);

            if(response.data && response.data.response === "success" && response.data.data)
            {
                this.total_de_registros_hallazgos = parseInt(response.data.data.total) || 0;
                this.total_de_paginas_hallazgos = this.cantidad_registros_elegida_hallazgos ? Math.ceil(this.total_de_registros_hallazgos / this.cantidad_registros_elegida_hallazgos) : 1;
            }
            else
            {
                this.total_de_registros_hallazgos = 0;
                this.total_de_paginas_hallazgos = 1;
            }
        },

        filtrar_hallazgos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/hallazgos/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&pagina=${this.pagina_actual_hallazgos}&registros_pagina=${this.cantidad_registros_elegida_hallazgos}&caracteristica=${this.caracteristica_seleccionada}&detalle=${this.detalle_seleccionado}`);

            if(response.data && response.data.response === "success" && response.data.data)
            {
                this.ven_hallazgos = response.data.data.data || [];
            }
            else
            {
                this.ven_hallazgos = [];
            }
        },

        ir_inicio_hallazgos: async function()
        {
            this.pagina_actual_hallazgos = 1;
            await this.get_hallazgos();
        },

        cambiar_cantidad_registros_hallazgos: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio_hallazgos();
            await this.filtrar_hallazgos();
            desbloquear_elemento('body');
        },

        mover_pagina_hallazgos: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual_hallazgos = _p;
            await this.filtrar_hallazgos(this.fecha_inicial, this.fecha_final);
            desbloquear_elemento('body');
        },

        grafica_de_area: async function()
        {
            if(this.busqueda)
            {
                this.chart_grafica_de_area.destroy();
            }

            let response_1 = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/variables/`);
            this.info_variables = response_1.data.data.data || [];
            this.info_variables_caracteristicas = response_1.data.data.caracteristicas || [];

            if (this.info_variables.length > 0 && this.info_variables_caracteristicas.length > 0)
            {
                let found = false;
                this.info_variables.forEach(variable =>
                {
                    let valor = JSON.parse(variable.VALOR);
                    valor.forEach(item =>
                    {
                        if(item.TIPO_DE_GRAFICA == "area")
                        {
                            let caracteristica_obj = this.info_variables_caracteristicas.find(carac => carac.ID == item.ID_CARACTERISTICA);

                            if(caracteristica_obj)
                            {
                                this.grafica_de_area_caracteristica = caracteristica_obj.CARACTERISTICA;
                                found = true;
                            }
                            else
                            {
                                this.grafica_de_area_caracteristica = this.caracteristicas_completas[0];
                                found = true;
                            }
                        }
                    });
                });

                if(!found)
                {
                    this.grafica_de_area_caracteristica = this.caracteristicas_completas[0];
                }
            }
            else
            {
                this.grafica_de_area_caracteristica = this.caracteristicas_completas[0];
            }

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/grafica_de_area/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&caracteristica=${this.grafica_de_area_caracteristica}`);
            this.datos_grafica_de_area = response.data.data.data || [];

            const series_data = {};
            const conjunto_fechas = new Set();

            this.datos_grafica_de_area.forEach(item => {
                const fuente = item[this.grafica_de_area_caracteristica];
                const fecha = item.FECHA_MOVIMIENTO.split(" ")[0];
                const ventas = parseInt(item.NUMERO_VENTAS);

                if(!series_data[fuente])
                {
                    series_data[fuente] = {};
                }

                series_data[fuente][fecha] = ventas;
                conjunto_fechas.add(fecha);
            });

            const fechas = Array.from(conjunto_fechas).sort();

            const series = Object.keys(series_data).map(fuente =>
            {
                const data = fechas.map(fecha => series_data[fuente][fecha] || 0);
                return { name: fuente, data: data };
            });

            const apexChart = "#area_chart_1";

            var options = {
                series: series,
                chart: {
                    height: 350,
                    type: 'area'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                xaxis: {
                    type: 'datetime',
                    categories: fechas
                },
                tooltip: {
                    x: {
                        format: 'yy/MM/dd'
                    },
                },
                colors: ["#6993ff", "#1bc5bd", "#fda700", "#f64e60", "#8950fc", "#00c9a7", "#ff7e68", "#5f7cff", "#17b3b0", "#e59600", "#e14655", "#7844e3", "#00af95", "#e76655", "#758fff", "#2cd4c6", "#ffba00", "#ff697b", "#9b61ff", "#00bfa0", "#ff8a75",]
            };
            this.chart_grafica_de_area = new ApexCharts(document.querySelector(apexChart), options);
            this.chart_grafica_de_area.render();
        },

        grafica_de_pastel: async function ()
        {
            if(this.busqueda)
            {
                this.chart_grafica_de_pastel.destroy();
            }

            let response_1 = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/variables/`);
            this.info_variables = response_1.data.data.data || [];
            this.info_variables_caracteristicas = response_1.data.data.caracteristicas || [];

            if(this.info_variables.length > 0 && this.info_variables_caracteristicas.length > 0)
            {
                let found = false;
                this.info_variables.forEach(variable =>
                {
                    let valor = JSON.parse(variable.VALOR);
                    valor.forEach(item => {
                        if(item.TIPO_DE_GRAFICA == "pastel")
                        {
                            let caracteristica_obj = this.info_variables_caracteristicas.find(carac => carac.ID == item.ID_CARACTERISTICA);
                            if(caracteristica_obj)
                            {
                                this.grafica_de_pastel_caracteristica = caracteristica_obj.CARACTERISTICA;
                                found = true;
                            }
                            else
                            {
                                this.grafica_de_pastel_caracteristica = this.caracteristicas_completas[this.caracteristicas_completas.length - 1];
                                found = true;
                            }
                        }
                    });
                });
                if(!found)
                {
                    this.grafica_de_pastel_caracteristica = this.caracteristicas_completas[this.caracteristicas_completas.length - 1];
                }
            }
            else
            {
                this.grafica_de_pastel_caracteristica = this.caracteristicas_completas[this.caracteristicas_completas.length - 1];
            }

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ventas_externas/estadisticas/grafica_de_pastel/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&caracteristica=${this.grafica_de_pastel_caracteristica}`);
            this.datos_grafica_de_pastel = response.data.data.data || [];

            const apexChart = "#pie_chart_1";
            const labels = this.datos_grafica_de_pastel.map(item => item[this.grafica_de_pastel_caracteristica]);
            const series = this.datos_grafica_de_pastel.map(item => parseInt(item.NUMERO_VENTAS));
            var options = {
                series: series,
                chart: {
                    width: 380,
                    type: 'pie',
                },
                labels: labels,
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }],
                colors: ["#6993ff", "#1bc5bd", "#fda700", "#f64e60", "#8950fc", "#00c9a7", "#ff7e68", "#5f7cff", "#17b3b0", "#e59600", "#e14655", "#7844e3", "#00af95", "#e76655", "#758fff", "#2cd4c6", "#ffba00", "#ff697b", "#9b61ff", "#00bfa0", "#ff8a75",]
            };
            this.chart_grafica_de_pastel = new ApexCharts(document.querySelector(apexChart), options);
            this.chart_grafica_de_pastel.render();
        },
    },
});
