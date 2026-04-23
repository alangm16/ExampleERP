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
        id_orden: "",
        id_almacen: "",
        codigo_orden: "",
        nombre_cliente: "",
        nombre_almacen: "",
        fecha_lectura: "",
        value_general_inputs : null,
        CNT_GRL_PERMISO_FABRICACION: false,
    },
    mounted: function () {
        this.get_detalle_orden_salida();
    },
    methods: {
        get_detalle_orden_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/?id_orden=' + global_id_orden_salida);
            if(response.data.response == "success")
            {
                response = response.data.data;

                if(response.DETALLE_CARGADO != 0)
                {
                    Swal.fire({
                        title: "¡Ya se ha cargado el detalle de esa orden!",
                        html: "El acceso a esta página está prohibido, <strong style='font-size: 1.4em;'> ya se cargó el detalle antes </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.",
                        icon: "error",
                        showCancelButton: false,
                        confirmButtonColor: '#550000',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed)
                        {
                            appContent.ir_menu_salidas();
                        }
                    });
                }
                else
                {
                    this.id_orden = response.ID;
                    this.codigo_orden = response.CODIGO;
                    this.nombre_cliente = response.CLIENTE;
                    this.nombre_almacen = response.ALMACEN;
                    this.id_almacen = response.ID_ALMACEN;

                    const fecha = new Date(response.CREADO.split(" ")[0]);

                    const dia = fecha.getDate();
                    const mes = fecha.getMonth() + 1;
                    const anio = fecha.getFullYear();
                    this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;
                    
                    appContent.get_all_productos_proveedor(response.ID_ALMACEN);
                }
                
            }
            else
            {
                Swal.fire({
                    title: "¡Prohibido el acceso!",
                    html: "El acceso a esta página está restringido, <strong style='font-size: 1.4em;'> estaremos monitoreando tu actividad </strong>. <br> Si se trata de un error propio, solo salga y si es un fallo del sistema, contacte al administrador y comente su caso.",
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        appContent.ir_menu_salidas();
                    }
                });
            }
            
        },

        llenar_inputs_tabla:async function()
        {
            let th = this;
            var tablaProductos = $('#tabla-productos-cargar').DataTable();
            var data = tablaProductos.data();

            //si la cantidad ingresada es menor a 0, se ajusta a 0 o igual a vacío
            if(th.value_general_inputs == "" || th.value_general_inputs == null || isNaN(th.value_general_inputs))
            {
                th.value_general_inputs = 0;
                toastr.error("La cantidad ingresada no es válida, se ajustará a 0");
                data.each(function(d, i) {
                    var rowIndex = tablaProductos.row(i).index();
                    var input = $(tablaProductos.cell(rowIndex, 7).node()).find('input[type="number"]');
                    input.val(0);
                    appContent.lista_productos[i].CANTIDAD = 0;
                });
                return;
            }

            if(this.CNT_GRL_PERMISO_FABRICACION == true)
            {
                // Si el permiso de fabricación está activo, se permite ingresar cantidades mayores a las existencias
                data.each(function(d, i) {
                    var rowIndex = tablaProductos.row(i).index();
                    var input = $(tablaProductos.cell(rowIndex, 7).node()).find('input[type="number"]');
                    input.val(parseInt(th.value_general_inputs));
                    appContent.lista_productos[i].CANTIDAD = parseInt(th.value_general_inputs);
                    
                    if(parseInt(appContent.lista_productos[i].ES_COMPUESTO) == 1 || parseInt(appContent.lista_productos[i].USO) == "COMERCIAL")
                    {
                        const cantidadGeneral = parseInt(th.value_general_inputs) || 0;
                        const existencias = parseInt(appContent.lista_productos[i].EXISTENCIAS) || 0;
                        appContent.lista_productos[i].CANTIDAD_A_SOLICITAR = Math.max(cantidadGeneral - existencias, 0);
                        
                    }
                    else
                    {
                        appContent.lista_productos[i].CANTIDAD_A_SOLICITAR = 0;
                    }
                });
                toastr.success("Se ha establecido la cantidad de " + th.value_general_inputs + " para todos los productos");
                
            }
            else
            {
                let alcanzaron_existencias = 0;
                data.each(function(d, i) {
                    var rowIndex = tablaProductos.row(i).index();
                    var input = $(tablaProductos.cell(rowIndex, 7).node()).find('input[type="number"]');
                    if(appContent.lista_productos[i].EXISTENCIAS >= parseInt(th.value_general_inputs))
                    {
                        input.val(parseInt(th.value_general_inputs));
                        appContent.lista_productos[i].CANTIDAD = parseInt(th.value_general_inputs);
                    }
                    else
                    {
                        alcanzaron_existencias++;
                        input.val(appContent.lista_productos[i].EXISTENCIAS);
                        appContent.lista_productos[i].CANTIDAD = parseInt(appContent.lista_productos[i].EXISTENCIAS);
                    }
                });
    
                if(alcanzaron_existencias > 0)
                    toastr.warning(alcanzaron_existencias + " productos no tienen las existencias suficientes y se ajustaron al máximo de existencias posibles del almacén");
            }

        },

        guardar_detalle: async function()
        {
            appContent.bloquear_elemento(document.body, '#000000', 0.7, null, null);
            await appContent.verificar_insumos_faltantes();
            appContent.desbloquear_elemento(document.body);
        },
        ver_insumos_generales: async function()
        {
            await appModalVerInsumosGeneral.get_insumos_general();
            global_mostrar_modal('modal-ver_insumos_generales');
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_productos: [],
        productos_en_carga: [],
        num_total_productos: 0,
        CNT_GRL_PERMISO_FABRICACION: false,
    },
    watch:
    {
        lista_productos: { //Filtra productos de la datatable con un input capturado mayor a 0 y los ordema por ID
            handler: function(nuevoValor) {
                (async () => 
                {
                    await this.validar_insumos(nuevoValor);
                })();
                return;
            },
            deep: true
        }
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        await this.get_permisos();
        
        // Inicializar autosize después de que el componente esté montado
        this.$nextTick(() => {
            this.inicializar_autosize();
        });
    },
    methods: {
        get_permisos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/configuracion/permiso_fabricacion/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_FABRICACION = response.data.data.CNT_GRL_PERMISO_FABRICACION;
                appSearch.CNT_GRL_PERMISO_FABRICACION = response.data.data.CNT_GRL_PERMISO_FABRICACION;
            }
            else
            {
                this.CNT_GRL_PERMISO_FABRICACION = false;
                appSearch.CNT_GRL_PERMISO_FABRICACION = false;
            }
        },
        get_all_productos_proveedor: async function(_id_almacen)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/productos/almacen/?id_almacen=' + _id_almacen);
            this.lista_productos = response.data.data;
            this.crearDataTable();
        },

        input_event: function(event, rowIndex, rowData)
        {
            //Le falta validar el permiso global 
            if(this.lista_productos[rowIndex].USO == "COMERCIAL" && this.lista_productos[rowIndex].ES_COMPUESTO == "1" && this.CNT_GRL_PERMISO_FABRICACION == true)
            {
                if( parseInt(this.lista_productos[rowIndex].EXISTENCIAS) >= parseInt(event.target.value))
                {
                    this.lista_productos[rowIndex].CANTIDAD = parseInt(event.target.value);
                    this.lista_productos[rowIndex].CANTIDAD_A_SOLICITAR = 0;
                }

                else if (parseInt(this.lista_productos[rowIndex].EXISTENCIAS) < parseInt(event.target.value))
                {
                    Swal.fire({
                        title: "¡Hay productos que requieren fabricación!",
                        html: "La cantidad que está ingresando excede las existencias actuales del producto. <br> Se crearán una ordene de fabricación para los productos faltantes. <br> ¿Está seguro de continuar?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, continuar',
                        cancelButtonText: 'No, cancelar'
                    }).then((result) => {
                        if (result.isConfirmed)
                        {
                            this.lista_productos[rowIndex].CANTIDAD = parseInt(event.target.value);
                            
                            var diferencia = Math.max(0, parseInt(event.target.value) - parseInt(this.lista_productos[rowIndex].EXISTENCIAS));
                            this.lista_productos[rowIndex].CANTIDAD_A_SOLICITAR = diferencia;
                        }
                        else
                        {
                            //colocar el valor máximo de existencias
                            var tablaProductos = $('#tabla-productos-cargar').DataTable();
                            var input = $(tablaProductos.cell(rowIndex, 7).node()).find('input[type="number"]');
                            input.val(appContent.lista_productos[rowIndex].EXISTENCIAS);
                            this.lista_productos[rowIndex].CANTIDAD = parseInt(this.lista_productos[rowIndex].EXISTENCIAS);
                            toastr.warning("Se ajustó la cantidad al máximo de existencias posibles del almacén");
                        }
                    });
                }
            }else
            {
                if( parseInt(this.lista_productos[rowIndex].EXISTENCIAS) >= parseInt(event.target.value))
                    this.lista_productos[rowIndex].CANTIDAD = parseInt(event.target.value);
                else if (parseInt(this.lista_productos[rowIndex].EXISTENCIAS) < parseInt(event.target.value))
                {
                    var tablaProductos = $('#tabla-productos-cargar').DataTable();
                    var input = $(tablaProductos.cell(rowIndex, 7).node()).find('input[type="number"]');
                    input.val(appContent.lista_productos[rowIndex].EXISTENCIAS);
    
                    this.lista_productos[rowIndex].CANTIDAD = parseInt(this.lista_productos[rowIndex].EXISTENCIAS);
                    toastr.warning("Solo puede mandar " + parseInt(this.lista_productos[rowIndex].EXISTENCIAS) + " piezas como máximo ");
                }
            }

        },

        verificar_insumos_faltantes: async function()
        {
            let insumos_faltantes = [];
            if(this.CNT_GRL_PERMISO_FABRICACION == true)
                insumos_faltantes = this.productos_en_carga.filter(producto => producto.CANTIDAD_A_SOLICITAR != "0" && producto.CANTIDAD_A_SOLICITAR != null);

            console.log(insumos_faltantes);
            if(insumos_faltantes.length > 0 && this.CNT_GRL_PERMISO_FABRICACION == true)
            {
                Swal.fire({
                    title: "¡Hay productos que requieren fabricación!",
                    html: "Estas seguro que deseas continuar con la carga de productos? <br> <strong> Se crearán una ordene de fabricación para los productos faltantes </strong>",
                    icon: "warning",
                    // showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ver productos',
                    // cancelButtonText: 'Guardar detalle',
                    //no permitir cerrar el swal
                    // allowOutsideClick: false,
                    // allowEscapeKey: false,
                    // allowEnterKey: false
                }).then(async(result) => {
                    if (result.isConfirmed)
                    {
                        await appSearch.ver_insumos_generales();
                    }
                    // else
                    // {
                    //     await this.guardar_detalle();
                    // }
                });
            }
            else
            {   
                await this.guardar_detalle();
            }
        },
        guardar_detalle: async function()
        {

            if(this.productos_en_carga.length == 0)
            {
                global_crear_swalfire_sin_accion("¡No hay productos para guardar!", "No hay productos para guardar en la orden", "error", "Aceptar");
                return;
            }

            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/detalle/?id_orden_salida=' + appSearch.id_orden);
            let response = await axios.post(request_url, this.productos_en_carga)
            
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
                    th.ir_menu_salidas();
                }
            });

        },

        ir_menu_salidas: function() //Redirige a la vista principal (al inicio)y ya no permite regresar 
        {
            window.location.href = "./?view=kubotix_ventas-ordenes-salida-mercancia&menu=kubotix_ventas-ordenes-salida-mercancia";
            window.history.pushState(null, null, "./");
        },

        crearDataTable: function()
        {
            let th = this;
            $('#tabla-productos-cargar').DataTable({
                language: {
                    "decimal":        "",
                    "emptyTable":     "Registra productos de tu proveedor primero",
                    "info":           "Mostrando _START_ a _END_ de _TOTAL_ productos",
                    "infoEmpty":      "Mostrando 0 a 0 de 0 productos",
                    "infoFiltered":   "(Filtrados de un total de _MAX_ productos)",
                    "infoPostFix":    "",
                    "thousands":      ",",
                    "lengthMenu":     "Mostrar _MENU_ productos",
                    "loadingRecords": "Cargando...",
                    "processing":     "Procesando...",
                    "search":         "Buscar:",
                    "zeroRecords":    "No se encontraron productos que coincidan con la búsqueda, si no está en la lista necesitas registrarlo en la vista de productos",
                    "paginate": {
                        "first":      "Primero",
                        "last":       "Último",
                        "next":       "Siguiente",
                        "previous":   "Anterior"
                    },
                    "aria": {
                        "sortAscending":  ": activar para ordenar de forma ascendente",
                        "sortDescending": ": activar para ordenar de forma descendente"
                    }
                },
                data: th.lista_productos,
                columns: [
                    { data: 'ID' },
                    { data: 'SKU' },
                    { data: 'NOMBRE_PRODUCTO' },
                    {
                        data: 'USO',
                        render: function(data, type, row, meta) {
                            if (type === 'display')
                                return "Uso: " + row.USO + "<br>Compuesto: " + (row.ES_COMPUESTO == "1" ? "Sí" : "No");
                            else
                                return data;
                        }
                    },
                    {
                        data: 'EXISTENCIAS_APARTADAS',
                        render: function(data, type, row, meta) {
                            if (type === 'display')
                                return 'Existencias: ' + row.EXISTENCIAS_REALES + '<br>Apartadas: ' + row.EXISTENCIAS_APARTADAS;
                            else
                                return data;
                        }
                    },
                    { data: 'EXISTENCIAS' },
                    { data: 'COSTO' },
                    {
                        data: 'CANTIDAD',
                        render: function(data, type, row, meta) {
                        if (type === 'display') {
                            if (row.USO == "COMERCIAL" && row.ES_COMPUESTO == "1")
                            {
                                return '<input class="form-control" type="number" value="' + row.CANTIDAD + '" min="0"/>';
                            }
                            else
                            {
                                return '<input class="form-control" type="number" value="' + row.CANTIDAD + '" min="0" max="' + row.EXISTENCIAS + '"/>';
                            }
                        } else {
                            return data;
                        }
                        }
                    }
                ],
                createdRow: function(row, data, dataIndex)
                {
                    var input = $(row).find('input[type="number"]');
                    input.attr('v-model', 'lista_productos[' + dataIndex + '].CANTIDAD');

                    if(th.CNT_GRL_PERMISO_FABRICACION == false)
                    {
                        input.on('keyup', function(event){
                            th.input_event(event, dataIndex, data);
                        });
                    }

                    input.on('change', function(event){
                        th.input_event(event, dataIndex, data);
                    });
                }
            });


            if (this.CNT_GRL_PERMISO_FABRICACION != true)
            {
                $('#tabla-productos-cargar').DataTable().columns(3).visible(false);
            }
        },

        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message)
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

        desbloquear_elemento: function(_obj)
        {
            KTApp.unblock(_obj);
        },
        ver_insumos:async function(_id_producto, _id_almacen, _cantidad, _nombre_producto)
        {
            appModalVerInsumos.lista_insumos = [];
            appModalVerInsumos.num_total_insumos = 0;
            appModalVerInsumos.nombre_insumo = "";

            await appModalVerInsumos.get_insumos(_id_producto, _id_almacen, _cantidad);
            appModalVerInsumos.nombre_insumo = _nombre_producto;
            appModalVerInsumos.num_total_insumos = _cantidad;
            global_mostrar_modal('modal-ver-insumos');
        },
        insumo_faltantes: function()
        {
            global_crear_swalfire_sin_accion("¡Insumos faltantes!", "No hay insumos cargados para este producto", "error", "Aceptar");

            setTimeout(function() {
                Swal.close();
            }, 2000);
        },

        validar_insumos: async function(_nuevo_valor)
        {
            Vue.nextTick(async () => {
            // Filtra productos y obtiene insumos de productos compuestos de forma asíncrona
            
                    const productos_filtrados = [];

                    for (const producto of _nuevo_valor) 
                    {
                        if (parseInt(producto.CANTIDAD) > 0 && (producto.USO == "COMERCIAL" && producto.ES_COMPUESTO == "1") && this.CNT_GRL_PERMISO_FABRICACION == true && producto.CANTIDAD_A_SOLICITAR > 0) 
                        {
                            try 
                            {
                                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/orden_venta/validar_insumo/?id_producto_compuesto=' + producto.ID + '&cantidad_solicitada=' + producto.CANTIDAD_A_SOLICITAR + '&id_almacen=' + appSearch.id_almacen);
                                if (response.data.response == "success") 
                                {
                                    producto.INSUMOS_FALTANTES = response.data.data;
                                    productos_filtrados.push(producto);
                                }
                            } 
                            catch (e) 
                            {
                                // Manejo de error opcional
                            }
                        }
                        else if (parseInt(producto.CANTIDAD) > 0)
                        {
                            productos_filtrados.push(producto);
                        }
                    }
                    this.productos_en_carga = productos_filtrados;

                    this.productos_en_carga.sort((a, b) => a.ID - b.ID);

                    this.num_total_productos = this.productos_en_carga.reduce(function(acumulador, producto) {
                        return acumulador + parseInt(producto.CANTIDAD);
                    }, 0);

                    // Inicializar autosize en los textareas después de que se rendericen
                    this.$nextTick(() => {
                        this.inicializar_autosize();
                    });
            });
        },

        inicializar_autosize: function()
        {
            // Aplicar autosize a todos los textareas con clase kt-autosize
            const textareas = document.querySelectorAll('.kt-autosize');
            textareas.forEach(textarea => {
                if (textarea && typeof autosize !== 'undefined') {
                    autosize(textarea);
                }
            });
        }
    }
        
});

