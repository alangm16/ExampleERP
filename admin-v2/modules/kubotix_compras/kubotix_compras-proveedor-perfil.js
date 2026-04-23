axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('checkEmpty', function (value) {
    if (!value) {
        return "-";
    }
    return value;
});

Vue.directive('select2-app-productos-cliente', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        appProductosCliente.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appProductosCliente.$forceUpdate();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

Vue.directive('select2-appmodal', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        appModalProveedor.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appModalProveedor.$forceUpdate();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

var appLeftColumn = new Vue({
    el: '#vue-left-column',
    data: {
        id_proveedor: 0,
        proveedor: [],
        estados: [],
    },

    mounted: async function(){
        this.id_proveedor = parseInt(global_id_proveedor);
        await this.get_data_proveedor();
        await this.get_all_estados();
        appModalReporteDistribucion.proveedor= await this.proveedor;
        await appModalReporteDistribucion.obtenr_informe_reporte();
        appProductosCliente.check_distribucion = await appModalReporteDistribucion.check;
    },
    methods: {
        get_data_proveedor: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor_by_id/?id=' + this.id_proveedor);
            this.proveedor = response.data.data;
        },

        get_all_estados: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_estados_mexico/');
            this.estados = response.data.data;
            appModalProveedor.estados = this.estados;
        },

        show_modal_editar: function () {
            appModalProveedor.proveedor = this.proveedor;
            appModalProveedor.estado = this.proveedor.ENTIDAD_FEDERATIVA;
            $("#vue-modal-editar-proveedor").modal('show');

            $('#vue-modal-editar-proveedor').on('shown.bs.modal', function () {
                $('#estado').val(appModalProveedor.estado).trigger('change');
                $('#vue-modal-editar-proveedor').off('shown.bs.modal');
            });
        },
    },
});

