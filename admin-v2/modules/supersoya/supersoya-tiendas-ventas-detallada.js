axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        checkFiltro: 'unidad',
        tiendas: [],
        dias: [],
        diasRest: [],
        sumatorias: [],
        existenElementos: false,
        vistas: [],
        select_rango: {selected : "d"},
        valor: 0,
        contador: 0,

    },
    mounted:async function(){
        //console.log("Ok Vue");
        await this.init_daterange();
        await this.getCantidades();
        this.cambiarNombreTitulo();
    },
    methods: {
        getCantidades: async function(){
            this.tiendas = [];
            this.dias = [];
            this.sumatorias = [];
            this.diasRest = [];
            this.contador = 0;
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th= this;
            if(this.select_rango.selected == "") { KTApp.unblockPage(); return toastr.error("Selecciona un rango."); }

            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/totales/cantidad_tienda/detallada/?fi="+_fecha_ini+"&ff="+_fecha_fin+"&rango="+th.select_rango.selected)
            .then(response => {
                console.log(response.data.data);
                this.tiendas = response.data.data.TIENDAS;
                this.dias = response.data.data.DIAS;
                this.sumatorias = response.data.data.SUMATORIAS;
                let diasArr = response.data.data.DIAS;
                if(this.dias.length > 0){
                    this.existenElementos = true;
                }else{
                    this.existenElementos = false;
                }
                let arrTiendas = [];
                if(th.select_rango.selected == "d"){
                    for(let i = 0; i < this.tiendas.length; i++){
                        arrTiendas.push(this.tiendas[i].TCLAVE);
                    }
                    for(let i = 0; i < this.dias.length; i++){
                        let diaFormat = this.dias[i].ATMFECHA.split("-").reverse().join("-");
                        this.dias[i].ATMFECHA = diaFormat;
                    }
                    for(let i = 0; i < diasArr.length; i++){
                        if(diasArr[i].CANTIDADES.length < this.tiendas.length){
                            let addCant = this.tiendas.length - Number(diasArr[i].CANTIDADES.length);
                            switch(addCant){
                                case 1:
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                break;
                                case 2:
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                break;
                                case 3:
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                break;
                                case 4:
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                break;
                                case 5:
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                    diasArr[i].CANTIDADES.push({TOTAL_CANTIDAD: 0, TOTAL_PRECIO: 0});
                                break;
                            }
                        }
                    }
                    this.getDiasMes(_fecha_ini, _fecha_fin);
                }
                this.valor = 0;
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        init_daterange:function () {
            if ($('#date_range_picker').length == 0) {
                return;
            }

            var picker = $('#date_range_picker');
            var start = moment().startOf('month');
            var end = moment().endOf('month');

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
                    range = start.format('MMM D') + ' a ' + end.format('MMM D');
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
                    'Hoy': [moment(), moment()],
                    'Último día': [moment().add(-1, 'days'), moment().add(-1,'days')],
                    'Esta semana': [moment().startOf('week'), moment().endOf('week')],
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    'Este año': [moment().startOf('year'), moment().endOf('year')],
                },
                locale: {
                    "customRangeLabel": "Definir rango",
                }
            }, cb);

            cb(start, end, '');
        },
        obtener_valor_sumatorias: function(type){
            try{
                if(type == "valor"){
                    return (Number(this.sumatorias[0].TOTAL_TOTALES_PRECIO).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }else if(type == "cantidad"){
                    return (Number(this.sumatorias[0].TOTAL_TOTALES_CANTIDAD).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }
              } catch (error){
                  return 0;
              }
        },
        obtener_unidad_tienda: function(indext){
            try{
                Td=(Number(this.tiendas[indext].TOTALES[0].TOTAL_TOTAL_CANTIDAD).toFixed(0)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                if (Td==0){
                    return "";
                }else{
                    return Td;
                }
            } catch (error){
                return "";
              }
        },
        obtener_valor_tienda: function(indext){
            try{
                return "$"+(Number(this.tiendas[indext].TOTALES[0].TOTAL_TOTAL_PRECIO).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
              } catch (error){
                return "";
              }
        },
        obtener_unidad_tienda_en_rango: function(index_tienda, index_dia){
            if(index_tienda == 0){
                this.contador = 0;
            }
            try{
                var leido = this.dias[index_dia].CANTIDADES[index_tienda - this.contador].TCLAVE;
                var actual = this.tiendas[index_tienda].TCLAVE;
                if(leido == actual){
                    return this.dias[index_dia].CANTIDADES[index_tienda - this.contador].TOTAL_CANTIDAD;
                }
                else{
                    this.contador ++;
                    return "" ;
                }
            }catch(error) {return 0;}
        },
        obtener_valor_tienda_en_rango: function(index_tienda, index_dia){
            if(index_tienda == 0){
                this.contador = 0;
            }
            try{
            var leido = this.dias[index_dia].CANTIDADES[index_tienda - this.contador].TCLAVE;
            var actual = this.tiendas[index_tienda].TCLAVE;
            if(leido == actual){
                return this.dias[index_dia].CANTIDADES[index_tienda - this.contador].TOTAL_PRECIO;
            }
            else{
                this.contador ++;
                return 0;
            }
            }catch(error) {return 0;}
        },
        obtener_total_total_precio : function(indexd){
            if(this.select_rango.selected == 'd'){
                return dia.TOTAL_DIA[0].TOTAL_TOTAL_PRECIO;
            } else dia.TOTAL_DIA[indexd].TOTAL_TOTAL_PRECIO;
        },
        obtener_total_total_cantidad : function(indexd){
            if(this.select_rango.selected == 'd'){
                return dia.TOTAL_DIA[0].TOTAL_TOTAL_CANTIDAD;
            } else dia.TOTAL_DIA[indexd].TOTAL_TOTAL_CANTIDAD;
        },
        obtener_sumatoria_dia_proyeccion: function(index, type){
            try{
                if(type == "valor"){
                    let suma = 0;
                    for(let i = 0; i < this.diasRest[index].TOTALES.length; i++){
                        suma += this.diasRest[index].TOTALES[i].PRECIO_S_FORM;
                    }
                    return (Number(suma).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }else if(type == "cantidad"){
                    let suma = 0;
                    for(let i = 0; i < this.diasRest[index].TOTALES.length; i++){
                        suma += this.diasRest[index].TOTALES[i].UNIDAD_S_FORM;
                    }
                    return (Number(suma).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }
              } catch (error){
                  return 0;
              }
        },
        descargaExcel: function(){
            let table = document.getElementById("main_table");
            TableToExcel.convert(table, {
                name: 'Historial_ventas_tienda_detallada.xlsx',
                sheet: {
                    name: 'Ventas detallada'
                }
            });
        },
        getDiasMes: function(inicio, fin){
            if(inicio == moment().startOf('month').format("YYYY-MM-DD") && fin == moment().endOf('month').format("YYYY-MM-DD")){
                //console.log("Se eligió este mes");
                let diasRest = [];
                let today = moment();
                let number_today = Number(moment().add(-1, 'days').format("D"));
                let number_day_last = Number(moment().endOf('month').format('D'));
                let lastDay = moment().endOf('month');
                while(today.isSameOrBefore(lastDay)){
                    diasRest.push({ATMFECHA: today.format('DD-MM-YYYY')});
                    today.add(1, 'days');
                }
                for(let i = 0; i < diasRest.length; i++){
                    diasRest[i].TOTAL_UNIDAD = (Number(Number(this.sumatorias[0].TOTAL_TOTALES_CANTIDAD / number_today) * number_day_last).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    diasRest[i].TOTAL_VALOR = (Number(Number(this.sumatorias[0].TOTAL_TOTALES_PRECIO / number_today) * number_day_last).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    let valores = [];
                    for(let j = 0; j < this.tiendas.length; j++){
                        valores.push({UNIDAD: (Number(Number(this.tiendas[j].TOTALES[0].TOTAL_TOTAL_CANTIDAD / number_today) * number_day_last).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","),PRECIO: (Number(Number(this.tiendas[j].TOTALES[0].TOTAL_TOTAL_PRECIO / number_today) * number_day_last).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","),UNIDAD_S_FORM: (Number(this.tiendas[j].TOTALES[0].TOTAL_TOTAL_CANTIDAD / number_today) * number_day_last),PRECIO_S_FORM: (Number(this.tiendas[j].TOTALES[0].TOTAL_TOTAL_PRECIO / number_today) * number_day_last)});
                    }
                    diasRest[i].TOTALES = valores;
                }
                this.diasRest = diasRest;
            }else{
                //console.log("No se eligió este mes");
                this.diasRest = [];
            }
        },
        numeroATexto: function(numero, year){
            let th = this;
            if(this.select_rango.selected == "s"){
                if(this.valor == 1 || this.valor == 0){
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
                this.valor = 1;
                return sunday.toLocaleDateString("mx-MX") + " a " + saturday.toLocaleDateString("mx-MX");
            }
            } else if( this.select_rango.selected == "m"){
                if(this.valor == 2 || this.valor == 0){
                numero = parseInt(numero);
                const date = new Date();
                date.setMonth(numero - 1);
                this.valor = 2;
                var mes = date.toLocaleString('mx-MX', {month: 'long',});
                var Mes = mes.charAt(0).toUpperCase() + mes.slice(1);
                return Mes;
                }
            } else if(this.select_rango.selected == "a"){
                if(this.valor == 3 || this.valor == 0){
                numero = parseInt(numero);
                this.valor = 3;
                return numero;
                }
            } else if(th.select_rango.selected == "d"){
                this.valor = 4;
                return numero.charAt(0).toUpperCase() + numero.slice(1);
            }
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});