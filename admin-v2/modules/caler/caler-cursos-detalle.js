axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Subheader Vue
const appCalerCursoDetalleSubheader = new Vue({
    el: '#caler-cursos-detalle-subheader',
    methods: {
        editarCurso() {
            if (!appCalerCursosDetalle.curso.ID) {
                Swal.fire('Error', 'No se ha cargado el curso', 'error');
                return;
            }

            // Copiar las fechas al curso para que el modal las vea
            let cursoConFechas = Object.assign({}, appCalerCursosDetalle.curso);
            cursoConFechas.fechas = appCalerCursosDetalle.fechas;

            // Abrir modal en modo edición con el curso actual
            appCalerCursoDetalleModal.abrirModal('editar', cursoConFechas);
        }
    }
});

const appCalerCursosDetalle = new Vue({
    el: '#caler-cursos-detalle-app',
    data: {
        curso: {},
        fechas: [],
        modalidades: [],
        horarios: [],
        idCurso: new URLSearchParams(window.location.search).get('id')
    },
    methods: {
        getCursoDetalle: async function() {
            if (!this.idCurso) return;
            try {
                let res = await axios.get(GLOBAL_APISERVER + `/private/caler/cursos/${this.idCurso}/detalle`);
                this.curso = res.data.data.curso || {};
                this.fechas = res.data.data.fechas || [];
            } catch (e) {
                Swal.fire('Error', 'No se pudo cargar el detalle del curso', 'error');
            }
        },
        getModalidadesHorarios: async function() {
            try {
                let res = await axios.get(GLOBAL_APISERVER + '/private/caler/modalidades-horarios');
                this.modalidades = res.data.data.modalidades;
                this.horarios = res.data.data.horarios;
            } catch (e) {
                this.modalidades = [];
                this.horarios = [];
            }
        },
        getModalidad: function(id_modalidad) {
            let m = this.modalidades.find(mod => mod.ID == id_modalidad);
            return m ? m.NOMBRE : 'Sin modalidad';
        },
        getHorario: function(id_horario) {
            let h = this.horarios.find(hor => hor.ID == id_horario);
            return h ? h.NOMBRE + (h.DESCRIPCION ? ` (${h.DESCRIPCION})` : '') : 'Sin horario';
        },
        volver: function() {
            window.location.href = './?view=caler-cursos&menu=caler-cursos';
        },
        descargarTemario: function() {
            if (!this.curso.TEMARIO) {
                Swal.fire("Información", "No hay temario disponible para este curso.", "info");
                return;
            }

            // URL del archivo en el servidor
            const url = `${GLOBAL_APISERVER}/private/caler/cursos/download_archivo/${this.curso.TEMARIO}`;

            // Crear enlace temporal para descargar
            const link = document.createElement('a');
            link.href = url;
            link.download = this.curso.TEMARIO;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },
    },
    async mounted() {
        await this.getModalidadesHorarios();
        await this.getCursoDetalle();
    }
});

const appCalerCursoDetalleModal = new Vue({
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
        abrirModal: async function(modo, curso) {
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
        obtenerModalidadesHorarios: async function() {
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
        filtrarHorarios: function() {
            this.horariosFiltrados = this.horarios.filter(h => h.ID_MODALIDAD == this.nuevaFecha.ID_MODALIDAD);
        },
        agregarFecha: async function() {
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
                    ID_MODALIDAD: this.nuevaFecha.ID_MODALIDAD
                };
                if (this.nuevaFecha.ID_HORARIOS) payload.ID_HORARIOS = this.nuevaFecha.ID_HORARIOS;

                await axios.post(`${GLOBAL_APISERVER}/private/caler/fechas`, payload);
                Swal.fire('¡Fecha agregada!', 'La fecha se registró correctamente', 'success');

                // Refrescar fechas desde API
                let res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${this.cursoSeleccionado.ID}/detalle`);
                this.fechas = res.data.data.fechas || [];
                appCalerCursosDetalle.fechas = this.fechas;

                // Limpiar formulario de nueva fecha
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
        eliminarFecha: async function(id_fecha) {
            let self = this;
            Swal.fire({
                title: "¿Eliminar periodo?",
                text: "Esta acción eliminará la fecha y todo lo relacionado.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async function(result) {
                if (result.isConfirmed) {
                    try {
                        await axios.delete(`${GLOBAL_APISERVER}/private/caler/fechas/${id_fecha}`);
                        Swal.fire("¡Eliminado!", "El periodo fue eliminado.", "success");

                        let res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${self.cursoSeleccionado.ID}/detalle`);
                        self.fechas = res.data.data.fechas || [];
                        appCalerCursosDetalle.fechas = self.fechas;

                    } catch (e) {
                        console.error("Error al eliminar fecha:", e);
                        Swal.fire("Error", "No se pudo eliminar la fecha", "error");
                    }
                }
            });
        },
        guardarCurso: async function() {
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

                // Refrescar detalle del curso
                if (this.cursoSeleccionado.ID) {
                    let res = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${this.cursoSeleccionado.ID}/detalle`);
                    appCalerCursosDetalle.curso = res.data.data.curso || {};
                    appCalerCursosDetalle.fechas = res.data.data.fechas || [];
                }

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
        actualizarTemario: async function(event) {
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

            } catch (e) {
                console.error(e);
                Swal.fire("Error", "No se pudo subir el archivo.", "error");
            }
        },
    },
    computed: {
        fechasCurso() {
            return this.fechas;
        }
    },
    watch: {
        'nuevaFecha.ID_MODALIDAD': function() {
            this.filtrarHorarios();
        }
    }
});
