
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
    mounted: function() {
        this.obtener_proveedores();
    },
    methods: {
        obtener_proveedores: function() {
            const self = this;
            axios.get(GLOBAL_APISERVER + '/private/labsin/proveedores/obtener_proveedores/')
            .then(function(response) {
                self.proveedores = response.data.data || [];
            });
        },
        buscar: function() {
            appTabla.filtrar();
        },
        limpiar_filtros: function() {
            this.busqueda = '';
            this.filtro_estado = '';
            this.fecha_desde = '';
            this.fecha_hasta = '';
            this.filtro_proveedor = '';
            this.total_de_resultados = 0;
            appTabla.filtrar(true);
        },
        show_modal_insertar: function() {
            appModal.limpiar_campos();
            appModal.modo_edicion = false;
            appModal.titulo_modal = 'Nueva requisición';
            $('#vue-modal-insertar-editar').modal('show');
        },
        
    }
});
// Instancia para la tabla/listado
var appTabla = new Vue({
    el: '#vue-app',
    data: {
        requisiciones: [],
        requisiciones_filtradas: [],
        incidencias: {}
    },
    mounted() {
        this.obtener_requisiciones();
    },
    methods: {
        normalizarSiNo(valor) {
            if (valor === null || valor === undefined) return false;
            const v = valor.toString().trim().toUpperCase();
            return v === 'S' || v === 'SI' || v === 'SÍ' || v === '1' || v === 'TRUE';
        },

        async obtener_requisiciones() {
            const r = await axios.get(
                GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_requisiciones/'
            );

            this.requisiciones = r.data.data || [];
            this.filtrar();

            for (const rq of this.requisiciones) {
                await this.cargar_incidencias(rq.ID_REQUISICION);
            }
        },

        filtrar(limpiar = false) {
            let lista = [...this.requisiciones];

            if (!limpiar) {
                const {
                    busqueda,
                    filtro_estado,
                    filtro_proveedor,
                    fecha_desde,
                    fecha_hasta
                } = appSubheader;

                if (busqueda) {
                    const term = busqueda.toLowerCase();
                    lista = lista.filter(r =>
                        (r.FOLIO || '').toLowerCase().includes(term) ||
                        (r.DEPARTAMENTO || '').toLowerCase().includes(term) ||
                        (r.PROVEEDOR || '').toLowerCase().includes(term) ||
                        (r.SOLICITANTE || '').toLowerCase().includes(term)
                    );
                }

                if (filtro_estado) {
                    lista = lista.filter(r => r.ESTADO === filtro_estado);
                }

                if (filtro_proveedor) {
                    lista = lista.filter(r =>
                        String(r.ID_PROVEEDOR) === String(filtro_proveedor)
                    );
                }

                if (fecha_desde) {
                    lista = lista.filter(r => r.Fecha >= fecha_desde);
                }

                if (fecha_hasta) {
                    lista = lista.filter(r => r.Fecha <= fecha_hasta);
                }
            }

            lista.sort((a, b) =>
                parseInt(b.ID_REQUISICION) - parseInt(a.ID_REQUISICION)
            );

            this.requisiciones_filtradas = lista;
            appSubheader.total_de_resultados = lista.length;
        },

        async cargar_incidencias(id) {
            if (!this.incidencias[id]) {
                this.$set(this.incidencias, id, {
                    principal: {},
                    parciales: []
                });
            }

            const inc = this.incidencias[id];

            const segPrincipal = await axios.get(
                GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_revision_entrada/',
                { params: { id_requisicion: id } }
            );

            if (segPrincipal.data?.response === 'success' && segPrincipal.data.data.length) {
                const s = segPrincipal.data.data[0];

                inc.principal = {
                    INSUMO_CORRECTO: s.INSUMO_CORRECTO || '—',
                    CANTIDAD_CORRECTA: s.CANTIDAD_CORRECTA || '—',
                    PRESENTACION_ADECUADA: s.PRESENTACION_ADECUADA || '—',
                    TRANSPORTE_TEMPERATURA: s.TRANSPORTE_TEMPERATURA || '—',
                    CONDICIONES_FISICAS: s.CONDICIONES_FISICAS || '—',
                    PEDIDO_COMPLETO: s.PEDIDO_COMPLETO || '—',
                    FECHA_CADUCIDAD: '—'
                };
            }

            const itemsResp = await axios.get(
                GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_items/',
                { params: { id_requisicion: id } }
            );

            if (itemsResp.data?.response === 'success') {
                const items = itemsResp.data.data || [];
                const fechaOK =
                    items.length > 0 &&
                    items.every(it => this.normalizarSiNo(it.FECHA_ADECUADA));

                inc.principal.FECHA_CADUCIDAD = fechaOK ? 'SÍ' : 'NO';
            }

            const segParcialResp = await axios.get(
                GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_seguimientos_parciales/',
                { params: { id_requisicion: id } }
            );

            const parcialesResp = await axios.get(
                GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_entradas_parciales/',
                { params: { id_requisicion: id } }
            );

            const parciales = segParcialResp.data?.response === 'success'
                ? segParcialResp.data.data
                : [];

            const entradas = parcialesResp.data?.response === 'success'
                ? parcialesResp.data.data
                : [];

            const mapaFecha = {};

            entradas.forEach(p => {
                if (!mapaFecha[p.ID_ENTREGA_PARCIAL_GRUPO]) {
                    mapaFecha[p.ID_ENTREGA_PARCIAL_GRUPO] = [];
                }
                mapaFecha[p.ID_ENTREGA_PARCIAL_GRUPO].push(
                    this.normalizarSiNo(p.TEMPERATURA_ADECUADA)
                );
            });

            inc.parciales = parciales.map(p => {
                const vals = mapaFecha[p.grupo] || [];
                const fechaOK = vals.length > 0 && vals.every(v => v);

                return {
                    ronda: p.ronda,
                    INSUMO_CORRECTO: p.seguimiento.INSUMO_CORRECTO || '—',
                    CANTIDAD_CORRECTA: p.seguimiento.CANTIDAD_CORRECTA || '—',
                    PRESENTACION_ADECUADA: p.seguimiento.PRESENTACION_ADECUADA || '—',
                    TRANSPORTE_TEMPERATURA: p.seguimiento.TRANSPORTE_TEMPERATURA || '—',
                    CONDICIONES_FISICAS: p.seguimiento.CONDICIONES_FISICAS || '—',
                    PEDIDO_COMPLETO: p.seguimiento.PEDIDO_COMPLETO || '—',
                    FECHA_CADUCIDAD: fechaOK ? 'SÍ' : 'NO'
                };
            });
        },

        abrir_modal_ver_requisicion(r) {
            if (window.appVerRequisicion) {
                appVerRequisicion.abrir_modal(JSON.parse(JSON.stringify(r)));
            }
        }
    }
});















