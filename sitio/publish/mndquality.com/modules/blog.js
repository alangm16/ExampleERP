axios.defaults.headers.common['token'] = global_token; // for all requests

const blog = new Vue({
    el: '#vue-content',
    data: {
        articulos:[],
        articulos_destacados:[],
    },
    mounted:function() {
        this.obtener_articulos();
    },
    methods: {
        obtener_articulos: function(){
            axios.get(global_apiserver + '/public/blog/articulos/activos/')
            .then(response => {
                if(response.data.response === "success"){
                this.articulos = response.data.data;
                this.articulos_destacados = Object.values(this.articulos).slice(0,3);
            }
            })
            .catch(function (error) {
                console.error(error);
            })
        },
    }
});