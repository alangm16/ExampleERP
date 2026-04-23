axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '.vue-content',
    data: {
        // ubicacion : 1,
        tiendas:[],
        table:"",
        tienda:"",
    },
    mounted:function(){
        let th = this;
        this.init();
        this.init_daterange();
        this.escucharSelect();
        this.get_tiendas();
        $('#datatable-tiendas').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        this.cambiarNombreTitulo();
    },
    methods: {
        init:function(){
            console.log("ok VUE");
            // $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false });
        },
        get_tiendas:function() {
        	let th = this;
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            var _id_tienda = global_id_tienda;
            const barra = $('#filter_type').val();
            console.log($('#filter_type').val());
            $('#datatable-tiendas').hide();
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/tienda/productos/',
                    { params: 
                        { fecha_ini:_fecha_ini,
                            fecha_fin:_fecha_fin,
                            id_tienda:_id_tienda,
                            barra },
                    })
                .then(response => { 
                    let tiendas = response.data.data;
                    th.tienda = response.data.nombre_tienda;
                    th.tiendas = tiendas
                                     // for (var i = 0; i< tiendas.length; i++) {
                    //     tiendas[i].FECHA_CREACION = tiendas[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/');
                    // }
                    
                    this.table = $('#datatable-tiendas').DataTable({
                        responsive: true,
                        data: tiendas,
                        sDom: "t<'row'<'col-sm-7'i><'col-sm-5'p>>r",
                        pageLength: 100,
                        order: [[ 2, "desc" ]],
                        fixedColumns: true,
                        autoWidth: false,
                        columns: [
                            {data: 'ID_PRODUCTO', className: "dt-center"},
                            {data: 'NOMBRE_PRODUCTO',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-producto&menu=supersoya-productos&iclave=${full.ID_PRODUCTO}" target="_blank">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: function(data,type,full,meta){
                                return `$${data.VENTAS_PRODUCTO}`
                            }, className: "dt-center"},
                            {data: 'VENTAS_UNIDAD', className: "dt-center"},
                            {data: 'TIPO', className: "dt-center"},
                        ],
                        language: {
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando del _START_ al _END_ de _TOTAL_ registros en total.",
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
                    $('#datatable-tiendas').show();
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.get_tiendas();
        },
        ver_productos:function () {
            alert("ok");
        },
        init_daterange:function () {
            if ($('#date_range_picker').length == 0) {
                return;
            }

            var picker = $('#date_range_picker');
            var start = moment().subtract(29, 'days');
            if (global_fecha_ini != "") {
                start = moment(global_fecha_ini, 'YYYY-MM-DD')
            }
            var end = moment();
            if (global_fecha_fin != "") {
                end = moment(global_fecha_fin, 'YYYY-MM-DD')
            }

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
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        escucharSelect: function(){
            let ths = this;
            $(document).ready(function(){
                $("#filter_type").change(function(){
                    ths.table.destroy();
                    ths.get_tiendas();
                    // alert($('#filter_type').val());
                });
            });
        }
    },

});
