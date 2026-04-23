axios.defaults.headers.common['token'] = global_token;
new Vue(
{
    el: '#intro',
    data()
    {
        return {
            vimeoVideoUrl: null,
            hls: null,
            videoReady: false,
            isMobile: false,
            isIOS: false,
            isSafari: false
        };
    },

    async mounted()
    {
        this.detectMobile();
        const introVideo = document.getElementById('intro-video');
        const constructionContent = document.querySelector('#mainContent .construction-content');
        const logoCicatriz = document.getElementById('svg1');
        const logoFinal = document.getElementById('logoFinal');
        const header = document.querySelector('header');
        const footer = document.querySelector('footer');
        if(header) header.classList.add('hide-during-intro');
        if(footer) footer.classList.add('hide-during-intro');
        if(constructionContent) constructionContent.classList.remove('show');
        await this.loadVimeoVideo(introVideo);

        const TIEMPO_MOSTRAR_LOGO_FINAL = 11;
        const TIEMPO_OCULTAR_LOGO_FINAL = 15.9;

        introVideo.addEventListener('timeupdate', () =>
        {
            const tiempoActual = introVideo.currentTime;

            if(tiempoActual >= TIEMPO_MOSTRAR_LOGO_FINAL && tiempoActual < TIEMPO_OCULTAR_LOGO_FINAL)
            {
                if(logoCicatriz.style.display !== 'none')
                {
                    logoCicatriz.style.display = 'none';
                    logoFinal.style.display = 'block';
                }
            }
            else
            {
                if(logoFinal.style.display !== 'none')
                {
                    logoFinal.style.display = 'none';
                    logoCicatriz.style.display = 'block';
                }
            }
        });
    },

    methods:
    {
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
                const vimeoUrl = 'https://player.vimeo.com/progressive_redirect/playback/1124947677/rendition/720p/file.mp4?loc=external&signature=82dc3fd4e6bc1d9490014695bdc0b131b8d210fb6f8ec86702af78617ff34c8a';
                
                return new Promise((resolve, reject) => {
                    const handleVideoReady = () => {
                        this.videoReady = true;
                        const videoBackground = document.querySelector('.intro-frames');
                        if (videoBackground) {
                            videoBackground.classList.add('video-ready');
                        }
                        this.forcePlayVideo(videoElement);
                        resolve();
                    };

                    const handleVideoError = () => {
                        this.fallbackToLocalVideo(videoElement);
                        reject();
                    };

                    videoElement.addEventListener('loadedmetadata', handleVideoReady, { once: true });
                    videoElement.addEventListener('loadeddata', handleVideoReady, { once: true });
                    videoElement.addEventListener('canplay', handleVideoReady, { once: true });
                    videoElement.addEventListener('error', handleVideoError, { once: true });

                    videoElement.muted = true;
                    videoElement.loop = true;
                    videoElement.playsInline = true;
                    videoElement.autoplay = true;
                    videoElement.preload = 'auto';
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
                        }
                        else if(typeof Hls !== 'undefined' && Hls.isSupported())
                        {
                            this.hls = new Hls();
                            this.hls.loadSource(vimeoUrl);
                            this.hls.attachMedia(videoElement);
                            this.hls.on(Hls.Events.ERROR, (event, data) =>
                            {
                                handleVideoError();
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
                        const playVideo = () => {
                            videoElement.currentTime = 0;
                            videoElement.play().catch(() => {});
                        };
                        
                        if(videoElement.hls)
                        {
                            videoElement.hls.on(Hls.Events.MANIFEST_PARSED, playVideo);
                        }
                        else
                        {
                            videoElement.addEventListener('loadedmetadata', playVideo, { once: true });
                        }
                        
                        document.addEventListener('touchstart', () => {
                            this.forcePlayVideo(videoElement);
                        }, { once: true });
                    }
                    else
                    {
                        // En desktop, reproducir automáticamente
                        const playVideo = () => {
                            videoElement.currentTime = 0;
                            videoElement.play().catch(() => {});
                        };
                        
                        if(videoElement.hls)
                        {
                            videoElement.hls.on(Hls.Events.MANIFEST_PARSED, playVideo);
                        }
                        else
                        {
                            videoElement.addEventListener('loadedmetadata', playVideo, { once: true });
                        }
                    }
                });
            }
            catch (error)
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
});
