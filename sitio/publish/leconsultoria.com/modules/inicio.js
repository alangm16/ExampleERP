axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        email: '',
        cliente: {},
        proyectos: [],
    },
    
    async mounted () {
      
       this.email = EMAIL;
       this.obtener_datos_usuario();

    },
    methods: {
     obtener_datos_usuario: function() {
        axios.get(global_apiserver + "/public/leconsultoria/cliente_le/?email=" + this.email)
          .then( response => {
            this.cliente = response.data.CLIENTE;
            this.proyectos = response.data.PROYECTOS;
             console.log(response);
          });
      }
    }
});