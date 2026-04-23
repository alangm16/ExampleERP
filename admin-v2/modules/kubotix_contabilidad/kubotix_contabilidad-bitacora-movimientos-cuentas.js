axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    return parseFloat(value).toFixed(2) + '%';
});

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSearch.$forceUpdate();
        });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: 
    {
        lista_status: [],
        status_elegido: null,
        tipo_cuenta: "",

        fecha_inicial: null,
        fecha_final: null,

        busqueda: "",
        total_de_resultados: "",
        movimiento: "",
        todos_movimiento:[],
        movimientos: []
    },
    mounted: function () 
    {
        this.get_lista_status();
    },
    methods: 
    {        
        get_lista_status: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/status_cuentas/');
            this.lista_status = response.data.data;
        },

        buscar: async function () 
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio();
            app.filtrar_movimientos();
            desbloquear_elemento('body');
        },
    }
});

var app = new Vue(
    {
        el: '#vue-content',
        data: {
            movimientos: [],

            //Control de paginación
            total_de_registros: 0,
            total_de_paginas:null,
            cantidades_registros: [10, 25, 50, 100],
            cantidad_registros_elegida: 50,
            pagina_actual: 1,
            
        },
    updated() 
    {
        this.$nextTick(() => 
        {
            $('[data-toggle="popover"]').popover('dispose');
            $('[data-toggle="popover"]').popover();
        });
    },
    mounted: function ()
    {
        //Carga inicial de datos
        this.get_all_movimientos();
        this.filtrar_movimientos();        
    },
    methods: {
        get_all_movimientos: async function () //Este metodo nos permite traer todos los movimientos
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_movimientos_cuentas/?&pagina=' + null + '&registros_pagina=' + null + '&status=' + appSearch.status_elegido + '&busqueda=' + appSearch.busqueda + '&tipo_cuenta=' + appSearch.tipo_cuenta + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final ); 
            appSearch.total_de_resultados = response.data.total;
            app.total_de_resultados = this.total_de_paginas;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(appSearch.total_de_resultados / this.cantidad_registros_elegida) : 1;                                                     

        },
        filtrar_movimientos: async function () 
        {            
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/all_movimientos_cuentas/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&status=${appSearch.status_elegido}&busqueda=${appSearch.busqueda}&tipo_cuenta=${appSearch.tipo_cuenta}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}`);
            this.movimientos = response.data.data;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(appSearch.total_de_resultados / this.cantidad_registros_elegida) : 1;
        },

        ir_inicio: async function () 
        {
            this.pagina_actual = 1;
            await this.get_all_movimientos();
        },

        cambiar_cantidad_registros: async function () 
        {
            this.ir_inicio();
            await this.filtrar_movimientos();
            
        },

        mover_pagina: async function (_p) 
        {            
            this.pagina_actual = _p;
            await this.filtrar_movimientos();            
        },
        
        format_date(_f) 
        {
            if (_f) {
                return moment(String(_f)).format('DD/MM/YYYY')
            }
        },
        calcular_margen(costo, precio) 
        {
            return costo / precio * 100;
        }
    },
});






