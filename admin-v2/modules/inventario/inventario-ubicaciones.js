axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
       ubicacion: {},
       ubicacion_opcion_guardado: ""
    },
    mounted:function() {
        let th = this;
        this.obtener_ubicaciones();

        $('#export_print').on('click', (e) => {
            e.preventDefault();
            this.table.button(0).trigger();
        });

        $('#export_copy').on('click', (e) => {
            e.preventDefault();
            this.table.button(1).trigger();
        });

        $('#export_excel').on('click', (e) => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#export_csv').on('click', (e) => {
            e.preventDefault();
            thisis.table.button(3).trigger();
        });

        $('#export_pdf').on('click', (e) => {
            e.preventDefault();
            this.table.button(4).trigger();
        });

        $('#datatable-ubicaciones').on("click", ".editar-ubicacion", function() {
            let self_input = $(this);
            let ubicacion = $(this)[0];
            let id = $(ubicacion).attr("key");
            th.show_modal_ubicacion('editar', id);
        });

        $('#datatable-ubicaciones').on("click", ".eliminar", function() {
            let self_input = $(this);
            let eliminar = $(this)[0];
            let id = $(eliminar).attr("key");
            th.confirmar_eliminacion(id);
        });
    },
    methods: {
        confirmar_eliminacion: function(_id){
            let th = this;
            Swal.fire({
                title: 'Advertencia',
                text: "Esta opción es irreversible, ¿Estás seguro?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí',
                cancelButtonText: 'Cancelar'
              }).then((result) => {
                if (result.isConfirmed) {
                  th.eliminar_ubicacion(_id);
                }
              })
        },
        eliminar_ubicacion: function(_id){
            let put_data = {
                ID: _id, 
                ACTIVO: 0,
            }
            axios
                .put(GLOBAL_APISERVER + "/private/inventario/eliminar_ubicacion/", put_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    this.actualizar_tabla();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_ubicaciones: function() {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'primary',
              message: 'Processing...'
            });
            axios
                .get( GLOBAL_APISERVER + "/private/inventario/ubicaciones/")
                .then(response => {
                    //console.log(response);
                    let { data: ubicaciones = [] } = response.data;
                    this.table = $('#datatable-ubicaciones').DataTable({
                        responsive: true,
                        data: ubicaciones,
                        columns: [
                            {data: 'NOMBRE'},
                            {data: 'DIRECCION'},
                            {data: 'TIPO'},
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
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-ubicacion" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar ubicacion">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a  class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                            `;
                                },
                            }
                        ],
                    });
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-ubicaciones').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        show_modal_ubicacion: function (_op, _id) {
            if (_op == "insertar") {
                this.ubicacion = { TIPO: "" };
                $("#modal-nueva-ubicacion-label").html("Nueva ubicación");
                this.ubicacion_opcion_guardado = "insertar";
            }
            else if (_op == "editar") {
                $("#modal-nueva-ubicacion-label").html("Editar ubicación");
                this.obtener_ubicacion(_id);
                this.ubicacion_opcion_guardado = "editar";
            }
            $("#modal-nueva-ubicacion").modal("show");
        },
        obtener_ubicacion: function (_id) {
            axios
                .get(GLOBAL_APISERVER + "/private/inventario/ubicacion/?ubicacion="+_id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.ubicacion = response.data.data;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_ubicacion: function() {
            if (this.ubicacion_opcion_guardado == "insertar") {
                this.insertar_ubicacion();
            }
            else if (this.ubicacion_opcion_guardado == "editar") {
                this.editar_ubicacion();
            }
        },
        insertar_ubicacion: function () {
            if(!this.ubicacion.NOMBRE) return toastr.error("Escribe un nombre");
            axios
                .post(GLOBAL_APISERVER + "/private/inventario/ubicacion/", this.ubicacion)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-ubicacion").modal("hide");
                    this.actualizar_tabla();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        editar_ubicacion: function () {
            if(!this.ubicacion.NOMBRE) return toastr.error("Escribe un nombre");
            axios
                .put(GLOBAL_APISERVER + "/private/inventario/ubicacion/", this.ubicacion)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-ubicacion").modal("hide");
                    this.actualizar_tabla();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_ubicaciones();
        }
    },
});