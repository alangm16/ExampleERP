axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSearch.ocultarTablas();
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
        total_de_resultados:"",
        categoria:"",
        proveedor: "",
        todas_categorias:[],
        lista_proveedores:[],
    },
    mounted: function () {
        this.get_all_categorias();
        this.getl_all_proveedores();

        this.$nextTick(function () {
            this.ocultarTablas();
        });
    },
    methods: {
        ejecutar_busqueda: async function(){
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            app.ir_inicio();
            app.filtrar_productos();
            desbloquear_elemento('body');
        },
        get_all_categorias: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_categorias/');
            th.todas_categorias = response.data.data;
        },
        getl_all_proveedores: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            th.lista_proveedores = response.data.data;
        },
        ocultarTablas: function() {
            app.ocultarProveedor = this.proveedor ? true : false;
            app.ocultarCategoria = this.categoria ? true : false;
        },
        limpiar_filtros: function(){
            this.busqueda = "";
            this.categoria = "";
            this.proveedor = "";
            this.produc_seleccionado = 0;
            app.get_total_resultados();
            app.filtrar_productos();
        },
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,


        productos: [],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:1,

    },
    mounted: function(){
        // this.get_all_productos();
        this.get_total_resultados();
        this.filtrar_productos();
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/caracteristicas/desactivadoa/?busqueda='+appSearch.busqueda+'&categoria='+appSearch.categoria+'&proveedor='+appSearch.proveedor);
            //contar la cantidad de registros
            
            this.cantidad_total_registros = parseInt(response.data.num_rows);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        filtrar_productos: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/producto/caracteristicas/desactivadoa/?busqueda=${appSearch.busqueda}&categoria=${appSearch.categoria}&proveedor=${appSearch.proveedor}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            
            if(response.data.response == "success")
            {
                this.productos = response.data.data;
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            }
            desbloquear_elemento('body');
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },
        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_productos();
            desbloquear_elemento('body');
        },
        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_productos();
            desbloquear_elemento('body');
        },
        
        ruta_a_imagen(nombre_imagen) {
            return GLOBAL_REPOSERVER + "/kubotix/inventario-productos/" + nombre_imagen;
        },
        btn_activar_producto: function(_id_producto, _nombre_producto)
        {
            Swal.fire({
                title: '¿Está seguro de activar este producto?',
                html: "El producto:" + _nombre_producto + " volverá a estar disponible en el almacén",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Activar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.activar_producto(_id_producto);
                    console.log("Activar producto");
                }
            });
        },
        activar_producto: async function(_id_producto)
        {
            console.log("id_producto: ", _id_producto);
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/activar/?ID_PRODUCTOS='+_id_producto);
            console.log("response: ", response);
            if(response.data.response == "success")
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                this.filtrar_productos();
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            }
            desbloquear_elemento('body');
        },
        ver_detalles_producto: function(_id_producto, _operation)
        {
            $("#id_producto").val(_id_producto);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-producto-perfil&operation="+_operation);
            document.querySelector('#form-operaciones-externas').submit();
        },
    },
});

