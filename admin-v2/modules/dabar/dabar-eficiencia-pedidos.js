// Configura los encabezados por defecto de Axios con token y sesión globales
axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
// Instancia de Vue para el módulo de eficiencia de envíos

var appEficiencia = new Vue(
{
    el: '#vue-app-eficiencia',
    data:
    {
        anio: new Date().getFullYear(), // Año actual
        total_eficiente: 0, // Total anual de envíos eficientes
        total_deficiente: 0, // Total anual de envíos deficientes
        datos_mensuales: {}, // Datos mensuales por tipo de eficiencia
        chart: null, // Referencia al gráfico de ApexCharts
        mostrar_resumen_total_anual: true, // Bandera para mostrar/ocultar resumen anual
        resumen_mensual_filtrado:
        { // Datos del mes filtrado
            mes_1: '',
            total_1: 0
        },
        eficiencia_mes_1: {} // Totales por tipo del mes filtrado
    },

    mounted()
    {
        // Al cargar, obtener los datos de eficiencia anual
        this.obtener_datos_eficiencia();
        // Inicializa el datepicker para seleccionar mes y año
        $('#kt_fecha_inicio_picker_eficiencia').datepicker(
        {
            format: "mm/yyyy",
            startView: "months",
            minViewMode: "months",
            language: "es",
            autoclose: true,
            clearBtn: true,
            todayHighlight: true
        }).on('changeDate', (e) =>
        {
            document.getElementById("fecha_inicio_eficiencia").value = e.format('mm/yyyy');
        });
    },

    methods:
    {
        // Convierte una cadena 'YYYY-MM' a 'nombre del mes de YYYY'
        formatear_mes(mes)
        {
            const [anio, mes_num] = mes.split("-");
            const meses = ["enero", "febrero", "marzo", "abril", "mayo", "junio",
                "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
            ];
            return `${meses[parseInt(mes_num, 10) - 1]} de ${anio}`;
        },
        // Obtiene los datos de eficiencia anuales desde la API
        obtener_datos_eficiencia()
        {
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_eficiencia_envios/`, { params: { anio: this.anio } }).then(res =>
            {
                if(res.data.response === "success")
                {
                    this.datos_mensuales = res.data.data.grafica;
                    this.total_eficiente = res.data.data.totales.Eficiente || 0;
                    this.total_deficiente = res.data.data.totales.Deficiente || 0;
                    this.actualizar_grafica_anual();
                }
            }).catch(error =>
            {
                console.error("Error al obtener datos anuales:", error);
            });
        },
        // Filtra la gráfica y los datos por mes (fecha seleccionada)
        filtrar_por_fechas()
        {
            const fecha_inicio = document.getElementById("fecha_inicio_eficiencia").value;
            // Si no hay fecha, mostrar resumen anual
            if(!fecha_inicio)
            {
                toastr.info("Se restauró la vista anual.");
                this.mostrar_resumen_total_anual = true;
                this.obtener_datos_eficiencia();
                return;
            }
            const mes = fecha_inicio.split("/").reverse().join("-");
            this.mostrar_resumen_total_anual = false;
            this.resumen_mensual_filtrado.mes_1 = this.formatear_mes(mes);
            // Store month number separately for matching in chart update
            this.resumen_mensual_filtrado.mes_num = parseInt(fecha_inicio.split("/")[0], 10) - 1;
            // Llama a la API para obtener los datos filtrados por mes y año
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/totales_por_mes_y_eficiencia/`, { params: { mes: this.resumen_mensual_filtrado.mes_num + 1, anio: this.anio } }).then(res =>
            {
                if(res.data.response === "success")
                {
                    // Parse the array response to extract Eficiente and Deficiente counts
                    const dataArray = res.data.data;
                    let totales = {
                        Eficiente: 0,
                        Deficiente: 0
                    };
                    if(Array.isArray(dataArray) && dataArray.length > 0)
                    {
                        totales = dataArray[0];
                    }
                    this.eficiencia_mes_1 = totales;
                    this.resumen_mensual_filtrado.total_1 =
                        (totales.Eficiente || 0) + (totales.Deficiente || 0);
                    // Actualiza la gráfica con los datos filtrados
                    this.actualizar_grafica_anual(totales);
                }
                else
                {
                    // Si no hay datos válidos, vuelve a cargar la vista anual
                    this.actualizar_grafica_anual();
                }
            }).catch(error =>
            {
                console.error("Error al obtener datos por mes:", error);
                this.actualizar_grafica_anual();
            });
        },
        // Genera o actualiza la gráfica de barras con datos anuales o filtrados
        actualizar_grafica_anual(datosFiltrados)
        {
            const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ];
            let eficienteData, deficienteData;
            if(datosFiltrados)
            {
                // Si hay datos filtrados, prepara los arreglos con 0s y coloca el valor en el mes correspondiente
                eficienteData = meses.map(mes => 0);
                deficienteData = meses.map(mes => 0);
                // Use stored month number for index
                const mesIndex = this.resumen_mensual_filtrado.mes_num;
                if(mesIndex !== undefined && mesIndex >= 0 && mesIndex < meses.length)
                {
                    eficienteData[mesIndex] = datosFiltrados.Eficiente || 0;
                    deficienteData[mesIndex] = datosFiltrados.Deficiente || 0;
                }
                else
                {
                    // Si no encuentra el mes, pone los datos en la primera posición
                    eficienteData[0] = datosFiltrados.Eficiente || 0;
                    deficienteData[0] = datosFiltrados.Deficiente || 0;
                }
            }
            else
            {
                // Si no hay filtro, usar los datos anuales
                eficienteData = meses.map(mes => this.datos_mensuales[mes]?.Eficiente || 0);
                deficienteData = meses.map(mes => this.datos_mensuales[mes]?.Deficiente || 0);
            }
            // Configuración de la gráfica
            const series = [
            {
                name: 'Eficiente',
                data: eficienteData
            },
            {
                name: 'Deficiente',
                data: deficienteData
            }];
            const maxVal = Math.max(...series[0].data, ...series[1].data);
            const step = 1;
            const maxY = Math.ceil(maxVal / step) * step + step;
            const options = {
                chart:
                {
                    type: 'bar',
                    height: 450,
                    stacked: false,
                    toolbar:
                    {
                        show: true
                    }
                },
                series,
                plotOptions:
                {
                    bar:
                    {
                        horizontal: false,
                        columnWidth: '50%',
                        endingShape: 'rounded'
                    }
                },

                dataLabels:
                {
                    enabled: true,
                    formatter: val => val > 0 ? val : '',
                    offsetY: -20,
                    style:
                    {
                        fontSize: '12px',
                        colors: ["#333"]
                    }
                },
                stroke:
                {
                    show: true,
                    width: 1,
                    colors: ['#fff']
                },
                xaxis:
                {
                    categories: meses,
                    labels:
                    {
                        style:
                        {
                            fontSize: '12px'
                        }
                    },
                    axisBorder:
                    {
                        show: true
                    },
                    axisTicks:
                    {
                        show: true
                    }
                },
                yaxis:
                {
                    title:
                    {
                        text: 'Número de pedidos'
                    },
                    min: 0,
                    max: maxY,
                    tickAmount: Math.round(maxY / step),
                    labels:
                    {
                        formatter: val => Number.isInteger(val) ? val.toFixed(0) : val.toFixed(1)
                    }
                },
                fill:
                {
                    opacity: 1
                },
                colors: ['#28a745', '#dc3545'],
                legend:
                {
                    show: false
                },
                tooltip:
                {
                    y:
                    {
                        formatter: val => `${val} pedidos`
                    }
                },
                grid:
                {
                    row:
                    {
                        colors: ['#f3f3f3', 'transparent'],
                        opacity: 0.5
                    }
                }
            };
            // Actualiza o crea la gráfica
            if(this.chart)
            {
                this.chart.updateOptions(options);
            }
            else
            {
                this.chart = new ApexCharts(document.querySelector("#grafica_eficiencia_envios"), options);
                this.chart.render();
            }
        }
    }
});
