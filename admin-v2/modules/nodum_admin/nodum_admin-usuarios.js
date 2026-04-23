axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: null,
        total_de_resultados: 0,
    },
    mounted: function () {
        
    },
    methods: {        

        ejecutar_busqueda:async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.obtener_totales();
            appContent.filtrar_usuarios();

            desbloquear_elemento('body');
        },

        show_modal_insertar_usuarios: function () 
        {
            $("#modal-titulo").html('Agregar usuario');  
            $("#opciones-usuario").removeClass('d-none');
            appModalUsuarios.opcion = 'insertar';  
            appModalUsuarios.op_nuevo_usuario = 'registrados';   
            appModalUsuarios.usuario_roles = [];
            appModalUsuarios.obtener_usuarios_in_instancia();
            global_mostrar_modal('vue-modal-insertar-editar-usuarios');
        }

    }
});


var appModalUsuarios = new Vue({
    el: '#vue-modal',
    data: {
        nombre_usuario: "",
        usuario_en_instancia: "",
        usuario_email: "",        

        usuario_nombre_nuevo: "",
        usuario_nuevo: "",
        usuario_email_nuevo: "",


        op_nuevo_usuario: 'registrados',
        op_usuario: {selected: ''},
        users: [],

        opcion: 'insertar',
    
        roles: [],
        usuario_roles: [],
        id_usuario_rol: 0,

   
        usuario: []
        
    },
    mounted: function(){

        this.obtener_usuarios_in_instancia();
        this.obtener_roles();
    
    },
    methods: {

        guardar_usuario: async function()
        {
            let response = null;

            if(this.opcion != "insertar" && this.opcion != "editar" && this.opcion != 'nuevo')
            {
                    return toastr.error("Operación desconocida");
            }
            
           if(this.opcion == "insertar")
            {            
                
                if((this.op_usuario.selected == null || this.op_usuario.selected == ""))
                {
                    return toastr.error("Seleccione un usuario")
                }

                if (!this.comprobar_roles())
                {
                    return; // Detener la ejecución si los roles no son válidos
                }
                else
                {
                    let data_usuario = 
                    {
                        ID_USUARIO : this.op_usuario,
                        USUARIO_ROLES : this.usuario_roles,
                    };
                    
                    console.log(data_usuario);
                    response = await axios.post(GLOBAL_APISERVER + '/private/nodum/admin/usuarios/agregar/usuario/rol/', data_usuario);
    
                    if(response)
                    {
                        global_esconder_modal('vue-modal-insertar-editar-usuarios');
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar"); 
                        this.limpiar_modal();    
                    }
                }           
            }
           else if (this.opcion == "editar")
           {

                if (!this.comprobar_roles()) 
                {
                    return; // Detener la ejecución si los roles no son válidos
                }
             
                let data_usuario =
                {
                    ID_USUARIO: this.id_usuario,
                    USUARIO_ROLES: this.usuario_roles 
                }

                console.log(data_usuario);

                response = await axios.put(GLOBAL_APISERVER + '/private/nodum/admin/usuarios/actualizar/usuario/', data_usuario)
                if(response)
                {
                    global_esconder_modal('vue-modal-insertar-editar-usuarios');
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar"); 
                    this.limpiar_modal(); 
                }
            }               
        },

        usuario_registrado_in_instancia_opcion: function () 
        {
            $("span.selection").removeClass("d-none")
            appModalUsuarios.opcion = 'insertar';  
            this.limpiar_modal();

        },

        comprobar_roles: function()
        {
            if(this.usuario_roles.length == 0)
            {
                toastr.error("Por favor, seleccione un rol");
                return false; // No pasa la validación;
            }
            else
            {
                const todos_roles_tienen_id = (this.usuario_roles.filter(rol => rol.OPERACION !== 'ELIMINAR')).every(rol => rol.ID_ROL !== null && rol.ID_ROL !== "");
                
                if(!todos_roles_tienen_id)
                {
                    toastr.error("Algunas roles no tienen seleccionada una opción, elige una o elimina los items");
                    return false; 
                }
            }
            
            return true;
        },

        nuevo_usuario_in_instancia:  function () 
        {
            
            $("span.selection").addClass("d-none")
            this.opcion = 'nuevo';
            this.limpiar_modal();   
        },


        limpiar_modal: function()
        {
            this.usuario_roles = [];
            this.obtener_usuarios_in_instancia();
            appContent.obtener_totales();
            appContent.obtener_usuarios();
        },
    

        obtener_usuarios_in_instancia: async function()
        {
            let th = this;

            let response = await axios.get(GLOBAL_APISERVER + "/private/nodum/admin/usuarios/in/instancia/")

            if(response.data.response === "success")
            {
                let usuarios_registrados = appContent.usuarios.map(user => user.ID_USUARIO);
                this.users = response.data.data.filter(user => !usuarios_registrados.includes(user.ID));
                this.$nextTick(() => 
                {
                    $('#select_usuarios').select2({
                        placeholder: "Elige un usuario"
                    });

                    $('#select_usuarios').on("change", function (e) { 
                        th.op_usuario.selected = $(this).val();
                    });
                })
            }
        }, 
        
        obtener_roles: async function()
        {
           let th = this;
           let response = await axios.get( GLOBAL_APISERVER + "/private/nodum/admin/usuarios/all/rol/")

           if(response.data.response === "success")
           {
                this.roles = response.data.data;     
           }
        }, 
       
       agregar_rol: function()
        {
           if(this.roles)
               this.usuario_roles.push({ID_ROL: null, OPERACION: 'INSERTAR' });
        },

       quitar_rol: function(_index)
        {
           this.usuario_roles[_index].OPERACION = 'ELIMINAR';
        },
    }
});



