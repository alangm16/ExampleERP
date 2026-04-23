axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_tab: null,
        table: "",
        recoger: 0,
        id_instancia: null, 
        tipo_ecommerce: null
    },
    mounted: function() { // init
        // Valida si hay un Id
        this.id_tab = id_tab;
        this.checar_tipo_ecommerce();
        this.recoger_tienda();
        this.obtener_ordenes();
        this.obtener_id_instancia();
        
                
    },
    methods: {
        checar_tipo_ecommerce: async function() {
            let response = await axios.get(GLOBAL_APISERVER + "/private/ecommerce/check_btb/");
            this.tipo_ecommerce = response.data.data[0].KEY;
        },
        obtener_ordenes: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            let status = "";
            switch(id_tab) {
                case 1:
                    status = "creada";
                break;
                case 2:
                    status = "pagada";
                break;
                case 3:
                    status = "preparando+envío";
                break;
                case 4:
                    status = "enviada";
                break;
                case 5:
                    status = "entregada";
                break;
                case 6:
                    status = "cancelada";
                break;
                case 7:
                    status = "pago+rechazado";
                break;
                case 8:
                    status = "pago+pendiente";
                break;
                case 9:
                    status = "recoger+en+tienda";
                break;
                case 10:
                    status = "revision";
                break;
                case 11:
                    status = "pendientepago";
                break;
                default:
                    return toastr.error("No existe ese tipo de ordenes");
                break;
            }
            axios
                .get( GLOBAL_APISERVER + "/private/ecommerce/ordenes/?status=" + status )
                .then(response => {
                    //console.log(response)
                    this.crear_tabla(response.data.data);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        recoger_tienda: function() {
            axios
                .get( GLOBAL_APISERVER + '/private/ecommerce/recoger/')
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return;
                    this.recoger = response.data.recoger;
                })
                .catch(error => {
                    console.log(error);
                }); 
        },
        crear_tabla: function(ordenes) {
            this.table = $('#datatable-ordenes').DataTable({
                responsive: true,
                data: ordenes,
                columns: [
                    {data: 'ID', width: "10%"},
                    {data: 'EMAIL'},
                    {data: 'RECOGER_TIENDA',
                        render: function (data) {
                            if (data == 1) {
                                return '<span class="label label-lg label-primary label-inline">Recoger</span>';
                            } else {
                                return '<span class="label label-lg label-success label-inline">Envío</span>';
                            }
                        },
                    },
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
                        targets: 2,
                        visible: (id_tab === 3 && this.recoger === 1)
                    },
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
        obtener_id_instancia: async function() {
            let response = await axios.get(GLOBAL_APISERVER + "/private/ecommerce/id_instancia/");
            this.id_instancia = response.data.data;
            console.log(this.id_instancia);
        },
    }
});