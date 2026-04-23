axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        //table:"",
        //reporte: {}
        select_tienda: '',
        select_producto: '',
        select_proveedor: '',
        tiendas: [],
        productos: [],
        proveedores: [],
        vistas: [],
        flagBusqueda: false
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

            let selectTiendaContainer = document.getElementById('select2-select_tiendas-container');
            let selectProductoContainer = document.getElementById('select2-select_productos-container');
            let selectProveedorContainer = document.getElementById('select2-select_proveedores-container');

            let hijosTienda = selectTiendaContainer.childNodes;
            let hijosProducto = selectProductoContainer.childNodes;
            let hijosProveedor = selectProveedorContainer.childNodes;

            
            if(hijosTienda.length > 1 || hijosProducto.length > 1 || hijosProveedor > 1){

                let elementoProducto =  (typeof hijosProducto[1] === 'undefined') ? "Sin filtro" :  hijosProducto[1].textContent;
                let elementoTienda = (typeof hijosTienda[1] === 'undefined') ? "Sin filtro" : hijosTienda[1].textContent;
                let elementoProveedor =  (typeof hijosProveedor[1] === 'undefined') ? "Sin filtro" : hijosProveedor[1].textContent;


                let modulo = document.getElementById('moduloName').textContent;
                let vista = document.getElementById('vistaNombre').textContent;

                document.title = `${modulo.trim()} - ${vista.trim()} - Filtro de producto: ${elementoProducto} - Filtro de Tienda: ${elementoTienda} - Filtro de Proveedor: ${elementoProveedor}`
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
        await this.getTiendas();
        await this.getProveedores();
        await this.obtenerProductos();
        //await this.genera_reporte();
        this.$nextTick(() => {
            $('#select_tiendas').select2({
                placeholder: 'Filtrar por tienda',
                allowClear: true
            });
            $('#select_tiendas').on("change", function (e) { 
                th.select_tienda = $(this).val();
                if(!$(this).val()) {
                    // th.productos = [];
                    // th.tiendas = [];
                    // th.flag_busqueda = false;
                    th.select_tienda = '';
                }
            });
            KTApp.unblock('#card_body');
        });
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
        this.$nextTick(() => {
            $('#select_proveedores').select2({
                placeholder: 'Filtrar por proveedor',
                allowClear: true
            });
            $('#select_proveedores').on("change", function (e) { 
                th.select_proveedor = $(this).val();
                if(!$(this).val()) {
                    // th.productos = [];
                    // th.tiendas = [];
                    // th.flag_busqueda = false;
                    th.select_proveedor = '';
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
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/reporte/productos/excedente/')
                .then(response => {
                    //console.log(response);
                    this.productos = response.data;
                    let reporte = response.data;
                    this.table = $('#datatable-reporte').DataTable({
                        responsive: true,
                        data: reporte,
                        columns: [
                            //{data: 'TCLAVE'},
                            {data: 'TNOMBRE',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.TCLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: 'PNOMBRE',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor=${full.PCLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: 'ICLAVE', className: "dt-center"},
                            {data: 'IDESC',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-producto&menu=supersoya-productos&iclave=${full.ICLAVE}">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: 'ATEXIST', className: "dt-center"},
                            {data: 'ATMIN', className: "dt-center"},
                            {data: 'ATMAX', className: "dt-center"},
                            {data: 'EXCEDENTE', className: "dt-center"},
                            {data: 'PORCENTAJE', className: "dt-center"},
                            {data: 'ATULTCOMPRA', className: "dt-center"},
                            {data: 'ATULTVENTA', className: "dt-center"}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        //dom: `'<'col-sm-12 col-md-11 d-flex align-items-end flex-row-reverse mt-0'f>'`,
                        dom: 'lrtip',
                        "lengthChange": false,
                        order: [
                            //[ 0, "DESC" ]
                        ],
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
        obtenerReporteFiltro: function(){
            $('#datatable-reporte').DataTable().clear();
            $('#datatable-reporte').DataTable().destroy();
            this.flagBusqueda = true;
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/supersoya/reporte/productos/excedente/filtro/?tienda='+this.select_tienda+'&producto='+this.select_producto+'&proveedor='+this.select_proveedor)
                .then(response => {
                    //console.log(response);
                    let reporte = response.data;
                    this.table = $('#datatable-reporte').DataTable({
                        responsive: true,
                        data: reporte,
                        columns: [
                            //{data: 'TCLAVE'},
                            {data: 'TNOMBRE',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.TCLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: 'PNOMBRE',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor=${full.PCLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: 'ICLAVE', className: "dt-center"},
                            {data: 'IDESC',
                            render: function(data, type, full, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-producto&menu=supersoya-productos&iclave=${full.ICLAVE}">
                                ${data}
                                </a></div>`; 
                            },className: "dt-center"},
                            {data: 'ATEXIST', className: "dt-center"},
                            {data: 'ATMIN', className: "dt-center"},
                            {data: 'ATMAX', className: "dt-center"},
                            {data: 'EXCEDENTE', className: "dt-center"},
                            {data: 'PORCENTAJE', className: "dt-center"},
                            {data: 'ATULTCOMPRA', className: "dt-center"},
                            {data: 'ATULTVENTA', className: "dt-center"}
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
                        "lengthChange": false,
                        //dom: `'<'col-sm-12 col-md-11 d-flex align-items-end flex-row-reverse mt-0'f>'`,
                        dom: 'lrtip',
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
        getTiendas: async function(){
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/reporte/tiendas/filtro/')
            .then(response => {
                //console.log(response);
                this.tiendas = response.data;
            }).catch(error => {
                console.log(error);
            });
        },
        getProveedores: async function(){
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/reporte/proveedores/filtro/?reporte=excedente')
            .then(response => {
                //console.log(response);
                this.proveedores = response.data;
            }).catch(error => {
                console.log(error);
            })
        },
        cambiarNombreTitulo: function(){

            // let selectTiendaContainer = document.getElementById('select2-select_tiendas-container');
            // let selectProductoContainer = document.getElementById('select2-select_productos-container');
            // let selectProveedorContainer = document.getElementById('select2-select_proveedores-container');
            // let hijosTienda = selectTiendaContainer.childNodes;
            // let hijosProducto = selectProductoContainer.childNodes;
            // let hijosProveedor = selectProveedorContainer.childNodes;

            
            // if(hijosTienda.length > 1 || hijosProducto.length > 1 || hijosProveedor > 1){
            //     let elementoProducto = hijosProducto[1].textContent;
            //     let elementoTienda = hijosTienda[1].textContent;
            //     let elementoProveedor = hijosProveedor[1].textContent;


            //     let modulo = document.getElementById('moduloName').textContent;
            //     let vista = document.getElementById('vistaNombre').textContent;

            //     document.title = `${modulo.trim()} - ${vista.trim()} - Filtro de producto: ${elementoProducto} - Filtro de Tienda: ${elementoTienda} - Filtro de Proveedor: ${elementoProveedor}`
            // } else {
            //     let modulo = document.getElementById('moduloName').textContent;
            //     let vista = document.getElementById('vistaNombre').textContent;
            //     document.title = modulo.trim() +' - '+vista.trim();
            // }

            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        obtenerProductos: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/reporte/productos/excedente/')
            .then(response => {
                //console.log(response);
                this.productos = response.data;
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        }
        /*
        actualiza_tabla:function() {
            this.table.destroy();
            this.genera_reporte();
        },*/
    }
});
