axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        id_proyecto: null, 
        dias: [],
        horast_dias: [],
        fechas_fin: [],
        semanas: [],
        semanas_prueba: [],
        select_dia: '',
        proyecto: {},
        tecnicos: 0,
        tec_lunes: 0,
        tec_martes: 0,
        tec_miercoles: 0,
        tec_jueves: 0,
        tec_viernes: 0,
        tec_sabado: 0,
        tec_domingo: 0,
        actividades: [],
        tecnicos_reporte: [],
        tecnicos_reporte_nombres: "",
        fecha: "",
        firma: "",
        dias_semana: [],
        fecha_inicio_semana: "",
        fecha_fin_semana: "",
        t_lider: [],
        fecha_act: "",
        reporte: "",
        id_cliente_encargado: "",
        encargado_o_cliente: "",
        actividadesS: [],
        fecha_fin: '',
        repo: global_reposerver + '/public/',
        acreditado: {},
        supervisor: {},
        check: [],
        reportesFirmadosDay: [],
        reportesFirmadosWeek: [],
        reporteFecha: "",
        tecnicosNombre: {},
        tecnicos_nombre: [],
        weekNumber: 0,
        calendario: null,
        horasBitacora: [],
        horasDiariasD: [],
        horasNoTrab: [],
        totalesHoras: {},
        totalHorasProyecto: 0,
        proyecto_cotizacion: [],
        infoCotizacionProyecto: [],
        costo: 0,
        costo_total: 0,
        id_proyecto_cotizacion: null,
        cotizaciones: [],
        total: 0,
        showCotizacion: true,
        logo_empresa: "",
        existe_logo: false,
        bandFirma: false,
        estaFirmado: "",
        segundosExtraG: 0,
        showGrafica: false,
        horasTotales: 0,
        horasExtratotales: 0,
        horasStandby_1: 0,
        horasStandby_2: 0,
        diff: 0, 
        aerogeneradores_intervenidos:[],
        nombresTecnicos: "",
        idContratista: null,
        numTecnicosDia: 0,
        informacion_de_aerogeneradores: [],
        reporte_checklist_pdf:'',
        actividdes_de_la_semana:[],
        reporteSemanalInforme: {}
    },

    async mounted () {

        this.id_proyecto= proyecto; 
        await this.obtener_id();    
        await this.obtenerProyecto();
        await this.obtenerFechas();
        this.obtenerNombresTecnicos();
        this.fecha_actual();         
        await this.getReportesCheck();
        this.introJS();        
        await this.getHorasByChart();
        await this.carga_aerogeneradores();
        await this.iterarSemanas();
        await this.getProyectoCotizacion();
        await this.getInformacionCotizacion();
        await this.obtener_costos();
        await this.obtener_cotizaciones();
        console.log(correo);
        console.log("las semanitas son desde el mounted son: ",this.semanas);
        this.informacion_de_aerogeneradores = await this.informacion_de_checklist( this.aerogeneradores_intervenidos);
    },
    methods: {
        obtenerFechas: async function(){
            axios.get(global_apiserver + "/public/vindgroup/get/dias/firma/proyectos/?id_proy=" + proyecto).
            then(response => {
              let arr = response.data.data;
              if(response.data.data.length > 0){
                let fechaLg = [];
                for(let i = 0; i< arr.length; i++){
                  let fecha = new Date(arr[i].FECHA);
                  fecha.setMinutes(fecha.getMinutes() + fecha.getTimezoneOffset());
                  let options = {year: 'numeric', month: 'long', day: 'numeric'};
                  let dateLgAux = fecha.toLocaleDateString("es-MX", options);
                  fechaLg[i] = {FECHA: arr[i].FECHA, FORMATO: dateLgAux};
                }
                this.dias = fechaLg;
                this.obtenerSemana();   
                this.horasDiarias();  
                
                           
              }else{
                this.dias = {FECHA: "No hay datos"};
                this.semanas = {FECHA: "No hay datos"};
              }
            }).catch(error => {
              console.log(error);
            });
         },
       horasDiarias: async function(){
            let th = this;
            var segundosExtraTotales = 0;
            let horas_totales_diarias = [];
            for(let i = 0; i < this.dias.length; i++) {  
            //VARIABLES
            let horast= 0,horast_acumuladas = 0,minutost_acumulados = 0,horas1= 0,horas1_acumuladas = 0,minutos1_acumulados = 0,horas2= 0,horas2_acumuladas = 0,minutos2_acumulados = 0;
            let totalht=0,totalh1=0,totalh2=0,totalhorast=0; 
            let tecnicos = this.tecnicos;   
                await this.obtener_actividades(this.dias[i].FECHA);
                for(let j = 0; j < this.actividades.length; j++) {
                if(this.actividades[j].HORA_INICIO){
                    var inicio = moment(this.actividades[j].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividades[j].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS
                    if(this.actividades[j].HORA_STAND){
                        if(this.actividades[j].MOTIVO==1){
                        horas1_acumuladas += parseFloat(horas);
                        minutos1_acumulados += parseFloat(minutos); 
                        }
                        if(this.actividades[j].MOTIVO==2){
                        horas2_acumuladas += parseFloat(horas);
                        minutos2_acumulados += parseFloat(minutos);                             
                        }
                        }else if(this.actividades[j].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas += parseFloat(horas);
                        minutost_acumulados += parseFloat(minutos);  
                        }                    
                    }
                }
                //HORAS TRABAJADAS 
                var horas_Segundos = horast_acumuladas * 3600;
                var minutos_Segundos = minutost_acumulados * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                if (segundos-34200>0) segundosExtraTotales = segundosExtraTotales+((segundos-34200)*tecnicos);
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast = hours + ":" + minutes;  
                //HORAS STAND BY [1] 
                var horas_Segundos = horas1_acumuladas* 3600;
                var minutos_Segundos = minutos1_acumulados * 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas1 = hours + ":" + minutes; 
                //HORAS STAND BY [2] 
                var horas_Segundos = horas2_acumuladas * 3600;
                var minutos_Segundos = minutos2_acumulados* 60;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horas2 = hours + ":" + minutes;  
                //TOTAL TRABAJADAS 
                var horas_Segundos = (horast_acumuladas * 3600)*tecnicos;
                var minutos_Segundos = (minutost_acumulados * 60)*tecnicos;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalht = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [1]
                var horas_Segundos = (horas1_acumuladas * 3600)*tecnicos;
                var minutos_Segundos = (minutos1_acumulados * 60)*tecnicos;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh1 = hours + ":" + minutes;  
                //TOTAL HORAS STAND BY [2] 
                var horas_Segundos = (horas2_acumuladas * 3600)*tecnicos;
                var minutos_Segundos = (minutos2_acumulados * 60)*tecnicos;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalh2 = hours + ":" + minutes; 
                //TOTAL DE HORAS 
                var horas_Segundos = ((horast_acumuladas * 3600)+(horas1_acumuladas * 3600)+(horas2_acumuladas * 3600))*tecnicos;
                var minutos_Segundos = ((minutost_acumulados * 60)+(minutos1_acumulados * 60)+(minutos2_acumulados * 60))*tecnicos;
                var segundos = minutos_Segundos + horas_Segundos;  
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                totalhorast = hours + ":" + minutes;
                //console.log(horast);
                //console.log(horas1);
                //console.log(horas2);
                //console.log(this.dias[i].FECHA);
                // console.log(totalht);
                // console.log(totalh1);
                // console.log(totalh2);    
                // console.log(totalhorast);                 
                horas_totales_diarias[i] = {FECHA:this.dias[i].FECHA,TOTAL_TRABAJADAS: totalht, TOTAL_STAND_BY_1: totalh1, TOTAL_STAND_BY_2: totalh2, TOTAL_DE_HORAS: totalhorast};
            }
                this.horast_dias = horas_totales_diarias;
                this.segundosExtraG = segundosExtraTotales;                            
                this.getHorasByChart();
                this.showGrafica = true;
        },
        obtener_id: function() {
            axios.get( global_apiserver + '/public/vindgroup/get_id_cliente_or_encargado/?correo='+correo) 
                .then(response => {
                    console.log(response);
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let id_respuesta = response.data.data;
                    this.id_respuesta = id_respuesta;
                    this.id_cliente_encargado = response.data.ID;
                    this.encargado_o_cliente = response.data.ENCARGADO;    
                    console.log(this.id_cliente_encargado);            
                    console.log(this.encargado_o_cliente);    
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        obtenerSemana: async function(){
            //Calcular a la semana que pertenece un día
            let terminosemana = true;
            days = this.dias;
            let numbers = [],actualDay, suma, resta, fStart, fStartAux, dateS, fEnd, fEndAux, dateE, week, semanas = [], dateSFormat, dateEFormat, weekFormat;
            for(let i = 0; i < days.length; i++){
                numbers.push(new Date(days[i].FECHA).getDay());
            }
            let options = {year: 'numeric', month: 'long', day: 'numeric'};
            for(let i = 0; i < numbers.length; i++){
                switch(numbers[i]){
                    case 0://Lunes
                        actualDay = new Date(days[i].FECHA).getTime();
                        suma = 1000 * 60 * 60 * 24 * 7;
                        fStartAux = days[i].FECHA;
                        fEndAux = actualDay + suma;
                        dateS = new Date(fStartAux);
                        dateS.setHours(0, 0, 0, 0);
                        dateS.setDate(dateS.getDate() + 1);
                        dateSFormat = dateS.toLocaleDateString("es-MX",options);
                        dateE = new Date(fEndAux);
                        dateE.setHours(0, 0, 0, 0);
                        dateEFormat = dateE.toLocaleDateString("es-MX",options);
                        fStart = dateS.getFullYear()+"-"+((dateS.getMonth()+1)<10 ? "0" + (dateS.getMonth()+1) : (dateS.getMonth()+1))+"-"+(dateS.getDate()<10 ? "0" + dateS.getDate() : dateS.getDate());
                        fEnd = dateE.getFullYear()+"-"+((dateE.getMonth()+1)<10 ? "0" + (dateE.getMonth()+1) : (dateE.getMonth()+1))+"-"+(dateE.getDate()<10 ? "0" + dateE.getDate() : dateE.getDate());
                        week = fStart+" a "+fEnd;
                        weekFormat = dateSFormat+" a "+dateEFormat;
                        semanas[i] = {FECHA: week, FORMATO: weekFormat, FECHA_INICIO: fStart , FECHA_FIN: fEnd};
                        break;
                    case 1:
                        actualDay = new Date(days[i].FECHA).getTime();
                        suma = 1000 * 60 * 60 * 24 * 6;
                        resta = 1000 * 60 * 60 * 24 * 0;
                        fStartAux = actualDay - resta;
                        fEndAux = actualDay + suma;
                        dateS = new Date(fStartAux);
                        dateS.setHours(0, 0, 0, 0);
                        dateSFormat = dateS.toLocaleDateString("es-MX",options);
                        dateE = new Date(fEndAux);
                        dateE.setHours(0, 0, 0, 0);
                        dateEFormat = dateE.toLocaleDateString("es-MX",options);
                        fStart = dateS.getFullYear()+"-"+((dateS.getMonth()+1)<10 ? "0" + (dateS.getMonth()+1) : (dateS.getMonth()+1))+"-"+(dateS.getDate()<10 ? "0" + dateS.getDate() : dateS.getDate());
                        fEnd = dateE.getFullYear()+"-"+((dateE.getMonth()+1)<10 ? "0" + (dateE.getMonth()+1) : (dateE.getMonth()+1))+"-"+(dateE.getDate()<10 ? "0" + dateE.getDate() : dateE.getDate());
                        week = fStart+" a "+fEnd;
                        weekFormat = dateSFormat+" a "+dateEFormat;
                        semanas[i] = {FECHA: week, FORMATO: weekFormat, FECHA_INICIO: fStart , FECHA_FIN: fEnd};
                        break;
                    case 2:
                        actualDay = new Date(days[i].FECHA).getTime();
                        suma = 1000 * 60 * 60 * 24 * 5;
                        resta = 1000 * 60 * 60 * 24 * 1;
                        fStartAux = actualDay - resta;
                        fEndAux = actualDay + suma;
                        dateS = new Date(fStartAux);
                        dateS.setHours(0, 0, 0, 0);
                        dateSFormat = dateS.toLocaleDateString("es-MX",options);
                        dateE = new Date(fEndAux);
                        dateE.setHours(0, 0, 0, 0);
                        dateEFormat = dateE.toLocaleDateString("es-MX",options);
                        fStart = dateS.getFullYear()+"-"+((dateS.getMonth()+1)<10 ? "0" + (dateS.getMonth()+1) : (dateS.getMonth()+1))+"-"+(dateS.getDate()<10 ? "0" + dateS.getDate() : dateS.getDate());
                        fEnd = dateE.getFullYear()+"-"+((dateE.getMonth()+1)<10 ? "0" + (dateE.getMonth()+1) : (dateE.getMonth()+1))+"-"+(dateE.getDate()<10 ? "0" + dateE.getDate() : dateE.getDate());
                        week = fStart+" a "+fEnd;
                        weekFormat = dateSFormat+" a "+dateEFormat;
                        semanas[i] = {FECHA: week, FORMATO: weekFormat, FECHA_INICIO: fStart , FECHA_FIN: fEnd};
                        break;
                    case 3:
                        actualDay = new Date(days[i].FECHA).getTime();
                        suma = 1000 * 60 * 60 * 24 * 4;
                        resta = 1000 * 60 * 60 * 24 * 2;
                        fStartAux = actualDay - resta;
                        fEndAux = actualDay + suma;
                        dateS = new Date(fStartAux);
                        dateS.setHours(0, 0, 0, 0);
                        dateSFormat = dateS.toLocaleDateString("es-MX",options);
                        dateE = new Date(fEndAux);
                        dateE.setHours(0, 0, 0, 0);
                        dateEFormat = dateE.toLocaleDateString("es-MX",options);
                        fStart = dateS.getFullYear()+"-"+((dateS.getMonth()+1)<10 ? "0" + (dateS.getMonth()+1) : (dateS.getMonth()+1))+"-"+(dateS.getDate()<10 ? "0" + dateS.getDate() : dateS.getDate());
                        fEnd = dateE.getFullYear()+"-"+((dateE.getMonth()+1)<10 ? "0" + (dateE.getMonth()+1) : (dateE.getMonth()+1))+"-"+(dateE.getDate()<10 ? "0" + dateE.getDate() : dateE.getDate());
                        week = fStart+" a "+fEnd;
                        weekFormat = dateSFormat+" a "+dateEFormat;
                        semanas[i] = {FECHA: week, FORMATO: weekFormat, FECHA_INICIO: fStart , FECHA_FIN: fEnd};
                        break;
                    case 4:
                        actualDay = new Date(days[i].FECHA).getTime();
                        suma = 1000 * 60 * 60 * 24 * 3;
                        resta = 1000 * 60 * 60 * 24 * 3;
                        fStartAux = actualDay - resta;
                        fEndAux = actualDay + suma;
                        dateS = new Date(fStartAux);
                        dateS.setHours(0, 0, 0, 0);
                        dateSFormat = dateS.toLocaleDateString("es-MX",options);
                        dateE = new Date(fEndAux);
                        dateE.setHours(0, 0, 0, 0);
                        dateEFormat = dateE.toLocaleDateString("es-MX",options);
                        fStart = dateS.getFullYear()+"-"+((dateS.getMonth()+1)<10 ? "0" + (dateS.getMonth()+1) : (dateS.getMonth()+1))+"-"+(dateS.getDate()<10 ? "0" + dateS.getDate() : dateS.getDate());
                        fEnd = dateE.getFullYear()+"-"+((dateE.getMonth()+1)<10 ? "0" + (dateE.getMonth()+1) : (dateE.getMonth()+1))+"-"+(dateE.getDate()<10 ? "0" + dateE.getDate() : dateE.getDate());
                        week = fStart+" a "+fEnd;
                        weekFormat = dateSFormat+" a "+dateEFormat;
                        semanas[i] = {FECHA: week, FORMATO: weekFormat, FECHA_INICIO: fStart , FECHA_FIN: fEnd};
                        break;
                    case 5:
                        actualDay = new Date(days[i].FECHA).getTime();
                        suma = 1000 * 60 * 60 * 24 * 2;
                        resta = 1000 * 60 * 60 * 24 * 4;
                        fStartAux = actualDay - resta;
                        fEndAux = actualDay + suma;
                        dateS = new Date(fStartAux);
                        dateS.setHours(0, 0, 0, 0);
                        dateSFormat = dateS.toLocaleDateString("es-MX",options);
                        dateE = new Date(fEndAux);
                        dateE.setHours(0, 0, 0, 0);
                        dateEFormat = dateE.toLocaleDateString("es-MX",options);
                        fStart = dateS.getFullYear()+"-"+((dateS.getMonth()+1)<10 ? "0" + (dateS.getMonth()+1) : (dateS.getMonth()+1))+"-"+(dateS.getDate()<10 ? "0" + dateS.getDate() : dateS.getDate());
                        fEnd = dateE.getFullYear()+"-"+((dateE.getMonth()+1)<10 ? "0" + (dateE.getMonth()+1) : (dateE.getMonth()+1))+"-"+(dateE.getDate()<10 ? "0" + dateE.getDate() : dateE.getDate());
                        week = fStart+" a "+fEnd;
                        weekFormat = dateSFormat+" a "+dateEFormat;
                        semanas[i] = {FECHA: week, FORMATO: weekFormat, FECHA_INICIO: fStart , FECHA_FIN: fEnd};
                        break;
                    case 6:
                        actualDay = new Date(days[i].FECHA).getTime();
                        resta = 1000 * 60 * 60 * 24 * 5;
                        fStartAux = actualDay - resta;
                        fEndAux = days[i].FECHA;
                        dateS = new Date(fStartAux);
                        dateS.setHours(0, 0, 0, 0);
                        dateS.setDate(dateS.getDate());
                        dateSFormat = dateS.toLocaleDateString("es-MX",options);
                        dateE = new Date(fEndAux);
                        dateE.setHours(0, 0, 0, 0);
                        dateE.setDate(dateE.getDate() + 1);
                        dateEFormat = dateE.toLocaleDateString("es-MX",options);
                        fStart = dateS.getFullYear()+"-"+((dateS.getMonth()+1)<10 ? "0" + (dateS.getMonth()+1) : (dateS.getMonth()+1))+"-"+(dateS.getDate()<10 ? "0" + dateS.getDate() : dateS.getDate());
                        fEnd = days[i].FECHA;
                        week = fStart+" a "+fEnd;
                        weekFormat = dateSFormat+" a "+dateEFormat;
                        semanas[i] = {FECHA: week, FORMATO: weekFormat, FECHA_INICIO: fStart , FECHA_FIN: fEnd};
                        break;
                }
            }
            const weeksSemana = semanas.filter(function(ele, pos){
                const _value = JSON.stringify(ele);
                return pos === semanas.findIndex(obj => {
                    return JSON.stringify(obj) === _value;
                });
            });
            this.semanas = weeksSemana;
            console.log("HOLALABERTO");
            console.log("las semanitas son",this.semanas);
            let fechasBD;
            if (this.encargado_o_cliente = true){
                fechasBD = await axios.get( global_apiserver + "/public/vindgroup/reportes_semanales_vistos_encargado/?id=" + this.id_cliente_encargado + "&id_proyecto=" + this.id_proyecto);
                fechasBD=fechasBD.data;
            }
            else{
                fechasBD = await axios.get( global_apiserver + "/public/vindgroup/reportes_semanales_vistos_cliente/?id=" + this.id_cliente_encargado + "&id_proyecto=" + this.id_proyecto);
                fechasBD=fechasBD.data;
            }
            console.log("FECHAS",fechasBD);

            const today = new Date();
            const yyyy = today.getFullYear();
            let mm = today.getMonth() + 1; // Months start at 0!
            let dd = today.getDate();
            
            if (dd < 10) dd = '0' + dd;
            if (mm < 10) mm = '0' + mm;
            
            const formattedToday = yyyy + '-' + mm + '-' + dd;
            console.log("fecha hoy",formattedToday);

            console.log("this.semanas",this.semanas);

            this.fechas_fin = this.semanas.map(function(semfin){
                return semfin.FECHA_FIN;
            });
            console.log("fechas_fin",this.fechas_fin)

            this.fechas_fin.forEach((fin,indice)=>{
                if (fin[indice] < formattedToday){
                    terminosemana = false;
                    console.log("terminosemana",terminosemana);
                }
                else{
                    terminosemana = true;
                    console.log("terminosemana",terminosemana);
                }
            });

            this.semanas.forEach((semana,indice)=>{
                let prueba_fecha=fechasBD.find(fecha=>fecha.FECHA==semana.FECHA_INICIO);
                console.log("comprobacion de fechas",fechasBD,prueba_fecha);
                if(prueba_fecha){
                    this.semanas[indice].visto=true;                
                }
                else{
                    this.semanas[indice].visto=false;
                }                
            });       
          },
          obtener_tecnicos_dia: async function(fecha){
            this.tecnicos_reporte = [];
            this.tecnicos_reporte_nombres = "";
            this.numTecnicosDia = 0;
            await axios
            .get(global_apiserver + '/public/vindgroup/tecnicos_in_project_con_actividad_dia2/?proyecto=' + this.id_proyecto + "&fecha=" + fecha)
            .then(response => {                                
                // console.log(response);
                this.tecnicos_reporte = response.data.data;                
                this.tecnicos_reporte.forEach(tecnico => {
                    this.numTecnicosDia += 1;
                    this.tecnicos_reporte_nombres += tecnico.NOMBRE + "<br>";
                });
            })
            .catch(function(error) {
                console.error(error);
                KTApp.unblockPage();
            })
          },          
          reporteClick: async function(fecha){
            await this.obtener_tecnicos_dia(fecha);
            this.reporteFecha = fecha;
            this.fecha = fecha;
            console.log("fechaaaa",fecha);
            await this.obtener_actividades(fecha);
            let th = this;
            this.reporte = "";
            let today = new Date();
            let hoy = today.toLocaleDateString();

            
            let data =[]
            for(let i = 0; i < th.actividades.length; i++) {
                data.push(th.actividades[i].NOMBRE);
            }
            let wtg_s = data.filter((item,index)=>{
                return data.indexOf(item) === index;
              })
            let wtg = wtg_s.join(",");
            let reporte = `
        <div class="reporte" style="font-family: 'Arial Narrow', Arial, sans-serif;">
        <table>
            <tr>
                <th  rowspan="4"> <img style="width:70px; aspect-ratio: 1/1; object-fit: contain;" src="${this.logo_empresa}" alt=""></th>
                <th rowspan="2" colspan="2" class="title"> SISTEMA DE GESTIÓN INTEGRAL</th>
                <td class="restrictions">Código: F1-GS-MAL-CO-02</td>
               
            </tr>
            <tr>
                <td class="restrictions">Versión: 00</td>
               
            </tr>
            <tr>
                <td rowspan="2" colspan="2" class="title">Orden de trabajo y descripción de actividades diarias</td>
                <td class="restrictions">Actualización: 13/04/2023</td>  
            </tr>
            <tr>
               <td class="restrictions">Página 1 de 1</td>
            </tr> 
            <tr>
                <td class="restrictions" colspan="5">Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman.</td>
            </tr>   
        </table>
        <br>
        <table>
            <tr> 
                <th class="left" >Nombre del proyecto:</th>
                <td colspan="3" class="campo">${th.proyecto.NOMBRE}</td>
            </tr>
            <tr> 
                <th class="left">Fecha de reporte:</th>
                <td class="campo">${th.fecha}</td>
                <th class="left">Nombre del parque:</th>
                <td class="campo">${th.proyecto.PARQUE}</td>
            </tr>
            <tr> 
                <th class="left" >Tipo de servicio:</th>
                <td class="campo">${th.proyecto.SERVICIO}</td>
                <th class="left">Nombre de WTG's</th>
                <td class="campo">${wtg}</td>
            </tr>
            <tr>
                <th class="left">Jefe de equipo:</th>
                <td class="espacio">${th.acreditado.NOMBRE}</td>
                <th class="left">Supervisor:</th>
                <td class="espacio">${th.proyecto.SUPERVISOR_NOMBRE}</td>
            </tr>
        </table>
        <br>
        <table>
            <tr>
                <th class="background">HORA INICIO</th>
                <th class="background">HORA FIN</th>
                <th class="background actividades">ACTIVIDADES REALIZADAS
                </th>
                <th class="restrictions background wtg">
                WTG
                </th>
                <th class="restrictions background">
                HRS. <br> EFECTIVAS <br>
                TRABAJADAS 
                </th>
                <th class="restrictions background horas">HRS. EXTRA </th>
                <th class="restrictions background horas">HRS. STAND BY MOTIVO 1 POR CLIMA </th>
                <th class="restrictions background horas">HRS. STAND BY MOTIVO 2 POR CLIENTE </th>
            </tr>
            `;
            let horas_totales = 0;
            let horas_efectivasSuma = 0;
            let horas_extra_totales = 0;
            let horas_totales_standby = 0;
            let horas_totales_standby_2 = 0;
            this.actividades.forEach( actividad =>{
                console.log('*************', actividad);

                    const { HORA_FIN , HORA_INICIO } = actividad;
                    let horas_efectivas = this.RestaHorasNumerico( HORA_FIN , HORA_INICIO );
                    let horas_extras = 0;

                    if( actividad.ACTIVO != 0 ){   
                        // validar si se cuentan o no las horas de comida y Stand by
                        if ( actividad.ACTIVIDAD != "Hora de comida " ) {
                            if ( horas_totales >= 570 ) {                        
                                if ( !actividad.HORA_STAND ) {
                                    horas_extras = horas_efectivas;
                                    horas_efectivas = 0;
                                }                        
                            } else {
                                if ( ( horas_efectivas + horas_totales ) >= 570 ) {
                                    const diferencia = 570 - horas_totales;
                                    actividad.HORA_STAND == true ? horas_extras += 0 : horas_extras += ( horas_efectivas - diferencia );
                                    horas_efectivas -= horas_extras;                            
                                } 
                                horas_totales += horas_efectivas;
                            }
                            horas_extra_totales += horas_extras;
                        }
                        horas_extras = this.TimeFormNumber( horas_extras );
                        
                        if( actividad.HORA_STAND ) {

                            if( actividad.MOTIVO == 1 ) {

                                horas_totales_standby += horas_efectivas;
                                horas_efectivas = this.TimeFormNumber( horas_efectivas );
                                reporte += `
                                <tr>
                                <td class="espacio">${actividad.HORA_INICIO}</td>
                                <td class="espacio">${actividad.HORA_FIN}</td>
                                <td class="espacio">${actividad.ACTIVIDAD}</td>
                                <td class="espacio">${actividad.NOMBRE}</td>
                                <td class="espacio"></td>
                                <td class="espacio">${horas_extras}</td>
                                <td class="espacio">${horas_efectivas}</td>
                                <td class="espacio"></td>
                                </tr>`;

                            } else if( actividad.MOTIVO == 2 ) {

                                horas_totales_standby_2 += horas_efectivas;
                                horas_efectivas = this.TimeFormNumber( horas_efectivas );
                                reporte += `
                                <tr>
                                <td class="espacio">${actividad.HORA_INICIO}</td>
                                <td class="espacio">${actividad.HORA_FIN}</td>
                                <td class="espacio actividades">${actividad.ACTIVIDAD}</td>
                                <td class="espacio">${actividad.NOMBRE}</td>
                                <td class="espacio"></td>
                                <td class="espacio">${horas_extras}</td>
                                <td class="espacio"></td>
                                <td class="espacio">${horas_efectivas}</td>
                                </tr>`;

                            }
    
                        }else{
                            if(actividad.ACTIVIDAD == "Hora de comida "){

                                reporte += `
                                <tr>
                                <td class="espacio">${actividad.HORA_INICIO}</td>
                                <td class="espacio">${actividad.HORA_FIN}</td>
                                <td class="espacio actividades">${actividad.ACTIVIDAD}</td>
                                <td class="espacio">${actividad.NOMBRE}</td>
                                <td class="espacio"></td>
                                <td class="espacio"></td>
                                <td class="espacio"></td>
                                <td class="espacio"></td>
                                </tr>`;   

                            }else if(actividad.ACTIVIDAD!="Hora de comida "){     

                                horas_efectivasSuma = horas_efectivasSuma + horas_efectivas;
                                horas_efectivas = this.TimeFormNumber( horas_efectivas );

                                if (actividad.COMENTARIOS == "" || actividad.COMENTARIOS == null) {

                                    reporte += `
                                    <tr>
                                    <td class="espacio">${actividad.HORA_INICIO}</td>
                                    <td class="espacio">${actividad.HORA_FIN}</td>
                                    <td class="espacio actividades">${actividad.ACTIVIDAD}</td>
                                    <td class="espacio">${actividad.NOMBRE}</td>
                                    <td class="espacio">${horas_efectivas}</td>
                                    <td class="espacio">${horas_extras}</td>
                                    <td class="espacio"></td>
                                    <td class="espacio"></td>
                                    </tr>`;

                                } else {

                                    reporte += `
                                    <tr>
                                    <td class="espacio">${actividad.HORA_INICIO}</td>
                                    <td class="espacio">${actividad.HORA_FIN}</td>
                                    <td class="espacio actividades">${actividad.ACTIVIDAD} <br> Comentarios: ${actividad.COMENTARIOS}</td>
                                    <td class="espacio">${actividad.NOMBRE}</td>
                                    <td class="espacio">${horas_efectivas}</td>
                                    <td class="espacio">${horas_extras}</td>
                                    <td class="espacio"></td>
                                    <td class="espacio"></td>
                                    </tr>`;
    
                                }
                            }
                        }                    
                    }
                    
            });
            let horas_totales_h_t =  horas_efectivasSuma * th.tecnicos;
            let horas_totales_h_t_extra =  horas_extra_totales * th.tecnicos;
            let horas_totales_h_t_standby = horas_totales_standby * th.tecnicos;
            let horas_totales_h_t_standby_2 = horas_totales_standby_2 * th.tecnicos;

            horas_efectivasSuma = this.TimeFormTotalNumber( horas_efectivasSuma );
            horas_extra_totales = this.TimeFormTotalNumber( horas_extra_totales );
            horas_totales_standby = this.TimeFormTotalNumber( horas_totales_standby );
            horas_totales_standby_2 = this.TimeFormTotalNumber( horas_totales_standby_2 );
            horas_totales_h_t = this.TimeFormTotalNumber( horas_totales_h_t );
            horas_totales_h_t_extra = this.TimeFormTotalNumber( horas_totales_h_t_extra );
            horas_totales_h_t_standby = this.TimeFormTotalNumber( horas_totales_h_t_standby );
            horas_totales_h_t_standby_2 = this.TimeFormTotalNumber( horas_totales_h_t_standby_2 );
               
            reporte += `
            <tr>
                <th># técnicos</td>
                <th rowspan="2">Técnicos</td>
                <td rowspan="2" class="espacio"> ${th.tecnicos_reporte_nombres}</th>
                <td class="espacio">Total:</td>
                <td class="espacio">${horas_efectivasSuma}</td>
                <td class="espacio">${horas_extra_totales}</td>
                <td class="espacio">${horas_totales_standby}</td>
                <td class="espacio">${horas_totales_standby_2}</td>
            </tr>
            <tr>
                <th class="espacio">${th.numTecnicosDia}</th>
                <th>Total:</th>
                <th>${horas_totales_h_t}</th>
                <th>${horas_totales_h_t_extra}</th>
                <th>${horas_totales_h_t_standby}</th>
                <th>${horas_totales_h_t_standby_2}</th>
            </tr>
            </table>
            <br>

            <table>
                <tr>
                    <th colspan="7">AUTORIZACIONES </th>
                </tr>
                <tr>
                    <th class="background">Fecha</th>
                    <th colspan="2" class="background">Técnico de parque del cliente</th>
                </tr>
                <tr>
                    <td class="espacio">${th.fecha}</td>
                    <td colspan="2" class="espacio">${th.proyecto.TECNICO_NOMBRE}</td>
                </tr>
                <tr>
                    <th class="background">Firma</th>
                    <th rowspan="2"> <img src="${global_reposerver}/public/${th.firma}" alt="" style="max-width:25%; max-height:25%;"></th>
                </tr>
            </table>
            </div>
            `;
           
         
        this.reporte=reporte;
            $("#modal-imprimir").modal("show");

          },
          print_comprobante: function () {
            $('#reporte').printThis({
                debug : true,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
               /*  loadCSS: "./assets/css/style.bundle.css",   */
                base: true,
            });
        },
        reporteClickS: async function(semana){
            let th = this;
            this.tec_lunes = 0;  
            this.tec_martes = 0;  
            this.tec_miercoles = 0;  
            this.tec_jueves = 0;  
            this.tec_viernes = 0;  
            this.tec_sabado = 0;  
            this.tec_domingo = 0; 
            this.bandFirma = false;
            this.reportesFirmadosWeek.forEach(function(reporteFirma, index, array){
                if(reporteFirma == semana){
                    th.bandFirma = true;
                }
            });
            this.verificarFirma(th.bandFirma);
            this.reporteFecha = semana;
            semanas = semana.split(' ');
            console.log("holaaaa",semana);
            console.log(semanas);
            fechaF = semanas[2];
            this.fecha_fin = fechaF;
            await this.obtener_actividades_semanal(semana);  
                   
            this.reporte = ""; 
            this.nombresTecnicos = "";
            if(!th.actividadesS) return toastr.error("Sin actividades") 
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
            this.horasTotales = ttotalht;                                             
            console.log(this.actividadesS);
            for(let i = 0; i < this.actividadesS.length; i++) { 
                if(this.actividadesS[i].SEMANA=="Monday"){
                    if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                    wtg_lunes[i] = this.actividadesS[i].NOMBRE;}
                    //tecnicos_lunes = this.tecnicos;

                    var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS LUNES
                    if(this.actividadesS[i].HORA_STAND){
                        if(this.actividadesS[i].MOTIVO==1){
                        horas1_acumuladas_lunes += parseFloat(horas);
                        minutos1_acumulados_lunes += parseFloat(minutos); 
                        }
                        if(this.actividadesS[i].MOTIVO==2){
                        horas2_acumuladas_lunes += parseFloat(horas);
                        minutos2_acumulados_lunes += parseFloat(minutos);                             
                        }
                        }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_lunes += parseFloat(horas);
                        minutost_acumulados_lunes += parseFloat(minutos);  
                        }                     
                    if(this.actividadesS[i].FECHA!=undefined){
                    fecha_lunes = this.actividadesS[i].FECHA;   
                    await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_lunes )
                    .then(response => {
                        console.log("numero de tecnicos lunes",response.data.data);
                        this.tec_lunes = response.data.data;  
                        nombresTecnicosLunes = response.data.tecnicos;             
                    }).catch(error => {
                         console.log(error);
                    }); 
                    }
                }
                if(this.actividadesS[i].SEMANA=="Tuesday"){
                    if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                    wtg_martes[i] = this.actividadesS[i].NOMBRE;}                    
                    //tecnicos_martes = this.tecnicos;

                    var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS MARTES
                    if(this.actividadesS[i].HORA_STAND){
                        if(this.actividadesS[i].MOTIVO==1){
                        horas1_acumuladas_martes += parseFloat(horas);
                        minutos1_acumulados_martes += parseFloat(minutos); 
                        }
                        if(this.actividadesS[i].MOTIVO==2){
                        horas2_acumuladas_martes += parseFloat(horas);
                        minutos2_acumulados_martes += parseFloat(minutos);                             
                        }
                        }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_martes += parseFloat(horas);
                        minutost_acumulados_martes += parseFloat(minutos);  
                        }                      
                    if(this.actividadesS[i].FECHA!=undefined){
                    fecha_martes = this.actividadesS[i].FECHA; 
                    await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_martes )
                    .then(response => {
                        console.log("numero de tecnicos martes",response.data.data);
                        this.tec_martes = response.data.data;    
                        nombresTecnicosMartes = response.data.tecnicos;           
                    }).catch(error => {
                         console.log(error);
                    });    
                    }
                }  
                if(this.actividadesS[i].SEMANA=="Wednesday"){
                    if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                    wtg_miercoles[i] = this.actividadesS[i].NOMBRE;}                     
                    //tecnicos_miercoles = this.tecnicos;

                    var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS MIERCOLES
                    if(this.actividadesS[i].HORA_STAND){
                        if(this.actividadesS[i].MOTIVO==1){
                        horas1_acumuladas_miercoles += parseFloat(horas);
                        minutos1_acumulados_miercoles += parseFloat(minutos); 
                        }
                        if(this.actividadesS[i].MOTIVO==2){
                        horas2_acumuladas_miercoles += parseFloat(horas);
                        minutos2_acumulados_miercoles += parseFloat(minutos);                             
                        }
                        }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_miercoles += parseFloat(horas);
                        minutost_acumulados_miercoles += parseFloat(minutos);  
                        }                      
                    if(this.actividadesS[i].FECHA!=undefined){
                    fecha_miercoles = this.actividadesS[i].FECHA;  
                    await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_miercoles )
                    .then(response => {
                        console.log("numero de tecnicos miercoles",response.data.data);
                        this.tec_miercoles = response.data.data;
                        nombresTecnicosMiercoles = response.data.tecnicos;               
                    }).catch(error => {
                         console.log(error);
                    });   
                    }
                } 
                if(this.actividadesS[i].SEMANA=="Thursday"){
                    if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                    wtg_jueves[i] = this.actividadesS[i].NOMBRE;}                                       
                    //tecnicos_jueves = this.tecnicos;

                    var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS JUEVES
                    if(this.actividadesS[i].HORA_STAND){
                        if(this.actividadesS[i].MOTIVO==1){
                        horas1_acumuladas_jueves += parseFloat(horas);
                        minutos1_acumulados_jueves += parseFloat(minutos); 
                        }
                        if(this.actividadesS[i].MOTIVO==2){
                        horas2_acumuladas_jueves += parseFloat(horas);
                        minutos2_acumulados_jueves += parseFloat(minutos);                             
                        }
                        }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_jueves += parseFloat(horas);
                        minutost_acumulados_jueves += parseFloat(minutos);  
                        }                
                    if(this.actividadesS[i].FECHA!=undefined){
                    fecha_jueves = this.actividadesS[i].FECHA;
                    await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_jueves )
                    .then(response => {
                        console.log("numero de tecnicos jueves",response.data.data);
                        this.tec_jueves = response.data.data;               
                        nombresTecnicosJueves = response.data.tecnicos;
                    }).catch(error => {
                         console.log(error);
                    });     
                    }
                }  
                if(this.actividadesS[i].SEMANA=="Friday"){
                    if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                    wtg_viernes[i] = this.actividadesS[i].NOMBRE;}                    
                    //tecnicos_viernes = this.tecnicos;

                    var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS VIERNES
                    if(this.actividadesS[i].HORA_STAND){
                        if(this.actividadesS[i].MOTIVO==1){
                        horas1_acumuladas_viernes += parseFloat(horas);
                        minutos1_acumulados_viernes += parseFloat(minutos); 
                        }
                        if(this.actividadesS[i].MOTIVO==2){
                        horas2_acumuladas_viernes += parseFloat(horas);
                        minutos2_acumulados_viernes += parseFloat(minutos);                             
                        }
                        }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_viernes += parseFloat(horas);
                        minutost_acumulados_viernes += parseFloat(minutos);  
                        }                      
                    if(this.actividadesS[i].FECHA!=undefined){
                    fecha_viernes = this.actividadesS[i].FECHA;
                    await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_viernes )
                    .then(response => {
                        console.log("numero de tecnicos jueves",response.data.data);
                        this.tec_viernes = response.data.data;               
                        nombresTecnicosViernes = response.data.tecnicos;
                    }).catch(error => {
                         console.log(error);
                    });     
                    }
                }
                if(this.actividadesS[i].SEMANA=="Saturday"){
                    if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                    wtg_sabado[i] = this.actividadesS[i].NOMBRE;}                    
                    //tecnicos_sabado = this.tecnicos;

                    var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS SABADO
                    if(this.actividadesS[i].HORA_STAND){
                        if(this.actividadesS[i].MOTIVO==1){
                        horas1_acumuladas_sabado += parseFloat(horas);
                        minutos1_acumulados_sabado += parseFloat(minutos); 
                        }
                        if(this.actividadesS[i].MOTIVO==2){
                        horas2_acumuladas_sabado += parseFloat(horas);
                        minutos2_acumulados_sabado += parseFloat(minutos);                             
                        }
                        }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_sabado += parseFloat(horas);
                        minutost_acumulados_sabado += parseFloat(minutos);  
                        }                    
                    if(this.actividadesS[i].FECHA!=undefined){
                    fecha_sabado= this.actividadesS[i].FECHA;  
                                        await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_sabado )
                    .then(response => {
                        console.log("numero de tecnicos sabado",response.data.data);
                        this.tec_sabado = response.data.data;               
                        nombresTecnicosSabado = response.data.tecnicos;
                    }).catch(error => {
                         console.log(error);
                    });   
                    }
                }
                if(this.actividadesS[i].SEMANA=="Sunday"){
                    if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                    wtg_domingo[i] = this.actividadesS[i].NOMBRE;}                     
                    //tecnicos_domingo = this.tecnicos;

                    var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                    var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                    var duracion = moment.duration(fin.diff(inicio));                    
                    var horas = parseInt(duracion.asHours());                    
                    var minutos = parseInt(duracion.asMinutes()) % 60;
                    //HORAS DOMINGO
                    if(this.actividadesS[i].HORA_STAND){
                        if(this.actividadesS[i].MOTIVO==1){
                        horas1_acumuladas_domingo += parseFloat(horas);
                        minutos1_acumulados_domingo += parseFloat(minutos); 
                        }
                        if(this.actividadesS[i].MOTIVO==2){
                        horas2_acumuladas_domingo += parseFloat(horas);
                        minutos2_acumulados_domingo += parseFloat(minutos);                             
                        }
                        }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                        horast_acumuladas_domingo += parseFloat(horas);
                        minutost_acumulados_domingo += parseFloat(minutos);  
                        }                     
                    if(this.actividadesS[i].FECHA!=undefined){
                    fecha_domingo = this.actividadesS[i].FECHA; 
                    await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_domingo )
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
                    //SEGUNDOS EXTRA Y EFECTIVOS LUNES
                    var segundosExtra = segundos-34200;
                    if (segundosExtra > 0) {
                        var segundosEfectivos = segundos - segundosExtra;
                    } else {
                        var segundosEfectivos = segundos;
                        segundosExtra=0;
                    } 
                    if (segundoEfct >= 171000) {
                        segundosExtra = segundos;
                        segundosEfectivos = segundos - segundosExtra;
                    } else {
                        if ((segundoEfct+segundosEfectivos) >= 171000) {                        
                            var difHorEfect = 171000 - segundoEfct;
                            segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;                                                
                            segundoEfct = 171000;
                        } else {
                            segundoEfct = segundoEfct + segundosEfectivos;
                        }
                    }
                    //HORAS EXTRA LUNES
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
                    //HORAS TRABAJADAS LUNES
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
                    console.log("horas efectivos lunes", horasefect_lunes);   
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
                    console.log("total horas efectivos lunes", totalhorasefect_lunes);             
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
                //SEGUNDOS EXTRA Y EFECTIVOS MARTES
                var segundosExtra = segundos-34200;  
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= 171000) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= 171000) {                        
                        var difHorEfect = 171000 - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        segundoEfct = 171000;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }  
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
                // HORAS TRABAJADAS MARTES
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
                console.log("horas efectivos martes", horasefect_martes);  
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
                console.log("total horas efectivos martes", totalhorasefect_martes); 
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

                 //SEGUNDOS EXTRA Y EFECTIVOS MIERCOLES
                var segundosExtra = segundos-34200;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= 171000) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= 171000) {                        
                        var difHorEfect = 171000 - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        segundoEfct = 171000;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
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
                //HORAS TRABAJADAS MIERCOLES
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
                console.log("horas efectivos miercoles", horasefect_miercoles);  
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
                console.log("total horas efectivos miercoles", totalhorasefect_miercoles); 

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
                 //SEGUNDOS EXTRA Y EFECTIVOS JUEVES
                var segundosExtra = segundos-34200;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= 171000) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= 171000) {                        
                        var difHorEfect = 171000 - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        segundoEfct = 171000;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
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
                //HORAS TRABAJADAS JUEVES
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
                console.log("horas efectivos jueves", horasefect_jueves);  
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
                console.log("total horas efectivos jueves", totalhorasefect_jueves);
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
                 //SEGUNDOS EXTRA Y EFECTIVOS VIERNES
                var segundosExtra = segundos-34200;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                if (segundoEfct >= 171000) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= 171000) {                        
                        var difHorEfect = 171000 - segundoEfct;
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        segundoEfct = 171000;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
                //HORAS EXTRA VIERNES                                   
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
                horas_ext_viernes = hoursExtra+":"+minutosExtra;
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
                console.log("horas efectivos viernes", horasefect_viernes);  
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
                console.log("total horas efectivos viernes", totalhorasefect_viernes);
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

                segundos = segundos + segundosstnd1 + segundosstnd2;
                 //SEGUNDOS EXTRA Y EFECTIVOS SABADO
                var segundosExtra = segundos-34200;
                if (segundosExtra > 0) {
                    var segundosEfectivos = segundos - segundosExtra;
                } else {
                    var segundosEfectivos = segundos;
                    segundosExtra=0;
                } 
                console.log("segundosEfectivos",segundosEfectivos);
                console.log("segundoEfct",segundoEfct);
                if (segundoEfct >= 171000) {
                    segundosExtra = segundos;
                    segundosEfectivos = segundos - segundosExtra;
                } else {
                    if ((segundoEfct+segundosEfectivos) >= 171000) {                        
                        var difHorEfect = 171000 - segundoEfct;
                        console.log("difHorEfect",difHorEfect);
                        segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                        console.log("segundosExtra",segundosExtra);
                        segundoEfct = 171000;
                    } else {
                        segundoEfct = segundoEfct + segundosEfectivos;
                    }
                }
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
                //HORAS TRABAJADAS SABADO
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_sabado = hours + ":" + minutes; 
                //HORAS EFECTIVAS SABADO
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
                horasefect_sabado = hoursEfectiv+":"+minutosEfectiv;
                console.log("horas efectivos sabado", horasefect_sabado);  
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
                console.log("total horas efectivos sabado", totalhorasefect_sabado);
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
                
                var horas_Segundos = horas1_acumuladas_domingo * 3600;
                var minutos_Segundos = minutos1_acumulados_domingo * 60;
                var segundosstnd1 = minutos_Segundos + horas_Segundos; 
                var horas_Segundos = horas2_acumuladas_domingo * 3600;
                var minutos_Segundos = minutos2_acumulados_domingo * 60;
                var segundosstnd2 = minutos_Segundos + horas_Segundos;  

                segundos = segundos + segundosstnd1 + segundosstnd2;
                 //SEGUNDOS EXTRA Y EFECTIVOS DOMINGO
                 var segundosExtra = segundos-34200;
                 if (segundosExtra > 0) {
                     var segundosEfectivos = segundos - segundosExtra;
                 } else {
                     var segundosEfectivos = segundos;
                     segundosExtra=0;
                 } 
                 if (segundoEfct >= 171000) {
                     segundosExtra = segundos;
                     segundosEfectivos = segundos - segundosExtra;
                 } else {
                     if ((segundoEfct+segundosEfectivos) >= 171000) {                        
                         var difHorEfect = 171000 - segundoEfct;
                         segundosExtra = segundosExtra + segundosEfectivos - difHorEfect;
                         segundoEfct = 171000;
                     } else {
                         segundoEfct = segundoEfct + segundosEfectivos;
                     }
                 }
                //HORAS EXTRA DOMINGO                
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
                horas_ext_domingo = hoursExtra+":"+minutosExtra;
                var segundosExtraT = segundosExtra*this.tec_domingo;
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
                //HORAS TRABAJADAS DOMINGO
                var hours = Math.floor( segundos / 3600 );
                var minutes = Math.floor( (segundos % 3600) / 60 );                 
                minutes = minutes < 10 ? '0' + minutes : minutes;
                hours =hours < 10 ? '0' + hours : hours;                      
                horast_domingo = hours + ":" + minutes; 
                //HORAS EFECTIVAS DOMINGO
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
                horasefect_domingo = hoursEfectiv+":"+minutosEfectiv;
                console.log("horas efectivos domingo", horasefect_domingo);  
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
                console.log("total horas efectivos domingo", totalhorasefect_domingo);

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
                console.log("total de horas efectivas", ttotalefec);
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
            let reporte = `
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
                <td rowspan="2" colspan="2" class="title">Reporte semanal</td>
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
                <td class="campo">${th.fecha_inicio_semana}</td>  
                <th class="background">Supervisor:</th>
                <td class="campo">${th.proyecto.SUPERVISOR_NOMBRE}</td>    
            </tr>
            <tr>   
                <th class="background">Parque:</th>
                <td class="campo">${th.proyecto.PARQUE}</td>    
                <th class="background"># WTG Trabajados:</th>
                <td class="campo">${th.num_wtgs}</td> 
                <th class="background">Fin de semana:</th>
                <td class="campo">${th.fecha_fin_semana}</td>                                                                                  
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
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_INDIVIDUALES.HORAS_EFECTIVAS || horasefect_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_INDIVIDUALES.HORAS_EXTRA || horas_ext_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_EQUIPO.TOTAL_EFECTIVAS || totalhorasefect_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[0].HORAS_EQUIPO.HORAS_EXTRA_TOTALES || totalhoras_ext_lunes}</th>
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
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_INDIVIDUALES.HORAS_EFECTIVAS || horasefect_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_INDIVIDUALES.HORAS_EXTRA || horas_ext_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_lunes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_EQUIPO.TOTAL_EFECTIVAS || totalhorasefect_martes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[1].HORAS_EQUIPO.HORAS_EXTRA_TOTALES || totalhoras_ext_martes}</th>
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
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_INDIVIDUALES.HORAS_EFECTIVAS || horasefect_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_INDIVIDUALES.HORAS_EXTRA || horas_ext_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_EQUIPO.TOTAL_EFECTIVAS || totalhorasefect_miercoles}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[2].HORAS_EQUIPO.HORAS_EXTRA_TOTALES || totalhoras_ext_miercoles}</th> 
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
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_INDIVIDUALES.HORAS_EFECTIVAS || horasefect_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_INDIVIDUALES.HORAS_EXTRA || horas_ext_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_EQUIPO.TOTAL_EFECTIVAS || totalhorasefect_jueves}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[3].HORAS_EQUIPO.HORAS_EXTRA_TOTALES || totalhoras_ext_jueves}</th> 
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
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_INDIVIDUALES.HORAS_EFECTIVAS || horasefect_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_INDIVIDUALES.HORAS_EXTRA || horas_ext_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_EQUIPO.TOTAL_EFECTIVAS || totalhorasefect_viernes}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[4].HORAS_EQUIPO.HORAS_EXTRA_TOTALES || totalhoras_ext_viernes}</th>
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
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_INDIVIDUALES.HORAS_EFECTIVAS || horasefect_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_INDIVIDUALES.HORAS_EXTRA || horas_ext_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_EQUIPO.TOTAL_EFECTIVAS || totalhorasefect_sabado}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[5].HORAS_EQUIPO.HORAS_EXTRA_TOTALES || totalhoras_ext_sabado}</th>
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
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_INDIVIDUALES.HORAS_EFECTIVAS || horasefect_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_INDIVIDUALES.HORAS_EXTRA || horas_ext_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_INDIVIDUALES.HORAS_STAND_BY_1 || horas1_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_INDIVIDUALES.HORAS_STAND_BY_2 || horas2_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_EQUIPO.TOTAL_EFECTIVAS || totalhorasefect_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_EQUIPO.HORAS_EXTRA_TOTALES || totalhoras_ext_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_EQUIPO.HORAS_STANDBY_1_TOTALES || totalh1_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_EQUIPO.HORAS_STANDBY_2_TOTALES || totalh2_domingo}</th>
                <th class="campo">${ REPORTES_DIARIOS_DE_LA_SEMANA[6].HORAS_EQUIPO.TOTAL_DE_HORAS || totalhorast_domingo}</th>
            </tr>
            <tr>
                <th colspan="9">${this.estaFirmado}</th>
                <th class="campo">TOTAL</th>
                <th class="campo">${ TOTALES.TOTALG_HORAS_EFECTIVAS || ttotalefec}</th>
                <th class="campo">${ TOTALES.TOTALG_HORAS_EXTRA || ttotalhext}</th>
                <th class="campo">${ TOTALES.TOTALG_HORAS_STAND_BY_1 || ttotalh1}</th>
                <th class="campo">${ TOTALES.TOTALG_HORAS_STAND_BY_2 || ttotalh2}</th>
                <th class="campo">${ TOTALES.TOTALG_HORAS_TOTAL_DE_HORAS || ttotalhoras}</th>
                
            </tr>
            `;           
           
         
        this.reporte=reporte;
            $("#modal-imprimir").modal("show");
            let semanaidx = this.semanas.findIndex(sem=>{
                console.log("prueba sem semana",sem,semana);
                return sem.FECHA==semana});
            console.log("preuba semanaidx",semanaidx);
            console.log(this.semanas[semanaidx].FECHA_INICIO);
            if (semanaidx){
                this.semanas[semanaidx].visto = true;
            }
            if(this.encargado_o_cliente){
            await axios.post( global_apiserver + "/public/vindgroup/reporte_semanal_visto_encargado/?id=" + this.id_cliente_encargado + "&id_proyecto=" + this.id_proyecto + "&fecha=" + this.semanas[semanaidx].FECHA_INICIO)
            }
            else{
            await axios.post( global_apiserver + "/public/vindgroup/reporte_semanal_visto_cliente/?id=" + this.id_cliente_encargado + "&id_proyecto=" + this.id_proyecto + "&fecha=" + this.semanas[semanaidx].FECHA_INICIO)
            }
          },
          obtenerProyecto: async function(){
            this.existe_logo=false;
              await axios.get( global_apiserver + "/public/vindgroup/proyecto/para/reporte/?id=" + this.id_proyecto)
              .then(response => {
                this.proyecto = response.data.data[0];
                this.tecnicos = response.data.TECNICOS;
                this.t_lider = response.data.LIDER;
                let nombre_tecnicos= response.data.TECNICOS_N;
                this.tecnicos_nombre = response.data.TECNICOS_N;  
                this.nombre_tecnicos= "";
                nombre_tecnicos.forEach(element => {
                    this.nombre_tecnicos += element + "<br>";
                });
                  if(response.data.SUPERVISOR == false){
                      this.supervisor = {NOMBRE: "Sin asignar", PUESTO: "Sin asignar", ESPECIALIDAD: "Sin asignar", EMAIL: "Sin asignar"};
                  }else{
                    this.supervisor = response.data.SUPERVISOR;
                  }
                  if(response.data.ACREDITADO == false){
                    this.acreditado = {NOMBRE: "Sin asignar", PUESTO: "Sin asignar", ESPECIALIDAD: "Sin asignar", EMAIL: "Sin asignar"};
                }else{
                    this.acreditado = response.data.ACREDITADO;
                }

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
            axios.get(global_apiserver + "/public/vindgroup/obtener_imagen_empresa_contratista/?id=" + idContratista)
              .then(response => {
                  console.log(response);
                  let imagen = response.data.data[0].LOGO;
                  console.log(imagen);
                  if(imagen != ""){
                      this.existe_logo=true;
                      this.logo_empresa = imagen;
                      console.log(this.logo_empresa);
                  }
              }
              ).catch(error => {
                  this.logo_empresa = "./assets/images/logoV.png";
                  console.log(error);
              });
          }, 
          obtenerNombresTecnicos: function(){
            axios.get( global_apiserver + "/public/vindgroup/get/tecnicos/proyecto/reporte/?id=" + this.id_proyecto)
            .then(response => {
                this.tecnicosNombre = response.data.data;
            }).catch(error => {
                console.log(error);
            });
          },
          obtener_actividades: async function(fecha){
            await axios.get(global_apiserver + "/public/vindgroup/actividades_proy/?id=" + this.id_proyecto + "&fecha=" + fecha)
            .then(response => {
                //console.log(response);
                let actividades = response.data.data;
                this.actividades = actividades;
                if(response.data.firma.length > 0){
                    this.firma = response.data.firma[0].ARCHIVO;
                }else{
                    this.firma = "";
                }
            }).catch(error => {
                console.log(error);
            });
          },
          obtener_actividades_semanal: async function(semana){
            this.weekNumber = moment(semana, "YYYY-MM-DD").week();
            // this.weekNumber = this.weekNumber - 1;
            
            semanas = semana.split(' '); 
            //console.log(semanas);  
            fechaI = semanas[0];
            fechaI = new Date(fechaI);
            fechaI.setDate(fechaI.getDate() + 1);
            //fechaI.setDate(fechaI.getDate() + 1);
            fechaI =fechaI.getFullYear() + '-' + ((fechaI.getMonth() + 1)<10 ? '0' + (fechaI.getMonth() + 1) : (fechaI.getMonth() + 1)) + '-' + ((fechaI.getDate())<10 ? '0' + (fechaI.getDate()) : (fechaI.getDate()));
            this.fecha_inicio_semana = fechaI;
            fechaF = semanas[2];
            fechaF = new Date(fechaF);
            fechaF.setDate(fechaF.getDate() + 1);
            //fechaF.setDate(fechaF.getDate() + 1);
            fechaF =fechaF.getFullYear() + '-' + ((fechaF.getMonth() + 1)<10 ? '0' + (fechaF.getMonth() + 1) : (fechaF.getMonth() + 1)) + '-' + ((fechaF.getDate())<10 ? '0' + (fechaF.getDate()) : (fechaF.getDate()));            
            this.fecha_fin_semana = fechaF;
            this.fecha_fin = fechaF;          
            await axios.get(global_apiserver + "/public/vindgroup/actividades_semanales_by_date_range/?id=" + this.id_proyecto + "&fi=" + fechaI + "&ff=" + fechaF)
            .then(response => {
                    this.actividdes_de_la_semana = response.data.data;
                    var fechaInicio = new Date(fechaI );
                    var fechaFin    = new Date(fechaF);
                    days = Math.floor((fechaFin - fechaInicio) / (1000 * 60 * 60 * 24));                 
                    for(let i = 0; fechaFin.getTime() >= fechaInicio.getTime();  i++){
                        fechaInicio.setDate(fechaInicio.getDate() + 1);
                        this.dias_semana[i]=fechaInicio.getFullYear() + '-' + ((fechaInicio.getMonth() + 1)<10 ? '0' + (fechaInicio.getMonth() + 1) : (fechaInicio.getMonth() + 1)) + '-' + ((fechaInicio.getDate())<10 ? '0' + (fechaInicio.getDate()) : (fechaInicio.getDate()));
                        this.diff = days;  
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
                        //console.log(actividades[i].SEMANA);
                    }
                    
                }
                  
                this.num_wtgs = response.data.NUMWTGS;            
                this.actividadesS = actividades;
            }).catch(error => {
              console.log(error);
            });

            const SEMANA = this.obtenerFechasEnRango( fechaI , fechaF);
            this.reporteSemanalInforme = await this.reporteSemanal( SEMANA , this.actividdes_de_la_semana );
          },
          fecha_actual:function (){
            let date = new Date();
            this.fecha = this.select_dia;
            this.fecha_act = String(date.getFullYear()) + '-' + String(date.getMonth()+1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
           //console.log(this.fecha);
            hora_actual = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2,'0') + ':' + String(date.getSeconds()).padStart(2,'0');
           // console.log(hora_actual);
        },
        guardarFirma: async function(){
            Swal.fire({
                title: '¿Quieres firmar este reporte?',
                showDenyButton: true,
                confirmButtonText: 'Firmar',
                denyButtonText: `Cancelar`,
              }).then((result) => {
                if (result.isConfirmed) {
                    fechas = this.reporteFecha.split(' ');
                    let fechaStart, fechaEnd;
                    if(fechas.length > 1){
                        fechaStart = fechas[0];
                        fechaEnd = fechas[2];
                    }else{
                        fechaStart = fechas[0];
                        fechaEnd = fechas[0];
                    }
                    axios.post(global_apiserver + "/public/vindgroup/insertar/firma/reporte/?proyecto=" + this.id_proyecto + "&fIni=" + fechaStart + "&fFin=" + fechaEnd)
                    .then(response => {
                        if(response.data.response == "success"){
                            Swal.fire({
                                icon: 'success',
                                title: '¡Excelente!',
                                text: response.data.message
                            });
                        }else if(response.data.response == "warning"){
                            Swal.fire({
                                icon: 'info',
                                text: response.data.message
                            });
                        }else if(response.data.response == "error"){
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.data.message
                            });
                        }
                        this.getReportesCheck();
                        }).catch(error => {
                            console.log(error);
                        });
                } else if (result.isDenied) {
                  Swal.fire('Reporte no firmado', '', 'info')
                }
              });
        },
        getReportesCheck: async function(){
            await axios.get(global_apiserver + "/public/vindgroup/get/reportes/firmados/?proyecto=" + this.id_proyecto)
            .then(response => {
                let reportesF = response.data.data;
                console.log("Reportes Firmados Week",reportesF);
                let reportsDay = [], reportsWeek = [];
                for(let i = 0; i < reportesF.length; i++){
                    if(reportesF[i].FECHA_INICIO == reportesF[i].FECHA_FIN){
                        reportsDay.push(reportesF[i].FECHA_INICIO);
                    }else{
                        let aux = reportesF[i].FECHA_INICIO + " a " + reportesF[i].FECHA_FIN;
                        reportsWeek.push(aux);
                    }
                }
                this.reportesFirmadosDay = reportsDay;
                this.reportesFirmadosWeek = reportsWeek;

                

            }).catch(error => {
                console.log(error);
            });
        },
        verificarFirma: async function(banderaFirma){
            if(banderaFirma == 1){
                this.checkFirmado = "Reporte Firmado";
            }else{
                this.checkFirmado = "Reporte No Firmado";
            }
        },
        introJS: function(){
            window.addEventListener('load', function () {
                introJs().setOptions({
                    steps: [{
                        element: document.querySelector('#containerReportes'),
                        title: '¡Bienvenido!',
                        intro: 'Aquí puedes consultar y descargar los reportes'
                    },
                    {
                        element: document.querySelector('#tabReportesSemanales'),
                        intro: 'Aquí puedes ver los reportes semanales'
                    },
                    {
                        element: document.querySelector('#tabReportesDiarios'),
                        intro: 'Aquí puedes ver los reportes diarios'
                    },
                    {
                        element: document.querySelector('#tabGraficas'),
                        intro: 'Aquí puedes una gráfica con las horas trabajadas en el proyecto'
                    }],
                    'dontShowAgain': 'true'
                  }).start();
            });
        },
        getHorasByChart: async function(){
            await axios.get(global_apiserver + "/public/vindgroup/get/totales_horas/proyecto/?proyecto="+proyecto)
            .then(response => {
                console.log(response);
                this.horasBitacora = response.data.data.ACTIVIDADES_BITACORA_HORAS;
                this.horasDiariasD = response.data.data.ACTIVIDADES_HORAS;
                this.horasNoTrab = response.data.data.HORAS_NO_TRABAJADAS;
                let horas_acumuladasTr = 0, minutos_acumuladasTr = 0, horas_acumuladasTrD = 0, minutos_acumuladasTrD = 0, horas_acumuladas_M1 = 0, minutos_acumuladas_M1 = 0, horas_acumuladas_M2 = 0, minutos_acumuladas_M2 = 0;
                //Cálculo de tiempo entre hora inicio y hora fin y guardado de valor en cada actividad
                this.horasBitacora.forEach((item) => {
                    let hora_i = moment(item.HORA_INICIO, 'HH:mm');
                    let hora_f = moment(item.HORA_FIN, 'HH:mm');
                    let duration = moment.duration(hora_f.diff(hora_i));
                    let horas = parseInt(duration.asHours());
                    let minutos = parseInt(duration.asMinutes()) % 60;
                    horas_acumuladasTr += parseFloat(horas);
                    minutos_acumuladasTr += parseFloat(minutos);
                    item.DIFERENCIA = horas + ":" + minutos;
                });
                this.horasDiariasD.forEach((hora) => {
                    let hora_i = moment(hora.HORA_INICIO, 'HH:mm');
                    let hora_f = moment(hora.HORA_FIN, 'HH:mm');
                    let duration = moment.duration(hora_f.diff(hora_i));
                    let horas = parseInt(duration.asHours());
                    let minutos = parseInt(duration.asMinutes()) % 60;
                    horas_acumuladasTrD += parseFloat(horas);
                    minutos_acumuladasTrD += parseFloat(minutos);
                    hora.DIFERENCIA = horas + ":" + minutos;
                });
                this.horasNoTrab.forEach((horaN) => {
                    let hora_i = moment(horaN.HORA_INICIO, 'HH:mm');
                    let hora_f = moment(horaN.HORA_FIN, 'HH:mm');
                    let duration = moment.duration(hora_f.diff(hora_i));
                    let horas = parseInt(duration.asHours());
                    let minutos = parseInt(duration.asMinutes()) % 60;
                    horaN.DIFERENCIA = horas + ":" + minutos;
                    if(horaN.MOTIVO == "1"){
                        horas_acumuladas_M1 += horas;
                        minutos_acumuladas_M1 += minutos;
                    }else{
                        horas_acumuladas_M2 += horas;
                        minutos_acumuladas_M2 += minutos;
                    }
                });
                let tecnicos = this.tecnicos;
                //Multiplicacion horas por # tecnicos
                horas_acumuladasTr = horas_acumuladasTr * tecnicos;
                minutos_acumuladasTr = minutos_acumuladasTr * tecnicos;
                horas_acumuladasTrD = horas_acumuladasTrD * tecnicos;
                minutos_acumuladasTrD = minutos_acumuladasTrD * tecnicos;
                horas_acumuladas_M1 = horas_acumuladas_M1 * tecnicos;
                minutos_acumuladas_M1 = minutos_acumuladas_M1 * tecnicos;
                horas_acumuladas_M2 = horas_acumuladas_M2 * tecnicos;
                minutos_acumuladas_M2 = minutos_acumuladas_M2 * tecnicos;
                
                var horasExtraG = Math.floor( this.segundosExtraG / 3600 );
                var minutosExtraG = Math.floor( (this.segundosExtraG % 3600) / 60 );
                minutosExtraG = minutosExtraG < 10 ? '0' + minutosExtraG : minutosExtraG;
                horasExtraG =horasExtraG < 10 ? '0' + horasExtraG : horasExtraG;                        
                //Formateo correcto de hora
                while(minutos_acumuladasTr >= 60){
                    horas_acumuladasTr += 1;
                    minutos_acumuladasTr -= 60;
                }
                while(minutos_acumuladasTrD >= 60){
                    horas_acumuladasTrD += 1;
                    minutos_acumuladasTrD -= 60;
                }
                while(minutos_acumuladas_M1 >= 60){
                    horas_acumuladas_M1 += 1;
                    minutos_acumuladas_M1 -= 60;
                }
                while(minutos_acumuladas_M2 >= 60){
                    horas_acumuladas_M2 += 1;
                    minutos_acumuladas_M2 -= 60;
                }
                //Obtención horas efectivas                
                let horasTotalEfectivas = horas_acumuladasTr + horas_acumuladasTrD;
                let minutosTotalEfectivas = minutos_acumuladasTr + minutos_acumuladasTrD;
                //Formateo horas efectivas
                while(minutosTotalEfectivas >= 60){
                    horasTotalEfectivas += 1;
                    minutosTotalEfectivas -= 60;
                }
                //Obtención horas totales proyecto
                let horasTotalProyecto = horas_acumuladasTr + horas_acumuladasTrD + horas_acumuladas_M1 + horas_acumuladas_M2;
                let minutosTotalProyecto = minutos_acumuladasTr + minutos_acumuladasTrD + minutos_acumuladas_M1 + minutos_acumuladas_M2;
                //Formateo horas totales proyecto                
                while(minutosTotalProyecto >= 60){
                    horasTotalProyecto += 1;
                    minutosTotalProyecto -= 60;
                }                
                this.totalesHoras = {HORAS_TOTALES_PROYECTO: (horasTotalProyecto+"."+minutosTotalProyecto), HORAS_DIARIAS_EFECTIVAS: (horasTotalEfectivas+"."+minutosTotalEfectivas), HORAS_DIARIAS_EXTRA: (horasExtraG+"."+minutosExtraG), HORAS_NO_TRABAJADAS_MOTIVO1: (horas_acumuladas_M1+"."+minutos_acumuladas_M1), HORAS_NO_TRABAJADAS_MOTIVO2: (horas_acumuladas_M2+"."+minutos_acumuladas_M2)};
                this.horasTotalProyecto = parseFloat(this.totalesHoras.HORAS_DIARIAS_EFECTIVAS) + parseFloat(this.totalesHoras.HORAS_DIARIAS_EXTRA) + parseFloat(this.totalesHoras.HORAS_NO_TRABAJADAS_MOTIVO1) + parseFloat(this.totalesHoras.HORAS_NO_TRABAJADAS_MOTIVO2);
                console.log(this.horasTotalProyecto);
            }).catch(error => {
                console.log(error);
            });
        },
        crearGraficaHoras: function(){
            let horasData = [];
            horasData.push(Number(this.horasTotalProyecto).toFixed(2));
            horasData.push(Number(this.totalesHoras.HORAS_DIARIAS_EFECTIVAS).toFixed(2));
            horasData.push(Number(this.totalesHoras.HORAS_DIARIAS_EXTRA).toFixed(2));
            horasData.push(Number(this.totalesHoras.HORAS_NO_TRABAJADAS_MOTIVO1).toFixed(2));
            horasData.push(Number(this.totalesHoras.HORAS_NO_TRABAJADAS_MOTIVO2).toFixed(2));
            var options = {
                chart: {
                  type: 'bar'
                },
                series: [{
                  name: 'Horas',
                  data: horasData
                }],
                xaxis: {
                  categories: ['Total de horas del proyecto' ,'Total de horas efectivas','Total de horas extra','Total de horas Stand by por motivo 1','Total de horas Stand by por motivo 2']
                },
                colors: ['#F9C80E','#3f51b5','#C5D86D','#5A2A27','#2E294E']
              }
              
              var chart = new ApexCharts(document.querySelector("#chartHoras"), options);
              
              chart.render();
          },
        getProyectoCotizacion: async function(){
            await axios.get(global_apiserver + "/public/vindgroup/proyecto-cotizador/?id=" + this.id_proyecto)
            .then(response => {
                //console.log(response);
                this.proyecto_cotizacion = response.data.data[0];
                this.id_proyecto_cotizacion = response.data.data[0].ID;
            }).catch(error => {
                console.log(error);
            });
        },
        getInformacionCotizacion: async function(){
            await axios.get(global_apiserver + "/public/vindgroup/get/informacion/proyecto_cotizacion/?id=" + this.id_proyecto)
            .then(response => {
                //console.log(response);
                this.infoCotizacionProyecto = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
        },
        obtener_costos: async function(){
            await axios.get(global_apiserver + "/public/vindgroup/obtener_total/?id="+this.id_proyecto)
            .then(response => {
                //console.log(response);
                this.costo = response.data.data[0].COSTO_WTGS;
                let valor_porcentaje = Number(this.infoCotizacionProyecto.SUBTOTAL) * (Number(this.infoCotizacionProyecto.MARGEN) / 100);
                let total_con_margen = Number(this.costo) + Number(valor_porcentaje);
                this.costo_total = total_con_margen;
            }).catch(error => {
                console.log(error);
            });
            if(typeof(this.infoCotizacionProyecto) == "undefined"){
                this.showCotizacion = false;
            }else{
                this.showCotizacion = true;
            }
        },
        modal_cotizacion_reporte: async function(){
            let th = this;
            this.reporte = "";
            moment.locale('es-MX');
            this.fecha = moment().format("DD-MMMM-YYYY");
            let fecha_inicio = moment(this.proyecto_cotizacion.FECHA_INICIO).format("DD-MMMM-YYYY");
            let fecha_fin = moment(this.proyecto_cotizacion.FECHA_FIN).format("DD-MMMM-YYYY");
            let valor_porcentaje = Number(this.infoCotizacionProyecto.SUBTOTAL) * (Number(this.infoCotizacionProyecto.MARGEN) / 100);
            let subtotal_margen = Number(this.infoCotizacionProyecto.SUBTOTAL) + Number(valor_porcentaje);
            let total_con_margen = Number(this.costo) + Number(valor_porcentaje);
            let reporte = `
            <div class="reporte">
                <div class="row header-logo">
                    <div class="header-img"><img src="./assets/images/logo.png" alt=""></div>
                    <div class="header-title">PROPUESTA DE PROYECTO</div>
                    <div class="clearfix"></div>
                    <div class="header-empresa">${th.proyecto_cotizacion.CLIENTE}</div>
                </div>
                <br>
                <div class="titulo-cliente">A quien corresponda:</div>
                <div class="texto-f">La presente cotización corresponde al servicio: <strong>${th.proyecto_cotizacion.SERVICIO}</strong> de la categoría <strong>${th.proyecto_cotizacion.CATEGORIA}</strong>, registrado en el proyecto con nombre: <strong>${th.proyecto_cotizacion.NOMBRE}</strong> y código: <strong>${th.proyecto_cotizacion.CODIGO}</strong> con fecha ${th.fecha}.</div>
                <div class="texto-f">Servicio a iniciar el día <strong>${fecha_inicio}</strong> y a terminar el día <strong>${fecha_fin}</strong>, el cual se realizará en el parque con nombre <strong>${th.proyecto_cotizacion.PARQUE}</strong>, teniendo un total de ${th.infoCotizacionProyecto.WTGS} WTGS.</div>
                <div class="texto-f">El servicio lo realizará la empresa ${th.infoCotizacionProyecto.EMPRESA}, siendo el encargado el ${th.proyecto_cotizacion.ENCARGADO_PUESTO} <strong>${th.proyecto_cotizacion.ENCARGADO_NOMBRE}</strong>.</div>
                <div class="texto-f">El tipo de cotización es por: <strong>${th.infoCotizacionProyecto.COTIZACION}</strong>, desglosando los costos a continuación:</div>
                <table class="tabla-estilo">
                    <tr>
                        <th class="background actividadesm" colspan="2">CONCEPTO</th>
                        <th class="background actividadesm">COSTO</th>
                    </tr>
                    `;
                    if(th.infoCotizacionProyecto.COTIZACION == "WTG"){
                        reporte += `
                        <tr>
                            <td class="espacio" colspan="2">Costo por WTG</td>
                            <td class="espacio">$ ${th.infoCotizacionProyecto.COSTO_WTG}</td>
                        </tr>
                        <tr>
                            <th class="espacio total" colspan="2">Subtotal X WTG</th>
                            <th class="espacio total">$ ${subtotal_margen}</th>
                        </tr>
                        `;
                    }else{
                        reporte += `
                        <tr>
                            <td class="espacio" colspan="2">Costo hora hombre</td>
                            <td class="espacio">$ ${th.infoCotizacionProyecto.COSTO_HORA}</td>
                        </tr>
                        <tr>
                            <td class="espacio" colspan="2">Número de técnicos</td>
                            <td class="espacio">${th.infoCotizacionProyecto.NUM_TECNICOS}</td>
                        </tr>
                        <tr>
                            <th class="espacio total" colspan="2">Subtotal X horas</th>
                            <th class="espacio total">$ ${subtotal_margen}</th>
                        </tr>
                        `;
                    }
                    if(typeof(this.cotizaciones) == 'undefined'){}else{
                        th.cotizaciones.forEach((cotiz) => {
                            reporte += `
                                <tr>
                                    <td class="espacio" colspan="2">${cotiz.CONCEPTO}: ${cotiz.DESCRIPCION}</td>
                                    <td class="espacio">$ ${cotiz.COSTO}</td>
                                </tr>
                            `;
                        });
                        reporte += `
                        <tr>
                            <th class="espacio total" colspan="2">Total costos extras</th>
                            <th class="espacio total">$ ${th.total}</th>
                        </tr>
                        `;
                    }
                    reporte += `
                    <tr>
                        <th class="espacio total" colspan="2">Cotización de proyecto en total</th>
                        <th class="espacio total">$ ${total_con_margen}</th>
                    </tr>
                    `;
                    if(th.infoCotizacionProyecto.COTIZACION == "WTG"){
                    reporte += `
                    <tr>
                        <th class="espacio total" colspan="2">Cotización de proyecto X horas</th>
                        <th class="espacio total">$ ${th.proyecto_cotizacion.COTIZACION_INVERSA}</th>
                    </tr>
                    `;
                    }else{
                    reporte += `
                    <tr>
                        <th class="espacio total" colspan="2">Cotización de proyecto X WTG</th>
                        <th class="espacio total">$ ${th.proyecto_cotizacion.COTIZACION_INVERSA}</th>
                    </tr>
                    `;
                    }
                    reporte += `
                </table>
                <div class="texto-f">SALVACON tiene la certeza de que la estrategia
                propuesta realizará la reducción de cargas
                administrativas y contingencias legales,
                manteniendo al 100 por ciento la deducibilidad
                del costo de los servicios, así como también se
                reducen costos fijos y de capacitación.</div>
                <div class="texto-f">Sinceramente, esperamos que nos considerará
                un socio a largo plazo y nos permita ingresar en
                una relación mutuamente beneficiosa.
                Estamos dispuestos a contestar cualquier pregunta
                que tenga y esperamos conversar sobre esta
                oportunidad más adelante.</div>
                <div class="texto-f">Después de recibir este documento, se deben
                realizar los siguientes pasos para llegar al final
                del acuerdo.</div>
                <div class="texto-f">
                    &nbsp;&nbsp;&nbsp;&nbsp;• Presentación de preguntas/sugerencias<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;• Contrapropuesta o aprobación por USTED<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;• Negociación de aranceles, términos, cláusulas
                y condiciones</div>
                <div class="texto-f">Declaramos que esta oferta es vinculante y está
                libre de errores u omisiones. Se ha puesto la debida
                atención para asegurar el cumplimiento de sus
                requerimientos y situación particular. Acordamos
                mantener nuestra propuesta abierta para su
                aceptación.</div>
            </div>
            `;
        this.reporte = reporte;
        $('#modal-imprimir-cotizacion').modal('show');
        },
        obtener_cotizaciones: async function(){
            await axios.get(global_apiserver + "/public/vindgroup/obtener_cotizaciones/?id="+this.id_proyecto_cotizacion)
            .then(response => {
                //console.log(response);
                this.cotizaciones = response.data.data;
                let suma = 0;
                this.cotizaciones.forEach((item) => {
                    suma += Number(item.COSTO);
                });
                this.total = suma;
            }).catch(error => {
                console.log(error);
            });
        },
        carga_aerogeneradores: async function () {
            await axios
                .get(global_apiserver + '/public/vindgroup/wtgs_in_project/?proyecto=' + proyecto)
                .then(response => {
                    //console.log(response);
                    if(response.data.message !== "No se encuentran datos con estos parámetros"){
                        this.aerogeneradores_intervenidos = response.data.data;
                    }else{
                        this.aerogeneradores_intervenidos = [];
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
    iterarSemanas: async function(){
        let acumulador = 0;
        for( {FECHA_FIN, FECHA_INICIO} of this.semanas ){
            const { REPORTE_SEMANAL:{ TOTALES } } = await this.obtener_reporte_semanal_whith_params( FECHA_INICIO, FECHA_FIN ); 
            this.semanas[acumulador]["NEW_INFO"]= TOTALES;
            acumulador++;
        }
        for(let i = 0; i < this.semanas.length; i++){
            
            await this.horaextras(this.semanas[i].FECHA);
            //VARIABLES PARA LAS HORAS EFECTIVAS
            var horasStand1 = (this.horasStandby_1);
            var horasExt = (this.horasExtratotales);
            var horastotal = (this.horasTotales);
            //CONVERTIR HORAS A SEGUNDOS
            var parts = horasStand1.split(':');
            var resultados1= parseFloat(parts[0]) * 3600 + parseFloat(parts[1]) * 60;
            var parts2 = horasExt.split(':');
            var resultados2= parseFloat(parts2[0]) * 3600 + parseFloat(parts2[1]) * 60;
            var parts3 = horastotal.split(':');
            var resultados3= parseFloat(parts3[0]) * 3600 + parseFloat(parts3[1]) * 60;
            //OPERACIONES
            var suma = Math.floor(resultados3)-(resultados1 + resultados2);
            //CONVERTIR SEGUNDOS A HORAS
            function secondsToString(suma) {
            var hour = Math.floor(suma / 3600);
            hour = (hour < 10)? '0' + hour : hour;
            var minute = Math.floor((suma / 60) % 60);
            minute = (minute < 10)? '0' + minute : minute;
            return hour + ':' + minute;
            }
            this.horasEfectivastotales = secondsToString(suma); 
            this.semanas[i]["INFO"] = {NUM_SEMANA: this.weekNumber, INICIO: this.semanas[i].FECHA_INICIO, FIN: this.semanas[i].FECHA_FIN, DURACION: this.diff , HORAS_TOTALES: this.horasTotales, HORAS_EFECTIVAS: this.horasEfectivastotales, HORAS_EXTRA: this.horasExtratotales, HORAS_STAND_BY_1: this.horasStandby_1, HORAS_STAND_BY_2: this.horasStandby_2, TOTAL_WTGS: this.num_wtgs}; 
                 
            let html =`
            <td>${this.semanas[i]["INFO"].NUM_SEMANA}</td> 
            <td>${this.semanas[i].FECHA_INICIO}</td> 
            <td>${this.semanas[i].FECHA_FIN}</td> 
            <td>${this.semanas[i]["INFO"].DURACION}</td> 
            <td>100%</td> 
            <td>${this.semanas[i]["INFO"].HORAS_TOTALES}</td> 
            <td>${this.semanas[i]["INFO"].HORAS_EFECTIVAS}</td>
            <td>${this.semanas[i]["INFO"].HORAS_EXTRA}</td> 
            <td>${this.semanas[i]["INFO"].HORAS_STAND_BY_1}</td> 
            <td>${this.semanas[i]["INFO"].HORAS_STAND_BY_2}</td> 
            <td>${this.semanas[i]["INFO"].TOTAL_WTGS}</td>  
            `
            this.html=html
            //$('#DataResult').html(this.html);
            //console.log(this.horasEfectivastotales);
        }
        
    },
    horaextras: async function(semana){
        let th = this;
        this.bandFirma = false;
        this.reportesFirmadosWeek.forEach(function(reporteFirma, index, array){
            if(reporteFirma == semana){
                th.bandFirma = true;
            }
        });
        this.reporteFecha = semana;
        semanas = semana.split(' ');
        fechaF = semanas[2];
        this.fecha_fin = fechaF;
        await this.obtener_actividades_semanal(semana);  
               
        this.reporte = ""; 
         if(!th.actividadesS) return toastr.error("Sin actividades") 
        let fecha_lunes="", fecha_martes="",fecha_miercoles="",fecha_jueves="",fecha_viernes="",fecha_sabado="",fecha_domingo ="";
        let wtg_lunes=[],wtg_martes=[],wtg_miercoles=[],wtg_jueves=[],wtg_viernes=[],wtg_sabado=[],wtg_domingo =[];
        let tecnicos_lunes= this.tecnicos,tecnicos_martes= this.tecnicos,tecnicos_miercoles= this.tecnicos,tecnicos_jueves= this.tecnicos,tecnicos_viernes= this.tecnicos,tecnicos_sabado= this.tecnicos,tecnicos_domingo = this.tecnicos;
        //VARIABLES LUNES
        let horast_lunes= 0,horast_acumuladas_lunes = 0,minutost_acumulados_lunes = 0,horas1_lunes= 0,horas1_acumuladas_lunes = 0,minutos1_acumulados_lunes = 0,horas2_lunes= 0,horas2_acumuladas_lunes = 0,minutos2_acumulados_lunes = 0;
        let totalht_lunes=0,totalh1_lunes=0,totalh2_lunes=0,totalhorast_lunes=0, horas_ext_lunes=0, totalhoras_ext_lunes=0; 
        //VARIABLES MARTES
        let horast_martes= 0,horast_acumuladas_martes = 0,minutost_acumulados_martes = 0,horas1_martes= 0,horas1_acumuladas_martes = 0,minutos1_acumulados_martes = 0,horas2_martes= 0,horas2_acumuladas_martes = 0,minutos2_acumulados_martes = 0;
        let totalht_martes=0,totalh1_martes=0,totalh2_martes=0,totalhorast_martes=0, horas_ext_martes=0, totalhoras_ext_martes=0; 
        //VARIABLES MIERCOLES
        let horast_miercoles= 0,horast_acumuladas_miercoles = 0,minutost_acumulados_miercoles = 0,horas1_miercoles= 0,horas1_acumuladas_miercoles = 0,minutos1_acumulados_miercoles = 0,horas2_miercoles= 0,horas2_acumuladas_miercoles = 0,minutos2_acumulados_miercoles = 0;
        let totalht_miercoles=0,totalh1_miercoles=0,totalh2_miercoles=0,totalhorast_miercoles=0, horas_ext_miercoles=0, totalhoras_ext_miercoles=0;                                   
        //VARIABLES JUEVES
        let horast_jueves= 0,horast_acumuladas_jueves = 0,minutost_acumulados_jueves = 0,horas1_jueves= 0,horas1_acumuladas_jueves = 0,minutos1_acumulados_jueves = 0,horas2_jueves= 0,horas2_acumuladas_jueves = 0,minutos2_acumulados_jueves = 0;
        let totalht_jueves=0,totalh1_jueves=0,totalh2_jueves=0,totalhorast_jueves=0, horas_ext_jueves=0, totalhoras_ext_jueves=0; 
        //VARIABLES VIERNES
        let horast_viernes= 0,horast_acumuladas_viernes = 0,minutost_acumulados_viernes = 0,horas1_viernes= 0,horas1_acumuladas_viernes = 0,minutos1_acumulados_viernes = 0,horas2_viernes= 0,horas2_acumuladas_viernes = 0,minutos2_acumulados_viernes = 0;
        let totalht_viernes=0,totalh1_viernes=0,totalh2_viernes=0,totalhorast_viernes=0, horas_ext_viernes=0, totalhoras_ext_viernes=0;
        //VARIABLES SABADO
        let horast_sabado= 0,horast_acumuladas_sabado = 0,minutost_acumulados_sabado = 0,horas1_sabado= 0,horas1_acumuladas_sabado = 0,minutos1_acumulados_sabado = 0,horas2_sabado= 0,horas2_acumuladas_sabado = 0,minutos2_acumulados_sabado = 0;
        let totalht_sabado=0,totalh1_sabado=0,totalh2_sabado=0,totalhorast_sabado=0, horas_ext_sabado=0, totalhoras_ext_sabado=0;
        //VARIABLES DOMINGO
        let horast_domingo= 0,horast_acumuladas_domingo = 0,minutost_acumulados_domingo = 0,horas1_domingo= 0,horas1_acumuladas_domingo = 0,minutos1_acumulados_domingo = 0,horas2_domingo= 0,horas2_acumuladas_domingo = 0,minutos2_acumulados_domingo = 0;
        let totalht_domingo=0,totalh1_domingo=0,totalh2_domingo=0,totalhorast_domingo=0, horas_ext_domingo=0, totalhoras_ext_domingo=0;
        //VARIABLES TOTALES
        let ttotalht= 0,ttotalh1 = 0,ttotalh2 = 0,ttotalhoras = 0, ttotalhext = 0;    
        this.horasTotales = ttotalht;                                             
        console.log(this.actividadesS);
        for(let i = 0; i < this.actividadesS.length; i++) { 
            if(this.actividadesS[i].SEMANA=="Monday"){
                if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                wtg_lunes[i] = this.actividadesS[i].NOMBRE;}
                //tecnicos_lunes = this.tecnicos;

                var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                var duracion = moment.duration(fin.diff(inicio));                    
                var horas = parseInt(duracion.asHours());                    
                var minutos = parseInt(duracion.asMinutes()) % 60;
                //HORAS LUNES
                if(this.actividadesS[i].HORA_STAND){
                    if(this.actividadesS[i].MOTIVO==1){
                    horas1_acumuladas_lunes += parseFloat(horas);
                    minutos1_acumulados_lunes += parseFloat(minutos); 
                    }
                    if(this.actividadesS[i].MOTIVO==2){
                    horas2_acumuladas_lunes += parseFloat(horas);
                    minutos2_acumulados_lunes += parseFloat(minutos);                             
                    }
                    }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                    horast_acumuladas_lunes += parseFloat(horas);
                    minutost_acumulados_lunes += parseFloat(minutos);  
                    }                     
                if(this.actividadesS[i].FECHA!=undefined){
                fecha_lunes = this.actividadesS[i].FECHA;  
                await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_lunes )
                    .then(response => {                        
                        tecnicos_lunes = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });   
                }
            }
            if(this.actividadesS[i].SEMANA=="Tuesday"){
                if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                wtg_martes[i] = this.actividadesS[i].NOMBRE;}                    
                //tecnicos_martes = this.tecnicos;

                var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                var duracion = moment.duration(fin.diff(inicio));                    
                var horas = parseInt(duracion.asHours());                    
                var minutos = parseInt(duracion.asMinutes()) % 60;
                //HORAS MARTES
                if(this.actividadesS[i].HORA_STAND){
                    if(this.actividadesS[i].MOTIVO==1){
                    horas1_acumuladas_martes += parseFloat(horas);
                    minutos1_acumulados_martes += parseFloat(minutos); 
                    }
                    if(this.actividadesS[i].MOTIVO==2){
                    horas2_acumuladas_martes += parseFloat(horas);
                    minutos2_acumulados_martes += parseFloat(minutos);                             
                    }
                    }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                    horast_acumuladas_martes += parseFloat(horas);
                    minutost_acumulados_martes += parseFloat(minutos);  
                    }                      
                if(this.actividadesS[i].FECHA!=undefined){
                fecha_martes = this.actividadesS[i].FECHA;    
                await axios
                    .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_martes )
                    .then(response => {                        
                        tecnicos_martes = response.data.data;               
                    }).catch(error => {
                         console.log(error);
                    });  
                }
            }  
            if(this.actividadesS[i].SEMANA=="Wednesday"){
                if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                wtg_miercoles[i] = this.actividadesS[i].NOMBRE;}                     
                //tecnicos_miercoles = this.tecnicos;

                var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                var duracion = moment.duration(fin.diff(inicio));                    
                var horas = parseInt(duracion.asHours());                    
                var minutos = parseInt(duracion.asMinutes()) % 60;
                //HORAS MIERCOLES
                if(this.actividadesS[i].HORA_STAND){
                    if(this.actividadesS[i].MOTIVO==1){
                    horas1_acumuladas_miercoles += parseFloat(horas);
                    minutos1_acumulados_miercoles += parseFloat(minutos); 
                    }
                    if(this.actividadesS[i].MOTIVO==2){
                    horas2_acumuladas_miercoles += parseFloat(horas);
                    minutos2_acumulados_miercoles += parseFloat(minutos);                             
                    }
                    }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                    horast_acumuladas_miercoles += parseFloat(horas);
                    minutost_acumulados_miercoles += parseFloat(minutos);  
                    }                      
                if(this.actividadesS[i].FECHA!=undefined){
                fecha_miercoles = this.actividadesS[i].FECHA;   
                await axios
                .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_miercoles )
                .then(response => {                        
                    tecnicos_miercoles = response.data.data;               
                }).catch(error => {
                     console.log(error);
                });
                }
            } 
            if(this.actividadesS[i].SEMANA=="Thursday"){
                if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                wtg_jueves[i] = this.actividadesS[i].NOMBRE;}                                       
                //tecnicos_jueves = this.tecnicos;

                var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                var duracion = moment.duration(fin.diff(inicio));                    
                var horas = parseInt(duracion.asHours());                    
                var minutos = parseInt(duracion.asMinutes()) % 60;
                //HORAS JUEVES
                if(this.actividadesS[i].HORA_STAND){
                    if(this.actividadesS[i].MOTIVO==1){
                    horas1_acumuladas_jueves += parseFloat(horas);
                    minutos1_acumulados_jueves += parseFloat(minutos); 
                    }
                    if(this.actividadesS[i].MOTIVO==2){
                    horas2_acumuladas_jueves += parseFloat(horas);
                    minutos2_acumulados_jueves += parseFloat(minutos);                             
                    }
                    }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                    horast_acumuladas_jueves += parseFloat(horas);
                    minutost_acumulados_jueves += parseFloat(minutos);  
                    }                
                if(this.actividadesS[i].FECHA!=undefined){
                fecha_jueves = this.actividadesS[i].FECHA;  
                await axios
                .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_jueves )
                .then(response => {                        
                    tecnicos_jueves = response.data.data;               
                }).catch(error => {
                     console.log(error);
                });  
                }
            }  
            if(this.actividadesS[i].SEMANA=="Friday"){
                if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                wtg_viernes[i] = this.actividadesS[i].NOMBRE;}                    
                //tecnicos_viernes = this.tecnicos;

                var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                var duracion = moment.duration(fin.diff(inicio));                    
                var horas = parseInt(duracion.asHours());                    
                var minutos = parseInt(duracion.asMinutes()) % 60;
                //HORAS VIERNES
                if(this.actividadesS[i].HORA_STAND){
                    if(this.actividadesS[i].MOTIVO==1){
                    horas1_acumuladas_viernes += parseFloat(horas);
                    minutos1_acumulados_viernes += parseFloat(minutos); 
                    }
                    if(this.actividadesS[i].MOTIVO==2){
                    horas2_acumuladas_viernes += parseFloat(horas);
                    minutos2_acumulados_viernes += parseFloat(minutos);                             
                    }
                    }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                    horast_acumuladas_viernes += parseFloat(horas);
                    minutost_acumulados_viernes += parseFloat(minutos);  
                    }                      
                if(this.actividadesS[i].FECHA!=undefined){
                fecha_viernes = this.actividadesS[i].FECHA;    
                await axios
                .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_viernes )
                .then(response => {                        
                    tecnicos_viernes = response.data.data;               
                }).catch(error => {
                     console.log(error);
                });
                }
            }
            if(this.actividadesS[i].SEMANA=="Saturday"){
                if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                wtg_sabado[i] = this.actividadesS[i].NOMBRE;}                    
                //tecnicos_sabado = this.tecnicos;

                var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                var duracion = moment.duration(fin.diff(inicio));                    
                var horas = parseInt(duracion.asHours());                    
                var minutos = parseInt(duracion.asMinutes()) % 60;
                //HORAS SABADO
                if(this.actividadesS[i].HORA_STAND){
                    if(this.actividadesS[i].MOTIVO==1){
                    horas1_acumuladas_sabado += parseFloat(horas);
                    minutos1_acumulados_sabado += parseFloat(minutos); 
                    }
                    if(this.actividadesS[i].MOTIVO==2){
                    horas2_acumuladas_sabado += parseFloat(horas);
                    minutos2_acumulados_sabado += parseFloat(minutos);                             
                    }
                    }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                    horast_acumuladas_sabado += parseFloat(horas);
                    minutost_acumulados_sabado += parseFloat(minutos);  
                    }                    
                if(this.actividadesS[i].FECHA!=undefined){
                fecha_sabado= this.actividadesS[i].FECHA;    
                await axios
                .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_sabado )
                .then(response => {                        
                    tecnicos_sabado = response.data.data;               
                }).catch(error => {
                     console.log(error);
                });
                }
            }
            if(this.actividadesS[i].SEMANA=="Sunday"){
                if(this.actividadesS[i].NOMBRE && this.actividadesS[i].NOMBRE!="vacío" && this.actividadesS[i].NOMBRE!=null){
                wtg_domingo[i] = this.actividadesS[i].NOMBRE;}                     
                //tecnicos_domingo = this.tecnicos;

                var inicio = moment(this.actividadesS[i].HORA_INICIO, 'HH:mm');
                var fin = moment(this.actividadesS[i].HORA_FIN, 'HH:mm');
                var duracion = moment.duration(fin.diff(inicio));                    
                var horas = parseInt(duracion.asHours());                    
                var minutos = parseInt(duracion.asMinutes()) % 60;
                //HORAS DOMINGO
                if(this.actividadesS[i].HORA_STAND){
                    if(this.actividadesS[i].MOTIVO==1){
                    horas1_acumuladas_domingo += parseFloat(horas);
                    minutos1_acumulados_domingo += parseFloat(minutos); 
                    }
                    if(this.actividadesS[i].MOTIVO==2){
                    horas2_acumuladas_domingo += parseFloat(horas);
                    minutos2_acumulados_domingo += parseFloat(minutos);                             
                    }
                    }else if(th.actividadesS[i].ACTIVIDAD!="Hora de comida "){
                    horast_acumuladas_domingo += parseFloat(horas);
                    minutost_acumulados_domingo += parseFloat(minutos);  
                    }                     
                if(this.actividadesS[i].FECHA!=undefined){
                fecha_domingo = this.actividadesS[i].FECHA;    
                await axios
                .get( global_apiserver + '/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=' + this.id_proyecto + "&fecha=" +fecha_domingo )
                .then(response => {                        
                    tecnicos_domingo = response.data.data;               
                }).catch(error => {
                     console.log(error);
                });
                }
            }             
        }
            var segundoExtTotales = 0;
            //LUNES
            //HORAS TRABAJADAS LUNES
            var horas_Segundos = horast_acumuladas_lunes * 3600;
            var minutos_Segundos = minutost_acumulados_lunes * 60;
            var segundos = minutos_Segundos + horas_Segundos;  
            //HORAS EXTRA LUNES
            var segundosExtra = segundos-34200;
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
            var segundosExtraT = segundosExtra*tecnicos_lunes;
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
            var horas_Segundos = (horast_acumuladas_lunes * 3600)*tecnicos_lunes;
            var minutos_Segundos = (minutost_acumulados_lunes * 60)*tecnicos_lunes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalht_lunes = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [1] LUNES
            var horas_Segundos = (horas1_acumuladas_lunes * 3600)*tecnicos_lunes;
            var minutos_Segundos = (minutos1_acumulados_lunes * 60)*tecnicos_lunes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh1_lunes = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [2] LUNES
            var horas_Segundos = (horas2_acumuladas_lunes * 3600)*tecnicos_lunes;
            var minutos_Segundos = (minutos2_acumulados_lunes * 60)*tecnicos_lunes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh2_lunes = hours + ":" + minutes; 
            //TOTAL DE HORAS LUNES
            var horas_Segundos = ((horast_acumuladas_lunes * 3600)+(horas1_acumuladas_lunes * 3600)+(horas2_acumuladas_lunes * 3600))*tecnicos_lunes;
            var minutos_Segundos = ((minutost_acumulados_lunes * 60)+(minutos1_acumulados_lunes * 60)+(minutos2_acumulados_lunes * 60))*tecnicos_lunes;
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
            //HORAS EXTRA MARTES
            var segundosExtra = segundos-34200;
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
            var segundosExtraT = segundosExtra*tecnicos_martes;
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
            var horas_Segundos = (horast_acumuladas_martes * 3600)*tecnicos_martes;
            var minutos_Segundos = (minutost_acumulados_martes * 60)*tecnicos_martes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalht_martes = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [1] MARTES
            var horas_Segundos = (horas1_acumuladas_martes * 3600)*tecnicos_martes;
            var minutos_Segundos = (minutos1_acumulados_martes * 60)*tecnicos_martes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh1_martes = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [2] MARTES
            var horas_Segundos = (horas2_acumuladas_martes * 3600)*tecnicos_martes;
            var minutos_Segundos = (minutos2_acumulados_martes * 60)*tecnicos_martes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh2_martes = hours + ":" + minutes; 
            //TOTAL DE HORAS MARTES
            var horas_Segundos = ((horast_acumuladas_martes * 3600)+(horas1_acumuladas_martes * 3600)+(horas2_acumuladas_martes * 3600))*tecnicos_martes;
            var minutos_Segundos = ((minutost_acumulados_martes * 60)+(minutos1_acumulados_martes * 60)+(minutos2_acumulados_martes * 60))*tecnicos_martes;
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
            //HORAS EXTRA MIERCOLES
            var segundosExtra = segundos-34200;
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
            var segundosExtraT = segundosExtra*tecnicos_miercoles;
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
            var horas_Segundos = (horast_acumuladas_miercoles * 3600)*tecnicos_miercoles;
            var minutos_Segundos = (minutost_acumulados_miercoles * 60)*tecnicos_miercoles;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalht_miercoles = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [1] MIERCOLES
            var horas_Segundos = (horas1_acumuladas_miercoles * 3600)*tecnicos_miercoles;
            var minutos_Segundos = (minutos1_acumulados_miercoles * 60)*tecnicos_miercoles;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh1_miercoles = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [2] MIERCOLES
            var horas_Segundos = (horas2_acumuladas_miercoles * 3600)*tecnicos_miercoles;
            var minutos_Segundos = (minutos2_acumulados_miercoles * 60)*tecnicos_miercoles;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh2_miercoles = hours + ":" + minutes; 
            //TOTAL DE HORAS MIERCOLES
            var horas_Segundos = ((horast_acumuladas_miercoles * 3600)+(horas1_acumuladas_miercoles * 3600)+(horas2_acumuladas_miercoles * 3600))*tecnicos_miercoles;
            var minutos_Segundos = ((minutost_acumulados_miercoles * 60)+(minutos1_acumulados_miercoles * 60)+(minutos2_acumulados_miercoles * 60))*tecnicos_miercoles;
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
            //HORAS EXTRA JUEVES
            var segundosExtra = segundos-34200;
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
            horas_ext_jueves = hoursExtra+":"+minutosExtra;
            var segundosExtraT = segundosExtra*tecnicos_jueves;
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
            var horas_Segundos = (horast_acumuladas_jueves * 3600)*tecnicos_jueves;
            var minutos_Segundos = (minutost_acumulados_jueves * 60)*tecnicos_jueves;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalht_jueves = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [1] JUEVES
            var horas_Segundos = (horas1_acumuladas_jueves * 3600)*tecnicos_jueves;
            var minutos_Segundos = (minutos1_acumulados_jueves * 60)*tecnicos_jueves;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh1_jueves = hours + ":" + minutes; 
            //TOTAL HORAS STAND BY [2] JUEVES
            var horas_Segundos = (horas2_acumuladas_jueves * 3600)*tecnicos_jueves;
            var minutos_Segundos = (minutos2_acumulados_jueves * 60)*tecnicos_jueves;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh2_jueves = hours + ":" + minutes; 
            //TOTAL DE HORAS JUEVES
            var horas_Segundos = ((horast_acumuladas_jueves * 3600)+(horas1_acumuladas_jueves * 3600)+(horas2_acumuladas_jueves * 3600))*tecnicos_jueves;
            var minutos_Segundos = ((minutost_acumulados_jueves * 60)+(minutos1_acumulados_jueves * 60)+(minutos2_acumulados_jueves * 60))*tecnicos_jueves;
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
            //HORAS EXTRA VIERNES
            var segundosExtra = segundos-34200;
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
            horas_ext_viernes = hoursExtra+":"+minutosExtra;
            var segundosExtraT = segundosExtra*tecnicos_viernes;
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
            var horas_Segundos = (horast_acumuladas_viernes * 3600)*tecnicos_viernes;
            var minutos_Segundos = (minutost_acumulados_viernes * 60)*tecnicos_viernes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalht_viernes = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [1] VIERNES
            var horas_Segundos = (horas1_acumuladas_viernes * 3600)*tecnicos_viernes;
            var minutos_Segundos = (minutos1_acumulados_viernes * 60)*tecnicos_viernes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh1_viernes = hours + ":" + minutes; 
            //TOTAL HORAS STAND BY [2] VIERNES
            var horas_Segundos = (horas2_acumuladas_viernes * 3600)*tecnicos_viernes;
            var minutos_Segundos = (minutos2_acumulados_viernes * 60)*tecnicos_viernes;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh2_viernes = hours + ":" + minutes; 
            //TOTAL DE HORAS VIERNES
            var horas_Segundos = ((horast_acumuladas_viernes * 3600)+(horas1_acumuladas_viernes * 3600)+(horas2_acumuladas_viernes * 3600))*tecnicos_viernes;
            var minutos_Segundos = ((minutost_acumulados_viernes * 60)+(minutos1_acumulados_viernes * 60)+(minutos2_acumulados_viernes * 60))*tecnicos_viernes;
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
            //HORAS EXTRA SABADO
            var segundosExtra = segundos-34200;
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
            var segundosExtraT = segundosExtra*tecnicos_sabado;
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
            var horas_Segundos = (horast_acumuladas_sabado * 3600)*tecnicos_sabado;
            var minutos_Segundos = (minutost_acumulados_sabado * 60)*tecnicos_sabado;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalht_sabado = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [1] SABADO
            var horas_Segundos = (horas1_acumuladas_sabado * 3600)*tecnicos_sabado;
            var minutos_Segundos = (minutos1_acumulados_sabado * 60)*tecnicos_sabado;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh1_sabado = hours + ":" + minutes; 
            //TOTAL HORAS STAND BY [2] SABADO
            var horas_Segundos = (horas2_acumuladas_sabado * 3600)*tecnicos_sabado;
            var minutos_Segundos = (minutos2_acumulados_sabado * 60)*tecnicos_sabado;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh2_sabado = hours + ":" + minutes; 
            //TOTAL DE HORAS SABADO
            var horas_Segundos = ((horast_acumuladas_sabado * 3600)+(horas1_acumuladas_sabado * 3600)+(horas2_acumuladas_sabado * 3600))*tecnicos_sabado;
            var minutos_Segundos = ((minutost_acumulados_sabado * 60)+(minutos1_acumulados_sabado * 60)+(minutos2_acumulados_sabado * 60))*tecnicos_sabado;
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
            //HORAS EXTRA DOMINGO
            var segundosExtra = segundos-34200;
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
            horas_ext_domingo = hoursExtra+":"+minutosExtra;
            var segundosExtraT = segundosExtra*tecnicos_domingo;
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
            var horas_Segundos = (horast_acumuladas_domingo * 3600)*tecnicos_domingo;
            var minutos_Segundos = (minutost_acumulados_domingo * 60)*tecnicos_domingo;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalht_domingo = hours + ":" + minutes;  
            //TOTAL HORAS STAND BY [1] DOMINGO
            var horas_Segundos = (horas1_acumuladas_domingo * 3600)*tecnicos_domingo;
            var minutos_Segundos = (minutos1_acumulados_domingo * 60)*tecnicos_domingo;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh1_domingo = hours + ":" + minutes; 
            //TOTAL HORAS STAND BY [2] DOMINGO
            var horas_Segundos = (horas2_acumuladas_domingo * 3600)*tecnicos_domingo;
            var minutos_Segundos = (minutos2_acumulados_domingo * 60)*tecnicos_domingo;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalh2_domingo = hours + ":" + minutes; 
            //TOTAL DE HORAS DOMINGO
            var horas_Segundos = ((horast_acumuladas_domingo * 3600)+(horas1_acumuladas_domingo * 3600)+(horas2_acumuladas_domingo * 3600))*tecnicos_domingo;
            var minutos_Segundos = ((minutost_acumulados_domingo * 60)+(minutos1_acumulados_domingo * 60)+(minutos2_acumulados_domingo * 60))*tecnicos_domingo;
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            totalhorast_domingo = hours + ":" + minutes; 

            //TOTALES
            //TOTAL DE HORAS TRABAJADAS
            var horas_Segundos = ((horast_acumuladas_lunes * 3600)*tecnicos_lunes)+((horast_acumuladas_martes * 3600)*tecnicos_martes)+((horast_acumuladas_miercoles * 3600)*tecnicos_miercoles)+((horast_acumuladas_jueves * 3600)*tecnicos_jueves)+((horast_acumuladas_viernes * 3600)*tecnicos_viernes)+((horast_acumuladas_sabado * 3600)*tecnicos_sabado)+((horast_acumuladas_domingo * 3600)*tecnicos_domingo);
            var minutos_Segundos = ((minutost_acumulados_lunes * 60)*tecnicos_lunes)+((minutost_acumulados_martes * 60)*tecnicos_martes)+((minutost_acumulados_miercoles * 60)*tecnicos_miercoles)+((minutost_acumulados_jueves * 60)*tecnicos_jueves)+((minutost_acumulados_viernes * 60)*tecnicos_viernes)+((minutost_acumulados_sabado * 60)*tecnicos_sabado)+((minutost_acumulados_domingo * 60)*tecnicos_domingo);
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            ttotalht = hours + ":" + minutes; 
            this.horasTotales = ttotalht;
            //TOTAL DE HORAS EXTRA
            var hours = Math.floor( segundoExtTotales / 3600 );
            var minutes = Math.floor( (segundoExtTotales % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours = hours < 10 ? '0' + hours : hours;
            ttotalhext = hours + ":" + minutes;
            this.horasExtratotales = ttotalhext;
            //TOTAL DE HORAS STAND BY [1]
            var horas_Segundos = ((horas1_acumuladas_lunes * 3600)*tecnicos_lunes)+((horas1_acumuladas_martes * 3600)*tecnicos_martes)+((horas1_acumuladas_miercoles * 3600)*tecnicos_miercoles)+((horas1_acumuladas_jueves * 3600)*tecnicos_jueves)+((horas1_acumuladas_viernes * 3600)*tecnicos_viernes)+((horas1_acumuladas_sabado * 3600)*tecnicos_sabado)+((horas1_acumuladas_domingo * 3600)*tecnicos_domingo);
            var minutos_Segundos = ((minutos1_acumulados_lunes * 60)*tecnicos_lunes)+((minutos1_acumulados_martes * 60)*tecnicos_martes)+((minutos1_acumulados_miercoles * 60)*tecnicos_miercoles)+((minutos1_acumulados_jueves * 60)*tecnicos_jueves)+((minutos1_acumulados_viernes * 60)*tecnicos_viernes)+((minutos1_acumulados_sabado * 60)*tecnicos_sabado)+((minutos1_acumulados_domingo * 60)*tecnicos_domingo);
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            ttotalh1 = hours + ":" + minutes;
            this.horasStandby_1 = ttotalh1;
            //TOTAL DE HORAS STAND BY [2]
            var horas_Segundos = ((horas2_acumuladas_lunes * 3600)*tecnicos_lunes)+((horas2_acumuladas_martes * 3600)*tecnicos_martes)+((horas2_acumuladas_miercoles * 3600)*tecnicos_miercoles)+((horas2_acumuladas_jueves * 3600)*tecnicos_jueves)+((horas2_acumuladas_viernes * 3600)*tecnicos_viernes)+((horas2_acumuladas_sabado * 3600)*tecnicos_sabado)+((horas2_acumuladas_domingo * 3600)*tecnicos_domingo);
            var minutos_Segundos = ((minutos2_acumulados_lunes * 60)*tecnicos_lunes)+((minutos2_acumulados_martes * 60)*tecnicos_martes)+((minutos2_acumulados_miercoles * 60)*tecnicos_miercoles)+((minutos2_acumulados_jueves * 60)*tecnicos_jueves)+((minutos2_acumulados_viernes * 60)*tecnicos_viernes)+((minutos2_acumulados_sabado * 60)*tecnicos_sabado)+((minutos2_acumulados_domingo * 60)*tecnicos_domingo);
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            ttotalh2 = hours + ":" + minutes;
            this.horasStandby_2 = ttotalh2;
            //TOTAL DE HORAS TOTAL
            var horas_Segundos = (((horast_acumuladas_lunes * 3600)+(horas1_acumuladas_lunes * 3600)+(horas2_acumuladas_lunes * 3600))*tecnicos_lunes)+(((horast_acumuladas_martes * 3600)+(horas1_acumuladas_martes * 3600)+(horas2_acumuladas_martes * 3600))*tecnicos_martes)+(((horast_acumuladas_miercoles * 3600)+(horas1_acumuladas_miercoles * 3600)+(horas2_acumuladas_miercoles * 3600))*tecnicos_miercoles)+(((horast_acumuladas_jueves * 3600)+(horas1_acumuladas_jueves * 3600)+(horas2_acumuladas_jueves * 3600))*tecnicos_jueves)+(((horast_acumuladas_viernes * 3600)+(horas1_acumuladas_viernes * 3600)+(horas2_acumuladas_viernes * 3600))*tecnicos_viernes)+(((horast_acumuladas_sabado * 3600)+(horas1_acumuladas_sabado * 3600)+(horas2_acumuladas_sabado * 3600))*tecnicos_sabado)+(((horast_acumuladas_domingo * 3600)+(horas1_acumuladas_domingo * 3600)+(horas2_acumuladas_domingo * 3600))*tecnicos_domingo);
            var minutos_Segundos = (((minutost_acumulados_lunes * 60)+(minutos1_acumulados_lunes * 60)+(minutos2_acumulados_lunes * 60))*tecnicos_lunes)+(((minutost_acumulados_martes * 60)+(minutos1_acumulados_martes * 60)+(minutos2_acumulados_martes * 60))*tecnicos_martes)+(((minutost_acumulados_miercoles * 60)+(minutos1_acumulados_miercoles * 60)+(minutos2_acumulados_miercoles * 60))*tecnicos_miercoles)+(((minutost_acumulados_jueves * 60)+(minutos1_acumulados_jueves * 60)+(minutos2_acumulados_jueves * 60))*tecnicos_jueves)+(((minutost_acumulados_viernes * 60)+(minutos1_acumulados_viernes * 60)+(minutos2_acumulados_viernes * 60))*tecnicos_viernes)+(((minutost_acumulados_sabado * 60)+(minutos1_acumulados_sabado * 60)+(minutos2_acumulados_sabado * 60))*tecnicos_sabado)+(((minutost_acumulados_domingo * 60)+(minutos1_acumulados_domingo * 60)+(minutos2_acumulados_domingo * 60))*tecnicos_domingo);
            var segundos = minutos_Segundos + horas_Segundos;  
            var hours = Math.floor( segundos / 3600 );
            var minutes = Math.floor( (segundos % 3600) / 60 );                 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            hours =hours < 10 ? '0' + hours : hours;                      
            ttotalhoras = hours + ":" + minutes; 
            //TOTAL DE HORAS EFECTIVAS
            
            
            
                                                                                                                                                           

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
        },
        red_checklist( aerogenerador ) {
        location.href = `./aerogenerador-checklist?id=${aerogenerador}&proyecto=${proyecto}&estado=No_OK`;
        },
        async obtener_checklist( id , filtro = 'todos' ) {
            return await axios
            .get( `${ global_apiserver }/public/vindgroup/checklist_wtg_with_filters/?wtg=${ id }&filtro=${ filtro }`)
            .then(( { data:{ data } }) => data ).catch( console.log );
        },
        async obtener_proyecto( id ){
            return await axios
            .get( `${ global_apiserver }/public/vindgroup/proyecto_to_checkL/?id=${ id }` )
            .then( ( { data:{ LOGO },data:{ data } } ) => ( { ...data[0], LOGO } ) ).catch( console.log );
        },
        async obtener_wtg( id_aerogenerador ) {
            return await axios
            .get( `${ global_apiserver }/public/vindgroup/wtg/?id=${ id_aerogenerador }` )
            .then( ( {data: { data }} ) => data[0] ).catch( console.log );
        },
        // Inicio de funciones para tabla de contenidos de aerogeneradores
        async informacion_de_checklist ( aerogeneradores ){
            const INFORMACION_AEROGENERADORES_CHECKLIST = [];
            for( { CONTRATISTA, FABRICANTE, ID, NOMBRE } of aerogeneradores){
                const checklist = await this.obtener_checklist( ID );
                const AP_CALIDAD =  await checklist.some( ({ APROBADA_CALIDAD }) => APROBADA_CALIDAD === null );
                const { CLIENTE, SERVICIO, CATEGORIA, ENCARGADO_NOMBRE, PARQUE, LOGO } = await this.obtener_proyecto( proyecto );
                const NO_OK =  await checklist.some( ({ RESPUESTA }) => RESPUESTA ==="No Ok" );
                const FACTUALIZACION = await checklist.some(({ FECHA_ACTUALIZACION }) => FECHA_ACTUALIZACION === null );
                if( FACTUALIZACION ){
                    continue;
                } 
                const { FECHA_ACTUALIZACION } = checklist.find( ({ FECHA_ACTUALIZACION }) => FECHA_ACTUALIZACION );
                const AEROGENERADOR = await this.obtener_wtg( ID );
                if( AP_CALIDAD === false ){
                    INFORMACION_AEROGENERADORES_CHECKLIST.push({
                        CONTRATISTA,
                        FABRICANTE,
                        ID,
                        NOMBRE,
                        NO_OK,
                        SERVICIO,
                        CLIENTE,
                        CATEGORIA,
                        ENCARGADO_NOMBRE,
                        PARQUE,
                        LOGO,
                        FECHA_DE_REVISION: (FECHA_ACTUALIZACION.split(" "))[0],
                        CHECKLIST_WTG: [ ...checklist ]     
                    });
                }
            }
            console.log(INFORMACION_AEROGENERADORES_CHECKLIST);
            return INFORMACION_AEROGENERADORES_CHECKLIST;
        },
        modal_reporte: function( { CONTRATISTA, FABRICANTE, ID, NOMBRE, NO_OK, SERVICIO, FECHA_DE_REVISION, CLIENTE, CATEGORIA, ENCARGADO_NOMBRE, PARQUE, LOGO, CHECKLIST_WTG, CODIGO } ){
            //     let th = this;
                this.reporte_checklist_pdf = "";
                //console.log(this.actividades_reporte);
              //  if(th.actividades_reporte == 0) return toastr.error("Sin actividades") 
                let reporte = /* html */`
                <style>
             /* Estilos css*/
                @import url('./assets/css/vindgroup_checklist.css');
            </style>
            <!-- Portada -->
            <div class="contenedor">
              <div class="filas">
                <div class="logoCentral">
                  <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/Captura_de_pantalla_2023-06-02_163125_blog_45a4fb59448a3fec6ffb6708ee1983c5.webp" alt="" srcset="">
                </div>
              </div>
              <div class="filas">
                <div class="titulosCentrales">
                  <h1>${SERVICIO}</h1>
                  <!-- <h2>COMPONENTE: <P></P></h2> -->
                  <h2>PARQUE EOLICO: <P>${PARQUE}</P></h2>
                  <h2>AEROGENERADOR: <p>${NOMBRE}</p></h2>
                </div>
              </div>
            </div>
            <!-- Indice -->
            <div class="contenedor">
              <div class="encabezado">
                <div class="logo">
                   <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/Captura_de_pantalla_2023-06-02_163125_blog_45a4fb59448a3fec6ffb6708ee1983c5.webp" alt="" srcset="">
                </div>
                <div class="titulo">
                   <div class="columnas">
                     <p>SISTEMA DE GESTIÓN INTEGRAL</p>
                   </div>
                   <div class="columnas">
                     <p>${SERVICIO}</p>
                   </div>
                </div>
                <div class="informacion">
                   <div class="columnas-info">
                     <p>Código: <span>${CODIGO}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Vercion: <span>00</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Actualización: <span>${this.fecha_actualizacion}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Página: <span>2</span></p>
                   </div>
                </div>
              </div>
              <div class="subEncabezado">
                <p>Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia 
                 controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman. </p>
              </div>
              <div class="contenido">
                <h1 class="titulo-indice">INDICE</h1>
          
                <ul class="indice-lista">
                  <li>
                    <span>LIMITACIÓN DE RESPONSABILIDADES</span>
                    <span class="page-number">3</span>
                  </li>
                  <li>
                    <span>TABLA DE INFORMACIÓN</span>
                    <span class="page-number">4</span>
                  </li>
                  <!-- <li>
                    <span>RESUMEN DE LOS TRABAJOS REALIZADOS</span>
                    <span class="page-number">3</span>
                    
                    <ul class="sub-titulos">
                      <li>
                        <span>SOPORTE SUPERIOR</span>
                        <span class="page-number">3</span>
                      </li>
                      <li>
                        <span>ABSORBEDOR DE ENERGÍA</span>
                        <span class="page-number">3</span>
                      </li>
                      <li>
                        <span>GUARDA CABO CON TERMINAL PONCHADA</span>
                        <span class="page-number">3</span>
                      </li>
                      <li>
                        <span>CABLE DE ACERO</span>
                        <span class="page-number">3</span>
                      </li>
                    </ul>  
                  </li> -->
                </ul>
              </div>
            </div>
              <!-- Introduccion -->
            <div class="contenedor">
              <div class="encabezado">
                <div class="logo">
                   <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/Captura_de_pantalla_2023-06-02_163125_blog_45a4fb59448a3fec6ffb6708ee1983c5.webp" alt="" srcset="">
                </div>
                <div class="titulo">
                   <div class="columnas">
                     <p>SISTEMA DE GESTIÓN INTEGRAL</p>
                   </div>
                   <div class="columnas">
                     <p>${SERVICIO}</p>
                   </div>
                </div>
                <div class="informacion">
                   <div class="columnas-info">
                     <p>Código: <span>${CODIGO}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Vercion: <span>00</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Actualización: <span>${this.fecha_actualizacion}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Página: <span>3</span></p>
                   </div>
                </div>
              </div>
              <div class="subEncabezado">
                <p>Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia 
                 controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman. </p>
              </div>
             <div class="contenido">
              <h2 class="titulo-introduccion">LIMITACIÓN DE RESPONSABILIDADES.</h2>
              <p class="contenido-introduccion">Todos los datos, las imágenes, los informes, las recomendaciones y resto de información elaborada por 
                GRUPO SALVACON, son medio de información de profesionales del sector eólico, con capacidades 
                específicas y debidamente instruidos para interpretar esta información. Es responsabilidad del cliente, 
                asegurarse de que la persona que interpreta los datos de este informe está debidamente capacitada. <br> <br>
                La metodología empleada para la realización del trabajo de inspección es mediante técnicas muestreo en sitio. 
                Las desviaciones detectadas en este informe, así como las acciones recomendadas en consecuencia se 
                fundamentan en la experiencia y el saber de los técnicos de GRUPO SALVACON. <br> <br>
                Los trabajos inspección abarcan parte de acciones correctivas de mantenimiento que solamente el personal 
                calificado puede realizar, las cuales se constituyen en tareas de apriete, ajustes, limpieza y lubricación.  <br> <br> 
                El cambio de componentes dañados o con algún desperfecto no se incluyen en el alcance de este servicio. 
                GRUPO SALVACON no puede asumir la responsabilidad de la evolución de las condiciones de trabajo 
                derivadas de estos componentes en mal estado y de cualquier mala operación del equipo, ya que dependen de 
                las acciones implementadas por los contratistas, subcontratistas y del propio cliente. </p>
             </div>
            </div>
            <!-- Tabla de Checklis -->
            <div class="contenedor-checklist">
              <div class="encabezado">
                <div class="logo">
                   <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/Captura_de_pantalla_2023-06-02_163125_blog_45a4fb59448a3fec6ffb6708ee1983c5.webp" alt="" srcset="">
                </div>
                <div class="titulo">
                   <div class="columnas">
                     <p>SISTEMA DE GESTIÓN INTEGRAL</p>
                   </div>
                   <div class="columnas">
                     <p>${SERVICIO}</p>
                   </div>
                </div>
                <div class="informacion">
                   <div class="columnas-info">
                     <p>Código: <span>${CODIGO}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Vercion: <span>00</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Actualización: <span>${this.fecha_actualizacion}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Página: <span>4</span></p>
                   </div>
                </div>
              </div>
              <div class="subEncabezado">
                <p>Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia 
                 controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman. </p>
              </div>
             <div class="contenido">
                <table class="tabla-checklist">
                  <tr class="cabecera">
                      <th class="logo-tabla-checklist"><img class="" src="${LOGO}" alt=""></th>
                      <th colspan="3" class="titulo-checklist">TABLA DE INFORMACIÓN</th>
                  </tr>
                  <tr>
                      <td>Cliente:</td>
                      <td>${CLIENTE}</td>
                      <td>Empresa que realiza el servicio:</td>
                      <td>${CONTRATISTA}</td>
                  </tr>
                  <tr>
                      <td>Categoría del servicio:</td>
                      <td>${CATEGORIA}</td>
                      <td>Tipo de servicio:</td>
                      <td>${SERVICIO}</td>
                  </tr>
                  <tr>
                      <td>Descripción:</td>
                      <td></td>
                      <td>Fabricante/Metodo:</td>
                      <td>${FABRICANTE}</td>
                  </tr>
                  <tr>
                      <td>Modelo:</td>
                      <td>${NOMBRE}</td>
                      <td>Parque Eólico:</td>
                      <td>${PARQUE}</td>
                  </tr>
                  <tr>
                      <td>Identificación de aerogenerador:</td>
                      <td>${ID}</td>
                      <td>Modelo de Aerogenerador/Capacidad(MV)</td>
                      <td>${NOMBRE}</td>
                  </tr>
                  <tr>
                      <td>Técnico acreditado:</td>
                      <td>${ENCARGADO_NOMBRE}</td>
                      <td>Altura de la torre:</td>
                      <td></td>
                  </tr>
              </table>
            <table class="tabla-checklist-resumen">
                <tr>
                    <th colspan="5" class="titulo-checklist">RESUMEN DE TRABAJOS REALIZADOS</th>
                </tr>
                <tr>
                    <th colspan="5" class="titulo-checklist color-blue">${SERVICIO}</th>
                </tr>
                `;            
                var indiceCheck = 1;
                //Obtener las categorias
                let categorias = [];
                CHECKLIST_WTG.forEach(pregunta => {
                    if (!categorias.find(elem => elem == pregunta.CATEGORIA)) {
                        categorias.push(pregunta.CATEGORIA);
                    }
                });
                // Agrerar las preguntas a cada categoria y agregar un indice por pregunta
                let preguntasPorCategoria = [];
                categorias.forEach(categoria => {
                    let preguntas = [];
                    let indice = 0;
                    CHECKLIST_WTG.forEach(pregunta => {
                        if (pregunta.CATEGORIA == categoria) {
                            indice++;
                            pregunta.indice = indice;
                            preguntas.push(pregunta);
                        }
                    });
                    preguntasPorCategoria.push({
                        categoria: categoria,
                        preguntas: preguntas
    
                    });
                });
                // console.log(preguntasPorCategoria);
    
                preguntasPorCategoria.forEach(preguntas => {
                    //agregar categorias
                    reporte += `
                    <tr class="etiquetas-resumen">
                        <td colspan="2">${preguntas.categoria}</td>
                        <td>Estado</td>
                        <td>DEFECTOS O COMENTARIOS</td>
                        <td>Evidencia</td>
                    </tr>
                    `;
                    preguntas.preguntas.forEach(pregunta => {
                    const tipoVideos = ['mp4','3gp','mkv','avi','m4v', 'webm'];
                    let esVideo = false;
                    let evidencia = null;
                    let evidenciaEl;
                    let evidenciaUrl;
                    let i = 0;
                    while(evidencia = pregunta.EVIDENCIAS[i]){
                        const ext = pregunta.EVIDENCIAS[i].EVIDENCIA.split(".")[1];
                        evidenciaUrl = pregunta.EVIDENCIAS[i].EVIDENCIA;
                        if(ext && tipoVideos.find( elem => elem == ext.toLowerCase().trim() ) ) {
                            esVideo = true;
                            i++;
                        } else {
                            esVideo = false;
                            break;
                        }
                    }
    
                    if(esVideo) {
                        evidenciaEl = `<td  class="evidencia-checklits"><object data="./assets/media/svg/icons/Media/Movie-Lane2.svg" width="100" height="100"> </object></td>`;
                    } else if(evidencia) {
                        evidenciaEl = `<td class="img"><img class="evidencia-checklits" src="${global_reposerver}/public/${evidenciaUrl}"></td>`;
                    } else {
                        evidenciaEl = "<td></td>";
                    }
                    let pregunta_vnd = "";
                    if (pregunta.RESPUESTA == "No Ok") pregunta_vnd = "No OK";
                    else if (pregunta.RESPUESTA == "Ok") pregunta_vnd = "OK";
                    else pregunta_vnd = "";
                    // else if (pregunta.APROBADA_VND == null) pregunta_vnd = "N/A";
                    if (pregunta.COMENTARIOS == null) pregunta.COMENTARIOS = "";
            
                    reporte += /* html */`
                    <tr class="filas-resumen">
                        <td>${indiceCheck}</td>
                        <td>${pregunta.pregunta}</td>
                        <td>${pregunta_vnd}</td>
                        <td>${pregunta.COMENTARIOS}</td>
                        ${evidenciaEl}
                    </tr>
                    `;
                    indiceCheck=indiceCheck+1;
                    });
                    });
                    
                reporte += /* html */`</tr>
                </table>
                </div>
                </div>`;
    
    
    
                this.reporte_checklist_pdf=reporte;
                $("#modal-imprimir-checklist-pdf").modal("show");
        },
        print_comprobante_checklist_pdf: function () {
            $('#reporte_checklist_pdf').printThis({
                importCSS: true,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: "https://dev.clevertechnology.com.mx/dev/ramiro/clevercloud/sitio/publish/vindgroup.com.mx/assets/css/vindgroup_checklist.css", 
                printDelay: 1000, 
            });
        },
        // Fin de funciones para tabla de contenidos de aerogeneradores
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
            const URL = `${ global_apiserver }/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=${this.id_proyecto}&fecha=${fecha}`;
            const TOKEN = global_token;
            const { tecnicos } = await this.getTecnicos( URL ,TOKEN );
        
            // CALCULO DE HORAS TRABAJADAS
            const HORAS_TRABAJADAS = this.horasTotalesReporteSemanal( ACTIVIDADESCONTABLES );
        
            // CALCULO DE HORAS EFECTIVAS
            const { HORAS_EFECTIVAS , TIEMPO_EXTRA_RESIDUAL , ACTIVIDAD_QUIEBRE } = this.calculoHorasEfectivas( ACTIVIDADESCONTABLES );
        
            // CALCULO DE HORAS EXTRA
            const HORAS_EXTRA = this.calculoHorasExtra( ACTIVIDADESCONTABLES , ACTIVIDAD_QUIEBRE , TIEMPO_EXTRA_RESIDUAL );
            
            // CALCULO DE HORAS STAND BY 1
            const HORAS_STAND_BY_1 = this.horasTotalesReporteSemanal( ACTIVIDADESCONTABLES.filter( ( { HORA_STAND, MOTIVO } ) => HORA_STAND == true && MOTIVO == '1'));
        
            // CALCULO DE HORAS STAND BY 2
            const HORAS_STAND_BY_2 = this.horasTotalesReporteSemanal( ACTIVIDADESCONTABLES.filter( ( { HORA_STAND, MOTIVO } ) => HORA_STAND == true && MOTIVO == '2'));
            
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
        horasTotalesReporteSemanal( array ){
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
                TIEMPO_CONTABLE = ( ACTIVIDADES_ANTES_QUIEBRE.length  != 0 ) ? this.RestaDeHoras( "09:30" ,this.horasTotalesReporteSemanal( ACTIVIDADES_ANTES_QUIEBRE )) : "00:00";
            }

            // CALCULO DE HORAS EFECTIVAS, falta agregar el tiempo de la actividad de quiebre donde 9:30 hrs son el maximo
            const CALCULO_HORAS_EFECTIVAS_ANTES_ACTIVIDAD_QUIEBRE = this.horasTotalesReporteSemanal( ACTIVIDADES_ANTES_QUIEBRE.filter( (dia) => dia.HORA_STAND != true ) );
        
            // CALCULO DE HORAS EFECTIVAS
            const HORAS_EFECTIVAS =  this.SumatoriaHorasTrabajadas([ CALCULO_HORAS_EFECTIVAS_ANTES_ACTIVIDAD_QUIEBRE, TIEMPO_CONTABLE ]);

            // SOBRANTE DE TIEMPO EXTRA
            const ACTIVIDADES_CALCULO_JORNADA = ( ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length] ) ? [...ACTIVIDADES_ANTES_QUIEBRE, ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length] ] : [...ACTIVIDADES_ANTES_QUIEBRE ];
            // const ACTIVIDADES_CALCULO_JORNADA = [...ACTIVIDADES_ANTES_QUIEBRE, ACTIVIDADESCONTABLES[ACTIVIDADES_ANTES_QUIEBRE.length] ];
            const HORAS_TOTALES = this.horasTotalesReporteSemanal( ACTIVIDADES_CALCULO_JORNADA );
            const TIEMPO_EXTRA_RESIDUAL = this.RestaDeHoras( this.horasTotalesReporteSemanal( ACTIVIDADES_CALCULO_JORNADA ), "09:30");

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
            const TIEMPO_FALTANTE = this.horasTotalesReporteSemanal( ARRAY_TO_WORK.filter( ( dia ) => dia.HORA_STAND != true ) );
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
        async getTecnicos( url, token ){
            const headers = {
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
            const URL = `${ global_apiserver }/public/vindgroup/tecnicos/actividades_dia/?id_proyecto=${this.id_proyecto}&fecha=${fecha}`;
            const TOKEN = global_token;
            const { tecnicos } = await this.getTecnicos( URL ,TOKEN );
        
            // CALCULO DE HORAS TRABAJADAS
            const HORAS_TRABAJADAS = this.horasTotalesReporteSemanal( ACTIVIDADESCONTABLES );
        
            
            // CALCULO DE HORAS STAND BY 1
            const HORAS_STAND_BY_1 = this.horasTotalesReporteSemanal( ACTIVIDADESCONTABLES.filter( ( { HORA_STAND, MOTIVO } ) => HORA_STAND == true && MOTIVO == '1'));
            
            // CALCULO DE HORAS STAND BY 2
            const HORAS_STAND_BY_2 = this.horasTotalesReporteSemanal( ACTIVIDADESCONTABLES.filter( ( { HORA_STAND, MOTIVO } ) => HORA_STAND == true && MOTIVO == '2'));
            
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
        },
        // Final de funciones para la generacion del objeto de reporte semanal


        // Inicio funciones para calculo correcto en reporte diario
        RestaHorasNumerico( hora1 , hora2){
    
            const [ Hhora1 , Mhora1 ] = hora1.split(":");
            const [ Hhora2 , Mhora2] = hora2.split(":");
        
            return ( parseInt( Hhora1 ) * 60 + parseInt( Mhora1 ) ) - ( parseInt( Hhora2 ) * 60 + parseInt( Mhora2) ); 
        
        },
        TimeFormater( time ){
            if( time > 0 && time < 10 ) return `0${time}`;
            if( time <= 0 ) return `00`;
            return time;
        },
        TimeFormNumber( time ){
            const hora = Math.floor( time / 60 );
            const minutos = Math.floor( time % 60 );
        
            if( hora || minutos ){
                return this.TimeFormater( hora ) + ":" + this.TimeFormater( minutos );
            } else {
                return "";
            }
        },
        TimeFormTotalNumber( time ){
            const hora = Math.floor( time / 60 );
            const minutos = Math.floor( time % 60 );
        
            if( hora || minutos ){
                return this.TimeFormater( hora ) + ":" + this.TimeFormater( minutos );
            } else if( time === 0 ){
                return "00:00";
            }else {
                return "";
            }
        },
        RestaDeHorasString( hora1 , hora2 ){
        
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
        // Fin funciones para calculo correcto en reporte diario
        // Inicio de funciones para calcular horas globales de reportes semanales y reportes diarios
        async obtener_reporte_semanal_whith_params( fecha_inicial, fecha_final ){
            const ACTIVIDADES_CHECKLIST =  await axios.get(global_apiserver + "/public/vindgroup/actividades_semanales_by_date_range/?id=" + this.id_proyecto + "&fi=" + fecha_inicial + "&ff=" + fecha_final)
            .then( response => response.data.data ).catch( console.log );
            const SEMANA = this.obtenerFechasEnRango( fecha_inicial, fecha_final );
            return await this.reporteSemanal( SEMANA , ACTIVIDADES_CHECKLIST );
        }
        // Fin de funciones para calcular horas globales de reportes semanales y reportes diarios
}
});