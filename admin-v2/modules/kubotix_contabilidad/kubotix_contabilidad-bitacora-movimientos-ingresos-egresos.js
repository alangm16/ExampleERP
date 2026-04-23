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
        
        fecha_inicial: null,
        fecha_final: null,

        //Control para los filtros de búsqueda
        lista_proveedores: [],
        proveedor_elegido: null,
        lista_clientes: [],
        cliente_elegido: null,
        
        tipo_movimiento: "",
        tipo_pago: "",
        busqueda:"",
        total_de_resultados:""
    },
    mounted: function () {
        this.get_lista_proveedores();
        this.get_lista_clientes();
    },
    methods: {
        get_lista_proveedores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },
        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_clientes/');
            this.lista_clientes = response.data.data;
        },
        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appContent.ir_inicio();
            appContent.filtrar_movimientos_bitacora();
            desbloquear_elemento('body');
        },
        limpiar_filtros: async function()
        {
            this.tipo_movimiento = "";
            this.tipo_pago = "";
            this.busqueda = "";
            this.proveedor_elegido = null;
            this.cliente_elegido = null;
            this.fecha_inicial = null;
            this.fecha_final = null;

            this.$nextTick(() => {
                $(this.$refs.tipo_movimiento).val('').trigger('change.select2');
                $(this.$refs.tipo_pago).val('').trigger('change.select2');
                $(this.$refs.proveedor_elegido).val('').trigger('change.select2');
                $(this.$refs.cliente_elegido).val('').trigger('change.select2');
            });

            bloquear_elemento('body', '#000000', 0.2, null, null);
            appContent.ir_inicio();
            appContent.filtrar_movimientos_bitacora();
            desbloquear_elemento('body');
        }
    }
});

var appContent = new Vue(
    {
        el: '#vue-content',
        data: {

            //Control de paginación
            cantidades_registros: [10, 25, 50, 100],
            total_de_paginas: null,
            pagina_actual: 1,
            cantidad_registros_elegida: 50,
            cantidad_total_de_registros: 0,
            
            //Control de ordenamiento
            bitacora_movimientos: [],

            //Al cargar la página no se mostrará el contenido de los comentarios o el resumen
            mostrar_comentarios: false,
            mostrar_resumen: false,
            //Esta variable evita que se queden abiertos múltiples comentarios o resúmenes
            registro_actual: null
        },
    mounted: function ()
    {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.get_all_movimientos_bitacora();
        this.filtrar_movimientos_bitacora();
    },
    methods: {
        get_all_movimientos_bitacora: async function () //Este método sirve para traer todos los movimientos en ingresos y egresos
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/all_movimientos_ingresos_egresos/?&busqueda=` + appSearch.busqueda + '&tipo_movimiento=' + appSearch.tipo_movimiento + '&proveedor=' + appSearch.proveedor_elegido + '&cliente=' + appSearch.cliente_elegido + '&tipo_pago=' + appSearch.tipo_pago + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final);
            this.cantidad_total_de_registros = parseInt(response.data.total_movimientos);
            appSearch.total_de_resultados = this.cantidad_total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_de_registros / this.cantidad_registros_elegida) : 1;
            
        },
        filtrar_movimientos_bitacora: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/all_movimientos_ingresos_egresos/?busqueda=${appSearch.busqueda}&tipo_movimiento=${appSearch.tipo_movimiento}&proveedor=${appSearch.proveedor_elegido}&cliente=${appSearch.cliente_elegido}&tipo_pago=${appSearch.tipo_pago}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.bitacora_movimientos = response.data.data.map(item => ({
                ...item,
                mostrar_comentarios: false,
                mostrar_resumen: false,
                identificador_detalle: `${item.ID_INGRESO || item.ID_EGRESO}-${item.FECHA_CREACION}`
            }));
        },
        ir_inicio: async function ()
        {
            this.pagina_actual = 1;
            await this.get_all_movimientos_bitacora();
        },
        cambiar_cantidad_registros: async function ()
        {
            this.ir_inicio();
            await this.filtrar_movimientos_bitacora();
        },
        mover_pagina: async function (_p)
        {
            this.pagina_actual = _p;
            await this.filtrar_movimientos_bitacora();
        },
        activar_detalles: function (_id, _tipoDetalle) {
            if (this.registro_actual !== _id) {
                this.cerrar_detalles();
                const seleccionar_detalle = this.bitacora_movimientos.find(mov => mov.identificador_detalle === _id);
                if (seleccionar_detalle) {
                    seleccionar_detalle.mostrar_comentarios = _tipoDetalle;
                    seleccionar_detalle.mostrar_resumen = !_tipoDetalle;
                }
            }
        },
        activar_comentarios: function (_id) {
            this.activar_detalles(_id, true);
        },
        activar_resumen: function (_id) {
            this.activar_detalles(_id, false);
        },
        cerrar_detalles: function () {
            for (const detalle_abierto of this.bitacora_movimientos) {
                detalle_abierto.mostrar_comentarios = false;
                detalle_abierto.mostrar_resumen = false;
            }
            this.registro_actual = null;
        }
    },
});