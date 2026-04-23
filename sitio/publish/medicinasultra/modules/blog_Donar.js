axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#main-content',
    data: {
        secciones: [],
        loading: true,
        error: null,
        paginaId: '183',
        seccion_name: 'Donativos'
    },

    mounted: async function() {
        await this.load_secciones();
    },

    methods: {
        load_secciones: function() {
            axios
                .get(`${global_apiserver}/public/website/`)
                .then(response => {
                    if(response.data.response === "error") {
                        console.error('Error en respuesta:', response.data.message);
                        this.error = response.data.message;
                        this.loading = false;
                        return;
                    }
                    
                    console.log('Datos recibidos:', response.data.data);
                    this.secciones = response.data.data || [];
                    this.actualizar_elementos_existentes();
                    this.loading = false;
                })
                .catch(error => {
                    console.error('Error en petición:', error);
                    this.error = 'Error al cargar las secciones';
                    this.loading = false;
                });
        },

        actualizar_elementos_existentes: function() {
            console.log('Actualizando elementos existentes...');
            
            // Si secciones es un array
            if(Array.isArray(this.secciones)) {
                this.secciones.forEach((seccion) => {
                    this.actualizar_elemento_por_key(seccion);
                });
            } else {
                // Si secciones es un objeto agrupado
                Object.keys(this.secciones).forEach(grupoKey => {
                    const grupo = this.secciones[grupoKey];
                    if(Array.isArray(grupo)) {
                        grupo.forEach(seccion => {
                            this.actualizar_elemento_por_key(seccion);
                        });
                    }
                });
            }
        },

        actualizar_elemento_por_key: function(seccion) {
            if(!seccion.KEY || !seccion.VALOR || seccion.VALOR.trim() === '') {
                console.log('Sección vacía o sin KEY:', seccion);
                return;
            }

            // Buscar el elemento por su ID (que debe coincidir con la KEY)
            const elemento = document.getElementById(seccion.KEY);
            
            if (elemento) {
                let contenido = seccion.VALOR;
                
                // Para imágenes
                if (seccion.KEY.includes('imagen') && elemento.tagName === 'IMG') {
                    if (contenido.startsWith('http')) {
                        elemento.src = contenido;
                    } else {
                        elemento.src = global_reposerver + "/public/" + contenido;
                    }
                    console.log('✅ Imagen actualizada:', seccion.KEY);
                    return;
                }
                
                // Para contenido HTML/texto
                if (this.es_html(contenido) || seccion.TIPO === 'html') {
                    contenido = this.decodificar_html(contenido);
                    elemento.innerHTML = contenido;
                } else {
                    elemento.textContent = contenido;
                }
                
                console.log('✅ Elemento actualizado:', seccion.KEY, '→', contenido.substring(0, 50) + '...');
            } else {
                console.log('❌ Elemento no encontrado para KEY:', seccion.KEY);
                // Crear dinámicamente solo si no existe en el HTML
                this.crear_elemento_dinamico(seccion);
            }
        },

        crear_elemento_dinamico: function(seccion) {
            // Solo crear elementos dinámicos para KEYs que no están en el HTML fijo
            const container = document.getElementById('contenido-dinamico');
            if (!container) {
                console.log('❌ Contenedor dinámico no encontrado');
                return;
            }
            
            const div = document.createElement('div');
            div.className = 'seccion-dinamica mb-4';
            div.setAttribute('data-key', seccion.KEY);
            
            let contenido = seccion.VALOR;
            
            // Aplicar el mismo sistema de detección que tenías
            const key = seccion.KEY ? seccion.KEY.toLowerCase() : '';
            
            if(seccion.TIPO === 'html' || this.es_html(contenido)) {
                contenido = this.decodificar_html(contenido);
                div.className += ' section-html-container';
                div.innerHTML = contenido;
            }
            else if(this.es_imagen(contenido)) {
                div.className += ' section-image-container';
                const img_src = contenido.startsWith('http') ? contenido : global_reposerver + "/public/" + contenido;
                div.innerHTML = `<img src="${img_src}" alt="Imagen" class="section-image" style="max-width: 100%; height: auto;" />`;
            }
            else if(this.es_video(contenido)) {
                div.className += ' section-video-container';
                div.innerHTML = `<div class="video-wrapper" style="position: relative; width: 100%; height: 0; padding-bottom: 56.25%;">
                    <iframe src="${contenido}" frameborder="0" allowfullscreen style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></iframe>
                </div>`;
            }
            else if(key.includes('titulo') || key.includes('title')) {
                div.className += ' section-title-container';
                div.innerHTML = `<h1 class="main-title" style="text-align: center; margin: 20px 0;">${contenido}</h1>`;
            }
            else if(key.includes('subtitulo') || key.includes('subtitle')) {
                div.className += ' section-subtitle-container';
                div.innerHTML = `<h2 class="section-subtitle" style="text-align: center; margin: 15px 0;">${contenido}</h2>`;
            }
            else if(key.includes('boton') || key.includes('button')) {
                div.className += ' section-button-container';
                div.innerHTML = `<div style="text-align: center; margin: 20px 0;">
                    <button class="btn btn-primary section-button" style="padding: 10px 20px; font-size: 16px;">${contenido}</button>
                </div>`;
            }
            else {
                div.className += ' section-text-container';
                div.innerHTML = `<div class="section-content" style="margin: 15px 0; line-height: 1.6;">${contenido}</div>`;
            }
            
            container.appendChild(div);
            console.log('✅ Sección dinámica creada:', seccion.KEY);
        },

        es_imagen: function(valor) {
            const extensiones_imagen = /\.(jpg|jpeg|png|gif|webp|svg)$/i;
            return extensiones_imagen.test(valor) || valor.includes('image') || valor.includes('img');
        },

        es_video: function(valor) {
            return valor.includes('youtube.com') ||
                valor.includes('youtu.be') ||
                valor.includes('vimeo.com') ||
                valor.includes('embed') ||
                valor.includes('iframe');
        },

        es_html: function(valor) {
            return valor.includes('<') && valor.includes('>');
        },

        decodificar_html: function(html) {
            const textarea = document.createElement('textarea');
            textarea.innerHTML = html;
            return textarea.value;
        }
    }
});