axios.defaults.withCredentials = true;

// Verificar que global_apiserver esté definido
if (typeof global_apiserver === 'undefined') {
    console.error('global_apiserver no está definido. Verificando si apiserver.js se cargó correctamente...');
    var global_apiserver = 'https://dev.clevertechnology.com.mx/dev/jaimeel/clevercloud/api';
}

axios.defaults.headers.common['token'] = global_token; // for all requests 
axios.defaults.headers.common['sesion'] = global_sesion; // for all requests 
//import qs from 'qs';

let appcursos = new Vue({
    el: '#appcursos',
    data: {
        fechaHoy: new Date().toISOString().split("T")[0],
        horarios_por_tipo: [],
        heroVisible: false,
        modal_visible: false,
        coursesVisible: true,
        personalizadoVisible: false,
        mobileMenuOpen: false,
        cursostype: [],
        courses: [],
        keyCursosCard: 0,
        Regular: false,
        Sabatino: false,
        Corto: false,
        delayTimer: null,
        total_de_registros: 0,
        total_de_paginas: 0,
        cantidad_registros_elegida: 6,
        pagina_actual: 1,
        scroll_modal: 0,
        curso_seleccionado: null,
        curso_detalles: null,
        horario_tipo: 'regular',
        loading: true,
        busqueda: "",
        primeraCarga: true,
        benefits: [
            "Contenido adaptado a sus procesos y necesidades específicas",
            "Flexibilidad de horarios y ubicación",
            "Casos práctivos basados en su realidad operativa",
            "Descuentos por capacitación a grupos"
        ],
        form: {
            nombre: "",
            email: "",
            telefono: "",
            empresa: "",
            modalidad: "",
            participantes: 1,
            nombre_curso: "",
            pago_anticipado: "",
            tipo_cliente: "Persona Física",
        },
        modal_formulario: false,
        errores: {
            telefono: ''
        },
        perfil: {
            ID: (userData && userData.ID) || "",
            NOMBRE: (userData && userData.NOMBRE) || "",
            APELLIDOS: (userData && userData.APELLIDOS) || "",
            EMAIL: (userData && userData.EMAIL) || "",
            TELEFONO: (userData && userData.TELEFONO) || "",
            USUARIO: (userData && userData.USUARIO) || "",
            EMPRESA: (userData && userData.EMPRESA) || ""
        },
        errores: {
            NOMBRE: "",
            USUARIO: "",
            TELEFONO: ""
        },
        mesSeleccionado: "",
        anioSeleccionado: "",
        aniosDisponibles: [],
        fecha: "",
        fechas_disponibles: "",
        mesesDisponiblesPorAnio: {},
        mesesDisponibles: []
    },

    mounted() {
        this.heroVisible = true;
        this.coursesVisible = true;
        this.ctaVisible = true;
        this.personalizadoVisible = true;
        this.primeraCarga = true;

        // console.log("token caler:", global_token);

        // Cargar años disponibles al inicio
        this.extraerAniosDisponibles();


        setTimeout(() => {
            this.primeraCarga = false;

            if (!this.busqueda || this.busqueda.trim() === '' || this.busqueda === 'null') {
                this.get_cursos();
            }
        }, 400);

        // console.log('Datos del usuario cargados:', userData);
        // console.log('Perfil inicializado:', this.perfil);
    },

    computed: {
        horarios_filtrados_fecha() {
            return this.horarios_por_tipo.filter(horario => {
                if (!horario.FECHA_INICIO) return false;

                // Convertir a Date
                const fechaInicio = new Date(horario.FECHA_INICIO.split('T')[0]);
                const hoy = new Date(this.fechaHoy);

                return fechaInicio >= hoy;
            });
        },

        paginas_acortadas() {
            const total = this.paginasTotalesFiltradas;
            const actual = this.pagina_actual;
            const max_visible = 10;
            const paginas = [];

            let start = 1;
            let end = total;

            if (total > max_visible) {
                const half = Math.floor(max_visible / 2);

                if (actual <= half) {
                    start = 1;
                    end = max_visible;
                } else if (actual >= total - half) {
                    start = total - max_visible + 1;
                    end = total;
                } else {
                    start = actual - half + 1;
                    end = actual + half;
                }
            }

            for (let i = start; i <= end && i <= total; i++) {
                paginas.push(i);
            }

            return paginas;
        },

        horarios_filtrados() {
            if (this.horario_tipo === 'Personalizado') return [];
            return this.horarios_por_tipo || [];
        },

        paddingCursos() {
            return (this.courses.length > 0)
                ? 'pb-[34rem] md:pb-[38rem] lg:pb-[42rem]'
                : 'pb-20';
        },

        mesesDisponiblesFiltrados() {
            if (!this.anioSeleccionado) {
                return []; // Si no hay año seleccionado, no mostrar meses
            }

            const mesesDelAnio = this.mesesDisponiblesPorAnio[this.anioSeleccionado];
            if (!mesesDelAnio) {
                return [];
            }

            const mesesOrdenados = Array.from(mesesDelAnio).sort((a, b) => a - b);

            // Mapear números de mes a nombres
            return mesesOrdenados.map(mesNum => {
                const nombresMeses = {
                    1: 'Enero', 2: 'Febrero', 3: 'Marzo', 4: 'Abril',
                    5: 'Mayo', 6: 'Junio', 7: 'Julio', 8: 'Agosto',
                    9: 'Septiembre', 10: 'Octubre', 11: 'Noviembre', 12: 'Diciembre'
                };
                return {
                    valor: mesNum,
                    nombre: nombresMeses[mesNum]
                };
            });
        },
        
        cursosPaginados() {
            const inicio = (this.pagina_actual - 1) * this.cantidad_registros_elegida;
            const fin = inicio + this.cantidad_registros_elegida;
            return this.courses.slice(inicio, fin);
        },

        paginasTotalesFiltradas() {
            return Math.ceil(this.courses.length / this.cantidad_registros_elegida) || 1;
        },

    },

    methods: {
        toggleMobileMenu() {

            this.mobileMenuOpen = !this.mobileMenuOpen;

        },

        setupScrollAnimations() {

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const sectionIndex = Array.from(document.querySelectorAll('section')).indexOf(entry.target);
                        switch (sectionIndex) {
                            case 1:
                                this.coursesVisible = true;
                                break;
                            case 2:
                                this.personalizadoVisible = true;
                                break;
                            case 3:
                                this.ctaVisible = true;
                                break;
                        }
                    }
                });
            }, { threshold: 0.3 });

            document.querySelectorAll('section').forEach(section => {
                observer.observe(section);
            });

        },

        buscar_cursos: function () {

            this.pagina_actual = 1;
            this.get_cursos();

        },

        ir_inicio: async function () {

            this.pagina_actual = 1;
        },

        get_cursos: async function () {
            this.cargando = true;
            try {
                const params = {
                    busqueda: this.busqueda || "",
                };

                if (this.mesSeleccionado) params.mes = this.mesSeleccionado;
                if (this.anioSeleccionado) params.anio = this.anioSeleccionado;

                const response = await axios.get(global_apiserver + `/public/caler/cursos-search/`, { params });

                if (response.data.response === 'success') {
                    const rawCursos = response.data.data.cursos || [];
                    const cursosUnicos = Object.values(
                        rawCursos.reduce((acc, curso) => {
                            acc[curso.ID] = curso;
                            return acc;
                        }, {})
                    );

                    this.courses = cursosUnicos;
                    this.total_de_registros = cursosUnicos.length;
                    this.total_de_paginas = Math.ceil(
                        this.total_de_registros / this.cantidad_registros_elegida
                    );
                } else {
                    this.courses = [];
                    this.total_de_paginas = 1;
                }
            } catch (error) {
                console.error("Error en la solicitud:", error);
                this.courses = [];
                this.total_de_paginas = 1;
            } finally {
                this.cargando = false;
            }
        },

        extraerAniosDisponibles: async function () {
            try {
                const hoy = new Date().toISOString().split('T')[0]; // Fecha actual en formato YYYY-MM-DD

                // Obtener todos los cursos con sus fechas futuras
                const response = await axios.get(global_apiserver + `/public/caler/cursos-search/`, {
                    params: {
                        busqueda: "",
                        pagina: 1,
                        registros_pagina: 1000, // Número alto para obtener todos
                    }
                });

                if (response.data.response === 'success') {
                    const todosLosCursos = response.data.data.cursos;
                    const years = new Set();
                    const mesesPorAnio = {};

                    todosLosCursos.forEach(curso => {
                        if (curso.FECHA_INICIO) {
                            try {
                                const fecha = new Date(curso.FECHA_INICIO);
                                const fechaHoy = new Date();

                                // Solo considerar fechas futuras o del mismo día
                                if (fecha >= fechaHoy && !isNaN(fecha.getTime())) {
                                    const year = fecha.getFullYear();
                                    const month = fecha.getMonth() + 1; // Mes 1-12

                                    years.add(year);

                                    // Agrupar meses por año
                                    if (!mesesPorAnio[year]) {
                                        mesesPorAnio[year] = new Set();
                                    }
                                    mesesPorAnio[year].add(month);
                                }
                            } catch (e) {
                                console.warn("Fecha inválida:", curso.FECHA_INICIO);
                            }
                        }
                    });

                    this.aniosDisponibles = Array.from(years).sort((a, b) => a - b); // Orden ascendente
                    this.mesesDisponiblesPorAnio = mesesPorAnio;
                }
            } catch (error) {
                console.error("Error al extraer años disponibles:", error);
            }
        },

        limpiarFiltrosFechas() {
            this.mesSeleccionado = "";
            this.anioSeleccionado = "";
            this.busqueda = "";
            this.buscar_cursos_delay();
        },

        onAnioChange() {
            this.mesSeleccionado = "";
            this.buscar_cursos_delay();
        },

        /*mover_pagina(pagina) {
            this.pagina_actual = pagina;
            this.get_cursos();
        },*/

        mover_pagina(n) {
            if (n >= 1 && n <= this.paginasTotalesFiltradas) {
                this.pagina_actual = n;
                //window.scrollTo({ top: 0, behavior: "smooth" });
            }
        },

        anterior_pagina() {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                window.scrollTo({ top: 0, behavior: "smooth" });
            }
        },

        siguiente_pagina() {
            if (this.pagina_actual < this.paginasTotalesFiltradas) {
                this.pagina_actual++;
                window.scrollTo({ top: 0, behavior: "smooth" });
            }
        },

        buscar_cursos() {
            this.pagina_actual = 1;
            this.get_cursos();
            this.keyCursosCard++;
        },

        buscar_cursos_delay: function () {
            clearTimeout(this.delayTimer);
            this.delayTimer = setTimeout(() => {
                this.pagina_actual = 1;
                this.get_cursos();
            }, 400);
        },

        ir_a_cursos() {
            const cursos = document.getElementById("cursosCard");
            if (cursos) {
                cursos.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        },

        cerrar_modal() {
            this.modal_visible = false;
            this.curso_detalles = null;
            document.body.classList.remove("modal-open");
            document.documentElement.classList.remove("modal-open");
            document.body.style.removeProperty("overflow");
            document.body.style.removeProperty("position");
            document.body.style.removeProperty("top");
            document.body.style.removeProperty("width");
            setTimeout(() => {
                window.scrollTo(0, this.scroll_modal || 0);
            }, 1);
        },

        async mostrar_modal(id) {
            try {
                const res = await axios.get(global_apiserver + `/public/caler/cursos-by-id/`, {
                    params: { id }
                });
                if (res.data.response === "success") {
                    this.curso_detalles = res.data.data.CURSO[0];
                    const equivalencias = {
                        Regular: 'Regular',
                        Sabatino: 'Sabatino',
                        Corto: 'Corto'
                    };
                    this.tipos_disponibles = {
                        Regular: false,
                        Sabatino: false,
                        Corto: false
                    };
                    let primer_tipo_disponible = null;
                    for (let tipo of Object.keys(equivalencias)) {
                        const respuesta = await axios.get(global_apiserver + `/public/caler/horarios-tipo/`, {
                            params: { id: this.curso_detalles.ID, tipo: equivalencias[tipo] }
                        });

                        if (respuesta.data.response === "success" && respuesta.data.data.CURSO.length > 0) {
                            this.tipos_disponibles[tipo] = true;

                            if (!primer_tipo_disponible) {
                                primer_tipo_disponible = tipo;
                            }
                        }
                    }
                    if (primer_tipo_disponible) {
                        this.horario_tipo = primer_tipo_disponible;
                        await this.cargarHorariosPorTipo(this.curso_detalles.ID, equivalencias[primer_tipo_disponible]);
                    }
                    this.scroll_modal = window.scrollY;
                    this.modal_visible = true;
                    this.form.id_curso = id;
                    this.$nextTick(() => {
                        document.body.classList.add('modal-open');
                        document.documentElement.classList.add('modal-open');
                        document.body.style.overflow = 'hidden';
                        document.body.style.position = 'fixed';
                        document.body.style.top = `-${this.scroll_modal}px`;
                        document.body.style.width = '100%';
                        const botonWhatsapp = document.querySelector('.whatsapp-float');
                        if (botonWhatsapp) botonWhatsapp.style.display = 'none';
                    });
                } else {
                    console.error("API error:", res.data);
                    alert("Hubo un error en la respuesta.");
                }
            } catch (e) {
                console.error("Error al obtener detalles del curso:", e);
                alert("Error al obtener detalles del curso.");
            }
        },

        async cargarHorariosPorTipo(id_curso, tipo) {
            this.horarios_filtrados_fecha = [];
            try {
                const res = await axios.get(global_apiserver + `/public/caler/horarios-tipo/`, {
                    params: { id: id_curso, tipo }
                });

                if (res.data.response === "success") {
                    // Guardar todo el arreglo completo (para tarjetas, etc.)
                    this.horarios_por_tipo = res.data.data.CURSO;

                    // Mantener compatibilidad con tipos_disponibles
                    const tipoClave = Object.keys(this.tipos_disponibles).find(k => tipo.includes(k));
                    if (tipoClave) {
                        this.tipos_disponibles[tipoClave] = this.horarios_por_tipo.length > 0;
                    }

                    // 🔹 Filtrar solo las fechas vigentes (sin alterar this.horarios_por_tipo)
                    const hoy = new Date();
                    hoy.setHours(0, 0, 0, 0);

                    this.fechas_disponibles = this.horarios_por_tipo
                        .map(f => ({
                            id: f.ID,
                            inicio: f.FECHA_INICIO,
                            fin: f.FECHA_FIN
                        }))
                        .filter(f => {
                            const [anio, mes, dia] = f.inicio.split("-");
                            const fechaInicio = new Date(anio, mes - 1, dia);
                            return fechaInicio >= hoy;
                        });

                    this.horarios_filtrados_fecha = [...this.horarios_por_tipo];

                    this.form.fecha = "";
                    this.form.id_fecha = "";
                } else {
                    console.warn("Sin horarios en respuesta");
                    this.fechas_disponibles = [];
                }
            } catch (e) {
                console.error("Error al obtener horarios por tipo:", e);
            }
        },

        formatFechaRango(inicio, fin) {
            if (!inicio) return "Sin fecha";

            const parseLocal = (str) => {
                const [anio, mes, dia] = str.split("-");
                return new Date(anio, mes - 1, dia);
            };

            const i = parseLocal(inicio);
            const f = fin ? parseLocal(fin) : null;

            const formato = (d) =>
                d.toLocaleDateString("es-MX", {
                    day: "2-digit",
                    month: "2-digit",
                    year: "numeric",
                });

            return f ? `${formato(i)} — ${formato(f)}` : formato(i);
        },

        async seleccionarTipoHorario(tipo) {
            this.horario_tipo = tipo;

            const equivalencias = {
                Regular: 'Regular',
                Sabatino: 'Sabatino',
                Corto: 'Corto'
            };

            await this.cargarHorariosPorTipo(
                this.curso_detalles.ID,
                equivalencias[tipo]
            );
        },

        obtenerDescripcionTipo(tipo, inicio, fin) {

            const normalizar = (v) => (v || '').toLowerCase();

            const parseYMD = (str) => {
                if (!str) return null;
                const clean = str.split(' ')[0];
                const [y, m, d] = clean.split('-').map(Number);
                return new Date(y, m - 1, d);
            };

            const fechaInicio = parseYMD(inicio);
            const fechaFin = parseYMD(fin);

            if (!fechaInicio) return '';

            const meses = [
                'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
            ];

            const d1 = fechaInicio.getDate();
            const m1 = meses[fechaInicio.getMonth()];
            const y1 = fechaInicio.getFullYear();

            const d2 = fechaFin?.getDate();
            const m2 = fechaFin ? meses[fechaFin.getMonth()] : null;
            const y2 = fechaFin?.getFullYear();

            const tipoNorm = normalizar(tipo);

            /* ======================
            SABATINO
            ====================== */
            if (tipoNorm.includes('sabat')) {
                return 'Modalidad sabatina';
            }

            /* ======================
            CORTO
            ====================== */
            if (tipoNorm.includes('corto')) {
                if (!fechaFin || (d1 === d2 && m1 === m2 && y1 === y2)) {
                    return `Curso corto (${d1} de ${m1} del ${y1})`;
                }
                return `Curso corto del ${d1} de ${m1} al ${d2} de ${m2} del ${y2}`;
            }

            /* ======================
            REGULAR (DEFAULT)
            ====================== */
            if (!fechaFin || (d1 === d2 && m1 === m2 && y1 === y2)) {
                return `Curso regular (${d1} de ${m1} del ${y1})`;
            }

            if (y1 === y2 && m1 === m2) {
                return `Curso regular del ${d1} al ${d2} de ${m1} del ${y1}`;
            }

            if (y1 === y2) {
                return `Curso regular del ${d1} de ${m1} al ${d2} de ${m2} del ${y1}`;
            }

            return `Curso regular del ${d1} de ${m1} del ${y1} al ${d2} de ${m2} del ${y2}`;
        },

        calcularDistribucion(totalHoras, inicio, fin, tipo) {
            let dias = tipo === "Sabatino" ? this.contarSabados(inicio, fin) : this.contarDias(inicio, fin);
            if (dias === 0) dias = 1;
            const porDia = (totalHoras / dias).toFixed(1);
            return `${porDia} horas por ${tipo.toLowerCase()} x ${dias} = ${totalHoras} horas`;

        },

        contarDias(inicio, fin) {
            const [iy, im, id] = inicio.split('-').map(Number);
            const [fy, fm, fd] = fin.split('-').map(Number);
            const start = new Date(iy, im - 1, id);
            const end = new Date(fy, fm - 1, fd);

            const diff = Math.floor((end - start) / (1000 * 60 * 60 * 24));
            return diff + 1;
        },

        contarSabados(inicio, fin) {
            const [iy, im, id] = inicio.split('-').map(Number);
            const [fy, fm, fd] = fin.split('-').map(Number);
            const start = new Date(iy, im - 1, id);
            const end = new Date(fy, fm - 1, fd);
            let count = 0;
            for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
                if (d.getDay() === 6) count++;
            }
            return count;
        },

        generarFechasEtiqueta(inicio, fin, tipo) {
            const meses = [
                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
            ];
            const fechasAgrupadas = {};
            const [iy, im, id] = inicio.split('-').map(Number);
            const [fy, fm, fd] = fin.split('-').map(Number);
            const start = new Date(iy, im - 1, id);
            const end = new Date(fy, fm - 1, fd);
            let actual = new Date(start);

            while (actual <= end) {
                const dia = actual.getDate();
                const mes = meses[actual.getMonth()];
                if (tipo !== "Sabatino" || actual.getDay() === 6) {
                    if (!fechasAgrupadas[mes]) {
                        fechasAgrupadas[mes] = [];
                    }
                    fechasAgrupadas[mes].push(dia);
                }
                actual.setDate(actual.getDate() + 1);
            }

            const etiquetas = [];
            for (const mes in fechasAgrupadas) {
                const dias = fechasAgrupadas[mes].join(", ");
                etiquetas.push(`${mes}: ${dias}`);
            }
            return etiquetas;
        },

        formatearFechaCurso: function (fecha_inicio, fecha_fin, modalidad_nombre) {

            function parseYMD(ymd) {
                if (!ymd) return null;
                const clean = ymd.split(' ')[0];
                const [y, m, d] = clean.split('-').map(Number);
                return new Date(y, m - 1, d);
            }

            const inicio = parseYMD(fecha_inicio);
            const fin = parseYMD(fecha_fin);
            if (!inicio || !fin) return '';

            const meses = [
                'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
            ];

            const modalidad = (modalidad_nombre || '').toLowerCase();

            /* ======================================================
            🔹 SABATINO → FECHAS EXACTAS AGRUPADAS
            ====================================================== */
            if (modalidad.includes('sabat')) {

                const sabadosPorGrupo = {};
                const actual = new Date(inicio);

                while (actual <= fin) {
                    if (actual.getDay() === 6) { // sábado
                        const key = `${actual.getFullYear()}-${actual.getMonth()}`;
                        if (!sabadosPorGrupo[key]) {
                            sabadosPorGrupo[key] = {
                                año: actual.getFullYear(),
                                mes: meses[actual.getMonth()],
                                dias: []
                            };
                        }
                        sabadosPorGrupo[key].dias.push(actual.getDate());
                    }
                    actual.setDate(actual.getDate() + 1);
                }

                const partes = Object.values(sabadosPorGrupo).map(g => {
                    let diasStr = '';

                    if (g.dias.length === 1) {
                        diasStr = `${g.dias[0]}`;
                    }
                    else if (g.dias.length === 2) {
                        diasStr = `${g.dias[0]} y ${g.dias[1]}`;
                    }
                    else {
                        diasStr =
                            g.dias.slice(0, -1).join(', ') +
                            ' y ' +
                            g.dias[g.dias.length - 1];
                    }

                    return `${diasStr} de ${g.mes} del ${g.año}`;
                });

                return partes.join(' y ');
            }

            /* ======================================================
            🔹 REGULAR / CORTA
            ====================================================== */
            const d1 = inicio.getDate();
            const d2 = fin.getDate();
            const m1 = meses[inicio.getMonth()];
            const m2 = meses[fin.getMonth()];
            const y1 = inicio.getFullYear();
            const y2 = fin.getFullYear();

            // Un solo día
            if (d1 === d2 && m1 === m2 && y1 === y2) {
                return `${d1} de ${m1} del ${y1}`;
            }

            // Mismo mes y año
            if (y1 === y2 && m1 === m2) {
                return `del ${d1} al ${d2} de ${m1} del ${y1}`;
            }

            // Mismo año, distinto mes
            if (y1 === y2) {
                return `del ${d1} de ${m1} al ${d2} de ${m2} del ${y1}`;
            }

            // Distinto año
            return `del ${d1} de ${m1} del ${y1} al ${d2} de ${m2} del ${y2}`;
        },

        formatearFechaEtiqueta(fechaObj) {
            if (!(fechaObj instanceof Date)) return '';
            const dia = fechaObj.getDate().toString().padStart(2, '0');
            const mes = fechaObj.toLocaleDateString('es-MX', { month: 'long' });
            return `${this.capitalizar(mes)}: ${dia}`;
        },

        capitalizar(texto) {
            if (!texto || typeof texto !== 'string') return '';
            return texto.charAt(0).toUpperCase() + texto.slice(1);
        },

        //===== Creacion de fomrulario para registrar lead, curso, seguimiento y cotizacion =====
        async abrir_formulario(nombreCurso) {
            this.form.nombre_curso = nombreCurso;
            this.modal_visible = false;
            this.modal_formulario = true;

            try {
                const response = await axios.post(
                    `${global_apiserver}/public/caler/editar-perfil/`,
                    {
                        nombre: `${this.perfil.NOMBRE.trim()} ${this.perfil.APELLIDOS.trim()}`,
                        apellidos: this.perfil.APELLIDOS.trim(),
                        usuario: this.perfil.USUARIO.trim(),
                        telefono: this.perfil.TELEFONO || "",
                        empresa: this.perfil.EMPRESA.trim() || ""
                    },
                    {
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        withCredentials: true
                    }
                );

                if (response.data.response === "success") {
                    const user = response.data.data;
                    // rellenar los campos del form
                    this.form.nombre = user.nombre || "";
                    this.form.apellidos = user.apellidos || "";
                    this.form.email = user.email || "";
                    this.form.telefono = user.telefono || "";
                    this.form.empresa = user.empresa || "";
                } else {
                    console.warn("No se pudo cargar perfil:", response.data.message);
                }
            } catch (err) {
                console.error("Error cargando perfil:", err);
            }
        },

        cerrar_modal_formulario() {
            this.modal_formulario = false;
            this.modal_visible = true;
            this.limpiar_formulario();
        },

        enviar_formulario() {
            //console.log("Datos enviados:", this.form);
            this.solicitar_curso();
            this.cerrar_modal_formulario();
            this.limpiar_formulario();
        },

        limpiar_formulario() {
            this.form = {
                nombre: "",
                email: "",
                telefono: "",
                empresa: "",
                modalidad: "",
                participantes: 1,
                pago_anticipado: "",
                tipo_cliente: "Persona Física",
                nombre_curso: "",
                id_curso: ""
            };
        },
        validarTelefono() {
            this.errores.telefono = this.form.telefono.length === 10
                ? ''
                : 'Teléfono inválido. Usa 10 dígitos.';
        },
        soloNumeros() {
            this.form.telefono = this.form.telefono.replace(/\D/g, '').slice(0, 10);
        },
        // solicitar_curso: async function () {
        //     try {
        //         const payload = {
        //             nombre: this.form.nombre,
        //             email: this.form.email,
        //             telefono: this.form.telefono,
        //             empresa: this.form.empresa,
        //             modalidad: this.form.modalidad,
        //             participantes: this.form.participantes,
        //             id_curso: this.form.id_curso,
        //             pago_anticipado: this.form.pago_anticipado,
        //             id_fecha: this.form.id_fecha,
        //             tipo_cliente: this.form.tipo_cliente
        //         };
        //         //console.log("Enviando payload:", payload);
        //         const response = await axios.post(
        //             global_apiserver + `/public/caler/solicitar_curso/`,
        //             new URLSearchParams(payload), // form-urlencoded
        //             { headers: { 'Content-Type': 'application/x-www-form-urlencoded' } }
        //         );
        //         /*if (!this.form.id_fecha) {
        //             Swal.fire({
        //                 icon: 'warning',
        //                 title: 'Selecciona una fecha',
        //                 text: 'Por favor selecciona una fecha del curso antes de enviar.',
        //             });
        //             return;
        //         }*/

        //         if (response.data.response === "success") {
        //             //console.log("Solicitud enviada:", response.data);
        //             //alert("Solicitud registrada correctamente.");
        //             Swal.fire({
        //                 icon: 'success',
        //                 title: '¡Gracias por contactarnos!',
        //                 text: 'Nos comunicaremos contigo muy pronto.',
        //                 showConfirmButton: true,
        //             });
        //             this.modal_formulario = false;
        //             this.cerrar_modal();
        //         } else {
        //             //console.error("Error en la solicitud:", response.data.data);
        //             //alert("Error: " + response.data.data);
        //         }
        //     } catch (error) {
        //         console.error("Error en la comunicación:", error);
        //         alert("Error al enviar la solicitud.");
        //     }
        // },

        solicitar_curso() {
            if (this.curso_detalles && this.curso_detalles.ID) {
                // Redirigir a la página de detalles del curso
                window.location.href = `./curso-detalles?id=${this.curso_detalles.ID}`;
            }
        },

        ver_detalles_curso(id) {
            // Redirigir a la página de detalles del curso con el ID
            window.location.href = `./curso-detalles?id=${id}`;
        },

    },

    watch: {

        horario_tipo(nuevo_valor) {
            if (this.curso_detalles?.ID) {
                this.cargarHorariosPorTipo(this.curso_detalles.ID, nuevo_valor);
            }
        },
    },

});
