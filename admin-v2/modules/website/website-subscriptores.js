axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
    },
    mounted: function() {
        this.obtener_subscriptores();
        $('#export_print').on('click', e => {
            e.preventDefault();
            this.table.button(0).trigger();
        });

        $('#export_copy').on('click', e => {
            e.preventDefault();
            this.table.button(1).trigger();
        });

        $('#export_excel').on('click', e => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#export_csv').on('click', e => {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table.button(4).trigger();
        });
        
        $('#datatable-subscriptores').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        obtener_subscriptores: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .get(GLOBAL_APISERVER + '/private/website/subscriptores/')
                .then(response => {
                    let subscriptores = response.data.response === "success" ? response.data.data : [];
                    //console.log(response);
                    this.table = $('#datatable-subscriptores').DataTable({
                        responsive: true,
                        data: subscriptores,

                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                            {data: 'ID'},
                            {data: 'NOMBRE'},
                            {data: 'EMAIL'},
                            {data: 'NOTAS'},
                            {data: 'FECHA_CREACION'},
                            {data: 'ID'},
                        ],
                        order: [],
                        columnDefs: [
							{
								targets: -1,
								orderable: false,
								render: function(data, type, full, meta) { 
									return `
                                    <a href="./?view=website-editar-subscriptor&menu=website-subscriptores&id=${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Editar datos del subscriptor">
                                        <i class="flaticon2-pen text-primary"></i>
                                    </a>
                                    `;
								},
							}
						],
                        
                        language: {
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostrar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron subscriptores",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                    });                    
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },    
        actualizar_tabla: async function() {
            this.table.destroy();
            await this.obtener_subscriptores();
        },
        cambiar_tab_paginacion: function () {
            $("#datatable-subscriptores_previous").trigger( "click" );
        }
    },
});