axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        mensajes: [],
        total_de_resultados: null,
        resultados_por_pagina: 50,
        pagina_actual: 1,
        total_de_paginas: null,
    },
    mounted: function () {
        this.cargarDatos();
    },
    methods: {
        cargarDatos: function () {
            this.getMessages();
        },
        getMessages: async function () {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/mensajes-contacto/get_registros_webinars/?p=' + th.pagina_actual);
            th.mensajes = response.data.data;
            console.log(th.mensajes);
            // ordenamiento por fecha 
            th.mensajes.sort((a, b) => {
                return new Date(b.FECHA_CREACION) - new Date(a.FECHA_CREACION);
              });
         
            th.total_de_resultados = response.data.total;
            console.log(th.total_de_resultados);
            th.total_de_paginas = Math.ceil(th.total_de_resultados / th.resultados_por_pagina);
        },
        
        paginaSiguiente: function () {
            if ((this.pagina_actual * this.resultados_por_pagina) < this.total_de_resultados) {
                this.pagina_actual++;
                this.getMessages();
            }
        },

        paginaAnterior: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.getMessages();
            }
        },

        mover_pagina: async function(_p){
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

    },
});
