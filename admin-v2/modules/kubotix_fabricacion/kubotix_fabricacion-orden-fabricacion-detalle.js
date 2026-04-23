axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        orden: {},
        productos: [],
        productos_filtrados: [],
        clientes: [],
        almacenes: [],
        status_ordenes: [],
        productos_inventario: [],
        filtro_actual: null
    },
    mounted: function(){
        this.cargar_datos_iniciales();
        this.cargar_orden_fabricacion();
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
        cargar_datos_iniciales: async function() {
            try {
                bloquear_elemento('body', '#000000', 0.2, null, "Cargando datos...");
                
                // Cargar clientes
                let response_clientes = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/clientes/');
                this.clientes = response_clientes.data.data;
                
                // Cargar almacenes
                let response_almacenes = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/almacenes/');
                this.almacenes = response_almacenes.data.data;
                
                // Cargar status de órdenes
                let response_status = await axios.get(GLOBAL_APISERVER + '/private/kubotix/fabricacion/status_ordenes/');
                this.status_ordenes = response_status.data.data;
                
                // Cargar productos de inventario
                let response_productos = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/');
                this.productos_inventario = response_productos.data.data;
                
            } catch (error) {
                console.error('Error cargando datos iniciales:', error);
                toastr.error('Error al cargar datos iniciales');
            } finally {
                desbloquear_elemento('body');
            }
        },
        
        cargar_orden_fabricacion: async function() {
            try {
                bloquear_elemento('body', '#000000', 0.2, null, "Cargando orden...");
                
                let id_orden = new URLSearchParams(window.location.search).get('id');
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/fabricacion/orden_fabricacion/?id=' + id_orden);
                
                if (response.data.response === 'success') {
                    this.orden = response.data.data;
                } else {
                    toastr.error('Error al cargar la orden de fabricación');
                }
                
            } catch (error) {
                console.error('Error cargando orden:', error);
                toastr.error('Error al cargar la orden de fabricación');
            } finally {
                desbloquear_elemento('body');
            }
        },
        
        cargar_detalle_productos: async function() {
            try {
                bloquear_elemento('body', '#000000', 0.2, null, "Cargando productos...");
                
                let id_orden = new URLSearchParams(window.location.search).get('id');
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/fabricacion/detalle_orden_fabricacion/?id_orden=' + id_orden);
                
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
                desbloquear_elemento('body');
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
        
        exportar_excel: function() {
            try {
                // Crear tabla temporal para exportar
                let tabla = document.getElementById('tabla-productos');
                if (!tabla) {
                    toastr.error('No se pudo generar el archivo Excel');
                    return;
                }
                
                // Usar la librería de exportación si está disponible
                if (typeof exportTableToExcel === 'function') {
                    exportTableToExcel('tabla-productos', 'Productos_Orden_Fabricacion_' + this.orden.CODIGO);
                    toastr.success('Archivo Excel generado correctamente');
                } else {
                    // Fallback: descargar como CSV
                    this.descargar_csv();
                }
                
            } catch (error) {
                console.error('Error exportando Excel:', error);
                toastr.error('Error al generar el archivo Excel');
            }
        },
        
        descargar_csv: function() {
            try {
                let csv = 'ID,SKU,PRODUCTO,SOLICITADOS,FABRICADOS,COSTO INDIVIDUAL,INCIDENCIAS\n';
                
                this.productos.forEach(producto => {
                    csv += `${producto.ID},"${producto.CODIGO_PRODUCTO}","${producto.NOMBRE_PRODUCTO}",${producto.CANTIDAD_SOLICITADA},${producto.CANTIDAD_FABRICADA || 0},${producto.PRECIO_UNITARIO || 0},"${producto.INCIDENCIAS || 'Sin Incidencias'}"\n`;
                });
                
                let blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                let link = document.createElement('a');
                let url = URL.createObjectURL(blob);
                link.setAttribute('href', url);
                link.setAttribute('download', 'Productos_Orden_Fabricacion_' + this.orden.CODIGO + '.csv');
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                toastr.success('Archivo CSV descargado correctamente');
                
            } catch (error) {
                console.error('Error descargando CSV:', error);
                toastr.error('Error al descargar el archivo CSV');
            }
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