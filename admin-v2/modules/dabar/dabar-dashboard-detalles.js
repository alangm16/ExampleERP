// =================== ESTABLECER HEADERS GLOBALES ===================
axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
// =================== VUE: appSearch ===================

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: 0
    },
    methods:
    {
        ejecutar_busqueda: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio();
            app.get_total_resultados();
            app.filtrar_clientes();
            desbloquear_elemento('body');
        },

        detectar_borrado: function()
        {
            if(this.busqueda.trim() === "")
            {
                this.ejecutar_busqueda();
            }
        },

        formatear_mes: function(mes)
        {
            const [anio, mes_num] = mes.split("-");
            const meses = [
                "enero", "febrero", "marzo", "abril", "mayo", "junio",
                "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
            ];
            return `${meses[parseInt(mes_num) - 1]} de ${anio}`;
        },

        filtrar_por_fechas: function()
        {
            const fecha_inicio = document.getElementById("fecha_inicio").value;
            const fecha_fin = document.getElementById("fecha_fin").value;
            if(!fecha_inicio || !fecha_fin)
            {
                toastr.info("Se restauró la vista anual.");
                app.mostrar_resumen_total_anual = true;
                app.grafica_status_mensual();
                return;
            }
            const mes_1 = fecha_inicio.split("/").reverse().join("-");
            const mes_2 = fecha_fin.split("/").reverse().join("-");
            app.mostrar_resumen_total_anual = false;
            app.resumen_mensual_filtrado = {
                mes_1: this.formatear_mes(mes_1),
                total_1: 0,
                mes_2: this.formatear_mes(mes_2),
                total_2: 0
            };
            const todos_los_status = [
                "Cotizacion", "Enviado", "Pedido",
                "Surtido", "Facturado", "Devolucion",
                "CANCELADO_PEDIDO", "CANCELADO_FACTURACION"
            ];
            // Consulta 1: Total general del primer mes
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_total_por_mes/`, { params: { mes: mes_1 } })
                .then(res =>
                {
                    if(res.data.response === "success")
                    {
                        app.resumen_mensual_filtrado.total_1 = res.data.total;
                    }
                });
            // Consulta 2: Total general del segundo mes
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_total_por_mes/`, { params: { mes: mes_2 } })
                .then(res =>
                {
                    if(res.data.response === "success")
                    {
                        app.resumen_mensual_filtrado.total_2 = res.data.total;
                    }
                });
            // Consulta 3: Totales por status primer mes
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_totales_por_status_mes/`, { params: { mes: mes_1 } })
                .then(res =>
                {
                    if(res.data.response === "success")
                    {
                        app.status_mes_1 = {};
                        todos_los_status.forEach(status =>
                        {
                            app.status_mes_1[status] = 0;
                        });
                        res.data.data.forEach(item =>
                        {
                            app.status_mes_1[item.STATUS] = item.total;
                        });
                        app.actualizar_grafica_comparativa();
                    }
                });
            // Consulta 4: Totales por status segundo mes
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_totales_por_status_mes/`, { params: { mes: mes_2 } })
                .then(res =>
                {
                    if(res.data.response === "success")
                    {
                        app.status_mes_2 = {};
                        todos_los_status.forEach(status =>
                        {
                            app.status_mes_2[status] = 0;
                        });
                        res.data.data.forEach(item =>
                        {
                            app.status_mes_2[item.STATUS] = item.total;
                        });
                        app.actualizar_grafica_comparativa();
                    }
                });
        }
    }
});
// =================== VUE: app ===================

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        mostrar_resumen_total_anual: true,
        resumen_mensual_filtrado:
        {
            mes_1: '',
            total_1: 0,
            mes_2: '',
            total_2: 0
        },

        pedidos: [],
        total_de_resultados: 0,
        pagina_actual: 1,
        paginas_totales: 1,
        limite_pedidos_por_status: 6,
        limite_total: 18,
        total_anual: 0,
        totales_por_status: {},
        colores_hex:
        {
            "Cotizacion": "#fcbf49",
            "Enviado": "#28a745",
            "Pedido": "#a64bf4",
            "Surtido": "#1d4ed8",
            "Facturado": "#6c757d",
            "Devolucion": "#ec4899",
            "CANCELADO_PEDIDO": "#e63946",
            "CANCELADO_FACTURACION": "#ff6f91"
        },
        mostrar_todos_status: true,
        anio_actual: new Date().getFullYear(),
        status_mes_1: {},
        status_mes_2: {},
        total_pendiente: 0,
        total_procesado: 0,
        total_enviado: 0,
        total_cerrada: 0,
        total_surtido: 0,
        total_factura: 0,
        total_devolucion: 0,
        total_cancelado_pedido: 0,
        total_cancelado_factura: 0,
        grafica_view: 'cotizaciones',
        // Tasas calculadas
        tasa_conversion_cotizacion_pedido: 0,
        tasa_cancelacion_pedido: 0,
        tasa_conversion_pedido_facturado: 0,
        tasa_cancelacion_facturacion: 0,
        tasa_devolucion_facturacion: 0
    },

    mounted: function()
    {
        this.ajustar_limites_por_resolucion();
        window.addEventListener('resize', this.ajustar_limites_por_resolucion);
        this.get_all_pedidos();
        this.obtener_pedidos_surtidos();
        this.obtener_total_anual();
        this.obtener_totales_por_status();
        this.grafica_status_mensual();
        $('#kt_fecha_inicio_picker, #kt_fecha_fin_picker').datepicker(
        {
            format: "mm/yyyy",
            startView: "months",
            minViewMode: "months",
            language: "es",
            autoclose: true,
            clearBtn: true,
            todayHighlight: true
        });
    },

    methods:
    {
        ajustar_limites_por_resolucion: function()
        {
            const grande = window.innerWidth > 1280;
            this.limite_pedidos_por_status = grande ? 3 : 2;
            this.limite_total = grande ? 12 : 8;
        },

        obtener_pedidos_surtidos: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_pedidos_surtidos/`);
        },

        obtener_total_anual: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_total_actual/`)
                .then(res =>
                {
                    if(res.data.response === "success")
                    {
                        this.total_anual = res.data.total;
                    }
                });
        },

        obtener_totales_por_status: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_totales_por_status_anual/`)
                .then(res =>
                {
                    if(res.data.response === "success")
                    {
                        this.totales_por_status = res.data.data.reduce((acc, curr) =>
                        {
                            acc[curr.STATUS] = curr.total;
                            return acc;
                        },
                        {});
                        this.total_pendiente = this.totales_por_status["Cotizacion"] || 0;
                        this.total_enviado = this.totales_por_status["Enviado"] || 0;
                        this.total_cerrada = this.totales_por_status["Pedido"] || 0;
                        this.total_surtido = this.totales_por_status["Surtido"] || 0;
                        this.total_factura = this.totales_por_status["Facturado"] || 0;
                        this.total_devolucion = this.totales_por_status["Devolucion"] || 0;
                        this.total_cancelado_pedido = this.totales_por_status["CANCELADO_PEDIDO"] || 0;
                        this.total_cancelado_factura = this.totales_por_status["CANCELADO_FACTURACION"] || 0;
                        // Calcular tasas después de obtener los datos
                        this.calcular_tasas();
                    }
                });
        },

        calcular_tasas: function()
        {
            const cotizaciones = Number(this.total_pendiente);
            const pedidos = Number(this.total_cerrada);
            const pedidos_cancelados = this.total_cancelado_pedido;
            const facturados = this.total_factura;
            const devoluciones = this.total_devolucion;
            const facturas_canceladas = this.total_cancelado_factura;
            const suma = (cotizaciones + pedidos);
            // Tasa de Conversión Cotización → Pedido
            this.tasa_conversion_cotizacion_pedido = (cotizaciones > 0) ? (pedidos / suma ) * 100 : 0;
            // Tasa de Cancelación de Pedidos
            const total_pedidos_iniciados = pedidos + pedidos_cancelados;
            this.tasa_cancelacion_pedido = (total_pedidos_iniciados > 0) ?
                (pedidos_cancelados / total_pedidos_iniciados) * 100 : 0;
            // Tasa de Conversión Pedido → Facturado
            this.tasa_conversion_pedido_facturado = (pedidos > 0) ? (facturados / pedidos) * 100 : 0;
            // Tasa de Cancelación de Facturación
            const total_facturas_iniciadas = facturados + facturas_canceladas;
            this.tasa_cancelacion_facturacion = (total_facturas_iniciadas > 0) ?
                (facturas_canceladas / total_facturas_iniciadas) * 100 : 0;
            // Tasa de Devolución (sobre facturas exitosas)
            this.tasa_devolucion_facturacion = (facturados > 0) ? (devoluciones / facturados) * 100 : 0;
        },

        get_all_pedidos: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_pedidos_web/`, { params: { pagina: this.pagina_actual, limite: this.limite_pedidos_por_status } })
                .then(res =>
                {
                    this.pedidos = res.data.data || [];
                    this.total_de_resultados = res.data.total || 0;
                    this.paginas_totales = res.data.paginas || 1;
                    if(this.pagina_actual > this.paginas_totales)
                    {
                        this.pagina_actual = this.paginas_totales;
                    }
                });
        },

        get_total_productos: function(productos)
        {
            if(!Array.isArray(productos)) return 0;
            return productos.reduce((sum, producto) => sum + parseInt(producto.CANTIDAD_REQUERIDA || 0), 0);
        },

        pedidos_por_status: function(status)
        {
            return this.pedidos.filter(pedido => pedido.STATUS_WEB === status);
        },

        set_grafica_view: function(view)
        {
            this.grafica_view = view;
            if(this.mostrar_resumen_total_anual)
            {
                this.grafica_status_mensual();
            }
            else
            {
                this.actualizar_grafica_comparativa();
            }
        },

        grafica_status_mensual: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/totales_por_mes_y_status/`)
                .then(res =>
                {
                    if(res.data.response !== "success") return;
                    const datos = res.data.data;
                    const categorias = datos.map(d => d.mes);
                    const series_por_status = {};
                    datos.forEach(fila =>
                    {
                        Object.keys(fila).forEach(status =>
                        {
                            if(status === 'mes') return;
                            if(!series_por_status[status]) series_por_status[status] = [];
                            series_por_status[status].push(fila[status]);
                        });
                    });
                    let series_to_display = [];
                    let colors_to_display = [];
                    if(this.grafica_view === 'cotizaciones')
                    {
                        series_to_display = [
                        {
                            name: 'Cotización: Cotizacion',
                            data: series_por_status["Cotizacion"] || []
                        },
                        {
                            name: 'Cotización: Pedido',
                            data: series_por_status["Pedido"] || []
                        }];
                        colors_to_display = [
                            this.colores_hex["Cotizacion"],
                            this.colores_hex["Pedido"]
                        ];
                    }
                    else if(this.grafica_view === 'pedidos')
                    {
                        series_to_display = [
                        {
                            name: 'Pedido: Surtido',
                            data: series_por_status["Surtido"] || []
                        },
                        {
                            name: 'Pedido: Cancelado',
                            data: series_por_status["CANCELADO_PEDIDO"] || []
                        },
                        {
                            name: 'Pedido: Enviado',
                            data: series_por_status["Enviado"] || []
                        }];
                        colors_to_display = [
                            this.colores_hex["Surtido"],
                            this.colores_hex["CANCELADO_PEDIDO"],
                            this.colores_hex["Enviado"]
                        ];
                    }
                    else if(this.grafica_view === 'facturacion')
                    {
                        series_to_display = [
                        {
                            name: 'Factura: Facturado',
                            data: series_por_status["Facturado"] || []
                        },
                        {
                            name: 'Factura: Devolucion',
                            data: series_por_status["Devolucion"] || []
                        },
                        {
                            name: 'Factura: Cancelado',
                            data: series_por_status["CANCELADO_FACTURACION"] || []
                        }];
                        colors_to_display = [
                            this.colores_hex["Facturado"],
                            this.colores_hex["Devolucion"],
                            this.colores_hex["CANCELADO_FACTURACION"]
                        ];
                    }
                    const options = {
                        chart:
                        {
                            type: 'line',
                            height: 450
                        },

                        series: series_to_display,
                        xaxis:
                        {
                            categories: categorias
                        },
                        stroke:
                        {
                            width: 3,
                            curve: 'smooth'
                        },
                        colors: colors_to_display,
                        tooltip:
                        {
                            shared: true,
                            intersect: false
                        },
                        legend:
                        {
                            show: false
                        }
                    };
                    document.querySelector("#grafica_status_mensual").innerHTML = "";
                    const chart = new ApexCharts(document.querySelector("#grafica_status_mensual"), options);
                    chart.render();
                });
        },

        actualizar_grafica_comparativa: function()
        {
            let statuses = [];
            let etiquetas = {};
            if(this.grafica_view === 'cotizaciones')
            {
                statuses = ["Cotizacion", "Pedido"];
                etiquetas = {
                    "Cotizacion": "Cotizacion",
                    "Pedido": "Pedido"
                };
            }
            else if(this.grafica_view === 'pedidos')
            {
                statuses = ["Surtido", "CANCELADO_PEDIDO", "Enviado"];
                etiquetas = {
                    "Surtido": "Surtido",
                    "CANCELADO_PEDIDO": "Cancelado pedido",
                    "Enviado": "Enviado"
                };
            }
            else if(this.grafica_view === 'facturacion')
            {
                statuses = ["Facturado", "Devolucion", "CANCELADO_FACTURACION"];
                etiquetas = {
                    "Facturado": "Facturado",
                    "Devolucion": "Devolucion",
                    "CANCELADO_FACTURACION": "Cancelado factura"
                };
            }
            const categorias = statuses.map(status => etiquetas[status]);
            const datos_mes_1 = statuses.map(status => this.status_mes_1[status] || 0);
            const datos_mes_2 = statuses.map(status => this.status_mes_2[status] || 0);
            const opciones = {
                chart:
                {
                    type: 'bar',
                    height: 450,
                    toolbar:
                    {
                        show: true
                    },

                    zoom:
                    {
                        enabled: true,
                        type: 'xy'
                    }
                },
                series: [
                {
                    name: this.resumen_mensual_filtrado.mes_1,
                    data: datos_mes_1
                },
                {
                    name: this.resumen_mensual_filtrado.mes_2,
                    data: datos_mes_2
                }],
                xaxis:
                {
                    categories: categorias
                },
                colors: ["#3699FF", "#FFA800"],
                plotOptions:
                {
                    bar:
                    {
                        horizontal: false,
                        columnWidth: '45%'
                    }
                },
                dataLabels:
                {
                    enabled: false
                },
                legend:
                {
                    show: false
                },
                tooltip:
                {
                    shared: true,
                    intersect: false,
                    y:
                    {
                        formatter: function(value,
                        {
                            dataPointIndex
                        })
                        {
                            const tooltip_etiquetas_cotizaciones = [
                                "Cotizaciones: Cotizacion",
                                "Cotizaciones: Pedido"
                            ];
                            const tooltip_etiquetas_pedidos = [
                                "Pedidos: Surtido",
                                "Pedidos: Cancelado",
                                "Pedidos: ENVIADO"
                            ];
                            const tooltip_etiquetas_facturacion = [
                                "Facturación: Facturado",
                                "Facturación: Devolucion",
                                "Facturación: Cancelado"
                            ];
                            let current_tooltip_labels = [];
                            if(app.grafica_view === 'cotizaciones')
                            {
                                current_tooltip_labels = tooltip_etiquetas_cotizaciones;
                            }
                            else if(app.grafica_view === 'pedidos')
                            {
                                current_tooltip_labels = tooltip_etiquetas_pedidos;
                            }
                            else if(app.grafica_view === 'facturacion')
                            {
                                current_tooltip_labels = tooltip_etiquetas_facturacion;
                            }
                            return `${current_tooltip_labels[dataPointIndex]}: ${value}`;
                        }
                    }
                }
            };
            document.querySelector("#grafica_status_mensual").innerHTML = "";
            const chart = new ApexCharts(document.querySelector("#grafica_status_mensual"), opciones);
            chart.render();
        }
    }
});
