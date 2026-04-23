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

        busqueda:"",
        fecha_inicial: null,
        fecha_final: null,
        total_de_resultados:"",
        movimiento:"",
        tipo_movimientos:[]
    },
    mounted: function () {
        this.get_all_tipo_movimientos();
      
    },
    methods: 
    {       
        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            app.ir_inicio();
            app.get_total_resultados(appSearch.movimiento, appSearch.busqueda, appSearch.fecha_inicial, appSearch.fecha_final);
            app.filtra_movimiento();

            desbloquear_elemento('body');
        },
        get_all_tipo_movimientos: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_tipo_movimientos/');
            if(response.data.response == "success")
            {
                this.tipo_movimientos = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Confirmar');
            }            
        },      
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {

        movimientos: [], // Arreglo que obtiene todos los registros obtenidos 
        total_de_paginas:null,
        total_de_registros: 0,
        pagina_actual: 1,

        cantidades_registros: [10, 25, 50, 100], // Arreglo con las posibles opciones para mostrar registros
        cantidad_registros_elegida: 50 // Variable que almacena la opción elegida del anterior 
    },
    updated() {
        this.$nextTick(() => {
            $('[data-toggle="popover"]').popover('dispose');
            $('[data-toggle="popover"]').popover();
        });
    },
    mounted: function()
    {                
            this.get_total_resultados(); 
            this.filtra_movimiento();                
    },
    methods: 
    {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_movimiento/?busqueda=' + appSearch.busqueda + '&tipo_movimiento='+ appSearch.movimiento + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final);
                    
            if(response.data.response == "success")
            {
                this.total_de_registros = parseInt(response.data.NUM_INVENTARIO);
                appSearch.total_de_resultados = this.total_de_registros;
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Confirmar');
            }

        },
        filtra_movimiento: async  function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_movimiento/?busqueda=${appSearch.busqueda}&tipo_movimiento=${appSearch.movimiento}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            
            if(response.data.response == "success")
            {
                this.movimientos = response.data.data;                               
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Confirmar');
            }
        },
        ir_inicio: async function()
        {   
            // Regresa a la primera página de la table
            this.pagina_actual = 1;
            app.get_total_resultados();
            
        },
        cambiar_cantidad_registros: async function()   
        { 
            // Filtra los registros mediante paginación al modificar el select de registros            
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtra_movimiento();
            desbloquear_elemento('body');
        },
        mover_pagina: async function(_p)
        {
            // Filtra los registros con los botones de paginación 
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtra_movimiento();
            desbloquear_elemento('body');
        },
    },
});
