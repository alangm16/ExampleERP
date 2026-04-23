axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        aerogeneradores: [],
        table: "",
        errors_inputs: [],
        aerogenerador_a_agregar: {}, // agregar nuevo aerogenerador
        op_nuevo_aerogenerador: 'nuevo',
        parques: [],
        op_parque_selected: {selected: null},
    },
    mounted: function () {
        let th = this;
        this.obtener_parques();
        this.carga_aerogeneradores();
        $("#kt_subheader").on("click", ".agregar-aerogenerador", function() {
            th.show_modal_nuevo_aerogenerador(0);
        }); 
        $("#datatable-aerogeneradores").on("click", ".editar-aerogenerador", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_aerogenerador(id);
        });
    },
    methods: {
        obtener_parques: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/parques/'
                )
            .then(response => {
                this.parques = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        carga_aerogeneradores: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/aerogeneradores/')
                .then(response => {
                    let aerogeneradores = response.data.data;
                    th.aerogeneradores = aerogeneradores;


                    this.table = $('#datatable-aerogeneradores').DataTable({
                        responsive: true,
                        data: aerogeneradores,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'PARQUE'
                            },
                            {
                                data: 'FABRICANTE'
                            },
                            {
                                data: 'CONTRATISTA'
                            },
                            {
                                data: 'UBICACION'
                            },
                            {
                                data: 'USUARIOS_ELEVADOR'
                            },
                            {
                                data: 'NUMERO_SERIE'
                            },
                            {
                                data: 'ULTIMA_INSPECCION'
                            },
                            {
                                data: 'PROXIMA_INSPECCION'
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
                            infoEmpty: "No se encontraron aerogeneradores",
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-aerogenerador" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar aerogenerador">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                            `;
                                // return `
                                // <form method='POST' action="./?view=golfhub-gestor-aerogeneradores&menu=golfhub-gestor-aerogeneradores">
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
            this.carga_aerogeneradores();
        },
        show_modal_nuevo_aerogenerador: function(id_aerogenerador) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if (id_aerogenerador != 0) {
                $("#modal-nuevo-aerogenerador-label").html("Editar aerogenerador");
                $("#modal-nuevo-aerogenerador").modal("show");
                this.op_nuevo_aerogenerador = "existente";
                this.obtener_aerogenerador(id_aerogenerador);
            } else {
                $("#modal-nuevo-aerogenerador-label").html("Agregar aerogenerador");
                $("#modal-nuevo-aerogenerador").modal("show");
                this.op_nuevo_aerogenerador = "nuevo";
                $("#txtNombre").val("");
                $("#txtTel").val("");
                $("#txtEmail").val("");
                $("#txtEmpresa").val("");
                $("#txtRazon").val("");
                $("#txtDir").val("");   
                this.aerogenerador_a_agregar = {}; 
            }
            KTApp.unblockPage();
        },
        obtener_aerogenerador: function(id_aerogenerador) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/aerogenerador/?id="+id_aerogenerador)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE_CONTACTO, TELEFONO_CONTACTO, EMAIL_CONTACTO, NOMBRE_EMPRESA, DIRECCION_EMPRESA, RAZON_SOCIAL } = response.data.data[0];
                    $("#txtNombre").val(NOMBRE_CONTACTO);
                    $("#txtTel").val(TELEFONO_CONTACTO);
                    $("#txtEmail").val(EMAIL_CONTACTO);
                    $("#txtEmpresa").val(NOMBRE_EMPRESA);
                    $("#txtRazon").val(RAZON_SOCIAL);
                    $("#txtDir").val(DIRECCION_EMPRESA);
                    this.aerogenerador_a_agregar.ID = ID;
                    this.aerogenerador_a_agregar.NOMBRE = NOMBRE_CONTACTO;
                    this.aerogenerador_a_agregar.EMPRESA = NOMBRE_EMPRESA;
                    this.aerogenerador_a_agregar.TELEFONO = TELEFONO_CONTACTO;
                    this.aerogenerador_a_agregar.EMAIL = EMAIL_CONTACTO;
                    this.aerogenerador_a_agregar.DIRECCION = DIRECCION_EMPRESA;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_aerogenerador: function() {
        /*  if(!this.aerogenerador_a_agregar.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.aerogenerador_a_agregar.TELEFONO) return toastr.error("Escribe un teléfono");
            if(!this.aerogenerador_a_agregar.EMAIL) return toastr.error("Escribe un email");
            if(!this.aerogenerador_a_agregar.EMPRESA) return toastr.error("Escribe nombre de empresa");
            if(!this.aerogenerador_a_agregar.DIRECCION) return toastr.error("Escribe la dirección");
        */
            if(this.op_nuevo_aerogenerador === "existente") {
                let put_data = {
                    ID: this.aerogenerador_a_agregar.ID,
                    ID_PARQUE: this.op_parque_selected.selected,
                    NOMBRE: this.aerogenerador_a_agregar.NOMBRE,
                    FABRICANTE: this.aerogenerador_a_agregar.FABRICANTE,
                    CONTRATISTA: this.aerogenerador_a_agregar.CONTRATISTA,
                    UBICACION: this.aerogenerador_a_agregar.UBICACION,
                    USUARIOS_ELEVADOR: this.aerogenerador_a_agregar.USUARIOS_ELEVADOR,
                    NUMERO_SERIE: this.aerogenerador_a_agregar.NUMERO_SERIE,
                    ULTIMA_INSPECCION: this.aerogenerador_a_agregar.ULTIMA_INSPECCION,
                    PROXIMA_INSPECCION: this.aerogenerador_a_agregar.PROXIMA_INSPECCION,
                }
                axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/aerogenerador/", put_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Aerogenerador editado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
            else if(this.op_nuevo_aerogenerador === "nuevo") {
                let post_data = {
                    NOMBRE: this.aerogenerador_a_agregar.NOMBRE,
                    ID_PARQUE: this.op_parque_selected.selected,
                    FABRICANTE: this.aerogenerador_a_agregar.FABRICANTE,
                    CONTRATISTA: this.aerogenerador_a_agregar.CONTRATISTA,
                    UBICACION: this.aerogenerador_a_agregar.UBICACION,
                    USUARIOS_ELEVADOR: this.aerogenerador_a_agregar.USUARIOS_ELEVADOR,
                    NUMERO_SERIE: this.aerogenerador_a_agregar.NUMERO_SERIE,
                    ULTIMA_INSPECCION: this.aerogenerador_a_agregar.ULTIMA_INSPECCION,
                    PROXIMA_INSPECCION: this.aerogenerador_a_agregar.PROXIMA_INSPECCION,
                }
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/aerogenerador/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        Swal.fire("Excelente!","Aerogenerador agregado", "success");
                        location.reload();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
        }
    }
});