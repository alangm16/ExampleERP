axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ubicacion: 1,
        usuarios: [],
        usuario_a_agregar: {},
        table: "",
        op_nuevo_usuario: 'nuevo',
    },
    mounted: function () {
        let th = this;
        th.busca_usuarios();
        // $("#kt_subheader").on("click", ".agregar-usuario", function() {
        //     th.show_modal_nuevo_usuario(0);
        // });
        $("#datatable-usuarios").on("click", ".editar-usuarios", function() {
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_usuario(id);
        });
    },
    methods: {
        busca_usuarios: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/golfhub/usuarios_all/' + '?ubi=' + this.ubicacion)
                .then(response => {
                    let usuarios = response.data.data;
                    th.usuarios = usuarios;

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
                                data: 'EMAIL'
                            },
                            {
                                data: 'WHATSAPP'
                            },
                            {
                                data: 'FECHA_NACIMIENTO'
                            },
                            {
                                data: 'SEXO',render:function (data){
                                    try {
                                        if(data!=null){
                                            if(data=='M'){
                                                return 'Mujer';
                                            }
                                            else if(data=='H'){
                                                return 'Hombre';
                                            }
                                            else if(data=='S'){
                                                return 'Sin genero';
                                            }
                                            else if(data==''){     //Cuando la tabla de la base de datos tenga los campos
                                                return ' ';        //asignados correctamente, estos 2 if pueden ser comentados
                                            }                      // o retirados del codigo.
                                            else if(data=='1'){    //
                                                return ' ';        //
                                            }                      //
                                        }
                                    }
                                    catch{
                                        return "";
                                    }
                                },
                            },
                            {
                                data: 'PAIS'
                            },
                            {
                                data: 'ID'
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
                            [0, 'asc']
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-usuarios" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar Ususario">
                                            <i class="fas fa-edit"></i>
                                        </a>`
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
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Usuarios)',
                            );
                        },
                    });

                    $('#export_excel').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla: function () {
            this.table.destroy();
            this.busca_usuarios();
        },
        show_modal_nuevo_usuario: function(id_usuarios) {
            if (id_usuarios != 0) {
                $("#modal-nuevo-usuario-label").html("Editar Usuarios");
                $("#modal-nuevo-usuario").modal("show");
                this.op_nuevo_usuario = "existente";
                this.obtener_usuarios(id_usuarios);
            } else {
                $("#modal-nuevo-usuario-label").html("Agregar usuarios");
                $("#modal-nuevo-usuario").modal("show");
                this.op_nuevo_usuario = "nuevo";
                $("#txtNombre").val("");
                $("#txtEmail").val("");
                $("#txtWhatsApp").val("");
                $("#txtFecha").val("");
                $("#txtSexo").val("");
                $("#txtPais").val("");
               
                this.usuario_a_agregar = {};
            }
            KTApp.unblockPage();
        },
        obtener_usuarios: function(id_usuarios) {
            axios
                .get( GLOBAL_APISERVER+"/private/golfhub/usuarios_id/?id="+id_usuarios)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE, EMAIL, WHATSAPP, FECHA_NACIMIENTO, SEXO, PAIS} = response.data.data[0];
                    // let _SEXO = 'Indefinido';
                    // if(SEXO=='M'){
                    //     _SEXO = 'Mujer '
                    // }
                    // else if(SEXO=='H'){
                    //     _SEXO = 'Hombre'
                    // }
                    // else if(SEXO=='S'){
                    //     _SEXO = 'Sin genero'
                    // }
                    $("#txtNombre").val(NOMBRE);
                    $("#txtEmail").val(EMAIL);
                    $("#txtWhatsApp").val(WHATSAPP);
                    $("#txtFecha").val(FECHA_NACIMIENTO);
                    $("#txtSexo").val(SEXO);
                    $("#txtPais").val(PAIS);
                    this.usuario_a_agregar.ID = ID;
                    this.usuario_a_agregar.NOMBRE = NOMBRE;
                    this.usuario_a_agregar.EMAIL = EMAIL;
                    this.usuario_a_agregar.WHATSAPP = WHATSAPP;
                    this.usuario_a_agregar.FECHA_NACIMIENTO = FECHA_NACIMIENTO;
                    this.usuario_a_agregar.SEXO = _SEXO;
                    this.usuario_a_agregar.PAIS = PAIS;
                  
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_usuario: function() {
            if(!this.usuario_a_agregar.NOMBRE) return toastr.error("Escribe Nombre");
            if(!this.usuario_a_agregar.EMAIL) return toastr.error("Escribe Email");
            if(!this.usuario_a_agregar.WHATSAPP) return toastr.error("Escribe WhatsApp");
            if(!this.usuario_a_agregar.FECHA_NACIMIENTO) return toastr.error("Escribe Fecha de Nacimiento");
            //if(!this.usuario_a_agregar.SEXO) return toastr.error("Escribe Sexo");
            if(!this.usuario_a_agregar.PAIS) return toastr.error("Escribe Pais");



            if(this.op_nuevo_usuario === "existente") {
                let post_data = {
                    ID: this.usuario_a_agregar.ID,
                    NOMBRE: this.usuario_a_agregar.NOMBRE,
                    EMAIL: this.usuario_a_agregar.EMAIL,
                    WHATSAPP: this.usuario_a_agregar.WHATSAPP,
                    FECHA_NACIMIENTO: this.usuario_a_agregar.FECHA_NACIMIENTO,
                    SEXO: this.usuario_a_agregar.SEXO,
                    PAIS: this.usuario_a_agregar.PAIS,

                }
                axios
                    .put(GLOBAL_APISERVER + "/private/golfhub/update_usuarios/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Usuario actualizado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
            else if(this.op_nuevo_usuario === "nuevo") {
                let post_data = {
                    NOMBRE: this.usuario_a_agregar.NOMBRE,
                    EMAIL: this.usuario_a_agregar.EMAIL,
                    WHATSAPP: this.usuario_a_agregar.WHATSAPP,
                    FECHA_NACIMIENTO: this.usuario_a_agregar.FECHA_NACIMIENTO,
                    SEXO: this.usuario_a_agregar.SEXO,
                    PAIS: this.usuario_a_agregar.PAIS,

                }
                axios
                    .post(GLOBAL_APISERVER + "/private/golfhub/update_usuarios/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Costo de envio agregado correctamente", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
        },
    },
});