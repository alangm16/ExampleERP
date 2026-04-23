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
//empieza app entrada parcial
var appTabla = new Vue({
    el: '#vue-app',
    data: {
        requisiciones: [],
        parciales: [],
        requisiciones_principales: [],
        parciales_n: [],
        pagina_actual: 1,
        total_de_paginas: 1,
        cantidad_registros_elegida: 25,
        cantidades_registros: [10, 25, 50, 100],
        requisiciones_filtradas: [],
        detalle_seleccionado: {},
        filtro_proveedor: '',
        requisicion: {}
    },

    mounted: function() {
        this.cargar_todo();
        this.initialize_tooltips();
    },

    methods: {

        async cargar_todo() {
            await this.obtener_requisiciones_backend();
            await this.obtener_parciales_backend();

            this.requisiciones_principales = this.requisiciones.filter(r =>
                r.ESTADO === 'revisada' ||
                r.ESTADO === 'aprobada' ||
                r.ESTADO === 'entrega_parcial'
            );

            this.parciales_n = this.parciales.sort((a, b) => b.ID_REQUISICION - a.ID_REQUISICION);

            this.requisiciones_filtradas = this.requisiciones_principales;
            appSubheader.total_de_resultados = this.requisiciones_filtradas.length;
        },

        obtener_requisiciones_backend: async function(extra_filters) {
            let params = {
                busqueda: appSubheader.busqueda,
                estado: "revisada,entrega_parcial",
                proveedor: (extra_filters && extra_filters.proveedor) ? extra_filters.proveedor : appSubheader.filtro_proveedor,
                fecha_desde: appSubheader.fecha_desde,
                fecha_hasta: appSubheader.fecha_hasta,
                pagina: this.pagina_actual,
                registros_pagina: this.cantidad_registros_elegida
            };

            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_requisiciones/', { params });

                if(response.data.response === "success") {
                    this.requisiciones = response.data.data || [];
                    this.total_de_paginas = response.data.total_de_paginas || 1;
                } else {
                    toastr.error('No se pudieron obtener las requisiciones');
                }
            } catch (error) {
                toastr.error('Error al obtener las requisiciones');
            }
        },

        obtener_parciales_backend: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/entradas_parciales/obtener_estados_parciales/');

                if(response.data.response === "success") {

                    this.parciales = response.data.data.map(p => {
                        let req_original = this.requisiciones.find(r => r.ID_REQUISICION == p.ID_REQUISICION);

                        return {
                            ID_REQUISICION: p.ID_REQUISICION,
                            ESTADO: p.ESTADO,
                            ID_ENTREGA_PARCIAL_GRUPO: p.ID_ENTREGA_PARCIAL_GRUPO,
                            FOLIO: req_original ? req_original.FOLIO : p.ESTADO,
                            Fecha: req_original ? req_original.Fecha : "",
                            SOLICITANTE: req_original ? req_original.SOLICITANTE : "",
                            PROVEEDOR: req_original ? req_original.PROVEEDOR : "",
                            DEPARTAMENTO: req_original ? req_original.DEPARTAMENTO : ""
                        };
                    });

                } else {
                    toastr.error("No se pudieron obtener las parcialidades");
                }

            } catch (e) {
                toastr.error("Error al obtener las parcialidades");
            }
        },

        abrir_modal_ver_requisicion: function(r) {
            if (r.ESTADO && r.ESTADO.startsWith("entrega_parcial-")) {
                if (window.appVerRequisicionParcial) {
                    appVerRequisicionParcial.abrir_modal(JSON.parse(JSON.stringify(r)));
                } else {
                    toastr.error("No se pudo abrir el modal de parcialidad");
                }
                return;
            }

            if (window.appVerRequisicion) {
                appVerRequisicion.abrir_modal(JSON.parse(JSON.stringify(r)));
            } else {
                toastr.error("No se pudo abrir el modal de requisición");
            }
        },



        filtrar: function(limpiar) {
            let lista = this.requisiciones.slice();
            let busqueda = appSubheader.busqueda ? appSubheader.busqueda.toLowerCase() : '';

            lista = lista.filter(r =>
                (r.FOLIO || '').toLowerCase().includes(busqueda) ||
                (r.SOLICITANTE || '').toLowerCase().includes(busqueda) ||
                (r.PROVEEDOR || '').toLowerCase().includes(busqueda) ||
                (r.DEPARTAMENTO || '').toLowerCase().includes(busqueda) ||
                (r.ESTADO || '').toLowerCase().includes(busqueda)
            );

            this.requisiciones_filtradas = lista;
            appSubheader.total_de_resultados = lista.length;
        },

        cambiar_cantidad_registros: function() {
            this.pagina_actual = 1;
            this.cargar_todo();
        },

        mover_pagina: function(pagina) {
            if(pagina < 1 || pagina > this.total_de_paginas) return;
            this.pagina_actual = pagina;
            this.cargar_todo();
        },

        initialize_tooltips: function() {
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
        this.cargar_almacenes()
      ]);

      $('#abrir_modal_ver_requisicion').modal('show');
    },

    async cargar_items(id_requisicion) {
      this.cargando = true;
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_items/';
        const { data } = await axios.get(url, { params: { id_requisicion } });

        if (data && data.response === 'success') {
          this.items = data.data.map(it => {
            const cantidad_recibida_original = Number(it.CANTIDAD_RECIBIDA) || 0;
            return {
              ID_PRODUCTO: it.ID_PRODUCTO,
              ID_ITEM: it.ID_ITEM,
              SKU: it.SKU,
              NOMBRE: it.NOMBRE,
              UNIDAD_MEDIDA: it.UNIDAD_MEDIDA,
              CANTIDAD_SOLICITADA: it.CANTIDAD_SOLICITADA,
              CANTIDAD_RECIBIDA_ORIGINAL: cantidad_recibida_original,
              ENTRADAS: [
                {
                  ID_LOTE: it.ID_LOTE || null,
                  ID_ALMACEN: null,
                  CODIGO_LOTE_USUARIO: it.CODIGO_LOTE || '',
                  CANTIDAD_RECIBIDA: cantidad_recibida_original,
                  FECHA_CADUCIDAD: null,
                  debounceBuscar: null
                }
              ]
            };
          });

          this.items_filtrados = [...this.items];
        } else {
          toastr.error((data && data.message) || 'No se pudieron obtener los productos.');
        }
      } catch (e) {
        toastr.error('Error de conexión al obtener productos.');
      } finally {
        this.cargando = false;
      }
    },

    async cargar_almacenes() {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/almacenes/obtener_almacenes/';
        const { data } = await axios.get(url);
        if (data && data.response === 'success') {
          this.almacenes = data.data;
        }
      } catch (e) {
        toastr.error("Error al obtener almacenes");
      }
    },

    agregar_entrada(item) {
      item.ENTRADAS.push({
        ID_LOTE: null,
        ID_ALMACEN: null,
        CODIGO_LOTE_USUARIO: '',
        CANTIDAD_RECIBIDA: 0,
        FECHA_CADUCIDAD: null,
        debounceBuscar: null
      });
    },

    eliminar_entrada(item, idx) {
      item.ENTRADAS.splice(idx, 1);
    },

    validar_sumas_entradas() {
      for (const item of this.items) {
        const original = Number(item.CANTIDAD_RECIBIDA_ORIGINAL) || 0;
        const suma = item.ENTRADAS.reduce((acc, ent) => {
          return acc + (Number(ent.CANTIDAD_RECIBIDA) || 0);
        }, 0);

        if (suma !== original) {
          const label = item.SKU || item.NOMBRE || 'producto';
          toastr.error('La suma de las entradas debe ser exactamente ' + original + ' para ' + label + '.');
          return false;
        }
      }
      return true;
    },

    input_cambio_lote(item, entrada) {
      clearTimeout(entrada.debounceBuscar);
      entrada.debounceBuscar = setTimeout(() => {
        this.buscar_fecha_caducidad(item, entrada);
      }, 400);
    },

    async buscar_fecha_caducidad(item, entrada) {
      const codigo = (entrada.CODIGO_LOTE_USUARIO || "").trim();
      const id_producto = item.ID_PRODUCTO;

      if (!codigo) return;
      if (!id_producto) return;

      try {
        const url = GLOBAL_APISERVER + "/private/labsin/lotes/obtener_fecha_caducidad/";
        const { data } = await axios.get(url, {
          params: {
            CODIGO_LOTE: codigo,
            ID_PRODUCTO: id_producto
          }
        });

        if (data && data.response === "success" && data.FECHA_CADUCIDAD) {
          entrada.FECHA_CADUCIDAD = data.FECHA_CADUCIDAD.split(" ")[0];
        } else {
          entrada.FECHA_CADUCIDAD = null;
        }

      } catch (e) {
        entrada.FECHA_CADUCIDAD = null;
      }
    },

    async resolver_lotes_para_items() {
      for (const item of this.items) {
        for (const entrada of item.ENTRADAS) {
          const codigo = (entrada.CODIGO_LOTE_USUARIO || '').trim();

          if (!codigo) {
            toastr.warning("Todos los productos deben tener un código de lote escrito.");
            throw new Error("Lote vacío");
          }

          if (!entrada.ID_ALMACEN) {
            toastr.warning("Todos los productos deben tener un almacén seleccionado.");
            throw new Error("Almacén vacío");
          }

          if (entrada.ID_LOTE && entrada.ID_LOTE > 0) {
            continue;
          }

          try {
            const url = GLOBAL_APISERVER + '/private/labsin/lotes/verificar_o_crear/';
            const payload = {
              CODIGO_LOTE: codigo,
              ID_REQUISICION: this.requisicion.ID_REQUISICION
            };

            const { data } = await axios.post(url, payload);

            if (data && data.response === 'success' && data.ID_LOTE) {
              entrada.ID_LOTE = parseInt(data.ID_LOTE);
            } else {
              toastr.error((data && data.message) || 'No se pudo resolver el lote para un producto.');
              throw new Error("Error al resolver lote");
            }
          } catch (e) {
            toastr.error('Error de conexión al resolver lotes.');
            throw e;
          }
        }
      }
    },

    async guardar_todo() {
      if (!this.validar_sumas_entradas()) {
        return;
      }

      try {
        await this.resolver_lotes_para_items();
      } catch (e) {
        return;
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
            CANTIDAD_RECIBIDA: it.CANTIDAD_RECIBIDA_ORIGINAL,
            ENTRADAS: it.ENTRADAS.map(ent => ({
              ID_LOTE: ent.ID_LOTE,
              ID_ALMACEN: ent.ID_ALMACEN,
              CANTIDAD_RECIBIDA: ent.CANTIDAD_RECIBIDA,
              FECHA_CADUCIDAD: ent.FECHA_CADUCIDAD
            }))
          }))
        };

        const { data } = await axios.post(url, payload);

        if (data && data.response === 'success') {
          toastr.success('Entradas registradas correctamente');
          this.requisicion.ESTADO = 'recibida';

          let req = appTabla.requisiciones.find(r => r.ID_REQUISICION === this.requisicion.ID_REQUISICION);
          if (req) {
            req.ESTADO = 'recibida';
          }

          $('#abrir_modal_ver_requisicion').modal('hide');
          await appTabla.obtener_requisiciones_backend();
        } else {
          toastr.error((data && data.message) || 'Error al registrar entradas');
        }
      } catch (e) {
        toastr.error('Error de conexión al registrar entradas.');
      } finally {
        document.getElementById("overlay-cargando").style.display = "none";
      }
    },

    cambiar_pagina(p) {
      this.pagina_actual = Math.max(1, Math.min(p, this.total_paginas));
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



//segundo cambio-reset
var appVerRequisicionParcial = new Vue({
  el: "#appVerRequisicionParcial",
  data: {
    requisicion: {},
    items: [],
    items_filtrados: [],
    cargando: false,
    pagina_actual: 1,
    registros_pagina: 10,
    busqueda: "",
    debounceTimer: null,
    temperatura_llegada: null,
    almacenes: []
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
        this.cargar_items_parcial(r.ID_ENTREGA_PARCIAL_GRUPO),
        this.cargar_almacenes()
      ]);

      $("#abrir_modal_ver_requisicion_parcial").modal("show");
    },

    async cargar_items_parcial(id_grupo) {
      this.cargando = true;
      try {
        const url = GLOBAL_APISERVER + "/private/labsin/requisiciones/obtener_items_parcial/";
        const { data } = await axios.get(url, { params: { id_grupo } });

        if (data && data.response === "success") {
          this.items = data.data.map(it => {
            const cantidad_recibida_original = Number(it.CANTIDAD_RECIBIDA) || 0;
            return {
              ID_ENTRADA_PARCIAL: it.ID_ENTRADA_PARCIAL,
              ID_PRODUCTO: it.ID_PRODUCTO,
              ID_REQUISICION: it.ID_REQUISICION,
              SKU: it.SKU,
              NOMBRE: it.NOMBRE,
              CANTIDAD_FALTANTE: it.CANTIDAD_FALTANTE,
              CANTIDAD_RECIBIDA_ORIGINAL: cantidad_recibida_original,
              ENTRADAS: [
                {
                  ID_LOTE: null,
                  ID_ALMACEN: "",
                  CODIGO_LOTE_USUARIO: "",
                  CANTIDAD_RECIBIDA: cantidad_recibida_original,
                  FECHA_CADUCIDAD: null,
                  debounceBuscar: null
                }
              ]
            };
          });

          this.items_filtrados = [].concat(this.items);
        } else {
          toastr.error((data && data.message) || "No se pudieron obtener los productos de la parcialidad.");
        }
      } catch (e) {
        toastr.error("Error de conexión al obtener productos de la parcialidad.");
      } finally {
        this.cargando = false;
      }
    },

    async cargar_almacenes() {
      try {
        const url = GLOBAL_APISERVER + "/private/labsin/almacenes/obtener_almacenes/";
        const { data } = await axios.get(url);
        if (data && data.response === "success") {
          this.almacenes = data.data;
        }
      } catch (e) {
        toastr.error("Error al obtener almacenes.");
      }
    },

    agregar_entrada(item) {
      item.ENTRADAS.push({
        ID_LOTE: null,
        ID_ALMACEN: "",
        CODIGO_LOTE_USUARIO: "",
        CANTIDAD_RECIBIDA: 0,
        FECHA_CADUCIDAD: null,
        debounceBuscar: null
      });
    },

    eliminar_entrada(item, idx) {
      item.ENTRADAS.splice(idx, 1);
    },

    async buscar_fecha_caducidad(item, entrada) {
      const codigo = (entrada.CODIGO_LOTE_USUARIO || "").trim();
      if (!codigo) {
        entrada.FECHA_CADUCIDAD = null;
        return;
      }

      try {
        const url = GLOBAL_APISERVER + "/private/labsin/lotes/obtener_fecha_caducidad/";
        const { data } = await axios.get(url, {
          params: {
            CODIGO_LOTE: codigo,
            ID_PRODUCTO: item.ID_PRODUCTO
          }
        });

        if (data && data.response === "success" && data.FECHA_CADUCIDAD) {
          entrada.FECHA_CADUCIDAD = data.FECHA_CADUCIDAD.substring(0, 10);
        } else {
          entrada.FECHA_CADUCIDAD = null;
        }

      } catch (e) {
        console.error("Error buscando fecha caducidad:", e);
        entrada.FECHA_CADUCIDAD = null;
      }
    },

    input_cambio_lote(item, entrada) {
      clearTimeout(entrada.debounceBuscar);

      entrada.debounceBuscar = setTimeout(() => {
        this.buscar_fecha_caducidad(item, entrada);
      }, 400);
    },

    validar_sumas_entradas() {
      for (const item of this.items) {
        const original = Number(item.CANTIDAD_RECIBIDA_ORIGINAL) || 0;
        const suma = item.ENTRADAS.reduce((acc, ent) => {
          return acc + (Number(ent.CANTIDAD_RECIBIDA) || 0);
        }, 0);

        if (suma !== original) {
          const label = item.SKU || item.NOMBRE || "producto";
          toastr.error("La suma de las entradas debe ser exactamente " + original + " para " + label + ".");
          return false;
        }
      }
      return true;
    },

    async resolver_lotes_para_items() {
      for (const item of this.items) {
        for (const entrada of item.ENTRADAS) {
          const codigo = (entrada.CODIGO_LOTE_USUARIO || "").trim();

          if (!codigo) {
            toastr.warning("Todos los productos deben tener un código de lote escrito.");
            throw new Error("Lote vacío");
          }

          if (!entrada.ID_ALMACEN) {
            toastr.warning("Todos los productos deben tener un almacén seleccionado.");
            throw new Error("Almacén vacío");
          }

          if (entrada.ID_LOTE && entrada.ID_LOTE > 0) {
            continue;
          }

          try {
            const url = GLOBAL_APISERVER + "/private/labsin/lotes/verificar_o_crear/";
            const payload = {
              CODIGO_LOTE: codigo,
              ID_REQUISICION: this.requisicion.ID_REQUISICION
            };

            const { data } = await axios.post(url, payload);

            if (data && data.response === "success" && data.ID_LOTE) {
              entrada.ID_LOTE = parseInt(data.ID_LOTE);
            } else {
              toastr.error((data && data.message) || "No se pudo resolver el lote para un producto.");
              throw new Error("Error al resolver lote");
            }
          } catch (e) {
            toastr.error("Error de conexión al resolver lotes.");
            throw e;
          }
        }
      }
    },

    resetear_busqueda() {
      this.busqueda = "";
      this.items_filtrados = [].concat(this.items);
      this.pagina_actual = 1;
    },

    filtrar_items_interno(valor) {
      if (!valor || valor.trim() === "") {
        this.items_filtrados = [].concat(this.items);
      } else {
        const term = valor.toLowerCase();
        this.items_filtrados = this.items.filter(it =>
          (it.NOMBRE || "").toLowerCase().includes(term) ||
          (it.SKU || "").toLowerCase().includes(term)
        );
        this.pagina_actual = 1;
      }
    },

    cambiar_pagina(p) {
      this.pagina_actual = Math.max(1, Math.min(p, this.total_paginas));
    },

    async guardar_parcial() {
      if (!this.validar_sumas_entradas()) {
        return;
      }

      try {
        await this.resolver_lotes_para_items();
      } catch (e) {
        return;
      }

      try {
        var overlay = document.getElementById("overlay-cargando");
        if (overlay) {
          overlay.style.display = "flex";
        }

        const url = GLOBAL_APISERVER + "/private/labsin/inventario/registrar_entrada_parcial/";

        const payload = {
          ID_REQUISICION: this.requisicion.ID_REQUISICION,
          ID_ENTREGA_PARCIAL_GRUPO: this.requisicion.ID_ENTREGA_PARCIAL_GRUPO,
          TEMPERATURA: this.temperatura_llegada,
          items: this.items.map(it => ({
            ID_PRODUCTO: it.ID_PRODUCTO,
            ENTRADAS: it.ENTRADAS.map(ent => ({
              ID_LOTE: ent.ID_LOTE,
              ID_ALMACEN: ent.ID_ALMACEN,
              CANTIDAD_RECIBIDA: ent.CANTIDAD_RECIBIDA,
              FECHA_CADUCIDAD: ent.FECHA_CADUCIDAD
            }))
          }))
        };

        const { data } = await axios.post(url, payload);

        if (data && data.response === "success") {
          toastr.success("Parcial registrada correctamente.");
          $("#abrir_modal_ver_requisicion_parcial").modal("hide");
          if (window.appTabla && typeof appTabla.cargar_todo === "function") {
            appTabla.cargar_todo();
          }
        } else {
          toastr.error((data && data.message) || "Error al registrar la parcial.");
        }
      } catch (e) {
        toastr.error("Error de conexión al registrar la parcial.");
      } finally {
        var overlay2 = document.getElementById("overlay-cargando");
        if (overlay2) {
          overlay2.style.display = "none";
        }
      }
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












