axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proyect: {},
        vistaNuevoProyecto: true,
        nombre: "",
        id: "",
        materiales: [],
        materiales_not_in_project: [],
        op_material: {selected: ''}, // agregar material de los que ya existen
        table: "",
    },
    mounted:function() {
        let th = this;
        if(id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
            this.obtener_proyecto();
            this.carga_materiales();
            this.obtener_materiales_not_in_project();
        }
        this.obtener_proyecto_f();
        $("#datatable-materiales").on("click", ".remover-material", function() {
            let self_input = $(this);
            let material = $(this)[0];
            let id_mat = $(material).attr("key");
            Swal.fire({
                title: "¿Estás seguro de removerlo?",
                text: "El material ya no estará en este proyecto",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo removerlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.remover_material(id_mat);
                }
            });
        });
    },
    methods: {
        obtener_proyecto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + id
                )
            .then(response => {
                let proyecto = response.data.data[0];
                this.nombre = proyecto.NOMBRE;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_proyecto_f:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id )
            .then(response => {
                console.log(response);
              /*   console.log(response.data); */
                this.proyect = response.data.data[0];
                this.tecnicos_f = response.data.TECNICOS;
                this.acreditado=response.data.ACREDITADO;
                this.supervisor=response.data.SUPERVISOR;
                this.lider = response.data.LIDER.ID;
                let nombre_tecnicos= response.data.TECNICOS_N;
                th.nombre_tecnicos= "";
                nombre_tecnicos.forEach(element => {
                    th.nombre_tecnicos += element + "<br>";
                });
                console.log(th.nombre_tecnicos);
            }).catch(error => {
                 console.log(error);
            });
        },
        carga_materiales: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/materiales_in_project/?proyecto=' + id)
                .then(response => {
                    let materiales = response.data.data;
                    th.materiales = materiales;


                    this.table = $('#datatable-materiales').DataTable({
                        responsive: true,
                        data: materiales,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'UBICACION'
                            },
                            {
                                data: 'COSTO'
                            },
                            {
                                data: 'SKU'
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
                            infoEmpty: "No se encontraron materiales",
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
                                return `<a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 remover-material" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Remover material">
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
        obtener_materiales_not_in_project: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/materiales_not_in_project/?proyecto=" + id)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.materiales_not_in_project = response.data.data;
                    this.$nextTick(() => {
                        $('#select_materiales').select2({
                            placeholder: "Elige un material"
                        });
                        $('#select_materiales').on("change", function (e) { 
                            th.op_material.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        agregar_material: function() {
            if(!this.op_material.selected) return toastr.error("Elige un material");
            let post_data = {
                ID_PROYECTO: this.id,
                ID_MATERIAL: this.op_material.selected
            }
            this.guardar_material_proyecto(post_data);
            
        },
        guardar_material_proyecto: function(post_data) {
            axios
                .post( GLOBAL_APISERVER + "/private/vindgroup/mat_in_project/", post_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","Material agregado al proyecto", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        remover_material: function(id_mat) {
            axios
                .delete(GLOBAL_APISERVER + '/private/vindgroup/material_in_project/?proyecto=' + id + "&material=" + id_mat)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Removido!", "El material fue removido", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                });
        }
    },
});