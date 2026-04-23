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
        busqueda: "",
        lista_almacenes_origen: [],
        almacen_origen_elegido: null,

        lista_almacenes_destino: [],
        almacen_destino_elegido: null,

        tipo_ordenes:[
                        {CODIGO: 1, NOMBRE: "POR RECIBIR"},
                        {CODIGO: 2, NOMBRE: "POR ENVIAR"}
                     ],
        tipo_orden_elegida: null,

        fecha_inicial: null,
        fecha_final: null,

        permiso_concedido: false
    },
    mounted: async function () {
        let th = this;
        this.get_permiso_acceso();
        this.get_lista_almacenes_origen();
        this.get_lista_almacenes_destino();
    },
    methods: {
        cambiar_permiso: function(_boolean)
        {
            this.permiso_concedido = _boolean;
            appContent.permiso_concedido = this.permiso_concedido;
            appModalRegistro.permiso_concedido = this.permiso_concedido;
        },

        get_permiso_acceso: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/ordenes_traslado/permiso_acceso/vista_general/');
            appSearch.cambiar_permiso(response.data.response == "success");

            if(!this.permiso_concedido)
            {

                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./";
                    window.history.pushState(null, null, "./");
                });
            }
        },

        get_lista_almacenes_origen: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/almacenes_x_usuario/');
            if(response.data.response == "success")
            {
                this.lista_almacenes_origen = response.data.data;
            }
            else
            {
                appSearch.cambiar_permiso(false);
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./";
                    window.history.pushState(null, null, "./");
                });
            }
            
        },

        get_lista_almacenes_destino: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            if(response.data.response == "ok")
            {
                this.lista_almacenes_destino = response.data.data;
            }
            else
            {
                appSearch.cambiar_permiso(false);
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./";
                    window.history.pushState(null, null, "./");
                });
            }
        },

        buscar: async function()
        {
            appContent.cambiar_cantidad_registros();
        },

        show_modal_insertar: function ()
        {
            appModalRegistro.set_datos_insertar();
            appModalRegistro.operacion = "insertar";

            $("#modal-titulo").html('Agregar orden de traslado');
            $("#vue-modal-insertar-editar").modal('show');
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


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_ordenes: [],
        orden_elegida: null,

        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,

        permiso_concedido: false
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

        await this.get_total_resultados(null, null, null, null, null, null);
        await this.filtrar_ordenes_traslado();
        
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/ordenes_traslado/?busqueda=' + appSearch.busqueda + '&tipo_ordenes=' + appSearch.tipo_orden_elegida + '&almacen_origen=' + appSearch.almacen_origen_elegido + '&almacen_destino=' + appSearch.almacen_destino_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);

            if(response.data.response == "success")
            {
                this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
            }
            else
            {
                appSearch.cambiar_permiso(false);
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./";
                    window.history.pushState(null, null, "./");
                });
            }
            
        },

        filtrar_ordenes_traslado: async function()
        {
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/ordenes_traslado/?busqueda=' + appSearch.busqueda + '&tipo_ordenes=' + appSearch.tipo_orden_elegida + '&almacen_origen=' + appSearch.almacen_origen_elegido + '&almacen_destino=' + appSearch.almacen_destino_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);

            if(response.data.response == "success")
            {
                this.lista_ordenes = response.data.data;
            }
            else
            {
                appSearch.cambiar_permiso(false);
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./";
                    window.history.pushState(null, null, "./");
                });
            }
        },

        show_modal_editar: function(_orden)
        {
            appModalRegistro.set_datos_actualizar(_orden);
            appModalRegistro.operacion = "editar";

            $("#modal-titulo").html('Actualizar orden de traslado');
            $("#vue-modal-insertar-editar").modal('show');
        },

        eliminar_orden: async function(_id, _codigo_interno)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar esta orden de traslado?",
                html: "Esta acción no se puede deshacer y la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno 
                        + "</strong> no podrá ser recuperada. Al eliminarla, aceptas ser responsable de lo consecuente y de todos los procesos que se desencadenan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(async function(result)
            {
                if (result.value)
                {
                    appSearch.bloquear_elemento('body', '#000000', 0.5, 'primary', 'eliminación');

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/?ID_ORDEN='+_id);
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
                    appContent.cambiar_cantidad_registros();
                    
                    appSearch.desbloquear_elemento('body');          
                }
            });
        },

        cancelar_orden: async function(_id, _codigo_interno)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas cancelar esta orden de traslado?",
                html: "Esta acción no se puede deshacer y la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " 
                        + _codigo_interno + "</strong> no podrá ser utilizada nuevamente. Al cancelarla, aceptas ser responsable de lo consecuente y de todos los procesos que se desencadenan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo cancelarla"
            }).then(async function(result)
            {
                if (result.value)
                {
                    appSearch.bloquear_elemento('body', '#000000', 0.5, 'primary', 'eliminación');

                    let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/cancelar/?ID_ORDEN='+_id);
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
                    appContent.cambiar_cantidad_registros();
                    
                    appSearch.desbloquear_elemento('body');          
                }
            });
        },

        confirmar_orden: async function(_id, _codigo_interno)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas confirmar esta orden de traslado?",
                html: "Esta acción no se puede deshacer y la orden con ID: <strong>" + _id + "</strong> y CODIGO: <strong> " + _codigo_interno + "</strong> no podrá retroceder en su status ni ser modificada",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo confirmar"
            }).then(async function(result)
            {
                if (result.value)
                {
                    appSearch.bloquear_elemento('body', '#000000', 0.5, 'primary', 'eliminación');

                    let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/confirmar/?ID_ORDEN='+_id);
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
                    appContent.cambiar_cantidad_registros();
                    
                    appSearch.desbloquear_elemento('body');          
                }
            });
        },

        revisar_detalle_orden: function(_id_orden)
        {
            $("#id_orden_traslado").val(_id_orden);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-vista-individual-orden-traslado");
            document.querySelector('#form-operaciones-externas').submit();
        },

        id_dar_salida: function(_id_orden)
        {
            $("#id_orden_traslado").val(_id_orden);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-enviar-orden-traslado");
            document.querySelector('#form-operaciones-externas').submit();
        },

        ir_dar_entrada: function(_id_orden)
        {
            $("#id_orden_traslado").val(_id_orden);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-recibir-orden-traslado");
            document.querySelector('#form-operaciones-externas').submit();
        },

        cargar_detalle_productos: function(_id_orden)
        {
            $("#id_orden_traslado").val(_id_orden);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-cargar-detalle-orden-traslado");
            document.querySelector('#form-operaciones-externas').submit();
        },

        ir_dar_entrada: function(_id_orden)
        {
            $("#id_orden_traslado").val(_id_orden);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-recibir-orden-traslado");
            document.querySelector('#form-operaciones-externas').submit();
        },

        ir_dar_salida: function(_id_orden)
        {
            $("#id_orden_traslado").val(_id_orden);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-enviar-orden-traslado");
            document.querySelector('#form-operaciones-externas').submit();
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
            await this.filtrar_ordenes_traslado(appSearch.proveedor_elegido, appSearch.almacen_elegido, appSearch.fecha_inicial, appSearch.fecha_final);
        },

        cambiar_cantidad_registros: async function()
        {
            appSearch.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_ordenes_traslado();
            appSearch.desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            appSearch.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes_traslado();
            appSearch.desbloquear_elemento('body');
        },
    }
        
});

