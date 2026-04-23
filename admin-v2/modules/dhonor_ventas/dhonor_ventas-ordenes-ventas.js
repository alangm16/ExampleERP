axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-app',
    data: 
    {
        busqueda: "",
        fecha_inicio: "",
        fecha_fin: "",
        total_de_resultados: 0
    },
    mounted: function () 
    {
    },
    methods: 
    {
        buscar_ordenes_venta: function () 
        {
            app.pagina_actual = 1;
            app.get_all_ordenes_venta();
        },

        limpiar_busqueda: function () 
        {
            this.busqueda = "";
            this.fecha_inicio = "";
            this.fecha_fin = "";
            app.pagina_actual = 1;
            app.get_all_ordenes_venta();
        },

        nueva_orden: function () 
        {
            window.location.href = '?view=dhonor_ventas-ordenes-detalles-ventas';
        },

        reportes_notas_venta: async function () 
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Preparando formulario de reportes...");
            
            appModalReportes.limpiar_campos();
            appModalReportes.fecha_inicio = this.fecha_inicio;
            appModalReportes.fecha_fin = this.fecha_fin;

            $("#modal-titulo-reportes").html('Reportes de órdenes de venta');
            setTimeout(function() {
                $("#vue-modal-reportes").modal('show');
            }, 100);
            
            desbloquear_elemento();
        },

        ver_reporte_insumos: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Generando reporte de insumos...");
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/ventas/reservas_orden/');
            
            if(response.data.response === "success")
            {
                this.generar_pdf_reporte(response.data.data);
            }
            else
            {
                toastr.error(response.data.title || 'Error al obtener los datos');
            }
            
            desbloquear_elemento();
        },

        generar_pdf_reporte: function(reservas, es_reporte_individual = false)
        {
            if(!reservas || reservas.length === 0)
            {
                toastr.warning('No hay reservas de insumos para mostrar');
                return;
            }

            // Obtener información general solo para reportes individuales
            let info_general = null;
            if(es_reporte_individual)
            {
                info_general = 
                {
                    nombre_cliente: reservas[0].NOMBRE_CLIENTE || 'No especificado',
                    nombre_almacen: reservas[0].NOMBRE_ALMACEN || 'No especificado',
                    folio_orden: reservas[0].FOLIO_ORDEN || 'No especificado'
                };
            }

            const totales_por_producto = {};
            const proveedores_unicos = {};
            const insumos_por_proveedor = {}; // Nueva estructura para agrupar por proveedor
            
            reservas.forEach(reserva => 
            {
                const id_insumo = reserva.ID_INSUMO;
                const unidad_medida = reserva.ABREVIATURA_UNIDAD_MEDIDA || '-';
                const nombre_proveedor = reserva.NOMBRE_COMERCIAL || 'Sin proveedor';
                
                // Inicializar proveedor si no existe
                if(!insumos_por_proveedor[nombre_proveedor]) 
                {
                    insumos_por_proveedor[nombre_proveedor] = {};
                }
                
                if(!totales_por_producto[id_insumo])
                {
                    totales_por_producto[id_insumo] = 
                    {
                        sku: reserva.SKU || '-',
                        nombre: reserva.NOMBRE_INSUMO || '-',
                        proveedor: reserva.NOMBRE_COMERCIAL || '-',
                        unidad_medida: unidad_medida,
                        unidades_encontradas: new Set(), // Para rastrear las diferentes unidades
                        cantidad_reservada_metros: 0, // Suma en metros
                        cantidad_faltante_metros: 0,   // Suma en metros
                        es_unidad_longitud: reserva.ES_UNIDAD_LONGITUD || false
                    };
                }

                // Inicializar insumo por proveedor si no existe
                if(!insumos_por_proveedor[nombre_proveedor][id_insumo]) 
                {
                    insumos_por_proveedor[nombre_proveedor][id_insumo] = 
                    {
                        sku: reserva.SKU || '-',
                        nombre: reserva.NOMBRE_INSUMO || '-',
                        unidad_medida: unidad_medida,
                        unidades_encontradas: new Set(),
                        cantidad_reservada_metros: 0,
                        cantidad_faltante_metros: 0,
                        es_unidad_longitud: reserva.ES_UNIDAD_LONGITUD || false
                    };
                }
                
                // Agregar la unidad a las encontradas (ambas estructuras)
                totales_por_producto[id_insumo].unidades_encontradas.add(unidad_medida);
                insumos_por_proveedor[nombre_proveedor][id_insumo].unidades_encontradas.add(unidad_medida);
                
                // Si es una unidad de longitud, usar las conversiones del backend; si no, sumar directamente
                if(totales_por_producto[id_insumo].es_unidad_longitud) 
                {
                    // Usar los datos ya convertidos del backend
                    const cantidad_reservada_convertida = parseFloat(reserva.CANTIDAD_EN_METROS || 0);
                    const cantidad_faltante_convertida = parseFloat(reserva.CANTIDAD_FALTANTE_EN_METROS || 0);
                    
                    totales_por_producto[id_insumo].cantidad_reservada_metros += cantidad_reservada_convertida;
                    totales_por_producto[id_insumo].cantidad_faltante_metros += cantidad_faltante_convertida;
                    
                    insumos_por_proveedor[nombre_proveedor][id_insumo].cantidad_reservada_metros += cantidad_reservada_convertida;
                    insumos_por_proveedor[nombre_proveedor][id_insumo].cantidad_faltante_metros += cantidad_faltante_convertida;
                } 
                else 
                {
                    // Para unidades que no son de longitud, sumar directamente
                    const cantidad_reservada = parseFloat(reserva.CANTIDAD_RESERVADA || 0);
                    const cantidad_faltante = parseFloat(reserva.CANTIDAD_FALTANTE || 0);
                    
                    totales_por_producto[id_insumo].cantidad_reservada_metros += cantidad_reservada;
                    totales_por_producto[id_insumo].cantidad_faltante_metros += cantidad_faltante;
                    
                    insumos_por_proveedor[nombre_proveedor][id_insumo].cantidad_reservada_metros += cantidad_reservada;
                    insumos_por_proveedor[nombre_proveedor][id_insumo].cantidad_faltante_metros += cantidad_faltante;
                }

                // Recopilar proveedores únicos
                if(reserva.NOMBRE_COMERCIAL && !proveedores_unicos[reserva.NOMBRE_COMERCIAL])
                {
                    proveedores_unicos[reserva.NOMBRE_COMERCIAL] = 
                    {
                        nombre_comercial: reserva.NOMBRE_COMERCIAL || '-',
                        razon_social: reserva.RAZON_SOCIAL || '-',
                        rfc: reserva.RFC || '-',
                        telefono: reserva.TELEFONO || '-',
                        email: reserva.EMAIL || '-',
                        direccion: reserva.DIRECCION || '-',
                        contacto_principal: reserva.CONTACTO_PRINCIPAL || '-'
                    };
                }
            });

            // Función para generar tabla de insumos por proveedor
            const generar_tabla_proveedor = function(nombreProveedor, insumos) {
                const tabla_proveedor = 
                [
                    [
                        {text: 'Insumo', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'},
                        {text: 'Unidad', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'},
                        {text: 'Total Reservado', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'},
                        {text: 'Total Faltante', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'}
                    ]
                ];

                Object.values(insumos).forEach(producto => 
                {
                    // Determinar cómo mostrar las cantidades y unidades
                    let cantidad_reservada_mostrar, cantidad_faltante_mostrar, unidad_mostrar;
                    
                    if(producto.es_unidad_longitud) 
                    {
                        // Si hay mezcla de unidades de longitud, mostrar en metros con más precisión
                        if(producto.unidades_encontradas.size > 1) 
                        {
                            cantidad_reservada_mostrar = producto.cantidad_reservada_metros.toFixed(3);
                            cantidad_faltante_mostrar = producto.cantidad_faltante_metros.toFixed(3);
                            unidad_mostrar = "M (convertido)";
                        } 
                        else 
                        {
                            // Si solo hay una unidad, mostrar en esa unidad pero con la suma convertida
                            const unidad_unica = Array.from(producto.unidades_encontradas)[0];
                            if(unidad_unica?.toUpperCase() === 'M') 
                            {
                                cantidad_reservada_mostrar = producto.cantidad_reservada_metros.toFixed(2);
                                cantidad_faltante_mostrar = producto.cantidad_faltante_metros.toFixed(2);
                                unidad_mostrar = "M";
                            } 
                            else 
                            {
                                // Convertir de vuelta a la unidad original para mostrar
                                cantidad_reservada_mostrar = producto.cantidad_reservada_metros.toFixed(3);
                                cantidad_faltante_mostrar = producto.cantidad_faltante_metros.toFixed(3);
                                unidad_mostrar = "M (de " + unidad_unica + ")";
                            }
                        }
                    } 
                    else 
                    {
                        // Para unidades que no son de longitud, mostrar como antes
                        cantidad_reservada_mostrar = producto.cantidad_reservada_metros.toFixed(2);
                        cantidad_faltante_mostrar = producto.cantidad_faltante_metros.toFixed(2);
                        unidad_mostrar = producto.unidad_medida;
                    }

                    tabla_proveedor.push(
                    [
                        {
                            stack: 
                            [
                                {text: producto.nombre, style: 'tableCell'},
                                {text: producto.sku, style: 'skuText', margin: [0, 2, 0, 0]}
                            ]
                        },
                        {text: unidad_mostrar, style: 'tableCell', alignment: 'center'},
                        {text: cantidad_reservada_mostrar, style: 'tableCell', alignment: 'right', bold: true},
                        {text: cantidad_faltante_mostrar, style: 'tableCell', alignment: 'right', bold: true}
                    ]);
                });

                return tabla_proveedor;
            };

            const tabla_datos = 
            [
                [
                    {text: 'Folio Orden', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'},
                    {text: 'Insumo', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'},
                    {text: 'Unidad', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'},
                    {text: 'Cantidad Reservada', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'},
                    {text: 'Cantidad Faltante', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'},
                    {text: 'Fecha Reserva', style: 'tableHeader', fillColor: '#0048bc', color: '#FFFFFF'}
                ]
            ];

            reservas.forEach(reserva => 
            {
                tabla_datos.push(
                [
                    {text: reserva.FOLIO_ORDEN || '-', style: 'tableCell'},
                    {
                        stack: 
                        [
                            {text: reserva.NOMBRE_INSUMO || '-', style: 'tableCell'},
                            {text: reserva.SKU || '-', style: 'skuText', margin: [0, 2, 0, 0]}
                        ]
                    },
                    {text: reserva.ABREVIATURA_UNIDAD_MEDIDA || '-', style: 'tableCell', alignment: 'center'},
                    {text: reserva.CANTIDAD_DISPLAY || (reserva.CANTIDAD_RESERVADA + ' ' + (reserva.ABREVIATURA_UNIDAD_MEDIDA || '')), style: 'tableCell', alignment: 'right'},
                    {text: reserva.CANTIDAD_FALTANTE_DISPLAY || (reserva.CANTIDAD_FALTANTE + ' ' + (reserva.ABREVIATURA_UNIDAD_MEDIDA || '')), style: 'tableCell', alignment: 'right'},
                    {text: reserva.FECHA_RESERVA ? new Date(reserva.FECHA_RESERVA).toLocaleString('es-MX') : '-', style: 'tableCell'}
                ]);
            });

            const docDefinition = 
            {
                // Configuración del documento
                pageSize: 'LETTER',
                pageOrientation: 'portrait',
                pageMargins: [40, 80, 40, 70], // Más espacio para header/footer
                
                // Información del documento
                info: 
                {
                    title: es_reporte_individual ? `Reporte de Insumos Faltantes- Orden ${info_general?.folio_orden}` : "Reporte General de Insumos Faltantes",
                    author: "DHONOR",
                    subject: "Reporte de Insumos Faltantes",
                    keywords: "insumos, reservas, inventario, DHONOR",
                    creator: "Sistema DHONOR",
                    producer: "pdfMake",
                    creationDate: new Date(),
                    modDate: new Date()
                },

                // Header en todas las páginas
                header: 
                {
                    columns: 
                    [
                        {
                            stack: 
                            [
                                {
                                    text: 'DHONOR',
                                    style: 'headerEmpresa'
                                },
                                {
                                    text: es_reporte_individual ? 'Reporte Individual de Insumos Faltantes' : 'Reporte General de Insumos Faltantes',
                                    style: 'headerTitulo'
                                }
                            ],
                            width: '*'
                        },
                        {
                            stack: 
                            [
                                {
                                    text: 'Fecha: ' + new Date().toLocaleDateString('es-MX'),
                                    style: 'headerInfo',
                                    alignment: 'right'
                                },
                                {
                                    text: 'Hora: ' + new Date().toLocaleTimeString('es-MX'),
                                    style: 'headerInfo',
                                    alignment: 'right'
                                }
                            ],
                            width: 'auto'
                        }
                    ],
                    margin: [40, 20, 40, 10]
                },

                // Contenido principal
                content: 
                [
                    // Información del reporte
                    {
                        text: 'Total de reservas: ' + reservas.length,
                        style: 'infoReporte',
                        margin: [0, 0, 0, 15]
                    },
                    {
                        canvas: 
                        [
                            {
                                type: 'line',
                                x1: 0,
                                y1: 0,
                                x2: 530,
                                y2: 0,
                                lineWidth: 1,
                                lineColor: '#E4E6EF'
                            }
                        ],
                        margin: [0, 0, 0, 15]
                    },
                    // Sección de información general (solo para reportes individuales)
                    ...(es_reporte_individual ? 
                    [
                        {
                            text: 'Información General',
                            style: 'subtitulo',
                            margin: [0, 10, 0, 5]
                        },
                        {
                            columns: 
                            [
                                {
                                    width: '50%',
                                    stack: 
                                    [
                                        {
                                            text: 
                                            [
                                                {text: 'Cliente: ', style: 'infoLabel'},
                                                {text: info_general.nombre_cliente, style: 'infoValue'}
                                            ],
                                            margin: [0, 0, 0, 5]
                                        },
                                        {
                                            text: 
                                            [
                                                {text: 'Almacén: ', style: 'infoLabel'},
                                                {text: info_general.nombre_almacen, style: 'infoValue'}
                                            ],
                                            margin: [0, 0, 0, 5]
                                        }
                                    ]
                                },
                                {
                                    width: '50%',
                                    stack: 
                                    [
                                        {
                                            text: 
                                            [
                                                {text: 'Folio de Orden: ', style: 'infoLabel'},
                                                {text: info_general.folio_orden, style: 'infoValue'}
                                            ],
                                            margin: [0, 0, 0, 5]
                                        }
                                    ]
                                }
                            ],
                            margin: [0, 0, 0, 10]
                        },
                        {
                            canvas: 
                            [
                                {
                                    type: 'line',
                                    x1: 0,
                                    y1: 0,
                                    x2: 530,
                                    y2: 0,
                                    lineWidth: 1,
                                    lineColor: '#E4E6EF'
                                }
                            ],
                            margin: [0, 0, 0, 15]
                        }
                    ] : []),
                    {
                        text: 'Proveedores',
                        style: 'subtitulo',
                        margin: [0, 10, 0, 5]
                    },
                    // Sección unificada: información del proveedor + tabla de insumos
                    ...Object.keys(insumos_por_proveedor).map(nombreProveedor => 
                    {
                        const proveedor = proveedores_unicos[nombreProveedor] || {};
                        return [
                            // Información del proveedor
                            {
                                text: nombreProveedor,
                                style: 'proveedorTitulo',
                                margin: [0, 15, 0, 8]
                            },
                            {
                                columns: 
                                [
                                    {
                                        width: '50%',
                                        stack: 
                                        [
                                            {
                                                text: 
                                                [
                                                    {text: 'Nombre Comercial: ', style: 'infoLabel'},
                                                    {text: proveedor.nombre_comercial || '-', style: 'infoValue'}
                                                ],
                                                margin: [0, 0, 0, 3]
                                            },
                                            {
                                                text: 
                                                [
                                                    {text: 'Razón Social: ', style: 'infoLabel'},
                                                    {text: proveedor.razon_social || '-', style: 'infoValue'}
                                                ],
                                                margin: [0, 0, 0, 3]
                                            },
                                            {
                                                text: 
                                                [
                                                    {text: 'RFC: ', style: 'infoLabel'},
                                                    {text: proveedor.rfc || '-', style: 'infoValue'}
                                                ],
                                                margin: [0, 0, 0, 3]
                                            },
                                            {
                                                text: 
                                                [
                                                    {text: 'Dirección: ', style: 'infoLabel'},
                                                    {text: proveedor.direccion || '-', style: 'infoValue'}
                                                ],
                                                margin: [0, 0, 0, 3]
                                            }
                                        ]
                                    },
                                    {
                                        width: '50%',
                                        stack: 
                                        [
                                            {
                                                text: 
                                                [
                                                    {text: 'Teléfono: ', style: 'infoLabel'},
                                                    {text: proveedor.telefono || '-', style: 'infoValue'}
                                                ],
                                                margin: [0, 0, 0, 3]
                                            },
                                            {
                                                text: 
                                                [
                                                    {text: 'Email: ', style: 'infoLabel'},
                                                    {text: proveedor.email || '-', style: 'infoValue'}
                                                ],
                                                margin: [0, 0, 0, 3]
                                            },
                                            {
                                                text: 
                                                [
                                                    {text: 'Contacto Principal: ', style: 'infoLabel'},
                                                    {text: proveedor.contacto_principal || '-', style: 'infoValue'}
                                                ],
                                                margin: [0, 0, 0, 3]
                                            }
                                        ]
                                    }
                                ],
                                margin: [0, 0, 0, 10]
                            },
                            // Tabla de insumos del proveedor
                            {
                                table: 
                                {
                                    headerRows: 1,
                                    widths: ['*', 'auto', 'auto', 'auto'],
                                    body: generar_tabla_proveedor(nombreProveedor, insumos_por_proveedor[nombreProveedor])
                                },
                                layout: 
                                {
                                    fillColor: function (rowIndex) 
                                    {
                                        return (rowIndex % 2 === 0) ? '#F3F6F9' : null;
                                    },
                                    hLineWidth: function (i, node) 
                                    {
                                        return 0.5;
                                    },
                                    vLineWidth: function (i, node) 
                                    {
                                        return 0.5;
                                    },
                                    hLineColor: function (i, node) 
                                    {
                                        return '#E4E6EF';
                                    },
                                    vLineColor: function (i, node) 
                                    {
                                        return '#E4E6EF';
                                    }
                                },
                                margin: [0, 0, 0, 15]
                            }
                        ];
                    }).flat(),
                    {
                        canvas: 
                        [
                            {
                                type: 'line',
                                x1: 0,
                                y1: 0,
                                x2: 530,
                                y2: 0,
                                lineWidth: 1,
                                lineColor: '#E4E6EF'
                            }
                        ],
                        margin: [0, 0, 0, 15]
                    },
                    {
                        text: 'Detalle de reservas',
                        style: 'subtitulo',
                        margin: [0, 10, 0, 5]
                    },
                    {
                        table: 
                        {
                            headerRows: 1,
                            widths: ['auto', '*', 'auto', 'auto', 'auto', 'auto'],
                            body: tabla_datos
                        },
                        layout: 
                        {
                            fillColor: function (rowIndex) 
                            {
                                return (rowIndex % 2 === 0) ? '#F3F6F9' : null;
                            },
                            hLineWidth: function (i, node) 
                            {
                                return 0.5;
                            },
                            vLineWidth: function (i, node) 
                            {
                                return 0.5;
                            },
                            hLineColor: function (i, node) 
                            {
                                return '#E4E6EF';
                            },
                            vLineColor: function (i, node) 
                            {
                                return '#E4E6EF';
                            }
                        }
                    }
                ],

                // Footer en todas las páginas
                footer: function(currentPage, pageCount) 
                {
                    return {
                        columns: 
                        [
                            {
                                text: `© ${new Date().getFullYear()} DHONOR - Sistema de Gestión de Inventarios`,
                                style: 'footerText'
                            },
                            {
                                text: `Página ${currentPage} de ${pageCount}`,
                                style: 'footerText',
                                alignment: 'right'
                            }
                        ],
                        margin: [40, 10, 40, 20]
                    };
                },
                // Estilos del documento
                styles: 
                {
                    // Estilos del Header
                    headerEmpresa: 
                    {
                        fontSize: 20,
                        bold: true,
                        color: '#0048bc'
                    },
                    headerTitulo: 
                    {
                        fontSize: 12,
                        bold: true,
                        color: '#181C32',
                        margin: [0, 2, 0, 0]
                    },
                    headerInfo: 
                    {
                        fontSize: 10,
                        color: '#7E8299',
                        margin: [0, 1, 0, 0]
                    },
                    
                    // Estilos del Footer
                    footerText: 
                    {
                        fontSize: 9,
                        color: '#7E8299'
                    },
                    
                    // Estilos del contenido
                    infoReporte: 
                    {
                        fontSize: 13,
                        bold: true,
                        color: '#0048bc'
                    },
                    header: 
                    {
                        fontSize: 24,
                        bold: true,
                        color: '#181C32'
                    },
                    empresa: 
                    {
                        fontSize: 28,
                        bold: true,
                        color: '#0048bc'
                    },
                    subheader: 
                    {
                        fontSize: 14,
                        margin: [0, 0, 0, 5],
                        color: '#7E8299'
                    },
                    subtitulo: 
                    {
                        fontSize: 16,
                        bold: true,
                        color: '#181C32'
                    },
                    proveedorTitulo: 
                    {
                        fontSize: 14,
                        bold: true,
                        color: '#0048bc',
                        background: '#F3F6F9'
                    },
                    info: 
                    {
                        fontSize: 13,
                        bold: true,
                        color: '#0048bc'
                    },
                    infoLabel: 
                    {
                        fontSize: 12,
                        bold: true,
                        color: '#181C32'
                    },
                    infoValue: 
                    {
                        fontSize: 12,
                        color: '#0048bc'
                    },
                    tableHeader: 
                    {
                        fontSize: 12,
                        bold: true,
                        alignment: 'center'
                    },
                    tableCell: 
                    {
                        fontSize: 11
                    },
                    skuText: 
                    {
                        fontSize: 9,
                        color: '#7E8299'
                    }
                }
            };

            pdfMake.createPdf(docDefinition).open();
            toastr.success('Reporte generado correctamente');
        }
    }
});


var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        ordenes_venta: [],
        clientes: [],
        almacenes: [],
        estados_orden: [],
        productos: [],
        total_de_resultados: 0,
        cantidades_registros: [5, 10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        total_de_paginas: 1,
        // Datos para la orden de venta
        FOLIO_ORDEN: '',
        ID_ALMACEN: '',
        ID_CLIENTE: '',
        FECHA_ORDEN: '',
        FECHA_EVENTO: '',
        FECHA_PROMESA: '',
        FECHA_BRINDIS: '',
        OBSERVACIONES: '',
    },

    mounted: async function()
    {
        await this.get_all_ordenes_venta();
        await this.get_clientes();
        await this.get_almacenes();
        await this.get_estados_orden();
    },

    methods:
    {
        get_all_ordenes_venta: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = appSearch.busqueda;
            let pagina = this.pagina_actual;
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando órdenes de venta...");
            
            let url = GLOBAL_APISERVER + `/private/dhonor/ventas/ordenes_venta/?cantidad=${cantidad}&pagina=${pagina}&fecha_inicio=${appSearch.fecha_inicio}&fecha_fin=${appSearch.fecha_fin}`;
            if(busqueda && busqueda.trim() !== '') 
            {
                url += `&busqueda=${encodeURIComponent(busqueda.trim())}`;
            }
            
            let response = await axios.get(url);
            
            if(response.data.response == "success")
            {
                this.ordenes_venta = response.data.data;
                this.total_de_resultados = response.data.total_registros || this.ordenes_venta.length;
                this.total_de_paginas = response.data.total_paginas || 1;
                appSearch.total_de_resultados = this.total_de_resultados;
            }
            else
            {
                console.error('Error en la respuesta:', response.data);
            }
            desbloquear_elemento();
        },

        get_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/ventas/clientes/?cantidad=1000');
            
            if(response.data.response == "success")
            {
                this.clientes = response.data.data;
            }
        },

        get_estados_orden: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/ventas/estados_orden/');
            
            if(response.data.response == "success")
            {
                this.estados_orden = response.data.data;
            }
        },
        get_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/almacenes/?cantidad=1000');
            
            if(response.data.response == "success")
            {
                this.almacenes = response.data.data;
                console.log('Almacenes cargados:', this.almacenes);
            }
            else
            {
                console.error('Error cargando almacenes:', response.data);
            }
        },

        cambiar_cantidad_registros: function () 
        {
            this.pagina_actual = 1;
            this.get_all_ordenes_venta();
        },

        ir_pagina_anterior: function ()
        {
            if (this.pagina_actual > 1) 
            {
                this.pagina_actual--;
                this.get_all_ordenes_venta();
            }
        },

        ir_pagina_siguiente: function () 
        {
            if (this.pagina_actual < this.total_de_paginas) 
            {
                this.pagina_actual++;
                this.get_all_ordenes_venta();
            }
        },

        ir_primera_pagina: function () 
        {
            if (this.pagina_actual > 1) 
            {
                this.pagina_actual = 1;
                this.get_all_ordenes_venta();
            }
        },

        ir_ultima_pagina: function () 
        {
            if (this.pagina_actual < this.total_de_paginas) 
            {
                this.pagina_actual = this.total_de_paginas;
                this.get_all_ordenes_venta();
            }
        },

        show_modal_editar: async function(id_orden)
        {
            appModal.opcion = "editar";
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando orden de venta...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/ordenes_venta/get_orden/?id=${id_orden}`);
            
            if(response.data.response == "success")
            {
                let orden = response.data.data;
                appModal.ID_ORDEN_VENTA = orden.ID_ORDEN_VENTA;
                appModal.FOLIO_ORDEN = orden.FOLIO_ORDEN;
                appModal.ID_ALMACEN = orden.ID_ALMACEN;
                appModal.ID_CLIENTE = orden.ID_CLIENTE;
                appModal.FECHA_ORDEN = orden.FECHA_ORDEN;
                appModal.FECHA_EVENTO = orden.FECHA_EVENTO || '';
                appModal.FECHA_PROMESA = orden.FECHA_PROMESA || '';
                appModal.FECHA_BRINDIS = orden.FECHA_BRINDIS || '';
                appModal.OBSERVACIONES = orden.OBSERVACIONES || '';
                appModal.estado_orden_texto = orden.ESTADO_ORDEN || 'PLANIFICADO';
                await appModal.get_clientes();
                await appModal.get_almacenes();
                $("#modal-titulo").html('Editar orden de venta');
                setTimeout(function() {
                    $("#vue-modal-insertar-editar").modal('show');
                }, 100);
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },
        /* No se ha creadp vista de detalles por ahora
        ver_detalles: async function(id_orden)
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando detalles...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/ordenes_venta/get_orden/?id=${id_orden}`);
            
            if(response.data.response == "success")
            {
                let orden = response.data.data;
                let detalles = `
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Folio:</strong> ${orden.FOLIO_ORDEN}<br>
                            <strong>Cliente:</strong> ${orden.NOMBRE_CLIENTE} (${orden.FOLIO_CLIENTE})<br>
                            <strong>Fecha Orden:</strong> ${this.formatear_fecha(orden.FECHA_ORDEN)}<br>
                            <strong>Fecha Evento:</strong> ${orden.FECHA_EVENTO ? this.formatear_fecha(orden.FECHA_EVENTO) : 'Sin fecha'}<br>
                        </div>
                        <div class="col-md-6">
                            <strong>Estado:</strong> ${orden.ESTADO_ORDEN}<br>
                            <strong>Teléfono:</strong> ${orden.TELEFONO_PRINCIPAL || 'No disponible'}<br>
                            <strong>Email:</strong> ${orden.EMAIL || 'No disponible'}<br>
                            <strong>Dirección:</strong> ${orden.DIRECCION || 'No disponible'}<br>
                        </div>
                    </div>
                `;
                
                if(orden.OBSERVACIONES)
                {
                    detalles += `<div class="row mt-3"><div class="col-12"><strong>Observaciones:</strong><br>${orden.OBSERVACIONES}</div></div>`;
                }

                Swal.fire(
                {
                    title: 'Detalles de la Orden',
                    html: detalles,
                    width: '600px',
                    showCloseButton: true,
                    showConfirmButton: false
                });
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },*/
        ver_detalles: function(id_orden)
        {
            window.location.href = `?view=dhonor_ventas-detalles-ordenes-ventas&id_orden=${id_orden}`;
        },

        eliminar_registro: function(id_orden)
        {
            Swal.fire(
            {
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(async (result) => 
            {
                if (result.isConfirmed) 
                {
                    bloquear_elemento('body', '#000000', 0.2, null, "Eliminando orden de venta...");
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/delete_orden/?id=' + id_orden);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_all_ordenes_venta();
                    }
                    else
                    {
                        toastr.error(response.data.title);
                    }
                    desbloquear_elemento();
                }
            });
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha) return '';
            const date = new Date(fecha);
            return date.toLocaleDateString('es-MX');
        },

        formatear_fecha_segura(fecha) 
        {
            if (!fecha) return '';
            const partes = fecha.split('-'); // ["YYYY","MM","DD"]
            return `${partes[2]}/${partes[1]}/${partes[0]}`; // "DD/MM/YYYY"
        },
        obtener_clase_estado: function(estado)
        {
            switch(estado)
            {
                case 'PLANIFICADO':
                    return 'badge-warning';
                case 'CONFIRMADO':
                    return 'badge-primary';
                case 'FABRICADA':
                    return 'badge-info';
                case 'ENTREGADO':
                    return 'badge-success';
                case 'CANCELADO':
                    return 'badge-danger';
                default:
                    return 'badge-secondary';
            }
        },

        confirmar_orden: async function(id_orden_venta)
        {
            try
            {
                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/confirmar_orden/', {
                    ID_ORDEN_VENTA: id_orden_venta
                });

                if(response.data.response === "success")
                {
                    toastr.success(response.data.message);
                    this.get_all_ordenes_venta();
                }
                else
                {
                    toastr.error(response.data.message);
                }
            }
            catch(error)
            {
                toastr.error('Error al confirmar la orden: ' + error.message);
            }
        },

        marcar_fabricada: async function(id_orden_venta)
        {
            try
            {
                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/marcar_fabricada/', {
                    ID_ORDEN_VENTA: id_orden_venta
                });

                if(response.data.response === "success")
                {
                    toastr.success(response.data.message);
                    this.get_all_ordenes_venta();
                }
                else
                {
                    toastr.error(response.data.message);
                }
            }
            catch(error)
            {
                toastr.error('Error al marcar como fabricada: ' + error.message);
            }
        },

        marcar_entregada: async function(id_orden_venta)
        {
            try
            {
                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/marcar_entregada/', {
                    ID_ORDEN_VENTA: id_orden_venta
                });

                if(response.data.response === "success")
                {
                    toastr.success(response.data.message);
                    this.get_all_ordenes_venta();
                }
                else
                {
                    toastr.error(response.data.message);
                }
            }
            catch(error)
            {
                toastr.error('Error al marcar como entregada: ' + error.message);
            }
        },

        cancelar_orden: async function(id_orden_venta, motivo = null)
        {
            try
            {
                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/cancelar_orden/', {
                    ID_ORDEN_VENTA: id_orden_venta,
                    MOTIVO_CANCELACION: motivo
                });

                if(response.data.response === "success")
                {
                    toastr.success(response.data.message);
                    this.get_all_ordenes_venta();
                }
                else
                {
                    toastr.error(response.data.message);
                }
            }
            catch(error)
            {
                toastr.error('Error al cancelar la orden: ' + error.message);
            }
        },

        mostrar_modal_confirmar_orden: function(id_orden_venta)
        {
            Swal.fire({
                title: '¿Confirmar orden?',
                text: 'Esta acción marcará la orden como confirmada y lista para fabricar',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, confirmar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#3699FF'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.confirmar_orden(id_orden_venta);
                }
            });
        },

        mostrar_modal_marcar_fabricada: function(id_orden_venta)
        {
            Swal.fire({
                title: '¿Marcar como fabricada?',
                text: 'Esta acción consumirá los insumos reservados y marcará la orden como fabricada',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, marcar como fabricada',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#1BC5BD'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.marcar_fabricada(id_orden_venta);
                }
            });
        },

        mostrar_modal_marcar_entregada: function(id_orden_venta)
        {
            Swal.fire({
                title: '¿Marcar como entregada?',
                text: 'Esta acción registrará la salida de inventario y marcará la orden como entregada',
                icon: 'success',
                showCancelButton: true,
                confirmButtonText: 'Sí, marcar como entregada',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#1BC5BD'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.marcar_entregada(id_orden_venta);
                }
            });
        },

        mostrar_modal_cancelar_orden: function(id_orden_venta)
        {
            Swal.fire({
                title: '¿Cancelar orden?',
                text: 'Esta acción liberará los insumos reservados y cancelará la orden',
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: 'Sí, cancelar',
                cancelButtonText: 'No cancelar',
                confirmButtonColor: '#F64E60',
                input: 'textarea',
                inputPlaceholder: 'Motivo de cancelación (opcional)',
                inputValidator: (value) => {
                    return new Promise((resolve) => {
                        resolve();
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.cancelar_orden(id_orden_venta, result.value);
                }
            });
        },
        gestionar_entregas: function(id_orden_venta)
        {
            window.location.href = `./?view=dhonor_ventas-gestion-entregas&id_orden_venta=${id_orden_venta}`;
        },

        imprimir_orden: async function(id_orden_venta, folio_orden)
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando datos de la orden...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/ordenes_venta/get_orden_completa/?id=${id_orden_venta}`);
            
            if(response.data.response === "success")
            {
                appModalImprimir.orden_data = response.data.data;
                appModalImprimir.generar_html_orden();
                $("#vue-modal-imprimir-orden").modal('show');
            }
            else
            {
                toastr.error('Error al cargar los datos de la orden');
            }
            desbloquear_elemento();
        },

        ver_reporte_insumos_orden: async function(id_orden_venta)
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Generando reporte de insumos...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/reservas_orden/get_reserva/?id_orden=${id_orden_venta}`);
            
            if(response.data.response === "success")
            {
                if(!response.data.data || response.data.data.length === 0)
                {
                    toastr.warning('Esta orden no tiene insumos reservados');
                    desbloquear_elemento();
                    return;
                }
                
                appSearch.generar_pdf_reporte(response.data.data, true);
            }
            else
            {
                toastr.error(response.data.title || 'Error al obtener los datos');
            }
            
            desbloquear_elemento();
        }
    }
});

