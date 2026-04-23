axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        //appSearch.$forceUpdate();
        appSearch.actualizar_cliente_elegido();
        appSearch.actualizar_almacen_elegido();
        appSearch.actualizar_proveedor_elegido();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        lista_clientes: [],
        cliente_elegido: null,
        nombre_cliente:null,

        lista_almacenes: [],
        almacen_elegido:null,
        nombre_almacen:null,

        lista_proveedores: [],
        proveedor_elegido: null,
        nombre_proveedor: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
    },
    mounted: function () {
        this.get_lista_clientes();
        this.get_lista_almacenes();
        this.get_lista_proveedores();
    },
    methods: {

        actualizar_cliente_elegido()
        {
            this.$nextTick(() => {
                const cliente_seleccionado = this.$refs.select_cliente.value;
                this.cliente_elegido = cliente_seleccionado;
                // Verificar si hay una opción seleccionada antes de intentar acceder a ella
                const selectedOption = this.$refs.select_cliente.options[this.$refs.select_cliente.selectedIndex];
                if (selectedOption)
                {
                    const nom_cliente = selectedOption.getAttribute('data-cliente-nombre');
                    this.nombre_cliente = nom_cliente;
                }
                else
                {
                    this.nombre_cliente = null; // Manejar cuando no hay selección
                }
            });
        },

        actualizar_almacen_elegido()
        {
            this.$nextTick(() => {
                const almacen_seleccionado = this.$refs.select_almacen.value;
                this.almacen_elegido = almacen_seleccionado;
                // Verificar si la opción seleccionada existe
                const selectedOption = this.$refs.select_almacen.options[this.$refs.select_almacen.selectedIndex];
                if (selectedOption)
                {
                    const nom_almacen = selectedOption.getAttribute('data-almacen-nombre');
                    this.nombre_almacen = nom_almacen;
                }
                else
                {
                    this.nombre_almacen = null; // Manejar cuando no hay opción seleccionada
                }
            });
        },

        actualizar_proveedor_elegido()
        {
            this.$nextTick(() => {
                const proveedor_seleccionado = this.$refs.select_proveedor.value;
                this.proveedor_elegido = proveedor_seleccionado;
                // Verificar si la opción seleccionada existe
                const selectedOption = this.$refs.select_proveedor.options[this.$refs.select_proveedor.selectedIndex];
                if (selectedOption)
                {
                    const nom_proveedor = selectedOption.getAttribute('data-proveedor-nombre');
                    this.nombre_proveedor = nom_proveedor;
                }
                else
                {
                    this.nombre_proveedor = null; // Manejar cuando no hay opción seleccionada
                }
            });
        },

        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_clientes/');
            this.lista_clientes = response.data.data;
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_almacenes/');
            this.lista_almacenes = response.data.data;
        },

        get_lista_proveedores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },

        descargar_archivo: async function()
        {
            appContent.exportar_reporte_excel();
        },

        aplicar_filtros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.inicio();
            appContent.filtrar_total_resultados();

            desbloquear_elemento('body');
        },

        resetear_filtros: async function()
        {
           // this.cliente_elegido = null
            this.fecha_inicial = null;
            this.fecha_final = null;

            this.$refs.select_cliente.selectedIndex = 0;
            this.actualizar_cliente_elegido();
            this.actualizar_almacen_elegido();
            this.actualizar_proveedor_elegido();

            $(this.$refs.select_cliente).val(null).trigger('change');
            $(this.$refs.select_almacen).val(null).trigger('change');
            $(this.$refs.select_proveedor).val(null).trigger('change');

            try
            {
                await appContent.get_todos_los_resultados();
                await appContent.get_total_resultados();
                this.$emit('informacion-cargada');
            }
            catch (error)
            {
                console.error('Error al cargar información:', error);
            }
        }
    }
});

