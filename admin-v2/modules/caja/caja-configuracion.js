axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevaconfiguracion: true,
        max:"",
        min:"",
        ventas:"",
        id:"",
    },
    mounted: function() {
        let th = this;
        this.obtener_configuracion();
        
    },
    methods: {
        obtener_configuracion:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/control-caja/caja-configuracion/' )
                .then(response => {
                   
                    if(response.data.errors==="No hay datos para esta combinación de parámetros")
                    {
                        this.vistaNuevaconfiguracion=true;
                    }else{
                        this.max=response.data.data.MAXIMO;
                        this.min=response.data.data.MINIMO;
                        this.ventas=response.data.data.ETIQUETA;
                        this.id=response.data.data.ID;
                        this.vistaNuevaconfiguracion=false;
                    }
                }).catch(error => {
                   	console.log(error);
                });
        },
        guardar_configuracion:function()
        {   
            if (!this.max) { return toastr.error(`Llena el campo "Maximo"`) };
            if (!this.max) { return toastr.error(`Llena el campo "Minimo"`) };
            if (this.max < this.min) { return toastr.error(`El minimo es mayor que el maximo`) };
            if (!this.ventas) { return toastr.error(`Llenar el campo "Etiqueta"`) };
            let post_data = {
                MAXIMO: this.max,
                MINIMO: this.min,
                ETIQUETA: this.ventas,
            }
            axios
                .post(
                    GLOBAL_APISERVER + '/private/control-caja/configuracion/',
                    post_data
                )
                .then(response => {
                    
                    if (response.data.response == "success") {

                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Se a guardado la configuarion",
                            icon: "success",
                            
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }});

                     
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });

        },
        editar_configuracion:function(){
            if (!this.max) { return toastr.error(`Llena el campo "Maximo"`) };
            if (!this.max) { return toastr.error(`Llena el campo "Minimo"`) };
            if (this.max < this.min) { return toastr.error(`El minimo es mayor que el maximo`) };
            if (!this.ventas) { return toastr.error(`Llenar el campo "Etiqueta"`) };
            let put_data = {
                MAXIMO: this.max,
                MINIMO: this.min,
                ETIQUETA: this.ventas,
                ID:this.id
            }
            axios.put(GLOBAL_APISERVER + '/private/control-caja/configuracion/', put_data
              ).then(function(response) {
                  console.log(response);
                  if(response.data.response === "success"){
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Se a actualizado la configuarion",
                        icon: "success",
                        
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload();
                        }});
                  }
                  else {
                      toastr.error(response.data.message);
                  }
              })
              .catch(function(error){
                  console.log(error);
              });

        },
       
        
      
       
    	
    	  

    }
});