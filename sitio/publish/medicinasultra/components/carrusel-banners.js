Vue.component('vue-carrusel-banners', {
    // Variables que contienen los valores que necesitamos para nuestro div declarado en incio.php
    props: 
    {
        idCarrusel: { type: [String, Number], required: true },
        tipo: { type: String, default: 'banner' },
        slideHeight: { type: String, default: '100%' },
        slideWidth: {type: String, default: '100%' },
        maxWidth: {type: String, default: '100%' }
    },

    template: `
        <!-- Carrusel de banners: contenedor principal y área de deslizamiento (ver main.css)-->
        <div class="banner-carousel" v-if="banners.length > 0" @mouseenter="hovered = true" @mouseleave="hovered = false" :style="{ width: maxWidth, height: slideHeight }" style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <div class="slide-container slide-wrapper" :style="{ height: '100%', width: slideWidth, overflow: 'hidden' }">
                <div class="slides-track" :style="{ transform: 'translateX(-' + currentIndex * 100 + '%)', height: '100%' }">
                    <div class="slide" v-for="(banner, index) in banners" :key="index" :style="{ height: '100%' }">
                        <div v-if="banner.MENSAJE && currentIndex === index" :class="getTextOverlayClass()" @click="redirectToLink(banner.LINK_URL)" style="cursor: pointer;">
                            {{ banner.MENSAJE }}
                        </div>
                        <img :src="getImageUrl(banner)" @click="redirectToLink(banner.LINK_URL)" class="slide-image" :class="{ 'hover-scale': hovered && currentIndex === index }" style="cursor: pointer; width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
            <!-- Controles del carrusel (solo se muestran si hay más de una imagen) -->
            <div class="carousel-controls" style="text-align: center; margin-top: 10px;" :style="{ width: slideWidth }" v-if="banners.length > 1">
                <button @click="prevSlide" class="carousel-button">‹</button>
                <span v-for="(banner, index) in banners" @click="goToSlide(index)" :class="{'active': currentIndex === index}" class="carousel-indicator"></span>
                <button @click="nextSlide" class="carousel-button">›</button>
            </div>
        </div>
        <div v-else class="no-banners">
            No hay banners disponibles
        </div>
    `,
    // Estructura del vue montado en index.php
    data() 
    {
        return {
        banners: [],
        currentIndex: 0,
        interval: null,
        hovered: false,
        rutaBaseImagenes: global_public_repo + "/", // Variable global que construye la URL a public
        valid_thumbnails: {} // Almacena URLs válidas por ID de video
        };
    },
    
    watch: 
    {
        idCarrusel: 
        {
            immediate: true,
            handler(newVal) 
            {
                if (newVal) 
                {
                    this.getBanners();
                }
            }
        }
    },

    beforeDestroy() 
    {
        clearInterval(this.interval);
    },

    methods: 
    {
        async getBanners() 
        {
            try 
            {
                const response = await axios.get(`${global_apiserver}/public/website/get_carrusel_banners_by_carrusel_id/${this.idCarrusel}`,
                {
                    headers: 
                    {
                        token: global_token // Aquí enviamos el token en header
                    }
                });
                if (response.data.response === "success") 
                {
                    this.banners = response.data.data;
                    if (this.banners.length > 0) this.startAutoSlide();
                } 
                else 
                {
                    console.error("Error:", response.data.message);
                }
            } 
            catch (error) 
            {
                console.error("Error en banners:", error);
            }
        },

        startAutoSlide() 
        {
            if (this.interval) clearInterval(this.interval);
            this.interval = setInterval(() => 
            {
                this.nextSlide();
            }, 5000);
        },
        
        nextSlide() 
        {
            this.currentIndex = (this.currentIndex + 1) % this.banners.length;
        },

        prevSlide() 
        {
            this.currentIndex = (this.currentIndex - 1 + this.banners.length) % this.banners.length;
        },

        goToSlide(index)
        {
            this.currentIndex = index;
        },

        redirectToLink(linkUrl) 
        {
            if (linkUrl) window.location.href = linkUrl;
        },
        
        getImageUrl(banner) 
        {
            const url = banner.IMAGEN || '';
            
            const esYoutube = (url) =>
            {
                const regex = /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\//;
                return regex.test(url);
            };

            const obtenerIdYoutube = (url) => 
            {
                const regex = /(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([\w\-]{11})/;
                const match = url.match(regex);
                return match ? match[1] : null;
            };

            if (esYoutube(url)) 
            {
                const id = obtenerIdYoutube(url);
                if (!id) return url;

                // Si ya se ha determinado una miniatura válida, usarla
                if (this.valid_thumbnails[id]) 
                {
                    return this.valid_thumbnails[id];
                }
                // Inicia con la de mayor resolución
                const resolutions = ['maxresdefault', 'sddefault', 'hqdefault', 'mqdefault', 'default'];
                let i = 0;

                const tryNext = () => 
                {
                    if (i >= resolutions.length) return;

                    const thumbUrl = `https://img.youtube.com/vi/${id}/${resolutions[i]}.jpg`;
                    const img = new Image();
                    img.onload = () => 
                    {
                        if (img.width > 120) 
                        {
                            // YouTube usa una imagen genérica 120px cuando no existe la resolución
                            this.$set(this.valid_thumbnails, id, thumbUrl);
                        } 
                        else 
                        {
                            i++;
                            tryNext();
                        }
                    };
                    img.onerror = () => 
                    {
                        i++;
                        tryNext();
                    };
                    img.src = thumbUrl;
                };
                tryNext();
                // Devuelve temporalmente la de mayor calidad mientras prueba las otras
                return `https://img.youtube.com/vi/${id}/maxresdefault.jpg`;
            }
            // Si url es ruta absoluta (http/https)
            if (url.startsWith('http://') || url.startsWith('https://')) 
            {
                return url;
            }
            // Si url es solo nombre de archivo, usar ruta base
            return this.rutaBaseImagenes + url;
            // rutaBaseImagenes = Variable global que apunta a public
            // url = Nombre de la imagen
        },

        getTextOverlayClass() 
        {
            return this.tipo === 'producto' ? 'product-text-overlay' : 'banner-text-overlay';
        }
    }
});