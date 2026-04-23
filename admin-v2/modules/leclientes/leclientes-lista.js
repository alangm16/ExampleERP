axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        clientes: [],
        table: "",
        errors_inputs: [],
        cliente_email:"",
    },
    mounted: function () {
        let th = this;
        this.carga_clientes();
        $("#kt_subheader").on("click", ".agregar-cliente", function() {
            return location.href = "./?view=leclientes-agregar&menu=leclientes-agregar";
        }); 
        $("#datatable-clientes").on("click", ".editar-cliente", function() {
            let cliente = $(this)[0];
            let id = $(cliente).attr("key");
            return location.href = `./?view=leclientes-agregar&menu=leclientes-agregar&id=${id}`;
        });
        $("#datatable-clientes").on("click", ".eliminar-cliente", function() {
            let self_input = $(this);
            let cliente = $(this)[0];
            let id = $(cliente).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El cliente ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_cliente(id);
                }
            });
        });

    },
    methods: {
        carga_clientes: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/leconsultoria/clientes-prueba/')
                .then(response => {
                    let clientes = response.data.data;
                    th.clientes = clientes;


                    this.table = $('#datatable-clientes').DataTable({
                        responsive: true,
                        data: clientes,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'TELEFONO'
                            },
                            {
                                data:'EMAIL'
                            },
                            {
                                data:'COLONIA'
                            },
                            {
                                data:'MUNICIPIO'
                            },
                            {
                                data:'ESTADO'
                            },
                            {
                                data:'CP'
                            },
                            {
                                data:'FUNCIONALIDAD'
                            },  {
                                data:'ID'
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
                            infoEmpty: "No se encontraron clientes",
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-cliente" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar cliente">
                                            <i class="fas fa-edit"></i>
                                        </a>                                      
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-cliente" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar cliente">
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
            this.carga_clientes();
        },
        eliminar_cliente: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/leconsultoria/clientes-pruebas/', put_data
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
        }

    }
});