var appContent = new Vue ({
    el: '#vue-content',
    data:{
        lista_registros:[],

        //bandera de filtros aplicados
        filtros_aplicados:false,

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,

        pagina_actual: 1,
        total_de_resultados:0,
        cantidad_registros_elegida: 50,

        //Excel
        fecha: false,
        info_reporte_ingresos:[],
        datos_excel_agrupados:[],

        colum_excel_reporte: [20, 20, 30, 30, 40, 30, 30, 40, 30, 20, 30, 30, 20, 30, 40],

    },
    mounted: function () {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

        this.get_total_resultados();
        this.get_todos_los_resultados();
    },
    methods: {
        agrupar_datos_excel: async function()
        {
            const grupos = {};

            this.info_reporte_ingresos.forEach(item => {
                if (!grupos[item.ID_INGRESO])
                {
                    grupos[item.ID_INGRESO] = [];
                }
                grupos[item.ID_INGRESO].push(item);
            });

            const datos_agrupados = Object.values(grupos).slice().reverse();
            this.datos_excel_agrupados = datos_agrupados;
        },

        columnas_excel:async function ()
        {
            this.fecha = appSearch.fecha_inicial || appSearch.fecha_final ? true : false;
        },

        exportar_reporte_excel: async function()
        {
            await this.columnas_excel();

            let nombre_archivo = "";

            if(appSearch.cliente_elegido > 0 || appSearch.almacen_elegido > 0 || appSearch.proveedor_elegido > 0 || this.fecha)
            {
                nombre_archivo = "Reporte [";

                if(appSearch.cliente_elegido > 0)
                {
                    let nombre_cliente_elegido = appSearch.nombre_cliente
                    nombre_archivo += nombre_cliente_elegido;
                }

                if(appSearch.almacen_elegido > 0)
                {
                    if(appSearch.cliente_elegido > 0)
                    {
                        nombre_archivo += " - ";
                    }
                    let nombre_almacen_elegido = appSearch.nombre_almacen
                    nombre_archivo += nombre_almacen_elegido;
                }

                if(appSearch.proveedor_elegido > 0)
                {
                    if(appSearch.cliente_elegido > 0 || appSearch.almacen_elegido > 0)
                    {
                        nombre_archivo += " - ";
                    }
                    let nombre_proveedor_elegido = appSearch.nombre_proveedor
                    nombre_archivo += nombre_proveedor_elegido;
                }

                if(appSearch.almacen_elegido > 0)
                {
                    let nombre_almacen_elegido = appSearch.nombre_almacen
                    nombre_archivo += " - "+nombre_almacen_elegido;
                }

                if(this.fecha)
                {
                    if(nombre_archivo !== "Reporte [")
                    {
                        nombre_archivo += ", ";
                    }
                    nombre_archivo += (appSearch.fecha_inicial+" al "+appSearch.fecha_final);
                }

                nombre_archivo += "]";
            }
            else
            {
                nombre_archivo = "Reporte";
            }

            const fecha_actual = new Date();
            const dia = fecha_actual.getDate().toString().padStart(2, '0');
            const mes = (fecha_actual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fecha_actual.getFullYear().toString().slice(-2);
            nombre_archivo += `_${dia}-${mes}-${anio}`;

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos_detalles_excel/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&proveedor=' + appSearch.proveedor_elegido+ '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + this.pagina_actual + '&registros_pagina=' + null);
            this.info_reporte_ingresos = response.data.data;
            if(this.info_reporte_ingresos == '' || this.info_reporte_ingresos == null || this.info_reporte_ingresos == undefined)
            {
                Swal.fire({
                    title: "¡No se encontraron datos!",
                    html: "No hay datos para exportar <br> <strong>Parece que no hay datos asociados al filtro o filtros</strong>",
                    icon: "warning",
                    comfirmButtonText: "OK"
                })

                appSearch.resetear_filtros();
                return;
            }
            else
            {
                this.agrupar_datos_excel();

                toastr.success("En breve se descargará el Excel del Reporte");
                this.$nextTick(() => {
                    let tabla_reporte = document.getElementById("tabla-reporte-ingreso");
                    // Exportar la segunda tabla en la segunda hoja
                    TableToExcel.convert(tabla_reporte, {
                        name: nombre_archivo + ".xlsx",
                        sheet: {
                            name: 'Ingresos',
                        },
                    });
                })
            }

        },

        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos_detalles_excel/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&proveedor=' + appSearch.proveedor_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.total_de_resultados = parseInt(response.data.num_registros);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.total_de_resultados / this.cantidad_registros_elegida) : 1;
        },

        filtrar_total_resultados: async function()
        {
            this.filtros_aplicados = true;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos_detalles_excel/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&proveedor=' + appSearch.proveedor_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);
            this.lista_registros = response.data.data;

            if (this.lista_registros == '' || this.lista_registros == null || this.lista_registros == undefined)
            {
                Swal.fire({
                    title: "¡No se encontraron datos!",
                    html: "Parece que no hay datos asociados al filtro o filtros",
                    icon: "warning",
                    comfirmButtonText: "OK"
                })

                appSearch.resetear_filtros();
            }
        },

        get_todos_los_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos_detalles_excel/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&proveedor=' + appSearch.proveedor_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);
            this.lista_registros = response.data.data;
        },

        inicio: async function ()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.inicio();
            if(this.filtros_aplicados === false)
            {
                await this.get_todos_los_resultados();
            }
            else
            {
                await this.filtrar_total_resultados();
            }
            desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_pagina)
        {
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _pagina;
            if(this.filtros_aplicados === false)
            {
                await this.get_todos_los_resultados();
            }
            else
            {
                await this.filtrar_total_resultados();
            }
            desbloquear_elemento(document.body);
        }
    }
});