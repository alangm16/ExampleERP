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
        lista_clientes: [],
        cliente_elegido: null,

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
        this.get_lista_clientes();
        this.get_lista_almacenes();
    },
    methods: {
        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_clientes/');
            this.lista_clientes = response.data.data;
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
        lista_devoluciones_by_orden: [],
        lista_formas: [],
        orden_elegida: null,
        id_orden_salida: null,
        folio_devolucion: "",

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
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
        this.get_all_devoluciones();
        this.filtrar_ordenes_salida();
        this.obtener_metodos_financieros();
        });
    },
    methods: {

        variables_forma_financiera: async function (_folio, _id_orden){
            this.id_orden_salida = _id_orden;
            this.folio_devolucion = _folio;
        },
        seleccionarFormafinanciera: async function (tipo_financiacion){

            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ventas/devolucion/update_cuenta/?id_orden_venta=' +this.id_orden_salida+'&codigo_devolucion='+this.folio_devolucion+'&tipo_financiacion='+tipo_financiacion);
            let response = await axios.put(request_url, this.productos_en_carga)
            
            //Despliegue de información de la respuesta del servicio al guardar
            Swal.fire({
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                showCancelButton: false,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed)
                {
                    location.reload();
                }
            });    

        },
        obtener_metodos_financieros: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/forma_financiera/');
            this.lista_formas = response.data.data;
        },

        devoluciones_orden_venta: async function (_id_orden_salida){
            console.log("hola alberto");
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/ordenes/salida/devoluciones/folios/?id='+_id_orden_salida);
            this.lista_devoluciones_by_orden = response.data.data;
            this.id_orden_salida = _id_orden_salida;
        },

        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/ordenes/salida/devoluciones/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        get_all_devoluciones: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/ordenes/salida/devoluciones/?cliente=null&almacen=null&fecha_inicial=null&fecha_final=null');
            this.lista_ordenes = response.data.data;
        },

        filtrar_ordenes_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/ordenes/salida/devoluciones/?cliente=${appSearch.cliente_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ordenes = response.data.data;
        },
        dar_entrada: function(_folio_devolucion, _id_orden_salida)
        {
            $("#folio_devolucion").val(_folio_devolucion);
            $("#id_orden_salida").val(_id_orden_salida);            
            $('#form-cargar-detalle-entrada').attr("action", "./?view=kubotix_inventario-entrada-productos-devolucion");
            document.querySelector('#form-cargar-detalle-entrada').submit();
        },

        cancelar_devolucion: async function (_folio_devolucion, _id_orden_salida){            
            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/inventario/cancelar/devolucion/?id_orden='+_id_orden_salida+'&folio_devolucion='+_folio_devolucion);
            let response = await axios.put(request_url)
            
            //Despliegue de información de la respuesta del servicio al guardar
            Swal.fire({
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                showCancelButton: false,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed)
                {
                    th.bloquear_elemento(document.body, '#000000', 0.7, null, null);
                    th.get_all_devoluciones();
                    th.desbloquear_elemento(document.body);                    
                }
            });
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
            await this.filtrar_ordenes_salida();
            this.desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p){
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes_salida();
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