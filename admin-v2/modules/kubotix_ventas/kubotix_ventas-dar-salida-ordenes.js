axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
document.addEventListener("contextmenu", function(event) {
    event.preventDefault();
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_orden: "",
        codigo_orden: "",
        nombre_cliente: "",
        nombre_almacen: "",
        fecha_lectura: "",
    },
    mounted: function () {
        this.get_detalle_orden_salida();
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
                
                appContent.get_all_productos_salida();
                appContent.get_catalogo_incidencias();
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

        guardar_detalle: function()
        {
            this.bloquear_elemento('body', '#000000', 0.7, null, "Procesando la salida, espere un momento por favor");
            appContent.guardar_detalle();
            this.desbloquear_elemento('body');
        },

        abrir_configuracion_descuentos: function()
        {
            $("#vue-modal-configurar-descuentos").modal('show');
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
    },
    watch:
    {
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        get_all_productos_salida: async function()
        {
            appSearch.bloquear_elemento('body', '#000000', 0.7, null, "Cargando información, espere un momento por favor.");
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/detalle/productos_x_salir/?id_orden=' + global_id_orden_salida);
            this.lista_productos = response.data.data;
            //actualizar_costo_cobrable de cada producto
            if(this.lista_productos.length > 0)
            {
                for(let index = 0; index < this.lista_productos.length; index++)
                {
                    this.actualizar_costo_cobrable(index);
                }
            }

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
            this.lista_productos[_index].CANTIDAD_SOLICITADA = _valor.replace(/[\+\-\.\,]/g, '');
            if(_valor == "" || _valor == null)
            {
                this.lista_productos[_index].CANTIDAD_SOLICITADA = 0;
            }
            else
            {
                if(parseInt(_valor) > parseInt(_max))
                {
                    this.lista_productos[_index].CANTIDAD_SOLICITADA = _max;
                    toastr.error("No puedes enviar más de " + _max + " productos");
                }
                else if(parseInt(_valor) < parseInt(_max))
                {
                    if(this.catalogo_incidencias.length > 0)
                    {
                        this.lista_productos[_index].ID_INCIDENCIA = this.catalogo_incidencias[0].ID;
                    }
                }
                else
                {
                    this.lista_productos[_index].ID_INCIDENCIA = null;
                }
            }
            // //aplicar descuento en porcentaje y efectivo
            // if(this.lista_productos[_index].DESCUENTO_PORCENTUAL != 0)
            // {
            //     this.set_descuento_porcentual(_index, this.lista_productos[_index].DESCUENTO_PORCENTUAL + "");
            // }
            // else if(this.lista_productos[_index].DESCUENTO_EFECTIVO != 0)
            // {
            //     this.set_descuento_efectivo(_index, this.lista_productos[_index].DESCUENTO_EFECTIVO + "");
            // }

        },
        set_descuento_porcentual: function(_index, _valor)
        {
            _valor = _valor.replace(/[\+\-\,]/g, '');
            this.lista_productos[_index].DESCUENTO_PORCENTUAL = _valor;
            if(_valor == "" || _valor == null)
            {
                this.lista_productos[_index].DESCUENTO_PORCENTUAL = 0.00;
                this.set_descuento_porcentual(_index, appContent.lista_productos[_index].DESCUENTO_PORCENTUAL + "");
                return toastr.error("Captura un porcentaje válido");
            }

            if(parseFloat(_valor) <= 100)
            {
                appContent.lista_productos[_index].DESCUENTO_EFECTIVO = parseFloat(_valor/100 * appContent.lista_productos[_index].PRECIO_VENTA ).toFixed(2);
            }
            else
            {
                appContent.lista_productos[_index].DESCUENTO_PORCENTUAL = 0.00;
                this.set_descuento_porcentual(_index, appContent.lista_productos[_index].DESCUENTO_PORCENTUAL + "");
                return toastr.error("El porcentaje de descuento no puede ser mayor al 100%");
            }
            
            this.actualizar_costo_cobrable(_index);
        },

        set_descuento_efectivo: function(_index, _valor)
        {
            _valor = _valor.replace(/[\+\-\,]/g, '');
            this.lista_productos[_index].DESCUENTO_EFECTIVO = _valor;
            if(_valor == "" || _valor == null)
            {
                this.lista_productos[_index].DESCUENTO_EFECTIVO = 0;
                this.set_descuento_efectivo(_index, appContent.lista_productos[_index].DESCUENTO_EFECTIVO + "");
                return toastr.error("Captura un monto válido");
            }

            if(parseFloat(_valor) <= appContent.lista_productos[_index].PRECIO_VENTA)
            {
                appContent.lista_productos[_index].DESCUENTO_PORCENTUAL = parseFloat(100  -  (appContent.lista_productos[_index].PRECIO_VENTA - _valor) / appContent.lista_productos[_index].PRECIO_VENTA * 100 ).toFixed(2);
            }
            else
            {
                appContent.lista_productos[_index].DESCUENTO_EFECTIVO = 0.00;
                this.set_descuento_efectivo(_index, appContent.lista_productos[_index].DESCUENTO_EFECTIVO + "");
                return toastr.error("El monto de descuento no puede superar el precio de venta ($ " + appContent.lista_productos[_index].PRECIO_VENTA + ")");
            }
            this.actualizar_costo_cobrable(_index);
            
        },

        actualizar_costo_cobrable: function(_index)
        {
            appContent.lista_productos[_index].COSTO_INDIVIDUAL = parseFloat(appContent.lista_productos[_index].PRECIO_VENTA - appContent.lista_productos[_index].DESCUENTO_EFECTIVO).toFixed(2);
        },

        ir_vista_movimientos: function()
        {
            window.location.href = "./?view=kubotix_ventas-ordenes-salida-mercancia";
            window.history.pushState(null, null, "./");
        },

        ir_menu_salidas: function()
        {
            window.location.href = "./?view=kubotix_ventas-ordenes-salida-mercancia";
            window.history.pushState(null, null, "./");
        },

        guardar_detalle: async function()
        {
            let data = {
                PRODUCTOS: this.lista_productos
            }
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/salida_inventario/?id_orden='+global_id_orden_salida,  data);
            
            if(response.data.response == "success")
            {
                Swal.fire({
                    title: "¡Proceso correcto!",
                    html: "¡La salida se llevó a cabo exitosamente!",
                    icon: "success",
                    showCancelButton: false,
                    //confirmButtonColor: '#550000',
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
                Swal.fire({
                    title: "¡Problema al realizar el proceso!",
                    html: "Hubo un error al intentar el proceso: <br> CODIGO: <strong> " + response.data.data.CODIGO + "</strong> <br> MENSAJE: " + response.data.data.MENSAJE,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                })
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
                    var precios = appContent.lista_productos.map(function(producto) {
                        return producto.PRECIO_VENTA;
                      });
                      
                    var precio_minimo = Math.min(...precios);
                    if(this.forma_descuento && this.descuento_general > precio_minimo)
                    {
                        return toastr.error("No se puede aplicar este descuento general, algunos productos quedarían con un costo negativo. \nDescuento máximo de $" + precio_minimo);
                    }
                }

                for(let index = 0; index < appContent.lista_productos.length; index++)
                {
                    if(this.forma_descuento)
                    {
                        appContent.lista_productos[index].DESCUENTO_EFECTIVO = this.descuento_general;
                        appContent.lista_productos[index].DESCUENTO_PORCENTUAL = parseFloat(100  -  (appContent.lista_productos[index].PRECIO_VENTA - this.descuento_general) / appContent.lista_productos[index].PRECIO_VENTA * 100 ).toFixed(2);
                    }
                    else
                    {
                        appContent.lista_productos[index].DESCUENTO_PORCENTUAL = this.descuento_general;
                        appContent.lista_productos[index].DESCUENTO_EFECTIVO = parseFloat(this.descuento_general/100 * appContent.lista_productos[index].PRECIO_VENTA ).toFixed(2);
                    }
                    appContent.lista_productos[index].COSTO_INDIVIDUAL = parseFloat(appContent.lista_productos[index].PRECIO_VENTA -  appContent.lista_productos[index].DESCUENTO_EFECTIVO).toFixed(2);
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