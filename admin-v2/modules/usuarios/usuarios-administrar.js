axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        usuario:"",
    },
    mounted:function(){
        this.busca_usuarios();
        let th = this;
        $("#datatable-usuarios").on("click", ".reestablecer-pass", function() {
            let id = $(this).attr("key");
            var email = th.usuarios.find(function(elem){
                if(elem.ID== id) return elem.EMAIL;
            });
            th.usuario = email;
            th.restablecerContraseña_nuevo(email.EMAIL);
        });
        $("#datatable-usuarios").on("click", ".cambiar-activo", function() {
            let id = $(this).attr("key");
            var activado = th.usuarios.find(function(elem){
                if(elem.ID== id) return elem.ACTIVO;
            });
            th.usuario = activado;
            const estado_deseado = th.usuario.ACTIVO === "1" ? "desactivar" : "activar";
            Swal.fire({
                title: '¿Estás seguro?',
                text: '¿Quieres '+estado_deseado+' este usuario?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, cambiar estado',
                cancelButtonText: 'Cancelar'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    await th.activado(th.usuario);
                }
            });
        });
    },
    methods: {
        init:function(){
            console.log("ok VUE");
        },
        busca_usuarios:function() {

        	let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/usuarios/allusuarios/')
                .then(response => { 
                    // console.log(response);
                    let usuarios = response.data.data;
                    th.usuarios = usuarios;
                    
                    for (var i = 0; i< usuarios.length; i++) {
                        usuarios[i].FECHA_CREACION = usuarios[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/');
                    }
                    
                    this.table = $('#datatable-usuarios').DataTable({
                        responsive: true,
                        data: usuarios,
                        columns: [
                            {data: 'NOMBRE',
                              render: function(data, type, full, meta){
                                return`
                                ${data}
                                `;
                              }
                            },
                            {data: 'USUARIO'},
                            {data: 'EMAIL'},
                            // {data: 'ACTIVO'},
                            {data: 'ID'},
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
                                render: function(data, type, full, meta) { 
                                    return `
                                    <a href="./?view=usuarios-conf-usuario&menu=usuarios-conf-usuario&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar Usuario">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 reestablecer-pass" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Recuperar Contraseña">
                                        <i class="fas fa-key"></i>
                                    </a>
                                    `;
                                },
                            },
                            {
                                targets: [3], 
                                render: function(data, type, row) {
                                    return data === '1' ? '<span class="label label-lg label-light-success label-inline">Activado</span>' : '<span class="label label-lg label-light-danger label-inline">Desactivado</span>';
                                }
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
                        drawCallback: function(settings) {
                            $('[data-toggle="tooltip"]').tooltip('dispose');
                            $('[data-toggle="tooltip"]').tooltip({
                                trigger: 'hover'
                            });
                        },
                    });
                    
                    $('[data-toggle="tooltip"]').tooltip();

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
            this.busca_usuarios();
        },
        async restablecerContraseña_nuevo(_email) {
            const url = `${GLOBAL_APISERVER}/public/usuarios/get/usuario/?email=${_email}`;
            const cambiarActivo = await axios.get(url);
            if(cambiarActivo.data.response === 'success') {
                const data = cambiarActivo.data.data;
                const sendMailPassword = await this.sendEmailRecuperarPassword(data);
                if(sendMailPassword.data.response === 'success') {
                    swal.fire({
                        title: '¡Correcto!',
                        text: 'Se ha enviado un correo para recuperar contraseña',
                        type: 'success',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });
                } else {
                    swal.fire({
                        title: '¡Error!',
                        text: 'No se pudo enviar el correo',
                        type: 'error',
                        icon: 'warning',
                        confirmButtonText: 'Aceptar'
                    });
                }
                
            }
        },
        async activado(_datos) {
            const estado = _datos.ACTIVO === "1" ? "0" : "1";

            const response = await axios.put(GLOBAL_APISERVER + '/private/usuarios/update/usuario/', {
                ID: _datos.ID,
                NOMBRE: _datos.NOMBRE,
                USUARIO: _datos.USUARIO,
                EMAIL: _datos.EMAIL,
                ACTIVO: estado
            });

            if (response.data.response === "success") {
                Swal.fire("¡Excelente!", "Estado del usuario actualizado", "success");
                this.actualiza_tabla();
            } else {
                toastr.error(response.data.message);
            }
        },
       
        async sendEmailRecuperarPassword(data) {
            console.log(this.usuario.EMAIL);
            let url = `${GLOBAL_APISERVER}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.usuario.EMAIL}`
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=4527512&einstancia=${data.EMAIL_INSTANCIA}&tipo=recupera`;

            const resSendEmail = await axios.get(url);
            return resSendEmail;
        }
    },
});