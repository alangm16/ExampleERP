axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#app',
    data: {
        table: '',
    },
    async mounted () {
        await this.getProjects()

        $('#export_print').on('click', e => {
            e.preventDefault()
            this.table.button(0).trigger()
        })

        $('#export_copy').on('click', e => {
            e.preventDefault()
            this.table.button(1).trigger()
        })

        $('#export_excel').on('click', e => {
            e.preventDefault()
            this.table.button(2).trigger()
        })

        $('#export_csv').on('click', e => {
            e.preventDefault()
            this.table.button(3).trigger()
        })

        $('#export_pdf').on('click', e => {
            e.preventDefault()
            this.table.button(4).trigger()
        })

        $('#datatable-finanzas-paquetes').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip()
        })

        $('#clevercloud-loading').hide()
    },
    methods: {
        async getProjects() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            })
            await axios
                .get(`${GLOBAL_APISERVER}/private/finanzas/cobros/get_all/`)
                .then(response => {
                    let packages = response.data.response === 'success' ?
                        response.data.data.map((item) => {
                            return {
                                ...item,
                                COBRO: item.TOTAL_COBROS != null ? `${item.NUM_COBRO} de ${item.TOTAL_COBROS}` : item.NUM_COBRO,
                                MONTO: `$${item.MONTO}`,
                            }
                        })
                        : []
                    this.table = $('#datatable-finanzas-paquetes').DataTable({
                        responsive: true,
                        data: packages,

                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                            {data: 'NOMBRE_PROYECTO'},
                            {data: 'MONTO'},
                            {data: 'FECHA_COBRO'},
                            {data: 'COBRO'},
                            {data: 'STATUS'},
                            {data: 'CONCEPTO'},
                        ],
                        order: [],
                        columnDefs: [],
                        language: {
                            processing:     'Procesando...',
                            search:         'Buscar',
                            lengthMenu:     'Mostrar _MENU_ registros',
                            info:           'Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ',
                            infoEmpty:      'No se encontraron paquetes',
                            infoFiltered:   '(Se encontraron _TOTAL_ registros)',
                            infoPostFix:    '',
                            loadingRecords: 'Cargando registros',
                            zeroRecords:    'No se encontraron registros',
                            emptyTable:     'No se encontraron registros',
                            aria: {
                                sortAscending:  ':orden ascendente',
                                sortDescending: ':orden descendente'
                            }
                        },
                    })
                    KTApp.unblockPage()
                })
                .catch(function (error) {
                    console.log(error)
                    KTApp.unblockPage()
                })
        },
    },
})