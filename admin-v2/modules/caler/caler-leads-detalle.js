console.log("🚀 caler-leads-detalle.js CARGADO");
axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

const appCalerLeadsDetalle = new Vue({
    el: '#caler-leads-detalle-app',
    data: {
        //==== Variables para Las tabs de seguimientos y cotizaciones ====
        id_lead: null,
        cargando: true,
        error: null,
        lead: null,
        cursoSeleccionadoModal: null,
        cursosSeguimiento: [],
        cotizaciones: [],
        tab_activa: localStorage.getItem('tab_activa') || 'seguimientos',
        tabs: ['seguimientos', 'cotizaciones'],
        vistaActual: 'cursos',
        cursoSeleccionado: null,
        seguimientos: [],
        filtroBusqueda: '',
        filtroFechaUltimoContacto: '',
        filtroFechaProximoCotacto: '',
        filtroResponsable: '',
        responsables: [],
        cotizacionesAgrupadas: [],
        Busqueda: "",
        FiltroEstatus: "",
        cargandoSeguimientos: false,
        //Filtros para buscar cursos de Lead
        cursosSeguimiento: [],
        filtroNombre: "",
        filtroStatus: "",
        // Variables para el modal de agregar curso
        cursosDisponibles: [],
        cursoSeleccionadoModal: '',
        fechasDisponibles: [],
        fechaSeleccionadaModal: '',
        //Variables para el seguimiento
        seguimientosLead: [],
        filtroBusqueda: "",
        //statusSeleccionado: "Nuevo",
        //variables para modal de seguimiento
        fechaUltimoContacto: "",
        fechaProximoContacto: "",
        responsableSeguimiento: "",
        notasSeguimiento: "",
        estadoSeguimiento: "Nuevo",
        usuarioSesion: "admin",

        //==== Variables para Offcanvas ====
        agendaAbierta: false,
        noteInput: '',
        notesTodo: [],
        notesDone: [],
        idLead: null,
        idUsuario: 1,
        activeTab: 'todo',
        showDeleteModal: false,
        noteToDelete: null,
        noteToDeleteIndex: null,
        mensajeError: '',
        modoEdicion: false,

        //Total de busqueda en cotizaciones
        totalResultadosCotizaciones: 0,
        cargandoFechas: false
    },
    computed: {
        seguimientosFiltrados() {
            return this.seguimientosLead.filter(s => {
                const busca = !this.filtroBusqueda || s.resumen.toLowerCase().includes(this.filtroBusqueda.toLowerCase());
                const resp = !this.filtroResponsable || s.responsable === this.filtroResponsable;
                const fechaUltimoContacto = !this.filtroFechaUltimoContacto || (s.ultimoContacto && s.ultimoContacto.startsWith(this.filtroFechaUltimoContacto));
                const fechaProximoContacto = !this.filtroFechaProximoCotacto || (s.proximoContacto && s.proximoContacto.startsWith(this.filtroFechaProximoCotacto));
                return busca && resp && fechaUltimoContacto && fechaProximoContacto;
            });
        },

        cotizacionesFiltradasBusqueda() {
            const q = (this.Busqueda || "").trim().toLowerCase();
            if (!q) return this.cotizacionesAgrupadas;

            return this.cotizacionesAgrupadas.filter(curso => {
                const byCurso = (curso.nombreCurso || "").toLowerCase().includes(q);
                const byResp = curso.detalles.some(d =>
                    (d.responsable || "").toLowerCase().includes(q)
                );
                return byCurso || byResp;
            });
        },

        cotizacionesFiltradas() {
            const busqueda = this.Busqueda.trim().toLowerCase();
            const filtroEstatus = this.FiltroEstatus;

            return this.cotizacionesAgrupadas.filter(curso => {
                // Filtrar por texto
                const coincideCurso = !busqueda || curso.nombreCurso.toLowerCase().includes(busqueda);
                const coincideResponsable = !busqueda || curso.detalles.some(det =>
                    det.responsable && det.responsable.toLowerCase().includes(busqueda)
                );

                // Filtrar por estatus
                const coincideEstatus = !filtroEstatus || curso.detalles.some(det =>
                    det.estatus && det.estatus === filtroEstatus
                );

                return (coincideCurso || coincideResponsable) && coincideEstatus;
            });
        },
        cursosFiltrados() {
            return this.cursosSeguimiento.filter(curso => {
                const coincideNombre = curso.nombre
                    .toLowerCase()
                    .includes(this.filtroNombre.toLowerCase());

                const coincideStatus =
                    this.filtroStatus === "" ||
                    curso.status === this.filtroStatus;

                return coincideNombre && coincideStatus;
            });
        },
    },

    watch: {
        $route(to, from) {
            if (to.name === 'cotizaciones') {
                this.obtenerCotizaciones();
            }
        },
        cotizacionesFiltradasBusqueda: {
            handler(nuevo) {
                this.totalResultadosCotizaciones = nuevo.length;
            },
            immediate: true
        },
        cursoSeleccionadoModal(newCursoId) {
            if (!newCursoId) {
                this.fechasDisponiblesCurso = [];
                this.fechaRegistro = "";
                return;
            }
            const curso = this.cursosDisponibles.find(c => c.id === newCursoId);
            if (curso && curso.fechasDisponibles.length > 0) {
                this.fechasDisponiblesCurso = curso.fechasDisponibles;
                this.fechaRegistro = ""; // ← permite que se vea la opción por defecto
            } else {
                this.fechasDisponiblesCurso = [];
                this.fechaRegistro = "";
            }
        },
    },

    mounted: function () {
        const params = new URLSearchParams(window.location.search);
        const id = params.get("id");

        if (!id) {
            this.error = "ID no especificado";
            this.cargando = false;
            return;
        }

        this.id_lead = id;
        this.obtenerLead();
        this.obtenerCursosLead();
        this.obtenerCursosDisponibles();
        this.obtenerCotizaciones();
        //this.obtenerSeguimientosLead();
        //this.seguimientosFiltrados();

        //Offcanvas
        const urlParams = new URLSearchParams(window.location.search);
        this.idLead = urlParams.get("id");
        if (this.idLead) {
            this.cargarComentarios();
        }
    },
    methods: {

        cambiarTab(tab) {
            this.tab_activa = tab;
            localStorage.setItem('tab_activa', tab);
        },

        editarLead: function (lead) {
            appCalerLeadsModal.abrirModal('editar', lead);
        },

        /*editarModalSeguimiento(curso) {
            appCalerSeguimientosModal.abrirModal(curso);
        },*/

        async obtenerLead() {
            this.cargando = true;
            try {
                const url = `${GLOBAL_APISERVER}/private/caler/datosCliente/${this.id_lead}`;
                //console.log("Llamando API:", url);

                const res = await axios.get(url);

                //console.log("Respuesta completa API:", res.data);

                if (res.data.response === 'success') {
                    this.lead = res.data.data;
                } else {
                    console.warn("Respuesta API:", res.data);
                    this.error = res.data.message || "Lead no encontrado.";
                }
            } catch (e) {
                console.error("Error Axios:", e);
                this.error = "Error al conectar con la API.";
            } finally {
                this.cargando = false;
            }
        },
        async obtenerCursosLead() {
            try {
                const res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursosLead/${this.id_lead}`);
                //console.log("Cursos desde API:", res.data.data);
                if (res.data.response === 'success') {
                    this.cursosSeguimiento = res.data.data.map(curso => ({
                        id_lead_curso: curso.id_lead_curso,
                        id: curso.id_curso,
                        nombre: curso.NOMBRE,
                        descripcion: curso.DESCRIPCION,
                        costo: curso.COSTO,
                        duracion: curso.DURACION_HORAS,
                        status: curso.STATUS,
                        fechaRegistro: curso.fechaRegistro,
                        fechaCurso: curso.fechaCurso,
                        proximoContacto: curso.proximoContacto,
                        seguimientos: 0, // Valor por defecto (se implementará después)
                        ultimoSeguimiento: curso.FECHA_REGISTRO || "N/A" // Usar fecha de registro como último seguimiento
                    }));
                }
            } catch (e) {
                console.error("Error al obtener cursos del lead", e);
            }
        },
        verSeguimientosCurso(idCurso) {
            console.log("Ver seguimientos del curso", idCurso);
        },
        abrirSeguimientos(curso) {
            this.cursoSeleccionado = curso;
            this.vistaActual = 'seguimientos';
            this.obtenerSeguimientosLead(curso.id_lead_curso);
        },
        limpiarFiltros() {
            this.filtroBusqueda = '';
            this.filtroFecha = '';
            this.filtroResponsable = '';
        },
        limpiarFiltroCursosLead() {
            this.filtroNombre = "";
            this.filtroStatus = "";
        },
        getBadgeClass: function (etapa) {
            switch (etapa) {
                case 'Activo': return 'success';
                case 'Inactivo': return 'danger';
                case 'Nuevo': return 'info';
                case 'Interesado': return 'primary';
                case 'Cotizado': return 'warning';
                case 'Contactado': return 'success';
                case 'Propuesta': return 'secondary';
                case 'Seguimiento': return 'danger';
                case 'Cerrado': return 'dark';
                default: return 'light';
            }
        },
        getBadgeClassSeguimiento: function (etapa) {
            switch (etapa) {
                case 'Completado': return 'success';
                case 'En proceso': return 'warning';
                case 'Pendiente': return 'secondary';
                case 'Cancelado': return 'danger';
                default: return 'light';
            }
        },

        enviarEmail(email, event) {
            event.target.blur();
            if (!email) {
                alert("El lead no tiene correo registrado.");
                return;
            }
            const subject = encodeURIComponent("Seguimiento a tu solicitud");
            const body = encodeURIComponent("Hola, me pongo en contacto contigo para dar seguimiento...");
            window.open(`mailto:${email}?subject=${subject}&body=${body}`);
        },

        llamarLead(telefono, event) {
            event.target.blur();
            const wa = telefono.replace(/\D/g, "");
            window.open(`https://wa.me/${wa}`);
        },
        // Métodos para el modal de agregar curso
        mostrarModalAgregarCurso: function () {
            this.limpiarModalAgregarCurso();
            $('#modalAgregarCurso').modal('show');
        },

        limpiarFiltrosSeguimientos: function () {
            this.filtroBusqueda = '';
            this.filtroFecha = '';
            this.filtroFechaProximoCotacto = '';
            this.filtroFechaUltimoContacto = '';
            this.filtroResponsable = '';
        },

        // Metodos para editar y agregar seguimiento por cursos
        abrirModalEditar(seg) {
            console.log("Seguimiento seleccionado:", seg);
            this.modoEdicion = true;
            this.idSeguimientoEditar = seg.id;
            this.fechaUltimoContacto = seg.ultimoContacto ? seg.ultimoContacto.split(' ')[0] : '';
            this.fechaProximoContacto = seg.proximoContacto ? seg.proximoContacto.split(' ')[0] : '';
            this.notasSeguimiento = seg.resumen;
            this.estadoSeguimiento = seg.estado;

            $("#modalCrearSeguimiento").modal("show");
        },
        mostrarModalAgregarSeguimiento() {
            this.modoEdicion = false;
            this.fechaUltimoContacto = new Date().toISOString().substr(0, 10);
            this.fechaProximoContacto = null;
            this.notasSeguimiento = '';
            this.estadoSeguimiento = 'Nuevo';
            this.mensajeError = null;
            $('#modalCrearSeguimiento').modal('show');
        },
        limpiarCamposSeguimiento() {
            this.fechaUltimoContacto = "";
            this.fechaProximoContacto = "";
            this.notasSeguimiento = "";
            this.estadoSeguimiento = "Nuevo";
        },
        async guardarSeguimiento() {
            if (this.modoEdicion) {
                await this.editarSeguimiento();
            } else {
                await this.crearSeguimientoLead();
            }
        },
        obtenerCursosDisponibles: async function () {
            try {
                const res = await axios.get(`${GLOBAL_APISERVER}/private/caler/obtener_cursos`);
                if (res.data.response === 'success') {
                    // Normalizamos el día actual (sin hora)
                    const hoy = new Date();
                    hoy.setHours(0, 0, 0, 0);

                    this.cursosDisponibles = res.data.data
                        .map(c => {
                            // Mapeamos las fechas disponibles a un formato consistente
                            const fechasValidas = (c.FECHAS || [])
                                .map(f => ({
                                    id: f.ID ?? f.id,
                                    inicio: f.FECHA_INICIO ?? f.fecha_inicio,
                                    fin: f.FECHA_FIN ?? f.fecha_fin
                                }))
                                // Dejamos solo las fechas que sean iguales o posteriores a hoy
                                .filter(f => {
                                    const fechaInicio = new Date(f.inicio);
                                    fechaInicio.setHours(0, 0, 0, 0); // eliminamos hora
                                    return fechaInicio >= hoy;
                                });

                            return {
                                id: c.ID,
                                nombre: c.NOMBRE,
                                descripcion: c.DESCRIPCION,
                                costo: c.COSTO,
                                duracion: c.DURACION_HORAS,
                                fechaProxima: c.FECHA_PROXIMA,
                                fechasDisponibles: fechasValidas
                            };
                        })
                        // Filtramos los cursos que ya no tengan fechas futuras disponibles
                        .filter(c => c.fechasDisponibles.length > 0);
                }
            } catch (e) {
                console.error("Error al obtener cursos disponibles", e);
            }
        },

        // Función corregida para formatear fechas según el tipo de modalidad
        formatearFechaCurso: function (fecha_inicio, fecha_fin, modalidad_nombre) {
            // Corregir el problema de zona horaria - usar solo la fecha sin tiempo
            const inicio = new Date(fecha_inicio + 'T00:00:00');
            const fin = new Date(fecha_fin + 'T00:00:00');

            // Función auxiliar para formatear un día
            const formatearDia = (fecha) => {
                const meses = [
                    'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                    'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
                ];
                return `${fecha.getDate()} de ${meses[fecha.getMonth()]} del ${fecha.getFullYear()}`;
            };

            // Función para obtener todos los sábados entre dos fechas
            const obtenerSabados = (inicio, fin) => {
                const sabados = [];
                const actual = new Date(inicio);

                // Encontrar el primer sábado (día 6)
                while (actual.getDay() !== 6 && actual <= fin) {
                    actual.setDate(actual.getDate() + 1);
                }

                // Agregar todos los sábados hasta la fecha fin (incluyendo la fecha fin si es sábado)
                while (actual <= fin) {
                    sabados.push(new Date(actual));
                    actual.setDate(actual.getDate() + 7); // Siguiente sábado
                }

                return sabados;
            };

            // Función para obtener todos los días entre dos fechas (incluyendo ambos extremos)
            const obtenerTodosLosDias = (inicio, fin) => {
                const dias = [];
                const actual = new Date(inicio);

                // Incluir la fecha fin también
                while (actual <= fin) {
                    dias.push(new Date(actual));
                    actual.setDate(actual.getDate() + 1);
                }

                return dias;
            };

            // Caso 1: Misma fecha inicio y fin (curso de un día)
            if (fecha_inicio === fecha_fin) {
                return formatearDia(inicio);
            }

            // Caso 2: Curso sabatino
            if (modalidad_nombre && modalidad_nombre.toLowerCase().includes('sabatino')) {
                const sabados = obtenerSabados(inicio, fin);
                if (sabados.length === 0) {
                    return formatearDia(inicio);
                }

                // Formatear solo los días (números)
                const dias = sabados.map(s => s.getDate()).join(', ');
                const mes = [
                    'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                    'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
                ][sabados[0].getMonth()];
                const año = sabados[0].getFullYear();

                return `${dias} de ${mes} del ${año}`;
            }

            // Caso 3: Curso regular o corto (múltiples días)
            const todosLosDias = obtenerTodosLosDias(inicio, fin);

            // Si es el mismo mes y año
            if (inicio.getMonth() === fin.getMonth() && inicio.getFullYear() === fin.getFullYear()) {
                // Si son solo 2 días, usar "y"
                if (todosLosDias.length === 2) {
                    const diaInicio = todosLosDias[0].getDate();
                    const diaFin = todosLosDias[1].getDate();
                    const mes = [
                        'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
                    ][inicio.getMonth()];
                    const año = inicio.getFullYear();
                    return `${diaInicio} y ${diaFin} de ${mes} del ${año}`;
                }
                // Si son 3 días o más, mostrar rango
                else {
                    const mes = [
                        'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
                    ][inicio.getMonth()];
                    const año = inicio.getFullYear();
                    return `Del ${inicio.getDate()} al ${fin.getDate()} de ${mes} del ${año}`;
                }
            }

            // Si cruza meses o años - mostrar rango simple
            const meses = [
                'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
            ];

            const mesInicio = meses[inicio.getMonth()];
            const mesFin = meses[fin.getMonth()];

            if (inicio.getFullYear() === fin.getFullYear()) {
                return `Del ${inicio.getDate()} de ${mesInicio} al ${fin.getDate()} de ${mesFin} del ${inicio.getFullYear()}`;
            } else {
                return `Del ${inicio.getDate()} de ${mesInicio} del ${inicio.getFullYear()} al ${fin.getDate()} de ${mesFin} del ${fin.getFullYear()}`;
            }
        },
        cargarFechasCurso: async function () {
            if (!this.cursoSeleccionadoModal) {
                this.fechasDisponibles = [];
                this.fechaSeleccionadaModal = '';
                this.cargandoFechas = false;
                return;
            }

            this.cargandoFechas = true;
            this.fechasDisponibles = [];

            try {
                const res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${this.cursoSeleccionadoModal}/detalle`);
                if (res.data.response === 'success') {
                    this.fechasDisponibles = res.data.data.fechas.map(f => ({
                        id: f.ID,
                        fecha_inicio: f.FECHA_INICIO,
                        fecha_fin: f.FECHA_FIN,
                        modalidad_nombre: f.MODALIDAD_NOMBRE || 'Sin modalidad',
                        fecha_formateada: this.formatearFechaCurso(f.FECHA_INICIO, f.FECHA_FIN, f.MODALIDAD_NOMBRE)
                    }));
                    this.fechaSeleccionadaModal = '';
                }
            } catch (e) {
                console.error("Error al obtener fechas del curso", e);
                this.fechasDisponibles = [];
                this.fechaSeleccionadaModal = '';
            } finally {
                this.cargandoFechas = false;
            }
        },

        agregarCursoAlLead: async function () {
            if (!this.cursoSeleccionadoModal) {
                Swal.fire({
                    title: "Error",
                    text: "Por favor selecciona un curso",
                    icon: "error"
                });
                return;
            }

            if (!this.fechaSeleccionadaModal) {
                Swal.fire({
                    title: "Error",
                    text: "Por favor selecciona una fecha",
                    icon: "error"
                });
                return;
            }

            try {
                const data = {
                    ID_CURSO: this.cursoSeleccionadoModal,
                    ID_FECHA: this.fechaSeleccionadaModal,
                    STATUS: 'Nuevo'
                };

                const res = await axios.post(`${GLOBAL_APISERVER}/private/caler/leads/${this.id_lead}/cursos`, data);

                if (res.data.response === 'success') {
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "Curso agregado exitosamente",
                        icon: "success"
                    });

                    $('#modalAgregarCurso').modal('hide');
                    this.limpiarModalAgregarCurso();
                    this.obtenerCursosLead();
                }
            } catch (e) {
                let mensaje = "Error al agregar el curso";
                if (e.response && e.response.data && e.response.data.message) {
                    mensaje = e.response.data.message;
                }

                Swal.fire({
                    title: "Error",
                    text: mensaje,
                    icon: "error"
                });
            }
        },

        limpiarModalAgregarCurso: function () {
            this.cursoSeleccionadoModal = '';
            this.fechaSeleccionadaModal = '';
            this.fechasDisponibles = [];
        },

        async obtenerCotizaciones() {
            try {
                console.log("=== INICIANDO obtenerCotizaciones ===");
                console.log("ID Lead:", this.id_lead);
                console.log("URL:", `${GLOBAL_APISERVER}/private/caler/cotizaciones/${this.id_lead}`);

                const res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cotizaciones/${this.id_lead}`);

                if (res.data.response === 'success') {
                    console.log("✅ API respondió con success");

                    const cotizaciones = res.data.data
                        .filter(cot => {
                            // Filtrar cotizaciones sin nombre de curso
                            if (!cot.NOMBRE || cot.NOMBRE === null) {
                                return false;
                            }
                            return true;
                        })
                        .map(cot => {
                            return {
                                id: cot.ID,
                                nombreCurso: cot.NOMBRE,
                                cantidadParticipantes: cot.CANTIDAD_PARTICIPANTES,
                                subtotal: cot.SUBTOTAL,
                                descuento: cot.DESCUENTO,
                                total: cot.TOTAL,
                                estatus: cot.ESTATUS,
                                archivoPDF: cot.ARCHIVO_PDF,
                                modalidad: cot.MODALIDAD,
                                pagoAnticipado: cot.PAGO_ANTICIPADO,
                                validez: cot.VALIDEZ_COTIZACION,
                                responsable: cot.RESPONSABLE || cot.responsable || null,
                                responsableIniciales: cot.RESPONSABLE_INICIALES || cot.responsableIniciales || null,
                                fechaCreacion: cot.FECHA_CREACION || cot.fecha_creacion || null,
                                tipoCotizacion: cot.TIPO_COTIZACION || cot.tipo_cotizacion || 'individual',
                                clave: cot.CLAVE || cot.clave || null,
                            };
                        });

                    console.log("Cotizaciones mapeadas (después de filtrar):", cotizaciones);
                    console.log("Total de cotizaciones válidas:", cotizaciones.length);

                    // Agrupar cotizaciones usando TIPO_COTIZACION y CLAVE
                    const grupos = {};

                    cotizaciones.forEach(cot => {
                        let grupoKey;

                        if (cot.tipoCotizacion === 'multiple' && cot.clave) {
                            // Cotizaciones múltiples: agrupar por curso + clave
                            grupoKey = `${cot.nombreCurso}|${cot.clave}`;
                        } else {
                            // Cotizaciones individuales: cada una es un grupo único
                            grupoKey = `${cot.nombreCurso}|individual-${cot.id}`;
                        }

                        if (!grupos[grupoKey]) {
                            grupos[grupoKey] = {
                                nombreCurso: cot.nombreCurso,
                                fechaCreacion: cot.fechaCreacion,
                                clave: cot.clave,
                                tipoCotizacion: cot.tipoCotizacion,
                                cotizaciones: []
                            };
                        }
                        grupos[grupoKey].cotizaciones.push(cot);
                    });

                    console.log("Grupos creados:", grupos);

                    // Crear array final para la tabla
                    this.cotizacionesAgrupadas = Object.values(grupos).map(grupo => ({
                        nombreCurso: grupo.nombreCurso,
                        fechaCreacion: grupo.fechaCreacion,
                        clave: grupo.clave,
                        tipoCotizacion: grupo.tipoCotizacion,
                        detalles: grupo.cotizaciones,
                        abierto: false,
                        multiple: grupo.cotizaciones.length > 1 || grupo.tipoCotizacion === 'multiple'
                    }));

                    console.log("cotizacionesAgrupadas final:", this.cotizacionesAgrupadas);
                } else {
                    console.warn("⚠️ API no respondió con success:", res.data);
                }
            } catch (e) {
                console.error("❌ Error al obtener cotizaciones del lead:", e);
                console.error("Detalles del error:", e.response);
            }
        },

        limpiarFiltros() {
            this.Busqueda = "";
            this.FiltroEstatus = "";
        },

        verCotizaciones: function () {
            const url = `./?view=caler-cotizaciones&menu=caler-cotizaciones&id=${this.id_lead}`;
            window.open(url, '_blank');
        },
        async actualizarEstadoCotizacion(event, detalle) {
            const nuevoEstado = event.target.value;
            const estadoAnterior = detalle.estatus;
            if (nuevoEstado === estadoAnterior) return;

            const { isConfirmed } = await Swal.fire({
                icon: "question",
                title: "¿Estás seguro?",
                text: `¿Deseas actualizar el estado a "${nuevoEstado}"?`,
                showCancelButton: true,
                confirmButtonText: "Sí, actualizar",
                cancelButtonText: "Cancelar"
            });

            if (!isConfirmed) {
                event.target.value = estadoAnterior;
                return;
            }

            try {
                await axios.put(`${GLOBAL_APISERVER}/private/caler/actualizar_estado`, {
                    ID_COTIZACION: detalle.id,
                    ESTADO: nuevoEstado
                });
                detalle.estatus = nuevoEstado;
                Swal.fire({
                    icon: 'success',
                    title: '¡Actualizado!',
                    text: 'Estado actualizado correctamente',
                    timer: 1200,
                    showConfirmButton: false
                });
            } catch (e) {
                event.target.value = estadoAnterior;
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo actualizar el estado'
                });
            }
        },
        async obtenerSeguimientosLead(idLeadCurso) {
            this.seguimientos = [];
            this.responsables = [];

            this.cargandoSeguimientos = true;

            try {
                const res = await axios.get(`${GLOBAL_APISERVER}/private/caler/seguimientos/${idLeadCurso}`);
                // console.log("Seguimientos desde API:", res.data.data);

                if (res.data.response === 'success') {
                    this.seguimientosLead = res.data.data.map(seg => ({
                        id: seg.ID,
                        idLeadCurso: seg.ID_LEAD_CURSOS,
                        curso: seg.curso_nombre,
                        ultimoContacto: seg.FECHA_ULTIMO_CONTACTO || 'N/A',
                        proximoContacto: seg.FECHA_PROXIMO_CONTACTO || 'N/A',
                        responsable: seg.RESPONSABLE || 'Sin asignar',
                        resumen: seg.NOTAS || 'Sin notas',
                        // normaliza estados para clases
                        estado: (seg.ESTADO || '').trim(),
                        expandido: false
                    }));

                    // llena el combo de responsables
                    this.responsables = [...new Set(this.seguimientosLead.map(s => s.responsable).filter(Boolean))];
                } else {
                    this.seguimientosLead = [];
                    this.responsables = [];
                }
            } catch (e) {
                // Si tu API devuelve 404 cuando no hay registros, evita romper la vista
                this.seguimientosLead = [];
                this.responsables = [];
                console.error('Error al obtener seguimientos del curso', e);
            } finally {
                this.cargandoSeguimientos = false;
            }
        },
        formatearFecha(fecha) {
            if (!fecha) return "N/A";

            // Normalizar formato
            const normalizada = fecha.replace(' ', 'T');

            const date = new Date(normalizada);

            // Validar si la fecha es válida
            if (isNaN(date.getTime())) {
                return "Fecha inválida";
            }

            const dia = String(date.getDate()).padStart(2, '0');
            const mes = String(date.getMonth() + 1).padStart(2, '0');
            const anio = date.getFullYear();

            return `${dia}/${mes}/${anio}`;
        },
        crearSeguimientoLead: async function () {
            if (!this.fechaUltimoContacto || this.fechaUltimoContacto === "0000-00-00") {
                this.mensajeError = "⚠️ Debes seleccionar la fecha de último contacto.";
                return;
            }
            if (!this.fechaProximoContacto || this.fechaProximoContacto === "0000-00-00") {
                this.mensajeError = "⚠️ Debes seleccionar la fecha de próximo contacto.";
                return;
            }
            if (!this.notasSeguimiento || !this.notasSeguimiento.trim()) {
                this.mensajeError = "⚠️ Debes escribir una nota.";
                return;
            }
            const maxNotas = 500;
            if (this.notasSeguimiento.length > maxNotas) {
                this.mensajeError = `⚠️ La nota no puede exceder los ${maxNotas} caracteres. 
                (Llevas ${this.notasSeguimiento.length})`;
                return;
            }
            if (!this.estadoSeguimiento) {
                this.mensajeError = "⚠️ Debes seleccionar un estado.";
                return;
            }

            if (!this.cursoSeleccionado) {
                Swal.fire({
                    title: "Error",
                    text: "Por favor selecciona un curso para el seguimiento",
                    icon: "error"
                });
                return;
            }

            if (this.fechaProximoContacto <= this.fechaUltimoContacto) {
                this.mensajeError = "⚠️ La fecha de próximo contacto debe ser posterior a la fecha de último contacto.";
                return;
            }

            const data = {
                responsable: this.responsableSeguimiento,
                fecha_ultimo_contacto: this.fechaUltimoContacto,
                fecha_proximo_contacto: this.fechaProximoContacto,
                notas: this.notasSeguimiento.trim(),
                estado: this.estadoSeguimiento,
                usuario_creacion: this.usuarioSesion
            };

            try {
                const res = await axios.post(
                    `${GLOBAL_APISERVER}/private/caler/crear_seguimiento?id=${this.cursoSeleccionado.id_lead_curso}`,
                    data
                );

                if (res.data.response === "success") {
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "Seguimiento creado correctamente",
                        icon: "success"
                    });

                    $('#modalCrearSeguimiento').modal('hide');

                    // Actualizar tabla
                    this.obtenerSeguimientosLead(this.cursoSeleccionado.id_lead_curso);
                    const index = this.cursosSeguimiento.findIndex(
                        c => c.id_lead_curso === this.cursoSeleccionado.id_lead_curso
                    );
                    if (index !== -1) {
                        // Vue 3
                        this.cursosSeguimiento[index] = {
                            ...this.cursosSeguimiento[index],
                            status: this.estadoSeguimiento
                        };

                        // Vue 2 (si usas Options API antigua)
                        // this.$set(this.cursosSeguimiento[index], 'status', this.estadoSeguimiento);
                    }
                    await this.obtenerCursosLead();

                    this.limpiarCamposSeguimiento();
                    this.mensajeError = null;
                }
            } catch (e) {
                console.error("Error al crear seguimiento", e);
                let mensaje = "Error al crear el seguimiento";
                if (e.response?.data?.message) {
                    mensaje = e.response.data.message;
                }
                Swal.fire({
                    title: "Error",
                    text: mensaje,
                    icon: "error"
                });
            }
        },
        async eliminarSeguimiento(seg) {
            Swal.fire({
                title: "¿Estás seguro?",
                text: "No podrás revertir esta acción",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await axios.delete(`${GLOBAL_APISERVER}/private/caler/delete_seguimientos/${seg.id}`);

                        if (res.data.response === "success") {
                            Swal.fire("Eliminado", "El seguimiento ha sido archivado", "success");
                            // recargar la lista de seguimientos del curso
                            this.obtenerSeguimientosLead(seg.idLeadCurso);
                        } else {
                            Swal.fire("Error", res.data.message || "No se pudo eliminar", "error");
                        }
                    } catch (e) {
                        console.error("Error al eliminar seguimiento", e);
                        Swal.fire("Error", "Ocurrió un problema al eliminar", "error");
                    }
                }
            });
        },
        async editarSeguimiento() {
            if (!this.fechaUltimoContacto || this.fechaUltimoContacto === "0000-00-00") {
                this.mensajeError = "⚠️ Debes seleccionar la fecha de último contacto.";
                return;
            }
            if (!this.fechaProximoContacto || this.fechaProximoContacto === "0000-00-00") {
                this.mensajeError = "⚠️ Debes seleccionar la fecha de próximo contacto.";
                return;
            }
            if (!this.notasSeguimiento || !this.notasSeguimiento.trim()) {
                this.mensajeError = "⚠️ Debes escribir una nota.";
                return;
            }
            const maxNotas = 500;
            if (this.notasSeguimiento.length > maxNotas) {
                this.mensajeError = `⚠️ La nota no puede exceder los ${maxNotas} caracteres. 
                (Llevas ${this.notasSeguimiento.length})`;
                return;
            }
            if (!this.estadoSeguimiento) {
                this.mensajeError = "⚠️ Debes seleccionar un estado.";
                return;
            }

            if (!this.cursoSeleccionado) {
                Swal.fire({
                    title: "Error",
                    text: "Por favor selecciona un curso para el seguimiento",
                    icon: "error"
                });
                return;
            }

            if (this.fechaProximoContacto <= this.fechaUltimoContacto) {
                this.mensajeError = "⚠️ La fecha de próximo contacto debe ser posterior a la fecha de último contacto.";
                return;
            }

            try {
                const body = {
                    fecha_ultimo_contacto: this.fechaUltimoContacto,
                    fecha_proximo_contacto: this.fechaProximoContacto,
                    notas: this.notasSeguimiento,
                    status: this.estadoSeguimiento, // nuevo campo
                    id_lead_curso: this.cursoSeleccionado.id_lead_curso // se usa para actualizar la tabla LEAD_CURSOS
                };

                const res = await axios.put(
                    `${GLOBAL_APISERVER}/private/caler/seguimiento/${this.idSeguimientoEditar}`,
                    body
                );

                if (res.data.response === "success") {
                    Swal.fire("Actualizado", "El seguimiento fue editado correctamente", "success");
                    $("#modalCrearSeguimiento").modal("hide");
                    this.obtenerSeguimientosLead(this.cursoSeleccionado.id_lead_curso);
                    const index = this.cursosSeguimiento.findIndex(
                        c => c.id_lead_curso === this.cursoSeleccionado.id_lead_curso
                    );
                    if (index !== -1) {
                        // Vue 3
                        this.cursosSeguimiento[index] = {
                            ...this.cursosSeguimiento[index],
                            status: this.estadoSeguimiento
                        };

                        // Vue 2 (si usas Options API antigua)
                        // this.$set(this.cursosSeguimiento[index], 'status', this.estadoSeguimiento);
                    }
                } else {
                    Swal.fire("Error", res.data.message || "No se pudo actualizar", "error");
                }
            } catch (e) {
                console.error("Error al editar seguimiento", e);
                Swal.fire("Error", "Ocurrió un problema al editar", "error");
            }
        },

        //===== INICIO: Offcanvas Agenda =====
        toggleAgenda(show) {
            this.agendaAbierta = show;
        },

        async cargarComentarios() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/caler/obtener_comentarios', {
                    params: { id: this.idLead }
                });
                if (response.data && response.data.data) {
                    this.notesTodo = response.data.data.filter(c => c.STATUS === 'Por hacer')
                        .map(c => ({ id: c.ID, content: c.COMENTARIO }));
                    this.notesDone = response.data.data.filter(c => c.STATUS === 'Hecho')
                        .map(c => ({ id: c.ID, content: c.COMENTARIO }));
                }
            } catch (e) {
                console.error('Error al cargar comentarios', e);
            }
        },

        async addNote() {
            if (!this.noteInput.trim()) return;
            try {
                let payload = {
                    ID_LEAD: this.idLead,
                    ID_USUARIO: this.idUsuario,
                    COMENTARIO: this.noteInput,
                    USUARIO_CREACION: this.idUsuario
                };
                let res = await axios.post(GLOBAL_APISERVER + '/private/caler/insert_comentario/', payload);
                if (res.data.response === 'success') {
                    this.noteInput = '';
                    this.cargarComentarios();
                } else {
                    alert('Error: ' + res.data.message);
                }
            } catch (e) {
                alert('Error al enviar comentario');
                console.error(e);
            }
        },

        async marcarHecho(note, index) {
            try {
                let res = await axios.post(GLOBAL_APISERVER + '/private/caler/update_status_comentario/', {
                    ID: note.id,
                    STATUS: 'Hecho'
                });
                if (res.data.response === 'success') {
                    this.notesTodo.splice(index, 1);
                    this.notesDone.push(note);
                    this.activeTab = 'done';
                } else {
                    alert('Error al marcar como hecho: ' + res.data.message);
                }
            } catch (e) {
                console.error(e);
            }
        },

        openDeleteModal(note, index, list) {
            this.noteToDelete = { ...note, list };
            this.noteToDeleteIndex = index;
            this.showDeleteModal = true;
        },

        openDeleteModal(note, index, list) {
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) => {
                if (result.value) {
                    try {
                        let res = await axios.post(GLOBAL_APISERVER + '/private/caler/archivar_comentario/', {
                            ID: note.id
                        });

                        if (res.data.response === 'success') {
                            if (list === 'todo') {
                                this.notesTodo.splice(index, 1);
                            } else {
                                this.notesDone.splice(index, 1);
                            }

                            Swal.fire({
                                title: "¡Eliminado!",
                                text: "La nota ha sido eliminada exitosamente",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: res.data.message || "Ocurrió un error al eliminar la nota",
                                icon: "error"
                            });
                        }
                    } catch (e) {
                        console.error(e);
                        Swal.fire({
                            title: "Error",
                            text: "No se pudo eliminar la nota",
                            icon: "error"
                        });
                    }
                }
            });
        },

        async confirmDelete() {
            if (!this.noteToDelete) return;
            try {
                let res = await axios.post(GLOBAL_APISERVER + '/private/caler/archivar_comentario/', {
                    ID: this.noteToDelete.id
                });
                if (res.data.response === 'success') {
                    if (this.noteToDelete.list === 'todo') {
                        this.notesTodo.splice(this.noteToDeleteIndex, 1);
                    } else {
                        this.notesDone.splice(this.noteToDeleteIndex, 1);
                    }
                    this.cancelDelete();
                } else {
                    alert('Error al archivar: ' + res.data.message);
                }
            } catch (e) {
                console.error(e);
            }
        }
        //===== FIN: Offcanvas Agenda =====
    }
});

