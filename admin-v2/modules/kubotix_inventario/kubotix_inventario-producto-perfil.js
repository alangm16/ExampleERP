axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    if (!value) {
        return "-";
    }
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    if (!value) {
        return "-";
    }
    return parseFloat(value).toFixed(2) + '%';
});

Vue.directive('select2-app-productos-almacen', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
        appAlmacenes.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appAlmacenes.$forceUpdate();
    });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

Vue.directive('select2-app-productos-ordenes', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
        appOrdenes.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appOrdenes.$forceUpdate();
    });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

var appLeftColumn = new Vue({
    el: '#vue-left-column',
    data: {
        id_producto: 0,
        producto: [],

        id_categoria: 0,
        categoria: [],

        id_proveedor: 0,
        proveedor: [],

        caracteristicas: [],
        // Permiso facturacion
        CNT_GRL_PERMISO_FACTURACION: false,
    },

    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);
        await this.get_todos_los_datos_producto();
        await appModalProducto.get_permiso_facturacion();
    },
    methods: {
        get_data_producto: async function(){
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/producto_by_id/?id=${this.id_producto}`);
            this.producto = response.data.data;
            this.id_categoria = this.producto.ID_CATEGORIA;
            this.id_proveedor = this.producto.ID_PROVEEDOR;
        },

        get_categoria: async function(){
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/categoria_by_id/?id=${this.id_categoria}`);
            this.categoria = response.data.data;
        },

        get_data_proveedor: async function(){
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/proveedor_by_id/?id=${this.id_proveedor}`);
            this.proveedor = response.data.data;
        },

        get_caracteristicas_producto: async function(){
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/producto/caracteristicas_by_id/?id_producto=${this.id_producto}`);
            this.caracteristicas = response.data.data;
        },

        get_todos_los_datos_producto: async function(){
            bloquear_elemento($("body"), '#000000', 0.1, 'primary', 'Cargando datos del producto');
            await this.get_data_producto();
            await this.get_caracteristicas_producto();
            await this.get_categoria();
            await this.get_data_proveedor();
            await appModalProducto.get_impuestos_aplicados();
            desbloquear_elemento($("body"));
        },

        show_modal_editar: async function () {
            await appModalProducto.obtener_almacenes();
            // // Carga los datos del producto
            await this.get_data_producto();
            await appModalProducto.get_impuestos_aplicados();
            appModalProducto.nombre_producto = this.producto.NOMBRE_PRODUCTO;
            appModalProducto.precio_referencia = this.producto.PRECIO_REFERENCIA;
            appModalProducto.costo_referencia = this.producto.COSTO_REFERENCIA;
            appModalProducto.sku = this.producto.SKU;
            appModalProducto.descripcion = this.producto.DESCRIPCION;
            appModalProducto.proveedor = this.producto.ID_PROVEEDOR;
            appModalProducto.categoria = this.producto.ID_CATEGORIA;
            appModalProducto.id_producto_servicio = this.producto.CLAVE_PRODUCTO_SERVICIO;
            if(this.producto.CLAVE_PRODUCTO_SERVICIO)
                appModalProducto.busqueda_producto_servicio = this.producto.DESCRIPCION_PRODUCTO_SERVICIO;
            else
                appModalProducto.busqueda_producto_servicio = null;

            appModalProducto.unidad_medida = this.producto.CLAVE_UNIDAD_PRODUCTO;
            appModalProducto.objeto_impuesto = this.producto.CLAVE_OBJETO_IMPUESTO;
            appModalProducto.todas_carecteristicas = JSON.parse(JSON.stringify(this.caracteristicas));
            appModalProducto.imagen = this.producto.IMAGEN;

            $("#vue-modal-editar-producto").modal('show');
        },

        ruta_a_imagen(nombre_imagen) {
            return `${GLOBAL_REPOSERVER}/kubotix/inventario-productos/${nombre_imagen}`;
        },
    },
});

