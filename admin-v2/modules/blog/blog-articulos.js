axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        articulos: [],
        activo:true
    },
    mounted: function () {
        this.carga_articulos();
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        carga_articulos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/blog/articulos/') 
                .then(response => {
                    let articulos = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-articulos').DataTable({
                        responsive: true,
                        data: articulos,
                        columns: [
                            {data: 'IMAGEN', width: "5%", render : function(data) {
                                if(data === null){
                                    return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                }
                                else{
                                    return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}"></div>`;
                                }
                            }},
                            {data: 'TITULO_ARTICULO'},
                            {data: 'AUTOR_ARTICULO'},
                            {data: 'CATEGORIA'},
                            {data: 'FECHA_CREACION'},
                            {data: 'FECHA_PUBLICACION'},
                            { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                return `<a href='?view=blog-secciones-articulo&menu=blog-secciones-articulo&id_articulo=${data}'class='btn btn-light-primary font-weight-bold'>Editar</a>`; }
                            }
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
                            infoEmpty: "No se encontraron articulos",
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
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-articulos').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        actualizar_tabla: function() {
            this.table.destroy();
            this.carga_articulos();
        },
    },
});