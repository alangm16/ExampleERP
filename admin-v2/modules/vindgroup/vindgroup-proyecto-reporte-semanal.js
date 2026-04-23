axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
      id: null,
      proyecto: {},
      fecha: "",
      fecha_menos_semana: "",
      fecha_act: "",
      fecha_datapicker: "",
      hora_actual: "",
      actividades: [],
      dias_semana: [],
      table: "",
      tecnicos: 0,
      tec_lunes: 0,
      tec_martes: 0,
      tec_miercoles: 0,
      tec_jueves: 0,
      tec_viernes: 0,
      tec_sabado: 0,
      tec_domingo: 0,
      tec_lunes_panel: 0,
      tec_martes_panel: 0,
      tec_miercoles_panel: 0,
      tec_jueves_panel: 0,
      tec_viernes_panel: 0,
      tec_sabado_panel: 0,
      tec_domingo_panel: 0,
      i: 0,
      reporte: "",
      repo: GLOBAL_REPOSERVER + '/public/',
      t_acreditado: [],
      t_supervisor: [],
      t_lider: [],
      num_wtgs: 0,
      tecnicos_nombre: [],
      nombre_tecnicos: "",
      numberWeek: 0,
      wtg_lunes: [],
      wtg_martes: [],
      wtg_miercoles: [],
      wtg_jueves: [],
      wtg_viernes: [],
      wtg_sabado: [],
      wtg_domingo: [],
      fecha_l: "",
      fecha_m: "",
      fecha_miercoles: "",
      fecha_j: "",
      fecha_v: "",
      fecha_s: "",
      fecha_d: "",
      horast_lunes: 0,
      horast_martes: 0,
      horast_miercoles: 0,
      horast_jueves: 0,
      horast_viernes: 0,
      horast_sabado: 0,
      horast_domingo: 0, 
      horasts1_lunes: 0,
      horasts1_martes: 0,
      horasts1_miercoles: 0,
      horasts1_jueves: 0,
      horasts1_viernes: 0,
      horasts1_sabado: 0,
      horasts1_domingo: 0,
      horasts2_lunes: 0,
      horasts2_martes: 0, 
      horasts2_miercoles: 0,
      horasts2_jueves: 0,
      horasts2_viernes: 0,
      horasts2_sabado: 0,
      horasts2_domingo: 0,
      horasttotales_lunes: 0,
      horasttotales_martes: 0,
      horasttotales_miercoles: 0,
      horasttotales_jueves: 0,
      horasttotales_viernes: 0, 
      horasttotales_sabado: 0, 
      horasttotales_domingo: 0,  
      ttotalhoras: 0,
      firma: "",       
      dias: [],
      existActividades: false,
      logo_empresa: "",
      existe_logo: false,
      nombresTecnicos: "",
      bandFirma: false,
      estaFirmado: "",
      flagHorasAlcanzadas: 0,
      idContratista: null,
      actividdes_de_la_semana:[],
      reporteSemanalInforme: {}
    },
    mounted: async function() {
        let th = this;
        if(id) {
            this.id = id;
        }        
        this.obtener_proyecto();
        this.fecha_actual();
        await this.obtener_actividades();
        $("#clevercloud-loading").hide();
        $('#datepicker').datepicker({
            format: "yyyy-mm-dd",
            autoclose: true,
            weekStart: 1,
        }).on('show', function(e){
            var tr = $('body').find('.datepicker-days table tbody tr');
            tr.mouseover(function(){
                $(this).addClass('week');
            });
            tr.mouseout(function(){
                $(this).removeClass('week');
            });
            rango_semana(e);
        }).on('hide', function(e){
            rango_semana(e);
        });
        var rango_semana = function(e){
            var input = e.currentTarget;
            $('body').find('.datepicker-days table tbody tr').removeClass('week-active');
            var tr = $('body').find('.datepicker-days table tbody tr td.active.day').parent();
            tr.addClass('week-active');
            var date = e.date;
            var start_date = new Date(date.getFullYear(), date.getMonth(), date.getDate() - date.getDay()+1);
            var end_date = new Date(date.getFullYear(), date.getMonth(), date.getDate() - date.getDay() + 7);
            var fechas = start_date.getFullYear() + '-' + (start_date.getMonth() + 1).toString().padStart(2, "0") + '-' + start_date.getDate().toString().padStart(2, "0")  + ' AL '
                + end_date.getFullYear() + '-' + (end_date.getMonth() + 1).toString().padStart(2, "0") + '-' + end_date.getDate().toString().padStart(2, "0");
            $(input).val(fechas);
            //th.fecha_inicio_semana = start_date.getFullYear() + '-' + (start_date.getMonth() + 1) + '-' + start_date.getDate();
            //th.fecha_fin_semana = end_date.getFullYear() + '-' + (end_date.getMonth() + 1) + '-' + end_date.getDate();
        }

    },
    methods: {
        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
        {
            let block_options = {};
            if (_overlayColor)
                block_options.overlayColor = _overlayColor;
            if (_opacity)
                block_options.opacity = _opacity;
            if (_state)
                block_options.state = _state;
            if (_message)
                block_options.message = _message;
            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function(_obj) // Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        },
        modal_reporte: async function() {
            this.bloquear_elemento(document.body, "rgba(255, 255, 255, 0.7)", 0.2, true, "Cargando...");
            let th = this;
            this.tec_lunes = 0;  
            this.tec_martes = 0;  
            this.tec_miercoles = 0;  
            this.tec_jueves = 0;  
            this.tec_viernes = 0;  
            this.tec_sabado = 0;  
            this.tec_domingo = 0;  
            this.reporte = "";
            this.nombresTecnicos = "";

            if(th.actividades.length == 0) return toastr.error("Sin actividades"); 
            let fecha_lunes="", fecha_martes="",fecha_miercoles="",fecha_jueves="",fecha_viernes="",fecha_sabado="",fecha_domingo ="";
            let wtg_lunes=[],wtg_martes=[],wtg_miercoles=[],wtg_jueves=[],wtg_viernes=[],wtg_sabado=[],wtg_domingo =[];
            let tecnicos_lunes= this.tecnicos,tecnicos_martes= this.tecnicos,tecnicos_miercoles= this.tecnicos,tecnicos_jueves= this.tecnicos,tecnicos_viernes= this.tecnicos,tecnicos_sabado= this.tecnicos,tecnicos_domingo = this.tecnicos;
            //VARIABLES LUNES
            let horast_lunes= 0,horast_acumuladas_lunes = 0,minutost_acumulados_lunes = 0,horas1_lunes= 0,horas1_acumuladas_lunes = 0,minutos1_acumulados_lunes = 0,horas2_lunes= 0,horas2_acumuladas_lunes = 0,minutos2_acumulados_lunes = 0;
            let totalht_lunes=0,totalh1_lunes=0,totalh2_lunes=0,totalhorast_lunes=0, horas_ext_lunes=0, totalhoras_ext_lunes=0, horasefect_lunes = 0, totalhorasefect_lunes = 0;  
            let nombresTecnicosLunes = [];
            //VARIABLES MARTES
            let horast_martes= 0,horast_acumuladas_martes = 0,minutost_acumulados_martes = 0,horas1_martes= 0,horas1_acumuladas_martes = 0,minutos1_acumulados_martes = 0,horas2_martes= 0,horas2_acumuladas_martes = 0,minutos2_acumulados_martes = 0;
            let totalht_martes=0,totalh1_martes=0,totalh2_martes=0,totalhorast_martes=0, horas_ext_martes=0, totalhoras_ext_martes=0, horasefect_martes = 0, totalhorasefect_martes = 0;
            let nombresTecnicosMartes = [];
            //VARIABLES MIERCOLES
            let horast_miercoles= 0,horast_acumuladas_miercoles = 0,minutost_acumulados_miercoles = 0,horas1_miercoles= 0,horas1_acumuladas_miercoles = 0,minutos1_acumulados_miercoles = 0,horas2_miercoles= 0,horas2_acumuladas_miercoles = 0,minutos2_acumulados_miercoles = 0;
            let totalht_miercoles=0,totalh1_miercoles=0,totalh2_miercoles=0,totalhorast_miercoles=0, horas_ext_miercoles=0, totalhoras_ext_miercoles=0, horasefect_miercoles = 0, totalhorasefect_miercoles = 0;                                  
            let nombresTecnicosMiercoles = [];
            //VARIABLES JUEVES
            let horast_jueves= 0,horast_acumuladas_jueves = 0,minutost_acumulados_jueves = 0,horas1_jueves= 0,horas1_acumuladas_jueves = 0,minutos1_acumulados_jueves = 0,horas2_jueves= 0,horas2_acumuladas_jueves = 0,minutos2_acumulados_jueves = 0;
            let totalht_jueves=0,totalh1_jueves=0,totalh2_jueves=0,totalhorast_jueves=0, horas_ext_jueves=0, totalhoras_ext_jueves=0, horasefect_jueves = 0, totalhorasefect_jueves = 0;  
            let nombresTecnicosJueves = [];
            //VARIABLES VIERNES
            let horast_viernes= 0,horast_acumuladas_viernes = 0,minutost_acumulados_viernes = 0,horas1_viernes= 0,horas1_acumuladas_viernes = 0,minutos1_acumulados_viernes = 0,horas2_viernes= 0,horas2_acumuladas_viernes = 0,minutos2_acumulados_viernes = 0;
            let totalht_viernes=0,totalh1_viernes=0,totalh2_viernes=0,totalhorast_viernes=0, horas_ext_viernes=0, totalhoras_ext_viernes=0, horasefect_viernes = 0, totalhorasefect_viernes = 0;  
            let nombresTecnicosViernes = [];
            //VARIABLES SABADO
            let horast_sabado= 0,horast_acumuladas_sabado = 0,minutost_acumulados_sabado = 0,horas1_sabado= 0,horas1_acumuladas_sabado = 0,minutos1_acumulados_sabado = 0,horas2_sabado= 0,horas2_acumuladas_sabado = 0,minutos2_acumulados_sabado = 0;
            let totalht_sabado=0,totalh1_sabado=0,totalh2_sabado=0,totalhorast_sabado=0, horas_ext_sabado=0, totalhoras_ext_sabado=0, horasefect_sabado = 0, totalhorasefect_sabado = 0;  
            let nombresTecnicosSabado = [];
            //VARIABLES DOMINGO
            let horast_domingo= 0,horast_acumuladas_domingo = 0,minutost_acumulados_domingo = 0,horas1_domingo= 0,horas1_acumuladas_domingo = 0,minutos1_acumulados_domingo = 0,horas2_domingo= 0,horas2_acumuladas_domingo = 0,minutos2_acumulados_domingo = 0;
            let totalht_domingo=0,totalh1_domingo=0,totalh2_domingo=0,totalhorast_domingo=0, horas_ext_domingo=0, totalhoras_ext_domingo=0, horasefect_domingo = 0, totalhorasefect_domingo = 0;  
            let nombresTecnicosDomingo = [];
            //VARIABLES TOTALES
            let ttotalht= 0,ttotalh1 = 0,ttotalh2 = 0,ttotalhoras = 0, ttotalhext = 0, ttotalefec = 0;  
            let nombresTecnicosSemana = [];

            // Configuración del límite de horas diarias según la fecha
            let limiteHorasDiarias;
            let limiteHorasSemanales;
            let fechaLimite = new Date('2025-09-01'); // Fecha específica: 1 de septiembre de 2025
            
            // Resetear las horas para comparar solo la fecha (sin tiempo)
            fechaLimite.setHours(0, 0, 0, 0);
            
            // Obtener la fecha de la primera actividad para determinar el límite
            let primeraFecha = null;
            if (th.actividades.length > 0 && th.fecha_menos_semana) {
                primeraFecha = new Date(th.fecha_menos_semana);
                primeraFecha.setHours(0, 0, 0, 0);
            }
            
            if (primeraFecha && primeraFecha < fechaLimite) {
                // Registros anteriores al 1 de septiembre de 2025: 9.5 horas (34200 segundos)
                limiteHorasDiarias = 34200;
                limiteHorasSemanales = 171000; // 47.5 horas semanales
            } else {
                // Registros del 1 de septiembre de 2025 y futuros: 9.6 horas (34560 segundos)
                limiteHorasDiarias = 34560;
                limiteHorasSemanales = 172800; // 48 horas semanales
            }
            
            for(let i = 0; i < this.actividades.length; i++) {
                if(this.actividades[i].SEMANA=="lunes"){                    
                    if(this.actividades[i].NOMBRE && this.actividades[i].NOMBRE!="vacío" && this.actividades[i].NOMBRE!=null){
                    wtg_lunes[i] = this.actividades[i].NOMBRE;

                    }

                    //tecnicos_lunes = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS LUNES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_lunes += parseFloat(horas);
                        minutos1_acumulados_lunes += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_lunes += parseFloat(horas);
                        minutos2_acumulados_lunes += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_lunes += parseFloat(horas);
                        minutost_acumulados_lunes += parseFloat(minutos);  
                        }                     
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_lunes = this.actividades[i].FECHA;  
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_lunes )
                    .then(response => {
                        console.log("numero de tecnicos lunes",response.data.data);
                        this.tec_lunes = response.data.data;  
                        nombresTecnicosLunes = response.data.tecnicos;
                    }).catch(error => {
                         console.log(error);
                    }); 
                    }

                }
                if(this.actividades[i].SEMANA=="martes"){
                    if(this.actividades[i].NOMBRE && this.actividades[i].NOMBRE!="vacío" && this.actividades[i].NOMBRE!=null){
                    wtg_martes[i] = this.actividades[i].NOMBRE;}                    
                    //tecnicos_martes = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS MARTES
                    if(this.actividades[i].HORA_STAND){
                        // console.log("***************************HORA STAND MARTES DISPARADA*********************");
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_martes += parseFloat(horas);
                        minutos1_acumulados_martes += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_martes += parseFloat(horas);
                        minutos2_acumulados_martes += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_martes += parseFloat(horas);
                        minutost_acumulados_martes += parseFloat(minutos);  
                        }                      
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_martes = this.actividades[i].FECHA;
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_martes )
                    .then(response => {
                        console.log("numero de tecnicos martes",response.data.data);
                        this.tec_martes = response.data.data;  
                        nombresTecnicosMartes = response.data.tecnicos;
                    }).catch(error => {
                         console.log(error);
                    });     
                    }
                }  
                if(this.actividades[i].SEMANA=="miércoles"){
                    if(this.actividades[i].NOMBRE && this.actividades[i].NOMBRE!="vacío" && this.actividades[i].NOMBRE!=null){
                    wtg_miercoles[i] = this.actividades[i].NOMBRE;}                     
                    //tecnicos_miercoles = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS MIERCOLES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_miercoles += parseFloat(horas);
                        minutos1_acumulados_miercoles += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_miercoles += parseFloat(horas);
                        minutos2_acumulados_miercoles += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_miercoles += parseFloat(horas);
                        minutost_acumulados_miercoles += parseFloat(minutos);  
                        }                      
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_miercoles = this.actividades[i].FECHA; 
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_miercoles )
                    .then(response => {
                        console.log("numero de tecnicos miercoles",response.data.data);
                        this.tec_miercoles = response.data.data;      
                        nombresTecnicosMiercoles = response.data.tecnicos;
                    }).catch(error => {
                         console.log(error);
                    });    
                    }
                } 
                if(this.actividades[i].SEMANA=="jueves"){
                    if(this.actividades[i].NOMBRE && this.actividades[i].NOMBRE!="vacío" && this.actividades[i].NOMBRE!=null){
                    wtg_jueves[i] = this.actividades[i].NOMBRE;}                                       
                    //tecnicos_jueves = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS JUEVES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_jueves += parseFloat(horas);
                        minutos1_acumulados_jueves += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_jueves += parseFloat(horas);
                        minutos2_acumulados_jueves += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_jueves += parseFloat(horas);
                        minutost_acumulados_jueves += parseFloat(minutos);  
                        }                
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_jueves = this.actividades[i].FECHA;   
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_jueves )
                    .then(response => {
                        console.log("numero de tecnicos jueves",response.data.data);
                        this.tec_jueves = response.data.data; 
                        nombresTecnicosJueves = response.data.tecnicos;                                    
                    }).catch(error => {
                         console.log(error);
                    });  
                    }
                }  
                if(this.actividades[i].SEMANA=="viernes"){
                    if(this.actividades[i].NOMBRE && this.actividades[i].NOMBRE!="vacío" && this.actividades[i].NOMBRE!=null){
                    wtg_viernes[i] = this.actividades[i].NOMBRE;}                    
                    //tecnicos_viernes = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS VIERNES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_viernes += parseFloat(horas);
                        minutos1_acumulados_viernes += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_viernes += parseFloat(horas);
                        minutos2_acumulados_viernes += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_viernes += parseFloat(horas);
                        minutost_acumulados_viernes += parseFloat(minutos);  
                        }                      
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_viernes = this.actividades[i].FECHA;   
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_viernes )
                    .then(response => {
                        console.log("numero de tecnicos viernes",response.data.data);
                        this.tec_viernes = response.data.data;   
                        nombresTecnicosViernes = response.data.tecnicos;                                   
                    }).catch(error => {
                         console.log(error);
                    });  
                    }

                }
                if(this.actividades[i].SEMANA=="sábado"){
                    if(this.actividades[i].NOMBRE && this.actividades[i].NOMBRE!="vacío" && this.actividades[i].NOMBRE!=null){
                    wtg_sabado[i] = this.actividades[i].NOMBRE;}                    
                    //tecnicos_sabado = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS SABADO
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_sabado += parseFloat(horas);
                        minutos1_acumulados_sabado += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_sabado += parseFloat(horas);
                        minutos2_acumulados_sabado += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_sabado += parseFloat(horas);
                        minutost_acumulados_sabado += parseFloat(minutos);  
                        }                    
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_sabado= this.actividades[i].FECHA;  
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_sabado )
                    .then(response => {
                        console.log("numero de tecnicos sabado",response.data.data);
                        this.tec_sabado = response.data.data;               
                        nombresTecnicosSabado = response.data.tecnicos;
                    }).catch(error => {
                         console.log(error);
                    });  
                    }
                }
                if(this.actividades[i].SEMANA=="domingo"){
                    if(this.actividades[i].NOMBRE && this.actividades[i].NOMBRE!="vacío" && this.actividades[i].NOMBRE!=null){
                    wtg_domingo[i] = this.actividades[i].NOMBRE;}                     
                    //tecnicos_domingo = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS DOMINGO
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_domingo += parseFloat(horas);
                        minutos1_acumulados_domingo += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_domingo += parseFloat(horas);
                        minutos2_acumulados_domingo += parseFloat(minutos);        
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                            horast_acumuladas_domingo += parseFloat(horas);
                            minutost_acumulados_domingo += parseFloat(minutos);  
                        }                     
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_domingo = this.actividades[i].FECHA;   
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_domingo )
                    .then(response => {
                        console.log("numero de tecnicos domingo",response.data.data);
                        this.tec_domingo = response.data.data; 
                        nombresTecnicosDomingo = response.data.tecnicos;                        
                    }).catch(error => {
                         console.log(error);
                    });  
                    }

                }             
            }     
            

            //Concatenar nombres de los tecnicos por día
            const nombresTecnicosDia = {
                lunes: nombresTecnicosLunes,
                martes: nombresTecnicosMartes,
                miercoles: nombresTecnicosMiercoles,
                jueves: nombresTecnicosJueves,
                viernes: nombresTecnicosViernes,
                sabado: nombresTecnicosSabado,
                domingo: nombresTecnicosDomingo
            };
              
            const nombresConcatenados = {};
              
            for (const dia in nombresTecnicosDia) {
                let tecnicosDia = nombresTecnicosDia[dia];
                if (tecnicosDia.length > 0) {
                  nombresConcatenados[dia] = tecnicosDia.map(tecnico => tecnico.NOMBRE).join(", ");
                } else {
                  nombresConcatenados[dia] = "-";
                }
            }

            nombresTecnicosSemana = nombresTecnicosSemana.concat(nombresTecnicosLunes);
            nombresTecnicosSemana = nombresTecnicosSemana.concat(nombresTecnicosMartes);
            nombresTecnicosSemana = nombresTecnicosSemana.concat(nombresTecnicosMiercoles);
            nombresTecnicosSemana = nombresTecnicosSemana.concat(nombresTecnicosJueves);
            nombresTecnicosSemana = nombresTecnicosSemana.concat(nombresTecnicosViernes);
            nombresTecnicosSemana = nombresTecnicosSemana.concat(nombresTecnicosSabado);
            nombresTecnicosSemana = nombresTecnicosSemana.concat(nombresTecnicosDomingo);                          

            nombresTecnicosSemana = nombresTecnicosSemana.filter((value, index, self) =>
                index === self.findIndex((t) => (
                    t.ID_TECNICO === value.ID_TECNICO && t.NOMBRE === value.NOMBRE
                ))
            )
            nombresTecnicosSemana.forEach((tecnico, index) => {
               if (index == nombresTecnicosSemana.length-1) {
                    th.nombresTecnicos+=tecnico.NOMBRE+"";
               } else {
                    th.nombresTecnicos+=tecnico.NOMBRE+", ";                
               }                
            });           

            var segundoExtTotales = 0;
            var segundoEfctTotales = 0;
            var segundoEfct = 0;
                //LUNES
                //HORAS TRABAJADAS LUNES
                var horas_Segundos = horast_acumuladas_lunes * 3600;
                var minutos_Segundos = minutost_acumulados_lunes * 60;
                var segundos = minutos_Segundos + horas_Segundos;                  

                var horas_Segundos = horas1_acumuladas_lunes * 3600;
                var minutos_Segundos = minutos1_acumulados_lunes * 60;
                var segundosstnd1 = minutos_Segundos + horas_Segundos;  
                var horas_Segundos = horas2_acumuladas_lunes * 3600;
                var minutos_Segundos = minutos2_acumulados_lunes * 60;
                var segundosstnd2 = minutos_Segundos + horas_Segundos;

                segundos = segundos + segundosstnd1 + segundosstnd2;
                // segundos = segundos;
                //SEGUNDOS EXTRA Y EFECTIVOS LUNES
                var segundosExtra = segundos-limiteHorasDiarias;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= limiteHorasSemanales) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= limiteHorasSemanales) {                        
                        var difHorEfect = limiteHorasSemanales - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;                                                
                        segundoEfct = limiteHorasSemanales;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
                //HORAS TRABAJADAS LUNES
                // segundos = segundos + segundosstnd1 + segundosstnd2;
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_lunes = hours + ":" + minutes;      
                //HORAS EFECTIVAS LUNES                      
                segundosEfectivos = segundos - segundosExtra - segundosstnd1 - segundosstnd2;                                  
                var hoursEfectiv = Math.floor( segundosEfectivos / 3600 );
                var minutosEfectiv = Math.floor( (segundosEfectivos % 3600) / 60 );
                if (minutosEfectiv <= 0) {
                    minutosEfectiv = "00";
                } else if (minutosEfectiv>0 && minutosEfectiv<10) {
                    minutosEfectiv = '0'+minutosEfectiv;
                }
                if (hoursEfectiv <= 0) {
                    hoursEfectiv = "00";
                } else if (hoursEfectiv>0 && hoursEfectiv<10) {
                    hoursEfectiv = '0'+hoursEfectiv;
                }
                horasefect_lunes = hoursEfectiv+":"+minutosEfectiv;
    
   
                var segundosEfectT = segundosEfectivos*this.tec_lunes;
                if (segundosEfectT > 0) segundoEfctTotales = segundoEfctTotales+segundosEfectT;                
                var hoursEefectT = Math.floor( segundosEfectT / 3600 );
                var minutosEfectT = Math.floor( (segundosEfectT % 3600) / 60 );
                if (minutosEfectT <= 0) {
                    minutosEfectT = "00";
                } else if (minutosEfectT>0 && minutosEfectT<10) {
                    minutosEfectT = '0'+minutosEfectT;
                }
                if (hoursEefectT <= 0) {
                    hoursEefectT = "00";
                } else if (hoursEefectT>0 && hoursEefectT<10) {
                    hoursEefectT = '0'+hoursEefectT;
                }
                totalhorasefect_lunes = hoursEefectT+":"+minutosEfectT;    
                 
                //HORAS STAND BY [1] LUNES
                var horas_Segundos = horas1_acumuladas_lunes * 3600;
                var minutos_Segundos = minutos1_acumulados_lunes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_lunes = hours + ":" + minutes; 
                //HORAS STAND BY [2] LUNES
                var horas_Segundos = horas2_acumuladas_lunes * 3600;
                var minutos_Segundos = minutos2_acumulados_lunes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_lunes = hours + ":" + minutes;  
                //HORAS EXTRA LUNES
                if( totalhorast_lunes ){
        
                }
                var hoursExtra = Math.floor( segundosExtra / 3600 );
                var minutosExtra = Math.floor( (segundosExtra % 3600) / 60 );
                if (minutosExtra <= 0) {
                    minutosExtra = "00";
                } else if (minutosExtra>0 && minutosExtra<10) {
                    minutosExtra = '0'+minutosExtra;
                }
                if (hoursExtra <= 0) {
                    hoursExtra = "00";
                } else if (hoursExtra>0 && hoursExtra<10) {
                    hoursExtra = '0'+hoursExtra;
                }
    
                horas_ext_lunes = hoursExtra+":"+minutosExtra;
    

                var segundosExtraT = segundosExtra*this.tec_lunes;                
                if (segundosExtraT > 0) segundoExtTotales = segundoExtTotales+segundosExtraT;                
                var hoursExtraT = Math.floor( segundosExtraT / 3600 );
                var minutosExtraT = Math.floor( (segundosExtraT % 3600) / 60 );
                if (minutosExtraT <= 0) {
                    minutosExtraT = "00";
                } else if (minutosExtraT>0 && minutosExtraT<10) {
                    minutosExtraT = '0'+minutosExtraT;
                }
                if (hoursExtraT <= 0) {
                    hoursExtraT = "00";
                } else if (hoursExtraT>0 && hoursExtraT<10) {
                    hoursExtraT = '0'+hoursExtraT;
                }
                totalhoras_ext_lunes = hoursExtraT+":"+minutosExtraT;
                //TOTAL TRABAJADAS LUNES
                var horas_Segundos = (horast_acumuladas_lunes * 3600)*this.tec_lunes;
                var minutos_Segundos = (minutost_acumulados_lunes * 60)*this.tec_lunes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_lunes = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [1] LUNES
                var horas_Segundos = (horas1_acumuladas_lunes * 3600)*this.tec_lunes;
                var minutos_Segundos = (minutos1_acumulados_lunes * 60)*this.tec_lunes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_lunes = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [2] LUNES
                var horas_Segundos = (horas2_acumuladas_lunes * 3600)*this.tec_lunes;
                var minutos_Segundos = (minutos2_acumulados_lunes * 60)*this.tec_lunes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_lunes = hours + ":" + minutes; 
                //TOTAL DE HORAS LUNES
                var horas_Segundos = ((horast_acumuladas_lunes * 3600)+(horas1_acumuladas_lunes * 3600)+(horas2_acumuladas_lunes * 3600))*this.tec_lunes;
                var minutos_Segundos = ((minutost_acumulados_lunes * 60)+(minutos1_acumulados_lunes * 60)+(minutos2_acumulados_lunes * 60))*this.tec_lunes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_lunes = hours + ":" + minutes;      

                //MARTES
                //HORAS TRABAJADAS MARTES
                var horas_Segundos = horast_acumuladas_martes * 3600;
                var minutos_Segundos = minutost_acumulados_martes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                
                var horas_Segundos = horas1_acumuladas_martes * 3600;
                var minutos_Segundos = minutos1_acumulados_martes * 60;
                var segundosstnd1 = minutos_Segundos + horas_Segundos;   
                var horas_Segundos = horas2_acumuladas_martes * 3600;
                var minutos_Segundos = minutos2_acumulados_martes * 60;
                var segundosstnd2 = minutos_Segundos + horas_Segundos; 

                segundos = segundos + segundosstnd1 + segundosstnd2;
                // segundos = segundos;
                //SEGUNDOS EXTRA Y EFECTIVOS MARTES
                var segundosExtra = segundos-limiteHorasDiarias;  
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= limiteHorasSemanales) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= limiteHorasSemanales) {                        
                        var difHorEfect = limiteHorasSemanales - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        segundoEfct = limiteHorasSemanales;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }  
                // HORAS TRABAJADAS MARTES
                // segundos = segundos + segundosstnd1 + segundosstnd2;
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_martes = hours + ":" + minutes;  
                //HORAS EFECTIVAS MARTES
                segundosEfectivos = segundos - segundosExtra - segundosstnd1 - segundosstnd2; 
                var hoursEfectiv = Math.floor( segundosEfectivos / 3600 );
                var minutosEfectiv = Math.floor( (segundosEfectivos % 3600) / 60 );
                if (minutosEfectiv <= 0) {
                    minutosEfectiv = "00";
                } else if (minutosEfectiv>0 && minutosEfectiv<10) {
                    minutosEfectiv = '0'+minutosEfectiv;
                }
                if (hoursEfectiv <= 0) {
                    hoursEfectiv = "00";
                } else if (hoursEfectiv>0 && hoursEfectiv<10) {
                    hoursEfectiv = '0'+hoursEfectiv;
                }
                horasefect_martes = hoursEfectiv+":"+minutosEfectiv;
    
  
                var segundosEfectT = segundosEfectivos*this.tec_martes;
                if (segundosEfectT > 0) segundoEfctTotales = segundoEfctTotales+segundosEfectT;                
                var hoursEefectT = Math.floor( segundosEfectT / 3600 );
                var minutosEfectT = Math.floor( (segundosEfectT % 3600) / 60 );
                if (minutosEfectT <= 0) {
                    minutosEfectT = "00";
                } else if (minutosEfectT>0 && minutosEfectT<10) {
                    minutosEfectT = '0'+minutosEfectT;
                }
                if (hoursEefectT <= 0) {
                    hoursEefectT = "00";
                } else if (hoursEefectT>0 && hoursEefectT<10) {
                    hoursEefectT = '0'+hoursEefectT;
                }
                totalhorasefect_martes = hoursEefectT+":"+minutosEfectT;    
     
                //HORAS STAND BY [1] MARTES
                var horas_Segundos = horas1_acumuladas_martes * 3600;
                var minutos_Segundos = minutos1_acumulados_martes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_martes = hours + ":" + minutes; 
                //HORAS STAND BY [2] MARTES
                var horas_Segundos = horas2_acumuladas_martes * 3600;
                var minutos_Segundos = minutos2_acumulados_martes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_martes = hours + ":" + minutes;  
                //HORAS EXTRA MARTES             
                var hoursExtra = Math.floor( segundosExtra / 3600 );
                var minutosExtra = Math.floor( (segundosExtra % 3600) / 60 );
                if (minutosExtra <= 0) {
                    minutosExtra = "00";
                } else if (minutosExtra>0 && minutosExtra<10) {
                    minutosExtra = '0'+minutosExtra;
                }
                if (hoursExtra <= 0) {
                    hoursExtra = "00";
                } else if (hoursExtra>0 && hoursExtra<10) {
                    hoursExtra = '0'+hoursExtra;
                }
    
                horas_ext_martes = hoursExtra+":"+minutosExtra;
    

                var segundosExtraT = segundosExtra*this.tec_martes;             
                if (segundosExtraT > 0) segundoExtTotales = segundoExtTotales+segundosExtraT;                
                var hoursExtraT = Math.floor( segundosExtraT / 3600 );
                var minutosExtraT = Math.floor( (segundosExtraT % 3600) / 60 );
                if (minutosExtraT <= 0) {
                    minutosExtraT = "00";
                } else if (minutosExtraT>0 && minutosExtraT<10) {
                    minutosExtraT = '0'+minutosExtraT;
                }
                if (hoursExtraT <= 0) {
                    hoursExtraT = "00";
                } else if (hoursExtraT>0 && hoursExtraT<10) {
                    hoursExtraT = '0'+hoursExtraT;
                }
                totalhoras_ext_martes = hoursExtraT+":"+minutosExtraT; 
                //TOTAL TRABAJADAS MARTES
                var horas_Segundos = (horast_acumuladas_martes * 3600)*this.tec_martes;
                var minutos_Segundos = (minutost_acumulados_martes * 60)*this.tec_martes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_martes = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [1] MARTES
                var horas_Segundos = (horas1_acumuladas_martes * 3600)*this.tec_martes;
                var minutos_Segundos = (minutos1_acumulados_martes * 60)*this.tec_martes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_martes = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [2] MARTES
                var horas_Segundos = (horas2_acumuladas_martes * 3600)*this.tec_martes;
                var minutos_Segundos = (minutos2_acumulados_martes * 60)*this.tec_martes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_martes = hours + ":" + minutes; 
                //TOTAL DE HORAS MARTES
                var horas_Segundos = ((horast_acumuladas_martes * 3600)+(horas1_acumuladas_martes * 3600)+(horas2_acumuladas_martes * 3600))*this.tec_martes;
                var minutos_Segundos = ((minutost_acumulados_martes * 60)+(minutos1_acumulados_martes * 60)+(minutos2_acumulados_martes * 60))*this.tec_martes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_martes = hours + ":" + minutes;  

                //MIERCOLES
                //HORAS TRABAJADAS MIERCOLES
                var horas_Segundos = horast_acumuladas_miercoles * 3600;
                var minutos_Segundos = minutost_acumulados_miercoles * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                
                var horas_Segundos = horas1_acumuladas_miercoles * 3600;
                var minutos_Segundos = minutos1_acumulados_miercoles * 60;
                var segundosstnd1 = minutos_Segundos + horas_Segundos;    
                var horas_Segundos = horas2_acumuladas_miercoles * 3600;
                var minutos_Segundos = minutos2_acumulados_miercoles * 60;
                var segundosstnd2 = minutos_Segundos + horas_Segundos; 

                segundos = segundos + segundosstnd1 + segundosstnd2;
                // segundos = segundos;
                 //SEGUNDOS EXTRA Y EFECTIVOS MIERCOLES
                var segundosExtra = segundos-limiteHorasDiarias;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= limiteHorasSemanales) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= limiteHorasSemanales) {                        
                        var difHorEfect = limiteHorasSemanales - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        segundoEfct = limiteHorasSemanales;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
                //HORAS TRABAJADAS MIERCOLES
                // segundos = segundos + segundosstnd1 + segundosstnd2
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_miercoles = hours + ":" + minutes;  
                
                //HORAS EFECTIVAS MIERCOLES
                segundosEfectivos = segundos - segundosExtra - segundosstnd1 - segundosstnd2;  
                var hoursEfectiv = Math.floor( segundosEfectivos / 3600 );
                var minutosEfectiv = Math.floor( (segundosEfectivos % 3600) / 60 );
                if (minutosEfectiv <= 0) {
                    minutosEfectiv = "00";
                } else if (minutosEfectiv>0 && minutosEfectiv<10) {
                    minutosEfectiv = '0'+minutosEfectiv;
                }
                if (hoursEfectiv <= 0) {
                    hoursEfectiv = "00";
                } else if (hoursEfectiv>0 && hoursEfectiv<10) {
                    hoursEfectiv = '0'+hoursEfectiv;
                }
                horasefect_miercoles = hoursEfectiv+":"+minutosEfectiv;
    
  
                var segundosEfectT = segundosEfectivos*this.tec_miercoles;
                if (segundosEfectT > 0) segundoEfctTotales = segundoEfctTotales+segundosEfectT;                
                var hoursEefectT = Math.floor( segundosEfectT / 3600 );
                var minutosEfectT = Math.floor( (segundosEfectT % 3600) / 60 );
                if (minutosEfectT <= 0) {
                    minutosEfectT = "00";
                } else if (minutosEfectT>0 && minutosEfectT<10) {
                    minutosEfectT = '0'+minutosEfectT;
                }
                if (hoursEefectT <= 0) {
                    hoursEefectT = "00";
                } else if (hoursEefectT>0 && hoursEefectT<10) {
                    hoursEefectT = '0'+hoursEefectT;
                }
                totalhorasefect_miercoles = hoursEefectT+":"+minutosEfectT;    
     

                //HORAS STAND BY [1] MIERCOLES
                var horas_Segundos = horas1_acumuladas_miercoles * 3600;
                var minutos_Segundos = minutos1_acumulados_miercoles * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_miercoles = hours + ":" + minutes; 
                //HORAS STAND BY [2] MIERCOLES
                var horas_Segundos = horas2_acumuladas_miercoles * 3600;
                var minutos_Segundos = minutos2_acumulados_miercoles * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_miercoles = hours + ":" + minutes;  
                //HORAS EXTRA MIERCOLES                                 
                var hoursExtra = Math.floor( segundosExtra / 3600 );
                var minutosExtra = Math.floor( (segundosExtra % 3600) / 60 );
                if (minutosExtra <= 0) {
                    minutosExtra = "00";
                } else if (minutosExtra>0 && minutosExtra<10) {
                    minutosExtra = '0'+minutosExtra;
                }
                if (hoursExtra <= 0) {
                    hoursExtra = "00";
                } else if (hoursExtra>0 && hoursExtra<10) {
                    hoursExtra = '0'+hoursExtra;
                }
    
                horas_ext_miercoles = hoursExtra+":"+minutosExtra;
    

                var segundosExtraT = segundosExtra*this.tec_miercoles;
                var segundosExtraT_Miercoles = segundosExtraT;
                if (segundosExtraT > 0) segundoExtTotales = segundoExtTotales+segundosExtraT;                
                var hoursExtraT = Math.floor( segundosExtraT / 3600 );
                var minutosExtraT = Math.floor( (segundosExtraT % 3600) / 60 );
                if (minutosExtraT <= 0) {
                    minutosExtraT = "00";
                } else if (minutosExtraT>0 && minutosExtraT<10) {
                    minutosExtraT = '0'+minutosExtraT;
                }
                if (hoursExtraT <= 0) {
                    hoursExtraT = "00";
                } else if (hoursExtraT>0 && hoursExtraT<10) {
                    hoursExtraT = '0'+hoursExtraT;
                }
                totalhoras_ext_miercoles = hoursExtraT+":"+minutosExtraT;
                //TOTAL TRABAJADAS MIERCOLES
                var horas_Segundos = (horast_acumuladas_miercoles * 3600)*this.tec_miercoles;
                var minutos_Segundos = (minutost_acumulados_miercoles * 60)*this.tec_miercoles;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_miercoles = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [1] MIERCOLES
                var horas_Segundos = (horas1_acumuladas_miercoles * 3600)*this.tec_miercoles;
                var minutos_Segundos = (minutos1_acumulados_miercoles * 60)*this.tec_miercoles;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_miercoles = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [2] MIERCOLES
                var horas_Segundos = (horas2_acumuladas_miercoles * 3600)*this.tec_miercoles;
                var minutos_Segundos = (minutos2_acumulados_miercoles * 60)*this.tec_miercoles;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_miercoles = hours + ":" + minutes; 
                //TOTAL DE HORAS MIERCOLES
                var horas_Segundos = ((horast_acumuladas_miercoles * 3600)+(horas1_acumuladas_miercoles * 3600)+(horas2_acumuladas_miercoles * 3600))*this.tec_miercoles;
                var minutos_Segundos = ((minutost_acumulados_miercoles * 60)+(minutos1_acumulados_miercoles * 60)+(minutos2_acumulados_miercoles * 60))*this.tec_miercoles;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_miercoles = hours + ":" + minutes;                  

                //JUEVES
                //HORAS TRABAJADAS JUEVES
                var horas_Segundos = horast_acumuladas_jueves * 3600;
                var minutos_Segundos = minutost_acumulados_jueves * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                
                var horas_Segundos = horas1_acumuladas_jueves * 3600;
                var minutos_Segundos = minutos1_acumulados_jueves * 60;
                var segundosstnd1 = minutos_Segundos + horas_Segundos;   
                var horas_Segundos = horas2_acumuladas_jueves * 3600;
                var minutos_Segundos = minutos2_acumulados_jueves * 60;
                var segundosstnd2 = minutos_Segundos + horas_Segundos;  

                segundos = segundos + segundosstnd1 + segundosstnd2;
                // segundos = segundos;
                 //SEGUNDOS EXTRA Y EFECTIVOS JUEVES
                var segundosExtra = segundos-limiteHorasDiarias;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= limiteHorasSemanales) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= limiteHorasSemanales) {                        
                        var difHorEfect = limiteHorasSemanales - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        segundoEfct = limiteHorasSemanales;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
                //HORAS TRABAJADAS JUEVES
                // segundos = segundos + segundosstnd1 + segundosstnd2
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_jueves = hours + ":" + minutes; 
                //HORAS EFECTIVAS JUEVES
                segundosEfectivos = segundos - segundosExtra - segundosstnd1 - segundosstnd2;  
                var hoursEfectiv = Math.floor( segundosEfectivos / 3600 );
                var minutosEfectiv = Math.floor( (segundosEfectivos % 3600) / 60 );
                if (minutosEfectiv <= 0) {
                    minutosEfectiv = "00";
                } else if (minutosEfectiv>0 && minutosEfectiv<10) {
                    minutosEfectiv = '0'+minutosEfectiv;
                }
                if (hoursEfectiv <= 0) {
                    hoursEfectiv = "00";
                } else if (hoursEfectiv>0 && hoursEfectiv<10) {
                    hoursEfectiv = '0'+hoursEfectiv;
                }
                horasefect_jueves = hoursEfectiv+":"+minutosEfectiv;
    
  
                var segundosEfectT = segundosEfectivos*this.tec_jueves;
                if (segundosEfectT > 0) segundoEfctTotales = segundoEfctTotales+segundosEfectT;                
                var hoursEefectT = Math.floor( segundosEfectT / 3600 );
                var minutosEfectT = Math.floor( (segundosEfectT % 3600) / 60 );
                if (minutosEfectT <= 0) {
                    minutosEfectT = "00";
                } else if (minutosEfectT>0 && minutosEfectT<10) {
                    minutosEfectT = '0'+minutosEfectT;
                }
                if (hoursEefectT <= 0) {
                    hoursEefectT = "00";
                } else if (hoursEefectT>0 && hoursEefectT<10) {
                    hoursEefectT = '0'+hoursEefectT;
                }
                totalhorasefect_jueves = hoursEefectT+":"+minutosEfectT;    
    
                //HORAS STAND BY [1] JUEVES
                var horas_Segundos = horas1_acumuladas_jueves * 3600;
                var minutos_Segundos = minutos1_acumulados_jueves * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_jueves = hours + ":" + minutes; 
                //HORAS STAND BY [2] JUEVES
                var horas_Segundos = horas2_acumuladas_jueves * 3600;
                var minutos_Segundos = minutos2_acumulados_jueves * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_jueves = hours + ":" + minutes;  
                //HORAS EXTRA JUEVES                                  
                var hoursExtra = Math.floor( segundosExtra / 3600 );
                var minutosExtra = Math.floor( (segundosExtra % 3600) / 60 );
                if (minutosExtra <= 0) {
                    minutosExtra = "00";
                } else if (minutosExtra>0 && minutosExtra<10) {
                    minutosExtra = '0'+minutosExtra;
                }
                if (hoursExtra <= 0) {
                    hoursExtra = "00";
                } else if (hoursExtra>0 && hoursExtra<10) {
                    hoursExtra = '0'+hoursExtra;
                }
    
                const WHAJueves = this.SumatoriaHorasTrabajadas( [ horast_lunes, horast_martes, horast_miercoles, horast_jueves ] );
                const SBHAJueves = this.SumatoriaHorasTrabajadas( [ horas1_jueves, horas2_jueves ] );
    
                if ( !this.RestaDeHoras("47:30", WHAJueves ) ){
                    console.log("Ya se sobrepasarn las horas semanales");
                }else{
                    console.log( "Aun no se sobrepasan las horas" );
                }
                
                horas_ext_jueves = hoursExtra+":"+minutosExtra;
    

                var segundosExtraT = segundosExtra*this.tec_jueves;
                var segundosExtraT_Jueves = segundosExtraT;
                if (segundosExtraT > 0) segundoExtTotales = segundoExtTotales+segundosExtraT;                
                var hoursExtraT = Math.floor( segundosExtraT / 3600 );
                var minutosExtraT = Math.floor( (segundosExtraT % 3600) / 60 );
                if (minutosExtraT <= 0) {
                    minutosExtraT = "00";
                } else if (minutosExtraT>0 && minutosExtraT<10) {
                    minutosExtraT = '0'+minutosExtraT;
                }
                if (hoursExtraT <= 0) {
                    hoursExtraT = "00";
                } else if (hoursExtraT>0 && hoursExtraT<10) {
                    hoursExtraT = '0'+hoursExtraT;
                }
                totalhoras_ext_jueves = hoursExtraT+":"+minutosExtraT;
                //TOTAL TRABAJADAS JUEVES
                var horas_Segundos = (horast_acumuladas_jueves * 3600)*this.tec_jueves;
                var minutos_Segundos = (minutost_acumulados_jueves * 60)*this.tec_jueves;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_jueves = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [1] JUEVES
                var horas_Segundos = (horas1_acumuladas_jueves * 3600)*this.tec_jueves;
                var minutos_Segundos = (minutos1_acumulados_jueves * 60)*this.tec_jueves;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_jueves = hours + ":" + minutes; 
                //TOTAL HORAS STAND BY [2] JUEVES
                var horas_Segundos = (horas2_acumuladas_jueves * 3600)*this.tec_jueves;
                var minutos_Segundos = (minutos2_acumulados_jueves * 60)*this.tec_jueves;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_jueves = hours + ":" + minutes; 
                //TOTAL DE HORAS JUEVES
                var horas_Segundos = ((horast_acumuladas_jueves * 3600)+(horas1_acumuladas_jueves * 3600)+(horas2_acumuladas_jueves * 3600))*this.tec_jueves;
                var minutos_Segundos = ((minutost_acumulados_jueves * 60)+(minutos1_acumulados_jueves * 60)+(minutos2_acumulados_jueves * 60))*this.tec_jueves;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_jueves = hours + ":" + minutes;  

                //VIERNES
                //HORAS TRABAJADAS VIERNES
                var horas_Segundos = horast_acumuladas_viernes * 3600;
                var minutos_Segundos = minutost_acumulados_viernes * 60;
                var segundos = minutos_Segundos + horas_Segundos;                  

                var horas_Segundos = horas1_acumuladas_viernes * 3600;
                var minutos_Segundos = minutos1_acumulados_viernes * 60;
                var segundosstnd1 = minutos_Segundos + horas_Segundos;  
                var horas_Segundos = horas2_acumuladas_viernes * 3600;
                var minutos_Segundos = minutos2_acumulados_viernes * 60;
                var segundosstnd2 = minutos_Segundos + horas_Segundos;  

                segundos = segundos + segundosstnd1 + segundosstnd2;
                // segundos = segundos;
                 //SEGUNDOS EXTRA Y EFECTIVOS VIERNES
                var segundosExtra = segundos-limiteHorasDiarias;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= limiteHorasSemanales) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                    this.flagHorasAlcanzadas = 1;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= limiteHorasSemanales) {                        
                        var difHorEfect = limiteHorasSemanales - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        segundoEfct = limiteHorasSemanales;
                        this.flagHorasAlcanzadas = 1;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
                //HORAS TRABAJADAS VIERNES
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_viernes = hours + ":" + minutes; 
                //HORAS EFECTIVAS VIERNES
                segundosEfectivos = segundos - segundosExtra - segundosstnd1 - segundosstnd2;   
                var hoursEfectiv = Math.floor( segundosEfectivos / 3600 );
                var minutosEfectiv = Math.floor( (segundosEfectivos % 3600) / 60 );
                if (minutosEfectiv <= 0) {
                    minutosEfectiv = "00";
                } else if (minutosEfectiv>0 && minutosEfectiv<10) {
                    minutosEfectiv = '0'+minutosEfectiv;
                }
                if (hoursEfectiv <= 0) {
                    hoursEfectiv = "00";
                } else if (hoursEfectiv>0 && hoursEfectiv<10) {
                    hoursEfectiv = '0'+hoursEfectiv;
                }
                horasefect_viernes = hoursEfectiv+":"+minutosEfectiv;
    
  
                var segundosEfectT = segundosEfectivos*this.tec_viernes;
                if (segundosEfectT > 0) segundoEfctTotales = segundoEfctTotales+segundosEfectT;                
                var hoursEefectT = Math.floor( segundosEfectT / 3600 );
                var minutosEfectT = Math.floor( (segundosEfectT % 3600) / 60 );
                if (minutosEfectT <= 0) {
                    minutosEfectT = "00";
                } else if (minutosEfectT>0 && minutosEfectT<10) {
                    minutosEfectT = '0'+minutosEfectT;
                }
                if (hoursEefectT <= 0) {
                    hoursEefectT = "00";
                } else if (hoursEefectT>0 && hoursEefectT<10) {
                    hoursEefectT = '0'+hoursEefectT;
                }
                totalhorasefect_viernes = hoursEefectT+":"+minutosEfectT;    
    
                //HORAS STAND BY [1] VIERNES
                var horas_Segundos = horas1_acumuladas_viernes * 3600;
                var minutos_Segundos = minutos1_acumulados_viernes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_viernes = hours + ":" + minutes; 
                //HORAS STAND BY [2] VIERNES
                var horas_Segundos = horas2_acumuladas_viernes * 3600;
                var minutos_Segundos = minutos2_acumulados_viernes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_viernes = hours + ":" + minutes;  
                //HORAS EXTRA VIERNES                                   
                var hoursExtra = Math.floor( segundosExtra / 3600 );
                var minutosExtra = Math.floor( (segundosExtra % 3600) / 60 );
                if ( minutosExtra <= 0 ) {
                    minutosExtra = "00";
                } else if ( minutosExtra > 0 && minutosExtra < 10 ) {
                    minutosExtra = '0' + minutosExtra;
                }
                if ( hoursExtra <= 0 ) {
                    hoursExtra = "00";
                } else if ( hoursExtra > 0 && hoursExtra < 10 ) {
                    hoursExtra = '0' + hoursExtra;
                }
    
                horas_ext_viernes = hoursExtra + ":" + minutosExtra;
    

                var segundosExtraT = segundosExtra*this.tec_viernes;
                var segundosExtraT_Viernes = segundosExtraT;
                if (segundosExtraT > 0) segundoExtTotales = segundoExtTotales+segundosExtraT;                
                var hoursExtraT = Math.floor( segundosExtraT / 3600 );
                var minutosExtraT = Math.floor( (segundosExtraT % 3600) / 60 );
                if (minutosExtraT <= 0) {
                    minutosExtraT = "00";
                } else if (minutosExtraT>0 && minutosExtraT<10) {
                    minutosExtraT = '0'+minutosExtraT;
                }
                if (hoursExtraT <= 0) {
                    hoursExtraT = "00";
                } else if (hoursExtraT>0 && hoursExtraT<10) {
                    hoursExtraT = '0'+hoursExtraT;
                }
                totalhoras_ext_viernes = hoursExtraT+":"+minutosExtraT;
                //TOTAL TRABAJADAS VIERNES
                var horas_Segundos = (horast_acumuladas_viernes * 3600)*this.tec_viernes;
                var minutos_Segundos = (minutost_acumulados_viernes * 60)*this.tec_viernes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_viernes = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [1] VIERNES
                var horas_Segundos = (horas1_acumuladas_viernes * 3600)*this.tec_viernes;
                var minutos_Segundos = (minutos1_acumulados_viernes * 60)*this.tec_viernes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_viernes = hours + ":" + minutes; 
                //TOTAL HORAS STAND BY [2] VIERNES
                var horas_Segundos = (horas2_acumuladas_viernes * 3600)*this.tec_viernes;
                var minutos_Segundos = (minutos2_acumulados_viernes * 60)*this.tec_viernes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_viernes = hours + ":" + minutes; 
                //TOTAL DE HORAS VIERNES
                var horas_Segundos = ((horast_acumuladas_viernes * 3600)+(horas1_acumuladas_viernes * 3600)+(horas2_acumuladas_viernes * 3600))*this.tec_viernes;
                var minutos_Segundos = ((minutost_acumulados_viernes * 60)+(minutos1_acumulados_viernes * 60)+(minutos2_acumulados_viernes * 60))*this.tec_viernes;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_viernes = hours + ":" + minutes; 

                //SABADO
                //HORAS TRABAJADAS SABADO
                var horas_Segundos = horast_acumuladas_sabado * 3600;
                var minutos_Segundos = minutost_acumulados_sabado * 60;
                var segundos = minutos_Segundos + horas_Segundos;                  

                var horas_Segundos = horas1_acumuladas_sabado * 3600;
                var minutos_Segundos = minutos1_acumulados_sabado * 60;
                var segundosstnd1 = minutos_Segundos + horas_Segundos;   
                var horas_Segundos = horas2_acumuladas_sabado * 3600;
                var minutos_Segundos = minutos2_acumulados_sabado * 60;
                var segundosstnd2 = minutos_Segundos + horas_Segundos;  

                // segundos = segundos + segundosstnd1 + segundosstnd2;
                // segundos = segundos;
                if( segundoEfct >= limiteHorasSemanales ){
                    segundos = segundos;
                } else{
                    segundos = segundos + segundosstnd1 + segundosstnd2;
                }
                 //SEGUNDOS EXTRA Y EFECTIVOS SABADO
                var segundosExtra = segundos-limiteHorasDiarias;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                
                if (segundoEfct >= limiteHorasSemanales) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= limiteHorasSemanales) {                        
                        var difHorEfect = limiteHorasSemanales - segundoEfct;
            
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
            
                        segundoEfct = limiteHorasSemanales;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
                //HORAS TRABAJADAS SABADO
                if( segundoEfct >= limiteHorasSemanales ){
                    if( this.flagHorasAlcanzadas == 0 ){
                        segundos = segundos + segundosstnd1 + segundosstnd2 - 5400
                        this.flagHorasAlcanzadas = 1;
                    } else {
                        segundos = segundos + segundosstnd1 + segundosstnd2
                    }
                }
                // segundos = segundos + segundosstnd1 + segundosstnd2;
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_sabado = hours + ":" + minutes; 
                //HORAS EFECTIVAS SABADO
                segundosEfectivos = 0;
                segundosExtra = segundos;
                var hoursEfectiv = Math.floor( segundosEfectivos / 3600 );
                var minutosEfectiv = Math.floor( (segundosEfectivos % 3600) / 60 );
                if (minutosEfectiv <= 0) {
                    minutosEfectiv = "00";
                } else if (minutosEfectiv>0 && minutosEfectiv<10) {
                    minutosEfectiv = '0'+minutosEfectiv;
                }
                if (hoursEfectiv <= 0) {
                    hoursEfectiv = "00";
                } else if (hoursEfectiv>0 && hoursEfectiv<10) {
                    hoursEfectiv = '0'+hoursEfectiv;
                }
                horasefect_sabado = hoursEfectiv+":"+minutosEfectiv;
    
  
                var segundosEfectT = segundosEfectivos*this.tec_sabado;
                if (segundosEfectT > 0) segundoEfctTotales = segundoEfctTotales+segundosEfectT;                
                var hoursEefectT = Math.floor( segundosEfectT / 3600 );
                var minutosEfectT = Math.floor( (segundosEfectT % 3600) / 60 );
                if (minutosEfectT <= 0) {
                    minutosEfectT = "00";
                } else if (minutosEfectT>0 && minutosEfectT<10) {
                    minutosEfectT = '0'+minutosEfectT;
                }
                if (hoursEefectT <= 0) {
                    hoursEefectT = "00";
                } else if (hoursEefectT>0 && hoursEefectT<10) {
                    hoursEefectT = '0'+hoursEefectT;
                }
                totalhorasefect_sabado = hoursEefectT+":"+minutosEfectT;    
    
                //HORAS STAND BY [1] SABADO
                var horas_Segundos = horas1_acumuladas_sabado * 3600;
                var minutos_Segundos = minutos1_acumulados_sabado * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_sabado = hours + ":" + minutes; 
                //HORAS STAND BY [2] SABADO
                var horas_Segundos = horas2_acumuladas_sabado * 3600;
                var minutos_Segundos = minutos2_acumulados_sabado * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_sabado = hours + ":" + minutes;  
                //HORAS EXTRA SABADO                               
                var hoursExtra = Math.floor( segundosExtra / 3600 );
                var minutosExtra = Math.floor( (segundosExtra % 3600) / 60 );
                if (minutosExtra <= 0) {
                    minutosExtra = "00";
                } else if (minutosExtra>0 && minutosExtra<10) {
                    minutosExtra = '0'+minutosExtra;
                }
                if (hoursExtra <= 0) {
                    hoursExtra = "00";
                } else if (hoursExtra>0 && hoursExtra<10) {
                    hoursExtra = '0'+hoursExtra;
                }
    
                horas_ext_sabado = hoursExtra+":"+minutosExtra;
    

                var segundosExtraT = segundosExtra*this.tec_sabado;
                if (segundosExtraT > 0) segundoExtTotales = segundoExtTotales+segundosExtraT;                
                var hoursExtraT = Math.floor( segundosExtraT / 3600 );
                var minutosExtraT = Math.floor( (segundosExtraT % 3600) / 60 );
                if (minutosExtraT <= 0) {
                    minutosExtraT = "00";
                } else if (minutosExtraT>0 && minutosExtraT<10) {
                    minutosExtraT = '0'+minutosExtraT;
                }
                if (hoursExtraT <= 0) {
                    hoursExtraT = "00";
                } else if (hoursExtraT>0 && hoursExtraT<10) {
                    hoursExtraT = '0'+hoursExtraT;
                }
                totalhoras_ext_sabado = hoursExtraT+":"+minutosExtraT;
                //TOTAL TRABAJADAS SABADO
                var horas_Segundos = (horast_acumuladas_sabado * 3600)*this.tec_sabado;
                var minutos_Segundos = (minutost_acumulados_sabado * 60)*this.tec_sabado;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_sabado = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [1] SABADO
                var horas_Segundos = (horas1_acumuladas_sabado * 3600)*this.tec_sabado;
                var minutos_Segundos = (minutos1_acumulados_sabado * 60)*this.tec_sabado;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_sabado = hours + ":" + minutes; 
                //TOTAL HORAS STAND BY [2] SABADO
                var horas_Segundos = (horas2_acumuladas_sabado * 3600)*this.tec_sabado;
                var minutos_Segundos = (minutos2_acumulados_sabado * 60)*this.tec_sabado;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_sabado = hours + ":" + minutes; 
                //TOTAL DE HORAS SABADO
                var horas_Segundos = ((horast_acumuladas_sabado * 3600)+(horas1_acumuladas_sabado * 3600)+(horas2_acumuladas_sabado * 3600))*this.tec_sabado;
                var minutos_Segundos = ((minutost_acumulados_sabado * 60)+(minutos1_acumulados_sabado * 60)+(minutos2_acumulados_sabado * 60))*this.tec_sabado;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_sabado = hours + ":" + minutes; 

                //DOMINGO
                //HORAS TRABAJADAS DOMINGO
                var horas_Segundos = horast_acumuladas_domingo * 3600;
                var minutos_Segundos = minutost_acumulados_domingo * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var segundos_crudos_domingo = segundos; // base sin límites ni ajustes
                
                var horas_Segundos = horas1_acumuladas_domingo * 3600;
                var minutos_Segundos = minutos1_acumulados_domingo * 60;
                var segundosstnd1 = minutos_Segundos + horas_Segundos;
                var horas_Segundos = horas2_acumuladas_domingo * 3600;
                var minutos_Segundos = minutos2_acumulados_domingo * 60;
                var segundosstnd2 = minutos_Segundos + horas_Segundos;

                // segundos = segundos + segundosstnd1 + segundosstnd2;
                // segundos = segundos;
                if( segundoEfct >= limiteHorasSemanales ){
                    segundos = segundos;
                } else{
                    segundos = segundos + segundosstnd1 + segundosstnd2;
                }
                 //SEGUNDOS EXTRA Y EFECTIVOS DOMINGO
                var segundosExtra = segundos-limiteHorasDiarias;
                 if (segundosExtra > 0) {
                     var segundosEfectivos = segundos - segundosExtra;
                 } else {
                     var segundosEfectivos = segundos;
                     segundosExtra=0;
                 } 
                 if (segundoEfct >= limiteHorasSemanales) {
                     segundosExtra = segundos;
                     segundosEfectivos = segundos - segundosExtra;
                 } else {
                     if ((segundoEfct+segundosEfectivos) >= limiteHorasSemanales) {                        
                         var difHorEfect = limiteHorasSemanales - segundoEfct;
                         segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                         segundoEfct = limiteHorasSemanales;
                     } else {
                         segundoEfct = segundoEfct + segundosEfectivos;
                     }
                 }
                //HORAS TRABAJADAS DOMINGO
                if( segundoEfct >= limiteHorasSemanales ){
                    if( this.flagHorasAlcanzadas == 0 ){
                        segundos = segundos + segundosstnd1 + segundosstnd2 - 5400
                        this.flagHorasAlcanzadas = 1;
                    } else {
                        segundos = segundos + segundosstnd1 + segundosstnd2
                    }
                } 
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
               horast_domingo = hours + ":" + minutes; 
               var segundos_trabajados_domingo = segundos;
                //HORAS EFECTIVAS DOMINGO
                segundosEfectivos = 0;
                segundosExtra = segundos;
                var hoursEfectiv = Math.floor( segundosEfectivos / 3600 );
                var minutosEfectiv = Math.floor( (segundosEfectivos % 3600) / 60 );
                if (minutosEfectiv <= 0) {
                    minutosEfectiv = "00";
                } else if (minutosEfectiv>0 && minutosEfectiv<10) {
                    minutosEfectiv = '0'+minutosEfectiv;
                }
                if (hoursEfectiv <= 0) {
                    hoursEfectiv = "00";
                } else if (hoursEfectiv>0 && hoursEfectiv<10) {
                    hoursEfectiv = '0'+hoursEfectiv;
                }
                horasefect_domingo = hoursEfectiv+":"+minutosEfectiv;
    
  
                var segundosEfectT = segundosEfectivos*this.tec_domingo;
                if (segundosEfectT > 0) segundoEfctTotales = segundoEfctTotales+segundosEfectT;                
                var hoursEefectT = Math.floor( segundosEfectT / 3600 );
                var minutosEfectT = Math.floor( (segundosEfectT % 3600) / 60 );
                if (minutosEfectT <= 0) {
                    minutosEfectT = "00";
                } else if (minutosEfectT>0 && minutosEfectT<10) {
                    minutosEfectT = '0'+minutosEfectT;
                }
                if (hoursEefectT <= 0) {
                    hoursEefectT = "00";
                } else if (hoursEefectT>0 && hoursEefectT<10) {
                    hoursEefectT = '0'+hoursEefectT;
                }
                totalhorasefect_domingo = hoursEefectT+":"+minutosEfectT;    
    
                
                //HORAS STAND BY [1] DOMINGO
                var horas_Segundos = horas1_acumuladas_domingo * 3600;
                var minutos_Segundos = minutos1_acumulados_domingo * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_domingo = hours + ":" + minutes; 
                //HORAS STAND BY [2] DOMINGO
                var horas_Segundos = horas2_acumuladas_domingo * 3600;
                var minutos_Segundos = minutos2_acumulados_domingo * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_domingo = hours + ":" + minutes;  
               //HORAS EXTRA DOMINGO                
               var hoursExtra = Math.floor( segundos_crudos_domingo / 3600 );
               var minutosExtra = Math.floor( (segundos_crudos_domingo % 3600) / 60 );
                if (minutosExtra <= 0) {
                    minutosExtra = "00";
                } else if (minutosExtra>0 && minutosExtra<10) {
                    minutosExtra = '0'+minutosExtra;
                }
                if (hoursExtra <= 0) {
                    hoursExtra = "00";
                } else if (hoursExtra>0 && hoursExtra<10) {
                    hoursExtra = '0'+hoursExtra;
                }
        
               horas_ext_domingo = hoursExtra+":"+minutosExtra;
    

                var segundosExtraT = segundos_crudos_domingo*this.tec_domingo;
                if (segundosExtraT > 0) segundoExtTotales = segundoExtTotales+segundosExtraT;                
                var hoursExtraT = Math.floor( segundosExtraT / 3600 );
                var minutosExtraT = Math.floor( (segundosExtraT % 3600) / 60 );
                if (minutosExtraT <= 0) {
                    minutosExtraT = "00";
                } else if (minutosExtraT>0 && minutosExtraT<10) {
                    minutosExtraT = '0'+minutosExtraT;
                }
                if (hoursExtraT <= 0) {
                    hoursExtraT = "00";
                } else if (hoursExtraT>0 && hoursExtraT<10) {
                    hoursExtraT = '0'+hoursExtraT;
                }
                totalhoras_ext_domingo = hoursExtraT+":"+minutosExtraT;
                //TOTAL TRABAJADAS DOMINGO
                var horas_Segundos = (horast_acumuladas_domingo * 3600)*this.tec_domingo;
                var minutos_Segundos = (minutost_acumulados_domingo * 60)*this.tec_domingo;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_domingo = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [1] DOMINGO
                var horas_Segundos = (horas1_acumuladas_domingo * 3600)*this.tec_domingo;
                var minutos_Segundos = (minutos1_acumulados_domingo * 60)*this.tec_domingo;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_domingo = hours + ":" + minutes; 
                //TOTAL HORAS STAND BY [2] DOMINGO
                var horas_Segundos = (horas2_acumuladas_domingo * 3600)*this.tec_domingo;
                var minutos_Segundos = (minutos2_acumulados_domingo * 60)*this.tec_domingo;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_domingo = hours + ":" + minutes; 
                //TOTAL DE HORAS DOMINGO
                var horas_Segundos = ((horast_acumuladas_domingo * 3600)+(horas1_acumuladas_domingo * 3600)+(horas2_acumuladas_domingo * 3600))*this.tec_domingo;
                var minutos_Segundos = ((minutost_acumulados_domingo * 60)+(minutos1_acumulados_domingo * 60)+(minutos2_acumulados_domingo * 60))*this.tec_domingo;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_domingo = hours + ":" + minutes; 

                //TOTALES
                //TOTAL DE HORAS TRABAJADAS
                var horas_Segundos = ((horast_acumuladas_lunes * 3600)*this.tec_lunes)+((horast_acumuladas_martes * 3600)*this.tec_martes)+((horast_acumuladas_miercoles * 3600)*this.tec_miercoles)+((horast_acumuladas_jueves * 3600)*this.tec_jueves)+((horast_acumuladas_viernes * 3600)*this.tec_viernes)+((horast_acumuladas_sabado * 3600)*this.tec_sabado)+((horast_acumuladas_domingo * 3600)*this.tec_domingo);
                var minutos_Segundos = ((minutost_acumulados_lunes * 60)*this.tec_lunes)+((minutost_acumulados_martes * 60)*this.tec_martes)+((minutost_acumulados_miercoles * 60)*this.tec_miercoles)+((minutost_acumulados_jueves * 60)*this.tec_jueves)+((minutost_acumulados_viernes * 60)*this.tec_viernes)+((minutost_acumulados_sabado * 60)*this.tec_sabado)+((minutost_acumulados_domingo * 60)*this.tec_domingo);
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                ttotalht = hours + ":" + minutes; 
                //TOTAL DE HORAS EXTRA                
                var hours = Math.floor( segundoExtTotales / 3600 );
                var minutes = Math.floor( (segundoExtTotales % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours = hours < 10 ? '0' + hours : hours;
                ttotalhext = hours + ":" + minutes;    
                //TOTAL DE HORAS EFECTIVAS                
                var hours = Math.floor( segundoEfctTotales / 3600 );
                var minutes = Math.floor( (segundoEfctTotales % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours = hours < 10 ? '0' + hours : hours;
                ttotalefec = hours + ":" + minutes;     
    
                //TOTAL DE HORAS STAND BY [1]
                var horas_Segundos = ((horas1_acumuladas_lunes * 3600)*this.tec_lunes)+((horas1_acumuladas_martes * 3600)*this.tec_martes)+((horas1_acumuladas_miercoles * 3600)*this.tec_miercoles)+((horas1_acumuladas_jueves * 3600)*this.tec_jueves)+((horas1_acumuladas_viernes * 3600)*this.tec_viernes)+((horas1_acumuladas_sabado * 3600)*this.tec_sabado)+((horas1_acumuladas_domingo * 3600)*this.tec_domingo);
                var minutos_Segundos = ((minutos1_acumulados_lunes * 60)*this.tec_lunes)+((minutos1_acumulados_martes * 60)*this.tec_martes)+((minutos1_acumulados_miercoles * 60)*this.tec_miercoles)+((minutos1_acumulados_jueves * 60)*this.tec_jueves)+((minutos1_acumulados_viernes * 60)*this.tec_viernes)+((minutos1_acumulados_sabado * 60)*this.tec_sabado)+((minutos1_acumulados_domingo * 60)*this.tec_domingo);
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                ttotalh1 = hours + ":" + minutes;
                //TOTAL DE HORAS STAND BY [2]
                var horas_Segundos = ((horas2_acumuladas_lunes * 3600)*this.tec_lunes)+((horas2_acumuladas_martes * 3600)*this.tec_martes)+((horas2_acumuladas_miercoles * 3600)*this.tec_miercoles)+((horas2_acumuladas_jueves * 3600)*this.tec_jueves)+((horas2_acumuladas_viernes * 3600)*this.tec_viernes)+((horas2_acumuladas_sabado * 3600)*this.tec_sabado)+((horas2_acumuladas_domingo * 3600)*this.tec_domingo);
                var minutos_Segundos = ((minutos2_acumulados_lunes * 60)*this.tec_lunes)+((minutos2_acumulados_martes * 60)*this.tec_martes)+((minutos2_acumulados_miercoles * 60)*this.tec_miercoles)+((minutos2_acumulados_jueves * 60)*this.tec_jueves)+((minutos2_acumulados_viernes * 60)*this.tec_viernes)+((minutos2_acumulados_sabado * 60)*this.tec_sabado)+((minutos2_acumulados_domingo * 60)*this.tec_domingo);
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                ttotalh2 = hours + ":" + minutes;
                //TOTAL DE HORAS TOTAL
                var horas_Segundos = (((horast_acumuladas_lunes * 3600)+(horas1_acumuladas_lunes * 3600)+(horas2_acumuladas_lunes * 3600))*this.tec_lunes)+(((horast_acumuladas_martes * 3600)+(horas1_acumuladas_martes * 3600)+(horas2_acumuladas_martes * 3600))*this.tec_martes)+(((horast_acumuladas_miercoles * 3600)+(horas1_acumuladas_miercoles * 3600)+(horas2_acumuladas_miercoles * 3600))*this.tec_miercoles)+(((horast_acumuladas_jueves * 3600)+(horas1_acumuladas_jueves * 3600)+(horas2_acumuladas_jueves * 3600))*this.tec_jueves)+(((horast_acumuladas_viernes * 3600)+(horas1_acumuladas_viernes * 3600)+(horas2_acumuladas_viernes * 3600))*this.tec_viernes)+(((horast_acumuladas_sabado * 3600)+(horas1_acumuladas_sabado * 3600)+(horas2_acumuladas_sabado * 3600))*this.tec_sabado)+(((horast_acumuladas_domingo * 3600)+(horas1_acumuladas_domingo * 3600)+(horas2_acumuladas_domingo * 3600))*this.tec_domingo);
                var minutos_Segundos = (((minutost_acumulados_lunes * 60)+(minutos1_acumulados_lunes * 60)+(minutos2_acumulados_lunes * 60))*this.tec_lunes)+(((minutost_acumulados_martes * 60)+(minutos1_acumulados_martes * 60)+(minutos2_acumulados_martes * 60))*this.tec_martes)+(((minutost_acumulados_miercoles * 60)+(minutos1_acumulados_miercoles * 60)+(minutos2_acumulados_miercoles * 60))*this.tec_miercoles)+(((minutost_acumulados_jueves * 60)+(minutos1_acumulados_jueves * 60)+(minutos2_acumulados_jueves * 60))*this.tec_jueves)+(((minutost_acumulados_viernes * 60)+(minutos1_acumulados_viernes * 60)+(minutos2_acumulados_viernes * 60))*this.tec_viernes)+(((minutost_acumulados_sabado * 60)+(minutos1_acumulados_sabado * 60)+(minutos2_acumulados_sabado * 60))*this.tec_sabado)+(((minutost_acumulados_domingo * 60)+(minutos1_acumulados_domingo * 60)+(minutos2_acumulados_domingo * 60))*this.tec_domingo);
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                ttotalhoras = hours + ":" + minutes;                                                                                                                                                                 

            //VALIDACION VARIABLES LUNES 
            fecha_lunes = fecha_lunes == "undefined" || fecha_lunes == undefined || fecha_lunes == ""? this.dias_semana[0] : fecha_lunes;
            wtg_lunes = wtg_lunes == "undefined" || wtg_lunes == undefined || wtg_lunes == "" ? "-" : wtg_lunes;
                if(wtg_lunes!="-"){
                wtg_lunes = wtg_lunes.filter((item,index)=>{
                  return wtg_lunes.indexOf(item) === index;
                })}
                if(wtg_lunes.toString().charAt(0)==","){
                    wtg_lunes = wtg_lunes.slice(1)
                }
            tecnicos_lunes = tecnicos_lunes == "undefined" || tecnicos_lunes == undefined || tecnicos_lunes == "0"? "" : tecnicos_lunes;
            //VALIDACION VARIABLES MARTES  
            fecha_martes = fecha_martes == "undefined" || fecha_martes == undefined || fecha_martes == "" ? this.dias_semana[1]  : fecha_martes;
            wtg_martes = wtg_martes == "undefined" || wtg_martes == undefined || wtg_martes == "" ? "-" : wtg_martes;
                if(wtg_martes!="-"){
                wtg_martes = wtg_martes.filter((item,index)=>{
                  return wtg_martes.indexOf(item) === index;
                })} 
                if(wtg_martes.toString().charAt(0)==","){
                    wtg_martes = wtg_martes.slice(1)
                }                           
            tecnicos_martes = tecnicos_martes == "undefined" || tecnicos_martes == undefined || tecnicos_martes == "0"? "" : tecnicos_martes;
            //VALIDACION VARIABLES MIERCOLES 
            fecha_miercoles = fecha_miercoles == "undefined" || fecha_miercoles == undefined || fecha_miercoles == "" ? this.dias_semana[2]  : fecha_miercoles;
            wtg_miercoles = wtg_miercoles == "undefined" || wtg_miercoles == undefined || wtg_miercoles == "" ? "-" : wtg_miercoles;
                if(wtg_miercoles!="-"){                
                wtg_miercoles = wtg_miercoles.filter((item,index)=>{
                  return wtg_miercoles.indexOf(item) === index;
                })}  
                if(wtg_miercoles.toString().charAt(0)==","){
                    wtg_miercoles = wtg_miercoles.slice(1)
                }                          
            tecnicos_miercoles = tecnicos_miercoles == "undefined" || tecnicos_miercoles == undefined || tecnicos_miercoles == "0"? "" : tecnicos_miercoles;
            //VALIDACION VARIABLES JUEVES
            fecha_jueves = fecha_jueves == "undefined" || fecha_jueves == undefined || fecha_jueves == "" ? this.dias_semana[3]  : fecha_jueves;
            wtg_jueves = wtg_jueves == "undefined" || wtg_jueves == undefined || wtg_jueves == "" ? "-" : wtg_jueves;
                if(wtg_jueves!="-"){                
                wtg_jueves = wtg_jueves.filter((item,index)=>{
                  return wtg_jueves.indexOf(item) === index;
                })}   
                if(wtg_jueves.toString().charAt(0)==","){
                    wtg_jueves = wtg_jueves.slice(1)
                }                            
            tecnicos_jueves = tecnicos_jueves == "undefined" || tecnicos_jueves == undefined || tecnicos_jueves == "0"? "" : tecnicos_jueves;            
            //VALIDACION VARIABLES VIERNES  
            fecha_viernes = fecha_viernes == "undefined" || fecha_viernes == undefined || fecha_viernes == "" ? this.dias_semana[4]  : fecha_viernes;
            wtg_viernes = wtg_viernes == "undefined" || wtg_viernes == undefined || wtg_viernes == "" ? "-" : wtg_viernes;
                if(wtg_viernes!="-"){                
                wtg_viernes = wtg_viernes.filter((item,index)=>{
                  return wtg_viernes.indexOf(item) === index;
                })}     
                if(wtg_viernes.toString().charAt(0)==","){
                    wtg_viernes = wtg_viernes.slice(1)
                }                         
            tecnicos_viernes = tecnicos_viernes == "undefined" || tecnicos_viernes == undefined || tecnicos_viernes == "0"? "" : tecnicos_viernes;
            //VALIDACION VARIABLES SABADO 
            fecha_sabado = fecha_sabado == "undefined" || fecha_sabado == undefined || fecha_sabado == "" ? this.dias_semana[5]  : fecha_sabado;
            wtg_sabado = wtg_sabado == "undefined" || wtg_sabado == undefined || wtg_sabado == "" ? "-" : wtg_sabado;
                if(wtg_sabado!="-"){                
                wtg_sabado = wtg_sabado.filter((item,index)=>{
                  return wtg_sabado.indexOf(item) === index;
                })}   
                if(wtg_sabado.toString().charAt(0)==","){
                    wtg_sabado = wtg_sabado.slice(1)
                }                             
            tecnicos_sabado = tecnicos_sabado == "undefined" || tecnicos_sabado == undefined || tecnicos_sabado == "0"? "" : tecnicos_sabado;            
            //VALIDACION VARIABLES DOMINGO  
            fecha_domingo = fecha_domingo == "undefined" || fecha_domingo == undefined || fecha_domingo == "" ? this.dias_semana[6]  : fecha_domingo;
            wtg_domingo = wtg_domingo == "undefined" || wtg_domingo == undefined || wtg_domingo == "" ? "-" : wtg_domingo;
                if(wtg_domingo!="-"){                
                wtg_domingo = wtg_domingo.filter((item,index)=>{
                  return wtg_domingo.indexOf(item) === index;
                })} 
                if(wtg_domingo.toString().charAt(0)==","){
                    wtg_domingo = wtg_domingo.slice(1)
                }                            
            tecnicos_domingo = tecnicos_domingo == "undefined" || tecnicos_domingo == undefined || tecnicos_domingo == "0"? "" : tecnicos_domingo;


            
            // INFORMACION CALCULADA FUERA DE ESTA FUNCION DE EL REPORTE SEMANAL
            const { REPORTE_SEMANAL:{ REPORTES_DIARIOS_DE_LA_SEMANA , TOTALES } } = this.reporteSemanalInforme;
            let reporte = /* html */`
        <div class="reporte" style="font-family: 'Arial Narrow', Arial, sans-serif;">
        <table>
            <tr>
                <th  rowspan="4"> <img style="width:70px; aspect-ratio: 1/1; object-fit: contain;" src="${this.logo_empresa}" alt=""></th>
                <th rowspan="2" colspan="2" class="title"> SISTEMA DE GESTIÓN INTEGRAL</th>
                <td class="restrictions">Código:</td>
                <td>F2-GS-MAL-CO-02</td>
            </tr>
            <tr>
                <td class="restrictions">Actualización:</td>  
                <td>05/04/2023</td>
            </tr>
            <tr>
                <td rowspan="2" colspan="2" class="title">Reporte Semanal</td>
                <td rowspan="1" class="restrictions">Versión:</td>
                <td>0</td>
            </tr>
            <tr>
               <td class="restrictions">Página:</td>
               <td>1 de 1</td>
            </tr>  
                
            <tr>
            </tr>
            <tr>
                <td class="restrictions" colspan="5">Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman.</td>
            </tr>
        </table>
        <br>
        <br>
        <table>
            <tr> 
                <th class="background" >Proyecto:</th>
                <td class="campo">${th.proyecto.NOMBRE}</td>
                <th class="background" >Servicio:</th>
                <td class="campo">${th.proyecto.SERVICIO}</td>  
                <th class="background">Número de semana:</th>
                <td class="campo">${th.weekNumber}</td>   
                <th class="background">Líder de equipo:</th>
                <td class="campo">${th.t_lider.NOMBRE}</td>
                <th rowspan="3" class="background">Equipo de trabajo:</th>
                <td rowspan="3" class="campo">${th.nombresTecnicos}</td> 
            </tr>    
            <tr>
                <th class="background">Cliente:</th>
                <td class="campo">${th.proyecto.CLIENTE}</td>
                <th class="background">Estado:</th>
                <td class="campo">${th.proyecto.UBICACION}</td> 
                <th class="background">Inicio de semana:</th>
                <td class="campo">${th.fecha_menos_semana}</td>  
                <th class="background">Supervisor:</th>
                <td class="campo">${th.proyecto.SUPERVISOR_NOMBRE}</td>    
            </tr>
            <tr>   
                <th class="background">Parque:</th>
                <td class="campo">${th.proyecto.PARQUE}</td>    
                <th class="background"># WTG Trabajados:</th>
                <td class="campo">${th.num_wtgs}</td> 
                <th class="background">Fin de semana:</th>
                <td class="campo">${th.fecha}</td>                                                                                  
                <th class="background">Encargado de parque:</th>
                <td class="campo">${th.proyecto.ENCARGADO_NOMBRE}</td>
            </tr>
            <tr> 
            </tr>
        </table>
        <br>
        <table>
            <tr>
                <th class="restrictions background">Día</th>
                <th class="restrictions background">Fecha</th>
                <th class="restrictions background">Integrantes del equipo</th>
                <th class="restrictions background"># Técnicos</th>
                <th class="restrictions background">WTG's</th>
                <th class="restrictions background">Horas trabajadas</th>
                <th class="restrictions background">Horas efectivas</th>
                <th class="restrictions background">Horas extras<br></th>
                <th class="restrictions background">Horas Stand By [1]</th>
                <th class="restrictions background">Horas Stand By [2]</th>
                <th class="restrictions background">Total efectivas<br>(# técnicos x horas efectivas)</th>
                <th class="restrictions background">Horas extra totales<br>(# técnicos x horas extra)</th>
                <th class="restrictions background">Total Stand By [1]<br>(# técnicos x horas stand by 1)</th>
                <th class="restrictions background">Total Stand By [2]<br>(# técnicos x horas stand by 2)</th>
                <th class="restrictions background">Total de horas</th>
            </tr>
            <tr>
                <th class="campo">Lunes</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].FECHA || fecha_lunes}</th>
                <th class="campo">${nombresConcatenados.lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0]['#TECNICOS'] || th.tec_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].WTGS || wtg_lunes }</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_INDIVIDUALES.HORAS_TRABAJADAS || horast_lunes}</th>
                <th class="campo">${horasefect_lunes || REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_INDIVIDUALES.HORAS_EFECTIVAS}</th>
                <th class="campo">${horas_ext_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_lunes}</th>
                <th class="campo">${totalhorasefect_lunes}</th>
                <th class="campo">${totalhoras_ext_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_EQUIPO.HORAS_STANDBY_1_TOTALES || totalh1_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_EQUIPO.HORAS_STANDBY_2_TOTALES || totalh2_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_EQUIPO.TOTAL_DE_HORAS || totalhorast_lunes}</th>      
            </tr>
            <tr>
                <th class="campo">Martes</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].FECHA || fecha_martes}</th>
                <th class="campo">${nombresConcatenados.martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1]['#TECNICOS'] || th.tec_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].WTGS || wtg_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_INDIVIDUALES.HORAS_TRABAJADAS || horast_martes}</th>
                <th class="campo">${horasefect_martes || REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_INDIVIDUALES.HORAS_EFECTIVAS}</th>
                <th class="campo">${horas_ext_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_martes}</th>
                <th class="campo">${totalhorasefect_martes}</th>
                <th class="campo">${totalhoras_ext_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_EQUIPO.HORAS_STANDBY_1_TOTALES || totalh1_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_EQUIPO.HORAS_STANDBY_2_TOTALES || totalh2_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_EQUIPO.TOTAL_DE_HORAS || totalhorast_martes}</th>  
            </tr>
            <tr>
                <th class="campo">Miércoles</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].FECHA || fecha_miercoles}</th>
                <th class="campo">${nombresConcatenados.miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2]['#TECNICOS'] || th.tec_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].WTGS || wtg_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_INDIVIDUALES.HORAS_TRABAJADAS || horast_miercoles}</th>
                <th class="campo">${horasefect_miercoles || REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_INDIVIDUALES.HORAS_EFECTIVAS}</th>
                <th class="campo">${horas_ext_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_miercoles}</th>
                <th class="campo">${totalhorasefect_miercoles}</th>
                <th class="campo">${totalhoras_ext_miercoles}</th> 
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_EQUIPO.HORAS_STANDBY_1_TOTALES || totalh1_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_EQUIPO.HORAS_STANDBY_2_TOTALES || totalh2_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_EQUIPO.TOTAL_DE_HORAS || totalhorast_miercoles}</th>      
            </tr> 
            <tr>
                <th class="campo">Jueves</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].FECHA || fecha_jueves}</th>
                <th class="campo">${nombresConcatenados.jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3]['#TECNICOS'] || th.tec_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].WTGS || wtg_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_INDIVIDUALES.HORAS_TRABAJADAS || horast_jueves}</th>
                <th class="campo">${horasefect_jueves || REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_INDIVIDUALES.HORAS_EFECTIVAS}</th>
                <th class="campo">${horas_ext_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_jueves}</th>
                <th class="campo">${totalhorasefect_jueves}</th>
                <th class="campo">${totalhoras_ext_jueves}</th> 
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_EQUIPO.HORAS_STANDBY_1_TOTALES || totalh1_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_EQUIPO.HORAS_STANDBY_2_TOTALES || totalh2_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_EQUIPO.TOTAL_DE_HORAS || totalhorast_jueves}</th>  
            </tr>
            <tr>
                <th class="campo">Viernes</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].FECHA || fecha_viernes}</th>
                <th class="campo">${nombresConcatenados.viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4]['#TECNICOS'] || th.tec_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].WTGS || wtg_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_INDIVIDUALES.HORAS_TRABAJADAS || horast_viernes}</th>
                <th class="campo">${horasefect_viernes || REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_INDIVIDUALES.HORAS_EFECTIVAS}</th>
                <th class="campo">${horas_ext_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_viernes}</th>
                <th class="campo">${totalhorasefect_viernes}</th>
                <th class="campo">${totalhoras_ext_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_EQUIPO.HORAS_STANDBY_1_TOTALES || totalh1_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_EQUIPO.HORAS_STANDBY_2_TOTALES || totalh2_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_EQUIPO.TOTAL_DE_HORAS || totalhorast_viernes}</th>
            </tr>
            <tr>
                <th class="campo">Sábado</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].FECHA || fecha_sabado}</th>
                <th class="campo">${nombresConcatenados.sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5]['#TECNICOS'] || th.tec_sabado}</th> 
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].WTGS || wtg_sabado}</th>              
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_INDIVIDUALES.HORAS_TRABAJADAS || horast_sabado}</th>
                <th class="campo">${horasefect_sabado || REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_INDIVIDUALES.HORAS_EFECTIVAS}</th>
                <th class="campo">${horas_ext_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_sabado}</th>
                <th class="campo">${totalhorasefect_sabado}</th>
                <th class="campo">${totalhoras_ext_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_EQUIPO.HORAS_STANDBY_1_TOTALES || totalh1_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_EQUIPO.HORAS_STANDBY_2_TOTALES || totalh2_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_EQUIPO.TOTAL_DE_HORAS || totalhorast_sabado}</th>
            </tr>
            <tr>
                <th class="campo">Domingo</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].FECHA || fecha_domingo}</th>
                <th class="campo">${nombresConcatenados.domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6]['#TECNICOS'] || th.tec_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].WTGS || wtg_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_INDIVIDUALES.HORAS_TRABAJADAS || horast_domingo}</th>
                <th class="campo">${horasefect_domingo}</th>
                <th class="campo">${horas_ext_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_domingo}</th>
                <th class="campo">${totalhorasefect_domingo}</th>
                <th class="campo">${totalhoras_ext_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_EQUIPO.HORAS_STANDBY_1_TOTALES || totalh1_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_EQUIPO.HORAS_STANDBY_2_TOTALES || totalh2_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_EQUIPO.TOTAL_DE_HORAS || totalhorast_domingo}</th>
            </tr>
            <tr>
                <th colspan="9">${this.estaFirmado}</th>
                <th class="campo">TOTAL</th>
                <th class="campo">${ttotalefec}</th>
                <th class="campo">${ttotalhext}</th>
                <th class="campo">${ttotalh1}</th>
                <th class="campo">${ttotalh2}</th>
                <th class="campo">${ttotalhoras}</th>
                
            </tr>

            `;           
         
        this.reporte=reporte;
        this.desbloquear_elemento(document.body);
            $("#modal-imprimir").modal("show");
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  landscape; }',   
                base: true,
            });
        },
        obtener_proyecto:function() {
            this.existe_logo=false;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id )
            .then(response => {
                this.proyecto = response.data.data[0];
                this.tecnicos = response.data.TECNICOS;
                this.t_acreditado = response.data.ACREDITADO;
                this.t_supervisor = response.data.SUPERVISOR;
                this.t_lider = response.data.LIDER;
                this.tecnicos_nombre = response.data.TECNICOS_N; 
                this.nombre_tecnicos = (this.tecnicos_nombre).toString();
                
                const contratistas = {
                    "Vind Group": "1",
                    "Visus": "2",
                    "Zona Epi": "3",
                    "Salvacon": "4"
                };
                  
                idContratista = contratistas[this.proyecto.CONTRATISTA];
                  
                this.obtenerImagenEmpresaContratista(idContratista);
            }).catch(error => {
                 console.log(error);
            });
        },
        obtenerImagenEmpresaContratista: function(idContratista){
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_imagen_empresa_contratista/?id=" + idContratista)
            .then(response => {
                console.log(response);
                let imagen = response.data.data[0].LOGO;
                console.log(imagen);
                if(imagen != ""){
                    this.existe_logo=true;
                    this.logo_empresa = imagen;
                }
            }
            ).catch(error => {
                this.logo_empresa = "./assets/images/logo.png";
                console.log(error);
            });
        }, 
        fecha_actual:function (){
            let date = new Date();
            this.fecha_act = String(date.getFullYear()) + '-' + String(date.getMonth()+1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
            hora_actual = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2,'0') + ':' + String(date.getSeconds()).padStart(2,'0');
            let semana = moment();
            this.fecha_menos_semana = semana.startOf('isoWeek').format('YYYY-MM-DD');
            this.fecha = semana.endOf('isoWeek').format('YYYY-MM-DD');
            let weekNumber = moment(this.fecha_menos_semana, "YYYY-MM-DD").week();
            this.weekNumber = weekNumber - 1;
        },
        obtener_actividades_datepicker: async function () {
            this.existActividades = false
            let input = $("input[name='fecha']").val(); 
            console.log(input);
            let dates = input.split(' AL ', 2);
            this.fecha_menos_semana = dates[0];
            console.log(dates[0]);
            this.fecha = dates[1];
            console.log(dates[1]);
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });

            let weekNumber = moment(dates[0], "YYYY-MM-DD").week();
            this.weekNumber = weekNumber;
            
            await axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades_semanales_by_date_range/?'
                + 'id=' + this.id
                + '&fi=' + dates[0]
                + '&ff=' + dates[1]) 
                .then(response => {
                    
                    this.actividdes_de_la_semana = response.data.data;

                    if (response.data.response === "error") {
                        $('#datatable-actividades-semanales').dataTable().fnClearTable();
                    }
                    $('#datatable-actividades-semanales').dataTable().fnDestroy();
                    var fechaInicio = new Date(dates[0]);
                    var fechaFin    = new Date(dates[1]);
                    for(let i = 0; fechaFin.getTime() >= fechaInicio.getTime();  i++){
                        fechaInicio.setDate(fechaInicio.getDate() + 1);
                        this.dias_semana[i]=fechaInicio.getFullYear() + '-' + ((fechaInicio.getMonth() + 1)<10 ? '0' + (fechaInicio.getMonth() + 1) : (fechaInicio.getMonth() + 1)) + '-' + ((fechaInicio.getDate())<10 ? '0' + (fechaInicio.getDate()) : (fechaInicio.getDate()));
                        //lunes
                        var fechal = new Date(this.dias_semana[0]);
                        fechal.setMinutes(fechal.getMinutes() + fechal.getTimezoneOffset())
                        var options = { year: 'numeric', month: 'long', day: 'numeric' };
                        this.fecha_l = fechal.toLocaleDateString("es-ES", options);
                        //martes
                        var fecham = new Date(this.dias_semana[1]);
                        fecham.setMinutes(fecham.getMinutes() + fecham.getTimezoneOffset())
                        this.fecha_m = fecham.toLocaleDateString("es-ES", options);   
                        //miercoles
                        var fechamiercoles = new Date(this.dias_semana[2]);
                        fechamiercoles.setMinutes(fechamiercoles.getMinutes() + fechamiercoles.getTimezoneOffset())
                        this.fecha_miercoles = fechamiercoles.toLocaleDateString("es-ES", options); 
                        //jueves
                        var fechaj = new Date(this.dias_semana[3]);
                        fechaj.setMinutes(fechaj.getMinutes() + fechaj.getTimezoneOffset())
                        this.fecha_j = fechaj.toLocaleDateString("es-ES", options); 
                        //viernes
                        var fechav = new Date(this.dias_semana[4]);
                        fechav.setMinutes(fechav.getMinutes() + fechav.getTimezoneOffset())
                        this.fecha_v = fechav.toLocaleDateString("es-ES", options);  
                        //sabado
                        var fechas = new Date(this.dias_semana[5]);
                        fechas.setMinutes(fechas.getMinutes() + fechas.getTimezoneOffset())
                        this.fecha_s = fechas.toLocaleDateString("es-ES", options); 
                        //domingo
                        var fechad = new Date(this.dias_semana[6]);
                        fechad.setMinutes(fechad.getMinutes() + fechad.getTimezoneOffset())
                        this.fecha_d = fechad.toLocaleDateString("es-ES", options);                                                                       
                        this.dias= ["Lunes " + this.fecha_l,"Martes "+ this.fecha_m,"Miercoles "+this.fecha_miercoles,"Jueves "+this.fecha_j,"Viernes "+this.fecha_v,"Sabado "+this.fecha_s,"Domingo "+this.fecha_d];
                    }
                    let actividades = response.data.data;
                    //console.log("ACTIVIDADES",actividades);
                    if(actividades != null){
                        for(let i = 0; i < actividades.length; i++){
                            if(actividades[i].FECHA != ""){
                            moment.locale('es-MX');
                            let dayW = moment(actividades[i].FECHA, "YYYY-MM-DD");
                            actividades[i].SEMANA = dayW.format('dddd');
                        }else{
                                actividades[i].SEMANA = "";                                
                            }
                            if(actividades[i].COMENTARIOS == null){
                                actividades[i].COMENTARIOS = "";
                            }
                        }
                    }
                    this.actividades = actividades;
                    if(this.actividades.length == 0 || !this.actividades || this.actividades === null ){this.existActividades = false}else{this.existActividades = true;}
                    this.calcular_totales();
                    //this.carga_actividades(actividades);
                    this.num_wtgs = response.data.NUMWTGS;
                    this.firma = response.data.firmasemanal;
                    console.log("Estado de la FIRMA",this.firma);
                    this.verificarExisteFirma();
                    KTApp.unblockPage();
                    
                    //------------
                    this.reporteFirmado = true;
                    this.reporteNoFirmado= true;
                    this.firma = response.data.firmasemanal;
                    this.verificarExisteFirma();
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                });

                const SEMANA = this.obtenerFechasEnRango( dates[0], dates[1]);
                this.reporteSemanalInforme =  await this.reporteSemanal( SEMANA , this.actividdes_de_la_semana );

        },
        suma_semana: function () {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });

            let th = this;
            this.i = this.i + 6;              
            let semanam = moment().add(this.i, 'days');
            this.fecha_menos_semana = semanam.startOf('isoWeek').format('YYYY-MM-DD');
            this.fecha = semanam.endOf('isoWeek').format('YYYY-MM-DD');
            let weekNumber = moment(this.fecha_menos_semana, "YYYY-MM-DD").week();
            this.weekNumber = weekNumber - 1;

            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades_semanales_by_date_range/?'
                + 'id=' + this.id
                + '&fi=' + this.fecha_menos_semana
                + '&ff=' + this.fecha) 
                .then(response => {
                    if (response.data.response === "error") {
                        console.log(response.data.response);
                        $('#datatable-actividades-semanales').dataTable().fnClearTable();
                    }
                    $('#datatable-actividades-semanales').dataTable().fnDestroy();
                    var fechaInicio = new Date(this.fecha_menos_semana);
                    var fechaFin    = new Date(this.fecha);
                    for(let i = 0; fechaFin.getTime() >= fechaInicio.getTime();  i++){
                        fechaInicio.setDate(fechaInicio.getDate() + 1);
                        this.dias_semana[i]=fechaInicio.getFullYear() + '-' + ((fechaInicio.getMonth() + 1)<10 ? '0' + (fechaInicio.getMonth() + 1) : (fechaInicio.getMonth() + 1)) + '-' + ((fechaInicio.getDate())<10 ? '0' + (fechaInicio.getDate()) : (fechaInicio.getDate()));
                        //lunes
                        var fechal = new Date(this.dias_semana[0]);
                        fechal.setMinutes(fechal.getMinutes() + fechal.getTimezoneOffset())
                        var options = { year: 'numeric', month: 'long', day: 'numeric' };
                        this.fecha_l = fechal.toLocaleDateString("es-ES", options);
                        //martes
                        var fecham = new Date(this.dias_semana[1]);
                        fecham.setMinutes(fecham.getMinutes() + fecham.getTimezoneOffset())
                        this.fecha_m = fecham.toLocaleDateString("es-ES", options);   
                        //miercoles
                        var fechamiercoles = new Date(this.dias_semana[2]);
                        fechamiercoles.setMinutes(fechamiercoles.getMinutes() + fechamiercoles.getTimezoneOffset())
                        this.fecha_miercoles = fechamiercoles.toLocaleDateString("es-ES", options); 
                        //jueves
                        var fechaj = new Date(this.dias_semana[3]);
                        fechaj.setMinutes(fechaj.getMinutes() + fechaj.getTimezoneOffset())
                        this.fecha_j = fechaj.toLocaleDateString("es-ES", options); 
                        //viernes
                        var fechav = new Date(this.dias_semana[4]);
                        fechav.setMinutes(fechav.getMinutes() + fechav.getTimezoneOffset())
                        this.fecha_v = fechav.toLocaleDateString("es-ES", options);  
                        //sabado
                        var fechas = new Date(this.dias_semana[5]);
                        fechas.setMinutes(fechas.getMinutes() + fechas.getTimezoneOffset())
                        this.fecha_s = fechas.toLocaleDateString("es-ES", options); 
                        //domingo
                        var fechad = new Date(this.dias_semana[6]);
                        fechad.setMinutes(fechad.getMinutes() + fechad.getTimezoneOffset())
                        this.fecha_d = fechad.toLocaleDateString("es-ES", options);                                                                       
                        this.dias= ["Lunes " + this.fecha_l,"Martes "+ this.fecha_m,"Miercoles "+this.fecha_miercoles,"Jueves "+this.fecha_j,"Viernes "+this.fecha_v,"Sabado "+this.fecha_s,"Domingo "+this.fecha_d];
                    }
                    let actividades = response.data.data;
                    if(actividades != null){
                        for(let i = 0; i < actividades.length; i++){
                            if(actividades[i].FECHA != ""){
                            moment.locale('es-MX');
                            let dayW = moment(actividades[i].FECHA, "YYYY-MM-DD");
                            actividades[i].SEMANA = dayW.format('dddd');
                            }else{
                                actividades[i].SEMANA = "";                                
                            }
                            if(actividades[i].COMENTARIOS == null){
                                actividades[i].COMENTARIOS = "";
                            }
                        }
                    }
                    this.actividades = actividades;
                    if(this.actividades.length == 0){this.existActividades = false}else{this.existActividades = true;}
                    this.calcular_totales();
                    //this.carga_actividades(actividades);
                    this.num_wtgs = response.data.NUMWTGS; 
                    this.firma = response.data.firmasemanal;
                    this.verificarExisteFirma();
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        resta_semana: function () {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });            
            let th = this;
            this.i = this.i - 6;
            let semaname = moment().add(this.i, 'days');
            this.fecha_menos_semana = semaname.startOf('isoWeek').format('YYYY-MM-DD');
            this.fecha = semaname.endOf('isoWeek').format('YYYY-MM-DD');
            let weekNumber = moment(this.fecha_menos_semana, "YYYY-MM-DD").week();
            this.weekNumber = weekNumber - 1;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades_semanales_by_date_range/?'
                + 'id=' + this.id
                + '&fi=' + this.fecha_menos_semana
                + '&ff=' + this.fecha) 
                .then(response => {
                    if (response.data.response === "error") {
                        $('#datatable-actividades-semanales').dataTable().fnClearTable();
                    }                   
                    $('#datatable-actividades-semanales').dataTable().fnDestroy();
                    var fechaInicio = new Date(this.fecha_menos_semana);
                    var fechaFin    = new Date(this.fecha);
                    for(let i = 0; fechaFin.getTime() >= fechaInicio.getTime();  i++){
                        fechaInicio.setDate(fechaInicio.getDate() + 1);
                        this.dias_semana[i]=fechaInicio.getFullYear() + '-' + ((fechaInicio.getMonth() + 1)<10 ? '0' + (fechaInicio.getMonth() + 1) : (fechaInicio.getMonth() + 1)) + '-' + ((fechaInicio.getDate())<10 ? '0' + (fechaInicio.getDate()) : (fechaInicio.getDate()));
                        //lunes
                        var fechal = new Date(this.dias_semana[0]);
                        fechal.setMinutes(fechal.getMinutes() + fechal.getTimezoneOffset())
                        var options = { year: 'numeric', month: 'long', day: 'numeric' };
                        this.fecha_l = fechal.toLocaleDateString("es-ES", options);
                        //martes
                        var fecham = new Date(this.dias_semana[1]);
                        fecham.setMinutes(fecham.getMinutes() + fecham.getTimezoneOffset())
                        this.fecha_m = fecham.toLocaleDateString("es-ES", options);   
                        //miercoles
                        var fechamiercoles = new Date(this.dias_semana[2]);
                        fechamiercoles.setMinutes(fechamiercoles.getMinutes() + fechamiercoles.getTimezoneOffset())
                        this.fecha_miercoles = fechamiercoles.toLocaleDateString("es-ES", options); 
                        //jueves
                        var fechaj = new Date(this.dias_semana[3]);
                        fechaj.setMinutes(fechaj.getMinutes() + fechaj.getTimezoneOffset())
                        this.fecha_j = fechaj.toLocaleDateString("es-ES", options); 
                        //viernes
                        var fechav = new Date(this.dias_semana[4]);
                        fechav.setMinutes(fechav.getMinutes() + fechav.getTimezoneOffset())
                        this.fecha_v = fechav.toLocaleDateString("es-ES", options);  
                        //sabado
                        var fechas = new Date(this.dias_semana[5]);
                        fechas.setMinutes(fechas.getMinutes() + fechas.getTimezoneOffset())
                        this.fecha_s = fechas.toLocaleDateString("es-ES", options); 
                        //domingo
                        var fechad = new Date(this.dias_semana[6]);
                        fechad.setMinutes(fechad.getMinutes() + fechad.getTimezoneOffset())
                        this.fecha_d = fechad.toLocaleDateString("es-ES", options);                                                                       
                        this.dias= ["Lunes " + this.fecha_l,"Martes "+ this.fecha_m,"Miercoles "+this.fecha_miercoles,"Jueves "+this.fecha_j,"Viernes "+this.fecha_v,"Sabado "+this.fecha_s,"Domingo "+this.fecha_d];                  
                    }                    
                    let actividades = response.data.data;
                    if(actividades != null){
                        for(let i = 0; i < actividades.length; i++){
                            if(actividades[i].FECHA != ""){
                            moment.locale('es-MX');
                            let dayW = moment(actividades[i].FECHA, "YYYY-MM-DD");
                            actividades[i].SEMANA = dayW.format('dddd');
                            }else{
                                actividades[i].SEMANA = "";
                            }
                            if(actividades[i].COMENTARIOS == null){
                                actividades[i].COMENTARIOS = "";
                            }
                        }
                    }
                    this.actividades = actividades;
                    if(this.actividades.length == 0){this.existActividades = false}else{this.existActividades = true;}
                    this.calcular_totales();
                    //this.carga_actividades(actividades);
                    this.num_wtgs = response.data.NUMWTGS;
                    this.firma = response.data.firmasemanal;
                    this.verificarExisteFirma();
                    KTApp.unblockPage();
                
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        obtener_actividades: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            await axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades_semanales_by_date_range/?'
                + 'id=' + this.id
                + '&fi=' + this.fecha_menos_semana
                + '&ff=' + this.fecha) 
                .then(response => {
                    this.actividdes_de_la_semana = response.data.data;
                    //console.log("Respuesta Completa",response);
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    var fechaInicio = new Date(this.fecha_menos_semana);
                    var fechaFin    = new Date(this.fecha);
                    for(let i = 0; fechaFin.getTime() >= fechaInicio.getTime();  i++){
                        fechaInicio.setDate(fechaInicio.getDate() + 1);
                        this.dias_semana[i]=fechaInicio.getFullYear() + '-' + ((fechaInicio.getMonth() + 1)<10 ? '0' + (fechaInicio.getMonth() + 1) : (fechaInicio.getMonth() + 1)) + '-' + ((fechaInicio.getDate())<10 ? '0' + (fechaInicio.getDate()) : (fechaInicio.getDate()));
                        //lunes
                        var fechal = new Date(this.dias_semana[0]);
                        fechal.setMinutes(fechal.getMinutes() + fechal.getTimezoneOffset())
                        var options = { year: 'numeric', month: 'long', day: 'numeric' };
                        this.fecha_l = fechal.toLocaleDateString("es-ES", options);
                        //martes
                        var fecham = new Date(this.dias_semana[1]);
                        fecham.setMinutes(fecham.getMinutes() + fecham.getTimezoneOffset())
                        this.fecha_m = fecham.toLocaleDateString("es-ES", options);   
                        //miercoles
                        var fechamiercoles = new Date(this.dias_semana[2]);
                        fechamiercoles.setMinutes(fechamiercoles.getMinutes() + fechamiercoles.getTimezoneOffset())
                        this.fecha_miercoles = fechamiercoles.toLocaleDateString("es-ES", options); 
                        //jueves
                        var fechaj = new Date(this.dias_semana[3]);
                        fechaj.setMinutes(fechaj.getMinutes() + fechaj.getTimezoneOffset())
                        this.fecha_j = fechaj.toLocaleDateString("es-ES", options); 
                        //viernes
                        var fechav = new Date(this.dias_semana[4]);
                        fechav.setMinutes(fechav.getMinutes() + fechav.getTimezoneOffset())
                        this.fecha_v = fechav.toLocaleDateString("es-ES", options);  
                        //sabado
                        var fechas = new Date(this.dias_semana[5]);
                        fechas.setMinutes(fechas.getMinutes() + fechas.getTimezoneOffset())
                        this.fecha_s = fechas.toLocaleDateString("es-ES", options); 
                        //domingo
                        var fechad = new Date(this.dias_semana[6]);
                        fechad.setMinutes(fechad.getMinutes() + fechad.getTimezoneOffset())
                        this.fecha_d = fechad.toLocaleDateString("es-ES", options);                                                                       
                        this.dias= ["Lunes " + this.fecha_l,"Martes "+ this.fecha_m,"Miercoles "+this.fecha_miercoles,"Jueves "+this.fecha_j,"Viernes "+this.fecha_v,"Sabado "+this.fecha_s,"Domingo "+this.fecha_d];
                    }                    
                    let actividades = response.data.data;             
                    if(actividades != null){
                        for(let i = 0; i < actividades.length; i++){
                            if(actividades[i].FECHA != ""){
                            moment.locale('es-MX');
                            let dayW = moment(actividades[i].FECHA, "YYYY-MM-DD");
                            actividades[i].SEMANA = dayW.format('dddd');
                            }else{
                                actividades[i].SEMANA = "";
                            }
                            if(actividades[i].COMENTARIOS == null){
                                actividades[i].COMENTARIOS = "";
                            }
                        }
                    }
                    this.actividades = actividades;
                    console.log( this.actividades );
                    if(this.actividades.length == 0){this.existActividades = false}else{this.existActividades = true;}
                    this.calcular_totales();
                    //this.carga_actividades(actividades);
                    this.num_wtgs = response.data.NUMWTGS;
                    this.firma = response.data.firmasemanal;
                    this.verificarExisteFirma();
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                });

                const SEMANA = this.obtenerFechasEnRango( this.fecha_menos_semana , this.fecha);
                this.reporteSemanalInforme = await this.reporteSemanal( SEMANA , this.actividdes_de_la_semana );

        },
        verificarExisteFirma: function(){
            if(this.firma != ""){
                if(this.firma[0].CHECK == "1"){
                    this.bandFirma = true;
                    if (this.bandFirma == true) {
                        this.estaFirmado = "Reporte Firmado"
                    }
                }else{
                    this.bandFirma = false;
                    this.estaFirmado = "Reporte No Firmado" 
                } 
            }else{
                this.bandFirma = false;
                this.estaFirmado = "Reporte No Firmado"
            }

        },
        calcular_totales: async function() {
            let th = this;
            this.tec_lunes_panel = 0;  
            this.tec_martes_panel = 0;  
            this.tec_miercoles_panel = 0;  
            this.tec_jueves_panel = 0;  
            this.tec_viernes_panel = 0;  
            this.tec_sabado_panel = 0;  
            this.tec_domingo_panel = 0;
            if(th.actividades.length == 0) return toastr.error("Sin actividades") 
            let fecha_lunes="", fecha_martes="",fecha_miercoles="",fecha_jueves="",fecha_viernes="",fecha_sabado="",fecha_domingo ="";
            let wtg_lunes=[],wtg_martes=[],wtg_miercoles=[],wtg_jueves=[],wtg_viernes=[],wtg_sabado=[],wtg_domingo =[];
            let tecnicos_lunes= this.tecnicos,tecnicos_martes= this.tecnicos,tecnicos_miercoles= this.tecnicos,tecnicos_jueves= this.tecnicos,tecnicos_viernes= this.tecnicos,tecnicos_sabado= this.tecnicos,tecnicos_domingo = this.tecnicos;
            //VARIABLES LUNES
            let horast_lunes= 0,horast_acumuladas_lunes = 0,minutost_acumulados_lunes = 0,horas1_lunes= 0,horas1_acumuladas_lunes = 0,minutos1_acumulados_lunes = 0,horas2_lunes= 0,horas2_acumuladas_lunes = 0,minutos2_acumulados_lunes = 0;
            let totalht_lunes=0,totalh1_lunes=0,totalh2_lunes=0,totalhorast_lunes=0; 
            //VARIABLES MARTES
            let horast_martes= 0,horast_acumuladas_martes = 0,minutost_acumulados_martes = 0,horas1_martes= 0,horas1_acumuladas_martes = 0,minutos1_acumulados_martes = 0,horas2_martes= 0,horas2_acumuladas_martes = 0,minutos2_acumulados_martes = 0;
            let totalht_martes=0,totalh1_martes=0,totalh2_martes=0,totalhorast_martes=0; 
            //VARIABLES MIERCOLES
            let horast_miercoles= 0,horast_acumuladas_miercoles = 0,minutost_acumulados_miercoles = 0,horas1_miercoles= 0,horas1_acumuladas_miercoles = 0,minutos1_acumulados_miercoles = 0,horas2_miercoles= 0,horas2_acumuladas_miercoles = 0,minutos2_acumulados_miercoles = 0;
            let totalht_miercoles=0,totalh1_miercoles=0,totalh2_miercoles=0,totalhorast_miercoles=0;                                    
            //VARIABLES JUEVES
            let horast_jueves= 0,horast_acumuladas_jueves = 0,minutost_acumulados_jueves = 0,horas1_jueves= 0,horas1_acumuladas_jueves = 0,minutos1_acumulados_jueves = 0,horas2_jueves= 0,horas2_acumuladas_jueves = 0,minutos2_acumulados_jueves = 0;
            let totalht_jueves=0,totalh1_jueves=0,totalh2_jueves=0,totalhorast_jueves=0;
            //VARIABLES VIERNES
            let horast_viernes= 0,horast_acumuladas_viernes = 0,minutost_acumulados_viernes = 0,horas1_viernes= 0,horas1_acumuladas_viernes = 0,minutos1_acumulados_viernes = 0,horas2_viernes= 0,horas2_acumuladas_viernes = 0,minutos2_acumulados_viernes = 0;
            let totalht_viernes=0,totalh1_viernes=0,totalh2_viernes=0,totalhorast_viernes=0;  
            //VARIABLES SABADO
            let horast_sabado= 0,horast_acumuladas_sabado = 0,minutost_acumulados_sabado = 0,horas1_sabado= 0,horas1_acumuladas_sabado = 0,minutos1_acumulados_sabado = 0,horas2_sabado= 0,horas2_acumuladas_sabado = 0,minutos2_acumulados_sabado = 0;
            let totalht_sabado=0,totalh1_sabado=0,totalh2_sabado=0,totalhorast_sabado=0; 
            //VARIABLES DOMINGO
            let horast_domingo= 0,horast_acumuladas_domingo = 0,minutost_acumulados_domingo = 0,horas1_domingo= 0,horas1_acumuladas_domingo = 0,minutos1_acumulados_domingo = 0,horas2_domingo= 0,horas2_acumuladas_domingo = 0,minutos2_acumulados_domingo = 0;
            let totalht_domingo=0,totalh1_domingo=0,totalh2_domingo=0,totalhorast_domingo=0;
            //VARIABLES TOTALES
            let ttotalht= 0,ttotalh1 = 0,ttotalh2 = 0,ttotalhoras = 0;                                                  
            for(let i = 0; i < this.actividades.length; i++) {
                if(this.actividades[i].SEMANA=="lunes"){
                    if(this.actividades[i].NOMBRE ||this.actividades[i].NOMBRE!="vacío" || this.actividades[i].NOMBRE==null){
                    wtg_lunes[i] = this.actividades[i].NOMBRE;}
                    //tecnicos_lunes = this.tecnicos;
                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS LUNES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_lunes += parseFloat(horas);
                        minutos1_acumulados_lunes += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_lunes += parseFloat(horas);
                        minutos2_acumulados_lunes += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_lunes += parseFloat(horas);
                        minutost_acumulados_lunes += parseFloat(minutos);  
                        }                     
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_lunes = this.actividades[i].FECHA;    
                    }
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_lunes )
                    .then(response => {
                        console.log("numero de tecnicos lunes",response.data.data);
                        this.tec_lunes_panel = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });
                }
                if(this.actividades[i].SEMANA=="martes"){
                    if(this.actividades[i].NOMBRE ||this.actividades[i].NOMBRE!="vacío" || this.actividades[i].NOMBRE==null){
                    wtg_martes[i] = this.actividades[i].NOMBRE;}                    
                    //tecnicos_martes = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS MARTES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_martes += parseFloat(horas);
                        minutos1_acumulados_martes += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_martes += parseFloat(horas);
                        minutos2_acumulados_martes += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_martes += parseFloat(horas);
                        minutost_acumulados_martes += parseFloat(minutos);  
                        }                      
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_martes = this.actividades[i].FECHA; 
    
                    }
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_martes )
                    .then(response => {
                        console.log("numero de tecnicos martes",response.data.data);
                        this.tec_martes_panel = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });
                }  
                if(this.actividades[i].SEMANA=="miércoles"){
                    if(this.actividades[i].NOMBRE ||this.actividades[i].NOMBRE!="vacío" || this.actividades[i].NOMBRE==null){
                    wtg_miercoles[i] = this.actividades[i].NOMBRE;}                     
                    //tecnicos_miercoles = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS MIERCOLES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_miercoles += parseFloat(horas);
                        minutos1_acumulados_miercoles += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_miercoles += parseFloat(horas);
                        minutos2_acumulados_miercoles += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_miercoles += parseFloat(horas);
                        minutost_acumulados_miercoles += parseFloat(minutos);  
                        }                      
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_miercoles = this.actividades[i].FECHA;    
                    }
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_miercoles)
                    .then(response => {
                        console.log("numero de tecnicos miercoles",response.data.data);
                        this.tec_miercoles_panel = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });
                } 
                if(this.actividades[i].SEMANA=="jueves"){
                    if(this.actividades[i].NOMBRE ||this.actividades[i].NOMBRE!="vacío" || this.actividades[i].NOMBRE==null){
                    wtg_jueves[i] = this.actividades[i].NOMBRE;}                                       
                    //tecnicos_jueves = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS JUEVES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_jueves += parseFloat(horas);
                        minutos1_acumulados_jueves += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_jueves += parseFloat(horas);
                        minutos2_acumulados_jueves += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_jueves += parseFloat(horas);
                        minutost_acumulados_jueves += parseFloat(minutos);  
                        }                
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_jueves = this.actividades[i].FECHA;    
                    }
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_jueves)
                    .then(response => {
                        console.log("numero de tecnicos jueves",response.data.data);
                        this.tec_jueves_panel = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });
                }  
                if(this.actividades[i].SEMANA=="viernes"){
                    if(this.actividades[i].NOMBRE ||this.actividades[i].NOMBRE!="vacío" || this.actividades[i].NOMBRE==null){
                    wtg_viernes[i] = this.actividades[i].NOMBRE;}                    
                    //tecnicos_viernes = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS VIERNES
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_viernes += parseFloat(horas);
                        minutos1_acumulados_viernes += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_viernes += parseFloat(horas);
                        minutos2_acumulados_viernes += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_viernes += parseFloat(horas);
                        minutost_acumulados_viernes += parseFloat(minutos);  
                        }                      
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_viernes = this.actividades[i].FECHA;    
                    }
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_viernes)
                    .then(response => {
                        console.log("numero de tecnicos viernes",response.data.data);
                        this.tec_viernes_panel = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });
                }
                if(this.actividades[i].SEMANA=="sábado"){
                    if(this.actividades[i].NOMBRE ||this.actividades[i].NOMBRE!="vacío" || this.actividades[i].NOMBRE==null){
                    wtg_sabado[i] = this.actividades[i].NOMBRE;}                    
                    //tecnicos_sabado = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS SABADO
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_sabado += parseFloat(horas);
                        minutos1_acumulados_sabado += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_sabado += parseFloat(horas);
                        minutos2_acumulados_sabado += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_sabado += parseFloat(horas);
                        minutost_acumulados_sabado += parseFloat(minutos);  
                        }                    
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_sabado= this.actividades[i].FECHA;    
                    }
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_sabado)
                    .then(response => {
                        console.log("numero de tecnicos sabado",response.data.data);
                        this.tec_sabado_panel = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });
                }
                if(this.actividades[i].SEMANA=="domingo"){
                    if(this.actividades[i].NOMBRE ||this.actividades[i].NOMBRE!="vacío" || this.actividades[i].NOMBRE==null){
                    wtg_domingo[i] = this.actividades[i].NOMBRE;}                     
                    //tecnicos_domingo = this.tecnicos;

                    var inicio = moment(this.actividades[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS DOMINGO
                    if(this.actividades[i].HORA_STAND){
                        if(this.actividades[i].MOTIVO==1){
                        horas1_acumuladas_domingo += parseFloat(horas);
                        minutos1_acumulados_domingo += parseFloat(minutos); 
                        }
                        if(this.actividades[i].MOTIVO==2){
                        horas2_acumuladas_domingo += parseFloat(horas);
                        minutos2_acumulados_domingo += parseFloat(minutos);                             
                        }
                        }else if(th.actividades[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_domingo += parseFloat(horas);
                        minutost_acumulados_domingo += parseFloat(minutos);  
                        }                     
                    if(this.actividades[i].FECHA!=undefined){
                    fecha_domingo = this.actividades[i].FECHA;    
                    }
                    await axios
                    .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id + "&fecha=" +fecha_domingo )
                    .then(response => {
                        console.log("numero de tecnicos domingo",response.data.data);
                        this.tec_domingo_panel = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });
                }             
            }
                //LUNES
                //HORAS TRABAJADAS LUNES
                var horas_Segundos = horast_acumuladas_lunes * 3600;
                var minutos_Segundos = minutost_acumulados_lunes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_lunes = hours + ":" + minutes;  
                //HORAS STAND BY [1] LUNES
                var horas_Segundos = horas1_acumuladas_lunes * 3600;
                var minutos_Segundos = minutos1_acumulados_lunes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_lunes = hours + ":" + minutes; 
                //HORAS STAND BY [2] LUNES
                var horas_Segundos = horas2_acumuladas_lunes * 3600;
                var minutos_Segundos = minutos2_acumulados_lunes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_lunes = hours + ":" + minutes;  
                //TOTAL TRABAJADAS LUNES
                var horas_Segundos = (horast_acumuladas_lunes * 3600)*this.tec_lunes_panel;
                var minutos_Segundos = (minutost_acumulados_lunes * 60)*this.tec_lunes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_lunes = hours + ":" + minutes;  
                this.horast_lunes = totalht_lunes;
                //TOTAL HORAS STAND BY [1] LUNES
                var horas_Segundos = (horas1_acumuladas_lunes * 3600)*this.tec_lunes_panel;
                var minutos_Segundos = (minutos1_acumulados_lunes * 60)*this.tec_lunes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_lunes = hours + ":" + minutes;
                this.horasts1_lunes = totalh1_lunes;  
                //TOTAL HORAS STAND BY [2] LUNES
                var horas_Segundos = (horas2_acumuladas_lunes * 3600)*this.tec_lunes_panel;
                var minutos_Segundos = (minutos2_acumulados_lunes * 60)*this.tec_lunes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_lunes = hours + ":" + minutes; 
                this.horasts2_lunes = totalh2_lunes; 
                //TOTAL DE HORAS LUNES
                var horas_Segundos = ((horast_acumuladas_lunes * 3600)+(horas1_acumuladas_lunes * 3600)+(horas2_acumuladas_lunes * 3600))*this.tec_lunes_panel;
                var minutos_Segundos = ((minutost_acumulados_lunes * 60)+(minutos1_acumulados_lunes * 60)+(minutos2_acumulados_lunes * 60))*this.tec_lunes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_lunes = hours + ":" + minutes;      
                this.horasttotales_lunes = totalhorast_lunes;
                //MARTES
                //HORAS TRABAJADAS MARTES
                var horas_Segundos = horast_acumuladas_martes * 3600;
                var minutos_Segundos = minutost_acumulados_martes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_martes = hours + ":" + minutes;  

                //HORAS STAND BY [1] MARTES
                var horas_Segundos = horas1_acumuladas_martes * 3600;
                var minutos_Segundos = minutos1_acumulados_martes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_martes = hours + ":" + minutes; 
                //HORAS STAND BY [2] MARTES
                var horas_Segundos = horas2_acumuladas_martes * 3600;
                var minutos_Segundos = minutos2_acumulados_martes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_martes = hours + ":" + minutes;  
                //TOTAL TRABAJADAS MARTES
                var horas_Segundos = (horast_acumuladas_martes * 3600)*this.tec_martes_panel;
                var minutos_Segundos = (minutost_acumulados_martes * 60)*this.tec_martes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_martes = hours + ":" + minutes;  
                this.horast_martes = totalht_martes;
                //TOTAL HORAS STAND BY [1] MARTES
                var horas_Segundos = (horas1_acumuladas_martes * 3600)*this.tec_martes_panel;
                var minutos_Segundos = (minutos1_acumulados_martes * 60)*this.tec_martes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_martes = hours + ":" + minutes; 
                this.horasts1_martes = totalh1_martes;   
                //TOTAL HORAS STAND BY [2] MARTES
                var horas_Segundos = (horas2_acumuladas_martes * 3600)*this.tec_martes_panel;
                var minutos_Segundos = (minutos2_acumulados_martes * 60)*this.tec_martes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_martes = hours + ":" + minutes; 
                this.horasts2_martes = totalh2_martes;
                //TOTAL DE HORAS MARTES
                var horas_Segundos = ((horast_acumuladas_martes * 3600)+(horas1_acumuladas_martes * 3600)+(horas2_acumuladas_martes * 3600))*this.tec_martes_panel;
                var minutos_Segundos = ((minutost_acumulados_martes * 60)+(minutos1_acumulados_martes * 60)+(minutos2_acumulados_martes * 60))*this.tec_martes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_martes = hours + ":" + minutes;   
                this.horasttotales_martes = totalhorast_martes;               

                //MIERCOLES
                //HORAS TRABAJADAS MIERCOLES
                var horas_Segundos = horast_acumuladas_miercoles * 3600;
                var minutos_Segundos = minutost_acumulados_miercoles * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_miercoles = hours + ":" + minutes;  
                //HORAS STAND BY [1] MIERCOLES
                var horas_Segundos = horas1_acumuladas_miercoles * 3600;
                var minutos_Segundos = minutos1_acumulados_miercoles * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_miercoles = hours + ":" + minutes; 
                //HORAS STAND BY [2] MIERCOLES
                var horas_Segundos = horas2_acumuladas_miercoles * 3600;
                var minutos_Segundos = minutos2_acumulados_miercoles * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_miercoles = hours + ":" + minutes;  
                //TOTAL TRABAJADAS MIERCOLES
                var horas_Segundos = (horast_acumuladas_miercoles * 3600)*this.tec_miercoles_panel;
                var minutos_Segundos = (minutost_acumulados_miercoles * 60)*this.tec_miercoles_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_miercoles = hours + ":" + minutes; 
                this.horast_miercoles = totalht_miercoles; 
                //TOTAL HORAS STAND BY [1] MIERCOLES
                var horas_Segundos = (horas1_acumuladas_miercoles * 3600)*this.tec_miercoles_panel;
                var minutos_Segundos = (minutos1_acumulados_miercoles * 60)*this.tec_miercoles_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_miercoles = hours + ":" + minutes; 
                this.horasts1_miercoles = totalh1_miercoles; 
                //TOTAL HORAS STAND BY [2] MIERCOLES
                var horas_Segundos = (horas2_acumuladas_miercoles * 3600)*this.tec_miercoles_panel;
                var minutos_Segundos = (minutos2_acumulados_miercoles * 60)*this.tec_miercoles_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_miercoles = hours + ":" + minutes;
                this.horasts2_miercoles = totalh2_miercoles;  
                //TOTAL DE HORAS MIERCOLES
                var horas_Segundos = ((horast_acumuladas_miercoles * 3600)+(horas1_acumuladas_miercoles * 3600)+(horas2_acumuladas_miercoles * 3600))*this.tec_miercoles_panel;
                var minutos_Segundos = ((minutost_acumulados_miercoles * 60)+(minutos1_acumulados_miercoles * 60)+(minutos2_acumulados_miercoles * 60))*this.tec_miercoles_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_miercoles = hours + ":" + minutes; 
                this.horasttotales_miercoles = totalhorast_miercoles;                 

                //JUEVES
                //HORAS TRABAJADAS JUEVES
                var horas_Segundos = horast_acumuladas_jueves * 3600;
                var minutos_Segundos = minutost_acumulados_jueves * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_jueves = hours + ":" + minutes; 
                //HORAS STAND BY [1] JUEVES
                var horas_Segundos = horas1_acumuladas_jueves * 3600;
                var minutos_Segundos = minutos1_acumulados_jueves * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_jueves = hours + ":" + minutes; 
                //HORAS STAND BY [2] JUEVES
                var horas_Segundos = horas2_acumuladas_jueves * 3600;
                var minutos_Segundos = minutos2_acumulados_jueves * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_jueves = hours + ":" + minutes;  
                //TOTAL TRABAJADAS JUEVES
                var horas_Segundos = (horast_acumuladas_jueves * 3600)*this.tec_jueves_panel;
                var minutos_Segundos = (minutost_acumulados_jueves * 60)*this.tec_jueves_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_jueves = hours + ":" + minutes; 
                this.horast_jueves = totalht_jueves; 
                //TOTAL HORAS STAND BY [1] JUEVES
                var horas_Segundos = (horas1_acumuladas_jueves * 3600)*this.tec_jueves_panel;
                var minutos_Segundos = (minutos1_acumulados_jueves * 60)*this.tec_jueves_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_jueves = hours + ":" + minutes; 
                this.horasts1_jueves = totalh1_jueves;
                //TOTAL HORAS STAND BY [2] JUEVES
                var horas_Segundos = (horas2_acumuladas_jueves * 3600)*this.tec_jueves_panel;
                var minutos_Segundos = (minutos2_acumulados_jueves * 60)*this.tec_jueves_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_jueves = hours + ":" + minutes;
                this.horasts2_jueves = totalh2_jueves;  
                //TOTAL DE HORAS JUEVES
                var horas_Segundos = ((horast_acumuladas_jueves * 3600)+(horas1_acumuladas_jueves * 3600)+(horas2_acumuladas_jueves * 3600))*this.tec_jueves_panel;
                var minutos_Segundos = ((minutost_acumulados_jueves * 60)+(minutos1_acumulados_jueves * 60)+(minutos2_acumulados_jueves * 60))*this.tec_jueves_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_jueves = hours + ":" + minutes; 
                this.horasttotales_jueves = totalhorast_jueves; 

                //VIERNES
                //HORAS TRABAJADAS VIERNES
                var horas_Segundos = horast_acumuladas_viernes * 3600;
                var minutos_Segundos = minutost_acumulados_viernes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_viernes = hours + ":" + minutes; 
                //HORAS STAND BY [1] VIERNES
                var horas_Segundos = horas1_acumuladas_viernes * 3600;
                var minutos_Segundos = minutos1_acumulados_viernes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_viernes = hours + ":" + minutes; 
                //HORAS STAND BY [2] VIERNES
                var horas_Segundos = horas2_acumuladas_viernes * 3600;
                var minutos_Segundos = minutos2_acumulados_viernes * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_viernes = hours + ":" + minutes;  
                //TOTAL TRABAJADAS VIERNES
                var horas_Segundos = (horast_acumuladas_viernes * 3600)*this.tec_viernes_panel;
                var minutos_Segundos = (minutost_acumulados_viernes * 60)*this.tec_viernes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_viernes = hours + ":" + minutes;  
                this.horast_viernes = totalht_viernes;
                //TOTAL HORAS STAND BY [1] VIERNES
                var horas_Segundos = (horas1_acumuladas_viernes * 3600)*this.tec_viernes_panel;
                var minutos_Segundos = (minutos1_acumulados_viernes * 60)*this.tec_viernes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_viernes = hours + ":" + minutes; 
                this.horasts1_viernes = totalh1_viernes;
                //TOTAL HORAS STAND BY [2] VIERNES
                var horas_Segundos = (horas2_acumuladas_viernes * 3600)*this.tec_viernes_panel;
                var minutos_Segundos = (minutos2_acumulados_viernes * 60)*this.tec_viernes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_viernes = hours + ":" + minutes; 
                this.horasts2_viernes = totalh2_viernes; 
                //TOTAL DE HORAS VIERNES
                var horas_Segundos = ((horast_acumuladas_viernes * 3600)+(horas1_acumuladas_viernes * 3600)+(horas2_acumuladas_viernes * 3600))*this.tec_viernes_panel;
                var minutos_Segundos = ((minutost_acumulados_viernes * 60)+(minutos1_acumulados_viernes * 60)+(minutos2_acumulados_viernes * 60))*this.tec_viernes_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_viernes = hours + ":" + minutes;
                this.horasttotales_viernes = totalhorast_viernes; 

                //SABADO
                //HORAS TRABAJADAS SABADO
                var horas_Segundos = horast_acumuladas_sabado * 3600;
                var minutos_Segundos = minutost_acumulados_sabado * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_sabado = hours + ":" + minutes; 
                //HORAS STAND BY [1] SABADO
                var horas_Segundos = horas1_acumuladas_sabado * 3600;
                var minutos_Segundos = minutos1_acumulados_sabado * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_sabado = hours + ":" + minutes; 
                //HORAS STAND BY [2] SABADO
                var horas_Segundos = horas2_acumuladas_sabado * 3600;
                var minutos_Segundos = minutos2_acumulados_sabado * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_sabado = hours + ":" + minutes;  
                //TOTAL TRABAJADAS SABADO
                var horas_Segundos = (horast_acumuladas_sabado * 3600)*this.tec_sabado_panel;
                var minutos_Segundos = (minutost_acumulados_sabado * 60)*this.tec_sabado_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_sabado = hours + ":" + minutes; 
                this.horast_sabado = totalht_sabado; 
                //TOTAL HORAS STAND BY [1] SABADO
                var horas_Segundos = (horas1_acumuladas_sabado * 3600)*this.tec_sabado_panel;
                var minutos_Segundos = (minutos1_acumulados_sabado * 60)*this.tec_sabado_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_sabado = hours + ":" + minutes; 
                this.horasts1_sabado = totalh1_sabado;
                //TOTAL HORAS STAND BY [2] SABADO
                var horas_Segundos = (horas2_acumuladas_sabado * 3600)*this.tec_sabado_panel;
                var minutos_Segundos = (minutos2_acumulados_sabado * 60)*this.tec_sabado_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_sabado = hours + ":" + minutes; 
                this.horasts2_sabado = totalh2_sabado; 
                //TOTAL DE HORAS SABADO
                var horas_Segundos = ((horast_acumuladas_sabado * 3600)+(horas1_acumuladas_sabado * 3600)+(horas2_acumuladas_sabado * 3600))*this.tec_sabado_panel;
                var minutos_Segundos = ((minutost_acumulados_sabado * 60)+(minutos1_acumulados_sabado * 60)+(minutos2_acumulados_sabado * 60))*this.tec_sabado_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_sabado = hours + ":" + minutes; 
                this.horasttotales_sabado = totalhorast_sabado;

                //DOMINGO
                //HORAS TRABAJADAS DOMINGO
                var horas_Segundos = horast_acumuladas_domingo * 3600;
                var minutos_Segundos = minutost_acumulados_domingo * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_domingo = hours + ":" + minutes; 
                //HORAS STAND BY [1] DOMINGO
                var horas_Segundos = horas1_acumuladas_domingo * 3600;
                var minutos_Segundos = minutos1_acumulados_domingo * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1_domingo = hours + ":" + minutes; 
                //HORAS STAND BY [2] DOMINGO
                var horas_Segundos = horas2_acumuladas_domingo * 3600;
                var minutos_Segundos = minutos2_acumulados_domingo * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2_domingo = hours + ":" + minutes;  
                //TOTAL TRABAJADAS DOMINGO
                var horas_Segundos = (horast_acumuladas_domingo * 3600)*this.tec_domingo_panel;
                var minutos_Segundos = (minutost_acumulados_domingo * 60)*this.tec_domingo_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht_domingo = hours + ":" + minutes;  
                this.horast_domingo = totalht_domingo;
                //TOTAL HORAS STAND BY [1] DOMINGO
                var horas_Segundos = (horas1_acumuladas_domingo * 3600)*this.tec_domingo_panel;
                var minutos_Segundos = (minutos1_acumulados_domingo * 60)*this.tec_domingo_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1_domingo = hours + ":" + minutes; 
                this.horasts1_domingo = totalh1_domingo;
                //TOTAL HORAS STAND BY [2] DOMINGO
                var horas_Segundos = (horas2_acumuladas_domingo * 3600)*this.tec_domingo_panel;
                var minutos_Segundos = (minutos2_acumulados_domingo * 60)*this.tec_domingo_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2_domingo = hours + ":" + minutes; 
                this.horasts2_domingo = totalh2_domingo; 
                //TOTAL DE HORAS DOMINGO
                var horas_Segundos = ((horast_acumuladas_domingo * 3600)+(horas1_acumuladas_domingo * 3600)+(horas2_acumuladas_domingo * 3600))*this.tec_domingo_panel;
                var minutos_Segundos = ((minutost_acumulados_domingo * 60)+(minutos1_acumulados_domingo * 60)+(minutos2_acumulados_domingo * 60))*this.tec_domingo_panel;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast_domingo = hours + ":" + minutes; 
                this.horasttotales_domingo = totalhorast_domingo;

                //TOTALES
                //TOTAL DE HORAS TRABAJADAS
                var horas_Segundos = ((horast_acumuladas_lunes * 3600)*this.tec_lunes_panel)+((horast_acumuladas_martes * 3600)*this.tec_martes_panel)+((horast_acumuladas_miercoles * 3600)*this.tec_miercoles_panel)+((horast_acumuladas_jueves * 3600)*this.tec_jueves_panel)+((horast_acumuladas_viernes * 3600)*this.tec_viernes_panel)+((horast_acumuladas_sabado * 3600)*this.tec_sabado_panel)+((horast_acumuladas_domingo * 3600)*this.tec_domingo_panel);
                var minutos_Segundos = ((minutost_acumulados_lunes * 60)*this.tec_lunes_panel)+((minutost_acumulados_martes * 60)*this.tec_martes_panel)+((minutost_acumulados_miercoles * 60)*this.tec_miercoles_panel)+((minutost_acumulados_jueves * 60)*this.tec_jueves_panel)+((minutost_acumulados_viernes * 60)*this.tec_viernes_panel)+((minutost_acumulados_sabado * 60)*this.tec_sabado_panel)+((minutost_acumulados_domingo * 60)*this.tec_domingo_panel);
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                ttotalht = hours + ":" + minutes; 
                //TOTAL DE HORAS STAND BY [1]
                var horas_Segundos = ((horas1_acumuladas_lunes * 3600)*this.tec_lunes_panel)+((horas1_acumuladas_martes * 3600)*this.tec_martes_panel)+((horas1_acumuladas_miercoles * 3600)*this.tec_miercoles_panel)+((horas1_acumuladas_jueves * 3600)*this.tec_jueves_panel)+((horas1_acumuladas_viernes * 3600)*this.tec_viernes_panel)+((horas1_acumuladas_sabado * 3600)*this.tec_sabado_panel)+((horas1_acumuladas_domingo * 3600)*this.tec_domingo_panel);
                var minutos_Segundos = ((minutos1_acumulados_lunes * 60)*this.tec_lunes_panel)+((minutos1_acumulados_martes * 60)*this.tec_martes_panel)+((minutos1_acumulados_miercoles * 60)*this.tec_miercoles_panel)+((minutos1_acumulados_jueves * 60)*this.tec_jueves_panel)+((minutos1_acumulados_viernes * 60)*this.tec_viernes_panel)+((minutos1_acumulados_sabado * 60)*this.tec_sabado_panel)+((minutos1_acumulados_domingo * 60)*this.tec_domingo_panel);
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                ttotalh1 = hours + ":" + minutes;
                //TOTAL DE HORAS STAND BY [2]
                var horas_Segundos = ((horas2_acumuladas_lunes * 3600)*this.tec_lunes_panel)+((horas2_acumuladas_martes * 3600)*this.tec_martes_panel)+((horas2_acumuladas_miercoles * 3600)*this.tec_miercoles_panel)+((horas2_acumuladas_jueves * 3600)*this.tec_jueves_panel)+((horas2_acumuladas_viernes * 3600)*this.tec_viernes_panel)+((horas2_acumuladas_sabado * 3600)*this.tec_sabado_panel)+((horas2_acumuladas_domingo * 3600)*this.tec_domingo_panel);
                var minutos_Segundos = ((minutos2_acumulados_lunes * 60)*this.tec_lunes_panel)+((minutos2_acumulados_martes * 60)*this.tec_martes_panel)+((minutos2_acumulados_miercoles * 60)*this.tec_miercoles_panel)+((minutos2_acumulados_jueves * 60)*this.tec_jueves_panel)+((minutos2_acumulados_viernes * 60)*this.tec_viernes_panel)+((minutos2_acumulados_sabado * 60)*this.tec_sabado_panel)+((minutos2_acumulados_domingo * 60)*this.tec_domingo_panel);
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                ttotalh2 = hours + ":" + minutes;
                //TOTAL DE HORAS TOTAL
                var horas_Segundos = (((horast_acumuladas_lunes * 3600)+(horas1_acumuladas_lunes * 3600)+(horas2_acumuladas_lunes * 3600))*this.tec_lunes_panel)+(((horast_acumuladas_martes * 3600)+(horas1_acumuladas_martes * 3600)+(horas2_acumuladas_martes * 3600))*this.tec_martes_panel)+(((horast_acumuladas_miercoles * 3600)+(horas1_acumuladas_miercoles * 3600)+(horas2_acumuladas_miercoles * 3600))*this.tec_miercoles_panel)+(((horast_acumuladas_jueves * 3600)+(horas1_acumuladas_jueves * 3600)+(horas2_acumuladas_jueves * 3600))*this.tec_jueves_panel)+(((horast_acumuladas_viernes * 3600)+(horas1_acumuladas_viernes * 3600)+(horas2_acumuladas_viernes * 3600))*this.tec_viernes_panel)+(((horast_acumuladas_sabado * 3600)+(horas1_acumuladas_sabado * 3600)+(horas2_acumuladas_sabado * 3600))*this.tec_sabado_panel)+(((horast_acumuladas_domingo * 3600)+(horas1_acumuladas_domingo * 3600)+(horas2_acumuladas_domingo * 3600))*this.tec_domingo_panel);
                var minutos_Segundos = (((minutost_acumulados_lunes * 60)+(minutos1_acumulados_lunes * 60)+(minutos2_acumulados_lunes * 60))*this.tec_lunes_panel)+(((minutost_acumulados_martes * 60)+(minutos1_acumulados_martes * 60)+(minutos2_acumulados_martes * 60))*this.tec_martes_panel)+(((minutost_acumulados_miercoles * 60)+(minutos1_acumulados_miercoles * 60)+(minutos2_acumulados_miercoles * 60))*this.tec_miercoles_panel)+(((minutost_acumulados_jueves * 60)+(minutos1_acumulados_jueves * 60)+(minutos2_acumulados_jueves * 60))*this.tec_jueves_panel)+(((minutost_acumulados_viernes * 60)+(minutos1_acumulados_viernes * 60)+(minutos2_acumulados_viernes * 60))*this.tec_viernes_panel)+(((minutost_acumulados_sabado * 60)+(minutos1_acumulados_sabado * 60)+(minutos2_acumulados_sabado * 60))*this.tec_sabado_panel)+(((minutost_acumulados_domingo * 60)+(minutos1_acumulados_domingo * 60)+(minutos2_acumulados_domingo * 60))*this.tec_domingo_panel);
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                ttotalhoras = hours + ":" + minutes; 
                this.ttotalhoras = ttotalhoras;                                                                                                                                                                

            //VALIDACION VARIABLES LUNES 
            fecha_lunes = fecha_lunes == "undefined" || fecha_lunes == undefined || fecha_lunes == ""? this.dias_semana[0] : fecha_lunes;
            wtg_lunes = wtg_lunes == "undefined" || wtg_lunes == undefined || wtg_lunes == "" ? "-" : wtg_lunes;
                if(wtg_lunes!="-"){
                wtg_lunes = wtg_lunes.filter((item,index)=>{
                  return wtg_lunes.indexOf(item) === index;
                })}
                if(wtg_lunes.toString().charAt(0)==","){
                wtg_lunes = wtg_lunes.slice(1)
                }
            this.wtg_lunes = wtg_lunes.toString();
            tecnicos_lunes = tecnicos_lunes == "undefined" || tecnicos_lunes == undefined || tecnicos_lunes == "0"? "" : tecnicos_lunes;
            //VALIDACION VARIABLES MARTES  
            fecha_martes = fecha_martes == "undefined" || fecha_martes == undefined || fecha_martes == "" ? this.dias_semana[1]  : fecha_martes;
            wtg_martes = wtg_martes == "undefined" || wtg_martes == undefined || wtg_martes == "" ? "-" : wtg_martes;
                if(wtg_martes!="-"){
                wtg_martes = wtg_martes.filter((item,index)=>{
                  return wtg_martes.indexOf(item) === index;
                })}  
                if(wtg_martes.toString().charAt(0)==","){
                wtg_martes = wtg_martes.slice(1)
                }                
            this.wtg_martes = wtg_martes.toString();          
            tecnicos_martes = tecnicos_martes == "undefined" || tecnicos_martes == undefined || tecnicos_martes == "0"? "" : tecnicos_martes;
            //VALIDACION VARIABLES MIERCOLES 
            fecha_miercoles = fecha_miercoles == "undefined" || fecha_miercoles == undefined || fecha_miercoles == "" ? this.dias_semana[2]  : fecha_miercoles;
            wtg_miercoles = wtg_miercoles == "undefined" || wtg_miercoles == undefined || wtg_miercoles == "" ? "-" : wtg_miercoles;
                if(wtg_miercoles!="-"){                
                wtg_miercoles = wtg_miercoles.filter((item,index)=>{
                  return wtg_miercoles.indexOf(item) === index;
                })} 
                if(wtg_miercoles.toString().charAt(0)==","){
                wtg_miercoles = wtg_miercoles.slice(1)
                }                
            this.wtg_miercoles = wtg_miercoles.toString();                
            tecnicos_miercoles = tecnicos_miercoles == "undefined" || tecnicos_miercoles == undefined || tecnicos_miercoles == "0"? "" : tecnicos_miercoles;
            //VALIDACION VARIABLES JUEVES
            fecha_jueves = fecha_jueves == "undefined" || fecha_jueves == undefined || fecha_jueves == "" ? this.dias_semana[3]  : fecha_jueves;
            wtg_jueves = wtg_jueves == "undefined" || wtg_jueves == undefined || wtg_jueves == "" ? "-" : wtg_jueves;
                if(wtg_jueves!="-"){                
                wtg_jueves = wtg_jueves.filter((item,index)=>{
                  return wtg_jueves.indexOf(item) === index;
                })} 
                if(wtg_jueves.toString().charAt(0)==","){
                wtg_jueves = wtg_jueves.slice(1)
                }                
            this.wtg_jueves = wtg_jueves.toString();              
            tecnicos_jueves = tecnicos_jueves == "undefined" || tecnicos_jueves == undefined || tecnicos_jueves == "0"? "" : tecnicos_jueves;            
            //VALIDACION VARIABLES VIERNES  
            fecha_viernes = fecha_viernes == "undefined" || fecha_viernes == undefined || fecha_viernes == "" ? this.dias_semana[4]  : fecha_viernes;
            wtg_viernes = wtg_viernes == "undefined" || wtg_viernes == undefined || wtg_viernes == "" ? "-" : wtg_viernes;
                if(wtg_viernes!="-"){                
                wtg_viernes = wtg_viernes.filter((item,index)=>{
                  return wtg_viernes.indexOf(item) === index;
                })} 
                if(wtg_viernes.toString().charAt(0)==","){
                wtg_viernes = wtg_viernes.slice(1)
                }                 
            this.wtg_viernes = wtg_viernes.toString();            
            tecnicos_viernes = tecnicos_viernes == "undefined" || tecnicos_viernes == undefined || tecnicos_viernes == "0"? "" : tecnicos_viernes;
            //VALIDACION VARIABLES SABADO 
            fecha_sabado = fecha_sabado == "undefined" || fecha_sabado == undefined || fecha_sabado == "" ? this.dias_semana[5]  : fecha_sabado;
            wtg_sabado = wtg_sabado == "undefined" || wtg_sabado == undefined || wtg_sabado == "" ? "-" : wtg_sabado;
                if(wtg_sabado!="-"){                
                wtg_sabado = wtg_sabado.filter((item,index)=>{
                  return wtg_sabado.indexOf(item) === index;
                })}   
                if(wtg_sabado.toString().charAt(0)==","){
                wtg_sabado = wtg_sabado.slice(1)
                }                 
            this.wtg_sabado = wtg_sabado.toString();            
            tecnicos_sabado = tecnicos_sabado == "undefined" || tecnicos_sabado == undefined || tecnicos_sabado == "0"? "" : tecnicos_sabado;            
            //VALIDACION VARIABLES DOMINGO  
            fecha_domingo = fecha_domingo == "undefined" || fecha_domingo == undefined || fecha_domingo == "" ? this.dias_semana[6]  : fecha_domingo;
            wtg_domingo = wtg_domingo == "undefined" || wtg_domingo == undefined || wtg_domingo == "" ? "-" : wtg_domingo;
                if(wtg_domingo!="-"){                
                wtg_domingo = wtg_domingo.filter((item,index)=>{
                  return wtg_domingo.indexOf(item) === index;
                })} 
                if(wtg_domingo.toString().charAt(0)==","){
                wtg_domingo = wtg_domingo.slice(1)
                }                
            this.wtg_domingo = wtg_domingo.toString();            
            tecnicos_domingo = tecnicos_domingo == "undefined" || tecnicos_domingo == undefined || tecnicos_domingo == "0"? "" : tecnicos_domingo;
        },
        // Inicio funciones para la generacion del objeto de reporte semanal
        async reporteSemanal( semana , data ){
            const dias_semana =[ 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes' ];
            // OBTENIENDO LAS FECHAS DE ENTRE LUNES Y VIERNES
            const DIAS_L_A_V = semana.filter( dia => dias_semana.includes( this.obtenerDiaSemana( dia )));
        
            const REPORTES_DIARIOS_L_A_V = [];
            for( const dia of DIAS_L_A_V){
                const response = await this.reporteDiario( data, dia)
                REPORTES_DIARIOS_L_A_V.push( response )
            }
            //  ************************************  APLICACION DE LA REGLA DEL CRUCE DE LAS 47:30 HORAS SEMANALES  ********************
            /**
             * La regla que se trata de cuplir en este bloque de codigo señalado es la que nos dice:
             * "Una vez un tecnico alcanza las 47:30 horas efectivas semanales el resto de horas efectivas o que puedan ser contadas como efectivas,tendran que ser contadas como extras"
             * 
             * Para esto se tiene que tener en cuenta lo siguiente:
             * -Para alcanzar las 47:30 horas efectivas semanales tenemos que tomar unicamente en cuenta si en los dias de entre Lunes y Viernes se cumplio la jornada diario a de 9:30 horas.
             * Entonces por dia se podra sumar un Maxio de 9:30 horas a la cuenta del conteo de las horas efectivas semanales que es de 47:30., REASALTO, maximo cada dia podremos agregar 9:30 horas a la cuenta semanal de 47:30 horas.
             * Para que lo anterior cobre un poco de sentido ya que en ocasiones veremos que en el reporte nos dice que las horas efectivas a lo mejor son de unicamente 08:10, sera mejor guarnos de las "horas trabajadas" ya que en estas tenemos reflejadas tanto las horas que cuentan para ser efectivas y las horas stand by, estas dos horas, las de stand by y horas que cuentas para ser efectivas como las horas de actividades agenas a las stand by y hora de comida, nos ayudan a saber de una manera mas facil si una jornada diaria de 9:30 fue alcanzada. Pero aqui esta el punto al que quiero apuntar. AUNQUE LAS HORAS TRABAJADAS SEAN MAYORES A 9:30 UNICAMENTE SUMAREMOS A LA CUENTA SEMANAL DE 47:30, LAS 9:30 HORAS DE JORNADA DIARIA, PERO, SI HAY MENOS DE 9:30 SIMPLE Y SENCILLAMENTE SE SUMARA A LA CUENTA DE LAS 47:30 HORAS SEMANALES LA CANTIDAD DE HORAS QUE SE HAYAN ALCANZADO ESE DIA.
             * Bueno con todo lo anterior sabiendo que la unica forma de que se alcance las 47:30 horas semanales es que todos los dias hasta el viernes se sumen a la cuenta semanal 9:30 horas, por lo que los dias sabados y domindos si es que tienen actividaes, toda aquella actividad que pueda ser contabilizada como HORA EFECTIVA tendra que pasar automaticamente a HORA EXTRA. Sin embargo que pasa si llegamos a sabado y la cuenta de 47:30 horas no fue alcanzada?
             * Respondiendo a la pregunta plateada en el parrafo anterior, si se llega al dia sabado y la cuota semanl no ha sido alcanzada tendremos que tomar el sabado con un calculo de horas similar al que se hace de Lunes a Viernes conla diferencia de que si se alcanzan las 47:30 horas durante el dia sabado solo se contabilizaran las horas efectivas que faltaban para completar la Jornada semanal de 47:30 horas y el resto de actividades pasara a ser HORAS EXTRA, esta regla es la mas complicada que se tiene hasta este momnento en este proceso y es la que se aplica en este codigo, asi que si estas aqui por alguna modficicacion requerida con el ciente ten en cuenta todo lo anterior explicado.
             *  
            */
            // CALCULANDO LA SUMATORIA DE LAS HORAS EFETIVAS PARA VER SI SE ALCANZA O NO LAS 47:30 HORS
            const CUENTA_DE_HORAS_EFECTIVAS_SEMANALES = REPORTES_DIARIOS_L_A_V.reduce( ( acumulador , { HORAS_INDIVIDUALES } ) => this.SumatoriaHorasTrabajadas([ acumulador, HORAS_INDIVIDUALES.HORAS_TRABAJADAS > "09:30" ? "09:30": HORAS_INDIVIDUALES.HORAS_TRABAJADAS ]) ,"00:00");
        
            const dias_fin_semana =[ 'Domingo', 'Sábado' ];
            // OBTENIENDO LAS FECHAS DE ENTRE SABADO Y DOMINGO
            const DIAS_S_A_D = semana.filter( dia => dias_fin_semana.includes( this.obtenerDiaSemana( dia )));
        
            const REPORTES_FS = [];
            if( CUENTA_DE_HORAS_EFECTIVAS_SEMANALES >= "47:30"){
                for( const dia of DIAS_S_A_D ){
                    const response = await this.reporteDiarioHEigualaExtra( data, dia);
                    REPORTES_FS.push( response );
                }
            } else {
                //este else es para cuando se llegue al sabado y la hora de cruce 47:30 horas no se haya cruzado aun pero aun falta itroducir esa regla y ademas ver como integrarla en el codigo, cuando sea integrada elimina este comentario.
                for( const dia of DIAS_S_A_D ){
                    // const response = await this.reporteDiario( data, dia);
                    const response = await this.reporteDiarioHEigualaExtra( data, dia);
                    REPORTES_FS.push( response )
                    
                }
            }
            // console.log( REPORTES_FS );
        
            const REPORTES_DIARIOS = [ ...REPORTES_DIARIOS_L_A_V, ...REPORTES_FS ]
            /* ************************************************************************************************************************** */
        
            // CALCULO DEL TOTAL GENERAL DE HORAS EFECTIVAS
            const TOTALG_HORAS_EFECTIVAS = this.SumatoriaHorasTrabajadas( REPORTES_DIARIOS.map( ( dia ) => dia['HORAS_EQUIPO']['TOTAL_EFECTIVAS'] ));
        
            // CALCULO DEL TOTAL GENERAL DE HORAS EXTRA TOTALES
            const TOTALG_HORAS_EXTRA = this.SumatoriaHorasTrabajadas( REPORTES_DIARIOS.map( ( dia ) => dia['HORAS_EQUIPO']['HORAS_EXTRA_TOTALES'] ));
        
            // CALCULO DEL TOTAL GENERAL DE HORAS STAND BY 1
            const TOTALG_HORAS_STAND_BY_1 = this.SumatoriaHorasTrabajadas( REPORTES_DIARIOS.map( ( dia ) => dia['HORAS_EQUIPO']['HORAS_STANDBY_1_TOTALES'] ));
        
            // CALCULO DEL TOTAL GENERAL DE HORAS STAND BY 2
            const TOTALG_HORAS_STAND_BY_2 = this.SumatoriaHorasTrabajadas( REPORTES_DIARIOS.map( ( dia ) => dia['HORAS_EQUIPO']['HORAS_STANDBY_2_TOTALES'] ));
        
            // CALCULO DEL TOTAL GENERAL DEL TOTAL DE HORAS EN REPORTES DIARIOS
            const TOTALG_HORAS_TOTAL_DE_HORAS = this.SumatoriaHorasTrabajadas( REPORTES_DIARIOS.map( ( dia ) => dia['HORAS_EQUIPO']['TOTAL_DE_HORAS'] ));
        
            return {
                "REPORTE_SEMANAL":{
                    "REPORTES_DIARIOS_DE_LA_SEMANA": REPORTES_DIARIOS,
                    "TOTALES": {
                        TOTALG_HORAS_EFECTIVAS,
                        TOTALG_HORAS_EXTRA,
                        TOTALG_HORAS_STAND_BY_1,
                        TOTALG_HORAS_STAND_BY_2,
                        TOTALG_HORAS_TOTAL_DE_HORAS
                    }
                }
            }
        },
        // console.log(reporteSemanal( semana ));
        async reporteDiario( data , fecha ) {
            const dia = data.filter( (dia) => dia.FECHA == fecha );
            // console.log( dia); 
            const DIA_DE_LA_SEMANA = this.obtenerDiaSemana( fecha );
            // console.log( DIA_DE_LA_SEMANA );
            if( dia.length == 0 ){
                return { 
                    "DIA": DIA_DE_LA_SEMANA,
                    "FECHA": fecha,
                    "WTGS": "-",
                    "#TECNICOS": "-",
                    "HORAS_INDIVIDUALES" : {
                        HORAS_TRABAJADAS: "00:00",
                        HORAS_EFECTIVAS: "00:00",
                        HORAS_EXTRA: "00:00",
                        HORAS_STAND_BY_1: "00:00",
                        HORAS_STAND_BY_2: "00:00"
                    },
                    "HORAS_EQUIPO":{
                        TOTAL_EFECTIVAS: "00:00",
                        HORAS_EXTRA_TOTALES: "00:00",
                        HORAS_STANDBY_1_TOTALES: "00:00",
                        HORAS_STANDBY_2_TOTALES: "00:00",
                        TOTAL_DE_HORAS: "00:00"
                    }
                }
            }
            
            const ACTIVIDADESCONTABLES = dia.filter( (dia) => dia.ACTIVIDAD != "Hora de comida " );
        
            // OBTENER LOS WTG´S
            const WTG = this.obtenerWTGS( ACTIVIDADESCONTABLES );
        
            // OBTENER TECNICOS
            const URL = `${GLOBAL_APISERVER}/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=${this.id}&fecha=${fecha}`;
            const TOKEN = GLOBAL_TOKEN;
            const SESION = GLOBAL_SESION;
            const { tecnicos } = await this.getTecnicos( URL ,TOKEN , SESION);
        
            // CALCULO DE HORAS TRABAJADAS
            const HORAS_TRABAJADAS = this.horasTotales( ACTIVIDADESCONTABLES );
        
            // CALCULO DE HORAS EFECTIVAS
            const { HORAS_EFECTIVAS , TIEMPO_EXTRA_RESIDUAL , ACTIVIDAD_QUIEBRE } = this.calculoHorasEfectivas( ACTIVIDADESCONTABLES );
        
            // CALCULO DE HORAS EXTRA
            const HORAS_EXTRA = this.calculoHorasExtra( ACTIVIDADESCONTABLES , ACTIVIDAD_QUIEBRE , TIEMPO_EXTRA_RESIDUAL );
            
            // CALCULO DE HORAS STAND BY 1
            const HORAS_STAND_BY_1 = this.horasTotales( ACTIVIDADESCONTABLES.filter( ( { HORA_STAND, MOTIVO } ) => HORA_STAND == true && MOTIVO == '1'));
        
            // CALCULO DE HORAS STAND BY 2
            const HORAS_STAND_BY_2 = this.horasTotales( ACTIVIDADESCONTABLES.filter( ( { HORA_STAND, MOTIVO } ) => HORA_STAND == true && MOTIVO == '2'));
            
            // CALCULO DE TOTAL HORAS EFECTIVAS
            const TOTAL_EFECTIVAS = this.MultiplicacionTecnicosHoras( HORAS_EFECTIVAS, tecnicos.length );
            const HORAS_EXTRA_TOTALES = this.MultiplicacionTecnicosHoras( HORAS_EXTRA, tecnicos.length );
            const HORAS_STANDBY_1_TOTALES = this.MultiplicacionTecnicosHoras( HORAS_STAND_BY_1, tecnicos.length );
            const HORAS_STANDBY_2_TOTALES = this.MultiplicacionTecnicosHoras( HORAS_STAND_BY_2, tecnicos.length );
        
            // RETORNO DEL REPORTE DEL DIA
            return { 
                "DIA": DIA_DE_LA_SEMANA,
                "FECHA": fecha,
                "WTGS": WTG,
                "#TECNICOS": tecnicos.length,
                "HORAS_INDIVIDUALES" : {
                    HORAS_TRABAJADAS,
                    HORAS_EFECTIVAS,
                    HORAS_EXTRA,
                    HORAS_STAND_BY_1,
                    HORAS_STAND_BY_2
                },
                "HORAS_EQUIPO":{
                    TOTAL_EFECTIVAS ,
                    HORAS_EXTRA_TOTALES ,
                    HORAS_STANDBY_1_TOTALES ,
                    HORAS_STANDBY_2_TOTALES ,
                    TOTAL_DE_HORAS: this.SumatoriaHorasTrabajadas([ TOTAL_EFECTIVAS, HORAS_EXTRA_TOTALES, HORAS_STANDBY_1_TOTALES, HORAS_STANDBY_2_TOTALES])
                }
        
            }
        },
        horasTotales( array ){
            return array.reduce( ( acumulador , elemento) => this.SumatoriaHorasTrabajadas([ acumulador, this.RestaDeHoras( elemento.HORA_FIN, elemento.HORA_INICIO)]), "00:00");
        },
        calculoTiempoActividad( day ){
            return day.map( (element) => {
                const DURACION = this.RestaDeHoras( element.HORA_FIN, element.HORA_INICIO );
                return {
                    ...element,
                    DURACION
                }
            })
        },
        calculoHorasEfectivas( ACTIVIDADESCONTABLES ) {
            let acumuladorAntes = "00:00";
            const ACTIVIDADES_ANTES_QUIEBRE = ACTIVIDADESCONTABLES.filter( (dia) => {
                const tiempoJornada = this.SumatoriaHorasTrabajadas([ this.RestaDeHoras(dia.HORA_FIN , dia.HORA_INICIO) , acumuladorAntes ])
                acumuladorAntes = tiempoJornada;
                return tiempoJornada <= "09:30"
            });
            // CALCULAR EL TIEMPO DE SOBRA EN ACTIVIDAD DE CRUCE DE 9:30 HRS

            /*  este if es para el caso en que un dia no alcance ni siquierla las 9:30 horas se rompa el programa porque haria que el objeto que retorna esta funcion lleve un undefined lo que rompe el flujo de las demas funciones*/
            let TIEMPO_CONTABLE = "";
            if( acumuladorAntes < "09:30"){
                TIEMPO_CONTABLE = "00:00"
            } else{
                TIEMPO_CONTABLE = ( ACTIVIDADES_ANTES_QUIEBRE.length  != 0 ) ? this.RestaDeHoras( "09:30" ,this.horasTotales( ACTIVIDADES_ANTES_QUIEBRE )) : "00:00";
            }

            // CALCULO DE HORAS EFECTIVAS, falta agregar el tiempo de la actividad de quiebre donde 9:30 hrs son el maximo
            const CALCULO_HORAS_EFECTIVAS_ANTES_ACTIVIDAD_QUIEBRE = this.horasTotales( ACTIVIDADES_ANTES_QUIEBRE.filter( (dia) => dia.HORA_STAND != true ) );
        
            // CALCULO DE HORAS EFECTIVAS
            const HORAS_EFECTIVAS =  this.SumatoriaHorasTrabajadas([ CALCULO_HORAS_EFECTIVAS_ANTES_ACTIVIDAD_QUIEBRE, TIEMPO_CONTABLE ]);

            // SOBRANTE DE TIEMPO EXTRA
            const ACTIVIDADES_CALCULO_JORNADA = ( ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length] ) ? [...ACTIVIDADES_ANTES_QUIEBRE, ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length] ] : [...ACTIVIDADES_ANTES_QUIEBRE ];
            // const ACTIVIDADES_CALCULO_JORNADA = [...ACTIVIDADES_ANTES_QUIEBRE, ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length] ];
            const HORAS_TOTALES = this.horasTotales( ACTIVIDADES_CALCULO_JORNADA );
            const TIEMPO_EXTRA_RESIDUAL = this.RestaDeHoras( this.horasTotales( ACTIVIDADES_CALCULO_JORNADA ), "09:30");

            // Este if es para cuando la actividad de quiebre sea un stand by
            if ( "HORA_STAND" in ( ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length || 0] || {} ) ) {
                if ( ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length].HORA_STAND == true ) {
                    // SOBRANTE DE TIEMPO EXTRA - esto ya no tiene impacto cuando estos ifs se cumplen
                    const ACTIVIDADES_CALCULO_JORNADA = ( ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length] ) ? [...ACTIVIDADES_ANTES_QUIEBRE, ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length] ] : [...ACTIVIDADES_ANTES_QUIEBRE ];
                    return {
                        HORAS_EFECTIVAS: CALCULO_HORAS_EFECTIVAS_ANTES_ACTIVIDAD_QUIEBRE,
                        TIEMPO_EXTRA_RESIDUAL: "00:00",
                        ACTIVIDAD_QUIEBRE: ACTIVIDADES_CALCULO_JORNADA.length - 1
                    };
                } 
            }
            return {
                HORAS_EFECTIVAS,
                TIEMPO_EXTRA_RESIDUAL,
                ACTIVIDAD_QUIEBRE: ACTIVIDADES_CALCULO_JORNADA.length - 1
            };
        },
        elementosDespuesDelIndice( arr, indice ) {
            if (indice >= arr.length - 1 || indice < 0) {
                return [];
            }
            return arr.slice(indice + 1);
        },
        calculoHorasExtra( ACTIVIDADESCONTABLES , ACTIVIDAD_QUIEBRE , TIEMPO_EXTRA_RESIDUAL ){
            const ARRAY_TO_WORK = this.elementosDespuesDelIndice( ACTIVIDADESCONTABLES , ACTIVIDAD_QUIEBRE );
            const TIEMPO_FALTANTE = this.horasTotales( ARRAY_TO_WORK.filter( ( dia ) => dia.HORA_STAND != true ) );
            return this.SumatoriaHorasTrabajadas( [ TIEMPO_EXTRA_RESIDUAL , TIEMPO_FALTANTE ] );
        },
        obtenerDiaSemana(fecha) {
            const diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        
            const partesFecha = fecha.split('-');
            const año = parseInt(partesFecha[0]);
            const mes = parseInt(partesFecha[1]) - 1; // Los meses en JavaScript van de 0 a 11
            const dia = parseInt(partesFecha[2]);
        
            const fechaObjeto = new Date(año, mes, dia);
            const diaSemana = fechaObjeto.getDay();
        
            return diasSemana[diaSemana];
        },
        obtenerWTGS( ACTIVIDADESCONTABLES ){
            const WTG = ACTIVIDADESCONTABLES.filter( ( {NOMBRE} ) => NOMBRE )
            const WTG_ENCONTRADOS = [];
            WTG.forEach(element => {
                if( WTG_ENCONTRADOS.length == 0){
                    WTG_ENCONTRADOS.push( element );
                } else if( WTG_ENCONTRADOS.length != 0 && WTG_ENCONTRADOS.find( ( {NOMBRE} ) => element.NOMBRE == NOMBRE )){
                    return;
                } else {
                    WTG_ENCONTRADOS.push( element );
                }
            });
            return WTG_ENCONTRADOS.reduce( ( acumulador , { NOMBRE }) => acumulador + "," + NOMBRE , "").substring(1);
        },
        async getTecnicos( url, token, sesion ){
            const headers = {
                'sesion': sesion,
                'token': token
            }
            const response = await fetch( url,{
                method: "GET",
                headers: headers
            });
            return await response.json();
        },
        async reporteDiarioHEigualaExtra( data , fecha ) {
            const dia = data.filter( (dia) => dia.FECHA == fecha );
            // console.log( dia); 
            const DIA_DE_LA_SEMANA = this.obtenerDiaSemana( fecha );
            // console.log( DIA_DE_LA_SEMANA );
            if( dia.length == 0 ){
                return { 
                    "DIA": DIA_DE_LA_SEMANA,
                    "FECHA": fecha,
                    "WTGS": "-",
                    "#TECNICOS": "-",
                    "HORAS_INDIVIDUALES" : {
                        HORAS_TRABAJADAS: "00:00",
                        HORAS_EFECTIVAS: "00:00",
                        HORAS_EXTRA: "00:00",
                        HORAS_STAND_BY_1: "00:00",
                        HORAS_STAND_BY_2: "00:00"
                    },
                    "HORAS_EQUIPO":{
                        TOTAL_EFECTIVAS: "00:00",
                        HORAS_EXTRA_TOTALES: "00:00",
                        HORAS_STANDBY_1_TOTALES: "00:00",
                        HORAS_STANDBY_2_TOTALES: "00:00",
                        TOTAL_DE_HORAS: "00:00"
                    }
                }
            }
            
            const ACTIVIDADESCONTABLES = dia.filter( (dia) => dia.ACTIVIDAD != "Hora de comida " );
            // console.log( ACTIVIDADESCONTABLES );
            // OBTENER LOS WTG´S
            const WTG = this.obtenerWTGS( ACTIVIDADESCONTABLES );
        
            // OBTENER TECNICOS
            const URL = `${GLOBAL_APISERVER}/private/vindgroup/tecnicos/actividades_dia/?id_proyecto=${this.id}&fecha=${fecha}`;
            const TOKEN = GLOBAL_TOKEN;
            const SESION = GLOBAL_SESION;
            const { tecnicos } = await this.getTecnicos( URL ,TOKEN , SESION);
        
            // CALCULO DE HORAS TRABAJADAS
            const HORAS_TRABAJADAS = this.horasTotales( ACTIVIDADESCONTABLES );
        
            
            // CALCULO DE HORAS STAND BY 1
            const HORAS_STAND_BY_1 = this.horasTotales( ACTIVIDADESCONTABLES.filter( ( { HORA_STAND, MOTIVO } ) => HORA_STAND == true && MOTIVO == '1'));
            
            // CALCULO DE HORAS STAND BY 2
            const HORAS_STAND_BY_2 = this.horasTotales( ACTIVIDADESCONTABLES.filter( ( { HORA_STAND, MOTIVO } ) => HORA_STAND == true && MOTIVO == '2'));
            
            // CALCULO DE HORAS EFECTIVAS
            const HORAS_EFECTIVAS = "00:00"
        
            // CALCULO DE HORAS EXTRA
            const HORAS_EXTRA = this.RestaDeHoras( HORAS_TRABAJADAS , this.SumatoriaHorasTrabajadas([ HORAS_STAND_BY_1 , HORAS_STAND_BY_2 ]));
        
            // CALCULO DE TOTAL HORAS EFECTIVAS
            const TOTAL_EFECTIVAS = this.MultiplicacionTecnicosHoras( HORAS_EFECTIVAS, tecnicos.length );
            const HORAS_EXTRA_TOTALES = this.MultiplicacionTecnicosHoras( HORAS_EXTRA, tecnicos.length );
            const HORAS_STANDBY_1_TOTALES = this.MultiplicacionTecnicosHoras( HORAS_STAND_BY_1, tecnicos.length );
            const HORAS_STANDBY_2_TOTALES = this.MultiplicacionTecnicosHoras( HORAS_STAND_BY_2, tecnicos.length );
        
            // RETORNO DEL REPORTE DEL DIA
            return { 
                "DIA": DIA_DE_LA_SEMANA,
                "FECHA": fecha,
                "WTGS": WTG,
                "#TECNICOS": tecnicos.length,
                "HORAS_INDIVIDUALES" : {
                    HORAS_TRABAJADAS,
                    HORAS_EFECTIVAS,
                    HORAS_EXTRA,
                    HORAS_STAND_BY_1,
                    HORAS_STAND_BY_2
                },
                "HORAS_EQUIPO":{
                    TOTAL_EFECTIVAS ,
                    HORAS_EXTRA_TOTALES ,
                    HORAS_STANDBY_1_TOTALES ,
                    HORAS_STANDBY_2_TOTALES ,
                    TOTAL_DE_HORAS: this.SumatoriaHorasTrabajadas([ TOTAL_EFECTIVAS, HORAS_EXTRA_TOTALES, HORAS_STANDBY_1_TOTALES, HORAS_STANDBY_2_TOTALES])
                }
        
            }
        },
        TimeForm( time ){
            if( time > 0 && time < 10 ) return `0${time}`;
            if( time <= 0 ) return `00`;
            return time.toString()
        },
        SumatoriaHorasTrabajadas( array ){
        
            const horas_minutos = array.map( element => element.split( ":" ).map( item => parseInt( item ) ) );
            
            const horas_acumuladas = horas_minutos.reduce( (Acumulador, element) => Acumulador + element[0], 0 );
            const minutos_acumulados = horas_minutos.reduce( (Acumulador, element) => Acumulador + element[1], 0 );
        
            if( minutos_acumulados >= 60 ){
        
                return `${ this.TimeForm( horas_acumuladas + Math.trunc( minutos_acumulados / 60) ) }:${ this.TimeForm( minutos_acumulados % 60 ) }`;
        
            } else {
                
                return `${ this.TimeForm( horas_acumuladas ) }:${ this.TimeForm( minutos_acumulados ) }`;
        
            }
        },
        MultiplicacionTecnicosHoras( hora , nTencnicos = 0 ){
        
            const [ horas , minutos ] = hora.split( ":" ).map( element => parseInt( element ) );
        
            let HORAS_TOTALES = horas * nTencnicos;
            let MINUTOS = minutos * nTencnicos;
        
            if( MINUTOS >= 60){
                HORAS_TOTALES += Math.trunc( MINUTOS / 60 );
                return `${ this.TimeForm( HORAS_TOTALES ) }:${ this.TimeForm( Math.trunc( MINUTOS % 60 ) )}`
            } else {
                return `${ this.TimeForm( HORAS_TOTALES ) }:${ this.TimeForm( MINUTOS ) }`
            }
        },
        RestaDeHoras( hora1 , hora2 ){
            if( hora1 < hora2 ) return "00:00"; 
            const [ horaExtra , minutoExtra ] = hora1.split( ":" ).map( element => parseInt( element ) );
            const [ horaStandby, minutoStandby ] = hora2.split( ":" ).map( element => parseInt( element ) );
            
            if( horaExtra < horaStandby ) return;
        
            const horasTotales = horaExtra - horaStandby ;
            
            if ( minutoExtra < minutoStandby && horaExtra === horaStandby ) {
        
                return;
        
            } else if ( minutoExtra < minutoStandby ){
                const minutosAcumulados = ( horasTotales * 60 ) + minutoExtra ;
                const  minutosTotales = minutosAcumulados - minutoStandby ;
        
                return `${ this.TimeForm( Math.trunc( minutosTotales / 60) ) }:${ this.TimeForm( minutosTotales % 60 ) }`;
        
            } else {
        
                return `${ this.TimeForm( horaExtra - horaStandby ) }:${ this.TimeForm( minutoExtra - minutoStandby ) }`;
                
            }
        },
        obtenerFechasEnRango(fechaInicio, fechaFin) {
            const fechas = [];
            const fechaActual = new Date(fechaInicio);

            while (fechaActual <= new Date(fechaFin)) {
                fechas.push(fechaActual.toISOString().split('T')[0]);
                fechaActual.setDate(fechaActual.getDate() + 1);
            }

            return fechas;
        }
        // Final de funciones para la generacion del objeto de reporte semanal
    }
});

