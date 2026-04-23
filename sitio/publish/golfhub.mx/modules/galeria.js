axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['reposerver'] = global_public_repo;

var app = new Vue({
    el: '#galeria-vue',
    data() {
        return {
            global_apiserver,
            global_public_repo,
            totalImagenes: [],
            imagenesMostradas: [],
            observerInitialized: false,
			ArraydataCategorias: [],
            categoriaSeleccionada: null,
        };
    },
    computed: {
        imagenesMostradasComputed: function () {
            // Devuelve las imágenes que se deben mostrar en la galería.
            return this.imagenesMostradas;
        },
    },
    mounted() {
        setTimeout(() => {
            this.initObserver();
            this.init();
            this.obtener_categorias();
        }, 500);
    },
    methods: {
        initObserver(){
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1,
            };
    
            const observer = new IntersectionObserver(this.handleIntersection, observerOptions);
            const endOfGalleryElement = document.getElementById('footer');
            observer.observe(endOfGalleryElement);

            this.observerInitialized = true;

        },
        handleIntersection(entries) {
            if (!this.observerInitialized) {
                return;
            }

            entries.forEach(entry => {
                if (entry.isIntersecting) {
                        this.cargarMasImagenes();
                }
            });
        },
        cargarMasImagenes() {
            if (this.imagenesMostradas.length < this.totalImagenes.length) {
                setTimeout(() => {
                // Obtener las siguientes 6 imágenes
                const imagenesNuevas = this.totalImagenes.slice(this.imagenesMostradas.length, this.imagenesMostradas.length + 6);
                // Agregar las nuevas imágenes al arreglo
                this.imagenesMostradas.push(...imagenesNuevas);
                console.log(this.imagenesMostradas);
                }, 500);
            } else {
                console.log("Ya no hay más imágenes para cargar");
            }
        },
        filtrarImagenes() {
            if (this.categoriaSeleccionada !== null) {
                axios.get(`${this.global_apiserver}/public/website/buscar_fotos/?busqueda=${this.categoriaSeleccionada}`)
                    .then(response => {
                        // Procesar la respuesta y actualizar las imágenes mostradas
                        //console.log(response.data);
                        this.totalImagenes = response.data;
                        this.imagenesMostradas = this.totalImagenes.slice(0, 6);
                        //console.log(this.totalImagenes);
                    })
                    .catch(error => {
                        console.error('Error al obtener las imágenes:', error);
                    });
            } else {
                console.log("Debe seleccionar una categoría");
            }
        },
        quitarFiltro() {
            this.categoriaSeleccionada = null;
            this.init(); // Llamar al método de init para volver a cargar todas las imágenes
        },
        init: function () {
            axios.get(`${this.global_apiserver}/public/website/buscar_fotos/?busqueda=0`)
                .then(response => {
                    this.totalImagenes = response.data;
                    this.imagenesMostradas = this.totalImagenes.slice(0, 6);
                    console.log(this.totalImagenes)
                })
                .catch(error => {
                    console.error('Error al obtener las imágenes:'+ error);
                });
        },
        obtener_categorias: function () {
            axios
            .get(global_apiserver + "/public/website/menu/categorias/")
            .then(response => {
                this.ArraydataCategorias = response.data;
            })
            .catch(error => {
                console.log(error);
            })
        },
    },
});