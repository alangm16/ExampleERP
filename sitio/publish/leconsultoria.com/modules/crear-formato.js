axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        vista_secciones: {},
        vista_pregutas: {},
        id: 0,
        acta: {},
        index:0,
        nombre: "",
    },
    async mounted () {
      this.id = id;
      this.obtener_datos_secciones();
    },
    methods: {
      
     obtener_datos_secciones: function() {
      let th = this;
        axios.get(global_apiserver + "/public/leconsultoria/proyecto/secciones/?id=" + this.id)
          .then( response => {
            //console.log(response);
            this.vista_secciones = response.data.SECCIONES;
            this.proyecto = response.data.PROYECTO;
            for (var i = 0; i < this.vista_secciones.length; i++) {
              if(i!=0){
                this.vista_secciones[i].STYLE = "display:none";
              }
              else{
                this.vista_secciones[i].STYLE = "display:block";
              }
            }
          });
      },  
      sumar_index: function() {
        this.index++;
        document.getElementById("vista"+this.index).style.display = "block";
        document.getElementById("vista"+(this.index-1)).style.display = "none";
      },
      restar_index: function() {
        this.index--;
        document.getElementById("vista"+this.index).style.display = "block";
        document.getElementById("vista"+(this.index+1)).style.display = "none";
      },
      agregarPregunta: function(){
        console.log("hola");
       let length = this.vista_secciones.length;
      
       this.vista_secciones[length] = this.vista_secciones[length-1];
       console.log(this.vista_secciones);
       this.vista_secciones = this.vista_secciones;
       this.$forceUpdate();
      },
      guardar_respuestas: function() {
        let th = this;
        let post_data = {
          ID_PROYECTO: this.id,
          RESPUESTAS: this.vista_secciones,
        };
        axios.post(global_apiserver + "/public/leconsultoria/proyecto/respuestas/", post_data)
          .then( response => {
            Swal.fire({
              title: 'Guardado',
              text: 'Se han guardado las respuestas',
              icon: 'success',
              type: 'success',
              confirmButtonText: 'Ok'
            }).then((result) => {
              if (result.value) {
                window.location.href = "../proyecto/"+this.proyecto.ID_PROYECTO;
              }
            });
          });
      }

    },
   
});