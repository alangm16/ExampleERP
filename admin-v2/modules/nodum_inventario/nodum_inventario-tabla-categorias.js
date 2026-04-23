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
            $("#modal-titulo").html('Agregar categoría');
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
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,

        //Control de ordenamiento
        lista_categorias: [],
    },
    mounted: function(){
        this.get_total_resultados();
        this.filtrar_categorias();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_categorias/?busqueda=${appSearch.busqueda}`);
            this.cantidad_total_registros = parseInt(response.data.NUM);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_categorias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_categorias/?busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_categorias = response.data.data;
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
            await this.filtrar_categorias();

            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_categorias();

            desbloquear_elemento('body');
        },

        show_modal_editar: function(_id, _clave_interna, _nombre_corto, _nombre_largo)
        {
            appModal.set_datos_actualizar(_id, _clave_interna, _nombre_corto, _nombre_largo);
            appModal.operacion = "editar";

            $("#modal-titulo").html('Actualizar categoría: ' + _clave_interna);
            global_mostrar_modal('vue-modal-insertar-editar');
        },

        eliminar_categoria: async function(_id, _clave_interna)
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas eliminar la categoría?", "Esta acción no se puede deshacer y la categoría con clave interna: <strong>" + _clave_interna +" no podrá ser recuperado", "warning", "Si, deseo borrarla",
                async function() {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Eliminando categoría...');

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nodum/inventario/categoria/?ID='+_id)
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
        CLAVE_INTERNA_CATEGORIA: "",
        NOMBRE_CORTO_CATEGORIA: "",
        NOMBRE_LARGO_CATEGORIA: "",
        operacion: 'insertar',
    },
    methods: {
        validar: function()
        {
            let mensaje = [];
            if(this.CLAVE_INTERNA_CATEGORIA == null || this.CLAVE_INTERNA_CATEGORIA.trim() === '')
            {
                mensaje.push("Debe agregar una clave interna");
            }
            if(this.NOMBRE_CORTO_CATEGORIA == null || this.NOMBRE_CORTO_CATEGORIA.trim() === '')
            {
                mensaje.push("Debe agregar un nombre corto");
            }
            if(this.NOMBRE_LARGO_CATEGORIA == null || this.NOMBRE_LARGO_CATEGORIA.trim() === '')
            {
                mensaje.push("Debe agregar un nombre largo");
            }
            if(mensaje.length > 0)
            {
                let string_mensaje = "<strong>Por favor, corrija los siguientes campos:</strong><br> " + mensaje.map(error => ` - ${error}<br>`).join('');
                toastr.warning(string_mensaje);
                return true;
            }
        },

        limpiar_campos: function()
        {
            this.ID = "";
            this.CLAVE_INTERNA_CATEGORIA = "";
            this.NOMBRE_CORTO_CATEGORIA = "";
            this.NOMBRE_LARGO_CATEGORIA = "";
        },

        set_datos_actualizar : async function(_id, _clave_interna, _nombre_corto, _nombre_largo)
        {
            this.ID = _id;
            this.CLAVE_INTERNA_CATEGORIA = _clave_interna;
            this.NOMBRE_CORTO_CATEGORIA = _nombre_corto;
            this.NOMBRE_LARGO_CATEGORIA = _nombre_largo;
            this.operacion = 'editar';
        },

        guardar_categoria: async function()
        {
            var th = this;
            if(this.validar())
                return;
            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento("#vue-modal-insertar-editar", '#000000', 0.5, 'primary', 'Guardando...');
            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/inventario/categoria/');

                let data =  {
                                ID: this.ID,
                                CLAVE_INTERNA_CATEGORIA: this.CLAVE_INTERNA_CATEGORIA,
                                NOMBRE_CORTO_CATEGORIA: this.NOMBRE_CORTO_CATEGORIA,
                                NOMBRE_LARGO_CATEGORIA: this.NOMBRE_LARGO_CATEGORIA,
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



