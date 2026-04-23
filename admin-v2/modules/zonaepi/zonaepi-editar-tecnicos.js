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
        textTelefono: "", 
        idColab: "",
        planta: "#",
        area: [] ,
        OM: ["HEAD", "COORDINATOR", "PLANT MANAGER", "PLANT SUPERVISOR", "PLAN TECHNICIAN"],
        HSEQ: ["HEAD", "COORDINATOR"],        
        general: ["VISITAS"],
        perfiles: [],
        perfil: [],  //      
        parques: [],
        parque: "",
        textAcronimo: "",
        textCURP: "",
        selectedTipo: "",
        selectedPuesto: ""
    },
    mounted: async function(){
       // console.log("Comprobando si obtener_area se llama directamente...");
        //this.obtener_area();  // Llamada directa para verificar que se ejecute
       // console.log
    
       this.id = id;
       // // Se activa el flujo para actualizar un registro exsitente
      if(id) {
         this.vistaIsNuevo = false;
         this.obtener_tecnico();
        }
       // // se activa el flujo para insertar un nuevo registro
        else{
           this.vistaIsNuevo = true;
        }
       this.obtener_parques();
       console.log("hola alberto");

      this.obtener_area();
      //console.log("hola sam");

      this.obtener_perfil();
      //console.log("hola tu");

    },
    methods: {
        cancel: async function (){
            //Variables requeridas para cualquier formulario
            this.vistaIsNuevo = true,
            this.id = null,
            this.errors_inputs = [],
            //Variables de acuerdo con el formaulario
            this.textNombre = "",
            //this.textAcronimo = "",
            //this.textCURP = "",
            this.textEmail = "",
            this.textTelefono = "", 
            this.idColab = "",
            this.planta = "#",
            this.area = [] ,
            this.OM = ["HEAD", "COORDINATOR", "PLANT MANAGER", "PLANT SUPERVISOR", "PLAN TECHNICIAN"],
            this.HSEQ = ["HEAD", "COORDINATOR"],        
            this.general = ["VISITAS"],
            this.perfiles = [],
            this.perfil = [],
            this.selectedPuesto = []

        },
        onChangeE(){
            if (this.area == "WIND (O&M)" || this.area == "SOLAR (O&M)" || this.area == "HIDRO (O&M)"){
                this.perfiles = this.OM;
                console.log(this.perfiles);
            }
            else if (this.area == "WIND (HSEQ)" || this.area == "SOLAR (HSEQ)" || this.area == "HIDRO (HSEQ)"){
                this.perfiles = this.HSEQ;
                console.log(this.perfiles);
            }     
            else{
                this.perfiles = this.general;
            }       
        },
        obtener_tecnico: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/zonaepi/tecnico/?id='+this.id
                )
            .then(response => {
                let equipo = response.data.data;

                console.log(equipo);
               
                this.textNombre = equipo.NOMBRE;
                this.textAcronimo = equipo.ACRONIMO;
                this.textCURP = equipo.CURP;
                this.textTelefono = equipo.TELEFONO;
                this.textEmail = equipo.EMAIL;
                this.selectedTipo = equipo.AREA; //tipo de personal
                //this.perfil = equipo.PERFIL; //puesto de trabajo
                this.planta = equipo.PLANTA;
                this.idColab = equipo.ID_COLABORADOR;
                this.parque = equipo.ID_PARQUE;
                this.selectedPuesto = equipo.PERFIL;
                this.onChangeE();
            })
            .catch(function (error) {
                console.log(error);
            });

        },
        obtener_parques: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_parques_filtro_superadmin/');            
            this.parques = response.data.data;            
        },

        obtener_area: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_tipos_personal/');
            console.log(response.data)            
            this.area = response.data.data;            
        },

        obtener_perfil: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_puesto_trabajo/');
            console.log(response.data)            
            this.perfil = response.data.data;            
        },

        guardar: function() {
            let th = this;
           
            let send_data = {
                ID: th.id,
                NOMBRE: th.textNombre,
                ACRONIMO: th.textAcronimo,
                CURP: th.textCURP,
                EMAIL: th.textEmail,
                TELEFONO: th.textTelefono,
                AREA: th.selectedTipo,
                PERFIL: th.selectedPuesto,
                PLANTA: th.planta,
                ID_COLABORADOR : th.idColab,
                ID_PARQUE : th.parque          
            };

            console.log(send_data);

            //Si es nuevo, se inserta
            if (th.vistaIsNuevo) { //Voy a insertar
                axios.post(GLOBAL_APISERVER + '/private/zonaepi/tecnico/', send_data
                    ).then(function(response) {
                        console.log(response)
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Registro insertado",
                                icon: "success",
                                confirmButtonText: "aceptar"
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
                axios.put(GLOBAL_APISERVER + '/private/zonaepi/tecnico/', send_data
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