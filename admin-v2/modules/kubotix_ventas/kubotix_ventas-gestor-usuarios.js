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

Vue.directive('select2-appmodal', {
    inserted: function (el, binding, vnode) {
        $(el).select2();
        $(el).on('change', function (_elemento) {
        appModal.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appModal.$forceUpdate();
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
        total_de_resultados: "",
        filtro_usuario: "",
        usuario: []
    },

    mounted: async function () {
        this.get_all_usuarios();
    },

    methods: {
        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            app.ir_inicio();
            app.get_total_resultados(appSearch.busqueda, appSearch.filtro_usuario);
            app.filtrar_usuarios();
            
            desbloquear_elemento('body');
        },

        get_all_usuarios: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_usuarios/');
            this.usuario = response.data.data;
        },
        
        show_modal_insertar:async function () {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando datos...");
            appModal.limpiar_campos();
            await appModal.get_all_usuarios_sin_sucursal();
            appModal.operacion = "insertar";
            appModal.nuevoUsuario = true;
            $("#modal-titulo").html('Agregar usuario');
            desbloquear_elemento('body');
            $("#vue-modal-insertar-editar").modal('show');  
        },
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        usuarios: [],
        total_de_registros: 0,
        total_de_paginas: null,
        
        cantidades_registros: [2,10, 25, 50, 100],
        cantidad_registros_elegida: 50,

        pagina_actual: 1
        
    },

    mounted: function() {
        this.$nextTick(function (){
            this.get_total_resultados(null, null);
            this.filtrar_usuarios();
        });   
    },

    methods: {
        show_modal_editar:async function(_id)
        {
            await appModal.set_datos_actualizar(_id,);
            appModal.operacion = "editar";
            appModal.nuevoUsuario = false;
            $("#modal-titulo").html('Actualizar usuario');
            $("#vue-modal-insertar-editar").modal('show');
        },
       
        filtrar_usuarios: async function() {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/all_usuarios/?usuario=${appSearch.filtro_usuario}&busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.usuarios = response.data.data;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        get_total_resultados: async function(){
           
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_usuarios/?busqueda=' + appSearch.busqueda + '&usuario=' + appSearch.filtro_usuario);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        get_all_usuarios: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_usuarios/');
            this.usuarios = response.data.data;
       },

        ir_inicio: async function() {

            this.pagina_actual = 1;
            app.get_total_resultados();
        },

        cambiar_cantidad_registros: async function() {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            //appSearch.get_all_usuarios();
            await this.filtrar_usuarios();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_usuarios();
            desbloquear_elemento('body');
        },

        delete_usuario: function(_id, _nombre)
        {
            let th = this;
            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar el usuario " + _nombre + "?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
                }).then(function(result) {
                    if (result.value) 
                    {
                        axios.delete(GLOBAL_APISERVER + '/private/kubotix/ventas/eliminar/usuario/?ID_VENDEDOR='+_id
                            ).then(function(response) {
                                Swal.fire({
                                    title: response.data.title,
                                    html: response.data.message,
                                    icon: response.data.response
                                });

                                th.cambiar_cantidad_registros();
                            })
                            .catch(function(error){
                                Swal.fire({
                                    title: "¡Error!",
                                    html: "Mensaje: " + error,
                                    icon: "error"
                                });
                                th.cambiar_cantidad_registros();
                            });                    
                    }
            });
        },
      
    },
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    vuetify: new Vuetify(),
    data: {
        ID: "",
        // no se utiliza
        NOMBRE: "",
        USUARIO: "",
        EMAIL: "",

        sucursales: [],
        usuarios_sin_sucursal: [],
        operacion: "insertar",
        nuevoUsuario: true,
        usuario_elegido: null,

        sucursales_elegidas: [],
        select_todos_sucursales: false,
    },
    
    mounted: async function() {
        await this.get_all_sucursales();
        await this.get_all_usuarios_sin_sucursal();
    },

    methods: {
        get_all_sucursales: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_sucursales/');
            this.sucursales = response.data.data;
        },

        get_all_usuarios_sin_sucursal: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_usuarios_sin_sucursal/');
            this.usuarios_sin_sucursal = response.data.data;
        },

        limpiar_campos: function () {
            this.ID = "";
            this.operacion ="insertar";
            this.NOMBRE = "";
            this.USUARIO = "";
            this.EMAIL = "";
            this.sucursales.forEach(sucursal => {
                sucursal.SELECTED = false;
                sucursal.DESCUENTO = 0;
            });
            this.sucursales_elegidas = [];
            this.usuario_elegido = null;
        },

        select_sucursal: function (_sucursal, _index)
        {
            if (!this.select_todos_sucursales)
            {
                // Verificar si la sucursal ya existe en la lista de sucursales elegidas
                const sucursal_index = this.sucursales_elegidas.findIndex(sucursal => sucursal.ID_ALMACEN === _sucursal.ID && sucursal.NOMBRE === _sucursal.NOMBRE_ALMACEN);
    
                if (sucursal_index !== -1) 
                {
                    if (_sucursal.SELECTED)
                    {   
                        if(this.sucursales_elegidas[sucursal_index].ID !== "0")
                        {
                            this.sucursales_elegidas[sucursal_index].ARCHIVADO = "0";
                            this.sucursales_elegidas[sucursal_index].OPERACION = "editar";
                            // this.sucursales_elegidas[sucursal_index].DESCUENTO = _sucursal.DESCUENTO;
                        }
                        else
                        {
                            this.sucursales_elegidas[sucursal_index].ARCHIVADO = "0";
                            this.sucursales_elegidas[sucursal_index].OPERACION = "insertar";
                            this.sucursales_elegidas[sucursal_index].DESCUENTO = _sucursal.DESCUENTO;
                        }
                    }
                    else 
                    {
                        this.sucursales_elegidas[sucursal_index].ARCHIVADO = "1";
                        this.sucursales_elegidas[sucursal_index].OPERACION = "eliminar";
                    }
                } 
                else 
                {
                    // Si no existe, agregar la sucursal a la lista de sucursales elegidas
                    if (_sucursal.SELECTED) 
                    {
                        this.sucursales_elegidas.push({
                            ID: "0",
                            ID_ALMACEN: _sucursal.ID,
                            NOMBRE: _sucursal.NOMBRE_ALMACEN,
                            ARCHIVADO: "0",
                            DESCUENTO: 0,
                            PERMISO_CORTE_CAJA: false,
                            PERMISO_DESCUENTO: false,
                            OPERACION: "insertar",
                        });
                    } 
                    else 
                    {
                        const index = this.sucursales_elegidas.findIndex(sucursal => sucursal.ID_ALMACEN === _sucursal.ID && sucursal.NOMBRE === _sucursal.NOMBRE_ALMACEN);
                        if (index !== -1) 
                        {
                            this.sucursales_elegidas[index].ARCHIVADO = "1";
                            this.sucursales_elegidas[index].OPERACION = "eliminar";
                        }
                    }
                }
            }
            else
            {
                // Si se selecciona una sucursal y "Seleccionar todas las sucursales" está activado, desactivar la opción de seleccionar todas las sucursales
                Vue.set(this.sucursales, _index, {
                    ...this.sucursales[_index],
                    SELECTED: _sucursal.SELECTED,
                    DESCUENTO: _sucursal.DESCUENTO
                });
            }

        },

        select_all_sucursales: function () 
        {
            if (this.select_todos_sucursales)
            {
                this.sucursales_elegidas = [];
                // Agregar solo una sucursal general llamada "Todas las sucursales"
                this.sucursales_elegidas.push({
                    ID: 0,
                    NOMBRE: "Todas las sucursales",
                    ARCHIVADO: 0,
                    DESCUENTO: 0,
                    PERMISO_CORTE_CAJA: false,
                    PERMISO_DESCUENTO: false,
                    OPERACION: "insertar",
                });
                // deshabilitar el resto de las sucursales
                this.sucursales.forEach(sucursal => {
                    sucursal.SELECTED = false;
                    sucursal.DESCUENTO = 0;
                });
            }
            else
            {
                this.sucursales_elegidas = [];
            }
            
        },

        set_datos_actualizar:async function(_id)
        {
            this.sucursales_elegidas = [];
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/permisos_ventas/punto_venta/?ID_VENDEDOR=' + _id);
            // global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
            if (response.data.response == "success") 
            {
                this.sucursales_elegidas = response.data.data.PERMISOS;
                this.sucursales.forEach(sucursal => {
                    const sucursal_elegida = this.sucursales_elegidas.find(s => s.ID_ALMACEN === sucursal.ID && s.NOMBRE === sucursal.NOMBRE_ALMACEN);
                    if (sucursal_elegida) {
                        sucursal.SELECTED = true;
                    }
                    else {
                        sucursal.SELECTED = false;
                    }
                });

                this.usuario_elegido = _id;
                this.NOMBRE = response.data.data.USUARIO.NOMBRE;
            }  
        },
        actualizar_permiso_corte: function(index) 
        {
            //cambiar el valor de la operación de la sucursal elegida dependiendo de la operacion actual si esta vacia la operación sera editar
            if (this.sucursales_elegidas[index].OPERACION == "")
                this.sucursales_elegidas[index].OPERACION = "editar";
            else if (this.sucursales_elegidas[index].OPERACION == "insertar")
                this.sucursales_elegidas[index].OPERACION = "insertar";
            else if (this.sucursales_elegidas[index].OPERACION == "eliminar")
                this.sucursales_elegidas[index].OPERACION = "editar";
        },
        actualizar_permiso_descuento: function(index)
        {
            //cambiar el valor de la operación de la sucursal elegida dependiendo de la operacion actual si esta vacia la operación sera editar
            if (this.sucursales_elegidas[index].OPERACION == "")
                this.sucursales_elegidas[index].OPERACION = "editar";
            else if (this.sucursales_elegidas[index].OPERACION == "insertar")
                this.sucursales_elegidas[index].OPERACION = "insertar";
            else if (this.sucursales_elegidas[index].OPERACION == "eliminar")
                this.sucursales_elegidas[index].OPERACION = "editar";
        },

        actualizar_descuento: function(index) 
        {
            //cambiar el valor de la operación de la sucursal elegida dependiendo de la operacion actual si esta vacia la operación sera editar
            if (this.sucursales_elegidas[index].OPERACION == "")
                this.sucursales_elegidas[index].OPERACION = "editar";
            else if (this.sucursales_elegidas[index].OPERACION == "insertar")
                this.sucursales_elegidas[index].OPERACION = "insertar";
            else if (this.sucursales_elegidas[index].OPERACION == "eliminar")
                this.sucursales_elegidas[index].OPERACION = "editar";
        },

        toggleInput: function(index) {
            let th = this
            this.sucursales[index].DESCUENTO = !this.sucursales[index].SELECTED;
            th.$forceUpdate();
        },

        guardar: async function ()
        {
            if(this.operacion == "insertar")
            {
                if(this.usuario_elegido == null)
                    return global_crear_swalfire_sin_accion("¡Error!", "Debe seleccionar un usuario", "warning", "Aceptar");
            }
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/insert_update/permiso_punto_venta/?ID_VENDEDOR=' + this.usuario_elegido, this.sucursales_elegidas);
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");

            if (response.data.response == "success")
            {
                setTimeout(() => {
                    Swal.close();
                }, 1500);
                
                await app.get_all_usuarios();
                desbloquear_elemento($("#vue-modal-insertar-editar"));
                desbloquear_elemento('body');    
                $('#vue-modal-insertar-editar').modal('hide')
        } 
        },
    }
});