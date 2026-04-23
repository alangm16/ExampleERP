axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: "",
        filtro_status: "",
        filtro_categoria: "",
        filtro_prioridad: "",
        status_opciones: []
    },

    async mounted()
    {
        if (typeof window.appSearch === 'undefined' || !window.appSearch) window.appSearch = {};
        if (typeof appSearch.busqueda === 'undefined') appSearch.busqueda = "";
        if (typeof appSearch.filtro_status === 'undefined') appSearch.filtro_status = "";
        if (typeof appSearch.filtro_categoria === 'undefined') appSearch.filtro_categoria = "";
        if (typeof appSearch.filtro_prioridad === 'undefined') appSearch.filtro_prioridad = "";

        this.status_opciones = [
                                    'Cotizacion',
                                    'En preparacion',
                                    //'Surtido',
                                    'Facturado',
                                    'Empacado',
                                    'Enviado',
                                    'Cancelada'
                                ];

        this.filtro_status = appSearch.filtro_status || "";
        this.filtro_categoria = appSearch.filtro_categoria || "";
        this.filtro_prioridad = appSearch.filtro_prioridad || "";
    },

    methods:
    {
        ejecutar_busqueda: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.pagina_actual = 1;
            await app.filtrar_pedidos();
            desbloquear_elemento('body');
        },

        set_filtro: function(status)
        {
            this.filtro_status = status;
            this.ejecutar_busqueda();
        },

        on_filtro_change(nombre, evt)
        {
            const val = (evt && evt.target) ? String(evt.target.value || '') : String(this[`filtro_${nombre}`] || '');
            this[`filtro_${nombre}`] = val;

            if (nombre === 'status') appSearch.filtro_status = val;
            if (nombre === 'categoria') appSearch.filtro_categoria = val;
            if (nombre === 'prioridad') appSearch.filtro_prioridad = val;
            if (window.app && typeof app.filtrar_pedidos === 'function') app.filtrar_pedidos();
        },

        aplicar_filtros()
        {
            appSearch.filtro_status = this.filtro_status || "";
            appSearch.filtro_categoria = this.filtro_categoria || "";
            appSearch.filtro_prioridad = this.filtro_prioridad || "";
            if (window.app && typeof app.filtrar_pedidos === 'function') app.filtrar_pedidos();
        },

        limpiar_filtros()
        {
            this.filtro_status = "";
            this.filtro_categoria = "";
            this.filtro_prioridad = "";
            appSearch.filtro_status = "";
            appSearch.filtro_categoria = "";
            appSearch.filtro_prioridad = "";
            if (window.app && typeof app.filtrar_pedidos === 'function') app.filtrar_pedidos();
        }
    }
});

$('[data-toggle="tooltip"]').tooltip({
    placement: 'top',
    fallbackPlacement: [],
    html: true
});

