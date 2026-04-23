axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
const ENTIDAD = "private/website";

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_proyecto: null,
        colecciones: '',
        etiquetas: null,
        button_quitar_imagen: false,
        form:
        {
            ID: '',
            ID_COLECCION: null,
            ETIQUETAS: '',
            IMAGEN: '',
            ENLACE: '',
            ARCHIVADO: 0,
            IDIOMAS: [],
            TRADUCCIONES: {}
        },
        ID_INSTANCIA: '',
        errores_de_imagenes: [],
        idiomas_disponibles: [],
        loadings:
        {
            proyecto: false,
            colecciones: false,
            idiomas: false,
            media: false
        },
        errores:
        {
            proyecto: false,
            colecciones: false,
            idiomas: false,
            media: false
        },
        mostrar_validacion_idiomas: false,
        colores_idiomas:
        {
            'es': 'primary',
            'en': 'info',
            'fr': 'success',
            'de': 'warning',
            'it': 'danger',
            'pt': 'dark',
            'ru': 'secondary',
            'zh': 'primary',
            'ja': 'info',
            'ko': 'success'
        },
        banderas_idiomas:
        {
            'es': '🇪🇸',
            'en': '🇺🇸',
            'fr': '🇫🇷',
            'de': '🇩🇪',
            'it': '🇮🇹',
            'pt': '🇵🇹',
            'ru': '🇷🇺',
            'zh': '🇨🇳',
            'ja': '🇯🇵',
            'ko': '🇰🇷'
        },
        formulario_textos:
        {
            titulo_principal: 'Nuevo Proyecto',
            texto_boton_guardar: 'Guardar Proyecto',
        },
        tipos_video_permitidos: ['video/mp4', 'video/avi', 'video/mov', 'video/quicktime', 'video/x-msvideo', 'video/webm'],
        tipos_imagen_permitidos: ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
        max_size_imagen: 500 * 1024 * 1024, // 500 MB
        max_size_video: 500 * 1024 * 1024, // 500 MB
        archivo_temporal: null,
        tipo_archivo_actual: null,
        info_archivo: null,
        preview_url: null,
        video_playing: false,
    },
    computed:
    {
        es_video_actual()
        {
            return this.tipo_archivo_actual === 'video' || this.es_archivo_video(this.form.IMAGEN);
        },

        mostrar_video()
        {
            return this.es_video_actual && (this.form.IMAGEN || this.archivo_temporal);
        }
    },

    mounted: async function()
    {
        const id_proyecto = this.obtener_id_proyecto();
        if(id_proyecto)
        {
            this.obtener_proyecto_by_id(id_proyecto);
        }
        this.obtener_colecciones();
        this.obtener_idiomas();
        this.asegurar_estructura_traducciones();
        this.inicializar_imagen_input('imagen');
        this.$nextTick(() =>
        {
            var tag_control = document.querySelector('#etiquetas');
            if(tag_control)
            {
                this.etiquetas = new Tagify(tag_control,
                {
                    value: this.form.ETIQUETAS ? this.form.ETIQUETAS.split(',').map(tag => (
                    {
                        value: tag.trim()
                    })) : [],
                })
                this.etiquetas.on('change', (e) =>
                {
                    try
                    {
                        const tags = e.detail.value;
                        this.form.ETIQUETAS = tags.map(tag => tag.value).join(',');
                    }
                    catch (error)
                    {
                        this.form.ETIQUETAS = '';
                    }
                });
            }
        });
    },

    methods:
    {
        agregar_etiqueta_sugerida: function(valor)
        {
            if(!this.etiquetas)
            {
                return;
            }
            const ya_existe = (this.etiquetas.value || []).some(t => (t.value || '').toLowerCase() === valor.toLowerCase());
            if(!ya_existe)
            {
                this.etiquetas.addTags([valor]);
            }
        },
        // ====== [ FETCHERS ] ======
        obtener_proyecto_by_id: function(id)
        {
            this.loadings.proyecto = true;
            this.errores.proyecto = false;
            axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_proyecto_by_id/?ID_PROYECTO=${id}/`)
                .then(response =>
                {
                    this.form = response.data.data;
                    this.loadings.proyecto = false;
                    if(this.form.IMAGEN)
                    {
                        this.precargar_imagen_existente(this.form.IMAGEN);
                    }
                    if(this.form.ETIQUETAS)
                    {
                        this.form.ETIQUETAS.split(',').forEach(etiqueta =>
                        {
                            this.etiquetas.addTags([etiqueta.trim()]);
                        });
                    }
                    this.formulario_textos = {
                        titulo_principal: `Editar Proyecto: ${this.form.TRADUCCIONES['es'] ? this.form.TRADUCCIONES['es'].TITULO : 'Sin título'}`,
                        texto_boton_guardar: 'Actualizar Proyecto',
                    }
                })
                .catch(error =>
                {
                    this.loadings.proyecto = false;
                    this.errores.proyecto = true;
                    toastr.error("Error al obtener el proyecto.");
                    console.error(error);
                });
        },

        obtener_colecciones: function()
        {
            this.loadings.colecciones = true;
            this.errores.colecciones = false;
            axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_all_colecciones/`)
                .then(response =>
                {
                    this.colecciones = response.data.data;
                    this.loadings.colecciones = false;
                })
                .catch(error =>
                {
                    this.loadings.colecciones = false;
                    this.errores.colecciones = true;
                    toastr.error("Error al obtener las colecciones.");
                    console.error(error);
                });
        },

        obtener_idiomas: function()
        {
            this.loadings.idiomas = true;
            this.errores.idiomas = false;
            this.mostrar_validacion_idiomas = false;
            axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_all_idiomas/`)
                .then(response =>
                {
                    this.idiomas_disponibles = response.data.data;
                    this.loadings.idiomas = false;
                })
                .catch(error =>
                {
                    this.loadings.idiomas = false;
                    this.errores.idiomas = true;
                    toastr.error("Error al obtener los idiomas.");
                    console.error(error);
                });
        },
        // ====== [ HANDLERS ] ======
        obtener_id_proyecto: function()
        {
            const url_params = new URLSearchParams(window.location.search);
            return url_params.get('id');
        },
        // ===== [ IMAGENES ] ======
        /**
         * Inicializa el input de imagen con KTImagenInput
         * @param {*} nombreInput
         */
        inicializar_imagen_input: function(nombreInput)
        {
            let imagen = new KTImageInput(nombreInput);
            imagen.on('change', function()
            {
                $(`[name="${nombreInput}"]`).css(
                {
                    'background-image': '',
                    'background-position': 'center'
                });
            });
        },
        /**
         * Sube una imagen al servidor y devuelve el nombre del archivo.
         * @param {*} imagen_
         * @returns {Promise<string|null>} Nombre del archivo subido o null en caso de error.
         */
        subir_imagen: async function(imagen_)
        {
            let form_data = new FormData();
            if(document.querySelector(`[name="${imagen_}"]`).files.length === 0)
            {
                return;
            }
            // Conversión tipo imagenes a webp
            let imagen = document.querySelector(`[name="${imagen_}"]`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let new_name = arrname.join('.');
            imagen[0].name == new_name;
            var new_file = new File([imagen[0]], new_name,
            {
                type: "image/webp",
                lastModified: imagen[0].lastModified
            });
            if(imagen.length > 0)
            {
                form_data.append('myFile', new_file);
            }
            return axios.post(`${GLOBAL_APISERVER}/public/repository/upload_proyecto/`, form_data, { headers: { 'Content-Type': 'multipart/form-data' } }).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        return response.data.data.filename
                    }
                    else
                    {
                        return response.data.data;
                    }
                })
                .catch(function(error)
                {
                    console.error("Error al subir la imagen:", error);
                    toastr.error("Error al subir la imagen.");
                    return null;
                });
        },
        /**
         * Sube y asigna una imagen a un campo del formulario.
         * @param {*} campo
         * @param {*} inputName
         * @return {Promise<void>}
         */
        subir_y_asignar_imagen: async function(campo, inputName)
        {
            const resultado = await this.subir_imagen(inputName);
            if(typeof resultado === 'object')
            {
                this.errores_de_imagenes.push(`${campo}: ${resultado.message}`);
            }
            this.form[campo] = resultado;
        },

        handle_image_upload: function(event)
        {
            const file = event.target.files[0];
            if(file)
            {
                const reader = new FileReader();
                reader.onload = (e) =>
                {
                    const wrapper = document.querySelector('#image-wrapper-principal');
                    if(wrapper)
                    {
                        wrapper.style.backgroundImage = `url(${e.target.result})`;
                        this.button_quitar_imagen = true;
                    }
                };
                reader.readAsDataURL(file);
            }
        },
        /**
         * Maneja la subida de archivos multimedia (imagen o video)
         * @param {Event} event
         */
        handle_media_upload(event)
        {
            const file = event.target.files[0];
            if(!file) return;
            // Determinar si es imagen o video
            const es_imagen = this.tipos_imagen_permitidos.includes(file.type);
            const es_video = this.tipos_video_permitidos.includes(file.type);
            if(!es_imagen && !es_video)
            {
                toastr.error('Formato no soportado. Use: PNG, JPG, JPEG, WEBP, MP4, AVI, MOV, WEBM');
                event.target.value = '';
                return;
            }
            // Validar tamaño según el tipo
            const max_size = es_video ? this.max_size_video : this.max_size_imagen;
            if(file.size > max_size)
            {
                const max_mb = max_size / (1024 * 1024);
                toastr.error(`El archivo es demasiado grande. Tamaño máximo: ${max_mb}MB`);
                event.target.value = '';
                return;
            }
            // Guardar información del archivo
            this.archivo_temporal = file;
            this.tipo_archivo_actual = es_video ? 'video' : 'imagen';
            // Mostrar preview
            if(es_imagen)
            {
                this.mostrar_preview_imagen(file);
            }
            else if(es_video)
            {
                this.mostrar_preview_video(file);
            }
            this.button_quitar_imagen = true;
            toastr.info(`${es_video ? 'Video' : 'Imagen'} seleccionado. Recuerda guardar el proyecto para subirlo.`);
        },
        /**
         * Muestra preview de imagen
         * @param {File} file
         */
        mostrar_preview_imagen(file)
        {
            const reader = new FileReader();
            reader.onload = (e) =>
            {
                const wrapper = document.querySelector('#media-wrapper-principal');
                if(wrapper)
                {
                    wrapper.style.backgroundImage = `url(${e.target.result})`;
                    wrapper.style.backgroundSize = 'cover';
                    wrapper.style.backgroundPosition = 'center';
                    // Ocultar video si existe
                    const video = wrapper.querySelector('video');
                    if(video)
                    {
                        video.style.display = 'none';
                    }
                }
            };
            reader.readAsDataURL(file);
        },
        /**
         * Muestra preview de video
         * @param {File} file
         */
        mostrar_preview_video(file)
        {
            const wrapper = document.querySelector('#media-wrapper-principal');
            if(wrapper)
            {
                wrapper.style.backgroundImage = '';
                let video = wrapper.querySelector('video');
                if(!video)
                {
                    video = document.createElement('video');
                    video.className = 'media-video-preview';
                    video.controls = true;
                    video.style.cssText = 'width: 100%; height: 100%; object-fit: cover;';
                    wrapper.appendChild(video);
                }
                const object_url = URL.createObjectURL(file);
                video.src = object_url;
                video.style.display = 'block';
                if(video.previousObjectURL)
                {
                    URL.revokeObjectURL(video.previousObjectURL);
                }
                video.previousObjectURL = object_url;
            }
        },

        obtener_style_wrapper()
        {
            if(this.archivo_temporal && this.tipo_archivo_actual === 'imagen')
            {
                return {
                    backgroundImage: `url(${this.preview_url})`
                };
            }
            else if(this.form.IMAGEN && !this.es_video_actual)
            {
                return {
                    backgroundImage: `url(${this.ruta_a_imagen(this.form.IMAGEN)})`
                };
            }
            return {};
        },

        obtener_src_video()
        {
            if(this.archivo_temporal && this.tipo_archivo_actual === 'video')
            {
                return this.preview_url;
            }
            else if(this.form.IMAGEN && this.es_video_actual)
            {
                return this.ruta_a_archivo(this.form.IMAGEN);
            }
            return '';
        },

        cambiar_archivo()
        {
            // Crear un input temporal para seleccionar archivo
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.png, .jpg, .jpeg, .webp, .mp4, .avi, .mov, .webm';
            input.onchange = (e) =>
            {
                if(e.target.files[0])
                {
                    this.procesar_archivo(e.target.files[0]);
                }
            };
            input.click();
        },

        reproducir_video()
        {
            if(this.$refs.videoPreview)
            {
                this.$refs.videoPreview.play();
                this.video_playing = true;
            }
        },

        onDragOver(e)
        {
            e.dataTransfer.dropEffect = 'copy';
            e.currentTarget.classList.add('drag-over');
        },

        onDragLeave(e)
        {
            e.currentTarget.classList.remove('drag-over');
        },

        onDrop(e)
        {
            e.currentTarget.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if(files.length > 0)
            {
                this.procesar_archivo(files[0]);
            }
        },

        onVideoLoaded()
        {
            // Agregar event listeners para controlar el estado de reproducción
            if(this.$refs.videoPreview)
            {
                this.$refs.videoPreview.addEventListener('play', () =>
                {
                    this.video_playing = true;
                });
                this.$refs.videoPreview.addEventListener('pause', () =>
                {
                    this.video_playing = false;
                });
                this.$refs.videoPreview.addEventListener('ended', () =>
                {
                    this.video_playing = false;
                });
            }
        },

        handle_media_upload(event)
        {
            const file = event.target.files[0];
            if(file)
            {
                this.procesar_archivo(file);
            }
        },

        procesar_archivo(file)
        {
            // Limpiar estados anteriores
            this.errores.media = false;
            this.info_archivo = null;
            this.limpiar_preview_anterior();
            // Determinar tipo
            const es_imagen = this.tipos_imagen_permitidos.includes(file.type);
            const es_video = this.tipos_video_permitidos.includes(file.type);
            if(!es_imagen && !es_video)
            {
                this.errores.media = true;
                toastr.error('Formato no soportado. Use: PNG, JPG, JPEG, WEBP, MP4, AVI, MOV, WEBM');
                return;
            }
            // Validar tamaño
            const max_size = es_video ? this.max_size_video : this.max_size_imagen;
            if(file.size > max_size)
            {
                this.errores.media = true;
                const max_mb = max_size / (1024 * 1024);
                toastr.error(`El archivo es demasiado grande. Tamaño máximo: ${max_mb}MB`);
                return;
            }
            // Guardar información del archivo
            this.archivo_temporal = file;
            this.tipo_archivo_actual = es_video ? 'video' : 'imagen';
            this.info_archivo = {
                nombre: file.name,
                tamano: this.formatear_tamano(file.size)
            };
            // Crear preview URL
            this.preview_url = URL.createObjectURL(file);
            toastr.success(`${es_video ? 'Video' : 'Imagen'} seleccionado correctamente.`);
        },

        limpiar_preview_anterior()
        {
            if(this.preview_url)
            {
                URL.revokeObjectURL(this.preview_url);
                this.preview_url = null;
            }
        },

        formatear_tamano(bytes)
        {
            if(bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },

        remove_media()
        {
            // Limpiar input
            if(this.$refs.mediaInput)
            {
                this.$refs.mediaInput.value = '';
            }
            // Limpiar preview URL
            this.limpiar_preview_anterior();
            // Resetear variables
            this.form.IMAGEN = '';
            this.archivo_temporal = null;
            this.tipo_archivo_actual = null;
            this.info_archivo = null;
            this.errores.media = false;
            toastr.info('Archivo removido correctamente');
        },
        /**
         * Sube archivo multimedia (imagen o video)
         * @param {string} campo
         * @param {string} inputName
         */
        async subir_archivo_multimedia(campo, inputName)
        {
            if(!this.archivo_temporal)
            {
                return;
            }
            try
            {
                const form_data = new FormData();
                if(this.tipo_archivo_actual === 'imagen')
                {
                    // Convertir imagen a WebP como en el código original
                    let arrname = this.archivo_temporal.name.split('.');
                    arrname[arrname.length - 1] = "webp";
                    let new_name = arrname.join('.');
                    var new_file = new File([this.archivo_temporal], new_name,
                    {
                        type: "image/webp",
                        lastModified: this.archivo_temporal.lastModified
                    });
                    form_data.append('myFile', new_file);
                    const response = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload_proyecto/`, form_data, { headers: { 'Content-Type': 'multipart/form-data' } });
                    if(response.data && (response.data.response === "success" || response.data.response === "ok"))
                    {
                        const filename = (response.data.data && response.data.data.filename) ? response.data.data.filename : response.data.filename;
                        this.form[campo] = filename;
                        return filename;
                    }
                    throw new Error(response.data && response.data.message ? response.data.message : 'Error al subir la imagen');
                }
                else if(this.tipo_archivo_actual === 'video')
                {
                    // Subir video usando el endpoint de proyectos
                    form_data.append('myFile', this.archivo_temporal);
                    const response = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload_proyecto/`, form_data, { headers: { 'Content-Type': 'multipart/form-data' } });
                    if(response.data && (response.data.response === "success" || response.data.response === "ok"))
                    {
                        const filename = (response.data.data && response.data.data.filename) ? response.data.data.filename : response.data.filename;
                        this.form[campo] = filename;
                        return filename;
                    }
                    throw new Error(response.data && response.data.message ? response.data.message : 'Error al subir el video');
                }
            }
            catch (error)
            {
                console.error("Error al subir el archivo:", error);
                this.errores_de_imagenes.push(`${campo}: ${error.message}`);
                return null;
            }
        },
        /**
         * Determina si un archivo es video por su extensión
         * @param {string} filename
         */
        es_archivo_video(filename)
        {
            if(!filename) return false;
            const extension = filename.toLowerCase().split('.').pop();
            return ['mp4', 'avi', 'mov', 'webm'].includes(extension);
        },
        /**
         * Obtiene el tipo MIME de video según la extensión
         * @param {string} filename
         */
        obtener_tipo_video(filename)
        {
            if(!filename) return 'video/mp4';
            const extension = filename.toLowerCase().split('.').pop();
            const tipos = {
                'mp4': 'video/mp4',
                'avi': 'video/avi',
                'mov': 'video/quicktime',
                'webm': 'video/webm'
            };
            return tipos[extension] || 'video/mp4';
        },
        /**
         * Obtiene la ruta del archivo (imagen o video)
         * @param {string} archivo
         */
        ruta_a_archivo(archivo)
        {
            if(!archivo) return 'assets/media/clever/no-image.png';
            if(this.es_archivo_video(archivo))
            {
                return `${GLOBAL_PUBLIC_REPO}/proyectos/${archivo}`;
            }
            else
            {
                return `${GLOBAL_PUBLIC_REPO}/${archivo}`;
            }
        },
        /**
         * Precarga archivo existente (imagen o video)
         * @param {string} nombre_archivo
         */
        precargar_archivo_existente(nombre_archivo)
        {
            if(!nombre_archivo) return;
            if(this.es_archivo_video(nombre_archivo))
            {
                this.tipo_archivo_actual = 'video';
                this.info_archivo = {
                    nombre: nombre_archivo,
                    tamano: '--- MB' // No podemos conocer el tamaño de archivos existentes
                };
            }
            else
            {
                this.tipo_archivo_actual = 'imagen';
                this.info_archivo = {
                    nombre: nombre_archivo,
                    tamano: '--- MB'
                };
            }
        },

        remove_image: function()
        {
            const input = document.querySelector('[name="imagen"]');
            const wrapper = document.querySelector('#image-wrapper-principal');
            if(input)
            {
                input.value = '';
            }
            if(wrapper)
            {
                wrapper.style.backgroundImage = '';
            }
            this.form.IMAGEN = '';
            this.button_quitar_imagen = false;
        },

        ruta_a_imagen: function(imagen)
        {
            return imagen ? `${GLOBAL_PUBLIC_REPO}/${imagen}` : 'assets/media/clever/no-image.png';
        },
        /**
         * Precarga una imagen existente en el componente de imagen
         * @param {string} nombre_archivo - Nombre del archivo de imagen
         */
        precargar_imagen_existente: function(nombre_archivo)
        {
            if(!nombre_archivo) return;
            const ruta_completa = this.ruta_a_imagen(nombre_archivo);
            const wrapper = document.querySelector('#image-wrapper-principal');
            if(wrapper)
            {
                wrapper.style.backgroundImage = `url(${ruta_completa})`;
                wrapper.style.backgroundSize = 'cover';
                wrapper.style.backgroundPosition = 'center';
                this.button_quitar_imagen = true;
            }
        },
        // ===== [ IDIOMAS ] ======
        /**
         * Crea el objeto de traducción vacío para un idioma.
         * @returns {Object}
         */
        crear_traduccion_vacia: function()
        {
            return {
                AUTOR: '',
                TITULO: '',
                RESUMEN: '',
                DESCRIPCION: '',
                PERMALINK: '',
            }
        },
        /**
         * Obtiene el color asociado a un idioma.
         * @param {string} id - ID del idioma.
         * @return {string} Color asociado al idioma.
         */
        obtener_color_idioma: function(id)
        {
            return this.colores_idiomas[id] || 'primary';
        },
        /**
         * Obtiene la bandera asociada a un idioma.
         * @param {string} id - ID del idioma.
         * @return {string} Bandera asociada al idioma.
         */
        obtener_bandera_idioma: function(id)
        {
            return this.banderas_idiomas[id] || '🌍';
        },
        /**
         * Obtiene el nombre asociado a un idioma.
         * @param {string} id - ID del idioma.
         * @return {string} Nombre asociado al idioma.
         */
        obtener_nombre_idioma: function(id)
        {
            const idioma = this.idiomas_disponibles.find(i => i.ID === id);
            return idioma ? idioma.NOMBRE : '';
        },
        /**
         * Alterna la selección de un idioma.
         * @param {string} idiomaId - ID del idioma a alternar.
         */
        toggle_idioma: function(idiomaId)
        {
            if(!Array.isArray(this.form.IDIOMAS))
            {
                this.$set(this.form, 'IDIOMAS', []);
            }
            if(!this.form.TRADUCCIONES || typeof this.form.TRADUCCIONES !== 'object')
            {
                this.$set(this.form, 'TRADUCCIONES',
                {});
            }
            const index = this.form.IDIOMAS.indexOf(idiomaId);
            if(index > -1)
            {
                this.form.IDIOMAS.splice(index, 1);
                this.$delete(this.form.TRADUCCIONES, idiomaId);
            }
            else
            {
                this.form.IDIOMAS.push(idiomaId);
                if(!this.form.TRADUCCIONES[idiomaId])
                {
                    this.$set(this.form.TRADUCCIONES, idiomaId, this.crear_traduccion_vacia());
                }
            }
            if(this.form.IDIOMAS.length > 0)
            {
                this.mostrar_validacion_idiomas = false;
            }
            this.$nextTick(() =>
            {
                this.inicializar_tabs();
            });
        },
        /**
         * Selecciona todos los idiomas disponibles.
         * @returns {void}
         * @throws {Error} Si no hay idiomas disponibles.
         */
        seleccionar_todos_idiomas: function()
        {
            if(!this.idiomas_disponibles.length) return;
            this.form.IDIOMAS = this.idiomas_disponibles.map(idioma => idioma.ID);
            this.$set(this.form, 'TRADUCCIONES',
            {});
            this.form.IDIOMAS.forEach(idiomaId =>
            {
                this.$set(this.form.TRADUCCIONES, idiomaId, this.crear_traduccion_vacia());
            });
            this.mostrar_validacion_idiomas = false;
            toastr.success(`Se seleccionaron ${this.form.IDIOMAS.length} idiomas.`);
            this.$nextTick(() =>
            {
                this.inicializar_tabs();
            })
        },
        /**
         * Limpia la selección de idiomas.
         * @returns {void}
         */
        limpiar_seleccion_idiomas: function()
        {
            this.form.IDIOMAS = [];
            this.form.TRADUCCIONES = {};
            toastr.info("Selección de idiomas limpiada.");
        },
        // Al quitar un idioma específico desde UI, reflejar de inmediato en estructura local
        quitar_idioma: function(idiomaId)
        {
            const idx = this.form.IDIOMAS.indexOf(idiomaId);
            if(idx > -1)
            {
                this.form.IDIOMAS.splice(idx, 1);
                if(this.form.TRADUCCIONES && this.form.TRADUCCIONES[idiomaId])
                {
                    this.$delete(this.form.TRADUCCIONES, idiomaId);
                }
                toastr.info(`Idioma ${this.obtener_nombre_idioma(idiomaId)} removido`);
            }
        },
        /**
         * Inicializa los tabs de idiomas.
         * @returns {void}
         */
        inicializar_tabs: function()
        {
            $('.nav-tabs a').off('click.custom');
            $('.nav-tabs a').on('click.custom', function(e)
            {
                e.preventDefault();
                $(this).tab('show');
            });
            if(this.form.IDIOMAS && this.form.IDIOMAS.length > 0)
            {
                setTimeout(() =>
                {
                    $('.nav-tabs a:first').tab('show');
                }, 100);
            }
        },
        /**
         * Asegura que la estructura de traducciones esté correcta.
         * @returns {void}
         */
        asegurar_estructura_traducciones: function()
        {
            if(!this.form.TRADUCCIONES || typeof this.form.TRADUCCIONES !== 'object')
            {
                this.$set(this.form, 'TRADUCCIONES',
                {});
            }
            if(this.form.IDIOMAS && Array.isArray(this.form.IDIOMAS))
            {
                const empty_translation = this.crear_traduccion_vacia();
                this.form.IDIOMAS.forEach(idiomaId =>
                {
                    if(!this.form.TRADUCCIONES[idiomaId])
                    {
                        this.$set(this.form.TRADUCCIONES, idiomaId,
                        {
                            ...empty_translation
                        });
                    }
                    else
                    {
                        const current_translation = this.form.TRADUCCIONES[idiomaId];
                        for(const key in empty_translation)
                        {
                            if(!current_translation.hasOwnProperty(key))
                            {
                                this.$set(current_translation, key, empty_translation[key]);
                            }
                        }
                    }
                });
                for(const key in this.form.TRADUCCIONES)
                {
                    if(!this.form.IDIOMAS.includes(key))
                    {
                        this.$delete(this.form.TRADUCCIONES, key);
                    }
                }
            }
            else
            {
                this.$set(this.form, 'IDIOMAS', []);
            }
        },
        /**
         * Valida y actualiza el enlace del proyecto, asegurando que sea HTTPS
         * @param {Event} event - Evento del input
         * @return {void}
         */
        validar_y_actualizar_enlace_proyecto(event)
        {
            const valor = event.target.value.trim();
            
            // Si está vacío, permitir (es opcional)
            if(valor === '')
            {
                this.form.ENLACE = '';
                return;
            }
            
            // Validar que comience con https://
            if(!valor.toLowerCase().startsWith('https://'))
            {
                toastr.error('El enlace debe comenzar con https://');
                // No limpiar el campo, solo mostrar el error
                return;
            }
            
            // Validar que sea una URL válida
            try
            {
                new URL(valor);
                this.form.ENLACE = valor;
                toastr.success('Enlace válido');
            }
            catch(error)
            {
                toastr.error('El enlace no es una URL válida');
                // No limpiar el campo, solo mostrar el error
            }
        },
        // ===== [ FORMULARIO ] ======
        /**
         * Crea el permalink del proyecto basado en el título del proyecto.
         * @returns {void}
         * @throws {Error} Si el título del proyecto no está definido.
         */
        generar_permalink: function(texto, idioma)
        {
            if(!texto) return '';
            const permalink_base = texto
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .replace(/[`~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');

            return `${permalink_base}-${idioma}`
        },

        crear_permalink_manual: function(idioma)
        {
            if(this.form.TRADUCCIONES[idioma] && this.form.TRADUCCIONES[idioma].TITULO)
            {
                const nuevo_permalink = this.generar_permalink(this.form.TRADUCCIONES[idioma].TITULO, idioma);
                this.$set(this.form.TRADUCCIONES[idioma], 'PERMALINK', nuevo_permalink);
            }
        },
        /**
         * Valida el formulario antes de enviarlo. Valida que al menos un idioma esté seleccionado y que todos los campos requeridos estén completos.
         * @returns {boolean} true si el formulario es válido, false en caso contrario.
         */
        validar_formulario: function()
        {
            let es_valido = true;
            this.mostrar_validacion_idiomas = true;
            // Valida que al menos hayan incluido 1 idioma
            if(!this.form.IDIOMAS || this.form.IDIOMAS.length === 0)
            {
                toastr.error("Debe seleccionar al menos un idioma.");
                return false;
            }
            if(this.etiquetas)
            {
                try
                {
                    const raw_tags = this.etiquetas.value;
                    if(Array.isArray(raw_tags))
                    {
                        this.form.ETIQUETAS = raw_tags.map(tag => tag.value).join(',');
                    }
                }
                catch (error)
                {
                    console.error("Error al procesar las etiquetas:", error);
                    this.form.ETIQUETAS = '';
                }
            }
            else
            {
                const input_element = document.querySelector('#etiquetas').value;
                if(input_element)
                {
                    this.form.ETIQUETAS = input_element.split(',').map(tag => tag.trim()).join(', ');
                }
                else
                {
                    this.form.ETIQUETAS = '';
                }
            }
            for(let idioma of this.form.IDIOMAS)
            {
                const traduccion = this.form.TRADUCCIONES[idioma];
                if(!traduccion || !traduccion.AUTOR || !traduccion.TITULO)
                {
                    toastr.error(`Complete todos los campos requeridos para el idioma: ${this.obtener_nombre_idioma(idioma)}`);
                    es_valido = false;
                    break;
                }
            }
            return es_valido;
        },
        /**
         * Resetear el formulario a sus valores iniciales.
         * @returns {void}
         */
        resetear_formulario: function()
        {
            this.form = {
                ID: '',
                ID_COLECCION: null,
                ETIQUETAS: '',
                IMAGEN: '',
                ENLACE: '',
                ARCHIVADO: 0,
                IDIOMAS: [],
                TRADUCCIONES: {}
            };
            this.etiquetas.value = [];
            this.errores_de_imagenes = [];
            this.mostrar_validacion_idiomas = false;
            this.button_quitar_imagen = false;
        },

        resetear_inputs_imagen: function()
        {
            const input = document.querySelector('[name="imagen"]');
            if(input)
            {
                input.value = '';
                const preview = document.querySelector('.imagen-preview');
                if(preview)
                {
                    preview.style.backgroundImage = '';
                    preview.style.backgroundPosition = 'center';
                }
            }
        },
        /**
         * Guarda el proyecto.
         * @returns {Promise<void>}
         */
        /**
         * Guarda o actualiza el proyecto.
         * @returns {Promise<void>}
         */
        guardar_proyecto: async function()
        {
            if(!this.validar_formulario())
            {
                return;
            }
            const contenedor = document.getElementById('vue-content');
            this.loadings.proyecto = true;
            if(contenedor)
            {
                bloquear_elemento(contenedor, null, null, null, 'Guardando proyecto...');
            }
            // Subir imagen si existe
            await this.subir_archivo_multimedia('IMAGEN', 'media');
            if(this.errores_de_imagenes.length > 0)
            {
                await Swal.fire(
                {
                    title: 'Error al subir las imágenes',
                    html: `<p>${this.errores_de_imagenes.join('<br>')}</p>`,
                    icon: 'error',
                    confirmButtonText: 'Ok'
                });
                this.errores_de_imagenes = [];
                this.loadings.proyecto = false;
                if(contenedor)
                {
                    desbloquear_elemento(contenedor);
                }
                return;
            }
            const id_proyecto = this.obtener_id_proyecto();
            let payload, api_url, successMessage, errorMessage, apiMethod;
            if(id_proyecto)
            {
                payload = {
                    ID_PROYECTO: parseInt(id_proyecto),
                    ID_COLECCION: this.form.ID_COLECCION,
                    ETIQUETAS: this.form.ETIQUETAS,
                    IMAGEN: this.form.IMAGEN,
                    NOMBRE_IMAGEN: this.archivo_temporal ? this.archivo_temporal.name : (this.form.NOMBRE_IMAGEN || ''),
                    ENLACE: this.form.ENLACE || '',
                    ARCHIVADO: this.form.ARCHIVADO,
                    IDIOMAS: this.form.IDIOMAS,
                    TRADUCCIONES: this.form.TRADUCCIONES
                };
                api_url = `${GLOBAL_APISERVER}/${ENTIDAD}/actualizar_proyecto/`;
                successMessage = 'El proyecto se ha actualizado exitosamente.';
                errorMessage = 'No se pudo actualizar el proyecto.';
                apiMethod = axios.put;
            }
            else
            {
                payload = {
                    ID_COLECCION: this.form.ID_COLECCION || null,
                    ETIQUETAS: this.form.ETIQUETAS || '',
                    IMAGEN: this.form.IMAGEN || '',
                    NOMBRE_IMAGEN: this.archivo_temporal ? this.archivo_temporal.name : '',
                    ENLACE: this.form.ENLACE || '',
                    ARCHIVADO: this.form.ARCHIVADO || 0,
                    ACTIVO: 1,
                    IDIOMAS: this.form.IDIOMAS,
                    TRADUCCIONES: this.form.TRADUCCIONES
                };
                api_url = `${GLOBAL_APISERVER}/${ENTIDAD}/crear_proyecto/`;
                successMessage = 'El proyecto se ha creado exitosamente.';
                errorMessage = 'No se pudo crear el proyecto.';
                apiMethod = axios.post;
            }
            if(!id_proyecto && !payload.IMAGEN)
            {
                await Swal.fire(
                {
                    title: 'Imagen requerida',
                    text: 'Debe seleccionar una imagen para crear el proyecto.',
                    icon: 'warning',
                    confirmButtonText: 'Ok'
                });
                this.loadings.proyecto = false;
                if(contenedor)
                {
                    desbloquear_elemento(contenedor);
                }
                return;
            }
            try
            {
                const response = await apiMethod(api_url, payload);
                if(response.data.response === "success")
                {
                    await Swal.fire(
                    {
                        title: id_proyecto ? 'Proyecto actualizado' : 'Proyecto creado',
                        text: successMessage,
                        icon: 'success',
                        confirmButtonText: 'Ok'
                    });
                    if(!id_proyecto)
                    {
                        this.resetear_formulario();
                        this.resetear_inputs_imagen();
                    }
                    window.location.href = `?view=website-proyectos-gestion-vista&menu=website-proyectos-gestion-vista`;
                }
                else
                {
                    await Swal.fire(
                    {
                        title: id_proyecto ? 'Error al actualizar el proyecto' : 'Error al crear el proyecto',
                        text: response.data.message || errorMessage,
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                }
            }
            catch (error)
            {
                console.error(id_proyecto ? "Error al actualizar el proyecto:" : "Error al crear el proyecto:", error);
                await Swal.fire(
                {
                    title: id_proyecto ? 'Error al actualizar el proyecto' : 'Error al crear el proyecto',
                    text: 'Ocurrió un error al procesar la solicitud. Por favor, intente nuevamente.',
                    icon: 'error',
                    confirmButtonText: 'Ok'
                });
            }
            finally
            {
                this.loadings.proyecto = false;
                if(contenedor)
                {
                    desbloquear_elemento(contenedor);
                }
            }
        },
    },

    watch:
    {
        'form.TRADUCCIONES':
        {
            handler: function(newVal)
            {
                if(newVal && typeof newVal === 'object')
                {
                    Object.keys(newVal).forEach(idioma =>
                    {
                        if(newVal[idioma] && newVal[idioma].TITULO !== undefined)
                        {
                            const nuevo_permalink = this.generar_permalink(newVal[idioma].TITULO, idioma);
                            if(newVal[idioma].PERMALINK !== nuevo_permalink)
                            {
                                this.$set(newVal[idioma], 'PERMALINK', nuevo_permalink);
                            }
                        }
                    });
                }
            },

            deep: true
        },
        'form.IDIOMAS':
        {
            handler: function(newVal, oldVal)
            {
                this.asegurar_estructura_traducciones();
            },

            deep: true
        }
    },
});

function bloquear_elemento(_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
{
    let block_options = {};
    if (_overlayColor)
        block_options.overlayColor = _overlayColor;
    if (_opacity)
        block_options.opacity = _opacity;
    if (_state)
        block_options.state = _state;
    if (_message)
        block_options.message = _message;
    KTApp.block(_obj, block_options);
};

function desbloquear_elemento(_obj) // Método para desbloquar cualquier elemento html
{
    KTApp.unblock(_obj);
};