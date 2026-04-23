axios.defaults.headers.common['token'] = global_token;

var app = new Vue ({
    el: '#vue-content-articulo',
    data: {
        permalink: null,	
        datos_generales: [],
        secciones: [], 
        articulos_featured: [],
        ID:"",
        imagen: [],
        url: "",
        categoria:"",
        todas_categorias:[],
        pagina_actual: 1,
        articulos: [],
        total_de_resultados: 3,   

    },
    mounted: async function () {
        this.get_all_categorias();
        this.get_articulo();
        await this.get_all_articulos();
    },
    methods: {
        get_all_categorias: async function(){
            let th = this;
            let response = await axios.get(global_apiserver + '/public/blog/articulos/categorias/');
            th.todas_categorias = response.data.data;
        },
        get_articulo: async function () {
            let url = window.location.href;
            let wawa = url.split('/');
            this.permalink = wawa.slice(-1);
            let response = await axios.get(global_apiserver + '/public/blog/articulo/?articulo=' + this.permalink);
            this.datos_generales = response.data.data;
            ID = response.data.data.ID;
			this.ID = ID;
            this.get_secciones();
            this.get_featured(this.ID);
        },
        get_secciones: async function () {
            let response = await axios.get(global_apiserver + '/public/blog/articulo/secciones/?articulo=' + this.permalink);
            this.secciones = response.data.data;
            console.log(this.secciones); 
            for (const key in this.secciones) {
                let seccion = this.secciones[key];
                if (seccion.TIPO === 'youtube') {
                    this.secciones[key].VALUE = seccion.VALUE.replace("/watch?v=", "/embed/");
                };
                if (seccion.TIPO === 'imagen') {
                    this.secciones[key].VALUE = JSON.parse(seccion.VALUE);
                };
            }
        },
        get_featured: async function () {
            let response = await axios.get(global_apiserver + '/public/blog/articulos/featured/?id_art=' + this.ID);
            this.articulos_featured = response.data.data;
            console.log(this.articulos_featured)
        },

        get_all_articulos: async function() {
            try {
              console.log("Obteniendo artículos...");
              let response = await axios.get(`${global_apiserver}/public/blog/articulos/paginacion/?p=${this.pagina_actual}&c=${this.categoria}`);
              this.articulos = response.data.data;
              this.total_de_resultados = response.data.total;
              console.log("Artículos obtenidos:", this.articulos);
              this.loaded = true; // Indicar que la carga ha finalizado
              this.$nextTick(function() {
                console.log("DOM actualizado");
              });
            } catch (error) {
              console.error("Error al obtener los artículos:", error);
            }
          },
          getLimitedArticulos() {
            // Ordenar los artículos por fecha de publicación de manera descendente
            let sortedArticulos = this.articulos.sort((a, b) => new Date(b.FECHA_PUBLICACION) - new Date(a.FECHA_PUBLICACION));
            // Limitar los artículos a los 3 más recientes
            return sortedArticulos.slice(0, 3);
          }
    }

});