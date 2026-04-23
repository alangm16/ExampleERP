axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#app',
    data: {
        id_curso,
        table: '',
    },
    async mounted () {
        await this.getEvidences()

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

        $('#datatable-cursos-evidencias').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip()
        })

        $('#clevercloud-loading').hide()
    },
    methods: {
        async getEvidences() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            })
            await axios
                .get(`${GLOBAL_APISERVER}/private/cursos/evidencias_por_curso/?curso=${id_curso}`)
                .then(response => {
                    let evidences = response.data.data
                    this.table = $('#datatable-cursos-evidencias').DataTable({
                        responsive: true,
                        data: evidences,

                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                            {data: 'ID'},
                            {data: 'CLASE'},
                            {data: 'USUARIO'},
                            {data: 'FECHA_CREACION'},
                            {data: 'ARCHIVO'},
                        ],
                        order: [],
                        columnDefs: [
                            {
								targets: -1,
								orderable: false,
								render: function(data) {
									return `
                                        <a href="${GLOBAL_PUBLIC_REPO}/${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Ver evidencia" target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    `
								},
							}
                        ],
                        language: {
                            processing:     'Procesando...',
                            search:         'Buscar',
                            lengthMenu:     'Mostrar _MENU_ registros',
                            info:           'Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ',
                            infoEmpty:      'No se encontraron evidencias',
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