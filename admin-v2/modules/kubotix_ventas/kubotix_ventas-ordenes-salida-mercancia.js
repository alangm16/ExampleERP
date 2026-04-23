axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    return parseFloat(value).toFixed(2) + '%';
});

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
        lista_clientes: [],
        cliente_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_status: [],
        status_elegido: null,

        busqueda: "",

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
        almacen:"",
        todas_almacens:[],

        CNT_GRL_PERMISO_FACTURACION: false,
        STATUS_EMISOR: false,
    },
    mounted: async function () {
        await this.get_lista_clientes();
        await this.get_lista_almacenes();
        await this.get_lista_status();
    },
    methods: {
        get_lista_status: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/lista/status_ordenes/');
            this.lista_status = response.data.data;
        },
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
            appModalRegistro.bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_ordenes_salida();

            appModalRegistro.desbloquear_elemento('body');
        },
        

        show_modal_insertar: function ()
        {   
            appModalRegistro.set_datos_insertar();
            appModalRegistro.status_elegido = "CREADA"
            appModalRegistro.change_status();
            appModalRegistro.operacion = "insertar";

            $("#modal-titulo").html('Agregar orden de venta');
            $("#vue-modal-insertar-editar").modal('show');
        },
    }
});

//comentario ordenes de venta

var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_ordenes: [],
        orden_elegida: null,
        ordenes_facturadas: {}, 

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,

        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,

        //Permisos de facturación
        CNT_GRL_PERMISO_FACTURACION: false,
        CONFIG: {}
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

        bloquear_elemento('body', '#000000', 0.2, "primary", "Cargando...");
        //Carga inicial de datos
        await this.get_total_resultados();
        await this.filtrar_ordenes_salida();
        await this.get_permiso_facturacion();
        await this.get_all_config();
        
        desbloquear_elemento('body');
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/ordenes/salida/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&status=' + appSearch.status_elegido + '&busqueda=' + appSearch.busqueda + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;            
        },

        filtrar_ordenes_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/ordenes/salida/?cliente=${appSearch.cliente_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&status=${appSearch.status_elegido}&busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ordenes = response.data.data;
        },

        abrir_modal_facturacion: async function(orden) 
        {
            await appModalGenerarFactura.resetWizard();
            
            // Validar al cliente primero y verificar el resultado
            await appModalGenerarFactura.get_cliente_de_orden(orden.ID_CLIENTE);
            
            // Verificar si el cliente es válido después de la validación
            if (!appModalGenerarFactura.status_cliente) {
                return; // No abrir el modal si el cliente no es válido
            }
            
            // Si el cliente está válido, continuar con la facturación
            await appModalGenerarFactura.get_datos_factura(orden.ID, orden.ID_CLIENTE);
        },

        
        show_modal_editar: function(_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios)
        {
            appModalRegistro.set_datos_actualizar(_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios);
            appModalRegistro.operacion = "editar";

            $("#modal-titulo").html('Actualizar orden de venta');
            $("#vue-modal-insertar-editar").modal('show');
        },
        confirmar_orden: async function (_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios)
        {
            //abrir un sweet alert para confirmar la orden de venta
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas confirmar esta orden de venta?",
                html: "El status de la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno + "</strong> cambiará a <strong>CONFIRMADA</strong> y solo podra ser rechazada",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo confirmarla"
            }).then(async function(result)
            {
                if (result.value)
                {
                    await appModalRegistro.set_datos_actualizar(_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios);
                    appModalRegistro.operacion = "editar";
                    appModalRegistro.status_elegido = "CONFIRMADA";                    
                    await appModalRegistro.change_status();                    
                    await appModalRegistro.guardar();
                }
            });

        },
        rechazar_orden: async function (_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios)
        {
            //abrir un sweet alert para confirmar la orden de venta y agregar comentarios de rechazo mediante un input en el sweet alert
            let th = this;

            const { value: text, dismiss  } = await Swal.fire({
                title: "¿Estás seguro qué deseas rechazar esta orden de venta?",
                html: "El status de la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno + "</strong> cambiará a <strong>RECHAZADA</strong> y esta acción no se puede deshacer",
                icon: "warning",
                input: 'textarea',
                inputPlaceholder: 'Escribe aquí el motivo de rechazo...',
                inputAttributes: {
                  'aria-label': 'Escribe aquí el motivo de rechazo...'
                },
                showCancelButton: true,
                confirmButtonText: "Si, deseo rechazarla"
              });
              if (dismiss === Swal.DismissReason.cancel) {
                // El usuario canceló, salimos de la función sin hacer nada
                return;
              }
                await appModalRegistro.set_datos_actualizar(_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios);
                appModalRegistro.operacion = "editar";
                appModalRegistro.status_elegido = "RECHAZADA";
                await appModalRegistro.change_status();
              if (text) {
                appModalRegistro.comentariosRechazada = text;
                await appModalRegistro.guardar();
              }else{
                appModalRegistro.comentariosRechazada = null;
                await appModalRegistro.guardar();
              }

                

            
        },
        completar_orden: async function (_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios)
        {
            //abrir un sweet alert para confirmar la orden de venta
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas completar esta orden de venta?",
                html: "El status de la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno + "</strong> cambiará a <strong>COMPLETADA</strong> y esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo completarla"
            }).then(async function(result)
            {
                if (result.value)
                {
                    await appModalRegistro.set_datos_actualizar(_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios);
                    appModalRegistro.operacion = "editar";
                    appModalRegistro.status_elegido = "COMPLETADA"
                    await appModalRegistro.change_status();
                    await appModalRegistro.guardar();
                }
            });
        },
        eliminar_orden: async function(_id, _codigo_interno)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar esta orden de venta?",
                html: "Esta acción no se puede deshacer y la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno + "</strong> no podrá ser recuperado",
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

                    KTApp.block(document.body, {
                        overlayColor: '#000000',
                        opacity: 0.5,
                        state: 'primary',
                        message: 'Procesando orden de venta',
                    });

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/?ID='+_id, data);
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
                    th.cambiar_cantidad_registros(); //Actualiza la tabla después de registrar [NO BORRAR LINEA]
                    KTApp.unblock(document.body);          
                }
            });
        },

        revisar_detalle_orden: function(_id_orden)
        {
            $("#id_orden_salida").val(_id_orden);
            $('#form-cargar-detalle-salida').attr("action", "./?view=kubotix_ventas-vista-individual-orden");
            document.querySelector('#form-cargar-detalle-salida').submit();
        },
        
        confirmar: function(_id_orden)
        {
            $("#id_orden_salida").val(_id_orden);
            $('#form-cargar-detalle-salida').attr("action", "./?view=kubotix_ventas-dar-salida-ordenes");
            document.querySelector('#form-cargar-detalle-salida').submit();
        },

        realizar_devolucion_orden: function(_id_orden)
        {
            $("#id_orden_salida").val(_id_orden);
            $('#form-cargar-detalle-salida').attr("action", "./?view=kubotix_ventas-cargar-detalle-devolucion");
            document.querySelector('#form-cargar-detalle-salida').submit();
        },

        cargar_detalle_orden: function(_id_orden)
        {
            $("#id_orden_salida").val(_id_orden);
            $('#form-cargar-detalle-salida').attr("action", "./?view=kubotix_ventas-detalle-orden-salida");
            document.querySelector('#form-cargar-detalle-salida').submit();
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            appModalRegistro.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_ordenes_salida();
            appModalRegistro.desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p){
            appModalRegistro.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes_salida();
            appModalRegistro.desbloquear_elemento(document.body);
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
                // global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }                   
        },

        // Función para obtener la configuración de la instancia
        get_all_config: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/all_variables/');
            this.CONFIG = response.data.data;            
            appModalRegistro.CONFIG = this.CONFIG;

        },
        
        datos_fiscales: async function(id_orden)
        {
            appModalDatosFiscalesFaltantesOrdenVenta.limpiar();
            appModalDatosFiscalesFaltantesOrdenVenta.id_orden = id_orden;
            await appModalDatosFiscalesFaltantesOrdenVenta.get_productos();
            global_mostrar_modal('vue-modal-datos-fiscales-faltantes-orden-venta');
        },

        get_estado_facturacion: function(_facturado)
        {
            const estado_facturado = parseInt(_facturado || 0);
            const style_estado = "label label-md label-inline text-center w-100";

            if (estado_facturado === 0)
            {
                return `<span class="${style_estado} label-light-secondary text-muted">SIN FACTURAR</span>`;
            }

            if (estado_facturado === 1)
            {
                return `<span class="${style_estado} label-light-success">FACTURADO</span>`;
            }

            if (estado_facturado === 2)
            {
                return `<span class="${style_estado} label-light-warning">PARCIAL</span>`;
            }

            return `<span class="${style_estado} label-light-secondary text-muted">-</span>`;
        }
    }
        
});

