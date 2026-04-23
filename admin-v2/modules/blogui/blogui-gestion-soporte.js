axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

document.addEventListener('DOMContentLoaded', () => {
    let appAdminSoporte = new Vue({
        el: '#vue-admin-soporte',
        data: {
            tipos: [
                'Soporte técnico',
                'Sugerencia',
                'Reporte de bugs',
                'Consulta general',
                'Feedback',
                'Otros'
            ],
            filtrosImagen: [
                'Sin imágenes',
                'Solo imágenes',
            ],
            tabs: [
                { id: 'todos', nombre: 'Todos los reportes' },
                { id: 'abierto', nombre: 'Abierto' },
                { id: 'enprogreso', nombre: 'En progreso / Esperando respuesta' },
                { id: 'resuelto', nombre: 'Resuelto / Cerrado' },
            ],
            tabActiva: 'todos',
            filtroTexto: '',
            filtroCampo: 'Ticket', 
            filtroTipo: '',
            filtroFechaDesde: '',
            filtroFechaHasta: '',
            filtroOrden: "desc",
            filtroConImagen: '',
            filtroTicket: false, // para ordenar ticket
            reportes: [],
            reportesFiltrados: [],
            cargando: true,
            showModal: false,
            showEstadoModal: false,
            showAdjuntoSeparate: false,
            reporteSeleccionado: {},
            message: '',
            placeholder: 'No hay reportes disponibles.',
            noHayReportesConFiltro: false,
            error: false,
            zoomActive: false,
            lensX: 0,
            lensY: 0,
            bgX: 0,
            bgY: 0,
        },
        mounted: async function() {
            this.refreshReportes();
            // recargar cada 5 segundos
            this.interval = setInterval(() => {
                this.refreshReportes();
            }, 5000);
        },
        computed: {
            claseTabla() {
                return this.tabActiva;
            }
        },
        beforeUnmount() {
            // limpiar intervalo al destruir componente
            clearInterval(this.interval);
        },
        methods: {
            async cargarTodosReportes() {
                try {
                    let endpoint= GLOBAL_APISERVER + "/private/custom-blogui/soporte/reportes/todos"
                    const resp = await axios.get(endpoint,
                        { headers: { "Content-Type": "application/json" } }
                    );

                    if (resp.data && resp.data.response === "success") {
                        const tiempoRelativo = fecha => {
                            const diff = (Date.now() - new Date(fecha)) / 1000;
                            if (diff < 60) return `Hace ${Math.floor(diff)}s`;
                            if (diff < 3600) return `Hace ${Math.floor(diff/60)}min`;
                            if (diff < 86400) return `Hace ${Math.floor(diff/3600)}h`;
                            return `Hace ${Math.floor(diff/86400)}d`;
                        };
                        this.reportes = resp.data.reportes.map(r => {
                            return {
                                id: r.ID,
                                id_usuario: r.ID_USUARIO,
                                usuario: r.USUARIO,
                                asunto: r.ASUNTO,
                                tipo: r.TIPO,
                                estado: r.STATUS,
                                estado_original: r.STATUS, // para cambios
                                detalles: r.DETALLES,
                                archivo: r.ARCHIVO_ADJUNTO 
                                ? GLOBAL_REPOSERVER + "/public/" + r.ARCHIVO_ADJUNTO 
                                : null,
                                tiene_adjunto: !!r.ARCHIVO_ADJUNTO,
                                creado: r.FECHA_CREACION,   
                                creadoRelativo: tiempoRelativo(r.FECHA_CREACION),
                            };
                        }).sort((a,b) => new Date(b.creado) - new Date(a.creado)); // más recientes arriba
                    } else {
                            this.message = "No hay reportes.";
                    }
                } catch (e) {
                    console.error(e);
                    this.message = "Error al cargar reportes.";
                    this.error = true;
                } finally {
                    this.cargando = false;
                }
            },
            async aplicarFiltros() {
                let lista = [...this.reportes];

                // Filtro por campo de texto + id_usuario
                if (this.filtroTexto && this.filtroCampo) {
                    let filtro = this.filtroCampo.toLowerCase();
                    const t = this.filtroTexto.toLowerCase();

                    // Primero filtramos
                    lista = lista.filter(r => {
                        const valorCampo = String(r[filtro] || "").toLowerCase();
                        const valorUsuario = String(r.id_usuario || "").toLowerCase();
                        const valorId = String(r.id || "").toLowerCase();

                        if (filtro === 'ticket') {
                            // solo dejamos los exactos o los que empiezan con t
                            return valorId === t || valorId.startsWith(t);
                        }

                        return valorCampo.includes(t) || valorUsuario.includes(t);
                    });

                    // Luego ordenamos SOLO si es ticket
                    if (filtro === 'ticket') {
                        this.filtroTicket = true;
                        lista.sort((a, b) => {
                            const aId = String(a.id || "").toLowerCase();
                            const bId = String(b.id || "").toLowerCase();

                            // exactos primero
                            if (aId === t && bId !== t) return -1;
                            if (bId === t && aId !== t) return 1;

                            // ambos exactos → se quedan igual
                            if (aId === t && bId === t) return 0;

                            // ahora si ambos empiezan con t → ordenar ascendente
                            if (aId.startsWith(t) && bId.startsWith(t)) {
                                const aNum = Number(aId);
                                const bNum = Number(bId);
                                if (!Number.isNaN(aNum) && !Number.isNaN(bNum)) {
                                    return aNum - bNum;
                                }
                                return aId.localeCompare(bId, undefined, { numeric: true });
                            }

                            return 0;
                        });
                    }
                } else this.filtroTicket = false;

                // Filtro por tipo
                if (this.filtroTipo) {
                    lista = lista.filter(r => r.tipo === this.filtroTipo);
                }

                // Filtro por fechas
                const { desde, hasta, corregido } = this.normalizarRangoFechas(
                    this.filtroFechaDesde, 
                    this.filtroFechaHasta
                );

                // Actualizar v-model si se corrigieron fechas invertidas
                if (corregido) {
                    this.filtroFechaDesde = corregido.inicio;
                    this.filtroFechaHasta = corregido.fin;
                }

                corregido.fin = corregido.fin || "";

                if (desde && hasta) {
                    lista = lista.filter(r => {
                        const fecha = new Date(r.creado);
                        const hastaDia = new Date(hasta);
                        hastaDia.setDate(hastaDia.getDate() + 1); // mover al día siguiente
                        hastaDia.setHours(23, 59, 59, 999);
                        return fecha >= desde && fecha <= hastaDia;
                    });
                } else if (desde && !hasta) {
                    // Solo inicio → filtrar solo ese día
                    const finDia = new Date(desde);
                    finDia.setHours(23, 59, 59, 999); // final del mismo día
                    lista = lista.filter(r => {
                        const fecha = new Date(r.creado);
                        return fecha >= desde && fecha <= finDia;
                    });
                } else if (!desde && hasta) {
                    // Solo fin → filtrar hasta ese día inclusive (+1 día para abarcar completo)
                    const inicioDia = new Date(hasta);
                    inicioDia.setDate(inicioDia.getDate() + 1); 
                    inicioDia.setHours(0, 0, 0, 0); // inicio del día

                    const hastaDia = new Date(hasta);
                    hastaDia.setDate(hastaDia.getDate() + 1); // mover al día siguiente
                    hastaDia.setHours(23, 59, 59, 999);

                    // Ahora el rango es [inicioDia, hastaDia)
                    lista = lista.filter(r => {
                        const fecha = new Date(r.creado);
                        return fecha >= inicioDia && fecha < hastaDia;
                    });
                }
                // Filtro por pestaña (estado)
                if (this.tabActiva !== 'todos') {
                    if (this.tabActiva === 'abierto') {
                        lista = lista.filter(r => r.estado === 'Abierto');
                    } else if (this.tabActiva === 'enprogreso') {
                        lista = lista.filter(r => ['En progreso','Esperando respuesta'].includes(r.estado));
                    } else if (this.tabActiva === 'resuelto') {
                        lista = lista.filter(r => ['Resuelto','Cerrado'].includes(r.estado));
                    }
                }
                // Filtro por imágenes adjuntas
                if (this.filtroConImagen) {
                    switch(this.filtroConImagen) {
                        case 'Solo imágenes':
                            lista = lista.filter(r => r.tiene_adjunto);
                            this.placeholder = 'No hay reportes con imágenes.';
                            this.noHayReportesConFiltro = true;
                            break;
                        case 'Sin imágenes':
                            lista = lista.filter(r => !r.tiene_adjunto);
                            this.placeholder = 'No hay reportes sin imágenes.';
                            this.noHayReportesConFiltro = true;
                            break;
                        default:
                            break;
                    }
                }

                // Ordenar
                lista.sort((a,b) => {
                    if (this.filtroTicket) return 0; // si ya ordenamos por ticket, no tocar
                    const fechaA = new Date(a.creado);
                    const fechaB = new Date(b.creado);
                    return this.filtroOrden === "asc" ? fechaA - fechaB : fechaB - fechaA;
                });

                this.reportesFiltrados = lista;
            },
            async limpiarFiltros(imagenes = 'soloImagenes') {
                imagesOnly = imagenes === 'soloImagenes';
                this.filtroConImagen = "";
                this.noHayReportesConFiltro = false;
                this.placeholder = 'No hay reportes disponibles.';
                if (!imagesOnly) {
                    // Resetear valores de los filtros
                    this.filtroTexto = "";
                    this.filtroTipo = "";
                    this.filtroFechaDesde = "";
                    this.filtroFechaHasta = "";
                    this.reportesFiltrados = [...this.reportes];
                }
                this.aplicarFiltros();
            },
            normalizarRangoFechas(inicio, fin) {
                const hoy = new Date();
                hoy.setHours(0, 0, 0, 0); // hoy 00:00
                const hoyISO = hoy.toISOString().slice(0, 10);

                let desde = inicio ? new Date(inicio + "T00:00:00") : null;
                let hasta = fin ? new Date(fin) : null; // inicialmente solo fecha

                const ahora = new Date();

                // --- Ajustar desde si está en el futuro ---
                if (desde && desde > ahora) desde = hoy;

                // --- Ajustar hasta solo si no es la misma fecha que fin ---
                if (hasta) {
                    const hastaFecha = new Date(hasta);
                    hastaFecha.setHours(0,0,0,0);

                    const finFecha = new Date(fin);
                    finFecha.setHours(0,0,0,0);

                    if (hasta > ahora && hastaFecha.getTime() !== finFecha.getTime()) {
                        // asignamos el final del día de hoy
                        hasta.setHours(23, 59, 59, 999);
                    }
                }

                // Si ambos estaban en el futuro → dejamos solo fin como hoy
                if (inicio && fin && new Date(inicio) > ahora && new Date(fin) > ahora) {
                    const hoyFinal = new Date(hoy);
                    hoyFinal.setHours(23, 59, 59, 999);
                    return {
                        desde: null,
                        hasta: hoyFinal,
                        corregido: { inicio: "", fin: hoyISO }
                    };
                }

                // --- Si ambas existen y están invertidas → corregimos ---
                if (desde && hasta && desde > hasta) {
                    let temp = desde;
                    desde = hasta;
                    hasta = temp;
                    return {
                        desde,
                        hasta,
                        corregido: {
                            inicio: desde.toISOString().slice(0,10),
                            fin: hasta.toISOString().slice(0,10)
                        }
                    };
                }

                // finalmente, si hasta existe y es la misma fecha que fin, ajustamos a 23:59:59
                if (hasta) hasta.setHours(23,59,59,999);

                return {
                    desde,
                    hasta,
                    corregido: {
                        inicio: desde ? desde.toISOString().slice(0,10) : inicio || "",
                        fin: hasta ? hasta.toISOString().slice(0,10) : fin || ""
                    }
                };
            },
            moveZoom(e) {
                const rect = e.target.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                this.lensX = x; // la mitad del lens
                this.lensY = y;

                this.bgX = ((x / rect.width) * 100);
                this.bgY = ((y / rect.height) * 100);
            },
            async descartarReporte(rep) {
                if (!rep?.id) return;
                const result = await Swal.fire({
                    title: '¿Descartar este reporte?',
                    text: "Esta acción eliminará y notificará al usuario que se ha descartado su reporte.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#0048bcc4',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, archivar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                    focusCancel: true,
                });

                if (result.isConfirmed) {
                    let endpoint= GLOBAL_APISERVER + "/private/custom-blogui/soporte/archivar"

                    try {
                        const payload = {
                            ID: rep.id,
                            ID_USUARIO: rep.id_usuario
                        };

                        const resp = await axios.post(
                            endpoint,
                            payload,
                            { headers: { "Content-Type": "application/json" } }
                        );

                        if (resp.data && resp.data.response === 'success') {
                            this.message = 'Reporte archivado correctamente.';
                            this.error = false;
                            this.refreshReportes();
                        } else {
                            this.message = resp.data?.message || 'No se pudo archivar el reporte.';
                            this.error = true;
                        }

                        Swal.fire({
                            title: this.error ? "Error" : "Éxito",
                            text: this.message,
                            icon: this.error ? "error" : "success",
                            showConfirmButton: true,
                            timer: 5000,
                        });

                    } catch (err) {

                    } 
                }
            },
            verDetalles(rep) {
                this.reporteSeleccionado = rep;
                this.showModal = true;
                this.$nextTick(() => {
                    const img = this.$refs.adjuntoImg;
                    if (img) {
                        // checamos tamaño al cargar
                        img.onload = () => {
                        const tooWide = img.naturalWidth > 600;
                        const tooTall = img.naturalHeight > window.innerHeight * 0.8;
                        this.showAdjuntoSeparate = tooWide || tooTall;
                        };
                    }
                });
            },
            async moveToNextStep(rep) {
                if (!rep?.id || !rep?.estado) return;
                
                // Definir el flujo de estatus
                const flujo = ['Abierto', 'En progreso', 'Esperando respuesta', 'Resuelto', 'Cerrado'];

                // Encontrar siguiente estatus
                const idx = flujo.indexOf(rep.estado);
                if (idx === -1 || idx === flujo.length - 1) {
                    Swal.fire({
                        title: "Aviso",
                        text: "Este reporte ya está en su última etapa o tiene un estado inválido.",
                        icon: "info",
                        showConfirmButton: true,
                        timer: 4000,
                    });
                    return;
                }

                const siguienteStatus = flujo[idx + 1];

                const result = await Swal.fire({
                    title: `¿Mover a "${siguienteStatus}"?`,
                    text: `El reporte pasará de "${rep.estado}" a "${siguienteStatus}" y se le notificará al usuario.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#0048bc',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                    focusCancel: true,
                });

                if (result.isConfirmed) {
                    let error = false;
                    let message = '';
                    let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/soporte/status";

                    try {
                        const payload = {
                            ID: rep.id,
                            ID_USUARIO: rep.id_usuario,
                            STATUS: siguienteStatus
                        };

                        const resp = await axios.post(
                            endpoint,
                            payload,
                            { headers: { "Content-Type": "application/json" } }
                        );

                        if (resp.data && resp.data.response === 'success') {
                            message = `Reporte movido a "${siguienteStatus}" correctamente.`;
                            error = false;
                            this.refreshReportes();
                        } else {
                            message = resp.data?.message || 'No se pudo actualizar el reporte.';
                            error = true;
                        }

                        Swal.fire({
                            title: error ? "Error" : "Éxito",
                            text: message,
                            icon: error ? "error" : "success",
                            showConfirmButton: true,
                            timer: 5000,
                        });

                    } catch (err) {
                        Swal.fire({
                            title: "Error",
                            text: "Hubo un problema de conexión con el servidor.",
                            icon: "error",
                            showConfirmButton: true,
                        });
                    }
                }
            },
            async customStep(rep, viejoEstado, nuevoEstado) {
                if (!rep?.id || !nuevoEstado) return;

                const flujo = ['Abierto', 'En progreso', 'Esperando respuesta', 'Resuelto', 'Cerrado'];
                if (!flujo.includes(nuevoEstado)) {
                    Swal.fire({
                        title: "Aviso",
                        text: "Estado inválido seleccionado.",
                        icon: "warning",
                        toast: true,
                        position: 'top-right',
                        timer: 4000,
                    });
                    return;
                }

                const result = await Swal.fire({
                    title: `¿Mover a "${nuevoEstado}"?`,
                    text: `El reporte pasará de "${viejoEstado}" a "${nuevoEstado}" y el usuario será notificado.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#0048bc',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                    focusCancel: true,
                });

                if (!result.isConfirmed){
                    this.refreshReportes() 
                    return;
                } 

                try {
                    const endpoint = GLOBAL_APISERVER + "/private/custom-blogui/soporte/status";
                    const payload = { ID: rep.id, ID_USUARIO: rep.id_usuario, STATUS: nuevoEstado };
                    const resp = await axios.post(endpoint, payload, { headers: { "Content-Type": "application/json" } });

                    if (resp.data?.response === 'success') {
                        Swal.fire({
                            title: "Éxito",
                            text: `Reporte movido a "${nuevoEstado}" correctamente.`,
                            icon: "success",
                            showConfirmButton: true,
                            timer: 5000,
                        });
                        this.refreshReportes();
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: resp.data?.message || "No se pudo actualizar el reporte.",
                            icon: "error",
                            showConfirmButton: true,
                        });
                    }
                } catch (err) {
                    Swal.fire({
                        title: "Error",
                        text: "Hubo un problema de conexión con el servidor.",
                        icon: "error",
                        showConfirmButton: true,
                    });
                }
            },
            cambiarTab(tab) {
                this.tabActiva = tab;
                this.aplicarFiltros();
            },
            refreshReportes(){
                this.cargarTodosReportes().then(() => {
                    this.aplicarFiltros();
                });
            },
            closeModal() {
                this.showModal = false;
                this.showAdjuntoSeparate = false;
                this.reporteSeleccionado = {};
            },
            abrirModalEstado(rep) {
                this.reporteSeleccionado = { ...rep }; // clona para edición
                this.showEstadoModal = true;
            },
            closeEstadoModal() {
                this.showEstadoModal = false;
                this.reporteSeleccionado = null;
            },
            guardarCambioEstado() {
                if (this.reporteSeleccionado) {
                this.customStep(
                    this.reporteSeleccionado,
                    this.reporteSeleccionado.estado_original,
                    this.reporteSeleccionado.estado
                );
                }
                this.closeEstadoModal();
            },
            handleRowClick(event, rep) {
                // Si el click vino de un botón/dropdown dentro de la fila, no hacer nada
                if (event.target.closest('.dropdown')) return;
                this.verDetalles(rep);
            },
        }
    });
});
