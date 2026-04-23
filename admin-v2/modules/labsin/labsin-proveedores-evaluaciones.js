axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSubheader = new Vue(
{
    el: '#vue-app-subheader',
    data:
    {
        busqueda: '',
        total_de_resultados: 0
    },
    methods:
    {
        buscar_evaluaciones: function()
        {
            app.buscar_evaluaciones();
        }
    }
});

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        evaluaciones: [],
        proveedor_seleccionado: {
            ID_PROVEEDOR: null,
            CODIGO: '',
            NOMBRE: ''
        },
        obj_evaluacion: {
            ID_EVALUACION: null,
            ID_PROVEEDOR: null,
            CRITERIO: '',
            PUNTUACION: null,
            COMENTARIOS: '',
            RECOMENDACIONES: '',
            APROBADA: true
        },
        modo_edicion: false
    },

    mounted: async function()
    {
        this.get_id_proveedor_from_url();
        this.load_datos_ejemplo();
        this.initialize_tooltips();
    },

    methods:
    {
        get_id_proveedor_from_url: function()
        {
            const urlParams = new URLSearchParams(window.location.search);
            const id_proveedor = urlParams.get('id_proveedor');
            if(id_proveedor)
            {
                this.proveedor_seleccionado.ID_PROVEEDOR = id_proveedor;
                this.load_proveedor_info();
            }
        },

        load_proveedor_info: function()
        {
            const proveedores = [
                {
                    ID_PROVEEDOR: 1,
                    CODIGO: 'PROV001',
                    NOMBRE: 'Química Avanzada S.A.'
                },
                {
                    ID_PROVEEDOR: 2,
                    CODIGO: 'PROV002',
                    NOMBRE: 'Equipos Científicos México'
                },
                {
                    ID_PROVEEDOR: 3,
                    CODIGO: 'PROV003',
                    NOMBRE: 'Consumibles Lab Express'
                }
            ];

            const proveedor = proveedores.find(p => p.ID_PROVEEDOR == this.proveedor_seleccionado.ID_PROVEEDOR);
            if(proveedor)
            {
                this.proveedor_seleccionado = proveedor;
            }
        },

        load_datos_ejemplo: function()
        {
            this.evaluaciones = [
                {
                    ID_EVALUACION: 1,
                    ID_PROVEEDOR: this.proveedor_seleccionado.ID_PROVEEDOR,
                    FECHA_EVALUACION: '2024-01-15',
                    EVALUADOR: 'admin@labsin.com',
                    CRITERIO: 'Calidad del producto',
                    PUNTUACION: 9,
                    COMENTARIOS: 'Excelente calidad en todos los reactivos entregados',
                    RECOMENDACIONES: 'Mantener el mismo estándar de calidad',
                    APROBADA: true
                },
                {
                    ID_EVALUACION: 2,
                    ID_PROVEEDOR: this.proveedor_seleccionado.ID_PROVEEDOR,
                    FECHA_EVALUACION: '2024-01-10',
                    EVALUADOR: 'maria.garcia@labsin.com',
                    CRITERIO: 'Cumplimiento de fechas',
                    PUNTUACION: 7,
                    COMENTARIOS: 'Buena puntualidad, solo un retraso menor',
                    RECOMENDACIONES: 'Mejorar comunicación en caso de retrasos',
                    APROBADA: true
                },
                {
                    ID_EVALUACION: 3,
                    ID_PROVEEDOR: this.proveedor_seleccionado.ID_PROVEEDOR,
                    FECHA_EVALUACION: '2024-01-05',
                    EVALUADOR: 'carlos.lopez@labsin.com',
                    CRITERIO: 'Atención al cliente',
                    PUNTUACION: 8,
                    COMENTARIOS: 'Muy buena atención y respuesta rápida',
                    RECOMENDACIONES: 'Continuar con el excelente servicio',
                    APROBADA: true
                }
            ];

            appSubheader.total_de_resultados = this.evaluaciones.length;
        },

        initialize_tooltips: function()
        {
            $('[data-toggle="tooltip"]').tooltip();
        },

        buscar_evaluaciones: async function()
        {
            if(!this.busqueda.trim())
            {
                this.load_datos_ejemplo();
                return;
            }

            const busqueda_lower = this.busqueda.toLowerCase();
            const evaluaciones_filtradas = this.evaluaciones.filter(evaluacion => 
                evaluacion.CRITERIO.toLowerCase().includes(busqueda_lower) ||
                evaluacion.COMENTARIOS.toLowerCase().includes(busqueda_lower) ||
                evaluacion.EVALUADOR.toLowerCase().includes(busqueda_lower)
            );

            this.evaluaciones = evaluaciones_filtradas;
            appSubheader.total_de_resultados = this.evaluaciones.length;
        },

        volver_proveedores: function()
        {
            window.location.href = 'labsin-proveedores.php';
        },

        show_modal_insertar: function()
        {
            this.modo_edicion = false;
            this.obj_evaluacion = {
                ID_EVALUACION: null,
                ID_PROVEEDOR: this.proveedor_seleccionado.ID_PROVEEDOR,
                CRITERIO: '',
                PUNTUACION: null,
                COMENTARIOS: '',
                RECOMENDACIONES: '',
                APROBADA: true
            };
            document.getElementById('modal-titulo').textContent = 'Nueva evaluación';
            $('#vue-modal-insertar-editar').modal('show');
        },

        show_modal_editar: async function(id_evaluacion)
        {
            this.modo_edicion = true;
            const evaluacion = this.evaluaciones.find(e => e.ID_EVALUACION == id_evaluacion);
            if(evaluacion)
            {
                this.obj_evaluacion = {
                    ID_EVALUACION: evaluacion.ID_EVALUACION,
                    ID_PROVEEDOR: evaluacion.ID_PROVEEDOR,
                    CRITERIO: evaluacion.CRITERIO,
                    PUNTUACION: evaluacion.PUNTUACION,
                    COMENTARIOS: evaluacion.COMENTARIOS,
                    RECOMENDACIONES: evaluacion.RECOMENDACIONES,
                    APROBADA: evaluacion.APROBADA
                };
                document.getElementById('modal-titulo').textContent = 'Editar evaluación';
                $('#vue-modal-insertar-editar').modal('show');
            }
        },

        validar_formulario: function()
        {
            if(!this.obj_evaluacion.CRITERIO.trim())
            {
                toastr.error('El criterio es obligatorio');
                return false;
            }

            if(!this.obj_evaluacion.PUNTUACION || this.obj_evaluacion.PUNTUACION < 1 || this.obj_evaluacion.PUNTUACION > 10)
            {
                toastr.error('La puntuación debe estar entre 1 y 10');
                return false;
            }

            if(!this.obj_evaluacion.COMENTARIOS.trim())
            {
                toastr.error('Los comentarios son obligatorios');
                return false;
            }

            return true;
        },

        guardar: async function()
        {
            if(!this.validar_formulario())
            {
                return;
            }

            if(this.modo_edicion)
            {
                const index = this.evaluaciones.findIndex(e => e.ID_EVALUACION == this.obj_evaluacion.ID_EVALUACION);
                if(index !== -1)
                {
                    this.evaluaciones[index] = {
                        ...this.evaluaciones[index],
                        CRITERIO: this.obj_evaluacion.CRITERIO,
                        PUNTUACION: this.obj_evaluacion.PUNTUACION,
                        COMENTARIOS: this.obj_evaluacion.COMENTARIOS,
                        RECOMENDACIONES: this.obj_evaluacion.RECOMENDACIONES,
                        APROBADA: this.obj_evaluacion.APROBADA
                    };
                    toastr.success('Evaluación actualizada correctamente');
                }
            }
            else
            {
                const nueva_evaluacion = {
                    ID_EVALUACION: this.evaluaciones.length + 1,
                    ID_PROVEEDOR: this.obj_evaluacion.ID_PROVEEDOR,
                    FECHA_EVALUACION: new Date().toISOString().split('T')[0],
                    EVALUADOR: 'admin@labsin.com',
                    CRITERIO: this.obj_evaluacion.CRITERIO,
                    PUNTUACION: this.obj_evaluacion.PUNTUACION,
                    COMENTARIOS: this.obj_evaluacion.COMENTARIOS,
                    RECOMENDACIONES: this.obj_evaluacion.RECOMENDACIONES,
                    APROBADA: this.obj_evaluacion.APROBADA
                };
                this.evaluaciones.push(nueva_evaluacion);
                toastr.success('Evaluación creada correctamente');
            }

            appSubheader.total_de_resultados = this.evaluaciones.length;
            $('#vue-modal-insertar-editar').modal('hide');
        },

        eliminar_registro: function(id_evaluacion)
        {
            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    const index = this.evaluaciones.findIndex(e => e.ID_EVALUACION == id_evaluacion);
                    if(index !== -1)
                    {
                        this.evaluaciones.splice(index, 1);
                        appSubheader.total_de_resultados = this.evaluaciones.length;
                        toastr.success('Evaluación eliminada correctamente');
                    }
                }
            });
        }
    }
}); 