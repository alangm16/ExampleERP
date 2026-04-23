axios.defaults.headers.common['token'] = global_token; // for all requests

var appContacto = new Vue({
    el: "#vue-content",
    data: {
        message: "Hello from Vue"
    },
    mounted: function(){
        this.init();
    },
    methods:{
        init:function(){
            console.log("Hola desde Vue :)");
        },
        enviarEmail:function(){
            var params = "?";
            if($("#template-contactform-name").val() == ""){return Swal.fire('¡Error!','Debes de llenar todos los campos','error');}
            if($("#template-contactform-email").val() == ""){return Swal.fire('¡Error!','Debes de llenar todos los campos','error');}
            if($("#template-contactform-text").val() == ""){return Swal.fire('¡Error!','Debes de llenar todos los campos','error');}
            params = params + "nombre=" + $("#template-contactform-name").val();
            params = params + "&apellidos=" + $("#template-contactform-lastname").val();
            params = params + "&celular=" + $("#template-contactform-phone").val();
            params = params + "&correo=" + $("#template-contactform-email").val();
            params = params + "&mensaje=" + $("#template-contactform-text").val().replace(/\n/g, "<br/>");
            axios.get(
                global_apiserver + "/public/website/sendmail/"+params
            )
            .then(response => {
                console.log(response.data.data);
                if(response.data.response == "ok"){
                    Swal.fire('¡Muy bien!','Se ha enviado tu mensaje','success');
                    $("#template-contactform-name").val("");
                    $("#template-contactform-lastname").val("");
                    $("#template-contactform-phone").val("");
                    $("#template-contactform-email").val("");
                    $("#template-contactform-text").val("");
                }
            })
            .catch(function (error){
                console.log(error);
            })
        }
    }
})

document.getElementById('vue-content').addEventListener('submit', (e)=>{
    e.preventDefault();
})