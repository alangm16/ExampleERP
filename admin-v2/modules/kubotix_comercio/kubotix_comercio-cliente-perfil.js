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

var appLeftColumn = new Vue({
    el: '#vue-left-column',
    data: {
        id_cliente: 0,
        cliente: [],
    },

    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);
        await this.get_data_cliente();
    },
    methods: {
        get_data_cliente: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente_by_id/?id=' + this.id_cliente);
            this.cliente = response.data.data;
            // Asegurar características para edición
            if (!this.cliente.CARACTERISTICAS) {
                this.cliente.CARACTERISTICAS = [];
            }
        },

        show_modal_editar: function () 
        {
            bloquear_elemento('#vue-modal-editar-cliente', '#000000', 0.2, null, "Obteniendo datos");
            // appModalCliente.cliente = this.cliente;
            appModalCliente.get_data_cliente();
            $("#vue-modal-editar-cliente").modal('show');
            appModalCliente.limpiar_campos();
            $('a[href="#view_tab_modal_empresa"]').tab('show');
            desbloquear_elemento('#vue-modal-editar-cliente');
        },
    },
});

var appTabs = new Vue({
    el: '#vue-tabs',
    data: {
        VNT_GRL_PERMITIR_VENTAS_EXTERNAS: false,
        FEATURE_NUBEESTANCIA: false
    },
    watch: {
        FEATURE_NUBEESTANCIA(valor_nuevo, valor_anterior) {
            appCRM.FEATURE_NUBEESTANCIA = valor_nuevo;
            appModalNotas.FEATURE_NUBEESTANCIA=valor_nuevo;
        },
    },
    mounted: async function()
    {
        await this.get_configuraciones_generales();
    },
    methods: {
        get_configuraciones_generales: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/ventas/permisos_ventas_externas/');
            if(response.data.response == "success")
            {
                this.VNT_GRL_PERMITIR_VENTAS_EXTERNAS = response.data.data.VNT_GRL_PERMITIR_VENTAS_EXTERNAS;
            }
            else
            {
                permiso_detalle = false;
            }

            //Para feature
            let response2 = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/facturacion/permisos_facturacion/');            
            if(response2.data.response == "success")
            {
                this.FEATURE_NUBEESTANCIA = response2.data.data.FEATURE_NUBEESTANCIA?? false; 
            }      
        },
    },
});

