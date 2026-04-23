axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
// document.addEventListener("contextmenu", function(event) {
//     event.preventDefault();
// });

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_orden: "",
        codigo_orden: "",
        nombre_cliente: "",
        nombre_almacen: "",
        fecha_lectura: "",
        CONFIG: {},
    },
    mounted: async function () {
        await this.get_detalle_orden_salida();
    },
    methods: {
        get_detalle_orden_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/validar_dar_salida/?id_orden=' + global_id_orden_salida);
            if(response.data.response == "success") //Validamos posibilidad (o no) de darle entrada a la orden
            {
                response = response.data.data;

                this.id_orden = response.ID;
                this.codigo_orden = response.CODIGO;
                this.nombre_cliente = response.CLIENTE;
                this.nombre_almacen = response.ALMACEN;

                const fecha = new Date(response.CREADO.split(" ")[0]);

                const dia = fecha.getDate();
                const mes = fecha.getMonth() + 1;
                const anio = fecha.getFullYear();
                this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;
                
                await appContent.get_all_productos_salida();
                await appContent.get_catalogo_incidencias();
            }
            else
            {
                Swal.fire({
                    title: "¡Salir de la página!",
                    html: "¡Problema con la salida indicada! <br> <strong> CODIGO: </strong>" + response.data.data.CODIGO + "<br> <strong> MENSAJE: </strong> " + response.data.data.MENSAJE + "<br> <strong> Contacte a su administrador o soporte, envíe captura de este error</strong>" ,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_salidas();
                });
            }
        },

        guardar_detalle: async function()
        {
            await appContent.guardar_detalle();
        },

        envio_parcial: function(){
            this.bloquear_elemento('body', '#000000', 0.7, null, "Procesando la salida, espere un momento por favor");
            appContent.envio_parcial_mercancia();
            this.desbloquear_elemento('body');
        },

        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message)
        {
            let block_options = {};
            if(_overlayColor)
                block_options.overlayColor = _overlayColor;
            if(_opacity)
                block_options.opacity = _opacity;
            if(_state)
                block_options.state = _state;
            if(_message)
                block_options.message = _message;

            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function(_obj)
        {
            KTApp.unblock(_obj);
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_productos: [],
        catalogo_incidencias: [],
        forma_descuento: false,
        CONFIG: {},
    },
    watch:
    {
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        await this.get_all_config();

    },
    methods: {
        get_all_productos_salida: async function()
        {
            appSearch.bloquear_elemento('body', '#000000', 0.7, null, "Cargando información, espere un momento por favor.");
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/orden/salida/detalle/productos_x_salir/?id_orden=' + global_id_orden_salida);
            this.lista_productos = response.data.data;

            if(response.data.response != "success")
            {
                Swal.fire({
                    title: "¡Salir de la página!",
                    html: "¡Hubo un problema interno con este servicio! <br> CÓDIGO: " + response.data.data.CODIGO + "<br> MENSAJE: " + response.data.data.MENSAJE + "<br> <strong> Contacte con soporte o su administrador </strong>",
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_salidas();
                });
            }

            if(this.lista_productos.length == 0)
            {
                Swal.fire({
                    title: "¡Salir de la página!",
                    html: "¡La orden de venta no tiene ningún producto por recibir!",
                    icon: "warning",
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_salidas();
                });
            }

            appSearch.desbloquear_elemento('body');
        },

        get_catalogo_incidencias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/catalogo_incidencias/');
            this.catalogo_incidencias = response.data.data;
        },

        set_cantidad_salida: function(_index, _valor, _max) //Ajusta el valor de la cantidad del producto ingresada, quita símbolos, maneja incidencias automáticamente al diferir de la cantidad solicitada y restringe la cantidad máxima que puede recibir
        {
            this.lista_productos[_index].CANTIDAD_ENVIADA = _valor.replace(/[\+\-\.\,]/g, '');
            if(_valor == "" || _valor == null)
            {
                this.lista_productos[_index].CANTIDAD_ENVIADA = 0;
            }
            else
            {
                if(parseInt(_valor) > parseInt(_max))
                {
                    this.lista_productos[_index].CANTIDAD_ENVIADA = _max;
                    toastr.error("No puedes enviar mayor cantidad que la solicitad, la cantidad se ajustó al máximo que puede recibirse");
                }
                else if(parseInt(_valor) < parseInt(_max))
                {
                    if(this.catalogo_incidencias.length > 0)
                    {
                        this.lista_productos[_index].ID_INCIDENCIA_CATALOGO = this.catalogo_incidencias[0].ID;
                    }
                }
                else
                {
                    this.lista_productos[_index].ID_INCIDENCIA_CATALOGO = null;
                }
            }

        },
        ir_vista_movimientos: function()
        {
            window.location.href = "./?view=kubotix_inventario-movimientos&menu=kubotix_inventario-movimientos";
            window.history.pushState(null, null, "./");
        },

        ir_menu_salidas: function()
        {
            window.location.href = "./?view=kubotix_inventario-salida-orden-venta";
            window.history.pushState(null, null, "./");
        },
        general_click_inputs: function(event)
        {
            $(event.target).select();
        },

        guardar_detalle: async function()
        {
            let data = {
                PRODUCTOS: this.lista_productos,
                ENVIO_PARCIAL_CONFIG: this.CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA
            }
            Swal.fire({
                title: 'Procesando',
                html: 'Procesando la salida, espere un momento por favor...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/orden/salida/salida_inventario/?id_orden='+global_id_orden_salida,  data);
            Swal.close();
            
            if(response.data.response == "success")
            {
                global_crear_swalfire_redireccion_general(
                    response.data.title,
                    response.data.message, 
                    response.data.response, 
                    "OK", 
                    "./?view=kubotix_inventario-movimientos&menu=kubotix_inventario-movimientos"
                );
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                
            }
            
        },
        // Función para enviar cantidad parcial de mercancía sin cambiar el status de la orden de envío
        envio_parcial_mercancia: async function(){
            let data = {
                PRODUCTOS: this.lista_productos,
                ENVIO_PARCIAL_CONFIG: this.CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA // Variable de configuración global para la funcionalidad de envío parcial de mercancía
            }
            const status_envio = "CONFIRMADA";
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/orden/salida/salida_inventario/?id_orden='+global_id_orden_salida + '&status_envio=' + status_envio,  data); // Añadir filtro 'status_envio'
            
            if(response.data.response == "success")
            {
                Swal.fire({
                    title: "¡Proceso correcto!",
                    html: "¡La salida se llevó a cabo exitosamente!",
                    icon: "success",
                    showCancelButton: false,                    
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        appContent.ir_vista_movimientos();
                    }
                });
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                
            }
        },       

        mostrar_modal_historial: function(producto) {
            appModalHistorial.mostrar_historial(producto);
        },
        // Función para obtener la configuración de la instancia
        get_all_config: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/all_variables/');
            this.CONFIG = response.data.data;
            appSearch.CONFIG = this.CONFIG;
            appModalDetallesCobrados.CONFIG = this.CONFIG;

        },
        //Función para llamar al appmodal de productos cobrados
        show_productos_cobrados: async function(_id)
        {
            await appModalDetallesCobrados.get_detalle_producto(_id);
        },
        
    }
    
});

