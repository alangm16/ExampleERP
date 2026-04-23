axios.defaults.headers.common['token'] = global_token;

var appCongreso = new Vue({
    el: '#congreso-app',
    data: {
        bloques: [],
        global_repo: typeof global_repo !== 'undefined' ? global_repo : '',
        carousel_swipers: {},
        fecha_seleccionada: null,
        formularios_modales_pdf: {},
        paises_modales_pdf: {},
        pais_seleccionado_modal_pdf: {},
        menu_ladas_visible_modal_pdf: {},
        busqueda_pais_modal_pdf: {},
        is_loading_paises_modal_pdf: {},
        error_paises_modal_pdf: {}
    },
    mounted: async function() {
        await this.obtener_bloques();
        this.$nextTick(() => {
            this.inicializar_formularios_modales();
            this.inicializar_carruseles();
            this.inicializar_instagram_embeds();
        });
    },
    watch: {
        bloques: function() {
            this.inicializar_formularios_modales();
            this.$nextTick(() => {
                this.inicializar_carruseles();
                this.inicializar_instagram_embeds();
            });
        }
    },
    methods: {
        async obtener_bloques() {
            try {
                const response = await axios.get(global_apiserver + '/public/website/constructor/bloques_por_permalink/?permalink=congreso');
                if(response.data && response.data.response === "success") {
                    this.bloques = response.data.data || [];
                }
            } catch(error) {
            }
        },
        obtener_imagenes_carousel: function(configuracion)
        {
            if(!configuracion) return [];
            const imagenes = [];
            let index = 0;
            while(true)
            {
                const key = `carousel_imagen_${index}`;
                if(key in configuracion && configuracion[key])
                {
                    imagenes.push(configuracion[key]);
                    index++;
                }
                else
                {
                    break;
                }
            }
            return imagenes;
        },
        obtener_color_overlay: function(color)
        {
            if(!color) return 'rgba(106, 120, 103, 0.85)';
            const transparencia = 0.85;
            if(color.startsWith('#'))
            {
                const hex = color.replace('#', '');
                const r = parseInt(hex.substring(0, 2), 16);
                const g = parseInt(hex.substring(2, 4), 16);
                const b = parseInt(hex.substring(4, 6), 16);
                return `rgba(${r}, ${g}, ${b}, ${transparencia})`;
            }
            else if(color.startsWith('rgb'))
            {
                const rgb_match = color.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
                if(rgb_match)
                {
                    return `rgba(${rgb_match[1]}, ${rgb_match[2]}, ${rgb_match[3]}, ${transparencia})`;
                }
            }
            return color;
        },
        inicializar_carruseles: function()
        {
            if(typeof Swiper === 'undefined') return;
            this.bloques.forEach((bloque, index) => {
                if(bloque.KEY_TIPO === 'carousel')
                {
                    const carousel_id = `carousel-${bloque.ID}-${index}`;
                    const swiper_container = document.querySelector(`#${carousel_id}`);
                    if(swiper_container && !this.carousel_swipers[carousel_id])
                    {
                        const imagenes = this.obtener_imagenes_carousel(bloque.CONFIGURACION);
                        const cantidad_imagenes = imagenes.length;
                        const habilitar_loop = cantidad_imagenes > 1;
                        
                        this.carousel_swipers[carousel_id] = new Swiper(`#${carousel_id}`, {
                            slidesPerView: 1,
                            spaceBetween: 30,
                            navigation: {
                                nextEl: `.carousel-next-${bloque.ID}-${index}`,
                                prevEl: `.carousel-prev-${bloque.ID}-${index}`
                            },
                            pagination: {
                                el: `.carousel-pagination-${bloque.ID}-${index}`,
                                clickable: true
                            },
                            loop: habilitar_loop,
                            loopedSlides: habilitar_loop ? cantidad_imagenes : 0,
                            loopAdditionalSlides: habilitar_loop ? 2 : 0
                        });
                    }
                }
            });
        },
        obtener_url_embed: function(url)
        {
            if(!url) return '';
            let video_id = '';
            const reg_exp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
            const match = url.match(reg_exp);
            if(match && match[2].length === 11)
            {
                video_id = match[2];
            }
            if(video_id)
            {
                return `https://www.youtube.com/embed/${video_id}?autoplay=0&loop=1&controls=0&playlist=${video_id}`;
            }
            return url;
        },
        debe_renderizar_testimonio: function(config, index)
        {
            if(!config) return false;
            const instagram = config[`testimonio_${index}_instagram`];
            const texto = config[`testimonio_${index}_texto`];
            const tiene_instagram = instagram && instagram.trim() !== '';
            const tiene_texto = texto && texto.trim() !== '';
            return tiene_instagram || tiene_texto;
        },
        obtener_testimonio_instagram: function(config, index)
        {
            if(!config) return null;
            const instagram = config[`testimonio_${index}_instagram`];
            if(!instagram || instagram.trim() === '') return null;
            let url = instagram.trim();
            if(url.indexOf('?') === -1)
            {
                url += '?utm_source=ig_embed&utm_campaign=loading';
            }
            else if(url.indexOf('utm_source=ig_embed') === -1)
            {
                url += '&utm_source=ig_embed&utm_campaign=loading';
            }
            return url;
        },
        obtener_testimonio_texto: function(config, index)
        {
            if(!config) return null;
            const texto = config[`testimonio_${index}_texto`];
            return (texto && texto.trim() !== '') ? texto : null;
        },
        obtener_testimonio_nombre: function(config, index)
        {
            if(!config) return '';
            const nombre = config[`testimonio_${index}_nombre`];
            return nombre || '';
        },
        validar_boton: function(config)
        {
            if(!config) return false;
            return !!(config.boton_texto && config.boton_tipo && config.boton_link);
        },
        construir_url_boton: function(config)
        {
            if(!config) return '#';
            if(config.boton_tipo === 'pdf')
            {
                return this.global_repo + '/demo/clevercloud/repo/public/' + config.boton_link;
            }
            return config.boton_link || '#';
        },
        paso_proceso_tiene_datos: function(config, index)
        {
            if(!config) return false;
            const tiene_imagen = config[`proceso_${index}_imagen`] && config[`proceso_${index}_imagen`].trim() !== '';
            const tiene_titulo = config[`proceso_${index}_titulo`] && config[`proceso_${index}_titulo`].trim() !== '';
            const tiene_texto = config[`proceso_${index}_texto`] && config[`proceso_${index}_texto`].trim() !== '';
            return tiene_imagen && tiene_titulo && tiene_texto;
        },
        obtener_pasos_proceso_completos: function(config)
        {
            if(!config) return [];
            const pasos = [];
            for(let i = 1; i <= 4; i++)
            {
                if(this.paso_proceso_tiene_datos(config, i))
                {
                    pasos.push(i);
                }
            }
            return pasos;
        },
        obtener_opciones_fechas: function(config)
        {
            if(!config) return [];
            const opciones = [];
            for(let i = 1; i <= 4; i++)
            {
                if(config[`fecha_${i}_fecha_inicio`] && config[`fecha_${i}_fecha_inicio`].trim() !== '')
                {
                    opciones.push({
                        index: i,
                        tipo: config[`fecha_${i}_tipo`] || '',
                        fecha: config[`fecha_${i}_fecha`] || '',
                        hora: config[`fecha_${i}_hora`] || '',
                        respuesta_lugar: config[`fecha_${i}_respuesta_lugar`] || '',
                        respuesta_horario: config[`fecha_${i}_respuesta_horario`] || '',
                        respuesta_numero_clases: config[`fecha_${i}_respuesta_numero_clases`] || ''
                    });
                }
            }
            return opciones;
        },
        obtener_opciones_vista_previa: function(config)
        {
            if(!config) return [];
            const todas_opciones = this.obtener_opciones_fechas(config);
            if(todas_opciones.length === 0) return [];
            const presenciales = todas_opciones.filter(op => op.tipo === 'presencial');
            const en_linea = todas_opciones.filter(op => op.tipo === 'en_linea');
            const vista_previa = [];
            if(presenciales.length > 0 && en_linea.length > 0)
            {
                vista_previa.push(presenciales[0]);
                vista_previa.push(en_linea[0]);
            }
            else if(presenciales.length > 0)
            {
                vista_previa.push(presenciales[0]);
                if(presenciales.length > 1) vista_previa.push(presenciales[1]);
            }
            else if(en_linea.length > 0)
            {
                vista_previa.push(en_linea[0]);
                if(en_linea.length > 1) vista_previa.push(en_linea[1]);
            }
            return vista_previa;
        },
        obtener_imagen_modalidad: function(tipo)
        {
            if(tipo === 'presencial') return 'assets/images/iconos/modalidad-presencial.png';
            if(tipo === 'en_linea') return 'assets/images/iconos/modalidad-linea.png';
            return '';
        },
        calcular_color_texto_contraste: function(color_fondo)
        {
            if(!color_fondo || color_fondo.trim() === '') return '#000000';
            let hex = color_fondo.trim().replace('#', '');
            if(hex.length === 3)
            {
                hex = hex.split('').map(char => char + char).join('');
            }
            if(hex.length !== 6) return '#000000';
            const r = parseInt(hex.substr(0, 2), 16);
            const g = parseInt(hex.substr(2, 2), 16);
            const b = parseInt(hex.substr(4, 2), 16);
            const r_normalizado = r / 255;
            const g_normalizado = g / 255;
            const b_normalizado = b / 255;
            const r_luminosidad = r_normalizado <= 0.03928 ? r_normalizado / 12.92 : Math.pow((r_normalizado + 0.055) / 1.055, 2.4);
            const g_luminosidad = g_normalizado <= 0.03928 ? g_normalizado / 12.92 : Math.pow((g_normalizado + 0.055) / 1.055, 2.4);
            const b_luminosidad = b_normalizado <= 0.03928 ? b_normalizado / 12.92 : Math.pow((b_normalizado + 0.055) / 1.055, 2.4);
            const luminosidad_relativa = 0.2126 * r_luminosidad + 0.7152 * g_luminosidad + 0.0722 * b_luminosidad;
            return luminosidad_relativa > 0.5 ? '#000000' : '#ffffff';
        },
        generar_variables_css: function(bloque)
        {
            if(!bloque || !bloque.CONFIGURACION) return {};
            const config = bloque.CONFIGURACION;
            const tipo = bloque.KEY_TIPO;
            const variante = config.variante || 'default';
            const variables = {};
            if(tipo === 'text_image')
            {
                variables['--bloque-titulo-color'] = config.titulo_color || '';
                variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                variables['--bloque-titulo-alineacion'] = config.titulo_alineacion || '';
                variables['--bloque-texto-color'] = config.texto_color || '';
                variables['--bloque-texto-tamano'] = config.texto_tamano || '';
                variables['--bloque-texto-fuente'] = config.texto_fuente || '';
                variables['--bloque-texto-alineacion'] = config.texto_alineacion || '';
            }
            else if(tipo === 'text_image_right')
            {
                if(variante === 'variante_1')
                {
                    variables['--bloque-titulo-color'] = config.titulo_color || '';
                    variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                    variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                    variables['--bloque-subtitulo-color'] = config.subtitulo_color || '';
                    variables['--bloque-subtitulo-tamano'] = config.subtitulo_tamano || '';
                    variables['--bloque-subtitulo-fuente'] = config.subtitulo_fuente || '';
                    variables['--bloque-texto-color'] = config.texto_color || '';
                    variables['--bloque-texto-tamano'] = config.texto_tamano || '';
                    variables['--bloque-texto-fuente'] = config.texto_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                    variables['--bloque-card-color'] = config.card_color || '';
                }
                else if(variante === 'variante_2')
                {
                    variables['--bloque-titulo-color'] = config.titulo_color || '';
                    variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                    variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                    variables['--bloque-texto-color'] = config.texto_color || '';
                    variables['--bloque-texto-tamano'] = config.texto_tamano || '';
                    variables['--bloque-texto-fuente'] = config.texto_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                    variables['--bloque-card-color'] = config.card_color || '';
                }
                else
                {
                    variables['--bloque-titulo-color'] = config.titulo_color || '';
                    variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                    variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                    variables['--bloque-texto-color'] = config.texto_color || '';
                    variables['--bloque-texto-tamano'] = config.texto_tamano || '';
                    variables['--bloque-texto-fuente'] = config.texto_fuente || '';
                    variables['--bloque-boton-color'] = config.boton_color || '';
                    variables['--bloque-boton-tamano'] = config.boton_tamano || '';
                    variables['--bloque-boton-fuente'] = config.boton_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                }
            }
            else if(tipo === 'text_image_left')
            {
                variables['--bloque-titulo-color'] = config.titulo_color || '';
                variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                variables['--bloque-texto-color'] = config.texto_color || '';
                variables['--bloque-texto-tamano'] = config.texto_tamano || '';
                variables['--bloque-texto-fuente'] = config.texto_fuente || '';
                variables['--bloque-boton-color'] = config.boton_color || '';
                variables['--bloque-boton-tamano'] = config.boton_tamano || '';
                variables['--bloque-boton-fuente'] = config.boton_fuente || '';
                variables['--bloque-fondo-color'] = config.fondo_color || '';
            }
            else if(tipo === 'grid_cards')
            {
                if(variante === 'imagenes' || variante === 'imagenes_texto_superpuesto')
                {
                    variables['--bloque-titulo-principal-color'] = config.titulo_principal_color || '';
                    variables['--bloque-titulo-principal-tamano'] = config.titulo_principal_tamano || '';
                    variables['--bloque-titulo-principal-fuente'] = config.titulo_principal_fuente || '';
                    variables['--bloque-texto-titulo-color'] = config.texto_titulo_color || '';
                    variables['--bloque-texto-titulo-tamano'] = config.texto_titulo_tamano || '';
                    variables['--bloque-texto-titulo-fuente'] = config.texto_titulo_fuente || '';
                    variables['--bloque-boton-color'] = config.boton_color || '';
                    variables['--bloque-boton-tamano'] = config.boton_tamano || '';
                    variables['--bloque-boton-fuente'] = config.boton_fuente || '';
                    variables['--bloque-tarjeta-titulo-color'] = config.tarjeta_titulo_color || '';
                    variables['--bloque-tarjeta-titulo-tamano'] = config.tarjeta_titulo_tamano || '';
                    variables['--bloque-tarjeta-titulo-fuente'] = config.tarjeta_titulo_fuente || '';
                    variables['--bloque-tarjeta-texto-color'] = config.tarjeta_texto_color || '';
                    variables['--bloque-tarjeta-texto-tamano'] = config.tarjeta_texto_tamano || '';
                    variables['--bloque-tarjeta-texto-fuente'] = config.tarjeta_texto_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                    variables['--bloque-tarjeta-color'] = config.tarjeta_color || '';
                    if(variante === 'imagenes_texto_superpuesto')
                    {
                        variables['--bloque-texto-superpuesto-color'] = config.texto_superpuesto_color || '';
                        variables['--bloque-texto-superpuesto-tamano'] = config.texto_superpuesto_tamano || '';
                        variables['--bloque-texto-superpuesto-fuente'] = config.texto_superpuesto_fuente || '';
                    }
                }
                else if(variante === 'iconos')
                {
                    variables['--bloque-titulo-principal-color'] = config.titulo_principal_color || '';
                    variables['--bloque-titulo-principal-tamano'] = config.titulo_principal_tamano || '';
                    variables['--bloque-titulo-principal-fuente'] = config.titulo_principal_fuente || '';
                    variables['--bloque-texto-titulo-color'] = config.texto_titulo_color || '';
                    variables['--bloque-texto-titulo-tamano'] = config.texto_titulo_tamano || '';
                    variables['--bloque-texto-titulo-fuente'] = config.texto_titulo_fuente || '';
                    variables['--bloque-boton-color'] = config.boton_color || '';
                    variables['--bloque-boton-tamano'] = config.boton_tamano || '';
                    variables['--bloque-boton-fuente'] = config.boton_fuente || '';
                    variables['--bloque-tarjeta-titulo-color'] = config.tarjeta_titulo_color || '';
                    variables['--bloque-tarjeta-titulo-tamano'] = config.tarjeta_titulo_tamano || '';
                    variables['--bloque-tarjeta-titulo-fuente'] = config.tarjeta_titulo_fuente || '';
                    variables['--bloque-tarjeta-texto-color'] = config.tarjeta_texto_color || '';
                    variables['--bloque-tarjeta-texto-tamano'] = config.tarjeta_texto_tamano || '';
                    variables['--bloque-tarjeta-texto-fuente'] = config.tarjeta_texto_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                    variables['--bloque-tarjeta-color'] = config.tarjeta_color || '';
                }
                else if(variante === 'testimonios')
                {
                    variables['--bloque-titulo-principal-color'] = config.titulo_principal_color || '';
                    variables['--bloque-titulo-principal-tamano'] = config.titulo_principal_tamano || '';
                    variables['--bloque-titulo-principal-fuente'] = config.titulo_principal_fuente || '';
                    variables['--bloque-texto-color'] = config.texto_color || '';
                    variables['--bloque-texto-tamano'] = config.texto_tamano || '';
                    variables['--bloque-texto-fuente'] = config.texto_fuente || '';
                    variables['--bloque-nombre-color'] = config.nombre_color || '';
                    variables['--bloque-nombre-tamano'] = config.nombre_tamano || '';
                    variables['--bloque-nombre-fuente'] = config.nombre_fuente || '';
                    variables['--bloque-boton-color'] = config.boton_color || '';
                    variables['--bloque-boton-tamano'] = config.boton_tamano || '';
                    variables['--bloque-boton-fuente'] = config.boton_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                    variables['--bloque-tarjeta-color'] = config.tarjeta_color || '';
                }
                else if(variante === 'patrocinadores')
                {
                    variables['--bloque-titulo-color'] = config.titulo_color || '';
                    variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                    variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                }
                else if(variante === 'proceso')
                {
                    variables['--bloque-titulo-general-color'] = config.titulo_general_color || '';
                    variables['--bloque-titulo-general-tamano'] = config.titulo_general_tamano || '';
                    variables['--bloque-titulo-general-fuente'] = config.titulo_general_fuente || '';
                    variables['--bloque-texto-titulo-general-color'] = config.texto_titulo_general_color || '';
                    variables['--bloque-texto-titulo-general-tamano'] = config.texto_titulo_general_tamano || '';
                    variables['--bloque-texto-titulo-general-fuente'] = config.texto_titulo_general_fuente || '';
                    variables['--bloque-paso-titulo-color'] = config.paso_titulo_color || '';
                    variables['--bloque-paso-titulo-tamano'] = config.paso_titulo_tamano || '';
                    variables['--bloque-paso-titulo-fuente'] = config.paso_titulo_fuente || '';
                    variables['--bloque-paso-texto-color'] = config.paso_texto_color || '';
                    variables['--bloque-paso-texto-tamano'] = config.paso_texto_tamano || '';
                    variables['--bloque-paso-texto-fuente'] = config.paso_texto_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                }
            }
            else if(tipo === 'columns_2' || tipo === 'columns_3' || tipo === 'columns_4')
            {
                variables['--bloque-titulo-color'] = config.titulo_color || '';
                variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                variables['--bloque-subtitulo-color'] = config.subtitulo_color || '';
                variables['--bloque-subtitulo-tamano'] = config.subtitulo_tamano || '';
                variables['--bloque-subtitulo-fuente'] = config.subtitulo_fuente || '';
                variables['--bloque-texto-adicional-color'] = config.texto_adicional_color || '';
                variables['--bloque-texto-adicional-tamano'] = config.texto_adicional_tamano || '';
                variables['--bloque-texto-adicional-fuente'] = config.texto_adicional_fuente || '';
                variables['--bloque-boton-color'] = config.boton_color || '';
                variables['--bloque-boton-tamano'] = config.boton_tamano || '';
                variables['--bloque-boton-fuente'] = config.boton_fuente || '';
                variables['--bloque-columna-titulo-color'] = config.columna_titulo_color || '';
                variables['--bloque-columna-titulo-tamano'] = config.columna_titulo_tamano || '';
                variables['--bloque-columna-titulo-fuente'] = config.columna_titulo_fuente || '';
                variables['--bloque-columna-texto-color'] = config.columna_texto_color || '';
                variables['--bloque-columna-texto-tamano'] = config.columna_texto_tamano || '';
                variables['--bloque-columna-texto-fuente'] = config.columna_texto_fuente || '';
                variables['--bloque-fondo-color'] = config.fondo_color || '';
            }
            else if(tipo === 'texto_centrado')
            {
                if(variante === 'tarjeta')
                {
                    variables['--bloque-titulo-color'] = config.titulo_color || '';
                    variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                    variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                    variables['--bloque-subtitulo-color'] = config.subtitulo_color || '';
                    variables['--bloque-subtitulo-tamano'] = config.subtitulo_tamano || '';
                    variables['--bloque-subtitulo-fuente'] = config.subtitulo_fuente || '';
                    variables['--bloque-texto-color'] = config.texto_color || '';
                    variables['--bloque-texto-tamano'] = config.texto_tamano || '';
                    variables['--bloque-texto-fuente'] = config.texto_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                    variables['--bloque-card-color'] = config.card_color || '';
                }
                else if(variante === 'imagen' || variante === 'icono')
                {
                    variables['--bloque-titulo-color'] = config.titulo_color || '';
                    variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                    variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                }
                else if(variante === 'boton')
                {
                    variables['--bloque-titulo-color'] = config.titulo_color || '';
                    variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                    variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                    variables['--bloque-boton-color'] = config.boton_color || '';
                    variables['--bloque-boton-tamano'] = config.boton_tamano || '';
                    variables['--bloque-boton-fuente'] = config.boton_fuente || '';
                    variables['--bloque-fondo-color'] = config.fondo_color || '';
                }
            }
            else if(tipo === 'hero')
            {
                variables['--bloque-titulo-color'] = config.titulo_color || '';
                variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                variables['--bloque-subtitulo-color'] = config.subtitulo_color || '';
                variables['--bloque-subtitulo-tamano'] = config.subtitulo_tamano || '';
                variables['--bloque-subtitulo-fuente'] = config.subtitulo_fuente || '';
                variables['--bloque-boton-color'] = config.boton_color || '';
                variables['--bloque-boton-tamano'] = config.boton_tamano || '';
                variables['--bloque-boton-fuente'] = config.boton_fuente || '';
                variables['--bloque-fondo-color'] = config.fondo_color || '';
            }
            else if(tipo === 'carousel')
            {
                variables['--bloque-fondo-color'] = config.fondo_color || '';
            }
            else if(tipo === 'grid_imagen_overlay')
            {
                variables['--bloque-titulo-color'] = config.titulo_color || '';
                variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                variables['--bloque-texto-overlay-color'] = config.texto_overlay_color || '';
                variables['--bloque-texto-overlay-tamano'] = config.texto_overlay_tamano || '';
                variables['--bloque-texto-overlay-fuente'] = config.texto_overlay_fuente || '';
                variables['--bloque-fondo-color'] = config.fondo_color || '';
            }
            else if(tipo === 'selector_modalidad')
            {
                variables['--bloque-titulo-color'] = config.titulo_color || '';
                variables['--bloque-titulo-tamano'] = config.titulo_tamano || '';
                variables['--bloque-titulo-fuente'] = config.titulo_fuente || '';
                variables['--bloque-subtitulo-color'] = config.subtitulo_color || '';
                variables['--bloque-subtitulo-tamano'] = config.subtitulo_tamano || '';
                variables['--bloque-subtitulo-fuente'] = config.subtitulo_fuente || '';
                variables['--bloque-fechas-color'] = config.fechas_color || '';
                variables['--bloque-fechas-tamano'] = config.fechas_tamano || '';
                variables['--bloque-fechas-fuente'] = config.fechas_fuente || '';
                variables['--bloque-respuestas-color'] = config.respuestas_color || '';
                variables['--bloque-respuestas-tamano'] = config.respuestas_tamano || '';
                variables['--bloque-respuestas-fuente'] = config.respuestas_fuente || '';
                variables['--bloque-fondo-color'] = config.fondo_color || '';
            }
            if(variables['--bloque-boton-color'] && variables['--bloque-boton-color'] !== '')
            {
                variables['--bloque-boton-texto-color'] = this.calcular_color_texto_contraste(variables['--bloque-boton-color']);
            }
            const variables_limpias = {};
            for(const key in variables)
            {
                if(variables[key] !== '' && variables[key] !== null && variables[key] !== undefined)
                {
                    variables_limpias[key] = variables[key];
                }
            }
            return variables_limpias;
        },
        generar_estilos_completos: function(bloque, estilos_adicionales)
        {
            const variables = this.generar_variables_css(bloque);
            const estilos = Object.assign({}, variables, estilos_adicionales || {});
            return estilos;
        },
        inicializar_instagram_embeds: function()
        {
            const self = this;
            if(!document.querySelector('script[src*="instagram.com/embed.js"]'))
            {
                const script = document.createElement('script');
                script.async = true;
                script.src = '//www.instagram.com/embed.js';
                script.onload = function()
                {
                    self.$nextTick(() => {
                        if(typeof window.instgrm !== 'undefined')
                        {
                            window.instgrm.Embeds.process();
                        }
                    });
                };
                document.body.appendChild(script);
            }
            else
            {
                this.$nextTick(() => {
                    if(typeof window.instgrm !== 'undefined')
                    {
                        window.instgrm.Embeds.process();
                    }
                });
            }
        },

        inicializar_formularios_modales: function()
        {
            if(!this.bloques || !Array.isArray(this.bloques)) return;
            this.bloques.forEach(bloque =>
            {
                if(bloque && bloque.CONFIGURACION && bloque.CONFIGURACION.boton_tipo === 'pdf')
                {
                    if(!this.formularios_modales_pdf[bloque.ID])
                    {
                        this.$set(this.formularios_modales_pdf, bloque.ID, {
                            name: '',
                            email: '',
                            phone: ''
                        });
                    }
                    if(this.menu_ladas_visible_modal_pdf[bloque.ID] === undefined)
                    {
                        this.$set(this.menu_ladas_visible_modal_pdf, bloque.ID, false);
                    }
                    if(this.busqueda_pais_modal_pdf[bloque.ID] === undefined)
                    {
                        this.$set(this.busqueda_pais_modal_pdf, bloque.ID, '');
                    }
                }
            });
        },

        abrir_modal_contacto_pdf: function(bloque_id)
        {
            this.inicializar_formulario_pdf(bloque_id);
            if(!this.paises_modales_pdf[bloque_id] || this.paises_modales_pdf[bloque_id].length === 0)
            {
                this.fetch_paises_modal_pdf(bloque_id);
            }
            this.$nextTick(() =>
            {
                const modal_id = 'ModalContactoPDF-' + bloque_id;
                if(typeof bootstrap !== 'undefined')
                {
                    const modal_element = document.getElementById(modal_id);
                    if(modal_element)
                    {
                        const modal = new bootstrap.Modal(modal_element);
                        modal.show();
                    }
                }
                else
                {
                    $('#' + modal_id).modal('show');
                }
            });
        },

        inicializar_formulario_pdf: function(bloque_id)
        {
            if(!this.formularios_modales_pdf[bloque_id])
            {
                this.$set(this.formularios_modales_pdf, bloque_id, {
                    name: '',
                    email: '',
                    phone: ''
                });
            }
            if(!this.menu_ladas_visible_modal_pdf[bloque_id])
            {
                this.$set(this.menu_ladas_visible_modal_pdf, bloque_id, false);
            }
            if(!this.busqueda_pais_modal_pdf[bloque_id])
            {
                this.$set(this.busqueda_pais_modal_pdf, bloque_id, '');
            }
        },

        async fetch_paises_modal_pdf(bloque_id)
        {
            this.$set(this.is_loading_paises_modal_pdf, bloque_id, true);
            this.$set(this.error_paises_modal_pdf, bloque_id, null);
            try
            {
                const response = await axios.get('https://restcountries.com/v3.1/all?fields=name,idd,cca2');
                const paises_response = [];
                response.data.forEach(info_pais =>
                {
                    if(!info_pais.idd || !info_pais.idd.root)
                    {
                        return;
                    }
                    const root = info_pais.idd.root;
                    if(info_pais.idd.suffixes && info_pais.idd.suffixes.length > 0)
                    {
                        info_pais.idd.suffixes.forEach(suffix =>
                        {
                            const codigo_completo = `${root}${suffix}`;
                            paises_response.push(
                            {
                                pais_nombre: info_pais.name.common,
                                pais_lada: codigo_completo,
                                codigo: info_pais.cca2,
                                id: `${info_pais.cca2}_${codigo_completo.replace(/\D/g, '')}`
                            });
                        });
                    }
                    else
                    {
                        paises_response.push(
                        {
                            pais_nombre: info_pais.name.common,
                            pais_lada: root,
                            codigo: info_pais.cca2,
                            id: `${info_pais.cca2}_${root.replace(/\D/g, '')}`
                        });
                    }
                });
                const paises_ordenados = paises_response.sort((a, b) =>
                {
                    const lada_a = parseInt(a.pais_lada.replace(/\D/g, ''));
                    const lada_b = parseInt(b.pais_lada.replace(/\D/g, ''));
                    if(lada_a === lada_b)
                    {
                        return a.pais_nombre.localeCompare(b.pais_nombre);
                    }
                    return lada_a - lada_b;
                });
                if(!paises_ordenados.length)
                {
                    this.$set(this.paises_modales_pdf, bloque_id, this.obtener_paises_predeterminados());
                }
                else
                {
                    this.$set(this.paises_modales_pdf, bloque_id, paises_ordenados);
                }
            }
            catch (error)
            {
                this.$set(this.error_paises_modal_pdf, bloque_id, "No se pudieron cargar los países. Mostrando lista predeterminada.");
                this.$set(this.paises_modales_pdf, bloque_id, this.obtener_paises_predeterminados());
            }
            finally
            {
                this.$set(this.is_loading_paises_modal_pdf, bloque_id, false);
            }
        },

        obtener_paises_predeterminados: function()
        {
            return [
            {
                pais_nombre: 'United States',
                pais_lada: '+1',
                codigo: 'US',
                id: 'US_1'
            },
            {
                pais_nombre: 'Canada',
                pais_lada: '+1',
                codigo: 'CA',
                id: 'CA_1'
            },
            {
                pais_nombre: 'México',
                pais_lada: '+52',
                codigo: 'MX',
                id: 'MX_52'
            },
            {
                pais_nombre: 'España',
                pais_lada: '+34',
                codigo: 'ES',
                id: 'ES_34'
            },
            {
                pais_nombre: 'Colombia',
                pais_lada: '+57',
                codigo: 'CO',
                id: 'CO_57'
            },
            {
                pais_nombre: 'Argentina',
                pais_lada: '+54',
                codigo: 'AR',
                id: 'AR_54'
            }];
        },

        paises_filtrados_modal_pdf: function(bloque_id)
        {
            if(!bloque_id) return [];
            if(!this.paises_modales_pdf || !this.paises_modales_pdf[bloque_id]) return [];
            let paises_filtrados = this.paises_modales_pdf[bloque_id];
            const busqueda = (this.busqueda_pais_modal_pdf && this.busqueda_pais_modal_pdf[bloque_id]) ? this.busqueda_pais_modal_pdf[bloque_id] : '';
            if(busqueda && busqueda.trim())
            {
                const busqueda_lower = busqueda.toLowerCase().trim();
                paises_filtrados = paises_filtrados.filter(pais =>
                    pais.pais_nombre.toLowerCase().includes(busqueda_lower) ||
                    pais.pais_lada.toLowerCase().includes(busqueda_lower) ||
                    pais.codigo.toLowerCase().includes(busqueda_lower)
                );
            }
            const ladas_unicas = {};
            paises_filtrados.forEach(pais =>
            {
                const match = pais.pais_lada.match(/^(\+\d{1,2})$/);
                if(match)
                {
                    const lada_root = match[1];
                    if(!ladas_unicas[lada_root])
                    {
                        ladas_unicas[lada_root] = {
                            ...pais,
                            pais_lada: lada_root
                        };
                    }
                }
            });
            return Object.values(ladas_unicas);
        },

        toggle_menu_ladas_modal_pdf: function(bloque_id)
        {
            if(!this.menu_ladas_visible_modal_pdf[bloque_id])
            {
                this.$set(this.menu_ladas_visible_modal_pdf, bloque_id, true);
            }
            else
            {
                this.$set(this.menu_ladas_visible_modal_pdf, bloque_id, false);
            }
        },

        select_pais_modal_pdf: function(bloque_id, pais_info)
        {
            this.$set(this.pais_seleccionado_modal_pdf, bloque_id, pais_info);
            this.$set(this.menu_ladas_visible_modal_pdf, bloque_id, false);
        },

        validar_telefono_modal_pdf: function(event)
        {
            const char = String.fromCharCode(event.which);
            if(!/[0-9]/.test(char))
            {
                event.preventDefault();
            }
        },

        limpiar_telefono_modal_pdf: function(event)
        {
            event.target.value = event.target.value.replace(/\D/g, '');
        },

        validar_email_modal_pdf: function(email)
        {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },

        enviar_mensaje_modal_pdf: function(bloque_id)
        {
            let error_message = "";
            const form = this.formularios_modales_pdf[bloque_id];
            if(!form || !form.name)
            {
                error_message += "El campo 'Nombre' es obligatorio.\n";
            }
            if(!form || !form.phone)
            {
                error_message += "El campo 'Teléfono' es obligatorio.\n";
            }
            if(!this.pais_seleccionado_modal_pdf[bloque_id])
            {
                error_message += "Debe seleccionar su país.\n";
            }
            if(!form || !form.email)
            {
                error_message += "El campo 'Correo electrónico' es obligatorio.\n";
            }
            else if(!this.validar_email_modal_pdf(form.email))
            {
                error_message += "El formato del correo electrónico no es válido.\n";
            }
            if(form && form.phone && form.phone.length < 10)
            {
                error_message = "El número de teléfono debe tener al menos 10 dígitos.";
            }
            if(error_message)
            {
                toastr.error(error_message);
                return;
            }
            const nombre = form.name;
            const tel = form.phone;
            const email = form.email;
            const pais = this.pais_seleccionado_modal_pdf[bloque_id];
            const telefono_completo = pais.pais_lada + " " + tel;
            const celular = encodeURIComponent(telefono_completo);
            let params = "?";
            params += "&nombre=" + encodeURIComponent(nombre);
            params += "&apellidos=";
            params += "&celular=" + celular;
            params += "&correo=" + encodeURIComponent(email);
            params += "&mensaje=";
            params += "&origen=" + encodeURIComponent("PROGRAMA INTEGRAL FFL");
            const self = this;
            axios.get(global_apiserver + "/public/webinars/contact/sendmail/" + params)
                .then(response =>
                {
                    if(response.data.response == "ok")
                    {
                        self.descarga_pdf_patrocinadores(bloque_id);
                        const modal_id = 'ModalContactoPDF-' + bloque_id;
                        if(typeof bootstrap !== 'undefined')
                        {
                            const modal = bootstrap.Modal.getInstance(document.getElementById(modal_id));
                            if(modal) modal.hide();
                        }
                        else
                        {
                            $('#' + modal_id).modal('hide');
                        }
                        self.$set(self.formularios_modales_pdf, bloque_id, {
                            name: '',
                            email: '',
                            phone: ''
                        });
                        self.$set(self.pais_seleccionado_modal_pdf, bloque_id, null);
                    }
                })
        },

        descarga_pdf_patrocinadores: function(bloque_id)
        {
            let pdf_url = 'assets/document/BROCHURE_MODULO_1.pdf';
            let pdf_nombre = 'Programa Salud Integral.pdf';
            if(bloque_id)
            {
                const bloque = this.bloques.find(b => b.ID === bloque_id);
                if(bloque && bloque.CONFIGURACION && bloque.CONFIGURACION.boton_link)
                {
                    const global_repo = typeof global_public_repo !== 'undefined' ? global_public_repo : '';
                    pdf_url = global_repo.replace(/\/+$/, '') + '/' + bloque.CONFIGURACION.boton_link;
                    const nombre_archivo = bloque.CONFIGURACION.boton_link.split('/').pop();
                    pdf_nombre = nombre_archivo || 'Programa Salud Integral.pdf';
                }
            }
            var link = document.createElement('a');
            link.href = pdf_url;
            link.download = pdf_nombre;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },
        detectar_aspect_ratio_patrocinador: function(event, bloque_id, patrocinador_index)
        {
            const img = event.target;
            if(!img || !img.naturalWidth || !img.naturalHeight) return;
            const aspect_ratio = img.naturalWidth / img.naturalHeight;
            if(aspect_ratio > 3.2)
            {
                img.classList.add('image--wide');
            }
        }
    }
});

