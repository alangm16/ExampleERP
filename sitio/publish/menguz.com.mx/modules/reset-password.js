// axios.defaults.headers.common['token'] = global_token; // for all requests

// var mailReset = new Vue({
//   el: '#mailReset',
//   data: {
//     email: '',
//     trigger: false
//   },
//   mounted: async function() {
//   },
//   methods: {

//     mailPassReset: async function() {
//       await axios({
//         method: 'get',
//         url: (`${global_apiserver}/public/usuarios/recuperapass/usuario/publicos/`),
//         data: {
//           'e': this.email,
//         }
//       })
//       .then(response => {
//         console.log(response);
//       })
//     }

//   }
// })

axios.defaults.headers.common['token'] = token;
var app = new Vue({
    el: '#mailReset',
    data: {
        contraseñas: {},
        token_mail: "",
        correo: "",
        link_token: "",
        email_instancia: "",
        template_mailjet: "",
        titulo: ""
    },
    async mounted () {
        $("header, footer").hide();
    },
    methods: {
        recuperar: async function() {
        if(this.correo!=""){
        try {                      
            let response = await axios.get(`${global_apiserver}/public/usuarios/get/usuario/?email=` + this.correo);
                console.log(response);
                if(response.data.response === "error"){
                return Swal.fire('Error', response.data.message, 'warning');
                } else{                       
                this.link_token = response.data.data.LINK_TOKEN;
                this.email_instancia=response.data.data.EMAIL_INSTANCIA;
                this.template_mailjet=response.data.data.ID_TEMPLATE_MAILJET;
                this.titulo=response.data.data.TITULO;
                this.enviar_correo();        
                }
            }catch(error){
                console.log(error);
            }
        }else{
            return Swal.fire('Atención!','Por favor, ingrese su correo','warning');
        }
        },
        enviar_correo: async function(){
        try {                      
            let response = await axios.get(`${global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=` + this.correo +`&link=`+this.link_token+`&titulo=`+this.titulo+`&template=`+this.template_mailjet+`&einstancia=`+this.email_instancia);
                console.log(response);
                if(response.data.response === "error"){
                    Swal.fire({
                            title: "Error",
                            text: "Error al generar petición: " + response,
                            icon: "error",
                            comfirmButtonText: "Ok"
                            }).then(result => {
                            if (result.isConfirmed) {
                                window.location = "./correo-contraseña";
                            }else{
                        }
                    })
                } else{                       
                    Swal.fire({
                            title: "¡Excelente!",
                            text: "Se ha enviado un correo para recuperar tu contraseña",
                            icon: "success",
                            comfirmButtonText: "Ok"
                            }).then(result => {
                            if (result.isConfirmed) {
                                window.location = "./login";
                            }else{
                            }
                    })                    
                }
            }catch(error){
                console.log(error);
            }
        }
    }
});