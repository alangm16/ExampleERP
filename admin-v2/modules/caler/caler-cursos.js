// Asegúrate de tener axios y que los headers globales estén configurados
axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Subheader Vue
const appCalerCursosSubheader = new Vue({
    el: '#caler-cursos-subheader',
    data: {
        filtroBusqueda: '',
        filtroModalidad: '',
        filtroMes: '',
        modalidades: ['Regular', 'Sabatino', 'Corto'],
        meses: [
            { value: '', label: 'Todos los meses' },
            { value: '01', label: 'Enero' },
            { value: '02', label: 'Febrero' },
            { value: '03', label: 'Marzo' },
            { value: '04', label: 'Abril' },
            { value: '05', label: 'Mayo' },
            { value: '06', label: 'Junio' },
            { value: '07', label: 'Julio' },
            { value: '08', label: 'Agosto' },
            { value: '09', label: 'Septiembre' },
            { value: '10', label: 'Octubre' },
            { value: '11', label: 'Noviembre' },
            { value: '12', label: 'Diciembre' }
        ],
        totalResultados: 0
    },
    watch: {
        filtroBusqueda() {
            appCalerCursos.pagina_actual = 1;
            appCalerCursos.getCursos();
        },
        filtroModalidad() {
            appCalerCursos.pagina_actual = 1;
            appCalerCursos.getCursos();
        },
        filtroMes() {
            appCalerCursos.pagina_actual = 1;
            appCalerCursos.getCursos();
        }
    },
    methods: {
        irACalendario() {
            const url = `./?view=caler-calendario&menu=caler-calendario`;
            window.open(url, '_self');
        },
        eliminarFecha: async function (id_fecha) {
            Swal.fire({
                title: "¿Eliminar periodo?",
                text: "Esta acción eliminará la fecha y todo lo relacionado.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async function (result) {
                if (result.value) {
                    try {
                        await axios.delete(GLOBAL_APISERVER + `/private/caler/fechas/${id_fecha}`);
                        Swal.fire("¡Eliminado!", "El periodo fue eliminado.", "success");
                        // Refrescar fechas del modal y cursos
                        let res = await axios.get(GLOBAL_APISERVER + `/private/caler/cursos/${appCalerCursosModal.cursoSeleccionado.ID}/detalle`);
                        appCalerCursosModal.fechas = res.data.data.fechas || [];
                        await appCalerCursos.getCursos();
                        // NO cerrar el modal - dejar que el usuario continúe editando
                    } catch (e) {
                        Swal.fire("Error", "No se pudo eliminar la fecha", "error");
                    }
                }
            });
        },
        agregarCurso() {
            appCalerCursosModal.abrirModal('nuevo');
        }
    }
});


