axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
const ENTIDAD = "private/website";

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        id_coleccion: null,
        colecciones: [],
        nuevaColeccion:
        {
            nombre: '',
            descripcion: '',
            idiomas: []
        },
        procesando: false,
        button_quitar_imagen: false,
        modo_edicion: false,
        form:
        {
            ID: '',
            IMAGEN: '',
            IDIOMAS: [],
            TRADUCCIONES: {}
        },
        errores_de_imagenes: [],
        loadings:
        {
            idiomas: false
        },
        errores:
        {
            idiomas: false
        },
        idiomas_disponibles: [],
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
    },

    mounted()
    {
        this.obtener_idiomas();
        this.inicializar_tabs();
        this.inicializar_imagen_input('imagen');
        const id_coleccion = this.obtener_id_coleccion();
        if(id_coleccion)
        {
            this.obtener_coleccion_por_id(id_coleccion);
        }
    },

    methods:
    {
        // ========== [ FETCHERS ] ==========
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

        obtener_coleccion_por_id: function(id_coleccion)
        {
            this.loadings.idiomas = true;
            this.errores.idiomas = false;
            this.mostrar_validacion_idiomas = false;
            axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_coleccion_by_id/`, { params: { id_coleccion } })
                .then(response =>
                {
                    const data = response.data.data;
                    this.modo_edicion = true;
                    this.form.ID = data.ID;
                    this.form.IMAGEN = data.IMAGEN || '';
                    this.form.IDIOMAS = data.IDIOMAS || [];
                    if(data.IMAGEN)
                    {
                        this.precargar_imagen_existente(data.IMAGEN);
                    }
                    this.form.TRADUCCIONES = {};
                    if(data.TRADUCCIONES)
                    {
                        Object.keys(data.TRADUCCIONES).forEach(idioma =>
                        {
                            if(data.TRADUCCIONES[idioma] && data.TRADUCCIONES[idioma][0])
                            {
                                this.form.TRADUCCIONES[idioma] = {
                                    NOMBRE: data.TRADUCCIONES[idioma][0].NOMBRE,
                                    DESCRIPCION: data.TRADUCCIONES[idioma][0].DESCRIPCION,
                                    PERMALINK: data.TRADUCCIONES[idioma][0].PERMALINK
                                };
                            }
                        });
                    }
                    this.asegurar_estructura_traducciones();
                    this.actualizar_todos_permalinks();
                    this.loadings.idiomas = false;
                    this.$nextTick(() =>
                        this.inicializar_tabs()
                    );
                })
                .catch(error =>
                {
                    this.loadings.idiomas = false;
                    this.errores.idiomas = true;
                    toastr.error("Error al obtener la colección.");
                    console.error(error);
                });
        },
        // ===== [ MODO EDITAR ] ======
        /**
         * Obtener el id de la colección a editar desde la URL.
         * @returns {number|null} ID de la colección o null si no se encuentra.
         * */
        obtener_id_coleccion: function()
        {
            const url_params = new URLSearchParams(window.location.search);
            const id_coleccion = url_params.get('id');
            this.id_coleccion = id_coleccion ? parseInt(id_coleccion, 10) : null;
            return id_coleccion ? parseInt(id_coleccion, 10) : null;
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
                    if(response.data.response === "ok")
                    {
                        return response.data.filename
                    }
                    else
                    {
                        return response.data;
                    }
                })
                .catch(function(error)
                {
                    console.error("Error al subir la imagen:", error);
                    toastr.error("Error al subir la imagen.");
                    return null;
                });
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
                        wrapper.style.backgroundSize = 'cover';
                        wrapper.style.backgroundPosition = 'center';
                        this.button_quitar_imagen = true;
                    }
                };
                reader.readAsDataURL(file);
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
                wrapper.style.backgroundSize = '';
                wrapper.style.backgroundPosition = '';
            }
            this.form.IMAGEN = '';
            this.button_quitar_imagen = false;
        },
        // ========== [ IDIOMAS ] ==========
        /**
         * Crea el objeto de traducción vacío para un idioma.
         * @returns {Object}
         */
        crear_traduccion_vacia: function()
        {
            return {
                NOMBRE: '',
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
                        Object.keys(empty_translation).forEach(key =>
                        {
                            if(!current_translation.hasOwnProperty(key) || current_translation[key] === null || current_translation[key] === undefined)
                            {
                                this.$set(current_translation, key, empty_translation[key]);
                            }
                        });
                    }
                });
                Object.keys(this.form.TRADUCCIONES).forEach(key =>
                {
                    if(!this.form.IDIOMAS.includes(key))
                    {
                        this.$delete(this.form.TRADUCCIONES, key);
                    }
                });
            }
            else
            {
                this.$set(this.form, 'IDIOMAS', []);
            }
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
         * Limpia la selección de idiomas.
         * @returns {void}
         */
        limpiar_seleccion_idiomas: function()
        {
            this.form.IDIOMAS = [];
            this.form.TRADUCCIONES = {};
            toastr.info("Selección de idiomas limpiada.");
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

            return `${permalink_base}-${idioma}`;
        },
        /**
         * Actualiza el permalink de un idioma específico
         * @param {string} idioma - ID del idioma
         */
        actualizar_permalink_especifico: function(idioma)
        {
            if(!this.form.TRADUCCIONES[idioma] || !this.form.TRADUCCIONES[idioma].NOMBRE) return;
            const nuevo_permalink = this.generar_permalink(this.form.TRADUCCIONES[idioma].NOMBRE, idioma);
            this.$set(this.form.TRADUCCIONES[idioma], 'PERMALINK', nuevo_permalink);
            this.$forceUpdate();
        },
        /**
         * Actualiza todos los permalinks basados en los nombres actuales
         */
        actualizar_todos_permalinks: function()
        {
            if(!this.form.TRADUCCIONES) return;
            Object.keys(this.form.TRADUCCIONES).forEach(idioma =>
            {
                if(this.form.TRADUCCIONES[idioma] && this.form.TRADUCCIONES[idioma].NOMBRE)
                {
                    const nuevo_permalink = this.generar_permalink(this.form.TRADUCCIONES[idioma].NOMBRE, idioma);
                    if(this.form.TRADUCCIONES[idioma].PERMALINK !== nuevo_permalink)
                    {
                        this.$set(this.form.TRADUCCIONES[idioma], 'PERMALINK', nuevo_permalink);
                    }
                }
            });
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
         * Valida el formulario antes de enviarlo. Valida que al menos un idioma esté seleccionado y que todos los campos requeridos estén completos.
         * @returns {boolean} true si el formulario es válido, false en caso contrario.
         */
        validar_formulario: function()
        {
            let es_valido = true;
            this.mostrar_validacion_idiomas = true;
            if(!this.form.IDIOMAS || this.form.IDIOMAS.length === 0)
            {
                toastr.error("Debe seleccionar al menos un idioma.");
                return false;
            }
            else
                for(let idioma of this.form.IDIOMAS)
                {
                    const traduccion = this.form.TRADUCCIONES[idioma];
                    if(!traduccion || !traduccion.NOMBRE || !traduccion.DESCRIPCION)
                    {
                        toastr.error(`Complete todos los campos requeridos para el idioma: ${this.obtener_nombre_idioma(idioma)}`);
                        es_valido = false;
                        break;
                    }
                }
            return es_valido;
        },
        /**
         * Guarda la colección.
         * @returns {Promise<void>}
         */
        guardar_coleccion: async function()
        {
            if(!this.validar_formulario())
            {
                return;
            }
            await this.subir_y_asignar_imagen('IMAGEN', 'imagen');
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
                return;
            }
            const payload = {
                ...this.form,
                ID_COLECCION: this.id_coleccion || null,
            };
            const response = await axios.post(`${GLOBAL_APISERVER}/${ENTIDAD}/crear_coleccion/`, payload)
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: 'Colección creada',
                            text: 'La colección se ha creado exitosamente.',
                            icon: 'success',
                            confirmButtonText: 'Ok'
                        });
                        this.form = {
                            ID: '',
                            IMAGEN: '',
                            ARCHIVADO: 0,
                            IDIOMAS: [],
                            TRADUCCIONES: {}
                        };
                        window.location.href = `?view=website-proyectos-colecciones-gestion-vista&menu=website-proyectos-colecciones-gestion-vista`;
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: 'Error al crear la colección',
                            text: response.data.message || 'No se pudo crear la colección.',
                            icon: 'error',
                            confirmButtonText: 'Ok'
                        });
                    }
                }).catch(error =>
                {
                    console.error("Error al crear la colección:", error);
                    Swal.fire(
                    {
                        title: 'Error al crear la colección',
                        text: 'Ocurrió un error al intentar crear la colección.',
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                });
        },
        /**
         * Edita la colección existente.
         * @returns {Promise<void>}
         */
        editar_coleccion: async function()
        {
            if(!this.validar_formulario())
            {
                return;
            }
            await this.subir_y_asignar_imagen('IMAGEN', 'imagen');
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
                return;
            }
            const payload = {
                ...this.form,
                ID_COLECCION: this.id_coleccion || null,
            };
            const response = await axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/actualizar_coleccion/`, payload)
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: 'Colección editada',
                            text: 'La colección se ha editado exitosamente.',
                            icon: 'success',
                            confirmButtonText: 'Ok'
                        });
                        window.location.href = `?view=website-proyectos-colecciones-gestion-vista&menu=website-proyectos-colecciones-gestion-vista`;
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: 'Error al editar la colección',
                            text: response.data.message || 'No se pudo editar la colección.',
                            icon: 'error',
                            confirmButtonText: 'Ok'
                        });
                    }
                }).catch(error =>
                {
                    console.error("Error al editar la colección:", error);
                    Swal.fire(
                    {
                        title: 'Error al editar la colección',
                        text: 'Ocurrió un error al intentar editar la colección.',
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                });
        }
    },

    watch:
    {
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
