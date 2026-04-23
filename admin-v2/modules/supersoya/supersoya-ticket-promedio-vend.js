axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        tclave,
        tnombre: '',
        id_tienda: '',
        vistas: [],
        dias: [],
        ventas: [],
        existenDias: false,
        fechafin: 0,
        fechainicio: 0
    },
    mounted: async function() {
        let th = this; 
        if(tclave) {
            this.id_tienda = tclave;
        }
        await this.getNombreTienda();
        await this.init_daterange();
        this.cambiarNombreTitulo();
        this.getModulos();
        //await this.getVentas();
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
        init_daterange:function () {
            if ($('#date_range_picker').length == 0) {
                return;
            }

            var picker = $('#date_range_picker');
            var start = moment().subtract(7, 'days');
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
        getVentas: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.existenDias = false;
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            this.fechainicio = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            this.fechafin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_ventas_vendedor/tienda_rango_fechas/?tienda="+this.id_tienda+"&fi="+_fecha_ini+"&ff="+_fecha_fin)
            .then(response => {
                //console.log(response);
                this.dias = response.data.dias;
                this.dias.forEach(fecha => {
                    fecha.FECHA = fecha.FECHA.split("-").reverse().join("-");
                });
                this.ventas = response.data.VENTAS;
                if(this.dias.length > 0){
                    this.existenDias = true;
                }
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        descargarExcel: async function(){
            let table = document.getElementById("second_table_excel");
            TableToExcel.convert(table, {
                name: 'Ventas por vendedor '+this.tnombre+'.xlsx',
                sheet: {
                    name: this.tnombre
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
