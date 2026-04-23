axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        table:"",
    },
    mounted:function(){
        this.obtener_subscriptores();
        // boton_editar_producto
    },
    methods: {
        obtener_subscriptores:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/covidform/subscriptores/')
                .then(response => { 
                    console.log(response);
                    let subscriptores = response.data.data;
                    this.table = $('#datatable-subscriptores').DataTable({
                        responsive: true,
                        data: subscriptores,
                        columns: [
                            {data: 'NOMBRE', 
                                render: function(data, type, row, meta){
                                    return `${data} ${row["PRIMER_APELLIDO"]} ${row["SEGUNDO_APELLIDO"]}`;
                                }
                            },
                            {data: 'EDAD'},
                            {data: 'TELEFONO',
                                render: function(data, type, row, meta){
                                    return `Tel. ${data} <br> Email. ${row["EMAIL"]}`;
                                }
                            },
                            {data: 'SINTOMAS', 
                                render: function(data, type, row, meta) {
                                    if(data) {
                                        data = JSON.parse(data).join(', ');
                                    }else{
                                        data = 'Sin sintomas';
                                    }
                                    return data;
                                }
                            },
                            {data: 'PAISES_VISITADOS', 
                                render: function(data, type, row, meta){
                                    return data ? data : 'No ha visitado ningun país';
                                }
                            },
                            {data: 'CONTACTO_CON_PERSONAS_COVID'},
                            {data: 'PRUEBA_COVID_POSITIVA'},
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
                        columnDefs: [
                            {
                                // targets: 5,
                                // orderable: false,
                                // render: function(data, type, full, meta) { 
                                //     return `<a href="./?view=webinars-curso&menu=webinars-curso&id_curso=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar webinar">
                                //                 <i class="fas fa-edit"></i>
                                //             </a>`;
                                //     // return `
                                //     // <form method='POST' action="./?view=webinars-curso&menu=webinars-curso">
                                //     //     <input name="id_curso" value="${data}" hidden>
                                //     //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                //     //        <i class="la la-edit" ></i>
                                //     //     </button>
                                //     // </form>
                                //     // `;
                                // },
                            }
                        ],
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
    },
});