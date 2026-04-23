axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    return parseFloat(value).toFixed(2) + '%';
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_orden: "",
        codigo_orden: "",
        nombre_proveedor: "",
        nombre_almacen: "",
        fecha_lectura: "",
        status: "",
    },

    mounted: function () {
        this.get_detalle_orden_entrada();
    },
    methods: {
        get_detalle_orden_entrada: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/validar_dar_entrada/?id_orden=' + global_id_orden_entrada);
            if(response.data.response == "success") //Validamos posibilidad (o no) de darle entrada a la orden
            {
                response = response.data.data;
                appContent.status = response.STATUS;
                this.status = response.STATUS;

                this.id_orden = response.ID;
                this.codigo_orden = response.CODIGO;
                this.nombre_proveedor = response.PROVEEDOR;
                this.nombre_almacen = response.ALMACEN;

                const fecha = new Date(response.CREADO.split(" ")[0]);

                const dia = fecha.getDate();
                const mes = fecha.getMonth() + 1;
                const anio = fecha.getFullYear();
                this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;
                
                appContent.get_all_productos_entrada();
                appContent.get_catalogo_incidencias();
            }
            else
            {
                Swal.fire({
                    title: "¡Salir de la página!",
                    html: "¡Problema con la entrada indicada! <br> <strong> CODIGO: </strong>" + response.data.data.CODIGO + "<br> <strong> MENSAJE: </strong> " + response.data.data.MENSAJE + "<br> <strong> Contacte a su administrador o soporte, envíe captura de este error</strong>" ,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_entradas();
                });
            }
        },

        guardar_detalle: function()
        {
            this.bloquear_elemento('body', '#000000', 0.7, null, "Procesando la entrada, espere un momento por favor");
            appContent.guardar_detalle();
            this.desbloquear_elemento('body');
        },

        abrir_configuracion_costos_precios: function()
        {
            $("#vue-modal-configurar-costos-precios").modal('show');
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
        permiso_ordenes_entrada: "",
        status: "",
    },
    watch:
    {
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        get_all_productos_entrada: async function()
        {
            appSearch.bloquear_elemento('body', '#000000', 0.7, null, "Cargando información, espere un momento por favor.");
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/detalle/productos_x_entrar/?id_orden=' + global_id_orden_entrada);
            if(response.data.response == "success")
            {
                this.lista_productos = response.data.data;

                for(let index = 0; index < this.lista_productos.length; index ++)
                {
                    let recibido = this.lista_productos[index].COSTO_LLEGADO;
                    if( recibido == '' || recibido == null)
                        this.lista_productos[index].COSTO_LLEGADO = 0;

                    let pvp = this.lista_productos[index].PRECIO_VENTA_PUBLICO;
                    if( pvp == '' || pvp == null)
                        this.lista_productos[index].PRECIO_VENTA_PUBLICO = 0;
                        
                    let ct = this.lista_productos[index].COSTO_TOTAL;
                    if( ct == '' || ct == null)
                        this.lista_productos[index].COSTO_TOTAL = 0;

                        this.actualizar_total_fila(index);
                }
                this.permiso_ordenes_entrada = response.data.permiso_ordene_compra.VALOR;
            }
            else if(response.data.response == "error") //Validamos posibilidad (o no) de darle entrada a la orden
            {
                Swal.fire({
                    title: response.data.data.title,
                    html: response.data.data.message,
                    icon: "warning",
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_entradas();
                });
            }
            appSearch.desbloquear_elemento('body');
        },

        get_catalogo_incidencias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/catalogo_incidencias/');
            this.catalogo_incidencias = response.data.data;
        },

        set_cantidad_entrada: function(_index, _valor, _max) //Ajusta el valor de la cantidad del producto ingresada, quita símbolos, maneja incidencias automáticamente al diferir de la cantidad solicitada y restringe la cantidad máxima que puede recibir
        {
            this.lista_productos[_index].CANTIDAD_RECIBIDA = _valor.replace(/[\+\-\.\,]/g, '');
            if(_valor == "" || _valor == null)
            {
                this.lista_productos[_index].CANTIDAD_RECIBIDA = 0;
            }
            // else
            // {
            //     if(parseInt(_valor) > parseInt(_max))
            //     {
            //         this.lista_productos[_index].CANTIDAD_RECIBIDA = _max;
            //         toastr.error("No puedes recibir mayor cantidad que la solicitad, la cantidad se ajustó al máximo que puede recibirse");
            //     }
            //     else if(parseInt(_valor) < parseInt(_max))
            //     {
            //         if(this.catalogo_incidencias.length > 0)
            //         {
            //             this.lista_productos[_index].ID_INCIDENCIA = this.catalogo_incidencias[0].ID;
            //         }
            //     }
            //     else
            //     {
            //         this.lista_productos[_index].ID_INCIDENCIA = null;
            //     }
            // }

            this.actualizar_total_fila(_index);

        },
        
        general_click_inputs: function(event)
        {
            $(event.target).select();
        },

        set_costo_llegada: function(_index, _valor) //Ajusta el valor ingresado en el input de costo (quita símbolos, si es vacío coloca un cero, si es negativo obliga a ser positivo)
        {
            this.lista_productos[_index].COSTO_LLEGADO = parseFloat(_valor.replace(/[\+\-\,]/g, ''));
            if(_valor == "" || _valor == null)
                this.lista_productos[_index].COSTO_LLEGADO = 0;

            if(parseFloat(_valor) < 0)
            {
                this.lista_productos[_index].COSTO_LLEGADO = parseFloat(_valor) * -1;
                toastr.error("No puedes tener un costo negativo");
            }

            this.actualizar_total_fila(_index);
        },

        set_precio_venta: function(_index, _valor)
        {
            this.lista_productos[_index].PRECIO_VENTA_PUBLICO = parseFloat(_valor.replace(/[\+\-\,]/g, ''));
            if(_valor == "" || _valor == null)
                this.lista_productos[_index].PRECIO_VENTA_PUBLICO = 0;

            if(parseFloat(_valor) < 0)
            {
                this.lista_productos[_index].PRECIO_VENTA_PUBLICO = parseFloat(_valor) * -1;
                toastr.error("No puedes tener un precio negativo");
            }
        },

        actualizar_total_fila: function(_index)
        {
            if(this.status == "CREADA")
            {
                this.lista_productos[_index].COSTO_TOTAL = parseFloat(this.lista_productos[_index].CANTIDAD_SOLICITADA * this.lista_productos[_index].COSTO_LLEGADO).toFixed(2);
            }else if(this.status == "RECIBIDA")
            {
                this.lista_productos[_index].COSTO_TOTAL = parseFloat(this.lista_productos[_index].CANTIDAD_PENDIENTE * this.lista_productos[_index].COSTO_LLEGADO).toFixed(2);
            }
        },

        ir_vista_movimientos: function()
        {
            window.location.href = "./?view=kubotix_compras-ordenes-entrada-mercancia";
            window.history.pushState(null, null, "./");
        },

        ir_menu_entradas: function()
        {
            window.location.href = "./?view=kubotix_compras-ordenes-entrada-mercancia";
            window.history.pushState(null, null, "./");
        },

        guardar_detalle: async function()
        {
            let data = {
                PRODUCTOS: this.lista_productos
            }
            console.log(data);

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/entrada_inventario/?id_orden='+global_id_orden_entrada,  data);

            if(response.data.response == "success")
            {
                Swal.fire({
                    title: "¡Proceso correcto!",
                    html: "¡La entrada se llevó a cabo exitosamente!",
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
            
        },

        
    }
        
});


