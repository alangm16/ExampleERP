axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        calendarios: [],
        total_registros: 0,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        paginas_totales: 1,
        domicilios_habitantes: [],
        paseos: [],
        busqueda: '',
        filtros: {
            paseo: '',
            frecuencia: '',
            monto_min: null,
            monto_max: null,
            dia_min: null,
            dia_max: null,
            cerca_fecha_pago: false
        },
        modal_titulo: 'Crear nuevo calendario',
        obj_calendario: {
            ID: null,
            ID_PREDIO_HABITANTE: '',
            DIA_PAGO: null,
            FRECUENCIA: '',
            MONTO_CUOTA: null,
            MONEDA: '',
            FECHA_INICIO: '',
            FECHA_FIN: '',
            OBSERVACIONES: '',
            CANALES_RECORDATORIO: [],
            DIAS_ANTICIPACION: null
        }
    },
    mounted: async function()
    {
        await this.obtener_domicilios_habitantes();
        await this.obtener_paseos();
        await this.obtener_calendarios();
    },
    methods: {
        async obtener_calendarios()
        {
            let params = new URLSearchParams();
            if(this.busqueda)
            {
                params.append('busqueda', this.busqueda);
            }
            if(this.filtros.paseo)
            {
                params.append('paseo', this.filtros.paseo);
            }
            if(this.filtros.frecuencia)
            {
                params.append('frecuencia', this.filtros.frecuencia);
            }
            if(this.filtros.monto_min !== null && this.filtros.monto_min !== '')
            {
                params.append('monto_min', this.filtros.monto_min);
            }
            if(this.filtros.monto_max !== null && this.filtros.monto_max !== '')
            {
                params.append('monto_max', this.filtros.monto_max);
            }
            if(this.filtros.dia_min !== null && this.filtros.dia_min !== '')
            {
                params.append('dia_min', this.filtros.dia_min);
            }
            if(this.filtros.dia_max !== null && this.filtros.dia_max !== '')
            {
                params.append('dia_max', this.filtros.dia_max);
            }
            if(this.filtros.cerca_fecha_pago)
            {
                params.append('cerca_fecha_pago', '1');
            }
            params.append('pagina', this.pagina_actual);
            params.append('registros_pagina', this.cantidad_registros_elegida);

            const url = GLOBAL_APISERVER + '/private/domtech/obtener_calendarios/' + (params.toString() ? '?' + params.toString() : '');
            const response = await axios.get(url);    
            if(response.data.response === 'success')
            {
                this.calendarios = response.data.data || [];
                this.total_registros = response.data.total || 0;
                this.paginas_totales = response.data.paginas_totales || 1;
            }
            else
            {
                toastr.error(response.data.message);
            }
        },

        async obtener_paseos()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/obtener_paseos/');
            if(response.data.response === "success")
            {
                this.paseos = response.data.data || [];
            }
        },

        aplicar_filtros()
        {
            this.pagina_actual = 1;
            this.obtener_calendarios();
        },

        mover_pagina(pagina)
        {
            if(pagina >= 1 && pagina <= this.paginas_totales)
            {
                this.pagina_actual = pagina;
                this.obtener_calendarios();
            }
        },

        cambiar_cantidad_registros()
        {
            this.pagina_actual = 1;
            this.obtener_calendarios();
        },

        limpiar_filtros()
        {
            this.busqueda = '';
            this.filtros = {
                paseo: '',
                frecuencia: '',
                monto_min: null,
                monto_max: null,
                dia_min: null,
                dia_max: null,
                cerca_fecha_pago: false
            };
            this.pagina_actual = 1;
            this.obtener_calendarios();
        },

        async obtener_domicilios_habitantes(id_calendario_excluir = null)
        {
            let url = GLOBAL_APISERVER + '/private/domtech/obtener_domicilios_habitantes/';
            if(id_calendario_excluir)
            {
                url += '?excluir_calendario_id=' + id_calendario_excluir;
            }
            let response = await axios.get(url);
            if(response.data.response === "success")
            {
                this.domicilios_habitantes = response.data.data || [];
            }
        },

        show_modal_insertar_calendario()
        {
            this.obtener_domicilios_habitantes();
            this.modal_titulo = 'Crear nuevo calendario';

            const fecha_actual = new Date();
            const anio = fecha_actual.getFullYear();
            const mes = String(fecha_actual.getMonth() + 1).padStart(2, '0');
            const dia = String(fecha_actual.getDate()).padStart(2, '0');
            const fecha_inicio_default = `${anio}-${mes}-${dia}`;


            this.obj_calendario = {
                ID: null,
                ID_PREDIO_HABITANTE: '',
                DIA_PAGO: null,
                FRECUENCIA: '',
                MONTO_CUOTA: null,
                MONEDA: '',
                FECHA_INICIO: fecha_inicio_default,
                FECHA_FIN: '',
                OBSERVACIONES: '',
                CANALES_RECORDATORIO: [],
                DIAS_ANTICIPACION: null
            };
            $('#modal-insertar-calendario').modal('show');
        },

        async show_modal_editar_calendario(id)
        {
            const calendario = this.calendarios.find(c => c.ID === id);
            if(calendario)
            {
                const id_predio_habitante = calendario.ID_PREDIO_HABITANTE;
                await this.obtener_domicilios_habitantes(id);
                this.modal_titulo = 'Editar calendario';
                this.obj_calendario = {
                    ID: calendario.ID,
                    ID_PREDIO_HABITANTE: null,
                    DIA_PAGO: calendario.DIA_PAGO || null,
                    FRECUENCIA: calendario.FRECUENCIA || '',
                    MONTO_CUOTA: calendario.MONTO_CUOTA || null,
                    MONEDA: calendario.MONEDA || '',
                    FECHA_INICIO: calendario.FECHA_INICIO || '',
                    FECHA_FIN: calendario.FECHA_FIN || '',
                    OBSERVACIONES: calendario.OBSERVACIONES || '',
                    CANALES_RECORDATORIO: calendario.CANALES_NOTIFICACION ? (Array.isArray(calendario.CANALES_NOTIFICACION) ? calendario.CANALES_NOTIFICACION : (typeof calendario.CANALES_NOTIFICACION === 'string' ? (calendario.CANALES_NOTIFICACION.trim().startsWith('[') ? (() => { try { return JSON.parse(calendario.CANALES_NOTIFICACION); } catch(e) { return calendario.CANALES_NOTIFICACION.split(','); } })() : calendario.CANALES_NOTIFICACION.split(',')) : [])) : [],
                    DIAS_ANTICIPACION: calendario.DIAS_ANTICIPACION_NOTIFICACION || null
                };
                this.$nextTick(() => {
                    if(id_predio_habitante)
                    {
                        const predio_habitante_encontrado = this.domicilios_habitantes.find(dh => dh.ID == id_predio_habitante);
                        if(predio_habitante_encontrado)
                        {
                            this.$set(this.obj_calendario, 'ID_PREDIO_HABITANTE', predio_habitante_encontrado.ID);
                        }
                        else
                        {
                            this.$set(this.obj_calendario, 'ID_PREDIO_HABITANTE', id_predio_habitante);
                        }
                    }
                });
                $('#modal-insertar-calendario').modal('show');
            }
        },

        async guardar_calendario()
        {
            if(!this.obj_calendario.ID_PREDIO_HABITANTE)
            {
                toastr.error("El campo Domicilio-habitante relación es obligatorio");
                return;
            }
            if(!this.obj_calendario.DIA_PAGO || this.obj_calendario.DIA_PAGO < 1 || this.obj_calendario.DIA_PAGO > 31)
            {
                toastr.error("El campo Día de pago es obligatorio y debe ser entre 1 y 31");
                return;
            }
            if(!this.obj_calendario.FRECUENCIA)
            {
                toastr.error("El campo Frecuencia es obligatorio");
                return;
            }
            if(!this.obj_calendario.MONTO_CUOTA || this.obj_calendario.MONTO_CUOTA <= 0)
            {
                toastr.error("El campo Monto cuota es obligatorio y debe ser mayor a 0");
                return;
            }
            if(!this.obj_calendario.MONEDA)
            {
                toastr.error("El campo Moneda es obligatorio");
                return;
            }
            if(!this.obj_calendario.FECHA_INICIO)
            {
                toastr.error("El campo Fecha inicio es obligatorio");
                return;
            }
            if(this.obj_calendario.FECHA_FIN && this.obj_calendario.FECHA_FIN < this.obj_calendario.FECHA_INICIO)
            {
                toastr.error("La fecha fin debe ser posterior a la fecha inicio");
                return;
            }
            if(!this.obj_calendario.CANALES_RECORDATORIO || this.obj_calendario.CANALES_RECORDATORIO.length === 0)
            {
                toastr.error("Debe seleccionar al menos un canal de recordatorio");
                return;
            }
            if(!this.obj_calendario.DIAS_ANTICIPACION || this.obj_calendario.DIAS_ANTICIPACION < 0)
            {
                toastr.error("El campo Días de anticipación del recordatorio es obligatorio");
                return;
            }

            let datos = {
                ID_PREDIO_HABITANTE: this.obj_calendario.ID_PREDIO_HABITANTE,
                DIA_PAGO: this.obj_calendario.DIA_PAGO || null,
                FRECUENCIA: this.obj_calendario.FRECUENCIA,
                MONTO_CUOTA: this.obj_calendario.MONTO_CUOTA,
                MONEDA: this.obj_calendario.MONEDA,
                FECHA_INICIO: this.obj_calendario.FECHA_INICIO,
                FECHA_FIN: this.obj_calendario.FECHA_FIN || null,
                OBSERVACIONES: this.obj_calendario.OBSERVACIONES || null,
                CANALES_NOTIFICACION: this.obj_calendario.CANALES_RECORDATORIO.join(','),
                DIAS_ANTICIPACION_NOTIFICACION: this.obj_calendario.DIAS_ANTICIPACION
            };

            let response;
            if(this.obj_calendario.ID)
            {
                datos.ID = this.obj_calendario.ID;
                response = await axios.put(GLOBAL_APISERVER + '/private/domtech/update_calendario/', datos);
            }
            else
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/domtech/insert_calendario/', datos);
            }

            if(response.data.response === "success")
            {
                toastr.success(response.data.message || "Calendario guardado correctamente");
                $('#modal-insertar-calendario').modal('hide');
                await this.obtener_calendarios();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo guardar el calendario");
            }
        },

        eliminar_calendario(id)
        {
            Swal.fire(
            {
                title: "¿Estás seguro?",
                html: "Se eliminará el calendario seleccionado",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.confirmar_eliminacion_calendario(id);
                }
            });
        },

        async confirmar_eliminacion_calendario(id)
        {
            let endpoint = '/private/domtech/delete_calendario/?id=' + id;
            let response = await axios.delete(GLOBAL_APISERVER + endpoint);
            if(response.data.response === "success")
            {
                toastr.success("Calendario eliminado correctamente");
                await this.obtener_calendarios();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo eliminar el calendario");
            }
        },

        calcular_proxima_fecha_pago(fecha_inicio, frecuencia, dia_pago, fecha_fin)
        {
            if(!fecha_inicio || !frecuencia)
            {
                return null;
            }

            const fecha_inicio_obj = new Date(fecha_inicio + 'T00:00:00');
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);

            let meses_a_sumar = 0;
            switch(frecuencia)
            {
                case 'MENSUAL':
                    meses_a_sumar = 1;
                    break;
                case 'BIMESTRAL':
                    meses_a_sumar = 2;
                    break;
                case 'TRIMESTRAL':
                    meses_a_sumar = 3;
                    break;
                case 'SEMESTRAL':
                    meses_a_sumar = 6;
                    break;
                case 'ANUAL':
                    meses_a_sumar = 12;
                    break;
                default:
                    return null;
            }

            let proxima_fecha = new Date(fecha_inicio_obj);

            if(dia_pago && dia_pago >= 1 && dia_pago <= 31)
            {
                const mes_inicio = proxima_fecha.getMonth();
                const anio_inicio = proxima_fecha.getFullYear();
                const ultimo_dia_mes_inicio = new Date(anio_inicio, mes_inicio + 1, 0).getDate();
                const dia_a_usar_inicio = Math.min(dia_pago, ultimo_dia_mes_inicio);
                proxima_fecha.setDate(dia_a_usar_inicio);
            }

            if(proxima_fecha <= hoy)
            {
                while(proxima_fecha <= hoy)
                {
                    const mes_actual = proxima_fecha.getMonth();
                    const anio_actual = proxima_fecha.getFullYear();
                    proxima_fecha.setMonth(mes_actual + meses_a_sumar);
                    
                    if(dia_pago && dia_pago >= 1 && dia_pago <= 31)
                    {
                        const mes_proxima = proxima_fecha.getMonth();
                        const anio_proxima = proxima_fecha.getFullYear();
                        const ultimo_dia_mes = new Date(anio_proxima, mes_proxima + 1, 0).getDate();
                        const dia_a_usar = Math.min(dia_pago, ultimo_dia_mes);
                        proxima_fecha.setDate(dia_a_usar);
                    }
                }
            }

            if(fecha_fin)
            {
                const fecha_fin_obj = new Date(fecha_fin + 'T00:00:00');
                fecha_fin_obj.setHours(0, 0, 0, 0);
                if(proxima_fecha > fecha_fin_obj)
                {
                    return null;
                }
            }

            return proxima_fecha.toISOString().split('T')[0];
        },

        obtener_proxima_fecha_formateada(calendario)
        {
            const fecha = this.calcular_proxima_fecha_pago(
                calendario.FECHA_INICIO,
                calendario.FRECUENCIA,
                calendario.DIA_PAGO,
                calendario.FECHA_FIN
            );
            return fecha || '--';
        },

        obtener_estado_calendario(calendario)
        {
            const fecha = this.calcular_proxima_fecha_pago(
                calendario.FECHA_INICIO,
                calendario.FRECUENCIA,
                calendario.DIA_PAGO,
                calendario.FECHA_FIN
            );
            if(!fecha)
            {
                if(calendario.FECHA_FIN)
                {
                    const fecha_fin_obj = new Date(calendario.FECHA_FIN + 'T00:00:00');
                    const hoy = new Date();
                    hoy.setHours(0, 0, 0, 0);
                    if(fecha_fin_obj < hoy)
                    {
                        return { texto: 'Finalizado', clase: 'badge-secondary' };
                    }
                }
                return { texto: 'Sin fecha', clase: 'badge-secondary' };
            }
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            const fecha_pago = new Date(fecha);
            fecha_pago.setHours(0, 0, 0, 0);
            const diferencia_ms = fecha_pago - hoy;
            const diferencia_dias = Math.ceil(diferencia_ms / (1000 * 60 * 60 * 24));
            if(diferencia_dias < 0)
            {
                return { texto: 'Vencido', clase: 'badge-secondary' };
            }
            if(diferencia_dias < 5)
            {
                return { texto: 'Próximo a pagar', clase: 'badge-danger' };
            }
            if(diferencia_dias < 10)
            {
                return { texto: 'Próximo', clase: 'badge-warning' };
            }
            return { texto: 'Al día', clase: 'badge-success' };
        }
    }
})