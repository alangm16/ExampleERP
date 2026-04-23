axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let vue_app = new Vue({
    el: "#vue-content",
    data: {
        message: "Hello from Vue :)",
        notificaciones:[],
        table:"",
    },
    mounted: async function(){
        this.init();
        this.obtenerNotificaciones();
    },
    methods:{
        init: function(){
            console.log("Hello from Vue :)");
        },
        obtenerNotificaciones: function(){
            axios.get(GLOBAL_APISERVER + '/private/webinars/notificaciones/recientes')
            .then(response =>{
                console.log(response);
                let notificaciones = response.data.data;
                this.notificaciones = notificaciones;

                this.table = $('#datatable-notificaciones').DataTable({
                    responsive: true,
                    data: notificaciones,
                    columns: [
                        {data: 'ID'},
                        {data: 'NOMBRE'},
                        {data: 'FECHA_INICIO'},
                        {data: 'FECHA_FINAL'},
                        {data: 'TEXTO'}
                    ],
                    buttons: [
                        'print',
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5',
                    ],
                    order: [[ 0, "DESC" ]],
                    language: {

                        processing:     "Procesando...",
                        search:         "Buscar",
                        lengthMenu:     "Mostar _MENU_ registros",
                        info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                        infoEmpty:      "No se encontraron ventas",
                        infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                        infoPostFix:    "",
                        loadingRecords: "Cargando Registros",
                        zeroRecords:    "No se encontraron registros",
                        emptyTable:     "No hay datos disponibles",
                        aria: {
                            sortAscending:  ": activer pour trier la colonne par ordre croissant",
                            sortDescending: ": activer pour trier la colonne par ordre décroissant"
                        }
                    },
                    footerCallback: function(row, data, start, end, display) {

                            var column = 2;
                            var api = this.api(), data;

                            // Remove the formatting to get integer data for summation
                            var intVal = function(i) {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };

                            // Total over all pages
                            var total = api.column(column).data().reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Total over this page
                            var pageTotal = api.column(column, {page: 'current'}).data().reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Update footer
                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
                                );
                    },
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
            })
            .catch(function(error){
                console.log(error);
            })
        }
    }
})