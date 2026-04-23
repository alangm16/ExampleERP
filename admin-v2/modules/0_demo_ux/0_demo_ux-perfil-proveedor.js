axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        inventario: [
            {
                NOMBRE: "Biografías de los objetos científicos",
                SKU: "9786079209216",
                ALMACEN: "Almacén central",
                EXISTENCIAS: "194",
                PRECIO: "$305.00",
                COSTO: "$202.25"
            },
            {
                NOMBRE: "Biografías de los objetos científicos",
                SKU: "9786079209216",
                ALMACEN: "Feria de Guanajuato",
                EXISTENCIAS: "39",
                PRECIO: "$290.00",
                COSTO: "$202.25"
            },
            {
                NOMBRE: "Decidir sobre el propio cuerpo",
                SKU: "9786072805682",
                ALMACEN: "Almacén central",
                EXISTENCIAS: "149",
                PRECIO: "$290.00",
                COSTO: "$189.25"
            },
            {
                NOMBRE: "Tratado breve de concupiscencias y prodigios",
                SKU: "9786079209605",
                ALMACEN: "Almacén central",
                EXISTENCIAS: "349",
                PRECIO: "$230.00",
                COSTO: "$172"
            },
            {
                NOMBRE: "Huerísticas del cuerpo",
                SKU: "9786072805712",
                ALMACEN: "Almacén central",
                EXISTENCIAS: "90",
                PRECIO: "$200.00",
                COSTO: "$120"
            },
            {
                NOMBRE: "Huerísticas del cuerpo",
                SKU: "9786072805712",
                ALMACEN: "Feria de Guanajuato",
                EXISTENCIAS: "90",
                PRECIO: "$200.00",
                COSTO: "$120"
            },
            
        ]
    },
    mounted: function(){
        $("#moduloName").html("Compras");

        $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link bg-secondary bg-gradient"><span class="menu-text">Proveedores</span><i class="menu-arrow"></i></a></li>');
        $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link"><span class="menu-text">Órdenes de compra</span><i class="menu-arrow"></i></a></li>');
        $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link"><span class="menu-text">Historial de compras</span><i class="menu-arrow"></i></a></li>');
        $("#kt_body").addClass("kt-primary--minimize aside-minimize"); // minimiza la barra izquierda

        this.grafica_ventas_tiempo();
        this.grafica_colocados();
        this.grafica_librerias_mas_ventas();
        this.grafica_libros_mas_ventas();
    },
    methods: {
        grafica_ventas_tiempo: function () {
            const apexChart = "#grafica_ventas_tiempo";
            var options = {
                series: [{
                    name: "Ventas unidad",
                    data: [100, 410, 350, 510, 490, 620, 690, 910]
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
                    text: 'Ventas unidad por mes'
                },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },
                xaxis: {
                    categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago'],
                },
                colors: ["#1BC5BD"]
            };
    
            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },
        grafica_colocados: function () {
            const apexChart = "#grafica_colocados";
            var options = {
                series: [82],
                chart: {
                    height: 350,
                    type: 'radialBar',
                },
                plotOptions: {
                    radialBar: {
                        dataLabels: {
                            name: {
                                fontSize: '22px',
                            },
                            value: {
                                fontSize: '16px',
                            },
                            total: {
                                show: true,
                                label: 'Libros colocados',
                                formatter: function (w) {
                                    // By default this function returns the average of all series. The below is just an example to show the use of custom formatter function
                                    return "82%"
                                }
                            }
                        }
                    }
                },
                title: {
                    text: 'Porcentaje de libros colocados'
                },
                labels: ['Libros colocados'],
                colors: [ "#1BC5BD"]
            };
    
            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },
        grafica_librerias_mas_ventas: function () {
            const apexChart = "#grafica_librerias_mas_ventas";
            var options = {
                series: [{
                data: [540, 470, 448, 412, 320]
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
                text: 'Librerías con más ventas'
              },
              xaxis: {
                categories: ['El Péndulo', 'Librería Rosario Castellanos', 'Casa Bosques', 'La Ventana Librería Café:', 'El Desastre'
                ],
              }
            };

            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },
        grafica_libros_mas_ventas: function () {
            const apexChart = "#grafica_libros_mas_ventas";
            var options = {
                series: [{
                data: [138, 120, 110, 69, 58, 54, 47,  44, 43, 40]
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
                text: 'Libros más vendidos'
              },
              xaxis: {
                categories: ['Música y coexistencia', 'Al atardecer', 'A-L-X', 'Huerísticas del cuerpo', 'Los fantasmas de mi ciudad', 'Impresencia', 'Mingus & Mingus',
                  'Cucaracha', 'Tamangur', 'Color de hormiga'
                ],
              }
            };
    
            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },

    },
});