var app = new Vue(
{
    el: '#vue-app_ventas_supervisor',
    data:
    {
        pedidos: [],
        omitidos: [],
        total_de_registros: 0,
        total_de_paginas: null,
        es_aproximado: false,
        pagina_actual: 1,
        has_more: false,
        next_page: null,
        prev_page: null,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 25,
        pedido_seleccionado: null,
        dropdownVisible: null,
        mensaje_sin_historial: '',
        snapshot: null,
        page_cache: {},

        page_totals: {},
        last_filters_key: "",
        filtro_status: "",
        filtro_categoria: "",
        filtro_prioridad: "",
        ordenar_por_prioridad: false,
    },

    mounted: function()
    {

        if(typeof appSearch === 'undefined' || !appSearch) window.appSearch = {};
        if(typeof appSearch.busqueda === 'undefined') appSearch.busqueda = "";
        if(typeof appSearch.filtro_status === 'undefined') appSearch.filtro_status = "";
        if(typeof appSearch.filtro_categoria === 'undefined') appSearch.filtro_categoria = "";
        if(typeof appSearch.filtro_prioridad === 'undefined') appSearch.filtro_prioridad = "";
        if(typeof appSearch.ordenar_por_prioridad === 'undefined') appSearch.ordenar_por_prioridad = false;

        this.filtrar_pedidos();
        document.addEventListener('click', (event) =>
        {
            if(!event.target.closest('.dropdown-toggle'))
            {
                this.dropdownVisible = null;
            }
        });
    },

    beforeDestroy()
    {
        document.removeEventListener('click', this.cerrar_dropdown_externo);
    },

    methods:
    {
        formatearFecha(fecha)
        {
            return fecha ? moment(fecha).format('DD/MM/YYYY HH:mm:ss') : '—';
        },

        toggle_dropdown: function(id, event = null)
        {
            if(event && event.stopPropagation) event.stopPropagation();
            this.dropdownVisible = this.dropdownVisible === id ? null : id;
        },

        cerrar_dropdown_externo: function(event)
        {
            if(!event.target.closest('.dropdown-menu') && !event.target.closest('.dropdown-toggle'))
            {
                this.dropdownVisible = null;
            }
        },

        ver_detalles: function(pedido)
        {
            this.dropdownVisible = null;
            modal_detalles_app.abrir_modal(pedido);
        },

        editar: function(pedido)
        {
            this.dropdownVisible = null;
            modal_editar_app.abrir_modal(pedido);
        },

        filtrar_pedidos: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando pedidos...");
            const permitidos = [10, 25, 50, 100];
            if(!permitidos.includes(this.cantidad_registros_elegida))
            {
                this.cantidad_registros_elegida = 10;
            }
            this.pagina_actual = 1;
            await this.solicitar_pagina(this.pagina_actual);
            desbloquear_elemento('body');
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando pedidos...");
            const permitidos = [10, 25, 50, 100];
            if(!permitidos.includes(this.cantidad_registros_elegida))
            {
                this.cantidad_registros_elegida = 10;
            }
            this.pagina_actual = 1;
            await this.solicitar_pagina(this.pagina_actual);
            desbloquear_elemento('body');
        },

        fetch_page: async function(pagina, background = false)
        {
            const per_page = this.cantidad_registros_elegida || 10;
            let query = `pagina=${pagina}&registros_pagina=${per_page}&prefetch_next=1`;
            if(this.snapshot) query += `&snapshot=${encodeURIComponent(this.snapshot)}`;
            const q = appSearch.busqueda ? appSearch.busqueda.trim() : "";
            const st = appSearch.filtro_status ? appSearch.filtro_status : "";
            const cat = appSearch.filtro_categoria ? appSearch.filtro_categoria : "";
            const pri = appSearch.filtro_prioridad ? appSearch.filtro_prioridad : "";
            const ordp = appSearch.ordenar_por_prioridad ? '1' : '';
            if(q !== "") query += `&busqueda=${encodeURIComponent(q)}`;
            if(st !== "") query += `&status=${encodeURIComponent(st)}`;
            if(cat !== "") query += `&categoria=${encodeURIComponent(cat)}`;
            if(pri !== "") query += `&prioridad=${encodeURIComponent(pri)}`;
            if(ordp !== "") query += `&ordenar_por_prioridad=1`;
            const resp = await axios.get(`${GLOBAL_APISERVER}/private/dabar/obten_pedidos/?${query}`, { validateStatus: () => true
            });
            const data = resp && resp.data ? resp.data : null;
            if(!data || data.response !== "success")
            {
                const msg = (data && data.message) ? data.message : "No se pudo obtener la información";
                if(!background) throw new Error(msg);
                return;
            }
            const pedidos = Array.isArray(data.data) ? data.data : [];
            pedidos.forEach(p =>
            {
                if(p.PRODUCTOS_TOTAL == null) p.PRODUCTOS_TOTAL = '0';
                else p.PRODUCTOS_TOTAL = String(p.PRODUCTOS_TOTAL);
                if(!Array.isArray(p.PRODUCTOS)) p.PRODUCTOS = [];
                if(!p.FOLIO_ANTERIOR) p.FOLIO_ANTERIOR = '-';
                if(!p.HORARIO_RECEPCION) p.HORARIO_RECEPCION = '-';
                if(!p.FECHA) p.FECHA = '-';
            });
            const total_str = String((data.total_de_resultados !== undefined && data.total_de_resultados !== null) ? data.total_de_resultados : '0');
            this.total_de_registros = total_str;
            appSearch.total_de_resultados = total_str;
            this.snapshot = data.snapshot || this.snapshot;
            this.total_de_paginas = Number(data.paginas || 1) || 1;
            this.es_aproximado = false;
            this.page_cache[pagina] = pedidos;
            this.page_totals[pagina] = '0';
            if(data.prefetch_next && data.prefetch_next.pagina && Array.isArray(data.prefetch_next.data))
            {
                const pn = data.prefetch_next.pagina;
                const pedidos_next = data.prefetch_next.data.map(p =>
                {
                    if(p.PRODUCTOS_TOTAL == null) p.PRODUCTOS_TOTAL = '0';
                    else p.PRODUCTOS_TOTAL = String(p.PRODUCTOS_TOTAL);
                    if(!Array.isArray(p.PRODUCTOS)) p.PRODUCTOS = [];
                    if(!p.FOLIO_ANTERIOR) p.FOLIO_ANTERIOR = '-';
                    return p;
                });
                this.page_cache[pn] = pedidos_next;
                this.page_totals[pn] = '0';
            }
            if(!background) this.set_page_from_cache(pagina);
        },

        set_page_from_cache: function(pagina)
        {
            const pedidos = this.page_cache[pagina] || [];
            this.pedidos = pedidos;
            this.pagina_actual = pagina;
            const total_pag = this.total_de_paginas || 1;
            this.has_more = pagina < total_pag;
            this.next_page = this.has_more ? (pagina + 1) : null;
            this.prev_page = (pagina > 1) ? (pagina - 1) : null;
            this.mensaje_sin_historial = pedidos.length === 0 ? 'Sin historial existente' : '';
        },

        mover_pagina: async function(dir)
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando pedidos...");
            let target = this.pagina_actual;
            if(dir === 'next')
            {
                if(!this.has_more)
                {
                    desbloquear_elemento('body');
                    return;
                }
                target = (this.next_page || (this.pagina_actual + 1));
            }
            else if(dir === 'prev')
            {
                if(this.pagina_actual <= 1)
                {
                    desbloquear_elemento('body');
                    return;
                }
                target = (this.prev_page || (this.pagina_actual - 1));
            }
            else if(typeof dir === 'number')
            {
                if(dir < 1)
                {
                    desbloquear_elemento('body');
                    return;
                }
                target = dir;
            }
            await this.solicitar_pagina(target);
            desbloquear_elemento('body');
        },

        solicitar_pagina: async function(pagina)
        {
            const per_page = this.cantidad_registros_elegida || 10;
            let query = `pagina=${encodeURIComponent(pagina)}&registros_pagina=${encodeURIComponent(per_page)}`;
            const q = (appSearch && appSearch.busqueda) ? appSearch.busqueda.trim() : "";
            const st = (appSearch && appSearch.filtro_status) ? appSearch.filtro_status : "";
            const cat = (appSearch && appSearch.filtro_categoria) ? appSearch.filtro_categoria : "";
            const pri = (appSearch && appSearch.filtro_prioridad) ? appSearch.filtro_prioridad : "";
            const ordp = (appSearch && appSearch.ordenar_por_prioridad) ? '1' : '';
            if(q !== "") query += `&busqueda=${encodeURIComponent(q)}`;
            if(st !== "") query += `&status=${encodeURIComponent(st)}`;
            if(cat !== "") query += `&categoria=${encodeURIComponent(cat)}`;
            if(pri !== "") query += `&prioridad=${encodeURIComponent(pri)}`;
            if(ordp !== "") query += `&ordenar_por_prioridad=1`;
            const resp = await axios.get(`${GLOBAL_APISERVER}/private/dabar/obten_pedidos/?${query}`, { validateStatus: () => true
            });
            const data = resp && resp.data ? resp.data : null;
            if(!data || data.response !== "success")
            {
                this.pedidos = [];
                this.omitidos = [];
                this.total_de_registros = '0';
                this.total_de_paginas = 1;
                this.pagina_actual = 1;
                this.has_more = false;
                this.next_page = null;
                this.prev_page = null;
                this.mensaje_sin_historial = 'Sin historial existente';
                const msg = (data && data.message) ? data.message : "No se pudo obtener la información";
                global_crear_swalfire_sin_accion('Error', msg, 'error', "¡Entendido!");
                return;
            }
            const pedidos = Array.isArray(data.data) ? data.data : [];
            pedidos.forEach(p =>
            {
                if(p.PRODUCTOS_TOTAL == null) p.PRODUCTOS_TOTAL = '0';
                else p.PRODUCTOS_TOTAL = String(p.PRODUCTOS_TOTAL);
                if(!Array.isArray(p.PRODUCTOS)) p.PRODUCTOS = [];
                if(!p.FOLIO_ANTERIOR) p.FOLIO_ANTERIOR = '-';
                if(!p.HORARIO_RECEPCION) p.HORARIO_RECEPCION = '-';
                if(!p.FECHA) p.FECHA = '-';
            });
            this.pedidos = pedidos;
            this.omitidos = [];
            const total_str = String((data.total_de_resultados !== undefined && data.total_de_resultados !== null) ? data.total_de_resultados : '0');
            this.total_de_registros = total_str;
            appSearch.total_de_resultados = total_str;
            this.total_de_paginas = Number(data.paginas || 1) || 1;
            this.pagina_actual = Number(data.pagina || pagina) || pagina;
            this.es_aproximado = false;
            this.has_more = this.pagina_actual < this.total_de_paginas;
            this.next_page = this.has_more ? (this.pagina_actual + 1) : null;
            this.prev_page = this.pagina_actual > 1 ? (this.pagina_actual - 1) : null;
            this.mensaje_sin_historial = this.pedidos.length === 0 ? 'Sin historial existente' : '';
        },
    }
});


