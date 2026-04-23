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
        lista_proveedores: [],
        proveedor_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
        almacen:"",
        todas_almacens:[]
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
            appModalRegistro.bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_ordenes_entrada();

            appModalRegistro.desbloquear_elemento('body');
        },

        show_modal_insertar: function ()
        {
            appModalRegistro.set_datos_insertar();
            appModalRegistro.status_elegido = "CREADA";
            appModalRegistro.change_status();
            appModalRegistro.operacion = "insertar";

            $("#modal-titulo").html('Agregar orden de compra');
            $("#vue-modal-insertar-editar").modal('show');
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_ordenes: [],
        orden_elegida: null,
        flujo_orden: "",

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

        //Carga inicial de datos
        await this.get_total_resultados();
        await this.filtrar_ordenes_entrada();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/ordenes/entrada/?proveedor=' + appSearch.proveedor_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_ordenes_entrada: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/ordenes/entrada/?proveedor=${appSearch.proveedor_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ordenes = response.data.data;
            this.flujo_orden = response.data.FLUJO_ORDEN_COMPRA.VALOR;
            //mostrar un sweet alert del mensaje de error
            if(response.data.response == "error")
            {
                Swal.fire({
                    title: response.data.data.title,
                    html: response.data.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Aceptar'
                });
            }
        },

        show_modal_editar: function(_id, _codigo_interno, _proveedor, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios)
        {
            appModalRegistro.set_datos_actualizar(_id, _codigo_interno, _proveedor, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios);
            appModalRegistro.operacion = "editar";

            $("#modal-titulo").html('Actualizar orden de compra');
            $("#vue-modal-insertar-editar").modal('show');
        },

        confirmar_orden: async function (_id, _codigo_interno, _proveedor, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios, _detalle_cargado)
        {
            const result = await Swal.fire({
                title: "¿Estás seguro qué deseas confirmar esta orden de compra?",
                html: "El status de la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno + "</strong> cambiará a <strong>CONFIRMADA</strong> y solo podra ser rechazada",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo confirmarla",
                allowOutsideClick: false,
                allowEscapeKey: true
            });
            
            // Verificar si el usuario confirmó la acción
            if (!result.isConfirmed) {
                // El usuario canceló, cerró o presionó ESC, salimos de la función
                return;
            }

            // Mostrar loading mientras procesa
            Swal.fire({
                title: 'Procesando',
                html: 'Confirmando orden de compra...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/compras/orden_entrada/confirmar/?id_orden=' + _id);

            Swal.close();
            
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');

            if (response.data.response == "success") 
            {
                setTimeout(() => {
                    Swal.close();
                }, 1500);
            }

            await this.filtrar_ordenes_entrada();
            await this.get_total_resultados();
        },
        
        rechazar_orden: async function (_id, _codigo_interno)
        {
            const result = await Swal.fire({
                title: "¿Estás seguro qué deseas rechazar esta orden de venta?",
                html: "El status de la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno + "</strong> cambiará a <strong>RECHAZADA</strong> y esta acción no se puede deshacer",
                icon: "warning",
                input: 'textarea',
                inputPlaceholder: 'Escribe aquí el motivo de rechazo...',
                inputAttributes: {
                'aria-label': 'Escribe aquí el motivo de rechazo...'
                },
                showCancelButton: true,
                confirmButtonText: "Si, deseo rechazarla",
                allowOutsideClick: false,
                allowEscapeKey: true
            });
            
            // Verificar si el usuario confirmó la acción
            if (!result.isConfirmed) {
                // El usuario canceló, cerró o presionó ESC, salimos de la función
                return;
            }

            // Mostrar loading mientras procesa
            Swal.fire({
                title: 'Procesando',
                html: 'Rechazando orden de compra...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/compras/orden_entrada/rechazar/?id_orden=' + _id + '&COMENTARIOS_RECHAZADA=' + result.value);

            Swal.close();
            
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');

            if (response.data.response == "success") 
            {
                setTimeout(() => {
                    Swal.close();
                }, 1500);
            }

            await this.filtrar_ordenes_entrada();
            await this.get_total_resultados();  
        },

        completar_orden: async function (_id, _codigo_interno, _proveedor, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios)
        {
            const result = await Swal.fire({
                title: "¿Estás seguro qué deseas completar esta orden de compra?",
                html: "El status de la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno + "</strong> cambiará a <strong>COMPLETADA</strong> y esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo completarla",
                allowOutsideClick: false,
                allowEscapeKey: true
            });
            
            // Verificar si el usuario confirmó la acción
            if (!result.isConfirmed) {
                // El usuario canceló, cerró o presionó ESC, salimos de la función
                return;
            }

            // Mostrar loading mientras procesa
            Swal.fire({
                title: 'Procesando',
                html: 'Completando orden de compra...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/compras/orden_entrada/completar/?id_orden=' + _id);

            Swal.close();
            
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');

            if (response.data.response == "success") 
            {
                setTimeout(() => {
                    Swal.close();
                }, 1500);
            }

            await this.filtrar_ordenes_entrada();
            await this.get_total_resultados();
        },

        eliminar_orden: async function(_id, _codigo_interno)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar esta orden de compra?",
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
                        message: 'Procesando orden de compra',
                    });

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/?ID='+_id, data);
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
            $("#id_orden_entrada").val(_id_orden);
            $('#form-cargar-detalle').attr("action", "./?view=kubotix_compras-vista-individual-orden");
            document.querySelector('#form-cargar-detalle').submit();
        },

        cargar_detalle_orden: function(_id_orden)
        {
            $("#id_orden_entrada").val(_id_orden);
            $('#form-cargar-detalle').attr("action", "./?view=kubotix_compras-detalle-orden-entrada");
            document.querySelector('#form-cargar-detalle').submit();
        },

        cargar_detalle_orden_excel: function(_id_orden)
        {
            $("#id_orden_entrada").val(_id_orden);
            $('#form-cargar-detalle').attr("action", "./?view=kubotix_compras-carga-masiva-ordenes");
            document.querySelector('#form-cargar-detalle').submit();
        },

        abrir_modal_wizard: function()
        {
            $("#vue-modal-wizard").modal('show');
        },

        opciones_cargar_detalle: function(_id_orden) {
            Swal.fire({
                title: '¿Cómo deseas agregar la ODC?',
                html: '<strong>Selecciona una opción:</strong>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sistema',
                cancelButtonText: 'Excel'
            }).then((result) => {
                if (result.isConfirmed){
                    this.cargar_detalle_orden(_id_orden);
                }
                else if (result.dismiss === Swal.DismissReason.cancel){
                    this.cargar_detalle_orden_excel(_id_orden);
                }
            });
        },

        dar_entrada: function(_id_orden)
        {
            $("#id_orden_entrada").val(_id_orden);
            $('#form-cargar-detalle').attr("action", "./?view=kubotix_compras-editar-productos-ord-compra");
            document.querySelector('#form-cargar-detalle').submit();
        },
        
        realizar_devolucion_orden: function(_id_orden)
        {
            $("#id_orden_entrada").val(_id_orden);
            $('#form-cargar-detalle').attr("action", "./?view=kubotix_compras-cargar-detalle-productos-devolucion");
            document.querySelector('#form-cargar-detalle').submit();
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
            await this.filtrar_ordenes_entrada();
            appModalRegistro.desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p){
            appModalRegistro.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes_entrada();
            appModalRegistro.desbloquear_elemento(document.body);
        },
    }
        
});

