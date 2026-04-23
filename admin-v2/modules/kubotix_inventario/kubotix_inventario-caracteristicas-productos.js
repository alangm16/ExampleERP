axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        DESCRIPCION: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
    },
    mounted: function () {
    },
    methods: {
        buscar: async function()
        {
            appContent.bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_caracteristicas();

            appContent.desbloquear_elemento('body');
        },

        show_modal_insertar: function () {
            appModal.limpiar_campos();
            appModal.operacion = "insertar";

            $("#modal-titulo").html('Agregar característica');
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
        lista_caracteristicas: [],
    },
    mounted: function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.get_total_resultados();
        this.filtrar_caracteristicas();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/caracteristicas/?pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_CARACTERISTICAS);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        filtrar_caracteristicas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/caracteristicas/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_caracteristicas = response.data.data;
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
            await this.filtrar_caracteristicas();
            this.desbloquear_elemento('body');
        },
        mover_pagina: async function(_p){
            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_caracteristicas();
            this.desbloquear_elemento('body');
        },
        show_modal_editar: function(_id, _caracteristica, _descripcion)
        {
            appModal.set_datos_actualizar(_id, _caracteristica, _descripcion);
            appModal.operacion = "editar";

            $("#modal-titulo").html('Actualizar caracteristica ID: ' + _id);
            $("#vue-modal-insertar-editar").modal('show');
        },
        eliminar_caracteristica: async function(_id)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar la característica?",
                html: "Esta acción no se puede deshacer y la característica con ID: <strong>" + _id +" no podrá ser recuperado",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(async function(result)
            {
                if (result.value)
                {
                    let data = {
                        ID: _id
                    };

                    KTApp.block(document.body, {
                        overlayColor: '#000000',
                        opacity: 0.5,
                        state: 'primary',
                        message: 'Procesando orden de compra',
                    });

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/inventario/caracteristica/?ID='+_id);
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
        formatear_fecha: function(_fecha)
        {
            //convertir fecha a formato 12/julio/2023
            let fecha = new Date(_fecha);
            let options = { year: 'numeric', month: 'long', day: 'numeric' };
            return fecha.toLocaleDateString("es-ES", options);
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
                mensaje.push("Debe agregar una característica");
            if(this.DESCRIPCION == null || this.DESCRIPCION.trim() === '')
                mensaje.push("Debe agregar una descripción ");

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
        },set_datos_actualizar : async function(_id, _caracteristica, _descripcion)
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
                appContent.bloquear_elemento('body', '#000000', 0.7, null, null);
                appContent.bloquear_elemento($("#vue-modal-insertar-editar"), '#000000', 0.5, 'primary', 'Procesando orden de compra');
                try
                {
                    const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/inventario/caracteristica/');

                    let data =  {
                                    ID: this.ID,
                                    CARACTERISTICA: this.CARACTERISTICA,
                                    DESCRIPCION: this.DESCRIPCION,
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
    }
});