var appModalDetallesCobrados = new Vue({
    el: '#vue-modal-detalles-cobrados',
    data: {
        detalle_cuenta_orden: [],        
        detalle_producto: [],
        CONFIG: {},
    },
    mounted: async function() {
        //Al cerrar el modal, limpiar los datos
        $('#vue-modal-detalles-cobrados').on('hidden.bs.modal', function () {
            appModalDetallesCobrados.detalle_cuenta_orden = [],
            appModalDetallesCobrados.detalle_producto = []
        });
    },
    methods: {
        get_detalle_producto: async function(_id)
        {            
            // Ejecuta ambas peticiones en paralelo
            const [response1, response2] = await Promise.all([
                axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/detalle_productos_para_ingreso/?id_orden_salida=' + global_id_orden_salida + '&envio_parcial_config=' + this.CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA),
                axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/ordenes_salida/?id_producto=' + _id)
            ]);
            
            //Busca el producto seleccionado
            this.detalle_cuenta_orden = response1.data.data;
            const producto_seleccionado = this.detalle_cuenta_orden.find(producto => producto.ID_PRODUCTO === _id);
            
            //Validar si el producto existe
            if (producto_seleccionado){
                this.detalle_producto = producto_seleccionado;
                                                
                //Busca la orden de venta actual
                let ordenes_por_producto = response2.data.data;
                const producto_current_orden = ordenes_por_producto.find(producto => producto.ID_ORDEN_SALIDA === global_id_orden_salida);
                
                if (producto_current_orden){
                    //Añade el nombre del cliente a los detalles del producto
                    this.$set(this.detalle_producto, 'NOMBRE_CLIENTE', producto_current_orden.CLIENTE);
                }
                
            }
            $('#vue-modal-detalles-cobrados').modal('show');
        },
        
        formatCurrency(value, currencyCode = 'USD', locale = 'en-US') {
        if (value === null) {
            value = 0;
        }
        else if (typeof value !== 'number') {
            return value;
        }

        return value.toLocaleString(locale, {
            style: 'currency',
            currency: currencyCode,
        });
    }        
    }
});

var appModalHistorial = new Vue({
    el: '#vue-modal-historial-movimientos',
    data: {
        historial_producto: {},
        historial_movimientos: [],
    },
    mounted: function() {
        // Al cerrar el modal, limpiar los datos
        $('#vue-modal-historial-movimientos').on('hidden.bs.modal', function () {
            appModalHistorial.limpiar_datos();
        });
    },
    methods: {
        mostrar_historial: function(producto) {
            if (!producto.MOVIMIENTOS_BITACORA || producto.MOVIMIENTOS_BITACORA.length === 0) {
                Swal.fire({
                    title: "Sin movimientos",
                    text: "Este producto no tiene movimientos en la bitácora",
                    icon: "info"
                });
                return;
            }

            this.historial_producto = {
                NOMBRE_PRODUCTO: producto.NOMBRE_PRODUCTO,
                SKU: producto.SKU
            };
            
            this.historial_movimientos = producto.MOVIMIENTOS_BITACORA;
            
            $('#vue-modal-historial-movimientos').modal('show');
        },
        
        limpiar_datos: function() {
            this.historial_producto = {};
            this.historial_movimientos = [];
        },
        
        formatDate: function(dateString) {
            const fecha = new Date(dateString);
            return fecha.toLocaleDateString('es-MX', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        },
        
        formatTime: function(dateString) {
            const fecha = new Date(dateString);
            return fecha.toLocaleTimeString('es-MX', {
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    }
});