var appModalRegistro = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        id:'',
        codigo_interno: '',

        lista_proveedores: [],
        proveedor_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_status: [],
        status_elegido: null,
        status_selected: "",

        lista_tipos_cuentas: [],
        cuenta_elegida: null,
        
        fecha_solicitud: null,
        fecha_programada_recepcion: null,
        fecha_recepcion: null,
        hora_recepcion: null,


        comentarios: null,
        comentariosRechazada: null,
        detalle_cargado: 0,
        operacion: 'insertar',
    },
    
    mounted: function () {
        this.get_lista_proveedores();
        this.get_lista_almacenes();
        this.get_lista_status();
        this.get_lista_tipos_cuentas();
    },
    computed: {
        deshabilitarInputModal() 
        {
            // Si la operación es editar y si alguna orden está completada o rechazada, se deshabilitan los inputs
            if (this.operacion == 'editar' && this.status_selected.NOMBRE == 'COMPLETADA' || this.status_selected.NOMBRE == 'RECHAZADA') 
            {
                return true;
            } 
            else
            {
                return false;
            }
        }
    },
    methods: {
        change_status: async function(){
            this.status_selected = this.lista_status.find(element => element.NOMBRE == this.status_elegido);
        },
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

        get_lista_status: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/lista/status_ordenes/');
            this.lista_status = response.data.data;
        },

        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/catalogo_tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },
        
        set_datos_actualizar: async function(_id, _codigo_interno, _proveedor, _almacen, _status, _fecha_solicitud, _fecha_programada_recepcion, _fecha_recepcion, _tipo_cuenta, _comentarios, _detalle_cargado)
        {
            this.id = _id;
            this.codigo_interno = _codigo_interno;
            this.proveedor_elegido = _proveedor;
            this.almacen_elegido = _almacen;
            this.status_elegido = _status;
            await this.change_status();
            this.cuenta_elegida = _tipo_cuenta;
            this.comentarios = _comentarios;
            this.detalle_cargado = _detalle_cargado;
            
            this.fecha_solicitud = _fecha_solicitud;
            this.fecha_programada_recepcion = _fecha_programada_recepcion;

            if(_fecha_recepcion != null)
            {
                let partes_fecha = _fecha_recepcion.split(" ");
                this.fecha_recepcion = partes_fecha[0];
                partes_fecha = partes_fecha[1].split(":");
                this.hora_recepcion = partes_fecha[0] + ":" + partes_fecha[1];
            }
            else
            {
                this.fecha_recepcion = null;
                this.hora_recepcion = null;
            }
        },

        set_datos_insertar: function()
        {
            this.id = '';
            this.codigo_interno = '';
            this.proveedor_elegido = null;
            this.almacen_elegido = null;
            this.status_elegido = null;
            this.cuenta_elegida = null;
            this.status_selected= "";

            this.fecha_solicitud = null;
            this.fecha_programada_recepcion = null;
            this.fecha_recepcion = null;
            this.hora_recepcion = null;
            this.comentarios = null;
        },
        cargar_detalle_orden: function(_id_orden)
        {
            $("#id_orden_entrada").val(_id_orden);
            $('#form-cargar-detalle').attr("action", "./?view=kubotix_compras-detalle-orden-entrada");
            document.querySelector('#form-cargar-detalle').submit();
        },
        abrir_modal_wizard: function()
        {
            $("#vue-modal-wizard").modal('show');
        },

        guardar: async function()
        {
            let th = this;
            if(this.validar())
                return;
                
            this.bloquear_elemento(document.body, '#000000', 0.7, null, null);
            this.bloquear_elemento($("#vue-modal-insertar-editar"), '#000000', 0.5, 'primary', 'Procesando orden de compra');

            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/');
            let fecha_recibido = this.fecha_recepcion == null ||  this.fecha_recepcion == ''? null :  this.fecha_recepcion;
  
            if(fecha_recibido != null)
            {
                fecha_recibido += (this.hora_recepcion == null ||  this.hora_recepcion == ''? " 00:00:00" : " " + this.hora_recepcion + ":00");
            }

            let data =  {
                            ID: this.id,
                            ID_PROVEEDOR: this.proveedor_elegido,
                            ID_ALMACEN_ENTRADA: this.almacen_elegido,
                            CODIGO_INTERNO: this.codigo_interno,
                            FECHA_SOLICITUD:  this.fecha_solicitud == null ||  this.fecha_solicitud == ''? null :  this.fecha_solicitud,
                            FECHA_PROGRAMADA_RECEPCION: this.fecha_programada_recepcion == null ||  this.fecha_programada_recepcion == ''? null :  this.fecha_programada_recepcion,
                            FECHA_RECIBIDO: fecha_recibido,
                            STATUS: this.status_selected.ID,
                            TIPO_INTENCION_PAGO: this.cuenta_elegida,
                            COMENTARIOS: this.comentarios,
                            COMENTARIOS_RECHAZADA: this.comentariosRechazada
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
                }).then(async function(result)
                {
                    if (result.isConfirmed)
                    {            
                        if(th.detalle_cargado == 0)
                            appContent.opciones_cargar_detalle(response.data.id);
                    }
                }
            );
            if (this.operacion == "editar" && response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
            {
                setTimeout(() => {
                    Swal.close();
                }, 1500);
            }

            $('#vue-modal-insertar-editar').modal('hide')
            await appContent.cambiar_cantidad_registros();

            this.desbloquear_elemento($("#vue-modal-insertar-editar"));
            this.desbloquear_elemento(document.body);
        },

        validar: function()
        {
            if(this.proveedor_elegido == null)
                return toastr.warning("Debe elegir un proveedor antes de guardar la orden.");
            if(this.almacen_elegido == null)
                return toastr.warning("Debe elegir un almacén antes de guardar la orden.");
            if(this.status_elegido == null)
                return toastr.warning("Debe elegir un status antes de guardar la orden, se sugiere el estatus de creada.");
            if(this.cuenta_elegida == null)
                return toastr.warning("Debe elegir una forma de pago de la cuenta antes de guardar la orden");
            if(this.fecha_solicitud == null || this.fecha_solicitud == '')
                return toastr.warning("Debe elegir una fecha de solicitud antes de guardar la orden.");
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



