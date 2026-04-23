axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        table: "",
        usuario: "",
        fundacion: true
    },
    mounted: function()
    {
        this.busca_usuarios();
        let th = this;
        $("#datatable-usuarios").on("click", ".reestablecer-pass", function()
        {
            let id = $(this).attr("key");
            var email = th.usuarios.find(function(elem)
            {
                if(elem.ID == id) return elem.EMAIL;
            });
            th.usuario = email;
            th.restablecerContraseña_nuevo(th.usuario.EMAIL);
        });
    },
    methods:
    {
        init: function()
        {
            console.log("ok VUE");
        },
        busca_usuarios: function()
        {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/webinars/usuarios-alta/')
                .then(response =>
                {
                    let usuarios = response.data.data;
                    th.usuarios = usuarios;
                    for(var i = 0; i < usuarios.length; i++)
                    {
                        usuarios[i].FECHA_CREACION = usuarios[i].FECHA_CREACION.substr(0, 10).split('-').reverse().join('/');
                    }
                    this.table = $('#datatable-usuarios').DataTable(
                    {
                        responsive: true,
                        data: usuarios,
                        columns: [
                        {
                            data: null,
                            render: function(data, type, full, meta)
                            {
                                const nombreCompleto = `${full.NOMBRE} ${full.APELLIDOS || ""}`;
                                return `
                                <a href="./?view=cursos-usuarios-datos-usuario&menu=cursos-usuarios-datos-usuario&id=${full.ID_USUARIO_PUBLICO}">${nombreCompleto}</a>
                                `;
                            }
                        },
                        {
                            data: 'EMAIL'
                        },
                        {
                            data: 'ID_USUARIO_PUBLICO'
                        }],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        language:
                        {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron ventas",
                            infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix: "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords: "No se encontraron registros de venta",
                            emptyTable: "Aucune donnée disponible dans le tableau",
                            aria:
                            {
                                sortAscending: ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        columnDefs: [
                        {
                            targets: -1,
                            orderable: false,
                            render: function(data, type, full, meta)
                            {
                                return `
                                    <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 reestablecer-pass" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Reestablecer contraseña">
                                        <i class="far fa-envelope"></i>
                                    </a>
                                    `;
                            },
                        }],
                        footerCallback: function(row, data, start, end, display)
                        {
                            var column = 1;
                            var api = this.api(),
                                data;
                            // Remove the formatting to get integer data for summation
                            var intVal = function(i)
                            {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };
                            // Total over all pages
                            var total = api.column(column).data().reduce(function(a, b)
                            {
                                return intVal(a) + intVal(b);
                            }, 0);
                            // Total over this page
                            var pageTotal = api.column(column,
                            {
                                page: 'current'
                            }).data().reduce(function(a, b)
                            {
                                return intVal(a) + intVal(b);
                            }, 0);
                            // Update footer
                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
                            );
                        },
                    });
                    $('#export_print').on('click', function(e)
                    {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });
                    $('#export_copy').on('click', function(e)
                    {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });
                    $('#export_excel').on('click', function(e)
                    {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });
                    $('#export_csv').on('click', function(e)
                    {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });
                    $('#export_pdf').on('click', function(e)
                    {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                })
                .catch(function(error)
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Error al generar petición: " + error,
                        icon: "error",
                        comfirmButtonText: "Ok"
                    });
                })
        },
        actualiza_tabla: function()
        {
            this.table.destroy();
            this.busca_usuarios();
        },
        async restablecerContraseña_nuevo(email)
        {
            await axios.get(GLOBAL_APISERVER + '/private/usuarios/recuperapass/usuario/publicos/?email=' + email)
                .then(response =>
                {
                    if(response.data != null)
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Se te ha enviado un correo para recuperar tu contraseña",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        });
                    }
                    else
                    {
                        console.log("No hay datos");
                    }
                }).catch(response =>
                {
                    console.log("Error al generar petición: " + response);
                    Swal.fire(
                    {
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
        async sendEmailRecuperarPassword(data)
        {
            let url = `${GLOBAL_APISERVER}/private/usuarios/recuperapass/usuarios/publicos/?email=${this.usuario.EMAIL}`
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3187065&einstancia=${data.EMAIL_INSTANCIA}&tipo=recupera`;
            const resSendEmail = await axios.get(url);
            return resSendEmail;
        }
    },
});