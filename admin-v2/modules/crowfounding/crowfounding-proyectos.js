axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
    },
    mounted:function() {
        this.obtener_proyectos();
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
        $('#datatable-proyectos').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        obtener_proyectos: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/crowfounding/proyectos/')
                .then(response => {
                    let productos = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-proyectos').DataTable({
                        responsive: true,
                        data: productos,
                        columnDefs: [
                            { responsivePriority: 10001, targets: 8 },
                            { responsivePriority: 10002, targets: 7 },
                            { responsivePriority: 10003, targets: 9 },
                        ],
                        columns: [
                            {data: 'IMAGEN_PRINCIPAL', width:"50%", render: function(data) {
                                if(!data){
                                    return '<div class="symbol symbol-150 flex-shrink-0"><img src="./assets/media/clever/no-image.png" alt="Sin imágen" style="max-width: 250px"></div>';
                                }
                                else{
                                    return `<div class="symbol"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen" style="max-width: 250px"></div>`;
                                }
                            }},
                            {data: 'NOMBRE',  width:"50%", className:"dt-left", render: function(data) {
                                if(data.length > 35){
                                    return data.substring(0,35);
                                }
                                else{
                                    return data;
                                }
                            }},
                            {data: 'PERMALINK',  width:"30%", className:"dt-left"},
                            {data: 'INVERSION_TOTAL', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                            {data: 'CAPITAL_RECAUDADO'},
                            {data: 'INVERSIONISTAS_ENLISTADOS'},
                            {data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                return `
                                <a href="./?view=crowfounding-editar-proyecto&menu=crowfounding-proyectos&id=${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Editar proyecto">
                                    <i class="flaticon2-pen text-primary"></i>
                                </a>
                                `;
                            }},
                            {data: 'ID'},
                            {data: 'DESCRIPCION'},
                            {data: 'CARACTERISTICAS'},
                            {data: 'PLAZO_ESTIMADO'},
                            {data: 'ACTUALIZACIONES'},
                            {data: 'COMENTARIOS'},
                            {data: 'ACTIVO', className: "dt-left"}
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
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron productos",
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
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_productos();
        },
        cambiar_tab_paginacion: function () {
            $("#datatable-proyectos_previous").trigger( "click" );
        }
    },
});