var appAnalisis = new Vue({
    el: '#view_tab_analisis',
    data: {
        id_cliente: '',
        lista_anios: Array((new Date().getFullYear()) - 2022).fill().map((_, i) => 2023 + i),
        anio_seleccionado: parseInt(new Date().getFullYear()),
        chart_compras_tiempo: null,
    },
    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);

        this.grafica_compras_tiempo();
        this.grafica_proveedores_mas_ventas();
        this.grafica_productos_mas_compras();
    },
    methods: {
        grafica_compras_tiempo: async function ()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Obteniendo datos");

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/compras_unidad_x_mes/?id_cliente=${this.id_cliente}&anio=${this.anio_seleccionado}`);
            let compras_productos = response.data.data;

            if(!this.chart_compras_tiempo)
            {
                const apexChart = "#grafica_compras_tiempo";
                var options = {
                    series: [{
                        data: compras_productos.CANTIDAD_PRODUCTOS_MES,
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
                    //title: {
                    //    text: "Compras unidad por mes"
                    //},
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
                                var total = compras_productos.TOTAL_PRODUCTOS_MES[dataPointIndex];
                                return 'Unidades: ' + _value + '<br> Total recaudado: $' + total;
                            }
                        }
                    },
                    legend: {
                        show: false
                    }
                };
                this.chart_compras_tiempo = new ApexCharts(document.querySelector(apexChart), options);
                this.chart_compras_tiempo.render();
            }
            else
            {
                this.chart_compras_tiempo.updateSeries([
                                            {
                                                data: compras_productos.CANTIDAD_PRODUCTOS_MES
                                            }
                ]);
            }
            
            desbloquear_elemento('body');
        },

        grafica_proveedores_mas_ventas: async function ()
        {

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/proveedores_mas_ventas/?id_cliente=${this.id_cliente}`);
            let proveedores_mas_ventas = response.data.data;

            const apexChart = "#grafica_proveedores_mas_ventas";
            var options = {
                series: [{
                    data: proveedores_mas_ventas.TOTALES_PRODUCTOS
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
                text: 'Proveedores de los que el cliente consume más productos'
              },
              xaxis: {
                categories: proveedores_mas_ventas.PROVEEDORES,
              },
              tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Unidades: ' + _value + '<br> Recaudación: $' + proveedores_mas_ventas.TOTALES_MONEDA[dataPointIndex];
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

        grafica_productos_mas_compras: async function () {

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/productos_mas_comprados/?id_cliente=${this.id_cliente}`);
            let productos_mas_comprados = response.data.data;

            const apexChart = "#grafica_productos_mas_compras";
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
                text: 'Productos más comprados'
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

var appProductosCliente = new Vue({
    el: '#view_tab_productos',
    data: {
        id_cliente: 0,

        productos: [],

        busqueda: "",

        lista_proveedores: [],
        proveedor_elegido: null,

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },

    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);

        await this.get_total_productos();
        await this.filtrar_productos();
        await this.get_all_clientes();
    },
    methods: {
        get_all_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },

        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            this.filtrar_productos();

            desbloquear_elemento('body');
        },

        get_total_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente/productos_x_cliente/?busqueda=' + this.busqueda + '&id_cliente=' + this.id_cliente + '&id_proveedor=' + this.proveedor_elegido);
            this.total_de_registros = parseInt(response.data.NUM_RESULTADOS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/productos_x_cliente/?id_cliente=${this.id_cliente}&busqueda=${this.busqueda}&id_proveedor=${this.proveedor_elegido}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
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

var appCuentas = new Vue({
    el: '#view_tab_cxc',
    data: {
        id_cliente: 0,
        cuentas: [],

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },

    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);
        await this.get_total_cuentas();
        await this.filtrar_cuentas();
    },
    methods: {
        get_total_cuentas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/cuentas_x_cobrar/?id_cliente=${this.id_cliente}`);
            this.total_de_registros = parseInt(response.data.NUM_CUENTAS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_cuentas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/cuentas_x_cobrar/?id_cliente=${this.id_cliente}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.cuentas = response.data.data;
            if(response.data.response == "error")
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
        busqueda: '',

        contactos: [],
        id_cliente: 0,
        cliente: [],

        total_de_registros: 0,
        total_de_paginas: null,

        cantidades_registros: [1,2,3, 5, 10, 25, 50, 100],
        cantidad_registros_elegida: 5,

        pagina_actual: 1,
    },

    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize"); // minimiza la barra izquierda

        this.id_cliente = parseInt(global_id_cliente);
        await this.get_total_resultados(null);
        await this.filtrar_contactos();

    },
    methods: {
        get_total_resultados: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/contactos/?busqueda=' + this.busqueda + '&id_cliente=' + this.id_cliente);
            this.total_de_registros = parseInt(response.data.NUM_CONTACTOS);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        // Consulta con parametros de busqueda y páginación
        filtrar_contactos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/contactos/?id_cliente=${this.id_cliente}&busqueda=${this.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.contactos = response.data.data;

            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        // Regresar a la primera página de la tabla, llamar al método al finalizar cada consulta
        ir_inicio: async function () {
            this.pagina_actual = 1;
            this.get_total_resultados();
        },
        // Filtra los registros mediante paginación al modificar el select de registros
        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio();
            await this.filtrar_contactos();

            desbloquear_elemento('body');
        },

        // Filtra los registros con los botones de paginación
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_contactos();

            desbloquear_elemento('body');
        },

        buscar_contactos: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio();
            this.get_total_resultados();
            this.filtrar_contactos();

            desbloquear_elemento('body');
        },

        show_modal_insertar_contacto: function () {
            appModalContactos.limpiar_campos();
            appModalContactos.operacion = "insertar";
            appModalContactos.id_contacto = 0;

            $("#modal-titulo").html('Agregar contacto');
            $("#vue-modal-insertar-editar").modal('show');
        },

        show_modal_editar_contacto: function(_id, _nombre_contacto, _puesto_contacto, _email_contacto, _telefono_contacto)
        {
            appModalContactos.set_datos_actualizar(_id, _nombre_contacto, _puesto_contacto, _email_contacto, _telefono_contacto);
            appModalContactos.operacion = "editar";

            $("#modal-titulo").html('Actualizar contacto');
            $("#vue-modal-insertar-editar").modal('show');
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
                    bloquear_elemento('body', '#000000', 0.2, null, null);

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/comercio/contacto/?ID='+_id);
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
                    th.busqueda = "";
                    th.cambiar_cantidad_registros();
                    desbloquear_elemento('body');
                }
            });
        },

        show_modal_editar_cliente: function () {
            appModalCliente.cliente = this.cliente;
            $("#vue-modal-editar-cliente").modal('show');
        },
    },
});

