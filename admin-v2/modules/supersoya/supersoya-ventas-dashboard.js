axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        current_year: moment().format('YYYY'),
        last_year: moment().subtract(1, 'years').format('YYYY'),
        MARGEN: {},
        totales: {},
        top_productos: 25,
        loanding: true,
        TOTAL_YESTERDAY: ""
    },
    mounted: async function() {
        KTApp.blockPage({
            overlayColor: '#000000',
            state: 'primary',
            message: 'Procesando...'
        });
        await this.obtener_dashboard();
        KTApp.unblockPage();
        this.loanding = false;
        this.cambiarNombreTitulo();
    },
    methods: {
        obtener_dashboard: async function (params) {
            try {
                let params = {
                    top: this.top_productos
                };
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/ventas/estadisticas/`, { params });
                console.log(response);
                let {
                    INGRESOS_TOTALES: ingresos_totales = {},
                    COSTOS_TOTALES: costos_totales = {},
                    GANANCIAS_TOTALES: ganancias_totales = {},
                    MARGEN: MARGEN = {},
                    VENTAS_POR_MES: ventas_por_mes = [],
                    PRODUCTOS_MAS_VENDIDOS: productos_mas_vendidos = [],
                    VENTAS_POR_SUCURSAL: ventas_por_sucursal = [],
                    TOTALES: totales = {}
                } = response.data.data;
                this.MARGEN = MARGEN;
                this.totales = totales;
                
                this.TOTAL_YESTERDAY = Number(response.data.data.TOTAL_TODAY.TOTAL);
                this.TOTAL_YESTERDAY = this.TOTAL_YESTERDAY.toFixed(2);
                await this.generar_grafica_ingresos_totales(ingresos_totales);
                await this.generar_grafica_costos_totales(costos_totales);
                await this.generar_grafica_ganancias_totales(ganancias_totales);
                await this.generar_grafica_ventas_por_mes(ventas_por_mes);
                await this.generar_grafica_productos_mas_vendidos(productos_mas_vendidos);
                await this.generar_grafica_ventas_por_tienda(ventas_por_sucursal);
            } catch (error) {
                console.log(error);
            }
        },
        generar_grafica_ingresos_totales: async function (ingresos_totales) {
            let th = this;
            let ingresos = [...ingresos_totales.HISTORICO.map(e => e.INGRESO)];
            let fechas = [...ingresos_totales.HISTORICO.map(e => e.FECHA)];
            let apexChart = "#ingresos_totales";
            var options = {
                chart: {
                    id: 'sparkline1',
                    group: 'sparklines',
                    type: 'area',
                    height: 160,
                    sparkline: {
                        enabled: true
                    },
                },
                stroke: {
                    curve: 'straight'
                },
                fill: {
                    opacity: 1,
                },
                series: [{
                    name: 'Ingresos',
                    data: ingresos
                }],
                labels: fechas,
                yaxis: {
                    min: 0,
                    labels: {
                        formatter: function (value) {
                            return th.number_to_currency(value);
                        }
                    }
                },
                xaxis: {
                    type: 'date',
                    labels: {
                        formatter: function (value, timestamp) {
                            return moment(value).format('MMMM, YYYY')
                        }, 
                    }
                },
                colors: ['#b5d8ef'],
                title: {
                    text: `$${ingresos_totales.INGRESOS}`,
                    offsetX: 30,
                    style: {
                        fontSize: '24px',
                        cssClass: 'apexcharts-yaxis-title'
                    }
                },
                subtitle: {
                    text: `Ingresos Totales ${th.current_year}`,
                    offsetX: 30,
                    style: {
                        fontSize: '14px',
                        cssClass: 'apexcharts-yaxis-title'
                    }
                }
            }
            var chart = new ApexCharts(document.querySelector(apexChart), options);
            await chart.render(); 
        },
        generar_grafica_costos_totales: async function (costos_totales) {
            let th = this;
            let costos = [...costos_totales.HISTORICO.map(e => e.COSTO)];
            let fechas = [...costos_totales.HISTORICO.map(e => e.FECHA)];
            let apexChart = "#costos_totales";
            var options = {
                chart: {
                    id: 'costos_totales',
                    group: 'costos_totales',
                    type: 'area',
                    height: 160,
                    sparkline: {
                        enabled: true
                    },
                },
                stroke: {
                    curve: 'straight'
                },
                fill: {
                    opacity: 1,
                },
                series: [{
                    name: 'Costos',
                    data: costos
                }],
                labels: fechas,
                yaxis: {
                    min: 0,
                    labels: {
                        formatter: function (value) {
                            return th.number_to_currency(value);
                        }
                    }
                },
                xaxis: {
                    type: 'date',
                    labels: {
                        formatter: function (value, timestamp) {
                            return moment(value).format('MMMM, YYYY')
                        }, 
                    }
                },
                colors: ['#b5d8ef'],
                title: {
                    text: `$${costos_totales.COSTOS}`,
                    offsetX: 30,
                    style: {
                        fontSize: '24px',
                        cssClass: 'apexcharts-yaxis-title'
                    }
                },
                subtitle: {
                    text: `Costos ${th.current_year}`,
                    offsetX: 30,
                    style: {
                        fontSize: '14px',
                        cssClass: 'apexcharts-yaxis-title'
                    }
                }
            }
            var chart2 = new ApexCharts(document.querySelector(apexChart), options);
            await chart2.render(); 
        },
        generar_grafica_ganancias_totales: async function (ganancias_totales) {
            let th = this;
            let costos = [...ganancias_totales.HISTORICO.map(e => e.GANANCIA)];
            let fechas = [...ganancias_totales.HISTORICO.map(e => e.FECHA)];
            let apexChart = "#ganancias_totales";
            var options = {
                chart: {
                    id: 'ganancias_totales',
                    group: 'ganancias_totales',
                    type: 'area',
                    height: 160,
                    sparkline: {
                        enabled: true
                    },
                },
                stroke: {
                    curve: 'straight'
                },
                fill: {
                    opacity: 1,
                },
                series: [{
                    name: 'Utilidades',
                    data: costos
                }],
                labels: fechas,
                yaxis: {
                    min: 0,
                    labels: {
                        formatter: function (value) {
                            return th.number_to_currency(value);
                        }
                    }
                },
                xaxis: {
                    type: 'date',
                    labels: {
                        formatter: function (value, timestamp) {
                            return moment(value).format('MMMM, YYYY')
                        }, 
                    }
                },
                colors: ['#b5d8ef'],
                title: {
                    text: `$${ganancias_totales.GANANCIAS}`,
                    offsetX: 30,
                    style: {
                        fontSize: '24px',
                        cssClass: 'apexcharts-yaxis-title'
                    }
                },
                subtitle: {
                    text: `Utilidades ${th.current_year}`,
                    offsetX: 30,
                    style: {
                        fontSize: '14px',
                        cssClass: 'apexcharts-yaxis-title'
                    }
                }
            }
            var chart2 = new ApexCharts(document.querySelector(apexChart), options);
            await chart2.render(); 
        },
        generar_grafica_ventas_por_mes: async function (ventas_por_mes) {
            let th = this;
            let meses = [...ventas_por_mes.map(e => e.NOMBRE_MES)];
            let venta_actual = [...ventas_por_mes.map(e => e.VENTA_ACTUAL)];
            let venta_pasada = [...ventas_por_mes.map(e => e.VENTA_PASADA)];
            const apexChart = "#ventas_por_mes";
            var options = {
                series: [{
                    name: th.current_year,
                    data: [...venta_actual]
                }, {
                    name: th.last_year,
                    data: [...venta_pasada]
                }],
                chart: {
                    type: 'bar',
                    height: 350
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: [... meses],
                },
                yaxis: {
                    title: {
                        text: '$ (pesos)'
                    },
                    labels: {
                        show: true,
                        formatter: function (val) {
                          return th.number_to_currency(val);
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return th.number_to_currency(val);
                        }
                    }
                },
                colors: [primary, success, warning]
            };

            var chart = new ApexCharts(document.querySelector(apexChart), options);
            await chart.render();
        },
        generar_grafica_productos_mas_vendidos: async function name(productos_mas_vendidos) {
            let th = this;
            let productos = [...productos_mas_vendidos.map(e => e.PRODUCTO)];
            let ventas = [...productos_mas_vendidos.map(e => e.VENTA)];
            const apexChart = "#productos_mas_vendidos";
            var options = {
                series: [{
                    name: "Productos",
                    data: [...ventas]
                }],
                chart: {
                    height: 350,
                    type: 'line',
                    zoom: {
                        enabled: false
                    }
                },
                labels: {
                    rotate: 0
                },
                dataLabels: { 	
                    enabled: false
                },
                stroke: {
                    curve: 'straight'
                },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },
                xaxis: {
                    categories: [...productos],
                },
                yaxis: {
                    labels: {
                      show: true,
                      formatter: function (val) {
                        return th.number_to_currency(val);
                      }
                    }
                },
                colors: [primary]
            };

            var chart = new ApexCharts(document.querySelector(apexChart), options);
            await chart.render();
        },
        generar_grafica_ventas_por_tienda: async function (ventas_por_sucursal) {
            let th = this;
            let colors = [...ventas_por_sucursal.map(e => e.TIPO_TIENDA_COLOR)];
            let sucursales = [...ventas_por_sucursal.map(e => e.NOMBRE_TIENDA)];
            let venta_tienda = [...ventas_por_sucursal.map(e => e.VENTA_TIENDA)];
            console.log(venta_tienda);
            const apexChart = '#ventas_por_sucursal';
            var options = {
                series: [{
                    name: 'Ventas',
                    data: [...venta_tienda]
                }],
                chart: {
                    height: 350,
                    type: 'bar',
                    events: {
                        click: function(chart, w, e) {
                            // console.log(chart, w, e)
                        }
                    }
                },
                colors: colors,
                plotOptions: {
                    bar: {
                        columnWidth: '45%',
                        distributed: true,
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false
                },
                xaxis: {
                    categories: [...sucursales],
                    labels: {
                        style: {
                            colors: colors,
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    axisTicks: {
                      show: true,
                    },
                    labels: {
                      show: true,
                      formatter: function (val) {
                        return th.number_to_currency(val);
                      }
                    }
                },
            };
            var chart = new ApexCharts(document.querySelector(apexChart), options);
            await chart.render();
        },
        number_to_currency: function (number) {
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN',
              });
            return formatter.format(number);
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});
