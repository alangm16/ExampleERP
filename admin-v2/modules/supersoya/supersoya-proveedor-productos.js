axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProveedor: true,
        clave: "",
        nombreProv: '',
        productos: [],
        table: "",
        vistas: []
    },
    async mounted () {
        // Valida si hay un Id
        let th = this;
        if(id_proveedor) {
            this.id_proveedor = id_proveedor;
            this.vistaNuevoProveedor = false;
            this.clave = this.id_proveedor;
        }
        await this.getNombreProveedor();
        await this.getProductosProveedor();
        this.cambiarNombreTitulo();
    },
    methods: {
        getNombreProveedor: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get/name/proveedor/id/?id="+this.clave)
            .then(response => {
                this.nombreProv = response.data[0].PNOMBRE;
            }).catch(error => {
                console.log(error);
            });
          },
          getProductosProveedor: async function(){
            let th = this;
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/all/productos/single/proveedor/?id=' + this.clave)
            .then(response => {
                //console.log(response);
                let productos = response.data.data;
                th.productos = productos;
                this.table = $('#datatable-productos').DataTable({
                    responsive: true,
                    data: productos,
                    pageLength: 100,
                    columns: [
                        {data: 'ICLAVE', className: "dt-center"},
                        {
                            data: 'IDESC',
                            render: function(data, type, row, meta) {                                    
                                return `<div class="text-center"><a href="./?view=supersoya-producto&menu=supersoya-producto&iclave=${row.ICLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                            },
                        },
                        {data: 'ICODIGOBARRAS', className: "dt-center"},
                        {data: 'IUNIDAD', className: "dt-center"},                                                
                        {data: function(data,type,full,meta){return `$${data.IVENTA}`}, className: "dt-center"},
                        {data: function(data,type,full,meta){return `$${data.ICOSTO}`}, className: "dt-center"}
                    ],
                    buttons: [
                        'print',
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5',
                        {
                            extend: 'print',
                            title: 'Reporte todos los productos'
                        },
                        {
                            extend: 'copyHtml5',
                            title: 'Reporte todos los producto'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Reporte todos los producto'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Reporte todos los producto'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Reporte todos los producto'
                        }
                    ],
                    order: [[ 0, "asc" ]],
                    dom: 'lrtip',
                    "lengthChange": false,
                    language: {

                        processing: "Procesando...",
                        search: "Buscar",
                        lengthMenu: "Mostar _MENU_ registros",
                        info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                        infoEmpty: "No se encontraron productos",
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
            }).catch(error => {
                console.log(error);
            });
          },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});