var appModalRegistro = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        id:'',
        codigo_interno: null,

        lista_almacenes_origen: [],
        almacen_origen_elegido: null,

        lista_almacenes_destino: [],
        almacen_destino_elegido: null,

        status: null,
        fecha_planificada_envio: null,
        fecha_programada_recepcion: null,
        comentarios: null,

        usuario_creacion: null,
        fecha_creacion: null,
        fecha_enviado: null,
        usuario_envio: null,
        fecha_recibido: null,
        usuario_recepcion: null,

        detalle_cargado: null,
        operacion: 'insertar',

        permiso_concedido: false,
    },
    
    mounted: function () {
        this.get_lista_almacenes_origen();
        this.get_lista_almacenes_destino();
    },
    methods: {
        get_lista_almacenes_origen: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/almacenes_x_usuario/');
            if(response.data.response == "success")
            {
                this.lista_almacenes_origen = response.data.data;
            }
            else
            {
                appSearch.cambiar_permiso(false);
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./";
                    window.history.pushState(null, null, "./");
                });
            }
            
        },

        get_lista_almacenes_destino: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            if(response.data.response == "ok")
            {
                this.lista_almacenes_destino = response.data.data;
            }
            else
            {
                appSearch.cambiar_permiso(false);
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./";
                    window.history.pushState(null, null, "./");
                });
            }
        },
        
        set_datos_actualizar: function(_orden)
        {
            this.id = _orden.ID;
            this.codigo_interno = _orden.CODIGO_INTERNO;
            this.almacen_origen_elegido = _orden.ID_ALMACEN_ORIGEN;
            this.almacen_destino_elegido = _orden.ID_ALMACEN_DESTINO;
            this.status = _orden.NOMBRE_STATUS;
            this.fecha_planificada_envio = _orden.FECHA_PROGRAMADA_ENVIO;
            this.fecha_programada_recepcion = _orden.FECHA_ESTIMADA_RECEPCION;
            this.comentarios = _orden.COMENTARIOS;
            this.usuario_creacion = _orden.NOMBRE_USUARIO_CREACION;
            this.fecha_creacion = _orden.FECHA_CREACION;
            this.fecha_enviado = _orden.FECHA_ENVIADO;
            this.usuario_envio = _orden.NOMBRE_USUARIO_ENVIO;
            this.fecha_recibido = _orden.FECHA_RECIBIDO;
            this.usuario_recepcion = _orden.NOMBRE_USUARIO_RECEPCION;
            this.detalle_cargado = _orden.DETALLE_CARGADO;
        },

        set_datos_insertar: function()
        {
            this.id = '';
            this.codigo_interno = null;
            this.almacen_origen_elegido = null;
            this.almacen_destino_elegido = null;
            this.status = 'CREADA';
            this.fecha_planificada_envio = null;
            this.fecha_programada_recepcion = null;
            this.comentarios = null;
            this.usuario_creacion = null;
            this.fecha_creacion = null;
            this.fecha_enviado = null;
            this.usuario_envio = null;
            this.fecha_recibido = null;
            this.usuario_recepcion = null;
            this.detalle_cargado = null;
        },

        guardar: async function()
        {
            if(this.validar())
                return;
                
            appSearch.bloquear_elemento('body', '#000000', 0.7, null, null);
            appSearch.bloquear_elemento($("#vue-modal-insertar-editar"), '#000000', 0.5, 'primary', 'Procesando orden de traslado');

            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/');

            let data =  {
                            ID: this.id,
                            ID_ALMACEN_ORIGEN: this.almacen_origen_elegido,
                            ID_ALMACEN_DESTINO: this.almacen_destino_elegido,
                            FECHA_PROGRAMADA_ENVIO: this.fecha_planificada_envio,
                            FECHA_ESTIMADA_RECEPCION: this.fecha_programada_recepcion,
                            COMENTARIOS: this.comentarios,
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

            if (this.operacion == "insertar" && response.data.response == "success") 
            {
                setTimeout(() => {
                    Swal.close();
                }, 2000);
                appContent.cargar_detalle_productos(response.data.data.ID_ORDEN);
            }
            if (this.operacion == "editar" && response.data.response == "success") 
            {
                setTimeout(() => {
                    Swal.close();
                }, 1500);
            }

            $('#vue-modal-insertar-editar').modal('hide')
            await appContent.filtrar_ordenes_traslado();

            appSearch.desbloquear_elemento($("#vue-modal-insertar-editar"));
            appSearch.desbloquear_elemento('body');
        },

        validar: function()
        {
            if(this.almacen_origen_elegido == null)
                return toastr.warning("Debes elegir un almacén de origen");
            if(this.almacen_destino_elegido == null)
                return toastr.warning("Debes elegir un almacén de destino.");
            if(this.almacen_origen_elegido == this.almacen_destino_elegido)
                return toastr.warning("El almacén de origen y destino no pueden ser iguales");
        },

       
    }
});