var appConfigCostosPrecios = new Vue({
    el: '#vue-modal-configurar-costos-precios',
    data: {
        opcion_costos: "1",
        porcentaje_costos:0.0,
    },
    mounted: function () {
    },
    methods: {

        ajustar_costos: function(){
            if(isNaN(this.porcentaje_costos) || this.porcentaje_costos <= 0 )
            {
                return toastr.error("Margen inválido. \nElige un margen mayor a 0%");
                
            }
            if(this.porcentaje_costos >= 100)
                return toastr.error("Margen inválido. \nElige un margen menor al 100%");
                
            var validacion_general = false
            if(this.opcion_costos == "1")
            {
                validacion_general = appContent.lista_productos.every(producto => {
                    const costo = producto.COSTO_LLEGADO;
                    return costo !== null && costo !== '' && costo > 0;
                });
            }
            else if(this.opcion_costos == "2")
            {
                validacion_general = appContent.lista_productos.every(producto => {
                    const precio = producto.PRECIO_VENTA_PUBLICO;
                    return precio !== null && precio !== '' && precio > 0;
                });
            }

            if(validacion_general)
                for(let index = 0; index < appContent.lista_productos.length; index++)
                {
                    //console.log(index);
                    let producto = appContent.lista_productos[index];
                    if(this.opcion_costos == "1")
                    {
                        appContent.lista_productos[index].PRECIO_VENTA_PUBLICO = parseFloat(producto.COSTO_LLEGADO / (1 - this.porcentaje_costos/100)).toFixed(2);
                    }
                    else if(this.opcion_costos == "2")
                    {
                        appContent.lista_productos[index].COSTO_LLEGADO = parseFloat(producto.PRECIO_VENTA_PUBLICO * (1 - this.porcentaje_costos/100) ).toFixed(2);
                    }

                    appContent.lista_productos[index].COSTO_TOTAL = parseFloat(appContent.lista_productos[index].CANTIDAD_RECIBIDA * appContent.lista_productos[index].COSTO_LLEGADO).toFixed(2);
                }
            else
                Swal.fire({
                    title: "¡Procesamiento incorrecto!",
                    html: "Algunos campos de " + (this.opcion_costos == "1"? 'costos' : 'precios') + " se encuentran vacíos y deben tener un valor válido para realizar el procesamiento <br> (Campos contorneados de rojo) <br> <strong> Llene todos los campos e inténtelo nuevamente </strong>",
                    icon: "warning",
                    showCancelButton: false,
                    //confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            
            this.cerrar_modal();
        },

        cerrar_modal: function()
        {
            $("#vue-modal-configurar-costos-precios").modal('hide');
        },

        
    }
});