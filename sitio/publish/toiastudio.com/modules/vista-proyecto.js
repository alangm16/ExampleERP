axios.defaults.headers.common['token'] = global_token;

var vue_app_proyecto = new Vue(
{
    el: '#vue-app-proyecto',
    data:
    {
        proyecto: null,
        bloques: [],
        seccionesAgrupadas: [],
        loaded: false,
        currentLanguage: 'es',
        proyectoId: null,
        proyectoPermalink: null,
        loadingMedia: new Map()
    },

    mounted: async function()
    {
        this.currentLanguage = this.getCurrentLanguage();
        this.obtenerParametrosUrl();
        await this.cargarProyecto();
        await this.cargarSecciones();
        this.procesarBloques();
        this.initLanguageSwitcher();
        this.$nextTick(() => {
            this.initializeHLSVideos();
        });
    },

    methods:
    {
        getCurrentLanguage()
        {
            const stored = localStorage.getItem('selectedLanguage');
            return (stored && ['es','en'].includes(stored)) ? stored : 'es';
        },

        obtenerParametrosUrl()
        {
            const urlPath = window.location.pathname;
            const urlParams = new URLSearchParams(window.location.search);
            
            if(urlParams.get('id'))
            {
                this.proyectoId = urlParams.get('id');
                return;
            }
            
            if(urlParams.get('permalink'))
            {
                this.proyectoPermalink = urlParams.get('permalink');
                return;
            }
            
            const pathParts = urlPath.split('/');
            const proyectosIndex = pathParts.indexOf('proyectos');
            if(proyectosIndex !== -1 && pathParts.length > proyectosIndex + 1)
            {
                this.proyectoPermalink = pathParts[proyectosIndex + 1];
            }
        },

        async cambiarIdioma(nuevoIdioma)
        {
            if(!['es','en'].includes(nuevoIdioma) || nuevoIdioma === this.currentLanguage) return;
            
            localStorage.setItem('selectedLanguage', nuevoIdioma);
            const idiomaAnterior = this.currentLanguage;
            this.currentLanguage = nuevoIdioma;
            
            if (this.proyectoId)
            {
                await this.cargarProyectoPorId(this.proyectoId, nuevoIdioma);
            } 
            else if (this.proyectoPermalink)
            {
                await this.obtenerIdPorPermalink();
                if (this.proyectoId)
                {
                    await this.cargarProyectoPorId(this.proyectoId, nuevoIdioma);
                }
            }
            
            await this.cargarSecciones();
            this.procesarBloques();
            this.$nextTick(() => {
                this.initializeHLSVideos();
            });
            
            if(window.languageSwitcher)
            {
                window.languageSwitcher.currentLanguage = nuevoIdioma;
                window.languageSwitcher.updatePageTranslations(nuevoIdioma);
                window.languageSwitcher.updateActiveLanguage();
            }
            
            if(this.proyecto && this.proyecto.PERMALINK)
            {
                const baseUrl = window.location.origin + window.location.pathname.split('/proyectos/')[0];
                const nuevaUrl = `${baseUrl}/proyectos/${this.proyecto.PERMALINK}`;
                window.history.replaceState(null, '', nuevaUrl);
                this.proyectoPermalink = this.proyecto.PERMALINK;
            }
        },

        async obtenerIdPorPermalink()
        {
            if (!this.proyectoPermalink) return;
            
            const response = await axios.get(`${global_apiserver}/public/website/permalink/`,
            {
                params:
                {
                    permalink: this.proyectoPermalink,
                    lang: this.currentLanguage
                }
            });
            
            if (response && response.data && response.data.data)
            {
                this.proyectoId = response.data.data.ID;
            }
        },

        async cargarProyectoPorId(id, idioma)
        {
            const response = await axios.get(`${global_apiserver}/public/website/proyecto/`,
            {
                params:
                {
                    id: id,
                    lang: idioma
                }
            });
            
            if (response && response.data && response.data.data)
            {
                this.proyecto = response.data.data;
                this.proyectoId = this.proyecto.ID;
            }
        },

        async cargarProyecto()
        {
            if(this.proyectoPermalink)
            {
                await this.obtenerIdPorPermalink();
            }
            if(this.proyectoId)
            {
                await this.cargarProyectoPorId(this.proyectoId, this.currentLanguage);
                if(this.proyecto && this.proyecto.PERMALINK && this.proyecto.PERMALINK !== this.proyectoPermalink)
                {
                    const baseUrl = window.location.origin + window.location.pathname.split('/proyectos/')[0];
                    const nuevaUrl = `${baseUrl}/proyectos/${this.proyecto.PERMALINK}`;
                    window.history.replaceState(null, '', nuevaUrl);
                    this.proyectoPermalink = this.proyecto.PERMALINK;
                }
            }
        },

        initLanguageSwitcher()
        {
            window.addEventListener('languageChanged', async (e) =>
            {
                const newLang = e.detail.language;
                if (newLang !== this.currentLanguage)
                {
                    await this.cambiarIdioma(newLang);
                }
            });

            if(window.languageSwitcher)
            {
                const originalSetLanguage = window.languageSwitcher.setLanguage.bind(window.languageSwitcher);
                window.languageSwitcher.setLanguage = async (lang) =>
                {
                    if(!['es', 'en'].includes(lang)) return;

                    localStorage.setItem('selectedLanguage', lang);
                    window.languageSwitcher.currentLanguage = lang;
                    window.languageSwitcher.updatePageTranslations(lang);
                    window.languageSwitcher.updateActiveLanguage();

                    const event = new CustomEvent('languageChanged',
                    {
                        detail: { language: lang }
                    });
                    window.dispatchEvent(event);
                };
            }
        },

        async cargarSecciones()
        {
            if(!this.proyectoId) return;
            const response = await axios.get(`${global_apiserver}/public/website/secciones/`,
            {
                params:
                {
                    proyecto_id: this.proyectoId,
                    lang: this.currentLanguage
                }
            });
            if(response.data && response.data.data)
            {
                this.bloques = response.data.data;
            }
            this.loaded = true;
        },

      procesarBloques()
        {
            this.seccionesAgrupadas = [];
            
            // Obtener todas las secciones y aplanar el array
            let todasLasSecciones = [];
            this.bloques.forEach((bloque) =>
            {
                if (Array.isArray(bloque))
                {
                    bloque.forEach(seccion =>
                    {
                        todasLasSecciones.push(seccion);
                    });
                }
                else
                {
                    todasLasSecciones.push(bloque);
                }
            });

            // Ordenar por ORDEN
            todasLasSecciones.sort((a, b) => (parseInt(a.ORDEN) || 0) - (parseInt(b.ORDEN) || 0));
            
            // Agrupar de 3 en 3
            for (let i = 0; i < todasLasSecciones.length; i += 3)
            {
                const elementos = [
                    todasLasSecciones[i] || null,
                    todasLasSecciones[i + 1] || null,
                    todasLasSecciones[i + 2] || null
                ].filter(el => el !== null);

                let grupo = {
                    izquierda: null,
                    centro: null,
                    derecha: null,
                    elementCount: elementos.length
                };

                if (elementos.length === 1) {
                    // Un solo elemento: siempre al centro
                    grupo.centro = elementos[0];
                }
                else if (elementos.length === 2) {
                    // Dos elementos: izquierda y centro
                    grupo.izquierda = elementos[0];
                    grupo.centro = elementos[1];
                }
                else if (elementos.length === 3) {
                    // Tres elementos: distribución normal
                    grupo.izquierda = elementos[0];
                    grupo.centro = elementos[1];
                    grupo.derecha = elementos[2];
                }

                if (elementos.length > 0)
                {
                    this.seccionesAgrupadas.push(grupo);
                }
            }
        },

        sanitizeHtml(html)
        {
            if(!html) return '';
           
            return html
                .replace(/<p><br\s*\/?><\/p>/gi, '<br>')
                .replace(/<p><\/p>/gi, '')
                .replace(/\s+/g, ' ')
                .trim();
        },
        // Métodos para videos
        isVideoLink(seccion)
        {
            if(!seccion) return false;
            const enlace = (seccion.ENLACE || seccion.PREVIEW || seccion.VIDEO_MOBILE || '').toLowerCase().trim();
            if(!enlace) return false;
            return enlace.includes('youtube.com') || enlace.includes('youtu.be') || enlace.includes('vimeo.com') || enlace.includes('loom.com') || enlace.includes('.m3u8') || enlace.includes('.mp4');
        },
        getVideoType(seccion)
        {
            if(!seccion) return null;
            const enlace = (seccion.ENLACE || seccion.PREVIEW || seccion.VIDEO_MOBILE || '').toLowerCase().trim();
            if(!enlace) return null;
            if(enlace.includes('youtube.com') || enlace.includes('youtu.be')) return 'youtube';
            if(enlace.includes('vimeo.com'))
            {
                if(enlace.includes('.m3u8') || enlace.includes('.mp4') || enlace.includes('progressive_redirect') || enlace.includes('external'))
                {
                    return 'vimeo-direct';
                }
                return 'vimeo';
            }
            if(enlace.includes('loom.com')) return 'loom';
            return null;
        },
        getVideoId(seccion)
        {
            if(!seccion) return null;
            const enlace = (seccion.ENLACE || seccion.PREVIEW || seccion.VIDEO_MOBILE || '').trim();
            if(!enlace) return null;
            const tipo = this.getVideoType(seccion);
            if(tipo === 'youtube')
            {
                const match = enlace.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s?#]+)/);
                return match ? match[1] : null;
            }
            if(tipo === 'vimeo')
            {
                const match = enlace.match(/(?:vimeo\.com\/|player\.vimeo\.com\/video\/)(\d+)/);
                return match ? match[1] : null;
            }
            if(tipo === 'vimeo-direct')
            {
                return enlace;
            }
            if(tipo === 'loom')
            {
                const match = enlace.match(/loom\.com\/share\/([a-zA-Z0-9]+)/);
                return match ? match[1] : null;
            }
            return null;
        },
        getVideoEmbedUrl(seccion)
        {
            if(!this.isVideoLink(seccion)) return null;
            const tipo = this.getVideoType(seccion);
            const videoId = this.getVideoId(seccion);
            if(!videoId) return null;
            if(tipo === 'youtube')
            {
                return `https://www.youtube.com/embed/${videoId}?autoplay=1&mute=1&loop=1&playlist=${videoId}`;
            }
            if(tipo === 'vimeo')
            {
                return `https://player.vimeo.com/video/${videoId}?autoplay=1&muted=1&loop=1&background=1&controls=0`;
            }
            if(tipo === 'vimeo-direct')
            {
                return videoId;
            }
            if(tipo === 'loom')
            {
                return `https://www.loom.com/embed/${videoId}?autoplay=true&muted=true`;
            }
            return null;
        },
        isDirectVideoUrl(seccion)
        {
            const tipo = this.getVideoType(seccion);
            return tipo === 'vimeo-direct';
        },
        isVimeoVideo(seccion)
        {
            const tipo = this.getVideoType(seccion);
            return tipo === 'vimeo' || tipo === 'vimeo-direct';
        },
        markMediaAsLoaded(seccionId)
        {
            this.loadingMedia.set(seccionId, false);
            this.$forceUpdate();
        },
        isMediaLoading(seccionId)
        {
            if(!seccionId) return false;
            return this.loadingMedia.get(seccionId) === true;
        },
        initializeHLSVideos()
        {
            if(typeof Hls === 'undefined')
            {
                return;
            }
            this.$nextTick(() => {
                setTimeout(() => {
                    const videos = document.querySelectorAll('video');
                    videos.forEach(video => {
                        const seccionId = video.getAttribute('data-seccion-id');
                        if(seccionId)
                        {
                            this.loadingMedia.set(seccionId, true);
                        }
                        const videoSrc = video.src || video.getAttribute('src');
                        const isHLS = videoSrc && (videoSrc.includes('.m3u8') || video.getAttribute('src')?.includes('.m3u8'));
                        const isVimeoDirect = videoSrc && (videoSrc.includes('player.vimeo.com') || videoSrc.includes('vimeo.com'));
                        
                        if(isHLS)
                        {
                            if(Hls.isSupported())
                            {
                                const hls = new Hls({
                                    enableWorker: true,
                                    lowLatencyMode: false
                                });
                                hls.loadSource(videoSrc);
                                hls.attachMedia(video);
                                
                                let hasStartedPlaying = false;
                                const markAsReady = () => {
                                    if(seccionId && !hasStartedPlaying)
                                    {
                                        hasStartedPlaying = true;
                                        setTimeout(() => {
                                            this.markMediaAsLoaded(seccionId);
                                        }, 500);
                                    }
                                };
                                
                                hls.on(Hls.Events.MANIFEST_PARSED, () => {
                                    video.play().catch(() => {});
                                });
                                
                                video.addEventListener('canplaythrough', markAsReady, { once: true });
                                video.addEventListener('playing', () => {
                                    if(seccionId && this.isMediaLoading(seccionId))
                                    {
                                        setTimeout(() => {
                                            this.markMediaAsLoaded(seccionId);
                                        }, 1000);
                                    }
                                }, { once: true });
                                
                                hls.on(Hls.Events.ERROR, (event, data) => {
                                    if(data.fatal)
                                    {
                                        switch(data.type)
                                        {
                                            case Hls.ErrorTypes.NETWORK_ERROR:
                                                hls.startLoad();
                                                break;
                                            case Hls.ErrorTypes.MEDIA_ERROR:
                                                hls.recoverMediaError();
                                                break;
                                            default:
                                                if(seccionId)
                                                {
                                                    this.markMediaAsLoaded(seccionId);
                                                }
                                                hls.destroy();
                                                break;
                                        }
                                    }
                                });
                            }
                            else if(video.canPlayType('application/vnd.apple.mpegurl'))
                            {
                                video.src = videoSrc;
                                const markAsReady = () => {
                                    if(seccionId)
                                    {
                                        setTimeout(() => {
                                            this.markMediaAsLoaded(seccionId);
                                        }, 1000);
                                    }
                                };
                                video.addEventListener('canplaythrough', markAsReady, { once: true });
                                video.addEventListener('playing', markAsReady, { once: true });
                                video.play().catch(() => {});
                            }
                        }
                        else
                        {
                            let hasMarkedAsReady = false;
                            let playingCheckCount = 0;
                            const maxPlayingChecks = 10;
                            
                            const handleVideoReady = () => {
                                if(seccionId && !hasMarkedAsReady)
                                {
                                    hasMarkedAsReady = true;
                                    const delay = isVimeoDirect ? 2000 : 500;
                                    setTimeout(() => {
                                        this.markMediaAsLoaded(seccionId);
                                    }, delay);
                                }
                            };
                            
                            const checkIfPlaying = () => {
                                if(seccionId && this.isMediaLoading(seccionId))
                                {
                                    if(video.readyState >= 4 && !video.paused)
                                    {
                                        playingCheckCount++;
                                        if(playingCheckCount >= 2)
                                        {
                                            setTimeout(() => {
                                                this.markMediaAsLoaded(seccionId);
                                            }, isVimeoDirect ? 1500 : 1000);
                                        }
                                        else
                                        {
                                            setTimeout(checkIfPlaying, 500);
                                        }
                                    }
                                    else if(playingCheckCount < maxPlayingChecks)
                                    {
                                        setTimeout(checkIfPlaying, 500);
                                    }
                                }
                            };
                            
                            video.addEventListener('canplaythrough', () => {
                                if(isVimeoDirect)
                                {
                                    setTimeout(handleVideoReady, 1000);
                                }
                                else
                                {
                                    handleVideoReady();
                                }
                            }, { once: true });
                            
                            video.addEventListener('playing', () => {
                                if(seccionId && this.isMediaLoading(seccionId))
                                {
                                    playingCheckCount++;
                                    if(playingCheckCount >= 2)
                                    {
                                        setTimeout(() => {
                                            this.markMediaAsLoaded(seccionId);
                                        }, isVimeoDirect ? 2000 : 1000);
                                    }
                                    else
                                    {
                                        setTimeout(checkIfPlaying, 500);
                                    }
                                }
                            }, { once: true });
                            
                            video.addEventListener('timeupdate', () => {
                                if(isVimeoDirect && seccionId && this.isMediaLoading(seccionId) && video.currentTime > 0.5 && !video.paused)
                                {
                                    setTimeout(() => {
                                        if(this.isMediaLoading(seccionId))
                                        {
                                            this.markMediaAsLoaded(seccionId);
                                        }
                                    }, 1000);
                                }
                            }, { once: true });
                            
                            video.addEventListener('error', handleVideoReady, { once: true });
                            
                            if(video.readyState >= 4)
                            {
                                if(isVimeoDirect)
                                {
                                    setTimeout(handleVideoReady, 2000);
                                }
                                else
                                {
                                    handleVideoReady();
                                }
                            }
                            else if(video.readyState >= 3 && !isVimeoDirect)
                            {
                                handleVideoReady();
                            }
                            
                            if(isVimeoDirect)
                            {
                                setTimeout(() => {
                                    checkIfPlaying();
                                }, 1000);
                            }
                        }
                    });
                    const iframes = document.querySelectorAll('.vista_proyecto_image iframe');
                    iframes.forEach(iframe => {
                        const seccionId = iframe.getAttribute('data-seccion-id');
                        if(seccionId)
                        {
                            this.loadingMedia.set(seccionId, true);
                        }
                        const iframeSrc = iframe.getAttribute('src') || iframe.src;
                        const isVimeoIframe = iframeSrc && iframeSrc.includes('player.vimeo.com');
                        if(isVimeoIframe)
                        {
                            iframe.addEventListener('load', () => {
                                setTimeout(() => {
                                    if(seccionId)
                                    {
                                        this.markMediaAsLoaded(seccionId);
                                    }
                                }, 3000);
                            }, { once: true });
                        }
                        else
                        {
                            iframe.addEventListener('load', () => {
                                setTimeout(() => {
                                    if(seccionId)
                                    {
                                        this.markMediaAsLoaded(seccionId);
                                    }
                                }, 1000);
                            }, { once: true });
                        }
                    });
                }, 500);
            });
        }
    }
});