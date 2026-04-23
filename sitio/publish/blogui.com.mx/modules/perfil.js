axios.defaults.headers.common['token'] = global_token; // for all requests

let appArticulo = new Vue({
    el: "#perfil-app",
    idUsuario: null,
    data: {
        mostrarModalGlobal: false,
        enlaceCompartir: "",
        privacidadArticuloActual: 0,
        urlTokenArticuloActual: null,
        mostrarImagenGrande: false,
        articulos: [],
        articulosFiltrados: [],
        totalSeguidores: 0, 
        nombre: "",
        user: "",
        bio: "",
        insignia: '0',
        verificado: '0', 
        usuario:{
            NOMBRE:'',
            BIOGRAFIA:'',
            USUARIO:'',
            FOTO_PERFIL:'',
            INSIGNIA: '0'
        },
        categorias: [],
        categoriasUsuario: [],
        categoriaUsuarioActiva: null, // null => Todos
        articulosBase: [],
        visibility: 1,
        categoria: "",
        botonSeleccionado: 0, 
        seguido: null,
        sesionActiva: false,
        usuarioSesion: null,
        esAnclado:null,
        fotoPerfil:null,
        borradores:[],
        vistaBorrador: false,
        vistaInvitaciones: false,
        articulosInvitados: [],
        showComent: false,
        Myuser:"",
        idUsuario: null,
        usuario: null,
        articuloActual: null,
        totalSeguidores: 0,
        articulo: Object,
        usuario_sesion: null,
        showReportModal: false,
        mostrarDropdownCategorias: false,
        showReportDropdown: false,
        selectedReportReason: '',
        reportDetails: '',
        isSubmittingReport: false,
        showReportOptions: true,
        reportOptions: [
            { value: 'sexual', label: 'Contenido sexual' },
            { value: 'hate', label: 'Discurso de odio' },
            { value: 'harassment', label: 'Acoso' },
            { value: 'dangerous', label: 'Contenido peligroso' },
            { value: 'spam', label: 'Spam' },
            { value: 'impersonation', label: 'Suplantación de identidad' },
            { value: 'other', label: 'Otro' }
        ],
        redesSociales: [],
        oficial: 0,
        totalEscritores: 0,
        totalBloguisSitio: 0,
        mostrarModalGlobal: false,
        enlaceCompartir: "",
        perfil_insignia_valor: 0,
        perfil_tiene_insignia: false
    },
    created: function () {
        // Garantizar reactividad de los flags de insignia aun si el bundle se cachea
        this.$set(this, 'perfil_insignia_valor', 0);
        this.$set(this, 'perfil_tiene_insignia', false);
    },
    mounted: function () {
        window.waitForBloguiSession(async () => {
            document.body.classList.add('no-scroll');
            document.querySelector('title').textContent='Blogui | Perfil';
            this.idUsuario = this.getQueryParams('id');
            
            // Validar ID antes de continuar
            if (!this.idUsuario || 
                this.idUsuario === 'undefined' || 
                this.idUsuario === 'null' || 
                this.idUsuario === '' ||
                isNaN(Number(this.idUsuario)) ||
                Number(this.idUsuario) <= 0) {
                window.location.href = "./404";
                return;
            }
            
            // Inicializar usuario_sesion
            if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER) {
                this.usuario_sesion = window.BLOGUI_USER;
            }
            
            // Asegurar que el dropdown esté cerrado al inicializar
            this.showReportDropdown = false;

            // Event listener para cerrar dropdown al hacer click fuera
            document.addEventListener('click', (event) => {
                const dropdownContainer = document.querySelector('.perfil-dropdown-container');
                if (dropdownContainer && !dropdownContainer.contains(event.target)) {
                    this.showReportDropdown = false;
                }
            });
            
            // Cerrar dropdown al cambiar de página
            window.addEventListener('beforeunload', () => {
                this.showReportDropdown = false;
            });
            document.cookie = `idUsuario=${this.idUsuario}; path=/;`;
            await this.fetchInsigniaPerfil();
            await this.getArticulos();
            await this.cargarCategoriasUsuario();
            await this.getTotalSeguidores();
            await this.getRedesUsuario();
            this.cargarCategorias();
            await await this.getUsuario();
            if(this.oficial == 2) {
                await this.getEstadisticasSitio();
            }
            this.handleOwnProfileRedirect();
            this.$root.$on('like-updated', this.updateLikeStatus);
            setTimeout(() => {
                const loader = document.getElementById('contenido-loader');
                document.body.classList.add('no-scroll');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                document.getElementById('perfil').classList.remove('hidden-contenido');
                document.body.classList.remove('no-scroll');
            }, 300);

        });
    },
    beforeDestroy() {
        document.getElementById('perfil').classList.add('hidden-contenido');
        document.body.classList.add('no-scroll');
        const loader = document.getElementById('contenido-loader');     
        if (loader) {
            loader.style.opacity = '1';
            loader.style.visibility = 'visible';
        }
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
        isOwnProfile() {
            return this.usuario_sesion && this.idUsuario && this.usuario_sesion.ID == this.idUsuario;}
            ,
        menuCategoriasPerfil() {
            const base = this.articulosBase && this.articulosBase.length ? this.articulosBase : this.articulos;
            const articulosActivos = Array.isArray(base)
                ? base.filter(articulo => Number(articulo?.status) !== 0)
                : [];

            if (articulosActivos.length === 0) {
                return [];
            }

            const categoriasDetectadas = new Map();

            articulosActivos.forEach(articulo => {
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

            return [{ id: null, titulo: 'Todos', esTodos: true, esUnico: false }, ...categoriasFinales];
        },
        menuCategoriasPerfilEsUnico() {
            return this.menuCategoriasPerfil.length === 1 && !this.menuCategoriasPerfil[0].esTodos;
        }
    },
    methods:{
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
        cargarCategoriasUsuario: async function () {
            try {
                const userId = this.idUsuario;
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
                    const idsVistos = new Set();
                    categoriasProcesadas.forEach(cat => {
                        const llave = cat.id ?? `null-${cat.titulo}`;
                        if (!idsVistos.has(llave)) {
                            idsVistos.add(llave);
                            categoriasUnicas.push(cat);
                        }
                    });

                    this.categoriasUsuario = categoriasUnicas;
                } else {
                    this.categoriasUsuario = [];
                }
            } catch (e) {
                console.error('Error cargando categorías del perfil:', e);
                this.categoriasUsuario = [];
            }
        },
        esCategoriaUsuarioActiva(id) {
            if (this.menuCategoriasPerfilEsUnico) {
                const unico = this.menuCategoriasPerfil[0];
                const unicoId = unico ? unico.id : null;
                if (unico && !unico.esTodos) {
                    return this.categoriaUsuarioActiva === null || this.categoriaUsuarioActiva === unicoId;
                }
            }
            return this.categoriaUsuarioActiva === id;
        },
        seleccionarCategoriaUsuario(id) {
            this.categoriaUsuarioActiva = id; // null => Todos
            const base = this.articulosBase && this.articulosBase.length ? this.articulosBase : this.articulos;
            if (!base || base.length === 0) return;
            if (id === null) {
                this.articulos = base.slice();
                return;
            }
            const idNum = Number(id);
            this.articulos = base.filter(a => Number(a.categoria?.id) === idNum);
        },
        async obtenerUrlBaseSitio() {
            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/config/sitio_blogui/`);
                if (response.data.response === 'success') {
                    return response.data.data.sitio_url;
                } else {
                    console.warn('No se pudo obtener la URL base del sitio, usando fallback');
                }
            } catch (error) {
                console.error('Error al obtener URL base del sitio:', error);
            }
        },
        getRedesUsuario: async function () {
            try {
                const usuarioPerfilId = this.idUsuario;
                if (!usuarioPerfilId) {
                    console.warn('ID del perfil no disponible para redes sociales');
                    return;
                }

                const response = await axios.get(`${global_apiserver}/public/blogui/redes-sociales/usuario/?usuarioId=${usuarioPerfilId}`);

                if (response.data && response.data.response === "success") {
                    const redes = Array.isArray(response.data.data) ? response.data.data : [];
                    this.redesSociales = redes
                        .filter(red => red.ACTIVO == 1)
                        .map(red => ({
                            ...red,
                            ICONO: red.ICONO
                        }));
                } else {
                    console.error('Error al obtener las redes del perfil:', response.data?.message);
                    this.redesSociales = [];
                }
            } catch (error) {
                console.error('Error en la petición para obtener redes del perfil:', error);
                this.redesSociales = [];
            }
        },
        expandirFoto() {
            if (this.fotoPerfil && this.fotoPerfil !== './assets/images/perfil.svg') {
            this.mostrarImagenGrande = true;
            }
        },
        cerrarImagenGrande() {
            this.mostrarImagenGrande = false;
        },
        navegarArticulo(id) {
            // Asumiendo que progresoLectura puede ser undefined
            const refRel = "";
            const articleUrl = `${refRel}articulo?id=${id}&edit=false&progreso_lectura=0.00&contexto=autor&autor_id=${this.idUsuario}`;
            window.location.href = articleUrl;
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

                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${autorId}`);
                if (response.data && response.data.data) {
                    const autor = response.data.data;
                    
                    let insigniaValor = 0;
                    try {
                        const insigniaResp = await axios.get(`${global_apiserver}/public/blogui/usuarios/${encodeURIComponent(autorId)}/insignia`);
                        if (insigniaResp.data && insigniaResp.data.response === 'success' && insigniaResp.data.data) {
                            insigniaValor = Number(insigniaResp.data.data.insignia);
                            if (Number.isNaN(insigniaValor)) {
                                insigniaValor = 0;
                            }
                        }
                    } catch (e) {
                        insigniaValor = 0;
                    }
                    
                    return {
                        id: autor.ID,
                        nombre: autor.NOMBRE_USUARIO || "Sin nombre",
                        nombreCompleto: autor.NOMBRE_USUARIO || autor.USUARIO,
                        username: autor.USUARIO,
                        biografia: autor.BIOGRAFIA || "",
                        seguidores: autor.SEGUIDORES || 0,
                        insignia: String(insigniaValor),
                        imagen: autor.FOTO_PERFIL ?
                            (global_reposerver + '/public/' + autor.FOTO_PERFIL) :
                            './assets/images/perfil_cuadrado.svg'
                    };
                }
                console.log(autor.ACTIVO);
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
        openComents()
        {
            sessionStorage.setItem('verComentarios', 'true');
            //window.location = './articulo?id=' + id + '&edit=false';
        },
        closeComents(){
            this.showComent=false;
            this.$root.$emit('close-comentarios');
            console.log('comentario cerrado', );
        },
        async getArticulos() {
            try {
                // Verificar que this.idUsuario esté disponible y sea válido
                if (!this.idUsuario || 
                    this.idUsuario === 'undefined' || 
                    this.idUsuario === 'null' || 
                    this.idUsuario === '' ||
                    isNaN(Number(this.idUsuario)) ||
                    Number(this.idUsuario) <= 0) {
                    window.location.href = "./404";
                    return;
                }

                // Obtener datos del usuario SIEMPRE
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${this.idUsuario}`);
                
                // Verificar si hay error en la respuesta
                if (responseUser.data && responseUser.data.response === 'error') {
                    window.location.href = "./404";
                    return;
                }
                
                if (responseUser.data && responseUser.data.data) {
                    this.nombre = responseUser.data.data.NOMBRE;
                    this.bio = responseUser.data.data.BIOGRAFIA;
                    this.user = responseUser.data.data.USUARIO;
                    this.fotoPerfil = responseUser.data.data.FOTO_PERFIL;
                    const insigniaPerfil = this.perfil_insignia_valor != null && this.perfil_insignia_valor !== undefined
                        ? this.perfil_insignia_valor
                        : 0;
                    this.$set(this, 'insignia', String(insigniaPerfil));
                    this.$set(this, 'perfil_tiene_insignia', Number(insigniaPerfil) === 2);
                    this.verificado = responseUser.data.data.VERIFICADO;
                    this.oficial = Number(responseUser.data.data.OFICIAL) || 0;
                    const activo= responseUser.data.data.ACTIVO;
                    if (activo!=1){
                        window.location.href = "./404";
                        return;
                    }
                    if (!this.fotoPerfil) {
                        this.fotoPerfil = './assets/images/perfil.svg';
                    } else {
                        this.fotoPerfil = global_reposerver + '/public/' + this.fotoPerfil;
                    }
                } else {
                    window.location.href = "./404";
                    return;
                }
                // Verificar bloqueo mutuo antes de cargar artículos
                const hayBloqueo = await this.verificarBloqueoMutuo();
                if (hayBloqueo) {
                    this.mostrarPerfilBloqueado();
                    return;
                }

                // Cargar estadísticas si es perfil oficial
                if(this.oficial == 2 || this.oficial == '2') {
                    await this.getEstadisticasSitio();
                }

                // Ahora sí, carga los artículos
                const usuarioActualId = await this.getUsuario() || 0;
                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${this.idUsuario}&usuario_actual=${usuarioActualId}`);
                if (!response.data || !response.data.data) {
                    console.log('No se encontraron artículos para este usuario');
                    // Limpia el array de artículos para que no muestre nada viejo
                    this.articulos = [];
                    return;
                }

                let sesion = JSON.parse(localStorage.getItem('usuario'));
                if (sesion != null) {
                    this.sesionActiva = true;
                    // Obtener ID de usuario de sesión con fallbacks
                    let id_usuario_sesion = window.BLOGUI_USER_ID;
                    if (!id_usuario_sesion) {
                        try {
                            const userData = JSON.parse(localStorage.getItem('usuario'));
                            if (userData && userData.ID) {
                                id_usuario_sesion = userData.ID;
                            }
                        } catch (e) {
                            console.log('No se pudo obtener ID de localStorage');
                        }
                    }
                    if (!id_usuario_sesion) {
                        try {
                            const responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${sesion.EMAIL}`);
                            if (responseUser.data && responseUser.data.data && responseUser.data.data.ID) {
                                id_usuario_sesion = responseUser.data.data.ID;
                            }
                        } catch (e) {
                            console.log('No se pudo obtener ID de la API con email');
                        }
                    }
                    if (id_usuario_sesion) {
                        let responseSeguido = await axios.get(`${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${this.idUsuario}&id_usuario=${id_usuario_sesion}`);
                        this.seguido = responseSeguido.data.seguido;
                    }
                }
                let likesMap = new Map();
                let guardadosMap = new Map();
                if (localStorage.getItem('usuario') != null && response.data.data) {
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
                    let date = new Date(articulo.FECHA_PUBLICACION);
                    let dateFormatted = new Date(articulo.FECHA_PUBLICACION);
                    let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                    month = month.charAt(0).toUpperCase() + month.slice(1); 
                    let isLike = false;
                    let isSave = false;
                    if (localStorage.getItem('usuario') != null) {
                        isLike = likesMap.get(articulo.ID) || false;
                        isSave = guardadosMap.get(articulo.ID) || false;
                    }
                    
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
                    
                    const seguidores = articulo.SEGUIDORES ? this.formatearSeguidores(articulo.SEGUIDORES) : '0';
                    let insigniaValor = 0;
                    if (this.perfil_insignia_valor != null && this.perfil_insignia_valor !== undefined) {
                        insigniaValor = Number(this.perfil_insignia_valor);
                    } else if (this.insignia) {
                        insigniaValor = Number(this.insignia);
                    }
                    if (Number.isNaN(insigniaValor)) {
                        insigniaValor = 0;
                    }
                    let articuloData = {
                        id: articulo.ID,
                        titulo: articulo.TITULO,
                        ia: articulo.ASISTIDO_IA,
                        contenido: this.limpiarContenidoCompleto(articulo.DESCRIPCION || ""),
                        contenidoCompleto: this.limpiarContenidoCompleto(articulo.CONTENIDO || articulo.DESCRIPCION || ""),
                        status: parseInt(articulo.STATUS),
                        author: {
                            id: responseUser.data.data.ID,
                            nombre: responseUser.data.data.NOMBRE || responseUser.data.data.USUARIO,
                            username: responseUser.data.data.USUARIO,
                            nombreCompleto: responseUser.data.data.NOMBRE || responseUser.data.data.USUARIO,
                            biografia: responseUser.data.data.BIOGRAFIA || "",
                            seguidores: seguidores,
                            imagen: this.fotoPerfil,
                            insignia: String(insigniaValor),
                            verificado: Number(responseUser.data.data.OFICIAL) === 1 || Number(responseUser.data.data.OFICIAL) === 2
                        },
                        categoria: {
                            id: articulo.ID_CATEGORIA,
                            nombre_categoria: articulo.NOMBRE_CATEGORIA || articulo.NOMBRE || "Sin categoría"
                        },
                        fecha_publicacion: `${date.getDate()} de ${month} ${date.getFullYear()}`,
                        fecha_edicion: fechaEdicionFormateada, //fecha edicion cambio
                        likes: this.calcMiles(articulo.LIKES),
                        comentarios: this.calcMiles(articulo.COMENTARIOS),
                        vistas: this.calcMiles(articulo.VISTAS),
                        img: 'article-img2.png',
                        time: parseInt(articulo.TIEMPO_LECTURA),
                        anclado: parseInt(articulo.ANCLADO),
                        isLike: isLike,
                        isSave: isSave,
                        id_color: articulo.ID_COLOR || null,
                        color_hex: articulo.VALOR_HEX || "#000000",
                        destacado: articulo.DESTACADO || 0,
                        fechaOrden: dateFormatted,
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
                const borradoresOrdenados = [...this.borradores].sort((a, b) => {
                    if (a.anclado === 1 && b.anclado !== 1) return -1;
                    if (b.anclado === 1 && a.anclado !== 1) return 1;
                    return b.fechaOrden - a.fechaOrden;
                });
                const articulosOrdenados = [...this.articulos].sort((a, b) => {
                    if (a.anclado === 1 && b.anclado !== 1) return -1;
                    if (b.anclado === 1 && a.anclado !== 1) return 1;
                    return b.fechaOrden - a.fechaOrden;
                });
                this.borradores = borradoresOrdenados;
                this.articulos = articulosOrdenados;
                this.articulosBase = articulosOrdenados.slice();
                this.aplicarFiltroCategoriaDesdeURL();
            } catch (error) {
                console.error('Error cargando artículos del perfil:', error);
            }
        },

        verificarLikesBatch: async function (articulosIds) {
            try {
                // Obtener ID de usuario con fallbacks
                let userId = window.BLOGUI_USER_ID;
                
                if (!userId) {
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.ID) {
                            userId = userData.ID;
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de localStorage');
                        return [];
                    }
                }
                
                if (!userId) {
                    console.log('No se pudo obtener ID de usuario, saltando verificación de likes');
                    return [];
                }
                
                const response = await axios.post(`${global_apiserver}/public/blogui/likes/batch`, {
                    usuario_id: userId,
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
                // Obtener ID de usuario con fallbacks
                let userId = window.BLOGUI_USER_ID;
                
                if (!userId) {
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.ID) {
                            userId = userData.ID;
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de localStorage');
                        return [];
                    }
                }
                
                if (!userId) {
                    console.log('No se pudo obtener ID de usuario, saltando verificación de guardados');
                    return [];
                }
                
                const response = await axios.post(`${global_apiserver}/public/blogui/guardados/batch`, {
                    usuario_id: userId,
                    articulos_ids: articulosIds
                });
                return response.data.data || [];
            } catch (error) {
                console.log('Error verificando guardados en lote:', error);
                return [];
            }
        },
        async darLike(index, id_articulo) {
            let id_usuario = await this.getUsuario()
            let response = await axios.post(`${global_apiserver}/public/blogui/articulo/like`, {
                id_usuario,
                id_articulo
            });

            let articulo = this.articulos[index]; 
            articulo.isLike = true;
            articulo.likes++;

            // Emitir evento para sincronizar con otros componentes
            this.$root.$emit('like-updated', {
                id_articulo: id_articulo,
                isLiked: true,
                likes: articulo.likes
            });
        },
        async quitarLike(index, id_articulo) {
            let id_usuario = await this.getUsuario()
            let response = await axios.put(`${global_apiserver}/public/blogui/articulo/quitarlike`, {
                id_usuario,
                id_articulo
            });
            let articulo = this.articulos[index]; 
            articulo.isLike = false;
            articulo.likes--;

            this.$root.$emit('like-updated', {
                id_articulo: id_articulo,
                isLiked: false,
                likes: articulo.likes
            });
        },
        async getUsuario(){
            // Si no hay autenticación, intentar obtener el ID del usuario de diferentes fuentes
            let userId = window.BLOGUI_USER_ID;
            
            if (!userId) {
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
            
            if (!userId) {
                // Fallback 2: Intentar obtener de la API usando email
                try {
                    const userData = JSON.parse(localStorage.getItem('usuario'));
                    if (userData && userData.EMAIL) {
                        const responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${userData.EMAIL}`);
                        if (responseUser.data && responseUser.data.data && responseUser.data.data.ID) {
                            userId = responseUser.data.data.ID;
                        }
                    }
                } catch (e) {
                    console.log('No se pudo obtener ID de la API con email');
                }
            }
            
            if (!userId) {
                console.log('Usuario no autenticado o ID no disponible, saltando carga de usuario.');
                return null;
            }
            
            this.Myuser = userId;
            return userId;
        },
        async fetchInsigniaPerfil() {
            const perfilId = this.idUsuario || this.getQueryParams('id');
            if (!perfilId) {
                this.$set(this, 'perfil_insignia_valor', 0);
                this.$set(this, 'perfil_tiene_insignia', false);
                return;
            }

            try {
                const resp = await axios.get(`${global_apiserver}/public/blogui/usuarios/${encodeURIComponent(perfilId)}/insignia`);
                if (resp.data && resp.data.response === 'success' && resp.data.data) {
                    const valor = Number(resp.data.data.insignia);
                    this.$set(this, 'perfil_insignia_valor', Number.isNaN(valor) ? 0 : valor);
                } else {
                    this.$set(this, 'perfil_insignia_valor', 0);
                }
            } catch (e) {
                this.$set(this, 'perfil_insignia_valor', 0);
            }
            this.$set(this, 'perfil_tiene_insignia', Number(this.perfil_insignia_valor) === 2);
            this.$set(this, 'insignia', this.perfil_insignia_valor.toString());
        },
        async verificarLike(id_articulo){
            let id_usuario=await this.getUsuario()
            let response =await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${id_usuario}`);
            return response.data.like;
        },
        async verificarGuardado(id_articulo){
            let id_usuario = await this.getUsuario();
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/guardado?id=${id_articulo}&autor=${id_usuario}`);
                return response.data;
            } catch (error) {
                console.error("Error al verificar guardado:", error);
                return false; 
            }
        },
        async guardarBlogui(index,id_articulo) {
            let id_usuario=await this.getUsuario();
            let articulo = this.articulos[index]; 
            articulo.isSave= true;
            // this.saveComputed = true;
            
            let bloguiSave = {
                autor: id_usuario,
                idarticulo: id_articulo,
            };

            let response = await axios.post(`${global_apiserver}/public/blogui/guardar/`, bloguiSave);

        },
        async quitarGuardado(index,id_articulo) {
            let id_usuario=await this.getUsuario()
            let articulo = this.articulos[index]; 
            
            let response = await axios.put(`${global_apiserver}/public/blogui/guardado?id=${id_articulo}&autor=${id_usuario}`);

            articulo.isSave= false;
        },
        async getTotalSeguidores() {
            // Si no hay ID de usuario, intentar obtenerlo de diferentes fuentes
            let userId = this.idUsuario;
            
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
                console.log('No se pudo obtener ID de usuario, saltando carga de seguidores.');
                return;
            }
            
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/followers/?ID_USUARIO=${userId}`);
                if (response.data && response.data.count !== undefined) {
                    this.totalSeguidores = response.data.count;

                } else {
                    console.error("La respuesta no contiene la propiedad count", response.data);
                    this.totalSeguidores = 0;
                }
            } catch (error) {
                console.error("Error al obtener total de seguidores:", error);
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
            if(this.categoria == ""){
                    document.getElementById(idBtn).style = 'text-decoration: underline; ';
                    this.categoria = document.getElementById(idBtn).textContent;
                    this.articulosFiltrados = this.articulos;
                    this.articulos = [];                    
                    this.botonSeleccionado = idBtn;
            }

            if(this.categoria != document.getElementById(idBtn).textContent){
                document.getElementById(this.botonSeleccionado).style.textDecoration = '';

                // document.getElementById(idBtn).style.backgroundColor = 'rgba(241,146,141,0.5)';
                this.botonSeleccionado = idBtn;
                document.getElementById(idBtn).style = 'text-decoration: underline; ';         
                this.categoria = document.getElementById(idBtn).textContent;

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
            let classes = [];
            
            // Primero, agregar 'short' a todas las tarjetas
            classes.push('short');
            
            // Si es un índice válido, determinar si es par o impar
            if (i >= 0) {
                // Para todas las tarjetas visibles, aplicamos par o impar directamente
                // sin filtrar por anclados
                if (i % 2 === 0) {
                    classes.push('par');
                } else {
                    classes.push('impar');
                }
                
                // Verificar si es la última y es par para agregar 'solito'
                const isLastPar = i % 2 === 0 && i === this.articulos.length - 1;
                if (isLastPar) {
                    classes.push('solito');
                }
            }
            
            return classes.join(' ');
        },          
        getQueryParams(name){
            let search = window.location.search;
            let queries =new URLSearchParams(search);
            if(!queries.has(name)){
            return;
            }
            return queries.get(name);
        },
        async followUser(){
            // Verificar si el usuario está bloqueado
            if (this.seguido === "bloqueado") {
                return; // No hacer nada si está bloqueado
            }
            
            let id_usuario = window.BLOGUI_USER_ID;
            if (!id_usuario) {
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
            let follow = {
                id_usuario: id_usuario,
                id_follow: this.idUsuario
            };
            try {
                await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`, follow);
                this.seguido = true;
                
                // Enviar notificación de seguimiento
                await this.enviarNotificacionSeguidor(this.idUsuario);
                
            } catch (error) {
                console.error('Error al seguir usuario:', error);
                Swal.fire('Error', 'No se pudo seguir al usuario', 'error');
            }
        },
        async unfollowUser(){
            // Verificar si el usuario está bloqueado
            if (this.seguido === "bloqueado") {
                return; // No hacer nada si está bloqueado
            }
            
            let id_usuario = window.BLOGUI_USER_ID;
            if (!id_usuario) {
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
            let follow = {
                id_usuario: id_usuario,
                id_follow: this.idUsuario
            };
            await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`, follow);
            this.seguido = false;
        },
        // Nueva función para enviar notificación de seguimiento
        async enviarNotificacionSeguidor(idUsuario) {
            try {
                // Obtener datos del usuario que está siguiendo (usuario actual)
                let usuarioActual = null;
                if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER) {
                    usuarioActual = window.BLOGUI_USER;
                } else {
                    let usuarioSesion = JSON.parse(localStorage.getItem('usuario'));
                    if (usuarioSesion && usuarioSesion.EMAIL) {
                        let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuarioSesion.EMAIL}`);
                        usuarioActual = response.data.data;
                    }
                }

                if (!usuarioActual) {
                    console.warn('No se pudo obtener datos del usuario actual');
                    return;
                }

                // Obtener datos del usuario que está siendo seguido usando la API directamente
                let datosUsuarioSeguido = null;
                try {
                    let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${idUsuario}`);
                    if (response.data && response.data.data) {
                        datosUsuarioSeguido = response.data.data;
                    }
                } catch (error) {
                    console.error('Error obteniendo datos del usuario seguido:', error);
                    return;
                }
                
                if (!datosUsuarioSeguido || !datosUsuarioSeguido.EMAIL) {
                    console.warn('No se pudieron obtener datos del usuario seguido o no tiene email');
                    console.log('Datos obtenidos:', datosUsuarioSeguido);
                    return;
                }

                // Verificar que no se esté siguiendo a sí mismo
                if (usuarioActual.ID == idUsuario) {
                    console.log('Usuario siguiéndose a sí mismo');
                    return;
                }

                const sitioUrl = await this.obtenerUrlBaseSitio();
                const linkCompletoSeguidor = `${sitioUrl}/perfil?id=${usuarioActual.ID}`;
                const linkFotoPerfil = usuarioActual.FOTO_PERFIL ? `${global_reposerver}/public/${usuarioActual.FOTO_PERFIL}` : `${sitioUrl}/assets/images/perfil-1.png`;


                // Preparar datos para el correo
                const datosCorreo = {
                    email_receptor: datosUsuarioSeguido.EMAIL,
                    id_usuario_receptor: datosUsuarioSeguido.ID,
                    imagen_circular: linkFotoPerfil,
                    usuario_receptor: datosUsuarioSeguido.USUARIO || 'Usuario',
                    usuario_interactor: usuarioActual.USUARIO || 'Usuario',
                    tipo_interaccion: "te comenzo a seguir",
                    contenido_interactuado: "",
                    link: linkCompletoSeguidor
                };

                console.log("Datos del correo:", datosCorreo);

                // Enviar notificación
                let response = await axios.post(`${global_apiserver}/public/blogui/email_notificacion_seguidor/`, datosCorreo);
                
                if (response.data.response === 'success') {
                    console.log('Notificación de seguimiento enviada correctamente');
                } else {
                    console.log('Error al enviar notificación de seguimiento:', response.data.message);
                }
            } catch (error) {
                console.error('Error al enviar notificación de seguimiento:', error);
            }
        },
        async handleOwnProfileRedirect(){
            let id_usuario_sesion = window.BLOGUI_USER_ID;
            if (!id_usuario_sesion) {
                return;
            }
            if (this.idUsuario && id_usuario_sesion && this.idUsuario == id_usuario_sesion) {
                window.location.href = './mis-articulos';
            }
        },
        abrirModalDesdeHijo(url, articuloId = null, privacidad = null, urlToken = null) {
                try {
                    // Guardar la privacidad y el token del artículo actual
                    this.privacidadArticuloActual = privacidad || 0;
                    this.urlTokenArticuloActual = urlToken || null;
                    
                    const parsedUrl = new URL(url, window.location.origin);
                    const id = articuloId || parsedUrl.searchParams.get('id');
                    const pathname = window.location.pathname;
                    const newPathname = pathname.replace(/\/(inicio|mis-articulos|guardados|perfil)$/, '/articulo');
                    const baseUrl = window.location.origin + newPathname;
                    
                    // Si el artículo es oculto (privacidad = 2) y tiene urlToken, agregar el token al link
                    if (privacidad == 2 && urlToken) {
                        this.enlaceCompartir = `${baseUrl}?id=${id}&token=${urlToken}`;
                    } else {
                        this.enlaceCompartir = id ? `${baseUrl}?id=${id}` : baseUrl;
                    }

                    // Asignar al input
                    this.$nextTick(() => {
                    const input = document.getElementById('input-link');
                    if (input) input.value = this.enlaceCompartir;
                    });

                    this.mostrarModalGlobal = true;
                } catch (e) {
                    console.error("URL inválida:", url);
                }
            },
            cerrarModal() {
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
        
        updateLikeStatus(data) {
            // Buscar el artículo en el array de artículos
            const articulo = this.articulos.find(art => art.id === data.id_articulo);
            if (articulo) {
                articulo.isLike = data.isLiked;
                articulo.likes = data.likes;
            }
        },
        openReportModal() {
            this.selectedReportReason = '';
            this.reportDetails = '';
            this.showReportOptions = true;
            this.showReportModal = true;
            document.documentElement.style.overflow = 'hidden';
        },

        closeReportModal() {
            this.showReportModal = false;
            this.showReportOptions = true;
            this.selectedReportReason = '';
            this.reportDetails = '';
            document.documentElement.style.overflow = '';
        },

        toggleReportDropdown() {
            this.showReportDropdown = !this.showReportDropdown;
        },

        onReasonChange() {
            if (this.selectedReportReason !== 'other') {
                this.reportDetails = '';
                this.showReportOptions = false;
            } else {
                this.showReportOptions = false;
            }
        },

        volverAOpciones() {
            this.showReportOptions = true;
            this.selectedReportReason = '';
            this.reportDetails = '';
        },

        async confirmarBloqueoPerfil(){
            if(!this.usuario_sesion || !this.idUsuario){
                return;
            }
            if(this.usuario_sesion.ID === Number(this.idUsuario)){
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>No puedes bloquearte a ti mismo</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 2500,
                    background: '#F1928D',
                    color: '#ffffff'
                });
                return;
            }

            let candidateUsername = null;
            if(typeof this.user === 'string' && this.user.trim()){
                candidateUsername = this.user.trim();
            } else if(this.usuario && (this.usuario.USUARIO || this.usuario.NOMBRE_USUARIO || this.usuario.NOMBRE)){
                candidateUsername = (this.usuario.USUARIO || this.usuario.NOMBRE_USUARIO || this.usuario.NOMBRE);
            }
            const usernameBloq = candidateUsername ? `@${candidateUsername}` : '@usuario';

            const resp = await Swal.fire({
                title: '<strong>¿Bloquear usuario?</strong>',
                html: `<p>¿Estás seguro de que quieres bloquear a <strong>${usernameBloq}</strong>?</p><p>El usuario no podrá ver tu contenido ni interactuar contigo.</p><p><small>También se eliminarán las relaciones de seguimiento mutuo.</small></p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F1928D',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, bloquear',
                cancelButtonText: 'Cancelar',
                swaliconcolor: '#F1928D'
            });

            if(resp.isConfirmed){
                await this.bloquearUsuarioPerfil();
            }
        },

        async bloquearUsuarioPerfil(){
            try{
                const payload = {
                    ID_USUARIO_QUE_BLOQUEA: this.usuario_sesion.ID,
                    ID_USUARIO_BLOQUEADO: Number(this.idUsuario)
                };
                const url = `${global_apiserver}/public/blogui/bloquear_usuario/`;
                const r = await axios.post(url, payload);
                if(r.data && r.data.response === 'success'){
                    await Swal.fire({
                        title: '<strong>Correcto</strong>',
                        html: '<p>Usuario bloqueado y relaciones de seguimiento eliminadas</p>',
                        icon: 'success',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 2500,
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                    this.seguido = false;
                    window.location.reload();
                } else {
                    const msg = (r.data && r.data.message) ? r.data.message : 'No se pudo bloquear';
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: `<p>${msg}</p>`,
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 2500,
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            }catch(err){
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>No se pudo bloquear</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 2500,
                    background: '#F1928D',
                    color: '#ffffff'
                });
            }
        },

        async submitReport() {
            if (!this.usuario_sesion) {
                await Swal.fire({
                    title: '<strong>¡Debes iniciar sesión para reportar!</strong>',
                    showConfirmButton: true, showCancelButton: true,
                    confirmButtonText: 'Iniciar sesion', cancelButtonText: 'Cancelar',
                    customClass: { cancelButton: 'swal-alerta-sesion-cancel', confirmButton: 'swal-alerta-sesion-confirm' },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((r) => { if (r.isConfirmed) window.location.href = './login'; });
                return;
            }

            const payload = {
                id_usuario_reportado: this.idUsuario,
                id_usuario: this.usuario_sesion.ID,
                reason: this.selectedReportReason,
                details: this.selectedReportReason === 'other' ? this.reportDetails.trim() : null
            };

            if (!payload.reason) return;
            if (payload.reason === 'other' && (!payload.details || payload.details.length < 10)) return;

            this.isSubmittingReport = true;
            try {
                const { data } = await axios.post(`${global_apiserver}/public/blogui/usuario/reporte`, payload);
                if (data.response === 'success') {
                    if (data.already_exists) {
                        Swal.fire('Error', 'Ya habías reportado este usuario', 'error');
                    } else {
                        Swal.fire({
                            title: 'Reporte enviado. Gracias por ayudar a la comunidad',
                            icon: 'success',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    }
                    this.closeReportModal();
                } else {
                    Swal.fire('Error', 'No pudimos enviar tu reporte', 'error');
                }
            } catch (e) {
                console.error(e);
                Swal.fire({ icon: 'error', title: 'Error al enviar el reporte', text: 'Revisa tu conexión e inténtalo otra vez.' });
            } finally {
                this.isSubmittingReport = false;
            }
        },

        async verificarBloqueoMutuo() {
            try {
                // Obtener ID del usuario actual
                let usuarioActual = window.BLOGUI_USER_ID;
                if (!usuarioActual) {
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.ID) {
                            usuarioActual = userData.ID;
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de localStorage');
                    }
                }

                if (!usuarioActual || usuarioActual == this.idUsuario) {
                    return false; // No hay bloqueo si no hay usuario autenticado o es el mismo usuario
                }

                // Verificar bloqueo mutuo usando el endpoint de usuario
                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${this.idUsuario}&usuario_actual=${usuarioActual}`);
                
                if (response.data && response.data.data && response.data.data.BLOQUEADO === true) {
                    return true;
                }

                return false;
            } catch (error) {
                console.error('Error al verificar bloqueo mutuo:', error);
                return false;
            }
        },

        mostrarPerfilBloqueado() {
            // Modificar la cabecera del perfil para mostrar información de bloqueo
            this.nombre = "Usuario Bloqueado";
            this.user = "Usuario Bloqueado";
            this.fotoPerfil = './assets/images/perfil.svg'; // Siempre usar imagen por defecto
            this.totalSeguidores = 0;
            this.articulos = []; // Limpiar artículos
            this.borradores = []; // Limpiar borradores
            
            // Modificar el botón de seguir para mostrar "Bloqueado"
            this.seguido = "bloqueado";
            
            // Forzar actualización de Vue.js
            this.$forceUpdate();
            
            // Ocultar el contenedor de bio
            let bioContainer = document.querySelector('.bio-container');
            if (bioContainer) {
                bioContainer.style.display = 'none';
            }
            
            // Modificar el botón de seguir para mostrar "Bloqueado"
            setTimeout(() => {
                let seguidoContainer = document.querySelector('.btn-seguir');
                if (seguidoContainer) {
                    seguidoContainer.innerHTML = "Bloqueado";
                    seguidoContainer.style.pointerEvents = 'none'; // Deshabilitar clicks
                    seguidoContainer.style.opacity = '0.6'; // Hacer más transparente
                }
                
                // También forzar actualización del número de seguidores en el DOM
                let seguidoresElement = document.querySelector('.info-number');
                if (seguidoresElement) {
                    seguidoresElement.textContent = '0';
                }
            }, 100);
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
            const perfilUrl = `${currentUrl}?id=${this.idUsuario}`;
            this.enlaceCompartir = perfilUrl;
            this.mostrarModalGlobal = true;
            this.$nextTick(() => {
                const input = document.getElementById('input-link');
                if (input) input.value = this.enlaceCompartir;
            });
        },

        cerrarModal() {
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

        compartirRed(red) {
            const url = encodeURIComponent(this.enlaceCompartir);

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

        abrirInstagram() {
            const isAndroid = /Android/i.test(navigator.userAgent);
            const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);

            const appUrl = isIOS
                ? `instagram://app`
                : `intent://instagram.com/#Intent;package=com.instagram.android;scheme=https;end;`;

            const webUrl = `https://instagram.com/`;

            const timeout = setTimeout(() => {
                window.open(webUrl, '_blank');
            }, 1500);

            window.location.href = appUrl;
            window.addEventListener('blur', () => clearTimeout(timeout));
        },
    },
    filters:{
        toPublicate(value){
            newValue = value.replace('Publicado el','Programado para el')
            return  newValue
            
        }
    },
});

/*function menuSeguir() {
    document.getElementById("botonDropdown").classList.toggle("show");
  }*/
  
  // Close the dropdown if the user clicks outside of it
  /*window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
      var dropdowns = document.getElementsByClassName("dropdown-content");
      var i;
      for (i = 0; i < dropdowns.length; i++) {
        var openDropdown = dropdowns[i];
        if (openDropdown.classList.contains('show')) {
          openDropdown.classList.remove('show');
        }
      }
    }
  }*/
