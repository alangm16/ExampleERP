axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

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
    data:
    {
        lista_status: [],
        status_elegido: null,

        lista_clientes: [],
        cliente_elegido: null,
        
        lista_tipo_cobro: [],
        tipo_cobro_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        fecha_inicial: null,
        fecha_final: null,

        busqueda:"",
    },
    mounted: function()
    {
        this.get_lista_status();
        this.get_lista_clientes();
        this.get_lista_almacenes();
        this.get_tipos_cobro();        
    },
    methods: 
    {
        
        get_lista_status: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/status_cuentas/');
            this.lista_status = response.data.data;
        },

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
        get_tipos_cobro: async function()
        {                        
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/catalogo_tipos_cuentas/');
            if(response.data.response == "success")
            {                                
                this.lista_tipo_cobro = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },
        
        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_cuentas_x_cobrar();

            desbloquear_elemento('body');
        },

        show_modal_insertar: function ()
        {
            appModalRegistro.set_datos_insertar();
            appModalRegistro.operacion = "insertar";

            $("#modal-titulo").html('Agregar nueva cuenta');
            global_mostrar_modal('vue-modal-insertar-editar');
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data:
    {
        lista_cuentas: [],
        cuenta_elegida: null,

        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,        
    },

    mounted: function()
    {
        this.filtrar_cuentas_x_cobrar();

        //Limpiar la URL para mantener la integridad de la vista (Podríamos modificar en las vistas con post para usar nuevamente el permalink sin dejar rastro de los datos)
        global_id_orden_venta = null;
        let url = new URL(window.location.href);
        url.searchParams.delete('id_orden_venta')
        history.replaceState(null, "", url);
    },
    methods:
    {       
        filtrar_cuentas_x_cobrar: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/cuentas_por_cobrar/?busqueda=${appSearch.busqueda}&cliente=${appSearch.cliente_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&tipo_cuenta=${appSearch.tipo_cobro_elegido??null}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&status=${appSearch.status_elegido}`);
            
            if(response.data.response == "success")
            {                                
                this.lista_cuentas = response.data.data;                        
                this.cantidad_total_registros = parseInt(response.data.NUM_CUENTAS);
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },
    
        agregar_pago_cuenta: function(_id_cuenta, _detallable, _orden, _saldo)
        {                       
            if(_orden)
            {
                if(_detallable == null)
                {                   
                    global_crear_swalfire_funcion_confirmado_y_accion_cancelar("¿Quieres detallar el ingreso?", "<b>ESTA ACCIÓN NO SE PODRÁ DESHACER</b> <br><br><b>Detallar un ingreso</b>  te permitirá determinar qué productos te están pagando respecto a la orden de compra, así como la cantidad de piezas de cada uno. <br>Si decides <b>no detallarlo</b>, el resto de ingresos de la cuenta no se podrán detallar más adelante.", "question", "Sí, quiero detallarlo", "No, gracias",this.ir_agregar_ingreso_detallado,[_id_cuenta],this.show_modal_agregar_pago,[_id_cuenta])                    
                }
                else if(_detallable == "1")
                {
                    this.ir_agregar_ingreso_detallado(_id_cuenta);
                }
                else if(_detallable == "0")
                {
                    this.show_modal_agregar_pago(_id_cuenta,_saldo);
                }
                else
                {
                    global_crear_swalfire_redireccion_general("¡Error inesperado!", "Opción inválida en configuración de detallado de ingresos de la cuenta <br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", "Aceptar", "./?view=nodum_ventas-cuentas-por-cobrar")                    
                }
            }
            else
            {
                this.show_modal_agregar_pago(_id_cuenta, _saldo);
            }           
        },

        ir_agregar_ingreso_detallado: function(_id_cuenta)
        {
            $("#id_cuenta").val(_id_cuenta);
            $('#form-operar-cuenta').attr("action", "./?view=nodum_ventas-agregar-ingreso-detallado");
            document.querySelector('#form-operar-cuenta').submit();
        },

        show_modal_agregar_pago: async function(_id, _saldo)
        {
            
            await appModalAgregarPago.set_datos_insertar(_id, _saldo);            
            global_mostrar_modal('vue-modal-agregar-pago');
        },

        show_modal_editar: function(_id, _status, _cliente, _almacen, _tipo_cuenta, _monto_total, _monto_pagable, _saldo, _orden)
        {            
            appModalRegistro.set_datos_actualizar(_id, _status, _cliente, _almacen, _tipo_cuenta, _monto_total, _monto_pagable, _saldo);
            appModalRegistro.operacion = "editar";
            
            _orden = (_orden === null) ? "Sin orden de compra" : _orden;

            $("#modal-titulo").html('Actualizar cuenta <b>' + _orden + ' (ID: ' + _id +')</b>');
            global_mostrar_modal('vue-modal-insertar-editar');
        },

        revisar_detalle_orden(_id_orden) 
        {            
            $("#id_cuenta").val(_id_orden);
            $('#form-operar-cuenta').attr("action", "./?view=nodum_ventas-detalles-orden-venta");
            document.querySelector('#form-operar-cuenta').submit();
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;            
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_cuentas_x_cobrar();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_cuentas_x_cobrar();
            desbloquear_elemento('body');
        }                   
    }
        
});

var appModalRegistro = new Vue({
    el: '#vue-modal-insertar-editar',
    data:
    {
        id:'',

        lista_clientes: [],
        cliente_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_status: [],
        status_elegido: null,

        lista_tipos_cuentas: [],
        cuenta_elegida: null,
        
        control_numero_archivo: 0,
        monto_total: 0,
        monto_pagable: 0,
        saldo: 0,
        operacion: 'insertar',

    },
    mounted: function()
    {
        this.get_lista_clientes();
        this.get_lista_almacenes();
        this.get_lista_status();
        this.get_lista_tipos_cuentas();
    },
    methods:
    {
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

        get_lista_status: async function()
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/status_cuentas/');
            this.lista_status = response.data.data;  
            
            if(this.operacion == 'editar')
            {
                this.lista_status = this.lista_status.filter((status) => {
                    if(th.status_elegido == 'BORRADOR')
                        return status != "PAGADO";
                    else if(th.status_elegido == 'COMPLETADO')
                        return status == "COMPLETADO";
                    else if(th.status_elegido == 'CANCELADO')
                        return status == "CANCELADO";
                    else if(th.status_elegido == 'PROCESO')
                        return status == "PROCESO";
                    else
                        return status != "BORRADOR" && status != "CANCELADO" && status != "PAGADO";
                });
            }
            else
            {
                this.lista_status = this.lista_status.filter((status) => {
                    return status != "PAGADO";
                });
            }
        },

        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/catalogo_tipos_cuentas/');
            if(response.data.response == "success")
            {                                
                this.lista_tipos_cuentas = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }            
        },
        
        set_datos_actualizar: async function(_id, _status, _cliente, _almacen, _tipo_cuenta, _monto_total, _monto_pagable, _saldo)
        {            
            this.id = _id;
            this.status_elegido = _status;
            this.cliente_elegido = _cliente;
            this.almacen_elegido = _almacen;
            this.cuenta_elegida = _tipo_cuenta;
            this.monto_total = _monto_total;
            this.monto_pagable = _monto_pagable;
            this.saldo = _saldo;            

            await this.get_lista_status();            
        },

        set_datos_insertar: async function()
        {
            this.id = '';
            this.status_elegido = null;
            this.cliente_elegido = null;
            this.almacen_elegido = null;
            this.cuenta_elegida = null;
            this.monto_estimado = null;
            this.monto_total = null;
            this.monto_pagable = null;
            this.saldo = null;
            

            await this.get_lista_status();
        },

        guardar: async function()
        {
            if(this.validar())
                return;
                            
            bloquear_elemento($("#vue-modal-insertar-editar"), '#000000', 0.5, null, 'Procesando orden de compra');
            
            let data =  {
                            ID: this.id,
                            ID_CLIENTE: this.cliente_elegido,
                            ID_ALMACEN: this.almacen_elegido,
                            ID_TIPO: this.cuenta_elegida,
                            MONTO_TOTAL: this.monto_total,
                            MONTO_PAGABLE: this.monto_pagable,
                            STATUS: this.status_elegido,                            
            };          
            
            let response = null;
            const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/ventas/cuenta_por_cobrar/');            

            if(this.operacion == 'insertar')
                response = await axios.post(request_url, data);            
            else if(this.operacion == 'editar')
                response = await axios.put(request_url, data);
            else
                return toastr.error("Operación desconocida");
            
            
            if(response.data.response == "success")
            {                                                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }   

            global_esconder_modal('vue-modal-insertar-editar');
            await appContent.cambiar_cantidad_registros();
            
            desbloquear_elemento($("#vue-modal-insertar-editar"));
            desbloquear_elemento('body');                                
        },

        validar: function()
        {
            let mensaje = null;
            if(this.status_elegido == null)
                return toastr.warning("Debe elegir el status de su cuenta.");
            if(this.cliente_elegido == null)
                return toastr.warning("Debe seleccionar un cliente antes de guardar");
            if(this.cuenta_elegida == null)
                return toastr.warning("Debe elegir una forma de pago para la cuenta");
            if(this.monto_total == null || this.monto_total == '' || parseFloat(this.monto_total) <= 0)
                return toastr.warning("Debe capturar un monto válido");
            
            if(mensaje)
                return toastr.warning(mensaje);

            if(this.operacion == 'editar')
            {
                if(this.monto_pagable == null || this.monto_pagable =='' || isNaN(parseFloat(this.monto_pagable))  || parseFloat(this.monto_pagable) <= 0)
                    return toastr.warning("Capture un valor adecuado para el monto pagable");
            }
        }
    }
});


var appModalAgregarPago = new Vue({
    el: '#vue-modal-agregar-pago',
    data:
    {
        id_cuenta:'',

        monto: 0,
        descripcion: '',

        lista_formas_pago: [],
        forma_pago_elegida: null,

        referencia: '', 
        
        saldo: 0,
    },

    mounted: async function()
    {                
        await this.get_lista_formas_pago();
    },

    methods: {

        get_lista_formas_pago: async function()
        {                        
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/get_tipo_cuentas/');
            if(response.data.response == "success")
            {                                
                this.lista_formas_pago = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },

        set_datos_insertar: function(_id, _saldo)
        {
            this.id_cuenta = _id;
            this.monto = 0;            
            this.saldo =_saldo;            
            this.descripcion = '';
            this.forma_pago_elegida = null,
            this.referencia = '';            
        },

        validar: function()
        {
            if(this.forma_pago_elegida == null)
            {
                toastr.error("Elige un método o forma de pago");
                return false;
            }
            if(this.monto == null || this.monto =='' || isNaN(parseFloat(this.monto)) || parseFloat(this.monto) <= 0)
            {
                toastr.error("Ingresa una cantidad válida");
                return false;
            }
            const cuenta_seleccionada = appContent.lista_cuentas.find(cuenta => cuenta.ID === this.id_cuenta);
            let saldo_actual = cuenta_seleccionada.SALDO;
            if (parseFloat(saldo_actual) < parseFloat(this.monto))
            {
                toastr.error("El monto es mayor al total por cobrar");                
                return false;
            }

            return true;
        },    

        guardar: async function()
        {                    
            if(!this.validar())
            {
                return;
            }

            bloquear_elemento('body', '#000000', 0.7, null, null);
            
            let data =  {                                    
                ID_CUENTA_POR_COBRAR: this.id_cuenta,
                MONTO: this.monto,
                DESCRIPCION: this.descripcion,
                FORMA: this.forma_pago_elegida,
                REFERENCIA: this.referencia,                                                    
            };
            
            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/agregar_cobro_a_cuenta/', data)

            if(response.data.response == "success")
            {                                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }


            global_esconder_modal('vue-modal-agregar-pago');
            await appContent.cambiar_cantidad_registros();
            desbloquear_elemento('body');
        }
    }
});