axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
//Tal vez con existencia_by_tienda_producto
var app = new Vue({
    el: '#vue-content',
    data: {
        id: null,
        iclave: null,
        IDESC: "",
        producto: {},
        vistas: []
    },
    mounted:function(){
        let th = this;
        if(id){
            this.id = id;
            this.iclave = id;
            this.genera_reporte();
            this.obtener_producto();
            //this.vistaNuevoproducto = false;
        }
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
        this.cambiarNombreTitulo();
    },
    methods: {
        obtener_producto: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/producto/simple/?id=' + this.id)
                .then(response => {
                    th.producto = response.data.data;
                    this.IDESC = th.producto.IDESC;
                }).
                catch(error => {
                    console.log(error);
                });
        },
        genera_reporte:function() {/*
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });*/
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/supersoya/existencia_de_producto_todas_tiendas/?id_producto='+th.id
            )
                .then(response => {
                    //console.log(response);
                    let reporte = response.data;
                    console.log(reporte);
                    this.table = $('#datatable-existencias').DataTable({
                        responsive: true,
                        data: reporte.data,
                        columns: [
                            {data: 'NOMBRE_TIENDA',className:"col-1 pl-0 pr-0 dt-center",
                            render: function(data, type, full, meta) {     
                                if(full.TCLAVE){
                                    return `<div class=""><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.TCLAVE}" target="_blank">
                                    ${data}
                                    </a></div>`; 
                                }else{
                                    return `<div class="col-1 dt-center" p-0>${data}</div>`;
                                }                               
                            },},
                            {data: 'TIENDA_MINIMO',className: "col-1 p-0 dt-center text-center"},
                            {data: 'TIENDA_MAXIMO',className: "col-1 p-0 dt-center text-center"},
                            {
                                data: 'EXISTENCIA',className:"col-1 p-0 dt-center text-center",
                                render: function(data) {
                                    return parseInt(data); 
                                }
                            },
                            {data: function(data,type,full,meta){return `$${data.COSTO}`}, className: "text-center dt-center col-1 p-0"},
                            {data: function(data,type,full,meta){return `$${data.VENTA}`}, className: "text-center dt-center col-1 p-0"}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        dom: `'<'col-sm-12 col-md-11 d-flex align-items-end flex-row-reverse mt-0'>'`,
                        order: [
                            [ 0, "asc" ]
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
                })
                .catch(function (error) {
                    console.log(error);
                }) 
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});
