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
        /*
        $("#btn-descargar-estadisticas").on("click", function() {
            console.log("Iniciando descarga de estadísticas masivas con Axios...");
            const downloadUrl = `${GLOBAL_APISERVER}/private/custom-blogui/usuarios/estadisticas/exportar/`;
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
                const fileName = 'estadisticas_usuarios_' + new Date().toISOString().slice(0, 10) + '.csv';
                link.download = fileName;
                link.click();
                window.URL.revokeObjectURL(link.href);
                button.prop('disabled', false).html('<i class="fa fa-file-excel"></i> Descargar todo (Excel)');
            }).catch(error => {
                console.error("Error al descargar el archivo:", error);
                alert("No se pudo generar el reporte. Revisa la consola para más detalles.");
                button.prop('disabled', false).html('<i class="fa fa-file-excel"></i> Descargar todo (Excel)');
            });
        });*/
        $("#btn-exportar-usuarios").on("click", function() {
            console.log("Iniciando exportación de usuarios verificados con Axios...");
            const downloadUrl = `${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/exportar/`;
            const button = $(this);
            button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Exportando...');

            axios({
                url: downloadUrl,
                method: 'GET',
                responseType: 'blob', 
            }).then((response) => {
                const blob = new Blob([response.data], { type: 'text/csv' });
                const link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                const fileName = 'usuarios_verificados_' + new Date().toISOString().slice(0, 10) + '.csv';
                link.download = fileName;
                document.body.appendChild(link); 
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(link.href);
                button.prop('disabled', false).html('<i class="fa fa-download"></i> Exportar Usuarios (Excel)');
            }).catch(error => {
                console.error("Error al exportar usuarios:", error);
                alert("No se pudo generar el reporte. Revisa la consola para más detalles.");
                button.prop('disabled', false).html('<i class="fa fa-download"></i> Exportar Usuarios (Excel)');
            });
        });
        
        /*
        $("#btn-generar-recomendaciones").on("click", function() {
            const button = $(this);
            const workerUrl = `${GLOBAL_APISERVER}/private/custom-blogui/recomendaciones/procesar-lote/`;
            const statusUrl = `${GLOBAL_APISERVER}/private/custom-blogui/recomendaciones/estado/`;
            
            let totalUsuarios = 0;
            let usuariosProcesados = 0;
            function procesarLote(pagina = 1) {
                axios.post(workerUrl, { pagina: pagina })
                    .then(response => {
                        const data = response.data;
                        usuariosProcesados += data.procesados;


                        if (totalUsuarios > 0) {
                            const porcentaje = Math.floor((usuariosProcesados / totalUsuarios) * 100);
                            button.html(`<i class="fa fa-spinner fa-spin"></i> Generando... ${porcentaje}%`);
                        }


                        if (data.terminado === false) {
                            procesarLote(pagina + 1);
                        } else {

                            button.prop('disabled', false).html('<i class="fas fa-sync"></i> Generar Lista de Recomendaciones');
                            Swal.fire('¡Completado!', `Se generó la lista para ${usuariosProcesados} usuarios.`, 'success');
                        }
                    })
                    .catch(error => {
                        console.error(`Error procesando el lote de la página ${pagina}:`, error);
                        button.prop('disabled', false).html('<i class="fas fa-sync"></i> Generar Lista de Recomendaciones');
                        Swal.fire('Error', 'El proceso falló durante la generación. Revisa la consola.', 'error');
                    });
            }
            Swal.fire({
                title: '¿Generar la lista de recomendaciones?',
                text: "Este proceso se ejecutará por lotes para optimizar el rendimiento y no sobrecargar el servidor.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, generar ahora',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Preparando...');
                
                    axios.get(statusUrl).then(res => {
                        totalUsuarios = res.data.data.total_a_procesar;

                        if (totalUsuarios === 0) {
                            Swal.fire('Nada que hacer', 'No se encontraron usuarios activos para generar recomendaciones.', 'info');
                            button.prop('disabled', false).html('<i class="fas fa-sync"></i> Generar Lista de Recomendaciones');
                            return;
                        }
                        procesarLote(1);

                    }).catch(err => {
                        Swal.fire('Error de Conexión', 'No se pudo obtener el total de usuarios para iniciar. Revisa la consola.', 'error');
                        button.prop('disabled', false).html('<i class="fas fa-sync"></i> Generar Lista de Recomendaciones');
                    });
                }
            });
        });
        */

        /*
        $("#btn-enviar-recomendaciones").on("click", function() {

            const button = $(this);
            const workerUrl = `${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/enviar-recomendaciones-lote/`;
            

            let enviadosTotal = 0;
            let erroresTotal = 0;
            function enviarLote(pagina = 1) {

                axios.post(workerUrl, { pagina: pagina })
                    .then(response => {
                        const data = response.data;

                        enviadosTotal += data.enviados;
                        erroresTotal += data.errores;

                        button.html(`<i class="fa fa-spinner fa-spin"></i> Enviando lote ${pagina}...`);


                        if (data.terminado === false) {
                            enviarLote(pagina + 1);
                        } else {

                            button.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Enviar Recomendaciones');
                            Swal.fire(
                                '¡Envío Completado!',
                                `Se procesaron todos los lotes. Total de enviados: ${enviadosTotal}, Errores: ${erroresTotal}.`,
                                'success'
                            );
                        }
                    })
                    .catch(error => {

                        console.error(`Error procesando el lote de envío (página ${pagina}):`, error);
                        button.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Enviar Recomendaciones');
                        Swal.fire(
                            'Error en el Envío',
                            'El proceso falló durante el envío de un lote. Revisa la consola para más detalles.',
                            'error'
                        );
                    });
            }


            Swal.fire({
                title: '¿Iniciar envío masivo por lotes?',
                text: "Este proceso enviará los correos en pequeños grupos para garantizar la entrega y no sobrecargar el servidor.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, iniciar envío',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Iniciando envío...');
                    enviarLote(1); 
                }
            });
        });    
        */
    },
    methods: {
        init:function(){
            console.log("ok VUE");
        },
busca_usuarios: function() {

    let th = this;
    axios
        .get(GLOBAL_APISERVER + '/private/custom-blogui/allusuarios/')
        .then(response => {
            let usuarios = response.data.data;
            th.usuarios = usuarios;

            for (var i = 0; i < usuarios.length; i++) {
                usuarios[i].FECHA_CREACION = usuarios[i].FECHA_CREACION.substr(0, 10).split('-').reverse().join('/');
            }

            let _tabla = this.table = $('#datatable-usuarios').DataTable({
                pageLength: 100,
                dom: 'lrtip',
                destroy: true,
                lengthChange: false,
                responsive: true,
                searching: true,
                search: {
                    search: $('#customSearch').val()
                },
                data: usuarios,
                columns: [
                    { data: 'ID' },
                    {
                        data: 'NOMBRE',
                        render: function(data, type, full, meta) {
                            return `${data}`;
                        }
                    },
                    { data: 'EMAIL' },
                    {
                        data: 'NUM_ARTICULOS',
                        render: function(data, type, full, meta) {
                            return `${data}`;
                        }
                    },
                    {
                        data: 'FECHA_CREACION',
                        render: function(data, type, full, meta) {
                            return `${data}`;
                        }
                    },
                    { data: 'ID' }, 
                    { data: 'ID' }  
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],

                language: { 
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron registros",
                    infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "Aucune donnée disponible dans le tableau",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                columnDefs: [
                    {
                        targets: -2, 
                        orderable: false,
        render: function(data, type, full, meta) {
                                    return `
                                        <a href="./?view=blogui-mail-estadisticas&menu=blogui-mail-estadisticas&id=${data}" class="btn btn-sm btn-icon btn-light-primary" title="Ver estadísticas">
                                            <i class="fas fa-chart-bar"></i>
                                        </a>
                                    `;
        }
                    },
                    {
                        targets: -1, 
                        orderable: false,
                        render: function(data, type, full, meta) {
                            return `
                                <div class="dropdown">
                                  <button class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="#">Archivar</a>
                                    <a class="dropdown-item drops1" key="${data}" >Bloquear</a>
                                  </div>
                                </div>
                            `;
                        },
                    }
                ],
                footerCallback: function(row, data, start, end, display) {
                },
            });

            $('#customSearch').on('keyup', function() {
                _tabla.search(this.value).draw();
            });
        })
        .catch(function(error) {
            console.log(error);
        })
},
        actualiza_tabla:function() {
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
                    console.log("No hay datos");
                  }
              }).catch(response => {
                console.log("Error al generar petición: " + response);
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
                            ID: parseInt(id),
                            BLOQUEADO: 1
                        }
                       console.log(put_data);
                        await axios.put(GLOBAL_APISERVER + '/private/custom-blogui/bloquear_usuarios/', put_data
                        ).then(function(response) {
                   
                        })
                        .catch(function(error){
                            console.log(error);
                        }); 


                    } catch (error) {
                        console.error('Error al actualizar cambio valor:', error);
                        // Manejo de errores
                    }                  
                    //await axios.delete(`${GLOBAL_APISERVER}/private/blog/articulo/seccion/?seccion=${id}`)
                    //location.reload()

                    //await axios.put(`${GLOBAL_APISERVER}/private/blog/articulo/activo/`,put_data)
                }
            })
        }
    },

    
});