axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '.vue-content',
    data: {
        // ubicacion : 1,
        tiendas:[],
        total_ventas : 0.00,
        table:"",
        vistas: []
    },
    mounted:function(){
        let th = this;
        this.init();
        this.init_daterange();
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
            $('#datatable-tiendas').hide();
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/tiendas/ventas/',
                    { params: 
                        { fecha_ini:_fecha_ini,
                            fecha_fin:_fecha_fin },
                    })
                .then(response => { 
                    let tiendas = response.data.data;
                    for(x of tiendas)
                        th.total_ventas += parseFloat(x.VENTAS_TIENDA.replace(',',''));
                    th.tiendas = tiendas;
                    // for (var i = 0; i< tiendas.length; i++) {
                    //     tiendas[i].FECHA_CREACION = tiendas[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/');
                    // }
                    
                    this.table = $('#datatable-tiendas').DataTable({
                        responsive: true,
                        data: tiendas,
                        //sDom: "t<'row'<'col-sm-7'i><'col-sm-5'p>>r",
                        pageLength: 100,
                        order: [[ 1, "asc" ]],
                        fixedColumns: true,
                        autoWidth: false,
                        dom: `<'row'<'col-sm-12 col-md-4 d-flex align-items-center mt-0' <'#total_ventas'> >>
                                <'row'<'col-sm-12'tr>>
                                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                        columns: [
                            {data: 'ID_TIENDA'},
                            {data: 'NOMBRE_TIENDA',
                            render: function(data, type, full, meta) {                                    
                            return `<div class=""><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.ID_TIENDA}">
                            ${data}
                            </a></div>`; 
                                },},
                            {data: 'TIPO_TIENDA'},
                            {data: 'CANT_TIENDA'},
                            {data: function(data,type,full,meta){return `$${data.VENTAS_TIENDA}`}},
                            // {data: 'VENTAS_TIENDA'},
                            {data: 'ID_TIENDA'}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                        //     {
                        //         extend: 'excelHtml5',
                        //         customize: function( xlsx, row ) {
                        //                var sheet = xlsx.xl.worksheets['sheet1.xml'];
                        //                 $('row c[r^="G"], row c[r^="H"]', sheet).attr( 's', 57);
                        //     },
                        // },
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
                        columnDefs: [
                            { "width": "15%", "targets": [0,2] },
                            { "class": "dt-center", "targets": [4] },       
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, row, meta) { 
                                    return `
                                    <a href="./?view=supersoya-ventas-tienda-productos&menu=supersoya-ventas-tiendas&id_tienda=${data}&fecha_ini=${_fecha_ini}&fecha_fin=${_fecha_fin}"  class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Ver productos">
                                        <i class="icon-2x text-dark-50 flaticon2-list"></i> Ver productos
                                    </a>
                                    `;
                                },
                            }
                        ],
                    });
                    if (!th.total_ventas) th.total_ventas = 0;
                    $("#total_ventas").html('<p style="margin-top:-15px"><span  class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(th.total_ventas.toFixed(2)) + '</p>');
                    $('#datatable-tiendas').show();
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
            this.total_ventas = 0;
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
            var start = moment();
            start = start.add(-1, "days");
            var end = moment();

            function cb(start, end, label) {
                var title = '';
                var range = '';

                console.log(label);

                if ((end - start) < 100 || label == '' || label == 'Ayer') {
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
                    'Ayer': [moment().add(-1, 'days'), moment()],               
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
