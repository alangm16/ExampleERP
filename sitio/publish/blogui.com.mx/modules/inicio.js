axios.defaults.headers.common['token'] = global_token; // for all requests



let app = new Vue({
    el: '#vue-app',
    props:['id-user'],
    data: {
        mostrarModalGlobal: false,
        enlaceCompartir: "",
        privacidadArticuloActual: 0,
        urlTokenArticuloActual: null,
        articulos: [],
        mensajeNoSiguePerfiles: '',
        mensajeSinArticulos: '',
        articulosPopup: [],
        visibility: 1,
        showPopup: false,
        selectedAuthor: 0,
        usuario: {
            seguido: false,
            INSIGNIA: '0'
        },
        categorias: [],
        categoria: -2,
        color: "",
        articulosLectura: [], // Añade esta propiedad
        refRel: '',
        currentPage: 0, //primeros articulos de vista % de lectura
        itemsPerPage: 4, //numero de articulos por vista
        fotos_perfil:[],

        // Propiedades para paginación real
        paginaActual: 1,
        articulosPorPagina: 10,
        cargandoMasArticulos: false,
        hayMasArticulos: true,
        articulosMostrados: new Set(), // Para evitar duplicados en "Para ti"

        // Nuevas propiedades para modales de likes
        showModalLikes: false,
        likesUsers: [],
        loadingLikesUsers: false,
        showFullLikesModal: false,
        allLikesUsers: [],
        loadingAllLikesUsers: false,
        totalLikesCount: 0,
        modalPosition: 'below',
        currentArticleId: null,
        scrollListenerActive: false,
        scrollHandler: null,
        global_reposerver: global_reposerver,
        mostrarModalGruposLectura: false,
        gruposLectura: [],
        gruposLecturaLoading: false,
        gruposLecturaLoaded: false,
        gruposLecturaError: '',
        buscarGruposLectura: '',

        //Adiciones
        idUsuario: null,
        articuloActual: null,
        totalSeguidores: 0,
        usuarioId: null,
        articulo: Object,
        isMobile: window.innerWidth <= 1023 ? 1 : 0,
        tagActivo: null,  
        articulosOriginales: [], //backup
        filtrandoPorTag: false,
        filtrandoPorCategoria: false,
        categoriaActiva: null,
        categoriaAnterior: -2,
        filtrandoPorBusqueda: false,
        terminoBusqueda: null,
        filtrandoPorExplorar: false,
        mostrarBotonEscribir: false,
        showEpicModal: false,
        epicInfo: {
            videoEmbedVisible: false,
            titulo: "",
            descripcion: "",
            puntosClave: [],
            video: "",
            videoURL: "",
            actualizacionId: null,
            version: ""
        },
        esUsuarioActivo: true,
        showAnnouncementsModal: false,
        announcementsInfo: {
            titulo: "",
            descripcion: "",
            tipos: [],
            urlVideo: "",
            anuncioId: null,
            videoEmbedVisible: false
        },
        articuloIdParaGrupo: null,
        tutorialKey: 'intro_home_v1',
    },  

    mounted: async function () {
        // Verificar si hay sesión antes de hacer la consulta
        if (window.BLOGUI_USER_EMAIL) {
            try {
                const responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                if (responseUser.data.response === "success") {
                    this.esUsuarioActivo = responseUser.data.data.ACTIVO == 1;
                } else {
                    // Si el usuario no se encuentra, probablemente está inactivo
                    this.esUsuarioActivo = false;
                }
            } catch (error) {
                // En caso de error, asumir que el usuario está inactivo
                this.esUsuarioActivo = false;
            }
        } else {
            this.esUsuarioActivo = true; // Si no hay sesión, permitir acceso
        }
        window.addEventListener('resize', this.checkIsMobile);
        window.addEventListener('filtrar-por-tag', (evento) => {
            this.filtrarArticulosPorTag(evento.detail.tag);
        });
    
        // Forzar nueva semilla al cargar la página
        localStorage.setItem('ultima_semilla_para_ti', '0');
        
        this.mostrarModalGlobal = false;
        this.$nextTick(() => {
            const modal = document.getElementById('modal-compartir');
            if (modal) {
                modal.classList.remove('mostrar');
            }
        });
    
        try {
            document.body.classList.add('no-scroll');
    
            const urlParams = new URLSearchParams(window.location.search);
            const tagParam = urlParams.get('tag');
            const busquedaParam = urlParams.get('busqueda');
            const categoriaParam = urlParams.get('categoria');
            const explorarParam = urlParams.get('explorar');
            const noHaySesion = !window.isUserAuthenticated();
    
            // 🔹 Función auxiliar para esperar sesión y cargar lo necesario
            const cargarBase = async (incluirProgreso = false) => {
                if (window.isBloguiSessionReady()) {
                    if (window.isUserAuthenticated()) {
                        const tareas = [this.cargarCategorias()];
                        if (incluirProgreso) tareas.push(this.obtenerProgresoLectura());
                        await Promise.all(tareas);
                    } else {
                        await this.cargarCategorias();
                    }
                } else {
                    window.waitForBloguiSession(async () => {
                        if (window.isUserAuthenticated()) {
                            const tareas = [this.cargarCategorias()];
                            if (incluirProgreso) tareas.push(this.obtenerProgresoLectura());
                            await Promise.all(tareas);
                        } else {
                            await this.cargarCategorias();
                        }
                    });
                }
            };
    
            // ==================================================
            // FLUJO PRINCIPAL
            // ==================================================
    
            if (noHaySesion && (tagParam || categoriaParam || explorarParam)) {
                const loader = document.getElementById('contenido-loader');
                if (loader) {
                    loader.style.opacity = '1';
                    loader.style.visibility = 'visible';
                }
                document.body.classList.add('no-scroll');
                
                const landingPage = document.querySelector('.landing-page');
                const articlesSection = document.getElementById('vue-app');
                if (landingPage) landingPage.classList.add('hide-landing-content');
                if (articlesSection) {
                    articlesSection.style.display = 'block';
                    articlesSection.classList.add('show-articles');
                }
                document.body.classList.add('landing-filtered');
                
                await cargarBase();
                await this.obtenerColoresArticulos();
                
                if (tagParam) {
                    await this.filtrarArticulosPorTag(tagParam);
                } else if (categoriaParam) {
                    await this.articulosCategoria(parseInt(categoriaParam));
                } else if (explorarParam) {
                    this.filtrandoPorExplorar = true;
                    this.filtrandoPorTag = false;
                    this.filtrandoPorCategoria = false;
                    this.filtrandoPorBusqueda = false;
                    await this.cargarArticulos(0, true);
                }
                
                setTimeout(() => {
                    if (loader) {
                        loader.style.opacity = '0';
                        loader.style.visibility = 'hidden';
                    }
                    document.body.classList.remove('no-scroll');
                }, 1000);
            } else if (tagParam) {
                // --- Filtrado por tag ---
                this.filtrandoPorTag = true;
                this.tagActivo = tagParam;
                this.filtrandoPorBusqueda = false;
                this.terminoBusqueda = null;
    
                // Ocultar secciones iniciales
                const titleContainer = document.getElementById('title-container');
                const heroSection = document.getElementById('seccion-contenido');
                if (titleContainer) titleContainer.style.display = 'none';
                if (heroSection) heroSection.style.display = 'none';
    
                await cargarBase(true);
                await this.obtenerColoresArticulos();
                await this.filtrarArticulosPorTag(tagParam);
    
            } else if (busquedaParam) {
                // --- Búsqueda general ---
                this.filtrandoPorBusqueda = true;
                this.terminoBusqueda = busquedaParam;
                this.filtrandoPorTag = false;
                this.tagActivo = null;
    
                await cargarBase(true);
                await this.obtenerColoresArticulos();
                await this.realizarBusquedaGeneral(busquedaParam);
    
            } else if (explorarParam) {
                // --- Explorar (artículos por fecha) ---
                this.filtrandoPorTag = false;
                this.filtrandoPorBusqueda = false;
                this.filtrandoPorExplorar = true;
                this.filtrandoPorCategoria = false;
                
                await cargarBase(true);
                await this.obtenerColoresArticulos();
                await this.cargarArticulos(0, true);
    
            } else {
                // --- Artículos "para ti" ---
                this.filtrandoPorTag = false;
                this.filtrandoPorBusqueda = false;
    
                await cargarBase(true);
                await this.obtenerColoresArticulos();
                await this.cargarArticulos(1);
                await this.verificarActualizacion();
                await this.verificarAnuncios();
            }
    
            // ==================================================
            // 🔹 CONFIG GLOBAL
            // ==================================================
    
            window.compartirRed = this.compartirRed;
            window.copiarEnlace = this.copiarEnlace;
            window.abrirModal = this.abrirModal.bind(this);
            window.cerrarModal = this.cerrarModal.bind(this);
            window.copiarDesdeModal = this.copiarDesdeModal;
            window.compartirRed = this.compartirRed.bind(this);
            window.app = this;
    
            window.addEventListener('beforeunload', () => {
                localStorage.setItem('ultima_semilla_para_ti', '0');
            });
    
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.cerrarModal();
                }
            });
    
            setTimeout(() => {
                const loader = document.getElementById('contenido-loader');
                const vueApp = document.getElementById('vue-app');
                const modal = document.getElementById('modal-compartir');
                document.body.classList.add('no-scroll');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                if (vueApp) {
                    vueApp.classList.remove('hidden-contenido');
                }
                if (modal) {
                    modal.classList.remove('mostrar');
                }
                document.body.classList.remove('no-scroll');
                if (!this.filtrandoPorTag && this.articulos.length > 0) {
                    this.mostrarBotonEscribir = true;
                }
            }, 1000);
    
        } catch (error) {
            console.error('Error al cargar datos:', error);
    
            setTimeout(() => {
                const loader = document.getElementById('contenido-loader');
                document.body.classList.add('no-scroll');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                document.getElementById('vue-app').classList.remove('hidden-contenido');
                document.body.classList.remove('no-scroll');
                if (!this.filtrandoPorTag && this.articulos.length > 0) {
                    this.mostrarBotonEscribir = true;
                }
            }, 500);
        }
    },    
    beforeDestroy() {
        document.getElementById('vue-app').classList.add('hidden-contenido');
        document.body.classList.add('no-scroll');
        const loader = document.getElementById('contenido-loader');     
        if (loader) {
            loader.style.opacity = '1';
            loader.style.visibility = 'visible';
        }
    },
    computed: {
        paginatedArticles() {
            const numArticlesToShow = 10;
            return this.articulosLectura.slice(0, numArticlesToShow);
        },
        totalPages() {
            return Math.ceil(this.articulosLectura.length / this.itemsPerPage);
        },
        // SE OCULTA MOMENTANEAMENTE LA NOTIFICACIÓN DE LOS BLOGIS QUE NO SE TERMINARON DE LEER 
        // oldestArticleInPagination() {
        //     const paginated = this.paginatedArticles;
        //     return paginated.length > 0 ? paginated[paginated.length - 1] : null;
        // },
        articulosIncompletos() {
            return this.paginatedArticles.filter(article => {
                const progressRounded = Math.round(article.PROGRESO_LECTURA);
                return progressRounded > 0 && progressRounded < 100;
            }).sort((a, b) => {
                // Ordenar del mayor progreso al menor
                return Math.round(b.PROGRESO_LECTURA) - Math.round(a.PROGRESO_LECTURA);
            });
        },
        gruposLecturaFiltrados() {
            const base = Array.isArray(this.gruposLectura) ? this.gruposLectura : [];
            const termino = (this.buscarGruposLectura || '').trim().toLowerCase();
            if (!termino) {
                return base;
            }
            return base.filter(grupo => {
                const nombre = (grupo.nombre_grupo || '').toLowerCase();
                const categoria = (grupo.categoria_nombre || '').toLowerCase();
                return nombre.includes(termino) || categoria.includes(termino);
            });
        },

        gruposParaCompartirFiltrados() {
            if (!this.gruposLectura || !this.gruposLectura.length) return [];
            let filtrados = this.gruposLectura;
            if (this.buscarGruposLectura && this.buscarGruposLectura.trim() !== '') {
                const termino = this.buscarGruposLectura.toLowerCase();
                filtrados = filtrados.filter(g => 
                    (g.nombre_grupo || '').toLowerCase().includes(termino)
                );
            }

            return filtrados.filter(grupo => {

                const rol = (grupo.rol_usuario_actual || grupo.rol || grupo.ROL || '').toLowerCase();
                if (['admin', 'administrador', 'creador'].includes(rol)) return true;
                if (grupo.es_admin_actual || grupo.es_admin || grupo.soy_admin) return true;
                const rawPrivilegio = grupo.privilegio_usuario_actual || grupo.privilegio || grupo.PRIVILEGIO || 'Lector';
                const priv = String(rawPrivilegio).toLowerCase().trim();                
                return priv === 'escritor';
            });
        }
    },
    watch: {
        mostrarModalGlobal: function(newVal) {
            this.$nextTick(() => {
                const modal = document.getElementById('modal-compartir');
                if (modal) {
                    if (newVal) {
                        modal.classList.add('mostrar');
                    } else {
                        modal.classList.remove('mostrar');
                        modal.style.display = 'none';
                        modal.style.visibility = 'hidden';
                        modal.style.opacity = '0';
                    }
                }
            });
        },
        oldestArticleInPagination(newArticle) {
            if (newArticle && this.articulosLectura.length > 0) {
                const refRel = ""; 
                const articleUrl = `${refRel}articulo?id=${newArticle.ID_ARTICULO}&edit=false&progreso_lectura=${newArticle.PROGRESO_LECTURA}`;
                
                function truncarTexto(texto, limite) {
                    return texto.length > limite ? texto.substring(0, limite) + "..." : texto;
                }
    
                const tituloTruncado = truncarTexto(newArticle.TITULO, 15);
    
                Swal.fire({
                    title: `Tienes ${this.articulosLectura.length} bloguis sin leer,`,
                    html: `
                        <div id="clickable-toast" style="cursor: pointer;">
                            <p>El más antiguo es: 
                                <span style="color: #ffffff; font-weight: bold; font-size: 14px;">
                                    ${tituloTruncado}
                                </span>
                            </p>
                            <button id="close-toast-btn" 
                                    style="position: absolute; top: 3px; right: 6px; 
                                           background: transparent; border: none; 
                                           font-size: 12px; color: #fff; cursor: pointer;">
                                ✖
                            </button>
                        </div>
                    `,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1000000,
                    timerProgressBar: false,
                    willClose: () => {
                        const toast = document.querySelector('.swal2-toast');
                        if (toast) {
                            toast.classList.add('swal2-hide'); 
                        }
                    },
                    customClass: {
                        popup: 'swal2-toast',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-content',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    didRender: () => {
                        const iconContainer = document.querySelector('.swal2-icon');
                        if (iconContainer) {
                            iconContainer.innerHTML = '<i class="fas fa-bell custom-icon"></i>';
                            iconContainer.classList.remove('swal2-success', 'swal2-info', 'swal2-warning', 'swal2-error');
                        }
    
                        const toast = document.querySelector('.swal2-toast');
                        if (toast) {
                            setTimeout(() => {
                                toast.classList.add('swal2-animate');
                            }, 10);
    
                            // Hace que toda la notificación sea clickeable
                            toast.style.cursor = "pointer";
                            toast.addEventListener("click", () => {
                                window.open(articleUrl, "_blank");
                            });
                        }
    
                        const closeButton = document.getElementById("close-toast-btn");
                        if (closeButton) {
                            closeButton.addEventListener("click", (event) => {
                                event.stopPropagation(); // Evita que al cerrar se abra el link
                                Swal.close();
                            });
                        }
                    }
                });
    
                setTimeout(() => {
                    const toast = document.querySelector('.swal2-toast');
                    if (toast) {
                        toast.classList.add('swal2-hide');
                    }
                }, 10000);
            }
        },
showAnnouncementsModal(val) {
        if (val === false) {
            setTimeout(() => {
                this.verificarSiDebeMostrarTutorial();
            }, 500);
        }
    },

    showEpicModal(val) {
        if (val === false) {
            setTimeout(() => {
                this.verificarSiDebeMostrarTutorial();
            }, 500);
        }
    }
    }, 
    methods: {
        detectarTouch() {
            const isTouch =
                "ontouchstart" in window ||
                navigator.maxTouchPoints > 0 ||
                navigator.msMaxTouchPoints > 0;
    
            if (isTouch) {
                document.body.classList.add("touch-device");  // Agrega clase si es touch
            } else {
                document.body.classList.remove("touch-device");  // Asegura que se elimine en PC
            }
        },
        handleClick(articulo){
            let url = `articulo?id=${articulo.id}&edit=false&progreso_lectura=${articulo.PROGRESO_LECTURA || 0}`;
            
            if(this.filtrandoPorTag && this.tagActivo)
            {
                url += `&contexto=tag&tag=${encodeURIComponent(this.tagActivo)}`;
            }
            else if(this.filtrandoPorCategoria && this.categoriaActiva)
            {
                url += `&contexto=categoria&categoria_id=${this.categoriaActiva.id}`;
            }
            else if(this.categoria !== -1 && this.categoria !== -2 && this.categoria !== -3 && this.categoria > 0)
            {
                url += `&contexto=categoria&categoria_id=${this.categoria}`;
            }
            
            window.location.href = url;
        },

        clickCategoriaBadge(categoriaObj, event) {
            console.log('Badge de categoría clickeado:', categoriaObj);
            
            if(event)
            {
                event.preventDefault();
                event.stopPropagation();
                event.stopImmediatePropagation();
            }
            
            if(!categoriaObj || (!categoriaObj.id && !categoriaObj.nombre_categoria))
            {
                console.warn('Categoría no válida:', categoriaObj);
                return false;
            }
            
            if(categoriaObj.id)
            {
                console.log('Llamando filtrarPorCategoria con ID:', categoriaObj);
                this.filtrarPorCategoria(categoriaObj);
            }
            else if(categoriaObj.nombre_categoria)
            {
                console.log('Buscando categoría por nombre:', categoriaObj.nombre_categoria);
                this.filtrarPorCategoriaNombre(categoriaObj.nombre_categoria);
            }
            
            return false;
        },
       async filtrarArticulosPorTag(tag) {
            this.mostrarBotonEscribir = false;
            const noHaySesion = !window.isUserAuthenticated();

            const urlParams = new URLSearchParams(window.location.search);
            const sourceParam = urlParams.get('source');

            document.body.classList.add('no-scroll');
            const loader = document.getElementById('contenido-loader');
            if (loader) {
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
            }
            const vueApp = document.getElementById('vue-app');
            if (vueApp) vueApp.classList.add('hidden-contenido');

            this.mensajeSinArticulos = '';
            this.mensajeNoSiguePerfiles = '';
            
            const titleContainer = document.getElementById('title-container');
            const heroSection = document.getElementById('seccion-contenido');
            if (titleContainer) titleContainer.style.display = 'none';
            if (heroSection) heroSection.style.display = 'none';
            
            try {

                if (!this.filtrandoPorTag) {
                this.articulosOriginales = [...this.articulos]; 
                this.categoriaAnterior = this.categoria;
                }
                let usuario_id = window.isUserAuthenticated() ? window.BLOGUI_USER_ID : 0;
                let response = await axios.get(`${global_apiserver}/public/blogui/articulos-por-tag?tag=${encodeURIComponent(tag)}
                    &usuario_id=${usuario_id}&source=${sourceParam || ''}`);
                if (response.data && response.data.length > 0) {
                    this.articulos = await this.procesarArticulos(response.data);
                                
                } else {
                    this.articulos = [];
                    let mensajeExtra = '';
                    if (sourceParam === 'challenge') {
                        mensajeExtra = 'inscritos en el challenge';
                    }
                    this.mensajeSinArticulos = `No hay artículos ${mensajeExtra} con el tag "${tag}"`;
                }
                this.hayMasArticulos = false; // No hay paginación al filtrar por tag
                this.filtrandoPorTag = true;
                this.tagActivo = tag;
                this.categoria = null;
            } catch (error) {
                console.error("Error al filtrar por tag:", error);
                this.articulos = [];
                this.mensajeSinArticulos = "Error al cargar artículos filtrados";
            } finally {
                document.body.classList.remove('no-scroll');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                const vueApp = document.getElementById('vue-app');
                if (vueApp) vueApp.classList.remove('hidden-contenido');

                //estos elementos si deben aparecer despues de filtrar
                // if (localStorage.getItem('usuario') != null) {
                // const seccionMain = document.querySelector('.main-inicio');
                // if (seccionMain) seccionMain.style.display = '';
                // }
                 if (this.articulos.length > 0) {
            this.mostrarBotonEscribir = true;
        }
              }
        },
        limpiarFiltroTag() {
            const noHaySesion = !window.isUserAuthenticated();
            if (noHaySesion) {
                let loader = document.getElementById('contenido-loader');
                if (!loader) {
                    const existingLoader = document.querySelector('.cargando-message');
                    if (existingLoader) {
                        loader = existingLoader;
                        loader.id = 'contenido-loader';
                    } else {
                        const refRel = this.refRel || './';
                        loader = document.createElement('div');
                        loader.id = 'contenido-loader';
                        loader.className = 'cargando-message';
                        loader.innerHTML = `
                            <div class="loader-content">
                                <img src="${refRel}assets/images/logo.png" alt="Blogui" class="loader-logo">
                                <span>Cargando... <div class="loader"></div></span>
                            </div>
                        `;
                        document.body.insertBefore(loader, document.body.firstChild);
                    }
                }
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
                loader.style.display = 'flex';
                document.body.classList.add('no-scroll');
            }
            
            const paginaAnterior = sessionStorage.getItem('paginaAnteriorTag');
            
            if (paginaAnterior && paginaAnterior !== '/inicio' && !paginaAnterior.includes('inicio')) {
                sessionStorage.removeItem('paginaAnteriorTag');
                setTimeout(() => {
                    window.location.href = paginaAnterior;
                }, 200);
                return;
            } else {
                if (noHaySesion) {
                    const landingPage = document.querySelector('.landing-page');
                    const articlesSection = document.getElementById('vue-app');
                    if (landingPage) landingPage.classList.remove('hide-landing-content');
                    if (articlesSection) {
                        articlesSection.style.display = 'none';
                        articlesSection.classList.remove('show-articles');
                    }
                    document.body.classList.remove('landing-filtered');
                    setTimeout(() => {
                        window.location.href = './inicio';
                    }, 200);
                    return;
                }
                
                //si venimos de inicio o estamos en inicio, limpia filtro yURL
                this.filtrandoPorTag = false;
                this.tagActivo = null;
                sessionStorage.removeItem('paginaAnteriorTag');
                //estos elementos se muestran sin filtro
                const titleContainer = document.getElementById('title-container');
                const heroSection = document.getElementById('seccion-contenido');
                const seccionMain = document.querySelector('.main-inicio');
                if (titleContainer) titleContainer.style.display = '';
                if (heroSection) heroSection.style.display = '';
                if (seccionMain) seccionMain.style.display = '';

                //limpia la URL cuando estamos en inicio
                 if (window.location.search.includes('tag=')) {
                    window.history.replaceState(null, null, window.location.pathname);
                }

                if (this.articulosOriginales && this.articulosOriginales.length > 0) {
                    this.articulos = [...this.articulosOriginales];
                    this.categoria = this.categoriaAnterior || -2;
                    this.hayMasArticulos = true; 
                    this.articulosOriginales = [];
                } else {
                this.categoria = this.categoriaAnterior || -2;
                this.$nextTick(() => {
                     if (window.isUserAuthenticated()) {
                    this.articulosCategoria(this.categoriaAnterior || -2);
                    } else {
                        this.cargarArticulos();
                    }
                });
            }
            if (this.articulos.length > 0) {
            this.mostrarBotonEscribir = true;
        }
           this.$nextTick(() => {
            const heroElement = document.getElementById('seccion-contenido');
            if (heroElement) {
                heroElement.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }
        });
        }
        },

        async filtrarPorCategoriaNombre(nombreCategoria) {
            try {
                let response = await axios.put(`${global_apiserver}/public/blogui/categorias/getByName`, {
                    nombre: nombreCategoria
                });
                
                console.log('Respuesta del endpoint getByName:', response.data);
                
                if(response.data && response.data.response === 'success' && response.data.data)
                {
                    const categoria = response.data.data;
                    const categoriaObj = {
                        id: categoria.ID,
                        nombre_categoria: categoria.NOMBRE
                    };
                    
                    console.log('Categoría encontrada por nombre:', categoriaObj);
                    this.filtrarPorCategoria(categoriaObj);
                }
                else
                {
                    console.warn('No se encontró categoría con nombre:', nombreCategoria);
                }
            } catch (error) {
                console.error('Error al buscar categoría por nombre:', error);
            }
        },

        async filtrarPorCategoria(categoriaObj) {
            if(!categoriaObj || !categoriaObj.id) return;
            
            this.mostrarBotonEscribir = false;
            document.body.classList.add('no-scroll');
            const loader = document.getElementById('contenido-loader');
            if(loader)
            {
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
            }
            document.getElementById('vue-app').classList.add('hidden-contenido');

            this.mensajeSinArticulos = '';
            this.mensajeNoSiguePerfiles = '';
            
            const titleContainer = document.getElementById('title-container');
            const heroSection = document.getElementById('seccion-contenido');
            if(titleContainer) titleContainer.style.display = 'none';
            if(heroSection) heroSection.style.display = 'none';
            
            try
            {
                if(!this.filtrandoPorCategoria)
                {
                    this.articulosOriginales = [...this.articulos]; 
                    this.categoriaAnterior = this.categoria;
                }
                
                let usuario_id = window.isUserAuthenticated() ? window.BLOGUI_USER_ID : 0;
                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/categoria?id=${categoriaObj.id}&usuario_id=${usuario_id}`);
                
                if(response.data && response.data.data && response.data.data.length > 0)
                {
                    this.articulos = await this.procesarArticulos(response.data.data);
                }
                else
                {
                    this.articulos = [];
                    this.mensajeSinArticulos = `No hay artículos en la categoría "${categoriaObj.nombre_categoria}"`;
                }
                
                this.hayMasArticulos = false;
                this.filtrandoPorCategoria = true;
                this.filtrandoPorTag = false;
                this.filtrandoPorBusqueda = false;
                this.categoriaActiva = categoriaObj;
                this.categoria = categoriaObj.id;
                
                window.history.replaceState(null, null, `?categoria=${categoriaObj.id}`);
                
            } catch (error) {
                console.error("Error al filtrar por categoría:", error);
                this.articulos = [];
                this.mensajeSinArticulos = "Error al cargar artículos de la categoría";
            } finally {
                document.body.classList.remove('no-scroll');
                if(loader)
                {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                document.getElementById('vue-app').classList.remove('hidden-contenido');

                if(this.articulos.length > 0)
                {
                    this.mostrarBotonEscribir = true;
                }
            }
        },

        limpiarFiltroCategoria() {
            const noHaySesion = !window.isUserAuthenticated();
            if (noHaySesion) {
                let loader = document.getElementById('contenido-loader');
                if (!loader) {
                    const existingLoader = document.querySelector('.cargando-message');
                    if (existingLoader) {
                        loader = existingLoader;
                        loader.id = 'contenido-loader';
                    } else {
                        const refRel = this.refRel || './';
                        loader = document.createElement('div');
                        loader.id = 'contenido-loader';
                        loader.className = 'cargando-message';
                        loader.innerHTML = `
                            <div class="loader-content">
                                <img src="${refRel}assets/images/logo.png" alt="Blogui" class="loader-logo">
                                <span>Cargando... <div class="loader"></div></span>
                            </div>
                        `;
                        document.body.insertBefore(loader, document.body.firstChild);
                    }
                }
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
                loader.style.display = 'flex';
                document.body.classList.add('no-scroll');
            }
            if(noHaySesion)
            {
                const landingPage = document.querySelector('.landing-page');
                const articlesSection = document.getElementById('vue-app');
                if (landingPage) landingPage.classList.remove('hide-landing-content');
                if (articlesSection) {
                    articlesSection.style.display = 'none';
                    articlesSection.classList.remove('show-articles');
                }
                document.body.classList.remove('landing-filtered');
                setTimeout(() => {
                    window.location.href = './inicio';
                }, 200);
                return;
            }
            
            this.filtrandoPorCategoria = false;
            this.categoriaActiva = null;
            
            const titleContainer = document.getElementById('title-container');
            const heroSection = document.getElementById('seccion-contenido');
            const seccionMain = document.querySelector('.main-inicio');
            if(titleContainer) titleContainer.style.display = '';
            if(heroSection) heroSection.style.display = '';
            if(seccionMain) seccionMain.style.display = '';

            if(window.location.search.includes('categoria='))
            {
                window.history.replaceState(null, null, window.location.pathname);
            }

            if(this.articulosOriginales && this.articulosOriginales.length > 0)
            {
                this.articulos = [...this.articulosOriginales];
                this.categoria = this.categoriaAnterior || -2;
                this.hayMasArticulos = true; 
                this.articulosOriginales = [];
            }
            else
            {
                this.categoria = this.categoriaAnterior || -2;
                this.$nextTick(() => {
                    if(window.isUserAuthenticated())
                    {
                        this.articulosCategoria(this.categoriaAnterior || -2);
                    }
                    else
                    {
                        this.cargarArticulos(0, true);
                    }
                });
            }
        },

        limpiarFiltroExplorar() {
            const noHaySesion = !window.isUserAuthenticated();
            if (noHaySesion) {
                let loader = document.getElementById('contenido-loader');
                if (!loader) {
                    const existingLoader = document.querySelector('.cargando-message');
                    if (existingLoader) {
                        loader = existingLoader;
                        loader.id = 'contenido-loader';
                    } else {
                        const refRel = this.refRel || './';
                        loader = document.createElement('div');
                        loader.id = 'contenido-loader';
                        loader.className = 'cargando-message';
                        loader.innerHTML = `
                            <div class="loader-content">
                                <img src="${refRel}assets/images/logo.png" alt="Blogui" class="loader-logo">
                                <span>Cargando... <div class="loader"></div></span>
                            </div>
                        `;
                        document.body.insertBefore(loader, document.body.firstChild);
                    }
                }
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
                loader.style.display = 'flex';
                document.body.classList.add('no-scroll');
            }
            
            const landingPage = document.querySelector('.landing-page');
            const articlesSection = document.getElementById('vue-app');
            if (landingPage) landingPage.classList.remove('hide-landing-content');
            if (articlesSection) {
                articlesSection.style.display = 'none';
                articlesSection.classList.remove('show-articles');
            }
            document.body.classList.remove('landing-filtered');
            
            this.filtrandoPorExplorar = false;
            
            if(window.location.search.includes('explorar='))
            {
                window.history.replaceState(null, null, window.location.pathname);
            }
            
            setTimeout(() => {
                window.location.href = './inicio';
            }, 200);
        },

        verificarActualizacion: async function () {
            try {
                const id_usuario = window.BLOGUI_USER_ID;
                
                if (!id_usuario) {
                    return;
                }
        
                const res = await axios.get(`${global_apiserver}/public/blogui/actualizaciones`);
                
                if (res.data.response === "success" && res.data.data.length > 0) {
                    const epicas = res.data.data.filter(item => 
                        item.TIPO_CONTENIDO === 'epica' || !item.TIPO_CONTENIDO
                    );
                    
                    if (epicas.length > 0) {
                        for (const epica of epicas) {
                            const esVisto = await this.verificarEpicaVista(epica.ID, id_usuario);
                            
                            if (!esVisto) {
                                this.epicInfo.titulo = epica.TITULO || "Bienvenido a Blogui.";
                                this.epicInfo.video = epica.VIDEO_URL;
                                this.epicInfo.videoURL = epica.VIDEO_URL;
                                this.epicInfo.actualizacionId = epica.ID;
                                this.epicInfo.version = epica.VERSION || "";
                                
                                if (epica.DESCRIPCION) {
                                    const lineas = epica.DESCRIPCION.split('\n').filter(linea => linea.trim() !== '');
                                    
                                    if (lineas.length > 0) {
                                        this.epicInfo.descripcion = lineas[0].trim();
                                        
                                        this.epicInfo.puntosClave = this.extraerPuntosClave(epica.DESCRIPCION);
                                    }
                                }
                                
                                if (this.epicInfo.titulo && this.epicInfo.descripcion) {
                                    this.showEpicModal = true;
                                    break; 
                                } else {
                                    console.warn("Modal épica no se muestra: faltan título o descripción", this.epicInfo);
                                }
                            }
                        }
                    }
                }
            } catch (err) {
                console.error("Error al verificar épicas:", err);
            }
        },

        async verificarEpicaVista(epicaId, userId) {
            try {
                const verificacion = await axios.get(`${global_apiserver}/public/blogui/usuario/actualizaciones`, {
                    params: {
                        id_usuario: userId,
                        id_actualizacion: epicaId
                    }
                });
                return verificacion.data.response === "success" && verificacion.data.data.mostrar_modal === false;
            } catch (err) {
                console.error('Error al verificar si la épica fue vista', err);
                return false; 
            }
        },
        
        extraerPuntosClave: function(descripcion) {
            if (!descripcion) return [];
            
            const lineas = descripcion.split('\n').filter(linea => linea.trim() !== '');
            const puntosClave = [];
            
            for (let i = 1; i < lineas.length; i++) {
                const linea = lineas[i].trim();
                if (linea.startsWith('-')) {
                    const punto = linea.substring(1).trim();
                    if (punto) {
                        puntosClave.push(punto);
                    }
                }
            }
            
            return puntosClave;
        },
        
        acknowledgeEpic: async function () {
            try {
                let id_usuario = window.BLOGUI_USER_ID
                await axios.post(`${global_apiserver}/public/blogui/usuario/actualizaciones`, {
                id_usuario: id_usuario,
                id_actualizacion: this.epicInfo.actualizacionId
                });
            
                this.showEpicModal = false;
                this.epicInfo.videoEmbedVisible = false;
            } catch (err) {
                console.error("Error al registrar 'visto':", err);
            }
        },       
        closeEpicModal: function () {
            this.showEpicModal = false;
            this.epicInfo.videoEmbedVisible = false;
        },
        showEpicVideo: function () {
            this.epicInfo.videoEmbedVisible = true;
        },
        async obtenerColoresArticulos() {
            try {
                // Solicitar directamente los colores disponibles
                let response = await axios.get(`${global_apiserver}/public/blogui/colores`);
                
                
                // Acceder correctamente al array dentro de la respuesta
                if (response.data.response === 'success' && Array.isArray(response.data.data)) {
                    this.coloresArticulos = response.data.data.map(color => ({
                        id_color: color.ID, 
                        color_hex: color.VALOR_HEX
                    }));
                } else {
                    this.coloresArticulos = [];
                }
            } catch (error) {
                console.error("Error al obtener los colores disponibles:", error.message);
                this.coloresArticulos = [];
            }
        },
        articulosCategoria(id) {
            // Si "Para ti" ya está activo y se hace clic nuevamente, hacer refresh
            if (id === -2 && this.categoria === -2) {
                this.refrescarParaTi();
                return;
            }
            
            this.categoria = id;
            this.articulosMostrados.clear(); // Limpiar artículos mostrados al cambiar categoría
            
            // Regenerar semilla cuando se hace clic en "Para ti" (id = -2)
            if (id === -2) {
                this.refrescarParaTi();
            } else {
                // Para otras categorías, cargar normalmente
                this.articulos = [];
                this.paginaActual = 1;
                this.hayMasArticulos = true;
                this.cargarArticulos(0, true);
            }
        },
        esCategoriaActiva(id) {
            return this.categoria === id && !this.filtrandoPorTag && !this.filtrandoPorBusqueda;
        },

        refrescarParaTi() {
            // Limpiar completamente el estado
            this.articulos = [];
            this.paginaActual = 1;
            this.hayMasArticulos = true;
            
            // Forzar regeneración inmediata de semilla para "Para ti"
            localStorage.setItem('ultima_semilla_para_ti', '0');
            
            // Pequeño delay para asegurar que el estado se actualice
            setTimeout(() => {
                this.cargarArticulos(1, true);
            }, 100);
        },
        closeComents(){
            this.$root.$emit('close-comentarios');
        },
        cargarArticulos: async function (ordenamiento = 0, resetear = true) {
            try {
                // Para "Para ti" (ordenamiento = 1), siempre forzar nueva semilla
                if (ordenamiento === 1) {
                    localStorage.setItem('ultima_semilla_para_ti', '0');
                }
                
                if (resetear) {
                    this.paginaActual = 1;
                    this.articulos = [];
                    this.hayMasArticulos = true; // Inicializar como true al resetear
                }
                
                // Obtener el ID del usuario logueado
                let usuario_id = window.BLOGUI_USER_ID;
                
                let url = `${global_apiserver}/public/blogui/articulo/all?ordenamiento=${ordenamiento}&pagina=${this.paginaActual}&por_pagina=${this.articulosPorPagina}`;
                if (usuario_id) {
                    url += `&usuario_id=${usuario_id}`;
                }
                
                // Para "Para ti", siempre agregar nueva_semilla=1 para forzar actualización
                if (ordenamiento === 1) {
                    url += `&nueva_semilla=1`;
                }

                // Para "Para ti", enviar los IDs de artículos ya mostrados para evitar duplicados
                if (ordenamiento === 1 && this.paginaActual > 1) {
                    const seenIds = Array.from(this.articulosMostrados);
                    if (seenIds.length > 0) {
                        url += `&seen_ids=${seenIds.join(',')}`;
                    }
                }
                
                // Agregar timestamp único para evitar caché del navegador
                if (ordenamiento === 1) {
                    const timestamp = Date.now();
                    url += `&_t=${timestamp}`;
                }
                
                let response = await axios.get(url);

                function limpiarHTML(texto) {
                    if (!texto) return "";
                    const textoLimpio = texto.replace(/<[^>]*>/g, '');
                    return textoLimpio
                        .replace(/&lt;/g, '<')
                        .replace(/&gt;/g, '>')
                        .replace(/&amp;/g, '&')
                        .replace(/&quot;/g, '"')
                        .replace(/&nbsp;/g, ' ');
                }

                let likesMap = new Map();
                let guardadosMap = new Map();

                if (window.isUserAuthenticated()) {
                    if (response.data && response.data.data && Array.isArray(response.data.data) && response.data.data.length > 0) {
                        const articulosIds = response.data.data.map(art => art.ID);

                        try {
                            const [likesResponse, guardadosResponse] = await Promise.all([
                                this.verificarLikesBatch(articulosIds), 
                                this.verificarGuardadosBatch(articulosIds) 
                            ]);

                            likesResponse.forEach(item => likesMap.set(item.articulo_id, item.isLike));
                            guardadosResponse.forEach(item => guardadosMap.set(item.articulo_id, item.isSave));
                        } catch (error) {
                            console.log('Error verificando likes/guardados en lote:', error);
                        }
                    }
                }

                if (!response.data || !response.data.data || !Array.isArray(response.data.data)) {
                    this.articulos = [];
                    this.hayMasArticulos = false;
                    return;
                }

                const articulosProcesados = response.data.data.map((articulo) => {
                    let date = new Date(articulo.FECHA_PUBLICACION);
                    let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                    month = month.charAt(0).toUpperCase() + month.slice(1);
                    
                    let fechaEdicionStr = null;
                    let hasEdicion = false;
                if (articulo.FECHA_EDICION) {
                    try {
                        const partes = articulo.FECHA_EDICION.split(/[- :]/);
                        const fechaEd = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                        if (!isNaN(fechaEd.getTime())) {
                            const nombresMeses = [
                                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                            ];
                            const dia = fechaEd.getUTCDate();
                            const mes = nombresMeses[fechaEd.getUTCMonth()];
                            const horas = fechaEd.getUTCHours().toString().padStart(2, '0');
                            const minutos = fechaEd.getUTCMinutes().toString().padStart(2, '0');
                            fechaEdicionStr = `Editado ${dia} de ${mes} a las ${horas}:${minutos}`;
                                hasEdicion = true;
                            }
                        } catch (e) {
                            console.warn('Error al procesar fecha de edición para artículo', articulo.ID, e);
                        }
                    } //fecha edicion cambio

                    let isLike = likesMap.get(articulo.ID) || false;
                    let isSave = guardadosMap.get(articulo.ID) || false;

                    let imagenPerfil = articulo.FOTO_PERFIL ?
                        (global_reposerver + '/public/' + articulo.FOTO_PERFIL) :
                        './assets/images/perfil_cuadrado.svg';

                    let categoriaData = {
                        id: articulo.ID_CATEGORIA || null,
                        nombre_categoria: articulo.NOMBRE_CATEGORIA || "Sin categoría"
                    };

                    let descripcionLimpia = limpiarHTML(articulo.DESCRIPCION || "");
                    let contenidoCompleto = limpiarHTML(articulo.CONTENIDO || articulo.DESCRIPCION || "");

                    const biografia = articulo.BIOGRAFIA || "";
                    const seguidores = articulo.SEGUIDORES || 0;

                    const urlArticulo = this.generarUrlArticulo(articulo.ID);
                    return {
                        id: articulo.ID,
                        titulo: articulo.TITULO,
                        ia: articulo.ASISTIDO_IA,
                        contenido: articulo.DESCRIPCION,
                        contenidoCompleto: contenidoCompleto,
                        urlCompartir: urlArticulo,
                        author: {
                            "id": articulo.AUTHOR,
                            "nombre": articulo.NOMBRE_USUARIO || "Sin nombre",
                            "nombreCompleto": articulo.NOMBRE_USUARIO || articulo.USUARIO,
                            "username": articulo.USUARIO,
                            "imagen": imagenPerfil,
                            "biografia": biografia,
                            "seguidores": seguidores,
                            "insignia": '0',
                            "verificado": Number(articulo.OFICIAL) === 1 || Number(articulo.OFICIAL) === 2
                        },
                        fecha_publicacion: ` ${date.getDate()} de ${month}  ${date.getFullYear()}`,
                        fecha_edicion: fechaEdicionStr,
                        has_edicion: hasEdicion, // fecha edicion cambio
                        likes: this.calcMiles(articulo.LIKES),
                        comentarios: this.calcMiles(articulo.COMENTARIOS),
                        vistas: this.calcMiles(articulo.VISTAS),
                        img: 'article-img2.png',
                        isLike: isLike,
                        isSave: isSave,
                        time: parseInt(articulo.TIEMPO_LECTURA),
                        id_color: articulo.ID_COLOR || null,
                        color_hex: articulo.VALOR_HEX || "#000000",
                        categoria: categoriaData,
                        PROGRESO_LECTURA: articulo.PROGRESO_LECTURA || 0,
                        SIGUIENDO: articulo.SIGUIENDO || false,
                        destacado: articulo.DESTACADO || 0
                    };
                });
                await this.actualizarInsigniasAutores(articulosProcesados);

                // Agregar artículos a la lista existente o reemplazar si es reset
                if (resetear) {
                    this.articulos = articulosProcesados;
                    this.articulosMostrados = new Set(articulosProcesados.map(art => art.id));
                } else {
                    // Filtrar artículos duplicados para "Para ti"
                    if (this.categoria === -2) {
                        const articulosNuevos = articulosProcesados.filter(art => !this.articulosMostrados.has(art.id));
                        this.articulos = [...this.articulos, ...articulosNuevos];
                        articulosNuevos.forEach(art => this.articulosMostrados.add(art.id));
                    } else {
                        // Para "Explorar" y otros, agregar directamente (no hay riesgo de duplicados con orden por fecha)
                        this.articulos = [...this.articulos, ...articulosProcesados];
                    }
                }

                // Actualizar información de paginación
                if (response.data.paginacion) {
                    this.hayMasArticulos = response.data.paginacion.hay_mas;
                } else {
                    // Si no hay info de paginación del servidor, determinamos basándonos en:
                    // 1. Si se cargaron exactamente o más artículos de los solicitados, probablemente hay más
                    // 2. O si estamos en las primeras 10 páginas para dar margen
                    const articulosCargados = articulosProcesados.length;
                    const esModoDinamico = (this.categoria === -2 || this.filtrandoPorExplorar);
                    
                    if (esModoDinamico) {
                        // Para modo dinámico (Para ti, Explorar), permitir hasta 10 páginas (100 artículos)
                        this.hayMasArticulos = (articulosCargados >= this.articulosPorPagina && this.paginaActual < 10);
                    } else {
                        // Para otros modos, solo si se cargaron suficientes artículos
                        this.hayMasArticulos = articulosCargados >= this.articulosPorPagina;
                    }
                }
if (this.paginaActual === 1 && !this.cargandoMasArticulos) {
    this.$nextTick(() => {
        if (typeof this.verificarSiDebeMostrarTutorial === 'function') {
            this.verificarSiDebeMostrarTutorial();
        }
    });
}

            } catch (error) {
                console.error('Error cargando artículos:', error);
                this.articulos = [];
            }
        },

        cargarMasArticulos: async function() {
            if (this.cargandoMasArticulos || !this.hayMasArticulos) {
                console.log('❌ No se puede cargar más artículos:');
                return;
            }

            this.cargandoMasArticulos = true;
            this.paginaActual++;

            try {
                // Determinar el ordenamiento actual basado en la categoría activa o filtro
                let ordenamiento = 0; // Por defecto ordenado
                if (this.categoria === -2) {
                    ordenamiento = 1; // Aleatorio para "Para ti"
                }
                if (this.filtrandoPorExplorar) {
                    ordenamiento = 0; // Por fecha para "Explorar" (preview)
                }

                await this.cargarArticulos(ordenamiento, false); // false = no resetear
            } catch (error) {
                console.error('Error cargando más artículos:', error);
                this.paginaActual--; // Revertir el incremento en caso de error
            } finally {
                this.cargandoMasArticulos = false;
            }
        },
      
        redirectToArticle(articulo) {
                const url = `articulo?id=${articulo.id}&edit=false`;
                window.location.href = url;
            },
        verificarLikesBatch: async function (articulosIds) {
            try {
                const idUsuarioReal = window.BLOGUI_USER_ID;
                if (!idUsuarioReal) {
                    return [];
                }

                if (articulosIds.length > 100) {
                    const chunks = [];
                    for (let i = 0; i < articulosIds.length; i += 100) {
                        chunks.push(articulosIds.slice(i, i + 100));
                    }

                    const responses = await Promise.all(
                        chunks.map(chunk =>
                            axios.post(`${global_apiserver}/public/blogui/likes/batch`, {
                                usuario_id: idUsuarioReal,
                                articulos_ids: chunk
                            })
                        )
                    );

                    return responses.flatMap(response => response.data.data || []);
                }

                const response = await axios.post(`${global_apiserver}/public/blogui/likes/batch`, {
                    usuario_id: idUsuarioReal,
                    articulos_ids: articulosIds
                });
                return response.data.data || [];
            } catch (error) {
                console.error('Error verificando likes en lote:', error);
                return [];
            }
        },

        verificarGuardadosBatch: async function (articulosIds) {
            try {
                const idUsuarioReal = window.BLOGUI_USER_ID;
                if (!idUsuarioReal) {
                    return [];
                }

                if (articulosIds.length > 100) {
                    const chunks = [];
                    for (let i = 0; i < articulosIds.length; i += 100) {
                        chunks.push(articulosIds.slice(i, i + 100));
                    }

                    const responses = await Promise.all(
                        chunks.map(chunk =>
                            axios.post(`${global_apiserver}/public/blogui/guardados/batch`, {
                                usuario_id: idUsuarioReal,
                                articulos_ids: chunk
                            })
                        )
                    );

                    return responses.flatMap(response => response.data.data || []);
                }

                const payload = {
                    usuario_id: idUsuarioReal,
                    articulos_ids: articulosIds
                };
                
                const response = await axios.post(`${global_apiserver}/public/blogui/guardados/batch`, payload);
                return response.data.data || [];
            } catch (error) {
                console.error('Error verificando guardados en lote:', error);
                return [];
            }
        },

        actualizarInsigniasAutores: async function(articulos)
        {
            if(!articulos || articulos.length === 0)
            {
                return;
            }

            const autoresIdsUnicos = [...new Set(articulos.map(art => art.author.id).filter(id => id))];

            if(autoresIdsUnicos.length === 0)
            {
                return;
            }

            try
            {
                const insigniasPromises = autoresIdsUnicos.map(async (autorId) =>
                {
                    try
                    {
                        const response = await axios.get(`${global_apiserver}/public/blogui/usuarios/${autorId}/insignia`, {withCredentials: true});
                        if(response.data && response.data.response === 'success' && response.data.data)
                        {
                            return {
                                autorId: autorId,
                                insignia: String(response.data.data.insignia || 0)
                            };
                        }
                        return {autorId: autorId, insignia: '0'};
                    }
                    catch(error)
                    {
                        return {autorId: autorId, insignia: '0'};
                    }
                });

                const insigniasResultados = await Promise.all(insigniasPromises);
                const insigniasMap = new Map();

                insigniasResultados.forEach(resultado =>
                {
                    insigniasMap.set(resultado.autorId, resultado.insignia);
                });

                articulos.forEach(articulo =>
                {
                    if(articulo.author && articulo.author.id)
                    {
                        const insignia = insigniasMap.get(articulo.author.id) || '0';
                        articulo.author.insignia = insignia;
                    }
                });
            }
            catch(error)
            {
            }
        },
        alertaPopup(alerta){
            this.selectedAuthor = alerta[0];
            this.openPopup(alerta[0]);
        },
        abrirModal(event, articuloId = null) {
            if (event) event.preventDefault();

            currentArticuloIdInModal = articuloId;

            const modal = document.getElementById("modal-compartir");
            const input = document.getElementById("modal-homeShare-input-link")

            if (!modal) {
                console.error("No se encontró el modal en el DOM");
                return;
            }

            if (input) {
                let urlToUse;

                if (articuloId) {
                    urlToUse = this.generarUrlArticulo(articuloId);
                } else {
                    urlToUse = window.location.href;
                }

                input.value = urlToUse;
            }

            // Prevenir scroll del body
            document.body.classList.add('modal-homeShare-open');

            // Agregar clase de fuerza al frente si es necesario
            modal.classList.add('modal-homeShare-force-front');
            modal.classList.add('mostrar');

            // Manejar clic fuera del modal
            modal.onclick = (e) => {
                if (e.target === modal) {
                    this.cerrarModal();
                }
            };

            // Manejar escape
            document.addEventListener('keydown', this.manejarEscape);
        },

        cerrarModal() {
            const urlParams = new URLSearchParams(window.location.search);
            const tagParam = urlParams.get('tag');
            const categoriaParam = urlParams.get('categoria');
            const noHaySesion = !window.isUserAuthenticated();
            
            this.mostrarModalGlobal = false;
            const modal = document.getElementById("modal-compartir");

            if (modal) {
                modal.classList.remove('mostrar');
                modal.classList.remove('modal-homeShare-force-front');

                document.body.classList.remove('modal-homeShare-open');

                modal.onclick = null;
                document.removeEventListener('keydown', this.manejarEscape);

                setTimeout(() => {
                    currentArticuloIdInModal = null;
                }, 300);
            }
            
            if (noHaySesion && (tagParam || categoriaParam)) {
                const loader = document.getElementById('contenido-loader');
                if (loader) {
                    loader.style.opacity = '1';
                    loader.style.visibility = 'visible';
                }
                document.body.classList.add('no-scroll');
                window.location.href = './inicio';
            }
        },
        manejarEscape(event) {
            if (event.key === 'Escape') {
                this.cerrarModal();
            }
        },
        copiarDesdeModal() {
            const input = document.getElementById("input-link");
            if (input && input.value) {
                try {
                    input.select();
                    input.setSelectionRange(0, 99999);

                    navigator.clipboard.writeText(input.value).then(() => {
                        Swal.fire({
                            title: '<strong>CORRECTO</strong>',
                            html: '<p>Se ha copiado el enlace correctamente</p>',
                            icon: 'success',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                                popup: 'swal2-toast',
                                title: 'swal2-custom-title',
                                htmlContainer: 'swal2-custom-text',
                            }
                        });
                    });
                } catch (error) {
                    console.error("Error durante la copia del enlace:", error);
                }
            } else {
                console.error("No hay enlace para copiar o elemento #input-link no encontrado.");
            }
        },
        copiarEnlace(articuloId = null) {
            let url;

            if (articuloId) {
                url = this.generarUrlArticulo(articuloId);
            } else {
                url = window.location.href;
            }

            navigator.clipboard.writeText(url).then(() => {
                Swal.fire({
                    title: '<strong>COPIADO</strong>',
                    html: '<p>Enlace copiado al portapapeles</p>',
                    icon: 'success',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 2000,
                    customClass: {
                        popup: 'swal2-toast',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    }
                });
            }).catch(err => {
                console.error("Error al copiar el enlace:", err);
            });
        },
        compartirRed(red) {
            const input = document.getElementById("input-link");
            let urlToShare;

            if (input && input.value) {
                urlToShare = input.value;
            } else if (currentArticuloIdInModal) {
                urlToShare = this.generarUrlArticulo(currentArticuloIdInModal);
            } else {
                urlToShare = window.location.href;
            }

            const url = encodeURIComponent(urlToShare);
            let link = "";

            switch (red) {
                case "whatsapp":
                    link = `https://api.whatsapp.com/send?text=${url}`;
                    break;
                case "facebook":
                    if (/android|iphone|ipad|ipod/i.test(navigator.userAgent)) {
                        link = `fb://share?link=${url}`;
                        setTimeout(() => {
                            window.location.href = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                        }, 2000);
                    } else {
                        link = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    }
                    break;
                case "twitter":
                    link = `https://twitter.com/intent/tweet?url=${url}`;
                    break;
                case "telegram":
                    link = `https://t.me/share/url?url=${url}`;
                    break;
                case "messenger":
                    if (/android|iphone|ipad|ipod/i.test(navigator.userAgent)) {
                        link = `fb-messenger://share?link=${url}`;
                    } else {
                        link = `https://www.messenger.com/share?link=${url}`;
                    }
                    break;
                default:
                    console.error("Red no soportada");
                    return;
            }

            const ventana = window.open(link, "_blank", "width=600,height=600");
            if (!ventana) {
                alert("Permite las ventanas emergentes para compartir en redes sociales.");
            }
        },
        
        generarUrlArticulo(articuloId, parametrosAdicionales = {}) {
            const protocol = window.location.protocol;
            const host = window.location.host;
            const pathParts = window.location.pathname.split('/');

            const basePathIndex = pathParts.findIndex(part => part === 'blogui.com.mx');
            if (basePathIndex !== -1) {
                const basePath = pathParts.slice(0, basePathIndex + 1).join('/');
                const baseUrl = `${protocol}//${host}${basePath}/articulo`;

                const params = new URLSearchParams({
                    id: articuloId,
                    edit: 'false',
                    progreso_lectura: '0.00',
                    ...parametrosAdicionales
                });

                const finalUrl = `${baseUrl}?${params.toString()}`;
                return finalUrl;
            } else {
                const baseUrl = `${protocol}//${host}/articulo`;
                const params = new URLSearchParams({
                    id: articuloId,
                    edit: 'false',
                    progreso_lectura: '0.00',
                    ...parametrosAdicionales
                });

                const finalUrl = `${baseUrl}?${params.toString()}`;
                return finalUrl;
            }
        },
        cargarCategorias: async function () {
            let response =await axios.get(`${global_apiserver}/public/blogui/categoria`);
            response.data.data.forEach(categoria => {
                this.categorias.push({
                        id:categoria.ID,
                        titulo: categoria.NOMBRE,  
                });
            });

        },
        procesarArticulos: async function (articulos) {
            if (!articulos || articulos.length === 0) {
                return [];
            }

            function limpiarHTML(texto) {
                if (!texto) return "";
                const textoLimpio = texto.replace(/<[^>]*>/g, '');
                return textoLimpio
                    .replace(/&lt;/g, '<')
                    .replace(/&gt;/g, '>')
                    .replace(/&amp;/g, '&')
                    .replace(/&quot;/g, '"')
                    .replace(/&nbsp;/g, ' ');
            }

            let likesMap = new Map();
            let guardadosMap = new Map();

            if (window.isUserAuthenticated()) {
                const articulosIds = articulos.map(art => art.ID);

                try {
                    const [likesResponse, guardadosResponse] = await Promise.all([
                        this.verificarLikesBatch(articulosIds),
                        this.verificarGuardadosBatch(articulosIds)
                    ]);

                    likesResponse.forEach(item => likesMap.set(item.articulo_id, item.isLike));
                    guardadosResponse.forEach(item => guardadosMap.set(item.articulo_id, item.isSave));
                } catch (error) {
                    console.error('Error verificando likes/guardados en lote:', error);
                }
            }

            const articulosProcesados = articulos.map((articulo) => {
                const date = new Date(articulo.FECHA_PUBLICACION);
                let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                month = month.charAt(0).toUpperCase() + month.slice(1);

                // fecha edición cambio
                let fechaEdicionStr = null;
                let hasEdicion = false;
                
                if (articulo.FECHA_EDICION) {
                    try {
                        const partes = articulo.FECHA_EDICION.split(/[- :]/);
                        const fechaEd = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                        if (!isNaN(fechaEd.getTime())) {
                            const nombresMeses = [
                                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                            ];
                            const dia = fechaEd.getUTCDate();
                            const mes = nombresMeses[fechaEd.getUTCMonth()];
                            const horas = fechaEd.getUTCHours().toString().padStart(2, '0');
                            const minutos = fechaEd.getUTCMinutes().toString().padStart(2, '0');
                            fechaEdicionStr = `Editado ${dia} de ${mes} a las ${horas}:${minutos}`;
                            hasEdicion = true;
                        }
                    } catch (e) {
                        // Error al procesar fecha de edición
                    }
                }

                const isLike = likesMap.get(articulo.ID) || false;
                const isSave = guardadosMap.get(articulo.ID) || false;

                const imagenPerfil = articulo.FOTO_PERFIL ?
                    (global_reposerver + '/public/' + articulo.FOTO_PERFIL) :
                    './assets/images/perfil_cuadrado.svg';

                const categoriaData = {
                    id: articulo.ID_CATEGORIA || null,
                    nombre_categoria: articulo.NOMBRE_CATEGORIA || "Sin categoría"
                };

                const descripcionLimpia = limpiarHTML(articulo.DESCRIPCION || "");
                const contenidoCompleto = limpiarHTML(articulo.CONTENIDO || articulo.DESCRIPCION || "");
                const biografia = articulo.BIOGRAFIA || "";
                const seguidores = articulo.SEGUIDORES || 0;
                const urlArticulo = this.generarUrlArticulo(articulo.ID);

                return {
                    id: articulo.ID,
                    titulo: articulo.TITULO,
                    ia: articulo.ASISTIDO_IA,
                    contenido: articulo.DESCRIPCION,
                    contenidoCompleto: contenidoCompleto,
                    urlCompartir: urlArticulo,
                    author: {
                        "id": articulo.AUTHOR,
                        "nombre": articulo.NOMBRE_USUARIO || "Sin nombre",
                        "nombreCompleto": articulo.NOMBRE_USUARIO || articulo.USUARIO,
                        "username": articulo.USUARIO,
                        "imagen": imagenPerfil,
                        "biografia": biografia,
                        "seguidores": seguidores,
                        "insignia": '0',
                        "verificado": Number(articulo.OFICIAL) === 1 || Number(articulo.OFICIAL) === 2
                    },
                    fecha_publicacion: ` ${date.getDate()} de ${month}  ${date.getFullYear()}`,
                    fecha_edicion: fechaEdicionStr,
                    has_edicion: hasEdicion,
                    likes: this.calcMiles(articulo.LIKES),
                    comentarios: this.calcMiles(articulo.COMENTARIOS),
                    vistas: this.calcMiles(articulo.VISTAS),
                    img: 'article-img2.png',
                    isLike: isLike,
                    isSave: isSave,
                    time: parseInt(articulo.TIEMPO_LECTURA),
                    id_color: articulo.ID_COLOR || null,
                    color_hex: articulo.VALOR_HEX || "#000000",
                    categoria: categoriaData,
                    PROGRESO_LECTURA: articulo.PROGRESO_LECTURA || 0,
                    SIGUIENDO: articulo.SIGUIENDO || false,
                    destacado: articulo.DESTACADO || 0,
                    privacidad: articulo.PRIVACIDAD || 0,
                    urlToken: articulo.URL_TOKEN || null
                };
            });

            await this.actualizarInsigniasAutores(articulosProcesados);

            return articulosProcesados;
        },

        articulosCategoria: async function (idBtn) {
            const noHaySesion = !window.isUserAuthenticated();
            document.body.classList.add('no-scroll');
            const loader = document.getElementById('contenido-loader');
            if (loader) {
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
            }
            const vueApp = document.getElementById('vue-app');
            if (vueApp) vueApp.classList.add('hidden-contenido');

            // Limpiar mensajes
            this.mensajeSinArticulos = '';
            this.mensajeNoSiguePerfiles = '';
            this.filtrandoPorTag = false;
            this.tagActivo = null;

            this.categoriaAnterior = idBtn;

            const categoriaElement = document.getElementById(idBtn);
            if (categoriaElement) {
                if (this.categoria == "") {
                    this.categoria = idBtn;
                    categoriaElement.style.backgroundColor = 'rgba(241,146,141,0.5)';
                }
                if (this.categoria != idBtn) {
                    categoriaElement.style.textDecoration = 'underline';
                    const categoriaAnteriorElement = document.getElementById(this.categoria);
                    if (categoriaAnteriorElement) {
                        categoriaAnteriorElement.style.textDecoration = '';
                    }
                    this.categoria = idBtn;
                }
            }

            try {
                if (idBtn > 0) {
                    this.articulos = [];
                    this.filtrandoPorCategoria = true;
                    this.filtrandoPorTag = false;
                    this.filtrandoPorBusqueda = false;
                    
                    let response = await axios.get(`${global_apiserver}/public/blogui/articulo/categoria?id=` + idBtn);

                    if (response.data.data != null && response.data.data.length > 0) {
                        this.articulos = await this.procesarArticulos(response.data.data);
                        this.hayMasArticulos = false;
                        const categoriaNombre = response.data.data[0]?.NOMBRE_CATEGORIA || 'Categoría';
                        this.categoriaActiva = {
                            id: idBtn,
                            nombre_categoria: categoriaNombre
                        };
                    } else {
                        this.articulos = [];
                        this.mensajeSinArticulos = "No hay artículos en esta categoría";
                        this.categoriaActiva = {
                            id: idBtn,
                            nombre_categoria: 'Categoría'
                        };
                    }

                } else if (idBtn == -2) {
                    // "Para ti" - Cargar todos los artículos con ordenamiento aleatorio
                    this.cargarArticulos(1, true);

                } else if (idBtn == -3) {
                    // "Todos" - Cargar todos los artículos con ordenamiento por fecha
                    this.cargarArticulos(0, true);

                } else if (idBtn == -1) {
                    // "Siguiendo" - Por ahora mantenemos la implementación anterior ya que usa un endpoint diferente
                    this.articulos = [];

                    let idUsuario = window.BLOGUI_USER_ID; 

                    try {
                        if(!idUsuario){
                            return;
                        }
                        
                        const seguidosResponse = await axios.get(`${global_apiserver}/public/blogui/articulos/seguidos/?id=${idUsuario}`);
                        const articulosSeguidos = seguidosResponse.data.data;

                        if (!articulosSeguidos || articulosSeguidos.length === 0) {
                            this.mensajeNoSiguePerfiles = "No sigues a ningún perfil";
                            this.hayMasArticulos = false;
                        } else {
                            this.articulos = await this.procesarArticulos(articulosSeguidos);
                            this.hayMasArticulos = false; // Por ahora no hay paginación para seguidos
                        }
                    } catch (error) {
                        console.error('Error obteniendo datos de seguidos:', error);
                        this.mensajeNoSiguePerfiles = "Error al cargar artículos de perfiles seguidos";
                    }
                }

            } catch (error) {
                console.error('Error en articulosCategoria:', error);
                this.articulos = [];
            }

            // Ocultar loader
            setTimeout(() => {
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                const vueApp = document.getElementById('vue-app');
                if (vueApp) vueApp.classList.remove('hidden-contenido');
                document.body.classList.remove('no-scroll');
            }, 1600);
        },
        calcMiles(num) {
            if(num>=1000 && num<1000000){
                return (num/1000)+' mil';
            }else if(num>=1000000){
                return (num/1000000)+' millones';
            }
            return num;
        },
        setVisibility: function () {
            this.visibility===0?this.visibility=1:this.visibility=0;
        },
        getCardClass(indice) {
            const colors = ["bg-rosa", "bg-blanco", "bg-gris"];
            return colors[indice % colors.length];
        },
        openPopup:async function(idUser){
            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${idUser}`);
            this.articulosPopup = [];
            
            for(let i = 0; i < Math.min(response.data.data.length,3); i++){
                let articulo = response.data.data[i];

                let date = new Date(articulo.FECHA_PUBLICACION);
                let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                let imagenPerfil = articulo.FOTO_PERFIL ? (global_reposerver + '/public/' + articulo.FOTO_PERFIL) : './assets/images/perfil_cuadrado.svg';
                
                // fecha de edición cambio
            let fechaEdicionStr = null;
            if (articulo.FECHA_EDICION) {
                try {
                    const partes = articulo.FECHA_EDICION.split(/[- :]/);
                    const fechaEd = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                    if (!isNaN(fechaEd.getTime())) {
                        const nombresMeses = [
                            "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                        ];
                        const dia = fechaEd.getUTCDate();
                        const mes = nombresMeses[fechaEd.getUTCMonth()];
                        const anio = fechaEd.getUTCFullYear();
                        const horas = fechaEd.getUTCHours().toString().padStart(2, '0');
                        const minutos = fechaEd.getUTCMinutes().toString().padStart(2, '0');
                        fechaEdicionStr = `Editado el ${dia} de ${mes} de ${anio} a las ${horas}:${minutos}`;
                    }
                } catch (e) {
                    console.error('Error procesando fecha de edición:', e);
                }
            }
            

                this.articulosPopup.push({
                    id: articulo.ID,
                    ia: articulo.ASISTIDO_IA,
                    titulo: articulo.TITULO,
                    contenido: articulo.DESCRIPCION,
                    status: parseInt(articulo.STATUS),
                    author: { "nombre": articulo.USUARIO, "imagen": imagenPerfil, "verificado": Number(articulo.OFICIAL) === 1 || Number(articulo.OFICIAL) === 2 },
                    fecha_publicacion: `Publicado el ${date.getDate()} de ${month}  ${date.getFullYear()}`,
                    fecha_edicion: fechaEdicionStr,
                has_edicion: !!articulo.FECHA_EDICION, // fecha edicion cambio
                    likes: this.calcMiles(articulo.LIKES),
                    categoria: articulo.NOMBRE,
                    comentarios: this.calcMiles(articulo.COMENTARIOS),
                    vistas: this.calcMiles(articulo.VISTAS),
                    img: 'article-img2.png',
                    id_color: articulo.ID_COLOR || null,
                    color_hex: articulo.VALOR_HEX || "#000000",
                    isLike: await this.verificarLike(articulo.ID), 
                });
            }

            this.showPopup=false;
            // se simula delay 
            this.selectedAuthor=idUser;
            await this.getUser();            
        },

        nextPage() {
            if (this.currentPage < this.totalPages - 1) {
                this.currentPage++;
            }
        },
        prevPage() {
            if (this.currentPage > 0) {
                this.currentPage--;
            }
        },
        
            async obtenerProgresoLectura() {
                let usuario = window.BLOGUI_USER;
                if (!usuario || !usuario.ID) {
                    console.error('Usuario no logueado');
                    return;
                }
        
                try {
                    const progresoResponse = await axios.get(`${global_apiserver}/public/blogui/progreso_lectura?user_id=${usuario.ID}`);
        
                    if (progresoResponse.data.response === 'success') {
                        let data = progresoResponse.data.data;
                        data.sort((a, b) => {
                            let fechaA = new Date(a.FECHA_ACTUALIZACION);
                            let fechaB = new Date(b.FECHA_ACTUALIZACION);
                            return fechaB - fechaA; // Orden descendente
                        });
                        this.articulosLectura = data;
                    } else {
                        console.error('Error al obtener el progreso de lectura:', progresoResponse.data.message);
                    }
                } catch (err) {
                    console.error('Error al realizar la solicitud:', err);
                }
            },
                
        async getArticulos(idUser){
            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${idUser}`,{
                headers: { 'Cache-Control': 'no-cache' }
            });  
        },
        closePopup:async function(){
            this.showPopup=false;
            this.usuario={
            };
        },
        async getUser(){
            let usuario = window.BLOGUI_USER;
            if (!usuario || !usuario.ID) {
                return;
            }
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${this.selectedAuthor}`);
                let responseSeguido = await axios.get(`${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${this.selectedAuthor}&id_usuario=${usuario.ID}`);                
                
                // se asigna el valor a usuario.seguido si el usuario es seguido antes de renderizar el componente
                responseUser.data.data.seguido = responseSeguido.data.seguido;
                this.usuario = responseUser.data.data;
                // si el autor tiene la sesión actual, lo redirige a la vista "mis-articulos"
                if(this.selectedAuthor==usuario.ID){
                    window.location.href="./mis-articulos"
                }else{
                        this.usuario.seguido = responseSeguido.data.seguido;
                        await this.getTotalSeguidoresPopup();
                        await this.getArticulosPopup();
                        this.showPopup = true;
                }
                this.$nextTick();
        },
        async followUser(idUser){
            
            let usuario = window.BLOGUI_USER;
            if (!usuario || !usuario.ID) {
                return;
            }
            let follow ={
                id_usuario: usuario.ID,
                id_follow:idUser

            };
            if(follow.id_usuario===follow.id_follow){
                return;
            }
            await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`,follow);
            await this.getUser();
        },    
        async unfollowUser(idUser){
            
            let usuario = window.BLOGUI_USER;
            if (!usuario || !usuario.ID) {
                return;
            }
            let follow ={
                id_usuario: usuario.ID,
                id_follow:idUser
            };
            if(follow.id_usuario===follow.id_follow){
                return;
            }
            await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`,follow);
            await this.getUser();

        }, 
        async getTotalSeguidoresPopup() {
            const iduser = this.usuario.ID;
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/followers/?ID_USUARIO=${iduser}`);
        
                if (response.data && response.data.count !== undefined) {
                    this.usuario = { ...this.usuario, totalSeguidores: response.data.count };
                } else {
                    console.error("La respuesta no contiene la propiedad count", response.data);
                    this.usuario = { ...this.usuario, totalSeguidores: 0 };
                }
            } catch (error) {
                console.error("Error al obtener seguidores", error);
            }
        }, 
        async getArticulosPopup(){
            try {
                const iduser = this.usuario.ID;
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${iduser}`);
                
                if (responseUser.data.response == "success") {
                    let articulos = responseUser.data.data; 
                    let articulosActivos = articulos.filter(articulo => articulo.STATUS === "1" || articulo.STATUS === "-1");
                    this.usuario = {...this.usuario, bloguis: articulosActivos.length};
                }
            } catch (error) {
            }
        },
        navegarArticulo(id) {
            // Asumiendo que progresoLectura puede ser undefined
                const refRel = "";
                const articleUrl = `${refRel}articulo?id=${id}&edit=false&progreso_lectura=0.00`;
                window.location.href = articleUrl;
        },
       
        async getUsuario(){
            return window.BLOGUI_USER_ID;
        },
        
        async verificarLike(id_articulo){
            let id_usuario = window.BLOGUI_USER_ID
            let response =await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${id_usuario}`);
            return response.data.like;
        },
        async verificarGuardado(id_articulo){
            let id_usuario = window.BLOGUI_USER_ID
            let response =await axios.get(`${global_apiserver}/public/blogui/guardado?id=${id_articulo}&autor=${id_usuario}`);
            return response.data;
        },
        async guardarIDUsuario(){
            let usuario =JSON.parse(localStorage.getItem('usuario'));
            let response=await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuario.EMAIL}`);
            this.idUsuario = response.data.data.ID;
            localStorage.setItem("id-usuario", JSON.stringify(this.idUsuario));
        },
        async cambiarColor(color,id) {
            enlace = document.getElementById(id);
            
            if(id == this.botonSeleccionado){
                enlace.style.backgroundColor = 'rgba(241,146,141,0.5)';
            }else{
                enlace.style.backgroundColor = color;
            }
        },
        /*getRandomPosition() {
            // Generate random position values for margin to create the scattered effect
            const leftMargin = Math.floor(Math.random() * 60) - 30;
            const topMargin = Math.floor(Math.random() * 40) - 20;
            
            return {
              marginLeft: `${leftMargin}px`,
              marginTop: `${topMargin}px`,
              position: 'relative'
            };
          },*/
        async obtenerProgresoLectura() {
            let usuario = window.BLOGUI_USER;
            
            if (!usuario || !usuario.ID) {
                console.error('Usuario no logueado');
                return;
            }
            
            try {
                const progresoResponse = await axios.get(`${global_apiserver}/public/blogui/progreso_lectura?user_id=${usuario.ID}`);
                
                if (progresoResponse.data.response === 'success') {
                    let data= progresoResponse.data.data;
                    data.sort((a, b) => {
                        let fechaA = new Date(a.FECHA_ACTUALIZACION);
                        let fechaB = new Date(b.FECHA_ACTUALIZACION);
                        return fechaB - fechaA; // Orden descendente
                        });
                    this.articulosLectura = data;
                } else {
                    console.error('Error al obtener el progreso de lectura:', progresoResponse.data.message);
                }
            } catch (err) {
                console.error('Error al realizar la solicitud:', err);
            }
        },
        nextPage() {
            if (this.currentPage < this.totalPages - 1) {
                this.currentPage++;
            }
        },
        prevPage() {
            if (this.currentPage > 0) {
                this.currentPage--;
            }
        },
        openComents()
        {
            sessionStorage.setItem('verComentarios', 'true');
            //window.location = './articulo?id=' + id + '&edit=false'; 
        },
        async likeNoSesion() {
            if (!window.isUserAuthenticated()) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión para dar o quitar like!</strong>',
                    showConfirmButton: true,
                    showCancelButton: true,
                    focusConfirm: false,
                    confirmButtonText: 'Iniciar sesion',
                    cancelButtonText: 'Cancelar',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        actions: 'swal-alertasesion-actions',
                        cancelButton: 'swal-alerta-sesion-cancel',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    buttonsStyling: false,
                    padding: '0',
                    width: '100%',
                    didOpen: () => {
                       document.activeElement.blur();
                    }
                }).then((result) => {  
                    if (result.isConfirmed) {
                        window.location.href = './login'; 
                    }
                });
                return;
            }
        },
        async guardarNoSesion()
        {
            if (!window.isUserAuthenticated()) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión para guardar el blogui!</strong>',
                    showConfirmButton: true,
                    showCancelButton: true,
                    focusConfirm: false,
                    confirmButtonText: 'Iniciar sesion',
                    cancelButtonText: 'Cancelar',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        actions: 'swal-alertasesion-actions',
                        cancelButton: 'swal-alerta-sesion-cancel',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    buttonsStyling: false,
                    padding: '0',
                    width: '100%',
                    didOpen: () => {
                       document.activeElement.blur();
                    }
                }).then((result) => {  
                    if (result.isConfirmed) {
                        window.location.href = './login'; 
                    }
                });
                return;
            }
        },
        async darLike(articulo) {
            if (articulo.isLike) return; // Si ya tiene like, no hace nada
        
            try {
                let id_usuario = window.BLOGUI_USER_ID;
                await axios.post(`${global_apiserver}/public/blogui/articulo/like`, {
                    id_usuario,
                    id_articulo: articulo.id
                });
        
                // Actualiza el estado del "like" en el artículo
                articulo.isLike = true;
                articulo.likes++;
        
                // Sincroniza el estado en `articulosPopup` si el cambio vino de las cards
                const popupArticulo = this.articulosPopup.find(a => a.id === articulo.id);
                if (popupArticulo) {
                    popupArticulo.isLike = true;
                    popupArticulo.likes = articulo.likes;
                }
        
                // Sincroniza el estado en `articulos` si el cambio vino del popup
                const cardArticulo = this.articulos.find(a => a.id === articulo.id);
                if (cardArticulo) {
                    cardArticulo.isLike = true;
                    cardArticulo.likes = articulo.likes;
                }

                // Emitir evento para sincronizar con otros componentes
                this.$root.$emit('like-updated', {
                    id_articulo: articulo.id,
                    isLiked: true,
                    likes: articulo.likes
                });
            } catch (error) {
                console.error('Error al dar like:', error);
            }
        },

        async quitarLike(articulo) {
            if (!articulo.isLike) return; // Si no tiene like, no hace nada
        
            try {
                let id_usuario = window.BLOGUI_USER_ID;
                await axios.put(`${global_apiserver}/public/blogui/articulo/quitarlike`, {
                    id_usuario,
                    id_articulo: articulo.id
                });
        
                // Actualiza el estado del "like" en el artículo
                articulo.isLike = false;
                articulo.likes--;
        
                // Sincroniza el estado en `articulosPopup` si el cambio vino de las cards
                const popupArticulo = this.articulosPopup.find(a => a.id === articulo.id);
                if (popupArticulo) {
                    popupArticulo.isLike = false;
                    popupArticulo.likes = articulo.likes;
                }
        
                // Sincroniza el estado en `articulos` si el cambio vino del popup
                const cardArticulo = this.articulos.find(a => a.id === articulo.id);
                if (cardArticulo) {
                    cardArticulo.isLike = false;
                    cardArticulo.likes = articulo.likes;
                }
                // Emitir evento para sincronizar con otros componentes
                this.$root.$emit('like-updated', {
                    id_articulo: articulo.id,
                    isLiked: false, 
                    likes: articulo.likes
                });
            } catch (error) {
                console.error('Error al quitar like:', error);
            }
        },
        async showLikesModal(articulo) {
            if (articulo.likes <= 0 || this.isMobile) return;
            
            // Limpiar usuarios anteriores ANTES de establecer el nuevo artículo
            this.likesUsers = [];
            
            this.currentArticleId = articulo.id;
            this.showModalLikes = true;

            this.$nextTick(() => {
                this.$nextTick(() => {
                    this.calculateModalPosition();             
                    this.addScrollListener();
                });
            });
           
            await this.cargarUsuariosLikes(articulo.id);
        },
        hideLikesModal() {
            this.showModalLikes = false;
            this.currentArticleId = null;
            // Limpiar usuarios al ocultar el modal
            this.likesUsers = [];
        },
        calculateModalPosition() {
            this.$nextTick(() => {
                const containers = document.querySelectorAll('.likes-modal-container');
                let targetContainer = null;
                
                // Buscar el contenedor con modal visible
                for (let container of containers) {
                    const modal = container.querySelector('.likes-modal.show');
                    if (modal) {
                        targetContainer = container;
                        break;
                    }
                }
                
                // Fallback: buscar por data-article-id
                if (!targetContainer && this.currentArticleId) {
                    targetContainer = document.querySelector(`[data-article-id="${this.currentArticleId}"]`);
                }
                
                if (!targetContainer) return;
                
                const rect = targetContainer.getBoundingClientRect();
                const modalHeight = 250;
                const spaceBelow = window.innerHeight - rect.bottom;
                const spaceAbove = rect.top;
                
                // Mejorar la lógica: considerar tanto el espacio abajo como arriba
                if (spaceBelow >= modalHeight) {
                    this.modalPosition = 'below';
                } else if (spaceAbove >= modalHeight) {
                    this.modalPosition = 'above';
                } else {
                    // Si no hay espacio suficiente en ningún lado, elegir el que tenga más espacio
                    this.modalPosition = spaceBelow > spaceAbove ? 'below' : 'above';
                }
            });
        },
        addScrollListener() {
            if (!this.scrollListenerActive) {
                this.scrollHandler = () => {
                    if (this.showModalLikes && this.currentArticleId) {
                        this.calculateModalPosition();
                    }
                };
                window.addEventListener('scroll', this.scrollHandler, { passive: true });
                this.scrollListenerActive = true;
            }
        },
        removeScrollListener() {
            if (this.scrollListenerActive && this.scrollHandler) {
                window.removeEventListener('scroll', this.scrollHandler);
                this.scrollListenerActive = false;
                this.scrollHandler = null;
            }
        },
        beforeDestroy() {
            this.removeScrollListener();
            window.removeEventListener("resize", this.checkIsMobile);
        },
        async cargarUsuariosLikes(articuloId) {
            try {
                this.loadingLikesUsers = true;
                
                // LIMPIAR USUARIOS ANTERIORES SIEMPRE
                this.likesUsers = [];
                
                const idUsuarioActual = window.BLOGUI_USER_ID || 0;
                let response = await axios.get(
                    `${global_apiserver}/public/blogui/articulo/likes-users/?id_articulo=${articuloId}&id_usuario=${idUsuarioActual}`
                );
                
                if (response.data && response.data.data) {
                    // Obtener solo los primeros 5 usuarios
                    const usuarios = response.data.data.slice(0, 5);
                    
                    this.likesUsers = usuarios.map(usuario => {
                        if (!usuario) return null;
                        return {
                            id: usuario.ID,
                            nombre: usuario.BLOQUEADO ? 'Usuario bloqueado' : (usuario.NOMBRE || 'Sin nombre'),
                            username: usuario.BLOQUEADO ? 'usuario_bloqueado' : (usuario.USUARIO || 'usuario'),
                            avatar: usuario.BLOQUEADO ? './assets/images/perfil_cuadrado.svg' : 
                                (usuario.FOTO_PERFIL ? (global_reposerver + '/public/' + usuario.FOTO_PERFIL) : './assets/images/perfil_cuadrado.svg'),
                            bloqueado: usuario.BLOQUEADO || false
                        };
                    }).filter(usuario => usuario !== null);
                    
                } else {
                    this.likesUsers = [];
                }
            } catch (error) {
                console.error('Error al cargar usuarios que dieron like:', error);
                this.likesUsers = [];
            } finally {
                this.loadingLikesUsers = false;
            }
        },
        openFullLikesModal(articulo) {
            document.body.classList.add('modal-open');
            this.showFullLikesModal = true;
            this.totalLikesCount = articulo.likes;
            this.currentArticleId = articulo.id;
            this.cargarTodosLosUsuariosLikes(articulo.id);
        },
        closeFullLikesModal() {
            document.body.classList.remove('modal-open');
            this.showFullLikesModal = false;
            this.currentArticleId = null;
        },
        async cargarTodosLosUsuariosLikes(articuloId) {
            try {
                this.loadingAllLikesUsers = true;
                
                const idUsuarioActual = window.BLOGUI_USER_ID || 0;
                let response = await axios.get(
                    `${global_apiserver}/public/blogui/articulo/likes-users/?id_articulo=${articuloId}&id_usuario=${idUsuarioActual}`
                );
                
                if (response.data && response.data.data) {
                    const usuarios = response.data.data;
                    
                    // Para cada usuario, verificar si el usuario actual ya lo sigue
                    const usuariosConSeguimiento = await Promise.all(usuarios.map(async (usuario) => {
                        if (!usuario) return null;
                        return {
                            id: usuario.ID,
                            nombre: usuario.BLOQUEADO ? 'Usuario bloqueado' : (usuario.NOMBRE || 'Sin nombre'),
                            username: usuario.BLOQUEADO ? 'usuario_bloqueado' : (usuario.USUARIO || 'usuario'),
                            avatar: usuario.BLOQUEADO ? './assets/images/perfil_cuadrado.svg' : 
                                (usuario.FOTO_PERFIL ? (global_reposerver + '/public/' + usuario.FOTO_PERFIL) : './assets/images/perfil_cuadrado.svg'),
                            esSeguido: usuario.BLOQUEADO ? false : (usuario.esSeguido || false),
                            bloqueado: usuario.BLOQUEADO || false
                        };
                    }));
                    
                    // Filtrar usuarios nulos
                    this.seguidos = usuariosConSeguimiento.filter(usuario => usuario !== null);
                    
                    this.allLikesUsers = usuariosConSeguimiento;
                    this.totalLikesCount = usuariosConSeguimiento.length;
                } else {
                    this.allLikesUsers = [];
                    this.totalLikesCount = 0;
                }
            } catch (error) {
                console.error('Error al cargar todos los usuarios que dieron like:', error);
                this.allLikesUsers = [];
                this.totalLikesCount = 0;
            } finally {
                this.loadingAllLikesUsers = false;
            }
        },
        goToUserProfile(userId) {
            window.open(`<?php echo $ref_rel ?>perfil?id=${userId}`, '_blank');
        },
        async followUser() {               
            // Mostrar mensaje de login
            Swal.fire({
                title: '<strong>¡Debes iniciar sesión para seguir a alguien!</strong>',
                showConfirmButton: true,
                showCancelButton: true,
                focusConfirm: false,
                confirmButtonText: 'Iniciar sesion',
                cancelButtonText: 'Cancelar',
                customClass: {
                    popup: 'swal-alertasesion-bg',
                    actions: 'swal-alertasesion-actions',
                    cancelButton: 'swal-alerta-sesion-cancel',
                    confirmButton: 'swal-alerta-sesion-confirm'
                },
                buttonsStyling: false,
                padding: '0',
                width: '100%',
                didOpen: () => {
                    document.activeElement.blur();
                }
                }).then((result) => {  
                if (result.isConfirmed) {
                    window.location.href = './login'; 
                }
                    });
            return;
        },
        checkIsMobile: function() {
            this.isMobile = window.innerWidth <= 1023 ? 1 : 0;
        },
        updateSaveStatus(data) {
            // Actualizar el estado de guardado en el artículo correspondiente
            const articulo = this.articulos.find(a => a.id === data.id_articulo);
            if (articulo) {
                articulo.isSave = data.isSaved;
            }
        },
        async guardarBlogui(articulo) {
            // Verificar si el usuario está logueado
            if (!window.isUserAuthenticated()) {
                this.guardarNoSesion();
                return;
            }

            try {
                let id_usuario = window.BLOGUI_USER_ID;
                articulo.isSave = true;
                
                let bloguiSave = {
                    autor: id_usuario,
                    idarticulo: articulo.id,
                };
                
                let response = await axios.post(`${global_apiserver}/public/blogui/guardar/`, bloguiSave);
            } catch (error) {
                console.error('Error al guardar:', error);
                articulo.isSave = false;
            }
        },
        async quitarGuardado(articulo) {
            // Verificar si el usuario está logueado
            if (!window.isUserAuthenticated()) {
                this.guardarNoSesion();
                return;
            }

            try {
                let id_usuario = window.BLOGUI_USER_ID;
                let response = await axios.put(`${global_apiserver}/public/blogui/guardado?id=${articulo.id}&autor=${id_usuario}`);
                articulo.isSave = false;
            } catch (error) {
                console.error('Error al quitar guardado:', error);
            }
        },
        resolveGroupBannerUrl(banner) {
            if (!banner) {
                return null;
            }
            const raw = String(banner).trim();
            if (!raw) {
                return null;
            }
            if (/^https?:\/\//i.test(raw)) {
                return raw;
            }
            if (/^\/\//.test(raw)) {
                const protocol = typeof window !== 'undefined' && window.location ? window.location.protocol : 'https:';
                return `${protocol}${raw}`;
            }
            const cleaned = raw.replace(/^\/+/, '');
            const pathWithoutPublic = cleaned.replace(/^public\//i, '');
            const finalPath = pathWithoutPublic ? `public/${pathWithoutPublic}` : 'public';
            if (this.global_reposerver) {
                const base = this.global_reposerver.replace(/\/$/, '');
                return `${base}/${finalPath}`;
            }
            return `/${finalPath}`;
        },
        abrirModalGruposLectura() {
            try {
                this.mostrarModalGlobal = false;
                this.mostrarModalGruposLectura = true;
                if (!this.gruposLecturaLoaded && !this.gruposLecturaLoading) {
                    this.cargarGruposLectura();
                }
            } catch (e) {
                console.error('Error al abrir el modal de grupos de lectura:', e);
            }
        },
        volverDesdeGruposLectura() {
            this.mostrarModalGruposLectura = false;
            this.mostrarModalGlobal = true;
        },
        cerrarModalGruposLectura() {
            this.mostrarModalGruposLectura = false;
        },
        async cargarGruposLectura() {
            if (this.gruposLecturaLoading) {
                return;
            }
            const userId = this.usuarioId || window.BLOGUI_USER_ID || null;
            if (!userId) {
                this.gruposLectura = [];
                this.gruposLecturaLoaded = true;
                return;
            }

            this.gruposLecturaLoading = true;
            this.gruposLecturaError = '';

            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/grupos/obtener-grupos`, {
                    params: {
                        miembro_id: userId,
                        filtrar_por_miembro: true
                    }
                });
                if (response && response.data && response.data.response === 'success') {
                    const data = Array.isArray(response.data.data) ? response.data.data : [];
                    this.gruposLectura = data;
                    this.gruposLecturaLoaded = true;
                } else {
                    this.gruposLectura = [];
                    this.gruposLecturaLoaded = false;
                    this.gruposLecturaError = (response && response.data && response.data.message) || 'No se pudieron cargar tus grupos.';
                }
            } catch (error) {
                console.error('Error al cargar grupos de lectura:', error);
                this.gruposLectura = [];
                this.gruposLecturaLoaded = false;
                this.gruposLecturaError = (error && error.response && error.response.data && error.response.data.message) || 'No se pudieron cargar tus grupos.';
            } finally {
                this.gruposLecturaLoading = false;
            }
        },
        abrirModalDesdeHijo(url, articuloId = null, privacidad = null, urlToken = null) {
                try {
const parsedUrl = new URL(url, window.location.origin);
        const id = articuloId || parsedUrl.searchParams.get('id');
        
        // 2. GUARDAR EL ESTADO
        this.privacidadArticuloActual = parseInt(privacidad) || 0;
        this.urlTokenArticuloActual = urlToken || null;
        this.articuloIdParaGrupo = id; // <--- AHORA SÍ, 'id' está definido.
        
        // 3. CONSTRUIR LA URL
        const pathname = window.location.pathname;
        const newPathname = pathname.replace(/\/(inicio|mis-articulos|guardados|perfil)$/, '/articulo');
        const baseUrl = window.location.origin + newPathname;
                    
                    if (privacidad == 2 && urlToken) {
                        this.enlaceCompartir = `${baseUrl}?id=${id}&token=${urlToken}`;
                    } else {
                        this.enlaceCompartir = id ? `${baseUrl}?id=${id}` : baseUrl;
                    }

                    this.$nextTick(() => {
                        const input = document.getElementById('input-link');
                        if (input) {
                            input.value = this.enlaceCompartir;
                        }
                    });

                    this.mostrarModalGlobal = true;
                    
                    this.$nextTick(() => {
                        const modal = document.getElementById('modal-compartir');
                        if (modal) {
                            modal.classList.add('mostrar');
                        }
                    });
                    
                    this.$nextTick(() => {
                        const modal = document.getElementById('modal-compartir');
                        const mainApp = document.getElementById('vue-app');
                        if (mainApp) {
                            const mainStyle = window.getComputedStyle(mainApp);
                            if (mainStyle.display === 'none' || mainApp.style.display === 'none') {
                                mainApp.style.display = 'block';
                            }
                        }
                        if (modal) {
                            const parent = modal.parentElement;
                            if (parent) {
                                const parentStyle = window.getComputedStyle(parent);
                                if (parentStyle.display === 'none') {
                                    parent.style.display = 'block';
                                }
                            }
                            
                            setTimeout(() => {
                                const computedStyleAfter = window.getComputedStyle(modal);
                                if (computedStyleAfter.display === 'none' || modal.style.display === 'none') {
                                    modal.style.display = 'block';
                                    modal.style.visibility = 'visible';
                                    modal.style.opacity = '1';
                                }
                            }, 100);
                        }
                    });
                } catch (e) {
                    console.error("[inicio.js] ERROR en abrirModalDesdeHijo:", e);
                }
            },
            cerrarModal() {
                const urlParams = new URLSearchParams(window.location.search);
                const tagParam = urlParams.get('tag');
                const categoriaParam = urlParams.get('categoria');
                const noHaySesion = !window.isUserAuthenticated();
                
                this.mostrarModalGlobal = false;
                this.$nextTick(() => {
                    const modal = document.getElementById('modal-compartir');
                    if (modal) {
                        modal.classList.remove('mostrar');
                        modal.style.display = 'none';
                        modal.style.visibility = 'hidden';
                        modal.style.opacity = '0';
                    }
                });
                
                if (noHaySesion && (tagParam || categoriaParam)) {
                    const loader = document.getElementById('contenido-loader');
                    if (loader) {
                        loader.style.opacity = '1';
                        loader.style.visibility = 'visible';
                    }
                    document.body.classList.add('no-scroll');
                    window.location.href = './inicio';
                }
            },
                    copiarDesdeModal() {
            const input = document.getElementById("input-link");
            if (input) {
                try {
                    input.value = this.enlaceCompartir; 
                    input.select();
                    input.setSelectionRange(0, 99999); 

                    navigator.clipboard.writeText(this.enlaceCompartir).then(() => {
                       Swal.fire({
                            title: '<strong>CORRECTO</strong>',
                            html: '<p>Se ha copiado el enlace correctamente</p>',
                            icon: 'success',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                                title: 'swal2-custom-title',
                                htmlContainer: 'swal2-custom-content',
                            }
                            });
                        });
                    } catch (error) {
                        console.error("Error al copiar:", error);
                    }
                } else {
                    console.error("Elemento #input-link no encontrado.");
                }
            },
                    copiarEnlace() {
            navigator.clipboard.writeText(this.enlaceCompartir).then(() => {
                // Enlace copiado exitosamente
            }).catch(err => {
                console.error("Error al copiar el enlace:", err);
            });
        },
            abrirInstagram() {
                const isAndroid = /Android/i.test(navigator.userAgent);
                const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);
                const webUrlDirect = `https://www.instagram.com/direct/inbox/`;
                const webUrlFallback = `https://www.instagram.com/`;
                
                let appUrl;
                if (isIOS) {
                    appUrl = `instagram://direct-inbox`;
                } else if (isAndroid) {
                    appUrl = `intent://direct-inbox#Intent;package=com.instagram.android;scheme=instagram;end;`;
                } else {
                    window.open(webUrlDirect, '_blank');
                    return;
                }
                
                let appOpened = false;
                let timeoutId;
                
                const checkAppOpened = () => {
                    if (document.hidden || document.webkitHidden) {
                        appOpened = true;
                        if (timeoutId) clearTimeout(timeoutId);
                    }
                };
                
                const openWebFallback = () => {
                    if (!appOpened) {
                        try {
                            window.open(webUrlDirect, '_blank');
                        } catch (e) {
                            window.open(webUrlFallback, '_blank');
                        }
                    }
                };
                
                document.addEventListener('visibilitychange', checkAppOpened);
                window.addEventListener('blur', checkAppOpened);
                window.addEventListener('pagehide', checkAppOpened);
                
                timeoutId = setTimeout(openWebFallback, 2000);
                
                try {
                    const iframe = document.createElement('iframe');
                    iframe.style.display = 'none';
                    iframe.style.width = '1px';
                    iframe.style.height = '1px';
                    iframe.src = appUrl;
                    document.body.appendChild(iframe);
                    
                    setTimeout(() => {
                        document.body.removeChild(iframe);
                        if (!appOpened) {
                            window.location.href = appUrl;
                        }
                    }, 500);
                } catch (e) {
                    window.location.href = appUrl;
                }
                
                setTimeout(() => {
                    document.removeEventListener('visibilitychange', checkAppOpened);
                    window.removeEventListener('blur', checkAppOpened);
                    window.removeEventListener('pagehide', checkAppOpened);
                }, 3000);
            },
                    compartirRed(red) {

                const url = encodeURIComponent(this.enlaceCompartir); // Usa enlaceCompartir

                let link = "";
                let esMovil = /android|iphone|ipad|ipod/i.test(navigator.userAgent);
                switch (red) {
                    case "whatsapp":
                        link = `https://api.whatsapp.com/send?text=${url}`;
                        break;
                    case "facebook":
                        if (esMovil) {
                            link = `fb://share?link=${url}`;
                            setTimeout(() => {
                                window.location.href = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                            }, 2000);
                        } else {
                            link = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                        }
                        break;
                    case "instaStories":
                        navigator.clipboard.writeText(this.enlaceCompartir).then(() => {
                            this.cerrarModal();
                            // Mostrar alerta de éxito
                            Swal.fire({
                                title: "¡Enlace copiado! 🔗",
                                html: `<img src="./assets/images/icono-instagram.png" 
                                alt="Instagram" style="width: 64px; margin-bottom: 10px;"> 
                                <p style="color: #333333;">Abre Instagram y pégalo en tu historia usando el sticker de enlace.</p>`,
                                confirmButtonText: "Abrir Instagram",
                                showCancelButton: true,
                                cancelButtonText: "Cancelar",
                                confirmButtonColor: "#E2988F",
                                customClass: {
                                    confirmButton: 'confirmar-instagram'
                                }     
                            }).then((result) => {
                            if (result.isConfirmed) {
                                this.abrirInstagram();
                            } else if (result.isDismissed) {
                                this.abrirModalDesdeHijo(); // Reabre el modal si cancela
                            }
                            });
                        }).catch((err) => {
                            console.error("Error al copiar el enlace:", err);
                            Swal.fire("Error", "No se pudo copiar el enlace.", "error");
                        });
                        break;
                    case "twitter":
                        link = `https://twitter.com/intent/tweet?url=${url}`;
                        break;
                    case "telegram":
                        link = `https://t.me/share/url?url=${url}`;
                        break;
                    case "messenger":
                        if (esMovil) {
                            link = `fb-messenger://share?link=${url}`;
                        } else {
                            link = `https://www.messenger.com/share?link=${url}`;
                        }
                        break;
                    default:
                        console.error("Red no soportada");
                        return;
                }
                if (link) {
                    const ventana = window.open(link, "_blank", "width=600,height=600");
                    if (!ventana) {
                        alert("Permite las ventanas emergentes para compartir en redes sociales.");
                    }
                }
            },
        async realizarBusquedaGeneral(termino) {
            this.mostrarBotonEscribir = false;
            document.body.classList.add('no-scroll');
            const loader = document.getElementById('contenido-loader');
            if (loader) {
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
            }
            document.getElementById('vue-app').classList.add('hidden-contenido');

            this.mensajeSinArticulos = '';
            this.mensajeNoSiguePerfiles = '';
            
            const titleContainer = document.getElementById('title-container');
            const heroSection = document.getElementById('seccion-contenido');
            if (titleContainer) titleContainer.style.display = 'none';
            if (heroSection) heroSection.style.display = 'none';

            try {
                let usuario_id = window.isUserAuthenticated() ? window.BLOGUI_USER_ID : 0;
                let response = await axios.get(`${global_apiserver}/public/blogui/buscar-general?s=${encodeURIComponent(termino)}&usuario_id=${usuario_id}`);
                if (response.data.response === "success" && response.data.data && response.data.data.length > 0) {
                    this.articulos = await this.procesarArticulos(response.data.data);
                } else {
                    this.articulos = [];
                    this.mensajeSinArticulos = `No se encontraron artículos para "${termino}"`;
                }
                this.hayMasArticulos = false; // No hay paginación al buscar
                this.filtrandoPorTag = false;
                this.tagActivo = null;
                this.categoria = null;
                this.filtrandoPorBusqueda = true;
                this.terminoBusqueda = termino;
            } catch (error) {
                console.error("Error al realizar búsqueda general:", error);
                this.articulos = [];
                this.mensajeSinArticulos = "Error al realizar la búsqueda";
            } finally {
                document.body.classList.remove('no-scroll');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                document.getElementById('vue-app').classList.remove('hidden-contenido');
            }
        },
        reactivarCuenta(){
            window.location.href = "./confi-perfil";
        },
        limpiarBusquedaGeneral() {
            // Si el usuario no está logueado, recargar la página completa
            if (!localStorage.getItem('usuario')) {
                window.location.href = './inicio';
                return;
            }
            
            this.filtrandoPorBusqueda = false;
            this.terminoBusqueda = null;
            
            // Limpiar la URL cuando estamos en inicio
            if (window.location.search.includes('busqueda=')) {
                window.history.replaceState(null, null, window.location.pathname);
            }
            
            this.$nextTick(() => {
                this.articulosCategoria(this.categoriaAnterior || -2);
            });
        },

        abrirModalApelacionConId(idNum) {
  this.idReporteApelacion = idNum;
  this.mostrarModalApelacion = true;
  const qs = `?accion=apelar&id_reporte=${encodeURIComponent(idNum)}`;
  window.history.replaceState({}, document.title, window.location.pathname + qs);
},
cerrarModalApelacion: function() {
  this.mostrarModalApelacion = false;
  this.estadoApelacion = 'inicial';
  this.textoApelacion = '';


  sessionStorage.removeItem(APPEAL_STORAGE_KEY);
  window.history.replaceState({}, document.title, window.location.pathname);
},


