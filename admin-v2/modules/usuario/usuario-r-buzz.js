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
        localStorage.setItem('vistaUsuarioVisitada', '1'); //1 = Usuarios buzz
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
                    let _tabla = this.table = $('#datatable-productos').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false,
                        responsive: true,
                        searching: {
                            search: $('#customSearch').val()
                        },
                        data: usuarios,
                        columns: [
                            {data: "ID"},
                            {data: 'NOMBRE'},
                            {data: 'EMAIL'},
                            {data: 'PERMALINK'},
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
                                    <div class="dropdown">
										<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Opciones
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item btn-icon" href="./?view=usuario-cu-buzz&menu=usuario-cu-buzz&permalink=${data}">Editar usuario</a>
											<div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="./?view=usuario-duplicar-usuario&menu=usuario-r-buzz&permalink=${data}">Duplicar usuario</a>
                                            <a class="dropdown-item reestablecer-pass" key="${data}">Reestablecer contraseña</a>
                                            <a class="dropdown-item" href="https://hola.buzz/c/${data}" target="_blank">Ver tarjeta de presentación</a>
											<div class="dropdown-divider"></div>
											<a class="dropdown-item archivar-usuario" key="${row["ID"]}">Archivar</a>
                                        </div>
                                    </div>
                                    `;
                                },
                            },
                            {
                                targets: 1,
                                orderable: false,
                                render: function(data, type, row, meta) {
                                    let hashtags = row.HASHTAGS_USUARIO ? `<div style="font-size: .8em; color: #9B9B9B;"><b>${row.HASHTAGS_USUARIO}</b></div>` : '';
                                    return `
                                    <div style="width: 100%;">
                                    <div style="width: 10em;">${data}</div>
                                    ${hashtags}
                                    </div>
                                    `;
                                }
                            },
                            {
                                targets: 2,
                                orderable: false,
                                render: function(data, type, row, meta) { 
                                    return `<div style="width: 15em;">${data}</div>`;
                                }
                            },
                            {
                                targets: 3,
                                orderable: false,
                                render: function(data, type, row, meta) { 
                                    return `<div style="width: 13em;">${data}</div>`;
                                }
                            },
                        ],
                        footerCallback: function(row, data, start, end, display) {
                            var column = 1;
                            var api = this.api(), data;
        
                            var intVal = function(i) {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };
        
                            var total = api.column(column).data().reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);
        
                            var pageTotal = api.column(column, {page: 'current'}).data().reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);
        
                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
                            );
                        },
                    });
        
                    $('#customSearch').on('keyup', function () {
                        _tabla.search(this.value).draw();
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
                        th.table.button(3).trigger();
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
        actualiza_tabla:function() {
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
