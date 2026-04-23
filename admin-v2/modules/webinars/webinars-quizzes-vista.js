axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        productos: [],
    },

    mounted: function()
    {
        this.get_productos();
    },

    methods:
    {
        get_productos: async function(filtro = "")
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/webinars/obtener_quizzes_full/', { params: { filtro: filtro } });
            this.productos = response.data.data;
            appSubheader.total_de_resultados = response.data.total;
        },

        show_modal_editar: async function(_id)
        {
            appModal.limpiar_campos();
            let response = await axios.get(GLOBAL_APISERVER + '/private/webinars/obtener_quizz_por_id/', { params: { ID: _id } });
            appModal.obj_producto.ID = response.data.data.ID;
            appModal.obj_producto.ID_WEBINAR = response.data.data.ID_WEBINAR;
            appModal.obj_producto.NOMBRE = response.data.data.NOMBRE;
            appModal.obj_producto.DESCRIPCION = response.data.data.DESCRIPCION;
            appModal.opcion = "editar";
            $("#modal-titulo").html('Editar producto');
            $("#vue-modal-insertar-editar").modal('show');

            this.$nextTick(() => {
                if(appModal.obj_producto.ID_WEBINAR) {
                    $('#webinar-select').val(appModal.obj_producto.ID_WEBINAR).trigger('change');
                }
            });
        },

        modificar_contenido: async function(idQuizz)
        {
            const url = `./?view=webinars-quizzes-cargar-preguntas&menu=webinars-quizzes-cargar-preguntas&ID_QUIZZ=${idQuizz}`;
            window.open(url, '_blank');
        },

        eliminar_registro: async function(id)
        {
            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "Esta acción archivará el quiz permanentemente",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    try
                    {
                        let response = await axios.delete(GLOBAL_APISERVER + '/private/webinars/delete_quizz/', {params: {id: id}});
                        if(response.data.response === "success")
                        {
                            Swal.fire(
                            {
                                title: "¡Eliminado!",
                                text: "El quiz ha sido archivado correctamente",
                                icon: "success",
                                confirmButtonText: "Aceptar"
                            });
                            this.get_productos();
                        }
                        else
                        {
                            Swal.fire(
                            {
                                title: "Error",
                                text: response.data.message || "No se pudo eliminar el quiz",
                                icon: "error",
                                confirmButtonText: "Aceptar"
                            });
                        }
                    }
                    catch(error)
                    {
                        Swal.fire(
                        {
                            title: "Error",
                            text: "Ocurrió un error al eliminar el quiz",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                }
            });
        },
    },
});

var appSubheader = new Vue(
{
    el: '#vue-app-subheader',
    data:
    {
        total_de_resultados: "",
        filtro: ""
    },

    methods:
    {
        show_modal_insertar: function()
        {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";
            $("#modal-titulo").html('Nuevo quizz');
            $("#vue-modal-insertar-editar").modal('show');
        },

        aplicar_filtro: function()
        {
            app.get_productos(this.filtro);
        }
    },
});