var appAnalisis = new Vue({
    el: '#view_tab_analisis',
    data: {
        id_proveedor: '',
        lista_anios: Array((new Date().getFullYear()) - 2022).fill().map((_, i) => 2023 + i),
        anio_seleccionado: parseInt(new Date().getFullYear()),
        chart_ventas_tiempo: null,
    },
    mounted: async function(){
        this.id_proveedor = parseInt(global_id_proveedor);

        this.grafica_ventas_tiempo();
        this.grafica_clientes_mas_compras();
        this.grafica_productos_mas_ventas();
    },
    methods: {
        grafica_ventas_tiempo: async function ()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Obteniendo datos");

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/ventas_unidad_x_mes/?id_proveedor=${this.id_proveedor}&anio=${this.anio_seleccionado}`);
            let ventas_productos = response.data.data;

            if(!this.chart_ventas_tiempo)
            {
                const apexChart = "#grafica_ventas_tiempo";
                var options = {
                    series: [{
                        data: ventas_productos.CANTIDAD_PRODUCTOS_MES,
                        name: ""
                    }],
                    chart: {
                        height: 350,
                        type: 'line',
                        zoom: {
                            enabled: false
                        },
                        toolbar: {
                            show: true
                        }
                    },
                    dataLabels: { 	
                        enabled: true
                    },
                    stroke: {
                        curve: 'straight'
                    },
                    /*title: {
                        text: "Colocación unidad por mes"
                    },*/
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
                                var total = ventas_productos.TOTAL_PRODUCTOS_MES[dataPointIndex];
                                return 'Unidades: ' + _value + '<br> Recaudación estimada: $' + total;
                            }
                        }
                    },
                    legend: {
                        show: false
                    }
                };
        
                this.chart_ventas_tiempo = new ApexCharts(document.querySelector(apexChart), options);
                this.chart_ventas_tiempo.render();
            }
            else
            {
                this.chart_ventas_tiempo.updateSeries([
                                            {
                                                data: ventas_productos.CANTIDAD_PRODUCTOS_MES
                                            }
                ]);
            }
            
            desbloquear_elemento('body');
        },

        grafica_clientes_mas_compras: async function ()
        {

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/clientes_mas_compras/?id_proveedor=${this.id_proveedor}`);
            let clientes_mas_compras = response.data.data;

            const apexChart = "#grafica_clientes_mas_compras";
            var options = {
                series: [{
                    data: clientes_mas_compras.TOTALES_PRODUCTOS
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
                text: 'Clientes qué han comprado más productos del proveedor'
              },
              xaxis: {
                categories: clientes_mas_compras.NOMBRES_CLIENTES,
              },
              tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Unidades: ' + _value;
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

        grafica_productos_mas_ventas: async function () {

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/productos_mas_vendidos/?id_proveedor=${this.id_proveedor}`);
            let productos_mas_comprados = response.data.data;

            const apexChart = "#grafica_productos_mas_ventas";
            var options = {
                series: [{
                data: productos_mas_comprados.CANTIDAD_PRODUCTOS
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
                text: 'Productos más vendidos'
              },
              xaxis: {
                categories: productos_mas_comprados.NOMBRES_PRODUCTOS,
              },
              tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Producto: ' + productos_mas_comprados.SKU_PRODUCTOS [dataPointIndex] +'<br>Unidades: ' + _value ;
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

var appExistencias = new Vue({
    el: '#view_tab_existencias',
    data: {
        id_proveedor: 0,
        productos: [],

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },

    mounted: async function(){
        this.id_proveedor = parseInt(global_id_proveedor);

        await this.get_total_productos();
        await this.filtrar_productos();
    },
    methods: {
        ruta_a_imagen(nombre_imagen) {
            return GLOBAL_REPOSERVER + "/kubotix/inventario-productos/" + nombre_imagen;
        },

        get_total_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor/get_productos/?id_proveedor=' + this.id_proveedor);
            this.total_de_registros = parseInt(response.data.NUM_PRODUCTOS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/get_productos/?id_proveedor=${this.id_proveedor}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        ir_inicio_productos: async function () {
            this.pagina_actual = 1;
            this.get_total_productos();
        },

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            await this.filtrar_productos();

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
        id_proveedor: 0,
        productos: [],
        movimientos: [],

        total_de_registros: 0,
        total_productos: 0,
        total_devoluciones: [],
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },

    mounted: async function(){
        this.id_proveedor = parseInt(global_id_proveedor);

        // await this.get_total_productos();
        // await this.filtrar_productos();
        await this.get_movimientos_productos();
        await this.filtrar_movimientos();        
    },
    methods: {
        ruta_a_imagen(nombre_imagen) {
            return GLOBAL_REPOSERVER + "/kubotix/inventario-productos/" + nombre_imagen;
        },

        get_movimientos_productos: async function (){
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/get_movimientos_productos/?id_proveedor=${this.id_proveedor}`);
            this.movimientos = response.data.data;            
            this.total_de_registros = parseInt(response.data.NUM_PRODUCTOS);
            this.total_productos = parseInt(response.data.NUM_PRODUCTOS);
            this.total_devoluciones = response.data.TOTALES_DEVOLUCIONES;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_productos / this.registros_elegidos) : 1;
        },

        filtrar_movimientos: async function (){
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/get_movimientos_productos/?id_proveedor=${this.id_proveedor}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.movimientos = response.data.data;                        
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_productos / this.registros_elegidos) : 1;
            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        ir_inicio_productos: async function () {
            this.pagina_actual = 1;
            this.get_movimientos_productos();
        },

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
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

var appCuentas = new Vue({
    el: '#view_tab_cxp',
    data: {
        id_proveedor: 0,
        cuentas: [],

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },

    mounted: async function(){
        this.id_proveedor = parseInt(global_id_proveedor);
        await this.get_total_cuentas();
        await this.filtrar_cuentas();
    },
    methods: {
        get_total_cuentas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/cuentas_x_pagar/?id_proveedor=${this.id_proveedor}`);
            this.total_de_registros = parseInt(response.data.NUM_CUENTAS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_cuentas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/cuentas_x_pagar/?id_proveedor=${this.id_proveedor}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.cuentas = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        ir_inicio_cuentas: async function () {
            this.pagina_actual = 1;
            this.get_total_cuentas();
        },

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_cuentas();
            await this.filtrar_cuentas();

            desbloquear_elemento('body');
        },

        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_cuentas();

            desbloquear_elemento('body');
        },
    },
});

var appContactos = new Vue({
    el: '#view_tab_contactos',
    data: {
        id_proveedor: 0,

        contactos: [],
        busqueda: "",

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },

    mounted: async function(){
        this.id_proveedor = parseInt(global_id_proveedor);

        await this.get_total_contactos(null);
        await this.get_all_contactos();
    },
    methods: {
        buscar_contactos: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_contactos();
            this.get_total_contactos(this.busqueda);
            this.filtrar_contactos();

            desbloquear_elemento('body');
        },

        show_modal_insertar_contactos: function () {
            appModalContactos.limpiar_campos();
            appModalContactos.operacion = "insertar";
            appModalContactos.id_contacto = 0;

            $("#modal-titulo").html('Agregar contacto');
            $("#vue-modal-insertar-editar-contactos").modal('show');
        },

        get_data_proveedor: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor_by_id/?id=' + this.id_proveedor);
            this.proveedor = response.data.data;
        },

        get_total_contactos: async function (_busqueda) {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/contactos/?busqueda=' + _busqueda + '&id_proveedor=' + this.id_proveedor);
            this.total_de_registros = parseInt(response.data.NUM_CONTACTOS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        get_all_contactos: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/contactos/?id_proveedor=' + this.id_proveedor);
            this.contactos = response.data.data;
        },

        filtrar_contactos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/contactos/?id_proveedor=${this.id_proveedor}&busqueda=${this.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.contactos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        ir_inicio_contactos: async function () {
            this.pagina_actual = 1;
            this.get_total_contactos(this.busqueda);
        },

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_contactos();
            await this.filtrar_contactos();

            desbloquear_elemento('body');
        },

        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_contactos();

            desbloquear_elemento('body');
        },


        show_modal_editar: function(_id, _nombre_contacto, _puesto_contacto, _email_contacto, _telefono_contacto)
        {
            appModalContactos.set_datos_actualizar(_id, _nombre_contacto, _puesto_contacto, _email_contacto, _telefono_contacto);
            appModalContactos.operacion = "editar";

            $("#modal-titulo").html('Actualizar contacto');
            $("#vue-modal-insertar-editar-contactos").modal('show');
        },

        eliminar_contacto: async function(_id, _nombre_contacto)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar el contacto?",
                html: "Esta acción no se puede deshacer y el contacto: <strong>" + _nombre_contacto +"</strong> no podrá ser recuperado",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(async function(result)
            {
                if (result.value)
                {
                    let data = {
                        ID: _id
                    };

                    KTApp.block('body', {
                        overlayColor: '#000000',
                        opacity: 0.5,
                        state: 'primary',
                        message: 'Procesando',
                    });

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/compras/contacto/?ID='+_id);
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
        
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                    th.get_total_contactos();
                    th.filtrar_contactos();
                    this.busqueda = "";
                    KTApp.unblock('body');          
                }
            });
        },
        
    },
});

var appVentas = new Vue({
    el: '#view_tab_ventas',
    data: {
        id_proveedor: 0,

        ventas: [],
        busqueda: "",
        fecha_inicial: "",
        fecha_final: "",

        unidades_totales: 0,
        monto_total: 0,

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },

    mounted: async function(){
        this.id_proveedor = parseInt(global_id_proveedor);

        await this.get_total_ventas();
        await this.filtrar_ventas();
    },
    methods: {
        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_ventas();
            this.get_total_ventas();
            this.filtrar_ventas();

            desbloquear_elemento('body');
        },

        get_total_ventas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor/ventas/?busqueda=' + this.busqueda + '&id_proveedor=' + this.id_proveedor + '&fecha_inicial=' + this.fecha_inicial + '&fecha_final=' + this.fecha_final);
            this.total_de_registros = parseInt(response.data.NUM_VENTAS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            this.unidades_totales = parseFloat(response.data.UNIDADES);
            this.monto_total = parseFloat(response.data.TOTAL);
        },

        filtrar_ventas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/ventas/?id_proveedor=${this.id_proveedor}&busqueda=${this.busqueda}&fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.ventas = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        ir_inicio_ventas: async function () {
            this.pagina_actual = 1;
            this.get_total_ventas(this.busqueda);
        },

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_ventas();
            await this.filtrar_ventas();

            desbloquear_elemento('body');
        },

        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_ventas();

            desbloquear_elemento('body');
        },
        
    },
});

var appProductosCliente = new Vue({
    el: '#view_tab_productos_x_cliente',
    data: {
        id_proveedor: 0,

        productos: [],
        check_distribucion: false,

        busqueda: "",

        lista_clientes: [],
        cliente_elegido: null,

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,

        producto_excel: []
    },

    mounted: async function(){
        this.id_proveedor = parseInt(global_id_proveedor);

        await this.get_total_productos();
        await this.filtrar_productos();
        await this.get_all_clientes();
    },
    methods: {
        get_all_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_clientes/');
            this.lista_clientes = response.data.data;
        },

        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            this.filtrar_productos();

            desbloquear_elemento('body');
        },

        get_total_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor/productos_x_cliente/?busqueda=' + this.busqueda + '&id_proveedor=' + this.id_proveedor + '&id_cliente=' + this.cliente_elegido);
            this.total_de_registros = parseInt(response.data.NUM_RESULTADOS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/productos_x_cliente/?id_proveedor=${this.id_proveedor}&busqueda=${this.busqueda}&id_cliente=${this.cliente_elegido}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        ir_inicio_productos: async function () {
            this.pagina_actual = 1;
            this.get_total_productos();
        },

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            await this.filtrar_productos();

            desbloquear_elemento('body');
        },

        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_productos();

            desbloquear_elemento('body');
        },
        generar_excel: async function()
        {
            let th = this;
            toastr.success("En breve se descargará el excel de la colocación con tu proveedor");

            bloquear_elemento('body', '#000000', 0.2, null, null);
        
            await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/proveedor/productos_x_cliente/excel/?id_proveedor=${this.id_proveedor}`
                        ).then(async function (response)
                            {
                                if(response.data.response == "success")
                                {
                                    th.producto_excel = response.data.data;
                                    console.log(response);
                                    console.log(th.producto_excel);
                                    th.$nextTick(async function () {
                                       let table = document.getElementById("tabla-productos-excel");
                                        const fechaActual = new Date();
                                        const dia = fechaActual.getDate().toString().padStart(2, '0');
                                        const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
                                        const anio = fechaActual.getFullYear().toString().slice(-2);
                                        nombreArchivo = `Colocación de productos por cliente ${appLeftColumn.proveedor.NOMBRE} al ${dia}-${mes}-${anio}`;
                                        await TableToExcel.convert(table, {
                                            
                                            name: nombreArchivo + ".xlsx",
                                            sheet: {
                                                name: 'Inventario'
                                            }
                                        });
                                    });
                                }
                                else
                                {
                                    Swal.fire({
                                        title: response.data.title,
                                        html: response.data.message,
                                        icon: response.data.response,
                                        comfirmButtonText: "OK"
                                    })
                                }
                            }
                        ).catch(function (error)
                        {
                            Swal.fire({
                                title: "Error de proceso",
                                html: "No se pudo procesar la descarga del excel, intenta más tarde, recarga la página y/o contacta a soporte para atender este caso mostrando una captura del error: <b>" + error + "</b>",
                                icon: "error",
                                comfirmButtonText: "aceptar"
                            })
                        });

            desbloquear_elemento('body');
        },
        abrir_modal_reporte: async function()
        {
            await appModalReporteDistribucion.get_info_reporte();
        },
        descargar_archivo: async function(){
             appModalReporteDistribucion.get_info_reporte();
             
        },
       
        
    },
});

