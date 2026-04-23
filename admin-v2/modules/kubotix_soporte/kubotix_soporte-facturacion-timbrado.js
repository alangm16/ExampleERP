axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        todos_clientes:[],
        instancias: []  
    },
    mounted: function () {
    },
    methods: {
        ejecutar_busqueda:async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio();
            app.get_total_instancias();
            app.filtrar_instancia();
            desbloquear_elemento('body');
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        instancias: [],
        total_de_registros:0,
        total_de_paginas:null,
        cantidades_registros:[1, 5, 10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
    },
    mounted: function(){
        this.get_total_instancias();
        this.filtrar_instancia();
    },
    methods: {
        get_total_instancias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/soporte/instancias/kubotix/timbres/?busqueda=' + appSearch.busqueda);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_instancia: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando instancias...");

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/soporte/instancias/kubotix/timbres/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&busqueda=${appSearch.busqueda}`);
            this.instancias = response.data.data;

            desbloquear_elemento('body');
        },

        ir_inicio: async function()
        { 
            this.pagina_actual = 1;
            await this.get_total_instancias();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_instancia();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_instancia();
            desbloquear_elemento(document.body);
        },

        show_modal_agregar_timbres: function(ID)
        {
            let instancia =  this.instancias.find(item => item.ID == ID);
            appModalAgregarTimbres.instancia = instancia;

            $("#vue-modal-asignar-timbres").modal('show');
        },
    },
});

var appModalAgregarTimbres = new Vue({
    el: '#vue-modal-asignar-timbres',
    data: {
        timbres_nuevos: "",
        instancia: {},
        movimiento: "",
    },
    mounted: async function(){
        
    },
    methods: {
        editar_timbres: async function()
        {
            if(!/^\d+$/.test(this.timbres_nuevos))
            {
                Swal.fire({
                    title: "Error",
                    text: "La cantidad de timbres debe ser un número entero.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                }).then(result => {
                    if (result.isConfirmed) {
                        this.timbres_nuevos = "";
                        $("#vue-modal-asignar-timbres").modal('hide');
                        app.filtrar_instancia();
                    }
                });
                return;
            }        

            let timbres = {
                INSTANCIA_SELECCIONADA: this.instancia.ID_INSTANCIA,
                TIMBRES_NUEVOS: this.timbres_nuevos,
            };
            bloquear_elemento('body', '#000000', 0.2, null, null);
            axios.post(GLOBAL_APISERVER + '/private/kubotix/soporte/instancias/kubotix/asignar_timbres/', timbres).then(function (response) {
                desbloquear_elemento('body');
                let respuesta = response.data;

                if(respuesta.response === "success")
                {
                    Swal.fire({
                        title: "¡Actualizado la cantidad de timbres!",
                        text: "La cantidad de timbres se ha modificado",
                        icon: "success",
                        confirmButtonText: "aceptar"
                    }).then(result => {
                        if (result.isConfirmed) {
                            this.timbres_nuevos = "";
                            $("#vue-modal-asignar-timbres").modal('hide');
                            app.filtrar_instancia();
                        }
                    })
                }
                else
                {
                    Swal.fire({
                        title: "Error " + respuesta.data.CODIGO,
                        text: respuesta.data.MENSAJE,
                        icon: "error",
                        confirmButtonText: "aceptar"
                    }).then(result => {
                        if (result.isConfirmed) {
                            this.timbres_nuevos = "";
                            $("#vue-modal-asignar-timbres").modal('hide');
                            app.filtrar_instancia();
                        }
                    })
                }

            }).catch(function (error){
                Swal.fire({
                    title: "Error",
                    text: error,
                    icon: "error",
                    confirmButtonText: "aceptar"
                }).then(result => {
                    if(result.isConfirmed)
                    {
                        this.timbres_nuevos = "";
                        $("#vue-modal-asignar-timbres").modal('hide');
                        app.filtrar_instancia();
                    }
                })
            });
        }
    },
});