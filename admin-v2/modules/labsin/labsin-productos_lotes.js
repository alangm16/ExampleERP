axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: {
        busqueda: '',
        fecha_desde: '',
        fecha_hasta: '',
        total_de_resultados: 0
    },
    methods: {
        buscar: function() {
            appTabla.pagina_actual = 1;
            appTabla.obtener_lotes_backend();
        },
        show_modal_insertar: function() {
            appModal.show_modal_insertar();
        }
    }
});

var appTabla = new Vue({
    el: '#vue-app',
    data: {
        lotes: [],
        pagina_actual: 1,
        total_de_paginas: 1,
        cantidad_registros_elegida: 25,
        cantidades_registros: [10, 25, 50, 100],
    },
    methods: {
        obtener_lotes_backend: async function() {
            let params = {
                busqueda: appSubheader.busqueda,
                fecha_desde: appSubheader.fecha_desde,
                fecha_hasta: appSubheader.fecha_hasta,
                pagina: this.pagina_actual,
                registros_pagina: this.cantidad_registros_elegida
            };
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/lotes/obtener_lotes/', { params });
            this.lotes = response.data.data;
            this.total_de_paginas = response.data.total_de_paginas || 1;
            appSubheader.total_de_resultados = response.data.total_de_resultados || this.lotes.length;
        },
        mover_pagina: function(pagina) {
            if(pagina < 1 || pagina > this.total_de_paginas) return;
            this.pagina_actual = pagina;
            this.obtener_lotes_backend();
        },
        ver_detalle: async function(_id) {
            window.location.href = '?view=labsin-productos_lote-detalle&id=' + _id;
        },
        show_modal_editar: function(lote) {
            appModal.show_modal_editar(lote);
        },
        eliminar_lote: async function(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: 'Esta acción archivará el lote.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/labsin/lotes/delete_lote/?id=' + id);
                    if(response.data.response === 'success') {
                        toastr.success(response.data.message);
                        this.obtener_lotes_backend();
                    } else {
                        toastr.error(response.data.message);
                    }
                }
            });
        }
    },
    mounted: function() {
        this.obtener_lotes_backend();
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        obj_lote: {
            ID: null,
            CODIGO_LOTE: '',
            FECHA_CADUCIDAD: '',
            TEMPERATURA_RECEPCION: '',
            FECHA_INGRESO: '',
            REQUISICION_ID: ''
        },
        requisiciones: [],
        modo_edicion: false
    },
    methods: {
        async cargar_requisiciones() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_requisiciones/');
            this.requisiciones = response.data.data || [];
        },
        show_modal_insertar: async function() {
            this.modo_edicion = false;
            this.obj_lote = {
                ID: null,
                CODIGO_LOTE: '',
                FECHA_CADUCIDAD: '',
                TEMPERATURA_RECEPCION: '',
                FECHA_INGRESO: '',
                REQUISICION_ID: ''
            };
            await this.cargar_requisiciones();
            document.getElementById('modal-titulo').textContent = 'Nuevo lote';
            $('#vue-modal-insertar-editar').modal('show');
        },
        show_modal_editar: async function(lote) {
            this.modo_edicion = true;
            this.obj_lote = Object.assign({}, lote);
            await this.cargar_requisiciones();
            document.getElementById('modal-titulo').textContent = 'Editar lote';
            $('#vue-modal-insertar-editar').modal('show');
        },
        guardar: async function() {
            let payload = Object.assign({}, this.obj_lote);
            let response;
            if(this.modo_edicion) {
                delete payload.FOLIO_REQUISICION;
                response = await axios.put(GLOBAL_APISERVER + '/private/labsin/lotes/update_lote/', payload);
            } else {
                delete payload.ID;
                response = await axios.post(GLOBAL_APISERVER + '/private/labsin/lotes/insert_lote/', payload);
            }
            if(response.data.response === 'success') {
                toastr.success(response.data.message);
                $('#vue-modal-insertar-editar').modal('hide');
                appTabla.obtener_lotes_backend();
            } else {
                toastr.error(response.data.message);
            }
        }
    }
});

var appModalEntrada = new Vue({
    el: '#vue-modal-entrada-lote',
    data: {
        id_lote: null,
        entradas_lote: [],
        almacenes_disponibles: [],
        guardando: false
    },
    methods: {
        show_modal_entrada: async function(lote) {
            this.id_lote = lote.ID;
            this.entradas_lote = [this.nueva_fila_entrada()];
            await this.cargar_almacenes();
            $('#vue-modal-entrada-lote').modal('show');
        },
        cargar_almacenes: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/almacenes/obtener_almacenes/?pagina=1&registros_pagina=1000');
            this.almacenes_disponibles = response.data.data || [];
        },
        nueva_fila_entrada: function() {
            return {
                busqueda_producto: '',
                productos_disponibles: [],
                producto_seleccionado: null,
                id_almacen: '',
                existencias: '',
                costo: ''
            };
        },
        agregar_fila_entrada: function() {
            this.entradas_lote.push(this.nueva_fila_entrada());
        },
        eliminar_fila_entrada: function(idx) {
            this.entradas_lote.splice(idx, 1);
        },
        buscar_producto: function(idx) {
            let entrada = this.entradas_lote[idx];
            if (!entrada.busqueda_producto || entrada.busqueda_producto.length < 2) {
                entrada.productos_disponibles = [];
                return;
            }
            axios.get(GLOBAL_APISERVER + '/private/labsin/productos/obtener_productos/?busqueda=' + encodeURIComponent(entrada.busqueda_producto) + '&pagina=1&registros_pagina=10')
                .then(response => {
                    entrada.productos_disponibles = response.data.data || [];
                });
        },
        seleccionar_producto: function(idx, producto) {
            let entrada = this.entradas_lote[idx];
            entrada.producto_seleccionado = producto;
            entrada.busqueda_producto = producto.NOMBRE + ' (' + producto.SKU + ')';
            entrada.productos_disponibles = [];
        },
        guardar_entradas_lote: async function() {
            if (this.guardando) return;
            let payload = [];
            for (let entrada of this.entradas_lote) {
                if (!entrada.producto_seleccionado || !entrada.id_almacen || !entrada.existencias || !entrada.costo) {
                    toastr.error('Completa todos los campos de cada producto');
                    return;
                }
                payload.push({
                    ID_LOTE: this.id_lote,
                    ID_ALMACEN: entrada.id_almacen,
                    ID_PRODUCTO: entrada.producto_seleccionado.ID_PRODUCTO,
                    EXISTENCIAS: entrada.existencias,
                    COSTO: entrada.costo
                });
            }
            this.guardando = true;
            let response = await axios.post(GLOBAL_APISERVER + '/private/labsin/lotes/registrar_entradas/', payload);
            this.guardando = false;
            if (response.data.response === 'success') {
                toastr.success(response.data.message);
                $('#vue-modal-entrada-lote').modal('hide');
                appTabla.obtener_lotes_backend();
            } else {
                toastr.error(response.data.message);
            }
        }
    }
});

// Integrar método en appTabla para abrir el modal de entrada
appTabla.show_modal_entrada = function(lote) {
    appModalEntrada.show_modal_entrada(lote);
};
// Integrar método en appTabla para abrir el modal de detalle
appTabla.show_modal_detalle = function(lote) {
    appModalDetalle.show_modal_detalle(lote);
};