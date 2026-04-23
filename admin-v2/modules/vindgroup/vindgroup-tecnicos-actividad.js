axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        tecnicos: [],
        table: "",
        errors_inputs: [],
        tecnico_a_agregar: {}, // agregar nuevo tecnico
        op_nuevo_tecnico: 'nuevo',
    },
    mounted: function () {
        let th = this;
        this.carga_tecnicos();
        // boton_editar_producto
    },
    methods: {
        carga_tecnicos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/tecnico/actividades/')
                .then(response => {
                    let tecnicos = response.data.data;
                    th.tecnicos = tecnicos;


                    this.table = $('#datatable-tecnicos').DataTable({
                        responsive: true,
                        data: tecnicos,
                        //50 columnas por defecto

                        pageLength: 50,
                        columns: [
                            {
                                data: 'ID_TECNICO',
                            },
                            { data: 'NOMBRE' },
                            {
                                data: 'EMAIL',
                            },
                            {
                                //data function
                                data: "VERSION", render : function(data, type, row){
                                    if(data != undefined && data != null){
                                        return data;
                                    }else{
                                        return "";
                                    }
                                }

                            },
                            {
                                data: 'FECHA_CREACION',
                            },
                            {data: 'ID_TECNICO', render: function (data, type, row) {
                                return `<a  href='./?view=vindgroup-tecnico-actividad&menu=vindgroup-tecnico-actividads&id=${data}'type="button" class="btn btn-primary font-weight-bold btn-sm agregar-material" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo material">
                                Historial
                                </a>`
                            }   
                        
                             },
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
            axios.delete(GLOBAL_APISERVER + '/private/vindgroup/tecnico/', { data: put_data }
                ).then(function(response) {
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
                    }
                }) 
                .catch(function(error){
                    console.log(error);
                });
        }
    },
});