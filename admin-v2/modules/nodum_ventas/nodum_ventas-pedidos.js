axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSearch.$forceUpdate();
        });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        lista_clientes: [],
        cliente_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_status: [],
        status_elegido: null,

        busqueda: "",
        filtro_estatus: null,
        filtro_almacen: null,
        filtro_tipo: null,

        fecha_desde: null,
        fecha_hasta: null,
        total_de_resultados:"",
        almacen:"",
        configuracion_pickup: false,
        datos_exportar: [],
    },
    mounted: async function () {
        this.get_lista_clientes();
        this.get_lista_almacenes();
        await this.cargar_pickup_configuraciones();
    },
    methods: {       
        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_clientes/');

            if(response.data.response == "success")
            {
                this.lista_clientes = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            }             
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_almacenes/');

            if(response.data.response == "success")
            {
                this.lista_almacenes = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            } 
        },

        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_pedidos();

            desbloquear_elemento('body');
        },
        habilitar_configuraciones: function()
        {
            appContent.habilitar_configuraciones();
        },
        cargar_pickup_configuraciones: async function() 
        {
            let respuesta = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/configuracion/activar_pickup');
            if(respuesta.data.response == "success")
            {
                this.configuracion_pickup = respuesta.data.configuraciones;
            }
            else
            {
                global_crear_swalfire_sin_accion(respuesta.data.title, respuesta.data.message, respuesta.data.response, 'Aceptar');
            }
        },
        limpiar_filtros: function() 
        {
            this.busqueda = "";
            this.filtro_estatus = null;
            this.filtro_almacen = null;
            this.filtro_tipo = null;
            this.buscar();
        },
        exportar_datos: function()
        {
            appContent.exportar_reporte();
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        config: {
            activar_recoger: false,
            monto_envio_gratis: 0.0
        },
        lista_pedidos: [],

        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,

        pagina_actual: 1,
        cantidad_registros_elegida: 25,
        cantidad_total_registros: 0,

        // Variables para el modal de pickup
        productos: [],
        productosFiltrados: [],
        busquedaProductos: "",
        configuraciones_previas: null,
        pickup: {
            PICKUP_ACTIVO: false,
            PICKUP_TODOS: false,
            PRODUCTOS_ESPECIFICOS: [],
            MINIMO_ENVIO: null,
            ENVIO_GRATIS_ACTIVO: false,
        },

        filtro_estatus: null,
        filtro_almacen: null,
        lista_almacenes: [],
        filtro_tipo: null,
        datos_exportar: []
        
    },
    mounted: async function(){
        this.get_total_resultados();
        this.filtrar_pedidos();
        this.obtener_configuracion_pickup();
        await this.cargar_todos_los_productos();
        $('#modal-pickup').on('shown.bs.modal', () => {
            this.cargar_todos_los_productos();
        });
        
    },
    methods: {
        get_total_resultados: async function()
        {
            let url = new URL(GLOBAL_APISERVER + '/private/nodum/ventas/pedidos/ventas/sitio/');

            if (appSearch.busqueda)
            {
                url.searchParams.append('busqueda', appSearch.busqueda);
            }
            if (appSearch.filtro_estatus) 
            {
                url.searchParams.append('estatus', appSearch.filtro_estatus);
            }
            if (appSearch.filtro_almacen) 
            {
                url.searchParams.append('almacen', appSearch.filtro_almacen);
            }
            if (appSearch.filtro_tipo) 
            {
                url.searchParams.append('tipo', appSearch.filtro_tipo);
            }

            let response = await axios.get(url.toString());

            if(response.data && response.data.data){
                this.cantidad_total_registros = parseInt(response.data.data.length);
            } 
            else 
            {
                this.cantidad_total_registros = 0;
            }

            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_pedidos: async function()
        {
            let url = new URL(GLOBAL_APISERVER + '/private/nodum/ventas/pedidos/ventas/sitio/');

            if (appSearch.busqueda) 
            {
                url.searchParams.append('busqueda', appSearch.busqueda);
            }

            if (appSearch.filtro_estatus) 
            {
                url.searchParams.append('estatus', appSearch.filtro_estatus);
            }

            if (appSearch.filtro_almacen) 
            {
                url.searchParams.append('almacen', appSearch.filtro_almacen);
            }

            if (appSearch.filtro_tipo) 
            {
                url.searchParams.append('tipo', appSearch.filtro_tipo);
            }

            url.searchParams.append('pagina', this.pagina_actual);
            url.searchParams.append('registros_pagina', this.cantidad_registros_elegida);

            let response = await axios.get(url.toString());
            
            if (response.data && response.data.data) 
            {
                this.lista_pedidos = response.data.data;
            } else 
            {
                this.lista_pedidos = [];
            }

        },
        
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_pedidos();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_pedidos();
            desbloquear_elemento(document.body);
        },
        
        procesar_pedido: async function(_id_pedido)
        {
            bloquear_elemento('vue-modal-procesar_pedido', '#000000', 0.2, null, null);
            await appModalprocesar_pedido.obtener_detalle_pedido(_id_pedido);
            $("#modal-titulo").html('Procesar pedido: '+_id_pedido);
            desbloquear_elemento('vue-modal-procesar_pedido');
        },

        pedido_entregado: async function(_id_pedido)
        {

            swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas marcar el pedido como entregado?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then(async (result) => {
                if(result.isConfirmed) 
                {
                    let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/pedidos/ventas/entregado/?id_pedido=' + _id_pedido);
                    if(response.data.response == "success")
                    {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
                        this.filtrar_pedidos();
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
                    }
                }
            });
        },

        pedido_cancelado: async function(_id_pedido)
        {
            swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas cancelar el pedido?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then(async (result) => {
                if(result.isConfirmed) 
                {
                    let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/pedidos/ventas/cancelar/?id_pedido=' + _id_pedido);
                    if(response.data.response == "success")
                    {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
                        this.filtrar_pedidos();
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
                    }
                }
            });
        },
        cargar_todos_los_productos: async function() 
        {
	        const texto = encodeURIComponent(this.busquedaProductos || "");
	        
            const resp = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/all_productos-inventario-pickup/?busqueda=${texto}`);
            if (resp.data.response === "success")
            {
                    
                this.productos = resp.data.data;
                this.productosFiltrados = [...this.productos];
            } else
            {
                console.warn("No se pudieron cargar productos: ", resp.data.message);
                this.productos = [];
                this.productosFiltrados = [];
            }
            
        },
        filtrar_productos: function() 
        {
            const texto = this.busquedaProductos.trim().toLowerCase();
            if (!texto)
            {
                this.productosFiltrados = [...this.productos];
            } else
            {
                this.productosFiltrados = this.productos.filter(prod => {
                    const nombre = (prod.NOMBRE_PRODUCTO || "").toLowerCase();
                    const sku = (prod.SKU || "").toLowerCase();
                    const descr = (prod.DESCRIPCION || "").toLowerCase();
                    return nombre.includes(texto) || sku.includes(texto) || descr.includes(texto);
                });
            }
            // REMOVIDO: No eliminar productos seleccionados que no aparecen en el filtro
            // const ids_filtrados = this.productosFiltrados.map(prod => prod.ID);
            // this.pickup.PRODUCTOS_ESPECIFICOS = this.pickup.PRODUCTOS_ESPECIFICOS.filter(id => ids_filtrados.includes(id));
        },
        
        habilitar_configuraciones: async function()
        {
            await this.cargar_todos_los_productos();
            $('#modal-pickup').modal('show');
        },

        obtener_configuracion_pickup: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/configuraciones_envio/obtener/');
            if(response.data.response == "success")
            {
                appContent.pickup.PICKUP_ACTIVO = response.data.data.PICKUP_ACTIVO === 1 ? true : false;
                appContent.pickup.PICKUP_TODOS = response.data.data.PICKUP_TODOS === 1 ? true : false;
                appContent.pickup.PRODUCTOS_ESPECIFICOS = response.data.data.PRODUCTOS_ESPECIFICOS || [];
                appContent.pickup.MINIMO_ENVIO = response.data.data.MINIMO_ENVIO || "NO";
                appContent.pickup.ENVIO_GRATIS_ACTIVO = (response.data.data.MINIMO_ENVIO && response.data.data.MINIMO_ENVIO !== "NO" && response.data.data.MINIMO_ENVIO > 0);
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            }
        },
        toggle_seleccionar_todos: function() {
            if (this.pickup.PICKUP_TODOS)
            {
                // Agregar todos los productos filtrados a la selección (sin eliminar los ya seleccionados)
                const idsProductosFiltrados = this.productosFiltrados.map(prod => prod.ID);
                const nuevaSeleccion = [...new Set([...this.pickup.PRODUCTOS_ESPECIFICOS, ...idsProductosFiltrados])];
                this.pickup.PRODUCTOS_ESPECIFICOS = nuevaSeleccion;
            } 
            else
            {
                // Deseleccionar solo los productos que están actualmente filtrados/visibles
                const idsProductosFiltrados = this.productosFiltrados.map(prod => prod.ID);
                this.pickup.PRODUCTOS_ESPECIFICOS = this.pickup.PRODUCTOS_ESPECIFICOS.filter(id => !idsProductosFiltrados.includes(id));
            }
        },
    
        guardar_configuraciones: async function()
        {
            let minimoEnvio = this.pickup.ENVIO_GRATIS_ACTIVO ? parseFloat(this.pickup.MINIMO_ENVIO) : "NO";
            
            // Validar que si PICKUP está activo, al menos un producto esté seleccionado
            if(this.pickup.PICKUP_ACTIVO && this.pickup.PRODUCTOS_ESPECIFICOS.length === 0)
            {
                global_crear_swalfire_sin_accion("Error", "Para activar el pickup, debe seleccionar al menos un producto.", "error", 'Aceptar');
                return;
            }
            
            const payload = {
                PICKUP_ACTIVO: this.pickup.PICKUP_ACTIVO ? 1 : 0,
                PICKUP_TODOS: this.pickup.PICKUP_TODOS ? 1 : 0,
                PRODUCTOS_ESPECIFICOS: this.pickup.PRODUCTOS_ESPECIFICOS,
                MINIMO_ENVIO: minimoEnvio
            }
            
            if(payload.MINIMO_ENVIO !== "NO" && payload.MINIMO_ENVIO < 0)
            {
                global_crear_swalfire_sin_accion("Error", "El monto mínimo de envío debe ser un número positivo.", "error", 'Aceptar');
                return;
            }
            
            if(this.pickup.ENVIO_GRATIS_ACTIVO && (!this.pickup.MINIMO_ENVIO || this.pickup.MINIMO_ENVIO <= 0))
            {
                global_crear_swalfire_sin_accion("Error", "Para activar el envío gratis, debe establecer un monto mínimo válido.", "error", 'Aceptar');
                return;
            }
            
            const response = await axios.post(`${GLOBAL_APISERVER}/private/nodum/ventas/configuraciones_envio/`, payload);
            this.configuraciones_previas = {
                ...payload
            }; // Guardar configuraciones actuales
            
            // Solo limpiar el campo si el envío gratis está desactivado Y se guardó exitosamente
            if (!this.pickup.ENVIO_GRATIS_ACTIVO && response.data.response === "success") {
                this.pickup.MINIMO_ENVIO = null;
            }
            
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            $('#modal-pickup').modal('hide');
        },

        exportar_reporte: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            
            try {
                await this.poblar_datos_exportar();
                this.exportar_excel();
                toastr.success('Archivo Excel generado correctamente');
            } catch (error) {
                toastr.error('Error al generar el archivo Excel');
                console.error(error);
            }
            
            desbloquear_elemento('body');
        },

        poblar_datos_exportar: async function()
        {
            let url = new URL(GLOBAL_APISERVER + '/private/nodum/ventas/pedidos/ventas/sitio/');

            // Aplicar los mismos filtros que en la búsqueda actual
            if (appSearch.busqueda) 
            {
                url.searchParams.append('busqueda', appSearch.busqueda);
            }

            if (appSearch.filtro_estatus) 
            {
                url.searchParams.append('estatus', appSearch.filtro_estatus);
            }

            if (appSearch.filtro_almacen) 
            {
                url.searchParams.append('almacen', appSearch.filtro_almacen);
            }

            if (appSearch.filtro_tipo) 
            {
                url.searchParams.append('tipo', appSearch.filtro_tipo);
            }

            // No aplicar paginación para obtener todos los registros
            url.searchParams.append('export', 'true');

            let response = await axios.get(url.toString());
            
            if (response.data && response.data.data) 
            {
                this.datos_exportar = response.data.data;
            } else 
            {
                this.datos_exportar = [];
                throw new Error('No se pudieron obtener los datos para exportar');
            }
        },

        exportar_excel: async function()
        {
            if(this.datos_exportar.length === 0) {
                toastr.error('No hay datos para exportar');
                return;
            }

            try {
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js';
                document.head.appendChild(script);
                
                await new Promise((resolve) => {
                    script.onload = resolve;
                });

                const workbook = new ExcelJS.Workbook();
                const worksheet = workbook.addWorksheet('Pedidos');

                const excel_header_border = {
                    top: { style: 'thin', color: { argb: 'FF000000' } },
                    left: { style: 'thin', color: { argb: 'FF000000' } },
                    bottom: { style: 'thin', color: { argb: 'FF000000' } },
                    right: { style: 'thin', color: { argb: 'FF000000' } }
                };

                const excel_cell_border = {
                    top: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    left: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    bottom: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    right: { style: 'thin', color: { argb: 'FFCCCCCC' } }
                };

                const excel_header_style = {
                    font: {
                        bold: true,
                        color: { argb: 'FF212529' }
                    },
                    fill: {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: 'FFE9ECEF' }
                    },
                    border: excel_header_border,
                    alignment: {
                        vertical: 'middle',
                        horizontal: 'left'
                    }
                };

                const excel_cell_style = {
                    border: excel_cell_border,
                    alignment: {
                        vertical: 'middle',
                        horizontal: 'left'
                    }
                };

                const headers = [
                    'NO. PEDIDO',
                    'FOLIO INTERNO DE FACTURA',
                    'NO. CARRITO',
                    'ALMACEN',
                    'NO. RASTREO',
                    'CLIENTE',
                    'TELÉFONO',
                    'CORREO',
                    'FECHA Y HORA',
                    'TIPO',
                    'STATUS'
                ];

                const header_row = worksheet.addRow(headers);
                header_row.eachCell((cell) => {
                    cell.style = excel_header_style;
                });

                this.datos_exportar.forEach(pedido => {
                    const row_data = [
                        pedido.ID || '',
                        pedido.FOLIO_INTERNO_FACTURA || '',
                        pedido.ID_CARRITO || '',
                        pedido.NOMBRE_ALMACEN || 'N/A',
                        pedido.NUMERO_RASTREO || '',
                        pedido.NOMBRE_CLIENTE || '',
                        pedido.TELEFONO || '',
                        pedido.EMAIL || '',
                        pedido.FECHA_CREACION || '',
                        pedido.TIPO_PEDIDO || pedido.TIPO || '',
                        pedido.ESTATUS || ''
                    ];
                    
                    const row = worksheet.addRow(row_data);
                    row.eachCell((cell) => {
                        cell.style = excel_cell_style;
                    });
                });

                worksheet.columns.forEach(column => {
                    let max_length = 0;
                    column.eachCell({ includeEmpty: true }, cell => {
                        let column_length = cell.value ? cell.value.toString().length : 0;
                        if(column_length > max_length)
                        {
                            max_length = column_length;
                        }
                    });
                    column.width = Math.min(Math.max(max_length + 4, 12), 50);
                });

                let nombre_archivo = "Pedidos de venta";
                
                if(this.hay_filtros_activos())
                {
                    nombre_archivo += " [";
                    const filtros = [];
                    
                    if(appSearch.busqueda)
                    {
                        filtros.push(`Búsqueda: ${appSearch.busqueda}`);
                    }
                    
                    if(appSearch.filtro_estatus)
                    {
                        filtros.push(`Estatus: ${appSearch.filtro_estatus}`);
                    }
                    
                    if(appSearch.filtro_almacen)
                    {
                        let almacen = appSearch.lista_almacenes.find(a => a.ID == appSearch.filtro_almacen);
                        if(almacen)
                        {
                            filtros.push(`Almacén: ${almacen.NOMBRE_ALMACEN}`);
                        }
                    }
                    
                    if(appSearch.filtro_tipo)
                    {
                        filtros.push(`Tipo: ${appSearch.filtro_tipo}`);
                    }
                    
                    nombre_archivo += filtros.join(", ") + "]";
                }
                else
                {
                    nombre_archivo += " completo";
                }
                
                const fecha_actual = new Date();
                const dia = fecha_actual.getDate().toString().padStart(2, '0');
                const mes = (fecha_actual.getMonth() + 1).toString().padStart(2, '0');
                const anio = fecha_actual.getFullYear().toString().slice(-2);
                nombre_archivo += `_${dia}-${mes}-${anio}.xlsx`;

                const buffer = await workbook.xlsx.writeBuffer();
                const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = nombre_archivo;
                a.click();
                URL.revokeObjectURL(url);
                
            } catch (error) {
                toastr.error('Error al generar el archivo Excel: ' + error.message);
            }
        },

        hay_filtros_activos: function()
        {
            return appSearch.busqueda || appSearch.filtro_estatus || appSearch.filtro_almacen || appSearch.filtro_tipo;
        },
        
    },
        watch: {
        'pickup.PRODUCTOS_ESPECIFICOS': function(nuevaSeleccion) {
            // Si todos los productos filtrados VISIBLES están seleccionados, activa PICKUP_TODOS
            // Si no, desactívalo
            if
            (
                this.productosFiltrados.length > 0 &&
                this.productosFiltrados.every(prod => nuevaSeleccion.includes(prod.ID))
            )
            {
                this.pickup.PICKUP_TODOS = true;
            } else
            {
                this.pickup.PICKUP_TODOS = false;
            }
        },
        'pickup.ENVIO_GRATIS_ACTIVO': function(nuevoValor) {
        },
        'pickup.MINIMO_ENVIO': function(nuevoValor) {
        }
    },
    

});

var appModalprocesar_pedido = new Vue({
    el: '#vue-modal-procesar_pedido',
    data: {
        detalles_pedido: [],
        info_pedido: {},
        numero_rastreo: "",
        id_pedido: null,
        total: 0,
        
        filtro_estatus: null,
        filtro_almacen: null,
        lista_almacenes: [],
        filtro_tipo: null
    },
    watch: {
    },
    mounted: function () {

        //Al cerrar el modal
        $('#vue-modal-procesar_pedido').on('hidden.bs.modal', () => {
            this.detalles_pedido = [];
            this.total = 0;
            this.id_pedido = null;
            this.info_pedido = {};
            this.cupon = {};
            this.numero_rastreo = "";
            $("#home-tab").click();
        });
        
    },
    methods: {
        obtener_detalle_pedido: async function(_id_pedido) {
            this.id_pedido = _id_pedido;
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/pedidos/detalles/id/?id_pedido=' + this.id_pedido);
            
            if(response.data.response == "success") {
                this.detalles_pedido = response.data.data.detalles_productos;
                this.info_pedido = response.data.data.info_pedido;
                if(response.data.data.cupon) {
                    this.info_pedido.cupon = response.data.data.cupon;
                }
                
                global_mostrar_modal('vue-modal-procesar_pedido');
            } else {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            }
        },

        limitarPalabras: function(_texto, _limitePalabras) 
        {
            if(_texto.length > _limitePalabras) 
            {
                return _texto.slice(0, _limitePalabras) + "...";
            } 
            else 
            {
                return _texto;
            }
        },

        revisar_campos_vacios: function(_index)
        {
            if(this.detalles_pedido[_index].CANTIDAD === "" || this.detalles_pedido[_index].CANTIDAD === null || this.detalles_pedido[_index].CANTIDAD === undefined)
            {
                toastr.error('La cantidad no puede estar vacía, colocaremos la entrada en 0');
                this.detalles_pedido[_index].CANTIDAD = 0;
            }
            else
            {
                this.detalles_pedido[_index].CANTIDAD = parseInt((this.detalles_pedido[_index].CANTIDAD+"").replace(/[\+\-\.\,]/g, ''));
            }

            if(isNaN(this.detalles_pedido[_index].CANTIDAD))
            {
                toastr.error('La cantidad no puede ser un valor no numérico, colocaremos la entrada en 0');
                this.detalles_pedido[_index].CANTIDAD = 0;
            }
            else if(this.detalles_pedido[_index].CANTIDAD < 0 || this.detalles_pedido[_index].CANTIDAD > this.detalles_pedido[_index].CANTIDAD_A_ENVIAR)
            {
                toastr.error("No puedes ingresar cantidades negativas ni superiores a " + this.detalles_pedido[_index].CANTIDAD_A_ENVIAR + ". Se colocará el máximo valor posible");
                this.detalles_pedido[_index].CANTIDAD = this.detalles_pedido[_index].CANTIDAD_A_ENVIAR;
            }
            this.actualizar_subtotal(_index);
            this.obtener_total();
        },

        actualizar_subtotal: function(_index)
        {
            this.detalles_pedido[_index].SUBTOTAL = this.detalles_pedido[_index].CANTIDAD * this.detalles_pedido[_index].PRECIO;
        },

        obtener_total: function()
        {
            this.total = 0;
            for(let i = 0; i < this.detalles_pedido.length; i++)
            {
                this.total += this.detalles_pedido[i].SUBTOTAL;
            }
        },

        pedido_a_enviar: async function()
        {
            if(this.info_pedido.TIPO === 'ENVÍO')
            {
                if(this.numero_rastreo === "" || this.numero_rastreo === null || this.numero_rastreo === undefined)
                {
                    toastr.error('El número de rastreo no puede estar vacío');
                    $("#home-tab").click();
                    return;
                }
            }

            let data = {
                id_pedido: this.id_pedido,
                numero_rastreo: this.numero_rastreo === "" ? null : this.numero_rastreo,
                detalles_pedido: this.detalles_pedido
            };

            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/pedidos/ventas/preparar_envio/', data);

            if(response.data.response == "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
                global_esconder_modal('vue-modal-procesar_pedido');
                this.limpiar_modal();
                appContent.filtrar_pedidos();
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            }
        },

        limpiar_modal: function()
        {
            this.detalles_pedido = [];
            this.total = 0;
            this.id_pedido = null;
            this.numero_rastreo = "";
            this.info_pedido = {};
        },
        global_numero_a_moneda_mxn: function(value){
            return global_numero_a_moneda_mxn(value);
        }
    }
});


$(document).ready(function(){
    appSearch.busqueda = globalSearch;
    appContent.get_total_resultados();
    appContent.filtrar_pedidos();
 });