axios.defaults.headers.common['token'] = global_token;
window.directorsApp = new Vue(
{
    el: '#directors',
    data()
    {
        return {
            loading: true,
            errors: [],
            directors: [],
            currentLang: 'es',
            noElementsMessage: '',
            mediaCache: {},

            pendingRequests: {},
            hoverTimeout: null,
            visibleDirectors: new Set(),
            observer: null,
            videoLoadQueue: [],
            loadingVideos: new Set(),
            loadedVideos: new Set(),
            videoElements: new Map(),
            preloadedVideos: new Map(),
            bufferedVideos: new Set(),
            maxConcurrentLoads: 6,
            loadingInProgress: false,
            activeVideo: null,
            videoBufferingStates: new Map(),
            priorityPreloadCount: 6,
            isMobile: false,
            resizeTimeout: null,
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

        async initializeVimeoVideos()
        {
            const videoPromises = [];
            document.querySelectorAll('.director-media-container video').forEach((video, index) =>
            {
                const container = video.closest('.director-media-container');
                const directorData = this.getDirectorDataFromContainer(container);
                if(directorData && directorData.ENLACE)
                {
                    videoPromises.push(this.setupVimeoVideo(video, directorData, index));
                }
            });
            await Promise.all(videoPromises);
        },

        async setupVimeoVideo(video, directorData, index)
        {
            if(!directorData.ENLACE) return;
            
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
                        setTimeout(async () =>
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
                        }, 100);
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
                        this.prioritizeMedia(permalink, 'viewport');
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

        destroyMedia(cleanVideos = true)
        {
            Object.values(this.pendingRequests).forEach(cancel =>
            {
                if(typeof cancel === 'function') cancel();
            });
            this.pendingRequests = {};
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
                this.videoLoadQueue = [];
                this.loadingVideos.clear();
                this.loadedVideos.clear();
                this.videoElements.clear();
                this.preloadedVideos.clear();
                this.bufferedVideos.clear();
                this.videoBufferingStates.clear();
                this.loadingInProgress = false;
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
        },

        prioritizeMedia(permalink, priority = 'normal')
        {
            if(this.loadingVideos.has(permalink) || this.loadedVideos.has(permalink)) return;
            const existingIndex = this.videoLoadQueue.findIndex(item => item.permalink === permalink);
            if(existingIndex !== -1)
            {
                const existing = this.videoLoadQueue[existingIndex];
                if(this.getPriorityValue(priority) > this.getPriorityValue(existing.priority))
                {
                    this.videoLoadQueue.splice(existingIndex, 1);
                    existing.priority = priority;
                    this.insertByPriority(existing);
                }
                return;
            }
            const loadItem = {
                permalink,
                priority,
                timestamp: Date.now()
            };
            this.insertByPriority(loadItem);
        },

        getPriorityValue(priority)
        {
            const values = {
                'critical': 4,
                'high': 3,
                'viewport': 2,
                'normal': 1
            };
            return values[priority] || 1;
        },

        insertByPriority(item)
        {
            const priorityValue = this.getPriorityValue(item.priority);
            let insertIndex = 0;
            for(let i = 0; i < this.videoLoadQueue.length; i++)
            {
                if(this.getPriorityValue(this.videoLoadQueue[i].priority) >= priorityValue)
                {
                    insertIndex = i + 1;
                }
                else
                {
                    break;
                }
            }
            this.videoLoadQueue.splice(insertIndex, 0, item);
        },

        getStoredLanguage()
        {
            try
            {
                return localStorage.getItem('selectedLanguage');
            }
            catch(e)
            {
                return null;
            }
        },

        storeLanguage(lang)
        {
            try
            {
                if(lang)
                {
                    localStorage.setItem('selectedLanguage', lang);
                }
            }
            catch(e)
            {}
        },

        async loadDirectors()
        {
            try
            {
                const response = await axios.get(`${global_apiserver}/public/website/proyectos/directors`, { params: { lang: this.currentLang } });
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
                console.error('Error loading directors:', error);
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
                li.innerHTML = `
          <div class="director-item">
            <a href="./?view=directors-new&director=${director.PERMALINK}&lang=${this.currentLang}">
              ${director.TITULO.toUpperCase()}
            </a>
            ${director.RESUMEN ? `<div class="special-tag">*${director.RESUMEN}</div>` : ''}
          </div>
          <div class="director-media-container hidden" data-permalink="${director.PERMALINK}">
            <div class="director-media-content"></div>
          </div>
        `;
                container.insertBefore(li, bgContainer);
            });
            this.setupMediaHover();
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
                const mediaContainer = document.querySelector(
                    `.director-media-container[data-permalink="${permalink}"]`
                );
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
                            this.hideVideoHoverLoader(mediaContainer);
                            return;
                        }
                        this.hideVideoHoverLoader(mediaContainer);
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

        showVideoHoverLoader(mediaContainer)
        {
            if(!mediaContainer) return;
            mediaContainer.classList.add('video-bg-container', 'loading-state');
            mediaContainer.innerHTML = `
        <div class="video-hover-loader">
            <div class="video-hover-loader__center">
                <div class="video-hover-loader__spinner">
                    <svg viewBox="0 0 100 100" class="video-hover-loader__svg" aria-hidden="true">
                        <circle class="video-hover-loader__track" cx="50" cy="50" r="42"></circle>
                    </svg>
                    <img src="00_Cicatriz/05_BrandSign/300ppi/CIC_BS04.png" alt="Cicatriz" class="video-hover-loader__logo video-hover-loader__logo-a">
                    <img src="00_Cicatriz/05_BrandSign/300ppi/CIC_BS0.png" alt="Cicatriz" class="video-hover-loader__logo video-hover-loader__logo-b">
                </div>
                <span class="sr-only">Cargando…</span>
            </div>
        </div>
      `;
            mediaContainer.classList.remove('hidden');
        },

        hideVideoHoverLoader(mediaContainer)
        {
            if(!mediaContainer) return;
            mediaContainer.classList.remove('loading-state');
            const loader = mediaContainer.querySelector('.video-hover-loader');
            if(loader)
            {
                loader.remove();
            }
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
            if(this.pendingRequests[permalink])
            {
                this.pendingRequests[permalink]();
                delete this.pendingRequests[permalink];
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

        setupGlobalVideoCleanup()
        {
            this.globalClickHandler = (e) =>
            {
                if(!e.target.closest('.directors-section'))
                {
                    setTimeout(() =>
                    {
                        this.pauseAllVideos();
                        this.hideAllMedia();
                    }, 100);
                }
            };
            this.globalBlurHandler = () =>
            {
                setTimeout(() =>
                {
                    this.pauseAllVideos();
                    this.hideAllMedia();
                }, 300);
            };
            this.globalScrollHandler = () =>
            {
                clearTimeout(this.scrollTimeout);
                this.scrollTimeout = setTimeout(() =>
                {
                    const activeContainers = document.querySelectorAll('.director-media-container:not(.hidden)');
                    if(activeContainers.length > 0)
                    {
                        this.pauseAllVideos();
                        this.hideAllMedia();
                    }
                }, 500);
            };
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
                        this.hideAllMedia();
                        const allContainers = document.querySelectorAll('.director-media-container');
                        allContainers.forEach(container =>
                        {
                            container.classList.add('hidden');
                        });
                    }
                }, 300);
            };
            document.addEventListener('click', this.globalClickHandler);
            window.addEventListener('blur', this.globalBlurHandler);
            window.addEventListener('scroll', this.globalScrollHandler);
            const directorsSection = document.querySelector('.directors-section');
            if(directorsSection)
            {
                directorsSection.addEventListener('mouseleave', this.globalMouseLeaveHandler);
            }
            this.safetyInterval = setInterval(() =>
            {
                if(this.activeVideo)
                {
                    const containers = document.querySelectorAll('.director-media-container:not(.hidden)');
                    if(containers.length === 0)
                    {
                        this.pauseAllVideos();
                    }
                }
            }, 30000);
        },

        hideAllMedia()
        {
            document.querySelectorAll('.director-media-container').forEach(container =>
            {
                if(!container.classList.contains('hidden'))
                {
                    const video = container.querySelector('.video-bg-element');
                    if(video)
                    {
                        video.style.opacity = '0';
                        setTimeout(() =>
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
                            container.classList.add('hidden');
                            video.style.opacity = '1';
                        }, 150);
                    }
                    else
                    {
                        container.classList.add('hidden');
                    }
                }
                container.classList.remove('loading-state');
            });
        },

        setupMediaHover()
        {
            const items = document.querySelectorAll('.directors-names li');
            items.forEach(item =>
            {
                const newItem = item.cloneNode(true);
                item.parentNode.replaceChild(newItem, item);
            });
            const newItems = document.querySelectorAll('.directors-names li');
            this.setupGlobalVideoCleanup();
            newItems.forEach(item =>
            {
                const permalink = item.dataset.permalink;
                let hoverTimeout = null;
                let longPressTimeout = null;
                let touchStartTime = 0;
                const longPressDuration = 500;
                if(!this.isMobile)
                {
                    item.addEventListener('mouseenter', () =>
                    {
                        if(hoverTimeout)
                        {
                            clearTimeout(hoverTimeout);
                            hoverTimeout = null;
                        }
                        this.currentHoveredPermalink = permalink;
                        this.pauseAllVideos();
                        document.querySelectorAll('.director-media-container').forEach(c =>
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
                        const delay = this.preloadedVideos.has(permalink) ? 0 : 50;
                        if(!this.loadedVideos.has(permalink))
                        {
                            const mediaContainer = document.querySelector(
                                `.director-media-container[data-permalink="${permalink}"]`
                            );
                            if(mediaContainer)
                            {
                                this.showVideoHoverLoader(mediaContainer);
                            }
                        }
                        hoverTimeout = setTimeout(() =>
                        {
                            if(this.currentHoveredPermalink === permalink)
                            {
                                this.loadAndShowMedia(permalink);
                            }
                        }, delay);
                    });
                    item.addEventListener('mouseleave', (e) =>
                    {
                        if(hoverTimeout)
                        {
                            clearTimeout(hoverTimeout);
                            hoverTimeout = null;
                        }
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
                            this.hideVideoHoverLoader(mediaContainer);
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
                        hoverTimeout = setTimeout(() =>
                        {
                            this.hideMedia(permalink);
                        }, 50);
                    });
                }
                else
                {
                    item.addEventListener('touchstart', (e) =>
                    {
                        touchStartTime = Date.now();
                        item.classList.add('long-press-active');
                        longPressTimeout = setTimeout(() =>
                        {
                            this.currentHoveredPermalink = permalink;
                            this.pauseAllVideos();
                            document.querySelectorAll('.director-media-container').forEach(c =>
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
                                    }
                                    catch (e)
                                    {}
                                }
                            });
                            this.loadAndShowMedia(permalink);
                        }, longPressDuration);
                    }, { passive: true });
                    item.addEventListener('touchend', (e) =>
                    {
                        item.classList.remove('long-press-active');
                        const touchDuration = Date.now() - touchStartTime;
                        if(longPressTimeout)
                        {
                            clearTimeout(longPressTimeout);
                            longPressTimeout = null;
                        }
                        if(touchDuration < longPressDuration)
                        {
                        }
                        else
                        {
                            setTimeout(() =>
                            {
                                if(this.currentHoveredPermalink === permalink)
                                {
                                    this.currentHoveredPermalink = null;
                                }
                                this.pauseAllVideos();
                                this.hideMedia(permalink);
                            }, 50);
                        }
                    }, { passive: true });
                    item.addEventListener('touchmove', (e) =>
                    {
                        item.classList.remove('long-press-active');
                        if(longPressTimeout)
                        {
                            clearTimeout(longPressTimeout);
                            longPressTimeout = null;
                        }
                    }, { passive: true });
                    item.addEventListener('touchcancel', (e) =>
                    {
                        item.classList.remove('long-press-active');
                        if(longPressTimeout)
                        {
                            clearTimeout(longPressTimeout);
                            longPressTimeout = null;
                        }
                    }, { passive: true });
                }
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
            this.currentHoveredPermalink = null;
            this.destroyMedia(true);
            this.loading = true;
            await this.loadDirectors();
            this.loading = false;
            if(this.directors.length > 0)
            {
                await this.$nextTick();
                this.preloadAllVideos();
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
        if(this.globalClickHandler)
        {
            document.removeEventListener('click', this.globalClickHandler);
        }
        if(this.globalBlurHandler)
        {
            window.removeEventListener('blur', this.globalBlurHandler);
        }
        if(this.globalScrollHandler)
        {
            window.removeEventListener('scroll', this.globalScrollHandler);
        }
        const directorsSection = document.querySelector('.directors-section');
        if(directorsSection && this.globalMouseLeaveHandler)
        {
            directorsSection.removeEventListener('mouseleave', this.globalMouseLeaveHandler);
        }
        if(this.safetyInterval)
        {
            clearInterval(this.safetyInterval);
            this.safetyInterval = null;
        }
        if(this.scrollTimeout)
        {
            clearTimeout(this.scrollTimeout);
            this.scrollTimeout = null;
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
        this.videoLoadQueue = [];
        this.loadingVideos.clear();
        this.loadedVideos.clear();
        this.loadingInProgress = false;
        this.mediaCache = {};
        this.visibleDirectors.clear();
        this.videoElements.clear();
        this.preloadedVideos.clear();
        this.bufferedVideos.clear();
        this.videoBufferingStates.clear();
    }
});
