axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
    },
    mounted: function() {
        this.obtenerClientes();
        $("#datatable-clientes").on("click", ".archivar-cliente", function() {
            let id = $(this).attr("key");
            Swal.fire({
                text: "¿Está seguro de archivar este cliente?",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, archivar'
              }).then((result) => {
                if (result.isConfirmed) {
                    app.archivarCliente(id);
                }
              });
        });

        $('#export_excel').on('click', e => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#datatable-clientes').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        obtenerClientes: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .get(GLOBAL_APISERVER + '/private/finanzas/clientes/no_borrados/')
                .then(response => {
                    let clientes = response.data.response === "success" ? response.data.data : [];
                    //console.log(response);
                    this.table = $('#datatable-clientes').DataTable({
                        responsive: true,
                        data: clientes,
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                            {data: 'ID'},
                            {data: 'NOMBRE_CLIENTE'},
                            {data: 'ID'}, //botones
                        ],
                        order: [],
                        columnDefs: [
							{
								targets: -1,
								orderable: false,
								render: function(data, _type, _full, _meta) { 
									return `
                                    <a href="./?view=finanzas-editar-cliente&menu=finanzas-clientes&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar datos del cliente">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a class="btn btn-link-danger btn-hover-link-primary btn-sm btn-icon mr-2 archivar-cliente" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Archivar cliente">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    `;
								},
                                className: 'dt-right'
							}
						],
                        
                        language: {
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostrar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron clientes",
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

        archivarCliente : async function(id) {
            console.log(`${GLOBAL_APISERVER}/private/finanzas/cliente/?id=${id}`);
            await axios
                .delete(`${GLOBAL_APISERVER}/private/finanzas/cliente/?id=${id}`)
                .then(response => {
                    if(response.data.response === "success") {
                        Swal.fire("¡Excelente!", "Cliente archivado", "success");
                        this.actualizarTabla();
                    }else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },


        actualizarTabla: async function() {
            this.table.destroy();
            await this.obtenerClientes();
        },
        cambiarTabPaginacion: function () {
            $("#datatable-clientes_previous").trigger( "click" );
        }
    },
});