axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#blog_detalles',
    data: {
        articulo: {},
        secciones: [],
        loading: true,
        error: null,
        pollInterval: null,
        lastUpdate: null,
        isFirstLoad: true,
        animacionesListas: false,
    },
    mounted: async function() {
        // bloquear_pagina('#000', 0.2, 'Por favor, espere...');
        this.animacionesListas = false;
        await this.load_articulo();
        await this.load_secciones();
        if (typeof WOW !== 'undefined') {
            new WOW().init();
        }
        this.animacionesListas = true;
        // desbloquear_pagina();
    },
    methods: {
        load_articulo: async function() {
            const articuloId = global_id_blog;
            if (!articuloId) 
            {
                this.error = "ID de artículo no encontrado";
                this.loading = false;
                return;
            }

            let response = await axios.get(global_apiserver + '/public/blog/articulo/?articulo=' + articuloId);
            if (response.data.response === "success") 
            {
                this.articulo = response.data.data;
                this.loading = false;
                document.title = this.articulo.TITULO_ARTICULO || 'Blog';
            } 
            else 
            {
                this.error = "No se pudo cargar el artículo.";
                this.loading = false;
            }
        },

        load_secciones: async function() {
            const articuloId = global_id_blog;
            if (!articuloId) return;

            let response = await axios.get(global_apiserver + '/public/blog/articulo/secciones/?articulo=' + articuloId);
            if (response.data.response === "success") 
            {
                const newSecciones = response.data.data;
                const hasRealChanges = this.hasContentChanges(this.secciones, newSecciones);
                if (hasRealChanges || this.isFirstLoad) {
                    this.secciones = newSecciones.map(sec => {
                        if (sec.TIPO === 'imagen' && typeof sec.VALUE === 'string') {
                            try { 
                                if (sec.VALUE && sec.VALUE.trim() !== '') {
                                    sec.VALUE = JSON.parse(sec.VALUE);
                                }
                            } catch(e) {
                                sec.VALUE = {
                                    imagen: '',
                                    imagen_medium: '',
                                    imagen_small: '',
                                    texto: '',
                                    alt: '',
                                    link: '',
                                    autor: ''
                                };
                            }
                        }
                        return sec;
                    });
                    this.lastUpdate = new Date();
                    this.isFirstLoad = false;
                }
                else
                {
                    this.secciones = [];
                    this.error = "No se pudo cargar las secciones.";
                    this.loading = false;
                }
            }
        },

        // Método mejorado para detectar cambios reales
        hasContentChanges: function(oldSecciones, newSecciones) {
            // Si el número de secciones cambió
            if (oldSecciones.length !== newSecciones.length) {
                return true;
            }
            
            // Comparar cada sección por cambios de contenido real
            for (let i = 0; i < oldSecciones.length; i++) {
                const oldSec = oldSecciones[i];
                const newSec = newSecciones[i];
                
                // Si cambió el ID o el tipo
                if (oldSec.ID !== newSec.ID || oldSec.TIPO !== newSec.TIPO) {
                    return true;
                }
                
                // Si cambió el contenido (VALUE)
                if (oldSec.VALUE !== newSec.VALUE) {
                    return true;
                }
                
                // Si cambió el orden
                if (oldSec.ORDEN !== newSec.ORDEN) {
                    return true;
                }
            }
            
            return false;
        },
        // Fallback inteligente para imágenes: grande > mediana > pequeña > default
        getImageUrl: function(imagen) {
            if (imagen && imagen.trim() !== '') {
                // Si la imagen ya incluye el dominio, usarla tal como está
                if (imagen.startsWith('http')) {
                    return imagen;
                }
                // Si no, construir la URL completa
                return global_reposerver + "/public/" + imagen;
            }
            return "assets/img/blog/default.jpg";
        },

        getImageForSection: function(imagen, imagenM, imagenS) {
            // Prioridad: grande > mediana > pequeña > default
            if (imagen && imagen.trim() !== '') {
                return this.getImageUrl(imagen);
            } else if (imagenM && imagenM.trim() !== '') {
                return this.getImageUrl(imagenM);
            } else if (imagenS && imagenS.trim() !== '') {
                return this.getImageUrl(imagenS);
            } else {
                return "assets/img/blog/default.jpg";
            }
        },

        // Transforma cualquier link de YouTube a formato embed
        getYoutubeEmbed: function(url) {
            if (!url || url.trim() === '') return '';
            
            // Si ya es un embed, devolverlo
            if (url.includes('youtube.com/embed/')) return url;
            
            // Limpiar parámetros adicionales como &ab_channel=
            let cleanUrl = url.split('&ab_channel=')[0];
            
            // Extraer ID del video de diferentes formatos
            let videoId = null;
            
            // youtube.com/watch?v=ID
            let match = cleanUrl.match(/(?:youtube\.com\/watch\?v=)([A-Za-z0-9_\-]+)/);
            if (match) videoId = match[1];
            
            // youtu.be/ID
            if (!videoId) {
                match = cleanUrl.match(/(?:youtu\.be\/)([A-Za-z0-9_\-]+)/);
                if (match) videoId = match[1];
            }
            
            // youtube.com/shorts/ID
            if (!videoId) {
                match = cleanUrl.match(/(?:youtube\.com\/shorts\/)([A-Za-z0-9_\-]+)/);
                if (match) videoId = match[1];
            }
            
            if (videoId) {
                return 'https://www.youtube.com/embed/' + videoId;
            }
            
            // Si no se puede extraer, devolver la URL original
            return cleanUrl;
        },

        formatDate: function(dateString) 
        {
            if (!dateString) return '';
            // Si el formato es YYYY-MM-DD
            const parts = dateString.split('-');
            if (parts.length === 3) {
                // Mes en JS es 0-indexado
                const date = new Date(parts[0], parts[1] - 1, parts[2]);
                return date.toLocaleDateString('es-ES', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            }
            // Fallback para otros formatos
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        },
    }
});