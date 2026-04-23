axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        empresas: [],
        tableEmpresas: "",
    },
    mounted:function(){
        let th = this;
        this.buscar_empresas();
        // boton_editar_producto
        $("#datatable-empresas").on("click", ".archivar-empresa", function() {
            let id = $(this).attr("key");
            Swal.fire({
                title: '¿Está seguro de archivar esta empresa?',
                text: "Todos los datos se perderán",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, archivar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.archivar_empresa(id);
                }
              });
        });
        $('#datatable-empresas').on('draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        buscar_empresas:function() {
        	let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/buzzmexico/empresas/all/')
                .then(response => { 
                    console.log(response);
                    let empresas = response.data.data;
                    th.empresas = empresas;
                    for (let i = 0; i< empresas.length; i++) {
                        empresas[i].FECHA_CREACION = empresas[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/');
                    }
                    
                    this.tableEmpresas = $('#datatable-empresas').DataTable({
                        responsive: true,
                        data: empresas,
                        columns: [
                            {data: 'ID'},
                            {data: 'NOMBRE'},
                            {data: 'PERMALINK'},
                            {data: 'HASHTAG'},
                            {data: 'FECHA_CREACION'},
                            {data: 'PERMALINK'}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron empresas",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros de empresas",
                            emptyTable:     "Aucune donnée disponible dans le tableau",
                            aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, row, meta) {
                                    return `
                                    <div style="width: 10em;">
                                        <a href="./?view=usuario-perfil-empresarial&menu=usuario-perfil-empresarial&permalink=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar empresa">
                                            <i class="fas fa-edit"></i>
                                            </a>
                                            <a class="btn btn-link-danger btn-hover-link-primary btn-sm btn-icon mr-2 archivar-empresa" key="${row["ID"]}" data-toggle="tooltip" data-placement="top" data-original-title="Archivar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <a href="https://hola.buzz/${data}/access" target="_blank" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Registrar">
                                            <i class="fas fa-eye"></i> 
                                        </a>
                                    </div>
                                    `;
                                },
                            },
                            {
                                targets: 1,
                                orderable: false,
                                render: function(data, type, row, meta) { 
                                        return `<div style="width: 8em;">${data}</div>`;
                                }
                            },
                        ],
                        footerCallback: function(row, data, start, end, display) {

                                var column = 1;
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
                    this.buscadorTeclado();
                    this.setDataSearch(sessionStorage.getItem("parametroBusqueda") || '');
    
                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.tableEmpresas.button(0).trigger();
                    });

                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.tableEmpresas.button(1).trigger();
                    });

                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.tableEmpresas.button(2).trigger();
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.tableEmpresas.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.tableEmpresas.button(4).trigger();
                    });
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla:function() {
            this.tableEmpresas.destroy();
            this.buscar_empresas();
        },
        archivar_empresa : function(id) {
            put_data = {
                ID: id,
                ARCHIVADO: null
            }
            axios
                .put(`${GLOBAL_APISERVER}/private/buzzmexico/archivar_empresa/`, put_data)
                .then(response => {
                    if(response.data.response === "success") {
                        Swal.fire("¡Excelente!", "Usuario archivado", "success");
                        this.actualiza_tabla();
                    }else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },
        setDataSearch(valor){
            let inputParam = document.getElementsByClassName("form-control");
            inputParam[1].value = valor;
            this.tableEmpresas.search(valor).draw();
        },
        buscadorTeclado(){
            document.addEventListener('keyup', (event) => {
                if((event.code >= 'Digit0' && event.code <= 'KeyZ') || (event.code >= 'Numpad0' && event.code <= 'Numpad9') || event.key == 'Backspace'){
                    let inputParam = document.getElementsByClassName("form-control");
                    let valueParam;
                    event.code == 'Backspace' ? valueParam = inputParam[1].value : valueParam = inputParam[1].value;
                    sessionStorage.setItem("parametroBusqueda",valueParam);
                }
            })
        }
    },

});