// Modal Vue
const appCalerLeadsModal = new Vue({
    el: '#caler-leads-modal',
    data: {
        modalModo: '', // 'nuevo', 'editar'
        leadSeleccionado: {
            NOMBRE: '',
            EMAIL: '',
            TELEFONO: '',
            EMPRESA: '',
            FECHA_ULTIMO_CONTACTO: null,
            FECHA_PROXIMO_CONTACTO: null
        }
    },
    methods: {
        abrirModal: function (modo, lead) {
            this.modalModo = modo;
            if (lead) {
                this.leadSeleccionado = Object.assign({}, lead);
                this.leadSeleccionado.ID = lead.ID || lead.id || null;
            } else {
                this.leadSeleccionado = {
                    NOMBRE: '',
                    EMAIL: '',
                    TELEFONO: '',
                    EMPRESA: '',
                    FECHA_ULTIMO_CONTACTO: null,
                    FECHA_PROXIMO_CONTACTO: null
                };
            }
            $('#caler-leads-modal').modal('show');
        },
        guardarLead: async function () {
            let status = "";
            try {

                const params = new URLSearchParams(window.location.search);
                const idLead = params.get("id");

                if (this.modalModo === "nuevo") {
                    await axios.post(GLOBAL_APISERVER + '/private/caler/leads', this.leadSeleccionado);
                    status = "guardado";
                } else {
                    await axios.put(`${GLOBAL_APISERVER}/private/caler/leads/${idLead}`, this.leadSeleccionado);
                    status = "actualizado";
                }

                Swal.fire({
                    title: `¡Lead ${status}!`,
                    text: `Registro ${status} exitosamente`,
                    icon: "success",
                    timer: 3000
                });

                await appCalerLeadsDetalle.obtenerLead();
                $('#caler-leads-modal').modal('hide');
            } catch (error) {
                Swal.fire({
                    title: error.response?.data?.title || "Error",
                    html: error.response?.data?.message || "Ocurrió un error al guardar.",
                    icon: "error",
                });
            }
        }
    }
});