axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Subheader Vue
const appCalerCursosSubheader = new Vue({
    el: '#caler-cursos-subheader',
    data: {
        filtroBusqueda: '',
        filtroModalidad: '',
        filtroMes: '',
        filtroEstatus: '',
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
    },
    filtroEstatus() {
        appCalerCursos.pagina_actual = 1;
        appCalerCursos.getCursos();
    }
},
    methods: {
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
        total_paginas: 1,
        total_registros: 0,
        limite: 12
    },
    computed: {
         rangoMostrado() {
            if (this.total_registros === 0) {
                return { inicio: 0, fin: 0 }
            }

            const inicio = (this.pagina_actual - 1) * this.limite + 1
            const fin = Math.min(
                this.pagina_actual * this.limite,
                this.total_registros
            )

            return { inicio, fin }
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
            const sub = appCalerCursosSubheader;
            let params = {
                pagina: this.pagina_actual,
                limite: this.limite,
                busqueda: sub.filtroBusqueda || '',
                modalidad: sub.filtroModalidad || '',
                mes: sub.filtroMes || '',
                estatus: sub.filtroEstatus || ''
            };
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/caler/fechas`,{ params });

                this.cursos = response.data.data || [];
                this.total_registros = response.data.total_registros || 0;
                this.total_paginas = response.data.total_paginas || 1;

                appCalerCursosSubheader.totalResultados = this.total_registros;
                this.procesarCursos();

            } catch (error) {
                Swal.fire('Error', 'No se pudieron cargar los cursos', 'error');
            }
        },

        procesarCursos() {
            const meses = [
                "enero", "febrero", "marzo", "abril", "mayo", "junio",
                "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
            ];

            this.cursos.forEach(curso => {
                function parseYMD(ymd) {
                    if (!ymd) return null;
                    const [y, m, d] = ymd.split('-').map(Number);
                    return new Date(y, m - 1, d);
                }

                const hoy = new Date();
                hoy.setHours(0, 0, 0, 0);

                const fechaInicio = parseYMD(curso.FECHA_INICIO);
                const fechaFin = parseYMD(curso.FECHA_FIN);

                if (!fechaInicio) {
                    curso.PERIODO = '';
                    curso.ESTATUS = 'No definido';
                    return;
                }

                if (fechaFin < hoy) curso.ESTATUS = 'Vencido';
                else if (fechaInicio <= hoy && hoy <= fechaFin) curso.ESTATUS = 'Activo';
                else curso.ESTATUS = 'Próximo';

                curso.CUMPLE_MINIMO = (curso.INSCRITOS >= 6);

                const diaInicio = fechaInicio.getDate();
                const mesInicio = meses[fechaInicio.getMonth()];
                const añoInicio = fechaInicio.getFullYear();

                if (!fechaFin || fechaInicio.getTime() === fechaFin.getTime()) {
                    curso.PERIODO = `${diaInicio} de ${mesInicio} del ${añoInicio}`;
                } else {
                    const diaFin = fechaFin.getDate();
                    const mesFin = meses[fechaFin.getMonth()];
                    const añoFin = fechaFin.getFullYear();

                    if (añoInicio === añoFin && mesInicio === mesFin) {
                        curso.PERIODO = `${diaInicio} al ${diaFin} de ${mesInicio} del ${añoInicio}`;
                    } else if (añoInicio === añoFin) {
                        curso.PERIODO = `${diaInicio} de ${mesInicio} al ${diaFin} de ${mesFin} del ${añoInicio}`;
                    } else {
                        curso.PERIODO = `${diaInicio} de ${mesInicio} del ${añoInicio} al ${diaFin} de ${mesFin} del ${añoFin}`;
                    }
                }
            });
        },

        cambiarPagina: async function (pagina) {
            if (pagina < 1 || pagina > this.total_paginas) {
                return;
            }
            this.pagina_actual = pagina;
            await this.getCursos();
        },

        irAPagina(pagina) {
        if (pagina === this.pagina_actual) return
        this.pagina_actual = pagina
        this.getCursos()
        },

        paginaAnterior() {
            if (this.pagina_actual > 1) {
                this.pagina_actual--
                this.getCursos()
            }
        },

        paginaSiguiente() {
            if (this.pagina_actual < this.total_paginas) {
                this.pagina_actual++
                this.getCursos()
            }
        },

        formatearFecha(fechaStr) {
            if (!fechaStr) return '';
            const meses = [
                'ene', 'feb', 'mar', 'abr', 'may', 'jun',
                'jul', 'ago', 'sep', 'oct', 'nov', 'dic'
            ];
            const fecha = new Date(fechaStr);
            const dia = fecha.getDate();
            const mes = meses[fecha.getMonth()];
            const año = fecha.getFullYear();
            return `${dia} ${mes} ${año}`;
        },

        agregarParticipante: function (curso) {
            appCalerCursosModal.abrirModal('nuevo', curso);
        },

        verDetallesInscripciones: function (curso) {
            appCalerCursosDetallesModal.abrirModal(curso);
        },

        getColorFondoEstatus: function (estatus) {
            switch (estatus) {
                case 'Próximo': return '#e8f5e9'; // Verde claro
                case 'Activo': return '#fff3e0'; // Naranja claro
                case 'Vencido': return '#ffebee'; // Rojo claro
                default: return '#f8f9fa'; // Gris claro para estado no definido
            }
        },

        getColorTextoEstatus: function (estatus) {
            switch (estatus) {
                case 'Próximo': return '#2e7d32'; // Verde oscuro
                case 'Activo': return '#ef6c00'; // Naranja oscuro
                case 'Vencido': return '#c62828'; // Rojo oscuro
                default: return '#6c757d'; // Gris para estado no definido
            }
        },
    },
    mounted: function () {
        this.getCursos();
    },
});

const appCalerCursosModal = new Vue({
    el: '#caler-cursos-modal',
    data: {
        modalModo: '', // 'nuevo', 'editar'
        cursoSeleccionado: null, // Para saber a qué curso se está inscribiendo
        tipoParticipante: 'nuevo', // 'nuevo' o 'existente'
        nuevoParticipante: {
            NOMBRE: '',
            EMAIL: '',
            TELEFONO: '',
            EMPRESA: '',
            FECHA_ULTIMO_CONTACTO: '',
            FECHA_PROXIMO_CONTACTO: '',
            ES_LEAD: 1 // 0 por defecto
        },
        busquedaLead: '',
        resultadosBusqueda: [],
        leadsSeleccionados: [],
        guardando: false
    },
    methods: {
        abrirModal: function (modo, curso) {
            this.modalModo = modo;
            this.cursoSeleccionado = curso;
            this.tipoParticipante = 'nuevo';
            this.leadsSeleccionados = [];
            this.busquedaLead = '';
            this.resultadosBusqueda = [];

            // Establecer fechas por defecto (hoy y en 30 días)
            const hoy = new Date().toISOString().split('T')[0];
            const proximoContacto = new Date();
            proximoContacto.setDate(proximoContacto.getDate() + 30);
            const fechaProximo = proximoContacto.toISOString().split('T')[0];

            // Reiniciar el formulario
            this.nuevoParticipante = {
                NOMBRE: '',
                EMAIL: '',
                TELEFONO: '',
                EMPRESA: '',
                FECHA_ULTIMO_CONTACTO: hoy,
                FECHA_PROXIMO_CONTACTO: fechaProximo,
                ES_LEAD: 1 // 0 por defecto
            };

            $('#caler-cursos-modal').modal('show');
        },

        // En el método buscarLeads, agregar un console.log para ver la estructura
        buscarLeads: async function () {
            if (this.busquedaLead.length < 3) {
                this.resultadosBusqueda = [];
                return;
            }

            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/caler/leads/buscar?q=${encodeURIComponent(this.busquedaLead)}`);
                this.resultadosBusqueda = response.data.data || [];

                // DEBUG: Ver la estructura de los leads
                console.log('Resultados de búsqueda:', this.resultadosBusqueda);
                if (this.resultadosBusqueda.length > 0) {
                    console.log('Primer lead estructura:', this.resultadosBusqueda[0]);
                    console.log('ES_LEAD del primer lead:', this.resultadosBusqueda[0].ES_LEAD);
                }
            } catch (error) {
                console.error('Error buscando leads:', error);
                this.resultadosBusqueda = [];
            }
        },

        // Métodos para manejar múltiples selecciones
        estaSeleccionado: function (leadId) {
            return this.leadsSeleccionados.some(lead => lead.ID === leadId);
        },

        toggleSeleccionLead: function (lead) {
            if (this.estaSeleccionado(lead.ID)) {
                this.removerLeadPorId(lead.ID);
            } else {
                this.leadsSeleccionados.push(lead);
            }
            // Limpiar búsqueda después de seleccionar
            this.busquedaLead = '';
            this.resultadosBusqueda = [];
        },

        removerLead: function (index) {
            this.leadsSeleccionados.splice(index, 1);
        },

        removerLeadPorId: function (leadId) {
            this.leadsSeleccionados = this.leadsSeleccionados.filter(lead => lead.ID !== leadId);
        },

        limpiarSeleccion: function () {
            this.leadsSeleccionados = [];
        },

        guardarParticipante: async function () {
            if (this.tipoParticipante === 'nuevo') {
                // Validar campos obligatorios
                if (!this.nuevoParticipante.NOMBRE || !this.nuevoParticipante.NOMBRE.trim()) {
                    Swal.fire({
                        title: "Campo obligatorio",
                        text: "El campo Nombre es obligatorio",
                        icon: "warning"
                    });
                    return;
                }

                if (!this.nuevoParticipante.EMAIL || !this.nuevoParticipante.EMAIL.trim()) {
                    Swal.fire({
                        title: "Campo obligatorio",
                        text: "El campo Email es obligatorio",
                        icon: "warning"
                    });
                    return;
                }

                // Validar formato de email
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(this.nuevoParticipante.EMAIL)) {
                    Swal.fire({
                        title: "Email inválido",
                        text: "Por favor ingresa un email válido",
                        icon: "warning"
                    });
                    return;
                }

                if (!this.nuevoParticipante.TELEFONO || !this.nuevoParticipante.TELEFONO.trim()) {
                    Swal.fire({
                        title: "Campo obligatorio",
                        text: "El campo Teléfono es obligatorio",
                        icon: "warning"
                    });
                    return;
                }

                // Validar que el teléfono tenga al menos 10 dígitos numéricos
                const telefonoLimpio = this.nuevoParticipante.TELEFONO.replace(/\D/g, '');
                if (telefonoLimpio.length < 10) {
                    Swal.fire({
                        title: "Teléfono inválido",
                        text: "El teléfono debe contener al menos 10 dígitos",
                        icon: "warning"
                    });
                    return;
                }

                if (!this.nuevoParticipante.EMPRESA || !this.nuevoParticipante.EMPRESA.trim()) {
                    Swal.fire({
                        title: "Campo obligatorio",
                        text: "El campo Empresa es obligatorio",
                        icon: "warning"
                    });
                    return;
                }

                // Validar que la fecha próximo contacto no sea anterior a la fecha último contacto
                const fechaUltimo = new Date(this.nuevoParticipante.FECHA_ULTIMO_CONTACTO);
                const fechaProximo = new Date(this.nuevoParticipante.FECHA_PROXIMO_CONTACTO);

                if (fechaProximo < fechaUltimo) {
                    Swal.fire({
                        title: "Fechas inválidas",
                        text: "La fecha de próximo contacto no puede ser anterior a la fecha de último contacto",
                        icon: "warning"
                    });
                    return;
                }

                // Validar que no sea una fecha muy lejana (más de 1 año)
                const unAnioDespues = new Date();
                unAnioDespues.setFullYear(unAnioDespues.getFullYear() + 1);

                if (fechaProximo > unAnioDespues) {
                    Swal.fire({
                        title: "Fecha muy lejana",
                        text: "La fecha de próximo contacto no puede ser mayor a 1 año",
                        icon: "warning"
                    });
                    return;
                }
            } else {
                // Validar para leads existentes
                if (this.leadsSeleccionados.length === 0) {
                    Swal.fire({
                        title: "Lead no seleccionado",
                        text: "Debes seleccionar al menos un lead de la lista de resultados",
                        icon: "warning"
                    });
                    return;
                }
                try {
                    const idFecha = this.cursoSeleccionado.ID_FECHA || this.cursoSeleccionado.ID;
                    const leadsDuplicados = [];

                    for (const lead of this.leadsSeleccionados) {
                        const verificacionResponse = await axios.get(
                            `${GLOBAL_APISERVER}/private/caler/inscripciones/verificar/${lead.ID}/${idFecha}`
                        );

                        if (verificacionResponse.data.existe_inscripcion) {
                            let mensaje = `<strong>${lead.NOMBRE}</strong> - ${lead.EMAIL}<br>`;

                            if (verificacionResponse.data.como_lead_principal) {
                                mensaje += '<small>⚠️ Es lead principal de un grupo</small><br>';
                            }

                            if (verificacionResponse.data.como_participante) {
                                mensaje += '<small>⚠️ Ya está como participante en un grupo</small>';
                            }

                            leadsDuplicados.push({
                                nombre: lead.NOMBRE,
                                email: lead.EMAIL,
                                mensaje: mensaje,
                                detalles: verificacionResponse.data
                            });
                        }
                    }

                    if (leadsDuplicados.length > 0) {
                        let mensajeError = '<strong>Los siguientes leads ya están registrados en este curso:</strong><br><br>';

                        leadsDuplicados.forEach(lead => {
                            mensajeError += lead.mensaje + '<br><br>';
                        });

                        mensajeError += '<br>No puedes inscribir a un lead que ya está en el curso.';

                        Swal.fire({
                            title: "⚠️ Leads ya registrados",
                            html: mensajeError,
                            icon: "warning",
                            width: 700,
                            confirmButtonText: "Entendido"
                        });
                        return;
                    }
                } catch (error) {
                    console.error('Error verificando inscripciones:', error);
                    Swal.fire({
                        title: "Error de verificación",
                        text: "No se pudieron verificar las inscripciones. Por favor intenta nuevamente.",
                        icon: "error"
                    });
                    return;
                }
            }

            this.guardando = true;

            try {
                let leadsAInscribir = [];

                if (this.tipoParticipante === 'nuevo') {
                    // 1. Crear el lead
                    const leadData = {
                        NOMBRE: this.nuevoParticipante.NOMBRE.trim(),
                        EMAIL: this.nuevoParticipante.EMAIL.trim(),
                        TELEFONO: this.nuevoParticipante.TELEFONO.trim(),
                        EMPRESA: this.nuevoParticipante.EMPRESA ? this.nuevoParticipante.EMPRESA.trim() : '',
                        FECHA_ULTIMO_CONTACTO: this.nuevoParticipante.FECHA_ULTIMO_CONTACTO,
                        FECHA_PROXIMO_CONTACTO: this.nuevoParticipante.FECHA_PROXIMO_CONTACTO,
                        ES_LEAD: 1 // Siempre 1 para nuevo participante
                    };

                    const leadResponse = await axios.post(GLOBAL_APISERVER + '/private/caler/leads', leadData);

                    if (leadResponse.data.response !== 'success') {
                        throw new Error(leadResponse.data.message || 'Error al crear el lead');
                    }

                    leadsAInscribir = [{ ID: leadResponse.data.lead_id, NOMBRE: this.nuevoParticipante.NOMBRE }];
                } else {
                    // Usar el ID del lead seleccionado
                    leadsAInscribir = this.leadsSeleccionados;
                }

                // OBTENER EL ID_FECHA CORRECTO
                let idFecha = this.cursoSeleccionado.ID_FECHA;

                // Crear todas las inscripciones
                const inscripcionesExitosas = [];
                const inscripcionesFallidas = [];

                for (const lead of leadsAInscribir) {
                    try {
                        const inscripcionData = {
                            ID_LEAD: lead.ID,
                            ID_FECHA: idFecha
                        };

                        const inscripcionResponse = await axios.post(GLOBAL_APISERVER + '/private/caler/inscripciones', inscripcionData);

                        if (inscripcionResponse.data.response === 'success') {
                            inscripcionesExitosas.push(lead.NOMBRE);

                            // Versión final simplificada
                            if (this.tipoParticipante === 'existente') {
                                try {
                                    // Solo actualizar ES_LEAD a 1, los otros campos se mantienen
                                    await axios.put(`${GLOBAL_APISERVER}/private/caler/leads/${lead.ID}`, {
                                        ES_LEAD: 1
                                    });
                                    console.log(`Lead ${lead.ID} actualizado a ES_LEAD=1`);
                                } catch (updateError) {
                                    console.warn(`No se pudo actualizar ES_LEAD para lead ${lead.ID}:`, updateError);
                                }
                            }

                            try {
                                await axios.post(GLOBAL_APISERVER + '/private/caler/inscripcion/enviar-correo-confirmacion', {
                                    id_lead: lead.ID,
                                    id_fecha: idFecha
                                });
                            } catch (emailError) {
                            }
                        } else {
                            inscripcionesFallidas.push(lead.NOMBRE);
                        }
                    } catch (error) {
                        console.error(`Error inscripción para lead ${lead.NOMBRE}:`, error);

                        // Manejar error específico de duplicado (por si acaso)
                        if (error.response?.data?.message?.toLowerCase().includes('ya está inscrito')) {
                            inscripcionesFallidas.push(`${lead.NOMBRE} (ya inscrito)`);
                        } else {
                            inscripcionesFallidas.push(lead.NOMBRE);
                        }
                    }
                }

                // Mostrar resultado
                if (inscripcionesFallidas.length === 0) {
                    // Todas las inscripciones fueron exitosas
                    Swal.fire({
                        title: "¡Éxito!",
                        html: `<strong>Se inscribieron ${inscripcionesExitosas.length} participantes exitosamente:</strong><br>${inscripcionesExitosas.join('<br>')}`,
                        icon: "success",
                        timer: 3000
                    });

                    $('#caler-cursos-modal').modal('hide');
                    await appCalerCursos.getCursos();
                } else {
                    // Algunas inscripciones fallaron
                    let mensaje = '';
                    if (inscripcionesExitosas.length > 0) {
                        mensaje += `<strong>Inscripciones exitosas (${inscripcionesExitosas.length}):</strong><br>${inscripcionesExitosas.join('<br>')}`;
                    }
                    if (inscripcionesFallidas.length > 0) {
                        mensaje += `<br><br><strong>Inscripciones fallidas (${inscripcionesFallidas.length}):</strong><br>${inscripcionesFallidas.join('<br>')}`;
                    }

                    Swal.fire({
                        title: "Resultado parcial",
                        html: mensaje,
                        icon: "warning"
                    });

                    // Si al menos una inscripción fue exitosa, actualizar la vista
                    if (inscripcionesExitosas.length > 0) {
                        await appCalerCursos.getCursos();
                    }
                }


            } catch (error) {
                console.error('Error:', error);

                // Manejar error específico de inscripción duplicada
                if (error.response && error.response.data && error.response.data.message) {
                    const errorMessage = error.response.data.message.toLowerCase();

                    if (errorMessage.includes('ya inscrito') || errorMessage.includes('duplicad') && errorMessage.includes('inscripcion')) {
                        Swal.fire({
                            title: "Inscripción duplicada",
                            text: "Este lead ya está inscrito en este curso",
                            icon: "warning"
                        });
                        return;
                    }
                }

                // Manejar error de email duplicado (solo para nuevo lead)
                if (this.tipoParticipante === 'nuevo') {
                    // Verificar por mensaje de error (más robusta)
                    const errorMessage = error.response?.data?.message?.toLowerCase() || error.message.toLowerCase();
                    if (errorMessage.includes('email') &&
                        (errorMessage.includes('duplicado') ||
                            errorMessage.includes('ya existe') ||
                            errorMessage.includes('duplicate') ||
                            errorMessage.includes('already exists'))) {

                        Swal.fire({
                            title: "Email duplicado",
                            text: "El correo electrónico ya está registrado en el sistema. Puedes usar la opción 'Lead existente' para buscarlo.",
                            icon: "warning"
                        });
                        return;
                    }
                }

                // Manejar otros errores
                Swal.fire({
                    title: "Error",
                    text: "Error al guardar el participante: " + (error.response?.data?.message || error.message),
                    icon: "error",
                });
            } finally {
                this.guardando = false;
            }
        }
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

