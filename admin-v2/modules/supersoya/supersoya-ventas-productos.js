axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '.vue-content',
    data: {        
        productos:[],
        table:"",
        vistas: []
    },
    mounted:function(){
        let th = this;
        this.init_daterange();
        this.get_productos();
        $('#datatable-productos').on( 'draw.dt', function () {
            $('#datatable-productos [data-toggle="tooltip"]').tooltip();
        });
        this.cambiarNombreTitulo();
    },
    methods: {
        get_productos:function() {
            let th = this;
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            console.log({_fecha_ini,
                _fecha_fin});
            let params = {
                fecha_ini: `${_fecha_ini} 00:00:00`,
                fecha_fin: `${_fecha_fin} 23:59:59`}
            $('#datatable-productos').hide();
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/productos/ventas/',{ params })
                .then(response => { 
                    let {data: productos = [] } = response.data;
                    this.table = $('#datatable-productos').DataTable({
                        responsive: true,
                        data: productos,
                        sDom: "t<'row'<'col-sm-7'i><'col-sm-5'p>>r",
                        pageLength: 100,
                        order: [[ 3, "desc" ]],
                        autoWidth: false,
                        columns: [
                            {data: 'ID_PRODUCTO', className: "dt-center"},
                            {data: 'NOMBRE_PRODUCTO',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-producto&menu=supersoya-productos&iclave=${full.ID_PRODUCTO}">
                                ${data}
                                </a></div>`; 
                            }, className: "dt-center"},
                            {data: 'TIPO_EMPAQUE', className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.PRECIO_UNITARIO}`}, className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.COSTO}`}, className: "dt-center"},
                            {data: 'VENTAS_UNIDAD', className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.VENTAS_PRODUCTO}`}, className: "dt-center"},
                            //{data: 'ID_PRODUCTO'}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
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
                        // columnDefs: [
                        //     { "width": "15%", "targets": [0,2] },
                        //     { "class": "dt-center", "targets": [4] },       
                        //     {
                        //         targets: -1,
                        //         orderable: false,
                        //         render: function(data, type, row, meta) { 
                        //             return `
                        //             <a href="./?view=supersoya-kardex&menu=supersoya-producto&iclave=${data}"  class="btn btn-sm btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Ver producto">
                        //                 <i class="icon-2x flaticon2-list"></i>
                        //             </a>
                        //             `;
                        //         },
                        //     }
                        // ],           
                    });
                    $('#datatable-productos').show();
                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });
                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });
                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });
                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });
                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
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
            this.get_productos();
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
                    'Último día': [moment().add(-1, 'days'), moment().add(-1, 'days')],
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
                locale: {
                    "customRangeLabel": "Definir rango",
                }
            }, cb);

            cb(start, end, '');
        },
        cambiarNombreTitulo: function(){
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");

            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim()+' - '+ "Fechas utilizadas: " + "de " + _fecha_ini + " a " + _fecha_fin;
        }
    },

});
