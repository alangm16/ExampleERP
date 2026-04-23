axios.defaults.headers.common['token'] = global_token;

var vue_app = new Vue(
{
    el: '#vue-app',
    data:
    {
        portfolioTags: [
        {
            itemIndex: 0,
            words: ['Do you', 'Even Lift?'],
            position:
            {
                top: '200px',
                left: '340px'
            },
            isVisible: true,
        }],
        proyectos: [],
        loaded: false,
        porPagina: 50,
        currentLanguage: 'es',
        translations: window.translations || {},
        loadingMedia: new Map(),
    },
    computed:
    {
        t()
        {
            return this.translations[this.currentLanguage] || this.translations.es || {};
        },

        bloquesProyectos()
        {
            if(this.proyectos.length === 0)
            {
                return [];
            }
            const bloques = [];
            const PROYECTOS_POR_BLOQUE = 7;
            for(let i = 0; i < this.proyectos.length; i += PROYECTOS_POR_BLOQUE)
            {
                const bloque = this.proyectos.slice(i, i + PROYECTOS_POR_BLOQUE);
                bloques.push(bloque);
            }
            return bloques;
        },

        bloquesMobile()
        {
            if(this.proyectos.length === 0)
            {
                return [];
            }
            const bloques = [];
            const PROYECTOS_POR_BLOQUE_MOBILE = 5;
            for(let i = 0; i < this.proyectos.length; i += PROYECTOS_POR_BLOQUE_MOBILE)
            {
                const bloque = this.proyectos.slice(i, i + PROYECTOS_POR_BLOQUE_MOBILE);
                bloques.push(bloque);
            }
            return bloques;
        }
    },

    watch:
    {
        currentLanguage(newLang, oldLang)
        {
            if(newLang !== oldLang)
            {
                this.$forceUpdate();
            }
        }
    },

    mounted: async function()
    {
        this.currentLanguage = this.getCurrentLanguage();
        await this.get_all_proyectos();
        this.$forceUpdate();
        this.$nextTick(() => {
            this.initializeHLSVideos();
        });
        
        // Escuchar cambios de idioma
        window.addEventListener('languageChanged', (event) => {
            this.currentLanguage = event.detail.language;
            this.get_all_proyectos();
            this.$nextTick(() => {
                this.initializeHLSVideos();
            });
        });
    },

    methods:
    {
        // Método para obtener el idioma actual
        getCurrentLanguage()
        {
            const stored = localStorage.getItem('selectedLanguage');
            return (stored && ['es','en'].includes(stored)) ? stored : 'es';
        },
        // Métodos para ordenamiento
        getGlobalIndex(bloqueIndex, proyectoIndex)
        {
            return (bloqueIndex * 7) + proyectoIndex;
        },

        getGlobalIndexMobile(bloqueIndex, proyectoIndex)
        {
            return (bloqueIndex * 5) + proyectoIndex;
        },
        // Intercambiar posiciones de dos proyectos
        intercambiarProyectos(proyecto1, proyecto2)
        {
            const orden_temp = proyecto1.ORDEN;
            proyecto1.ORDEN = proyecto2.ORDEN;
            proyecto2.ORDEN = orden_temp;
            const index_1 = this.proyectos.findIndex(p => p.ID === proyecto1.ID);
            const index_2 = this.proyectos.findIndex(p => p.ID === proyecto2.ID);
            if(index_1 !== -1 && index_2 !== -1)
            {
                [this.proyectos[index_1], this.proyectos[index_2]] = [this.proyectos[index_2], this.proyectos[index_1]];
                this.actualizarOrdenEnServidor([
                {
                    id: proyecto1.ID,
                    orden: proyecto1.ORDEN
                },
                {
                    id: proyecto2.ID,
                    orden: proyecto2.ORDEN
                }]);
                this.$forceUpdate();
            }
        },

        async actualizarOrdenEnServidor(proyectosOrden)
        {
            const response = await axios.put(`${global_apiserver}/public/website/actualizar-orden/`, { proyectos: proyectosOrden });
            if(response.data.response !== 'success')
            {
                await this.get_all_proyectos();
            }
        },
        // MÉTODOS FALTANTES PARA LOS EVENTOS DEL TEMPLATE
        reappearTags(index)
        {
        },

        onImageLeave()
        {
        },

        handleTagClick(tag)
        {
        },
        // Métodos para proyectos
        get_all_proyectos: async function()
        {
            try
            {
                let response = await axios.get(`${global_apiserver}/public/website/proyectos/`, { 
                    params: { lang: this.currentLanguage } 
                });
                let proyectos_data = [];
                if(response.data && response.data.data)
                {
                    proyectos_data = response.data.data;
                }
                else
                {
                    proyectos_data = response.data;
                }
                if(!Array.isArray(proyectos_data))
                {
                    proyectos_data = [];
                }
                
                proyectos_data = proyectos_data.filter(proyecto => {
                    if(proyecto.ACTIVO != 1) return false;
                    
                    if(proyecto.ETIQUETAS) {
                        const etiquetas = proyecto.ETIQUETAS.toLowerCase();
                        if(etiquetas.includes('diario') || etiquetas.includes('journal')) {
                            return false;
                        }
                    }
                    
                    return true;
                });
                
                this.proyectos = proyectos_data.sort((a, b) =>
                {
                    const orden_a = parseInt(a.ORDEN) || 0;
                    const orden_b = parseInt(b.ORDEN) || 0;
                    return orden_a - orden_b;
                });
                this.proyectos = this.proyectos.slice(0, this.porPagina);
                this.loaded = true;
                this.proyectos.forEach(proyecto => {
                    if(proyecto.ID)
                    {
                        this.loadingMedia.set(proyecto.ID, true);
                    }
                });
            }
            catch(error)
            {
                this.proyectos = [];
                this.loaded = true;
            }
        },
        // Métodos para nombres
        getImageName(proyecto)
        {
            if(!proyecto) return 'Proyecto Sin Nombre';
            if(proyecto.TITULO && proyecto.TITULO.trim() !== '' && proyecto.TITULO !== 'NULL')
            {
                return proyecto.TITULO;
            }
            if(proyecto.NOMBRE_IMAGEN && proyecto.NOMBRE_IMAGEN.trim() !== '' && proyecto.NOMBRE_IMAGEN !== 'NULL')
            {
                return proyecto.NOMBRE_IMAGEN;
            }
            return this.currentLanguage === 'en' ? 'Unnamed Project' : 'Proyecto Sin Nombre';
        },

        getProyectoInfo(proyecto)
        {
            if(!proyecto || !proyecto.TITULO) return '';
            
            const titulo = proyecto.TITULO || 'Sin título';
            const resumen = proyecto.RESUMEN || '';
            const descripcion = proyecto.DESCRIPCION || '';
            
            let info = titulo;
            if(resumen) info += ` / ${resumen}`;
            if(descripcion) info += ` / ${descripcion}`;
            
            return info;
        },
        // Métodos enlaces
        getProyectoLink(proyecto)
        {
            if(!proyecto) return './proyectos';
            if(proyecto.PERMALINK && proyecto.PERMALINK.trim() !== '' && proyecto.PERMALINK !== 'NULL')
            {
                return `./proyectos/${proyecto.PERMALINK}`;
            }
            return `./vista-proyecto/${proyecto.ID}`;
        },
        // Métodos para videos
        isVideoLink(proyecto)
        {
            if(!proyecto || !proyecto.ENLACE) return false;
            const enlace = proyecto.ENLACE.toLowerCase().trim();
            return enlace.includes('youtube.com') || enlace.includes('youtu.be') || enlace.includes('vimeo.com') || enlace.includes('loom.com') || enlace.includes('.m3u8') || enlace.includes('.mp4');
        },
        getVideoType(proyecto)
        {
            if(!proyecto || !proyecto.ENLACE) return null;
            const enlace = proyecto.ENLACE.toLowerCase().trim();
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
        getVideoId(proyecto)
        {
            if(!proyecto || !proyecto.ENLACE) return null;
            const enlace = proyecto.ENLACE.trim();
            const tipo = this.getVideoType(proyecto);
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
        getVideoEmbedUrl(proyecto)
        {
            if(!this.isVideoLink(proyecto)) return null;
            const tipo = this.getVideoType(proyecto);
            const videoId = this.getVideoId(proyecto);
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
        isDirectVideoUrl(proyecto)
        {
            const tipo = this.getVideoType(proyecto);
            return tipo === 'vimeo-direct';
        },
        isVimeoVideo(proyecto)
        {
            const tipo = this.getVideoType(proyecto);
            return tipo === 'vimeo' || tipo === 'vimeo-direct';
        },
        markMediaAsLoaded(proyectoId)
        {
            this.loadingMedia.set(proyectoId, false);
            this.$forceUpdate();
        },

        isMediaLoading(proyectoId)
        {
            if(!proyectoId) return false;
            return this.loadingMedia.get(proyectoId) === true;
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
                        const proyectoId = video.getAttribute('data-proyecto-id');
                        if(proyectoId)
                        {
                            this.loadingMedia.set(proyectoId, true);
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
                                    if(proyectoId && !hasStartedPlaying)
                                    {
                                        hasStartedPlaying = true;
                                        setTimeout(() => {
                                            this.markMediaAsLoaded(proyectoId);
                                        }, 500);
                                    }
                                };
                                
                                hls.on(Hls.Events.MANIFEST_PARSED, () => {
                                    video.play().catch(() => {});
                                });
                                
                                video.addEventListener('canplaythrough', markAsReady, { once: true });
                                video.addEventListener('playing', () => {
                                    if(proyectoId && this.isMediaLoading(proyectoId))
                                    {
                                        setTimeout(() => {
                                            this.markMediaAsLoaded(proyectoId);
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
                                                if(proyectoId)
                                                {
                                                    this.markMediaAsLoaded(proyectoId);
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
                                    if(proyectoId)
                                    {
                                        setTimeout(() => {
                                            this.markMediaAsLoaded(proyectoId);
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
                                if(proyectoId && !hasMarkedAsReady)
                                {
                                    hasMarkedAsReady = true;
                                    const delay = isVimeoDirect ? 2000 : 500;
                                    setTimeout(() => {
                                        this.markMediaAsLoaded(proyectoId);
                                    }, delay);
                                }
                            };
                            
                            const checkIfPlaying = () => {
                                if(proyectoId && this.isMediaLoading(proyectoId))
                                {
                                    if(video.readyState >= 4 && !video.paused)
                                    {
                                        playingCheckCount++;
                                        if(playingCheckCount >= 2)
                                        {
                                            setTimeout(() => {
                                                this.markMediaAsLoaded(proyectoId);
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
                                if(proyectoId && this.isMediaLoading(proyectoId))
                                {
                                    playingCheckCount++;
                                    if(playingCheckCount >= 2)
                                    {
                                        setTimeout(() => {
                                            this.markMediaAsLoaded(proyectoId);
                                        }, isVimeoDirect ? 2000 : 1000);
                                    }
                                    else
                                    {
                                        setTimeout(checkIfPlaying, 500);
                                    }
                                }
                            }, { once: true });
                            
                            video.addEventListener('timeupdate', () => {
                                if(isVimeoDirect && proyectoId && this.isMediaLoading(proyectoId) && video.currentTime > 0.5 && !video.paused)
                                {
                                    setTimeout(() => {
                                        if(this.isMediaLoading(proyectoId))
                                        {
                                            this.markMediaAsLoaded(proyectoId);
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
                    const images = document.querySelectorAll('.proyecto-imagen img');
                    images.forEach(img => {
                        const proyectoId = img.getAttribute('data-proyecto-id');
                        if(proyectoId)
                        {
                            this.loadingMedia.set(proyectoId, true);
                        }
                        if(img.complete)
                        {
                            if(proyectoId)
                            {
                                this.markMediaAsLoaded(proyectoId);
                            }
                        }
                        else
                        {
                            img.addEventListener('load', () => {
                                if(proyectoId)
                                {
                                    this.markMediaAsLoaded(proyectoId);
                                }
                            }, { once: true });
                            img.addEventListener('error', () => {
                                if(proyectoId)
                                {
                                    this.markMediaAsLoaded(proyectoId);
                                }
                            }, { once: true });
                        }
                    });
                    const iframes = document.querySelectorAll('.proyecto-imagen iframe');
                    iframes.forEach(iframe => {
                        const proyectoId = iframe.getAttribute('data-proyecto-id');
                        if(proyectoId)
                        {
                            this.loadingMedia.set(proyectoId, true);
                        }
                        const iframeSrc = iframe.getAttribute('src') || iframe.src;
                        const isVimeoIframe = iframeSrc && iframeSrc.includes('player.vimeo.com');
                        if(isVimeoIframe)
                        {
                            iframe.addEventListener('load', () => {
                                setTimeout(() => {
                                    if(proyectoId)
                                    {
                                        this.markMediaAsLoaded(proyectoId);
                                    }
                                }, 3000);
                            }, { once: true });
                        }
                        else
                        {
                            iframe.addEventListener('load', () => {
                                setTimeout(() => {
                                    if(proyectoId)
                                    {
                                        this.markMediaAsLoaded(proyectoId);
                                    }
                                }, 1000);
                            }, { once: true });
                        }
                    });
                }, 500);
            });
        },
        // Método switch languages
        changeLanguage(newLang)
        {
            if(['es', 'en'].includes(newLang) && newLang !== this.currentLanguage)
            {
                this.currentLanguage = newLang;
                localStorage.setItem('selectedLanguage', newLang);
                
                // Emitir evento de cambio de idioma
                const event = new CustomEvent('languageChanged', {
                    detail: { language: newLang }
                });
                window.dispatchEvent(event);
            }
        }
    }
});
