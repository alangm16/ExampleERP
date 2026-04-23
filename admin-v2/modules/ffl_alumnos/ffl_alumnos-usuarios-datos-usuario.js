axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var detallesUsuario = new Vue(
{
    el: '#detallesUsuario',
    data:
    {
        usuario_id: '',
        creditos: 0,
        porcentaje_barra: 0,
        nombre_curso: '',
        fecha_inicio: '',
        usuario_id_publico: '',
        curso_id: '',
        nombre: '',
        email: '',
        telefono: '',
        birthdate: '',
        edit_nombre: '',
        edit_apellido: '',
        edit_email: '',
        edit_telefono: '',
        edit_birthdate: '',
        table:
        {},
        saldos: [],
        creditos_extra: 0,
        dropdown: 'webinars',
    },
    watch:
    {
        setUserData:
        {
            handler: 'getDetallesUsuario',
            immediate: true
        }
    },
    mounted: function()
    {
        let th = this;
        this.getWebinarsSaldos();
        this.getWebinarsInscrito();
        this.getTareasEntregadas();
        this.getCursosPagos();
        this.getTareas();
        this.getCursosInscrito();
    },
    methods:
    {
        prueba: async function(idDetalle, action, archivado, tipo)
        {
            console.log('hola clever prueba()')
            let actionText = action === "disable" ? "deshabilitar" : "habilitar";
            let confirmButtonText = action === "disable" ? "Deshabilitar" : "Habilitar";
            let icon = action === "disable" ? "warning" : "info";
            Swal.fire(
            {
                title: `¿Estás seguro de ${actionText} este ${tipo}?`,
                icon: icon,
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                confirmButtonText: confirmButtonText,
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.disableWebinarOCurso(idDetalle, archivado, tipo);
                }
            })
        },
        getDetallesUsuario: async function()
        {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + `/private/webinars/usuario/?id=${id}`)
                .then(response =>
                {
                    let usuario = response.data.data;
                    th.usuario = usuario[0];
                    //console.log(th.usuario);
                    this.usuario_id = th.usuario.ID;
                    //console.log(this.usuario_id);
                    th.usuario_id_publico = th.usuario.ID_USUARIO_PUBLICO;
                    if(th.usuario.APELLIDO == null || th.usuario.APELLIDO.length == 0)
                    {
                        th.nombre = th.usuario.NOMBRE;
                    }
                    else
                    {
                        th.nombre = th.usuario.NOMBRE + ' ' + th.usuario.APELLIDO;
                    }
                    th.email = th.usuario.EMAIL;
                    th.telefono = th.usuario.TELEFONO;
                    if(th.usuario.FECHA_NACIMIENTO == null)
                    {
                        th.birthdate = 'NA';
                    }
                    else
                    {
                        th.birthdate = th.usuario.FECHA_NACIMIENTO
                    }
                    th.edit_nombre = th.usuario.NOMBRE;
                    th.edit_apellido = th.usuario.APELLIDO;
                    th.edit_email = th.usuario.EMAIL;
                    th.edit_telefono = th.usuario.TELEFONO;
                    th.edit_birthdate = th.usuario.FECHA_NACIMIENTO;
                    this.getCreditosUsuario(this.usuario_id).then(creditos =>
                    {
                        th.creditos = creditos;
                        th.porcentaje_barra = th.creditos / 30 * 100;
                        th.porcentaje_barra = th.porcentaje_barra.toFixed(2) + '%';
                    });
                    this.getCreditosExtra(this.usuario_id);
                })
                .catch(function(error)
                {
                    console.log(error);
                })
        },
        btn_editar_usuario()
        {
            $("#modal-editar-usuario").modal("show");
            this.getDetallesUsuario();
        },
        editarUsuario: async function()
        {
            let th = this;
            let put_user = {
                ID_USUARIO_PUBLICO: th.usuario_id_publico,
                ID_USUARIO: th.usuario_id,
                NOMBRE: th.edit_nombre,
                APELLIDO: th.edit_apellido,
                EMAIL: th.edit_email,
                TELEFONO: th.edit_telefono,
                FECHA_NACIMIENTO: th.edit_birthdate,
                CREDITOS_EXTRA: th.creditos_extra
            }
            console.log(put_user);
            await axios.put(GLOBAL_APISERVER + "/private/webinars/editar-usuario/", put_user)
                .then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Datos actualizados",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                location.reload();
                            }
                            else
                            {
                                location.reload();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },
        getWebinarsSaldos: async function()
        {
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            await axios
                .get(GLOBAL_APISERVER + `/private/webinars/saldos/user/?id=${id}`)
                .then(response =>
                {
                    let saldos = response.data.data
                    console.log("saldos", saldos);
                    th.table1 = $('#datatable-saldos').DataTable(
                    {
                        responsive: true,
                        data: saldos,
                        searching: true,
                        dom:'<"top"l>rt<"bottom"ip>', 
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                        {
                            data: 'ID'
                        },
                        {
                            data: 'SALDO_TOTAL',
                            render: $.fn.dataTable.render.number(',', '.', 2, '$')
                        },
                        {
                            data: 'SALDO_TOTAL',
                            render: function(data, type, full, meta)
                            {
                                let tag_color = "label-light-primary";
                                let tag_text = "Saldado";
                                if(data != 0)
                                {
                                    if(data > 0)
                                    {
                                        tag_color = "label-light-success";
                                        tag_text = "Adelanto";
                                    }
                                    else
                                    {
                                        tag_color = "label-light-danger";
                                        tag_text = "Deuda";
                                    }
                                }
                                return `<p class="text-center"><span class="label label-lg ${tag_color} label-inline">${tag_text}</span></p>`;
                            }
                        },
                        {
                            data: 'NOMBRE',
                            render: function(value)
                            {
                                if(value.length > 30) return value.substr(0, 30) + '...';
                                return `<p  class="text-center">${value}</p>`
                            }
                        },
                        {
                            data: 'FECHA_ACTUALIZACION',
                            render: function(data)
                            {
                                return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                            }
                        }, ],
                        order: [],
                        language:
                        {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostrar _MENU_ saldos",
                            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ saldos en total  ",
                            infoEmpty: "No se encontraron saldos",
                            infoFiltered: "(Se encontraron _TOTAL_ saldos)",
                            infoPostFix: "",
                            loadingRecords: "Cargando registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No se encontraron registros",
                            aria:
                            {
                                sortAscending: ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        drawCallback: function() {
                            // Sube los controles 5px y los mueve 15px a la izquierda
                            $('#datatable-saldos_paginate').css({
                              'margin-top': '-30px',    // Sube los controles
                              'margin-left': '-30px'   // Ajuste horizontal que ya tenías
                            });
                          },
                    });
                    KTApp.unblockPage();
                    $('#custom-search-input').on('keyup', function()
                    {
                        th.table1.search(this.value).draw();
                    });
                })
                .catch(function(error)
                {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        getWebinarsInscrito: async function()
        {
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .get(GLOBAL_APISERVER + `/private/webinars/cursos/usuario2/?id=${id}`)
                .then(response =>
                {
                    let cursos = response.data.data
                    console.log("cursos", cursos);
                    th = this;
                    th.table2 = $('#datatable-webinars').DataTable(
                    {
                        responsive: true,
                        data: cursos,
                        searching: true,
                        dom:'<"top"l>rt<"bottom"ip>', 
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                        {
                            data: 'ID'
                        },
                        {
                            data: 'NOMBRE',
                            width: '15%',
                            render: function(data, type, row)
                            {
                                return data;
                            },
                            createdCell: function(td, cellData, rowData, row, col)
                            {
                                $(td).css(
                                {
                                    'white-space': 'normal',
                                    'word-wrap': 'break-word'
                                });
                            }
                        },
                        {
                            data: 'DESCRIPCION',
                            width: '20%',
                            render: function(data, type, row)
                            {
                                return data;
                            },
                            createdCell: function(td, cellData, rowData, row, col)
                            {
                                $(td).css(
                                {
                                    'white-space': 'normal',
                                    'word-wrap': 'break-word'
                                });
                            }
                        },
                        {
                            data: 'FECHA_INICIO',
                            render: function(data)
                            {
                                return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                            }
                        },
                        {
                            data: 'FECHA_FINAL',
                            render: function(data)
                            {
                                return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                            }
                        },
                        {
                            data: 'ARCHIVADO',
                            render: function(data)
                            {
                                if(data == 0)
                                {
                                    tag_color = "label-light-success";
                                    tag_text = "Activado";
                                }
                                else if(data == 1)
                                {
                                    tag_color = "label-light-danger";
                                    tag_text = "Desactivado";
                                }
                                return `<p class="text-center"><span class="label label-lg ${tag_color} label-inline">${tag_text}</span></p>`;
                            }
                        },
                        {
                            data: 'NOMBRE',
                            render: function(data, type, full, meta)
                            {
                                let disableText = full.ARCHIVADO == 0 ? 'Deshabilitar' : 'Habilitar';
                                let disableTitle = full.ARCHIVADO == 0 ? 'Deshabilitar curso' : 'Habilitar curso';
                                return `
                                        <div class="btn-group dropdown" data-key="${data}">
                                            <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle" data-toggle="dropdown">
                                                Opciones
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item send-email-link" data-key="${data}" title="Correo bienvenida">
                                                    Enviar correo
                                                </a>
                                                <a class="dropdown-item disable-webinar" data-key="${full.ID_DETALLE}" data-archivado="${full.ARCHIVADO}" title="${disableTitle}">
                                                    ${disableText}
                                                </a>
                                            </div>
                                        </div>
                                        `;
                            }
                        }],
                        order: [],
                        language:
                        {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostrar _MENU_ cursos",
                            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ cursos en total  ",
                            infoEmpty: "No se encontraron cursos",
                            infoFiltered: "(Se encontraron _TOTAL_ cursos)",
                            infoPostFix: "",
                            loadingRecords: "Cargando registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No se encontraron registros",
                            aria:
                            {
                                sortAscending: ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        drawCallback: function() {
                            // Sube los controles 5px y los mueve 15px a la izquierda
                            $('#datatable-webinars_paginate').css({
                              'margin-top': '-30px',    // Sube los controles
                              'margin-left': '-30px'   // Ajuste horizontal que ya tenías
                            });
                          },
                    });
                    KTApp.unblockPage();
                    $('#custom-search-input').on('keyup', function()
                    {
                        th.table2.search(this.value).draw();
                    });
                    $(document).on('click', '.send-email-link', function(event)
                    {
                        var dataKey = $(this).data('key');
                        detallesUsuario.sendEmailBienvenida(dataKey);
                    });
                    $(document).on('click', '.disable-webinar', function(event)
                    {
                        event.preventDefault();
                        console.log('hola clever webinar disable')
                        var id_curso = $(this).data('key');
                        var archivado = $(this).data('archivado');
                        var action = archivado === 0 ? "disable" : "enable";
                        th.prueba(id_curso, action, archivado, 'webinar');
                        // Determinar si se está deshabilitando o habilitando el curso
                    });
                })
                .catch(function(error)
                {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        getTareasEntregadas: async function()
        {
            var th;
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .get(GLOBAL_APISERVER + `/private/webinars/cursos/clases/entregas_by_alumno/?id_alumno=${id}`)
                .then(response =>
                {
                    let entregas = response.data.data
                    console.log("entregas", entregas);
                    th = this;
                    th.table3 = $('#datatable-tareasweb').DataTable(
                    {
                        responsive: true,
                        data: entregas,
                        searching: true,
                        dom:'<"top"l>rt<"bottom"ip>', 
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                        {
                            data: 'TITULO',
                            createdCell: function(td, cellData, rowData, row, col)
                            {
                                $(td).css(
                                {
                                    'white-space': 'normal',
                                    'word-wrap': 'break-word'
                                });
                            }
                        },
                        {
                            data: 'DESCRIPCION',
                            createdCell: function(td, cellData, rowData, row, col)
                            {
                                $(td).css(
                                {
                                    'white-space': 'normal',
                                    'word-wrap': 'break-word'
                                });
                            }
                        },
                        {
                            data: 'CLASE',
                            createdCell: function(td, cellData, rowData, row, col)
                            {
                                $(td).css(
                                {
                                    'white-space': 'normal',
                                    'word-wrap': 'break-word'
                                });
                            }
                        },
                        {
                            data: 'FECHA_CREACION'
                        },
                        {
                            data: 'CALIFICACION'
                        }],
                        order: [],
                        language:
                        {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostrar _MENU_ cursos",
                            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ tareas en total  ",
                            infoEmpty: "No se encontraron tareas entregadas por el alumno",
                            infoFiltered: "(Se encontraron _TOTAL_ cursos)",
                            infoPostFix: "",
                            loadingRecords: "Cargando registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No se encontraron registros",
                            aria:
                            {
                                sortAscending: ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        drawCallback: function() {
                            // Sube los controles 5px y los mueve 15px a la izquierda
                            $('#datatable-tareasweb_paginate').css({
                              'margin-top': '-30px',    // Sube los controles
                              'margin-left': '-30px'   // Ajuste horizontal que ya tenías
                            });
                          },
                    });
                    KTApp.unblockPage();
                    $('#custom-search-input').on('keyup', function()
                    {
                        th.table3.search(this.value).draw();
                    });
                })
                .catch(function(error)
                {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        getCursosPagos: async function()
        {
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(GLOBAL_APISERVER + `/private/cursos/pagos/usuario/?id=${id}`)
                .then(response =>
                {
                    let pagos = response.data.data
                    let th = this;
                    th.table4 = $('#datatable-pagos').DataTable(
                    {
                        responsive: true,
                        data: pagos,
                        searching: true,
                        dom:'<"top"l>rt<"bottom"ip>', 
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                        {
                            data: 'ID'
                        },
                        {
                            data: 'TOTAL',
                            render: $.fn.dataTable.render.number(',', '.', 2, '$')
                        },
                        {
                            data: 'TIPO_DE_PAGO'
                        },
                        {
                            data: 'STATUS'
                        },
                        {
                            data: 'NOMBRE'
                        },
                        {
                            data: 'FECHA_CREACION',
                            render: function(data)
                            {
                                return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                            }
                        }, ],
                        order: [],
                        language:
                        {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostrar _MENU_ pagos",
                            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ pagos en total  ",
                            infoEmpty: "No se encontraron pagos",
                            infoFiltered: "(Se encontraron _TOTAL_ pagos)",
                            infoPostFix: "",
                            loadingRecords: "Cargando registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No se encontraron registros",
                            aria:
                            {
                                sortAscending: ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        drawCallback: function() {
                            // Sube los controles 5px y los mueve 15px a la izquierda
                            $('#datatable-pagos_paginate').css({
                              'margin-top': '-30px',    // Sube los controles
                              'margin-left': '-30px'   // Ajuste horizontal que ya tenías
                            });
                          },
                    });
                    KTApp.unblockPage();
                    $('#custom-search-input').on('keyup', function()
                    {
                        th.table4.search(this.value).draw();
                    });
                })
                .catch(function(error)
                {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        getCursosInscrito: async function()
        {
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .get(GLOBAL_APISERVER + `/private/cursos/pagados/usuario/?id=${id}`)
                .then(response =>
                {
                    let cursos = response.data.data
                    console.log("cursos", cursos);
                    let th = this;
                    // Asigna la tabla a la propiedad "table" del objeto Vue
                    th.table5 = $('#datatable-cursos').DataTable(
                    {
                        responsive: true,
                        data: cursos,
                        searching: true,
                        dom:'<"top"l>rt<"bottom"ip>', 
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                            {
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'FECHA_CREACION',
                                render: function(data)
                                {
                                    return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                                }
                            },
                            {
                                data: 'ARCHIVADO',
                                render: function(data)
                                {
                                    if(data == 0)
                                    {
                                        tag_color = "label-light-success";
                                        tag_text = "Activado";
                                    }
                                    else if(data == 1)
                                    {
                                        tag_color = "label-light-danger";
                                        tag_text = "Desactivado";
                                    }
                                    return `<p class="text-center"><span class="label label-lg ${tag_color} label-inline">${tag_text}</span></p>`;
                                }
                            },
                            {
                                data: 'NOMBRE',
                                render: function(data, type, full, meta)
                                {
                                    let disableText = full.ARCHIVADO == 0 ? 'Deshabilitar' : 'Habilitar';
                                    let disableTitle = full.ARCHIVADO == 0 ? 'Deshabilitar curso' : 'Habilitar curso';
                                    return `
                                            <div class="btn-group dropdown data-key="${data}"">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle" data-toggle="dropdown">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item send-email-link-cursos" data-key="${data}" title="Correo bienvenida">
                                                        Enviar correo
                                                    </a>
                                                    <a class="dropdown-item disable-curso" data-key="${full.ID}" data-archivado="${full.ARCHIVADO}" title="${disableTitle}">
                                                        ${disableText}
                                                    </a>
                                                </div>
                                            </div>
                                            `;
                                }
                            }
                        ],
                        order: [],
                        language:
                        {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostrar _MENU_ cursos",
                            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ cursos en total  ",
                            infoEmpty: "No se encontraron cursos",
                            infoFiltered: "(Se encontraron _TOTAL_ cursos)",
                            infoPostFix: "",
                            loadingRecords: "Cargando registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No se encontraron registros",
                            aria:
                            {
                                sortAscending: ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        drawCallback: function() {
                            // Sube los controles 5px y los mueve 15px a la izquierda
                            $('#datatable-cursos_paginate').css({
                              'margin-top': '-30px',    // Sube los controles
                              'margin-left': '-30px'   // Ajuste horizontal que ya tenías
                            });
                          },
                    });
                    KTApp.unblockPage();
                    $('#custom-search-input').on('keyup', function()
                    {
                        th.table5.search(this.value).draw();
                    });
                    $(document).on('click', '.send-email-link-cursos', function(event)
                    {
                        event.preventDefault();
                        var dataKey = $(this).data('key');
                        detallesUsuario.sendEmailBienvenida(dataKey);
                    });
                    $(document).on("click", ".disable-curso", function()
                    {
                        let id = $(this).data("key");
                        var archivado = $(this).data('archivado');
                        var action = archivado === 0 ? "disable" : "enable";
                        th.prueba(id, action, archivado, 'curso');
                    });
                })
                .catch(function(error)
                {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        getTareas: async function()
        {
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            })
            await axios.get(GLOBAL_APISERVER + `/private/cursos/evidencias-por-usuario/?id=${id}`)
                .then(response =>
                {
                    let evidencias = response.data.data;

                    let th = this;
                    th.table6 = $('#datatable-tareas').DataTable(
                    {
                        responsive: true,
                        data: evidencias,
                        searching: true,
                        dom:'<"top"l>rt<"bottom"ip>', 
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                        {
                            data: 'ID'
                        },
                        {
                            data: 'CLASE'
                        },
                        {
                            data: 'MODULO'
                        },
                        {
                            data: 'CURSO'
                        },
                        {
                            data: 'FECHA_CREACION',
                            render: function(data)
                            {
                                return `<p> ${moment(data).format("DD/MM/YYYY")} </p>`;
                            }
                        },
                        {
                            data: 'ARCHIVO',
                            render: function(data)
                            {
                                if(data != '')
                                {
                                    return `<a href="${GLOBAL_REPOSERVER + '/public/' + data}" target="_blank" class="btn btn-light btn-hover-primary d-inline-block text-center" style="width: 40px; height: 40px; line-height: 20px;" title="Descargar archivo" download>
                                                <i class="fas fa-file-pdf text-primary"></i>
                                            </a>`;
                                }
                                else
                                {
                                    return `<p></p>`;
                                }
                            }
                        }],
                        order: [],
                        language:
                        {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostrar _MENU_ tareas",
                            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ cursos en total  ",
                            infoEmpty: "No se encontraron tareas",
                            infoFiltered: "(Se encontraron _TOTAL_ tareas)",
                            infoPostFix: "",
                            loadingRecords: "Cargando registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No se encontraron registros",
                            aria:
                            {
                                sortAscending: ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        drawCallback: function() {
                            // Sube los controles 5px y los mueve 15px a la izquierda
                            $('#datatable-tareas_paginate').css({
                              'margin-top': '-30px',    // Sube los controles
                              'margin-left': '-30px'   // Ajuste horizontal que ya tenías
                            });
                          },
                    });
                    $('#custom-search-input').on('keyup', function()
                    {
                        th.table6.search(this.value).draw();
                    });
                    KTApp.unblockPage();
                })
                .catch(function(error)
                {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        async getCreditosUsuario(usuario_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/creditos-usuario/?id_usuario=' + usuario_id);
            let creditos = response.data.data;
            return creditos;
        },
        async getCreditosExtra(usuario_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/creditos-extra/?id_usuario=' + usuario_id);
            this.creditos_extra = response.data.data;
            console.log(this.creditos_extra);
        },
        async recuperarContrasena()
        {
            await axios.get(GLOBAL_APISERVER + '/private/usuarios/recuperapass/usuario/publicos/?email=' + this.email)
                .then(response =>
                {
                    console.log("contraseña recuperada", response);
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
                        Swal.fire(
                        {
                            title: "Error",
                            text: "No se encontró el correo electrónico",
                            icon: "error",
                            comfirmButtonText: "Ok"
                        });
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
        },
        showTab(tabId)
        {
            document.querySelectorAll('.card-body').forEach(tabContent =>
            {
                tabContent.style.display = 'none';
            });
            const selectedTab = document.getElementById(tabId);
            if(selectedTab)
            {
                selectedTab.style.display = 'block';
            }
            document.querySelectorAll('.nav-link').forEach(tab =>
            {
                tab.classList.remove('active');
            });
            const tabMap = {
                'div-saldos': 'tab-saldos',
                'div-webinars': 'tab-webinars',
                'div-tareasweb': 'tab-tareasweb',
                'div-cursos': 'tab-cursos',
                'div-pagos': 'tab-pagos',
                'div-tareas': 'tab-tareas'
            };
            if(tabMap[tabId])
            {
                const activeTab = document.getElementById(tabMap[tabId]);
                if(activeTab)
                {
                    activeTab.classList.add('active');
                }
            }
        },
        async sendEmailBienvenida(nombre_curso)
        {
            console.log("curso param", nombre_curso);
            const post_data = {
                NOMBRE_CURSO: nombre_curso, //webinars y congreso
                //FECHA_INICIO: this.fecha_inicio //solo webinars de momento
            };
            let template = this.es_congreso ? "bienvenida-congreso" : "bienvenida";
            const respEmail = await axios.post(
                `${GLOBAL_APISERVER}/public/website/email_usuario_publico/?correo=` + this.email + `&template=${template}`,
                post_data);
            if(respEmail.data.response === 'success')
            {
                Swal.fire(
                {
                    title: "¡Excelente!",
                    text: "Se ha enviado el correo de bienvenida al usuario",
                    icon: "success",
                    comfirmButtonText: "Ok"
                });
            }
        },
        async disableWebinarOCurso(id_curso, estado, tipo)
        {
            let nuevo_estado = estado === 0 ? 1 : 0;
            let put_data = {
                ID_WEBINAR: id_curso,
                ID_CURSO: id_curso,
                ID_USUARIO: this.usuario_id,
                ESTADO: nuevo_estado
            }
            let response;
            if(tipo == "webinar")
            {
                console.log("webinar servicio");
                response = await axios.post(`${GLOBAL_APISERVER}/private/webinars/archivar_webinar/`, put_data);
            }
            else
            {
                console.log("curso servicio");
                response = await axios.post(`${GLOBAL_APISERVER}/private/cursos/archivar_curso/`, put_data);
            }
            if(response.data.response === "success")
            {
                console.log("response", response);
                let mensaje = nuevo_estado === 0 ? `${tipo} habilitado` : `${tipo} deshabilitado`;
                Swal.fire(
                {
                    title: "¡Excelente!",
                    text: mensaje,
                    icon: "success",
                    confirmButtonText: "Ok"
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        location.reload();
                    }
                })
            }
            else
            {
                Swal.fire(
                {
                    title: "Error",
                    text: `Error al deshabilitar el ${tipo} para el usuario`,
                    icon: "error",
                    comfirmButtonText: "Ok"
                });
            }
        }
    }
});