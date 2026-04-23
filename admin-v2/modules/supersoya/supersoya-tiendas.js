axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        tiendas: [],
        table:"",
        vistas: [],
        numTiendas: 0
    },
    mounted:function(){
        //let th = this;
        this.busca_tiendas();
        this.cambiarNombreTitulo();
    },
    methods: {
        busca_tiendas:function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/supersoya/tiendas/')
                .then(response => { 
                    let tiendas = response.data.data;
                    th.tiendas = tiendas;
                    this.numTiendas = tiendas.length;                    
                    this.table = $('#datatable-tiendas').DataTable({
                        responsive: true,
                        data: tiendas,
                        columns: [
                            {data: 'TNOMBRE_TCLAVE',
                            render: function(data, type, full, meta) {                                    
                            return `<div class=""><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${data.TCLAVE}">
                            ${data.TNOMBRE}
                            </a></div>`; 
                                },
                            },
                            {data: 'TEMAIL'},
                            {data: 'TTELS'},
                            {data: 'TGTE'},
                            {data: 'TSUB'},
                            {data: 'TSUB',
                                render: function(data, type, full, meta) {                                    
                                    const n = Math.floor(Math.random() * (3 - 1 + 1) + 1);                            
                                        if (n==1) {
                                            return `<div class="btn btn-icon w-auto btn-clean d-inline-flex align-items-center btn-lg px-2 mr-5">
                                            <span class="symbol symbol-35 symbol-light-warning">
                                                    <span class="symbol-label font-size-h5 font-weight-bold">B</span>
                                                </span>
                                                </div>`; 
                                        }else if (n==2) {
                                            return `<div class="btn btn-icon w-auto btn-clean d-inline-flex align-items-center btn-lg px-2 mr-5">
                                            <span class="symbol symbol-35 symbol-light-primary">
                                                    <span class="symbol-label font-size-h5 font-weight-bold">C</span>
                                                </span>
                                                </div>`; 
                                        } else {
                                            return `<div class="btn btn-icon w-auto btn-clean d-inline-flex align-items-center btn-lg px-2 mr-5">
                                            <span class="symbol symbol-35 symbol-light-danger ">
                                                    <span class="symbol-label font-size-h5 font-weight-bold">A</span>
                                                </span>
                                                </div>`; 
                                        }
                                    },
                            },
                            {data: 'NO_ARTICULOS'},
                            {data: 'NO_TICKETS'},
                            {data: 'FECHA_ULTIMA_VENTA'},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [[ 0, "asc"]],
                        pageLength: 100,
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando la página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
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

                                var column = 1;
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
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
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
                .catch(function (error) {
                    console.log(error);
                })
            KTApp.unblock('#card_body');
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.busca_tiendas();
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});