var appColocacion = new Vue({
    el: '#view_tab_colocacion',
    data: {
        id_cliente: 0,
        productos: [],

        productos_excel: [],
        busqueda: "",

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },

    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);
        await this.get_total_productos();
        await this.filtrar_productos();
    },
    methods: {
        get_total_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/colocacion_x_producto/?id_cliente=${this.id_cliente}&busqueda=${this.busqueda}`);
            this.total_de_registros = parseInt(response.data.NUM_RESULTADOS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/colocacion_x_producto/?id_cliente=${this.id_cliente}&busqueda=${this.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.productos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        generar_excel: async function()
        {
            let th = this;
            toastr.success("En breve se descargará el excel de la colocación con tu cliente");

            bloquear_elemento('body', '#000000', 0.2, null, null);
            
            await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/cliente/colocacion_x_producto/excel/?id_cliente=${this.id_cliente}`
                            ).then(async function (response)
                                {
                                    if(response.data.response == "success")
                                    {
                                        th.productos_excel = response.data.data;
                                        th.$nextTick(async function () {
                                            let table = document.getElementById("tabla-productos-x-cliente");
                                            const fechaActual = new Date();
                                            const dia = fechaActual.getDate().toString().padStart(2, '0');
                                            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
                                            const anio = fechaActual.getFullYear().toString().slice(-2);
                                            nombreArchivo = `Colocación de productos del cliente ${appLeftColumn.cliente.NOMBRE} al ${dia}-${mes}-${anio}`;
                                            await TableToExcel.convert(table, {
                                                //name: 'Inventario de'+ (appSearch.almacen == ""? " todos mis almacenes" : " almacen " + appSearch.almacen) + '.xlsx',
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

        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            this.filtrar_productos();

            desbloquear_elemento('body');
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

const appVentasExternas = new Vue({
    el: '#view_tab_ventas_externas',
    data: {
        id_cliente: '',
        productos_options: [],
        meses_dict: {
            JANUARY: "Ene",
            FEBRUARY: "Feb",
            MARCH: "Mar",
            APRIL: "Abr",
            MAY: "May",
            JUNE: "Jun",
            JULY: "Jul",
            AUGUST: "Ago",
            SEPTEMBER: "Sep",
            OCTOBER: "Oct",
            NOVEMBER: "Nov",
            DECEMBER: "Dic",
        },

        // Gráficas de ApexCharts
        graficas: {
            productos_mas_comprados: null,
            ventas_x_mes: null,
        },

        opciones_graficas: {
            productos_mas_comprados: {
                series: [],
                chart: {
                    type: 'bar',
                    height: 350,
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        columnWidth: '55%',
                        dataLabels: {
                            position: 'center'
                        },
                    },
                },
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent'],
                },
                fill: {
                    opacity: 1,
                },
                title: {
                    text: "Productos más vendidos."
                },
                noData: {
                    text: 'Sin datos.'
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + ' Unidades';
                        },
                    },
                },
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        zoomin: true,
                        zoomout: true,
                        reset: true,
                    }
                },
            },
            ventas_x_mes: {
                series: [],
                chart: {
                    type: 'bar',
                    height: 350,
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        dataLabels: {
                            position: 'center'
                        },
                    },
                },
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent'],
                },
                noData: {
                    text: 'Sin datos.'
                },
                fill: {
                    opacity: 1,
                },
                title: {
                    text: "Ventas por mes."
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return `$${val} pesos.`;
                        },
                    },
                },
            },
        },

        // Variables para filtro de productos
        opciones_filtro_productos: [],
        filtro_productos: [],

        // Propiedades para filtro de meses
        opciones_meses: [],
        meses_seleccionados: [],

        temporizador_de_espera: null,
    },
    mounted() {
        this.id_cliente = parseInt(global_id_cliente);

        this.inicializar_graficas();
        this.grafica_ventas_externas_productos_mas_comprados();
        this.grafica_ventas_externas_x_mes();
    },
    methods: {

        inicializar_graficas: function() {
            this.graficas.productos_mas_comprados = new ApexCharts(
                document.querySelector('#grafica_ventas_externas_productos_mas_comprados'),
                this.opciones_graficas.productos_mas_comprados,
            );
            this.graficas.ventas_x_mes = new ApexCharts(
                document.querySelector('#grafica_ventas_externas_x_mes'),
                this.opciones_graficas.ventas_x_mes,
            );
        },

        obtener_productos_mas_comprados: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente/ventas_externas/productos_mas_vendidos/', { params: { id_cliente: this.id_cliente, filtro_productos: this.filtro_productos } });
            return response.data.data;
            
        },

        obtener_ventas_x_mes: async function(filtro_meses) {
            let response = await axios.get(GLOBAL_APISERVER + "/private/kubotix/comercio/cliente/ventas_externas/recaudacion_mensual/", { params: { id_cliente: this.id_cliente, filtro_meses } });
            return response.data.data;
        },

        grafica_ventas_externas_productos_mas_comprados: async function () {
            this.graficas.productos_mas_comprados.render();
            
            // Extraer productos y ventas
            const productos_mas_comprados = await this.obtener_productos_mas_comprados();
            const productos = productos_mas_comprados.map(item => item.PRODUCTO);
            const ventas = productos_mas_comprados.map(item => parseInt(item.TOTAL_VENTAS));
            this.opciones_filtro_productos = productos;

            this.graficas.productos_mas_comprados.updateSeries([{
                name: '',
                data: ventas
            }]);

            this.graficas.productos_mas_comprados.updateOptions({
                xaxis: {
                    categories: productos
                }
            });            
        },

        grafica_ventas_externas_x_mes: async function (filtro_meses = []) {
            this.graficas.ventas_x_mes.render(filtro_meses);

            const recaudacion_mensual = await this.obtener_ventas_x_mes();
            const total_vendido = recaudacion_mensual.map(item => parseInt(item.TOTAL_VENDIDO));
            const mes_venta = recaudacion_mensual.map(item => this.meses_dict[item.MES]);
            this.opciones_meses = mes_venta;

            this.graficas.ventas_x_mes.updateSeries([{
                name: '',
                data: total_vendido
            }]);

            this.graficas.ventas_x_mes.updateOptions({
                xaxis: {
                    categories: mes_venta
                }
            });
        },

        retardar(_func){
            if(this.temporizador_de_espera)
                clearTimeout(this.temporizador_de_espera);

            this.temporizador_de_espera = setTimeout(() => {
                _func();
            }, 800);
        }
    },
    watch: {
        filtro_productos: function(value) {
            this.retardar(async () => {
                const productos_mas_comprados = await this.obtener_productos_mas_comprados();
                const productos = productos_mas_comprados.map(item => item.PRODUCTO);
                const ventas = productos_mas_comprados.map(item => parseInt(item.TOTAL_VENTAS));
    
                this.graficas.productos_mas_comprados.updateSeries([{
                    name: '',
                    data: ventas
                }]);
    
                this.graficas.productos_mas_comprados.updateOptions({
                    xaxis: {
                        categories: productos
                    }
                });
            });
        },
        meses_seleccionados: function(value){
            const meses_en_ingles = value.map(mes => {
                return Object.keys(this.meses_dict).find(key => this.meses_dict[key] === mes);
            });
            this.retardar(async () => {
                const recaudacion_mensual = await this.obtener_ventas_x_mes(meses_en_ingles);
                const total_vendido = recaudacion_mensual.map(item => parseInt(item.TOTAL_VENDIDO));
                const mes_venta = recaudacion_mensual.map(item => this.meses_dict[item.MES]);

                this.graficas.ventas_x_mes.updateSeries([{
                    name: '',
                    data: total_vendido
                }]);

                this.graficas.ventas_x_mes.updateOptions({
                    xaxis: {
                        categories: mes_venta
                    }
                });
            });
        },
    },
});

