axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_cotizacion: 0,
        codigo_orden: "",
        nombre_cliente: "",
        nombre_almacen: "",
        fecha_lectura: "",
    },
    mounted: function () {
        this.id_cotizacion = parseInt(global_id_cotizacion);

        this.get_detalle_orden_salida();
    },
    methods: {
        get_detalle_orden_salida: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/cotizaciones/${this.id_cotizacion}/`);

            if (response.data.response == "success") {
                let orden = response.data.orden[0];
                let cliente = response.data.cliente[0];

                this.id_cotizacion = orden.ID;
                this.codigo_orden = orden.FOLIO_COTIZACION;
                this.nombre_cliente = cliente.NOMBRE;
                this.nombre_almacen = orden.ALMACEN;
                this.id_almacen = orden.ID_ALMACEN;

                const fecha = new Date(orden.FECHA_CREACION.split(" ")[0]);

                const dia = fecha.getDate();
                const mes = fecha.getMonth() + 1;
                const anio = fecha.getFullYear();
                this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;

                appContent.mostrar_productos();
                appModalproductos.buscar_productos(this.id_almacen);
            }
            else {
                const errorData = response.data.data;
                global_crear_swalfire_redireccion_general(response.data.data.TITLE, response.data.data.MENSAJE, response.data.CODIGO, "OK", "./");
            }
        },

        guardar_productos: function () {
            bloquear_elemento('body', '#000000', 0.7, null, "Procesando la salida, espere un momento por favor");
            appContent.guardar_productos();
            desbloquear_elemento('body');
        },

        abrir_configuracion_descuentos: function () {
            $("#vue-modal-configurar-descuentos").modal('show');
        },

        abrir_modal_agregar_productos: function () {
            $("#vue-modal-agregar-productos").modal('show');
        },
    }
});


var appContent = new Vue({
    el: '#vue-content',
    data: {
        lista_productos: [],
        forma_descuento: false,
        id_cotizacion: null,
    },
    computed:
    {
        total_monto() {
            return this.lista_productos.reduce((total, producto) => {
                return total + parseFloat(producto.MONTO_TOTAL);
            }, 0).toFixed(2);
        },
        total_productos() {
            return this.lista_productos.reduce((total, producto) => {
                return total + parseInt(producto.CANTIDAD);
            }, 0);
        }
    },
    mounted: async function () {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.id_cotizacion = parseInt(global_id_cotizacion);
    },
    methods:
    {
        mostrar_productos: async function () {
            bloquear_elemento('body', '#000000', 0.7, null, "Cargando información, espere un momento por favor.");

            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/cotizaciones/productos/?id_cotizacion=${this.id_cotizacion}`);

            if (response.data.response === 'success') {
                this.lista_productos = response.data.data;

                if (this.lista_productos.length > 0) {
                    for (let index = 0; index < this.lista_productos.length; index++) {
                        this.actualizar_costo_cobrable(index);
                    }
                }
            }
            else {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./");
            }

            desbloquear_elemento('body');
        },

        set_precio_venta: function (_index, _valor) {
            if (_valor <= 0) {
                toastr.error("El precio de venta debe ser mayor que cero.");
                return;
            }

            this.lista_productos[_index].PRECIO_VENTA = _valor;

            this.actualizar_costo_cobrable(_index);
        },

        set_cantidad_salida: function (_index, _valor, _max) {
            this.lista_productos[_index].CANTIDAD = _valor.replace(/[\+\-\.\,]/g, '');
            if (_valor == "" || _valor == null) {
                this.lista_productos[_index].CANTIDAD = 0;
            }
            else {
                if (parseInt(_valor) > parseInt(_max)) {
                    this.lista_productos[_index].CANTIDAD = _max;
                    toastr.error("No puedes enviar más de " + _max + " productos");
                }
            }

            Vue.set(this.lista_productos, _index,
                {
                    ...this.lista_productos[_index],
                    CANTIDAD: _valor
                });

            this.actualizar_costo_cobrable(_index);

        },
        set_descuento_porcentual: function (_index, _valor) {
            _valor = _valor.replace(/[\+\-\,]/g, '');
            this.lista_productos[_index].DESCUENTO_PORCENTUAL = _valor;
            if (_valor == "" || _valor == null) {
                this.lista_productos[_index].DESCUENTO_PORCENTUAL = 0.00;
                this.set_descuento_porcentual(_index, appContent.lista_productos[_index].DESCUENTO_PORCENTUAL + "");
                return toastr.error("Captura un porcentaje válido");
            }

            if (parseFloat(_valor) <= 100) {
                appContent.lista_productos[_index].DESCUENTO_EFECTIVO = parseFloat(_valor / 100 * appContent.lista_productos[_index].PRECIO_VENTA).toFixed(2);
            }
            else {
                appContent.lista_productos[_index].DESCUENTO_PORCENTUAL = 0.00;
                this.set_descuento_porcentual(_index, appContent.lista_productos[_index].DESCUENTO_PORCENTUAL + "");
                return toastr.error("El porcentaje de descuento no puede ser mayor al 100%");
            }

            this.actualizar_costo_cobrable(_index);
        },

        set_descuento_efectivo: function (_index, _valor) {
            _valor = _valor.replace(/[\+\-\,]/g, '');
            this.lista_productos[_index].DESCUENTO_EFECTIVO = _valor;
            if (_valor == "" || _valor == null) {
                this.lista_productos[_index].DESCUENTO_EFECTIVO = 0;
                this.set_descuento_efectivo(_index, appContent.lista_productos[_index].DESCUENTO_EFECTIVO + "");
                return toastr.error("Captura un monto válido");
            }

            if (parseFloat(_valor) <= appContent.lista_productos[_index].PRECIO_VENTA) {
                appContent.lista_productos[_index].DESCUENTO_PORCENTUAL = parseFloat(100 - (appContent.lista_productos[_index].PRECIO_VENTA - _valor) / appContent.lista_productos[_index].PRECIO_VENTA * 100).toFixed(2);
            }
            else {
                appContent.lista_productos[_index].DESCUENTO_EFECTIVO = 0.00;
                this.set_descuento_efectivo(_index, appContent.lista_productos[_index].DESCUENTO_EFECTIVO + "");
                return toastr.error("El monto de descuento no puede superar el precio de venta ($ " + appContent.lista_productos[_index].PRECIO_VENTA + ")");
            }
            this.actualizar_costo_cobrable(_index);

        },

        selectAllText(event) {
            event.target.select();
        },

        actualizar_costo_cobrable: function (_index) {
            let producto = this.lista_productos[_index];
            let precio_descuento = parseFloat(producto.PRECIO_VENTA) * (100-parseFloat(producto.DESCUENTO_PORCENTUAL)) / 100;
            Vue.set(this.lista_productos, _index,
                {
                    ...producto,
                    MONTO_TOTAL: (precio_descuento * producto.CANTIDAD).toFixed(2)
                });
        },

        ir_menu_salidas: function () {
            window.location.href = "./?view=nodum_ventas-cotizaciones";
            window.history.pushState(null, null, "./");
        },

        guardar_productos: async function () {
            let data = {
                PRODUCTOS: this.lista_productos,
                SUBTOTAL: this.total_monto
            }

            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/cotizaciones/actualizar_cotizacion/', data);

            if (response.data.response == "success") {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                this.ir_menu_salidas();
            }
            else {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }
        },

        eliminar_producto: async function (_id, _id_producto) {
            bloquear_elemento('body', '#000000', 0.7, null, "Elimando producto, espere un momento por favor.");

            let data = {
                ID_COTIZACION: this.id_cotizacion,
                ID_PRODUCTO: _id_producto,
                ID: _id
            };

            let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/ventas/cotizaciones/eliminar_producto/', data);

            if (response.data.response == "success") {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                this.mostrar_productos();
            }
            else {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }

            desbloquear_elemento('body');
        }
    }

});


