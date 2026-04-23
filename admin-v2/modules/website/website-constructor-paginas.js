axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        paginas_disponibles: [],
        pagina_seleccionada: null,
        pagina_actual: null,
        id_pagina: null,
        bloques: [],
        paginas: {},
        plantillasDisponibles: [],
        global_repo: "",
        nuevo:
        {
            ID_TIPO_BLOQUE: null,
            ID_PAGINA: null
        },
        erroresNuevo: [],
        bloqueActual: {},
        configuracion: {},
        imagen_modal_cargada: false,
        campo_imagen_actual: null,
        nombre_archivo_modal: '',
        estilos_fuentes_opciones: [
            'inherit',
            'Arial, sans-serif',
            'Helvetica, sans-serif',
            '"Segoe UI", sans-serif',
            'Tahoma, sans-serif',
            '"Times New Roman", serif',
            'Georgia, serif',
            '"Courier New", monospace',
            'Monaco, monospace',
            '"Roboto", sans-serif',
            '"Open Sans", sans-serif',
            '"Montserrat", sans-serif',
            '"Lato", sans-serif',
            '"Poppins", sans-serif',
            '"GFS Didot", serif',
            '"Manrope", sans-serif',
            '"Gill Sans", sans-serif'
        ],
        estilos_tamanos_opciones: [
            '12px',
            '14px',
            '16px',
            '18px',
            '20px',
            '24px',
            '32px',
            '40px',
            '48px',
            '57px'
        ]
    },

    mounted: async function()
    {
        KTApp.blockPage(
        {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Procesando...'
        });
        this.global_repo = GLOBAL_PUBLIC_REPO;
        await this.obtener_paginas_disponibles();
        await this.obtener_plantillas();
        this.$nextTick(() =>
        {
            $('[data-toggle="tooltip"]').tooltip();
            const $modal_upload = $('#modal-upload');
            $modal_upload.on('hidden.bs.modal', function()
            {
                const $modal_config = $('#modal-configurar-bloque');
                if($modal_config.length && $modal_config.hasClass('show'))
                {
                    $modal_config.modal('hide');
                    $modal_config.one('hidden.bs.modal', function()
                    {
                        $modal_config.modal('show');
                    });
                }
            });
            KTApp.unblockPage();
        });
    },

    computed:
    {
        paginasValidas()
        {
            const validas = {};
            if(this.id_pagina && this.pagina_actual)
            {
                const nombre_pagina = this.pagina_actual.NOMBRE || this.pagina_seleccionada;
                if(this.bloques && this.bloques.length > 0)
                {
                    validas[nombre_pagina] = this.bloques.filter(b => b && b.ID);
                }
            }
            return validas;
        }
    },

    methods:
    {
        async obtener_paginas_disponibles()
        {
            const url = `${GLOBAL_APISERVER}/private/website/constructor/paginas_disponibles/`;
            const response = await axios.get(url);
            if(response.data && response.data.response === "success")
            {
                this.paginas_disponibles = response.data.data || [];
            }
            else
            {
                toastr && toastr.error('No se pudieron obtener las páginas disponibles.');
            }
        },

        async cargar_pagina(permalink)
        {
            if(!permalink) return;
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando página...'
            });
            const url = `${GLOBAL_APISERVER}/private/website/constructor/pagina_por_permalink/?permalink=${encodeURIComponent(permalink)}`;
            const response = await axios.get(url);
            if(response.data && response.data.response === "success")
            {
                this.pagina_actual = response.data.data;
                this.id_pagina = response.data.data.ID;
                this.nuevo.ID_PAGINA = this.id_pagina;
                if(response.data.fue_creada)
                {
                    toastr && toastr.success('Página creada automáticamente.');
                }
                await this.obtener_paginas();
            }
            else
            {
                const msg = (response.data && response.data.message) || 'No se pudo cargar la página';
                toastr && toastr.error(msg);
            }
            KTApp.unblockPage();
        },

        async obtener_paginas()
        {
            if(!this.id_pagina) return;
            const url = `${GLOBAL_APISERVER}/private/website/constructor/bloques/?id_pagina=${this.id_pagina}`;
            const response = await axios.get(url);
            if(response.data && response.data.response === "success")
            {
                this.bloques = response.data.data || [];
                const nombre_pagina = this.pagina_actual ? this.pagina_actual.NOMBRE : this.pagina_seleccionada;
                this.paginas = {};
                if(this.bloques.length > 0)
                {
                    this.paginas[nombre_pagina] = this.bloques;
                }
            }
            else
            {
                const msg = (response.data && response.data.message) || 'No se pudieron obtener los bloques';
                toastr && toastr.error(msg);
            }
        },

        async obtener_plantillas()
        {
            const url = `${GLOBAL_APISERVER}/private/website/constructor/bloques_tipos/`;
            const response = await axios.get(url);
            if(response.data && response.data.response === "success")
            {
                this.plantillasDisponibles = response.data.data || [];
            }
            else
            {
                toastr && toastr.error('No se pudieron obtener las plantillas disponibles.');
            }
        },

        obtener_icono_plantilla(key_tipo)
        {
            const iconos = {
                "carousel": "fas fa-images",
                "columns_3": "fas fa-columns",
                "columns_2": "fas fa-columns",
                "columns_4": "fas fa-columns",
                "text_image_right": "fas fa-align-left",
                "text_image_left": "fas fa-align-right",
                "hero": "fas fa-image",
                "text_image": "fas fa-align-center",
                "grid_cards": "fas fa-th",
                "grid_imagen_overlay": "fas fa-images",
                "video_youtube": "fab fa-youtube",
                "texto_centrado": "fas fa-square",
                "text": "fas fa-paragraph",
                "video": "fas fa-video"
            };
            return iconos[key_tipo] || "fas fa-cube";
        },

        obtener_variantes_disponibles(key_tipo)
        {
            const variantes = {
                "grid_cards": [
                {
                    value: "imagenes",
                    label: "Imágenes"
                },
                {
                    value: "imagenes_texto_superpuesto",
                    label: "Imágenes + Texto superpuesto"
                },
                {
                    value: "iconos",
                    label: "Iconos"
                },
                {
                    value: "testimonios",
                    label: "Testimonios"
                },
                {
                    value: "patrocinadores",
                    label: "Patrocinadores"
                },
                {
                    value: "proceso",
                    label: "Proceso"
                }],
                "grid_imagen_overlay": [
                {
                    value: "default",
                    label: "Por defecto"
                }],
                "text_image_right": [
                {
                    value: "default",
                    label: "Por defecto"
                },
                {
                    value: "variante_1",
                    label: "Variante 1"
                },
                {
                    value: "variante_2",
                    label: "Variante 2"
                }],
                "columns_2": [
                {
                    value: "imagenes",
                    label: "Imágenes"
                },
                {
                    value: "iconos",
                    label: "Iconos"
                }],
                "columns_3": [
                {
                    value: "imagenes",
                    label: "Imágenes"
                },
                {
                    value: "iconos",
                    label: "Iconos"
                }],
                "columns_4": [
                {
                    value: "imagenes",
                    label: "Imágenes"
                },
                {
                    value: "iconos",
                    label: "Iconos"
                }],
                "texto_centrado": [
                {
                    value: "tarjeta",
                    label: "Tarjeta"
                },
                {
                    value: "imagen",
                    label: "Imagen"
                },
                {
                    value: "icono",
                    label: "Icono"
                },
                {
                    value: "boton",
                    label: "Botón"
                }]
            };
            return variantes[key_tipo] || [];
        },

        obtener_estilos_configurables: function()
        {
            if(!this.bloqueActual || !this.bloqueActual.KEY_TIPO) return [];
            const tipo = this.bloqueActual.KEY_TIPO;
            const variante = (this.configuracion && this.configuracion.variante) || 'default';
            const estilos = [];
            if(tipo === 'text_image')
            {
                estilos.push(
                {
                    tipo: 'titulo',
                    propiedades: ['color', 'tamano', 'fuente', 'alineacion']
                });
                estilos.push(
                {
                    tipo: 'texto',
                    propiedades: ['color', 'tamano', 'fuente', 'alineacion']
                });
            }
            else if(tipo === 'text_image_right')
            {
                if(variante === 'variante_1')
                {
                    estilos.push(
                    {
                        tipo: 'titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'subtitulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'texto',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                    estilos.push(
                    {
                        tipo: 'card',
                        propiedades: ['color']
                    });
                }
                else if(variante === 'variante_2')
                {
                    estilos.push(
                    {
                        tipo: 'titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'texto',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                    estilos.push(
                    {
                        tipo: 'card',
                        propiedades: ['color']
                    });
                }
                else
                {
                    estilos.push(
                    {
                        tipo: 'titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'texto',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'boton',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                }
            }
            else if(tipo === 'text_image_left')
            {
                estilos.push(
                {
                    tipo: 'titulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'texto',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'boton',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'fondo',
                    propiedades: ['color']
                });
            }
            else if(tipo === 'grid_cards')
            {
                if(variante === 'imagenes' || variante === 'imagenes_texto_superpuesto')
                {
                    estilos.push(
                    {
                        tipo: 'titulo_principal',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'texto_titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'boton',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'tarjeta_titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'tarjeta_texto',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                    estilos.push(
                    {
                        tipo: 'tarjeta',
                        propiedades: ['color']
                    });
                    if(variante === 'imagenes_texto_superpuesto')
                    {
                        estilos.push(
                        {
                            tipo: 'texto_superpuesto',
                            propiedades: ['color', 'tamano', 'fuente']
                        });
                    }
                }
                else if(variante === 'iconos')
                {
                    estilos.push(
                    {
                        tipo: 'titulo_principal',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'texto_titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'boton',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'tarjeta_titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'tarjeta_texto',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                    estilos.push(
                    {
                        tipo: 'tarjeta',
                        propiedades: ['color']
                    });
                }
                else if(variante === 'testimonios')
                {
                    estilos.push(
                    {
                        tipo: 'titulo_principal',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'texto',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'nombre',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'boton',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                    estilos.push(
                    {
                        tipo: 'tarjeta',
                        propiedades: ['color']
                    });
                }
                else if(variante === 'patrocinadores')
                {
                    estilos.push(
                    {
                        tipo: 'titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                }
                else if(variante === 'proceso')
                {
                    estilos.push(
                    {
                        tipo: 'titulo_general',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'texto_titulo_general',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'paso_titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'paso_texto',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                }
            }
            else if(tipo === 'columns_2' || tipo === 'columns_3' || tipo === 'columns_4')
            {
                estilos.push(
                {
                    tipo: 'titulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'subtitulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'texto_adicional',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'boton',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'columna_titulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'columna_texto',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'fondo',
                    propiedades: ['color']
                });
            }
            else if(tipo === 'texto_centrado')
            {
                if(variante === 'tarjeta')
                {
                    estilos.push(
                    {
                        tipo: 'titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'subtitulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'texto',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                    estilos.push(
                    {
                        tipo: 'card',
                        propiedades: ['color']
                    });
                }
                else if(variante === 'imagen' || variante === 'icono')
                {
                    estilos.push(
                    {
                        tipo: 'titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                }
                else if(variante === 'boton')
                {
                    estilos.push(
                    {
                        tipo: 'titulo',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'boton',
                        propiedades: ['color', 'tamano', 'fuente']
                    });
                    estilos.push(
                    {
                        tipo: 'fondo',
                        propiedades: ['color']
                    });
                }
            }
            else if(tipo === 'hero')
            {
                estilos.push(
                {
                    tipo: 'titulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'subtitulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'boton',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'fondo',
                    propiedades: ['color']
                });
            }
            else if(tipo === 'carousel')
            {
                estilos.push(
                {
                    tipo: 'fondo',
                    propiedades: ['color']
                });
            }
            else if(tipo === 'grid_imagen_overlay')
            {
                estilos.push(
                {
                    tipo: 'titulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'texto_overlay',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'fondo',
                    propiedades: ['color']
                });
                estilos.push(
                {
                    tipo: 'overlay_fondo',
                    propiedades: ['color']
                });
            }
            else if(tipo === 'selector_modalidad')
            {
                estilos.push(
                {
                    tipo: 'titulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'subtitulo',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'fechas',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'respuestas',
                    propiedades: ['color', 'tamano', 'fuente']
                });
                estilos.push(
                {
                    tipo: 'fondo',
                    propiedades: ['color']
                });
            }
            return estilos;
        },

        tiene_estilo: function(tipo_estilo, propiedad)
        {
            const estilos = this.obtener_estilos_configurables();
            const estilo = estilos.find(e => e.tipo === tipo_estilo);
            return estilo && estilo.propiedades.includes(propiedad);
        },

        obtener_nombre_campo: function(tipo_estilo, propiedad)
        {
            return `${tipo_estilo}_${propiedad}`;
        },

        obtener_etiqueta_estilo: function(tipo_estilo)
        {
            const etiquetas = {
                'titulo': 'Título',
                'subtitulo': 'Subtítulo',
                'texto': 'Texto',
                'boton': 'Botón',
                'fondo': 'Fondo',
                'card': 'Tarjeta/Card',
                'titulo_principal': 'Título principal',
                'texto_titulo': 'Texto del título',
                'tarjeta_titulo': 'Título de tarjeta',
                'tarjeta_texto': 'Texto de tarjeta',
                'texto_superpuesto': 'Texto superpuesto',
                'nombre': 'Nombre',
                'texto_adicional': 'Texto adicional',
                'columna_titulo': 'Título de columna',
                'columna_texto': 'Texto de columna',
                'titulo_general': 'Título general',
                'texto_titulo_general': 'Texto del título general',
                'paso_titulo': 'Título de paso',
                'paso_texto': 'Texto de paso',
                'texto_overlay': 'Texto overlay',
                'overlay_fondo': 'Fondo del overlay',
                'fechas': 'Fechas (Checkboxes)',
                'respuestas': 'Respuestas'
            };
            return etiquetas[tipo_estilo] || tipo_estilo;
        },

        obtener_clase_columna_estilo: function(tipo_estilo)
        {
            const estilos = this.obtener_estilos_configurables();
            const estilo = estilos.find(e => e.tipo === tipo_estilo);
            if(!estilo) return 'col-md-3';
            const propiedades_visibles = estilo.propiedades.filter(p => this.tiene_estilo(tipo_estilo, p));
            const cantidad = propiedades_visibles.length;
            if(cantidad === 3) return 'col-md-4';
            if(cantidad === 4) return 'col-md-3';
            if(cantidad === 2) return 'col-md-6';
            if(cantidad === 1) return 'col-md-12';
            return 'col-md-3';
        },

        restablecer_estilos_por_defecto: function()
        {
            const estilos_configurables = this.obtener_estilos_configurables();
            for(let i = 0; i < estilos_configurables.length; i++)
            {
                const estilo = estilos_configurables[i];
                for(let j = 0; j < estilo.propiedades.length; j++)
                {
                    const propiedad = estilo.propiedades[j];
                    const nombre_campo = this.obtener_nombre_campo(estilo.tipo, propiedad);
                    this.$delete(this.configuracion, nombre_campo);
                }
            }
            if(this.configuracion.bordes_redondeados !== undefined)
            {
                this.$delete(this.configuracion, 'bordes_redondeados');
            }
            toastr.success('Estilos restablecidos a valores por defecto');
        },

        abrir_modal_nuevo_bloque()
        {
            if(!this.id_pagina)
            {
                toastr && toastr.warning('Primero selecciona una página.');
                return;
            }
            this.nuevo = {
                ID_TIPO_BLOQUE: null,
                ID_PAGINA: this.id_pagina
            };
            this.erroresNuevo = [];
            $('#modal-nuevo-bloque').modal('show');
        },

        async submitNuevoBloque()
        {
            this.erroresNuevo = [];
            if(!this.nuevo.ID_TIPO_BLOQUE)
            {
                this.erroresNuevo.push('Debes seleccionar una plantilla.');
                return;
            }
            if(!this.nuevo.ID_PAGINA)
            {
                this.erroresNuevo.push('No hay página seleccionada.');
                return;
            }
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Creando bloque...'
            });
            const url = `${GLOBAL_APISERVER}/private/website/constructor/bloque/`;
            const response = await axios.post(url, this.nuevo);
            if(response.data && response.data.response === "success")
            {
                toastr && toastr.success('Bloque agregado correctamente.');
                $('#modal-nuevo-bloque').modal('hide');
                await this.obtener_paginas();
            }
            else
            {
                const msg = (response.data && response.data.message) || 'No se pudo crear el bloque';
                toastr && toastr.error(msg);
            }
            KTApp.unblockPage();
        },

        abrir_modal_configurar(bloque)
        {
            this.bloqueActual = bloque;
            const config_original = bloque.CONFIGURACION || {};
            this.configuracion = Object.assign({}, config_original);
            const variantes = this.obtener_variantes_disponibles(bloque.KEY_TIPO);
            if(variantes.length > 0 && !this.configuracion.variante)
            {
                this.$set(this.configuracion, 'variante', variantes[0].value);
            }
            else if(variantes.length > 0 && this.configuracion.variante)
            {
                this.$set(this.configuracion, 'variante', this.configuracion.variante);
            }
            if(bloque.KEY_TIPO === 'grid_imagen_overlay' && !this.configuracion.overlay_fondo_color)
            {
                this.$set(this.configuracion, 'overlay_fondo_color', '#6a7867');
            }
            $('#modal-configurar-bloque').modal('show');
        },

        validar_campos_obligatorios()
        {
            if(!this.bloqueActual || !this.bloqueActual.KEY_TIPO) return {
                valido: true,
                campos: []
            };
            const campos_faltantes = [];
            const tipo = this.bloqueActual.KEY_TIPO;
            const config = this.configuracion || {};
            if(tipo === 'columns_3')
            {
                if(!config.columna_1_titulo || config.columna_1_titulo.trim() === '') campos_faltantes.push('Columna 1 - Título');
                if(!config.columna_2_titulo || config.columna_2_titulo.trim() === '') campos_faltantes.push('Columna 2 - Título');
                if(!config.columna_3_titulo || config.columna_3_titulo.trim() === '') campos_faltantes.push('Columna 3 - Título');
                const variante = config.variante || 'imagenes';
                if(variante === 'imagenes')
                {
                    if(!config.columna_1_imagen || config.columna_1_imagen.trim() === '') campos_faltantes.push('Columna 1 - Imagen');
                    if(!config.columna_2_imagen || config.columna_2_imagen.trim() === '') campos_faltantes.push('Columna 2 - Imagen');
                    if(!config.columna_3_imagen || config.columna_3_imagen.trim() === '') campos_faltantes.push('Columna 3 - Imagen');
                }
                else if(variante === 'iconos')
                {
                    if(!config.columna_1_icono || config.columna_1_icono.trim() === '') campos_faltantes.push('Columna 1 - Icono');
                    if(!config.columna_2_icono || config.columna_2_icono.trim() === '') campos_faltantes.push('Columna 2 - Icono');
                    if(!config.columna_3_icono || config.columna_3_icono.trim() === '') campos_faltantes.push('Columna 3 - Icono');
                }
            }
            else if(tipo === 'columns_2')
            {
                if(!config.columna_1_titulo || config.columna_1_titulo.trim() === '') campos_faltantes.push('Columna 1 - Título');
                if(!config.columna_2_titulo || config.columna_2_titulo.trim() === '') campos_faltantes.push('Columna 2 - Título');
                const variante = config.variante || 'imagenes';
                if(variante === 'imagenes')
                {
                    if(!config.columna_1_imagen || config.columna_1_imagen.trim() === '') campos_faltantes.push('Columna 1 - Imagen');
                    if(!config.columna_2_imagen || config.columna_2_imagen.trim() === '') campos_faltantes.push('Columna 2 - Imagen');
                }
                else if(variante === 'iconos')
                {
                    if(!config.columna_1_icono || config.columna_1_icono.trim() === '') campos_faltantes.push('Columna 1 - Icono');
                    if(!config.columna_2_icono || config.columna_2_icono.trim() === '') campos_faltantes.push('Columna 2 - Icono');
                }
            }
            else if(tipo === 'columns_4')
            {
                if(!config.columna_1_titulo || config.columna_1_titulo.trim() === '') campos_faltantes.push('Columna 1 - Título');
                if(!config.columna_2_titulo || config.columna_2_titulo.trim() === '') campos_faltantes.push('Columna 2 - Título');
                if(!config.columna_3_titulo || config.columna_3_titulo.trim() === '') campos_faltantes.push('Columna 3 - Título');
                if(!config.columna_4_titulo || config.columna_4_titulo.trim() === '') campos_faltantes.push('Columna 4 - Título');
                const variante = config.variante || 'imagenes';
                if(variante === 'imagenes')
                {
                    if(!config.columna_1_imagen || config.columna_1_imagen.trim() === '') campos_faltantes.push('Columna 1 - Imagen');
                    if(!config.columna_2_imagen || config.columna_2_imagen.trim() === '') campos_faltantes.push('Columna 2 - Imagen');
                    if(!config.columna_3_imagen || config.columna_3_imagen.trim() === '') campos_faltantes.push('Columna 3 - Imagen');
                    if(!config.columna_4_imagen || config.columna_4_imagen.trim() === '') campos_faltantes.push('Columna 4 - Imagen');
                }
                else if(variante === 'iconos')
                {
                    if(!config.columna_1_icono || config.columna_1_icono.trim() === '') campos_faltantes.push('Columna 1 - Icono');
                    if(!config.columna_2_icono || config.columna_2_icono.trim() === '') campos_faltantes.push('Columna 2 - Icono');
                    if(!config.columna_3_icono || config.columna_3_icono.trim() === '') campos_faltantes.push('Columna 3 - Icono');
                    if(!config.columna_4_icono || config.columna_4_icono.trim() === '') campos_faltantes.push('Columna 4 - Icono');
                }
            }
            else if(tipo === 'text_image_right' || tipo === 'text_image_left')
            {
                if(tipo === 'text_image_right' && config.variante === 'variante_1')
                {
                    if(!config.subtitulo || config.subtitulo.trim() === '') campos_faltantes.push('Subtítulo');
                }
                if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título');
                if(!config.imagen_archivo || config.imagen_archivo.trim() === '') campos_faltantes.push('Imagen');
            }
            else if(tipo === 'hero')
            {
                if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título principal');
                if(!config.imagen_archivo || config.imagen_archivo.trim() === '') campos_faltantes.push('Imagen de fondo');
            }
            else if(tipo === 'text_image')
            {
                if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título');
                if(!config.imagen_archivo || config.imagen_archivo.trim() === '') campos_faltantes.push('Imagen de fondo');
            }
            else if(tipo === 'grid_cards')
            {
                const variante = config.variante || 'imagenes';
                if(variante !== 'patrocinadores' && variante !== 'testimonios')
                {
                    if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título principal');
                }
                if(variante === 'testimonios')
                {
                    if(!config.testimonio_1_texto || config.testimonio_1_texto.trim() === '') campos_faltantes.push('Testimonio 1 - Texto');
                    if(!config.testimonio_2_texto || config.testimonio_2_texto.trim() === '') campos_faltantes.push('Testimonio 2 - Texto');
                    if(!config.testimonio_3_texto || config.testimonio_3_texto.trim() === '') campos_faltantes.push('Testimonio 3 - Texto');
                    if(!config.testimonio_4_texto || config.testimonio_4_texto.trim() === '') campos_faltantes.push('Testimonio 4 - Texto');
                    if(!config.testimonio_1_nombre || config.testimonio_1_nombre.trim() === '') campos_faltantes.push('Testimonio 1 - Nombre');
                    if(!config.testimonio_2_nombre || config.testimonio_2_nombre.trim() === '') campos_faltantes.push('Testimonio 2 - Nombre');
                    if(!config.testimonio_3_nombre || config.testimonio_3_nombre.trim() === '') campos_faltantes.push('Testimonio 3 - Nombre');
                    if(!config.testimonio_4_nombre || config.testimonio_4_nombre.trim() === '') campos_faltantes.push('Testimonio 4 - Nombre');
                }
                else if(variante === 'patrocinadores')
                {
                    if(!config.patrocinador_1_imagen || config.patrocinador_1_imagen.trim() === '') campos_faltantes.push('Imagen 1');
                    if(!config.patrocinador_2_imagen || config.patrocinador_2_imagen.trim() === '') campos_faltantes.push('Imagen 2');
                }
                else if(variante === 'proceso')
                {
                    if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título principal');
                    if(!config.proceso_1_titulo || config.proceso_1_titulo.trim() === '') campos_faltantes.push('Paso 1 - Título');
                    if(!config.proceso_1_texto || config.proceso_1_texto.trim() === '') campos_faltantes.push('Paso 1 - Texto');
                    if(!config.proceso_1_imagen || config.proceso_1_imagen.trim() === '') campos_faltantes.push('Paso 1 - Imagen');
                    if(!config.proceso_2_titulo || config.proceso_2_titulo.trim() === '') campos_faltantes.push('Paso 2 - Título');
                    if(!config.proceso_2_texto || config.proceso_2_texto.trim() === '') campos_faltantes.push('Paso 2 - Texto');
                    if(!config.proceso_2_imagen || config.proceso_2_imagen.trim() === '') campos_faltantes.push('Paso 2 - Imagen');
                    if(!config.proceso_3_titulo || config.proceso_3_titulo.trim() === '') campos_faltantes.push('Paso 3 - Título');
                    if(!config.proceso_3_texto || config.proceso_3_texto.trim() === '') campos_faltantes.push('Paso 3 - Texto');
                    if(!config.proceso_3_imagen || config.proceso_3_imagen.trim() === '') campos_faltantes.push('Paso 3 - Imagen');
                }
                else
                {
                    if(!config.tarjeta_1_titulo || config.tarjeta_1_titulo.trim() === '') campos_faltantes.push('Tarjeta 1 - Título');
                    if(!config.tarjeta_2_titulo || config.tarjeta_2_titulo.trim() === '') campos_faltantes.push('Tarjeta 2 - Título');
                    if(!config.tarjeta_3_titulo || config.tarjeta_3_titulo.trim() === '') campos_faltantes.push('Tarjeta 3 - Título');
                    if(!config.tarjeta_1_texto || config.tarjeta_1_texto.trim() === '') campos_faltantes.push('Tarjeta 1 - Texto');
                    if(!config.tarjeta_2_texto || config.tarjeta_2_texto.trim() === '') campos_faltantes.push('Tarjeta 2 - Texto');
                    if(!config.tarjeta_3_texto || config.tarjeta_3_texto.trim() === '') campos_faltantes.push('Tarjeta 3 - Texto');
                    if(variante === 'imagenes' || variante === 'imagenes_texto_superpuesto')
                    {
                        if(!config.tarjeta_1_imagen || config.tarjeta_1_imagen.trim() === '') campos_faltantes.push('Tarjeta 1 - Imagen');
                        if(!config.tarjeta_2_imagen || config.tarjeta_2_imagen.trim() === '') campos_faltantes.push('Tarjeta 2 - Imagen');
                        if(!config.tarjeta_3_imagen || config.tarjeta_3_imagen.trim() === '') campos_faltantes.push('Tarjeta 3 - Imagen');
                    }
                    else if(variante === 'iconos')
                    {
                        if(!config.icono_1_imagen || config.icono_1_imagen.trim() === '') campos_faltantes.push('Tarjeta 1 - Icono');
                        if(!config.icono_2_imagen || config.icono_2_imagen.trim() === '') campos_faltantes.push('Tarjeta 2 - Icono');
                        if(!config.icono_3_imagen || config.icono_3_imagen.trim() === '') campos_faltantes.push('Tarjeta 3 - Icono');
                    }
                }
            }
            else if(tipo === 'carousel')
            {
                const imagenes = this.obtener_imagenes_carousel();
                const imagenes_con_valor = imagenes.filter(img => img !== null && img !== undefined && img.trim() !== '');
                if(imagenes_con_valor.length === 0)
                {
                    campos_faltantes.push('Al menos una imagen del carrusel');
                }
            }
            else if(tipo === 'text')
            {
                if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título');
                if(!config.texto || config.texto.trim() === '') campos_faltantes.push('Texto');
            }
            else if(tipo === 'video')
            {
                if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título');
                if(!config.video_url || config.video_url.trim() === '') campos_faltantes.push('URL del video');
            }
            else if(tipo === 'grid_imagen_overlay')
            {
                if(!config.overlay_1_imagen || config.overlay_1_imagen.trim() === '') campos_faltantes.push('Imagen 1');
                if(!config.overlay_2_imagen || config.overlay_2_imagen.trim() === '') campos_faltantes.push('Imagen 2');
            }
            else if(tipo === 'video_youtube')
            {
                if(!config.video_url || config.video_url.trim() === '') campos_faltantes.push('URL de YouTube');
            }
            else if(tipo === 'texto_centrado')
            {
                if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título');
                const variante = config.variante || 'tarjeta';
                if(variante === 'tarjeta')
                {
                    if(!config.subtitulo || config.subtitulo.trim() === '') campos_faltantes.push('Subtítulo');
                    if(!config.texto || config.texto.trim() === '') campos_faltantes.push('Texto');
                }
                else if(variante === 'imagen')
                {
                    if(!config.imagen_archivo || config.imagen_archivo.trim() === '') campos_faltantes.push('Imagen');
                    if(config.url_elemento && config.url_elemento.trim() !== '')
                    {
                        const url_trimmed = config.url_elemento.trim();
                        const url_pattern = /^(https?:\/\/|mailto:|tel:|#|\/)/i;
                        const url_pattern_dominio = /^([\da-z\.-]+)\.([a-z\.]{2,6})/i;
                        if(!url_pattern.test(url_trimmed) && !url_pattern_dominio.test(url_trimmed) && url_trimmed.length < 3)
                        {
                            campos_faltantes.push('URL del elemento - formato inválido (debe comenzar con http://, https://, /, #, mailto: o tel:)');
                        }
                    }
                }
                else if(variante === 'icono')
                {
                    if(!config.icono_archivo || config.icono_archivo.trim() === '') campos_faltantes.push('Icono');
                    if(config.url_elemento && config.url_elemento.trim() !== '')
                    {
                        const url_trimmed = config.url_elemento.trim();
                        const url_pattern = /^(https?:\/\/|mailto:|tel:|#|\/)/i;
                        const url_pattern_dominio = /^([\da-z\.-]+)\.([a-z\.]{2,6})/i;
                        if(!url_pattern.test(url_trimmed) && !url_pattern_dominio.test(url_trimmed) && url_trimmed.length < 3)
                        {
                            campos_faltantes.push('URL del elemento - formato inválido (debe comenzar con http://, https://, /, #, mailto: o tel:)');
                        }
                    }
                }
                else if(variante === 'boton')
                {
                    if(!config.boton_texto || config.boton_texto.trim() === '') campos_faltantes.push('Texto del botón');
                    if(!config.boton_tipo || config.boton_tipo.trim() === '') campos_faltantes.push('Tipo de botón');
                    if(!config.boton_link || config.boton_link.trim() === '') campos_faltantes.push('URL/Archivo del botón');
                }
            }
            else if(tipo === 'selector_modalidad')
            {
                if(!config.titulo || config.titulo.trim() === '') campos_faltantes.push('Título');
                if(!config.subtitulo || config.subtitulo.trim() === '') campos_faltantes.push('Subtítulo');
                for(let i = 1; i <= 4; i++)
                {
                    if(config[`fecha_${i}_fecha_inicio`] && config[`fecha_${i}_fecha_inicio`].trim() !== '')
                    {
                        if(!config[`fecha_${i}_tipo`] || config[`fecha_${i}_tipo`].trim() === '') campos_faltantes.push(`Opción ${i} - Tipo`);
                        if(!config[`fecha_${i}_fecha_inicio`] || config[`fecha_${i}_fecha_inicio`].trim() === '') campos_faltantes.push(`Opción ${i} - Fecha inicio`);
                        if(!config[`fecha_${i}_fecha_final`] || config[`fecha_${i}_fecha_final`].trim() === '') campos_faltantes.push(`Opción ${i} - Fecha final`);
                        if(!config[`fecha_${i}_hora_inicio`] || config[`fecha_${i}_hora_inicio`].trim() === '') campos_faltantes.push(`Opción ${i} - Hora inicio`);
                        if(!config[`fecha_${i}_hora_final`] || config[`fecha_${i}_hora_final`].trim() === '') campos_faltantes.push(`Opción ${i} - Hora final`);
                        if(!config[`fecha_${i}_respuesta_lugar`] || config[`fecha_${i}_respuesta_lugar`].trim() === '') campos_faltantes.push(`Opción ${i} - Respuesta Lugar`);
                        if(!config[`fecha_${i}_respuesta_numero_clases`] || config[`fecha_${i}_respuesta_numero_clases`].trim() === '') campos_faltantes.push(`Opción ${i} - Respuesta Número de clases`);
                    }
                }
            }
            return {
                valido: campos_faltantes.length === 0,
                campos: campos_faltantes
            };
        },

        async guardar_configuracion()
        {
            if(!this.bloqueActual || !this.bloqueActual.ID)
            {
                toastr && toastr.error('No hay bloque seleccionado.');
                return;
            }
            const validacion = this.validar_campos_obligatorios();
            if(!validacion.valido)
            {
                let mensaje = 'Debes completar la siguiente información antes de guardar:<br><br><ul>';
                validacion.campos.forEach(campo =>
                {
                    mensaje += `<li>${campo}</li>`;
                });
                mensaje += '</ul>';
                await Swal.fire(
                {
                    title: 'Información incompleta',
                    html: mensaje,
                    icon: 'warning',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#ff9800'
                });
                return;
            }
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Guardando configuración...'
            });
            const url = `${GLOBAL_APISERVER}/private/website/constructor/bloque/config/`;
            const configuraciones_limpias = {};
            for(const clave in this.configuracion)
            {
                const valor = this.configuracion[clave];
                if(valor !== null && valor !== undefined && valor !== '' && valor !== 'null' && valor !== 'undefined')
                {
                    configuraciones_limpias[clave] = valor;
                }
            }
            const estilos_configurables = this.obtener_estilos_configurables();
            const keys_estilos = [];
            for(let i = 0; i < estilos_configurables.length; i++)
            {
                const estilo = estilos_configurables[i];
                for(let j = 0; j < estilo.propiedades.length; j++)
                {
                    const propiedad = estilo.propiedades[j];
                    const nombre_campo = this.obtener_nombre_campo(estilo.tipo, propiedad);
                    keys_estilos.push(nombre_campo);
                }
            }
            keys_estilos.push('bordes_redondeados');
            const keys_enviadas = Object.keys(configuraciones_limpias);
            const keys_estilos_enviadas = keys_enviadas.filter(key => keys_estilos.includes(key));
            const keys_contenido_enviadas = keys_enviadas.filter(key => !keys_estilos.includes(key));
            const claves_a_eliminar = keys_estilos.filter(key => !keys_enviadas.includes(key));
            const payload = {
                ID_BLOQUE: this.bloqueActual.ID,
                configuraciones: configuraciones_limpias,
                claves_a_eliminar: claves_a_eliminar
            };
            const response = await axios.post(url, payload);
            if(response.data && response.data.response === "success")
            {
                toastr && toastr.success('Configuración guardada correctamente.');
                $('#modal-configurar-bloque').modal('hide');
                await this.obtener_paginas();
            }
            else
            {
                const msg = (response.data && response.data.message) || 'No se pudo guardar la configuración';
                toastr && toastr.error(msg);
            }
            KTApp.unblockPage();
        },

        renderizar_vista_previa(bloque)
        {
            if(!bloque.CONFIGURACION) return '<p class="text-muted">Sin configuración</p>';
            const config = bloque.CONFIGURACION;
            if(bloque.KEY_TIPO === 'columns_3')
            {
                const variante = config.variante || 'imagenes';
                const es_iconos = variante === 'iconos';
                const img1_url = es_iconos ? (config.columna_1_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_1_icono) : '') : (config.columna_1_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_1_imagen) : '');
                const img2_url = es_iconos ? (config.columna_2_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_2_icono) : '') : (config.columna_2_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_2_imagen) : '');
                const img3_url = es_iconos ? (config.columna_3_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_3_icono) : '') : (config.columna_3_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_3_imagen) : '');
                const object_fit = es_iconos ? 'contain' : 'cover';
                return `

                    <div style="text-align: center; padding: 20px;">

                        <h3 style="margin-bottom: 20px;">${config.titulo || 'Título'}</h3>

                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img1_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img1_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_1_titulo || 'Columna 1'}</h5>

                                <p>${config.columna_1_texto || 'Texto...'}</p>

                            </div>

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img2_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img2_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_2_titulo || 'Columna 2'}</h5>

                                <p>${config.columna_2_texto || 'Texto...'}</p>

                            </div>

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img3_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img3_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_3_titulo || 'Columna 3'}</h5>

                                <p>${config.columna_3_texto || 'Texto...'}</p>

                            </div>

                        </div>

                        ${config.boton_texto && config.boton_link ? `<div style="margin-top: 20px;"><a href="#" style="padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; display: inline-block;">${config.boton_texto}</a></div>` : ''}

                    </div>

                `;
            }
            else if(bloque.KEY_TIPO === 'text_image_right')
            {
                const img_url = config.imagen_archivo ? (this.global_repo.replace(/\/+$/, '') + '/' + config.imagen_archivo) : '';
                return `

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding: 20px;">

                        <div style="display: flex; flex-direction: column; justify-content: center; min-height: 200px;">

                            <h3>${config.titulo || 'Título'}</h3>

                            <p>${config.texto || 'Texto...'}</p>

                        </div>

                        <div style="background: #f5f5f5; border-radius: 8px; min-height: 200px; max-height: 200px; display: flex; align-items: center; justify-content: center; overflow: hidden;">

                            ${img_url ? `<img src="${img_url}" style="max-width: 100%; max-height: 200px; border-radius: 8px; object-fit: contain;">` : '<p class="text-muted">Sin imagen</p>'}
                        </div>

                    </div>

                `;
            }
            else if(bloque.KEY_TIPO === 'columns_2')
            {
                const variante = config.variante || 'imagenes';
                const es_iconos = variante === 'iconos';
                const img1_url = es_iconos ? (config.columna_1_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_1_icono) : '') : (config.columna_1_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_1_imagen) : '');
                const img2_url = es_iconos ? (config.columna_2_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_2_icono) : '') : (config.columna_2_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_2_imagen) : '');
                const object_fit = es_iconos ? 'contain' : 'cover';
                return `

                    <div style="text-align: center; padding: 20px;">

                        <h3 style="margin-bottom: 20px;">${config.titulo || 'Título'}</h3>

                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img1_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img1_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_1_titulo || 'Columna 1'}</h5>

                                <p>${config.columna_1_texto || 'Texto...'}</p>

                            </div>

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img2_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img2_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_2_titulo || 'Columna 2'}</h5>

                                <p>${config.columna_2_texto || 'Texto...'}</p>

                            </div>

                        </div>

                        ${config.boton_texto && config.boton_link ? `<div style="margin-top: 20px;"><a href="#" style="padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; display: inline-block;">${config.boton_texto}</a></div>` : ''}

                    </div>

                `;
            }
            else if(bloque.KEY_TIPO === 'columns_4')
            {
                const variante = config.variante || 'imagenes';
                const es_iconos = variante === 'iconos';
                const img1_url = es_iconos ? (config.columna_1_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_1_icono) : '') : (config.columna_1_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_1_imagen) : '');
                const img2_url = es_iconos ? (config.columna_2_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_2_icono) : '') : (config.columna_2_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_2_imagen) : '');
                const img3_url = es_iconos ? (config.columna_3_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_3_icono) : '') : (config.columna_3_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_3_imagen) : '');
                const img4_url = es_iconos ? (config.columna_4_icono ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_4_icono) : '') : (config.columna_4_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.columna_4_imagen) : '');
                const object_fit = es_iconos ? 'contain' : 'cover';
                return `

                    <div style="text-align: center; padding: 20px;">

                        <h3 style="margin-bottom: 20px;">${config.titulo || 'Título'}</h3>

                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img1_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img1_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_1_titulo || 'Columna 1'}</h5>

                                <p style="font-size: 0.9em;">${config.columna_1_texto || 'Texto...'}</p>

                            </div>

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img2_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img2_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_2_titulo || 'Columna 2'}</h5>

                                <p style="font-size: 0.9em;">${config.columna_2_texto || 'Texto...'}</p>

                            </div>

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img3_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img3_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_3_titulo || 'Columna 3'}</h5>

                                <p style="font-size: 0.9em;">${config.columna_3_texto || 'Texto...'}</p>

                            </div>

                            <div style="padding: 15px; background: #f5f5f5; border-radius: 8px;">

                                ${img4_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img4_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};"></div>` : `<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin ${es_iconos ? 'icono' : 'imagen'}</p></div>`}

                                <h5>${config.columna_4_titulo || 'Columna 4'}</h5>

                                <p style="font-size: 0.9em;">${config.columna_4_texto || 'Texto...'}</p>

                            </div>

                        </div>

                        ${config.boton_texto && config.boton_link ? `<div style="margin-top: 20px;"><a href="#" style="padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; display: inline-block;">${config.boton_texto}</a></div>` : ''}

                    </div>

                `;
            }
            else if(bloque.KEY_TIPO === 'text_image_left')
            {
                const img_url = config.imagen_archivo ? (this.global_repo.replace(/\/+$/, '') + '/' + config.imagen_archivo) : '';
                return `

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding: 20px;">

                        <div style="background: #f5f5f5; border-radius: 8px; min-height: 200px; max-height: 200px; display: flex; align-items: center; justify-content: center; overflow: hidden;">

                            ${img_url ? `<img src="${img_url}" style="max-width: 100%; max-height: 200px; border-radius: 8px; object-fit: contain;">` : '<p class="text-muted">Sin imagen</p>'}

                        </div>

                        <div style="display: flex; flex-direction: column; justify-content: center; min-height: 200px;">

                            <h3>${config.titulo || 'Título'}</h3>

                            <p>${config.texto || 'Texto...'}</p>

                        </div>

                    </div>

                `;
            }
            else if(bloque.KEY_TIPO === 'hero')
            {
                const img_url = config.imagen_archivo ? (this.global_repo.replace(/\/+$/, '') + '/' + config.imagen_archivo) : '';
                return `

                    <div style="position: relative; padding: 60px 20px; text-align: center; background: ${img_url ? `url('${img_url}')` : '#f5f5f5'}; background-size: cover; background-position: center; border-radius: 8px; min-height: 300px; display: flex; flex-direction: column; justify-content: center; align-items: center;">

                        ${img_url ? '<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3); border-radius: 8px;"></div>' : ''}

                        <div style="position: relative; z-index: 1; color: ${img_url ? '#fff' : '#333'};">

                            <h2 style="margin-bottom: 15px; font-size: 2.5em;">${config.titulo || 'Título principal'}</h2>

                            <p style="margin-bottom: 20px; font-size: 1.2em;">${config.subtitulo || 'Subtítulo'}</p>

                            ${config.boton_texto ? `<button style="padding: 12px 30px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">${config.boton_texto}</button>` : ''}

                        </div>

                    </div>

                `;
            }
            else if(bloque.KEY_TIPO === 'text_image')
            {
                const img_url = config.imagen_archivo ? (this.global_repo.replace(/\/+$/, '') + '/' + config.imagen_archivo) : '';
                return `

                    <div style="position: relative; padding: 150px 20px; text-align: center; background: ${img_url ? `url('${img_url}')` : '#f5f5f5'}; background-size: cover; background-position: center; border-radius: 8px; min-height: 400px; display: flex; flex-direction: column; justify-content: center; align-items: center;">

                        <div style="max-width: 850px; position: relative; z-index: 1; color: ${img_url ? '#fff' : '#333'};">

                            <h2 style="margin-bottom: 30px; font-size: 3em; font-weight: 400;">${config.titulo || 'Título'}</h2>

                            <p style="font-size: 1.1em; line-height: 1.6;">${config.texto || 'Texto descriptivo...'}</p>

                        </div>

                    </div>

                `;
            }
            else if(bloque.KEY_TIPO === 'grid_cards')
            {
                const variante = config.variante || 'imagenes';
                if(variante === 'patrocinadores')
                {
                    const img1_url = config.patrocinador_1_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.patrocinador_1_imagen) : '';
                    const img2_url = config.patrocinador_2_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.patrocinador_2_imagen) : '';
                    const img3_url = config.patrocinador_3_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.patrocinador_3_imagen) : '';
                    const img4_url = config.patrocinador_4_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.patrocinador_4_imagen) : '';
                    const imagenes = [img1_url, img2_url, img3_url, img4_url].filter(url => url !== '');
                    return `
                        <div style="padding: 20px;">
                            ${config.titulo ? `<h3 style="text-align: center; margin-bottom: 30px;">${config.titulo}</h3>` : ''}
                            <div style="display: grid; grid-template-columns: repeat(${imagenes.length > 0 ? imagenes.length : 2}, 1fr); gap: 20px; max-width: 800px; margin: 0 auto;">
                                ${img1_url ? `<div style="padding: 15px; background: #f5f5f5; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><div style="height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img1_url}" style="width: 100%; height: 100%; object-fit: contain;"></div></div>` : ''}
                                ${img2_url ? `<div style="padding: 15px; background: #f5f5f5; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><div style="height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img2_url}" style="width: 100%; height: 100%; object-fit: contain;"></div></div>` : ''}
                                ${img3_url ? `<div style="padding: 15px; background: #f5f5f5; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><div style="height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img3_url}" style="width: 100%; height: 100%; object-fit: contain;"></div></div>` : ''}
                                ${img4_url ? `<div style="padding: 15px; background: #f5f5f5; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><div style="height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img4_url}" style="width: 100%; height: 100%; object-fit: contain;"></div></div>` : ''}
                            </div>
                        </div>
                    `;
                }
                else if(variante === 'proceso')
                {
                    const img1_url = config.proceso_1_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.proceso_1_imagen) : '';
                    const img2_url = config.proceso_2_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.proceso_2_imagen) : '';
                    const img3_url = config.proceso_3_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.proceso_3_imagen) : '';
                    const img4_url = config.proceso_4_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.proceso_4_imagen) : '';
                    return `
                        <div style="padding: 20px;">
                            ${config.titulo ? `<h3 style="text-align: center; margin-bottom: 20px;">${config.titulo}</h3>` : ''}
                            ${config.texto_titulo ? `<p style="text-align: center; margin-bottom: 30px;">${config.texto_titulo}</p>` : ''}
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
                                <div style="padding: 15px; background: #f5f5f5; border-radius: 8px; text-align: center;">
                                    ${img1_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img1_url}" style="width: 100%; height: 100%; object-fit: cover;"></div>` : '<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin imagen</p></div>'}
                                    <h5>${config.proceso_1_titulo || 'Paso 1'}</h5>
                                    <p style="font-size: 0.9em;">${config.proceso_1_texto || 'Texto...'}</p>
                                </div>
                                <div style="padding: 15px; background: #f5f5f5; border-radius: 8px; text-align: center;">
                                    ${img2_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img2_url}" style="width: 100%; height: 100%; object-fit: cover;"></div>` : '<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin imagen</p></div>'}
                                    <h5>${config.proceso_2_titulo || 'Paso 2'}</h5>
                                    <p style="font-size: 0.9em;">${config.proceso_2_texto || 'Texto...'}</p>
                                </div>
                                <div style="padding: 15px; background: #f5f5f5; border-radius: 8px; text-align: center;">
                                    ${img3_url ? `<div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img3_url}" style="width: 100%; height: 100%; object-fit: cover;"></div>` : '<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin imagen</p></div>'}
                                    <h5>${config.proceso_3_titulo || 'Paso 3'}</h5>
                                    <p style="font-size: 0.9em;">${config.proceso_3_texto || 'Texto...'}</p>
                                </div>
                                ${img4_url ? `<div style="padding: 15px; background: #f5f5f5; border-radius: 8px; text-align: center;">
                                    <div style="margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img4_url}" style="width: 100%; height: 100%; object-fit: cover;"></div>
                                    <h5>${config.proceso_4_titulo || 'Paso 4'}</h5>
                                    <p style="font-size: 0.9em;">${config.proceso_4_texto || 'Texto...'}</p>
                                </div>` : ''}
                            </div>
                        </div>
                    `;
                }
                else if(variante === 'testimonios')
                {
                    return `
                        <div style="padding: 20px;">
                            ${config.titulo ? `<h3 style="text-align: center; margin-bottom: 30px;">${config.titulo}</h3>` : ''}
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
                                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center;">
                                    <p style="font-style: italic; margin-bottom: 15px;">${config.testimonio_1_texto || 'Testimonio 1...'}</p>
                                    <h5>${config.testimonio_1_nombre || 'Nombre 1'}</h5>
                                </div>
                                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center;">
                                    <p style="font-style: italic; margin-bottom: 15px;">${config.testimonio_2_texto || 'Testimonio 2...'}</p>
                                    <h5>${config.testimonio_2_nombre || 'Nombre 2'}</h5>
                                </div>
                                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center;">
                                    <p style="font-style: italic; margin-bottom: 15px;">${config.testimonio_3_texto || 'Testimonio 3...'}</p>
                                    <h5>${config.testimonio_3_nombre || 'Nombre 3'}</h5>
                                </div>
                                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center;">
                                    <p style="font-style: italic; margin-bottom: 15px;">${config.testimonio_4_texto || 'Testimonio 4...'}</p>
                                    <h5>${config.testimonio_4_nombre || 'Nombre 4'}</h5>
                                </div>
                            </div>
                        </div>
                    `;
                }
                else
                {
                    const es_iconos = variante === 'iconos';
                    const img1_url = es_iconos ? (config.icono_1_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.icono_1_imagen) : '') : (config.tarjeta_1_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.tarjeta_1_imagen) : '');
                    const img2_url = es_iconos ? (config.icono_2_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.icono_2_imagen) : '') : (config.tarjeta_2_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.tarjeta_2_imagen) : '');
                    const img3_url = es_iconos ? (config.icono_3_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.icono_3_imagen) : '') : (config.tarjeta_3_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.tarjeta_3_imagen) : '');
                    const img4_url = es_iconos ? (config.icono_4_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.icono_4_imagen) : '') : (config.tarjeta_4_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.tarjeta_4_imagen) : '');
                    const mostrar_texto_superpuesto = variante === 'imagenes_texto_superpuesto';
                    const object_fit = es_iconos ? 'contain' : 'cover';
                    return `
    
                        <div style="padding: 20px;">
    
                            <h3 style="text-align: center; margin-bottom: 30px;">${config.titulo || 'Título principal'}</h3>
    
                            ${config.texto_titulo ? `<p style="text-align: center; margin-bottom: 30px;">${config.texto_titulo}</p>` : ''}
    
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
    
                                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center; position: relative;">
    
                                    ${img1_url ? `<div style="position: relative; margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px;"><img src="${img1_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};">${mostrar_texto_superpuesto && config.tarjeta_1_texto_superpuesto ? `<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(79, 102, 84, 0.5); display: flex; align-items: center; justify-content: center;"><h5 style="color: #FFF6ED; margin: 0; padding: 0 20px; text-align: center;">${config.tarjeta_1_texto_superpuesto}</h5></div>` : ''}</div>` : '<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin imagen</p></div>'}
    
                                    <h5>${config.tarjeta_1_titulo || 'Tarjeta 1'}</h5>
    
                                    <p>${config.tarjeta_1_texto || 'Texto...'}</p>
    
                                </div>
    
                                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center; position: relative;">
    
                                    ${img2_url ? `<div style="position: relative; margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px;"><img src="${img2_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};">${mostrar_texto_superpuesto && config.tarjeta_2_texto_superpuesto ? `<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(79, 102, 84, 0.5); display: flex; align-items: center; justify-content: center;"><h5 style="color: #FFF6ED; margin: 0; padding: 0 20px; text-align: center;">${config.tarjeta_2_texto_superpuesto}</h5></div>` : ''}</div>` : '<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin imagen</p></div>'}
    
                                    <h5>${config.tarjeta_2_titulo || 'Tarjeta 2'}</h5>
    
                                    <p>${config.tarjeta_2_texto || 'Texto...'}</p>
    
                                </div>
    
                                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center; position: relative;">
    
                                    ${img3_url ? `<div style="position: relative; margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px;"><img src="${img3_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};">${mostrar_texto_superpuesto && config.tarjeta_3_texto_superpuesto ? `<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(79, 102, 84, 0.5); display: flex; align-items: center; justify-content: center;"><h5 style="color: #FFF6ED; margin: 0; padding: 0 20px; text-align: center;">${config.tarjeta_3_texto_superpuesto}</h5></div>` : ''}</div>` : '<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin imagen</p></div>'}
    
                                    <h5>${config.tarjeta_3_titulo || 'Tarjeta 3'}</h5>
    
                                    <p>${config.tarjeta_3_texto || 'Texto...'}</p>
    
                                </div>
    
                                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center; position: relative;">
    
                                    ${img4_url ? `<div style="position: relative; margin-bottom: 15px; height: 150px; width: 100%; overflow: hidden; border-radius: 8px;"><img src="${img4_url}" style="width: 100%; height: 100%; object-fit: ${object_fit};">${mostrar_texto_superpuesto && config.tarjeta_4_texto_superpuesto ? `<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(79, 102, 84, 0.5); display: flex; align-items: center; justify-content: center;"><h5 style="color: #FFF6ED; margin: 0; padding: 0 20px; text-align: center;">${config.tarjeta_4_texto_superpuesto}</h5></div>` : ''}</div>` : '<div style="height: 150px; background: #ddd; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin imagen</p></div>'}
    
                                    <h5>${config.tarjeta_4_titulo || 'Tarjeta 4'}</h5>
    
                                    <p>${config.tarjeta_4_texto || 'Texto...'}</p>
    
                                </div>
    
                            </div>
    
                        </div>
    
                    `;
                }
            }
            else if(bloque.KEY_TIPO === 'grid_imagen_overlay')
            {
                const img1_url = config.overlay_1_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.overlay_1_imagen) : '';
                const img2_url = config.overlay_2_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.overlay_2_imagen) : '';
                const img3_url = config.overlay_3_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + config.overlay_3_imagen) : '';
                const imagenes = [img1_url, img2_url, img3_url].filter(url => url !== '');
                const num_imagenes = imagenes.length || 3;
                return `
                    <div style="padding: 20px;">
                        ${config.titulo ? `<h3 style="text-align: center; margin-bottom: 30px;">${config.titulo}</h3>` : ''}
                        <div style="display: grid; grid-template-columns: repeat(${num_imagenes}, 1fr); gap: 15px; max-width: 900px; margin: 0 auto;">
                            ${img1_url ? `<div style="position: relative; height: 200px; width: 100%; overflow: hidden; border-radius: 8px;"><img src="${img1_url}" style="width: 100%; height: 100%; object-fit: cover;"><div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(106, 120, 103, 0.6); display: flex; align-items: center; justify-content: center;"><p style="color: #fff; margin: 0; padding: 0 20px; text-align: center;">${config.overlay_1_texto || 'Texto overlay'}</p></div></div>` : ''}
                            ${img2_url ? `<div style="position: relative; height: 200px; width: 100%; overflow: hidden; border-radius: 8px;"><img src="${img2_url}" style="width: 100%; height: 100%; object-fit: cover;"><div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(106, 120, 103, 0.6); display: flex; align-items: center; justify-content: center;"><p style="color: #fff; margin: 0; padding: 0 20px; text-align: center;">${config.overlay_2_texto || 'Texto overlay'}</p></div></div>` : ''}
                            ${img3_url ? `<div style="position: relative; height: 200px; width: 100%; overflow: hidden; border-radius: 8px;"><img src="${img3_url}" style="width: 100%; height: 100%; object-fit: cover;"><div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(106, 120, 103, 0.6); display: flex; align-items: center; justify-content: center;"><p style="color: #fff; margin: 0; padding: 0 20px; text-align: center;">${config.overlay_3_texto || 'Texto overlay'}</p></div></div>` : ''}
                        </div>
                    </div>
                `;
            }
            else if(bloque.KEY_TIPO === 'texto_centrado')
            {
                const variante = config.variante || 'tarjeta';
                if(variante === 'tarjeta')
                {
                    return `
                        <div style="padding: 40px; text-align: center; background: #f5f5f5; border-radius: 8px;">
                            <h2 style="margin-bottom: 20px; font-size: 2em;">${config.titulo || 'Título'}</h2>
                            ${config.subtitulo ? `<h3 style="margin-bottom: 20px; font-size: 1.5em; color: #666;">${config.subtitulo}</h3>` : ''}
                            ${config.texto ? `<p style="line-height: 1.8; font-size: 1.1em; max-width: 800px; margin: 0 auto;">${config.texto}</p>` : '<p style="color: #999;">Texto descriptivo...</p>'}
                        </div>
                    `;
                }
                else if(variante === 'imagen')
                {
                    const img_url = config.imagen_archivo ? (this.global_repo.replace(/\/+$/, '') + '/' + config.imagen_archivo) : '';
                    return `
                        <div style="padding: 40px; text-align: center; background: #f5f5f5; border-radius: 8px;">
                            <h2 style="margin-bottom: 30px; font-size: 2em;">${config.titulo || 'Título'}</h2>
                            ${img_url ? `<div style="max-width: 600px; margin: 0 auto; height: 300px; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${img_url}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;"></div>` : '<div style="height: 300px; background: #ddd; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin imagen</p></div>'}
                        </div>
                    `;
                }
                else if(variante === 'icono')
                {
                    const icono_url = config.icono_archivo ? (this.global_repo.replace(/\/+$/, '') + '/' + config.icono_archivo) : '';
                    return `
                        <div style="padding: 40px; text-align: center; background: #f5f5f5; border-radius: 8px;">
                            <h2 style="margin-bottom: 30px; font-size: 2em;">${config.titulo || 'Título'}</h2>
                            ${icono_url ? `<div style="max-width: 200px; margin: 0 auto 20px auto; height: 200px; overflow: hidden; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff;"><img src="${icono_url}" style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;"></div>` : '<div style="height: 200px; width: 200px; margin: 0 auto 20px auto; background: #ddd; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><p class="text-muted">Sin icono</p></div>'}
                        </div>
                    `;
                }
                else if(variante === 'boton')
                {
                    return `
                        <div style="padding: 40px; text-align: center; background: #f5f5f5; border-radius: 8px;">
                            <h2 style="margin-bottom: 30px; font-size: 2em;">${config.titulo || 'Título'}</h2>
                            ${config.boton_texto ? `<a href="#" style="display: inline-block; padding: 12px 30px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">${config.boton_texto}</a>` : '<p style="color: #999;">Agrega un botón</p>'}
                        </div>
                    `;
                }
                return '<p class="text-muted">Vista previa no disponible</p>';
            }
            else if(bloque.KEY_TIPO === 'carousel')
            {
                const imagenes = [];
                let index = 0;
                while(true)
                {
                    const key = `carousel_imagen_${index}`;
                    if(config[key])
                    {
                        imagenes.push(config[key]);
                        index++;
                    }
                    else
                    {
                        break;
                    }
                }
                if(imagenes.length === 0)
                {
                    return `
    
                            <div style="text-align: center; padding: 40px; background: #f5f5f5; border-radius: 8px;">
    
                                <i class="fas fa-images" style="font-size: 3em; color: #ccc; margin-bottom: 15px;"></i>
    
                                <p class="text-muted">Agrega imágenes al carrusel</p>
    
                    </div>
    
                        `;
                }
                const primera_imagen = imagenes[0];
                const img_url = primera_imagen ? (this.global_repo.replace(/\/+$/, '') + '/' + primera_imagen) : '';
                return `
    
                        <div style="position: relative; padding: 20px; background: #f5f5f5; border-radius: 8px;">
    
                            <div style="position: relative; width: 100%; height: 300px; overflow: hidden; border-radius: 8px; background: #ddd;">
    
                                ${img_url ? `<img src="${img_url}" style="width: 100%; height: 100%; object-fit: cover;">` : '<div style="display: flex; align-items: center; justify-content: center; height: 100%;"><p class="text-muted">Sin imagen</p></div>'}
    
                                ${imagenes.length > 1 ? `
    
                                    <div style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
    
                                        <i class="fas fa-chevron-left"></i>
    
                                    </div>
    
                                    <div style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
    
                                        <i class="fas fa-chevron-right"></i>
    
                                    </div>
    
                                    <div style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px;">
    
                                        ${imagenes.map((img, idx) => `<div style="width: 10px; height: 10px; border-radius: 50%; background: ${idx === 0 ? '#fff' : 'rgba(255,255,255,0.5)'};"></div>`).join('')}
    
                                    </div>
    
                                ` : ''}
    
                            </div>
    
                            <p class="text-muted text-center mt-2 mb-0" style="font-size: 0.9em;">${imagenes.length} imagen${imagenes.length !== 1 ? 'es' : ''}</p>
    
                        </div>
    
                    `;
            }
            else if(bloque.KEY_TIPO === 'text')
            {
                return `

                    <div style="padding: 30px;">

                        <h3 style="margin-bottom: 20px;">${config.titulo || 'Título'}</h3>

                        <p style="line-height: 1.6;">${config.texto || 'Texto del contenido...'}</p>

                    </div>

                `;
            }
            else if(bloque.KEY_TIPO === 'video')
            {
                return `

                    <div style="padding: 20px; text-align: center; background: #f5f5f5; border-radius: 8px;">

                        <h3 style="margin-bottom: 15px;">${config.titulo || 'Video'}</h3>

                        <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background: #000; border-radius: 8px;">

                            ${config.video_url ? `<iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" src="${config.video_url}" frameborder="0" allowfullscreen></iframe>` : '<div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #fff;">Sin video</div>'}

                        </div>

                    </div>

                `;
            }
            return '<p class="text-muted">Vista previa no disponible</p>';
        },

        async mover_bloque_up(pagina_nombre, index)
        {
            if(index === 0) return;
            const bloques_temp = [...this.bloques];
            [bloques_temp[index], bloques_temp[index - 1]] = [bloques_temp[index - 1], bloques_temp[index]];
            await this.reordenar_bloques(bloques_temp);
        },

        async mover_bloque_down(pagina_nombre, index)
        {
            if(index === this.bloques.length - 1) return;
            const bloques_temp = [...this.bloques];
            [bloques_temp[index], bloques_temp[index + 1]] = [bloques_temp[index + 1], bloques_temp[index]];
            await this.reordenar_bloques(bloques_temp);
        },

        async reordenar_bloques(bloques_ordenados)
        {
            if(!this.id_pagina) return;
            const bloques_payload = bloques_ordenados.map((bloque, idx) => (
            {
                ID: bloque.ID,
                ORDEN: idx + 1
            }));
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Reordenando bloques...'
            });
            const url = `${GLOBAL_APISERVER}/private/website/constructor/bloques/reordenar/`;
            const payload = {
                ID_PAGINA: this.id_pagina,
                bloques: bloques_payload
            };
            const response = await axios.put(url, payload);
            if(response.data && response.data.response === "success")
            {
                await this.obtener_paginas();
            }
            else
            {
                const msg = (response.data && response.data.message) || 'No se pudo reordenar los bloques';
                toastr && toastr.error(msg);
            }
            KTApp.unblockPage();
        },

        async archivar_bloque(id)
        {
            if(!id) return toastr && toastr.error('ID inválido');
            const { isConfirmed } = await Swal.fire(
            {
                title: '¿Eliminar este bloque?',
                text: 'Se eliminará este bloque de la página.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            });
            if(!isConfirmed) return;
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'danger',
                message: 'Archivando bloque...'
            });
            const url = `${GLOBAL_APISERVER}/private/website/constructor/bloque/?id=${id}`;
            const response = await axios.delete(url);
            if(response.data && response.data.response === "success")
            {
                toastr && toastr.success('Bloque archivado.');
                await this.obtener_paginas();
            }
            else
            {
                const msg = (response.data && response.data.message) || 'No se pudo archivar el bloque';
                toastr && toastr.error(msg);
            }
            KTApp.unblockPage();
        },

        async desarchivar_bloque(id)
        {
            if(!id) return toastr && toastr.error('ID inválido');
            const { isConfirmed } = await Swal.fire(
            {
                title: '¿Desarchivar este bloque?',
                text: 'Esta acción lo volverá a mostrar en la página.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, desarchivar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            });
            if(!isConfirmed) return;
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Desarchivando bloque...'
            });
            const url = `${GLOBAL_APISERVER}/private/website/constructor/bloque/desarchivar/?id=${id}`;
            const response = await axios.put(url);
            if(response.data && response.data.response === "success")
            {
                toastr && toastr.success('Bloque desarchivado.');
                await this.obtener_paginas();
            }
            else
            {
                const msg = (response.data && response.data.message) || 'No se pudo desarchivar el bloque';
                toastr && toastr.error(msg);
            }
            KTApp.unblockPage();
        },

        guardar_todo()
        {
            toastr && toastr.success('Cambios guardados correctamente.');
        },

        abrir_modal_upload(campo)
        {
            this.campo_imagen_actual = campo;
            this.imagen_modal_cargada = false;
            this.nombre_archivo_modal = '';
            this.$nextTick(() =>
            {
                if(campo === 'boton_link' && this.configuracion.boton_link)
                {
                    $("#uploaderImagenImg").attr("src", "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 384 512'%3E%3Cpath fill='%23dc3545' d='M369.9 97.9L286 14C277 5 264.8-.1 252.1-.1H48C21.5 0 0 21.5 0 48v416c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48V131.9c0-12.7-5.1-25-14.1-34zM332.1 128H256V51.9l76.1 76.1zM48 464V48h160v104c0 13.3 10.7 24 24 24h104v288H48z'/%3E%3C/svg%3E");
                    $("#uploaderImagenImg").attr("data-filename", this.configuracion.boton_link);
                    $("#uploaderImagenImg").attr("data-tipo", "pdf");
                    const nombre_archivo = this.configuracion.boton_link.split('/').pop();
                    $("#uploaderImagenImg").attr("data-nombre-archivo", nombre_archivo);
                    this.nombre_archivo_modal = nombre_archivo;
                    this.imagen_modal_cargada = true;
                }
                else
                {
                    $("#uploaderImagenImg").attr("src", "assets/images/sin-imagen.jpg");
                    $("#uploaderImagenImg").removeAttr("data-filename");
                    $("#uploaderImagenImg").removeAttr("data-tipo");
                    $("#uploaderImagenImg").removeAttr("data-nombre-archivo");
                }
            });
            $('#modal-upload').modal('show');
        },

        on_drag_over(evt)
        {
            evt.preventDefault();
            document.getElementById('dropzone-upload-imagen').classList.add('dragover');
        },

        on_drag_leave(evt)
        {
            evt.preventDefault();
            document.getElementById('dropzone-upload-imagen').classList.remove('dragover');
        },

        on_drop_file(evt)
        {
            evt.preventDefault();
            document.getElementById('dropzone-upload-imagen').classList.remove('dragover');
            const file = evt.dataTransfer.files[0];
            if(file) this.manejar_subida_archivo_modal(
            {
                target:
                {
                    files: [file]
                }
            });
        },

        abrir_selector_archivo()
        {
            const fileInput = document.getElementById('fileInputModal');
            if(fileInput)
            {
                fileInput.click();
            }
        },

        async manejar_subida_archivo_modal(evt)
        {
            const file = (evt && evt.target && evt.target.files && evt.target.files[0]) || null;
            if(!file) return;
            const es_imagen = file.type.startsWith('image/');
            const es_pdf = file.type === 'application/pdf';
            if(!es_imagen && !es_pdf)
            {
                await Swal.fire(
                {
                    title: 'Archivo no válido',
                    text: 'Solo se permiten archivos de imagen (JPG, PNG, GIF, WEBP) o PDF.',
                    icon: 'error',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            const fd = new FormData();
            fd.append('myFile', file);
            const url = `${GLOBAL_APISERVER}/public/repository/upload/`;
            KTApp.block('#modal-upload .modal-content',
            {
                overlayColor: '#000000',
                state: 'primary',
                message: es_pdf ? 'Subiendo PDF...' : 'Subiendo imagen...'
            });
            const resp = await axios.post(url, fd, { headers: { token: GLOBAL_TOKEN, 'Content-Type': 'multipart/form-data' } });
            KTApp.unblock('#modal-upload .modal-content');
            const data = resp && resp.data ? resp.data : {};
            if(data.response === 'ok' || data.response === 'success')
            {
                const filename = data.filename || data.file || '';
                if(!filename)
                {
                    toastr && toastr.error('No se recibió el nombre de archivo desde el servidor.');
                    return;
                }
                const repo = (GLOBAL_PUBLIC_REPO || '').replace(/\/+$/, '');
                const nueva_url = repo + "/" + filename + "?t=" + Date.now();
                if(es_pdf)
                {
                    $("#uploaderImagenImg").attr("src", "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 384 512'%3E%3Cpath fill='%23dc3545' d='M369.9 97.9L286 14C277 5 264.8-.1 252.1-.1H48C21.5 0 0 21.5 0 48v416c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48V131.9c0-12.7-5.1-25-14.1-34zM332.1 128H256V51.9l76.1 76.1zM48 464V48h160v104c0 13.3 10.7 24 24 24h104v288H48z'/%3E%3C/svg%3E");
                    $("#uploaderImagenImg").attr("data-filename", filename);
                    $("#uploaderImagenImg").attr("data-tipo", "pdf");
                    $("#uploaderImagenImg").attr("data-nombre-archivo", file.name);
                    this.nombre_archivo_modal = file.name;
                }
                else
                {
                    $("#uploaderImagenImg").attr("src", nueva_url);
                    $("#uploaderImagenImg").attr("data-filename", filename);
                    $("#uploaderImagenImg").attr("data-tipo", "imagen");
                    this.nombre_archivo_modal = '';
                }
                this.imagen_modal_cargada = true;
                toastr && toastr.success(es_pdf ? 'PDF cargado. Haz clic en "Aceptar" para confirmar.' : 'Imagen cargada. Haz clic en "Aceptar" para confirmar.');
            }
            else
            {
                await Swal.fire(
                {
                    title: 'Error al subir',
                    text: data.message || 'Error al subir la imagen.',
                    icon: 'error',
                    confirmButtonText: 'Entendido'
                });
            }
        },

        restaurar_estado_modal()
        {
            this.$nextTick(() =>
            {
                const $modal_upload = $('#modal-upload');
                if($modal_upload.length && $modal_upload.hasClass('show'))
                {
                    $modal_upload.modal('handleUpdate');
                    if(!$('body').hasClass('modal-open'))
                    {
                        $('body').addClass('modal-open');
                    }
                    const scrollbar_width = window.innerWidth - document.documentElement.clientWidth;
                    if(scrollbar_width > 0)
                    {
                        $('body').css('padding-right', scrollbar_width + 'px');
                    }
                }
            });
        },

        listener_btn_upload_aceptar()
        {
            const filename = $("#uploaderImagenImg").attr("data-filename");
            if(!filename)
            {
                Swal.fire(
                {
                    title: 'Sin archivo',
                    text: 'No se ha seleccionado ningún archivo.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            if(this.campo_imagen_actual)
            {
                if(this.campo_imagen_actual.startsWith('carousel_imagen_'))
                {
                    const index = parseInt(this.campo_imagen_actual.replace('carousel_imagen_', ''));
                    const imagenes = this.obtener_imagenes_carousel();
                    while(imagenes.length <= index)
                    {
                        imagenes.push(null);
                    }
                    imagenes[index] = filename;
                    this.actualizar_configuracion_carousel(imagenes);
                }
                else
                {
                    this.configuracion[this.campo_imagen_actual] = filename;
                }
            }
            const repo = (GLOBAL_PUBLIC_REPO || '').replace(/\/+$/, '');
            const nueva_url = repo + "/" + filename + "?t=" + Date.now();
            $("#modal-upload").modal("hide");
            this.imagen_modal_cargada = false;
            this.campo_imagen_actual = null;
            this.nombre_archivo_modal = '';
        },

        obtener_imagenes_carousel()
        {
            if(!this.configuracion) return [null];
            const imagenes = [];
            let index = 0;
            while(true)
            {
                const key = `carousel_imagen_${index}`;
                if(key in this.configuracion)
                {
                    imagenes.push(this.configuracion[key] || null);
                    index++;
                }
                else
                {
                    break;
                }
            }
            if(imagenes.length === 0)
            {
                imagenes.push(null);
            }
            return imagenes;
        },

        agregar_imagen_carousel()
        {
            const imagenes = this.obtener_imagenes_carousel();
            imagenes.push(null);
            this.actualizar_configuracion_carousel(imagenes);
        },

        eliminar_imagen_carousel(index)
        {
            const imagenes = this.obtener_imagenes_carousel();
            imagenes.splice(index, 1);
            this.actualizar_configuracion_carousel(imagenes);
        },

        actualizar_configuracion_carousel(imagenes)
        {
            for(let i = 0; i < imagenes.length; i++)
            {
                const key = `carousel_imagen_${i}`;
                this.$set(this.configuracion, key, imagenes[i] || null);
            }
            for(let i = imagenes.length; i < 20; i++)
            {
                const key = `carousel_imagen_${i}`;
                if(key in this.configuracion)
                {
                    delete this.configuracion[key];
                }
            }
        },

        sanitizar_id_pagina(nombre)
        {
            if(!nombre) return '';
            return String(nombre).replace(/[^a-zA-Z0-9_]/g, '_');
        },

        formatear_fecha_espanol: function(fecha_yyyy_mm_dd)
        {
            if(!fecha_yyyy_mm_dd) return '';
            const meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
            const partes = fecha_yyyy_mm_dd.split('-');
            if(partes.length !== 3) return '';
            const dia = parseInt(partes[2], 10);
            const mes = parseInt(partes[1], 10) - 1;
            if(mes < 0 || mes > 11) return '';
            const mes_nombre = meses[mes];
            const mes_capitalizado = mes_nombre.charAt(0).toUpperCase() + mes_nombre.slice(1);
            return `${dia} de ${mes_capitalizado}`;
        },

        formatear_hora_12_horas: function(hora_hh_mm)
        {
            if(!hora_hh_mm) return '';
            const partes = hora_hh_mm.split(':');
            if(partes.length < 2) return '';
            let horas = parseInt(partes[0], 10);
            const minutos = partes[1];
            const ampm = horas >= 12 ? 'pm' : 'am';
            horas = horas % 12;
            if(horas === 0) horas = 12;
            return `${horas}:${minutos} ${ampm}`;
        },

        obtener_dia_semana: function(fecha_yyyy_mm_dd)
        {
            if(!fecha_yyyy_mm_dd) return '';
            const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
            const partes = fecha_yyyy_mm_dd.split('-');
            if(partes.length !== 3) return '';
            const fecha = new Date(parseInt(partes[0], 10), parseInt(partes[1], 10) - 1, parseInt(partes[2], 10));
            if(isNaN(fecha.getTime())) return '';
            return dias[fecha.getDay()];
        },

        generar_fecha_formateada: function(opcion_num)
        {
            if(!this.configuracion) return '';
            const fecha_inicio = this.configuracion[`fecha_${opcion_num}_fecha_inicio`];
            const fecha_final = this.configuracion[`fecha_${opcion_num}_fecha_final`];
            if(!fecha_inicio || !fecha_final) return '';
            const inicio_formateado = this.formatear_fecha_espanol(fecha_inicio);
            const final_formateado = this.formatear_fecha_espanol(fecha_final);
            if(!inicio_formateado || !final_formateado) return '';
            return `${inicio_formateado} - ${final_formateado}`;
        },

        generar_hora_formateada: function(opcion_num)
        {
            if(!this.configuracion) return '';
            const hora_inicio = this.configuracion[`fecha_${opcion_num}_hora_inicio`];
            const hora_final = this.configuracion[`fecha_${opcion_num}_hora_final`];
            if(!hora_inicio || !hora_final) return '';
            const inicio_formateado = this.formatear_hora_12_horas(hora_inicio);
            const final_formateado = this.formatear_hora_12_horas(hora_final);
            if(!inicio_formateado || !final_formateado) return '';
            return `${inicio_formateado} - ${final_formateado}`;
        },

        generar_respuesta_horario: function(opcion_num)
        {
            if(!this.configuracion) return '';
            const fecha_inicio = this.configuracion[`fecha_${opcion_num}_fecha_inicio`];
            const hora_inicio = this.configuracion[`fecha_${opcion_num}_hora_inicio`];
            const hora_final = this.configuracion[`fecha_${opcion_num}_hora_final`];
            if(!fecha_inicio || !hora_inicio || !hora_final) return '';
            const dia_semana = this.obtener_dia_semana(fecha_inicio);
            const inicio_formateado = this.formatear_hora_12_horas(hora_inicio);
            const final_formateado = this.formatear_hora_12_horas(hora_final);
            if(!dia_semana || !inicio_formateado || !final_formateado) return '';
            return `${dia_semana}, ${inicio_formateado} - ${final_formateado}.`;
        }
    },

    watch:
    {
        configuracion:
        {
            handler: function(newVal)
            {
                if(!newVal) return;
                for(let i = 1; i <= 4; i++)
                {
                    const fecha_inicio = newVal[`fecha_${i}_fecha_inicio`];
                    const fecha_final = newVal[`fecha_${i}_fecha_final`];
                    const hora_inicio = newVal[`fecha_${i}_hora_inicio`];
                    const hora_final = newVal[`fecha_${i}_hora_final`];
                    if(fecha_inicio && fecha_final)
                    {
                        this.$set(newVal, `fecha_${i}_fecha`, this.generar_fecha_formateada(i));
                    }
                    if(hora_inicio && hora_final)
                    {
                        this.$set(newVal, `fecha_${i}_hora`, this.generar_hora_formateada(i));
                    }
                    if(fecha_inicio && hora_inicio && hora_final)
                    {
                        this.$set(newVal, `fecha_${i}_respuesta_horario`, this.generar_respuesta_horario(i));
                    }
                }
            },

            deep: true
        }
    }
});
