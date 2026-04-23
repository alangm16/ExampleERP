axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        checkFiltro: 'unidad',
        tiendas: [],
        existenElementos: false,
        vistas: []
    },
    mounted: async function(){
        //console.log("Ok Vue");
        await this.init_daterange();
        //await this.getValores();
        this.cambiarNombreTitulo();
    },
    methods: {
        getValores: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/totales/cantidad_costo_por/tienda/?fi="+_fecha_ini+"&ff="+_fecha_fin)
            .then(response => {
                //console.log(response);
                let tiendas = response.data.data.TIENDAS;
                //console.log(tiendas);
                let tiendasIdx = Object.keys(tiendas);
                for(const i of tiendasIdx){
                    //Validaciones si algún producto está en cero
                    if(tiendas[i].DEVOLUCIONES[0].DEV_C_IMP == null) tiendas[i].DEVOLUCIONES[0].DEV_C_IMP = 0;
                    if(tiendas[i].DEVOLUCIONES[0].DEV_IEPS == null) tiendas[i].DEVOLUCIONES[0].DEV_IEPS = 0;
                    if(tiendas[i].DEVOLUCIONES[0].DEV_S_IMP == null) tiendas[i].DEVOLUCIONES[0].DEV_S_IMP = 0;
                    if(tiendas[i].DEVOLUCIONES[0].DEV_IVA == null) tiendas[i].DEVOLUCIONES[0].DEV_IVA = 0;
                    if(tiendas[i].VENTAS[0].IEPS == null) tiendas[i].VENTAS[0].IEPS = 0;
                    if(tiendas[i].VENTAS[0].IVA == null) tiendas[i].VENTAS[0].IVA = 0;
                    if(tiendas[i].VENTAS[0].TICKET_PROM == null) tiendas[i].VENTAS[0].TICKET_PROM = 0;
                    if(tiendas[i].VENTAS[0].VENTA_C_IMP == null) tiendas[i].VENTAS[0].VENTA_C_IMP = 0;
                    if(tiendas[i].UNIDADESVEND[0].UNIDADES_VENDIDAS == null) tiendas[i].UNIDADESVEND[0].UNIDADES_VENDIDAS = 0;
                    let venta_sin_imp = Number(tiendas[i].VENTAS[0].VENTA_S_IMP);
                    let dev_s_imp = Number(tiendas[i].DEVOLUCIONES[0].DEV_S_IMP);
                    let costo = Number(tiendas[i].COSTO[0].COSTO);
                    let venta_neta = venta_sin_imp - dev_s_imp;
                    let utilidad = venta_sin_imp - costo;
                    let margen = (utilidad * 100) / venta_sin_imp;                    
                    tiendas[i].VENTAS[0].VENTA_S_IMP = venta_sin_imp.toLocaleString('en-US');
                    tiendas[i].DEVOLUCIONES[0].DEV_S_IMP = dev_s_imp.toLocaleString('en-US');
                    tiendas[i].COSTO[0].COSTO = costo.toLocaleString('en-US');
                    tiendas[i].VENTA_NETA = venta_neta.toLocaleString('en-US');
                    tiendas[i].UTILIDAD = utilidad.toLocaleString('en-US');
                    tiendas[i].MARGEN = margen.toLocaleString('en-US');                    
                    if(tiendas[i].MARGEN == "NaN") tiendas[i].MARGEN = 0;
                }
                this.tiendas = tiendas;
                this.existenElementos = true;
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
        descargaExcel: async function(){
            let table = document.getElementById("excel_table");
            TableToExcel.convert(table, {
                name: 'Historial_ventas_tienda.xlsx',
                sheet: {
                    name: 'Ventas por tienda'
                }
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});