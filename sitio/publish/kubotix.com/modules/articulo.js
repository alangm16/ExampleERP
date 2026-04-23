axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: "#vue-content",
    data: {
        permalink: null,	
        datos_generales: [],
        secciones: [], 

    },
    mounted: function () {
        this.get_articulo();
    },
    methods: {
        get_articulo: async function () {
            let url = window.location.href;
            let wawa = url.split('/');
            this.permalink = wawa.slice(-1);
            let response = await axios.get(global_apiserver + '/public/blog/articulo/?articulo=' + this.permalink);
            this.datos_generales = response.data.data;
            console.log(response);            
            this.get_secciones();
        },
        get_secciones: async function () {
            let response = await axios.get(global_apiserver + '/public/blog/articulo/secciones/?articulo=' + this.permalink);
            this.secciones = response.data.data;
        }
    }
});