axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#verificacion',
    data: {        
        medio_verificar: "",
        inversionista: {},
    },
    mounted: function() {
        console.log(id);
        if(id) {
            this.inversionista.ID = id;
        }
            this.medio_verificar = "correo";
    },
    methods: {
        verificar: function() {
            if(!this.inversionista.ID) return Swal.fire("¡Error!","Error", "warning");
            if(!this.inversionista.CODIGO) return Swal.fire("¡Error!","Escribe el código para verificar", "warning");
                let put_data = {
                    ID: this.inversionista.ID,
                    CODIGO_VERIFICACION: this.inversionista.CODIGO,
                    MEDIO: this.medio_verificar
                } 
                axios
                    .put(global_apiserver + "/public/crowfounding/verificar/correo/inversionista/", put_data)
                    .then(response => {
                        console.log(response);
                        if(response.data.response === "error"){
                            Swal.fire('Error', response.data.message, 'warning');
                        }else{                        
                            Swal.fire({
                                title: "Excelente!",
                                text: "Datos guardados correctamente",
                                icon: "success",
                                timer: 3000,
                                buttons: false,
                                showConfirmButton: false
                            }).then(() => {
                                   window.location = "./formulario?id="+response.data.data; 
                            });                              
                        }                      
                    })
                    .catch(error => {
                        console.log(error);
                    })
        }
    },
});