var appAnalisis = new Vue({
    el: '#view_tab_analisis',
    data: {

    },
    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);

        await this.grafica_productos_tiempo();
        await this.grafica_clientes_mas_compran();
        await this.grafica_almacenes_mas_venden();
    },
    methods: {
        grafica_productos_tiempo: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/producto/ventas_x_mes/?id_producto=${this.id_producto}`);
            let compras_productos = response.data.data;

            const apexChart = "#grafica_producto_tiempo";
            var options = {
                series: [{
                    data: compras_productos.CANTIDAD_VENDIDA_PRODUCTO_MES,
                    name: ""
                }],
                chart: {
                    height: 350,
                    type: 'line',
                    zoom: {
                        enabled: false
                    }
                },
                dataLabels: {
                    enabled: true
                },
                stroke: {
                    curve: 'straight'
                },
                title: {
                    text: "Compras del producto por mes"
                },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'],
                        opacity: 0.5
                    },
                },
                xaxis: {
                    categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                },
                colors: ["#1BC5BD"],
                tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            var total = compras_productos.TOTAL_RECAUDACION_PRODUCTO_MES[dataPointIndex];
                            return 'Unidades vendidas: ' + _value + '<br> Total recaudado estimado: $' + total;
                        }
                    }
                },
                legend: {
                    show: false
                }
            };

            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },

        grafica_clientes_mas_compran: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/producto/clientes_mas_compran/?id_producto=${this.id_producto}`);
            let clientes_mas_compran = response.data.data;

            const apexChart = "#grafica_clientes_mas_compran";
            var options = {
                series: [{
                    data: clientes_mas_compran.CANTIDAD_PRODUCTOS
                }],
                chart: {
                type: 'bar',
                height: 350
              },
              plotOptions: {
                bar: {
                  borderRadius: 4,
                  horizontal: true,
                }
              },
              dataLabels: {
                enabled: true
              },
              title: {
                text: 'Clientes que compran más el producto'
              },
              xaxis: {
                categories: clientes_mas_compran.CLIENTES,
              },
              tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Unidades: ' + _value + '<br> Recaudación estimada: $' + clientes_mas_compran.RECAUDACION[dataPointIndex];
                        }
                    }
                },
                legend: {
                    show: false
                }
            };

            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },

        grafica_almacenes_mas_venden: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/producto/almacenes_mas_venden/?id_producto=${this.id_producto}`);
            let almacenes_que_mas_venden = response.data.data;

            const apexChart = "#grafica_almacenes_mas_venden";

            var options = {
                series: [{
                    data: almacenes_que_mas_venden.CANTIDAD
                }],
                chart: {
                type: 'bar',
                height: 350
              },
              plotOptions: {
                bar: {
                  borderRadius: 4,
                  horizontal: true,
                }
              },
              dataLabels: {
                enabled: true
              },
              title: {
                text: 'Almacenes que mas venden este producto'
              },
              xaxis: {
                categories: almacenes_que_mas_venden.ALMACEN,
              },
              tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Unidades vendidas: ' + _value;
                        }
                    }
                },
                legend: {
                    show: false
                }
            };

            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },
    },
});

var appAlmacenes = new Vue({
    el: '#view_tab_almacenes',
    data: {
        almacenes_producto: [],

        total_de_registros: 0,
        almacen_elegido: null,
        lista_almacenes: [],
        registros_elegidos: 10,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        pagina_actual: 1,
        total_de_paginas: null,
    },
    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);

        await this.get_all_almacenes();
        await this.get_almacenes_producto();
        await this.filtrar_productos();

    },
    methods: {
        get_almacenes_producto: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/producto/almacen/?id_producto=${this.id_producto}`);
            this.almacenes_producto = response.data.data;
            this.total_de_registros = parseInt(response.data.num_registros);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        get_all_almacenes: async function() {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/all_almacenes/`);
            this.lista_almacenes = response.data.data;
        },

        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.filtrar_productos();
            desbloquear_elemento('body');
        },

        calcular_margen(costo, precio) {
            return ((precio - costo) / precio) * 100;
        },

        filtrar_productos: async function () {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/producto/almacen/?id_producto=${this.id_producto}&id_almacen=${this.almacen_elegido}&registros_pagina=${this.registros_elegidos}&pagina=${this.pagina_actual}`);
            this.almacenes_producto = response.data.data;
        },
        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            await this.filtrar_productos();
            await this.get_almacenes_producto();
            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_productos();
            desbloquear_elemento('body');
        },
    },
});

