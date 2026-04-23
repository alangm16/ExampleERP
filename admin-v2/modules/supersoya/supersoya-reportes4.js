axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        //table:"",
        //reporte: {}
        select_producto: '',
        productos: [],
        vistas: []
    },
    mounted: async function(){
        let th = this;
        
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

            let selectContainer = document.getElementById('select2-select_productos-container');
            let hijos = selectContainer.childNodes;
            
            if(hijos.length > 1){
                let elementoProducto = hijos[1].textContent;
                console.log(elementoProducto);

                let modulo = document.getElementById('moduloName').textContent;
                let vista = document.getElementById('vistaNombre').textContent;
                document.title = `${modulo.trim()} - ${vista.trim()} - Filtro de producto: ${elementoProducto}`
                // document.title = modulo.trim() +' - '+vista.trim();
            } else {
                let modulo = document.getElementById('moduloName').textContent;
                let vista = document.getElementById('vistaNombre').textContent;
                document.title = modulo.trim() +' - '+vista.trim();
            }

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
        await this.genera_reporte();
        this.$nextTick(() => {
            $('#select_productos').select2({
                placeholder: 'Filtrar por producto',
                allowClear: true
            });
            $('#select_productos').on("change", function (e) { 
                th.select_producto = $(this).val();
                if(!$(this).val()) {
                    // th.productos = [];
                    // th.tiendas = [];
                    // th.flag_busqueda = false;
                    th.select_producto = '';
                }
            });
            KTApp.unblock('#card_body');
        });
        this.cambiarNombreTitulo();
    },
    methods: {
        genera_reporte: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/reporte/productos/consignacion/')
                .then(response => {
                    this.productos = response.data;
                    let reporte = response.data;
                    this.table = $('#datatable-reporte').DataTable({
                        responsive: true,
                        data: reporte,
                        columns: [
                            {data: 'ICLAVE', className: "dt-center"},
                            {data: 'IDESC',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-producto&menu=supersoya-productos&iclave=${full.ICLAVE}">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: 'ICODIGOBARRAS', className: "dt-center"},
                            // {data: 'ICOSTO', className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.ICOSTO}`}, className: "dt-center"},
                            // {data: 'IVENTA', className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.IVENTA}`}, className: "dt-center"},
                            {data: 'IFECHAINICIO', className: "dt-center"}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                            //[ 0, "DESC" ]
                        ],
                        dom: 'lrtip',
                        "lengthChange": false,
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando registros de la página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ resultados con ese filtro)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        pageLength: 100,
                    });
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                }) 
        },
        obtenerReporteFiltro: function(){
            $('#datatable-reporte').DataTable().clear();
            $('#datatable-reporte').DataTable().destroy();
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/supersoya/reporte/productos/consignacion/filtro/?producto='+this.select_producto)
                .then(response => {
                    //console.log(response);
                    let reporte = response.data;
                    this.table = $('#datatable-reporte').DataTable({
                        responsive: true,
                        data: reporte,
                        columns: [
                            {data: 'ICLAVE', className: "dt-center"},
                            {data: 'IDESC',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-producto&menu=supersoya-productos&iclave=${full.ICLAVE}">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: 'ICODIGOBARRAS', className: "dt-center"},
                            // {data: 'ICOSTO', className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.ICOSTO}`}, className: "dt-center"},
                            // {data: 'IVENTA', className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.IVENTA}`}, className: "dt-center"},
                            {data: 'IFECHAINICIO', className: "dt-center"}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                            //[ 0, "DESC" ]
                        ],
                        dom: 'lrtip',
                        "lengthChange": false,
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ resultados con ese filtro)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        pageLength: 100,

                    });
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                }) 
        },
        cambiarNombreTitulo: function(){
            let selectContainer = document.getElementById('select2-select_productos-container');
            let hijos = selectContainer.childNodes;
            
            if(hijos.length > 1){
                let elementoProducto = hijos[1].textContent;
                console.log(elementoProducto);

                let modulo = document.getElementById('moduloName').textContent;
                let vista = document.getElementById('vistaNombre').textContent;
                document.title = `${modulo.trim()} - ${vista.trim()} - Filtro de producto: ${elementoProducto}`
            } else {
                let modulo = document.getElementById('moduloName').textContent;
                let vista = document.getElementById('vistaNombre').textContent;
                document.title = modulo.trim() +' - '+vista.trim();
            }

        }
        /*
        actualiza_tabla:function() {
            this.table.destroy();
            this.genera_reporte();
        },*/
    }
});
