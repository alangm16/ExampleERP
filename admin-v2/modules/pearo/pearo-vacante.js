axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoVacante: true,
        empresaData:{},
        vacanteData:{},
        id_empresa : '',
        id: '',
        fase_adicional: false,
        fase_agregada: "",
		check_prueba_psicometrica:false,
        check_estudio_socioeconomico:false,
		latam_paises: ["Home Office","Argentina","Bolivia","Brasil","Chile","Colombia","Costa Rica","Cuba","Ecuador","El Salvador","Guayana Francesa","Granada","Guatemala","Guayana","Haití","Honduras","Jamaica","México","Nicaragua","Paraguay","Panamá","Perú","Puerto Rico","República Dominicana","Surinam","Uruguay","Venezuela"],
        paisElegido: '',
		picked_sexo: '',
		periodoElegido: '',
        prestacionElegida: '',
        tipoContratoElegido: '',
        checkContratacion: false,
        checkContractor: false,
        checkTercerizado: false,
		//option_fases_contratacion:["Entrevista", "Entrevista 2", "Evaluación 1", "Evaluación 2", "Analisis de competencias", "Oferta", "Contratación"],
        option_fases_contratacion:[],
        fasesElegidas : [],
		diasElegidos: [],
        background_requerido: false,
        faseSeleccionadaBackground: "",
        fasePersonalizadaBackground: false,
        op_empresa: {selected: " "},
        empresas:{},
        prueba: null
    },
    mounted: async function() {
        let th = this;
        await this.getAllPasosContratacion();
        if(id_empresa){
            this.vistaNuevoVacante = true;
            this.id_empresa = id_empresa;
            this.vacanteData.ID_EMPRESA = this.id_empresa;
            this.obtenerEmpresa();
        }
        if(id) {
            this.vistaNuevoVacante = false;
            this.id = id;
            this.vacanteData.ID = this.id;
            this.obtener_vacante();
        }
        
        $('#op_empresa').select2({
            placeholder: "Selecciona Empresa",
            language: {
                "noResults": function(){
                    return "Sin resultados";
                }
            }
        });
        $('#op_empresa').on("change", function (e) { 
            th.op_empresa.selected = $(this).val();
            th.vistaNuevoVacante = true;
            th.id_empresa = th.op_empresa.selected;
            th.vacanteData.ID_EMPRESA = th.id_empresa;
            th.obtenerEmpresa();
        });
        this.cambiarNombreTitulo();
        this.obtener_empresas();
    },
    methods: {
        obtenerEmpresa: function(){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/empresa_data/?id="+this.id_empresa)
                .then(response => {
                    this.empresaData = response.data.data[0];
                    console.log(this.empresaData);
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_vacante: function(){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/vacante/todos_datos/?id="+this.id)
                .then(response => {
                    this.vacanteData = response.data.data;
                    if(this.vacanteData.ESTUDIO_SOCIOECONOMICO != "")
                        this.check_estudio_socioeconomico = true;
                    if(this.vacanteData.PRUEBA_PSICOMETRICA != "")
                        this.check_prueba_psicometrica = true;
                    if(this.vacanteData.JOB_LOCATION != "" && this.vacanteData.JOB_LOCATION != null)
                        this.paisElegido = this.vacanteData.JOB_LOCATION;
                    if(this.vacanteData.PERIODO_PAGO != "" && this.vacanteData.PERIODO_PAGO != null)
                        this.periodoElegido = this.vacanteData.PERIODO_PAGO;
                    if(this.vacanteData.PRESTACIONES != "" && this.vacanteData.PRESTACIONES != null)
                        this.prestacionElegida = this.vacanteData.PRESTACIONES;
                    if(this.vacanteData.TIPO_CONTRATO != "" && this.vacanteData.TIPO_CONTRATO != null)
                        this.tipoContratoElegido = this.vacanteData.TIPO_CONTRATO;
                    if(this.vacanteData.CONTRATACION_DIRECTA == 1)
                        this.checkContratacion = true;
                    if(this.vacanteData.CONTRACTOR == 1)
                        this.checkContractor = true;
                    if(this.vacanteData.TERCERIZADO == 1)
                        this.checkTercerizado = true;
                    if(this.vacanteData.SUELDO_MENSUAL < 0 || this.vacanteData.SUELDO_MENSUAL == null)
                        this.vacanteData.SUELDO_MENSUAL = 0;
                    if(this.vacanteData.BACKGROUND_CH_REQ == "1" ? this.background_requerido = true : this.background_requerido = false)
                    if(this.vacanteData.FASE_BACKGROUND_CH != null){
                        this.faseSeleccionadaBackground = this.vacanteData.FASE_BACKGROUND_CH;
                    }else{
                        this.faseSeleccionadaBackground = "";
                    }
                    this.cambiar_formato();
                    var fases = this.vacanteData.HIRING_PROCESS_PHASES;
                    if(fases != "" && fases != null)
                        this.fasesElegidas = fases.split(',');
                        //AGREGAR FASES DIFEREMTES A ARREGLO
                        for (let i = 0; i < this.option_fases_contratacion.length; i++) {
                            let igual=false;
                             for (let j = 0; j < this.option_fases_contratacion.length & !igual; j++) {
                                 if(this.option_fases_contratacion[i] == this.fasesElegidas[j]){ 
                                         igual=true;
                                     }
                            }
                            if(!igual)this.option_fases_contratacion.push(this.fasesElegidas[i]);
                        }
                        //QUITAR ELEMENTOS UN3EFINED DEL ARREGLO
                        this.option_fases_contratacion = this.option_fases_contratacion.filter(function(dato){
                          return dato != undefined
                        });
                        //QUITAR ELEMENTOS REPETIDOS
                        this.option_fases_contratacion = this.option_fases_contratacion.filter((item,index)=>{
                          return this.option_fases_contratacion.indexOf(item) === index;
                        })
                    var dias = this.vacanteData.DIAS_TRABAJO;
                    if(dias != "" && dias != null)
                        this.diasElegidos = dias.split(',');
                }).catch(error => {
                    console.log(error);
                });
        },
        confirmarSalida: function (){
            Swal.fire({
                title: "¿Estás seguro que deseas salir?",
                text: "Se perderá la información que no haya sido guardada.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, salir",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "No, quedarse",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    location.href = `./?view=pearo-vacante-solicitudes&menu=pearo-empresas&id_empresa=${this.id_empresa}&id=${this.id}`;
                }
            });
        },
        guardar_vacante: async function(opcion) {
            this.vacanteData.JOB_LOCATION = this.paisElegido;
            this.vacanteData.DIAS_TRABAJO = "";
            this.diasElegidos.forEach(dia => {
                this.vacanteData.DIAS_TRABAJO += dia+",";
            });
            if(this.diasElegidos.length > 0)
                this.vacanteData.DIAS_TRABAJO = this.vacanteData.DIAS_TRABAJO.slice(0, this.vacanteData.DIAS_TRABAJO.length - 1);
            
            this.vacanteData.HIRING_PROCESS_PHASES = "";
            if(this.fase_adicional === true){
               this.fasesElegidas.push(this.fase_agregada);
            }
            this.fasesElegidas.forEach(fase => {
                this.vacanteData.HIRING_PROCESS_PHASES += fase+",";
            });
            if(this.fasesElegidas.length > 0)
                this.vacanteData.HIRING_PROCESS_PHASES = this.vacanteData.HIRING_PROCESS_PHASES.slice(0, this.vacanteData.HIRING_PROCESS_PHASES.length - 1);
            
            this.vacanteData.PERIODO_PAGO = this.periodoElegido;
            this.vacanteData.PRESTACIONES = this.prestacionElegida;
            this.vacanteData.TIPO_CONTRATO = this.tipoContratoElegido;
            this.vacanteData.CONTRACTOR = this.checkContractor ? 1 : 0;
            this.vacanteData.CONTRATACION_DIRECTA = this.checkContratacion ? 1 : 0;
            this.vacanteData.TERCERIZADO = this.checkTercerizado ? 1 : 0;
            if(!this.check_prueba_psicometrica)
                this.vacanteData.PRUEBA_PSICOMETRICA = "";
            if(!this.check_estudio_socioeconomico)
                this.vacanteData.ESTUDIO_SOCIOECONOMICO = "";
            
            this.vacanteData.SUELDO_MENSUAL = $('#sueldo').val().replace(/,/g, "");

            if(this.background_requerido == true && this.faseSeleccionadaBackground == "") return toastr.error("Selecciona una fase válida para realizar el background check");
            try {
                if(!this.vacanteData.TITULO) return toastr.error("El título está vacío");
                let response2 = await axios.get(GLOBAL_APISERVER + '/private/pearo/vacante/nombre/?nombre='+this.vacanteData.TITULO+"&id_empresa="+this.id_empresa);
                if(response2.data.response == "success"){
                    this.vacanteData.COMISION_VENTA = Math.round(this.vacanteData.COMISION_VENTA);
                    this.vacanteData.PAQUETERIA_OFFICE = Math.round(this.vacanteData.PAQUETERIA_OFFICE);
                    this.vacanteData.SOFTWARE_ADICIONAL = Math.round(this.vacanteData.SOFTWARE_ADICIONAL);
                    this.vacanteData.NUMERO_POSICIONES = Math.round(this.vacanteData.NUMERO_POSICIONES);
                    this.vacanteData.GANANCIA_PROMEDIO = Math.round(this.vacanteData.GANANCIA_PROMEDIO);
                    this.vacanteData.NUMERO_ENTREVISTAS = Math.round(this.vacanteData.NUMERO_ENTREVISTAS);
                    let background_check = 0;
                    this.background_requerido ? background_check = 1 : background_check = 0;

                    let post_data = {
                        "ID_EMPRESA" : this.vacanteData.ID_EMPRESA,
                        "TITULO" : this.vacanteData.TITULO,
                        "PERMALINK" : this.vacanteData.TITULO.trim().replace(/ /g, "_").toLowerCase(),
                        "NUMERO_POSICIONES" : this.vacanteData.NUMERO_POSICIONES,
                        "JOB_LOCATION" : this.vacanteData.JOB_LOCATION,
                        "JOB_DETAILS" : this.vacanteData.JOB_DETAILS,
                        "OBJETIVO_PUESTO" : this.vacanteData.OBJETIVO_PUESTO,
                        "ACTIVIDADES_PUESTO" : this.vacanteData.ACTIVIDADES_PUESTO,
                        "PUESTO_A_REPORTAR" : this.vacanteData.PUESTO_A_REPORTAR,
                        "DIAS_TRABAJO" : this.vacanteData.DIAS_TRABAJO,
                        "HORARIO_LABORAL" : this.vacanteData.HORARIO_LABORAL,
                        "LUGAR_TRABAJO" : this.vacanteData.LUGAR_TRABAJO,
                        "RANGO_EDAD" : this.vacanteData.RANGO_EDAD,
                        "SEXO" : this.vacanteData.SEXO,
                        "ESTADO_CIVIL" : this.vacanteData.ESTADO_CIVIL,
                        "GENTE_A_CARGO" : this.vacanteData.GENTE_A_CARGO,
                        "ACTORES_INTERNOS" : this.vacanteData.ACTORES_INTERNOS,
                        "ACTORES_EXTERNOS" : this.vacanteData.ACTORES_EXTERNOS,
                        "SIGUIENTE_POSICION" : this.vacanteData.SIGUIENTE_POSICION,

                        "ESCOLARIDAD" : this.vacanteData.ESCOLARIDAD,
                        "EXPERIENCIA_REQUERIDA" : this.vacanteData.EXPERIENCIA_REQUERIDA,
                        "COMPETENCIAS_REQUERIDAS" : this.vacanteData.COMPETENCIAS_REQUERIDAS,
                        "CONOCIMIENTOS" : this.vacanteData.CONOCIMIENTOS,
                        "RESPONSABILIDADES_CLAVE" : this.vacanteData.RESPONSABILIDADES_CLAVE,
                        "RESPONSABILIDADES_COMPARTIDAS" : this.vacanteData.RESPONSABILIDADES_COMPARTIDAS,
                        "ALCANCE_POSICION" : this.vacanteData.ALCANCE_POSICION,
                        "PAQUETERIA_OFFICE" : this.vacanteData.PAQUETERIA_OFFICE,
                        "FUNCION_PAQUETERIA" : this.vacanteData.FUNCION_PAQUETERIA,
                        "SOFTWARE_ADICIONAL" : this.vacanteData.SOFTWARE_ADICIONAL,
                        "FUNCION_SOFTWARE" : this.vacanteData.FUNCION_SOFTWARE,
                        "HERRAMIENTAS" : this.vacanteData.HERRAMIENTAS,
                        "IDIOMAS" : this.vacanteData.IDIOMAS,

                        "SUELDO_MENSUAL" : this.vacanteData.SUELDO_MENSUAL,
                        "PERIODO_PAGO" : this.vacanteData.PERIODO_PAGO,
                        "PRESTACIONES" : this.vacanteData.PRESTACIONES,
                        "COMISION_VENTA" : this.vacanteData.COMISION_VENTA,
                        "GANANCIA_PROMEDIO" : this.vacanteData.GANANCIA_PROMEDIO,
                        "METRICAS_VENTA" : this.vacanteData.METRICAS_VENTA,

                        "NUMERO_ENTREVISTAS" : this.vacanteData.NUMERO_ENTREVISTAS,
                        "ENTREVISTADOR" : this.vacanteData.ENTREVISTADOR,
                        "ENTREVISTADOR_SUSTITUTO" : this.vacanteData.ENTREVISTADOR_SUSTITUTO,
                        "PRUEBA_PSICOMETRICA" : this.vacanteData.PRUEBA_PSICOMETRICA,
                        "ESTUDIO_SOCIOECONOMICO" : this.vacanteData.ESTUDIO_SOCIOECONOMICO,
                        "PARTICULARIDAD_OBSERVAR" : this.vacanteData.PARTICULARIDAD_OBSERVAR,
                        "APPLICATION_FORM" : this.vacanteData.APPLICATION_FORM,
                        "HIRING_PROCESS_PHASES" : this.vacanteData.HIRING_PROCESS_PHASES,
                        "CUSTOM_APPLICATION_QUESTION" : this.vacanteData.CUSTOM_APPLICATION_QUESTION,
                        "MOTIVOS_RECHASO" : this.vacanteData.MOTIVOS_RECHASO,

                        "CONTRATACION_DIRECTA" : this.vacanteData.CONTRATACION_DIRECTA,
                        "CONTRACTOR" : this.vacanteData.CONTRACTOR,
                        "TERCERIZADO" : this.vacanteData.TERCERIZADO,
                        "TIPO_CONTRATO" : this.vacanteData.TIPO_CONTRATO,
                        "BACKGROUND_CH_REQ" : background_check,
                        "FASE_BACKGROUND_CH" : this.faseSeleccionadaBackground
                    }
                    let response = await axios.post(GLOBAL_APISERVER + '/private/pearo/vacante/', post_data);
                    if(response.data.response == "success") {
                        await Swal.fire("¡Excelente!", "Vacante insertada", "success");
                        this.opciones(opcion)
                    } else {
                        toastr.error(response.data.message);
                    }
                } else return toastr.error(response2.data.message);
            } catch (error) {
                console.log(error);
            }
        },
        editar_vacante: async function(opcion) {
            this.vacanteData.JOB_LOCATION = this.paisElegido;
            this.vacanteData.DIAS_TRABAJO = "";
            this.diasElegidos.forEach(dia => {
                this.vacanteData.DIAS_TRABAJO += dia+",";
            });
            if(this.diasElegidos.length > 0)
                this.vacanteData.DIAS_TRABAJO = this.vacanteData.DIAS_TRABAJO.slice(0, this.vacanteData.DIAS_TRABAJO.length - 1);

            this.vacanteData.HIRING_PROCESS_PHASES = "";
            if(this.fase_adicional === true){
               this.fasesElegidas.push(this.fase_agregada);
            }
            this.fasesElegidas.forEach(fase => {
                this.vacanteData.HIRING_PROCESS_PHASES += fase+",";
            });
            if(this.fasesElegidas.length > 0)
                this.vacanteData.HIRING_PROCESS_PHASES = this.vacanteData.HIRING_PROCESS_PHASES.slice(0, this.vacanteData.HIRING_PROCESS_PHASES.length - 1);
                
            this.vacanteData.PERIODO_PAGO = this.periodoElegido;
            this.vacanteData.PRESTACIONES = this.prestacionElegida;
            this.vacanteData.TIPO_CONTRATO = this.tipoContratoElegido;
            this.vacanteData.CONTRACTOR = this.checkContractor ? 1 : 0;
            this.vacanteData.CONTRATACION_DIRECTA = this.checkContratacion ? 1 : 0;
            this.vacanteData.TERCERIZADO = this.checkTercerizado ? 1 : 0;
            if(!this.check_prueba_psicometrica)
                this.vacanteData.PRUEBA_PSICOMETRICA = "";
            if(!this.check_estudio_socioeconomico)
                this.vacanteData.ESTUDIO_SOCIOECONOMICO = "";
            this.vacanteData.SUELDO_MENSUAL = $('#sueldo').val().replace(/,/g, "");
            try {
                if(!this.vacanteData.TITULO) return toastr.error("El título está vacío");
                let response2 = await axios.get(GLOBAL_APISERVER + '/private/pearo/vacante/nombre/?nombre='+this.vacanteData.TITULO+'&id='+this.vacanteData.ID+"&id_empresa="+this.id_empresa);
                if(response2.data.response == "success"){
                    this.vacanteData.COMISION_VENTA = Math.round(this.vacanteData.COMISION_VENTA);
                    this.vacanteData.PAQUETERIA_OFFICE = Math.round(this.vacanteData.PAQUETERIA_OFFICE);
                    this.vacanteData.SOFTWARE_ADICIONAL = Math.round(this.vacanteData.SOFTWARE_ADICIONAL);
                    this.vacanteData.NUMERO_POSICIONES = Math.round(this.vacanteData.NUMERO_POSICIONES);
                    this.vacanteData.GANANCIA_PROMEDIO = Math.round(this.vacanteData.GANANCIA_PROMEDIO);
                    this.vacanteData.NUMERO_ENTREVISTAS = Math.round(this.vacanteData.NUMERO_ENTREVISTAS);
                    let background_check = 0;
                    this.background_requerido ? background_check = 1 : background_check = 0;
                    
                    let put_data = {
                        "ID" : this.vacanteData.ID,
                        "TITULO" : this.vacanteData.TITULO,
                        "PERMALINK" : this.vacanteData.TITULO.trim().replace(/ /g, "_").toLowerCase(),
                        "NUMERO_POSICIONES" : this.vacanteData.NUMERO_POSICIONES,
                        "JOB_LOCATION" : this.vacanteData.JOB_LOCATION,
                        "JOB_DETAILS" : this.vacanteData.JOB_DETAILS,
                        "OBJETIVO_PUESTO" : this.vacanteData.OBJETIVO_PUESTO,
                        "ACTIVIDADES_PUESTO" : this.vacanteData.ACTIVIDADES_PUESTO,
                        "PUESTO_A_REPORTAR" : this.vacanteData.PUESTO_A_REPORTAR,
                        "DIAS_TRABAJO" : this.vacanteData.DIAS_TRABAJO,
                        "HORARIO_LABORAL" : this.vacanteData.HORARIO_LABORAL,
                        "LUGAR_TRABAJO" : this.vacanteData.LUGAR_TRABAJO,
                        "RANGO_EDAD" : this.vacanteData.RANGO_EDAD,
                        "SEXO" : this.vacanteData.SEXO,
                        "ESTADO_CIVIL" : this.vacanteData.ESTADO_CIVIL,
                        "GENTE_A_CARGO" : this.vacanteData.GENTE_A_CARGO,
                        "ACTORES_INTERNOS" : this.vacanteData.ACTORES_INTERNOS,
                        "ACTORES_EXTERNOS" : this.vacanteData.ACTORES_EXTERNOS,
                        "SIGUIENTE_POSICION" : this.vacanteData.SIGUIENTE_POSICION,

                        "ESCOLARIDAD" : this.vacanteData.ESCOLARIDAD,
                        "EXPERIENCIA_REQUERIDA" : this.vacanteData.EXPERIENCIA_REQUERIDA,
                        "COMPETENCIAS_REQUERIDAS" : this.vacanteData.COMPETENCIAS_REQUERIDAS,
                        "CONOCIMIENTOS" : this.vacanteData.CONOCIMIENTOS,
                        "RESPONSABILIDADES_CLAVE" : this.vacanteData.RESPONSABILIDADES_CLAVE,
                        "RESPONSABILIDADES_COMPARTIDAS" : this.vacanteData.RESPONSABILIDADES_COMPARTIDAS,
                        "ALCANCE_POSICION" : this.vacanteData.ALCANCE_POSICION,
                        "PAQUETERIA_OFFICE" : this.vacanteData.PAQUETERIA_OFFICE,
                        "FUNCION_PAQUETERIA" : this.vacanteData.FUNCION_PAQUETERIA,
                        "SOFTWARE_ADICIONAL" : this.vacanteData.SOFTWARE_ADICIONAL,
                        "FUNCION_SOFTWARE" : this.vacanteData.FUNCION_SOFTWARE,
                        "HERRAMIENTAS" : this.vacanteData.HERRAMIENTAS,
                        "IDIOMAS" : this.vacanteData.IDIOMAS,

                        "SUELDO_MENSUAL" : this.vacanteData.SUELDO_MENSUAL,
                        "PERIODO_PAGO" : this.vacanteData.PERIODO_PAGO,
                        "PRESTACIONES" : this.vacanteData.PRESTACIONES,
                        "COMISION_VENTA" : this.vacanteData.COMISION_VENTA,
                        "GANANCIA_PROMEDIO" : this.vacanteData.GANANCIA_PROMEDIO,
                        "METRICAS_VENTA" : this.vacanteData.METRICAS_VENTA,

                        "NUMERO_ENTREVISTAS" : this.vacanteData.NUMERO_ENTREVISTAS,
                        "ENTREVISTADOR" : this.vacanteData.ENTREVISTADOR,
                        "ENTREVISTADOR_SUSTITUTO" : this.vacanteData.ENTREVISTADOR_SUSTITUTO,
                        "PRUEBA_PSICOMETRICA" : this.vacanteData.PRUEBA_PSICOMETRICA,
                        "ESTUDIO_SOCIOECONOMICO" : this.vacanteData.ESTUDIO_SOCIOECONOMICO,
                        "PARTICULARIDAD_OBSERVAR" : this.vacanteData.PARTICULARIDAD_OBSERVAR,
                        "APPLICATION_FORM" : this.vacanteData.APPLICATION_FORM,
                        "HIRING_PROCESS_PHASES" : this.vacanteData.HIRING_PROCESS_PHASES,
                        "CUSTOM_APPLICATION_QUESTION" : this.vacanteData.CUSTOM_APPLICATION_QUESTION,
                        "MOTIVOS_RECHASO" : this.vacanteData.MOTIVOS_RECHASO,

                        "CONTRATACION_DIRECTA" : this.vacanteData.CONTRATACION_DIRECTA,
                        "CONTRACTOR" : this.vacanteData.CONTRACTOR,
                        "TERCERIZADO" : this.vacanteData.TERCERIZADO,
                        "TIPO_CONTRATO" : this.vacanteData.TIPO_CONTRATO,
                        "BACKGROUND_CH_REQ" : background_check,
                        "FASE_BACKGROUND_CH" : this.faseSeleccionadaBackground
                    }
                    let response = await axios.put(GLOBAL_APISERVER + '/private/pearo/vacante/', put_data)
                    if(response.data.response === "success"){
                        await Swal.fire({
                            title: "¡Excelente!",
                            text: "Vacante actualizada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        });
                        this.opciones(opcion);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                } else return toastr.error(response2.data.message);
            } catch (error) {
                console.log(error);
            }
        },
        opciones: function(opcion) {
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_vacante(); }
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href = `./?view=pearo-vacante&menu=pearo-vacante&id_empresa=${this.id_empresa}`; }
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href = `./?view=pearo-empresa-vacantes&menu=pearo-empresa-vacantes`; }
            //OPCIONES CON PDF
            //Actualizar y Seguir
            if(opcion === 4) { this.generarPDF(); return this.obtener_vacante(); }
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 5) { this.generarPDF(); return location.href = `./?view=pearo-vacante&menu=pearo-vacante&id_empresa=${this.id_empresa}`; }
            //Guardar/Actualizar y Salir
            if(opcion === 6) { this.generarPDF(); location.href = `./?view=pearo-empresa-vacantes&menu=pearo-empresa-vacantes`; }
        },
        cambiar_formato: function(){
            $(".txt-moneda").inputmask({ alias: "currency", prefix: '', rightAlign: false });
        },
        generarPDF: function(){
            //GENERAR EL PDF =======================================================
            let hoy = new Date();
            let cerodia = "";
            if(hoy.getMonth() + 1 < 10){
            cerodia = "0" + JSON.stringify(hoy.getMonth() + 1);
            } else cerodia = JSON.stringify(hoy.getMonth() + 1);
            let fecha = hoy.getDate() + '-' + cerodia + '-' + hoy.getFullYear();
            let cerohora = "";
            if(hoy.getHours() + 1 < 10){
            cerohora = "0" + JSON.stringify(hoy.getHours());
            } else cerohora = JSON.stringify(hoy.getHours());
            let ceromin = "";
            if(hoy.getMinutes() + 1 < 10){
            ceromin = "0" + JSON.stringify(hoy.getMinutes());
            } else ceromin = JSON.stringify(hoy.getMinutes());
            let ceroseg = "";
            if(hoy.getSeconds() + 1 < 10){
            ceroseg = "0" + JSON.stringify(hoy.getSeconds());
            } else ceroseg = JSON.stringify(hoy.getSeconds());
            let hora = cerohora + ':' + ceromin + ':' + ceroseg;

            let pdf = new jsPDF('portrait', 'mm', 'letter');
            pdf.setFontSize(8);
            pdf.text(150, 20, 'Generado el: ' +fecha + ' ' + hora);
            pdf.text(170, 260, 'Página 1/2');
            pdf.text(30, 40, 'Características del puesto:');
            pdf.text(30, 150, 'Educación, competencias y habilidades:');
            pdf.setFontSize(17);
            pdf.text(30, 30, 'Vacante: ' + this.vacanteData.TITULO);
            pdf.setFontSize(10);
            pdf.text(30, 20, 'Empresa: ' + this.empresaData.NOMBRE_EMPRESA);
            pdf.text(30, 44, 'Número de posiciones a reclutar: ' + (this.vacanteData.NUMERO_POSICIONES == undefined ? "___": this.vacanteData.NUMERO_POSICIONES));
            pdf.text(30, 50, 'Lugar de trabajo: ' + (this.vacanteData.JOB_LOCATION == undefined ? "___": this.vacanteData.JOB_LOCATION));
            pdf.text(30, 56, 'Detalles del trabajo: ' + (this.vacanteData.JOB_DETAILS == undefined ? "___": this.vacanteData.JOB_DETAILS));
            pdf.text(30, 62, 'Objetivo del puesto: ' + (this.vacanteData.OBJETIVO_PUESTO == undefined ? "___": this.vacanteData.OBJETIVO_PUESTO));
            pdf.text(30, 68, 'Actividades del puesto: ' + (this.vacanteData.ACTIVIDADES_PUESTO == undefined ? "___": this.vacanteData.ACTIVIDADES_PUESTO));
            pdf.text(30, 74, '¿A qué puesto reportará?: ' + (this.vacanteData.PUESTO_A_REPORTAR == undefined ? "___": this.vacanteData.PUESTO_A_REPORTAR));
            pdf.text(30, 80, 'Días de trabajo: ' + this.vacanteData.DIAS_TRABAJO);
            pdf.text(30, 86, 'Horario laboral: ' + (this.vacanteData.HORARIO_LABORAL == undefined ? "___": this.vacanteData.HORARIO_LABORAL));
            pdf.text(30, 92, 'Rango de edad: ' + (this.vacanteData.RANGO_EDAD == undefined ? "___": this.vacanteData.RANGO_EDAD));
            pdf.text(90, 92, 'Sexo: ' + (this.vacanteData.SEXO == undefined ? "___": this.vacanteData.SEXO));
            pdf.text(135, 92, 'Estado civil: ' + (this.vacanteData.ESTADO_CIVIL == undefined ? "___": this.vacanteData.ESTADO_CIVIL));
            pdf.text(30, 98, 'Dirección de oficina: ' + (this.vacanteData.LUGAR_TRABAJO == undefined ? "___": this.vacanteData.LUGAR_TRABAJO));
            pdf.text(30, 104, '¿Tendrá gente a su cargo?: ' + (this.vacanteData.GENTE_A_CARGO == undefined ? "___": this.vacanteData.GENTE_A_CARGO));
            pdf.text(30, 110, '¿Con qué otros actores internos de la compañía se relaciona?: ');
            pdf.text(40, 116, (this.vacanteData.ACTORES_INTERNOS == undefined ? "___": this.vacanteData.ACTORES_INTERNOS));
            pdf.text(30, 122, '¿Con qué actores externos a la compañía se relaciona?: ');
            pdf.text(40, 128, (this.vacanteData.ACTORES_EXTERNOS == undefined ? "___": this.vacanteData.ACTORES_EXTERNOS));
            pdf.text(30, 134, 'Siguiente nivel de promoción de la posición: ' + (this.vacanteData.SIGUIENTE_POSICION == undefined ? "___": this.vacanteData.SIGUIENTE_POSICION));

            pdf.text(30, 154, 'Escolaridad: ' + (this.vacanteData.ESCOLARIDAD == undefined ? "___": this.vacanteData.ESCOLARIDAD));
            pdf.text(30, 160, 'Experiencia requerida: ' + (this.vacanteData.EXPERIENCIA_REQUERIDA == undefined ? "___": this.vacanteData.EXPERIENCIA_REQUERIDA));
            pdf.text(30, 166, 'Competencia requerida: ' + (this.vacanteData.COMPETENCIAS_REQUERIDAS == undefined ? "___": this.vacanteData.COMPETENCIAS_REQUERIDAS));
            pdf.text(30, 172, 'Habilidades, conocimientos u otros requerimientos: ');
            pdf.text(40, 178, (this.vacanteData.CONOCIMIENTOS == undefined ? "___": this.vacanteData.CONOCIMIENTOS));
            pdf.text(30, 184, 'Responsabilidades clave: ' + (this.vacanteData.RESPONSABILIDADES_CLAVE == undefined ? "___": this.vacanteData.RESPONSABILIDADES_CLAVE));
            pdf.text(30, 190, 'Responsabilidades compartidas (Áreas internas / áreas externas): ');
            pdf.text(40, 196, (this.vacanteData.RESPONSABILIDADES_COMPARTIDAS == undefined ? "___": this.vacanteData.RESPONSABILIDADES_COMPARTIDAS));
            pdf.text(30, 202, 'Alcance de la posición (Regional/Local/Global): ' + (this.vacanteData.ALCANCE_POSICION == undefined ? "___": this.vacanteData.ALCANCE_POSICION));
            pdf.text(30, 208, 'Porcentaje de paquetería office (Word, Excel, PowerPoint, Outlook, etc.): ' + (this.vacanteData.PAQUETERIA_OFFICE == undefined ? "___": this.vacanteData.PAQUETERIA_OFFICE) + "%");
            pdf.text(30, 214, '¿Para que función(es) lo(s) utiliza? ' + (this.vacanteData.FUNCION_PAQUETERIA == undefined ? "___": this.vacanteData.FUNCION_PAQUETERIA));
            pdf.text(30, 220, 'Porcentaje de paqueteria de software adicionales: ' + (this.vacanteData.SOFTWARE_ADICIONAL == undefined ? "___": this.vacanteData.SOFTWARE_ADICIONAL)+"%");
            pdf.text(30, 226, '¿Para qué función(es) lo(s) utiliza?: ' + (this.vacanteData.FUNCION_SOFTWARE == undefined ? "___": this.vacanteData.FUNCION_SOFTWARE));
            pdf.text(30, 232, 'Herramientas, maquinaria o equipo a utilizar: ' + (this.vacanteData.HERRAMIENTAS == undefined ? "___": this.vacanteData.HERRAMIENTAS));
            pdf.text(30, 238, 'Idiomas adicionales: ' + (this.vacanteData.IDIOMAS == undefined ? "___": this.vacanteData.IDIOMAS));

            pdf.addPage();

            pdf.setFontSize(8);
            pdf.text(150, 20, 'Generado el: ' +fecha + ' ' + hora);
            pdf.text(170, 260, 'Página 2/2');
            pdf.text(30, 40, 'Sueldo y prestaciones:');
            pdf.text(30, 96, 'Proceso de reclutamiento:');
            pdf.text(30, 188, 'Aspectos laborales:');
            pdf.setFontSize(17);
            pdf.text(30, 30, 'Vacante: ' + this.vacanteData.TITULO);
            pdf.setFontSize(10);
            pdf.text(30, 20, 'Empresa: ' + this.empresaData.NOMBRE_EMPRESA);
            pdf.text(30, 44, 'Sueldo: $' + (this.vacanteData.SUELDO_MENSUAL == undefined ? "___": this.vacanteData.SUELDO_MENSUAL));
            pdf.text(90, 44, 'Periodo de pago: ' + (this.vacanteData.PERIODO_PAGO == undefined ? "___": this.vacanteData.PERIODO_PAGO));
            pdf.text(30, 50, 'Prestaciones: ' + (this.vacanteData.PRESTACIONES == undefined ? "___": this.vacanteData.PRESTACIONES));
            //Espacio para los sliders y eso
            pdf.text(30, 68, 'Porcentaje de comisiones por venta: ' + (this.vacanteData.COMISION_VENTA == undefined ? "___": this.vacanteData.COMISION_VENTA)+"%");
            pdf.text(30, 74, 'Ganancia promedio mensual de comisiones: $' + (this.vacanteData.GANANCIA_PROMEDIO == undefined ? "___": this.vacanteData.GANANCIA_PROMEDIO));
            pdf.text(30, 80, 'Métricas de ventas mensuales: ' + (this.vacanteData.METRICAS_VENTA == undefined ? "___": this.vacanteData.METRICAS_VENTA));

            pdf.text(30, 100, 'Numero de entrevistas con el cliente: ' + (this.vacanteData.NUMERO_ENTREVISTAS == undefined ? "___": this.vacanteData.NUMERO_ENTREVISTAS));
            pdf.text(30, 106, '¿Quién(es) entrevista(n)?: ' + (this.vacanteData.ENTREVISTADOR == undefined ? "___": this.vacanteData.ENTREVISTADOR));
            pdf.text(30, 112, 'Entrevistador sustituto: ' + (this.vacanteData.ENTREVISTADOR_SUSTITUTO == undefined ? "___": this.vacanteData.ENTREVISTADOR_SUSTITUTO));
            if(this.check_prueba_psicometrica)
            pdf.text(30, 118, 'Prueba psicométrica: ' + (this.vacanteData.PRUEBA_PSICOMETRICA == undefined ? "___": this.vacanteData.PRUEBA_PSICOMETRICA));
            else
            pdf.text(30, 118, 'No se aplica ninguna prueba psicométrica.');
            if(this.check_estudio_socioeconomico)
            pdf.text(30, 124, 'Estudio socioeconómico: ' + (this.vacanteData.ESTUDIO_SOCIOECONOMICO == undefined ? "___": this.vacanteData.ESTUDIO_SOCIOECONOMICO));
            else
            pdf.text(30, 124, 'No se aplica ningún estudio socioeconómico.');
            pdf.text(30, 130, 'Durante la entrevista, ¿Qué particularidad es importante observar?: ');
            pdf.text(40, 136, (this.vacanteData.PARTICULARIDAD_OBSERVAR == undefined ? "___": this.vacanteData.PARTICULARIDAD_OBSERVAR));
            pdf.text(30, 142, 'Application form: ' + (this.vacanteData.APPLICATION_FORM  == undefined ? "___": this.vacanteData.APPLICATION_FORM));
            pdf.text(30, 148, 'Fases del proceso de contratación: ');
            pdf.text(40, 154, this.vacanteData.HIRING_PROCESS_PHASES);
            pdf.text(30, 160, 'Preguntas de aplicaciones personalizadas: ' + (this.vacanteData.CUSTOM_APPLICATION_QUESTION == undefined ? "___": this.vacanteData.CUSTOM_APPLICATION_QUESTION));
            pdf.text(30, 166, 'Motivos potenciales de posible rechazo del candidato: ');
            pdf.text(40, 172, (this.vacanteData.MOTIVOS_RECHASO == undefined ? "___": this.vacanteData.MOTIVOS_RECHASO));

            if(this.vacanteData.CONTRATACION_DIRECTA == 1)
            pdf.text(30, 192, 'Contratación directa por la empresa: SÍ');
            else
            pdf.text(30, 192, 'Contratación directa por la empresa: NO');
            if(this.vacanteData.CONTRACTOR == 1)
            pdf.text(30, 198, 'Contractor / Freelancer: SÍ');
            else
            pdf.text(30, 198, 'Contractor / Freelancer: NO');
            if(this.vacanteData.TERCERIZADO == 1)
            pdf.text(30, 204, 'Tercerizado con Pearo: SÍ');
            else
            pdf.text(30, 204, 'Tercerizado con Pearo: NO');
            pdf.text(30, 210, 'Tipo de contrato de servicios: ' + (this.vacanteData.TIPO_CONTRATO == undefined ? "___": this.vacanteData.TIPO_CONTRATO));

            var titulo_pdf = this.vacanteData.TITULO.replace(" ", "_");
            pdf.save(titulo_pdf +'.pdf');
            //FIN DE GENERAR EL PDF =======================================================
        },
        getAllPasosContratacion: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/pearo/obtener_todos/pasos_contratacion/")
            .then(response => {
                console.log(response);
                let listado = [];
                response.data.data.forEach(item => {
                    listado.push(item.NOMBRE);
                });
                this.option_fases_contratacion = listado;
            }).catch(error => {
                console.log(error);
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        obtener_empresas: function() {
            axios
               .get(GLOBAL_APISERVER + '/private/pearo/empresas/')
               .then(response => {
                   //console.log(response.data.data);
                   let activos = response.data.response === "success" ? response.data.data : {};
                   this.empresas = activos;
                   //console.log(this.empresas);
               })
               .catch(function (error) {
                   console.log(error);
               })
       }, 
    },
});