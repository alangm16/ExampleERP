axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        
        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:""
    },
    mounted: function () {
        
    },
    methods: {
        buscar: async function()
        {
            appContent.bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_categorias();

            appContent.desbloquear_elemento('body');
        },
        
        show_modal_insertar: function() {
            appModal.limpiar_campos();
            appModal.operacion = "insertar";

            $("#modal-titulo").html('Agregar categoria');
            $("#vue-modal-insertar-editar").modal('show');
        },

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
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.get_total_resultados();
        this.filtrar_categorias();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/all_categorias/?busqueda=` + appSearch.busqueda + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final );
            this.cantidad_total_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        
        filtrar_categorias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/all_categorias/?busqueda=${appSearch.busqueda}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_categorias = response.data.data; 
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_categorias();
            this.desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_categorias();
            this.desbloquear_elemento('body');
        },

        show_modal_editar: function(_id, _nombre, _descripcion, _tipo_elegido, _orden_elegido)
        {
            appModal.set_datos_actualizar(_id, _nombre, _descripcion, _tipo_elegido, _orden_elegido)
            appModal.operacion = "editar";

            $("#modal-titulo").html('Actualizar categoria ID: ' + _id);
            $("#vue-modal-insertar-editar").modal('show');
        },

        eliminar_categoria: async function(_id)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar la categoria?",
                html: "Esta acción no se puede deshacer y la categoria con ID: <strong>" + _id +" no podrá ser recuperado",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(async function(result)
            {
                if (result.value)
                {
                    KTApp.block(document.body, {
                        overlayColor: '#000000',
                        opacity: 0.5,
                        state: 'primary',
                        message: 'Procesando...',
                    });

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/contabilidad/categoria/?ID='+_id);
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
                    th.cambiar_cantidad_registros();
                    KTApp.unblock(document.body);          
                }
            });
        },

        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message)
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

        desbloquear_elemento: function(_obj) // Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        },
    
    }
        
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        nombre: "",
        descripcion: "",
        tipo_elegido: "",
        orden_elegido: "1",
        id: "",
        lista_orden: [{ORDEN: "1", DESCRIPCION: 'PRIMARIA'}, {ORDEN: "2", DESCRIPCION: 'SECUNDARIA'}],
        operacion: 'insertar',
    },
    methods: {
        validar: function()
        {
            let mensaje = null;
            if(this.nombre == null || this.nombre.trim() === '')
                return toastr.warning("Debe capturar el nombre de la categoria");
            if(this.descripcion == null || this.descripcion.trim() === '')
                return toastr.warning("Debe capturar bien la descripcion de la categoria");
            if(this.tipo_elegido == null || this.tipo_elegido.trim() === '')
                return toastr.warning("Debe elegir una categoria");
            if(this.orden_elegido == null || this.orden_elegido.trim() === '' || !(this.orden_elegido.trim() == '1' || this.orden_elegido.trim() == '2'))
                return toastr.warning("Debe elegir primaro o secundario");
            

            if(mensaje)
                return toastr.warning(mensaje);

        },

        limpiar_campos: function(){
            this.nombre = "";
            this.descripcion = "";
            this.tipo_elegido = "";
            this.orden_elegido = "";
            this.id = "";
        },

        guardar_categoria: async function(){
            if(this.validar())
                return;
                appContent.bloquear_elemento('body', '#000000', 0.7, null, null);
                appContent.bloquear_elemento($("#vue-modal-insertar-editar"), '#000000', 0.5, 'primary', 'Procesando');
                
                try
                {
                    const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/contabilidad/categoria/');
    
                    let data =  {
                                    
                                    NOMBRE_CATEGORIA: this.nombre,
                                    DESCRIPCION: this.descripcion,
                                    TIPO: this.tipo_elegido,
                                    ORDEN: this.orden_elegido,
                                    
                    };
                    let response = null;
    
                    if(this.operacion == 'insertar')
                        response = await axios.post(request_url, data);
                    else
                        if(this.operacion == 'editar')
                        {
                            data.ID = this.id;
                            response = await axios.put(request_url, data);
                        }
                        else
                            return toastr.error("Operación desconocida");
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });

                    if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
                    {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                }
                catch (error)
                {
                    Swal.fire({
                        title: "¡Error inesperado!",
                        html: error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                        icon: "error",
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                }
    
            $('#vue-modal-insertar-editar').modal('hide')
            await appContent.cambiar_cantidad_registros();
                
            appContent.desbloquear_elemento($("#vue-modal-insertar-editar"));
            appContent.desbloquear_elemento('body');

        },

        set_datos_actualizar : async function(_id, _nombre, _descripcion, _tipo_elegido, _orden_elegido)
        {
            this.id = _id;
            this.nombre = _nombre;
            this.descripcion = _descripcion;
            this.tipo_elegido = _tipo_elegido;
            this.orden_elegido = _orden_elegido;
            this.operacion = 'editar';
        },
    }
});