var appModal = new Vue(
{
    el: '#vue-modal-insertar-editar',
    data: 
    {
        opcion: "",
        ID_ORDEN_VENTA: null,
        FOLIO_ORDEN: '',
        ID_ALMACEN: '',
        ID_CLIENTE: '',
        FECHA_ORDEN: '',
        FECHA_EVENTO: '',
        FECHA_PROMESA: '',
        FECHA_BRINDIS: '',
        OBSERVACIONES: '',
        clientes: [],
        almacenes: [],
        estado_orden_texto: 'PLANIFICADO'
    },
    mounted: function () 
    {
    },
    methods: 
    {
        limpiar_campos: function () 
        {
            this.ID_ORDEN_VENTA = null;
            this.FOLIO_ORDEN = '';
            this.ID_ALMACEN = '';
            this.ID_CLIENTE = '';
            this.FECHA_ORDEN = "";
            this.FECHA_EVENTO = '';
            this.FECHA_PROMESA = '';
            this.FECHA_BRINDIS = '';
            this.OBSERVACIONES = '';
            this.estado_orden_texto = 'PLANIFICADO';
        },

        get_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/ventas/clientes/?cantidad=1000');
            
            if(response.data.response == "success")
            {
                this.clientes = response.data.data;
            }
        },
        get_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/almacenes/?cantidad=1000');
            
            if(response.data.response == "success")
            {
                this.almacenes = response.data.data;
                console.log('Almacenes cargados (modal):', this.almacenes);
            }
            else
            {
                console.error('Error cargando almacenes (modal):', response.data);
            }
        },

        guardar: async function()
        {
            if(!this.FOLIO_ORDEN)
            {
                toastr.error('Por favor completa el folio de la orden');
                return;
            }

            if(!this.ID_ALMACEN)
            {
                toastr.error('Por favor selecciona un almacén');
                return;
            }

            if(!this.ID_CLIENTE)
            {
                toastr.error('Por favor selecciona un cliente');
                return;
            }

            if(!this.FECHA_ORDEN)
            {
                toastr.error('Por favor completa la fecha de la orden');
                return;
            }

            let send_data = 
            {
                ID_ORDEN_VENTA: this.ID_ORDEN_VENTA,
                ID_ALMACEN: this.ID_ALMACEN,
                ID_CLIENTE: this.ID_CLIENTE,
                FECHA_ORDEN: this.FECHA_ORDEN,
                FECHA_EVENTO: this.FECHA_EVENTO || null,
                FECHA_PROMESA: this.FECHA_PROMESA || null,
                FECHA_BRINDIS: this.FECHA_BRINDIS || null,
                OBSERVACIONES: this.OBSERVACIONES || null
            };

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando orden de venta...");

            let response;
            if(this.opcion == "insertar")
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/insert_orden/', send_data);
            }
            else if(this.opcion == "editar")
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/update_orden/', send_data);
            }

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                $("#vue-modal-insertar-editar").modal('hide');
                app.get_all_ordenes_venta();
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        }
    }
});


