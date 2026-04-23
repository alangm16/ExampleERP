axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: "",
        total_de_resultados: "",
    },
    mounted: function () {
    },
    methods: {        
        show_modal_insertar: function () 
        {
            appModal.limpiar_campos();
            appModal.operacion = "insertar";
            $("#modal-titulo").html('Agregar característica');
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

        //Control de ordenamiento
        lista_caracteristicas: [],
    },
    mounted: function(){
        this.get_total_resultados();
        this.filtrar_caracteristicas();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_caracteristicas/?busqueda=${appSearch.busqueda}`);
            this.cantidad_total_registros = parseInt(response.data.NUM_CARACTERISTICAS);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_caracteristicas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_caracteristicas/?busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_caracteristicas = response.data.data;
        },

        ir_inicio_caracteristicas: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio_caracteristicas();
            await this.filtrar_caracteristicas();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_caracteristicas();
            desbloquear_elemento('body');
        },

        show_modal_editar: function(_id, _caracteristica, _descripcion)
        {
            appModal.set_datos_actualizar(_id, _caracteristica, _descripcion);
            appModal.operacion = "editar";

            $("#modal-titulo").html('Actualizar caracteristica CLAVE: ' + _id);
            global_mostrar_modal('vue-modal-insertar-editar');
        },

        eliminar_caracteristica: async function(_id)
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas eliminar la característica?", "Esta acción no se puede deshacer y la característica con CLAVE: <strong>" + _id +" no podrá ser recuperado", "warning", "Si, deseo borrarla",
                async function() {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Eliminando característica');

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nodum/inventario/caracteristica/?ID='+_id);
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

        formatear_fecha: function(_fecha)
        {
            return global_formato_fecha_dd_mes_anio(_fecha);
        },
    }        
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        ID: "",
        CARACTERISTICA: null,
        DESCRIPCION: "",
        operacion: 'insertar',
    },
    methods: {
        validar: function()
        {
            let mensaje = [];
            if(this.CARACTERISTICA == null || this.CARACTERISTICA.trim() === '')
            {
                mensaje.push("Debe agregar una característica");
            }
            if(this.DESCRIPCION == null || this.DESCRIPCION.trim() === '')
            {
                mensaje.push("Debe agregar una descripción ");
            }
            if(mensaje.length > 0)
            {
                let string_mensaje = "<strong>Por favor, corrija los siguientes campos:</strong><br> " + mensaje.map(error => ` - ${error}<br>`).join('');
                toastr.warning(string_mensaje);
                return true;
            }
        },

        limpiar_campos: function(){
            this.ID = "";
            this.CARACTERISTICA = null;
            this.DESCRIPCION = null;
        },

        set_datos_actualizar : async function(_id, _caracteristica, _descripcion)
        {
            this.ID = _id;
            this.CARACTERISTICA = _caracteristica;
            this.DESCRIPCION = _descripcion;
            this.operacion = 'editar';
        },

        guardar_caracteristica: async function(){
            var th = this;
            if(this.validar())
                return;
            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento("#vue-modal-insertar-editar", '#000000', 0.5, 'primary', 'Guardando característica');
            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/inventario/caracteristica/');

                let data =  {
                                ID: this.ID,
                                CARACTERISTICA: this.CARACTERISTICA,
                                DESCRIPCION: this.DESCRIPCION,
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