var appConfigDescuentos = new Vue({
    el: '#vue-modal-configurar-descuentos',
    data: {
        forma_descuento: false,
        descuento_general: 0.00,
    },
    watch: {
        forma_descuento: function (value) {
            appContent.forma_descuento = value;
        }
    },
    mounted: function () {
    },

    methods: {

        validar_descuento_general: function () {
            this.descuento_general = this.descuento_general.replace(/[\+\-\,]/g, '');
            if (this.descuento_general == "" || this.descuento_general == null) {
                this.descuento_general = 0;
                return toastr.error("Captura un descuento válido");
            }
        },

        aplicar_descuento_general: function () {
            if (!isNaN(this.descuento_general) && this.descuento_general >= 0) {
                if (!this.forma_descuento && this.descuento_general > 100) {
                    return toastr.error("No se puede descontar más del 100%");
                }
                else {
                    var precios = appContent.lista_productos.map(function (producto) {
                        return producto.PRECIO_VENTA;
                    });

                    var precio_minimo = Math.min(...precios);
                    if (this.forma_descuento && this.descuento_general > precio_minimo) {
                        return toastr.error("No se puede aplicar este descuento general, algunos productos quedarían con un costo negativo. \nDescuento máximo de $" + precio_minimo);
                    }
                }

                for (let index = 0; index < appContent.lista_productos.length; index++) {
                    if (this.forma_descuento) {
                        appContent.lista_productos[index].DESCUENTO_EFECTIVO = this.descuento_general;
                        appContent.lista_productos[index].DESCUENTO_PORCENTUAL = parseFloat(100 - (appContent.lista_productos[index].PRECIO_VENTA - this.descuento_general) / appContent.lista_productos[index].PRECIO_VENTA * 100).toFixed(2);
                    }
                    else {
                        appContent.lista_productos[index].DESCUENTO_PORCENTUAL = this.descuento_general;
                        appContent.lista_productos[index].DESCUENTO_EFECTIVO = parseFloat(this.descuento_general / 100 * appContent.lista_productos[index].PRECIO_VENTA).toFixed(2);
                    }
                    appContent.lista_productos[index].PRECIO_VENTA = parseFloat(appContent.lista_productos[index].PRECIO_VENTA - appContent.lista_productos[index].DESCUENTO_EFECTIVO).toFixed(2);
                }
            }
            else {
                return toastr.error("Entrada inválida");
            }

            this.cerrar_modal();
        },

        cerrar_modal: function () {
            $("#vue-modal-configurar-descuentos").modal('hide');
        },


    }
});

