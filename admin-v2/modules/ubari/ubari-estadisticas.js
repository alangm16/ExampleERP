axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        
    },
    mounted:function() {
        // Shared Colors Definition
        const primary = '#6993FF';
        const success = '#1BC5BD';
        const info = '#8950FC';
        const warning = '#FFA800';
        const danger = '#F64E60';
        this.obtener_cantidad_lotes_by_estatus();
        this.obtener_ingresos_esperados_reales();
    },
    methods: {
        obtener_cantidad_lotes_by_estatus:function() {
            axios
                .get( GLOBAL_APISERVER + "/private/ubari/lotes/count/bystatus/")
                .then(response => {
                    if(response.data.response === "error") return;
                        let lotes = response.data.data;
                        let { cantidad : disponibles } =  lotes.find(lote => lote.estatus === "disponible");
                        let { cantidad : vendidos } =  lotes.find(lote => lote.estatus === "vendido");
                        let { cantidad : reservados } =  lotes.find(lote => lote.estatus === "reservado");
                        
                        const apexChart = "#chart_lotes";
                        let options = {
                            series: [disponibles, reservados, vendidos],
                            chart: {
                                type: 'pie',
                                width: 420,
                            },
                            labels: ['Disponibles', 'Reservados', 'Vendidos'],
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
                            colors: [success, warning, danger]
                        };
                        let chart = new ApexCharts(document.querySelector(apexChart), options);
                        chart.render();
                })
                .catch(error => {
                    console.log(error)
                })
        },
        obtener_ingresos_esperados_reales: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/ubari/pagos/sum/bymonth/" )
                .then(response => {
                    if(response.data.response === "error") return;
                    let ingresos_esperados = response.data.data.ingresos_esperados;
                    let ingresos_reales = response.data.data.ingresos_reales;
                    const apexChart = "#chart_pagos";
                    let options = {
                        series: [{
                            name: 'Esperados',
                            data: ingresos_esperados
                        }, {
                            name: 'Reales',
                            data: ingresos_reales
                        }],
                        chart: {
                            type: 'area',
                            height: 350,
                            toolbar: {
                                export: {
                                    csv: {
                                        filename: "Ingresos"
                                    },
                                    svg: {
                                        filename: "Ingresos",
                                    },
                                    png: {
                                        filename: "Ingresos",
                                    }
                                },
                            },
                            events: {
                                mounted: function(chartContext, config) {
                                    $(".exportSVG").text("Descargar SVG");
                                    $(".exportPNG").text("Descargar PNG"); 
                                    $(".exportCSV").text("Descargar CSV"); 
                                }
                            }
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
                            curve: 'smooth'
                        },
                        xaxis: {
                            categories: ['Ene','Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct','Nov','Dic'],
                        },
                        yaxis: {
                            title: {
                                text: '$ (pesos)'
                            }
                        },
                        fill: {
                            opacity: 1
                        },
                        tooltip: {
                            y: {
                                formatter: function (val) {
                                    return "$ " + KTUtil.numberString(val.toFixed(2)) + " pesos MXN"
                                }
                            }
                        },
                        colors: [success, primary]
                    };

                    let chart = new ApexCharts(document.querySelector(apexChart), options);
                    chart.render();
                })
                .catch(error => {
                    console.log(error);
                });
        }
    },
});