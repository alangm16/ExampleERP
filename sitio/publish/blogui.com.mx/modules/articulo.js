// Verificar que global_apiserver esté definido
if (typeof global_apiserver === 'undefined') {
    console.error('global_apiserver no está definido. Verificando si apiserver.js se cargó correctamente...');
    // Intentar definir una URL por defecto
    var global_apiserver = 'https://dev.clevertechnology.com.mx/dev/polo/clevercloud/api';
}

axios.defaults.headers.common['token'] = global_token; // for all requests

let toolbarHighlight = null;


let appArticulo = new Vue({
    el: '#app-articulo',
    data: {
        idGrupo: 0,
        mostrarModalGlobal: false,
        enlaceCompartir: "",
        repo: '',
        menu_toggle: 0,
        edit: false,
        bookmarkScroll:false,
        show:0,
        showModal:false,
        showPopup:false,
        showComent:false,
        strFecha:'',
        strHora:'',
        articulo: {
            id: 0,
            ia: 0,
            author: 0,
            titulo: '',
            descripcion: '',
            contenido: '',
            tags: [],
            categoria: 1,
            valor_hex: null,
            fechaPub: '',
            challenge_selected: '',
            time: '',
            anclado: '',
            fotoPerfil:null,
            isLike: false,
            likes: 0,
            indice: 0,
            isSave: 0,
            fechaEdicion: '',
            fechaEd: '', //fecha edicion cambio
        },
        articulos:[],
        articulosPopup: [],
        author:{
            nombre:'',
            biografia:'',
            img:'',
            seguidores: 0,
            verificado: false,
            insignia: '0'
        },
        isAuthor:false,
        components:[BloguiComment,ModalExtraData],
        seguido: false,
        idArticulo: null,
        usuario: null,
        idUsuario: null,
        usuarioSesion: null,
        textareaRows: 1,
        selectedText:"",
        startPosition:"",
        endPosition:"",
        highlightSelected:"",
        selectedTextBook:"",
        startPositionBook:"",
        endPositionBook:"",
        BookSelected:"",
        bookmarkSaved:[],
        highlightsOmitidos: [],
        primerHighlightCargado: false,
        listaHoras: [ ],
        marcador_bookmark: null,
        yaMostroAlertaHighlightsOmitidos: false,
        
        // Challenges del usuario
        userChallenges: [],
        articleChallenge: null,
        challengesSectionHidden: false,
        showWinnerBanner: false,
        winnerBannerData: null,
        winnerBannerDynamic: null,
        winnerBannerText: '',
        showWinnerBannerDropdown: false,
        usuario:{
            seguido:false,
            NOMBRE:'',
            BIOGRAFIA:'',
            USUARIO:'',
            FOTO_PERFIL:''
        },
        articuloActual: null,
        verComentarios: null,
        totalSeguidores: 0,
        /*articulo: Object,*/
        datosSesion:'',
        showLikesPreview2: false,
        showLikesPreview: false,        // Controla si se muestra la previsualización
        showLikesModal: false,          // Controla si se muestra el modal completo
        likesUsers: [],                 // Lista completa de usuarios que dieron like
        likesPreviewUsers: [],          // Primeros 5 usuarios para la previsualización
        loadingLikesUsers: false,
        // Propiedades para navegación manual
        nextArticleTitle: '',
        nextArticleId: null,
        showExtraDataModal: false,
        extraDataStatus: null,
        // Lista de artículos ya leídos en esta sesión
        articulosLeidos: [],
        // Flag para prevenir múltiples ejecuciones simultáneas de toggleLike
        isProcessingLike: false,
        // Propiedades para contexto de navegación
        contextoNavegacion: null,
        autorIdContexto: null,
        categoriaIdContexto: null,
        tagContexto: null,

        // Propiedades para secuencia del fallback
        secuenciaFallback: [],
        indiceSecuenciaActual: 0,
        // Propiedades para estado "Ya estás al día"
        yaEstasAlDia: false,
        secuenciaArticulosLeidos: [],
        indiceSecuenciaLeidos: 0,

        mentionBox: {
            visible: false,
            items: [],
            index: 0,
            query: "",
            editorName: null,     
            anchorRect: null,  
            anchorXY: null       
        },
        _debounceMentionTimer: null,
            mentionBox: {           
            visible: false,
            items: [],
            index: 0,
            query: "",
            editorName: null,   
            anchorRect: null, 
        },
        // Nuevas propiedades para manejo de comentarios anidados
        comentarios: [],
        comentarioObjetivoId: null,
        usuario_sesion: null,
        showReportModal: false,
        showReportDropdownTop: false,
        showReportDropdownBottom: false,
        selectedReportReason: '',
        showModalInvitaciones: false,
        busquedaUsuariosModal: '',
        usuariosEncontradosModal: [],
        usuariosInvitadosModal: [],
        buscandoUsuariosModal: false,
        cargandoInvitadosModal: false,
        showFallbackModal: false,
        isDarkMode: false,
        reportDetails: '',
        isSubmittingReport: false,
        showReportOptions: true,
        reportOptions: [
            { value: 'sexual', label: 'Contenido sexual' },
            { value: 'violence', label: 'Contenido violento o repugnante' },
            { value: 'hate', label: 'Contenido vejatorio o que incite al odio' },
            { value: 'harassment', label: 'Contenido que incite al acoso' },
            { value: 'spam', label: 'Spam' },
            { value: 'misinformation', label: 'Desinformación' },
            { value: 'other', label: 'Otro' }
        ],
        toolbar: {
            show: false,
            x: 0,
            y: 0,
            selectionText: '',
            canRemove: false,
            currentHighlightId: null, // id temporal del highlight seleccionado
            currentBookmarkId: null
        },
        mostrarModalGruposLectura: false, 
        gruposLectura: [], 
        gruposLecturaLoading: false,
        gruposLecturaLoaded: false,
        gruposLecturaError: '',
        buscarGruposLectura: '',
        idArticuloCompartir: null, 
        privacidadArticuloActual: 0, 
        urlTokenArticuloActual: null,
    },
    created() {
        this.generarListaHoras();
        // Inicializar la lista de artículos leídos desde localStorage si existe
        const articulosLeidosGuardados = localStorage.getItem('articulosLeidos');
        if (articulosLeidosGuardados) {
            this.articulosLeidos = JSON.parse(articulosLeidosGuardados);
        }
    },
    computed:{
        saveComputed: {
            get() {
                return this.articulo.isSave === 1;
            },
            set(value) {
                this.articulo.isSave = value ? 1 : 0;
            }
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

        fechaEdicionFormateada() {
            if (!this.articulo.fechaEdicion) return '';
            
            const partes = this.articulo.fechaEdicion.split(/[- :]/);
            const fecha = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
            const nombresMeses = [
                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
            ];

            const dia = fecha.getUTCDate();
            const mes = nombresMeses[fecha.getUTCMonth()];
            const horas = fecha.getUTCHours().toString().padStart(2, '0');
            const minutos = fecha.getUTCMinutes().toString().padStart(2, '0');

            return `Editado ${dia} de ${mes} a las ${horas}:${minutos}`;
        },
        likedComputed() {
            return this.articulo.isLike;
        },
        likesComputed() {
            return this.articulo.likes;
        },
        descripcionRecortada() {
            const palabras = this.articulo.descripcion.split(/\s+/).filter(Boolean); // Divide por espacios y elimina los elementos vacíos
            if (palabras.length > 30) {
                return palabras.slice(0, 30).join(' ') + '...';
            } else {
                return this.articulo.descripcion;
            }
        },
        colorClass() {
            const fondo = this.articulo.valor_hex?.toUpperCase() || '#FFFFFF';
        
            if (fondo === '#F2EFE6') {
                return 'fondo-blanco';
            } else if (fondo === '#585656') {
                return 'fondo-negro';
            } else if (fondo === '#E2988F'){
                return 'fondo-rosa';
            }
        
            return 'fondo-blanco';
        },
        selectedReportLabel() {
            const found = this.reportOptions.find(opt => opt.value === this.selectedReportReason);
            return found ? found.label : '';
        },

        tituloLargoClass() {
            const titulo = this.articulo.titulo || '';
            if(titulo.length > 30)
            {
                return 'titulo-largo';
            }
            return '';
        },

        descripcionLargaClass() {
            const descripcion = this.articulo.descripcion || '';
            if(descripcion.length > 30)
            {
                return 'descripcion-larga';
            }
            return '';
        },

        headerDescripcionLargaClass() {
            const descripcion = this.articulo.descripcion || '';
            if(descripcion.length > 30)
            {
                return 'descripcion-larga';
            }
            return '';
        },

    },
    mounted:async function()  {
        // Verificar si hay sesión antes de hacer la consulta
        if (window.BLOGUI_USER_EMAIL) {
            let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
            const esUsuarioActivo=response.data.data.ACTIVO==1 ?? true;
            if (!esUsuarioActivo){
                window.location.href = "./404";
            }
        }
        this.repo = global_reposerver;
        const navegacionRapida = sessionStorage.getItem('navegacionRapida');
        
        await this.obtenerColoresArticulos(); 
        this.cargarLoader();
        
        // Inicializar usuario_sesion
        if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER) {
            this.usuario_sesion = window.BLOGUI_USER;
        }
        
        // Cargar challenges del usuario después de inicializar la sesión
        await this.loadUserChallenges();

        // Event listener para cerrar dropdowns al hacer click fuera
        document.addEventListener('click', (event) => {
            const dropdownContainers = document.querySelectorAll('.articulo-dropdown-container');
            const winnerBannerContainer = document.querySelector('.winner-article-close-container');
            let clickedInsideDropdown = false;
            
            if(winnerBannerContainer && !winnerBannerContainer.contains(event.target)) {
                this.showWinnerBannerDropdown = false;
            }
            
            dropdownContainers.forEach(container => {
                if (container.contains(event.target)) {
                    clickedInsideDropdown = true;
                }
            });
            
            if (!clickedInsideDropdown) {
                this.closeAllDropdowns();
            }
        });
        
        // Agregar event listener para registrar progreso antes de cerrar
        window.addEventListener('beforeunload', () => {
            registrarProgresoLectura(lecturaProgreso);
        });
        
        // Event listener para detectar cambios de tema
        window.addEventListener('theme-changed', (e) => {
            this.isDarkMode = e.detail.theme === 'dark';
        });

        this.$root.$on('comentario-guardado', (datosComentario) => {
            this.enviarNotificacionComentario(datosComentario, this.articulo.id);
        });
        
        this.idArticulo = this.getQueryParams('id');
        idArticulo = this.idArticulo;
        window.compartirRed = this.compartirRed; // Hacer accesible la función globalmente
        window.copiarEnlace = this.copiarEnlace; 
        window.abrirModal = this.abrirModal;
        window.cerrarModal = this.cerrarModal;
        window.copiarDesdeModal = this.copiarDesdeModal;
        document.querySelector('title').textContent='Blogui | Leer';
        this.articulo.id = this.getQueryParams('id');
        this.idGrupo = this.getQueryParams('id_grupo') ? parseInt(this.getQueryParams('id_grupo')) : 0;
        this.edit=this.getQueryParams('edit')==='true'?true:false;
        this.bookmarkScroll=this.getQueryParams('book-mark')==='true'?true:false;
        
        const urlToken = this.getQueryParams('token');
        
        // Capturar contexto de navegación
        this.contextoNavegacion = this.getQueryParams('contexto') || null;
        this.autorIdContexto = this.getQueryParams('autor_id') || null;
        this.categoriaIdContexto = this.getQueryParams('categoria_id') || null;
        this.tagContexto = this.getQueryParams('tag') || null;

        // Limpiar contextos anteriores que no coincidan con el contexto actual
        const contextoActualKey = this.contextoNavegacion && (
            (this.contextoNavegacion === 'autor' && this.autorIdContexto) ||
            (this.contextoNavegacion === 'categoria' && this.categoriaIdContexto) ||
            (this.contextoNavegacion === 'tag' && this.tagContexto)
        ) ? `${this.contextoNavegacion}_${this.autorIdContexto || this.categoriaIdContexto || this.tagContexto}` : null;

        if(contextoActualKey)
        {
            let articulosVistosPorContextoStorage = sessionStorage.getItem('articulosVistosPorContexto');
            if(articulosVistosPorContextoStorage)
            {
                articulosVistosPorContextoStorage = JSON.parse(articulosVistosPorContextoStorage);
                const keys = Object.keys(articulosVistosPorContextoStorage);
                keys.forEach(key => {
                    if(key !== contextoActualKey)
                    {
                        delete articulosVistosPorContextoStorage[key];
                    }
                });
                sessionStorage.setItem('articulosVistosPorContexto', JSON.stringify(articulosVistosPorContextoStorage));
            }
        }
        else
        {
            sessionStorage.removeItem('articulosVistosPorContexto');
        }

        // Restaurar estado "Ya estás al día" si viene de artículos leídos
        const vieneDeLeidos = this.getQueryParams('leidos');
        if(vieneDeLeidos === '1') {
            this.yaEstasAlDia = true;
            // También restaurar la secuencia de artículos leídos si existe
            const secuenciaLeidosGuardada = sessionStorage.getItem('secuenciaArticulosLeidos');
            const indiceLeidosGuardado = sessionStorage.getItem('indiceSecuenciaLeidos');
            if(secuenciaLeidosGuardada && indiceLeidosGuardado) {
                this.secuenciaArticulosLeidos = JSON.parse(secuenciaLeidosGuardada);
                this.indiceSecuenciaLeidos = parseInt(indiceLeidosGuardado);
            }
        }

        this.secuenciaFallback = [];
        this.indiceSecuenciaActual = 0;

        // Verificar si se debe mostrar el modal de fallback
        const mostrarModalFallback = sessionStorage.getItem('mostrarModalFallback');
        if(mostrarModalFallback === 'true' && !this.contextoNavegacion) {
            this.showFallbackModal = true;
            sessionStorage.removeItem('mostrarModalFallback');
        }

        // Cargar secuencia desde sessionStorage si existe
        const secuenciaGuardada = sessionStorage.getItem('secuenciaFallback');
        const indiceGuardado = sessionStorage.getItem('indiceSecuenciaActual');
        
        if(secuenciaGuardada && indiceGuardado) {
            this.secuenciaFallback = JSON.parse(secuenciaGuardada);
            this.indiceSecuenciaActual = parseInt(indiceGuardado);
        }
        
        // Verificar si las variables de sesión ya están disponibles
        if (window.isBloguiSessionReady()) {
            // Validar autorización para modo edición
            if (this.edit) {
                await this.validarAutorizacionEdicion(urlToken);
            }
        } else {
            // Esperar a que las variables de sesión estén disponibles
            window.waitForBloguiSession(async () => {
                // Validar autorización para modo edición
                if (this.edit) {
                    await this.validarAutorizacionEdicion(urlToken);
                }
            });
        }
        // Corrector ortográfico
        if (window.spellChecker && window.spellChecker.initialize) {
            window.spellChecker.initialize();
        }
        
        this.$root.$on('fromChildOpenPopup',(e)=>{
            this.openPopup(e);
        });
        
        let url = `${global_apiserver}/public/blogui/articulo/?id=${this.articulo.id}&usuario_actual=${window.BLOGUI_USER_ID || 0}`;
        if (urlToken) {
            url += `&token=${urlToken}`;
        }
        let responseUser = await axios.get(url);
        
        // Si hay error en la respuesta (artículo privado sin acceso)
        if (responseUser.data.response === 'error') {
            if (responseUser.data.codigo === 'SIN_INVITACION') {
                this.mostrarPantallaPrivada(responseUser.data);
                return;
            }
            // Para otros errores, mostrar acceso denegado
            this.denegarAccesoArticulo(responseUser.data.message);
            return;
        }
        
        if (responseUser.data.data) {
            let data = responseUser.data.data;
            
            // Asignar el autor antes de verificar bloqueo
            this.articulo.author = data.AUTHOR;
            
            // Asignar todos los datos del artículo incluyendo el flag de bloqueo
            Object.assign(this.articulo, data);
            
            
            // Verificar bloqueo mutuo antes de procesar el artículo
            const hayBloqueo = await this.verificarBloqueoMutuo();
            if (hayBloqueo) {
                return; // No procesar el artículo si hay bloqueo
            }
            if (data.FECHA_MODIFICACION) {
                this.articulo.fechaEdicion = data.FECHA_MODIFICACION;
            } else {
                this.articulo.fechaEdicion = '';
            }

            if (data.FECHA_CREACION) {
                const fechaCreacion = new Date(data.FECHA_CREACION.replace(' ', 'T'));
                this.articulo.fechaPub = fechaCreacion.toISOString();
            }
            
            this.articulo.id_categoria=data.ID_CATEGORIA;
            this.articulo.categoria_nombre = data.NOMBRE_CATEGORIA;
            this.articulo.id_color = data.ID_COLOR;
            this.articulo.ia = data.ASISTIDO_IA || 0; // Asegurarse de que ia tenga un valor numérico
            this.articulo.valor_hex = data.VALOR_HEX;
            this.articulo.destacado = data.DESTACADO || 0;
            if(this.articulo.destacado == 1 && this.edit == false){
                document.querySelector('html').classList.add('pink-article');
                document.body.style.backgroundColor = '#E2988F';
            }
            this.articulo.status = data.STATUS;
            this.articulo.privacidad = data.PRIVACIDAD || 0;
            this.articulo.url_token = data.URL_TOKEN || null;
            
            if (this.articulo.status == 0) {
                this.validarAutorizacionArticulo(urlToken);
            }
            this.author.nombre = data.USUARIO;
            this.author.insignia = '0';
            if (data.OFICIAL === null || data.OFICIAL === undefined) {
                this.author.verificado = false;
            } else {
                const oficialNum = Number(data.OFICIAL);
                this.author.verificado = oficialNum === 1 || oficialNum === 2;
            }
            
            if (this.articulo.author) {
                try {
                    const insigniaResp = await axios.get(`${global_apiserver}/public/blogui/usuarios/${this.articulo.author}/insignia`);
                    if (insigniaResp.data && insigniaResp.data.response === 'success' && insigniaResp.data.data) {
                        this.author.insignia = String(insigniaResp.data.data.insignia || 0);
                    }
                } catch (e) {
                    this.author.insignia = '0';
                }
            }
            this.articulo.titulo = data.TITULO;
            this.articulo.descripcion=data.DESCRIPCION;
            this.articulo.contenido = data.CONTENIDO;
            this.articulo.comentarios = data.COMENTARIOS || 0;
            this.articulo.edicion = data.FECHA_EDICION; //fecha edicion cambio
            this.articulo.likes = data.LIKES || 0;
            this.articulo.vistas = data.VISTAS || 0;

            await this.loadArticleChallenge();

            this.$nextTick(() => {
            // Lógica para el editor en modo edición
                if (this.edit) {
                    // Esperar a que el editor esté listo
                    const checkEditorReady = () => {
                        if (window.editor) {
                            // Agregar clase para mostrar el borde del editor
                            const editorElement = document.getElementById('editor');
                            if (editorElement) {
                                editorElement.classList.add('editor-ready');
                            }
                        } else {
                            setTimeout(checkEditorReady, 100);
                        }
                    };
                    checkEditorReady();
                }

                // justo después de que window.editor esté listo en modo edición
                const waitEditor = () => {
                    if (window.editor && window.editor.ui?.view?.editable?.element) {
                        // Cablear menciones a este editor
                        this.wireBloguiMentions(window.editor, 'editor');

                        // Reposicionar pop-up si hay scroll o resize
                        ['scroll', 'resize'].forEach(evt => {
                        window.addEventListener(evt, () => {
                            if (this.mentionBox.visible) this.renderMentionBox();
                        }, { passive: true });
                        });
                    } else {
                        setTimeout(waitEditor, 50);
                    }
                };
                waitEditor();
 
                //fecha edicion cambio
                if (data.FECHA_EDICION) {
                    const partes = data.FECHA_EDICION.split(/[- :]/);
                    const fecha = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                    const nombresMeses = [
                        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                    ];
                    const dia = fecha.getUTCDate();
                    const mes = nombresMeses[fecha.getUTCMonth()];
                    const horas = fecha.getUTCHours().toString().padStart(2, '0');
                    const minutos = fecha.getUTCMinutes().toString().padStart(2, '0');

                    this.articulo.fechaEd = `Editado ${dia} de ${mes} ${horas}:${minutos}`;
                    
                } else {
                    this.articulo.fechaEd = '';
                }
                const progresoLectura = parseFloat(this.getQueryParams('progreso_lectura')) || 0;
                //mejorar
                if (progresoLectura > 0) {
                    const article = document.getElementById('contenidoArticulo');
                    if (article) {
                        const images = article.querySelectorAll('img');
                        const viewportHeight = window.innerHeight;
                        const umbralHeight = viewportHeight * 0.80;

                        const onImagesLoaded = () => {
                            scrollToProgress(progresoLectura);
                        };

                        if (images.length > 0) {
                            let loadedImages = 0;
                            images.forEach((img) => {
                                if (img.complete) {
                                    loadedImages++;
                                } else {
                                    img.onload = img.onerror = () => {
                                        loadedImages++;
                                        if (loadedImages === images.length) {
                                            onImagesLoaded();
                                        }
                                    };
                                }
                            });
                            if (loadedImages === images.length) onImagesLoaded();
                        } else {
                            onImagesLoaded();
                        }
                    }
                }
                //fin mejorar
            });

            this.articulo.tags = data.ETIQUETAS
                ? data.ETIQUETAS.split(',').map(tag => tag.trim().replace(/^#/, ''))
                : [];

            this.articulo.time= Math.round(data.TIEMPO_LECTURA);
            this.articulo.anclado = data.ANCLADO;
            this.articulo.is_IA = data.ASISTIDO_IA;
            this.articulo.is_suitable = data.APTO_MENORES;
            this.articulo.vistas = data.VISTAS || 0;
            
            this.$nextTick(() => {
                const appArticulo = document.getElementById('app-articulo');
                if(appArticulo && appArticulo.classList.contains('hidden-contenido')) {
                    appArticulo.classList.remove('hidden-contenido');
                }
                
                const contenidoElement = document.getElementById('contenidoArticulo');
                if(contenidoElement) {
                    contenidoElement.style.visibility = 'visible';
                }
                
                const loader = document.getElementById('contenido-loader');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                
                document.body.classList.remove('no-scroll');
            });

            //this.articulo.fechaPub= data.FECHA_CREACION;
            this.$root.$emit('chargeArticle')
            
            if(data.STATUS == 0 && data.FECHA_PUBLICACION == null){
                fecha = new Date(data.FECHA_CREACION);
                
            }else{
                fecha = new Date(data.FECHA_PUBLICACION);
            }

            const nombresMeses = [
                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
            ];
            const dia = fecha.getDate();
            const mes = nombresMeses[fecha.getMonth()];
            const año = fecha.getFullYear();

            if(data.STATUS == 0 && data.FECHA_PUBLICACION == null){
                fechaFormateada = `${dia} de ${mes}`;
                
            }else{
                fechaFormateada = `${dia} de ${mes}`;
            }
            this.articulo.fotoPerfil= data.FOTO_PERFIL;
            if (!this.articulo.fotoPerfil) {
                this.articulo.fotoPerfil = './assets/images/perfil.svg';
            } else {
                this.articulo.fotoPerfil = global_reposerver + '/public/' + this.articulo.fotoPerfil;
            }

            this.articulo.fechaPub= fechaFormateada;

            this.tags = data.ETIQUETAS ? data.ETIQUETAS.split(',').filter(tag => tag.trim() !== '') : [];
            this.author.nombre=data.USUARIO;
            this.author.biografia=data.BIOGRAFIA;
            this.author.insignia = '0';
            if (data.OFICIAL === null || data.OFICIAL === undefined) {
                this.author.verificado = false;
            } else {
                const oficialNum = Number(data.OFICIAL);
                this.author.verificado = oficialNum === 1 || oficialNum === 2;
            }
            
            if (this.articulo.author) {
                try {
                    const insigniaResp = await axios.get(`${global_apiserver}/public/blogui/usuarios/${this.articulo.author}/insignia`);
                    if (insigniaResp.data && insigniaResp.data.response === 'success' && insigniaResp.data.data) {
                        this.author.insignia = String(insigniaResp.data.data.insignia || 0);
                    }
                } catch (e) {
                    this.author.insignia = '0';
                }
            }
            this.author.seguidores = data.SEGUIDORES || 0;
            let usuario = null;
            if(window.isUserAuthenticated() && window.BLOGUI_USER_EMAIL){
                usuario = {
                    ID: window.BLOGUI_USER_ID,
                    EMAIL: window.BLOGUI_USER_EMAIL,
                    USUARIO: window.BLOGUI_USER?.USUARIO || '',
                    NOMBRE: window.BLOGUI_USER?.NOMBRE || '',
                    BIOGRAFIA: window.BLOGUI_USER?.BIOGRAFIA || '',
                    FOTO_PERFIL: window.BLOGUI_USER?.FOTO_PERFIL || null,
                    LINK_EXTERNO: window.BLOGUI_USER?.LINK_EXTERNO || null
                };
            }
            
this.author.id = usuario ? usuario.ID : null;

            if (data.OFICIAL !== null && data.OFICIAL !== undefined) {
                const oficialNum = Number(data.OFICIAL);
                this.author.verificado = oficialNum === 1 || oficialNum === 2;
            }

            let verificarSiguiendo = await axios.get(`${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${this.articulo.author}&id_usuario=${this.author.id}`);
            this.seguido = verificarSiguiendo.data.seguido;

            let urlLikes = `${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${this.articulo.id}&id_usuario=${this.author.id}`;
            if (this.idGrupo > 0) {
                urlLikes += `&id_grupo=${this.idGrupo}`;
            }
            const likeResponse = await axios.get(urlLikes);
            this.articulo.isLike = likeResponse.data.like || false;
            this.articulo.likes = data.LIKES || 0;

            try {
                const guardadoResponse = await axios.get(`${global_apiserver}/public/blogui/guardado?id=${this.articulo.id}&autor=${this.author.id}`);
                this.articulo.isSave = guardadoResponse.data.guardado || 0;
            } catch (error) {
                console.error('Error al verificar estado de guardado:', error);
                this.articulo.isSave = 0;
            }

            const articulosIds = this.articulos.map(articulo => articulo.id);

            if (articulosIds.length > 0) {
                const likesResponse = await axios.post(`${global_apiserver}/public/blogui/articulo/likes/batch`, {
                    usuario_id: this.author.id,
                    articulos_ids: articulosIds
                });

                if (likesResponse.data.response === 'success') {
                    const likesMap = {};
                    likesResponse.data.data.forEach(item => {
                        likesMap[item.articulo_id] = item.isLike;
                    });

                    this.articulos.forEach(articulo => {
                        articulo.isLike = likesMap[articulo.id] || false;
                    });
                }
            }
            
            if(usuario && usuario.ID === this.articulo.author){
                this.isAuthor = true;
            }
            
            if (data.OFICIAL !== null && data.OFICIAL !== undefined) {
                const oficialNum = Number(data.OFICIAL);
                this.author.verificado = oficialNum === 1 || oficialNum === 2;
            }
            
            if(window.isUserAuthenticated() && !this.edit) {
                this.$nextTick(async () => {
                    if(this.yaEstasAlDia) {
                        // Si ya estamos en modo "Ya estás al día", obtener artículos leídos
                        await this.obtenerArticulosLeidos();
                    } else {
                        // Si no, obtener artículos nuevos (sin incrementar índice, solo para mostrar)
                        await this.obtenerSiguienteArticulo(false);
                    }
                    await new Promise(resolve => setTimeout(resolve, 100));

                    await this.obtenerHighlights();
                    await this.obtenerBookMarks();
                });           
            }
            
            if(this.edit===true){
                document.querySelector('title').textContent='Blogui | Editar';
                await this.toEdit(this.articulo.author,this.articulo.contenido);
                const titleTextArea = document.getElementById('titulo-blogui-textArea')
                await this.autoResizeEtiqueta(titleTextArea)
                const descripcionTextArea = document.getElementById('descripcion-blogui-textArea');
                await this.autoResizeEtiqueta(descripcionTextArea)
                
                let ultimaNotificacion = Date.now();

                setInterval(() => {
                    this.guardarBlogSync(0, true); // true = autoguardado

                    const ahora = Date.now();
                    if (ahora - ultimaNotificacion >= 5 * 60 * 1000) { // 5 minutos
                        ultimaNotificacion = ahora;

                        Swal.fire({
                            title: 'Autoguardado',
                            text: 'Tu artículo se ha guardado automáticamente',
                            icon: 'success',
                            toast: true,
                            position: 'top-right',
                            timer: 5000,
                            showConfirmButton: false,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'swal2-toast-popup-mobile',
                                title: 'swal2-toast-title-mobile',
                                htmlContainer: 'swal2-toast-text-mobile',
                            },
                            background: '#28a745',
                            color: '#fff'
                        });
                    }

                }, 30000); // 30 segundos
            }else{
                this.verificarCookies();
                
                if(window.isUserAuthenticated())
                {
                    this.guardarVista();
                }
                
                // Si hay navegación rápida, cargar artículos relacionados en segundo plano
                if (navegacionRapida === 'true') {
                    this.obtenerArticulosRelacionados();
                } else {
                    await this.obtenerArticulosRelacionados()
                }
                
                await this.verificarArticuloGanador();
            }
        }else{
            window.location.href ='404';
        }
        // await this.obtenerHighlights();
        // await this.obtenerBookMarks();

        const container = document.getElementById('contenidoArticulo');
        if (!container) return;

        container.addEventListener('click', (e) => {
            const highlight = e.target.closest('.highlighted[data-id]');
            if (!highlight) return;

            handleHighlightClick({
                target: highlight
            });
        });

        this.idUsuario = this.getCookie('idUsuario');
        
        let sesion = null;
        if(window.isUserAuthenticated() && window.BLOGUI_USER_EMAIL){
            sesion = {
                ID: window.BLOGUI_USER_ID,
                EMAIL: window.BLOGUI_USER_EMAIL,
                USUARIO: window.BLOGUI_USER?.USUARIO || '',
                NOMBRE: window.BLOGUI_USER?.NOMBRE || '',
                BIOGRAFIA: window.BLOGUI_USER?.BIOGRAFIA || '',
                FOTO_PERFIL: window.BLOGUI_USER?.FOTO_PERFIL || null,
                INSIGNIA: window.BLOGUI_USER?.INSIGNIA || null,
                LINK_EXTERNO: window.BLOGUI_USER?.LINK_EXTERNO || null
            };
        }
        
        if (sesion != null) {
            
            this.usuarioSesion = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${sesion.EMAIL}`);
            this.datosSesion = this.usuarioSesion.data.data;
            // Verificar si ya se sigue al usuario
            //let responseSeguido = await axios.get(`${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${this.idUsuario}&id_usuario=${this.usuarioSesion.data.data.ID}`);
            //this.seguido = responseSeguido.data.seguido;

 
        }
        this.showComent=false;
        this.verComentarios = sessionStorage.getItem('verComentarios');
        
        if (this.verComentarios === 'true') {
            sessionStorage.removeItem('verComentarios');
            sessionStorage.removeItem('navegacionRapida');
            this.showComent = true;
            
            if (navegacionRapida === 'true') {
                // Para navegación rápida, abrir comentarios inmediatamente
                this.$nextTick(() => {
                    this.scrollComentariosOptimizado();
                });
            } else {
                this.$nextTick(() => {
                    this.scrollComentarios();
                });
            }
        }
        
        // Si hay navegación rápida pero no verComentarios, abrir comentarios de inmediato
        if (navegacionRapida === 'true' && !this.verComentarios) {
            this.showComent = true;
            sessionStorage.removeItem('navegacionRapida');
        }
        
        if (window.location.hash.startsWith("#comentario-")) {
            this.showComent = true;
            
            const commentId = window.location.hash.replace("#comentario-", "");
            this.comentarioObjetivoId = commentId;
            
            // Esperar a que se carguen los comentarios
            this.$root.$once('comentariosCargados', (comentarios) => {
                this.comentarios = comentarios;
                // DESHABILITADO: comments.php maneja la navegación automáticamente
                // this.$nextTick(() => {
                //     this.expandirRespuestasSiNecesario(commentId);
                // });
            });
        }
        if (this.author.id !== this.articulo.author) {
            this.isAuthor = false; 
        } else {
            this.isAuthor = true; 
        }
            
        const scrollPosition = localStorage.getItem('scrollPosition'); 
        if (scrollPosition) {
            window.scrollTo(0, parseInt(scrollPosition)); 
            localStorage.removeItem('scrollPosition'); 
        }
        if (window.editor && typeof window.editor.getData === 'function') {
            this.articulo.contenido = window.editor.getData();
            this.articulo.contenido = this.asignar_ids_html(this.articulo.contenido);
        }

        //window.addEventListener('click', this.closeMenuOnClickOutside);
        
        if (this.edit){
            const editorElement = document.getElementById('editor');
            
            // Variable para detectar composición de caracteres (acentos)
            this.isComposing = false;
            
            // Event listener para detectar cuando empieza la composición (acentos)
            editorElement.addEventListener('compositionstart', () => {
                this.isComposing = true;
            });
            
            // Event listener para detectar cuando termina la composición
            editorElement.addEventListener('compositionend', () => {
                this.isComposing = false;
            });
            
            let scrollTimeout = null;
            
            editorElement.addEventListener("input", () => {
                const isIOS = navigator.userAgent.match(/iPhone|iPad|iPod/i);
                if (!isIOS) {
                    clearTimeout(scrollTimeout);
                    scrollTimeout = setTimeout(() => {
                        this.adjustScroll();
                    }, 100);
                }
            });
            
            editorElement.addEventListener("keyup", (event) => {
                const isIOS = navigator.userAgent.match(/iPhone|iPad|iPod/i);
                if (!isIOS) {
                    if (event.key === "Enter" || event.key === " " || event.key.length === 1) {
                        clearTimeout(scrollTimeout);
                        scrollTimeout = setTimeout(() => {
                            this.adjustScroll();
                        }, 50);
                    }
                }
            });
            
            editorElement.addEventListener('keydown', (event) => {
                const isIOS = navigator.userAgent.match(/iPhone|iPad|iPod/i);
                if (!isIOS) {
                    if (event.key === "Enter") {
                        setTimeout(() => {
                            this.adjustScroll();
                        }, 150);
                    }
                }
            });
        }
        this.$root.$on('like-updated', this.updateLikeStatus);
        
        // Event listeners para manejo de comentarios anidados
        this.$root.$on('comentariosCargados', (comentarios) => {
            this.comentarios = comentarios;
            // DESHABILITADO: comments.php maneja la navegación automáticamente
            // if (this.comentarioObjetivoId) {
            //     this.$nextTick(() => {
            //         this.expandirRespuestasSiNecesario(this.comentarioObjetivoId);
            //     });
            // }
        });
        
        this.$root.$on('respuestasCargadas', (data) => {
            if (data.targetCommentId) {
                const targetInRespuestas = data.respuestas.find(r => r.ID == data.targetCommentId);
                if (targetInRespuestas) {
                    // NO expandir automáticamente el comentario objetivo
                    // this.$set(targetInRespuestas, 'showRespuestas', true);
                    
                    // Solo cargar las respuestas del objetivo pero mantenerlas colapsadas
                    const childComponent = this.$refs[`comentario-${data.comentarioId}`];
                    if (childComponent && childComponent.cargarRespuestasComentario) {
                        childComponent.cargarRespuestasComentario(targetInRespuestas.ID, null);
                    }
                }
            }
        });
        
        // Configurar listener para detener timer cuando el usuario navega
        window.addEventListener('beforeunload', () => {
            this.detenerTimer();
        });
        
        // Configurar listener para cuando el usuario navega hacia atrás
        window.addEventListener('popstate', () => {
            this.detenerTimer();
        });
    }, 
    beforeDestroy() {
        this.$root.$off('like-updated', this.updateLikeStatus);
        
        // Limpiar timer de navegación
        this.detenerTimer();
        
        // Limpiar listeners de navegación
        window.removeEventListener('beforeunload', this.detenerTimer);
        window.removeEventListener('popstate', this.detenerTimer);
        
        window.dispatchEvent(new CustomEvent('blogui-article-challenge-clear'));
    },
    watch: {
        articulosLeidos: {
            handler(newVal) {
                // Guardar en localStorage cuando cambie la lista
                localStorage.setItem('articulosLeidos', JSON.stringify(newVal));
            },
            deep: true
        },
    },
    methods: {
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
                    return "";
                }

                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/${idArticulo}`);

                if (response.data && response.data.data && response.data.data.CONTENIDO) {
                    // CAMBIO: Usar limpiarContenidoCompleto en lugar de limpiarHTML
                    let contenidoCompleto = this.limpiarContenidoCompleto(response.data.data.CONTENIDO || response.data.data.DESCRIPCION || "");
                    return contenidoCompleto;
                } else {
                    return "";
                }

            } catch (error) {
                return "";
            }
        },
        cargarLoader: async function () {
            // Bloquear scroll
            document.body.classList.add('no-scroll');
            const loader = document.getElementById('contenido-loader');
            if (loader) {
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
            }
            const appArticulo = document.getElementById('app-articulo');
            if(appArticulo) {
                appArticulo.classList.add('hidden-contenido');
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
                        console.error(`Error al cargar contenido completo del artículo ${id}:`, error);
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
        scrollComentarios(){
            const scrollSeccion = document.getElementById("section-comentarios-art");
            if (scrollSeccion) 
            {
                const yS = scrollSeccion.getBoundingClientRect().top + window.pageYOffset;
                window.scrollTo({ top: yS - 180, behavior: 'smooth' });
                setTimeout(() => {
                    if (window.editor) {
                        window.editor.focus();
                    }
                }, 800); 
            }
        },
        formatFecha(fechaString, incluirHora = false) {
            if (!fechaString) return '';
            
            const fecha = new Date(fechaString);
            const nombresMeses = [
                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
            ];

            const dia = fecha.getDate();
            const mes = nombresMeses[fecha.getMonth()];
            const año = fecha.getFullYear();
            const horas = fecha.getHours().toString().padStart(2, '0');
            const minutos = fecha.getMinutes().toString().padStart(2, '0');

            return incluirHora 
                ? `${dia} de ${mes} ${año} a las ${horas}:${minutos}`
                : `${dia} de ${mes} ${año}`;
        },
        scrollComentariosOptimizado(){
            const scrollSeccion = document.getElementById("section-comentarios-art");
            if (scrollSeccion) {
                const yS = scrollSeccion.getBoundingClientRect().top + window.pageYOffset;
                window.scrollTo({ top: yS - 180, behavior: 'auto' });
                setTimeout(() => {
                    if (window.editor) {
                        window.editor.focus();
                    }
                }, 100); 
            }
        },
        async toggleLike(idArticulo) {
            // Prevenir múltiples ejecuciones simultáneas
            if (this.isProcessingLike) {
                return;
            }
            
            // Marcar que se está procesando
            this.isProcessingLike = true;

            if (!this.usuarioSesion?.data?.data?.ID) {
                this.isProcessingLike = false;
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión para dar o quitar like!</strong>',
                    showConfirmButton: true,
                    showCancelButton: true,
                    focusConfirm: false,
                    confirmButtonText: 'Iniciar sesion',
                    cancelButtonText: 'Cancelar',
                    customClass: {
                        cancelButton: 'swal-alerta-sesion-cancel',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => {
                       document.activeElement.blur(); //para quitar el focus, focusConrifm: false no me funcionó
                    }
                }).then((result) => {  
                    if (result.isConfirmed)
                    {
                        window.location.href = './login'; 
                    }
                });
                return;
            }
        
            const id_usuario = this.usuarioSesion.data.data.ID;
            const estadoReal = await this.verificarLike(idArticulo);

            if (estadoReal !== this.articulo.isLike) {
                this.articulo.isLike = estadoReal;

            // Emitir evento de sincronización (sin cambiar contador)
            this.$root.$emit('like-updated', {
                id_articulo: idArticulo,
                isLiked: estadoReal,
                likes: this.articulo.likes // Mantener el contador actual
                });
            }

            const currentlyLiked = this.articulo.isLike;
            const urlLike = `${global_apiserver}/public/blogui/articulo/like`;
            const urlUnlike = `${global_apiserver}/public/blogui/articulo/quitarlike`;
        
            const likeData = {
                id_usuario: id_usuario,
                id_articulo: idArticulo
            };
        
            // Decidir qué acción tomar (like o unlike) y llamar a la API correspondiente
            try {
                let response;
                let operacionExitosa = false; // Nueva variable para controlar
                if (currentlyLiked) {
                    response = await axios.put(urlUnlike, likeData);
        
                    if (response.data.response === 'success') {
                        this.articulo.isLike = false; 
                        this.articulo.likes = response.data.data.count;
                        operacionExitosa = true;
                    
                            // se agrega emitir evento para sincronizar con otras vistas
                            this.$root.$emit('like-updated', {
                                    id_articulo: idArticulo,
                                    isLiked: false,
                                    likes: this.articulo.likes
                            });
                            
                    } else {

                        const nuevoEstado = await this.verificarLike(idArticulo);
                        this.articulo.isLike = nuevoEstado;
                    }
                }else {
                    // --- Acción: Dar Like ---
                    response = await axios.post(urlLike, likeData);
        
                    if (response.data.response === 'success') {
                        this.articulo.isLike = true; 
                        this.articulo.likes = response.data.data.count;
                        operacionExitosa = true;

                        // se agrega emitir evento para sincronizar ocn otras vistas
                        this.$root.$emit('like-updated', {
                                id_articulo: idArticulo,
                                isLiked: true,
                                likes: this.articulo.likes
                            });
                        console.log("Enviando notificación por correo");
                        // Enviar notificación por correo cuando se da like
                        this.enviarNotificacionLike();
    

                    } else {
                        if (response.data.message && response.data.message.toLowerCase().includes('ya existe like')) {
                            this.articulo.isLike = true; 

                            // Verificar contador real del servidor
                            const estadoActual = await this.verificarLike(idArticulo);
                            this.articulo.isLike = estadoActual;    
                        } 
                    }
                }

                // NUEVA FUNCIONALIDAD: Actualizar datos de usuarios que dieron like
                if (operacionExitosa) {
                    await this.actualizarDespuesDeToggleLike();
                }

            } catch (error) {
                if (error.response) {
                    Swal.fire('Error', `Error del servidor: ${error.response.data.message || 'Error desconocido.'}`, 'error');
                } else if (error.request) {
                    Swal.fire('Error', 'No se recibió respuesta del servidor.', 'error');
                } else {
                    Swal.fire('Error', 'Error al preparar la solicitud.', 'error');
                }
                try {
                    const estadoReal = await this.verificarLike(idArticulo);
                    this.articulo.isLike = estadoReal;
                } catch (syncError) {}
            } finally {
                // Siempre liberar el flag de procesamiento
                this.isProcessingLike = false;
            }
            // Removida la llamada duplicada a actualizarDespuesDeToggleLike()
        },

        revisarOrtografia() {
            // Ejecutar revisión ortográfica usando el corrector integrado
            if (window.spellChecker && window.spellChecker.reviewAll) {
                window.spellChecker.reviewAll();
            } else {
                Swal.fire({
                    title: 'Corrector no disponible',
                    text: 'El corrector ortográfico aún se está cargando. Intenta en unos segundos.',
                    icon: 'info',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        },

        async obtenerDatosAutorFuncional(autorId) {
            try {
                if (!autorId) return null;
        
                // Usar el endpoint existente de artículos para obtener datos del autor
                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/?id=${this.articulo.id}`);
                
                if (response.data && response.data.data) {
                    const articuloData = response.data.data;
                    
                    // Extraer datos del autor del artículo actual
                    return {
                        id: autorId,
                        usuario: articuloData.USUARIO,
                        email: articuloData.EMAIL
                    };
                }
        
                return null;
            } catch (error) {
                console.error(`Error al obtener datos del autor ${autorId}:`, error);
                return null;
            }
        },
        
        async enviarNotificacionLike() {
            try {
                // Solo enviar notificación si no es el propio autor
                if (this.usuarioSesion?.data?.data?.ID === this.articulo.author) {
                    return; // No enviar notificación si el usuario se da like a sí mismo
                }
        
                // Obtener datos del autor del artículo usando la nueva función
                const datosAutor = await this.obtenerDatosAutorFuncional(this.articulo.author);
                if (!datosAutor || !datosAutor.usuario) {
                    console.log("No se pueden obtener los datos del autor");
                    return; // No enviar si no se pueden obtener los datos del autor
                }
        
                // Obtener datos del usuario que da like
                const usuarioInteractor = this.usuarioSesion?.data?.data;
                if (!usuarioInteractor || !usuarioInteractor.USUARIO) {
                    console.log("No se pueden obtener los datos del usuario");
                    return; // No enviar si no se pueden obtener los datos del usuario
                }

                // Obtener URL base del sitio y construir link completo
                const sitioUrl = await this.obtenerUrlBaseSitio();
                const linkCompletoLike = `${sitioUrl}/articulo?id=${this.articulo.id}`;
                const linkFotoPerfil = usuarioInteractor.FOTO_PERFIL ? `${global_reposerver}/public/${usuarioInteractor.FOTO_PERFIL}` : `${sitioUrl}/assets/images/perfil-1.png`;

                // Preparar datos para el correo
                const datosCorreo = {
                    email_receptor: datosAutor.email || 'gonzalezabrahamtanya@gmail.com',
                    id_usuario_receptor: datosAutor.id,
                    imagen_circular: linkFotoPerfil,
                    usuario_receptor: datosAutor.usuario || 'Usuario',
                    usuario_interactor: usuarioInteractor.USUARIO || 'Usuario',
                    tipo_interaccion: 'le ha dado like a tu blogui',
                    contenido_interactuado: this.articulo.titulo || 'Artículo',
                    link: linkCompletoLike
                };
        
                console.log("datosCorreo", datosCorreo);
        
                // Enviar correo de notificación con datos dinámicos
                const response = await axios.post(`${global_apiserver}/public/blogui/email_notificacion_like/`, datosCorreo);
        
                if (response.data.response === 'success') {
                    console.log("Notificación enviada exitosamente");
                } else {
                    // Solo mostrar error si realmente hay un error
                    console.log("Error al enviar notificación:", response.data);
                }
            } catch (error) {
                console.log("Error al enviar notificación:", error);
                // Error al enviar notificación (no crítico, no interrumpe el flujo)
            }
        },
        async enviarNotificacionComentario(comentario, idArticulo) {
            try {
                console.log("Enviando notificación de comentario:", comentario, idArticulo);
                // Solo enviar notificación si no es el propio autor del artículo
                if (this.usuarioSesion?.data?.data?.ID === this.articulo.author) {
                    return; // No enviar notificación si el usuario comenta en su propio artículo
                }

                // Obtener datos del autor del artículo
                const datosAutor = await this.obtenerDatosAutorFuncional(this.articulo.author);
                if (!datosAutor || !datosAutor.email) {
                    console.log("No se pueden obtener los datos del autor");
                    return;
                }

                // Obtener datos del usuario que comenta
                const usuarioInteractor = this.usuarioSesion?.data?.data;
                if (!usuarioInteractor || !usuarioInteractor.USUARIO) {
                    console.log("No se pueden obtener los datos del usuario");
                    return;
                }

                // Obtener URL base del sitio y construir link completo con anchor del comentario
                const sitioUrl = await this.obtenerUrlBaseSitio();
                // Construir link que incluya el anchor del comentario para redirección directa
                const linkCompletoComentario = `${sitioUrl}/articulo?id=${idArticulo}&edit=false&progreso_lectura=100.000#comentario-${comentario.id}`;
                const linkFotoPerfil = usuarioInteractor.FOTO_PERFIL ? `${global_reposerver}/public/${usuarioInteractor.FOTO_PERFIL}` : `${sitioUrl}/assets/images/perfil-1.png`;

                // Preparar datos para el correo (misma estructura que likes)
                const datosCorreo = {
                    email_receptor: datosAutor.email,
                    id_usuario_receptor: datosAutor.id,
                    imagen_circular: linkFotoPerfil,
                    usuario_receptor: datosAutor.usuario || 'Usuario',
                    usuario_interactor: usuarioInteractor.USUARIO || 'Usuario',
                    tipo_interaccion: 'ha comentado en tu blogui',
                    contenido_interactuado: this.articulo.titulo || 'Artículo',
                    link: linkCompletoComentario
                };

                console.log("Enviando notificación de comentario:", datosCorreo);

                // Enviar notificación usando el mismo patrón que likes
                const response = await axios.post(`${global_apiserver}/public/blogui/email_notificacion_comentario/`, datosCorreo);
                
                if (response.data.response === 'success') {
                    console.log("Notificación de comentario enviada exitosamente");
                } else {
                    console.log("Error al enviar notificación de comentario:", response.data.message);
                }
            } catch (error) {
                console.error('Error al enviar notificación de comentario:', error);
            }
        },
        cambiarColor() {
            // Alternar entre los colores para probar
            this.articulo.valor_hex =
              this.articulo.valor_hex === '#FFFFFF'
                ? '#585656'
                : this.articulo.valor_hex === '#585656'
                ? '#FF5733' // Color predeterminado
                : '#FFFFFF';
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

abrirModal(event) {
    if (event) event.preventDefault();
    
    // USAR GUARDAS PARA PREVENIR ERROR DE "UNDEFINED"
    const currentArticulo = this.articulo || {};
    const id = currentArticulo.id; 
    const baseUrl = window.location.origin + window.location.pathname;
    
    // 1. Determinar URL
    let shareUrl;
    if (currentArticulo.privacidad == 2 && this.isAuthor && currentArticulo.url_token) {
        shareUrl = `${baseUrl}?id=${id}&token=${currentArticulo.url_token}`;
    } else {
        shareUrl = id ? `${baseUrl}?id=${id}` : baseUrl;
    }

    // 2. Guardar estado para los modales
    this.enlaceCompartir = shareUrl;
    this.idArticuloCompartir = id; // <-- Se guarda el ID de forma segura
    this.privacidadArticuloActual = currentArticulo.privacidad;
    this.urlTokenArticuloActual = currentArticulo.url_token;
    this.mostrarModalGlobal = true;

    // 3. Mostrar el modal principal
    this.$nextTick(() => {
        const input = document.getElementById("input-link");
        if (input) input.value = this.enlaceCompartir;
        const modal = document.getElementById("modal-compartir");
        if (modal) modal.classList.add("mostrar");
    });
},
        cerrarModal() {
    
            document.getElementById("modal-compartir").classList.remove("mostrar");
        },
        copiarDesdeModal() {
            const input = document.getElementById("input-link");
            if (input) {
                try {
                    const urlParams = new URLSearchParams(window.location.search);
                    const id = urlParams.get('id');
                    const baseUrl = window.location.origin + window.location.pathname;
                    
                    // Si el artículo es oculto (privacidad = 2) y el usuario es el autor, usar el link con token
                    let shareUrl;
                    if (this.articulo.privacidad == 2 && this.isAuthor && this.articulo.url_token) {
                        shareUrl = `${baseUrl}?id=${id}&token=${this.articulo.url_token}`;
                    } else {
                        shareUrl = id ? `${baseUrl}?id=${id}` : baseUrl;
                    }
                    
                    input.value = shareUrl;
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
                    console.error("Error durante la selección del input:", error);
                }
            } else {
                console.error("Elemento #input-link no encontrado.");
            }
        },
        copiarEnlace() {
            const urlParams = new URLSearchParams(window.location.search);
            const id = urlParams.get('id');
            const baseUrl = window.location.origin + window.location.pathname;
            
            // Si el artículo es oculto (privacidad = 2) y el usuario es el autor, usar el link con token
            let shareUrl;
            if (this.articulo.privacidad == 2 && this.isAuthor && this.articulo.url_token) {
                shareUrl = `${baseUrl}?id=${id}&token=${this.articulo.url_token}`;
            } else {
                shareUrl = id ? `${baseUrl}?id=${id}` : baseUrl;
            }
            
            navigator.clipboard.writeText(shareUrl).then(() => {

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
            // Obtén solo el id del query string
            const urlParams = new URLSearchParams(window.location.search);
            const id = urlParams.get('id');
            const baseUrl = window.location.origin + window.location.pathname;
            
            // Si el artículo es oculto (privacidad = 2) y el usuario es el autor, usar el link con token
            let shareUrl;
            if (this.articulo.privacidad == 2 && this.isAuthor && this.articulo.url_token) {
                shareUrl = `${baseUrl}?id=${id}&token=${this.articulo.url_token}`;
            } else {
                shareUrl = id ? `${baseUrl}?id=${id}` : baseUrl;
            }
            
            const url = encodeURIComponent(shareUrl);

            let link = "";

            this.copiarEnlace();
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
                    navigator.clipboard.writeText(shareUrl).then(() => {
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
                                this.abrirModal(); // Reabre el modal si cancela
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
        adjustScroll(){
            if (navigator.userAgent.match(/iPhone|iPad|iPod/i)) return;
            
            requestAnimationFrame(() => {
                const editor = document.getElementById("editor");
                if (!editor) return;
        
                const sel = window.getSelection();
                if (sel && sel.rangeCount > 0 && !this.isComposing) {
                    const range = sel.getRangeAt(0);
                    const rect = range.getBoundingClientRect();
        
                    if (rect && rect.height > 0) {
                        const viewportHeight = window.innerHeight;
                        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                        
                        const cursorY = rect.top;
                        const cursorAbsoluteY = currentScroll + cursorY;
                        
                        const centerPosition = viewportHeight * 0.50;
                        const targetScroll = cursorAbsoluteY - centerPosition;
                        
                        const docHeight = document.documentElement.scrollHeight;
                        const maxScroll = docHeight - viewportHeight;
                        const finalScroll = Math.max(0, Math.min(targetScroll, maxScroll));
                        
                        window.scrollTo({
                            top: finalScroll,
                            behavior: "smooth"
                        });
                    }
                }
            });
        },
        // Libreria de Hyphenopoly 
        aplicarHyphenopoly() {
            Hyphenopoly.hyphenate(document.getElementById('contenidoArticulo'), 'es');
        },
        generarListaHoras() {
            const horas = [];
            for (let h = 0; h < 24; h++) {
                const hora = String(h).padStart(2, '0') + ':00';
                horas.push(hora);
            }
            this.listaHoras = horas;
        },
        autoResize(event) {
            const textarea = event.target;
            textarea.style.height = 'auto'; 
            textarea.style.height = `${textarea.scrollHeight}px`; 

            const newRows = Math.floor(textarea.scrollHeight / 24); // Ajusta este número según el alto de tus filas
            this.textareaRows = newRows;
        },
        getCookie(name) {
            let value = `; ${document.cookie}`;
            let parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        },
        /*menuSeguir() {
            //document.getElementById("botonDropdown").classList.toggle("show");
            
            const elemento = document.getElementById("botonDropdown2");
            elemento.classList.add("show");
            
        },*/
        async followUser() {
            try {
                if(!window.isUserAuthenticated()) return;
                console.log("idUsuario",window.BLOGUI_USER_ID);
                let follow = {
                    id_usuario: window.BLOGUI_USER_ID,
                    id_follow: this.articulo.author
                };
                
                if(follow.id_usuario === follow.id_follow){
                    return;
                }
                
                await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`, follow);
                this.seguido = true;

                // Obtener datos del usuario que está siendo seguido
                const datosUsuarioSeguido = await this.obtenerDatosAutorFuncional(this.articulo.author);
                
                if (datosUsuarioSeguido && datosUsuarioSeguido.email) {
                    console.log("Enviando notificación de seguidor");
                    await this.enviarNotificacionSeguidor(this.articulo.author, datosUsuarioSeguido);
                } else {
                    console.warn('No se pudieron obtener datos del usuario seguido para enviar notificación');
                }
            } catch (error) {
                console.error('Error al seguir usuario:', error);
            }
        },
        async unfollowUser() {
            try {
                if(!window.isUserAuthenticated()) return;
                
                let follow = {
                    id_usuario: window.BLOGUI_USER_ID,
                    id_follow: this.articulo.author
                };
                
                if(follow.id_usuario === follow.id_follow){
                    return;
                }
                
                await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`, follow);
                this.seguido = false;
            } catch (error) {
                console.error('Error al dejar de seguir usuario:', error);
            }
        },        
        /*closeMenuOnClickOutside(event) {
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
        },*/
        async obtenerHighlights() {
            this.limpiarHighlights();
            this.limpiarMarkersRangy();

            let highlights = [];
            try {
                if (!window.isUserAuthenticated()) {
                    if (toolbarHighlight && typeof toolbarHighlight.updateHighlightRemove === 'function') {
                        toolbarHighlight.updateHighlightRemove(false);
                    }
                    return;
                }

                let id_usuario = window.BLOGUI_USER_ID;
                let id_articulo = this.articulo.id;
                let response = await axios.get(`${global_apiserver}/public/blogui/highlights`, {
                    params: {
                        id_usuario: id_usuario,
                        id_articulo: id_articulo
                    }
                });

                if (response.data.response === 'success') {
                    highlights = response.data.data || [];

                    // Si no es un array, conviértelo
                    if (!Array.isArray(highlights)) {
                        highlights = [highlights];
                    }

                    highlights = highlights.filter(item => item);
                    // Aplica los highlights
                    this.aplicarHighlights(highlights);
                    if (toolbarHighlight && typeof toolbarHighlight.updateHighlightRemove === 'function') {
                        toolbarHighlight.updateHighlightRemove(highlights.length > 0);
                    }
                } else {
                    console.error('Error al obtener los highlights:', response.data.message);
                    this.limpiarHighlights();
                    if (toolbarHighlight && typeof toolbarHighlight.updateHighlightRemove === 'function') {
                        toolbarHighlight.updateHighlightRemove(false);
                    }
                }
                const highlightParam = this.getQueryParams('highlight');

                if (highlightParam) {
                    const article = document.getElementById('contenidoArticulo');

                    if (article) {
                        const scrollToHighlight = (id) => {
                            let attempts = 0;

                            const tryScroll = () => {
                                const highlightEl = document.querySelector(`span.highlighted[data-id="${id}"]`);
                                attempts++;

                                if (highlightEl) {
                                    highlightEl.scrollIntoView({
                                        behavior: "smooth",
                                        block: "center"
                                    });
                                    highlightEl.classList.add("flash-highlight");
                                    setTimeout(() => highlightEl.classList.remove("flash-highlight"), 1500);
                                } 
                                else if (attempts < 20) { 
                                    // Reintenta durante 300–400ms mientras se generan los highlights
                                    setTimeout(tryScroll, 20);
                                } 
                                else {
                                    console.warn("Highlight no encontrado después de múltiples intentos:", id);
                                }
                            };

                            tryScroll();
                        };

                        // Espera a que Vue termine de renderizar
                        this.$nextTick(() => {
                            setTimeout(() => {
                                scrollToHighlight(highlightParam);
                            }, 50);
                        });
                    }
                }
            } catch (error) {
                this.limpiarHighlights();
                if (toolbarHighlight && typeof toolbarHighlight.updateHighlightRemove === 'function') {
                    toolbarHighlight.updateHighlightRemove(false);
                }
            }
        },

        limpiarMarkersRangy() {
            const markers = document.querySelectorAll('.rangySelectionBoundary');
            markers.forEach(m => m.remove());
            document.querySelectorAll('.rangySelectionBoundary').forEach(el => {
                el.parentNode?.removeChild(el);
            });
        },

        aplicarHighlights(highlights) {
            this.highlightsOmitidos = [];
            this.limpiarHighlights();
            this.limpiarMarkersRangy();

            const container = document.getElementById("contenidoArticulo");
            if (!container) return;

            // No ordenar si vienen markers Rangy
            const allNumeric = highlights.every(
                h => !isNaN(Number(h.START_POSITION)) && !isNaN(Number(h.END_POSITION))
            );

            if (allNumeric) {
                highlights.sort((a, b) => Number(a.START_POSITION) - Number(b.START_POSITION));
            }

            highlights = highlights.filter(h => {
                return (
                    h &&
                    h.ID !== null &&
                    h.ID !== undefined &&
                    h.TEXTO_HIGHLIGHT &&
                    h.TEXTO_HIGHLIGHT.trim().length > 0
                );
            });
            
            highlights.forEach(h => {
                if (!h.ID || !h.TEXTO_HIGHLIGHT) {
                    console.warn('Highlight inválido omitido:', h);
                    this.highlightsOmitidos.push({
                        id: highlight.ID,
                    });
                }
            });

            highlights.forEach(h => {
                this.resaltarTextoConHighlight(h);
            });

            this.limpiarHighlightsInvalidos();

            if (this.highlightsOmitidos.length > 0 && !this.yaMostroAlertaHighlightsOmitidos) {
                this.yaMostroAlertaHighlightsOmitidos = true;
                const isSmallScreen = window.innerWidth < 480;

                Swal.fire({
                    title: isSmallScreen ? '' : '<strong>Error:</strong>',
                    html: `<p style="${isSmallScreen ? 'font-size: 18px' : ''}">
                            El texto que habías subrayado ha sido modificado ¿Deseas quitarlo?
                        </p>`,
                    icon: isSmallScreen ? '' : 'error',
                    showConfirmButton: true,
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'No, conservar',
                    confirmButtonColor: '#F1928D',
                    toast: true,
                    position: 'top-right',
                    timer: 30000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,   
                }).then(result => {
                    if (result.isConfirmed) {
                        this.highlightsOmitidos.forEach(h => {
                            this.eliminarHighlight(h.id);
                        });
                    }
                });
            }
        },

        limpiarHighlightsInvalidos() {
            document.querySelectorAll('.highlighted').forEach(span => {
                if (!span.dataset.id) {
                    const parent = span.parentNode;
                    while (span.firstChild) {
                        parent.insertBefore(span.firstChild, span);
                    }
                    parent.removeChild(span);
                }
            });
        },

        aplicarHighlightPorRango(h) {
            const container = document.getElementById("contenidoArticulo");
            const startPos = Number(h.START_POSITION);
            const endPos = Number(h.END_POSITION);

            if (isNaN(startPos) || isNaN(endPos) || endPos <= startPos) return false;

            const map = this.mapTextNodes(container);
            if (!map.length) return false;

            // 1. Encontrar nodos que intersectan
            const nodes = map.filter(n => !(n.end <= startPos || n.start >= endPos));
            if (!nodes.length) return false;

            const wrapperClass = "highlighted";
            const id = h.ID;

            // 2. Caso A → el highlight está en un solo nodo
            if (nodes.length === 1) {
                const n = nodes[0];
                const range = document.createRange();
                range.setStart(n.node, startPos - n.start);
                range.setEnd(n.node, endPos - n.start);

                const span = document.createElement("span");
                span.className = wrapperClass;
                span.dataset.id = id;

                range.surroundContents(span);
                span.addEventListener('click', handleHighlightClick);

                return true;
            }

            // 3. Caso B → abarca múltiples nodos
            // Fragmentar el primer nodo
            {
                const first = nodes[0];
                const range = document.createRange();
                range.setStart(first.node, startPos - first.start);
                range.setEnd(first.node, first.node.textContent.length);

                const span = document.createElement("span");
                span.className = wrapperClass;
                span.dataset.id = id;
                range.surroundContents(span);
                span.addEventListener('click', handleHighlightClick);
            }

            // Fragmentar nodos intermedios completos
            for (let i = 1; i < nodes.length - 1; i++) {
                const n = nodes[i];
                const span = document.createElement("span");
                span.className = wrapperClass;
                span.dataset.id = id;

                const full = document.createRange();
                full.selectNodeContents(n.node);
                full.surroundContents(span);
                span.addEventListener('click', handleHighlightClick);
            }

            // Fragmentar último nodo
            {
                const last = nodes[nodes.length - 1];
                const range = document.createRange();
                range.setStart(last.node, 0);
                range.setEnd(last.node, endPos - last.start);

                const span = document.createElement("span");
                span.className = wrapperClass;
                span.dataset.id = id;

                range.surroundContents(span);
                span.addEventListener('click', handleHighlightClick);
            }

            return true;
        },

        recalcularOffsets(highlight) {
            const container = document.getElementById("contenidoArticulo");
            const textoPlano = container.textContent.normalize("NFC");

            const objetivo = highlight.TEXTO_HIGHLIGHT.normalize("NFC");

            const idx = textoPlano.indexOf(objetivo);
            if (idx === -1) return null;

            return {
                start: idx,
                end: idx + objetivo.length
            };
        },

        mapTextNodes(root) {
            let map = [];
            let pos = 0;

            function walk(node) {
                if (node.nodeType === Node.TEXT_NODE) {
                    const text = node.textContent;
                    map.push({
                        node,
                        start: pos,
                        end: pos + text.length
                    });
                    pos += text.length;
                } else {
                    node.childNodes.forEach(walk);
                }
            }

            walk(root);
            return map;
        },
        
        aplicarHighlightPorTexto(texto, id) {
            const container = document.getElementById("contenidoArticulo");
            const needle = this.cleanInvisible(texto);

            const walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT);

            let node;
            while (node = walker.nextNode()) {
                const content = this.cleanInvisible(node.textContent);

                const idx = content.indexOf(needle);

                if (idx !== -1) {
                    const range = document.createRange();
                    range.setStart(node, idx);
                    range.setEnd(node, idx + needle.length);

                    const wrapper = document.createElement("span");
                    wrapper.className = "highlighted";
                    wrapper.dataset.id = id;
                    wrapper.addEventListener('click', handleHighlightClick);

                    range.surroundContents(wrapper);
                    return true;
                }
            }
            return false;
        },

        cleanInvisible(str) {
            return str
                ?.replace(/[\u200B-\u200D\uFEFF]/g, "") // zero-width chars
                .normalize("NFC");
        },

        limpiarHighlights() {
            const actuales = document.querySelectorAll('.highlighted[data-id]');

            actuales.forEach(span => {
                const parent = span.parentNode;

                // Evita romper el árbol moviendo los nodos internos hacia afuera
                while (span.firstChild) parent.insertBefore(span.firstChild, span);

                // Remueve el span vacío
                parent.removeChild(span);
            });

            // 2. Eliminar spans residuales sin data-id (por si quedó alguno roto)
            const rotos = document.querySelectorAll('.highlighted:not([data-id])');

            rotos.forEach(span => {
                const parent = span.parentNode;
                while (span.firstChild) parent.insertBefore(span.firstChild, span);
                parent.removeChild(span);
            });

            // 3. Avisar a la UI que ya no existe highlight
            if (toolbarHighlight && typeof toolbarHighlight.updateHighlightRemove === 'function') {
                toolbarHighlight.updateHighlightRemove(false);
            }
        },

        resaltarTextoConHighlight(highlight) {
            if (!this.compararTextoHighlight(highlight)) {
                console.warn("Highlight", highlight.ID, "omitido por baja similitud");
                this.highlightsOmitidos.push({
                    id: highlight.ID,
                });

                return;
            }

            const startMarker = document.getElementById(highlight.START_POSITION);
            const endMarker = document.getElementById(highlight.END_POSITION);

            if (startMarker && endMarker) {
                try {
                    this.resaltarConMarkers(startMarker, endMarker, highlight);
                    return;
                } catch (err) {
                    console.warn("Falló highlight con markers, usando alterno:", err);
                }
            }

            const startPos = Number(highlight.START_POSITION);
            const endPos = Number(highlight.END_POSITION);

            if (!isNaN(startPos) && !isNaN(endPos)) {
                if (this.aplicarHighlightPorRango(highlight)) return;

                // Si falla, intento desplazando ±5 caracteres
                const mejor = this.buscarMejorRangoPorDesplazamiento(highlight);

                if (mejor) {
                    highlight.START_POSITION = mejor.start;
                    highlight.END_POSITION = mejor.end;
                    this.aplicarHighlightPorRango(highlight);
                    return;
                }
            }

            // Caso Rangy roto 
            if ((highlight.START_POSITION + "").startsWith("selectionBoundary_")) {
                this.aplicarHighlightPorTexto(highlight.TEXTO_HIGHLIGHT, highlight.ID);
                return;
            }
        },
        
        resaltarConMarkers(startMarker, endMarker, highlight) {
            const range = document.createRange();
            range.setStartAfter(startMarker);
            range.setEndBefore(endMarker);

            const span = document.createElement("span");
            span.className = "highlighted";
            span.dataset.id = highlight.ID;
            span.addEventListener("click", handleHighlightClick);

            range.surroundContents(span);
        },

        compararTextoHighlight(highlight) {
            const container = document.getElementById("contenidoArticulo");
            if (!container) return false;

            const textoBD = this.cleanInvisible(highlight.TEXTO_HIGHLIGHT || "").trim();
            if (!textoBD) return false;

            const startPos = Number(highlight.START_POSITION);
            const endPos = Number(highlight.END_POSITION);

            let textoActual = "";

            // --- A) Caso NUMERIC RANGE ---
            if (!isNaN(startPos) && !isNaN(endPos) && endPos > startPos) {
                const plano = this.cleanInvisible(container.textContent).normalize("NFC");
                textoActual = plano.slice(startPos, endPos);
            }

            // --- B) Caso TEXTO DIRECTO
            if (!textoActual && textoBD) {
                const plano = this.cleanInvisible(container.textContent);
                const idx = plano.indexOf(textoBD);
                if (idx !== -1) textoActual = plano.slice(idx, idx + textoBD.length);
            }

            // Normalizar
            textoActual = textoActual.trim().normalize("NFC");

            if (!textoActual) return false;

            // Comparar similaridad
            const sim = this.similarity(textoActual, textoBD);

            return sim >= 0.6;
        },

        similarity(a, b) {
            const longer = a.length > b.length ? a : b;
            const shorter = a.length > b.length ? b : a;

            const longerLength = longer.length;
            if (longerLength === 0) return 1;

            return (longerLength - this.editDistance(longer, shorter)) / longerLength;
        },

        editDistance(a, b) {
            a = a.toLowerCase();
            b = b.toLowerCase();

            const matrix = [];
            let i;
            for (i = 0; i <= b.length; i++) matrix[i] = [i];

            let j;
            for (j = 0; j <= a.length; j++) matrix[0][j] = j;

            for (i = 1; i <= b.length; i++) {
                for (j = 1; j <= a.length; j++) {
                    matrix[i][j] = Math.min(
                        matrix[i - 1][j] + 1,
                        matrix[i][j - 1] + 1,
                        matrix[i - 1][j - 1] + (a[j - 1] === b[i - 1] ? 0 : 1)
                    );
                }
            }

            return matrix[b.length][a.length];
        },

        buscarMejorRangoPorDesplazamiento(highlight) {
            const container = document.getElementById("contenidoArticulo");
            if (!container) return null;

            const texto = this.cleanInvisible(container.textContent);
            const objetivo = this.cleanInvisible(highlight.TEXTO_HIGHLIGHT);
            const len = objetivo.length;

            const startOriginal = Number(highlight.START_POSITION);
            if (isNaN(startOriginal)) return null;

            let best = {
                sim: -1,
                start: null,
                end: null
            };

            for (let shift = -5; shift <= 5; shift++) {
                const start = startOriginal + shift;
                const end = start + len;

                if (start < 0 || end > texto.length) continue;

                const fragment = texto.slice(start, end);
                const sim = this.similarity(fragment, objetivo);

                if (sim > best.sim) {
                    best.sim = sim;
                    best.start = start;
                    best.end = end;
                }
            }

            // Si la similitud es buena, lo devolvemos
            if (best.sim >= 0.8) {
                return best;
            }

            return null;
        },

        async obtenerBookMarks() {
            try {
                let id_usuario = await this.getUsuario();
                let id_articulo = this.articulo.id;
                let response = await axios.get(`${global_apiserver}/public/blogui/bookmarks`, {
                    params: {
                        id_usuario: id_usuario,
                        id_articulo: id_articulo
                    }
                });
                if (response.data.response === 'success') {
                    let bookmarks = response.data.data;
                    
                    if (!Array.isArray(bookmarks)) {
                        bookmarks = [bookmarks];
                    }
        
                    const activeBookmarks = bookmarks.filter(b => Number(b.ARCHIVADO) === 0);
                    this.bookmarkSaved = activeBookmarks.map(bookmark => {
                        const elemento = document.getElementById(bookmark.MARCA_BOOKMARK);
                        let parrafoCompleto = elemento ? elemento.closest("p")?.textContent || '' : '';

        
                        return {
                            ...bookmark,
                            PARRAFO_COMPLETO: parrafoCompleto // Agregamos el párrafo al bookmark
                        };
                    });
        
                    this.aplicarBookMark(this.bookmarkSaved);
                    if (activeBookmarks.length > 0) {
                        toolbarHighlight.updateCanRemove(true);
                    }
                } else {
                    console.error('Error al obtener los bookmarks:', response.data.message);
                }
            } catch (error) {
                console.error('Error en la solicitud para obtener los bookmarks:', error);
            }
        },

        aplicarBookMark(bookmarks) {
            bookmarks.forEach((bookmark) => {
                try {
                    const parrafo = document.getElementById(bookmark.MARCA_BOOKMARK);
        
                    if (parrafo) {
                        // Resaltar el texto específico del bookmark
                        const textoBookmark = bookmark.TEXTO_BOOKMARK;
                        const contenidoOriginal = parrafo.innerHTML;
        
                        const contenidoResaltado = contenidoOriginal.replace(
                            new RegExp(`(${textoBookmark})`, 'gi'),
                            '$1'
                        );
        
                        parrafo.innerHTML = contenidoResaltado;
        
                        // Crear icono para indicar el bookmark
                        this.crearIconoBookmark(parrafo);
                        if (this.bookmarkScroll) {
                            this.scrollToBookMark(parrafo);
                        }
                    }
                } catch (error) {
                    console.error('Error al aplicar bookmark:', error);
                }
            });
        },
        resaltarBookMark(bookmark){

            let savedBookmarkId = bookmark.MARCA_BOOKMARK;

            if (savedBookmarkId) {
                const element = document.getElementById(savedBookmarkId);
                
                if (element) {
                this.crearIconoBookmark(element);
                if(this.bookmarkScroll){
                    this.scrollToBookMark(element);
                }
                }
            }
        },

        crearIconoBookmark(element) {
            const svg = `
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#e2988f" stroke="#e2988f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bookmark" style="vertical-align: middle;">
                    <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                </svg>
            `;
            const bookmarkIcon = document.createElement("span");
            bookmarkIcon.className = "bookmark-icon";
            bookmarkIcon.style.marginLeft = "10px";
            bookmarkIcon.style.cursor = "pointer";
            bookmarkIcon.innerHTML = svg;
            element.appendChild(bookmarkIcon);
        },
        scrollToBookMark(element){
            // Se obtiene la altura del navbar para ajustar el scroll
            let fixedElementHeight = document.querySelector('.nav-main').offsetHeight + 20;

            // se calcula la posición del scroll 
            let newScrollPosition = element.getBoundingClientRect().top + window.scrollY - fixedElementHeight;

            window.scrollTo({ top: newScrollPosition, behavior: 'smooth' });
        },
        async guardadoBookMark(_marca_bookmark) {
            try {
                await this.GuardarBookMarks(_marca_bookmark);
            } catch (error) {
                console.error('Error :', error);
            }
        },
        
        async GuardarBookMarks(_marca_bookmark)
        {
            try {
                let id_usuario = await this.getUsuario();
                let id_articulo = this.articulo.id;
                id_usuario = id_usuario;
                id_articulo = id_articulo;
                let start_position = appArticulo.startMarkerId;
                let end_position = appArticulo.endMarkerId;
                let texto_bookmark = appArticulo.selectedText;
                let archivado = 0;
                let marca_bookmark = _marca_bookmark;

                // Obtener el texto del párrafo relacionado con el bookmark
                let parrafoCompleto = document.getElementById(_marca_bookmark)?.closest("p")?.textContent || '';


                const existingBookmark = this.bookmarkSaved.find(b => 
                    b.ID_USUARIO === id_usuario && b.ID_ARTICULO === id_articulo
                );
                if(existingBookmark){
                    const url = `${global_apiserver}/public/blogui/update_bookmark/?` +
                        `ID=${existingBookmark.ID}` +
                        `&ID_USUARIO=${id_usuario}` +
                        `&ID_ARTICULO=${id_articulo}` +
                        `&start_position=${encodeURIComponent(start_position)}` +
                        `&end_position=${encodeURIComponent(end_position)}` +
                        `&texto_bookmark=${encodeURIComponent(texto_bookmark)}` +
                        `&archivado=${archivado}` +
                        `&marca_bookmark=${_marca_bookmark}`;

                    let response = await axios.put(url);
                    if (response.data.response === 'success') {
                        
                        existingBookmark.START_POSITION = start_position;
                        existingBookmark.END_POSITION = end_position;
                        existingBookmark.TEXTO_BOOKMARK = texto_bookmark;
                        existingBookmark.ARCHIVADO = archivado;
                    } else {
                        console.error('Error al actualizar el Bookmark:', response.data.message);
                    }
                }else { 
                    let response = await axios.post(`${global_apiserver}/public/blogui/crear_bookmark`, {
                        id_usuario,
                        id_articulo,
                        start_position,
                        end_position,
                        texto_bookmark,
                        archivado,
                        "marca_bookmark": _marca_bookmark,
                        parrafo_completo: parrafoCompleto // Enviar el párrafo al backend
                    });
        
                    if (response.data.response === 'success') {
                        this.eliminarIconosExistentes();
                    } else {
                        console.error('Error al guardar el Bookmark:', response.data.message);
                    }
                }
                
            } catch (error) {
                console.error('Error en la solicitud:', error);
            }
        },

        eliminarIconosExistentes() {
            const existingIcon = document.querySelector(".bookmark-icon");
            if (existingIcon) 
            {
                existingIcon.parentElement.removeChild(existingIcon);
                
            }
        },
        async eliminarBookMark(bookmark) {
            try {
                let id_usuario = await this.getUsuario();
                let id_articulo = this.articulo.id; 
                let id_bookmark = bookmark; 
                let archivado = 1; 
                let url = `${global_apiserver}/public/blogui/update_bookmark/?ID=${id_bookmark}&ID_USUARIO=${id_usuario}&ID_ARTICULO=${id_articulo}&archivado=${archivado}`;
                
                
                let response = await axios.put(url,{ archivado: 1 });
                
                if (response.data.response === 'success') {
                    return true;
                } else {
                    console.error('Error al archivar el Bookmark:', response.data.message);
                    return false;
                }
            } catch (error) {
                console.error('Error en la solicitud para archivar el Bookmark:', error);
            }
        },        
        getTextNodeAtPosition(root, index) {
            let currentNode = null;
            let currentOffset = 0;
            function traverseNodes(node) {
                if (node.nodeType === Node.TEXT_NODE) {
                    const textLength = node.textContent.length;
                    if (index <= currentOffset + textLength) {
                        currentNode = node;
                        return true;
                    }
                    currentOffset += textLength;
                } else {
                    for (let i = 0; i < node.childNodes.length; i++) {
                        if (traverseNodes(node.childNodes[i])) {
                            return true;
                        }
                    }
                }
                return false;
            }
            traverseNodes(root);
            return {
                node: currentNode,
                offset: index - currentOffset
            };
        },  
        toggle() {
            this.menu_toggle = this.menu_toggle === 0 ? 1 : 0;
        },
        verificarCookies(){
            var elemento = document.getElementById("contenidoArticulo");
            var articleElemento = document.querySelector(".article");
                
            // Limpiar atributos de imágenes para todos los usuarios (con y sin sesión)
            const imagenes = elemento.getElementsByTagName("figure");
            for (let i = 0; i < imagenes.length; i++) {
                let image = imagenes[i].querySelector('img');
                if (image) {
                    image.removeAttribute('width');
                    image.removeAttribute('height');
                }
            }

            const imagenesEnP = elemento.querySelectorAll("p img");
            for (let i = 0; i < imagenesEnP.length; i++) {
                imagenesEnP[i].removeAttribute('width');
                imagenesEnP[i].removeAttribute('height');
            }
                
            if(!window.isUserAuthenticated()){
                elemento.style.textAlign = 'justify';
                articleElemento.style.fontFamily = "Roboto serif";
            }else{
                if( getCookie("justTexto") == "false"){
                    elemento.style.textAlign = "left";
                }else{
                    elemento.style.textAlign = "justify";
                }

                if(!getCookie("cambioFuente")||isNaN(getCookie("cambioFuente"))){
                    articleElemento.style.fontFamily = "Roboto serif";
                    setCookie("cambioFuente",0,15);
                }else{
                    articleElemento.style.fontFamily= fuentes[getCookie("cambioFuente")];
                }
                
                var size = getCookie("fontSize");
                if(size != ""){
                    let articulo = document.getElementById("contenidoArticulo");
                    let parrafos = articulo.querySelectorAll("p, strong, h1, h2, h3, h4, h5, li, ul, text ");    

                    if(size == 1){
                        parrafos.forEach( function(parrafo){
                            parrafo.style.fontSize = "";
                          })
                    }else if(size == 2){
                        parrafos.forEach( function(parrafo){
                            var act = window.getComputedStyle(parrafo).fontSize;
                            var nuevoTamm = parseFloat(act) * 1.5;
                            parrafo.style.fontSize = nuevoTamm + "px";
                          })
                    }else if(size == 3){
                        parrafos.forEach( function(parrafo){
                            var act = window.getComputedStyle(parrafo).fontSize;
                            var nuevoTamm = parseFloat(act) * 2;
                            parrafo.style.fontSize = nuevoTamm + "px";
                          })
                    }
                }
                
                // Agregar botones de funcionalidad solo para usuarios autenticados - Figure
                for (let i = 0; i < imagenes.length; i++) {
                    let image = imagenes[i].querySelector('img');
                    if (image && !imagenes[i].querySelector('.btn-ocultar')) {
                        if (getCookie("ocultarImagen") == "true") {
                            image.classList.add("none");
                            imagenes[i].innerHTML += `<button class='btn-ocultar' onclick='handleImagenes(event,this.parentNode)'>Mostrar imagen</button>`;
                        } else {
                            image.classList.remove("none");
                            imagenes[i].innerHTML += `<button class='btn-ocultar' onclick='handleImagenes(event,this.parentNode)'>Ocultar imagen</button>`;
                        }
                    }
                }

                // Agregar botones de funcionalidad para imágenes en <p>
                for (let i = 0; i < imagenesEnP.length; i++) {
                    let image = imagenesEnP[i];
                    let parentP = image.parentElement;
                    if (parentP && parentP.tagName === 'P') {
                        parentP.classList.add('has-image');
                        if (!parentP.querySelector('.btn-ocultar')) {
                            if (getCookie("ocultarImagen") == "true") {
                                image.classList.add("none");
                                parentP.innerHTML += `<button class='btn-ocultar' onclick='handleImagenes(event,this.parentNode)'>Mostrar imagen</button>`;
                            } else {
                                image.classList.remove("none");
                                parentP.innerHTML += `<button class='btn-ocultar' onclick='handleImagenes(event,this.parentNode)'>Ocultar imagen</button>`;
                            }
                        }
                    }
                }
            }
        },        
        alertaPopup(alerta){
            this.selectedAuthor = alerta[0];
            this.openPopup(alerta[0]);
        },
        asignar_ids_html(htmlString) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(htmlString, "text/html");
        
            const etiquetas = doc.querySelectorAll("p, h1, h2, h3, h4, h5, h6, ol, ul, figure");
            let contador = 1;
        
            etiquetas.forEach((etiqueta) => {
                if (!etiqueta.id) {
                    etiqueta.id = `marca_${contador}`;
                    contador++;
                }
            });
            return doc.body.innerHTML;
        },
        validarYProcesar(status) {
            let original = this.articulo.titulo;
            let encoded = new TextEncoder().encode(original);
            let decoded = new TextDecoder().decode(encoded);

            if (original !== decoded) {
    
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: '<p>El título contiene caracteres que podrían no guardarse correctamente.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
                return false;
            }

            if (this.articulo.titulo.trim().length < 2 && status !== 0) {
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: '<p>El título debe tener al menos 2 caracteres.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
                return false;
            }

            if (this.articulo.descripcion.trim().length < 3 && status !== 0) {
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: '<p>La descripción debe tener al menos 3 caracteres.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
                return false;
            }

            // Validar cuerpo del artículo
            const contenido = window.editor.getData();
            const longitud = window.editor.sourceElement.textContent.length;

            if ((!contenido || contenido.trim() === "" || longitud < 140) && status !== 0) {
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: `<p>${!contenido ? "El cuerpo del blogui no puede estar vacío." : "El cuerpo debe contener al menos 140 caracteres"}</p>`,
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
                return false;
            }

            // Si las validaciones son exitosas, proceder según el estado
            if (status === 0) {
                this.guardarBlogSync(0, false); // false = guardado manual
                
                window.location.href = 'mis-articulos?borradores=true'; 
            } else if (status === 1) {
                this.openExtraDataModal(1); 
            } else if (status === -1) {
                this.showModal = true; 
            }

            return true;
        },
        
        // Método para guardar blog programado
        guardarBlog(status) {
            if (!window.isUserAuthenticated()) return;

            // Para artículos programados
            if (status === -1) {
                // Validar que se haya seleccionado una hora
                if (!this.strHora) {
                    Swal.fire({
                        title: '<strong>Error:</strong>',
                        html: '<p>Debes seleccionar una hora para programar el blogui.</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        timerProgressBar: false,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        },
                        willClose: () => {
                            const toast = document.querySelector('.swal2-custom-popup');
                            if (toast) {
                                toast.style.opacity = '0';
                                toast.style.transition = 'opacity 0.3s ease';
                            }
            
                        },
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#F1928D',
                        color: '#ffffff',
                        allowOutsideClick: false,
                    });
                    return false;
                }

                // Si no hay fecha, usar la fecha actual
                if (!this.strFecha) {
                    const fechaActual = new Date();
                    const anio = fechaActual.getFullYear();
                    const mes = String(fechaActual.getMonth() + 1).padStart(2, '0');
                    const dia = String(fechaActual.getDate()).padStart(2, '0');
                    this.strFecha = `${anio}-${mes}-${dia}`;
                }

                // Guardar fecha/hora para uso posterior
                this.fecha_publicacion = `${this.strFecha}T${this.strHora}`;
                this.articulo.fecha_publicacion = new Date(this.fecha_publicacion);


                // Cerrar el modal de fecha/hora
                this.disposeModal();

                this.openExtraDataModal(-1);
                return true;
            }

            // Continuar con el proceso normal para otros estados
            this.procesarGuardado(status);
        },

        // Método para procesar el guardado final
        async procesarGuardado(status) {
            try {

                //fecha edicion cambio
                if (this.articulo.status === 1 || this.articulo.status === -1) {
                    this.articulo.fecha_edicion = new Date().toISOString();
                }   
                if(!window.isUserAuthenticated()) return;
                
                this.articulo.status = status;
                this.articulo.author = window.BLOGUI_USER_ID;
                this.articulo.contenido = window.editor.getData();
                this.articulo.contenido = this.asignar_ids_html(this.articulo.contenido);
                this.articulo.time = this.calcularTiempo();

                // Los tags ya están establecidos en callBackExtraData, no necesitamos procesarlos aquí

                if (status === -1) {
                    this.articulo.fecha_publicacion = new Date(this.fecha_publicacion);
                } else {
                    this.articulo.fecha_publicacion = null;
                }

                let response = await axios.put(`${global_apiserver}/public/blogui/articulo/?id=${this.articulo.id}`, this.articulo);

                if (response.data.response === "success") {
                    this.articulo.fecha_publicacion = '';
                    this.strFecha = '';
                    this.strHora = '';

                    // Solo actualizar vinculación con challenge si se publica o programa (NO en borradores)
                    if((status === 1 || status === -1) && this.articulo.challenge_selected && this.articulo.challenge_selected !== "")
                    {
                        await this.actualizarVinculacionChallenge(this.articulo.id, this.articulo.challenge_selected);
                    }

                    if (status === 0) {
                        window.location.href = 'mis-articulos?borradores=true';
                    } else if (status === 1) {
                        window.location.href = 'mis-articulos';
                    } else if (status === -1) {
                        window.location.href = 'mis-articulos?borradores=false';
                    }
                } else {
                    Swal.fire({
                        title: '<strong>Error:</strong>',
                        html: '<p>No se pudo guardar el artículo. Por favor, inténtalo de nuevo más tarde.</p>',
                        icon: 'error',
                        showConfirmButton: true,
                        confirmButtonText: 'Aceptar',
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#F1928D',
                        color: '#ffffff',
                        allowOutsideClick: false,
                    });
                }
            } catch (error) {
                console.error("Error al guardar el artículo:", error);
                Swal.fire({
                    title: '<strong>Error de conexión:</strong>',
                    html: '<p>Hubo un problema al intentar guardar el artículo. Por favor, verifica tu conexión.</p>',
                    icon: 'error',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar',
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
            }
        },
        async guardarBlogSync(status, isAutoguardado = false) {
            // Si es autoguardado y el artículo ya está publicado o programado, no permitir cambios
            if(isAutoguardado && (this.articulo.status === 1 || this.articulo.status === -1)) return
            
            // Obtener valores actuales para validación
            const tituloActual = document.getElementById('titulo-blogui-textArea')?.value || this.articulo.titulo || '';
            const descripcionActual = document.getElementById('descripcion-blogui-textArea')?.value || this.articulo.descripcion || '';
            const contenidoActual = window?.editor?.getData() || '';
            
            const tituloLimpio = tituloActual.trim();
            const descripcionLimpia = descripcionActual.trim();
            const contenidoLimpio = contenidoActual.replace(/<[^>]*>/g, '').trim();
            
            // Validar contenido vacío en autoguardado
            if(isAutoguardado)
            {
                if(tituloLimpio === '' && descripcionLimpia === '' && contenidoLimpio === '')
                {
                    return;
                }
            }
            
            // Si no es autoguardado realizar validaciones
            if (!isAutoguardado) {
                if (tituloLimpio.length < 2 || 
                    descripcionLimpia.length < 3 || 
                    contenidoLimpio === "") {
    
                    return;
                }
            }
            
            // Para autoguardado, actualizar contenido, tiempo, título y descripción
            const contenidoProcesado = this.asignar_ids_html(contenidoActual);
            const tiempoCalculado = this.calcularTiempo();
            
            // Crear objeto con los campos que queremos actualizar en autoguardado
            const datosAutoguardado = {
                author: this.articulo.author,
                titulo: tituloActual,
                descripcion: descripcionActual,
                contenido: contenidoProcesado,
                tags: this.articulo.tags.join(', ') || "",
                categoria: this.articulo.id_categoria || 1,
                is_suitable: this.articulo.is_suitable || false,
                is_IA: this.articulo.is_IA || false,
                time: tiempoCalculado
            };
            
            // Solo enviar status si no es autoguardado
            // En autoguardado no enviamos status para evitar que se actualicen notificaciones
            if (!isAutoguardado) {
                datosAutoguardado.status = status;
            }
            
            try {

                let response = await axios.put(`${global_apiserver}/public/blogui/articulo/?id=${this.articulo.id}`, datosAutoguardado);
                if (response.data.response === "success") {
    
                } else{
                    // console.log(response.data.response);
                }    
            } catch (error) {
                console.log("Error al actualizar el artículo:", error);
            }
        },
        async toEdit(id,contenido){
            if (!window.isUserAuthenticated()) return

            if(id != window.BLOGUI_USER_ID){
                this.updateUrlQueryParameter('edit','false');
                this.edit=false;
                window.location.search=queries.toString();
                return;
            }
            const viewFragment = window.editor.data.processor.toView(contenido);
            const modelFragment = window.editor.data.toModel(viewFragment);
            editor.model.insertContent(modelFragment);
        },
        updateUrlQueryParameter(query,value){
            let strQueries= window.location.search;
            let queries =new URLSearchParams(strQueries);
            if(queries.has(query)){
                queries.set(query,value);
                window.location.search=queries.toString();
            }
            
        },
        getQueryParams(name){
            let search = window.location.search;
            let queries =new URLSearchParams(search);
            if(!queries.has(name)){
            return;
            }
            return queries.get(name);
        },
        openModal(){
            this.showModal=true;
            // Agregar clase para mostrar el modal con transición
            this.$nextTick(() => {
                const modal = document.querySelector('.view-programar');
                if (modal) {
                    modal.classList.add('modal-ready');
                }
            });
        },
        disposeModal(){
            this.showModal=false;
        },
        async validarAutorizacionEdicion(urlToken = null) {
            if (!window.isUserAuthenticated()) {
                this.denegarAccesoEdicion();
                return;
            }

            try {
                let url = `${global_apiserver}/public/blogui/articulo/?id=${this.articulo.id}&usuario_actual=${window.BLOGUI_USER_ID || 0}`;
                if (urlToken) {
                    url += `&token=${urlToken}`;
                }
                let responseArticulo = await axios.get(url);
                
                if (responseArticulo.data.response === 'error') {
                    this.denegarAccesoEdicion(responseArticulo.data.message);
                    return;
                }
                
                let articulo = responseArticulo.data.data;

                if (window.BLOGUI_USER_ID !== articulo.AUTHOR) {
                    this.denegarAccesoEdicion();
                    return;
                }
                this.isAuthor = true;
                
            } catch (error) {
                this.denegarAccesoEdicion();
            }
        },

        denegarAccesoEdicion(mensajeCustom = null) {
            const mensaje = mensajeCustom || 'No tienes permisos para editar este artículo.';
            Swal.fire({
                title: '<strong>Acceso Denegado</strong>',
                html: `<p>${mensaje}</p>`,
                icon: 'error',
                showConfirmButton: true,
                confirmButtonText: 'Aceptar',
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-text',
                },
                background: '#F1928D',
                color: '#ffffff',
                allowOutsideClick: false,
            }).then(() => {
                // Redirigir al inicio
                window.location.href = 'inicio';
            });
        },

        async verificarBloqueoMutuo() {
            // La verificación de bloqueo ahora se hace directamente en el endpoint del artículo
            // Solo verificamos si la respuesta indica bloqueo
            
            if (this.articulo && this.articulo.BLOQUEADO === true) {
                // Pequeño delay para asegurar que el DOM esté listo
                setTimeout(() => {
                    this.mostrarUsuarioBloqueado();
                }, 100);
                return true;
            }
            
            return false;
        },

        mostrarUsuarioBloqueado() {
            // Buscar la sección específica del artículo
            let articleSection = document.querySelector('section.article');
            
            if (!articleSection) {
                console.error('No se encontró la sección del artículo para mostrar mensaje de bloqueo');
                return;
            }
            
            // Obtener información del usuario bloqueado
            let usuarioBloqueado = 'Usuario Bloqueado';
            let fotoPerfil = './assets/images/perfil.svg'; // Siempre usar imagen por defecto
            let biografia = 'Has sido bloqueado por el autor de este artículo o has bloqueado a este usuario.';
            
            // Reemplazar completamente el contenido de la sección del artículo
            articleSection.innerHTML = `
                <div class="article__header">
                    <h5 id="tituloArticulo" style="margin-bottom: 0px; font-family: Tinos;">${this.articulo.TITULO}</h5>
                    <p id="descripcionArticulo" style="margin-top: 5px; font-family: Tinos;">Artículo bloqueado</p>
                </div>
                <div class="user-info">
                    <div class="user-info__left">
                        <p style="cursor: pointer;"><img src="${fotoPerfil}" alt="Foto de perfil de usuario" class="image-input image-input-outline"></p>
                    </div>
                    <div class="user-info__right">
                        <h6 class="user_name" style="font-family: Tinos; margin-top: 0px;">
                            <a style="font-size: 17px; text-decoration: none; color: inherit; cursor: pointer;">
                                ${usuarioBloqueado}
                            </a>
                        </h6>
                        <p class="user_biografia" style="font-family: Tinos;">${biografia}</p>
                    </div>
                    <div class="user-info__right2">
                        <div class="dropdown">
                            <button class="info-item">Usuario Bloqueado</button>
                        </div>
                    </div>
                </div>
                <div class="article__separator article_color">
                    <div class="article__separator-icons">
                        <div class="separator-icon separator-icon-color">
                            <div class="footer-article">
                                <div class="social-icons">
                                    <span style="font-size: 15px; color: rgb(185, 185, 185) !important; font-weight: bold !important;">
                                        <i class="fas fa-user-slash" style="margin-right: 5px;"></i>
                                        Usuario Bloqueado
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="width: 100%; height: 1px; background: white; margin: 0px;"></div>
                <div class="text-center py-5" style="background: #2c2c2c; margin: 20px 0; border-radius: 10px; padding: 40px; text-align: center !important;">
                    <div class="mb-4" style="text-align: center !important;">
                        <i class="fas fa-user-slash text-muted" style="font-size: 4rem; color: #888;"></i>
                    </div>
                    <h3 class="text-muted mb-3" style="color: #888; text-align: center !important;">Usuario Bloqueado</h3>
                    <p class="text-muted mb-4" style="color: #666; text-align: center !important; margin-bottom: 20px;">No puedes ver el contenido de este artículo debido a un bloqueo mutuo.</p>
                    <a href="inicio" class="btn btn-primary" style="color: white !important; background: #F1928D; border: none; padding: 10px 20px; border-radius: 5px; text-decoration: none;">Volver al Inicio</a>
                </div>
            `;
        },

        async validarAutorizacionArticulo(urlToken = null) {
            if (!window.isUserAuthenticated()) {
                this.denegarAccesoArticulo();
                return;
            }

            try {
                let url = `${global_apiserver}/public/blogui/articulo/?id=${this.articulo.id}&usuario_actual=${window.BLOGUI_USER_ID || 0}`;
                if (urlToken) {
                    url += `&token=${urlToken}`;
                }
                let responseArticulo = await axios.get(url);
                
                if (responseArticulo.data.response === 'error') {
                    if (responseArticulo.data.codigo === 'SIN_INVITACION') {
                        this.mostrarPantallaPrivada(responseArticulo.data);
                        return;
                    }
                    this.denegarAccesoArticulo(responseArticulo.data.message);
                    return;
                }
                
                let articulo = responseArticulo.data.data;

                if (window.BLOGUI_USER_ID !== articulo.AUTHOR) {
                    this.denegarAccesoArticulo();
                    return;
                }
                this.isAuthor = true;
                
            } catch (error) {
                this.denegarAccesoArticulo();
            }
        },

        mostrarPantallaPrivada(errorData) {
            Swal.fire({
                title: '<strong>🔒 Artículo Privado</strong>',
                html: `
                    <div style="text-align: center; padding: 10px;">
                        <p style="font-size: 16px; margin-bottom: 20px; text-align: center;">
                            ${errorData.message}
                        </p>
                        <p style="font-size: 14px; color: #ccc; margin-bottom: 25px; opacity: 0.9; text-align: center;">
                            Puedes solicitar acceso al autor de este artículo. 
                            Recibirá una notificación y podrá decidir si compartirlo contigo.
                        </p>
                    </div>
                `,
                icon: 'info',
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: 'Solicitar Acceso',
                denyButtonText: 'Volver al Inicio',
                cancelButtonText: 'Cancelar',
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-text',
                    confirmButton: 'swal2-confirm-private-btn',
                    denyButton: 'swal2-deny-private-btn',
                    cancelButton: 'swal2-cancel-private-btn'
                },
                background: '#1e1e1e',
                allowOutsideClick: false,
                buttonsStyling: false
            }).then(async (result) => {
                if (result.isConfirmed) {
                    await this.solicitarAccesoArticulo();
                } else {
                    window.location.href = 'inicio';
                }
            });
        },

        async solicitarAccesoArticulo() {
            try {
                const response = await axios.post(`${global_apiserver}/public/blogui/articulo/solicitar-acceso`, {
                    id_articulo: this.articulo.id,
                    id_usuario_solicitante: window.BLOGUI_USER_ID
                });

                if (response.data.response === 'success') {
                    Swal.fire({
                        title: '<strong>✅ Solicitud Enviada</strong>',
                        html: '<p>Tu solicitud de acceso ha sido enviada al autor. Te notificaremos cuando responda.</p>',
                        icon: 'success',
                        confirmButtonText: 'Entendido',
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#1e1e1e',
                        color: '#ffffff',
                    }).then(() => {
                        window.location.href = 'inicio';
                    });
                } else if (response.data.response === 'info') {
                    Swal.fire({
                        title: '<strong>ℹ️ Aviso</strong>',
                        html: `<p>${response.data.message}</p>`,
                        icon: 'info',
                        confirmButtonText: 'Aceptar',
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#1e1e1e',
                        color: '#ffffff',
                    }).then(() => {
                        window.location.href = 'inicio';
                    });
                } else {
                    Swal.fire({
                        title: '<strong>⚠️ Aviso</strong>',
                        html: `<p>${response.data.message}</p>`,
                        icon: 'warning',
                        confirmButtonText: 'Aceptar',
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#1e1e1e',
                        color: '#ffffff',
                    }).then(() => {
                        window.location.href = 'inicio';
                    });
                }
            } catch (error) {
                Swal.fire({
                    title: '<strong>❌ Error</strong>',
                    html: '<p>No se pudo enviar la solicitud. Por favor, intenta más tarde.</p>',
                    icon: 'error',
                    confirmButtonText: 'Aceptar',
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#1e1e1e',
                    color: '#ffffff',
                }).then(() => {
                    window.location.href = 'inicio';
                });
            }
        },

        denegarAccesoArticulo(mensajeCustom = null) {
            const mensaje = mensajeCustom || 'No tienes permisos para acceder a este artículo.';
            Swal.fire({
                title: '<strong>Acceso Denegado</strong>',
                html: `<p>${mensaje}</p>`,
                icon: 'error',
                showConfirmButton: true,
                confirmButtonText: 'Aceptar',
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-text',
                },
                background: '#F1928D',
                color: '#ffffff',
                allowOutsideClick: false,
            }).then(() => {
                // Redirigir al inicio
                window.location.href = 'inicio';
            });
        },

        async getUsuario(){
            if (!window.isUserAuthenticated()) return null;
            return window.BLOGUI_USER_ID;
        },
        getArticulosVistos(){
            let articulosVistos = localStorage.getItem('blogui_articulos_vistos');
            if(!articulosVistos)
            {
                return [];
            }
            try
            {
                return JSON.parse(articulosVistos);
            }
            catch(e)
            {
                return [];
            }
        },
        marcarArticuloComoVisto(id_articulo, id_usuario){
            let articulosVistos = this.getArticulosVistos();
            let clave = `user_${id_usuario}_${id_articulo}`;
            
            if(!articulosVistos.includes(clave))
            {
                articulosVistos.push(clave);
                localStorage.setItem('blogui_articulos_vistos', JSON.stringify(articulosVistos));
            }
        },
        yaVioArticulo(id_articulo, id_usuario){
            let articulosVistos = this.getArticulosVistos();
            let claveUsuario = `user_${id_usuario}_${id_articulo}`;
            return articulosVistos.includes(claveUsuario);
        },
        // funcionalidad para guardar vista
        async guardarVista(){
            let id_usuario=await this.getUsuario();
            
            if(!id_usuario)
            {
                return;
            }
            
            let id_articulo=this.articulo.id;
            
            if(this.yaVioArticulo(id_articulo, id_usuario))
            {
                return;
            }
            
            let response = await axios.post(`${global_apiserver}/public/blogui/articulo/vista`,{
                id_usuario,
                id_articulo
            });
            
            if(response.data.response === "success" && response.data.data.count !== undefined)
            {
                this.articulo.vistas = response.data.data.count;
                this.marcarArticuloComoVisto(id_articulo, id_usuario);
            }
        },
        calcularTiempo(){
            let d =window.editor.getData();
            time =(d.split(/<[^>]*>|\s/g));
            return (time.length-2)/180;
        },
        verificarLikesBatch: async function (articulosIds) {
            try {
                if(!window.isUserAuthenticated()) return [];
                
                const response = await axios.post(`${global_apiserver}/public/blogui/likes/batch`, {
                    usuario_id: window.BLOGUI_USER_ID,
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
                if(!window.isUserAuthenticated()) return [];
                
                const response = await axios.post(`${global_apiserver}/public/blogui/guardados/batch`, {
                    usuario_id: window.BLOGUI_USER_ID,
                    articulos_ids: articulosIds
                });
                return response.data.data || [];
            } catch (error) {
                console.log('Error verificando guardados en lote:', error);
                return [];
            }
        },
        async obtenerArticulosRelacionados() {
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/relacionados?id_art=${this.articulo.id}&tags=${this.tags.toString()}&c=${this.articulo.id_categoria}`);

                const result = response && response.data ? response.data : null;
                let articulosData = [];

                if (result) {
                    if (Array.isArray(result.data)) {
                        articulosData = result.data;
                    } else if (result.result && Array.isArray(result.result.data)) {
                        articulosData = result.result.data;
                    } else if (Array.isArray(result)) {
                        articulosData = result;
                    }
                }

                if (!articulosData || articulosData.length === 0) {
                    console.log('No se encontraron artículos relacionados');
                    return;
                }

                const articulosIds = articulosData.map(articulo => articulo.ID);

                const [likesData, guardadosData] = await Promise.all([
                    this.verificarLikesBatch(articulosIds),
                    this.verificarGuardadosBatch(articulosIds)
                ]);

                const likesMap = {};
                const guardadosMap = {};

                likesData.forEach(item => {
                    likesMap[item.articulo_id] = item.isLike;
                });

                guardadosData.forEach(item => {
                    guardadosMap[item.articulo_id] = item.isSave;
                });

                articulosData.forEach(articulo => {
                    let date = new Date(articulo.FECHA_PUBLICACION);
                    let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                    month = month.charAt(0).toUpperCase() + month.slice(1);

                    let isLike = likesMap[articulo.ID] || false;
                    let isSave = guardadosMap[articulo.ID] || false;

                    let resumen = articulo.DESCRIPCION;
                    if (resumen && resumen.length >= 80) {
                        resumen = articulo.DESCRIPCION.substring(0, 80) + "...";
                    }

                    let imagenPerfil = articulo.FOTO_PERFIL ?
                        (global_reposerver + '/public/' + articulo.FOTO_PERFIL) :
                        './assets/images/perfil.svg';

                    

                    const seguidores = articulo.SEGUIDORES ?
                        this.formatearSeguidores(articulo.SEGUIDORES) : '0';

                    this.articulos.push({
                        id: articulo.ID,
                        titulo: articulo.TITULO,
                        contenido: this.limpiarContenidoCompleto ?
                            this.limpiarContenidoCompleto(articulo.DESCRIPCION || "") : resumen,
                        contenidoCompleto: this.limpiarContenidoCompleto ?
                            this.limpiarContenidoCompleto(articulo.CONTENIDO || articulo.DESCRIPCION || "") :
                            articulo.CONTENIDO || articulo.DESCRIPCION || "",
                        author: {
                            "id": articulo.AUTHOR,
                            "nombre": articulo.NOMBRE_USUARIO || articulo.USUARIO,
                            "username": articulo.USUARIO,
                            "nombreCompleto": articulo.NOMBRE_USUARIO || articulo.USUARIO,
                            "biografia": articulo.BIOGRAFIA || "",
                            "seguidores": seguidores,
                            "imagen": imagenPerfil,
                            "insignia": '0'
                        },
                        categoria: {
                            id: articulo.ID_CATEGORIA,
                            nombre_categoria: articulo.NOMBRE_CATEGORIA || "Sin categoría"
                        },
                        fecha_publicacion: `${date.getDate()} de ${month} ${date.getFullYear()}`,
                        likes: this.calcMiles ? this.calcMiles(articulo.LIKES) : articulo.LIKES,
                        comentarios: this.calcMiles ? this.calcMiles(articulo.COMENTARIOS) : articulo.COMENTARIOS,
                        vistas: this.calcMiles ? this.calcMiles(articulo.VISTAS) : articulo.VISTAS,
                        img: 'article-img2.png',
                        isLike: isLike,
                        isSave: isSave,
                        time: Math.round(articulo.TIEMPO_LECTURA),
                        color: this.articulos.length % 2 === 0 ? 'red-card' : 'white-card',
                        id_color: articulo.ID_COLOR || null,
                        color_hex: articulo.VALOR_HEX || "#000000"
                    });
                });



            } catch (error) {
                console.error('Error obteniendo artículos relacionados:', error);
            }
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
        openPopup:async function(idUser){
            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${idUser}`);
            this.articulosPopup = [];
            
            for(let i = 0; i < Math.min(response.data.data.length,3); i++){
                let articulo = response.data.data[i];

                let date = new Date(articulo.FECHA_PUBLICACION);
                let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                let imagenPerfil = articulo.FOTO_PERFIL ? (global_reposerver + '/public/' + articulo.FOTO_PERFIL) : './assets/images/perfil_cuadrado.svg';
                this.articulosPopup.push({
                    id: articulo.ID,
                    ia: articulo.ASISTIDO_IA,
                    titulo: articulo.TITULO,
                    contenido: articulo.DESCRIPCION,
                    status: parseInt(articulo.STATUS),
                    author: { "nombre": articulo.USUARIO, "imagen": imagenPerfil },
                    fecha_publicacion: `Publicado el ${date.getDate()} de ${month}  ${date.getFullYear()}`,
                    likes: this.calcMiles(articulo.LIKES),
                    categoria: articulo.NOMBRE,
                    comentarios: this.calcMiles(articulo.COMENTARIOS),
                    vistas: this.calcMiles(articulo.VISTAS),
                    img: 'article-img2.png',
                    id_color: articulo.ID_COLOR || null,
                    color_hex: articulo.VALOR_HEX || "#000000" 
                });
            }
            this.showPopup=false;
            // se simula delay 
            this.selectedAuthor=idUser;
            await this.getUser();            
        },
        async closePopup(){
            this.showPopup=false;
            this.usuario={
            };
        },
        async getUser(){
            if (!window.isUserAuthenticated()) return

            let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${this.selectedAuthor}`);
            let responseSeguido = await axios.get(`${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${this.selectedAuthor}&id_usuario=${window.BLOGUI_USER_ID}`);                
            
            // se asigna el valor a usuario.seguido si el usuario es seguido antes de renderizar el componente
            responseUser.data.data.seguido = responseSeguido.data.seguido;
            this.usuario = responseUser.data.data;
            // si el autor tiene la sesión actual, lo redirige a la vista "mis-articulos"
            if(this.selectedAuthor == window.BLOGUI_USER_ID){
                window.location.href="./mis-articulos"
            }else{
                    this.usuario.seguido = responseSeguido.data.seguido;
                    await this.getTotalSeguidoresPopup();
                    await this.getArticulosPopup();
                    this.showPopup = true;
            }
            this.$nextTick();
            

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
                console.log('Error al obtener articulos del usuario: ', error );
            }
        }, 
        /*async followUser(idUser){
            
            let usuario =JSON.parse(localStorage.getItem('usuario'));
            let userFollow=await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuario.EMAIL}`);
            let follow ={
                id_usuario:userFollow.data.data.ID,
                id_follow:idUser

            };
            if(follow.id_usuario===follow.id_follow){
                return;
            }
            await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`,follow);
            await this.getUser();

        },    
        async unfollowUser(idUser){
            
            let usuario =JSON.parse(localStorage.getItem('usuario'));
            let userFollow=await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuario.EMAIL}`);
            let follow ={
                id_usuario:userFollow.data.data.ID,
                id_follow:idUser
            };
            if(follow.id_usuario===follow.id_follow){
                return;
            }
            await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`,follow);
            await this.getUser();

        }, */
        async getUsuario(){
            if (!window.isUserAuthenticated()) return null;
            return window.BLOGUI_USER_ID;
        },

        // se agrega funcionalidad para recibir actualizaciones de likes desde otras vistas
        updateLikeStatus(data) {
            // Si este artículo es el mismo que se actualizó en otra vista
            if (data.id_articulo === this.articulo.id) {
                this.articulo.isLike = data.isLiked;
                this.articulo.likes = data.likes;
                
            }
        },

        // funcionalidad para dar quitar likes
        async darLike(index,id_articulo){
            let id_usuario=await this.getUsuario()
            let response = await axios.post(`${global_apiserver}/public/blogui/articulo/like`,{id_usuario,id_articulo});
            this.$nextTick(()=>{
                this.articulos[index].isLike=response.data.data.like;
                this.articulos[index].likes= response.data.data.count;
            });
        },
        async verificarLike(id_articulo){
            let id_usuario=await this.getUsuario()
            let response =await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${id_usuario}`);
            return response.data.like;
        },
        async quitarLike(index,id_articulo){
            let id_usuario=await this.getUsuario()
            let response=await axios.put(`${global_apiserver}/public/blogui/articulo/quitarlike`,{id_usuario,id_articulo});
            this.$nextTick(()=>{
                this.articulos[index].isLike=response.data.data.like;
                this.articulos[index].likes= response.data.data.count;
            });

        },
        async obtenerUsuariosLikes() {
            if (this.loadingLikesUsers) return;
            
            this.loadingLikesUsers = true;
            
            try {
                const idUsuarioActual = window.BLOGUI_USER_ID;
                
                const response = await axios.get(
                    `${global_apiserver}/public/blogui/articulo/likes-users/?id_articulo=${this.articulo.id}&id_usuario=${idUsuarioActual}`
                );

                
                if (response.data.response === 'success') {
                    const usuarios = response.data.data || [];
                    this.likesUsers = usuarios.map(usuario => ({
                        ID: usuario.ID,
                        NOMBRE: usuario.BLOQUEADO ? 'Usuario bloqueado' : usuario.NOMBRE,
                        USUARIO: usuario.BLOQUEADO ? 'usuario_bloqueado' : usuario.USUARIO,
                        FOTO_PERFIL: usuario.BLOQUEADO ? null : usuario.FOTO_PERFIL,
                        BLOQUEADO: usuario.BLOQUEADO || false,
                        esSeguido: usuario.esSeguido || false
                    }));
                    
                    // CORREGIR: Verificar el estado de seguimiento para cada usuario
                    if (idUsuarioActual && this.likesUsers.length > 0) {
                        for (let usuario of this.likesUsers) {
                            if (usuario.ID !== idUsuarioActual) {
                                try {
                                    // Usar el endpoint correcto para verificar si se sigue al usuario
                                    const responseSeguido = await axios.get(
                                        `${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${usuario.ID}&id_usuario=${idUsuarioActual}`
                                    );
                                    
                                    // Asignar el estado de seguimiento correctamente
                                    usuario.esSeguido = responseSeguido.data.seguido === true;
                                    
            
                                    
                                } catch (error) {
                                    console.error('Error verificando seguimiento para usuario', usuario.ID, ':', error);
                                    usuario.esSeguido = false;
                                }
                            } else {
                                usuario.esSeguido = false; // No se puede seguir a sí mismo
                            }
                        }
                    }
                    
                    // Actualizar la lista de previsualización
                    this.likesPreviewUsers = this.likesUsers.slice(0, 5);
                    
                } else {
                    console.error('Error al obtener usuarios:', response.data.message);
                    this.likesUsers = [];
                    this.likesPreviewUsers = [];
                }
                
            } catch (error) {
                console.error('Error en petición de usuarios likes:', error);
                this.likesUsers = [];
                this.likesPreviewUsers = [];
            } finally {
                this.loadingLikesUsers = false;
            }
        },
        async mostrarPreviewLikes() {
            // Solo mostrar si hay likes
            if (this.articulo.likes === 0) return;
            
            // Si no tenemos los datos de usuarios, obtenerlos
            if (this.likesUsers.length === 0) {
                await this.obtenerUsuariosLikes();
            }
            
            // Mostrar la previsualización
            this.showLikesPreview = true;

        },
        async mostrarPreviewLikes2() {
            await this.mostrarPreviewLikes();
            this.showLikesPreview = false;
            this.showLikesPreview2 = true;
        },
        ocultarPreviewLikes() {
            this.showLikesPreview = false;
            this.showLikesPreview2 = false;

        },
        async abrirModalLikes() {
            // Solo abrir si hay likes
            if (this.articulo.likes === 0) return;
            
            // Si no tenemos los datos de usuarios, obtenerlos
            if (this.likesUsers.length === 0) {
                await this.obtenerUsuariosLikes();
            }
            
            // Abrir el modal
            this.showLikesModal = true;

        },
        cerrarModalLikes() {
            this.showLikesModal = false;

        },
        mostrarPreviewLikes2() {
            if (this.likesUsers.length > 0) {
                this.showLikesPreview2 = true;
            }
        },
        ocultarPreviewLikes2() {
            this.showLikesPreview2 = false;
        },
        async seguirUsuario(idUsuario, usuario) {
            try {
                if(!window.isUserAuthenticated()) return;
                
                let follow = {
                    id_usuario: window.BLOGUI_USER_ID,
                    id_follow: idUsuario
                };

                if (follow.id_usuario === follow.id_follow) {
                    return;
                }

                await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`, follow);
                // Actualizar el estado local del usuario en ambas listas
                const actualizarEstado = (lista) => {
                    const usuarioEnLista = lista.find(u => u.ID === idUsuario);
                    if (usuarioEnLista) {
                        usuarioEnLista.esSeguido = true;
                    }
                };

                actualizarEstado(this.likesUsers);
                actualizarEstado(this.likesPreviewUsers)
                
                // Mostrar mensaje de éxito
                Swal.fire({
                    title: '<strong>¡Perfecto!</strong>',
                    html: `<p>Ahora sigues a ${usuario.NOMBRE}</p>`,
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
                
            } catch (error) {
                console.error('Error al seguir usuario:', error);
                Swal.fire('Error', 'No se pudo seguir al usuario', 'error');
            }
        },
        async dejarDeSeguirUsuario(idUsuario, usuario) {
            try {
                if(!window.isUserAuthenticated()) return;
                
                let follow = {
                    id_usuario: window.BLOGUI_USER_ID,
                    id_follow: idUsuario
                };

                if (follow.id_usuario === follow.id_follow){
                    return;
                }

                await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`, follow);

                // Actualizar el estado local del usuario en ambas listas
                const actualizarEstado = (lista) => {
                    const usuarioEnLista = lista.find(u => u.ID === idUsuario);
                    if (usuarioEnLista) {
                        usuarioEnLista.esSeguido = false;
                    }
                };
                
                actualizarEstado(this.likesUsers);
                actualizarEstado(this.likesPreviewUsers);
                
                // Mostrar mensaje de éxito
                Swal.fire({
                    title: '<strong>Listo</strong>',
                    html: `<p>Ya no sigues a ${usuario.NOMBRE}</p>`,
                    icon: 'info',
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
            } catch (error) {
                console.error('Error al dejar de seguir usuario:', error);
                Swal.fire('Error', 'No se pudo dejar de seguir al usuario', 'error');
            }
        },

        // Nueva función para enviar notificación de seguimiento
        async enviarNotificacionSeguidor(idUsuario, datosUsuarioSeguido) {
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

                if (!datosUsuarioSeguido || !datosUsuarioSeguido.email) {
                    console.warn('No se pudieron obtener datos del usuario seguido');
                    return;
                }

                // Verificar que no se esté siguiendo a sí mismo
                if (usuarioActual.ID == idUsuario) {
                    console.log('Usuario siguiéndose a sí mismo');
                    return;
                }

                // Obtener URL base del sitio y construir link completo
                const sitioUrl = await this.obtenerUrlBaseSitio();
                const linkCompletoSeguidor = `${sitioUrl}/perfil?id=${usuarioActual.ID}`;
                const linkFotoPerfil = usuarioActual.FOTO_PERFIL ? `${global_reposerver}/public/${usuarioActual.FOTO_PERFIL}` : `${sitioUrl}/assets/images/perfil-1.png`;

                // Preparar datos para el correo
                const datosCorreo = {
                    email_receptor: datosUsuarioSeguido.email,
                    id_usuario_receptor: datosUsuarioSeguido.id,
                    imagen_circular: linkFotoPerfil,
                    usuario_receptor: datosUsuarioSeguido.usuario || 'Usuario',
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
        async actualizarDespuesDeToggleLike() {
            // Limpiar datos actuales para forzar recarga
            this.likesUsers = [];
            this.likesPreviewUsers = [];
            
            // Si el modal está abierto, recargar datos
            if (this.showLikesModal || this.showLikesPreview) {
                await this.obtenerUsuariosLikes();
            }
        },
        openComents()
        {
            sessionStorage.setItem('verComentarios', 'true');
            sessionStorage.setItem('navegacionRapida', 'true');
            //window.location = './articulo?id=' + id + '&edit=false'; 
        },
        closeComents(){
            this.showComent=false;
            this.$root.$emit('close-comentarios');
        },
        toggleComentarios(){
            this.showComent = !this.showComent;
            if (this.showComent) {
                this.$nextTick(() => {
                    this.scrollComentarios();
                });
            }
        },
        
        // Método para navegación manual al siguiente artículo
        async iniciarTimerNavegacion() {
            try {
                if(this.yaEstasAlDia)
                {
                    await this.obtenerArticulosLeidos();
                    if(this.nextArticleId)
                    {
                        this.navegarASiguienteArticulo();
                    }
                }
                else
                {
                    await this.obtenerSiguienteArticulo();
                    
                    if(this.nextArticleId)
                    {
                        this.navegarASiguienteArticulo();
                    }
                    else
                    {
                        this.yaEstasAlDia = true;
                        await this.obtenerArticulosLeidos();
                        if(this.nextArticleId)
                        {
                            this.navegarASiguienteArticulo();
                        }
                    }
                }
            } catch (error) {
                if(!this.yaEstasAlDia)
                {
                    Swal.fire({
                        title: 'Error',
                        text: 'Error al cargar el siguiente artículo',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        background: '#ffffff',
                        color: '#333333'
                    });
                }
            }
        },
        
        async obtenerSiguienteArticulo(incrementarIndice = true) {
            try {
                let usuario_id = window.isUserAuthenticated() ? window.BLOGUI_USER_ID : null;

                if (!this.articulosLeidos.includes(this.articulo.id)) {
                    this.articulosLeidos.push(this.articulo.id);
                }

                let response = null;
                
                const tieneContextoActivo = this.contextoNavegacion && (
                    (this.contextoNavegacion === 'autor' && this.autorIdContexto) ||
                    (this.contextoNavegacion === 'categoria' && this.categoriaIdContexto) ||
                    (this.contextoNavegacion === 'tag' && this.tagContexto)
                );
                
                let contextoKey = null;
                let articulosVistosPorContexto = [];
                
                if(tieneContextoActivo)
                {
                    contextoKey = `${this.contextoNavegacion}_${this.autorIdContexto || this.categoriaIdContexto || this.tagContexto}`;
                    
                    let articulosVistosPorContextoStorage = sessionStorage.getItem('articulosVistosPorContexto');
                    if(!articulosVistosPorContextoStorage)
                    {
                        articulosVistosPorContextoStorage = {};
                    }
                    else
                    {
                        articulosVistosPorContextoStorage = JSON.parse(articulosVistosPorContextoStorage);
                    }
                    
                    if(!articulosVistosPorContextoStorage[contextoKey])
                    {
                        articulosVistosPorContextoStorage[contextoKey] = [];
                    }
                    
                    if(!articulosVistosPorContextoStorage[contextoKey].includes(this.articulo.id))
                    {
                        articulosVistosPorContextoStorage[contextoKey].push(this.articulo.id);
                    }
                    
                    articulosVistosPorContexto = articulosVistosPorContextoStorage[contextoKey];
                    sessionStorage.setItem('articulosVistosPorContexto', JSON.stringify(articulosVistosPorContextoStorage));
                }
                
                if(!tieneContextoActivo)
                {
                    const secuenciaGuardada = sessionStorage.getItem('secuenciaFallback');
                    const indiceGuardado = sessionStorage.getItem('indiceSecuenciaActual');
                    const forzarPeticion = sessionStorage.getItem('forzarPeticionBackend') === 'true';
                    
                    if(forzarPeticion)
                    {
                        sessionStorage.removeItem('forzarPeticionBackend');
                        sessionStorage.removeItem('secuenciaFallback');
                        sessionStorage.removeItem('indiceSecuenciaActual');
                        this.secuenciaFallback = [];
                        this.indiceSecuenciaActual = 0;
                    }
                    else if(secuenciaGuardada && indiceGuardado) {
                        this.secuenciaFallback = JSON.parse(secuenciaGuardada);
                        this.indiceSecuenciaActual = parseInt(indiceGuardado);
                    }
                    
                    if(this.secuenciaFallback && this.secuenciaFallback.length > 0 && this.indiceSecuenciaActual < this.secuenciaFallback.length && !forzarPeticion) {
                        
                        let articuloDeSecuencia = this.secuenciaFallback[this.indiceSecuenciaActual];
                        
                        if(incrementarIndice) {
                            this.indiceSecuenciaActual++;
                            sessionStorage.setItem('indiceSecuenciaActual', this.indiceSecuenciaActual.toString());
                            sessionStorage.setItem('secuenciaFallback', JSON.stringify(this.secuenciaFallback));
                        }
                        
                        this.nextArticleId = articuloDeSecuencia.ID;
                        this.nextArticleTitle = articuloDeSecuencia.TITULO;
                        
                        if(incrementarIndice && this.indiceSecuenciaActual >= this.secuenciaFallback.length) {
                            this.secuenciaFallback = [];
                            this.indiceSecuenciaActual = 0;
                            sessionStorage.removeItem('secuenciaFallback');
                            sessionStorage.removeItem('indiceSecuenciaActual');
                        }
                        
                        return;
                    }
                }
                else
                {
                    this.secuenciaFallback = [];
                    this.indiceSecuenciaActual = 0;
                    sessionStorage.removeItem('secuenciaFallback');
                    sessionStorage.removeItem('indiceSecuenciaActual');
                }

                let url = `${global_apiserver}/public/blogui/articulo/siguiente`;
                let params = {
                    articulo_actual: this.articulo.id,
                    contexto: this.contextoNavegacion || 'inicio',
                    articulos_vistos: tieneContextoActivo ? articulosVistosPorContexto.join(',') : this.articulosLeidos.join(',')
                };

                if(usuario_id) {
                    params.usuario_id = usuario_id;
                }

                if(this.contextoNavegacion === 'autor' && this.autorIdContexto) {
                    params.autor_id = this.autorIdContexto;
                }

                else if(this.contextoNavegacion === 'categoria' && this.categoriaIdContexto) {
                    params.categoria_id = this.categoriaIdContexto;
                }

                else if(this.contextoNavegacion === 'tag' && this.tagContexto) {
                    params.tag = this.tagContexto;
                }

                response = await axios.get(url, { params });

                if(response.data.response === 'success' && response.data.data) {
                    this.nextArticleId = response.data.data.ID;
                    this.nextArticleTitle = response.data.data.TITULO;
                    
                    const tieneContextoActivo = this.contextoNavegacion && (
                        (this.contextoNavegacion === 'autor' && this.autorIdContexto) ||
                        (this.contextoNavegacion === 'categoria' && this.categoriaIdContexto) ||
                        (this.contextoNavegacion === 'tag' && this.tagContexto)
                    );
                    
                    if(response.data.secuencia_completa && response.data.secuencia_completa.length > 0 && !tieneContextoActivo) {
                        this.secuenciaFallback = response.data.secuencia_completa;
                        this.indiceSecuenciaActual = 1;
                        sessionStorage.setItem('secuenciaFallback', JSON.stringify(response.data.secuencia_completa));
                        sessionStorage.setItem('indiceSecuenciaActual', '1');
                    }
                    else if(tieneContextoActivo)
                    {
                        this.secuenciaFallback = [];
                        this.indiceSecuenciaActual = 0;
                        sessionStorage.removeItem('secuenciaFallback');
                        sessionStorage.removeItem('indiceSecuenciaActual');
                    }

                    if(response.data.fallback && this.contextoNavegacion){
                        sessionStorage.setItem('mostrarModalFallback', 'true');
                        if(contextoKey)
                        {
                            let articulosVistosPorContextoStorage = JSON.parse(sessionStorage.getItem('articulosVistosPorContexto') || '{}');
                            delete articulosVistosPorContextoStorage[contextoKey];
                            sessionStorage.setItem('articulosVistosPorContexto', JSON.stringify(articulosVistosPorContextoStorage));
                        }
                        this.contextoNavegacion = null;
                        this.autorIdContexto = null;
                        this.categoriaIdContexto = null;
                        this.tagContexto = null;
                    }
                } else {
                    this.nextArticleId = null;
                    this.secuenciaFallback = [];
                    this.indiceSecuenciaActual = 0;
                    sessionStorage.removeItem('secuenciaFallback');
                    sessionStorage.removeItem('indiceSecuenciaActual');
                    this.yaEstasAlDia = true;
                }
            } catch (error) {
                if(error.response) {
                    Swal.fire({
                        title: 'Error',
                        text: error.response.data.message || 'Error al obtener el siguiente artículo',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        background: '#ffffff',
                        color: '#333333'
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: 'Error al cargar el siguiente artículo',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        background: '#ffffff',
                        color: '#333333'
                    });
                }
                this.nextArticleId = null;
                this.secuenciaFallback = [];
                this.indiceSecuenciaActual = 0;
                sessionStorage.removeItem('secuenciaFallback');
                sessionStorage.removeItem('indiceSecuenciaActual');
            }
        },
        
        async obtenerArticulosLeidos() {
            try {
                let usuario_id = window.isUserAuthenticated() ? window.BLOGUI_USER_ID : null;
                
                if(!usuario_id)
                {
                    this.nextArticleId = null;
                    return;
                }
                
                if(this.secuenciaArticulosLeidos.length > 0 && this.indiceSecuenciaLeidos < this.secuenciaArticulosLeidos.length)
                {
                    let articuloDeSecuencia = this.secuenciaArticulosLeidos[this.indiceSecuenciaLeidos];
                    this.indiceSecuenciaLeidos++;
                    
                    sessionStorage.setItem('indiceSecuenciaLeidos', this.indiceSecuenciaLeidos.toString());
                    
                    this.nextArticleId = articuloDeSecuencia.ID;
                    this.nextArticleTitle = articuloDeSecuencia.TITULO;
                    
                    if(this.indiceSecuenciaLeidos >= this.secuenciaArticulosLeidos.length)
                    {
                        this.secuenciaArticulosLeidos = [];
                        this.indiceSecuenciaLeidos = 0;
                        sessionStorage.removeItem('secuenciaArticulosLeidos');
                        sessionStorage.removeItem('indiceSecuenciaLeidos');
                    }
                    
                    return;
                }
                
                let url = `${global_apiserver}/public/blogui/articulo/siguiente/leidos`;
                let params = {
                    articulo_actual: this.articulo.id
                };
                
                if(usuario_id) {
                    params.usuario_id = usuario_id;
                }
                let response = await axios.get(url, { params });
                
                if(response.data.response === 'success' && response.data.data && response.data.data.length > 0)
                {
                    this.secuenciaArticulosLeidos = response.data.data;
                    this.indiceSecuenciaLeidos = 1;
                    
                    // Guardar en sessionStorage para mantener el estado
                    sessionStorage.setItem('secuenciaArticulosLeidos', JSON.stringify(this.secuenciaArticulosLeidos));
                    sessionStorage.setItem('indiceSecuenciaLeidos', '1');
                    
                    if(this.secuenciaArticulosLeidos.length > 0)
                    {
                        this.nextArticleId = this.secuenciaArticulosLeidos[0].ID;
                        this.nextArticleTitle = this.secuenciaArticulosLeidos[0].TITULO;
                    }
                    else
                    {
                        this.nextArticleId = null;
                    }
                }
                else
                {
                    this.nextArticleId = null;
                    this.secuenciaArticulosLeidos = [];
                    this.indiceSecuenciaLeidos = 0;
                    sessionStorage.removeItem('secuenciaArticulosLeidos');
                    sessionStorage.removeItem('indiceSecuenciaLeidos');
                }
            } catch (error) {
                this.nextArticleId = null;
                this.secuenciaArticulosLeidos = [];
                this.indiceSecuenciaLeidos = 0;
            }
        },
        navegarASiguienteArticulo() {
            if(this.nextArticleId)
            {
                let url = `articulo?id=${this.nextArticleId}&edit=false`;
                
                // Si estamos navegando artículos leídos, pasar parámetro
                if(this.yaEstasAlDia) {
                    url += `&leidos=1`;
                }
                
                const tieneContextoActivo = this.contextoNavegacion && (
                    (this.contextoNavegacion === 'autor' && this.autorIdContexto) ||
                    (this.contextoNavegacion === 'categoria' && this.categoriaIdContexto) ||
                    (this.contextoNavegacion === 'tag' && this.tagContexto)
                );
                
                if(tieneContextoActivo)
                {
                    if(this.contextoNavegacion === 'autor' && this.autorIdContexto)
                    {
                        url += `&contexto=autor&autor_id=${this.autorIdContexto}`;
                    }
                    else if(this.contextoNavegacion === 'categoria' && this.categoriaIdContexto)
                    {
                        url += `&contexto=categoria&categoria_id=${this.categoriaIdContexto}`;
                    }
                    else if(this.contextoNavegacion === 'tag' && this.tagContexto)
                    {
                        url += `&contexto=tag&tag=${encodeURIComponent(this.tagContexto)}`;
                    }
                }
                
                window.location.href = url;
            }
        },
        scrollToHightlight(id){

            const element = document.getElementById(id);

            if (element) element.scrollIntoView({ behavior: 'smooth' });
        },
        async guardadoHighlight() {
            try {
                await this.GuardarHighlights(); // Llama al método GuardarHighlights
            } catch (error) {
                console.error('Error :', error);
            }
        },
        limpiarInvisibles(txt) {
            return txt.replace(/[\u200B-\u200F\u202A-\u202E\u2060\uFEFF]/g, "");
        },
        async GuardarHighlights() {
            try {
                let id_usuario = await this.getUsuario();
                let id_articulo = this.articulo.id;

                let start_position = appArticulo.startMarkerId;
                let end_position = appArticulo.endMarkerId;

                let texto_highlight = this.limpiarInvisibles(appArticulo.selectedText.trim());
                let texto_nota = "";

                let response = await axios.post(`${global_apiserver}/public/blogui/highlight`, {
                    id_usuario,
                    id_articulo,
                    start_position,
                    end_position,
                    texto_highlight,
                    texto_nota
                });

                if (response.data.response !== 'success') {
                    console.error('Error al guardar el highlight:', response.data.message, response.data);
                }

            } catch (error) {
                console.error('Error en la solicitud:', error);
            }
            this.obtenerHighlights();
        },
        async eliminarHighlight(highlight) {
            try {
                let id_usuario = await this.getUsuario();
                let id_articulo = this.articulo.id; 
                let id_highlight = highlight; 
                         
                let url = `${global_apiserver}/public/blogui/delete_highlights/?ID=${id_highlight}&ID_USUARIO=${id_usuario}&ID_ARTICULO=${id_articulo}`;
                
                
                let response = await axios.delete(url);
                
                if (response.data.response === 'success') {
                    console.log('Highlight eliminado correctamente:', id_highlight);
                    // Marcar que se modificaron highlights para que guardados.js recargue
                    localStorage.setItem('blogui_highlights_updated', Date.now().toString());
                } else {
                    console.error('Error al eliminar el highlight:', response.data.message);
                }
            } catch (error) {
                console.error('Error en la solicitud para eliminar el highlight:', error);
            }
            this.obtenerHighlights();
        },

        autoResizeEtiqueta(etiquetaTextArea){
            etiquetaTextArea.style.height = 'auto'; 
            etiquetaTextArea.style.height = `${etiquetaTextArea.scrollHeight}px`; 
            const newRows = Math.floor(etiquetaTextArea.scrollHeight / 24); // Ajusta este número según el alto de tus filas
            this.textareaRows = newRows;
        },

        openExtraDataModal(status) {
    
            this.$root.$emit('showExtraDataModal', {status, article: this.articulo});
            this.showExtraDataModal = true;
            this.extraDataStatus = status;
        },
        abrirGestionInvitaciones() {
            this.showModalInvitaciones = true;
            this.cargarInvitadosModal();
        },
        cerrarModalInvitaciones() {
            this.showModalInvitaciones = false;
            this.busquedaUsuariosModal = '';
            this.usuariosEncontradosModal = [];
        },
        async buscarUsuariosModal() {
            if (this.busquedaUsuariosModal.length < 2) {
                this.usuariosEncontradosModal = [];
                return;
            }
            
            this.buscandoUsuariosModal = true;
            try {
                let url = `${global_apiserver}/public/blogui/buscar-usuarios?q=${encodeURIComponent(this.busquedaUsuariosModal)}&usuario_actual=${window.BLOGUI_USER_ID || 0}`;
                if (this.articulo.id) {
                    url += `&id_articulo=${this.articulo.id}`;
                }
                
                console.log('🔵 Buscando usuarios con URL:', url);
                const response = await axios.get(url);
                console.log('✅ Usuarios encontrados:', response.data.data);
                this.usuariosEncontradosModal = response.data.data || [];
            } catch (error) {
                console.error('❌ Error al buscar usuarios:', error);
                this.usuariosEncontradosModal = [];
            } finally {
                this.buscandoUsuariosModal = false;
            }
        },
        async invitarUsuarioModal(usuario) {
            if (!this.articulo.id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Error',
                    text: 'No se puede invitar usuarios sin un artículo válido',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                return;
            }
            
            const payload = {
                id_articulo: this.articulo.id,
                id_usuario: usuario.ID,
                usuario_actual: window.BLOGUI_USER_ID || 0
            };
            
            try {
                const response = await axios.post(`${global_apiserver}/public/blogui/articulo/invitar`, payload);
                
                if (response.data.response === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Invitación enviada',
                        text: `Se ha invitado a ${usuario.NOMBRE}`,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    
                    this.busquedaUsuariosModal = '';
                    this.usuariosEncontradosModal = [];
                    await this.cargarInvitadosModal();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.data.message || 'No se pudo enviar la invitación',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.response?.data?.message || 'No se pudo enviar la invitación',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        },
        async cargarInvitadosModal() {
            if (!this.articulo.id) {
                this.usuariosInvitadosModal = [];
                return;
            }
            
            this.cargandoInvitadosModal = true;
            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/articulo/invitados?id_articulo=${this.articulo.id}&usuario_actual=${window.BLOGUI_USER_ID || 0}`);
                this.usuariosInvitadosModal = response.data.data || [];
            } catch (error) {
                this.usuariosInvitadosModal = [];
            } finally {
                this.cargandoInvitadosModal = false;
            }
        },
        async cancelarInvitacionModal(invitacion) {
            const confirmacion = await Swal.fire({
                title: '¿Cancelar invitación?',
                text: `Se eliminará la invitación de ${invitacion.NOMBRE}`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F1928D',
                cancelButtonColor: '#ccc',
                confirmButtonText: 'Sí, cancelar',
                cancelButtonText: 'No',
                customClass: {
                    container: 'swal-above-modal'
                },
                didOpen: () => {
                    const swalContainer = document.querySelector('.swal-above-modal');
                    if (swalContainer) {
                        swalContainer.style.zIndex = '10000';
                    }
                }
            });
            
            if (!confirmacion.isConfirmed) return;
            
            try {
                const response = await axios.delete(`${global_apiserver}/public/blogui/articulo/invitacion?id=${invitacion.ID}&usuario_actual=${window.BLOGUI_USER_ID || 0}`);
                
                if (response.data.response === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Invitación cancelada',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    
                    await this.cargarInvitadosModal();
                }
            } catch (error) {
                console.error('❌ Error al cancelar invitación:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo cancelar la invitación',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        },
        formatearFecha(fecha) {
            if (!fecha) return '';
            const date = new Date(fecha);
            const ahora = new Date();
            const diff = ahora - date;
            const dias = Math.floor(diff / (1000 * 60 * 60 * 24));
            
            if (dias === 0) return 'Hoy';
            if (dias === 1) return 'Ayer';
            if (dias < 7) return `Hace ${dias} días`;
            if (dias < 30) return `Hace ${Math.floor(dias / 7)} semanas`;
            if (dias < 365) return `Hace ${Math.floor(dias / 30)} meses`;
            return `Hace ${Math.floor(dias / 365)} años`;
        },
        callBackExtraData(data) {

            
            // Determinar si estamos recibiendo el formato antiguo o nuevo
            if (typeof data === 'object' && data !== null && 'is_IA' in data) {
                // Formato nuevo con datos extra
                const { is_IA, is_suitable, category_selected, color_selected, tags, challenge_selected, privacidad, extraData } = data;
                
                // Actualizar los datos del artículo
                this.articulo.categoria = parseInt(category_selected);
                this.articulo.color = parseInt(color_selected);
                this.articulo.is_IA = is_IA ? 1 : 0;
                this.articulo.is_suitable = is_suitable ? 1 : 0;
                this.articulo.tags = tags || "";
                this.articulo.privacidad = privacidad !== undefined ? parseInt(privacidad) : 0;
                this.articulo.challenge_selected = challenge_selected || "";
                
                // Cerrar el modal de datos extra
                this.$root.$emit('cancelExtraDataModal');
                this.showExtraDataModal = false;
                
                // Procesar según el estado final
                if (extraData && extraData.status !== undefined) {
        
                    this.procesarGuardado(extraData.status);
                }
            } 
            else {
                // Formato antiguo (valor booleano o numérico directo)
                const status = data;
                
                // Cerrar el modal de datos extra
                this.showExtraDataModal = false;
                
                if (status) {
                    const finalStatus = this.extraDataStatus;
        
                    this.procesarGuardado(finalStatus);
                }
            }
        },

        async perfilURL(articulo) {
            let id_usuario=await this.getUsuario()
            let destino;
            if (articulo.author && id_usuario && articulo.author == id_usuario) {
                destino = `${REF_REL}mis-articulos`;
            } else {
                destino = `${REF_REL}perfil?id=${articulo.author}`;
            }

            // Redirigir a la URL del perfil
            window.location.href = destino;
        },

        buscarPorTag(tag) {
            // Remover el # si existe al inicio del tag
            const tagLimpio = tag.startsWith('#') ? tag.substring(1) : tag;
            // Redirigir a la página de inicio con el parámetro de búsqueda por tag
            window.location.href = `${REF_REL}inicio?tag=${encodeURIComponent(tagLimpio)}`;
        },

        formatTime(minute){
            if(!minute) return "0 min";
            if(minute<1){
                return (minute*60).toFixed(1) + " seg";
            }

            if(minute> 59 ){
                return (minute * 60).toFixed(1)+" hr";
            }
            return (minute-0).toFixed(1) + " min";
        },

        async guardarBlogui() {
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

            try {
                let id_usuario = await this.getUsuario();
                let bloguiSave = {
                    autor: id_usuario,
                    idarticulo: this.articulo.id,
                };
                
                let response = await axios.post(`${global_apiserver}/public/blogui/guardar/`, bloguiSave);
                
                this.saveComputed = true;
                
                
            } catch (error) {
                console.error('Error al guardar:', error);
            }
        },

        async quitarGuardado() {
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

            try {
                let id_usuario = await this.getUsuario();
                let response = await axios.put(`${global_apiserver}/public/blogui/guardado?id=${this.articulo.id}&autor=${id_usuario}`);
                
                this.saveComputed = false;
            } catch (error) {
                console.error('Error al quitar guardado:', error);
            }
        },


        /* ================== MENCIONES /BLOGUI ================== */
        wireBloguiMentions(editor, editorName){
            const editable = editor.ui.view.editable.element;
            editable.addEventListener('keydown', (e)=>{
                if(!this.mentionBox.visible) return;

                if(e.key === 'ArrowDown'){
                    e.preventDefault();
                    if(this.mentionBox.items.length){
                        this.mentionBox.index = (this.mentionBox.index + 1) % this.mentionBox.items.length;
                        this.renderMentionBox();
                    }
                }else if(e.key === 'ArrowUp'){
                    e.preventDefault();
                    if(this.mentionBox.items.length){
                        this.mentionBox.index = (this.mentionBox.index - 1 + this.mentionBox.items.length) % this.mentionBox.items.length;
                        this.renderMentionBox();
                    }
                }else if(e.key === 'Enter'){
                    if(this.mentionBox.items.length){
                        e.preventDefault();
                        if(this.mentionBox.type === 'user'){
                            this.applyUserMention(this.mentionBox.items[this.mentionBox.index], editor, editorName);
                        } else {
                            this.applyBloguiMention(this.mentionBox.items[this.mentionBox.index], editor, editorName);
                        }
                    }
                }else if(e.key === 'Escape'){
                    this.closeMentionBox();
                }
            });
            editor.model.document.on('change:data', ()=>{
                this.onEditorTypingForMention(editor, editorName);
            });
            editor.editing.view.document.on('change:isFocused', (evt, name, isFocused)=>{
                if(!isFocused) this.closeMentionBox();
            });
        },
        applyUserMention(item, editor, editorName) {
            const toDeleteLength = ('@' + (this.mentionBox.query || '')).length;
            
            editor.model.change(writer => {
                const selection = editor.model.document.selection;
                const pos = selection.getFirstPosition();
                const start = pos.getShiftedBy(-toDeleteLength);
                const range = editor.model.createRange(start, pos);
                writer.remove(range);
            });

            let newPathname = window.location.pathname.replace("crear-articulo", "perfil");
            const URL = `${newPathname}?id=${item.ID}&mention=user`;

            const html = `
                <a class="blogui-mention"
                href="${URL}"
                contenteditable="false"
                data-mention="user"
                data-id-user="${item.ID}"
                style="color:#F1928D; text-decoration:none; font-weight:700; display:inline-flex; align-items:center; gap:6px;">
                <span class="blogui-mention-text-inline">@${this.escapeHtml(item.USUARIO)}</span>
                </a>&nbsp;
            `;

            const viewFragment  = editor.data.processor.toView(html);
            const modelFragment = editor.data.toModel(viewFragment);
            editor.model.insertContent(modelFragment);

            this.closeMentionBox();
            this.mentionBox.visible = false;
            this.mentionBox.query = '';
            this.mentionBox.items = [];
            this.mentionBox.type = null;
            this.mentionBox.anchorRect = null;
            this._mentionJustInserted = true;

            // Refrescar foco en el editor
            this.$nextTick(() => {
                editor.editing.view.focus();
            });
            // Reiniciar bloqueo de detección tras breve pausa
            setTimeout(() => {
                this._mentionJustInserted = false;
            }, 250);
            // Actualizar el contenido del artículo
            try {
                const dataHtml = editor.getData();
                this.articulo.contenido = dataHtml;
            } catch (e) {
                console.error('Error al actualizar contenido tras mención:', e);
            }
        },
        getDomTextBeforeCaret() {
            const sel = document.getSelection();
            if (!sel || sel.rangeCount === 0)
                return { textBefore: '', range: null };

            const range = sel.getRangeAt(0).cloneRange();
            const caretNode = range.startContainer;
            const caretOffset = range.startOffset;

            const walker = document.createTreeWalker(
                document.body,
                NodeFilter.SHOW_TEXT,
                null,
                false
            );

            let textBefore = "";
            let current;

            while ((current = walker.nextNode())) {
                if (current === caretNode) {
                    // Solo tomar el texto hasta el offset
                    textBefore += current.textContent.slice(0, caretOffset);
                    break;
                } else {
                    textBefore += current.textContent;
                }
            }

            return { textBefore, range };
        },
        getAccurateTokenBeforeCaret(range) {
            if (!range) return "";

            const node = range.startContainer;
            let text = "";

            if (node.nodeType === Node.TEXT_NODE) {
                text = node.textContent.slice(0, range.startOffset);
            } else if (node.nodeType === Node.ELEMENT_NODE) {
                // si el caret está justo después de un nodo, toma el último textNode
                const walker = document.createTreeWalker(node, NodeFilter.SHOW_TEXT, null);
                let lastTextNode = null;
                while (walker.nextNode()) lastTextNode = walker.currentNode;
                if (lastTextNode) text = lastTextNode.textContent;
            }

            // limpiar basura que CKEditor agrega
            return text
                .replace(/\u200B/g, "")         // zero width spaces
                .replace(/\u00A0/g, " ")        // &nbsp;
                .trimEnd();
        },
        onEditorTypingForMention(editor, editorName) {
            queueMicrotask(() => this._processMention(editor, editorName));
        },
        _processMention(editor, editorName) {
            // Si acabamos de insertar una mención, bloquear por un momento
            if (this._mentionJustInserted) {
                // intenta desbloquear según carácter previo real
                const { textBefore } = this.getDomTextBeforeCaret();
                const lastChar = (textBefore || '').slice(-1);
                if (/\s|,|\.|\!|\?|;|:/.test(lastChar)) {
                    this._mentionJustInserted = false;
                } else {
                    return;
                }
            }

            // Obtener texto DEL NODO hasta el caret
            const domInfo = this.getDomTextBeforeCaret();
            const text = this.getAccurateTokenBeforeCaret(domInfo.range);

            // Detectar "/algo" al final del token (permitir también solo "/")
            const matchArticle = text.match(/(?:^|[\s\n\r>])\/([^\s<>{}\[\]\(\)]*)$/u);
            // Detectar "@usuario" al final del token (permitir también solo "@")
            const matchUser = text.match(/(?:^|[\s>])@([^\s@<>{}\[\]\(\)]*)$/u);

            if (matchArticle) {
                const query = matchArticle[1] || "";
                this.mentionBox.query = query;
                this.mentionBox.type  = 'article';
                this.mentionBox.editorName = editorName;

                // Actualizar anchorRect usando el rect del caret si lo tenemos
                if (domInfo.range) {
                    const clientRange = domInfo.range.getClientRects()[0] || domInfo.range.getBoundingClientRect();
                    if (clientRange) {
                        // guardar rect completo para renderMentionBox
                        this.mentionBox.anchorRect = clientRange;
                        this.mentionBox.anchorXY = { x: clientRange.left, y: clientRange.bottom };
                    }
                } else {
                    // fallback al editable bounding rect
                    const editableEl = editor.ui?.view?.editable?.element;
                    if (editableEl) this.mentionBox.anchorRect = editableEl.getBoundingClientRect();
                }

                this.fetchBloguiSuggestionsDebounced(query);
                return;
            }

            if (matchUser) {
                const full = matchUser[0];  
                const query = matchUser[1]; 

                // El '@' real debe estar justo antes del query:
                const atIndex = matchUser.index + full.indexOf('@');

                // Si el caret no está pegado al final del nombre actual, ignorar este match
                if (atIndex + 1 + query.length !== text.length) {
                    // Esto NO es el token actual -> ignorar
                    // continue sin activar mención
                }
                console.log('Mencion de usuario: ', matchUser);
                this.mentionBox.query = query;
                this.mentionBox.type  = 'user';
                this.mentionBox.editorName = editorName;

                if (domInfo.range) {
                    const clientRange = domInfo.range.getClientRects()[0] || domInfo.range.getBoundingClientRect();
                    if (clientRange) {
                        this.mentionBox.anchorRect = clientRange;
                        this.mentionBox.anchorXY = { x: clientRange.left, y: clientRange.bottom };
                    }
                } else {
                    const editableEl = editor.ui?.view?.editable?.element;
                    if (editableEl) this.mentionBox.anchorRect = editableEl.getBoundingClientRect();
                }

                this.fetchUserSuggestionsDebounced(query);
                return;
            }

            // si no hay match -> cerrar
            clearTimeout(this._debounceMentionTimer);
            this.closeMentionBox();
        },
        fetchUserSuggestionsDebounced(query){
            clearTimeout(this._debounceMentionTimer);
            this._debounceMentionTimer = setTimeout(async ()=>{
                try{
                    let endpoint, params;

                    console.log('🔍 Buscando usuarios, query:', query); // ← LOG TEMPORAL
                    console.log('🔍 Usuario actual:', this.articulo.author); // ← LOG TEMPORAL

                    if ((this.articulo.author && query === "") || (this.articulo.author && !query)) {
                        // Solo "@" → mostrar usuarios seguidos
                        endpoint = `${global_apiserver}/public/blogui/buscar-usuarios-seguidos-mencion`;
                        params   = { 
                            q: "", 
                            id_usuario: this.articulo.author 
                        };
                        console.log('📡 Endpoint usuarios seguidos:', endpoint, params); // ← LOG TEMPORAL
                    } else {
                        // Hay texto → buscar en todos los usuarios
                        endpoint = `${global_apiserver}/public/blogui/buscar-usuarios-mencion`;
                        params   = { 
                            q: query,
                            usuario_actual: this.articulo.author
                        };
                    }

                    const { data } = await axios.get(endpoint, { params });
                    
                    if(data.response === 'success'){
                        const arr = Array.isArray(data.data) ? data.data : [];
        
                        this.mentionBox.items = arr
                            .filter(r => r && r.USUARIO && String(r.USUARIO).trim() !== "")
                            .map(r => {
                                console.log('tiene foto?', + r.FOTO); // ← LOG TEMPORAL
                                const photo = r.FOTO
                                ? `${global_reposerver}/public/${r.FOTO}`
                                : './assets/images/perfil.png';
        
                                return {
                                    ...r,
                                    FOTO: photo
                                };
                            })
                            .filter(x => x.ID);
                        this.mentionBox.index = 0;
                        if(this.mentionBox.items.length){
                            this.openMentionBox();
                        }else{
                            this.closeMentionBox();
                        }
                    }else{
                        console.log('❌ Error en respuesta:', data); // ← LOG TEMPORAL
                        this.closeMentionBox();
                    }
                }catch(err){
                    console.error('Error en fetchUserSuggestionsDebounced:', err);
                    this.closeMentionBox();
                }
            }, 180);
        },
        stripHtml(html){
            const div = document.createElement('div');
            div.innerHTML = html;
            return (div.textContent || div.innerText || "").replace(/\u00A0/g, ' ');
        },
        fetchBloguiSuggestionsDebounced(query){
            clearTimeout(this._debounceMentionTimer);
            this._debounceMentionTimer = setTimeout(async ()=>{
                try{
                    let endpoint, params;
                    
                    // NUEVO: Si no hay query (solo "/"), buscar mis bloguis
                    if (!query || query.trim() === '') {
                        endpoint = `${global_apiserver}/public/blogui/buscar-mis-blogui-mencion`;
                        params = { 
                            id_usuario: this.articulo.author 
                        };
                    } else {
                        // Si hay query, buscar en todos los bloguis
                        endpoint = `${global_apiserver}/public/blogui/buscar-blogui-mencion`;
                        params = { 
                            q: query,
                            usuario_actual: this.articulo.author
                        };
                    }
        
                    const { data } = await axios.get(endpoint, { params });
                    
                    if(data.response === 'success'){
                        const arr = Array.isArray(data.data) ? data.data : [];
        
                        this.mentionBox.items = arr
                            .filter(r => r && r.TITULO && String(r.TITULO).trim() !== "")
                            .map(r => {
                                const photo = r.AUTHOR_PHOTO
                                ? `${global_reposerver}/public/${r.AUTHOR_PHOTO}`
                                : './assets/images/perfil_cuadrado.svg';
        
                                return {
                                    ...r,
                                    AUTHOR_PHOTO: photo
                                };
                            })
                            .filter(x => x.ID);
                            
                        this.mentionBox.index = 0;
                        if(this.mentionBox.items.length){
                            this.openMentionBox();
                        }else{
                            this.closeMentionBox();
                        }
                    }else{
                        this.closeMentionBox();
                    }
                }catch(err){
                    console.error('buscar-blogui-mencion error:', err);
                    this.closeMentionBox();
                }
            }, 180);
        },
        openMentionBox(){
            this.mentionBox.visible = true;
            this.renderMentionBox();
            if(!this._outsideMentionClickListener){
                this._outsideMentionClickListener = (e)=>{
                    const el = document.querySelector('.blogui-mention-box');
                    if(!el) return;
                    if(!el.contains(e.target)) this.closeMentionBox();
                };
                document.addEventListener('mousedown', this._outsideMentionClickListener);
            }
        },
        closeMentionBox(){
            this.mentionBox.visible = false;
            this.mentionBox.items = [];
            this.mentionBox.index = 0;
            this.mentionBox.type = 'article';
            const box = document.querySelector('.blogui-mention-box');
            if(box && box.parentNode) box.parentNode.removeChild(box);
            if(this._outsideMentionClickListener){
                document.removeEventListener('mousedown', this._outsideMentionClickListener);
                this._outsideMentionClickListener = null;
            }
        },
        renderMentionBox() {
            if (!this.mentionBox.visible || !this.mentionBox.anchorRect) return;

            let box = document.querySelector('.blogui-mention-box');
            if (!box) {
                box = document.createElement('div');
                box.className = 'blogui-mention-box';
                document.body.appendChild(box);
            }

            const r = this.mentionBox.anchorRect;
            box.style.left   = `${Math.round(r.left)}px`;
            box.style.top    = `${Math.round(r.bottom + 8)}px`;
            box.style.width  = `${Math.min(520, Math.max(280, r.width))}px`;
            box.style.zIndex = '999999';
            box.innerHTML = '';

            const items = this.mentionBox.items || [];
            if (!items.length) {
                const empty = document.createElement('div');
                empty.className = 'blogui-mention-item';
                empty.textContent = 'Sin resultados…';
                box.appendChild(empty);
                return;
            }

            items.forEach((item, idx) => {
                const row = document.createElement('div');
                row.className = `blogui-mention-item ${idx === this.mentionBox.index ? 'active' : ''}`;
                row.dataset.idx = String(idx);

                if (this.mentionBox.type === 'user') {
                    // =============== Mención de usuario ==================
                    const avatar = document.createElement('div');
                    avatar.className = 'blogui-mention-avatar';
                    const img = document.createElement('img');
                    img.src = item.FOTO || './assets/images/perfil_cuadrado.svg';
                    img.alt = item.USUARIO || item.NOMBRE || 'usuario';
                    avatar.appendChild(img);

                    const meta = document.createElement('div');
                    meta.className = 'blogui-mention-meta';

                    if (item.NOMBRE) {
                        const nameEl = document.createElement('span');
                        nameEl.className = 'blogui-mention-name';
                        nameEl.textContent = item.NOMBRE;
                        meta.appendChild(nameEl);
                    }

                    const line2 = document.createElement('div');
                    line2.className = 'blogui-mention-byline'; 

                    if (item.USUARIO) {
                        const user = document.createElement('span');
                        user.className = 'blogui-mention-user';
                        user.textContent = `@${item.USUARIO}`;
                        line2.appendChild(user);
                    }

                    if (line2.childNodes.length > 0) meta.appendChild(line2);

                    // Solo renderiza followers si existe la variable y tiene contenido
                    if (typeof followers !== 'undefined' && followers) {
                        meta.appendChild(followers);
                    }

                    if (avatar && avatar.childNodes.length > 0) row.appendChild(avatar);
                    if (meta && meta.childNodes.length > 0) row.appendChild(meta);

                    if (item.ID) {
                        const idHidden = document.createElement('div');
                        idHidden.className = 'blogui-mention-id';
                        idHidden.textContent = `/${item.ID}`;
                        row.appendChild(idHidden);
                    }

                    row.addEventListener('mousedown', (e) => {
                        try {
                            e.stopPropagation();
                            const idxPicked = Number(e.currentTarget.dataset.idx);
                            const picked = this.mentionBox.items[idxPicked];
                            if (!picked) return;
                            const name = this.mentionBox.editorName || '';
                            const ed = name && window[name] ? window[name] : null;
                            if (typeof this.applyUserMention === 'function') {
                                this.applyUserMention(picked, ed, name);
                            }
                            if (typeof this.closeMentionBox === 'function') this.closeMentionBox();
                        } catch (err) {
                            console.error('mention pick error:', err);
                        }
                    });

                } else {
                    // =============== Mención de artículo ==================
                    const avatar = document.createElement('div');
                    avatar.className = 'blogui-mention-avatar';
                    const img = document.createElement('img');
                    img.src = item.AUTHOR_PHOTO || './assets/images/perfil_cuadrado.svg';
                    img.alt = item.AUTHOR_USER || item.AUTHOR_NAME || 'autor';
                    avatar.appendChild(img);

                    const title = document.createElement('div');
                    title.className = 'blogui-mention-title';
                    if (item.TITULO) title.textContent = item.TITULO;

                    if (item.DESCRIPCION) {
                        const descripcion = document.createElement('div');
                        descripcion.className = 'blogui-mention-descripcion';
                        descripcion.textContent = item.DESCRIPCION;
                        title.appendChild(descripcion);
                    }

                    const meta = document.createElement('div');
                    meta.className = 'blogui-mention-meta';

                    if (item.AUTHOR_NAME) {
                        const nameEl = document.createElement('span');
                        nameEl.className = 'blogui-mention-name';
                        nameEl.textContent = item.AUTHOR_NAME;

                        const hasBadge = Number(item.AUTHOR_BADGE ?? item.INSIGNIA ?? 0) === 2;
                        if (hasBadge) {
                            const badge = document.createElement('img');
                            badge.src = './assets/images/insignia.svg';
                            badge.alt = 'Insignia';
                            badge.style.cssText = 'height:14px; vertical-align:middle; margin-left:4px;';
                            nameEl.appendChild(badge);
                        }

                        meta.appendChild(nameEl);
                    }

                    const line2 = document.createElement('div');
                    line2.className = 'blogui-mention-byline'; 

                    if (item.AUTHOR_USER) {
                        const user = document.createElement('span');
                        user.className = 'blogui-mention-user';
                        user.textContent = `@${item.AUTHOR_USER}`;
                        line2.appendChild(user);
                    }

                    if (item.FOLLOWERS && Number(item.FOLLOWERS) > 0) {
                        const followers = document.createElement('span');
                        followers.className = 'blogui-mention-followers';
                        followers.innerHTML = `
                            <svg width="12" height="12" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 2px;">
                                <path fill="currentColor" d="M12 12a4 4 0 1 0-0.001-8.001A4 4 0 0 0 12 12zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                            <span class="followers-number">${item.FOLLOWERS}</span>
                        `;
                        line2.appendChild(followers);
                    }

                    if (line2.childNodes.length > 0) meta.appendChild(line2);

                    if (avatar && avatar.childNodes.length > 0) row.appendChild(avatar);
                    if (title && title.childNodes.length > 0) row.appendChild(title);
                    if (meta && meta.childNodes.length > 0) row.appendChild(meta);

                    if (item.ID) {
                        const idHidden = document.createElement('div');
                        idHidden.className = 'blogui-mention-id';
                        idHidden.textContent = `/${item.ID}`;
                        row.appendChild(idHidden);
                    }

                    row.addEventListener('mousedown', (e) => {
                        try {
                            e.stopPropagation();
                            const idxPicked = Number(e.currentTarget.dataset.idx);
                            const picked = this.mentionBox.items[idxPicked];
                            if (!picked) return;
                            const name = this.mentionBox.editorName || '';
                            const ed = name && window[name] ? window[name] : null;
                            if (typeof this.applyBloguiMention === 'function') {
                                this.applyBloguiMention(picked, ed, name);
                            }
                            if (typeof this.closeMentionBox === 'function') this.closeMentionBox();
                        } catch (err) {
                            console.error('mention pick error:', err);
                        }
                    });
                }

                // Solo agregar la fila si tiene contenido
                if (row.childNodes.length > 0) box.appendChild(row);
            });
        },
        applyBloguiMention(item, editor, editorName){
            const toDeleteLength = ('/' + (this.mentionBox.query || '')).length;
            editor.model.change( writer => {
                const selection = editor.model.document.selection;
                const pos = selection.getFirstPosition();
                const start = pos.getShiftedBy(-toDeleteLength); 
                const range = editor.model.createRange(start, pos);
                writer.remove(range);
            });

            const safeTitle = this.escapeHtml(item.TITULO);
            let newPathname = window.location.pathname.replace("crear-articulo","articulo");
            const URL = `${newPathname}?id=${item.ID}&edit=false&mention=article`;

            
            const hasBadge = Number(item.AUTHOR_BADGE ?? item.INSIGNIA ?? 0) === 2;
            const badgeHtml = hasBadge
                ? `<img src="./assets/images/insignia.svg" alt="Insignia"
                        style="height:14px; vertical-align:middle; margin-left:4px;">`
                : '';

            const html = `
                <a class="blogui-mention"
                    href="${URL}"
                    contenteditable="false"
                    data-mention="article"
                    data-id-article="${item.ID}"
                    style="color:#F1928D; text-decoration:none; font-weight:700;
                            display:inline-flex; align-items:center; gap:6px;">
                    <span class="blogui-mention-text-inline">${safeTitle}</span>${badgeHtml}
                </a>&nbsp;
            `;

            const viewFragment  = editor.data.processor.toView(html);
            const modelFragment = editor.data.toModel(viewFragment);
            editor.model.insertContent(modelFragment);

            this.closeMentionBox();
            this._mentionJustInserted = true;

            this.$nextTick(() => {
                editor.editing.view.focus();
            });
            // Reiniciar bloqueo de detección tras breve pausa
            setTimeout(() => {
                this._mentionJustInserted = false;
            }, 250);

            try {
                const dataHtml = editor.getData();
                this.articulo.contenido = dataHtml;
                console.log(dataHtml)
            } catch(e) {}
        },
        escapeHtml(str){
            return (str || '').replace(/[&<>"']/g, s => ({
                '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
            }[s]));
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

        toggleReportDropdown(barra) {
            if (barra === 'top') {
                this.showReportDropdownTop = !this.showReportDropdownTop;
                this.showReportDropdownBottom = false; // Cerrar la otra barra
            } else if (barra === 'bottom') {
                this.showReportDropdownBottom = !this.showReportDropdownBottom;
                this.showReportDropdownTop = false; // Cerrar la otra barra
            }
        },

        closeAllDropdowns() {
            this.showReportDropdownTop = false;
            this.showReportDropdownBottom = false;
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

        async submitReport() {
            if (!this.datosSesion) {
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
                id_articulo: this.articulo.id,
                id_usuario: this.datosSesion.ID,
                reason: this.selectedReportReason,
                details: this.selectedReportReason === 'other' ? this.reportDetails.trim() : null
            };

            if (!payload.reason) return;
            if (payload.reason === 'other' && (!payload.details || payload.details.length < 10)) return;

            this.isSubmittingReport = true;
            try {
                const { data } = await axios.post(`${global_apiserver}/public/blogui/articulo/reporte`, payload);
                if (data.response === 'success') {
                    if (data.already_exists) {
                        Swal.fire('Error', 'Ya habías reportado este artículo', 'error');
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

        async loadUserChallenges() {
            try {
                const userId = this.getUsuario();
                if (!userId) return;

                const response = await axios.get(`${global_apiserver}/public/blogui/challenges_inscripciones_usuario/?id_usuario=${userId}`);
                
                if (response.data.response === "success") {
                    const payload = response.data.data || [];
                    let challengeIds = [];
                    
                    if (Array.isArray(payload)) {
                        challengeIds = payload;
                    } else if (Array.isArray(payload.ids)) {
                        challengeIds = payload.ids;
                    } else if (payload.ids && typeof payload.ids === 'object') {
                        challengeIds = Object.values(payload.ids);
                    }
                    
                    const challengesPromises = (challengeIds || []).map(async (challengeId) => {
                        const detailResponse = await axios.get(`${global_apiserver}/public/blogui/challenge_detalle/?id=${challengeId}`);
                        return detailResponse.data.response === "success" ? detailResponse.data.data : null;
                    });
                    
                    const challenges = await Promise.all(challengesPromises);
                    this.userChallenges = challenges.filter(challenge => challenge !== null && challenge.ESTADO === 'activo');
                }
            } catch (error) {
                console.error("Error al cargar challenges del usuario:", error);
            }
        },

        async loadArticleChallenge() {
            if(!this.articulo || !this.articulo.id) {
                this.articleChallenge = null;
                window.dispatchEvent(new CustomEvent('blogui-article-challenge-clear'));
                return;
            }
            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/articulo_challenge/?id_articulo=${this.articulo.id}`);
                
                if(response.data.response === "success" && response.data.data) {
                    const challengeId = response.data.data;
                    this.articulo.id_challenge = challengeId;
                    
                    try {
                        const detailResponse = await axios.get(`${global_apiserver}/public/blogui/challenge_detalle/?id=${challengeId}`);
                        if(detailResponse.data.response === "success" && detailResponse.data.data) {
                            const challengeDetail = detailResponse.data.data;
                            this.articleChallenge = challengeDetail;
                            
                            if(challengeDetail && challengeDetail.ESTADO === 'activo') {
                                window.dispatchEvent(new CustomEvent('blogui-article-challenge', {
                                    detail: {
                                        challenge: challengeDetail,
                                        articleId: this.articulo.id
                                    }
                                }));
                                
                                if(challengeDetail.TAG) {
                                    const params = new URLSearchParams(window.location.search);
                                    const tieneContextoEnUrl = params.has('contexto') && (
                                        (params.get('contexto') === 'tag' && params.get('tag')) ||
                                        (params.get('contexto') === 'autor' && params.get('autor_id')) ||
                                        (params.get('contexto') === 'categoria' && params.get('categoria_id'))
                                    );
                                    
                                    if(!tieneContextoEnUrl)
                                    {
                                        const secuenciaGuardada = sessionStorage.getItem('secuenciaFallback');
                                        if(!secuenciaGuardada)
                                        {
                                            this.contextoNavegacion = 'tag';
                                            this.tagContexto = challengeDetail.TAG;
                                            params.set('contexto', 'tag');
                                            params.set('tag', challengeDetail.TAG);
                                            window.history.replaceState(null, '', `${window.location.pathname}?${params.toString()}`);
                                        }
                                    }
                                    else
                                    {
                                        this.contextoNavegacion = params.get('contexto');
                                        if(params.get('contexto') === 'tag')
                                        {
                                            this.tagContexto = params.get('tag');
                                        }
                                        else if(params.get('contexto') === 'autor')
                                        {
                                            this.autorIdContexto = params.get('autor_id');
                                        }
                                        else if(params.get('contexto') === 'categoria')
                                        {
                                            this.categoriaIdContexto = params.get('categoria_id');
                                        }
                                    }
                                }
                            } else {
                                window.dispatchEvent(new CustomEvent('blogui-article-challenge-clear'));
                            }
                            return;
                        } else {
                            this.articleChallenge = null;
                        }
                    } catch(error) {
                        console.error('Error al obtener detalles del challenge:', error);
                        this.articleChallenge = null;
                    }
                } else {
                    this.articulo.id_challenge = null;
                }
            } catch(error) {
                console.error('Error al obtener challenge del artículo:', error);
            }
            this.articleChallenge = null;
            window.dispatchEvent(new CustomEvent('blogui-article-challenge-clear'));
        },

        getUsuario() {
            return window.BLOGUI_USER_ID || localStorage.getItem('BLOGUI_USER_ID');
        },

        hideChallengesSection() {
            this.challengesSectionHidden = true;
        },
        
        async actualizarVinculacionChallenge(id_articulo, challenge_selected) {
            const challenge_anterior = this.articulo.id_challenge ? String(this.articulo.id_challenge) : null;
            const challenge_nuevo = challenge_selected && challenge_selected !== "" ? String(challenge_selected) : null;
            
            if(challenge_anterior === challenge_nuevo) {
                return { skipped: true, reason: "Sin cambios en el challenge" };
            }
            
            const response = await axios.put(`${global_apiserver}/public/blogui/articulo_challenge_update/`, {
                ID_BLOGUI: id_articulo,
                ID_CHALLENGE: challenge_nuevo
            });
            
            return response.data;
        },

        async verificarArticuloGanador() {
            let readyDispatched = false;
            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/articulo_es_ganador/?id_articulo=${this.articulo.id}`);
                
                if(response.data.response === 'error') {
                    if(!readyDispatched) {
                        window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
                    }
                    return;
                }
                
                if(response.data.response === 'success' && response.data.data && response.data.data.es_ganador) {
                    const bannerDismissedPermanently = localStorage.getItem('winner_banner_dismissed_permanently');
                    const bannerDismissedTemporarily = localStorage.getItem('winner_banner_dismissed_temporarily');
                    
                    if(bannerDismissedPermanently) {
                        window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
                        readyDispatched = true;
                        return;
                    }
                    
                    if(bannerDismissedTemporarily) {
                        const dismissedTime = new Date(bannerDismissedTemporarily);
                        const now = new Date();
                        const hoursSince = (now - dismissedTime) / (1000 * 60 * 60);
                        
                        if(hoursSince < 24) {
                            window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
                            readyDispatched = true;
                            return;
                        }
                    }
                    
                    this.winnerBannerData = response.data.data;
                    
                    try {
                        const bannerResponse = await axios.get(`${global_apiserver}/public/blogui/banner-challenge-global/?etapa=winner`);
                        if(bannerResponse.data.response === 'success' && bannerResponse.data.data) {
                            this.winnerBannerDynamic = bannerResponse.data.data;
                            
                            let challengeTitle = '';
                            let challengeTag = null;
                            
                            if(this.articleChallenge && this.articleChallenge.TITULO) {
                                challengeTitle = this.articleChallenge.TITULO;
                            } else if(this.winnerBannerData && this.winnerBannerData.CHALLENGE_TITULO) {
                                challengeTitle = this.winnerBannerData.CHALLENGE_TITULO;
                            }
                            
                            if(this.articleChallenge && this.articleChallenge.TAG) {
                                challengeTag = this.articleChallenge.TAG;
                            } else if(this.winnerBannerData && this.winnerBannerData.tag_challenge) {
                                challengeTag = this.winnerBannerData.tag_challenge;
                            } else if(this.articulo.id_challenge) {
                                try {
                                    const detailResponse = await axios.get(`${global_apiserver}/public/blogui/challenge_detalle/?id=${this.articulo.id_challenge}`);
                                    if(detailResponse.data.response === "success" && detailResponse.data.data && detailResponse.data.data.TAG) {
                                        challengeTag = detailResponse.data.data.TAG;
                                    }
                                } catch(error) {
                                }
                            }
                            
                            if(this.winnerBannerDynamic.TEXTO && this.winnerBannerDynamic.TEXTO.trim()) {
                                let textoBanner = this.winnerBannerDynamic.TEXTO;
                                textoBanner = textoBanner.replace(/\{title\}/gi, challengeTitle ? `<strong>${challengeTitle}</strong>` : '');
                                this.winnerBannerText = textoBanner;
                            } else {
                                this.winnerBannerText = `¡Este texto ganó en <strong>${challengeTitle}</strong>! Descubre más publicaciones participantes.`;
                            }
                            
                            if(!this.winnerBannerDynamic.ICONO || !this.winnerBannerDynamic.ICONO.trim()) {
                                this.winnerBannerDynamic.ICONO = '🏆';
                            }
                            
                            if(this.winnerBannerDynamic.URL_BOTON && challengeTag) {
                                let urlBoton = this.winnerBannerDynamic.URL_BOTON;
                                urlBoton = urlBoton.replace(/\{tag\}/gi, challengeTag.replace('#', ''));
                                this.winnerBannerDynamic.URL_BOTON = urlBoton;
                            } else if(this.winnerBannerDynamic.URL_BOTON && !challengeTag) {
                                this.winnerBannerDynamic.URL_BOTON = this.winnerBannerDynamic.URL_BOTON.replace(/\{tag\}/gi, '');
                            }
                        } else {
                            this.showWinnerBanner = false;
                            window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
                            return;
                        }
                    } catch(error) {
                        this.showWinnerBanner = false;
                        window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
                        return;
                    }
                    
                    this.showWinnerBanner = true;
                    window.dispatchEvent(new CustomEvent('blogui-article-winner-show', {
                        detail: {
                            bannerData: this.winnerBannerData,
                            bannerDynamic: this.winnerBannerDynamic,
                            bannerText: this.winnerBannerText
                        }
                    }));
                    
                    let challengeTag = null;
                    
                    if(this.articleChallenge && this.articleChallenge.TAG) {
                        challengeTag = this.articleChallenge.TAG;
                    } else if(this.winnerBannerData && this.winnerBannerData.tag_challenge) {
                        challengeTag = this.winnerBannerData.tag_challenge;
                    } else if(this.articulo.id_challenge) {
                        try {
                            const detailResponse = await axios.get(`${global_apiserver}/public/blogui/challenge_detalle/?id=${this.articulo.id_challenge}`);
                            if(detailResponse.data.response === "success" && detailResponse.data.data && detailResponse.data.data.TAG) {
                                challengeTag = detailResponse.data.data.TAG;
                            }
                        } catch(error) {
                        }
                    }
                    
                    if(challengeTag) {
                        this.contextoNavegacion = 'tag';
                        this.tagContexto = challengeTag;
                        
                        const params = new URLSearchParams(window.location.search);
                        params.set('contexto', 'tag');
                        params.set('tag', challengeTag);
                        window.history.replaceState(null, '', `${window.location.pathname}?${params.toString()}`);
                    }
                    
                    return;
                }
                if(!readyDispatched) {
                    window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
                }
            } catch(error) {
                console.error('Error al verificar si el artículo es ganador:', error);
                window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
            }
        },

        toggleWinnerBannerDropdown() {
            this.showWinnerBannerDropdown = !this.showWinnerBannerDropdown;
        },

        hideWinnerBannerTemporarily() {
            this.showWinnerBanner = false;
            this.showWinnerBannerDropdown = false;
            localStorage.setItem('winner_banner_dismissed_temporarily', new Date().toISOString());
            localStorage.removeItem('winner_banner_dismissed_permanently');
            window.dispatchEvent(new CustomEvent('blogui-article-winner-hide'));
            window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
        },

        hideWinnerBannerPermanently() {
            this.showWinnerBanner = false;
            this.showWinnerBannerDropdown = false;
            localStorage.setItem('winner_banner_dismissed_permanently', 'true');
            localStorage.removeItem('winner_banner_dismissed_temporarily');
            window.dispatchEvent(new CustomEvent('blogui-article-winner-hide'));
            window.dispatchEvent(new CustomEvent('blogui-article-banners-ready'));
        },

        resolveGroupBannerUrl(banner) {
            // 1. Si no hay banner, retornamos null para que no se renderice la imagen rota
            if (!banner) return null;
            
            const raw = String(banner).trim();
            if (!raw) return null;
            
            // 2. Si ya es una URL completa (https://...), la usamos tal cual
            if (/^https?:\/\//i.test(raw)) return raw;
            
            // 3. Limpieza del path (quitamos barras al inicio y 'public/' si viene duplicado)
            const cleaned = raw.replace(/^\/+/, '').replace(/^public\//i, '');
            const finalPath = cleaned ? `public/${cleaned}` : 'public';
            
            // 4. Usar this.repo (que ya tienes en data) o la variable global directamente
            const base = this.repo || (typeof global_reposerver !== 'undefined' ? global_reposerver : '');
            
            if (base) {
                return `${base.replace(/\/$/, '')}/${finalPath}`;
            }
            
            return `/${finalPath}`;
        },

        // Método para abrir el modal de grupos
        abrirModalGruposLectura() {
            try {
                if (!this.articulo.id) return;
                
                this.mostrarModalGlobal = false;
                this.mostrarModalGruposLectura = true;
                
                if (!this.gruposLecturaLoaded && !this.gruposLecturaLoading) {
                    this.cargarGruposLectura();
                }
            } catch (e) {
                console.error('Error al abrir el modal de grupos de lectura:', e);
            }
        },

        // Método para volver del modal de grupos al modal de compartir
        volverDesdeGruposLectura() {
            this.mostrarModalGruposLectura = false;
            this.mostrarModalGlobal = true; 
        },

        // Método para cerrar el modal de grupos
        cerrarModalGruposLectura() {
            this.mostrarModalGruposLectura = false;
        },

        // Método para cargar la lista de grupos del usuario (copiado de mis-articulos)
        async cargarGruposLectura() {
            if (this.gruposLecturaLoading) return;
            const userId = this.datosSesion?.ID || window.BLOGUI_USER_ID || null;
            
            if (!userId) {
                this.gruposLecturaError = 'Debes iniciar sesión para ver tus grupos.';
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
                    this.gruposLectura = Array.isArray(response.data.data) ? response.data.data : [];
                    this.gruposLecturaLoaded = true;
                } else {
                    this.gruposLectura = [];
                    this.gruposLecturaError = (response && response.data && response.data.message) || 'No se pudieron cargar tus grupos.';
                }
            } catch (error) {
                console.error('Error al cargar grupos de lectura:', error);
                this.gruposLecturaError = 'Error de conexión al cargar grupos.';
            } finally {
                this.gruposLecturaLoading = false;
            }
        },

        async compartirEnGrupo(grupo) {
            const idArticulo = this.articulo.id;
            const idGrupo = grupo.id_grupo; 
            const idUsuario = window.BLOGUI_USER_ID || this.usuarioSesion?.data?.data?.ID;

            if (!idArticulo || !idGrupo) {
                Swal.fire('Error', 'Datos incompletos para compartir.', 'error');
                return;
            }

            this.cargandoMasArticulos = true; // Bloquea el botón

            try {
                const payload = {
                    id_grupo: idGrupo,
                    id_articulo: idArticulo,
                    id_usuario: idUsuario
                };

                const response = await axios.post(
                    `${global_apiserver}/public/blogui/grupos-publicaciones/compartir`,
                    payload
                );

                if (response.data && response.data.response === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Publicado!',
                        text: `Compartido en ${grupo.nombre_grupo}`,
                        timer: 3000,
                        showConfirmButton: false,
                        background: '#1f8f5b',
                        color: '#fff',
                        toast: true,
                        position: 'top-right'
                    });
                    this.cerrarModalGruposLectura();
                    this.cerrarModal(); 
                } 
            } catch (error) {
                let msg = 'Error al compartir.';
                if (error.response && error.response.status === 409) {
                    msg = 'Ya has compartido este artículo en este grupo.';
                } else if (error.response && error.response.status === 403) {
                    msg = 'No tienes permiso de Escritor en este grupo.';
                }
                
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: '<p>Este artículo ya ha sido publicado .</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
            } finally {
                this.cargandoMasArticulos = false; 
            }
        },
        cerrarModalFallback() {
            this.showFallbackModal = false;
        },
        continuarExplorando() {
            this.showFallbackModal = false;
        },
        volverAlInicio() {
            window.location.href = 'inicio';
        },

    },
    filters:{
        formatTime(minute){
            if(!minute) return "0 min";
            if(minute<1){
                return (minute*60).toFixed(1) + " seg";
            }

            if(minute> 59 ){
                return (minute * 60).toFixed(1)+" hr";
            }
            return (minute-0).toFixed(1) + " min";
        }
    }
})

//=============================== Resaltado de texto en el contenido

class ToolbarHighlight {
    static #_toolbar;
    currentElementSelected;
    constructor(element) {
        this.#init(element);
        this.canRemove = false;
    }
    /**
     * Método para inicializar la instancia
     * @param {string} element 
     * @returns 
     */
    #init(element) {
        if (ToolbarHighlight.#_toolbar) {
            return;
        } else {

            ToolbarHighlight.#_toolbar = document.querySelector(element);
            ToolbarHighlight.#_toolbar.querySelector('#comentar').addEventListener('click', handleComentSelection.bind(this));
            ToolbarHighlight.#_toolbar.querySelector('#eliminar').addEventListener('click', handleRemoveSelectionHightLight.bind(this));
            ToolbarHighlight.#_toolbar.querySelector('#eliminar_marcador').addEventListener('click', removeBookmark.bind(this));
            ToolbarHighlight.#_toolbar.querySelector('#marcar').addEventListener('click', handleSelectionHightLightHigth.bind(this,'highlighted'));
            ToolbarHighlight.#_toolbar.querySelector('#guardar').addEventListener('click', handleSelectionHightLight.bind(this,'saved'));
            const highlightDeleteButton = ToolbarHighlight.#_toolbar.querySelector('#eliminar');
            if (highlightDeleteButton) {
                highlightDeleteButton.style.display = 'none';
            }
            ToolbarHighlight.#_toolbar.querySelector('#eliminar_marcador').style.display = 'none';
        }
    }
    /**
     * Método para establecer la posición del toolbar en el DOM
     * @param {number} x 
     * @param {number} y 
     * 
     * @example instance.setPosition(100,10);
     */
    setPosition(x, y) {
        
        ToolbarHighlight.#_toolbar.style.top = y + 'px';
        ToolbarHighlight.#_toolbar.style.left = x + 'px';
        ToolbarHighlight.#_toolbar.style.display = 'block';
    }
    /**
     * Método para ocultar el toolbar del DOM
     * @example
     * instance.unDisplay();
     */
    unDisplay() {
        ToolbarHighlight.#_toolbar.style.display = 'none';
    }

    /**
     * Método para actualizar la opción de eliminar
     * @param {boolean} state 
     * @example instance.updateCanRemove(true);
     */
    updateCanRemove(state) {
        this.canRemove = state;
        const deleteButton = ToolbarHighlight.#_toolbar.querySelector('#eliminar_marcador');
        if (deleteButton) {
            deleteButton.style.display = this.canRemove ? 'block' : 'none';
        }
    }

    updateHighlightRemove(state) {
        const highlightDeleteButton = ToolbarHighlight.#_toolbar.querySelector('#eliminar');
        if (highlightDeleteButton) {
            highlightDeleteButton.style.display = state ? 'block' : 'none';
        }
    }

    get toolbar(){
        return ToolbarHighlight.#_toolbar;
    }
}

// configuracion inicial
let savedSelection;
let selectedId_bookmark;
let contenido = document.querySelector("#contenidoArticulo");
toolbarHighlight = new ToolbarHighlight('.toolbar-content');
rangy.init(contenido);
let highlightComentario = rangy.createHighlighter();

contenido.addEventListener('mouseup', handleSaveSelection.bind(this));

highlightComentario.addClassApplier(rangy.createClassApplier('highlighted_comments', {
    elementProperties: {
        id: "comentario-" + Date.now(),
        onclick: handleHighlightClick.bind(this)
    },
    normalize:false,
    onElementCreate(element){
        toolbarHighlight.currentElementSelected=element;
    }
}));

highlightComentario.addClassApplier(rangy.createClassApplier('highlighted', {
    elementProperties: {
        id: "hightlight-" + Date.now(),
        onclick: handleHighlightClick.bind(this)
    },
    normalize:false,
    onElementCreate(element){
        toolbarHighlight.currentElementSelected=element;
    }
}));

/**
 * Método para resaltar la selección actual
 * @returns devuelve un objeto de la libreria Rangy con el resaltado
 */
function highlight(txt) {
    return highlightComentario.highlightSelection(txt)[0];
}

function handleHighlightClick(e) {
    // Seguridad: solo si existe
    if (e?.preventDefault) e.preventDefault();
    if (e?.stopPropagation) e.stopPropagation();

    // Normalizar elemento (delegación friendly)
    const element = e.target?.closest?.('.highlighted[data-id], .highlighted[data-bookmark-id]');
    if (!element) {
        console.warn('Click ignorado: no es highlight válido');
        return false;
    }

    const highlightId = element.getAttribute("data-id");
    const bookmarkId = element.getAttribute("data-bookmark-id");

    if (highlightId) {
        appArticulo.highlightSelected = highlightId;
        appArticulo.selection = highlightComentario.getHighlightForElement(element);
    } 
    else if (bookmarkId) {
        appArticulo.BookSelected = bookmarkId;
        appArticulo.selection = element;
    } 
    else {
        console.error('Elemento sin ID válido:', element);
        return false;
    }

    // Posicionar menú (fallback por seguridad)
    const x = e.pageX ?? (element.getBoundingClientRect().left + window.scrollX);
    const y = e.pageY ?? (element.getBoundingClientRect().top + window.scrollY);

    if(appArticulo.primerHighlightCargado === false){
        toolbarHighlight.setPosition(x+10, y+30);
    }else{
        toolbarHighlight.setPosition(x-20, y+20);
    }

    return false;
}
/**
 * Método para guardar una seleccion
 * @param {Event} e 
 */
function handleSaveSelection(e) {
    e.preventDefault();
    let selection = rangy.getSelection();

    if (!selection.isCollapsed) {

        toolbarHighlight.setPosition(e.pageX, e.pageY);
        
        appArticulo.$nextTick(() => {
            savedSelection = rangy.saveSelection();
            appArticulo.selection = savedSelection;
            let seleText= rangy.getSelection().toString();
            appArticulo.selectedText= seleText;
        });
    } else {
        toolbarHighlight.unDisplay();
    }

    const seleccion = window.getSelection();

    if (seleccion.rangeCount > 0 && seleccion.toString().trim() !== "") {
        const range = seleccion.getRangeAt(0);
        const parrafo = range.startContainer.parentElement.closest("p");

        if (parrafo && parrafo.id) {
            const textoSeleccionado = seleccion.toString();
            appArticulo.selectedText = textoSeleccionado;
            selectedId_bookmark = parrafo.id;

            
        }
    }

    const seleccion_bookmark = window.getSelection();
    if (seleccion_bookmark.rangeCount > 0 && seleccion_bookmark.toString().trim() !== "") 
    {
        const range = seleccion_bookmark.getRangeAt(0);
        const parentElement = range.startContainer.parentElement;

        const closestElement = parentElement.closest("p, h1, h2, h3, h4, h5, h6, ol");


        if (closestElement) 
        {
            selectedId_bookmark = closestElement.id; // Guardar el ID en el estado
    
        }
    } 
    else 
    {
        this.selectedId = null;
    }
}

/**
 * Método para comentar una seleccion
 * @param {Event} e 
 */
function handleComentSelection(e) {
    e.preventDefault();
    if (savedSelection) {
        
        if (!appArticulo.showComent) {
            appArticulo.toggleComentarios();
        }else{
            appArticulo.$nextTick(() => {
                appArticulo.scrollComentarios();
            });
        }
        rangy.restoreSelection(savedSelection, false);
        let highlighted = highlight('highlighted_comments');

        appArticulo.$nextTick(() => {

            appArticulo.selection = highlighted;
            appArticulo.selectedText = getHighlightedText(highlighted);

            appArticulo.$children[0].hightlight = appArticulo.selectedText;
            highlightComentario.removeHighlights([appArticulo.selection]);
            toolbarHighlight.unDisplay();
            //window.scrollTo(0,0);
        });
        
        rangy.getSelection().removeAllRanges();
        savedSelection=undefined
    }
}
// se crea un objeto con el texto seleccionado 
/**
 * Método para crear un objeto a partir del texto resaltado
 * @param {*} highlighted 
 * @returns {HighlightedText}
 */
function getHighlightedText(highlighted) {
    let elementHighlighted = highlighted.getHighlightElements()[0];
    let serializedHightlighted = highlightComentario.serialize(highlighted);

    return {
        idHightlight: highlighted.id,
        htlr: elementHighlighted.innerHTML,
        text: elementHighlighted.innerText,
        characterRange: { ...highlighted.characterRange },
        serializedHightlighted
    };
}

/**
 * Método para manejar una selección de texto con marcadores (bookmarks) y pasar datos a Vue
 * @param {Event} e - Evento
 */
async function handleSelectionHightLight(txt, e) {
    e.preventDefault();

    const element = document.getElementById(selectedId_bookmark);

        if (!element) 
        {
            console.log("No se encontró el elemento seleccionado.");
            return;
        }

        const existingIcon = document.querySelector(".bookmark-icon");

        if (existingIcon) 
        {
            Swal.fire({
                title: 'Ya existe un marcador',
                text: "¿Deseas eliminar el marcador existente y agregar uno nuevo?",
                /* icon: 'warning',*/
                showCancelButton: true,
                confirmButtonText: 'Sí, reemplazar',
                cancelButtonText: 'Cancelar',
                allowOutsideClick: false,
                customClass: {
                    confirmButton: 'swal2-confirm-button-coral',
                    cancelButton: 'swal2-cancel-button-default'
                }
                }).then(async (result) => {
                if (result.isConfirmed) {
                    await appArticulo.eliminarIconosExistentes();
                    await appArticulo.guardadoBookMark(selectedId_bookmark);
                    toolbarHighlight.unDisplay();
                    await appArticulo.obtenerBookMarks();
                    toolbarHighlight.updateCanRemove(true);
                    await Swal.fire({
                        title: '<strong>Reemplazado</strong>',
                        html: '<p>El marcador ha sido reemplazado.</p>',
                        icon: 'success',
                        toast: true,
                        position: 'top-right',
                        showConfirmButton: false,
                        timer: 1500,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-content',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            });
            
        } 
        else 
        {
            // Si no exsite un bookmark se crea uno
            await appArticulo.guardadoBookMark(selectedId_bookmark);
            toolbarHighlight.unDisplay();
            await appArticulo.obtenerBookMarks();
            toolbarHighlight.updateCanRemove(true);
        }
} 

/**
 * Método para resaltar una selección de texto 
 * @param {Event} e 
 */
function handleSelectionHightLightHigth(txt, e) {
    e.preventDefault();

    const container = document.getElementById("contenidoArticulo");

    if (!savedSelection) return;

    rangy.restoreSelection(savedSelection, true);

    // OBTENER RANGO LIMPIO
    const rangeReal = obtenerRangoDomLimpio();
    if (!rangeReal || !seleccionEsValida(rangeReal, container)) {
        console.warn("Selección inválida, no se aplicará highlight.");
        return;
    }

    // OBTENER TEXTO NORMALIZADO
    let texto = limpiarTextoInvisible(normalizarTexto(rangeReal.toString()));
    
    if (!texto) return;

    appArticulo.selectedText = texto;

    // Restaurar markers originales (si existen)
    if (
        savedSelection.rangeInfos &&
        savedSelection.rangeInfos.length > 0
    ) {
        let selection = rangy.getSelection();
        let range = selection.getRangeAt(0);

        let preCaretRange = range.cloneRange();
        preCaretRange.selectNodeContents(container);
        preCaretRange.setEnd(range.startContainer, range.startOffset);

        let start_position = preCaretRange.toString().length;
        let textoSeleccionado = range.toString().replace(/[\n\r\t]+/g, ' ').trim();
        let end_position = start_position + textoSeleccionado.length;

        appArticulo.startMarkerId = start_position;
        appArticulo.endMarkerId = end_position;
    }

    // Aplicar highlight visual
    highlight(txt);

    toolbarHighlight.unDisplay();
    rangy.getSelection().removeAllRanges();

    // Guardar highlight en BD
    appArticulo.guardadoHighlight();

    // Recargar highlights desde BD
    appArticulo.$nextTick(() => {
        appArticulo.obtenerHighlights();
    });

    appArticulo.primerHighlightCargado = true;
}

function seleccionEsValida(range, container) {
    return container.contains(range.startContainer) && container.contains(range.endContainer);
}

function obtenerRangoDomLimpio() {
    let sel = rangy.getSelection();
    if (!sel || sel.rangeCount === 0) return null;

    let range = sel.getRangeAt(0).cloneRange();
    return range;
}

function normalizarTexto(txt) {
    return txt
        .replace(/\s+/g, " ")
        .replace(/[“”]/g, '"')
        .replace(/[‘’]/g, "'")
        .trim();
}

function limpiarTextoInvisible(txt) {
    return txt.replace(/[\u200B-\u200F\u202A-\u202E\u2060\uFEFF]/g, "");
}


/**
 * Método para remover un texto resaltado - highlight text
 * @param {Event} e 
 */
async function handleRemoveSelectionHightLight(e) {
    e.preventDefault();

    const selectedElement = appArticulo.selection;
    const highlightId = appArticulo.highlightSelected;
    const bookmarkId = appArticulo.BookSelected;
    const scrollPosition = window.scrollY;
    localStorage.setItem('scrollPosition', scrollPosition);

    try {
        if (highlightId) {
            // Elimina visualmente antes de refrescar
            if (selectedElement) {
                await highlightComentario.removeHighlights([selectedElement]);
            }

            await appArticulo.eliminarHighlight(highlightId);

            appArticulo.limpiarHighlights();

            await appArticulo.obtenerHighlights();
            appArticulo.primerHighlightCargado = true;
        }

        if (bookmarkId) {
            await appArticulo.eliminarBookMark(bookmarkId);
            await appArticulo.obtenerBookMarks();
        }

        toolbarHighlight.unDisplay();
    } catch (error) {
        console.error('Error al eliminar highlight o bookmark:', error);
    }

    return false;
}

/**
 * Método para remover una marca de bookmark
 * @param {Event} e 
 */
async function removeBookmark(e) {
    e.preventDefault();
        const existingIcon = document.querySelector(".bookmark-icon");
        if (existingIcon) 
        {
            existingIcon.parentElement.removeChild(existingIcon);
            try{
                const bookmarkId = appArticulo.bookmarkSaved[0].ID;
                const eliminado = await appArticulo.eliminarBookMark(bookmarkId);
                if (!eliminado) {
                    return error;
                }
            }catch(error){
                await Swal.fire({
                        title: '<strong>ERROR</strong>',
                        html: '<p>No se pudo eliminar el marcador</p>',
                        toast: true,
                        position: 'top-right',
                        timer: 1000, 
                        showConfirmButton: false, 
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#F1928D',
                    });
                return;
            }   
            await Swal.fire({
                title: '<strong>CORRECTO</strong>',
                html: '<p>Se eliminó el marcador</p>',
                icon: 'success',
                toast: true,
                position: 'top-right',
                timer: 1000, 
                showConfirmButton: false, 
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-text',
                },
                background: '#F1928D',
            });
            
        }
        toolbarHighlight.unDisplay();
        await appArticulo.obtenerBookMarks();
        toolbarHighlight.updateCanRemove(false);
}



function deserializeAndScroll(highlightSerialized) {
    highlightComentario.deserialize(highlightSerialized);
    let scrollToHightlightElement = toolbarHighlight.currentElementSelected;
    if (scrollToHightlightElement) {
        let hightlightSelected = highlightComentario.getHighlightForElement(scrollToHightlightElement);
        // Se obtiene la altura del navbar para ajustar el scroll
        let fixedElementHeight = document.querySelector('.nav-main').offsetHeight + 20;

        // se calcula la posición del scroll 
        let newScrollPosition = scrollToHightlightElement.getBoundingClientRect().top + window.scrollY - fixedElementHeight;

        window.scrollTo({ top: newScrollPosition, behavior: 'smooth' });
        // delay 
        setTimeout(() => {
            highlightComentario.removeHighlights([hightlightSelected]);
        }, 700)
    }
}

const btnIzq = document.getElementById('scrollIzq');
const btnDer = document.getElementById('scrollDer');

if (btnIzq) {
    btnIzq.onclick = function(){
        const scrollArticulos = document.getElementById('scrollArticulos');
        if (scrollArticulos) {
            if(window.innerWidth <= 500){
                scrollArticulos.scrollLeft -= 318;
            }else if(window.innerWidth > 500 && window.innerWidth <= 767.98){
                scrollArticulos.scrollLeft -= 365;
            }else{
                scrollArticulos.scrollLeft -= 430;
            }
        }
    }
}

if (btnDer) {
    btnDer.onclick = function(){
        const scrollArticulos = document.getElementById('scrollArticulos');
        if (scrollArticulos) {
            if(window.innerWidth <= 500){
                scrollArticulos.scrollLeft += 318;
            }else if(window.innerWidth > 500 && window.innerWidth <= 767.98){
                scrollArticulos.scrollLeft += 365;
            }else{
                scrollArticulos.scrollLeft += 430;
            }
        }
    }
}

// Progreso de lectura
let lecturaProgreso = 0; // Variable para almacenar el progreso de lectura
var tiempoScroll = -1; //Variable para controlar el tiempo de espera para ocultar el progreso de lectura

// Configuración de evento para capturar el desplazamiento
window.onscroll = function() {
    
    updateReadingProgress();

};

function getReadingProgress() {
    var contenidoArticulo = document.getElementById('contenidoArticulo');
    if (!contenidoArticulo) return;
    var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    var clientHeight = window.innerHeight || document.documentElement.clientHeight;
    const contenidoTop    = contenidoArticulo.offsetTop;
    const contenidoHeight = contenidoArticulo.offsetHeight;
    const contenidoRectTop = contenidoTop - scrollTop;
    const contenidoRectBottom = contenidoRectTop + contenidoHeight;

    const umbralHeight = clientHeight * 0.73; // 73% del viewport

    let scrolled = 0;

    const leido = contenidoRectBottom <= umbralHeight;
    const noVisible = contenidoRectTop >= umbralHeight;

    if (leido) {
        scrolled = 100;
    } else if (noVisible) {
        scrolled = 0;
    } else {
        const distanciaTotal = contenidoHeight;
        const distanciaRecorrida = clientHeight - contenidoRectTop;
        var progresoRelativo = Math.max(0, distanciaRecorrida) / distanciaTotal; 
        scrolled = Math.min(progresoRelativo * 100, 100)-1;
    }

    return Math.min(Math.max(scrolled, 0), 100);
}

// Inversa consistente con tu updateReadingProgress()
function scrollToProgress(porcentaje) {
  const contenidoArticulo = document.getElementById('contenidoArticulo');
  if (!contenidoArticulo) return;

  const clientHeight    = window.innerHeight || document.documentElement.clientHeight;
  const contenidoTop    = contenidoArticulo.offsetTop;
  const contenidoHeight = contenidoArticulo.offsetHeight;
  const umbralHeight    = clientHeight * 0.80; // 80% del viewport

  let p = Math.max(0, Math.min(porcentaje, 100));
  if (contenidoHeight <= 0) return;

  let targetScrollTop;

  if (p >= 99) {
    // Para cualquier porcentaje ≥99, usamos el umbral final
    targetScrollTop = contenidoTop + contenidoHeight - (umbralHeight * 0.9);
  } else {
    // Inversa exacta de updateReadingProgress
    targetScrollTop = ((p + 1) / 100) * contenidoHeight - clientHeight + contenidoTop;
  }

  // Limitar scroll entre inicio y final
  const maxScroll = document.documentElement.scrollHeight - clientHeight;
  targetScrollTop = Math.max(0, Math.min(targetScrollTop, maxScroll));

  window.scrollTo({ top: targetScrollTop, behavior: 'smooth' });
}



// Función para actualizar el progreso de lectura
function updateReadingProgress() {
    const readingProgress = document.getElementById('reading-progress');
    if (!readingProgress) return;
    if (tiempoScroll != -1){
        clearTimeout(tiempoScroll);
    }
    

    readingProgress.classList.remove('fade-out-progreso');
    readingProgress.classList.add('fade-in-progreso');
    tiempoScroll = window.setTimeout(scrollFinished, 2000);
    
    var scrolled = 0; // Inicializar el progreso de lectura
    scrolled = getReadingProgress();

    // Actualiza el texto del progreso de lectura
    readingProgress.innerText = Math.round(scrolled) + "%";
    
    // Almacena el progreso de lectura en la variable global
    lecturaProgreso = scrolled;
    // Timer automático removido - solo funciona el botón manual
}

function scrollFinished()
{
    const readingProgress = document.getElementById('reading-progress');
    readingProgress.classList.remove('fade-in-progreso');
    readingProgress.classList.add('fade-out-progreso');
}



// Llama a la función para registrar el progreso de lectura cada 10 segundos
setInterval(() => {
    registrarProgresoLectura(lecturaProgreso);
}, 4000);

// Función para registrar el progreso de lectura
async function registrarProgresoLectura(progreso) {
    // console.log("Registro de progreso de lectura iniciado");

    // Obtener el ID del usuario logueado desde las variables globales
    if (!window.isUserAuthenticated()) {
        console.error('Usuario no logueado');
        return; // Salir de la función si no hay usuario logueado
    }

    const idUsuarioNum = window.BLOGUI_USER_ID;

    const idArticuloNum = parseInt(idArticulo, 10);
    if (isNaN(idArticuloNum)) {
        console.error('ID de artículo no es un número válido:', idArticulo);
        return;
    }

    try {
        const post_data = {
            id_usuario: idUsuarioNum,       
            id_articulo: idArticuloNum,     
            progreso_lectura: progreso
        };

        //console.log('Datos a enviar:', post_data);
        
        // Preservar el hash de la URL si existe (para mantener #comentario-ID)
        const currentHash = window.location.hash;
        
        // Construir URL preservando parámetros de contexto
        const params = new URLSearchParams(window.location.search);
        let newUrl = `${window.location.pathname}?id=${idArticulo}&edit=false&progreso_lectura=${progreso.toFixed(2)}`;
        
        // Preservar contexto si existe
        if(params.get('contexto'))
        {
            newUrl += `&contexto=${encodeURIComponent(params.get('contexto'))}`;
        }
        if(params.get('autor_id'))
        {
            newUrl += `&autor_id=${encodeURIComponent(params.get('autor_id'))}`;
        }
        if(params.get('categoria_id'))
        {
            newUrl += `&categoria_id=${encodeURIComponent(params.get('categoria_id'))}`;
        }
        if(params.get('tag'))
        {
            newUrl += `&tag=${encodeURIComponent(params.get('tag'))}`;
        }
        
        newUrl += currentHash;
        window.history.replaceState(null, '', newUrl);



        // Realizar la solicitud POST al servidor
        let response = await axios.post(`${global_apiserver}/public/blogui/registrar_progreso_lectura`, post_data);

        //console.log('Respuesta del servidor:', response);

        if (response.data.response === 'success') {
            //console.log("Progreso de lectura guardado correctamente");
            if (progreso > 80) {
                await actualizarEstadoLeido(idUsuarioNum, idArticuloNum, progreso);
            }
        } else {
            //console.error('Error al guardar el progreso de lectura:', response.data.message || 'No se pudo guardar el progreso de lectura. Intenta nuevamente.');
        }
    } catch (err) {
        console.error('Error al realizar la solicitud:', err);
        if (err.response) {
            console.error('Error del servidor:', err.response.data);
        } else {
            console.error('Error de conexión: No se pudo establecer conexión con el servidor. Verifica tu red e intenta nuevamente.');
        }
    }
}

const scrollDerElement = document.getElementById('scrollDer');
if(scrollDerElement) {
    scrollDerElement.addEventListener('click', function() {
        const container = document.getElementById('scrollArticulos');
        if(container) {
            const cardWidth = container.querySelector('.card-masblogs').offsetWidth;
            const gap = 20;
            const scrollAmount = (cardWidth + gap) * 2;
            if (container.scrollLeft + container.clientWidth + scrollAmount >= container.scrollWidth) {
                container.scrollLeft = 0;
            } else {
                container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }
    });
}

const scrollIzqElement = document.getElementById('scrollIzq');
if(scrollIzqElement) {
    scrollIzqElement.addEventListener('click', function() {
        const container = document.getElementById('scrollArticulos');
        if(container) {
            const cardWidth = container.querySelector('.card-masblogs').offsetWidth;
            const gap = 20;
            const scrollAmount = (cardWidth + gap) * 2;
            if (container.scrollLeft - scrollAmount <= 0) {
                container.scrollLeft = container.scrollWidth - container.clientWidth;
            } else {
                container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            }
        }
    });
}

async function actualizarEstadoLeido(idUsuario, idArticulo, progreso) {
    try {
        const patch_data = {
            id_usuario: idUsuario,
            id_articulo: idArticulo,
            progreso_lectura: progreso
        };

        let response = await axios.patch(`${global_apiserver}/public/blogui/actualizar_estado_leido/`, patch_data);

        if (response.data.response === 'success') {
            //console.log("Estado leído actualizado correctamente");
        } else {
            //console.error('Error al actualizar estado leído:', response.data.message);
        }
    } catch (err) {
        if (err.response && err.response.status === 400) {
            //console.log('El progreso aún no supera el 80% o el registro no existe');
        } else {
            console.error('Error al actualizar estado leído:', err);
        }
    }
}
