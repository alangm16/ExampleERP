axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 25,
        cantidad_total_registros: 0,

        string_de_busqueda: '',
        string_de_busqueda_cache: '',

        bonificaciones: [],
        bonificaciones_originales: [],
        clases_bonificacion: [],
        clases_disponibles: [],
        cupones_disponibles: [],
        cupones_seleccionados: [],

        objeto_bonificacion:
        {
            ID: null,
            ID_CLASE: '',
            NOMBRE: '',
            DESCRIPCION: '',
            PUNTOS: 0,
            FECHA_INICIO: null,
            HORA_INICIO: null,
            FECHA_FIN: null,
            HORA_FIN: null,
            ACTIVO: true
        },

        filtro_clase: '',
        filtro_estado: '',
        filtro_fecha_inicio: '',
        filtro_fecha_fin: '',

        accion_db: '',
        modal: null,

        dropdown_clase_abierto: false,
        busqueda_clase: '',

        dropdown_cupones_abierto: false,
        busqueda_cupon: '',

        potenciadores_activos: false,
        potenciadores_clases: [],
        modal_potenciadores: null
    },

    mounted: function()
    {
        this.get_all_bonificaciones();
        this.get_all_clases();
        this.get_cupones_activos();
        this.get_configuracion_potenciadores();
        this.inicializar_eventos();
        this.inicializar_click_outside();
        this.$nextTick(() =>
        {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },

    watch:
    {
        string_de_busqueda: function()
        {
            if(this.string_de_busqueda === '')
            {
                this.buscar();
            }
        }
    },

    methods:
    {
        get_all_bonificaciones: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/bonificaciones/');
            if(response.data.response == "success")
            {
                let bonificaciones = response.data.bonificaciones || response.data.data || [];
                this.bonificaciones_originales = bonificaciones;
                this.aplicar_filtros();
            }
            else
            {
                Swal.fire(
                {
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    confirmButtonText: 'OK'
                });
            }
        },

        get_all_clases: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/clases/');
            if(response.data && response.data.clases)
            {
                this.clases_disponibles = response.data.clases;
                let clases_map = {};
                this.bonificaciones_originales.forEach(b =>
                {
                    if(b.CLASE_ID && !clases_map[b.CLASE_ID])
                    {
                        clases_map[b.CLASE_ID] = true;
                        let clase = this.clases_disponibles.find(c => c.ID == b.CLASE_ID);
                        if(clase)
                        {
                            this.clases_bonificacion.push(clase);
                        }
                    }
                });
                this.cargar_clases_filtro();
            }
        },

        get_cupones_activos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/cupones_activos/');
            if(response.data && response.data.response == "success" && response.data.data)
            {
                this.cupones_disponibles = response.data.data;
            }
        },

        aplicar_filtros: function()
        {
            let filtrados = this.bonificaciones_originales.filter(b =>
            {
                let coincide_texto = !this.string_de_busqueda || 
                    (b.NOMBRE && b.NOMBRE.toLowerCase().includes(this.string_de_busqueda.toLowerCase())) || 
                    (b.DESCRIPCION && b.DESCRIPCION.toLowerCase().includes(this.string_de_busqueda.toLowerCase()));

                let coincide_clase = !this.filtro_clase || b.CLASE_ID == this.filtro_clase;

                let activo = b.activo === 'activo' || b.ACTIVO === 1;
                let coincide_estado = !this.filtro_estado || 
                    (this.filtro_estado === 'activo' && activo) || 
                    (this.filtro_estado === 'inactivo' && !activo);

                let boni_inicio = b.FECHA_INICIO ? b.FECHA_INICIO.substr(0, 10) : null;
                let boni_fin = b.FECHA_FIN ? b.FECHA_FIN.substr(0, 10) : null;
                let boni_inicio_date = boni_inicio ? new Date(boni_inicio) : null;
                let boni_fin_date = boni_fin ? new Date(boni_fin) : null;
                let filtro_inicio_date = this.filtro_fecha_inicio ? new Date(this.filtro_fecha_inicio) : null;
                let filtro_fin_date = this.filtro_fecha_fin ? new Date(this.filtro_fecha_fin) : null;

                let coincide_rango = true;
                if(filtro_inicio_date && filtro_fin_date)
                {
                    coincide_rango = boni_inicio_date && boni_fin_date &&
                        boni_inicio_date >= filtro_inicio_date &&
                        boni_fin_date <= filtro_fin_date;
                }
                else if(filtro_inicio_date)
                {
                    coincide_rango = boni_inicio_date && boni_inicio_date >= filtro_inicio_date;
                }
                else if(filtro_fin_date)
                {
                    coincide_rango = boni_fin_date && boni_fin_date <= filtro_fin_date;
                }

                return coincide_texto && coincide_clase && coincide_estado && coincide_rango;
            });

            this.cantidad_total_registros = filtrados.length;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;

            let inicio = (this.pagina_actual - 1) * this.cantidad_registros_elegida;
            let fin = inicio + this.cantidad_registros_elegida;
            this.bonificaciones = filtrados.slice(inicio, fin);
        },


        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            this.aplicar_filtros();
        },

        cambiar_cantidad_registros: async function()
        {
            if(this.cantidad_registros_elegida === -1)
            {
                this.cantidad_registros_elegida = this.cantidad_total_registros;
            }
            this.ir_inicio();
        },

        mover_pagina: async function(pagina)
        {
            if(pagina < 1 || pagina > this.total_de_paginas)
            {
                return;
            }
            this.pagina_actual = pagina;
            this.aplicar_filtros();
        },

        buscar: async function()
        {
            this.ir_inicio();
            this.aplicar_filtros();
        },

        abrir_modal: async function(accion, obj)
        {
            this.accion_db = accion;

            if(accion === 'guardar')
            {
                document.getElementById("modalAgregarBonificacionLabel").innerText = 'Agregar bonificación';
                this.objeto_bonificacion.ID = null;
                this.objeto_bonificacion.ID_CLASE = '';
                this.objeto_bonificacion.NOMBRE = '';
                this.objeto_bonificacion.DESCRIPCION = '';
                this.objeto_bonificacion.PUNTOS = 0;
                this.objeto_bonificacion.FECHA_INICIO = null;
                this.objeto_bonificacion.HORA_INICIO = null;
                this.objeto_bonificacion.FECHA_FIN = null;
                this.objeto_bonificacion.HORA_FIN = null;
                this.$set(this.objeto_bonificacion, 'ACTIVO', true);
                this.dropdown_clase_abierto = false;
                this.busqueda_clase = '';
                this.dropdown_cupones_abierto = false;
                this.busqueda_cupon = '';
                this.cupones_seleccionados = [];
            }
            else if(accion === 'actualizar')
            {
                document.getElementById("modalAgregarBonificacionLabel").innerText = 'Editar bonificación';
                let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/bonificacion/', { params: { ID: obj.ID } });
                if(response.data && response.data.response == "success" && response.data.data)
                {
                    let b = response.data.data;
                    this.objeto_bonificacion.ID = parseInt(b.ID);
                    this.objeto_bonificacion.ID_CLASE = b.ID_CLASE ? parseInt(b.ID_CLASE) : '';
                    this.objeto_bonificacion.NOMBRE = b.NOMBRE || '';
                    this.objeto_bonificacion.DESCRIPCION = b.DESCRIPCION || '';
                    this.objeto_bonificacion.PUNTOS = b.PUNTOS || 0;
                    
                    if(b.FECHA_INICIO)
                    {
                        this.objeto_bonificacion.FECHA_INICIO = (b.FECHA_INICIO + '').substr(0, 10);
                    }
                    else
                    {
                        this.objeto_bonificacion.FECHA_INICIO = null;
                    }
                    
                    if(b.HORA_INICIO)
                    {
                        let hora_inicio_str = (b.HORA_INICIO + '').substr(0, 5);
                        this.objeto_bonificacion.HORA_INICIO = hora_inicio_str;
                    }
                    else
                    {
                        this.objeto_bonificacion.HORA_INICIO = null;
                    }
                    
                    if(b.FECHA_FIN)
                    {
                        this.objeto_bonificacion.FECHA_FIN = (b.FECHA_FIN + '').substr(0, 10);
                    }
                    else
                    {
                        this.objeto_bonificacion.FECHA_FIN = null;
                    }
                    
                    if(b.HORA_FIN)
                    {
                        let hora_fin_str = (b.HORA_FIN + '').substr(0, 5);
                        this.objeto_bonificacion.HORA_FIN = hora_fin_str;
                    }
                    else
                    {
                        this.objeto_bonificacion.HORA_FIN = null;
                    }
                    
                    this.$set(this.objeto_bonificacion, 'ACTIVO', !!(b.activo === 'activo' || b.ACTIVO === 1 || b.ACTIVO === '1' || b.ACTIVO === true));

                    if(b.ID_CLASE && !this.clases_disponibles.find(c => c.ID == b.ID_CLASE))
                    {
                        this.clases_disponibles.push({
                            ID: b.ID_CLASE,
                            CLASE_NOMBRE: b.CLASE_NOMBRE || 'Clase seleccionada',
                            MODULO_NOMBRE: b.MODULO_NOMBRE || ''
                        });
                    }

                    if(b.CUPONES && Array.isArray(b.CUPONES))
                    {
                        this.cupones_seleccionados = b.CUPONES.map(id => parseInt(id)).filter(id => !isNaN(id));
                    }
                    else if(b.CUPONES && typeof b.CUPONES === 'string')
                    {
                        try
                        {
                            let cupones_parseados = JSON.parse(b.CUPONES);
                            if(Array.isArray(cupones_parseados))
                            {
                                this.cupones_seleccionados = cupones_parseados.map(id => parseInt(id)).filter(id => !isNaN(id));
                            }
                            else
                            {
                                this.cupones_seleccionados = [];
                            }
                        }
                        catch(e)
                        {
                            this.cupones_seleccionados = [];
                        }
                    }
                    else
                    {
                        this.cupones_seleccionados = [];
                    }
                }
                else
                {
                    Swal.fire(
                    {
                        title: 'Error',
                        html: '<strong>No se pudo cargar la bonificación</strong>',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    return;
                }
                this.dropdown_clase_abierto = false;
                this.busqueda_clase = '';
                this.dropdown_cupones_abierto = false;
                this.busqueda_cupon = '';
            }
            this.modal = new bootstrap.Modal(document.getElementById("modalAgregarBonificacion"));
            this.modal.show();
            this.$nextTick(() =>
            {
                $('[data-toggle="tooltip"]').tooltip();
            });
        },

        eliminar_bonificacion: async function(bonificacion)
        {
            const result = await Swal.fire({
                title: '¿Estás seguro?',
                html: `¿Deseas archivar la bonificación "<strong>${bonificacion.NOMBRE}</strong>"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });

            if(result.isConfirmed)
            {
                const response = await axios.delete(GLOBAL_APISERVER + '/private/cursos/eliminar_bonificacion/', { params: { ID: bonificacion.ID } });

                if(response.data && response.data.response === 'success')
                {
                    Swal.fire({
                        title: '¡Excelente!',
                        html: '<strong>Bonificación eliminada correctamente</strong>',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                    await this.get_all_bonificaciones();
        }
        else
        {
                    Swal.fire({
                        title: 'Error',
                        html: response.data.message || '<strong>Error al eliminar la bonificación</strong>',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        },

        guardar_objeto: async function()
        {
            let nombre = this.objeto_bonificacion.NOMBRE;
            let descripcion = this.objeto_bonificacion.DESCRIPCION;
            let puntos = this.objeto_bonificacion.PUNTOS;
            let id_clase = this.objeto_bonificacion.ID_CLASE;
            let fecha_inicio = this.objeto_bonificacion.FECHA_INICIO;
            let hora_inicio = this.objeto_bonificacion.HORA_INICIO;
            let fecha_fin = this.objeto_bonificacion.FECHA_FIN;
            let hora_fin = this.objeto_bonificacion.HORA_FIN;
            let activo = this.objeto_bonificacion.ACTIVO;

            if(!nombre || nombre.trim() == '')
            {
                Swal.fire({
                    title: 'Error',
                    html: '<strong>El nombre es obligatorio</strong>',
                    icon: 'error'
                });
                return;
            }

            if(!descripcion || descripcion.trim() == '')
            {
                Swal.fire({
                    title: 'Error',
                    html: '<strong>La descripción es obligatoria</strong>',
                    icon: 'error'
                });
                return;
            }

            if(!puntos || puntos == '' || puntos == 0)
            {
                Swal.fire({
                    title: 'Error',
                    html: '<strong>Los puntos son obligatorios y deben ser mayor a 0</strong>',
                    icon: 'error'
                });
                return;
            }

            if(!id_clase || id_clase == '' || id_clase == null)
            {
                Swal.fire({
                    title: 'Error',
                    html: '<strong>La clase es obligatoria</strong>',
                    icon: 'error'
                });
                return;
            }

            let hora_inicio_val = hora_inicio || '00:00:00';
            let hora_fin_val = hora_fin || '23:59:59';
            let hoy = new Date();
            let inicio_date = fecha_inicio ? new Date(`${fecha_inicio}T${hora_inicio_val}`) : null;
            let fin_date = fecha_fin ? new Date(`${fecha_fin}T${hora_fin_val}`) : null;


            if(fin_date && fin_date < hoy)
            {
                Swal.fire({
                    title: 'Fecha inválida',
                    html: '<strong>La fecha y hora de fin no puede ser anterior a este momento</strong>',
                    icon: 'warning'
                });
                return;
            }

            if(inicio_date && fin_date && fin_date <= inicio_date)
            {
                Swal.fire({
                    title: 'Fechas inválidas',
                    html: '<strong>La fecha y hora de fin debe ser mayor a la de inicio</strong>',
                    icon: 'warning'
                });
                return;
            }

            let fecha_inicio_completa = null;
            let fecha_fin_completa = null;

            if(fecha_inicio)
            {
                let hora = hora_inicio || '00:00:00';
                fecha_inicio_completa = `${fecha_inicio} ${hora}`;
            }

            if(fecha_fin)
            {
                let hora = hora_fin || '23:59:59';
                fecha_fin_completa = `${fecha_fin} ${hora}`;
            }

            let data = {
                ID_CLASE: id_clase && id_clase != '' ? parseInt(id_clase) : null,
                NOMBRE: nombre,
                DESCRIPCION: descripcion,
                FECHA_INICIO: fecha_inicio_completa,
                HORA_INICIO: hora_inicio || null,
                FECHA_FIN: fecha_fin_completa,
                HORA_FIN: hora_fin || null,
                PUNTOS: parseInt(puntos) || 0,
                ARCHIVADO: 0,
                ACTIVO: activo ? 1 : 0,
                CUPONES: this.cupones_seleccionados || []
            };

            if(this.accion_db === 'actualizar')
            {
                data.ID = parseInt(this.objeto_bonificacion.ID);
            }

            const result = await Swal.fire({
                title: this.accion_db === 'actualizar' ? '¿Actualizar bonificación?' : '¿Agregar bonificación?',
                html: this.accion_db === 'actualizar' ? '<strong>¿Deseas actualizar esta bonificación?</strong>' : '<strong>¿Deseas guardar esta bonificación?</strong>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: this.accion_db === 'actualizar' ? 'Sí, actualizar' : 'Sí, guardar',
                confirmButtonColor: '#2B78C0',
                cancelButtonText: 'Cancelar',
                cancelButtonColor: '#C82333'
            });

            if(result.isConfirmed)
            {
                let axios_call = this.accion_db === 'actualizar' ? 
                    axios.put(GLOBAL_APISERVER + '/private/cursos/editar_bonificacion/', data) : 
                    axios.post(GLOBAL_APISERVER + '/private/cursos/agregar_bonificacion/', data);

                let response = await axios_call;

                if(response.data && response.data.response === 'success')
                {
                    Swal.fire({
                        title: '¡Listo!',
                        html: response.data.message || (this.accion_db === 'actualizar' ? '<strong>Bonificación actualizada</strong>' : '<strong>Bonificación agregada</strong>'),
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                    this.modal.hide();
                    await this.get_all_bonificaciones();
                }
                else
                {
                    Swal.fire({
                        title: 'Error',
                        html: response.data.message || '<strong>Error al guardar</strong>',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha) return '';
            const meses = [
                'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
            ];
            const d = new Date(fecha);
            const day = d.getDate();
            const month = meses[d.getMonth()];
            const year = d.getFullYear();
            return `${day} de ${month} de ${year}`;
        },

        obtener_estado_bonificacion: function(bonificacion)
        {
            return bonificacion.activo === 'activo' || bonificacion.ACTIVO === 1;
        },

        tiene_busqueda_activa: function()
        {
            return (this.string_de_busqueda && this.string_de_busqueda.trim() !== '') ||
                   this.filtro_clase !== '' ||
                   this.filtro_estado !== '' ||
                   this.filtro_fecha_inicio !== '' ||
                   this.filtro_fecha_fin !== '';
        },

        inicializar_eventos: function()
        {
        },

        inicializar_click_outside: function()
        {
            const self = this;
            document.addEventListener('click', function(event)
            {
                if(!event.target.closest('.dropdown-select-clase'))
                {
                    self.dropdown_clase_abierto = false;
                }
                if(!event.target.closest('.dropdown-select-cupones'))
                {
                    self.dropdown_cupones_abierto = false;
                }
            });
        },

        cargar_clases_filtro: function()
        {
        },

        toggle_dropdown_clase: function()
        {
            this.dropdown_clase_abierto = !this.dropdown_clase_abierto;
            if(this.dropdown_clase_abierto)
            {
                this.busqueda_clase = '';
                this.$nextTick(() =>
                {
                    const input = document.querySelector('.dropdown-menu-clase input');
                    if(input)
                    {
                        input.focus();
                    }
                });
            }
        },

        buscar_clase: function()
        {
        },

        filtrar_clases: function()
        {
        },

        get_clases_filtradas_agrupadas: function()
        {
            let busqueda = this.busqueda_clase ? this.busqueda_clase.toLowerCase() : '';
            let clases_filtradas = this.clases_disponibles.filter(clase =>
            {
                if(!busqueda) return true;
                let nombre_clase = (clase.CLASE_NOMBRE || '').toLowerCase();
                let nombre_modulo = (clase.MODULO_NOMBRE || '').toLowerCase();
                return nombre_clase.includes(busqueda) || nombre_modulo.includes(busqueda);
            });

            let grupos = {};
            clases_filtradas.forEach(clase =>
            {
                let modulo = clase.MODULO_NOMBRE || 'Sin módulo';
                if(!grupos[modulo])
                {
                    grupos[modulo] = [];
                }
                grupos[modulo].push(clase);
            });

            return Object.keys(grupos).sort().map(modulo => ({
                modulo: modulo,
                clases: grupos[modulo].sort((a, b) => (a.CLASE_NOMBRE || '').localeCompare(b.CLASE_NOMBRE || ''))
            }));
        },

        seleccionar_clase: function(clase)
        {
            this.objeto_bonificacion.ID_CLASE = parseInt(clase.ID);
            this.dropdown_clase_abierto = false;
            this.busqueda_clase = '';
        },

        get_clase_seleccionada_nombre: function()
        {
            if(!this.objeto_bonificacion.ID_CLASE) return '';
            let clase = this.clases_disponibles.find(c => c.ID == this.objeto_bonificacion.ID_CLASE);
            if(clase)
            {
                return `${clase.CLASE_NOMBRE} (${clase.MODULO_NOMBRE})`;
            }
            return '';
        },

        toggle_dropdown_cupones: function()
        {
            this.dropdown_cupones_abierto = !this.dropdown_cupones_abierto;
            if(this.dropdown_cupones_abierto)
            {
                this.busqueda_cupon = '';
                this.$nextTick(() =>
                {
                    const input = document.querySelector('.dropdown-menu-cupones input');
                    if(input)
                    {
                        input.focus();
                    }
                });
            }
        },

        filtrar_cupones: function()
        {
        },

        get_cupones_filtrados: function()
        {
            let busqueda = this.busqueda_cupon ? this.busqueda_cupon.toLowerCase() : '';
            return this.cupones_disponibles.filter(cupon =>
            {
                if(!busqueda) return true;
                let nombre_cupon = (cupon.CUPON || '').toLowerCase();
                let tipo = (cupon.TIPO || '').toLowerCase();
                return nombre_cupon.includes(busqueda) || tipo.includes(busqueda);
            });
        },

        get_cupones_seleccionados_nombres: function()
        {
            if(this.cupones_seleccionados.length === 0) return 'Ningún cupón seleccionado';
            if(this.cupones_seleccionados.length === 1)
            {
                let id_buscado = parseInt(this.cupones_seleccionados[0]);
                let cupon = this.cupones_disponibles.find(c => parseInt(c.ID) === id_buscado);
                return cupon ? cupon.CUPON : '1 cupón seleccionado';
            }
            return `${this.cupones_seleccionados.length} cupones seleccionados`;
        },

        toggle_cupon: function(id_cupon)
        {
            let id_buscado = parseInt(id_cupon);
            let index = this.cupones_seleccionados.findIndex(id => parseInt(id) === id_buscado);
            if(index > -1)
            {
                this.cupones_seleccionados.splice(index, 1);
            }
            else
            {
                this.cupones_seleccionados.push(id_buscado);
            }
        },

        cupon_seleccionado: function(id_cupon)
        {
            let id_buscado = parseInt(id_cupon);
            return this.cupones_seleccionados.some(id => parseInt(id) === id_buscado);
        },

        formatear_fecha_hora: function(fecha, hora)
        {
            if(!fecha)
            {
                return {
                    fecha: '-',
                    hora: ''
                };
            }
            let fecha_str = fecha.substr(0, 10);
            let hora_str = '';
            if(hora)
            {
                let hora_parts = hora.substr(0, 5).split(':');
                let horas = parseInt(hora_parts[0]);
                let minutos = hora_parts[1];
                let ampm = horas >= 12 ? 'PM' : 'AM';
                let horas_12 = horas % 12;
                if(horas_12 === 0) horas_12 = 12;
                hora_str = `${horas_12}:${minutos} ${ampm}`;
            }
            return {
                fecha: fecha_str,
                hora: hora_str
            };
        },

        get_configuracion_potenciadores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/configuracion_potenciadores/');
            if(response.data && response.data.response == "success" && response.data.data)
            {
                this.potenciadores_activos = response.data.data.ACTIVAR_POTENCIADORES || false;
            }
        },

        actualizar_potenciadores: async function()
        {
        },

        abrir_modal_potenciadores: async function()
        {
            await this.get_configuracion_potenciadores();
            await this.get_potenciadores_clases();
            this.modal_potenciadores = new bootstrap.Modal(document.getElementById("modalPotenciadores"));
            this.modal_potenciadores.show();
            this.$nextTick(() =>
            {
                $('[data-toggle="tooltip"]').tooltip();
            });
        },

        get_potenciadores_clases: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/potenciadores_clases/');
            if(response.data && response.data.response == "success" && response.data.data)
            {
                this.potenciadores_clases = response.data.data.clases || [];
            }
            else
            {
                this.potenciadores_clases = [];
            }
        },

        guardar_potenciadores: async function()
        {
            let errores = [];

            if(!this.potenciadores_clases || this.potenciadores_clases.length === 0)
            {
                Swal.fire({
                    title: 'Error',
                    html: '<strong>No hay potenciadores configurados</strong>',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }

            for(let i = 0; i < this.potenciadores_clases.length; i++)
            {
                let p = this.potenciadores_clases[i];
                if(!p.puntos || p.puntos <= 0)
                {
                    let nombre_clase = p.clase || `Potenciador ${i + 1}`;
                    errores.push(`${nombre_clase}: Los puntos deben ser mayor a 0`);
                }
                if(!p.evidencias_requeridas || p.evidencias_requeridas < 1)
                {
                    let nombre_clase = p.clase || `Potenciador ${i + 1}`;
                    errores.push(`${nombre_clase}: Las evidencias requeridas deben ser al menos 1`);
                }
            }

            if(errores.length > 0)
            {
                Swal.fire({
                    title: 'Error de validación',
                    html: '<strong>Por favor corrige los siguientes errores:</strong><br><br>' + errores.join('<br>'),
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }

            const result = await Swal.fire({
                title: '¿Guardar configuración?',
                html: '<strong>¿Deseas guardar la configuración de potenciadores?</strong>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, guardar',
                confirmButtonColor: '#2B78C0',
                cancelButtonText: 'Cancelar',
                cancelButtonColor: '#C82333'
            });

            if(result.isConfirmed)
            {
                let data_potenciadores = {
                    clases: this.potenciadores_clases.map(p => ({
                        id: p.id || '',
                        clase: p.clase || '',
                        puntos: parseInt(p.puntos) || 0,
                        evidencias_requeridas: parseInt(p.evidencias_requeridas) || 1,
                        descripcion: p.descripcion ? p.descripcion.trim() : '',
                        activo: p.activo ? true : false
                    }))
                };

                let data_activar = {
                    ACTIVAR_POTENCIADORES: this.potenciadores_activos
                };

                let response_potenciadores = await axios.put(GLOBAL_APISERVER + '/private/cursos/potenciadores_clases/', data_potenciadores);
                let response_activar = await axios.put(GLOBAL_APISERVER + '/private/cursos/configuracion_potenciadores/', data_activar);

                if(response_potenciadores.data && response_potenciadores.data.response === 'success' && response_activar.data && response_activar.data.response === 'success')
                {
                    Swal.fire({
                        title: '¡Listo!',
                        html: '<strong>Configuración de potenciadores guardada correctamente</strong>',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                    this.modal_potenciadores.hide();
                    await this.get_configuracion_potenciadores();
                    await this.get_potenciadores_clases();
                }
                else
                {
                    let mensaje_error = 'Error al guardar la configuración';
                    if(response_potenciadores.data && response_potenciadores.data.message)
                    {
                        mensaje_error = response_potenciadores.data.message;
                    }
                    else if(response_activar.data && response_activar.data.message)
                    {
                        mensaje_error = response_activar.data.message;
                    }
                    Swal.fire({
                        title: 'Error',
                        html: '<strong>' + mensaje_error + '</strong>',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        }
    },

    watch:
    {
        filtro_clase: function()
        {
            this.ir_inicio();
        },

        filtro_estado: function()
        {
            this.ir_inicio();
        },

        filtro_fecha_inicio: function()
        {
            this.ir_inicio();
        },

        filtro_fecha_fin: function()
        {
            this.ir_inicio();
        }
    }
});
