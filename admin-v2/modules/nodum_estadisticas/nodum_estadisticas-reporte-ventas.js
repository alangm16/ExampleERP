axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        fecha_inicial: null,
        fecha_final: null,
        producto_seleccionado: "",
        cupon_seleccionado: "",
        tipo_envio_seleccionado: "",
        catalogo_productos: [],
        catalogo_cupones: [],
    },

    mounted: async function()
    {
        await this.obtener_catalogos_filtros();
    },

    methods:
    {
        obtener_catalogos_filtros: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum-estadistica/filtros/');
            if(response.data.response == "success")
            {
                this.catalogo_productos = response.data.data.productos || [];
                this.catalogo_cupones = response.data.data.cupones ? response.data.data.cupones.map(c => c.cupon) : [];
            }
        },

        hay_filtros_activos: function()
        {
            return this.fecha_inicial || this.fecha_final || this.producto_seleccionado || this.cupon_seleccionado || this.tipo_envio_seleccionado;
        },

        actualizar_datos: function()
        {
            app.obtener_estadisticas_dashboard();
        },

        exportar_datos: function()
        {
            app.exportar_reporte();
        }
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        estadisticas_generales:
        {
            ingresos_totales: 0,
            numero_pedidos: 0,
            ventas_cupones: 0
        },

        datos_tendencia: {},
        datos_distribucion: [],
        datos_cupones: [],
        porcentaje_ingresos: 12.5,
        porcentaje_pedidos: 8.2,
        porcentaje_cupones: 15.3,
        fecha_inicio_filtro: null,
        fecha_fin_filtro: null,
        monto_minimo: null,
        monto_maximo: null,
        grafico_tendencia: null,
        grafico_distribucion: null,
        grafico_cupones: null,
        datos_exportar: [],
        totales: { ventas_netas: 0, precio_envio: 0, total_carrito: 0 },
    },
    watch:
    {
        fecha_inicio_filtro: function()
        {
            if(this.fecha_inicio_filtro && this.fecha_fin_filtro)
            {
                this.obtener_estadisticas_dashboard();
            }
        },

        fecha_fin_filtro: function()
        {
            if(this.fecha_inicio_filtro && this.fecha_fin_filtro)
            {
                this.obtener_estadisticas_dashboard();
            }
        }
    },

    mounted: async function()
    {
        this.inicializar_graficos();
        await this.obtener_estadisticas_dashboard();
    },

    methods:
    {
        formatear_numero: function(numero)
        {
            if(!numero) return "0";
            return Number(numero).toLocaleString('es-MX',
            {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
        },

        formatear_etiqueta_fecha: function(periodo, grouping)
        {
            if(grouping === 'dia')
            {
                const fecha = new Date(periodo);
                return fecha.toLocaleDateString('es-MX',
                {
                    day: '2-digit',
                    month: '2-digit'
                });
            }
            else if(grouping === 'mes')
            {
                const [anio, mes] = periodo.split('-');
                const fecha = new Date(anio, mes - 1);
                return fecha.toLocaleDateString('es-MX',
                {
                    month: 'long'
                });
            }
            return periodo;
        },

        procesar_estadisticas_generales: function(data_resumen)
        {
            this.estadisticas_generales = {
                ingresos_totales: data_resumen.resumen.total_ventas || 0,
                numero_pedidos: data_resumen.resumen.total_pedidos || 0,
                ventas_cupones: data_resumen.resumen.total_ventas_cupones || 0
            };
        },

        procesar_datos_tendencia: function(data_resumen)
        {
            if(data_resumen.detalle && data_resumen.detalle.length > 0)
            {
                let datos_tendencia = {};
                data_resumen.detalle.forEach(item =>
                {
                    let etiqueta = this.formatear_etiqueta_fecha(item.periodo, data_resumen.grouping);
                    datos_tendencia[etiqueta] = item.total_ventas;
                });
                this.datos_tendencia = datos_tendencia;
            }
            else
            {
                this.datos_tendencia = {};
            }
            this.actualizar_grafico_tendencia();
        },

        procesar_datos_distribucion: function(data_resumen)
        {
            // Los datos de distribución por producto se obtienen de un endpoint separado
            // Este método se mantiene por compatibilidad pero no se usa
            this.obtener_distribucion_productos();
        },

        procesar_datos_cupones: function(data_resumen)
        {
            // Los datos de impacto de cupones se obtienen de un endpoint separado
            // Este método se mantiene por compatibilidad pero no se usa
            this.obtener_impacto_cupones();
        },

        obtener_estadisticas_dashboard: async function()
        {
            // Permitir llamadas sin filtros para mostrar datos iniciales
            // Si no hay filtros, se mostrarán datos generales del endpoint
            let params = this.construir_parametros();
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum-estadistica/obtener_resumen/', { params: params });
            if(response.data.response == "success")
            {
                this.procesar_todos_los_datos(response.data.data);
            }
        },

        procesar_todos_los_datos: function(data_resumen)
        {
            this.procesar_estadisticas_generales(data_resumen);
            this.procesar_datos_tendencia(data_resumen);
            this.obtener_distribucion_productos();
            this.obtener_impacto_cupones();
        },

        obtener_tendencia_ventas: async function()
        {
            // Los datos ya se obtienen en obtener_estadisticas_dashboard
        },

        obtener_distribucion_productos: async function()
        {
            let params = this.construir_parametros();
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum-estadistica/distribucion_productos/', { params: params });
            if(response.data.response == "success")
            {
                this.datos_distribucion = response.data.data;
                this.actualizar_grafico_distribucion();
            }
        },

        obtener_impacto_cupones: async function()
        {
            let params = this.construir_parametros();
            // Asegurarse de que el filtro de producto se incluya
            if(appSearch.producto_seleccionado)
            {
                params.producto = appSearch.producto_seleccionado;
            }
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum-estadistica/impacto_cupones/', { params: params });
            if(response.data.response == "success")
            {
                this.datos_cupones = response.data.data;
                this.actualizar_grafico_cupones();
            }
        },

        construir_parametros: function()
        {
            let params = {};
            // Si hay filtros activos, incluirlos en los parámetros
            if(appSearch.fecha_inicial && appSearch.fecha_final)
            {
                params.fecha_inicio = appSearch.fecha_inicial;
                params.fecha_fin = appSearch.fecha_final;
            }
            if(appSearch.tipo_envio_seleccionado)
                params.tipo_envio = appSearch.tipo_envio_seleccionado;
            if(appSearch.cupon_seleccionado)
                params.cupon = appSearch.cupon_seleccionado;
            if(appSearch.producto_seleccionado)
                params.producto = appSearch.producto_seleccionado;
            // Si no hay filtros, el endpoint devolverá datos generales (sin parámetros)
            return params;
        },

        inicializar_graficos: function()
        {
            this.$nextTick(() =>
            {
                setTimeout(() =>
                {
                    if(typeof Chart !== 'undefined')
                    {
                        this.crear_grafico_tendencia();
                        this.crear_grafico_distribucion();
                        this.crear_grafico_cupones();
                    }
                    else
                    {
                        setTimeout(() => this.inicializar_graficos(), 100);
                    }
                }, 100);
            });
        },

        crear_grafico_tendencia: function()
        {
            const canvas = document.getElementById('grafico-tendencia');
            if(!canvas) return;
            const ctx = canvas.getContext('2d');
            this.grafico_tendencia = new Chart(ctx,
            {
                type: 'line',
                data:
                {
                    labels: [],
                    datasets: [
                    {
                        label: 'Ventas ($)',
                        data: [],
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },

                options:
                {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins:
                    {
                        legend:
                        {
                            display: false
                        }
                    },
                    scales:
                    {
                        y:
                        {
                            beginAtZero: true,
                            ticks:
                            {
                                callback: function(value)
                                {
                                    return '$' + value.toLocaleString('es-MX');
                                }
                            }
                        }
                    }
                }
            });
        },

        crear_grafico_distribucion: function()
        {
            const canvas = document.getElementById('grafico-distribucion');
            if(!canvas) return;
            const ctx = canvas.getContext('2d');
            this.grafico_distribucion = new Chart(ctx,
            {
                type: 'bar',
                data:
                {
                    labels: [],
                    datasets: [
                    {
                        label: 'Total vendido ($)',
                        data: [],
                        backgroundColor: '#0d6efd',
                        borderWidth: 1
                    }]
                },

                options:
                {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins:
                    {
                        legend:
                        {
                            display: false
                        }
                    },
                    scales:
                    {
                        y:
                        {
                            beginAtZero: true,
                            ticks:
                            {
                                callback: function(value)
                                {
                                    return '$' + value.toLocaleString('es-MX');
                                }
                            }
                        }
                    }
                }
            });
        },

        crear_grafico_cupones: function()
        {
            const canvas = document.getElementById('grafico-cupones');
            if(!canvas) return;
            const ctx = canvas.getContext('2d');
            this.grafico_cupones = new Chart(ctx,
            {
                type: 'bar',
                data:
                {
                    labels: [],
                    datasets: [
                    {
                        label: 'Usos',
                        data: [],
                        background_color: function(context)
                        {
                            const value = context.dataset.data[context.dataIndex];
                            // Cupones sin uso en gris, con uso en azul
                            return value === 0 ? '#6c757d' : '#0d6efd';
                        },

                        borderRadius: 4
                    }]
                },
                options:
                {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins:
                    {
                        legend:
                        {
                            display: false
                        },
                        tooltip:
                        {
                            callbacks:
                            {
                                label: function(context)
                                {
                                    const value = context.parsed.y;
                                    if(value === 0)
                                    {
                                        return 'Usos: 0 (Cupón sin usar)';
                                    }
                                    return 'Usos: ' + value;
                                }
                            }
                        }
                    },

                    scales:
                    {
                        y:
                        {
                            beginAtZero: true,
                            ticks:
                            {
                                stepSize: 1
                            }
                        },
                        x:
                        {
                            ticks:
                            {
                                maxRotation: 45,
                                minRotation: 0
                            }
                        }
                    }
                }
            });
        },

        actualizar_grafico_tendencia: function()
        {
            if(this.grafico_tendencia && this.datos_tendencia)
            {
                const labels = Object.keys(this.datos_tendencia);
                const valores = Object.values(this.datos_tendencia);
                this.grafico_tendencia.data.labels = labels;
                this.grafico_tendencia.data.datasets[0].data = valores;
                this.grafico_tendencia.update();
            }
        },

        actualizar_grafico_distribucion: function()
        {
            if(!this.grafico_distribucion)
            {
                this.crear_grafico_distribucion();
            }
            if(this.grafico_distribucion && this.datos_distribucion)
            {
                const labels = this.datos_distribucion.map(item => item.NOMBRE);
                const datos = this.datos_distribucion.map(item => item.total_vendido);
                this.grafico_distribucion.data.labels = labels;
                this.grafico_distribucion.data.datasets[0].data = datos;
                this.grafico_distribucion.update();
            }
        },

        actualizar_grafico_cupones: function()
        {
            if(!this.grafico_cupones) return;
            let labels = [];
            let data = [];
            let background_color = [];
            // Solo mostrar cupones con usos > 0
            let cupones_filtrados = this.datos_cupones.filter(item => item.usos > 0);
            cupones_filtrados.forEach(item =>
            {
                labels.push(item.CODIGO);
                data.push(item.usos);
                background_color.push('#0d6efd');
            });
            this.grafico_cupones.data.labels = labels;
            this.grafico_cupones.data.datasets[0].data = data;
            this.grafico_cupones.data.datasets[0].backgroundColor = background_color;
            this.grafico_cupones.update();
        },

        aplicar_filtros_avanzados: function()
        {
            $('#vue-modal-filtros').modal('hide');
            this.obtener_estadisticas_dashboard();
            toastr.success("Filtros aplicados correctamente");
        },

        exportar_reporte: async function()
        {
            await this.poblar_datos_exportar();
            this.exportar_excel();
        },

        limpiar_datos: function()
        {
            this.datos_tendencia = {};
            this.datos_distribucion = [];
            this.datos_cupones = [];
            if(this.grafico_tendencia)
            {
                this.grafico_tendencia.data.labels = [];
                this.grafico_tendencia.data.datasets[0].data = [];
                this.grafico_tendencia.update();
            }
            if(this.grafico_distribucion)
            {
                this.grafico_distribucion.data.labels = [];
                this.grafico_distribucion.data.datasets[0].data = [];
                this.grafico_distribucion.update();
            }
            if(this.grafico_cupones)
            {
                this.grafico_cupones.data.labels = [];
                this.grafico_cupones.data.datasets[0].data = [];
                this.grafico_cupones.update();
            }
        },

        hay_filtros_activos: function()
        {
            return appSearch.fecha_inicial || appSearch.fecha_final || appSearch.producto_seleccionado || appSearch.cupon_seleccionado || appSearch.tipo_envio_seleccionado;
        },

        datos_filtrados: function()
        {
            return appSearch.fecha_inicial && appSearch.fecha_final;
        },

        datos_generales: function()
        {
            return !appSearch.fecha_inicial || !appSearch.fecha_final;
        },

        obtener_estadisticas_cupones: function()
        {
            if(!this.datos_cupones || this.datos_cupones.length === 0)
            {
                return {
                    total_cupones: 0,
                    cupones_con_uso: 0,
                    cupones_sin_uso: 0,
                    porcentaje_uso: 0
                };
            }
            const total_cupones = this.datos_cupones.length;
            const cupones_con_uso = this.datos_cupones.filter(item => item.usos > 0).length;
            const cupones_sin_uso = total_cupones - cupones_con_uso;
            const porcentaje_uso = total_cupones > 0 ? Math.round((cupones_con_uso / total_cupones) * 100) : 0;
            return {
                total_cupones,
                cupones_con_uso,
                cupones_sin_uso,
                porcentaje_uso
            };
        },

        exportar_excel: async function()
        {
            if(this.datos_exportar.length === 0) {
                toastr.error('No hay datos para exportar');
                return;
            }

            try {
                if(typeof ExcelJS === 'undefined')
                {
                    const script = document.createElement('script');
                    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js';
                    document.head.appendChild(script);
                    
                    await new Promise((resolve, reject) => {
                        script.onload = resolve;
                        script.onerror = reject;
                        setTimeout(() => reject(new Error('Timeout loading ExcelJS')), 10000);
                    });
                }

                const workbook = new ExcelJS.Workbook();
                const worksheet = workbook.addWorksheet('Ventas');

                const excel_header_border = {
                    top: { style: 'thin', color: { argb: 'FF000000' } },
                    left: { style: 'thin', color: { argb: 'FF000000' } },
                    bottom: { style: 'thin', color: { argb: 'FF000000' } },
                    right: { style: 'thin', color: { argb: 'FF000000' } }
                };

                const excel_cell_border = {
                    top: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    left: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    bottom: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    right: { style: 'thin', color: { argb: 'FFCCCCCC' } }
                };

                const excel_header_style = {
                    font: {
                        bold: true,
                        color: { argb: 'FF212529' }
                    },
                    fill: {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: 'FFE9ECEF' }
                    },
                    border: excel_header_border,
                    alignment: {
                        vertical: 'middle',
                        horizontal: 'left'
                    }
                };

                const excel_cell_style = {
                    border: excel_cell_border,
                    alignment: {
                        vertical: 'middle',
                        horizontal: 'left'
                    }
                };

                const headers = [
                    'Fecha',
                    'Pedido #',
                    'Folio interno de factura',
                    'Estado',
                    'Tipo',
                    'Cliente',
                    'Tipo de cliente',
                    'Producto(s)',
                    'Artículos vendidos',
                    'Cupón(es)',
                    'Precio de envío',
                    'Total de carrito',
                    'Ventas netas'
                ];

                const header_row = worksheet.addRow(headers);
                header_row.eachCell((cell, colNumber) => {
                    cell.style = excel_header_style;
                });

                this.datos_exportar.forEach(venta => {
                    const row_data = [
                        venta.fecha || '',
                        venta.pedido || '',
                        venta.folio_interno || '',
                        venta.estado || '',
                        venta.tipo || '',
                        venta.cliente || '',
                        venta.tipo_cliente || '',
                        venta.producto || '',
                        venta.cantidad || '',
                        venta.cupon || '',
                        venta.Precio_envio || '',
                        venta.Total_carrito || '',
                        venta.ventas_netas || ''
                    ];
                    
                    const row = worksheet.addRow(row_data);
                    row.eachCell((cell, colNumber) => {
                        cell.style = excel_cell_style;
                    });
                });

                const totales_row = worksheet.addRow([
                    '', '', '', '', '', '', '', '', '', '',
                    'TOTALES',
                    this.totales.precio_envio || 0,
                    this.totales.total_carrito || 0,
                    this.totales.ventas_netas || 0
                ]);

                totales_row.eachCell((cell, colNumber) => {
                    cell.style = {
                        ...excel_cell_style,
                        border: excel_cell_border
                    };
                    if(colNumber === 10)
                    {
                        cell.alignment = { vertical: 'middle', horizontal: 'right' };
                    }
                    if(colNumber >= 10)
                    {
                        cell.font = { bold: true };
                    }
                });

                worksheet.columns.forEach((column, index) => {
                    let max_length = 0;
                    column.eachCell({ includeEmpty: true }, cell => {
                        let column_length = cell.value ? cell.value.toString().length : 0;
                        if(column_length > max_length)
                        {
                            max_length = column_length;
                        }
                    });
                    const header_length = headers[index] ? headers[index].length : 0;
                    max_length = Math.max(max_length, header_length);
                    column.width = Math.min(Math.max(max_length + 4, 15), 60);
                });

                let nombre_archivo = "Reporte de ventas";
                
                if(this.hay_filtros_activos())
                {
                    nombre_archivo += " [";
                    const filtros = [];
                    if(appSearch.fecha_inicial && appSearch.fecha_final)
                    {
                        filtros.push(`${appSearch.fecha_inicial} al ${appSearch.fecha_final}`);
                    }
                    if(appSearch.producto_seleccionado)
                    {
                        let producto = appSearch.catalogo_productos.find(p => p.id == appSearch.producto_seleccionado);
                        if(producto)
                        {
                            filtros.push(`Producto: ${producto.nombre}`);
                        }
                    }
                    if(appSearch.cupon_seleccionado)
                    {
                        let cupon = appSearch.catalogo_cupones.find(c => c == appSearch.cupon_seleccionado);
                        if(cupon)
                        {
                            filtros.push(`Cupón: ${cupon}`);
                        }
                    }
                    if(appSearch.tipo_envio_seleccionado)
                    {
                        filtros.push(`Envío: ${appSearch.tipo_envio_seleccionado}`);
                    }
                    nombre_archivo += filtros.join(", ") + "]";
                }
                else
                {
                    nombre_archivo += " general";
                }
                
                const fecha_actual = new Date();
                const dia = fecha_actual.getDate().toString().padStart(2, '0');
                const mes = (fecha_actual.getMonth() + 1).toString().padStart(2, '0');
                const anio = fecha_actual.getFullYear().toString().slice(-2);
                nombre_archivo += `_${dia}-${mes}-${anio}.xlsx`;

                const buffer = await workbook.xlsx.writeBuffer();
                const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = nombre_archivo;
                a.click();
                URL.revokeObjectURL(url);
                
                toastr.success('Archivo Excel generado correctamente');
                
            } catch (error) {
                toastr.error('Error al generar el archivo Excel: ' + (error.message || 'Error desconocido'));
            }
        },

        poblar_datos_exportar: async function()
        {
            let params = {};
            if(appSearch.fecha_inicial) params.fecha_inicio = appSearch.fecha_inicial;
            if(appSearch.fecha_final) params.fecha_fin = appSearch.fecha_final;
            if(appSearch.tipo_envio_seleccionado) params.tipo_envio = appSearch.tipo_envio_seleccionado;
            if(appSearch.cupon_seleccionado) params.cupon = appSearch.cupon_seleccionado;
            if(appSearch.producto_seleccionado)
            {
                let prod = appSearch.catalogo_productos.find(p => p.id == appSearch.producto_seleccionado);
                if(prod) params.producto = prod.nombre;
            }
            let url = GLOBAL_APISERVER + '/private/nodum-estadistica/ventas_detalle/';
            try
            {
                let response = await axios.get(url, { params: params });
                if(response.data.response === 'success')
                {
                    // Mantener cada producto individual con su información de cupón
                    this.datos_exportar = response.data.data.map(venta => ({
                        fecha: venta["Fecha"] || '',
                        pedido: venta["Pedido #"] || '',
                        folio_interno: (venta["Folio interno de factura"] !== null && venta["Folio interno de factura"] !== undefined) ? venta["Folio interno de factura"] : '',
                        estado: venta["Estado"] || '',
                        tipo: venta["Tipo"] || '',
                        cliente: venta["Cliente"] || '',
                        tipo_cliente: venta["Tipo de cliente"] || '',
                        producto: venta["Producto(s)"] || '',
                        cantidad: venta["Artículos vendidos"] || '',
                        cupon: venta["Cupón(es)"] || "",
                        ventas_netas: venta["Ventas netas"] || '',
                        Precio_envio: venta["Precio de envio"] || '',
                        Total_carrito: venta["Total de carrito"] || '',
                    }));
                    const t = response.data.totales || {};
                    this.totales = {
                        ventas_netas:  Number(t.ventas_netas  ?? 0),
                        precio_envio:  Number(t.precio_envio  ?? 0),
                        total_carrito: Number(t.total_carrito ?? 0),
                    };
                }
                else
                {
                    this.datos_exportar = [];
                    toastr.error("No se pudo obtener la información para exportar");
                }
            }
            catch (error)
            {
                this.datos_exportar = [];
                toastr.error("Error al obtener los datos para exportar");
            }
        }
    }
});
