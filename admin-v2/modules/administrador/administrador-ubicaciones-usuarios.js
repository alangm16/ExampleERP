axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        ubicaciones: [],
        op_ubicacion: "",
        usuario: { NOMBRE: "" }
    },
    mounted:function() {
        let th = this;
        this.obtener_usuarios();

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

        $('#datatable-usuarios').on("click", ".editar-permisos-ubicacion", async function() {
            let self_input = $(this);
            let ubicacion = $(this)[0];
            let id = $(ubicacion).attr("key");
            await th.obtener_permisos_ubicacion(id);
            $("#modal-permisos-a-ubicacion").modal("show");
        });
    },
    methods: {
        obtener_usuarios: function() {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'primary',
              message: 'Procesando...'
            });
            axios
                .get( GLOBAL_APISERVER + "/private/administrador/usuarios/")
                .then(response => {
                    let { data: usuarios = [] } = response.data;
                    this.table = $('#datatable-usuarios').DataTable({
                        responsive: true,
                        data: usuarios,
                        columns: [
                            {data: 'NOMBRE'},
                            {data: 'USUARIO'},
                            {data: 'EMAIL'},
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
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-permisos-ubicacion" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar permisos a ubicación">
                                                <i class="fas fa-user-shield"></i>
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
        obtener_usuario: function(_id) {
            axios
                .get( GLOBAL_APISERVER + "/private/administrador/usuario/?id=" + _id)
                .then(response => { 
                    console.log(response);
                    let { data: usuario = {} } = response.data;
                    this.usuario.NOMBRE = usuario.NOMBRE;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_permisos_ubicacion: async function (_id) {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'primary',
              message: 'Procesando...'
            });

            let res_usuario = await axios.get(GLOBAL_APISERVER + "/private/administrador/usuario/?id=" + _id);
            let { data: usuario = {} } = res_usuario.data;
            this.usuario = usuario;

            let res_ubicaciones = await axios.get(GLOBAL_APISERVER + "/private/inventario/ubicaciones/");
            let { data: ubicaciones = [] } = res_ubicaciones.data;
            
            let res_permisos_usuario = await axios.get(GLOBAL_APISERVER + "/private/administrador/permisos_ubicaciones_usuario/?usuario=" + _id);
            let { data: permisos = [] } = res_permisos_usuario.data;

            for (const permiso of permisos) {
                if(permiso.ID_UBICACION && permiso.ID_USUARIO) {
                    let index = ubicaciones.findIndex((ubicacion) => ubicacion.ID === permiso.ID_UBICACION);
                    if(index >= 0) ubicaciones[index].CHECKED = true;
                }
            }

            this.ubicaciones = ubicaciones;
            
            this.$nextTick(() => {
               KTApp.unblockPage();
            });
        },
        switch_ubicaciones: function(id_ubicacion, event) {
            let checked = event.target.checked;
            let data = {
                ID_USUARIO: this.usuario.ID,
                ID_UBICACION: id_ubicacion
            }
            if(checked) {
                this.insertar_ubicacion(data);
            }else {
                this.eliminar_ubicacion(data);
            }
        },
        insertar_ubicacion: function (data) {
            axios
                .post(GLOBAL_APISERVER + "/private/administrador/permiso_ubicacion_usuario/", data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                })
                .catch(error => {
                    console.log(error);
                });
        },
        eliminar_ubicacion: function (data) {
            axios
                .delete(GLOBAL_APISERVER + "/private/administrador/permiso_ubicacion_usuario/", { data: data })
                .then(response => {
                    if(response.data.response === "error") return toastr.error("Algo salio mal");
                    toastr.success("Correcto");
                })
                .catch(error => {
                    console.log(error);
                });
        },
        actualizar_tabla: function() {
            this.table.destroy();
        }
    },
});