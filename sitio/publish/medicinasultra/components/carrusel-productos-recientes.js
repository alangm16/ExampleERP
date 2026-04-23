Vue.component('vue-carrusel-productos-nuevos', {
    template: `
        <div :id="'vue-carrusel-' + idCarrusel" 
            class="carousel-5-items-container"
            :class="[
                'carousel-items-' + itemsPerView,
                { 'carousel-few-items': lista_productos.length <= itemsPerView }
            ]"
            :data-count="lista_productos.length"
            :style="{ '--items-per-view': itemsPerView }"
            @mouseenter="pauseAutoScroll"
            @mouseleave="resumeAutoScroll"
            v-if="lista_productos.length > 0">

            <div class="carousel-5-items-wrapper">
                <div class="carousel-5-items-track" 
                    :class="{ 'carousel-5-items-track-transition': isTransitioning }"
                    :style="{ '--translate-x': translateX + '%' }">
                    <div class="carousel-5-item"
                        v-for="(producto, index) in lista_productos"
                        :key="producto.ID">
                        <img
                            v-if="producto.IMAGEN && producto.EXISTE_IMAGEN"
                            :src="ruta_a_imagen(producto.IMAGEN, index)"
                            class="carousel-5-item-img"
                            alt=""
                        >
                        <img
                            v-else
                            :src="noImageUrl"
                            class="carousel-5-item-img"
                            alt=""
                        >
                        <h4 class="carousel-5-item-title" :title="producto.NOMBRE_PRODUCTO">
                            {{ truncar_nombre(producto.NOMBRE_PRODUCTO) }}
                        </h4>
                    </div>
                </div>
            </div>

            <button 
                class="carousel-5-control-btn carousel-5-control-prev"
                @click="slideLeft">
                <span>‹</span>
            </button>
            <button 
                class="carousel-5-control-btn carousel-5-control-next"
                @click="slideRight">
                <span>›</span>
            </button>
        </div>
    `,
    props: {
        idCarrusel: {
            type: String,
            default: 'productosnuevos'
        },
        cantidad: {
            type: Number,
            default: 10
        },
        slideWidth: {
            type: String,
            default: 'auto'
        },
        usuario: {
            type: String,
            default: ''
        },
        noImageUrl: {
            type: String,
            default: './assets/img/no-image/no-image-available.png'
        }
    },
    data() {
        return {
            lista_productos: [],
            usuario_iniciado: true,
            currentIndex: 0,
            itemsPerView: 5,
            autoScrollInterval: null,
            isPaused: false,
            isTransitioning: true,
            windowWidth: 0
        }
    },
    computed: {
        translateX() {
            return -(this.currentIndex * (100 / this.itemsPerView));
        }
    },
    mounted() {
        this.updateItemsPerView();
        window.addEventListener('resize', this.handleResize);
        this.get_productos();
    },
    beforeDestroy() {
        window.removeEventListener('resize', this.handleResize);
        this.stopAutoScroll();
    },
    methods: {
        handleResize() {
            this.updateItemsPerView();
        },

        updateItemsPerView() {
            this.windowWidth = window.innerWidth;
            if(this.windowWidth < 576) {
                this.itemsPerView = 1;
            }
            else if(this.windowWidth < 768) {
                this.itemsPerView = 2;
            }
            else if(this.windowWidth < 992) {
                this.itemsPerView = 3;
            }
            else if(this.windowWidth < 1200) {
                this.itemsPerView = 4;
            }
            else {
                this.itemsPerView = 5;
            }
            if(this.currentIndex > 0) {
                this.currentIndex = Math.min(this.currentIndex, Math.max(0, this.lista_productos.length - this.itemsPerView));
            }
        },

        get_productos: async function() {
            let response = await axios.get(global_apiserver + `/public/nodum/cliente/inicio/productosnuevos/?email=${this.usuario}`);

            if(response.data.response == "success") {
                const result = [];
                
                for (const p of response.data.data) {
                    if (p.IMAGEN) {
                        result.push({ ...p, EXISTE_IMAGEN: false });
                        if (result.length === this.cantidad) break;
                    }
                }

                this.lista_productos = result;
                this.lista_productos.forEach((p, i) => { this.verificar_imagen(p.IMAGEN, i); });


                if(usuario == "") {
                    this.usuario_iniciado = false;
                }

                this.updateItemsPerView();
                if(this.lista_productos.length > this.itemsPerView) {
                    this.startAutoScroll();
                }
            }
            else {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
            }
        },

        slideLeft() {
            if(this.lista_productos.length <= this.itemsPerView) {
                return;
            }
            this.isTransitioning = true;
            this.$nextTick(() => {
                if(this.currentIndex > 0) {
                    this.currentIndex--;
                }
                else {
                    this.currentIndex = this.lista_productos.length - this.itemsPerView;
                }
            });
        },

        slideRight() {
            if(this.lista_productos.length <= this.itemsPerView) {
                return;
            }
            this.isTransitioning = true;
            this.$nextTick(() => {
                const maxIndex = this.lista_productos.length - this.itemsPerView;
                if(this.currentIndex < maxIndex) {
                    this.currentIndex++;
                }
                else {
                    this.currentIndex = 0;
                }
            });
        },

        startAutoScroll() {
            this.stopAutoScroll();
            this.autoScrollInterval = setInterval(() => {
                if(!this.isPaused && this.lista_productos.length > this.itemsPerView) {
                    this.slideRight();
                }
            }, 3000);
        },

        stopAutoScroll() {
            if(this.autoScrollInterval) {
                clearInterval(this.autoScrollInterval);
                this.autoScrollInterval = null;
            }
        },

        pauseAutoScroll() {
            this.isPaused = true;
        },

        resumeAutoScroll() {
            this.isPaused = false;
        },
        
        verificar_imagen: async function(nombre_imagen, _index_producto) {
            if(!nombre_imagen || _index_producto === undefined) {
                if(_index_producto !== undefined && this.lista_productos[_index_producto]) {
                    this.lista_productos[_index_producto].EXISTE_IMAGEN = false;
                }
                return;
            }
            let url = global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
            try {
                const response = await fetch(url, { method: "HEAD" });
                if(_index_producto < this.lista_productos.length) {
                    this.lista_productos[_index_producto].EXISTE_IMAGEN = response.ok;
                }
            } catch (error) {
                if(_index_producto < this.lista_productos.length) {
                    this.lista_productos[_index_producto].EXISTE_IMAGEN = false;
                }
            }
        },

        ruta_a_imagen(nombre_imagen, _index_producto) {
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },

        truncar_nombre(nombre) {
            if(!nombre || typeof nombre !== 'string') {
                return '';
            }
            const max_longitud = 35;
            if(nombre.length <= max_longitud) {
                return nombre;
            }
            return nombre.substring(0, max_longitud).trim() + '...';
        }
    }
});
