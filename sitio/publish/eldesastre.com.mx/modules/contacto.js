axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        busqueda: '',
    },
    mounted:function(){
        this.init(); //init will execute at pageload
    },
    methods:{
        init:function(){
            console.log("INICIO");
        },
        enviar_mensaje: function(e){            
            var params = "?";

            if ($("#txtNombre").val() == "") { return; }
            if ($("#txtApellido").val() == "") { return; }
            if ($("#txtEmail").val() == "") { return; }
            if ($("#txtTelefono").val() == "") { return; }
            if ($("#txtSubject").val() == "") { return; }
            if ($("#txtMessage").val() == "") { return; }

            params = params + "nombre=" + $("#txtNombre").val();
            params = params + "&apellidos=" +$("#txtApellido").val();
            params = params + "&celular=" +$("#txtTelefono").val();
            params = params + "&correo=" + $("#txtEmail").val();          
            params = params + "&mensaje=" + "Asunto: " + $("#txtSubject").val() +  "<br/>Mensaje: " + $("#txtMessage").val().replace(/\n/g, "<br/>");
            axios
                .get(
                    global_apiserver + "/public/website/sendmail/"+params
                )
                .then(response => {
                  console.log(response.data.message);
                  console.log(response.data);                 
                  console.log(response);
                  if (response.data.response == "ok"){
                        Swal.fire({
                          title: '¡Muy bien!',
                          text: 'Se ha enviado tu mensaje',
                          icon: 'success',
                          confirmButtonText: 'Continuar'
                        }).then((result) => {
                          if (result.isConfirmed) {
                            document.location.reload(true);
                          }
                        });
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
        },
    },
})