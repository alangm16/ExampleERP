axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        status: '',
        id_tab: null,
        vistas: []
    },
    mounted: function() {
        // Valida si hay un Id
        this.id_tab=id_tab;        
        $('#export_print').on('click', function (e) {
            e.preventDefault();
            th.table.button(0).trigger();
        });

        $('#export_copy').on('click', function (e) {
            e.preventDefault();
            th.table.button(1).trigger();
        });

        $('#export_excel').on('click', function (e) {
            e.preventDefault();
            th.table.button(2).trigger();
        });

        $('#export_csv').on('click', function (e) {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', function (e) {
            e.preventDefault();
            th.table.button(4).trigger();
        });
        this.carga_productos();
        this.cambiarNombreTitulo();
    },
    methods: {
        carga_productos: async function () {
            let th = this;
            let status = "";
            switch(id_tab) {
                case 1:
                    status = "todos";
                break;
                case 2:
                    status = "activos";
                break;
                case 3:
                    status = "archivados";
                break;
                default:
                    return toastr.error("No existe ese tipo de ordenes");
            }
            this.status=status;
            await axios
                .get(GLOBAL_APISERVER + '/private/supersoya/productos/'+'?status=' + status)
                .then(response => {
                    //console.log(response.data);
                    let { data: info = [] }  = response.data;
                    this.info = info;
                    this.table = $('#datatable-productos').DataTable({
                        responsive: true,
                        data: this.info,                        
                        columns: [
                            {
                                data: 'IACTIVO' ,  className: "dt-center"
                            },
                            {
                                data: 'ICLAVE', className: "dt-center"
                            },
                            {
                                data: 'IDESC' ,
                                render: function(data, type, full, meta) {                                    
                                    return `<div class="text-center"><a href="./?view=supersoya-producto&menu=supersoya-productos&iclave=${data.ICLAVE}">
                                    ${data.IDESC}
                                    </a></div>`; 
                                },
                            },
                            {
                                data: 'PNOMBRE' , 
                                render: function(data,type,full,row,meta){                                    
                                    className: "dt-center"                                    
                                    return `<div class="text-center"><a href="./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor=${data.PCLAVE}" target="_blank">
                                    ${data.PNOMBRE}
                                    </a></div>`;
                                },
                            },
                            {
                                data: 'IVENTA' ,  className: "dt-center"
                            },
                            {
                                data: 'ICOSTO', className: "dt-center"
                            },
                            {
                                data: 'IUNIDAD' ,  className: "dt-center"
                            },
                            // {
                            //     data: 'ICLAVE', className: "dt-center"
                            // }
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        "lengthChange": false,
                        order: [[ 2, "asc" ]],
                        pageLength: 100,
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
                        columnDefs: [
                        //     {
                        //     targets: -1,
                        //     orderable: false,
                        //     render: function (data, type, full, meta) {
                        //         return `<a href="./?view=supersoya-producto&menu=supersoya-producto&iclave=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar Módulo"  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
                        //         <i class="fas fa-edit"></i>
                        //         </a>`;
                        //        /*  <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-cliente" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar cliente">
                        //         <i class="fas fa-trash"></i>
                        //         </a>`; */
                        //     }, 
                        // },
                        {
                            targets: 0,
                            orderable: false,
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
                            },
                        }],
                        dom: 'lrtip'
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