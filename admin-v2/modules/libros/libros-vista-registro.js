axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSuscripcionesSearch = new Vue({
    el: '#vue-search-suscripciones',
    data: {
        busqueda: '',       
        filtroEstado: '',    
        total_de_resultados: 0,
    },
    methods: {
        ejecutar_busqueda: function() {
            appSuscripcionesContent.pagina_actual = 1;
            appSuscripcionesContent.actualizar_filtrado(this.busqueda, this.filtroEstado);
        },
    }
});

var appSuscripcionesContent = new Vue({
    el: '#vue-content-suscripciones',
    data: {
        suscripciones: [],
        pagina_actual: 1,
        registros_elegidos: 5,
        cantidad_de_registros: [5, 10, 25, 50, 100],
        total_de_paginas: 1,
        busqueda_activa: '',   
        estado_activo: '',      
    },
    mounted: function() {
        this.obtener_suscripciones();
    },
    methods: {
        // Obtener las suscripciones desde el endpoint
        obtener_suscripciones: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/libros/suscripciones/');
                if (response.data.response === 'success') {
                    this.suscripciones = response.data.data;
                    appSuscripcionesSearch.total_de_resultados = this.suscripciones.length;
                    this.total_de_paginas = Math.ceil(this.suscripciones.length / this.registros_elegidos);
                }
            } catch (err) {
                console.error(err);
            }
        },

        // Actualiza los filtros de búsqueda
        actualizar_filtrado: function(busqueda, estado) {
            this.busqueda_activa = busqueda ? busqueda.toLowerCase() : '';
            this.estado_activo = estado || '';
        },

        // Filtra las suscripciones según búsqueda y estado
        filtrar_suscripciones: function() {
            return this.suscripciones.filter(s => {
                let matchesBusqueda = !this.busqueda_activa ||
                    s.NOMBRE_USUARIO.toLowerCase().includes(this.busqueda_activa) ||
                    s.EMAIL.toLowerCase().includes(this.busqueda_activa);

                let matchesEstado = !this.estado_activo || s.ESTADO_SUSCRIPCION === this.estado_activo;

                return matchesBusqueda && matchesEstado;
            });
        },

        // Cancela una suscripción
        cancelar_suscripcion: async function(suscripcion) {
            if (!confirm(`¿Deseas cancelar la suscripción de ${suscripcion.NOMBRE_USUARIO}?`)) return;

            try {
                let response = await axios.put(`${GLOBAL_APISERVER}/private/libros/subscriptions/${suscripcion.SUSCRIPCION_ID}/cancel`);
                if (response.data.response === 'success') {
                    suscripcion.ESTADO_SUSCRIPCION = 'Cancelada';
                    alert(response.data.message);
                }
            } catch (err) {
                console.error(err);
            }
        },

        // Cambia la cantidad de registros por página
        cambiar_cantidad_registros: function() {
            this.pagina_actual = 1;
        },

        // Mueve la paginación
        mover_pagina: function(p) {
            if (p < 1) p = 1;
            if (p > this.total_de_paginas) p = this.total_de_paginas;
            this.pagina_actual = p;
        },
    },
    computed: {
        // Suscripciones paginadas según filtros y página actual
        suscripciones_pag: function() {
            let filtradas = this.filtrar_suscripciones();

            appSuscripcionesSearch.total_de_resultados = filtradas.length;
            this.total_de_paginas = Math.ceil(filtradas.length / this.registros_elegidos);

            let start = (this.pagina_actual - 1) * this.registros_elegidos;
            return filtradas.slice(start, start + this.registros_elegidos);
        }
    }
});
