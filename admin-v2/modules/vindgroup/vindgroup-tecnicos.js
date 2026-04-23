axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        tecnicos: [],
        table: "",
        tecnico_activo:[],
        errors_inputs: [],
        tecnico_a_agregar: {}, // agregar nuevo tecnico
        op_nuevo_tecnico: 'nuevo',
    },
    mounted: function () {
        let th = this;
        this.carga_tecnicos();
        $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-tecnicos').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
        });
        $("#kt_subheader").on("click", ".agregar-tecnico", function() {
            th.show_modal_nuevo_tecnico(0);
        });
        $("#datatable-tecnicos").on("click", ".editar-tecnico", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_tecnico(id);
        });
        $("#datatable-tecnicos").on("click", ".eliminar-tecnico", function() {
            let self_input = $(this);
            let tecnico = $(this)[0];
            let id = $(tecnico).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El técnico ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_tecnico(id);
                }
            });
        });
        // boton_editar_producto
    },
    methods: {
        carga_tecnicos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/tecnicos/')
                .then(response => {
                    let tecnicos = response.data.data;
                    th.tecnicos = tecnicos;


                    this.table = $('#datatable-tecnicos').DataTable({
                        responsive: true,
                        data: tecnicos,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE',
                                render: function(data,type,full,row,meta){                                                                
                                    className: "dt-center"                                    
                                    return `<div><a href="./?view=vindgroup-tecnico-proyectos&menu=vindgroup-tecnico&id=${full.ID}">                                    
                                    ${full.NOMBRE}
                                    </a></div>`;
                                },
                            },
                            {
                                data: 'ESPECIALIDAD'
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
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron técnicos",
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-tecnico" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar tecnico">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-tecnico" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar tecnico">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                            `;
                                // return `
                                // <form method='POST' action="./?view=golfhub-gestor-tecnicos&menu=golfhub-gestor-tecnicos">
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
            this.carga_tecnicos();
        },
        show_modal_nuevo_tecnico: function(id_tecnico) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if (id_tecnico != 0) {
                $("#modal-nuevo-tecnico-label").html("Editar tecnico");
                $("#modal-nuevo-tecnico").modal("show");
                this.op_nuevo_tecnico = "existente";
                this.obtener_tecnico(id_tecnico);
            } else {
                $("#modal-nuevo-tecnico-label").html("Agregar tecnico");
                $("#modal-nuevo-tecnico").modal("show");
                this.op_nuevo_tecnico = "nuevo";
                $("#txtNombre").val("");
                $("#txtEsp").val("");
                $("#SelectPuesto").val(0);
                $("#txtTel").val("");
                $("#txtEmail").val("");
                this.tecnico_a_agregar = {};
            }
            KTApp.unblockPage();
        },
        obtener_tecnico: function(id_tecnico) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/tecnico/?id="+id_tecnico)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE, ESPECIALIDAD, PUESTO,TELEFONO, EMAIL } = response.data.data[0];
                    $("#txtNombre").val(NOMBRE);
                    $("#txtEsp").val(ESPECIALIDAD);
                    $('#SelectPuesto > option[value="'+PUESTO+'"]').attr("selected", true);
                    $("#txtTel").val(TELEFONO);
                    $("#txtEmail").val(EMAIL);
                    this.tecnico_a_agregar.ID = ID;
                    this.tecnico_a_agregar.NOMBRE = NOMBRE;
                    this.tecnico_a_agregar.ESPECIALIDAD = ESPECIALIDAD;
                    this.tecnico_a_agregar.PUESTO = PUESTO;
                    this.tecnico_a_agregar.TELEFONO = TELEFONO;
                    this.tecnico_a_agregar.EMAIL = EMAIL;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_tecnico: function() {
            if(!this.tecnico_a_agregar.NOMBRE) return toastr.error("Escribe un NOMBRE");
            if(!this.tecnico_a_agregar.ESPECIALIDAD) return toastr.error("Escribe una especialidad");
            if(!$('#SelectPuesto option:selected').val()) return toastr.error("Elige un puesto");
            if(!this.tecnico_a_agregar.TELEFONO) return toastr.error("Escribe un teléfono");
            if(!this.tecnico_a_agregar.EMAIL) return toastr.error("Escribe un email");

            if(this.op_nuevo_tecnico === "existente") {
                let post_data = {
                    ID: this.tecnico_a_agregar.ID,
                    NOMBRE: this.tecnico_a_agregar.NOMBRE,
                    ESPECIALIDAD: this.tecnico_a_agregar.ESPECIALIDAD,
                    PUESTO: $('#SelectPuesto option:selected').val(),
                    TELEFONO: this.tecnico_a_agregar.TELEFONO,
                    EMAIL: this.tecnico_a_agregar.EMAIL
                }
                axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/tecnico/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        else if(response.data.response === "warning") {
                            return toastr.warning(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Técnico editado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
            else if(this.op_nuevo_tecnico === "nuevo") {
                let post_data = {
                    NOMBRE: this.tecnico_a_agregar.NOMBRE,
                    ESPECIALIDAD: this.tecnico_a_agregar.ESPECIALIDAD,
                    PUESTO: $('#SelectPuesto option:selected').val(),
                    TELEFONO: this.tecnico_a_agregar.TELEFONO,
                    EMAIL: this.tecnico_a_agregar.EMAIL
                }
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/tecnico/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        }
                        else if(response.data.response === "warning") {
                            return toastr.warning(response.data.message);  
                        }  
                        Swal.fire("Excelente!","Técnico agregado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
        },
        eliminar_tecnico: function(id) {

            let th = this;
            let put_data = {
                ID: id,
                EMAIL: this.tecnico_a_agregar.EMAIL     
            }
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/tecnico/inproject/?id="+id)
            
            .then(function(response1) {
                
            let lista = response1.data.data;

            if (lista.length > 0) {

                th.errors_inputs = [];
                let proyectos = "Este tecnico ya está asignado a los siguientes proyectos:<br>"
                for (let i = 0; i <lista.length; i++ ){
                    proyectos += lista[i].NOMBRE+"<br>";
                }
                console.log(proyectos)
                Swal.fire({
                            title: "No se permite eliminar",
                            html: proyectos,
                            icon: "warning",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                //th.opciones(opcion);
                            }
                        })

            }else{

                axios.put(GLOBAL_APISERVER + "/private/vindgroup/tecnico/activo/?id="+id)

                .then(function(response) {
                   if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Técnico eliminado",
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
                    }})
                }}) 
                .catch(function(error){
                    console.log(error);
                });
        },
    }
});