var appModalDatosFiscalesFaltantesOrdenVenta = new Vue({
    el: "#vue-modal-datos-fiscales-faltantes-orden-venta",
    vuetify: new Vuetify(),
    data: {
        // Configuración de pasos del wizard
        step_actual: 1,
        modo_edicion_fiscales: false,

        // Header wizard
        id_orden: null,

        // WIZARD #1
        productos_sin_fiscales: [],
        productos_con_fiscales: [],
        todos_los_productos: [],

        // WIZARD #2
        productos_sin_impuestos: [],

        // Catálogos y configuraciones sistema
        settings: {},
        todos_objeto_impuesto: [],
        todos_unidad_producto: [],
        todos_tipo_factor: [],
        todos_impuestos: [],
        todos_valores_tasas: [],

        todos_producto_servicio: [],
        menu_abierto: false,
        id_producto_servicio: "",

        // Variables para producto servicio
        clave_producto_servicio: "",
        list_claves_producto_servicio: [],
        form_fiscales: true,
        form_impuestos: true,

        clave_producto_servicio_general: "",
        clave_unidad_producto_general: "",
        clave_objeto_impuesto_general: "",

        clave_impuesto_general: "",
        clave_tipo_factor_general: "",
        clave_valor_impuesto_general: "",

        //facturacion
        productos_sin_fiscales: [],
        productos_sin_impuestos: [],


    },
    mounted: async function() {
        this.get_all_objeto_impuesto();
        this.get_all_unidad_producto();
        this.get_default_settings();
        this.get_all_tipo_factor();
        this.get_all_valores_tasas();
        await this.get_producto_servicio();
        await this.show_impuestos();
    },
    methods: {
        get_all_objeto_impuesto: async function() {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/objeto_impuesto/`);
            this.todos_objeto_impuesto = response.data.data;
        },

        get_all_unidad_producto: async function() {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/unidad_producto/`);
            this.todos_unidad_producto = response.data.data;
        },

        get_all_tipo_factor: async function() {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/get_tipo_factor/`);
            this.todos_tipo_factor = response.data.data;
        },

        get_all_valores_tasas: async function() {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/get_catalogo_tasa_cuota/?filtro_impuesto=IVA`);
            this.todos_valores_tasas = response.data.data;
        },

        get_default_settings: async function() {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/configuracion/all_variables/`);
            this.settings = response.data.data;
        },

        set_step_wizard: function(_number_step) {
            if(_number_step == 2) {
                if(this.productos_sin_fiscales.length > 0 || this.modo_edicion_fiscales) {
                    let es_valido_fiscales = this.$refs.formfiscales.validate();
                    if(!es_valido_fiscales) {
                        global_crear_swalfire_sin_accion("Validación de datos fiscales", "Por favor, completa los datos fiscales antes de continuar.", "warning", "Confirmar");
                        this.step_actual = 1;
                        return;
                    }
                }
            }
            this.step_actual = _number_step;
        },

        get_productos: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/orden_venta/productos/datos_facturacion_faltantes-orden-venta/?id_orden=${this.id_orden}`);
            
            if(response.data.response == "success")
            {
                this.productos_sin_fiscales = response.data.data?response.data.data.PRODUCTOS_SIN_DATOS_FISCALES??[] : [];
                this.productos_sin_impuestos =  response.data.data?response.data.data.PRODUCTOS_SIN_IMPUESTOS??[] : [];
            }
            else
            {
                return toastr.error("Error inesperado");
            }
        },
        

        llenar_todos_fiscales: function () {
            if(!this.clave_producto_servicio_general && !this.clave_unidad_producto_general && !this.clave_objeto_impuesto_general) {
                toastr.warning("Debes seleccionar al menos un valor para llenar los campos");
                return;
            }

            if(this.productos_sin_fiscales.length > 0)
            {
                this.productos_sin_fiscales.forEach((producto) => {
                    if(producto.FISCALES == "EMPTY")
                    {
                        producto.ID_PRODUCTO_SERVICIO = this.clave_producto_servicio_general ? this.clave_producto_servicio_general : producto.ID_PRODUCTO_SERVICIO;
                        producto.ID_UNIDAD_MEDIDA = this.clave_unidad_producto_general ? this.clave_unidad_producto_general : producto.ID_UNIDAD_MEDIDA;
                        producto.ID_OBJETO_IMPUESTO = this.clave_objeto_impuesto_general ? this.clave_objeto_impuesto_general : producto.ID_OBJETO_IMPUESTO;
                    }
                });
            }
        },

        llenar_todos_impuestos: function() {
            if(!this.clave_impuesto_general || !this.clave_tipo_factor_general) {
                toastr.warning("Debes seleccionar al menos el impuesto y tipo de factor");
                return;
            }

            this.productos_sin_impuestos.forEach((producto) => {
                if(producto.FISCALES == "EMPTY")
                {
                    producto.CLAVE_IMPUESTO = this.clave_impuesto_general ? this.clave_impuesto_general : producto.CLAVE_IMPUESTO;
                    producto.TIPO_FACTOR = this.clave_tipo_factor_general ? this.clave_tipo_factor_general : producto.TIPO_FACTOR;

                    if(producto.TIPO_FACTOR === 'Exento')
                        producto.VALOR_ASIGNADO_IMPUESTO = this.todos_valores_tasas.find(tasa => tasa.VALOR_MAXIMO == "0.000000");
                    else
                        producto.VALOR_ASIGNADO_IMPUESTO = this.clave_valor_impuesto_general ? this.clave_valor_impuesto_general : producto.VALOR_ASIGNADO_IMPUESTO;
                }
            });

            toastr.success("Impuestos aplicados correctamente");
        },

        selectAllText(event) {
            event.target.select();
        },

        get_producto_servicio: async function() {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/ventas/fiscal/producto_servicio/`);
            this.list_claves_producto_servicio = response.data.data;
        },

        show_impuestos: async function() {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/ventas/fiscal/get_impuestos/`);
            if(response.data.response == "success") {
                this.todos_impuestos = response.data.data;
            }
            else {
                this.todos_impuestos = [];
            }
        },

        actualizar_tipo_factor(index) {
            let producto = this.productos_sin_impuestos[index];

            if (producto.TIPO_FACTOR === 'Exento') {
                producto.VALOR_ASIGNADO_IMPUESTO = this.todos_valores_tasas.find(tasa => tasa.VALOR_MAXIMO == "0.000000");
            } else {
                producto.VALOR_ASIGNADO_IMPUESTO = null;
            }
        },

        guardar: async function () {
            bloquear_elemento("#vue-modal-datos-fiscales-faltantes-orden-venta", '#000000', 0.1, 'primary', 'Guardando datos fiscales faltantes');

            if((this.productos_sin_impuestos && this.productos_sin_impuestos.length > 0) || this.modo_edicion_fiscales) {
                const es_valido_impuesto = this.$refs.formimpuesto.validate();

                if (!es_valido_impuesto) {
                    desbloquear_elemento("#vue-modal-datos-fiscales-faltantes-orden-venta");
                    global_crear_swalfire_sin_accion("Validación de impuestos", "Por favor, completa los datos de impuestos antes de continuar.", "warning", "Confirmar");
                    return;
                }
            }

            let data = {
                ID_ORDEN: this.id_orden,
                PRODUCTOS_SIN_FISCALES: this.productos_sin_fiscales,
                PRODUCTOS_SIN_IMPUESTOS: this.productos_sin_impuestos
                
            };

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/fiscal/guardar_productos_fiscales_orden/', data);
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            desbloquear_elemento("#vue-modal-datos-fiscales-faltantes-orden-venta");
            if(response.data.response == "success") {
                setTimeout(() => {
                    Swal.close();
                }, 1000);

                await appContent.filtrar_ordenes_salida();
                this.limpiar();
                global_esconder_modal('vue-modal-datos-fiscales-faltantes-orden-venta');
            }
        },

        limpiar: function() {
            this.productos_sin_fiscales = [];
            this.productos_con_fiscales = [];
            this.todos_los_productos = [];
            this.productos_sin_impuestos = [];
            this.step_actual = 1;
            this.modo_edicion_fiscales = false;
            this.id_orden = null;
            this.clave_producto_servicio = "";
            this.form_fiscales = true;
            this.form_impuestos = true;
             this.$refs.formfiscales.resetValidation();
            this.$refs.formimpuesto.resetValidation();

            this.clave_producto_servicio_general = "";
            this.clave_unidad_producto_general = "";
            this.clave_objeto_impuesto_general = "";
            this.clave_impuesto_general = "";
            this.clave_tipo_factor_general = "";
            this.clave_valor_impuesto_general = "";
        }
    }
});

