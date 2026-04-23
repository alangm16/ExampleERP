axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        texto,
    },
    mounted:function(){
        this.texto = $(texto).text();
    },
    methods: {
    },
});