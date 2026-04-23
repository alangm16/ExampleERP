axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        usuarios: [],
        cliente: "",        
        table: "",
        errors_inputs: [],
        usuario_a_agregar: {}, 
        op_nuevo_usuario: 'nuevo',
        id_cliente: ""        
    },
    mounted: function () {
        let th = this; 
        this.id_cliente = id;        
        this.obtener_cliente(id);
        this.cargar_usuarios();
        $("#kt_subheader").on("click", ".agregar-usuario", function() {
            th.show_modal_nuevo_usuario(0);
        });
        $("#datatable-usuarios").on("click", ".editar-usuario", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_usuario(id);
        });
        $("#datatable-usuarios").on("click", ".eliminar-usuario", function() {
            let self_input = $(this);
            let usuario = $(this)[0];
            let id = $(usuario).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El usuario ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_usuario(id);
                }
            });
        });
        // boton_editar_producto
    },
    methods: {
        obtener_cliente: function(id_cliente) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/cliente/?id="+id_cliente)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE_CONTACTO} = response.data.data[0];                                        
                    this.cliente = NOMBRE_CONTACTO;                      
                })
                .catch(error => {
                    console.log(error);
                });
        },
        cargar_usuarios: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/usuarios/cliente/?cliente='+this.id_cliente)
                .then(response => {
                    let usuarios = response.data.data;
                    th.usuarios = usuarios;
                    console.log(usuarios);

                    this.table = $('#datatable-usuarios').DataTable({
                        responsive: true,
                        data: usuarios,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'APELLIDOS'
                            },
                            {
                                data: 'PUESTO'
                            },
                            {
                                data: 'EMAIL'
                            },
                             {
                                data: 'TELEFONO'
                            },
                            {
                                data: 'ID'
                            }
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                        ],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron usuarios",
                            infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix: "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No hay datos disponibles",
                            aria: {
                                sortAscending: ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        columnDefs: [{
                            targets: -1,
                            orderable: false,
                            render: function (data, type, full, meta) {
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-usuario" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar usuario">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-usuario" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar usuario">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            `;
                            },
                        }],
                        footerCallback: function (row, data, start, end, display) {

                            var column = 2;
                            var api = this.api(),
                                data;

                            // Remove the formatting to get integer data for summation
                            var intVal = function (i) {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };

                            // Total over all pages
                            var total = api.column(column).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Total over this page
                            var pageTotal = api.column(column, {
                                page: 'current'
                            }).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Update footer
                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
                            );
                        },
                    });


                    $('#export_print').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function (e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla: function () {
            this.table.destroy();
            this.cargar_usuarios();
        },
        show_modal_nuevo_usuario: function(id_usuario) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if (id_usuario != 0) {
                $("#modal-usuario-label").html("Editar usuario");
                $("#modal-usuario").modal("show");
                this.op_nuevo_usuario = "existente";
                this.obtener_usuario(id_usuario);
            } else {
                $("#modal-usuario-label").html("Agregar usuario");
                $("#modal-usuario").modal("show");
                this.op_nuevo_usuario = "nuevo";
                $("#txtNombre").val("");
                $("#txtUbi").val("");
                $("#txtCosto").val("");
                $("#txtSKU").val("");
                this.usuario_a_agregar = {};
            }
            KTApp.unblockPage();
        },
        obtener_usuario: function(id_usuario) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/usuarios/datos/id/?id="+id_usuario)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE, APELLIDOS, EMAIL, TELEFONO , PUESTO} = response.data.data[0];
                    $("#txtNombre").val(NOMBRE);
                    $("#txtAp").val(APELLIDOS);
                    $("#txtE-mail").val(EMAIL);
                    $("#txtTel").val(TELEFONO);
                    $("#txtPuesto").val(PUESTO);
                    this.usuario_a_agregar.ID = ID;
                    this.usuario_a_agregar.NOMBRE = NOMBRE;
                    this.usuario_a_agregar.APELLIDOS = APELLIDOS;
                    this.usuario_a_agregar.EMAIL = EMAIL;
                    this.usuario_a_agregar.TELEFONO = TELEFONO;
                    this.usuario_a_agregar.PUESTO = PUESTO;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_usuario: function() {
            if(!this.usuario_a_agregar.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.usuario_a_agregar.APELLIDOS) return toastr.error("Escribe los apellidos");
            if(!this.usuario_a_agregar.EMAIL) return toastr.error("Escribe un e-mail");
            if(!this.usuario_a_agregar.TELEFONO) return toastr.error("Escribe el teléfono");
            if(!this.usuario_a_agregar.PUESTO) return toastr.error("Escribe el puesto del usuario");

            if(this.op_nuevo_usuario === "existente") {
                let post_data = {
                    ID: this.usuario_a_agregar.ID,
                    NOMBRE: this.usuario_a_agregar.NOMBRE,
                    APELLIDOS: this.usuario_a_agregar.APELLIDOS,
                    EMAIL: this.usuario_a_agregar.EMAIL,
                    TELEFONO: this.usuario_a_agregar.TELEFONO,
                    PUESTO: this.usuario_a_agregar.PUESTO
                }
                axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/update/usuario/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Usuario editado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
            else if(this.op_nuevo_usuario === "nuevo") {
                console.log("HOLA");
                let post_data = {
                    ID_CLIENTE: this.id_cliente,
                    NOMBRE: this.usuario_a_agregar.NOMBRE,
                    APELLIDOS: this.usuario_a_agregar.APELLIDOS,
                    EMAIL: this.usuario_a_agregar.EMAIL,
                    TELEFONO: this.usuario_a_agregar.TELEFONO,
                    PUESTO: this.usuario_a_agregar.PUESTO
                }
                console.log(post_data);
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/insert/usuario/cliente/", post_data)
                    .then(response => {
                        console.log(response);
                        if (response.data.response === "error") {
                            return toastr.error(response.data.message);
                            console.log(response);
                        } else if (response.data.response === "warning") {
                            Swal.fire({
                                title: response.data.message,
                                showDenyButton: true,
                                showCancelButton: true,
                                confirmButtonText: `Si`,
                                cancelButtonText: `No, regresar`,
                                icon: 'warning',
                            }).then((result) => {
                                /* Read more about isConfirmed, isDenied below */
                                if (result.isConfirmed) {
                                    post_data.CHECK = true;
                                    axios
                                        .post(GLOBAL_APISERVER + "/private/vindgroup/insert/usuario/cliente/", post_data)
                                        .then(response => {
                                            console.log(response);
                                            if (response.data.response === "error") {
                                                return toastr.error(response.data.message);
                                            } else if (response.data.response === "warning") {
                                                return toastr.warning(response.data.message);
                                            } else {
                                                Swal.fire("Excelente!", "Usuario agregado", "success");
                                                location.reload();
                                            }
                                        })
                                        .catch(error => {
                                            console.log(error);
                                        });
                                } else if (result.isDenied) {
                                    Swal.fire("Cambios no guardados", "", "info");
                                }
                            }
                            )
                        } else {
                            Swal.fire("Excelente!", "Usuario agregado", "success");
                            location.reload();
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
        },
        eliminar_usuario: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/delete/usuario/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Usuario eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                //th.opciones(opcion);
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                }) 
                .catch(function(error){
                    console.log(error);
                });
        }

    },
});