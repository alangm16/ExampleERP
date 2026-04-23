axios.defaults.headers.common['token'] = global_token;


var app = new Vue({
    el: '#vue-content1',
    data: {
      articulos: [], 
      filtro,
      URL,
    },
    mounted: async function() {
      this.getArticulos();  
      console.log("EL FILTRO ES: " + this.filtro);
    },
    methods: {        
      getArticulos: function () {
        if (this.filtro == "all") {
          this.URL = `${global_apiserver}/public/blog/articulos/`
        } else {
          this.URL = `${global_apiserver}/public/blog/articulos/bycategoria/?categoria=${filtro}`
        }
        axios
          .get(this.URL)
          .then(response => {
            this.articulos = response.data.data;
            console.log(response.data.data);
          })            
        },
        
    }
});