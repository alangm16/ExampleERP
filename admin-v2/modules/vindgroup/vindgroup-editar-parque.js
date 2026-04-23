axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        vistaNuevoparque: true,
        activo: true,
        id: null,
        nombre: "",
        modalidad: "",
        ubicacion: "",
        desarrollador: "",
        fabricante: "",
        turbina: "",
        construcción: "",
        cod: "",
        estado: "",
        capacidad: "",
        aerogeneradores: "",
        acronimo: "",
        errors_inputs: [],
        op_cliente: [], 
        clientes: [],
        parques: [],
        par: "",
        ids_clientes: [],
        etapas_opciones: ["Operación", "Pruebas per-operativas", "Construcción", "Desarrollo"],
    },
    mounted: function() { // init
        let th = this;
        if(id) {
            this.id = id;  
            this.vistaNuevoparque = false;          
            this.obtener_parque();
            this.obtener_clientes_actuales();     
        }
        this.obtener_clientes();        
    },
    computed: {
        capacidad_total_parque: function() {
            return this.aerogeneradores * this.capacidad;
        }
    },
    methods: {
        obtener_parque: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/parque/?id='+this.id
                )
            .then(response => {
                let parque = response.data.data[0];
                this.nombre = parque.PARQUE;
                this.modalidad = parque.MODALIDAD;
                this.ubicacion = parque.UBICACION;
                this.desarrollador = parque.DESARROLLADOR_INVERSIONISTA;
                this.fabricante = parque.FABRICANTE;
                this.turbina = parque.MODELO_DE_TURBINA;
                this.construcción = parque.CONSTRUCCION;
                this.cod = parque.COD;
                this.estado = parque.ESTADO;
                this.capacidad = parque.CAPACIDAD_MW;
                this.aerogeneradores = parque.AEROGENERADORES;
                this.acronimo = parque.ACRONIMO;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        guardar_parque:async function(opcion) {
            let valoresCheck = [];
            $("input[type=checkbox]:checked").each(function(){
                valoresCheck.push(this.value);
            });
            let th = this;
            let post_data = {
                PARQUE: this.nombre,
                MODALIDAD: this.modalidad,
                UBICACION: this.ubicacion,
                DESARROLLADOR_INVERSIONISTA: this.desarrollador,
                FABRICANTE: this.fabricante,
                MODELO_DE_TURBINA: this.turbina,
                CONSTRUCCION: this.construcción,
                COD: this.cod,
                ESTADO: this.estado,
                CAPACIDAD_MW: this.capacidad,
                AEROGENERADORES: this.aerogeneradores,
                ACRONIMO: this.acronimo,
                ID_CLIENTE: valoresCheck             
            }
            console.log(post_data);
            await axios.post(GLOBAL_APISERVER + '/private/vindgroup/parque/', post_data
                ).then(function(response) {
                    if (response.data.response == "success") {
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Parque creado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        const {message, errors} = response.data;
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_parque: async function(opcion){
            let valoresCheck = [];
            $("input[type=checkbox]:checked").each(function(){
                valoresCheck.push(this.value);
            });
            let th = this;
            let put_data = {
                ID: this.id,
                PARQUE: this.nombre,
                MODALIDAD: this.modalidad,
                UBICACION: this.ubicacion,
                DESARROLLADOR_INVERSIONISTA: this.desarrollador,
                FABRICANTE: this.fabricante,
                MODELO_DE_TURBINA: this.turbina,
                CONSTRUCCION: this.construcción,
                COD: this.cod,
                ESTADO: this.estado,
                CAPACIDAD_MW: this.capacidad,
                AEROGENERADORES: this.aerogeneradores,
                ACRONIMO: this.acronimo,
                ID_CLIENTE: valoresCheck              
            }
            console.log(put_data);
            await axios.put(GLOBAL_APISERVER + '/private/vindgroup/parque/', put_data
                ).then(function(response) {
                    console.log(response)
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Parque actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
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
        },
        obtener_clientes: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/clientes/")
                .then(response => {
                    if(response.data.response === "error") return;
                    this.clientes = response.data.data;

                })
                .catch(error => {
                    console.log(error);
                })
        }, 
        obtener_clientes_actuales: function(){
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/clientes/id_parque/?id="+this.id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error("Este parque no cuenta con clientes registrados");
                    this.parques= response.data.data;
                    this.op_cliente = this.parques;
                }).catch(error => {
                    console.log(error);
                });    
        },       
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_parque(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=vindgroup-editar-parque&menu=vindgroup-parques"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=vindgroup-parques&menu=vindgroup-parques"; }
            
        },
    }
});