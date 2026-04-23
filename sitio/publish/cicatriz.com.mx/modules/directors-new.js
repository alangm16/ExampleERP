axios.defaults.headers.common['token'] = global_token;
window.directorApp = new Vue(
{
    el: '#directors-new',
    data()
    {
        return {
            loading: true,
            error: null,
            currentDirector: null,
            currentLang: 'es',
            directorId: null,
            directorPermalink: null,
            bloques: [],
            modalVideo: null,
            modalVideoLoading: false,
            scrollListener: null,
            allVideos: [],
            heroVideoPlaying: false,
            activeVideo: null,
            isMobile: false,
            videoReady: false,
            heroInitialized: false,
            isIOS: false,
            isSafari: false
        };
    },

    created()
    {
        this.initializeLanguage();
        this.detectDevice();
        this.detectMobile();
        this.resizeTimeout = null;
        this.orientationTimeout = null;
        
        this.handleResize = () =>
        {
            clearTimeout(this.resizeTimeout);
            this.resizeTimeout = setTimeout(() =>
            {
                const wasMobile = this.isMobile;
                this.detectMobile();
                if(wasMobile !== this.isMobile)
                {
                    this.reloadVideosForDevice();
                }
            }, 300);
        };
        
        this.handleOrientation = () =>
        {
            clearTimeout(this.orientationTimeout);
            
            const groups = this.$el?.querySelectorAll('.director-group');
            if(groups)
            {
                groups.forEach(g => g.classList.add('rotating'));
            }
            
            this.orientationTimeout = setTimeout(async () =>
            {
                this.detectMobile();
                this.pauseAllVideos();
                await this.$nextTick();
                await this.reloadVideosForDevice();
                
                if(groups)
                {
                    groups.forEach(g => g.classList.remove('rotating'));
                }
            }, 500);
        };
        
        window.addEventListener('resize', this.handleResize);
        window.addEventListener('orientationchange', this.handleOrientation);
    },

    async mounted()
    {
        try
        {
            // Detectar móvil antes de cargar datos
            this.detectMobile();
            await this.loadDirectorData();
            await this.$nextTick();
            
            // Cargar solo el primer video del hero primero para el preloader
            await this.initializeHeroVideoOnly();
            
            // Solo inicializar scroll effect en desktop
            if(!this.isMobile)
            {
                this.initScrollEffect();
            }
            
            // Cargar el resto de videos en background
            this.observeVideos();
            
            // Asegurar que los videos se carguen con la fuente correcta desde el inicio
            setTimeout(() =>
            {
                this.ensureCorrectVideoSources();
            }, 1000);
            
            // Para iOS, agregar listener de touch para iniciar reproducción
            if(this.isIOS)
            {
                this.setupIOSTouchHandler();
            }
        }
        catch (error)
        {
            this.error = 'Error al cargar el contenido';
        }
        finally
        {
            this.loading = false;
        }
    },

    methods:
    {
        /* -------------------- VIMEO VIDEO INITIALIZATION -------------------- */
        async initializeHeroVideoOnly()
        {
            if(!this.groupedVideos || !this.groupedVideos.length) return;
            
            const firstGroup = this.groupedVideos[0];
            if(!firstGroup || !firstGroup.hero) return;
            
            const heroVideo = this.$el.querySelector('.director-hero video');
            if(!heroVideo) return;
            
            const videoData = firstGroup.hero;
            const selectedUrl = this.getSelectedUrl(videoData);
            
            heroVideo.muted = true;
            heroVideo.setAttribute('playsinline', '');
            heroVideo.setAttribute('webkit-playsinline', '');
            
            this.heroInitialized = true;
            
            return new Promise((resolve) => {
                if(this.isVimeoHlsUrl(selectedUrl))
                {
                    this.setupVimeoVideo(heroVideo, videoData, 0, resolve);
                }
                else
                {
                    const onReady = () => {
                        this.videoReady = true;
                        resolve();
                    };
                    
                    if(this.isIOS || this.isSafari)
                    {
                        heroVideo.addEventListener('canplay', onReady, { once: true });
                    }
                    else
                    {
                        heroVideo.addEventListener('loadedmetadata', onReady, { once: true });
                    }
                    
                    heroVideo.addEventListener('error', () => {
                        this.videoReady = true;
                        resolve();
                    }, { once: true });
                }
            });
        },

        async observeVideos()
        {
            await this.initializeVimeoVideos();
            if(this.isMobile)
            {
                this.initMobileAutoplay();
            }
        },

        detectDevice()
        {
            const ua = navigator.userAgent;
            this.isIOS = /iPad|iPhone|iPod/.test(ua) && !window.MSStream;
            this.isSafari = /^((?!chrome|android).)*safari/i.test(ua);
        },

        detectMobile()
        {
            this.isMobile = window.innerWidth <= 820;
        },

        setupIOSTouchHandler()
        {
            let hasInteracted = false;
            const handler = async () =>
            {
                if(hasInteracted) return;
                hasInteracted = true;
                
                const videos = this.$el.querySelectorAll('video');
                for(const video of videos)
                {
                    if(video !== this.$refs.modalVideoPlayer)
                    {
                        video.muted = true;
                        video.setAttribute('playsinline', '');
                        video.setAttribute('webkit-playsinline', '');
                        
                        try
                        {
                            await video.play();
                        }
                        catch(e)
                        {
                        }
                    }
                }
                
                document.removeEventListener('touchstart', handler);
                document.removeEventListener('click', handler);
            };
            
            document.addEventListener('touchstart', handler, { once: true, passive: true });
            document.addEventListener('click', handler, { once: true });
        },

        pauseAllVideos()
        {
            if(!this.isMobile)
            {
                this.$el.querySelectorAll('video').forEach(video =>
                    {
                        video.pause();
                        video.currentTime = 0;
                });
                this.activeVideo = null;
                this.heroVideoPlaying = false;
            }
        },

        async resumeMobileVideos()
        {
            if(!this.isMobile) return;
            
            const videoPromises = [];
            this.$el.querySelectorAll('video').forEach((video, index) =>
            {
                if(video === this.$refs.modalVideoPlayer) return;
                
                const container = video.closest('.director-hero, .video-small, .video-large');
                const videoData = this.getVideoDataFromContainer(container);
                
                if(videoData)
                {
                    const hasNativeSrc = !!video.src;
                    const selectedUrl = this.getSelectedUrl(videoData);
                    
                    video.muted = true;
                    video.loop = true;
                    video.setAttribute('playsinline', '');
                    video.setAttribute('webkit-playsinline', '');
                    video.setAttribute('loop', 'true');
                    video.setAttribute('muted', 'true');
                    
                    if(video.hls || hasNativeSrc)
                    {
                        const playVideo = async () =>
                        {
                            video.muted = true;
                            video.loop = true;
                            
                            if(this.isIOS)
                            {
                                await this.playVideoIOS(video);
                            }
                            else
                            {
                                try
                                {
                                    await video.play();
                                }
                                catch(e)
                                {
                                }
                            }
                        };
                        
                        playVideo();
                    }
                    else
                    {
                        if(this.isVimeoHlsUrl(selectedUrl))
                        {
                            videoPromises.push(this.setupVimeoVideo(video, videoData, index, null));
                        }
                    }
                }
            });
            await Promise.all(videoPromises);
        },


        async reloadVideosForDevice()
        {
            this.cleanupScrollEffect();
            
            this.$el.querySelectorAll('video').forEach(video =>
            {
                video.pause();
                video.currentTime = 0;
                if(video.hls)
                {
                    video.hls.destroy();
                    video.hls = null;
                }
                video.load();
            });
            
            await this.$nextTick();
            await this.initializeVimeoVideos();
            
            if(!this.isMobile && window.innerWidth > 1024)
            {
                await this.$nextTick();
                this.initScrollEffect();
            }
        },

        cleanupScrollEffect()
        {
            if(this.scrollListener)
            {
                window.removeEventListener('scroll', this.scrollListener);
                this.scrollListener = null;
            }
            
            const groups = this.$el.querySelectorAll('.director-group');
            groups.forEach(group =>
            {
                const gallery = group.querySelector('.director-gallery');
                const spacer = group.querySelector('.spacer');
                
                if(gallery)
                {
                    gallery.style.transform = '';
                    gallery.style.willChange = '';
                }
                
                if(spacer)
                {
                    spacer.style.height = '';
                }
            });
        },

        initMobileAutoplay()
        {
            setTimeout(() => this.attemptMobileAutoplay(), 500);
        },

        async attemptMobileAutoplay()
        {
            if(!this.isMobile) return;
            
            const videoPromises = [];
            this.$el.querySelectorAll('video').forEach((video, index) =>
            {
                const container = video.closest('.director-hero, .video-small, .video-large');
                const videoData = this.getVideoDataFromContainer(container);
                if(videoData)
                {
                    const selectedUrl = this.getSelectedUrl(videoData);
                    video.muted = true;
                    video.loop = true;
                    video.setAttribute('playsinline', '');
                    video.setAttribute('webkit-playsinline', '');
                    video.setAttribute('loop', 'true');
                    video.setAttribute('muted', 'true');
                    
                    if(this.isVimeoHlsUrl(selectedUrl))
                    {
                        videoPromises.push(this.setupVimeoVideo(video, videoData, index, null));
                    }
                    else
                    {
                        const playVideo = async () =>
                        {
                            video.muted = true;
                            video.loop = true;
                            
                            if(this.isIOS)
                            {
                                await this.playVideoIOS(video);
                            }
                            else
                            {
                                try
                                {
                                    await video.play();
                                }
                                catch(e)
                                {
                                }
                            }
                        };
                        
                        if(video.readyState >= 1)
                        {
                            playVideo();
                        }
                        else if(this.isIOS || this.isSafari)
                        {
                            video.addEventListener('canplay', playVideo, { once: true });
                        }
                        else
                        {
                            video.addEventListener('loadedmetadata', playVideo, { once: true });
                        }
                    }
                }
            });
            await Promise.all(videoPromises);
        },

        getVideoDataFromContainer(container)
        {
            if(!container || !this.groupedVideos || !this.groupedVideos.length) return null;
            for(let group of this.groupedVideos)
            {
                if(group.hero && this.matchesVimeoVideoData(container, group.hero))
                {
                    return group.hero;
                }
                for(let video of [...group.small, ...group.big])
                {
                    if(this.matchesVimeoVideoData(container, video))
                    {
                        return video;
                    }
                }
            }
            return null;
        },

        matchesVimeoVideoData(container, videoData)
        {
            const video = container.querySelector('video');
            if(!video) return false;
            const selected = this.getSelectedUrl(videoData);
            return video.src === selected || video.getAttribute('src') === selected;
        },

        /* -------------------- INSTANT HOVER PLAY -------------------- */
        async playVideo(event)
        {
            if(this.isMobile) return;
            const videoContainer = event.currentTarget;
            const video = videoContainer.querySelector('video');
            if(!video) return;
            
            const isHeroVideo = videoContainer.classList.contains('director-hero');
            
            if(video.ended || (video.duration && video.currentTime >= video.duration - 0.5))
            {
                video.currentTime = 0;
            }
            
            video.muted = true;
            video.loop = true;
            video.setAttribute('playsinline', '');
            video.setAttribute('webkit-playsinline', '');
            
            if(this.activeVideo && this.activeVideo !== video)
            {
                this.activeVideo.pause();
            }
            
            if(!isHeroVideo && this.heroVideoPlaying)
            {
                const heroVideo = this.$el.querySelector('.director-hero video');
                if(heroVideo)
                {
                    heroVideo.pause();
                    this.heroVideoPlaying = false;
                }
            }
            
            this.activeVideo = video;
            
            if(video.readyState >= 2)
            {
                video.play().catch(() => {});
                if(isHeroVideo)
                {
                    this.heroVideoPlaying = true;
                }
            }
            else
            {
                const playWhenReady = () =>
                {
                    video.play().catch(() => {});
                    if(isHeroVideo)
                    {
                        this.heroVideoPlaying = true;
                    }
                };
                
                if(video.readyState >= 1)
                {
                    requestAnimationFrame(playWhenReady);
                }
                else if(this.isIOS || this.isSafari)
                {
                    video.addEventListener('canplay', playWhenReady, { once: true });
                }
                else
                {
                    video.addEventListener('loadeddata', playWhenReady, { once: true });
                }
            }
        },

        getVideoDataFromElement(container)
        {
            if(!this.groupedVideos || !this.groupedVideos.length) return null;
            // Buscar el video data en la estructura de grupos
            for(let group of this.groupedVideos)
            {
                if(group.hero && this.matchesVimeoVideoData(container, group.hero))
                {
                    return group.hero;
                }
                for(let video of [...group.small, ...group.big])
                {
                    if(this.matchesVimeoVideoData(container, video))
                    {
                        return video;
                    }
                }
            }
            return null;
        },

        pauseVideo(event)
        {
            if(this.isMobile) return;
            const videoContainer = event.currentTarget;
            const video = videoContainer.querySelector('video');
            if(!video) return;
            
            const isHeroVideo = videoContainer.classList.contains('director-hero');
            
            video.pause();
            
            if(this.activeVideo === video)
            {
                this.activeVideo = null;
            }
            
            if(isHeroVideo)
            {
                this.heroVideoPlaying = false;
            }
            
            if(!this.activeVideo && !this.heroVideoPlaying && !isHeroVideo)
            {
                const heroVideo = this.$el.querySelector('.director-hero video');
                if(heroVideo)
                {
                    heroVideo.muted = true;
                    heroVideo.loop = true;
                    heroVideo.setAttribute('playsinline', '');
                    heroVideo.setAttribute('webkit-playsinline', '');
                    heroVideo.play().catch(() => {});
                    this.heroVideoPlaying = true;
                }
            }
        },

        pauseActiveVideo()
        {
            if(this.isMobile) return;
            
            if(this.activeVideo)
            {
                this.activeVideo.pause();
                this.activeVideo = null;
            }
            
            // Reanudar video hero si no hay otros videos activos
            if(!this.heroVideoPlaying)
            {
                const heroVideo = this.$el.querySelector('.director-hero video');
                if(heroVideo)
                {
                    if(heroVideo.paused)
                    {
                        heroVideo.play().catch(() => {});
                        this.heroVideoPlaying = true;
                    }
                }
            }
        },
        /* -------------------- MODAL VIDEO OPTIMIZED -------------------- */
        async openVideoModal(video)
        {
            if(!this.isMobile)
            {
                this.pauseActiveVideo();
            }
            
            if(this.heroVideoPlaying)
            {
                const heroVideo = this.$el.querySelector('.director-hero video');
                if(heroVideo)
                {
                    heroVideo.pause();
                    heroVideo.currentTime = 0;
                    this.heroVideoPlaying = false;
                }
            }
            
            this.modalVideo = video;
            this.modalVideoLoading = true;
            document.body.style.overflow = 'hidden';
            
            this.$nextTick(async () =>
            {
                const modalPlayer = this.$refs.modalVideoPlayer;
                if(modalPlayer && this.modalVideo)
                {
                    if(modalPlayer.hls)
                    {
                        modalPlayer.hls.destroy();
                        modalPlayer.hls = null;
                    }

                    modalPlayer.muted = false;
                    modalPlayer.controls = true;

                    const videoUrl = await this.getVimeoVideoUrl(video.vimeoUrl);
                    if(!videoUrl)
                    {
                        this.modalVideoLoading = false;
                        return;
                    }

                    let preloaderHidden = false;
                    const hidePreloader = () =>
                    {
                        if(!preloaderHidden && this.modalVideo)
                        {
                            preloaderHidden = true;
                            this.modalVideoLoading = false;
                        }
                    };

                    if(this.isVimeoHlsUrl(videoUrl))
                    {
                        if(modalPlayer.canPlayType('application/vnd.apple.mpegurl'))
                        {
                            modalPlayer.src = videoUrl;
                            modalPlayer.addEventListener('canplaythrough', hidePreloader, { once: true });
                            modalPlayer.addEventListener('playing', hidePreloader, { once: true });
                        }
                        else if(Hls.isSupported())
                        {
                            modalPlayer.hls = new Hls();
                            modalPlayer.hls.loadSource(videoUrl);
                            modalPlayer.hls.attachMedia(modalPlayer);
                            
                            modalPlayer.addEventListener('canplaythrough', hidePreloader, { once: true });
                            modalPlayer.addEventListener('playing', hidePreloader, { once: true });
                        }
                    }
                    else
                    {
                        modalPlayer.src = videoUrl;
                        modalPlayer.addEventListener('canplaythrough', hidePreloader, { once: true });
                        modalPlayer.addEventListener('playing', hidePreloader, { once: true });
                    }
                    
                    const playWhenReady = () =>
                    {
                        if(!this.modalVideo) return;
                        modalPlayer.currentTime = 0;
                        modalPlayer.play().catch(() => {});
                    };

                    if(modalPlayer.hls)
                    {
                        modalPlayer.hls.on(Hls.Events.MANIFEST_PARSED, playWhenReady);
                    }
                    else
                    {
                        modalPlayer.addEventListener('loadedmetadata', playWhenReady, { once: true });
                    }
                    
                    setTimeout(() =>
                    {
                        if(this.modalVideoLoading)
                        {
                            this.modalVideoLoading = false;
                        }
                    }, 10000);
                }
            });
        },

        closeVideoModal()
        {
            const modalPlayer = this.$refs.modalVideoPlayer;
            if(modalPlayer)
            {
                modalPlayer.pause();
                modalPlayer.currentTime = 0;
                modalPlayer.muted = true;
            
                if(modalPlayer.hls)
                {
                    modalPlayer.hls.destroy();
                    modalPlayer.hls = null;
                }
                
                modalPlayer.src = '';
                modalPlayer.load();
            }
            
            if(this.isMobile)
            {
                this.resumeMobileVideos();
            }
            else
            {
                this.pauseAllVideos();
            }
            
            if(!this.activeVideo && !this.heroVideoPlaying)
            {
                const heroVideo = this.$el.querySelector('.director-hero video');
                if(heroVideo)
                {
                    if(heroVideo.currentTime === 0 || heroVideo.paused)
                    {
                        heroVideo.play().catch(() => {});
                        this.heroVideoPlaying = true;
                    }
                }
            }
            
            this.modalVideo = null;
            this.modalVideoLoading = false;
            document.body.style.overflow = '';
        },
        /* -------------------- LANGUAGE -------------------- */
        initializeLanguage()
        {
            const urlParams = new URLSearchParams(window.location.search);
            const langParam = urlParams.get('lang');
            this.directorPermalink = urlParams.get('director');
            this.currentLang = langParam || localStorage.getItem('selectedLanguage') || 'es';
            this.setupCustomLanguageHandler();
            if(window.languageManager && window.languageManager.getLanguage() !== this.currentLang)
            {
                window.languageManager.changeLanguage(this.currentLang);
            }
        },

        setupCustomLanguageHandler()
        {
            const checkLanguageManager = () =>
            {
                if(!window.languageManager)
                {
                    return setTimeout(checkLanguageManager, 100);
                }
                const originalHandler = window.languageManager.handleLanguageChange.bind(window.languageManager);
                window.languageManager.handleLanguageChange = async (event) =>
                {
                    event.preventDefault();
                    const newLang = event.currentTarget.dataset.lang;
                    if(!['es', 'en'].includes(newLang) || newLang === window.languageManager.currentLanguage) return;
                    
                    this.currentLang = newLang;
                    localStorage.setItem('selectedLanguage', newLang);
                    window.languageManager.currentLanguage = newLang;
                    window.languageManager.updateMenuTexts();
                    
                    // Recargar datos del director y sus secciones
                    await this.handleLanguageChange();
                };
            };
            checkLanguageManager();
        },

        async handleLanguageChange()
        {
            this.pauseActiveVideo();
            this.videoReady = false;
            this.heroInitialized = false;
            
            // Recargar datos del director y sus secciones
            this.loading = true;
            try
            {
                await this.loadDirectorData();
                if(this.currentDirector && this.currentDirector.videos.length > 0)
                {
                    await this.$nextTick();
                    // Cargar solo el primer video del hero primero para el preloader
                    await this.initializeHeroVideoOnly();
                    await this.observeVideos();
                    setTimeout(() =>
                    {
                        this.ensureCorrectVideoSources();
                    }, 1000);
                }
            }
            finally
            {
                this.loading = false;
            }
        },
        /* -------------------- LOAD DATA -------------------- */
        async loadDirectorData()
        {
            this.error = null;
            const directorPermalink = new URLSearchParams(window.location.search).get('director');
            if(!directorPermalink)
            {
                this.error = 'No se especificó director';
                return;
            }
            this.directorPermalink = directorPermalink;
            const res = await axios.get(`${global_apiserver}/public/website/proyectos/cicatriz/`, { params: { lang: this.currentLang } });
            if(res.data.response === 'success')
            {
                const director = res.data.data.find(d => (d.PERMALINK || this.generateSlug(d.TITULO)) === directorPermalink);
                if(!director)
                {
                    this.error = 'Director no encontrado';
                    return;
                }
                this.directorId = director.ID;
                this.currentDirector = {
                    name: director.TITULO,
                    videos: []
                };
                await this.loadDirectorVideos();
            }
            else
            {
                this.error = 'Error al cargar directores';
            }
        },

        async loadDirectorVideos()
        {
            if(!this.directorId) return;
            try
            {
                const res = await axios.get(`${global_apiserver}/public/website/secciones/`, { params: { proyecto_id: this.directorId, lang: this.currentLang } });
                if(res.data?.response === 'success' && res.data.data)
                {
                    this.bloques = res.data.data;
                    const videos = [];
                    this.bloques.forEach(bloque =>
                    {
                        bloque.forEach(seccion =>
                        {
                            if(seccion.TIPO === 'video' && seccion.ENLACE)
                            {
                                videos.push(
                                {
                                    vimeoUrl: seccion.ENLACE,
                                    previewUrl: seccion.PREVIEW,
                                    mobileUrl: seccion.VIDEO_MOBILE,
                                    name: this.currentDirector.name,
                                    film: this.cleanFilmTitle(seccion.TITULO),
                                    id: seccion.ID
                                });
                            }
                        });
                    });
                    this.currentDirector.videos = videos;
                    this.allVideos = videos;
                }
                else
                {
                    this.currentDirector.videos = [];
                }
            }
            catch
            {
                this.currentDirector.videos = [];
            }
        },

        async initializeVimeoVideos()
        {
            const videoPromises = [];
            this.$el.querySelectorAll('video').forEach((video, index) =>
            {
                const container = video.closest('.director-hero, .video-small, .video-large');
                const videoData = this.getVideoDataFromContainer(container);
                if(videoData)
                {
                    const isHeroVideo = video.closest('.director-hero') && index === 0;
                    
                    if(isHeroVideo && this.heroInitialized)
                    {
                        return;
                    }
                    
                    video.muted = true;
                    video.loop = true;
                    video.setAttribute('playsinline', '');
                    video.setAttribute('webkit-playsinline', '');
                    video.setAttribute('loop', 'true');
                    video.setAttribute('muted', 'true');
                    
                    const selectedUrl = this.getSelectedUrl(videoData);
                    const shouldAutoplay = this.isMobile || isHeroVideo;
                    
                    if(this.isVimeoHlsUrl(selectedUrl))
                    {
                        videoPromises.push(this.setupVimeoVideo(video, videoData, index, null));
                    }
                    else if(shouldAutoplay)
                    {
                        const playVideo = async () =>
                        {
                            video.muted = true;
                            video.loop = true;
                            
                            if(this.isIOS)
                            {
                                await this.playVideoIOS(video);
                            }
                            else
                            {
                                try
                                {
                                    await video.play();
                                }
                                catch(e)
                                {
                                }
                            }
                            
                            if(isHeroVideo)
                            {
                                this.heroVideoPlaying = true;
                                this.activeVideo = video;
                            }
                        };
                        
                        if(video.readyState >= 1)
                        {
                            playVideo();
                        }
                        else if(this.isIOS || this.isSafari)
                        {
                            video.addEventListener('canplay', playVideo, { once: true });
                        }
                        else
                        {
                            video.addEventListener('loadedmetadata', playVideo, { once: true });
                        }
                    }
                }
            });
            await Promise.all(videoPromises);
        },

        async setupVimeoVideo(video, videoData, index, onReady = null)
        {
            const selectedUrl = this.getSelectedUrl(videoData);
            if(!selectedUrl) return;

            video.muted = true;
            video.loop = true;
            video.playsInline = true;
            video.setAttribute('playsinline', '');
            video.setAttribute('webkit-playsinline', '');
            video.setAttribute('loop', 'true');
            video.setAttribute('muted', 'true');
            video.preload = 'auto';

            if(video.hls)
            {
                video.hls.destroy();
                video.hls = null;
            }

            if(this.isVimeoHlsUrl(selectedUrl))
            {
                if(typeof Hls === 'undefined')
                {
                    return;
                }

                if(video.canPlayType('application/vnd.apple.mpegurl') || this.isIOS || this.isSafari)
                {
                    video.src = selectedUrl;
                    video.load();
                }
                else if(Hls.isSupported())
                {
                    video.hls = new Hls({
                        enableWorker: true,
                        lowLatencyMode: true,
                        backBufferLength: 90
                    });
                    video.hls.loadSource(selectedUrl);
                    video.hls.attachMedia(video);
                    
                    video.hls.on(Hls.Events.ERROR, (event, data) =>
                    {
                        if(data.fatal)
                        {
                            switch(data.type)
                            {
                                case Hls.ErrorTypes.NETWORK_ERROR:
                                    video.hls.startLoad();
                                    break;
                                case Hls.ErrorTypes.MEDIA_ERROR:
                                    video.hls.recoverMediaError();
                                    break;
                                default:
                                    break;
                            }
                        }
                    });
                }
                else
                {
                    return;
                }
            }
            else
            {
                return;
            }

            const isHeroVideo = video.closest('.director-hero');
            const shouldAutoplay = this.isMobile || (isHeroVideo && index === 0);
            
            if(shouldAutoplay)
            {
                const playVideo = async () =>
                {
                    video.muted = true;
                    video.loop = true;
                    
                    if(this.isIOS)
                    {
                        await this.playVideoIOS(video);
                    }
                    else
                    {
                        try
                        {
                            await video.play();
                        }
                        catch(e)
                        {
                        }
                    }
                    
                    if(isHeroVideo && index === 0)
                    {
                        this.heroVideoPlaying = true;
                        this.activeVideo = video;
                        this.videoReady = true;
                        if(onReady) onReady();
                    }
                };

                if(video.hls)
                {
                    video.hls.on(Hls.Events.MANIFEST_PARSED, playVideo);
                }
                else if(this.isIOS || this.isSafari)
                {
                    video.addEventListener('canplay', playVideo, { once: true });
                    video.addEventListener('loadeddata', playVideo, { once: true });
                }
                else
                {
                    video.addEventListener('loadedmetadata', playVideo, { once: true });
                }
            }
        },

        async playVideoIOS(video)
        {
            const maxAttempts = 5;
            let attempts = 0;
            
            const tryPlay = async () =>
            {
                try
                {
                    video.muted = true;
                    video.playsInline = true;
                    await video.play();
                    return true;
                }
                catch(error)
                {
                    attempts++;
                    if(attempts < maxAttempts)
                    {
                        await new Promise(resolve => setTimeout(resolve, 200 * attempts));
                        return tryPlay();
                    }
                    return false;
                }
            };
            
            return tryPlay();
        },

        /* -------------------- VIMEO URL HELPERS -------------------- */
        isVimeoHlsUrl(url)
        {
            return url && url.includes('.m3u8');
        },

        isVimeoProgressiveUrl(url)
        {
            return url && url.includes('progressive_redirect');
        },

        async getVimeoVideoUrl(originalUrl)
        {
            if(!originalUrl) return null;

            if(this.isVimeoHlsUrl(originalUrl))
            {
                return originalUrl;
            }

            if(this.isVimeoProgressiveUrl(originalUrl))
            {
                return originalUrl;
            }

            return originalUrl;
        },

        /* -------------------- HELPERS -------------------- */
        getSelectedUrl(video)
        {
            if(!video) return null;
            if(this.isMobile)
            {
                return video.mobileUrl || video.vimeoUrl;
            }
            return video.previewUrl || video.vimeoUrl;
        },

        getSourceType(url)
        {
            return this.isVimeoHlsUrl(url) ? 'application/vnd.apple.mpegurl' : 'video/mp4';
        },

        ensureCorrectVideoSources()
        {
            this.$el.querySelectorAll('video').forEach(video =>
            {
                const container = video.closest('.director-hero, .video-small, .video-large');
                const videoData = this.getVideoDataFromContainer(container);
                
                if(videoData)
                {
                    const selectedUrl = this.getSelectedUrl(videoData);
                    if(video.src !== selectedUrl)
                    {
                        video.src = selectedUrl;
                        video.load();
                    }
                }
            });
        },

        cleanFilmTitle(titulo)
        {
            if(!titulo) return 'Sin título';
            return titulo.replace(/\.\w+$/, '').replace(/_/g, ' ').replace(/\s+/g, ' ').trim();
        },


        generateSlug(text)
        {
            return text.toLowerCase().replace(/[^\w ]+/g, '').replace(/ +/g, '-');
        },

        /* -------------------- SCROLL EFFECT -------------------- */
        initScrollEffect()
        {
            this.adjustGroupHeights();

            const vh = () => window.innerHeight;
            const heroSpacer = document.querySelector('.director-group:first-child .spacer');
            const heroes = document.querySelectorAll('.director-hero');
            const firstHero = heroes[0] || null;
            const galleries = Array.from(document.querySelectorAll('.director-gallery'));

            let ticking = false;

            // Devuelve la altura actual del spacer (clamp entre 0 y 100vh) en función del scroll
            const computeSpacerHeight = (scrollTop) => Math.max(0, Math.min(vh(), vh() - scrollTop));

        const updateEffect = () =>
        {
            const scrollTop = window.pageYOffset || 0;

            // 1) Encoge el spacer del HERO dinámicamente
            const spacerH = computeSpacerHeight(scrollTop);
            if(heroSpacer)
        {
            // Evita layout-thrashing innecesario
            const current = parseFloat(heroSpacer.style.height) || 0;
            if(Math.abs(current - spacerH) > 0.5) heroSpacer.style.height = `${spacerH}px`;
        }

        // 2) Visibilidad del HERO usando el alto dinámico del spacer
        if(firstHero)
        {
            const heroVisible = spacerH > 0;
            firstHero.style.zIndex = heroVisible ? '10' : '1';
            firstHero.style.opacity = heroVisible ? '1' : '0';
            firstHero.style.pointerEvents = heroVisible ? 'auto' : 'none';
        }

        // 3) Efecto elevador original, pero compensando el spacer dinámico
        //    Antes: groupStart = index * vh
        //    Ahora: groupStartDinámico = index * vh - (vh - spacerH)
        //    (cuando spacerH baja, los siguientes grupos “empiezan” antes, sin huecos)
        const H = vh();
        const delta = (H - spacerH);

        galleries.forEach((gallery, index) =>
        {
            const isLast = index === galleries.length - 1;
            if(isLast)
            {
                gallery.style.transform = 'translateY(0px)';
                return;
            }

            const groupStart = (index * H) - delta;
            const scrollProgress = Math.max(0, scrollTop - groupStart);
            const translateY = Math.max(0, H - scrollProgress);

            // Primer grupo: sale desde H y sube hasta 0 (igual que siempre)
            // Resto: suben desde H relativo al nuevo origen compensado
            gallery.style.transform = `translateY(${translateY}px)`;
        });

        ticking = false;
    };

    const requestTick = () =>
    {
        if(!ticking)
        {
            requestAnimationFrame(updateEffect);
            ticking = true;
        }
    };

    // Listeners
    window.addEventListener('scroll', requestTick, { passive: true });

    const onResize = () =>
    {
        // Reestablece el estado inicial coherente tras un resize
        this.adjustGroupHeights();
        updateEffect();
    };
    window.addEventListener('resize', onResize);

    // Primer render
    updateEffect();

    // Guarda listener para limpieza
    this.scrollListener = requestTick;

    // Recalcula pronto cuando cargan metadata de los primeros 4 videos (HERO + 3)
    const firstNVideos = Array.from(
        document.querySelectorAll('.director-hero video, .video-small video, .video-large video')
    ).slice(0, 4);
    const reflowSoon = () => setTimeout(updateEffect, 0);
    firstNVideos.forEach(v =>
    {
        if(!v) return;
        (v.readyState >= 1) ? reflowSoon()
                            : v.addEventListener('loadedmetadata', reflowSoon, { once: true });
    });
        },

        adjustGroupHeights()
        {
        const groups = document.querySelectorAll('.director-group');
        if(!groups.length) return;

        const vh = window.innerHeight;

        groups.forEach((group, index) =>
        {
            const gallery = group.querySelector('.director-gallery');
            const spacer  = group.querySelector('.spacer');
            const hasHero = !!group.querySelector('.director-hero');
            const isFirst = index === 0 && hasHero;

            // Nada de min-heights artificiales
            group.style.minHeight = 'auto';

            // Spacer solo en el primer grupo; arranca en 100vh
            if(spacer)
        {
            if(isFirst)
            {
                spacer.style.display = 'block';
                spacer.style.height  = `${vh}px`;
            }
            else
            {
                spacer.style.height  = '0px';
                spacer.style.display = 'none';
            }
        }

        // Estado inicial: la galería del primer grupo empieza debajo del HERO
        if(gallery)
        {
            gallery.style.transform  = isFirst ? `translateY(${vh}px)` : 'translateY(0px)';
            gallery.style.willChange = 'transform';
        }
    });
        }

    },

    computed:
    {
        groupedVideos()
        {
            const vids = this.currentDirector?.videos || [];
            if(!vids.length) return [];
            // En móvil: 1 video pequeño por fila
            if(this.isMobile)
            {
                const groups = [];
                let idx = 0;
                const firstGroup = {
                    hero: null,
                    small: [],
                    big: []
                };
                if(idx < vids.length) firstGroup.hero = vids[idx++];
                // Solo 1 video pequeño en móvil
                if(idx < vids.length)
                {
                    firstGroup.small.push(vids[idx++]);
                }
                if(idx < vids.length) firstGroup.big.push(vids[idx++]);
                if(firstGroup.hero || firstGroup.small.length || firstGroup.big.length) groups.push(firstGroup);
                while(idx < vids.length)
                {
                    const g = {
                        hero: null,
                        small: [],
                        big: []
                    };
                    // Solo 1 video pequeño en móvil
                    if(idx < vids.length) g.small.push(vids[idx++]);
                    if(idx < vids.length) g.big.push(vids[idx++]);
                    if(g.small.length || g.big.length) groups.push(g);
                }
                return groups;
            }
            // En desktop: 2 videos pequeños por fila (original)
            const groups = [];
            let idx = 0;
            const firstGroup = {
                hero: null,
                small: [],
                big: []
            };
            if(idx < vids.length) firstGroup.hero = vids[idx++];
            // 2 videos pequeños en desktop
            for(let k = 0; k < 2 && idx < vids.length; k++)
            {
                firstGroup.small.push(vids[idx++]);
            }
            if(idx < vids.length) firstGroup.big.push(vids[idx++]);
            if(firstGroup.small.length === 1 && idx >= vids.length)
            {
                firstGroup.big.push(firstGroup.small.pop());
            }
            if(firstGroup.hero || firstGroup.small.length || firstGroup.big.length) groups.push(firstGroup);
            while(idx < vids.length)
            {
                const g = {
                    hero: null,
                    small: [],
                    big: []
                };
                // 2 videos pequeños en desktop
                for(let k = 0; k < 2 && idx < vids.length; k++) g.small.push(vids[idx++]);
                if(g.small.length === 1 && idx >= vids.length) g.big.push(g.small.pop());
                else if(idx < vids.length) g.big.push(vids[idx++]);
                if(g.small.length || g.big.length) groups.push(g);
            }
            return groups;
        },
        // Hacer isMobile disponible en el template
        isMobileComputed()
        {
            return this.isMobile;
        }
    },
    /* -------------------- LIMPIEZA OPTIMIZADA -------------------- */
    beforeDestroy()
    {
        this.pauseActiveVideo();
        this.cleanupScrollEffect();
        window.removeEventListener('resize', this.handleResize);
        window.removeEventListener('orientationchange', this.handleOrientation);
        if(this.resizeTimeout)
        {
            clearTimeout(this.resizeTimeout);
        }
        if(this.orientationTimeout)
        {
            clearTimeout(this.orientationTimeout);
        }
        this.$el.querySelectorAll('video').forEach(video =>
        {
            video.pause();
            video.currentTime = 0;
            
            if(video.hls)
            {
                video.hls.destroy();
                video.hls = null;
            }
            
            video.src = '';
            video.load();
        });
        this.bloques = [];
        if(this.currentDirector)
        {
            this.currentDirector.videos = [];
        }
        this.modalVideo = null;
        this.activeVideo = null;
        this.heroVideoPlaying = false;
        this.videoReady = false;
        this.heroInitialized = false;
        document.body.style.overflow = '';
    }
});
