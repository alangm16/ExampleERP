axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        select_rango: {selected : "d"},
        IDESC: "",
        producto: {},
        id: null,
        params: {},
        sucursales: [],
        sucursal_total_unidades: [],
        sucursal_total_valor: [],
        rangos: [],//meses, años o semanas
        total_unidades_rango: [],
        total_valor_rango: [],
        ventas_rango_tienda: [],
        ventas_semanas:[],
        rangosql: [],
        flag_busqueda: true,
        rango_seleccionado : "",
        select_mostrar: {selected: 'u'},
        tiendas: [],
        tienda:"#",
        chart
    },
    mounted: async function() {
        await this.init_daterange();
        await this.getTiendas();
        if(id){
            this.id = id;
            this.obtener_producto();
        }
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
          await this.obtenerChartInicial()
          this.cambiarNombreTitulo();
        KTApp.unblock('#card_body');
    },
    methods: {
        getTiendas: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/get_tiendas_nombres_alf/`)
            .then(response => {
                //console.log(response);
                this.tiendas = response.data.data;
                KTApp.unblockPage();
            })
            .catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        obtener_producto: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/producto/simple/?id=' + this.id)
                .then(response => {
                    th.producto = response.data.data;
                   this.IDESC = th.producto.IDESC;
                }).
                catch(error => {
                    console.log(error);
                });
        },
        obtener_ventas_del_producto: async function() {
            console.log(this.tienda);
            if(this.tienda == "t"){
               await this.todas_tiendas();
            }else{
                await this.tienda_unica();
            }
        },
        todas_tiendas: async function() {
            try{
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
            document.getElementById('botonBuscar').disabled = true;
            let th = this;
            if(this.select_rango.selected == "") { KTApp.unblock('#card_body'); return toastr.error("Selecciona un rango."); }

            let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
            let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;

            let params = {
                producto: this.id,
                rango: this.select_rango.selected,
                fecha_ini,
                fecha_fin,
            }

            let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/ventas_de_producto/`, {params});
            let { 
                SUCURSALES: sucursales = [], 
                SUCURSAL_TOTAL_UNIDADES: sucursal_total_unidades = [],
                SUCURSAL_TOTAL_VALOR: sucursal_total_valor = [],
                RANGOS: rangos = [],
                VENTAS_RANGO_TIENDA: ventas_rango_tienda = [],
                TOTAL_RANGO_UNIDADES : total_unidades_rango = [],
                TOTAL_RANGO_VALORES : total_valor_rango = [],
                rango : rangosql = []
            } = response.data.data;
            console.log(response);
            this.sucursales = sucursales;
            this.sucursal_total_unidades = sucursal_total_unidades;
            this.sucursal_total_valor = sucursal_total_valor;
            this.dias = rangos;
            this.rangosql = rangosql;
            this.ventas_rango_tienda = ventas_rango_tienda;
            this.total_unidades_rango = total_unidades_rango;
            this.total_valor_rango = total_valor_rango;
         let tiendas = this.sucursales.map(sucursal => {
                return sucursal.NOMBRE;
            }   
            );
            let unidades =[];
            if(this.select_mostrar.selected == 'u'){
                 unidades = this.sucursales.map(sucursal => {
                return sucursal.TOTAL_UNIDAD_DE_SUCURSAL;
            }
            );
               /*  this.cantidad = this.TOTAL_RANGO_UNIDADES; */
                }else{
                 unidades = this.sucursales.map(sucursal => {
                return sucursal.TOTAL_VALOR_DE_SUCURSAL;
            }
            );
                }
        
        //borrrar datos del chart
        this.chart.destroy();
        console.log(this.cantidad);
        console.log(this.fechas);
         var options = {
            chart: {
                type: 'bar'
            },
            series: [{
              name: 'sales',
              data: unidades
            }],
            xaxis: {
              categories: tiendas
            },
            color:  ["#3699FF"]

          }  
            this.chart = new ApexCharts(document.querySelector("#chart"), options);
            this.chart.render();
            // quitar block

            KTApp.unblock('#card_body');
            document.getElementById('botonBuscar').disabled = false;
            this.flag_busqueda = false;
            this.rango_seleccionado = this.select_rango.selected;
        } catch (error) {
            console.log(error);
            KTApp.unblock('#card_body');
            document.getElementById('botonBuscar').disabled = false;
        }
        },
        tienda_unica: async function() {
            try {
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                document.getElementById('botonBuscar').disabled = true;
                let th = this;
                if(this.select_rango.selected == "") { KTApp.unblock('#card_body'); return toastr.error("Selecciona un rango."); }

                let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
                let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;

                let params = {
                    producto: this.id,
                    rango: this.select_rango.selected,
                    fecha_ini,
                    fecha_fin,
                    tienda: this.tienda,
                }

                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/ventas_de_producto/grafico/`, {params});
                let { 
                    SUCURSALES: sucursales = [], 
                    SUCURSAL_TOTAL_UNIDADES: sucursal_total_unidades = [],
                    SUCURSAL_TOTAL_VALOR: sucursal_total_valor = [],
                    RANGOS: rangos = [],
                    VENTAS_RANGO_TIENDA: ventas_rango_tienda = [],
                    TOTAL_RANGO_UNIDADES : total_unidades_rango = [],
                    TOTAL_RANGO_VALORES : total_valor_rango = [],
                    rango : rangosql = []
                } = response.data.data;
                console.log(response);
                this.sucursales = sucursales;
                this.sucursal_total_unidades = sucursal_total_unidades;
                this.sucursal_total_valor = sucursal_total_valor;
                this.dias = rangos;
                this.rangosql = rangosql;
                this.ventas_rango_tienda = ventas_rango_tienda;
                this.total_unidades_rango = total_unidades_rango;
                this.total_valor_rango = total_valor_rango;
                if(th.select_rango.selected == "d"){

                   
                    this.fechas = this.dias;
                   // this.getDiasMes(_fecha_ini, _fecha_fin);
                }
                if(this.select_rango.selected == "s"){
                    this.fechas = this.dias.map(function(item){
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
                }else if( this.select_rango.selected == "m"){
                    this.fechas = this.dias.map(function(item){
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
                else if(this.select_rango.selected == "a"){
                    this.fechas = this.dias.map(function(item){

                    let numero = item.ATMFECHA.toString();
                    numero = parseInt(numero);

                    return numero;
                });
                }
                if(this.select_mostrar.selected == 'u'){
                    console.log(this.total_unidades_rango);
                   //foreach object
                    this.cantidad = [];
                    
                    Object.keys(this.total_unidades_rango).forEach(key => {
                        th.cantidad.push(th.total_unidades_rango[key]);
                    });
                   /*  this.cantidad = this.TOTAL_RANGO_UNIDADES; */
                    }else{
                    this.cantidad = this.TOTAL_RANGO_VALORES;
                    }
            
            //borrrar datos del chart
            this.chart.destroy();
            console.log(this.cantidad);
            console.log(this.fechas);
             var options = {
                chart: {
                    type: 'bar'
                },
                series: [{
                  name: 'sales',
                  data: this.cantidad
                }],
                xaxis: {
                  categories: this.fechas
                },
                color:  ["#3699FF"]

              }  
                this.chart = new ApexCharts(document.querySelector("#chart"), options);
                this.chart.render();
                KTApp.unblock('#card_body');
                document.getElementById('botonBuscar').disabled = false;
                this.flag_busqueda = false;
                this.rango_seleccionado = this.select_rango.selected;
            } catch (error) {
                console.log(error);
                KTApp.unblock('#card_body');
                document.getElementById('botonBuscar').disabled = false;
            }
        },
        obtener_total_unidades_de_semana: function (id_tienda, id_semana) {
            try{
                return parseInt(this.ventas_rango_tienda[id_tienda][id_semana].TOTAL_RANGO_UNIDAD, 10);
            } catch (error) {
                //console.log(error);
                return 0;
            }
        },
        obtener_total_valor_de_semana: function (id_tienda, id_semana) {
            try {
                return parseFloat(this.ventas_rango_tienda[id_tienda][id_semana].TOTAL_RANGO_VALOR).toFixed('2').toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        dos_decimales: function (numero){
            return parseFloat(numero).toFixed('2').toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        },
        numeroATexto: function(numero, rango, year){
            if(rango == "s"){
                currentdate = new Date();
                var oneJan = new Date(currentdate.getFullYear(),0,1);
                var numberOfDays = Math.floor((currentdate - oneJan) / (24 * 60 * 60 * 1000));
                var currentWeekNumber = Math.ceil(( currentdate.getDay() + 1 + numberOfDays) / 7);
                if(numero > currentWeekNumber) year --;
                //Para empezar desde el domingo.
                var sunday = new Date(year, 0, (1 + (numero) * 7));
                var saturday = new Date(sunday.setDate(sunday.getDate() + 7));
                console.log(saturday);
                while (sunday.getDay() !== 0) {
                    sunday.setDate(sunday.getDate() - 1);
                }
                return sunday.toLocaleDateString("mx-MX") + " a " + saturday.toLocaleDateString("mx-MX");
            } else if(rango == "m"){
                const date = new Date();
                date.setMonth(numero - 1);
                return date.toLocaleString('mx-MX', {month: 'long',});
            } else if(rango == "a"){
                return numero;
            } else if(rango == "d"){
                return numero;
            }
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
                    'Año pasado': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
                    'Últimos 2 años': [moment().subtract(2, 'years'), moment()],                 
                }
            }, cb);

            cb(start, end, '');
        },
        descargaExcel: async function(){
            let table = document.getElementById("second_table");
            TableToExcel.convert(table, {
                name: 'producto '+this.IDESC+'.xlsx',
                sheet: {
                    name: 'Ventas'
                }
            });
        },
        obtenerChartInicial: async function(){
            this.tienda = "t";
            await this.obtener_ventas_del_producto();
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },

});
