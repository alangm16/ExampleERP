axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-app-blog',
    data:
    {
        pagina_actual: 1,
        categoria: "",
        busqueda: "",
        articulos: [],
        total_de_resultados: 0,
        loaded: false,
        hoverId: null,
        articulos_crudos: [],
        totalPaginas: 1,
        porPagina: 9
    },

    mounted: async function()
    {
        await this.get_all_articulos(1);
        this.$forceUpdate();
    },

    methods:
    {
        get_all_articulos: async function(pagina = 1)
        {
            this.pagina_actual = pagina;
            if(this.busqueda && this.busqueda.trim() !== "")
            {
                await this.buscar_articulos();
                return;
            }
            try
            {
                let response = await axios.get(`${global_apiserver}/public/blog/articulos/paginacion/?p=1&c=${this.categoria}`);
                this.articulos_crudos = response.data.data;

                this.articulos_crudos = response.data.data.sort((a, b) => {
                    return new Date(b.FECHA_PUBLICACION) - new Date(a.FECHA_PUBLICACION);
                });

                this.total_de_resultados = this.articulos_crudos.length;
                this.totalPaginas = Math.ceil(this.total_de_resultados / this.porPagina);
                this.updateArticulosVisibles();
                this.loaded = true;
            }
            catch (error)
            {
            }
        },

        buscar_articulos: async function()
        {
            if(!this.busqueda || this.busqueda.trim() === "")
            {
                this.pagina_actual = 1;
                await this.get_all_articulos(1);
                return;
            }
            this.pagina_actual = 1;
            try
            {
                let response = await axios.get(`${global_apiserver}/public/blog/articulos/buscar/?b=${encodeURIComponent(this.busqueda)}&c=${this.categoria}&p=1`);
                this.articulos_crudos = response.data.data;

                this.articulos_crudos = response.data.data.sort((a, b) => {
                    return new Date(b.FECHA_PUBLICACION) - new Date(a.FECHA_PUBLICACION);
                });

                this.total_de_resultados = response.data.total || this.articulos_crudos.length;
                this.totalPaginas = Math.ceil(this.total_de_resultados / this.porPagina);
                this.updateArticulosVisibles();
                this.loaded = true;
            }
            catch (error)
            {
            }
        },

        updateArticulosVisibles()
        {
            const inicio = (this.pagina_actual - 1) * this.porPagina;
            const fin = inicio + this.porPagina;
            this.articulos = this.articulos_crudos.slice(inicio, fin);
        },

        getPagina(p)
        {
            this.pagina_actual = p;
            this.updateArticulosVisibles();
        },

        imgStyle(id)
        {
            return {
                width: '100%',
                height: '250px',
                objectFit: 'cover',
                objectPosition: 'center top',
                display: 'block',
                transition: 'opacity .35s ease',
                opacity: this.hoverId === id ? 0.35 : 1
            };
        }
    }
});
