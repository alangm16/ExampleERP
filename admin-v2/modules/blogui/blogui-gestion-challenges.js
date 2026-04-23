axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var challengeData = {
    modoEdicion: false,
    challenge: {
        ID: null,
        TITULO: '',
        DESCRIPCION: '',
        TAG: '',
        REGLAS: [],
        CRITERIOS_EVALUACION: [],
        PREMIOS: [],
        ESTADO: 'activo',
        FECHA_INICIO: '',
        FECHA_FIN: '',
        ORGANIZADOR: '',
        ID_CATEGORIA: '',
        ENVIAR_CORREO: '',
        TIPO: 0
    },
    categorias: [],
    // Variables para imagen y cropper
    croppedPreviewSrc: '',
    archivoNombre: '',
    pendingFileForCrop: null,
    cropperInstance: null,
    totalPorcentaje: 0,
    // Gestión de ganadores en edición
    ganadores: [],
    participantes: [],
    publicacionesPorUsuario: {},
    // Variables para persistencia de selección de usuarios
    usuariosSeleccionadosPrueba: new Set(),
    usuariosSeleccionadosFinales: new Set(),
    datosUsuariosPrueba: {},
    datosUsuariosFinales: {}
};

var challengeDetallesData = {
    challengeDetalles: {
        TITULO: '',
        TAG: '',
        DESCRIPCION: '',
        ORGANIZADOR: '',
        FECHA_CREACION: '',
        REGLAS: '',
        CRITERIOS_EVALUACION: '',
        PREMIOS: ''
    },
    ganadores: []
};

var participantesData = {
    participantes: [],
    challengeTitulo: '',
    tableParticipantes: null
};


var appSubheader = new Vue({
    el: '#vue-subheader',
    data: {
        searchTerm: '',
        totalResultados: 0,
        vistaActual: 'challenges',
        filtroEstado: '',
        filtroCategoria: '',
        categorias: []
    },
    methods: {
        filtrarTabla: function () {
            app.filtrarTabla(this.searchTerm);
        },
        aplicarFiltros: function () {
            app.aplicarFiltros();
        },
        limpiarFiltros: function () {
            app.limpiarFiltros();
        }
    }
});

var appSubheaderActions = new Vue({
    el: '#vue-subheader-actions',
    data: {
        vistaActual: 'challenges'
    },
    methods: {
        mostrarModalNuevo: function () {
            app.mostrarModalNuevo();
        },
        exitWizard: function () {
            app.exitWizard();
        },
        enviarEmail: async function () {
            const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenge_email/";

            try {
                const response = await axios.get(endpoint, {});
                const data = response.data;

                if (data.status === "ok") {
                    const enviados = data.enviados || 0;
                    const omitidos = data.omitidos || 0;
                    const errores = data.errores?.length || 0;

                    toastr.success(`Correos enviados: ${enviados} | Omitidos: ${omitidos} | Errores: ${errores}`);
                } else {
                    toastr.warning(`Respuesta inesperada: ${JSON.stringify(data)}`);
                }
            } catch (error) {
                let msg = "Error al mandar los correos";
                if (error.response && error.response.data) {
                    msg += `: ${JSON.stringify(error.response.data)}`;
                } else if (error.message) {
                    msg += `: ${error.message}`;
                }
                toastr.error(msg);
            }
        }
    }
});

var appModalTitle = new Vue({
    el: '#vue-modal-title',
    data: challengeData
});