enviarApelacion() {
  if (this.estadoApelacion === 'cargando') return;
  if (isAppealSubmitted(this.idReporteApelacion)) {
    this.estadoApelacion = 'ya_enviada';
    return;
  }

  const texto = (this.textoApelacion || '').trim();
  if (!Number.isInteger(this.idReporteApelacion) || this.idReporteApelacion <= 0) {
    this.mensajeErrorApelacion = 'Reporte no válido. Abre de nuevo el enlace del correo.';
    this.estadoApelacion = 'error';
    return;
  }
  if (texto.length < 20) {
    this.mensajeErrorApelacion = 'Tu apelación necesita al menos 20 caracteres.';
    this.estadoApelacion = 'error';
    return;
  }

  this.estadoApelacion = 'cargando';

  axios.post(`${global_apiserver}/public/blogui/comentario/crear-apelacion`, {
    id_reporte: this.idReporteApelacion,
    texto_apelacion: texto
  })
  .then((resp) => {
    const d = resp.data || {};

    if (d.response === 'success') {
      if (d.already_exists) {
        this.estadoApelacion = 'ya_enviada';
        markAppealSubmitted(this.idReporteApelacion); 
      } else {
        this.estadoApelacion = 'exito';
        markAppealSubmitted(this.idReporteApelacion);
        this.textoApelacion = '';
      }
      window.history.replaceState({}, document.title, window.location.pathname);

    } else {
      const msg = (d.message || '').toLowerCase();
      if (msg.includes('ya se ha enviado una apelación')) {
        this.estadoApelacion = 'ya_enviada';
        markAppealSubmitted(this.idReporteApelacion);
      } else {
        this.mensajeErrorApelacion = d.message || 'No pudimos registrar tu apelación.';
        this.estadoApelacion = 'error';
      }
    }
  })
  .catch((err) => {
    console.error('Error al enviar apelación:', err);
    this.mensajeErrorApelacion = 'No se pudo conectar con el servidor. Intenta más tarde.';
    this.estadoApelacion = 'error';
  });
},
        async verificarAnuncios() {
            try {
                const id_usuario = await this.getUsuario();
                if (id_usuario) {
                    const res = await axios.get(`${global_apiserver}/public/blogui/actualizaciones`);
                    
                    if (res.data.response === "success") {
                        const anuncios = res.data.data.filter(item => item.TIPO_CONTENIDO === 'anuncio');
                        
                        if (anuncios.length > 0) {
                            for (const anuncio of anuncios) {
                                const esVisto = await this.verificarAnuncioVisto(anuncio.ID, id_usuario);
                                
                                if (!esVisto) {
                                    let tipos = [];
                                    
                                    try {
                                        tipos = typeof anuncio.TIPOS === 'string' ? JSON.parse(anuncio.TIPOS) : anuncio.TIPOS;
                                    } catch (e) {
                                        console.error('Error al parsear TIPOS:', e);
                                        tipos = [];
                                    }
                                    
                                    // Mapeo de emojis por tipo
                                    const emojiMap = {
                                        'novedades': '🚀',
                                        'comunidad': '⭐️',
                                        'reto': '🎯',
                                        'textip': '💡',
                                        'próximos pasos': '📅'
                                    };
                                    
                                    // Asegurar que cada tipo tenga su emoji correcto
                                    tipos = tipos.map(tipo => {
                                        const tipoNormalizado = tipo.tipo_personalizado.toLowerCase();
                                        let emoji = tipo.emoji_tipo;
                                        
                                        // Buscar coincidencias en el mapa
                                        for (const [key, value] of Object.entries(emojiMap)) {
                                            if (tipoNormalizado.includes(key)) {
                                                emoji = value;
                                                break;
                                            }
                                        }
                                        
                                        return {
                                            ...tipo,
                                            emoji_tipo: emoji || '📢'
                                        };
                                    });
                                    
                                    this.announcementsInfo.titulo = anuncio.TITULO || "Anuncios importantes";
                                    this.announcementsInfo.descripcion = anuncio.DESCRIPCION || "";
                                    this.announcementsInfo.tipos = tipos;
                                    this.announcementsInfo.urlVideo = anuncio.VIDEO_URL || "";
                                    this.announcementsInfo.anuncioId = anuncio.ID;
                                    
                                    this.showAnnouncementsModal = true;
                                    break;
                                }
                            }
                        }
                    }
                }
            } catch (err) {
                console.error("Error al verificar anuncios:", err);
            }
        },

        async verificarAnuncioVisto(anuncioId, userId) {
            try {
                const verificacion = await axios.get(`${global_apiserver}/public/blogui/usuario/actualizaciones`, {
                    params: {
                        id_usuario: userId,
                        id_actualizacion: anuncioId
                    }
                });
                return verificacion.data.response === "success" && verificacion.data.data.mostrar_modal === false;
            } catch (err) {
                console.error('Error al verificar si el anuncio fue visto', err);
                return false; 
            }
        },

        acknowledgeAnnouncement: async function() {
            try {
                let id_usuario = window.BLOGUI_USER_ID;
                await axios.post(`${global_apiserver}/public/blogui/usuario/actualizaciones`, {
                    id_usuario: id_usuario,
                    id_actualizacion: this.announcementsInfo.anuncioId
                });

                this.showAnnouncementsModal = false;
                this.announcementsInfo.videoEmbedVisible = false;
            } catch (err) {
                console.error('Error al marcar anuncio como visto:', err);
            }
        },

        closeAnnouncementsModal: function() {
            this.showAnnouncementsModal = false;
            this.announcementsInfo.videoEmbedVisible = false;
        },

        showAnnouncementsVideo: function() {
            this.announcementsInfo.videoEmbedVisible = true;
        },

        navegarArticuloConContexto: function(articulo) {
            let url = `articulo?id=${articulo.id}&edit=false&progreso_lectura=${articulo.PROGRESO_LECTURA || 0}`;
            
            if(this.filtrandoPorTag && this.tagActivo)
            {
                url += `&contexto=tag&tag=${encodeURIComponent(this.tagActivo)}`;
            }
            else if(this.filtrandoPorCategoria && this.categoriaActiva)
            {
                url += `&contexto=categoria&categoria_id=${this.categoriaActiva.id}`;
            }
            else if(this.categoria !== -1 && this.categoria !== -2 && this.categoria !== -3 && this.categoria > 0)
            {
                url += `&contexto=categoria&categoria_id=${this.categoria}`;
            }
            
            window.location.href = url;
        },

        async compartirEnGrupo(grupo) {
            if (this.cargandoMasArticulos) return;

            // 1. Obtener los IDs del artículo y del usuario
            const articuloId = this.articuloIdParaGrupo; 
            const userId = this.usuarioId || window.BLOGUI_USER_ID || null;
            const articuloUrl = this.enlaceCompartir;
            
            // Verificación de parámetros (ajustada para el nuevo estado)
            if (!articuloId || !userId) {
                Swal.fire('Error', 'No se pudo identificar el artículo o tu usuario. Intenta cerrar y abrir el modal de compartir.', 'error');
                return;
            }

            try {
                this.cargandoMasArticulos = true;
                
                // 2. Preparar el payload (usando los parámetros de tu API)
                const payload = {
                    id_grupo: grupo.id_grupo,
                    id_articulo: Number(articuloId), // Convertir a número para seguridad
                    id_usuario: userId,
                    enlace_articulo: articuloUrl 
                };

                // 3. Llamada al API (¡ENDPOINT CORREGIDO!)
                const response = await axios.post(`${global_apiserver}/public/blogui/grupos-publicaciones/compartir`, payload);

                if (response.data && response.data.response === 'success') {
                    Swal.fire({
                        title: '¡Compartido!',
                        html: `<p>El artículo se ha publicado en el grupo <strong>${grupo.nombre_grupo}</strong>.</p>`,
                        icon: 'success',
                        toast: true,
                        position: 'top-right',
                        showConfirmButton: false,
                        timer: 3000,
                        customClass: { popup: 'swal2-toast' }
                    });
                    this.cerrarModalGruposLectura();
                    this.mostrarModalGlobal = false; // Cerrar el modal de compartir principal también
                } else {
                    const msg = (response.data && response.data.message) || 'Error al compartir en el grupo.';
                    Swal.fire('Error', msg, 'error');
                }

            } catch (error) {
                // Esto debería capturar el error 404/Web service not found, pero si lo rompe, es otra cosa.
                console.error('Error al compartir en grupo:', error);
                
                const errorMsg = (error.response && error.response.data && error.response.data.message) 
                    ? error.response.data.message 
                    : 'Error de red o del servidor. Intenta de nuevo.';
                    
                Swal.fire('Error', errorMsg, 'error');
            } finally {
                this.cargandoMasArticulos = false;
            }
        },