var appMovimientos = new Vue({
    el: '#view_tab_movimientos',
    data: {
        movimientos: [],

        total_de_registros: 0,
        almacen_elegido: null,
        lista_almacenes: [],
        registros_elegidos: 10,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        pagina_actual: 1,
        total_de_paginas: null,
    },
    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);

        await this.get_all_almacenes();
        await this.get_movimientos();
        await this.filtrar_movimientos();
    },
    methods: {
        get_movimientos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/producto/bitacora/?id_producto=${this.id_producto}`);
            this.movimientos = response.data.data;
            this.total_de_registros = parseInt(response.data.num_registros);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        get_all_almacenes: async function() {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/all_almacenes/`);
            this.lista_almacenes = response.data.data;
        },

        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.filtrar_movimientos();
            desbloquear_elemento('body');
        },


        filtrar_movimientos: async function () {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/producto/bitacora/?id_producto=${this.id_producto}&registros_pagina=${this.registros_elegidos}&pagina=${this.pagina_actual}`);
            this.movimientos = response.data.data;
        },

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            $(".scrollable-card-perfil-view").scrollTop(0);
            await this.get_movimientos();
            await this.filtrar_movimientos();

            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_movimientos();

            desbloquear_elemento('body');
        },

    },
});

var appOrdenes = new Vue({
    el: '#view_tab_ordenes',
    data: {
        ordenes_producto: [],

        total_de_registros: 0,
        total_clientes: 0,
        cliente_elegido: null,
        lista_clientes: [],
        registros_elegidos: 10,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        pagina_actual: 1,
        total_de_paginas: null,
    },
    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);

        await this.get_all_clientes();
        await this.get_ordenes();
        await this.filtrar_ordenes();
    },
    methods: {
        get_ordenes: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/producto/ordenes_salida/?id_producto=${this.id_producto}`);
            this.ordenes_producto = response.data.data;
            this.total_de_registros = parseInt(response.data.num_registros);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        get_all_clientes: async function() {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/all_clientes/`);
            this.lista_clientes = response.data.data;
            this.total_clientes = response.data.total;
        },

        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.filtrar_ordenes();
            desbloquear_elemento('body');
        },

        filtrar_ordenes: async function () {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/producto/ordenes_salida/?id_producto=${this.id_producto}&registros_pagina=${this.registros_elegidos}&pagina=${this.pagina_actual}&id_cliente=${this.cliente_elegido}`);
            this.ordenes_producto = response.data.data;
        },

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            $(".scrollable-card-perfil-view").scrollTop(0);
            await this.get_ordenes();
            await this.filtrar_ordenes();

            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_ordenes();

            desbloquear_elemento('body');
        },
    },
});

