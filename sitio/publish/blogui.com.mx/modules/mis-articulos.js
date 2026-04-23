axios.defaults.headers.common['token'] = global_token; // for all requests

let appArticulo = new Vue({
    el: "#mis-articulos-app",
    data: {
        mostrarModalGlobal: false,
        enlaceCompartir: "",
        privacidadArticuloActual: 0,
        urlTokenArticuloActual: null,
        mostrarImagenGrande: false,
        articulos: [],
        articulosFiltrados: [],
        totalSeguidores: 0, 
        usuario:{
            NOMBRE:'',
            BIOGRAFIA:'',
            USUARIO:'',
            FOTO_PERFIL:'',
            ID: null,
            INSIGNIA: "0"
        },
        fotoPerfil:null,
        fotoPerfilPut:"",
        categorias: [],
        categoriasUsuario: [],
        categoriaUsuarioActiva: null, // null => Todos
        articulosBase: [], // copia base para filtros
        borradoresBase: [],
        categorias_filtro: [], //Chips seleccionados por el usuario
        visibility: 1,
        categoria: "",
        botonSeleccionado: 0,
        borradores:[],
        vistaBorrador: true,
        vistaInvitaciones: false,
        articulosInvitados: [],
        modalVisible: false,
        existingFotoPerfil:false,
        global_reposerver: global_reposerver,
        maxLength: null,
        modalVisible2:false,
        showComent: false,
        idUsuario: null,
        usuarioId: null,
        articuloActual: null,
        totalSeguidores: 0,
        articulo: Object,
        usuarioCargado: false,
        mostrarBannerPublicado: false,
        idArticuloPublicado: null,
        mostrarModalCompartir: false,
        urlCompartirBlogui: "",
        datosCargados: false,
        redesSociales: [],
        opcionesRedes: [],
        usuario_insignia_valor: 0,
        usuario_tiene_insignia: false,
        mostrarDropdownCategorias: false,
        opcionesRedes: [],
        mostrarModalGruposLectura: false,
        gruposLectura: [],
        gruposLecturaLoading: false,
        gruposLecturaLoaded: false,
        gruposLecturaError: '',
        buscarGruposLectura: '',
        idArticuloCompartir: null,
        totalEscritores: 0,
        totalBloguisSitio: 0,
        limiteInicialBorradores: 10,
        limiteInicialArticulos: 10,
        cantidadCargarMas: 10,
        borradoresVisibles: [],
        articulosVisibles: [],
    },
mounted: function () {
    window.waitForBloguiSession(async () => {
        await this.getUser(); // solo una vez
        await this.fetchInsignia();
        await Promise.all([
            this.getTotalSeguidores(),
            this.cargarCategorias(),
            this.cargarCategoriasUsuario(),
            this.getArticulos(),
            this.obtenerColoresArticulos(),
            this.getRedesUsuario()
        ]);
        window.dispatchEvent(new CustomEvent('blogui-refresh-challenge-banner'));
        if(this.usuario && (this.usuario.OFICIAL == 2 || this.usuario.OFICIAL == '2')) {
            await this.getEstadisticasSitio();
        }
        if (typeof appNav !== 'undefined' && appNav && typeof appNav.loadChallengeBanner === 'function') {
            appNav.awaitingArticleBanner = false;
            appNav.loadChallengeBanner();
        }
        const params = new URLSearchParams(window.location.search);

    // Mostrar banner si el blogui fue recién publicado
    if (params.get("publicado") === "true" && params.get("id")) {
        this.mostrarBannerPublicado = true;
        this.idArticuloPublicado = params.get("id");
        let pathname = window.location.pathname;
        let newPathname= pathname.replace("mis-articulos","articulo");
        this.urlCompartirBlogui= `${ window.location.origin}${newPathname}?id=${this.idArticuloPublicado}&edit=false`;

        const cleanUrl = window.location.origin + window.location.pathname;
        window.history.replaceState({}, document.title, cleanUrl);

        Swal.fire({
            title: '<strong>Tu Blogui ha sido publicado con éxito</strong>',
            html: `
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                <span></span>
                <a href="#" onclick="compartirAlPublicar()" style="display: inline-flex; align-items: center;">
                <svg width="24" height="24" style="margin-left: auto;">
                    <use href="#share-white"></use>
                </svg>
                </a>
            </div>
            `,
            icon: 'success',
            showConfirmButton: false,
            toast: true,
            position: 'top-right',
            timer: 7000,
            customClass: {
                popup: 'swal2-toast',
                title: 'swal2-custom-title',
                htmlContainer: 'swal2-custom-text',
            },


        });
        window.compartirAlPublicar= this.compartirAlPublicar;

    }

    // Ejecutar después de que getArticulos() termine
    if (params.get('borradores') === 'true') {
        this.showBorrador(); 
    } else {
        this.nonShowBorrador(); 
    }

    setTimeout(() => {
         const loader = document.getElementById('contenido-loader');
         if (loader) {
             loader.style.opacity = '0';
             loader.style.visibility = 'hidden';
         }
         document.getElementById('vue-articulos').classList.remove('hidden-contenido');
         // Marcar que los datos están completamente cargados
         this.datosCargados = true;
     }, 500);
     
    });
},

    watch:{
        bio() { this.checkWordCount(); }
    },
    computed: {
        
        totalArticulos() {
            // Propiedad computada que devuelve la longitud del array de artículos
            return this.articulos.length;
        },
        textoArticulos() {
            return this.totalArticulos === 1 ? 'Blogui' : 'Bloguis';
        },
        textoSeguidores() {
            return this.totalSeguidores === 1 ? 'Seguidor' : 'Seguidores';
        },
        wordCount() {
            return this.usuario.BIOGRAFIA.trim().split(/[\s]+/).filter(Boolean).length;
        },
        ancladoComputed() {
            console.log('articulos anclados=', this.articulos[0].ANCLADO);
            return this.articulos[0].ANCLADO === 1;
        },
        saveComputed: {
            get() {
                return this.articulo && this.articulo.isSave === 1;
            },
            set(value) {
                if (this.articulo) {
                    this.articulo.isSave = value ? 1 : 0;
                }
            }
        },
        menuCategoriasMisArticulos() {
            const base = this.vistaBorrador
                ? (Array.isArray(this.articulosBase) && this.articulosBase.length ? this.articulosBase : this.articulos)
                : (Array.isArray(this.borradoresBase) && this.borradoresBase.length ? this.borradoresBase : this.borradores);

            const articulosFuente = Array.isArray(base) ? base : [];

            if (articulosFuente.length === 0) {
                return [];
            }

            const categoriasDetectadas = new Map();

            articulosFuente.forEach(articulo => {
                const rawId = Number(articulo?.categoria?.id);
                const id = Number.isFinite(rawId) ? rawId : null;
                const tituloArticulo = (articulo?.categoria?.nombre_categoria || '').trim();

                if (!categoriasDetectadas.has(id)) {
                    categoriasDetectadas.set(id, { id, titulo: tituloArticulo });
                } else if (tituloArticulo.length > 0) {
                    categoriasDetectadas.set(id, { id, titulo: tituloArticulo });
                }
            });

            if (Array.isArray(this.categoriasUsuario)) {
                this.categoriasUsuario.forEach(cat => {
                    const id = Number.isFinite(cat.id) ? cat.id : null;
                    const titulo = (cat.titulo || '').trim();
                    if (!titulo.length) return;

                    if (!categoriasDetectadas.has(id)) {
                        categoriasDetectadas.set(id, { id, titulo });
                    } else {
                        const existente = categoriasDetectadas.get(id);
                        if (!existente.titulo.length) {
                            categoriasDetectadas.set(id, { id, titulo });
                        }
                    }
                });
            }

            const categoriasFinales = [];
            const llaves = new Set();

            categoriasDetectadas.forEach(cat => {
                const titulo = (cat.titulo || '').trim();
                const llave = cat.id ?? `null-${titulo}`;
                if (titulo.length > 0 && !llaves.has(llave)) {
                    llaves.add(llave);
                    categoriasFinales.push({ id: cat.id, titulo, esTodos: false, esUnico: false });
                }
            });

            if (categoriasFinales.length === 0) {
                return [];
            }

            if (categoriasFinales.length === 1) {
                return [{ ...categoriasFinales[0], esUnico: true }];
            }

            return [
                { id: null, titulo: 'Todos', esTodos: true, esUnico: false },
                ...categoriasFinales
            ];
        },
        menuCategoriasMisArticulosEsUnico() {
            return this.menuCategoriasMisArticulos.length === 1 && !this.menuCategoriasMisArticulos[0].esTodos;
        },
        perfilUrl() {
            if (!this.usuarioCargado || !this.usuarioId) {
                return '#'; 
            }
            
            const currentUrl = window.location.origin + window.location.pathname;
            const basePath = currentUrl.substring(0, currentUrl.lastIndexOf('/'));
            const userId = this.usuarioId;
            
            const finalUrl = `${basePath}/perfil?id=${userId}`;
            
            return finalUrl;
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
        },
        hayMasBorradores() {
            return this.borradoresVisibles.length < this.borradores.length;
        },
        hayMasArticulos() {
            return this.articulosVisibles.length < this.articulos.length;
        },
    },
    beforeDestroy() {
        document.getElementById('vue-articulos').classList.add('hidden-contenido');
        document.body.classList.add('no-scroll');
        const loader = document.getElementById('contenido-loader');     
        if (loader) {
            loader.style.opacity = '1';
            loader.style.visibility = 'visible';
        }
    },
    methods: {
        // Helpers para iconos SVG (Wattpad/Onlyfans)
        isSvgIcon(icono) {
            return typeof icono === 'string' && icono.indexOf('svg:') === 0;
        },
        getSvgKey(icono) {
            if (!this.isSvgIcon(icono)) {
                return '';
            }
            return (icono.split(':')[1] || '').toLowerCase();
        },
        getSvgClass(icono) {
            const key = this.getSvgKey(icono);
            return key ? `svg-icon--${key}` : '';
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
        cargarCategoriasUsuario: async function () {
            try {
                const userId = this.usuarioId;
                if (!userId) return;
                const resp = await axios.get(`${global_apiserver}/public/blogui/categorias_usuario?id_usuario=${userId}`);
                if (resp.data && resp.data.response === 'success' && Array.isArray(resp.data.data)) {
                    const categoriasProcesadas = resp.data.data
                        .map(item => {
                            const idNumerico = Number(item.ID);
                            const titulo = (item.NOMBRE || '').trim();
                            return {
                                id: Number.isFinite(idNumerico) ? idNumerico : null,
                                titulo
                            };
                        })
                        .filter(cat => cat.titulo.length > 0);

                    const categoriasUnicas = [];
                    const llaves = new Set();

                    categoriasProcesadas.forEach(cat => {
                        const llave = cat.id ?? `null-${cat.titulo}`;
                        if (!llaves.has(llave)) {
                            llaves.add(llave);
                            categoriasUnicas.push(cat);
                        }
                    });

                    this.categoriasUsuario = categoriasUnicas;
                } else {
                    this.categoriasUsuario = [];
                }
            } catch (e) {
                console.error('Error cargando categorías del usuario:', e);
                this.categoriasUsuario = [];
            }
        },
        esCategoriaUsuarioActiva(id) {
            if (this.menuCategoriasMisArticulosEsUnico) {
                const unico = this.menuCategoriasMisArticulos[0];
                const unicoId = unico ? unico.id : null;
                if (unico && !unico.esTodos) {
                    return this.categoriaUsuarioActiva === null || this.categoriaUsuarioActiva === unicoId;
                }
            }
            return this.categoriaUsuarioActiva === id;
        },
        seleccionarCategoriaUsuario(id) {
            this.categoriaUsuarioActiva = id;

            const base = this.vistaBorrador ? this.articulosBase : this.borradoresBase;
            if (!base || base.length === 0) {
                if (this.vistaBorrador) {
                    this.articulosVisibles = [];
                } else {
                    this.borradoresVisibles = [];
                }
                return;
            }

            if (id === null) {
                if (this.vistaBorrador) {
                    this.articulos = base.slice();
                    this.actualizarArticulosVisibles();
                } else {
                    this.borradores = base.slice();
                    this.actualizarBorradoresVisibles();
                }
                return;
            }

            const idNum = Number(id);
            const filtrados = base.filter(a => {
                const catId = a.categoria?.id;
                return catId !== null && catId !== undefined && Number(catId) === idNum;
            });
            
            if (this.vistaBorrador) {
                this.articulos = filtrados;
                this.actualizarArticulosVisibles();
            } else {
                this.borradores = filtrados;
                this.actualizarBorradoresVisibles();
            }
        },
        actualizarBorradoresVisibles() {
            const limite = Math.min(this.limiteInicialBorradores, this.borradores.length);
            this.borradoresVisibles = this.borradores.slice(0, limite);
        },
        actualizarArticulosVisibles() {
            const limite = Math.min(this.limiteInicialArticulos, this.articulos.length);
            this.articulosVisibles = this.articulos.slice(0, limite);
        },
        cargarMasBorradores() {
            const siguienteLimite = this.borradoresVisibles.length + this.cantidadCargarMas;
            this.borradoresVisibles = this.borradores.slice(0, siguienteLimite);
        },
        cargarMasArticulos() {
            const siguienteLimite = this.articulosVisibles.length + this.cantidadCargarMas;
            this.articulosVisibles = this.articulos.slice(0, siguienteLimite);
        },
        getRedesUsuario: async function () {
            try {
                if (!window.BLOGUI_USER_ID) {
                    console.warn('ID de usuario no disponible');
                    return;
                }
    
                const response = await axios.get(`${global_apiserver}/public/blogui/redes-sociales/usuario/?usuarioId=${window.BLOGUI_USER_ID}`);
    
                if (response.data && response.data.response === "success") {
                    if (response.data.data && response.data.data.length > 0) {
                        this.redesSociales = response.data.data.filter(red => red.ACTIVO == 1);
                    }
                } else {
                    console.error('Error al obtener las redes del usuario:', response.data.message);
                }
            } catch (error) {
                console.error('Error en la petición para obtener redes del usuario:', error);
            }
        },
        expandirFoto() {
            if (this.fotoPerfil && this.fotoPerfil !== './assets/images/perfil.svg') {
            this.mostrarImagenGrande = true;
            }
        },
        compartirAlPublicar() { 
            this.abrirModalDesdeHijo(this.urlCompartirBlogui);
        },
abrirModalDesdeHijo(url, articuloId = null, privacidad = null, urlToken = null) {
    try {
        // 1. Determinar el ID del artículo desde la URL o el parámetro
        let id;
        if (url === this.urlCompartirBlogui) {
            // Caso 1: Viene del toast de recién publicado
            id = this.idArticuloPublicado;
            this.enlaceCompartir = this.urlCompartirBlogui;
        } else {
            // Caso 2: Viene de una tarjeta de artículo (componente hijo)
            const parsedUrl = new URL(url, window.location.origin);
            id = articuloId || parsedUrl.searchParams.get('id');
            
            const pathname = window.location.pathname;
            const newPathname = pathname.replace(/\/(inicio|mis-articulos|guardados|perfil)$/, '/articulo');
            const baseUrl = window.location.origin + newPathname;

            if (privacidad == 2 && urlToken) {
                this.enlaceCompartir = `${baseUrl}?id=${id}&token=${urlToken}`;
            } else {
                this.enlaceCompartir = id ? `${baseUrl}?id=${id}` : baseUrl;
            }
        }

        // 2. Guardar el estado para el modal de grupos
        this.privacidadArticuloActual = privacidad || 0;
        this.urlTokenArticuloActual = urlToken || null;
        this.idArticuloCompartir = id; // <-- CLAVE: Guarda el ID aquí

        // 3. Mostrar el modal
        this.$nextTick(() => {
            const input = document.getElementById('input-link');
            if (input) input.value = this.enlaceCompartir;
        });
        this.mostrarModalGlobal = true;
        
        console.log("Modal abierto con enlace:", this.enlaceCompartir, "ID Artículo:", this.idArticuloCompartir);
    } catch (e) {
        console.error("URL inválida:", url, e);
    }
},

            cerrarModal() {
                console.log("Modal cerrado");
                this.mostrarModalGlobal = false;
            },
            copiarDesdeModal() {
                const input = document.getElementById("input-link");
                if (input) {
                    try {
                        input.value = this.enlaceCompartir; 
                        input.select();
                        input.setSelectionRange(0, 99999); 

                        navigator.clipboard.writeText(this.enlaceCompartir).then(() => {
                            console.log("¡Enlace copiado al portapapeles!");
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
                            const el = document.querySelector('.swal2-toast');
                            console.log("Enlace copiado:", this.enlaceCompartir);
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
                    console.log("¡Enlace copiado al portapapeles!");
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
                console.log("🔵 Botón de compartir presionado para:", red);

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
                            console.log("Enlace copiado para Instagram Stories:", url);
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
                                console.log("Usuario canceló la acción de abrir Instagram");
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
        cerrarImagenGrande() {
            this.mostrarImagenGrande = false;
        },
        irAPerfil: function (event) {
            event.preventDefault();
            
            // Obtener ID de usuario con fallbacks
            let userId = this.usuarioId || this.usuario?.ID;
            
            if (!userId || userId === 'undefined') {
                // Fallback 1: Intentar obtener de localStorage
                try {
                    const userData = JSON.parse(localStorage.getItem('usuario'));
                    if (userData && userData.ID) {
                        userId = userData.ID;
                    }
                } catch (e) {
                    console.log('No se pudo obtener ID de localStorage');
                }
            }
            
            if (!userId || userId === 'undefined') {
                // Fallback 2: Intentar obtener de las variables globales
                if (window.BLOGUI_USER_ID) {
                    userId = window.BLOGUI_USER_ID;
                }
            }
            
            if (!userId || userId === 'undefined') {
                console.log('No se pudo obtener ID de usuario, saltando navegación a perfil');
                return;
            }
            
            const currentUrl = window.location.origin + window.location.pathname;
            const basePath = currentUrl.substring(0, currentUrl.lastIndexOf('/'));
            const perfilUrl = `${basePath}/perfil?id=${userId}`;
            console.log('URL del perfil creada:', perfilUrl);
            
            window.location.href = perfilUrl;
        },
        cargarCategoria: async function (idCategoria) {
            try {
                if (!idCategoria) {
                    return {
                        id: null,
                        nombre_categoria: "Sin categoría" 
                    };
                }

                let response = await axios.get(`${global_apiserver}/public/blogui/categoria/${idCategoria}`);

                if (response.data && response.data.data && response.data.data.NOMBRE) {
                    return {
                        id: idCategoria,
                        nombre_categoria: response.data.data.NOMBRE 
                    };
                } else {
                    return {
                        id: idCategoria,
                        nombre_categoria: "Sin categoría"
                    };
                }

            } catch (error) {
                console.log(`Error al cargar la categoría ${idCategoria}:`, error);
                return {
                    id: idCategoria,
                    nombre_categoria: "Sin categoría"
                };
            }
        },

        cargarContenidoCompleto: async function (idArticulo) {
            try {
                if (!idArticulo) {
                    console.log('ID de artículo no proporcionado');
                    return "";
                }

                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/${idArticulo}`);

                if (response.data && response.data.data && response.data.data.CONTENIDO) {
                    // CAMBIO: Usar limpiarContenidoCompleto en lugar de limpiarHTML
                    let contenidoCompleto = this.limpiarContenidoCompleto(response.data.data.CONTENIDO || response.data.data.DESCRIPCION || "");
                    return contenidoCompleto;
                } else {
                    console.log(`No se encontró contenido para el artículo ${idArticulo}`);
                    return "";
                }

            } catch (error) {
                console.log(`Error al cargar contenido completo del artículo ${idArticulo}:`, error);
                return "";
            }
        },

        cargarContenidosCompletos: async function (idsArticulos) {
            try {
                const contenidosPromises = idsArticulos.map(async (id) => {
                    if (!id) return { id: id, contenidoCompleto: "" };

                    try {
                        let response = await axios.get(`${global_apiserver}/public/blogui/articulo/${id}`);
                        let contenidoCompleto = "";

                        if (response.data?.data?.CONTENIDO) {
                            // CAMBIO: Usar this.limpiarContenidoCompleto en lugar de limpiarHTML
                            contenidoCompleto = this.limpiarContenidoCompleto(response.data.data.CONTENIDO || response.data.data.DESCRIPCION || "");
                        }

                        return {
                            id: id,
                            contenidoCompleto: contenidoCompleto
                        };
                    } catch (error) {
                        console.log(`Error al cargar contenido completo del artículo ${id}:`, error);
                        return { id: id, contenidoCompleto: "" };
                    }
                });

                return await Promise.all(contenidosPromises);
            } catch (error) {
                console.error('Error cargando contenidos completos:', error);
                return [];
            }
        },

        limpiarContenidoCompleto: function (contenido) {
            if (!contenido) return "";

            let contenidoLimpio = contenido;

            const entidadesHTML = {
                '&lt;': '<',
                '&gt;': '>',
                '&amp;': '&',
                '&quot;': '"',
                '&#39;': "'",
                '&apos;': "'",
                '&nbsp;': ' ',
                '&mdash;': '—',
                '&ndash;': '–',
                '&hellip;': '…',
                '&copy;': '©',
                '&reg;': '®',
                '&trade;': '™',
                '&laquo;': '«',
                '&raquo;': '»',
                '&bull;': '•'
            };

            for (const [entidad, caracter] of Object.entries(entidadesHTML)) {
                contenidoLimpio = contenidoLimpio.replace(new RegExp(entidad, 'g'), caracter);
            }

            contenidoLimpio = contenidoLimpio.replace(/&#(\d+);/g, (match, dec) => {
                return String.fromCharCode(dec);
            });
            contenidoLimpio = contenidoLimpio.replace(/&#x([0-9A-Fa-f]+);/g, (match, hex) => {
                return String.fromCharCode(parseInt(hex, 16));
            });

            contenidoLimpio = contenidoLimpio.replace(/<!--[\s\S]*?-->/g, '');
            contenidoLimpio = contenidoLimpio.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '');
            contenidoLimpio = contenidoLimpio.replace(/<style\b[^<]*(?:(?!<\/style>)<[^<]*)*<\/style>/gi, '');
            contenidoLimpio = contenidoLimpio.replace(/<[^>]*>/g, '');
            contenidoLimpio = contenidoLimpio
                .replace(/\s+/g, ' ')              
                .replace(/\n\s*\n/g, '\n')        
                .replace(/^\s+|\s+$/g, '')    
                .trim();

            return contenidoLimpio;
        },

        cargarDatosAutor: async function (autorId) {
            try {
                if (!autorId) return null;

                let response = await axios.get(`${global_apiserver}/public/blogui/autor/${autorId}`);

                if (response.data && response.data.data) {
                    const autor = response.data.data;
                    return {
                        id: autor.ID,
                        nombre: autor.NOMBRE_USUARIO || "Sin nombre",
                        nombreCompleto: autor.NOMBRE_USUARIO || autor.USUARIO, 
                        username: autor.USUARIO,
                        biografia: autor.BIOGRAFIA || "",
                        seguidores: autor.SEGUIDORES || 0,
                        imagen: autor.FOTO_PERFIL ?
                            (global_reposerver + '/public/' + autor.FOTO_PERFIL) :
                            './assets/images/perfil_cuadrado.svg'
                    };
                }

                return null;
            } catch (error) {
                console.error(`Error al cargar datos del autor ${autorId}:`, error);
                return null;
            }
        },

        cargarBiografiaAutor: async function (autorId) {
            try {
                if (!autorId) return "";

                let response = await axios.get(`${global_apiserver}/public/blogui/autor/${autorId}/biografia`);

                if (response.data && response.data.data && response.data.data.BIOGRAFIA) {
                    return response.data.data.BIOGRAFIA;
                }

                return "";
            } catch (error) {
                console.error(`Error al cargar biografía del autor ${autorId}:`, error);
                return "";
            }
        },

        cargarSeguidoresAutor: async function (autorId) {
            try {
                if (!autorId) return 0;

                let response = await axios.get(`${global_apiserver}/public/blogui/autor/${autorId}/seguidores`);

                if (response.data && response.data.data && typeof response.data.data.SEGUIDORES !== 'undefined') {
                    return parseInt(response.data.data.SEGUIDORES) || 0;
                }

                return 0;
            } catch (error) {
                console.error(`Error al cargar seguidores del autor ${autorId}:`, error);
                return 0;
            }
        },

        formatearSeguidores: function (numero) {
            if (!numero || numero === 0) return '0';

            if (numero >= 1000000) {
                return (numero / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
            } else if (numero >= 1000) {
                return (numero / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
            }

            return numero.toString();
        },

        inicializarAutor: async function () {
            if (this.id && (!this.biografiaAutor || !this.seguidores)) {
                try {
                    const datosAutor = await this.cargarDatosAutor(this.id);
                    if (datosAutor) {
                        if (!this.biografiaAutor && datosAutor.biografia) {
                            this.$emit('update-biografia', datosAutor.biografia);
                        }
                        if (!this.seguidores && datosAutor.seguidores) {
                            this.$emit('update-seguidores', datosAutor.seguidores);
                        }
                    }
                } catch (error) {
                    console.error('Error inicializando datos del autor:', error);
                }
            }
        },
        async obtenerColoresArticulos() {
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/colores`);   
                //console.log("Respuesta de colores:", response.data);
                
                if (response.data.response === 'success' && Array.isArray(response.data.data)) {
                    this.coloresArticulos = response.data.data.map(color => ({
                        id_color: color.ID, 
                        color_hex: color.VALOR_HEX
                    }));
                    //console.log("Colores disponibles:", this.coloresArticulos);
                } else {
                    console.log("No se pudieron obtener los colores disponibles");
                    this.coloresArticulos = [];
                }
            } catch (error) {
                console.error("Error al obtener los colores disponibles:", error.message);
                this.coloresArticulos = [];
            }
        },
        navegarArticulo(id) {
            // Asumiendo que progresoLectura puede ser undefined
                const refRel = "";
                const articleUrl = `${refRel}articulo?id=${id}&edit=false&progreso_lectura=0.00`;
                window.location.href = articleUrl;
        },
        async getUser(){
            // Usar solo las variables globales de PHP session
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => {
                        const confirmBtn = Swal.getConfirmButton();
                        if (confirmBtn) {
                            confirmBtn.onclick = () => {
                                window.location.href = './login';
                            };
                        }
                    }
                });
                return;
            }
            try{
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL || ''}`);
                this.usuario = responseUser.data.data;
                const esUsuarioActivo=responseUser.data.data.ACTIVO==1 ?? true;
                if (!esUsuarioActivo){
                    window.location.href = "./404";
                }
                this.usuarioId = this.usuario.ID;
                this.usuarioCargado = true;
                if (!this.usuario.FOTO_PERFIL) {
                    this.usuario.FOTO_PERFIL = './assets/images/perfil.svg';
                    this.fotoPerfilPut = null;
                } else {
                    this.fotoPerfilPut = this.usuario.FOTO_PERFIL;
                }
                if (!this.fotoPerfilPut) {
                    this.fotoPerfil = './assets/images/perfil.svg';
                } else {
                    this.fotoPerfil = global_reposerver + '/public/' + this.fotoPerfilPut;
                }
            } catch {
                window.location.href = "./404";
            }
        },
        async fetchInsignia() {
            const userId = this.usuarioId || window.BLOGUI_USER_ID;
            if (!userId) {
                this.usuario_insignia_valor = 0;
                this.usuario_tiene_insignia = false;
                return;
            }
            try {
                const resp = await axios.get(`${global_apiserver}/public/blogui/usuarios/${encodeURIComponent(userId)}/insignia`, {
                    withCredentials: true
                });
                if (resp.data && resp.data.response === 'success' && resp.data.data) {
                    const valor = Number(resp.data.data.insignia);
                    this.usuario_insignia_valor = Number.isNaN(valor) ? 0 : valor;
                } else {
                    this.usuario_insignia_valor = 0;
                }
            } catch (e) {
                console.error('No se pudo obtener insignia:', e);
                this.usuario_insignia_valor = 0;
            }
            this.usuario_tiene_insignia = this.usuario_insignia_valor === 2;
        },
        closeComents(){
            this.$root.$emit('close-comentarios');
            console.log('comentario cerrado', );
        },
        aplicarInsigniaLista(lista) {
            if (!Array.isArray(lista)) {
                return;
            }
            lista.forEach(item => {
                if (item && item.author) {
                    item.author.insignia = this.usuario_insignia_valor;
                }
            });
        },
        async getArticulos() {
            let userId = this.usuarioId;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => {
                        const confirmBtn = Swal.getConfirmButton();
                        if (confirmBtn) {
                            confirmBtn.onclick = () => {
                                window.location.href = './login';
                            };
                        }
                    }
                });
                return;
            }
            
            // En "Mis artículos" siempre es el usuario viendo sus propios artículos
            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${userId}&usuario_actual=${userId}`);
            let totalTime = 0;
            if (response.data.data) {

                let likesMap = new Map();
                let guardadosMap = new Map();

                if (window.BLOGUI_USER_ID) {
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

                for (const articulo of response.data.data) {
                    let dateObj;
                    let dateFormatted;
                    let month;

                    if (articulo.STATUS == 0) {
                        dateObj = new Date(articulo.FECHA_MODIFICACION);
                    } else {
                        dateObj = new Date(articulo.FECHA_PUBLICACION);
                    }
                    // fecha modificacion cambio
                    /*let fechaModificacion = articulo.FECHA_MODIFICACION ? new Date(articulo.FECHA_MODIFICACION) : null;
                    let fechaPublicacion = articulo.FECHA_PUBLICACION ? new Date(articulo.FECHA_PUBLICACION) : null;
                    let fechaModificacionFormateada = null;

                    if (
                        fechaModificacion &&
                        (!fechaPublicacion || fechaModificacion.getTime() !== fechaPublicacion.getTime())
                    ) {
                        let mesMod = fechaModificacion.toLocaleDateString("es-MX", { month: 'long' });
                        mesMod = mesMod.charAt(0).toUpperCase() + mesMod.slice(1);
                        let horaMinutos = fechaModificacion.toLocaleTimeString("es-MX", {
                            hour: "2-digit",
                            minute: "2-digit",
                            hour12: false
                        });
                        fechaModificacionFormateada = `Editado ${fechaModificacion.getDate()} de ${mesMod} ${horaMinutos}`;
                    }*/
                    // fecha edicion cambio
                    let fechaEdicionFormateada = null;
                    
                    if (articulo.FECHA_EDICION) {
                        const partes = articulo.FECHA_EDICION.split(/[- :]/);
                        const fechaEdicion = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                        
                        const nombresMeses = [
                            "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                        ];
                        
                        const dia = fechaEdicion.getUTCDate();
                        const mes = nombresMeses[fechaEdicion.getUTCMonth()];
                        const horas = fechaEdicion.getUTCHours().toString().padStart(2, '0');
                        const minutos = fechaEdicion.getUTCMinutes().toString().padStart(2, '0');
                        
                        fechaEdicionFormateada = `Editado ${dia} de ${mes} ${horas}:${minutos}`;
                    }
                    month = dateObj.toLocaleDateString("es-Mx", { month: 'long' });
                    month = month.charAt(0).toUpperCase() + month.slice(1);
                    dateFormatted = `${dateObj.getDate()} de ${month} ${dateObj.getFullYear()}`;

                    let isLike = false;
                    let isSave = false;

                    if (window.BLOGUI_USER_ID) {
                        isLike = likesMap.get(articulo.ID) || false;
                        isSave = guardadosMap.get(articulo.ID) || false;
                    } else {
                        isLike = articulo.LIKED || false;
                        isSave = articulo.SAVED || false;
                    }

                    let imagenPerfil = articulo.FOTO_PERFIL ?
                        (global_reposerver + '/public/' + articulo.FOTO_PERFIL) :
                        (this.fotoPerfilPut ? `${global_reposerver}/public/${this.fotoPerfilPut}` : './assets/images/perfil.svg');

                    const seguidores = articulo.SEGUIDORES ? this.formatearSeguidores(articulo.SEGUIDORES) : '0';

                    let articuloData = {
                        id: articulo.ID,
                        ia: articulo.ASISTIDO_IA,
                        titulo: articulo.TITULO,
                        contenido: this.limpiarContenidoCompleto(articulo.DESCRIPCION || ""),
                        contenidoCompleto: this.limpiarContenidoCompleto(articulo.CONTENIDO || articulo.DESCRIPCION || ""),
                        author: {
                            id: articulo.AUTHOR || articulo.ID_USUARIO,
                            nombre: articulo.NOMBRE_USUARIO || articulo.USUARIO,
                            username: articulo.USUARIO,
                            nombreCompleto: articulo.NOMBRE_USUARIO || articulo.USUARIO,
                            biografia: articulo.BIOGRAFIA || "",
                            seguidores: seguidores,
                            imagen: imagenPerfil,
                            insignia: String(this.usuario_insignia_valor) || '0',
                            verificado: [1, 2].includes(Number(articulo.OFICIAL || 0))
                        },
                        categoria: {
                            id: articulo.ID_CATEGORIA,
                            nombre_categoria: articulo.NOMBRE_CATEGORIA || articulo.NOMBRE || "Sin categoría"
                        },
                        fecha_publicacion: dateFormatted,
                        //fecha_modificacion: fechaModificacionFormateada, //fecha modificacion cambio
                        fecha_edicion: fechaEdicionFormateada, //fecha edicion cambio
                        likes: this.calcMiles(articulo.LIKES),
                        comentarios: this.calcMiles(articulo.COMENTARIOS),
                        vistas: this.calcMiles(articulo.VISTAS),
                        img: 'article-img2.png',
                        isLike: isLike,
                        isSave: isSave,
                        time: Math.round(articulo.TIEMPO_LECTURA),
                        estado: articulo.STATUS,
                        anclado: parseInt(articulo.ANCLADO),
                        fotoPerfil: imagenPerfil,
                        id_color: articulo.ID_COLOR || null,
                        color_hex: articulo.VALOR_HEX || "#000000",
                        destacado: articulo.DESTACADO || 0,
                        privacidad: articulo.PRIVACIDAD || 0,
                        urlToken: articulo.URL_TOKEN || null,
                        fechaOrden: dateObj,
                        color: this.articulos.length % 2 === 0 ? 'red-card' : 'white-card'
                    };

                    if (articulo.STATUS == 0) {
                        if (articulo.ANCLADO == 1) {
                            this.borradores.unshift(articuloData);
                        } else {
                            this.borradores.push(articuloData);
                        }
                    } else {
                        if (articulo.ANCLADO == 1) {
                            this.articulos.unshift(articuloData);
                        } else {
                            this.articulos.push(articuloData);
                        }
                    }
                }

                // Crear copias de los arrays para ordenarlos
                const borradoresOrdenados = [...this.borradores].sort((a, b) => {
                    // Si a está anclado y b no, a va primero
                    if (a.anclado === 1 && b.anclado !== 1) return -1;
                    // Si b está anclado y a no, b va primero
                    if (b.anclado === 1 && a.anclado !== 1) return 1;
                    // Si ambos tienen el mismo estado de anclaje, ordenar por fecha (más reciente primero)
                    return b.fechaOrden - a.fechaOrden;
                });

                const articulosOrdenados = [...this.articulos].sort((a, b) => {
                    // Si a está anclado y b no, a va primero
                    if (a.anclado === 1 && b.anclado !== 1) return -1;
                    // Si b está anclado y a no, b va primero
                    if (b.anclado === 1 && a.anclado !== 1) return 1;
                    // Si ambos tienen el mismo estado de anclaje, ordenar por fecha (más reciente primero)
                    return b.fechaOrden - a.fechaOrden;
                });

                this.borradores = [];
                this.articulos = [];
                this.aplicarInsigniaLista(borradoresOrdenados);
                this.aplicarInsigniaLista(articulosOrdenados);
                // Guardar copias base para filtros
                this.borradoresBase = borradoresOrdenados.slice();
                this.articulosBase = articulosOrdenados.slice();
                
                // Asignar los arrays ordenados
                    this.borradores = borradoresOrdenados;
                    this.articulos = articulosOrdenados;
                
                // Aplicar filtro de categoría desde URL
                this.aplicarFiltroCategoriaDesdeURL();
                
                // Actualizar arrays visibles según la vista activa
                if (this.vistaBorrador) {
                    this.actualizarArticulosVisibles();
                } else {
                    this.actualizarBorradoresVisibles();
                }
            }
        },

        verificarLikesBatch: async function (articulosIds) {
            try {
                const usuario = JSON.parse(localStorage.getItem('usuario'));
                const response = await axios.post(`${global_apiserver}/public/blogui/likes/batch`, {
                    usuario_id: usuario.id,
                    articulos_ids: articulosIds
                });
                return response.data.data || [];
            } catch (error) {
                console.log('Error verificando likes en lote:', error);
                return [];
            }
        },

        verificarGuardadosBatch: async function (articulosIds) {
            try {
                const usuario = JSON.parse(localStorage.getItem('usuario'));
                const response = await axios.post(`${global_apiserver}/public/blogui/guardados/batch`, {
                    usuario_id: usuario.id,
                    articulos_ids: articulosIds
                });
                return response.data.data || [];
            } catch (error) {
                console.log('Error verificando guardados en lote:', error);
                return [];
            }
        },   
        async getTotalSeguidores() {
            let userId = this.usuarioId;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => {
                        const confirmBtn = Swal.getConfirmButton();
                        if (confirmBtn) {
                            confirmBtn.onclick = () => {
                                window.location.href = './login';
                            };
                        }
                    }
                });
                return;
            }
            let response = await axios.get(`${global_apiserver}/public/blogui/usuario/followers/?ID_USUARIO=${userId}`);
            

            if (response.data && response.data.count !== undefined) {
                this.totalSeguidores = response.data.count;
            } else {
                console.error("La respuesta no contiene la propiedad count", response.data);
                this.totalSeguidores = 0;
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
        articulosCategoria: async function(idBtn){
            let boton = document.getElementById(idBtn)
            if(this.categoria == ""){
                boton.style = 'text-decoration: underline; ';
                this.categoria = boton.textContent;
                this.articulosFiltrados = this.articulos;
                this.articulos = [];                    
                this.botonSeleccionado = idBtn;
            }

            if(this.categoria != boton.textContent){
                document.getElementById(this.botonSeleccionado).style.textDecoration = '';

                // document.getElementById(idBtn).style.backgroundColor = 'rgba(241,146,141,0.5)';
                this.botonSeleccionado = idBtn;
                boton.style = 'text-decoration: underline; ';         
                this.categoria = boton.textContent;

            }
            this.articulos = [];
            this.articulosFiltrados.forEach( articulo => {
                if( articulo.categoria == this.categoria ){
                    this.articulos.push(articulo);
                }
            });

    
        },
        cambiarColor(color,id) {
            enlace = document.getElementById(id);
            
            if(id == this.botonSeleccionado){
                enlace.style.backgroundColor = 'rgba(241,146,141,0.5)';
            }else{
                enlace.style.backgroundColor = color;
            }
          },
        calcMiles(num) {
            if (num >= 1000 && num < 1000000) {
                return (num / 1000) + ' mil';
            } else if (num >= 1000000) {
                return (num / 1000000) + ' millones';
            }
            return num;
        },
        isImparElement(i) {
            let classes = ['short'];
                        
            if (i !== -1) {
                if (i % 2 === 0) {
                    classes.push('par'); 
                } else {
                    classes.push('impar'); 
                }
            }
            const isLastPar = i % 2 === 0 && i === this.articulos.length - 1;
            if (isLastPar) {
                classes.push('solito');
            }

            return classes.join(' ');
        },                             
        isImparElementBorrador(i) {
            let classes = ['short'];

            if (i !== -1) {
                if (i % 2 === 0) {
                    classes.push('par');
                } else {
                    classes.push('impar'); 
                }
            }
            const isLastPar = i % 2 === 0 && i === this.borradores.length - 1;
            if (isLastPar) {
                classes.push('solito');
            }
        
            return classes.join(' ');
        },        
        // funcionalidad para dar quitar likes
        async darLike(index,id_articulo){
            let userId = this.usuarioId;
            if (!userId) return;
            let response = await axios.post(`${global_apiserver}/public/blogui/articulo/like`,{id_usuario:userId,id_articulo});
            this.$nextTick(()=>{
                this.articulos[index].isLike=response.data.data.like;
                this.articulos[index].likes= response.data.data.count;
            });
        },
        async verificarLike(id_articulo){
            let userId = this.usuarioId;
            if (!userId) return false;
            let response =await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${userId}`);
            return response.data.like;
        },
        async quitarLike(index,id_articulo){
            let userId = this.usuarioId;
            if (!userId) return;
            let response=await axios.put(`${global_apiserver}/public/blogui/articulo/quitarlike`,{id_usuario:userId,id_articulo});
            this.$nextTick(()=>{
                this.articulos[index].isLike=response.data.data.like;
                this.articulos[index].likes= response.data.data.count;
            });

        },
        async verificarGuardado(id_articulo){
            let userId = this.usuarioId;
            if (!userId) return false;
            let response =await axios.get(`${global_apiserver}/public/blogui/guardado?id=${id_articulo}&autor=${userId}`);
            return response.data;
        },
        showBorrador(){
            this.vistaBorrador=false;
            this.vistaInvitaciones=false;
            this.mostrarDropdownCategorias = false;
            
            if (!this.borradoresBase || this.borradoresBase.length === 0) {
                this.borradoresVisibles = [];
                return;
            }
            
            if (this.categoriaUsuarioActiva === null) {
                this.borradores = this.borradoresBase.slice();
            } else {
                requestAnimationFrame(() => {
            this.seleccionarCategoriaUsuario(this.categoriaUsuarioActiva);
                    return;
                });
                return;
            }
            
            this.actualizarBorradoresVisibles();
        },
        nonShowBorrador(){
            this.vistaBorrador=true;
            this.vistaInvitaciones=false;
            this.mostrarDropdownCategorias = false;
            
            if (!this.articulosBase || this.articulosBase.length === 0) {
                this.articulosVisibles = [];
                return;
            }
            
            if (this.categoriaUsuarioActiva === null) {
                this.articulos = this.articulosBase.slice();
            } else {
                requestAnimationFrame(() => {
            this.seleccionarCategoriaUsuario(this.categoriaUsuarioActiva);
                    return;
                });
                return;
            }
            
            this.actualizarArticulosVisibles();
        },
        async mostrarInvitaciones(){
            this.vistaInvitaciones=true;
            this.vistaBorrador=false;
            await this.cargarArticulosInvitados();
        },
        ocultarInvitaciones(){
            this.vistaInvitaciones=false;
            this.vistaBorrador=true;
        },
        async cargarArticulosInvitados(){
            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/articulos-invitados?usuario_id=${window.BLOGUI_USER_ID || 0}`);
                
                if (response.data.response === 'success' && response.data.data) {
                    const articulos = response.data.data.map(item => {
                        let dateObj = new Date(item.FECHA_PUBLICACION);
                        let month = dateObj.toLocaleDateString("es-Mx", { month: 'long' });
                        month = month.charAt(0).toUpperCase() + month.slice(1);
                        let dateFormatted = `${dateObj.getDate()} de ${month} ${dateObj.getFullYear()}`;

                        let fechaEdicion = item.FECHA_EDICION ? new Date(item.FECHA_EDICION) : null;
                        let fechaPublicacion = item.FECHA_PUBLICACION ? new Date(item.FECHA_PUBLICACION) : null;
                        let fechaEdicionFormateada = null;

                        if (fechaEdicion && (!fechaPublicacion || fechaEdicion.getTime() !== fechaPublicacion.getTime())) {
                            let mesEdicion = fechaEdicion.toLocaleDateString("es-MX", { month: 'long' });
                            mesEdicion = mesEdicion.charAt(0).toUpperCase() + mesEdicion.slice(1);
                            let horaMinutos = fechaEdicion.toLocaleTimeString("es-MX", {
                                hour: "2-digit",
                                minute: "2-digit",
                                hour12: false
                            });
                            fechaEdicionFormateada = `Editado ${fechaEdicion.getDate()} de ${mesEdicion} ${horaMinutos}`;
                        }

                        let imagenPerfil = item.FOTO_PERFIL ?
                            (global_reposerver + '/public/' + item.FOTO_PERFIL) :
                            './assets/images/perfil.svg';

                        const seguidores = item.SEGUIDORES ? this.formatearSeguidores(item.SEGUIDORES) : '0';

                        return {
                            id: item.ID,
                            ia: item.ASISTIDO_IA,
                            titulo: item.TITULO,
                            contenido: this.limpiarContenidoCompleto(item.DESCRIPCION || ""),
                            contenidoCompleto: this.limpiarContenidoCompleto(item.CONTENIDO || item.DESCRIPCION || ""),
                            fecha_publicacion: dateFormatted,
                            fecha_edicion: fechaEdicionFormateada,
                            likes: this.calcMiles(item.LIKES),
                            comentarios: this.calcMiles(item.COMENTARIOS),
                            vistas: this.calcMiles(item.VISTAS),
                            time: Math.round(item.TIEMPO_LECTURA || 0),
                            estado: item.STATUS,
                            destacado: item.DESTACADO || 0,
                            anclado: parseInt(item.ANCLADO || 0),
                            categoria: {
                                id: item.ID_CATEGORIA,
                                nombre_categoria: item.NOMBRE_CATEGORIA || "Sin categoría"
                            },
                            privacidad: 1,
                            urlToken: item.URL_TOKEN || null,
                            fotoPerfil: imagenPerfil,
                            id_color: item.ID_COLOR || null,
                            color_hex: item.VALOR_HEX || "#000000",
                            isLike: false,
                            isSave: false,
                            author: {
                                id: item.AUTHOR,
                                nombre: item.NOMBRE_USUARIO || item.USUARIO,
                                username: item.USUARIO,
                                nombreCompleto: item.NOMBRE_USUARIO || item.USUARIO,
                                biografia: item.BIOGRAFIA || "",
                                seguidores: seguidores,
                                imagen: imagenPerfil,
                                insignia: this.usuario_insignia_valor || item.INSIGNIA || '0',
                                verificado: [1, 2].includes(Number(item.OFICIAL || 0))
                            },
                            fechaOrden: dateObj
                        };
                    });
                    
                    this.articulosInvitados = articulos;
                } else {
                    this.articulosInvitados = [];
                }
            } catch (error) {
                this.articulosInvitados = [];
            }
        },       
        dataURLToBlob: function (dataURL) {
            const byteString = atob(dataURL.split(',')[1]); 
            const arrayBuffer = new ArrayBuffer(byteString.length); 
            const uintArray = new Uint8Array(arrayBuffer);
        
            for (let i = 0; i < byteString.length; i++) {
                uintArray[i] = byteString.charCodeAt(i);
            }
        
            return new Blob([uintArray], { type: 'image/png' }); 
        },        
        comprimirImg(elementFile) {
            return new Promise((resolve, reject) => {
                const canvas = document.createElement("canvas");
                const nva_imagen = new Image();

                nva_imagen.onload = () => {
                    canvas.width = nva_imagen.width;
                    canvas.height = nva_imagen.height;
                    canvas.getContext("2d").drawImage(nva_imagen, 0, 0);
                    canvas.toBlob(
                        (blob) => {
                            if (blob === null) {
                                return reject(blob);
                            } else {
                                resolve(blob)
                            }
                        }, "image/webp", 0.5);
                }
                nva_imagen.src = URL.createObjectURL(elementFile)
            })
        },
        
    ajustarAltura() {
        this.$nextTick(() => { 
            const textarea = this.$refs.bio; 
            textarea.style.height = 'auto'; // Reiniciar la altura
            textarea.style.height = `${textarea.scrollHeight}px`; // Ajustarla al contenido
        }); 
    },
        checkWordCount(event) { 
            const words = this.usuario.BIOGRAFIA.trim().split(/\s+/).filter(Boolean);
            this.wordCount = words.length; console.log('word count =', this.wordCount);
            if (this.wordCount >= 36) { // Limitar el texto a las primeras 35 palabras 
                this.usuario.BIOGRAFIA = words.slice(0, 35).join(' '); 
                // Establecer la longitud máxima al número de caracteres actuales 
                this.maxLength = this.usuario.BIOGRAFIA.length; // Evitar que se escriba más, cancelando el evento 
            } else { // Restablecer el límite de longitud máximo 
                    this.maxLength = null; 
                } 
        },
        irAComunidad(seccion = null) {
            // Redirigir a la URL de la comunidad
            let url = './comunidad';         
            // Si estamos en móvil y se especificó una sección, añadir un parámetro a la URL
            if (seccion && window.innerWidth < 768) {  // Asumiendo 768px como punto de quiebre para móvil
                url += '?seccion=' + seccion;
            }           
            window.location.href = url;
        },
        getQueryParams: function (name) {
            let search = window.location.search;
            let queries = new URLSearchParams(search);
            if (!queries.has(name)) {
                return null;
            }
            return queries.get(name);
        },
        aplicarFiltroCategoriaDesdeURL: function () {
            const categoriaParam = this.getQueryParams('categoria');
            if (categoriaParam) {
                const categoriaId = Number(categoriaParam);
                this.$nextTick(() => {
                    this.seleccionarCategoriaUsuario(categoriaId);
                });
            }
        },


        async compartirEnGrupo(grupo) {
            if (!this.idArticuloCompartir || !this.usuarioId) {
                Swal.fire('Error', 'No se pudo identificar el artículo o el usuario para compartir.', 'error');
                return;
            }
            
            const idGrupo = grupo.id_grupo; // Sacamos el ID del objeto
            const nombreGrupo = grupo.nombre_grupo || 'el grupo';


            try {

                const payload = {
                    id_grupo: Number(idGrupo),
                    id_articulo: Number(this.idArticuloCompartir), 
                    id_usuario: Number(this.usuarioId) 
                };

                const response = await axios.post(
                    `${global_apiserver}/public/blogui/grupos-publicaciones/compartir`, 
                    payload
                );

                if (response.data && response.data.response === 'success') {
                    Swal.fire({
                        title: '¡Publicado!',
                        html: `<p>Artículo compartido correctamente en <strong>${nombreGrupo}</strong>.</p>`,
                        icon: 'success',
                        toast: true,
                        position: 'top-right',
                        showConfirmButton: false,
                        timer: 3000,
                        customClass: { popup: 'swal2-toast' },
                        background: '#1f8f5b', 
                        color: '#ffffff'
                    });
                    this.cerrarModalGruposLectura();
                    this.cerrarModal(); 
                } else {
                    const msg = (response.data && response.data.message) || 'Ocurrió un error al intentar compartir el artículo.';
                    Swal.fire('Aviso', msg, 'warning');
                }

            } catch (error) {
                const errorMessage = error.response?.data?.message || 'Error de conexión con el servidor.';
                Swal.fire({
                    icon: 'error',
                    title: 'No se pudo publicar',
                    text: errorMessage,
                    toast: true,
                    position: 'top-right',
                    background: '#F1928D',
                    color: '#ffffff',
                    showConfirmButton: false,
                    timer: 4000
                });
            }
        },

        async getEstadisticasSitio() {
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/stats/sitio/`);
                if(response.data && response.data.response === 'success' && response.data.data) {
                    this.totalEscritores = parseInt(response.data.data.total_escritores) || 0;
                    this.totalBloguisSitio = parseInt(response.data.data.total_bloguis) || 0;
                } else {
                    this.totalEscritores = 0;
                    this.totalBloguisSitio = 0;
                }
            } catch (error) {
                this.totalEscritores = 0;
                this.totalBloguisSitio = 0;
            }
        },

        formatearNumero(numero) {
            if(numero >= 1000000) {
                return (numero / 1000000).toFixed(1) + 'M';
            } else if(numero >= 1000) {
                return (numero / 1000).toFixed(1) + 'K';
            }
            return numero.toString();
        },

        compartirPerfil() {
            const currentUrl = window.location.origin + window.location.pathname;
            const basePath = currentUrl.substring(0, currentUrl.lastIndexOf('/'));
            const perfilUrl = `${basePath}/perfil?id=${this.usuarioId}`;
            this.enlaceCompartir = perfilUrl;
            this.mostrarModalGlobal = true;
            this.privacidadArticuloActual = 0;
            this.$nextTick(() => {
                const input = document.getElementById('input-link');
                if (input) input.value = this.enlaceCompartir;
            });
        },

    },
    filters:{
        toPublicate(value){
            newValue = value.replace('Publicado el','Programado para el')
            return  newValue
            
        },
        formatTime(minute) {
            if (!minute) return "0 min";
            if (minute < 1) {
                return (minute * 60).toFixed(1) + " seg";
            }

            if (minute > 59) {
                return (minute * 60).toFixed(1) + " hr";
            }
            return (minute - 0).toFixed(1) + " min";

        }
        
    },
    isImparElement(i) {
        if (i === 0 || (i % 2 === 0 && i === this.articulos.length - 1) || i==2) {
            return 'large';
        } else {
            return 'short';
        }
    },
    
});

function cambiarVistaPerfil(boton) {
    if( boton.classList == "boton-perfil activado" ){
        boton.classList.remove("activado");
    }else{
        const botones = document.querySelectorAll('.boton-perfil');
        botones.forEach(b => b.classList.remove('activado'));
        boton.classList.add('activado');
    }   
};

const misArticulosTutorialKey = 'tutorial_mis_articulos_final_v1';

function iniciarTutorialMisArticulos() {
    if (!window.driver || !window.driver.js) return;
    const driver = window.driver.js.driver;

const stepsList = [
    {
        element: '.profile-card',
        popover: { title: 'Tu Perfil', description: 'Aquí gestionas tu imagen, biografía y redes sociales.', side: 'bottom', align: 'center', offset: 20 }
    },
    {
        element: '.articles',
        popover: { 
            title: 'Tus Publicaciones', 
            description: 'Este es tu muro de bloguis publicados.', 
            side: 'top', 
            align: 'center',
            onNextClick: () => {
                window.scrollTo({ top: 0, behavior: 'smooth' }); 
                setTimeout(() => { driverObj.moveNext(); }, 400);
            }
        }
    },
    {
        element: '.articles .card-mis-articulos:first-child', 
        popover: { 
            title: 'Gestiona tu contenido', 
            description: 'Desde cada tarjeta puedes editar, eliminar, anclar o compartir tus bloguis.', 
            side: 'bottom', 
            align: 'center',
            onNextClick: () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
                driverObj.moveNext();
            }
        }
    },
    {
        element: '#btnBorradores', 
        popover: { 
            title: 'Borradores', 
            description: 'Tus historias no publicadas están aquí.', 
            side: 'bottom', 
            align: 'center',
            offset: 30,
            onPrevClick: () => {
                driverObj.movePrevious();
            }
        }
    },
    {
        // --- NUEVO PASO: CATEGORÍAS ---
        element: '#btnCategorias',
        popover: { 
            title: 'Organiza tu contenido', 
            description: 'Filtra tus bloguis por categorías para encontrarlos más rápido.', 
            side: 'bottom', 
            align: 'center', 
            offset: 20,
            onPrevClick: () => {
                driverObj.movePrevious();
            }
        }
    },
    {
        element: '#btnInvitaciones',
        popover: { 
            title: 'Colaboraciones', 
            description: 'Mira tus invitaciones pendientes en la sección de Compartidos.', 
            side: 'bottom', 
            align: 'center', 
            offset: 20,
            onPrevClick: () => {
                appArticulo.nonShowBorrador(); 
                window.scrollTo({ top: 0, behavior: 'smooth' }); 
                driverObj.movePrevious();
            }
        }
    },
];

const driverObj = driver({
        showProgress: false, 
        animate: true,
        overlayColor: 'rgba(0, 0, 0, 0.95)',
        stagePadding: 5,
        popoverOffset: 30,
        nextBtnText: 'Siguiente',
        prevBtnText: 'Anterior',
        doneBtnText: '¡Entendido!',
        steps: stepsList,
        onCloseClick: () => {
            appArticulo.ocultarInvitaciones();
            driverObj.destroy();
        },
        onNextClick: () => {
            const currentIndex = driverObj.getActiveIndex();
            if (currentIndex === stepsList.length - 1) {
                appArticulo.ocultarInvitaciones();
                axios.put(`${global_apiserver}/public/blogui/usuario/tutorial-visto`, {
                    id_usuario: window.BLOGUI_USER_ID,
                    tutorial_key: misArticulosTutorialKey
                });
                driverObj.destroy();
            } else {
                driverObj.moveNext();
            }
        },
        onPopoverRendered: (popover) => {
            // ... (Mantenemos tu lógica de los puntos rositas intacta)
            const description = popover.wrapper.querySelector('.driver-popover-description');
            const footer = popover.wrapper.querySelector('.driver-popover-footer');
            const title = popover.wrapper.querySelector('.driver-popover-title');

            // Fix visual para las letras:
            if(title) title.style.color = '#ffffff';
            if(description) description.style.color = '#cccccc';

            if (description && footer) {
                const existingDots = popover.wrapper.querySelector('.custom-driver-dots');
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

                description.parentNode.insertBefore(dotsContainer, footer);

                // Estilo forzado a los botones nativos para que no se vean mal
                const nextBtn = popover.wrapper.querySelector('.driver-popover-next-btn');
                const prevBtn = popover.wrapper.querySelector('.driver-popover-prev-btn');
                
                if (nextBtn) {
                    nextBtn.style.color = '#ffffff';
                    nextBtn.style.textShadow = 'none';
                }
                if (prevBtn) {
                    prevBtn.style.visibility = currentStepIndex === 0 ? 'hidden' : 'visible';
                    prevBtn.style.color = '#ffffff';
                    prevBtn.style.opacity = "1";
                }
            }
        },
        onDestroyStarted: () => {
            appArticulo.ocultarInvitaciones();
            driverObj.destroy();
        }
    });

    driverObj.drive();
}

// Activación Automática
window.addEventListener('load', () => {
    setTimeout(async () => {
        if (!window.BLOGUI_USER_ID) return;
        try {
            const res = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${window.BLOGUI_USER_ID}`);
            const user = res.data.data;
            let vistos = user.TUTORIALES_VISTOS ? (typeof user.TUTORIALES_VISTOS === 'string' ? JSON.parse(user.TUTORIALES_VISTOS) : user.TUTORIALES_VISTOS) : {};
            
            if (!vistos[misArticulosTutorialKey]) {
                iniciarTutorialMisArticulos();
            }
        } catch (e) { console.error("Error tutorial perfil:", e); }
    }, 2500);
});
