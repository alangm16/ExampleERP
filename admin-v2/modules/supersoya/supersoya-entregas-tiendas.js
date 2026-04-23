axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        tiendas: [],
        select_tienda: null,
        flag_busqueda: null,
        fecha_ini: '',
        fecha_fin: '',
        ordenes: []
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        await this.init_daterange();
        let th = this;
        await this.obtener_tiendas();
        this.$nextTick(() => {
            $('#select-tiendas').select2({
                placeholder: 'Elige una tienda',
                allowClear: true
            });
            $('#select-tiendas').on("change", function (e) { 
                th.select_tienda = $(this).val();
                if(!$(this).val()) {
                    th.ordenes = [];
                    th.flag_busqueda = false;
                }
            });
            KTApp.unblock('#card_body');
        });

        this.cambiarNombreTitulo();
    },
    methods: {
        obtener_tiendas: async function() {
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/tiendas_filtro_odc_entregadas/")
            .then(response => {
                //console.log(response);
                this.tiendas = response.data.data;
            }).catch(error => {
                console.log(error);
                this.tiendas = [];
            })
        },
        init_daterange:function () {
            if ($('#date_range_picker').length == 0) {
                return;
            }

            var picker = $('#date_range_picker');
            var start = moment().subtract(29, 'days');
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
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);

            cb(start, end, '');
        },
        obtenerOrdenesTienda: async function(){
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
            let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
            this.fecha_ini = fecha_ini;
            this.fecha_fin = fecha_fin;
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/odc_entregadas/tienda_desglose_em/?tienda="+this.select_tienda+"&fi="+fecha_ini+"&ff="+fecha_fin)
            .then(response => {
                console.log(response);
                this.ordenes = response.data.data;
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
    },

});
