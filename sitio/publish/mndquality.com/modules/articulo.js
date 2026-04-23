axios.defaults.headers.common['token'] = global_token; // for all requests

const artiulo = new Vue({
    el: '#vue-content',
    data: {
        articulo:[],
        etiquetas:[]
    },
     mounted:function() {
        this.obtener_articulo();
    },
    methods: {
        obtener_articulo: function(){
            axios.get(global_apiserver + '/public/blog/articulo/?articulo='+id_articulo)
            .then(response => {
              //  console.log(response);
                if(response.data.response === "success"){
                this.articulo = response.data.data;
                this.etiquetas=response.data.data.ETIQUETAS.split(",");
            }
            })
            .catch(function (error) {
                console.log(error);
                
            })
        }
    }
});