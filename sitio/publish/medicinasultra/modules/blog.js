axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#main-content',
    data: {
        blog: [],
        categorias: [],
        categoriaSeleccionada: ''
    },
    mounted: async function () {
        await this.load_blogs();
    },
    methods: {
        getImageForCard: function(imagenS, imagenM, imagen) 
        {
            // Prioridad: pequeña > mediana > grande
            let selectedImage = null;
            
            if (imagenS && imagenS.trim() !== '') 
            {
                selectedImage = imagenS;
            } 
            else if (imagenM && imagenM.trim() !== '') 
            {
                selectedImage = imagenM;
            } 
            else if (imagen && imagen.trim() !== '') 
            {
                selectedImage = imagen;
            }
            
            if (selectedImage) 
            {
                // Si la imagen ya incluye el dominio completo, usarla tal como está
                if (selectedImage.startsWith('http://') || selectedImage.startsWith('https://')) 
                {
                    return selectedImage;
                }
                
                // USAR LA URL CORRECTA DEL REPOSITORIO
                return global_reposerver + "/public/" + selectedImage;
            }
            
            return null;
        },

        load_blogs: async function () {
            let response = await axios.get(global_apiserver + '/public/blog/articulos/');
            if (response.data.response === "success") 
            {
                let articulos = response.data.data || [];
                let array = Object.values(articulos);
                this.blog = array.map(blog => ({
                    id: blog.ID,
                    titulo: blog.TITULO_ARTICULO,
                    fecha: blog.FECHA_PUBLICACION,
                    autor: blog.AUTOR_ARTICULO,
                    imagen: this.getImageForCard(blog.IMAGEN_S, blog.IMAGEN_M, blog.IMAGEN),
                    categoria: blog.CATEGORIA,
                    resumen: blog.RESUMEN
                }));

                
            }
        },

        filtrarPorCategoria: function(categoria) 
        {
            this.categoriaSeleccionada = categoria;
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

        verDetallesArticulo: function(id) 
        {
            window.location.href = 'blog_detalles/' + id;
        },

        recortarTexto: function(texto, max) 
        {
            if (!texto) return '';
            return texto.length > max ? texto.substring(0, max) + '...' : texto;
        },

        // Método para obtener blogs por categoría
        getBlogsByCategory: function(categoria) 
        {
            return this.blog.filter(blog => blog.categoria === categoria);
        },

        // Métodos para manejo de imágenes
        handleImageError: function(event) 
        {
            // Ocultar imagen y mostrar placeholder
            event.target.style.display = 'none';
            const placeholder = event.target.parentNode.querySelector('.image-placeholder');
            if (placeholder) {
                placeholder.style.display = 'flex';
            }
        },

        handleImageLoad: function(event) 
        {
            // Imagen cargada correctamente
            event.target.style.display = 'block';
            const placeholder = event.target.parentNode.querySelector('.image-placeholder');
            if (placeholder) {
                placeholder.style.display = 'none';
            }
        },

        // Verificar si una imagen tiene URL válida
        hasValidImage: function(blog) 
        {
            return blog.imagen && blog.imagen !== null && blog.imagen.trim() !== '';
        }
    },
    computed: {
        categoriasUnicas: function() 
        {
            const categorias = this.blog
                .map(blog => blog.categoria)
                .filter(categoria => categoria && categoria.trim() !== '')
                .filter((categoria, index, array) => array.indexOf(categoria) === index);
            
            return categorias.sort();
        },

        blogFiltrado: function() 
        {
            if (!this.categoriaSeleccionada || this.categoriaSeleccionada === '') {
                return this.blog;
            }
            
            const filtrados = this.blog.filter(blog => {
                return blog.categoria === this.categoriaSeleccionada;
            });
            
            return filtrados;
        }
    }
});