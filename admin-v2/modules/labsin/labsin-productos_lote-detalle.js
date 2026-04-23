axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        lote: {},
        productos: [],
        productos_filtrados: [],
        filtro_actual: null
    },
    mounted: function(){
        this.cargar_lote();
        this.cargar_detalle_productos();
    },
    watch: {
        productos: {
            handler: function(newProductos) {
                // Actualizar el número de productos en appSearch
                if (appSearch) {
                    appSearch.num_productos = newProductos.length;
                }
            },
            deep: true
        }
    },
    methods: {
        cargar_lote: async function() {
            try {
                this.bloquear_elemento('body', '#000000', 0.2, null, "Cargando lote...");
                
                let id_lote = new URLSearchParams(window.location.search).get('id');
                let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/lotes/lote_by_id/?id=' + id_lote);
                
                if (response.data.response === 'success') {
                    this.lote = response.data.data;
                } else {
                    toastr.error('Error al cargar el lote');
                }
                
            } catch (error) {
                console.error('Error cargando lote:', error);
                toastr.error('Error al cargar el lote');
            } finally {
                this.desbloquear_elemento('body');
            }
        },
        
        cargar_detalle_productos: async function() {
            try {
                this.bloquear_elemento('body', '#000000', 0.2, null, "Cargando productos...");
                
                let id_lote = new URLSearchParams(window.location.search).get('id');
                let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/lotes/productos_lote/?id_lote=' + id_lote);
                
                if (response.data.response === 'success') {
                    this.productos = response.data.data;
                    this.productos_filtrados = this.productos; // Inicialmente mostrar todos
                } else {
                    toastr.error('Error al cargar los productos de la orden');
                }
                
            } catch (error) {
                console.error('Error cargando productos:', error);
                toastr.error('Error al cargar los productos de la orden');
            } finally {
                this.desbloquear_elemento('body');
            }
        },
        
        establecer_filtro: function(filtro = null) {
            this.filtro_actual = filtro;
            
            if (!filtro) {
                // Mostrar todos
                this.productos_filtrados = this.productos;
            } else {
                // Aplicar filtro
                this.productos_filtrados = this.productos.filter(producto => {
                    const estado = producto.ESTADO ? producto.ESTADO.toLowerCase() : 'pendiente';
                    
                    switch(filtro) {
                        case 'en_proceso':
                            return estado.includes('en proceso') || estado.includes('en_proceso');
                        case 'completado':
                            return estado.includes('completado') || estado.includes('enviado');
                        case 'con_incidencias':
                            return producto.INCIDENCIAS && producto.INCIDENCIAS.trim() !== '';
                        default:
                            return true;
                    }
                });
            }
        },

        bloquear_elemento: function (_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
        {
            let block_options = {};

            if (_overlayColor)
                block_options.overlayColor = _overlayColor;
            if (_opacity)
                block_options.opacity = _opacity;
            if (_state)
                block_options.state = _state;
            if (_message)
                block_options.message = _message;

            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function (_obj) // Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        },
        
        formatear_fecha: function(fecha) {
            if (!fecha) return 'Sin programar';
            return new Date(fecha).toLocaleDateString('es-ES');
        },
        
        formatear_fecha_hora: function(fecha) {
            if (!fecha) return 'No disponible';
            return new Date(fecha).toLocaleString('es-ES');
        }
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        // Datos del toolbar si es necesario
        num_productos: 0,
    },
    mounted: function(){
        // Inicialización del toolbar
    },
    methods: {
        // Métodos del toolbar si es necesario
    }
}); 