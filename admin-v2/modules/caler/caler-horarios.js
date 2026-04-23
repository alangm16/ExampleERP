// Asegúrate de tener axios y que los headers globales estén configurados
axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Subheader Vue
const appCalerHorariosSubheader = new Vue({
    el: '#caler-horarios-subheader',
    data: {
        filtroBusqueda: '',
        filtroModalidad: '',
        modalidades: [],
        totalResultados: 0
    },
    methods: {
        agregarHorario() {
            appCalerHorariosModal.abrirModal('nuevo');
        },
        async getModalidades() {
            try {
                const res = await axios.get(GLOBAL_APISERVER + '/private/caler/modalidades-horarios');

                this.modalidades = res.data.data.modalidades || [];

            } catch (error) {
                console.error('Error al cargar modalidades', error);
            }
        }
    },
    mounted() {
        this.getModalidades();
    },
    watch: {
        filtroBusqueda() {
            appCalerHorarios.pagina_actual = 1;
            appCalerHorarios.getHorarios();
        },
        filtroModalidad() {
            appCalerHorarios.pagina_actual = 1;
            appCalerHorarios.getHorarios();
        }
    }
});

// Vista principal de horarios
const appCalerHorarios = new Vue({
    el: '#caler-horarios-app',
    data: {
        horarios: [],
        modalidades: [],
        pagina_actual: 1,
        total_paginas: 1,
        total_registros: 0,
        limite: 12
    },
    computed: {
        paginasVisibles: function () {
            let total = this.total_paginas;
            let actual = this.pagina_actual;
            let rango = 2;
            let paginas = [];

            for (let i = 1; i <= total; i++) {
                if (i === 1 || i === total || (i >= actual - rango && i <= actual + rango)) {
                    paginas.push(i);
                } else if (i === actual - rango - 1 || i === actual + rango + 1) {
                    if (paginas[paginas.length - 1] !== '...') {
                        paginas.push('...');
                    }
                }
            }
            return paginas;
        },
        rangoMostrado: function () {
            let inicio = (this.pagina_actual - 1) * this.limite + 1;
            let fin = Math.min(this.pagina_actual * this.limite, this.total_registros);

            return {
                inicio: this.total_registros === 0 ? 0 : inicio,
                fin: fin || 0
            };
        },
       mostrarPaginacion: function () {
            return this.total_paginas > 1;
        },
        puedeIrAnterior: function () {
            return this.pagina_actual > 1;
        },
        puedeIrSiguiente: function () {
            return this.pagina_actual < this.total_paginas;
        },
    },
    methods: {
        getHorarios: async function () {
            let params = {
                pagina: this.pagina_actual,
                limite: this.limite,
                search: appCalerHorariosSubheader.filtroBusqueda || '',
                modalidad: appCalerHorariosSubheader.filtroModalidad || ''
            };

            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/caler/horarios',{ params });

                this.horarios = response.data.data || [];
                this.total_registros = response.data.total_registros || 0;
                this.total_paginas = response.data.total_paginas || 1;

                appCalerHorariosSubheader.totalResultados = this.total_registros;

            } catch (error) {
                console.error('Error al cargar horarios:', error);
                Swal.fire('Error', 'No se pudieron cargar los horarios', 'error');
            }
        },

        borrarHorario: function (id_horario) {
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
                        await axios.patch(GLOBAL_APISERVER + '/private/caler/horarios/' + id_horario);
                        Swal.fire({
                            title: "¡Horario eliminado!",
                            text: "El horario ha sido eliminado exitosamente",
                            icon: "success",
                            timer: 2000
                        });
                        await self.getHorarios();
                    } catch (error) {
                        console.error('Error al eliminar horario:', error);
                        Swal.fire({
                            title: "Error al eliminar",
                            text: error.response?.data?.message || "Ocurrió un error al eliminar el horario",
                            icon: "error"
                        });
                    }
                }
            });
        },

        editarHorario: function (horario) {
            appCalerHorariosModal.abrirModal('editar', horario);
        },

        getColorModalidad(idModalidad) {
            const colors = {
                1: '#f19858',
                2: '#9dd5f1',
                3: '#a9d18d'
            };
            return colors[idModalidad] || '#95a5a6'; // Gris por defecto
        },
            
        cambiarPagina: function (pagina) {
            if (pagina === this.pagina_actual) return;
            this.pagina_actual = pagina;
            this.getHorarios();
        },

        paginaAnterior: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.getHorarios();
            }
        },

        paginaSiguiente: function () {
            if (this.pagina_actual < this.total_paginas) {
                this.pagina_actual++;
                this.getHorarios();
            }
        }
    },
    mounted: function () {
        this.getHorarios();
    },
});