var appModalproductos = new Vue({
    el: '#vue-modal-agregar-productos',
    data: {
        busqueda: '',
        todos_productos: [],
        producto: [],
        id_almacen: "",
    },
    mounted: function () {
        this.id_cotizacion = parseInt(global_id_cotizacion);
    },

    methods:
    {
        buscar_productos: function (_id_almacen) {
            this.id_almacen = _id_almacen;
            if (this.busqueda.length >= 2) {
                this.traer_productos();
            }
            else {
                this.todos_productos = [];
            }
        },

        traer_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/almacen/productos/?id_almacen=${this.id_almacen}&busqueda=${this.busqueda}`);

            if (response.data.response === 'success') {
                this.todos_productos = response.data.data.map(producto => (
                    {
                        ...producto,
                        cantidad_solicitada: 1
                    }));
            }
            else {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./");
            }
        },

        cerrar_modal: function () {
            this.todos_productos = [];
            busqueda = "";
            $("#vue-modal-agregar-productos").modal('hide');
        },

        agregar_productos: async function (producto) {
            let data = {
                ID_COTIZACION: this.id_cotizacion,
                ID_PRODUCTO: producto.ID,
                CANTIDAD: producto.cantidad_solicitada,
                PRECIO_VENTA: producto.PRECIO_REFERENCIA,
                MONTO_TOTAL: producto.PRECIO_REFERENCIA
            };

            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/cotizaciones/agregar_productos/', data);

            if (response.data.response == "success") {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                await appContent.mostrar_productos();
            }
            else if (response.data.response == "warning") {
                toastr.warning("El producto ya existe en la cotización");
            }
            else {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                this.cerrar_modal();
            }
        }
    }
});