var appModalProducto = new Vue({
    el: '#vue-modal-editar-producto',
    vuetify: new Vuetify(),
    data: {
        todas_categorias: [],
        todos_proveedores: [],
        todas_carecteristicas: [],
        todos_objeto_impuesto: [],
        todos_unidad_producto: [],
        todos_producto_servicio: [],
        todos_almacenes: [],

        proveedor: "",
        nombre_producto: "",
        precio_referencia: "",
        costo_referencia: "",
        sku: "",
        descripcion: "",
        categoria: "",
        id_producto_servicio: "",
        unidad_medida: "",
        objeto_impuesto: "",

        imagen: "",
        kt_img_producto:null,

        busqueda_producto_servicio: "",
        menu_abierto: false,

        // Permiso de facturación
        CNT_GRL_PERMISO_FACTURACION: false,

        // Impuestos
        select_todos_almacenes: false,
        almacenes_impuestos_select:[],
        impuestos_aplicados: [],
        tipos_impuestos: [],
        todos_tipo_factor: [],

    },
    watch:
    {
        busqueda_producto_servicio: {
            handler: function(_valor)
            {
                if(!_valor ||_valor.trim() == "")
                {
                    this.id_producto_servicio = null;
                }
            },
            deep: true
        },
        objeto_impuesto:{
            handler: function(_valor)
            {
                if(_valor == '02')
                {
                    this.get_impuestos_aplicados();
                }
                else
                {
                    this.impuestos_aplicados = [];
                    this.almacenes_impuestos_select = [];
                    this.select_todos_almacenes = false;
                }
            },
            deep: true
        },
        
    },
    mounted: async function(){
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');

        await Promise.all([
            this.get_all_proveedores(),
            this.get_all_categorias(),
            this.get_all_objeto_impuesto(),
            this.get_all_unidad_producto(),
            this.obtener_almacenes(),
            this.show_impuestos(),
            this.get_impuestos_aplicados(),
            this.get_all_tipo_factor(),
        ]);
        $("#detalle_general-tab").click();
    },
    methods: {
        get_impuestos_aplicados: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/get_impuestos_aplicados/?id_producto=${appLeftColumn.id_producto}`);

            if(response.data.response == "success")
            {
                this.almacenes_impuestos_select = [];
                this.impuestos_aplicados = [];
                
                this.impuestos_aplicados = response.data.data;
                this.almacenes_impuestos_select = this.impuestos_aplicados.map(item => item.ALMACEN);
                this.almacenes_impuestos_select = [...new Set(this.almacenes_impuestos_select)];
            }
            else
            {
                this.impuestos_aplicados = [];
                this.almacenes_impuestos_select = [];
            }
        },

        activar_todos_almacenes: async function()
        {
            if(this.select_todos_almacenes)
            {
                // Borra cualquier selección previa de almacenes y usa "Todos" como genérico
                this.impuestos_aplicados = [];
                this.almacenes_impuestos_select = ['TODOS'];
                this.inicializar_impuestos('TODOS', 'TODOS');
            }
            else
            {
                // Si desactiva "Todos los almacenes", limpia la selección
                await this.get_impuestos_aplicados();
            }
        },

        actualizar_almacenes_seleccionados: function(_nombre_almacen, id_almacen)
        {
            const almacenIndex = this.impuestos_aplicados.findIndex(i => i.ALMACEN === _nombre_almacen && i.ID_ALMACEN === id_almacen);
            if(almacenIndex === -1)
            {
                this.inicializar_impuestos(_nombre_almacen, id_almacen);
            }
            else
            {
                const almacen = this.impuestos_aplicados[almacenIndex];
                if (almacen.ARCHIVADO === '1')
                {
                    this.reactivar_almacen(_nombre_almacen, id_almacen);
                }
                else
                {
                    this.archivar_almacen(_nombre_almacen, id_almacen);
                }
            }
        },

        inicializar_impuestos(_nombre_almacen, id_almacen)
        {
            if (!this.impuestos_aplicados.find(i => i.ALMACEN === _nombre_almacen))
            {
                this.impuestos_aplicados.push({
                ID_IMPUESTO: null,
                ID_ALMACEN: id_almacen,
                ALMACEN: _nombre_almacen,
                OPERACION: 'INSERTAR',
                ARCHIVADO: '0',
                IMPUESTOS: [...this.tipos_impuestos]
                });

            }

            this.impuestos_aplicados.sort((a, b) => a.ALMACEN.localeCompare(b.ALMACEN));
        },

        archivar_almacen(_nombre_almacen, id_almacen)
        {
            const almacenIndex = this.impuestos_aplicados.findIndex(i => i.ALMACEN === _nombre_almacen && i.ID_ALMACEN === id_almacen);
            if(almacenIndex !== -1)
            {
                // Actualizar los impuestos del almacén como archivados
                const almacenSeleccionado = this.impuestos_aplicados[almacenIndex];
                almacenSeleccionado.OPERACION = 'ELIMINAR';
                almacenSeleccionado.ARCHIVADO = '1';

                // Actualizar los impuestos dentro del almacén como archivados
                almacenSeleccionado.IMPUESTOS.forEach(impuesto => {
                impuesto.OPERACION = 'ELIMINAR';
                impuesto.ARCHIVADO = '1';
                impuesto.TASA_CUOTA_SELECTED = null;
                impuesto.SELECTED = false;
                impuesto.ID  = 1;
                });
            }
        },

        reactivar_almacen(_nombre_almacen, id_almacen)
        {
            const almacenIndex = this.impuestos_aplicados.findIndex(i => i.ALMACEN === _nombre_almacen && i.ID_ALMACEN === id_almacen);
            if(almacenIndex !== -1)
            {
                const almacenSeleccionado = this.impuestos_aplicados[almacenIndex];
                almacenSeleccionado.OPERACION =  almacenSeleccionado.ID_IMPUESTO ? 'ACTUALIZAR' : 'INSERTAR';
                almacenSeleccionado.ARCHIVADO = '0';

                if(!this.almacenes_impuestos_select.includes(_nombre_almacen))
                {
                    this.almacenes_impuestos_select.push(_nombre_almacen);
                }
            }
        },

        actualizar_impuesto(_almacen_index, _impuesto_index)
        {
            const impuesto = this.impuestos_aplicados[_almacen_index].IMPUESTOS[_impuesto_index];
            Vue.set(this.impuestos_aplicados[_almacen_index].IMPUESTOS, _impuesto_index, {
                ...impuesto,
                SELECTED: !impuesto.SELECTED,
                TASA_CUOTA_SELECTED: impuesto.SELECTED ? null : impuesto.TASA_CUOTA_SELECTED,
                TIPO_FACTOR: impuesto.SELECTED ? null : impuesto.TIPO_FACTOR,
                ARCHIVADO: impuesto.SELECTED ? '1' : '0',
                OPERACION: impuesto.ID_IMPUESTO && !impuesto.SELECTED ? 'ACTUALIZAR' : !impuesto.ID_IMPUESTO && !impuesto.SELECTED ? 'INSERTAR' : 'ELIMINAR'
            });
            this.actualizar_id_por_tasa(_almacen_index, _impuesto_index);
        },

        obtener_id_por_tasa(_tasa_seleccionada, _tasas_cuotas)
        {
            const tasa_encontrada = _tasas_cuotas.find(tasa => tasa.VALOR_MAXIMO === _tasa_seleccionada);
            return tasa_encontrada ? tasa_encontrada.CLAVE : null;
        },

        actualizar_tipo_factor(_almacen_index, _impuesto_index)
        {
            const impuesto = this.impuestos_aplicados[_almacen_index].IMPUESTOS[_impuesto_index];
            if(impuesto.TIPO_FACTOR == 'Exento')
            {
                impuesto.TASA_CUOTA_SELECTED = "0.000000";
            }
            else if(impuesto.TIPO_FACTOR == 'Tasa')
            {
                impuesto.TASA_CUOTA_SELECTED = null;
            }
            Vue.set(this.impuestos_aplicados[_almacen_index].IMPUESTOS, _impuesto_index, impuesto);

            this.actualizar_id_por_tasa(_almacen_index, _impuesto_index);
        },

        actualizar_id_por_tasa(_almacen_index, _impuesto_index)
        {
            const impuesto = this.impuestos_aplicados[_almacen_index].IMPUESTOS[_impuesto_index];


            if(impuesto.TASA_CUOTA_SELECTED)
            {
                impuesto.ID = this.obtener_id_por_tasa(impuesto.TASA_CUOTA_SELECTED, impuesto.TASAS_CUOTAS);
                impuesto.OPERACION = impuesto.ID_IMPUESTO ? 'ACTUALIZAR' : 'INSERTAR';
            }
            else if(impuesto.TASA_CUOTA_SELECTED === null)
            {
                impuesto.ID = null;
                impuesto.OPERACION = 'ELIMINAR';
            }
            Vue.set(this.impuestos_aplicados[_almacen_index].IMPUESTOS, _impuesto_index, impuesto);
        },

        show_impuestos: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/get_impuestos/`);
            if(response.data.response == "success")
            {
                this.tipos_impuestos = response.data.data;
            }
            else
            {
                this.tipos_impuestos = [];
            }
        },

        get_all_categorias: async function()
        {
            let th = this;
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/all_categorias/`);
            th.todas_categorias = response.data.data;
        },

        get_all_proveedores: async function()
        {
            let th = this;
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/compras/all_proveedores/`);
            th.todos_proveedores = response.data.data;
        },

        get_all_caracteristicas_faltantes: async function()
        {
            let th = this;
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/caracteristicas/faltantes/?id_producto=${appLeftColumn.id_producto}`);
            th.carecteristicas_faltantes = response.data.data;
        },

        get_all_objeto_impuesto: async function()
        {
            let th = this;
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/objeto_impuesto/`);
            th.todos_objeto_impuesto = response.data.data;
        },

        get_all_unidad_producto: async function()
        {
            let th = this;
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/unidad_producto/`);
            th.todos_unidad_producto = response.data.data;
        },

        get_all_producto_servicio: async function()
        {
            if(this.busqueda_producto_servicio.trim().length >= 4)
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/producto_servicio/?busqueda=${this.busqueda_producto_servicio}`);
                this.todos_producto_servicio = response.data.data;
                this.menu_abierto = true;
            }
            else
            {
                this.todos_producto_servicio = [];
                this.menu_abierto = false;
            }
        },

        get_all_tipo_factor: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/get_tipo_factor/');
            this.todos_tipo_factor = response.data.data;
        },

        producto_fue_seleccionado: function()
        {
            if(!this.id_producto_servicio)
            {
                this.busqueda_producto_servicio = null;
            }
        },

        obtener_almacenes: async function ()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/all_almacenes/`);
            this.todos_almacenes = response.data.data;
        },

        seleccionar_producto_servicio: function (producto)
        {
            this.id_producto_servicio = producto.CLAVE;
            this.busqueda_producto_servicio = producto.DESCRIPCION;
            this.menu_abierto = false;
        },

        get_permiso_facturacion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/facturacion/permisos_facturacion/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_FACTURACION = response.data.data.CNT_GRL_PERMISO_FACTURACION?? false;
            }
            else
            {
                this.CNT_GRL_PERMISO_FACTURACION = false;
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },

        reiniciar_datos: async function ()
        {
            await appLeftColumn.get_data_producto();
            await this.obtener_almacenes();
            await appModalProducto.show_impuestos();
            this.select_todos_almacenes = false;
            appModalProducto.nombre_producto = appLeftColumn.producto.NOMBRE_PRODUCTO;
            appModalProducto.precio_referencia = appLeftColumn.producto.PRECIO_REFERENCIA;
            appModalProducto.costo_referencia = appLeftColumn.producto.COSTO_REFERENCIA;
            appModalProducto.sku = appLeftColumn.producto.SKU;
            appModalProducto.descripcion = appLeftColumn.producto.DESCRIPCION;
            appModalProducto.proveedor = appLeftColumn.producto.ID_PROVEEDOR;
            appModalProducto.categoria = appLeftColumn.producto.ID_CATEGORIA;
            appModalProducto.id_producto_servicio = appLeftColumn.producto.CLAVE_PRODUCTO_SERVICIO;
            appModalProducto.busqueda_producto_servicio = appLeftColumn.producto.CLAVE_PRODUCTO_SERVICIO ? appLeftColumn.producto.DESCRIPCION_PRODUCTO_SERVICIO : null;
            appModalProducto.unidad_medida = appLeftColumn.producto.CLAVE_UNIDAD_PRODUCTO;
            appModalProducto.objeto_impuesto = appLeftColumn.producto.CLAVE_OBJETO_IMPUESTO;
            appModalProducto.todas_carecteristicas = JSON.parse(JSON.stringify(appLeftColumn.caracteristicas));
            appModalProducto.imagen = appLeftColumn.producto.IMAGEN;
            $("#general_inicio").click();
        
        },

        validar_datos_impuestos: async function() {
            let almacenes_seleccionados = this.impuestos_aplicados.filter(almacen => almacen.ARCHIVADO === "0");
            if(almacenes_seleccionados.length === 0) 
            {
                return { impuestos_seleccionados: false, message: 'Debes seleccionar un almacén para poder actualizar.' };
            } 
            else 
            {
                let impuestos_seleccionados = true;
                let mensaje = '';
        
                for(let almacen of almacenes_seleccionados) 
                {
                    for(let impuesto of almacen.IMPUESTOS) 
                    {
                        if (!impuesto.SELECTED)
                        {
                            impuestos_seleccionados = false;
                            mensaje = "Debes seleccionar al menos un impuesto en el almacén " + almacen.ALMACEN + " para poder actualizar.";
                            break;
                        }
                        else if (impuesto.TIPO_FACTOR === null)
                        {
                            impuestos_seleccionados = false;
                            mensaje = "Debes seleccionar en el almacén " + almacen.ALMACEN + " un tipo de factor en el impuesto " + impuesto.IMPUESTO;
                            break;
                        }
                        else if (impuesto.TASA_CUOTA_SELECTED === null)
                        {
                            impuestos_seleccionados = false;
                            mensaje = "Debes seleccionar en el almacén " + almacen.ALMACEN + " una tasa o cuota en el impuesto " + impuesto.IMPUESTO;
                            break;
                        }
                    }
                    if(!impuestos_seleccionados) 
                    {
                        break;
                    }
                }
                return { impuestos_seleccionados, message: mensaje };
            }
        },

        ruta_a_imagen(nombre_imagen)
        {
            return `${GLOBAL_REPOSERVER}/kubotix/inventario-productos/${nombre_imagen}`;
        },

        subir_imagen: function(imagen_)
        {
            let formData = new FormData();
            if(document.querySelector(`[name="${imagen_}"]`).files.length === 0)
            {
                return;
            }

            //Conversión tipo imagenes a webp
            let imagen = document.querySelector(`[name="${imagen_}"]`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let newName = arrname.join('.');
            imagen[0].name == newName;

            var newFile = new File([imagen[0]], newName, {type: "image/webp", lastModified: imagen[0].lastModified});
            if(imagen.length > 0)
            {
                formData.append('myFile', newFile);
            }

            return axios.post(GLOBAL_APISERVER + `/private/kubotix/inventario/upload_by_name/`, formData,{
                headers:
                {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response)
            {
                if(response.data.response === "ok")
                {
                    return response.data.filename;
                }
                else
                {
                    return response.data;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },

        editar: async function()
        {
            if(document.querySelector(`[name="input_imagen_producto"]`).files.length !== 0)
            {
                // Subimos una imagen solamente si el usuario seleccionó una nueva imagen
                this.imagen = await this.subir_imagen("input_imagen_producto");
            }

            let send_data = {
                ID: appLeftColumn.id_producto,
                SKU: this.sku,
                ID_CATEGORIA: this.categoria,
                ID_PROVEEDOR: this.proveedor,
                NOMBRE_PRODUCTO: this.nombre_producto,
                DESCRIPCION: this.descripcion,
                PRECIO_REFERENCIA: this.precio_referencia,
                COSTO_REFERENCIA: this.costo_referencia,
                ID_PRODUCTO_SERVICIO: this.id_producto_servicio,
                ID_UNIDAD_MEDIDA: this.unidad_medida,
                ID_OBJETO_IMPUESTO: this.objeto_impuesto,
                IMPUESTOS_SELECCIONADOS: this.impuestos_aplicados,
                
            };
            if(this.imagen)
            {
                send_data.IMAGEN = this.imagen;
            }

            const resultado = await this.validar_datos_impuestos();            

            if(this.objeto_impuesto == "02")
            {
                if(!resultado.impuestos_seleccionados) 
                {
                    global_crear_swalfire_sin_accion("Verifica los impuestos",resultado.message, "warning", "Aceptar");
    
                    return;
                }
            }
            
            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/actualizar/', send_data);
            
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
            
            if(response.data.response === "success")
            {
                $("#vue-modal-editar-producto").modal('hide');
                this.select_todos_almacenes = false;
                await appLeftColumn.get_todos_los_datos_producto();
                $("#detalle_general-tab").click();
            }

            axios.post(`${GLOBAL_APISERVER}/private/kubotix/inventario/producto/caracteristica/?id_producto=${appLeftColumn.id_producto}`, this.todas_carecteristicas
                ).then(function(response) {
                    if(response.data.response === "error")
                    {
                        Swal.fire({
                            title: response.data.message,
                            text:  response.data.error,
                            icon: response.data.response,
                            comfirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                }
            );
        },
    },
});