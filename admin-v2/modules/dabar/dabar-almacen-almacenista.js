axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: 0,
    },

    mounted: function()
    {
    },

    methods:
    {
        ejecutar_busqueda: function()
        {
            app.pagina_actual = 1;
            app.obtener_pedidos();
        },
    }
});

var appModalRevision = new Vue(
{
    el: '#vue-modal-revision',
    data:
    {
        pedido_revision: {
            id_pedido: null,
            folio: "",
            cliente: "",
            notas: ""
        },
        productos_revision: [],
    },

    methods:
    {
        aplicar_igualar_cantidad_producto: function(producto, event)
        {
            if(event && event.target)
            {
                if(event.target.checked)
                {
                    producto.CANTIDAD_DISPONIBLE = producto.CANTIDAD_REQUERIDA;
                    producto.IGUALAR_CANTIDAD = true;
                }
            }
            else if(producto.IGUALAR_CANTIDAD)
            {
                producto.CANTIDAD_DISPONIBLE = producto.CANTIDAD_REQUERIDA;
            }
        },

        verificar_igualdad_producto: function(producto)
        {
            if(producto.CANTIDAD_DISPONIBLE === producto.CANTIDAD_REQUERIDA)
            {
                producto.IGUALAR_CANTIDAD = true;
            }
            else
            {
                producto.IGUALAR_CANTIDAD = false;
            }
        },

        validar_cantidad: function(producto)
        {
            if(producto.CANTIDAD_DISPONIBLE > producto.CANTIDAD_REQUERIDA)
            {
                producto.CANTIDAD_DISPONIBLE = producto.CANTIDAD_REQUERIDA;
                toastr.warning("La cantidad disponible no puede ser mayor a la cantidad solicitada", "Validación");
            }
            if(producto.CANTIDAD_DISPONIBLE < 0)
            {
                producto.CANTIDAD_DISPONIBLE = 0;
            }
            this.$nextTick(() => {
                this.verificar_igualdad_producto(producto);
            });
        },

        limpiar_modal: function()
        {
            this.pedido_revision = {
                id_pedido: null,
                folio: "",
                cliente: "",
                notas: ""
            };
            this.productos_revision = [];
        },

        finalizar_revision: async function()
        {
            const self = this;

            if(!self.pedido_revision.id_pedido)
            {
                toastr.error("No se ha seleccionado un pedido", "Error");
                return;
            }

            const productos_con_cantidad = self.productos_revision.filter(p => p.CANTIDAD_DISPONIBLE > 0);
            const total_productos = self.productos_revision.length;
            const productos_revisados = productos_con_cantidad.length;

            Swal.fire({
                title: "¿Finalizar revisión?",
                html: `¿Está seguro de finalizar la revisión del pedido?<br><br>
                       <strong>Productos revisados:</strong> ${productos_revisados} de ${total_productos}<br>
                       <strong>Folio:</strong> ${self.pedido_revision.folio}`,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Sí, finalizar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#3699FF",
                cancelButtonColor: "#E4E6EF",
                reverseButtons: true
            }).then(async (result) => {
                if(result.isConfirmed)
                {
                    const productos_actualizados = self.productos_revision.map(p => {
                        let cantidad = 0;
                        if(p.CANTIDAD_DISPONIBLE !== null && p.CANTIDAD_DISPONIBLE !== undefined && p.CANTIDAD_DISPONIBLE !== '')
                        {
                            cantidad = parseInt(p.CANTIDAD_DISPONIBLE);
                            if(isNaN(cantidad))
                            {
                                cantidad = 0;
                            }
                            if(cantidad < 0)
                            {
                                cantidad = 0;
                            }
                            if(cantidad > p.CANTIDAD_REQUERIDA)
                            {
                                cantidad = p.CANTIDAD_REQUERIDA;
                            }
                        }
                        return {
                            ID: p.ID,
                            CANTIDAD_DISPONIBLE: cantidad
                        };
                    });

                    if(typeof bloquear_elemento === 'function')
                    {
                        bloquear_elemento('body', '#000000', 0.2, null, null);
                    }

                    let response = await axios.post(GLOBAL_APISERVER + '/private/dabar/pedidos/finalizar_revision/', {
                        id_pedido: self.pedido_revision.id_pedido,
                        notas: self.pedido_revision.notas,
                        productos: productos_actualizados
                    }).catch(error => {
                        if(typeof desbloquear_elemento === 'function')
                        {
                            desbloquear_elemento('body');
                        }
                        if(error.response)
                        {
                            Swal.fire({
                                title: "Error",
                                html: error.response.data.message || "Error al finalizar revisión",
                                icon: "error",
                                confirmButtonText: "Entendido",
                                confirmButtonColor: "#3699FF"
                            });
                        }
                        else
                        {
                            Swal.fire({
                                title: "Error de conexión",
                                text: "No se pudo conectar con el servidor",
                                icon: "error",
                                confirmButtonText: "Entendido",
                                confirmButtonColor: "#3699FF"
                            });
                        }
                        return null;
                    });

                    if(!response)
                    {
                        if(typeof desbloquear_elemento === 'function')
                        {
                            desbloquear_elemento('body');
                        }
                        return;
                    }

                    if(response.data.response == "success")
                    {
                        if(typeof desbloquear_elemento === 'function')
                        {
                            desbloquear_elemento('body');
                        }

                        Swal.fire({
                            title: "¡Revisión finalizada!",
                            html: `La revisión del pedido se ha completado exitosamente.<br><br>
                                   <strong>Folio:</strong> ${self.pedido_revision.folio}<br>
                                   <strong>Estado:</strong> REVISADO`,
                            icon: "success",
                            confirmButtonText: "Entendido",
                            confirmButtonColor: "#3699FF"
                        }).then(() => {
                            $('#vue-modal-revision').modal('hide');
                            self.limpiar_modal();
                            app.obtener_pedidos();
                        });
                    }
                    else
                    {
                        if(typeof desbloquear_elemento === 'function')
                        {
                            desbloquear_elemento('body');
                        }
                        Swal.fire({
                            title: response.data.title || "Error",
                            html: response.data.message || "No se pudo finalizar la revisión",
                            icon: "error",
                            confirmButtonText: "Entendido",
                            confirmButtonColor: "#3699FF"
                        });
                    }
                }
            });
        },
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        pedidos: [],
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: 1,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,
        intervalo_actualizacion: null,
    },

    mounted: function()
    {
        this.obtener_pedidos();
        this.iniciar_actualizacion_automatica();
    },

    beforeDestroy: function()
    {
        if(this.intervalo_actualizacion)
        {
            clearInterval(this.intervalo_actualizacion);
            this.intervalo_actualizacion = null;
        }
    },

    methods:
    {
        iniciar_actualizacion_automatica: function()
        {
            const self = this;
            this.intervalo_actualizacion = setInterval(function()
            {
                self.obtener_pedidos();
            }, 120000);
        },

        obtener_pedidos: async function()
        {
            if(typeof bloquear_elemento === 'function')
            {
                bloquear_elemento('body', '#000000', 0.2, null, null);
            }

            let response = await axios.get(GLOBAL_APISERVER + '/private/dabar/pedidos/obtener_revision_inventario/', {
                params: {
                    pagina: this.pagina_actual,
                    registros_pagina: this.cantidad_registros_elegida,
                    busqueda: appSearch.busqueda
                }
            }).catch(error => {
                if(typeof desbloquear_elemento === 'function')
                {
                    desbloquear_elemento('body');
                }
                if(error.response)
                {
                    toastr.error(error.response.data.message || "Error al obtener pedidos", error.response.data.title || "Error");
                }
                else
                {
                    toastr.error("No se pudo conectar con el servidor", "Error de conexión");
                }
                return null;
            });

            if(!response)
            {
                if(typeof desbloquear_elemento === 'function')
                {
                    desbloquear_elemento('body');
                }
                return;
            }

            if(response.data.response == "success")
            {
                this.pedidos = response.data.data;
                this.cantidad_total_registros = response.data.total;
                this.total_de_paginas = response.data.paginas;
                appSearch.total_de_resultados = response.data.total;
            }
            else
            {
                toastr.error(response.data.message, response.data.title);
            }

            if(typeof desbloquear_elemento === 'function')
            {
                desbloquear_elemento('body');
            }
        },

        cambiar_cantidad_registros: function()
        {
            this.pagina_actual = 1;
            this.obtener_pedidos();
        },

        mover_pagina: function(pagina)
        {
            if(pagina < 1 || pagina > this.total_de_paginas)
            {
                return;
            }
            this.pagina_actual = pagina;
            this.obtener_pedidos();
        },

        iniciar_revision: async function(id_pedido, folio, cliente, id_folio_anterior, id_folio_siguiente, status_actual)
        {
            if(typeof bloquear_elemento === 'function')
            {
                bloquear_elemento('body', '#000000', 0.2, null, null);
            }

            let cambiar_estado = status_actual === "REVISION DE INVENTARIO";

            if(cambiar_estado)
            {
                let response_iniciar = await axios.post(GLOBAL_APISERVER + '/private/dabar/pedidos/iniciar_revision/', {
                    id_pedido: id_pedido
                }).catch(error => {
                    if(typeof desbloquear_elemento === 'function')
                    {
                        desbloquear_elemento('body');
                    }
                    if(error.response)
                    {
                        toastr.error(error.response.data.message || "Error al iniciar revisión", error.response.data.title || "Error");
                    }
                    else
                    {
                        toastr.error("No se pudo conectar con el servidor", "Error de conexión");
                    }
                    return null;
                });

                if(!response_iniciar || response_iniciar.data.response !== "success")
                {
                    if(typeof desbloquear_elemento === 'function')
                    {
                        desbloquear_elemento('body');
                    }
                    if(response_iniciar && response_iniciar.data.message)
                    {
                        toastr.error(response_iniciar.data.message, response_iniciar.data.title);
                    }
                    return;
                }
            }

            let response_productos = await axios.get(GLOBAL_APISERVER + '/private/dabar/pedidos/obtener_productos_pedido/', {
                params: {
                    id_pedido: id_pedido,
                    id_folio_anterior: id_folio_anterior || null,
                    id_folio_siguiente: id_folio_siguiente || null
                }
            }).catch(error => {
                if(typeof desbloquear_elemento === 'function')
                {
                    desbloquear_elemento('body');
                }
                if(error.response)
                {
                    toastr.error(error.response.data.message || "Error al obtener productos", error.response.data.title || "Error");
                }
                else
                {
                    toastr.error("No se pudo conectar con el servidor", "Error de conexión");
                }
                return null;
            });

            if(!response_productos)
            {
                if(typeof desbloquear_elemento === 'function')
                {
                    desbloquear_elemento('body');
                }
                return;
            }

            if(response_productos.data.response == "success")
            {
                appModalRevision.pedido_revision.id_pedido = id_pedido;
                appModalRevision.pedido_revision.folio = folio || id_pedido;
                appModalRevision.pedido_revision.cliente = cliente;
                appModalRevision.pedido_revision.notas = "";

                appModalRevision.productos_revision = response_productos.data.data.map(producto => {
                    const cantidad_disponible = producto.CANTIDAD_DISPONIBLE || 0;
                    const cantidad_requerida = producto.CANTIDAD_REQUERIDA || 0;
                    return {
                        ...producto,
                        CANTIDAD_DISPONIBLE: cantidad_disponible,
                        IGUALAR_CANTIDAD: cantidad_disponible === cantidad_requerida
                    };
                });

                $('#vue-modal-revision').modal('show');

                if(cambiar_estado)
                {
                    this.obtener_pedidos();
                }
            }
            else
            {
                toastr.error(response_productos.data.message, response_productos.data.title);
            }

            if(typeof desbloquear_elemento === 'function')
            {
                desbloquear_elemento('body');
            }
        },

        ver_detalle_pedido: function(id_pedido)
        {
            toastr.info("Funcionalidad en desarrollo", "Ver detalle de pedido");
        },
    },
});