var appVerRequisicion = new Vue({
  el: '#appVerRequisicion',
  vuetify: new Vuetify(),
  data: {
    requisicion: {},
    items: [],
    proveedor: {},
    items_filtrados: [],
    cargando: false,
    pagina_actual: 1,
    registros_pagina: 10,
    busqueda: "",
    debounceTimer: null,
    categoria: "",
    categorias: [],
    temperatura_llegada: null,
    datos_seguimiento: [],
    revisiones_parciales: [],
    ronda_parcial_seleccionada: "",
    productos_ronda_filtrados: [],
    seguimientos_parciales: [],
    ronda_seguimiento_seleccionada: "",
    seguimiento_ronda_actual: null,
    entradas_principales: [],
    entradas_parciales: [],
    total_principal: 0,
    total_parciales: 0,
    total_general: 0,
    suma_productos: []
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
      this.proveedor = appSubheader.proveedores.find(p => p.ID_PROVEEDOR === r.ID_PROVEEDOR) || {};
      this.items = [];
      this.items_filtrados = [];
      this.busqueda = "";
      this.categoria = "";
      this.pagina_actual = 1;
      this.temperatura_llegada = null;
      this.entradas_principales = [];
      this.entradas_parciales = [];
      this.total_principal = 0;
      this.total_parciales = 0;
      this.total_general = 0;
      this.suma_productos = [];

      await this.cargar_items(this.requisicion.ID_REQUISICION);
      await this.obtener_temperatura(this.requisicion.ID_REQUISICION);
      await this.cargar_datos_seguimiento(this.requisicion.ID_REQUISICION);
      await this.cargar_revisiones_parciales(this.requisicion.ID_REQUISICION);
      await this.cargar_seguimientos_parciales(this.requisicion.ID_REQUISICION);
      await this.cargar_entradas_principales(this.requisicion.ID_REQUISICION);
      await this.cargar_entradas_parciales(this.requisicion.ID_REQUISICION);
      this.obtener_categorias();

      $('#abrir_modal_ver_requisicion').modal('show');
    },

    async obtener_temperatura(id_requisicion) {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_revision_entrada/';
        const { data } = await axios.get(url, { params: { id_requisicion } });
        if (data?.response === 'success' && Array.isArray(data.data) && data.data.length > 0) {
          const ref = data.data[0];
          if (ref.TEMPERATURA !== undefined && ref.TEMPERATURA !== null) {
            this.temperatura_llegada = parseFloat(ref.TEMPERATURA);
          }
        }
      } catch (e) {}
    },

    async cargar_items(id_requisicion) {
      this.cargando = true;
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_items/';
        const { data } = await axios.get(url, { params: { id_requisicion } });
        if (data?.response === 'success') {
          const items = data.data || [];
          const revision = await this.cargar_revision_entrada(id_requisicion);

          const itemsFusionados = items.map(it => {
            const match = revision.find(r => r.ID_PRODUCTO === it.ID_PRODUCTO);
            const merged = match ? { ...it, ...match } : { ...it };
            if (it.PEDIDO_COMPLETO !== null && it.PEDIDO_COMPLETO !== undefined && it.PEDIDO_COMPLETO !== '') {
              merged.PEDIDO_COMPLETO = (it.PEDIDO_COMPLETO || "").toString().trim().toUpperCase();
            } else {
              merged.PEDIDO_COMPLETO = (merged.PEDIDO_COMPLETO || "").toString().trim().toUpperCase();
            }
            return merged;
          });

          this.items = itemsFusionados;
          this.items_filtrados = [...itemsFusionados];
        } else {
          this.items = [];
          this.items_filtrados = [];
        }
      } catch (e) {
        this.items = [];
        this.items_filtrados = [];
      } finally {
        this.cargando = false;
      }
    },

    async cargar_revision_entrada(id_requisicion) {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_revision_entrada/';
        const { data } = await axios.get(url, { params: { id_requisicion } });
        if (data?.response === 'success' && Array.isArray(data.data)) return data.data;
        return [];
      } catch (e) {
        return [];
      }
    },

    async cargar_datos_seguimiento(id_requisicion) {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_revision_entrada/';
        const { data } = await axios.get(url, { params: { id_requisicion } });
        if (data?.response === 'success' && Array.isArray(data.data)) {
          this.datos_seguimiento = data.data;
        } else {
          this.datos_seguimiento = [];
        }
      } catch (e) {
        this.datos_seguimiento = [];
      }
    },

    async cargar_revisiones_parciales(id_requisicion) {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_revisiones_parciales/';
        const { data } = await axios.get(url, { params: { id_requisicion } });
        if (data?.response === "success" && Array.isArray(data.data)) {
          this.revisiones_parciales = data.data;
        } else {
          this.revisiones_parciales = [];
        }
        this.ronda_parcial_seleccionada = "";
        this.productos_ronda_filtrados = [];
      } catch (e) {
        this.revisiones_parciales = [];
        this.ronda_parcial_seleccionada = "";
        this.productos_ronda_filtrados = [];
      }
    },

    async cargar_seguimientos_parciales(id_requisicion) {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_seguimientos_parciales/';
        const { data } = await axios.get(url, { params: { id_requisicion } });
        if (data?.response === "success") {
          this.seguimientos_parciales = data.data;
        } else {
          this.seguimientos_parciales = [];
        }
        this.ronda_seguimiento_seleccionada = "";
        this.seguimiento_ronda_actual = null;
      } catch (e) {
        this.seguimientos_parciales = [];
        this.seguimiento_ronda_actual = null;
      }
    },

    async cargar_entradas_principales(id_requisicion) {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_items/';
        const { data } = await axios.get(url, { params: { id_requisicion } });

        if (data?.response === 'success') {
          const items = data.data || [];
          this.entradas_principales = items.map(it => ({
            ID_PRODUCTO: it.ID_PRODUCTO,
            NOMBRE: it.NOMBRE,
            SKU: it.SKU,
            CANTIDAD_RECIBIDA: parseFloat(it.CANTIDAD_RECIBIDA || 0)
          }));
          this.total_principal = this.entradas_principales.reduce((acc, x) => acc + x.CANTIDAD_RECIBIDA, 0);
          this.actualizar_total_general();
          this.calcular_suma_por_producto();
        } else {
          this.entradas_principales = [];
          this.total_principal = 0;
          this.actualizar_total_general();
          this.calcular_suma_por_producto();
        }
      } catch (e) {
        this.entradas_principales = [];
        this.total_principal = 0;
        this.actualizar_total_general();
        this.calcular_suma_por_producto();
      }
    },

    async cargar_entradas_parciales(id_requisicion) {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_entradas_parciales/';
        const { data } = await axios.get(url, { params: { id_requisicion } });

        if (data?.response === 'success' && Array.isArray(data.data)) {
          const registros = data.data;
          const grupos = {};

          registros.forEach(r => {
            const grupoId = r.ID_ENTREGA_PARCIAL_GRUPO;
            if (!grupos[grupoId]) {
              grupos[grupoId] = {
                grupo: grupoId,
                productos: [],
                total: 0
              };
            }
            const recibido = parseFloat(r.CANTIDAD_RECIBIDA || 0);
            grupos[grupoId].productos.push({
              ID_PRODUCTO: r.ID_PRODUCTO,
              NOMBRE: r.NOMBRE,
              SKU: r.SKU,
              CANTIDAD_RECIBIDA: recibido
            });
            grupos[grupoId].total += recibido;
          });

          this.entradas_parciales = Object.values(grupos);
          this.total_parciales = this.entradas_parciales.reduce((acc, g) => acc + g.total, 0);
          this.actualizar_total_general();
          this.calcular_suma_por_producto();
        } else {
          this.entradas_parciales = [];
          this.total_parciales = 0;
          this.actualizar_total_general();
          this.calcular_suma_por_producto();
        }
      } catch (e) {
        this.entradas_parciales = [];
        this.total_parciales = 0;
        this.actualizar_total_general();
        this.calcular_suma_por_producto();
      }
    },

    actualizar_total_general() {
      this.total_general = this.total_principal + this.total_parciales;
    },

    calcular_suma_por_producto() {
      const map = {};

      this.entradas_principales.forEach(p => {
        if (!map[p.ID_PRODUCTO]) {
          map[p.ID_PRODUCTO] = {
            ID_PRODUCTO: p.ID_PRODUCTO,
            NOMBRE: p.NOMBRE,
            SKU: p.SKU,
            principal: 0,
            parciales: 0,
            total: 0
          };
        }
        map[p.ID_PRODUCTO].principal += Number(p.CANTIDAD_RECIBIDA || 0);
      });

      this.entradas_parciales.forEach(grupo => {
        grupo.productos.forEach(p => {
          if (!map[p.ID_PRODUCTO]) {
            map[p.ID_PRODUCTO] = {
              ID_PRODUCTO: p.ID_PRODUCTO,
              NOMBRE: p.NOMBRE,
              SKU: p.SKU,
              principal: 0,
              parciales: 0,
              total: 0
            };
          }
          map[p.ID_PRODUCTO].parciales += Number(p.CANTIDAD_RECIBIDA || 0);
        });
      });

      this.suma_productos = Object.values(map).map(p => {
        p.total = p.principal + p.parciales;
        return p;
      });

      this.total_general = this.suma_productos.reduce((acc, p) => acc + p.total, 0);
    },

    async obtener_categorias() {
      try {
        let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/categorias_productos/obtener_categorias_productos/');
        this.categorias = response.data.data || [];
      } catch (e) {}
    },

    cambiar_pagina(p) {
      if (p >= 1 && p <= this.total_paginas) this.pagina_actual = p;
    },

    step_por_unidad(abreviatura) {
      abreviatura = (abreviatura || "").toLowerCase();
      const decimales = ["ml", "g", "gr", "kg", "l"];
      return decimales.includes(abreviatura) ? "0.01" : "1";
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
          (it.SKU || "").toLowerCase().includes(term) ||
          (it.CODIGO_CATALOGO || "").toLowerCase().includes(term)
        );
      }
      this.pagina_actual = 1;
    },

    filtrar_por_categoria(cat) {
      if (!cat) {
        this.items_filtrados = [...this.items];
      } else {
        this.items_filtrados = this.items.filter(it =>
          it.ID_CATEGORIA === cat.ID || it.CATEGORIA_NOMBRE === cat.NOMBRE
        );
      }
      this.pagina_actual = 1;
    },

    mostrarImpresion() {
      appModalRequisicion.requisicion = this.requisicion;
      appModalRequisicion.proveedor = this.proveedor;
      appModalRequisicion.items = this.items;
      appModalRequisicion.items_filtrados = this.items_filtrados;
      $('#abrir_modal_ver_requisicion').modal('hide');
      setTimeout(() => {
        appModalRequisicion.mostrar_requisicion();
      }, 300);
    }
  },

  watch: {
    busqueda(newVal) {
      clearTimeout(this.debounceTimer);
      this.debounceTimer = setTimeout(() => {
        this.filtrar_items_interno(newVal);
      }, 400);
    },
    categoria(newVal, oldVal) {
      if (newVal !== oldVal) {
        this.pagina_actual = 1;
        this.filtrar_por_categoria(newVal);
      }
    },
    ronda_parcial_seleccionada(newVal) {
      if (!newVal) {
        this.productos_ronda_filtrados = [];
        return;
      }
      const ronda = this.revisiones_parciales.find(r => r.grupo === newVal);
      this.productos_ronda_filtrados = ronda ? ronda.productos : [];
    },
    ronda_seguimiento_seleccionada(newVal) {
      if (!newVal) {
        this.seguimiento_ronda_actual = null;
        return;
      }
      const r = this.seguimientos_parciales.find(x => x.grupo === newVal);
      this.seguimiento_ronda_actual = r ? r.seguimiento : null;
    }
  }
});






//1544



