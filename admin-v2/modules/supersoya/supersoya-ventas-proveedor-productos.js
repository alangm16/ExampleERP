axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '.vue-content',
    data: {
        table:"",
        proveedor: "",
        vistas: []
    },
    mounted: function() {
        this.init_daterange();
        this.get_proveedores();
        $('#datatable-proveedores').on( 'draw.dt', function () {
            $('#datatable-proveedores [data-toggle="tooltip"]').tooltip();
        });
        this.getModulos();
    },
    methods: {
        get_proveedores:function() {
        	let th = this;
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            var _id_proveedor = global_id_proveedor;
            $('#datatable-proveedores').hide();
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/proveedor/productos/',
                    { params: 
                        { fecha_ini:_fecha_ini,
                            fecha_fin:_fecha_fin,
                            id_proveedor:_id_proveedor },
                    })
                .then(response => { 
                    let { data: proveedores = [] } = response.data;
                    let { nombre_proveedor: proveedor = "" } = response.data;
                    this.proveedor = proveedor;
                    this.table = $('#datatable-proveedores').DataTable({
                        responsive: true,
                        data: proveedores,
                        sDom: "t<'row'<'col-sm-7'i><'col-sm-5'p>>r",
                        pageLength: 50,
                        order: [[ 2, "desc" ]],
                        fixedColumns: true,
                        autoWidth: false,
                        columns: [
                            {data: 'ID_PRODUCTO'},
                            {data: 'NOMBRE_PRODUCTO'},
                            {data: 'UNIDAD_PRODUCTO'},
                            {data: 'VENTAS_PRODUCTO'},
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
                        columnDefs: [
                            { "width": "15%", "targets": [0,2] },
                            // { "class": "dt-center", "targets": [4] },      
                            // {
                            //     targets: -1,
                            //     orderable: false,
                            //     render: function(data, type, row, meta) { 
                            //         return `
                            //         <a href="./?view=supersoya-tienda-producto&menu=supersoya-tiendas&id_tienda=${data}&fecha_ini=${_fecha_ini}&fecha_fin=${_fecha_fin}"  class="btn btn-sm btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Ver productos">
                            //             <i class="icon-2x flaticon2-list"></i>
                            //         </a>
                            //         `;
                            //     },
                            // }
                        ],
                    });
                    $('#datatable-proveedores').show();
                    $('[data-toggle="tooltip"]').tooltip();
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.get_proveedores();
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
        getModulos: function(){
            axios.get(GLOBAL_APISERVER + "/private/usuarios/permisos/")
            .then(response => {
                let vistasNew = [];
                vistasNew.push(response.data.data[2].MODULO_VISTAS[0]);
                vistasNew.push(response.data.data[2].MODULO_VISTAS[1]);
                vistasNew.push(response.data.data[2].MODULO_VISTAS[2]);
                this.vistas = vistasNew;
            }).catch(error => {
                console.log(error);
            });
        }
    },

});
