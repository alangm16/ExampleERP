axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        proyecto: {},
        vistaNuevoProyecto: false,
        totales: {},
        nombre : '', 
        current_year: moment().format('YYYY'),
        loanding: true,
        chart :{},
        select_rango: {selected : 'm'},
    },
    mounted: async function() { // init
        KTApp.blockPage({
            overlayColor: '#000000',
            state: 'primary',
            message: 'Procesando...'
        });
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
        await this.init_daterange();
        await this.obtener_datos();
        await this.obtener_proyecto_f();
        KTApp.unblockPage();
        this.loanding = false;
    },
    methods: {
        obtener_proyecto_f:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + id )
            .then(response => {
                //console.log(response);
              /*   console.log(response.data); */
                this.proyecto = response.data.data[0];
                this.tecnicos_f = response.data.TECNICOS;
                this.acreditado=response.data.ACREDITADO;
                this.supervisor=response.data.SUPERVISOR;
                this.lider = response.data.LIDER.ID;
                let nombre_tecnicos= response.data.TECNICOS_N;
                th.nombre_tecnicos= "";
                nombre_tecnicos.forEach(element => {
                    th.nombre_tecnicos += element + "<br>";
                });
                console.log(th.nombre_tecnicos);
            }).catch(error => {
                 console.log(error);
            });
        },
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
            .get( GLOBAL_APISERVER + "/private/vindgroup/dashboard_proyecto/?fecha_ini=" + fecha_ini + "&fecha_fin=" + fecha_fin + "&rango=" + th.select_rango.selected + "&id_proyecto=" + id)
            .then(response => {
                console.log(fecha_ini, fecha_fin, th.select_rango.selected, id);
                console.log(response);
            this.nombre = response.data.nombre;
            this.totales.PARQUES = response.data.parques;
            this.totales.TECNICOS = response.data.tecnicos;
            this.totales.WTGS = response.data.aerogeneradores;
            this.totales.WTGS_completos = response.data.aerogeneradores_completos;
            this.totales.HORAS = response.data.horas;
            this.totales.HORAS_STANDBY = response.data.horas_stand_by;
            let segundos_trabajados = response.data.segundos_trabajados;
            let segundos_no_trabajados = response.data.segundos_no_trabajados;
            //console.log(segundos);
            //obj foreach
            let fechas = [];
            let series_trabajadas = []; 
            let series_no_trabajadas = [];
            Object.keys(segundos_trabajados).forEach(key => {
                // push
                fechas.push(key);
                series_trabajadas.push(segundos_trabajados[key]);
                series_no_trabajadas.push(segundos_no_trabajados[key]);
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
                   name: 'horas trabajadas',
                   data: series_trabajadas
                 },
                 {
                    name: 'horas stand-by',
                    data: series_no_trabajadas
                  }
                ],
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
        }, 
    },
    filters: {
        numero: function(value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                maximumFractionDigits: '2'
            });
            return formatter.format(value);
        }
    },
});