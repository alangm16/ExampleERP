axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: 0
    },
    methods:
    {
        async ejecutar_busqueda()
        {
            const busqueda = this.busqueda.trim();
            app.busqueda = busqueda === "" ? null : busqueda;
            app.pagina_actual = 1;
            await app.get_all_pedidos();
            this.total_de_resultados = app.total_de_resultados;
        },

        async setFiltro(estado)
        {
            this.filtroStatus = estado;
            app.filtroStatus = estado;
            app.pagina_actual = 1;
            app.limite_pedidos_por_status = estado ? 12 : (window.innerWidth > 1280 ? 6 : 4);
            await app.get_all_pedidos();
            appSearch.total_de_resultados = app.total_de_resultados;
        },

        detectar_borrado()
        {
            if(this.busqueda.trim() === "")
            {
                this.ejecutar_busqueda();
            }
        }
    }
});

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        pedidos: [],
        busqueda: "",
        total_de_resultados: 0,
        pagina_actual: 1,
        paginas_totales: 1,
        limite_pedidos_por_status: 6,
        limite_total: 18,
        filtroStatus: ""
    },

    mounted()
    {
        this.ajustar_limites_por_resolucion();
        window.addEventListener('resize', this.ajustar_limites_por_resolucion);
        this.get_all_pedidos();
        this.obtener_pedidos_surtidos(); // <<-- aquí lo ejecutas automáticamente
    },

    methods:
    {
        async obtener_pedidos_surtidos()
        {
            await axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_pedidos_surtidos/`);
        },

        ajustar_limites_por_resolucion()
        {
            const esPantallaGrande = window.innerWidth > 1280;
            this.limite_pedidos_por_status = esPantallaGrande ? 6 : 4;
            this.limite_total = esPantallaGrande ? 12 : 8;
        },

        async get_all_pedidos()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/dabar/pedidos/obtener_pedidos_web/`, { params: { pagina: this.pagina_actual, busqueda: this.busqueda, status: this.filtroStatus, limite: this.limite_pedidos_por_status } });
            this.pedidos = (response.data.data || []).map(p => (
            {
                ...p,
                PRIORIDAD_NORMALIZADA: String(p.PRIORIDAD || '').toUpperCase().trim(),
                HORARIO_NORMALIZADO: String(p.HORARIO_RECEPCION || 'PM').toUpperCase().trim()
            })).sort((a, b) =>
            {
                const prioridades = {
                    'ALTO': 1,
                    'MEDIO': 2,
                    'BAJO': 3
                };
                const prioridadA = prioridades[a.PRIORIDAD_NORMALIZADA] || 4;
                const prioridadB = prioridades[b.PRIORIDAD_NORMALIZADA] || 4;
                if(prioridadA !== prioridadB) return prioridadA - prioridadB;
                return a.HORARIO_NORMALIZADO === 'AM' ? -1 : 1;
            });
            this.total_de_resultados = response.data.total || 0;
            this.paginas_totales = response.data.paginas || 1;
            if(this.pagina_actual > this.paginas_totales)
            {
                this.pagina_actual = this.paginas_totales;
            }
            appSearch.total_de_resultados = this.total_de_resultados;
        },

        cambiar_pagina(nueva_pagina)
        {
            if(nueva_pagina >= 1 && nueva_pagina <= this.paginas_totales)
            {
                this.pagina_actual = nueva_pagina;
                this.get_all_pedidos();
            }
        },

        setFiltro(status)
        {
            this.filtroStatus = status;
            this.pagina_actual = 1;
            this.get_all_pedidos();
        },

        abrir_modal(pedido)
        {
            modalApp.abrir_modal(pedido);
        },

        get_total_productos(productos)
        {
            if(!Array.isArray(productos)) return 0;
            return productos.reduce((sum, prod) => sum + parseInt(prod.CANTIDAD_REQUERIDA || 0), 0);
        },

        calcularPrioridad(pedido)
        {
            if(!pedido.PRIORIDAD) return '';
            const prioridad = pedido.PRIORIDAD.toUpperCase().trim();
            switch(prioridad)
            {
                case 'ALTO':
                    return 'rojo';
                case 'MEDIO':
                    return 'amarillo';
                case 'BAJO':
                    return 'verde';
                default:
                    return '';
            }
        },

        pedidos_por_status(status)
        {
            return this.pedidos
                .filter(p =>
                {
                    const tipoFolio = p.FOLIO_MICROSIP ? p.FOLIO_MICROSIP.substring(0, 2).toUpperCase() : '';
                    if(status === 'ENVIADO' || status === 'PREPARACIÓN DE PEDIDO')
                    {
                        return p.STATUS_WEB === status && tipoFolio === 'DA';
                    }
                    else if(status === 'REVISION DE INVENTARIO' || status === 'INCOMPLETO')
                    {
                        return p.STATUS_WEB === status && tipoFolio === 'PD';
                    }
                    return false;
                })
                .sort((a, b) =>
                {
                    const prioridades = {
                        'ALTO': 1,
                        'MEDIO': 2,
                        'BAJO': 3
                    };
                    const prioridadA = prioridades[(a.PRIORIDAD || '').toUpperCase().trim()] || 4;
                    const prioridadB = prioridades[(b.PRIORIDAD || '').toUpperCase().trim()] || 4;
                    if(prioridadA !== prioridadB)
                    {
                        return prioridadA - prioridadB;
                    }
                    const fechaA = new Date(a.FECHA || 0);
                    const fechaB = new Date(b.FECHA || 0);
                    if(fechaA.getTime() !== fechaB.getTime())
                    {
                        return fechaA - fechaB;
                    }
                    const horarioA = (a.HORARIO_RECEPCION || 'PM').toUpperCase().trim();
                    const horarioB = (b.HORARIO_RECEPCION || 'PM').toUpperCase().trim();
                    return horarioA === 'AM' ? -1 : 1;
                });
        },
    }
});

