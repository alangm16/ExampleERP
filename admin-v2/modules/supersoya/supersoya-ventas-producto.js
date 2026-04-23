axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        select_rango: {selected : "m"},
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
        rango_seleccionado : 'm',
        select_mostrar: {selected: 'u'},
        fechainicio: 0,
        fechafin: 0,
        filtro: "Unidad",
        rangofechas: "Meses",
        rangosOrden: []//Rangos días ordenados
    },
    mounted: async function() {
        await this.init_daterange();
        
        if(id){
        this.id = id;
        this.obtener_producto();
        }
        this.cambiarNombreTitulo();
        //await this.obtener_ventas_del_producto();
        KTApp.unblock('#card_body');

    },
    methods: {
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
            let th = this;
            console.log(this.select_mostrar.selected);
            console.log(this.select_rango.selected);
            if (this.select_mostrar.selected == "u"){
                this.filtro = "Unidad";
            }
            else {
                this.filtro = "Valor";
            }
            console.log("filtro",this.filtro);
            if (this.select_rango.selected == "d"){
                this.rangofechas = "Día";
            }
            else if (this.select_rango.selected == "s"){
                this.rangofechas = "Semana";
            }
            else if (this.select_rango.selected == "m"){
                this.rangofechas = "Mes";
            }
            else {
                this.rangofechas = "Año";
            }
            console.log("rangofechas",this.rangofechas);
            try {
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                document.getElementById('botonBuscar').disabled = true;

                if(this.select_rango.selected == "") { KTApp.unblock('#card_body'); return toastr.error("Selecciona un rango."); }

                let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
                let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
                this.fechafin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
                this.fechainicio = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`

                let params = {
                    producto: this.id,
                    rango: this.select_rango.selected,
                    fecha_ini,
                    fecha_fin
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
                    rango :  rangosql = [],
                    RANGOSS: rangosOrden = []
                } = response.data.data;
                console.log(response.data);
                this.sucursales = sucursales;
                this.sucursal_total_unidades = sucursal_total_unidades;
                this.sucursal_total_valor = sucursal_total_valor;
                this.rangos = rangos;
                //Formatear rangosOrden con la misma estructura que rangos
                let rangosOrdenados = [];
                rangosOrden.forEach(fecha => {
                    rangosOrdenados.push(fecha.DIA);
                });
                if(rangosOrdenados.length > 0){
                    this.rangosOrden = rangosOrdenados;
                }else{
                    this.rangosOrden = rangos;
                }

                sucursales.forEach(sucursal=> console.log(sucursal));
                console.log("HOLA");

                sucursales.forEach(sucursal=> {
                    if(sucursal.TOTAL_UNIDAD_DE_SUCURSAL===0 ){
                        sucursal.TOTAL_UNIDAD_DE_SUCURSAL=null; }
                });


                // sucursales.forEach(sucursal=> {
                //     if(sucursal.TOTAL_VALOR_DE_SUCURSAL===0 ){
                //         sucursal.TOTAL_VALOR_DE_SUCURSAL=NaN;}        
                // });

                sucursales.forEach(sucursal=> console.log(sucursal));


                 //console.log(sucursales[0].TOTAL_UNIDAD_DE_SUCURSAL);



                this.rangos.sort(function(a, b){
                    if(th.select_rango.selected == "d"){

                        var a1 = parseInt(a.substring(7));
                        var a2 = parseInt(b.substring(7));//Años
                        if(a1 == a2){
                            var m1 = a.substring(3,6);
                            var m2 = b.substring(3,6);
                            if(m1 == m2){
                                var d1 = parseInt(a.substring(0,2));
                                var d2 = parseInt(b.substring(0,2));
                                return d1-d2;
                            } else {
                                if(m1 == "ene") return -1;
                                else if(m1 == "dec") return 1;
                                else if(m1 == "feb"){
                                    if(m2 == "ene") return 1;
                                    else return -1;
                                } else if (m1 == "mar"){
                                    if(m2 == "ene" || m2 == "feb") return 1;
                                    else return -1;
                                } else if (m1 == "abr"){
                                    if(m2 == "ene" || m2 == "feb" || m2 == "mar") return 1;
                                    else return -1;
                                } else if (m1 == "may"){
                                    if(m2 == "ene" || m2 == "feb" || m2 == "mar" || m2 == "abr") return 1;
                                    else return -1;
                                } else if (m1 == "jun"){
                                    if(m2 == "ene" || m2 == "feb" || m2 == "mar" || m2 == "abr" || m2 == "may") return 1;
                                    else return -1;
                                } else if (m1 == "jul"){
                                    if(m2 == "ago" || m2 == "sep" || m2 == "oct" || m2 == "nov" || m2 == "dic") return -1;
                                    else return 1;
                                } else if (m1 == "ago"){
                                    if(m2 == "sep" || m2 == "oct" || m2 == "nov" || m2 == "dic") return -1;
                                    else return 1;
                                } else if (m1 == "sep"){
                                    if(m2 == "oct" || m2 == "nov" || m2 == "dic") return -1;
                                    else return 1;
                                } else if (m1 == "oct"){
                                    if(m2 == "nov" || m2 == "dic") return -1;
                                    else return 1;
                                } else if (m1 == "nov"){
                                    if(m2 == "dic") return -1;
                                    else return 1;
                                }
                            }
                        } else return a1 - a2;
                    } else if(th.select_rango.selected == "s"){
                        var a1 = parseInt(a.substring(a.length - 2));
                        var a2 = parseInt(b.substring(b.length - 2));//Año
                        if(a1 == a2){
                            var s1 = parseInt(a.substring(0,2));
                            var s2 = parseInt(b.substring(0,2));
                            return s1-s2;
                        } else return a1 - a2;
                    } else if(th.select_rango.selected == "m"){

                        var a1 = parseInt(a.substring(a.length - 2));
                        var a2 = parseInt(b.substring(b.length - 2));//Año
                        if(a1 == a2){
                            var m1 = a.substring(0,3);
                            var m2 = b.substring(0,3);
                                if(m1 == "ene") return -1;
                                else if(m1 == "dec") return 1;
                                else if(m1 == "feb"){
                                    if(m2 == "ene") return 1;
                                    else return -1;
                                } else if (m1 == "mar"){
                                    if(m2 == "ene" || m2 == "feb") return 1;
                                    else return -1;
                                } else if (m1 == "abr"){
                                    if(m2 == "ene" || m2 == "feb" || m2 == "mar") return 1;
                                    else return -1;
                                } else if (m1 == "may"){
                                    if(m2 == "ene" || m2 == "feb" || m2 == "mar" || m2 == "abr") return 1;
                                    else return -1;
                                } else if (m1 == "jun"){
                                    if(m2 == "ene" || m2 == "feb" || m2 == "mar" || m2 == "abr" || m2 == "may") return 1;
                                    else return -1;
                                } else if (m1 == "jul"){
                                    if(m2 == "ago" || m2 == "sep" || m2 == "oct" || m2 == "nov" || m2 == "dic") return -1;
                                    else return 1;
                                } else if (m1 == "ago"){
                                    if(m2 == "sep" || m2 == "oct" || m2 == "nov" || m2 == "dic") return -1;
                                    else return 1;
                                } else if (m1 == "sep"){
                                    if(m2 == "oct" || m2 == "nov" || m2 == "dic") return -1;
                                    else return 1;
                                } else if (m1 == "oct"){
                                    if(m2 == "nov" || m2 == "dic") return -1;
                                    else return 1;
                                } else if (m1 == "nov"){
                                    if(m2 == "dic") return -1;
                                    else return 1;
                                } else return 0;
                        } else return a1 - a2;
                    }
                });
                this.valor = 0;
                this.rangosql = rangosql;
                console.log(this.rangosql);
                this.ventas_rango_tienda = ventas_rango_tienda;
                this.total_unidades_rango = total_unidades_rango;
                this.total_valor_rango = total_valor_rango;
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
                //console.log("DATOS:");
                Td=parseInt(this.ventas_rango_tienda[id_tienda][id_semana].TOTAL_RANGO_UNIDAD,10);
                // Td=10;
                 //console.log(typeof(Td));
                 //console.log(Td);
                 

                return Td;
            } catch (error) {
                //console.log(error);
                return null;
            }
        },
        obtener_total_valor_de_semana: function (id_tienda, id_semana) {
            try {
                return "$"+parseFloat(this.ventas_rango_tienda[id_tienda][id_semana].TOTAL_RANGO_VALOR).toFixed('2').toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                //console.log(error);
                return  null;
            }  
        },
        dos_decimales: function (numero){
            if(parseFloat(numero).toFixed('2').toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")==0){
                return null;
            }else{
                return "$"+parseFloat(numero).toFixed('2').toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")
            }
             
        },
        numeroATexto: function(raango){
            let th = this;
            if(th.select_rango.selected == "s" && th.rango_seleccionado == 's'){
                // var semana = parseInt(raango.substring(0,2));
                // var anio = raango.substring(raango.length -2);
                // anio = parseInt("20"+anio);
                // //Para empezar desde el domingo.
                // var sunday = new Date(anio, 0, (1 + (semana) * 7));
                // var saturday = new Date(sunday.setDate(sunday.getDate() + 7));
                // while (sunday.getDay() !== 0) {
                //     sunday.setDate(sunday.getDate() - 1);
                // }
                //Obtener inicio y fin de acuerdo a un número de semana con momentJS
                let rango = raango.split(" ");
                let anio = "20"+rango[1];
                let week = rango[0];
                let inicio = moment().year(anio).isoWeek(week).startOf("isoweek").format('DD/MM/YYYY');
                let fin = moment().year(anio).isoWeek(week).endOf("isoweek").format('DD/MM/YYYY');
                return inicio + " a " + fin;
            }
            else return raango;
        },
        init_daterange:function () {
            if ($('#date_range_picker').length == 0) {
                return;
            }

            var picker = $('#date_range_picker');
            var start = moment().subtract(1, 'months').startOf('month');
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
                    'Últimos 2 años': [moment().subtract(2, 'years').startOf('month'), moment()],                 
                }
            }, cb);

            cb(start, end, '');
            
        },

        descargaExcel: async function(){
            console.log(this.filtro);
            console.log(this.rangofechas);
            let table = document.getElementById("second_table_excel");
            TableToExcel.convert(table, {
                name: 'producto '+this.IDESC+'.xlsx',
                sheet: {
                    name: 'Ventas'
                }
            });

        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        obtenerTotalUnidad: function(rango){
            try{
                return this.total_unidades_rango[rango];
            }catch(error){
                console.log(error)
            }
        },
        obtenerTotalValor: function(rango){
            try{
                return parseFloat(this.total_valor_rango[rango]).toFixed('2').toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }catch(error){
                console.log(error)
            }
        }
    },

});
