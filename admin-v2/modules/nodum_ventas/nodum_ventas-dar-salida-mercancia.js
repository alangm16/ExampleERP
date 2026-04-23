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
    methods:
    {
        get_detalle_orden_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/orden/salida/validar_dar_salida/?id_orden=' + global_id_orden_salida);

            if(response.data.response == "success")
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
                global_crear_swalfire_funcion_confirmado_sin_btn_cancelar(response.data.title, response.data.message, response.data.response, "Confirmar", appContent.ir_menu_salidas);                
            }
        },

        guardar_detalle: function()
        {
            bloquear_elemento('body', '#000000', 0.7, null, "Procesando la salida, espere un momento por favor");            
            appContent.guardar_detalle();
            desbloquear_elemento('body');
        },
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_productos: [],
        catalogo_incidencias: [],        
    },       
    methods:
    {
        get_all_productos_salida: async function()
        {
            bloquear_elemento('body', '#000000', 0.7, null, "Cargando información, espere un momento por favor.");  
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/orden/salida/detalle/productos_x_salir/?id_orden=' + global_id_orden_salida);
            if(response.data.response == "success")
            {
                this.lista_productos = response.data.data;            
            }
            else
            {                
                global_crear_swalfire_funcion_confirmado_sin_btn_cancelar(response.data.title, response.data.message, response.data.response, "Confirmar", appContent.ir_menu_salidas);                
            }
            
            desbloquear_elemento('body');
        },

        get_catalogo_incidencias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/catalogo_incidencias/');            
            if(response.data.response == "success")
            {
                this.catalogo_incidencias = response.data.data;
            }
            else
            {                
                global_crear_swalfire_funcion_confirmado_sin_btn_cancelar(response.data.title, response.data.message, response.data.response, "Confirmar", appContent.ir_menu_salidas);                
            }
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
            window.location.href = "./?view=nodum_inventario-movimientos&menu=nodum_inventario-movimientos";
            window.history.pushState(null, null, "./");
        },

        ir_menu_salidas: function()
        {
            window.location.href = "./?view=nodum_inventario-salida-orden-venta";
            window.history.pushState(null, null, "./");
        },
        general_click_inputs: function(event)
        {
            $(event.target).select();
        },
        guardar_detalle: async function()
        {          
            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/inventario/orden/salida/salida_inventario/?id_orden='+global_id_orden_salida, this.lista_productos);
            if(response.data.response == "success")
            {
                global_crear_swalfire_funcion_confirmado_sin_btn_cancelar(response.data.title, response.data.message, response.data.response, "Confirmar", appContent.ir_vista_movimientos);                
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Confirmar');
            }            
        }
    }
        
});

