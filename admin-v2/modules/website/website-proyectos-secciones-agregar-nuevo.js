axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
toastr.options.positionClass = 'toast-top-left';
const ENTIDAD = "private/website";

var app = new Vue(
{
    el: '#vue-app',
        data:
        {
            proyecto: {},
            add_type: 'texto',
            next_section_id: 1,
            procesando: false,
            mostrar_alerta_info: true,
            mostrar_inactivas: true,
            idiomas_disponibles: [],
            idiomas_mapeados: [],
            idioma_activo: null,
            idiomas_activos_por_seccion: {},
            idioma_default: null,
            archivos_pendientes: {},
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
            progreso_subida: 0,
            progreso_texto: '',
            previews_temporales: {},
            scroll_position_before_modal: 0,
            seccion_agregada: false,
            quill_editores: {}, // Almacena instancias de Quill por sección e idioma
            dispositivos_activos_por_seccion: {},
            contenido_por_dispositivo: {},
        },

    computed:
    {
        secciones_filtradas()
        {
            if(!this.proyecto.SECCIONES) return [];
            if(this.mostrar_inactivas)
            {
                return this.proyecto.SECCIONES;
            }
            return this.proyecto.SECCIONES.filter(seccion => seccion.ACTIVO == 1);
        },

        total_secciones_activas()
        {
            if(!this.proyecto.SECCIONES) return 0;
            return this.proyecto.SECCIONES.filter(seccion => seccion.ACTIVO == 1).length;
        },

        total_secciones_inactivas()
        {
            if(!this.proyecto.SECCIONES) return 0;
            return this.proyecto.SECCIONES.filter(seccion => seccion.ACTIVO == 0).length;
        },

        total_secciones()
        {
            if(!this.proyecto.SECCIONES) return 0;
            return this.proyecto.SECCIONES.length;
        }
    },

    mounted()
    {
        this.cargar_idiomas_disponibles();
        this.cargar_proyecto();
        this.inicializar_imagen_input('imagen');
        this.configurar_modal_sin_scroll();
        setTimeout(()=>{
            this.inicializar_todos_los_editores_quill();
        }, 1000);
        if(this.proyecto && this.proyecto.SECCIONES)
        {
            this.proyecto.SECCIONES.forEach(seccion => {
                if(seccion.TIPO === 'texto')
                {
                    this.$set(this.dispositivos_activos_por_seccion, seccion.ID, 'desktop');
                }
            });
        }
    },

    methods:
    {
        // ====================
        // INICIALIZACIÓN
        // ====================
        /**
         * Configura el modal para que no cause scroll automático
         */
        configurar_modal_sin_scroll()
        {
            const self = this;
            
            // Solo interceptar cuando se va a mostrar el modal para guardar la posición
            $('#modal-add-section').on('show.bs.modal', function(e)
            {
                // Guardar la posición actual del scroll en la variable de Vue
                self.scroll_position_before_modal = window.pageYOffset;
                // Resetear la bandera de sección agregada
                self.seccion_agregada = false;
            });
            
            // Interceptar cuando el modal se oculta completamente para restaurar la posición
            $('#modal-add-section').on('hidden.bs.modal', function(e)
            {
                // Si se agregó una sección, ir a la nueva sección
                if(self.seccion_agregada)
                {
                    // Esperar un poco para que el DOM se actualice
                    setTimeout(() =>
                    {
                        // Buscar la última sección (la que se acaba de agregar)
                        const secciones = document.querySelectorAll('[data-section-id]');
                        if(secciones.length > 0)
                        {
                            const ultima_seccion = secciones[secciones.length - 1];
                            const header_height = document.querySelector('#vue-header')?.offsetHeight || 0;
                            const element_position = ultima_seccion.offsetTop - header_height - 20;
                            
                            window.scrollTo({
                                top: element_position,
                                behavior: 'smooth'
                            });
                            
                            // Resaltar la nueva sección brevemente
                            ultima_seccion.style.transition = 'box-shadow 0.3s ease';
                            ultima_seccion.style.boxShadow = '0 0 20px rgba(54, 153, 255, 0.5)';
                            
                            setTimeout(() =>
                            {
                                ultima_seccion.style.boxShadow = '';
                            }, 2000);
                        }
                    }, 100);
                }
                else
                {
                    // Si solo se cerró el modal, regresar a la posición original
                    window.scrollTo({
                        top: self.scroll_position_before_modal,
                        behavior: 'smooth'
                    });
                }
            });
        },

        /**
         * Inicializa los datos cargando primero los idiomas y luego el proyecto
         */
        async inicializar_datos()
        {
            try
            {
                await this.cargar_idiomas_disponibles();
                await this.cargar_proyecto();
            }
            catch (error)
            {
                console.error('Error en la inicialización:', error);
            }
        },
        // ====================
        // FETCHER
        // ====================
        /**
         * Carga los idiomas disponibles desde la API y los mapea.
         * @returns {void}
         */
        cargar_idiomas_disponibles: async function()
        {
            try
            {
                const response = await axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_all_idiomas/`);
                if(response.data.response === "success")
                {
                    this.idiomas_disponibles = response.data.data;
                    this.mapear_idiomas_proyecto();
                }
            }
            catch (error)
            {
                console.error("Error al cargar idiomas disponibles:", error);
            }
        },
        /**
         * Carga la información del proyecto desde la API usando el ID de la URL.
         * @returns {void}
         */
        cargar_proyecto()
        {
            const proyecto_id = new URLSearchParams(window.location.search).get('id');
            axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_proyecto_by_id/?ID_PROYECTO=${proyecto_id}`)
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.proyecto = response.data.data;
                        
                        this.idiomas = response.data.data.IDIOMAS || [];
                        this.mapear_idiomas_proyecto();
                        this.establecer_idioma_default();
                        if(!this.proyecto.SECCIONES)
                        {
                            this.proyecto.SECCIONES = [];
                        }
                        this.proyecto.SECCIONES = this.proyecto.SECCIONES.filter((seccion, index, self) =>
                            index === self.findIndex(s => s.ID === seccion.ID)
                        );
                        
                        this.cargar_titulos_secciones().then(() => {
                            this.proyecto.SECCIONES.forEach(seccion =>
                            {
                                if(seccion.TIPO === 'imagen')
                                {
                                    this.inicializar_vistas_previas_imagenes(seccion);
                                }
                                if(seccion.TIPO === 'video')
                                {
                                    setTimeout(() =>
                                    {
                                        this.inicializar_vistas_previas_videos(seccion);
                                        this.inicializar_vistas_previas_videos_mobile(seccion);
                                    }, 200);
                                }
                                if(!this.idiomas_activos_por_seccion[seccion.ID])
                                {
                                    this.$set(this.idiomas_activos_por_seccion, seccion.ID, this.idioma_default);
                                }
                                if(Array.isArray(seccion.TRADUCCIONES))
                                {
                                    if(seccion.TRADUCCIONES.length === 0 && (seccion.TIPO === 'imagen' || seccion.TIPO === 'video'))
                                    {
                                        seccion.TRADUCCIONES = {};
                                        this.idiomas_mapeados.forEach(idioma =>
                                        {
                                        seccion.TRADUCCIONES[idioma.ID] = {
                                            contenido: '',
                                            titulo: '',
                                            preview: '',
                                            video_mobile: '',
                                            enlace: ''
                                        };
                                        });
                                    }
                                    else
                                    {
                                        seccion.TRADUCCIONES = seccion.TRADUCCIONES.reduce((acc, trad) =>
                                        {
                                            if(trad.ID_IDIOMA)
                                            {
                                                acc[trad.ID_IDIOMA] = {
                                                    contenido: trad.CONTENIDO || '',
                                                    titulo: trad.TITULO || '',
                                                    preview: trad.PREVIEW || '',
                                                    video_mobile: trad.VIDEO_MOBILE || '',
                                                    enlace: trad.ENLACE || ''
                                                };
                                            }
                                            return acc;
                                        },
                                        {});
                                    }
                                }
                                else if(!seccion.TRADUCCIONES)
                                {
                                    seccion.TRADUCCIONES = {};
                                }
                                this.idiomas_mapeados.forEach(idioma =>
                                {
                                    if(!seccion.TRADUCCIONES[idioma.ID])
                                    {
                                        seccion.TRADUCCIONES[idioma.ID] = this.inicializar_contenido_vacio(seccion.TIPO);
                                    }
                                });
                            });
                            this.calcular_next_id();
                            this.$nextTick(()=>{
                                this.inicializar_todos_los_editores_quill();
                            });
                        });
                    }
                    else
                    {
                        this.proyecto = {};
                    }
                })
                .catch(error =>
                {
                    toastr.error('Error al cargar el proyecto');
                });
        },

        async cargar_titulos_secciones()
        {
            const response = await axios.get(`${GLOBAL_APISERVER}/${ENTIDAD}/get_titulos_secciones/`);
            if(response.data.response === "success")
            {
                const proyecto_id = new URLSearchParams(window.location.search).get('id');
                const titulos_proyecto = response.data.data[proyecto_id];
                
                if(titulos_proyecto)
                {
                    Object.keys(titulos_proyecto).forEach(seccion_id => {
                        const seccion_local = this.proyecto.SECCIONES.find(s => s.ID == seccion_id);
                        if(seccion_local) {
                            if(!seccion_local.TRADUCCIONES)
                            {
                                seccion_local.TRADUCCIONES = {};
                            }
                            
                            Object.keys(titulos_proyecto[seccion_id]).forEach(idioma_id => {
                                if(!seccion_local.TRADUCCIONES[idioma_id]) {
                                    seccion_local.TRADUCCIONES[idioma_id] = {
                                        contenido: '',
                                        titulo: '',
                                        preview: '',
                                        video_mobile: '',
                                        enlace: ''
                                    };
                                }
                                seccion_local.TRADUCCIONES[idioma_id].titulo = titulos_proyecto[seccion_id][idioma_id];
                            });
                        }
                    });
                }
            }
        },
        /**
         * Refresca las secciones del proyecto y recalcula el siguiente ID disponible.
         * @returns {void}
         */
        async refrescar_secciones()
        {
            if(this.procesando) return;
            this.procesando = true;
            try
            {
                toastr.info('Refrescando secciones...');
                await this.cargar_proyecto();
                toastr.success('Secciones refrescadas correctamente');
            }
            catch (error)
            {
                console.error('Error al refrescar secciones:', error);
                toastr.error('Error al refrescar las secciones');
            }
            finally
            {
                this.procesando = false;
            }
        },
        // ====================
        // CKEDITOR / EDITOR DE TEXTO
        // ====================
        // ToDo: Implementar CKEditor para las secciones de texto, queda pendiente
        // ====================
        // MODAL
        // ====================
        /**
         * Muestra el modal para agregar nueva sección y selecciona el tipo actual.
         * @returns {void}
         */
        mostrar_modal()
        {
            this.add_type = 'texto';
            $('#modal-add-section').modal('show');
        },

        /**
         * Guarda todas las secciones de una vez
         * @returns {void}
         */
        toggle_mostrar_inactivas()
        {
            this.mostrar_inactivas = !this.mostrar_inactivas;
            const estado = this.mostrar_inactivas ? 'mostrando' : 'ocultando';
            toastr.info(`Secciones inactivas ${estado}`);
        },

        async guardar_todas_las_secciones()
        {
            if(!this.proyecto.SECCIONES || this.proyecto.SECCIONES.length === 0)
            {
                toastr.warning('No hay secciones para guardar');
                return;
            }

            this.procesando = true;
            let secciones_guardadas = 0;
            let secciones_con_error = 0;

            try
            {
                // Procesar cada sección
                for(let i = 0; i < this.proyecto.SECCIONES.length; i++)
                {
                    const seccion = this.proyecto.SECCIONES[i];
                    
                    try
                    {
                        // Validar contenido de la sección
                        if(!this.validar_contenido_seccion(seccion))
                        {
                            secciones_con_error++;
                            continue;
                        }

                        // Procesar archivos si es necesario
                        if(seccion.TIPO === 'imagen')
                        {
                            await this.procesar_imagenes_por_idioma(seccion);
                        }
                        else if(seccion.TIPO === 'video')
                        {
                            await this.procesar_videos_por_idioma(seccion);
                        }

                        // Guardar la sección
                        await this.guardar_seccion_automaticamente(seccion);
                        secciones_guardadas++;
                    }
                    catch(error)
                    {
                        console.error(`Error al guardar sección ${i + 1}:`, error);
                        secciones_con_error++;
                    }
                }

                // Mostrar resultado
                if(secciones_con_error === 0)
                {
                    toastr.success(`¡Todas las secciones guardadas correctamente! (${secciones_guardadas} secciones)`);
                }
                else
                {
                    toastr.warning(`Se guardaron ${secciones_guardadas} secciones, ${secciones_con_error} tuvieron errores`);
                }
            }
            catch(error)
            {
                console.error('Error al guardar todas las secciones:', error);
                toastr.error('Error al guardar las secciones');
            }
            finally
            {
                this.procesando = false;
            }
        },

        // ====================
        // FORMULARIO / LÓGICA
        // ====================
        /**
         * Calcula el siguiente ID disponible para una nueva sección.
         * @returns {void}
         */
        calcular_next_id()
        {
            if(this.proyecto.SECCIONES && this.proyecto.SECCIONES.length > 0)
            {
                const max_id = Math.max(...this.proyecto.SECCIONES.map(s => parseInt(s.ID) || 0));
                this.next_section_id = max_id + 1;
            }
            else
            {
                this.next_section_id = 1;
            }
        },
        /**
         * Agrega una nueva sección al proyecto según el tipo seleccionado.
         * Crea la sección vacía en la base de datos primero.
         * @returns {void}
         */
        async agregar_nueva_seccion()
        {
            if(this.procesando) return;
            if(!this.add_type)
            {
                toastr.error('Selecciona un tipo de sección');
                return;
            }
            this.procesando = true;
            try
            {
                const payload = {
                    ID_PROYECTO: this.proyecto.ID,
                    TIPO: this.add_type,
                    ORDEN: this.proyecto.SECCIONES ? this.proyecto.SECCIONES.length + 1 : 1,
                    ACTIVO: 1
                };
                const response = await axios.post(`${GLOBAL_APISERVER}/${ENTIDAD}/crear_seccion_vacia/`, payload);
                if(response.data.response !== "success")
                {
                    throw new Error(response.data.message || 'Error al crear sección');
                }
                const seccion_id = response.data.data.ID_SECCION;
                const nueva_seccion = {
                    ID: seccion_id,
                    TIPO: this.add_type,
                    ORDER: payload.ORDEN,
                    ACTIVO: 1,
                    TRADUCCIONES: {}
                };
                this.idiomas_mapeados.forEach(idioma =>
                {
                    nueva_seccion.TRADUCCIONES[idioma.ID] = this.inicializar_contenido_vacio(this.add_type);
                });
                if(!this.proyecto.SECCIONES) this.proyecto.SECCIONES = [];
                this.proyecto.SECCIONES.push(nueva_seccion);
                this.$set(this.idiomas_activos_por_seccion, seccion_id, this.idioma_default);
                this.proyecto.TOTAL_SECCIONES = this.proyecto.SECCIONES.length;
                
                // Marcar que se agregó una sección
                this.seccion_agregada = true;
                
                $('#modal-add-section').modal('hide');
                this.add_type = 'texto';
                toastr.success('Sección creada correctamente. Ahora puedes agregar contenido y guardar.');
                this.$nextTick(() =>
                {
                    if(this.proyecto.SECCIONES.find(s => s.ID === seccion_id && s.TIPO === 'video'))
                    {
                        this.inicializar_vistas_previas_videos(nueva_seccion);
                    }
                    
                    // El scroll se maneja ahora en el evento hidden.bs.modal
                });
                if(nueva_seccion.TIPO === 'texto')
                {
                    if(!this.idioma_default && this.idiomas_mapeados.length > 0)
                    {
                        this.establecer_idioma_default();
                    }
                    
                    this.$nextTick(() => {
                        setTimeout(() => {
                            const editor_id = `quill-editor-${nueva_seccion.ID}-${this.idioma_default}`;
                            const editor_element = document.getElementById(editor_id);
                            
                            if(editor_element && this.idioma_default)
                            {
                                this.inicializar_quill_editor(nueva_seccion, this.idioma_default);
                            }
                            else
                            {
                                setTimeout(() => {
                                    const retry_element = document.getElementById(editor_id);
                                    if(retry_element && this.idioma_default)
                                    {
                                        this.inicializar_quill_editor(nueva_seccion, this.idioma_default);
                                    }
                                }, 300);
                            }
                        }, 100);
                    });
                }
            }
            catch (error)
            {
                console.error('Error al crear sección:', error);
                toastr.error('Error al crear la sección: ' + (error.message || 'Error desconocido'));
            }
            finally
            {
                this.procesando = false;
            }
        },
        /**
         * Transforma las traducciones del formato objeto al formato array esperado por el backend
         * @param {Object} traducciones - Objeto con traducciones por idioma
         * @param {string} tipo - Tipo de sección
         * @param {number} seccion_id - ID de la sección
         * @returns {Array} Array de traducciones en formato backend
         */
        transformar_traducciones_para_backend(traducciones, tipo, seccion_id)
        {
            const traducciones_array = [];
            const keys = Object.keys(traducciones);
            
            for(const idioma_id of keys)
            {
                if(traducciones.hasOwnProperty(idioma_id) && idioma_id !== 'null')
                {
                    if(!traducciones[idioma_id] || typeof traducciones[idioma_id] !== 'object')
                    {
                        console.warn(`Traducción para idioma ${idioma_id} no es un objeto válido, se ignorará.`);
                        continue;
                    }
                    
                    const contenido_idioma = traducciones[idioma_id];
                    let contenido_final = '';
                    if(tipo === 'texto')
                    {
                        if(this.quill_editores[seccion_id] && this.quill_editores[seccion_id][idioma_id])
                        {
                            const quill = this.quill_editores[seccion_id][idioma_id];
                            contenido_final = quill.root.innerHTML;
                        }
                        else if(this.contenido_por_dispositivo[seccion_id] && 
                            this.contenido_por_dispositivo[seccion_id][idioma_id] &&
                            this.contenido_por_dispositivo[seccion_id][idioma_id].desktop)
                        {
                            contenido_final = this.contenido_por_dispositivo[seccion_id][idioma_id].desktop;
                        }
                        else
                        {
                            const hidden_input_desktop = document.getElementById(`txt-${seccion_id}-${idioma_id}-desktop`);
                            if(hidden_input_desktop && hidden_input_desktop.value)
                            {
                                contenido_final = hidden_input_desktop.value;
                            }
                            else
                            {
                                contenido_final = contenido_idioma.contenido || '';
                            }
                        }
                    }
                    else
                    {
                        // Para otros tipos, usar el contenido normal
                        switch(tipo) {
                            case 'youtube':
                            case 'video':
                            case 'html':
                            case 'embed':
                            case 'imagen':
                                contenido_final = contenido_idioma.contenido || '';
                                break;
                            default:
                                contenido_final = contenido_idioma.contenido || '';
                        }
                    }
                    const tiene_contenido = contenido_final && contenido_final.trim() !== '' && contenido_final !== '{}';
                    const tiene_titulo = contenido_idioma.titulo && contenido_idioma.titulo.trim() !== '';
                    const tiene_preview = contenido_idioma.preview && contenido_idioma.preview.trim() !== '';
                    const tiene_video_mobile = contenido_idioma.video_mobile && contenido_idioma.video_mobile.trim() !== '';
                    const tiene_enlace = contenido_idioma.enlace && contenido_idioma.enlace.trim() !== '';

                    if(tiene_contenido || tiene_titulo || tiene_preview || tiene_video_mobile || tiene_enlace) 
                    {
                        const traduccion_data = {
                            ID_IDIOMA: idioma_id,
                            CONTENIDO: contenido_final || ''
                        };

                        traduccion_data.TITULO = contenido_idioma.titulo || '';
                        traduccion_data.PREVIEW = contenido_idioma.preview || '';
                        traduccion_data.VIDEO_MOBILE = contenido_idioma.video_mobile || '';
                        traduccion_data.ENLACE = contenido_idioma.enlace || '';                            
                        if(tipo === 'texto')
                        {
                            let contenido_mobile_final = '';
                            
                            if(this.quill_editores[seccion_id] && this.quill_editores[seccion_id][idioma_id])
                            {
                                const quill = this.quill_editores[seccion_id][idioma_id];
                                const dispositivo_actual = this.obtener_dispositivo_activo_seccion(seccion_id);
                                if(dispositivo_actual === 'mobile')
                                {
                                    contenido_mobile_final = quill.root.innerHTML;
                                }
                                else
                                {
                                    if(this.contenido_por_dispositivo[seccion_id] &&
                                        this.contenido_por_dispositivo[seccion_id][idioma_id] &&
                                        this.contenido_por_dispositivo[seccion_id][idioma_id].mobile)
                                    {
                                        contenido_mobile_final = this.contenido_por_dispositivo[seccion_id][idioma_id].mobile;
                                    }
                                    else
                                    {
                                        contenido_mobile_final = contenido_idioma.contenido_mobile || '';
                                    }
                                }
                            }
                            else if(this.contenido_por_dispositivo[seccion_id] &&
                                this.contenido_por_dispositivo[seccion_id][idioma_id] &&
                                this.contenido_por_dispositivo[seccion_id][idioma_id].mobile)
                            {
                                contenido_mobile_final = this.contenido_por_dispositivo[seccion_id][idioma_id].mobile;
                            }
                            else
                            {
                                const hidden_input_mobile = document.getElementById(`txt-${seccion_id}-${idioma_id}-mobile`);
                                if(hidden_input_mobile && hidden_input_mobile.value)
                                {
                                    contenido_mobile_final = hidden_input_mobile.value;
                                }
                                else
                                {
                                    contenido_mobile_final = contenido_idioma.contenido_mobile || '';
                                }
                            }
                            traduccion_data.CONTENIDO_MOBILE = contenido_mobile_final;
                        }

                        traducciones_array.push(traduccion_data);
                    }
                }
            }
            return traducciones_array;
        },
        /**
         * Obtiene el nombre legible del tipo de sección.
         * @param {string} tipo
         * @returns {string}
         */
        getTipoLabel(tipo)
        {
            const labels = {
                'texto': 'Texto',
                'imagen': 'Imagen',
                'video': 'Video',
                'youtube': 'Video de YouTube',
                'html': 'HTML',
                'embed': 'Embed'
            };
            return labels[tipo] || tipo;
        },
        /**
         * Mueve una sección hacia arriba o abajo y actualiza en la base de datos
         * @param {'arriba'|'abajo'} direccion
         * @param {number} seccion_id
         * @returns {void}
         */
        async move(direccion, seccion_id)
        {
            const index = this.proyecto.SECCIONES.findIndex(s => s.ID == seccion_id);
            if(index === -1) return;
            let new_index = direccion === 'arriba' ? index - 1 : index + 1;
            if(new_index < 0 || new_index >= this.proyecto.SECCIONES.length) return;
            this.procesando = true;
            try
            {
                const elemento = this.proyecto.SECCIONES.splice(index, 1)[0];
                this.proyecto.SECCIONES.splice(new_index, 0, elemento);
                this.proyecto.SECCIONES.forEach((s, idx) => s.ORDER = idx + 1);
                const payload = {
                    ID_PROYECTO: this.proyecto.ID,
                    SECCION_ID: seccion_id,
                    DIRECCION: direccion,
                    ORDEN_SECCIONES: this.proyecto.SECCIONES.map(s => (
                    {
                        ID: s.ID,
                        ORDEN: s.ORDER
                    }))
                };
                const response = await axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/reordenar_seccion_proyecto/`, payload);
                if(response.data.response !== "success")
                {
                    this.cargar_proyecto();
                    Swal.fire(
                    {
                        icon: 'error',
                        title: response.data.title || 'Error',
                        html: response.data.message || 'Error al reordenar sección'
                    });
                    return;
                }
                toastr.success('Sección movida correctamente');
            }
            catch (error)
            {
                console.error('Error al mover sección:', error);
                // Revertir cambios en caso de error
                this.cargar_proyecto();
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al mover la sección'
                });
            }
            finally
            {
                this.procesando = false;
            }
        },
        /**
         * Valida si una sección tiene contenido para guardar
         * @param {Object} seccion
         * @returns {boolean}
         */
        validar_contenido_seccion(seccion)
        {
            if(!seccion.TRADUCCIONES || Object.keys(seccion.TRADUCCIONES).length === 0)
            {
                return false;
            }
            for(let idioma_id in seccion.TRADUCCIONES)
            {
                const contenido = seccion.TRADUCCIONES[idioma_id];
                switch(seccion.TIPO)
                {
                    case 'texto':
                    {
                        if(this.contenido_por_dispositivo[seccion.ID] && 
                           this.contenido_por_dispositivo[seccion.ID][idioma_id])
                        {
                            const contenido_desktop = this.contenido_por_dispositivo[seccion.ID][idioma_id].desktop || '';
                            const contenido_mobile = this.contenido_por_dispositivo[seccion.ID][idioma_id].mobile || '';
                            
                            if(contenido_desktop.trim() !== '' || contenido_mobile.trim() !== '')
                            {
                                return true;
                            }
                        }
                        const hidden_input_desktop = document.getElementById(`txt-${seccion.ID}-${idioma_id}-desktop`);
                        const hidden_input_mobile = document.getElementById(`txt-${seccion.ID}-${idioma_id}-mobile`);
                        
                        const valor_desktop = hidden_input_desktop ? hidden_input_desktop.value : '';
                        const valor_mobile = hidden_input_mobile ? hidden_input_mobile.value : '';
                        
                        if(valor_desktop.trim() !== '' || valor_mobile.trim() !== '')
                        {
                            return true;
                        }
                        break;
                    }
                    case 'youtube':
                    case 'html':
                    case 'embed':
                        if(contenido.contenido && contenido.contenido.trim() !== '')
                        {
                            return true;
                        }
                        break;
                    case 'imagen':
                    case 'video':
                        return true;
                    default:
                        return false;
                }
            }
            return false;
        },
        /**
         * Guarda una sección automáticamente (versión simplificada del método save)
         * @param {Object} seccion
         * @returns {Promise<void>}
         */
        async guardar_seccion_automaticamente(seccion)
        {
            try
            {
                // Transformar traducciones para el backend
                const traducciones_backend = this.transformar_traducciones_para_backend(
                    seccion.TRADUCCIONES,
                    seccion.TIPO,
                    seccion.ID
                );
                const payload = {
                    ID_PROYECTO: this.proyecto.ID,
                    ID_SECCION: seccion.ID,
                    TIPO: seccion.TIPO,
                    ORDEN: seccion.ORDER,
                    ACTIVO: seccion.ACTIVO || 1,
                    TRADUCCIONES: traducciones_backend
                };
                const response = await axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/actualizar_contenido_seccion/`, payload);
                if(response.data.response !== "success")
                {
                    throw new Error(response.data.message || 'Error al guardar sección automáticamente');
                }
            }
            catch (error)
            {
                console.error('Error al guardar sección automáticamente:', error);
                toastr.warning('La imagen/video se subió pero hubo un error al guardar la sección. Guarda manualmente.');
                throw error;
            }
        },
        /**
         * Método save actualizado para manejar imágenes por idioma
         * @param {number} seccion_id
         * @returns {void}
         */
        async save(seccion_id)
        {
            const seccion = this.proyecto.SECCIONES.find(s => s.ID == seccion_id);
            if(!seccion)
            {
                toastr.error('Sección no encontrada');
                return;
            }
            this.procesando = true;
            try
            {
                // Validar que la sección tenga contenido
                const tiene_contenido = this.validar_contenido_seccion(seccion);
                if(!tiene_contenido)
                {
                    toastr.warning('Agrega contenido antes de guardar');
                    return;
                }
                // Transformar traducciones para el backend
                const traducciones_backend = this.transformar_traducciones_para_backend(
                    seccion.TRADUCCIONES,
                    seccion.TIPO,
                    seccion.ID
                );
                const payload = {
                    ID_PROYECTO: this.proyecto.ID,
                    ID_SECCION: seccion.ID,
                    TIPO: seccion.TIPO,
                    ORDEN: seccion.ORDER,
                    ACTIVO: seccion.ACTIVO || 1,
                    TRADUCCIONES: traducciones_backend
                };
                const response = await axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/actualizar_contenido_seccion/`, payload);
                if(response.data.response !== "success")
                {
                    throw new Error(response.data.message || 'Error al guardar sección');
                }
                toastr.success(`Sección ${this.getTipoLabel(seccion.TIPO)} guardada correctamente`);
            }
            catch (error)
            {
                console.error('Error al guardar sección:', error);
                toastr.error(`Error al guardar sección: ${error.message || 'Error desconocido'}`);
            }
            finally
            {
                this.procesando = false;
            }
        },
        /**
         * Cambia el estado activo de una sección.
         * @param {number} seccion_id
         * @returns {void}
         */
        toggle_activo(seccion, event)
        {
            Swal.fire(
            {
                title: 'Cambiar estado activo',
                text: `¿Estás seguro de que quieres ${event.target.checked ? 'activar' : 'desactivar'} esta sección?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, cambiar estado',
                cancelButtonText: 'Cancelar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.actualizar_estado_activo(seccion, event);
                }
                else
                {
                    event.target.checked = !event.target.checked;
                }
            });
        },
        /**
         * Actualiza el estado activo de una sección.
         * @param {Object} seccion
         * @param {Event} event
         * @returns {void}
         */
        async actualizar_estado_activo(seccion, event)
        {
            const nuevo_estado = event.target.checked ? 1 : 0;
            const payload = {
                ID_PROYECTO: this.proyecto.ID,
                ID: seccion.ID,
                ACTIVO: nuevo_estado
            };
            try
            {
                const response = await axios.put(`${GLOBAL_APISERVER}/${ENTIDAD}/actualizar_estado_seccion/`, payload);
                if(response.data.response !== "success")
                {
                    toastr.error(`Error al actualizar estado de sección: ${response.data.message}`);
                }
                if(response.data.response === "success")
                {
                    Swal.fire(
                    {
                        icon: 'success',
                        title: 'Éxito',
                        text: `Sección ${this.getTipoLabel(seccion.TIPO)} ${nuevo_estado === 1 ? 'activada' : 'desactivada'} correctamente`
                    });
                }
            }
            catch (error)
            {
                console.error('Error al actualizar estado de sección:', error);
            }
            seccion.ACTIVO = nuevo_estado;
            toastr.info(`Sección ${this.getTipoLabel(seccion.TIPO)} ${nuevo_estado === 1 ? 'activada' : 'desactivada'} correctamente`);
        },
        /**
         * Elimina una sección con confirmación.
         * @param {number} seccion_id
         * @returns {void}
         */
        remove(seccion_id)
        {
            if(confirm('¿Estás seguro de que quieres eliminar esta sección?'))
            {
                const index = this.proyecto.SECCIONES.findIndex(s => s.ID == seccion_id);
                if(index !== -1)
                {
                    this.proyecto.SECCIONES.splice(index, 1);
                    this.proyecto.TOTAL_SECCIONES = this.proyecto.SECCIONES.length;
                    this.proyecto.SECCIONES.forEach((s, idx) => s.ORDER = idx + 1);
                    toastr.success('Sección eliminada correctamente');
                }
            }
        },
        // ====================
        // IDIOMAS
        // ====================
        /**
         * Establece el idioma por defecto basado en los idiomas disponibles
         * @returns {void}
         */
        establecer_idioma_default()
        {
            if(this.idiomas_mapeados && this.idiomas_mapeados.length > 0)
            {
                const espanol = this.idiomas_mapeados.find(idioma => idioma.ID === 'es' || idioma.ID === 'esp');
                this.idioma_default = espanol ? espanol.ID : this.idiomas_mapeados[0].ID;
                this.idioma_activo = this.idioma_default;
            }
        },
        /**
         * Mapea los códigos de idioma del proyecto con los nombres completos
         * @returns {void}
         */
        mapear_idiomas_proyecto()
        {
            if(this.proyecto.IDIOMAS && this.proyecto.IDIOMAS.length > 0 && this.idiomas_disponibles.length > 0)
            {
                this.idiomas_mapeados = this.proyecto.IDIOMAS.map(codigoIdioma =>
                {
                    const idioma = this.idiomas_disponibles.find(i => i.ID === codigoIdioma);
                    return idioma ||
                    {
                        ID: codigoIdioma,
                        NOMBRE: codigoIdioma.toUpperCase()
                    };
                });
            }
            else
            {
                this.idiomas_mapeados = [];
            }
        },

        cambiar_idioma(idioma_id, seccion_id = null)
        {
            const idioma = this.idiomas_mapeados.find(idioma => idioma.ID === idioma_id);
            if(!idioma) return;
            
            if(seccion_id)
            {
                // Actualizar el idioma activo para esta sección específica
                this.$set(this.idiomas_activos_por_seccion, seccion_id, idioma.ID);
                const seccion = this.proyecto.SECCIONES.find(s => s.ID == seccion_id);
                
                if(seccion)
                {
                    this.$nextTick(() => {
                        // Para secciones de texto con Quill editor
                        if(seccion.TIPO === 'texto')
                        {
                            if(this.quill_editores[seccion.ID]) 
                            {
                                Object.keys(this.quill_editores[seccion.ID]).forEach(lang_id => {
                                    const quill_instance = this.quill_editores[seccion.ID][lang_id];
                                    if(quill_instance)
                                    {
                                        quill_instance.disable();
                                        quill_instance.off('text-change');
                                    }
                                    // Limpiar el contenedor del editor
                                    const editor_element = document.getElementById(`quill-editor-${seccion.ID}-${lang_id}`);
                                    if(editor_element)
                                    {
                                        const toolbar = editor_element.previousElementSibling;
                                        if(toolbar && toolbar.classList.contains('ql-toolbar')) 
                                        {
                                            toolbar.remove();
                                        }
                                        editor_element.innerHTML = '';
                                    }
                                });
                                delete this.quill_editores[seccion.ID];
                            }
                            setTimeout(() => {
                                this.inicializar_quill_editor(seccion, idioma.ID);
                            }, 150);
                        }
                        // Para imágenes
                        if (seccion.TIPO === 'imagen') {
                            this.actualizar_vista_previa_imagen(seccion, idioma.ID);
                        }
                        // Para videos
                        if (seccion.TIPO === 'video') {
                            this.actualizar_contenedor_video(seccion, idioma.ID);
                            this.actualizar_contenedor_preview(seccion, idioma.ID);
                            this.actualizar_contenedor_video_mobile(seccion, idioma.ID);
                        }
                    });
                }
            }
            else
            {
                this.idioma_activo = idioma.ID;
            }
        },
        /**
         * Verifica si hay una preview temporal activa para un idioma específico
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @returns {boolean}
         */
        tiene_preview_temporal(seccion_id, idioma_id)
        {
            const imagen_wrapper = document.getElementById(`img-${seccion_id}-${idioma_id}`);
            return imagen_wrapper &&
                imagen_wrapper.hasAttribute('data-preview-temporal') &&
                imagen_wrapper.getAttribute('data-idioma') === idioma_id &&
                this.archivo_pendiente_por_idioma(seccion_id, idioma_id);
        },
        /**
         * Obtiene el idioma activo para una sección específica
         * @param {number} seccion_id
         * @returns {string}
         */
        obtener_idioma_activo_seccion(seccion_id)
        {
            return this.idiomas_activos_por_seccion[seccion_id] || this.idioma_default || 'es';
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
         * Obtiene el contenido traducido de una seccion para un idioma específico.
         * @param {Object} seccion
         * @param {string} idioma_id
         * @returns {string}
         */
        obtener_contenido_traducido(seccion, idioma_id)
        {
            if(!seccion.TRADUCCIONES)
            {
                seccion.TRADUCCIONES = {};
            }
            if(!seccion.TRADUCCIONES[idioma_id])
            {
                seccion.TRADUCCIONES[idioma_id] = this.inicializar_contenido_vacio(seccion.TIPO);
            }
            return seccion.TRADUCCIONES[idioma_id];
        },
        /**
         * Inicializa contenido vacío según el tipo de sección
         * @param {string} tipo
         * @returns {Object}
         */
        inicializar_contenido_vacio(tipo)
        {
            switch(tipo)
            {
                case 'texto':
                    return{
                        contenido: '',
                        contenido_mobile: '',
                        titulo: '',
                        preview: '',
                        video_mobile: '',
                        enlace: ''
                }
                case 'imagen':
                    return {
                        contenido: '',
                        titulo: '',
                        preview: '',
                        video_mobile: '',
                        enlace: ''
                    };
                case 'video':
                    return {
                        contenido: '',
                        titulo: '',
                        preview: '',
                        video_mobile: '',
                        enlace: ''
                    };
                default:
                    return {
                        contenido: '',
                        contenido_mobile: '',
                        titulo: '',
                        preview: '',
                        video_mobile: '',
                        enlace: ''
                    };
            }
        },
        /**
         * Actualiza el contenido traducido de una sección
         * @param {Object} seccion - Sección a actualizar
         * @param {string} idioma_id - ID del idioma
         * @param {string} campo - Campo a actualizar
         * @param {string} valor - Nuevo valor del campo
         * @return {void}
         */
        actualizar_contenido_traducido(seccion, idioma_id, campo, valor)
        {
            if(!seccion.TRADUCCIONES)
            {
                seccion.TRADUCCIONES = {};
            }
            if(!seccion.TRADUCCIONES[idioma_id])
            {
                seccion.TRADUCCIONES[idioma_id] = this.inicializar_contenido_vacio(seccion.TIPO);
            }
            
            // Actualizar el campo específico
            seccion.TRADUCCIONES[idioma_id][campo] = valor;
        },
        /**
         * Valida y actualiza el enlace, asegurando que sea HTTPS
         * @param {Event} event - Evento del input
         * @param {Object} seccion - Sección a actualizar
         * @param {string} idioma_id - ID del idioma
         * @return {void}
         */
        validar_y_actualizar_enlace(event, seccion, idioma_id)
        {
            const valor = event.target.value.trim();
            
            // Si está vacío, permitir (es opcional)
            if(valor === '')
            {
                this.actualizar_contenido_traducido(seccion, idioma_id, 'enlace', '');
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
                this.actualizar_contenido_traducido(seccion, idioma_id, 'enlace', valor);
                toastr.success('Enlace válido');
            }
            catch(error)
            {
                toastr.error('Por favor ingresa una URL válida');
                // No limpiar el campo, solo mostrar el error
            }
        },

        /**
         * Valida y actualiza el enlace de preview de video
         * @param {Event} event - Evento del input
         * @param {Object} seccion - Sección a actualizar
         * @param {string} idioma_id - ID del idioma
         * @return {void}
         */
        validar_y_actualizar_preview_enlace(event, seccion, idioma_id)
        {
            const valor = event.target.value.trim();
            
            // Si está vacío, permitir (es opcional)
            if(valor === '')
            {
                this.actualizar_contenido_traducido(seccion, idioma_id, 'preview', '');
                return;
            }
            
            // Validar que comience con https://
            if(!valor.toLowerCase().startsWith('https://'))
            {
                toastr.error('El enlace de preview debe comenzar con https://');
                return;
            }
            
            // Validar que sea una URL válida
            try
            {
                new URL(valor);
                this.actualizar_contenido_traducido(seccion, idioma_id, 'preview', valor);
                toastr.success('Enlace de preview válido');
            }
            catch(error)
            {
                toastr.error('Por favor ingresa una URL válida para el preview');
            }
        },

        /**
         * Valida y actualiza el enlace de video móvil
         * @param {Event} event - Evento del input
         * @param {Object} seccion - Sección a actualizar
         * @param {string} idioma_id - ID del idioma
         * @return {void}
         */
        validar_y_actualizar_video_mobile_enlace(event, seccion, idioma_id)
        {
            const valor = event.target.value.trim();
            
            // Si está vacío, permitir (es opcional)
            if(valor === '')
            {
                this.actualizar_contenido_traducido(seccion, idioma_id, 'video_mobile', '');
                return;
            }
            
            // Validar que comience con https://
            if(!valor.toLowerCase().startsWith('https://'))
            {
                toastr.error('El enlace de video móvil debe comenzar con https://');
                return;
            }
            
            // Validar que sea una URL válida
            try
            {
                new URL(valor);
                this.actualizar_contenido_traducido(seccion, idioma_id, 'video_mobile', valor);
                toastr.success('Enlace de video móvil válido');
            }
            catch(error)
            {
                toastr.error('Por favor ingresa una URL válida para el video móvil');
            }
        },
        /**
         * Obtiene el nombre del idioma por su ID
         * @param {string} idioma_id - ID del idioma
         * @return {string} Nombre del idioma o el ID si no se encuentra
         */
        obtener_nombre_idioma(idioma_id)
        {
            const idioma = this.idiomas_mapeados.find(i => i.ID === idioma_id);
            return idioma ? idioma.NOMBRE : idioma_id;
        },
        // ====================
        // UTILIDADES
        // ====================
        /**
         * Genera el payload del proyecto con secciones para guardar.
         * @returns {{ID_PROYECTO: string, SECCIONES: Array}}
         */
        generar_payload()
        {
            const id_proyecto = new URLSearchParams(window.location.search).get('id');
            return {
                ID_PROYECTO: id_proyecto,
                SECCIONES: this.proyecto.SECCIONES.map(seccion => (
                {
                    TIPO: seccion.TIPO,
                    ORDEN: seccion.ORDER,
                    TRADUCCIONES: seccion.TRADUCCIONES || [],
                }))
            };
        },
        /**
         * Obtiene el contenido de una sección en función de su tipo.
         * @param {Object} seccion
         * @returns {any}
         */
        obtener_contenido_seccion(seccion)
        {
            switch(seccion.TIPO)
            {
                case 'imagen':
                    return {
                        imagen_larga: seccion.imagen_larga,
                            imagen_mediana: seccion.imagen_mediana,
                            imagen_pequena: seccion.imagen_pequena,
                            caption: seccion.caption,
                            alt: seccion.alt,
                            url: seccion.url,
                            author: seccion.author
                    };
                default:
                    return seccion.contenido;
            }
        },
        /**
         * Simula el guardado completo del proyecto.
         * @returns {void}
         */
        async guardar_seccion()
        {
            const payload = this.generar_payload();
            const response = await axios.post(`${GLOBAL_APISERVER}/${ENTIDAD}/agregar_seccion_proyecto/`, payload);
            if(response.data.response !== "success")
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: response.data.message || 'No se pudo guardar el proyecto'
                });
                return;
            }
            this.procesando = false;
            this.cargar_proyecto();
            Swal.fire(
            {
                icon: 'success',
                title: 'Éxito',
                text: 'Sección guardada correctamente'
            });
            toastr.success('Proyecto guardado correctamente');
        },
        /**
         * Formatea una fecha en formato largo legible (es-ES).
         * @param {string} dateString
         * @returns {string}
         */
        formatDate(dateString)
        {
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES',
            {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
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
         * Sube una imagen a la API de repository y guarda el hash por idioma
         * @param {Event} event - Evento del input file
         * @param {Object} seccion - Sección actual
         * @param {string} idioma_id - ID del idioma activo
         */
        async subir_imagen_por_idioma(event, seccion, idioma_id)
        {
            const file = event.target.files[0];
            if(!file) return;
            this.procesando = true;
            try
            {
                // Crear FormData para enviar el archivo
                const form_data = new FormData();
                // Conversión a webp
                let arrname = file.name.split('.');
                arrname[arrname.length - 1] = "webp";
                let base_name = arrname.slice(0, -1).join('.');
                let new_name = `${base_name}_${idioma_id}.webp`;
                const new_file = new File([file], new_name,
                {
                    type: "image/webp",
                    lastModified: file.lastModified
                });
                form_data.append('myFile', new_file);
                const response = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload_proyecto/`, form_data, { headers: { 'Content-Type': 'multipart/form-data' } });
                if(response.data.response === "success")
                {
                    const hash_imagen = response.data.data.filename;
                    // Actualizar el contenido traducido con el hash de la imagen
                    this.actualizar_contenido_traducido(seccion, idioma_id, 'contenido', hash_imagen);
                    // Actualizar la vista previa de la imagen
                    const imagen_preview = document.getElementById(`img-${seccion.ID}-${idioma_id}`);
                    if(imagen_preview)
                    {
                        imagen_preview.style.backgroundImage = `url('${GLOBAL_APISERVER}/public/repository/get/${hash_imagen}')`;
                    }
                    toastr.success('Imagen subida correctamente');
                }
                else
                {
                    throw new Error(response.data.message || 'Error al subir imagen');
                }
            }
            catch (error)
            {
                console.error('Error al subir imagen:', error);
                toastr.error('Error al subir la imagen: ' + (error.message || 'Error desconocido'));
            }
            finally
            {
                this.procesando = false;
            }
        },
        /**
         * Obtiene la ruta de una imagen para mostrarla en la vista previa.
         * @param {string} imagen - Hash de la imagen
         * @return {string} Ruta completa de la imagen o una imagen por defecto si no se proporciona
         * */
        ruta_a_imagen: function(imagen)
        {
            return imagen ? `${GLOBAL_PUBLIC_REPO}/proyectos/${imagen}` : 'assets/media/clever/no-image.png';
        },
        /**
         * Maneja la carga de imágenes.
         * @param {Event} event - Evento de carga de archivos
         * @return {void}
         */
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
         * Elimina la imagen principal del proyecto.
         * @return {void}
         */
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
        /**
         * Procesa las imágenes pendientes por idioma para una sección
         * @param {Object} seccion
         */
        async procesar_imagenes_por_idioma(seccion)
        {
            if(!this.archivos_pendientes || !this.archivos_pendientes[seccion.ID])
            {
                return;
            }
            const promesas_subida = [];
            const archivos_seccion = this.archivos_pendientes[seccion.ID];
            for(const idioma_id in archivos_seccion)
            {
                const file = archivos_seccion[idioma_id];
                if(file instanceof File)
                {
                    const promesa = this.subir_imagen_individual(file, seccion, idioma_id);
                    promesas_subida.push(promesa);
                }
            }
            if(promesas_subida.length > 0)
            {
                await Promise.all(promesas_subida);
                delete this.archivos_pendientes[seccion.ID];
            }
        },
        /**
         * Sube una imagen individual y actualiza el contenido
         * @param {File} file
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        async subir_imagen_individual(file, seccion, idioma_id)
        {
            try
            {
                const form_data = new FormData();
                // Conversión a webp
                let arrname = file.name.split('.');
                arrname[arrname.length - 1] = "webp";
                let base_name = arrname.slice(0, -1).join('.');
                let new_name = `${base_name}_${idioma_id}.webp`;
                const new_file = new File([file], new_name,
                {
                    type: "image/webp",
                    lastModified: file.lastModified
                });
                form_data.append('myFile', new_file);
                const response = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload_proyecto/`, form_data, { headers: { 'Content-Type': 'multipart/form-data' } });
                if(response.data.response === "success")
                {
                    const hash_imagen = response.data.data.filename;
                    this.actualizar_contenido_traducido(seccion, idioma_id, 'contenido', hash_imagen);
                    // Actualizar vista previa
                    const imagen_preview = document.getElementById(`img-${seccion.ID}-${idioma_id}`);
                    if(imagen_preview)
                    {
                        imagen_preview.style.backgroundImage = `url('${GLOBAL_APISERVER}/public/repository/get/${hash_imagen}')`;
                    }
                }
                else
                {
                    throw new Error(`Error al subir imagen para idioma ${idioma_id}: ${response.data.message}`);
                }
            }
            catch (error)
            {
                console.error(`Error al subir imagen para idioma ${idioma_id}:`, error);
                throw error;
            }
        },
        /**
         * Obtiene la URL de la imagen para mostrar en la vista previa
         * @param {Object} seccion
         * @param {string} idioma_id
         * @returns {string}
         */
        obtener_url_imagen_preview(seccion, idioma_id)
        {
            const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
            if(contenido && contenido.contenido)
            {
                return `${GLOBAL_APISERVER}/public/repository/get/${contenido.contenido}`;
            }
            return 'assets/media/clever/no-image.png';
        },
        /**
         * Maneja el cambio de imagen y actualiza la vista previa
         * @param {Event} event
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        manejar_cambio_imagen(event, seccion, idioma_id)
        {
            const file = event.target.files[0];
            if(!file) return;
            // Validar tipo de archivo
            const tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/tiff'];
            if(!tipos_permitidos.includes(file.type))
            {
                toastr.error('Formato de imagen no soportado');
                event.target.value = '';
                return;
            }
            // Validar tamaño (50MB máximo)
            const max_size = 50 * 1024 * 1024;
            if(file.size > max_size)
            {
                toastr.error('La imagen es demasiado grande. Tamaño máximo: 50MB');
                event.target.value = '';
                return;
            }
            // Guardar el archivo para subir después
            this.guardar_archivo_temporal(seccion.ID, idioma_id, file);
            // Mostrar vista previa
            const reader = new FileReader();
            reader.onload = (e) =>
            {
                const imagen_wrapper = document.getElementById(`img-${seccion.ID}-${idioma_id}`);
                if(imagen_wrapper)
                {
                    imagen_wrapper.style.backgroundImage = `url('${e.target.result}')`;
                    imagen_wrapper.style.backgroundSize = 'cover';
                    imagen_wrapper.style.backgroundPosition = 'center';
                    imagen_wrapper.style.backgroundRepeat = 'no-repeat';
                }
            };
            reader.readAsDataURL(file);
            toastr.info(`Imagen seleccionada para ${this.obtener_nombre_idioma(idioma_id)}. Haz clic en "Subir todas" para procesar.`);
        },
        /**
         * Maneja el cambio de imagen y la sube inmediatamente
         * @param {Event} event
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        async manejar_cambio_imagen_temporal(event, seccion, idioma_id)
        {
            const file = event.target.files[0];
            if(!file)
            {
                return;
            }
            const tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/tiff'];
            if(!tipos_permitidos.includes(file.type))
            {
                toastr.error('Formato de imagen no soportado');
                event.target.value = '';
                return;
            }
            const max_size = 50 * 1024 * 1024;
            if(!file.size > max_size)
            {
                toastr.error('La imagen es demasiado grande. Tamaño máximo: 50MB');
                event.target.value = '';
                return;
            }
            // Mostrar estado de carga
            this.procesando = true;
            toastr.info(`Subiendo imagen para ${this.obtener_nombre_idioma(idioma_id)}...`);
            try
            {
                // Subir imagen inmediatamente
                await this.subir_imagen_individual(file, seccion, idioma_id);
                // Actualizar vista previa con la imagen subida
                const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
                if(contenido && contenido.contenido)
                {
                    const imagen_wrapper = document.getElementById(`img-${seccion.ID}-${idioma_id}`);
                    if(imagen_wrapper)
                    {
                        imagen_wrapper.style.backgroundImage = `url('${this.ruta_a_imagen(contenido.contenido)}')`;
                        imagen_wrapper.style.backgroundSize = 'cover';
                        imagen_wrapper.style.backgroundPosition = 'center';
                        imagen_wrapper.style.backgroundRepeat = 'no-repeat';
                    }
                }
                await this.guardar_seccion_automaticamente(seccion);
                toastr.success(`Imagen subida correctamente para ${this.obtener_nombre_idioma(idioma_id)}`);
            }
            catch (error)
            {
                console.error('Error al subir imagen:', error);
                toastr.error('Error al subir la imagen: ' + (error.message || 'Error desconocido'));
            }
            finally
            {
                this.procesando = false;
                event.target.value = '';
            }
        },
        /**
         * Aplica una preview específica a un wrapper de imagen
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @param {string} preview_url
         */
        aplicar_preview_imagen(seccion_id, idioma_id, preview_url)
        {
            const imagen_wrapper = document.getElementById(`img-${seccion_id}-${idioma_id}`);
            if(imagen_wrapper)
            {
                imagen_wrapper.style.backgroundImage = `url('${preview_url}')`;
                imagen_wrapper.style.backgroundSize = 'cover';
                imagen_wrapper.style.backgroundPosition = 'center';
                imagen_wrapper.style.backgroundRepeat = 'no-repeat';
            }
        },
        /**
         * Remueve imagen temporal y guarda la sección
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        async remover_imagen_temporal(seccion, idioma_id)
        {
            this.procesando = true;
            try
            {
                // Limpiar archivo pendiente
                if(this.archivo_pendiente_por_idioma(seccion.ID, idioma_id))
                {
                    if(this.archivos_pendientes[seccion.ID])
                    {
                        delete this.archivos_pendientes[seccion.ID][idioma_id];
                        if(Object.keys(this.archivos_pendientes[seccion.ID]).length === 0)
                        {
                            delete this.archivos_pendientes[seccion.ID];
                        }
                    }
                }
                else
                {
                    // Si es imagen ya subida, limpiar contenido
                    this.actualizar_contenido_traducido(seccion, idioma_id, 'contenido', '');
                    // Guardar la sección automáticamente
                    await this.guardar_seccion_automaticamente(seccion);
                }
                // Limpiar preview temporal específica
                if(this.previews_temporales[seccion.ID] && this.previews_temporales[seccion.ID][idioma_id])
                {
                    this.$delete(this.previews_temporales[seccion.ID], idioma_id);
                    if(Object.keys(this.previews_temporales[seccion.ID]).length === 0)
                    {
                        this.$delete(this.previews_temporales, seccion.ID);
                    }
                }
                // Restablecer vista previa
                const imagen_wrapper = document.getElementById(`img-${seccion.ID}-${idioma_id}`);
                if(imagen_wrapper)
                {
                    imagen_wrapper.style.backgroundImage = 'url("assets/media/clever/no-image.png")';
                    imagen_wrapper.style.backgroundSize = 'contain';
                    imagen_wrapper.style.backgroundPosition = 'center';
                    imagen_wrapper.style.backgroundRepeat = 'no-repeat';
                }
                // Limpiar input file específico
                const input_file = document.getElementById(`input-file-${seccion.ID}-${idioma_id}`);
                if(input_file)
                {
                    input_file.value = '';
                }
                toastr.success(`Imagen removida y sección guardada para ${this.obtener_nombre_idioma(idioma_id)}`);
            }
            catch (error)
            {
                console.error('Error al remover imagen:', error);
                toastr.error('Error al remover imagen: ' + (error.message || 'Error desconocido'));
            }
            finally
            {
                this.procesando = false;
            }
        },
        /**
         * Remueve el video de una sección para un idioma específico y guarda automáticamente
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        remover_video(seccion, idioma_id)
        {
            // Confirmar acción
            Swal.fire(
            {
                title: '¿Remover video?',
                text: `¿Estás seguro de que quieres remover el video para ${this.obtener_nombre_idioma(idioma_id)}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, remover',
                cancelButtonText: 'Cancelar'
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    this.procesando = true;
                    try
                    {
                        // Limpiar el contenido traducido
                        this.actualizar_contenido_traducido(seccion, idioma_id, 'contenido', '');
                        // Guardar la sección automáticamente
                        await this.guardar_seccion_automaticamente(seccion);
                        // Actualizar vista previa
                        this.actualizar_contenedor_video(seccion, idioma_id);
                        // Limpiar el input file
                        const input_file = document.getElementById(`input-video-pro-${seccion.ID}-${idioma_id}`);
                        if(input_file)
                        {
                            input_file.value = '';
                        }
                        // Remover de archivos pendientes
                        if(this.archivos_pendientes &&
                            this.archivos_pendientes[seccion.ID] &&
                            this.archivos_pendientes[seccion.ID][idioma_id])
                        {
                            delete this.archivos_pendientes[seccion.ID][idioma_id];
                        }
                        toastr.success(`Video removido y sección guardada para ${this.obtener_nombre_idioma(idioma_id)}`);
                    }
                    catch (error)
                    {
                        console.error('Error al remover video:', error);
                        toastr.error('Error al remover video: ' + (error.message || 'Error desconocido'));
                    }
                    finally
                    {
                        this.procesando = false;
                    }
                }
            });
        },
        /**
         * Verifica si hay archivos pendientes por idioma para una sección
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @returns {boolean}
         */
        archivo_pendiente_por_idioma(seccion_id, idioma_id)
        {
            return this.archivos_pendientes &&
                this.archivos_pendientes[seccion_id] &&
                this.archivos_pendientes[seccion_id][idioma_id] instanceof File;
        },
        /**
         * Verifica si una sección tiene archivos pendientes
         * @param {number} seccion_id
         * @returns {boolean}
         */
        tiene_archivos_pendientes(seccion_id)
        {
            if(!this.archivos_pendientes || !this.archivos_pendientes[seccion_id])
            {
                return false;
            }
            return Object.values(this.archivos_pendientes[seccion_id])
                .some(file => file instanceof File);
        },
        /**
         * Cuenta los archivos pendientes de una sección
         * @param {number} seccion_id
         * @returns {number}
         */
        contar_archivos_pendientes(seccion_id)
        {
            if(!this.archivos_pendientes || !this.archivos_pendientes[seccion_id])
            {
                return 0;
            }
            return Object.values(this.archivos_pendientes[seccion_id])
                .filter(file => file instanceof File).length;
        },
        /**
         * Obtiene la clase CSS según el estado de la imagen
         * @param {Object} seccion
         * @param {string} idioma_id
         * @returns {string}
         */
        obtener_clase_estado_imagen(seccion, idioma_id)
        {
            if(this.archivo_pendiente_por_idioma(seccion.ID, idioma_id))
            {
                return 'badge-warning';
            }
            else if(this.obtener_contenido_traducido(seccion, idioma_id).contenido)
            {
                return 'badge-success';
            }
            else
            {
                return 'badge-secondary';
            }
        },
        /**
         * Sube todas las imágenes pendientes de una sección
         * @param {Object} seccion
         */
        async subir_todas_imagenes_pendientes(seccion)
        {
            if(!this.archivos_pendientes || !this.archivos_pendientes[seccion.ID])
            {
                toastr.warning('No hay imágenes pendientes para subir');
                return;
            }
            this.procesando = true;
            this.progreso_subida = 0;
            this.progreso_texto = 'Preparando subida...';
            const archivos_seccion = this.archivos_pendientes[seccion.ID];
            const archivos_para_subir = [];
            // Sacar todos los archivos pendientes
            for(const idioma_id in archivos_seccion)
            {
                const file = archivos_seccion[idioma_id];
                if(file instanceof File)
                {
                    archivos_para_subir.push(
                    {
                        file,
                        idioma_id,
                        seccion
                    });
                }
            }
            const total_archivos = archivos_para_subir.length;
            let archivos_procesados = 0;
            try
            {
                // Procesar archivos uno por uno para mostrar progreso
                for(const
                    {
                        file,
                        idioma_id,
                        seccion
                    }
                    of archivos_para_subir)
                {
                    this.progreso_texto = `Subiendo imagen para ${this.obtener_nombre_idioma(idioma_id)}...`;
                    await this.subir_imagen_individual(file, seccion, idioma_id);
                    archivos_procesados++;
                    this.progreso_subida = (archivos_procesados / total_archivos) * 100;
                }
                // Limpiar archivos pendientes
                delete this.archivos_pendientes[seccion.ID];
                this.progreso_texto = 'Todas las imágenes subidas correctamente';
                toastr.success(`${total_archivos} imagen(es) subida(s) correctamente`);
                // Resetear progreso después de un momento
                setTimeout(() =>
                {
                    this.progreso_subida = 0;
                    this.progreso_texto = '';
                }, 3000);
            }
            catch (error)
            {
                console.error('Error al subir imágenes:', error);
                toastr.error('Error al subir algunas imágenes: ' + error.message);
            }
            finally
            {
                this.procesando = false;
            }
        },
        /**
         * Guarda el archivo temporalmente para procesarlo al guardar
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @param {File} file
         */
        guardar_archivo_temporal(seccion_id, idioma_id, file)
        {
            if(!this.archivos_pendientes)
            {
                this.archivos_pendientes = {};
            }
            if(!this.archivos_pendientes[seccion_id])
            {
                this.archivos_pendientes[seccion_id] = {};
            }
            // Guardar el archivo con referencia específica al idioma
            this.archivos_pendientes[seccion_id][idioma_id] = file;
        },
        /**
         * Obtiene el estilo de la imagen para mostrar la vista previa
         * @param {Object} seccion
         * @param {string} idioma_id
         * @returns {Object}
         */
        obtener_estilo_imagen(seccion, idioma_id)
        {
            const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
            if(contenido && contenido.contenido)
            {
                return {
                    'background-image': `url('${this.ruta_a_imagen(contenido.contenido)}')`,
                    'background-size': 'cover',
                    'background-position': 'center',
                    'background-repeat': 'no-repeat'
                };
            }
            return {
                'background-image': 'url("assets/media/clever/no-image.png")',
                'background-size': 'contain',
                'background-position': 'center',
                'background-repeat': 'no-repeat'
            };
        },
        /**
         * Inicializa las vistas previas de imágenes después de cargar el proyecto
         * @param {Object} seccion
         * @return {void}
         */
        inicializar_vistas_previas_imagenes(seccion)
        {
            if(seccion.TIPO !== 'imagen') return;
            this.$nextTick(() =>
            {
                this.idiomas_mapeados.forEach(idioma =>
                {
                    const imagen_wrapper = document.getElementById(`img-${seccion.ID}-${idioma.ID}`);
                    if(imagen_wrapper)
                    {
                        const contenido = this.obtener_contenido_traducido(seccion, idioma.ID);
                        if(contenido && contenido.contenido)
                        {
                            imagen_wrapper.style.backgroundImage = `url('${this.ruta_a_imagen(contenido.contenido)}')`;
                            imagen_wrapper.style.backgroundSize = 'cover';
                        }
                        else
                        {
                            imagen_wrapper.style.backgroundImage = 'url("assets/media/clever/no-image.png")';
                            imagen_wrapper.style.backgroundSize = 'contain';
                        }
                        imagen_wrapper.style.backgroundPosition = 'center';
                        imagen_wrapper.style.backgroundRepeat = 'no-repeat';
                    }
                });
            });
        },
        /**
         * Remueve la imagen de una sección para un idioma específico
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        remover_imagen(seccion, idioma_id)
        {
            // Limpiar el contenido traducido
            this.actualizar_contenido_traducido(seccion, idioma_id, 'contenido', '');
            // Restablecer la vista previa
            const imagen_wrapper = document.getElementById(`img-${seccion.ID}-${idioma_id}`);
            if(imagen_wrapper)
            {
                imagen_wrapper.style.backgroundImage = 'url("assets/media/clever/no-image.png")';
                imagen_wrapper.style.backgroundSize = 'contain';
                imagen_wrapper.style.backgroundPosition = 'center';
                imagen_wrapper.style.backgroundRepeat = 'no-repeat';
            }
            // Limpiar el input file
            const input_file = document.getElementById(`img-${seccion.ID}-${idioma_id}`);
            if(input_file)
            {
                input_file.value = '';
            }
            // Remover de archivos pendientes
            if(this.archivos_pendientes &&
                this.archivos_pendientes[seccion.ID] &&
                this.archivos_pendientes[seccion.ID][idioma_id])
            {
                delete this.archivos_pendientes[seccion.ID][idioma_id];
            }
            toastr.success('Imagen removida correctamente');
        },
        /**
         * Marca un archivo como pendiente para subir
         * @param {number} seccion_id
         * @param {string} idioma_id
         */
        marcar_archivo_pendiente(seccion_id, idioma_id)
        {
            if(!this.archivos_pendientes)
            {
                this.archivos_pendientes = {};
            }
            if(!this.archivos_pendientes[seccion_id])
            {
                this.archivos_pendientes[seccion_id] = {};
            }
            this.archivos_pendientes[seccion_id][idioma_id] = true;
        },
        /**
         * Actualiza la vista previa de imagen al cambiar de tab (con debugs)
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        actualizar_vista_previa_imagen(seccion, idioma_id)
        {
            const imagen_wrapper = document.getElementById(`img-${seccion.ID}-${idioma_id}`);
            if(!imagen_wrapper)
            {
                return;
            }
            // Verificar preview temporal específico para este idioma
            if(this.previews_temporales[seccion.ID] &&
                this.previews_temporales[seccion.ID][idioma_id] &&
                this.previews_temporales[seccion.ID][idioma_id].url)
            {
                const preview_data = this.previews_temporales[seccion.ID][idioma_id];
                this.aplicar_preview_imagen(seccion.ID, idioma_id, preview_data.url);
                return;
            }
            // Verificar contenido guardado en servidor
            const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
            if(contenido && contenido.contenido)
            {
                imagen_wrapper.style.backgroundImage = `url('${this.ruta_a_imagen(contenido.contenido)}')`;
                imagen_wrapper.style.backgroundSize = 'cover';
                imagen_wrapper.style.backgroundPosition = 'center';
                imagen_wrapper.style.backgroundRepeat = 'no-repeat';
                return;
            }
            // Imagen por defecto
            imagen_wrapper.style.backgroundImage = 'url("assets/media/clever/no-image.png")';
            imagen_wrapper.style.backgroundSize = 'contain';
            imagen_wrapper.style.backgroundPosition = 'center';
            imagen_wrapper.style.backgroundRepeat = 'no-repeat';
        },
        // ===== [ VIDEOS ] ======
        /**
         * Maneja el cambio de video y lo sube inmediatamente
         * @param {Event} event
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        async manejar_cambio_video(event, seccion, idioma_id)
        {
            const file = event.target.files[0];
            if(!file) return;
            // ToDo: Si se quieren agregar más tipos de video, actualizar la lista
            const tipos_permitidos = ['video/mp4', 'video/avi', 'video/mov', 'video/webm'];
            if(!tipos_permitidos.includes(file.type))
            {
                toastr.error('Formato de video no soportado. Use: MP4, AVI, MOV, WebM');
                event.target.value = '';
                return;
            }
            // Validar tamaño (800MB máximo)
            const max_size = 800 * 1024 * 1024; // 800MB en bytes
            if(file.size > max_size)
            {
                toastr.error('El archivo es demasiado grande. Tamaño máximo: 800MB');
                event.target.value = '';
                return;
            }
            // Mostrar estado de carga
            this.procesando = true;
            toastr.info(`Subiendo video para ${this.obtener_nombre_idioma(idioma_id)}...`);
            // Mostrar preview de carga mientras sube
            const video_wrapper = document.getElementById(`video-${seccion.ID}-${idioma_id}`);
            if(video_wrapper)
            {
                video_wrapper.innerHTML = `
        <div class="video-preview-container-pro">
            <div class="video-wrapper d-flex justify-content-center align-items-center" style="min-height: 200px;">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Subiendo...</span>
                    </div>
                    <p class="mt-2">Subiendo video...</p>
                </div>
            </div>
        </div>
    `;
            }
            try
            {
                // Subir video inmediatamente
                await this.subir_video_individual(file, seccion, idioma_id);
                // Actualizar vista previa con el video subido
                const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
                if(contenido && contenido.contenido)
                {
                    this.mostrar_video_existente(video_wrapper, contenido.contenido);
                }
                await this.guardar_seccion_automaticamente(seccion);
                toastr.success(`Video subido correctamente para ${this.obtener_nombre_idioma(idioma_id)}`);
            }
            catch (error)
            {
                console.error('Error al subir video:', error);
                toastr.error('Error al subir el video: ' + (error.message || 'Error desconocido'));
                // Restaurar zona de subida en caso de error
                this.mostrar_zona_subida_video(video_wrapper, seccion.ID, idioma_id);
            }
            finally
            {
                this.procesando = false;
                event.target.value = '';
            }
        },
        /**
         * Guarda el archivo de video temporalmente para procesarlo al guardar
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @param {File} file
         */
        guardar_archivo_video_temporal(seccion_id, idioma_id, file)
        {
            if(!this.archivos_pendientes)
            {
                this.archivos_pendientes = {};
            }
            if(!this.archivos_pendientes[seccion_id])
            {
                this.archivos_pendientes[seccion_id] = {};
            }
            this.archivos_pendientes[seccion_id][idioma_id] = file;
        },
        /**
         * Procesa los videos pendientes por idioma para una sección
         * @param {Object} seccion
         */
        async procesar_videos_por_idioma(seccion)
        {
            if(!this.archivos_pendientes || !this.archivos_pendientes[seccion.ID])
            {
                return;
            }
            const promesas_subida = [];
            const archivos_seccion = this.archivos_pendientes[seccion.ID];
            for(const idioma_id in archivos_seccion)
            {
                const file = archivos_seccion[idioma_id];
                if(file instanceof File)
                {
                    const promesa = this.subir_video_individual(file, seccion, idioma_id);
                    promesas_subida.push(promesa);
                }
            }
            if(promesas_subida.length > 0)
            {
                await Promise.all(promesas_subida);
                delete this.archivos_pendientes[seccion.ID];
            }
        },
        /**
         * Sube un video individual y actualiza el contenido
         * @param {File} file
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        async subir_video_individual(file, seccion, idioma_id)
        {
            try
            {
                const form_data = new FormData();
                let arrname = file.name.split('.');
                let extension = arrname[arrname.length - 1];
                let base_name = arrname.slice(0, -1).join('.');
                let new_name = `${base_name}_${idioma_id}.${extension}`;
                const new_file = new File([file], new_name,
                {
                    type: file.type,
                    lastModified: file.lastModified
                });
                form_data.append('myFile', new_file);
                const response = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload_proyecto/`, form_data, { headers: { 'Content-Type': 'multipart/form-data' } });
                if(response.data.response === "success")
                {
                    const hash_video = response.data.data.filename;
                    this.actualizar_contenido_traducido(seccion, idioma_id, 'contenido', hash_video);
                    // Actualizar vista previa
                    this.actualizar_vista_previa_video(seccion, idioma_id, hash_video);
                    toastr.success(`Video subido correctamente para ${this.obtener_nombre_idioma(idioma_id)}`);
                }
                else
                {
                    throw new Error(`Error al subir video para idioma ${idioma_id}: ${response.data.message}`);
                }
            }
            catch (error)
            {
                console.error(`Error al subir video para idioma ${idioma_id}:`, error);
                throw error;
            }
        },
        /**
         * Actualiza la vista previa del video después de subirlo
         * @param {Object} seccion
         * @param {string} idioma_id
         * @param {string} hash_video
         */
        actualizar_vista_previa_video(seccion, idioma_id, hash_video)
        {
            const video_wrapper = document.getElementById(`video-${seccion.ID}-${idioma_id}`);
            if(video_wrapper)
            {
                this.mostrar_video_existente(video_wrapper, hash_video);
            }
        },
        /**
         * Remueve el video de una sección para un idioma específico y guarda automáticamente
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        remover_video(seccion, idioma_id)
        {
            Swal.fire(
            {
                title: '¿Remover video?',
                text: `¿Estás seguro de que quieres remover el video para ${this.obtener_nombre_idioma(idioma_id)}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, remover',
                cancelButtonText: 'Cancelar'
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    this.procesando = true;
                    try
                    {
                        // Limpiar el contenido traducido
                        this.actualizar_contenido_traducido(seccion, idioma_id, 'contenido', '');
                        // Guardar la sección automáticamente
                        await this.guardar_seccion_automaticamente(seccion);
                        // Actualizar vista previa
                        this.actualizar_contenedor_video(seccion, idioma_id);
                        // Limpiar el input file
                        const input_file = document.getElementById(`input-video-pro-${seccion.ID}-${idioma_id}`);
                        if(input_file)
                        {
                            input_file.value = '';
                        }
                        // Remover de archivos pendientes
                        if(this.archivos_pendientes &&
                            this.archivos_pendientes[seccion.ID] &&
                            this.archivos_pendientes[seccion.ID][idioma_id])
                        {
                            delete this.archivos_pendientes[seccion.ID][idioma_id];
                        }
                        toastr.success(`Video removido y sección guardada para ${this.obtener_nombre_idioma(idioma_id)}`);
                    }
                    catch (error)
                    {
                        console.error('Error al remover video:', error);
                        toastr.error('Error al remover video: ' + (error.message || 'Error desconocido'));
                    }
                    finally
                    {
                        this.procesando = false;
                    }
                }
            });
        },
        /**
         * Inicializa las vistas previas de videos después de cargar el proyecto
         * @param {Object} seccion
         * @return {void}
         */
        inicializar_vistas_previas_videos(seccion)
        {
            if(seccion.TIPO !== 'video') return;
            this.$nextTick(() =>
            {
                this.idiomas_mapeados.forEach(idioma =>
                {
                    this.actualizar_contenedor_video(seccion, idioma.ID);
                    this.actualizar_contenedor_preview(seccion, idioma.ID);
                });
            });
        },
        /**
         * Actualiza el contenedor de video según tenga o no contenido
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        actualizar_contenedor_video(seccion, idioma_id)
        {
            this.$nextTick(() =>
            {
                const video_wrapper = document.getElementById(`video-${seccion.ID}-${idioma_id}`);
                if(!video_wrapper) return;
                const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
                if(contenido && contenido.contenido)
                {
                    // Mostrar video existente
                    this.mostrar_video_existente(video_wrapper, contenido.contenido);
                }
                else
                {
                    // Mostrar zona de subida
                    this.mostrar_zona_subida_video(video_wrapper, seccion.ID, idioma_id);
                }
                
                // También actualizar el contenedor de preview
                this.actualizar_contenedor_preview(seccion, idioma_id);
            });
        },
        /**
         * Muestra el video existente en el contenedor
         * @param {HTMLElement} container
         * @param {string} hash_video
         */
        mostrar_video_existente(container, hash_video)
        {
            container.innerHTML = `
                <div class="video-preview-container-pro">
                    <div class="video-wrapper">
                        <video class="video-preview-pro" controls>
                            <source src="${this.ruta_a_video(hash_video)}" type="video/mp4">
                            Tu navegador no soporta el elemento video.
                        </video>
                    </div>
                    <div class="video-actions-pro">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="app.cambiar_video_existente('${container.id}')">
                            <i class="fas fa-exchange-alt mr-1"></i>
                            Cambiar video
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="app.remover_video_desde_container('${container.id}')">
                            <i class="fas fa-trash mr-1"></i>
                            Remover
                        </button>
                    </div>
                </div>
            `;
        },
        /**
         * Muestra la zona de subida de video
         * @param {HTMLElement} container
         * @param {number} seccion_id
         * @param {string} idioma_id
         */
        mostrar_zona_subida_video(container, seccion_id, idioma_id)
        {
            container.innerHTML = `
            <div class="video-dropzone-pro" onclick="document.getElementById('input-video-pro-${seccion_id}-${idioma_id}').click()">
                <div class="upload-icon-container">
                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                </div>
                <h6 class="upload-title">Seleccionar archivo de video</h6>
                <p class="upload-subtitle">Arrastra el archivo aquí o haz clic para explorar</p>
                <div class="upload-formats">
                    <span class="format-tag">MP4</span>
                    <span class="format-tag">WebM</span>
                    <span class="format-tag">MOV</span>
                    <span class="format-tag">AVI</span>
                </div>
            </div>
        `;
        },
        /**
         * Cambia video desde un contenedor existente
         * @param {string} container_id
         */
        cambiar_video_existente(container_id)
        {
            // Extraer seccion_id e idioma_id del container_id
            const match = container_id.match(/video-(\d+)-(.+)/);
            if(match)
            {
                const seccion_id = match[1];
                const idioma_id = match[2];
                const input_file = document.getElementById(`input-video-pro-${seccion_id}-${idioma_id}`);
                if(input_file)
                {
                    input_file.click();
                }
            }
        },
        /**
         * Remueve video desde un contenedor
         * @param {string} container_id
         */
        remover_video_desde_container(container_id)
        {
            // Extraer seccion_id e idioma_id del container_id
            const match = container_id.match(/video-(\d+)-(.+)/);
            if(match)
            {
                const seccion_id = match[1];
                const idioma_id = match[2];
                const seccion = this.proyecto.SECCIONES.find(s => s.ID == seccion_id);
                if(seccion)
                {
                    this.remover_video(seccion, idioma_id);
                }
            }
        },
        /**
         * Obtiene la ruta del video
         * @param {string} video
         * @returns {string}
         */
        ruta_a_video(video)
        {
            return video ? `${GLOBAL_PUBLIC_REPO}/proyectos/${video}` : 'assets/media/clever/no-image.png';
        },
        /**
         * Permite cambiar el video (abrir el selector de archivos)
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        cambiar_video(seccion, idioma_id)
        {
            const input_file = document.getElementById(`input-video-pro-${seccion.ID}-${idioma_id}`);
            if(input_file)
            {
                input_file.click();
            }
        },

        // ===== [ PREVIEW DE VIDEO ] ======
        /**
         * COMENTADO: Maneja el cambio de archivo de preview y lo sube inmediatamente
         * Esta función ya no se usa, se reemplazó con input de enlace de texto
         * @param {Event} event
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        async manejar_cambio_preview(event, seccion, idioma_id)
        {
            // COMENTADO: Esta función ya no se usa
            console.log('FUNCIÓN COMENTADA: manejar_cambio_preview ya no se usa');
            return;
            
            /* CÓDIGO COMENTADO - YA NO SE USA SUBIDA DE ARCHIVOS
            console.log('manejar_cambio_preview ejecutado:', {seccion_id: seccion.ID, idioma_id, file: event.target.files[0]});
            const file = event.target.files[0];
            if(!file) return;

            const tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/avi', 'video/mov', 'video/webm'];
            if(!tipos_permitidos.includes(file.type))
            {
                toastr.error('Formato de preview no soportado. Use: JPG, PNG, GIF, WebP, MP4, AVI, MOV, WebM');
                event.target.value = '';
                return;
            }

            const max_size = file.type.startsWith('image/') ? 100 * 1024 * 1024 : 100 * 1024 * 1024;
            if(file.size > max_size)
            {
                toastr.error('El archivo de preview es demasiado grande. Tamaño máximo: 100MB');
                event.target.value = '';
                return;
            }

            this.procesando = true;
            toastr.info(`Subiendo preview para ${this.obtener_nombre_idioma(idioma_id)}...`);

            try
            {
                await this.subir_preview_individual(file, seccion, idioma_id);
                
                const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
                if(contenido && contenido.preview)
                {
                    this.actualizar_vista_previa_preview(seccion, idioma_id, contenido.preview);
                }
                
                await this.guardar_seccion_automaticamente(seccion);
                toastr.success(`Preview subido correctamente para ${this.obtener_nombre_idioma(idioma_id)}`);
            }
            catch (error)
            {
                console.error('Error al subir preview:', error);
                toastr.error('Error al subir el preview: ' + (error.message || 'Error desconocido'));
            }
            finally
            {
                this.procesando = false;
                event.target.value = '';
            }
            */
        },

        /**
         * COMENTADO: Sube un archivo de preview individual
         * Esta función ya no se usa, se reemplazó con input de enlace de texto
         */
        async subir_preview_individual(file, seccion, idioma_id)
        {
            // COMENTADO: Esta función ya no se usa
            console.log('FUNCIÓN COMENTADA: subir_preview_individual ya no se usa');
            return;
            
            /* CÓDIGO COMENTADO - YA NO SE USA SUBIDA DE ARCHIVOS
            try
            {
                const form_data = new FormData();
                
                let arrname = file.name.split('.');
                let extension = arrname[arrname.length - 1];
                
                if(file.type.startsWith('image/'))
                {
                    extension = 'webp';
                }
                
                let base_name = arrname.slice(0, -1).join('.');
                let new_name = `${base_name}_preview_${idioma_id}.${extension}`;
                
                let new_file_type = file.type;
                if(file.type.startsWith('image/'))
                {
                    new_file_type = 'image/webp';
                }
                else if(file.type === 'video/webm' || extension === 'webm')
                {
                    new_file_type = 'video/webm';
                }
                
                const new_file = new File([file], new_name,
                {
                    type: new_file_type,
                    lastModified: file.lastModified
                });
                
                form_data.append('myFile', new_file);
                
                const response = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload_proyecto/`, form_data, { 
                    headers: { 'Content-Type': 'multipart/form-data' } 
                });
                
                if(response.data.response === "success")
                {
                    const hash_preview = response.data.data.filename;
                    this.actualizar_contenido_traducido(seccion, idioma_id, 'preview', hash_preview);
                }
                else
                {
                    throw new Error(`Error al subir preview para idioma ${idioma_id}: ${response.data.message}`);
                }
            }
            catch (error)
            {
                console.error(`Error al subir preview para idioma ${idioma_id}:`, error);
                throw error;
            }
            */
        },

        actualizar_vista_previa_preview(seccion, idioma_id, hash_preview)
        {
            const preview_wrapper = document.getElementById(`preview-${seccion.ID}-${idioma_id}`);
            if(preview_wrapper)
            {
                this.mostrar_preview_existente(preview_wrapper, hash_preview);
            }
        },

        mostrar_preview_existente(container, hash_preview)
        {
            const es_video = /\.(mp4|avi|mov|wmv|flv|webm|mkv)$/i.test(hash_preview);
            
            if(es_video)
            {
                const extension = hash_preview.split('.').pop().toLowerCase();
                let video_type = 'video/mp4';
                
                switch(extension)
                {
                    case 'webm':
                        video_type = 'video/webm';
                        break;
                    case 'avi':
                        video_type = 'video/avi';
                        break;
                    case 'mov':
                        video_type = 'video/quicktime';
                        break;
                    case 'wmv':
                        video_type = 'video/x-ms-wmv';
                        break;
                    case 'flv':
                        video_type = 'video/x-flv';
                        break;
                    case 'mkv':
                        video_type = 'video/x-matroska';
                        break;
                    default:
                        video_type = 'video/mp4';
                }
                
                container.innerHTML = `
                    <div class="preview-container-pro">
                        <div class="preview-wrapper">
                            <video class="preview-video-pro" controls muted>
                                <source src="${this.ruta_a_preview(hash_preview)}" type="${video_type}">
                                Tu navegador no soporta el elemento video.
                            </video>
                        </div>
                        <div class="preview-actions-pro">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="app.cambiar_preview_existente('${container.id}')">
                                <i class="fas fa-exchange-alt mr-1"></i>
                                Cambiar preview
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="app.remover_preview_desde_container('${container.id}')">
                                <i class="fas fa-trash mr-1"></i>
                                Remover
                            </button>
                        </div>
                    </div>
                `;
            }
            else
            {
                container.innerHTML = `
                    <div class="preview-container-pro">
                        <div class="preview-wrapper">
                            <img class="preview-image-pro" src="${this.ruta_a_preview(hash_preview)}" alt="Preview">
                        </div>
                        <div class="preview-actions-pro">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="app.cambiar_preview_existente('${container.id}')">
                                <i class="fas fa-exchange-alt mr-1"></i>
                                Cambiar preview
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="app.remover_preview_desde_container('${container.id}')">
                                <i class="fas fa-trash mr-1"></i>
                                Remover
                            </button>
                        </div>
                    </div>
                `;
            }
        },

        mostrar_zona_subida_preview(container, seccion_id, idioma_id)
        {
            container.innerHTML = `
                <div class="preview-dropzone-pro" onclick="document.getElementById('input-preview-${seccion_id}-${idioma_id}').click()">
                    <div class="upload-icon-container">
                        <i class="fas fa-image upload-icon"></i>
                    </div>
                    <h6 class="upload-title">Seleccionar preview</h6>
                    <p class="upload-subtitle">Imagen o video de menor tamaño</p>
                    <div class="upload-formats">
                        <span class="format-tag">JPG</span>
                        <span class="format-tag">PNG</span>
                        <span class="format-tag">WebP</span>
                        <span class="format-tag">MP4</span>
                        <span class="format-tag">WebM</span>
                        <span class="format-tag">AVI</span>
                    </div>
                </div>
            `;
        },

        cambiar_preview_existente(container_id)
        {
            const match = container_id.match(/preview-(\d+)-(.+)/);
            if(match)
            {
                const seccion_id = match[1];
                const idioma_id = match[2];
                const input_file = document.getElementById(`input-preview-${seccion_id}-${idioma_id}`);
                if(input_file)
                {
                    input_file.click();
                }
            }
        },

        remover_preview_desde_container(container_id)
        {
            const match = container_id.match(/preview-(\d+)-(.+)/);
            if(match)
            {
                const seccion_id = match[1];
                const idioma_id = match[2];
                const seccion = this.proyecto.SECCIONES.find(s => s.ID == seccion_id);
                if(seccion)
                {
                    this.remover_preview(seccion, idioma_id);
                }
            }
        },

        async remover_preview(seccion, idioma_id)
        {
            Swal.fire(
            {
                title: '¿Remover preview?',
                text: `¿Estás seguro de que quieres remover el preview para ${this.obtener_nombre_idioma(idioma_id)}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, remover',
                cancelButtonText: 'Cancelar'
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    this.procesando = true;
                    try
                    {
                        this.actualizar_contenido_traducido(seccion, idioma_id, 'preview', '');
                        await this.guardar_seccion_automaticamente(seccion);
                        this.actualizar_contenedor_preview(seccion, idioma_id);
                        
                        const input_file = document.getElementById(`input-preview-${seccion.ID}-${idioma_id}`);
                        if(input_file)
                        {
                            input_file.value = '';
                        }
                        toastr.success(`Preview removido y sección guardada para ${this.obtener_nombre_idioma(idioma_id)}`);
                    }
                    catch (error)
                    {
                        console.error('Error al remover preview:', error);
                        toastr.error('Error al remover preview: ' + (error.message || 'Error desconocido'));
                    }
                    finally
                    {
                        this.procesando = false;
                    }
                }
            });
        },

        actualizar_contenedor_preview(seccion, idioma_id)
        {
            console.log('actualizar_contenedor_preview ejecutado:', {seccion_id: seccion.ID, idioma_id});
            this.$nextTick(() =>
            {
                const preview_wrapper = document.getElementById(`preview-${seccion.ID}-${idioma_id}`);
                console.log('preview_wrapper encontrado:', preview_wrapper);
                if(!preview_wrapper) return;
                const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
                if(contenido && contenido.preview)
                {
                    this.mostrar_preview_existente(preview_wrapper, contenido.preview);
                }
                else
                {
                    this.mostrar_zona_subida_preview(preview_wrapper, seccion.ID, idioma_id);
                }
            });
        },

        ruta_a_preview(preview)
        {
            return preview ? `${GLOBAL_PUBLIC_REPO}/proyectos/${preview}` : 'assets/media/clever/no-image.png';
        },

        // ===== [ VIDEO MOBILE ] ======
        /**
         * COMENTADO: Maneja el cambio de archivo de video móvil y lo sube inmediatamente
         * Esta función ya no se usa, se reemplazó con input de enlace de texto
         * @param {Event} event
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        async manejar_cambio_video_mobile(event, seccion, idioma_id)
        {
            // COMENTADO: Esta función ya no se usa
            console.log('FUNCIÓN COMENTADA: manejar_cambio_video_mobile ya no se usa');
            return;
            
            /* CÓDIGO COMENTADO - YA NO SE USA SUBIDA DE ARCHIVOS
            const file = event.target.files[0];
            if(!file) return;

            const tipos_permitidos = ['video/mp4', 'video/avi', 'video/mov', 'video/webm'];
            if(!tipos_permitidos.includes(file.type))
            {
                toastr.error('Formato de video móvil no soportado. Use: MP4, AVI, MOV, WebM');
                event.target.value = '';
                return;
            }

            const max_size = 50 * 1024 * 1024; // 50MB para videos móviles
            if(file.size > max_size)
            {
                toastr.error('El archivo de video móvil es demasiado grande. Tamaño máximo: 50MB');
                event.target.value = '';
                return;
            }

            this.procesando = true;
            toastr.info(`Subiendo video móvil para ${this.obtener_nombre_idioma(idioma_id)}...`);

            try
            {
                await this.subir_video_mobile_individual(file, seccion, idioma_id);
                
                const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
                if(contenido && contenido.video_mobile)
                {
                    this.actualizar_vista_previa_video_mobile(seccion, idioma_id, contenido.video_mobile);
                }
                
                await this.guardar_seccion_automaticamente(seccion);
                toastr.success(`Video móvil subido correctamente para ${this.obtener_nombre_idioma(idioma_id)}`);
            }
            catch (error)
            {
                console.error('Error al subir video móvil:', error);
                toastr.error('Error al subir el video móvil: ' + (error.message || 'Error desconocido'));
            }
            finally
            {
                this.procesando = false;
                event.target.value = '';
            }
            */
        },

        /**
         * COMENTADO: Sube un archivo de video móvil individual
         * Esta función ya no se usa, se reemplazó con input de enlace de texto
         */
        async subir_video_mobile_individual(file, seccion, idioma_id)
        {
            // COMENTADO: Esta función ya no se usa
            console.log('FUNCIÓN COMENTADA: subir_video_mobile_individual ya no se usa');
            return;
            
            /* CÓDIGO COMENTADO - YA NO SE USA SUBIDA DE ARCHIVOS
            try
            {
                const form_data = new FormData();
                
                let arrname = file.name.split('.');
                let extension = arrname[arrname.length - 1];
                let base_name = arrname.slice(0, -1).join('.');
                let new_name = `${base_name}_mobile_${idioma_id}.${extension}`;
                
                const new_file = new File([file], new_name,
                {
                    type: file.type,
                    lastModified: file.lastModified
                });
                
                form_data.append('myFile', new_file);
                
                const response = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload_proyecto/`, form_data, { 
                    headers: { 'Content-Type': 'multipart/form-data' } 
                });
                
                if(response.data.response === "success")
                {
                    const hash_video_mobile = response.data.data.filename;
                    this.actualizar_contenido_traducido(seccion, idioma_id, 'video_mobile', hash_video_mobile);
                }
                else
                {
                    throw new Error(`Error al subir video móvil para idioma ${idioma_id}: ${response.data.message}`);
                }
            }
            catch (error)
            {
                console.error(`Error al subir video móvil para idioma ${idioma_id}:`, error);
                throw error;
            }
            */
        },

        actualizar_vista_previa_video_mobile(seccion, idioma_id, hash_video_mobile)
        {
            const video_mobile_wrapper = document.getElementById(`video-mobile-${seccion.ID}-${idioma_id}`);
            if(video_mobile_wrapper)
            {
                this.mostrar_video_mobile_existente(video_mobile_wrapper, hash_video_mobile);
            }
        },

        mostrar_video_mobile_existente(container, hash_video_mobile)
        {
            container.innerHTML = `
                <div class="video-mobile-container-pro">
                    <div class="video-mobile-wrapper">
                        <video class="video-mobile-pro" controls muted>
                            <source src="${this.ruta_a_video_mobile(hash_video_mobile)}" type="video/mp4">
                            Tu navegador no soporta el elemento video.
                        </video>
                    </div>
                    <div class="video-mobile-actions-pro">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="app.cambiar_video_mobile_existente('${container.id}')">
                            <i class="fas fa-exchange-alt mr-1"></i>
                            Cambiar video móvil
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="app.remover_video_mobile_desde_container('${container.id}')">
                            <i class="fas fa-trash mr-1"></i>
                            Remover
                        </button>
                    </div>
                </div>
            `;
        },

        mostrar_zona_subida_video_mobile(container, seccion_id, idioma_id)
        {
            container.innerHTML = `
                <div class="video-mobile-dropzone-pro" onclick="document.getElementById('input-video-mobile-${seccion_id}-${idioma_id}').click()">
                    <div class="upload-icon-container">
                        <i class="fas fa-mobile-alt upload-icon"></i>
                    </div>
                    <h6 class="upload-title">Seleccionar video móvil</h6>
                    <p class="upload-subtitle">Video optimizado para dispositivos móviles</p>
                    <div class="upload-formats">
                        <span class="format-tag">MP4</span>
                        <span class="format-tag">WebM</span>
                        <span class="format-tag">MOV</span>
                        <span class="format-tag">AVI</span>
                    </div>
                </div>
            `;
        },

        cambiar_video_mobile_existente(container_id)
        {
            const match = container_id.match(/video-mobile-(\d+)-(.+)/);
            if(match)
            {
                const seccion_id = match[1];
                const idioma_id = match[2];
                const input_file = document.getElementById(`input-video-mobile-${seccion_id}-${idioma_id}`);
                if(input_file)
                {
                    input_file.click();
                }
            }
        },

        remover_video_mobile_desde_container(container_id)
        {
            const match = container_id.match(/video-mobile-(\d+)-(.+)/);
            if(match)
            {
                const seccion_id = match[1];
                const idioma_id = match[2];
                const seccion = this.proyecto.SECCIONES.find(s => s.ID == seccion_id);
                if(seccion)
                {
                    this.remover_video_mobile(seccion, idioma_id);
                }
            }
        },

        async remover_video_mobile(seccion, idioma_id)
        {
            Swal.fire(
            {
                title: '¿Remover video móvil?',
                text: `¿Estás seguro de que quieres remover el video móvil para ${this.obtener_nombre_idioma(idioma_id)}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, remover',
                cancelButtonText: 'Cancelar'
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    this.procesando = true;
                    try
                    {
                        this.actualizar_contenido_traducido(seccion, idioma_id, 'video_mobile', '');
                        await this.guardar_seccion_automaticamente(seccion);
                        this.actualizar_contenedor_video_mobile(seccion, idioma_id);
                        
                        const input_file = document.getElementById(`input-video-mobile-${seccion.ID}-${idioma_id}`);
                        if(input_file)
                        {
                            input_file.value = '';
                        }
                        toastr.success(`Video móvil removido y sección guardada para ${this.obtener_nombre_idioma(idioma_id)}`);
                    }
                    catch (error)
                    {
                        console.error('Error al remover video móvil:', error);
                        toastr.error('Error al remover video móvil: ' + (error.message || 'Error desconocido'));
                    }
                    finally
                    {
                        this.procesando = false;
                    }
                }
            });
        },

        actualizar_contenedor_video_mobile(seccion, idioma_id)
        {
            this.$nextTick(() =>
            {
                const video_mobile_wrapper = document.getElementById(`video-mobile-${seccion.ID}-${idioma_id}`);
                if(!video_mobile_wrapper) return;
                const contenido = this.obtener_contenido_traducido(seccion, idioma_id);
                if(contenido && contenido.video_mobile)
                {
                    this.mostrar_video_mobile_existente(video_mobile_wrapper, contenido.video_mobile);
                }
                else
                {
                    this.mostrar_zona_subida_video_mobile(video_mobile_wrapper, seccion.ID, idioma_id);
                }
            });
        },

        ruta_a_video_mobile(video_mobile)
        {
            return video_mobile ? `${GLOBAL_PUBLIC_REPO}/proyectos/${video_mobile}` : 'assets/media/clever/no-image.png';
        },

        inicializar_vistas_previas_videos_mobile(seccion)
        {
            if(seccion.TIPO !== 'video') return;
            this.$nextTick(() =>
            {
                this.idiomas_mapeados.forEach(idioma =>
                {
                    this.actualizar_contenedor_video_mobile(seccion, idioma.ID);
                });
            });
        },
        /**
         * Inicializa el editor Quill para una sección específica
         * @param {Object} seccion
         * @param {string} idioma_id
         */
        inicializar_quill_editor(seccion, idioma_id)
        {
            if(seccion.TIPO !== 'texto') return;
            
            if(!idioma_id)
            {
                return;
            }
            
            this.inicializar_contenido_dispositivos(seccion);
            const editor_id = `quill-editor-${seccion.ID}-${idioma_id}`;
            const editor_element = document.getElementById(editor_id);
            if(!editor_element)
            {
                return;
            }
            const key = `${seccion.ID}-${idioma_id}`;
            if
            (this.quill_editores[seccion.ID] && this.quill_editores[seccion.ID][idioma_id])
            {
                const quill = this.quill_editores[seccion.ID][idioma_id];
                const dispositivo_actual = this.obtener_dispositivo_activo_seccion(seccion.ID);
                const contenido_actual = this.obtener_contenido_traducido_por_dispositivo(seccion, idioma_id, dispositivo_actual).contenido;
                
                if(quill.root.innerHTML !== contenido_actual)
                {
                    quill.root.innerHTML = contenido_actual || '';
                }
                return;
            }
            editor_element.innerHTML = '';
            const toolbar_anterior = editor_element.previousElementSibling;
            if 
            (toolbar_anterior && toolbar_anterior.classList.contains('ql-toolbar'))
            {
                toolbar_anterior.remove();
            }
            const Parchment = Quill.import('parchment');
            const SizeStyle = new Parchment.Attributor.Style('size', 'font-size', {
                scope: Parchment.Scope.INLINE,
                whitelist: null
            });
            Quill.register(SizeStyle, true);
            
            // Configuración del toolbar
            const toolbarOptions = [
                [{ 'size': ['4px','6px', '8px', '10px', '12px', '14px', '16px', '18px', '20px', '22px', '24px'] }],
                ['bold', 'italic', 'underline'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'align': [] }],
                ['clean']
            ];
            const quill = new Quill(`#${editor_id}`, {
                theme: 'snow',
                modules: {
                    toolbar: toolbarOptions
                },
                placeholder: 'Escribe el contenido aquí...'
            });
            const dispositivo_actual = this.obtener_dispositivo_activo_seccion(seccion.ID);
            let contenido_existente = this.obtener_contenido_dispositivo(seccion.ID, idioma_id, dispositivo_actual);
            if(!contenido_existente)
            {
                const contenido_traducido = this.obtener_contenido_traducido(seccion, idioma_id);
                if(dispositivo_actual === 'desktop')
                {
                    contenido_existente = contenido_traducido.contenido || '';
                }
                else
                {
                    contenido_existente = contenido_traducido.contenido_mobile || '';
                }
                if(contenido_existente)
                {
                    this.guardar_contenido_dispositivo(seccion.ID, idioma_id, dispositivo_actual, contenido_existente);
                }
            }
            // Cargar el contenido en el editor
            if(contenido_existente)
            {
                quill.root.innerHTML = contenido_existente;
            }
            if(!this.quill_editores[seccion.ID])
            {
                this.quill_editores[seccion.ID] = {};
            }
            this.quill_editores[seccion.ID][idioma_id] = quill;
            
            // Color picker y size input
            this.$nextTick(() => {
                const toolbar = editor_element.previousElementSibling;
                if(!toolbar) return;
                
                // Color picker para texto
                const colorButton = toolbar.querySelector('.ql-color');
                if(colorButton)
                {
                    this.agregar_color_picker_a_boton(colorButton, quill, 'color');
                }
                const backgroundButton = toolbar.querySelector('.ql-background');
                if (backgroundButton) {
                    this.agregar_color_picker_a_boton(backgroundButton, quill, 'background');
                }
                // Size input personalizado
                this.crear_size_input_personalizado(toolbar, quill);
            });
            
            // Listener para actualizar el contenido cuando cambie
            quill.on('text-change', (delta, oldDelta, source) => {
                if(source !== 'user') return;
                const html_content = quill.root.innerHTML;
                const dispositivo_actual = this.obtener_dispositivo_activo_seccion(seccion.ID);
                this.guardar_contenido_dispositivo(seccion.ID, idioma_id, dispositivo_actual, html_content);

            });

            // Listener para detectar el tamaño actual cuando cambia la selección
            quill.on('selection-change', (range, oldRange, source) => {
                if(range && range.length === 0)
                {
                    this.$nextTick(() => {
                        const toolbar = editor_element.previousElementSibling;
                        if(!toolbar) return;
                        
                        const sizeInput = toolbar.querySelector('.custom-size-input');
                        if(!sizeInput) return;
                        
                        const formats = quill.getFormat(range.index);
                        const currentSize = formats.size;
                        
                        if(currentSize)
                        {
                            const sizeValue = String(currentSize).replace('px', '').trim();
                            sizeInput.value = sizeValue;
                        }
                        else
                        {
                            sizeInput.value = '12';
                        }
                    });
                }
            });
        },
        /**
         * Inicializa todos los editores Quill de las secciones de texto
         */
        inicializar_todos_los_editores_quill() {
            this.$nextTick(() => {
                if(!this.idioma_default && this.idiomas_mapeados.length > 0)
                {
                    this.establecer_idioma_default();
                }
                
                this.proyecto.SECCIONES.forEach(seccion => {
                    if(seccion.TIPO === 'texto')
                    {
                        const idioma_activo = this.obtener_idioma_activo_seccion(seccion.ID);
                        if(idioma_activo)
                        {
                            this.inicializar_quill_editor(seccion, idioma_activo);
                        }
                        else if(this.idioma_default)
                        {
                            this.$set(this.idiomas_activos_por_seccion, seccion.ID, this.idioma_default);
                            this.inicializar_quill_editor(seccion, this.idioma_default);
                        }
                    }
                });
            });
        },

        cambiar_idioma(idioma_id, seccion_id = null)
        {
            const idioma = this.idiomas_mapeados.find(idioma => idioma.ID === idioma_id);
            if(!idioma) return;
            
            if(seccion_id)
            {
                this.$set(this.idiomas_activos_por_seccion, seccion_id, idioma.ID);
                const seccion = this.proyecto.SECCIONES.find(s => s.ID == seccion_id);
                
                if(seccion)
                {
                    this.$nextTick(() =>
                    {
                        if(seccion.TIPO === 'texto')
                        {
                            if(this.quill_editores[seccion.ID])
                            {
                                Object.keys(this.quill_editores[seccion.ID]).forEach(lang_id => {
                                    const editor_element = document.getElementById(`quill-editor-${seccion.ID}-${lang_id}`);
                                    if(editor_element)
                                    {
                                        editor_element.innerHTML = '';
                                    }
                                });
                                delete this.quill_editores[seccion.ID];
                            }
                            setTimeout(() => {
                                this.inicializar_quill_editor(seccion, idioma.ID);
                            }, 100);
                        }
                        // Para imágenes
                        if(seccion.TIPO === 'imagen')
                        {
                            this.actualizar_vista_previa_imagen(seccion, idioma.ID);
                        }
                        // Para videos
                        if(seccion.TIPO === 'video')
                        {
                            this.actualizar_contenedor_video(seccion, idioma.ID);
                            this.actualizar_contenedor_preview(seccion, idioma.ID);
                            this.actualizar_contenedor_video_mobile(seccion, idioma.ID);
                        }
                    });
                }
            }
            else
            {
                this.idioma_activo = idioma.ID;
            }
        },
        /**
         * Obtiene el contenido del editor Quill antes de guardar
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @returns {string}
         */
        obtener_contenido_quill(seccion_id, idioma_id)
        {
            if(!this.quill_editores[seccion_id] || !this.quill_editores[seccion_id][idioma_id])
            {
                return '';
            }
            
            const quill = this.quill_editores[seccion_id][idioma_id];
            return quill.root.innerHTML;
        },
        /**
         * Limpia un editor Quill específico
         * @param {number} seccion_id
         * @param {string} idioma_id
         */
        limpiar_editor_quill(seccion_id, idioma_id)
        {
            if(this.quill_editores[seccion_id] && this.quill_editores[seccion_id][idioma_id])
            {
                const editor_element = document.getElementById(`quill-editor-${seccion_id}-${idioma_id}`);
                if(editor_element)
                {
                    editor_element.innerHTML = '';
                }
                delete this.quill_editores[seccion_id][idioma_id];
            }
        },
        /**
         * Agrega un input color nativo a un botón de Quill manteniendo el icono original
         * @param {HTMLElement} button - El botón de Quill
         * @param {Object} quill - Instancia de Quill
         * @param {string} format - 'color' o 'background'
         */
        agregar_color_picker_a_boton(button, quill, format)
        {
            const pickerOptions = button.querySelector('.ql-picker-options');
            if(pickerOptions)
            {
                pickerOptions.style.display = 'none';
            }
            const colorInput = document.createElement('input');
            colorInput.type = 'color';
            colorInput.className = `hidden-color-picker-${format}`;
            colorInput.value = '#000000';
            colorInput.style.cssText = `
                position: absolute;
                opacity: 0;
                width: 0;
                height: 0;
                pointer-events: none;
            `;
            button.appendChild(colorInput);
            
            const actualizar_color_picker = () => {
                const selection = quill.getSelection();
                if(selection && selection.length > 0)
                {
                    const formats = quill.getFormat(selection);
                    if(formats[format])
                    {
                        const current_color = this.convertir_a_hex(formats[format]);
                        colorInput.value = current_color;
                        
                        const picker_label = button.querySelector('.ql-picker-label');
                        if(picker_label)
                        {
                            const stroke_attr = format === 'color' ? 'stroke' : 'fill';
                            const color_line = picker_label.querySelector(`[${stroke_attr}]`);
                            if(color_line)
                            {
                                color_line.setAttribute(stroke_attr, current_color);
                            }
                        }
                    }
                    else
                    {
                        colorInput.value = '#000000';
                        const picker_label = button.querySelector('.ql-picker-label');
                        if(picker_label)
                        {
                            const stroke_attr = format === 'color' ? 'stroke' : 'fill';
                            const color_line = picker_label.querySelector(`[${stroke_attr}]`);
                            if(color_line)
                            {
                                color_line.setAttribute(stroke_attr, '#000000');
                            }
                        }
                    }
                }
            };
            
            colorInput.addEventListener('input', (e) => {
                const color = e.target.value;
                quill.format(format, color);
                const picker_label = button.querySelector('.ql-picker-label');
                if(picker_label)
                {
                    const stroke_attr = format === 'color' ? 'stroke' : 'fill';
                    const color_line = picker_label.querySelector(`[${stroke_attr}]`);
                    if(color_line)
                    {
                        color_line.setAttribute(stroke_attr, color);
                    }
                }
                setTimeout(() => {
                    const selection = quill.getSelection();
                    if(selection)
                    {
                        quill.setSelection(selection.index, selection.length);
                    }
                }, 10);
            });
            
            quill.on('selection-change', (range, oldRange, source) => {
                if(range && range.length > 0)
                {
                    actualizar_color_picker();
                }
            });
            
            const picker_label = button.querySelector('.ql-picker-label');
            if(picker_label)
            {
                picker_label.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    actualizar_color_picker();
                    colorInput.click();
                });
            }
        },
        /**
         * Convierte colores RGB a formato hexadecimal
         * @param {string} color - Color en formato rgb() o hex
         * @returns {string} Color en formato hex
         */
        convertir_a_hex(color)
        {
            if(color.startsWith('#'))
            {
                return color;
            }
            // Convertir rgb a hex
            const rgb = color.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);
            if(rgb)
            {
                const hex = (x) => {
                    const h = parseInt(x).toString(16);
                    return h.length === 1 ? '0' + h : h;
                };
                return '#' + hex(rgb[1]) + hex(rgb[2]) + hex(rgb[3]);
            }
            return '#000000';
        },
        /**
         * Personaliza el dropdown de tamaños para mostrar valores más legibles
         * @param {HTMLElement} toolbar
         */
        personalizar_dropdown_tamanos(toolbar)
        {
            const sizeSelect = toolbar.querySelector('.ql-size');
            if(!sizeSelect) return;
            
            const options = sizeSelect.querySelectorAll('.ql-picker-item');
            
            // Mapeo de valores para display más amigable (solo 6-20)
            const sizeLabels = {
                '6px': '6',
                '8px': '8',
                '10px': '10',
                '12px': '12',
                '14px': '14',
                '16px': '16',
                '18px': '18',
                '20px': '20',
                '22px': '22',
                '24px': '24'
            };
            
            options.forEach(option => {
                const value = option.getAttribute('data-value');
                if(value && sizeLabels[value])
                {
                    // Solo establecer data-label, Quill se encarga de renderizar
                    option.setAttribute('data-label', sizeLabels[value]);
                }
            });
            
            // Actualizar el label del picker para mostrar el tamaño seleccionado
            const pickerLabel = sizeSelect.querySelector('.ql-picker-label');
            if(pickerLabel)
            {
                // Limpiar y establecer el valor por defecto
                const labelSpan = pickerLabel.querySelector('[data-label]');
                if(labelSpan)
                {
                    labelSpan.setAttribute('data-label', '16');
                }
                else
                {
                    pickerLabel.setAttribute('data-label', '16');
                }
            }
        },

        crear_size_input_personalizado(toolbar, quill)
        {
            const sizeSelect = toolbar.querySelector('.ql-size');
            if(!sizeSelect) return;
            const pickerLabel = sizeSelect.querySelector('.ql-picker-label');
            const pickerOptions = sizeSelect.querySelector('.ql-picker-options');
            if(!pickerLabel) return;
            const customContainer = document.createElement('span');
            customContainer.className = 'custom-size-container';
            customContainer.style.cssText = `
                display: inline-flex;
                align-items: center;
                gap: 2px;
                position: relative;
            `;
            const sizeInput = document.createElement('input');
            sizeInput.type = 'number';
            sizeInput.className = 'custom-size-input';
            sizeInput.value = '12';
            sizeInput.min = '4';
            sizeInput.max = '24';
            sizeInput.step = '0.5';
            sizeInput.style.cssText = `
                width: 45px;
                height: 24px;
                padding: 2px 4px;
                border: 1px solid #ccc;
                border-radius: 3px;
                font-size: 12px;
                text-align: center;
                -moz-appearance: textfield;
            `;
            const style = document.createElement('style');
            style.textContent = `
                .custom-size-input::-webkit-outer-spin-button,
                .custom-size-input::-webkit-inner-spin-button {
                    -webkit-appearance: none;
                    margin: 0;
                }
            `;
            document.head.appendChild(style);

            const dropdownButton = document.createElement('button');
            dropdownButton.type = 'button';
            dropdownButton.className = 'custom-size-dropdown-btn';
            dropdownButton.innerHTML = '▼';
            dropdownButton.style.cssText = `
                width: 20px;
                height: 24px;
                padding: 0;
                border: 1px solid #ccc;
                border-radius: 3px;
                background: white;
                cursor: pointer;
                font-size: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
            `;
            const aplicarTamano = () => {
                let size = parseFloat(sizeInput.value);
                if(isNaN(size) || size < 4) 
                {
                    size = 4;
                    sizeInput.value = '4';
                }
                else if (size > 24)
                {
                    size = 24;
                    sizeInput.value = '24';
                }
                
                if(size == 12)
                {
                    quill.format('size', false);
                }
                else
                {
                    quill.format('size', `${size}px`);
                }
                
                setTimeout(() => {
                    const selection = quill.getSelection();
                    if(selection) 
                    {
                        quill.setSelection(selection.index, selection.length);
                    }
                }, 10);
            };
            sizeInput.addEventListener('change', aplicarTamano);
            sizeInput.addEventListener('keydown', (e) => {
                if(e.key === 'Enter')
                {
                    e.preventDefault();
                    aplicarTamano();
                    sizeInput.blur();
                }
            });
            sizeInput.addEventListener('focus', () => {
                sizeInput.select();
            });
            
            quill.on('selection-change', (range, oldRange, source) => {
                if(range && range.length === 0)
                {
                    const editor_element = quill.root;
                    const computed_style = window.getComputedStyle(editor_element);
                    const font_size = computed_style.fontSize;
                    const tamaño_actual = font_size ? font_size.replace('px', '') : '12';
                    sizeInput.value = tamaño_actual;
                }
            });
            
            let dropdownAbierto = false;
            dropdownButton.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropdownAbierto = !dropdownAbierto;
                if(dropdownAbierto)
                {
                    pickerOptions.style.display = 'block';
                    sizeSelect.classList.add('ql-expanded');
                } 
                else
                {
                    pickerOptions.style.display = 'none';
                    sizeSelect.classList.remove('ql-expanded');
                }
            });
            document.addEventListener('click', (e) => {
                if (!customContainer.contains(e.target) && !pickerOptions.contains(e.target)) {
                    pickerOptions.style.display = 'none';
                    sizeSelect.classList.remove('ql-expanded');
                    dropdownAbierto = false;
                }
            });
            pickerOptions.addEventListener('click', (e) => {
                const item = e.target.closest('.ql-picker-item');
                if(item)
                {
                    const value = item.getAttribute('data-value');
                    if(value)
                    {
                        const size = value.replace('px', '');
                        sizeInput.value = size;
                        quill.format('size', value);
                        pickerOptions.style.display = 'none';
                        sizeSelect.classList.remove('ql-expanded');
                        dropdownAbierto = false;
                    }
                }
            });
            // Personalizar las etiquetas del dropdown
            const options = pickerOptions.querySelectorAll('.ql-picker-item');
            const sizeLabels = {
                '4px': '4px',
                '6px': '6px',
                '8px': '8px',
                '10px': '10px',
                '12px': '12px',
                '14px': '14px',
                '16px': '16px',
                '18px': '18px',
                '20px': '20px',
                '22px': '22px',
                '24px': '24px'
            };
            
            options.forEach(option => {
                const value = option.getAttribute('data-value');
                if(value && sizeLabels[value])
                {
                    option.setAttribute('data-label', sizeLabels[value]);
                }
            });
            customContainer.appendChild(sizeInput);
            customContainer.appendChild(dropdownButton);
            pickerLabel.style.display = 'none';
            pickerOptions.style.display = 'none';
            sizeSelect.insertBefore(customContainer, pickerLabel);
        },
        /**
         * Obtiene el dispositivo activo para una sección
         * @param {number} seccion_id
         * @returns {string} 'desktop' o 'mobile'
         */
        obtener_dispositivo_activo_seccion(seccion_id)
        {
            return this.dispositivos_activos_por_seccion[seccion_id] || 'desktop';
        },

        /**
         * Cambia el dispositivo activo para una sección
         * @param {number} seccion_id
         * @param {string} dispositivo - 'desktop' o 'mobile'
         */
        cambiar_dispositivo_seccion(seccion_id, dispositivo)
        {
            const seccion = this.proyecto.SECCIONES.find(s => s.ID == seccion_id);
            if(!seccion || seccion.TIPO !== 'texto') return;
            const idioma_activo = this.obtener_idioma_activo_seccion(seccion_id);
            const dispositivo_anterior = this.obtener_dispositivo_activo_seccion(seccion_id);
            
            if(this.quill_editores[seccion_id] && this.quill_editores[seccion_id][idioma_activo])
            {
                const quill = this.quill_editores[seccion_id][idioma_activo];
                const contenido_actual = quill.root.innerHTML;
                this.guardar_contenido_dispositivo(seccion_id, idioma_activo, dispositivo_anterior, contenido_actual);
            }
            this.$set(this.dispositivos_activos_por_seccion, seccion_id, dispositivo);
            
            this.$nextTick(() => {
                this.recargar_editor_con_dispositivo(seccion_id, idioma_activo, dispositivo);
            });
        },
        /**
         * Guarda el contenido para un dispositivo específico
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @param {string} dispositivo
         * @param {string} contenido
         */
        guardar_contenido_dispositivo(seccion_id, idioma_id, dispositivo, contenido) {
            if(!this.contenido_por_dispositivo[seccion_id])
            {
                this.$set(this.contenido_por_dispositivo, seccion_id, {});
            }
            if(!this.contenido_por_dispositivo[seccion_id][idioma_id])
            {
                this.$set(this.contenido_por_dispositivo[seccion_id], idioma_id, {
                    desktop: '',
                    mobile: ''
                });
            }
            // Guardar contenido
            this.contenido_por_dispositivo[seccion_id][idioma_id][dispositivo] = contenido;
            this.$nextTick(() => {
                const hidden_input = document.getElementById(`txt-${seccion_id}-${idioma_id}-${dispositivo}`);
                if(hidden_input)
                {
                    hidden_input.value = contenido;
                }
                else
                {
                }
            });
            
        },
        
        /**
         * Obtiene el contenido para un dispositivo específico
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @param {string} dispositivo
         * @returns {string}
         */
        obtener_contenido_dispositivo(seccion_id, idioma_id, dispositivo)
        {
            if(this.contenido_por_dispositivo[seccion_id] &&
                this.contenido_por_dispositivo[seccion_id][idioma_id])
            {
                return this.contenido_por_dispositivo[seccion_id][idioma_id][dispositivo] || '';
            }
            return '';
        },
        /**
         * Obtiene contenido traducido considerando el dispositivo
         * @param {Object} seccion
         * @param {string} idioma_id
         * @param {string} dispositivo
         * @returns {Object}
         */
        obtener_contenido_traducido_por_dispositivo(seccion, idioma_id, dispositivo)
        {
            const contenido_base = this.obtener_contenido_traducido(seccion, idioma_id);
            const contenido_dispositivo = this.obtener_contenido_dispositivo(seccion.ID, idioma_id, dispositivo);
            return {
                ...contenido_base,
                contenido: contenido_dispositivo || ''
            };
        },
        /**
         * Recarga el editor Quill con el contenido del dispositivo seleccionado
         * @param {number} seccion_id
         * @param {string} idioma_id
         * @param {string} dispositivo
         */
        recargar_editor_con_dispositivo(seccion_id, idioma_id, dispositivo)
        {
            if(!this.quill_editores[seccion_id] || !this.quill_editores[seccion_id][idioma_id])
            {
                return;
            }
            const quill = this.quill_editores[seccion_id][idioma_id];
            const contenido = this.obtener_contenido_traducido_por_dispositivo(
                this.proyecto.SECCIONES.find(s => s.ID == seccion_id),
                idioma_id,
                dispositivo
            ).contenido;
            quill.root.innerHTML = contenido || '';
            const editorElement = document.getElementById(`quill-editor-${seccion_id}-${idioma_id}`);
            if(editorElement)
            {
                editorElement.setAttribute('data-device', dispositivo);
            }
        },

        inicializar_contenido_dispositivos(seccion)
        {
            if(seccion.TIPO !== 'texto') return;
            
            if(!this.contenido_por_dispositivo[seccion.ID])
            {
                this.$set(this.contenido_por_dispositivo, seccion.ID, {});
            }
            
            this.idiomas_mapeados.forEach(idioma => {
                if(this.contenido_por_dispositivo[seccion.ID][idioma.ID])
                {
                    return;
                }
                const contenido_traducido = this.obtener_contenido_traducido(seccion, idioma.ID);
                const contenido_desktop = contenido_traducido.contenido || '';
                const contenido_mobile = contenido_traducido.contenido_mobile || '';

                // Cada dispositivo con contenido independiente
                this.$set(this.contenido_por_dispositivo[seccion.ID], idioma.ID, {
                    desktop: contenido_desktop,
                    mobile: contenido_mobile || ''
                });
            });
        },
        /**
         * Extrae el texto plano sin formato de un HTML
         * @param {string} html
         * @returns {string}
         */
        extraer_texto_plano(html)
        {
            const div = document.createElement('div');
            div.innerHTML = html;
            return div.innerText || div.textContent || '';
        },
    },
});

