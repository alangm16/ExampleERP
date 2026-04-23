axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        table: ""
    },
    mounted:function() {
        
        this.obtener_ordenes();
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

        $('[data-toggle="tooltip"]').tooltip();
        $('#datatable-ordenes').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        obtener_ordenes: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
        	let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/compras/ordenes/')
                .then(response => {
                    let { data: ordenes = [] } = response.data;
                    this.table = $('#datatable-ordenes').DataTable({
                        responsive: true,
                        data: ordenes,
                        columns: [
                            {data: 'NOMBRE', width: "20%", className:'dt-left'},
                            {data: 'STATUS', className:'dt-left'},
                            {data: 'FACTURA', className:'dt-center', render: function(data) {
                                if(data) return `<a href="${GLOBAL_PUBLIC_REPO}/${data}" target="_blank">Ver factura</a>`;
                                return "Ninguna";
                            }},
                            {data: 'PROVEEDOR', className:'dt-center', render: function(data, type, row) {
                                return data ? data : 'Sin proveedor asignado';
                            }},
                            {data: 'FECHA_CREACION', className:'dt-center', render: function(data) {
                                return moment(data).format('DD/MM/YYYY HH:mm:ss');
                            }},
                            {data: 'ID', width: "15%", className: "dt-center", render: function(data) {
                                return `<a href="./?view=compras-orden&menu=compras-orden&id_orden=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar orden">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="./?view=compras-reporte-conciliacion-ventas&menu=compras-reporte-conciliacion-ventas&id_orden=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Reporte de ventas sobre esta compra">
                                            <i class="la la-clipboard-list icon-xl"></i>
                                        </a>
                                        `;
                            }}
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
                            infoEmpty:      "No se encontraron ordenes",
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
            this.obtener_ordenes();
        },
    },
});