iniciarTutorial() {
    if (!window.driver || !window.driver.js) return;
    const driver = window.driver.js.driver;
    
    const stepsList = [
        { popover: { title: '¡Bienvenido a Blogui!', description: 'Descubre las funciones más importantes para compartir tus ideas y conectar con la comunidad.', side: 'center', align: 'center' } },
        { element: '.card-inicio_art-container', popover: { title: 'Aquí comienza la lectura', description: 'Haz clic en cualquier tarjeta para leer la historia completa, dar like o guardarla.', side: 'top', align: 'center' } },
        { element: '#categories', popover: { title: 'Personaliza tu feed', description: 'Alterna entre "Para ti", lo que publican tus seguidos o explora contenido nuevo.', side: 'bottom', align: 'center' } },
        { element: '#writeButton', popover: { title: 'Empieza a escribir', description: 'Este es tu botón mágico. Siempre estará visible en la parte superior.', side: 'bottom', align: 'center' } },
        { element: '#vue-app', popover: { title: '¡Todo listo!', description: 'Ya conoces lo esencial. ¡Disfruta de Blogui y empieza a crear!', side: 'center', align: 'center' } }
    ];

    const driverObj = driver({
        showProgress: true,
        animate: true,
        allowClose: true,
        overlayColor: 'rgba(0, 0, 0, 0.95)',
        stagePadding: 0,
        disableActiveInteraction: true,
        doneBtnText: '¡Vamos!',
        nextBtnText: 'Siguiente',
        prevBtnText: 'Anterior',
        steps: stepsList,
        onCloseClick: () => {
            driverObj.destroy(); // TACHE: Solo cierra
        },
        onNextClick: () => {
            const currentIndex = driverObj.getActiveIndex();
            if (currentIndex === stepsList.length - 1) {
                this.marcarTutorialComoVisto(); // FINAL: Guarda en BD
                driverObj.destroy();
            } else {
                driverObj.moveNext();
            }
        },
        onHighlightStarted: (element) => {
            if (element && element.id === 'writeButton') {
                element.classList.add('tutorial-focus-button');
            }
        },
        onDeselected: (element) => {
            if (element && element.id === 'writeButton') {
                element.classList.remove('tutorial-focus-button');
            }
        },
        onPopoverRendered: (popover) => {
            const footer = popover.wrapper.querySelector('.driver-popover-footer');
            if (footer) {
                const existingDots = footer.querySelector('.custom-driver-dots');
                if (existingDots) existingDots.remove();
                
                const dotsContainer = document.createElement('div');
                dotsContainer.className = 'custom-driver-dots';
                
                const currentStepIndex = driverObj.getActiveIndex(); 
                stepsList.forEach((_, index) => {
                    const dot = document.createElement('div');
                    dot.className = 'custom-driver-dot';
                    if (index === currentStepIndex) dot.classList.add('active');
                    dotsContainer.appendChild(dot);
                });
                
                footer.insertBefore(dotsContainer, footer.firstChild);
                
                const prevBtn = popover.wrapper.querySelector('.driver-popover-prev-btn');
                if (prevBtn) {
                    prevBtn.style.visibility = currentStepIndex === 0 ? 'hidden' : 'visible';
                }
            }
        }
    });

    driverObj.drive();
},

