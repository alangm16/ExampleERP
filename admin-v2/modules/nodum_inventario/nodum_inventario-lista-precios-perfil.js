axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: "",
        total_de_resultados: "",
    },
    mounted: function () {
    },
    methods: {
        ejecutar_busqueda: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appContent.pagina_actual = 1;
            await appContent.get_total_resultados();
            await appContent.filtrar_caracteristicas();
            desbloquear_elemento('body');
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,

        //Control de ordenamiento
        listas_precios_productos: [],
    },
    mounted: async function(){
        this.id_lista = parseInt(global_id_lista);

        bloquear_elemento('body', '#000000', 0.2, null, null);
        await this.get_total_resultados();
        await this.filtrar_caracteristicas();
        desbloquear_elemento('body');
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/lista_precios/detalle_productos/?busqueda=${appSearch.busqueda}&id_lista=${this.id_lista}&pagina=1&registros_pagina=1`);
            this.cantidad_total_registros = parseInt(response.data.NUM);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_caracteristicas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/lista_precios/detalle_productos/?busqueda=${appSearch.busqueda}&id_lista=${this.id_lista}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.listas_precios_productos = response.data.data;
        },

        ir_inicio_caracteristicas: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.ir_inicio_caracteristicas();
            await this.filtrar_caracteristicas();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            if(_p < 1 || _p > this.total_de_paginas)
            {
                return;
            }
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_caracteristicas();
            desbloquear_elemento('body');
        },

        show_modal_editar: function(_id, _precio)
        {
            appModal.set_datos_actualizar(_id, _precio);
            appModal.operacion = "editar";

            $("#modal-titulo").html('Actualizar precio: $' + _precio);
            global_mostrar_modal('vue-modal-editar');
        },

        formatear_fecha: function(_fecha)
        {
            return global_formato_fecha_dd_mes_anio(_fecha);
        },
    }        
});

var appModal = new Vue({
    el: '#vue-modal-editar',
    data: {
        ID: "",
        precio: "",
        operacion: 'editar',
    },
    methods: {
        validar: function()
        {
            let mensaje = [];
            if(this.precio == null || this.precio.trim() === '')
            {
                mensaje.push("Debe agregar un precio");
            }
            if(mensaje.length > 0)
            {
                let string_mensaje = "<strong>Por favor, corrija los siguientes campos:</strong><br> " + mensaje.map(error => ` - ${error}<br>`).join('');
                toastr.warning(string_mensaje);
                return true;
            }
        },

        limpiar_campos: function(){
            this.ID = "";
            this.precio = null;
        },

        set_datos_actualizar : async function(_id, _precio)
        {
            this.ID = _id;
            this.precio = _precio;
            this.operacion = 'editar';
        },

        guardar_precio: async function(){
            var th = this;
            if(this.validar())
                return;
            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento("#vue-modal-editar", '#000000', 0.5, 'primary', 'Guardando característica');
            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/inventario/lista_precios/detalle_productos/');

                let data =  {
                                ID: this.ID,
                                PRECIO: this.precio,
                };
                let response = null;

                if(this.operacion == 'editar')
                {
                    response = await axios.put(request_url, data);
                }
                else
                {
                    return toastr.error("Operación desconocida");
                }                            
                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');

                if (response.data.response == "success")
                {
                    setTimeout(() => {
                        Swal.close();
                    }, 1500);
                }
            
            }
            catch (error)
            {                   
                global_crear_swalfire_sin_accion("¡Error inesperado!",
                    error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                    "error", 'OK');
            }
                        
            global_esconder_modal('vue-modal-editar');
            await appContent.cambiar_cantidad_registros();
            
            desbloquear_elemento("#vue-modal-editar");
            desbloquear_elemento('body');
        },
    }
});