const appCalerCursosDetallesModal = new Vue({
    el: '#caler-cursos-detalles-modal',
    data: {
        cursoSeleccionadoDetalles: null,
        inscripciones: [],
        cargandoInscripciones: false,
        leadsPrincipales: [],
        expandedGrupos: {}
    },
    computed: {
        // Computed properties para evitar el operador ?. en la plantilla
        nombreCurso: function () {
            return this.cursoSeleccionadoDetalles ? this.cursoSeleccionadoDetalles.NOMBRE_CURSO : '';
        },
        modalidad: function () {
            return this.cursoSeleccionadoDetalles ? this.cursoSeleccionadoDetalles.MODALIDAD : '';
        },
        horario: function () {
            return this.cursoSeleccionadoDetalles && this.cursoSeleccionadoDetalles.HORARIO_DETALLE
                ? this.cursoSeleccionadoDetalles.HORARIO_DETALLE
                : 'Sin horario';
        },
        periodo: function () {
            return this.cursoSeleccionadoDetalles ? this.cursoSeleccionadoDetalles.PERIODO : '';
        },
        estatus: function () {
            return this.cursoSeleccionadoDetalles ? this.cursoSeleccionadoDetalles.ESTATUS : '';
        },

        // En appCalerCursosDetallesModal
        inscripcionesFiltradas: function () {
            const grupos = {};

            this.inscripciones.forEach(inscripcion => {
                const idInscripcion = inscripcion.ID;
                const idLeadPrincipal = inscripcion.ID_LEAD;
                const leadParticipa = inscripcion.LEAD_PARTICIPA ?? false;
                const participantes = inscripcion.PARTICIPANTES || [];

                // Filtrar participantes que sean diferentes al lead principal
                const participantesAdicionales = participantes.filter(p => p.ID !== idLeadPrincipal);
                const tieneParticipantesAdicionales = participantesAdicionales.length > 0;

                // Determinar tipo
                if (leadParticipa && tieneParticipantesAdicionales) {
                    // Grupo con lead + otros
                    grupos[idInscripcion] = {
                        tipo: 'grupal',
                        seguimiento: idInscripcion,
                        leadPrincipal: {
                            ...inscripcion,
                            ID_INSCRIPCON: idInscripcion
                        },
                        inscritos: participantesAdicionales,
                        leadInscrito: true,
                        expanded: false,
                        esLeadPrincipal: true,
                        mostrarAgregarParticipante: true
                    };
                } else if (!leadParticipa && tieneParticipantesAdicionales) {
                    // Lead NO participa pero hay otros
                    grupos[idInscripcion] = {
                        tipo: 'grupal_sin_lead',
                        seguimiento: idInscripcion,
                        leadPrincipal: inscripcion,
                        inscritos: participantesAdicionales,
                        leadInscrito: false,
                        expanded: false,
                        esLeadPrincipal: true,
                        mostrarAgregarParticipante: true
                    };
                } else if (leadParticipa && !tieneParticipantesAdicionales) {
                    // Individual
                    grupos[idInscripcion] = {
                        tipo: 'individual',
                        leadPrincipal: inscripcion,
                        inscritos: [],
                        leadInscrito: true,
                        expanded: false,
                        esLeadPrincipal: true,
                        mostrarAgregarParticipante: false // No mostrar para individuales
                    };
                } else {
                    // Lead NO participa y NO tiene otros: solo seguimiento
                    grupos[idInscripcion] = {
                        tipo: 'seguimiento',
                        leadPrincipal: inscripcion,
                        inscritos: [],
                        leadInscrito: false,
                        expanded: false,
                        esLeadPrincipal: true,
                        mostrarAgregarParticipante: false // No mostrar para seguimiento sin participantes
                    };
                }
            });

            // Convertir a array
            return Object.values(grupos);
        },

        totalParticipantesReales: function () {
            let total = 0;

            this.inscripcionesFiltradas.forEach(grupo => {
                // Sumar lead principal si está inscrito
                if (grupo.leadInscrito) {
                    total += 1;
                }

                // Sumar participantes adicionales
                total += grupo.inscritos.length;
            });

            return total;
        },

        totalGrupos: function () {
            return this.inscripcionesFiltradas.length;
        },

        cupoMinimo: 6, // o dinámico si lo obtienes del curso
    },
    methods: {
        abrirModal: async function (curso) {
            this.cursoSeleccionadoDetalles = curso;
            this.cargandoInscripciones = true;

            try {
                const idFecha = curso.ID_FECHA || curso.ID;
                const response = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${idFecha}/inscripciones`);

                this.inscripciones = response.data.data.inscripciones || [];
                this.leadsPrincipales = [];
                this.expandedGrupos = {};
                this.$forceUpdate();

                $('#caler-cursos-detalles-modal').modal('show');
            } catch (error) {
                console.error('❌ Error al cargar inscripciones:', error);
                Swal.fire({
                    title: "Error",
                    text: "No se pudieron cargar las inscripciones del curso",
                    icon: "error"
                });
            } finally {
                this.cargandoInscripciones = false;
            }
        },

        eliminarParticipante: async function (leadPrincipal) {
            // El leadPrincipal viene del grupo, y el grupo tiene "seguimiento" que es el ID de la inscripción
            // Para grupos, usar grupo.seguimiento
            // Para individuales, usar leadPrincipal.ID (que ya es el ID de la inscripción)

            let idInscripcion = null;

            // Buscar el grupo al que pertenece este lead principal
            const grupo = this.inscripcionesFiltradas.find(g =>
                g.leadPrincipal.ID === leadPrincipal.ID
            );

            if (grupo) {
                if (grupo.seguimiento) {
                    idInscripcion = grupo.seguimiento;
                } else if (grupo.leadPrincipal && grupo.leadPrincipal.ID) {
                    // Para individuales, el ID ya es el de la inscripción
                    idInscripcion = grupo.leadPrincipal.ID;
                }
            }

            if (!idInscripcion) {
                console.error('No se pudo obtener el ID de inscripción para:', leadPrincipal);
                Swal.fire({
                    title: "Error",
                    text: "No se pudo identificar la inscripción",
                    icon: "error"
                });
                return;
            }

            const result = await Swal.fire({
                title: "¿Eliminar como participante?",
                html: `¿Estás seguro de que deseas eliminar a <strong>${leadPrincipal.NOMBRE}</strong> como participante?<br>
        <small class="text-muted">Se eliminará como participante pero mantendrá el seguimiento si hay otros participantes</small>`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#d33"
            });

            if (result.isConfirmed) {
                try {
                    const response = await axios.patch(
                        `${GLOBAL_APISERVER}/private/caler/inscripciones/${idInscripcion}/lead-principal`
                    );

                    // Actualizar contadores en la vista principal
                    await appCalerCursos.getCursos();

                    // Recargar inscripciones para actualizar la vista
                    await this.recargarInscripciones();

                    Swal.fire({
                        title: "¡Eliminado!",
                        text: response.data.message || "Lead principal eliminado como participante",
                        icon: "success",
                        timer: 3000
                    });

                } catch (error) {
                    console.error('Error al eliminar lead principal:', error);
                    console.error('Detalles del error:', error.response?.data);

                    let mensajeError = "No se pudo eliminar el lead principal";

                    if (error.response?.data?.message) {
                        mensajeError = error.response.data.message;
                    } else if (error.message) {
                        mensajeError = error.message;
                    }

                    Swal.fire({
                        title: "Error",
                        text: mensajeError,
                        icon: "error"
                    });
                }
            }
        },

        eliminarInscrito: async function (inscrito) {
            const result = await Swal.fire({
                title: "¿Eliminar participante?",
                html: `¿Estás seguro de que deseas eliminar a <strong>${inscrito.NOMBRE}</strong> de este grupo?<br>
        <small class="text-muted">El lead se mantendrá en el sistema, solo se eliminará de este curso</small>`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#d33"
            });

            if (result.isConfirmed) {
                try {
                    // Verificar que tenemos el ID correcto de la tabla de participantes
                    if (!inscrito.ID_PARTICIPANTE_TABLA) {
                        throw new Error("No se encontró el ID del registro de participantes");
                    }

                    const idParticipanteTabla = inscrito.ID_PARTICIPANTE_TABLA;
                    await axios.patch(`${GLOBAL_APISERVER}/private/caler/participantes/${idParticipanteTabla}`);

                    // Actualizar contadores en la vista principal
                    await appCalerCursos.getCursos();

                    // Recargar inscripciones para actualizar la vista
                    await this.recargarInscripciones();

                    Swal.fire({
                        title: "¡Eliminado!",
                        text: "El participante ha sido eliminado correctamente",
                        icon: "success",
                        timer: 3000
                    });

                } catch (error) {
                    console.error('Error al eliminar participante:', error);
                    Swal.fire({
                        title: "Error",
                        text: "No se pudo eliminar el participante: " + error.message,
                        icon: "error"
                    });
                }
            }
        },

        cambiarEstadoCotizacion: async function (event, leadPrincipal) {
            // Verificar que sea un lead principal (tiene ID de inscripción)
            if (!leadPrincipal || !leadPrincipal.ID) {
                console.error('No es un lead principal válido:', leadPrincipal);
                event.target.value = 'En proceso';
                return;
            }

            const nuevoEstado = event.target.value;
            const estadoAnterior = leadPrincipal.COTIZACION || 'En proceso';

            if (nuevoEstado === estadoAnterior) return;

            const { isConfirmed } = await Swal.fire({
                icon: "question",
                title: "¿Estás seguro?",
                text: `¿Deseas actualizar el estado de cotización para "${leadPrincipal.NOMBRE}" a "${nuevoEstado}"?`,
                showCancelButton: true,
                confirmButtonText: "Sí, actualizar",
                cancelButtonText: "Cancelar"
            });

            if (!isConfirmed) {
                event.target.value = estadoAnterior;
                return;
            }

            try {
                // Actualizar en la tabla TBL_CUSTOM_CALER_INSCRIPCIONES
                // El ID que tenemos (leadPrincipal.ID) es el ID de la inscripción
                await axios.put(`${GLOBAL_APISERVER}/private/caler/actualizar_estado_inscripcion`, {
                    ID_INSCRIPCION: leadPrincipal.ID,
                    ESTADO: nuevoEstado
                });

                // Actualizar en el array de inscripciones
                const index = this.inscripciones.findIndex(i => i.ID === leadPrincipal.ID);
                if (index !== -1) {
                    this.inscripciones[index] = {
                        ...this.inscripciones[index],
                        COTIZACION: nuevoEstado
                    };
                    // Forzar reactividad
                    this.inscripciones = [...this.inscripciones];
                }

                // También actualizar en la vista de grupos
                const grupoIndex = this.inscripcionesFiltradas.findIndex(g =>
                    g.leadPrincipal && g.leadPrincipal.ID === leadPrincipal.ID
                );

                if (grupoIndex !== -1) {
                    this.inscripcionesFiltradas[grupoIndex].leadPrincipal.COTIZACION = nuevoEstado;
                    this.$forceUpdate();
                }

                Swal.fire({
                    title: "¡Actualizado!",
                    text: "Estado de cotización actualizado",
                    icon: "success",
                    timer: 2000
                });
            } catch (error) {
                console.error('Error al actualizar estado:', error);
                event.target.value = estadoAnterior;
                Swal.fire({
                    title: "Error",
                    text: "No se pudo actualizar el estado de cotización",
                    icon: "error"
                });
            }
        },

        cotizarInscripcion: async function (lead) {
            // Verificar que sea un lead principal
            if (!lead || (!lead.ID_LEAD && !lead.ID)) {
                Swal.fire({
                    title: "Error",
                    text: "No se puede generar cotización para este participante",
                    icon: "error"
                });
                return;
            }

            // Obtener información del curso
            const idCurso = this.cursoSeleccionadoDetalles && this.cursoSeleccionadoDetalles.ID_CURSO;
            const idFecha = this.cursoSeleccionadoDetalles && this.cursoSeleccionadoDetalles.ID_FECHA;

            // Determinar el ID del lead
            const leadId = lead.ID_LEAD || lead.ID;

            // NUEVO MÉTODO: Contar desde this.inscripcionesFiltradas
            let numeroParticipantes = 0;

            // Buscar el grupo al que pertenece este lead
            const grupo = this.inscripcionesFiltradas.find(g =>
                g.leadPrincipal && g.leadPrincipal.ID === lead.ID
            );

            if (grupo) {
                // Si es un grupo (grupal o grupal_sin_lead)
                if (grupo.tipo === 'grupal' || grupo.tipo === 'grupal_sin_lead') {
                    // Contar: lead principal (si está inscrito) + todos los participantes adicionales
                    numeroParticipantes = grupo.inscritos.length; // Participantes adicionales

                    // Si el lead principal está inscrito, sumar 1
                    if (grupo.leadInscrito) {
                        numeroParticipantes += 1;
                    }
                }
                // Si es individual
                else if (grupo.tipo === 'individual') {
                    numeroParticipantes = 1;
                }
                // Si es solo seguimiento (lead no inscrito y sin participantes)
                else if (grupo.tipo === 'seguimiento') {
                    numeroParticipantes = 0; // No hay participantes inscritos
                }
            } else {
                // Si no se encontró en los grupos, asumir individual
                numeroParticipantes = 1;
            }

            // Asegurar que sea al menos 1 (si hay al menos un participante inscrito)
            numeroParticipantes = Math.max(1, numeroParticipantes);

            // Construir URL
            let url = `./?view=caler-cotizaciones&menu=caler-cotizaciones&id=${leadId}`;
            url += `&participantes=${numeroParticipantes}`;

            // Si tiene inscripción, agregar el ID (el ID del lead es el ID de la inscripción)
            if (lead.ID) {
                url += `&id_inscripcion=${lead.ID}`;
            }

            // Si es parte de un grupo, agregar el seguimiento (ID de la inscripción)
            if (grupo && (grupo.tipo === 'grupal' || grupo.tipo === 'grupal_sin_lead')) {
                url += `&seguimiento=${grupo.seguimiento || grupo.leadPrincipal.ID}`;
            }

            // Información del curso
            if (idCurso) {
                url += `&id_curso=${idCurso}`;
            }
            if (idFecha) {
                url += `&id_fecha=${idFecha}`;
            }

            // Nombre del lead
            if (lead.NOMBRE) {
                url += `&nombre=${encodeURIComponent(lead.NOMBRE)}`;
            }

            // Tipo de grupo para el cotizador
            if (grupo) {
                if (grupo.tipo === 'grupal') {
                    url += `&tipo_grupo=con_lead`;
                } else if (grupo.tipo === 'grupal_sin_lead') {
                    url += `&tipo_grupo=sin_lead`;
                } else if (grupo.tipo === 'individual') {
                    url += `&tipo_grupo=individual`;
                }

                // Número de participantes adicionales
                url += `&participantes_adicionales=${grupo.inscritos.length}`;
            }

            // Redirigir
            window.location.href = url;
        },

        getColorFondoEstatus: function (estatus) {
            switch (estatus) {
                case 'Próximo': return '#e8f5e9'; // Verde claro
                case 'Activo': return '#fff3e0'; // Naranja claro
                case 'Vencido': return '#ffebee'; // Rojo claro
                default: return '#6c757d'; // Gris para estado no definido
            }
        },

        getColorTextoEstatus: function (estatus) {
            switch (estatus) {
                case 'Próximo': return '#2e7d32'; // Verde oscuro
                case 'Activo': return '#ef6c00'; // Naranja oscuro
                case 'Vencido': return '#c62828'; // Rojo oscuro
                default: return '#6c757d'; // Gris para estado no definido
            }
        },

        toggleExpand: function (grupo) {
            if (grupo.tipo === 'grupal' || grupo.tipo === 'grupal_sin_lead') {
                const key = grupo.seguimiento || grupo.leadPrincipal.ID;

                // Usar $set para reactividad
                this.$set(this.expandedGrupos, key, !this.expandedGrupos[key]);

                // Forzar actualización de la vista
                this.$nextTick(() => {
                    // Si necesitas algún ajuste de UI después de expandir
                });
            }
        },

        abrirEditarInscrito: function (inscrito) {
            // Agregar información adicional si es necesario
            const inscritoConInfo = {
                ...inscrito,
                esLeadPrincipal: false, // Por defecto no es lead principal
                leadPrincipalId: this.getLeadPrincipalIdForParticipant(inscrito) // Método para obtener ID del lead principal
            };

            appEditarInscritoModal.abrirModal(inscritoConInfo);
        },

        // Método auxiliar para encontrar el lead principal del grupo
        getLeadPrincipalIdForParticipant: function (participante) {
            // Buscar en los grupos para encontrar a qué grupo pertenece
            for (const grupo of this.inscripcionesFiltradas) {
                if (grupo.tipo === 'grupal' || grupo.tipo === 'grupal_sin_lead') {
                    // Verificar si es el lead principal
                    if (grupo.leadPrincipal.ID === participante.ID) {
                        return grupo.leadPrincipal.ID;
                    }
                    // Verificar si está en los inscritos
                    if (grupo.inscritos.some(p => p.ID === participante.ID)) {
                        return grupo.leadPrincipal.ID;
                    }
                }
            }
            return null;
        },

        abrirAgregarParticipanteGrupo: function (grupo) {
            // Asegurarnos de que tenemos el ID de inscripción
            // Para grupos, el ID de inscripción está en grupo.seguimiento O grupo.leadPrincipal.ID
            const idInscripcion = grupo.seguimiento || grupo.leadPrincipal.ID;

            // Crear un objeto con la información necesaria
            const grupoConInscripcion = {
                ...grupo,
                idInscripcion: idInscripcion  // Agregar el ID de inscripción explícitamente
            };

            appAgregarParticipanteModal.abrirModal(grupoConInscripcion, this.cursoSeleccionadoDetalles);
        },

        // Método para recargar inscripciones
        recargarInscripciones: async function () {
            if (!this.cursoSeleccionadoDetalles) return;

            try {
                const idFecha = this.cursoSeleccionadoDetalles.ID_FECHA || this.cursoSeleccionadoDetalles.ID;
                const response = await axios.get(`${GLOBAL_APISERVER}/private/caler/cursos/${idFecha}/inscripciones`);

                this.inscripciones = response.data.data.inscripciones || [];
                this.leadsPrincipales = []; // Ya no se necesita con la nueva estructura

                this.$forceUpdate();
            } catch (error) {
                console.error('Error al recargar inscripciones:', error);
            }
        },
    },
    mounted: function () {
        // Asegurar que jQuery esté disponible
        if (typeof jQuery !== 'undefined') {
            // Reiniciar wizard si existe
            if (typeof $.fn.wizard !== 'undefined') {
                try {
                    $('[data-wizard]').each(function () {
                        var $wizard = $(this);
                        // Verificar si ya está inicializado
                        if ($.data($wizard[0], 'wizard')) {
                            $wizard.wizard('destroy');
                        }
                        $wizard.wizard();
                    });
                } catch (e) {
                    console.warn('Error inicializando wizard:', e);
                }
            }
        }
    },
});

// Componente Vue para editar inscrito
const appEditarInscritoModal = new Vue({
    el: '#modal-editar-inscrito',
    data: {
        inscrito: null,
        formulario: {
            NOMBRE: '',
            EMAIL: '',
            TELEFONO: '',
            EMPRESA: '',
            FECHA_ULTIMO_CONTACTO: '',
            FECHA_PROXIMO_CONTACTO: ''
        },
        guardando: false
    },
    methods: {
        abrirModal: function (inscrito) {
            this.inscrito = inscrito;

            const hoy = new Date().toISOString().split('T')[0];
            const proximoContacto = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];

            this.formulario = {
                NOMBRE: inscrito.NOMBRE || '',
                EMAIL: inscrito.EMAIL || '',
                TELEFONO: inscrito.TELEFONO || '',
                FECHA_ULTIMO_CONTACTO: inscrito.FECHA_ULTIMO_CONTACTO || hoy,
                FECHA_PROXIMO_CONTACTO: inscrito.FECHA_PROXIMO_CONTACTO || proximoContacto
            };

            this.inscrito.esLeadPrincipal = (inscrito.ID === inscrito.leadPrincipalId) ||
                (inscrito.ES_LEAD === 1) ||
                false;

            this.emailOriginal = inscrito.EMAIL || '';

            $('#modal-editar-inscrito').modal('show');
        },

        // En appEditarInscritoModal
        guardarEdicion: async function () {
            if (!this.inscrito || !this.inscrito.ID) {
                Swal.fire({
                    title: "Error",
                    text: "No se puede editar este participante",
                    icon: "error"
                });
                return;
            }

            // Validaciones básicas
            if (!this.formulario.NOMBRE || !this.formulario.NOMBRE.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El nombre es obligatorio",
                    icon: "warning"
                });
                return;
            }

            if (!this.formulario.EMAIL || !this.formulario.EMAIL.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El email es obligatorio",
                    icon: "warning"
                });
                return;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(this.formulario.EMAIL)) {
                Swal.fire({
                    title: "Email inválido",
                    text: "Por favor ingresa un email válido",
                    icon: "warning"
                });
                return;
            }

            if (!this.formulario.TELEFONO || !this.formulario.TELEFONO.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El teléfono es obligatorio",
                    icon: "warning"
                });
                return;
            }

            const telefonoLimpio = this.formulario.TELEFONO.replace(/\D/g, '');
            if (telefonoLimpio.length < 10) {
                Swal.fire({
                    title: "Teléfono inválido",
                    text: "El teléfono debe contener al menos 10 dígitos",
                    icon: "warning"
                });
                return;
            }

            // Validar fechas
            if (this.formulario.FECHA_ULTIMO_CONTACTO && this.formulario.FECHA_PROXIMO_CONTACTO) {
                const fechaUltimo = new Date(this.formulario.FECHA_ULTIMO_CONTACTO);
                const fechaProximo = new Date(this.formulario.FECHA_PROXIMO_CONTACTO);

                if (fechaProximo < fechaUltimo) {
                    Swal.fire({
                        title: "Fechas inválidas",
                        text: "La fecha de próximo contacto no puede ser anterior a la fecha de último contacto",
                        icon: "warning"
                    });
                    return;
                }
            }

            this.guardando = true;

            try {
                const response = await axios.put(
                    `${GLOBAL_APISERVER}/private/caler/inscripciones/${this.inscrito.ID_PARTICIPANTE_TABLA}`,
                    this.formulario
                );

                if (response.data.response === 'success') {
                    // Éxito
                    await appCalerCursosDetallesModal.recargarInscripciones();
                    this.emailOriginal = this.formulario.EMAIL;

                    Swal.fire({
                        title: "¡Actualizado!",
                        html: `Información de <strong>${this.formulario.NOMBRE}</strong> actualizada correctamente`,
                        icon: "success",
                        timer: 2000
                    });

                    $('#modal-editar-inscrito').modal('hide');
                    this.limpiarFormulario();
                } else {
                    throw new Error(response.data.message || "Error desconocido");
                }

            } catch (error) {
                console.error('Error al actualizar inscrito:', error);

                // Manejar error 409 (Email duplicado)
                if (error.response && error.response.status === 409) {
                    Swal.fire({
                        title: "Email duplicado",
                        html: `El email <strong>${this.formulario.EMAIL}</strong> ya está registrado en el sistema.<br>
                <small>Por favor usa un email diferente.</small>`,
                        icon: "warning",
                        confirmButtonText: "Entendido"
                    });

                    this.formulario.EMAIL = this.emailOriginal;
                }
                // Error 400 (Validación)
                else if (error.response && error.response.status === 400) {
                    Swal.fire({
                        title: "Error de validación",
                        text: error.response.data.message || "Datos inválidos",
                        icon: "warning"
                    });
                }
                // Error 404 (No encontrado)
                else if (error.response && error.response.status === 404) {
                    Swal.fire({
                        title: "No encontrado",
                        text: "El participante ya no existe en el sistema",
                        icon: "error"
                    });

                    await appCalerCursosDetallesModal.recargarInscripciones();
                    $('#modal-editar-inscrito').modal('hide');
                }
                // Error 500 (Servidor)
                else if (error.response && error.response.status === 500) {
                    const errorMessage = error.response.data.message || "";

                    // Detectar error de duplicado en mensaje de MySQL
                    if (errorMessage.includes('Duplicate entry') || errorMessage.includes('EMAIL')) {
                        Swal.fire({
                            title: "Email duplicado",
                            html: `El email <strong>${this.formulario.EMAIL}</strong> ya está registrado en el sistema.`,
                            icon: "warning",
                            confirmButtonText: "Entendido"
                        });

                        this.formulario.EMAIL = this.emailOriginal;
                    } else {
                        Swal.fire({
                            title: "Error del servidor",
                            text: "Ocurrió un error interno. Por favor intenta nuevamente.",
                            icon: "error"
                        });
                    }
                }
                // Otros errores
                else {
                    Swal.fire({
                        title: "Error",
                        text: error.response?.data?.message || error.message || "Error desconocido",
                        icon: "error"
                    });
                }
            } finally {
                this.guardando = false;
            }
        },

        limpiarFormulario: function () {
            this.inscrito = null;
            this.formulario = {
                NOMBRE: '',
                EMAIL: '',
                TELEFONO: '',
                EMPRESA: '',
                FECHA_ULTIMO_CONTACTO: '',
                FECHA_PROXIMO_CONTACTO: ''
            };
        }
    }
});

// Componente Vue para agregar participante a grupo
const appAgregarParticipanteModal = new Vue({
    el: '#modal-agregar-participante-grupo',
    data: {
        grupo: null,
        curso: null,
        formulario: {
            NOMBRE: '',
            EMAIL: '',
            TELEFONO: '',
            FECHA_ULTIMO_CONTACTO: '',
            FECHA_PROXIMO_CONTACTO: ''
        },
        guardando: false
    },
    methods: {
        abrirModal: function (grupo, curso) {
            this.grupo = grupo;
            this.curso = curso;

            const hoy = new Date().toISOString().split('T')[0];
            const proximoContacto = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];

            this.formulario = {
                NOMBRE: '',
                EMAIL: '',
                TELEFONO: '',
                FECHA_ULTIMO_CONTACTO: hoy,
                FECHA_PROXIMO_CONTACTO: proximoContacto
            };

            $('#modal-agregar-participante-grupo').modal('show');
        },

        agregarParticipante: async function () {
            if (!this.grupo || !this.curso) {
                Swal.fire({
                    title: "Error",
                    text: "Datos incompletos. Recargue la página e intente nuevamente.",
                    icon: "error"
                });
                return;
            }

            // Validaciones básicas
            if (!this.formulario.NOMBRE || !this.formulario.NOMBRE.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El nombre es obligatorio",
                    icon: "warning"
                });
                return;
            }

            if (!this.formulario.EMAIL || !this.formulario.EMAIL.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El email es obligatorio",
                    icon: "warning"
                });
                return;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(this.formulario.EMAIL)) {
                Swal.fire({
                    title: "Email inválido",
                    text: "Por favor ingresa un email válido",
                    icon: "warning"
                });
                return;
            }

            if (!this.formulario.TELEFONO || !this.formulario.TELEFONO.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El teléfono es obligatorio",
                    icon: "warning"
                });
                return;
            }

            const telefonoLimpio = this.formulario.TELEFONO.replace(/\D/g, '');
            if (telefonoLimpio.length < 10) {
                Swal.fire({
                    title: "Teléfono inválido",
                    text: "El teléfono debe contener al menos 10 dígitos",
                    icon: "warning"
                });
                return;
            }

            // Validar fechas
            if (this.formulario.FECHA_ULTIMO_CONTACTO && this.formulario.FECHA_PROXIMO_CONTACTO) {
                const fechaUltimo = new Date(this.formulario.FECHA_ULTIMO_CONTACTO);
                const fechaProximo = new Date(this.formulario.FECHA_PROXIMO_CONTACTO);

                if (fechaProximo < fechaUltimo) {
                    Swal.fire({
                        title: "Fechas inválidas",
                        text: "La fecha de próximo contacto no puede ser anterior a la fecha de último contacto",
                        icon: "warning"
                    });
                    return;
                }
            }

            this.guardando = true;

            try {
                const idFecha = this.curso.ID_FECHA || this.curso.ID;

                // OBTENER EL ID DE INSCRIPCIÓN DEL GRUPO CORRECTAMENTE
                let inscripcionId = null;

                // Opción 1: Si el grupo ya tiene idInscripcion (lo pasamos desde el modal detalles)
                if (this.grupo.idInscripcion) {
                    inscripcionId = this.grupo.idInscripcion;
                }
                // Opción 2: Si el grupo tiene seguimiento
                else if (this.grupo.seguimiento) {
                    inscripcionId = this.grupo.seguimiento;
                }
                // Opción 3: Si no, usar el ID del lead principal (pero esto puede ser incorrecto)
                else if (this.grupo.leadPrincipal && this.grupo.leadPrincipal.ID) {
                    // Buscar la inscripción real del lead principal
                    try {
                        const verificarResponse = await axios.get(
                            `${GLOBAL_APISERVER}/private/caler/inscripciones/verificar/${this.grupo.leadPrincipal.ID}/${idFecha}`
                        );

                        if (verificarResponse.data.existe_inscripcion) {
                            inscripcionId = verificarResponse.data.inscripcion_id;
                        } else {
                            throw new Error('No se encontró inscripción para este lead principal');
                        }
                    } catch (error) {
                        console.error('Error buscando inscripción:', error);
                        throw new Error('No se pudo encontrar la inscripción del grupo: ' + error.message);
                    }
                }

                if (!inscripcionId) {
                    throw new Error('No se pudo determinar la inscripción del grupo');
                }

                // Obtener empresa del lead principal
                let empresaLeadPrincipal = '';
                if (this.grupo.leadPrincipal && this.grupo.leadPrincipal.EMPRESA) {
                    empresaLeadPrincipal = this.grupo.leadPrincipal.EMPRESA;
                }

                // 1. CREAR O BUSCAR EL LEAD
                let nuevoLeadId = null;

                try {
                    const leadData = {
                        NOMBRE: this.formulario.NOMBRE.trim(),
                        EMAIL: this.formulario.EMAIL.trim(),
                        TELEFONO: telefonoLimpio,
                        EMPRESA: empresaLeadPrincipal,
                        ES_LEAD: 0,
                        FECHA_ULTIMO_CONTACTO: this.formulario.FECHA_ULTIMO_CONTACTO || new Date().toISOString().split('T')[0],
                        FECHA_PROXIMO_CONTACTO: this.formulario.FECHA_PROXIMO_CONTACTO || new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0]
                    };

                    const leadResponse = await axios.post(
                        `${GLOBAL_APISERVER}/private/caler/leads`,
                        leadData
                    );

                    if (leadResponse.data.response === 'success' && leadResponse.data.lead_id) {
                        nuevoLeadId = leadResponse.data.lead_id;
                    } else {
                        throw new Error(leadResponse.data.message || 'Error al crear lead');
                    }

                } catch (leadError) {
                    console.error('Error al crear lead:', leadError);

                    // Si es error 409, buscar lead existente
                    if (leadError.response && leadError.response.status === 409) {
                        try {
                            const buscarResponse = await axios.get(
                                `${GLOBAL_APISERVER}/private/caler/leads/buscar?q=${encodeURIComponent(this.formulario.EMAIL)}`
                            );

                            if (buscarResponse.data.data && buscarResponse.data.data.length > 0) {
                                const leadExistente = buscarResponse.data.data[0];
                                nuevoLeadId = leadExistente.ID;

                                // Verificar que no esté ya en ESTA inscripción
                                const verificarEnEstaInscripcion = await axios.get(
                                    `${GLOBAL_APISERVER}/private/caler/inscripciones/verificar/${nuevoLeadId}/${idFecha}`
                                );

                                if (verificarEnEstaInscripcion.data.existe_inscripcion) {
                                    // Verificar si está en ESTA MISMA inscripción
                                    // Necesitamos verificar si está en esta inscripción específica
                                    // Esto requiere un nuevo endpoint o lógica adicional
                                    console.warn('Lead ya inscrito en este curso, pero no sabemos si en este grupo específico');
                                }
                            }
                        } catch (buscarError) {
                            console.error('Error buscando lead:', buscarError);
                            throw leadError; // Re-lanzar error original
                        }
                    } else {
                        throw leadError;
                    }
                }

                if (!nuevoLeadId) {
                    throw new Error('No se pudo obtener el ID del lead');
                }

                // 2. VERIFICAR QUE EL LEAD NO ESTÉ YA EN ESTA INSCRIPCIÓN ESPECÍFICA
                try {
                    // Necesitamos verificar en la tabla de participantes si ya está en esta inscripción
                    // Podemos hacer una consulta directa o crear un endpoint
                    const verificarEnGrupoResponse = await axios.get(
                        `${GLOBAL_APISERVER}/private/caler/inscripciones/${inscripcionId}/verificar-participante/${nuevoLeadId}`
                    );

                    if (verificarEnGrupoResponse.data.ya_agregado) {
                        Swal.fire({
                            title: "Participante ya en grupo",
                            html: `El participante ya está en este grupo específico.`,
                            icon: "warning"
                        });
                        this.guardando = false;
                        return;
                    }
                } catch (verificarError) {
                }

                // 3. AGREGAR PARTICIPANTE A LA INSCRIPCIÓN ESPECÍFICA
                try {
                    const agregarParticipanteResponse = await axios.post(
                        `${GLOBAL_APISERVER}/private/caler/inscripciones/${inscripcionId}/participantes`,
                        {
                            ID_PARTICIPANTE: nuevoLeadId
                        }
                    );

                    if (agregarParticipanteResponse.data.response === 'success') {
                        await appCalerCursosDetallesModal.recargarInscripciones();
                        await appCalerCursos.getCursos();

                        $('#modal-agregar-participante-grupo').modal('hide');

                        Swal.fire({
                            title: "¡Éxito!",
                            html: `Participante <strong>${this.formulario.NOMBRE}</strong> agregado correctamente al grupo de <strong>${this.grupo.leadPrincipal.NOMBRE}</strong>.`,
                            icon: "success",
                            timer: 3000,
                            showConfirmButton: true
                        });

                        this.limpiarFormulario();

                    } else {
                        throw new Error(agregarParticipanteResponse.data.message || 'Error al agregar participante');
                    }

                } catch (agregarError) {
                    console.error('Error al agregar participante:', agregarError);

                    // Si es error 400 y dice "ya está agregado", es porque sí está en este grupo
                    if (agregarError.response && agregarError.response.status === 400 &&
                        agregarError.response.data.message &&
                        agregarError.response.data.message.includes('ya está agregado')) {

                        Swal.fire({
                            title: "Participante ya en grupo",
                            html: `El participante ya está en este grupo.`,
                            icon: "warning"
                        });

                    } else {
                        // Otro error
                        Swal.fire({
                            title: "Error",
                            html: `No se pudo agregar al participante: ${agregarError.response?.data?.message || agregarError.message}`,
                            icon: "error"
                        });
                    }

                    // Recargar vista de todos modos
                    await appCalerCursosDetallesModal.recargarInscripciones();
                    await appCalerCursos.getCursos();
                }

            } catch (error) {
                console.error('Error general:', error);

                Swal.fire({
                    title: "Error",
                    html: `Error: ${error.response?.data?.message || error.message || 'Error desconocido'}`,
                    icon: "error"
                });

            } finally {
                this.guardando = false;
            }
        },

        limpiarFormulario: function () {
            this.grupo = null;
            this.curso = null;
            this.formulario = {
                NOMBRE: '',
                EMAIL: '',
                TELEFONO: '',
                FECHA_ULTIMO_CONTACTO: '',
                FECHA_PROXIMO_CONTACTO: ''
            };
        }
    }
});