axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
document.addEventListener("contextmenu", function(event) {
    event.preventDefault();
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_orden: "",
        codigo_interno: "",
        almacen_origen: "",
        almacen_destino: "",
        fecha_programada_envio: "",

        permiso:  false,
    },
    mounted: function () {
        this.get_detalle_orden();
    },
    methods: {
        conceder_acceso: function(_permiso)
        {
            this.permiso = _permiso;
            appContent.permiso = _permiso;
        },

        get_detalle_orden: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/productos_x_trasladar/?ID_ORDEN=' + global_id_orden + "&operacion=enviar");
            if(response.data.response == "success") //Si se lograron obtener los datos de la orden y validamos posibilidad (o no) de darle salida a la orden
            {
                response = response.data.data;

                this.id_orden = response.ID;
                this.codigo_interno = response.CODIGO_INTERNO;
                this.almacen_origen = response.NOMBRE_ALMACEN_ORIGEN;
                this.almacen_destino = response.NOMBRE_ALMACEN_DESTINO;

                const fecha = new Date(response.FECHA_PROGRAMADA_ENVIO);

                const dia = fecha.getDate();
                const mes = fecha.getMonth() + 1;
                const anio = fecha.getFullYear();
                this.fecha_programada_envio = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;
                
                this.conceder_acceso(true);

                appContent.lista_productos = response.PRODUCTOS;
                appContent.get_catalogo_incidencias();
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_traslados();
                });
            }
        },

        guardar_detalle: function()
        {
            this.bloquear_elemento('body', '#000000', 0.7, null, "Procesando el envío, espere un momento por favor");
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

        permiso:  false,
    },
    updated() {
        this.$nextTick(() => {
          $('[data-toggle="popover"]').popover('dispose');
          $('[data-toggle="popover"]').popover();
        });
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary-minimize aside-minimize");
    },
    methods: {

        get_catalogo_incidencias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/get_catalogo_incidencias/traslado_enviar/');
            if(response.data.response == "success")
            {
                this.catalogo_incidencias = response.data.data;
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_traslados();
                });
            }
        },

        general_click_inputs: function(event)
        {
            $(event.target).select();
        },

        set_cantidad_salida: function(_index, _valor, _max) //Ajusta el valor de la cantidad del producto ingresada, quita símbolos, maneja incidencias automáticamente al diferir de la cantidad solicitada y restringe la cantidad máxima que puede enviar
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
                    toastr.error("No puedes recibir mayor cantidad que la solicitad, la cantidad se ajustó al máximo que puede recibirse");
                    this.lista_productos[_index].ID_INCIDENCIA_ENVIO = null;
                }
                else if(parseInt(_valor) < parseInt(_max))
                {
                    if(this.catalogo_incidencias.length > 0)
                    {
                        this.lista_productos[_index].ID_INCIDENCIA_ENVIO = this.catalogo_incidencias[0].ID;
                    }
                }
                else
                {
                    this.lista_productos[_index].ID_INCIDENCIA_ENVIO = null;
                }
            }

        },

        ir_vista_movimientos: function()
        {
            window.location.href = "./?view=kubotix_inventario-movimientos";
            window.history.pushState(null, null, "./");
        },

        ir_menu_traslados: function()
        {
            window.location.href = "./?view=kubotix_inventario-ordenes-de-traslado";
            window.history.pushState(null, null, "./");
        },

        guardar_detalle: async function()
        {
            let data = {
                PRODUCTOS: this.lista_productos
            }

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/ejecutar_envio/?ID_ORDEN='+global_id_orden,  data);

            if(response.data.response == "success")
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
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

