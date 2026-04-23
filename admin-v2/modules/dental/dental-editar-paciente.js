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
        formulario:[],
       
    },
    mounted: async function(){
        this.id = id;
        this.init_calendario_fecha_nacimiento();
        // Se activa el flujo para actualizar un registro exsitente
        if(id) {
            this.vistaIsNuevo = false;
            this.obtener_datos();
        }
        // se activa el flujo para insertar un nuevo registro
        else{
            this.vistaIsNuevo = true;
        }
    },
    methods: {
        obtener_datos: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/dental/paciente/?id='+this.id
                )
            .then(response => {
                th.formulario = response.data.data;
                $('#datepicker_fecha_nacimiento').datepicker("setDate", new Date(th.formulario.FECHA_NACIMIENTO + " 00:00:00"));

            })
            .catch(function (error) {
                console.log(error);
            });

        },
        guardar: function() {
            let th = this;
           
            let send_data = th.formulario;
            send_data.FECHA_NACIMIENTO = moment($('#datepicker_fecha_nacimiento').datepicker("getDate")).format("yyyy-MM-DD");

            //Si es nuevo, se inserta
            if (th.vistaIsNuevo) { //Voy a insertar
                axios.post(GLOBAL_APISERVER + '/private/dental/paciente/', send_data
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
            }
            //Si no es nuevo, es por qué ya existe y se actualiza
            else { //Voy a actualizar
                axios.put(GLOBAL_APISERVER + '/private/dental/paciente/', send_data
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
            }

            
        },
        init_calendario_fecha_nacimiento: function(){
            $('#datepicker_fecha_nacimiento').datepicker({
                rtl: KTUtil.isRTL(),
                todayHighlight: true,
                orientation: "bottom left",
                format: 'dd/mm/yyyy'
            });

        }
    },
});