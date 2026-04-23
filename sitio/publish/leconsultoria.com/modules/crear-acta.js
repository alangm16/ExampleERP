axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        proyecto: {},
        id: 0,
        cliente: {},
        acta:{"CC":""},
        dia: '',
        mes: '',
        year: '',
        hora: '',
    },
    
    async mounted () {
      
      console.log("mountedd");
      this.id = id;
      this.obtener_datos_proyecto();
      //obtener dia de hoy ff dd
        var d = new Date();
        var day = d.getDate();
        var month = d.getMonth() + 1;
        var year = d.getFullYear();
        this.dia = day;
        //mes de numero a texto
        if(month == 1){
            this.mes = "Enero";
        }
        if(month == 2){
            this.mes = "Febrero";
        }
        if(month == 3){
            this.mes = "Marzo";
        }
        if(month == 4){
            this.mes = "Abril";
        }
        if(month == 5){
            this.mes = "Mayo";
        }
        if(month == 6){
            this.mes = "Junio";
        }
        if(month == 7){
            this.mes = "Julio";
        }
        if(month == 8){
            this.mes = "Agosto";
        }
        if(month == 9){
            this.mes = "Septiembre";
        }
        if(month == 10){
            this.mes = "Octubre";
        }
        if(month == 11){
            this.mes = "Noviembre";
        }
        if(month == 12){
            this.mes = "Diciembre";
        }
        this.year = year;
        this.hora = d.getHours() + ":" + d.getMinutes();
    },
    methods: {
     obtener_datos_proyecto: function() {
        axios.get(global_apiserver + "/public/leconsultoria/proyecto_le/?id=" + this.id)
          .then( response => {
            console.log(response);
           this.proyecto = response.data.PROYECTO;
           //this.acta = response.data.ACTA;
           this.cliente = response.data.CLIENTE;
          });
      },
      guardarActa: function() {
        let postdata = this.acta;
        axios.post(global_apiserver + "/public/leconsultoria/acta_le/?id=" + this.id, postdata)
            .then( response => {
                console.log(response);
                if (response.data.response == 'success'){
                    swal.fire({
                        title: 'Guardado',
                        text: 'Se ha guardado correctamente',                        
                        icon: 'success',
                        confirmButtonText: 'Ok'
                    }).then((result) => {
                        if (result.value) {
                            window.location.href = "../proyecto/"+this.id;
                        }
                    });
                }  
                else{
                    swal.fire({
                        title: '¡Error!',
                        text: response.data.message,                        
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    }).then((result) => {
                        if (result.value) {
                            
                        }
                    });
                }              
            }
        );
      }
    }
});