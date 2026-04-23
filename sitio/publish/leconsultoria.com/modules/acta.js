axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        proyecto: {},
        id: 0,
        cliente: {},
        acta:{"CC":""},
        fecha: "",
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
        // yy mm dd
        this.fecha = d.getFullYear() + "-" + (d.getMonth() + 1 > 10 ? d.getMonth() + 1 : "0" + (d.getMonth() + 1)) + "-" + (d.getDate() > 10 ? d.getDate() : "0" + d.getDate());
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
    guardar: function(){
        let th = this;
        let putdata = this.acta;
        axios.put(global_apiserver +"/public/leconsultoria/acta_le/?id=" + this.id, putdata)
        .then((response) => {
            swal.fire({
                title: 'Guardado',
                text: 'Se ha guardado correctamente',
                type: 'success',
                icon: 'success',
                confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    location.href = "../proyecto/"+th.id;
                }
            });
        }); 
   
    },
    obtener_datos_proyecto: function() {
        let th = this;
        axios.get(global_apiserver + "/public/leconsultoria/proyecto_le/?id=" + this.id)
          .then( response => {
            console.log(response);
           this.proyecto = response.data.PROYECTO;
           this.acta = response.data.ACTA[1];
           th.fecha = th.acta.FECHA;
            //recorrer el objeto de acta para obtener los datos
            for (var key in th.acta) {                
                if (th.acta.hasOwnProperty(key)) {
                    if(th.acta[key] == 1){
                        th.acta[key] = "";
                    }
                }
            }
           this.cliente = response.data.CLIENTE;
          });
      },
      
      guardarActa: function() {
        let postdata = this.acta;
        axios.put(global_apiserver + "/public/leconsultoria/acta_le/?id=" + this.acta.ID, postdata)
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
      },
      cambiar_fecha: function() {
        this.dia = this.fecha.split("-")[2];
        var month = this.fecha.split("-")[1];
        var year = this.fecha.split("-")[0];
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
        }
    }
});