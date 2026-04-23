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
           th.restablecerContraseña_nuevo(th.usuario.EMAIL);
        });

        $(document).on("click", ".drops1", function(){
            
            let id = $(this).attr("key");
            th.bloquear(id);
        });

        $(document).on("click", ".drops-archivar", function(){
            
            let id = $(this).attr("key");
            th.archivar(id);
        });
                $("#btn-exportar-mas-vistos").on("click", function() {
            const downloadUrl = `${GLOBAL_APISERVER}/private/custom-blogui/bloguis/mas-vistos/exportar/`;
            const button = $(this);
            button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Generando...');

            axios({
                url: downloadUrl,
                method: 'GET',
                responseType: 'blob',
            }).then((response) => {
                const blob = new Blob([response.data], { type: 'text/csv' });
                const link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                const fileName = 'top_5_bloguis_' + new Date().toISOString().slice(0, 10) + '.csv';
                link.download = fileName;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(link.href);
                button.prop('disabled', false).html('<i class="fa fa-trophy"></i> Top 5 Vistos (Excel)');
            }).catch(error => {
                toastr.error("No se pudo generar el reporte.");
                button.prop('disabled', false).html('<i class="fa fa-trophy"></i> Top 5 Vistos (Excel)');
            });
        });
    },
    methods: {
        init:function(){
        },
        busca_usuarios:function() {

        	let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/custom-blogui/allbloguis/')
                .then(response => { 
                    let usuarios = response.data.data;
                    th.usuarios = usuarios;
                    
                    for (var i = 0; i< usuarios.length; i++) {
                        usuarios[i].FECHA_CREACION = usuarios[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/');
                    }
                    
                    let _tabla =  this.table = $('#datatable-bloguis').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false, // Desactiva el combo para mostrar registros                        
                        responsive: true,
                        searching: true, // Oculta el cuadro de búsqueda por defecto
                        search: {
                            search: $('#customSearch').val() // Usa el valor del campo de búsqueda externo
                        },
                        data: usuarios,
                        columns: [
                            {data: 'ID'},
                            {data: 'NOMBRE',
                              render: function(data, type, full, meta){
                                return`
                                <!--a href="./?view=cursos-usuarios-datos-usuario&menu=cursos-usuarios-datos-usuario&id=${full.ID}">${data}</a-->
                                ${data}
                                `;
                              }
                            },
                            
                            {data: 'TITULO'},
                            {data: 'ESTATUS', 
                                render: function(data, type, full, meta){
                                    let estatus;
                                    
                                    if (data == "PUBLICADO"){
                                        estatus = `<strong>
                                                    <span class="label label-lg label-light-success label-inline">${data}</span>
                                                  </strong>
                                    `;
                                    } else if (data == "BORRADOR"){
                                        estatus = `<strong>
                                        <span class="label label-lg label-light-danger label-inline">${data}</span>
                                      </strong>
                                    `;
                                    } else{
                                        estatus = `<strong>
                                        <span class="label label-lg label-light-warning  label-inline">${data}</span>
                                      </strong>
                                    `;
                                    }
                                    
                                return estatus;
                              }
                            },

                            {data: 'FECHA_CREACION', 
                                render: function(data, type, full, meta){
                                return`
                                ${data}
                                `;
                              }
                            },

                            {data: 'FECHA_MODIFICACION'},
                            {data: 'VISTAS'},
                            {data: 'LIKES'},
                            {data: 'COMENTARIOS'},

                            {data: 'AUTHOR'}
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
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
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
                                    <!--a href="./?view=cursos-usuarios-conf-usuario&menu=cursos-usuarios-conf-usuario&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar curso">
                                                <i class="fas fa-edit"></i>
                                    </a>
                                    <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 reestablecer-pass" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Reestablecer contraseña">
                                    <i class="far fa-envelope"></i>
                                    </a-->

                                
                                
                                <div class="dropdown">
                                  <button class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item drops-archivar" key="${full.ID}" >Archivar</a>
                                    <a class="dropdown-item drops1" key="${full.ID}" >Bloquear</a>
                                  </div>
                                </div>
                                    `;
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

                    $('#customSearch').on('keyup', function() {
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
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                    
                })
                .catch(function (error) {
                    toastr.error("Error al obtener los bloguis");
                })
        },actualiza_tabla:function() {
            this.table.destroy();
            this.busca_usuarios();
        },
        async restablecerContraseña_nuevo(email) {
            await axios.get(GLOBAL_APISERVER + '/private/usuarios/recuperapass/usuario/publicos/?email=' + email)
            .then(response => {
              if(response.data != null){
                Swal.fire({
                  title: "¡Excelente!",
                  text: "Se te ha enviado un correo para recuperar tu contraseña",
                  icon: "success",
                  comfirmButtonText: "Ok"});
                       
                  }else{
                  }
              }).catch(response => {
                Swal.fire({
                    title: "Error",
                    text: "Error al generar petición: " + response,
                    icon: "error",
                    comfirmButtonText: "Ok"
                });
              });
            /*const url = `${GLOBAL_APISERVER}/private/usuarios/get/usuario/?email=${_email}`;
            const resResetPassword = await axios.get(url);
            if(resResetPassword.data.response === 'success') {
                const data = resResetPassword.data.data;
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
                
            }*/
        },
       
        async sendEmailRecuperarPassword(data) {
            let url = `${GLOBAL_APISERVER}/private/usuarios/recuperapass/usuarios/publicos/?email=${this.usuario.EMAIL}`
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3187065&einstancia=${data.EMAIL_INSTANCIA}&tipo=recupera`;

            const resSendEmail = await axios.get(url);
            return resSendEmail;
        },
        
        bloquear:function(id) {
            Swal.fire({
                title: '¿Estás seguro de que quieres bloquearlo?',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: `Si, bloquearlo`,
                cancelButtonText: `No, regresar`,
                icon: 'warning',
            })
            .then(async (result) => {
                if (result.isConfirmed) {
                    try {

                        let put_data = {
                            ID: id,
                            BLOQUEADO: 1
                        }
                        await axios.put(GLOBAL_APISERVER + '/private/custom-blogui/bloquear_articulos/', put_data
                        ).then(function(response) {
                            if(response.data.response == "success")
                            {
                                toastr.success(response.data.message);
                                th.actualiza_tabla();
                            }
                            else
                            {
                                Swal.fire({
                                    title: response.data.title,
                                    html: response.data.message,
                                    icon: "error",
                                    confirmButtonText: "Ok"
                                });
                            }
                        })
                        .catch(function(error){
                            toastr.error("Error al bloquear el blogui");
                        }); 


                    } catch (error) {
                        toastr.error("Error al bloquear el blogui");
                    }
                }
            })
        },

        archivar:function(id) {
            Swal.fire({
                title: '¿Estás seguro de que quieres archivarlo?',
                text: 'Esta acción no se puede deshacer',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: `Si, archivarlo`,
                cancelButtonText: `No, regresar`,
                icon: 'warning',
            })
            .then(async (result) => {
                if (result.isConfirmed) {
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/custom-blogui/bloguis/delete/?id=' + id);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.message);
                        this.actualiza_tabla();
                    }
                    else
                    {
                        Swal.fire({
                            title: response.data.title,
                            html: response.data.message,
                            icon: "error",
                            confirmButtonText: "Ok"
                        });
                    }
                }
            })
        }
    },
});