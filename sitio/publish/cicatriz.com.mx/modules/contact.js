axios.defaults.headers.common['token'] = global_token;

new Vue(
{
    el: '#contact',
    data()
    {
        return {
            vimeoVideoUrl: null,
            hls: null,
            videoReady: false,
            isMobile: false,
            isIOS: false,
            isSafari: false,
            secciones: [],
            backgroundImage: null,
            backgroundVideo: null,
            contactItems: []
        };
    },

    async mounted()
    {
        this.detectMobile();
        await this.loadSecciones();
        
        const contactVideo = document.getElementById('contact-video');
        if(contactVideo)
        {
            await this.loadVimeoVideo(contactVideo);
        }
    },

    watch:
    {
        '$parent.$parent.languageManager.currentLanguage': function(newLang, oldLang)
        {
            if(newLang !== oldLang)
            {
                this.loadSecciones();
            }
        }
    },

    created()
    {
        if(window.languageManager)
        {
            const originalUpdateTexts = window.languageManager.updateTexts;
            window.languageManager.updateTexts = () => {
                originalUpdateTexts.call(window.languageManager);
                this.loadSecciones();
            };
        }
    },

    methods:
    {
        async loadSecciones()
        {
            const urlParams = new URLSearchParams(window.location.search);
            const langFromUrl = urlParams.get('lang');
            const savedLang = localStorage.getItem('selectedLanguage');
            const currentLang = this.isMobile ? 'en' : (langFromUrl || savedLang || 'es');
            
            const idioma = currentLang === 'en' ? 'ENG' : 'ESP';
            const pagina = currentLang === 'en' ? 'Contact' : 'Contacto';
            
            const response = await axios.get(`${global_apiserver}/public/website/secciones_pagina/?pagina=${pagina}&idioma=${idioma}`);
            
            if(response.data.response === 'success' && response.data.data && response.data.data.length > 0)
            {
                this.secciones = response.data.data;
                this.processSecciones();
            }
            else
            {
                this.secciones = [];
                this.contactItems = [];
                this.backgroundImage = null;
                this.backgroundVideo = null;
                this.clearBackground();
            }
        },

        processSecciones()
        {
            let allTextSections = [];
            let allImageSections = [];
            let allUrlSections = [];

            this.secciones.forEach(agrupacion => {
                const secciones = agrupacion.SECCIONES;
                
                const textSections = secciones.filter(s => s.TIPO === 'texto');
                const hasText = textSections.length > 0;
                
                if(hasText)
                {
                    allTextSections = allTextSections.concat(textSections);
                }
                else
                {
                    const imageSections = secciones.filter(s => s.TIPO === 'imagen');
                    const urlSections = secciones.filter(s => s.TIPO === 'link');
                    
                    allImageSections = allImageSections.concat(imageSections);
                    allUrlSections = allUrlSections.concat(urlSections);
                }
            });

            if(allTextSections.length > 0)
            {
                this.contactItems = this.groupTextSections(allTextSections);
            }

            this.setBackground(allImageSections, allUrlSections);
        },

        groupTextSections(textSections)
        {
            const grouped = {};
            
            textSections.forEach(section => {
                const agrupacion = section.AGRUPACION || 0;
                if(!grouped[agrupacion])
                {
                    grouped[agrupacion] = {
                        cargo: null,
                        correo: null,
                        nombre: null,
                        extra: []
                    };
                }

                const key = section.KEY.toLowerCase();
                
                const sectionData = {
                    valor: section.VALOR,
                    styles: {
                        color: section.COLOR || '#ffffff',
                        fontSize: section.TAMANO ? `${section.TAMANO}px` : '16px'
                    }
                };
                
                if(key.includes('cargo') || key.includes('role') || key.includes('position') || key.includes('puesto'))
                {
                    grouped[agrupacion].cargo = sectionData;
                }
                else if(key.includes('correo') || key.includes('email') || key.includes('mail'))
                {
                    grouped[agrupacion].correo = sectionData;
                }
                else if(key.includes('nombre') || key.includes('name') || key.includes('persona'))
                {
                    grouped[agrupacion].nombre = sectionData;
                }
                else
                {
                    grouped[agrupacion].extra.push(sectionData);
                }
            });

            const result = Object.values(grouped).filter(item => item.cargo || item.correo || item.nombre);
            return result;
        },

        setBackground(imageSections, urlSections)
        {
            const allBackgrounds = [...imageSections, ...urlSections].sort((a, b) => a.AGRUPACION - b.AGRUPACION);
            
            if(allBackgrounds.length > 0)
            {
                const firstBackground = allBackgrounds[0];
                
                if(firstBackground.TIPO === 'imagen')
                {
                    this.backgroundImage = firstBackground.VALOR;
                    this.backgroundVideo = null;
                    this.applyBackgroundImage();
                }
                else if(firstBackground.TIPO === 'link')
                {
                    this.backgroundVideo = firstBackground.VALOR;
                    this.backgroundImage = null;
                    this.applyBackgroundVideo();
                }
            }
            else
            {
                this.backgroundImage = null;
                this.backgroundVideo = null;
                this.clearBackground();
            }
        },

        applyBackgroundImage()
        {
            if(this.backgroundImage)
            {
                const imageBackground = document.getElementById('contact-image-background');
                const video = document.getElementById('contact-video');
                const videoBackground = document.querySelector('.contact-video-background');
                
                if(imageBackground)
                {
                    const imageUrl = global_reposerver + '/public/' + this.backgroundImage;
                    imageBackground.style.backgroundImage = `url(${imageUrl})`;
                    imageBackground.classList.add('active');
                }
                
                if(video)
                {
                    video.style.display = 'none';
                }
                
                if(videoBackground)
                {
                    videoBackground.classList.add('video-ready');
                }
            }
        },

        applyBackgroundVideo()
        {
            if(this.backgroundVideo)
            {
                const imageBackground = document.getElementById('contact-image-background');
                const video = document.getElementById('contact-video');
                const videoBackground = document.querySelector('.contact-video-background');
                
                if(imageBackground)
                {
                    imageBackground.classList.remove('active');
                }
                
                if(video)
                {
                    video.style.display = 'block';
                }
                
                if(videoBackground)
                {
                    videoBackground.classList.add('video-ready');
                }
                
                this.loadVimeoVideo(video);
            }
        },

        clearBackground()
        {
            const imageBackground = document.getElementById('contact-image-background');
            const videoBackground = document.querySelector('.contact-video-background');
            const video = document.getElementById('contact-video');
            
            if(imageBackground)
            {
                imageBackground.classList.remove('active');
                imageBackground.style.backgroundImage = 'none';
            }
            
            if(videoBackground)
            {
                videoBackground.classList.remove('video-ready');
            }
            
            if(video)
            {
                video.style.display = 'none';
            }
        },


        detectMobile()
        {
            this.isMobile = window.innerWidth <= 768 || 'ontouchstart' in window;
            this.isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
            this.isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
        },

        async loadVimeoVideo(videoElement)
        {
            try
            {
                const vimeoUrl = this.backgroundVideo;
                
                if(!vimeoUrl || vimeoUrl === null || vimeoUrl === '')
                {
                    this.videoReady = true;
                    return Promise.resolve();
                }
                
                return new Promise((resolve, reject) => {
                    let firstFrameLoaded = false;

                    const handleVideoReady = () => {
                        if(!firstFrameLoaded)
                        {
                            firstFrameLoaded = true;
                            this.videoReady = true;
                            const videoBackground = document.querySelector('.contact-video-background');
                            if(videoBackground)
                            {
                                videoBackground.classList.add('video-ready');
                            }
                            this.forcePlayVideo(videoElement);
                            resolve();
                        }
                    };

                    const handleVideoError = () => {
                        this.fallbackToLocalVideo(videoElement);
                        reject();
                    };

                    videoElement.muted = true;
                    videoElement.loop = true;
                    videoElement.playsInline = true;
                    videoElement.autoplay = true;
                    videoElement.preload = 'metadata';
                    videoElement.setAttribute('webkit-playsinline', '');
                    videoElement.setAttribute('playsinline', '');
                    videoElement.setAttribute('x-webkit-airplay', 'deny');
                    videoElement.setAttribute('disablePictureInPicture', 'true');
                    videoElement.controls = false;
                    videoElement.controlsList = 'nodownload nofullscreen noremoteplayback';
                    videoElement.defaultMuted = true;
                    videoElement.volume = 0;

                    if(this.isVimeoHlsUrl(vimeoUrl))
                    {
                        if(videoElement.canPlayType('application/vnd.apple.mpegurl'))
                        {
                            videoElement.src = vimeoUrl;
                            videoElement.addEventListener('loadeddata', handleVideoReady, {once: true});
                            videoElement.addEventListener('error', handleVideoError, {once: true});
                        }
                        else if(typeof Hls !== 'undefined' && Hls.isSupported())
                        {
                            const hlsConfig = {
                                startLevel: 0,
                                capLevelToPlayerSize: true,
                                maxBufferLength: 5,
                                maxMaxBufferLength: 10,
                                maxBufferSize: 10 * 1000 * 1000,
                                maxBufferHole: 0.3,
                                lowLatencyMode: false,
                                backBufferLength: 5,
                                enableWorker: true,
                                progressive: true,
                                autoStartLoad: true,
                                startFragPrefetch: true,
                                testBandwidth: true,
                                abrEwmaDefaultEstimate: 500000,
                                abrBandWidthFactor: 0.8,
                                abrBandWidthUpFactor: 0.5,
                                manifestLoadingTimeOut: 5000,
                                manifestLoadingMaxRetry: 2,
                                levelLoadingTimeOut: 5000,
                                fragLoadingTimeOut: 10000
                            };

                            this.hls = new Hls(hlsConfig);
                            
                            this.hls.on(Hls.Events.MANIFEST_PARSED, (event, data) => {
                                if(this.isMobile && data.levels.length > 0)
                                {
                                    this.hls.currentLevel = 0;
                                    this.hls.loadLevel = 0;
                                }
                            });

                            this.hls.on(Hls.Events.FRAG_LOADED, () => {
                                if(!firstFrameLoaded)
                                {
                                    handleVideoReady();
                                }
                            });

                            this.hls.on(Hls.Events.ERROR, (event, data) => {
                                if(data.fatal)
                                {
                                    switch(data.type)
                                    {
                                        case Hls.ErrorTypes.NETWORK_ERROR:
                                            this.hls.startLoad();
                                            break;
                                        case Hls.ErrorTypes.MEDIA_ERROR:
                                            this.hls.recoverMediaError();
                                            break;
                                        default:
                                            handleVideoError();
                                            break;
                                    }
                                }
                            });

                            this.hls.loadSource(vimeoUrl);
                            this.hls.attachMedia(videoElement);
                        }
                        else
                        {
                            handleVideoError();
                        }
                    }
                    else
                    {
                        videoElement.src = vimeoUrl;
                        videoElement.addEventListener('loadeddata', handleVideoReady, {once: true});
                        videoElement.addEventListener('error', handleVideoError, {once: true});
                    }

                    if(this.isIOS || this.isSafari)
                    {
                        let isPlaying = false;

                        const forcePlay = async () => {
                            try
                            {
                                if(!isPlaying)
                                {
                                    videoElement.muted = true;
                                    videoElement.volume = 0;
                                    videoElement.setAttribute('playsinline', '');
                                    videoElement.setAttribute('webkit-playsinline', '');
                                    
                                    // Remover atributos que pueden interferir
                                    videoElement.removeAttribute('disablePictureInPicture');
                                    videoElement.removeAttribute('x-webkit-airplay');
                                    
                                    const playPromise = videoElement.play();
                                    
                                    if(playPromise !== undefined)
                                    {
                                        playPromise.then(() => {
                                            isPlaying = true;
                                        }).catch(() => {
                                            isPlaying = false;
                                        });
                                    }
                                }
                            }
                            catch(error)
                            {
                                isPlaying = false;
                            }
                        };

                        videoElement.addEventListener('loadedmetadata', forcePlay);
                        videoElement.addEventListener('canplay', forcePlay);
                        videoElement.addEventListener('canplaythrough', forcePlay);

                        const interactionEvents = [
                            'touchstart', 'touchend', 'touchmove', 'touchcancel',
                            'click', 'mousedown', 'mouseup',
                            'scroll', 'wheel',
                            'keydown', 'keyup',
                            'focus', 'blur',
                            'visibilitychange'
                        ];

                        const handleInteraction = () => {
                            forcePlay();
                        };
                        
                        interactionEvents.forEach(event => {
                            if(event === 'visibilitychange')
                            {
                                document.addEventListener(event, handleInteraction, {passive: true});
                            }
                            else
                            {
                                document.addEventListener(event, handleInteraction, {once: true, passive: true});
                                window.addEventListener(event, handleInteraction, {once: true, passive: true});
                            }
                        });

                        const observer = new IntersectionObserver((entries) => {
                            entries.forEach(entry => {
                                if(entry.isIntersecting)
                                {
                                    forcePlay();
                                }
                            });
                        }, {threshold: 0.1});

                        observer.observe(videoElement);

                        const playInterval = setInterval(() => {
                            if(!isPlaying && !videoElement.paused)
                            {
                                isPlaying = true;
                                clearInterval(playInterval);
                            }
                            else if(!isPlaying)
                            {
                                forcePlay();
                            }
                        }, 1000);

                        setTimeout(() => {
                            clearInterval(playInterval);
                        }, 10000);

                        setTimeout(forcePlay, 100);
                        setTimeout(forcePlay, 500);
                        setTimeout(forcePlay, 1000);
                    }
                    else if(this.isMobile)
                    {
                        document.addEventListener('touchstart', () => {
                            this.forcePlayVideo(videoElement);
                        }, {once: true});
                    }
                });
            }
            catch(error)
            {
                this.fallbackToLocalVideo(videoElement);
            }
        },

        fallbackToLocalVideo(videoElement)
        {
            videoElement.innerHTML = 'Video no disponible';
            videoElement.style.display = 'none';
        },

        isVimeoHlsUrl(url)
        {
            return url && url.includes('.m3u8');
        },

        async forcePlayVideo(videoElement)
        {
            try
            {
                if(videoElement.paused)
                {
                    await videoElement.play();
                }
            }
            catch(error)
            {
                setTimeout(() => {
                    this.forcePlayVideo(videoElement);
                }, 100);
            }
        },

        beforeDestroy()
        {
            if(this.hls)
            {
                this.hls.destroy();
                this.hls = null;
            }
        }
    }
})