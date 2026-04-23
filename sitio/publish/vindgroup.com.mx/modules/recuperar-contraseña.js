axios.defaults.headers.common['token'] = token;
var app = new Vue({
    el: '#vue-content',
    data: {
        contraseñas: {},
        token_mail: "",
    },
    async mounted () {
        this.token_mail = token_email;
        $("header, footer").hide();
    },
    methods: {
       validar: async function() {
            let num = false, mayus = false, letras = false; 
            if (!this.contraseñas.PASS1) {
                Swal.fire('Atención', 'Favor de llenar los campos', 'warning');
                return;
            }
            if (!this.contraseñas.PASS2) {
                Swal.fire('Atención', 'Favor de llenar los campos', 'warning');
                return;
            }  
            if (this.contraseñas.PASS1!=null && this.contraseñas.PASS2!=null && this.contraseñas.PASS1!=this.contraseñas.PASS2) {
                Swal.fire('Las contraseñas no coinciden', 'Por favor verifique', 'warning');
                return;
            } 
            if (this.contraseñas.PASS1.length < 8 && this.contraseñas.PASS2.length < 8) {
                Swal.fire('Atención', 'La contraseña debe tener más de ocho caracteres', 'warning');
                }else{
                num=true;
                }
            if ( this.contraseñas.PASS1.match(/[A-Z]/) == null && this.contraseñas.PASS2.match(/[A-Z]/) == null) {
                Swal.fire('Atención', 'La contraseña debe contener al menos una mayúscula', 'warning');
                }else{
                mayus=true;
                }
            if (this.contraseñas.PASS1.match(/\d/) == null && this.contraseñas.PASS2.match(/\d/) == null) {
                Swal.fire('Atención', 'La contraseña debe contener al menos un número', 'warning');
                }else{
                letras=true;
                }
            if(letras==true && mayus==true && num==true){             
            try {                      
                let put_data=
                {
                    TOKEN: this.token_mail,
                    PASSWORD: this.contraseñas.PASS1
                }
                let response = await axios.put(`${global_apiserver}/public/usuarios/password/usuarios/publico/`, put_data);
                    console.log(response);

                    if(response.data.response === "error"){
                    return Swal.fire('Error', response.data.message, 'warning');
                    } else{                       
                 
                        if(tipo != "app"){
                        window.location = "./login";
                        Swal.fire("Excelente!","Contraseña actualizada", "success");  
                        } else{
                            Swal.fire("Excelente!","Contraseña actualizada regresa a la app", "success").
                            then((result) => {
                                if (result.value) {
                                    window.location = "./login";
                                }
                            });
                            
                            //confirmacion del fire 
                                     
                        }                      
                    }
                }catch(error){
                    console.log(error);
                }

            }
    },
    }
});