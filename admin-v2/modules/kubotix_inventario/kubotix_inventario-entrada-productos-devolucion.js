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
        id_almacen: ""
    },
    mounted: function () {
        this.get_detalle_folio_devolucion();
    },
    methods: {
        get_detalle_folio_devolucion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/devolucion/entrada/validar_dar_entrada/?id_orden=' + global_id_orden_salida + '&folio=' + global_folio_devolucion);
            if(response.data.response == "success") //Validamos posibilidad (o no) de darle entrada a la orden
            {
                response = response.data.data;

                // this.id_orden = response.ID;
                this.codigo_orden = response.FOLIO_DEVOLUCION;
                this.nombre_cliente = response.CLIENTE;
                this.nombre_almacen = response.ALMACEN;
                this.id_almacen = response.ID_ALMACEN_SALIDA

                const fecha = new Date(response.FECHA_DEVOLUCION.split(" ")[0]);

                const dia = fecha.getDate();
                const mes = fecha.getMonth() + 1;
                const anio = fecha.getFullYear();
                this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;
                
                appContent.get_all_productos_devolucion();
                appContent.get_catalogo_incidencias();
            }
            else
            {
                Swal.fire({
                    title: "¡Salir de la página!",
                    html: "¡Problema con la devolución indicada! <br> <strong> CODIGO: </strong>" + response.data.data.CODIGO + "<br> <strong> MENSAJE: </strong> " + response.data.data.MENSAJE + "<br> <strong> Contacte a su administrador o soporte, envíe captura de este error</strong>" ,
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
        get_all_productos_devolucion: async function()
        {
            appSearch.bloquear_elemento('body', '#000000', 0.7, null, "Cargando información, espere un momento por favor.");
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/orden/devolucion/detalle/productos_x_entrar/?id_orden=' + global_id_orden_salida + '&folio=' + global_folio_devolucion);
            this.lista_productos = response.data.data;
            console.log(response);

            if(response.data.response == "success")
            {
                this.lista_productos = response.data.data;
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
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
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/catalogo_incidencias_devoluciones/');
            this.catalogo_incidencias = response.data.data;
        },

        set_cantidad_entrada: function(_index, _valor, _max) //Ajusta el valor de la cantidad del producto ingresada, quita símbolos, maneja incidencias automáticamente al diferir de la cantidad solicitada y restringe la cantidad máxima que puede recibir
        {
            this.lista_productos[_index].CANTIDAD_DEVUELTA = _valor.replace(/[\+\-\.\,]/g, '');
            if(_valor == "" || _valor == null)
            {
                this.lista_productos[_index].CANTIDAD_DEVUELTA = 0;
            }
            else
            {
                if(parseInt(_valor) > parseInt(_max))
                {
                    this.lista_productos[_index].CANTIDAD_DEVUELTA = _max;
                    toastr.error("No se puede recibir mayor cantidad que la solicitad, la cantidad se ajustó al máximo que puede recibirse");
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

        },

        ir_vista_movimientos: function()
        {
            window.location.href = "./?view=kubotix_inventario-movimientos";
            window.history.pushState(null, null, "./");
        },

        ir_menu_salidas: function()
        {
            window.location.href = "./?view=kubotix_inventario-entrada-devolucion";
            window.history.pushState(null, null, "./");
        },
        
        general_click_inputs: function(event)
        {
            $(event.target).select();
        },

        guardar_detalle: async function()
        {
            let data = {
                PRODUCTOS: this.lista_productos
            }

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/orden/devolucion/entrada_inventario/?id_orden='+global_id_orden_salida+'&folio='+global_folio_devolucion+'&id_almacen='+appSearch.id_almacen,  data);
            console.log(response);
            if(response.data.response == "success")
            {
                Swal.fire({
                    title: "¡Proceso correcto!",
                    html: "¡La entrada de productos se llevó a cabo exitosamente!",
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
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                })
            }
            
        }
    }
        
});
