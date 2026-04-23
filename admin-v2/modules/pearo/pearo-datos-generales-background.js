axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        background: {},    
        apPaterno: '',
        apMaterno: '',
        nombres: '',
        empresa: '',
        puesto: '',
        lugarFechaNacim: '',
        estadoCivil: '',
        edad: '',
        domicilio: '',
        delegacionMunicipio: '',
        cp: '',
        estado: '',
        numTelefono: '',
        nivelEstudios: '',
        carrera: '',
        escuela: '',
        periodoEstudio: '',
        nombreEmergencia: '',
        parentezcoEmergencia: '',
        numTelefonoEmergencia: '',
        personal: '',
        familiar: '',
        profesional: '',
        economico: '',
        laboral: '',
        social: '',
        observaciones: '',
        contactosJson: '',
        id: null,      
        respuestas: [],
        rows:[{}],
        pdfBlob: null,
        preguntasRespuestas: [],
        fechaAct: ""
    },
    mounted: function() { // init
        let th = this;        
        this.id = id;        
        this.obtener_background();            
        this.carga_background_respuestas();   
        this.obtenerPreguntasYRespuestas();             
    },
    methods: {     
        addColumn :function(id){

            $(`#${id}`).repeater({
                initEmpty: false,

                defaultValues: {
                    'text-input': 'foo'
                },

                show: function () {
                    $(this).slideDown();
                },

                hide: function (deleteElement) {
                    $(this).slideUp(deleteElement);
                }
            });
            this.cambiarNombreTitulo();

        },           
        obtener_background:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/pearo/background_check_id/?id=' + this.id )
            .then(response => {                
                this.background = response.data;                              
            }).catch(error => {
                 console.log(error);
            });
        },  
        carga_background_respuestas: function () {
            let th = this;
            let nombres = '';
            let parentezcos = '';
            let telefonos = '';
            let contactosJson = '';
            let contacto = ["Nombre", "Parentezco", "Telefono"];
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/background_check_respuestas_datos_generales/?id=' + this.id )
                .then(response => {   
                    let respuestas = response.data.data;
                    console.log(respuestas);
                    if(respuestas){
                        respuestas.forEach(function(respuesta, index, array){   
                            switch(respuesta.ID_PREGUNTA){
                                case '15':
                                th.apPaterno = respuesta.RESPUESTA;
                                break;
                                case '16':
                                th.apMaterno = respuesta.RESPUESTA;
                                break;
                                case '17':
                                th.nombres = respuesta.RESPUESTA;
                                break;
                                case '18':
                                th.empresa = respuesta.RESPUESTA;
                                break;
                                case '19':
                                th.puesto = respuesta.RESPUESTA;
                                break;
                                case '20':
                                th.lugarFechaNacim = respuesta.RESPUESTA;
                                break;
                                case '21':
                                th.estadoCivil = respuesta.RESPUESTA;
                                break;
                                case '22':
                                th.edad = respuesta.RESPUESTA;
                                break;
                                case '23':
                                th.domicilio = respuesta.RESPUESTA;
                                break;
                                case '24':
                                th.delegacionMunicipio = respuesta.RESPUESTA;
                                break;
                                case '25':
                                th.cp = respuesta.RESPUESTA;
                                break;
                                case '26':
                                th.estado = respuesta.RESPUESTA;
                                break;
                                case '27':
                                th.numTelefono = respuesta.RESPUESTA;
                                break;
                                case '28':
                                th.nivelEstudios = respuesta.RESPUESTA;
                                break;
                                case '29':
                                th.carrera = respuesta.RESPUESTA;
                                break;
                                case '30':
                                th.escuela = respuesta.RESPUESTA;
                                break;
                                case '31':
                                th.periodoEstudio = respuesta.RESPUESTA;                                
                                break;
                                case '35':
                                th.personal = respuesta.RESPUESTA;
                                break;
                                case '36':
                                th.familiar = respuesta.RESPUESTA;
                                break;
                                case '37':
                                th.profesional = respuesta.RESPUESTA;
                                break;
                                case '38':
                                th.economico = respuesta.RESPUESTA;
                                break;
                                case '39':
                                th.laboral = respuesta.RESPUESTA;
                                break;
                                case '40':
                                th.social = respuesta.RESPUESTA;
                                break;
                                case '41':
                                th.observaciones = respuesta.RESPUESTA;
                                break;
                                case '32':
                                nombres = respuesta.RESPUESTA.split(',');
                                break;
                                case '33':
                                parentezcos = respuesta.RESPUESTA.split(',');
                                break;
                                case '34':
                                telefonos = respuesta.RESPUESTA.split(',');                                
                                contactosJson = '[';
                                nombres.forEach(function(nombre, indice, array){
                                    contactosJson = contactosJson + '{"'+contacto[0]+'": "'+nombre+'"'+',"'+contacto[1]+'": "'+parentezcos[indice]+'"'+','+'"'+contacto[2]+'": "'+telefonos[indice]+'"}';
                                    if (!(indice === array.length-1)){
                                        contactosJson = contactosJson + ',';
                                    }
                                });
                                contactosJson = contactosJson+']';                                
                                contactosJson = JSON.parse(contactosJson);                                    
                                th.rows=contactosJson;
                                break;
                            }
                        });                                                                                                                                                                                                                                                                                             
                    }                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },     
        addRow: function(){
            this.rows.push({});
        },
        deleteRow: function(id){
            this.rows.splice(id,1);
        },       
        guardar_background_respuestas: function(){
            let th = this;
            const regex = /,/i;
            var nombresContacto = '';
            var parentezcoContacto = '';
            var telefonoContacto = '';
            var bandFalta = false;
            this.respuestas=[]; 
            console.log(this.rows);
            if(this.rows.length < 1){return toastr.error("Ingresa al menos un Contacto de emergencia");}else{
                this.rows.forEach(function(contacto, index, array){
                    console.log(contacto);
                    if((!contacto.Nombre || contacto.Nombre.length === 0) || (!contacto.Parentezco || contacto.Parentezco.length === 0) || (!contacto.Telefono || contacto.Telefono.length === 0)){
                        bandFalta = true;                                    
                    }else{
                        if(index == 0){
                            nombresContacto = contacto.Nombre.replace(regex,'');
                            parentezcoContacto = contacto.Parentezco.replace(regex,'');
                            telefonoContacto = contacto.Telefono.replace(regex,'');
                        } else {
                            nombresContacto = nombresContacto+','+contacto.Nombre.replace(regex,'');
                            parentezcoContacto = parentezcoContacto+','+contacto.Parentezco.replace(regex,'');
                            telefonoContacto = telefonoContacto+','+contacto.Telefono.replace(regex,'');
                        }
                    }
                });                
            }
            if (bandFalta){
                nombresContacto = '';
                parentezcoContacto = '';
                telefonoContacto = '';
            }            
            if(!this.apPaterno){return toastr.error("Escribe el Apellido paterno");}else{
                let obj = {'idPregunta': 15, 'idBackground': this.id, 'respuesta': this.apPaterno};
                this.respuestas.push(obj);
            } 
            if(!this.apMaterno){return toastr.error("Escribe el Apellido materno");}else{
                let obj = {'idPregunta': 16, 'idBackground': this.id, 'respuesta': this.apMaterno};
                this.respuestas.push(obj);
            } 
            if(!this.nombres){return toastr.error("Escribe el Nombre(s)");}else{
                let obj = {'idPregunta': 17, 'idBackground': this.id, 'respuesta': this.nombres};
                this.respuestas.push(obj);
            } 
            if(!this.empresa){return toastr.error("Escribe la Empresa");}else{
                let obj = {'idPregunta': 18, 'idBackground': this.id, 'respuesta': this.empresa};
                this.respuestas.push(obj);
            }
            if(!this.puesto){return toastr.error("Escribe el Puesto");}else{
                let obj = {'idPregunta': 19, 'idBackground': this.id, 'respuesta': this.puesto};
                this.respuestas.push(obj);
            }
            if(!this.lugarFechaNacim){return toastr.error("Escribe el Lugar y fecha de nacimiento");}else{
                let obj = {'idPregunta': 20, 'idBackground': this.id, 'respuesta': this.lugarFechaNacim};
                this.respuestas.push(obj);
            }
            if(!this.estadoCivil){return toastr.error("Escribe el Estado civil");}else{
                let obj = {'idPregunta': 21, 'idBackground': this.id, 'respuesta': this.estadoCivil};
                this.respuestas.push(obj);
            }
            if(!this.edad){return toastr.error("Escribe la Edad");}else{
                let obj = {'idPregunta': 22, 'idBackground': this.id, 'respuesta': this.edad};
                this.respuestas.push(obj);
            }
            if(!this.domicilio){return toastr.error("Escribe el Domicilio");}else{
                let obj = {'idPregunta': 23, 'idBackground': this.id, 'respuesta': this.domicilio};
                this.respuestas.push(obj);
            }
            if(!this.delegacionMunicipio){return toastr.error("Escribe la Delegación o Municipio");}else{
                let obj = {'idPregunta': 24, 'idBackground': this.id, 'respuesta': this.delegacionMunicipio};
                this.respuestas.push(obj);
            }
            if(!this.cp){return toastr.error("Escribe el CP");}else{
                let obj = {'idPregunta': 25, 'idBackground': this.id, 'respuesta': this.cp};
                this.respuestas.push(obj);
            }
            if(!this.estado){return toastr.error("Escribe el Estado");}else{
                let obj = {'idPregunta': 26, 'idBackground': this.id, 'respuesta': this.estado};
                this.respuestas.push(obj);
            }
            if(!this.numTelefono){return toastr.error("Escribe el Número telefónico");}else{
                let obj = {'idPregunta': 27, 'idBackground': this.id, 'respuesta': this.numTelefono};
                this.respuestas.push(obj);
            }
            if(!this.nivelEstudios){return toastr.error("Escribe el Último nivel de estudios");}else{
                let obj = {'idPregunta': 28, 'idBackground': this.id, 'respuesta': this.nivelEstudios};
                this.respuestas.push(obj);
            }
            if(!this.carrera){return toastr.error("Escribe la Carera");}else{
                let obj = {'idPregunta': 29, 'idBackground': this.id, 'respuesta': this.carrera};
                this.respuestas.push(obj);
            }
            if(!this.escuela){return toastr.error("Escribe el Nombre de la escuela");}else{
                let obj = {'idPregunta': 30, 'idBackground': this.id, 'respuesta': this.escuela};
                this.respuestas.push(obj);
            }
            if(!this.periodoEstudio){return toastr.error("Escribe el Periodo en que estudio");}else{
                let obj = {'idPregunta': 31, 'idBackground': this.id, 'respuesta': this.periodoEstudio};
                this.respuestas.push(obj);
            }
            if(!nombresContacto){return toastr.error("Faltan datos de un Contacto de emergencia");}else{
                let obj = {'idPregunta': 32, 'idBackground': this.id, 'respuesta': nombresContacto};
                this.respuestas.push(obj);
            }
            if(!parentezcoContacto){return toastr.error("Faltan datos de un Contacto de emergencia");}else{
                let obj = {'idPregunta': 33, 'idBackground': this.id, 'respuesta': parentezcoContacto};
                this.respuestas.push(obj);
            }
            if(!telefonoContacto){return toastr.error("Faltan datos de un Contacto de emergencia");}else{
                let obj = {'idPregunta': 34, 'idBackground': this.id, 'respuesta': telefonoContacto};
                this.respuestas.push(obj);
            }
            if(!this.personal){return toastr.error("Escribe la Conclusión del aspecto: Personal");}else{
                let obj = {'idPregunta': 35, 'idBackground': this.id, 'respuesta': this.personal};
                this.respuestas.push(obj);
            }
            if(!this.familiar){return toastr.error("Escribe la Conclusión del aspecto: Familiar");}else{
                let obj = {'idPregunta': 36, 'idBackground': this.id, 'respuesta': this.familiar};
                this.respuestas.push(obj);
            }
            if(!this.profesional){return toastr.error("Escribe la Conclusión del aspecto: Profesional");}else{
                let obj = {'idPregunta': 37, 'idBackground': this.id, 'respuesta': this.profesional};
                this.respuestas.push(obj);
            }
            if(!this.economico){return toastr.error("Escribe la Conclusión del aspecto: Económico");}else{
                let obj = {'idPregunta': 38, 'idBackground': this.id, 'respuesta': this.economico};
                this.respuestas.push(obj);
            }
            if(!this.laboral){return toastr.error("Escribe la Conclusión del aspecto: Laboral");}else{
                let obj = {'idPregunta': 39, 'idBackground': this.id, 'respuesta': this.laboral};
                this.respuestas.push(obj);
            }
            if(!this.social){return toastr.error("Escribe la Conclusión del aspecto: Social");}else{
                let obj = {'idPregunta': 40, 'idBackground': this.id, 'respuesta': this.social};
                this.respuestas.push(obj);
            }
            if(!this.observaciones){return toastr.error("Escribe las Observaciones");}else{
                let obj = {'idPregunta': 41, 'idBackground': this.id, 'respuesta': this.observaciones};
                this.respuestas.push(obj);
            }
            let post_data = {
                respuestas: this.respuestas
            }
            console.log(post_data);
            axios.post(GLOBAL_APISERVER + '/private/pearo/guardar_datos_generales_background/?resp=',post_data
            ).then(function(response) {
                console.log(response);
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Respuestas agregadas correctamente",
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(() => {
                        location.reload();   
                    });                    
                } else {
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        }, 
        obtenerPreguntasYRespuestas: async function(){
            moment.locale('es');
            this.fechaAct = moment().format('DD MMMM YYYY');
            await axios.get(GLOBAL_APISERVER + "/private/pearo/obtencion_preguntas_respuestas/background_check_to_pdf/?id="+this.id)
            .then(response => {
                //console.log(response);
                this.preguntasRespuestas = response.data.data;
            }).catch(error => {
                console.log(error);
            });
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
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }                                     
    }
});