async verificarSiDebeMostrarTutorial() {
    // Si hay otro modal abierto (anuncios, etc), no estorbar
    if (this.showAnnouncementsModal || this.showEpicModal || this.mostrarModalGlobal) return;

    if (!window.isUserAuthenticated()) return;

    try {
        const idUsuario = window.BLOGUI_USER_ID;
        const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${idUsuario}`);
        
        if (response.data.response === 'success') {
            const user = response.data.data;
            let vistos = {};

            if (user.TUTORIALES_VISTOS) {
                try {
                    // Si ya es objeto lo usa, si es string lo parsea
                    vistos = typeof user.TUTORIALES_VISTOS === 'string' 
                        ? JSON.parse(user.TUTORIALES_VISTOS) 
                        : user.TUTORIALES_VISTOS;
                } catch (e) { vistos = {}; }
            }

            // LANZAR TUTORIAL: Solo si la llave específica de esta página NO está en el JSON
            if (!vistos || !vistos[this.tutorialKey]) {
                setTimeout(() => {
                    this.iniciarTutorial();
                }, 500);
            }
        }
    } catch (error) {
        console.error("Error al verificar tutorial:", error);
    }
},


async marcarTutorialComoVisto() {
    try {
        const idUsuario = window.BLOGUI_USER_ID;
        await axios.put(`${global_apiserver}/public/blogui/usuario/tutorial-visto`, {
            id_usuario: idUsuario,
            tutorial_key: this.tutorialKey
        });
        console.log(`Tutorial ${this.tutorialKey} marcado como visto.`);
    } catch (error) {
        console.error("Error al guardar visto:", error);
    }
},


    },
    filters:{
        formatTime(minute){
            if(!minute) return "0";
            if(minute<1){
                return Math.round(minute*60) + " seg";
            }
    
            if(minute> 59 ){
                return Math.round(minute/60) + " hr";
            }
            return Math.round(minute);
            
        }
    }
});

// Script para cargar challenges en la landing
if (document.getElementById('vue-challenges')) {
    var appChallengesLanding = new Vue({
        el: '#vue-challenges',
        data: {
            challenges: [],
            mostrarModalCompartirChallenge: false,
            enlaceCompartirChallenge: ''
        },
        mounted: async function() {
            await this.get_challenges();
        },
        methods: {
            get_challenges: async function() {
                let response = await axios.get(`${global_apiserver}/public/blogui/challenges/?landing=true`);
                if(response.data.response === "success") {
                    this.challenges = response.data.data
                        .filter(c => (c.ESTADO === 'activo' || c.ESTADO === 'finalizado'))
                        .map(challenge => {
                            let imagenUrl = null;
                            if(challenge.IMAGEN) {
                                if(/^https?:\/\//i.test(challenge.IMAGEN)) {
                                    imagenUrl = challenge.IMAGEN;
                                } else {
                                    imagenUrl = `${global_reposerver}/public/${challenge.IMAGEN}`;
                                }
                            }
                            return {
                                ID: challenge.ID,
                                TITULO: challenge.TITULO,
                                DESCRIPCION: challenge.DESCRIPCION,
                                TAG: challenge.TAG,
                                ESTADO: challenge.ESTADO,
                                ID_CATEGORIA: challenge.ID_CATEGORIA || null,
                                CATEGORIA_NOMBRE: challenge.CATEGORIA_NOMBRE,
                                IMAGEN: imagenUrl,
                                PARTICIPANTES: challenge.PARTICIPANTES || 0,
                                PUBLICACIONES: challenge.PUBLICACIONES || 0,
                                COLOR_ICONO: '#F1928D'
                            };
                        });
                }
            },
            abrirModalCompartirChallenge: function(challenge) {
                const protocol = window.location.protocol;
                const host = window.location.host;
                const pathParts = window.location.pathname.split('/');
                const baseIndex = pathParts.findIndex(part => part === 'blogui.com.mx');
                let basePath = '';
                if (baseIndex !== -1) {
                    basePath = pathParts.slice(0, baseIndex + 1).join('/');
                }
                const url = `${protocol}//${host}${basePath}/challenges?share=${challenge.ID}`;
                this.enlaceCompartirChallenge = url;
                this.mostrarModalCompartirChallenge = true;
                this.$nextTick(() => {
                    const input = document.getElementById('input-link-challenge');
                    if (input) {
                        input.value = this.enlaceCompartirChallenge;
                    }
                });
            },
            cerrarModalCompartirChallenge: function() {
                this.mostrarModalCompartirChallenge = false;
            },
            copiarEnlaceChallenge: function() {
                const input = document.getElementById('input-link-challenge');
                if (!input || !this.enlaceCompartirChallenge) {
                    return;
                }
                try {
                    input.select();
                    input.setSelectionRange(0, 99999);
                    navigator.clipboard.writeText(this.enlaceCompartirChallenge).then(() => {
                        Swal.fire({
                            title: '<strong>CORRECTO</strong>',
                            html: '<p>Se ha copiado el enlace correctamente</p>',
                            icon: 'success',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                                title: 'swal2-custom-title',
                                htmlContainer: 'swal2-custom-text'
                            }
                        });
                    });
                } catch (error) {
                    console.error("Error al copiar el enlace del challenge:", error);
                }
            },
            abrirInstagram: function() {
                const isAndroid = /Android/i.test(navigator.userAgent);
                const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);
                const webUrlDirect = `https://www.instagram.com/direct/inbox/`;
                const webUrlFallback = `https://www.instagram.com/`;
                
                let appUrl;
                if (isIOS) {
                    appUrl = `instagram://direct-inbox`;
                } else if (isAndroid) {
                    appUrl = `intent://direct-inbox#Intent;package=com.instagram.android;scheme=instagram;end;`;
                } else {
                    window.open(webUrlDirect, '_blank');
                    return;
                }
                
                let appOpened = false;
                let timeoutId;
                
                const checkAppOpened = () => {
                    if (document.hidden || document.webkitHidden) {
                        appOpened = true;
                        if (timeoutId) clearTimeout(timeoutId);
                    }
                };
                
                const openWebFallback = () => {
                    if (!appOpened) {
                        try {
                            window.open(webUrlDirect, '_blank');
                        } catch (e) {
                            window.open(webUrlFallback, '_blank');
                        }
                    }
                };
                
                document.addEventListener('visibilitychange', checkAppOpened);
                window.addEventListener('blur', checkAppOpened);
                window.addEventListener('pagehide', checkAppOpened);
                
                timeoutId = setTimeout(openWebFallback, 2000);
                
                try {
                    const iframe = document.createElement('iframe');
                    iframe.style.display = 'none';
                    iframe.style.width = '1px';
                    iframe.style.height = '1px';
                    iframe.src = appUrl;
                    document.body.appendChild(iframe);
                    
                    setTimeout(() => {
                        document.body.removeChild(iframe);
                        if (!appOpened) {
                            window.location.href = appUrl;
                        }
                    }, 500);
                } catch (e) {
                    window.location.href = appUrl;
                }
                
                setTimeout(() => {
                    document.removeEventListener('visibilitychange', checkAppOpened);
                    window.removeEventListener('blur', checkAppOpened);
                    window.removeEventListener('pagehide', checkAppOpened);
                }, 3000);
            },
            compartirRedChallenge: function(red) {
                if (!this.enlaceCompartirChallenge) {
                    return;
                }
                const url = encodeURIComponent(this.enlaceCompartirChallenge);
                let link = "";
                const esMovil = /android|iphone|ipad|ipod/i.test(navigator.userAgent);
                switch (red) {
                    case "whatsapp":
                        link = `https://api.whatsapp.com/send?text=${url}`;
                        break;
                    case "facebook":
                        if (esMovil) {
                            link = `fb://share?link=${url}`;
                            setTimeout(() => {
                                window.location.href = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                            }, 2000);
                        } else {
                            link = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                        }
                        break;
                    case "instaStories":
                        navigator.clipboard.writeText(this.enlaceCompartirChallenge).then(() => {
                            Swal.fire({
                                title: "¡Enlace copiado! 🔗",
                                html: `<img src="./assets/images/icono-instagram.png" alt="Instagram" style="width: 64px; margin-bottom: 10px;"> <p style="color: #333333;">Abre Instagram y pégalo en tu historia usando el sticker de enlace.</p>`,
                                confirmButtonText: "Abrir Instagram",
                                showCancelButton: true,
                                cancelButtonText: "Cancelar",
                                confirmButtonColor: "#E2988F",
                                customClass: {
                                    confirmButton: 'confirmar-instagram'
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    this.abrirInstagram();
                                }
                            });
                        }).catch((err) => {
                            console.error("Error al copiar el enlace:", err);
                            Swal.fire("Error", "No se pudo copiar el enlace.", "error");
                        });
                        return;
                    case "twitter":
                        link = `https://twitter.com/intent/tweet?url=${url}`;
                        break;
                    case "telegram":
                        link = `https://t.me/share/url?url=${url}`;
                        break;
                    default:
                        return;
                }
                if (link) {
                    window.open(link, "_blank", "width=600,height=600");
                }
            },
            irAChallengeCompartido: function(id) {
                window.location.href = './challenges?share=' + id;
            },
            irAChallenges: function() {
                window.location.href = './challenges';
            },
            irAFeedTag: function(tag) {
                if(!tag) {
                    return;
                }
                var tag_limpio = tag.trim();
                if(tag_limpio.charAt(0) === '#') {
                    tag_limpio = tag_limpio.substring(1);
                }
                window.location.href = './inicio?tag=' + encodeURIComponent(tag_limpio);
            },
            irAFeedCategoria: function(id_categoria) {
                if(!id_categoria) {
                    return;
                }
                window.location.href = './inicio?categoria=' + encodeURIComponent(id_categoria);
            }
        }
    });
}

