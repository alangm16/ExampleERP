axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        search: '',
    },
    methods: {
        filtrarProductos () {
            if (this.search.trim()) {
                console.log(typeof this.search.trim());
                app.productos_filtrados = app.cursos.filter(producto => {
                    if(isNaN(this.search)){
                        //console.log("texto");
                        return producto.NOMBRE.toLowerCase().includes(this.search.toLowerCase()) ||
                        producto.DESCRIPCION.toLowerCase().includes(this.search.toLowerCase()) ||
                        producto.CATEGORIA.toLowerCase().includes(this.search.toLowerCase());
                        
                    }else{
                        //console.log("numero");
                        //console.log(producto.PRECIO.replace(/,/g,""));
                        return  producto.ID.toLowerCase()==this.search.toLowerCase()||
                        producto.PRECIO.replace(/,/g, "").includes(this.search.toLowerCase());
                    }

                });
            }else{
                app.productos_filtrados = app.cursos;
            }
            app.table.destroy();
            app.llenar_tabla();
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        cursos: [],
        productos_filtrados: [],
        table:"",
    },
    mounted: async function(){
        console.log("oli");
        await this.busca_cursos();
        this.llenar_tabla();
        // boton_editar_producto
    },
    methods: {
        busca_cursos: async function() {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/bienes-raices/productos/')
            this.cursos = await response.data.data.map(curso => {
                return {
                    ...curso,
                    NOMBRE_PERMA: curso.NOMBRE + ',' + curso.PERMALINK,
                    CATE_ETIQUET: curso.CATEGORIA,
                }
            });

            th.productos_filtrados = th.cursos; 
           console.log("Los Cursos:",th.productos_filtrados);
        },
        llenar_tabla: function() {
            let th = this;
            this.table = $('#datatable-cursos').DataTable({
                        responsive: true,
                        data: th.productos_filtrados,

                        searching:false,
                        lengthChange:false,
           
                        columns: [
                            {data: 'ID'},
                            {data: 'IMAGEN', render : function(data) {
                                if(data === null){
                                    return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                }
                                else{
                                    return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                                }
                            }},
                            {data: 'NOMBRE_PERMA', render : function(data) {
                                var nombre_perma = data.split(',');
                                return `<span >
                                            <div class="font-weight-bolder font-size-lg mb-0">${nombre_perma[0]}</div>
                                            <div class="font-weight-bold text-muted">${nombre_perma[1]}</div>
                                        </span>`;
                            }},
                            {data: 'PRECIO'},
                            {data: 'CATE_ETIQUET', render : function(data) {
                                var cate_etiquet = data.split(',');
                                return `<span >
                                            <div class="font-weight-bolder font-size-lg mb-0"> ${cate_etiquet[0]}</div>
                                        </span>`;
                            }},
                            {data: 'ACTIVO', render : function(data) {
                                if(data == 1){
                                    return '<div class="font-weight-bold">SI</div>';
                                }
                                else{
                                    return `<div class="font-weight-bold">NO</div>`;
                                }
                            }},
                            {data: 'ID'}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [[ 6, "DESC" ]],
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
                        columnDefs: [
                            {
                                targets: 6,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    return `<a href="./?view=bienes-raices-editar-propiedad&menu=bienes-raices-propiedades&id=${data}" class="btn btn-sm btn-default btn-text-primary btn-hover-primary btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar webinar">
                                                <i class="fas fa-edit text-muted"></i>
                                            </a>`;
                                    // return `
                                    // <form method='POST' action="./?view=webinars-curso&menu=webinars-curso">
                                    //     <input name="id_curso" value="${data}" hidden>
                                    //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                    //        <i class="la la-edit" ></i>
                                    //     </button>
                                    // </form>
                                    // `;
                                },
                            }
                        ],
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
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.busca_cursos();
        },
    },
});