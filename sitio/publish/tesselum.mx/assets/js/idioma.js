

axios.defaults.headers.common['token'] = global_token;
//axios.defaults.headers.common['idioma'] = global_idioma;
var app = new Vue({
    el: '#app',
    props :["value"] ,
    data:{
        idioma: '',
        idiomas: [],
        nombre_vista:'',
        global_repo: "",
        selected:'',
    },
    mounted:function(){
        this.nombre_vista = (new String(window.location).substring(global_link_home.length + 1,new String(window.location).length)).split('&')[0];
        this.obtener_idiomas();
    },
    methods:{
        obtener_idiomas: function () {
            axios
                .get( global_apiserver + "/public/intermodal/idiomas/")
                .then(response => {
                    if(response.data.response === "error") return;
                    this.idiomas = response.data.idiomas;
                })
                .catch(error => {
                    console.log(error);
                });

            
        },
        cambiar_idioma(idioma) {
            location.href = `./${this.nombre_vista}&idiomasec=${idioma}`;
        },
        cambioVista(vista){
            window.location.href = `${global_link_home}/${vista}&idiomasec=${global_idioma}`;
        },
    }
});