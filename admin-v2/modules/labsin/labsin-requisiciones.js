
axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
// Instancia para el subheader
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
        detalle_seleccionado: {},
        filtro_proveedor: ''
    },
    mounted: function() {
        this.obtener_requisiciones_backend();
        this.initialize_tooltips();
    },
    methods: {
        obtener_requisiciones_backend: function(extra_filters) {
            let params = {
                busqueda: appSubheader.busqueda,
                estado: appSubheader.filtro_estado,
                proveedor: (extra_filters && extra_filters.proveedor) ? extra_filters.proveedor : appSubheader.filtro_proveedor,
                fecha_desde: appSubheader.fecha_desde,
                fecha_hasta: appSubheader.fecha_hasta
            };
            const self = this;
            axios.get(GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_requisiciones/', { params })
            .then(function(response) {
                if(response.data.response == "success") {
                    self.requisiciones = response.data.data;
                    self.filtrar();
                    appSubheader.total_de_resultados = self.requisiciones_filtradas.length;
                } else {
                    toastr.error('No se pudieron obtener las requisiciones');
                }
            }).catch(function(error) {
                toastr.error('Error al obtener las requisiciones');
            });
        },
        filtrar: function(limpiar) {
            let lista = this.requisiciones.slice();
            if(!limpiar) {
                let busqueda = appSubheader.busqueda ? appSubheader.busqueda.toLowerCase() : '';
                if(busqueda) {
                    lista = lista.filter(r =>
                        (r.DEPARTAMENTO || '').toLowerCase().includes(busqueda) ||
                        (r.PRIORIDAD || '').toLowerCase().includes(busqueda) ||
                        (r.FOLIO || '').toLowerCase().includes(busqueda) ||
                        (r.PROVEEDOR || '').toLowerCase().includes(busqueda) ||
                        (r.SOLICITANTE || '').toLowerCase().includes(busqueda)
                    );
                }
                if(appSubheader.filtro_estado) {
                    lista = lista.filter(r => r.ESTADO === appSubheader.filtro_estado);
                }
                if(appSubheader.fecha_desde) {
                    lista = lista.filter(r => r.Fecha >= appSubheader.fecha_desde);
                }
                if(appSubheader.fecha_hasta) {
                    lista = lista.filter(r => r.Fecha <= appSubheader.fecha_hasta);
                }
            }
            // Ordenar por ID descendente (más reciente primero)
            lista.sort((a, b) => parseInt(b.ID_REQUISICION) - parseInt(a.ID_REQUISICION));
            this.requisiciones_filtradas = lista;
            appSubheader.total_de_resultados = lista.length;
        },
        show_modal_editar: function(requisicion) {
            appModal.cargar_requisicion(requisicion);
            appModal.modo_edicion = true;
            appModal.titulo_modal = 'Editar requisición';
            $('#vue-modal-insertar-editar').modal('show');
        },
        ver_detalles: function(requisicion) {
            this.detalle_seleccionado = requisicion;
            $('#vue-modal-detalles').modal('show');
        },
        abrir_modal_agregar: function (requisicion) {
            if (window.appAgregar) {
                appAgregar.cargar_desde_requisicion(JSON.parse(JSON.stringify(requisicion)));
            }
            $('#vue-modal-agregar-articulos').modal('show');
            },
        abrir_modal_ver_requisicion: function (requisicion) {
                if (window.appVerRequisicion) {
                    console.log("Desde appTabla enviando requisición:", requisicion);
                    appVerRequisicion.abrir_modal(JSON.parse(JSON.stringify(requisicion)));
                } else {
                    console.error("⚠️ appVerRequisicion no está disponible");
                }
            },
        aprobar: async function(requisicion) {
            if(!requisicion || !requisicion.ID_REQUISICION) { return; }
            const self = this;
            Swal.fire({
                title: "¿Aprobar requisición?",
                html: "Esta acción cambiará el estado a <b>aprobada</b> y registrará la fecha de autorización.",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Sí, aprobar",
                cancelButtonText: "Cancelar"
            }).then(async (result) => {
                if(result.isConfirmed){
                    try {
                        const payload = { ID_REQUISICION: requisicion.ID_REQUISICION };
                        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/aprobar_requisicion/';
                        const { data } = await axios.put(url, payload);
                        if(data?.response === 'success'){
                            toastr.success(data.message || 'Requisición aprobada');
                            self.obtener_requisiciones_backend();
                        } else {
                            toastr.error(data.message || 'No se pudo aprobar la requisición');
                        }
                    } catch(e) {
                        toastr.error('Error de conexión al aprobar');
                    }
                }
            });
        },
        eliminar: async function(requisicion) {
            if(!requisicion || !requisicion.ID_REQUISICION) { 
                toastr.error('No se puede eliminar la requisición');
                return; 
            }
            
            // Verificar si la requisición está aprobada o recibida
            if(requisicion.ESTADO === 'aprobada' || requisicion.ESTADO === 'recibida') {
                toastr.error('No se puede eliminar una requisición que ya ha sido aprobada o recibida');
                return;
            }
            
            const self = this;
            Swal.fire({
                title: "¿Eliminar requisición?",
                html: `Esta acción eliminará la requisición <b>${requisicion.FOLIO || requisicion.FOLIO_UNICO || requisicion.ID_REQUISICION}</b> y todos sus productos asociados.<br><br>Esta acción no se puede deshacer.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#d33"
            }).then(async (result) => {
                if(result.isConfirmed){
                    try {
                        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/delete_requisicion/';
                        const response = await axios.delete(url, { 
                            params: { id: requisicion.ID_REQUISICION }
                        });
                        
                        if(response.data.response === 'success') {
                            toastr.success('Requisición eliminada correctamente');
                            self.obtener_requisiciones_backend();
                        } else {
                            toastr.error(response.data.message || 'Error al eliminar la requisición');
                        }
                    } catch(error) {
                        console.error('Error al eliminar requisición:', error);
                        toastr.error('Error de conexión al eliminar la requisición');
                    }
                }
            });
        }
   
    }
});

// Instancia para el modal
var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        obj_requisicion: {
            ID_REQUISICION: null,
            FOLIO_UNICO: '',
            DEPARTAMENTO: '',
            PRIORIDAD: '',
            OBSERVACIONES: '',
            FECHA_REQUERIDA: '',
            ESTADO: 'pendiente',
            ID_PROVEEDOR: ''
        },
        proveedores: [],
        modo_edicion: false,
        titulo_modal: 'Nueva requisición'
    },
    methods: {
        limpiar_campos: function() {
            this.obj_requisicion = {
                ID_REQUISICION: null,
                FOLIO_UNICO: '',
                DEPARTAMENTO: '',
                PRIORIDAD: '',
                OBSERVACIONES: '',
                FECHA_REQUERIDA: '',
                ESTADO: 'pendiente',
                ID_PROVEEDOR: ''
            };
            this.cargar_proveedores();
        },
        cargar_requisicion: function(requisicion) {
            this.obj_requisicion = Object.assign({}, requisicion);
            this.cargar_proveedores();
        },
        cargar_proveedores: function() {
            const self = this;
            axios.get(GLOBAL_APISERVER + '/private/labsin/proveedores/obtener_proveedores/')
            .then(function(response) {
                if(response.data.response == "success") {
                    self.proveedores = response.data.data;
                } else {
                    self.proveedores = [];
                }
            }).catch(function(error) {
                self.proveedores = [];
            });
        },
        validar_formulario: function() {
            if(!this.obj_requisicion.ID_PROVEEDOR) {
                toastr.error('El proveedor es obligatorio');
                return false;
            }
            return true;
        },
        guardar: function() {
            if(!this.validar_formulario()) {
                return;
            }
            let payload = {
                FOLIO_UNICO: this.obj_requisicion.FOLIO_UNICO,
                DEPARTAMENTO: this.obj_requisicion.DEPARTAMENTO,
                PRIORIDAD: this.obj_requisicion.PRIORIDAD,
                OBSERVACIONES: this.obj_requisicion.OBSERVACIONES,
                FECHA_REQUERIDA: this.obj_requisicion.FECHA_REQUERIDA,
                ESTADO: this.obj_requisicion.ESTADO || 'pendiente',
                ID_PROVEEDOR: this.obj_requisicion.ID_PROVEEDOR
            };
            const self = this;
            axios({
                method: this.modo_edicion ? 'PUT' : 'POST',
                url: GLOBAL_APISERVER + '/private/labsin/requisiciones/' + (this.modo_edicion ? 'update_requisicion/' : 'insert_requisicion/'),
                data: payload
            }).then(function(response) {
                if(response.data.response == "success") {
                    if(response.data?.data?.folio_generado){
                        toastr.success('Requisición guardada correctamente. Folio generado: ' + response.data.data.folio_generado);
                    }else{
                        toastr.success(response.data.message);
                    }
                    $('#vue-modal-insertar-editar').modal('hide');
                    appTabla.obtener_requisiciones_backend();
                    
                    // Abrir automáticamente el modal de agregar productos para nuevas requisiciones
                    if(!self.modo_edicion){
                        setTimeout(function() {
                            console.log('Intentando abrir modal automáticamente...');
                            console.log('Requisiciones disponibles:', appTabla.requisiciones);
                            // Buscar la requisición recién creada en la lista (usar el primer elemento ya que es el más reciente)
                            if(appTabla.requisiciones && appTabla.requisiciones.length > 0) {
                                const requisicion_creada = appTabla.requisiciones[0]; // El primer elemento es el más reciente
                                console.log('Requisición seleccionada:', requisicion_creada);
                                appTabla.abrir_modal_agregar(requisicion_creada);
                            } else {
                                console.log('No se encontraron requisiciones en la lista');
                            }
                        }, 1000); // Aumentar delay para asegurar que la lista se actualice completamente
                    }
                } else {
                    toastr.error(response.data.message);
                }
            }).catch(function(error) {
                toastr.error('Error al guardar la requisición');
            });
        }
    }
}); 



var appAgregar = new Vue({
  el: '#app-agregar',
  vuetify: new Vuetify(),
  data: {
    requisicion: {},
    proveedor_texto: '',
    q: '',
    pagina_actual: 1,
    registros_pagina: 6, 
    total_de_paginas: 1,
    total_de_resultados: 0,
    productos: [],
    carrito: [],
    cargando: false,
    resolviendoProveedor: false,
    debounceTimer: null,
    
    pagina_carrito: 1,
    registros_carrito: 3,
    categoria: "",
    categorias: []
  },
  computed: {
    carrito_paginado() {
      const start = (this.pagina_carrito - 1) * this.registros_carrito;
      return this.carrito.slice(start, start + this.registros_carrito);
    },
    total_paginas_carrito() {
      return Math.ceil(this.carrito.length / this.registros_carrito) || 1;
    }
  },
  methods: {
    cargar_desde_requisicion(r) {
      console.log('REQ seleccionada:', r);
      const folio = r.FOLIO || r.FOLIO_UNICO || null;
      const proveedorTexto = r.PROVEEDOR || '';
      this.requisicion = {
        ID_REQUISICION: r.ID_REQUISICION || null,
        FOLIO: folio,
        ID_PROVEEDOR: r.ID_PROVEEDOR || null
      };
      this.proveedor_texto = proveedorTexto;
      this.q = '';
      this.pagina_actual = 1;
      this.total_de_paginas = 1;
      this.total_de_resultados = 0;
      this.productos = [];
      this.carrito = [];
      this.categoria = "";
      this.pagina_carrito = 1;
      this.obtener_categorias();
      if (this.requisicion.ID_PROVEEDOR) {
        this.obtener_productos();
      } else if (this.proveedor_texto) {
        this.resolverProveedorPorNombre(this.proveedor_texto);
      } else {
        toastr.warning('No hay ID de proveedor en la requisición.');
      }
    },
    async resolverProveedorPorNombre(nombre) {
      try {
        this.resolviendoProveedor = true;
        const url = GLOBAL_APISERVER + '/private/labsin/proveedores/obtener_proveedores/';
        const { data } = await axios.get(url, {
          params: { busqueda: nombre, pagina: 1, registros_pagina: 10 }
        });
        if (data?.response === 'success' && Array.isArray(data.data)) {
          const exact = data.data.find(p =>
            (p.NOMBRE || '').trim().toLowerCase() === nombre.trim().toLowerCase()
          );
          if (exact?.ID_PROVEEDOR) {
            this.requisicion.ID_PROVEEDOR = exact.ID_PROVEEDOR;
            this.obtener_productos();
            return;
          }
          if (data.data.length === 1 && data.data[0].ID_PROVEEDOR) {
            this.requisicion.ID_PROVEEDOR = data.data[0].ID_PROVEEDOR;
            this.obtener_productos();
            return;
          }
          toastr.info('No se pudo resolver un ID de proveedor único. Ajusta el backend para enviar ID_PROVEEDOR.');
        } else {
          toastr.error('No se pudieron obtener proveedores para resolver el ID.');
        }
      } catch (e) {
        console.error(e);
        toastr.error('Error al consultar proveedores.');
      } finally {
        this.resolviendoProveedor = false;
      }
    },
    async obtener_categorias() {
      try {
        let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/categorias_productos/obtener_categorias_productos/');
        this.categorias = response.data.data || [];
      } catch(e) {
        console.error('Error al cargar categorías:', e);
        toastr.error('Error al cargar las categorías');
      }
    },
    async obtener_productos() {
      if (!this.requisicion.ID_PROVEEDOR) return;
      this.cargando = true;
      try {
        const params = {
          busqueda: this.q || '',
          proveedor: this.requisicion.ID_PROVEEDOR,
          pagina: this.pagina_actual,
          registros_pagina: this.registros_pagina
        };
        if (this.categoria) {
          params.categoria = this.categoria;
        }
        const url = GLOBAL_APISERVER + '/private/labsin/productos/obtener_productos/';
        const { data } = await axios.get(url, { params });
        if (data?.response === 'success') {
          this.productos = Array.isArray(data.data) ? data.data : [];
          this.total_de_resultados = data.total_registros ?? this.productos.length ?? 0;
          this.total_de_paginas = data.total_paginas ?? 1;
        } else {
          this.productos = [];
          this.total_de_resultados = 0;
          this.total_de_paginas = 1;
          toastr.error('No se pudieron obtener los productos.');
        }
      } catch (e) {
        console.error(e);
        toastr.error('Error al obtener los productos.');
      } finally {
        this.cargando = false;
      }
    },
    mover_pagina(p) {
      if (p < 1 || p > this.total_de_paginas) return;
      this.pagina_actual = p;
      this.obtener_productos();
    },
    buscar() {
      this.pagina_actual = 1;
      if (!this.q || this.q.trim() === '') {
        this.obtener_productos(); // restaurar todo si está vacío
      } else {
        this.obtener_productos(); // buscar coincidencias
      }
    },
    agregar(p) {
      const idx = this.carrito.findIndex(x => x.ID_PRODUCTO === p.ID_PRODUCTO);
      if (idx >= 0) {
        toastr.info('El producto ya está en el resumen.');
        return;
      }
      const unidad = (p.UNIDAD_MEDIDA || '').toLowerCase();
      const unidades_decimales = ["ml", "g", "gr", "kg", "l"];
      this.carrito.push({
        ID_PRODUCTO: p.ID_PRODUCTO,
        NOMBRE: p.NOMBRE,
        CODIGO_CATALOGO: p.CODIGO_CATALOGO,
        UNIDAD_MEDIDA: p.UNIDAD_MEDIDA,
        PERMITE_DECIMALES: unidades_decimales.includes(unidad),
        CANTIDAD: unidades_decimales.includes(unidad) ? 0.00 : 1,
        EXISTENCIAS_TOTALES: p.EXISTENCIAS_TOTALES || 0,
        ALMACENES: p.ALMACENES || []
      });
      this.total_paginas_carrito; // recalcular paginación
    },
    quitar(i) {
      this.carrito.splice(i, 1);
      if (this.pagina_carrito > this.total_paginas_carrito) {
        this.pagina_carrito = this.total_paginas_carrito;
      }
    },
    async guardar() {
      if (this.carrito.length === 0) {
        toastr.warning('No hay productos para guardar.');
        return;
      }
      if (!this.requisicion.ID_REQUISICION) {
        toastr.error('No hay ID de requisición válido.');
        return;
      }
      for (const item of this.carrito) {
        if (!item.CANTIDAD || item.CANTIDAD <= 0) {
          toastr.warning(`La cantidad de ${item.NOMBRE} debe ser mayor a 0`);
          return;
        }
        const unidad = (item.UNIDAD_MEDIDA || "").toLowerCase();
        const unidades_enteras = ["pieza", "piezas", "unidad", "unidades"];
        if (unidades_enteras.includes(unidad) && !Number.isInteger(item.CANTIDAD)) {
          toastr.warning(`La cantidad de ${item.NOMBRE} debe ser un número entero (${unidad})`);
          return;
        }
      }
      try {
        const payload = {
          ID_REQUISICION: this.requisicion.ID_REQUISICION,
          items: this.carrito.map(item => ({
            ID_PRODUCTO: item.ID_PRODUCTO,
            CANTIDAD_SOLICITADA: item.CANTIDAD
          }))
        };
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/insert_items/';
        const { data } = await axios.post(url, payload);
        if (data?.response === 'success') {
          toastr.success(data.message || 'Productos guardados con éxito.');
          this.carrito = [];
          this.pagina_carrito = 1;
          this.obtener_productos();
        } else {
          toastr.error(data.message || 'Error al guardar productos.');
        }
      } catch (e) {
        console.error(e);
        toastr.error('Error de conexión al guardar productos.');
      }
    },
    step_por_unidad(unidad) {
      unidad = (unidad || "").toLowerCase();
      const unidades_decimales = ["ml", "g", "gr", "kg", "l"];
      return unidades_decimales.includes(unidad) ? "0.01" : "1";
    }
  },
  watch: {
    q(newVal) {
      clearTimeout(this.debounceTimer);
      this.debounceTimer = setTimeout(() => {
        this.pagina_actual = 1;
        this.obtener_productos();
      }, 400); // 400ms para evitar saturar el backend
    },
    categoria(newVal, oldVal) {
      if (newVal !== oldVal) {
        this.pagina_actual = 1;
        this.obtener_productos();
      }
    }
  }
});

var appModalRequisicion = new Vue({
  el: "#vue-modal-requisicion-impresion",
  data: {
    requisicion: {},
    proveedor: {},
    items: [],
    items_filtrados: [],
    pdfDocument: null
  },
  mounted: async function () {
    $('#vue-modal-requisicion-impresion').on('hidden.bs.modal', function () {
        appModalRequisicion.requisicion = {};
        appModalRequisicion.proveedor = {};
        appModalRequisicion.items = [];
        appModalRequisicion.items_filtrados = [];
        appModalRequisicion.pdfDocument = null;
    });
    $('#visor_requisicion').on('hidden.bs.modal', function () {
        const iframe = document.getElementById('iframePreviewPDF');
        if (iframe) {
          iframe.src = 'about:blank';
        }
    });
  },
  methods: {
    async mostrar_requisicion() {
      try {
        const logoBase64 = await this.getBase64Image('assets/images/labsin-logo.jpg');
        let docDefinition = {
          pageSize: 'LETTER',
          pageMargins: [40, 100, 40, 80],
          
          header: function(currentPage, pageCount, pageSize) {
            return {
              stack: [
                {
                  columns: [
                    {
                      image: logoBase64,
                      width: 70,
                      margin: [40, 20, 10, 0]
                    },
                    {
                      stack: [
                        {
                          text: 'Laboratorio de Análisis Biomédicos de Sinaloa',
                          fontSize: 16,
                          bold: true,
                          alignment: 'center',
                          margin: [0, 20, 0, 3]
                        },
                        {
                          text: 'Requisición de Insumos',
                          fontSize: 16,
                          bold: true,
                          alignment: 'center'
                        }
                      ],
                      width: '*',
                      margin: [0, 0, 40, 0]
                    }
                  ]
                },
                {
                  canvas: [
                    {
                      type: 'line',
                      x1: 40,
                      y1: 10,
                      x2: pageSize.width - 40,
                      y2: 10,
                      lineWidth: 2,
                      lineColor: '#505050'
                    }
                  ]
                }
              ]
            };
          },
          
          content: [
            // ENCABEZADO AMARILLO - DATOS DEL PROVEEDOR
            {
              table: {
                widths: ['15%', '40%', '15%', '30%'],
                body: [
                  [
                    {
                      text: 'DATOS DEL PROVEEDOR',
                      fillColor: '#FFFF00',
                      bold: true,
                      fontSize: 10,
                      alignment: 'center',
                      colSpan: 4,
                    },
                    {}, {}, {}
                  ],
                  [
                    { text: 'Empresa', bold: true, rowSpan: 2, fontSize: 8 },
                    { text: this.requisicion.PROVEEDOR || '', rowSpan: 2, fontSize: 8 },
                    { text: 'Núm. Req.', bold: true, fontSize: 8 },
                    { text: this.requisicion.FOLIO || '', fontSize: 8 }
                  ],
                  [
                    {}, {},
                    { text: 'Fecha', bold: true, fontSize: 8 },
                    { text: this.requisicion.Fecha || '', fontSize: 8 }
                  ],
                  [
                    { text: 'Contacto', bold: true, rowSpan: 2, fontSize: 8 },
                    { text: this.proveedor.CONTACTO || '', rowSpan: 2, fontSize: 8 },
                    { text: 'Tel', bold: true, rowSpan: 2, fontSize: 8 },
                    { text: this.proveedor.TELEFONO || '', rowSpan: 2, fontSize: 8 }
                  ],
                  [{}, {}, {}, {}]
                ]
              },
              layout: 'grid',
              margin: [0, 0, 0, 5]
            },

            // Llegó temperatura
            {
              text: this.requisicion.TEMPERATURA ? 
                `Llegó temperatura: ${this.requisicion.TEMPERATURA}°C` : 
                'Llegó temperatura: _____________________',
              alignment: 'right',
              bold: true,
              fontSize: 10,
              margin: [0, 0, 0, 5]
            },

            // TABLA DE PRODUCTOS
            this.generarTablaProductos(),

            // OBSERVACIONES
            {
              table: {
                widths: ['20%', '80%'],
                body: [
                  [
                    { text: 'Observaciones:', bold: true, fontSize: 10 },
                    { text: '', margin: [3, 10] }
                  ]
                ]
              },
              layout: 'grid',
              margin: [0, 0, 0, 0]
            },

            // CONTROL ENTREGAS PARCIALES
            {
              table: {
                widths: ['*', '15%', '15%', '15%', '15%', '15%'],
                body: [
                  [
                    { text: 'Control Entregas Parciales', bold: true, rowSpan: 2, fontSize: 10 },
                    { text: '', margin: [3, 3] },
                    { text: '', margin: [3, 3] },
                    { text: '', margin: [3, 3] },
                    { text: '', margin: [3, 3] },
                    { text: '', margin: [3, 3] }
                  ],
                  [
                    {},
                    { text: '', margin: [3, 3] },
                    { text: '', margin: [3, 3] },
                    { text: '', margin: [3, 3] },
                    { text: '', margin: [3, 3] },
                    { text: '', margin: [3, 3] }
                  ]
                ]
              },
              layout: 'grid',
              margin: [0, 0, 0, 10]
            },

            // FIRMAS FINALES
            {
              columns: [
                {
                  width: '30%',
                  table: {
                    widths: ['100%'],
                    body: [
                      [{
                        stack: [
                          { 
                            text: 'Autorizo Requisición', 
                            bold: true, 
                            alignment: 'center', 
                            fontSize: 10, 
                            margin: [0, 5, 0, 5] 
                          },
                          { 
                            text: '', 
                            margin: [0, 30, 0, 0] 
                          },
                          { 
                            text: 'QFB. Patricia Moreno Campaña', 
                            alignment: 'center', 
                            fontSize: 9, 
                            margin: [0, 0, 0, 5] 
                          }
                        ]
                      }]
                    ]
                  },
                  layout: {
                    hLineWidth: function(i, node) { return 1; },
                    vLineWidth: function(i, node) { return 1; },
                    hLineColor: function(i, node) { return '#000000'; },
                    vLineColor: function(i, node) { return '#000000'; }
                  }
                },
                {
                  width: '5%',
                  text: ''
                },
                {
                  width: '30%',
                  table: {
                    widths: ['100%'],
                    body: [
                      [{
                        stack: [
                          { 
                            text: 'Reviso Insumos', 
                            bold: true, 
                            alignment: 'center', 
                            fontSize: 10, 
                            margin: [0, 5, 0, 5] 
                          },
                          { 
                            text: '', 
                            margin: [0, 30, 0, 0] 
                          },
                          { 
                            text: 'Nombre y Firma de quien reviso', 
                            alignment: 'center', 
                            fontSize: 9, 
                            margin: [0, 0, 0, 5] 
                          }
                        ]
                      }]
                    ]
                  },
                  layout: {
                    hLineWidth: function(i, node) { return 1; },
                    vLineWidth: function(i, node) { return 1; },
                    hLineColor: function(i, node) { return '#000000'; },
                    vLineColor: function(i, node) { return '#000000'; }
                  }
                },
                {
                  width: '5%',
                  text: ''
                },
                {
                  width: '30%',
                  table: {
                    widths: ['100%'],
                    body: [
                      [{
                        stack: [
                          { 
                            text: 'Fecha de revisión', 
                            bold: true, 
                            alignment: 'center', 
                            fontSize: 10, 
                            margin: [0, 5, 0, 5] 
                          },
                          { 
                            text: '', 
                            margin: [0, 40, 0, 0] 
                          },
                          { 
                            text: '', 
                            margin: [0, 0, 0, 5] 
                          }
                        ]
                      }]
                    ]
                  },
                  layout: {
                    hLineWidth: function(i, node) { return 1; },
                    vLineWidth: function(i, node) { return 1; },
                    hLineColor: function(i, node) { return '#000000'; },
                    vLineColor: function(i, node) { return '#000000'; }
                  }
                }
              ],
              columnGap: 10,
              margin: [0, 0, 0, 20]
            }
          ],
          
          footer: function(currentPage, pageCount, pageSize) {
            return {
              table: {
                widths: ['50%', '50%'],
                heights: [50],
                body: [
                  [
                    {
                      stack: [
                        {
                          text: 'LABSIN, S.C. Av. Álvaro Obregón 623 Nte. Int. 15 y 16. Culiacán, Sin.',
                          fontSize: 8,
                          color: 'white',
                          bold: true,
                          margin: [0, 0, 0, 2]
                        },
                        {
                          text: 'Tel. 667-716-16-26 e-mail: labsin@labsin.com',
                          fontSize: 8,
                          color: 'white',
                          bold: true
                        }
                      ],
                      fillColor: '#FF0000',
                      margin: [5, 8, 5, 8]
                    },
                    {
                      table: {
                        widths: ['100%'],
                        body: [[
                          {
                            stack: [
                              {
                                columns: [
                                  { text: 'Responsable:', fontSize: 8, bold: true, width: 'auto', margin: [0, 0, 3, 0] },
                                  { text: 'S.S.A. 12259', fontSize: 8, bold: true, width: '*', alignment: 'right' }
                                ],
                                margin: [0, 0, 0, 2]
                              },
                              {
                                columns: [
                                  { text: 'QFB. Patricia Moreno Campaña', fontSize: 8, bold: true, width: 'auto', margin: [0, 0, 3, 0] },
                                  { text: 'C.P. 653522', fontSize: 8, bold: true, width: '*', alignment: 'right' }
                                ],
                                margin: [0, 0, 0, 2]
                              },
                              {
                                text: `Código Registro: REG 192 Versión: 3 Fecha: ${appModalRequisicion.requisicion.Fecha || ''}`,
                                fontSize: 8,
                                bold: true,
                                alignment: 'center',
                                margin: [0, 2, 0, 0]
                              }
                            ],
                            border: [false, true, false, false], // 👈 solo borde superior
                            margin: [5, 8, 5, 8]
                          }
                        ]]
                      },
                      layout: {
                        hLineWidth: function (i, node) { return i === 0 ? 1 : 0; }, // 👈 línea superior
                        hLineColor: function () { return '#000000'; },
                        vLineWidth: function () { return 0; } // sin bordes verticales
                      }
                    }
                  ]
                ]
              },
              layout: 'noBorders',
              margin: [40, 10, 40, 20]
            };
          },

          styles: {
            tableHeader: {
              bold: true,
              fontSize: 10,
              color: 'black'
            }
          }
        };

        // Crear el documento PDF
        this.pdfDocument = pdfMake.createPdf(docDefinition);
        $("#modal-titulo").html("Vista previa: " + this.requisicion.FOLIO);
        $('#visor_requisicion').modal('show');
        $('#visor_requisicion').on('shown.bs.modal', () => {
          this.pdfDocument.getDataUrl((dataUrl) => {
            const iframe = document.getElementById('iframePreviewPDF');
            if (iframe) {
              iframe.src = dataUrl + "#page=1&zoom=95";
            } else {
              console.error('No se encontró el iframe con id="iframePreviewPDF"');
            }
          });
        });

      } catch (error) {
        console.error('Error al generar el PDF:', error);
        alert('Hubo un error al generar la vista previa del PDF');
      }
    },

    imprimir() {
      if (this.pdfDocument) {
        this.pdfDocument.print();
      } else {
        console.error('No hay documento PDF disponible para imprimir');
        alert('No hay documento disponible para imprimir');
      }
    },

    descargar() {
      if (this.pdfDocument) {
        const nombreArchivo = `Requisicion_${this.requisicion.FOLIO || 'sin_folio'}.pdf`;
        this.pdfDocument.download(nombreArchivo);
      } else {
        console.error('No hay documento PDF disponible para descargar');
        alert('No hay documento disponible para descargar');
      }
    },

    generarTablaProductos() {
      const productos = this.items_filtrados || this.items || [];
      const maxFilas = this.items_filtrados.length > 19 ? this.items_filtrados.length : 19;
      
      const headerRow = [
        {
          text: 'DESCRIPCIÓN DE INSUMOS SOLICITADOS',
          fillColor: '#FFFF00',
          bold: true,
          fontSize: 10,
          alignment: 'center',
          colSpan: 8,
        },
        {}, {}, {}, {}, {}, {}, {}
      ];

      const subHeaderRow1 = [
        { text: 'No. Cat.', fontSize: 8, bold: true, alignment: 'center', rowSpan: 2 },
        { text: 'Cantidad', fontSize: 8, bold: true, alignment: 'center', rowSpan: 2 },
        { text: 'Producto', fontSize: 8, bold: true, alignment: 'center', rowSpan: 2 },
        { 
          text: 'Evaluación (Para uso exclusivo de LABSIN)', 
          fontSize: 8, 
          bold: true, 
          alignment: 'center', 
          colSpan: 5,
          fillColor: '#000000',
          color: 'white',
        },
        {}, {}, {}, {}
      ];

      const subHeaderRow2 = [
        {}, {},  {},
        { text: 'Pedido completo', fontSize: 7, bold: true, alignment: 'center' },
        { text: 'Empaque buen estado', fontSize: 7, bold: true, alignment: 'center' },
        { text: 'Fecha caducidad adecuada', fontSize: 7, bold: true, alignment: 'center' },
        { text: 'Temperatura adecuada', fontSize: 7, bold: true, alignment: 'center' },
        { text: 'Precio pactado', fontSize: 7, bold: true, alignment: 'center' }
      ];

      const productRows = [];
      for (let i = 0; i < maxFilas; i++) {
        const prod = productos[i];
        if (prod) {
          productRows.push([
            { text: prod.CODIGO_CATALOGO || '', fontSize: 8, alignment: 'center' },
            { text: parseFloat(prod.CANTIDAD_SOLICITADA).toFixed(2) || '', fontSize: 8, alignment: 'center' },
            { text: prod.NOMBRE || '', fontSize: 8 },
            { text: prod.PEDIDO_COMPLETO === 'S' ? 'SÍ' : prod.PEDIDO_COMPLETO === 'N' ? 'NO' : '', fontSize: 8, alignment: 'center' },
            { text: prod.EMPAQUE_ESTADO === 'S' ? 'SÍ' : prod.EMPAQUE_ESTADO === 'N' ? 'NO' : '', fontSize: 8, alignment: 'center' },
            { text: prod.FECHA_ADECUADA === 'S' ? 'SÍ' : prod.FECHA_ADECUADA === 'N' ? 'NO' : '', fontSize: 8, alignment: 'center' },
            { text: prod.TEMPERATURA_ADECUADA === 'S' ? 'SÍ' : prod.TEMPERATURA_ADECUADA === 'N' ? 'NO' : '', fontSize: 8, alignment: 'center' },
            { text: prod.PRECIO_PACTADO === 'S' ? 'SÍ' : prod.PRECIO_PACTADO === 'N' ? 'NO' : '', fontSize: 8, alignment: 'center' }
          ]);
        } else {
          productRows.push([
            { text: '', margin: [2, 4] },
            { text: '', margin: [2, 4] },
            { text: '', margin: [2, 4] },
            { text: '', margin: [2, 4] },
            { text: '', margin: [2, 4] },
            { text: '', margin: [2, 4] },
            { text: '', margin: [2, 4] },
            { text: '', margin: [2, 4] }
          ]);
        }
      }

      return {
        table: {
          widths: ['10%', '10%', '30%', '10%', '10%', '10%', '10%', '10%'],
          body: [
            headerRow,
            subHeaderRow1,
            subHeaderRow2,
            ...productRows
          ]
        },
        layout: 'grid',
        margin: [0, 0, 0, 0]
      };
    },

    async getBase64Image(imgUrl) {
      return new Promise((resolve, reject) => {
        const img = new Image();
        img.crossOrigin = 'Anonymous';
        img.onload = function() {
          const canvas = document.createElement('canvas');
          canvas.width = img.width;
          canvas.height = img.height;
          const ctx = canvas.getContext('2d');
          ctx.drawImage(img, 0, 0);
          const dataURL = canvas.toDataURL('image/jpeg');
          resolve(dataURL);
        };
        img.onerror = function() {
          console.warn('Error al cargar la imagen:', imgUrl);
          // Resolver con una imagen vacía o un placeholder
          resolve('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        };
        img.src = imgUrl;
      });
    }
  }
})

var appVerRequisicion = new Vue({
  el: '#appVerRequisicion',
  vuetify: new Vuetify(),
  data: {
    requisicion: {},
    items: [],
    proveedor: {},
    items_filtrados: [],
    cargando: false,
    modoEdicion: false,
    pagina_actual: 1,
    registros_pagina: 10,
    item_a_eliminar: null,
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

    async guardar_cantidad(item) {
      if (!item.CANTIDAD_SOLICITADA || item.CANTIDAD_SOLICITADA <= 0) return;
      const unidad = (item.UNIDAD_MEDIDA || "").toLowerCase();
      const unidades_enteras = ["pieza", "piezas", "unidad", "unidades"];
      if (unidades_enteras.includes(unidad) && !Number.isInteger(item.CANTIDAD_SOLICITADA)) return;
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/update_item/';
        const payload = { ID_ITEM: item.ID_ITEM, CANTIDAD_SOLICITADA: item.CANTIDAD_SOLICITADA };
        const { data } = await axios.put(url, payload);
        $('#toast_actualizado').toast('show');
      } catch (e) {}
    },

    pedir_confirmacion(item) {
      this.item_a_eliminar = item;
      $('#modal_confirmar_eliminar').modal('show');
    },

    async confirmar_eliminacion() {
      const item = this.item_a_eliminar;
      if (!item) return;
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/delete_item/';
        const { data } = await axios.delete(url, { data: { ID_ITEM: item.ID_ITEM } });
        if (data?.response === 'success') {
          this.items = this.items.filter(it => it.ID_ITEM !== item.ID_ITEM);
          this.filtrar_items_interno(this.busqueda);
          if (this.items_paginados.length === 0 && this.pagina_actual > 1) this.pagina_actual--;
        }
      } catch (e) {}
      finally {
        this.item_a_eliminar = null;
        $('#modal_confirmar_eliminar').modal('hide');
      }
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
    },

    async guardar_fecha_comprometida(requisicion) {
      if (!requisicion.ID_REQUISICION) return;
      try {
        const payload = {
          ID_REQUISICION: requisicion.ID_REQUISICION,
          FECHA_COMPROMETIDA_PROVEEDOR: requisicion.FechaComprometidaProveedor
        };
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/update_requisicion/';
        await axios.put(url, payload);
        location.reload();
      } catch (e) {}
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