// // Función para obtener artículos en progreso de lectura
// async function obtenerProgresoLectura() {
//     console.log("Obtención de progreso de lectura iniciada");

//     // Obtener el ID del usuario logueado desde localStorage
//     let id_usuario = localStorage.getItem('id-usuario');

//     if (!id_usuario) {
//         console.error('Usuario no logueado');
//         Swal.fire({
//             icon: 'error',
//             title: 'Error',
//             text: 'Por favor, inicia sesión nuevamente para ver el progreso de lectura.',
//         });
//         return; // Salir de la función si no hay usuario logueado
//     }

//     // Limpiar el id_usuario y convertirlo a número
//     const idUsuarioNum = parseInt(id_usuario.trim().replace(/"/g, ''), 10); // Eliminar comillas y espacios

//     // Mostrar el ID del usuario logueado
//     console.log(`Usuario logueado: ${idUsuarioNum}`);

//     if (isNaN(idUsuarioNum)) {
//         console.error('ID de usuario no es un número válido:', id_usuario);
//         Swal.fire({
//             icon: 'error',
//             title: 'Error',
//             text: 'ID de usuario no válido. Por favor, inicia sesión nuevamente.',
//         });
//         return; 
//     }

//     try {
//         // Realizar la solicitud GET al servidor
//         const response = await axios.get(`${global_apiserver}/public/blogui/progreso_lectura?user_id=${idUsuarioNum}`);

