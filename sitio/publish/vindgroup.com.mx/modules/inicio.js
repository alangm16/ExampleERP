axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        id_usuario: null,
        id_proyecto: null,
        id_cliente_encargado: "",
        encargado_o_cliente: "",
        semanas: [],
        proyecto: {},
        proyectos:[],
        ids:[],
        proyecto_id: [],
        proyectosf:[],
        avances:[],
        barraBuscador: "",
        infoUsuario: [],
        mostrarIntroProject: false,
        id_cliente:null,
        cotizaciones:[],
        comentario:[],
        tab:0,
        proyecto: [],
        reporte: "",
        nombre: "",
        codigo: "",
        op_cliente_selected: {selected: null},
        op_parque_selected: {selected: null},
        op_servicio_selected: {selected: null},
        op_status_selected: {selected: null},
        op_etapa_selected: {selected: null},
        acrom_parque: "",
        acrom_serv: "",
        inicio: "",
        fin: "",
        wtg: "",
        encargado: "",
        puesto: "",
        en_telefono: "",
        en_correo: "",
        servicio: {selected: null},
        total_inverso: 0.0,
        standBy1: 50,
        standBy2: 75,
        outJorandaL: 150,
        empresa: "",
        textCotizacion: "",
        textIntroduccion: "",
        textAbout: "",
        imagenFondo: '',
        nombreRedactor: "",
        puestoRedactor: "",
        infoCotizacionProyecto: {},
        logoEmpresa: "",
        secciones: [],
        costo: 0,
        secciones_editables: [],
        proyecto_cotizacion: [],
        comentarios_nuevos: [],
        intervalId: null,
        suma: 0,

        //REPORTE REPARACIONES DE PALAS
        proyectos_reparaciones: [],
        //Control de paginación
        cantidades_registros: [1,2,10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 10,
        cantidad_total_registros: 0,
    },
    
    async mounted() { 
        let th = this;
        await this.obtenerNombreUsuario();
        await this.obtener_id();
        await this.obtener_proyectos();
        this.get_reportes_reparaciones();
        this.filtrar_reportes_reparaciones();
        console.log("ids",this.ids);
        // this.ids.forEach((id)=>{
        //     console.log("obteniendo fechas");
        //     this.obtenerFechas(id);
        // });
        // this.obtenerFechas();
        this.introJS();
        this.obtenerCotizaciones();
        //console.log(correo);
        th.intervalId = setInterval(th.obtener_comentarios_nuevos, 5000);
        
    },
    watch: {
        proyectos: {
            handler(new_val, old_val){
                this.$forceUpdate();
            },
            deep: true
        }
    },
    methods: {
        enviarComentario: async function (ID) {
            // verificar que el comentario no este vacio con boostrap
            
            // con sweetalert
            if (this.comentario == "") {
                swal.fire({
                    title: "Error",
                    text: "El comentario no puede estar vacio",
                    icon: "error",
                    confirmButtonText: "Aceptar",
                    confirmButtonClass: "btn btn-sm btn-bold btn-brand",
                });
                return;

            }
            
            post_data={
                "ID_COTIZACION":ID,
                "COMENTARIO": this.comentario,
                "USUARIO":  this.infoUsuario.NOMBRE
            };
            console.log(post_data);
            await axios.post(global_apiserver + "/public/vindgroup/cotizacion/comentario/", post_data)
                .then(response => {
                    console.log(response);
                    if (response.data.response=="success") {
                        this.obtener_comentarios(ID);
                    }
                });
           
        },
        obtener_comentarios: async function (ID) {
           await axios.get(global_apiserver + "/public/vindgroup/obtener-comentarios-nuevos/?id="+ID)
                .then(response => {
                    this.comentarios_nuevos = response.data.data
                    //remplazar los comentarios viejos por los nuevos en el array de comentarios
                    this.cotizaciones.forEach((cotizacion, index) => {
                        if(cotizacion.ID == ID){
                            this.cotizaciones[index].COMENTARIOS = this.comentarios_nuevos;
                        }
                    });
                    this.comentario = "";
                });
            // colocar al final de la lista de comentarios
            this.scroll(ID);
        },
        obtener_comentarios_nuevos: async function () { 
            this.cotizaciones.forEach((cotizacion, index) => {
                axios.get(global_apiserver + "/public/vindgroup/obtener-comentarios-nuevos/?id="+cotizacion.ID)
                .then(response => {
                    this.comentarios_nuevos = response.data.data
                    //remplazar los comentarios viejos por los nuevos en el array de comentarios
                    this.cotizaciones.forEach((cotizacion, index) => {
                        if(cotizacion.ID == this.comentarios_nuevos[0].ID_COTIZACION){
                            // verificar si hay comentarios nuevos
                            if(this.cotizaciones[index].COMENTARIOS.length != this.comentarios_nuevos.length){
                                this.cotizaciones[index].COMENTARIOS = this.comentarios_nuevos;
                                this.scroll(cotizacion.ID);
                            }
                        }
                    });
                });
            });
        },
        scroll: function (id_cotizacion) {
            setTimeout(function () {
                var element = document.getElementById(id_cotizacion);
                element.scrollTop = element.scrollHeight;
            }, 1);
        },
        sumar: function () {
            let th = this;
            let suma = 0, TABLA_CENTRAL = [];
            //OBTENER EL COSTO TOTAL
            
            th.secciones_editables.forEach(function (seccion) {
                seccion.SECCIONES.forEach(function (subseccion) {
                    if (subseccion.TIPO == 'TABLA_EN') {
                        if (subseccion.VALUE == "COSTO TOTAL") {
                            subseccion.TABLAS.TABLA_FI.forEach(function (fila) {
                                if (fila.ACTIVO == 1) {
                                    if (fila.VALUE != "") {
                                    // convertir del tolocalestring a float
                                    
                                        let valor = fila.VALUE;
                                        if (th.proyecto_cotizacion.CURRENCY == 'USD') {
                                            valor = valor.replace('$', '');
                                            valor = valor.replace(',', '');
                                            valor = parseFloat(valor);
                                        } else if (th.proyecto_cotizacion.CURRENCY == 'MXN') {
                                            valor = valor.replace('$', '');
                                            valor = valor.replace(',', '');
                                            valor = parseFloat(valor);
                                        } else if (th.proyecto_cotizacion.CURRENCY == 'EUR') {
                                            valor = valor.replace('€', '');
                                            valor = valor.replace(',', '');
                                            valor = parseFloat(valor);
                                        }
                                        suma += valor;
                                }
                                }
                            });

                        }
                    }
                });
            });
            // Convertir a dos decimales
            // Convertir de float a tolocalestring dependiendo de la moneda
            if (this.proyecto_cotizacion.CURRENCY == 'USD') {
                suma = suma.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
            } else if (this.proyecto_cotizacion.CURRENCY == 'MXN') {

                suma = suma.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
            } else if (this.proyecto_cotizacion.CURRENCY == 'EUR') {
                suma = suma.toFixed(2) + '€';
            }
            this.suma = suma;
        },
       obtener_proyectos: async function() {
        let th = this;
           await axios.get(global_apiserver + "/public/vindgroup/proyectos/?correo="+correo)
            .then( response => {                
            let { data: proyectos = [] } = response.data;
            proyectos.forEach(function(proyecto, index, array){
                if (proyecto.STATUS=='Finalizado') {                    
                    th.proyectosf.push(proyecto);
                } else {
                    th.proyectos.push(proyecto);
                }
            });
            this.ids = proyectos.map(function(proy){
                return proy.ID;
            });
            console.log(proyectos);
            console.log("ids",this.ids);
            this.ids.forEach((id)=>{
                console.log("obteniendo fechas");
                this.obtenerFechas(id);
            });
            }).catch(function(error){
              console.log(error);
            });
        },
// ======== Pruebas Alberto Inicio ====================
        obtener_id: function() {
            axios.get( global_apiserver + '/public/vindgroup/get_id_cliente_or_encargado/?correo='+correo) 
                .then(response => {
                    //console.log(response);
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let id_respuesta = response.data.data;
                    this.id_respuesta = id_respuesta;
                    this.id_cliente_encargado = response.data.ID;
                    this.encargado_o_cliente = response.data.ENCARGADO;    
                    //console.log(this.id_cliente_encargado);            
                    //console.log(this.encargado_o_cliente);    
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        obtenerFechas: async function(id){
                                
                axios.get(global_apiserver + "/public/vindgroup/get/dias/firma/proyectos/?id_proy=" + id).
                then(response => {
                let arr = response.data.data;
                //console.log("response",response);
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
                    this.obtenerSemana(id); 
                    this.horasDiarias();           
                }else{
                    this.dias = {FECHA: "No hay datos"};
                    this.semanas = {FECHA: "No hay datos"};
                }
                }).catch(error => {
                console.log(error);
                });


        },
        obtenerSemana: async function(id){
            //Calcular a la semana que pertenece un día
            //console.log("entre", id);
            let semanasvisto = true;
            let semanasproyecto = [];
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
                    dateS = new Date(fStart);
                    dateS.setHours(0, 0, 0, 0);
                    dateS.setDate(dateS.getDate() + 1);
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
            semanasproyecto = weeksSemana;
            var sems = semanasproyecto.map(function(semanita){
                return semanita.FECHA_INICIO;
            });
            //console.log("semanitas",sems);
            //console.log("HOLALABERTO");
            //console.log(semanasproyecto);
            let fechasBD;
            if (this.encargado_o_cliente = true){
                fechasBD = await axios.get( global_apiserver + "/public/vindgroup/reportes_semanales_vistos_encargado/?id=" + this.id_cliente_encargado + "&id_proyecto=" + id);
                fechasBD=fechasBD.data;
            }
            else{
                fechasBD = await axios.get( global_apiserver + "/public/vindgroup/reportes_semanales_vistos_cliente/?id=" + this.id_cliente_encargado + "&id_proyecto=" + id);
                fechasBD=fechasBD.data;
            }
            //console.log("FECHAS SEMANAS",semanasproyecto,"FECHAS BD", fechasBD);
            semanasproyecto.forEach((semana,indice)=>{
                let prueba_fecha=fechasBD.find(fecha=>fecha.FECHA==semana.FECHA_INICIO);
                if(prueba_fecha){
                                    
                }
                else{
                    semanasvisto=false;
                }                
            }); 
            let indice = this.proyectos.findIndex(proyecto=>proyecto.ID==id);
            //console.log("indice",indice,semanasvisto);
                if (indice>=0){
                    this.proyectos[indice].visto = semanasvisto;
                    this.$forceUpdate();
                }
                
            // this.proyectos.forEach((proy,index)=>{
            //     proy = this.proyectos[index].visto = true;
            //     if(this.semanasvisto = false){
            //         this.proyectos[index].visto = false;
            //     }
            // });
       
    
            },
        horasDiarias: async function(){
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
                //console.log(totalht);
                // console.log(totalh1);
                // console.log(totalh2);    
                // console.log(totalhorast); 
                horas_totales_diarias[i] = {FECHA:this.dias[i].FECHA,TOTAL_TRABAJADAS: totalht, TOTAL_STAND_BY_1: totalh1, TOTAL_STAND_BY_2: totalh2, TOTAL_DE_HORAS: totalhorast};
            }
                this.horast_dias = horas_totales_diarias;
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

    //=========== Pruebas Alberto Fin =================
        buscarProyectos: function() {
            this.proyectos = [];
            if(this.tab==0){
                axios.get(global_apiserver + "/public/vindgroup/proyectos/?correo="+correo+"&buscador="+this.barraBuscador)
                .then( response => {
                let { data: proyectos = [] } = response.data;
                this.proyectos = proyectos;
                }).catch(function(error){
                  console.log(error);
                });
            }else if(this.tab==1){
                axios.get(global_apiserver + "/public/vindgroup/informacion/proyecto_cotizacion_by_cliente/?correo="+correo+"&buscador="+this.barraBuscador)
                .then(response => {
                   // let{data:cotizaciones=[]}=
                   let { data: cotizaciones = [] } = response.data;
                   this.cotizaciones=cotizaciones;
                   console.log(this.cotizaciones);
                    //this.infoUsuario = response.data.data[0];
                }).catch(error => {
                    console.log(error);
                });
            }
  
        },
        obtenerNombreUsuario: function(){
            axios.get(global_apiserver + "/public/vindgroup/get_nombre/usuario/sitio_bienvenida/?email="+correo)
            .then(response => {
                this.infoUsuario = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
        },
        obtenerCotizaciones: function(){
            axios.get(global_apiserver + "/public/vindgroup/informacion/proyecto_cotizacion_by_cliente/?correo="+correo)
            .then(response => {
               // let{data:cotizaciones=[]}=
               let { data: cotizaciones = [] } = response.data;
               this.cotizaciones=cotizaciones;
               console.log(this.cotizaciones);
                //this.infoUsuario = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
        },
        introJS: function(){
            window.addEventListener('load', function () {
                introJs().setOptions({
                    steps: [{
                        element: document.querySelector('#msjBienvenido'),
                        title: '¡Bienvenido!',
                        intro: 'Vamos a dar un recorrido por el sitio'
                    },
                    {
                        element: document.querySelector('#buscador'),
                        intro: 'Puedes buscar proyectos con el buscador'
                    },
                    {
                        element: document.querySelector('.panel-default'),
                        intro: 'Da clic para desplegar la información de un proyecto'
                    },
                    {
                        element: document.querySelector('.header-button'),
                        intro: 'Al darle clic puedes ir a configurar tu perfil y cerrar sesión'
                    }],
                    'dontShowAgain': 'true'
                  }).start();
            });
        },
        
        rechazarCotizacion:function(ID){
            axios.put(global_apiserver+"/public/vindgroup/cotizacion/update_status/?id="+ID+"&status=Rechazada").then(response=>{
                console.log(response);
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Cotizacion Rechaza",
                    icon: "success",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    if (result.isConfirmed) {
                        location.reload();
                    }else{
                        location.reload();
                    }
                });
            }).catch(error=>{
                response(error);
                Swal.fire({
                    title: "¡Oh no...!",
                    text: "Encontramos un error en su solicitud",
                    icon: "error",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    if (result.isConfirmed) {
                        location.reload();
                    }else{
                        location.reload();
                    }
                });
            });
        },
        aprobarCotizacion:function(ID){
            axios.put(global_apiserver+"/public/vindgroup/cotizacion/update_status/?id="+ID+"&status=Aprobada").then(response=>{
                console.log(response);
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Cotizacion aprobada",
                    icon: "success",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    if (result.isConfirmed) {
                        location.reload();
                    }else{
                        location.reload();
                    }
                });
            }).catch(error=>{
                response(error);
                Swal.fire({
                    title: "¡Oh no...!",
                    text: "Encontramos un error en su solicitud",
                    icon: "error",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    if (result.isConfirmed) {
                        location.reload();
                    }else{
                        location.reload();
                    }
                });
            });
        },
        eleccionBusqueda:function(eleccion){
           this.tab=eleccion;
        },
        introJSProyecto: async function (ID) {
            this.scroll(ID);
            if(!this.mostrarIntroProject){
                setTimeout(function(){
                    introJs().setOptions({
                        steps: [{
                          element: document.querySelector('.entry-title'),
                          intro: 'Al darle clic puedes entrar a ver un proyecto',
                        },
                        {
                            element: document.querySelector('.chart'),
                            intro: 'Puedes ver el porcentaje de avance de cada proyecto'
                        }],
                        'dontShowAgain': 'true'
                    }).start();
                }, 1500);
                this.mostrarIntroProject = true;
            }
            console.log(this.mostrarIntroProject);
        },        
        modal_cotizacion_reporte: async function (id_cotizacion) {     
            let secciones_editables = await axios.get(`${global_apiserver}/public/vindgroup/secciones_editables/?id_cotizacion=${id_cotizacion}`)
        this.secciones_editables = secciones_editables.data.data;
            let proyecto_cotizacion = await axios.get(`${global_apiserver}/public/vindgroup/proyecto-cotizador-reporte/?id=${id_cotizacion}`);
            this.proyecto_cotizacion = proyecto_cotizacion.data.data;
            console.log(this.proyecto_cotizacion);
            this.sumar();
       let th = this;
            this.reporte = "";
            moment.locale("es-MX")
            this.fecha = moment().format("DD/MM/YYYY");
            let empresa = this.proyecto_cotizacion.EMPRESA;
            
            let color = "";
            let subcolor = "";
            let logo = "";
            if (empresa == "Salvacon") {
                color = "#c91517";
                subcolor = "#000066";
                // Agregar color a la varible del css --tipo-color 
                document.documentElement.style.setProperty('--tipo-color', color);
                // Agregar logo a la varible del css --tipo-color-2
                document.documentElement.style.setProperty('--tipo-subcolor', subcolor);
                logo = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/logosalvacon_blog_eba1348c539154c89ceff6dda71cc986.webp";

            } else if (empresa == "Vindgroup") {
                color = "#ffcc33";
                subcolor = "#000000";
                // Agregar color a la varible del css --tipo-color
                document.documentElement.style.setProperty('--tipo-color', color);
                document.documentElement.style.setProperty('--tipo-subcolor', subcolor);
                // Logo
                logo = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/VINDGROUP_blog_e19fd051ddf59690f56532c59cd1f898.webp";
                // logo = "https://dev.clevertechnology.com.mx/dev/joselu/clevercloud/sitio/publish/vindgroup.com.mx/assets/images/logo.png";
            } else if (empresa == "Zona Epi") {
                color = "#f7ac00";
                subcolor = "#000000";
                // Agregar color a la varible del css --tipo-color
                document.documentElement.style.setProperty('--tipo-color', color);
                document.documentElement.style.setProperty('--tipo-subcolor', subcolor);
                // Logo
                logo = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/logozonaepi_blog_3904832580acce5cbfe12131086d3691.webp";
            } else if (empresa == "Visus") {
                color = "#2a4c6f";
                subcolor = "#000000";
                // Agregar color a la varible del css --tipo-color
                document.documentElement.style.setProperty('--tipo-color', color);
                document.documentElement.style.setProperty('--tipo-subcolor', subcolor);
                // Logo
                logo = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/logovisus_blog_09074a3540806cf3d21dec253de1f371.webp";
            }
            let reporte = `
            <style>
             /* Estilos css*/
                @import url('./assets/css/vindgroup_cotizacion.css');
            </style>
            <div class="reporte">
            `;
            th.secciones_editables.forEach((seccion, index) => {
                if (seccion.GRUPO == 'PAG 1') {
                    let titulo, subtitulo, cita_para, cargo_para, cita_de, cargo_de, imagen_fodo, codigo, fecha;
                    subtitulo = this.proyecto_cotizacion.SERVICIO + " - " + this.proyecto_cotizacion.PARQUE;
                    codigo = this.proyecto_cotizacion.CODIGO;
                    cita_para = this.proyecto_cotizacion.SOLICITANTE_NOMBRE + " " + this.proyecto_cotizacion.SOLICITANTE_APELLIDOS;
                    cargo_para = this.proyecto_cotizacion.SOLICITANTE_PUESTO.toUpperCase();
                    cita_de = this.proyecto_cotizacion.NOMBRE_REDACTOR;
                    cargo_de = this.proyecto_cotizacion.PUESTO_REDACTOR.toUpperCase();
                    titulo = this.proyecto_cotizacion.NOMBRE;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'IMAGEN') {
                            imagen_fodo = seccion.VALUE;
                        }
                    });

                    reporte += `
            <!-- Propuesta comercial -->
    <div class="contenedor page" id="${seccion.GRUPO}">
        <div class="figura-paralel__fondo">
            <img src="${global_public_repo}/${imagen_fodo}" alt="">
        </div>
        <div class="figura-paralel__fondo2"></div>
        <div class="figura-paralel__fondo3"></div>
        <div class="figura-paralel__fondo4"></div>
        <div class="figura-paralel__fondo5"></div>
        <div class="figura-paralel__fondo6"></div>
        <div class="propu__logo">
            <img src="${logo}" alt="">
        </div>
        <div class="propu__title">
            <h1>${titulo}</h1>
        </div>
        <div class="propu__subtitle">
            <h2>${subtitulo}</h2>
            <div class="propu_sub">
                <div class="propu_icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                    </svg>
                </div>
                <div class="propu-group-p_1">
                    <p class="propu-group__title">PREPARADA PARA: ${cita_para}</p>
                    <p class="propu-group__parrafo">${cargo_para}</p>
                </div>
            </div>
            <div class="propu_sub">
                <div class="propu_icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                    </svg>
                </div>
                <div class="propu-group-p_1">
                    <p class="propu-group__title">PREPARADA POR: ${cita_de}</p>
                    <p class="propu-group__parrafo">${cargo_de}</p>
                </div>
            </div>
            <div class="propu_sub">
                <div class="propu_icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard-fill" viewBox="0 0 16 16">
                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm9 1.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 0-1h-4a.5.5 0 0 0-.5.5ZM9 8a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 0-1h-4A.5.5 0 0 0 9 8Zm1 2.5a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 0-1h-3a.5.5 0 0 0-.5.5Zm-1 2C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 0 2 13h6.96c.026-.163.04-.33.04-.5ZM7 6a2 2 0 1 0-4 0 2 2 0 0 0 4 0Z"/>
                    </svg>
                </div>
                <div class="propu-group-p_1">
                    <p class="propu-group__title">ID:</p>
                    <p class="propu-group__parrafo">${codigo}</p>
                </div>
            </div>
            <div class="propu_sub">
                <div class="propu_icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-event" viewBox="0 0 16 16">
                        <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1z"/>
                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                    </svg>
                </div>
                <div class="propu-group-p_1">
                    <p class="propu-group__title">FECHA</p>
                    <p class="propu-group__parrafo">${this.fecha}</p>
                    
                </div>
            </div>
        </div>
        <div class="pagina"></div>      
    </div>
    `;
                } else if (seccion.GRUPO == 'PAG 2') {
                    let titulo, lista;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            if (seccion.KEY == 'titulo-principal') {
                                titulo = seccion.VALUE;
                            }
                        }
                    });
                    
                    reporte += `
    <!-- Indice -->
    <div class="contenedor page id="${seccion.GRUPO}">
        <div class="indice__encabezado"></div>
        <div class="indice__cuerpo">
            <div class="indice__contenido">
                <div class="indice__title">
                    <h1>${titulo}</h1>
                </div>
                <div class="tabla-de-contenido">
                    <ul>
                    `;
                    th.secciones_editables.forEach((seccion, index) => {
                        if (seccion.GRUPO != 'PAG 1' && seccion.GRUPO != 'PAG 2') {
                            seccion.SECCIONES.forEach((seccion, index) => {
                                if (seccion.TIPO == 'TITULO') {
                                    if (seccion.KEY == 'titulo-principal') {
                                        reporte += `
                        <li><a href="#${seccion.GRUPO}">${seccion.VALUE}</a><span>${seccion.GRUPO}</span></li>
                        `;
                                    }
                                }
                            });
                        }
                    });
                    reporte += `
                    </ul>
                </div>
                <div class="indice__figura"></div>
            </div>
        </div>
        <div class="indice__pie"></div>
        <div class="pagina"></div>
    </div>
    `;
                }
                else if (seccion.GRUPO == 'PAG 3') {
                    let titulo, contenido, imagen_fondo;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            if (seccion.KEY == 'titulo-principal') {
                                titulo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'parrafo-contenido') {
                                // realizar salto de linea
                                contenido = seccion.VALUE;
                                contenido = contenido.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenido = contenido.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                                //Cada vez que se encuente la palabra VINGROUP se le aplicara un estilo
                                contenido = contenido.replace(/VINGROUP/g, '<span class="vingroup">VINGROUP</span>');
                                //Cada vez que se encuente la palabra VISUS se le aplicara un estilo
                                contenido = contenido.replace(/VISUS/g, '<span class="visus">VISUS</span>');
                                //Cada vez que se encuente la palabra ZONA EPI se le aplicara un estilo
                                contenido = contenido.replace(/ZONA EPI/g, '<span class="zona-epi">ZONA EPI</span>');
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                            imagen_fondo = seccion.VALUE;
                        }
                    });
                    reporte += `
    <!-- DECLARACIÓN DE CONFIDENCIALIDAD -->
    <div id="seccion-1" class="contenedor page id="${seccion.GRUPO}">
        <div class="confi__contenido">
            <div class="confi__colum-1">
                <div class="confi__title">
                    <p>${titulo}</p>
                </div>
                <div class="confi__contenido__body">
                    <p>${contenido}</p>
                </div>
            </div>
            <div class="confi__colum-2">
                <img src="${global_public_repo}/${imagen_fondo}" alt="">
            </div>
        </div>
    </div>
    `;
                }
                else if (seccion.GRUPO == 'PAG 4') {
                    let titulo, contenid_izq, contenid_der, imagen_superior, imagen_inferior;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            if (seccion.KEY == 'titulo-principal') {
                                titulo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'parrafo-izquierdo') {
                                // realizar salto de linea
                                contenid_izq = seccion.VALUE;
                                contenid_izq = contenid_izq.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenid_izq = contenid_izq.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == 'parrafo-derecho') {
                                // realizar salto de linea
                                contenid_der = seccion.VALUE;
                                contenid_der = contenid_der.replace(/\n/g, '<br>');
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                            if (seccion.KEY == 'imagen-superior') {
                                imagen_superior = seccion.VALUE;
                            }
                            if (seccion.KEY == 'imagen-inferior') {
                                imagen_inferior = seccion.VALUE;
                            }
                        }
                    });
                    reporte += `
    <!-- NUESTRA EMPRESA -->
    <div class="contenedor page">
        <div class="empresa_contenedor">
            <div class="empresa__comulna1">
                <img src="${global_public_repo}/${imagen_superior}" alt="">
            </div>
            <div class="empresa__figura1">
                <h1>${titulo}</h1>
            </div>
            <div class="empresa__figura2"></div>
            <div class="empresa__comulna2">
                <div class="empresa__contenido">
                    <div class="empresa__figura3"></div>
                    <div class="empresa__card1">
                        <p>${contenid_izq}</p>
                    </div>
                    <div class="empresa__card2">
                        <p>${contenid_der}</p>
                    </div>
                    <div class="empresa__img">
                        <img src="${global_public_repo}/${imagen_inferior}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    `;
                }
                else if (seccion.GRUPO == 'PAG 5') {
                    let titulo, subtitulo_1, subtitulo_2, subtitulo_3, contenido_1, contenido_2, contenido_3, imagen_1, imagen_2, imagen_3;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            if (seccion.KEY == 'titulo-principal') {
                                titulo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'SUBTITULO') {
                            if (seccion.KEY == 'subtitulo-1') {
                                subtitulo_1 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'subtitulo-2') {
                                subtitulo_2 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'subtitulo-3') {
                                subtitulo_3 = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'texto-1') {
                                // realizar salto de linea
                                contenido_1 = seccion.VALUE;
                                contenido_1 = contenido_1.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenido_1 = contenido_1.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == 'texto-2') {
                                // realizar salto de linea
                                contenido_2 = seccion.VALUE;
                                contenido_2 = contenido_2.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenido_2 = contenido_2.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == 'texto-3') {
                                contenido_3 = seccion.VALUE;
                                contenido_3 = contenido_3.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenido_3 = contenido_3.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                            if (seccion.KEY == 'imagen-1') {
                                imagen_1 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'imagen-2') {
                                imagen_2 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'imagen-3') {
                                imagen_3 = seccion.VALUE;
                            }
                        }
                    });
            
                    reporte += `
    <!-- OBJETIVO, MISIÓN Y VISIÓN -->
    <div class="contenedor page">
        <div class="figura_title">
            <div class="figura1_title">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2"></div>
        </div>
        <div class="objetivo__contenido">
            <div class="objetivo_body">
                <div class="column">
                    <img src="${global_public_repo}/${imagen_1}" alt="Imagen 1">
                </div>
                <div class="column">
                    <h2>${subtitulo_1}</h2>
                    <p>${contenido_1}</p>
                </div>
                <div class="column">
                    <img src="${global_public_repo}/${imagen_2}" alt="Imagen 2">
                </div>
                <div class="column">
                    <h2>${subtitulo_2}</h2>
                    <p>${contenido_2}</p>
                </div>
                <div class="column">
                    <img src="${global_public_repo}/${imagen_3}" alt="Imagen 3">
                </div>
                <div class="column">
                    <h2>${subtitulo_3}</h2>
                    <p>${contenido_3}</p>
                </div>
            </div>
        </div>
        <div class="objetivo__pie"></div>
    </div>
            `;
                }
                if (seccion.GRUPO == 'PAG 6') {
                    let titulo = "", parrafo = "", tabla_s_iz = "", tabla_i_iz = "", tabla_s_de = "", tabla_i_de = "";
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'parrafo-superior') {
                                parrafo = seccion.VALUE;
                                parrafo = parrafo.replace(/\n/g, '<br>');
                                parrafo = parrafo.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == 'TABLA_EN') {
                            // TABLA SUPERIOR IZQUIERDA
                            if (seccion.KEY == 'tabla-s-iz-encabezado') {
                                tabla_s_iz = `
                                <div class="tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>${seccion.VALUE}</th>
                                </tr>
                            </thead>
                            <tbody>
                            `;
                                seccion.TABLAS.TABLA_FI.forEach((fila, index) => {
                                    tabla_s_iz += `
                                    <tr>
                                        <td>${fila.VALUE}</td>
                                    </tr>
                                `;
                                });
                                tabla_s_iz += `
                            </tbody>
                        </table>
                    </div>
                                `;
                            }
                            // tabla inferior izquierda
                            if (seccion.KEY == 'tabla-i-iz-encabezado') {
                                tabla_i_iz = `
                                <div class="tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>${seccion.VALUE}</th>
                                </tr>
                            </thead>
                            <tbody>
                               `;
                                seccion.TABLAS.TABLA_FI.forEach((fila, index) => {
                                    tabla_i_iz += `
                                    <tr>
                                        <td>${fila.VALUE}</td>
                                    </tr>
                                `;
                                });
                                tabla_i_iz += `
                            </tbody>
                        </table>
                    </div>
                </div>
                `;
                                
                            }
                            // tabla superior derecha
                            if (seccion.KEY == 'tabla-s-de-encabezado') {
                                tabla_s_de = `
                                <div class="tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>${seccion.VALUE}</th>
                                </tr>
                            </thead>
                            <tbody>
                            `;
                                seccion.TABLAS.TABLA_FI.forEach((fila, index) => {
                                    tabla_s_de += `
                                <tr>
                                    <td>${fila.VALUE}</td>
                                </tr>
                            `;
                                });
                                tabla_s_de += `
                            </tbody>
                        </table>
                    </div>
                                `;
                            }
                            // tabla inferior derecha
                            if (seccion.KEY == 'tabla-i-de-encabezado') {
                                tabla_i_de = `
                                <div class="tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>${seccion.VALUE}</th>
                                </tr>
                            </thead>
                            <tbody>
                            `;
                                seccion.TABLAS.TABLA_FI.forEach((fila, index) => {
                                    tabla_i_de += `
                                <tr>
                                    <td>${fila.VALUE}</td>
                                </tr>
                            `;
                                });
                                tabla_i_de += `
                                
                            </tbody>
                        </table>
                    </div>
                                `;
                            }
                        }
                    });
                        
                    reporte += `     
    <!-- IDENTIFICACIÓN DE LA NECESIDAD -->
    <div class="contenedor page">
        <div class="figura_title1">
            <div class="figura1_title1">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2_1"></div>
        </div>
        <div class="necesida__contenido">
            <p>${parrafo}</p>
            <div class="tablas">
                <div class="necesidad-tabla__colum">
                    ${tabla_s_iz}
                    ${tabla_i_iz}
                <div class="necesidad-tabla__colum">
                    ${tabla_s_de}
                    ${tabla_i_de}
                </div>
            </div>


        </div>
    </div>
                `;
                }
                if (seccion.GRUPO == 'PAG 7') {
                    let titulo, fecha_propuesta, fecha_adjudicacion, fecha_inicio, revision_inicial, fecha_fin, precio_aerogenerador, hora_tecnico, precio_hora, moneda, WTGS;
                    fecha_inicio = this.proyecto_cotizacion.FECHA_INICIO;
                    fecha_fin = this.proyecto_cotizacion.FECHA_FIN;
                    moneda = this.proyecto_cotizacion.CURRENCY;
                    fecha_propuesta = this.fecha;
                    // cambiar formato de fecha
                    fecha_inicio = fecha_inicio.split('-');
                    fecha_inicio = fecha_inicio[2] + '/' + fecha_inicio[1] + '/' + fecha_inicio[0];
                    fecha_fin = fecha_fin.split('-');
                    fecha_fin = fecha_fin[2] + '/' + fecha_fin[1] + '/' + fecha_fin[0];

                    if (moneda == 'USD') {
                        moneda = moneda + '(Dólares Americanos)';
                    } else if(moneda == 'MXN') {
                        moneda = moneda + '(Pesos Mexicanos)';
                    }
                    if (this.proyecto_cotizacion.WTGS == "WTGS") {
                        WTGS = "(no aplica)";
                    } else {
                        WTGS = "";
                    }

                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'DATE') {
                            if (seccion.KEY == 'fecha-propuestas') {
                                fecha_propuesta = seccion.VALUE;
                                fecha_propuesta = fecha_propuesta.split('-');
                                fecha_propuesta = fecha_propuesta[2] + '/' + fecha_propuesta[1] + '/' + fecha_propuesta[0];
                            }
                            if (seccion.KEY == 'fecha-adjudicación') {
                                fecha_adjudicacion = seccion.VALUE;
                                fecha_adjudicacion = fecha_adjudicacion.split('-');
                                fecha_adjudicacion = fecha_adjudicacion[2] + '/' + fecha_adjudicacion[1] + '/' + fecha_adjudicacion[0];
                            }
                            
                            if (seccion.KEY == 'revisión-inicial') {
                                revision_inicial = seccion.VALUE;
                                revision_inicial = revision_inicial.split('-');
                                revision_inicial = revision_inicial[2] + '/' + revision_inicial[1] + '/' + revision_inicial[0];
                            }
                            
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'Precio-aerogenerador') {
                                precio_aerogenerador = parseFloat (seccion.VALUE);
                                // CONVERTIR A MONEDA LOCAL MXN
                                if (moneda == 'USD(Dólares Americanos)') {
                                    precio_aerogenerador = precio_aerogenerador.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
                                } else {
                                    precio_aerogenerador = precio_aerogenerador.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                                }
                            }
                            if (seccion.KEY == 'hora-técnico') {
                                hora_tecnico = parseFloat(seccion.VALUE);
                                // CONVERTIR A MONEDA LOCAL MXN
                                if (moneda == 'USD(Dólares Americanos)') {
                                    hora_tecnico = hora_tecnico.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
                                } else {
                                    hora_tecnico = hora_tecnico.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                                }
                            }
                            if (seccion.KEY == 'precio-hora') {
                                precio_hora = parseFloat(seccion.VALUE);
                                // CONVERTIR A MONEDA LOCAL MXN
                                if (moneda == 'USD(Dólares Americanos)') {
                                    precio_hora = precio_hora.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
                                } else {
                                    precio_hora = precio_hora.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                                }
                            }
                        }
                    });

                reporte += `
    <!-- ALCANCE DEL PROYECTO -->
    <div class="contenedor page">
        <div class="figura_title2">
            <div class="figura1_title2">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2_2"></div>
        </div>
        <div class="alcance-contenido">
            <div class="alcance-columna_1">
                <div class="alcance-fila_1 alcance_logos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50%" height="50%" class="bi bi-clipboard-check logo-color" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                    <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
                    <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
                    </svg>
                </div>
                <div class="alcance-fila_2 alcance_logos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50%" height="50%" class="bi bi-stopwatch logo-color" viewBox="0 0 16 16">
                        <path d="M8.5 5.6a.5.5 0 1 0-1 0v2.9h-3a.5.5 0 0 0 0 1H8a.5.5 0 0 0 .5-.5V5.6z"/>
                        <path d="M6.5 1A.5.5 0 0 1 7 .5h2a.5.5 0 0 1 0 1v.57c1.36.196 2.594.78 3.584 1.64a.715.715 0 0 1 .012-.013l.354-.354-.354-.353a.5.5 0 0 1 .707-.708l1.414 1.415a.5.5 0 1 1-.707.707l-.353-.354-.354.354a.512.512 0 0 1-.013.012A7 7 0 1 1 7 2.071V1.5a.5.5 0 0 1-.5-.5zM8 3a6 6 0 1 0 .001 12A6 6 0 0 0 8 3z"/>
                    </svg>
                </div>
                <div class="alcance-fila_3 alcance_logos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50%" height="50%" class="bi bi-calculator logo-color" viewBox="0 0 16 16">
                    <path d="M12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h8zM4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4z"/>
                    <path d="M4 2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5v-2zm0 4a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm3-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm3-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-4z"/>
                    </svg>
                </div>
            </div>
            <div class="alcance-columna_2">
                <div class="alcance-fila_1">
                    
                        <h1 class="alcance__title">Propuesta comercial</h1>
                        <ul class="alcance__lista">
                            <li>Costo por aerogenerador</li>
                            <li>Precio Hora Hombre Técnico Vertical Stand By ${WTGS}</li>
                            <li>Precio Hora Hombre Técnico Vertical  ${WTGS}</li>
                            <li>Moneda de la cotización ${moneda}</li>
                            <li>Términos y Condiciones comerciales del servicio</li>
                            <li>Plazos de ejecución</li>
                        </ul>
                    
                </div>
                <div class="alcance-fila_2">
                    <h1 class="alcance__title">Requerimientos Cronológicos</h1>
                    <div class="alcance-tabla__columna">
                        <div class="form-group">
                            <div class="form-group-label">
                            <label for="exampleFormControlInput1">Presentación de propuestas:</label>
                            </div>
                            <div class="form-group-p">
                                <p>${fecha_propuesta}</p>
                            </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group-label">
                                <label for="exampleFormControlInput1">Comienzo del Proyecto:</label>
                            </div>
                            <div class="form-group-p">
                                <p>${fecha_inicio}</p>
                            </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group-label">
                                <label for="exampleFormControlInput1">Finalización del Proyecto:</label>
                            </div>
                            <div class="form-group-p">
                                <p>${fecha_fin}</p>
                            </div>
                            </div>
                        </div>
                        <div class="alcance-tabla__columna">
                            <div class="form-group">
                                <div class="form-group-label">
                                <label for="exampleFormControlInput1">Fecha de Adjudicación:</label>
                            </div>
                            <div class="form-group-p">
                                <p>${fecha_adjudicacion}</p>
                            </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group-label">
                                <label for="exampleFormControlInput1">Revisión inicial con el cliente</label>
                            </div>
                            <div class="form-group-p">
                                <p>${revision_inicial }</p>
                            </div>
                            </div>
                        </div>
                </div>
                <div class="alcance-fila_3">
                    <h1 class="alcance__title">Requerimientos de Costes</h1>
                    <div class="form-group">
                        <div class="form-group-label_1">
                            <label for="exampleFormControlInput1">Precio por aerogenerador: <br>${moneda}</label>
                        </div>
                        <div class="form-group-p_1">
                            <p>${precio_aerogenerador}</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-group-label_1">
                            <label for="exampleFormControlInput1">HH x técnico vertical:</label>
                        </div>
                        <div class="form-group-p_1">
                            <p>${hora_tecnico}</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-group-label_1">
                            <label for="exampleFormControlInput1">Precio Hora stand by:</label>
                        </div>
                        <div class="form-group-p_1">
                            <p>${precio_hora}</p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
            `;
                    }
            
                if (seccion.GRUPO == "PAG 8") {
                    let titulo, subtitulo_1, sub_subtitulo1, contenido_1, sub_subtitulo_2, contenido_2, subtitulo_2, contenido_3, imagen;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == "TITULO") {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == "SUBTITULO") {
                            if (seccion.KEY == "subtitulo-1") {
                                subtitulo_1 = seccion.VALUE;
                            }
                            if (seccion.KEY == "subtitulo-2") {
                                subtitulo_2 = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == "SUB-SUBTITULO") {
                            if (seccion.KEY == "sub-subtitulo-1") {
                                sub_subtitulo1 = seccion.VALUE;
                            }
                            if (seccion.KEY == "sub-subtitulo-2") {
                                sub_subtitulo_2 = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == "TEXTO") {
                            if (seccion.KEY == "texto-1") {
                                contenido_1 = seccion.VALUE;
                                contenido_1 = contenido_1.replace(/\n/g, '<br>');
                                contenido_1 = contenido_1.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == "texto-2") {
                                contenido_2 = seccion.VALUE;
                                contenido_2 = contenido_2.replace(/\n/g, '<br>');
                                contenido_2 = contenido_2.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == "texto-3") {
                                contenido_3 = seccion.VALUE;
                                contenido_3 = contenido_3.replace(/\n/g, '<br>');
                                contenido_3 = contenido_3.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == "IMAGEN") {
                            imagen = seccion.VALUE;
                        }
                    });
                reporte += `
    <!-- ALCANCE REQUERIMIENTOS Y COSTOS -->
    <div class="contenedor page">
        <div class="figura_title2">
            <div class="figura1_title2">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2_2"></div>
        </div>
            <div class="costos-contenido">
                <div class="costos-columnas">
                    <div class="costos-objetivos">
                        <h2 class="costos-columnas__title">${subtitulo_1}</h2>
                        <h3 class="costos-columnas__subtitle">${sub_subtitulo1}</h3>
                        <p class="costos-columnas__parrafos">${contenido_1}</p>
                        <h3 class="costos-columnas__subtitle">${sub_subtitulo_2}</h3>
                        <p class="costos-columnas__parrafos">${contenido_2}</p>
                        <h2 class="costos-columnas__title">${subtitulo_2}</h2>
                        <p class="costos-columnas__parrafos_2">${contenido_3}</p>
                    </div>
                </div>
                <div class="costos-columnas">
                    <img src="${global_public_repo}/${imagen}" alt="">
                </div>
            </div>
        </div>
    </div>
    `;
                     }
            
                if (seccion.GRUPO == "PAG 9") {
                    let titulo, parrafo, TABLA_EN = [], TABLA_FIS, datos = [];
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'parrafo-superior') {
                                parrafo = seccion.VALUE;
                                parrafo = parrafo.replace(/\n/g, '<br>');
                                parrafo = parrafo.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == 'TABLA_EN') {
                            //Agregar el encabezado de la tabla
                            TABLA_EN.push(seccion);
                            }
                    });
                    //GENERAR LA FILAS DE LA TABLA 
                    
                    console.log(TABLA_EN);
                    reporte += `
    <!-- COSTES O PRESUPUESTO -->
    <div class="contenedor page">
        <div class="figura_title2">
            <div class="figura1_title2">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2_2"></div>
        </div>
        <div class="costes-contenido">
            <p class="costes-contenid__parrafo">${parrafo}</p>
            <div class="costes-contenido__table">
                <table class="costes__table">
                    <thead>
                      <tr>
                      `;
                    TABLA_EN.forEach((en, index) => {
                        reporte += `
                        <th>${en.VALUE}</th>
                        `;
                    });
                    reporte += `
                      </tr>
                    </thead>
                    <tbody>`;
                    //GENERAR LAS FILAS DE LA TABLA
                    for (let i = 0; i < TABLA_EN[0].TABLAS.TABLA_FI.length; i++) {
                        //verificar que la fila este activa
                        if (TABLA_EN[0].TABLAS.TABLA_FI[i].ACTIVO == 1) {
                            reporte += `<tr>`;
                            TABLA_EN.forEach((en, index) => {
                                reporte += `<td>${en.TABLAS.TABLA_FI[i].VALUE}</td>`;
                            });
                            reporte += `</tr>`;
                        }
                    }
                    reporte += `
                    </tbody>
                </table>
            </div>
            <div class="costes-contenido__total">
                <div class="form-group_costes">
                        <div class="form-group-label_costes">
                            <label for="exampleFormControlInput1">TOTAL SIN IVA</label>
                        </div>
                        <div class="form-group-p_costes">
                            <p>${th.suma}</p> 
                        </div>
                    </div>
            </div>
        </div>
    </div>
    `;
                }
                if (seccion.GRUPO == "PAG 10") {
                    let titulo, leyenda, subtitulo, parrafo, imagen_1,imagen_2;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'LEYENDA') {
                            if (seccion.KEY == 'leyenda') {
                                leyenda = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'SUBTITULO') {
                            if (seccion.KEY == 'subtitulo') {
                                subtitulo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'texto') {
                                parrafo = seccion.VALUE;
                                parrafo = parrafo.replace(/\n/g, '<br>');
                                parrafo = parrafo.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                            if (seccion.KEY == 'imagen-1') {
                                imagen_1 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'imagen-2') {
                                imagen_2 = seccion.VALUE;
                            }
                        }
                    });
            reporte += `
    <!-- TÉRMINOS DE PAGO -->
    <div class="contenedor page">
        <div class="pago_contenedor">
            <div class="pago__comulna1">
                <img src="${global_public_repo}/${imagen_1}" alt="">
            </div>
            <div class="pago__figura1">
                <h1>${titulo}</h1>
            </div>
            <div class="pago__figura2"></div>
            <div class="pago__comulna2">
                <div class="pago__contenido_columnas_1">
                    <p class="pago-columnas__parrafo">${leyenda}</p>
                    <img class="pago-columnas__img" src="${global_public_repo}/${imagen_2}" alt="">
                </div>
                <div class="pago__contenido_columnas_2">
                    <h2 class="pago-contenido_title">${subtitulo}</h2>
                    <p class="pago-contenido__parrafo">${parrafo}</p>
                </div>
            </div>
        </div>
    </div>
    `;
                }
                if (seccion.GRUPO == "PAG 11") {
                    let titulo, conclusion, emisor, departamento, imagen;
                    emisor = this.proyecto_cotizacion.NOMBRE_REDACTOR;
                    departamento = this.proyecto_cotizacion.PUESTO_REDACTOR;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'texto') {
                                conclusion = seccion.VALUE;
                                conclusion = conclusion.replace(/\n/g, '<br>');
                                conclusion = conclusion.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                                imagen = seccion.VALUE;
                        }
                    });
                        
                    reporte += `
    <!-- CONCLUSIÓN -->
    <div class="contenedor page">
        
            <div class="conclusion-columna-img">
                <div class="conclusion__comulna1">
                    <img src="${global_public_repo}/${imagen}" alt="">
                </div>
            </div>
            <div class="conclusion__figura1">
                <h1>${titulo}</h1>
            </div>
            <div class="conclusion__figura2"></div>
            <div class="conclusion__figura3">
                <div class="conclusion-figura3__img">
                    <div class="conclusion-figura3_fondo">
                        <img class="conclusion-figura3__img_1" src="${logo}" alt="">
                    </div>
                </div>
            </div>
            <div class="conclusion__columna2">
                <p class="conclusion-columna2__parrafo">${conclusion}</p>
                <div class="conclusion-card__pie">
                    <p>Gracias por su interés <br> Atentamente, <br> ${emisor} <br><span>${departamento}</span></p>
                </div>
            </div>
    </div>
    `;	
                }
                if (seccion.GRUPO == "PAG 12") {
                    let titulo, nombre, correo, telefono_movil,telefono_fijo, imagen;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'nombre') {
                                nombre = seccion.VALUE;
                            }
                            if (seccion.KEY == 'correo') {
                                correo = seccion.VALUE;
                            }
                            if (seccion.KEY == 'telefono-movil') {
                                telefono_movil = seccion.VALUE;
                            }
                            if (seccion.KEY == 'telefono-oficina') {
                                telefono_fijo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                                imagen = seccion.VALUE;
                        }
                    });
                    reporte += `
    <!-- CONTÁCTANOS -->
    <div class="contenedor page">
        <div class="contac__comulna1">
            <img src="${global_public_repo}/${imagen}" alt="">
        </div>
        <div class="contac__figura1">
            <h1>${titulo}</h1>
        </div>
        <div class="contac__figura2">
            <div class="contac__figura3">
            <div class="contac-figura3__img">
                <div class="contac-figura3_fondo">
                    <img class="conclusion-figura3__img_1" src="${logo}" alt="">
                </div>
            </div>
            </div>
        </div>
        <div class="contac-contenido__pie">
            <div class="contac-pie__columna">
                <div class="contac-group">
                    <div class="contac-group-label_1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                        </svg>
                    </div>
                    <div class="contac-group-p_1">
                        <p class="contac-group__title">Nombre</p>
                        <p class="contac-group__parrafo">${nombre}</p>
                    </div>
                </div>
                <div class="contac-group">
                    <div class="contac-group-label_1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-phone" viewBox="0 0 16 16">
                        <path d="M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h6zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H5z"/>
                        <path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
                        </svg>
                    </div>
                    <div class="contac-group-p_1">
                        <p class="contac-group__title">Teléfono</p>
                        <p class="contac-group__parrafo">${telefono_movil}</p>
                    </div>
                </div>
            </div>
            <div class="contac-pie__columna">
                <div class="contac-group_2">
                    <div class="contac-group-label_1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                        <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z"/>
                        </svg>
                    </div>
                    <div class="contac-group-p_1">
                        <p class="contac-group__title">Correo</p>
                        <p class="contac-group__parrafo">${correo}</p>
                    </div>
                </div>
                <div class="contac-group_2">
                    <div class="contac-group-label_1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                        </svg>
                    </div>
                    <div class="contac-group-p_1">
                        <p class="contac-group__title">Telefono de oficina</p>
                        <p class="contac-group__parrafo">${telefono_fijo}</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
                `;
                }
                });
                reporte +=`
            </div>
            `;
                
                
            // reporte +=`</div>
            // </div>
            // `;
        this.reporte = reporte;
        $('#modal-imprimir-cotizacion').modal('show');
        },
         print_comprobante: async function () {
            
            await $('#reporte').printThis({
            //    debug : true,
                importCSS: true,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: "https://dev.clevertechnology.com.mx/dev/ramiro/clevercloud/admin-v2/assets/css/vindgroup_cotizacion.css", 
                /*   base: true, */
                 printDelay: 1000, 
            });
        },
        obtener_proyecto: async function(id_cotizacion) {
            let th = this;
            axios
            .get(
                global_apiserver + '/public/vindgroup/proyecto-cotizador/?id='+id_cotizacion
                )
            .then(response => {
                console.log(response);
                let proyecto = response.data.data[0];
                this.proyecto = proyecto;
                let status = proyecto.STATUS;
                if (!status || status === "") status = "Pendiente";
                this.nombre = proyecto.NOMBRE;
                this.codigo = proyecto.CODIGO;
                this.op_cliente_selected.selected = proyecto.ID_CLIENTE;
                this.op_parque_selected.selected = proyecto.ID_PARQUE;
                this.op_servicio_selected = proyecto.ID_SERVICIO;
                this.op_status_selected = {selected: status};
                this.op_etapa_selected.selected = proyecto.ETAPA;
                this.acrom_parque = proyecto.ACROM_PARQUE;
                this.acrom_serv = proyecto.ACROM_SERVICIO;
                this.inicio = proyecto.FECHA_INICIO;
                this.fin = proyecto.FECHA_FIN;
                this.wtg = proyecto.WTGS;
                this.encargado = proyecto.ENCARGADO_NOMBRE;
                this.puesto = proyecto.ENCARGADO_PUESTO;
                this.en_correo = proyecto.ENCARGADO_CORREO;
                this.en_telefono = proyecto.ENCARGADO_TELEFONO;
                this.servicio = proyecto.ID_SERVICIO;
                this.total_inverso = proyecto.COTIZACION_INVERSA;
                this.standBy1 = proyecto.PORCENTAJE_STAND_BY_1;
                this.standBy2 = proyecto.PORCENTAJE_STAND_BY_2;
                this.outJorandaL = proyecto.PORCENTAJE_HORA_FUERA_JORNADA;
                this.empresa = proyecto.EMPRESA;                                    
                if(proyecto.FOTO_PORTADA == null){
                    this.imagenFondo = '20221029171549abb24a4a70dca5ce860987cb0e42c97a.png';    
                } else {
                    this.imagenFondo = proyecto.FOTO_PORTADA;
                }                                 
                if(this.servicio != null){
                    this.validar_wgts = true;
                }
                if(this.proyecto.PORCENTAJE_STAND_BY_1 == null){
                    this.standBy1 = 50;
                }
                if(this.proyecto.PORCENTAJE_STAND_BY_2 == null){
                    this.standBy2 = 75;
                }
                if(this.proyecto.PORCENTAJE_HORA_FUERA_JORNADA == null){
                    this.outJorandaL = 150;
                }                   
                if(proyecto.NOMBRE_REDACTOR == null){
                    this.nombreRedactor = "Jose Rafael Fontalvo Cañas"; 
                }else{
                    this.nombreRedactor = proyecto.NOMBRE_REDACTOR; 
                } 
                if(proyecto.PUESTO_REDACTOR == null){
                    this.puestoRedactor = "Gerencia de ventas Grupo Salvacon"; 
                }else{
                    this.puestoRedactor = proyecto.PUESTO_REDACTOR; 
                }   
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        getInfromacionCotiacion: async function(id_cotizacion){
            await axios.get(global_apiserver + "/public/vindgroup/get/informacion/proyecto_cotizacion/?id="+id_cotizacion)
            .then(response => {
                console.log(response);
                this.infoCotizacionProyecto = response.data.data[0];                
            }).catch(error => {
                console.log(error);
            });
        },
        obtener_costos: async function(id_cotizacion) {
            axios
            .get(
                global_apiserver + '/public/vindgroup/obtener_total/?id=' + id_cotizacion
                )
            .then(response => {
                console.log(response);
                this.costo = response.data.data[0].COSTO_WTGS;
                let valor_porcentaje = Number(this.infoCotizacionProyecto.SUBTOTAL) * (Number(this.infoCotizacionProyecto.MARGEN) / 100);
                let total_con_margen = Number(this.costo) + Number(valor_porcentaje) + Number(this.infoCotizacionProyecto.COSTO_MOBDEMOB);
                this.costo_total = total_con_margen;                
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        get_reportes_reparaciones: async function() {
            let response = await axios.get(global_apiserver + '/public/vindgroup/reparaciones/cliente/proyectos/?correo='+ correo);
            this.cantidad_total_registros = parseInt(response.data.registros);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;

        },
        filtrar_reportes_reparaciones: async function() {
            let response = await axios.get(global_apiserver + '/public/vindgroup/reparaciones/cliente/proyectos/?pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida + "&correo=" + correo);
            this.proyectos_reparaciones = response.data.data;
            console.log("proyectos", this.proyectos_reparaciones);
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_reportes_reparaciones();
        },
        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio();
            await this.filtrar_reportes_reparaciones();
        },
        mover_pagina: async function(_p){
            this.pagina_actual = _p;
            await this.filtrar_reportes_reparaciones();
        },
    },
      beforeDestroy() {
    clearInterval(this.intervalId);
  }
});