axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content1',
    data: {                        
        recentPost: [],     
        categorias: [],
    },
    mounted: async function() {
      this.getRecentPost();
      this.getCategorias();
    },
    methods: {        
        getRecentPost: function () {
            axios
            .get(`${global_apiserver}/public/blog/articulos_by_date/`)
            .then(response => (this.recentPost = response.data.data))            
        },
        getCategorias: function () {
            axios
            .get(`${global_apiserver}/public/blog/articulos/porcategoria/`)
              .then(response => {
                let res = response.data.data
                this.categorias = res;
                // this.categoria1 = {
                //   "ID": res[0].ID,"NOMBRE": res[0].CATEGORIA, "PERMALINK": this.generar_permalink(res[0].CATEGORIA)
                // };
                // this.categoria2 = {
                //   "ID": res[1].ID,"NOMBRE": res[1].CATEGORIA, "PERMALINK": this.generar_permalink(res[1].CATEGORIA)
                // };
                // this.categoria3 = {
                //   "ID": res[2].ID,"NOMBRE": res[2].CATEGORIA, "PERMALINK": this.generar_permalink(res[2].CATEGORIA)
                // };
                // this.categoria4 = {
                //   "ID": res[3].ID,"NOMBRE": res[3].CATEGORIA, "PERMALINK": this.generar_permalink(res[3].CATEGORIA)
                // };
              })   
        },
            
    }
});