var appModalReportes = new Vue(
{
    el: '#vue-modal-reportes',
    vuetify: new Vuetify(),
    data: 
    {
        fecha_inicio: '',
        fecha_fin: '',
        generando_reporte: false,
        mensaje_error: '',
        ventas_excel: [],
        formato_salida: 'excel'
    },
    mounted: function () 
    {
        const hoy = new Date();
        const inicio_mes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
        
        this.fecha_inicio = this.formatear_fecha(inicio_mes);
        this.fecha_fin = this.formatear_fecha(hoy);
        
        $('#vue-modal-reportes').on('hidden.bs.modal', () => {
            this.limpiar_campos();
        });
    },
    methods: 
    {
        formatear_fecha: function(fecha) {
            return fecha.toISOString().split('T')[0];
        },
        
        validar_fechas: function() {
            this.mensaje_error = '';
            
            if (!this.fecha_inicio) {
                this.mensaje_error = 'La fecha de inicio es requerida';
                return false;
            }
            
            if (!this.fecha_fin) {
                this.mensaje_error = 'La fecha final es requerida';
                return false;
            }
            
            const fecha_inicio_obj = new Date(this.fecha_inicio);
            const fecha_fin_obj = new Date(this.fecha_fin);
            
            if (fecha_inicio_obj > fecha_fin_obj) {
                this.mensaje_error = 'La fecha de inicio no puede ser mayor a la fecha final';
                return false;
            }
            
            return true;
        },
        
        generar_reporte: async function () {
            if (!this.validar_fechas()) {
                toastr.error(this.mensaje_error);
                return;
            }

            let th = this;
            this.generando_reporte = true;

            toastr.info('Generando reporte, por favor espere...');

            bloquear_elemento('body', '#000000', 0.2, null, "Generando reporte de ventas...");
            
            try {
                let url = GLOBAL_APISERVER + '/private/dhonor/ventas/reportes/generar_reporte_ventas/' +
                          '?fecha_inicio=' + this.fecha_inicio + 
                          '&fecha_fin=' + this.fecha_fin;

                await axios.get(url).then(async function(response) {
                    if (response.data.response === "success") {
                        th.ventas_excel = response.data.data;

                        th.$nextTick(async function() {
                            let table =  document.getElementById('tabla-reporte-ventas');
                            if (!table) {
                                toastr.error('No se encontró la tabla de reporte para exportar.');
                                return;
                            }

                            const fechaActualStr = th.obtener_fecha_actual();
                            const nombreArchivo = `reporte_ventas_${fechaActualStr}.xlsx`;

                            await TableToExcel.convert(table, {
                                name: nombreArchivo,
                                sheet: {
                                    name: 'Ventas'
                                }
                            });
                            toastr.success('Reporte generado con éxito');

                        })
                        
                    } else {
                        toastr.error('Error al generar reporte: ' + response.data.message);
                    }
                });
            } catch (error) {
                toastr.error('Ocurrió un error al generar el reporte: ' + (error.message || 'Error desconocido'));
            } finally {
                this.generando_reporte = false;
                desbloquear_elemento();
            }
        },
        
        limpiar_campos: function() {
            const hoy = new Date();
            const inicio_mes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
            
            this.fecha_inicio = this.formatear_fecha(inicio_mes);
            this.fecha_fin = this.formatear_fecha(hoy);
            this.mensaje_error = '';
            this.ventas_excel = [];
            this.generando_reporte = false;
        },
        
        formatear_fecha_display: function(fecha_str) {
            if (!fecha_str) return '';
            const fecha = new Date(fecha_str);
            return fecha.toLocaleDateString('es-MX');
        },
        
        obtener_fecha_actual: function() {
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear();
            const hora = fechaActual.getHours().toString().padStart(2, '0');
            const minutos = fechaActual.getMinutes().toString().padStart(2, '0');
            return `${dia}-${mes}-${anio}_${hora}h${minutos}m`;
        },
        
        cerrar_modal: function() {
            $("#vue-modal-reportes").modal("hide");
        }
    }
});

