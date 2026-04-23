axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        materiales: [],
        table: "",
        errors_inputs: [],
        material_a_agregar: {}, // agregar nuevo material
        op_nuevo_material: 'nuevo',
    },
    mounted: function () {
        let th = this; 
        this.carga_materiales();
        $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-materiales').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
        });
        $("#kt_subheader").on("click", ".agregar-material", function() {
            th.show_modal_nuevo_material(0);
        });
        $("#datatable-materiales").on("click", ".editar-material", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_material(id);
        });
        $("#datatable-materiales").on("click", ".eliminar-material", function() {
            let self_input = $(this);
            let material = $(this)[0];
            let id = $(material).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El material ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_material(id);
                }
            });
        });
        // boton_editar_producto
    },
    methods: {
        carga_materiales: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/materiales/')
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-material" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar material">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-material" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar material">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            `;
                                // return `
                                // <form method='POST' action="./?view=golfhub-gestor-materiales&menu=golfhub-gestor-materiales">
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
            this.carga_materiales();
        },
        show_modal_nuevo_material: function(id_material) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if (id_material != 0) {
                $("#modal-nuevo-material-label").html("Editar material");
                $("#modal-nuevo-material").modal("show");
                this.op_nuevo_material = "existente";
                this.obtener_material(id_material);
            } else {
                $("#modal-nuevo-material-label").html("Agregar material");
                $("#modal-nuevo-material").modal("show");
                this.op_nuevo_material = "nuevo";
                $("#txtNombre").val("");
                $("#txtUbi").val("");
                $("#txtCosto").val("");
                $("#txtSKU").val("");
                this.material_a_agregar = {};
            }
            KTApp.unblockPage();
        },
        obtener_material: function(id_material) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/material/?id="+id_material)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE, UBICACION, COSTO, SKU } = response.data.data[0];
                    $("#txtNombre").val(NOMBRE);
                    $("#txtUbi").val(UBICACION);
                    $("#txtCosto").val(COSTO);
                    $("#txtSKU").val(SKU);
                    this.material_a_agregar.ID = ID;
                    this.material_a_agregar.NOMBRE = NOMBRE;
                    this.material_a_agregar.UBICACION = UBICACION;
                    this.material_a_agregar.COSTO = COSTO;
                    this.material_a_agregar.SKU = SKU;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_material: function() {
            if(!this.material_a_agregar.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.material_a_agregar.UBICACION) return toastr.error("Escribe una ubicación");
            if(!this.material_a_agregar.COSTO) return toastr.error("Escribe un costo");
            if(!this.material_a_agregar.SKU) return toastr.error("Escribe el SKU");

            if(this.op_nuevo_material === "existente") {
                let post_data = {
                    ID: this.material_a_agregar.ID,
                    NOMBRE: this.material_a_agregar.NOMBRE,
                    UBICACION: this.material_a_agregar.UBICACION,
                    COSTO: this.material_a_agregar.COSTO,
                    SKU: this.material_a_agregar.SKU
                }
                axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/material/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Material editado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
            else if(this.op_nuevo_material === "nuevo") {
                let post_data = {
                    NOMBRE: this.material_a_agregar.NOMBRE,
                    UBICACION: this.material_a_agregar.UBICACION,
                    COSTO: this.material_a_agregar.COSTO,
                    SKU: this.material_a_agregar.SKU
                }
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/material/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Material agregado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
        },
        eliminar_material: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/material/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Material eliminado",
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