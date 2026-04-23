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
        almacen:""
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
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            }             
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_almacenes/');

            if(response.data.response == "success")
            {
                this.lista_almacenes = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            } 
        },

        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_ordenes_salida();

            desbloquear_elemento('body');
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_ordenes: [],

        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,

        pagina_actual: 1,
        cantidad_registros_elegida: 25,
        cantidad_total_registros: 0
    },
    mounted: function(){
        this.get_total_resultados();
        this.filtrar_ordenes_salida();        
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/ordenes_venta/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&busqueda=' + appSearch.busqueda + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.data.NUM_ORDENES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;

        },

        filtrar_ordenes_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/ordenes_venta/?cliente=${appSearch.cliente_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ordenes = response.data.data.data;
        },

        show_modal_editar: function(_orden)
        {
            //console.log(_orden);
            appModalRegistro.set_datos_actualizar(_orden);

            $("#modal-titulo").html('Editar orden de venta');
            global_mostrar_modal('vue-modal-editar');
        },

        revisar_detalle_orden: function(_id_orden)
        {
            $("#id_orden_venta").val(_id_orden);
            $('#form-cargar-detalle-salida').attr("action", "./?view=nodum_ventas-vista-individual-orden");
            document.querySelector('#form-cargar-detalle-salida').submit();
        },
        
        editar_productos: function(_id_orden)
        {
            $("#id_orden_venta").val(_id_orden);
            $('#form-cargar-detalle-salida').attr("action", "./?view=nodum_ventas-ordenes-editar-productos");
            document.querySelector('#form-cargar-detalle-salida').submit();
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
            await this.filtrar_ordenes_salida();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes_salida();
            desbloquear_elemento(document.body);
        },        
        swal_cancelar_orden: async function (_id, _codigo_interno)
        {
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas cancelar esta orden de venta?", "El status de la orden con CÓDIGO: <strong> " + _codigo_interno + "</strong> cambiará a <strong>CANCELADA</strong> y solo podrá ser rechazada.", "warning", "Sí, deseo cancelarla", this.cancelar_orden,[_id, _codigo_interno]);    
        },
        cancelar_orden: async function (_id) 
        {
            let th = this;
            bloquear_elemento('body', '#000000', 0.7, null, null);
            let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/ventas/cancelar/orden_venta/?_id=' + _id);

            if(response.data.response == "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
                setTimeout(() => {
                        Swal.close();
                        }, 2500);
            }

            desbloquear_elemento('body');
            await th.cambiar_cantidad_registros();
        },

        confirmar_orden: async function (_id, _codigo_interno)
        {
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas confirmar esta orden de venta?", "El status de la orden con CÓDIGO: <strong> " + _codigo_interno + "</strong> cambiará a <strong>CONFIRMADA</strong> y solo podrá ser rechazada.", "warning", "Sí, deseo confirmarla", this.actualizar_orden,[_id]);    
        },

        actualizar_orden: async function (_id) 
        {
            let th = this;
            bloquear_elemento('body', '#000000', 0.7, null, null);
            let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/ventas/confirmar/orden_venta/?_id=' + _id);

            if(response.data.response == "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
                setTimeout(() => {
                        Swal.close();
                        }, 2500);
            }

            desbloquear_elemento('body');
            await th.cambiar_cantidad_registros();
        } 
    }
});

var appModalRegistro = new Vue({
    el: '#vue-modal-editar',
    data: {
        id:'',
        codigo_interno: '',

        lista_clientes: [],
        cliente_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        agente_elegido: null,
        lista_agentes: [],

        status_elegido: null,
        almacen_anterior: null,

        lista_tipos_cuentas: [],
        cuenta_elegida: null,

        fecha_programada_envio: null,
        fecha_estimada_llegada: null,
        fecha_recepcion: null,
        comentarios: null,
    },
    
    mounted: function () {
        this.get_lista_clientes();
        this.get_lista_almacenes();
        this.get_lista_tipos_cuentas();        
        this.get_lista_agentes();
    },
    methods: {   
        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_clientes/');
            this.lista_clientes = response.data.data;
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_almacenes/');
            this.lista_almacenes = response.data.data;
        },

        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/catalogo_tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },
        
        get_lista_agentes: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_agentes_ventas/');
            this.lista_agentes = response.data.data;
            //console.log(this.lista_agentes);
        },
        
        set_datos_actualizar: async function(_orden)
        {   
            console.log(_orden.ID_AGENTE);                              
            this.id = _orden.ID;
            this.codigo_interno = _orden.CODIGO;                       
            this.agente_elegido = _orden.ID_AGENTE ? _orden.ID_AGENTE : '';                
            this.cliente_elegido = _orden.ID_CLIENTE;
            this.almacen_elegido = _orden.ID_ALMACEN;
            this.almacen_anterior = _orden.ID_ALMACEN;       
            this.status_elegido = _orden.STATUS;        
            this.fecha_programada_envio = _orden.PROGRAMADO;
            this.fecha_estimada_llegada = _orden.ESTIMADO_LLEGADA;
            this.fecha_recepcion = _orden.RECIBIDO;
            this.cuenta_elegida = _orden.TIPO_INTENCION_PAGO;
            this.comentarios = _orden.COMENTARIOS;            
        },

        guardar: async function()
        {            
            if(this.validar())
                return;
                
            if(this.status_elegido !== 'CREADA' && this.almacen_elegido !== this.almacen_anterior)
                return toastr.warning("Solo puede modificar el almacén si la orden está en estado 'CREADA'.");

            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento($("#vue-modal-editar"), '#000000', 0.5, 'primary', 'Procesando orden de venta');
            
            const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/ventas/actualizar/orden_venta/');

            let data =  {
                            ID: this.id,
                            ID_CLIENTE: this.cliente_elegido,
                            ID_ALMACEN_SALIDA: this.almacen_elegido,
                            ID_AGENTE: this.agente_elegido,
                            CODIGO_INTERNO: this.codigo_interno,
                            FECHA_PROGRAMADA_ENVIO:  this.fecha_programada_envio == null ||  this.fecha_programada_envio == ''? null :  this.fecha_programada_envio,
                            FECHA_ESTIMADA_LLEGADA: this.fecha_estimada_llegada == null ||  this.fecha_estimada_llegada == ''? null :  this.fecha_estimada_llegada,
                            FECHA_RECEPCION: this.fecha_recepcion == null ||  this.fecha_recepcion == ''? null :  this.fecha_recepcion,
                            STATUS: this.status_elegido,
                            TIPO_INTENCION_PAGO: this.cuenta_elegida,
                            COMENTARIOS: this.comentarios
            };    

            let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/ventas/actualizar/orden_venta/', data);
            if(response.response == "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
                setTimeout(() => {
                    Swal.close();
                }, 2500);
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Aceptar');
            }

            global_esconder_modal('vue-modal-editar');
            await appContent.cambiar_cantidad_registros();

            desbloquear_elemento($("#vue-modal-editar"));
            desbloquear_elemento('body');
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
        }
    }
});