var modalApp = new Vue(
{
    el: '#vue-modal-pedido',
    data:
    {
        modal_visible: false,
        pedido_seleccionado:
        {
            ID: '',
            NOMBRE_CLIENTE: '',
            DIRECCION: '',
            NOTA: '',
            STATUS: '',
            PRODUCTOS: []
        }
    },

    computed:
    {
        esSoloLectura()
        {
            return this.pedido_seleccionado.STATUS_WEB === "ENVIADO";
        },

        prioridad_dinamica()
        {
            if(!this.pedido_seleccionado.FECHA) return null;
            const fecha_creacion = new Date(this.pedido_seleccionado.FECHA);
            const hoy = new Date();
            let dias_habiles = 0;
            let actual = new Date(fecha_creacion);
            while(actual <= hoy)
            {
                const dia_semana = actual.getDay(); // 0 = domingo, 6 = sábado
                if(dia_semana !== 0 && dia_semana !== 6)
                {
                    dias_habiles++;
                }
                actual.setDate(actual.getDate() + 1);
            }
            // El primer día cuenta como 1
            if(dias_habiles <= 1) return "Reciente";
            if(dias_habiles === 2) return "Bajo";
            if(dias_habiles === 3) return "Por vencer";
            return "Alto";
        },

        eficiencia_dinamica()
        {
            const pedido = this.pedido_seleccionado;
            if(pedido.STATUS_WEB !== "ENVIADO" || !pedido.FECHA || !pedido.FECHA_ACTUALIZACION)
            {
                return null;
            }
            const fecha_creacion = new Date(pedido.FECHA.replace(" ", "T"));
            const fecha_modificacion = new Date(pedido.FECHA_ACTUALIZACION.replace(" ", "T"));
            if(isNaN(fecha_creacion) || isNaN(fecha_modificacion))
            {
                return null;
            }
            let dias_habiles = 0;
            let actual = new Date(fecha_creacion);
            while(actual <= fecha_modificacion)
            {
                const dia = actual.getDay();
                if(dia !== 0 && dia !== 6)
                {
                    dias_habiles++;
                }
                actual.setDate(actual.getDate() + 1);
            }
            const resultado = dias_habiles < 3 ? "Eficiente" : "Deficiente";
            return resultado;
        }
    },

    methods:
    {
        calcularPrioridad(pedido)
        {
            if(!pedido.PRIORIDAD) return '';
            const prioridad = pedido.PRIORIDAD.toUpperCase().trim();
            switch(prioridad)
            {
                case 'ALTO':
                    return 'rojo';
                case 'MEDIO':
                    return 'amarillo';
                case 'BAJO':
                    return 'verde';
                default:
                    return '';
            }
        },

        abrir_modal(pedido)
        {
            this.pedido_seleccionado = JSON.parse(JSON.stringify(pedido));
            if(!this.esSoloLectura)
            {
                this.pedido_seleccionado.PRODUCTOS.forEach(prod =>
                {
                    prod.checked = false;
                });
            }
            $("#vue-modal-pedido").modal('show');
            this.$nextTick(() =>
            {
                $('#kt_fecha_completa_picker').datepicker(
                {
                    format: "dd/mm/yyyy",
                    todayHighlight: true,
                    autoclose: true,
                    language: "es"
                }).on("changeDate", (e) =>
                {
                    this.pedido_seleccionado.FECHA_ENVIO = $('#fecha_completa').val();
                });
                if(this.pedido_seleccionado.FECHA_ENVIO)
                {
                    const partes = this.pedido_seleccionado.FECHA_ENVIO.split("-");
                    if(partes.length === 3)
                    {
                        const [anio, mes, dia] = partes;
                        if(anio.length === 4 && parseInt(anio) > 1900)
                        {
                            this.pedido_seleccionado.FECHA_ENVIO = `${dia}/${mes}/${anio}`;
                        }
                    }
                    $('#fecha_completa').datepicker('update', this.pedido_seleccionado.FECHA_ENVIO);
                }
                else
                {
                    $('#kt_fecha_completa_picker').datepicker('update', null);
                    $('#fecha_completa').val("");
                }
            });
        },

        cerrar_modal()
        {
            $("#vue-modal-pedido").modal('hide');
        },

        marcar_como_listo()
        {
            if(!this.pedido_seleccionado.ID)
            {
                Swal.fire('Error', 'No se encontró el ID del pedido.', 'error');
                return;
            }
            let datos_enviar = {
                ID: this.pedido_seleccionado.ID,
                NOTA: this.pedido_seleccionado.NOTA,
                PRODUCTOS: this.pedido_seleccionado.PRODUCTOS
            };
            Swal.fire(
            {
                title: '¿Está seguro?',
                text: "¿Desea marcar este pedido como listo?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, marcar como listo'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    axios.post(`${GLOBAL_APISERVER}/private/dabar/pedidos/marcar_como_listo/`, datos_enviar).then(response =>
                        {
                            if(response.data.response === "success")
                            {
                                Swal.fire('Listo', response.data.message, 'success');
                                app.get_all_pedidos();
                            }
                            else
                            {
                                Swal.fire("Error", response.data.message, 'error');
                            }
                        })
                        .catch(() =>
                        {
                            Swal.fire('Error', 'Error al marcar como listo', 'error');
                        });
                }
            });
            $("#vue-modal-pedido").modal('hide');
        },

        cambiar_status_web(nuevo_status)
        {
            if(!this.pedido_seleccionado.ID_PEDIDO)
            {
                Swal.fire('Error', 'ID del pedido no encontrado', 'error');
                return;
            }
            Swal.fire(
            {
                title: '¿Confirmar cambio de estado?',
                text: `¿Estás seguro de cambiar el estado a "${nuevo_status}"?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, cambiar',
                cancelButtonText: 'Cancelar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    if(nuevo_status === "ENVIADO")
                    {
                        const
                        {
                            NOMBRE_PAQUETERIA,
                            CLAVE_RASTREO,
                            FECHA_ENVIO
                        } = this.pedido_seleccionado;
                        if(!NOMBRE_PAQUETERIA || !CLAVE_RASTREO || !FECHA_ENVIO)
                        {
                            Swal.fire("Faltan datos", "Debes llenar paquetería, código y fecha de envío antes de marcar como enviado.", "warning");
                            return;
                        }
                    }
                    axios.post(`${GLOBAL_APISERVER}/private/dabar/pedidos/cambiar_status_web/`, { ID_PEDIDO: this.pedido_seleccionado.ID_PEDIDO, NUEVO_STATUS: nuevo_status }).then(async (response) =>
                    {
                        if(response.data.response === 'success')
                        {
                            if(nuevo_status === "ENVIADO")
                            {
                                await this.guardar_datos_envio(true);
                            }
                            Swal.fire('Actualizado', response.data.message, 'success');
                            this.cerrar_modal();
                            app.get_all_pedidos();
                        }
                        else
                        {
                            Swal.fire('Error', response.data.message, 'error');
                        }
                    }).catch(() =>
                    {
                        Swal.fire('Error', 'Ocurrió un error al actualizar el estado', 'error');
                    });
                }
            });
        },

        async mover_a_empacar()
        {
            if(!this.pedido_seleccionado.ID_PEDIDO)
            {
                Swal.fire('Error', 'ID del pedido no encontrado', 'error');
                return;
            }
            try
            {
                const response = await axios.post(`${GLOBAL_APISERVER}/private/dabar/pedidos/cambiar_status_web/`, { ID_PEDIDO: this.pedido_seleccionado.ID_PEDIDO, NUEVO_STATUS: "PREPARACIÓN DE PEDIDO" });
                if(response.data.response === 'success')
                {
                    Swal.fire(
                    {
                        icon: 'success',
                        title: response.data.message,
                        showConfirmButton: false,
                        timer: 2500
                    });
                    this.cerrar_modal();
                    app.get_all_pedidos();
                }
                else
                {
                    if(response.data.message.includes('No se encontró la factura'))
                    {
                        Swal.fire(
                        {
                            icon: 'warning',
                            title: 'Factura no encontrada',
                            text: 'No se encontró la factura (DA) correspondiente. El pedido aún no ha sido facturado.',
                            confirmButtonText: 'Entendido'
                        });
                    }
                    else
                    {
                        Swal.fire('Error', response.data.message, 'error');
                    }
                }
            }
            catch (error)
            {
                Swal.fire('Error', 'Ocurrió un error al mover a Empacar', 'error');
            }
        },

        async marcar_como_empacado()
        {
            if(!this.pedido_seleccionado.ID_PEDIDO)
            {
                Swal.fire('Error', 'ID del pedido no encontrado', 'error');
                return;
            }
            const result = await Swal.fire(
            {
                title: 'Mover a enviar?',
                text: "¿Este pedido esta listo para poder ser enviado?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, mover a enviar'
            });
            if(result.isConfirmed)
            {
                try
                {
                    const response = await axios.post(`${GLOBAL_APISERVER}/private/dabar/pedidos/cambiar_status_web/`, { ID_PEDIDO: this.pedido_seleccionado.ID_PEDIDO, NUEVO_STATUS: "ENVIADO" });
                    if(response.data.response === 'success')
                    {
                        Swal.fire('Movido a enviar!', 'El pedido esta listo para ser enviado', 'success');
                        this.cerrar_modal();
                        app.get_all_pedidos();
                    }
                    else
                    {
                        Swal.fire('Error', response.data.message, 'error');
                    }
                }
                catch (error)
                {
                    Swal.fire('Error', 'Ocurrió un error al mover a enviar', 'error');
                }
            }
        },

        async marcar_como_enviado()
        {
            if(!this.pedido_seleccionado.ID_PEDIDO)
            {
                Swal.fire('Error', 'ID del pedido no encontrado', 'error');
                return;
            }
            const
            {
                NOMBRE_PAQUETERIA,
                CLAVE_RASTREO,
                FECHA_ENVIO
            } = this.pedido_seleccionado;
            if(!NOMBRE_PAQUETERIA || !CLAVE_RASTREO || !FECHA_ENVIO)
            {
                Swal.fire("Faltan datos", "Debes llenar paquetería, código y fecha de envío antes de marcar como enviado.", "warning");
                return;
            }
            const result = await Swal.fire(
            {
                title: '¿Marcar como enviado?',
                html: `¿Estás seguro de marcar este pedido como enviado?<br>
                    <b>Paquetería:</b> ${NOMBRE_PAQUETERIA}<br>
                    <b>Código:</b> ${CLAVE_RASTREO}<br>
                    <b>Fecha:</b> ${FECHA_ENVIO}`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, marcar como enviado'
            });
            if(result.isConfirmed)
            {
                try
                {
                    const response = await axios.post(`${GLOBAL_APISERVER}/private/dabar/pedidos/cambiar_status_web/`, { ID_PEDIDO: this.pedido_seleccionado.ID_PEDIDO, NUEVO_STATUS: "ENVIADO" });
                    if(response.data.response === 'success')
                    {
                        await this.guardar_datos_envio(true);
                        Swal.fire('¡Enviado!', 'El pedido ha sido marcado como enviado', 'success');
                        this.cerrar_modal();
                        app.get_all_pedidos();
                    }
                    else
                    {
                        Swal.fire('Error', response.data.message, 'error');
                    }
                }
                catch (error)
                {
                    Swal.fire('Error', 'Ocurrió un error al marcar como enviado', 'error');
                }
            }
        },

        guardar_datos_envio(es_automatico = false)
        {
            const
            {
                ID_PEDIDO,
                NOMBRE_PAQUETERIA,
                CLAVE_RASTREO,
                FECHA_ENVIO
            } = this.pedido_seleccionado;
            if(!NOMBRE_PAQUETERIA || !CLAVE_RASTREO || !FECHA_ENVIO)
            {
                if(!es_automatico)
                {
                    Swal.fire("Faltan datos", "Debes llenar todos los campos", "warning");
                }
                return;
            }
            axios.post(`${GLOBAL_APISERVER}/private/dabar/pedidos/guardar_datos_envio/`, { ID_PEDIDO, NOMBRE_PAQUETERIA, CLAVE_RASTREO, FECHA_ENVIO }).then(async resp =>
            {
                if(resp.data.response === "success")
                {
                    if(!es_automatico)
                    {
                        Swal.fire("¡Guardado!", resp.data.message, "success");
                        await app.get_all_pedidos();
                        this.cerrar_modal();
                    }
                }
                else
                {
                    Swal.fire("Error", resp.data.message, "error");
                }
            }).catch(() =>
            {
                Swal.fire("Error", "No se pudo guardar la información", "error");
            });
        },

        regresar_a_surtir()
        {
            if(!this.pedido_seleccionado.ID_PEDIDO)
            {
                Swal.fire('Error', 'ID del pedido no encontrado', 'error');
                return;
            }
            Swal.fire(
            {
                title: '¿Confirmar acción?',
                text: '¿Estás seguro de regresar este pedido a la etapa de Surtir?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, regresar',
                cancelButtonText: 'Cancelar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    axios.post(`${GLOBAL_APISERVER}/private/dabar/pedidos/regresar_a_surtir/`, { ID_PEDIDO: this.pedido_seleccionado.ID_PEDIDO }).then(response =>
                    {
                        if(response.data.response === 'success')
                        {
                            Swal.fire('¡Hecho!', response.data.message, 'success');
                            this.pedido_seleccionado.STATUS_WEB = 'REVISION DE INVENTARIO';
                            this.cerrar_modal();
                            app.get_all_pedidos();
                        }
                        else
                        {
                            Swal.fire('Error', response.data.message, 'error');
                        }
                    }).catch(() =>
                    {
                        Swal.fire('Error', 'Error al procesar la solicitud', 'error');
                    });
                }
            });
        }
    }
});

var appFiltros = new Vue(
{
    el: "#filtros-app",
    data:
    {
        filtroStatus: ""
    },

    methods:
    {
        setFiltro(estado)
        {
            this.filtroStatus = estado;
            app.filtroStatus = estado;
            app.pagina_actual = 1;
            app.get_all_pedidos().then(() =>
            {
                appSearch.total_de_resultados = app.total_de_resultados;
            });
        }
    }
});

function actualizar_grafica()
{
    axios.get('/api/grafica/status', { params: { mes_a, mes_b } })
        .then(resp =>
        {
            this.grafica_status_series = resp.data.series;
        });
    axios.get('/api/grafica/mensual', { params: { mes_a, mes_b } })
        .then(resp =>
        {
            this.grafica_mensual_series = resp.data.series;
        });
}
