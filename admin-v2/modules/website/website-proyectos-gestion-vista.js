axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
const ENTIDAD = "private/website";
const icon_map = {
    texto: 'fa-file-alt',
    imagen: 'fa-image',
    video: 'fa-video',
    audio: 'fa-music',
    codigo: 'fa-code',
    tabla: 'fa-table',
    lista: 'fa-list-ul',
    enlace: 'fa-link',
    archivo: 'fa-file-download',
    default: 'fa-puzzle-piece'
};
const class_map = {
    texto: 'bg-primary',
    imagen: 'bg-success',
    video: 'bg-danger',
    audio: 'bg-warning',
    codigo: 'bg-dark',
    tabla: 'bg-info',
    lista: 'bg-secondary',
    enlace: 'bg-primary',
    archivo: 'bg-success',
    default: 'bg-primary'
};
const titulo_map = {
    texto: 'Sección de Texto',
    imagen: 'Sección de Imagen',
    video: 'Sección de Video',
    audio: 'Sección de Audio',
    codigo: 'Sección de Código',
    tabla: 'Sección de Tabla',
    lista: 'Sección de Lista',
    enlace: 'Sección de Enlace',
    archivo: 'Sección de Archivo',
    default: 'Sección'
};
const extensiones_video = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'wmv', 'flv', 'm4v'];
new Vue(
{
    el: '#vue-content',
    data:
    {
        modo_ordenar: false,
        proyectos: [],
        seccionesExpandidas: {},
        ordenTemporal: [],
        ordenGuardado: false,
        total_proyectos: 0,
    },

    mounted()
    {
        this.cargar_proyectos();
    },

    updated()
    {
        this.$nextTick(() => this.cargarMediaFiles());
    },

    methods:
    {
        /** Redirige al formulario de creación de proyecto */
        crear_proyecto()
        {
            window.location.href = `?view=website-proyectos-agregar-nuevo&menu=website-proyectos-agregar-nuevo`;
        },
        /** Carga todos los proyectos desde la API */
        async cargar_proyectos()
        {
            try
            {
                const response = await axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_all_proyectos/`);
                this.proyectos = response.data.response === "success" ? response.data.data : [];
                this.total_proyectos = this.proyectos.length;
                if(!this.proyectos.length) toastr.info("No se encontraron proyectos.");
            }
            catch (error)
            {
                console.error("Error al cargar proyectos:", error);
            }
        },

        toggle_secciones(proyecto_id)
        {
            this.$set(this.seccionesExpandidas, proyecto_id, !this.seccionesExpandidas[proyecto_id]);
        },

        getSeccionIcon(tipo)
        {
            return icon_map[tipo?.toLowerCase()] || icon_map.default;
        },

        getSeccionIconClass(tipo)
        {
            return class_map[tipo?.toLowerCase()] || class_map.default;
        },

        getSeccionTitulo(tipo)
        {
            return titulo_map[tipo?.toLowerCase()] || titulo_map.default;
        },

        formatearFecha(fecha)
        {
            if(!fecha) return 'N/A';
            return new Date(fecha).toLocaleDateString('es-ES',
            {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        },

        truncate_text(text, length)
        {
            if(!text) return '';
            return text.length > length ? text.substring(0, length) + '...' : text;
        },

        // ToDo: Ajustar esta etiqueta a colores de clever, o quitarlo
        render_etiquetas(etiquetas)
        {
            if(!etiquetas) return '';
            return etiquetas.split(',').map(e =>
            {
                const texto = (e || '').trim();
                const es_journal = texto.toLowerCase() === 'journal' || texto.toLowerCase() === 'diario';
                const clases_base = 'label label-inline font-weight-bold mr-1 mb-1';
                const clase_color = es_journal ? 'label-journal' : 'label-light-success';
                return `<span class="${clases_base} ${clase_color}">${texto}</span>`;
            }).join('');
        },

        // ToDo: Ajustar esta etiqueta a colores de clever, o quitarlo
        render_idiomas(idiomas)
        {
            if(!Array.isArray(idiomas)) return '';
            return idiomas.map(id => `<span class="badge badge-secondary mr-1 mb-1">${id}</span>`).join('');
        },

        ruta_a_imagen(imagen)
        {
            return imagen ? `${GLOBAL_PUBLIC_REPO}/proyectos/${imagen}` : 'assets/media/clever/no-image.png';
        },
        /** Carga imágenes o videos asociados a cada proyecto */
        cargarMediaFiles()
        {
            this.proyectos.forEach(proyecto =>
            {
                if(!proyecto.IMAGEN) return;
                const rutas = this.ruta_a_archivo(proyecto.IMAGEN);
                const ref_key = this.esVideo(proyecto.IMAGEN) ? `video-${proyecto.ID}` : `img-${proyecto.ID}`;
                const elemento = this.$refs[ref_key]?.[0];
                if(!elemento) return;
                this.esVideo(proyecto.IMAGEN) ?
                    this.verificarRutaVideo(rutas, elemento) :
                    this.verificarRutaArchivo(rutas, elemento);
            });
        },

        verificarRutaVideo(rutas, elemento)
        {
            const fallback = () =>
            {
                const img = document.createElement('img');
                img.src = rutas.porDefecto;
                img.style.cssText = elemento.style.cssText;
                elemento.parentNode.replaceChild(img, elemento);
            };
            const probar_ruta = (src, next) =>
            {
                const video = document.createElement('video');
                video.onloadeddata = () =>
                {
                    elemento.src = src;
                    elemento.style.display = 'block';
                };
                video.onerror = next;
                video.src = src;
            };
            probar_ruta(rutas.conProyectos, () => probar_ruta(rutas.sinProyectos, fallback));
        },

        verificarRutaArchivo(rutas, elemento)
        {
            const probar = (src, onSuccess, onError) =>
            {
                const img = new Image();
                img.onload = () => onSuccess(img);
                img.onerror = onError;
                img.src = src;
            };
            probar(rutas.conProyectos,
                () =>
                {
                    elemento.src = rutas.conProyectos;
                    elemento.style.display = 'block';
                },
                () =>
                {
                    probar(rutas.sinProyectos,
                        () =>
                        {
                            elemento.src = rutas.sinProyectos;
                            elemento.style.display = 'block';
                        },
                        () =>
                        {
                            elemento.src = rutas.porDefecto;
                            elemento.style.display = 'block';
                        }
                    );
                }
            );
        },

        esVideo(archivo)
        {
            return extensiones_video.includes(archivo.split('.').pop().toLowerCase());
        },

        ruta_a_archivo(archivo)
        {
            return {
                conProyectos: `${GLOBAL_PUBLIC_REPO}/proyectos/${archivo}`,
                sinProyectos: `${GLOBAL_PUBLIC_REPO}/${archivo}`,
                porDefecto: 'assets/media/clever/no-image.png'
            };
        },

        async eliminar_proyecto(proyecto_id)
        {
            const response = await axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/eliminar_proyecto/`, { ID_PROYECTO: proyecto_id });
            const success = response.data.response === "success";
            this.mostrarAlerta(
                success ? 'Proyecto eliminado' : 'Error',
                success ? 'El proyecto ha sido eliminado correctamente.' : 'Error al eliminar proyecto.',
                success ? 'success' : 'error'
            );
            if(success) this.cargar_proyectos();
        },

        editar_proyecto(id)
        {
            window.location.href = `?view=website-proyectos-agregar-nuevo&menu=website-proyectos-agregar-nuevo&id=${id}`;
        },

        agregar_seccion(id)
        {
            window.location.href = `?view=website-proyectos-secciones-agregar-nuevo&menu=website-proyectos-agregar-seccion&id=${id}`;
        },

        async eliminar_seccion(id)
        {
            const confirm = await Swal.fire(
            {
                title: '¿Estás seguro?',
                text: 'Esta acción eliminará la sección permanentemente.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });
            if(!confirm.isConfirmed) return;
            try
            {
                const response = await axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/eliminar_seccion/`, { ID_SECCION: id });
                const success = response.data.response === "success";
                this.mostrarAlerta(
                    success ? 'Sección eliminada' : 'Error',
                    success ? 'La sección ha sido eliminada correctamente.' : 'Error al eliminar la sección.',
                    success ? 'success' : 'error'
                );
                this.cargar_proyectos();
            }
            catch (err)
            {
                console.error('Error al eliminar sección:', err);
                this.mostrarAlerta('Error', 'Error de conexión al eliminar la sección.', 'error');
            }
        },

        render_estado_seccion(estado)
        {
            return estado === "1" ? true : false;
        },

        toggle_modo_ordenar()
        {
            if(!this.modo_ordenar)
            {
                this.modo_ordenar = true;
                this.elementos_anteriores = JSON.parse(JSON.stringify(this.proyectos));
                this.ordenGuardado = false;
                this.$nextTick(() => this.cargarMediaFiles());
            }
            else
            {
                this.actualizar_orden_proyectos();
            }
        },

        inicio_drag(evt)
        {
            // TODO: Implementar si se requiere
        },

        final_drag(evt)
        {
            this.ordenTemporal = this.proyectos.map((proyecto, index) => (
            {
                id: proyecto.ID,
                posicion: index + 1
            }));
            this.$nextTick(() => this.cargarMediaFiles());
        },

        async actualizar_orden_proyectos()
        {
            const orden_ids = this.proyectos.map(p => p.ID);
            const res = await axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/actualizar_orden_proyectos/`, { orden: orden_ids });
            const success = res.data.response === "success";
            this.modo_ordenar = !success;
            this.ordenGuardado = success;
            this.mostrarAlerta(
                success ? 'Orden guardado' : 'Error',
                success ? 'El orden de los proyectos ha sido guardado correctamente.' : 'Error al guardar el orden de los proyectos.',
                success ? 'success' : 'error'
            );
        },

        mostrarAlerta(titulo, texto, icono)
        {
            Swal.fire(
            {
                title: titulo,
                text: texto,
                icon: icono,
                confirmButtonText: 'Aceptar'
            });
        }
    },

    components:
    {
        draggable: vuedraggable
    }
});