var appModal = new Vue({
    el: '#vue-modal',
    data: challengeData,
    methods: {
        guardarChallenge: function () {
            app.guardarChallenge();
        },

        cargarPublicacionesParaUsuario: function (idx) {
            app.cargarPublicacionesParaUsuario(idx);
        },

        agregarGanadorManual: function () {
            app.agregarGanadorManual();
        },

        eliminarGanadorManual: function (idx) {
            app.eliminarGanadorManual(idx);
        },

        limpiarGanador: function (idx) {
            app.limpiarGanador(idx);
        },

        // Métodos para manejar reglas
        agregarRegla: function () {
            this.challenge.REGLAS.push('');
        },
        eliminarRegla: function (index) {
            this.challenge.REGLAS.splice(index, 1);
        },

        // Métodos para manejar criterios
        agregarCriterio: function () {
            const criterios = this.challenge.CRITERIOS_EVALUACION;

            // Si no hay criterios, agrega el primero con 100%
            if (criterios.length === 0) {
                criterios.push({ texto: '', porcentaje: 100 });
                this.recalcularTotal();
                return;
            } else if (criterios.length > 0 && criterios.length <= 1) {
                criterios.push({ texto: '', porcentaje: 100 });
                criterios.forEach(c => (c.porcentaje = c.porcentaje / 2));
                this.recalcularTotal();
                return;
            } else {
                // Agrega el nuevo criterio con porcentaje inicial 0
                criterios.push({ texto: '', porcentaje: 0 });

                const total = 100;

                // Buscar el criterio con mayor porcentaje
                const maxCriterio = criterios.reduce((max, c) =>
                    c.porcentaje > max.porcentaje ? c : max
                );

                const otros = criterios.filter(c => c !== maxCriterio);

                // Si hay un dominante >= 50%, lo mantenemos y repartimos el resto
                if (maxCriterio.porcentaje >= 50 && otros.length > 0) {
                    const restante = total - maxCriterio.porcentaje;
                    const parte = restante / otros.length;
                    otros.forEach(c => (c.porcentaje = parte));
                }
                // Si no hay dominante, repartir equitativamente
                else {
                    const parte = total / criterios.length;
                    criterios.forEach(c => (c.porcentaje = parte));
                }

                // Redondear a 2 decimales para evitar acumulación
                criterios.forEach(c => c.porcentaje = Math.round(c.porcentaje * 100) / 100);

                this.recalcularTotal();
            }
        },
        eliminarCriterio: function (index) {
            const criterios = this.challenge.CRITERIOS_EVALUACION;

            // Eliminar el criterio seleccionado
            criterios.splice(index, 1);

            // Si ya no queda ninguno, salir
            if (criterios.length === 0) {
                this.recalcularTotal();
                return;
            }

            // Si solo queda uno, asignarle 100%
            if (criterios.length === 1) {
                criterios[0].porcentaje = 100;
                this.recalcularTotal();
                return;
            }

            const total = 100;

            // Buscar el criterio dominante actual (>= 50%)
            const maxCriterio = criterios.reduce((max, c) =>
                c.porcentaje > max.porcentaje ? c : max
            );

            const otros = criterios.filter(c => c !== maxCriterio);

            // Si hay un dominante >= 50%, lo conservamos y repartimos el resto
            if (maxCriterio.porcentaje >= 50 && otros.length > 0) {
                const restante = total - maxCriterio.porcentaje;
                const parte = restante / otros.length;
                otros.forEach(c => (c.porcentaje = parte));
            } else {
                // Si no hay dominante, repartir equitativamente entre todos
                const parte = total / criterios.length;
                criterios.forEach(c => (c.porcentaje = parte));
            }

            // Redondear a 2 decimales y recalcular total
            criterios.forEach(c => (c.porcentaje = Math.round(c.porcentaje * 100) / 100));

            this.recalcularTotal();
        },
        ajustarPorcentajes: function (index) {
            const total = this.challenge.CRITERIOS_EVALUACION.reduce((sum, crit) => sum + (crit.porcentaje || 0), 0);
            if (total > 100) {
                const exceso = total - 100;
                const critActual = this.challenge.CRITERIOS_EVALUACION[index];
                critActual.porcentaje = Math.max(0, critActual.porcentaje - exceso);
            }
            this.recalcularTotal();
        },
        recalcularTotal: function () {
            this.totalPorcentaje = this.challenge.CRITERIOS_EVALUACION.reduce((sum, crit) => sum + (crit.porcentaje || 0), 0);
        },

        normalizarTag: function () {
            let valor = challengeData.challenge.TAG || '';

            if (!valor) {
                return;
            }

            if (!valor.startsWith('#')) {
                valor = '#' + valor;
            }

            const tagSinHash = valor.slice(1);
            const pattern = /^[a-zA-Z0-9\u00C0-\u00FF.]+$/;

            if (tagSinHash && !pattern.test(tagSinHash)) {
                const tagLimpio = tagSinHash.replace(/[^a-zA-Z0-9\u00C0-\u00FF.]/g, '').replace(/\s/g, '');
                valor = '#' + tagLimpio;

                if (tagLimpio !== tagSinHash) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Etiqueta inválida',
                        text: 'Solo se permiten letras, números y puntos (.). No se permiten espacios.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            }

            if (valor.length > 31) {
                valor = valor.slice(0, 31);
            }

            valor = valor.trim();

            challengeData.challenge.TAG = valor;
        },

        // Métodos para manejar premios
        agregarPremio: function () {
            this.challenge.PREMIOS.push({ nombre: '', custom_nombre: '', descripcion: '', badge: '' });
        },
        eliminarPremio: function (index) {
            this.challenge.PREMIOS.splice(index, 1);
        },

        // Métodos para manejar imagen
        onFileChange: function (e) {
            const f = e.target.files[0];
            if (!f) return;
            e.target.value = null;

            // Validaciones
            if (!f.type.startsWith('image/')) {
                toastr.error('Solo se permiten imágenes.');
                return;
            }
            if (f.size > 10 * 1024 * 1024) {
                toastr.error('Archivo demasiado grande (máx 10MB).');
                return;
            }

            // Guardamos el archivo temporalmente y abrimos el modal
            this.pendingFileForCrop = f;
            this.archivoNombre = f.name;
            const reader = new FileReader();
            reader.onload = (ev) => {
                this.showCropperModal();
            };
            reader.readAsDataURL(f);
        },

        showCropperModal: function () {
            const self = this;
            $('#modalCropperAdmin').modal('show');
            $('#modalCropperAdmin').on('shown.bs.modal', function () {
                self.initCropper();
            });
        },

        initCropper: function () {
            const img = document.getElementById('cropperImageAdmin');
            if (!img || !this.pendingFileForCrop) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                img.src = e.target.result;

                setTimeout(() => {
                    if (this.cropperInstance) {
                        this.cropperInstance.destroy();
                        this.cropperInstance = null;
                    }

                    this.cropperInstance = new Cropper(img, {
                        aspectRatio: 3 / 2,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.8,
                        restore: false,
                        guides: true,
                        center: true,
                        highlight: true,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                        toggleDragModeOnDblclick: false,
                    });
                }, 200);
            };
            reader.readAsDataURL(this.pendingFileForCrop);
        },

        confirmCropAdmin: function () {
            if (!this.cropperInstance) return;

            const canvas = this.cropperInstance.getCroppedCanvas({
                width: 600,
                height: 400,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            if (canvas) {
                this.croppedPreviewSrc = canvas.toDataURL('image/jpeg', 0.8);
                $('#modalCropperAdmin').modal('hide');
                toastr.success('Imagen recortada correctamente');
            }
        },

        closeCropperAdmin: function () {
            if (this.cropperInstance) {
                this.cropperInstance.destroy();
                this.cropperInstance = null;
            }
            const img = document.getElementById('cropperImageAdmin');
            if (img) {
                img.src = '';
            }
            $('#modalCropperAdmin').modal('hide');
            $('#modalCropperAdmin').off('shown.bs.modal');
            this.pendingFileForCrop = null;
            this.archivoNombre = '';
        }
    }
});

var appModalDetalles = new Vue({
    el: '#vue-modal-detalles',
    data: challengeDetallesData,
    methods: {
        descargarImagen: function () {
            if (!this.challengeDetalles.IMAGEN_URL) {
                toastr.error("No hay imagen para descargar");
                return;
            }

            const link = document.createElement('a');
            link.href = this.challengeDetalles.IMAGEN_URL;
            link.download = `challenge_${this.challengeDetalles.TITULO.replace(/\s+/g, '_')}.jpg`;
            link.target = '_blank';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            toastr.success("Descargando imagen...");
        }
    }
});

var appModalParticipantes = new Vue({
    el: '#vue-modal-participantes',
    data: participantesData
});


var app = new Vue({
    el: '#vue-content',
    data: {
        vistaActual: 'challenges',
        tableChallenges: null,
        tableSolicitudes: null,
        challengesData: [],
        challengeCorreo: [],
        solicitudesData: [],
        categorias: [],
        wizardStep: null
    },
    mounted: async function () {
        await this.cargarCategorias();
        this.cargarChallenges();

        const th = this;

        $(document).on('click', '.btn-editar-challenge', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.editarChallenge(id);
        });

        $(document).on('click', '.btn-eliminar-challenge', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.eliminarChallenge(id);
        });

        $(document).on('click', '.btn-ver-detalles-challenge', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.verDetallesChallenge(id);
        });

        $(document).on('click', '.btn-ver-detalles', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.verDetalles(id);
        });

        $(document).on('click', '.btn-ver-participantes', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.verParticipantes(id);
        });

        $(document).on('click', '.btn-aprobar-solicitud', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.aprobarSolicitud(id);
        });

        $(document).on('click', '.btn-rechazar-solicitud', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            if (Number.isFinite(id)) th.rechazarSolicitud(id);
        });

    },
    methods: {
        cambiarVista: function (vista) {
            if (this.vistaActual === vista) return;

            // Destruir tablas existentes
            if (this.tableChallenges) {
                this.tableChallenges.destroy();
                this.tableChallenges = null;
            }
            if (this.tableSolicitudes) {
                this.tableSolicitudes.destroy();
                this.tableSolicitudes = null;
            }

            this.vistaActual = vista;
            appSubheader.vistaActual = vista;
            appSubheaderActions.vistaActual = vista;
            appSubheader.searchTerm = '';
            appSubheader.filtroEstado = '';
            appSubheader.filtroCategoria = '';

            this.$nextTick(() => {
                if (vista === 'challenges') {
                    this.cargarChallenges();
                } else if (vista === 'solicitudes') {
                    this.cargarSolicitudes();
                } else if (vista === 'wizard-email-challenge') {

                }
            });
        },

        cargarCategorias: async function () {
            let th = this;
            try {
                const response = await axios.get(GLOBAL_APISERVER + "/private/custom-blogui/categorias/");
                if (response.data.response === 'success') {
                    th.categorias = response.data.data;
                    challengeData.categorias = response.data.data;
                    appSubheader.categorias = response.data.data;
                }
            } catch (error) {
                console.error('Error al cargar categorías:', error);
            }
        },

        cargarChallenges: function () {
            let th = this;
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges/";

            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudieron cargar los challenges: " + response.data.message, "error");
                    return;
                }

                let allData = response.data.data;

                // Aplicar filtro de estado si existe
                if (appSubheader.filtroEstado) {
                    allData = allData.filter(c => c.ESTADO === appSubheader.filtroEstado);
                }

                // Aplicar filtro de categoría si existe
                if (appSubheader.filtroCategoria) {
                    allData = allData.filter(c => c.CATEGORIA_NOMBRE === appSubheader.filtroCategoria);
                }

                th.challengesData = allData;
                appSubheader.totalResultados = th.challengesData.length;

                if ($.fn.dataTable.isDataTable('#datatable-challenges')) {
                    $('#datatable-challenges').DataTable().destroy();
                }

                th.tableChallenges = $('#datatable-challenges').DataTable({
                    data: th.challengesData,
                    pageLength: 50,
                    dom: 'lrtip',
                    lengthChange: false,
                    responsive: true,
                    searching: false,
                    order: [],
                    columns: [
                        { data: 'TITULO' },
                        {
                            data: 'TAG',
                            render: data => `<span class="label label-lg label-light-primary label-inline font-weight-bold">${data}</span>`
                        },
                        {
                            data: 'CATEGORIA_NOMBRE',
                            render: data => data || 'Sin categoría'
                        },
                        {
                            data: 'ESTADO',
                            className: 'text-center',
                            render: data => {
                                let labelClass = 'label-light-success';
                                if (data === 'inactivo') labelClass = 'label-light-warning';
                                if (data === 'finalizado') labelClass = 'label-light-danger';
                                return `<span class="label label-lg ${labelClass} label-inline font-weight-bold">${data}</span>`;
                            }
                        },
                        {
                            data: 'FECHA_INICIO',
                            render: data => th.formatearFechaSoloFecha(data)
                        },
                        {
                            data: 'FECHA_FIN',
                            render: data => th.formatearFechaSoloFecha(data)
                        },
                        { data: 'ORGANIZADOR' },
                        {
                            data: 'PARTICIPANTES',
                            className: 'text-center',
                            render: data => `<span class="label label-lg label-light-primary label-inline font-weight-bold">${data || 0}</span>`
                        },
                        {
                            data: 'PUBLICACIONES',
                            className: 'text-center',
                            render: data => `<span class="label label-lg label-light-primary label-inline font-weight-bold">${data || 0}</span>`
                        },
                        { data: null }
                    ],
                    language: {
                        info: "Mostrando _TOTAL_ challenges",
                        infoEmpty: "No se encontraron challenges",
                        zeroRecords: "No hay challenges registrados",
                        emptyTable: "No hay challenges en este momento"
                    },
                    columnDefs: [{
                        targets: -1,
                        orderable: false,
                        render: (data, type, full) => {
                            return `
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light-primary dropdown-toggle" type="button" data-toggle="dropdown">Acciones</button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <button class="dropdown-item btn-ver-detalles-challenge" type="button" data-id="${full.ID}">Ver Detalles</button>
                                        <button class="dropdown-item btn-ver-participantes" type="button" data-id="${full.ID}">Ver Participantes</button>
                                        <div class="dropdown-divider"></div>
                                        <button class="dropdown-item btn-editar-challenge" type="button" data-id="${full.ID}">Editar</button>
                                        <button class="dropdown-item btn-eliminar-challenge" type="button" data-id="${full.ID}">Eliminar</button>
                                    </div>
                                </div>
                            `;
                        }
                    }]
                });
            }).catch(error => Swal.fire("Error Crítico", "Falló la comunicación con el servidor.", "error"));
        },

        cargarSolicitudes: function () {
            let th = this;
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges_pendientes/";

            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudieron cargar las solicitudes: " + response.data.message, "error");
                    return;
                }

                let allData = response.data.data;

                // Aplicar filtro de categoría si existe
                if (appSubheader.filtroCategoria) {
                    allData = allData.filter(c => c.CATEGORIA_NOMBRE === appSubheader.filtroCategoria);
                }

                th.solicitudesData = allData;
                appSubheader.totalResultados = th.solicitudesData.length;

                if ($.fn.dataTable.isDataTable('#datatable-solicitudes')) {
                    $('#datatable-solicitudes').DataTable().destroy();
                }

                th.tableSolicitudes = $('#datatable-solicitudes').DataTable({
                    data: th.solicitudesData,
                    pageLength: 50,
                    dom: 'lrtip',
                    lengthChange: false,
                    responsive: true,
                    searching: false,
                    order: [],
                    columns: [
                        { data: 'TITULO' },
                        {
                            data: 'TAG',
                            render: data => `<span class="label label-lg label-light-primary label-inline font-weight-bold">${data}</span>`
                        },
                        {
                            data: 'CATEGORIA_NOMBRE',
                            render: data => data || 'Sin categoría'
                        },
                        {
                            data: 'FECHA_CREACION',
                            render: data => th.formatearFecha(data)
                        },
                        { data: 'ORGANIZADOR' },
                        { data: null }
                    ],
                    language: {
                        info: "Mostrando _TOTAL_ solicitudes",
                        infoEmpty: "No se encontraron solicitudes",
                        zeroRecords: "No hay solicitudes pendientes",
                        emptyTable: "No hay solicitudes en este momento"
                    },
                    columnDefs: [{
                        targets: -1,
                        orderable: false,
                        render: (data, type, full) => {
                            return `
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light-primary dropdown-toggle" type="button" data-toggle="dropdown">Acciones</button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <button class="dropdown-item btn-ver-detalles" type="button" data-id="${full.ID}">Ver Detalles</button>
                                        <div class="dropdown-divider"></div>
                                        <button class="dropdown-item btn-aprobar-solicitud" type="button" data-id="${full.ID}">Aprobar</button>
                                        <button class="dropdown-item btn-rechazar-solicitud" type="button" data-id="${full.ID}">Rechazar</button>
                                    </div>
                                </div>
                            `;
                        }
                    }]
                });
            }).catch(error => Swal.fire("Error Crítico", "Falló la comunicación con el servidor.", "error"));
        },

        formatearFecha: function (fecha) {
            if (!fecha) return '-';
            const date = new Date(fecha);
            const dia = String(date.getDate()).padStart(2, '0');
            const mes = String(date.getMonth() + 1).padStart(2, '0');
            const anio = date.getFullYear();
            const horas = String(date.getHours()).padStart(2, '0');
            const minutos = String(date.getMinutes()).padStart(2, '0');
            return `${dia}/${mes}/${anio} ${horas}:${minutos}`;
        },

        formatearFechaSoloFecha: function (fecha) {
            if (!fecha) return '-';
            const partes = fecha.split('-');
            if (partes.length === 3) {
                const anio = partes[0];
                const mes = partes[1];
                const dia = partes[2].substring(0, 2);
                return `${dia}/${mes}/${anio}`;
            }
            return fecha;
        },

        mostrarModalNuevo: function () {
            challengeData.modoEdicion = false;
            this.limpiarFormulario();
            $('#modalChallenge').modal('show');
        },

        // Métodos para parsear datos HTML a arrays
        parseReglas: function (reglasHtml) {
            if (!reglasHtml) return [];
            const parser = new DOMParser();
            const doc = parser.parseFromString(reglasHtml, 'text/html');
            const reglas = [];
            const liElements = doc.querySelectorAll('li');
            liElements.forEach(li => {
                const texto = li.textContent.trim();
                if (texto) reglas.push(texto);
            });
            return reglas.length > 0 ? reglas : [''];
        },

        parseCriterios: function (criteriosHtml) {
            if (!criteriosHtml) return [];
            const parser = new DOMParser();
            const doc = parser.parseFromString(criteriosHtml, 'text/html');
            const criterios = [];
            const liElements = doc.querySelectorAll('li');
            liElements.forEach(li => {
                const textoCompleto = li.textContent.trim();

                // Buscar el patrón: "texto (porcentaje%)" o "texto porcentaje%"
                const porcentajeMatch = textoCompleto.match(/\((\d+)%\)|\s+(\d+)%/);
                const porcentaje = porcentajeMatch ? parseInt(porcentajeMatch[1] || porcentajeMatch[2]) : 0;

                // Remover tanto "(100%)" como " 100%"
                const textoLimpio = textoCompleto.replace(/\s*\(?\d+%\)?/, '').trim();

                if (textoLimpio) {
                    criterios.push({ texto: textoLimpio, porcentaje: porcentaje });
                }
            });
            return criterios.length > 0 ? criterios : [{ texto: '', porcentaje: 0 }];
        },

        parsePremios: function (premiosHtml) {
            if (!premiosHtml) return [];
            const parser = new DOMParser();
            const doc = parser.parseFromString(premiosHtml, 'text/html');
            const premios = [];
            // Formato nuevo UL/LI con data-lugar
            const liPremios = doc.querySelectorAll('li[data-lugar]');
            liPremios.forEach(li => {
                const lugar = li.getAttribute('data-lugar');
                const nombreCustom = li.getAttribute('data-nombre-custom');
                const strongLugar = li.querySelector('.premio-lugar strong') || li.querySelector('strong');
                const strongPremio = li.querySelector('.premio-texto strong') || li.querySelector('strong:last-child');
                const badgeSpan = li.querySelector('.badge');

                let nombre = '';
                let custom_nombre = '';

                if (lugar === '1') nombre = 'Primer Lugar';
                else if (lugar === '2') nombre = 'Segundo Lugar';
                else if (lugar === '3') nombre = 'Tercer Lugar';
                else { nombre = 'custom'; custom_nombre = nombreCustom || (strongLugar ? strongLugar.textContent.trim() : ''); }

                const descripcion = strongPremio ? strongPremio.textContent.trim() : '';
                const badge = badgeSpan ? badgeSpan.textContent.trim() : '';

                premios.push({ nombre, custom_nombre, descripcion, badge });
            });

            if (premios.length > 0) return premios;

            // Formato legado DIV .premio-item
            const premioItems = doc.querySelectorAll('.premio-item');

            premioItems.forEach(div => {
                const lugar = div.getAttribute('data-lugar');
                const nombreCustom = div.getAttribute('data-nombre-custom');
                const h5 = div.querySelector('h5');
                const strong = div.querySelector('strong');
                const badgeSpan = div.querySelector('.badge');

                let nombre = '';
                let custom_nombre = '';

                if (lugar === '1') {
                    nombre = 'Primer Lugar';
                } else if (lugar === '2') {
                    nombre = 'Segundo Lugar';
                } else if (lugar === '3') {
                    nombre = 'Tercer Lugar';
                } else if (lugar === 'custom') {
                    nombre = 'custom';
                    custom_nombre = nombreCustom || (h5 ? h5.textContent.trim() : '');
                }

                const descripcion = strong ? strong.textContent.trim() : '';
                const badge = badgeSpan ? badgeSpan.textContent.trim() : '';

                if (nombre || custom_nombre) {
                    premios.push({
                        nombre: nombre,
                        custom_nombre: custom_nombre,
                        descripcion: descripcion,
                        badge: badge
                    });
                }
            });

            return premios.length > 0 ? premios : [{ nombre: '', custom_nombre: '', descripcion: '', badge: '' }];
        },

        editarChallenge: async function (id) {
            const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges/";
            const th = this;

            try {
                const response = await axios.get(endpoint);

                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudo obtener el challenge", "error");
                    return;
                }

                const challenge = response.data.data.find(c => String(c.ID) === String(id));

                if (!challenge) {
                    Swal.fire("Error", "Challenge no encontrado", "error");
                    return;
                }

                challengeData.modoEdicion = true;
                challengeData.challenge = {
                    ID: challenge.ID,
                    TITULO: challenge.TITULO || '',
                    DESCRIPCION: challenge.DESCRIPCION || '',
                    TAG: challenge.TAG || '',
                    REGLAS: th.parseReglas(challenge.REGLAS),
                    CRITERIOS_EVALUACION: th.parseCriterios(challenge.CRITERIOS_EVALUACION),
                    PREMIOS: th.parsePremios(challenge.PREMIOS),
                    ESTADO: challenge.ESTADO || 'activo',
                    FECHA_INICIO: th.convertirFechaParaInput(challenge.FECHA_INICIO),
                    FECHA_FIN: th.convertirFechaParaInput(challenge.FECHA_FIN),
                    ORGANIZADOR: challenge.ORGANIZADOR || '',
                    ID_CATEGORIA: challenge.ID_CATEGORIA || '',
                    TIPO: parseInt(challenge.TIPO) || 0
                };

                // Configurar imagen si existe
                if (challenge.IMAGEN) {
                    challengeData.croppedPreviewSrc = `${GLOBAL_REPOSERVER}/public/${challenge.IMAGEN}`;
                } else {
                    challengeData.croppedPreviewSrc = '';
                }
                challengeData.archivoNombre = '';
                challengeData.pendingFileForCrop = null;

                // Recalcular total de porcentajes
                appModal.recalcularTotal();

                // Inicializar slots de ganadores a partir de PREMIOS
                challengeData.ganadores = (challengeData.challenge.PREMIOS || []).map(p => {
                    let lugar = 'custom';
                    let puesto = '';
                    if (p.nombre === 'Primer Lugar') { lugar = '1'; puesto = 'Primer Lugar'; }
                    else if (p.nombre === 'Segundo Lugar') { lugar = '2'; puesto = 'Segundo Lugar'; }
                    else if (p.nombre === 'Tercer Lugar') { lugar = '3'; puesto = 'Tercer Lugar'; }
                    else { lugar = 'custom'; puesto = p.custom_nombre || 'Otro premio'; }
                    return { ID: null, LUGAR: lugar, PUESTO_NOMBRE: puesto, ID_USUARIO: '', ID_BLOGUI: '', PREMIO: (p.descripcion || ''), esManual: false };
                });

                // Cargar participantes para este challenge (AWAIT para esperar)
                await app.cargarParticipantesParaEdicion(challengeData.challenge.ID);

                // Prefill ganadores existentes (AWAIT para esperar)
                await app.prefillGanadoresEdicion(challengeData.challenge.ID);

                $('#modalChallenge').modal('show');
            } catch (error) {
                Swal.fire("Error", "No se pudo cargar el challenge", "error");
            }
        },

        verDetallesChallenge: function (id) {
            const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges/";
            const th = this;

            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudo obtener el challenge", "error");
                    return;
                }

                const challenge = response.data.data.find(c => String(c.ID) === String(id));

                if (!challenge) {
                    Swal.fire("Error", "Challenge no encontrado", "error");
                    return;
                }

                challengeDetallesData.challengeDetalles = {
                    TITULO: challenge.TITULO || '',
                    TAG: challenge.TAG || '',
                    DESCRIPCION: challenge.DESCRIPCION || '',
                    ORGANIZADOR: challenge.ORGANIZADOR || '',
                    ESTADO: challenge.ESTADO || '',
                    CATEGORIA_NOMBRE: challenge.CATEGORIA_NOMBRE || '',
                    FECHA_CREACION: th.formatearFecha(challenge.FECHA_CREACION) || '',
                    FECHA_INICIO: th.formatearFechaSoloFecha(challenge.FECHA_INICIO) || '',
                    FECHA_FIN: th.formatearFechaSoloFecha(challenge.FECHA_FIN) || '',
                    PARTICIPANTES: challenge.PARTICIPANTES || 0,
                    PUBLICACIONES: challenge.PUBLICACIONES || 0,
                    LIKES_TOTALES: challenge.LIKES_TOTALES || 0,
                    VISUALIZACIONES: challenge.VISUALIZACIONES || 0,
                    REGLAS: challenge.REGLAS || '',
                    CRITERIOS_EVALUACION: challenge.CRITERIOS_EVALUACION || '',
                    PREMIOS: challenge.PREMIOS || '',
                    IMAGEN: challenge.IMAGEN || null,
                    IMAGEN_URL: challenge.IMAGEN ? `${GLOBAL_REPOSERVER}/public/${challenge.IMAGEN}` : null
                };
                challengeDetallesData.ganadores = [];
                if (challenge.ESTADO === 'finalizado') {
                    th.cargarGanadoresDetalles(challenge.ID);
                }

                $('#modalVerDetalles').modal('show');
            }).catch(error => {
                Swal.fire("Error", "No se pudo cargar el challenge", "error");
            });
        },

        verDetalles: function (id) {
            const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges_pendientes/";
            const th = this;

            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudo obtener el challenge", "error");
                    return;
                }

                const challenge = response.data.data.find(c => String(c.ID) === String(id));

                if (!challenge) {
                    Swal.fire("Error", "Challenge no encontrado", "error");
                    return;
                }

                challengeDetallesData.challengeDetalles = {
                    TITULO: challenge.TITULO || '',
                    TAG: challenge.TAG || '',
                    DESCRIPCION: challenge.DESCRIPCION || '',
                    ORGANIZADOR: challenge.ORGANIZADOR || '',
                    ESTADO: challenge.ESTADO || '',
                    CATEGORIA_NOMBRE: challenge.CATEGORIA_NOMBRE || '',
                    FECHA_CREACION: th.formatearFecha(challenge.FECHA_CREACION) || '',
                    FECHA_INICIO: th.formatearFechaSoloFecha(challenge.FECHA_INICIO) || '',
                    FECHA_FIN: th.formatearFechaSoloFecha(challenge.FECHA_FIN) || '',
                    PARTICIPANTES: challenge.PARTICIPANTES || 0,
                    PUBLICACIONES: challenge.PUBLICACIONES || 0,
                    LIKES_TOTALES: challenge.LIKES_TOTALES || 0,
                    VISUALIZACIONES: challenge.VISUALIZACIONES || 0,
                    REGLAS: challenge.REGLAS || '',
                    CRITERIOS_EVALUACION: challenge.CRITERIOS_EVALUACION || '',
                    PREMIOS: challenge.PREMIOS || '',
                    IMAGEN: challenge.IMAGEN || null,
                    IMAGEN_URL: challenge.IMAGEN ? `${GLOBAL_REPOSERVER}/public/${challenge.IMAGEN}` : null
                };
                challengeDetallesData.ganadores = [];
                if (challenge.ESTADO === 'finalizado') {
                    th.cargarGanadoresDetalles(challenge.ID);
                }

                $('#modalVerDetalles').modal('show');
            }).catch(error => {
                Swal.fire("Error", "No se pudo cargar el challenge", "error");
            });
        },

        cargarGanadoresDetalles: async function (idChallenge) {
            if (!idChallenge) {
                challengeDetallesData.ganadores = [];
                return;
            }
            try {
                const response = await axios.get(GLOBAL_APISERVER + `/private/custom-blogui/challenge_ganadores/?id_challenge=${idChallenge}`);
                if (response.data.response === 'success') {
                    challengeDetallesData.ganadores = response.data.data || [];
                }
                else {
                    challengeDetallesData.ganadores = [];
                }
            } catch (error) {
                challengeDetallesData.ganadores = [];
            }
        },

        convertirFechaParaInput: function (fecha) {
            if (!fecha) return '';
            if (typeof fecha === 'string' && fecha.includes('-')) {
                const partes = fecha.split('-');
                if (partes.length === 3) {
                    return fecha.substring(0, 10);
                }
            }
            const date = new Date(fecha);
            const anio = date.getFullYear();
            const mes = String(date.getMonth() + 1).padStart(2, '0');
            const dia = String(date.getDate()).padStart(2, '0');
            return `${anio}-${mes}-${dia}`;
        },

        // Métodos para convertir arrays a HTML
        convertirReglasAHTML: function (reglas) {
            if (!reglas || reglas.length === 0) return '';
            const reglasValidas = reglas.filter(regla => regla && regla.trim());
            if (reglasValidas.length === 0) return '';
            const items = reglasValidas.map(regla => `<li>${regla}</li>`).join('');
            return `<ul>${items}</ul>`;
        },

        convertirCriteriosAHTML: function (criterios) {
            if (!criterios || criterios.length === 0) return '';
            const criteriosValidos = criterios.filter(crit => crit.texto && crit.texto.trim());
            if (criteriosValidos.length === 0) return '';
            const items = criteriosValidos.map(crit => `<li><strong>${crit.texto}</strong> (${crit.porcentaje}%)</li>`).join('');
            return `<ul>${items}</ul>`;
        },

        convertirPremiosAHTML: function (premios) {
            if (!premios || premios.length === 0) return '';
            const premiosValidos = premios.filter(premio => {
                const nombre = premio.nombre === 'custom' ? premio.custom_nombre : premio.nombre;
                return nombre && nombre.trim();
            });
            if (premiosValidos.length === 0) return '';

            const items = premiosValidos.map(premio => {
                const nombre = premio.nombre === 'custom' ? premio.custom_nombre : premio.nombre;
                const descripcion = premio.descripcion || '';
                const badge = premio.badge || '';

                let lugarAttr = '';
                if (nombre === 'Primer Lugar') lugarAttr = ' data-lugar="1"';
                else if (nombre === 'Segundo Lugar') lugarAttr = ' data-lugar="2"';
                else if (nombre === 'Tercer Lugar') lugarAttr = ' data-lugar="3"';
                else lugarAttr = ' data-lugar="custom" data-nombre-custom="' + nombre + '"';

                const contenido = badge
                    ? `<strong>${descripcion}</strong> + Badge <span class=\"badge\">${badge}</span>`
                    : `<strong>${descripcion}</strong>`;

                return `<li${lugarAttr}><span class=\"premio-lugar\"><strong>${(premio.nombre === 'custom' ? nombre : premio.nombre)}</strong></span>: <span class=\"premio-texto\">${contenido}</span></li>`;
            }).join('');

            return `<ul class=\"premios-container\">${items}</ul>`;
        },

        guardarChallenge: async function () {
            if (!this.validarFormulario()) return;

            const endpoint = challengeData.modoEdicion
                ? GLOBAL_APISERVER + "/private/custom-blogui/challenges/update/"
                : GLOBAL_APISERVER + "/private/custom-blogui/challenges/insert/";

            const metodo = challengeData.modoEdicion ? 'put' : 'post';

            const reglasHtml = this.convertirReglasAHTML(challengeData.challenge.REGLAS);
            const criteriosHtml = this.convertirCriteriosAHTML(challengeData.challenge.CRITERIOS_EVALUACION);
            const premiosHtml = this.convertirPremiosAHTML(challengeData.challenge.PREMIOS);

            const payload = {
                TITULO: challengeData.challenge.TITULO,
                DESCRIPCION: challengeData.challenge.DESCRIPCION,
                TAG: challengeData.challenge.TAG,
                REGLAS: reglasHtml,
                CRITERIOS_EVALUACION: criteriosHtml,
                PREMIOS: premiosHtml,
                ESTADO: challengeData.challenge.ESTADO,
                FECHA_INICIO: challengeData.challenge.FECHA_INICIO,
                FECHA_FIN: challengeData.challenge.FECHA_FIN,
                ORGANIZADOR: challengeData.challenge.ORGANIZADOR,
                ID_CATEGORIA: challengeData.challenge.ID_CATEGORIA,
                TIPO: challengeData.challenge.TIPO || 0
            };

            if (challengeData.modoEdicion) {
                payload.ID = challengeData.challenge.ID;
            }

            // Subida de imagen (igual que antes)
            if (challengeData.croppedPreviewSrc && challengeData.croppedPreviewSrc.startsWith('data:')) {
                try {
                    const response = await fetch(challengeData.croppedPreviewSrc);
                    const blob = await response.blob();
                    const formData = new FormData();
                    formData.append("myFile", blob, "challenge_image.jpg");

                    const uploadResponse = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload/`, formData, {
                        headers: { "Content-Type": "multipart/form-data" }
                    });

                    if (uploadResponse.data.response === "ok") {
                        payload.IMAGEN = uploadResponse.data.filename;
                        toastr.success("Imagen subida correctamente");
                    } else throw new Error("Error al subir imagen");
                } catch (error) {
                    console.error("Error al subir imagen:", error);
                    toastr.error("Error al subir la imagen");
                    return;
                }
            }

            const th = this;
            axios[metodo](endpoint, payload)
                .then(async response => {
                    if (response.data.response === 'success') {
                        const idChallenge = response.data.id || payload.ID; // <- ID del challenge insertado o actualizado
                        const hashtag = payload.TAG;

                        // Guardar ganadores si aplica
                        if (challengeData.modoEdicion && idChallenge) {
                            th.guardarGanadoresEdicion(idChallenge);
                        }

                        // Enviar correo si el checkbox está marcado
                        if (challengeData.challenge.ENVIAR_CORREO && (idChallenge || hashtag)) {
                            Swal.fire({
                                title: 'Confirmar envío de correos',
                                text: `Se inicializará el asistente de envío de correos para el challenge "${payload.TITULO}". ¿Deseas continuar?`,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Sí, continuar',
                                cancelButtonText: 'Cancelar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Guardamos challenge que se va a usar en el wizard
                                    this.challengeCorreo = [
                                        idChallenge,
                                        hashtag,
                                        payload.TITULO,
                                        response.data.message
                                    ];
                                    this.cambiarVista('wizard-email-challenge');

                                    // Inicializamos los pasos del wizard
                                    setTimeout(() => {
                                        $('#modalChallenge').modal('hide');
                                        this.inicializarWizardEmailChallenge();
                                    }, 300);
                                };
                            });
                        } else {
                            $('#modalChallenge').modal('hide');
                            Swal.fire('¡Éxito!', response.data.message, 'success');
                            th.cargarChallenges();
                            th.limpiarFormulario();
                        }
                    } else {
                        Swal.fire('Error', response.data.message, 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error de Conexión', 'No se pudo guardar el challenge.', 'error');
                });
        },
        // FUNCIONES WIZARD EMAIL CHALLENGE
        inicializarWizardEmailChallenge: function () {
            this.wizardStep = 2;
            let th = this;
            th.currentStep = this.wizardStep;
            this.actualizarUIWizardChallenge();
            this.cargarUsuariosPrueba();

            // NAVEGACIÓN: BOTÓN SIGUIENTE
            $('#challenge-btn-next').off('click').on('click', function () {
                th.handleNext();
            });

            // NAVEGACIÓN: BOTÓN ANTERIOR
            $('#challenge-btn-prev').off('click').on('click', function () {
                if (th.currentStep > 1) {
                    let nuevoPaso = th.currentStep - 1;
                    th.currentStep = nuevoPaso;
                    th.irPaso(nuevoPaso);
                }
            });
        },

        handleNext: function () {
            let th = this;
            let count = '';
            let count2 = ' un';
            if (th.currentStep === 2) {
                // Validar selección de usuarios de prueba
                const seleccionadosPrueba = challengeData.usuariosSeleccionadosPrueba.size;
                if (seleccionadosPrueba === 0) {
                    Swal.fire('Atención', 'Debes seleccionar al menos un usuario de prueba', 'warning');
                    return;
                }
                if (seleccionadosPrueba > 1) {
                    count = 's';
                    count2 = 'n';
                }
                // Guardar usuarios de prueba
                Swal.fire({
                    title: 'Confirmar envío de correos de prueba',
                    text: `Se enviará${count2} correo${count} a ${seleccionadosPrueba} usuario${count} de prueba. ¿Deseas continuar?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, enviar correos',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        th.enviarCorreosPrueba();
                    }
                });
            } else if (th.currentStep === 3) {
                th.validarPaso3();
            } else if (th.currentStep === 4) {
                th.iniciarEnvioMasivo();
            }
        },

        irPaso(paso) {
            this.wizardStep = paso;
            if (this.wizardStep < 2) this.wizardStep = 2;
            if (this.wizardStep > 5) this.wizardStep = 5;
            this.actualizarUIWizardChallenge();
        },

        actualizarUIWizardChallenge() {
            document.querySelectorAll("#wizard-challenge-email .wizard-content")
                .forEach(el => el.classList.add("d-none"));

            const stepContainer = document.querySelector(`#challenge-step-${this.wizardStep}`);
            if (stepContainer) stepContainer.classList.remove("d-none");

            // Estados visuales de pasos
            document.querySelectorAll("#wizard-challenge-email .wizard-step").forEach(el => {
                const step = parseInt(el.dataset.step);
                el.classList.remove("active", "completed");

                if (step === this.wizardStep) el.classList.add("active");
                else if (step < this.wizardStep) el.classList.add("completed");
            });

            // Botones
            document.getElementById("challenge-btn-prev").classList.toggle("d-none", this.wizardStep === 2);
            document.getElementById("challenge-btn-next").classList.toggle("d-none", this.wizardStep >= 5);
        },

        cargarUsuariosPrueba: function () {
            let th = this;

            // Limpiar selección previa para evitar problemas al reabrir
            challengeData.usuariosSeleccionadosPrueba.clear();
            challengeData.datosUsuariosPrueba = {};

            //MOSTRAR LOADER DENTRO DE LA TABLA (sin afectar scroll)
            const tableWrapper = $('#datatable-challenge-test').closest('.table-responsive');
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

            // Guardar HTML original para restaurar
            const originalTableHTML = `
                <table class="table table-hover table-bordered" id="datatable-challenge-test">
                    <thead class="thead-light">
                        <tr>
                            <th width="50" class="no-sort"><input type="checkbox" id="select-all-checkbox-test"></th>
                            <th>Nombre</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            `;

            // Reemplazar tabla con loader
            tableWrapper.html(loadingHTML);

            axios.get(`${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/`)
                .then(response => {
                    const usuarios = response.data.data;

                    // Restaurar estructura de tabla
                    tableWrapper.html(originalTableHTML);

                    if ($.fn.DataTable.isDataTable('#datatable-challenge-test')) {
                        $('#datatable-challenge-test').DataTable().destroy();
                    }

                    $('#datatable-challenge-test').DataTable({
                        data: usuarios,
                        pageLength: 10,
                        columns: [
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                render: function (data, type, row) {
                                    const isChecked = challengeData.usuariosSeleccionadosPrueba.has(row.ID) ? 'checked' : '';
                                    challengeData.datosUsuariosPrueba[row.ID] = {
                                        id: row.ID,
                                        nombre: row.NOMBRE,
                                        email: row.EMAIL
                                    };
                                    return `
                                        <input type="checkbox"
                                            class="row-checkbox-test"
                                            data-user-id="${row.ID}"
                                            data-user-name="${row.NOMBRE}"
                                            data-user-email="${row.EMAIL}"
                                            ${isChecked}>
                                    `;
                                }
                            },
                            { data: 'NOMBRE' },
                            { data: 'EMAIL' }
                        ],
                        columnDefs: [
                            { targets: 0, orderable: false, className: 'no-sort' }
                        ],
                        footerCallback: function (row, data, start, end, display) { },
                        language: {
                            search: "Buscar:",
                            lengthMenu: "Mostrar _MENU_ registros",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios"
                        },
                        drawCallback: function () {
                            th.restaurarSeleccionesPrueba();
                        }
                    });

                    th.setupCheckboxHandlersPrueba(th.tableChallengeTest); // Pass table instance if needed, or query it inside
                })
                .catch(error => {
                    // Restaurar tabla en caso de error
                    tableWrapper.html(originalTableHTML);
                    console.error(error);
                    Swal.fire('Error', 'No se pudieron cargar usuarios de prueba', 'error');
                });
        },

        setupCheckboxHandlersPrueba: function () {
            let th = this;
            const table = $('#datatable-challenge-test').DataTable();


            $('#select-all-checkbox-test').off('change').on('change', function () {
                const isChecked = $(this).prop('checked');
                const tableData = table.rows({ search: 'applied' }).data();

                // VALIDACIÓN: Límite de 3 usuarios para pruebas
                if (isChecked && tableData.count() > 3) {
                    $(this).prop('checked', false);
                    Swal.fire('Límite excedido', 'Para las pruebas, el límite es de 3 usuarios.<br>Por favor selecciona los usuarios manualmente.', 'warning');
                    return;
                }

                tableData.each(function (row) {
                    const userId = parseInt(row.ID); // Ensure integer
                    if (isChecked) {
                        challengeData.usuariosSeleccionadosPrueba.add(userId);
                        challengeData.datosUsuariosPrueba[userId] = {
                            id: userId,
                            nombre: row.NOMBRE,
                            email: row.EMAIL
                        };
                    } else {
                        challengeData.usuariosSeleccionadosPrueba.delete(userId);
                    }
                });

                $('.row-checkbox-test:visible').prop('checked', isChecked);
                th.actualizarContadorPrueba();
            });

            $(document).off('change', '.row-checkbox-test').on('change', '.row-checkbox-test', function () {
                const userId = parseInt($(this).data('user-id'));
                const isChecked = $(this).prop('checked');

                if (isChecked) {
                    if (challengeData.usuariosSeleccionadosPrueba.size >= 3) {
                        $(this).prop('checked', false);
                        Swal.fire('Límite excedido', 'Para las pruebas, el límite es de 3 usuarios.', 'warning');
                        return;
                    }
                    challengeData.usuariosSeleccionadosPrueba.add(userId);
                    challengeData.datosUsuariosPrueba[userId] = {
                        id: userId,
                        nombre: $(this).data('user-name'),
                        email: $(this).data('user-email')
                    };
                } else {
                    challengeData.usuariosSeleccionadosPrueba.delete(userId);
                    $('#select-all-checkbox-test').prop('checked', false);
                }

                th.actualizarContadorPrueba();
            });

            $('#btn-enviar-pruebas').off('click').on('click', function () {
                th.enviarCorreosPrueba();
            });
        },

        restaurarSeleccionesPrueba: function () {
            // let th = this; // Not strictly needed if accessing global challengeData
            $('.row-checkbox-test:visible').each(function () {
                const userId = parseInt($(this).data('user-id'));
                $(this).prop('checked', challengeData.usuariosSeleccionadosPrueba.has(userId));
            });

            const table = $('#datatable-challenge-test').DataTable();
            const visibleIds = [];
            table.rows({ search: 'applied' }).data().each(function (row) {
                visibleIds.push(row.ID);
            });

            const allVisibleSelected = visibleIds.length > 0 && visibleIds.every(id => challengeData.usuariosSeleccionadosPrueba.has(id));
            $('#select-all-checkbox-test').prop('checked', allVisibleSelected && visibleIds.length > 0);
        },

        actualizarContadorPrueba: function () {
            const table = $('#datatable-challenge-test').DataTable();
            const total = table.rows({ search: 'applied' }).count(); // Show total filtered
            const seleccionados = challengeData.usuariosSeleccionadosPrueba.size;
            $('#challenge-selected-count-test').text(`${seleccionados} de ${total} usuarios seleccionados`);
        },

        guardarUsuariosPrueba: function () {
            let th = this;
            th.usuariosPrueba = [];
            challengeData.usuariosSeleccionadosPrueba.forEach(userId => {
                if (challengeData.datosUsuariosPrueba[userId]) {
                    th.usuariosPrueba.push(challengeData.datosUsuariosPrueba[userId]);
                }
            });
            return;
        },

        enviarCorreosPrueba: function () {
            let th = this;
            th.guardarUsuariosPrueba();
            if (th.usuariosPrueba.length > 3) {
                Swal.fire('Límite excedido', 'Para las pruebas, el límite es de 3 usuarios.<br>Por favor selecciona máximo 3 destinatarios.', 'warning');
                return;
            }

            const idsUsuarios = th.usuariosPrueba.map(u => u.id);

            Swal.fire({
                title: 'Enviando correos de prueba',
                html: `
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;"></div>
                        <p class="mb-0">Se enviarán correos a <strong>${idsUsuarios.length}</strong> usuarios</p>
                        <small class="text-muted">Por favor espera, esto puede tomar unos segundos...</small>
                    </div>
                `,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                customClass: {
                    popup: 'swal2-no-border'
                }
            });

            axios.post(`${GLOBAL_APISERVER}/private/custom-blogui/challenge_email_anuncio/`, {
                id_challenge: this.challengeCorreo[0],
                hashtag: this.challengeCorreo[1],
                usuarios: idsUsuarios
            }).then(response => {
                Swal.close();
                const data = response.data;

                // Construir detalles HTML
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
                    th.currentStep = 3;
                    th.irPaso(3);
                    th.cargarDestinatariosFinales();
                });
            })
                .catch(error => {
                    Swal.close();
                    console.error('Error enviando pruebas:', error);

                    let mensajeError = 'No se pudieron enviar las pruebas.';
                    if (error.response && error.response.data) {
                        mensajeError += ' ' + (error.response.data.message || '');
                    }

                    Swal.fire('Error', mensajeError, 'error');
                });
        },

        cargarDestinatariosFinales: function () {
            let th = this;

            axios.get(`${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/`)
                .then(response => {
                    const usuarios = response.data.data;

                    if ($.fn.DataTable.isDataTable('#datatable-challenge-final')) {
                        $('#datatable-challenge-final').DataTable().destroy();
                    }

                    $('#datatable-challenge-final').DataTable({
                        data: usuarios,
                        pageLength: 10,
                        columns: [
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                render: function (data, type, row) {
                                    return `<input type="checkbox" class="row-checkbox" data-user-id="${row.ID}" data-user-name="${row.NOMBRE}" data-user-email="${row.EMAIL}" ${challengeData.usuariosSeleccionadosFinales.has(row.ID) ? 'checked' : ''}>`;
                                    challengeData.datosUsuariosFinales[row.ID] = {
                                        id: row.ID,
                                        nombre: row.NOMBRE,
                                        email: row.EMAIL
                                    };
                                    return `
                                        <input type="checkbox"
                                            class="row-checkbox"
                                            data-user-id="${row.ID}"
                                            data-user-name="${row.NOMBRE}"
                                            data-user-email="${row.EMAIL}"
                                            ${challengeData.usuariosSeleccionadosFinales.has(row.ID) ? 'checked' : ''}>
                                    `;
                                }
                            },
                            { data: 'NOMBRE' },
                            { data: 'EMAIL' }
                        ],
                        columnDefs: [
                            { targets: 0, orderable: false, className: 'no-sort' }
                        ],
                        footerCallback: function (row, data, start, end, display) { },
                        language: {
                            search: "Buscar:",
                            lengthMenu: "Mostrar _MENU_ registros",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios"
                        },
                        drawCallback: function () {
                            th.restaurarSeleccionesFinales();
                        }
                    });

                    th.setupCheckboxHandlersFinales(th.tableChallengeFinal);
                })
                .catch(error => {
                    console.error(error);
                    Swal.fire('Error', 'No se pudieron cargar destinatarios', 'error');
                });
        },


        setupCheckboxHandlersFinales: function () {
            let th = this;
            const table = $('#datatable-challenge-final').DataTable();

            $('#select-all').off('change').on('change', function () {
                const isChecked = $(this).prop('checked');
                const tableData = table.rows({ search: 'applied' }).data();

                tableData.each(function (row) {
                    const userId = parseInt(row.ID);
                    if (isChecked) {
                        challengeData.usuariosSeleccionadosFinales.add(userId);
                        challengeData.datosUsuariosFinales[userId] = {
                            id: userId,
                            nombre: row.NOMBRE,
                            email: row.EMAIL
                        };
                    } else {
                        challengeData.usuariosSeleccionadosFinales.delete(userId);
                    }
                });

                $('.row-checkbox:visible').prop('checked', isChecked);
                th.actualizarContador();
            });

            $(document).off('change', '.row-checkbox').on('change', '.row-checkbox', function () {
                const userId = parseInt($(this).data('user-id'));
                const isChecked = $(this).prop('checked');

                if (isChecked) {
                    challengeData.usuariosSeleccionadosFinales.add(userId);
                } else {
                    challengeData.usuariosSeleccionadosFinales.delete(userId);
                    $('#select-all').prop('checked', false);
                }

                th.actualizarContador();
            });
        },


        restaurarSeleccionesFinales: function () {
            // let th = this; 
            $('.row-checkbox:visible').each(function () {
                const userId = parseInt($(this).data('user-id'));
                $(this).prop('checked', challengeData.usuariosSeleccionadosFinales.has(userId));
            });

            const table = $('#datatable-challenge-final').DataTable();
            const visibleIds = [];
            table.rows({ search: 'applied' }).data().each(function (row) {
                visibleIds.push(row.ID);
            });

            const allVisibleSelected = visibleIds.length > 0 && visibleIds.every(id => challengeData.usuariosSeleccionadosFinales.has(id));
            $('#select-all').prop('checked', allVisibleSelected && visibleIds.length > 0);

            // Actualizar contador visualmente al llamar a restaurar
            const total = table.rows({ search: 'applied' }).count();
            const seleccionados = challengeData.usuariosSeleccionadosFinales.size;
            $('#challenge-selected-count').text(`${seleccionados} de ${total} usuarios seleccionados`);
        },

        actualizarContador: function () {
            const table = $('#datatable-challenge-final').DataTable();
            const total = table.rows({ search: 'applied' }).count();
            const seleccionados = challengeData.usuariosSeleccionadosFinales.size;
            $('#challenge-selected-count').text(`${seleccionados} de ${total} usuarios seleccionados`);
        },

        validarPaso3: function () {
            let th = this;
            if (challengeData.usuariosSeleccionadosFinales.size === 0) {
                Swal.fire('Atención', 'Debes seleccionar al menos un destinatario', 'warning');
                return;
            }

            th.destinatariosFinales = [];
            challengeData.usuariosSeleccionadosFinales.forEach(userId => {
                if (challengeData.datosUsuariosFinales[userId]) {
                    th.destinatariosFinales.push(challengeData.datosUsuariosFinales[userId]);
                }
            });

            th.currentStep = 4;
            th.irPaso(4);
            th.mostrarConfirmacion();
        },

        mostrarConfirmacion: function () {
            let th = this;
            const subject = "¡Nuevo Challenge! - " + this.challengeCorreo[2];
            const totalDestinatarios = th.destinatariosFinales.length;
            const fechaActual = new Date().toLocaleDateString('es-MX', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            $('#total-destinatarios').text(totalDestinatarios);
            $('#total-correos').text(totalDestinatarios);
            $('#fecha-envio').text(fechaActual);
            $('#subject').text(subject);

            $('#btn-confirmar-envio').off('click').on('click', function () {
                th.iniciarEnvioMasivo();
            });
        },

        iniciarEnvioMasivo: function () {
            let th = this;
            Swal.fire({
                title: '¿Confirmar envío?',
                html: `Se enviarán <strong>${th.destinatariosFinales.length}</strong> correos.<br><small class="text-muted">Esta acción no se puede deshacer.</small>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar',
            }).then((result) => {
                if (result.isConfirmed) {
                    th.currentStep = 5;
                    th.irPaso(5);
                    th.enviarCorreosMasivos();
                }
            });
        },

        enviarCorreosMasivos: function () {
            let th = this;
            const idsSeleccionados = th.destinatariosFinales.map(u => u.id);
            const totalDestinatarios = idsSeleccionados.length;

            let totalEnviados = 0;
            let totalErrores = 0;
            let detallesErrores = [];
            const tiempoInicio = Date.now();

            $('#challenge-stat-pendientes').text(totalDestinatarios);

            function procesarLoteEnvio(pagina = 1) {
                axios.post(`${GLOBAL_APISERVER}/private/custom-blogui/challenge_email_anuncio/`, {
                    id_challenge: th.challengeCorreo[0],
                    hashtag: th.challengeCorreo[1],
                    usuarios: idsSeleccionados,
                    pagina: pagina
                })
                    .then(response => {
                        const data = response.data;
                        console.log('Lote de envio (pagina ' + pagina + '):', data);
                        //resultados acumulados
                        totalEnviados += data.enviados || 0;
                        totalErrores += data.errores || 0;

                        // se agregan detalles de errores si existen
                        if (data.detalles && Array.isArray(data.detalles)) {
                            detallesErrores = detallesErrores.concat(data.detalles);
                        }

                        // calculo de estadusticas
                        const procesados = totalEnviados + totalErrores;
                        const porcentaje = Math.min(100, Math.floor((procesados / totalDestinatarios) * 100));
                        const pendientes = Math.max(0, totalDestinatarios - procesados);

                        $('#challenge-progress-bar').css('width', porcentaje + '%').text(porcentaje + '%');
                        $('#challenge-progress-text').text(`Procesados: ${procesados} de ${totalDestinatarios}`);
                        $('#challenge-stat-enviados').text(totalEnviados);
                        $('#challenge-stat-errores').text(totalErrores);
                        $('#challenge-stat-pendientes').text(pendientes);

                        if (data.terminado === false) {
                            procesarLoteEnvio(pagina + 1);
                        } else {
                            $('#challenge-progress-bar').removeClass('progress-bar-animated').css('width', '100%').text('100%').css('background-color', '#0048bc');
                            const tiempoFin = Date.now();
                            const duracionSegundos = Math.floor((tiempoFin - tiempoInicio) / 1000);

                            setTimeout(() => {
                                th.mostrarResultados(totalEnviados, totalErrores, totalDestinatarios, duracionSegundos, detallesErrores);
                            }, 500);
                        }
                    })
                    .catch(error => {
                        console.error('Error en lote de envio (pagina ' + pagina + '):', error);
                        // Mostrar error pero continuar mostrando resultados parciales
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
                            // Mostrar resultados parciales
                            th.mostrarResultados(totalEnviados, totalErrores, totalDestinatarios, duracionSegundos, detallesErrores);
                        });
                    });
            }
            procesarLoteEnvio(1);
        },

        mostrarResultados: function (enviados, errores, total, duracion, detalles) {
            let th = this;
            this.wizardStep = 6;

            $('#progress-envio-container').addClass('d-none');
            $('#challenge-resultado-final').removeClass('d-none');

            // Actualizar valores
            $('#challenge-envio-text').text("Status de Envío");
            $('#challenge-result-total').text(total);
            $('#challenge-result-ok').text(enviados);
            $('#challenge-result-error').text(errores);
            $('#challenge-result-duracion').text(duracion + 's');

            // Mostrar notificación final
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
            });
        },

        exitWizard() {
            const title = this.wizardStep > 5 ? '¿Salir?' : '¿Salir y cancelar?';
            const text = this.wizardStep > 5 ? '¿Deseas salir del asistente? El envío ya ha sido completado.' : '¿Deseas cancelar el envío? Se actualizará tu challenge pero no se enviarán correos.';
            const message = this.challengeCorreo[3];
            const warning = this.wizardStep > 5 ? ' y el envío fue completado' : ' pero se canceló el envío de correos';
            const status = this.wizardStep > 5 ? 'success' : 'warning';
            Swal.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.cambiarVista('challenges');
                    this.wizardStep = null;
                    this.challengeCorreo = [];
                    this.usuariosPrueba = [];
                    Swal.fire('¡Éxito!', message + warning, status);

                } else return;
            });
        },

        //FIN DE FUNCIONES WIZARD

        aprobarSolicitud: function (id) {
            Swal.fire({
                title: '¿Aprobar solicitud?',
                text: '¿Deseas aprobar este challenge? Se activará automáticamente.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, aprobar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges_aprobar/?id=" + id;

                    axios.put(endpoint, {})
                        .then(response => {
                            if (response.data.response === 'success') {
                                Swal.fire('¡Aprobado!', response.data.message, 'success');
                                this.cargarSolicitudes();
                            } else {
                                Swal.fire('Error', response.data.message, 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error de Conexión', 'No se pudo aprobar el challenge.', 'error');
                        });
                }
            });
        },

        rechazarSolicitud: function (id) {
            Swal.fire({
                title: '¿Rechazar solicitud?',
                text: '¿Deseas rechazar este challenge? Se archivará permanentemente.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, rechazar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges_rechazar/?id=" + id;

                    axios.put(endpoint, {})
                        .then(response => {
                            if (response.data.response === 'success') {
                                Swal.fire('Rechazado', response.data.message, 'success');
                                this.cargarSolicitudes();
                            } else {
                                Swal.fire('Error', response.data.message, 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error de Conexión', 'No se pudo rechazar el challenge.', 'error');
                        });
                }
            });
        },

        eliminarChallenge: function (id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: '¿Deseas eliminar este challenge? Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges/delete/?id=" + id;

                    axios.delete(endpoint)
                        .then(response => {
                            if (response.data.response === 'success') {
                                Swal.fire('¡Eliminado!', response.data.message, 'success');
                                this.cargarChallenges();
                            } else {
                                Swal.fire('Error', response.data.message, 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error de Conexión', 'No se pudo eliminar el challenge.', 'error');
                        });
                }
            });
        },

        validarFormulario: function () {
            if (!challengeData.challenge.TITULO || challengeData.challenge.TITULO.trim() === '') {
                toastr.error('El título es obligatorio');
                return false;
            }

            if (!challengeData.challenge.DESCRIPCION || challengeData.challenge.DESCRIPCION.trim() === '') {
                toastr.error('La descripción es obligatoria');
                return false;
            }

            if (!challengeData.challenge.TAG || challengeData.challenge.TAG.trim() === '') {
                toastr.error('El tag es obligatorio');
                return false;
            }

            if (!challengeData.challenge.TAG.startsWith('#')) {
                toastr.error('El tag debe comenzar con #');
                return false;
            }

            const tagSinHash = challengeData.challenge.TAG.slice(1);
            const pattern = /^[a-zA-Z0-9\u00C0-\u00FF.]+$/;

            if (tagSinHash && !pattern.test(tagSinHash)) {
                toastr.error('El tag solo puede contener letras, números y puntos (.). No se permiten espacios.');
                return false;
            }

            if (!challengeData.challenge.ESTADO) {
                toastr.error('El estado es obligatorio');
                return false;
            }

            if (!challengeData.challenge.FECHA_INICIO) {
                toastr.error('La fecha de inicio es obligatoria');
                return false;
            }

            if (!challengeData.challenge.FECHA_FIN) {
                toastr.error('La fecha de fin es obligatoria');
                return false;
            }

            if (!challengeData.challenge.ID_CATEGORIA) {
                toastr.error('La categoría es obligatoria');
                return false;
            }

            const fechaInicio = new Date(challengeData.challenge.FECHA_INICIO);
            const fechaFin = new Date(challengeData.challenge.FECHA_FIN);

            if (fechaFin <= fechaInicio) {
                toastr.error('La fecha de fin debe ser posterior a la fecha de inicio');
                return false;
            }

            // Validar criterios de evaluación
            const criteriosValidos = challengeData.challenge.CRITERIOS_EVALUACION.filter(crit => crit.texto && crit.texto.trim());
            if (criteriosValidos.length > 0) {
                const totalPorcentaje = criteriosValidos.reduce((sum, crit) => sum + (crit.porcentaje || 0), 0);
                if (totalPorcentaje !== 100) {
                    toastr.error('El total de porcentajes de criterios debe ser exactamente 100%');
                    return false;
                }
            }

            return true;
        },

        limpiarFormulario: function () {
            challengeData.challenge = {
                ID: null,
                TITULO: '',
                DESCRIPCION: '',
                TAG: '#',
                REGLAS: [],
                CRITERIOS_EVALUACION: [],
                PREMIOS: [],
                ESTADO: 'activo',
                FECHA_INICIO: '',
                FECHA_FIN: '',
                ORGANIZADOR: '',
                ID_CATEGORIA: '',
                TIPO: 0
            };
            // Limpiar variables de imagen
            challengeData.croppedPreviewSrc = '';
            challengeData.archivoNombre = '';
            challengeData.pendingFileForCrop = null;
            challengeData.totalPorcentaje = 0;
            // Limpiar variables de ganadores
            challengeData.ganadores = [];
            challengeData.participantes = [];
            challengeData.publicacionesPorUsuario = {};
        },

        filtrarTabla: function (searchTerm) {
            const tablaActual = this.vistaActual === 'challenges' ? this.tableChallenges : this.tableSolicitudes;
            const dataActual = this.vistaActual === 'challenges' ? this.challengesData : this.solicitudesData;

            if (!tablaActual) return;

            const term = searchTerm ? searchTerm.toLowerCase() : '';

            if (term === '') {
                tablaActual.clear().rows.add(dataActual).draw();
                appSubheader.totalResultados = dataActual.length;
            } else {
                const filtered = dataActual.filter(challenge => {
                    return (
                        (challenge.TITULO && challenge.TITULO.toLowerCase().includes(term)) ||
                        (challenge.TAG && challenge.TAG.toLowerCase().includes(term)) ||
                        (challenge.ESTADO && challenge.ESTADO.toLowerCase().includes(term)) ||
                        (challenge.ORGANIZADOR && challenge.ORGANIZADOR.toLowerCase().includes(term)) ||
                        (challenge.DESCRIPCION && challenge.DESCRIPCION.toLowerCase().includes(term))
                    );
                });

                tablaActual.clear().rows.add(filtered).draw();
                appSubheader.totalResultados = filtered.length;
            }
        },

        aplicarFiltros: function () {
            if (this.vistaActual === 'challenges') {
                this.cargarChallenges();
            } else if (this.vistaActual === 'solicitudes') {
                this.cargarSolicitudes();
            }
        },

        limpiarFiltros: function () {
            appSubheader.searchTerm = '';
            appSubheader.filtroEstado = '';
            appSubheader.filtroCategoria = '';

            if (this.vistaActual === 'challenges') {
                this.cargarChallenges();
            } else if (this.vistaActual === 'solicitudes') {
                this.cargarSolicitudes();
            }
        },



        // Participantes para edición (usa ID del challenge en edición)
        cargarParticipantesParaEdicion: async function (idChallenge) {
            challengeData.participantes = [];
            try {
                const response = await axios.get(GLOBAL_APISERVER + `/private/custom-blogui/challenge_participantes/?id_challenge=${idChallenge}`);
                if (response.data.response === 'success') {
                    challengeData.participantes = response.data.data;
                }
            } catch (error) { }
        },

        // Cargar publicaciones del usuario para el slot idx
        cargarPublicacionesParaUsuario: async function (idx) {
            const slot = challengeData.ganadores[idx];
            if (!slot || !slot.ID_USUARIO || !challengeData.challenge.ID) return;
            try {
                const response = await axios.get(GLOBAL_APISERVER + `/private/custom-blogui/challenge_publicaciones_usuario/?id_challenge=${challengeData.challenge.ID}&id_usuario=${slot.ID_USUARIO}`);
                if (response.data.response === 'success') {
                    Vue.set(challengeData.publicacionesPorUsuario, slot.ID_USUARIO, response.data.data);
                }
            } catch (error) { }
        },

        // Prefill ganadores existentes en edición
        prefillGanadoresEdicion: async function (idChallenge) {
            try {
                const response = await axios.get(GLOBAL_APISERVER + `/private/custom-blogui/challenge_ganadores/?id_challenge=${idChallenge}`);
                if (response.data.response === 'success') {
                    const existentes = response.data.data || [];
                    const lugaresEnPremios = challengeData.ganadores.map(g => g.LUGAR);

                    // Mapear ganadores existentes a slots de premios
                    challengeData.ganadores.forEach(slot => {
                        const encontrado = existentes.find(g => String(g.LUGAR) === String(slot.LUGAR) && String(g.PUESTO_NOMBRE) === String(slot.PUESTO_NOMBRE));
                        if (encontrado) {
                            slot.ID = encontrado.ID;
                            slot.ID_USUARIO = encontrado.ID_USUARIO ? String(encontrado.ID_USUARIO) : '';
                            slot.ID_BLOGUI = encontrado.ID_BLOGUI ? String(encontrado.ID_BLOGUI) : '';
                            if (!slot.PREMIO && encontrado.PREMIO) slot.PREMIO = encontrado.PREMIO;
                            if (slot.ID_USUARIO) {
                                axios.get(GLOBAL_APISERVER + `/private/custom-blogui/challenge_publicaciones_usuario/?id_challenge=${idChallenge}&id_usuario=${slot.ID_USUARIO}`)
                                    .then(r => {
                                        if (r.data.response === 'success') {
                                            Vue.set(challengeData.publicacionesPorUsuario, slot.ID_USUARIO, r.data.data);
                                        }
                                    });
                            }
                        }
                    });

                    // Agregar ganadores manuales que no coinciden con premios
                    existentes.forEach(g => {
                        const yaExiste = challengeData.ganadores.find(slot =>
                            String(slot.LUGAR) === String(g.LUGAR) &&
                            String(slot.PUESTO_NOMBRE) === String(g.PUESTO_NOMBRE)
                        );
                        if (!yaExiste) {
                            const ganadorManual = {
                                ID: g.ID,
                                LUGAR: g.LUGAR,
                                PUESTO_NOMBRE: g.PUESTO_NOMBRE,
                                ID_USUARIO: g.ID_USUARIO ? String(g.ID_USUARIO) : '',
                                ID_BLOGUI: g.ID_BLOGUI ? String(g.ID_BLOGUI) : '',
                                PREMIO: g.PREMIO || '',
                                esManual: true
                            };
                            challengeData.ganadores.push(ganadorManual);

                            if (ganadorManual.ID_USUARIO) {
                                axios.get(GLOBAL_APISERVER + `/private/custom-blogui/challenge_publicaciones_usuario/?id_challenge=${idChallenge}&id_usuario=${ganadorManual.ID_USUARIO}`)
                                    .then(r => {
                                        if (r.data.response === 'success') {
                                            Vue.set(challengeData.publicacionesPorUsuario, ganadorManual.ID_USUARIO, r.data.data);
                                        }
                                    });
                            }
                        }
                    });
                }
            } catch (error) { }
        },

        // Agregar ganador manual
        agregarGanadorManual: function () {
            const nuevoGanador = {
                ID: null,
                LUGAR: 'custom',
                PUESTO_NOMBRE: '',
                ID_USUARIO: '',
                ID_BLOGUI: '',
                PREMIO: '',
                esManual: true
            };
            challengeData.ganadores.push(nuevoGanador);
        },

        // Limpiar ganador (solo quitar selección sin eliminar el slot)
        limpiarGanador: function (idx) {
            if (idx >= 0 && idx < challengeData.ganadores.length) {
                const ganador = challengeData.ganadores[idx];

                // Si tiene ID (guardado en BD), eliminarlo del backend
                if (ganador.ID) {
                    Swal.fire({
                        title: '¿Quitar ganador?',
                        text: 'Se eliminará la asignación de este ganador',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, quitar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete(GLOBAL_APISERVER + `/private/custom-blogui/challenge_ganadores/delete/?id=${ganador.ID}`)
                                .then(() => {
                                    ganador.ID = null;
                                    ganador.ID_USUARIO = '';
                                    ganador.ID_BLOGUI = '';
                                    toastr.success('Ganador removido del slot');
                                })
                                .catch(() => {
                                    toastr.error('Error al eliminar ganador');
                                });
                        }
                    });
                } else {
                    // Si no tiene ID, solo limpiar los campos
                    ganador.ID_USUARIO = '';
                    ganador.ID_BLOGUI = '';
                }
            }
        },

        // Eliminar ganador manual
        eliminarGanadorManual: function (idx) {
            if (idx >= 0 && idx < challengeData.ganadores.length) {
                const ganador = challengeData.ganadores[idx];

                // Solo permite eliminar ganadores manuales
                if (!ganador.esManual) {
                    toastr.warning('Usa el botón de limpiar para quitar la selección');
                    return;
                }

                // Si tiene ID, eliminarlo del backend
                if (ganador.ID) {
                    Swal.fire({
                        title: '¿Eliminar ganador?',
                        text: 'Esta acción eliminará este ganador permanentemente',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete(GLOBAL_APISERVER + `/private/custom-blogui/challenge_ganadores/delete/?id=${ganador.ID}`)
                                .then(() => {
                                    challengeData.ganadores.splice(idx, 1);
                                    toastr.success('Ganador eliminado');
                                })
                                .catch(() => {
                                    toastr.error('Error al eliminar ganador');
                                });
                        }
                    });
                } else {
                    // Si no tiene ID, solo remover del array
                    challengeData.ganadores.splice(idx, 1);
                }
            }
        },

        // Métodos para manejar reglas

        // Guardar ganadores desde edición
        guardarGanadoresEdicion: async function (idChallenge) {
            const slots = (challengeData.ganadores || []).filter(s => {
                if (!s || !s.ID_USUARIO) return false;
                if (s.esManual && (!s.PUESTO_NOMBRE || s.PUESTO_NOMBRE.trim() === '')) return false;
                return true;
            });

            for (const slot of slots) {
                const idUsuario = slot.ID_USUARIO ? parseInt(slot.ID_USUARIO, 10) : null;
                const idBlogui = slot.ID_BLOGUI ? parseInt(slot.ID_BLOGUI, 10) : null;
                const payload = {
                    ID_CHALLENGE: idChallenge,
                    ID_USUARIO: Number.isFinite(idUsuario) ? idUsuario : null,
                    ID_BLOGUI: Number.isFinite(idBlogui) ? idBlogui : null,
                    LUGAR: slot.LUGAR,
                    PUESTO_NOMBRE: slot.PUESTO_NOMBRE,
                    PREMIO: slot.PREMIO || null
                };
                try {
                    if (slot.ID) {
                        payload.ID = slot.ID;
                        await axios.put(GLOBAL_APISERVER + "/private/custom-blogui/challenge_ganadores/update/", payload);
                    } else {
                        await axios.post(GLOBAL_APISERVER + "/private/custom-blogui/challenge_ganadores/insert/", payload);
                    }
                } catch (error) {
                    console.error('Error al guardar ganador:', error);
                }
            }
        },

        verParticipantes: async function (id) {
            const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/challenges/";
            const th = this;

            try {
                const response = await axios.get(endpoint);

                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudo obtener el challenge", "error");
                    return;
                }

                const challenge = response.data.data.find(c => String(c.ID) === String(id));

                if (!challenge) {
                    Swal.fire("Error", "Challenge no encontrado", "error");
                    return;
                }

                participantesData.challengeTitulo = challenge.TITULO || '';

                await th.cargarParticipantes(id);

                $('#modalVerParticipantes').modal('show');
            } catch (error) {
                Swal.fire("Error", "No se pudo cargar el challenge", "error");
            }
        },

        cargarParticipantes: async function (idChallenge) {
            if (!idChallenge) {
                participantesData.participantes = [];
                return;
            }
            try {
                const response = await axios.get(GLOBAL_APISERVER + `/private/custom-blogui/challenge_participantes_detalle/?id_challenge=${idChallenge}`);
                if (response.data.response === 'success') {
                    participantesData.participantes = response.data.data || [];

                    this.$nextTick(() => {
                        if ($.fn.dataTable.isDataTable('#datatable-participantes')) {
                            $('#datatable-participantes').DataTable().destroy();
                        }

                        participantesData.tableParticipantes = $('#datatable-participantes').DataTable({
                            data: participantesData.participantes,
                            pageLength: 25,
                            dom: 'lrtip',
                            lengthChange: false,
                            responsive: true,
                            searching: false,
                            order: [[0, 'asc']],
                            columns: [
                                {
                                    data: 'NOMBRE',
                                    title: 'Nombre'
                                },
                                {
                                    data: 'USUARIO',
                                    title: 'Usuario',
                                    render: data => `@${data}`
                                },
                                {
                                    data: 'BLOGUI_TITULO',
                                    title: 'Artículo',
                                    render: data => data || 'Sin artículo'
                                },
                                {
                                    data: 'LIKES',
                                    title: 'Likes',
                                    className: 'text-center',
                                    render: data => `<span class="label label-lg label-light-primary label-inline font-weight-bold">${data || 0}</span>`
                                },
                                {
                                    data: 'COMENTARIOS',
                                    title: 'Comentarios',
                                    className: 'text-center',
                                    render: data => `<span class="label label-lg label-light-primary label-inline font-weight-bold">${data || 0}</span>`
                                },
                                {
                                    data: 'VISTAS',
                                    title: 'Visualizaciones',
                                    className: 'text-center',
                                    render: data => `<span class="label label-lg label-light-primary label-inline font-weight-bold">${data || 0}</span>`
                                }
                            ],
                            language: {
                                info: "Mostrando _TOTAL_ participantes",
                                infoEmpty: "No se encontraron participantes",
                                zeroRecords: "No hay participantes registrados",
                                emptyTable: "No hay participantes en este momento"
                            }
                        });
                    });
                }
                else {
                    participantesData.participantes = [];
                }
            } catch (error) {
                participantesData.participantes = [];
                toastr.error("Error al cargar los participantes");
            }
        },
    }
});