var appModalContactos = new Vue({
    el: '#vue-modal-insertar-editar',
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
            this.caracteristicas = [];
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
        },
        
        set_datos_actualizar : async function(_id, _nombre_contacto, _puesto_contacto, _email_contacto, _telefono_contacto)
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

                try
                {
                    const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/comercio/contacto/');
                    let data =  {
                                    ID: this.id_contacto,
                                    ID_CLIENTE: global_id_cliente,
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
                $('#vue-modal-insertar-editar').modal('hide')

                appContactos.busqueda = '';
                await appContactos.cambiar_cantidad_registros();

                desbloquear_elemento('body');
        },
        
    }
});

var appModalCliente = new Vue({
    el: '#vue-modal-editar-cliente',
    vuetify: new Vuetify(),
    data: {
        cliente: [],
        caracteristicas: [],
        catalogo_caracteristicas: [],
        codigo_postal: '',
        lista_direccion: [],
        lista_colonia: [],
        nombre_colonia: null,
        lista_regimen_fiscal: [],
        regimen_fiscal_elegido: null,            
        lista_uso_cfdi: [],
        cfdi_elegido: null,
        etiquetas_seleccionadas: [],
        etiquetas_busqueda: "",
        ETIQUETAS: [],
        
        // Permiso facturacion
        CNT_GRL_PERMISO_FACTURACION: false,
        FEATURE_NUBEESTANCIA: false,
    },
    mounted: async function () {
        this.get_catalogo_caracteristicas();
        this.get_data_cliente();        
        this.get_all_regimen_fiscal();
        this.get_permiso_facturacion();
    },
    computed: {
        etiquetas_filtradas_con_seleccionadas() {
            // IDs de las seleccionadas
            const seleccionadas = this.ETIQUETAS.filter(e =>
                this.etiquetas_seleccionadas.includes(e.ID)
            );
            // IDs de las filtradas
            const filtradas = this.ETIQUETAS.filter(e =>
                !this.etiquetas_seleccionadas.includes(e.ID) &&
                (!this.etiquetas_busqueda ||
                e.NOMBRE_ETIQUETA.toLowerCase().includes(this.etiquetas_busqueda.toLowerCase()))
            );
            // Unir ambos arrays
            return [...seleccionadas, ...filtradas];
        }
    },
    methods: {
        get_permiso_facturacion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/facturacion/permisos_facturacion/');            
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_FACTURACION = response.data.data.CNT_GRL_PERMISO_FACTURACION?? false; 
                this.FEATURE_NUBEESTANCIA = response.data.data.FEATURE_NUBEESTANCIA?? false;
            }
            else
            {
                this.CNT_GRL_PERMISO_FACTURACION = false;
                // global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }                   
        },
        get_data_cliente: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente_by_id/?id=' + global_id_cliente);
            if(response.data.response == "success")
            {                                
                this.cliente = response.data.data;  
                this.codigo_postal = this.cliente.CLAVE_CODIGO_POSTAL;
                const valores_cliente = response.data.data.caracteristicas ?? [];

                    this.caracteristicas = this.catalogo_caracteristicas.map(cat => {
                        const encontrado = valores_cliente.find(
                            v => v.ID_CARACTERISTICA == cat.ID
                        );

                        return {
                            ID_CARACTERISTICA: cat.ID,
                            nombre: cat.NOMBRE,
                            VALOR: encontrado ? encontrado.VALOR : ""
                        };
                    });
                this.caracteristicas.forEach(c => {this.$set(c, 'VALOR', c.VALOR);});
                this.regimen_fiscal_elegido = this.cliente.CLAVE_REGIMEN_FISCAL;
                this.get_all_CFDI_by_regimen();        
                this.cfdi_elegido = this.cliente.CLAVE_USO_CFDI; 
                await this.get_catalogo_etiquetas(); 
                this.etiquetas_seleccionadas = Array.isArray(this.cliente.ETIQUETAS) ? this.cliente.ETIQUETAS.map(e => e.ID) : [];                      
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar")
            }
        },
        get_all_regimen_fiscal: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_regimen_fiscal/');
            if(response.data.response == "success")
            {
                this.lista_regimen_fiscal = response.data.data;
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar")
            }                    
        },
        get_all_CFDI_by_regimen: async function()
        {               
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/get_cfdi_by_regimen/?regimen_fiscal=' + this.regimen_fiscal_elegido);
            if(response.data.response == "success")
            {
                this.lista_uso_cfdi = response.data.data;
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar")
                this.lista_uso_cfdi = [];
                this.cfdi_elegido = null;
            }           
        },
        
        get_domicilio_by_codigo_postal: async function()
        {                                              
            bloquear_elemento($("#vue-modal-editar-cliente"), '#000000', 0.1, 'primary', 'Validando Código');
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/domicilio_by_codigo_postal/?codigo_postal=' + this.codigo_postal);
            if(response.data.response == "success")
            {             
                this.reinciar_variables();                
                if(response.data.colonia.length > 1)
                {
                    this.lista_colonia = response.data.colonia;                                                          
                }
                else
                {                    
                    this.nombre_colonia = response.data.colonia[0].NOMBRE_ASENTAMIENTO;                                                                                                                                   
                    this.cliente.CLAVE_COLONIA = response.data.colonia[0].CLAVE;
                }
                this.lista_direccion = response.data.direccion;                
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar")
                this.reinciar_variables();
            }            
            desbloquear_elemento($("#vue-modal-editar-cliente"));                        
        },  
        get_catalogo_caracteristicas: async function () {
            let response = await axios.get(
                GLOBAL_APISERVER + '/private/kubotix/comercio/catalogo_caracteristicas/obtener_caracteristicas/'
            );

            if (response.data.response === "success") {
                this.catalogo_caracteristicas = response.data.data;
            } else {
                this.catalogo_caracteristicas = [];
            }
        },
              
        reinciar_variables: async function()
        {
            this.cliente.CLAVE_COLONIA = null;
            this.lista_direccion = [];
            this.lista_colonia = [];
            this.nombre_colonia = '';
        }, 
        //Cargar catalogo etiquetas
        get_catalogo_etiquetas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/etiquetas/');
            this.ETIQUETAS = response.data.data;
            //console.log(response.data.data);
        },       
        agregar_datos_array: async function()
        {                                    
            this.$set(this.cliente, 'CODIGO_POSTAL', this.codigo_postal);                        
            this.$set(this.cliente, 'REGIMEN_FISCAL', this.regimen_fiscal_elegido);                        
            this.$set(this.cliente, 'CFDI', this.cfdi_elegido);   
            this.$set(this.cliente, 'ETIQUETAS', this.etiquetas_seleccionadas);                        
        },
        comprobar_datos: async function()
        {
            const chars_permitidos = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '+', '-', '(', ')', ' ', 'Backspace'];
            const email_permitido = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Expresión regular de un email
            
            let errors = [];

            let data = {
                NOMBRE: this.cliente.NOMBRE,
                RAZON_SOCIAL: this.cliente.RAZON_SOCIAL,
                CLAVE: this.cliente.CLAVE,
                DIRECCION: this.cliente.DIRECCION,
                TITULAR: this.cliente.TITULAR,
                TELEFONO_1: this.cliente.TELEFONO_1,
                TELEFONO_2: this.cliente.TELEFONO_2,
                EMAIL: this.cliente.EMAIL,
                BANCO: this.cliente.BANCO,
                NO_CUENTA: this.cliente.NO_CUENTA,
                CLABE_INTERBANCARIA: this.cliente.CLABE_INTERBANCARIA,
                REGIMEN_FISCAL: this.regimen_fiscal_elegido,
                USO_DE_CFDI: this.cfdi_elegido,
                RFC: this.cliente.RFC,
                VIALIDAD: this.cliente.VIALIDAD,
                NUMERO_EXTERIOR: this.cliente.NO_EXTERIOR,
                NUMERO_INTERIOR: this.cliente.NO_INTERIOR,
                CODIGO_POSTAL: this.codigo_postal,
                COLONIA: this.cliente.CLAVE_COLONIA,
                TIPO_VIALIDAD: this.cliente.TIPO_VIALIDAD,
                ENTRE_CALLES: this.cliente.ENTRE_CALLES 
            };
            // Comprueba que ningún campo sea nulo o este vacio a excepción del TELEFONO_2
            // Si TELEFONO_2 no es nulo entonces evalua que los caracteres ingresados sean correctos
            // Tambien se omiten algunos campos para evaluarlos de forma independiente más adelante
            for (let [key, value] of Object.entries(data)) 
            {
                if((value === null || !value.trim()) && !['DIRECCION', 'TELEFONO_1','TELEFONO_2', 'EMAIL', 'BANCO', 'NO_CUENTA', 'CLABE_INTERBANCARIA', 'REGIMEN_FISCAL', 'USO_DE_CFDI', 'RFC', 'VIALIDAD', 'NUMERO_EXTERIOR', 'NUMERO_INTERIOR', 'CODIGO_POSTAL', 'COLONIA', 'TIPO_VIALIDAD', 'ENTRE_CALLES'].includes(key))
                {
                    errors.push(key + " es obligatorio.");
                }

                if (key === 'TELEFONO_2' && value) 
                {
                    if (!value.trim()) 
                    {
                        this.TELEFONO_2 = "";
                        data[key] = "";
                    }
                    else 
                    {
                        let chars_telefono_2 = value.split('');

                        if (chars_telefono_2.some(char => !chars_permitidos.includes(char))) 
                        {
                            errors.push("TELEFONO_2 no es valido, asegurese de solo ingresar números o los caracteres permitidos.");
                        }
                    }
                }
                // evaluamos data para que los campos vacios sean null pero el campo banco no
                if (value === "") 
                {
                    data[key] = null;
                }
            }
            // Evalua que RFC solo pueda contener numeros y letras, siempre y cuando no sea nulo o vacio
            if ((data.RFC && data.RFC.trim() !== '' && !(/^[a-zA-Z0-9]+$/.test(data.RFC)))) 
            {
                errors.push("El RFC no es valido, asegurese de solo ingresar números y letras.");
            }
            
            // Evalua que TELEFONO_1 solo pueda contener numeros simpre, que tenga mínimo 10 dígitos y cuando no sea nulo o vacio                       
            if(data.TELEFONO_1 && data.TELEFONO_1.trim() !== '')
            {
                let chars_telefono_1 = data.TELEFONO_1.split('');
                
                if(chars_telefono_1.some(char => !chars_permitidos.includes(char)))
                {
                    errors.push("TELEFONO_1 no es valido, asegurese de solo ingresar números o los caracteres permitidos.");
                }
            }
            // Evalua que EMAIL respete la expresión regular, siempre y cuando no sea nulo o vacio
            if ((data.EMAIL && data.EMAIL.trim() !== '' && !email_permitido.test(data.EMAIL))) 
            {
                errors.push("El EMAIL ingresado no es valido.");
            } 
            

            // Evalua que NO_CUENTA solo pueda contener numeros simpre y cuando no sea nulo o vacio
            //Si NO_CUENTA es diferente de nulo o vacio el campo BANCO es obligatorio
            if ((data.NO_CUENTA && data.NO_CUENTA.trim() !== '' && !(/^[0-9]+$/.test(data.NO_CUENTA)))) 
            {
                errors.push("El NUMERO_CUENTA ingresado no es valido.");
            }
            if (data.NO_CUENTA && data.NO_CUENTA.trim() !== '' && (data.BANCO === null || !data.BANCO.trim())) 
            {
                errors.push("Llene el campo BANCO asignado al NUMERO_CUENTA.");
            }

            // Evalua que CLABE_INTERBANCARIA solo pueda contener numeros simpre y cuando no sea nulo o vacio, Y si NO_CUENTA es nulo o vacio
            // Si NO_CUENTA es nulo o vacio el campo CLABE_INTERBANCARIA es obligatorio
            if ((data.CLABE_INTERBANCARIA && data.CLABE_INTERBANCARIA.trim() !== '' && !(/^[0-9]+$/.test(data.CLABE_INTERBANCARIA)))) 
            {
                errors.push("La CLABE_INTERBANCARIA ingresada no es valida.");
            }

            // Si se encuentran errores se construye un string con cada error y detiene el proceso.
            if (errors.length > 0) 
            {
                let errorString = "<strong>Por favor, corrija los siguientes campos:</strong><br>" + errors.map(error => ` - ${error}<br>`).join("");
                toastr.warning(errorString);
                return false;
            }

            await this.editar_cliente();
        },
        formato_clave: function()
        {
            this.cliente.CLAVE = this.cliente.CLAVE.toUpperCase();
            this.cliente.CLAVE = this.cliente.CLAVE.replace(/[^A-Z0-9]/g,'');
            this.cliente.CLAVE = this.cliente.CLAVE.slice(0,3);
        },
        formato_telefono: function(event) 
        {
            const permitidos = ['+', '-', '(', ')', ' ', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key))
            {
                event.preventDefault();
            }
        },
        formato_cuenta: function(event) 
        {
            const permitidos = [' ', ':',  'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key)) 
            {
                event.preventDefault();
            }
        },
        editar_cliente: async function()
        {
            this.agregar_datos_array();  
            this.cliente.CARACTERISTICAS = this.caracteristicas
            .filter(c => c.VALOR && c.VALOR.trim() !== "")
            .map(c => ({
                id: c.ID_CARACTERISTICA,
                valor: c.VALOR
            }));          
            bloquear_elemento($("#vue-modal-editar-cliente"), '#000000', 0.1, 'primary', 'Actualizando datos');                                    

            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente/', this.cliente);
            if(response.data.response == "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Ok')
                $('#vue-modal-editar-cliente').modal('hide')
                if (typeof appCRM !== 'undefined') {
                        appCRM.get_caracteristicas_cliente();
                    }
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Ok')
            }            
            desbloquear_elemento($("#vue-modal-editar-cliente"));            
            appLeftColumn.get_data_cliente();    
        },
        actualizar_cliente: async function()
        {
            appLeftColumn.get_data_cliente();
        },
        limpiar_campos: function () {
            this.etiquetas_seleccionadas = [];
            this.etiquetas_busqueda = ""; // <-- Esto limpia el campo de búsqueda de etiquetas
        },
    },
    watch: {
        codigo_postal: function(newValue)
        {
            if(newValue && newValue.length === 5)
            {
                this.get_domicilio_by_codigo_postal();
            }
        }        
    }
});


