axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: 0,
        filtro_estatus: null,
        filtro_prioridad: null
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

        async buscar()
        {
            app.filtroStatus = this.filtro_estatus || "";
            app.filtroPrioridad = this.filtro_prioridad || null;
            app.pagina_actual = 1;
            await app.get_all_pedidos();
            this.total_de_resultados = app.total_de_resultados;
            $('.dropdown-menu').dropdown('hide');
        },

        limpiar_filtros()
        {
            this.busqueda = "";
            this.filtro_estatus = null;
            this.filtro_prioridad = null;
            app.filtroStatus = "";
            app.filtroPrioridad = null;
            app.pagina_actual = 1;
            app.get_all_pedidos();
            this.total_de_resultados = app.total_de_resultados;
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
        registros_pagina: 10,
        filtroStatus: "",
        filtroPrioridad: null,
        intervalo_actualizacion: null
    },

    mounted()
    {
        this.get_all_pedidos();
        this.iniciar_actualizacion_automatica();
        this.$nextTick(() =>
        {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },

    beforeDestroy()
    {
        if(this.intervalo_actualizacion)
        {
            clearInterval(this.intervalo_actualizacion);
        }
    },

    methods:
    {
        formatear_fecha(fecha)
        {
            if(!fecha) return '';
            const fecha_obj = new Date(fecha);
            if(isNaN(fecha_obj.getTime())) return fecha;
            const dia = fecha_obj.getDate().toString().padStart(2, '0');
            const mes = (fecha_obj.getMonth() + 1).toString().padStart(2, '0');
            const anio = fecha_obj.getFullYear();
            const horas = fecha_obj.getHours().toString().padStart(2, '0');
            const minutos = fecha_obj.getMinutes().toString().padStart(2, '0');
            const segundos = fecha_obj.getSeconds().toString().padStart(2, '0');
            return `${dia}/${mes}/${anio} ${horas}:${minutos}:${segundos}`;
        },

        iniciar_actualizacion_automatica()
        {
            const intervalo_segundos = 150;
            this.intervalo_actualizacion = setInterval(() =>
            {
                this.get_all_pedidos();
            }, intervalo_segundos * 1000);
        },

        async get_all_pedidos()
        {
            let status_filtro = this.filtroStatus;
            if(status_filtro === 'FACTURADO')
            {
                status_filtro = 'Facturado';
            }
            else if(status_filtro === 'CANCELADO')
            {
                status_filtro = 'Cancelado';
            }
            let response = await axios.get(`${GLOBAL_APISERVER}/private/dabar/ventas/obtener_pedidos/`, { params: { pagina: this.pagina_actual, busqueda: this.busqueda, status: status_filtro } });
            if(response.data.response === "success")
            {
                this.pedidos = (response.data.data || []).map(p =>
                {
                    return {
                        ...p,
                        PRIORIDAD_NORMALIZADA: String(p.PRIORIDAD || '').toUpperCase().trim(),
                        HORARIO_NORMALIZADO: String(p.HORARIO_RECEPCION || 'PM').toUpperCase().trim()
                    };
                });
                this.total_de_resultados = response.data.total || 0;
                this.paginas_totales = response.data.paginas || 1;
                if(this.pagina_actual > this.paginas_totales && this.paginas_totales > 0)
                {
                    this.pagina_actual = this.paginas_totales;
                }
                appSearch.total_de_resultados = this.total_de_resultados;
            }
            
            this.$nextTick(() =>
            {
                $('[data-toggle="tooltip"]').tooltip();
            });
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
                case 'EXTREMA':
                    return 'morado';
                case 'CRITICA':
                    return 'rojo';
                case 'ALTA':
                    return 'amarillo';
                case 'BAJA':
                    return 'verde';
                default:
                    return '';
            }
        },

        pedidos_por_status(status)
        {
            if(this.filtroStatus && this.filtroStatus !== "")
            {
                let pedidos_filtrados = [...this.pedidos];
                
                if(this.filtroPrioridad)
                {
                    pedidos_filtrados = pedidos_filtrados.filter(p =>
                    {
                        if(p.STATUS_FINAL === 'Cancelado' || p.STATUS_FINAL === 'Facturado')
                        {
                            return true;
                        }
                        const prioridad_pedido = (p.PRIORIDAD || '').toUpperCase().trim();
                        return prioridad_pedido === this.filtroPrioridad.toUpperCase().trim();
                    });
                }
                
                return pedidos_filtrados;
            }
            
            return this.pedidos
                .filter(p =>
                {
                    if(!p.STATUS_FINAL) return false;
                    
                    let match_status = false;
                    if(status === 'REVISION DE INVENTARIO')
                    {
                        match_status = p.STATUS_FINAL === 'REVISION DE INVENTARIO';
                    }
                    else if(status === 'EN REVISION')
                    {
                        match_status = p.STATUS_FINAL === 'EN REVISION';
                    }
                    else if(status === 'REVISADO')
                    {
                        match_status = p.STATUS_FINAL === 'REVISADO';
                    }
                    else if(status === 'FACTURADO')
                    {
                        match_status = p.STATUS_FINAL === 'Facturado';
                    }
                    else if(status === 'CANCELADO')
                    {
                        match_status = p.STATUS_FINAL === 'Cancelado';
                    }
                    
                    if(!match_status) return false;
                    
                    if(this.filtroPrioridad)
                    {
                        if(p.STATUS_FINAL === 'Cancelado' || p.STATUS_FINAL === 'Facturado')
                        {
                            return true;
                        }
                        const prioridad_pedido = (p.PRIORIDAD || '').toUpperCase().trim();
                        if(prioridad_pedido !== this.filtroPrioridad.toUpperCase().trim())
                        {
                            return false;
                        }
                    }
                    
                    return true;
                })
                .sort((a, b) =>
                {
                    if(status === 'FACTURADO' || status === 'CANCELADO')
                    {
                        return 0;
                    }
                    const prioridades = {
                        'EXTREMA': 1,
                        'CRITICA': 2,
                        'ALTA': 3,
                        'BAJA': 4
                    };
                    const prioridadA = prioridades[(a.PRIORIDAD || '').toUpperCase().trim()] || 5;
                    const prioridadB = prioridades[(b.PRIORIDAD || '').toUpperCase().trim()] || 5;
                    if(prioridadA !== prioridadB)
                    {
                        return prioridadA - prioridadB;
                    }
                    return 0;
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
        nueva_nota: '',
        pedido_seleccionado:
        {
            ID: '',
            NOMBRE_CLIENTE: '',
            DIRECCION: '',
            NOTA: '',
            STATUS: '',
            PRODUCTOS: [],
            HISTORIAL_NOTAS: []
        }
    },

    computed:
    {
        esSoloLectura()
        {
            return this.pedido_seleccionado.STATUS_WEB === "ENVIADO";
        },

        esModalSurtir()
        {
            return this.pedido_seleccionado.STATUS_FINAL === 'REVISION DE INVENTARIO' || 
                   this.pedido_seleccionado.STATUS_FINAL === 'EN REVISION' ||
                   this.pedido_seleccionado.STATUS_FINAL === 'REVISADO' ||
                   this.pedido_seleccionado.STATUS_FINAL === 'Facturado' ||
                   this.pedido_seleccionado.STATUS_FINAL === 'Cancelado';
        },

        tiene_productos_faltantes()
        {
            return this.pedido_seleccionado.PRODUCTOS_FALTANTES && 
                   Array.isArray(this.pedido_seleccionado.PRODUCTOS_FALTANTES) && 
                   this.pedido_seleccionado.PRODUCTOS_FALTANTES.length > 0;
        },

        total_productos_modal()
        {
            if(this.pedido_seleccionado.STATUS_FINAL === 'REVISADO' && this.tiene_productos_faltantes)
            {
                const disponibles = this.pedido_seleccionado.PRODUCTOS_DISPONIBLES || [];
                const faltantes = this.pedido_seleccionado.PRODUCTOS_FALTANTES || [];
                const nombres_faltantes = new Set(faltantes.map(p => p.NOMBRE_PRODUCTO));
                let total = 0;
                disponibles.forEach(prod =>
                {
                    if(!nombres_faltantes.has(prod.NOMBRE_PRODUCTO))
                    {
                        total += parseInt(prod.CANTIDAD_REQUERIDA || 0);
                    }
                });
                faltantes.forEach(prod =>
                {
                    const cantidad_disponible = parseInt(prod.CANTIDAD_DISPONIBLE || 0);
                    const cantidad_faltante = parseInt(prod.CANTIDAD_FALTANTE || 0);
                    total += cantidad_disponible + cantidad_faltante;
                });
                return total;
            }
            if(!this.pedido_seleccionado.PRODUCTOS || !Array.isArray(this.pedido_seleccionado.PRODUCTOS)) return 0;
            return this.pedido_seleccionado.PRODUCTOS.reduce((sum, prod) => sum + parseInt(prod.CANTIDAD_REQUERIDA || 0), 0);
        },

        fecha_formateada()
        {
            if(!this.pedido_seleccionado.FECHA) return '';
            const fecha = new Date(this.pedido_seleccionado.FECHA);
            if(isNaN(fecha.getTime())) return this.pedido_seleccionado.FECHA;
            const dia = fecha.getDate().toString().padStart(2, '0');
            const mes = (fecha.getMonth() + 1).toString().padStart(2, '0');
            const anio = fecha.getFullYear();
            const horas = fecha.getHours().toString().padStart(2, '0');
            const minutos = fecha.getMinutes().toString().padStart(2, '0');
            const segundos = fecha.getSeconds().toString().padStart(2, '0');
            return `${dia}/${mes}/${anio} ${horas}:${minutos}:${segundos}`;
        },

        direccion_completa()
        {
            const partes = [];
            if(this.pedido_seleccionado.CALLE) partes.push(this.pedido_seleccionado.CALLE);
            if(this.pedido_seleccionado.NUM_EXTERIOR) partes.push(this.pedido_seleccionado.NUM_EXTERIOR);
            if(this.pedido_seleccionado.COLONIA) partes.push(this.pedido_seleccionado.COLONIA);
            if(this.pedido_seleccionado.CIUDAD) partes.push(this.pedido_seleccionado.CIUDAD);
            if(this.pedido_seleccionado.ESTADO) partes.push(this.pedido_seleccionado.ESTADO);
            if(this.pedido_seleccionado.CODIGO_POSTAL) partes.push(`CP: ${this.pedido_seleccionado.CODIGO_POSTAL}`);
            return partes.length > 0 ? partes.join(', ') : 'Dirección no disponible';
        },

        tiempo_desde_actualizacion()
        {
            if(!this.pedido_seleccionado.FECHA) return 'hace un momento';
            const fecha = new Date(this.pedido_seleccionado.FECHA);
            if(isNaN(fecha.getTime())) return 'hace un momento';
            const ahora = new Date();
            const diff_ms = ahora - fecha;
            const diff_seg = Math.floor(diff_ms / 1000);
            const diff_min = Math.floor(diff_seg / 60);
            const diff_hora = Math.floor(diff_min / 60);
            const diff_dia = Math.floor(diff_hora / 24);
            if(diff_seg < 60) return 'hace un momento';
            if(diff_min < 60) return `hace ${diff_min} ${diff_min === 1 ? 'minuto' : 'minutos'}`;
            if(diff_hora < 24) return `hace ${diff_hora} ${diff_hora === 1 ? 'hora' : 'horas'}`;
            if(diff_dia === 1) return 'hace 1 día';
            if(diff_dia < 30) return `hace ${diff_dia} días`;
            const diff_mes = Math.floor(diff_dia / 30);
            if(diff_mes === 1) return 'hace 1 mes';
            if(diff_mes < 12) return `hace ${diff_mes} meses`;
            const diff_anio = Math.floor(diff_dia / 365);
            if(diff_anio === 1) return 'hace 1 año';
            return `hace ${diff_anio} años`;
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
                case 'EXTREMA':
                    return 'morado';
                case 'CRITICA':
                    return 'rojo';
                case 'ALTA':
                    return 'amarillo';
                case 'BAJA':
                    return 'verde';
                default:
                    return '';
            }
        },

        async abrir_modal(pedido)
        {
            this.pedido_seleccionado = JSON.parse(JSON.stringify(pedido));
            const status_final_original = pedido.STATUS_FINAL;
            this.nueva_nota = '';
            
            if(pedido.STATUS_FINAL === 'REVISION DE INVENTARIO' || pedido.STATUS_FINAL === 'EN REVISION' || pedido.STATUS_FINAL === 'REVISADO' || pedido.STATUS_FINAL === 'Facturado' || pedido.STATUS_FINAL === 'Cancelado')
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/dabar/ventas/obtener_pedido_completo/`, { params: { id_pedido: pedido.ID } });
                if(response.data.response === "success")
                {
                    this.pedido_seleccionado = response.data.data;
                    this.pedido_seleccionado.STATUS_FINAL = status_final_original;
                    if(!this.pedido_seleccionado.HISTORIAL_NOTAS)
                    {
                        this.pedido_seleccionado.HISTORIAL_NOTAS = [];
                    }
                }
            }
            
            if(!this.esSoloLectura && this.pedido_seleccionado.PRODUCTOS)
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
        },

        async guardar_nota()
        {
            if(!this.pedido_seleccionado.ID)
            {
                Swal.fire('Error', 'ID del pedido no encontrado', 'error');
                return;
            }

            if(!this.nueva_nota || this.nueva_nota.trim() === '')
            {
                Swal.fire('Atención', 'Debes escribir una nota antes de guardar', 'warning');
                return;
            }

            const payload = {
                ID_PEDIDO: this.pedido_seleccionado.ID,
                NOTA: this.nueva_nota.trim()
            };

            axios.post(`${GLOBAL_APISERVER}/private/dabar/ventas/guardar_nota/`, payload).then(async response =>
            {
                if(response.data.response === 'success')
                {
                    Swal.fire('¡Guardado!', response.data.message, 'success');
                    this.nueva_nota = '';
                    
                    let response_update = await axios.get(`${GLOBAL_APISERVER}/private/dabar/ventas/obtener_pedido_completo/`, { params: { id_pedido: this.pedido_seleccionado.ID } });
                    if(response_update.data.response === "success")
                    {
                        const status_final_original = this.pedido_seleccionado.STATUS_FINAL;
                        this.pedido_seleccionado = response_update.data.data;
                        this.pedido_seleccionado.STATUS_FINAL = status_final_original;
                        if(!this.pedido_seleccionado.HISTORIAL_NOTAS)
                        {
                            this.pedido_seleccionado.HISTORIAL_NOTAS = [];
                        }
                    }
                }
                else
                {
                    Swal.fire('Error', response.data.message, 'error');
                }
            }).catch(() =>
            {
                Swal.fire('Error', 'No se pudo guardar la nota', 'error');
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

$(document).ready(function()
{
    $(document).on('hide.bs.dropdown', function(e)
    {
        if($(e.target).hasClass('dropdown-toggle') && $(e.relatedTarget).closest('.dropdown-menu').length)
        {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    });
    
    $(document).on('click', '.dropdown-menu', function(e)
    {
        e.stopPropagation();
    });
    
    $(document).on('click', '.dropdown-menu select', function(e)
    {
        e.stopPropagation();
    });
});
