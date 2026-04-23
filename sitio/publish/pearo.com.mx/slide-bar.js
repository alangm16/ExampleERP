axios.defaults.headers.common['token'] = global_token; // for all requests
var appSlide = new Vue({
    el: '#main-content-slide',
    data: {
        serviciosContratar:[],
        serviciosSelect: []
    },
    mounted: function(){
    	this.obtenerServiciosNoContratados();
    },
    methods: {
    	obtenerServiciosNoContratados: async function(){
            await axios.get( global_apiserver + "/public/pearo/get_servicios_no_contratados_empresa/")
            .then(response => {
                this.serviciosContratar = response.data.data;

            })
        },
        enviarSolicitud: async function(){
            var params = "?";
            params = params + "nombre=" + this.empresaData.NOMBRE_CONTACTO + " de " + this.empresaData.NOMBRE;
            params = params + "&apellidos=" + this.empresaData.NOMBRE;
            params = params + "&celular=" + this.empresaData.TELEFONO_CONTACTO;
            params = params + "&correo=" + this.empresaData.EMAIL_CONTACTO;
            params = params + "&mensaje= Hola, quisiera contratar los siguientes servicios " + this.serviciosSelect;
            axios
                .get(
                    global_apiserver + "/public/website/sendmail/"+params
                )
                .then(response => {
                  console.log(response);
                  if (response.data.response == "ok"){
                    Swal.fire('¡Muy bien!', 'Se ha enviado tu solicitud', 'success');
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
        }
    },
});