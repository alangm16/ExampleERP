axios.defaults.headers.common['token'] = global_token;
new Vue(
{
    el: '#umbral',
    data()
    {
        return {
            loading: true,
            errors: [],
            directors: [],
            currentLang: 'es',
            noElementsMessage: '',
            isMobile: false,
            activeVideo: null,
            hoverTimeout: null,
            visibleDirectors: new Set(),
            observer: null,
            resizeTimeout: null,
            heroVideoUrl: null,
            heroVideo: null,
            heroVideoPlaying: false,
            playHeroVideo: null,
            pauseHeroVideo: null,
            preloadedVideos: new Map(),
            videoReady: false,
            currentHoveredPermalink: null,
            isTransitioning: false,
            globalLeaveTimeout: null,
            isIOS: false,
            isSafari: false,
            hasUserInteracted: false,
            urlResolveQueue: [],
            activeUrlResolves: 0,
            maxConcurrentUrlResolves: 3
        };
    },

    created()
    {
        const urlParams = new URLSearchParams(window.location.search);
        const langParam = urlParams.get('lang');
        this.currentLang =
            langParam || localStorage.getItem('selectedLanguage') || 'es';
        localStorage.setItem('selectedLanguage', this.currentLang);
        if(window.languageManager && window.languageManager.getLanguage() !== this.currentLang)
        {
            window.languageManager.changeLanguage(this.currentLang);
        }
        this.detectMobile();
        this.handleResize = () =>
        {
            clearTimeout(this.resizeTimeout);
            this.resizeTimeout = setTimeout(() =>
            {
                this.detectMobile();
            }, 300);
        };
        window.addEventListener('resize', this.handleResize);
        this.setupLanguageListener();
    },

    async mounted()
    {
        try
        {
            this.detectMobile();
            await this.loadDirectors();
            this.setupIntersectionObserver();
            if(this.isIOS || this.isSafari)
            {
                this.setupIOSInteractionHandler();
            }
            this.loading = false;
            this.preloadAllVideos();
        }
        catch (error)
        {
            this.loading = false;
        }
    },

    methods:
    {
        detectMobile()
        {
            this.isMobile = window.innerWidth <= 768 || 'ontouchstart' in window;
            this.isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
            this.isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
        },

        setupIOSInteractionHandler()
        {
            const handler = () =>
            {
                if(this.hasUserInteracted) return;
                this.hasUserInteracted = true;
                
                const videos = document.querySelectorAll('.video-bg-element');
                videos.forEach(video =>
                {
                    video.muted = true;
                    video.volume = 0;
                    video.playsInline = true;
                    video.setAttribute('playsinline', '');
                    video.setAttribute('webkit-playsinline', '');
                });
            };
            
            const events = ['touchstart', 'click', 'mousedown', 'scroll'];
            events.forEach(event =>
            {
                document.addEventListener(event, handler, { once: true, passive: true });
            });
        },

        async preloadAllVideos()
        {
            if(!this.directors || this.directors.length === 0) 
            {
                this.videoReady = true;
                return;
            }
            if(this.isMobile)
            {
                this.videoReady = true;
                return;
            }
            const maxConcurrent = 3;
            const directorsToLoad = this.directors.filter(d => d.ENLACE && !this.preloadedVideos.has(d.PERMALINK));
            const preloadBatch = async (batch) =>
            {
                const promises = batch.map(async (director) =>
                {
                    try
                    {
                        const video = document.createElement('video');
                        video.className = 'video-bg-element';
                        video.crossOrigin = 'anonymous';
                        video.style.visibility = 'hidden';
                        video.style.position = 'absolute';
                        video.style.left = '-9999px';
                        video.style.width = '1px';
                        video.style.height = '1px';
                        document.body.appendChild(video);
                        await this.setupVimeoVideo(video, director, 0);
                        await new Promise((resolve) =>
                        {
                            const timeout = setTimeout(() => resolve(), 1000);
                            const checkReady = () =>
                            {
                                if(video.readyState >= 3)
                                {
                                    clearTimeout(timeout);
                                    resolve();
                                }
                                else
                                {
                                    setTimeout(checkReady, 100);
                                }
                            };
                            video.addEventListener('canplaythrough', () =>
                            {
                                clearTimeout(timeout);
                                resolve();
                            }, { once: true });
                            video.addEventListener('loadeddata', checkReady, { once: true });
                        });
                        this.preloadedVideos.set(director.PERMALINK,
                        {
                            video: video,
                            director: director
                        });
                    }
                    catch (error)
                    {
                        console.warn(`Error preloading video for ${director.PERMALINK}:`, error);
                    }
                });
                await Promise.allSettled(promises);
            };
            for(let i = 0; i < directorsToLoad.length; i += maxConcurrent)
            {
                const batch = directorsToLoad.slice(i, i + maxConcurrent);
                preloadBatch(batch);
            }
            this.videoReady = true;
        },

        initializeVimeoVideos()
        {},
        
        async setupVimeoVideo(video, directorData, index)
        {
            if(!directorData.ENLACE)
            {
                return;
            }
            
            video.muted = true;
            video.loop = true;
            video.playsInline = true;
            video.autoplay = false;
            video.preload = 'auto';
            video.crossOrigin = 'anonymous';
            video.setAttribute('webkit-playsinline', '');
            video.setAttribute('playsinline', '');
            video.setAttribute('x-webkit-airplay', 'deny');
            video.setAttribute('disablePictureInPicture', 'true');
            video.controls = false;
            video.controlsList = 'nodownload nofullscreen noremoteplayback';
            video.defaultMuted = true;
            video.volume = 0;
            
            if(video.hls)
            {
                video.hls.destroy();
                video.hls = null;
            }
            const videoUrl = await this.getVimeoVideoUrl(directorData.ENLACE);
            if(!videoUrl) return;
            return new Promise((resolve, reject) =>
            {
                if(this.isVimeoHlsUrl(videoUrl))
                {
                    if(typeof Hls === 'undefined')
                    {
                        reject();
                        return;
                    }
                    if(video.canPlayType('application/vnd.apple.mpegurl'))
                    {
                        video.src = videoUrl;
                        video.load();
                        if(this.isIOS || this.isSafari)
                        {
                            video.addEventListener('canplay', () => resolve(), { once: true });
                        }
                        else
                        {
                            video.addEventListener('loadeddata', () => resolve(), { once: true });
                        }
                    }
                    else if(Hls.isSupported())
                    {
                        video.hls = new Hls(
                        {
                            maxBufferLength: 10,
                            maxMaxBufferLength: 20,
                            maxBufferSize: 60 * 1000 * 1000,
                            maxBufferHole: 0.5
                        });
                        video.hls.loadSource(videoUrl);
                        video.hls.attachMedia(video);
                        video.hls.on(Hls.Events.MANIFEST_PARSED, () => resolve());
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
                                        reject();
                                        break;
                                }
                            }
                        });
                    }
                    else
                    {
                        reject();
                        return;
                    }
                }
                else
                {
                    video.src = videoUrl;
                    video.load();
                    if(this.isIOS || this.isSafari)
                    {
                        video.addEventListener('canplay', () => resolve(), { once: true });
                    }
                    else
                    {
                        video.addEventListener('loadeddata', () => resolve(), { once: true });
                    }
                }
                if(this.isMobile)
                {
                    const playVideo = async () =>
                    {
                        video.currentTime = 0;
                        if(this.isIOS || this.isSafari)
                        {
                            await this.playVideoIOS(video);
                        }
                        else
                        {
                            video.play().catch(() => {});
                        }
                    };
                    if(video.hls)
                    {
                        video.hls.on(Hls.Events.MANIFEST_PARSED, playVideo);
                    }
                    else
                    {
                        video.addEventListener('loadedmetadata', playVideo,
                        {
                            once: true
                        });
                    }
                }
            });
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
                    video.volume = 0;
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

        async forcePlayVideo(video)
        {
            try
            {
                if(video.paused)
                {
                    video.muted = true;
                    video.volume = 0;
                    if(this.isIOS || this.isSafari)
                    {
                        await this.playVideoIOS(video);
                    }
                    else
                    {
                        await video.play();
                    }
                }
            }
            catch(error)
            {
                setTimeout(() => {
                    this.forcePlayVideo(video);
                }, 100);
            }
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
                return new Promise((resolve) =>
                {
                    const processUrl = async () =>
                    {
                        this.activeUrlResolves++;
                        try
                        {
                            const controller = new AbortController();
                            const timeoutId = setTimeout(() => controller.abort(), 10000);
                            const response = await fetch(originalUrl,
                            {
                                method: 'HEAD',
                                redirect: 'follow',
                                signal: controller.signal
                            });
                            clearTimeout(timeoutId);
                            resolve(response.url);
                        }
                        catch (error)
                        {
                            console.warn('Error al resolver URL progresiva de Vimeo:', error);
                            resolve(originalUrl);
                        }
                        finally
                        {
                            this.activeUrlResolves--;
                            if(this.urlResolveQueue.length > 0)
                            {
                                const next = this.urlResolveQueue.shift();
                                next();
                            }
                        }
                    };
                    if(this.activeUrlResolves < this.maxConcurrentUrlResolves)
                    {
                        processUrl();
                    }
                    else
                    {
                        this.urlResolveQueue.push(processUrl);
                    }
                });
            }
            return originalUrl;
        },

        getDirectorDataFromContainer(container)
        {
            if(!container) return null;
            const permalink = container.dataset.permalink;
            if(!permalink) return null;
            const director = this.directors.find(d => d.PERMALINK === permalink);
            return director || null;
        },

        async loadAndShowMedia(permalink)
        {
            if(this.isTransitioning)
            {
                return;
            }
            if(this.currentHoveredPermalink !== permalink)
            {
                return;
            }
            this.isTransitioning = true;
            try
            {
                let mediaContainer = document.querySelector(
                    `.director-media-container[data-permalink="${permalink}"]`
                );
                if(!mediaContainer)
                {
                    mediaContainer = document.querySelector('.director-media-container');
                    if(mediaContainer)
                    {
                        mediaContainer.dataset.permalink = permalink;
                    }
                }
                if(!mediaContainer)
                {
                    console.warn(`No media container found for ${permalink}`);
                    return;
                }
                if(this.currentHoveredPermalink !== permalink)
                {
                    return;
                }
                const preloadedData = this.preloadedVideos.get(permalink);
                if(preloadedData)
                {
                    const
                    {
                        video
                    } = preloadedData;
                    this.pauseAllVideos();
                    mediaContainer.innerHTML = '';
                    mediaContainer.appendChild(video);
                    mediaContainer.classList.add('video-bg-container');
                    mediaContainer.classList.remove('hidden');
                    video.style.visibility = 'visible';
                    video.style.position = '';
                    video.style.left = '';
                    video.style.width = '';
                    video.style.height = '';
                    video.style.opacity = '1';
                    this.activeVideo = video;
                    if(this.currentHoveredPermalink === permalink && video.paused)
                    {
                        video.currentTime = 0;
                        await this.forcePlayVideo(video);
                    }
                    return;
                }
                const director = this.directors.find(d => d.PERMALINK === permalink);
                if(!director || !director.ENLACE)
                {
                    console.warn(`No director or ENLACE found for ${permalink}`);
                    this.showLoadingState(mediaContainer);
                    return;
                }
                if(this.currentHoveredPermalink !== permalink)
                {
                    return;
                }
                mediaContainer.classList.add('video-bg-container');
                mediaContainer.innerHTML = `
        <video class="video-bg-element" loop muted playsinline preload="auto" crossorigin="anonymous"> 
          Tu navegador no soporta el elemento de video.
        </video>
      `;
                const video = mediaContainer.querySelector('.video-bg-element');
                if(video)
                {
                    await this.setupVimeoVideo(video, director, 0);
                    if(this.currentHoveredPermalink !== permalink)
                    {
                        video.pause();
                        return;
                    }
                    video.addEventListener('canplay', async () =>
                    {
                        if(this.currentHoveredPermalink !== permalink)
                        {
                            video.pause();
                            video.currentTime = 0;
                            video.style.visibility = 'hidden';
                            video.style.position = 'absolute';
                            video.style.left = '-9999px';
                            video.style.width = '1px';
                            video.style.height = '1px';
                            mediaContainer.classList.add('hidden');
                            return;
                        }
                        if(this.currentHoveredPermalink === permalink)
                        {
                            video.currentTime = 0;
                            if(!this.isMobile && !mediaContainer.classList.contains('hidden'))
                            {
                                setTimeout(async () =>
                                {
                                    if(this.currentHoveredPermalink === permalink)
                                    {
                                        await this.forcePlayVideo(video);
                                    }
                                    else
                                    {
                                        video.pause();
                                        video.currentTime = 0;
                                        video.style.visibility = 'hidden';
                                        video.style.position = 'absolute';
                                        video.style.left = '-9999px';
                                        video.style.width = '1px';
                                        video.style.height = '1px';
                                        mediaContainer.classList.add('hidden');
                                    }
                                }, 100);
                            }
                        }
                    },
                    {
                        once: true
                    });
                    video.addEventListener('error', (e) =>
                    {
                        console.error(`Video error for ${permalink}:`, e);
                    });
                }
                if(this.currentHoveredPermalink === permalink)
                {
                    mediaContainer.classList.remove('hidden');
                }
            }
            finally
            {
                this.isTransitioning = false;
            }
        },

        showLoadingState(mediaContainer)
        {
            if(!mediaContainer) return;
            mediaContainer.classList.add('video-bg-container', 'loading-state');
            mediaContainer.innerHTML = `
        <div class="video-loading-placeholder">
          <div class="loading-spinner"></div>
        </div>
      `;
            mediaContainer.classList.remove('hidden');
        },

        pauseAllVideos()
        {
            const allMediaContainers = document.querySelectorAll('.director-media-container');
            allMediaContainers.forEach(container =>
            {
                const video = container.querySelector('.video-bg-element');
                if(video)
                {
                    try
                    {
                        video.pause();
                        video.currentTime = 0;
                        video.muted = true;
                    }
                    catch (e)
                    {}
                }
            });
            if(this.activeVideo)
            {
                try
                {
                    this.activeVideo.pause();
                    this.activeVideo.currentTime = 0;
                }
                catch (e)
                {}
                this.activeVideo = null;
            }
        },

        hideMedia(permalink)
        {
            if(this.currentHoveredPermalink === permalink)
            {
                return;
            }
            const mediaContainer = document.querySelector(
                `.director-media-container[data-permalink="${permalink}"]`
            );
            if(!mediaContainer)
            {
                const allContainers = document.querySelectorAll('.director-media-container');
                allContainers.forEach(container =>
                {
                    if(!container.classList.contains('hidden'))
                    {
                        this.hideMediaContainer(container);
                    }
                });
                return;
            }
            if(!mediaContainer.classList.contains('hidden'))
            {
                this.hideMediaContainer(mediaContainer);
            }
        },
        hideMediaContainer(mediaContainer)
        {
            const video = mediaContainer.querySelector('.video-bg-element');
            if(video)
            {
                try
                {
                    video.pause();
                    video.currentTime = 0;
                    if(this.activeVideo === video)
                    {
                        this.activeVideo = null;
                    }
                    video.style.visibility = 'hidden';
                    video.style.position = 'absolute';
                    video.style.left = '-9999px';
                    video.style.width = '1px';
                    video.style.height = '1px';
                }
                catch (e)
                {}
            }
            mediaContainer.classList.add('hidden');
            mediaContainer.classList.remove('loading-state');
        },

        setupIntersectionObserver()
        {
            this.observer = new IntersectionObserver((entries) =>
            {
                entries.forEach(entry =>
                {
                    const permalink = entry.target.dataset.permalink;
                    if(entry.isIntersecting)
                    {
                        this.visibleDirectors.add(permalink);
                    }
                    else
                    {
                        this.visibleDirectors.delete(permalink);
                    }
                });
            },
            {
                threshold: 0.1,
                rootMargin: '200px'
            });
            setTimeout(() =>
            {
                document.querySelectorAll('.directors-names li').forEach(item =>
                {
                    this.observer.observe(item);
                });
            }, 100);
        },

        resetDirectorsList()
        {
            const container = document.querySelector('.directors-names');
            if(container) container.innerHTML = '';
        },

        async loadDirectors()
        {
            this.directors = [];
            try
            {
                const response = await axios.get(`${global_apiserver}/public/website/proyectos/umbral`, { params: { lang: this.currentLang } });
                if(response.data.response === 'success')
                {
                    if(response.data.data.length === 0)
                    {
                        this.noElementsMessage =
                            response.data.message || 'No hay elementos disponibles en este idioma';
                    }
                    else
                    {
                        this.directors = response.data.data.map(director => (
                        {
                            ...director,
                            PERMALINK: director.PERMALINK || this.generateSlug(director.TITULO)
                        }));
                        this.noElementsMessage = '';
                        await this.$nextTick();
                        this.renderDirectorsList();
                    }
                }
                else
                {
                    console.error('Error response:', response.data);
                    this.noElementsMessage = response.data.message || 'Error al cargar directores';
                }
            }
            catch (error)
            {
                this.noElementsMessage = 'Error al cargar directores';
            }
        },

        renderDirectorsList()
        {
            this.resetDirectorsList();
            const container = document.querySelector('.directors-names');
            if(!container) return;
            const bgContainer = document.createElement('div');
            bgContainer.className = 'directors-bg-container';
            container.appendChild(bgContainer);
            this.directors.forEach(director =>
            {
                const li = document.createElement('li');
                li.dataset.permalink = director.PERMALINK;
                const link = document.createElement('a');
                link.href = `./?view=directors-new&director=${director.PERMALINK}&lang=${this.currentLang}`;
                link.textContent = director.TITULO.toUpperCase();
                li.appendChild(link);
                const quote = document.createElement('span');
                quote.className = 'director-quote';
                quote.style.cssText = 'opacity: 0; position: fixed; pointer-events: none; z-index: 1000;';
                quote.innerHTML = `
      ${director.TITULO.toUpperCase()}<br>
      <span class="director-name">
        ${(director.RESUMEN || '').toUpperCase()}<br>
        ${director.DESCRIPCION || ''}
      </span>
    `;
                li.appendChild(quote);
                container.insertBefore(li, bgContainer);
            });
            this.setupMediaHover();
        },

        setupGlobalVideoCleanup()
        {
            this.globalMouseLeaveHandler = () =>
            {
                clearTimeout(this.globalLeaveTimeout);
                this.globalLeaveTimeout = setTimeout(() =>
                {
                    const hoveredElements = document.querySelectorAll('.directors-names li:hover');
                    if(hoveredElements.length === 0)
                    {
                        this.currentHoveredPermalink = null;
                        this.pauseAllVideos();
                        const allContainers = document.querySelectorAll('.director-media-container');
                        allContainers.forEach(container =>
                        {
                            container.classList.add('hidden');
                        });
                    }
                }, 300);
            };
            const directorsSection = document.querySelector('.directors-section');
            if(directorsSection)
            {
                directorsSection.addEventListener('mouseleave', this.globalMouseLeaveHandler);
            }
        },

        setupMediaHover()
        {
            const items = document.querySelectorAll('.directors-names li');
            this.setupGlobalVideoCleanup();
            items.forEach(item =>
            {
                const permalink = item.dataset.permalink;
                const quote = item.querySelector('.director-quote');
                let hoverTimeout = null;
                item.addEventListener('mouseenter', () =>
                {
                    if(hoverTimeout) clearTimeout(hoverTimeout);
                    this.currentHoveredPermalink = permalink;
                    this.pauseAllVideos();
                    const allContainers = document.querySelectorAll('.director-media-container');
                    allContainers.forEach(c =>
                    {
                        if(!c.classList.contains('loading-state'))
                        {
                            c.classList.add('hidden');
                        }
                        const video = c.querySelector('.video-bg-element');
                        if(video)
                        {
                            try
                            {
                                video.pause();
                                video.currentTime = 0;
                                video.style.visibility = 'hidden';
                                video.style.position = 'absolute';
                                video.style.left = '-9999px';
                                video.style.width = '1px';
                                video.style.height = '1px';
                            }
                            catch (e)
                            {}
                        }
                    });
                    if(this.activeVideo)
                    {
                        try
                        {
                            this.activeVideo.pause();
                            this.activeVideo.currentTime = 0;
                            this.activeVideo.style.visibility = 'hidden';
                            this.activeVideo.style.position = 'absolute';
                            this.activeVideo.style.left = '-9999px';
                            this.activeVideo.style.width = '1px';
                            this.activeVideo.style.height = '1px';
                            this.activeVideo = null;
                        }
                        catch (e)
                        {}
                    }
                    const delay = this.preloadedVideos.has(permalink) ? 0 : 25;
                    hoverTimeout = setTimeout(() =>
                    {
                        if(this.currentHoveredPermalink === permalink)
                        {
                            this.loadAndShowMedia(permalink);
                        }
                    }, delay);
                    if(quote)
                    {
                        let top, left;
                        do {
                            top = Math.floor(Math.random() * 70) + 10;
                            left = Math.floor(Math.random() * 80) + 10;
                        } while(top >= 35 && top <= 65 && left >= 30 && left <= 70);
                        quote.style.top = `${top}%`;
                        quote.style.left = `${left}%`;
                        quote.style.opacity = '1';
                    }
                });
                item.addEventListener('mouseleave', () =>
                {
                    if(hoverTimeout) clearTimeout(hoverTimeout);
                    if(this.currentHoveredPermalink === permalink)
                    {
                        this.currentHoveredPermalink = null;
                    }
                    this.pauseAllVideos();
                    const mediaContainer = document.querySelector(
                        `.director-media-container[data-permalink="${permalink}"]`
                    );
                    if(mediaContainer)
                    {
                        const video = mediaContainer.querySelector('.video-bg-element');
                        if(video)
                        {
                            try
                            {
                                video.pause();
                                video.currentTime = 0;
                                video.style.visibility = 'hidden';
                                video.style.position = 'absolute';
                                video.style.left = '-9999px';
                                video.style.width = '1px';
                                video.style.height = '1px';
                            }
                            catch (e)
                            {}
                        }
                        mediaContainer.classList.add('hidden');
                    }
                    if(this.activeVideo)
                    {
                        try
                        {
                            this.activeVideo.pause();
                            this.activeVideo.currentTime = 0;
                            this.activeVideo.style.visibility = 'hidden';
                            this.activeVideo.style.position = 'absolute';
                            this.activeVideo.style.left = '-9999px';
                            this.activeVideo.style.width = '1px';
                            this.activeVideo.style.height = '1px';
                            this.activeVideo = null;
                        }
                        catch (e)
                        {}
                    }
                    this.hideMedia(permalink);
                    if(quote) quote.style.opacity = '0';
                });
            });
        },

        generateSlug(text)
        {
            return text
                .toLowerCase()
                .replace(/[^\w ]+/g, '')
                .replace(/ +/g, '-');
        },

        setupLanguageListener()
        {
            if(window.languageManager)
            {
                window.languageManager.onLanguageChange = (newLang) =>
                {
                    if(newLang !== this.currentLang)
                    {
                        this.currentLang = newLang;
                        localStorage.setItem('selectedLanguage', this.currentLang);
                        this.handleLanguageChange();
                    }
                };
            }
        },

        async handleLanguageChange()
        {
            this.videoReady = false;
            this.destroyMedia(true);
            this.loading = true;
            await this.loadDirectors();
            this.loading = false;
            if(this.directors.length > 0)
            {
                await this.$nextTick();
                this.preloadAllVideos();
            }
        },

        destroyMedia(cleanVideos = true)
        {
            if(this.activeVideo)
            {
                try
                {
                    this.activeVideo.pause();
                }
                catch (e)
                {}
                this.activeVideo = null;
            }
            if(cleanVideos)
            {
                this.preloadedVideos.forEach((
                {
                    video
                }) =>
                {
                    try
                    {
                        video.pause();
                        if(video.hls)
                        {
                            video.hls.destroy();
                            video.hls = null;
                        }
                        video.removeAttribute('src');
                        video.load();
                        if(video.parentNode)
                        {
                            video.parentNode.removeChild(video);
                        }
                    }
                    catch (e)
                    {}
                });
                document.querySelectorAll('.video-bg-element').forEach(video =>
                {
                    try
                    {
                        video.pause();
                        if(video.hls)
                        {
                            video.hls.destroy();
                            video.hls = null;
                        }
                        video.removeAttribute('src');
                        video.load();
                        if(video.parentNode)
                        {
                            video.parentNode.removeChild(video);
                        }
                    }
                    catch (e)
                    {}
                });
                document.querySelectorAll('.director-media-container').forEach(c =>
                {
                    c.innerHTML = '';
                    c.classList.remove('loading-state');
                });
                this.preloadedVideos.clear();
                this.visibleDirectors.clear();
            }
            else
            {
                document.querySelectorAll('.director-media-container').forEach(c =>
                {
                    c.classList.add('hidden');
                    c.classList.remove('loading-state');
                    const video = c.querySelector('.video-bg-element');
                    if(video)
                    {
                        try
                        {
                            video.pause();
                            video.currentTime = 0;
                        }
                        catch (e)
                        {}
                    }
                });
            }
        }
    },

    beforeDestroy()
    {
        this.currentHoveredPermalink = null;
        this.isTransitioning = false;
        this.destroyMedia();
        if(this.observer)
        {
            this.observer.disconnect();
            this.observer = null;
        }
        if(this.hoverTimeout)
        {
            clearTimeout(this.hoverTimeout);
            this.hoverTimeout = null;
        }
        window.removeEventListener('resize', this.handleResize);
        if(this.resizeTimeout)
        {
            clearTimeout(this.resizeTimeout);
        }
        const directorsSection = document.querySelector('.directors-section');
        if(directorsSection)
        {
            directorsSection.removeEventListener('mouseleave', this.globalMouseLeaveHandler);
        }
        if(this.globalLeaveTimeout)
        {
            clearTimeout(this.globalLeaveTimeout);
            this.globalLeaveTimeout = null;
        }
        document.querySelectorAll('.video-bg-element').forEach(video =>
        {
            try
            {
                if(video.hls)
                {
                    video.hls.destroy();
                    video.hls = null;
                }
            }
            catch (e)
            {}
        });
        this.preloadedVideos.forEach((
        {
            video
        }) =>
        {
            try
            {
                if(video.hls)
                {
                    video.hls.destroy();
                    video.hls = null;
                }
                if(video.parentNode)
                {
                    video.parentNode.removeChild(video);
                }
            }
            catch (e)
            {}
        });
        this.visibleDirectors.clear();
        this.preloadedVideos.clear();
    }
});