var appModalContactos = new Vue({
    el: '#vue-modal-insertar-editar-contactos',
    data: {
        nombre_contacto: "",
        telefono_contacto: "",
        email_contacto: "",
        puesto_contacto: "",
        operacion: "",
        id_contacto: 0,
    },
    mounted: async function () {
        
    },
    methods: {
        limpiar_campos: function () {
            this.nombre_contacto = "";
            this.telefono_contacto = "";
            this.email_contacto = "";
            this.puesto_contacto = "";
        },
        validar: function()
        {
            let mensaje = null;
            if(this.nombre_contacto == null || this.nombre_contacto.trim() === '')
                return toastr.warning("Debe capturar el nombre del contacto");
            if(this.email_contacto == null || this.email_contacto.trim() === '')
                return toastr.warning("Debe capturar el email del contacto");
            if(this.puesto_contacto == null || this.puesto_contacto.trim() === '')
                return toastr.warning("Debe capturar el puesto del contacto");
            if(this.telefono_contacto == null || this.telefono_contacto.trim() === '')
                return toastr.warning("Debe capturar el teléfono del contacto");
            if(mensaje)
                return toastr.warning(mensaje);
        }
        ,set_datos_actualizar : async function(_id, _nombre_contacto, _puesto_contacto, _email_contacto, _telefono_contacto)
        {
            this.id_contacto = _id;
            this.nombre_contacto = _nombre_contacto;
            this.telefono_contacto = _telefono_contacto;
            this.email_contacto = _email_contacto;
            this.puesto_contacto = _puesto_contacto;
            this.operacion = 'editar';
        },
        guardar_contacto: async function(){
            var th = this;
            if(this.validar())
                return;
                bloquear_elemento('body', '#000000', 0.7, null, null);
                bloquear_elemento($("#vue-modal-insertar-editar-contactos"), '#000000', 0.5, 'primary', 'Procesando');

                try
                {
                    const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/compras/contacto/');
                    let data =  {
                                    ID: this.id_contacto,
                                    ID_PROVEEDOR: appContactos.id_proveedor,
                                    NOMBRE: this.nombre_contacto,
                                    TELEFONO: this.telefono_contacto,
                                    EMAIL: this.email_contacto,
                                    PUESTO: this.puesto_contacto,
                    };
                    
                    let response = null;

                    if(this.operacion == 'insertar')
                        response = await axios.post(request_url, data);
                    else
                        if(this.operacion == 'editar')
                            response = await axios.put(request_url, data);
                        else
                            return toastr.error("Operación desconocida");
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });

                    if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
                    {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                }
                catch (error)
                {
                    Swal.fire({
                        title: "¡Error inesperado!",
                        html: error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                        icon: "error",
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                }
                $('#vue-modal-insertar-editar-contactos').modal('hide')
                await appContactos.filtrar_contactos();
                
                desbloquear_elemento($("#vue-modal-insertar-editar-contactos"));
                desbloquear_elemento('body');
        },
        
    }
});

var appModalProveedor = new Vue({
    el: '#vue-modal-editar-proveedor',
    data: {
        proveedor: {},
        estado: "",
        estados: [],
    },
    mounted: async function () {
    },
    methods: {
        editar_proveedor: async function(){
            try{
                if(this.estado && this.estado.trim() !== '')
                {
                    this.proveedor.ESTADO = this.estado;
                }
                else
                {
                    delete this.proveedor.ESTADO;
                }
                let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor/', this.proveedor);
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Registro actualizado",
                    icon: "success",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'aceptar'
                });

                if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
                {
                    setTimeout(() => {
                        Swal.close();
                    }, 1500);

                    await appLeftColumn.get_data_proveedor();
                }
            }
            catch(error){
                Swal.fire({
                    title: "¡Error inesperado!",
                    html: error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            }
            $('#vue-modal-editar-proveedor').modal('hide')
        },
        actualizar_proveedor: async function(){
         appLeftColumn.get_data_proveedor();
        },

        comprobar_descuento_keydown(event) {
            const permitidos = ['ArrowLeft','ArrowRight','Backspace','Tab','Delete','Home','End'];
            const key = event.key;

            // permitir navegación / borrar
            if (permitidos.includes(key)) return;

            // permitir combinaciones Ctrl/Meta comunes (Ctrl+A, C, V, X)
            if (event.ctrlKey || event.metaKey) {
            if (!['a','c','v','x'].includes(key.toLowerCase())) {
                event.preventDefault();
            }
            return;
            }

            // permitir dígitos y punto
            if (/^\d$/.test(key) || key === '.') return;

            event.preventDefault();
        },

        // normaliza en cada input: limpia caracteres, limita decimales, y clampa a [0,100]
        normalizar_descuento(event) {
            let raw = event.target.value || '';

            // normalizar coma a punto y eliminar chars no numéricos salvo el punto
            raw = raw.replace(',', '.').replace(/[^0-9.]/g, '');

            // conservar sólo el primer punto si el usuario escribió varios
            const firstDot = raw.indexOf('.');
            if (firstDot !== -1) {
            raw = raw.slice(0, firstDot + 1) + raw.slice(firstDot + 1).replace(/\./g, '');
            }

            // limitar decimales a 2 si hay punto
            if (raw.includes('.')) {
            const partes = raw.split('.');
            partes[1] = partes[1].slice(0, 2);
            raw = partes[0] + '.' + partes[1];
            }

            // evitar valores vacíos extraños
            if (raw === '' || raw === '.') {
            this.proveedor.DESCUENTO_BASE = raw;
            return;
            }

            // parsear y clamar
            let num = parseFloat(raw);
            if (isNaN(num)) {
            this.proveedor.DESCUENTO_BASE = '';
            return;
            }
            if (num < 0) num = 0;
            if (num > 100) {
            // forzamos 100 si el usuario entra >100
            this.proveedor.DESCUENTO_BASE = '100';
            return;
            }

            // mantener la forma que el usuario está escribiendo (p. ej "12." o "12.3")
            // si raw termina con punto lo dejamos así; si tiene decimales los dejamos hasta 2
            if (raw.endsWith('.')) {
            this.proveedor.DESCUENTO_BASE = String(Math.trunc(num)) + '.';
            } else {
            // evita "001" -> dejamos sin ceros a la izquierda
            // si hay parte decimal mostramos tal cual (ya limitada a 2)
            if (raw.includes('.')) {
                const partes = raw.split('.');
                // eliminar ceros a la izquierda del entero (pero dejar "0" si es 0)
                partes[0] = String(parseInt(partes[0], 10));
                if (partes[0] === 'NaN') partes[0] = '0';
                this.proveedor.DESCUENTO_BASE = partes[0] + '.' + partes[1];
            } else {
                this.proveedor.DESCUENTO_BASE = String(Math.trunc(num));
            }
            }
        },

        // manejar pegado: simulamos el resultado y validamos
        handlePasteDescuento(event) {
            event.preventDefault();
            const paste = (event.clipboardData || window.clipboardData).getData('text') || '';
            const pasteClean = paste.replace(',', '.').replace(/[^0-9.]/g, '');
            const el = event.target;
            const value = el.value || '';
            const start = el.selectionStart || 0;
            const end = el.selectionEnd || 0;

            let result = value.substring(0, start) + pasteClean + value.substring(end);

            // normalizar resultado (igual que arriba)
            result = result.replace(',', '.').replace(/[^0-9.]/g, '');
            const firstDot = result.indexOf('.');
            if (firstDot !== -1) {
            result = result.slice(0, firstDot + 1) + result.slice(firstDot + 1).replace(/\./g, '');
            }
            if (result.includes('.')) {
            const partes = result.split('.');
            partes[1] = partes[1].slice(0, 2);
            result = partes[0] + '.' + partes[1];
            }
            if (result === '' || result === '.') {
            this.proveedor.DESCUENTO_BASE = result;
            return;
            }
            let num = parseFloat(result);
            if (isNaN(num)) {
            this.proveedor.DESCUENTO_BASE = '';
            return;
            }
            if (num > 100) num = 100;
            if (num < 0) num = 0;

            // si el resultado tiene decimales, respetarlos hasta 2
            if (result.includes('.')) {
            const p = result.split('.');
            this.proveedor.DESCUENTO_BASE = String(parseInt(p[0], 10) || 0) + '.' + p[1];
            } else {
            this.proveedor.DESCUENTO_BASE = String(Math.trunc(num));
            }
        },

        // en blur formateamos y dejamos máximo 2 decimales (sin ceros sobrantes)
        validar_descuento_blur(event) {
            let val = String(this.proveedor.DESCUENTO_BASE || '').replace(',', '.');

            if (val === '' || val === '.') {
            this.proveedor.DESCUENTO_BASE = '';
            return;
            }

            // parsear
            let n = parseFloat(val);
            if (isNaN(n) || n < 0) {
            this.proveedor.DESCUENTO_BASE = '';
            return;
            }
            if (n > 100) n = 100;

            // quitar ceros innecesarios, pero mantener hasta 2 decimales si existen
            if (Number.isInteger(n)) {
            this.proveedor.DESCUENTO_BASE = String(Math.trunc(n));
            } else {
            // toFixed(2) y luego parseFloat para quitar ceros sobrantes
            this.proveedor.DESCUENTO_BASE = String(parseFloat(n.toFixed(2)));
            }
        },

        comprobar_dias: function (event) {
            const permitidos = ['ArrowLeft', 'ArrowRight', 'Backspace', 'Tab', 'Delete', 'Home', 'End'];
            const key = event.key;
            const valor = event.target.value;
            const selectionStart = event.target.selectionStart;

            // Permitir teclas especiales
            if (permitidos.includes(key)) return;

            // Permitir Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            if (event.ctrlKey || event.metaKey) return;

            // Permitir solo dígitos 0-9
            if (!/^\d$/.test(key)) {
                event.preventDefault();
                return;
            }

            // Permitir 0 si el campo está vacío
            if (valor === '' && key === '0') {
                return;
            }

            // No permitir 0 al inicio si ya hay texto y el primer carácter no es 0
            if (selectionStart === 0 && valor.length > 0 && key === '0' && valor[0] !== '0') {
                event.preventDefault();
                return;
            }
        },

        validar_dias_blur: function(event) {
            let valor = parseInt(event.target.value);
            if (isNaN(valor) || valor < 0) {
                this.proveedor.DIAS_CONSIGNACION = '';
            }
        },
    }
});


var appModalReporteDistribucion = new Vue({
    el: "#vue-modal-imprimir-reporte-distribucion", 
    data: {
        reporte: "",
        proveedor: {},
        reporte_x_cliente: [],
        check: false,
        info_reporte : {},
        name_intancia: "",
        
        producto_excel: []
        
    },
    mounted: function () {
        
    },
    methods: {
        get_info_reporte: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/compras/reportes_proveedor_distribucion/all_variables/');
            
            if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
            {
                this.info_reporte = await response.data.data;
                await this.mostrar_reporte();
            }
            else
            {
                //mostrar el sweet alert del error 
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    buttonsStyling: false,
                    confirmButtonText: "Ok, entendido!",
                    customClass: {
                        confirmButton: "btn font-weight-bold btn-light-primary"
                    }
                });
                return;
            }
        },

       

        obtenr_informe_reporte: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor/productos_x_cliente/reporte/?id_proveedor=' + this.proveedor.ID);
            this.reporte_x_cliente = response.data.data;
            this.name_intancia = response.data.INFO_INSTANCIA;
            if(this.reporte_x_cliente.length == 0)
            {
                this.check = false;
            }
            else
            {
                this.check = true;
            }
        },
          mostrar_reporte: async function () 
          {
            let th = this;

            let reporte =  `
            <style>
                ${this.get_estilo_remision()}
            </style>
            <div class="reporte">
                <div class="contenedor">
                    <div class="encab_orden">
                        <div class="encab_orden_colum">
                            <div class="encab_orden_contenido1">
                                <h2 class="encab_orden_titulo">Reporte de distribución y cobro de productos </h2>
                            </div>
                            </div>
                        <div class="encab_orden_colum">
                            <div class="encab_orden_contenido2">
                                <h2 class="encab_orden_empresa">
                                    ${this.name_intancia}
                                </h2>
                            </div>
                        </div>
                    </div>
                    <h3 class="title_proverdor">PROVEEDOR</h3>
                    <table class="tbl_proveedor">
                        <tr>
                            <td>Editorial:</td>
                            <td >${this.proveedor.NOMBRE ? this.proveedor.NOMBRE : "-"}</td>
                            <td >Dirección:</td>
                            <td >${this.proveedor.DIRECCION ? this.proveedor.DIRECCION : "-"}</td>
                        </tr>
                        <tr>
                            <td >Contacto:</td>
                            <td >${this.proveedor.TITULAR ? this.proveedor.TITULAR : "-"}</td>
                            <td >Telefono:</td>
                            <td>${this.proveedor.TELEFONO_1 ? this.proveedor.TELEFONO_1 : "-"}</td>
                        </tr>
                        <tr>
                            <td >Email:</td>
                            <td >${this.proveedor.EMAIL ? this.proveedor.EMAIL : "-"}</td>
                        </tr>
                    </table>
                
                    <div class="tabla">`;

                    this.reporte_x_cliente.forEach(function (cliente) {
                        reporte += `
                        <table class="tbl_productos">
                                <thead>
                                    <tr>
                                        <th colspan="4">${cliente.NOMBRE_CLIENTE}</th>
                                    </tr>
                                    <tr>
                                    <th colspan="2">${th.info_reporte.CMP_PRV_TITULO_COL_PRODUCTO}</th>
                                    <th>${th.info_reporte.CMP_PRV_TITULO_COL_UNIDADES_DISTRIBUIDAS}</th>
                                    <th>${th.info_reporte.CMP_PRV_TITULO_COL_UNIDADES_COBRADAS}</th>
                                    </tr>
                                </thead>
                                <tbody>`;
                                cliente.PRODUCTOS.forEach(function (producto, index) {
                                    let index2 = index + 1;
                                    reporte += `
                                    <tr>
                                        <td>${index2}</td>
                                        <td><p>${producto.NOMBRE_PRODUCTO}<span>ISBN: ${producto.SKU}</span></p></td>
                                        <td>${producto.CANTIDAD_DISTRIBUIDA}</td>
                                        <td>${producto.CANTIDAD_COBRADA}</td>
                                    </tr>`;
                                    
                                });
                                reporte += `
                                </tbody>
                                <tfoot>
                                    <tr>
                                        
                                        <td colspan="2"></td>
                                        <td>${cliente.TOTALES.TOTAL_DISTRIBUIDOS}</td>
                                        <td>${cliente.TOTALES.TOTAL_COBRADOS}</td>
                                    </tr>
                                </tfoot>
                        </table> `;
                    });
                    reporte += `
                    </div>
                    <p class="aclaracion_pedido">Para cualquier duda sobre este reporte, contactar a: <span>${this.info_reporte.CMP_PRV_CORREO_CONTACTO}</span></p>
                </div>
            </div>`;
  
            this.reporte = reporte;
        
            $("#vue-modal-imprimir-reporte-distribucion").modal("show");
        },

        imprimir: async function () 
        {
            await  $('#reporte').printThis({
                        importCSS: true,
                        importStyle: false,
                        style: '@page { size: Letter  portrait; }',
                        printDelay: 1000, 
                    });
        },

  
        get_estilo_remision: function() 
        {
            return `
                @page {
                    size: letter;
                }
                @media print and (color) {
                    * {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                    }
                }
                
                @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;600;700&display=swap');
                
                body{
                    margin: 0;
                }
                
                .contenedor {
                    position: static;
                    
                    width: 21.59cm;
                    margin: auto;
                    page-break-before: always;
                    page-break-after: always;
                    page-break-inside: avoid;
                    font-family: 'Poppins', sans-serif;
                    
                }
                
                /* -----------Encabezado---------- */
                .encab_orden{
                    display: flex;
                    height: 13%;
                    width: 100%;
                    border-bottom: #adadad65 1px solid;
                }
                .encab_orden_colum{
                    display: flex;
                    flex-direction: column;
                    width: 50%;
                    height: 100%;
                }
                .encab_orden_titulo{
                    font-size: 20px;
                    font-weight: bold;
                    margin-left: 5%;
                }
                .encab_orden_titulo span{
                    display: flex;
                    flex-direction: row;
                    justify-content: space-between;
                    width: 100%;
                    margin-top: 5px;
                    font-size: 18px;
                    font-weight: bold;
                    opacity: .6;
                
                }
                .encab_orden_contenido1{
                    display: inline-flex;
                    flex-direction: column;
                    width: 100%;
                    height: 100%;
                    margin-top: 10%;
                }
                .encab_orden_contenido2{
                    display: inline-flex;
                    flex-direction: column;
                    width: 100%;
                    height: 100%;
                    align-items: end;
                    margin-top: 10%;
                }
                
                
                .encab_orden_empresa{
                    font-size: 22px;
                    margin-right: 5%;
                    font-weight: 600;
                    margin-bottom: 5px;
                }
                .encab_orden_empresa_direccion{
                    font-size: 13px;
                    margin-right: 5%;
                    width: 80%;
                    margin-bottom: 10%;
                    text-align: end;
                    color: #7e7e7e;
                    opacity: 0;
                }
                
                /* -----------Tabla de información---------- */
                .tbl_proveedor{
                    border-collapse: collapse;
                    width: 100%;
                    margin: auto;
                    border-bottom: #adadad65 1px solid;
                    margin-bottom: 2%;
                }
                .tbl_proveedor td{
                        padding: 10px;
                        font-size: 14px;
                        width:  16.66%;
                }
                .tbl_proveedor td:nth-child(1){
                    width: 5%;
                    text-align: right;
                }
                .tbl_proveedor td:nth-child(2){
                    width: 20%;
                    text-align: left;
                    font-weight: bold
                }
                .tbl_proveedor td:nth-child(3){
                    width: 5%;
                    text-align: left;
                }
                .tbl_proveedor td:nth-child(4){
                    width: 30%;
                    text-align: left;
                    font-weight: bold;
                }
                .tbl_proveedor td:nth-child(5){
                    text-align: right;
                }
                .tbl_proveedor td:nth-child(6){
                    text-align: left;
                    font-weight: bold;
                }
                .title_proverdor{
                    font-size: 15px;
                    font-weight: 600;
                    text-align: center;
                    padding: 0;
                }
                
                /* -----------Tabla de productos---------- */
                
                .tabla{
                    width: 100%;
                    padding: 2% 0;
                }
                
                .tbl_productos{
                    border-collapse: collapse;
                    width: 100%;
                    margin: auto;
                    margin-top: 50px;
                }
                
                .tbl_productos:first-child{
                    margin-top: 0;
                }
                /* .tbl_productos thead tr:first-child{
                    border-top: #e1f1ff 1px solid;
                } */
                
                .tbl_productos thead tr:first-child th{
                    padding: 3px;
                    text-align: center;
                    font-size: 15px;
                }
                
                .tbl_productos thead tr:first-child th:nth-child(1){
                    width: 5%;
                    color: #3699FF;
                    font-weight: bold;
                    text-align: center;
                    background-color: aliceblue;
                    opacity: .8;
                }
                
                .tbl_productos thead tr:last-child th{
                    padding: 3px;
                    text-align: center;
                    font-size: 15px;
                    font-weight: bold;
                    opacity: .6;
                }
                
                .tbl_productos tbody tr td{
                    font-size: 14px;
                    text-align: center;
                    page-break-inside: avoid;
                }
                .tbl_productos tbody tr td:nth-child(1){
                    width: 5%;
                    color: #3699FF;
                    font-weight: bold;
                    text-align: center;
                }
                .tbl_productos tbody tr td:nth-child(2){
                    width: 28.33%;
                    text-align: left;
                    font-weight: bold;
                }
                
                .tbl_productos tbody tr td:nth-child(2) p {
                    margin: 0 ;
                    padding: 0;
                    font-size: 14px;
                    font-weight: 600;
                }
                .tbl_productos tbody tr td:nth-child(2) p span{
                    display: block;
                    font-size: 12px;
                    font-weight: 600;
                    opacity: .6;
                    margin: 5px 0;
                }
                .tbl_productos tbody tr td:nth-child(3){
                    width: 33.33%;
                }
                .tbl_productos tbody tr td:nth-child(4){
                    width: 33.33%;
                }
                .tbl_productos tfoot tr td{
                    font-size: 14px;
                    text-align: center;
                    font-weight: bold;
                    border-top: #adadad65 1px solid;
                    color: #3486d8;
                }
                .aclaracion_pedido{
                    display: blocks;
                    width: 95%;
                    font-weight: bold;
                    font-size: 12px;
                    text-align: center;
                }
                .aclaracion_pedido span{
                    color: #3699FF;
                    margin-left: 5px;
                }     
            `;
        }
    }
  });
