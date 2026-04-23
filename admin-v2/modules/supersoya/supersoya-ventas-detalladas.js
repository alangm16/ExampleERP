axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        tclave,
        tnombre: '',
        id_tienda: '',
        checkFiltro: 'unidad',
        valores: [],
        dias: [],
        sumatorias: [],
        diasRest: [],
        existenElementos: false,
        existenDias: false,
        vistas: [],
        vendedores: [],
        prueba: false,
        fechainicio: 0,
        fechafin: 0,
        proyeccion: {}
    },
    mounted: async function() {
        let th = this; 
        if(tclave) {
            this.id_tienda = tclave;
        }
        await this.getNombreTienda();
        await this.init_daterange();
        //await this.getCantidades();
        this.cambiarNombreTitulo();
    },
    methods: {
        getNombreTienda: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/tienda_nombre/with_id/?id="+this.id_tienda)
            .then(response => {
                this.tnombre = response.data[0].TNOMBRE;
            }).catch(error => {
                console.log(error);
            });
        },
        getCantidades: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.fechainicio = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            this.fechafin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            console.log(this.fechafin);
            console.log(this.fechainicio);
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/total/cantidad_costo_single/tienda/?fi="+_fecha_ini+"&ff="+_fecha_fin+"&id_t="+this.id_tienda)
            .then(response => {
                let valores = response.data.data;
                console.log(valores);
                if(valores.DEVOLUCIONES[0].DEV_C_IMP == null) valores.DEVOLUCIONES[0].DEV_C_IMP = 0;
                if(valores.DEVOLUCIONES[0].DEV_S_IMP == null) valores.DEVOLUCIONES[0].DEV_S_IMP = 0;
                if(valores.DEVOLUCIONES[0].DEV_IEPS == null) valores.DEVOLUCIONES[0].DEV_IEPS = 0;
                if(valores.DEVOLUCIONES[0].DEV_IVA == null) valores.DEVOLUCIONES[0].DEV_IVA = 0;
                if(valores.VENTAS[0].IEPS == null) valores.VENTAS[0].IEPS = 0;
                if(valores.VENTAS[0].IVA == null) valores.VENTAS[0].IVA = 0;
                if(valores.VENTAS[0].TICKET_PROM == null) valores.VENTAS[0].TICKET_PROM = 0;
                if(valores.VENTAS[0].VENTA_C_IMP == null) valores.VENTAS[0].VENTA_C_IMP = 0;
                let venta_sin_imp = Number(valores.VENTAS[0].VENTA_S_IMP);
                let dev_s_imp = Number(valores.DEVOLUCIONES[0].DEV_S_IMP);
                let costo = Number(valores.COSTO[0].COSTO);
                let venta_neta = venta_sin_imp - dev_s_imp;
                let utilidad = venta_sin_imp - costo;
                let margen = (utilidad * 100) / venta_sin_imp;
                valores.VENTAS[0].VENTA_S_IMP = (Number(venta_sin_imp).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                valores.DEVOLUCIONES[0].DEV_S_IMP = (Number(dev_s_imp).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                valores.COSTO[0].COSTO = (Number(costo).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                valores.VENTA_NETA = (Number(venta_neta).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                valores.UTILIDAD = (Number(utilidad).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                valores.MARGEN = (Number(margen).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                if(valores.MARGEN == "NaN") valores.MARGEN = 0;
                this.valores = valores;
                this.vendedores = valores.VENDEDORES;
                this.existenElementos = true;
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
            await this.getCantidadesDetallada(_fecha_ini, _fecha_fin);
        },
        getCantidadesDetallada: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.fechainicio = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            this.fechafin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            console.log(this.fechafin);
            console.log(this.fechainicio);
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/total/cantidad_costo_single/tienda/detallada/?fi="+_fecha_ini+"&ff="+_fecha_fin+"&id_t="+this.id_tienda)
            .then(response => {
                //console.log(response);
                this.sumatorias = response.data.data.SUMATORIAS;
                this.dias = response.data.data.DIAS;
                for(let i = 0; i < this.dias.length; i++){
                    let diaFormat = this.dias[i].ATMFECHA.split("-").reverse().join("-");
                    this.dias[i].ATMFECHA = diaFormat;
                }
                this.existenDias = true;
                this.getDiasMes(_fecha_ini, _fecha_fin);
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
            },
             cb);

            cb(start, end, '');
            console.log("dias",this.dias);
        },
        getDataValues: function(header){
            try{
                switch(header){
                    case 'venta_c_imp':
                        return this.valores.VENTAS[0].VENTA_C_IMP;
                        break;
                    case 'ieps':
                        return this.valores.VENTAS[0].IEPS;
                        break;
                    case 'iva':
                        return this.valores.VENTAS[0].IVA;
                        break;
                    case 'venta_s_imp':
                        return this.valores.VENTAS[0].VENTA_S_IMP;
                        break;
                    case 'dev_c_imp':
                        return this.valores.DEVOLUCIONES[0].DEV_C_IMP;
                        break;
                    case 'dev_ieps':
                        return this.valores.DEVOLUCIONES[0].DEV_IEPS;
                        break;    
                    case 'dev_iva':
                        return this.valores.DEVOLUCIONES[0].DEV_IVA;
                        break;
                    case 'dev_s_imp':
                        return this.valores.DEVOLUCIONES[0].DEV_S_IMP;
                        break;
                    case 'venta_neta':
                        return this.valores.VENTA_NETA;
                        break;
                    case 'costo':
                        return this.valores.COSTO[0].COSTO;
                        break;
                    case 'utilidad':
                        return this.valores.UTILIDAD;
                        break;
                    case 'margen':
                        return this.valores.MARGEN;
                        break;
                    case 'trans':
                        return this.valores.VENTAS[0].MOVIMIENTOS;
                        break;
                    case 'ticket_prom':
                        return this.valores.VENTAS[0].TICKET_PROM;
                        break;
                }
            }catch(error){
                return 0;
            }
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
                    valores.push({UNIDAD: (Number(Number(this.sumatorias[0].TOTAL_TOTALES_CANTIDAD / number_today) * number_day_last).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","),PRECIO: (Number(Number(this.sumatorias[0].TOTAL_TOTALES_PRECIO / number_today) * number_day_last).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","),UNIDAD_S_FORM: (Number(this.sumatorias[0].TOTAL_TOTALES_CANTIDAD / number_today) * number_day_last),PRECIO_S_FORM: (Number(this.sumatorias[0].TOTAL_TOTALES_PRECIO / number_today) * number_day_last)});
                    diasRest[i].TOTALES = valores;
                }
                this.proyeccion = diasRest[0].TOTALES[0];
                this.diasRest = diasRest;
            }else{
                //console.log("No se eligió este mes");
                this.diasRest = [];
            }
        },
        descargaExcel: async function(){
            let table = document.getElementById("both_tables_excel");
            TableToExcel.convert(table, {
                name: 'Ventas '+this.tnombre+'.xlsx',
                sheet: {
                    name: this.tnombre
                }
            });
            console.log("dias",this.dias);
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});
