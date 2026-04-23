axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
  el: '#vue-app-blog',
  data: {
    pagina_actual: 1,
    categoria: "",
    articulos: [],
    total_de_resultados: 0,
    loaded: false // Variable de estado de carga
  },
  mounted: async function() {
    console.log("Vue se ha montado correctamente");
    await this.get_all_articulos();
    this.$forceUpdate();
  },
  methods: {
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
    }
  }
});
