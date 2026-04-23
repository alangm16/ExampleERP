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
    data: {
        lista_proveedores: [],
        proveedor_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
        almacen:"",
        todas_almacens:[]
    },
    mounted: function () {
        this.get_lista_proveedores();
        this.get_lista_almacenes();
    },
    methods: {
        get_lista_proveedores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            this.lista_almacenes = response.data.data;

        },

        buscar: async function()
        {
            appContent.cantidad_registros_elegida = null;
            appContent.cambiar_cantidad_registros();
        },
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_ordenes: [],
        orden_elegida: null,

        //Control de paginación
        cantidades_registros: [10,25,50, 100],
        total_de_paginas:0,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0
    },
    mounted: function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

        //Carga inicial de datos
        this.$nextTick(function () {
        this.get_total_resultados();
        this.get_all_ordenes_entrada();
        this.filtrar_ordenes_entrada();
        });
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/ordenes/entrada/?proveedor=' + appSearch.proveedor_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        get_all_ordenes_entrada: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/ordenes/entrada/?proveedor=null&almacen=null&fecha_inicial=null&fecha_final=null');
            this.lista_ordenes = response.data.data;
        },

        filtrar_ordenes_entrada: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/ordenes/entrada/?proveedor=${appSearch.proveedor_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ordenes = response.data.data;
        },

        dar_entrada: function(_id_orden)
        {
            $("#id_orden_entrada").val(_id_orden);
            $('#form-cargar-detalle').attr("action", "./?view=kubotix_compras-dar-entrada-mercancia");
            document.querySelector('#form-cargar-detalle').submit();
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_ordenes_entrada();
            this.desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p){
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes_entrada();
            this.desbloquear_elemento(document.body);
        },
        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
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

        desbloquear_elemento: function(_obj) // //Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        }
    }
        
});
