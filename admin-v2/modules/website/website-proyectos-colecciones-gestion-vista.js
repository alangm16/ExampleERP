axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
const ENTIDAD = "private/website";

var app_header = new Vue(
{
    el: '#vue-header',
    data:
    {
        idiomaActual: 'es',
        idiomasDisponibles: []
    },
    methods:
    {
        obtener_nombre_idioma(codigo)
        {
            const nombres = {
                'es': 'Español',
                'en': 'English',
                'fr': 'Français',
                'de': 'Deutsch',
                'it': 'Italiano',
                'pt': 'Português',
                'ca': 'Català',
                'eu': 'Euskera',
                'gl': 'Galego'
            };
            return nombres[codigo] || codigo.toUpperCase();
        },

        cambiar_idioma(idioma)
        {
            this.idiomaActual = idioma;
            app.cambiar_idioma(idioma);
            toastr.success(`Idioma cambiado a ${this.obtener_nombre_idioma(idioma)}`);
        },

        crear_coleccion()
        {
            app.crear_coleccion();
        },

        actualizar_idiomas(idiomas)
        {
            this.idiomasDisponibles = idiomas;
        }
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        colecciones: [],
        idiomaActual: 'es',
        idiomasDisponibles: []
    },

    mounted: function()
    {
        this.cargar_colecciones();
    },

    methods:
    {
        cargar_colecciones: function()
        {
            axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_all_colecciones/`)
                .then(response =>
                {
                    this.colecciones = response.data.response === "success" ? response.data.data : [];
                    if(this.colecciones.length > 0)
                    {
                        const todos_idiomas = new Set();
                        this.colecciones.forEach(col =>
                        {
                            col.IDIOMAS.forEach(idioma => todos_idiomas.add(idioma));
                        });
                        this.idiomasDisponibles = Array.from(todos_idiomas);
                        app_header.actualizar_idiomas(this.idiomasDisponibles);
                        app_header.idiomaActual = this.idiomaActual;
                    }
                    if(this.colecciones.length === 0)
                    {
                        toastr.info("No se encontraron colecciones.");
                    }
                })
                .catch(error =>
                {
                    console.error("Error al cargar colecciones:", error);
                    toastr.error("Error al cargar colecciones.");
                });
        },

        cambiar_estatus_coleccion: function(id_coleccion, nuevo_estatus)
        {
            const coleccion = this.colecciones.find(c => c.ID === id_coleccion);
            const nombre_coleccion = this.obtener_traduccion(coleccion, 'NOMBRE');
            const titulo = nuevo_estatus ? 'Activar Colección' : 'Desactivar Colección';
            const texto = nuevo_estatus ? `¿Está seguro que desea activar la colección "<strong>${nombre_coleccion}</strong>"?` : `¿Está seguro que desea desactivar la colección "<strong>${nombre_coleccion}</strong>"?`;
            const texto_confirmar = nuevo_estatus ? 'Sí, activar' : 'Sí, desactivar';
            const color_boton = nuevo_estatus ? '#28a745' : '#dc3545';
            const icono = nuevo_estatus ? 'question' : 'warning';
            Swal.fire(
            {
                title: titulo,
                html: texto,
                icon: icono,
                showCancelButton: true,
                confirmButtonColor: color_boton,
                cancelButtonColor: '#6c757d',
                confirmButtonText: texto_confirmar,
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true,
                customClass:
                {
                    popup: 'swal-wide',
                    confirmButton: 'btn btn-primary',
                    cancelButton: 'btn btn-danger'
                }
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.$set(coleccion, 'cambiandoEstado', true);
                    axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/cambiar_estatus_coleccion/`, { ID_COLECCION: id_coleccion, ACTIVO: nuevo_estatus ? 1 : 0 })
                        .then(response =>
                        {
                            this.$set(coleccion, 'cambiandoEstado', false);
                            if(response.data.response === "success")
                            {
                                const accion = nuevo_estatus ? 'activada' : 'desactivada';
                                const icono_exito = nuevo_estatus ? 'success' : 'info';
                                coleccion.ACTIVO = nuevo_estatus ? 1 : 0;
                                Swal.fire(
                                {
                                    title: '¡Completado!',
                                    text: `La colección "${nombre_coleccion}" ha sido ${accion} correctamente.`,
                                    icon: icono_exito,
                                    confirmButtonColor: '#007bff',
                                    timer: 3000,
                                    timerProgressBar: true
                                });
                            }
                            else
                            {
                                this.mostrar_error_cambio_estatus();
                                this.cargar_colecciones();
                            }
                        })
                        .catch(error =>
                        {
                            console.error("Error al cambiar estatus de la colección:", error);
                            this.$set(coleccion, 'cambiandoEstado', false);
                            this.mostrar_error_cambio_estatus();
                            this.cargar_colecciones();
                        });
                }
                else
                {
                    this.cargar_colecciones();
                }
            });
        },

        mostrar_error_cambio_estatus: function()
        {
            Swal.fire(
            {
                title: 'Error',
                text: 'No se pudo cambiar el estado de la colección. Por favor, inténtelo nuevamente.',
                icon: 'error',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Entendido'
            });
        },

        render_estado: function(estado)
        {
            const es_activo = estado == 1;
            const texto = es_activo ? 'Activo' : 'Inactivo';
            const color_texto = es_activo ? 'text-success' : 'text-danger';
            const color_bullet = es_activo ? 'bg-success' : 'bg-danger';
            return `
                        <span class="d-flex align-items-center">
                            <span class="bullet bullet-dot ${color_bullet} mr-2" style="width: 10px; height: 10px;"></span>
                            <span class="${color_texto} font-weight-bold">${texto}</span>
                        </span>
                    `;
        },

        ruta_a_imagen: function(imagen)
        {
            return imagen ? `${GLOBAL_PUBLIC_REPO}/proyectos/${imagen}` : 'assets/media/clever/no-image.png';
        },

        render_idiomas: function(idiomas)
        {
            if(!Array.isArray(idiomas) || idiomas.length === 0) return '';
            return idiomas
                .map(idioma =>
                {
                    const es_activo = idioma === this.idiomaActual ? 'badge-primary' : 'badge-secondary';
                    return `<span class="badge ${es_activo} mr-1 mb-1">${idioma}</span>`;
                })
                .join('');
        },

        truncar_texto: function(texto, maxLength = 100)
        {
            if(!texto) return '';
            return texto.length > maxLength ? texto.substring(0, maxLength) + '...' : texto;
        },

        agregar_proyecto: function()
        {
            window.location.href = `?view=website-proyectos-agregar-nuevo&menu=website-proyectos-agregar-nuevo`;
        },

        obtener_traduccion: function(coleccion, campo)
        {
            let traduccion = coleccion.TRADUCCIONES.find(t => t.ID_IDIOMA === this.idiomaActual);
            if(!traduccion)
            {
                traduccion = coleccion.TRADUCCIONES.find(t => t.ID_IDIOMA === 'es');
            }
            if(!traduccion && coleccion.TRADUCCIONES.length > 0)
            {
                traduccion = coleccion.TRADUCCIONES[0];
            }
            const resultado = traduccion ? traduccion[campo] : '';
            return resultado;
        },

        obtener_nombre_idioma: function(codigo)
        {
            const nombres = {
                'es': 'Español',
                'en': 'English',
                'fr': 'Français',
                'de': 'Deutsch',
                'it': 'Italiano',
                'pt': 'Português',
                'ca': 'Català',
                'eu': 'Euskera',
                'gl': 'Galego'
            };
            return nombres[codigo] || codigo.toUpperCase();
        },

        cambiar_idioma: function(idioma)
        {
            this.idiomaActual = idioma;
        },

        crear_coleccion: function()
        {
            window.location.href = `?view=website-proyectos-colecciones-agregar-nuevo&menu=website-proyectos-colecciones-agregar-nuevo`;
        },

        editar_coleccion: function(id_coleccion)
        {
            window.location.href = `?view=website-proyectos-colecciones-agregar-nuevo&menu=website-proyectos-colecciones-agregar-nuevo&id=${id_coleccion}`;
        },
    },
});
