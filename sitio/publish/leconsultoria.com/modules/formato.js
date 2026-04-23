axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        proyecto: {},
        id: 0,
        acta: {},
    },
    
    async mounted () {
      

    },
    methods: {
     obtener_datos_proyecto: function() {
        axios.get(global_apiserver + "/public/leconsultoria/proyecto_le/?id=" + this.id)
          .then( response => {
            console.log(response);
           this.proyecto = response.data.PROYECTO;
           this.acta = response.data.ACTA;
          });
      }
    }
});