var appModalGenerarFactura = new Vue({
    el: '#vue-modal-wizard',
    vuetify: new Vuetify(),
    data: {
        clientes: [],
        cliente_seleccionado: '', 
        nombre_cliente: '',
        status_cliente: false,

        lista_regimen_fiscal: [],
        regimen_fiscal_elegido: null,
        nombre_regimen_fiscal: '',        
    
        lista_uso_cfdi: [],
        cfdi_elegido: null,
        nombre_uso_cfdi: '',

        lista_exportacion: [],
        exportacion_elegido: '01',
        nombre_exportacion: '',

        lista_comprobante: [],
        comprobante_elegido: 'I',
        nombre_comprobante: '',
        ticket: '',

        lista_metodos_pago: [],
        metodo_pago_elegido: 'PUE',
        nombre_metodo_pago: '',

        lista_monedas: [],
        moneda_elegida: 'MXN',
        nombre_moneda: '',
                
        lista_tipo_pago: [],
        tipo_pago_elegido: '',
        nombre_tipo_pago: '',

        //wizard
        _wizard: null,
        _validations: [],
        num_steps: 1,

        //datos de la factura
        id_orden: '',
        informacion_concepto: {},
        info_emisor: {},
        informacion_fiscal_emisor_receptor_pdf: {},
        sellos_certificacion: {},
        data_facturacion: {},
        info_cliente: {},
        timbres: {},

        logo_empresa: null,
        nombre_empresa: null,
        
    },
    watch: {
        num_steps:
        {
            handler: async function(val)
            {
                if (val == 3)
                {
                    this.renderizar_pdf();
                }
            },
            deep: true
        },
    },
    mounted: async function()
    {        
        await this.init();
        await this.get_all_regimen_fiscal();
        await this.get_all_CFDI_by_regimen();
        await this.get_catalogo_exportacion();   
        await this.get_catalogo_monedas();
        await this.get_catalogo_metodos_pago();
        await this.get_tipos_comprobante();
        await this.get_clientes_fiscales();
        await this.get_tipo_pago();
        await this.get_emisor();
    },
    methods:
    {
        //wizard
        init: async function () 
        {
            this._wizardEl = KTUtil.getById('kt_wizard'); 
            this._formEl = KTUtil.getById('kt_wizard_form');
            await this.initWizard(); 
            await this.initValidation();
        },

        resetWizard: function () 
        {
            let th = this;
            if(this._wizard)
            {
                th._wizard.goTo(1);
                
                for(let validator of th._validations)
                {
                    validator.resetForm();
                }
            }
            this.limpieza_variables();            
        },

        initWizard: async function () 
        {
            let th = this;
            th._wizard = new KTWizard(this._wizardEl, {
                startStep: 1,
                clickableSteps: true 
            });
    
            th._wizard.on('beforeNext', function (wizard) 
            {
                th._wizard.stop();
    
                // Validar el formulario
                var validator = th._validations[wizard.getStep() - 1]; 
                validator.validate().then(function (status)
                {
                    if(status === 'Valid')
                    {
                        th._wizard.goNext(); 
                        th.num_steps = wizard.getStep();
                    }
                    else
                    {
                        Swal.fire({
                            title: "Para continuar, completa los campos requeridos.",
                            text: "Por favor, inténtalo de nuevo.",
                            icon: "info",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, entendido",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light"
                            }
                        });
                    }
                });
            });
            // Evento de cambio de paso
            th._wizard.on('change', function(wizard){
                th.num_steps = wizard.getStep();
            });
        },

        initValidation: async function () 
        {
            // Inicializar las reglas de validación del formulario. Para obtener más información, consulta la documentación oficial del plugin FormValidation: https://formvalidation.io/
            let _validations = [];
            // Paso 1               
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields:
                    {                              
                        NOMBRE_CLIENTE: {  
                            selector: "#NOMBRE_CLIENTE",                          
                            validators:
                            {
                                notEmpty: 
                                {
                                    message: 'Por favor ingresa el nombre del cliente'
                                },                                
                            }
                        },                                                                                                                   
                    },
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap(),                        
                    }
                }
            ));
    
            // Paso 2
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: 
                    {                      
                        REGIMEN_FISCAL:
                        {
                            selector: "#REGIMEN_FISCAL",
                            validators: 
                            {
                                notEmpty: 
                                {
                                    message: 'Es importante seleccionar un régimen fiscal.'
                                }
                            }
                        },
                        CFDI:
                        {
                            selector: "#CFDI",                          
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un CFDI.'
                                }
                            }
                        },
                        EXPORTACION:
                        {
                            selector: "#EXPORTACION",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de exportación.'
                                }
                            }
                        },
                        EFECTO_COMPROBANTE:
                        {
                            selector: "#EFECTO_COMPROBANTE",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un efecto de comprobante.'
                                }
                            }
                        },
                        MONEDA:
                        {
                            selector: "#MONEDA",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de moneda.'
                                }
                            }
                        },
                        TIPO_PAGO:
                        {
                            selector: "#TIPO_PAGO",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de pago.'
                                }
                            }
                        },
                        METODO_PAGO:
                        {
                            selector: "#METODO_PAGO",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un método de pago.'
                                }
                            }
                        },
                    },
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 3
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {},
                    plugins: 
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 4
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {},
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            this._validations = _validations;            
        },

        limpieza_variables: async function()
        {
            this.cliente_seleccionado = '';
            this.nombre_cliente = '';
            this.status_cliente = false;
            this.regimen_fiscal_elegido = null;
            this.nombre_regimen_fiscal = '';
            this.cfdi_elegido = null;
            this.nombre_uso_cfdi = '';
            this.exportacion_elegido = '01';
            this.nombre_exportacion = '';
            this.comprobante_elegido = 'I';
            this.nombre_comprobante = '';
            this.metodo_pago_elegido = 'PUE';
            this.nombre_metodo_pago = '';
            this.moneda_elegida = 'MXN';
            this.nombre_moneda = '';

            this.tipo_pago_elegido = '';
            this.nombre_tipo_pago = '';

            this.info_cliente = {};
            this.informacion_concepto = {};
            this.id_orden = '';
            this.informacion_fiscal_emisor_receptor_pdf = {};
            this.sellos_certificacion = {};
            this.data_facturacion = {};
            
            document.querySelector("#iframePreviewPDF").src = "";
        },

        imagen_base_64: function(url)
        {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open("GET", url, true);
                xhr.responseType = "blob";
        
                xhr.onload = () => {
                    if (xhr.status === 200) {
                        const reader = new FileReader();
                        reader.onloadend = () => {
                            resolve(reader.result);
                        };
                        reader.readAsDataURL(xhr.response);
                    } else {
                        reject(new Error('Error al cargar la imagen: ' + xhr.statusText));
                    }
                };
        
                xhr.onerror = () => {
                    reject(new Error('Error de red al cargar la imagen.'));
                };
        
                xhr.send();
            });
        },

        formato_fecha: function(_codigo_postal_emisor)
        {
            const fecha = new Date();
            
            // Obtener los componentes de la fecha
            const year = fecha.getFullYear();
            const month = String(fecha.getMonth() + 1).padStart(2, '0');
            const day = String(fecha.getDate()).padStart(2, '0');
            const hours = String(fecha.getHours()).padStart(2, '0');
            const minutes = String(fecha.getMinutes()).padStart(2, '0');
            const seconds = String(fecha.getSeconds()).padStart(2, '0');
                        
            return _codigo_postal_emisor + ` ${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;
        },

        get_emisor: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/fiscal/emisor/');

            if(response.data.response == "success")
            {
                this.info_emisor = response.data.data;
                appContent.STATUS_EMISOR = true;
                appSearch.STATUS_EMISOR = true;
            }
            else
            {
                this.info_emisor = {};
                appContent.STATUS_EMISOR = false;
                appSearch.STATUS_EMISOR = false;
                if(appContent.CNT_GRL_PERMISO_FACTURACION)
                    toastr.error("No se encontraron datos del emisor, por lo que no se podrá facturar. Contacte a su administrador o soporte.");
            }
        },

        get_all_regimen_fiscal: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_regimen_fiscal/');

            if(response.data.response == "success")                           
                this.lista_regimen_fiscal = response.data.data;                
            else
                this.lista_regimen_fiscal = [];                           
        },

        get_all_CFDI_by_regimen: async function()
        {               
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_cfdi_by_regimen/?regimen_fiscal=' + this.regimen_fiscal_elegido);

            if(response.data.response == "success")               
                this.lista_uso_cfdi = response.data.data;
            else
                this.lista_uso_cfdi = [];                               
        },

        get_catalogo_exportacion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_exportacion/');

            if(response.data.response == "success")                              
                this.lista_exportacion = response.data.data;                
            else
                this.lista_exportacion = [];         
        },

        get_catalogo_monedas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_monedas/');            
            if(response.data.response == "success")                              
                this.lista_monedas = response.data.data;            
            else                
                this.lista_monedas = [];
        },

        get_catalogo_metodos_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_metodo_pago/');

            if(response.data.response == "success")                          
                this.lista_metodos_pago = response.data.data;                                
            else               
                this.lista_metodos_pago = [];     
        },

        get_tipos_comprobante: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_tipos_comprobante/');

            if(response.data.response == "success")
                this.lista_comprobante = response.data.data;                                
            else
                this.lista_comprobante = [];
        },

        get_clientes_fiscales: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_clientes/');
            
            if(response.data.response === "success")
                this.clientes = response.data.data;
            else
                this.clientes = [];
            
        },

        get_cliente_de_orden: async function(_id_cliente)
        {
            this.cliente_seleccionado = _id_cliente;
            if(_id_cliente != null || _id_cliente != undefined || _id_cliente != '')
            {
                this.status_cliente = true;
                await this.validar_datos_cliente();
            }
           
        },
        // Funciones para facturar
        validar_datos_cliente: async function ()
        {    
            // Funcionalidad a verificar
            if(this.cliente_seleccionado != "" && this.cliente_seleccionado != null)
            {
                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Validando datos fiscales del cliente');
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/verificar_fiscales_cliente/?id_cliente=' + this.cliente_seleccionado);
                if(response.data.response === "success")
                {                
                    this.info_cliente = response.data.data; 
                    this.regimen_fiscal_elegido = response.data.data.CLAVE_REGIMEN_FISCAL; 
                    this.get_all_CFDI_by_regimen();               
                    this.cfdi_elegido =  response.data.data.CLAVE_USO_CFDI;    
                    
                    this.nombre_regimen_fiscal = response.data.data.REGIMEN_FISCAL_RECEPTOR;
                    this.nombre_uso_cfdi = response.data.data.USO_CFDI_RECEPTOR;                         
                    this.nombre_cliente = response.data.data.NOMBRE_RECEPTOR + " - " + response.data.data.RFC_RECEPTOR;
                    
                    // Validar que tenga todos los campos requeridos
                    if (!this.info_cliente.RFC_RECEPTOR || 
                        !this.info_cliente.CLAVE_REGIMEN_FISCAL || 
                        !this.info_cliente.CLAVE_USO_CFDI) {
                        
                        this.status_cliente = false;
                        global_crear_swalfire_sin_accion("Datos fiscales incompletos", "El cliente no tiene todos los datos fiscales requeridos para facturar.", "error", "Confirmar");
                        Vue.nextTick(() => {
                            this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Invalid');
                        });
                        desbloquear_elemento($("#contenido-wizard"));
                        return false;
                    }
                    
                    this.status_cliente = true;
                    
                    //Validar NOMBRE_CLIENTE _validations
                    Vue.nextTick(() => {
                        this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Valid');
                    });

                    desbloquear_elemento($("#contenido-wizard"));
                    return true;
                }
                else
                {
                    this.status_cliente = false;
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                    Vue.nextTick(() => {
                        this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Invalid');
                    });
                    desbloquear_elemento($("#contenido-wizard"));
                    return false;
                }                            
            } 
            return false;
        },

        get_tipo_pago: async function(_tipo_pago)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/forma_pago/');

            if(response.data.response == "success")
                this.lista_tipo_pago = response.data.data;                                
            else
                this.lista_tipo_pago = [];
        },

        factura_productos_orden: async function(_id_orden)
        {   
            this.id_orden = _id_orden;
            
            let url = GLOBAL_APISERVER + '/private/kubotix/facturacion/productos_ordenes_factura/?id=' + this.id_orden;
            
            let response = await axios.get(url);
            
            
            if(response.data.response == "success")
            {                                                            
                const forma_pago_respuesta = response.data.data.PRODUCTOS.FORMA_PAGO;
                                
                this.informacion_concepto = response.data.data.PRODUCTOS;

                if(response.data.data.CLIENTE.ID_CLIENTE)
                {
                    this.info_cliente = response.data.data.CLIENTE;
                    this.cliente_seleccionado = response.data.data.CLIENTE.ID_CLIENTE;
                    this.regimen_fiscal_elegido = this.info_cliente.CLAVE_REGIMEN_FISCAL;
                    this.get_all_CFDI_by_regimen();
                    this.cfdi_elegido = this.info_cliente.CLAVE_USO_CFDI;
                    this.nombre_regimen_fiscal = this.info_cliente.REGIMEN_FISCAL_RECEPTOR;
                    this.nombre_uso_cfdi = this.info_cliente.USO_CFDI_RECEPTOR;
                    this.nombre_cliente = this.info_cliente.NOMBRE_RECEPTOR + " - " + this.info_cliente.RFC_RECEPTOR;

                    this.status_cliente = true;

                    //quitar la validación de la NOMBRE_CLIENTE _validations
                    Vue.nextTick(() => {
                        const validator = this._validations[0].getElements('NOMBRE_CLIENTE');
                        if(validator !== null && validator !== undefined && validator !== '')
                        {
                            this._validations[0].updateFieldStatus('NOMBRE_CLIENTE');
                            this._validations[0].removeField('NOMBRE_CLIENTE');
                        }
                    });
                }
                else
                {
                    this.status_cliente = false;
                    //agregar la validación de la NOMBRE_CLIENTE _validations
                    Vue.nextTick(() => {
                        const validator = this._validations[0].getElements('NOMBRE_CLIENTE');
                        
                        if(validator == null || validator == undefined || validator == '')
                        {
                            this._validations[0].addField('NOMBRE_CLIENTE', {
                                selector: "#NOMBRE_CLIENTE",
                                validators: {
                                    notEmpty: {
                                        message: 'Por favor ingresa el nombre del cliente'
                                    }
                                }
                            });
                        }
                    });
                }

                return true;
            }
            else
            {                                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                return false;
            } 
        },
        get_datos_factura: async function (_id_orden,_id_cliente)
        {

            // if(!await this.factura_productos_orden(_id_ticket))
            //     return;
            this.id_orden = _id_orden;
            if(!await this.factura_productos_orden(_id_orden))
                return;
            global_mostrar_modal('vue-modal-wizard');
        }, 

        // Se verifica la función
        renderizar_pdf: async function ()
        {                                  
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Creando la vista previa');                                    

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/documentos/all_variables/');
            if(response.data.response == "success")
            {
                this.nombre_empresa = response.data.data.GRL_NOMBRE_EMPRESA ?? "";
                if(response.data.data.GRL_LOGO_DOCUMENTOS != null && response.data.data.GRL_LOGO_DOCUMENTOS != 'false')
                {
                    this.logo_empresa = GLOBAL_REPOSERVER + '/kubotix/logos_documentos/' + response.data.data.GRL_LOGO_DOCUMENTOS;
                    this.logo_empresa = await this.imagen_base_64(this.logo_empresa);
                }
                else
                    this.logo_empresa = null;
            
            }
            else
            {
                this.logo_empresa = null;
                this.nombre_empresa = null;
            } 

            //Agregar datos del emisor
            this.informacion_fiscal_emisor_receptor_pdf = {...this.informacion_fiscal_emisor_receptor_pdf, ...this.info_emisor};
                        
            //Agregar datos del receptor
            this.informacion_fiscal_emisor_receptor_pdf = {...this.informacion_fiscal_emisor_receptor_pdf, ...this.info_cliente};
            this.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.formato_fecha(this.informacion_fiscal_emisor_receptor_pdf["CLAVE_CODIGO_POSTAL"]);
            this.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = "-";
            this.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = "-";

                // Verificar todos los datos que se van a enviar al PDF
            


            // Obtener nombres de datos fiscales del front         
            this.nombre_metodo_pago = this.lista_metodos_pago.find(metodo => metodo.CLAVE === this.metodo_pago_elegido)?.DESCRIPCION || 'Método de pago no encontrado';            
            this.nombre_tipo_pago = this.lista_tipo_pago.find(metodo => metodo.CLAVE === this.tipo_pago_elegido)?.DESCRIPCION || 'Tipo de pago no encontrado';            
            this.nombre_uso_cfdi = this.lista_uso_cfdi.find(metodo => metodo.CLAVE === this.cfdi_elegido)?.DESCRIPCION || 'CFDI no encontrado';
            this.nombre_regimen_fiscal = this.lista_regimen_fiscal.find(metodo => metodo.CLAVE === this.regimen_fiscal_elegido)?.DESCRIPCION || 'Regimen fiscal no encontrado';
            this.nombre_moneda = this.lista_monedas.find(metodo => metodo.CLAVE === this.moneda_elegida)?.DESCRIPCION || 'Moneda no encontrada';            
            this.nombre_exportacion = this.lista_exportacion.find(metodo => metodo.CLAVE === this.exportacion_elegido)?.DESCRIPCION || 'Exportación no encontrada';
            this.nombre_comprobante = this.lista_comprobante.find(metodo => metodo.CLAVE === this.comprobante_elegido)?.DESCRIPCION || 'Exportación no encontrada';

            this.informacion_concepto["MONEDA"] = this.moneda_elegida;
            this.informacion_concepto["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_concepto["FORMA_PAGO"] = this.nombre_tipo_pago;     

            // Llenar arreglo para previsualizacion de pdf
            this.informacion_fiscal_emisor_receptor_pdf["REGIMEN_FISCAL_RECEPTOR"] = this.nombre_regimen_fiscal;
            this.informacion_fiscal_emisor_receptor_pdf["USO_CFDI_RECEPTOR"] = this.nombre_uso_cfdi;
            this.informacion_fiscal_emisor_receptor_pdf["EXPORTACION"] = this.nombre_exportacion;
            this.informacion_fiscal_emisor_receptor_pdf["EFECTO_COMPROBANTE"] = this.nombre_comprobante;
            this.informacion_fiscal_emisor_receptor_pdf["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["TIPO_PAGO"] = this.nombre_tipo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["CLAVE_MONEDA"] = this.moneda_elegida;

            //Datos para sellos de certificación
            this.sellos_certificacion["SELLO_CFDI"] = "-";
            this.sellos_certificacion["SELLO_SAT"] = "-";
            this.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "-";
            this.sellos_certificacion["RFC_PROVEEDOR"] = "-";
            this.sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = "-";
            this.sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.formato_fecha('');                            
            
            // Generar el pdf
            let docDefinition = global_crear_factura_electronica(this.logo_empresa, this.nombre_empresa, this.informacion_fiscal_emisor_receptor_pdf, this.informacion_concepto, this.sellos_certificacion, "https://verificacfdi.facturaelectronica.sat.gob.mx/");

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {                
                Vue.nextTick(() => {                         
                    document.querySelector("#iframePreviewPDF").src = blob;
                })
                
            });                            
            
            desbloquear_elemento($("#contenido-wizard"));             
        },
        
        generar_factura: async function ()
        {         
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Generando factura');  

            const fecha_actual= new Date().toISOString(); 
            
            

            // Generar arreglo para generar factura
            this.data_facturacion["FISCALES"] = {
                FECHA: this.formato_fecha(""),                           
                EXPORTACION: this.exportacion_elegido,
                EFECTO_COMPROBANTE: this.comprobante_elegido,            
                METODO_PAGO: this.metodo_pago_elegido,
                DESCRIPCION_METODO_PAGO: this.nombre_metodo_pago,
                REGIMEN_FISCAL_RECEPTOR: this.regimen_fiscal_elegido,
                USO_CFDI_RECEPTOR: this.cfdi_elegido,
                CLAVE_MONEDA: this.moneda_elegida,
                COMPROBANTE: this.comprobante_elegido,
                TIPO_PAGO: this.tipo_pago_elegido
            };
            this.data_facturacion["ID_ORDEN"] = this.id_orden;
            this.data_facturacion["ID_CLIENTE"] = this.cliente_seleccionado;

            const response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/crear_factura_orden/', this.data_facturacion);


            if(response.data.response === "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                setTimeout(() => {
                    Swal.close();
                }, 1000);
                appModalDescargarArchivo.timbres = response.data.data.data;
                
                desbloquear_elemento($("#contenido-wizard"));
                global_esconder_modal('vue-modal-wizard');
                global_mostrar_modal('descargar_archivo_factura');
                this.$emit('factura-completada');
                await appContent.filtrar_ordenes_salida();
            }
            else
            {
                desbloquear_elemento($("#contenido-wizard"));
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }

        },
                    
    },
});


var appModalDescargarArchivo = new Vue({
    el: '#descargar_archivo_factura',
    vuetify: new Vuetify(),
    data: {
        timbres: {},
        
    },
    methods: {
        descargar_xml: async function()
        {            
            const blob = new Blob([this.timbres.xml], { type: 'application/xml' });

            // Crear un enlace de descarga
            const enlace = document.createElement('a');
            enlace.href = URL.createObjectURL(blob);
            enlace.download = this.timbres.uuid + '.xml';
            
            document.body.appendChild(enlace);
            enlace.click();
            
            document.body.removeChild(enlace);
        },

        descargar_pdf: async function()
        {
            appModalGenerarFactura.sellos_certificacion = {};
            
            // Construcción de codigo qr para sat
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres.uuid + "&re=" + this.timbres.rfc_emisor + "&rr=" + this.timbres.rfc_receptor + "&tt=" + this.timbres.total + "&fe=" + this.timbres.sello.slice(-8);

            
            appModalGenerarFactura.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "||" + this.timbres.version_timbrado + "|" + this.timbres.uuid + "|" + this.timbres.fecha_timbrado + "|" + this.timbres.rfc_prov_certif + "|" + this.timbres.leyenda + "|" + this.timbres.sello_digital_cfdi + "|" + this.timbres.certificado_sat + "||";
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = this.timbres.certificado_sat;
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = this.timbres.uuid;
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres.lugarexpedicion + " " + this.timbres.fecha_timbrado;
            
            appModalGenerarFactura.sellos_certificacion["SELLO_CFDI"] = this.timbres.sello_digital_cfdi;
            appModalGenerarFactura.sellos_certificacion["SELLO_SAT"] = this.timbres.sello_digital_sat;                
            appModalGenerarFactura.sellos_certificacion["RFC_PROVEEDOR"] = this.timbres.rfc_prov_certif;
            appModalGenerarFactura.sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            appModalGenerarFactura.sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.timbres.fecha_timbrado;

            
            let docDefinition = global_crear_factura_electronica(appModalGenerarFactura.logo_empresa, appModalGenerarFactura.nombre_empresa, appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf, appModalGenerarFactura.informacion_concepto, appModalGenerarFactura.sellos_certificacion, codigo_qr_data);                                    
            const pdfDocument = pdfMake.createPdf(docDefinition);
    
            pdfDocument.download(this.timbres.uuid + '.pdf');            
                
        },
        
    }
});


var appModalRegistro = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        id:'',
        codigo_interno: '',
        codigo_personalizado: '',

        lista_clientes: [],
        cliente_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_status: [],
        status_elegido: null,
        status_selected: "",

        lista_tipos_cuentas: [],
        cuenta_elegida: null,

        fecha_programada_envio: null,
        fecha_estimada_llegada: null,
        fecha_recepcion: null,
        comentarios: null,
        comentariosRechazada: null,
        operacion: 'insertar',
        CONFIG: {},
        textos:[]

    },
    
    mounted: async function () {
        await this.get_lista_clientes();
        await this.get_lista_almacenes();
        await this.get_lista_status();
        await this.get_lista_tipos_cuentas();
        await this.cargar_textos();
    },
    methods: {       
        cargar_textos: async function()
        {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/configuracion/obtener_textos');
            
                if(response.data.response == 'success')
                {
                    this.textos = response.data.data;
                }
                else
                {
                    this.textos = {
                        etiqueta_ordenes_codigo: 'Código interno de control',
                        etiqueta_ordenes_select_almacen: 'Selecciona un almacén de la Lista',
                        etiqueta_ordenes_fecha_envio: 'fecha programada de envío',
                        etiqueta_ordenes_fecha_entrega: 'Fecha estimada de entrega',
                        etiqueta_ordenes_pago: 'Forma de pago',
                        etiqueta_ordenes_cliente: 'Selecciona un Cliente de la Lista',
                        etiqueta_ordenes_status: 'Status',
                        etiqueta_ordenes_comentario: 'Comentarios',
                    }
                }
        },

        change_status: async function(){
            this.status_selected = this.lista_status.find(element => element.NOMBRE == this.status_elegido);
        },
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

        get_lista_status: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/lista/status_ordenes/');
            this.lista_status = response.data.data;
        },

        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/catalogo_tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },
        
        set_datos_actualizar: async function(_id, _codigo_interno, _codigo_personalizado, _cliente, _almacen, _status, _fecha_programada_envio, _fecha_estimada_llegada, _fecha_recepcion, _tipo_cuenta, _comentarios)
        {
            this.status_elegido = _status;
            await this.change_status();
            
            this.id = _id;
            this.codigo_interno = _codigo_interno;
            this.codigo_personalizado = _codigo_personalizado || '';
            this.cliente_elegido = _cliente;
            this.almacen_elegido = _almacen;
            this.cuenta_elegida = _tipo_cuenta;
            this.fecha_programada_envio = _fecha_programada_envio;
            this.fecha_estimada_llegada = _fecha_estimada_llegada;
            this.fecha_recepcion = _fecha_recepcion;
            this.comentarios = _comentarios;
        },

        set_datos_insertar: function()
        {
            this.id = '';
            this.codigo_interno = '';
            this.codigo_personalizado = '';
            this.cliente_elegido = null;
            this.almacen_elegido = null;
            this.status_elegido = null;
            this.cuenta_elegida = null;
            this.status_selected = "";

            this.fecha_programada_envio = null;
            this.fecha_estimada_llegada = null;
            this.fecha_recepcion = null;
            this.comentarios = null;
        },

        guardar: async function()
        {
            if(this.validar())
                return;
                
            this.bloquear_elemento(document.body, '#000000', 0.7, null, null);
            this.bloquear_elemento($("#vue-modal-insertar-editar"), '#000000', 0.5, 'primary', 'Procesando orden de venta');

            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/');
           
            let data =  {
                            ID: this.id,
                            ID_CLIENTE: this.cliente_elegido,
                            ID_ALMACEN_SALIDA: this.almacen_elegido,
                            CODIGO_INTERNO: this.codigo_interno,
                            CODIGO_PERSONALIZADO: this.codigo_personalizado || null,
                            FECHA_PROGRAMADA_ENVIO:  this.fecha_programada_envio == null ||  this.fecha_programada_envio == ''? null :  this.fecha_programada_envio,
                            FECHA_ESTIMADA_LLEGADA: this.fecha_estimada_llegada == null ||  this.fecha_estimada_llegada == ''? null :  this.fecha_estimada_llegada,
                            FECHA_RECEPCION: this.fecha_recepcion == null ||  this.fecha_recepcion == ''? null :  this.fecha_recepcion,
                            STATUS: this.status_selected.ID,
                            TIPO_INTENCION_PAGO: this.cuenta_elegida,
                            COMENTARIOS: this.comentarios,
                            COMENTARIOS_RECHAZADA: this.comentariosRechazada,
                            ENVIO_PARCIAL_CONFIG: this.CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA // Variable de configuración global para la funcionalidad de envío parcial de mercancía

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
                confirmButtonText: 'Aceptar'
            });
            if (this.operacion == "insertar" && response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
            {
                setTimeout(() => {
                    Swal.close();
                }, 2500);
                appContent.cargar_detalle_orden(response.data.id);
            }

            if (this.operacion == "editar" && response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
            {
                setTimeout(() => {
                    Swal.close();
                }, 2500);
            }

            $('#vue-modal-insertar-editar').modal('hide')
            await appContent.cambiar_cantidad_registros();

           this.desbloquear_elemento($("#vue-modal-insertar-editar"));
           this.desbloquear_elemento(document.body);
        },
        validar: function()
        {
            if(this.cliente_elegido == null)
                return toastr.warning("Debe elegir un cliente antes de guardar la orden.");
            if(this.almacen_elegido == null)
                return toastr.warning("Debe elegir un almacén antes de guardar la orden.");
            if(this.status_elegido == null)
                return toastr.warning("Debe elegir un status antes de guardar la orden, se sugiere el estatus de creada.");
            if(this.cuenta_elegida == null)
                return toastr.warning("Debe elegir una forma de pago de la cuenta antes de guardar la orden");
            if(this.fecha_programada_envio == null || this.fecha_programada_envio == '')
                return toastr.warning("Debe elegir una fecha donde se planea o se ha confirmado que se enviará antes de guardar la orden.");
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