var modal_detalles_app = new Vue(
{
    el: '#vue-modal-detalles',
    data:
    {
        modal_visible: false,
        pedido_seleccionado:
        {
            ID: null,
            FOLIO_MICROSIP: '',
            NOMBRE_CLIENTE: '',
            CALLE: '',
            NUM_EXTERIOR: '',
            COLONIA: '',
            CIUDAD: '',
            ESTADO: '',
            CODIGO_POSTAL: '',
            NOTA: '',
            DESCRIPCION: '',
            PRIORIDAD: '',
            STATUS: '',
            FECHA: '',
            HORARIO_RECEPCION: '',
            FECHA_ACTUALIZACION: '',
            PRODUCTOS: [],
            OMITIDOS: [],
            HISTORIAL_FOLIOS: [],
            CANCELADO: 0,
            PEDIDO_WEB: null
        },
        editando_notas: false,
        descripcion_temporal: '',

        STATUS_MAP:
        {
            Cotizacion:
            {
                title: "Cotización",
                description: "Pedido registrado para cotización.",
                icon: "flaticon-clipboard"
            },
            Pedido:
            {
                title: "Pedido",
                description: "Preparando productos en almacén.",
                icon: "flaticon-list-3"
            },
            Revisado:
            {
                title: "Revisado",
                description: "Inventario revisado y verificado.",
                icon: "flaticon2-box"
            },
            Facturado:
            {
                title: "Facturado",
                description: "Factura generada y pendiente de empaque.",
                icon: "flaticon-doc"
            },
            Empacado:
            {
                title: "Empacado",
                description: "Pedido empacado y listo para envío.",
                icon: "flaticon2-box-1"
            },
            NotaCredito:
            {
                title: "Nota de Crédito",
                description: "Se generó una nota de crédito para este pedido.",
                icon: "flaticon-file-2"
            },
            Enviado:
            {
                title: "Enviado",
                description: "El pedido ha salido de almacén y está en ruta.",
                icon: "flaticon-truck"
            },
            Cancelado:
            {
                title: "Cancelado",
                description: "El pedido fue cancelado y archivado.",
                icon: "flaticon-cancel"
            },
            Devolucion:
            {
                title: "Devolución",
                description: "Se inició un proceso de devolución.",
                icon: "flaticon-reply"
            },
            default:
            {
                title: "Actualización de Estado",
                description: "Cambio registrado.",
                icon: "flaticon-more-v5"
            }
        },

        foto_placeholder: (typeof GLOBAL_APISERVER !== 'undefined' ? (GLOBAL_APISERVER + '/public/assets/media/illustrations/blank.png') : '/public/assets/media/illustrations/blank.png'),

        fotos_empacador: [],
        fotos_chofer: [],

    },
    computed:
    {
        historial_timeline()
        {
            const pasos = Array.isArray(this.pedido_seleccionado.HISTORIAL_FOLIOS)
                ? this.pedido_seleccionado.HISTORIAL_FOLIOS
                : [];

            if(pasos.length === 0)
            {
                return [];
            }

            let ultimo_idx_encontrado = -1;
            pasos.forEach((p, idx) =>
            {
                if(p && p.encontrado)
                {
                    ultimo_idx_encontrado = idx;
                }
            });

            const timeline = pasos.map((paso, idx) =>
            {
                const clave_raw = (paso.clave || '').toString().toLowerCase();
                const clave_status_map = clave_raw.charAt(0).toUpperCase() + clave_raw.slice(1);
                const config_status = this.STATUS_MAP[clave_status_map] || this.STATUS_MAP.default;

                const encontrado = !!paso.encontrado;
                const es_revisado = clave_raw === 'revisado';

                const isCompleted = encontrado && idx < ultimo_idx_encontrado;
                const isActive = encontrado && idx === ultimo_idx_encontrado;
                const isPending = !encontrado || idx > ultimo_idx_encontrado;
                const isFaltante = !encontrado && es_revisado;

                const pointClass = isFaltante
                    ? 'point-faltante'
                    : isCompleted
                    ? 'point-completed'
                    : isActive
                    ? 'point-active'
                    : 'point-pending';

                const cardClass = isFaltante
                    ? 'card-faltante'
                    : isCompleted
                    ? 'card-completed'
                    : isActive
                    ? 'card-active'
                    : 'card-pending';

                const descripcion_backend = (paso.descripcion || '').toString().trim();
                const descripcion = descripcion_backend !== ''
                    ? descripcion_backend
                    : (config_status.description || '');

                let folio_etapa = '—';
                if(paso.folio !== null && paso.folio !== undefined && paso.folio !== '')
                {
                    folio_etapa = paso.folio;
                }

                return {
                    id: idx,
                    title: paso.titulo || config_status.title || clave_status_map,
                    description: descripcion,
                    folio: folio_etapa,
                    fecha: paso.fecha ? this.formatearFecha(paso.fecha) : '—',
                    iconClass: config_status.icon,
                    etapaClave: clave_status_map,
                    isCompleted: isCompleted,
                    isActive: isActive,
                    isPending: isPending,
                    isFaltante: isFaltante,
                    pointClass: pointClass,
                    cardClass: cardClass
                };
            });

            return timeline;
        },

        tiempoDesdeActualizacion()
        {
            const fecha = this.pedido_seleccionado.FECHA_ACTUALIZACION;
            if(!fecha || !moment(fecha).isValid()) return "hace tiempo";
            const ahora = moment();
            const diff_minutos = ahora.diff(moment(fecha), "minutes");
            const diff_horas = ahora.diff(moment(fecha), "hours");
            const diff_dias = ahora.diff(moment(fecha), "days");
            if(diff_minutos < 60) return `hace ${diff_minutos} ${diff_minutos === 1 ? "minuto" : "minutos"}`;
            if(diff_horas < 24) return `hace ${diff_horas} ${diff_horas === 1 ? "hora" : "horas"}`;
            return `hace ${diff_dias} ${diff_dias === 1 ? "día" : "días"}`;
        }
    },

    methods:
    {
        async abrir_modal(pedido_base)
        {
            bloquear_elemento("body", "#000", 0.2, null, "Cargando detalle...");
            this.modal_visible = true;
            const pid = pedido_base.ID;
            if(this.intervalo_tiempo) clearInterval(this.intervalo_tiempo);
            this.intervalo_tiempo = setInterval(() => this.$forceUpdate(), 60000);
            this.pedido_seleccionado.HISTORIAL_FOLIOS = [];
            const resp_hist = await axios.get(`${GLOBAL_APISERVER}/private/dabar/obten_historial_pedido/?id=${pid}`, { validateStatus: () => true
            });
            const resp_prod = await axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos_productos/?id=${pid}`, { validateStatus: () => true
            });
            if(resp_hist.data && resp_hist.data.response === "success")
            {
                this.pedido_seleccionado = Object.assign(
                {}, pedido_base, resp_hist.data.pedido ||
                {});
                this.pedido_seleccionado.HISTORIAL_FOLIOS = resp_hist.data.data || [];
                this.pedido_seleccionado.CANCELADO = Number(resp_hist.data.cancelado || 0);

                this.pedido_seleccionado.PEDIDO_WEB = null;
                this.fotos_empacador = [];
                this.fotos_chofer = [];

                let pasos = Array.isArray(this.pedido_seleccionado.HISTORIAL_FOLIOS)
                    ? this.pedido_seleccionado.HISTORIAL_FOLIOS
                    : [];

                let pasos_encontrados = pasos.filter(function(p) {
                    return p && p.encontrado;
                });

                let ultimo_paso = pasos_encontrados.length > 0
                    ? pasos_encontrados[pasos_encontrados.length - 1]
                    : null;

                if(ultimo_paso && ultimo_paso.pedido_web)
                {
                    this.pedido_seleccionado.PEDIDO_WEB = Object.assign({}, ultimo_paso.pedido_web);

                    const raw_fotos = this.pedido_seleccionado.PEDIDO_WEB.fotografia;

                    if(raw_fotos)
                    {
                        let fotos_obj = null;

                        if(typeof raw_fotos === 'string')
                        {
                            try
                            {
                                fotos_obj = JSON.parse(raw_fotos);
                            }
                            catch(e)
                            {
                                fotos_obj = null;
                            }
                        }
                        else if(typeof raw_fotos === 'object')
                        {
                            fotos_obj = raw_fotos;
                        }

                        if(fotos_obj)
                        {
                            const fotos_norm = this.normalizar_fotos_mixtas(fotos_obj);
                            this.fotos_empacador = fotos_norm.empacador;
                            this.fotos_chofer = fotos_norm.chofer;
                        }
                    }
                }
                if(this.pedido_seleccionado.HISTORIAL_FOLIOS.length > 0)
                {
                    const pasos_encontrados = this.pedido_seleccionado.HISTORIAL_FOLIOS.filter(function (p) {
                        return p && p.encontrado;
                    });

                    const ultimo_paso = pasos_encontrados.length > 0
                        ? pasos_encontrados[pasos_encontrados.length - 1]
                        : this.pedido_seleccionado.HISTORIAL_FOLIOS[0];

                    if (ultimo_paso)
                    {
                        if (ultimo_paso.titulo)
                        {
                            this.pedido_seleccionado.STATUS = ultimo_paso.titulo;
                        }
                        if (ultimo_paso.fecha)
                        {
                            this.pedido_seleccionado.FECHA_ACTUALIZACION = ultimo_paso.fecha;
                        }
                        if (ultimo_paso.folio)
                        {
                            this.pedido_seleccionado.FOLIO_MICROSIP = ultimo_paso.folio;
                        }
                    }
                    if(this.pedido_seleccionado.CANCELADO === 1)
                    {
                        this.pedido_seleccionado.STATUS = 'Cancelado';
                    }
                }
            }
            else
            {
                toastr.warning("No se pudo cargar el historial completo del pedido.");
            }
            if(resp_prod.data && resp_prod.data.response === "success")
            {
                const dp = resp_prod.data.data ||
                {};
                const productos = Array.isArray(dp.productos) ? dp.productos : [];
                this.pedido_seleccionado.PRODUCTOS = productos.map(function(p, idx)
                {
                    return {
                        ID: (p.ID != null ? p.ID : idx),
                        NOMBRE_PRODUCTO: (p.NOMBRE_PRODUCTO || p.NOMBRE || "").toString().trim(),
                        CODIGO: (p.CODIGO || p.CLAVE || "").toString().trim(),
                        CANTIDAD_REQUERIDA: Number(
                            p.CANTIDAD_REQUERIDA != null ? p.CANTIDAD_REQUERIDA :
                            p.CANTIDAD != null ? p.CANTIDAD :
                            p.CANTIDAD_FACTURADA != null ? p.CANTIDAD_FACTURADA : 0
                        )
                    };
                });
                this.pedido_seleccionado.folio_origen_productos = dp.folio_origen_productos || null;
                this.pedido_seleccionado.resumen_productos = dp.resumen ||
                {
                    total_articulos: this.pedido_seleccionado.PRODUCTOS.length,
                    total_piezas: this.pedido_seleccionado.PRODUCTOS.reduce(function(acc, x)
                    {
                        return acc + (Number(x.CANTIDAD_REQUERIDA) || 0);
                    }, 0)
                };
            }
            else
            {
                toastr.warning("No se pudieron cargar los productos del pedido.");
            }
            if(!this.pedido_seleccionado.PRIORIDAD)
                this.pedido_seleccionado.PRIORIDAD = "Sin prioridad";
            $("#vue-modal-detalles").modal("show");
            desbloquear_elemento("body");
        },

        cerrar_modal()
        {
            this.modal_visible = false;
            $("#vue-modal-detalles").modal("hide");
            if(this.intervalo_tiempo)
            {
                clearInterval(this.intervalo_tiempo);
                this.intervalo_tiempo = null;
            }
        },

        formatearFecha(fecha)
        {
            if(fecha && moment(fecha).isValid())
            {
                return moment(fecha).format("DD/MM/YYYY HH:mm:ss");
            }
            return "N/A";
        },

        normalizar_fotos_mixtas(payload)
        {


            let empacador = [];
            let chofer = [];

            if(payload && typeof payload === 'object')
            {
                if(Array.isArray(payload))
                {
                    empacador = payload;
                }
                else
                {
                    Object.keys(payload).forEach((k) =>
                    {
                        if(/^\d+$/.test(k))
                        {
                            const f = payload[k];
                            if(f && typeof f === 'object') empacador.push(f);
                        }
                    });

                    if(payload.chofer && payload.chofer.fotos && Array.isArray(payload.chofer.fotos))
                    {
                        chofer = payload.chofer.fotos.map((f) =>
                        {
                            if(f && typeof f === 'object' && !f.carpeta && payload.chofer.carpeta)
                            {
                                f.carpeta = payload.chofer.carpeta;
                            }
                            return f;
                        });
                    }
                }
            }

            const ordenar = (a, b) =>
            {
                const ba = (a && a.box != null) ? Number(a.box) : 999999;
                const bb = (b && b.box != null) ? Number(b.box) : 999999;
                if(ba !== bb) return ba - bb;

                const ta = (a && a.taken_at) ? String(a.taken_at) : '';
                const tb = (b && b.taken_at) ? String(b.taken_at) : '';
                return ta.localeCompare(tb);
            };

            empacador.sort(ordenar);
            chofer.sort(ordenar);

            return { empacador: empacador, chofer: chofer };
        },

        foto_src_detalles(f)
        {
            if(!f) return this.foto_placeholder;

            if(f.abs_url && /^https?:\/\//i.test(f.abs_url))
            {
                return f.taken_at ? `${f.abs_url}?v=${encodeURIComponent(f.taken_at)}` : f.abs_url;
            }

            if(f.url)
            {
                if(/^https?:\/\//i.test(f.url))
                {
                    return f.taken_at ? `${f.url}?v=${encodeURIComponent(f.taken_at)}` : f.url;
                }

                const base = (typeof GLOBAL_REPOSERVER !== 'undefined' && GLOBAL_REPOSERVER && GLOBAL_REPOSERVER.trim() !== '')
                    ? GLOBAL_REPOSERVER
                    : window.location.origin;

                const abs = base.replace(/\/$/, '') + '/' + String(f.url).replace(/^\//, '');
                return f.taken_at ? `${abs}?v=${encodeURIComponent(f.taken_at)}` : abs;
            }

            if(f.filename)
            {
                const base = (typeof GLOBAL_REPOSERVER !== 'undefined' && GLOBAL_REPOSERVER && GLOBAL_REPOSERVER.trim() !== '')
                    ? GLOBAL_REPOSERVER
                    : window.location.origin;

                let carpeta = null;

                if(f.carpeta && String(f.carpeta).trim() !== '')
                {
                    carpeta = String(f.carpeta).trim().replace(/\/$/, '');
                }

                if(!carpeta && f.origen)
                {
                    const o = String(f.origen).toUpperCase();
                    carpeta = (o === 'CHOFER') ? '/public/dabar/CHOFER' : '/public/dabar/EMPACADOR';
                }

                if(!carpeta) carpeta = '/public/dabar/EMPACADOR';

                const abs = base.replace(/\/$/, '') + carpeta + '/' + f.filename;
                return f.taken_at ? `${abs}?v=${encodeURIComponent(f.taken_at)}` : abs;
            }

            return this.foto_placeholder;
        },

        abrir_foto_zoom(f, idx, origen)
        {
            const src = this.foto_src_detalles(f);

            if(!src || src === this.foto_placeholder)
            {
                toastr.warning('Foto no disponible');
                return;
            }

            const titulo = (origen === 'CHOFER') ? 'Foto (Chofer)' : 'Foto (Empacador)';

            let cleanup = null;

            Swal.fire({
                title: titulo,
            html: `
                <div class="swal-foto__stage">
                    <div class="swal-foto__loader" id="swalFotoLoader">
                        <div class="swal-foto__spinner"></div>
                    </div>
                    <img id="swalFotoImg" class="swal-foto__img" src="${src}">
                </div>
            `,
                showCloseButton: true,
                showConfirmButton: false,
                heightAuto: false,
                scrollbarPadding: false,
                customClass: {
                    popup: 'swal-foto',
                    content: 'swal-foto__content',
                    htmlContainer: 'swal-foto__content'
                },
                didOpen: () =>
                {
                    const popup = Swal.getPopup();
                    if(popup)
                    {
                        popup.style.overflow = 'hidden';
                    }

                    const content = popup ? popup.querySelector('.swal2-content') : null;
                    if(content)
                    {
                        content.style.overflow = 'hidden';
                        content.style.maxHeight = 'none';
                        content.style.height = 'auto';
                    }

                    const img = document.getElementById('swalFotoImg');
                    if(!img) return;

                    let scale = 1;
                    let x = 0;
                    let y = 0;

                    let dragging = false;
                    let start_x = 0;
                    let start_y = 0;

                    const clamp = (v, min, max) => Math.min(max, Math.max(min, v));

                    const apply = () =>
                    {
                        img.style.transform = `translate(${x}px, ${y}px) scale(${scale})`;
                        img.style.cursor = (scale > 1) ? (dragging ? 'grabbing' : 'grab') : 'default';
                    };

                    const reset = () =>
                    {
                        scale = 1;
                        x = 0;
                        y = 0;
                        apply();
                    };

                    const on_wheel = (e) =>
                    {
                        e.preventDefault();

                        const delta = (e.deltaY < 0) ? 0.14 : -0.14;
                        const next_scale = clamp(scale + delta, 1, 3.6);

                        if(next_scale === 1)
                        {
                            reset();
                            return;
                        }

                        scale = next_scale;
                        apply();
                    };

                    const on_pointer_down = (e) =>
                    {
                        if(scale <= 1) return;

                        dragging = true;
                        start_x = e.clientX - x;
                        start_y = e.clientY - y;

                        if(img.setPointerCapture) img.setPointerCapture(e.pointerId);
                        apply();
                    };

                    const on_pointer_move = (e) =>
                    {
                        if(!dragging) return;

                        x = e.clientX - start_x;
                        y = e.clientY - start_y;

                        apply();
                    };

                    const on_pointer_up = () =>
                    {
                        dragging = false;
                        apply();
                    };

                    const on_dblclick = () =>
                    {
                        reset();
                    };

                    img.addEventListener('wheel', on_wheel, { passive: false });
                    img.addEventListener('pointerdown', on_pointer_down);
                    img.addEventListener('pointermove', on_pointer_move);
                    img.addEventListener('pointerup', on_pointer_up);
                    img.addEventListener('pointercancel', on_pointer_up);
                    img.addEventListener('dblclick', on_dblclick);

                    apply();
                }
            });
        },
        on_img_error(e)
        {
            if(e && e.target)
            {
                e.target.src = this.foto_placeholder;
            }
        },

        activar_edicion_notas()
        {
            this.editando_notas = true;
            this.descripcion_temporal = this.pedido_seleccionado.DESCRIPCION || '';
        },

        cancelar_edicion_notas()
        {
            this.editando_notas = false;
            this.descripcion_temporal = '';
        },

        guardar_notas: async function()
        {
            if(!this.pedido_seleccionado.ID)
            {
                toastr.error('No se puede guardar: pedido sin ID');
                return;
            }

            bloquear_elemento("body", "#000", 0.2, null, "Guardando notas...");

            const payload = {
                ID_PEDIDO: this.pedido_seleccionado.ID,
                DESCRIPCION: this.descripcion_temporal || null
            };

            const resp = await axios.put(`${GLOBAL_APISERVER}/private/dabar/ventas/actualizar_descripcion/`, payload, { validateStatus: () => true
            });

            if(resp.data && resp.data.response === "success")
            {
                this.pedido_seleccionado.DESCRIPCION = this.descripcion_temporal;
                this.editando_notas = false;
                toastr.success("Notas actualizadas correctamente");
            }
            else
            {
                const msg = (resp.data && resp.data.message) ? resp.data.message : "Error al guardar las notas";
                toastr.error(msg);
            }

            desbloquear_elemento("body");
        }
    }
});


var modal_editar_app = new Vue(
{
    el: '#vue-modal-editar',
    data:
    {
        modal_visible: false,
        pedido_seleccionado:
        {
            ID: null,
            FOLIO_MICROSIP: '',
            NOMBRE_CLIENTE: '',
            STATUS: '',
            PRODUCTOS: [],

            ID_FOLIO_ORIGEN: null,
            FOLIO_ORIGEN_PRODUCTOS: null
        },

        original_pedido: null,
        cambios: [],
    },
    computed:
    {
        es_solo_lectura: function()
        {
            return false;
        },

        id_pedido_objetivo()
        {
            return this.pedido_seleccionado.ID_FOLIO_ORIGEN || this.pedido_seleccionado.ID;
        },

        total_articulos()
        {
            return this.pedido_seleccionado.PRODUCTOS?.length || 0;
        },

        total_piezas()
        {
            if(!Array.isArray(this.pedido_seleccionado?.PRODUCTOS))
            {
                return 0;
            }
            return this.pedido_seleccionado.PRODUCTOS.reduce((sum, prod) =>
            {
                const cantidad = Number(prod.NUEVA_CANTIDAD);
                return sum + (isNaN(cantidad) ? 0 : cantidad);
            }, 0);
        }
    },

    mounted()
    {
        $('#vue-modal-editar').on('hidden.bs.modal', () =>
        {
            this.modal_visible = false;
            if(this.original_pedido)
            {
                this.pedido_seleccionado.PRODUCTOS = JSON.parse(JSON.stringify(this.original_pedido.PRODUCTOS));
            }
            else
            {
                this.pedido_seleccionado.PRODUCTOS = [];
            }
            this.cambios = [];
            this.original_pedido = null;
        });
    },

    methods:
    {
        toggle_edicion_fila(index)
        {
            const prod = this.pedido_seleccionado.PRODUCTOS[index];
            this.$set(prod, 'editando', true);
        },

        confirmar_edicion(index)
        {
            const prod = this.pedido_seleccionado.PRODUCTOS[index];
            prod.editando = false;
            this.registrar_cambio(index);
        },

        marcar_cambio_pendiente(index)
        {
            this.registrar_cambio(index);
        },

        abrir_modal: async function(pedido_base)
        {
            if(!pedido_base || !pedido_base.ID)
            {
                toastr.error('Pedido inválido (sin ID).');
                return;
            }
            bloquear_elemento('body', '#000', 0.2, null, 'Cargando productos...');
            this.modal_visible = true;
            const pid = pedido_base.ID;
            const resp_prod = await axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos_productos/?id=${pid}`, { validateStatus: () => true
            });
            this.pedido_seleccionado = {
                ID: pedido_base.ID,
                FOLIO_MICROSIP: pedido_base.FOLIO_MICROSIP,
                NOMBRE_CLIENTE: pedido_base.NOMBRE_CLIENTE,
                STATUS: pedido_base.STATUS,
                PRODUCTOS: [],

                ID_FOLIO_ORIGEN: null,
                FOLIO_ORIGEN_PRODUCTOS: null
            };
            const ok = resp_prod && resp_prod.data && resp_prod.data.response === 'success';
            const capa_data = resp_prod && resp_prod.data && resp_prod.data.data ? resp_prod.data.data : null;
            const productos_raw = ok && capa_data && Array.isArray(capa_data.productos) ? capa_data.productos : [];
            if(ok && capa_data)
            {
                this.pedido_seleccionado.ID_FOLIO_ORIGEN = capa_data.id_folio_origen || capa_data.id_origen_productos || null;
                this.pedido_seleccionado.FOLIO_ORIGEN_PRODUCTOS = capa_data.folio_origen_productos || null;
            }
            if(ok && productos_raw.length > 0)
            {
                this.pedido_seleccionado.PRODUCTOS = productos_raw
                    .filter(p => String((p.ARCHIVADO ?? '0')) !== '1')
                    .map(p =>
                    {
                        const id = p.ID ?? p.ID_PRODUCTO ?? p.id ?? null;
                        const nombre = p.NOMBRE_PRODUCTO ?? p.NOMBRE ?? '';
                        const qty = Number(p.CANTIDAD_REQUERIDA ?? p.CANTIDAD ?? 0) || 0;
                        const disponibilidad = p.DISPONIBILIDAD ?? p.EXISTENCIA ?? null;
                        return {
                            ...p,
                            ID: id,
                            NOMBRE_PRODUCTO: nombre,
                            CANTIDAD_REQUERIDA: qty,
                            NUEVA_CANTIDAD: qty,
                            DISPONIBILIDAD: disponibilidad
                        };
                    });
                toastr.success(`Se cargaron ${this.pedido_seleccionado.PRODUCTOS.length} productos.`);
            }
            else
            {
                this.pedido_seleccionado.PRODUCTOS = [];
                toastr.error(capa_data && capa_data.productos && capa_data.productos.length === 0 ? 'No hay productos para este pedido.' : (resp_prod && resp_prod.data && resp_prod.data.message) ? resp_prod.data.message : 'Error al cargar los productos.');
            }
            this.original_pedido = JSON.parse(JSON.stringify(this.pedido_seleccionado));
            this.cambios = [];
            $("#vue-modal-editar").modal("show");
            desbloquear_elemento("body");
        },

        cerrar_modal: function()
        {
            this.modal_visible = false;
            $("#vue-modal-editar").modal("hide");
            if(this.intervalo_tiempo)
            {
                clearInterval(this.intervalo_tiempo);
                this.intervalo_tiempo = null;
            }
        },

        registrar_cambio: function(index)
        {

            if(this.es_solo_lectura) return;
            const prod = this.pedido_seleccionado.PRODUCTOS[index];
            const nuevo_valor_str = String(prod.NUEVA_CANTIDAD).trim();
            const nuevo_valor = parseInt(nuevo_valor_str);
            if(isNaN(nuevo_valor) || nuevo_valor < 0 || nuevo_valor_str === '')
            {

                const original_prod = this.original_pedido.PRODUCTOS.find(p => p.ID === prod.ID);

                prod.NUEVA_CANTIDAD = original_prod ? original_prod.CANTIDAD_REQUERIDA : 1;

                toastr.error("La cantidad debe ser un número mayor o igual a 0.");
                return;
            }

            prod.NUEVA_CANTIDAD = nuevo_valor;

            const indice_existente = this.cambios.findIndex(c => c.id === prod.ID);
            if(indice_existente > -1)
            {

                this.cambios[indice_existente].cantidad = nuevo_valor;
            }
            else
            {

                this.cambios.push(
                {
                    id: prod.ID,
                    cantidad: nuevo_valor
                });
            }


        },

        eliminar_producto: function(index)
        {
            if(this.es_solo_lectura) return;
            const producto_a_eliminar = this.pedido_seleccionado.PRODUCTOS[index];
            Swal.fire(
            {
                title: "¿Eliminar producto?",
                text: `"${producto_a_eliminar.NOMBRE_PRODUCTO}" será archivado y no aparecerá en el pedido.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: '#d33',
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    bloquear_elemento("body", "#000", 0.2, null, "Archivando producto...");
                    const payload = {
                        id_pedido: this.id_pedido_objetivo,
                        productos: [producto_a_eliminar.ID]
                    };
                    const resp = await axios.put(`${GLOBAL_APISERVER}/private/dabar/archivar_productos_pedido/`, payload, { validateStatus: () => true
                    });
                    if(resp.data && resp.data.response === "success")
                    {
                        toastr.success("Producto archivado correctamente");
                        this.pedido_seleccionado.PRODUCTOS.splice(index, 1);
                        if(this.original_pedido && this.original_pedido.PRODUCTOS)
                        {
                            const original_index = this.original_pedido.PRODUCTOS.findIndex(p => p.ID === producto_a_eliminar.ID);
                            if(original_index > -1)
                            {
                                this.original_pedido.PRODUCTOS.splice(original_index, 1);
                            }
                        }
                        const cambio_index = this.cambios.findIndex(c => c.id === producto_a_eliminar.ID);
                        if(cambio_index > -1)
                        {
                            this.cambios.splice(cambio_index, 1);
                        }
                    }
                    else
                    {
                        toastr.error("Error al archivar: " + (resp.data.message || "Error desconocido"));
                    }
                    desbloquear_elemento("body");
                }
            });
        },

        guardar_cambios: async function()
        {
            if(this.es_solo_lectura) return;
            if(this.cambios.length === 0)
            {
                toastr.info("No hay cambios pendientes por guardar.");
                return;
            }
            const cambios_reales = this.cambios.filter(cambio =>
            {
                const producto_original = this.original_pedido.PRODUCTOS.find(p => p.ID === cambio.id);
                if(!producto_original) return true;
                return producto_original.CANTIDAD_REQUERIDA !== cambio.cantidad;
            });
            if(cambios_reales.length === 0)
            {
                toastr.info("No se realizaron cambios reales en las cantidades.");
                this.cambios = [];
                return;
            }
            bloquear_elemento('body', '#000', 0.2, null, 'Guardando cambios...');
            const payload = {
                id_pedido: this.id_pedido_objetivo,
                productos: cambios_reales
            };
            const resp = await axios.put(`${GLOBAL_APISERVER}/private/dabar/actualiza_pedido_productos`, payload, { validateStatus: () => true
            });
            if(resp.data && resp.data.response === "success")
            {
                Swal.fire(
                {
                    title: "Actualizado",
                    text: "Las cantidades se actualizaron correctamente.",
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false
                });
                this.cambios = [];
                app.filtrar_pedidos();
                this.cerrar_modal();
            }
            else
            {
                Swal.fire(
                    'Error al guardar',
                    (resp.data.message || "No se pudieron guardar los cambios."),
                    'error'
                );
            }
            desbloquear_elemento('body');
        },
    }
});

function bloquear_elemento(_obj, _overlayColor, _opacity, _state, _message)
{
    KTApp.block(_obj);
}

function desbloquear_elemento(_obj)
{
    KTApp.unblock(_obj);
}
