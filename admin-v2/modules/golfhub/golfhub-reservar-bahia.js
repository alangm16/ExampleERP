axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        fecha: "",
        bahia: {nombre:'ss'},
        reservacion: {ID_CLIENTE:null},
        cliente: {}
    },
    mounted:function() {
        let th = this;
        let arrows;
            if (KTUtil.isRTL()) {
                arrows = {
                 leftArrow: '<i class="la la-angle-right"></i>',
                 rightArrow: '<i class="la la-angle-left"></i>'
                }
            } else {
                arrows = {
                 leftArrow: '<i class="la la-angle-left"></i>',
                 rightArrow: '<i class="la la-angle-right"></i>'
                }
            }
        $('#fecha').datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: 'dd/mm/yyyy',
            minDate: new Date()
        }).on("changeDate", () => {
            let fecha = $('#fecha').val().split("/");
            this.fecha = `${fecha[2]}-${fecha[1]}-${fecha[0]}`; 
        }).datepicker("setDate",'now');

        this.obtener_bahias_disponibles(this.fecha);

        $("#datatable-bahias-disponibles").on("click", ".reservar-bahia", function() {
            let self_input = $(this);
            let bahia = $(this)[0];
            let id = $(bahia).attr("id-bahia");
            let day = $(bahia).attr("day");
            let hour = $(bahia).attr("hour");
            th.reservacion.ID_BAHIA = id;
            th.reservacion.DIA = day.split('-').reverse().join('/');
            th.reservacion.HORA_ENTRADA = hour;
            th.reservacion.JUGADORES = 1;
            th.obtener_bahia(id);
            $("#modal-reservar-bahia").modal("show");
        });
        
    },
    methods: {
        crear_tabla: function(bahias) {
            this.table = $('#datatable-bahias-disponibles').DataTable({
                        responsive: true,
                        data: bahias,
                        columns: [
                            {data: 'ID', width: "10%"},
                            {data: 'IMAGEN',
                                render: function (data) {
                                    if (data === null) {
                                        return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                    } else {
                                        return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                                    }
                                }
                            },
                            {data: 'NOMBRE'},
                            {data: 'HORA_DISP'},
                            {data: 'DIA',
                                render: function (data) {
                                    return data.split('-').reverse().join('/');
                                }
                            },
                            {data: 'ID'},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [[3, "asc"]],
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(_TOTAL_ registros con estos filtros)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, row, meta) { 
                                    return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 reservar-bahia" id-bahia="${data}" day="${row["DIA"]}" hour="${row["HORA_DISP"]}" data-toggle="tooltip" data-placement="top" data-original-title="Reservar">
                                                <i class="far fa-calendar-alt"></i>
                                            </a>
                                            `;
                                    // return `./?view=superadmin-cliente&menu=superadmin-cliente&id_cliente=${data}
                                    // <form method='POST' action="./?view=webinars-curso&menu=webinars-curso">
                                    //     <input name="id_curso" value="${data}" hidden>
                                    //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                    //        <i class="la la-edit" ></i>
                                    //     </button>
                                    // </form>
                                    // `;
                                },
                            }
                        ],
                    });

                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                    $('[data-toggle="tooltip"]').tooltip();
        },
        obtener_bahias_disponibles:function(date) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            axios
                .get(GLOBAL_APISERVER + '/private/golfhub/bahias/disponibles/?day=' + date)
                .then(response => { 
                    console.log(response);
                    if(this.table) {
                        this.table.destroy();
                    }
                    let bahias = response.data.data;
                    this.crear_tabla(bahias);
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        obtener_bahia: function(id) {
            axios
                .get(GLOBAL_APISERVER + '/private/golfhub/bahia/?&id=' + id)
                .then((response) => {
                    let bahia = response.data.data;
                    this.bahia.nombre = bahia.NOMBRE;
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        reservar_bahia: function() {
            if(!this.reservacion.ID_CLIENTE) return;
            this.reservacion.DIA = this.reservacion.DIA.split('/').reverse().join('-');
            console.log(this.reservacion);
            axios
                .post( GLOBAL_APISERVER + "/private/golfhub/reservacion/" , this.reservacion)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("¡Excelente!", "Bahia Reservada", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                });

        },
        guardar_cliente: function() {
            if(!this.cliente.NOMBRE) return toastr.error("Debes introducir un nombre");
            if(!this.cliente.EMAIL) return toastr.error("Debes introducir un email");
            if(!this.reservacion.JUGADORES || this.reservacion.JUGADORES === 0) return toastr.error("Debes introducir el numero de jugadores");
            console.log(this.cliente);
            axios
                .post( GLOBAL_APISERVER + "/private/golfhub/cliente/" , this.cliente)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.reservacion.ID_CLIENTE = response.data.id;
                    this.reservar_bahia();
                })
                .catch(error => {
                    console.log(error);
                });

        }
    },
});
