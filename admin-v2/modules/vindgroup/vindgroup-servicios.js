axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        servicios: [],
        table: "",
        errors_inputs: [],
        servicio_a_agregar: {}, // agregar nuevo servicio
        op_nuevo_servicio: 'nuevo',
    },
    mounted: function () {
        let th = this;
        this.carga_servicios();
        $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-servicios').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
        });
        $("#kt_subheader").on("click", ".agregar-servicio", function() {
            th.show_modal_nuevo_servicio(0);
        });
        $("#datatable-servicios").on("click", ".editar-servicio", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_servicio(id);
        });
        $("#datatable-servicios").on("click", ".eliminar-servicio", function() {
            let self_input = $(this);
            let servicio = $(this)[0];
            let id = $(servicio).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El servicio ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_servicio(id);
                }
            });
        });
        // boton_editar_producto
    },
    methods: {
        carga_servicios: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/servicios/')
                .then(response => {
                    let servicios = response.data.data;
                    th.servicios = servicios;


                    this.table = $('#datatable-servicios').DataTable({
                        responsive: true,
                        data: servicios,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE', render: function(data) {
                                if(data.length > 20){
                                    return data.substring(0,100) + "";
                                    

                                    
                                }
                                else{
                                    return data;
                                }
                            }
                        },
                            {
                                data: 'CATEGORIA'
                            },
                            {
                                data: 'TIEMPO_ESTIMADO'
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
                            infoEmpty: "No se encontraron servicios",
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-servicio" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar servicio">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="./?view=vindgroup-servicios-actividades&menu=vindgroup-servicios&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Catálogo">
                                            <i class="fas fa-book"></i>
                                        </a>
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-servicio" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar servicio">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                            `;
                                            /*
                                            <a href="./?view=vindgroup-servicios-checklist&menu=vindgroup-servicios&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Checklist">
                                            <i class="fas fa-list"></i>
                                        </a>
                                            */
                                // return `
                                // <form method='POST' action="./?view=golfhub-gestor-servicios&menu=golfhub-gestor-servicios">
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
            this.carga_servicios();
        },
        show_modal_nuevo_servicio: function(id_servicio) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if (id_servicio != 0) {
                $("#modal-nuevo-servicio-label").html("Editar servicio");
                $("#modal-nuevo-servicio").modal("show");
                this.op_nuevo_servicio = "existente";
                this.obtener_servicio(id_servicio);
            } else {
                $("#modal-nuevo-servicio-label").html("Agregar servicio");
                $("#modal-nuevo-servicio").modal("show");
                this.op_nuevo_servicio = "nuevo";
                $("#txtNombre").val("");
                $("#SelectCat").val(0);
                this.servicio_a_agregar = {};
            }
            KTApp.unblockPage();
        },
        obtener_servicio: function(id_servicio) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/servicio/?id="+id_servicio)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE, ESPECIALIDAD, CATEGORIA, TIEMPO_ESTIMADO, TELEFONO, EMAIL } = response.data.data[0];
                    $("#txtNombre").val(NOMBRE);
                    $('#SelectCat > option[value="'+CATEGORIA+'"]').attr("selected", true);
                    this.servicio_a_agregar.ID = ID;
                    this.servicio_a_agregar.NOMBRE = NOMBRE;
                    this.servicio_a_agregar.CATEGORIA = CATEGORIA;
                    this.servicio_a_agregar.TIEMPO_ESTIMADO = TIEMPO_ESTIMADO;

                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_servicio: function() {
            if(!this.servicio_a_agregar.NOMBRE) return toastr.error("Escribe un NOMBRE");
            if(!$('#SelectCat option:selected').val()) return toastr.error("Elige una categoria");
            

            if(this.op_nuevo_servicio === "existente") {
                let post_data = {
                    ID: this.servicio_a_agregar.ID,
                    NOMBRE: this.servicio_a_agregar.NOMBRE,
                    CATEGORIA: $('#SelectCat option:selected').val(),
                    TIEMPO_ESTIMADO: this.servicio_a_agregar.TIEMPO_ESTIMADO,
                }
                axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/servicio/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Servicio editado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
            else if(this.op_nuevo_servicio === "nuevo") {
                let post_data = {
                    NOMBRE: this.servicio_a_agregar.NOMBRE,
                    CATEGORIA: $('#SelectCat option:selected').val(),
                    TIEMPO_ESTIMADO: this.servicio_a_agregar.TIEMPO_ESTIMADO,
                }
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/servicio/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Servicio agregado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
        },
        eliminar_servicio: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/servicio/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Servicio eliminado",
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