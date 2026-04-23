axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",  
    },
    methods: {
        ejecutar_busqueda:async function()
        {
            app.ir_inicio();
            app.get_total_resultados();
            app.filtrar_universidades();
        },

        show_modal_insertar: function () 
        {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";
            $("#modal-titulo").html('Agregar universidad');
            global_mostrar_modal('vue-modal-insertar-editar');
        },
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion:"", //puede ser "insertar" o "editar",
        ID: "",
        NOMBRE: "",
        SIGLAS: "",
        CCT: ""
    },
    methods: {
        comprobar_datos: function(data)
        {

            let errores = [];

            if(data.NOMBRE.trim() === "")
            {
                errores.push('El nombre de la universidad es obligatoria');
            }

            if(data.SIGLAS.trim() === "")
            {
                errores.push('Las siglas de la universidad es obligatoria');
            }

            if(data.CCT.trim() === "")
            {
                errores.push('El CCT de la universidad es obligatoria');
            }

            if (errores.length > 0) {
                let errorString = "<strong>Por favor, corrija los siguientes campos:</strong><br>" + errores.map(error => ` - ${error}<br>`).join("");
                toastr.warning(errorString);
                return false;
            }

            return true;
        },
        
        limpiar_campos: function ()
        {
            this.NOMBRE = "";
            this.SIGLAS = "";
            this.CCT = "";
        },
        
        guardar: function() 
        {
            let th = this;
            let send_data = {
                NOMBRE: this.NOMBRE,
                SIGLAS: this.SIGLAS,
                CCT: this.CCT
            };
        
            for (let [key, value] of Object.entries(send_data)) {
                if (value === null) {
                    send_data[key] = "";
                }
            }
        
            if (th.opcion == "insertar") {
                if (!this.comprobar_datos(send_data)) {
                    return; 
                }
        
                for (let [key, value] of Object.entries(send_data)) {
                    if (value === "") {
                        send_data[key] = null;
                    }
                }
        
                axios.post(GLOBAL_APISERVER + '/private/nubira/talento/insertar/universidad/', send_data)
                    .then(function(response) {
                        let respuesta = response.data;
                        if (response.data.response != "success") {
                            global_crear_swalfire_sin_accion(
                                'Error ' + respuesta.data.CODIGO,
                                respuesta.data.MENSAJE,
                                'error',
                                'Aceptar'
                            );
                            global_esconder_modal('vue-modal-insertar-editar');
                            app.cambiar_cantidad_registros();
                        } 
                        else 
                        {
                            global_crear_swalfire_sin_accion(
                                '¡Excelente!',
                                'Registro insertado',
                                'success',
                                'Aceptar'
                            );
                            global_esconder_modal('vue-modal-insertar-editar');
                            app.cambiar_cantidad_registros();
                        }
                    })  
                    .catch(function() {
                        global_crear_swalfire_sin_accion(
                            'Error en el servicio',
                            'Contacte a soporte',
                            'error',
                            'Aceptar'
                        );
                        global_esconder_modal('vue-modal-insertar-editar');
                        app.cambiar_cantidad_registros();
                    });
            } 
            else if (th.opcion == "editar") 
            {
                if (!this.comprobar_datos(send_data)) {
                    return;
                }
        
                for (let [key, value] of Object.entries(send_data)) {
                    if (value === "") {
                        send_data[key] = null;
                    }
                }
        
                send_data.ID = th.ID;
                axios.put(GLOBAL_APISERVER + '/private/nubira/talento/update/universidad/', send_data)
                    .then(function(response) {
                        let respuesta = response.data;
                        if (response.data.response != "success") {
                            global_crear_swalfire_sin_accion(
                                'Error ' + respuesta.data.CODIGO,
                                respuesta.data.MENSAJE,
                                'error',
                                'Aceptar'
                            );
                            global_esconder_modal('vue-modal-insertar-editar');
                            app.cambiar_cantidad_registros();
                        } 
                        else 
                        {
                            global_crear_swalfire_sin_accion (
                                '¡Excelente!',
                                'Registro actualizado',
                                'success',
                                'Aceptar'
                            );
                            global_esconder_modal('vue-modal-insertar-editar');
                            app.cambiar_cantidad_registros();
                        }
                    })
                    .catch(function(error) {
                        global_crear_swalfire_sin_accion (
                            'Error en el servicio',
                            'Contacte a soporte',
                            'error',
                            'Aceptar'
                        );
                        global_esconder_modal('vue-modal-insertar-editar');
                        app.cambiar_cantidad_registros();
                    });
            }
        },               
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        universidades: [],
        total_de_registros: 0,
        total_de_paginas: null,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 50,
        pagina_actual: 1,
    },
    mounted: function() {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
            
        this.get_total_resultados();
        this.filtrar_universidades();
    },
    methods: {
        show_modal_editar: async function (_id) 
        {
            appModal.opcion = "editar";
            $("#modal-titulo").html('Editar universidad');
            global_mostrar_modal('vue-modal-insertar-editar');
            let response = await axios.get(GLOBAL_APISERVER + '/private/nubira/talento/universidad_by_id/?id=' + _id);
            appModal.ID = _id;
            appModal.NOMBRE = response.data.data.NOMBRE;
            appModal.SIGLAS = response.data.data.SIGLAS;
            appModal.CCT = response.data.data.CCT;
        },

        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nubira/talento/all_universidades/?busqueda=' + appSearch.busqueda);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_universidades: async function()
        {

            let response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/all_universidades/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&busqueda=${appSearch.busqueda}`);
            this.universidades = response.data.data;

        },

        ir_inicio: async function()
        { 
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio();
            await this.filtrar_universidades();
        },

        mover_pagina: async function(_p)
        {
            this.pagina_actual = _p;
            await this.filtrar_universidades();
        },

        eliminar_registro: function(_id)  
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado (
                "¿Estás seguro qué deseas eliminar este registro?",
                "Esta acción no se puede deshacer",
                "warning",
                "Si, deseo borrarlo",
                function() {
                    let send_data = {
                        ID: _id
                    };
                    axios.put(GLOBAL_APISERVER + '/private/nubira/talento/eliminar/universidad/', send_data)
                        .then(function(response) {
                            let respuesta = response.data;
                            if (response.data.response != "success") {
                                global_crear_swalfire_sin_accion(
                                    'Error ' + respuesta.data.CODIGO,
                                    respuesta.data.MENSAJE,
                                    'error',
                                    'Aceptar'
                                );
                            } 
                            else 
                            {
                                global_crear_swalfire_sin_accion(
                                    '¡Excelente!',
                                    'Registro eliminado',
                                    'success',
                                    'Aceptar'
                                );
                            }
                            global_esconder_modal('vue-modal-insertar-editar');
                            app.cambiar_cantidad_registros();
                        })
                        .catch(function(error) {
                            global_crear_swalfire_sin_accion(
                                'Error en el servicio',
                                error + '<br> Contacte a soporte',
                                'error',
                                'Aceptar'
                            );
                            global_esconder_modal('vue-modal-insertar-editar');
                            app.cambiar_cantidad_registros();
                        });
                }
            );
        },        
    },
});
