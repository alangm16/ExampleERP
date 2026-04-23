axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_cotizacion: 0,
        nombre_cliente: "",
    },
    mounted: function () {
        this.id_cliente = parseInt(global_id_cliente);

        this.get_cliente_salida();
    },
    methods: {
        get_cliente_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/cliente_by_id/?id=' + this.id_cliente);

            if(response.data.response == "success") 
            {
                let cliente = response.data.data; 
                
                this.nombre_cliente = cliente.NOMBRE;
                $("#vue-modal-agregar-productos").modal('show');
            }
            else
            {
                const errorData = response.data.data;
                global_crear_swalfire_redireccion_general(response.data.data.TITLE, response.data.data.MENSAJE, response.data.CODIGO, "OK", "./");
            }
        },

        guardar_cotizacion: function()
        {
            bloquear_elemento('body', '#000000', 0.7, null, "Creando la cotización, espere un momento por favor");
            appContent.guardar_cotizacion();
            desbloquear_elemento('body');
        },

        abrir_configuracion_descuentos: function()
        {
            $("#vue-modal-configurar-descuentos").modal('show');
        },

        abrir_modal_agregar_productos: function()
        {
            $("#vue-modal-agregar-productos").modal('show');
        },
    }
});

var appContent = new Vue({
    el: '#vue-content',
    data: {
        total_productos: 0,
        total_monto: 0,
        productos: [],
        forma_descuento: false,
    },

    mounted: function () 
    {
        this.id_cliente = parseInt(global_id_cliente);
    },

    methods: 
    {
        mostrar_productos: async function(_productos_seleccionados) 
        {
            this.productos = _productos_seleccionados;
            this.calcular_totales();
        },

        eliminar_producto: function (_id) 
        {
            const index = this.productos.findIndex(producto => producto.ID === _id);
            if (index !== -1) {
                this.productos.splice(index, 1);
            }
            this.calcular_totales();
        },

        set_cantidad_salida: function(_index, _valor, _max) 
        {
            if (_valor <= 0) 
            {
                toastr.error("La cantidad debe ser mayor que cero.");
                return; 
            }

            this.productos[_index].CANTIDAD = _valor.replace(/[\+\-\.\,]/g, '');
            if(_valor == "" || _valor == null)
            {
                this.productos[_index].CANTIDAD = 0;
            }
            else
            {
                if(parseInt(_valor) > parseInt(_max))
                {
                    this.productos[_index].CANTIDAD = _max;
                    toastr.error("No puedes enviar más de " + _max + " productos");
                }
            }

            Vue.set(this.productos, _index, 
            {
                ...this.productos[_index],
                CANTIDAD: _valor
            });

            this.actualizar_costo_cobrable(_index);
        },

        set_precio_venta: function(_index, _valor) 
        {
            if (_valor <= 0) 
            {
                toastr.error("El precio de venta debe ser mayor que cero.");
                return; 
            }
            this.productos[_index].PRECIO_REFERENCIA = parseFloat(_valor);
    
            this.actualizar_costo_cobrable(_index);
            this.set_descuento_porcentual(_index,  this.productos[_index].DESCUENTO_PORCENTUAL);
        },

        set_descuento_porcentual: function(_index, _valor)
        {
            _valor = _valor.replace(/[\+\-\,]/g, '');
            this.productos[_index].DESCUENTO_PORCENTUAL = _valor;
            if(_valor == "" || _valor == null)
            {
                this.productos[_index].DESCUENTO_PORCENTUAL = 0.00;
                this.set_descuento_porcentual(_index, appContent.productos[_index].DESCUENTO_PORCENTUAL + "");
                return toastr.error("Captura un porcentaje válido");
            }

            if(parseFloat(_valor) <= 100)
            {
                appContent.productos[_index].DESCUENTO_EFECTIVO = parseFloat(_valor/100 * appContent.productos[_index].PRECIO_REFERENCIA  ).toFixed(2);
            }
            else
            {
                appContent.productos[_index].DESCUENTO_PORCENTUAL = 0.00;
                this.set_descuento_porcentual(_index, appContent.productos[_index].DESCUENTO_PORCENTUAL + "");
                return toastr.error("El porcentaje de descuento no puede ser mayor al 100%");
            }
            
            this.actualizar_costo_cobrable(_index);
        },

        set_descuento_efectivo: function(_index, _valor)
        {
            _valor = _valor.replace(/[\+\-\,]/g, '');
            this.productos[_index].DESCUENTO_EFECTIVO = _valor;
            if(_valor == "" || _valor == null)
            {
                this.productos[_index].DESCUENTO_EFECTIVO = 0;
                this.set_descuento_efectivo(_index, appContent.productos[_index].DESCUENTO_EFECTIVO + "");
                return toastr.error("Captura un monto válido");
            }

            if(parseFloat(_valor) <= appContent.productos[_index].PRECIO_REFERENCIA )
            {
                appContent.productos[_index].DESCUENTO_PORCENTUAL = parseFloat(100  -  (appContent.productos[_index].PRECIO_REFERENCIA  - _valor) / appContent.productos[_index].PRECIO_REFERENCIA  * 100 ).toFixed(2);
            }
            else
            {
                appContent.productos[_index].DESCUENTO_EFECTIVO = 0.00;
                this.set_descuento_efectivo(_index, appContent.productos[_index].DESCUENTO_EFECTIVO + "");
                return toastr.error("El monto de descuento no puede superar el precio de venta ($ " + appContent.productos[_index].PRECIO_REFERENCIA  + ")");
            }
            this.actualizar_costo_cobrable(_index);
            
        },

        actualizar_costo_cobrable: function(_index)
        {
            let producto = this.productos[_index];
            let precio_descuento = parseFloat(producto.PRECIO_REFERENCIA - producto.DESCUENTO_EFECTIVO);
            Vue.set(this.productos, _index, 
            {
                ...producto,
                MONTO_TOTAL: (precio_descuento * producto.CANTIDAD).toFixed(2)
            });

            this.calcular_totales();
        },

        calcular_totales: function() 
        {
            this.total_productos = this.productos.reduce((acc, producto) => acc + parseInt(producto.CANTIDAD), 0);
            this.total_monto = this.productos.reduce((acc, producto) => acc + parseFloat(producto.MONTO_TOTAL), 0).toFixed(2);
        },

        selectAllText(event) 
        {
            event.target.select();
        },

        guardar_cotizacion: async function()
        {
            let data = {
                PRODUCTOS: this.productos,
                SUBTOTAL: this.total_monto,
                ID_CLIENTE: this.id_cliente
            }

            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/clientes/cotizaciones/crear_cotizacion/', data);
            if(response.data.response == "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                this.ir_menu_salidas();
            }        
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }
        },

        ir_menu_salidas: function()
        {
            window.location.href = "./?view=nodum_ventas-cotizaciones";
            window.history.pushState(null, null, "./");
        },
    }
});