var appContent = new Vue({
    el: '#vue-content',
    data:{
        usuarios: [],

        numero_usuarios: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,

    },
    mounted: function() {

        this.obtener_usuarios();
        this.obtener_totales();
    },

    methods: {


        obtener_totales: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/admin/usuarios/con/rol/?busqueda=' + appSearch.busqueda);

            if(response.data.response === "success") 
            {
                this.numero_usuarios = response.data.numero_usuarios;
                appSearch.total_de_resultados = response.data.numero_usuarios;
                this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.numero_usuarios / this.registros_elegidos) : 1;            
            }
        },

        obtener_usuarios: async function ()
        {
            if(appSearch.busqueda === null)
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/admin/usuarios/con/rol/');

                if(response.data.response == "success") 
                {
                    this.usuarios = response.data.data;                          
                }
            }   
        },

        obtener_usuario_by_id: async function (_id) 
        {

            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/admin/usuarios/con/rol/id/?id_usuario=' + _id);

            if(response.data.response === "success") 
            {
                   appModalUsuarios.usuario = response.data.data; 
                   appModalUsuarios.id_usuario_rol = response.data.data[0].ID; 
                   let roles = JSON.parse(response.data.data[0].ROLES);
                   appModalUsuarios.usuario_roles = roles.map(rol => 
                    {
                    return {
                        ID_ROL: rol.ID_ROL,
                        NOMBRE_ROL: rol.NOMBRE_ROL,
                        ID_USUARIO_ROL: rol.ID_USUARIO_ROL,
                        OPERACION: 'ACTUALIZAR'
                    };
                    });
             }  
        },

        eliminar_usuario: function (_id) 
        {   
          
            let th = this;
            
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas eliminar este usuario?", "Esta acción no se puede deshacer", "warning", "Si, deseo eliminarlo",
            async function() 
            {

                let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/admin/usuarios/eliminar/usuario/?id_usuario='+_id);

                if(response.data.response == "success")
                {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                    await th.obtener_usuarios();
                    await th.filtrar_usuarios();
                    await th.obtener_totales();
                } 
            }
            );
        },

        show_modal_editar: async function (_id)
        {
            this.obtener_usuario_by_id(_id);
            appModalUsuarios.id_usuario = _id;
            appModalUsuarios.opcion = 'editar';
            appModalUsuarios.op_nuevo_usuario = 'editar';
            $("span.selection").addClass("d-none")
            $("#opciones-usuario").addClass('d-none');
            $("#modal-titulo").html('Editar usuario');
            global_mostrar_modal("vue-modal-insertar-editar-usuarios");
        },


        ir_inicio: async function()
        { 
            this.pagina_actual = 1;
            await this.obtener_totales();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio()
            await this.filtrar_usuarios();
       
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_usuarios();

            desbloquear_elemento('body');
        },

        filtrar_usuarios: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando usuarios...");

            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/admin/usuarios/con/rol/?pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}&busqueda=${appSearch.busqueda}`);

            if(response.data.response == "success") 
                this.usuarios = response.data.data;
    
            desbloquear_elemento('body');
        },

    }
})
