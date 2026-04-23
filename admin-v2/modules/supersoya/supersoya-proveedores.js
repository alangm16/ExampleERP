axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        table:"",
        productosByProveedor: [],
        nombre_proveedor: '',
        vistas: []
    },
    mounted:function(){
        let th = this;
        this.busca_proveedores();
        $("#datatable-proveedores").on("click", ".descargarProductos", function(){
            let self_input = $(this);
            let proveedor = $(this)[0];
            let id = $(proveedor).attr("key");
            th.descargarProductos(id);
        });
        this.cambiarNombreTitulo();
    },
    methods: {
        busca_proveedores:function() {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/supersoya/proveedores2/')
                .then(response => { 
                    let { data: info = [] }  = response.data;
                    this.table = $('#datatable-proveedores').DataTable({
                        responsive: true,
                        data: info,   
                        columns: [
                            {data: 'PACTIVO',
                                render: function(data, type, full, meta) { 
                                let clase = '';
                                let title = '';
                                if(data == 1) {
                                    clase = 'label-success';
                                    title = 'activo'
                                }else {
                                    clase = 'label-warning';
                                    title = 'inactivo'
                                }
                                return '<span class="label label-lg font-weight-bold ' + clase + ' label-inline">' + title + '</span>';
                            },},
                            {data: 'PCLAVE',
                                render: function (data, type, row) {
                                    return `<div class=""><a href="./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor=${data}">
                                    ${data}
                                    </a></div>`;
                                }
                            },
                            {data: 'PNOMBRE', 
                                render: function ( data, type, row , meta ) {
                                    return `<div class=""><a href="./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor=${row.PCLAVE}">
                                    ${data}
                                    </a></div>`;

                                },
                            },{data: 'PRAZON',
                                render: function ( data, type, row ) {
                                    return `<div class=""><a href="./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor=${row.PCLAVE}">
                                    ${data}
                                    </a></div>`;
                                },
                                },
                            {data: 'PEMAIL',
                                render: function ( data, type, row ) {
                                    return `<div class="">
                                    ${data}
                                    </div>`;
                                },
                                },
                            {data: 'PRFC',
                                render: function ( data, type, row ) {
                                    return `<div class="">
                                    ${data}
                                    </div>`;
                                },
                                },
                            {data: 'PCLAVE',
                                render: function (data, type, full, meta) {
                                return `<div class="row"><button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 descargarProductos mx-auto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Descargar productos">
                                <i class="fas text-dark-50 fa-download"></i> Descargar productos
                                </button></div>`;
                            },className: "dt-center"},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [[ 0, "asc" ]],
                        pageLength: 100,
                        "lengthChange": false,
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando registros, página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron proveedores",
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
                        dom: 'lrtip',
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
                    
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });
                })
                .catch(function (error) {
                    console.log(error);
                    console.log("a");
                    console.log(response);
                })
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.busca_proveedores();
        },
        getProductosByProveedor: async function(id){
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/all/productos/single/proveedor/?id=' + id)
            .then(response => {
                //Quitar comas de columnas para no romper excel
                let dataProducto = response.data;
                for(let i = 0; i < dataProducto.data.length; i++){
                    dataProducto.data[i].IINFO = dataProducto.data[i].IINFO.replaceAll(",", " ");
                    dataProducto.data[i].IDESC = dataProducto.data[i].IDESC.replaceAll(",", " ");
                    dataProducto.data[i].INOMREGIST = dataProducto.data[i].INOMREGIST.replaceAll(",", " ");
                }
                this.productosByProveedor = dataProducto;
            }).catch(error => {
                console.log(error);
            });
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/get/name/proveedor/id/?id=' + id)
            .then(response => {
                this.nombre_proveedor = response.data[0].PNOMBRE;
            }).catch(error => {
                console.log(error);
            });
        },
        descargarProductos: async function(id){
            await this.getProductosByProveedor(id);
            let json_data = JSON.stringify(this.productosByProveedor);
            //console.log(json_data);
            json_data = json_data.replace("/\n/g", "\\n");
            json_data = json_data.replace("/\r/g", "\\r");
            json_data = json_data.replace("/\t/g", "\\t");
            json_data = json_data.replace("/\f/g", "\\f");
            json_data = json_data.split("\n").join("");
            var records = JSON.parse(json_data).data;
            var headers = {
                ICLAVE: "Código producto",
                ICODIGOBARRAS: "Código de barras",
                IDESC: "Nombre",
                IUNIDAD: "Unidad del producto",
                ICOSTO: "Costo",
                IVENTA: "Costo de venta",
                IINFO: "Información",
                INOMREGIST: "Nombre corto"
            };
            let nameFile = "productos_de_" + this.nombre_proveedor;
            this.exportCSVFile(headers, records, nameFile);
        },
        convertToCSV: function(objArray) {
            var array = typeof objArray != 'object' ? JSON.parse(objArray) : objArray;
            var str = '';
    
            for (var i = 0; i < array.length; i++) {
                var line = '';
                for (var index in array[i]) {
                    if (line != '') line += ','

                    line += array[i][index];
                }
    
                str += line + '\r\n';
            }
    
            return str;
        },
        exportCSVFile: function(headers, records, fileTitle) {
            if (headers) {
                records.unshift(headers);
            }
    
            // Convert Object to JSON
            var jsonObject = JSON.stringify(records);
            var csv = this.convertToCSV(jsonObject);
    
            var exportedFilenmae = fileTitle + '.csv' || 'export.csv';
    
            var blob = new Blob(["\ufeff",csv], { type: 'text/csv;charset=utf-8;' });
            if (navigator.msSaveBlob) { // IE 10+
                navigator.msSaveBlob(blob, exportedFilenmae);
            } else {
                var link = document.createElement("a");
                if (link.download !== undefined) { // feature detection
                    // Browsers that support HTML5 download attribute
                    var url = URL.createObjectURL(blob);
                    link.setAttribute("href", url);
                    link.setAttribute("download", exportedFilenmae);
                    link.style.visibility = 'hidden';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            }
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});