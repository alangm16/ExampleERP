axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        mensajes: [],
        total_de_resultados: null,
        resultados_por_pagina: 20,
        pagina_actual: 1,
        total_de_paginas: null,
        filtro: "",
        filtro_origen: "",
        origenes: [],
        mensajeSeleccionado: null,
        searchTimeout: null,
        cantidades_registros: [10, 20, 25, 50, 100],
        cantidad_registros_elegida: 20
    },
    mounted: function () {
        this.cargarDatos();
    },
    computed: {
        mensajes_filtrados() {
            return this.mensajes;
        }
    },
    methods: {
        cargarDatos: function () {
            this.getMessages();
        },
        getMessages: async function () {
            let th = this;
            let url = GLOBAL_APISERVER + '/private/mensajes-contacto/get_mensajes_contacto/?p=' + th.pagina_actual + '&registros_pagina=' + th.cantidad_registros_elegida;

            if (th.filtro_origen) 
            {
                url += '&origen=' + encodeURIComponent(th.filtro_origen);
            }
            
            if (th.filtro && th.filtro.trim() !== '') 
            {
                url += '&busqueda=' + encodeURIComponent(th.filtro.trim());
            }
            
            let response = await axios.get(url);
            
            if (response.data.response === "success") 
            {
                th.mensajes = response.data.data;
                th.origenes = response.data.origenes || [];
                
                // ordenamiento por fecha 
                th.mensajes.sort((a, b) => {
                    return new Date(b.FECHA_CREACION) - new Date(a.FECHA_CREACION);
                });
             
                th.total_de_resultados = response.data.total;
                th.total_de_paginas = Math.ceil(th.total_de_resultados / th.cantidad_registros_elegida);
            } 
            else 
            {
                console.error('Error al cargar mensajes:', response.data.message);
                th.mensajes = [];
                th.total_de_resultados = 0;
                th.total_de_paginas = 0;
            }
        },
        
        cambiar_cantidad_registros: async function() {
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = 1;
            await this.getMessages();
            this.desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p) {
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.getMessages();
            this.desbloquear_elemento(document.body);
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
        desbloquear_elemento: function(_obj)
        {
            KTApp.unblock(_obj);
        },

        cambiar_filtro: function(filtro) {
            this.filtro_seleccionado = filtro;
        },

        limpiar_filtros: function() {
            this.filtro = "";
            this.filtro_origen = "";
            this.pagina_actual = 1;
            this.getMessages();
        },

        aplicar_filtro_origen: function() {
            this.pagina_actual = 1;
            this.getMessages();
        },

        verMensaje: function(mensaje) {
            this.mensajeSeleccionado = mensaje;
            $('#modalVerMensaje').modal('show');
        },

        aplicar_filtros: function() {
            this.aplicar_filtro_origen();
        },

        buscar: function() {
            this.pagina_actual = 1;
            this.getMessages();
        },

        buscarConDelay: function() {
            clearTimeout(this.searchTimeout);
            
            this.searchTimeout = setTimeout(() => {
                this.buscar();
            }, 500);
        },

    },
});
