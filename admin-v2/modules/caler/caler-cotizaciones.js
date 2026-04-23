// Asegúrate de tener axios y que los headers globales estén configurados
axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

const appCalercotizacion = new Vue({
    el: "#cotizador-cursos-app",
    data: {
        id_lead: null,
        id_inscripcion: null,
        id_curso_url: null,
        id_fecha_url: null,
        tieneIdLead: false,
        cursos: [],
        cargando: false,
        error: null,
        mostrarMoral: true,
        mostrarFisica: true,
        tabs: ["Cotizaciones múltiples"],
        tab_activa: "Cotizaciones múltiples",
        form: {
            curso: "",
            fecha: "",
            participantes: 1,
            modalidad: "Presencial",
            pago: "Sin anticipación",
            tipoCliente: "Persona moral"
        },
        multi: {
            curso: "",
            fecha: "",
            participantes: [],
            modalidad: [],
            pagos: [],
            resultados: [],
            tipoCliente: "Ambos"
        },
        config: {
            opcion_descuento: false,
            opcion_pdf: true,
            opcion_fechas: false,
            opcion_notificaciones: true,
            iva: 0,
            ret_isr: 0,
            ret_iva: 0,
            desc_1semana: 0,
            desc_2semanas: 0,
            desc_3_participantes: 0,
            desc_mas_3_participantes: 0,
            desc_remoto: 0,
            duracion_curso: "",
            precio_base: 0
        },
        claveGenerada: null,

        //Modal seleccionar LEAD
        leads: [],
        filtroLead: "",
        id_lead: null,
        nombreLeadSeleccionado: "",
    },

    computed: {
        cotizacionSegura() {
            const c = this.calcularCotizacion();
            return {
                base: c?.base ?? 0,
                descuento: c?.descuento ?? 0,
                subtotal: c?.subtotal ?? 0,
                IvaSubtotal: c?.IvaSubtotal ?? 0,
                iva: c?.iva ?? 0,
                retISR: c?.retISR ?? 0,
                retIVA: c?.retIVA ?? 0,
                total: c?.total ?? 0
            };
        },

        resultadosGenerados() {
            if (!this.multi.curso || !this.multi.fecha) return [];
            if (!this.multi.participantes.length) return [];
            if (!this.multi.modalidad.length) return [];
            if (!this.multi.pagos.length) return [];

            const resultados = [];
            const baseFecha = new Date(this.multi.fecha);
            for (const part of this.multi.participantes) {
                for (const mod of this.multi.modalidad) {
                    for (const pago of this.multi.pagos) {
                        let fechaReal = new Date(baseFecha);
                        if (pago.includes("1 semana")) {
                            fechaReal.setDate(baseFecha.getDate() - 7);
                        } else if (pago.includes("2 semanas")) {
                            fechaReal.setDate(baseFecha.getDate() - 14);
                        }

                        resultados.push({
                            fechaOrden: fechaReal.getTime(),
                            curso: this.multi.curso,
                            participantes: Number(part),
                            modalidad: mod,
                            pago,
                            fecha: this.multi.fecha
                        });
                    }
                }
            }
            return resultados.sort((a, b) => {
                if (a.participantes !== b.participantes) {
                    return a.participantes - b.participantes;
                }
                return a.fechaOrden - b.fechaOrden;

            });

        },
        cursoSeleccionado() {
            return this.cursos.find(c => c.id === this.form.curso) || null;
        },
        multiCursoSeleccionado() {
            return this.cursos.find(c => c.id === this.multi.curso) || null;
        },
        //Seleccionar Lead en el modal
        leadsFiltrados() {
            const f = this.filtroLead.toLowerCase();
            return this.leads.filter(l =>
                l.NOMBRE.toLowerCase().includes(f) ||
                (l.EMAIL && l.EMAIL.toLowerCase().includes(f)) ||
                (l.EMPRESA && l.EMPRESA.toLowerCase().includes(f))
            );
        },
    },

    watch: {
        "multi.participantes": {
            handler() {
                this.generarCombinaciones();
            },
            deep: true
        },
        "multi.modalidad": {
            handler() {
                this.generarCombinaciones();
            },
            deep: true
        },
        "multi.pagos": {
            handler() {
                this.generarCombinaciones();
            },
            deep: true
        },
        'form.participantes'(value) {
            if (value > 10) this.form.participantes = 10;
            if (value < 1) this.form.participantes = 1;
        },
        'form.curso'(nuevoCurso, anteriorCurso) {
            if (nuevoCurso !== anteriorCurso) {
                // Reiniciar campos dependientes
                this.form.fecha = "";
                this.form.participantes = 1;
                this.form.modalidad = "Presencial";
                this.form.pago = "Sin anticipación";
                this.form.tipoCliente = "Persona física";

                // Borrar cotización previa
                this.cotizacion = null;
            }
        },
        'multi.curso'(nuevoCurso, anteriorCurso) {
            if (nuevoCurso !== anteriorCurso) {
                // Reiniciar los campos dependientes
                this.multi.fecha = "";
            }
        },
    },

    mounted() {
        // Detecta el parámetro id en la URL
        const params = new URLSearchParams(window.location.search);
        this.id_lead = params.get("id");
        this.id_inscripcion = params.get("id_inscripcion");
        this.id_curso_url = params.get("id_curso");
        this.id_fecha_url = params.get("id_fecha");
        this.tieneIdLead = !!this.id_lead;

        this.obtenerCursos();
        this.obtenerConfiguracion();

        const urlParams = new URLSearchParams(window.location.search);
        const idLead = urlParams.get('id');

        if (idLead) {
            this.id_lead = idLead;
            this.obtenerNombreLead(idLead);
        }

        // Leer parámetro de participantes de la URL y aplicarlo después de que Vue esté listo
        const participantesUrl = params.get("participantes");
        if (participantesUrl) {
            const numParticipantes = parseInt(participantesUrl, 10);
            if (!isNaN(numParticipantes) && numParticipantes > 0) {
                // Usar $nextTick y setTimeout para asegurar que el DOM esté completamente renderizado
                this.$nextTick(() => {
                    setTimeout(() => {

                        // Para formulario individual
                        this.form.participantes = numParticipantes;

                        // Para cotizaciones múltiples (checkboxes)
                        if (!this.multi.participantes.includes(numParticipantes)) {
                            this.multi.participantes.push(numParticipantes);
                        }

                        // Forzar actualización
                        this.$forceUpdate();
                    }, 800);
                });
            }
        }
    },

    methods: {
        cambiarTab(tab) {
            this.tab_activa = tab;
            if (tab === "Cotizaciones múltiples" && this.tab_activa !== "Cotización individual") {
                this.form.tipoCliente = "";
            }
        },
        nombreCurso(id) {
            const c = this.cursos.find(x => x.id === id);
            return c ? c.nombre : "Sin curso";
        },
        formatFechaLimite(fecha, dias) {
            const partes = fecha.split('/');
            const isoDateStr = `${partes[2]}-${partes[1]}-${partes[0]}`;
            const base = new Date(isoDateStr);
            if (Number.isNaN(base.getTime())) return fecha;

            base.setDate(base.getDate() - dias);
            const dd = String(base.getDate()).padStart(2, '0');
            const mm = String(base.getMonth() + 1).padStart(2, '0');
            const yyyy = base.getFullYear();
            return `${dd}/${mm}/${yyyy}`;

        },
        calcularFechaLimite() {
            let fechaOriginal = new Date(this.form.fecha + "T00:00:00");
            let diasRestar = 0;

            if (this.form.pago === "1 semana antes") diasRestar = 7;
            else if (this.form.pago === "2 semanas antes") diasRestar = 14;

            let fechaCalculada = new Date(fechaOriginal);
            fechaCalculada.setDate(fechaCalculada.getDate() - diasRestar);

            let dia = fechaCalculada.getDate().toString().padStart(2, "0");
            let mes = (fechaCalculada.getMonth() + 1).toString().padStart(2, "0");
            let anio = fechaCalculada.getFullYear();

            return `${dia}/${mes}/${anio}`;
        },
        async guardarConfiguraciones() {
            try {
                const url = `${GLOBAL_APISERVER}/private/caler/actualizar_configuracion`;
                const payload = {
                    descuentos: [
                        { TIPO: "TRES_PARTICIPANTES", PORCENTAJE: this.config.desc_3_participantes },
                        { TIPO: "MAS_TRES_PARTICIPANTES", PORCENTAJE: this.config.desc_mas_3_participantes },
                        { TIPO: "PAGO_ANTICIPADO_1_SEMANA", PORCENTAJE: this.config.desc_1semana },
                        { TIPO: "PAGO_ANTICIPADO_2_SEMANAS", PORCENTAJE: this.config.desc_2semanas },
                        { TIPO: "VIA_REMOTA", PORCENTAJE: this.config.desc_remoto }
                    ],
                    impuestos: [
                        { TIPO: "IVA_GENERAL", PORCENTAJE: this.config.iva },
                        { TIPO: "RETENCION_ISR_MORAL", PORCENTAJE: this.config.ret_isr },
                        { TIPO: "RETENCION_IVA_MORAL", PORCENTAJE: this.config.ret_iva }
                    ]
                };

                await axios.put(url, payload);

                Swal.fire({
                    icon: 'success',
                    title: '¡Guardado!',
                    text: 'Configuraciones guardadas',
                    showConfirmButton: false,
                    timer: 2000
                });
            } catch (e) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo guardar la configuración'
                });
            }
        },
        calcularCotizacion() {
            if (!this.form.curso || !this.form.fecha) return null;

            const cursoSel = this.cursos.find(c => c.id === this.form.curso);
            let participantes = Number(this.form.participantes) || 1;
            let base = cursoSel.precio * participantes;

            // ================= DESCUENTOS =================
            let descuento = 0;

            // Pago anticipado
            if (this.form.pago === "1 semana antes") {
                descuento += base * (this.config.desc_1semana / 100);
            }
            if (this.form.pago === "2 semanas antes") {
                descuento += base * (this.config.desc_2semanas / 100);
            }

            // Descuento por número de participantes
            let desc_part = 0;
            if (participantes === 3) {
                desc_part = this.config.desc_3_participantes;
                descuento += base * (desc_part / 100);
            } else if (participantes > 3) {
                desc_part = this.config.desc_mas_3_participantes;
                descuento += base * (desc_part / 100);
            }

            // Descuento por modalidad remota
            if (this.form.modalidad === "Remota") {
                descuento += base * (this.config.desc_remoto / 100);
            }

            let subtotal = base - descuento;

            // ================= IVA =================
            let iva = subtotal * (this.config.iva / 100);

            let IvaSubtotal = subtotal + iva;

            // ================= RETENCIONES =================
            let retISR = 0, retIVA = 0;
            if (this.form.tipoCliente === "Persona moral") {
                retISR = subtotal * (this.config.ret_isr / 100);
                retIVA = subtotal * (this.config.ret_iva / 100);
            }

            let total = subtotal + iva - retISR - retIVA;

            return {
                base,
                descuento,
                subtotal,
                IvaSubtotal,
                iva,
                retISR,
                retIVA,
                total,
                desc_part
            };
        },
        toggleMoral() {
            if (this.mostrarMoral && this.mostrarFisica) {
                // Estaban ambos, deja solo Moral
                this.mostrarFisica = false;
                this.mostrarMoral = true;
            } else if (this.mostrarMoral && !this.mostrarFisica) {
                // Ya está solo Moral, volver a Ambos
                this.mostrarFisica = true;
                this.mostrarMoral = true;
            } else if (!this.mostrarMoral && this.mostrarFisica) {
                // Estaba solo Física, cambiar a solo Moral
                this.mostrarMoral = true;
                this.mostrarFisica = false;
            }
            this.actualizaTipoCliente();
            this.multi.resultados = this.generarCombinaciones();
        },
        toggleFisica() {
            if (this.mostrarMoral && this.mostrarFisica) {
                // Estaban ambos, deja solo Física
                this.mostrarMoral = false;
                this.mostrarFisica = true;
            } else if (!this.mostrarMoral && this.mostrarFisica) {
                // Ya está solo Física, volver a Ambos
                this.mostrarMoral = true;
                this.mostrarFisica = true;
            } else if (this.mostrarMoral && !this.mostrarFisica) {
                // Estaba solo Moral, cambiar a solo Física
                this.mostrarFisica = true;
                this.mostrarMoral = false;
            }
            this.actualizaTipoCliente();
            this.multi.resultados = this.generarCombinaciones();
        },

        actualizaTipoCliente() {
            if (this.mostrarMoral && !this.mostrarFisica) {
                this.multi.tipoCliente = 'Persona Moral';
            } else if (!this.mostrarMoral && this.mostrarFisica) {
                this.multi.tipoCliente = 'Persona Física';
            } else {
                this.multi.tipoCliente = 'Ambos';
            }
        },

        generarCombinaciones() {
            const resultados = [];
            for (let part of this.multi.participantes) {
                for (let mod of this.multi.modalidad) {
                    for (let pago of this.multi.pagos) {
                        resultados.push({
                            curso: this.multi.curso,
                            participantes: part,
                            modalidad: mod,
                            pago: pago,
                            fecha: this.multi.fecha,
                            tipoCliente: this.multi.tipoCliente
                        });
                    }
                }
            }
            return resultados;
        },
        calcularCotizacionMulti(r) {
            const cursoSel = this.cursos.find(c => String(c.id) === String(r.curso));
            if (!cursoSel) {
                return {
                    base: 0, descPart: 0, descuento: 0, subtotal: 0,
                    iva: 0, retISR: 0, retIVA: 0, totalMoral: 0, totalFisica: 0, ahorro: 0
                };
            }

            const base = cursoSel.precio * r.participantes;

            // =========== DESCUENTOS ===========
            let descuento = 0;

            // Pago anticipado
            if (r.pago === "1 semana antes") {
                descuento += base * (this.config.desc_1semana / 100);
            }
            if (r.pago === "2 semanas antes") {
                descuento += base * (this.config.desc_2semanas / 100);
            }

            // Participantes
            let descPart = 0;
            if (r.participantes === 3) {
                descPart = this.config.desc_3_participantes;
                descuento += base * (descPart / 100);
            } else if (r.participantes > 3) {
                descPart = this.config.desc_mas_3_participantes;
                descuento += base * (descPart / 100);
            }

            // Modalidad
            if (r.modalidad === "Remota") {
                descuento += base * (this.config.desc_remoto / 100);
            }

            const subtotal = base - descuento;

            const iva = subtotal * (this.config.iva / 100);

            const retISR = subtotal * (this.config.ret_isr / 100);
            const retIVA = subtotal * (this.config.ret_iva / 100);
            const totalMoral = subtotal + iva - retISR - retIVA;
            const totalFisica = subtotal + iva;
            const ivasinDesc = base * (this.config.iva / 100);
            const totalFisicaSinDesc = base + ivasinDesc;
            const ahorro = totalFisicaSinDesc - totalFisica;

            // 🔍 DEBUG: Log para el primer registro
            if (r.participantes === 1 && r.pago === "2 semanas antes" && r.modalidad === "Presencial") {
                console.group('🔍 DEBUG Cálculo - 1 part, 2w, Presencial');
                console.log('Precio curso:', cursoSel.precio);
                console.log('Base:', base);
                console.log('Descuento 2w (%):', this.config.desc_2semanas);
                console.log('Descuento total:', descuento);
                console.log('Subtotal:', subtotal);
                console.log('IVA (%):', this.config.iva);
                console.log('IVA monto:', iva);
                console.log('Total Física (subtotal + iva):', totalFisica);
                console.log('Total Moral:', totalMoral);
                console.groupEnd();
            }

            return {
                base,
                descPart,
                descuento,
                subtotal,
                iva,
                retISR,
                retIVA,
                totalMoral,
                totalFisica,
                ahorro
            };
        },
        async obtenerCursos() {
            this.cargando = true;
            try {
                const url = `${GLOBAL_APISERVER}/private/caler/obtener_cursos`;
                const res = await axios.get(url);

                if (res.data.response === 'success') {
                    const hoy = new Date();
                    hoy.setHours(0, 0, 0, 0);

                    this.cursos = res.data.data
                        .map(c => {
                            const fechasValidas = (c.FECHAS || [])
                                .map(f => ({
                                    id: f.ID ?? f.id,
                                    inicio: f.FECHA_INICIO ?? f.fecha_inicio,
                                    fin: f.FECHA_FIN ?? f.fecha_fin
                                }))
                                .filter(f => {
                                    const fechaInicio = new Date(f.inicio);
                                    fechaInicio.setHours(0, 0, 0, 0);
                                    return fechaInicio >= hoy;
                                });

                            return {
                                id: c.ID ?? c.id,
                                nombre: c.NOMBRE ?? c.nombre,
                                precio: c.COSTO ?? c.precio,
                                fechas: fechasValidas
                            };
                        })
                        .filter(c => c.fechas.length > 0);

                } else {
                    this.error = res.data.message || "Curso no encontrado.";
                }

                if (this.id_curso_url && this.id_fecha_url) {
                    const cursoEncontrado = this.cursos.find(c => c.id == this.id_curso_url);
                    if (cursoEncontrado) {
                        this.multi.curso = cursoEncontrado.id;

                        this.$nextTick(() => {
                            const fechaEncontrada = cursoEncontrado.fechas.find(f => f.id == this.id_fecha_url);
                            if (fechaEncontrada) {
                                this.multi.fecha = fechaEncontrada.inicio;
                                console.log('Fecha auto-seleccionada:', fechaEncontrada.inicio);
                            } else {
                                console.warn('Fecha no encontrada con ID:', this.id_fecha_url);
                            }
                        });
                    } else {
                        console.warn('Curso no encontrado con ID:', this.id_curso_url);
                    }
                }
            } catch (e) {
                console.error("Error Axios:", e);
                this.error = "Error al conectar con la API.";
            } finally {
                this.cargando = false;
            }
        },
        async obtenerConfiguracion() {
            this.cargando = true;
            try {
                const url = `${GLOBAL_APISERVER}/private/caler/obtener_configuracion`;
                const res = await axios.get(url);

                if (res.data.response === 'success') {
                    const descuentos = res.data.data.descuentos || [];
                    const impuestos = res.data.data.impuestos || [];

                    const getPorcentaje = (arr, tipo) => {
                        const found = arr.find(x => x.TIPO === tipo);
                        return found ? parseFloat(found.PORCENTAJE) : 0;
                    };

                    this.config.desc_3_participantes = getPorcentaje(descuentos, "TRES_PARTICIPANTES");
                    this.config.desc_mas_3_participantes = getPorcentaje(descuentos, "MAS_TRES_PARTICIPANTES");
                    this.config.desc_1semana = getPorcentaje(descuentos, "PAGO_ANTICIPADO_1_SEMANA");
                    this.config.desc_2semanas = getPorcentaje(descuentos, "PAGO_ANTICIPADO_2_SEMANAS");
                    this.config.desc_remoto = getPorcentaje(descuentos, "VIA_REMOTA");

                    this.config.iva = getPorcentaje(impuestos, "IVA_GENERAL");
                    this.config.ret_isr = getPorcentaje(impuestos, "RETENCION_ISR_MORAL");
                    this.config.ret_iva = getPorcentaje(impuestos, "RETENCION_IVA_MORAL");
                }
            } catch (e) {
                this.error = "No se pudo cargar la configuración de cotizaciones.";
            } finally {
                this.cargando = false;
            }
        },
        corregirNegativo(key) {
            let val = String(this.config[key]);

            val = val.replace(/[^\d]/g, '');

            let num = parseInt(val, 10);

            if (isNaN(num)) num = 0;

            if (String(this.config[key]).match(/[^0-9]/) || num < 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Valor inválido',
                    text: 'Solo se permiten números enteros positivos (sin signos ni letras)',
                    timer: 1500,
                    showConfirmButton: false
                });
            }

            this.config[key] = num;
        },
        async guardarCotizacion() {
            if (!this.tieneIdLead) {
                Swal.fire({ icon: 'warning', title: 'ID de lead no detectado' });
                return;
            }

            const buildPayload = (source, cotizacion) => {
                // buscar el curso y la fecha seleccionada
                const cursoSel = this.cursos.find(c => c.id == source.curso);
                const fechaSel = cursoSel?.fechas?.find(f => f.inicio == source.fecha);

                let total;
                if (cotizacion.totalFisica !== undefined || cotizacion.totalMoral !== undefined) {
                    const tipo = (source.tipoCliente || "").toLowerCase();
                    if (tipo === "persona física") total = cotizacion.totalFisica;
                    else if (tipo === "persona moral") total = cotizacion.totalMoral;
                    else total = cotizacion.totalFisica;
                } else {
                    total = cotizacion.total;
                }

                const payload = {
                    ID_LEAD: this.id_lead,
                    ID_CURSO: source.curso,
                    CANTIDAD_PARTICIPANTES: Number(source.participantes),
                    SUBTOTAL: cotizacion.subtotal,
                    DESCUENTO: cotizacion.descuento,
                    TOTAL: total,
                    ESTATUS: "Enviada",
                    ARCHIVO_PDF: "cotizacion.pdf",
                    MODALIDAD: (source.modalidad === "Remota" ? "Virtual" : "Presencial"),
                    PAGO_ANTICIPADO: source.pago,
                    VALIDEZ_COTIZACION: source.fecha,
                    ID_FECHA: fechaSel ? fechaSel.id : null,
                    TIPO_CLIENTE: source.tipoCliente ? source.tipoCliente : ((this.form.tipoCliente || this.multi.tipoCliente) ? (this.form.tipoCliente || this.multi.tipoCliente) : 'Ambos'),
                    TIPO_COTIZACION: this.tab_activa === 'Cotizaciones múltiples' ? 'multiple' : 'individual'
                };

                // Solo agregar ID_INSCRIPCION si existe Y es diferente del ID_LEAD
                // Si id_inscripcion == id_lead, significa que el contacto principal NO está inscrito
                // y se está usando incorrectamente el ID_LEAD como ID_INSCRIPCION
                if (this.id_inscripcion && String(this.id_inscripcion) !== String(this.id_lead)) {
                    payload.ID_INSCRIPCION = this.id_inscripcion;
                    console.log('✅ ID_INSCRIPCION agregado al payload:', this.id_inscripcion);
                } else {
                    if (this.id_inscripcion && String(this.id_inscripcion) === String(this.id_lead)) {
                        console.log('⚠️ ID_INSCRIPCION omitido (es igual al ID_LEAD - contacto principal no inscrito)');
                    } else {
                        console.log('ℹ️ ID_INSCRIPCION omitido (no disponible)');
                    }
                }

                return payload;
            };

            // MÚLTIPLE
            if (this.tab_activa === "Cotizaciones múltiples") {
                if (!this.multi.curso || !this.multi.fecha || !this.resultadosGenerados.length) {
                    Swal.fire({ icon: 'warning', title: 'Completa todos los datos' });
                    return;
                }

                let errores = 0, exitos = 0, enviados = 0;

                // Determinar los tipos de cliente a guardar
                let tiposCliente = [];
                if (this.multi.tipoCliente === "Ambos") {
                    tiposCliente = ["Ambos"];
                } else {
                    tiposCliente = [this.multi.tipoCliente];
                }

                // Recuento total real a enviar
                const registrosTotales = this.resultadosGenerados.length * tiposCliente.length;

                const showResumen = () => {
                    if (errores === 0) Swal.fire({ icon: 'success', title: 'Todas guardadas', text: 'Cotizaciones múltiples guardadas exitosamente' });
                    else if (exitos === 0) Swal.fire({ icon: 'error', title: 'Error', text: 'Ninguna cotización se pudo guardar' });
                    else Swal.fire({ icon: 'warning', title: 'Parcial', text: `Guardadas: ${exitos}, Fallidas: ${errores}` });
                };

                const claveResp = await axios.get(`${GLOBAL_APISERVER}/private/caler/proxima_clave?id_curso=${this.multi.curso}`);
                const clave = claveResp.data.clave;
                console.log('CLAVE obtenida del endpoint (múltiple):', clave);
                this.claveGenerada = clave;

                this.resultadosGenerados.forEach(r => {
                    tiposCliente.forEach(tipo => {
                        const registro = { ...r, tipoCliente: tipo };
                        const cot = this.calcularCotizacionMulti(registro);
                        // Depuración del cálculo
                        console.log(
                            `------ DEPURACIÓN ${tipo} ------`,
                            {
                                participantes: registro.participantes,
                                modalidad: registro.modalidad,
                                pago: registro.pago,
                                subtotal: cot.subtotal,
                                descuento: cot.descuento,
                                iva: cot.iva,
                                retISR: cot.retISR,
                                retIVA: cot.retIVA,
                                totalFisica: cot.totalFisica,
                                totalMoral: cot.totalMoral
                            }
                        );
                        const payload = buildPayload(registro, cot);
                        payload.CLAVE = clave;
                        console.log(`TOTAL GUARDADO (${tipo}):`, payload.TOTAL);

                        console.log("Payload enviado:", JSON.stringify(payload, null, 2));

                        axios.post(`${GLOBAL_APISERVER}/private/caler/registrar_cotizacion`, payload)
                            .then((response) => {
                                console.log('✅ Guardado exitoso:', response.data);
                                exitos++;
                                enviados++;
                                if (enviados === registrosTotales) showResumen();
                            })
                            .catch((error) => {
                                console.error('❌ ERROR al guardar:', error.response?.data || error.message);
                                console.error('Payload que falló:', payload);
                                errores++;
                                enviados++;
                                if (enviados === registrosTotales) showResumen();
                            });
                    });

                });
            }

        },
        async enviarCorreo() {
            if (!this.tieneIdLead) {
                Swal.fire({ icon: 'warning', title: 'ID de lead no detectado' });
                return;
            }

            await this.guardarCotizacion();

            let payload = null;
            let url = null;

            if (this.tab_activa === "Cotizaciones múltiples") {
                if (!this.multi.curso || !this.multi.fecha || !this.resultadosGenerados.length) {
                    Swal.fire({ icon: 'warning', title: 'Completa todos los datos' });
                    return;
                }
                const resultados = this.resultadosGenerados.map(r => {
                    const cot = this.calcularCotizacionMulti(r);

                    // Descuento total en porcentaje
                    const descTotalPorcentaje = cot.base > 0 ? ((cot.descuento / cot.base) * 100).toFixed(2) : 0;

                    // Texto de anticipo como en individual
                    const anticipoTexto =
                        r.pago === "1 semana antes" ? "1 semana antes" :
                            r.pago === "2 semanas antes" ? "2 semanas antes" :
                                "Sin anticipación";

                    // Fecha máxima de pago
                    const fechaMaxPago = this.formatFechaLimite(
                        r.fecha,
                        r.pago === "1 semana antes" ? 7 :
                            r.pago === "2 semanas antes" ? 14 : 0
                    );

                    // Modalidad simplificada a "Sí" o "No"
                    const remotaTexto = r.modalidad === "Remota" ? "Sí" : "No";

                    return {
                        num_participantes: r.participantes,
                        desc_part: cot.descPart,
                        anticipo: anticipoTexto,
                        remota_si_no: remotaTexto,
                        desc_total: descTotalPorcentaje,
                        fecha_max_pago: fechaMaxPago,
                        total_moral: cot.totalMoral.toFixed(2),
                        total_fisica: cot.totalFisica.toFixed(2),
                        ahorro: cot.ahorro.toFixed(2)
                    };
                });

                payload = {
                    id_lead: this.id_lead,
                    tipo: 'multiple',
                    clave: this.claveGenerada,
                    cotizacion: {
                        curso_ID: 3,  // Valor estático (el real se obtiene de id_fecha)
                        id_fecha: this.multi.fecha,  // ← Este es el que se usa para obtener el curso
                        fecha: this.cursos.find(c => c.id === this.multi.curso)?.fechas?.find(f => f.id === this.multi.fecha)?.inicio || this.multi.fecha,
                        resultados,
                        mostrar_moral: this.mostrarMoral,
                        mostrar_fisica: this.mostrarFisica
                    }
                };

                url = `${GLOBAL_APISERVER}/private/caler/cotizacion/enviar-correo-multiple`;
            }

            // Payload
            if (payload && url) {
                try {
                    await axios.post(url, payload);
                    Swal.fire({
                        icon: 'success',
                        title: '¡Enviado!',
                        text: this.tab_activa === "Cotizaciones múltiples"
                            ? 'Correo de cotizaciones múltiples enviado.'
                            : 'Correo de cotización individual enviado.'
                    });
                } catch (err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: (err.response?.data?.message) || 'No se pudo enviar el correo'
                    });
                }
            }
        },
        generarPDFIndividual() {
            const resultado = this.calcularCotizacion();
            if (!resultado) {
                Swal.fire({
                    icon: 'success',
                    title: 'Alerta!',
                    text: 'No hay resultados para exportar',
                    showConfirmButton: false,
                    timer: 2000
                });
                return;
            }

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            // === ENCABEZADO ===
            doc.setFontSize(20);
            doc.setTextColor(0, 51, 102);
            doc.text("CALER", 20, 20);

            let fechaOriginal = new Date(this.form.fecha + "T00:00:00");
            let diasRestar = 0;

            if (this.form.pago === "1 semana antes") {
                diasRestar = 7;
            } else if (this.form.pago === "2 semanas antes") {
                diasRestar = 14;
            }

            let fechaCalculada = new Date(fechaOriginal);
            fechaCalculada.setDate(fechaCalculada.getDate() - diasRestar);

            let dia = fechaCalculada.getDate().toString().padStart(2, "0");
            let mes = (fechaCalculada.getMonth() + 1).toString().padStart(2, "0");
            let anio = fechaCalculada.getFullYear();
            let fechaFinal = `${mes}/${dia}/${anio}`;

            doc.setFontSize(11);
            doc.setTextColor(100);
            doc.text(`Fecha: ${fechaFinal}`, 160, 20, { align: "right" });

            doc.setFont("helvetica", "bold");
            doc.text("Fecha del curso:", 20, 50);
            doc.setFont("helvetica", "normal");
            doc.text(this.form.fecha || "No especificada", 60, 50);

            doc.setFont("helvetica", "bold");
            doc.text("Curso:", 20, 58);
            doc.setFont("helvetica", "normal");
            const curso = this.cursos.find(c => c.id === this.form.curso)?.nombre || "No especificado";
            const textWidth = 150;
            const splitCurso = doc.splitTextToSize(curso, textWidth);
            doc.text(splitCurso, 40, 58);

            // === TABLA DE CONCEPTOS ==
            let rows = [];

            rows.push(["Costo de curso", `$${resultado.base.toFixed(2)}`]);

            rows.push([`IVA (${this.config.iva}%)`, `$${resultado.iva.toFixed(2)}`]);

            rows.push(["Subtotal", `$${resultado.IvaSubtotal.toFixed(2)}`]);

            // Descuentos aplicados
            if (resultado.descuento > 0) {
                rows.push(["Descuento aplicado", `-$${resultado.descuento.toFixed(2)}`]);
            }

            if (this.form.tipoCliente === "Persona moral") {
                rows.push([`Retención ISR (${this.config.ret_isr}%)`, `-$${resultado.retISR.toFixed(2)}`]);
                rows.push([`Retención IVA (${this.config.ret_iva}%)`, `-$${resultado.retIVA.toFixed(2)}`]);
            }

            doc.autoTable({
                head: [["Descripción", "Total"]],
                body: rows,
                startY: 85,
                theme: "striped",
                headStyles: { fillColor: [41, 57, 85], halign: "center" },
                styles: { halign: "center" },
                columnStyles: {
                    0: { halign: "left" }
                }
            });

            let finalY = doc.lastAutoTable.finalY + 10;

            // === TOTAL ===
            doc.setFont("helvetica", "bold");
            doc.setFontSize(14);
            doc.setTextColor(0, 51, 102);
            doc.text(`TOTAL: $${resultado.total.toFixed(2)}`, 20, finalY);

            // === NOTA ===
            finalY += 20;
            doc.setFont("helvetica", "normal");
            doc.setFontSize(10);
            doc.setTextColor(80);
            doc.text(
                "Nota: La cotización es válida hasta la fecha: " + fechaFinal + ". La fecha de ejecución del servicio se coordinará según disponibilidad.",
                20,
                finalY,
                { maxWidth: 170 }
            );

            // === CONTACTO ===
            let pageHeight = doc.internal.pageSize.getHeight();
            let footerY = pageHeight - 20;
            doc.setDrawColor(0, 0, 0);
            doc.setFillColor(0, 0, 0);
            doc.rect(20, footerY, 170, 10, "F"); // fondo negro

            doc.setTextColor(255, 255, 255); // letras blancas
            doc.setFont("helvetica", "bold");
            doc.text("Correo: contacto@caler.com | Tel: +52 123 456 7890", 25, finalY + 7);

            // Guardar
            doc.save("cotizacion.pdf");
        },

        generarPDFMultiple() {

            let finalY = 85;

            if (!this.resultadosGenerados.length) {
                Swal.fire({
                    icon: 'success',
                    title: 'Alerta!',
                    text: 'No hay resultados para exportar',
                    showConfirmButton: false,
                    timer: 2000
                });
                return;
            }

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            // === ENCABEZADO ===
            doc.setFontSize(20);
            doc.setTextColor(0, 51, 102);
            doc.text("CALER", 20, 20);

            // Curso y fecha
            doc.setFontSize(11);
            doc.setFont("helvetica", "bold");
            doc.text("Fecha del curso:", 20, 50);
            doc.setFont("helvetica", "normal");
            doc.text(this.multi.fecha || "No especificada", 60, 50);

            doc.setFont("helvetica", "bold");
            doc.text("Curso:", 20, 58);
            doc.setFont("helvetica", "normal");
            const curso = this.cursos.find(c => c.id === this.multi.curso)?.nombre || "No especificado";
            const textWidth = 150;
            const splitCurso = doc.splitTextToSize(curso, textWidth);
            doc.text(splitCurso, 40, 58);

            let nextY = 58 + splitCurso.length * 7;

            doc.setFont("helvetica", "bold");
            doc.text("Costo de curso:", 20, nextY);
            doc.setFont("helvetica", "normal");
            const cursoPre = Number(this.cursos.find(c => c.id === this.multi.curso)?.precio) || 0;
            const formattedPrecio = cursoPre.toLocaleString("en-US", { style: "currency", currency: "USD" });
            doc.text(formattedPrecio, 60, nextY);

            // === TABLA COMPARATIVA ===
            if (this.resultadosGenerados.length) {
                // Definir las columnas base (siempre se muestran)
                let headers = ["Part.", "Desc. Part.", "Anticipo Sem.", "Modalidad", "Desc. Total", "Fecha Límite"];
                let colIndexes = [0, 1, 2, 3, 4, 5];

                // Agregar Persona moral si está activa
                if (this.mostrarMoral) {
                    headers.push("Total Moral");
                    colIndexes.push(6);
                }

                // Agregar Persona física si está activa
                if (this.mostrarFisica) {
                    headers.push("Total Física");
                    colIndexes.push(7);
                }

                // Ahorro siempre lo dejamos
                headers.push("Ahorro");
                colIndexes.push(8);

                // Construir el body filtrando columnas según colIndexes
                let tablaComparativa = this.resultadosGenerados.map(r => {
                    const cot = this.calcularCotizacionMulti(r);

                    // Pago (anticipo)
                    let anticipo = "No";
                    if (r.pago === "1 semana antes") anticipo = "1";
                    else if (r.pago === "2 semanas antes") anticipo = "2";

                    // Modalidad
                    let modalidad = (r.modalidad === "Presencial") ? "Presencial" : "Remota";

                    // Desc. Total %
                    const descTotal = ((cot.descuento / (cot.base || 1)) * 100).toFixed(0) + "%";

                    // Fecha límite
                    let fechaLimite = this.formatFechaLimite(r.fecha, 0); // al momento del curso = fecha del curso
                    if (r.pago === "1 semana antes") fechaLimite = this.formatFechaLimite(r.fecha, 7);
                    else if (r.pago === "2 semanas antes") fechaLimite = this.formatFechaLimite(r.fecha, 14);

                    // Fila completa
                    let row = [
                        r.participantes,
                        cot.descPart + "%",
                        anticipo,
                        modalidad,
                        descTotal,
                        fechaLimite,
                        `$${cot.totalMoral.toFixed(2)}`,
                        `$${cot.totalFisica.toFixed(2)}`,
                        `$${cot.ahorro.toFixed(2)}`
                    ];

                    // Filtrar solo las columnas activas
                    return colIndexes.map(i => row[i]);
                });

                // Dibujar la tabla
                doc.autoTable({
                    head: [headers],
                    body: tablaComparativa,
                    startY: finalY + 10,
                    theme: "grid",
                    headStyles: { fillColor: [41, 57, 85], halign: "center" },
                    styles: { fontSize: 9, halign: "center" },
                    columnStyles: {
                        // aplica estilos según la posición final de cada columna
                        [headers.indexOf("Ahorro")]: { halign: "right", textColor: [0, 128, 0], fontStyle: "bold" }
                    }
                });

                finalY = doc.lastAutoTable.finalY + 10;
            }

            // === CONTACTO ===
            let pageHeight = doc.internal.pageSize.getHeight();
            let footerY = pageHeight - 20;
            doc.setDrawColor(0, 0, 0);
            doc.setFillColor(0, 0, 0);
            doc.rect(20, footerY, 170, 10, "F"); // fondo negro

            doc.setTextColor(255, 255, 255); // letras blancas
            doc.setFont("helvetica", "bold");
            doc.text("Correo: contacto@caler.com | Tel: +52 123 456 7890", 25, finalY + 7);

            // Guardar
            doc.save("cotizacion.pdf");
        },

        //Modal seleccionar LEAD
        async abrirModalLeads() {
            try {
                // Traer todos los leads (límite de 1000)
                const res = await axios.get(`${GLOBAL_APISERVER}/private/caler/leads?limite=1000`);
                if (res.data.response === 'success') {
                    this.leads = res.data.data;
                    const modal = new bootstrap.Modal(document.getElementById('modalSeleccionarLead'));
                    modal.show();
                } else {
                    Swal.fire({ icon: 'warning', title: 'Sin leads', text: 'No se encontraron leads.' });
                }
            } catch (e) {
                console.error("Error cargando leads:", e);
                Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar los leads.' });
            }
        },
        seleccionarLead(lead) {
            this.id_lead = lead.ID;
            this.nombreLeadSeleccionado = lead.NOMBRE;
            this.tieneIdLead = true;

            Swal.fire({
                icon: 'success',
                title: 'Lead seleccionado',
                text: `${lead.NOMBRE} (${lead.EMAIL})`,
                timer: 1500,
                showConfirmButton: false
            });

            setTimeout(() => {
                try {
                    const modalEl = document.getElementById('modalSeleccionarLead');
                    const bsModal = bootstrap.Modal.getInstance(modalEl);
                    if (bsModal) bsModal.hide();
                } catch (e) { }

                try {
                    $('#modalSeleccionarLead').modal('hide');
                } catch (e) { }

                const modal = document.getElementById('modalSeleccionarLead');
                if (modal) {
                    modal.classList.remove('show');
                    modal.style.display = 'none';
                    modal.setAttribute('aria-hidden', 'true');
                    modal.removeAttribute('aria-modal');
                    modal.removeAttribute('role');
                }

                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();

                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            }, 1600);
        },
        async obtenerNombreLead(id) {
            try {
                const res = await axios.get(`${GLOBAL_APISERVER}/private/caler/leads?limite=1000`);
                if (res.data.response === "success") {
                    const leads = res.data.data;
                    const lead = leads.find(l => l.ID == id);
                    if (lead) {
                        this.nombreLeadSeleccionado = lead.NOMBRE;
                    } else {
                        this.nombreLeadSeleccionado = "Desconocido";
                    }
                }
            } catch (error) {
                console.error("Error al obtener el nombre del lead:", error);
                this.nombreLeadSeleccionado = "Error al cargar";
            }
        },
    },
});