var appModalproductos = new Vue({
    el: '#vue-modal-agregar-productos',
    data: {
        busqueda: '',
        todos_productos: [],
        producto: [],
        productos_seleccionados: [],
    },
    mounted: function () 
    {
        this.id_cliente = parseInt(global_id_cliente);
    },

    methods: 
    {
        buscar_productos: function() 
        {
            if (this.busqueda.length >= 2) { 
                this.traer_productos();
            }
            else 
            {
                this.todos_productos = [];
            }
        },

        traer_productos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/all_productos/?busqueda=${this.busqueda}`);
            this.todos_productos = response.data.data.productos;
        },

        cerrar_modal: function()
        {
            this.todos_productos = [];
            this.busqueda = '';
            $("#vue-modal-agregar-productos").modal('hide');
        },  
        
        agregar_productos: function(producto) 
        {
            producto.CANTIDAD = 1;
            producto.DESCUENTO_EFECTIVO = 0;
            producto.DESCUENTO_PORCENTUAL = 0;
            producto.MONTO_TOTAL = producto.PRECIO_REFERENCIA;
        
            // Verifica si el producto ya está en el array
            const productoExistente = this.productos_seleccionados.find(p => p.ID === producto.ID);
        
            if (productoExistente) 
            {
                toastr.warning("El producto ya existe en la cotización");
            } 
            else 
            {
                this.productos_seleccionados.push(producto);
                appContent.mostrar_productos(this.productos_seleccionados);
            }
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
        forma_descuento: function(value) {
          appContent.forma_descuento = value;
        }
    },
    mounted: function () {
    },

    methods: {

        validar_descuento_general: function()
        {
            this.descuento_general = this.descuento_general.replace(/[\+\-\,]/g, '');
            if(this.descuento_general == "" || this.descuento_general == null)
            {
                this.descuento_general = 0;
                return toastr.error("Captura un descuento válido");
            }
        },

        aplicar_descuento_general: function()
        {
            if(!isNaN(this.descuento_general) && this.descuento_general >= 0)
            {
                if(!this.forma_descuento && this.descuento_general>100)
                {
                    return toastr.error("No se puede descontar más del 100%");
                }
                else
                {
                    var precios = appContent.productos.map(function(producto) {
                        return producto.PRECIO_REFERENCIA ;
                      });
                      
                    var precio_minimo = Math.min(...precios);
                    if(this.forma_descuento && this.descuento_general > precio_minimo)
                    {
                        return toastr.error("No se puede aplicar este descuento general, algunos productos quedarían con un costo negativo. \nDescuento máximo de $" + precio_minimo);
                    }
                }

                for(let index = 0; index < appContent.productos.length; index++)
                {
                    if(this.forma_descuento)
                    {
                        appContent.productos[index].DESCUENTO_EFECTIVO = this.descuento_general;
                        appContent.productos[index].DESCUENTO_PORCENTUAL = parseFloat(100  -  (appContent.productos[index].PRECIO_REFERENCIA  - this.descuento_general) / appContent.productos[index].PRECIO_REFERENCIA  * 100 ).toFixed(2);
                    }
                    else
                    {
                        appContent.productos[index].DESCUENTO_PORCENTUAL = this.descuento_general;
                        appContent.productos[index].DESCUENTO_EFECTIVO = parseFloat(this.descuento_general/100 * appContent.productos[index].PRECIO_REFERENCIA  ).toFixed(2);
                    }
                    appContent.productos[index].PRECIO_REFERENCIA  = parseFloat(appContent.productos[index].PRECIO_REFERENCIA  -  appContent.productos[index].DESCUENTO_EFECTIVO).toFixed(2);
                }
            }
            else
            {
                return toastr.error("Entrada inválida");
            }

            this.cerrar_modal();
        },

        cerrar_modal: function()
        {
            $("#vue-modal-configurar-descuentos").modal('hide');
        },
    }
});