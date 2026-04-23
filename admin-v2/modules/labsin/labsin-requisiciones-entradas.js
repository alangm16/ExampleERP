axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: {
        busqueda: '',
        filtro_estado: '',
        filtro_proveedor: '',
        fecha_desde: '',
        fecha_hasta: '',
        total_de_resultados: 0,
        proveedores: []
    },
    mounted: async function() {
        await this.obtener_proveedores();
    },
    methods: {
        async obtener_proveedores() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/proveedores/obtener_proveedores/');
            this.proveedores = response.data.data || [];
        },
        buscar: function() {
            appTabla.pagina_actual = 1;
            appTabla.obtener_requisiciones_backend();
        },
        limpiar_filtros: function() {
            this.busqueda = '';
            this.filtro_estado = '';
            this.fecha_desde = '';
            this.fecha_hasta = '';
            this.total_de_resultados = 0;
            appTabla.pagina_actual = 1;
            appTabla.obtener_requisiciones_backend();
        }
    }
});

var appTabla = new Vue({
    el: '#vue-app',
    data: {
        requisiciones: [],
        pagina_actual: 1,
        total_de_paginas: 1,
        cantidad_registros_elegida: 25,
        cantidades_registros: [10, 25, 50, 100],
        requisiciones_filtradas: [],
        detalle_seleccionado: {},
        filtro_proveedor: '',
        requisicion: {}, 
    },
    mounted: function() {
        this.obtener_requisiciones_backend();
        this.initialize_tooltips();
    },
    methods: {
       obtener_requisiciones_backend: async function(extra_filters) {
            let params = {
                busqueda: appSubheader.busqueda,
                estado: "aprobada", 
                proveedor: (extra_filters && extra_filters.proveedor) ? extra_filters.proveedor : appSubheader.filtro_proveedor,
                fecha_desde: appSubheader.fecha_desde,
                fecha_hasta: appSubheader.fecha_hasta,
                pagina: this.pagina_actual,
                registros_pagina: this.cantidad_registros_elegida
            };
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_requisiciones/', { params });
                if(response.data.response == "success") {
                    this.requisiciones = response.data.data;
                    this.total_de_paginas = response.data.total_de_paginas || 1;
                    appSubheader.total_de_resultados = response.data.total_de_resultados || this.requisiciones.length;
                } else {
                    toastr.error('No se pudieron obtener las requisiciones');
                }
            } catch (error) {
                toastr.error('Error al obtener las requisiciones');
            }
        },

        filtrar: function(limpiar) {
            let lista = this.requisiciones.slice();
            if(!limpiar) {
                let busqueda = appSubheader.busqueda ? appSubheader.busqueda.toLowerCase() : '';
                if(busqueda) {
                    lista = lista.filter(r =>
                        (r.DEPARTAMENTO || '').toLowerCase().includes(busqueda) ||
                        (r.PRIORIDAD || '').toLowerCase().includes(busqueda) ||
                        (r.JUSTIFICACION || '').toLowerCase().includes(busqueda)
                    );
                }
                if(appSubheader.filtro_estado) {
                    lista = lista.filter(r => r.ESTADO === appSubheader.filtro_estado);
                }
                if(appSubheader.fecha_desde) {
                    lista = lista.filter(r => r.FECHA_REQUERIDA >= appSubheader.fecha_desde);
                }
                if(appSubheader.fecha_hasta) {
                    lista = lista.filter(r => r.FECHA_REQUERIDA <= appSubheader.fecha_hasta);
                }
            }
            this.requisiciones_filtradas = lista;
            appSubheader.total_de_resultados = lista.length;
        },
        cambiar_cantidad_registros: function() {
            this.pagina_actual = 1;
            this.obtener_requisiciones_backend();
        },
        mover_pagina: function(pagina) {
            if(pagina < 1 || pagina > this.total_de_paginas) return;
            this.pagina_actual = pagina;
            this.obtener_requisiciones_backend();
        },
        abrir_modal_ver_requisicion: function (requisicion) {
            if (window.appVerRequisicion) {
                appVerRequisicion.abrir_modal(JSON.parse(JSON.stringify(requisicion)));
            } else {
                toastr.error("No se pudo abrir el modal de requisición");
            }
        },
        initialize_tooltips: function()
        {
            $('[data-toggle="tooltip"]').tooltip();
        }
    }
});

