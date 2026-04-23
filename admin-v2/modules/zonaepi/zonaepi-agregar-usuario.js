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
        textEmail: "",
        textApellidoPaterno: "",
        textApellidoMaterno: "", 
        textEmailBackup: "",
        idColab: "",
        perfiles: [],
        superadmin: false,
        perfil: "#",        
        parques: [],
        parque: ""
    },
    mounted: async function(){
        this.id = id;
        // Se activa el flujo para actualizar un registro exsitente
        if(id) {
            this.vistaIsNuevo = false;
            this.obtener_tecnico();
        }
        // se activa el flujo para insertar un nuevo registro
        else{
            this.vistaIsNuevo = true;
        }
        this.obtener_parques();
        console.log("hola alberto");
    },
    methods: {
        cancel: async function (){
            //Variables requeridas para cualquier formulario
            this.vistaIsNuevo = true,
            this.id = null,
            this.errors_inputs = [],
            //Variables de acuerdo con el formaulario
            this.textNombre = "",
            this.textEmail = "",
            this.textApellidoMaterno = "", 
            this.textApellidoPaterno = "", 
            this.superadmin = false,
            this.idColab = ""
        },
        obtener_tecnico: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/zonaepi/usuario/?id='+this.id
                )
            .then(response => {
                let equipo = response.data.data;

                console.log(equipo);
               
                this.textNombre = equipo.NOMBRE;
                this.textApellidoPaterno = equipo.APELLIDO_PATERNO;
                this.textApellidoMaterno = equipo.APELLIDO_MATERNO;
                this.textEmail = equipo.EMAIL;   
                this.textEmailBackup = this.textEmail;        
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
                APELLIDO_PATERNO: th.textApellidoPaterno,
                APELLIDO_MATERNO: th.textApellidoMaterno,
                EMAIL: th.textEmail,     
                ID_PARQUE: 1,    
                SUPERADMIN: th.superadmin,
                EMAIL_BACKUP: th.textEmailBackup
            };

            console.log(send_data);

            let correo = this.textEmail;

            //Si es nuevo, se inserta
            if (th.vistaIsNuevo) { //Voy a insertar
                axios.post(GLOBAL_APISERVER + '/private/zonaepi/usuario/', send_data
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
                                    axios
                                    .get( GLOBAL_APISERVER + "/public/usuarios/recuperapass/?email="+ correo)
                                    .then(response => {
                                        console.log("ok");
                                        if(response.data.response === "success"){
                                            Swal.fire("Excelente!","Se a enviado correo para reestablecer contraseña a " + correo, "success", "aceptar").
                                            then(result =>{
                                                if(result.isConfirmed){
                                                    location.reload();
                                                }
                                            });
                                        }
                                    })
                                    .catch(error => {
                                        console.log(error);
                                    });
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
                axios.put(GLOBAL_APISERVER + '/private/zonaepi/usuario/', send_data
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