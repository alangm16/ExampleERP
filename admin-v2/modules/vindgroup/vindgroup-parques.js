axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        parques: [],
        table: "",
        errors_inputs: [],
        etapas_opciones: ["Fase de construcción", "O&M"],
    },
    mounted: function () {
        let th = this;
        this.carga_parques();
        $("#datatable-parques").on("click", ".eliminar-parque", function() {
            let self_input = $(this);
            let proyecto = $(this)[0];
            let id = $(proyecto).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El parque ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    console.log(id);
                    th.eliminar_parque(id);

                    console.log("oaaa");
                }
            });
        });    
    },
    methods: {
        eliminar_parque: function(id) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .put(GLOBAL_APISERVER + '/private/vindgroup/parque_eliminar/?id=' + id)
                .then(response => {
                    console.log(response);
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "Parque eliminado",
                            text: "El parque ha sido eliminado",
                            icon: "success",
                            confirmButtonText: "Aceptar",
                            confirmButtonColor: "2B78C0",
                        }).then(function(result) {
                            th.actualizar_tabla();
                        });
                    } else if(response.data.response === "existe") {
                        Swal.fire({
                            title: "Error",
                            text: "El parque no ha sido eliminado tiene proyectos asociados",
                            icon: "error",
                            confirmButtonText: "Aceptar",
                            confirmButtonColor: "2B78C0",
                        }).then(function(result) {
                            th.actualizar_tabla();
                        }
                        );
                    }
                    else {
                        Swal.fire({
                            title: "Error",
                            text: "El parque no ha sido eliminado",
                            icon: "error",
                            confirmButtonText: "Aceptar",
                            confirmButtonColor: "2B78C0",
                        }).then(function(result) {
                            th.actualizar_tabla();
                        }
                        );
                    }
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                }
                )
        },
        carga_parques: function () {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/parques/') 
                .then(response => {
                    let parques = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-parques').DataTable({
                        responsive: true,
                        data: parques,
                        columns: [
                            { data: 'ID' },
                            { data: 'PARQUE', className:"dt-left" , render: function(data) {
                                if(data.length > 40){
                                    return data.substring(0,40) + "...";
                                }
                                else{
                                    return data;
                                }
                            }},
                            { data: 'MODALIDAD' },
                            { data: 'UBICACION', className:"dt-left" },
                            { data: 'DESARROLLADOR_INVERSIONISTA' },
                            { data: 'FABRICANTE' },
                            { data: 'MODELO_DE_TURBINA' },
                            { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                return `<a href="./?view=vindgroup-editar-parque&menu=vindgroup-parques&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar parque">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-parque" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar parque">
                                            <i class="fas fa-trash"></i>
                                        </a>`; }
                            },
                            { data: 'CONSTRUCCION' },
                            { data: 'COD' },
                            { data: 'ESTADO' },
                            { data: 'CAPACIDAD_MW' },
                            { data: 'AEROGENERADORES' },
                            { data: 'STATUS' },
                            { data: 'ACRONIMO' }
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
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron parques",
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
                        pageLength: 50,
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-parques').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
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
            this.carga_parques();
        },
    },
   
});