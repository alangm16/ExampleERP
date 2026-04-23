axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        table: "",
        usuario: "",
    },
    mounted: function()
    {
        this.busca_usuarios();
        let th = this;
        $(document).on("click", ".reestablecer-pass", function()
        {
            let id = $(this).attr("key");
            var email = app.usuarios.find(function(elem)
            {
                return elem.ID == id;
            });
            if(email)
            {
                app.usuario = email;
                app.restablecerContraseña_nuevo(app.usuario.EMAIL);
            }
        });
        $(document).on("click", ".reiniciar-pass", function()
        {
            let id = $(this).attr("key");
            var email = app.usuarios.find(function(elem)
            {
                return elem.ID == id;
            });
            if(email)
            {
                app.usuario = email;
                app.reiniciar_contraseña(app.usuario.EMAIL);
            }
        });
        $(document).on("click", ".modificar-pass", function()
        {
            let id = $(this).attr("key");
            var email = app.usuarios.find(function(elem)
            {
                return elem.ID == id;
            });
            if(email)
            {
                appModal.obj_perfil.id = id;
                app.usuario = email;
                appModal.obj_perfil.email = app.usuario.EMAIL
                $("#vue-modal-editar-pssw").modal('show');
            }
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
            axios.get(GLOBAL_APISERVER + '/private/usuarios/allusuarios/').then(response =>
            {
                let usuarios = response.data.data;
                let totalUsuarios = response.data.total;
                th.usuarios = usuarios;
                for(var i = 0; i < usuarios.length; i++)
                {
                    usuarios[i].FECHA_CREACION = usuarios[i].FECHA_CREACION.substr(0, 10).split('-').reverse().join('/');
                }
                this.table = $('#datatable-usuarios').DataTable(
                {
                    // dom: '<"#custom-search-container"f>rt<"bottom"lp><"clear">',
                    dom: '<"#custom-total-container"f>rt<"bottom"lp><"clear">',
                    dom: 'lrtip',
                    responsive: true,
                    autoWidth: false,
                    searching: true,
                    data: usuarios,
                    
                    columns: [
                    {
                        data: 'NOMBRE',
                        createdCell: function(td, cellData, rowData, row, col)
                        {
                            const nombreCompleto = `${rowData.NOMBRE} ${rowData.APELLIDOS || ""}`;
                            $(td).html(`
                                    <a href="./?view=ffl_alumnos-usuarios-datos-usuario&menu=ffl_alumnos-usuarios-datos-usuario&id=${rowData.ID}">${nombreCompleto}</a>
                                `);
                        }
                    },
                    {
                        data: 'EMAIL'
                    },
                    {
                        data: 'TELEFONO',
                        /* className: "text-center" */
                    },
                    {
                        data: 'FECHA_CREACION',
                        /* className: "text-center" */
                    },
                    {
                        data: null,
                        createdCell: function(td, cellData, rowData, row, col)
                        {
                            $(td).html(`
                                    <div class="btn-group dropdown">
                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown">
									        Opciones
									    </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="./?view=webinars-usuarios-conf-usuario&menu=webinars-usuarios-conf-usuario&id=${rowData.ID}">Editar</a>
                                            <a class="dropdown-item reestablecer-pass" key="${rowData.ID}">Recuperar contraseña</a>
                                            <a class="dropdown-item reiniciar-pass" key="${rowData.ID}">Reestablecer contraseña</a>
                                            <a class="dropdown-item modificar-pass" key="${rowData.ID}">Modificar contraseña</a>
                                        </div>
                                    </div>
                                `);
                        }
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
                        search: "",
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
                    drawCallback: function(settings)
                    {
                        let api = this.api();
                        let totalFiltrado = api.rows(
                        {
                            search: 'applied'
                        }).count();
                        $('#total-usuarios').text(`Total de usuarios: ${totalFiltrado}`);
                    },
                    footerCallback: function(row, data, start, end, display)
                    {
                        var column = 1;
                        var api = this.api(),
                            data;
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
                $('#custom-search-input').on('keyup', function() {
                    th.table.search(this.value).draw();
                    console.log(this.value)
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
                // Agregar la cantidad total de usuarios junto a la barra de búsqueda
                $('#total-usuarios').text(`Total de usuarios: ${totalUsuarios}`);
            });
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
        },

        async reiniciar_contraseña(email)
        {
            const confirmacion = await Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "¿Deseas restablecer la contraseña? Esta acción no se puede deshacer.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, restablecer",
                cancelButtonText: "Cancelar"
            });
            if(confirmacion.isConfirmed)
            {
                try
                {
                    const response = await axios.post(GLOBAL_APISERVER + '/private/usuarios/reestablecer-pass/usuario/publicos/?email=' + email);
                    if(response.response = "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Se ha enviado un correo para recuperar la contraseña.",
                            icon: "success",
                            confirmButtonText: "Ok"
                        });
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: "Error",
                            text: "Hubo un problema al intentar restablecer la contraseña.",
                            icon: "error",
                            confirmButtonText: "Ok"
                        });
                    }
                }
                catch (error)
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Hubo un problema al intentar restablecer la contraseña.",
                        icon: "error",
                        confirmButtonText: "Ok"
                    });
                }
            }
            else
            {
                Swal.fire(
                {
                    title: "Cancelado",
                    text: "El restablecimiento de contraseña fue cancelado.",
                    icon: "info",
                    confirmButtonText: "Ok"
                });
            }
        },

        async sendEmailRecuperarPassword(data)
        {
            let url = `${GLOBAL_APISERVER}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.usuario.EMAIL}`
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3187065&einstancia=${data.EMAIL_INSTANCIA}&tipo=recupera`;
            const resSendEmail = await axios.get(url);
            return resSendEmail;
        }
    },
});

var appModal = new Vue(
{
    el: '#vue-modal-editar-pssw',
    data:
    {
        obj_perfil:
        {
            id: "",
            email: "",
            new_password: "",
            confirm_password: "",
        },
        showPassword: false,
        showConfirmPassword: false
    },
    mounted: function() {},
    methods:
    {
        togglePasswordVisibility()
        {
            this.showPassword = !this.showPassword;
        },

        toggleConfirmPasswordVisibility()
        {
            this.showConfirmPassword = !this.showConfirmPassword;
        },

        async guardarContraseña()
        {
            if(this.obj_perfil.email == null || this.obj_perfil.email == "")
            {
                toastr.error("El email no puede estar en blanco");
                return;
            }
            else if(this.obj_perfil.new_password == null || this.obj_perfil.new_password == "")
            {
                toastr.error("ingrese una contraseña");
                return;
            }
            else if(this.obj_perfil.confirm_password == null || this.obj_perfil.confirm_password == "")
            {
                toastr.error("confirme una contraseña");
                return;
            }
            const password = this.obj_perfil.new_password;
            if(password.length < 8)
            {
                toastr.error("La contraseña debe tener al menos 8 caracteres");
                return;
            }
            if(!/[A-Z]/.test(password))
            {
                toastr.error("La contraseña debe contener al menos una letra mayúscula");
                return;
            }
            if(!/\d/.test(password))
            {
                toastr.error("La contraseña debe contener al menos un número");
                return;
            }
            if(this.obj_perfil.new_password !== this.obj_perfil.confirm_password)
            {
                toastr.error("Las contraseñas no coinciden");
                return;
            }
            else
            {
                await this.insertar_contaseña();
            }
        },

        async insertar_contaseña()
        {
            let
            {
                confirm_password,
                ...perfilSinConfirmacion
            } = this.obj_perfil;
            await axios.put(GLOBAL_APISERVER + '/private/usuarios/update/password/', perfilSinConfirmacion).then(function(response)
            {
                if(response.data.response == "success")
                {
                    Swal.fire("¡Excelente!", "Credenciales actualizadas", "success");
                    location.reload();
                }
                else
                {
                    Swal.fire("Error", response.data.message, "error");
                }
            })
        },
    }
});