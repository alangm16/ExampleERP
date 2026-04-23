// ===== Config axios global =====
axios.defaults.headers.common['token']  = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// ===== Filtros útiles =====
Vue.filter('moneda', v => '$' + (parseFloat(v || 0).toFixed(2)));
Vue.filter('porcentaje', v => (parseFloat(v || 0).toFixed(2)) + '%');

// ===== select2 para filtros =====
Vue.directive('select2-appsearch', {
  inserted(el) {
    $(el).select2();
    $(el).on('change', e => {
      appSearch.$data[e.target.getAttribute('data-var-name')] = e.target.value;
      appSearch.$forceUpdate();
    });
  },
  unbind(el) { $(el).select2('destroy'); }
});

// ===== Barra de búsqueda / filtros =====
var appSearch = new Vue({
  el: '#vue-search',
  data: {
    tipo_movimiento: "",
    id_producto: null,
    id_almacen: null,
    id_lote: null,
    fecha_desde: null,
    fecha_hasta: null,
    // q -> busca en OBSERVACIONES (endpoint bitacora_listar)
    busqueda: "",
    total_de_resultados: 0
  },
  mounted() {
    if (typeof global_busqueda !== 'undefined' && global_busqueda) {
      this.busqueda = global_busqueda;
    }
  },
  methods: {
    buscar: async function () {
      try {
        //bloquear_elemento('body', '#000000', 0.2, null, null);
        await app.ir_inicio();
        await app.filtrar_movimientos();
      } catch (e) {
        console.error(e);
        if (typeof toastr !== 'undefined') toastr.error('No se pudo aplicar los filtros');
      } finally {
        //desbloquear_elemento('body');
      }
    }
  }
});

// ===== Tabla / resultados =====
var app = new Vue({
  el: '#vue-content',
  data: {
    movimientos: [],

    // Paginación
    total_de_registros: 0,
    total_de_paginas: 1,
    cantidades_registros: [10, 25, 50, 100],
    cantidad_registros_elegida: 50,
    pagina_actual: 1,

    cargando: false
  },
  updated() {
    this.$nextTick(() => {
      $('[data-toggle="popover"]').popover('dispose');
      $('[data-toggle="popover"]').popover();
    });
  },
  mounted() {
    if (typeof global_pagina !== 'undefined' && global_pagina) {
      this.pagina_actual = global_pagina;
    }
    this.get_total_movimientos();
    this.filtrar_movimientos();
  },
  methods: {
    // ----- Construye querystring para /bitacora_listar -----
    construir_parametros_url(pagina, registros_pagina) {
      const p = [];

      if (pagina != null)           p.push(`pagina=${pagina}`);
      if (registros_pagina != null) p.push(`registros_pagina=${registros_pagina}`);

      // filtros soportados por el endpoint simple
      if (appSearch.tipo_movimiento) p.push(`tipo=${encodeURIComponent(appSearch.tipo_movimiento)}`);
      if (appSearch.id_producto)     p.push(`id_producto=${appSearch.id_producto}`);
      if (appSearch.id_almacen)      p.push(`id_almacen=${appSearch.id_almacen}`);
      if (appSearch.id_lote)         p.push(`id_lote=${appSearch.id_lote}`);
      if (appSearch.fecha_desde)     p.push(`fecha_desde=${appSearch.fecha_desde}`);
      if (appSearch.fecha_hasta)     p.push(`fecha_hasta=${appSearch.fecha_hasta}`);
      if (appSearch.busqueda)        p.push(`q=${encodeURIComponent(appSearch.busqueda)}`);

      // La instancia se maneja automáticamente por el token en el header

      return p.length ? ('?' + p.join('&')) : '';
    },

    // ----- Trae total para paginar -----
    async get_total_movimientos() {
      try {
        this.cargando = true;
        const url = GLOBAL_APISERVER + '/private/labsin/inventario/bitacora_listar/' +
                    this.construir_parametros_url(null, null);
        const { data } = await axios.get(url);

        if (data.response === 'success') {
          appSearch.total_de_resultados = data.total_de_resultados || 0;
          this.total_de_registros       = data.total_de_resultados || 0;
          this.total_de_paginas         = this.cantidad_registros_elegida
            ? Math.max(1, Math.ceil(this.total_de_registros / this.cantidad_registros_elegida))
            : 1;
        } else {
          throw new Error(data.message || 'Error en la respuesta del servidor');
        }
      } catch (e) {
        console.error('Error en get_total_movimientos:', e);
        if (typeof toastr !== 'undefined') toastr.error('No se pudo obtener el total de movimientos: ' + (e.message || e));
        appSearch.total_de_resultados = 0;
        this.total_de_registros = 0;
        this.total_de_paginas = 1;
      } finally {
        this.cargando = false;
      }
    },

    // ----- Trae la página actual -----
    async filtrar_movimientos() {
      try {
        this.cargando = true;
        const url = GLOBAL_APISERVER + '/private/labsin/inventario/bitacora_listar/' +
                    this.construir_parametros_url(this.pagina_actual, this.cantidad_registros_elegida);
        const { data } = await axios.get(url);

        if (data.response === 'success') {
          this.movimientos = Array.isArray(data.data) ? data.data : [];

          // recalcula por si cambió el total en el backend
          const total = data.total_de_resultados || this.total_de_registros || 0;
          this.total_de_registros = total;
          this.total_de_paginas   = this.cantidad_registros_elegida
            ? Math.max(1, Math.ceil(total / this.cantidad_registros_elegida))
            : 1;

          // corrige página fuera de rango
          if (this.pagina_actual > this.total_de_paginas) {
            this.pagina_actual = this.total_de_paginas;
          }
        } else {
          throw new Error(data.message || 'Error en la respuesta del servidor');
        }
      } catch (e) {
        console.error('Error en filtrar_movimientos:', e);
        if (typeof toastr !== 'undefined') toastr.error('No se pudieron cargar los movimientos: ' + (e.message || e));
        this.movimientos = [];
      } finally {
        this.cargando = false;
      }
    },

    // ----- helpers de navegación -----
    async ir_inicio() {
      this.pagina_actual = 1;
      await this.get_total_movimientos();
    },

    async cambiar_cantidad_registros() {
      await this.ir_inicio();
      await this.filtrar_movimientos();
    },

    async mover_pagina(p) {
      if (p < 1 || p > this.total_de_paginas) return;
      this.pagina_actual = p;
      await this.filtrar_movimientos();
    },

    format_date(f) {
      return f ? moment(String(f)).format('DD/MM/YYYY HH:mm') : '';
    }
  }
});
