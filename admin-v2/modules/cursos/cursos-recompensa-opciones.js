axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_recompensa: global_id_recompensa,
        nombre_recompensa: '',
        opciones: [],
        cargando: false,
        guardando: false,
        categorias_disponibles: [
            'Electrónicos',
            'Ropa y Accesorios',
            'Hogar y Jardín',
            'Deportes y Fitness',
            'Libros y Educación',
            'Juguetes y Juegos',
            'Salud y Belleza',
            'Automotriz',
            'Música y Entretenimiento',
            'Viajes y Turismo',
            'Alimentación',
            'Oficina y Negocios',
            'Arte y Manualidades',
            'Mascotas',
            'Otros'
        ]
    },

    mounted: async function()
    {
        if(!this.id_recompensa)
        {
            Swal.fire(
            {
                title: 'Error',
                html: '<strong>No se proporcionó el ID de la recompensa</strong>',
                icon: 'error',
                confirmButtonText: 'OK'
            }).then(() =>
            {
                window.location.href = './?view=cursos-recompensas';
            });
            return;
        }
        await this.cargar_recompensa_info();
        await this.cargar_opciones();
    },

    methods:
    {
        cargar_recompensa_info: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/recompensas/get_recompensa_info/', { params: { ID_RECOMPENSA: this.id_recompensa } });
            if(response.data.response == "success")
            {
                this.nombre_recompensa = response.data.data.NOMBRE;
            }
        },

        cargar_opciones: async function()
        {
            this.cargando = true;
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/recompensas/get_opciones/', { params: { ID_RECOMPENSA: this.id_recompensa } });
            if(response.data.response == "success")
            {
                this.opciones = response.data.data.map(opcion =>
                {
                    const cupones = (opcion.cupones || []).map(c =>
                    {
                        const fecha = (c.FECHA_EXPIRACION || '').toString();
                        const normalizada = /\d{4}-\d{2}-\d{2}/.test(fecha) ? fecha.substring(0, 10) : null;
                        return Object.assign({}, c, { FECHA_EXPIRACION: normalizada });
                    });
                    return {
                        ...opcion,
                        cupones: cupones,
                        filtro_estado: 'DISPONIBLE',
                        nuevo_cupon: ''
                    };
                });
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
            this.cargando = false;
        },

        agregar_opcion: function()
        {
            this.opciones.push({
                ID: null,
                ID_RECOMPENSA: parseInt(this.id_recompensa),
                NOMBRE: '',
                DESCRIPCION: '',
                CATEGORIA: '',
                COSTO: null,
                EXISTENCIAS: 0,
                ADQUIRIDOS: 0,
                ACTIVO: 1,
                cupones: [],
                filtro_estado: 'DISPONIBLE',
                nuevo_cupon: ''
            });
        },

        get_cupones_filtrados: function(opcion)
        {
            if(!opcion.cupones) return [];
            if(opcion.filtro_estado === 'TODOS') return opcion.cupones;
            return opcion.cupones.filter(c => c.ESTADO === opcion.filtro_estado);
        },

        agregar_cupon: function(opcion)
        {
            if(opcion.nuevo_cupon && opcion.nuevo_cupon.trim() !== '')
            {
                const codigo = opcion.nuevo_cupon.trim().toUpperCase();
                const existe = opcion.cupones.some(cupon =>
                    cupon.CODIGO.toUpperCase() === codigo
                );
                if(existe)
                {
                    Swal.fire(
                    {
                        title: 'Error',
                        html: `El código "<strong>${codigo}</strong>" ya existe en esta opción`,
                        icon: 'error'
                    });
                    return;
                }
                if(!opcion.cupones)
                {
                    opcion.cupones = [];
                }
                opcion.cupones.push(
                {
                    CODIGO: codigo,
                    ESTADO: 'DISPONIBLE',
                    FECHA_EXPIRACION: null
                });
                opcion.nuevo_cupon = '';
            }
        },

        eliminar_cupon: function(opcion, cupon)
        {
            const idx = opcion.cupones.indexOf(cupon);
            if(idx >= 0)
            {
                opcion.cupones.splice(idx, 1);
            }
        },

        actualizar_fecha_expiracion: function(cupon, fecha)
        {
            cupon.FECHA_EXPIRACION = fecha && fecha.trim() !== '' ? fecha : null;
        },

        limpiar_fecha_cupon: function(opcion, cupon)
        {
            const idx = opcion.cupones.indexOf(cupon);
            if(idx >= 0)
            {
                opcion.cupones[idx].FECHA_EXPIRACION = null;
            }
        },

        calcular_estado_cupon: function(cupon)
        {
            if(cupon.ESTADO === 'CANJEADO') return 'CANJEADO';
            if(!cupon.FECHA_EXPIRACION) return 'DISPONIBLE';
            const fecha_expiracion = new Date(cupon.FECHA_EXPIRACION);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            fecha_expiracion.setHours(0, 0, 0, 0);
            return fecha_expiracion < hoy ? 'EXPIRADO' : 'DISPONIBLE';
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

        guardar_opcion: async function(opcion)
        {
            if(opcion.NOMBRE == null || opcion.NOMBRE.trim() == '')
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>El título es obligatorio</strong>',
                    icon: 'error'
                });
                return;
            }
            if(opcion.COSTO == null || opcion.COSTO == '')
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>El costo es obligatorio</strong>',
                    icon: 'error'
                });
                return;
            }
            if(!opcion.cupones || opcion.cupones.length == 0)
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>Debe agregar al menos un cupón</strong>',
                    icon: 'error'
                });
                return;
            }
            const codigos_duplicados = this.validar_cupones_duplicados(opcion);
            if(codigos_duplicados.length > 0)
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: `Códigos duplicados encontrados: <strong>${codigos_duplicados.join(', ')}</strong>`,
                    icon: 'error'
                });
                return;
            }
            const cupones_actualizados = opcion.cupones.map(cupon =>
            {
                const estado_calculado = this.calcular_estado_cupon(cupon);
                return {
                    ...cupon,
                    ESTADO: estado_calculado
                };
            });
            const objeto_para_enviar = {
                ...opcion,
                cupones: cupones_actualizados
            };
            const accion = opcion.ID ? 'actualizar' : 'guardar';
            this.guardando = true;
            let response = await axios.post(GLOBAL_APISERVER + '/private/cursos/recompensas/guardar_opcion/', { objeto: objeto_para_enviar, accion: accion });
            this.guardando = false;
            Swal.fire(
            {
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                confirmButtonText: 'OK'
            });
            if(response.data.response == "success")
            {
                if(accion === 'guardar' && response.data.data.id_opcion)
                {
                    opcion.ID = response.data.data.id_opcion;
                }
                await this.cargar_opciones();
            }
        },

        validar_cupones_duplicados: function(opcion)
        {
            const codigos = opcion.cupones.map(cupon => cupon.CODIGO.toUpperCase());
            const duplicados = [];
            const codigos_vistos = {};
            codigos.forEach((codigo, index) =>
            {
                if(codigos_vistos[codigo])
                {
                    if(!duplicados.includes(codigo))
                    {
                        duplicados.push(codigo);
                    }
                }
                else
                {
                    codigos_vistos[codigo] = true;
                }
            });
            return duplicados;
        },

        eliminar_opcion: async function(opcion)
        {
            if(!opcion.ID)
            {
                const idx = this.opciones.indexOf(opcion);
                if(idx >= 0)
                {
                    this.opciones.splice(idx, 1);
                }
                return;
            }
            const result = await Swal.fire(
            {
                title: '¿Estás seguro?',
                html: `¿Deseas archivar la opción "<strong>${opcion.NOMBRE}</strong>"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });
            if(result.isConfirmed)
            {
                const response = await axios.delete(GLOBAL_APISERVER + '/private/cursos/recompensas/delete_opcion/?id=' + opcion.ID);
                if(response.data.response === 'success')
                {
                    Swal.fire(
                    {
                        title: '¡Excelente!',
                        html: '<strong>Opción eliminada correctamente</strong>',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                    await this.cargar_opciones();
                }
                else
                {
                    Swal.fire(
                    {
                        title: 'Error',
                        html: response.data.message || '<strong>Error al eliminar la opción</strong>',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        },

    },
});

