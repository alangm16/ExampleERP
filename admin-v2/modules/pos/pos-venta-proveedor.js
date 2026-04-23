axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        ventas: [],
        busqueda_av_alert: false,
        table: ''
    },
    mounted: function() {
        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });
        this.obtener_ventas_default();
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
    },
    methods: {
        obtener_ventas_default: function() {
            axios
                .get(GLOBAL_APISERVER + "/private/pos/venta_pro/")
                .then(response => {
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let ventas = response.data.data;
                    this.crear_tabla(ventas);
                })
                .catch(function(error) {
                    console.log(error);
                })
        },
        crear_tabla: function(ventas) {
            let th = this;
            this.table = $('#datatable-ventas').DataTable({
                responsive: true,
                pageLength: 50,
                data: ventas,
                columns: [
                    { data: 'PROVEEDOR' },
                    { data: 'GANANCIA', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'TOTAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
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
                    infoEmpty: "No se encontraron ventas",
                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros de venta",
                    emptyTable: "No se encontraron registros de venta",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },

            });
        },
        obtener_ventas_filtros: function() {

            let fecha_inicial = $("input[name='fecha_inicial']").val().split("/");
            let fecha_final = $("input[name='fecha_final']").val().split("/");

            if (fecha_inicial.length > 1 && fecha_final.length > 1) {
                fecha_inicial = fecha_inicial[2] + '-' + fecha_inicial[1] + '-' + fecha_inicial[0] + ' 00:00:00';
                fecha_final = fecha_final[2] + '-' + fecha_final[1] + '-' + fecha_final[0] + ' 23:59:59';;
            } else {
                fecha_inicial = "";
                fecha_final = "";
            }

            axios
                .get(
                    GLOBAL_APISERVER + '/private/pos/venta_pro/?fecha_inicial=' + fecha_inicial +
                    '&fecha_final=' + fecha_final
                )
                .then(response => {
                    //console.log(response)
                    if (response.response === "error") toastr.error("Algo salio mal!");
                    this.busqueda_av_alert = true;
                    this.table.destroy();
                    let ventas = response.data.data;

                    this.crear_tabla(ventas);
                })
                .catch(function(error) {
                    console.log(error);
                })
        },
        resetear_filtros: function() {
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
            this.table.destroy();
            this.obtener_ventas_default();
        }
    },
})