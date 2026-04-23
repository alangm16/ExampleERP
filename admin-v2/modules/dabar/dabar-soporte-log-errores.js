axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        filtro_status: "",
        total_de_resultados: "",
        tipos_disponibles: []
    },

    mounted: function()
    {
        this.obtener_tipos_disponibles();
    },

    methods:
    {
        ejecutar_busqueda: async function()
        {
            app.pagina_actual = 1;
            await app.filtrar_errores();
        },

        set_filtro: function(TIPO)
        {
            this.filtro_status = TIPO;
            this.ejecutar_busqueda();
        },

        obtener_tipos_disponibles: async function()
        {
            try
            {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/dabar/log_errores_tipos_disponibles/`);
                if(response.data.response === "success")
                {
                    this.tipos_disponibles = response.data.data || [];
                }
            }
            catch(error)
            {
                this.tipos_disponibles = [];
            }
        }
    }
});

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        errores: [],
        total_de_registros: 0,
        total_de_paginas: 1,
        pagina_actual: 1,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 50
    },

    mounted: function()
    {
        this.filtrar_errores();
    },

    methods:
    {
        async filtrar_errores()
        {
            bloquear_elemento('body', '#000', 0.2, null, 'Cargando errores...');
            try
            {
                let query = `pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`;
                if(appSearch.busqueda.trim())
                {
                    query += `&busqueda=${encodeURIComponent(appSearch.busqueda.trim())}`;
                }
                if(appSearch.filtro_status)
                {
                    query += `&filtroStatus=${encodeURIComponent(appSearch.filtro_status)}`;
                }
                const response = await axios.get(`${GLOBAL_APISERVER}/private/dabar/log_errores_obtener_objeto/?${query}`);
                const data = response.data;
                this.errores = data.data || [];
                this.total_de_registros = data.total || 0;
                this.total_de_paginas = this.cantidad_registros_elegida > 0 ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
                appSearch.total_de_resultados = this.total_de_registros;
            }
            catch(error)
            {
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudieron cargar los errores. Inténtalo de nuevo más tarde.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
            desbloquear_elemento('body');
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000', 0.2, null, 'Cargando errores...');
            this.pagina_actual = 1;
            await this.filtrar_errores();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento('body', '#000', 0.2, null, 'Cargando errores...');
            this.pagina_actual = _p;
            await this.filtrar_errores();
            desbloquear_elemento('body');
        }
    }
});

function bloquear_elemento(_obj, _overlayColor, _opacity, _state, _message)
{
    KTApp.block(_obj);
}

function desbloquear_elemento(_obj)
{
    KTApp.unblock(_obj);
}
