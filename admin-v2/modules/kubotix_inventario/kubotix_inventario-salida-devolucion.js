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
        lista_proveedores: "",
        proveedor_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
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
        id_orden_entrada: null,
        folio_devolucion: "",

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:0,

        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0
    },
    mounted: function(){
        //Carga inicial de datos
        this.$nextTick(function () {
        this.get_total_resultados();
        this.get_all_devoluciones();
        this.filtrar_lista_devoluciones();
        this.obtener_metodos_financieros();
        });
    },
    methods: {

        variables_forma_financiera: async function (_folio, _id_orden){
            this.id_orden_entrada = _id_orden;
            this.folio_devolucion = _folio;
        },
        seleccionar_forma_financiera: async function (tipo_financiacion){

            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/contabilidad/compras/devolucion/update_cuenta/?id_orden_compra=' +this.id_orden_entrada+'&codigo_devolucion='+this.folio_devolucion+'&tipo_financiacion='+tipo_financiacion);
            let response = await axios.put(request_url, this.productos_en_carga)
            console.log(response);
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

        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/devoluciones/orden/entrada/?proveedor=' + appSearch.proveedor_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        get_all_devoluciones: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/devoluciones/orden/entrada/?proveedor=null&almacen=null&fecha_inicial=null&fecha_final=null');
            this.lista_ordenes = response.data.data;
        },

        filtrar_lista_devoluciones: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/devoluciones/orden/entrada/?proveedor=${appSearch.proveedor_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ordenes = response.data.data;
        },

        dar_salida: function(_folio_devolucion, _id_orden_entrada)
        {
            $("#folio_devolucion").val(_folio_devolucion);
            $("#id_orden_entrada").val(_id_orden_entrada);            
            $('#form-cargar-detalle-entrada').attr("action", "./?view=kubotix_inventario-salida-productos-devolucion");
            document.querySelector('#form-cargar-detalle-entrada').submit();
        },

        cancelar_devolucion: async function (_folio_devolucion, _id_orden_entrada){            
            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/inventario/devolucion/orden/entrada/cancelar/?id_orden='+_id_orden_entrada+'&folio_devolucion='+_folio_devolucion);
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
                    bloquear_elemento(document.body, '#000000', 0.7, null, null);
                    th.get_all_devoluciones();
                    desbloquear_elemento(document.body);                    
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
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_lista_devoluciones();
            desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p){
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_lista_devoluciones();
            desbloquear_elemento(document.body);
        },
    }
        
});