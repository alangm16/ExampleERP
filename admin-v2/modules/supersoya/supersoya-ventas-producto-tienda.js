axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        // ubicacion : 1,
        table: "",
        tienda: {},
        producto: {},
        productos: []
    },
    mounted: async function() {
        this.init_daterange();
        $('#datatable-productos').on( 'draw.dt', function () {
            $('#datatable-productos [data-toggle="tooltip"]').tooltip();
        });
        if(global_id_tienda) await this.obtener_tienda();
        if(global_id_producto) await this.obtener_producto();
        if(global_id_tienda && global_id_producto)  {
            this.table = $('#datatable-productos').DataTable({
                responsive: true,
                data: this.productos,
                sDom: "t<'row'<'col-sm-7'i><'col-sm-5'p>>r",
                pageLength: 20,
                order: [[ 2, "desc" ]],
                autoWidth: false,
                columns: [
                    {data: 'NUM_TICKET'},
                    {data: 'CANTIDAD_PRODUCTO'},
                    {data: 'TOTAL_VENTA'},
                    {data: 'FECHA_VENTA'}
                ],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron ventas",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros de venta",
                    emptyTable:     "No hay registros disponibles",
                    aria: {
                        sortAscending:  ":Orden ascendente",
                        sortDescending: ":Orden descendente"
                    }
                },
            });
            await this.actualiza_tabla();
        }
    },
    methods: {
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
        obtener_tienda: async function () {
            try {
                let params = { id_tienda: global_id_tienda };
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/tienda/`, { params });
                let { data: tienda = {} } = response.data;
                this.tienda = tienda;
            } catch (error) {
                console.log(error);
            }
        },
        obtener_producto: async function () {
            try {
                let params = { ICLAVE: global_id_producto };
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/producto/`, { params });
                let { data: producto = {} } = response;
                this.producto = producto;
            } catch (error) {
                console.log(error);
            }
        },
        obtener_ventas_por_producto_tienda: async function() {
            try {
                var fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
                var fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
                let params = {
                    fecha_ini, fecha_fin, 
                    id_producto: this.producto.ID_PRODUCTO, id_tienda: this.tienda.ID_TIENDA
                }
                let response = await axios.get(GLOBAL_APISERVER + '/private/supersoya/producto/tienda/ventas/', { params })
                let { data: productos = [] } = response.data;
                this.productos = productos;
            } catch (error) {
                console.log(error);
            }
        },
        actualiza_tabla: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            await this.table.clear();
            await this.obtener_ventas_por_producto_tienda();
            await this.table.rows.add(this.productos);
            await this.table.draw();
            KTApp.unblockPage();
        },
    },

});