var appModalVerInsumos = new Vue({
    el: '#modal-ver-insumos',
    data: {
        lista_insumos: [],
        num_total_insumos: 0,
        nombre_insumo: "",
        
    },
    mounted: function () {
        
    },
    methods: {
        get_insumos: async function(_id_producto , _id_almacen, _cantidad)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/orden_venta/detalle_insumos/?id_producto_compuesto=' + _id_producto + '&cantidad_solicitada=' + _cantidad + '&id_almacen=' + _id_almacen);
            if(response.data.response == "success")
            {
                this.lista_insumos = response.data.data;
            }
        }
        
    }
});


var appModalVerInsumosGeneral = new Vue({
    el: '#modal-ver_insumos_generales',
    data: {
        lista_insumos_general: [],
        productos_en_carga: [],
        
    },
    mounted: function () {
        
    },
    methods: {
        get_insumos_general: async function()
        {
            // Obtener los productos en carga desde appContent
            this.productos_en_carga = appContent.productos_en_carga;
            
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/orden_venta/insumos_generales/?id_almacen=' + appSearch.id_almacen, appContent.productos_en_carga);
            if(response.data.response == "success")
            {
                this.lista_insumos_general = response.data.data;
            }
        },
        ver_insumos_almacen: async function(_id_producto, _cantidad_faltante,_nombre_producto)
        {
            await appModalTransferirInsumo.get_insumo_almacen(appSearch.id_almacen, _id_producto, _cantidad_faltante, _nombre_producto);
            global_mostrar_modal('modal-transferir-insumo');
        },
        crear_orden_fabricacion: async function()
        {
            try {

                if (appContent.productos_en_carga.length === 0) {
                    Swal.fire({
                        title: "No hay productos para fabricar",
                        text: "No hay productos que requieran fabricación en esta orden",
                        icon: "info",
                        confirmButtonText: "Entendido"
                    });
                    return;
                }

                // Confirmar la creación de la orden de fabricación
                const result = await Swal.fire({
                    title: "¿Crear orden de fabricación?",
                    html: `Se creará una orden de fabricación para los productos que requieren fabricación`,
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, crear orden',
                    cancelButtonText: 'Cancelar'
                });

                if (result.isConfirmed) {
                    // Mostrar loading
                    Swal.fire({
                        title: "Creando orden de fabricación...",
                        text: "Por favor espere mientras se procesa la solicitud",
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Llamar al endpoint para crear la orden de fabricación
                    const response = await axios.post(
                        GLOBAL_APISERVER + '/private/kubotix/fabricacion/crear_orden_desde_salida/',
                        {
                            id_orden_salida: appSearch.id_orden,
                            productos_en_carga: appContent.productos_en_carga
                        }
                    );

                    Swal.close();

                    if (response.data.response === "success") {
                        Swal.fire({
                            title: response.data.title,
                            html: response.data.message + "<br><br><strong>Código de la orden: " + response.data.data.codigo_orden + "</strong>",
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Cerrar el modal y redirigir al menú de salidas
                                global_esconder_modal('modal-ver_insumos_generales');
                                appContent.ir_menu_salidas();
                            }
                        });
                    } else {
                        Swal.fire({
                            title: response.data.title,
                            html: response.data.message,
                            icon: "error",
                            confirmButtonText: "Entendido"
                        });
                    }
                }
            } catch (error) {
                console.error("Error al crear orden de fabricación:", error);
                Swal.fire({
                    title: "Error al crear orden de fabricación",
                    text: "Ocurrió un error inesperado. Por favor, inténtelo de nuevo.",
                    icon: "error",
                    confirmButtonText: "Entendido"
                });
            }
        },

        continuar_sin_fabricar: async function()
        {
            // Cerrar el modal primero
            global_esconder_modal('modal-ver_insumos_generales');
            
            // Llamar a la función guardar_detalle del appContent
            await appContent.guardar_detalle();
        }
    }
});

var appModalTransferirInsumo = new Vue({
    el: '#modal-transferir-insumo',
    data: {
        insumos_almacen: [],
        nombre_producto: "",
        cantidad_faltante: 0,
        cantidad_transferir: 0,
        
    },
    mounted: function () {
        
    },
    methods: {
        get_insumo_almacen: async function(_id_almacen, _id_producto, _cantidad_faltante, _nombre_producto)
        {
            this.insumos_almacen = [];
            this.nombre_producto = _nombre_producto;
            this.cantidad_faltante = 0;
            this.cantidad_transferir = 0;

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/orden_venta/insumos_por_almacen/?id_almacen=' + _id_almacen+ '&id_producto=' + _id_producto);
            if(response.data.response == "success")
            {
                this.cantidad_faltante = _cantidad_faltante;
                this.insumos_almacen = response.data.data;
            }
        },

        validar_cantidad: function(_cantidad, _existencias, _id_producto, _index, event)
        {
            // Convierte el valor a entero
            let cantidad = parseInt(_cantidad) || 0;
            let existencias = parseInt(_existencias) || 0;
            let cantidad_faltante = parseInt(this.cantidad_faltante) || 0;

            // Si la cantidad es inválida o menor o igual a 0, la pone en 0
            if (isNaN(cantidad) || cantidad <= 0) {
                this.insumos_almacen[_index].CANTIDAD_TRANSFERIR = 0;
                if(event) event.target.value = 0;
                this.sumar_cantidad();
                return;
            }

            // Si la cantidad excede existencias, la ajusta
            if (cantidad > existencias) {
                this.insumos_almacen[_index].CANTIDAD_TRANSFERIR = existencias;
                if(event) event.target.value = existencias;
                toastr.error("La cantidad a transferir no puede ser mayor a las existencias disponibles");
                this.sumar_cantidad();
            }

            // Calcula el total de insumos a transferir (incluyendo el cambio actual)
            let total_sin_actual = this.insumos_almacen.reduce((acc, insumo, idx) => {
                return acc + (idx === _index ? 0 : (parseInt(insumo.CANTIDAD_TRANSFERIR) || 0));
            }, 0);

            if (cantidad + total_sin_actual > cantidad_faltante) {
                let cantidad_permitida = Math.max(0, cantidad_faltante - total_sin_actual);
                //verifica que la cantidad no exceda las existencias
                if (cantidad_permitida > existencias)
                {
                    cantidad_permitida = existencias;
                }
                this.insumos_almacen[_index].CANTIDAD_TRANSFERIR = cantidad_permitida;
                if(event) event.target.value = cantidad_permitida;
                toastr.error("La cantidad a transferir no puede ser mayor a la cantidad faltante");
                this.sumar_cantidad();
                return;
            }

            // Si todo está bien, asigna la cantidad
            this.insumos_almacen[_index].CANTIDAD_TRANSFERIR = cantidad;
            if(event) event.target.value = cantidad;
            this.sumar_cantidad();
        },

        sumar_cantidad: function()
        {
            //obtenemos la cantidad total de insumos a transferir y lo retornamos
            let cantidad_total = 0;
            this.insumos_almacen.forEach((insumo, index) => {
                if(insumo.CANTIDAD_TRANSFERIR > 0)
                {
                    cantidad_total += parseInt(insumo.CANTIDAD_TRANSFERIR);
                }
            });

            this.cantidad_transferir = cantidad_total;
        },

        transferir_insumos: async function()
        {
            if(this.cantidad_transferir > 0)
            {
                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/orden_venta/transferir_insumos/?id_almacen=' + appSearch.id_almacen + '&cantidad_faltante=' + this.cantidad_faltante, this.insumos_almacen);
    
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                
                if(response.data.response == "success")
                {
                    setTimeout(function() {
                        Swal.close();
                    }, 2000);

                    await appModalVerInsumosGeneral.get_insumos_general();
                    await appContent.validar_insumos(appContent.lista_productos);
                    global_esconder_modal('modal-transferir-insumo');
                }
            }

        }


        
        
    }
});
