axios.defaults.headers.common['token'] = global_token;

let app_inicio = new Vue({
    el: '#vue-inicio-productos',
    data:
    {
        productos_nuevos: [],
        limite_productos: 10,
        cargando: true
    },
    mounted: async function()
    {
        await this.obtener_productos_nuevos();
    },
    methods:
    {
        obtener_productos_nuevos: async function()
        {
            this.cargando = true;

            try {
                let response = await axios.get(`${global_apiserver}/public/nodum/productos/nuevos/?limite=${this.limite_productos}`);

                if(response.data.response == "success")
                {
                    this.productos_nuevos = response.data.data;

                    // Inicializar el carrusel después de que Vue renderice los productos
                    this.$nextTick(() => {
                        // Esperamos un poco más para asegurar que el DOM esté completamente renderizado
                        setTimeout(() => {
                            this.inicializarCarrusel();
                        }, 200);
                    });
                }
                else
                {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            } catch (error) {
                console.error('Error al cargar productos:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error de conexión',
                    html: 'No se pudieron cargar los productos. Por favor, intenta de nuevo.'
                });
            }

            this.cargando = false;
        },

        inicializarCarrusel: function()
        {
            const $carousel = $('#libros .products');

            // Verificar que el contenedor exista y tenga productos
            if (!$carousel.length || this.productos_nuevos.length === 0) {
                console.log('No se puede inicializar el carrusel: contenedor no existe o no hay productos');
                return;
            }

            // Destruir cualquier instancia previa de Slick
            if ($carousel.hasClass('slick-initialized')) {
                try {
                    $carousel.slick('unslick');
                } catch (e) {
                    console.warn('Error al destruir carrusel anterior:', e);
                }
            }

            // Pequeña pausa para asegurar que el DOM esté limpio
            setTimeout(() => {
                try {
                    // Inicializar el carrusel con configuración infinita
                    $carousel.slick({
                        infinite: true,
                        autoplay: true,
                        autoplaySpeed: 3000,
                        speed: 800,
                        slidesToShow: 5,
                        slidesToScroll: 1,
                        arrows: true,
                        dots: false,
                        lazyLoad: 'ondemand',
                        prevArrow: '<button type="button" class="slick-prev u-slick__arrow u-slick__arrow-centered--y ml-lg-n10"><i class="fas fa-chevron-left u-slick__arrow-inner u-slick__arrow-inner--left"></i></button>',
                        nextArrow: '<button type="button" class="slick-next u-slick__arrow u-slick__arrow-centered--y mr-lg-n10"><i class="fas fa-chevron-right u-slick__arrow-inner u-slick__arrow-inner--right"></i></button>',
                        responsive: [
                            {
                                breakpoint: 1500,
                                settings: {
                                    slidesToShow: 4,
                                    infinite: true
                                }
                            },
                            {
                                breakpoint: 1199,
                                settings: {
                                    slidesToShow: 3,
                                    infinite: true
                                }
                            },
                            {
                                breakpoint: 992,
                                settings: {
                                    slidesToShow: 2,
                                    infinite: true
                                }
                            },
                            {
                                breakpoint: 768,
                                settings: {
                                    slidesToShow: 1,
                                    infinite: true,
                                    arrows: false,
                                    dots: true
                                }
                            },
                            {
                                breakpoint: 554,
                                settings: {
                                    slidesToShow: 1,
                                    infinite: true,
                                    arrows: false,
                                    dots: true
                                }
                            }
                        ]
                    });

                    console.log('Carrusel inicializado correctamente');
                } catch (e) {
                    console.error('Error al inicializar el carrusel:', e);
                }
            }, 50);
        },
        
        ruta_a_imagen: function(nombre_imagen)
        {
            if(!nombre_imagen) return './assets/images/no-image.png';
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },
        
        agregar_carrito: async function(producto)
        {
            let response;
            if(GLOBAL_ID == '')
            {
                window.location = "./login";
            }
            else
            {
                response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${GLOBAL_ID}`, producto);
                
                if(response.data.response == "success")
                {
                    Swal.fire({
                        title: "Producto agregado",
                        text: "Su producto se agregó a su carrito",
                        icon: "success",
                        timer: 1500
                    });
                }
                else
                {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            }
        },
        
        formato_precio: function(precio)
        {
            return parseFloat(precio).toFixed(2);
        }
    }
});

