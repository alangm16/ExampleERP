axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
    },
    mounted: function () {
    },
    methods: {
        ejecutar_busqueda:async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio();
            app.get_total_errores();
            app.filtrar_errores();
            desbloquear_elemento('body');
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        errores: [],
        total_de_registros:0,
        total_de_paginas:null,
        cantidades_registros:[10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
    },
    mounted: function(){
        this.get_total_errores();
        this.filtrar_errores();
    },
    methods: {
        get_total_errores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/soporte/log_errores/errores_sistema/?busqueda=' + appSearch.busqueda);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_errores: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando errores...");

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/soporte/log_errores/errores_sistema/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&busqueda=${appSearch.busqueda}`);
            this.errores = response.data.data;

            desbloquear_elemento('body');
        },

        ir_inicio: async function()
        { 
            this.pagina_actual = 1;
            await this.get_total_errores();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_errores();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_errores();
            desbloquear_elemento(document.body);
        },

        modificar_prioridad: async function (_id)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let data = {
                ID: _id
            };
            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/soporte/log_errores/error_sistema/prioridad/', data);
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
            await this.filtrar_errores();

            desbloquear_elemento('body');
                
        },

        set_status: async function (_id, _status)
        {
            try
            {
                bloquear_elemento('body', '#000000', 0.2, null, null);
                let data = {
                    ID: _id,
                    STATUS: _status
                };
                let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/soporte/log_errores/error_sistema/status/', data);
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                await this.filtrar_errores();
                
                desbloquear_elemento('body');
            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", 'Error al obtener datos de apertura de caja:' + error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
        },
    },
});
