axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: "",
        total_de_resultados: "",
    },
    methods: {
        show_modal_insertar: function ()
        {
            appModal.limpiar_campos();
            appModal.operacion = "insertar";
            $("#modal-titulo").html('Nuevo permiso');
            global_mostrar_modal('vue-modal-insertar-editar');
        },

        ejecutar_busqueda: function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appContent.cambiar_cantidad_registros();
            desbloquear_elemento('body');
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,

        empleado_id: '',
        almacen_id: '',

        permisos: [],
    },
    mounted: function(){
        this.get_total_resultados();
        this.filtrar_permisos();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/permisos_traslado/?busqueda=${appSearch.busqueda}`);
            this.cantidad_total_registros = parseInt(response.data.NUM);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_permisos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/permisos_traslado/?busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.permisos = response.data.data;
        },

        ir_inicio_permisos: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio_permisos();
            await this.filtrar_permisos();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_permisos();
            desbloquear_elemento('body');
        },

        show_modal_editar: function(almacen_id, empleado_id, permiso_traslado)
        {
            appModal.limpiar_campos();
            appModal.id_almacen = almacen_id;
            appModal.id_empleado = empleado_id;
            appModal.permiso_traslado = permiso_traslado == 1;
            appModal.operacion = "editar";

            const almacen = appModal.almacenes.find(a => a.ID == almacen_id);
            const empleado = appModal.empleados.find(e => e.ID == empleado_id);

            const nombre_almacen = almacen ? almacen.NOMBRE_ALMACEN : "Almacén";
            const nombre_empleado = empleado ? empleado.NOMBRE : "Empleado";


            $("#modal-titulo").html(`Actualizar permiso: ${nombre_empleado} - ${nombre_almacen}`);
            global_mostrar_modal('vue-modal-insertar-editar');
        },

        eliminar_permiso: async function(empleado_id, almacen_id)
        {
            this.empleado_id = appModal.empleados.find(e => e.ID == empleado_id);
            this.almacen_id = appModal.almacenes.find(a => a.ID == almacen_id);

            const nombre_empleado = this.empleado_id ? this.empleado_id.NOMBRE : "Empleado";
            const nombre_almacen = this.almacen_id ? this.almacen_id.NOMBRE_ALMACEN : "Almacén";

            const id_almacen = this.almacen_id ? this.almacen_id.ID : "ID Almacén";
            const id_empleado = this.empleado_id ? this.empleado_id.ID : "ID Empleado";

            let th = this;
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas eliminar este permiso?", 
                `Esta acción marcará como archivado el permiso de traslado para ${nombre_empleado} en el almacén ${nombre_almacen}. Esta acción no se puede deshacer.`,
                "warning", "Sí, deseo eliminarlo",
                
                async function() {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Eliminando permiso');

                    let response = await axios.put(GLOBAL_APISERVER + `/private/kubotix/inventario/delete_permisos_traslado/?ID_ALMACEN=${id_almacen}&ID_EMPLEADO=${id_empleado}`);
                    //console.log(id_almacen, id_empleado, response.data);
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                    th.cambiar_cantidad_registros();
                    
                    desbloquear_elemento('body');    
                }
            );
        },

        formatear_fecha: function(fecha)
        {
            if(fecha == null || fecha == undefined)
                return "Sin fecha";
            let date = new Date(fecha);
            return date.toLocaleDateString('es-MX', { year: 'numeric', month: '2-digit', day: '2-digit' });
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        id_almacen: "",
        id_empleado: "",
        permiso_traslado: "",
        operacion: 'insertar',

        almacenes: [],
        empleados: []
    },
    mounted: function(){
        this.get_almacenes();
        this.get_empleados();
    },
    methods: {
        validar: function()
        {
            let mensaje = [];
            if(!this.id_almacen)
            {
                mensaje.push("Debe seleccionar un almacén");
            }
            if(!this.id_empleado)
            {
                mensaje.push("Debe seleccionar un empleado");
            }
            if(mensaje.length > 0)
            {
                let string_mensaje = "<strong>Por favor, corrija los siguientes campos:</strong><br> " + mensaje.map(error => ` - ${error}<br>`).join('');
                toastr.warning(string_mensaje);
                return true;
            }
            return false;
        },

        get_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            this.almacenes = response.data.data;
        },

        get_empleados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_empleados/');
            this.empleados = response.data.data;
        },

        limpiar_campos: function(){
            this.id_almacen = "";
            this.id_empleado = "";
            this.permiso_traslado = "";
        },

        guardar_lista: async function(){
            var th = this;
            if(this.validar())
                return;
            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento("#vue-modal-insertar-editar", '#000000', 0.5, 'primary', 'Guardando permiso');
            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/inventario/permisos_traslado/');

                let data =  {
                    ID_ALMACEN: this.id_almacen,
                    ID_EMPLEADO: this.id_empleado,
                    PERMISO_TRASLADO: this.permiso_traslado ? "1" : "0"
                };
                let response = null;

                if(this.operacion == 'insertar')
                {
                    response = await axios.post(request_url, data);
                }                        
                else if(this.operacion == 'editar')
                {
                    response = await axios.put(request_url, data);
                }
                else
                {
                    return toastr.error("Operación desconocida");
                }                            
                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');

                if (response.data.response == "success")
                {
                    setTimeout(() => {
                        Swal.close();
                    }, 1500);
                }

            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!",
                    error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                    "error", 'OK');
            }

            global_esconder_modal('vue-modal-insertar-editar');
            await appContent.cambiar_cantidad_registros();

            desbloquear_elemento("#vue-modal-insertar-editar");
            desbloquear_elemento('body');
        },
    }
});