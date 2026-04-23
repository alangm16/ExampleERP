// Configura el token global para todas las peticiones Axios
axios.defaults.headers.common['token'] = global_token;

// Helper para validar si se puede gestionar privilegios desde el modal de gestión
const canManagePrivilege = (vm, miembro) => {
    if (!vm || !vm.canEditSelectedGroup || !miembro) {
        return false;
    }
    const estadoRaw = typeof miembro?.estado === 'string'
        ? miembro.estado
        : (typeof miembro?.ESTADO === 'string' ? miembro.ESTADO : '');
    const estado = estadoRaw.toLowerCase();
    if (estado !== 'aceptado') {
        return false;
    }
    const memberId = vm.normalizeMemberId ? vm.normalizeMemberId(miembro) : null;
    if (!memberId || Number(memberId) === Number(vm.currentUserId || 0)) {
        return false;
    }
    if (typeof vm.esMiembroCreador === 'function' && vm.esMiembroCreador(miembro)) {
        return false;
    }
    return true;
};

// Controlador Vue del módulo "Grupos de lectura"
let appGruposLectura = new Vue({
    el: '#vue-grupos-lectura',
    data: {
        // Servidores base inyectados por la vista PHP
        global_apiserver: window.global_apiserver || '/api',
        global_reposerver: window.global_reposerver || '',
        // Pestañas definidas en la vista; aquí sólo estado
        tabs: [
            { label: 'Para ti', active: true },
            { label: 'Mis grupos', active: false },
            { label: 'Categorías', active: false }
        ],
        // Identificador del usuario autenticado (inyectado vía globals)
        currentUserId: typeof window !== 'undefined' ? window.BLOGUI_USER_ID || null : null,
        showModal: false,
        showEditGroupModal: false,
        groupOptionsMenuOpen: false,
        // Estado del modal y formulario de creación
        bannerName: '',
        bannerFile: null,
        bannerPreviewUrl: '',
        bannerPreviewIsBlob: false,
        createGroupBannerPreviewError: false,
        createGroupLoading: false,
        editGroupLoading: false,
        editGroupSaving: false,
        joinGroupLoading: {},
        createGroupForm: {
            name: '',
            description: '',
            privacy: '',
            category: '',
            privileges: ''
        },
        editGroupForm: {
            id: null,
            name: '',
            description: '',
            bannerUrl: '',
            privacy: '',
            category: '',
            privileges: ''
        },
        editGroupOriginal: null,
        editGroupError: '',
        editGroupBannerPreviewError: false,
        editBannerName: '',
        editBannerFile: null,
        editBannerPreviewUrl: '',
        editBannerPreviewIsBlob: false,
        editBannerOriginalUrl: '',
        editBannerOriginalValue: '',
        // Opciones de negocio (valores esperados por el backend)
        privacyOptions: [
            { value: 'publico', label: 'Público' },
            { value: 'privado', label: 'Privado' }
        ],
        categoryOptions: [],
        categorias: [],
        categoriasLoading: false,
        categoriasError: '',
        categoriasLoaded: false,
        categoriasSkeletonCount: 8,
        privilegeOptions: [ 
            { value: 'Lector', label: 'Lector - Solo puede leer publicaciones' },
            { value: 'Comentador', label: 'Comentador - Puede leer y comentar' },
            { value: 'Escritor', label: 'Escritor - Puede leer, comentar y crear publicaciones' }
        ],
        privilegeOptionsStatic: ['Lector', 'Comentador', 'Escritor'],
        // Estado para la pestaña "Mis grupos"
        misGrupos: [],
        misGruposLoading: false,
        misGruposError: '',
        misGruposLoaded: false,
        misGruposCancelToken: null,
        misGruposDebounce: null,
        todosGrupos: [],
        todosGruposLoading: false,
        todosGruposError: '',
        todosGruposLoaded: false,
        todosGruposCancelToken: null,
        todosGruposDebounce: null,
        grupoSeleccionado: null,
        categoriaSeleccionada: null,
        modalMiembrosVisible: false,
        miembrosGrupo: [],
        miembrosAceptados: [],
        miembrosPendientes: [],
        miembrosModalLoading: false,
        miembrosModalError: '',
        miembrosModalTab: 'miembros',
        miembrosActionLoading: {},
        gestionMiembrosModalVisible: false,
        gestionMiembrosLoading: false,
        gestionMiembrosError: '',
        gestionMiembrosLista: [],
        gestionMiembrosLoaded: false,
        gestionMiembrosActionLoading: {},
        gestionMiembrosPrivilegeLoading: {},
        gestionMiembrosRoleMenuOpen: {},
        gestionMiembrosPrivilegeMenuOpen: {},
        gestionMiembrosRoleDirection: {},
        gestionMiembrosPrivilegeDirection: {},
        gestionMiembrosExpanded: {},
        terminoBusqueda:'',
        publicacionesGrupo: [],
        publicacionesGrupoLoading: false,
        publicacionesGrupoError: '',
        misGruposError: '',
        misGruposLoaded: false,
        feedGlobal: [],       
        feedGlobalLoading: false,
        feedGlobalError: '',
        modalSharesVisible: false,
        modalSharesList: [],
        modalSharesLoading: false,
        misGruposCancelToken: null,
        deleteGroupModalVisible: false,
        deleteGroupModalLoading: false,
        eliminarGrupoError: "",
    },
    computed: {
        // Pestaña activa (devuelve etiqueta)
        activeTab() {
            const active = this.tabs.find(tab => tab.active);
            return active ? active.label : this.tabs[0].label;
        },
        // Usuario autenticado
        isAuthenticated() {
            return Boolean(this.currentUserId);
        },
        isTodosGruposActive() {
            return this.activeTab === 'Para ti';
        },
        // Pestaña lógica para el contenido de "Mis grupos"
        isMisGruposActive() {
            return this.activeTab === 'Mis grupos';
        },
        isCategoriasActive() {
            return this.activeTab === 'Categorías';
        },
        isCategoriaSelected() {
            return this.categoriaSeleccionada !== null;
        },
        categoriasFiltradas() {
            if (!Array.isArray(this.categorias)) {
                return [];
            }
            const termino = (this.terminoBusqueda || '').toLowerCase().trim();
            if (!termino) {
                return this.categorias;
            }
            return this.categorias.filter(cat => {
                const nombre = (cat.nombre || '').toLowerCase();
                return nombre.includes(termino);
            });
        },
        gruposPorCategoria() {
            if (!this.categoriaSeleccionada || !Array.isArray(this.todosGrupos)) {
                return [];
            }
            const categoriaId = Number(this.categoriaSeleccionada.id || 0);
            return this.todosGrupos.filter(grupo => {
                const grupoCategoriaId = Number(grupo.id_categoria || grupo.ID_CATEGORIA || 0);
                return grupoCategoriaId === categoriaId;
            });
        },
        gruposPorCategoriaFiltrados() {
            const grupos = Array.isArray(this.gruposPorCategoria) ? this.gruposPorCategoria : [];
            if (!this.isCategoriaSelected) {
                return grupos;
            }
            const termino = (this.terminoBusqueda || '').toLowerCase().trim();
            if (!termino) {
                return grupos;
            }
            return grupos.filter(grupo => {
                const nombre = (grupo.nombre_grupo || '').toLowerCase();
                const descripcion = (grupo.descripcion || '').toLowerCase();
                return nombre.includes(termino) || descripcion.includes(termino);
            });
        },
        isBusquedaGruposCategoriaActiva() {
            if (!this.isCategoriaSelected) {
                return false;
            }
            const termino = (this.terminoBusqueda || '').trim();
            return termino.length > 0;
        },
        selectedGroupBannerStyle() {
            if (!this.grupoSeleccionado) {
                return {
                    background: 'linear-gradient(135deg, rgba(25, 40, 221, 0.35), rgba(245, 125, 118, 0.6))'
                };
            }
            const bannerUrl = this.resolveBannerUrl(this.grupoSeleccionado.banner_url);
            if (bannerUrl) {
                return {
                    backgroundImage: `linear-gradient(rgba(13, 16, 24, 0.4), rgba(13, 16, 24, 0.7)), url("${bannerUrl}")`,
                    backgroundSize: 'cover',
                    backgroundPosition: 'center'
                };
            }
            return {
                background: 'linear-gradient(135deg, rgba(25, 40, 221, 0.35), rgba(245, 125, 118, 0.6))'
            };
        },
        formattedSelectedGroupMembers() {
            if (!this.grupoSeleccionado) {
                return '';
            }
            return this.formatMembers(this.grupoSeleccionado.num_miembros);
        },
        canManageSolicitudes() {
            const currentId = Number(this.currentUserId || 0);
            if (!currentId) {
                return false;
            }

            const flagList = [
                this.grupoSeleccionado?.es_admin_actual,
                this.grupoSeleccionado?.soy_admin,
                this.grupoSeleccionado?.es_admin,
                this.grupoSeleccionado?.es_creador
            ];
            if (flagList.some(flag => flag === true || flag === 1 || flag === '1')) {
                return true;
            }

            const rolActual = typeof this.grupoSeleccionado?.rol_usuario_actual === 'string'
                ? this.grupoSeleccionado.rol_usuario_actual.toLowerCase()
                : '';
            if (rolActual === 'admin' || rolActual === 'administrador') {
                return true;
            }

            if (!Array.isArray(this.miembrosGrupo)) {
                return false;
            }
            const membership = this.miembrosGrupo.find(miembro => Number(miembro?.id_usuario || 0) === currentId);
            if (!membership) {
                return false;
            }
            const estado = typeof membership.estado === 'string' ? membership.estado.toLowerCase() : '';
            if (estado !== 'aceptado') {
                return false;
            }
            const rol = typeof membership.rol === 'string' ? membership.rol.toLowerCase() : '';
            return rol === 'admin' || rol === 'administrador';
        },
        mostrarMiembrosTabs() {
            return this.miembrosPendientes.length > 0 || this.canManageSolicitudes;
        },
        currentUserIsGroupCreator() {
            if (!this.grupoSeleccionado) {
                return false;
            }
            const currentId = Number(this.currentUserId || 0);
            if (!currentId) {
                return false;
            }
            const creatorCandidates = [
                this.grupoSeleccionado?.id_creador,
                this.grupoSeleccionado?.creador_id,
                this.grupoSeleccionado?.id_usuario_creador
            ].map(value => Number(value || 0));
            return creatorCandidates.some(value => value === currentId);
        },
        canEditSelectedGroup() {
            if (!this.grupoSeleccionado || !this.isAuthenticated) {
                return false;
            }

            const currentId = Number(this.currentUserId || 0);
            if (!currentId) {
                return false;
            }

            const rolActual = typeof this.grupoSeleccionado?.rol_usuario_actual === 'string'
                ? this.grupoSeleccionado.rol_usuario_actual.toLowerCase()
                : '';
            if (['admin', 'administrador'].includes(rolActual)) {
                return true;
            }

            const adminFlags = [
                this.grupoSeleccionado?.es_admin_actual,
                this.grupoSeleccionado?.es_admin,
                this.grupoSeleccionado?.soy_admin
            ];
            if (adminFlags.some(flag => flag === true || flag === 1 || flag === '1')) {
                return true;
            }

            const creatorCandidates = [
                this.grupoSeleccionado?.id_creador,
                this.grupoSeleccionado?.creador_id,
                this.grupoSeleccionado?.id_usuario_creador
            ].map(value => Number(value || 0));
            return creatorCandidates.some(value => value === currentId);
        },
        isEditGroupDirty() {
            if (!this.showEditGroupModal || !this.editGroupOriginal) {
                return false;
            }
            const current = this.normalizeEditGroupPayload(this.editGroupForm);
            const original = this.normalizeEditGroupPayload(this.editGroupOriginal);
            const baseChanged = Object.keys(original).some(key => original[key] !== current[key]);
            if (baseChanged) {
                return true;
            }
            if (this.editBannerFile) {
                return true;
            }
            const originalBanner = (this.editBannerOriginalValue || '').trim();
            const currentBanner = current.bannerUrl;
            return originalBanner !== currentBanner;
        },
        createGroupBannerPreview() {
            return this.bannerPreviewUrl || null;
        },
        editGroupBannerPreview() {
            if (this.editBannerPreviewUrl) {
                return this.editBannerPreviewUrl;
            }
            const bannerFromForm = this.editGroupForm && this.editGroupForm.bannerUrl
                ? this.editGroupForm.bannerUrl
                : '';
            if (bannerFromForm) {
                return this.resolveBannerUrl(bannerFromForm);
            }
            if (this.editBannerOriginalUrl) {
                return this.editBannerOriginalUrl;
            }
            return null;
        },
        solicitudesPendientesParaAdmin() {
            if (!this.grupoSeleccionado) {
                return null;
            }

            const esAdmin = this.canManageSolicitudes;
            const esPrivado = this.grupoSeleccionado.privacidad === 'privado';
            const numPendientes = Number(this.grupoSeleccionado.num_pendientes || 0);

            if (esAdmin && esPrivado && numPendientes > 0) {
                return {
                    count: numPendientes,
                    texto: numPendientes === 1 ? '1 solicitud pendiente' : `${numPendientes} solicitudes pendientes`
                };
            }

            return null;
        },
        gruposParaTiFiltrados() {
            if (!this.terminoBusqueda || this.terminoBusqueda.trim() === '') {
                return this.todosGrupos;
            }
            const busqueda = this.terminoBusqueda.toLowerCase().trim();
            return this.todosGrupos.filter(grupo => {
                const nombre = (grupo.nombre_grupo || '').toLowerCase();
                const desc = (grupo.descripcion || '').toLowerCase();
                return nombre.includes(busqueda) || desc.includes(busqueda);
            });
        },

        misGruposFiltrados() {
            if (!this.terminoBusqueda || this.terminoBusqueda.trim() === '') {
                return this.misGrupos;
            }
            const busqueda = this.terminoBusqueda.toLowerCase().trim();
            return this.misGrupos.filter(grupo => {
                const nombre = (grupo.nombre_grupo || '').toLowerCase();
                const desc = (grupo.descripcion || '').toLowerCase();
                return nombre.includes(busqueda) || desc.includes(busqueda);
            });
        },
        selectedGroupLeaveButtonText() {
            if (!this.grupoSeleccionado) {
                return 'Abandonar grupo';
            }
            const estado = typeof this.grupoSeleccionado.estado_miembro_actual === 'string'
                ? this.grupoSeleccionado.estado_miembro_actual.trim().toLowerCase()
                : '';
            if (estado === 'pendiente') {
                return 'Cancelar solicitud';
            }
            if (estado === 'aceptado') {
                return 'Salir del grupo';
            }
            return 'Unirse al grupo';
        },
        selectedGroupLeaveButtonVisible() {
            if (!this.grupoSeleccionado || !this.isAuthenticated) {
                return false;
            }
            const estado = typeof this.grupoSeleccionado.estado_miembro_actual === 'string'
                ? this.grupoSeleccionado.estado_miembro_actual.trim().toLowerCase()
                : '';
            return estado === 'aceptado' || estado === 'pendiente';
        },
        selectedGroupLeaveButtonDisabled() {
            if (!this.grupoSeleccionado) {
                return false;
            }
            const idGrupo = Number(this.grupoSeleccionado.id_grupo || 0);
            return Boolean(this.joinGroupLoading[idGrupo]);
        },
        selectedGroupJoinButtonVisible() {
            if (!this.grupoSeleccionado || !this.isAuthenticated) {
                return false;
            }
            const estado = typeof this.grupoSeleccionado.estado_miembro_actual === 'string'
                ? this.grupoSeleccionado.estado_miembro_actual.trim().toLowerCase()
                : '';
            return !estado || estado === '';
        },
        selectedGroupCanCreatePost() {
            if (!this.grupoSeleccionado || !this.isAuthenticated) return false;

            const currentId = Number(this.currentUserId || 0);
            const creatorCandidates = [
                this.grupoSeleccionado.id_creador,
                this.grupoSeleccionado.creador_id,
                this.grupoSeleccionado.id_usuario_creador
            ].map(v => Number(v || 0));
            
            if (creatorCandidates.includes(currentId)) return true;
            const rol = (this.grupoSeleccionado.rol_usuario_actual || '').toLowerCase();
            if (['admin', 'administrador', 'creador'].includes(rol)) return true;
            if (this.grupoSeleccionado.es_admin_actual || this.grupoSeleccionado.soy_admin) return true;
            const estado = (this.grupoSeleccionado.estado_miembro_actual || '').toLowerCase();
            
            if (estado === 'aceptado') {
                const rawPrivilegio = this.grupoSeleccionado.privilegio_usuario_actual;
                const privilegio = (rawPrivilegio || 'lector').toLowerCase().trim();
                console.log('Verificando permiso Escritor:', {
                    grupo: this.grupoSeleccionado.nombre_grupo,
                    rol: rol,
                    privilegio_recibido: rawPrivilegio,
                    es_escritor: privilegio === 'escritor'
                });


                return privilegio === 'escritor';
            }

            return false;
        },
    miPrivilegioActual() {
    if (!this.grupoSeleccionado || !this.isAuthenticated) return null;

    if (this.canManageSolicitudes || this.currentUserIsGroupCreator) {
        return 'Escritor';
    }

    const priv = this.grupoSeleccionado.privilegio_usuario_actual;
    return priv ? priv : 'Lector';
   },

    puedoComentar() {
    if (!this.grupoSeleccionado || !this.isAuthenticated) return false;

    if (this.canManageSolicitudes || this.currentUserIsGroupCreator) {
        return true;
    }

    const priv = this.miPrivilegioActual;
    if (!priv) return false;
    
    const privNormalizado = String(priv).toLowerCase().trim();
    return privNormalizado === 'comentador' || privNormalizado === 'escritor';
      },
        misGruposParaCompartir() {
            if (!this.misGrupos || !this.misGrupos.length) return [];

            return this.misGrupos.filter(grupo => {
                const rol = (grupo.rol_usuario_actual || '').toLowerCase();
                if (['admin', 'administrador', 'creador'].includes(rol)) return true;
                if (grupo.es_admin_actual || grupo.soy_admin) return true;
                const priv = (grupo.privilegio_usuario_actual || '').toLowerCase().trim();

                return priv === 'escritor';
            });
        },
    },
    created() {
        // Fallback defensivo: si por algún motivo Vue no registra el método, lo definimos aquí
        if (typeof this.puedeGestionarPrivilegio !== 'function') {
            this.puedeGestionarPrivilegio = miembro => canManagePrivilege(this, miembro);
        }
    },
mounted() {
        // 1. Inicializar sesión
        this.initializeSessionData();
        if (typeof window !== 'undefined' && typeof window.waitForBloguiSession === 'function') {
            window.waitForBloguiSession(() => {
                this.initializeSessionData();
            });
        }

        // 2. Cargar categorías
        this.fetchCategories();

        // 3. --- LÓGICA INTELIGENTE Y LIMPIEZA ---
        const urlParams = new URLSearchParams(window.location.search);
        const idGrupo = urlParams.get('id');
        const idAdmin = urlParams.get('admin_id');
        const idGrupoDesdeUrl = idGrupo || idAdmin;
        
        // A) DETECTAR PESTAÑA "MIS GRUPOS"
        const tabParam = urlParams.get('tab');
        if (tabParam === 'mis_grupos') {
            this.selectTab('Mis grupos');
        } else {
            if (this.isTodosGruposActive) {
                this.scheduleTodosGruposFetch();
            } else if (this.isMisGruposActive) {
                this.scheduleMisGruposFetch();
            }
        }

        // B) ABRIR GRUPO, MODAL Y LUEGO LIMPIAR EL LINK
        if (idGrupoDesdeUrl) {
            this.cargarGrupoPorId(idGrupoDesdeUrl).then(() => {
                
                const verSolicitudes = urlParams.get('ver_solicitudes');
                
                if (verSolicitudes == '1' || verSolicitudes == 'true') {
                    this.$nextTick(() => {
                        // 1. Abrimos el modal
                        this.verSolicitudesGrupo();

                        // 2. --- FIX: LIMPIEZA DE URL ---
                        // Esto elimina los parámetros de la barra de direcciones visualmente
                        // sin recargar la página. Así, si das F5, ya no estarán.
                        const newUrl = new URL(window.location.href);
                        newUrl.searchParams.delete('ver_solicitudes');
                        newUrl.searchParams.delete('tab');
                        newUrl.searchParams.delete('admin_id'); 
                        
                        // Esto actualiza la barra del navegador
                        window.history.replaceState({}, document.title, newUrl.toString());
                        // --------------------------------
                    });
                } else if (tabParam === 'mis_grupos') {
                    // Si solo venía por "mis_grupos" (sin modal), también limpiamos para que se vea bonito
                    const newUrl = new URL(window.location.href);
                    newUrl.searchParams.delete('tab');
                    window.history.replaceState({}, document.title, newUrl.toString());
                }
            });
        }

        if (typeof document !== 'undefined') {
            document.addEventListener('click', this.handleOutsideGroupOptionsClick);
        }
    },
    watch: {
        // Maneja scroll del body al abrir/cerrar modal
        showModal() {
            this.updateBodyScrollLock();
            if (this.showModal) {
                this.closeGroupOptionsMenu();
            }
        },
        showEditGroupModal(newValue) {
            this.updateBodyScrollLock();
            if (newValue) {
                this.closeGroupOptionsMenu();
            }
            if (!newValue) {
                this.editGroupError = '';
            }
        },
        activeTab(newTab) {
            if (newTab === 'Mis grupos') {
                this.scheduleMisGruposFetch();
                this.categoriaSeleccionada = null;
            } else if (newTab === 'Para ti') {
                this.scheduleTodosGruposFetch();
                this.categoriaSeleccionada = null;
            } else if (newTab === 'Categorías') {
                this.fetchCategories();
                this.categoriaSeleccionada = null;
            }
        },
        modalMiembrosVisible() {
            this.updateBodyScrollLock();
            if (this.modalMiembrosVisible) {
                this.closeGroupOptionsMenu();
            }
        },
        gestionMiembrosModalVisible(newValue) {
            this.updateBodyScrollLock();
            if (newValue) {
                this.closeGroupOptionsMenu();
                this.$nextTick(() => {
                    const modal = this.$refs && this.$refs.gestionMiembrosModal;
                    if (modal && typeof modal.focus === 'function') {
                        try {
                            modal.focus({ preventScroll: true });
                        } catch (_focusError) {
                            modal.focus();
                        }
                    }
                });
            } else {
                this.gestionMiembrosError = '';
                this.gestionMiembrosActionLoading = {};
                this.gestionMiembrosExpanded = {};
            }
        },
        grupoSeleccionado() {
            this.closeGroupOptionsMenu();
            this.gestionMiembrosLista = [];
            this.gestionMiembrosLoaded = false;
            if (this.gestionMiembrosModalVisible) {
                this.closeGestionMiembrosModal();
            }
        },
        'editGroupForm.bannerUrl'(newVal) {
            this.editGroupBannerPreviewError = false;
            if (!this.editBannerPreviewIsBlob) {
                this.editBannerPreviewUrl = newVal ? (this.resolveBannerUrl(newVal) || '') : '';
            }
        }
    },
    methods: {
        onCreateGroupPost() {
            if (!this.grupoSeleccionado || !this.isAuthenticated) {
                return;
            }
            const idGrupo = Number(this.grupoSeleccionado.id_grupo || 0);
            if (!idGrupo) {
                return;
            }
            // Usar ruta relativa al front controller para respetar el ambiente (dev, carpeta, etc.)
            const url = `crear-articulo?id_grupo=${encodeURIComponent(idGrupo)}`;
            window.location.href = url;
        },
        scrollToGruposTop(delay = 0) {
            if (typeof window === 'undefined' || typeof document === 'undefined') {
            return;
        }

            const doScroll = () => {
            const mainContainer = this.$el || document.getElementById('vue-grupos-lectura');
            if (!mainContainer) return;
            if (mainContainer.scrollHeight > mainContainer.clientHeight) {
            mainContainer.scrollTop = 0;
            return; 
        }
            const rect = mainContainer.getBoundingClientRect();
            const offset = 16; 
            const topTarget = Math.max(0, window.pageYOffset + rect.top - offset);

            window.scrollTo({
                top: topTarget,
                behavior: 'auto'
            });
        };

           if (delay > 0) {
            setTimeout(doScroll, delay);
            } else {
            doScroll();
            }
        },
        // Lee variables globales para establecer el usuario actual
        initializeSessionData() {
            if (typeof window === 'undefined') {
                return;
            }
            this.currentUserId = window.BLOGUI_USER_ID || null;
        },
                async cargarGrupoPorId(idGrupo) {
                    this.todosGruposLoading = true; 
                    try {
                        const response = await axios.get(
                            `${this.global_apiserver}/public/blogui/grupos/${idGrupo}`,
                            { params: { id_usuario: this.currentUserId } }
                        );
                        const grupo = response?.data?.data;
                        if (!grupo) {
                            throw new Error('Grupo no encontrado.');
                        }
                        
                        this.grupoSeleccionado = grupo;
                        
                        this.fetchPublicacionesGrupo(Number(idGrupo));
                        
                        this.$nextTick(() => {
                            this.scrollToGruposTop(0);
                            this.scrollToGruposTop(80);
                        });
                        
                    } catch (error) {
                        const message = error?.response?.data?.message || 'No se pudo cargar la información del grupo.';
                        this.todosGruposError = message; 
                        this.showToast({
                            icon: 'error',
                            title: 'Error al cargar grupo',
                            html: message,
                            background: '#F1928D'
                        });
                    } finally {
                        this.todosGruposLoading = false;
                    }
                },
        // Obtiene categorías desde el backend para la sección y formularios
        async fetchCategories(force = false) {
            if (this.categoriasLoading) {
                return;
            }
            if (this.categoriasLoaded && !force) {
                return;
            }

            this.categoriasLoading = true;
            this.categoriasError = '';

            try {
                const [categoriesResponse, gruposResponse] = await Promise.all([
                    axios.get(`${this.global_apiserver}/public/blogui/categorias/getAll`),
                    axios.get(`${this.global_apiserver}/public/blogui/grupos/obtener-grupos`, {
                        params: { miembro_id: this.currentUserId }
                    })
                ]);

                const categories = Array.isArray(categoriesResponse?.data?.data) ? categoriesResponse.data.data : [];
                const grupos = Array.isArray(gruposResponse?.data?.data) ? gruposResponse.data.data : [];

                const categoriasConGrupos = new Set();
                grupos.forEach(grupo => {
                    const categoriaId = grupo.id_categoria || grupo.ID_CATEGORIA;
                    if (categoriaId && categoriaId !== null && categoriaId !== undefined) {
                        categoriasConGrupos.add(Number(categoriaId));
                    }
                });

                const categoriasFiltradas = categories.filter(cat => categoriasConGrupos.has(Number(cat.ID)));

                const categoriasSinOtros = categories.filter(cat => cat.NOMBRE !== 'Otros');
                const categoriaOtros = categories.find(cat => cat.NOMBRE === 'Otros');
                
                this.categoryOptions = categoriasSinOtros.map(cat => ({
                    value: cat.ID,
                    label: cat.NOMBRE
                }));
                
                if (categoriaOtros) {
                    this.categoryOptions.push({
                        value: categoriaOtros.ID,
                        label: categoriaOtros.NOMBRE
                    });
                }

                this.categorias = categoriasFiltradas.map(cat => {
                    const nombre = cat.NOMBRE || '';
                    const imagenUrl = cat.IMAGEN_URL ? this.resolveBannerUrl(cat.IMAGEN_URL) : null;

                    return {
                        id: cat.ID,
                        nombre,
                        imagenUrl,
                        inicial: nombre ? nombre.charAt(0).toUpperCase() : '?'
                    };
                });

                this.categoriasLoaded = true;
            } catch (error) {
                this.categoryOptions = [];
                this.categorias = [];
                this.categoriasError = error?.response?.data?.message || 'No se pudieron cargar las categorías.';

                this.showToast({
                    icon: 'error',
                    title: 'No se pudieron cargar las categorías.',
                    background: '#F1928D'
                });
            } finally {
                this.categoriasLoading = false;
            }
        },
        // Programa la carga de "Para ti" con debounce
        scheduleTodosGruposFetch(force = false) {
            if (!this.isTodosGruposActive) {
                return;
            }
            if (this.todosGruposDebounce) {
                clearTimeout(this.todosGruposDebounce);
            }
            this.todosGruposDebounce = setTimeout(() => {
                this.fetchTodosGrupos(force);
            }, 160);
        },
        // Programa la carga de "Mis grupos" con un pequeño debounce
        scheduleMisGruposFetch(force = false) {
            if (!this.isMisGruposActive) {
                return;
            }
            if (this.misGruposDebounce) {
                clearTimeout(this.misGruposDebounce);
            }
            this.misGruposDebounce = setTimeout(() => {
                this.fetchMisGrupos(force);
            }, 160);
        },
        handleCategoryImageError(categoria) {
            if (!categoria) {
                return;
            }
            this.$set(categoria, 'imagenUrl', null);
        },

        // Obtiene los grupos creados por el usuario autenticado
        async fetchMisGrupos(force = false) {
            this.misGruposDebounce = null;
            if (!this.isAuthenticated) {
                this.misGrupos = [];
                this.misGruposError = 'Debes iniciar sesión para ver tus grupos.';
                this.misGruposLoaded = true;
                return;
            }

            if (force) {
                this.misGruposLoaded = false;
            }

            if (this.misGruposLoaded && !force) {
                return;
            }

            if (this.misGruposCancelToken) {
                this.misGruposCancelToken.cancel('cancelled');
                this.misGruposCancelToken = null;
            }

            const CancelToken = axios.CancelToken;
            const source = CancelToken && CancelToken.source ? CancelToken.source() : null;
            if (source) {
                this.misGruposCancelToken = source;
            }

            this.misGruposLoading = true;
            this.misGruposError = '';

            try {
                const requestConfig = {
                    params: { miembro_id: this.currentUserId,
                    filtrar_por_miembro: true    
                     }
                };

                if (source) {
                    requestConfig.cancelToken = source.token;
                }

                const response = await axios.get(
                    `${this.global_apiserver}/public/blogui/grupos/obtener-grupos`,
                    requestConfig
                );

                this.misGrupos = Array.isArray(response?.data?.data) ? response.data.data : [];
                this.misGruposLoaded = true;
                this.fetchFeedGlobal();
            } catch (error) {
                if (axios.isCancel && axios.isCancel(error)) {
                    return;
                }
                this.misGruposError = error?.response?.data?.message || 'Ocurrió un error al cargar tus grupos.';
                this.misGruposLoaded = false;
            } finally {
                if (source && this.misGruposCancelToken === source) {
                    this.misGruposCancelToken = null;
                }
                this.misGruposLoading = false;
            }
        },
        // Obtiene todos los grupos disponibles
        async fetchTodosGrupos(force = false) {
            this.todosGruposDebounce = null;

            if (force) {
                this.todosGruposLoaded = false;
            }

            if (this.todosGruposLoaded && !force) {
                return;
            }

            if (this.todosGruposCancelToken) {
                this.todosGruposCancelToken.cancel('cancelled');
                this.todosGruposCancelToken = null;
            }

            const CancelToken = axios.CancelToken;
            const source = CancelToken && CancelToken.source ? CancelToken.source() : null;
            if (source) {
                this.todosGruposCancelToken = source;
            }

            this.todosGruposLoading = true;
            this.todosGruposError = '';

try {

            const config = {
                params: { miembro_id: this.currentUserId }
            };
            if (source) {
                config.cancelToken = source.token;
            }
            
            const response = await axios.get(
                `${this.global_apiserver}/public/blogui/grupos/obtener-grupos`,
                config
            );

            this.todosGrupos = Array.isArray(response?.data?.data) ? response.data.data : [];
            this.todosGruposLoaded = true;
        } catch (error) {
            if (axios.isCancel && axios.isCancel(error)) {
                return;
            }
            this.todosGruposError = error?.response?.data?.message || 'Error al cargar los grupos recomendados.';
            this.todosGruposLoaded = false;
        } finally {
            if (source && this.todosGruposCancelToken === source) {
                this.todosGruposCancelToken = null;
            }
            this.todosGruposLoading = false;
        }
    },
        // Cambia la pestaña activa (interacción con los botones de la vista)
        selectTab(selectedTab) {
            const label = typeof selectedTab === 'string' ? selectedTab : selectedTab.label;

            if (this.grupoSeleccionado || this.modalMiembrosVisible) {
                this.resetGroupDetailForTabChange();
            }

            this.tabs.forEach(tab => {
                tab.active = tab.label === label;
            });

            if (label === 'Mis grupos') {
                this.scheduleMisGruposFetch();
                this.categoriaSeleccionada = null;
            } else if (label === 'Para ti') {
                this.scheduleTodosGruposFetch();
                this.categoriaSeleccionada = null;
            } else if (label === 'Categorías') {
                this.fetchCategories();
                this.categoriaSeleccionada = null;
            }

            if (label !== 'Mis grupos' && this.misGruposCancelToken) {
                this.misGruposCancelToken.cancel('tab-changed');
                this.misGruposCancelToken = null;
                this.misGruposLoading = false;
            }

            if (label !== 'Para ti' && this.todosGruposCancelToken) {
                this.todosGruposCancelToken.cancel('tab-changed');
                this.todosGruposCancelToken = null;
                this.todosGruposLoading = false;
            }

            // --- ¡MAGIA! ESTO LIMPIA LA URL AL CAMBIAR DE PESTAÑA ---
            // Quita todos los ?id=... &ver_solicitudes=... etc. y deja solo la ruta limpia
            const cleanUrl = window.location.pathname; 
            window.history.pushState({}, document.title, cleanUrl);
        },
        // Abre el modal de creación de grupo (requiere sesión)
        openCrearGrupo() {
            if (!this.isAuthenticated) {
                this.showToast({
                    icon: 'info',
                    title: 'Inicia sesión para crear un grupo.',
                    background: '#f57d76',
                    color: '#f5f5f7'
                });
                return;
            }
            this.showModal = true;
        },
        // Cierra el modal y limpia el formulario
        closeModal() {
            this.showModal = false;
            this.$nextTick(() => this.resetForm());
        },
        // Dispara el input file del banner
        triggerBannerUpload() {
            const input = this.$refs.bannerInput;
            if (input) {
                input.click();
            }
        },
        // Valida y almacena el archivo de banner seleccionado
        handleBannerSelection(event) {
            const files = event?.target?.files || [];
            const file = files[0];
            if (!file) {
                if (event && event.target) {
                    event.target.value = '';
                }
                return;
            }

            const allowedTypes = ['image/png', 'image/jpeg', 'image/webp'];
            const maxSize = 5 * 1024 * 1024;

            if (!allowedTypes.includes(file.type)) {
                this.showToast({
                    icon: 'error',
                    title: 'El banner debe ser una imagen PNG, JPG o WEBP.',
                    background: '#F1928D'
                });
                if (event && event.target) {
                    event.target.value = '';
                }
                return;
            }

            if (file.size > maxSize) {
                this.showToast({
                    icon: 'error',
                    title: 'El banner debe pesar menos de 5MB.',
                    background: '#F1928D'
                });
                if (event && event.target) {
                    event.target.value = '';
                }
                return;
            }

            this.revokeBannerPreview();
            this.bannerName = file.name;
            this.bannerFile = file;
            this.bannerPreviewUrl = URL.createObjectURL(file);
            this.bannerPreviewIsBlob = true;
            this.createGroupBannerPreviewError = false;
        },
        resetBannerSelection() {
            this.revokeBannerPreview();
            this.bannerName = '';
            this.bannerFile = null;
            this.bannerPreviewUrl = '';
            this.bannerPreviewIsBlob = false;
            this.createGroupBannerPreviewError = false;
            const input = this.$refs && this.$refs.bannerInput;
            if (input) {
                input.value = '';
            }
        },
        revokeBannerPreview() {
            if (this.bannerPreviewIsBlob && this.bannerPreviewUrl) {
                URL.revokeObjectURL(this.bannerPreviewUrl);
            }
            this.bannerPreviewIsBlob = false;
        },
        handleCreateBannerPreviewError() {
            if (this.bannerPreviewIsBlob) {
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo previsualizar la imagen seleccionada.',
                    background: '#F1928D'
                });
                this.resetBannerSelection();
                return;
            }
            this.createGroupBannerPreviewError = true;
            this.bannerPreviewUrl = '';
        },
        // Restablece el formulario del modal
        resetForm() {
            this.createGroupForm.name = '';
            this.createGroupForm.description = '';
            this.createGroupForm.privacy = '';
            this.createGroupForm.category = '';
            this.createGroupForm.privileges = '';
            this.resetBannerSelection();
        },
        // Acción del botón principal del modal
        createGroup() {
            this.submitCreateGroup();
        },
        // Valida, sube banner (si aplica), construye payload y crea el grupo
        async submitCreateGroup() {
            if (this.createGroupLoading) {
                return;
            }

            const validationErrors = this.validateCreateGroupForm();
            if (validationErrors.length > 0) {
                this.showToast({
                    icon: 'error',
                    title: 'Completa el formulario.',
                    html: validationErrors.join('<br>'),
                    background: '#F1928D'
                });
                return;
            }

            this.createGroupLoading = true;

            try {
                const bannerFilename = this.bannerFile ? await this.uploadBanner(this.bannerFile) : null;
                const payload = {
                    id_usuario: this.currentUserId,
                    nombre: this.createGroupForm.name.trim(),
                    descripcion: this.createGroupForm.description.trim(),
                    privacidad: this.createGroupForm.privacy,
                    id_categoria: Number(this.createGroupForm.category),
                    privilegios: this.createGroupForm.privileges,
                    banner_url: bannerFilename
                };

                const response = await axios.post(
                    `${this.global_apiserver}/public/blogui/grupos/crear-grupo-nuevo`,
                    payload,
                    { headers: { 'Content-Type': 'application/json' } }
                );

                if (response && response.data && response.data.response === 'success') {
                    this.showToast({
                        icon: 'success',
                        title: 'Grupo creado correctamente.',
                        background: '#1f8f5b',
                        color: '#ffffff'
                    });
                    this.closeModal();
                    // Refresca catálogos y listas para reflejar la nueva categoría/grupo sin recargar.
                    this.fetchCategories(true);
                    this.fetchTodosGrupos(true);
                    if (this.isMisGruposActive) {
                        this.fetchMisGrupos(true);
                    } else {
                        this.misGruposLoaded = false;
                    }
                } else {
                    const message = response && response.data && response.data.message
                        ? response.data.message
                        : 'No se pudo crear el grupo.';
                    this.showToast({
                        icon: 'error',
                        title: 'No se pudo crear el grupo.',
                        html: message,
                        background: '#F1928D'
                    });
                }
            } catch (error) {
                const message = error && error.response && error.response.data && error.response.data.message
                    ? error.response.data.message
                    : 'Ocurrió un error al crear el grupo.';
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo crear el grupo.',
                    html: message,
                    background: '#F1928D'
                });
            } finally {
                this.createGroupLoading = false;
            }
        },
        // Reglas de validación del formulario de creación
        validateCreateGroupForm() {
            const errors = [];

            if (!this.isAuthenticated) {
                errors.push('Debes iniciar sesión para crear un grupo.');
            }

            if (!this.createGroupForm.name || !this.createGroupForm.name.trim()) {
                errors.push('El nombre del grupo es obligatorio.');
            }

            if (!this.createGroupForm.description || !this.createGroupForm.description.trim()) {
                errors.push('La descripción es obligatoria.');
            }

            if (!this.createGroupForm.privacy) {
                errors.push('Selecciona la privacidad del grupo.');
            }

            if (!this.createGroupForm.category) {
                errors.push('Selecciona una categoría.');
            }
            if (!this.createGroupForm.privileges) { // <-- ¡AÑADE ESTA LÍNEA!
                errors.push('Selecciona los privilegios iniciales.'); // <-- ¡AÑADE ESTA LÍNEA!
            }
            if (!this.bannerFile) {
                errors.push('Selecciona un banner para tu grupo.');
            }

            return errors;
        },
        // Sube el banner al repositorio y retorna el nombre de archivo
        uploadBanner(file) {
            const formData = new FormData();
            formData.append('myFile', file);

            return axios
                .post(
                    `${this.global_apiserver}/public/repository/upload/`,
                    formData,
                    { headers: { 'Content-Type': 'multipart/form-data' } }
                )
                .then(response => {
                    if (response && response.data && response.data.response === 'ok') {
                        return response.data.filename;
                    }

                    const message = response && response.data && response.data.message
                        ? response.data.message
                        : 'No se pudo subir el banner.';

                    return Promise.reject(new Error(message));
                });
        },
        // Formatea cifras de miembros con separadores de miles
        formatMembers(value) {
            const number = Number(value) || 0;
            return new Intl.NumberFormat('es-MX', { maximumFractionDigits: 0 }).format(number);
        },

        // Obtiene la letra inicial del nombre del grupo
        groupInitial(nombre) {
            if (!nombre || typeof nombre !== 'string') {
                return 'G';
            }
            return nombre.trim().charAt(0).toUpperCase() || 'G';
        },

        // Abre la vista de detalle del grupo seleccionado
        onOpenGroup(groupOrId) {
            if (groupOrId === undefined || groupOrId === null) {
            return;
        }

            const targetGroup = (typeof groupOrId === 'object' && groupOrId !== null)
                ? groupOrId
                : this.findGroupInCollections(groupOrId);

        if (!targetGroup) {
            this.showToast({
                icon: 'error',
                title: 'No se encontró la información del grupo.',
                background: '#F1928D'
            });
            return;
        }

        if (!this.isAuthenticated) {
            this.showToast({
                icon: 'warning',
                title: 'Debes iniciar sesión primero.',
                background: '#f57d76',
                color: '#f5f5f7'
            });
            return;
        }

            if (!this.userHasAccessToGroup(targetGroup)) {
                const privacidad = typeof targetGroup.privacidad === 'string'
                    ? targetGroup.privacidad.trim().toLowerCase()
                    : '';
                const mensaje = privacidad === 'privado'
                    ? 'Debes solicitar unirte primero para poder ver detalles del grupo.'
                    : 'No tienes acceso a este grupo.';
                this.showToast({
                    icon: 'warning',
                    title: mensaje,
                    background: '#2a2a2c',
                    color: '#f5f5f7'
                });
                return;
            }

        this.grupoSeleccionado = targetGroup;
        this.fetchPublicacionesGrupo(targetGroup.id_grupo);

        this.$nextTick(() => {
            this.scrollToGruposTop(0);
            this.scrollToGruposTop(80);

            const detail = this.$refs && this.$refs.groupDetailCard;
            if (detail && typeof detail.focus === 'function') {
                try {
                    detail.focus({ preventScroll: true });
                } catch (_e) {
                    detail.focus();
                }
            }
        });
        },
        // Busca un grupo en las colecciones cargadas
        findGroupInCollections(idGrupo) {
            const targetId = String(idGrupo);
            const fromTodos = this.todosGrupos.find(group => String(group?.id_grupo) === targetId);
            if (fromTodos) {
                return fromTodos;
            }
            return this.misGrupos.find(group => String(group?.id_grupo) === targetId) || null;
        },
        isUserAdminOfGroup(group) {
            if (!group) {
                return false;
            }
            const adminFlags = [
                group.es_admin,
                group.es_admin_actual,
                group.soy_admin,
                group.es_creador,
                group.soy_creador
            ];
            if (adminFlags.some(flag => flag === true || flag === 1 || flag === '1')) {
                return true;
            }
            const rol = typeof group.rol_usuario_actual === 'string'
                ? group.rol_usuario_actual.toLowerCase()
                : '';
            return ['admin', 'administrador', 'creador'].includes(rol);
        },
        getMisGrupoActionLabel(group) {
            if (this.isMisGrupoActionDisabled(group)) {
                return 'Solicitud pendiente';
            }
            return this.isUserAdminOfGroup(group) ? 'Administrar grupo' : 'Ver grupo';
        },
        getMisGrupoActionVariant(group) {
            if (this.isMisGrupoActionDisabled(group)) {
                return 'grupos-lectura__card-action--ghost';
            }
            return this.isUserAdminOfGroup(group)
                ? 'grupos-lectura__card-action--primary'
                : 'grupos-lectura__card-action--ghost';
        },
        isMisGrupoActionDisabled(group) {
            const estado = typeof group?.estado_miembro_actual === 'string'
                ? group.estado_miembro_actual.toLowerCase()
                : '';
            return estado && estado !== 'aceptado';
        },
        handleMisGrupoAction(group) {
            if (this.isMisGrupoActionDisabled(group)) {
                return;
            }
            this.onOpenGroup(group);
        },
        toggleGroupOptionsMenu() {
            if (!this.canEditSelectedGroup) {
                return;
            }
            this.groupOptionsMenuOpen = !this.groupOptionsMenuOpen;
            if (this.groupOptionsMenuOpen) {
                this.$nextTick(() => {
                    const first = this.$refs && this.$refs.groupOptionsFirstItem;
                    if (first && typeof first.focus === 'function') {
                        try {
                            first.focus({ preventScroll: true });
                        } catch (_focusError) {
                            first.focus();
                        }
                    }
                });
            }
        },
        closeGroupOptionsMenu() {
            if (this.groupOptionsMenuOpen) {
                this.groupOptionsMenuOpen = false;
            }
        },
        handleOutsideGroupOptionsClick(event) {
            if (!this.groupOptionsMenuOpen) {
                return;
            }
            const menu = this.$refs && this.$refs.groupOptions;
            if (!menu || menu.contains(event.target)) {
                return;
            }
            this.closeGroupOptionsMenu();
        },
        confirmDeleteGroup() {
            if (!this.canEditSelectedGroup || !this.grupoSeleccionado) {
                this.showToast({
                    icon: 'warning',
                    title: 'No tienes permisos para eliminar este grupo.',
                    background: '#f57d76',
                    color: '#f5f5f7'
                });
                return;
            }
            this.deleteGroupModalVisible = true;
        },
        closeDeleteGroupModal() {
            this.deleteGroupModalVisible = false;
            this.deleteGroupModalLoading = false;
        },
        async confirmDeleteGroupFromModal() {
            if (this.deleteGroupModalLoading) return;
            this.deleteGroupModalLoading = true;
        
            try {
                const ok = await this.deleteGroup();  
                if (!ok) return;
                this.closeDeleteGroupModal();         
                await this.$nextTick();               
                this.redirectAfterDelete();         

            } catch (e) {
                // deleteGroup ya maneja los toasts
            } finally {
                this.deleteGroupModalLoading = false;
            }
        },
        onSelectGroupOption(action) {
            if (action === 'edit') {
                this.closeGroupOptionsMenu();
                this.openEditGroupModal();
                return;
            }
            if (action === 'manage-members') {
                this.closeGroupOptionsMenu();
                this.openGestionMiembrosModal();
                return;
            }
            if (action === 'delete') {
                this.closeGroupOptionsMenu();
                this.confirmDeleteGroup();
                return;
            }
            this.closeGroupOptionsMenu();
        },
        userHasAccessToGroup(group) {
            if (!group) {
                return false;
            }

            const privacidad = typeof group.privacidad === 'string'
                ? group.privacidad.trim().toLowerCase()
                : '';

            if (privacidad === 'publico') {
                return true;
            }

            const estado = typeof group.estado_miembro_actual === 'string'
                ? group.estado_miembro_actual.trim().toLowerCase()
                : '';
            const allowedStates = ['aceptado', 'creador', 'administrador', 'admin', 'owner', 'miembro', 'aprobado'];
            if (estado && allowedStates.includes(estado)) {
                return true;
            }

            const membershipFlags = [
                group.es_miembro,
                group.es_miembro_actual,
                group.soy_miembro,
                group.es_creador,
                group.soy_creador,
                group.es_admin,
                group.soy_admin
            ];
            if (membershipFlags.some(flag => flag === true || flag === 1 || flag === '1')) {
                return true;
            }

            const currentId = Number(this.currentUserId || 0);
            if (currentId > 0) {
                const creatorCandidates = [group.id_creador, group.creador_id, group.id_usuario_creador];
                if (creatorCandidates.some(value => Number(value || 0) === currentId)) {
                    return true;
                }
            }

            const idGrupo = group.id_grupo != null ? String(group.id_grupo) : '';
            if (idGrupo && this.misGrupos.some(item => String(item?.id_grupo) === idGrupo)) {
                return true;
            }

            return false;
        },
        // Cierra la vista de detalle del grupo
        closeGroupDetail() {
            this.closeGroupOptionsMenu();
            this.grupoSeleccionado = null;           
            if (this.modalMiembrosVisible) {
                this.modalMiembrosVisible = false;
            }            
            this.$nextTick(() => {
                if (this.isTodosGruposActive) {
                    this.scheduleTodosGruposFetch(true);
                } else if (this.isMisGruposActive) {
                    this.scheduleMisGruposFetch(true);
                }
            });
            const cleanUrl = window.location.pathname;
            window.history.pushState({}, document.title, cleanUrl);
        },
        resetGroupDetailForTabChange() {
            this.closeGroupOptionsMenu();
            if (this.modalMiembrosVisible) {
                this.modalMiembrosVisible = false;
            }
            if (this.grupoSeleccionado) {
                this.grupoSeleccionado = null;
            }
        },
        async deleteGroup() {
            const idGrupo = Number(this.grupoSeleccionado?.id_grupo || 0);
            if (!idGrupo) {
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo identificar el grupo.',
                    background: '#F1928D'
                });
                return false; 
            }
        
            this.gruposLecturaLoading = true;
        
            try {
                const response = await axios.delete(
                    `${this.global_apiserver}/public/blogui/grupos/eliminar-grupo/${idGrupo}`,
                    {
                        headers: { 'Content-Type': 'application/json' },
                        data: { id_usuario: this.currentUserId }
                    }
                );
            
                if (response?.data?.response !== "success") {
                    throw new Error("No se pudo eliminar el grupo.");
                }
            
                this.showToast({
                    icon: 'success',
                    title: response.data.message || 'Grupo eliminado correctamente',
                    background: '#6FCF97'
                });

                return true; 

            } catch (error) {
                this.showToast({
                    icon: 'error',
                    title: error?.response?.data?.message || error.message || 'Error al eliminar el grupo',
                    background: '#F1928D'
                });

                return false;
            
            } finally {
                this.gruposLecturaLoading = false;
            }
        },
        redirectAfterDelete() {
            const idGrupo = Number(this.grupoSeleccionado?.id_grupo || 0);

            if (idGrupo && Array.isArray(this.todosGrupos)) {
                this.todosGrupos = this.todosGrupos.filter(g => Number(g.id_grupo) !== idGrupo);
            }
            if (idGrupo && Array.isArray(this.misGrupos)) {
                this.misGrupos = this.misGrupos.filter(g => Number(g.id_grupo) !== idGrupo);
            }

            this.grupoSeleccionado = null;
            this.selectedGrupo = "";

            this.todosGruposLoaded = false;
            this.misGruposLoaded = false;

            if (this.isMisGruposActive) {
                this.scheduleMisGruposFetch(true);
            } else if (this.isTodosGruposActive) {
                this.scheduleTodosGruposFetch(true);
            }
            this.scrollToGruposTop(0);
        },
        async openEditGroupModal() {
            this.closeGroupOptionsMenu();
            if (!this.canEditSelectedGroup) {
                this.showToast({
                    icon: 'warning',
                    title: 'No tienes permisos para modificar este grupo.',
                    background: '#f57d76',
                    color: '#f5f5f7'
                });
                return;
            }

            const idGrupo = Number(this.grupoSeleccionado?.id_grupo || 0);
            if (!idGrupo) {
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo identificar el grupo.',
                    background: '#F1928D'
                });
                return;
            }

            this.editGroupForm = {
                id: idGrupo,
                name: '',
                description: '',
                bannerUrl: '',
                privacy: '',
                category: '',
                privileges: ''
            };
            this.editGroupOriginal = null;
            this.editGroupError = '';
            this.editGroupBannerPreviewError = false;
            this.editGroupLoading = true;
            this.editGroupSaving = false;
            this.showEditGroupModal = true;

            await this.fetchGroupDetailsForEdit(idGrupo);
        },
        async fetchGroupDetailsForEdit(idGrupo) {
            try {
                const response = await axios.get(
                    `${this.global_apiserver}/public/blogui/grupos/${idGrupo}`,
                    { params: { id_usuario: this.currentUserId } }
                );
                const grupo = response?.data?.data;
                if (!grupo) {
                    throw new Error('Respuesta del servidor incompleta.');
                }
                this.populateEditGroupForm(grupo);
            } catch (error) {
                const message = error?.response?.data?.message || error?.message || 'No se pudo cargar la información del grupo.';
                this.editGroupError = message;
                this.showToast({
                    icon: 'error',
                    title: 'Error al cargar',
                    html: message,
                    background: '#F1928D'
                });
            } finally {
                this.editGroupLoading = false;
                this.$nextTick(() => {
                    const modal = this.$refs && this.$refs.modificarGrupoModal;
                    if (modal && typeof modal.focus === 'function') {
                        try {
                            modal.focus({ preventScroll: true });
                        } catch (_focusError) {
                            modal.focus();
                        }
                    }
                });
            }
        },
        populateEditGroupForm(grupo) {
            this.revokeEditBannerPreview();
            const categoryValue = grupo.id_categoria != null ? String(grupo.id_categoria) : '';
            const normalized = this.normalizeEditGroupPayload({
                name: grupo.nombre_grupo || '',
                description: grupo.descripcion || '',
                bannerUrl: grupo.banner_url || '',
                privacy: grupo.privacidad || '',
                category: categoryValue,
                privileges: grupo.privilegios || ''
            });
            this.editGroupForm = {
                id: Number(grupo.id_grupo || this.grupoSeleccionado?.id_grupo || 0),
                ...normalized
            };
            this.editGroupOriginal = { ...this.editGroupForm };
            this.editGroupBannerPreviewError = false;
            this.editBannerFile = null;
            this.editBannerName = '';
            this.editBannerOriginalValue = normalized.bannerUrl || '';
            const resolvedOriginal = this.editBannerOriginalValue
                ? this.resolveBannerUrl(this.editBannerOriginalValue)
                : this.resolveBannerUrl(grupo.banner_url || '');
            this.editBannerOriginalUrl = resolvedOriginal || '';
            this.editBannerPreviewUrl = resolvedOriginal || '';
            this.editBannerPreviewIsBlob = false;
            const input = this.$refs && this.$refs.editBannerInput;
            if (input) {
                input.value = '';
            }
        },
        closeEditGroupModal() {
            this.revokeEditBannerPreview();
            this.showEditGroupModal = false;
            this.editGroupLoading = false;
            this.editGroupSaving = false;
            this.editGroupError = '';
            this.editGroupForm = {
                id: null,
                name: '',
                description: '',
                bannerUrl: '',
                privacy: '',
                category: '',
                privileges: ''
            };
            this.editGroupOriginal = null;
            this.editGroupBannerPreviewError = false;
            this.editBannerFile = null;
            this.editBannerName = '';
            this.editBannerPreviewUrl = '';
            this.editBannerPreviewIsBlob = false;
            this.editBannerOriginalUrl = '';
            this.editBannerOriginalValue = '';
            const input = this.$refs && this.$refs.editBannerInput;
            if (input) {
                input.value = '';
            }
        },
        triggerEditBannerUpload() {
            const input = this.$refs && this.$refs.editBannerInput;
            if (input) {
                input.click();
            }
        },
        handleEditBannerSelection(event) {
            const files = event?.target?.files || [];
            const file = files[0];
            if (!file) {
                if (event && event.target) {
                    event.target.value = '';
                }
                return;
            }

            const allowedTypes = ['image/png', 'image/jpeg', 'image/webp'];
            const maxSize = 5 * 1024 * 1024;

            if (!allowedTypes.includes(file.type)) {
                this.showToast({
                    icon: 'error',
                    title: 'El banner debe ser una imagen PNG, JPG o WEBP.',
                    background: '#F1928D'
                });
                if (event && event.target) {
                    event.target.value = '';
                }
                return;
            }

            if (file.size > maxSize) {
                this.showToast({
                    icon: 'error',
                    title: 'El banner debe pesar menos de 5MB.',
                    background: '#F1928D'
                });
                if (event && event.target) {
                    event.target.value = '';
                }
                return;
            }

            this.revokeEditBannerPreview();
            this.editBannerFile = file;
            this.editBannerName = file.name;
            this.editBannerPreviewUrl = URL.createObjectURL(file);
            this.editBannerPreviewIsBlob = true;
            this.editGroupBannerPreviewError = false;
        },
        resetEditBannerSelection() {
            this.revokeEditBannerPreview();
            this.editBannerFile = null;
            this.editBannerName = '';
            this.editBannerPreviewUrl = this.editBannerOriginalUrl || '';
            this.editBannerPreviewIsBlob = false;
            this.editGroupBannerPreviewError = false;
            const input = this.$refs && this.$refs.editBannerInput;
            if (input) {
                input.value = '';
            }
        },
        revokeEditBannerPreview() {
            if (this.editBannerPreviewIsBlob && this.editBannerPreviewUrl) {
                URL.revokeObjectURL(this.editBannerPreviewUrl);
            }
            this.editBannerPreviewIsBlob = false;
        },
        handleEditBannerPreviewError() {
            if (this.editBannerPreviewIsBlob) {
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo previsualizar la imagen seleccionada.',
                    background: '#F1928D'
                });
                this.resetEditBannerSelection();
                return;
            }
            this.editGroupBannerPreviewError = true;
            this.editBannerPreviewUrl = '';
        },
        validateEditGroupForm() {
            const errors = [];
            if (!this.editGroupForm.name || !this.editGroupForm.name.trim()) {
                errors.push('El nombre del grupo es obligatorio.');
            }
            if (!this.editGroupForm.description || !this.editGroupForm.description.trim()) {
                errors.push('La descripción del grupo es obligatoria.');
            }
            if (!this.editGroupForm.privacy) {
                errors.push('Selecciona la privacidad del grupo.');
            }
            if (!this.editGroupForm.category) {
                errors.push('Selecciona una categoría.');
            }
            if (!this.editGroupForm.privileges) {
                errors.push('Selecciona los privilegios iniciales.');
            }
            return errors;
        },
        normalizeEditGroupPayload(form) {
            if (!form) {
                return {
                    name: '',
                    description: '',
                    bannerUrl: '',
                    privacy: '',
                    category: '',
                    privileges: ''
                };
            }
            return {
                name: (form.name || '').trim(),
                description: (form.description || '').trim(),
                bannerUrl: (form.bannerUrl || '').trim(),
                privacy: form.privacy || '',
                category: String(form.category || ''),
                privileges: form.privileges || ''
            };
        },
        async submitEditGroup() {
            if (this.editGroupSaving || this.editGroupLoading) {
                return;
            }

            const validationErrors = this.validateEditGroupForm();
            if (validationErrors.length > 0) {
                this.showToast({
                    icon: 'error',
                    title: 'Revisa el formulario.',
                    html: validationErrors.join('<br>'),
                    background: '#F1928D'
                });
                return;
            }

            if (!this.isEditGroupDirty) {
                this.showToast({
                    icon: 'info',
                    title: 'No hay cambios para guardar.',
                    background: '#f57d76',
                    color: '#f5f5f7'
                });
                return;
            }

            const idGrupo = Number(this.editGroupForm.id || this.grupoSeleccionado?.id_grupo || 0);
            if (!idGrupo) {
                this.showToast({
                    icon: 'error',
                    title: 'Identificador de grupo inválido.',
                    background: '#F1928D'
                });
                return;
            }

            this.editGroupSaving = true;

            const originalBanner = (this.editBannerOriginalValue || '').trim();
            const currentBanner = (this.editGroupForm.bannerUrl || '').trim();

            let bannerFilename = null;

            if (this.editBannerFile) {
                try {
                    bannerFilename = await this.uploadBanner(this.editBannerFile);
                } catch (uploadError) {
                    const uploadMessage = uploadError?.message || 'No se pudo subir la imagen seleccionada.';
                    this.showToast({
                        icon: 'error',
                        title: 'No se pudo subir el banner.',
                        html: uploadMessage,
                        background: '#F1928D'
                    });
                    this.editGroupSaving = false;
                    return;
                }
            }

            try {
                const payload = {
                    id_usuario: this.currentUserId,
                    nombre: this.editGroupForm.name.trim(),
                    descripcion: this.editGroupForm.description.trim(),
                    privacidad: this.editGroupForm.privacy,
                    id_categoria: Number(this.editGroupForm.category),
                    privilegios: this.editGroupForm.privileges
                };

                if (bannerFilename !== null) {
                    this.revokeEditBannerPreview();
                    payload.banner_url = bannerFilename;
                    this.editGroupForm.bannerUrl = bannerFilename;
                    const resolvedNew = this.resolveBannerUrl(bannerFilename) || '';
                    this.editBannerPreviewUrl = resolvedNew;
                    this.editBannerPreviewIsBlob = false;
                    this.editBannerFile = null;
                    this.editBannerName = '';
                    this.editBannerOriginalValue = bannerFilename;
                    this.editBannerOriginalUrl = resolvedNew;
                    this.editGroupBannerPreviewError = false;
                    const input = this.$refs && this.$refs.editBannerInput;
                    if (input) {
                        input.value = '';
                    }
                } else if (currentBanner !== originalBanner) {
                    this.revokeEditBannerPreview();
                    payload.banner_url = currentBanner;
                    const resolvedCurrent = currentBanner ? (this.resolveBannerUrl(currentBanner) || '') : '';
                    this.editBannerOriginalValue = currentBanner;
                    this.editBannerOriginalUrl = resolvedCurrent;
                    this.editBannerPreviewUrl = resolvedCurrent;
                    this.editBannerPreviewIsBlob = false;
                    this.editGroupBannerPreviewError = false;
                }

                const response = await axios.put(
                    `${this.global_apiserver}/public/blogui/grupos/actualizar-detalles/${idGrupo}`,
                    payload,
                    { headers: { 'Content-Type': 'application/json' } }
                );

                const mensaje = response?.data?.message || 'Grupo actualizado correctamente.';
                this.showToast({
                    icon: 'success',
                    title: mensaje,
                    background: '#1f8f5b',
                    color: '#ffffff'
                });

                const serverGroup = response?.data?.data?.grupo || null;
                this.applyUpdatedGroupState(idGrupo, serverGroup, payload);
                this.closeEditGroupModal();
            } catch (error) {
                const message = error?.response?.data?.message || error?.message || 'No se pudieron guardar los cambios.';
                this.showToast({
                    icon: 'error',
                    title: 'Error al actualizar',
                    html: message,
                    background: '#F1928D'
                });
            } finally {
                this.editGroupSaving = false;
            }
        },
        applyUpdatedGroupState(idGrupo, serverGroup, payload) {
            const bannerFromServer = serverGroup && Object.prototype.hasOwnProperty.call(serverGroup, 'banner_url')
                ? serverGroup.banner_url
                : null;
            const resolvedBanner = bannerFromServer !== null
                ? bannerFromServer
                : (this.editGroupForm.bannerUrl && this.editGroupForm.bannerUrl.trim()
                    ? this.editGroupForm.bannerUrl.trim()
                    : null);

            const categoriaIdServer = serverGroup && Object.prototype.hasOwnProperty.call(serverGroup, 'id_categoria')
                ? serverGroup.id_categoria
                : payload.id_categoria;

            const patch = {
                nombre_grupo: serverGroup?.nombre_grupo || payload.nombre || this.editGroupForm.name.trim(),
                descripcion: serverGroup?.descripcion ?? payload.descripcion ?? this.editGroupForm.description.trim(),
                banner_url: resolvedBanner,
                privacidad: serverGroup?.privacidad || payload.privacidad || this.editGroupForm.privacy,
                id_categoria: categoriaIdServer,
                categoria_nombre: serverGroup?.categoria_nombre || this.getCategoryLabelByValue(categoriaIdServer),
                privilegios: serverGroup?.privilegios || this.editGroupForm.privileges
            };

            if (serverGroup && Object.prototype.hasOwnProperty.call(serverGroup, 'num_miembros')) {
                patch.num_miembros = serverGroup.num_miembros;
            }
            if (serverGroup && Object.prototype.hasOwnProperty.call(serverGroup, 'rol_usuario_actual')) {
                patch.rol_usuario_actual = serverGroup.rol_usuario_actual;
            }
            if (serverGroup && Object.prototype.hasOwnProperty.call(serverGroup, 'estado_miembro_actual')) {
                patch.estado_miembro_actual = serverGroup.estado_miembro_actual;
            }
            if (serverGroup && Object.prototype.hasOwnProperty.call(serverGroup, 'es_admin_actual')) {
                patch.es_admin_actual = serverGroup.es_admin_actual;
            }

            this.applyGroupChangesToCollections(idGrupo, patch);
        },
        applyGroupChangesToCollections(idGrupo, patch) {
            const applyToList = list => {
                if (!Array.isArray(list)) {
                    return;
                }
                const index = list.findIndex(group => String(group?.id_grupo) === String(idGrupo));
                if (index === -1) {
                    return;
                }
                const updated = {
                    ...list[index],
                    ...patch
                };
                this.$set(list, index, updated);
            };

            applyToList(this.todosGrupos);
            applyToList(this.misGrupos);

            if (this.grupoSeleccionado && String(this.grupoSeleccionado.id_grupo) === String(idGrupo)) {
                Object.assign(this.grupoSeleccionado, patch);
            }
        },
        getCategoryLabelByValue(value) {
            if (value === undefined || value === null || value === '') {
                return this.grupoSeleccionado?.categoria_nombre || '';
            }
            const normalized = String(value);
            const option = this.categoryOptions.find(item => String(item.value) === normalized);
            return option ? option.label : (this.grupoSeleccionado?.categoria_nombre || '');
        },
        verSolicitudesGrupo() {
            if (!this.grupoSeleccionado) return;
            this.setMiembrosModalTab('solicitudes');
            this.mostrarModalMiembros(this.grupoSeleccionado.id_grupo);
        },
        /**
         * Obtiene y muestra la lista de miembros del grupo seleccionado.
         * @param {number|string} idGrupo Identificador del grupo origen.
         */
        async mostrarModalMiembros(idGrupo) {
            if (this.miembrosModalLoading) {
                return;
            }
            const grupoReferencia = Number(idGrupo || (this.grupoSeleccionado && this.grupoSeleccionado.id_grupo));
            if (!grupoReferencia) {
                return;
            }

            this.modalMiembrosVisible = true;
            this.miembrosModalLoading = true;
            this.miembrosModalError = '';
            this.miembrosActionLoading = {};
            this.$nextTick(() => {
                const modal = this.$refs && this.$refs.miembrosModal;
                if (modal && typeof modal.focus === 'function') {
                    try {
                        modal.focus({ preventScroll: true });
                    } catch (_focusError) {
                        modal.focus();
                    }
                }
            });

            try {
                const response = await axios.get(
                    `${this.global_apiserver}/public/blogui/grupos/${grupoReferencia}/miembros/obtener-miembros`
                );
                this.miembrosGrupo = Array.isArray(response?.data?.data) ? response.data.data : [];
                this.rebuildMiembrosLists();
                if (this.miembrosPendientes.length > 0 && this.canManageSolicitudes) {
                    this.miembrosModalTab = 'solicitudes';
                } else {
                    this.miembrosModalTab = 'miembros';
                }
            } catch (error) {
                this.miembrosGrupo = [];
                this.rebuildMiembrosLists();
                this.miembrosModalError = error?.response?.data?.message || 'No se pudieron cargar los miembros.';
                this.showToast({
                    icon: 'error',
                    title: 'No se pudieron cargar los miembros.',
                    html: this.miembrosModalError,
                    background: '#F1928D'
                });
            } finally {
                this.miembrosModalLoading = false;
                this.ensureMiembrosTabConsistency();
            }
        },
        /**
         * Cierra el modal de miembros y limpia el estado de error.
         */
        closeMiembrosModal() {
            this.modalMiembrosVisible = false;
            this.miembrosModalError = '';
            this.miembrosModalTab = 'miembros';
            this.miembrosActionLoading = {};
            this.miembrosGrupo = [];
            this.miembrosAceptados = [];
            this.miembrosPendientes = [];
        },
        setMiembrosModalTab(tab) {
            const validTabs = ['miembros', 'solicitudes'];
            const normalized = typeof tab === 'string' ? tab.toLowerCase() : 'miembros';
            if (!validTabs.includes(normalized)) {
                this.miembrosModalTab = 'miembros';
                return;
            }
            if (normalized === 'solicitudes' && !this.mostrarMiembrosTabs) {
                this.miembrosModalTab = 'miembros';
                return;
            }
            this.miembrosModalTab = normalized;
        },
        isMemberActionLoading(miembro) {
            const memberId = Number(miembro?.id_usuario || miembro?.ID || miembro?.ID_MIEMBRO || 0);
            if (!memberId) {
                return false;
            }
            return Boolean(this.miembrosActionLoading[memberId]);
        },
        ensureMiembrosTabConsistency() {
            if (this.miembrosModalTab === 'solicitudes' && (!this.mostrarMiembrosTabs || this.miembrosPendientes.length === 0)) {
                this.miembrosModalTab = 'miembros';
            }
        },
        rebuildMiembrosLists() {
            if (!Array.isArray(this.miembrosGrupo)) {
                this.miembrosAceptados = [];
                this.miembrosPendientes = [];
                return;
            }

            const aceptados = [];
            const pendientes = [];
            this.miembrosGrupo.forEach(miembro => {
                const estado = typeof miembro?.estado === 'string' ? miembro.estado.toLowerCase() : '';
                if (estado === 'aceptado') {
                    aceptados.push(miembro);
                } else if (estado === 'pendiente') {
                    pendientes.push(miembro);
                }
            });

            this.miembrosAceptados = aceptados;
            this.miembrosPendientes = pendientes;
        },
        async fetchGrupoInfo(idGrupo) {
            try {
                const response = await axios.get(`${this.global_apiserver}/public/blogui/grupos/${idGrupo}/info`);
                const data = response?.data?.data || {};

                this.grupoSeleccionado = {
                    ...this.grupoSeleccionado,
                    ...data, 
                };

            } catch (error) {
                console.error(error);
            }
        },
        async updateMemberStatus(miembro, nuevoEstado) {
            if (!this.canManageSolicitudes) {
                return;
            }

            if (!this.grupoSeleccionado || !this.grupoSeleccionado.id_grupo) {
                this.showToast({
                    icon: 'error',
                    title: 'No se encontró el grupo seleccionado.',
                    background: '#F1928D'
                });
                return;
            }

            const targetId = Number(miembro?.id_usuario || miembro?.ID || miembro?.ID_MIEMBRO || 0);
            if (!targetId) {
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo identificar al miembro.',
                    background: '#F1928D'
                });
                return;
            }

            if (!nuevoEstado) {
                return;
            }

            const normalizedState = nuevoEstado.toLowerCase();
            const allowedStates = ['aceptado', 'rechazado'];
            if (!allowedStates.includes(normalizedState)) {
                return;
            }

            if (this.isMemberActionLoading(miembro)) {
                return;
            }

            this.$set(this.miembrosActionLoading, targetId, true);

            try {
                const payload = {
                    id_usuario: this.currentUserId,
                    estado: normalizedState
                };

                const url = `${this.global_apiserver}/public/blogui/grupos/${this.grupoSeleccionado.id_grupo}/miembros/administrar-miembro/${targetId}`;
                const response = await axios.put(url, payload);

                if (response?.data?.response === 'success') {
                    if (normalizedState === 'aceptado') {
                        this.applyMemberAccepted(targetId);                  
                        await this.fetchGrupoInfo(this.grupoSeleccionado.id_grupo);
                        this.grupoSeleccionado.num_pendientes--; 
                        this.showToast({
                            icon: 'success',
                            title: 'Solicitud aceptada.',
                            background: '#1f8f5b',
                            color: '#ffffff',
                            timer: 5000
                        });
                    } else {
                        this.applyMemberRejected(targetId);
                        await this.fetchGrupoInfo(this.grupoSeleccionado.id_grupo);
                        this.grupoSeleccionado.num_pendientes--; 
                        this.showToast({
                            icon: 'info',
                            title: 'Solicitud rechazada.',
                            background: '#f57d76',
                            color: '#f5f5f7'
                        });
                    }
                } else {
                    const message = response?.data?.message || 'No se pudo completar la acción.';
                    this.showToast({
                        icon: 'error',
                        title: 'Error',
                        html: message,
                        background: '#F1928D'
                    });
                }
            } catch (error) {
                const message = error?.response?.data?.message || 'No se pudo completar la acción.';
                this.showToast({
                    icon: 'error',
                    title: 'Error',
                    html: message,
                    background: '#F1928D'
                });
            } finally {
                this.$delete(this.miembrosActionLoading, targetId);
                this.ensureMiembrosTabConsistency();
            }
        },
        applyMemberAccepted(memberId) {
            if (!Array.isArray(this.miembrosGrupo)) {
                return;
            }

            const index = this.miembrosGrupo.findIndex(miembro => Number(miembro?.id_usuario || 0) === Number(memberId));
            if (index === -1) {
                return;
            }

            const previous = this.miembrosGrupo[index];
            const alreadyAccepted = typeof previous?.estado === 'string' && previous.estado.toLowerCase() === 'aceptado';
            const updated = {
                ...previous,
                estado: 'aceptado'
            };
            this.$set(this.miembrosGrupo, index, updated);
            this.patchGestionMiembro(memberId, { estado: 'aceptado' });

            if (!alreadyAccepted && this.grupoSeleccionado) {
                const currentCount = Number(this.grupoSeleccionado.num_miembros || 0);
                this.grupoSeleccionado.num_miembros = currentCount + 1;
            }
            this.rebuildMiembrosLists();
        },
        applyMemberRejected(memberId) {
            this.removeGestionMiembroById(memberId);
            if (!Array.isArray(this.miembrosGrupo)) {
                return;
            }
            const index = this.miembrosGrupo.findIndex(miembro => Number(miembro?.id_usuario || 0) === Number(memberId));
            if (index === -1) {
                return;
            }

            this.miembrosGrupo.splice(index, 1);
            this.rebuildMiembrosLists();
        },
        openGestionMiembrosModal() {
            if (!this.canEditSelectedGroup || !this.grupoSeleccionado) {
                this.showToast({
                    icon: 'info',
                    title: 'No tienes permisos para gestionar miembros.',
                    background: '#f57d76',
                    color: '#f5f5f7'
                });
                return;
            }
            this.gestionMiembrosModalVisible = true;
            this.fetchGestionMiembros(true);
        },
        closeGestionMiembrosModal() {
            this.gestionMiembrosModalVisible = false;
            this.gestionMiembrosError = '';
            this.gestionMiembrosActionLoading = {};
            this.gestionMiembrosPrivilegeLoading = {};
            this.gestionMiembrosRoleMenuOpen = {};
            this.gestionMiembrosPrivilegeMenuOpen = {};
            this.gestionMiembrosRoleDirection = {};
            this.gestionMiembrosPrivilegeDirection = {};
            this.gestionMiembrosExpanded = {};
        },
        async fetchGestionMiembros(force = false) {
            if (!this.grupoSeleccionado || !this.grupoSeleccionado.id_grupo) {
                return;
            }
            if (this.gestionMiembrosLoading) {
                return;
            }
            if (this.gestionMiembrosLoaded && !force) {
                return;
            }

            this.gestionMiembrosLoading = true;
            this.gestionMiembrosError = '';
            this.gestionMiembrosActionLoading = {};
            this.gestionMiembrosPrivilegeLoading = {};
            this.gestionMiembrosRoleMenuOpen = {};
            this.gestionMiembrosPrivilegeMenuOpen = {};
            this.gestionMiembrosRoleDirection = {};
            this.gestionMiembrosPrivilegeDirection = {};
            this.gestionMiembrosExpanded = {};

            try {
                const response = await axios.get(
                    `${this.global_apiserver}/public/blogui/grupos/${this.grupoSeleccionado.id_grupo}/miembros/obtener-miembros`
                );
                const miembros = Array.isArray(response?.data?.data) ? response.data.data : [];
                const miembrosAceptados = miembros.filter(m => {
                    const estado = (m.estado || m.ESTADO || '').toString().toLowerCase();
                    return estado === 'aceptado';
                });
                this.gestionMiembrosLista = miembrosAceptados;
                this.gestionMiembrosLoaded = true;
                this.miembrosGrupo = miembros;
                this.rebuildMiembrosLists();
            } catch (error) {
                this.gestionMiembrosLista = [];
                this.gestionMiembrosLoaded = false;
                this.gestionMiembrosError = error?.response?.data?.message || 'No se pudieron cargar los miembros.';
                this.showToast({
                    icon: 'error',
                    title: 'No se pudieron cargar los miembros.',
                    html: this.gestionMiembrosError,
                    background: '#F1928D'
                });
            } finally {
                this.gestionMiembrosLoading = false;
            }
        },
        normalizeMemberId(miembro) {
            if (!miembro) {
                return null;
            }
            const candidates = [
                miembro.id_usuario,
                miembro.ID_USUARIO,
                miembro.ID_MIEMBRO,
                miembro.id_miembro,
                miembro.id_usuario_objetivo
            ];
            for (let i = 0; i < candidates.length; i += 1) {
                const parsed = Number(candidates[i]);
                if (parsed) {
                    return parsed;
                }
            }
            return null;
        },
        isGestionMemberLoading(miembro) {
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return false;
            }
            return Boolean(this.gestionMiembrosActionLoading[memberId] || this.gestionMiembrosPrivilegeLoading[memberId]);
        },
        isGestionPrivilegeLoading(miembro) {
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return false;
            }
            return Boolean(this.gestionMiembrosPrivilegeLoading[memberId]);
        },
        isMemberAdmin(miembro) {
            const rol = (
                (typeof miembro?.rol === 'string' && miembro.rol) ||
                (typeof miembro?.ROL === 'string' && miembro.ROL) ||
                ''
            ).toLowerCase();
            return rol === 'admin' || rol === 'administrador';
        },
        esMiembroCreador(miembro) {
            if (!this.grupoSeleccionado) {
                return false;
            }
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return false;
            }
            const creatorCandidates = [
                this.grupoSeleccionado?.id_creador,
                this.grupoSeleccionado?.creador_id,
                this.grupoSeleccionado?.id_usuario_creador
            ].map(value => Number(value || 0));
            return creatorCandidates.some(value => value === memberId);
        },
        getMemberRoleLabel(miembro) {
            if (this.esMiembroCreador(miembro)) {
                return 'Creador';
            }
            return this.isMemberAdmin(miembro) ? 'Admin' : 'Miembro';
        },
        getMemberPrivilege(miembro) {
            const raw = (
                (typeof miembro?.privilegio === 'string' && miembro.privilegio) ||
                (typeof miembro?.PRIVILEGIO === 'string' && miembro.PRIVILEGIO) ||
                ''
            ).trim();
            if (!raw) {
                return 'Lector';
            }
            const normalized = raw.toLowerCase();
            if (normalized === 'comentador') return 'Comentador';
            if (normalized === 'escritor') return 'Escritor';
            return 'Lector';
        },
        puedeGestionarPrivilegio(miembro) {
            return canManagePrivilege(this, miembro);
        },
        puedeGestionarRol(miembro) {
            if (!this.canEditSelectedGroup || !miembro) {
                return false;
            }
            const estado = typeof miembro?.estado === 'string' ? miembro.estado.toLowerCase() : '';
            if (estado !== 'aceptado') {
                return false;
            }
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId || Number(memberId) === Number(this.currentUserId || 0)) {
                return false;
            }
            if (this.esMiembroCreador(miembro) && !this.currentUserIsGroupCreator) {
                return false;
            }
            if (!this.currentUserIsGroupCreator && this.isMemberAdmin(miembro)) {
                return false;
            }
            return true;
        },
        puedeExpulsarMiembro(miembro) {
            if (!this.canEditSelectedGroup || !miembro) {
                return false;
            }
            const estado = typeof miembro?.estado === 'string' ? miembro.estado.toLowerCase() : '';
            if (estado !== 'aceptado') {
                return false;
            }
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId || Number(memberId) === Number(this.currentUserId || 0)) {
                return false;
            }
            if (this.esMiembroCreador(miembro)) {
                return false;
            }
            if (!this.currentUserIsGroupCreator && this.isMemberAdmin(miembro)) {
                return false;
            }
            return true;
        },
        patchGestionMiembro(memberId, changes = {}) {
            if (!Array.isArray(this.gestionMiembrosLista)) {
                return;
            }
            const targetId = Number(memberId);
            const index = this.gestionMiembrosLista.findIndex(miembro => this.normalizeMemberId(miembro) === targetId);
            if (index === -1) {
                return;
            }
            const updated = {
                ...this.gestionMiembrosLista[index],
                ...changes
            };
            if (changes.rol) {
                updated.ROL = changes.rol;
            }
            if (changes.privilegio) {
                updated.PRIVILEGIO = changes.privilegio;
            }
            this.$set(this.gestionMiembrosLista, index, updated);
        },
        removeGestionMiembroById(memberId) {
            if (!Array.isArray(this.gestionMiembrosLista)) {
                return;
            }
            const targetId = Number(memberId);
            const index = this.gestionMiembrosLista.findIndex(miembro => this.normalizeMemberId(miembro) === targetId);
            if (index !== -1) {
                this.gestionMiembrosLista.splice(index, 1);
            }
        },
        scrollGestionMiembroIntoView(miembro) {
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return;
            }

            const wrapper = this.$refs?.gestionMiembrosWrapper;
            const rowRefKey = `gestionMiembroRow_${memberId}`;
            const rowRef = this.$refs?.[rowRefKey];
            const row = Array.isArray(rowRef) ? rowRef[0] : rowRef;

            if (!wrapper || !row || typeof wrapper.getBoundingClientRect !== 'function' || typeof row.getBoundingClientRect !== 'function') {
                return;
            }

            const wrapperRect = wrapper.getBoundingClientRect();
            const rowRect = row.getBoundingClientRect();
            const safePadding = 24;

            const offsetTop = rowRect.top - wrapperRect.top;
            const offsetBottom = rowRect.bottom - wrapperRect.bottom;

            if (offsetTop < safePadding) {
                wrapper.scrollTop += offsetTop - safePadding;
            } else if (offsetBottom > -safePadding) {
                wrapper.scrollTop += offsetBottom + safePadding;
            }
        },
        getDropdownDirectionForMember(miembro, tipo) {
            if (window.innerWidth <= 720) {
                return 'top';
            }
            return 'top';
        },
        setDropdownDirection(miembro, tipo) {
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return;
            }
            const direction = this.getDropdownDirectionForMember(miembro, tipo);
            if (tipo === 'privilegio') {
                this.$set(this.gestionMiembrosPrivilegeDirection, memberId, direction);
            } else {
                this.$set(this.gestionMiembrosRoleDirection, memberId, direction);
            }
        },
        menuDirectionClass(miembro, tipo) {
            const memberId = this.normalizeMemberId(miembro);
            const map = tipo === 'privilegio' ? this.gestionMiembrosPrivilegeDirection : this.gestionMiembrosRoleDirection;
            const direction = map[memberId] || 'bottom';
            return direction === 'top' ? 'gestion-miembros-pill__menu--top' : 'gestion-miembros-pill__menu--bottom';
        },
        toggleMiembroExpandido(miembro) {
            const memberId = this.normalizeMemberId(miembro);
            const isExpanded = Boolean(this.gestionMiembrosExpanded[memberId]);
            this.$set(this.gestionMiembrosExpanded, memberId, !isExpanded);
        },
        isMiembroExpandido(miembro) {
            const memberId = this.normalizeMemberId(miembro);
            return Boolean(this.gestionMiembrosExpanded[memberId]);
        },
        toggleRoleMenu(miembro) {
            if (!this.puedeGestionarRol(miembro) || this.isGestionMemberLoading(miembro)) {
                return;
            }
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return;
            }
            this.scrollGestionMiembroIntoView(miembro);
            this.$nextTick(() => {
                this.setDropdownDirection(miembro, 'rol');
                const isOpen = Boolean(this.gestionMiembrosRoleMenuOpen[memberId]);
                this.gestionMiembrosRoleMenuOpen = {};
                this.gestionMiembrosPrivilegeMenuOpen = {};
                if (!isOpen) {
                    this.$set(this.gestionMiembrosRoleMenuOpen, memberId, true);
                }
            });
        },
        isRoleMenuOpen(miembro) {
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return false;
            }
            return Boolean(this.gestionMiembrosRoleMenuOpen[memberId]);
        },
        getRoleOptions(miembro) {
            if (this.esMiembroCreador(miembro) || !this.puedeGestionarRol(miembro)) {
                return [];
            }
            return ['admin', 'miembro'];
        },
        formatRoleOption(role) {
            return role === 'admin' ? 'Admin' : 'Miembro';
        },
        isCurrentRole(miembro, role) {
            if (!role) {
                return false;
            }
            const target = role.toLowerCase();
            if (this.esMiembroCreador(miembro)) {
                return target === 'creador';
            }
            return this.isMemberAdmin(miembro) ? target === 'admin' : target === 'miembro';
        },
        async selectMemberRole(miembro, role) {
            if (!this.puedeGestionarRol(miembro) || this.isGestionMemberLoading(miembro)) {
                return;
            }
            if (!this.grupoSeleccionado || !this.grupoSeleccionado.id_grupo) {
                return;
            }
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo identificar al miembro.',
                    background: '#F1928D'
                });
                return;
            }
            const targetRole = typeof role === 'string' ? role.toLowerCase() : '';
            if (!['admin', 'miembro'].includes(targetRole)) {
                return;
            }
            if (this.isCurrentRole(miembro, targetRole)) {
                this.closeRoleMenu(memberId);
                return;
            }
            const actorId = Number(this.currentUserId || 0);
            if (!actorId) {
                this.showToast({
                    icon: 'info',
                    title: 'Inicia sesión para gestionar miembros.',
                    background: '#f57d76',
                    color: '#f5f5f7'
                });
                return;
            }

            this.$set(this.gestionMiembrosActionLoading, memberId, true);

            try {
                const url = `${this.global_apiserver}/public/blogui/grupos/${this.grupoSeleccionado.id_grupo}/miembros/${memberId}/actualizar-rol`;
                const response = await axios.put(url, {
                    actor_id: actorId,
                    rol: targetRole
                });

                if (response?.data?.response === 'success') {
                    this.applyGestionMemberRoleUpdate(memberId, targetRole);
                    this.showToast({
                        icon: 'success',
                        title: response.data.message || 'Rol actualizado correctamente.',
                        background: '#1f8f5b',
                        color: '#ffffff'
                    });
                } else {
                    const message = response?.data?.message || 'No se pudo actualizar el rol.';
                    this.showToast({
                        icon: 'error',
                        title: 'Error',
                        html: message,
                        background: '#F1928D'
                    });
                }
            } catch (error) {
                const message = error?.response?.data?.message || 'No se pudo actualizar el rol.';
                this.showToast({
                    icon: 'error',
                    title: 'Error',
                    html: message,
                    background: '#F1928D'
                });
            } finally {
                this.$delete(this.gestionMiembrosActionLoading, memberId);
                this.closeRoleMenu(memberId);
            }
        },
        closeRoleMenu(memberId) {
            if (!memberId) {
                this.gestionMiembrosRoleMenuOpen = {};
                return;
            }
            this.$delete(this.gestionMiembrosRoleMenuOpen, memberId);
        },
        applyGestionMemberRoleUpdate(memberId, nuevoRol) {
            this.patchGestionMiembro(memberId, { rol: nuevoRol });
            if (Array.isArray(this.miembrosGrupo)) {
                const idx = this.miembrosGrupo.findIndex(miembro => this.normalizeMemberId(miembro) === Number(memberId));
                if (idx !== -1) {
                    const updated = {
                        ...this.miembrosGrupo[idx],
                        rol: nuevoRol,
                        ROL: nuevoRol
                    };
                    this.$set(this.miembrosGrupo, idx, updated);
                }
            }
            if (Number(this.currentUserId || 0) === Number(memberId) && this.grupoSeleccionado) {
                this.grupoSeleccionado.rol_usuario_actual = nuevoRol;
                this.grupoSeleccionado.es_admin_actual = nuevoRol === 'admin';
            }
            this.rebuildMiembrosLists();
        },
        togglePrivilegeMenu(miembro) {
            if (!this.puedeGestionarPrivilegio(miembro) || this.isGestionPrivilegeLoading(miembro)) {
                return;
            }
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return;
            }
            this.scrollGestionMiembroIntoView(miembro);
            this.$nextTick(() => {
                this.setDropdownDirection(miembro, 'privilegio');
                const isOpen = Boolean(this.gestionMiembrosPrivilegeMenuOpen[memberId]);
                this.gestionMiembrosPrivilegeMenuOpen = {};
                this.gestionMiembrosRoleMenuOpen = {};
                if (!isOpen) {
                    this.$set(this.gestionMiembrosPrivilegeMenuOpen, memberId, true);
                }
            });
        },
        isPrivilegeMenuOpen(miembro) {
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return false;
            }
            return Boolean(this.gestionMiembrosPrivilegeMenuOpen[memberId]);
        },
        isCurrentPrivilege(miembro, privilegio) {
            if (!privilegio) {
                return false;
            }
            const current = this.getMemberPrivilege(miembro).toLowerCase();
            return current === privilegio.toLowerCase();
        },
        async selectMemberPrivilege(miembro, privilegio) {
            if (!this.puedeGestionarPrivilegio(miembro) || this.isGestionPrivilegeLoading(miembro)) {
                return;
            }
            if (!this.grupoSeleccionado || !this.grupoSeleccionado.id_grupo) {
                return;
            }
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo identificar al miembro.',
                    background: '#F1928D'
                });
                return;
            }
            const targetPrivilege = typeof privilegio === 'string' ? privilegio : '';
            if (!this.privilegeOptionsStatic.includes(targetPrivilege)) {
                return;
            }
            if (this.isCurrentPrivilege(miembro, targetPrivilege)) {
                this.closePrivilegeMenu(memberId);
                return;
            }
            const actorId = Number(this.currentUserId || 0);
            if (!actorId) {
                this.showToast({
                    icon: 'info',
                    title: 'Inicia sesión para gestionar miembros.',
                    background: '#f57d76',
                    color: '#f5f5f7'
                });
                return;
            }

            this.$set(this.gestionMiembrosPrivilegeLoading, memberId, true);

            try {
                const url = `${this.global_apiserver}/public/blogui/grupos/${this.grupoSeleccionado.id_grupo}/miembros/${memberId}/actualizar-privilegio`;
                const response = await axios.put(url, {
                    actor_id: actorId,
                    privilegio: targetPrivilege
                });

                if (response?.data?.response === 'success') {
                    this.applyGestionMemberPrivilegeUpdate(memberId, targetPrivilege);
                    this.showToast({
                        icon: 'success',
                        title: response.data.message || 'Privilegio actualizado correctamente.',
                        background: '#1f8f5b',
                        color: '#ffffff'
                    });
                } else {
                    const message = response?.data?.message || 'No se pudo actualizar el privilegio.';
                    this.showToast({
                        icon: 'error',
                        title: 'Error',
                        html: message,
                        background: '#F1928D'
                    });
                }
            } catch (error) {
                const message = error?.response?.data?.message || 'No se pudo actualizar el privilegio.';
                this.showToast({
                    icon: 'error',
                    title: 'Error',
                    html: message,
                    background: '#F1928D'
                });
            } finally {
                this.$delete(this.gestionMiembrosPrivilegeLoading, memberId);
                this.closePrivilegeMenu(memberId);
            }
        },
        closePrivilegeMenu(memberId) {
            if (!memberId) {
                this.gestionMiembrosPrivilegeMenuOpen = {};
                return;
            }
            this.$delete(this.gestionMiembrosPrivilegeMenuOpen, memberId);
        },
        applyGestionMemberPrivilegeUpdate(memberId, privilegio) {
            this.patchGestionMiembro(memberId, { privilegio });
            if (Array.isArray(this.miembrosGrupo)) {
                const idx = this.miembrosGrupo.findIndex(miembro => this.normalizeMemberId(miembro) === Number(memberId));
                if (idx !== -1) {
                    const updated = {
                        ...this.miembrosGrupo[idx],
                        privilegio,
                        PRIVILEGIO: privilegio
                    };
                    this.$set(this.miembrosGrupo, idx, updated);
                }
            }
        },
        async confirmExpulsarMiembro(miembro) {
            if (!this.puedeExpulsarMiembro(miembro) || this.isGestionMemberLoading(miembro)) {
                return;
            }
            const nombre = miembro?.nombre_usuario || miembro?.username || 'este miembro';
            const confirmMessage = {
                title: '¿Deseas expulsar a este miembro?',
                text: `Se eliminará a ${nombre} del grupo.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f57d76',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, expulsar',
                cancelButtonText: 'Cancelar',
                width: '400px',
                padding: '1rem',
                customClass: {
                    popup: 'swal2-small',
                    title: 'titulo-comentario-eliminar',
                    content: 'swal2-content-small',
                    container: 'swal2-gestion-miembros-expulsar'
                }
            };

            if (typeof Swal === 'undefined') {
                await this.expulsarMiembro(miembro);
                return;
            }

            const result = await Swal.fire(confirmMessage);
            if (result.isConfirmed) {
                await this.expulsarMiembro(miembro);
            }
        },
        async expulsarMiembro(miembro) {
            if (!this.grupoSeleccionado || !this.grupoSeleccionado.id_grupo) {
                return;
            }
            const actorId = Number(this.currentUserId || 0);
            if (!actorId) {
                this.showToast({
                    icon: 'info',
                    title: 'Inicia sesión para gestionar miembros.',
                    background: '#f57d76',
                    color: '#f5f5f7'
                });
                return;
            }
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                this.showToast({
                    icon: 'error',
                    title: 'No se pudo identificar al miembro.',
                    background: '#F1928D'
                });
                return;
            }

            this.$set(this.gestionMiembrosActionLoading, memberId, true);

            try {
                const url = `${this.global_apiserver}/public/blogui/grupos/${this.grupoSeleccionado.id_grupo}/miembros/${memberId}/expulsar?actor_id=${encodeURIComponent(actorId)}`;
                const response = await axios.delete(url);

                if (response?.data?.response === 'success') {
                    this.applyGestionMemberRemoval(miembro);
                    this.showToast({
                        icon: 'success',
                        title: response.data.message || 'Miembro expulsado correctamente.',
                        background: '#1f8f5b',
                        color: '#ffffff'
                    });
                } else {
                    const message = response?.data?.message || 'No se pudo expulsar al miembro.';
                    this.showToast({
                        icon: 'error',
                        title: 'Error',
                        html: message,
                        background: '#F1928D'
                    });
                }
            } catch (error) {
                const message = error?.response?.data?.message || 'No se pudo expulsar al miembro.';
                this.showToast({
                    icon: 'error',
                    title: 'Error',
                    html: message,
                    background: '#F1928D'
                });
            } finally {
                this.$delete(this.gestionMiembrosActionLoading, memberId);
            }
        },
        applyGestionMemberRemoval(miembro) {
            const memberId = this.normalizeMemberId(miembro);
            if (!memberId) {
                return;
            }
            const estado = typeof miembro?.estado === 'string' ? miembro.estado.toLowerCase() : '';
            this.removeGestionMiembroById(memberId);
            if (Array.isArray(this.miembrosGrupo)) {
                const index = this.miembrosGrupo.findIndex(entry => this.normalizeMemberId(entry) === memberId);
                if (index !== -1) {
                    this.miembrosGrupo.splice(index, 1);
                }
            }
            this.rebuildMiembrosLists();
            if (estado === 'aceptado' && this.grupoSeleccionado) {
                const current = Number(this.grupoSeleccionado.num_miembros || 0);
                this.grupoSeleccionado.num_miembros = Math.max(0, current - 1);
            }
            if (Number(this.currentUserId || 0) === Number(memberId) && this.grupoSeleccionado) {
                this.grupoSeleccionado.estado_miembro_actual = null;
                this.grupoSeleccionado.es_admin_actual = false;
            }
        },
        /**
         * Normaliza la URL del avatar de un miembro.
         * @param {string|null} foto Ruta absoluta o relativa del avatar.
         * @returns {string|null} URL lista para utilizar en la vista.
         */
        resolveMemberAvatar(foto) {
            if (!foto || foto === '' || String(foto).includes('undefined') || String(foto).includes('pixabay')) {
                return './assets/images/perfil_cuadrado.svg';
            }

            const fotoStr = String(foto);
            if (fotoStr.startsWith('http')) {
                return fotoStr;
            }
            if (fotoStr.includes('public/')) {
                const cleanPath = fotoStr.replace(/^\/+/, '');
                
                if (this.global_reposerver) {
                     const base = this.global_reposerver.replace(/\/$/, '');
                     if (cleanPath.startsWith(base)) return cleanPath;
                     return `${base}/${cleanPath}`;
                }
                return `/${cleanPath}`;
            }

            const cleanPath = fotoStr.replace(/^\/+/, '');
            if (this.global_reposerver) {
                const base = this.global_reposerver.replace(/\/$/, '');
                return `${base}/public/${cleanPath}`;
            }
            return `/public/${cleanPath}`;
        },
        /**
         * Sincroniza el bloqueo de scroll global según los modales abiertos.
         */
        updateBodyScrollLock() {
            const bodyClass = 'modal-open';
            if (this.showModal || this.modalMiembrosVisible || this.showEditGroupModal || this.gestionMiembrosModalVisible) {
                document.body.classList.add(bodyClass);
            } else {
                document.body.classList.remove(bodyClass);
            }
        },

    async onJoinGroup(group) {
        if (!this.isAuthenticated) {
            this.showToast({ icon: 'info', title: 'Inicia sesión para unirte.' });
            return;
        }


        this.$set(this.joinGroupLoading, group.id_grupo, true);

        try {
            const payload = {
                id_usuario: this.currentUserId
            };

            const response = await axios.post(
                `${this.global_apiserver}/public/blogui/grupos/${group.id_grupo}/miembros/unirse`,
                payload,
                { headers: { 'Content-Type': 'application/json' } }
            );


            if (response.data && response.data.response === 'success') {

                if (response.data.already_exists) {
                    this.showToast({
                        icon: 'info',
                        title: response.data.message || 'Ya eres miembro.',
                    });

                    group.estado_miembro_actual = response.data.data.estado;
                    
                } else {

                    this.showToast({
                        icon: 'success',
                        title: response.data.message || '¡Te has unido al grupo!',
                        background: '#1f8f5b',
                        color: '#ffffff',
                        timer: 5000
                    });

                    group.estado_miembro_actual = response.data.data.estado; 
                    group.id_membresia_actual = response.data.data.id_membresia;
                    group.num_miembros = Number(group.num_miembros) + 1;

                    if (this.grupoSeleccionado && Number(this.grupoSeleccionado.id_grupo) === Number(group.id_grupo) && this.grupoSeleccionado !== group) {
                        this.grupoSeleccionado.estado_miembro_actual = response.data.data.estado;
                        this.grupoSeleccionado.id_membresia_actual = response.data.data.id_membresia;
                        this.grupoSeleccionado.num_miembros = Number(this.grupoSeleccionado.num_miembros) + 1;
                    }
                }
            }

        } catch (error) {
            const message = error?.response?.data?.message || 'Ocurrió un error al unirte.';
            this.showToast({
                icon: 'error',
                title: 'Error',
                html: message,
                background: '#F1928D'
            });
        } finally {
            this.$set(this.joinGroupLoading, group.id_grupo, false);
        }
    },
    

    async onRequestJoinGroup(group) {
        if (!this.isAuthenticated) {
            this.showToast({ icon: 'info', title: 'Inicia sesión para solicitar unirte.' });
            return;
        }
        

        this.$set(this.joinGroupLoading, group.id_grupo, true);

        try {
            const payload = {
                id_usuario: this.currentUserId
            };

            const response = await axios.post(
                `${this.global_apiserver}/public/blogui/grupos/${group.id_grupo}/miembros/unirse`,
                payload,
                { headers: { 'Content-Type': 'application/json' } }
            );


            if (response.data && response.data.response === 'success') {
                
                if (response.data.already_exists) {
                     this.showToast({
                        icon: 'info',
                        title: response.data.message || 'Ya tienes una solicitud pendiente.',
                    });
                    group.estado_miembro_actual = response.data.data.estado;
                    
                } else {
                    this.showToast({
                        icon: 'success',
                        title: response.data.message || 'Solicitud enviada.',
                        background: '#1f8f5b',
                        color: '#ffffff'
                    });
 
                    group.estado_miembro_actual = response.data.data.estado; 
                    group.id_membresia_actual = response.data.data.id_membresia;

                    if (this.grupoSeleccionado && Number(this.grupoSeleccionado.id_grupo) === Number(group.id_grupo)) {
                        this.grupoSeleccionado.estado_miembro_actual = response.data.data.estado;
                        this.grupoSeleccionado.id_membresia_actual = response.data.data.id_membresia;
                    }
                }
            }


        } catch (error) {
            const message = error?.response?.data?.message || 'Ocurrió un error al enviar la solicitud.';
            this.showToast({
                icon: 'error',
                title: 'Error',
                html: message,
                background: '#F1928D'
            });
        } finally {
            this.$set(this.joinGroupLoading, group.id_grupo, false);
        }
    },

    crearPublicacionEnGrupo() {
        if (!this.grupoSeleccionado || !this.isAuthenticated) {
            this.showToast({
                icon: 'warning',
                title: 'Debes iniciar sesión para crear una publicación.',
                background: '#f57d76',
                color: '#f5f5f7'
            });
            return;
        }

        const idGrupo = Number(this.grupoSeleccionado.id_grupo || 0);
        if (!idGrupo || idGrupo <= 0) {
            this.showToast({
                icon: 'error',
                title: 'No se pudo identificar el grupo.',
                background: '#F1928D'
            });
            return;
        }

        if (!this.selectedGroupCanCreatePost) {
            this.showToast({
                icon: 'warning',
                title: 'No tienes permisos para crear publicaciones en este grupo.',
                background: '#f57d76',
                color: '#f5f5f7'
            });
            return;
        }

        window.location.href = `./crear-articulo?id_grupo=${idGrupo}`;
    },

    async onLeaveGroup(group) {
        // 1) Guard de sesión
        if (!this.isAuthenticated) {
            this.showToast({ icon: 'info', title: 'Inicia sesión para continuar.' });
            return;
        }

        // 2) Normaliza IDs
        const idGrupo   = Number(group?.id_grupo);
        const idUsuario = Number(this.currentUserId);
        if (!idGrupo || !idUsuario) {
            this.showToast({ icon: 'error', title: 'No se pudo procesar la salida (IDs inválidos).' });
            return;
        }

        const numMiembros = Number(group?.num_miembros || 0);
        const esMiembroAceptado = group?.estado_miembro_actual === 'aceptado';
        const esUltimoMiembro = esMiembroAceptado && (numMiembros <= 1);
        const isPending = group?.estado_miembro_actual === 'pendiente';

        const currentId = Number(this.currentUserId || 0);
        const creatorCandidates = [
            group?.id_creador,
            group?.creador_id,
            group?.id_usuario_creador
        ].map(value => Number(value || 0));
        const esCreador = creatorCandidates.some(value => value === currentId);

        if (esUltimoMiembro) {
        const result = await Swal.fire({
            title: '¿Salir y eliminar el grupo?',
            text: 'Eres el único miembro. Si sales, el grupo se eliminará permanentemente para todos.',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, salir y eliminar',
            cancelButtonText: 'Cancelar',
            customClass: { 
                popup: 'swal2-small', 
                title: 'titulo-comentario-eliminar', 
                content: 'swal2-content-small' 
            }
        });

            if (!result.isConfirmed) return;
            this.$set(this.joinGroupLoading, idGrupo, true);
            try {
                const url = `${this.global_apiserver}/public/blogui/grupos/eliminar-grupo/${idGrupo}`;
                const response = await axios.delete(url, {
                    data: { id_usuario: idUsuario },
                    headers: { 'Content-Type': 'application/json' }
                });
                if (response?.data?.response === 'success') {
                    this.showToast({
                        icon: 'success',
                        title: response.data.message || 'Grupo eliminado correctamente.',
                        background: '#1f8f5b',
                        color: '#ffffff'
                    });
                    this.closeGroupDetail(); 
                    if (this.isMisGruposActive) this.fetchMisGrupos(true);
                    if (this.isTodosGruposActive) this.fetchTodosGrupos(true);
                } else {
                    const msg = response?.data?.message || 'No se pudo eliminar el grupo.';
                    this.showToast({ icon: 'error', title: 'Error', html: msg, background: '#F1928D' });
                }
            } catch (error) {
                const message = error?.response?.data?.message || 'Ocurrió un error al eliminar el grupo.';
                this.showToast({ icon: 'error', title: 'Error', html: message, background: '#F1928D' });
            } finally {
                this.$set(this.joinGroupLoading, idGrupo, false);
            }

        } else {
            let titulo = isPending ? '¿Cancelar solicitud?' : '¿Salir del grupo?';
            let texto = isPending 
                ? 'Tu solicitud para unirte será cancelada.' 
                : (esCreador && numMiembros > 1 
                    ? 'Al abandonar el grupo, se transferirá automáticamente la propiedad al administrador más antiguo o, si no hay administradores, al miembro más antiguo.' 
                    : 'Ya no formarás parte de este grupo.');
            
            const confirmCfg = {
                title: titulo,
                text: texto,
                showCancelButton: true,
                confirmButtonColor: '#f1928D',
                cancelButtonColor: '#6c757d',
                confirmButtonText: isPending ? 'Sí, cancelar' : 'Sí, salir',
                cancelButtonText: 'No, mantener',
                customClass: { popup: 'swal2-small', title: 'titulo-comentario-eliminar', content: 'swal2-content-small' }
            };
            
            const result = await Swal.fire(confirmCfg);
            if (!result.isConfirmed) return;
            this.$set(this.joinGroupLoading, idGrupo, true);
            try {
                const url = `${this.global_apiserver}/public/blogui/grupos/${idGrupo}/miembros/eliminar-miembro/${idUsuario}?actor_id=${idUsuario}`;
                const response = await axios.delete(url, {
                    headers: { 'Content-Type': 'application/json' }
                });
                if (response?.data?.response === 'success') {
                    this.showToast({
                        icon: 'success',
                        title: response.data.message || (isPending ? 'Solicitud cancelada.' : 'Has salido del grupo.'),
                        background: '#1f8f5b',
                        color: '#ffffff',
                        timer: 5000
                    });
                    const eraAceptado = group?.estado_miembro_actual === 'aceptado';
                    
                    // Buscar el grupo en las listas para actualizar la misma referencia
                    let grupoEnTodosGrupos = null;
                    let grupoEnMisGrupos = null;
                    
                    if (this.todosGrupos && this.todosGrupos.length > 0) {
                        grupoEnTodosGrupos = this.todosGrupos.find(g => Number(g.id_grupo) === idGrupo);
                    }
                    if (this.misGrupos && this.misGrupos.length > 0) {
                        grupoEnMisGrupos = this.misGrupos.find(g => Number(g.id_grupo) === idGrupo);
                    }
                    
                    // Actualizar el objeto group (que puede ser la misma referencia que grupoEnTodosGrupos o grupoEnMisGrupos)
                    // Solo actualizar si no es la misma referencia que ya vamos a actualizar en las listas
                    if (group !== grupoEnTodosGrupos && group !== grupoEnMisGrupos) {
                        group.estado_miembro_actual = null;
                        group.id_membresia_actual = null;
                        if (eraAceptado) {
                            group.num_miembros = Math.max(0, Number(group.num_miembros || 0) - 1);
                        }
                    }

            // Actualizar grupo seleccionado si es el mismo (y no es ninguna de las referencias anteriores)
            if (this.grupoSeleccionado && Number(this.grupoSeleccionado.id_grupo) === idGrupo && 
                this.grupoSeleccionado !== group && 
                this.grupoSeleccionado !== grupoEnTodosGrupos && 
                this.grupoSeleccionado !== grupoEnMisGrupos) {
                this.grupoSeleccionado.estado_miembro_actual = null;
                this.grupoSeleccionado.id_membresia_actual = null;
                if (eraAceptado) {
                    this.grupoSeleccionado.num_miembros = Math.max(0, Number(this.grupoSeleccionado.num_miembros || 0) - 1);
                }
            }

                    if (isPending) {
                        // Actualizar grupos en las listas localmente sin recargar
                        if (grupoEnMisGrupos) {
                            grupoEnMisGrupos.estado_miembro_actual = null;
                            grupoEnMisGrupos.id_membresia_actual = null;
                        }
                        if (grupoEnTodosGrupos) {
                            grupoEnTodosGrupos.estado_miembro_actual = null;
                            grupoEnTodosGrupos.id_membresia_actual = null;
                        }
                    } else {
                        // Si era miembro aceptado, actualizar localmente sin recargar para evitar flasheo
                        // Actualizar solo una vez por referencia para evitar decrementar dos veces
                        if (grupoEnTodosGrupos) {
                            grupoEnTodosGrupos.estado_miembro_actual = null;
                            grupoEnTodosGrupos.id_membresia_actual = null;
                            if (eraAceptado) {
                                grupoEnTodosGrupos.num_miembros = Math.max(0, Number(grupoEnTodosGrupos.num_miembros || 0) - 1);
                            }
                        }
                        if (grupoEnMisGrupos && grupoEnMisGrupos !== grupoEnTodosGrupos) {
                            grupoEnMisGrupos.estado_miembro_actual = null;
                            grupoEnMisGrupos.id_membresia_actual = null;
                            if (eraAceptado) {
                                grupoEnMisGrupos.num_miembros = Math.max(0, Number(grupoEnMisGrupos.num_miembros || 0) - 1);
                            }
                        }
                        // Actualizar grupo seleccionado si es diferente a los anteriores
                        if (this.grupoSeleccionado && Number(this.grupoSeleccionado.id_grupo) === idGrupo &&
                            this.grupoSeleccionado !== grupoEnTodosGrupos && 
                            this.grupoSeleccionado !== grupoEnMisGrupos) {
                            this.grupoSeleccionado.estado_miembro_actual = null;
                            this.grupoSeleccionado.id_membresia_actual = null;
                            if (eraAceptado) {
                                this.grupoSeleccionado.num_miembros = Math.max(0, Number(this.grupoSeleccionado.num_miembros || 0) - 1);
                            }
                        }
                        if (this.grupoSeleccionado && this.grupoSeleccionado.id_grupo === idGrupo) {
                             this.closeGroupDetail();
                        }
                    }
                } else {
                    const msg = response?.data?.message || 'No se pudo procesar la salida.';
                    this.showToast({ icon: 'error', title: 'Error', html: msg, background: '#F1928D' });
                }
            } catch (error) {
                const message = error?.response?.data?.message || 'Ocurrió un error al procesar la salida.';
                this.showToast({ icon: 'error', title: 'Error', html: message, background: '#F1928D' });
            } finally {
                this.$set(this.joinGroupLoading, idGrupo, false);
            }
        }
    },
        handleSelectedGroupLeave() {
            if (!this.grupoSeleccionado) {
                return;
            }
            this.onLeaveGroup(this.grupoSeleccionado);
        },
        handleSelectedGroupJoin() {
            if (!this.grupoSeleccionado) {
                return;
            }
            const privacidad = typeof this.grupoSeleccionado.privacidad === 'string'
                ? this.grupoSeleccionado.privacidad.trim().toLowerCase()
                : '';
            if (privacidad === 'publico') {
                this.onJoinGroup(this.grupoSeleccionado);
            } else {
                this.onRequestJoinGroup(this.grupoSeleccionado);
            }
        },
        selectCategoria(categoria) {
            if (!categoria || !categoria.id) {
                return;
            }
            this.grupoSeleccionado = null;
            // Limpiar búsqueda para no arrastrar el término usado al filtrar categorías.
            this.terminoBusqueda = '';
            this.categoriaSeleccionada = categoria;
            // Cargar/actualizar los grupos para esta categoría usando el mismo flujo
            // tanto si viene desde card como desde búsqueda.
            if (!this.todosGruposLoaded || this.todosGrupos.length === 0) {
                this.fetchTodosGrupos(true);
            }
            this.$nextTick(() => {
                const gruposSection = this.$refs && this.$refs.gruposPorCategoriaSection;
                if (gruposSection && typeof gruposSection.focus === 'function') {
                    try {
                        gruposSection.focus({ preventScroll: true });
                    } catch (focusError) {
                        gruposSection.focus();
                    }
                }
                if (typeof window !== 'undefined' && typeof window.scrollTo === 'function') {
                    const container = gruposSection || this.$el || null;
                    let top = 0;
                    if (container && typeof container.getBoundingClientRect === 'function') {
                        const rect = container.getBoundingClientRect();
                        top = window.pageYOffset + rect.top;
                    } else if (container && typeof container.offsetTop === 'number') {
                        top = container.offsetTop;
                    }
                    window.scrollTo({ top: Math.max(0, top - 16), behavior: 'smooth' });
                }
            });
        },
        volverACategorias() {
            this.categoriaSeleccionada = null;
            this.grupoSeleccionado = null;
        },
        resolveBannerUrl(banner) {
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
        // Wrapper para mostrar toasts con SweetAlert2 en formato del sitio
        showToast(options) {
            if (typeof Swal === 'undefined') return;

            const timerValue = options.timer || 4000;

            Swal.fire({
            icon: options.icon || 'info',
            title: options.title || undefined,
            html: options.html || undefined,
            toast: true,
            position: 'top-right',
            showConfirmButton: false,
            timer: timerValue,
            timerProgressBar: true,
            background: options.background || '#f57d76', // rosita
            customClass: {
              popup: 'swal2-toast'
            }
            });
        },
async fetchPublicacionesGrupo(idGrupo) {
    this.publicacionesGrupoLoading = true;
    this.publicacionesGrupoError = '';
    this.publicacionesGrupo = [];

    try {
        const response = await axios.get(
            `${this.global_apiserver}/public/blogui/grupos-publicaciones/listar`,
            {
                params: {
                    id_grupo: idGrupo,
                    id_usuario: this.currentUserId
                }
            }
        );

        const data = response?.data;

        if (data?.response === 'success' && Array.isArray(data.data)) {
            
            this.publicacionesGrupo = data.data.map((pub, index) => {
                
                // 1. CORRECCIÓN FECHA:
                // El endpoint 'listar' devuelve 'ultima_interaccion' o 'fecha_publicacion'
                const rawDate = pub.ultima_interaccion || pub.fecha_publicacion || pub.fecha_creacion;
                let fechaParaUsar = ''; 
                if (rawDate) {
                    fechaParaUsar = rawDate.replace(/-/g, '/'); // Fix para Safari
                }

                // 2. LIMPIEZA DE CONTENIDO
                let contenidoRaw = pub.contenido || pub.descripcion || '';
                let textoLimpio = '';
                try {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(contenidoRaw, 'text/html');
                    textoLimpio = doc.body.textContent || "";
                    textoLimpio = textoLimpio.replace(/<[^>]*>?/gm, ''); 
                    if (textoLimpio.length > 160) textoLimpio = textoLimpio.substring(0, 160) + '...';
                } catch (e) {
                    textoLimpio = "Ver contenido...";
                }

                // 3. CORRECCIÓN DE DATOS (AUTOR Y FOTO):
                // Ahora leemos desde el objeto 'author' que manda el PHP, no desde la raíz
                const nombreAutor = pub.author?.nombre || 'Autor desconocido';
                const usuarioAutor = pub.author?.usuario || 'usuario';
                const fotoRaw = pub.author?.fotoPerfil || pub.author?.foto_perfil || null;
                
                // Procesamos la foto con tu helper
                let avatarUrl = this.resolveMemberAvatar(fotoRaw);

                // 4. CORRECCIÓN CATEGORÍA:
                // Leemos desde el objeto 'categoria'
                const nombreCategoria = pub.categoria?.nombre_categoria || 'General';

                // Stats
                const likes = Number(pub.likes_hilo || pub.likes || 0);
                const comentarios = Number(pub.comentarios_hilo || pub.comentarios || 0);
                const vistas = Number(pub.vistas || 0);
                const userLiked = Number(pub.ya_di_like || 0) > 0;

                return {
                    id: pub.id_articulo || pub.id,
                    titulo: pub.titulo || 'Sin título',
                    
                    contenido: textoLimpio,
                    contenidoCompleto: contenidoRaw,

                    fecha_publicacion: fechaParaUsar, // Fecha arreglada
                    
                    likes: likes,
                    comentarios: comentarios,
                    vistas: vistas,

                    isLike: userLiked,
                    mostrarComentarios: false,
                    nuevoComentario: '',
                    enviandoComentario: false,
                    mostrarHiloComentarios: false,
                    comentariosHilo: [],
                    cargandoComentarios: false,

                    author: {
                        id: pub.author?.id || 0,
                        nombre: nombreAutor,
                        username: usuarioAutor,
                        fotoPerfil: avatarUrl, // Foto corregida
                        verificado: (pub.author?.verificado == 1),
                        biografia: '',
                        seguidores: 0,
                        nombreCompleto: nombreAutor,
                        insignia: '0'
                    },

                    categoria: {
                        id: pub.categoria?.id || 0,
                        nombre_categoria: nombreCategoria // Categoría corregida
                    },

                    estado: 'publicado',
                    isSave: false,
                    privacidad: pub.privacidad || 'publico',
                    
                    grupo_origen: {
                        id: idGrupo,
                        nombre: this.grupoSeleccionado?.nombre_grupo || '',
                        mi_privilegio: this.grupoSeleccionado?.privilegio_usuario_actual || 'Lector',
                        mi_rol: this.grupoSeleccionado?.rol_usuario_actual || ''
                    },
                    
                    // Header info por defecto para evitar errores si no viene
                    header_info: pub.header_info || { type: 'NORMAL', data: {} } 
                };
            });
        } else {
            this.publicacionesGrupoError = data?.message || 'No hay publicaciones.';
        }
    } catch (error) {
        console.error('Error fetchPublicacionesGrupo:', error);
        this.publicacionesGrupoError = 'Error de conexión.';
    } finally {
        this.publicacionesGrupoLoading = false;
    }
},

async fetchFeedGlobal() {
    if (!this.isAuthenticated) return;
    
    this.feedGlobalLoading = true;
    this.feedGlobalError = '';

    try {
        const response = await axios.get(
            `${this.global_apiserver}/public/blogui/grupos-publicaciones/feed-mis-grupos`,
            { params: { id_usuario: this.currentUserId } }
        );

        const data = response?.data;

        if (data?.response === 'success' && Array.isArray(data.data)) {
            this.feedGlobal = data.data.map(pub => {
                
                // 1. Formatear Fecha
                const rawDate = pub.fecha_publicacion; 
                let fechaFormateada = '';
                if (rawDate) {
                    const d = new Date(rawDate.replace(/-/g, '/')); 
                    if (!isNaN(d.getTime())) {
                        fechaFormateada = rawDate; 
                    }
                }

                // 2. Foto Autor
                const rawFoto = pub.author?.fotoPerfil;
                let avatarUrl = this.resolveMemberAvatar(rawFoto);
                if (!avatarUrl) {
                    avatarUrl = 'https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png';
                }

                // 3. Mapeo del Objeto
                return {
                    grupo_origen: {
                        id: pub.grupo_origen.id, 
                        nombre: pub.grupo_origen.nombre,
                        mi_privilegio: pub.grupo_origen.mi_privilegio || 'Lector',
                        mi_rol: pub.grupo_origen.mi_rol || 'Miembro'
                    },
                    
                    header_info: {
                        type: pub.header_info?.type || 'NORMAL',
                        data: pub.header_info?.data || {}
                    },

                    id: pub.id_articulo,
                    titulo: pub.titulo,
                    contenido: pub.contenido || '',
                    fecha_publicacion: fechaFormateada,
                    
                    likes: Number(pub.likes || 0),
                    comentarios: Number(pub.comentarios || 0),
                    isLike: Number(pub.ya_di_like || 0) > 0, 
                    mostrarComentarios: false,             
                    nuevoComentario: '',               
                    enviandoComentario: false,
                    mostrarHiloComentarios: false,
                    comentariosHilo: [],
                    cargandoComentarios: false,          

                    categoria: {
                        nombre_categoria: pub.categoria?.nombre_categoria || 'General'
                    },
                    
                    author: {
                        id: pub.author.id,
                        nombre: pub.author.nombre,
                        username: pub.author.usuario,
                        fotoPerfil: avatarUrl, 
                        verificado: pub.author.verificado
                    },
                    
                    color_hex: pub.color_hex
                };
            });

        } else {
            this.feedGlobal = [];
        }

    } catch (error) {
        console.error('Error cargando feed global:', error);
        this.feedGlobalError = 'No se pudieron cargar las publicaciones recientes.';
    } finally {
        this.feedGlobalLoading = false;
    }
},
    puedeComentarEnPost(post) {
        if (!post) {
            return false;
        }

        if (this.canManageSolicitudes || this.currentUserIsGroupCreator) {
            return true;
        }

        let privilegio = 'Lector';
        let rol = '';

        if (post.grupo_origen && post.grupo_origen.mi_privilegio) {
            privilegio = post.grupo_origen.mi_privilegio;
            rol = post.grupo_origen.mi_rol || '';
        } else if (this.grupoSeleccionado) {
            privilegio = this.grupoSeleccionado.privilegio_usuario_actual || 'Lector';
            rol = this.grupoSeleccionado.rol_usuario_actual || '';
        } else {
            return false;
        }

        const privilegioNormalizado = String(privilegio).toLowerCase().trim();
        const rolNormalizado = String(rol).toLowerCase().trim();

        if (['admin', 'administrador', 'creador'].includes(rolNormalizado)) {
            return true;
        }

        return privilegioNormalizado === 'comentador' || privilegioNormalizado === 'escritor';
    },

    formatRelativeTime(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        const now = new Date();
        const secondsPast = (now.getTime() - date.getTime()) / 1000;

        if (secondsPast < 60) return 'Hace un momento';
        if (secondsPast < 3600) {
            const minutes = parseInt(secondsPast / 60);
            return `Hace ${minutes} minuto${minutes > 1 ? 's' : ''}`;
        }
        if (secondsPast <= 86400) {
            const hours = parseInt(secondsPast / 3600);
            return `Hace ${hours} hora${hours > 1 ? 's' : ''}`;
        }

        return date.toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' });
    },

    stripHtml(html) {
       if (!html) return '';
       let tmp = document.createElement("DIV");
       tmp.innerHTML = html;
       return tmp.textContent || tmp.innerText || "";
    },

async verUsuariosCompartieron(post) {
        this.modalSharesList = [];
        this.modalSharesVisible = true;
        this.modalSharesLoading = true;
        
        document.body.classList.add('modal-open');

        try {
            const response = await axios.get(
                `${this.global_apiserver}/public/blogui/grupos-publicaciones/obtener-compartidores`,
                { 
                    params: { 
                        id_grupo: post.grupo_origen.id,
                        id_articulo: post.id
                    } 
                }
            );
            
            if (response.data && response.data.response === 'success') {
                this.modalSharesList = response.data.data.map(u => ({
                    nombre: u.NOMBRE || 'Usuario',
                    // AQUÍ ESTÁ LA MAGIA: Usamos el método corregido
                    foto: this.resolveMemberAvatar(u.FOTO_PERFIL), 
                    fecha: this.formatShortTime(u.FECHA_PUBLICACION)
                }));
            }
        } catch (error) {
            console.error(error);
            this.showToast({icon:'error', title:'Error al cargar lista'});
        } finally {
            this.modalSharesLoading = false;
        }
    },

    closeModalShares() {
        this.modalSharesVisible = false;
        this.modalSharesList = [];
        document.body.classList.remove('modal-open');
    },

    formatShortTime(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString.replace(/-/g, '/'));
        const now = new Date();
        const seconds = (now.getTime() - date.getTime()) / 1000;
        
        if (seconds < 3600) return Math.floor(seconds / 60) + 'm';
        if (seconds < 86400) return Math.floor(seconds / 3600) + 'h';
        return Math.floor(seconds / 86400) + 'd';
    },

    async toggleLikeGrupo(post) {
        if (!this.isAuthenticated) {
            this.showToast({ icon: 'warning', title: 'Inicia sesión para interactuar.' });
            return;
        }

        const originalState = post.isLike;
        const originalCount = post.likes;

        post.isLike = !post.isLike;
        post.likes = post.isLike ? (originalCount + 1) : (originalCount - 1);

        let idGrupo = 0;
        if (post.grupo_origen && post.grupo_origen.id) {
            idGrupo = post.grupo_origen.id;
        } else if (this.grupoSeleccionado && this.grupoSeleccionado.id_grupo) {
            idGrupo = this.grupoSeleccionado.id_grupo;
        }

        try {
            const payload = {
                id_articulo: post.id,
                id_grupo: idGrupo,
                id_usuario: this.currentUserId
            };

            const response = await axios.post(
                `${this.global_apiserver}/public/blogui/grupos-publicaciones/like`,
                payload
            );

            if (response.data.response !== 'success') {
                throw new Error('Error del servidor');
            }
        } catch (error) {
            post.isLike = originalState;
            post.likes = originalCount;
            console.error(error);
            this.showToast({ icon: 'error', title: 'No se pudo registrar el like.' });
        }
    },

    irAArticulo: function(post) {
        let idGrupo = 0;
        if (post.grupo_origen && post.grupo_origen.id) {
            idGrupo = post.grupo_origen.id;
        } else if (this.grupoSeleccionado) {
            idGrupo = this.grupoSeleccionado.id_grupo;
        }

        let url = `articulo?id=${post.id}`;
        if (idGrupo > 0) {
            url += `&id_grupo=${idGrupo}`;
        }
        window.location.href = url;
    },

    async irAlHilo(post) {
        if (post.mostrarHiloComentarios === true) {
            this.$set(post, 'mostrarHiloComentarios', false);
            this.$set(post, 'cargandoComentarios', false);
            this.$set(post, 'comentariosHilo', []);
            this.$forceUpdate();
            return;
        }

        let idGrupo = 0;
        if (post.grupo_origen && post.grupo_origen.id) {
            idGrupo = post.grupo_origen.id;
        } else if (this.grupoSeleccionado) {
            idGrupo = this.grupoSeleccionado.id_grupo;
        }

        this.$set(post, 'cargandoComentarios', true);
        this.$set(post, 'mostrarHiloComentarios', true);

        try {
            const response = await axios.get(
                `${this.global_apiserver}/public/blogui/comentario`,
                {
                    params: {
                        id: post.id,
                        id_grupo: idGrupo,
                        usuario_actual: this.currentUserId
                    }
                }
            );

            if (response.data.response === 'success') {
                this.$set(post, 'comentariosHilo', response.data.data || []);
            } else {
                this.$set(post, 'comentariosHilo', []);
            }
        } catch (error) {
            this.$set(post, 'comentariosHilo', []);
            this.showToast({
                icon: 'error',
                title: 'Error al cargar comentarios'
            });
        } finally {
            this.$set(post, 'cargandoComentarios', false);
        }
    },

    toggleComentarios(post) {

    if (!this.isAuthenticated) {
        this.showToast({ icon: 'warning', title: 'Inicia sesión para comentar.' });
        return;
    }
   if (!this.puedeComentarEnPost(post)) {
        const privilegio = post.grupo_origen?.mi_privilegio || 'Lector';
        this.showToast({ 
            icon: 'info', 
            title: 'Modo Lector', 
            html: `Tu nivel de privilegios en este grupo (<strong>${privilegio}</strong>)<br>solo te permite leer y dar likes.` 
        });
        return;
    }

    post.mostrarComentarios = !post.mostrarComentarios;

    if (post.mostrarComentarios) {
        this.$nextTick(() => {
            const refName = 'inputComentario_' + post.id;
            const input = this.$refs[refName];
            if (Array.isArray(input) && input[0]) input[0].focus();
            else if (input) input.focus();
         });
       }
   },


async enviarComentarioInline(post) {
    const texto = post.nuevoComentario.trim();
    
    if (!texto) return; 

    if (!this.puedeComentarEnPost(post)) {
        this.showToast({ 
            icon: 'error', 
            title: 'Sin permisos',
            html: 'No tienes permisos para comentar en este grupo.' 
        });
        return;
    }

    let idGrupo = 0;
    if (post.grupo_origen && post.grupo_origen.id) {
        idGrupo = post.grupo_origen.id;
    } else if (this.grupoSeleccionado) {
        idGrupo = this.grupoSeleccionado.id_grupo;
    }

    post.enviandoComentario = true;

    try {
        const payload = {
            id_articulo: post.id,
            id_grupo: idGrupo,
            author: this.currentUserId,
            contenido: `<p>${texto}</p>`
        };

        const response = await axios.post(
            `${this.global_apiserver}/public/blogui/grupos-publicaciones/comentar`,
            payload
        );

        if (response.data.response === 'success') {
            // Éxito: Limpiar, cerrar y aumentar contador
            post.nuevoComentario = '';
            post.mostrarComentarios = false; // Opcional: ¿quieres que se cierre al enviar?
            post.comentarios = (Number(post.comentarios) || 0) + 1;
            
            this.showToast({ 
                icon: 'success', 
                title: 'Comentario enviado', 
                background: '#1f8f5b', 
                color: '#fff' 
            });
        } else {
            throw new Error(response.data.message || 'Error al comentar');
        }

    } catch (error) {
        console.error(error);
        this.showToast({ 
            icon: 'error', 
            title: 'No se pudo enviar el comentario' 
        });
    } finally {
        post.enviandoComentario = false;
    }
},

    calcularLink(noti) {
        const baseUrl = 'grupos';
        if (noti.TIPO === 'GROUP_REQUEST_PRIVATE') {
            return `${baseUrl}?id=${noti.ID_SUGGESTION}&tab=mis_grupos&ver_solicitudes=1`;
        }
        if (noti.TIPO === 'GROUP_ACCEPT_PRIVATE') {
            return `${baseUrl}?id=${noti.ID_SUGGESTION}&tab=mis_grupos`;
        }
        return `${baseUrl}?id=${noti.ID_SUGGESTION}`;
    }
},
    
    beforeDestroy() {
        // Limpia timers o peticiones pendientes
        if (this.misGruposDebounce) {
            clearTimeout(this.misGruposDebounce);
            this.misGruposDebounce = null;
        }
        if (this.todosGruposDebounce) {
            clearTimeout(this.todosGruposDebounce);
            this.todosGruposDebounce = null;
        }
        if (this.misGruposCancelToken) {
            this.misGruposCancelToken.cancel('component-destroyed');
            this.misGruposCancelToken = null;
        }
        if (this.todosGruposCancelToken) {
            this.todosGruposCancelToken.cancel('component-destroyed');
            this.todosGruposCancelToken = null;
        }
        // Asegura que no quede el body bloqueado si el componente se destruye con modal abierto
        document.body.classList.remove('modal-open');
        this.groupOptionsMenuOpen = false;
        if (typeof document !== 'undefined') {
            document.removeEventListener('click', this.handleOutsideGroupOptionsClick);
        }
    }
});
