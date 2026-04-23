axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        ubicacion: 1,
        cursos: [],
        filtro: "",
        total_de_paginas: null,
        resultados_por_pagina: 25,
        total_de_resultados: 0,
        pagina_actual: 1,
        isLoading: false,
        debounceTimer: null,
        minCharsToSearch: 2,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 25,
    },

    mounted: function()
    {
        this.busca_cursos();
    },

    computed:
    {
        cursos_filtrados()
        {
            return this.cursos;
        }
    },

    watch:
    {
        filtro: function(newValue, oldValue)
        {
            clearTimeout(this.debounceTimer);
            if(newValue.length >= this.minCharsToSearch || newValue.length === 0)
            {
                this.debounceTimer = setTimeout(() =>
                {
                    this.pagina_actual = 1;
                    this.busca_cursos();
                }, 300);
            }
        },
    },

    methods:
    {
        limpiar_filtros: function()
        {
            this.filtro = "";
            this.ejecutar_busqueda();
        },

        cambiar_cantidad_registros: function()
        {
            this.resultados_por_pagina = this.cantidad_registros_elegida;
            this.pagina_actual = 1;
            this.busca_cursos();
        },

        ejecutar_busqueda: function()
        {
            this.pagina_actual = 1;
            this.busca_cursos();
        },

        mover_pagina: function(pagina)
        {
            if(pagina < 1 || pagina > this.total_de_paginas)
            {
                return;
            }
            this.pagina_actual = pagina;
            this.busca_cursos();
        },

        busca_cursos: async function()
        {
            let th = this;
            th.isLoading = true;
            let params = {
                page: th.pagina_actual,
                pageSize: th.resultados_por_pagina
            };
            if(th.filtro && th.filtro.length >= th.minCharsToSearch)
            {
                params.query = th.filtro;
            }
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/cursos/obtener_cursos/', { params: params });
            if(response.data && response.data.response === "success")
            {
                th.cursos = response.data.data || [];
                th.total_de_resultados = response.data.total || 0;
                th.total_de_paginas = th.total_de_resultados > 0 ? Math.ceil(th.total_de_resultados / th.resultados_por_pagina) : 0;
            }
            else
            {
                th.cursos = [];
                th.total_de_resultados = 0;
                th.total_de_paginas = 0;
                if(response.data && response.data.response === "error")
                {
                    toastr.error(response.data.message);
                }
            }
            th.isLoading = false;
        },

        eliminar_curso: async function(id)
        {
            Swal.fire(
            {
                title: "¿Estás seguro de eliminarlo?",
                text: "Este curso ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "#2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    let th = this;
                    let put_data = {
                        ID: id,
                        ARCHIVADO: 1
                    };
                    let response = await axios.put(GLOBAL_APISERVER + '/private/cursos/curso/eliminar/', put_data);
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Curso eliminado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                th.busca_cursos();
                            }
                        });
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            });
        },

        ruta_a_imagen: function(nombre_imagen)
        {
            return GLOBAL_REPOSERVER + "/public/" + nombre_imagen;
        },
    }
});
