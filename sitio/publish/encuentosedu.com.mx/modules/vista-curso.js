axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-curso',
    data()
    {
        return {
            GLOBAL_ID: GLOBAL_ID || 0,
            mostrarModalProgreso: false,
            ready: false,
            mostrarModal: false,
            id_curso: '',
            info_curso: [],
            info_alumno: [],
            email: '',
            pago_completo: false,
            modulos: [],
            tipo_curso: '',
            precio_mejora: 0,
            activeClassId: null,
            comentarios: [],
            comentario: '',
            progreso: 0,
            total_clases: 0,
            total_clases_vistas: 0,
            puntos_usuario: 0,
            total_insignias: 0,
            insignias_usuario: [],
            documentoPDF: '',
            videoClase: '',
            videoYoutube: '',
            articleContent: '',
            quizzContent: '',
            loading: false,
            renombraPDF: '',
            enlace: '',
            dropzone_entregas: null,
            documentos_entrega: [],
            evidencia_clase: [],
            fecha_entrega: '',
            ordenSortable: '',
            aprobada: false,
            show_quizz: true,
            diploma: {},

            plantilla_certificado_base64: '',
            ID_WEBINARS_USUARIOS: 0,
            global_repo: global_reposerver,
            entrega_doc: false,
            respuestas: {},
            evidencia_rechazada: false,
            touchData: null,
            comprar_curso_completo_modal: null,
            compra:
            {
                tipo_curso: 'mejora',
                id_cupon: null,
                cupon: {}
            },
            id_cupon: null,
            usuario_activo: null,
            sonidoPuntosPath: './assets/sounds/Effect1.mp3',
            audioPuntos: null,
            particulasContainer: null,
            particulasActivas: new Set(),
            ultimoLanzamiento: 0,
            mostrarModalRecompensa: false,
            particulaTimeouts: [],
            particulaIntervals: [],
            mostrarModalPuntos: false,
            mostrarModalInsignia: false,
            puntosGanados: 0,
            puntosTotales: 0,
            bonificacionAplicada: null,
            bonusAplicado: 0,
            claseNombre: '',
            moduloNombre: '',
            claseActualPuntos: null,
            insigniaInfo: null,
            bonificaciones_activas: [],
            potenciadores_activos: false,
            potenciadores_clases: [],
            mostrarModalPotenciadores: false,
            mostrarInfoPotenciadores: false,
            mostrarModalPotenciadoresEnsenar: false,
            mostrarInfoPotenciadoresEnsenar: false,
            mostrarModalPotenciadoresLiderar: false,
            mostrarInfoPotenciadoresLiderar: false,
            mostrarInfoBonificaciones: false,
            cola_insignias: [],
            mostrando_insignia: false,
            cola_puntos: [],
            mostrando_puntos: false,
            modales_pendientes: {
                puntos: null,
                insignia: null,
                recompensa: false
            },
            esperando_cierre_modal: false,
            temporizador_puntos: null,
            tiempo_inicio_clase: null,
            tipo_clase_actual: null,
            tiempo_requerido: null,
            tiempo_restante: null,
            intervalo_contador: null,
            clase_actual_contador: null,
            marcando_visto: false,
            mostrar_teorico: false,
            mostrar_completo: false,
            mostrar_modulo_34: true
        };
    },
    computed:
    {
        esUltimaClaseTeorica()
        {
            if(!this.activeClassId || !this.modulos || this.modulos.length === 0) return false;
            let claseActual = null;
            let moduloActual = null;
            for(let modulo of this.modulos)
            {
                claseActual = modulo.CLASES.find(clase => clase.ID == this.activeClassId);
                if(claseActual)
                {
                    moduloActual = modulo;
                    break;
                }
            }
            if(!claseActual || !moduloActual) return false;
            let esClaseTeorica = !claseActual.TIPO_CURSO || claseActual.TIPO_CURSO === 'teorico';
            if(!esClaseTeorica) return false;
            let clasesModuloActual = moduloActual.CLASES.filter(clase =>
            {
                let esTeorica = !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico';
                return esTeorica === true;
            });
            let indexActual = clasesModuloActual.findIndex(clase => clase.ID == this.activeClassId);
            if(indexActual === -1) return false;
            if(indexActual < clasesModuloActual.length - 1) return false;
            let siguienteModuloIndex = this.modulos.findIndex(mod => mod.ID === moduloActual.ID) + 1;
            if(siguienteModuloIndex >= this.modulos.length) return true;
            for(let i = siguienteModuloIndex; i < this.modulos.length; i++)
            {
                let modulo = this.modulos[i];
                if(modulo.NOMBRE === 'Graduación') continue;
                let clasesTeoricas = modulo.CLASES.filter(clase =>
                {
                    return !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico';
                });
                if(clasesTeoricas.length > 0) return false;
            }
            return true;
        },
        potenciadores_ser()
        {
            if(!this.potenciadores_clases || this.potenciadores_clases.length === 0) return [];
            return this.potenciadores_clases.filter(potenciador => potenciador.CLASE === 'Ser');
        },
        potenciadores_ensenar()
        {
            if(!this.potenciadores_clases || this.potenciadores_clases.length === 0) return [];
            return this.potenciadores_clases.filter(potenciador => potenciador.CLASE === 'Enseñar');
        },
        potenciadores_liderar()
        {
            if(!this.potenciadores_clases || this.potenciadores_clases.length === 0) return [];
            return this.potenciadores_clases.filter(potenciador => potenciador.CLASE === 'Liderar');
        },
        active_class_data()
        {
            if(!this.activeClassId || !this.modulos || this.modulos.length === 0) return null;
            for(let modulo of this.modulos)
            {
                const clase = modulo.CLASES.find(item => parseInt(item.ID) === parseInt(this.activeClassId));
                if(clase)
                {
                    return clase;
                }
            }
            return null;
        },

        mostrar_checkbox_visto()
        {
            const clase = this.active_class_data;
            if(!clase) return false;
            const es_categoria_checkbox = clase.CATEGORIA === '1' || clase.CATEGORIA === '4' || clase.CATEGORIA === 1 || clase.CATEGORIA === 4;
            const ya_vista = !!clase.CHECK || clase.VISTO === 1 || clase.VISTO === '1';
            return es_categoria_checkbox && !ya_vista;
        },

        clase_vista_checkbox()
        {
            const clase = this.active_class_data;
            if(!clase) return false;
            return !!clase.CHECK || clase.VISTO === 1 || clase.VISTO === '1';
        }
    },

    created()
    {
        this.checkSessionData();
        this.activeClassId = localStorage.getItem('activeClassId') || null;
    },

    mounted: async function()
    {
        await this.obtenerBonificacionesActivas();
        await this.obtenerPotenciadoresInfo();
        if(this.bonificaciones_activas && this.bonificaciones_activas.length > 0)
        {
            setTimeout(() =>
            {
                this.abrirModalRecompensa();
            }, 500);
        }
        if(this.potenciadores_activos && this.potenciadores_clases && this.potenciadores_clases.length > 0)
        {
            if(!this.bonificaciones_activas || this.bonificaciones_activas.length === 0)
            {
                setTimeout(() =>
                {
                    if(this.esClaseSer())
                    {
                        this.abrirModalPotenciadores();
                    }
                    else if(this.esClaseEnsenar())
                    {
                        this.abrirModalPotenciadoresEnsenar();
                    }
                    else if(this.esClaseLiderar())
                    {
                        this.abrirModalPotenciadoresLiderar();
                    }
                }, 500);
            }
        }
        this.inicializarAudio();
        this.inicializarContenedorParticulas();
        let th = this;
        let url = window.location.href;
        this.enlace = url.split('/vista-curso?')[0];
        const urlParams = new URLSearchParams(window.location.search);
        this.id_curso = urlParams.get('ID_CURSO');
        this.openTab(null, 'Modulos');
        this.openTab2(articulo ? 'Readsite' : quizz ? 'Quizzsite' : null);
        try
        {
            await this.get_puntos_usuario();
            await this.obtener_insignias_no_vistas();
        }
        catch (error)
        {
            Swal.fire(
            {
                icon: 'error',
                title: '¡Algo salió mal!',
                html: error.message
            });
        }
        this.initExtraFunctions();
        this.checkEntrega();

        setTimeout(() =>
        {
            if(this.modulos && this.modulos.length > 0)
            {
                this.restaurar_temporizador_desde_storage();
            }
        }, 1000);
    },

    updated()
    {
        this.initExtraFunctions();
    },

    methods:
    {
        async obtenerBonificacionesActivas()
        {
            try
            {
                const response = await axios.get(global_apiserver + '/public/elearning/bonificaciones_activas/');
                if(response.data.response === "success")
                {
                    this.bonificaciones_activas = response.data.bonificaciones;
                }
            }
            catch (e)
            {
                console.error('Error obteniendo bonificaciones:', e);
            }
        },

        async obtenerPotenciadoresInfo()
        {
            try
            {
                const response = await axios.get(global_apiserver + '/public/elearning/potenciadores_info/');
                if(response.data.response === "success")
                {
                    this.potenciadores_activos = response.data.potenciadores_activos;
                    this.potenciadores_clases = response.data.potenciadores_clases || [];
                }
            }
            catch (e)
            {
                console.error('Error obteniendo potenciadores:', e);
            }
        },

        esClaseSer: function()
        {
            if(!this.activeClassId || !this.modulos || this.modulos.length === 0)
            {
                return false;
            }
            let claseActual = null;
            for(let modulo of this.modulos)
            {
                claseActual = modulo.CLASES.find(clase => clase.ID == this.activeClassId);
                if(claseActual)
                {
                    break;
                }
            }
            return claseActual && claseActual.NOMBRE === 'Ser';
        },

        esClaseEnsenar: function()
        {
            if(!this.activeClassId || !this.modulos || this.modulos.length === 0)
            {
                return false;
            }
            let claseActual = null;
            for(let modulo of this.modulos)
            {
                claseActual = modulo.CLASES.find(clase => clase.ID == this.activeClassId);
                if(claseActual)
                {
                    break;
                }
            }
            return claseActual && claseActual.NOMBRE === 'Enseñar';
        },

        esClaseLiderar: function()
        {
            if(!this.activeClassId || !this.modulos || this.modulos.length === 0)
            {
                return false;
            }
            let claseActual = null;
            for(let modulo of this.modulos)
            {
                claseActual = modulo.CLASES.find(clase => clase.ID == this.activeClassId);
                if(claseActual)
                {
                    break;
                }
            }
            return claseActual && claseActual.NOMBRE === 'Liderar';
        },

        abrirModalPotenciadores: function()
        {
            if(!this.potenciadores_activos || !this.potenciadores_clases || this.potenciadores_clases.length === 0)
            {
                return;
            }
            if(!this.esClaseSer())
            {
                return;
            }
            this.mostrarModalPotenciadores = true;
            this.$nextTick(() =>
            {
                setTimeout(() =>
                {
                    this.verificarScrollPotenciadores();
                }, 100);
            });
        },

        cerrarModalPotenciadores: function()
        {
            this.mostrarModalPotenciadores = false;
            this.mostrarInfoPotenciadores = false;
        },

        toggleInfoPotenciadores: function()
        {
            this.mostrarInfoPotenciadores = !this.mostrarInfoPotenciadores;
        },

        abrirModalPotenciadoresEnsenar: function()
        {
            if(!this.potenciadores_activos)
            {
                return;
            }
            if(!this.esClaseEnsenar())
            {
                return;
            }
            this.mostrarModalPotenciadoresEnsenar = true;
            this.$nextTick(() =>
            {
                setTimeout(() =>
                {
                    this.verificarScrollPotenciadoresEnsenar();
                }, 100);
            });
        },

        cerrarModalPotenciadoresEnsenar: function()
        {
            this.mostrarModalPotenciadoresEnsenar = false;
            this.mostrarInfoPotenciadoresEnsenar = false;
        },

        toggleInfoPotenciadoresEnsenar: function()
        {
            this.mostrarInfoPotenciadoresEnsenar = !this.mostrarInfoPotenciadoresEnsenar;
        },

        abrirModalPotenciadoresLiderar: function()
        {
            if(!this.potenciadores_activos || !this.potenciadores_clases || this.potenciadores_clases.length === 0)
            {
                return;
            }
            if(!this.esClaseLiderar())
            {
                return;
            }
            this.mostrarModalPotenciadoresLiderar = true;
            this.$nextTick(() =>
            {
                setTimeout(() =>
                {
                    this.verificarScrollPotenciadoresLiderar();
                }, 100);
            });
        },

        cerrarModalPotenciadoresLiderar: function()
        {
            this.mostrarModalPotenciadoresLiderar = false;
            this.mostrarInfoPotenciadoresLiderar = false;
        },

        toggleInfoPotenciadoresLiderar: function()
        {
            this.mostrarInfoPotenciadoresLiderar = !this.mostrarInfoPotenciadoresLiderar;
        },

        verificarScrollPotenciadoresLiderar: function()
        {
            const body = this.$refs.potenciadoresLiderarBody;
            const indicator = this.$refs.scrollIndicatorPotenciadoresLiderar;
            if(!body || !indicator) return;

            const tieneScroll = body.scrollHeight > body.clientHeight;
            if(tieneScroll)
            {
                indicator.style.display = 'block';
                body.addEventListener('scroll', () =>
                {
                    const scrolled = body.scrollTop;
                    const maxScroll = body.scrollHeight - body.clientHeight;
                    const scrollPercent = (scrolled / maxScroll) * 100;
                    if(scrollPercent > 10)
                    {
                        indicator.style.opacity = '0';
                    }
                    else
                    {
                        indicator.style.opacity = '1';
                    }
                });
            }
            else
            {
                indicator.style.display = 'none';
            }
        },

        verificarScrollPotenciadoresEnsenar: function()
        {
            const body = this.$refs.potenciadoresEnsenarBody;
            const indicator = this.$refs.scrollIndicatorPotenciadoresEnsenar;
            if(!body || !indicator) return;

            const tieneScroll = body.scrollHeight > body.clientHeight;
            if(tieneScroll)
            {
                indicator.style.display = 'block';
                body.addEventListener('scroll', () =>
                {
                    const scrolled = body.scrollTop;
                    const maxScroll = body.scrollHeight - body.clientHeight;
                    const scrollPercent = (scrolled / maxScroll) * 100;
                    if(scrollPercent > 10)
                    {
                        indicator.style.opacity = '0';
                    }
                    else
                    {
                        indicator.style.opacity = '1';
                    }
                });
            }
            else
            {
                indicator.style.display = 'none';
            }
        },

        verificarScrollPotenciadores: function()
        {
            this.$nextTick(() =>
            {
                const bodyElement = this.$refs.potenciadoresBody;
                const indicatorElement = this.$refs.scrollIndicatorPotenciadores;
                if(!bodyElement || !indicatorElement)
                {
                    return;
                }
                const verificarScroll = () =>
                {
                    const tieneScroll = bodyElement.scrollHeight > bodyElement.clientHeight;
                    const estaEnTop = bodyElement.scrollTop < 10;
                    const estaEnBottom = bodyElement.scrollHeight - bodyElement.scrollTop <= bodyElement.clientHeight + 10;
                    if(tieneScroll && estaEnTop && !estaEnBottom)
                    {
                        indicatorElement.classList.remove('hidden');
                    }
                    else
                    {
                        indicatorElement.classList.add('hidden');
                    }
                };
                setTimeout(() =>
                {
                    verificarScroll();
                    bodyElement.addEventListener('scroll', verificarScroll);
                    const resizeObserver = new ResizeObserver(() =>
                    {
                        verificarScroll();
                    });
                    resizeObserver.observe(bodyElement);
                }, 200);
            });
        },

        abrirModalRecompensa: function()
        {
            if(!this.bonificaciones_activas || this.bonificaciones_activas.length === 0)
            {
                return;
            }
            this.esperando_cierre_modal = true;
            this.mostrarModalRecompensa = true;
            this.$nextTick(() =>
            {
                setTimeout(() =>
                {
                    this.iniciarParticulasRecompensa();
                    this.verificarScrollRecompensa();
                }, 100);
            });
        },

        cerrarModalRecompensa: function()
        {
            this.mostrarModalRecompensa = false;
            this.mostrarInfoBonificaciones = false;
            this.detenerParticulasRecompensa();
            if(!this.mostrarModalPuntos && !this.mostrarModalInsignia)
            {
                this.esperando_cierre_modal = false;
            }
            if(this.potenciadores_activos && this.potenciadores_clases && this.potenciadores_clases.length > 0 && !this.mostrarModalPotenciadores && !this.mostrarModalPotenciadoresEnsenar && !this.mostrarModalPotenciadoresLiderar)
            {
                setTimeout(() =>
                {
                    if(this.esClaseSer())
                    {
                        this.abrirModalPotenciadores();
                    }
                    else if(this.esClaseEnsenar())
                    {
                        this.abrirModalPotenciadoresEnsenar();
                    }
                    else if(this.esClaseLiderar())
                    {
                        this.abrirModalPotenciadoresLiderar();
                    }
                }, 300);
            }
        },

        toggleInfoBonificaciones: function()
        {
            this.mostrarInfoBonificaciones = !this.mostrarInfoBonificaciones;
        },

        verificarScrollRecompensa: function()
        {
            this.$nextTick(() =>
            {
                const bodyElement = this.$refs.recompensaBody;
                const indicatorElement = this.$refs.scrollIndicator;
                if(!bodyElement || !indicatorElement)
                {
                    return;
                }
                const verificarScroll = () =>
                {
                    const tieneScroll = bodyElement.scrollHeight > bodyElement.clientHeight;
                    const estaEnTop = bodyElement.scrollTop < 10;
                    const estaEnBottom = bodyElement.scrollHeight - bodyElement.scrollTop <= bodyElement.clientHeight + 10;
                    if(tieneScroll && estaEnTop && !estaEnBottom)
                    {
                        indicatorElement.classList.remove('hidden');
                    }
                    else
                    {
                        indicatorElement.classList.add('hidden');
                    }
                };
                setTimeout(() =>
                {
                    verificarScroll();
                    bodyElement.addEventListener('scroll', verificarScroll);
                    const resizeObserver = new ResizeObserver(() =>
                    {
                        verificarScroll();
                    });
                    resizeObserver.observe(bodyElement);
                }, 200);
            });
        },

        iniciarParticulasRecompensa: function()
        {
            const container = this.$refs.particulasContainerRecompensa;
            if(!container)
            {
                console.error('No se encontró el contenedor de partículas');
                return;
            }
            this.detenerParticulasRecompensa();
            const numParticulas = 12;
            for(let i = 0; i < numParticulas; i++)
            {
                setTimeout(() =>
                {
                    this.crearParticulaRecompensa(container);
                }, i * 300);
            }
            const intervalId = setInterval(() =>
            {
                if(this.mostrarModalRecompensa && container)
                {
                    this.crearParticulaRecompensa(container);
                }
                else
                {
                    clearInterval(intervalId);
                }
            }, 800);
            this.particulaIntervals.push(intervalId);
        },

        crearParticulaRecompensa: function(container)
        {
            if(!container) return;
            const particula = document.createElement('div');
            particula.className = 'particula';
            const x = Math.random() * 100;
            const y = Math.random() * 100;
            particula.style.left = `${x}%`;
            particula.style.top = `${y}%`;
            const size = Math.random() * 3 + 2;
            particula.style.width = `${size}px`;
            particula.style.height = `${size}px`;
            const duracion = Math.random() * 3 + 2;
            const delay = Math.random() * 2;
            particula.style.animation = `
        particulaAparecer ${duracion}s ease-in-out ${delay}s infinite,
        particulaBrillar 2s ease-in-out ${delay}s infinite
      `;
            container.appendChild(particula);
            const timeoutId = setTimeout(() =>
            {
                if(particula.parentNode === container)
                {
                    container.removeChild(particula);
                }
            }, (duracion + delay) * 1000);
            this.particulaTimeouts.push(timeoutId);
        },

        detenerParticulasRecompensa: function()
        {
            const container = this.$refs.particulasContainerRecompensa;
            if(container)
            {
                container.innerHTML = '';
            }
            this.particulaTimeouts.forEach(timeoutId =>
            {
                clearTimeout(timeoutId);
            });
            this.particulaTimeouts = [];
            this.particulaIntervals.forEach(intervalId =>
            {
                clearInterval(intervalId);
            });
            this.particulaIntervals = [];
        },

        probarConfeti()
        {
            this.limpiarParticulas();
            this.lanzarConfeti();
        },

        probarSonido()
        {
            this.reproducirSonidoPuntos();
        },

        accionDelBoton()
        {
            this.abrirModalProgreso();
        },

        abrirModalProgreso()
        {
            this.mostrarModalProgreso = true;
            this.$nextTick(() =>
            {
                setTimeout(() =>
                {
                    this.verificarScrollProgreso();
                }, 100);
            });
        },

        cerrarModalProgreso()
        {
            this.mostrarModalProgreso = false;
        },

        verificarScrollProgreso: function()
        {
            this.$nextTick(() =>
            {
                const bodyElement = this.$refs.modalProgresoContent;
                const indicatorElement = this.$refs.scrollIndicatorProgreso;
                if(!bodyElement || !indicatorElement)
                {
                    return;
                }
                const verificarScroll = () =>
                {
                    const tieneScroll = bodyElement.scrollHeight > bodyElement.clientHeight;
                    const estaEnTop = bodyElement.scrollTop < 10;
                    const estaEnBottom = bodyElement.scrollHeight - bodyElement.scrollTop <= bodyElement.clientHeight + 10;
                    if(tieneScroll && estaEnTop && !estaEnBottom)
                    {
                        indicatorElement.classList.remove('hidden');
                    }
                    else
                    {
                        indicatorElement.classList.add('hidden');
                    }
                };
                setTimeout(() =>
                {
                    verificarScroll();
                    bodyElement.addEventListener('scroll', verificarScroll);
                    const resizeObserver = new ResizeObserver(() =>
                    {
                        verificarScroll();
                    });
                    resizeObserver.observe(bodyElement);
                }, 200);
            });
        },

        ir_a_tienda()
        {
            window.location.href = './tienda';
        },

        ir_a_perfil()
        {
            window.location.href = './perfil';
        },

        get_puntos_usuario: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/puntos_usuario/`, { params: { ID_USUARIO_PUBLICO: this.GLOBAL_ID } });
            if(response.data.response == "success")
            {
                this.puntos_usuario = response.data.puntos || 0;
                this.total_insignias = response.data.total_insignias || 0;
                this.insignias_usuario = response.data.insignias || [];
            }
        },

        obtener_insignias_no_vistas: async function()
        {
            try
            {
                let response = await axios.get(`${global_apiserver}/public/elearning/insignias/no_vistas/`, { params: { ID_USUARIO_PUBLICO: this.GLOBAL_ID } });
                if(response.data.response === "success")
                {
                    if(response.data.puntos && response.data.puntos.length > 0)
                    {
                        this.cola_puntos = response.data.puntos;
                        this.mostrar_siguiente_puntos();
                    }
                    if(response.data.insignias && response.data.insignias.length > 0)
                    {
                        this.cola_insignias = response.data.insignias;
                        if(this.cola_puntos.length === 0)
                        {
                            setTimeout(() =>
                            {
                                this.mostrar_siguiente_insignia();
                            }, 500);
                        }
                    }
                }
            }
            catch (error)
            {
                console.error("Error al obtener insignias y puntos no vistos:", error);
            }
        },

        mostrar_siguiente_puntos: async function()
        {
            if(this.mostrando_puntos || this.cola_puntos.length === 0)
            {
                return;
            }
            this.mostrando_puntos = true;
            let puntos_grupo = this.cola_puntos.shift();
            await this.get_puntos_usuario();
            this.puntosGanados = parseInt(puntos_grupo.PUNTOS) || 0;
            this.puntosTotales = this.puntos_usuario;
            this.bonusAplicado = 0;
            this.bonificacionAplicada = null;
            this.claseNombre = puntos_grupo.NOMBRE_CLASE || '';
            this.moduloNombre = puntos_grupo.NOMBRE_MODULO || '';
            this.claseActualPuntos = puntos_grupo;
            this.esperando_cierre_modal = true;
            setTimeout(() =>
            {
                this.lanzarConfeti();
                this.reproducirSonidoPuntos();
            }, 100);
            this.$nextTick(() =>
            {
                this.mostrarModalPuntos = true;
            });
        },

        mostrar_siguiente_insignia: function()
        {
            if(this.mostrando_insignia || this.cola_insignias.length === 0)
            {
                return;
            }
            this.mostrando_insignia = true;
            let insignia = this.cola_insignias.shift();
            this.insigniaInfo = insignia;
            this.esperando_cierre_modal = true;
            setTimeout(() =>
            {
                this.lanzarConfeti();
                this.reproducirSonidoPuntos();
            }, 100);
            this.$nextTick(() =>
            {
                this.mostrarModalInsignia = true;
            });
        },

        verificar_usuario_activo: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/validar_usuario_activo/?ID_ALUMNO=${this.GLOBAL_ID}`)
            if(response.data.response === 'success')
            {
                this.usuario_activo = response.data.data;
            }
        },

        tiene_insignia(id_modulo, tipo_insignia)
        {
            let tiene = false
            id_modulo = parseInt(id_modulo)
            if(this.insignias_usuario && this.insignias_usuario.length > 0)
            {
                this.insignias_usuario.forEach((insignia) =>
                {
                    if(parseInt(insignia.ID_MODULO) === id_modulo && insignia.TIPO_CURSO === tipo_insignia)
                    {
                        tiene = true
                    }
                })
            }
            return tiene
        },

        toggle_teorico()
        {
            this.mostrar_teorico = !this.mostrar_teorico
        },

        toggle_completo()
        {
            this.mostrar_completo = !this.mostrar_completo
        },

        toggle_modulo_34()
        {
            this.mostrar_modulo_34 = !this.mostrar_modulo_34
        },

        get_modulo_34()
        {
            if(!this.modulos || this.modulos.length === 0) return null;
            return this.modulos.find(modulo => parseInt(modulo.ID) === 215) || null;
        },

        get_modulo_34_orden()
        {
            const modulo_34 = this.get_modulo_34();
            if(!modulo_34) return 0;
            if(modulo_34.ORDEN && modulo_34.ORDEN > 0)
            {
                return modulo_34.ORDEN - 1;
            }
            return 0;
        },

        clases_modulo_34_teoricas()
        {
            const modulo_34 = this.get_modulo_34();
            if(!modulo_34 || !modulo_34.CLASES) return [];
            return modulo_34.CLASES
                .filter(clase => !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico')
                .sort((a, b) => (a.ORDEN || 0) - (b.ORDEN || 0));
        },

        cerrarModal()
        {
            this.mostrarModal = false;
        },

        abrir_modal: function()
        {
            this.comprar_curso_completo_modal = new bootstrap.Modal(this.$refs.comprar_curso_completo)
            this.comprar_curso_completo_modal.show()
        },

        navigateClass: async function(direction)
        {
            if(direction === 'next' && this.mostrar_checkbox_visto && !this.clase_vista_checkbox)
            {
                const confirmar = await Swal.fire(
                {
                    icon: "question",
                    title: "¿Marcar como leído antes de continuar?",
                    html: "Esta clase aún no está marcada como leída. ¿Deseas marcarla y obtener los puntos antes de pasar a la siguiente?",
                    showCancelButton: true,
                    confirmButtonText: "Sí, marcar y continuar",
                    cancelButtonText: "Seguir sin marcar",
                    confirmButtonColor: "#F89D35"
                });
                if(confirmar.isConfirmed && this.active_class_data)
                {
                    await this.marcar_clase_vista_manual(this.active_class_data);
                }
            }
            let claseActual = null;
            let moduloActual = null;
            for(let modulo of this.modulos)
            {
                claseActual = modulo.CLASES.find(clase => clase.ID === this.activeClassId);
                if(claseActual)
                {
                    moduloActual = modulo;
                    break;
                }
            }
            if(!claseActual || !moduloActual) return;
            let esClaseTeorica = !claseActual.TIPO_CURSO || claseActual.TIPO_CURSO === 'teorico';
            let clasesModuloActual = moduloActual.CLASES.filter(clase =>
            {
                let esTeorica = !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico';
                return esTeorica === esClaseTeorica;
            });
            let indexActual = clasesModuloActual.findIndex(clase => clase.ID === this.activeClassId);
            if(indexActual === -1) return;
            let nuevoIndex = direction === 'next' ? indexActual + 1 : indexActual - 1;
            if(nuevoIndex >= 0 && nuevoIndex < clasesModuloActual.length)
            {
                let nuevaClase = clasesModuloActual[nuevoIndex];
                this.limpiar_temporizador_puntos(nuevaClase.ID);
                if(nuevaClase.REQUIERE_RECARGA)
                {
                    localStorage.setItem('activeClassId', nuevaClase.ID);
                    window.location.reload();
                }
                else
                {
                    await this.claseVista(nuevaClase);
                }
            }
            else if(direction === 'next' && nuevoIndex >= clasesModuloActual.length)
            {
                if(esClaseTeorica)
                {
                    let siguienteModuloIndex = this.modulos.findIndex(mod => mod.ID === moduloActual.ID) + 1;
                    let hayMasClasesTeoricas = false;
                    for(let i = siguienteModuloIndex; i < this.modulos.length; i++)
                    {
                        let modulo = this.modulos[i];
                        if(modulo.NOMBRE === 'Graduación') continue;
                        let clasesTeoricas = modulo.CLASES.filter(clase =>
                        {
                            return !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico';
                        });
                        if(clasesTeoricas.length > 0)
                        {
                            hayMasClasesTeoricas = true;
                            let primeraClaseTeorica = clasesTeoricas[0];
                            await this.claseVista(primeraClaseTeorica);
                            break;
                        }
                    }
                    if(!hayMasClasesTeoricas && this.pago_completo)
                    {
                        for(let i = 0; i < this.modulos.length; i++)
                        {
                            let modulo = this.modulos[i];
                            if(modulo.NOMBRE === 'Graduación') continue;
                            let clasesPracticas = modulo.CLASES.filter(clase =>
                            {
                                return clase.TIPO_CURSO === 'completo';
                            });
                            if(clasesPracticas.length > 0)
                            {
                                let primeraClasePractica = clasesPracticas[0];
                                await this.claseVista(primeraClasePractica);
                                break;
                            }
                        }
                    }
                }
                else
                {
                    let siguienteModuloIndex = this.modulos.findIndex(mod => mod.ID === moduloActual.ID) + 1;
                    while(siguienteModuloIndex < this.modulos.length)
                    {
                        let siguienteModulo = this.modulos[siguienteModuloIndex];
                        if(siguienteModulo.NOMBRE === 'Graduación')
                        {
                            if(parseFloat(this.progreso) > 98)
                            {
                                let clasesFiltradasSiguiente = siguienteModulo.CLASES.filter(clase =>
                                {
                                    let esTeorica = !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico';
                                    return esTeorica === esClaseTeorica;
                                });
                                if(clasesFiltradasSiguiente.length > 0)
                                {
                                    let primeraClaseSiguienteModulo = clasesFiltradasSiguiente[0];
                                    await this.claseVista(primeraClaseSiguienteModulo);
                                    break;
                                }
                            }
                            break;
                        }
                        else
                        {
                            let clasesFiltradasSiguiente = siguienteModulo.CLASES.filter(clase =>
                            {
                                let esTeorica = !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico';
                                return esTeorica === esClaseTeorica;
                            });
                            if(clasesFiltradasSiguiente.length > 0)
                            {
                                let primeraClaseSiguienteModulo = clasesFiltradasSiguiente[0];
                                await this.claseVista(primeraClaseSiguienteModulo);
                                break;
                            }
                        }
                        siguienteModuloIndex++;
                    }
                }
            }
            else if(direction === 'prev' && nuevoIndex < 0)
            {
                if(esClaseTeorica)
                {
                    let anteriorModuloIndex = this.modulos.findIndex(mod => mod.ID === moduloActual.ID) - 1;
                    if(anteriorModuloIndex >= 0)
                    {
                        let anteriorModulo = this.modulos[anteriorModuloIndex];
                        let clasesFiltradasAnterior = anteriorModulo.CLASES.filter(clase =>
                        {
                            let esTeorica = !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico';
                            return esTeorica === esClaseTeorica;
                        });
                        if(clasesFiltradasAnterior.length > 0)
                        {
                            let ultimaClaseAnteriorModulo = clasesFiltradasAnterior[clasesFiltradasAnterior.length - 1];
                            await this.claseVista(ultimaClaseAnteriorModulo);
                        }
                    }
                }
                else
                {
                    let anteriorModuloIndex = this.modulos.findIndex(mod => mod.ID === moduloActual.ID) - 1;
                    let hayMasClasesPracticas = false;
                    for(let i = anteriorModuloIndex; i >= 0; i--)
                    {
                        let modulo = this.modulos[i];
                        if(modulo.NOMBRE === 'Graduación') continue;
                        let clasesPracticas = modulo.CLASES.filter(clase =>
                        {
                            return clase.TIPO_CURSO === 'completo';
                        });
                        if(clasesPracticas.length > 0)
                        {
                            hayMasClasesPracticas = true;
                            let ultimaClasePractica = clasesPracticas[clasesPracticas.length - 1];
                            await this.claseVista(ultimaClasePractica);
                            break;
                        }
                    }
                    if(!hayMasClasesPracticas && this.pago_completo)
                    {
                        for(let i = this.modulos.length - 1; i >= 0; i--)
                        {
                            let modulo = this.modulos[i];
                            if(modulo.NOMBRE === 'Graduación') continue;
                            let clasesTeoricas = modulo.CLASES.filter(clase =>
                            {
                                return !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico';
                            });
                            if(clasesTeoricas.length > 0)
                            {
                                let ultimaClaseTeorica = clasesTeoricas[clasesTeoricas.length - 1];
                                await this.claseVista(ultimaClaseTeorica);
                                break;
                            }
                        }
                    }
                }
            }
        },

        cargarClase: async function(clase)
        {
            this.activeClassId = clase.ID;
            localStorage.setItem('activeClassId', clase.ID);
            this.limpiar_temporizador_puntos(clase.ID);
            this.programar_puntos(clase);
            if(clase.ID_BLOG)
            {
                await this.importArticle(clase.ID_BLOG, clase.ID);
            }
            else if(clase.ID_QUIZZ)
            {
                await this.importQuizz(clase.ID_QUIZZ, clase.ID);
            }
            else if(clase.LINK)
            {
                await this.cargarVideo(clase);
            }
            else if(clase.YOUTUBE)
            {
                await this.cargarYoutube(clase);
            }
            else if(clase.DOCUMENTO)
            {
                await this.cargarDocumento(clase);
            }
            await this.progresoCurso();
        },

        debeBloquear(clase)
        {
            return this.tipo_curso === 'teorico' && clase.TIPO_CURSO === 'completo';
        },

        mostrarAlertaBloqueo()
        {
            alert("Este tema está disponible solo con el curso completo.");
        },

        clasesDesbloqueadas(modulo)
        {
            return modulo.CLASES.filter(clase => !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico');
        },

        checkSessionData: async function()
        {
            if(!this.id_curso)
            {
                const urlParams = new URLSearchParams(window.location.search);
                this.id_curso = urlParams.get('ID_CURSO');
            }
            if(this.GLOBAL_ID && this.id_curso)
            {
                await this.get_info_curso();
                await this.get_info_usuario();
                await this.progresoCurso();
                if(id_clase)
                {
                    await this.checkEntrega();
                    await this.get_comentarios_previos();
                }
                if(this.activeClassId && this.modulos.length > 0 && !articulo && !quizz)
                {
                    let clase_guardada = null
                    for(let modulo of this.modulos)
                    {
                        clase_guardada = modulo.CLASES.find(c => parseInt(c.ID) === parseInt(this.activeClassId))
                        if(clase_guardada)
                        {
                            await this.cargarClase(clase_guardada)
                            break
                        }
                    }
                }
            }
            else
            {
                setTimeout(this.checkSessionData, 100);
            }
        },

        checkEntrega: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/entrega_clase_by_alumno/?ID_ALUMNO=${this.GLOBAL_ID}&ID_CLASE=${id_clase}`);
            this.evidencia_clase = response.data.data.EVIDENCIAS;
            this.entrega_doc = response.data.data.ENTREGA_DOC;
            this.show_quizz = this.evidencia_clase.length === 0;
            this.info_clase = response.data.data.INFO_CLASE;
            this.aprobada = response.data.data.APROBADA;
            if(this.evidencia_clase.length != 0)
            {
                const dateObj = new Date(this.evidencia_clase[0].FECHA_ACTUALIZACION);
                const options = {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                };
                this.fecha_entrega = dateObj.toLocaleDateString('es-ES', options);
            }
            if(this.info_clase && this.info_clase.ID)
            {
                this.programar_puntos(this.info_clase);
            }
            if(response.data.response !== 'success')
            {
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: response.data.title,
                        html: response.data.message
                    });
                }
            }
        },

        openTab: async function(evt, tabName)
        {
            var tabcontent = document.getElementsByClassName("tabcontent");
            for(var i = 0; i < tabcontent.length; i++)
            {
                tabcontent[i].style.display = "none";
            }
            var tablinks = document.getElementsByClassName("tablinks");
            for(var i = 0; i < tablinks.length; i++)
            {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            if(tabName)
            {
                var tabElement = document.getElementById(tabName);
                if(tabElement)
                {
                    tabElement.style.display = "block";
                }
            }
            if(evt && evt.currentTarget)
            {
                evt.currentTarget.className += " active";
            }
            else if(tabName)
            {
                var tablinksArray = Array.from(tablinks);
                var targetTab = tablinksArray.find(link =>
                {
                    var linkText = link.textContent.trim();
                    return (tabName === 'Modulos' && linkText === 'Módulos') || link.getAttribute('data-tab') === tabName;
                });
                if(targetTab)
                {
                    targetTab.className += " active";
                }
                else if(tablinksArray.length > 0)
                {
                    tablinksArray[0].className += " active";
                }
            }
        },

        openTab2: async function(tabName2)
        {
            var tabcontent2 = document.getElementsByClassName("tabcontent2");
            for(var i = 0; i < tabcontent2.length; i++)
            {
                tabcontent2[i].style.display = "none";
            }
            var tablinks2 = document.getElementsByClassName("tablinks2");
            for(var i = 0; i < tablinks2.length; i++)
            {
                tablinks2[i].className = tablinks2[i].className.replace(" active", "");
            }
            if(tabName2)
            {
                var activeTab = document.getElementById(tabName2);
                if(activeTab)
                {
                    activeTab.style.display = "flex";
                    activeTab.style.flex = "1";
                    activeTab.style.flexDirection = "column";
                    activeTab.style.minHeight = "0";
                }
            }
        },

        toggleDiv()
        {
            var div = document.getElementById("vmovil");
            div.style.display = (div.style.display === "none" || div.style.display === "") ? "block" : "none";
        },

        ocultarMenuMovil: function()
        {
            var div = document.getElementById("vmovil");
            div.style.display = "none";
        },

        inicializarAudio()
        {
            this.audioPuntos = new Audio(this.sonidoPuntosPath);
            this.audioPuntos.preload = 'auto';
            this.audioPuntos.volume = 0.7;
        },

        inicializarContenedorParticulas()
        {
            if(!this.particulasContainer)
            {
                this.particulasContainer = document.createElement('div');
                this.particulasContainer.className = 'particulas-global-container';
                this.particulasContainer.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    pointer-events: none;
                    z-index: 99999;
                    overflow: hidden;
                `;
                document.body.appendChild(this.particulasContainer);
            }
        },

        reproducirSonidoPuntos()
        {
            if(this.audioPuntos)
            {
                this.audioPuntos.currentTime = 0;
                this.audioPuntos.play().catch(e =>
                {
                    console.error('Audio no pudo reproducirse:', e);
                });
            }
        },

        lanzarConfeti()
        {
            const ahora = Date.now();
            if(ahora - this.ultimoLanzamiento < 1000)
            {
                return;
            }
            this.ultimoLanzamiento = ahora;
            this.limpiarParticulas();
            this.iniciar_particulas();
        },

        iniciar_particulas()
        {
            if(!this.particulasContainer) return;
            this.particulasContainer.innerHTML = '';
            this.particulasActivas.clear();
            const numParticulas = 80;
            for(let i = 0; i < numParticulas; i++)
            {
                this.crear_particula();
            }
        },

        crear_particula()
        {
            const particula = document.createElement('div');
            particula.className = 'particula-fuego-artificial';
            const posicion = this.obtener_posicion_aleatoria();
            particula.style.left = `${posicion.x}%`;
            particula.style.top = `${posicion.y}%`;
            const size = Math.random() * 8 + 6;
            particula.style.width = `${size}px`;
            particula.style.height = `${size}px`;
            const colorVariation = Math.random() * 30 - 15;
            const r = Math.min(255, Math.max(200, 248 + colorVariation));
            const g = Math.min(200, Math.max(120, 157 + colorVariation));
            const b = Math.min(100, Math.max(30, 53 + colorVariation));
            particula.style.backgroundColor = `rgb(${r}, ${g}, ${b})`;
            particula.style.boxShadow = `0 0 8px rgba(${r}, ${g}, ${b}, 0.8)`;
            const duracion = Math.random() * 2 + 2;
            const delay = Math.random() * 1;
            particula.style.animation = `
                particulaAparecer ${duracion}s ease-out ${delay}s both,
                particulaBrillar 1.5s ease-in-out ${delay}s infinite alternate
            `;
            this.particulasContainer.appendChild(particula);
            this.particulasActivas.add(particula);
            setTimeout(() =>
            {
                if(particula.parentNode === this.particulasContainer)
                {
                    this.particulasContainer.removeChild(particula);
                    this.particulasActivas.delete(particula);
                }
            }, (duracion + delay) * 1000);
        },

        obtener_posicion_aleatoria()
        {
            return {
                x: Math.random() * 100,
                y: Math.random() * 100
            };
        },

        limpiarParticulas()
        {
            if(this.particulasContainer)
            {
                this.particulasContainer.innerHTML = '';
                this.particulasActivas.clear();
            }
        },

        programar_puntos: function(clase)
        {
            if(!clase || !clase.ID)
            {
                return;
            }
            let tiempo_segundos = null;
            let clase_encontrada = null;
            if(this.info_clase && this.info_clase.ID && parseInt(this.info_clase.ID) === parseInt(clase.ID) && this.info_clase.TIEMPO_VISUALIZACION)
            {
                tiempo_segundos = parseInt(this.info_clase.TIEMPO_VISUALIZACION);
                clase_encontrada = this.info_clase;
            }
            else
            {
                for(let modulo of this.modulos)
                {
                    clase_encontrada = modulo.CLASES.find(c => parseInt(c.ID) === parseInt(clase.ID));
                    if(clase_encontrada)
                    {
                        break;
                    }
                }
                if(clase_encontrada && clase_encontrada.TIEMPO_VISUALIZACION)
                {
                    tiempo_segundos = parseInt(clase_encontrada.TIEMPO_VISUALIZACION);
                }
            }
            if(clase_encontrada && (clase_encontrada.CATEGORIA === '1' || clase_encontrada.CATEGORIA === '4' || clase_encontrada.CATEGORIA === 1 || clase_encontrada.CATEGORIA === 4))
            {
                this.limpiar_temporizador_puntos();
                return;
            }
            if(!tiempo_segundos || tiempo_segundos <= 0)
            {
                return;
            }

            if(clase_encontrada && clase_encontrada.CHECK === true)
            {
                localStorage.removeItem('temporizador_puntos');
                return;
            }

            const temporizador_guardado = localStorage.getItem('temporizador_puntos');
            if(temporizador_guardado)
            {
                const temp_data = JSON.parse(temporizador_guardado);
                if(parseInt(temp_data.ID_CLASE) === parseInt(clase.ID))
                {
                    const tiempo_transcurrido = Date.now() - temp_data.TIEMPO_INICIO;
                    const tiempo_restante = temp_data.TIEMPO_REQUERIDO - tiempo_transcurrido;

                    if(tiempo_restante > 0)
                    {
                        this.clase_actual_contador = clase;
                        this.tiempo_inicio_clase = Date.now() - tiempo_transcurrido;
                        this.tiempo_requerido = temp_data.TIEMPO_REQUERIDO;
                        this.tiempo_restante = tiempo_restante;
                        this.tipo_clase_actual = temp_data.TIPO_CURSO;

                        localStorage.setItem('temporizador_puntos', JSON.stringify({
                            ID_CLASE: clase.ID,
                            TIEMPO_INICIO: this.tiempo_inicio_clase,
                            TIEMPO_REQUERIDO: this.tiempo_requerido,
                            TIPO_CURSO: this.tipo_clase_actual
                        }));

                        this.iniciar_contador();
                        return;
                    }
                }
            }

            this.clase_actual_contador = clase;
            this.tiempo_inicio_clase = Date.now();
            this.tiempo_requerido = tiempo_segundos * 1000;
            this.tiempo_restante = this.tiempo_requerido;
            this.tipo_clase_actual = clase_encontrada ? (clase_encontrada.TIPO_CURSO || 'teorico') : 'teorico';

            localStorage.setItem('temporizador_puntos', JSON.stringify({
                ID_CLASE: clase.ID,
                TIEMPO_INICIO: this.tiempo_inicio_clase,
                TIEMPO_REQUERIDO: this.tiempo_requerido,
                TIPO_CURSO: this.tipo_clase_actual
            }));

            this.iniciar_contador();
        },

        iniciar_contador: function()
        {
            this.detener_contador();

            this.intervalo_contador = setInterval(() =>
            {
                if(this.tiempo_inicio_clase && this.tiempo_requerido)
                {
                    const tiempo_transcurrido = Date.now() - this.tiempo_inicio_clase;
                    this.tiempo_restante = Math.max(0, this.tiempo_requerido - tiempo_transcurrido);

                    if(this.tiempo_restante <= 0)
                    {
                        this.detener_contador();
                        this.tiempo_restante = null;
                        if(this.clase_actual_contador)
                        {
                            this.solicitar_puntos(this.clase_actual_contador);
                            this.clase_actual_contador = null;
                        }
                    }
                }
                else
                {
                    this.detener_contador();
                }
            }, 1000);
        },

        detener_contador: function()
        {
            if(this.intervalo_contador)
            {
                clearInterval(this.intervalo_contador);
                this.intervalo_contador = null;
            }
        },

        formatear_tiempo: function(milisegundos)
        {
            if(!milisegundos || milisegundos <= 0)
            {
                return '00:00';
            }

            const total_segundos = Math.ceil(milisegundos / 1000);
            const minutos = Math.floor(total_segundos / 60);
            const segundos = total_segundos % 60;

            return `${minutos.toString().padStart(2, '0')}:${segundos.toString().padStart(2, '0')}`;
        },

        limpiar_temporizador_puntos: function(nueva_clase_id = null)
        {
            this.detener_contador();

            if(this.temporizador_puntos)
            {
                clearTimeout(this.temporizador_puntos);
                this.temporizador_puntos = null;
            }

            if(nueva_clase_id)
            {
                const temporizador_guardado = localStorage.getItem('temporizador_puntos');
                if(temporizador_guardado)
                {
                    const temp_data = JSON.parse(temporizador_guardado);
                    if(parseInt(temp_data.ID_CLASE) !== parseInt(nueva_clase_id))
                    {
                        localStorage.removeItem('temporizador_puntos');
                    }
                }
                else
                {
                    localStorage.removeItem('temporizador_puntos');
                }
            }
            else
            {
                localStorage.removeItem('temporizador_puntos');
            }

            this.tiempo_inicio_clase = null;
            this.tipo_clase_actual = null;
            this.tiempo_requerido = null;
            this.tiempo_restante = null;
            this.clase_actual_contador = null;
        },

        solicitar_puntos: async function(clase)
        {
            try
            {
                let modulo_id = null;
                let tipo_curso_clase = null;
                for(let modulo of this.modulos)
                {
                    let clase_encontrada = modulo.CLASES.find(c => parseInt(c.ID) === parseInt(clase.ID));
                    if(clase_encontrada)
                    {
                        modulo_id = modulo.ID;
                        tipo_curso_clase = clase_encontrada.TIPO_CURSO || clase.TIPO_CURSO || null;
                        break;
                    }
                }
                if(!modulo_id)
                {
                    return;
                }

                let DATOS = {
                    ID_USUARIO: GLOBAL_ID,
                    ID_CLASE: parseInt(clase.ID),
                    ID_MODULO: parseInt(modulo_id),
                    TIPO_CURSO: tipo_curso_clase,
                }

                let response = await axios.post(`${global_apiserver}/public/elearning/puntos/puntos_insignias/`, DATOS);

                if(response.data.response === 'success')
                {
                    localStorage.removeItem('temporizador_puntos');

                    this.actualizar_estado_clase(clase.ID);

                    if(response.data.data.puntos_sumados)
                    {
                        this.puntos_usuario = response.data.data.total_puntos_actual;
                        let puntos_ganados = response.data.data.puntos_sumados;
                        let total_acumulado = response.data.data.total_puntos_actual;
                        let bonus = response.data.data.bonus_aplicado || 0;
                        this.puntosGanados = puntos_ganados;
                        this.puntosTotales = total_acumulado;
                        this.bonusAplicado = bonus;
                        let clase_encontrada = null;
                        let modulo_encontrado = null;
                        for(let modulo of this.modulos)
                        {
                            clase_encontrada = modulo.CLASES.find(c => parseInt(c.ID) === parseInt(clase.ID));
                            if(clase_encontrada)
                            {
                                modulo_encontrado = modulo;
                                break;
                            }
                        }
                        this.claseNombre = clase_encontrada ? clase_encontrada.NOMBRE : '';
                        this.moduloNombre = modulo_encontrado ? modulo_encontrado.NOMBRE : '';
                        if(response.data.data.bonificacion_aplicada)
                        {
                            this.bonificacionAplicada = response.data.data.bonificacion_aplicada;
                        }
                        else
                        {
                            this.bonificacionAplicada = null;
                        }
                        this.esperando_cierre_modal = true;
                        setTimeout(() =>
                        {
                            this.lanzarConfeti();
                            this.reproducirSonidoPuntos();
                        }, 100);
                        this.$nextTick(() =>
                        {
                            this.mostrarModalPuntos = true;
                        });
                    }
                    if(response.data.data.insignia_otorgada)
                    {
                        await this.get_puntos_usuario();
                        this.insigniaInfo = response.data.data.insignia_info;
                        this.esperando_cierre_modal = true;
                        setTimeout(() =>
                        {
                            this.lanzarConfeti();
                            this.reproducirSonidoPuntos();
                        }, 100);
                        this.$nextTick(() =>
                        {
                            this.mostrarModalInsignia = true;
                        });
                    }
                    if(response.data.data.puntos_sumados || response.data.data.insignia_otorgada)
                    {
                        await this.progresoCurso();
                        await this.get_info_curso();
                    }
                    return true;
                }
            }
            catch (error)
            {
            }
            return false;
        },

        esperar_cierre_modales: function()
        {
            return new Promise((resolve) =>
            {
                if(!this.esperando_cierre_modal)
                {
                    resolve();
                    return;
                }
                const checkInterval = setInterval(() =>
                {
                    if(!this.esperando_cierre_modal)
                    {
                        clearInterval(checkInterval);
                        resolve();
                    }
                }, 100);
            });
        },

        cerrarModalPuntos()
        {
            this.mostrarModalPuntos = false;
            this.limpiarParticulas();
            this.mostrando_puntos = false;
            if(!this.mostrarModalInsignia && !this.mostrarModalRecompensa)
            {
                this.esperando_cierre_modal = false;
            }
            if(this.cola_puntos.length > 0)
            {
                setTimeout(() =>
                {
                    this.mostrar_siguiente_puntos();
                }, 500);
            }
            else if(this.cola_insignias.length > 0)
            {
                setTimeout(() =>
                {
                    this.mostrar_siguiente_insignia();
                }, 500);
            }
        },

        cerrarModalInsignia()
        {
            this.mostrarModalInsignia = false;
            this.limpiarParticulas();
            this.mostrando_insignia = false;
            if(!this.mostrarModalPuntos && !this.mostrarModalRecompensa)
            {
                this.esperando_cierre_modal = false;
            }
            if(this.cola_puntos.length > 0)
            {
                setTimeout(() =>
                {
                    this.mostrar_siguiente_puntos();
                }, 500);
            }
            else if(this.cola_insignias.length > 0)
            {
                setTimeout(() =>
                {
                    this.mostrar_siguiente_insignia();
                }, 500);
            }
        },

        get_info_curso: async function()
        {

            let response = await axios.get(`${global_apiserver}/public/elearning/info_curso/?ID_CURSO=${this.id_curso}&ID_ALUMNO=${this.GLOBAL_ID}`)
            this.ready = true;
            this.info_curso = response.data.data;
            this.tipo_curso = response.data.data.TIPO_CURSO;
            this.modulos = this.info_curso.MODULOS;
            
            const modulo_34 = this.modulos.find(mod => parseInt(mod.ID) === 215);
            if(modulo_34 && modulo_34.CLASES)
            {
                const clases_teoricas = modulo_34.CLASES.filter(clase => !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico');
                if(clases_teoricas.length > 0)
                {
                    this.mostrar_modulo_34 = true;
                }
            }
            this.precio_mejora = this.info_curso.COSTO - this.info_curso.COSTO_ALTERNATIVO
            this.email = response.data.data.info_pago["email"]
            this.pago_completo = (response.data.data.info_pago["TIPO_CURSO"] != "teorico")
            this.ID_WEBINARS_USUARIOS = response.data.data.info_pago["ID_USUARIO"]
            if(response.data.response !== 'success')
            {
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            }
            else
            {
                await this.restaurarClaseActiva();
            }
        },

        get_info_usuario: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/info_usuario/?ID_ALUMNO=${this.GLOBAL_ID}`)
            this.info_alumno = response.data.data;
            if(response.data.response !== 'success')
            {
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            }
        },

        claseVista: async function(clase)
        {
            this.activeClassId = clase.ID;
            localStorage.setItem('activeClassId', clase.ID);
            
            this.limpiar_temporizador_puntos(clase.ID);
            
            this.programar_puntos(clase);
            
            await this.esperar_cierre_modales();
            await this.progresoCurso();
            await this.cargarClase(clase);
            if(clase?.ID_BLOG)
            {
                this.importArticle(clase.ID_BLOG, clase.ID);
            }
        },

        confirmar_clase_vista: async function()
        {
            const clase = this.active_class_data;
            if(!clase || this.clase_vista_checkbox)
            {
                return;
            }
            const result = await Swal.fire(
            {
                icon: "question",
                title: "¿Marcar como leído?",
                html: "Al confirmar, registraremos esta clase como leída y se otorgarán los puntos e insignias que correspondan.",
                showCancelButton: true,
                confirmButtonText: "Sí, marcar como leído",
                cancelButtonText: "Cancelar",
                allowOutsideClick: false,
                confirmButtonColor: "#F89D35"
            });
            if(result.isConfirmed)
            {
                await this.marcar_clase_vista_manual(clase);
            }
        },

        marcar_clase_vista_manual: async function(clase)
        {
            if(this.marcando_visto || !clase)
            {
                return;
            }
            this.marcando_visto = true;
            const exito = await this.solicitar_puntos(clase);
            if(exito)
            {
                this.actualizar_estado_clase(clase.ID);
                this.tiempo_restante = null;
            }
            this.marcando_visto = false;
        },

        actualizar_estado_clase: function(clase_id)
        {
            if(!clase_id) return;
            for(let modulo of this.modulos)
            {
                const clase_obj = modulo.CLASES.find(item => parseInt(item.ID) === parseInt(clase_id));
                if(clase_obj)
                {
                    clase_obj.CHECK = true;
                    clase_obj.VISTO = 1;
                    break;
                }
            }
        },

        progresoCurso: async function()
        {
            let send_data = {
                ID_ALUMNO: this.GLOBAL_ID,
                ID_CURSO: this.id_curso
            }
            let response = await axios.get(`${global_apiserver}/public/elearning/progreso_curso_by_alumno/?ID_ALUMNO=${this.GLOBAL_ID}&ID_CURSO=${this.id_curso}`);
            this.progreso = parseFloat(parseFloat(response.data.data).toFixed(2));
            this.total_clases = parseInt(response.data.total_clases);
            this.total_clases_vistas = parseInt(response.data.total_clases_vistas);
            if(response.data.response !== 'success')
            {
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: response.data.title,
                        html: response.data.message
                    });
                }
            }
        },

        enviarFormulario: async function()
        {
            document.getElementById('formArticulo').submit();
        },

        cargarDocumento: async function(clase)
        {
            this.videoClase = '';
            this.videoYoutube = '';
            this.articleContent = '';
            this.quizzContent = '';
            this.documentoPDF = global_reposerver + '/public/' + clase.DOCUMENTO;
            this.ocultarMenuMovil();
            this.limpiarParametrosURL();
            document.getElementById('Filesite').style.display = 'block';
            document.getElementById('Readsite').style.display = 'none';
            document.getElementById('Quizzsite').style.display = 'none';
            document.getElementById('Videosite').style.display = 'none';
            document.getElementById('Youtubesite').style.display = 'none';
            this.renombraPDF = clase.NOMBRE;
        },

        cargarVideo: async function(clase)
        {
            this.documentoPDF = '';
            this.videoYoutube = '';
            this.articleContent = '';
            this.quizzContent = '';
            this.videoClase = global_reposerver + '/public/' + clase.LINK;
            this.ocultarMenuMovil();
            if(clase.DOCUMENTO)
            {
                this.documentoPDF = global_reposerver + '/public/' + clase.DOCUMENTO;
            }
            this.limpiarParametrosURL();
            document.getElementById('Filesite').style.display = 'none';
            document.getElementById('Readsite').style.display = 'none';
            document.getElementById('Quizzsite').style.display = 'none';
            document.getElementById('Videosite').style.display = 'block';
            document.getElementById('Youtubesite').style.display = 'none';
        },

        cargarYoutube: async function(clase)
        {
            this.videoClase = '';
            this.documentoPDF = '';
            this.articleContent = '';
            this.quizzContent = '';
            this.videoYoutube = clase.YOUTUBE;
            this.ocultarMenuMovil();
            this.limpiarParametrosURL();
            document.getElementById('Youtubesite').style.display = 'block';
            document.getElementById('Readsite').style.display = 'none';
            document.getElementById('Quizzsite').style.display = 'none';
            document.getElementById('Videosite').style.display = 'none';
            document.getElementById('Filesite').style.display = 'none';
        },

        importArticle: async function(_id_blog, _id_clase)
        {
            localStorage.setItem('activeClassId', _id_clase);
            window.location.href = './vista-curso?ID_CURSO=' + this.id_curso + '&ARTICULO=' + _id_blog;
        },

        importQuizz: async function(_id_quizz, _id_clase)
        {
            this.activeClassId = _id_clase;
            localStorage.setItem('activeClassId', _id_clase);
            window.location.href = './vista-curso?ID_CURSO=' + this.id_curso + '&QUIZZ=' + _id_quizz + '&ID_CLASE=' + _id_clase;
        },

        restaurarClaseActiva: async function()
        {
            const urlParams = new URLSearchParams(window.location.search);
            const tieneArticulo = urlParams.get('ARTICULO');
            const tieneQuizz = urlParams.get('QUIZZ');
            if(tieneArticulo || tieneQuizz)
            {
                return;
            }
            if(this.activeClassId)
            {
                let claseEncontrada = null;
                for(let modulo of this.modulos)
                {
                    claseEncontrada = modulo.CLASES.find(clase => clase.ID == this.activeClassId);
                    if(claseEncontrada)
                    {
                        break;
                    }
                }
                if(claseEncontrada)
                {
                    if(claseEncontrada.ID_BLOG)
                    {
                        await this.importArticle(claseEncontrada.ID_BLOG, claseEncontrada.ID);
                    }
                    else if(claseEncontrada.ID_QUIZZ)
                    {
                        await this.importQuizz(claseEncontrada.ID_QUIZZ, claseEncontrada.ID);
                    }
                    else if(claseEncontrada.LINK)
                    {
                        await this.cargarVideo(claseEncontrada);
                    }
                    else if(claseEncontrada.YOUTUBE)
                    {
                        await this.cargarYoutube(claseEncontrada);
                    }
                    else if(claseEncontrada.DOCUMENTO)
                    {
                        await this.cargarDocumento(claseEncontrada);
                    }

                    setTimeout(() =>
                    {
                        this.restaurar_temporizador_desde_storage();
                    }, 500);
                }
            }
        },

        restaurar_temporizador_desde_storage: function()
        {
            const temporizador_guardado = localStorage.getItem('temporizador_puntos');
            if(!temporizador_guardado)
            {
                return;
            }

            const temp_data = JSON.parse(temporizador_guardado);
            const clase_actual_id = parseInt(this.activeClassId);

            if(!clase_actual_id || parseInt(temp_data.ID_CLASE) !== clase_actual_id)
            {
                localStorage.removeItem('temporizador_puntos');
                return;
            }

            let clase_encontrada = null;
            for(let modulo of this.modulos)
            {
                clase_encontrada = modulo.CLASES.find(c => parseInt(c.ID) === clase_actual_id);
                if(clase_encontrada)
                {
                    break;
                }
            }

            if(clase_encontrada && clase_encontrada.CHECK === true)
            {
                localStorage.removeItem('temporizador_puntos');
                return;
            }

            const tiempo_transcurrido = Date.now() - temp_data.TIEMPO_INICIO;
            const tiempo_restante = temp_data.TIEMPO_REQUERIDO - tiempo_transcurrido;

            if(tiempo_restante <= 0)
            {
                localStorage.removeItem('temporizador_puntos');

                if(clase_encontrada)
                {
                    this.solicitar_puntos(clase_encontrada);
                }
            }
            else
            {
                if(clase_encontrada)
                {
                    this.clase_actual_contador = clase_encontrada;
                    this.tiempo_inicio_clase = Date.now() - tiempo_transcurrido;
                    this.tiempo_requerido = temp_data.TIEMPO_REQUERIDO;
                    this.tiempo_restante = tiempo_restante;
                    this.tipo_clase_actual = temp_data.TIPO_CURSO;

                    localStorage.setItem('temporizador_puntos', JSON.stringify({
                        ID_CLASE: temp_data.ID_CLASE,
                        TIEMPO_INICIO: this.tiempo_inicio_clase,
                        TIEMPO_REQUERIDO: this.tiempo_requerido,
                        TIPO_CURSO: temp_data.TIPO_CURSO
                    }));

                    this.iniciar_contador();
                }
            }
        },

        limpiarParametrosURL: function()
        {
            const urlParams = new URLSearchParams(window.location.search);
            if(urlParams.has('ARTICULO') || urlParams.has('QUIZZ') || urlParams.has('ID_CLASE'))
            {
                urlParams.delete('ARTICULO');
                urlParams.delete('QUIZZ');
                urlParams.delete('ID_CLASE');
                const nuevaURL = './vista-curso?' + urlParams.toString();
                window.history.replaceState(
                {}, '', nuevaURL);
            }
        },

        enviarTarea: async function()
        {
            let total_respuestas = Object.keys(this.respuestas).length;
            if((this.info_clase.PREGUNTAS == null || this.entrega_doc) && this.documentos_entrega.length == 0)
            {
                return Swal.fire(
                {
                    icon: 'warning',
                    title: 'Evidencia faltante.',
                    text: 'Debe adjuntar por lo menos un documento.',
                    allowOutsideClick: false,
                    confirmButtonText: 'Aceptar'
                })
            }
            else if(total_respuestas < parseInt(this.info_clase.PREGUNTAS))
            {
                return Swal.fire(
                {
                    icon: 'warning',
                    title: 'Respuestas faltantes.',
                    text: 'Debe de contestar todas las preguntas del quizz.',
                    allowOutsideClick: false,
                    confirmButtonText: 'Aceptar'
                })
            }
            const cumpleCondicion = Object.values(this.respuestas).every(valor =>
            {
                if(valor === null)
                {
                    return true;
                }
                const valorFiltrado = valor.replace(/[\s.,]/g, "");
                return valorFiltrado.length > 0;
            });
            if(!cumpleCondicion)
            {
                return Swal.fire(
                {
                    icon: 'warning',
                    title: 'Respuestas inválidas.',
                    text: 'Debe de contestar con una respuesta válida.',
                    allowOutsideClick: false,
                    confirmButtonText: 'Aceptar'
                });
            }
            let orden_respuestas = JSON.parse(localStorage.getItem('orden_respuestas')) || [];
            let entrega = {
                DOCUMENTOS: this.documentos_entrega,
                RESPUESTAS: this.respuestas,
                ORDEN: orden_respuestas,
                ID_USUARIO: this.GLOBAL_ID,
                ID_CLASE: id_clase,
                FECHA_ACTUALIZACION: new Date().toISOString(),
                ID_CURSO: this.id_curso
            }
            if(this.evidencia_clase.length != 0)
            {
                let response = await axios.post(`${global_apiserver}/public/elearning/clase_evidencia/`, entrega, { headers: { 'Content-Type': 'application/json' } });
                Swal.fire(
                {
                    icon: response.data.response,
                    title: response.data.title,
                    html: response.data.message,
                    allowOutsideClick: false,
                    confirmButtonText: 'Aceptar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.reload();
                    }
                });
            }
            else
            {
                let response = await axios.put(`${global_apiserver}/public/elearning/clase_evidencia/`, entrega, { headers: { 'Content-Type': 'application/json' } });
                Swal.fire(
                {
                    icon: response.data.response,
                    title: response.data.title,
                    html: response.data.message,
                    allowOutsideClick: false,
                    confirmButtonText: 'Aceptar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.reload();
                    }
                });
            }
        },

        export_respuestas: async function()
        {
            let th = this;
            this.show_quizz = true;
            this.respuestas = this.evidencia_clase.reduce((obj, item) =>
            {
                obj[item.PREGUNTA] = item.RESPUESTA;
                return obj;
            },
            {});
            this.$nextTick(() =>
            {
                this.dropzone_entregas = new Dropzone('#dropzone_entregas',
                {
                    url: global_apiserver + '/public/repository/upload/',
                    paramName: "myFile",
                    maxFiles: 10,
                    addRemoveLinks: true,
                    maxFilesize: 650,
                    timeout: 0,
                    headers:
                    {
                        'token': global_token
                    },
                    acceptedFiles: "image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx",
                    success: function(file, response)
                    {
                        if(response.response === "ok")
                        {
                            th.documentos_entrega.push(
                            {
                                ARCHIVO: response.filename,
                                NOMBRE_ARCHIVO: response.originName
                            });
                        }
                        else
                        {
                            toastr.error('Algo salió mal');
                        }
                    },

                    accept: async function(file, done)
                    {
                        await th.verificar_usuario_activo();
                        if(!th.usuario_activo)
                        {
                            Swal.fire(
                            {
                                icon: 'error',
                                title: 'Error de permisos',
                                text: 'No puedes subir archivos, tu usuario esta dado de baja para este curso.',
                                confirmButtonText: 'OK'
                            });
                            this.removeFile(file);
                            done("Usuario dado de baja del curso")
                            return;
                        }
                        done();
                    },

                    sending: function(file, xhr, formData)
                    {
                        let tieneHtml = this.files.some(f => f.name.endsWith(".html"));
                        if(tieneHtml)
                        {
                            xhr.abort();
                            this.removeFile(file);
                            Swal.fire(
                            {
                                icon: 'error',
                                title: 'Archivo no permitido',
                                text: 'No se pueden enviar archivos con extensión .html.',
                                confirmButtonText: 'Entendido'
                            });
                        }
                    }
                });
            });
            this.$nextTick(() =>
            {
                $("#sortable").sortable(
                {
                    update: (event, ui) =>
                    {
                        let orderedValues = $("#sortable li").map(function()
                        {
                            return $(this).data("value");
                        }).get();
                        this.ordenSortable = orderedValues.join(",");
                        this.respuestas.A = this.ordenSortable;
                    }
                });
                let ordenArray = this.respuestas.A.split(',');
                let ul = document.getElementById('sortable');
                let items = Array.from(ul.getElementsByTagName('li'));
                ordenArray.forEach((value) =>
                {
                    let listItem = items.find(item => item.getAttribute('data-value') === value);
                    if(listItem)
                    {
                        ul.appendChild(listItem);
                    }
                });
                $("#sortable").disableSelection();
            });
        },

        get_comentarios_previos: async function()
        {
            let th = this;
            let response = await axios.get(`${global_apiserver}/public/elearning/comentarios_previos_evidencia/?id_alumno=${this.GLOBAL_ID}&id_clase=${id_clase}`)
            th.comentarios = response.data.data;
        },

        descargarPDF()
        {
            if(this.documentoPDF)
            {
                window.open(this.documentoPDF, '_blank', 'noopener,noreferrer');
            }
            else
            {
                console.error("No hay documento para descargar");
            }
        },

        initExtraFunctions()
        {
            let th = this;
            this.$nextTick(() =>
            {
                const sortableList = document.getElementById("sortable");
                if(sortableList)
                {
                    new Sortable(sortableList,
                    {
                        animation: 150,
                        onEnd: (evt) =>
                        {
                            const orderedValues = Array.from(sortableList.children).map(
                                (item) => item.dataset.value
                            );
                            th.ordenSortable = orderedValues.join(",");
                            th.respuestas.A = th.ordenSortable;
                        },
                    });
                }
            });
            this.$nextTick(() =>
            {
                const dropElement = document.querySelector("#dropzone_entregas");
                if(dropElement && !dropElement.dropzone)
                {
                    th.dropzone_entregas = new Dropzone(dropElement,
                    {
                        url: global_apiserver + "/public/repository/upload/",
                        paramName: "myFile",
                        maxFiles: 10,
                        addRemoveLinks: true,
                        maxFilesize: 600,
                        timeout: 0,
                        headers:
                        {
                            token: global_token
                        },

                        acceptedFiles: "image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx",
                        accept: async function(file, done)
                        {
                            await th.verificar_usuario_activo();
                            if(!th.usuario_activo)
                            {
                                Swal.fire(
                                {
                                    icon: "error",
                                    title: "Error al subir archivo",
                                    text: "No puedes subir archivos, tu usuario está dado de baja para este curso.",
                                    confirmButtonText: "OK",
                                });
                                this.removeFile(file);
                                done("Usuario dado de baja del curso");
                                return;
                            }
                            done();
                        },

                        success: function(file, response)
                        {
                            if(response.response === "ok")
                            {
                                th.documentos_entrega.push(
                                {
                                    ARCHIVO: response.filename,
                                    NOMBRE_ARCHIVO: response.originName,
                                });
                            }
                            else
                            {
                                toastr.error("Algo salió mal");
                            }
                        },

                        sending: function(file, xhr, formData)
                        {
                            let tieneHtml = this.files.some((f) => f.name.endsWith(".html"));
                            if(tieneHtml)
                            {
                                xhr.abort();
                                this.removeFile(file);
                                Swal.fire(
                                {
                                    icon: "error",
                                    title: "Archivo no permitido",
                                    text: "No se pueden enviar archivos con extensión .html.",
                                    confirmButtonText: "Entendido",
                                });
                            }
                        },
                    });
                }
            });
            this.$nextTick(() =>
            {
                const $sortable = $("#sortable");
                if($sortable.length)
                {
                    $sortable.sortable(
                    {
                        update: (event, ui) =>
                        {
                            let orderedValues = $("#sortable li")
                                .map(function()
                                {
                                    return $(this).data("value");
                                })
                                .get();
                            th.ordenSortable = orderedValues.join(",");
                            th.respuestas.A = th.ordenSortable;
                        },
                    });
                    $sortable.disableSelection();
                }
            });
            const words = document.querySelectorAll(".word");
            const dropAreas = document.querySelectorAll(".drop-area");
            const returnZone = document.getElementById("return-zone");
            if(words.length && dropAreas.length && returnZone)
            {
                words.forEach((word) =>
                {
                    word.setAttribute("draggable", true);
                    word.addEventListener("dragstart", th.dragStart);
                    word.addEventListener("dragend", th.dragEnd);
                    word.addEventListener("touchstart", th.touchStart,
                    {
                        passive: false
                    });
                    word.addEventListener("touchmove", th.touchMove,
                    {
                        passive: false
                    });
                    word.addEventListener("touchend", th.touchEnd);
                });
                dropAreas.forEach((area) =>
                {
                    area.addEventListener("dragover", th.dragOver);
                    area.addEventListener("drop", th.dropWord);
                    area.addEventListener("touchmove", th.preventScroll,
                    {
                        passive: false
                    });
                    area.addEventListener("touchend", th.touchDrop);
                });
                returnZone.addEventListener("dragover", th.dragOver);
                returnZone.addEventListener("drop", th.returnWord);
                returnZone.addEventListener("touchmove", th.preventScroll,
                {
                    passive: false
                });
                returnZone.addEventListener("touchend", th.touchReturn);
            }
        },

        dragStart(e)
        {
            e.dataTransfer.setData('text', e.target.id);
            e.target.classList.add('dragging');
        },

        dragEnd(e)
        {
            e.target.classList.remove('dragging');
        },

        dragOver(e)
        {
            e.preventDefault();
        },

        dropWord(e)
        {
            e.preventDefault();
            const wordId = e.dataTransfer.getData('text');
            const wordElement = document.getElementById(wordId);
            if(e.target.classList.contains('drop-area') && !e.target.hasChildNodes())
            {
                e.target.appendChild(wordElement);
                wordElement.style.width = '100%';
            }
        },

        returnWord(e)
        {
            e.preventDefault();
            const wordId = e.dataTransfer.getData('text');
            const wordElement = document.getElementById(wordId);
            const returnZone = document.getElementById('return-zone');
            returnZone.appendChild(wordElement);
            wordElement.style.width = '150px';
        },

        onDragStart(palabra)
        {
            this.palabraActual = palabra;
        },

        onDrop(area, palabra = null)
        {
            this.$set(this.respuestas, area, palabra || this.palabraActual);
            this.palabraActual = null;
        },

        touchStart(e)
        {
            const touch = e.touches[0];
            const word = e.target;
            const dragClone = word.cloneNode(true);
            dragClone.id = 'drag-clone';
            dragClone.style.position = 'fixed';
            dragClone.style.zIndex = '10000';
            dragClone.style.pointerEvents = 'none';
            dragClone.style.transform = 'scale(1.1)';
            dragClone.style.boxShadow = '0 4px 8px rgba(0,0,0,0.3)';
            document.body.appendChild(dragClone);
            this.touchData = {
                offsetX: touch.clientX - word.getBoundingClientRect().left,
                offsetY: touch.clientY - word.getBoundingClientRect().top,
                draggedElement: word,
                dragClone: dragClone,
                startX: touch.clientX,
                startY: touch.clientY
            };
            word.classList.add('dragging');
            word.style.opacity = '0.4';
            e.preventDefault();
        },

        touchMove(e)
        {
            if(!this.touchData) return;
            e.preventDefault();
            const touch = e.touches[0];
            const clone = this.touchData.dragClone;
            clone.style.left = `${touch.clientX - this.touchData.offsetX}px`;
            clone.style.top = `${touch.clientY - this.touchData.offsetY}px`;
            const areas = [...document.querySelectorAll('.drop-area'), document.getElementById('return-zone')];
            areas.forEach(area => area.classList.remove('highlight'));
            const closest = this.findClosestArea(touch.clientX, touch.clientY, areas);
            if(closest) closest.classList.add('highlight');
        },

        touchEnd(e)
        {
            if(!this.touchData) return;
            const word = this.touchData.draggedElement;
            const clone = this.touchData.dragClone;
            const touch = e.changedTouches[0];
            if(clone && clone.parentNode)
            {
                clone.parentNode.removeChild(clone);
            }
            word.style.opacity = '';
            const validAreas = [
                ...document.querySelectorAll('.drop-area'),
                document.getElementById('return-zone')
            ];
            const closestArea = this.findClosestArea(touch.clientX, touch.clientY, validAreas);
            if(closestArea)
            {
                closestArea.appendChild(word);
                word.classList.toggle('in-drop-area', closestArea.classList.contains('drop-area'));
                word.classList.toggle('in-word-bank', closestArea.id === 'return-zone');
                if(closestArea.classList.contains('drop-area'))
                {
                    const dropAreaId = closestArea.id;
                    const areaLetter = String.fromCharCode(64 + parseInt(dropAreaId.replace('drop', '')));
                    const palabra = word.textContent || word.innerText;
                    this.onDrop(areaLetter, palabra);
                }
            }
            word.style.width = '';
            word.style.height = '';
            this.resetWordStyles(word);
            document.querySelectorAll('.highlight').forEach(el => el.classList.remove('highlight'));
            this.touchData = null;
        },

        findClosestArea(x, y, areas)
        {
            let closestArea = null;
            let minDistance = Infinity;
            areas.forEach(area =>
            {
                const rect = area.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;
                const distance = Math.sqrt(
                    Math.pow(x - centerX, 2) +
                    Math.pow(y - centerY, 2)
                );
                if(distance < minDistance)
                {
                    minDistance = distance;
                    closestArea = area;
                }
            });
            return closestArea;
        },

        resetWordStyles(word)
        {
            word.style.position = '';
            word.style.left = '';
            word.style.top = '';
            word.style.zIndex = '';
            word.style.pointerEvents = '';
            word.classList.remove('dragging');
        },

        preventScroll(e)
        {
            e.preventDefault();
        },

        obtener_plantilla_certificado: async function(nombre_plantilla = "certificado_curso")
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/obtener_plantilla_certificado/?nombre=${nombre_plantilla}`);
            if(response.data.response === "success")
            {
                this.plantilla_certificado_base64 = response.data.data.ARCHIVO;
                return true;
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: response.data.title,
                    html: response.data.message
                });
                return false;
            }
        },

        async descargar_certificado(_type)
        {
            if(typeof pdfMake === 'undefined')
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: '<strong>No se pudo generar el certificado</strong><br>La librería PDF no está disponible'
                });
                return;
            }

            Swal.fire(
            {
                title: 'Generando certificado...',
                html: 'Por favor espera mientras se genera tu certificado',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () =>
                {
                    Swal.showLoading();
                }
            });

            let response = await axios.get(`${global_apiserver}/public/elearning/obtener_imagenes_certificado_modulo_8/`);
            
            if(response.data.response !== "success" || !response.data.data || response.data.data.length === 0)
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: '<strong>No se pudieron obtener las imágenes del certificado</strong>'
                });
                return;
            }

            const imagenes_certificado = {};
            
            response.data.data.forEach(imagen => {
                const nombre_sin_prefijo = imagen.NOMBRE.replace('certificado_modulo_8_', '');
                imagenes_certificado[nombre_sin_prefijo] = imagen.ARCHIVO;
            });

            if(!imagenes_certificado['logoFundacion'])
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: '<strong>No se encontró la imagen logoFundacion</strong>'
                });
                return;
            }

            if(!this.info_alumno || !this.info_alumno.ELEARNING)
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: '<strong>No se pudo obtener la información del usuario</strong>'
                });
                return;
            }

            this.diploma = {
                pageSize: 'A4',
                pageOrientation: 'landscape',
                pageMargins: [20, 20, 20, 0],
                info:
                {
                    title: 'Certificado',
                    author: 'system'
                },
                content: [
                {
                    columns: [
                    {
                        width: '*',
                        stack: [
                        {
                            layout: 'noBorders',
                            table:
                            {
                                widths: ['*', 250],
                                body: [
                                    [
                                    {
                                        width: '250',
                                        image: 'logoFundacion'
                                    }, _type === 'proed' && imagenes_certificado['proed'] ?
                                    {
                                        width: 200,
                                        image: 'proed'
                                    } : '']
                                ]
                            }
                        },
                        {
                            fontSize: 22,
                            width: 'auto',
                            text: 'CERTIFICADO DEL TALLER: ',
                            alignment: 'center',
                            color: '#f02ac0',
                            bold: true,
                            margin: [150, 15, 0, 0]
                        },
                        {
                            fontSize: 32,
                            width: 'auto',
                            text: 'Educación Emocional',
                            alignment: 'center',
                            color: '#ffa401',
                            bold: true,
                            margin: [150, 20, 0, 0]
                        },
                        {
                            fontSize: 32,
                            width: 'auto',
                            text: 'MATEA',
                            alignment: 'center',
                            color: '#ffa401',
                            bold: true,
                            margin: [150, 10, 0, 0]
                        },
                        {
                            columns: [
                            {
                                fontSize: 24,
                                width: 'auto',
                                text: 'DOCENTE: ',
                                color: '#27b4c0',
                                bold: true,
                                margin: [50, 20, 0, 0]
                            },
                            {
                                fontSize: 24,
                                width: 'auto',
                                text: this.info_alumno.ELEARNING.NOMBRE || '',
                                margin: [5, 20, 0, 0]
                            }]
                        },
                        imagenes_certificado['lineaSubrayado'] ? {
                            width: '550',
                            image: 'lineaSubrayado',
                            alignment: 'right'
                        } : {text: '', margin: [0, 0, 0, 0]},
                        {
                            columns: [
                            {
                                fontSize: 24,
                                width: 'auto',
                                text: 'ESCUELA: ',
                                color: '#27b4c0',
                                bold: true,
                                margin: [50, 20, 0, 0]
                            },
                            {
                                fontSize: 24,
                                width: 'auto',
                                text: this.info_alumno.ELEARNING.INSTITUTO || '',
                                margin: [5, 20, 0, 0]
                            }]
                        },
                        imagenes_certificado['lineaSubrayado'] ? {
                            width: '550',
                            image: 'lineaSubrayado',
                            alignment: 'right'
                        } : {text: '', margin: [0, 0, 0, 0]},
                        {
                            width: 'auto',
                            margin: [0, 20, 0, 0],
                            columnGap: 10,
                            columns: [
                            {
                                width: 'auto',
                                margin: [100, 0, 0, 0],
                                stack: [
                                imagenes_certificado['mtraAdela'] ? {
                                    width: 220,
                                    image: 'mtraAdela',
                                    margin: [0, 8, 0, 0]
                                } : {text: '', margin: [0, 0, 0, 0]},
                                {
                                    fontSize: 12,
                                    width: 'auto',
                                    alignment: 'center',
                                    text: 'MTRA. ADELA NAJMIAS ROCHMAN',
                                    color: '#aa845b',
                                    bold: true,
                                    margin: [0, 5, 0, 0]
                                },
                                {
                                    fontSize: 12,
                                    width: 'auto',
                                    text: 'Fundadora',
                                    alignment: 'center',
                                    margin: [0, 5, 0, 0]
                                }]
                            },
                            {
                                alignment: 'right',
                                stack: [
                                imagenes_certificado['margieAmkie'] ? {
                                    width: 220,
                                    image: 'margieAmkie'
                                } : {text: '', margin: [0, 0, 0, 0]},
                                {
                                    fontSize: 12,
                                    width: 'auto',
                                    alignment: 'center',
                                    text: 'MARGIE AMKIE COHEN',
                                    color: '#aa845b',
                                    bold: true,
                                    margin: [85, 0, 0, 0]
                                },
                                {
                                    fontSize: 12,
                                    width: 'auto',
                                    text: 'Fundadora',
                                    alignment: 'center',
                                    margin: [85, 5, 0, 0]
                                }]
                            }]
                        },
                        {
                            fontSize: 18,
                            width: 'auto',
                            text: '29/08/2024',
                            margin: [350, 29, 0, 0]
                        },
                        imagenes_certificado['disennioFondo'] ? {
                            width: '450',
                            alignment: 'right',
                            image: 'disennioFondo'
                        } : {text: '', margin: [0, 0, 0, 0]}]
                    },
                    imagenes_certificado['esquinaDerecha'] ? {
                        width: '175',
                        image: 'esquinaDerecha',
                        alignment: 'right',
                    } : {text: '', width: '175'}]
                }],
                images: imagenes_certificado
            };
            
            Swal.close();
            
            const pdfDiploma = pdfMake.createPdf(this.diploma);
            pdfDiploma.open();
        },

        beforeDestroy()
        {
            this.detener_contador();
            this.limpiar_temporizador_puntos();
            this.limpiarParticulas();
            if(this.particulasContainer && this.particulasContainer.parentNode)
            {
                this.particulasContainer.parentNode.removeChild(this.particulasContainer);
                this.particulasContainer = null;
            }
            if(this.audioPuntos)
            {
                this.audioPuntos.pause();
                this.audioPuntos = null;
            }
        },
    }
});
