axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	
      password: {},
      usuario: {},
     

       
    },
    mounted: function() {
        this.obtener_datos();  
        
    },
    methods: {
        obtener_datos:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/superadmin/usuario_profile/' )
                .then(response => {
                  
                    this.usuario=response.data.data;
                    this.usuario.IMAGEN_M=GLOBAL_PUBLIC_REPO+"/"+this.usuario.IMAGEN;
                   
                       
                }).catch(error => {
                   	console.log(error);
                });
        },
        cambiar_password:  function(){
            if(this.password.NUEVA !==this.password.REPETIR) return toastr.error(`Las contraseñas no coinciden`)
            let emails = new RegExp(/(?=\w*\d)(?=\w*[A-Z])(?=\w*[a-z])\S{8,16}$/);
            let res2 = emails.test(this.password.NUEVA.trim());
           
           

            axios
                .get( GLOBAL_APISERVER + '/private/superadmin/password/?actual='+this.password.ACTUAL+"&nueva="+this.password.NUEVA )
                .then(response => {
                  
                   if(response.data.response === "warning"){

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'La contraseña actual es incorrecta',
                       
                      })
                      this.password.ACTUAL= null;

                   }else if(response.data.response ==="success")
                   {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Excelente!',
                        text: 'La contraseña a sido cambiada',
                       
                      })
                      this.password={};

                   }
                   
                       
                }).catch(error => {
                   	console.log(error);
                });



        }

       

      
        

            
            
           
           
    
       
       
        
      
       
    	
    	  

    }
});