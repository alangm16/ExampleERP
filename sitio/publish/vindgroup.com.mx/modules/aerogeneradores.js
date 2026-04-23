axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        id_usuario: null,
        aerogeneradores:[],
        id_proyecto: null, 
        select_dia: '',
        dias: [],
        select_semana: '',
        semanas: [],
    },
    async mounted () {
        console.log('Ok Vue JS');
        this.obtener_aerogeneradores();
        this.obtenerFechas();
        this.id_proyecto= proyecto;
       th = this;
        $('#select_dia').on("change", function (e) { 
            th.select_dia = $(this).val();
            if(!$(this).val()) {
                th.select_dia = '';
            }
        });
        $('#select_semana').on("change", function (e) { 
          th.select_semana = $(this).val();
          if(!$(this).val()) {
              th.select_semana = '';
          }
      });
    },
    methods: {
       obtener_aerogeneradores: function(){
         th=this;
              axios.get(global_apiserver + "/public/vindgroup/aerogeneradores_by_proyecto/?proyecto="+proyecto).then(function(response){
                  console.log(response);

                th.aerogeneradores=response.data.data;
              }).catch(function(error){
                console.log(error);
              });
         },
         obtenerFechas: function(){
            axios.get(global_apiserver + "/public/vindgroup/get/dias/uso/aero/?id_proy=" + proyecto).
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
              }else{
                this.dias = [{FECHA: "No hay datos"}];
                this.semanas = [{FECHA: "No hay datos"}];
              }
            }).catch(error => {
              console.log(error);
            });
         },
         obtenerSemana: function(){
           //Calcular a la semana que pertenece un día
           days = this.dias;
           let numbers = [],actualDay, suma, resta, fStart, fStartAux, dateS, fEnd, fEndAux, dateE, week, semanas = [], dateSFormat, dateEFormat, weekFormat;
            for(let i = 0; i < days.length; i++){
              numbers.push(new Date(days[i].FECHA).getDay());
            }
            let options = {year: 'numeric', month: 'long', day: 'numeric'};
            for(let i = 0; i < numbers.length; i++){
              switch(numbers[i]){
                case 6:
                   actualDay = new Date(days[i].FECHA).getTime();
                   suma = 1000 * 60 * 60 * 24 * 7;
                   fStart = days[i].FECHA;
                   fEndAux = actualDay + suma;
                   dateS = new Date(fStart);
                   dateSFormat = dateS.toLocaleDateString("es-MX",options);
                   dateE = new Date(fEndAux);
                   dateEFormat = dateE.toLocaleDateString("es-MX",options);
                   fEnd = dateE.getFullYear()+"-"+("0" +(dateE.getMonth()+1)).slice(-2)+"-"+dateE.getDate();
                   week = fStart+" a "+fEnd;
                   weekFormat = dateSFormat+" a "+dateEFormat;
                   semanas[i] = {FECHA: week, FORMATO: weekFormat};
                   break;
                 case 0:
                   actualDay = new Date(days[i].FECHA).getTime();
                   suma = 1000 * 60 * 60 * 24 * 6;
                   resta = 1000 * 60 * 60 * 24 * 0;
                   fStartAux = actualDay - resta;
                   fEndAux = actualDay + suma;
                   dateS = new Date(fStartAux);
                   dateSFormat = dateS.toLocaleDateString("es-MX",options);
                   dateE = new Date(fEndAux);
                   dateEFormat = dateE.toLocaleDateString("es-MX",options);
                   fStart = dateS.getFullYear()+"-"+("0" +(dateS.getMonth()+1)).slice(-2)+"-"+dateS.getDate();
                   fEnd = dateE.getFullYear()+"-"+("0" +(dateE.getMonth()+1)).slice(-2)+"-"+dateE.getDate();
                   week = fStart+" a "+fEnd;
                   weekFormat = dateSFormat+" a "+dateEFormat;
                   semanas[i] = {FECHA: week, FORMATO: weekFormat};
                   break;
                 case 1:
                   actualDay = new Date(days[i].FECHA).getTime();
                   suma = 1000 * 60 * 60 * 24 * 5;
                   resta = 1000 * 60 * 60 * 24 * 1;
                   fStartAux = actualDay - resta;
                   fEndAux = actualDay + suma;
                   dateS = new Date(fStartAux);
                   dateSFormat = dateS.toLocaleDateString("es-MX",options);
                   dateE = new Date(fEndAux);
                   dateEFormat = dateE.toLocaleDateString("es-MX",options);
                   fStart = dateS.getFullYear()+"-"+("0" +(dateS.getMonth()+1)).slice(-2)+"-"+dateS.getDate();
                   fEnd = dateE.getFullYear()+"-"+("0" +(dateE.getMonth()+1)).slice(-2)+"-"+dateE.getDate();
                   week = fStart+" a "+fEnd;
                   weekFormat = dateSFormat+" a "+dateEFormat;
                   semanas[i] = {FECHA: week, FORMATO: weekFormat};
                   break;
                 case 2:
                   actualDay = new Date(days[i].FECHA).getTime();
                   suma = 1000 * 60 * 60 * 24 * 4;
                   resta = 1000 * 60 * 60 * 24 * 2;
                   fStartAux = actualDay - resta;
                   fEndAux = actualDay + suma;
                   dateS = new Date(fStartAux);
                   dateSFormat = dateS.toLocaleDateString("es-MX",options);
                   dateE = new Date(fEndAux);
                   dateEFormat = dateE.toLocaleDateString("es-MX",options);
                   fStart = dateS.getFullYear()+"-"+("0" +(dateS.getMonth()+1)).slice(-2)+"-"+dateS.getDate();
                   fEnd = dateE.getFullYear()+"-"+("0" +(dateE.getMonth()+1)).slice(-2)+"-"+dateE.getDate();
                   week = fStart+" a "+fEnd;
                   weekFormat = dateSFormat+" a "+dateEFormat;
                   semanas[i] = {FECHA: week, FORMATO: weekFormat};
                   break;
                 case 3:
                   actualDay = new Date(days[i].FECHA).getTime();
                   suma = 1000 * 60 * 60 * 24 * 3;
                   resta = 1000 * 60 * 60 * 24 * 3;
                   fStartAux = actualDay - resta;
                   fEndAux = actualDay + suma;
                   dateS = new Date(fStartAux);
                   dateSFormat = dateS.toLocaleDateString("es-MX",options);
                   dateE = new Date(fEndAux);
                   dateEFormat = dateE.toLocaleDateString("es-MX",options);
                   fStart = dateS.getFullYear()+"-"+("0" +(dateS.getMonth()+1)).slice(-2)+"-"+dateS.getDate();
                   fEnd = dateE.getFullYear()+"-"+("0" +(dateE.getMonth()+1)).slice(-2)+"-"+dateE.getDate();
                   week = fStart+" a "+fEnd;
                   weekFormat = dateSFormat+" a "+dateEFormat;
                   semanas[i] = {FECHA: week, FORMATO: weekFormat};
                   break;
                 case 4:
                   actualDay = new Date(days[i].FECHA).getTime();
                   suma = 1000 * 60 * 60 * 24 * 2;
                   resta = 1000 * 60 * 60 * 24 * 4;
                   fStartAux = actualDay - resta;
                   fEndAux = actualDay + suma;
                   dateS = new Date(fStartAux);
                   dateSFormat = dateS.toLocaleDateString("es-MX",options);
                   dateE = new Date(fEndAux);
                   dateEFormat = dateE.toLocaleDateString("es-MX",options);
                   fStart = dateS.getFullYear()+"-"+("0" +(dateS.getMonth()+1)).slice(-2)+"-"+dateS.getDate();
                   fEnd = dateE.getFullYear()+"-"+("0" +(dateE.getMonth()+1)).slice(-2)+"-"+dateE.getDate();
                   week = fStart+" a "+fEnd;
                   weekFormat = dateSFormat+" a "+dateEFormat;
                   semanas[i] = {FECHA: week, FORMATO: weekFormat};
                   break;
                 case 5:
                   actualDay = new Date(days[i].FECHA).getTime();
                   resta = 1000 * 60 * 60 * 24 * 5;
                   fStartAux = actualDay - resta;
                   dateS = new Date(fStartAux);
                   dateSFormat = dateS.toLocaleDateString("es-MX",options);
                   dateE = new Date(fEndAux);
                   dateEFormat = dateE.toLocaleDateString("es-MX",options);
                   fStart = dateS.getFullYear()+"-"+("0" +(dateS.getMonth()+1)).slice(-2)+"-"+dateS.getDate();
                   fEnd = days[i].FECHA;
                   week = fStart+" a "+fEnd;
                   weekFormat = dateSFormat+" a "+dateEFormat;
                   semanas[i] = {FECHA: week, FORMATO: weekFormat};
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
         },
         getAeroFiltro: async function(){
           if(this.select_dia == "" && this.select_semana == ""){
              Swal.fire({icon: 'error', title:'Error', text:'Selecciona un día o una semana'});
              return;
           }
          let tipoFiltro = 0, semanas, fechaI, fechaF;
          if(this.select_dia != "" && this.select_semana != ""){
            tipoFiltro = 1;
            semanas = this.select_semana.split(' ');
            fechaI = semanas[0];
            fechaF = semanas[2];
          }else if(this.select_semana != ""){
            tipoFiltro = 2;
            semanas = this.select_semana.split(' ');
            fechaI = semanas[0];
            fechaF = semanas[2];
          }else if(this.select_dia != ""){
            tipoFiltro = 3;
            fechaF = "";
            fechaI = "";
          }
          axios.get(global_apiserver + "/public/vindgroup/aerogeneradores_by_proyecto_filtro/?proyecto="+proyecto+"&fecha="+this.select_dia+"&fechaI="+fechaI+"&fechaF="+fechaF+"&filtro="+tipoFiltro).
          then(response => {
            this.aerogeneradores = response.data;
          }).catch(error => {
            console.log(error);
          })
        },
        borrarFiltro: async function(){
          await this.obtener_aerogeneradores();
          this.select_dia = "";
          this.select_semana = "";
        }
    },
});