axios.defaults.headers.common['token'] = global_token; // for all requests
var app = new Vue({
	el: '#vue-content',
	data:{
		empresaData:{},
		check_prueba_psicometrica:'',
		latam_paises: ["Home Office","Argentina","Bolivia","Brasil","Chile","Colombia","Costa Rica","Cuba","Ecuador","El Salvador","Guayana Francesa","Granada","Guatemala","Guayana","Haití","Honduras","Jamaica","México","Nicaragua","Paraguay","Panamá","Perú","Puerto Rico","República Dominicana","Surinam","Uruguay","Venezuela"],
		picked_sexo:'',
		check_estudio_socioeconomico:'',
		myDataVariable:'',
		option_periodo_pago:["Diario","Semanal","Quincenal","Mensual"],
		selected_periodo_pagos:'',
		option_fases_contratacion:["Entrevista", "Entrevista 2", "Evaluación 1", "Evaluación 2", "Analisis de competencias", "Oferta", "Contratación"],
		selected_fases_contratacion:'',
		vacanteData:{},
		dias_semana:["Lunes","Martes","Miércoles","Jueves","Viernes","Sábado","Domingo"],
		tipo_contrato: ["Temporal", "Prácticas", "Formación y aprendizaje"],
	},
	mounted: async function(){
		this.obtenerEmpresa();
		$('#input-job-location').select2({
            placeholder: "Selecciona una opción",
            width: "100%",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });
        $('#input-dias-trabajo').select2({
            placeholder: "Selecciona las opciones",
            maximumSelectionLength: 6,
            width: "100%",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });
		$('#select-fases').select2({
            placeholder: "Selecciona las opciones",
            maximumSelectionLength: 6,
            width: "100%",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });
        await this.eventos();
	},
	methods:{
		obtenerEmpresa: function(){
            axios
                .get( global_apiserver + "/public/pearo/empresa_data/?id="+id_empresa)
                .then(response => {
                    this.empresaData = response.data.data[0];
                }).catch(error => {
                    console.log(error);
                });
        },
        guardarVacante:function(){
        	if(!this.vacanteData.TITULO){return Swal.fire({title: "Error",text: "Escribe un nombre para la vacante",icon: "error",comfirmButtonText: "Ok"});};
        	this.vacanteData.ID_EMPRESA = id_empresa;
			if($('#input-job-location').val())
        	this.vacanteData.JOB_LOCATION = $('#input-job-location').val();
        	this.vacanteData.DIAS_TRABAJO = $('#input-dias-trabajo').val().toString();
        	
            this.vacanteData.SUELDO_MENSUAL = $('#input-sueldo-mensual').val().replace(/,/g, "");
			
			if(!this.check_estudio_socioeconomico) this.vacanteData.ESTUDIO_SOCIOECONOMICO = "";
			if(!this.check_prueba_psicometrica) this.vacanteData.PRUEBA_PSICOMETRICA = "";
			
			this.vacanteData.HIRING_PROCESS_PHASES = $('#select-fases').val().toString();

			this.vacanteData.CONTRATACION_DIRECTA = this.vacanteData.CONTRATACION_DIRECTA ? 1 : 0;
			this.vacanteData.CONTRACTOR = this.vacanteData.CONTRACTOR ? 1 : 0;
			this.vacanteData.TERCERIZADO = this.vacanteData.TERCERIZADO ? 1 : 0;
			if($('#input-tipo-contrato').val())
				this.vacanteData.TIPO_CONTRATO = $('#input-tipo-contrato').val().toString();
			//console.log(this.vacanteData);
        	axios
        	    .post(global_apiserver + "/public/pearo/insert_vacante_V2/", this.vacanteData)
        	    .then((response) => {
        	        console.log(response);
        	        if (response.data.response == "error") {
        	            if (response.data.op == "1") {
        	                Swal.fire({
        	                    title: "¡Error!",
        	                    text: "Esta vacante ya está registrada",
        	                    icon: "error",
        	                    comfirmButtonText: "Ok",
        	                }).then((result) => {
        	                    if (result.isConfirmed) {
        	                        th.opciones(opcion);
        	                    } else {
        	                        th.opciones(opcion);
        	                    }
        	                });
        	            }
        	        } else {
						this.generarPDF();
        	            Swal.fire({
        	                title: "¡Excelente!",
        	                text: "Nueva vacante guardada",
        	                icon: "success",
        	                comfirmButtonText: "Ok",
        	            }).then((result) => {
        	                if (result.isConfirmed) {

        	                    location.reload();
        	                } else {
        	                    location.reload();
        	                }
        	            });
        	        }
        	    })
        	    .catch((error) => {
        	        console.log(error);
        	    });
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
        eventos: async function(){
        	th = this;
        	$("#input-job-location").on("change",function(){
                th.vacanteData.JOB_LOCATION = $('#input-job-location').val();
            });
			$("#input-nombre-puesto").on("click",function(){
				th.cambiar_formato();
            });
            $("#input-dias-trabajo").on("change",function(){
                th.vacanteData.DIAS_TRABAJO = $('#input-dias-trabajo').val().toString();
            });
			$("#select-fases").on("change",function(){
                th.vacanteData.HIRING_PROCESS_PHASES = $('#select-fases').val().toString();
            });
        },
		cambiar_formato: function(){
            $(".txt-moneda").inputmask({ alias: "currency", prefix: '', rightAlign: false });
        },
	}
});