axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        //Variables requeridas para cualquier formulario
        vistaIsNuevo: true,
        id: null,
        errors_inputs: [],
        //Variables de acuerdo con el formaulario
        textNombre: "",
        textTipo: ""
    },
    mounted: async function(){
        this.id = id;
        // Se activa el flujo para actualizar un registro exsitente
        if(id) {
            this.vistaIsNuevo = false;
            this.obtener_parque();
        }
        // se activa el flujo para insertar un nuevo registro
        else{
            this.vistaIsNuevo = true;
        }
    },
    methods: {
        cancel: async function (){
            //Variables requeridas para cualquier formulario
            this.vistaIsNuevo = true,
            this.id = null,
            this.errors_inputs = [],
            //Variables de acuerdo con el formaulario
            this.textNombre = "",
            this.textTipo = ""
        },
        obtener_parque: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/zonaepi/parque/?id='+this.id
                )
            .then(response => {
                let parque = response.data.data;
                this.textNombre = parque.NOMBRE;
                this.textTipo = parque.TIPO;                
            })
            .catch(function (error) {
                console.log(error);
            });

        },
        guardar: function() {
            let th = this;
           
            let send_data = {
                ID: th.id,
                NOMBRE: th.textNombre,
                TIPO: th.textTipo,                               
            };

            console.log(send_data);

            //Si es nuevo, se inserta
            if (th.vistaIsNuevo) { //Voy a insertar
                axios.post(GLOBAL_APISERVER + '/private/zonaepi/parque/', send_data
                    ).then(function(response) {
                        console.log(response)
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Registro insertado",
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            })
                        }
                        else if (response.data.response === 'warning') {
                            let {message, errors} = response.data;
                            
                            th.errors_inputs = errors;

                            toastr.warning(`${message}`);
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }
            //Si no es nuevo, es por qué ya existe y se actualiza
            else { //Voy a actualizar
                axios.put(GLOBAL_APISERVER + '/private/zonaepi/parque/', send_data
                    ).then(function(response) {
                        console.log(response)
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Registro actualizado",
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            })
                        }
                        else if (response.data.response === 'warning') {
                            let {message, errors} = response.data;
                            
                            th.errors_inputs = errors;

                            toastr.warning(`${message}`);
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }

            
        }
    },
});