//         console.log('Respuesta del servidor:', response);

//         if (response.data.response === 'success') {
            

//             const heroArticlesSection = document.getElementById('hero-articles');
//             heroArticlesSection.innerHTML = ''; // Limpiar artículos anteriores
//             app.articulosLecturas = response.data.data;
            

//             // response.data.data.forEach(article => {
//             //     const articleElement = document.createElement('article');
//             //     articleElement.className = 'hero-article'; 

//             //     articleElement.innerHTML = `
//             //         <div class="hero-text">
//             //             <a class="hero-text-link" href="${refRel}articulo?id=${article.ID_ARTICULO}&edit=false">
//             //                 <p class="font-tios">${article.TITULO}</p>
//             //             </a>
//             //         </div>
//             //         <div class="progress-container">
//             //             <div class="progress-indicator" style="width: ${article.PROGRESO_LECTURA}%;"></div>
//             //         </div>
//             //     `;
//             //     heroArticlesSection.appendChild(articleElement);
//             // });
//         } else {
//             Swal.fire({
//                 icon: 'error',
//                 title: 'Error al obtener el progreso de lectura',
//                 text: response.data.message || 'No se pudo obtener el progreso de lectura. Intenta nuevamente.',
//             });
//         }
//     } catch (err) {
//         console.error('Error al realizar la solicitud:', err);
//         if (err.response) {
//             console.error('Error del servidor:', err.response.data);
//             Swal.fire({
//                 icon: 'error',
//                 title: 'Error al obtener el progreso de lectura',
//                 text: `Error del servidor: ${err.response.data.message || 'Hubo un problema al obtener el progreso. Intenta nuevamente.'}`,
//             });
//         } else {
//             console.error('Error de Conexión:', err);
//         }
//     }
// }

// // Llamar a la función al cargar el DOM
// document.addEventListener("DOMContentLoaded", obtenerProgresoLectura);
