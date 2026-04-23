axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_tab: null,
        table: "",
    },
    mounted: function() { // init
        // Valida si hay un Id
        this.id_tab = id_tab;
        this.obtener_ordenes();
                
    },
    methods: {
        obtener_ordenes: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            let status = "";
            switch(id_tab) {
                case 1:
                    status = "cancelada";
                break;
                case 2:
                    status = "pago+rechazado";
                break;
                case 3:
                    status = "pago+pendiente";
                break;
                default:
                    return toastr.error("No existe ese tipo de ordenes");
                break;
            }
            axios
                .get( GLOBAL_APISERVER + "/private/ecommerce/ordenes/?status=" + status )
                .then(response => {
                    this.crear_tabla(response.data.data);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
            },
        crear_tabla: function(ordenes) {
            this.table = $('#datatable-ordenes-canceladas').DataTable({
                responsive: true,
                data: ordenes,
                columns: [
                    {data: 'ID', width: "10%"},
                    {data: 'EMAIL'},
                    {data: 'ESTADO'},
                    {data: 'MUNICIPIO'},
                    {data: 'FECHA_CREACION'
                        // render: function (data) {
                        //     return data.split('-').reverse().join('/');
                        // }
                    },
                    {data: 'ID'},
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(_TOTAL_ registros con estos filtros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                },
                columnDefs: [
                    {
                        targets: -1,
                        orderable: false,
                        render: function(data, type, row, meta) { 
                            return `<a href="./?view=ecommerce-orden-detalles&menu=ecommerce-ordenes&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Detalles">
                            <i class="far fa-list-alt"></i>
                            </a>
                            `;
                        },
                    }
                ],
            });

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
            $('[data-toggle="tooltip"]').tooltip();
        },
    }
});