axios.defaults.headers.common['token'] = global_token; // for all requests

var appContacto = new Vue({
    el: "#vue-content",
    data: {
    },
    mounted: function(){
        
    },
    methods:{
        enviarEmail: function(){
            let params = "?";
            if($("#contactform-name").val() == "" 
                || $("#contactform-email").val() == "" 
                || $("#contactform-text").val() == "" ) {
                return Swal.fire('¡Error!','Debes de llenar todos los campos','error');
            }
            params = params + "nombre=" + $("#contactform-name").val();
            params = params + "&celular="; //sin valor para esta instancia
            params = params + "&correo=" + $("#contactform-email").val();
            params = params + "&mensaje=" + $("#contactform-text").val().replace(/\n/g, "<br/>");
            axios.get(
                global_apiserver + "/public/website/sendmail/"+params
            )
            .then(response => {
                console.log(response.data.data);
                if(response.data.response == "ok"){
                    Swal.fire('¡Muy bien!','Se ha enviado tu mensaje','success');
                    $("#contactform-name").val("");
                    $("#contactform-email").val("");
                    $("#contactform-text").val("");
                }
            })
            .catch(function (error){
                console.log(error);
            })
        },
    }
})

document.getElementById('vue-content').addEventListener('submit', (e)=>{
    e.preventDefault();
})