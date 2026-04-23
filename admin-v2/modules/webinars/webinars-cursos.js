axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ubicacion : 1,
        cursos: [],
        table:"",
    },
    mounted:function(){
        let th = this;
        this.busca_cursos();
        $("#datatable-cursos").on("click", ".eliminar-webinar", function() {
            //let self_input = $(this);
            let webinar = $(this)[0];
            let id_webinar = $(webinar).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El webinar ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_webinar(id_webinar);
                }
            });
        });
    },
    methods: {
        busca_cursos:function() {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/no_borrados/'+'?ubi=' + this.ubicacion)
                //.get(GLOBAL_APISERVER + '/private/webinars/cursos/'+'?ubi=' + this.ubicacion)
                .then(response => { 
                    let cursos = response.data;
                    th.cursos = cursos;
                    // console.log(response);
                    // cursos.sort(this.filtro_desc);
                    
                    
                    this.table = $('#datatable-cursos').DataTable({
                        responsive: true,
                        data: cursos,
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
                            {data: 'NOMBRE'},
                            {data: 'DESCRIPCION_CORTA'},
                            {data: 'DURACION'},
                            {data: 'ACTIVO', className:'dt-center'},
                            {data: 'ID', width:"15%"}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [[ 5, "DESC" ]],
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
                                    return `<a href="./?view=webinars-curso&menu=webinars-curso&id_curso=${data}" 
                                            class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" 
                                            data-placement="top" data-original-title="Editar webinar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="./?view=webinars-cursos-fechas&menu=webinars-cursos-fechas&id=${data}" 
                                            class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" 
                                            data-placement="top" data-original-title="Editar webinar">
                                                <i class="fas fa-calendar"></i>
                                            </a>
                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-webinar" 
                                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar webinar">
                                            <i class="fas fa-trash"></i>
                                            </a>`
                                            ;
                                    // return `
                                    // <form method='POST' action="./?view=webinars-curso&menu=webinars-curso">
                                    //     <input name="id_curso" value="${data}" hidden>
                                    //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                    //        <i class="la la-edit" ></i>
                                    //     </button>
                                    // </form>
                                    // `;
                                },
                            },
                            {
                                targets: 5,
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
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        // filtro_desc:function(a, b) {
        //     const idA = parseInt(a.ID, 10);
        //     const idB = parseInt(b.ID, 10);
        //     if(idA < idB){
        //         return 1;
        //     }
        //     if(idA > idB){
        //         return -1;
        //     }
        //     return 0;
        // },
        actualiza_tabla:function() {
            this.table.destroy();
            this.busca_cursos();
        },
        eliminar_webinar: async function(id) {
            
            let th = this;
            let put_data = {
                ID: id,
                ARCHIVADO: 1
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/webinar_eliminar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Webinar eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
                                location.reload();
                        })
                    }
                    else {
                        toastr.error(response.data.message);
                    }
            }) 
            .catch(function(error){
                console.log(error);
            });
        },
    }
});