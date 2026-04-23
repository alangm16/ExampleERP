axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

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
    data: {
        busqueda:"",

        monto_minimo: 0,
        monto_maximo: 0,

        lista_clientes: [],
        cliente_elegido: '',

        lista_status: [],
        status_elegido: '',

        fecha_inicial: null,
        fecha_final: null,

        numero_registros: 0,


    },
    mounted: function () {
        this.get_lista_clientes();
        this.get_lista_status();
    },
    methods: {
        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_clientes/');
            this.lista_clientes = response.data.data;
        },
        get_lista_status: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/ventas_externas/all_status/');
            this.lista_status = response.data.data;
        },
        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appContent.ir_inicio();
            await appContent.filtar_ventas_externas();
            desbloquear_elemento('body');
        }
        
    }
});

var appContent = new Vue({
    el: '#vue-content',
    data: 
    {
        lista_ventas_externas: [],

        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 10,
        cantidad_total_registros: 0,
    },
    mounted: function ()
    {
        this.get_all_ventas_externas();
        this.filtar_ventas_externas();
    },
    methods: {
        get_all_ventas_externas: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/ventas_externas/?busqueda='+appSearch.busqueda + '&monto_min=' + appSearch.monto_minimo + '&monto_max=' + appSearch.monto_maximo + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&cliente=' + appSearch.cliente_elegido+'&estatus='+appSearch.status_elegido+ '&pagina=' + null + '&registros_pagina=' + null+'&status='+appSearch.status_elegido);
            this.cantidad_total_registros = response.data.data.NUM_VENTAS_EXTERNAS;
            appSearch.numero_registros = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        filtar_ventas_externas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/ventas_externas/?busqueda='+appSearch.busqueda + '&monto_min=' + appSearch.monto_minimo + '&monto_max=' + appSearch.monto_maximo + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&cliente=' + appSearch.cliente_elegido+'&estatus='+appSearch.status_elegido+ '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida+'&status='+appSearch.status_elegido);
            this.lista_ventas_externas = response.data.data.VENTAS_EXTERNAS;
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_all_ventas_externas();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtar_ventas_externas();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtar_ventas_externas();
            desbloquear_elemento('body');
        },
        mostrar_detalles: async function(id)
        { 
            appModalDetalles.get_detalles(id);
        }
    }
});

var appModalDetalles = new Vue({
    el: '#vue-modal-detalles',
    data: {
        lista_ventas_detalladas: [],
    },
    methods: {
        get_detalles: async function (id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/ventas_externas/detalle_venta/?id=' + id);
            if(response.data.response == 'success')
            {
                this.lista_ventas_detalladas = response.data.data;
                $("#vue-modal-detalles").modal("show");
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }
        },
        alternar_contraer_expandir: async function(_index)
        {
            if(this.lista_ventas_detalladas[_index].CARACTERISTICAS.length > 0)
                this.lista_ventas_detalladas[_index].CARACTERISTICAS_VISIBILE = this.lista_ventas_detalladas[_index].CARACTERISTICAS_VISIBILE == 1? 0 : 1;
        }
        
    }
});
