axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {        
        vistaNoActividades: false,
        //op_servicio_selected:2,
        vistaNoPreguntas: false,
        vistaNuevoProyecto: false,
        cambio: false,
        checkedActivity: [],
        activo: true,
        id: null,
        id_servicio: null,
        nombre: "",
        codigo: "",
        clientes: [],
        actividades: [],
        actividad_activa: [],
        preguntas: [],
        num_preguntas: "",
        pregunta_activa: [],
        cambiar_estado: false,
        parques: [],
        op_parque_selected: {selected: null},
        servicios: [],
        catalogo_checklist: [],
        catalogo_actividades: [],
        status_opciones: ["Activo", "Finalizado", "Próximo a comenzar"],
        etapas_opciones: ["Fase de construcción", "O&M"],
        errors_inputs: [],
        acrom_parque: "",
        acrom_serv: "",
        inicio: "",
        fin: "",
        wtg: "",
        wtgs_iniciales: 0,
        encargado: "",
        puesto: "",
        en_telefono: "",
        en_correo: "",
        wtgs: 1,
        servicio: {selected: null},
        servicio_selected: {},
        proyecto: {},
        supervisor:{},
        acreditado:{},
        lider: "",
        tecnicos: 0,

    },
    mounted: async function() { // init
        let th = this;
         if(id) {
            this.id = id;
        }
        this.obtener_proyecto();
        this.obtener_servicios();
        this.obtener_codigo();
        $("#clevercloud-loading").hide();
    },
    methods: {
        obtener_codigo: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/get_proyecto/?id='+id)
                .then(response => {
                    console.log(response);
                    this.codigo = response.data.data.CODIGO;
                    this.nombre = response.data.data.NOMBRE;
                    this.servicio_selected = response.data.data;


                });
        },
        validar_servicio: function(_opcion) {
        //sweetalert de confirmacion
            let th = this;
            let texto = "";
            if(th.cambiar_estado) {
                texto = "Al cambiar el servicio del proyecto se eliminarán todas las evidencias (checklist y planning) para todos sus aerogeneradores. Esta acción será permanente.";
            } else {
                texto = "Las actividas y checklist no marcados no se mostraran en el proyecto.";
            }
            Swal.fire({
                title: "¿Estás seguro?",
                text: texto,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo guardarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    if(!th.cambiar_estado) {
                        th.actualizar_servicio(_opcion);
                    } else {
                        th.cambiar_servicio(_opcion);
                    }
                }
            });
        },
        cambiar_servicio: function(_opcion) {
            let th = this;
            let cadenaed = this.codigo;
            let cadenapar = cadenaed.substr(-2); 
            let cadenasep = cadenaed.substr( -2, 0); 
            this.codigofinal =  cadenasep + $("#select_serv").find('option').filter(':selected').attr("acrom") + "-" +cadenapar;
            post_data = {
                PROYECTO: id,
                ACTIVIDADES: th.actividades,
                PREGUNTAS: th.preguntas,
                SERVICIO: th.id_servicio,
                CODIGO: this.codigofinal
            }
            axios
                .put(GLOBAL_APISERVER + '/private/vindgroup/update_servicio_proyecto/', post_data)
                .then(response => {
                    if(response.data.response == "success") {
                        Swal.fire({
                            title: "¡Éxito!",
                            text: "Se ha actualizado el servicio.",
                            icon: "success",
                            confirmButtonText: "Ok",
                        }).then(function(result) {
                            if (result.value) {
                               th.opciones(_opcion);
                            }
                        });
                      }
                   

                });
        },
                
        guardar_servicio: function(_opcion) {
            let th = this;
            let cadenaed = this.codigo;
            //let cadenapar = cadenaed.substr(-2);
            //let cadenasep = cadenaed.substr( -2, 0);
            this.codigofinal =  cadenaed + "-" + $("#select_serv").find('option').filter(':selected').attr("acrom");
            post_data = {
                PROYECTO: id,
                ACTIVIDADES: th.actividades,
                PREGUNTAS: th.preguntas,
                SERVICIO: th.id_servicio,
                CODIGO: th.codigofinal
            }
            //console.log(post_data);
            axios.post(GLOBAL_APISERVER + "/private/vindgroup/insertar_aerogeneradores/", post_data)
            .then(function (response) {
              if(response.data.response == "success") {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    confirmButtonText: "Ok",
                }).then(function(result) {
                    if (result.value) {
                       th.opciones(_opcion);//opcion = 4
                    }
                });
              }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
            
        actualizar_servicio: function(_opcion) {
            let th = this;
            let data = {};
            data.PREGUNTAS = this.preguntas;
            data.ACTIVIDADES = this.actividades;
            //data['id_servicio'] = th.servicio.selected;
            data.ID = id;
            axios.put(GLOBAL_APISERVER+'/private/vindgroup/actulizar_servicio/', data).then(function (response) {
                if(response.data.response == "success") {
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "Se ha actulizado el servicio.",
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(function(result) {
                        if (result.value) {
                           th.opciones(_opcion);
                        }
                    });
                  }
            }).catch(function (error) {
                console.log(error);
            });
        },

        obtener_aerogenerador: function() {
            let th = this;
            axios.get(GLOBAL_APISERVER+'/private/vindgroup/aerogenerador_by_proyecto/?id_proyecto='+id )
                .then(function(response) {
                    console.log(response.data.data);
                   if(response.data.response == 'success' && response.data.data != undefined) {
                        th.cambio = true;
                        let id_servicio = response.data.data.id_servicio;
                        if(id_servicio != null) {
                        let nombre_servicio = response.data.data.servicio;
                        $('#select_serv').select2({
                            data: [{id: id_servicio, text: nombre_servicio}], 
                            placeholder: "Seleccione un servicio",

                           // allowClear: true
                        });
                      $('#select_serv').val(id_servicio).trigger('change');
                        th.vistaNuevoProyecto = true;
                        th.actividades = response.data.data.actividades;
                        th.preguntas = response.data.data.preguntas;
                    }
                   }else {
                        let id_servicio = th.servicio_selected.ID_SERVICIO;
                        $('#select_serv').val(id_servicio).trigger('change');
                      
                   }
                })
                .catch(function(error) {
                    console.log(error);
                }); 
        },

        obtener_servicios: function() {
           
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/servicios/'
                )
            .then(response => {

                    if(response.data.response === "error") return;
                    let th = this; 
                     th.servicios = response.data.data;
                     th.obtener_aerogenerador();
                     
                     this.$nextTick(() => {
                        $('#select_serv').select2({
                            
                            placeholder: "Seleccione un servicio",
                        });
                        $('#select_serv').val("").trigger('change');
                        $('#select_serv').on("change", function (e) { 
                            th.id_servicio = $("#select_serv").find('option').filter(':selected').attr("value");  
                            let _id =th.id_servicio;         
                            th.vistaNoActividades = false;
                            th.vistaNoPreguntas = false; 
                           
                            if(!th.cambio){
                                th.carga_actividades(_id);
                                th.carga_preguntas(_id);
                                th.cambiar_estado = true;
                                
                                //th.cambio = true;
                            }else{
                                th.cambio = false;
                                th.carga_preguntas(_id);
                                document.getElementById('select_serv').disabled = true;
                            }          
                        });
                    })
                })
                .catch(function (error) {
                console.log(error);
            });
        },
        obtener_proyecto:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id )
            .then(response => {
                console.log(response);
              /*   console.log(response.data); */
                this.proyecto = response.data.data[0];
                this.tecnicos = response.data.TECNICOS;
                this.acreditado=response.data.ACREDITADO;
                this.supervisor=response.data.SUPERVISOR;
                this.lider = response.data.LIDER.ID;
                let nombre_tecnicos= response.data.TECNICOS_N;
                th.nombre_tecnicos= "";
                nombre_tecnicos.forEach(element => {
                    th.nombre_tecnicos += element + "<br>";
                });
                console.log(th.nombre_tecnicos);
            }).catch(error => {
                 console.log(error);
            });
        },
        carga_actividades: function (_id) {   
            let th = this;        
            th.actividades=[];    
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades/?servicio=' + _id)
                .then(function(response) {
                    let actividades = response.data.data;
                   th.actividades = actividades;                   
                    if (actividades) {
                        th.num_actividades = actividades.length;
                        th.actividad_activa = actividades[0];
                    } else {
                        th.num_actividades = 0;
                        th.vistaNoActividades = true;
                    }
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        carga_preguntas: function (_id) {
            let th = this;
            th.preguntas=[];
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/checklist/?servicio=' + _id)
                .then(response => {
                    let preguntas = response.data.data;
                    th.preguntas = preguntas;
                    if (preguntas) {
                        th.num_preguntas = preguntas.length;
                        th.pregunta_activa = preguntas[0];
                    } else {
                        th.num_preguntas = 0;
                        th.vistaNoPreguntas = true;
                    }                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { return location.href ="./?view=vindgroup-wizard&menu=vindgroup-proyectos&id=" + id; }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=vindgroup-proyectos&menu=vindgroup-proyectos"; }

            // Agregar Nuevo
            if(opcion === 4) { return location.href ="./?view=vindgroup-proyecto-tecnicos&menu=vindgroup-proyectos&id=" + id;}
            
        },
    }
});