// Modal para crear/editar horarios
const appCalerHorariosModal = new Vue({
    el: '#caler-horarios-modal',
    data: {
        modalModo: '', // 'nuevo', 'editar'
        horarioSeleccionado: {
            ID: null,
            ID_MODALIDAD: '',
            NOMBRE: '',
            DESCRIPCION: '',
            HORAS_POR_DIA: '',
            DIAS: '',
            HORARIO: ''
        },
        modalidades: [
            { ID: 1, NOMBRE: 'Regular' },
            { ID: 2, NOMBRE: 'Horario sabatino' },
            { ID: 3, NOMBRE: 'Horario corto' }
        ],
        horariosExistentes: [],
        nombreOriginal: '', // Para guardar el nombre original al editar
        idModalidadOriginal: null // Para guardar la modalidad original
    },
    methods: {
        abrirModal: async function (modo, horario) {
            this.modalModo = modo;
            await this.obtenerHorariosExistentes();

            this.horarioSeleccionado = {
                ID: null,
                ID_MODALIDAD: '',
                NOMBRE: '',
                DESCRIPCION: '',
                HORAS_POR_DIA: '',
                DIAS: '',
                HORARIO: ''
            };

            if (horario) {
                this.horarioSeleccionado = { ...horario };
                // Guardar el nombre y modalidad originales
                this.nombreOriginal = horario.NOMBRE;
                this.idModalidadOriginal = horario.ID_MODALIDAD;
            }

            $('#caler-horarios-modal').modal('show');
        },

        obtenerHorariosExistentes: async function () {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/caler/horarios');
                this.horariosExistentes = response.data.data || [];
            } catch (error) {
                console.error('Error al cargar horarios existentes:', error);
                this.horariosExistentes = [];
            }
        },

        generarNombreAutomatico: function () {
            if (!this.horarioSeleccionado.ID_MODALIDAD) {
                this.horarioSeleccionado.NOMBRE = '';
                return;
            }

            const modalidadSeleccionada = this.modalidades.find(m => m.ID == this.horarioSeleccionado.ID_MODALIDAD);
            if (!modalidadSeleccionada) return;

            const nombreBase = modalidadSeleccionada.NOMBRE;

            // Si estamos editando y cambiamos de modalidad, generar nuevo nombre
            if (this.modalModo === 'editar' && this.idModalidadOriginal !== this.horarioSeleccionado.ID_MODALIDAD) {
                // Cambió la modalidad, generar nuevo nombre con secuencia
                this.generarNuevoNombreConSecuencia();
            } else if (this.modalModo === 'nuevo') {
                // Es nuevo, generar nombre con secuencia
                this.generarNuevoNombreConSecuencia();
            }
            // Si estamos editando y NO cambió la modalidad, mantener el nombre actual
        },

        generarNuevoNombreConSecuencia: function() {
            const modalidadSeleccionada = this.modalidades.find(m => m.ID == this.horarioSeleccionado.ID_MODALIDAD);
            if (!modalidadSeleccionada) return;

            const nombreBase = modalidadSeleccionada.NOMBRE;
            
            // Filtrar horarios existentes de la misma modalidad
            const horariosMismaModalidad = this.horariosExistentes.filter(
                h => h.ID_MODALIDAD == this.horarioSeleccionado.ID_MODALIDAD
            );

            // Extraer números existentes y encontrar el siguiente
            const numerosExistentes = horariosMismaModalidad.map(horario => {
                const match = horario.NOMBRE.match(/\d+$/);
                return match ? parseInt(match[0]) : 0;
            });

            // Encontrar el número más alto y sumar 1
            const siguienteNumero = numerosExistentes.length > 0 
                ? Math.max(...numerosExistentes) + 1 
                : 1;

            // Generar el nombre automático
            this.horarioSeleccionado.NOMBRE = `${nombreBase} ${siguienteNumero}`;
        },

        actualizarDescripcion: function () {
            if (!this.horarioSeleccionado.ID_MODALIDAD ||
                !this.horarioSeleccionado.HORAS_POR_DIA ||
                !this.horarioSeleccionado.DIAS ||
                !this.horarioSeleccionado.HORARIO) {
                this.horarioSeleccionado.DESCRIPCION = '';
                return;
            }

            const modalidad = this.modalidades.find(m => m.ID == this.horarioSeleccionado.ID_MODALIDAD);
            if (!modalidad) return;

            // Generar descripción según el formato de la base de datos
            let descripcion = '';

            if (modalidad.ID === 1) { // Regular
                descripcion = `Horario regular de ${this.horarioSeleccionado.HORARIO} h en ${this.horarioSeleccionado.DIAS} día`;
                if (this.horarioSeleccionado.DIAS > 1) {
                    descripcion += 's';
                }
            } else if (modalidad.ID === 2) { // Sabatino
                descripcion = `Horario sabatino de ${this.horarioSeleccionado.HORARIO} h`;
            } else if (modalidad.ID === 3) { // Corto
                descripcion = `Horario de curso corto de ${this.horarioSeleccionado.HORARIO} h en ${this.horarioSeleccionado.DIAS} día`;
                if (this.horarioSeleccionado.DIAS > 1) {
                    descripcion += 's';
                }
            }

            this.horarioSeleccionado.DESCRIPCION = descripcion;
        },

        guardarHorario: async function () {
            if (!this.horarioSeleccionado.ID_MODALIDAD ||
                !this.horarioSeleccionado.DESCRIPCION ||
                !this.horarioSeleccionado.HORAS_POR_DIA ||
                !this.horarioSeleccionado.DIAS ||
                !this.horarioSeleccionado.HORARIO) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos obligatorios',
                    html: 'Por favor completa todos los campos requeridos.',
                });
                return;
            }

            try {
                let url, method;

                if (this.modalModo === "nuevo") {
                    url = `${GLOBAL_APISERVER}/private/caler/horarios`;
                    method = 'post';
                } else {
                    url = `${GLOBAL_APISERVER}/private/caler/horarios/${this.horarioSeleccionado.ID}`;
                    method = 'put';
                }

                await axios({ method, url, data: this.horarioSeleccionado });

                Swal.fire({
                    title: `¡Horario ${this.modalModo === "nuevo" ? "guardado" : "actualizado"}!`,
                    text: `Horario ${this.modalModo === "nuevo" ? "guardado" : "actualizado"} exitosamente`,
                    icon: "success",
                    timer: 2500
                });

                $('#caler-horarios-modal').modal('hide');
                appCalerHorarios.getHorarios();

            } catch (error) {
                console.error("Error al guardar horario:", error.response || error);
                Swal.fire({
                    title: error.response?.data?.title || 'Error',
                    html: error.response?.data?.message || error.message || 'Ocurrió un error',
                    icon: "error",
                });
            }
        }
    },

    watch: {
        // Generar nombre automáticamente cuando cambia la modalidad (en nuevo Y edición)
        'horarioSeleccionado.ID_MODALIDAD': function(nuevoValor, valorAnterior) {
            if (nuevoValor) {
                this.generarNombreAutomatico();
                this.actualizarDescripcion();
            }
        },
        
        // Actualizar descripción cuando cambian los campos relevantes (en nuevo Y edición)
        'horarioSeleccionado.HORAS_POR_DIA': function() {
            if (this.horarioSeleccionado.ID_MODALIDAD) {
                this.actualizarDescripcion();
            }
        },
        
        'horarioSeleccionado.DIAS': function() {
            if (this.horarioSeleccionado.ID_MODALIDAD) {
                this.actualizarDescripcion();
            }
        },
        
        'horarioSeleccionado.HORARIO': function() {
            if (this.horarioSeleccionado.ID_MODALIDAD) {
                this.actualizarDescripcion();
            }
        }
    }
});