var appVerRequisicion = new Vue({
  el: '#appVerRequisicion',
  data: {
    requisicion: {},
    items: [],
    items_filtrados: [],
    cargando: false,
    pagina_actual: 1,
    registros_pagina: 10,
    busqueda: "",
    debounceTimer: null,
    lotes: [],
    almacenes: [],
    temperatura_llegada: null
  },
  computed: {
    items_paginados() {
      const start = (this.pagina_actual - 1) * this.registros_pagina;
      const end = start + this.registros_pagina;
      return this.items_filtrados.slice(start, end);
    },
    total_paginas() {
      return Math.ceil(this.items_filtrados.length / this.registros_pagina) || 1;
    }
  },
  methods: {
    async abrir_modal(r) {
      this.requisicion = JSON.parse(JSON.stringify(r));
      this.items = [];
      this.items_filtrados = [];
      this.busqueda = "";
      this.pagina_actual = 1;
      this.temperatura_llegada = null;

      await Promise.all([
        this.cargar_items(this.requisicion.ID_REQUISICION),
        this.cargar_lotes(),
        this.cargar_almacenes()
      ]);

      $('#abrir_modal_ver_requisicion').modal('show');
    },

    async cargar_items(id_requisicion) {
      this.cargando = true;
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_items/';
        const { data } = await axios.get(url, { params: { id_requisicion } });
        if (data?.response === 'success') {
           this.items = data.data.map(it => ({
             ...it,
             ID_PRODUCTO: it.ID_PRODUCTO,
             COSTO: it.COSTO || 0,
             INCIDENCIA: it.INCIDENCIA || "",
             ID_LOTE: null,
             ID_ALMACEN: null,
             CANTIDAD_RECIBIDA: it.CANTIDAD_SOLICITADA || 0,
             PEDIDO_COMPLETO: it.PEDIDO_COMPLETO || "",
             EMPAQUE_ESTADO: it.EMPAQUE_ESTADO || "",
             FECHA_ADECUADA: it.FECHA_ADECUADA || "",
             TEMPERATURA_ADECUADA: it.TEMPERATURA_ADECUADA || "",
             PRECIO_PACTADO: it.PRECIO_PACTADO || ""
           }));
          this.items_filtrados = [...this.items];
          
          // Cargar costos del proveedor para cada producto
          await this.cargar_costos_proveedor();
        } else {
          toastr.error(data.message || 'No se pudieron obtener los productos.');
        }
      } catch {
        toastr.error('Error de conexión al obtener productos.');
      } finally {
        this.cargando = false;
      }
    },

    async cargar_costos_proveedor() {
      if (!this.requisicion.ID_PROVEEDOR) return;
      
      for (let item of this.items) {
        try {
          const url = GLOBAL_APISERVER + '/private/labsin/proveedores_insumos/obtener_proveedores_producto/';
          const response = await axios.get(url, { 
            params: { id_producto: item.ID_PRODUCTO } 
          });
          
          if (response.data?.response === 'success' && response.data.data?.length > 0) {
            const proveedor = response.data.data.find(p => 
              p.ID_PROVEEDOR == this.requisicion.ID_PROVEEDOR
            );
            if (proveedor && proveedor.COSTO_UNITARIO) {
              item.COSTO = parseFloat(proveedor.COSTO_UNITARIO);
            }
          }
        } catch (error) {
          console.log('Error al obtener costo del proveedor para producto:', item.ID_PRODUCTO, error);
        }
      }
      
      // Actualizar la lista filtrada también
      this.items_filtrados = [...this.items];
    },

    async cargar_lotes() {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/lotes/obtener_lotes/';
        const { data } = await axios.get(url);
        if (data?.response === 'success') {
          this.lotes = data.data;
        }
      } catch {
        toastr.error("Error al obtener lotes");
      }
    },

    async cargar_almacenes() {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/almacenes/obtener_almacenes/';
        const { data } = await axios.get(url);
        if (data?.response === 'success') {
          this.almacenes = data.data;
        }
      } catch {
        toastr.error("Error al obtener almacenes");
      }
    },

    async guardar_todo() {
      for (const item of this.items) {
        if (!item.ID_LOTE || !item.ID_ALMACEN) {
          toastr.warning("Debe seleccionar lote y almacén para todos los productos.");
          return;
        }

        if (item.INCIDENCIA && (item.INCIDENCIA == "1" || item.INCIDENCIA == "2" || item.INCIDENCIA == "4")) {
          if (item.CANTIDAD_RECIBIDA === null || item.CANTIDAD_RECIBIDA <= 0) {
            toastr.warning("La cantidad recibida debe ser mayor a 0 para incidencias seleccionadas.");
            return;
          }
        }

        if (item.INCIDENCIA && item.INCIDENCIA == "3") {
          if (item.CANTIDAD_RECIBIDA === null || item.CANTIDAD_RECIBIDA < 0) {
            toastr.warning("Si selecciona 'No llegó', la cantidad debe ser 0 o mayor.");
            return;
          }
        }
      }

      try {
        document.getElementById("overlay-cargando").style.display = "flex";

        const url = GLOBAL_APISERVER + '/private/labsin/inventario/registrar_entrada/';
        const payload = {
          ID_REQUISICION: this.requisicion.ID_REQUISICION,
          TEMPERATURA: this.temperatura_llegada,
          items: this.items.map(it => ({
            ID_PRODUCTO: it.ID_PRODUCTO,
            ID_ITEM: it.ID_ITEM,
            ID_LOTE: it.ID_LOTE,
            ID_ALMACEN: it.ID_ALMACEN,
            CANTIDAD_RECIBIDA: it.CANTIDAD_RECIBIDA,
            COSTO: it.COSTO || 0,
            INCIDENCIA: it.INCIDENCIA || "",
            OBSERVACIONES: it.OBSERVACIONES || "",
            PEDIDO_COMPLETO: it.PEDIDO_COMPLETO || "",
            EMPAQUE_ESTADO: it.EMPAQUE_ESTADO || "",
            FECHA_ADECUADA: it.FECHA_ADECUADA || "",
            TEMPERATURA_ADECUADA: it.TEMPERATURA_ADECUADA || "",
            PRECIO_PACTADO: it.PRECIO_PACTADO || ""
          }))
        };

        const { data } = await axios.post(url, payload);

        if (data?.response === 'success') {
          toastr.success('Entradas registradas correctamente');
          this.requisicion.ESTADO = 'recibida';

          let req = appTabla.requisiciones.find(r => r.ID_REQUISICION === this.requisicion.ID_REQUISICION);
          if (req) req.ESTADO = 'recibida';

          $('#abrir_modal_ver_requisicion').modal('hide');
          await appTabla.obtener_requisiciones_backend();
        } else {
          toastr.error(data.message || 'Error al registrar entradas');
        }
      } catch {
        toastr.error('Error de conexión al registrar entradas.');
      } finally {
        document.getElementById("overlay-cargando").style.display = "none";
      }
    },

    cambiar_pagina(p) {
      this.pagina_actual = Math.max(1, Math.min(p, this.total_paginas));
    },

    step_por_unidad(unidad) {
      unidad = (unidad || "").toLowerCase();
      const decimales = ["ml", "g", "gr", "kg", "l"];
      return decimales.includes(unidad) ? "0.01" : "1";
    },

    resetear_busqueda() {
      this.busqueda = "";
      this.items_filtrados = [...this.items];
      this.pagina_actual = 1;
    },

    filtrar_items_interno(valor) {
      if (!valor || valor.trim() === "") {
        this.items_filtrados = [...this.items];
      } else {
        const term = valor.toLowerCase();
        this.items_filtrados = this.items.filter(it =>
          (it.NOMBRE || "").toLowerCase().includes(term) ||
          (it.SKU || "").toLowerCase().includes(term)
        );
      }
      this.pagina_actual = 1;
    }
  },
  watch: {
    busqueda(newVal) {
      clearTimeout(this.debounceTimer);
      this.debounceTimer = setTimeout(() => {
        this.filtrar_items_interno(newVal);
      }, 400);
    }
  }
});






