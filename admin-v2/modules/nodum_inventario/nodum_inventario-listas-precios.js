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
            $("#modal-titulo").html('Agregar lista de precios');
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
        listas_precios: [],
    },
    mounted: function(){
        this.get_total_resultados();
        this.filtrar_caracteristicas();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_listas_precios/?busqueda=${appSearch.busqueda}`);
            this.cantidad_total_registros = parseInt(response.data.NUM);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_caracteristicas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_listas_precios/?busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.listas_precios = response.data.data;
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

        show_modal_editar: function(_id, _nombre, _descripcion)
        {
            appModal.set_datos_actualizar(_id, _nombre, _descripcion);
            appModal.operacion = "editar";

            $("#modal-titulo").html('Actualizar lista de precios: ' + _nombre);
            global_mostrar_modal('vue-modal-insertar-editar');
        },

        eliminar_lista: async function(_id)
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas eliminar la lista de precios?", "Esta acción no se puede deshacer y los clientes con esta lista conservarán los precios hasta que modifique la lista de cada uno. La lista <strong>" + _id +" no podrá ser recuperada", "warning", "Sí, deseo borrarla",
                async function() {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Eliminando lista de precios');

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nodum/inventario/lista_precios/?ID='+_id);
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

        ver_detalles_lista: function(_id_lista)
        {
            let url = `./?view=nodum_inventario-lista-precios-perfil&id_lista=${_id_lista}`;
            let pestania_nueva = window.open(url, '_blank');
            pestania_nueva.addEventListener('load', () => {
                let url_nueva_pestania = new URL(pestania_nueva.location);
                url_nueva_pestania.searchParams.delete('id_lista');
                pestania_nueva.history.replaceState(null, '', url_nueva_pestania.toString());
            });
        },
        cargar_detalles_lista: function(_id_lista)
        {
            let url = `./?view=nodum_inventario-carga-lista-precios&id_lista=${_id_lista}`;
            let pestania_nueva = window.open(url, '_blank');
            pestania_nueva.addEventListener('load', () => {
                let url_nueva_pestania = new URL(pestania_nueva.location);
                url_nueva_pestania.searchParams.delete('id_lista');
                pestania_nueva.history.replaceState(null, '', url_nueva_pestania.toString());
            });
        },
    }        
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        ID: "",
        nombre: "",
        descripcion: "",
        operacion: 'insertar',
    },
    methods: {
        validar: function()
        {
            let mensaje = [];
            if(this.nombre == null || this.nombre.trim() === '')
            {
                mensaje.push("Debe agregar un nombre a la lista");
            }
            if(this.descripcion == null || this.descripcion.trim() === '')
            {
                mensaje.push("Debe agregar una descripción a la lista");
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
            this.nombre = null;
            this.descripcion = null;
        },

        set_datos_actualizar : async function(_id, _nombre, _descripcion)
        {
            this.ID = _id;
            this.nombre = _nombre;
            this.descripcion = _descripcion;
            this.operacion = 'editar';
        },

        guardar_lista: async function(){
            var th = this;
            if(this.validar())
                return;
            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento("#vue-modal-insertar-editar", '#000000', 0.5, 'primary', 'Guardando característica');
            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/inventario/lista_precios/');

                let data =  {
                                ID: this.ID,
                                NOMBRE: this.nombre,
                                DESCRIPCION: this.descripcion,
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



