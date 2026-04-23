axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        ventas: 0.0,
        table: '',
        usuarios: [],
        opcion_guardado: '',
        fecha: '',
        vendedor: '',
        fondo_inicial: 0,
        ventas_efectivo: 0.0,
        ventas_terminal: 0.0,
        transferencias: 0.0,
        gastos: 0,
        propinas: 0,
        retiros: 0,
        fondo_final: '',
        id_corte: '',
        usuarios_cortes: []
    },
    mounted: async function() {
        let th = this;
        this.generar_fecha();
        //  console.log(this.fecha);
        this.obtener_usuarios();
        this.obtener_usuarios_cortes();
        this.obtener_cortes();
        $("#datatable-cortes").on("click", ".nuevo-corte", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id_corte = $(lote).attr("key");
            th.id_corte = id_corte;
            th.show_modal_nuevo_corte('editar', id_corte);
        });

        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });

        $('#export_print').on('click', e => {
            e.preventDefault();
            this.table.button(0).trigger();
        });

        $('#export_copy').on('click', e => {
            e.preventDefault();
            this.table.button(1).trigger();
        });

        $('#export_excel').on('click', e => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#export_csv').on('click', e => {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table.button(4).trigger();
        });
        $('[data-toggle="tooltip"]').tooltip();
        $('#datatable-menu').on( 'draw.dt', function () {
            $('#datatable-menu [data-toggle="tooltip"]').tooltip();
        });
        window.onload = (event) => {
            
            $('[data-toggle="tooltip"]').tooltip();
        }
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
          });
    },
    methods: {
        obtener_cortes: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            axios
                .get(GLOBAL_APISERVER + "/private/pos/cortes/")
                .then(response => {
                    //console.log(response);
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let cortes = response.data.data;
                    this.crear_tabla(cortes);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        generar_hora: function() {
            let date = new Date();
            this.fecha = this.date = date.getFullYear() + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + ("0" + (date.getDate())).slice(-2) + " " + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds();
        },
        generar_fecha: function() {
            let date = new Date();
            this.fecha = this.date = date.getFullYear() + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + ("0" + (date.getDate())).slice(-2) + " ";
        },
        obtener_corte: function() {
            axios
                .get(
                    GLOBAL_APISERVER + '/private/pos/corte/?id=' + this.id_corte
                )
                .then(response => {
                    console.log(response);
                    this.vendedor = response.data.data.ID_VENDEDOR;;
                    this.descripcion = response.data.data.DESCRIPCION;
                    this.archivo = response.data.data.ARCHIVO;
                    this.link = response.data.data.LINK;
                    this.fondo_inicial = response.data.data.FONDO_INICIAL;
                    this.ventas_efectivo = response.data.data.VENTAS_EFECTIVO;
                    this.ventas_terminal = response.data.data.VENTAS_TERMINAL;
                    this.transferencias = response.data.data.TRANSFERENCIAS;
                    this.gastos = response.data.data.GASTOS;
                    this.propinas = response.data.data.PROPINAS;
                    this.retiros = response.data.data.RETIROS;
                    this.fondo_final = response.data.data.FONDO_FINAL;
                    this.ventas = response.data.data.VENTAS_TOTALES;
                    this.fecha = response.data.data.FECHA;
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        obtener_usuarios: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/pos/usuarios/modulo/?fecha=' + this.fecha)
                .then(response => {
                    if (response.response === "error") return;
                    //  console.log(response.data.data);
                    this.usuarios = response.data.data;
                })
                .catch(function(error) {
                    console.log(error);
                })
        },
        obtener_usuarios_cortes: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/pos/usuarios/cortes/')
                .then(response => {
                    if (response.response === "error") return;
                    this.usuarios_cortes = response.data.data;
                })
                .catch(function(error) {
                    console.log(error);
                })
        },
        ventas_por_pago: async function() {
            this.limpiar_campos();
            this.obtener_ventas('efectivo', this.vendedor, this.fecha.substr(0, 10));
            await this.obtener_ventas('tarjeta', this.vendedor, this.fecha.substr(0, 10));
            await this.obtener_ventas('transferencia', this.vendedor, this.fecha.substr(0, 10));
        },
        obtener_ventas: async function(pago, id, fecha) {
            await axios
                .get(GLOBAL_APISERVER + '/private/pos/ventas/fecha/?tipo_pago=' + pago + '&usuario=' + id + '&fecha=' + fecha)
                .then(response => {
                    if (response.response === "error") return;
                    //     console.log(response.data);
                    if (response.data.total_ventas != null) {
                        if (pago == 'efectivo') {
                            this.ventas_efectivo = parseFloat(response.data.total_ventas);
                        } else if (pago == 'tarjeta') {
                            this.ventas_terminal = parseFloat(response.data.total_ventas);
                        } else if (pago == 'transferencia') {
                            this.transferencias = parseFloat(response.data.total_ventas);
                        }
                        let suma = this.ventas_efectivo + this.ventas_terminal + this.transferencias;
                        this.ventas = suma;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                })
        },
        obtener_fondo_final: function() {
            let operacion = parseFloat(this.fondo_inicial) + parseFloat(this.ventas) - parseFloat(this.gastos) - parseFloat(this.retiros) - parseFloat(this.propinas);
            this.fondo_final = operacion;
        },
        limpiar_campos: function() {
            this.fondo_inicial = 0;
            this.ventas_efectivo = 0;
            this.ventas_terminal = 0;
            this.transferencias = 0;
            this.gastos = 0;
            this.propinas = 0;
            this.retiros = 0;
            this.fondo_final = 0;
            this.ventas = 0;
        },
        show_modal_nuevo_corte: function(_op, _id) {
            if (_op == "insertar") {
                $("#modal-nuevo-corte-label").html("Agregar corte");
                this.generar_fecha();
                this.obtener_usuarios();
            } else if (_op == "editar") {
                $("#modal-nuevo-corte-label").html("Editar corte");
                this.fecha = '';
                this.obtener_usuarios();
                this.obtener_corte();
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-corte").modal("show");
            this.limpiar_campos();
            this.vendedor = "";
        },
        guardar_corte_diario: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_corte();
            } else if (this.opcion_guardado == "editar") {
                this.editar_corte();
            }
        },
        insertar_corte: function() {
            this.generar_hora();
            let post_data = {
                ID: this.id_corte,
                ID_VENDEDOR: this.vendedor,
                FECHA: this.fecha,
                FONDO_INICIAL: this.fondo_inicial,
                VENTAS_EFECTIVO: this.ventas_efectivo,
                VENTAS_TERMINAL: this.ventas_terminal,
                TRANSFERENCIAS: this.transferencias,
                GASTOS: this.gastos,
                PROPINAS: this.propinas,
                RETIROS: this.retiros,
                FONDO_FINAL: this.fondo_final,
                VENTAS_TOTALES: this.ventas
            }
            axios.post(GLOBAL_APISERVER + '/private/pos/corte/', post_data).then(function(response) {
                    //console.log(response)
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Corte del día insertado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            } else {
                                location.reload();
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        editar_corte: function() {
            this.generar_hora();
            let put_data = {
                    ID: this.id_corte,
                    ID_VENDEDOR: this.vendedor,
                    FECHA_ACTUALIZACION: this.fecha,
                    FONDO_INICIAL: this.fondo_inicial,
                    VENTAS_EFECTIVO: this.ventas_efectivo,
                    VENTAS_TERMINAL: this.ventas_terminal,
                    TRANSFERENCIAS: this.transferencias,
                    GASTOS: this.gastos,
                    PROPINAS: this.propinas,
                    RETIROS: this.retiros,
                    FONDO_FINAL: this.fondo_final,
                    VENTAS_TOTALES: this.ventas
                }
                //console.log(put_data);
            axios.put(GLOBAL_APISERVER + '/private/pos/corte/', put_data).then(function(response) {
                    //  console.log(response)
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Corte diario actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            } else {
                                location.reload();
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        crear_tabla: function(cortes) {
            let th = this;
            this.table = $('#datatable-cortes').DataTable({
                responsive: true,
                pageLength: 50,
                data: cortes,
                dom: `<"d-flex justify-content-between"fl>rt<"d-flex justify-content-between"ip>`,
                columns: [
                    { data: 'ID', width: "5%" },
                    { data: 'FECHA' },
                    { data: 'NOMBRE' },
                    { data: 'FONDO_FINAL' },
                    { data: 'VENTAS_TOTALES' },
                    { data: 'ID' }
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
                    infoEmpty: "No se encontraron cortes",
                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros de cortes",
                    emptyTable: "No se encontraron registros de cortes",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                columnDefs: [{
                    targets: 5,
                    orderable: false,
                    render: function(data, type, full, meta) {
                        return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 nuevo-corte" key="${data}" data-toggle="tooltip" data-placement="top" trigger="hover focus" data-original-title="Editar corte">
                        <i class="fas fa-edit"></i>
                        </a> `;
                    },
                }]

            });
        },
        obtener_ventas_filtros: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let fecha_inicial = $("input[name='fecha_inicial']").val().split("/");
            let fecha_final = $("input[name='fecha_final']").val().split("/");

            if (fecha_inicial.length > 1 && fecha_final.length > 1) {
                fecha_inicial = fecha_inicial[2] + '-' + fecha_inicial[1] + '-' + fecha_inicial[0] + ' 00:00:00';
                fecha_final = fecha_final[2] + '-' + fecha_final[1] + '-' + fecha_final[0] + ' 23:59:59';
            } else {
                fecha_inicial = "";
                fecha_final = "";
            }
            axios
                .get(
                    GLOBAL_APISERVER + '/private/pos/cortes/filtros/?fecha_inicial=' + fecha_inicial +
                    '&fecha_final=' + fecha_final +
                    '&usuario=' + this.vendedor
                )
                .then(response => {
                    /* console.log(response); */
                    if (response.response === "error") toastr.error("Algo salio mal!");
                    this.busqueda_av_alert = true;
                    /* console.log(response); */
                    this.table.destroy();
                    let cortes = response.data.data;
                    this.crear_tabla(cortes);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        resetear_filtros: function() {
            this.vendedor = '';
            ///previous code
            /* $('#rango_fechas').datepicker('setDate', null);
            $("input[name='fecha_inicial']").val("");
            $("input[name='fecha_final']").val(""); */
            ///calendar text fields reset
            const ahora = new Date(Date.now());
            const hacecincodias = new Date(ahora - 1000 * 60 * 60 * 24 * 5);
            var ahoradatestring = ('0' + ahora.getDate()).slice(-2) + '/' + ('0' + (ahora.getMonth() + 1)).slice(-2) + '/' + ahora.getFullYear();
            var hacecincodiasdatestring = ('0' + hacecincodias.getDate()).slice(-2) + '/' + ('0' + (hacecincodias.getMonth() + 1)).slice(-2) + '/' + hacecincodias.getFullYear();
            $("input[name='fecha_inicial']").val(hacecincodiasdatestring);
            $("input[name='fecha_final']").val(ahoradatestring);
            ///calendar table reset
            $('#rango_fechas').datepicker("destroy");
            $('#rango_fechas').datepicker({
                todayHighlight: true,
                templates: {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>',
                },
                format: 'dd/mm/yyyy',
            });
            ///other components reset
            this.table.destroy();
            this.obtener_cortes();
        }
    }
})