var appModalImprimir = new Vue(
{
    el: '#vue-modal-imprimir-orden',
    data: 
    {
        orden_imprimir: '',
        orden_data: null
    },
    mounted: function() 
    {
    },
    methods: 
    {
        generar_html_orden: function() 
        {
            if(!this.orden_data)
            {
                this.orden_imprimir = 'No hay datos para mostrar';
                return;
            }
            
            const orden = this.orden_data.orden;
            const detalles = this.orden_data.detalles || [];
            
            const folio = orden.FOLIO_ORDEN;
            const fecha_orden = orden.FECHA_ORDEN;
            const fecha_evento = orden.FECHA_EVENTO;
            const observaciones = orden.OBSERVACIONES;
            const cliente_nombre = orden.NOMBRE_CLIENTE;
            const cliente_folio = orden.FOLIO_CLIENTE;
            const almacen_nombre = orden.NOMBRE_ALMACEN;
            const estado_orden = orden.ESTADO_ORDEN;
            
            let total_orden = 0;
            detalles.forEach(detalle => {
                total_orden += parseFloat(detalle.SUBTOTAL || 0);
            });
            
            const formatear_fecha_ticket = function(fecha) 
            {
                if(!fecha) return '';
                const partes = fecha.split('-');
                return `${partes[2]}/${partes[1]}/${partes[0]}`;
            };

            const formatear_hora = function() 
            {
                const ahora = new Date();
                return ahora.toLocaleTimeString('es-MX', 
                {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            };
            
            let html = `
                <div class="reporte" id="ticket" style="color: black!important; font-weight: 600!important;">
                    <div class="" style="max-width: 500px; margin: 0 auto;">
                        <center>
                            <div class="" style="text-align: -webkit-center; margin-top:0;">
                                <p style="margin: 1px 0;"><h2 style="font-size: 22px;">D'Honor</h2></p>
                                <p style="margin: 1px 0; font-size: 16px;">Vestidos de Novia</p>
                                <p style="margin: 1px 0; font-size: 16px;">${almacen_nombre || 'Sucursal Principal'}</p>
                                <p style="margin: 2px 0;">
                                    <span style="float: left; font-size: 15px;">Folio: ${folio || 'Sin folio'}</span>
                                    <span style="float: center; font-size: 15px;">${formatear_hora()}</span>
                                    <span style="float: right; font-size: 15px; padding-right:3px;">${formatear_fecha_ticket(fecha_orden)}</span>
                                </p>
                                <p style="margin: 1px 0; font-size: 14px; text-align: left;">
                                    <strong>Cliente:</strong> ${cliente_nombre || 'Sin cliente'}<br>
                                    ${cliente_folio ? `<strong>Folio:</strong> ${cliente_folio}<br>` : ''}
                                    <strong>Estado:</strong> ${estado_orden || 'PENDIENTE'}
                                </p>
                            </div>
                        </center>
            `;
                        
            html += `
                <table class="" style="border-collapse: collapse; border-top: solid 1.5px #ABABAB; border-bottom: solid 1.5px #ABABAB; width: 100%; max-width: 500px; font-size: 14px">
                    <tr style="vertical-align:top;">
                        <th width="8%" style="text-align:left;"> # </th>
                        <th width="42%" style="text-align:left;">Persona/Producto</th>
                        <th width="18%" style="text-align:center;">Precio</th>
                        <th width="12%" style="text-align:center;">Cant.</th>
                        <th width="20%" style="text-align:right; padding-right:3px;">Total</th>
                    </tr> 
            `;
            
            if(detalles.length > 0) 
            {
                detalles.forEach((detalle, index) => 
                {
                    index++;
                    html += `
                        <tr style="vertical-align:top;">
                            <td style="text-align:left;">${index}</td>
                            <td style="text-align:left;">
                                <strong>${detalle.NOMBRE_COMPLETO || 'Sin nombre'}</strong><br>
                                <span style="font-size: 12px;">${detalle.NOMBRE_PRODUCTO || 'Sin producto'}`;
                    
                    if(detalle.TALLA) 
                    {
                        html += ` - Talla: ${detalle.TALLA}`;
                    }
                    
                    html += `</span>`;
                    
                    html += `
                            </td>
                            <td style="text-align:center;">$ ${parseFloat(detalle.PRECIO_UNITARIO || 0).toFixed(2)}</td>
                            <td style="text-align:center;">${detalle.CANTIDAD || 0}</td>
                            <td style="text-align:right; padding-right: 3px;"> 
                                $ ${parseFloat(detalle.SUBTOTAL || 0).toFixed(2)}`;
                    
                    if(detalle.PRECIO_ADICIONAL && parseFloat(detalle.PRECIO_ADICIONAL) > 0) 
                    {
                        html += `<br><span style="font-size: 11px; color: #666;">+ $${parseFloat(detalle.PRECIO_ADICIONAL).toFixed(2)}</span>`;
                    }
                    
                    html += `
                            </td>
                        </tr>
                    `;
                });
            } 
            else 
            {
                html += `
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px; color: #666;">No hay personas agregadas</td>
                    </tr>
                `;
            }
            
            html += `
                </table>   
    
                <div class="info_subtotal" style="max-width: 500px; font-size: 15px; text-align: right; ">
                    <div class="col-12" style="margin-right: 1px; ">
                        <b>Subtotal:</b> $${total_orden.toFixed(2)}
                    </div>
                </div>
                
                <div class="info_subtotal" style="max-width: 500px; font-size: 15px; text-align: right; border-top: solid 1.5px #ABABAB;">
                    <b>Total:</b> $${total_orden.toFixed(2)}
                </div> 
                
                <div class="col-12" style="margin-right: 1px; border-top: solid 1.5px #ABABAB; text-align: center !important;">
                    <strong>Método de pago:</strong> Por confirmar<br>
                </div>
            </div>
            
            ${fecha_evento ? `
            <div style="text-align: center; margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 3px;">
                <strong>Fecha Evento:</strong> ${formatear_fecha_ticket(fecha_evento)}
            </div>
            ` : ''}
            
            ${observaciones ? `
            <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-radius: 3px; font-size: 12px;">
                <strong>Observaciones:</strong><br>
                ${observaciones}
            </div>
            ` : ''}
            
            <div style="text-align:center;">
                <br>
                <p style="font-size:15px"> ORD: ${folio || 'Sin folio'}</p>
                <br>
                <h3 style="font-size:15px">¡GRACIAS POR SU PREFERENCIA!</h3>
                <p style="font-size:12px; color: #666;">D'Honor - Vestidos de Novia</p>
            </div>
        </div>
            `;
            
            this.orden_imprimir = html;
        },

        ejecutar_impresion: async function() 
        {
            await $('#orden_imprimir').printThis(
            {
                importCSS: false,
                importStyle: true,
                printContainer: true,
                pageTitle: `Orden de Venta - ${this.orden_data.orden.FOLIO_ORDEN}`,
                header: null,
                footer: null,
                loadCSS:
                [
                    "https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
                ],
                printDelay: 1000,
                base: false,
                removeInline: false,
                removeInlineSelector: "*",
                formValues: true,
                canvas: false,
                doctypeString: '<!DOCTYPE html>',
                removeScripts: false,
                copyTagClasses: false,
                style: `
                    @media print 
                    {
                        body { margin: 0 !important; padding: 0 !important; }
                        .reporte { max-width: 500px !important; margin: 0 auto !important; }
                        #ticket { max-width: 500px !important; margin: 0 auto !important; }
                        table { max-width: 500px !important; }
                        .info_subtotal { max-width: 500px !important; }
                    }
                `
            });
            
            $("#vue-modal-imprimir-orden").modal('hide');
        }
    }
});
