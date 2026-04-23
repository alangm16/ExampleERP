axios.defaults.headers.common['token'] = global_token;


var app = new Vue({
    el: '#vue-container',
    data: {
      categoria1: {},
      categoria2: {},
      categoria3: {},
      categoria4: {},
    },
    mounted: async function() {
      this.getCategorias(); 
    },
  methods: {        
      generar_permalink(nombre){
      let PERMALINK = nombre.replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi, '');
      return PERMALINK;
      },
      getCategorias: function () {
            axios
            .get(`${global_apiserver}/public/blog/articulos/categorias/`)
              .then(response => {
                let res = response.data.data
                this.categoria1 = {
                  "ID": res[0].ID,"NOMBRE": res[0].CATEGORIA, "PERMALINK": this.generar_permalink(res[0].CATEGORIA)
                };
                this.categoria2 = {
                  "ID": res[1].ID,"NOMBRE": res[1].CATEGORIA, "PERMALINK": this.generar_permalink(res[1].CATEGORIA)
                };
                this.categoria3 = {
                  "ID": res[2].ID,"NOMBRE": res[2].CATEGORIA, "PERMALINK": this.generar_permalink(res[2].CATEGORIA)
                };
                this.categoria4 = {
                  "ID": res[3].ID,"NOMBRE": res[3].CATEGORIA, "PERMALINK": this.generar_permalink(res[3].CATEGORIA)
                };
              })   
        },
        
    }
});