var appModal = new Vue(
{
    el: '#vue-modal-insertar-editar',
    data:
    {
        opcion: "",
        obj_producto:
        {
            ID: "",
            ID_WEBINAR: "",
            NOMBRE: "",
            DESCRIPCION: "",
        },
        webinars: [],
    },

    mounted: function()
    {
        this.cargarWebinars();
        this.$nextTick(() =>
        {
            $('#webinar-select').select2(
            {
                placeholder: "Selecciona un webinar",
                allowClear: true,
                dropdownParent: $('#vue-modal-insertar-editar'),
                width: '100%'
            });
            $('#webinar-select').on('change', (e) =>
            {
                this.obj_producto.ID_WEBINAR = $(e.target).val();

                if($(e.target).val()) {
                    $(e.target).next('.select2-container').find('.select2-selection__placeholder').hide();
                }
            });
        });
    },

    methods:
    {
        guardar: function()
        {
            let send_data = this.opcion === "editar" ? this.obj_producto :
            {
                ...this.obj_producto
            };
            if(this.opcion === "insertar")
            {
                if(this.obj_producto.ID_WEBINAR === "")
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Debes seleccionar un webinar",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
                if(this.obj_producto.NOMBRE === "")
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Debes ingresar un nombre",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
                if(this.obj_producto.DESCRIPCION === "")
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Debes ingresar una descripción",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
                let
                {
                    ID,
                    ...send_data_2
                } = this.obj_producto;
                axios.post(GLOBAL_APISERVER + '/private/webinars/oizm_insert_quizzes/', send_data_2)
                    .then(response =>
                    {
                        if(response.data.response === "success")
                        {
                            Swal.fire(
                            {
                                title: "¡Excelente!",
                                text: "Registro insertado",
                                icon: "success",
                                confirmButtonText: "Aceptar"
                            }).then(result =>
                            {
                                if(result.isConfirmed)
                                {
                                    $("#vue-modal-insertar-editar").modal('hide');
                                    app.get_productos();
                                }
                            });
                        }
                    })
                    .catch(error =>
                    {
                        Swal.fire(
                        {
                            title: "Error",
                            text: "No se pudo insertar el producto. Por favor, intenta de nuevo.",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    });
            }
            else if(this.opcion === "editar")
            {
                if(this.obj_producto.ID_WEBINAR === "")
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Debes seleccionar un webinar",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
                if(this.obj_producto.NOMBRE === "")
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Debes ingresar un nombre",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
                if(this.obj_producto.DESCRIPCION === "")
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Debes ingresar una descripción",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
                axios.put(GLOBAL_APISERVER + '/private/webinars/oizm_update_quizz/', send_data)
                    .then(response =>
                    {
                        if(response.data.response === "success")
                        {
                            Swal.fire(
                            {
                                title: "¡Excelente!",
                                text: "Registro actualizado",
                                icon: "success",
                                confirmButtonText: "Aceptar"
                            }).then(result =>
                            {
                                if(result.isConfirmed)
                                {
                                    $("#vue-modal-insertar-editar").modal('hide');
                                    app.get_productos();
                                }
                            });
                        }
                    })
                    .catch(error =>
                    {
                        Swal.fire(
                        {
                            title: "Error",
                            text: "No se pudo actualizar el producto. Por favor, intenta de nuevo.",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    });
            }
        },

        limpiar_campos: function()
        {
            this.obj_producto = {
                ID: "",
                ID_WEBINAR: "",
                NOMBRE: "",
                DESCRIPCION: "",
            };
            $('#webinar-select').val(null).trigger('change');
        },

        formatFecha: function(fecha)
        {
            const opciones = {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            return new Date(fecha).toLocaleDateString('es-ES', opciones);
        },

        cargarWebinars: function()
        {
            axios.get(GLOBAL_APISERVER + '/private/webinars/obtener_webinar_instancia/')
                .then(response =>
                {
                    if(response.data.response === "success" && Array.isArray(response.data.data))
                    {
                        this.webinars = response.data.data;
                        this.$nextTick(() =>
                        {
                            const webinarSelect = $('#webinar-select');
                            webinarSelect.empty();
                            this.webinars.forEach(webinar =>
                            {
                                webinarSelect.append(new Option(
                                    `${webinar.NOMBRE} (${this.formatFecha(webinar.FECHA_INICIO)} - ${this.formatFecha(webinar.FECHA_FIN)})`,
                                    webinar.ID
                                ));
                            });

                            this.$nextTick(() => {
                                if(this.obj_producto.ID_WEBINAR) {
                                    $('#webinar-select').val(this.obj_producto.ID_WEBINAR).trigger('change');
                                }
                            });
                            webinarSelect.trigger('change');
                        });
                    }
                    else
                    {
                        console.error("La API no devolvió un array válido:", response.data);
                    }
                })
                .catch(error =>
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "No se pudieron cargar los webinars. Por favor, intenta de nuevo más tarde.",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
    }
});
