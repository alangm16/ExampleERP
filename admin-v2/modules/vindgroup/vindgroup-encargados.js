axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        encargados: [],
        table: "",
        errors_inputs: [],
        infoActualizar: {},
        op_cliente_selected: {selected: null},
        clientes: [],
    },
    mounted: function () {
        let th = this;
        this.carga_encargados();
        this.obtener_clientes();
        $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-encargados').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
        });
        $("#datatable-encargados").on("click", ".editar-encargado", function() {
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.obtenerEncargadoInfo(id);
        });
        $("#datatable-encargados").on("click", ".eliminar-encargado", function() {
            let self_input = $(this);
            let cliente = $(this)[0];
            let id = $(cliente).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El encargado ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_encargado(id);
                }
            });
        });

    },
    methods: {
        obtener_clientes: async function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/clientes/'
                )
            .then(response => {
                this.clientes = response.data.data;
                /* aqui iba el evento */
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        carga_encargados: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + "/private/vindgroup/obtener/todos/encargados/proyectos/")
                .then(response => {
                    let encargados = response.data.data;
                    th.encargados = encargados;


                    this.table = $('#datatable-encargados').DataTable({
                        responsive: true,
                        data: encargados,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'PUESTO'
                            },
                            {
                                data: 'TELEFONO'
                            },
                            {
                                data: 'EMAIL'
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
                        pageLength: 50,
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron encargados",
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-encargado" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar encargado">
                                            <i class="fas fa-edit"></i>
                                        </a>                                     
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-encargado" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar encargado">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                            `;
                                // return `
                                // <form method='POST' action="./?view=golfhub-gestor-clientes&menu=golfhub-gestor-clientes">
                                //     <input name="id_curso" value="${data}" hidden>
                                //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                //        <i class="la la-edit" ></i>
                                //     </button>
                                // </form>
                                // `;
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
            this.carga_encargados();
        },
        eliminar_cliente: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/cliente/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Cliente eliminado",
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
        },
        obtenerEncargadoInfo: function(id){
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener/encargado_info/espec/?id="+id)
            .then(response => {
                console.log(response);
                this.infoActualizar = response.data.data[0];
                
                this.abrirModalEditar();
            }).catch(error => {
                console.log(error);
            });
        },
        abrirModalEditar: function(){
            $("#modal-editar-encargado").modal("show");
        },
        editarUsuario: function(){
            let put_data = {
                ID: this.infoActualizar.ID,
                NOMBRE: this.infoActualizar.NOMBRE,
                PUESTO: this.infoActualizar.PUESTO,
                TELEFONO: this.infoActualizar.TELEFONO,
                EMAIL: this.infoActualizar.EMAIL,
                ID_CLIENTE: this.infoActualizar.ID_CLIENTE
            };
            axios.put(GLOBAL_APISERVER + "/private/vindgroup/update/encargado/info/", put_data)
            .then(response => {
                if (response.data.error) {
                    Swal.fire({
                        title: "Algo salió mal",
                        text: response.data.mensaje,
                        icon: "error",
                        comfirmButtonText: "Ok"
                    })
                } else {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Encargado actualizado con éxito",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            location.reload();
                        }else{
                            location.reload();   
                        }
                    });
                }
            }).catch(error => {
                console.log(error);
            });
        },
        eliminar_encargado: function(id){
            axios.put(GLOBAL_APISERVER + "/private/vindgroup/delete/encargado/?id="+id)
            .then(response => {
                if(response.data.response === "success"){
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Encargado eliminado correctamente",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then((result) => {
                        if (result.isConfirmed) 
                            location.reload();
                    })
                }
                else {
                    toastr.error(response.data.message);
                }
            }).catch(error => {
                console.log(error);
            });
        }
    }
});