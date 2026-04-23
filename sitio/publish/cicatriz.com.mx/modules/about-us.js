axios.defaults.headers.common['token'] = global_token;

new Vue(
{
    el: '#about-us',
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
            aboutText: null
        };
    },

    async mounted()
    {
        this.detectMobile();
        this.detectDevice();
        await this.loadSecciones();
        
        const aboutUsVideo = document.getElementById('about-us-video');
        if(aboutUsVideo)
        {
            await this.loadVimeoVideo(aboutUsVideo);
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
            const pagina = currentLang === 'en' ? 'About' : 'Nosotros';
            
            const response = await axios.get(`${global_apiserver}/public/website/secciones_pagina/?pagina=${pagina}&idioma=${idioma}`);
            
            if(response.data.response === 'success' && response.data.data && response.data.data.length > 0)
            {
                this.secciones = response.data.data;
                this.processSecciones();
            }
            else
            {
                this.secciones = [];
                this.aboutText = null;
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
                this.aboutText = this.processTextSections(allTextSections);
            }

            this.setBackground(allImageSections, allUrlSections);
        },

        processTextSections(textSections)
        {
            if(textSections.length > 0)
            {
                const firstText = textSections[0];
                return {
                    valor: firstText.VALOR,
                    styles: {
                        color: firstText.COLOR || '#ffffff',
                        fontSize: firstText.TAMANO ? `${firstText.TAMANO}px` : '14px'
                    }
                };
            }
            return null;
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
                const imageBackground = document.getElementById('about-us-image-background');
                const video = document.getElementById('about-us-video');
                const videoBackground = document.querySelector('.about-us-video-background');
                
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
                const imageBackground = document.getElementById('about-us-image-background');
                const video = document.getElementById('about-us-video');
                const videoBackground = document.querySelector('.about-us-video-background');
                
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
            const imageBackground = document.getElementById('about-us-image-background');
            const videoBackground = document.querySelector('.about-us-video-background');
            const video = document.getElementById('about-us-video');
            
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
        },

        detectDevice()
        {
            const ua = navigator.userAgent;
            this.isIOS = /iPad|iPhone|iPod/.test(ua) && !window.MSStream;
            this.isSafari = /^((?!chrome|android).)*safari/i.test(ua);
        },

        async loadVimeoVideo(videoElement)
        {
            try
            {
                const vimeoUrl = this.backgroundVideo;

                videoElement.muted = true;
                videoElement.loop = true;
                videoElement.playsInline = true;
                videoElement.setAttribute('playsinline', '');
                videoElement.setAttribute('webkit-playsinline', '');
                videoElement.setAttribute('loop', 'true');
                videoElement.setAttribute('muted', 'true');
                videoElement.preload = 'auto';
                videoElement.volume = 0;
                
                if(this.hls)
                {
                    this.hls.destroy();
                    this.hls = null;
                }

                return new Promise((resolve) => {
                    const handleVideoReady = async () => {
                        const videoBackground = document.querySelector('.about-us-video-background');
                        if(videoBackground)
                        {
                            videoBackground.classList.add('video-ready');
                        }
                        await this.playVideo(videoElement);
                        
                        setTimeout(() => {
                            this.videoReady = true;
                            resolve();
                        }, 100);
                    };

                    const handleVideoError = () => {
                        this.videoReady = true;
                        resolve();
                    };

                    if(this.isVimeoHlsUrl(vimeoUrl))
                    {
                        if(videoElement.canPlayType('application/vnd.apple.mpegurl') || this.isIOS || this.isSafari)
                        {
                            videoElement.src = vimeoUrl;
                            
                            if(this.isIOS || this.isSafari)
                            {
                                videoElement.addEventListener('canplay', handleVideoReady, { once: true });
                            }
                            else
                            {
                                videoElement.addEventListener('loadedmetadata', handleVideoReady, { once: true });
                            }
                            
                            videoElement.addEventListener('error', handleVideoError, { once: true });
                            videoElement.load();
                        }
                        else if(typeof Hls !== 'undefined' && Hls.isSupported())
                        {
                            this.hls = new Hls({
                                enableWorker: true,
                                lowLatencyMode: true,
                                backBufferLength: 90
                            });
                            
                            this.hls.loadSource(vimeoUrl);
                            this.hls.attachMedia(videoElement);
                            
                            this.hls.on(Hls.Events.MANIFEST_PARSED, handleVideoReady);
                            this.hls.on(Hls.Events.ERROR, (event, data) => {
                                if(data.fatal)
                            {
                                handleVideoError();
                                }
                            });
                        }
                        else
                        {
                            handleVideoError();
                        }
                    }
                    else
                    {
                        videoElement.src = vimeoUrl;
                        videoElement.addEventListener('loadedmetadata', handleVideoReady, { once: true });
                        videoElement.addEventListener('error', handleVideoError, { once: true });
                        videoElement.load();
                    }
                });
            }
            catch(error)
            {
                this.videoReady = true;
            }
        },

        async playVideo(videoElement)
        {
            if(this.isIOS)
            {
                await this.playVideoIOS(videoElement);
            }
            else
            {
                try
                {
                    videoElement.muted = true;
                    videoElement.volume = 0;
                    await videoElement.play();
                    
                    return new Promise((resolve) => {
                        const checkPlaying = () => {
                            if(!videoElement.paused && videoElement.currentTime > 0)
                            {
                                resolve();
                            }
                            else
                            {
                                setTimeout(checkPlaying, 50);
                            }
                        };
                        checkPlaying();
                    });
                }
                catch(e)
                {
                }
            }
        },

        async playVideoIOS(videoElement)
        {
            const maxAttempts = 5;
            let attempts = 0;
            
            const tryPlay = async () =>
            {
                try
                {
                    videoElement.muted = true;
                    videoElement.playsInline = true;
                    videoElement.volume = 0;
                    await videoElement.play();
                    
                    return new Promise((resolve) => {
                        const checkPlaying = () => {
                            if(!videoElement.paused && videoElement.currentTime > 0)
                            {
                                resolve(true);
                            }
                            else
                            {
                                setTimeout(checkPlaying, 50);
                            }
                        };
                        checkPlaying();
                    });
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

        isVimeoHlsUrl(url)
        {
            return url && url.includes('.m3u8');
        }
    },

    beforeDestroy()
        {
            if(this.hls)
            {
                this.hls.destroy();
                this.hls = null;
            }
        const aboutUsVideo = document.getElementById('about-us-video');
        if(aboutUsVideo)
        {
            aboutUsVideo.pause();
            aboutUsVideo.currentTime = 0;
            aboutUsVideo.src = '';
        }
    }
})