var appModalNotas = new Vue({
    el: '#vue_tab_notas',
    data: {
        editar_state: false,
        id_cliente: null,
        TEXTO_NOTA: "",     
        FEATURE_NUBEESTANCIA: false, 
    },
    mounted() {
        this.id_cliente = parseInt(global_id_cliente);
        this.get_notas();
    },
    methods: {
        get_notas: async function(){
            let response  = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/consultar_notas/?id='+this.id_cliente)
            if(response.data.response === "success"){
                this.TEXTO_NOTA = response.data.data.NOTAS_CLIENTE;
            }
        },

        editar_nota: function() {
            if (this.editar_state === true) {
                // antes de dejar modo edición, guarda
                this.agregar_nota();
            }
            this.editar_state = !this.editar_state;
            //console.log("Estado editar:", this.editar_state);
        },

        agregar_nota: async function() {
            console.log("nota agregada:", this.TEXTO_NOTA);
            //Agregar la nota
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/comercio/agregar_nota/?id='+this.id_cliente,
                {
                    nota:this.TEXTO_NOTA
                }
            )
            if(response.data.response !== "success"){
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar")
            }

        }
    }
});

var appModalComentarios = new Vue({
    el: '#vue_tab_comentarios',
    data: {
        id_cliente: null,
        TEXTO_COMENTARIO: "",  
        comentarios: [],
    },
    mounted() {
        this.id_cliente = parseInt(global_id_cliente);
        this.get_comentarios();
    },
    methods: {
        get_comentarios: async function(){
            let response  = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_comentarios/?id='+this.id_cliente)
            if(response.data.response === "success"){
                this.comentarios = response.data.data;
            }
        },

        agregar_comentario: async function() {
            //console.log("nota agregada:", this.TEXTO_COMENTARIO);
            //Agregar la nota
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/comercio/agregar_comentario/?id='+this.id_cliente,
                {
                    comentario:this.TEXTO_COMENTARIO
                }
            )
            if(response.data.response === "success"){
                this.get_comentarios();
                this.TEXTO_COMENTARIO = "";
            }else{
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar")
            }

        },
        eliminar_comentario: async function(_id) {
            //console.log("nota agregada:", this.TEXTO_COMENTARIO);
            Swal.fire({
                title: "¿Seguro que deseas eliminar este comentario?",
                text: "No podrás recuperarlo",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Eliminar"
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        // Mostrar pantalla de carga
                        Swal.fire({
                            title: "Eliminando comentario",
                            text: "Por favor espera un momento.",
                            icon: "warning",
                            allowOutsideClick: false, // Evita que el usuario cierre el modal
                            allowEscapeKey: false,    // Evita cerrar con ESC
                            allowEnterKey: false,     // Evita cerrar con Enter
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading(); // Muestra el spinner de carga
                            }
                        });

                        let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/comercio/eliminar_comentario/?id='+_id)

                         // Cerrar pantalla de carga
                        Swal.close();
                        //console.log(response);
                        if (response.data.response === "success") {
                            Swal.fire({
                                title: "Eliminada correctamente",
                                text: "Has eliminado el comentario.",
                                icon: "success",
                                timer: 1000,
                                showConfirmButton: false
                            });
                            this.get_comentarios();
                        } else {
                            Swal.fire({
                                title: response.data.title,
                                html: response.data.message,
                                icon: "error"
                            });
                        }
                    }catch (error) {
                        Swal.fire({
                            icon: "error",
                            title: "Error de comunicación",
                            text: "No se pudo conectar con el servidor. Intenta nuevamente.",
                            footer: error.message
                        });
                        }
                }
            })
        }
    }
});
var appCRM = new Vue({
    el: '#vue_tab_crm_app',
    data: {
        caracteristicas: [],
        id_cliente: 0,
        FEATURE_NUBEESTANCIA: false,
    },
    mounted: async function () {
        this.id_cliente = parseInt(global_id_cliente);
        await this.get_caracteristicas_cliente();
    },
    methods: {
        get_caracteristicas_cliente: async function () {
            let response = await axios.get(
                GLOBAL_APISERVER + '/private/kubotix/comercio/cliente_by_id/?id=' + this.id_cliente
            );

            if (response.data.response === "success") {
                this.caracteristicas = response.data.data.caracteristicas ?? [];
            } else {
                this.caracteristicas = [];
            }
        }
    }
});
