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
            let response = await axios.get(GLOBAL_APISERVER + '/private/quizzes/oizm_obtener_quizzes_full/',
            {
                params:
                {
                    filtro: filtro
                }
            });

            this.productos = response.data.data;
            appSubheader.total_de_resultados = response.data.total;
        },

        show_modal_editar: async function(_id)
        {
            appModal.limpiar_campos();
            let response = await axios.get(GLOBAL_APISERVER + '/private/quizzes/obtener_quizz_por_id/',
            {
                params:
                {
                    ID: _id
                }
            });
            appModal.obj_producto.ID = response.data.data.ID;
            appModal.obj_producto.ID_WEBINAR = response.data.data.ID_WEBINAR;
            appModal.obj_producto.NOMBRE = response.data.data.NOMBRE;
            appModal.obj_producto.DESCRIPCION = response.data.data.DESCRIPCION;
            appModal.opcion = "editar";
            $("#modal-titulo").html('Editar producto');
            $("#vue-modal-insertar-editar").modal('show');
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
            $("#modal-titulo").html('Nuevo producto');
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
        opcion: "", // puede ser "insertar" o "editar"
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
                let
                {
                    ID,
                    ...send_data_2
                } = this.obj_producto;
                axios.post(GLOBAL_APISERVER + '/private/quizzes/oizm_insert_quizzes/', send_data_2)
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
                        console.error("Error al insertar:", error);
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
                axios.put(GLOBAL_APISERVER + '/private/quizzes/oizm_update_quizz/', send_data)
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
                        console.error("Error al actualizar:", error);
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
            axios.get(GLOBAL_APISERVER + '/private/quizzes/obtener_webinar_instancia/')
                .then(response =>
                {
                    if(response.data.response === "success" && Array.isArray(response.data.data))
                    {
                        this.webinars = response.data.data;
                        // Actualiza el select2 después de cargar los datos
                        this.$nextTick(() =>
                        {
                            const webinarSelect = $('#webinar-select');
                            webinarSelect.empty(); // Limpia las opciones existentes
                            this.webinars.forEach(webinar =>
                            {
                                webinarSelect.append(new Option(
                                    `${webinar.DESCRIPCION} (${this.formatFecha(webinar.FECHA_INICIO)} - ${this.formatFecha(webinar.FECHA_FINAL)})`,
                                    webinar.ID
                                ));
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
                    console.error("Error al cargar los webinars:", error);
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