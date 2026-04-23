axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data: {
		table: "",
		vistaNuevoLote: true,
		lotes: [],
        lotes_estatus: [],
        select_estatus: {selected: ''}
	},
	created: function() {
        this.obtener_estatus_lotes();
		this.obtener_lotes();
	},
	mounted: function () {
		let th = this;
  		// Checked Active
        $('#datatable-lotes').on("click", ".eliminar-lote", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("loteId");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El lote ya no aparecera en la tabla de lotes",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminarlo!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.eliminar_lote(id);
                    }
                });
  		});
	},
	methods: {
        crear_tabla: function (lotes) {
            let th = this;
            this.table = $('#datatable-lotes').DataTable({
                responsive: true,
                data: lotes,
                columns: [
                    {data: 'NOMBRE'},
                    {data: 'MANZANA'},
                    {data: 'LOTE'},
                    {data: 'AREA_M2'},
                    {data: 'SECCION'},
                    {data: 'ESTATUS'},
                    {data: 'ID'}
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
                    infoEmpty:      "No se encontraron lotes",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros de lotes",
                    emptyTable:     "No se encontraron lotes",
                            /*aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }*/
                },
                columnDefs: [
                {
                    targets: -1,
                    orderable: false,
                    className: "dt-center",
                    render: function(data, type, row, meta) { 
                        return `
                            <a href="./?view=ubari-lote&menu=ubari-lote&id_lote=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar lote">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 eliminar-lote" loteId="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar lote">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            ${row["ESTATUS"] === "disponible" ? `<a href="./?view=ubari-cotizar-lote&menu=ubari-cotizar-lote&id_lote=${data}" class="btn btn-link-info btn-hover-link-info btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Cotizar lote">
                                <i class="la la-file-invoice-dollar"></i>
                                </a> <a href="./?view=ubari-expediente-lote&menu=ubari-expediente-lote&id_lote=${data}" class="btn btn-link-warning btn-hover-link-warning btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Reservar">
                                <i class="far fa-calendar-check"></i>
                            </a>` : ''}
                            ${row["ESTATUS"] === "reservado" ? `    
                            <a href="./?view=ubari-expediente-lote&menu=ubari-expediente-lote&id_lote=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Ver expediente">
                                <i class="far fa-file-archive"></i>
                            </a>
                            ` : ''} 
                        `;
                    },
                },
                {
                    targets: -2,
                    render: function(data, type, full, meta) {
                        var status = {
                            "vendido": {'title': 'vendido', 'class': ' label-light-danger'},
                            "disponible": {'title': 'disponible', 'class': ' label-light-success'},
                            "reservado": {'title': 'reservado', 'class': ' label-light-warning'},
                            "pagos": {'title': 'pagos', 'class': ' label-light-primary'},
                        };
                        if (typeof status[data] === 'undefined') {
                            return data;
                        }
                        return '<span class="label label-lg font-weight-bold' + status[data].class + ' label-inline">' + status[data].title + '</span>';
                    },
                },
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
                th.table.button(3).trigger();
            });

            $('#export_pdf').on('click', function(e) {
                e.preventDefault();
                th.table.button(4).trigger();
            });
            $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-lotes').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
            });
        },
		obtener_lotes: function() {
			let th = this;
			axios
                .get(GLOBAL_APISERVER + '/private/ubari/lotes/')
                .then(response => {
                	if(!response.data) return;
                    let lotes = response.data.data;                	
                    this.crear_tabla(lotes);
                })
                .catch(e => {
                	console.log(e);
                });
		},
        obtener_estatus_lotes: function () {
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/lotes/estatus/')
            .then(response => {
                this.lotes_estatus = response.data.data;
            })
            .catch(error => {
                console.log(error);
            })
        },
		eliminar_lote: function (id_lote) {
			axios
                .delete(GLOBAL_APISERVER + '/private/ubari/lote/?id_lote='+id_lote)
                .then(response => {
                    if(response.data.response === "success") {
                        Swal.fire("Eliminado!", "El lote fue eliminado", "success");
                        this.actualizar_tabla();
                    }else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                });
		},
        actualizar_tabla: async function() {
            await this.table.destroy();
            await this.obtener_lotes();
        },
        filtrar_lotes: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });

            axios
                .get(GLOBAL_APISERVER + '/private/ubari/lotes/buscar/?estatus='+this.select_estatus.selected)
                .then(response => {
                    this.table.destroy();
                    this.crear_tabla(response.data.data)
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                })
	    }
    }
});