axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevaetiqueta: true,
        etiquetas:[],
        nueva_etiqueta:"",
       
    },
    mounted: function() {
        let th = this;
        this.obtener_etiquetas();
        
    },
    methods: {
        insertar_etiqueta:function(){
            if (!this.nueva_etiqueta) { return toastr.error(`Llena el campo "Nombre"`) };
            let post_data = {
                
                NOMBRE: this.nueva_etiqueta,
            }
            axios
                .post(
                    GLOBAL_APISERVER + '/private/control-caja/etiqueta/',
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
        abrir_modal: function () {
            this.nueva_etiqueta = ""
            $("#modal-nueva-etiqueta").modal("show");
        },
        confirmacion: function(index){
            Swal.fire({
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText:'Cancelar',
                confirmButtonText: 'Si, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                  this.inactivo(index);
                }
              })
        },
        inactivo:function(index){
            let put_data = {
               ACTIVO: 0,
                ID:this.etiquetas[index.index]["ID"]
            }
            
            axios.put(GLOBAL_APISERVER + '/private/control-caja/etiqueta_inactiva/', put_data
              ).then(function(response) {
                 
                  if(response.data.response === "success"){
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Se elimino la etiqueta",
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
        actualizar_etiqueta: function(index) {
           
            
            let put_data = {
                NOMBRE: this.etiquetas[index.index]["NOMBRE"],
                ID:this.etiquetas[index.index]["ID"]
            }
            
            axios.put(GLOBAL_APISERVER + '/private/control-caja/etiqueta/', put_data
              ).then(function(response) {
                 
                  if(response.data.response === "success"){
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Se a actualizado la etiqueta",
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
        actualizar_etiqueta: function(index) {
           
            
            let put_data = {
                NOMBRE: this.etiquetas[index.index]["NOMBRE"],
                ID:this.etiquetas[index.index]["ID"]
            }
            
            axios.put(GLOBAL_APISERVER + '/private/control-caja/etiqueta/', put_data
              ).then(function(response) {
                 
                  if(response.data.response === "success"){
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Se a actualizado la etiqueta",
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
        obtener_etiquetas:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/control-caja/caja_etiquetas/' )
                .then(response => {
                   
                    if(response.data.errors==="No hay datos para esta combinación de parámetros")
                    {
                        this.vistaNuevaconfiguracion=true;
                    }else{
                        this.etiquetas=response.data.data;
                        this.vistaNuevaetiqueta=false;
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
                            text: "Se a guardado la etiqueta",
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