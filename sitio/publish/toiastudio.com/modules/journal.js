axios.defaults.headers.common['token'] = global_token;

var vue_app_journal = new Vue({
    el: '#vue-app-journal',
    data: {
        journalEntries: [],
        loaded: false,
        currentLanguage: 'es'
    },

    mounted: async function() 
    {
        this.currentLanguage = this.getCurrentLanguage();
        await this.cargarJournal();
        this.initLanguageSwitcher();
        this.$nextTick(() => {
            this.initializeHLSVideos();
        });
    },

    methods: {
        getCurrentLanguage()
        {
            const stored = localStorage.getItem('selectedLanguage');
            return(stored && ['es', 'en'].includes(stored)) ? stored : 'es';
        },
        async cargarJournal()
        {
            const response = await axios.get(`${global_apiserver}/public/website/blog/journal`, {
                params: {
                    lang: this.currentLanguage
                }
            });
            if (response && response.data && response.data.data) 
            {
                this.journalEntries = response.data.data;
            }
           
            this.loaded = true;
        },
        async cambiarIdioma(nuevoIdioma) 
        {
            if(!['es', 'en'].includes(nuevoIdioma) || nuevoIdioma === this.currentLanguage) return;
            localStorage.setItem('selectedLanguage', nuevoIdioma);
            this.currentLanguage = nuevoIdioma;
            await this.cargarJournal();
            this.$nextTick(() => {
                this.initializeHLSVideos();
            });
            if(window.languageSwitcher)
            {
                window.languageSwitcher.currentLanguage = nuevoIdioma;
                window.languageSwitcher.updatePageTranslations(nuevoIdioma);
                window.languageSwitcher.updateActiveLanguage();
            }
        },
        initLanguageSwitcher() 
        {
            window.addEventListener('languageChanged', async (e) => {
                const newLang = e.detail.language;
                if(newLang !== this.currentLanguage)
                {
                    await this.cambiarIdioma(newLang);
                }
            });
            if(window.languageSwitcher)
            {
                const originalSetLanguage = window.languageSwitcher.setLanguage.bind(window.languageSwitcher);
                window.languageSwitcher.setLanguage = async (lang) => {
                    if(!['es', 'en'].includes(lang)) return;
                    localStorage.setItem('selectedLanguage', lang);
                    window.languageSwitcher.currentLanguage = lang;
                    window.languageSwitcher.updatePageTranslations(lang);
                    window.languageSwitcher.updateActiveLanguage();
                    const event = new CustomEvent('languageChanged', {
                        detail: { language: lang }
                    });
                    window.dispatchEvent(event);
                };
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
                        if(video.src && (video.src.includes('.m3u8') || video.getAttribute('src')?.includes('.m3u8')))
                        {
                            const videoSrc = video.src || video.getAttribute('src');
                            if(videoSrc && videoSrc.includes('.m3u8'))
                            {
                                if(Hls.isSupported())
                                {
                                    const hls = new Hls({
                                        enableWorker: true,
                                        lowLatencyMode: false
                                    });
                                    hls.loadSource(videoSrc);
                                    hls.attachMedia(video);
                                    hls.on(Hls.Events.MANIFEST_PARSED, () => {
                                        video.play().catch(() => {});
                                    });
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
                                                    hls.destroy();
                                                    break;
                                            }
                                        }
                                    });
                                }
                                else if(video.canPlayType('application/vnd.apple.mpegurl'))
                                {
                                    video.src = videoSrc;
                                    video.addEventListener('loadedmetadata', () => {
                                        video.play().catch(() => {});
                                    });
                                }
                            }
                        }
                    });
                }, 500);
            });
        }
    }
});