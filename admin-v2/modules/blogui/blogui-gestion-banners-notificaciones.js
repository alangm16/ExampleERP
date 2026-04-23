axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaActual: 'banners',
        tableBanners: null,
        tableNotificaciones: null,
        challenges_lista: [],
        obj_banner: {
            ID: null,
            RUTA: '',
            TEXTO: '',
            TEXTO_HTML: '',
            ETAPA_CHALLENGE: '',
            ICONO: '',
            TEXTO_BOTON: '',
            URL_BOTON: '',
            TIPO: 'contextual',
            ID_CHALLENGE: null,
            MOSTRAR_TAG: 0,
            ABRIR_MODAL: 0,
            ACTIVO: 1,
            PRIORIDAD: 20,
            DISMISS_HOURS: 24
        },
        obj_notificacion: {
            ID: null,
            TITULO: '',
            TEXTO: '',
            TEXTO_HTML: '',
            ICONO: '',
            TIPO: 'custom',
            URL_REDIRECCION: '',
            ACTIVO: 1
        },
        modo_edicion: false,
        modo_edicion_notificacion: false,
        notificacionWizardStep: 1,
        notificacionData: null,
        usuariosPrueba: [],
        destinatariosFinales: [],
        usuariosSeleccionadosPruebaNotif: new Set(),
        usuariosSeleccionadosFinalesNotif: new Set(),
        datosUsuariosPruebaNotif: {},
        datosUsuariosFinalesNotif: {},
        iconoArchivoNotificacion: null,
        iconoNombreNotificacion: '',
        tipo_redireccion_notificacion: 'manual',
        id_redireccion_articulo: '',
        id_redireccion_challenge: '',
        id_redireccion_usuario: '',
        busqueda_articulo_redireccion: '',
        busqueda_challenge_redireccion: '',
        busqueda_usuario_redireccion: '',
        resultados_busqueda_articulo_redireccion: [],
        resultados_busqueda_challenge_redireccion: [],
        resultados_busqueda_usuario_redireccion: [],
        lista_articulos_completa: [],
        lista_challenges_completa: [],
        lista_usuarios_completa: []
    },
    mounted: function () {
        this.cargarBanners();
        this.cargarChallenges();
        this.cargarArticulosCompletos();
        this.cargarUsuariosCompletos();

        const th = this;

        $(document).on('click', '.btn-editar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.editar(id);
        });

        $(document).on('click', '.btn-eliminar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.eliminar(id);
        });

        $(document).on('click', '.btn-editar-notificacion', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.editarNotificacion(id);
        });

        $(document).on('click', '.btn-eliminar-notificacion', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.eliminarNotificacion(id);
        });
    },
    methods: {
        cargarChallenges: function () {
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges/lista/";
            axios.get(endpoint).then(response => {
                if (response.data.response === 'success') {
                    this.challenges = response.data.data || [];
                    this.challenges_lista = response.data.data || [];
                    this.lista_challenges_completa = response.data.data || [];
                }
            }).catch(error => {
                console.error("Error al cargar challenges:", error);
            });
        },

        cargarArticulosCompletos: function () {
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/allbloguis/";
            axios.get(endpoint).then(response => {
                if (response.data.success) {
                    this.lista_articulos_completa = response.data.data || [];
                }
            }).catch(() => {
                this.lista_articulos_completa = [];
            });
        },

        cargarUsuariosCompletos: function () {
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/allusuarios/";
            axios.get(endpoint).then(response => {
                if (response.data.response === 'success') {
                    this.lista_usuarios_completa = response.data.data || [];
                }
            }).catch(() => {
                this.lista_usuarios_completa = [];
            });
        },

        buscarArticulosRedireccion: function () {
            const busqueda = this.busqueda_articulo_redireccion.toLowerCase().trim();
            if (!busqueda) {
                this.resultados_busqueda_articulo_redireccion = [];
                return;
            }
            const resultados = this.lista_articulos_completa.filter(articulo => {
                const titulo = (articulo.TITULO || '').toLowerCase();
                const id = String(articulo.ID || '');
                return titulo.includes(busqueda) || id.includes(busqueda);
            }).slice(0, 10);
            this.resultados_busqueda_articulo_redireccion = resultados;
        },

        buscarChallengesRedireccion: function () {
            const busqueda = this.busqueda_challenge_redireccion.toLowerCase().trim();
            if (!busqueda) {
                this.resultados_busqueda_challenge_redireccion = [];
                return;
            }
            const resultados = this.lista_challenges_completa.filter(challenge => {
                const titulo = (challenge.TITULO || '').toLowerCase();
                const id = String(challenge.ID || '');
                return titulo.includes(busqueda) || id.includes(busqueda);
            }).slice(0, 10);
            this.resultados_busqueda_challenge_redireccion = resultados;
        },

        buscarUsuariosRedireccion: function () {
            const busqueda = this.busqueda_usuario_redireccion.toLowerCase().trim();
            if (!busqueda) {
                this.resultados_busqueda_usuario_redireccion = [];
                return;
            }
            const resultados = this.lista_usuarios_completa.filter(usuario => {
                const nombre = (usuario.NOMBRE || '').toLowerCase();
                const usuario_nombre = (usuario.USUARIO || '').toLowerCase();
                const email = (usuario.EMAIL || '').toLowerCase();
                const id = String(usuario.ID || '');
                return nombre.includes(busqueda) || usuario_nombre.includes(busqueda) || email.includes(busqueda) || id.includes(busqueda);
            }).slice(0, 10);
            this.resultados_busqueda_usuario_redireccion = resultados;
        },

        seleccionarArticuloRedireccion: function (articulo) {
            this.id_redireccion_articulo = articulo.ID;
            this.busqueda_articulo_redireccion = articulo.TITULO;
            this.resultados_busqueda_articulo_redireccion = [];
            this.actualizarURLRedireccion();
        },

        seleccionarChallengeRedireccion: function (challenge) {
            this.id_redireccion_challenge = challenge.ID;
            this.busqueda_challenge_redireccion = challenge.TITULO;
            this.resultados_busqueda_challenge_redireccion = [];
            this.actualizarURLRedireccion();
        },

        seleccionarUsuarioRedireccion: function (usuario) {
            this.id_redireccion_usuario = usuario.ID;
            this.busqueda_usuario_redireccion = usuario.NOMBRE;
            this.resultados_busqueda_usuario_redireccion = [];
            this.actualizarURLRedireccion();
        },

        normalizarIdChallenge: function () {
            if (this.obj_banner.ID_CHALLENGE === '' || this.obj_banner.ID_CHALLENGE === null || this.obj_banner.ID_CHALLENGE === 0) {
                this.obj_banner.ID_CHALLENGE = '';
            } else {
                this.obj_banner.ID_CHALLENGE = parseInt(this.obj_banner.ID_CHALLENGE);
            }
        },

        cambiarVista: function (vista) {
            if (this.vistaActual === vista) return;

            if (this.tableBanners) {
                this.tableBanners.destroy();
                this.tableBanners = null;
            }

            if (this.tableNotificaciones) {
                this.tableNotificaciones.destroy();
                this.tableNotificaciones = null;
            }

            this.vistaActual = vista;
            this.$nextTick(() => {
                if (vista === 'banners') {
                    this.cargarBanners();
                } else if (vista === 'notificaciones') {
                    this.cargarNotificaciones();
                }
            });
        },

        cargarBanners: function () {
            let th = this;
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/banners-contextuales/";

            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudieron cargar los banners: " + response.data.message, "error");
                    return;
                }
                if ($.fn.dataTable.isDataTable('#datatable-banners')) {
                    $('#datatable-banners').DataTable().destroy();
                }
                th.tableBanners = $('#datatable-banners').DataTable({
                    data: response.data.data,
                    pageLength: 50,
                    dom: 'lrtip',
                    lengthChange: false,
                    responsive: true,
                    searching: false,
                    order: [[5, 'desc']],
                    columns: [
                        { data: 'RUTA', className: 'text-center', render: function (data) { return data && data.trim() ? data : '<span class="text-muted">Global</span>'; } },
                        { data: 'TEXTO', render: function (data) { return data ? (data.length > 50 ? data.substring(0, 50) + '...' : data) : ''; } },
                        { data: 'ICONO', className: 'text-center', render: function (data) { return data || '—'; } },
                        { data: 'TEXTO_BOTON', className: 'text-center', render: function (data) { return data || '—'; } },
                        {
                            data: 'TIPO', className: 'text-center', render: function (data, type, full) {
                                if (data === 'challenge') {
                                    const etapa = full.ETAPA_CHALLENGE || '';
                                    const etapaLabels = {
                                        'discovery': 'Discovery',
                                        'pending': 'Pending',
                                        'progress': 'Progress',
                                        'article': 'Article'
                                    };
                                    return '<span class="label label-lg label-light-warning label-inline font-weight-bold">Challenge - ' + (etapaLabels[etapa] || etapa) + '</span>';
                                }
                                return '<span class="label label-lg label-light-info label-inline font-weight-bold">Contextual</span>';
                            }
                        },
                        { data: 'ACTIVO', className: 'text-center', render: function (data) { return data == 1 ? '<span class="label label-lg label-light-success label-inline font-weight-bold">Activo</span>' : '<span class="label label-lg label-light-danger label-inline font-weight-bold">Inactivo</span>'; } },
                        { data: null }
                    ],
                    language: {
                        info: "Mostrando _TOTAL_ banners",
                        infoEmpty: "No se encontraron banners",
                        zeroRecords: "No hay banners con los filtros aplicados",
                        emptyTable: "No hay banners configurados."
                    },
                    columnDefs: [{
                        targets: -1,
                        orderable: false,
                        render: (data, type, full) => {
                            return ` <div class="dropdown"> <button class="btn btn-sm btn-light-primary dropdown-toggle" type="button" data-toggle="dropdown">Acciones</button> <div class="dropdown-menu dropdown-menu-right"> <a class="dropdown-item btn-editar" href="#" data-id="${full.ID}">Editar</a> <div class="dropdown-divider"></div> <a class="dropdown-item btn-eliminar" href="#" data-id="${full.ID}">Eliminar</a> </div> </div>`
                        }
                    }]
                });
            }).catch(error => Swal.fire("Error Crítico", "Falló la comunicación con el servidor.", "error"));
        },

        show_modal_insertar: function () {
            this.modo_edicion = false;
            this.obj_banner = {
                ID: null,
                RUTA: '',
                TEXTO: '',
                TEXTO_HTML: '',
                ETAPA_CHALLENGE: '',
                ICONO: '',
                TEXTO_BOTON: '',
                URL_BOTON: '',
                TIPO: 'contextual',
                ID_CHALLENGE: null,
                MOSTRAR_TAG: 0,
                ABRIR_MODAL: 0,
                ACTIVO: 1,
                PRIORIDAD: 20,
                DISMISS_HOURS: 24
            };
            this.cargarChallenges();
            this.$nextTick(() => {
                setTimeout(() => {
                    const modalElement = document.getElementById('vue-modal-insertar-editar');
                    if (modalElement && typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                        jQuery('#modal-titulo').text('Nuevo banner');
                        jQuery('#vue-modal-insertar-editar').modal('show');
                    } else {
                        Swal.fire("Error", "No se pudo abrir el modal. Verifica que jQuery esté cargado.", "error");
                    }
                    this.$nextTick(() => {
                        const editor = document.getElementById('editor-texto-banner');
                        if (editor) {
                            editor.innerHTML = '';
                            editor.focus();
                            const range = document.createRange();
                            const selection = window.getSelection();
                            range.selectNodeContents(editor);
                            range.collapse(false);
                            selection.removeAllRanges();
                            selection.addRange(range);
                        }
                    });
                }, 100);
            });
        },

        editar: function (id) {
            let th = this;
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/banners-contextuales/";

            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudo obtener el banner", "error");
                    return;
                }
                const banner = response.data.data.find(b => b.ID == id);
                if (!banner) {
                    Swal.fire("Error", "Banner no encontrado", "error");
                    return;
                }
                th.obj_banner = Object.assign({}, banner);
                if (!th.obj_banner.ID_CHALLENGE || th.obj_banner.ID_CHALLENGE === 0 || th.obj_banner.ID_CHALLENGE === '0' || th.obj_banner.ID_CHALLENGE === '') {
                    th.obj_banner.ID_CHALLENGE = '';
                } else {
                    th.obj_banner.ID_CHALLENGE = parseInt(th.obj_banner.ID_CHALLENGE);
                }
                if (!th.obj_banner.TEXTO_HTML) {
                    th.obj_banner.TEXTO_HTML = th.obj_banner.TEXTO || '';
                }
                th.modo_edicion = true;
                th.$nextTick(() => {
                    setTimeout(() => {
                        if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                            jQuery('#modal-titulo').text('Editar banner');
                            jQuery('#vue-modal-insertar-editar').modal('show');
                        } else {
                            Swal.fire("Error", "No se pudo abrir el modal. Verifica que jQuery esté cargado.", "error");
                        }
                        th.$nextTick(() => {
                            const editor = document.getElementById('editor-texto-banner');
                            if (editor) {
                                const contenido = th.obj_banner.TEXTO_HTML || th.obj_banner.TEXTO || '';
                                editor.innerHTML = contenido;
                                const range = document.createRange();
                                const selection = window.getSelection();
                                range.selectNodeContents(editor);
                                range.collapse(false);
                                selection.removeAllRanges();
                                selection.addRange(range);
                            }
                        });
                    }, 100);
                });
            }).catch(error => Swal.fire("Error", "No se pudo obtener el banner", "error"));
        },

        aplicarFormato: function (comando) {
            document.execCommand(comando, false, null);
            this.actualizarTextoEditor();
        },

        insertarVariable: function (variable) {
            const editor = document.getElementById('editor-texto-banner');
            if (editor) {
                editor.focus();
                const selection = window.getSelection();
                if (selection.rangeCount > 0) {
                    const range = selection.getRangeAt(0);
                    range.deleteContents();
                    const textNode = document.createTextNode(variable);
                    range.insertNode(textNode);
                    range.setStartAfter(textNode);
                    range.collapse(true);
                    selection.removeAllRanges();
                    selection.addRange(range);
                } else {
                    const range = document.createRange();
                    range.selectNodeContents(editor);
                    range.collapse(false);
                    const textNode = document.createTextNode(variable);
                    range.insertNode(textNode);
                    range.setStartAfter(textNode);
                    range.collapse(true);
                    selection.removeAllRanges();
                    selection.addRange(range);
                }
                this.actualizarTextoEditor();
            }
        },

        actualizarTextoEditor: function () {
            const editor = document.getElementById('editor-texto-banner');
            if (editor) {
                let htmlContent = editor.innerHTML;
                htmlContent = htmlContent.replace(/<b\b([^>]*)>/gi, '<strong$1>');
                htmlContent = htmlContent.replace(/<\/b>/gi, '</strong>');
                this.obj_banner.TEXTO_HTML = htmlContent;
                this.obj_banner.TEXTO = editor.innerText || editor.textContent || '';
            }
        },

        manejarPegado: function (event) {
            event.preventDefault();
            const texto = (event.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, texto);
            this.actualizarTextoEditor();
        },

        guardar: function () {
            const editor = document.getElementById('editor-texto-banner');
            if (editor) {
                let htmlContent = editor.innerHTML;
                htmlContent = htmlContent.replace(/<b\b([^>]*)>/gi, '<strong$1>');
                htmlContent = htmlContent.replace(/<\/b>/gi, '</strong>');
                this.obj_banner.TEXTO_HTML = htmlContent;
                this.obj_banner.TEXTO = editor.innerText || editor.textContent || '';
            }

            if (this.obj_banner.TIPO === 'contextual' && (!this.obj_banner.RUTA || !this.obj_banner.RUTA.trim())) {
                Swal.fire("Error", "La ruta es obligatoria para banners contextuales", "error");
                return;
            }
            if (!this.obj_banner.TEXTO || !this.obj_banner.TEXTO.trim()) {
                Swal.fire("Error", "El texto del banner es obligatorio", "error");
                return;
            }
            if (this.obj_banner.TIPO === 'challenge') {
                const tieneRuta = this.obj_banner.RUTA && this.obj_banner.RUTA.trim();
                if (!tieneRuta) {
                    this.obj_banner.RUTA = null;
                    if (!this.obj_banner.ETAPA_CHALLENGE || !this.obj_banner.ETAPA_CHALLENGE.trim()) {
                        Swal.fire("Error", "La etapa del challenge es obligatoria para banners globales de challenge", "error");
                        return;
                    }
                }
            }

            let endpoint;
            let metodo;

            if (this.modo_edicion) {
                endpoint = GLOBAL_APISERVER + "/private/custom-blogui/banners-contextuales/update/";
                metodo = 'put';
            } else {
                endpoint = GLOBAL_APISERVER + "/private/custom-blogui/banners-contextuales/insert/";
                metodo = 'post';
            }

            const payload = Object.assign({}, this.obj_banner);
            let textoFinal = this.obj_banner.TEXTO_HTML && this.obj_banner.TEXTO_HTML.trim() ? this.obj_banner.TEXTO_HTML : this.obj_banner.TEXTO;
            textoFinal = textoFinal.replace(/<b\b([^>]*)>/gi, '<strong$1>');
            textoFinal = textoFinal.replace(/<\/b>/gi, '</strong>');
            payload.TEXTO = textoFinal;
            delete payload.TEXTO_HTML;

            if (!payload.ID_CHALLENGE || payload.ID_CHALLENGE === '' || payload.ID_CHALLENGE === 0) {
                payload.ID_CHALLENGE = null;
            } else {
                payload.ID_CHALLENGE = parseInt(payload.ID_CHALLENGE);
            }
            if (!payload.PRIORIDAD) {
                payload.PRIORIDAD = 20;
            }
            if (payload.TIPO === 'challenge') {
                if (!payload.RUTA || payload.RUTA === '' || (typeof payload.RUTA === 'string' && payload.RUTA.trim() === '')) {
                    payload.RUTA = null;
                }
            }

            axios[metodo](endpoint, payload).then(response => {
                if (response.data.response === 'success') {
                    Swal.fire('¡Éxito!', response.data.message, 'success');
                    if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                        jQuery('#vue-modal-insertar-editar').modal('hide');
                    }
                    this.cargarBanners();
                } else {
                    Swal.fire('Error', response.data.message, 'error');
                }
            }).catch(error => {
                Swal.fire('Error de Conexión', 'No se pudo completar la acción.', 'error');
            });
        },

        eliminar: function (id) {
            let th = this;
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción eliminará el banner permanentemente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/banners-contextuales/delete/?id=" + id;
                    axios.delete(endpoint).then(response => {
                        if (response.data.response === 'success') {
                            Swal.fire('¡Éxito!', response.data.message, 'success');
                            th.cargarBanners();
                        } else {
                            Swal.fire('Error', response.data.message, 'error');
                        }
                    }).catch(error => {
                        Swal.fire('Error de Conexión', 'No se pudo completar la acción.', 'error');
                    });
                }
            });
        },

        cargarNotificaciones: function () {
            let th = this;
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/notificaciones-plantillas/";

            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudieron cargar las notificaciones: " + response.data.message, "error");
                    return;
                }
                if ($.fn.dataTable.isDataTable('#datatable-notificaciones')) {
                    $('#datatable-notificaciones').DataTable().destroy();
                }
                th.tableNotificaciones = $('#datatable-notificaciones').DataTable({
                    data: response.data.data,
                    pageLength: 50,
                    dom: 'lrtip',
                    lengthChange: false,
                    responsive: true,
                    searching: false,
                    order: [[0, 'desc']],
                    columns: [
                        { data: 'TITULO', render: function (data) { return data ? (data.length > 50 ? data.substring(0, 50) + '...' : data) : ''; } },
                        { data: 'TEXTO', render: function (data) { return data ? (data.length > 50 ? data.substring(0, 50) + '...' : data) : ''; } },
                        {
                            data: 'ICONO', className: 'text-center', render: function (data) {
                                if (!data) return '—';
                                const iconUrl = data.startsWith('http') ? data : (GLOBAL_REPOSERVER + '/public/' + data);
                                return '<img src="' + iconUrl + '" alt="Icono" style="max-width: 32px; max-height: 32px; vertical-align: middle;">';
                            }
                        },
                        { data: 'TIPO', className: 'text-center', render: function (data) { return '<span class="label label-lg label-light-primary label-inline font-weight-bold">' + (data || 'custom') + '</span>'; } },
                        { data: null }
                    ],
                    language: {
                        info: "Mostrando _TOTAL_ notificaciones",
                        infoEmpty: "No se encontraron notificaciones",
                        zeroRecords: "No hay notificaciones con los filtros aplicados",
                        emptyTable: "No hay notificaciones configuradas."
                    },
                    columnDefs: [{
                        targets: -1,
                        orderable: false,
                        render: (data, type, full) => {
                            return ` <div class="dropdown"> <button class="btn btn-sm btn-light-primary dropdown-toggle" type="button" data-toggle="dropdown">Acciones</button> <div class="dropdown-menu dropdown-menu-right"> <a class="dropdown-item btn-editar-notificacion" href="#" data-id="${full.ID}">Editar</a> <div class="dropdown-divider"></div> <a class="dropdown-item btn-eliminar-notificacion" href="#" data-id="${full.ID}">Eliminar</a> </div> </div>`
                        }
                    }]
                });
            }).catch(error => Swal.fire("Error Crítico", "Falló la comunicación con el servidor.", "error"));
        },

        show_modal_insertar_notificacion: function () {
            this.modo_edicion_notificacion = false;
            this.obj_notificacion = {
                ID: null,
                TITULO: '',
                TEXTO: '',
                TEXTO_HTML: '',
                ICONO: '',
                TIPO: 'custom',
                URL_REDIRECCION: '',
                ACTIVO: 1
            };
            this.tipo_redireccion_notificacion = 'manual';
            this.id_redireccion_articulo = '';
            this.id_redireccion_challenge = '';
            this.id_redireccion_usuario = '';
            this.busqueda_articulo_redireccion = '';
            this.busqueda_challenge_redireccion = '';
            this.busqueda_usuario_redireccion = '';
            this.resultados_busqueda_articulo_redireccion = [];
            this.resultados_busqueda_challenge_redireccion = [];
            this.resultados_busqueda_usuario_redireccion = [];
            this.iconoArchivoNotificacion = null;
            this.iconoNombreNotificacion = '';
            const fileInput = document.getElementById('file-upload-icono-notificacion');
            if (fileInput) {
                fileInput.value = '';
            }
            this.$nextTick(() => {
                setTimeout(() => {
                    const modalElement = document.getElementById('vue-modal-notificacion');
                    if (modalElement && typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                        jQuery('#modal-titulo-notificacion').text('Nueva notificación');
                        jQuery('#vue-modal-notificacion').modal('show');
                    } else {
                        Swal.fire("Error", "No se pudo abrir el modal. Verifica que jQuery esté cargado.", "error");
                    }
                    this.$nextTick(() => {
                        const editor = document.getElementById('editor-texto-notificacion');
                        if (editor) {
                            editor.innerHTML = '';
                            editor.focus();
                            const range = document.createRange();
                            const selection = window.getSelection();
                            range.selectNodeContents(editor);
                            range.collapse(false);
                            selection.removeAllRanges();
                            selection.addRange(range);
                        }
                    });
                }, 100);
            });
        },

        editarNotificacion: function (id) {
            let th = this;
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/notificaciones-plantillas/";

            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudo obtener la notificación", "error");
                    return;
                }
                const notificacion = response.data.data.find(n => n.ID == id);
                if (!notificacion) {
                    Swal.fire("Error", "Notificación no encontrada", "error");
                    return;
                }
                th.obj_notificacion = Object.assign({}, notificacion);
                if (!th.obj_notificacion.TEXTO_HTML) {
                    th.obj_notificacion.TEXTO_HTML = th.obj_notificacion.TEXTO || '';
                }
                th.parsearURLRedireccion(notificacion.URL_REDIRECCION);
                th.iconoArchivoNotificacion = null;
                th.iconoNombreNotificacion = '';
                const fileInput = document.getElementById('file-upload-icono-notificacion');
                if (fileInput) {
                    fileInput.value = '';
                }
                th.modo_edicion_notificacion = true;
                th.$nextTick(() => {
                    setTimeout(() => {
                        if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                            jQuery('#modal-titulo-notificacion').text('Editar notificación');
                            jQuery('#vue-modal-notificacion').modal('show');
                        } else {
                            Swal.fire("Error", "No se pudo abrir el modal. Verifica que jQuery esté cargado.", "error");
                        }
                        th.$nextTick(() => {
                            const editor = document.getElementById('editor-texto-notificacion');
                            if (editor) {
                                const contenido = th.obj_notificacion.TEXTO_HTML || th.obj_notificacion.TEXTO || '';
                                editor.innerHTML = contenido;
                                const range = document.createRange();
                                const selection = window.getSelection();
                                range.selectNodeContents(editor);
                                range.collapse(false);
                                selection.removeAllRanges();
                                selection.addRange(range);
                            }
                        });
                    }, 100);
                });
            }).catch(error => Swal.fire("Error", "No se pudo obtener la notificación", "error"));
        },

        aplicarFormatoNotificacion: function (comando) {
            document.execCommand(comando, false, null);
            this.actualizarTextoEditorNotificacion();
        },

        actualizarTextoEditorNotificacion: function () {
            const editor = document.getElementById('editor-texto-notificacion');
            if (editor) {
                let htmlContent = editor.innerHTML;
                htmlContent = htmlContent.replace(/<b\b([^>]*)>/gi, '<strong$1>');
                htmlContent = htmlContent.replace(/<\/b>/gi, '</strong>');
                this.obj_notificacion.TEXTO_HTML = htmlContent;
                this.obj_notificacion.TEXTO = editor.innerText || editor.textContent || '';
            }
        },

        manejarPegadoNotificacion: function (event) {
            event.preventDefault();
            const texto = (event.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, texto);
            this.actualizarTextoEditorNotificacion();
        },

        onFileChangeIconoNotificacion: function (e) {
            const f = e.target.files[0];
            if (!f) {
                this.iconoArchivoNotificacion = null;
                this.iconoNombreNotificacion = '';
                return;
            }

            if (f.type !== 'image/svg+xml' && !f.name.toLowerCase().endsWith('.svg')) {
                Swal.fire('Error', 'Solo se permiten archivos SVG.', 'error');
                e.target.value = null;
                this.iconoArchivoNotificacion = null;
                this.iconoNombreNotificacion = '';
                return;
            }

            if (f.size > 5 * 1024 * 1024) {
                Swal.fire('Error', 'El archivo es demasiado grande (máx 5MB).', 'error');
                e.target.value = null;
                this.iconoArchivoNotificacion = null;
                this.iconoNombreNotificacion = '';
                return;
            }

            this.iconoArchivoNotificacion = f;
            this.iconoNombreNotificacion = f.name;
        },

        actualizarURLRedireccion: function () {
            if (this.tipo_redireccion_notificacion === 'ninguna') {
                this.obj_notificacion.URL_REDIRECCION = '';
                return;
            }

            if (this.tipo_redireccion_notificacion === 'manual') {
                return;
            }

            if (this.tipo_redireccion_notificacion === 'articulo' && this.id_redireccion_articulo) {
                this.obj_notificacion.URL_REDIRECCION = `articulo?id=${this.id_redireccion_articulo}`;
            } else if (this.tipo_redireccion_notificacion === 'challenge' && this.id_redireccion_challenge) {
                this.obj_notificacion.URL_REDIRECCION = `challenges?share=${this.id_redireccion_challenge}`;
            } else if (this.tipo_redireccion_notificacion === 'usuario' && this.id_redireccion_usuario) {
                this.obj_notificacion.URL_REDIRECCION = `perfil?id=${this.id_redireccion_usuario}`;
            } else {
                this.obj_notificacion.URL_REDIRECCION = '';
            }
        },

        parsearURLRedireccion: function (url) {
            if (!url || !url.trim()) {
                this.tipo_redireccion_notificacion = 'manual';
                this.id_redireccion_articulo = '';
                this.id_redireccion_challenge = '';
                this.id_redireccion_usuario = '';
                this.busqueda_articulo_redireccion = '';
                this.busqueda_challenge_redireccion = '';
                this.busqueda_usuario_redireccion = '';
                return;
            }

            if (url.includes('articulo?id=')) {
                const match = url.match(/articulo\?id=(\d+)/);
                if (match) {
                    this.tipo_redireccion_notificacion = 'articulo';
                    this.id_redireccion_articulo = match[1];
                    const articulo = this.lista_articulos_completa.find(a => a.ID == match[1]);
                    this.busqueda_articulo_redireccion = articulo ? articulo.TITULO : '';
                    this.id_redireccion_challenge = '';
                    this.id_redireccion_usuario = '';
                    this.busqueda_challenge_redireccion = '';
                    this.busqueda_usuario_redireccion = '';
                } else {
                    this.tipo_redireccion_notificacion = 'manual';
                }
            } else if (url.includes('challenges?share=')) {
                const match = url.match(/challenges\?share=(\d+)/);
                if (match) {
                    this.tipo_redireccion_notificacion = 'challenge';
                    this.id_redireccion_challenge = match[1];
                    const challenge = this.lista_challenges_completa.find(c => c.ID == match[1]);
                    this.busqueda_challenge_redireccion = challenge ? challenge.TITULO : '';
                    this.id_redireccion_articulo = '';
                    this.id_redireccion_usuario = '';
                    this.busqueda_articulo_redireccion = '';
                    this.busqueda_usuario_redireccion = '';
                } else {
                    this.tipo_redireccion_notificacion = 'manual';
                }
            } else if (url.includes('perfil?id=')) {
                const match = url.match(/perfil\?id=(\d+)/);
                if (match) {
                    this.tipo_redireccion_notificacion = 'usuario';
                    this.id_redireccion_usuario = match[1];
                    const usuario = this.lista_usuarios_completa.find(u => u.ID == match[1]);
                    this.busqueda_usuario_redireccion = usuario ? usuario.NOMBRE : '';
                    this.id_redireccion_articulo = '';
                    this.id_redireccion_challenge = '';
                    this.busqueda_articulo_redireccion = '';
                    this.busqueda_challenge_redireccion = '';
                } else {
                    this.tipo_redireccion_notificacion = 'manual';
                }
            } else {
                this.tipo_redireccion_notificacion = 'manual';
                this.id_redireccion_articulo = '';
                this.id_redireccion_challenge = '';
                this.id_redireccion_usuario = '';
                this.busqueda_articulo_redireccion = '';
                this.busqueda_challenge_redireccion = '';
                this.busqueda_usuario_redireccion = '';
            }
        },

        guardarNotificacion: async function () {
            this.actualizarURLRedireccion();

            const editor = document.getElementById('editor-texto-notificacion');
            if (editor) {
                let htmlContent = editor.innerHTML;
                htmlContent = htmlContent.replace(/<b\b([^>]*)>/gi, '<strong$1>');
                htmlContent = htmlContent.replace(/<\/b>/gi, '</strong>');
                this.obj_notificacion.TEXTO_HTML = htmlContent;
                this.obj_notificacion.TEXTO = editor.innerText || editor.textContent || '';
            }

            if (!this.obj_notificacion.TITULO || !this.obj_notificacion.TITULO.trim()) {
                Swal.fire("Error", "El título de la notificación es obligatorio", "error");
                return;
            }
            if (!this.obj_notificacion.TEXTO || !this.obj_notificacion.TEXTO.trim()) {
                Swal.fire("Error", "El texto de la notificación es obligatorio", "error");
                return;
            }

            let iconoNombreFinal = this.obj_notificacion.ICONO || null;

            if (this.iconoArchivoNotificacion) {
                try {
                    const formData = new FormData();
                    formData.append("myFile", this.iconoArchivoNotificacion);

                    const uploadResponse = await axios.post(
                        GLOBAL_APISERVER + "/public/repository/upload/",
                        formData,
                        { headers: { "Content-Type": "multipart/form-data" } }
                    );

                    if (uploadResponse.data.response === "ok") {
                        iconoNombreFinal = uploadResponse.data.filename;
                    } else {
                        throw new Error("Error en respuesta del servidor de upload");
                    }
                } catch (error) {
                    Swal.fire("Error", "Error al subir el icono SVG.", "error");
                    return;
                }
            }

            let endpoint;
            let metodo;

            if (this.modo_edicion_notificacion) {
                endpoint = GLOBAL_APISERVER + "/private/custom-blogui/notificaciones-plantillas/update/";
                metodo = 'put';
            } else {
                endpoint = GLOBAL_APISERVER + "/private/custom-blogui/notificaciones-plantillas/insert/";
                metodo = 'post';
            }

            const payload = Object.assign({}, this.obj_notificacion);
            let textoFinal = this.obj_notificacion.TEXTO_HTML && this.obj_notificacion.TEXTO_HTML.trim() ? this.obj_notificacion.TEXTO_HTML : this.obj_notificacion.TEXTO;
            textoFinal = textoFinal.replace(/<b\b([^>]*)>/gi, '<strong$1>');
            textoFinal = textoFinal.replace(/<\/b>/gi, '</strong>');
            payload.TEXTO = textoFinal;
            payload.ICONO = iconoNombreFinal;
            delete payload.TEXTO_HTML;

            if (!payload.TIPO) {
                payload.TIPO = 'custom';
            }

            axios[metodo](endpoint, payload).then(response => {
                if (response.data.response === 'success') {
                    if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                        jQuery('#vue-modal-notificacion').modal('hide');
                    }
                    if (this.modo_edicion_notificacion) {
                        Swal.fire('¡Éxito!', response.data.message, 'success');
                        this.cargarNotificaciones();
                    } else {
                        this.notificacionData = {
                            id: response.data.id || response.data.data.id,
                            titulo: payload.TITULO
                        };
                        this.inicializarWizardNotificacion();
                    }
                } else {
                    Swal.fire('Error', response.data.message, 'error');
                }
            }).catch(error => {
                Swal.fire('Error de Conexión', 'No se pudo completar la acción.', 'error');
            });
        },

        eliminarNotificacion: function (id) {
            let th = this;
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción eliminará la notificación permanentemente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/notificaciones-plantillas/delete/?id=" + id;
                    axios.delete(endpoint).then(response => {
                        if (response.data.response === 'success') {
                            Swal.fire('¡Éxito!', response.data.message, 'success');
                            th.cargarNotificaciones();
                        } else {
                            Swal.fire('Error', response.data.message, 'error');
                        }
                    }).catch(error => {
                        Swal.fire('Error de Conexión', 'No se pudo completar la acción.', 'error');
                    });
                }
            });
        },

        inicializarWizardNotificacion: function () {
            this.notificacionWizardStep = 1;
            let th = this;
            th.actualizarUIWizardNotificacion();
            this.cargarUsuariosPruebaNotificacion();

            $('#notif-btn-next').off('click').on('click', function () {
                th.handleNextNotificacion();
            });

            $('#notif-btn-prev').off('click').on('click', function () {
                if (th.notificacionWizardStep > 1) {
                    let nuevoPaso = th.notificacionWizardStep - 1;
                    th.notificacionWizardStep = nuevoPaso;
                    th.irPasoNotificacion(nuevoPaso);
                }
            });

            if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                jQuery('#wizard-notificacion-envio').modal('show');
            }
        },

        handleNextNotificacion: function () {
            let th = this;
            let count = '';
            let count2 = ' un';
            if (th.notificacionWizardStep === 1) {
                const seleccionadosPrueba = th.usuariosSeleccionadosPruebaNotif.size;
                if (seleccionadosPrueba === 0) {
                    Swal.fire('Atención', 'Debes seleccionar al menos un usuario de prueba', 'warning');
                    return;
                }
                if (seleccionadosPrueba > 1) {
                    count = 's';
                    count2 = 'n';
                }
                Swal.fire({
                    title: 'Confirmar envío de notificaciones de prueba',
                    text: `Se enviará${count2} notificación${count} a ${seleccionadosPrueba} usuario${count} de prueba. ¿Deseas continuar?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, enviar notificaciones',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        th.enviarNotificacionesPrueba();
                    }
                });
            } else if (th.notificacionWizardStep === 2) {
                th.validarPaso2Notificacion();
            } else if (th.notificacionWizardStep === 3) {
                th.iniciarEnvioMasivoNotificacion();
            }
        },

        irPasoNotificacion: function (paso) {
            this.notificacionWizardStep = paso;
            if (this.notificacionWizardStep < 1) this.notificacionWizardStep = 1;
            if (this.notificacionWizardStep > 5) this.notificacionWizardStep = 5;
            this.actualizarUIWizardNotificacion();
        },

        actualizarUIWizardNotificacion: function () {
            const wizardElement = document.getElementById("wizard-notificacion");
            if (!wizardElement) return;

            const wizardPanes = wizardElement.querySelectorAll(".wizard-pane");
            wizardPanes.forEach(el => {
                if (el && el.style) el.style.display = 'none';
            });

            const stepContainer = document.querySelector(`.wizard-content-step-${this.notificacionWizardStep}`);
            if (stepContainer && stepContainer.style) stepContainer.style.display = 'block';

            document.querySelectorAll("#wizard-notificacion .wizard-step").forEach((el, index) => {
                const step = index + 1;
                el.classList.remove("active", "completed");

                if (step === this.notificacionWizardStep) {
                    el.classList.add("active");
                } else if (step < this.notificacionWizardStep) {
                    el.classList.add("completed");
                }
            });

            const prevBtn = document.getElementById("notif-btn-prev");
            const nextBtn = document.getElementById("notif-btn-next");
            if (prevBtn) prevBtn.classList.toggle("d-none", this.notificacionWizardStep === 1);
            if (nextBtn) nextBtn.classList.toggle("d-none", this.notificacionWizardStep >= 5);
        },

        cerrarWizardNotificacion: function () {
            let th = this;
            if (th.notificacionWizardStep < 5) {
                Swal.fire({
                    title: '¿Cancelar envío?',
                    text: 'Si cancelas ahora, no se enviarán las notificaciones. ¿Deseas continuar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, cancelar',
                    cancelButtonText: 'No, continuar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                            jQuery('#wizard-notificacion-envio').modal('hide');
                        }
                        th.notificacionWizardStep = 1;
                        th.notificacionData = null;
                    }
                });
            } else {
                if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                    jQuery('#wizard-notificacion-envio').modal('hide');
                }
                th.notificacionWizardStep = 1;
                th.notificacionData = null;
            }
        },

        cargarUsuariosPruebaNotificacion: function () {
            let th = this;

            const tableWrapper = $('#datatable-notificacion-test').closest('.table-responsive');
            const loadingHTML = `
                <div class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        <p class="mt-3 text-muted">Cargando usuarios...</p>
                    </div>
                </div>
            `;

            const originalTableHTML = `
                <table class="table table-hover table-bordered" id="datatable-notificacion-test">
                    <thead class="thead-light">
                        <tr>
                            <th width="50" class="no-sort"><input type="checkbox" id="select-all-checkbox-test-notif"></th>
                            <th>Nombre</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            `;

            tableWrapper.html(loadingHTML);

            axios.get(`${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/`)
                .then(response => {
                    const usuarios = response.data.data;

                    tableWrapper.html(originalTableHTML);

                    if ($.fn.DataTable.isDataTable('#datatable-notificacion-test')) {
                        $('#datatable-notificacion-test').DataTable().destroy();
                    }

                    $('#datatable-notificacion-test').DataTable({
                        data: usuarios,
                        pageLength: 10,
                        columns: [
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                render: function (data, type, row) {
                                    th.datosUsuariosPruebaNotif[row.ID] = {
                                        id: row.ID,
                                        nombre: row.NOMBRE,
                                        email: row.EMAIL
                                    };
                                    return `
                                        <input type="checkbox"
                                            class="row-checkbox-test-notif"
                                            data-user-id="${row.ID}"
                                            data-user-name="${row.NOMBRE}"
                                            data-user-email="${row.EMAIL}">
                                    `;
                                }
                            },
                            { data: 'NOMBRE' },
                            { data: 'EMAIL' }
                        ],
                        columnDefs: [
                            { targets: 0, orderable: false, className: 'no-sort' }
                        ],
                        language: {
                            search: "Buscar:",
                            lengthMenu: "Mostrar _MENU_ registros",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios"
                        }
                    });

                    th.setupCheckboxHandlersPruebaNotificacion();
                })
                .catch(error => {
                    tableWrapper.html(originalTableHTML);
                    Swal.fire('Error', 'No se pudieron cargar usuarios de prueba', 'error');
                });
        },

        restaurarSeleccionesPruebaNotificacion: function () {
            let th = this;
            $('.row-checkbox-test-notif:visible').each(function () {
                const userId = parseInt($(this).data('user-id'));
                $(this).prop('checked', th.usuariosSeleccionadosPruebaNotif.has(userId));
            });

            const table = $('#datatable-notificacion-test').DataTable();
            const visibleIds = [];
            table.rows({ search: 'applied' }).data().each(function (row) {
                visibleIds.push(row.ID);
            });

            const allVisibleSelected = visibleIds.length > 0 && visibleIds.every(id => th.usuariosSeleccionadosPruebaNotif.has(id));
            $('#select-all-checkbox-test-notif').prop('checked', allVisibleSelected && visibleIds.length > 0);
        },

        setupCheckboxHandlersPruebaNotificacion: function () {
            let th = this;

            $('#select-all-checkbox-test-notif').off('change').on('change', function () {
                const isChecked = $(this).prop('checked');
                const table = $('#datatable-notificacion-test').DataTable();
                const tableData = table.rows({ search: 'applied' }).data();

                // VALIDACIÓN: Límite de 3 usuarios para pruebas
                if (isChecked && tableData.count() > 3) {
                    $(this).prop('checked', false);
                    Swal.fire('Límite excedido', 'Para las pruebas, el límite es de 3 usuarios.<br>Por favor selecciona los usuarios manualmente.', 'warning');
                    return;
                }

                tableData.each(function (row) {
                    const userId = parseInt(row.ID);
                    if (isChecked) {
                        th.usuariosSeleccionadosPruebaNotif.add(userId);
                        th.datosUsuariosPruebaNotif[userId] = {
                            id: userId,
                            nombre: row.NOMBRE,
                            email: row.EMAIL
                        };
                    } else {
                        th.usuariosSeleccionadosPruebaNotif.delete(userId);
                    }
                });

                $('.row-checkbox-test-notif:visible').prop('checked', isChecked);
                th.actualizarContadorPruebaNotificacion();
            });

            $(document).off('change', '.row-checkbox-test-notif').on('change', '.row-checkbox-test-notif', function () {
                const userId = parseInt($(this).data('user-id'));
                const isChecked = $(this).prop('checked');

                if (isChecked) {
                    if (th.usuariosSeleccionadosPruebaNotif.size >= 3) {
                        $(this).prop('checked', false);
                        Swal.fire('Límite excedido', 'Para las pruebas, el límite es de 3 usuarios.', 'warning');
                        return;
                    }
                    th.usuariosSeleccionadosPruebaNotif.add(userId);
                    th.datosUsuariosPruebaNotif[userId] = {
                        id: userId,
                        nombre: $(this).data('user-name'),
                        email: $(this).data('user-email')
                    };
                } else {
                    th.usuariosSeleccionadosPruebaNotif.delete(userId);
                    $('#select-all-checkbox-test-notif').prop('checked', false);
                }

                th.actualizarContadorPruebaNotificacion();
            });
        },

        actualizarContadorPruebaNotificacion: function () {
            const table = $('#datatable-notificacion-test').DataTable();
            const total = table.rows({ search: 'applied' }).count();
            const seleccionados = this.usuariosSeleccionadosPruebaNotif.size;
            $('#selected-count-test-notif').text(`${seleccionados} de ${total} usuarios seleccionados`);
        },

        guardarUsuariosPruebaNotificacion: function () {
            let th = this;
            th.usuariosPrueba = [];
            th.usuariosSeleccionadosPruebaNotif.forEach(userId => {
                if (th.datosUsuariosPruebaNotif[userId]) {
                    th.usuariosPrueba.push(th.datosUsuariosPruebaNotif[userId]);
                }
            });
        },

        enviarNotificacionesPrueba: function () {
            let th = this;
            th.guardarUsuariosPruebaNotificacion();
            th.guardarUsuariosPruebaNotificacion();

            if (th.usuariosPrueba.length > 3) {
                Swal.fire('Límite excedido', 'Para las pruebas, el límite es de 3 usuarios.<br>Por favor selecciona máximo 3 destinatarios.', 'warning');
                return;
            }

            const idsUsuarios = th.usuariosPrueba.map(u => u.id);

            Swal.fire({
                title: 'Enviando notificaciones de prueba',
                html: `
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;"></div>
                        <p class="mb-0">Se enviarán notificaciones a <strong>${idsUsuarios.length}</strong> usuarios</p>
                        <small class="text-muted">Por favor espera, esto puede tomar unos segundos...</small>
                    </div>
                `,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false
            });

            axios.post(`${GLOBAL_APISERVER}/private/custom-blogui/notificaciones/enviar-prueba/`, {
                id_plantilla: th.notificacionData.id,
                usuarios: idsUsuarios
            }).then(response => {
                Swal.close();
                const data = response.data.data;

                let detallesHTML = '';
                if (data.detalles && data.detalles.length > 0) {
                    detallesHTML = '<hr><div style="max-height: 200px; overflow-y: auto; text-align: left;"><small><strong>Detalles:</strong><br>';
                    data.detalles.forEach(detalle => {
                        detallesHTML += `<strong>${detalle.usuario}</strong>: ${detalle.mensaje}<br>`;
                    });
                    detallesHTML += '</small></div>';
                }

                Swal.fire({
                    icon: data.errores > 0 ? 'warning' : 'success',
                    title: 'Pruebas completadas',
                    html: `
                            <strong>Enviados exitosamente:</strong> ${data.enviados}<br>
                            <strong>Errores:</strong> ${data.errores}<br>
                            <strong>Total procesados:</strong> ${data.total}
                            ${detallesHTML}
                        `,
                    confirmButtonText: 'Paso 2: Destinatarios Finales',
                    width: '600px'
                }).then(() => {
                    th.notificacionWizardStep = 2;
                    th.irPasoNotificacion(2);
                    th.cargarDestinatariosFinalesNotificacion();
                });
            })
                .catch(error => {
                    Swal.close();
                    Swal.fire('Error', 'No se pudieron enviar las pruebas.', 'error');
                });
        },

        cargarDestinatariosFinalesNotificacion: function () {
            let th = this;

            axios.get(`${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/`)
                .then(response => {
                    const usuarios = response.data.data;

                    if ($.fn.DataTable.isDataTable('#datatable-notificacion-final')) {
                        $('#datatable-notificacion-final').DataTable().destroy();
                    }

                    $('#datatable-notificacion-final').DataTable({
                        data: usuarios,
                        pageLength: 10,
                        columns: [
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                render: function (data, type, row) {
                                    th.datosUsuariosFinalesNotif[row.ID] = {
                                        id: row.ID,
                                        nombre: row.NOMBRE,
                                        email: row.EMAIL
                                    };
                                    return `<input type="checkbox" class="row-checkbox-notif" data-user-id="${row.ID}" data-user-name="${row.NOMBRE}" data-user-email="${row.EMAIL}">`;
                                }
                            },
                            { data: 'NOMBRE' },
                            { data: 'EMAIL' }
                        ],
                        columnDefs: [
                            { targets: 0, orderable: false, className: 'no-sort' }
                        ],
                        language: {
                            search: "Buscar:",
                            lengthMenu: "Mostrar _MENU_ registros",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios"
                        },
                        drawCallback: function () {
                            th.restaurarSeleccionesFinalesNotificacion();
                        }
                    });

                    th.setupCheckboxHandlersFinalesNotificacion();
                })
                .catch(error => {
                    Swal.fire('Error', 'No se pudieron cargar destinatarios', 'error');
                });
        },

        restaurarSeleccionesFinalesNotificacion: function () {
            let th = this;
            $('.row-checkbox-notif:visible').each(function () {
                const userId = parseInt($(this).data('user-id'));
                $(this).prop('checked', th.usuariosSeleccionadosFinalesNotif.has(userId));
            });

            const table = $('#datatable-notificacion-final').DataTable();
            const visibleIds = [];
            table.rows({ search: 'applied' }).data().each(function (row) {
                visibleIds.push(row.ID);
            });

            const allVisibleSelected = visibleIds.length > 0 && visibleIds.every(id => th.usuariosSeleccionadosFinalesNotif.has(id));
            $('#select-all-checkbox-notif').prop('checked', allVisibleSelected && visibleIds.length > 0);
        },

        setupCheckboxHandlersFinalesNotificacion: function () {
            let th = this;

            $('#select-all-checkbox-notif').off('change').on('change', function () {
                const isChecked = $(this).prop('checked');
                const table = $('#datatable-notificacion-final').DataTable();
                const tableData = table.rows({ search: 'applied' }).data();

                tableData.each(function (row) {
                    const userId = parseInt(row.ID);
                    if (isChecked) {
                        th.usuariosSeleccionadosFinalesNotif.add(userId);
                        th.datosUsuariosFinalesNotif[userId] = {
                            id: userId,
                            nombre: row.NOMBRE,
                            email: row.EMAIL
                        };
                    } else {
                        th.usuariosSeleccionadosFinalesNotif.delete(userId);
                    }
                });

                $('.row-checkbox-notif:visible').prop('checked', isChecked);
                th.actualizarContadorNotificacion();
            });

            $(document).off('change', '.row-checkbox-notif').on('change', '.row-checkbox-notif', function () {
                const userId = parseInt($(this).data('user-id'));
                const isChecked = $(this).prop('checked');

                if (isChecked) {
                    th.usuariosSeleccionadosFinalesNotif.add(userId);
                    th.datosUsuariosFinalesNotif[userId] = {
                        id: userId,
                        nombre: $(this).data('user-name'),
                        email: $(this).data('user-email')
                    };
                } else {
                    th.usuariosSeleccionadosFinalesNotif.delete(userId);
                    $('#select-all-checkbox-notif').prop('checked', false);
                }

                th.actualizarContadorNotificacion();
            });
        },

        actualizarContadorNotificacion: function () {
            const table = $('#datatable-notificacion-final').DataTable();
            const total = table.rows({ search: 'applied' }).count();
            const seleccionados = this.usuariosSeleccionadosFinalesNotif.size;
            $('#selected-count-notif').text(`${seleccionados} de ${total} usuarios seleccionados`);
        },

        validarPaso2Notificacion: function () {
            let th = this;
            if (th.usuariosSeleccionadosFinalesNotif.size === 0) {
                Swal.fire('Atención', 'Debes seleccionar al menos un destinatario', 'warning');
                return;
            }

            th.destinatariosFinales = [];
            th.usuariosSeleccionadosFinalesNotif.forEach(userId => {
                if (th.datosUsuariosFinalesNotif[userId]) {
                    th.destinatariosFinales.push(th.datosUsuariosFinalesNotif[userId]);
                }
            });

            th.notificacionWizardStep = 3;
            th.irPasoNotificacion(3);
            th.mostrarConfirmacionNotificacion();
        },

        mostrarConfirmacionNotificacion: function () {
            let th = this;
            const totalDestinatarios = th.destinatariosFinales.length;
            const fechaActual = new Date().toLocaleDateString('es-MX', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            $('#total-destinatarios-notif').text(totalDestinatarios);
            $('#total-notificaciones-notif').text(totalDestinatarios);
            $('#fecha-envio-notif').text(fechaActual);

            $('#btn-confirmar-envio-notif').off('click').on('click', function () {
                th.iniciarEnvioMasivoNotificacion();
            });
        },

        iniciarEnvioMasivoNotificacion: function () {
            let th = this;
            Swal.fire({
                title: '¿Confirmar envío?',
                html: `Se enviarán <strong>${th.destinatariosFinales.length}</strong> notificaciones.<br><small class="text-muted">Esta acción no se puede deshacer.</small>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar',
            }).then((result) => {
                if (result.isConfirmed) {
                    th.notificacionWizardStep = 4;
                    th.irPasoNotificacion(4);
                    th.enviarNotificacionesMasivas();
                }
            });
        },

        enviarNotificacionesMasivas: function () {
            let th = this;
            const idsSeleccionados = th.destinatariosFinales.map(u => u.id);
            const totalDestinatarios = idsSeleccionados.length;

            let totalEnviados = 0;
            let totalErrores = 0;
            let detallesErrores = [];
            const tiempoInicio = Date.now();

            $('#notif-stat-pendientes').text(totalDestinatarios);

            function procesarLoteEnvio(pagina = 1) {
                axios.post(`${GLOBAL_APISERVER}/private/custom-blogui/notificaciones/enviar-masivo/`, {
                    id_plantilla: th.notificacionData.id,
                    usuarios: idsSeleccionados,
                    pagina: pagina
                })
                    .then(response => {
                        const data = response.data.data;
                        totalEnviados += data.enviados || 0;
                        totalErrores += data.errores || 0;

                        if (data.detalles && Array.isArray(data.detalles)) {
                            detallesErrores = detallesErrores.concat(data.detalles);
                        }

                        const procesados = totalEnviados + totalErrores;
                        const porcentaje = Math.min(100, Math.floor((procesados / totalDestinatarios) * 100));
                        const pendientes = Math.max(0, totalDestinatarios - procesados);

                        $('#notif-progress-bar').css('width', porcentaje + '%').text(porcentaje + '%');
                        $('#notif-progress-text').text(`Procesados: ${procesados} de ${totalDestinatarios}`);
                        $('#notif-stat-enviados').text(totalEnviados);
                        $('#notif-stat-errores').text(totalErrores);
                        $('#notif-stat-pendientes').text(pendientes);

                        if (data.terminado === false) {
                            procesarLoteEnvio(pagina + 1);
                        } else {
                            $('#notif-progress-bar').removeClass('progress-bar-animated').css('width', '100%').text('100%').css('background-color', '#0048bc');
                            const tiempoFin = Date.now();
                            const duracionSegundos = Math.floor((tiempoFin - tiempoInicio) / 1000);

                            setTimeout(() => {
                                th.mostrarResultadosNotificacion(totalEnviados, totalErrores, totalDestinatarios, duracionSegundos, detallesErrores);
                            }, 500);
                        }
                    })
                    .catch(error => {
                        const tiempoFin = Date.now();
                        const duracionSegundos = Math.floor((tiempoFin - tiempoInicio) / 1000);

                        Swal.fire({
                            icon: 'error',
                            title: 'Error en el envío',
                            html: `
                            Ocurrió un error durante el proceso en la página ${pagina}.<br>
                            <small class="text-muted">Enviados hasta ahora: ${totalEnviados}</small>
                        `,
                            confirmButtonText: 'Ver resultados parciales'
                        }).then(() => {
                            th.mostrarResultadosNotificacion(totalEnviados, totalErrores, totalDestinatarios, duracionSegundos, detallesErrores);
                        });
                    });
            }
            procesarLoteEnvio(1);
        },

        mostrarResultadosNotificacion: function (enviados, errores, total, duracion, detalles) {
            let th = this;
            this.notificacionWizardStep = 5;

            $('#progress-envio-container-notif').addClass('d-none');
            $('#notif-resultado-final').removeClass('d-none');

            $('#notif-result-total').text(total);
            $('#notif-result-ok').text(enviados);
            $('#notif-result-error').text(errores);
            $('#notif-result-duracion').text(duracion + 's');

            Swal.fire({
                icon: errores > 0 ? 'warning' : 'success',
                title: 'Envío Completado',
                html: `
                    <strong>Total procesados:</strong> ${total}<br>
                    <strong>Enviados exitosamente:</strong> ${enviados}<br>
                    <strong>Errores:</strong> ${errores}<br>
                    <strong>Duración:</strong> ${duracion}s
                `,
                confirmButtonText: 'Aceptar'
            }).then(() => {
                if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                    jQuery('#wizard-notificacion-envio').modal('hide');
                }
                th.cargarNotificaciones();
            });
        }
    },
    watch: {
        tipo_redireccion_notificacion: function (newVal) {
            this.actualizarURLRedireccion();
        },
        id_redireccion_articulo: function () {
            if (this.tipo_redireccion_notificacion === 'articulo') {
                this.actualizarURLRedireccion();
            }
        },
        id_redireccion_challenge: function () {
            if (this.tipo_redireccion_notificacion === 'challenge') {
                this.actualizarURLRedireccion();
            }
        },
        id_redireccion_usuario: function () {
            if (this.tipo_redireccion_notificacion === 'usuario') {
                this.actualizarURLRedireccion();
            }
        }
    }
});

var appSubheader = new Vue({
    el: '#kt_subheader',
    computed: {
        vistaActual: function () {
            return app ? app.vistaActual : 'banners';
        }
    },
    methods: {
        show_modal_insertar: function () {
            if (app) app.show_modal_insertar();
        },
        show_modal_insertar_notificacion: function () {
            if (app) app.show_modal_insertar_notificacion();
        }
    }
});

