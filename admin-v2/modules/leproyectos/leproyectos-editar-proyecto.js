axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        vistaNuevoProyecto: true,
        activo: true,
        id: null,
        nombre: "",
        clientes: [],
        actas:[],
        op_cliente_selected: {selected: null},
        op_acta_selected: {selected: null},
        op_status_selected: {selected: null},
        op_etapa_selected: {selected: null},
        catalogo_checklist: [],
        catalogo_actividades: [],
        status_opciones: ["Activo", "Finalizado"],
        poblacion_fija:"",
        poblacion_flotante:"",
        numero_edif:"",
        nivel_edif:"",
        errors_inputs: [],
        inicio: "",
        fin: "",
       consultor:{},
        fabricante: "",
        supervisor: "",
        estado: "",
        etapa : "",
        ley:"",
        option_acta:[ {
            RESPONSABLE: false,R_SUPLENTE: false,
            COORDINADOR: false,C_SUPLENTE: false,
            JEFE_EDIFICIO: false,J_E_SUPLENTE: false,
            JEFE_PISO: false,J_P_SUPLENTE: false,
            JEFE_AUXILIOS: false,J_A_SUPLENTE: false,
            JEFE_PREVENCION: false,PREVENCION_SUPLENTE: false,
            JEFE_EVACUACION: false,EVACUACION_SUPLENTE: false,
            JEFE_BUSQUEDA: false,J_B_SUPLENTE: false,
            JEFE_MATERIALES_P: false,J_MAT_SUPLENTE: false,
            JEFE_MULTI: false,J_M_SUPLENTE: false}],
        cuestionarios: []
    },
    mounted: function() { // init
        let th = this;
        this.obtener_clientes_actas();
        
        if(id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
            this.obtener_proyecto();
        }
        
    },
    methods: {
        obtener_proyecto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/leconsultoria/proyecto/?id='+this.id
                )
            .then(response => {
                let proyecto = response.data.data[0];
                this.nombre = proyecto.NOMBRE;
                this.op_cliente_selected.selected = proyecto.ID_CLIENTES;
                this.estado = proyecto.STATUS;
                this.etapa = proyecto.ETAPA;
                this.ley = proyecto.ID_CLASIFICACION_LEY;
                this.poblacion_fija= proyecto.POBLACION_FIJA;
                this.poblacion_flotante= proyecto.POBLACION_FLOTANTE;
                this.numero_edif = proyecto.NUM_EDIFICIOS;
                this.nivel_edif = proyecto.NUM_EDIFICIOS_NIVELES;
                this.inicio = proyecto.FECHA_INICIO;
                this.fin = proyecto.FECHA_FINAL;
                this.consultor.NOMBRE = proyecto.CONSULTOR_NOMBRE;
                localStorage.setItem('consultor_nombre', this.consultor.NOMBRE); // ✅ clave unificada
                console.log("🔁 Nombre consultor cargado en localStorage:", this.consultor.NOMBRE);
                localStorage.setItem('coordinador_nombre', response.data.coordinador);
                console.log("📌 Nombre del coordinador cargado en localStorage:", response.data.coordinador);
                this.consultor.EMAIL = proyecto.CONSULTOR_CORREO;
                this.supervisor = proyecto.NUM_REGISTRO;
                this.op_acta_selected.selected = proyecto.ID_TIPO_ACTA_CONSTITUTIVA;
                let option = response.data.acta;
                this.option_acta = [ {
                    RESPONSABLE: option["RESPONSABLE"],R_SUPLENTE: option["R_SUPLENTE"],
                    COORDINADOR: option["COORDINADOR"],C_SUPLENTE: option["C_SUPLENTE"],
                    JEFE_EDIFICIO: option["JEFE_EDIFICIO"],J_E_SUPLENTE: option["J_E_SUPLENTE"],
                    JEFE_PISO: option["JEFE_PISO"],J_P_SUPLENTE: option["J_P_SUPLENTE"],
                    JEFE_AUXILIOS: option["JEFE_AUXILIOS"],J_A_SUPLENTE: option["J_A_SUPLENTE"],
                    JEFE_PREVENCION: option["JEFE_PREVENCION"],PREVENCION_SUPLENTE: option["PREVENCION_SUPLENTE"],
                    JEFE_EVACUACION: option["JEFE_EVACUACION"],EVACUACION_SUPLENTE: option["EVACUACION_SUPLENTE"],
                    JEFE_BUSQUEDA: option["JEFE_BUSQUEDA"],J_B_SUPLENTE: option["J_B_SUPLENTE"],
                    JEFE_MATERIALES_P: option["JEFE_MATERIALES_P"],J_MAT_SUPLENTE: option["J_MAT_SUPLENTE"],
                    JEFE_MULTI: option["JEFE_MULTI"],J_M_SUPLENTE: option["J_M_SUPLENTE"]}];
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_clientes_actas: async function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/leconsultoria/clientes/actas/'
                )
            .then(response => {
                //console.log(response.data.data);
                this.clientes = response.data.data;
                this.actas = response.data.acta;
                $('#select_cliente').on("change", function (e) { 
                    //th.op_cliente_selected.selected = $(this).val();
                    //document.getElementById('select_parque').disabled = false;
                });
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        guardar_proyecto:async function(opcion) {
            console.log("Acta: ", this.option_acta);
                const pattern = new RegExp('^[0-9]+');
                if(!this.nombre) return toastr.error("Escribe un nombre para el proyecto.");
                if(!this.op_cliente_selected.selected) return toastr.error("Elige un cliente.");
                if(!this.estado) return toastr.error("Elige el estado del proyecto.");
                if(!this.ley) return toastr.error("Elige la clasificacion de acuerdo a la ley.");
                if(!this.poblacion_fija) return toastr.error("Escribe la poblacion fija.");
                if(!this.poblacion_flotante) return toastr.error("Escribe la poblacion flotante.");
                if(!this.numero_edif) return toastr.error("Escribe el numero de edificios.");
                if(!this.nivel_edif) return toastr.error("Escribe el nivel de edificios.");
                if(!this.consultor.NOMBRE) return toastr.error("Escribe el nombre del Consultor.");
                if(!this.consultor.EMAIL) return toastr.error("Escribe el Correo del consultor.");
                if(!this.supervisor) return toastr.error("Escribe el nombre del supervisor.");
                if(!this.inicio) return toastr.error("Elige una Fecha de inicio.");
                if(!this.op_acta_selected.selected) return toastr.error("Elige un tipo de acta.");
                
            // Animacion de carga
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
                let th = this;
            //  th.get_checklist_catalogo();
            /*  th.get_actividades_catalogo(); */
                let post_data = {
                    NOMBRE: this.nombre,
                    ID_CLIENTE: this.op_cliente_selected.selected,
                    POBLACION_FIJA: this.poblacion_fija,
                    POBLACION_FLOTANTE: this.poblacion_flotante,
                    NUM_EDIFICIOS: this.numero_edif,
                    NUM_EDIFICIOS_NIVELES: this.nivel_edif,
                    ID_CLASIFICACION_LEY: this.ley,
                    STATUS: this.estado,
                    FECHA_INICIO: this.inicio,
                    CONSULTOR_NOMBRE: this.consultor.NOMBRE,  
                    CONSULTOR_CORREO: this.consultor.EMAIL,
                    NUM_REGISTRO: this.supervisor,
                    ID_TIPO_ACTA_CONSTITUTIVA: this.op_acta_selected.selected,
                    RESPONSABLE: this.option_acta[0]['RESPONSABLE'],
                    R_SUPLENTE: this.option_acta[0]['R_SUPLENTE'],
                    COORDINADOR: this.option_acta[0]['COORDINADOR'],
                    C_SUPLENTE: this.option_acta[0]['C_SUPLENTE'],
                    JEFE_EDIFICIO: this.option_acta[0]['JEFE_EDIFICIO'],
                    J_E_SUPLENTE: this.option_acta[0]['J_E_SUPLENTE'],
                    JEFE_PISO: this.option_acta[0]['JEFE_PISO'],
                    J_P_SUPLENTE: this.option_acta[0]['J_P_SUPLENTE'],
                    JEFE_AUXILIOS: this.option_acta[0]['JEFE_AUXILIOS'],
                    J_A_SUPLENTE: this.option_acta[0]['J_A_SUPLENTE'],
                    JEFE_PREVENCION: this.option_acta[0]['JEFE_PREVENCION'],
                    PREVENCION_SUPLENTE: this.option_acta[0]['PREVENCION_SUPLENTE'],
                    JEFE_EVACUACION: this.option_acta[0]['JEFE_EVACUACION'],
                    EVACUACION_SUPLENTE: this.option_acta[0]['EVACUACION_SUPLENTE'],
                    JEFE_BUSQUEDA: this.option_acta[0]['JEFE_BUSQUEDA'],
                    J_B_SUPLENTE: this.option_acta[0]['J_B_SUPLENTE'],
                    JEFE_MATERIALES_P: this.option_acta[0]['JEFE_MATERIALES_P'],
                    J_MAT_SUPLENTE: this.option_acta[0]['J_MAT_SUPLENTE'],
                    JEFE_MULTI: this.option_acta[0]['JEFE_MULTI'],
                    J_M_SUPLENTE: this.option_acta[0]['J_M_SUPLENTE']
               
                }
                console.log(post_data);
                
                await axios.post(GLOBAL_APISERVER + '/private/leconsultoria/proyecto/?nuevo=true', post_data
                    ).then(function(response) {
                        KTApp.unblockPage();
                    if (response.data.response === 'warning') {
                            const {message, errors} = response.data;
                            th.errors_inputs = errors;

                            toastr.warning(`${message}`);
                        }
                        else{
                            th.errors_inputs = [];
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Proyecto creado",
                                icon: "success",
                                confirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    th.id=response.data.ID_PROYECTO;
                                    //this.ultimo_id="<?php echo $id_proyecto; ?>";     
                                    console.log(th.id);
                                    console.log(response)                           
                                    th.opciones(4);
                                }else{
                                    //th.opciones(opcion);
                                }
                            })
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                    });
            
        },
        editar_proyecto: async function(opcion){
            const pattern = new RegExp('^[0-9]+');
                if(!this.nombre) return toastr.error("Escribe un nombre para el proyecto.");
                if(!this.op_cliente_selected.selected) return toastr.error("Elige un cliente.");
                if(!this.estado) return toastr.error("Elige el estado del proyecto.");
                if(!this.ley) return toastr.error("Elige la clasificacion de acuerdo a la ley.");
                if(!this.poblacion_fija) return toastr.error("Escribe la poblacion fija.");
                if(!this.poblacion_flotante) return toastr.error("Escribe la poblacion flotante.");
                if(!this.numero_edif) return toastr.error("Escribe el numero de edificios.");
                if(!this.nivel_edif) return toastr.error("Escribe el nivel de edificios.");
                if(!this.consultor.NOMBRE) return toastr.error("Escribe el nombre del Consultor.");
                if(!this.consultor.EMAIL) return toastr.error("Escribe el Correo del consultor.");
                if(!this.supervisor) return toastr.error("Escribe el nombre del supervisor.");
                if(!this.inicio) return toastr.error("Elige una Fecha de inicio.");
                if(!this.op_acta_selected.selected) return toastr.error("Elige un tipo de acta.");
            
            // Animacion de carga
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
               });
               
            let th = this;
            let put_data = {
                ID: this.id,
                NOMBRE: this.nombre,
                ID_CLIENTE: this.op_cliente_selected.selected,
                POBLACION_FIJA: this.poblacion_fija,
                POBLACION_FLOTANTE: this.poblacion_flotante,
                NUM_EDIFICIOS: this.numero_edif,
                NUM_EDIFICIOS_NIVELES: this.nivel_edif,
                ID_CLASIFICACION_LEY: this.ley,
                STATUS: this.estado,
                FECHA_INICIO: this.inicio,
                CONSULTOR_NOMBRE: this.consultor.NOMBRE,  
                CONSULTOR_CORREO: this.consultor.EMAIL,
                NUM_REGISTRO: this.supervisor,
                ID_TIPO_ACTA_CONSTITUTIVA: this.op_acta_selected.selected,
                RESPONSABLE: this.option_acta[0]['RESPONSABLE'],
                R_SUPLENTE: this.option_acta[0]['R_SUPLENTE'],
                COORDINADOR: this.option_acta[0]['COORDINADOR'],
                C_SUPLENTE: this.option_acta[0]['C_SUPLENTE'],
                JEFE_EDIFICIO: this.option_acta[0]['JEFE_EDIFICIO'],
                J_E_SUPLENTE: this.option_acta[0]['J_E_SUPLENTE'],
                JEFE_PISO: this.option_acta[0]['JEFE_PISO'],
                J_P_SUPLENTE: this.option_acta[0]['J_P_SUPLENTE'],
                JEFE_AUXILIOS: this.option_acta[0]['JEFE_AUXILIOS'],
                J_A_SUPLENTE: this.option_acta[0]['J_A_SUPLENTE'],
                JEFE_PREVENCION: this.option_acta[0]['JEFE_PREVENCION'],
                PREVENCION_SUPLENTE: this.option_acta[0]['PREVENCION_SUPLENTE'],
                JEFE_EVACUACION: this.option_acta[0]['JEFE_EVACUACION'],
                EVACUACION_SUPLENTE: this.option_acta[0]['EVACUACION_SUPLENTE'],
                JEFE_BUSQUEDA: this.option_acta[0]['JEFE_BUSQUEDA'],
                J_B_SUPLENTE: this.option_acta[0]['J_B_SUPLENTE'],
                JEFE_MATERIALES_P: this.option_acta[0]['JEFE_MATERIALES_P'],
                J_MAT_SUPLENTE: this.option_acta[0]['J_MAT_SUPLENTE'],
                JEFE_MULTI: this.option_acta[0]['JEFE_MULTI'],
                J_M_SUPLENTE: this.option_acta[0]['J_M_SUPLENTE'],
            }   
            console.log(put_data);
            await axios.put(GLOBAL_APISERVER + '/private/leconsultoria/proyecto/', put_data
                ).then(function(response){
                    console.log(response);
                    KTApp.unblockPage();
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Proyecto actualizado",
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
        check_tipo_acta : function(){
            if (this.op_acta_selected.selected == 1) {
                this.option_acta=[ {
                    RESPONSABLE: true,R_SUPLENTE: true,
                    COORDINADOR: true,C_SUPLENTE: true,
                    JEFE_EDIFICIO: true,J_E_SUPLENTE: true,
                    JEFE_PISO: true,J_P_SUPLENTE: true,
                    JEFE_AUXILIOS: true,J_A_SUPLENTE: true,
                    JEFE_PREVENCION: true,PREVENCION_SUPLENTE: true,
                    JEFE_EVACUACION: true,EVACUACION_SUPLENTE: true,
                    JEFE_BUSQUEDA: true,J_B_SUPLENTE: true,
                    JEFE_MATERIALES_P: true,J_MAT_SUPLENTE: true,
                    JEFE_MULTI: false,J_M_SUPLENTE: false}];
            }else if (this.op_acta_selected.selected == 2) {
                this.option_acta=[ {
                    RESPONSABLE: true,R_SUPLENTE: true,
                    COORDINADOR: true,C_SUPLENTE: true,
                    JEFE_EDIFICIO: true,J_E_SUPLENTE: true,
                    JEFE_PISO: true,J_P_SUPLENTE: true,
                    JEFE_AUXILIOS: false,J_A_SUPLENTE: false,
                    JEFE_PREVENCION: false,PREVENCION_SUPLENTE: false,
                    JEFE_EVACUACION: false,EVACUACION_SUPLENTE: false,
                    JEFE_BUSQUEDA: false,J_B_SUPLENTE: false,
                    JEFE_MATERIALES_P: false,J_MAT_SUPLENTE: false,
                    JEFE_MULTI: true,J_M_SUPLENTE: true}];
                
            }
        },
        opciones(opcion){
            //Actualizar y Seguir
           // console.log(opcion);
            if(opcion === 1) { return location.href ="./?view=leproyectos-editar-proyecto&menu=leproyectos-proyectos&id=" + this.id; }
            
            //Guardar/Actualizar
            if(opcion === 2) { return location.href ="./?view=leproyectos-editar-proyecto&menu=leproyectos-proyectos"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=leproyectos-proyectos&menu=leproyectos-proyectos"; }

            // Agregar Nuevo
            if(opcion === 4) { return location.href ="./?view=leproyectos-proyectos&menu=leproyectos-proyectos"}
            
        }
    }
});