axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        empresas: [],
        op_ubicacion: "",
        usuario: { NOMBRE: "" },
        permisos: [],
        disabledPermisos: []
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

        $('#datatable-usuarios').on("click", ".editar-permisos-empresa", async function() {
            let self_input = $(this);
            let empresa = $(this)[0];
            let id = $(empresa).attr("key");
            await th.obtener_permisos_empresa(id);
            $("#modal-permisos-a-empresa").modal("show");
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
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-permisos-empresa" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar permisos a empresa">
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
        obtener_permisos_empresa: async function (_id) {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'primary',
              message: 'Procesando...'
            });

            await this.get_usuario(_id);
            await this.get_permisos(_id);
            await this.get_empresas();
            
            this.$nextTick(() => {
               KTApp.unblockPage();
            });
        },
        switch_empresas: async function(id_empresa, event) {
            let checked = event.target.checked;
            let data = {
                ID_USUARIO: this.usuario.ID,
                ID_EMPRESA: id_empresa
            }
            
            let registroExistente = this.permisos.find(permiso => {
                return permiso.ID_EMPRESA === data.ID_EMPRESA;
            });
        
            if (checked) {
                if (!registroExistente) {
                    // console.log("Inserción");
                    // No existe un registro, llamamos a la función de inserción
                    await this.insertar_empresa(data);
                } else {
                    // console.log("Actualiza a 1");
                    // Si ya existe un registro activo, activa el permiso seleccionado
                    await this.actualiza_empresa(data);
                }
            } else {
                // console.log("Actualiza a 0");
                // Si se desactiva un permiso, llamamos a la función de actualización
                await this.actualiza_empresa(data);
            }

            // Se actualizan los datos con los nuevos permisos actualizados.
            await this.get_permisos(this.usuario.ID);
            
            // Se actualizan los datos de las empresas.
            await this.get_empresas();
        },
        insertar_empresa: async function (data) {
            await axios
                .post(GLOBAL_APISERVER + "/private/administrador/permisos_empresa_usuario/", data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.error);
                    toastr.success(response.data.message);
                })
                .catch(error => {
                    console.log(error);
                });
        },
        actualiza_empresa: async function (data) {
            await axios
                .put(GLOBAL_APISERVER + "/private/administrador/permisos_empresa_usuario/", data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.error);
                    toastr.success(response.data.message);
                })
                .catch(error => {
                    console.log(error);
                });
        },
        get_usuario: async function (id) {
            let res_usuario = await axios.get(GLOBAL_APISERVER + "/private/administrador/usuario/?id=" + id);
            let { data: usuario = {} } = res_usuario.data;
            this.usuario = usuario;
        },
        get_permisos: async function (id) {
            let res_permisos_usuario = await axios.get(GLOBAL_APISERVER + "/private/administrador/permisos_empresa_usuario/?usuario=" + id);
            let { data: permisos = [] } = res_permisos_usuario.data;
            this.permisos = permisos;
        },
        get_empresas: async function () {
            let res_empresas = await axios.get(GLOBAL_APISERVER + "/private/buzzmexico/empresas/");
            let { data: empresas = [] } = res_empresas.data;
            
            await this.filtrar_empresas(empresas);
        },
        filtrar_empresas: async function (empresas) {
            for (const permiso of this.permisos) {
                if(permiso.ID_EMPRESA && permiso.ID_USUARIO) {
                    let index = empresas.findIndex((empresa) => {
                        // Filtración por ID y por archivado.
                        return empresa.ID === permiso.ID_EMPRESA && permiso.ARCHIVADO == 1;
                    });
                    if(index >= 0) empresas[index].CHECKED = true;
                }
            }

            this.empresas = empresas;
        },
        actualizar_tabla: function() {
            this.table.destroy();
        }
    },
});