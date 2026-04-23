axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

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
    mounted: async function () {
        await this.get_all_tipo_movimientos();
    },
    methods: {
        ejecutar_busqueda: function()
        {
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);
            _url.searchParams.set('c', this.movimiento);
            window.location.href = _url;
        },

        buscar: async function()
        {

            bloquear_elemento('body', '#000000', 0.2, null, "Buscando movimientos...");

            await app.ir_inicio();
            await app.get_total_resultados(appSearch.movimiento, appSearch.busqueda, appSearch.fecha_inicial, appSearch.fecha_final);
            await app.filtra_movimiento();

            desbloquear_elemento('body');
        },

        get_all_tipo_movimientos: async function () 
        {

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_tipo_movimientos/');
            this.tipo_movimientos = response.data.data;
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
    mounted: async function(){
        bloquear_elemento('body', '#000000', 0.2, null, "Cargando movimientos...");
        await this.get_total_resultados(null, null); 
        await this.filtra_movimiento();
        desbloquear_elemento('body');
        // });
    },
    methods: {
        get_total_resultados: async function()
        {   // Realiza la consulta para obtener los tipo de movimientos 
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_movimiento/?busqueda=' + appSearch.busqueda + '&tipo_movimiento='+ appSearch.movimiento + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final);
            // Asigna el total de registros obtenidos a sus correspondientes variables
            this.total_de_registros = parseInt(response.data.data.NUM_INVENTARIO);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;

        },

        filtra_movimiento: async  function()
        {
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/all_movimiento/?busqueda=${appSearch.busqueda}&tipo_movimiento=${appSearch.movimiento}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.movimientos = response.data.data.data;
            // Realiza el cálculo para determinar la cantidad de páginas que se puede consultar 
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;

        },

        ir_inicio: async function()
        {   // Regresa a la primera página de la table
            
            this.pagina_actual = 1;
            await this.get_total_resultados();
            
        },

        cambiar_cantidad_registros: async function()   
        { // Filtra los registros mediante paginación al modificar el select de registros
            
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtra_movimiento();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        { // Filtra los registros con los botones de paginación 

            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtra_movimiento();
            desbloquear_elemento('body');
        },
    },
});
