axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: "",
        total_de_resultados: "",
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
            app.filtrar_instancias();
            
            desbloquear_elemento('body');
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        instancias: [],
        total_de_registros: 0,
        total_de_paginas: null,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 25,
        pagina_actual: 1,
    },
    mounted: function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        
        this.get_total_instancias();
        this.filtrar_instancias();
    },
    methods: {   
        get_total_instancias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/soporte/lista_instancias/?busqueda=' + appSearch.busqueda);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_instancias: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando instancias...");

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/soporte/lista_instancias/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&busqueda=${appSearch.busqueda}`);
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
            await this.filtrar_instancias();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_instancias();
            desbloquear_elemento(document.body);
        },

        ver_detalles_instancias: function(_id_instancia, _operation)
        {
            $("#id_instancia").val(_id_instancia);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_soporte-kubotix-perfil-instancia&operation="+_operation);
            document.querySelector('#form-operaciones-externas').submit();
        },

        show_modal_proceso_0: async function(_id, _nombre, _titulo)
        {
            appTrasladarInstanciaP0.id_instancia_origen = _id;
            appTrasladarInstanciaP0.renombre = _nombre + "-old";
            appTrasladarInstanciaP0.retitulo = _titulo + " (OLD)";
            $("#modal-trasladar-instancia-proceso-0").modal('show');
        },

        show_modal_proceso_1: function(_id)
        {
            appTrasladarInstanciaP1.get_lista_instancias();
            appTrasladarInstanciaP1.id_instancia_origen = _id;
            appTrasladarInstanciaP1.id_instancia_destino = null;
            $("#modal-trasladar-instancia-proceso-1").modal('show');
        }
    }
});


var appTrasladarInstanciaP0 = new Vue({
    el: '#modal-trasladar-instancia-proceso-0',
    data: {
        id_instancia_origen: null,
        renombre: "",
        retitulo: "",
    },
    mounted: function (){
    },
    methods: {
        ejecutar_proceso_0:async function()
        {
            if(!this.id_instancia_origen)
                return toastr.error("Error al obtener instancia de origen, recarga la página");
            if(!this.renombre || this.renombre.trim() == "" || this.renombre == null)
                return toastr.error("Debes capturar un nuevo nombre para la instancia que quedará obsoleta");
            if(!this.retitulo || this.retitulo.trim() == "" || this.retitulo == null)
                return toastr.error("Debes capturar un nuevo título para la instancia que quedará obsoleta");

            try
            {
                bloquear_elemento('body', '#000000', 0.2, null, null);
                let data = {
                    ID_INSTANCIA_ORIGEN: this.id_instancia_origen,
                    RENOMBRE: this.renombre,
                    RETITULO: this.retitulo
                };
                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/soporte/instancia/mudar_datos/proceso_0/', data);
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');

                appSearch.ejecutar_busqueda();
                $('#modal-trasladar-instancia-proceso-0').modal('hide');

                desbloquear_elemento('body');
            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", 'Error al obtener datos de apertura de caja:' + error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
        }
    }
});


var appTrasladarInstanciaP1 = new Vue({
    el: '#modal-trasladar-instancia-proceso-1',
    data: {
        id_instancia_origen: null,
        id_instancia_destino: null,
        lista_instancias: []
    },
    mounted: function () {
    },
    methods: {
        ejecutar_proceso_1:async function()
        {
            if(!this.id_instancia_origen)
                return toastr.error("Error al obtener instancia de origen, recarga la página");
            if(!this.id_instancia_destino)
                return toastr.error("Debes elegir una instancia de destino");
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let data = {
                ID_INSTANCIA_ORIGEN: this.id_instancia_origen,
                ID_INSTANCIA_DESTINO: this.id_instancia_destino,
            };
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/soporte/instancia/mudar_datos/proceso_1/', data);
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            
            appSearch.ejecutar_busqueda();
            $('#modal-trasladar-instancia-proceso-1').modal('hide');
            
            desbloquear_elemento('body');
        },

        get_lista_instancias: async function()
        {
            
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando instancias...");

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/soporte/lista_instancias/`);
            this.lista_instancias = response.data.data;

            desbloquear_elemento('body');
        },
    }
});


