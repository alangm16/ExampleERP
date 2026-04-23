axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        galeria: [],
        repo: null
    },
    mounted: function() {        
        console.log("ok VUE");
        this.get_galeria();
        this.repo = global_reposerver;
    },
    methods: {        
        get_galeria: async function() {
            let response = await axios.get(global_apiserver + "/public/website/galeria_sitio/");
            this.galeria = response.data.data;
        },
    }
});