const appCalerCursos = new Vue({
    el: '#caler-cursos-app',
    data: {
        cursos: [],
        filtroModalidad: '',
        modalidades: ['Regular', 'Sabatino', 'Corto'],
        periodosExpandido: {},
        pagina_actual: 1,
        total_paginas: 0,
        total_registros: 0,
        limite: 10,
        cursoParaDropdown: null,
        _menuOpcionesEl: null,
        _triggerOpciones: null,
        _clickOutsideOpciones: null
    },
    computed: {
         mostrandoTexto() {
            if (this.total_registros === 0) {
                return 'Mostrando 0 registros';
            }

            const desde = (this.pagina_actual - 1) * this.limite + 1;
            const hasta = Math.min(
                this.pagina_actual * this.limite,
                this.total_registros
            );

            return `Mostrando ${desde} a ${hasta} de ${this.total_registros} registros`;
        },
        rangoMostrado() {
            if (this.total_registros === 0) {
                return { inicio: 0, fin: 0 };
            }

            const inicio = (this.pagina_actual - 1) * this.limite + 1;
            const fin = Math.min(
                this.pagina_actual * this.limite,
                this.total_registros
            );

            return { inicio, fin };
        },
        periodosProcesados() {
            let map = {};
            this.cursos.forEach(curso => {
                let arr = (curso.PERIODO || '')
                    .split(/,|\n|<br\s*\/?\s*>/)
                    .map(p => p.trim())
                    .filter(p => p);
                map[curso.ID] = {
                    primero: arr.length > 0 ? arr[0] : '',
                    total: arr.length,
                    restantes: arr.slice(1).join('\n'),
                    restantesArr: arr.slice(1)
                };
            });
            return map;
        },
    },
    methods: {
        getCursos: async function () {
            try {
                let params = {
                    pagina: this.pagina_actual,
                    limite: this.limite,
                    busqueda: appCalerCursosSubheader.filtroBusqueda,
                    modalidad: appCalerCursosSubheader.filtroModalidad,
                    mes: appCalerCursosSubheader.filtroMes
                };

                let response = await axios.get(GLOBAL_APISERVER + '/private/caler/cursos', { params }).then(resp => {
                    this.cursos = resp.data.data;
                    this.total_registros = resp.data.total_registros;
                    this.total_paginas = resp.data.total_paginas;
                });           

                this.cursos.forEach(curso => {
                    if (curso.FECHAS_DISPONIBLES && curso.FECHAS_DISPONIBLES.length > 0) {
                        curso.PERIODO = curso.FECHAS_DISPONIBLES.map(f => {
                            function parseYMD(ymd) {
                                if (!ymd) return null;
                                const clean = ymd.split(' ')[0];
                                const [y, m, d] = clean.split('-').map(Number);
                                return new Date(y, m - 1, d);
                            }
                            const inicio = parseYMD(f.FECHA_INICIO);
                            const fin = parseYMD(f.FECHA_FIN);
                            if (!inicio || !fin) return '';
                            const meses = [
                                "enero","febrero","marzo","abril","mayo","junio",
                                "julio","agosto","septiembre","octubre","noviembre","diciembre"
                            ];
                            const modalidad = (f.MODALIDAD || '').toLowerCase();
                            /* ======================================================
                            :diamante_azul_pequeño: SABATINO → FECHAS EXACTAS AGRUPADAS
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
                                    } else if (g.dias.length === 2) {
                                        diasStr = `${g.dias[0]} y ${g.dias[1]}`;
                                    } else {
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
                            :diamante_azul_pequeño: REGULAR / CORTA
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
                                return `Del ${d1} al ${d2} de ${m1} del ${y1}`;
                            }
                            // Mismo año, distinto mes
                            if (y1 === y2) {
                                return `Del ${d1} de ${m1} al ${d2} de ${m2} del ${y1}`;
                            }
                            // Distinto año
                            return `Del ${d1} de ${m1} del ${y1} al ${d2} de ${m2} del ${y2}`;
                        }).join('\n');
                    } else {
                        curso.PERIODO = '';
                    }
                });
                // Construir opciones de modalidad únicas correctamente
                this.modalidades = [...new Set(
                    this.cursos
                        .flatMap(c => (c.MODALIDADES ? c.MODALIDADES.split(',') : []))
                        .map(m => m.trim())
                        .filter(m => m !== '')
                )];
                appCalerCursosSubheader.totalResultados = this.total_registros;
            } catch (error) {
                Swal.fire('Error', 'No se pudieron cargar los cursos', 'error');
            }
        },

        cambiarPagina: async function (pagina) {
            if (pagina < 1 || pagina > this.total_paginas) {
                return;
            }
            this.pagina_actual = pagina;
            await this.getCursos();
        },

        paginaAnterior() {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.getCursos();
            }
        },

        paginaSiguiente() {
            if (this.pagina_actual < this.total_paginas) {
                this.pagina_actual++;
                this.getCursos();
            }
        },

        irAPagina(pagina) {
            if (pagina !== this.pagina_actual) {
                this.pagina_actual = pagina;
                this.getCursos();
            }
        },

        borrarCurso: function (id_curso) {
            let self = this;
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async function (result) {
                if (result.value) {
                    try {
                        await axios.patch(GLOBAL_APISERVER + '/private/caler/cursos/' + id_curso);
                        Swal.fire({
                            title: "¡Curso eliminado!",
                            text: "El curso ha sido eliminado exitosamente",
                            icon: "success",
                            timer: 2000
                        });
                        await self.getCursos();
                    } catch (error) {
                        console.error('Error al eliminar curso:', error);
                        Swal.fire({
                            title: "Error al eliminar",
                            text: error.response?.data?.message || "Ocurrió un error al eliminar el curso",
                            icon: "error"
                        });
                    }
                }
            });
        },
        editarCurso: function (curso) {
            appCalerCursosModal.abrirModal('editar', curso);
        },
        toggleDropdownOpciones: function (ev, curso) {
            let trigger = ev.currentTarget;
            ev.stopPropagation();
            if (this._menuOpcionesEl && this.cursoParaDropdown && this.cursoParaDropdown.ID === curso.ID) {
                this.cerrarDropdownOpciones();
                return;
            }
            if (this._clickOutsideOpciones) {
                document.removeEventListener('click', this._clickOutsideOpciones);
                this._clickOutsideOpciones = null;
            }
            this.cerrarDropdownOpciones();
            let rect = trigger.getBoundingClientRect();
            let menu = document.createElement('div');
            menu.className = 'dropdown-menu dropdown-menu-right show caler-cursos-menu-opciones';
            menu.setAttribute('style', 'top:' + (rect.bottom + 4) + 'px;left:' + rect.left + 'px;width:' + rect.width + 'px;');
            let link = document.createElement('a');
            link.className = 'dropdown-item';
            link.href = 'javascript:void(0);';
            link.textContent = 'Editar';
            let self = this;
            link.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (self.cursoParaDropdown) self.editarCurso(self.cursoParaDropdown);
                self.cerrarDropdownOpciones();
            });
            menu.appendChild(link);
            document.body.appendChild(menu);
            this._menuOpcionesEl = menu;
            this._triggerOpciones = trigger;
            this.cursoParaDropdown = curso;
            this._clickOutsideOpciones = function (e) {
                if (!self._menuOpcionesEl || !self._triggerOpciones) return;
                if (self._menuOpcionesEl.contains(e.target) || self._triggerOpciones.contains(e.target)) return;
                self.cerrarDropdownOpciones();
            };
            setTimeout(function () {
                document.addEventListener('click', self._clickOutsideOpciones);
            }, 0);
        },
        cerrarDropdownOpciones: function () {
            if (this._menuOpcionesEl && this._menuOpcionesEl.parentNode) {
                this._menuOpcionesEl.parentNode.removeChild(this._menuOpcionesEl);
            }
            this._menuOpcionesEl = null;
            this.cursoParaDropdown = null;
            this._triggerOpciones = null;
            if (this._clickOutsideOpciones) {
                document.removeEventListener('click', this._clickOutsideOpciones);
                this._clickOutsideOpciones = null;
            }
        },
        alternarPeriodos: function (cursoId) {
            this.$set(this.periodosExpandido, cursoId, !this.periodosExpandido[cursoId]);
        },
        verDetallesCurso: function (id_curso) {
            const url = `./?view=caler-cursos-detalle&menu=caler-cursos-detalle&id=${id_curso}`;
            window.location.href = url;
        }
    },  
    mounted: function () {
        this.getCursos();
    },
});

const appCalerCursosModal = new Vue({
    el: '#caler-cursos-modal',
    data: {
        modalModo: '', // 'nuevo', 'editar'
        cursoSeleccionado: {
            NOMBRE: '',
            DESCRIPCION: '',
            DURACION_HORAS: '',
            COSTO: ''
        },
        modalidades: [],
        horarios: [],
        fechas: [],
        nuevaFecha: {
            ID_MODALIDAD: '',
            ID_HORARIOS: '',
            FECHA_INICIO: '',
            FECHA_FIN: ''
        },
        horariosFiltrados: []
    },
    methods: {
        validarNumeroEntero: function(campo) {
            // Solo permite dígitos enteros positivos
            const valor = this.cursoSeleccionado[campo];
            const valorLimpio = valor.replace(/[^0-9]/g, '');
            this.cursoSeleccionado[campo] = valorLimpio;
        },
        validarNumeroDecimal: function(campo) {
            // Solo permite números enteros y decimales (máximo 2 decimales)
            const valor = this.cursoSeleccionado[campo];
            // Permitir solo dígitos y un punto decimal
            let valorLimpio = valor.replace(/[^0-9.]/g, '');
            // Asegurar que solo haya un punto decimal
            const partes = valorLimpio.split('.');
            if (partes.length > 2) {
                valorLimpio = partes[0] + '.' + partes[1];
            }
            // Limitar a 2 decimales
            if (partes[1] && partes[1].length > 2) {
                valorLimpio = partes[0] + '.' + partes[1].slice(0, 2);
            }
            this.cursoSeleccionado[campo] = valorLimpio;
        },
        abrirModal: async function (modo, curso) {
            this.modalModo = modo;
            await this.obtenerModalidadesHorarios();
            // Si no llega curso, inicializa un objeto vacío con ID null
            this.cursoSeleccionado = Object.assign({ ID: null }, curso || {});

            // Obtener fechas desde la API
            if (this.cursoSeleccionado.ID) {
                try {
                    let res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${this.cursoSeleccionado.ID}/detalle`);
                    this.fechas = res.data.data.fechas || [];
                } catch (e) {
                    this.fechas = [];
                    console.error("No se pudo cargar las fechas del curso:", e);
                }
            }

            this.filtrarHorarios();
            $('#caler-cursos-modal').modal('show');
        },
        obtenerModalidadesHorarios: async function () {
            try {
                let res = await axios.get(`${GLOBAL_APISERVER}/private/caler/modalidades-horarios`);
                this.modalidades = res.data.data.modalidades || [];
                this.horarios = res.data.data.horarios || [];
            } catch (e) {
                this.modalidades = [];
                this.horarios = [];
                console.error("No se pudo cargar modalidades y horarios:", e);
            }
        },
        filtrarHorarios: function () {
            if (!this.nuevaFecha.ID_MODALIDAD) {
                this.horariosFiltrados = [];
                return;
            }
            this.horariosFiltrados = this.horarios.filter(h => h.ID_MODALIDAD == this.nuevaFecha.ID_MODALIDAD);
        },
        agregarFecha: async function () {
            if (!this.cursoSeleccionado.ID) {
                Swal.fire('Error', 'Guarda primero el curso antes de agregar fechas', 'error');
                return;
            }

            let modalidadObj = this.modalidades.find(m => m.ID == this.nuevaFecha.ID_MODALIDAD);
            let esCorto = modalidadObj && modalidadObj.NOMBRE.toLowerCase().includes('corto');

            if (!this.nuevaFecha.FECHA_INICIO || (!esCorto && (!this.nuevaFecha.ID_MODALIDAD || !this.nuevaFecha.ID_HORARIOS || !this.nuevaFecha.FECHA_FIN))) {
                Swal.fire('Error', esCorto ? 'Completa la fecha de inicio' : 'Completa todos los campos de la fecha', 'error');
                return;
            }

            try {
                let payload = {
                    ID_CURSO: this.cursoSeleccionado.ID,
                    FECHA_INICIO: this.nuevaFecha.FECHA_INICIO,
                    FECHA_FIN: esCorto ? this.nuevaFecha.FECHA_INICIO : this.nuevaFecha.FECHA_FIN,
                    ID_HORARIOS: this.nuevaFecha.ID_HORARIOS
                };
                if (this.nuevaFecha.ID_HORARIOS) payload.ID_HORARIOS = this.nuevaFecha.ID_HORARIOS;

                await axios.post(`${GLOBAL_APISERVER}/private/caler/fechas`, payload);
                Swal.fire('¡Fecha agregada!', 'La fecha se registró correctamente', 'success');

                // Refrescar fechas locales
                let res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${this.cursoSeleccionado.ID}/detalle`);
                this.fechas = res.data.data.fechas || [];

                // Refrescar lista principal de cursos
                if (typeof appCalerCursos !== 'undefined' && appCalerCursos.getCursos) {
                    appCalerCursos.getCursos();
                }

                // Reiniciar formulario
                this.nuevaFecha = {
                    ID_MODALIDAD: this.modalidades.length > 0 ? this.modalidades[0].ID : '',
                    ID_HORARIOS: '',
                    FECHA_INICIO: '',
                    FECHA_FIN: ''
                };
                this.filtrarHorarios();

            } catch (e) {
                console.error("Error al agregar fecha:", e);
                Swal.fire('Error', 'No se pudo agregar la fecha', 'error');
            }
        },

        eliminarFecha: async function (id_fecha) {
            let self = this;
            Swal.fire({
                title: "¿Eliminar periodo?",
                text: "Esta acción eliminará la fecha y todo lo relacionado.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async function (result) {
                if (result.isConfirmed) {
                    try {
                        await axios.delete(`${GLOBAL_APISERVER}/private/caler/fechas/${id_fecha}`);
                        Swal.fire("¡Eliminado!", "El periodo fue eliminado.", "success");

                        // Refrescar fechas locales
                        let res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${self.cursoSeleccionado.ID}/detalle`);
                        self.fechas = res.data.data.fechas || [];

                        // Refrescar lista principal
                        if (typeof appCalerCursos !== 'undefined' && appCalerCursos.obtenerCursos) {
                            appCalerCursos.getCursos();
                        }

                        appCalerCursos.getCursos();

                    } catch (e) {
                        console.error("Error al eliminar fecha:", e);
                        Swal.fire("Error", "No se pudo eliminar la fecha", "error");
                    }
                }
            });
        },

        guardarCurso: async function () {
            if (!this.cursoSeleccionado.NOMBRE ||
                !this.cursoSeleccionado.DESCRIPCION ||
                !this.cursoSeleccionado.DURACION_HORAS ||
                !this.cursoSeleccionado.COSTO) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos obligatorios',
                    html: 'Por favor completa todos los campos marcados como obligatorios.',
                });
                return;
            }
            
            // Validar que Duración sea un número válido
            const duracionNum = parseFloat(this.cursoSeleccionado.DURACION_HORAS);
            if (isNaN(duracionNum) || duracionNum <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duración inválida',
                    html: 'La duración debe ser un número mayor a 0.',
                });
                return;
            }
            
            // Validar que Costo sea un número válido
            if (isNaN(this.cursoSeleccionado.COSTO) || this.cursoSeleccionado.COSTO < 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Costo inválido',
                    html: 'El costo debe ser un número válido mayor o igual a 0.',
                });
                return;
            }

            try {
                let url = this.modalModo === "nuevo"
                    ? `${GLOBAL_APISERVER}/private/caler/cursos`
                    : `${GLOBAL_APISERVER}/private/caler/cursos/${this.cursoSeleccionado.ID}`;

                let method = this.modalModo === "nuevo" ? 'post' : 'put';

                await axios({ method, url, data: this.cursoSeleccionado });

                Swal.fire({
                    title: `¡Curso ${this.modalModo === "nuevo" ? "guardado" : "actualizado"}!`,
                    text: `Registro ${this.modalModo === "nuevo" ? "guardado" : "actualizado"} exitosamente`,
                    icon: "success",
                    timer: 2500
                });

                $('#caler-cursos-modal').modal('hide');

                if (typeof appCalerCursos !== 'undefined' && appCalerCursos.obtenerCursos) {
                    appCalerCursos.obtenerCursos();
                }

                appCalerCursos.getCursos();

            } catch (error) {
                console.error("Error al guardar curso:", error.response || error);
                Swal.fire({
                    title: error.response?.data?.title || 'Error',
                    html: error.response?.data?.message || error.message || 'Ocurrió un error',
                    icon: "error",
                });
            }
        },
        seleccionarArchivo() {
            this.$refs.fileInput.click();
        },
        actualizarTemario: async function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append("myFile", file);
            // Puedes agregar un parámetro name opcional
            formData.append("name", file.name);

            // Carpeta donde se guardará el archivo
            formData.append("folder", "temario"); // 'temario' será la carpeta específica en backend

            try {
                let res = await axios.post(`${GLOBAL_APISERVER}/private/caler/cursos/upload_archivos/`, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });

                if (res.data.response === "ok") {
                    // Guardar el nombre del archivo en cursoSeleccionado
                    this.cursoSeleccionado.TEMARIO = res.data.filename;
                    Swal.fire("¡Subida exitosa!", "El temario se ha subido correctamente.", "success");
                } else {
                    Swal.fire("Error", res.data.message, "error");
                }

                appCalerCursos.getCursos();

            } catch (e) {
                console.error(e);
                Swal.fire("Error", "No se pudo subir el archivo.", "error");
            }
        },
        validarFechaSabatina(tipo) {
            const modalidad = this.modalidades.find(m => m.ID == this.nuevaFecha.ID_MODALIDAD)?.NOMBRE || '';

            // Solo aplica validación si la modalidad es Sabatino
            if (modalidad.toLowerCase().includes('sabatino')) {
                const fecha = new Date(tipo === 'inicio' ? this.nuevaFecha.FECHA_INICIO : this.nuevaFecha.FECHA_FIN);

                if (fecha.getDay() !== 5) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Solo sábados permitidos',
                        text: 'Para modalidad sabatina, selecciona únicamente días sábado.',
                    });

                    if (tipo === 'inicio') this.nuevaFecha.FECHA_INICIO = '';
                    if (tipo === 'fin') this.nuevaFecha.FECHA_FIN = '';
                }
            }
        },
        formatearRangoFechas(inicio, fin) {
            if (!inicio || !fin) return '';

            // Función para parsear YYYY-MM-DD de forma segura (evita problemas de timezone)
            function parseYMD(ymd) {
                if (!ymd) return null;
                // Extraer solo la parte de fecha (YYYY-MM-DD) si viene con hora
                const fechaSolo = ymd.split(' ')[0];
                const parts = fechaSolo.split('-');
                const y = parseInt(parts[0], 10);
                const m = parseInt(parts[1], 10);
                const d = parseInt(parts[2], 10);
                return new Date(y, m - 1, d); // constructor local: evita restas por TZ
            }

            const fechaInicio = parseYMD(inicio);
            const fechaFin = parseYMD(fin);

            if (!fechaInicio || !fechaFin || isNaN(fechaInicio) || isNaN(fechaFin)) return ''; // Evita errores

            // Mapeo de meses en español
            const meses = [
                "enero", "febrero", "marzo", "abril", "mayo", "junio",
                "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
            ];

            const diaInicio = fechaInicio.getDate();
            const diaFin = fechaFin.getDate();
            const mesInicio = meses[fechaInicio.getMonth()];
            const mesFin = meses[fechaFin.getMonth()];
            const añoInicio = fechaInicio.getFullYear();
            const añoFin = fechaFin.getFullYear();

            // Si es el mismo día
            if (fechaInicio.toDateString() === fechaFin.toDateString()) {
                return `${diaInicio} de ${mesInicio} del ${añoInicio}`;
            }

            // Si es el mismo mes y año
            if (añoInicio === añoFin && mesInicio === mesFin) {
                return `${diaInicio} y ${diaFin} de ${mesInicio} del ${añoInicio}`;
            }

            // Si es el mismo año pero diferente mes
            if (añoInicio === añoFin) {
                return `${diaInicio} de ${mesInicio} al ${diaFin} de ${mesFin} del ${añoInicio}`;
            }

            // Diferentes años
            return `${diaInicio} de ${mesInicio} del ${añoInicio} al ${diaFin} de ${mesFin} del ${añoFin}`;
        },
    },
    computed: {
        fechasCurso() {
            return this.fechas;
        }
    },
    watch: {
        'nuevaFecha.ID_MODALIDAD': function () {
            this.filtrarHorarios();
        }
    }
});