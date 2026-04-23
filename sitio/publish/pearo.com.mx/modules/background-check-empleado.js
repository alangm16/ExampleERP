axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_empleado: null,
        hasBackground: false,
        infoBack: [],
        fasesComplete: [],
        preguntasRespuestas: [],
        fechaAct: "",
        background: {},
        fasesCompletadas: [],
        infoEmpleado: {}
    },
    mounted: async function(){
        let th = this;
        if(idBack){
            this.id_empleado=idBack;
        }
        th.global_reposerver= global_reposerver + '/public';
        await this.verificarBackground();
    },
    methods: {
        verificarBackground: async function(){
            await axios.get(global_apiserver + "/public/pearo/has_background_check/empleado_id/?id="+this.id_empleado)
            .then(response => {
                //console.log(response)
                if(response.data.response == "success"){
                    this.hasBackground = true;
                    this.infoBack = response.data.data;
                    this.obtener_background(this.infoBack.ID);
                    this.obtenerPreguntasYRespuestas(this.infoBack.ID);
                }else{
                    this.hasBackground = false;
                    this.obtenerInfoEmpleado(this.id_empleado);
                }
            }).catch(error => {
                console.log(error);
            });
        },
        obtenerPreguntasYRespuestas: async function(id){
            moment.locale('es');
            this.fechaAct = moment().format('DD MMMM YYYY');
            await axios.get(global_apiserver + "/public/pearo/obtencion_preguntas_respuestas/background_check_to_pdf/?id="+id)
            .then(response => {
                //console.log(response);
                this.preguntasRespuestas = response.data.data;
            }).catch(error => {
                console.log(error);
            });
            //OBTENCION DE FASES COMPLETADAS
            if(this.preguntasRespuestas.DATOS_GENERALES_APLICANTE.length > 0){
                this.fasesCompletadas.push({FASE: 'Datos generales del aplicante', STATUS: true})
            }else{
                this.fasesCompletadas.push({FASE: 'Datos generales del aplicante', STATUS: false})
            }
            if(this.preguntasRespuestas.ESTRUCTURA_FAMILIAR.length > 0){
                this.fasesCompletadas.push({FASE: 'Estructura familiar', STATUS: true})
            }else{
                this.fasesCompletadas.push({FASE: 'Estructura familiar', STATUS: false})
            }
            if(this.preguntasRespuestas.ASPECTOS_CULTURALES.length > 0){
                this.fasesCompletadas.push({FASE: 'Aspectos culturales', STATUS: true})
            }else{
                this.fasesCompletadas.push({FASE: 'Aspectos culturales', STATUS: false})
            }
            if(this.preguntasRespuestas.ASPECTOS_GENERALES.length > 0){
                this.fasesCompletadas.push({FASE: 'Aspectos generales', STATUS: true})
            }else{
                this.fasesCompletadas.push({FASE: 'Aspectos generales', STATUS: false})
            }
            //FORMATEO A DATOS GENERALES ASPIRANTE
            this.preguntasRespuestas.DATOS_GENERALES_APLICANTE.forEach((pregunta, ind, array) => {
                if(pregunta.PREGUNTA == "Nombre"){
                    pregunta.SECCION = "Contactos de emergencia";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    headers.push(array[ind+2].PREGUNTA);
                    pregunta.HEADERS = headers;
                    //Obtención de arreglo de respuestas
                    let data = [];
                    let nombresArr = pregunta.RESPUESTA.split(',');
                    let parentezcoArr = array[ind+1].RESPUESTA.split(',');
                    let telefonoArr = array[ind+2].RESPUESTA.split(',');
                    nombresArr.forEach((nom, indice) => {
                        data.push([nom,parentezcoArr[indice],telefonoArr[indice]]);
                    })
                    pregunta.DATA = data;
                    //Quitar preguntas que con las que ya se contruyó la tabla
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                }
            });
            //FORMATEO ESTRUCTURA FAMILIAR
            let countNombre = 0
            let countTipo = 0;
            this.preguntasRespuestas.ESTRUCTURA_FAMILIAR.forEach((pregunta, ind, array) => {
                if(pregunta.PREGUNTA == "Nombre" && countNombre == 0){
                    countNombre++;
                    pregunta.SECCION = "Estructura familiar (personas que integran el hogar)";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    headers.push(array[ind+2].PREGUNTA);
                    headers.push(array[ind+3].PREGUNTA);
                    headers.push(array[ind+4].PREGUNTA);
                    headers.push(array[ind+5].PREGUNTA);
                    pregunta.HEADERS = headers;
                    //Obtención de respuestas
                    let data = [];
                    let nombresArr = pregunta.RESPUESTA.split(',');
                    let parentezcoArr = array[ind+1].RESPUESTA.split(',');
                    let edadArr = array[ind+2].RESPUESTA.split(',');
                    let ocupacionArr = array[ind+3].RESPUESTA.split(',');
                    let estadoCArr = array[ind+4].RESPUESTA.split(',');
                    let escolaridadArr = array[ind+5].RESPUESTA.split(',');
                    nombresArr.forEach((nom, ind) => {
                        data.push([nom,parentezcoArr[ind],edadArr[ind],ocupacionArr[ind],estadoCArr[ind],escolaridadArr[ind]]);
                    })
                    pregunta.DATA = data;
                    //Quitar preguntas con las que ya se contruyó la tabla
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                }else if(pregunta.PREGUNTA == "Nombre" && countNombre == 1){
                    countNombre++;
                    pregunta.SECCION = "Familia de origen padres, hermanos e hijos(que no vivan en el domicilio)";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    headers.push(array[ind+2].PREGUNTA);
                    headers.push(array[ind+3].PREGUNTA);
                    headers.push(array[ind+4].PREGUNTA);
                    headers.push(array[ind+5].PREGUNTA);
                    pregunta.HEADERS = headers;
                    //Obtención de respuestas
                    let data = [];
                    let nombresArr = pregunta.RESPUESTA.split(',');
                    let parentezcoArr = array[ind+1].RESPUESTA.split(',');
                    let edadArr = array[ind+2].RESPUESTA.split(',');
                    let ocupacionArr = array[ind+3].RESPUESTA.split(',');
                    let estadoCArr = array[ind+4].RESPUESTA.split(',');
                    let escolaridadArr = array[ind+5].RESPUESTA.split(',');
                    nombresArr.forEach((nom, ind) => {
                        data.push([nom,parentezcoArr[ind],edadArr[ind],ocupacionArr[ind],estadoCArr[ind],escolaridadArr[ind]]);
                    })
                    pregunta.DATA = data;
                    //Quitar preguntas con las que ya se contruyó la tabla
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                }else if(pregunta.PREGUNTA == "Nombre" && countNombre == 2){
                    countNombre++;
                    pregunta.SECCION = "Ingresos familiares";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    headers.push(array[ind+2].PREGUNTA);
                    headers.push(array[ind+3].PREGUNTA);
                    headers.push(array[ind+4].PREGUNTA);
                    pregunta.HEADERS = headers;
                    //Obtención de respuestas
                    let data = [];
                    let nombresArr = pregunta.RESPUESTA.split(',');
                    let parentezcoArr = array[ind+1].RESPUESTA.split(',');
                    let ingresoMArr = array[ind+2].RESPUESTA.split(',');
                    let otroIArr = array[ind+3].RESPUESTA.split(',');
                    let aportacionArr = array[ind+4].RESPUESTA.split(',');
                    nombresArr.forEach((nom, ind) => {
                        data.push([nom,parentezcoArr[ind],ingresoMArr[ind],otroIArr[ind],aportacionArr[ind]]);
                    })
                    pregunta.DATA = data;
                    //Quitar preguntas con las que ya se contruyó la tabla
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                }else if(pregunta.PREGUNTA == "Tipo" && countTipo == 0){
                    countTipo++;
                    pregunta.SECCION = "Bienes Inmuebles";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    pregunta.HEADERS = headers;
                    //Obtención de respuestas
                    let data = [];
                    let tipoArr = pregunta.RESPUESTA.split(',');
                    let valorCArr = array[ind+1].RESPUESTA.split(',');
                    tipoArr.forEach((tipo, ind) => {
                        data.push([tipo, valorCArr[ind]]);
                    });
                    pregunta.DATA = data;
                    //Quitar preguntas con las que ya se contruyó la tabla
                    array.splice(ind+1,1);
                }
                else if(pregunta.PREGUNTA == "Tipo" && countTipo == 1){
                    countTipo++;
                    pregunta.SECCION = "Egresos familiares (Los gastos son mensuales si hay algun recibo o consumo que no sea mensual especificar cada cuando se para o se compra)";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    pregunta.HEADERS = headers;
                    //Obtención de respuestas
                    let data = [];
                    let tipoArr = pregunta.RESPUESTA.split(',');
                    let valorCArr = array[ind+1].RESPUESTA.split(',');
                    tipoArr.forEach((tipo, ind) => {
                        data.push([tipo, valorCArr[ind]]);
                    });
                    pregunta.DATA = data;
                    //Quitar preguntas con las que ya se contruyó la tabla
                    array.splice(ind+1,1);
                }else if(pregunta.PREGUNTA == "Nombre" && countNombre == 3){
                    countNombre++;
                    pregunta.SECCION = "Dependientes economicos del entrevistado";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    pregunta.HEADERS = headers;
                    //Obtención de respuestas
                    let data = [];
                    let nombreArr = pregunta.RESPUESTA.split(',');
                    let parentezcoArr = array[ind+1].RESPUESTA.split(',');
                    nombreArr.forEach((nombre, ind) => {
                        data.push([nombre, parentezcoArr[ind]]);
                    })
                    pregunta.DATA = data;
                    //Quitar preguntas con las que ya se construyó la tabla
                    array.splice(ind+1,1);
                }else if(pregunta.PREGUNTA == "Institucion bancaria"){
                    pregunta.SECCION = "Tarjetas de credito o departamentales del entrevistado";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    pregunta.HEADERS = headers;
                    //Obtención de respuestas
                    let data = [];
                    let tarjetas = pregunta.RESPUESTA.split(',');
                    let antiguedad = array[ind+1].RESPUESTA.split(',');
                    tarjetas.forEach((tarjeta, ind) => {
                        data.push([tarjeta, antiguedad[ind]]);
                    })
                    pregunta.DATA = data;
                    //Quitar preguntas con las que ya se construyó la tabla
                    array.splice(ind+1,1);
                }else if(pregunta.PREGUNTA == "Marca"){
                    pregunta.SECCION = "Vehiculos del entrevistado";
                    //Obtención de preguntas
                    let headers = [];
                    headers.push(pregunta.PREGUNTA);
                    headers.push(array[ind+1].PREGUNTA);
                    headers.push(array[ind+2].PREGUNTA)
                    pregunta.HEADERS = headers;
                    //Obtención de respuestas
                    let data = [];
                    let marcaArr = pregunta.RESPUESTA.split(',');
                    let modeloArr = array[ind+1].RESPUESTA.split(',');
                    let anioArr = array[ind+2].RESPUESTA.split(',');
                    marcaArr.forEach((marca, ind) => {
                        data.push([marca, modeloArr[ind], anioArr[ind]]);
                    })
                    pregunta.DATA = data;
                    //Quitar preguntas con las que ya se construyó la tabla
                    array.splice(ind+1,1);
                    array.splice(ind+1,1);
                }else if(pregunta.PREGUNTA == "Tipo vivienda"){
                    pregunta.SECCION = "Situación del inmueble y mobiliario (donde vive el entrevistado)";
                }else if(pregunta.PREGUNTA == "Baño"){
                    pregunta.SECCION = "Distribucion de la vivienda";
                }else if(pregunta.PREGUNTA == "Estufa"){
                    pregunta.SECCION = "Mobiliario";
                }else if(pregunta.PREGUNTA == "¿Con que servicio médico cuenta?"){
                    pregunta.SECCION = "Estado de salud";
                }else if(pregunta.PREGUNTA == "Cigarro"){
                    pregunta.SECCION = "Consumo de productos estimulantes";
                }
            })

            //FORMATEO ASPECTOS GENERALES
            this.preguntasRespuestas.ASPECTOS_GENERALES.forEach((aspecto, ind, arr) => {
                if(aspecto.PREGUNTA == "Orden"){
                    if(aspecto.RESPUESTA == "OrdBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "OrdRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "OrdDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Limpieza"){
                    if(aspecto.RESPUESTA == "LimBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "LimRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "LimDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Inmueble"){
                    if(aspecto.RESPUESTA == "InmBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "InmRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "InmDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Mobiliario"){
                    if(aspecto.RESPUESTA == "MobBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "MobRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "MobDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Disponibilidad"){
                    if(aspecto.RESPUESTA == "DisBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "DisRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "DisDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Puntualidad"){
                    if(aspecto.RESPUESTA == "PunBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "PunRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "PunDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Actitud"){
                    if(aspecto.RESPUESTA == "ActBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "ActRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "ActDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Interés"){
                    if(aspecto.RESPUESTA == "IntBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "IntRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "IntDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Estabilidad económica"){
                    if(aspecto.RESPUESTA == "EstBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "EstRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "EstDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Experiencia en el puesto"){
                    if(aspecto.RESPUESTA == "ExpBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "ExpRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "ExpDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }else if(aspecto.PREGUNTA == "Credibilidad"){
                    if(aspecto.RESPUESTA == "CreBien"){aspecto.RESPUESTA = "Bien"}else if(aspecto.RESPUESTA == "CreRegular"){aspecto.RESPUESTA = "Regular"}else if(aspecto.RESPUESTA == "CreDeficiente"){aspecto.RESPUESTA = "Deficiente"}
                }
            })
        },
        print_table: function(){
            $('#tbl-datos-aspirante').printThis({
                debug : false,
                importCSS: true,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
               /*  loadCSS: "./assets/css/style.bundle.css",   */
                base: true,
            });
        },
        obtener_background:function(id) {
            let th = this;
            axios
            .get( global_apiserver + '/public/pearo/background_check_id/?id=' + id )
            .then(response => {                
                this.background = response.data;                              
            }).catch(error => {
                 console.log(error);
            });
        },
        obtenerInfoEmpleado: async function(id){
            await axios.get(global_apiserver + "/public/pearo/obtener_info_empleado/alta_background_check/?id="+id)
            .then(response => {
                //console.log(response);
                this.infoEmpleado = response.data.data;
            }).catch(error => {
                console.log(error);
            });
        },
        enviarEmail: async function(){
            let destinatario = "mario.ruiz@clevercloud.mx";
            await axios.get(global_apiserver + "/public/usuarios/notificacion_solicitud_alta_background_check/empleado/?email="+this.infoEmpleado.EMAIL+"&fecha_nac="+this.infoEmpleado.FECHA_NACIMIENTO+"&nombre="+this.infoEmpleado.NOMBRE+"&empresa="+this.infoEmpleado.NOMBRE_EMPRESA+"&telefono="+this.infoEmpleado.TELEFONO+"&destinatario="+destinatario)
            .then(response => {
                console.log(response);
                if(response.data.status.Messages[0].Status == "success"){
                    Swal.fire({
                        title: '¡Excelente!',
                        text: 'Correo enviado a Pearo con la solicitud, espera su respuesta',
                        icon: 'success',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        title: 'Error',
                        text: 'No se ha podido hacer a solicitud, intentalo más tarde',
                        icon: 'error',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        }
    },   
});