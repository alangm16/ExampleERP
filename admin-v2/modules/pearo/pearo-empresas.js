axios.defaults.headers.common['token'] = GLOBAL_TOKEN; 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; 

var app = new Vue({
    el: '#vue-content',
    data: {
        clientes: [],
        table: "",
        errors_inputs: [],
        cliente_a_agregar: {}, 
        op_nuevo_cliente: 'nuevo'
    },
    mounted: function () {
        let th = this;
        this.carga_clientes();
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
        this.cambiarNombreTitulo();
    },
    methods: {
        carga_clientes: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/clientes/')
                .then(response => {
                    let clientes = response.data.data;
                    th.clientes = clientes;
                    console.log("clientes",th.clientes);
                    this.table = $('#datatable-clientes').DataTable({
                        responsive: true,
                        data: clientes,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE',
                                render: function(data, type, full, meta){
                                    return `<div class="text-left"><a href="./?view=pearo-crear-empresa&menu=pearo-crear-empresa&id_empresa=${full.ID}">${data}</a></div>`;
                                }
                            },
                            {
                                data: 'RAZON_SOCIAL'
                            },
                            {
                                data: 'NOMBRE_EMPRESA'
                            },
                            {
                                data: 'GIRO_EMPRESA'
                            },
                            {
                                data: 'TAMANO_EMPRESA'
                            },
                            {
                                data: 'DIRECCION_EMPRESA'
                            },
                            {
                                data: 'NOMBRE_CONTACTO'
                            },
                            {
                                data: 'PUESTO_CONTACTO'
                            },
                            {
                                data: 'EMAIL_CONTACTO'
                            },
                            {
                                data: 'TELEFONO_CONTACTO'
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
                                return `<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-cliente" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar cliente">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar cliente
                                </a>
                                <a href="./?view=pearo-empresa-vacantes&menu=pearo-empresas&id_empresa=${data}" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Ver vacantes">
                                <i class="icon text-dark-50 fas fa-clipboard"></i>Ver vacantes
                                </a>`;
                            },
                        }],
                        pageLength: 100,
                        "lengthChange": false,
                        dom: 'lrtip'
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
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        eliminar_cliente: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/pearo/cliente/', put_data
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
                                location.reload();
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
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});