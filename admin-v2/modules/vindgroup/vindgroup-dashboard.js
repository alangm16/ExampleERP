axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        current_year: moment().format('YYYY'),
        totales: {},
        loanding: true,
        TOTAL_YESTERDAY: "100",
        PROYECTOS: 0,
        chart :{},
        select_rango: {selected : 'm'},
    },
    mounted: async function() {
        KTApp.blockPage({
            overlayColor: '#000000',
            state: 'primary',
            message: 'Procesando...'
        });
        /*
        let th = this;
        var options = {
            chart: {
              type: 'line'
            },
            series: [{
              name: 'sales',
              data: []
            }],
            xaxis: {
              categories: []
            }
          }
          
           th.chart = new ApexCharts(document.querySelector("#chart"), options);
          
          th.chart.render();
          */
        this.init_daterange();
        this.obtener_datos();
        KTApp.unblockPage();
        this.loanding = false;
    },
    methods: {
        init_daterange:function () {
            if ($('#date_range_picker').length == 0) {
                return;
            }

            var picker = $('#date_range_picker');
            var start = moment().subtract(3, 'months');
            var end = moment();

            function cb(start, end, label) {
                var title = '';
                var range = '';

                if ((end - start) < 100 || label == 'Today') {
                    title = 'Hoy:';
                    range = start.format('MMM D');
                } else if (label == 'Yesterday') {
                    title = 'Ayer:';
                    range = start.format('MMM D');
                } else {
                    title = 'De';
                    range = start.format('MMM D YY') + ' a ' + end.format('MMM D YY');
                }

                $('#date_range_picker_date').html(range);
                $('#date_range_picker_title').html(title);
            }

            picker.daterangepicker({
                direction: KTUtil.isRTL(),
                startDate: start,
                endDate: end,
                opens: 'left',
                applyClass: 'btn-primary',
                cancelClass: 'btn-light-primary',
                ranges: {
                    'Últimos 3 meses': [moment().subtract(3, 'months'), moment()],
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    'Este año': [moment().startOf('year'), moment().endOf('year')],                 
                }
            }, cb);

            cb(start, end, '');
        },
        obtener_datos: async function() {
            let th = this;
            let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
            let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
            console.log(fecha_ini, fecha_fin);
            await
            axios
            .get( GLOBAL_APISERVER + "/private/vindgroup/dashboard/?fecha_ini=" + fecha_ini + "&fecha_fin=" + fecha_fin + "&rango=" + th.select_rango.selected)
            .then(response => {
                console.log(response);
            this.PROYECTOS = response.data.proyectos;
            this.totales.PARQUES = response.data.parques;
            this.totales.TECNICOS = response.data.tecnicos;
            this.totales.WTGS = response.data.aerogeneradores;
            this.totales.HORAS = response.data.horas;
            let segundos = response.data.segundos;
            //console.log(segundos);
            //obj foreach
            let fechas = [];
            let series = []; 
            Object.keys(segundos).forEach(key => {
                // push
                fechas.push(key);
                series.push(segundos[key]);
              });
              //semanas
              if(th.select_rango.selected == 's'){
             fechas = fechas.map(function(item){     
                    let year = 2022;
                    let numero = item.toString();
                    numero = numero -1;
                    numero = parseInt(numero);
                    currentdate = new Date();
                    var oneJan = new Date(currentdate.getFullYear(),0,1);
                    var numberOfDays = Math.floor((currentdate - oneJan) / (24 * 60 * 60 * 1000));
                    var currentWeekNumber = Math.ceil(( currentdate.getDay() + 1 + numberOfDays) / 7);
                    if(numero > currentWeekNumber) year --;
                    //Para empezar desde el domingo.
                    var sunday = new Date(year, 0, (1 + (numero) * 7));
                    var saturday = new Date(sunday.setDate(sunday.getDate() + 7));
                    while (sunday.getDay() !== 0) {
                        sunday.setDate(sunday.getDate() - 1);
                    }
                    console.log(sunday.toLocaleDateString("mx-MX") + " a " + saturday.toLocaleDateString("mx-MX"));
                    return sunday.toLocaleDateString("mx-MX") + " a " + saturday.toLocaleDateString("mx-MX");
               // return 1;
               
            });
                }else if(th.select_rango.selected == 'm'){
                    fechas = fechas.map(function(item){
                        let year = 2022;
                        let numero = item.toString();
                        numero = parseInt(numero);
                        const date = new Date();
                        date.setMonth(numero - 1);
                        var mes = date.toLocaleString('mx-MX', {month: 'long',});
                        var Mes = mes.charAt(0).toUpperCase() + mes.slice(1);
                        return Mes;
                    });
                }
                var options = {
                chart: {
                  type: 'line'
                },
                series: [{
                  name: 'sales',
                  data: []
                }],
                xaxis: {
                  categories: []
                }
              }
            this.chart = new ApexCharts(document.querySelector("#chart"), options);        
            this.chart.render();
              //borrrar datos del chart
              this.chart.destroy();
              var options = {
                chart: {
                    height: 600,
                    type: 'bar',
                    zoom: {
                        enabled: false
                    }
                },
                 series: [{
                   name: 'horas',
                   data: series
                 }],
                 xaxis: {
                   categories: fechas
                 },
                 color:  ["#3699FF"]
 
                 // altura de la grafica
 
 
               }  
                 this.chart = new ApexCharts(document.querySelector("#chart"), options);
                 this.chart.render(); 
            })
            .catch(error => {
                console.log(error);
            }
            );

        }
       
    },
});
