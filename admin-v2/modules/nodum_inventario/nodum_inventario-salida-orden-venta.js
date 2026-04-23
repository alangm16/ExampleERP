axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda',function(value)
{
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje',function(value)
{
    return parseFloat(value).toFixed(2) + '%';
});

Vue.directive('select2-appsearch',
{
    inserted:function(el, binding, vnode)
    {
        $(el).select2();

        $(el).on('change', function (_elemento)
        {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSearch.$forceUpdate();
        });
    },
    unbind:function(el)
    {
        $(el).select2('destroy');
    }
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
    },
    mounted: function () {
        this.get_lista_clientes();
        this.get_lista_almacenes();
    },
    methods: {
        get_lista_clientes: async function()
        {                        
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_clientes/');
            if(response.data.response == "success")
            {                                
                this.lista_clientes = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },

        get_lista_almacenes: async function()
        {                        
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_almacenes/');
            if(response.data.response == "success")
            {                                
                this.lista_almacenes = response.data.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }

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

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:0,

        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0
    },
    mounted: function()
    {                        
        this.get_total_resultados();
        this.get_all_ordenes_salida();
        this.filtrar_ordenes_salida();        
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/ordenes/salida/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);            

            if(response.data.response == "success")
            {                                
                this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);            
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }            
        },

        get_all_ordenes_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/ordenes/salida/');

            if(response.data.response == "success")
            {                                
                this.lista_ordenes = response.data.data;            
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }                    
        },

        filtrar_ordenes_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/ordenes/salida/?cliente=${appSearch.cliente_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);

            if(response.data.response == "success")
            {                                
                this.lista_ordenes = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            } 
        },
        dar_salida: function(_id_orden)
        {
            $("#id_orden_salida").val(_id_orden);            
            $('#form-cargar-detalle-salida').attr("action", "./?view=nodum_ventas-dar-salida-mercancia");
            document.querySelector('#form-cargar-detalle-salida').submit();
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
            await this.filtrar_ordenes_salida();
            desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p){
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes_salida();
            desbloquear_elemento(document.body);
        },        
    }
        
});