axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ubicacion : 1,
        productos: [],
        usuarios:[],
        table:"",
    },
    mounted:function(){
        let th = this;
        this.busca_productos();
        // boton_editar_producto
         $("#datatable-productos").on("click", ".reestablecer-pass", function() {
                let id = $(this).attr("key");
                var email = th.usuarios.find(function(elem){
                    if(elem.PERMALINK == id) return elem.EMAIL;

                });

                th.recuperar_contraseña(email.EMAIL);

            });
        $("#datatable-productos").on("click", ".archivar-usuario", function() {
            let id = $(this).attr("key");
            Swal.fire({
                title: '¿Está seguro de archivar este usuario?',
                text: "El usuario ya no podrá hacer login y su buzz card y profile no seran visibles",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, archivar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.archivar_usuario(id);
                }
              });
        });
        $('#datatable-productos').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        init:function(){
            console.log("ok VUE");
            $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false });
        },
        recuperar_contraseña:function(email)
        {
            let th = this;
            axios
            .get(
             GLOBAL_APISERVER + '/public/usuarios/recuperapass/usuario/publicos/?email='+ email
             )
            .then(function(response) {
                if (response.data.response == "success") {
                Swal.fire({
                            title: "¡Excelente!",
                            text: "Se te ha enviado un correo para recuperar tu contraseña",
                            icon: "success",
                            comfirmButtonText: "Ok"
                })}else if (response.data.response == "error"){
                    Swal.fire({
                            title: "¡Error!",
                            text: "Usuario no encontrado",
                            icon: "error",
                            comfirmButtonText: "Ok"
                })
                }
            })
            .catch(function (error) {
                console.log(error);
            });

        },
        busca_productos:function() {

        	let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/buzzmexico/usuarios/')
                .then(response => { 
                    let usuarios = response.data.data;
                    th.usuarios = usuarios;
                    for (var i = 0; i< usuarios.length; i++) {
                        usuarios[i].FECHA_CREACION = usuarios[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/');
                    }
                    
                    this.table = $('#datatable-productos').DataTable({
                        responsive: true,
                        data: usuarios,
                        columns: [
                            {data: 'NOMBRE'},
                            {data: 'EMAIL'},

                            {data: 'PERMALINK'},
                            {data: 'HASHTAGS_USUARIO'},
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
                            infoEmpty:      "No se encontraron ventas",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros de venta",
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
                                    <a href="./?view=usuario-duplicar-usuario&menu=usuario-duplicar&permalink=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Duplicar usuario">
                                    <i class="fas fa-clone"></i>
                                    </a>
                                    `
                                    // <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 reestablecer-pass" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Reestablecer contraseña">
                                    //             <i class="far fa-envelope"></i>
                                    // </a>
                                    // <a class="btn btn-link-danger btn-hover-link-primary btn-sm btn-icon mr-2 archivar-usuario" key="${row["ID"]}" data-toggle="tooltip" data-placement="top" data-original-title="Archivar">
                                    //              <i class="fas fa-trash"></i>
                                    // </a>
                                    ;
                                },
                            }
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
        },actualiza_tabla:function() {
            this.table.destroy();
            this.busca_productos();
        },
        archivar_usuario : function(id) {
            put_data = {
                ID: id,
                ARCHIVADO: null
            }
            axios
                .put(`${GLOBAL_APISERVER}/private/buzzmexico/archivado/`, put_data)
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
            this.table.search(valor).draw();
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
