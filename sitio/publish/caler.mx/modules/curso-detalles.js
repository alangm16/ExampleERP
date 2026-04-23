axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['sesion'] = global_sesion;

let appinscripciones = new Vue(
    {
        el: '#appinscripciones',
        data:
        {
            curso_detalles: null,
            horarios_por_tipo: [],
            horario_tipo: 'Regular',
            cargando_horarios: false,
            coursesVisible: true,
            horario_seleccionado: null,
            courses: [],
            tipos_disponibles:
            {
                Regular: false,
                Sabatino: false,
                Corto: false
            },
            loading: true,
            loading_submit: false,
            curso_id: null,
            modal_visible: false,
            modal_info_visible: false, // Modal informativo previo
            modal_formulario: false, // Modal de formulario de cotización
            scroll_modal: 0,
            tipo_registro: 'empresa',
            archivo_individual_nombre: '',
            form_individual:
            {
                nombre_completo: '',
                correo: '',
                telefono: '',
                curso_id: '',
                organizacion: '',
                puesto: '',
                experiencia: '',
                requisitos: ''
            },
            form_empresa:
            {
                nombre_empresa: '',
                contacto_principal: {  // NUEVA ESTRUCTURA
                    nombre: '',
                    correo: '',
                    telefono: '',
                    participara: true  // Por defecto SÍ participa
                },
                participantes: []
            },
            // Formulario de cotización
            form: {
                nombre: "",
                email: "",
                telefono: "",
                empresa: "",
                modalidad: "",
                participantes: 1,
                nombre_curso: "",
                pago_anticipado: "",
                tipo_cliente: "Ambos",
                id_curso: "",
                id_fecha: ""
            },
            errores: {
                telefono: ''
            },
            fechas_disponibles: []
        },

        mounted: async function () {
            this.coursesVisible = true;
            this.obtener_curso_id_de_url();
            if (this.curso_id) {
                await this.cargar_detalles_curso();
            }
            else {
                console.error('No se encontró ID del curso en la URL');
            }
        },

        computed:
        {
            horarios_filtrados() {
                if (this.horario_tipo === 'Personalizado') return [];
                return this.horarios_por_tipo || [];
            },

            // Obtener la modalidad del primer horario del tipo seleccionado
            modalidad_actual() {
                if (this.horarios_filtrados.length > 0) {
                    return this.horarios_filtrados[0].MODALIDAD;
                }
                return this.curso_detalles?.MODALIDAD || '---';
            },

            // Obtener las horas del primer horario del tipo seleccionado
            horas_actuales() {
                if (this.horarios_filtrados.length > 0) {
                    return this.horarios_filtrados[0].DURACION_HORAS || this.curso_detalles?.DURACION_HORAS;
                }
                return this.curso_detalles?.DURACION_HORAS || '---';
            }
        },



        methods:
        {
            // Método para abrir el modal de inscripción
            abrirModalInscripcion: async function (horario) {
                this.horario_seleccionado = horario;
                this.modal_visible = true;
                this.tipo_registro = 'individual'; // Por defecto
                this.resetear_formularios();

                // Si el usuario está logueado, pre-llenar sus datos DIRECTAMENTE desde userData
                if (typeof userData !== 'undefined' && userData && userData.ID) {
                    const nombreCompleto = `${userData.NOMBRE?.trim() || ''} ${userData.APELLIDOS?.trim() || ''}`.trim();

                    // Pre-llenar formulario INDIVIDUAL
                    this.form_individual.nombre_completo = nombreCompleto;
                    this.form_individual.correo = userData.EMAIL || '';
                    this.form_individual.telefono = userData.TELEFONO || '';
                    this.form_individual.organizacion = userData.EMPRESA || '';

                    // Pre-llenar formulario EMPRESA (Contacto Principal)
                    this.form_empresa.contacto_principal.nombre = nombreCompleto;
                    this.form_empresa.contacto_principal.correo = userData.EMAIL || '';
                    this.form_empresa.contacto_principal.telefono = userData.TELEFONO || '';
                    this.form_empresa.nombre_empresa = userData.EMPRESA || '';
                }
            },

            // Método para guardar la inscripción (individual o empresa)
            guardarInscripcion: async function () {
                try {
                    this.loading_submit = true;

                    // Validar formularios según el tipo
                    if (!this.validarFormulario()) {
                        this.loading_submit = false;
                        return;
                    }

                    let status = "";

                    if (this.tipo_registro === 'individual') {
                        // Validar antes de procesar
                        await this.validarInscripcionIndividual();
                        await this.procesarInscripcionIndividual();
                        status = "individual registrada";
                    } else {
                        await this.procesarInscripcionEmpresa();
                        status = "empresa registrada";
                    }

                    // Mostrar mensaje de éxito CON SWAL
                    Swal.fire({
                        title: `¡Inscripción ${status}!`,
                        text: `Registro completado exitosamente`,
                        icon: "success",
                        timer: 3000
                    });

                    this.cerrar_modal();

                } catch (error) {
                    console.error("💥 ERROR COMPLETO:", error);
                    console.error("💥 Error response:", error.response?.data);

                    let errorMessage = "Error al procesar el registro";

                    // MANEJO ESPECÍFICO DE ERRORES
                    if (error.response?.status === 400) {
                        // Error de validación (email duplicado, campos faltantes, etc.)
                        errorMessage = error.response.data?.message || "Error en los datos enviados";

                        // EXTRAER EL MENSAJE ESPECÍFICO DEL SERVIDOR
                        if (error.response.data?.message) {
                            errorMessage = error.response.data.message;
                        }

                        // USAR TOASTR PARA ERRORES 400
                        toastr.error(errorMessage, 'Error en el registro', {
                            timeOut: 6000,
                            closeButton: true
                        });

                    } else if (error.response?.status === 500) {
                        errorMessage = "Error interno del servidor. Por favor intenta nuevamente.";

                        // Para errores 500, mantener SWAL
                        Swal.fire({
                            title: "Error en el registro",
                            text: errorMessage,
                            icon: "error",
                            confirmButtonText: "Entendido"
                        });
                    } else if (error.message) {
                        errorMessage = error.message;

                        // Si el mensaje contiene información del error, usar toastr
                        if (errorMessage.includes('correo electrónico') ||
                            errorMessage.includes('ya está registrado') ||
                            errorMessage.includes('duplicado')) {
                            toastr.error(errorMessage, 'Error en el registro', {
                                timeOut: 6000,
                                closeButton: true
                            });
                        } else {
                            Swal.fire({
                                title: "Error en el registro",
                                text: errorMessage,
                                icon: "error",
                                confirmButtonText: "Entendido"
                            });
                        }
                    } else {
                        // Error genérico
                        toastr.error(errorMessage, 'Error en el registro', {
                            timeOut: 5000,
                            closeButton: true
                        });
                    }
                } finally {
                    this.loading_submit = false;
                }
            },

            // Nuevo método para mostrar errores en modal propio
            mostrarErrorModal: function (mensaje) {
                const modalError = `
                    <div class="fixed inset-0 z-[10000] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm">
                        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 relative">
                            <div class="flex justify-center mb-4">
                                <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="text-center mb-6">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Error en el registro</h3>
                                <p class="text-gray-600 text-sm">${mensaje}</p>
                            </div>
                            
                            <button onclick="this.closest('.fixed').remove()" 
                                class="w-full py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 text-sm transition">
                                Entendido
                            </button>
                        </div>
                    </div>
                `;

                // Insertar el modal de error
                const modalElement = document.createElement('div');
                modalElement.innerHTML = modalError;
                document.body.appendChild(modalElement);
            },


            // Validar inscripción individual ANTES de registrar
            validarInscripcionIndividual: async function () {
                try {
                    // Obtener el correo del usuario logueado (si existe)
                    const correoUsuarioLogueado = (typeof userData !== 'undefined' && userData && userData.EMAIL)
                        ? userData.EMAIL.toLowerCase().trim()
                        : null;

                    const correoFormulario = this.form_individual.correo.toLowerCase().trim();
                    const esUsuarioLogueado = correoUsuarioLogueado && correoFormulario === correoUsuarioLogueado;

                    // Preparar datos para validación
                    const datosValidacion = {
                        NOMBRE: this.form_individual.nombre_completo,
                        EMAIL: this.form_individual.correo,
                        TELEFONO: this.form_individual.telefono,
                        EMPRESA: this.form_individual.organizacion || 'Individual',
                        SOLO_VALIDAR: true
                    };

                    // Si es el usuario logueado, omitir validación de correo duplicado
                    if (esUsuarioLogueado) {
                        datosValidacion.SKIP_EMAIL_VALIDATION = true;
                    }

                    // Validar en el backend
                    const response = await axios.post(global_apiserver + '/public/caler/leads', datosValidacion);

                    // Si hay error en la respuesta
                    if (response.data.response === 'error') {
                        throw new Error(response.data.message || 'Error en la validación');
                    }

                    return true;

                } catch (error) {
                    // Si es error 400, es porque el correo ya existe
                    if (error.response?.status === 400) {
                        const mensaje = error.response.data.message || 'El correo electrónico ya está registrado.';
                        throw new Error(mensaje);
                    }
                    // Otro tipo de error
                    throw error;
                }
            },

            // Procesar inscripción individual
            procesarInscripcionIndividual: async function () {
                try {
                    const idFecha = parseInt(this.horario_seleccionado?.ID_FECHA);

                    if (!idFecha || isNaN(idFecha)) {
                        throw new Error("No se pudo identificar el horario seleccionado (ID_FECHA inválido)");
                    }

                    // Verificar si es el usuario logueado
                    const correoUsuarioLogueado = (typeof userData !== 'undefined' && userData && userData.EMAIL)
                        ? userData.EMAIL.toLowerCase().trim()
                        : null;
                    const correoFormulario = this.form_individual.correo.toLowerCase().trim();
                    const esUsuarioLogueado = correoUsuarioLogueado && correoFormulario === correoUsuarioLogueado;

                    const datosLead = {
                        NOMBRE: this.form_individual.nombre_completo,
                        EMAIL: this.form_individual.correo,
                        TELEFONO: this.form_individual.telefono,
                        EMPRESA: this.form_individual.organizacion || 'Individual',
                        ES_LEAD: 1
                    };

                    // Si es el usuario logueado, omitir validación de correo duplicado
                    if (esUsuarioLogueado) {
                        datosLead.SKIP_EMAIL_VALIDATION = true;
                    }

                    const responseLead = await axios.post(global_apiserver + '/public/caler/leads', datosLead);

                    if (responseLead.data.response !== 'success') {
                        throw new Error(responseLead.data.message || 'Error al crear lead individual');
                    }

                    const leadId = responseLead.data.lead_id;

                    // CREAR INSCRIPCIÓN CON ID_LEAD_SEGUIMIENTO = SU PROPIO ID
                    const datosInscripcion = {
                        ID_LEAD: leadId,
                        ID_FECHA: idFecha,
                    };
                    const responseInscripcion = await axios.post(global_apiserver + '/public/caler/inscripciones', datosInscripcion);

                    if (responseInscripcion.data.response !== 'success') {
                        throw new Error(responseInscripcion.data.message || 'Error al crear inscripción individual');
                    }
                    return {
                        lead_id: leadId,
                        inscrito: true,
                    };

                } catch (error) {
                    console.error("❌ Error en procesarInscripcionIndividual:", error);
                    throw error;
                }
            },

            procesarInscripcionEmpresa: async function () {
                const nombreEmpresa = this.form_empresa.nombre_empresa;
                const idFecha = parseInt(this.horario_seleccionado?.ID_FECHA);

                if (!idFecha || isNaN(idFecha)) {
                    throw new Error("No se pudo identificar el horario seleccionado (ID_FECHA inválido)");
                }

                // Validar participantes
                await this.validarParticipantesEmpresa();

                const resultados = [];
                let idLeadPrincipal = null; // Variable para guardar el ID del lead principal

                // Obtener correo del usuario logueado
                const correoUsuarioLogueado = (typeof userData !== 'undefined' && userData && userData.EMAIL)
                    ? userData.EMAIL.toLowerCase().trim()
                    : null;

                // 1. REGISTRAR CONTACTO PRINCIPAL (SIEMPRE COMO LEAD)
                try {
                    const correoPrincipal = this.form_empresa.contacto_principal.correo.toLowerCase().trim();
                    const esUsuarioLogueado = correoUsuarioLogueado && correoPrincipal === correoUsuarioLogueado;

                    const datosLeadPrincipal = {
                        NOMBRE: this.form_empresa.contacto_principal.nombre,
                        EMAIL: this.form_empresa.contacto_principal.correo,
                        TELEFONO: this.form_empresa.contacto_principal.telefono,
                        EMPRESA: nombreEmpresa,
                        ES_LEAD: 1
                    };

                    // Si es el usuario logueado, omitir validación
                    if (esUsuarioLogueado) {
                        datosLeadPrincipal.SKIP_EMAIL_VALIDATION = true;
                    }

                    const responseLead = await axios.post(window.global_apiserver + '/public/caler/leads', datosLeadPrincipal);

                    if (responseLead.data.response !== 'success') {
                        throw new Error(`Error al crear lead principal: ${responseLead.data.message}`);
                    }

                    idLeadPrincipal = responseLead.data.lead_id;

                    // Determinar si debe registrarse la inscripción del lead principal
                    // REGLA: Siempre crear inscripción a menos que NO participe Y haya otros participantes
                    const hayOtrosParticipantes = this.form_empresa.participantes.length > 0;
                    const debeCrearInscripcionLead = this.form_empresa.contacto_principal.participara || !hayOtrosParticipantes;
                    
                    // Determinar el valor de PARTICIPARA
                    // Si no hay otros participantes: siempre 1 (el lead debe participar)
                    // Si hay otros: usar el valor del checkbox
                    const participaraValue = hayOtrosParticipantes ? 
                        (this.form_empresa.contacto_principal.participara ? 1 : 0) : 
                        1;  // Por defecto 1 si es solo el lead

                    if (debeCrearInscripcionLead) {
                        const datosInscripcion = {
                            ID_LEAD: idLeadPrincipal,
                            ID_FECHA: idFecha,
                            PARTICIPARA: participaraValue
                        };

                        try {
                            const responseInscripcion = await axios.post(global_apiserver + '/public/caler/inscripciones', datosInscripcion);

                            if (responseInscripcion.data.response !== 'success') {
                                throw new Error(`${responseInscripcion.data.message}`);
                            }

                            resultados.push({
                                nombre: this.form_empresa.contacto_principal.nombre,
                                exito: true,
                                es_lead: true,
                                inscrito: true,
                                lead_id: idLeadPrincipal,
                                id_lead_seguimiento: idLeadPrincipal
                            });
                        } catch (errInscripcion) {
                            // Si falla porque ya está inscrito, verificar si existe y reutilizar
                            if (errInscripcion.response?.status === 400 && errInscripcion.response?.data?.message?.includes("ya está inscrito")) {
                                // El lead ya estaba inscrito - esto es válido, simplemente usarlo
                                resultados.push({
                                    nombre: this.form_empresa.contacto_principal.nombre,
                                    exito: true,
                                    es_lead: true,
                                    inscrito: true,
                                    lead_id: idLeadPrincipal,
                                    id_lead_seguimiento: idLeadPrincipal
                                });
                            } else {
                                throw errInscripcion;
                            }
                        }
                    } else {
                        // Si no participa, solo se registra como lead (sin inscripción)
                        resultados.push({
                            nombre: this.form_empresa.contacto_principal.nombre,
                            exito: true,
                            es_lead: true,
                            inscrito: false,
                            lead_id: idLeadPrincipal
                        });
                    }

                } catch (error) {
                    const apiMessage = error.response?.data?.message || error.response?.data?.error || error.message || "Error desconocido";
                    const errorMsg = `Error al registrar contacto principal: ${apiMessage}`;
                    console.error("❌ Error en contacto principal:", error.response?.data || error);
                    throw new Error(errorMsg);
                }

                // 2. REGISTRAR PARTICIPANTES ADICIONALES (ES_LEAD = 0)
                for (let i = 0; i < this.form_empresa.participantes.length; i++) {
                    const participante = this.form_empresa.participantes[i];

                    try {
                        const correoParticipante = participante.correo.toLowerCase().trim();
                        const esUsuarioLogueado = correoUsuarioLogueado && correoParticipante === correoUsuarioLogueado;

                        const datosLead = {
                            NOMBRE: participante.nombre,
                            EMAIL: participante.correo,
                            TELEFONO: participante.telefono,
                            EMPRESA: nombreEmpresa,
                            ES_LEAD: 0  // ← PARTICIPANTE NORMAL, NO LEAD
                        };

                        // Si es el usuario logueado, omitir validación
                        if (esUsuarioLogueado) {
                            datosLead.SKIP_EMAIL_VALIDATION = true;
                        }

                        const responseLead = await axios.post(window.global_apiserver + '/public/caler/leads', datosLead);

                        if (responseLead.data.response !== 'success') {
                            throw new Error(`Error al crear lead: ${responseLead.data.message}`);
                        }

                        const leadId = responseLead.data.lead_id;

                        // Obtener la inscripción del lead principal que ya fue creada
                        // Si el principal no participa, crear inscripción del principal primero
                        let inscripcionPrincipalId = null;
                        try {
                            // Intentar obtener inscripción existente
                            const verificarResponse = await axios.get(`${global_apiserver}/public/caler/inscripciones/verificar/${idLeadPrincipal}/${idFecha}`);
                            if (verificarResponse.data.existe_inscripcion) {
                                inscripcionPrincipalId = verificarResponse.data.inscripcion_id;
                            }
                        } catch (e) {
                            // Si no existe, crearla
                        }

                        if (!inscripcionPrincipalId) {
                            // Crear inscripción del lead principal primero
                            // Cuando estamos en la sección de participantes adicionales, el lead ya debería estar inscrito
                            // pero si por algún motivo no lo está, crear con PARTICIPARA: 1 (porque aquí sí participa)
                            const datosInscripcionPrincipal = {
                                ID_LEAD: idLeadPrincipal,
                                ID_FECHA: idFecha,
                                PARTICIPARA: 1  // Cuando hay participantes adicionales, el lead principal participa
                            };

                            try {
                                const responseInscripcionPrincipal = await axios.post(global_apiserver + '/public/caler/inscripciones', datosInscripcionPrincipal);

                                if (responseInscripcionPrincipal.data.response !== 'success') {
                                    throw new Error(`Error al crear inscripción del lead principal: ${responseInscripcionPrincipal.data.message}`);
                                }

                                inscripcionPrincipalId = responseInscripcionPrincipal.data.inscripcion_id;
                            } catch (errInscripcion) {
                                // Si falla porque ya existe, intentar obtenerla de nuevo
                                if (errInscripcion.response?.status === 400 && errInscripcion.response?.data?.message?.includes("ya está inscrito")) {
                                    try {
                                        const verificarResponse2 = await axios.get(`${global_apiserver}/public/caler/inscripciones/verificar/${idLeadPrincipal}/${idFecha}`);
                                        if (verificarResponse2.data.existe_inscripcion) {
                                            inscripcionPrincipalId = verificarResponse2.data.inscripcion_id;
                                        }
                                    } catch (e) {
                                        throw errInscripcion;
                                    }
                                } else {
                                    throw errInscripcion;
                                }
                            }

                            if (!inscripcionPrincipalId) {
                                throw new Error("No se pudo obtener o crear la inscripción principal para agregar participantes");
                            }
                        }

                        // Ahora agregar el participante a la inscripción principal
                        const datosInscripcionParticipante = {
                            ID_LEAD: idLeadPrincipal,
                            ID_FECHA: idFecha,
                            ID_PARTICIPANTE: leadId  // Nuevo parámetro para agregar como participante
                        };

                        const responseInscripcion = await axios.post(global_apiserver + '/public/caler/inscripciones', datosInscripcionParticipante);

                        if (responseInscripcion.data.response !== 'success') {
                            throw new Error(`Error al agregar participante: ${responseInscripcion.data.message}`);
                        }

                        resultados.push({
                            nombre: participante.nombre,
                            exito: true,
                            es_lead: false,
                            inscrito: true,
                            lead_id: leadId,
                            id_lead_seguimiento: idLeadPrincipal
                        });

                    } catch (error) {
                        console.error(`💥 Error con ${participante.nombre}:`, error.response?.data || error);
                        const apiMessage = error.response?.data?.message || error.response?.data?.error || error.message || "Error desconocido";
                        throw new Error(`Error al registrar ${participante.nombre}: ${apiMessage}`);
                    }
                }
                return resultados;
            },

            // Validar formularios
            validarFormulario: function () {
                if (this.tipo_registro === 'individual') {
                    return this.validarFormularioIndividual();
                } else {
                    return this.validarFormularioEmpresa();
                }
            },

            validarFormularioIndividual: function () {
                if (!this.form_individual.nombre_completo?.trim()) {
                    toastr.error('El nombre completo es obligatorio');
                    return false;
                }
                if (!this.form_individual.correo?.trim()) {
                    toastr.error('El correo electrónico es obligatorio');
                    return false;
                }
                if (!this.form_individual.telefono?.trim()) {
                    toastr.error('El teléfono es obligatorio');
                    return false;
                }
                if (!this.form_individual.organizacion?.trim()) {
                    toastr.error('La organización o empresa es obligatoria');
                    return false;
                }
                if (!this.validarEmail(this.form_individual.correo)) {
                    toastr.error('Por favor ingresa un correo electrónico válido (ejemplo: usuario@dominio.com)');
                    return false;
                }
                if (!this.validarTelefono(this.form_individual.telefono)) {
                    toastr.error('El teléfono debe tener 10 dígitos (ejemplo: 5512345678)');
                    return false;
                }
                return true;
            },

            validarFormularioEmpresa: function () {
                // Solo validar nombre de empresa
                if (!this.form_empresa.nombre_empresa?.trim()) {
                    toastr.error('El nombre de la empresa es obligatorio');
                    return false;
                }

                // Validar contacto principal
                if (!this.form_empresa.contacto_principal.nombre?.trim()) {
                    toastr.error('El nombre del contacto principal es obligatorio');
                    return false;
                }
                if (!this.form_empresa.contacto_principal.correo?.trim()) {
                    toastr.error('El correo del contacto principal es obligatorio');
                    return false;
                }
                if (!this.form_empresa.contacto_principal.telefono?.trim()) {
                    toastr.error('El teléfono del contacto principal es obligatorio');
                    return false;
                }

                // Validar email y teléfono del contacto principal
                if (!this.validarEmail(this.form_empresa.contacto_principal.correo)) {
                    toastr.error('El correo del contacto principal no es válido');
                    return false;
                }
                if (!this.validarTelefono(this.form_empresa.contacto_principal.telefono)) {
                    toastr.error('El teléfono del contacto principal debe tener 10 dígitos');
                    return false;
                }

                // Validar si hay participantes
                const hayParticipantesAdicionales = this.form_empresa.participantes.length > 0;

                if (!hayParticipantesAdicionales) {
                    // Si NO hay participantes adicionales, el contacto principal DEBE participar
                    if (!this.form_empresa.contacto_principal.participara) {
                        toastr.error('El contacto principal debe participar ya que no hay otros participantes');
                        return false;
                    }
                } else {
                    // Si HAY participantes adicionales, validar que al menos alguien participe
                    if (!this.form_empresa.contacto_principal.participara && this.form_empresa.participantes.length === 0) {
                        toastr.error('Debe haber al menos un participante (contacto principal o adicional)');
                        return false;
                    }
                }

                // Validar cada participante adicional
                for (let i = 0; i < this.form_empresa.participantes.length; i++) {
                    const participante = this.form_empresa.participantes[i];

                    if (!participante.nombre?.trim()) {
                        toastr.error(`El nombre del participante ${i + 1} es obligatorio`);
                        return false;
                    }
                    if (!participante.correo?.trim()) {
                        toastr.error(`El correo del participante ${i + 1} es obligatorio`);
                        return false;
                    }
                    if (!participante.telefono?.trim()) {
                        toastr.error(`El teléfono del participante ${i + 1} es obligatorio`);
                        return false;
                    }
                    if (!this.validarEmail(participante.correo)) {
                        toastr.error(`El correo del participante ${i + 1} no es válido (ejemplo: usuario@dominio.com)`);
                        return false;
                    }
                    if (!this.validarTelefono(participante.telefono)) {
                        toastr.error(`El teléfono del participante ${i + 1} debe tener 10 dígitos (ejemplo: 5512345678)`);
                        return false;
                    }
                }
                // VALIDAR CORREOS DUPLICADOS (INCLUYENDO CONTACTO PRINCIPAL)
                const correosUnicos = new Set();
                const correosDuplicados = [];

                // Agregar correo del contacto principal
                const correoPrincipal = this.form_empresa.contacto_principal.correo.toLowerCase();
                correosUnicos.add(correoPrincipal);

                // Verificar duplicados en participantes adicionales
                for (let i = 0; i < this.form_empresa.participantes.length; i++) {
                    const participante = this.form_empresa.participantes[i];
                    const correo = participante.correo.toLowerCase();

                    if (correosUnicos.has(correo)) {
                        correosDuplicados.push(`• ${participante.nombre || 'Sin nombre'} (${correo})`);
                    } else {
                        correosUnicos.add(correo);
                    }
                }

                if (correosDuplicados.length > 0) {
                    toastr.error('Correos duplicados en la lista:\n' + correosDuplicados.join('\n') + '\n\nCada participante debe tener un correo único.', 'Correos duplicados', {
                        timeOut: 8000,
                        closeButton: true
                    });
                    return false;
                }

                return true;
            },

            // Validar todos los participantes ANTES de registrar
            validarParticipantesEmpresa: async function () {
                const erroresValidacion = [];
                const correosExistentes = [];

                // Obtener el correo del usuario logueado (si existe)
                const correoUsuarioLogueado = (typeof userData !== 'undefined' && userData && userData.EMAIL)
                    ? userData.EMAIL.toLowerCase().trim()
                    : null;

                // 1. VALIDAR CONTACTO PRINCIPAL (SOLO SI NO ES EL USUARIO LOGUEADO)
                const correoPrincipal = this.form_empresa.contacto_principal.correo.toLowerCase().trim();
                const esUsuarioLogueado = correoUsuarioLogueado && correoPrincipal === correoUsuarioLogueado;

                // Siempre validar, pero si es usuario logueado, enviar SKIP_EMAIL_VALIDATION
                try {
                    const datosValidacionPrincipal = {
                        NOMBRE: this.form_empresa.contacto_principal.nombre,
                        EMAIL: this.form_empresa.contacto_principal.correo,
                        TELEFONO: this.form_empresa.contacto_principal.telefono,
                        EMPRESA: this.form_empresa.nombre_empresa,
                        SOLO_VALIDAR: true
                    };

                    // Si es el usuario logueado, omitir validación de correo duplicado
                    if (esUsuarioLogueado) {
                        datosValidacionPrincipal.SKIP_EMAIL_VALIDATION = true;
                    }

                    const responsePrincipal = await axios.post(window.global_apiserver + '/public/caler/leads', datosValidacionPrincipal);

                    // Si el endpoint responde con error 400, significa que el correo ya existe
                    if (responsePrincipal.data.response === 'error' && responsePrincipal.status === 400) {
                        correosExistentes.push(`• Contacto principal: ${this.form_empresa.contacto_principal.nombre} (${this.form_empresa.contacto_principal.correo}) - ${responsePrincipal.data.message}`);
                    }

                } catch (error) {
                    // Si hay error 400, es porque el correo ya existe
                    if (error.response?.status === 400) {
                        correosExistentes.push(`• Contacto principal: ${this.form_empresa.contacto_principal.nombre} (${this.form_empresa.contacto_principal.correo}) - ${error.response.data.message}`);
                    } else {
                        console.warn(`Error validando contacto principal:`, error);
                        correosExistentes.push(`• Contacto principal: ${this.form_empresa.contacto_principal.nombre} (${this.form_empresa.contacto_principal.correo}) - Error al verificar`);
                    }
                }

                // 2. VALIDAR PARTICIPANTES ADICIONALES
                for (let i = 0; i < this.form_empresa.participantes.length; i++) {
                    const participante = this.form_empresa.participantes[i];

                    // Validaciones básicas (ya se hicieron en validarFormularioEmpresa, pero por seguridad)
                    if (!participante.nombre?.trim()) {
                        erroresValidacion.push(`• Participante ${i + 1}: Nombre completo es obligatorio`);
                    }
                    if (!participante.correo?.trim()) {
                        erroresValidacion.push(`• Participante ${i + 1}: Correo electrónico es obligatorio`);
                    } else if (!this.validarEmail(participante.correo)) {
                        erroresValidacion.push(`• Participante ${i + 1}: Correo electrónico no válido`);
                    }
                    if (!participante.telefono?.trim()) {
                        erroresValidacion.push(`• Participante ${i + 1}: Teléfono es obligatorio`);
                    } else if (!this.validarTelefono(participante.telefono)) {
                        erroresValidacion.push(`• Participante ${i + 1}: Teléfono debe tener 10 dígitos`);
                    }
                }

                // Si hay errores de validación local, detener aquí
                if (erroresValidacion.length > 0) {
                    throw new Error("Errores en los datos de los participantes:\n" + erroresValidacion.join('\n'));
                }

                // 3. VALIDAR CORREOS EN BASE DE DATOS PARA PARTICIPANTES ADICIONALES
                for (let i = 0; i < this.form_empresa.participantes.length; i++) {
                    const participante = this.form_empresa.participantes[i];
                    const correoParticipante = participante.correo.toLowerCase().trim();

                    // Verificar si es el usuario logueado
                    const esUsuarioLogueadoParticipante = correoUsuarioLogueado && correoParticipante === correoUsuarioLogueado;

                    try {
                        const datosValidacion = {
                            NOMBRE: participante.nombre,
                            EMAIL: participante.correo,
                            TELEFONO: participante.telefono,
                            EMPRESA: this.form_empresa.nombre_empresa,
                            SOLO_VALIDAR: true
                        };

                        // Si es el usuario logueado, omitir validación de correo duplicado
                        if (esUsuarioLogueadoParticipante) {
                            datosValidacion.SKIP_EMAIL_VALIDATION = true;
                        }

                        const response = await axios.post(window.global_apiserver + '/public/caler/leads', datosValidacion);

                        // Si el endpoint responde con error 400, significa que el correo ya existe
                        if (response.data.response === 'error' && response.status === 400) {
                            correosExistentes.push(`• ${participante.nombre} (${participante.correo}) - ${response.data.message}`);
                        }

                    } catch (error) {
                        // Si hay error 400, es porque el correo ya existe
                        if (error.response?.status === 400) {
                            correosExistentes.push(`• ${participante.nombre} (${participante.correo}) - ${error.response.data.message}`);
                        } else {
                            console.warn(`Error validando ${participante.correo}:`, error);
                            correosExistentes.push(`• ${participante.nombre} (${participante.correo}) - Error al verificar`);
                        }
                    }
                }

                // 4. VERIFICAR DUPLICADOS INTERNOS (INCLUYENDO CONTACTO PRINCIPAL)
                const correosUnicos = new Set();
                const correosDuplicadosInternos = [];

                // Contacto principal
                correosUnicos.add(correoPrincipal);

                // Participantes adicionales
                for (let i = 0; i < this.form_empresa.participantes.length; i++) {
                    const participante = this.form_empresa.participantes[i];
                    const correo = participante.correo.toLowerCase();

                    if (correosUnicos.has(correo)) {
                        correosDuplicadosInternos.push(`• ${participante.nombre} (${correo})`);
                    } else {
                        correosUnicos.add(correo);
                    }
                }

                if (correosDuplicadosInternos.length > 0) {
                    erroresValidacion.push("Correos duplicados en la lista:\n" + correosDuplicadosInternos.join('\n') + "\n\nCada participante debe tener un correo único.");
                }

                if (erroresValidacion.length > 0) {
                    throw new Error(erroresValidacion.join('\n'));
                }

                if (correosExistentes.length > 0) {
                    throw new Error("Problemas con los siguientes participantes:\n" + correosExistentes.join('\n') + "\n\nCorrige los errores antes de continuar.");
                }
                return true;
            },

            validarCamposObligatorios() {
                const camposObligatorios = [];

                if (this.tipo_registro === 'individual') {
                    if (!this.form_individual.nombre_completo?.trim()) camposObligatorios.push('Nombre completo');
                    if (!this.form_individual.correo?.trim()) camposObligatorios.push('Correo electrónico');
                    if (!this.form_individual.telefono?.trim()) camposObligatorios.push('Teléfono');
                    if (!this.form_individual.curso_id) camposObligatorios.push('Curso');
                } else {
                    if (!this.form_empresa.nombre_empresa?.trim()) camposObligatorios.push('Nombre de empresa');
                    if (!this.form_empresa.num_participantes) camposObligatorios.push('Número de participantes');
                    if (!this.form_empresa.rfc?.trim()) camposObligatorios.push('RFC');
                    if (!this.form_empresa.direccion_facturacion?.trim()) camposObligatorios.push('Dirección de facturación');
                    if (!this.form_empresa.nombre_contacto?.trim()) camposObligatorios.push('Nombre de contacto');
                    if (!this.form_empresa.correo?.trim()) camposObligatorios.push('Correo electrónico');
                    if (!this.form_empresa.telefono?.trim()) camposObligatorios.push('Teléfono');

                    // Validar participantes
                    if (this.form_empresa.participantes.length === 0) {
                        camposObligatorios.push('Al menos un participante');
                    } else {
                        this.form_empresa.participantes.forEach((participante, index) => {
                            if (!participante.nombre?.trim()) camposObligatorios.push(`Nombre del participante ${index + 1}`);
                            if (!participante.correo?.trim()) camposObligatorios.push(`Correo del participante ${index + 1}`);
                        });
                    }
                }

                return camposObligatorios;
            },

            mostrarErroresValidacion(camposFaltantes) {
                if (camposFaltantes.length > 0) {
                    const mensaje = `Por favor completa los siguientes campos obligatorios:\n• ${camposFaltantes.join('\n• ')}`;
                    toastr.error(mensaje, 'Campos incompletos', { timeOut: 10000 });
                    return false;
                }
                return true;
            },

            validarEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            },

            validarTelefono(telefono) {
                // Eliminar espacios, guiones, paréntesis
                const telefonoLimpio = telefono.replace(/[\s\-\(\)]/g, '');

                // Validar que tenga 10 dígitos (para México)
                if (!/^\d{10}$/.test(telefonoLimpio)) {
                    return false;
                }

                return true;
            },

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

            obtener_curso_id_de_url() {
                const urlParams = new URLSearchParams(window.location.search);
                const id = urlParams.get('id');
                if (id) {
                    this.curso_id = parseInt(id);
                }
            },

            cargar_detalles_curso: async function () {
                try {
                    const res = await axios.get(global_apiserver + `/public/caler/cursos-by-id/`,
                        {
                            params: { id: this.curso_id }
                        });

                    if (res.data.response === "success") {
                        this.curso_detalles = res.data.data.CURSO[0];

                        // Asignar el ID del curso al formulario individual
                        this.form_individual.curso_id = this.curso_detalles.ID_CURSO;

                        const equivalencias =
                        {
                            Regular: 'Regular',
                            Sabatino: 'Sabatino',
                            Corto: 'Corto'
                        };

                        this.tipos_disponibles =
                        {
                            Regular: false,
                            Sabatino: false,
                            Corto: false
                        };

                        let primer_tipo_disponible = null;

                        for (let tipo of Object.keys(equivalencias)) {
                            const respuesta = await axios.get(global_apiserver + `/public/caler/horarios-tipo/`,
                                {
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

                        this.loading = false;
                    }
                    else {
                        console.error("API error:", res.data);
                        toastr.error("Hubo un error al cargar los detalles del curso.");
                    }
                }
                catch (e) {
                    console.error("Error al obtener detalles del curso:", e);
                    toastr.error("Error al obtener detalles del curso.");
                }
            },

            async cargarHorariosPorTipo(id_curso, tipo) {
                try {
                    // 1. Limpiar inmediatamente los horarios anteriores
                    this.horarios_por_tipo = [];
                    this.cargando_horarios = true;

                    // 2. Pequeño delay para que se aprecie el loader (sin afectar los datos)
                    await new Promise(resolve => setTimeout(resolve, 400)); // 400ms de delay

                    // 3. Cargar los nuevos datos
                    const res = await axios.get(global_apiserver + '/public/caler/horarios-tipo/', {
                        params: { id: id_curso, tipo }
                    });

                    if (res.data.response === "success") {
                        // FILTRAR HORARIOS: solo mostrar fechas futuras
                        const horariosFiltrados = res.data.data.CURSO.filter(horario => {
                            return this.esFechaFutura(horario.FECHA_INICIO);
                        });

                        this.horarios_por_tipo = horariosFiltrados;

                        const tipoClave = Object.keys(this.tipos_disponibles).find(k => tipo.includes(k));
                        if (tipoClave) {
                            this.tipos_disponibles[tipoClave] = this.horarios_por_tipo.length > 0;
                        }
                    } else {
                        this.horarios_por_tipo = [];
                        console.warn("Sin horarios en respuesta");
                    }
                } catch (e) {
                    console.error("Error al obtener horarios por tipo:", e);
                    this.horarios_por_tipo = [];
                } finally {
                    this.cargando_horarios = false;
                }
            },

            // Cargar fechas disponibles para el select del formulario de cotización
            cargarFechasDisponibles: function () {
                const hoy = new Date();
                hoy.setHours(0, 0, 0, 0);

                this.fechas_disponibles = this.horarios_por_tipo
                    .map(f => ({
                        id: f.ID,  // F.ID del backend (ID de la fecha)
                        inicio: f.FECHA_INICIO,
                        fin: f.FECHA_FIN
                    }))
                    .filter(f => {
                        const [anio, mes, dia] = f.inicio.split("-");
                        const fechaInicio = new Date(anio, mes - 1, dia);
                        return fechaInicio >= hoy;
                    });
            },

            // ===== MÉTODOS DEL FORMULARIO DE COTIZACIÓN =====

            // Opción 1: Solicitar cotización (abrir formulario)
            seleccionar_opcion_pago: async function () {
                this.modal_info_visible = false;
                this.modal_formulario = true;
                this.form.nombre_curso = this.curso_detalles?.NOMBRE_CURSO || '';
                this.form.id_curso = this.curso_detalles?.ID || '';

                // Cargar fechas disponibles
                this.cargarFechasDisponibles();

                // Si el usuario está logueado, pre-llenar sus datos
                if (typeof userData !== 'undefined' && userData && userData.ID) {
                    try {
                        const response = await axios.post(
                            `${global_apiserver}/public/caler/editar-perfil/`,
                            {
                                nombre: `${userData.NOMBRE?.trim() || ''} ${userData.APELLIDOS?.trim() || ''}`,
                                apellidos: userData.APELLIDOS?.trim() || '',
                                usuario: userData.USUARIO?.trim() || '',
                                telefono: userData.TELEFONO || '',
                                empresa: userData.EMPRESA?.trim() || ''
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
                            // Prellenar formulario de cotización
                            this.form.nombre = user.nombre || '';
                            this.form.email = user.email || '';
                            this.form.telefono = user.telefono || '';
                            this.form.empresa = user.empresa || '';

                            // Prellenar formulario de comprobante
                            this.comprobante.nombre = user.nombre || '';
                            this.comprobante.email = user.email || '';
                            this.comprobante.telefono = user.telefono || '';
                        }
                    } catch (err) {
                        console.error("Error cargando perfil:", err);
                    }
                }
            },

            // Cerrar modal de formulario
            cerrar_modal_formulario: function () {
                this.modal_formulario = false;
                this.modal_info_visible = true;
                this.limpiar_formulario();
            },

            // Enviar formulario
            enviar_formulario: function () {
                this.solicitar_curso();
            },

            // Limpiar formulario
            limpiar_formulario: function () {
                this.form = {
                    nombre: "",
                    email: "",
                    telefono: "",
                    empresa: "",
                    modalidad: "",
                    participantes: 1,
                    pago_anticipado: "",
                    tipo_cliente: "Ambos",
                    nombre_curso: "",
                    id_curso: "",
                    id_fecha: ""
                };
            },

            // Solo números en teléfono (máximo 10 dígitos)
            soloNumeros: function () {
                this.form.telefono = this.form.telefono.replace(/\D/g, '').slice(0, 10);
            },

            // Solicitar curso (enviar al backend)
            solicitar_curso: async function () {
                try {
                    // ⚠️ CRÍTICO: Capturar TODOS los datos del formulario ANTES de cualquier await
                    // porque this.form se vacía después de llamadas asíncronas
                    const datosFormulario = {
                        nombre: this.form.nombre,
                        email: this.form.email,
                        telefono: this.form.telefono,
                        empresa: this.form.empresa,
                        modalidad: this.form.modalidad,
                        participantes: this.form.participantes,
                        pago_anticipado: this.form.pago_anticipado,
                        id_fecha: this.form.id_fecha,
                        tipo_cliente: this.form.tipo_cliente
                    };

                    // ===== VALIDACIÓN DE CAMPOS OBLIGATORIOS =====
                    const camposFaltantes = [];

                    if (!datosFormulario.nombre?.trim()) camposFaltantes.push('Nombre');
                    if (!datosFormulario.email?.trim()) camposFaltantes.push('Correo electrónico');
                    if (!datosFormulario.telefono?.trim()) camposFaltantes.push('Teléfono');
                    if (!datosFormulario.modalidad?.trim()) camposFaltantes.push('Modalidad');
                    if (!datosFormulario.participantes || datosFormulario.participantes < 1) camposFaltantes.push('Número de participantes');
                    if (!datosFormulario.pago_anticipado?.trim()) camposFaltantes.push('Pago anticipado');
                    if (!datosFormulario.id_fecha) camposFaltantes.push('Fecha del curso');

                    if (camposFaltantes.length > 0) {
                        console.error('❌ [COTIZACIÓN] Campos faltantes:', camposFaltantes);
                        Swal.fire({
                            icon: 'warning',
                            title: 'Campos incompletos',
                            html: `Por favor completa los siguientes campos:<br><br><strong>${camposFaltantes.join('<br>')}</strong>`,
                            confirmButtonText: 'Entendido'
                        });
                        return;
                    }

                    // Validar correo electrónico con formato estándar
                    const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                    if (!emailRegex.test(datosFormulario.email)) {
                        console.error('❌ [COTIZACIÓN] Formato de correo inválido');
                        Swal.fire({
                            icon: 'error',
                            title: 'Correo inválido',
                            text: 'Por favor ingresa un correo electrónico válido (ejemplo: usuario@dominio.com)',
                        });
                        return;
                    }

                    // Validar teléfono (debe tener exactamente 10 dígitos)
                    if (datosFormulario.telefono.length !== 10) {
                        console.error('❌ [COTIZACIÓN] Teléfono inválido (longitud:', datosFormulario.telefono.length, ')');
                        Swal.fire({
                            icon: 'error',
                            title: 'Teléfono inválido',
                            text: 'El teléfono debe tener exactamente 10 dígitos',
                        });
                        return;
                    }

                    // VALIDAR CORREO DUPLICADO (solo si NO está logueado)
                    const correoUsuarioLogueado = (typeof userData !== 'undefined' && userData && userData.EMAIL)
                        ? userData.EMAIL.toLowerCase().trim()
                        : null;

                    const correoFormulario = datosFormulario.email.toLowerCase().trim();
                    const esUsuarioLogueado = correoUsuarioLogueado && correoFormulario === correoUsuarioLogueado;

                    // Solo validar si NO es el usuario logueado
                    if (!esUsuarioLogueado) {
                        try {
                            const datosValidacion = {
                                NOMBRE: datosFormulario.nombre,
                                EMAIL: datosFormulario.email,
                                TELEFONO: datosFormulario.telefono,
                                EMPRESA: datosFormulario.empresa || 'Sin empresa',
                                SOLO_VALIDAR: true
                            };


                            const validacionResponse = await axios.post(
                                global_apiserver + '/public/caler/leads',
                                datosValidacion
                            );

                            // Si hay error en la validación
                            if (validacionResponse.data.response === 'error') {
                                toastr.error(
                                    validacionResponse.data.message || 'El correo electrónico ya está registrado.',
                                    'Correo ya registrado',
                                    {
                                        closeButton: true,
                                        progressBar: true,
                                        positionClass: 'toast-top-right',
                                        timeOut: 5000
                                    }
                                );
                                return;
                            }

                        } catch (validacionError) {
                            // Si es error 400, el correo ya existe
                            if (validacionError.response?.status === 400) {
                                toastr.error(
                                    validacionError.response.data.message || 'El correo electrónico ya está registrado.',
                                    'Correo ya registrado',
                                    {
                                        closeButton: true,
                                        progressBar: true,
                                        positionClass: 'toast-top-right',
                                        timeOut: 5000
                                    }
                                );
                                return;
                            }
                            // Si es otro error, continuar (no bloquear por errores de validación)
                            console.warn('⚠️ Error en validación previa (continuando):', validacionError);
                        }
                    } else {
                    }

                    const payload = {
                        nombre: datosFormulario.nombre,
                        email: datosFormulario.email,
                        telefono: datosFormulario.telefono,
                        empresa: datosFormulario.empresa,
                        modalidad: datosFormulario.modalidad,
                        participantes: datosFormulario.participantes,
                        pago_anticipado: datosFormulario.pago_anticipado,
                        id_fecha: datosFormulario.id_fecha,
                        tipo_cliente: datosFormulario.tipo_cliente
                    };

                    // Si es usuario logueado, agregar flag para omitir validación en backend
                    if (esUsuarioLogueado) {
                        payload.SKIP_EMAIL_VALIDATION = true;
                    }


                    const response = await axios.post(
                        global_apiserver + `/public/caler/solicitar_curso/`,
                        new URLSearchParams(payload),
                        { headers: { 'Content-Type': 'application/x-www-form-urlencoded' } }
                    );


                    if (response.data.response === "success") {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Gracias por contactarnos!',
                            text: 'Nos comunicaremos contigo muy pronto.',
                            showConfirmButton: true,
                        });
                        this.modal_formulario = false;
                        this.modal_info_visible = false;
                        this.limpiar_formulario();
                    } else {
                        console.error('⚠️ [COTIZACIÓN] Respuesta no exitosa del backend:', response.data);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.data.message || 'Error al enviar la solicitud. Por favor intenta nuevamente.',
                        });
                    }
                } catch (error) {
                    console.error("❌ [COTIZACIÓN] Error en la comunicación:", error);
                    console.error("📋 [COTIZACIÓN] Respuesta del servidor:", error.response?.data);
                    console.error("📊 [COTIZACIÓN] Status code:", error.response?.status);
                    console.error("🔍 [COTIZACIÓN] Error completo:", error);

                    let mensajeError = 'Error al enviar la solicitud. Por favor intenta nuevamente.';

                    if (error.response?.data?.message) {
                        mensajeError = error.response.data.message;
                    } else if (error.response?.data?.data) {
                        mensajeError = error.response.data.data;
                    } else if (error.message) {
                        mensajeError = error.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Error al enviar solicitud',
                        text: mensajeError,
                    });
                }
            },

            // Formatear rango de fechas
            formatFechaRango: function (inicio, fin) {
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

            // ===== MÉTODOS DEL COMPROBANTE DE PAGO =====

            // Manejar carga de archivo
            handleFileUpload: function (event) {
                const file = event.target.files[0];
                if (file) {
                    // Validar tamaño (máx 5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Archivo muy grande',
                            text: 'El archivo no debe superar los 5MB'
                        });
                        event.target.value = '';
                        return;
                    }

                    // Validar tipo
                    const tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
                    if (!tiposPermitidos.includes(file.type)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Tipo de archivo no permitido',
                            text: 'Solo se permiten archivos PDF, JPG o PNG'
                        });
                        event.target.value = '';
                        return;
                    }

                    this.comprobante.archivo = file;
                    this.comprobante.archivo_nombre = file.name;
                }
            },

            // Enviar comprobante de pago
            enviar_comprobante: async function () {
                try {
                    // Crear FormData para enviar archivo
                    const formData = new FormData();
                    formData.append('nombre', this.comprobante.nombre);
                    formData.append('email', this.comprobante.email);
                    formData.append('telefono', this.comprobante.telefono);
                    formData.append('numero_cotizacion', this.comprobante.numero_cotizacion);
                    formData.append('monto', this.comprobante.monto);
                    formData.append('metodo_pago', this.comprobante.metodo_pago);
                    formData.append('fecha_pago', this.comprobante.fecha_pago);
                    formData.append('comprobante', this.comprobante.archivo);

                    const response = await axios.post(
                        `${global_apiserver}/public/caler/subir-comprobante`,
                        formData,
                        {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        }
                    );

                    if (response.data.response === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Comprobante enviado!',
                            text: 'Tu comprobante de pago ha sido recibido correctamente. Te contactaremos pronto.',
                            confirmButtonText: 'Entendido'
                        });

                        // Limpiar formulario
                        this.comprobante = {
                            nombre: '',
                            email: '',
                            telefono: '',
                            numero_cotizacion: '',
                            monto: '',
                            metodo_pago: '',
                            fecha_pago: '',
                            archivo: null,
                            archivo_nombre: ''
                        };
                        document.getElementById('comprobante-file').value = '';

                        // Cerrar modal
                        this.modal_formulario = false;
                        this.tab_activo = 'cotizacion';
                    }
                } catch (error) {
                    console.error('Error al enviar comprobante:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.response?.data?.message || 'Error al enviar el comprobante. Por favor intenta nuevamente.'
                    });
                }
            },

            // Abrir modal informativo (cuando se hace clic en "Apartar lugar")
            mostrar_modal: function (horario) {
                this.horario_seleccionado = horario;
                this.modal_info_visible = true;
            },

            // Cerrar modal informativo
            cerrar_modal_info: function () {
                this.modal_info_visible = false;
                this.horario_seleccionado = null;
            },

            // Método para verificar si una fecha es futura
            esFechaFutura(fechaString) {
                if (!fechaString) return false;

                try {
                    const [anio, mes, dia] = fechaString.split('-').map(Number);
                    const fechaHorario = new Date(anio, mes - 1, dia);
                    const hoy = new Date();

                    // Resetear horas para comparar solo fechas (sin horas)
                    hoy.setHours(0, 0, 0, 0);
                    fechaHorario.setHours(0, 0, 0, 0);

                    // Retornar true si la fecha del horario es después de hoy
                    return fechaHorario > hoy;
                } catch (error) {
                    console.error("Error al parsear fecha:", fechaString, error);
                    return false;
                }
            },

            async seleccionarTipoHorario(tipo) {
                // Si ya está cargando o es el mismo tipo, no hacer nada
                if (this.cargando_horarios || this.horario_tipo === tipo) return;

                this.horario_tipo = tipo;
                if (tipo !== 'Personalizado') {
                    const equivalencias = { 'Regular': 'Regular', 'Sabatino': 'Sabatino', 'Corto': 'Corto' };
                    const tipo_real = equivalencias[tipo];
                    if (this.curso_detalles?.ID && tipo_real) {
                        await this.cargarHorariosPorTipo(this.curso_detalles.ID, tipo_real);
                    }
                }
            },

            obtenerDescripcionTipo(tipo, inicio, fin) {
                if (tipo === "Sabatino") {
                    const dias = this.contar_sabados(inicio, fin);
                    return `${dias} sábado${dias > 1 ? "s" : ""}`;
                }
                const dias = this.contar_dias(inicio, fin);
                return `${dias} día${dias > 1 ? "s consecutivos" : ""}`;
            },

            calcular_distribucion(totalHoras, inicio, fin, tipo) {
                let dias = tipo === "Sabatino" ? this.contar_sabados(inicio, fin) : this.contar_dias(inicio, fin);
                if (dias === 0) dias = 1;
                const porDia = (totalHoras / dias).toFixed(1);
                return `${porDia} horas por ${tipo.toLowerCase()} x ${dias} = ${totalHoras} horas`;
            },

            calcularDistribucion(totalHoras, inicio, fin, tipo) {
                return this.calcular_distribucion(totalHoras, inicio, fin, tipo);
            },

            contar_dias(inicio, fin) {
                const [iy, im, id] = inicio.split('-').map(Number);
                const [fy, fm, fd] = fin.split('-').map(Number);
                const start = new Date(iy, im - 1, id);
                const end = new Date(fy, fm - 1, fd);

                const diff = Math.floor((end - start) / (1000 * 60 * 60 * 24));
                return diff + 1;
            },

            contar_sabados(inicio, fin) {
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

            generar_fechas_etiqueta(inicio, fin, tipo) {
                const meses = [
                    "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                    "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                ];

                const [iy, im, id] = inicio.split('-').map(Number);
                const [fy, fm, fd] = fin.split('-').map(Number);
                const start = new Date(iy, im - 1, id);
                const end = new Date(fy, fm - 1, fd);

                const fechasAgrupadas = {};
                let actual = new Date(start);

                while (actual <= end) {
                    // Para sabatinos, solo mostramos sábados
                    if (tipo === "Sabatino" && actual.getDay() !== 6) {
                        actual.setDate(actual.getDate() + 1);
                        continue;
                    }

                    // Para otros tipos, mostramos todos los días
                    const dia = actual.getDate();
                    const mes = meses[actual.getMonth()];

                    if (!fechasAgrupadas[mes]) {
                        fechasAgrupadas[mes] = [];
                    }

                    // Evitar duplicados
                    if (!fechasAgrupadas[mes].includes(dia)) {
                        fechasAgrupadas[mes].push(dia);
                    }

                    actual.setDate(actual.getDate() + 1);
                }

                const etiquetas = [];
                for (const mes in fechasAgrupadas) {
                    const diasOrdenados = fechasAgrupadas[mes].sort((a, b) => a - b);
                    const dias = diasOrdenados.join(", ");
                    etiquetas.push(`${mes}: ${dias}`);
                }

                return etiquetas;
            },

            generarFechasEtiqueta(inicio, fin, tipo) {
                return this.generar_fechas_etiqueta(inicio, fin, tipo);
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

            modal_cancelar() {
                // Crear modal de confirmación personalizado
                const modalConfirmacion = `
                    <div class="fixed inset-0 z-[10000] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm">
                    <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 relative">
                        <!-- Icono de advertencia -->
                        <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        </div>
                        </div>
                        
                        <!-- Contenido -->
                        <div class="text-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">¿Cancelar registro?</h3>
                        <p class="text-gray-600 text-sm">
                            Los datos ingresados no se guardarán y se perderán.
                        </p>
                        </div>
                        
                        <!-- Botones -->
                        <div class="flex gap-3">
                        <button id="btn-cancelar-confirm" class="flex-1 py-3 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 text-sm transition">
                            Continuar editando
                        </button>
                        <button id="btn-confirmar-cancelar" class="flex-1 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 text-sm transition shadow">
                            Sí, cancelar
                        </button>
                        </div>
                    </div>
                    </div>
                `;

                // Insertar el modal en el DOM
                const modalElement = document.createElement('div');
                modalElement.innerHTML = modalConfirmacion;
                document.body.appendChild(modalElement);

                // Event listeners para los botones
                document.getElementById('btn-cancelar-confirm').onclick = () => {
                    document.body.removeChild(modalElement);
                };

                document.getElementById('btn-confirmar-cancelar').onclick = () => {
                    document.body.removeChild(modalElement);
                    this.cerrar_modal();
                };

                // Cerrar modal al hacer clic fuera
                modalElement.onclick = (e) => {
                    if (e.target === modalElement) {
                        document.body.removeChild(modalElement);
                    }
                };
            },

            cerrar_modal() {
                // Remover cualquier modal de error existente primero
                const modalesError = document.querySelectorAll('.fixed.z-\\[10000\\]');
                modalesError.forEach(modal => {
                    if (modal !== this.$el) {
                        document.body.removeChild(modal);
                    }
                });

                this.modal_visible = false;
                this.horario_seleccionado = null;
                this.resetear_formularios();

                // Restaurar scroll
                document.body.style.overflow = '';

                // Mostrar el footer nuevamente
                const footer = document.getElementById('main-footer');
                if (footer) {
                    footer.style.display = 'block';
                }

                // Mostrar botón de WhatsApp
                const botonWhatsapp = document.querySelector('.whatsapp-float');
                if (botonWhatsapp) botonWhatsapp.style.display = 'block';

                setTimeout(() => {
                    window.scrollTo(0, this.scroll_modal || 0);
                }, 1);
            },

            regresar_cursos() {
                window.location.href = './cursos';
            },

            resetear_formularios: function () {
                this.form_individual = {
                    nombre_completo: '',
                    correo: '',
                    telefono: '',
                    curso_id: this.curso_detalles?.ID_CURSO || '',
                    organizacion: '',
                    puesto: '',
                    experiencia: '',
                    requisitos: ''
                };

                this.form_empresa = {
                    nombre_empresa: '',
                    contacto_principal: {
                        nombre: '',
                        correo: '',
                        telefono: '',
                        participara: true
                    },
                    participantes: []
                };

                this.archivo_individual_nombre = '';
                this.tipo_registro = 'empresa';
            },

            seleccionar_archivo_individual(event) {
                const archivo = event.target.files[0];
                if (archivo) {
                    this.archivo_individual_nombre = archivo.name;
                }
            },

            agregar_participante() {
                this.form_empresa.participantes.push({
                    nombre: '',
                    correo: '',
                    telefono: ''
                });
            },

            eliminar_participante(index) {
                this.form_empresa.participantes.splice(index, 1);

                // Si se eliminó el último participante, el contacto principal DEBE participar
                if (this.form_empresa.participantes.length === 0) {
                    this.form_empresa.contacto_principal.participara = true;
                }
            },

            formatearFechasSimple(inicio, fin, tipo) {
                if (!inicio || !fin) return '';

                const meses = [
                    "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                    "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                ];

                const [iy, im, id] = inicio.split('-').map(Number);
                const [fy, fm, fd] = fin.split('-').map(Number);
                const start = new Date(iy, im - 1, id);
                const end = new Date(fy, fm - 1, fd);

                const fechasAgrupadas = {};
                let actual = new Date(start);

                // Usar el tipo explícitamente pasado como parámetro
                while (actual <= end) {
                    // Para sabatinos, solo mostramos sábados
                    if (tipo === "Sabatino" && actual.getDay() !== 6) {
                        actual.setDate(actual.getDate() + 1);
                        continue;
                    }

                    // Para otros tipos, mostramos todos los días
                    const dia = actual.getDate();
                    const mes = meses[actual.getMonth()];

                    if (!fechasAgrupadas[mes]) {
                        fechasAgrupadas[mes] = [];
                    }

                    // Evitar duplicados
                    if (!fechasAgrupadas[mes].includes(dia)) {
                        fechasAgrupadas[mes].push(dia);
                    }

                    actual.setDate(actual.getDate() + 1);
                }

                const etiquetas = [];
                for (const mes in fechasAgrupadas) {
                    const diasOrdenados = fechasAgrupadas[mes].sort((a, b) => a - b);
                    const dias = diasOrdenados.join(", ");
                    etiquetas.push(`${mes}: ${dias}`);
                }

                return etiquetas.join(', ');
            },

            formatearTelefono(telefono, campo) {
                // Eliminar todo excepto números
                let numeros = telefono.replace(/\D/g, '');

                // Limitar a 10 dígitos
                numeros = numeros.substring(0, 10);

                // Aplicar formato según la longitud
                if (numeros.length <= 3) {
                    return numeros;
                } else if (numeros.length <= 6) {
                    return `(${numeros.substring(0, 3)}) ${numeros.substring(3)}`;
                } else if (numeros.length <= 8) {
                    return `(${numeros.substring(0, 3)}) ${numeros.substring(3, 6)}-${numeros.substring(6)}`;
                } else {
                    return `(${numeros.substring(0, 3)}) ${numeros.substring(3, 6)}-${numeros.substring(6, 8)}-${numeros.substring(8)}`;
                }
            },

            // Método para manejar el input del teléfono
            onTelefonoInput(event, tipo, index = null) {
                const valorFormateado = this.formatearTelefono(event.target.value);
                event.target.value = valorFormateado;

                if (tipo === 'individual') {
                    this.form_individual.telefono = valorFormateado;
                } else if (tipo === 'empresa' && index !== null) {
                    this.form_empresa.participantes[index].telefono = valorFormateado;
                }
            },

            // Método para manejar el input del teléfono del contacto principal
            onTelefonoInputContacto(event) {
                const valorFormateado = this.formatearTelefono(event.target.value);
                event.target.value = valorFormateado;
                this.form_empresa.contacto_principal.telefono = valorFormateado;
            },

            ver_detalles_curso(id) {
                window.location.href = `./curso-detalles?id=${id}`;
            },

            // Método para cerrar el modal de registro
            modal_cancelar: function () {
                this.modal_visible = false;
                this.horario_seleccionado = null;
                document.body.style.overflow = '';
                const footer = document.getElementById('main-footer');
                if (footer) footer.style.display = '';
                const botonWhatsapp = document.querySelector('.whatsapp-float');
                if (botonWhatsapp) botonWhatsapp.style.display = '';
            },

            // Cerrar modal informativo
            cerrar_modal_info: function () {
                this.modal_info_visible = false;
                this.horario_seleccionado = null;
            },

            // Opción 1: Solicitar cotización (redirigir a cotizaciones)
            seleccionar_opcion_pago: function () {
                this.modal_info_visible = false;
                // Redirigir a la página de cotizaciones con el ID del curso
                window.location.href = `/cotizaciones.php?id=${this.curso_id}`;
            },

            // Opción 2: Inscripción directa (abrir modal de registro)
            seleccionar_opcion_inscripcion: async function () {
                this.modal_info_visible = false;
                this.modal_visible = true; // Abrir modal de registro
                this.tipo_registro = 'individual'; // Por defecto
                this.resetear_formularios();

                if (typeof userData !== 'undefined' && userData && userData.ID) {

                    // Usar directamente los datos de userData (sin petición HTTP)
                    const nombreCompleto = `${userData.NOMBRE?.trim() || ''} ${userData.APELLIDOS?.trim() || ''}`.trim();

                    // Pre-llenar formulario INDIVIDUAL
                    this.form_individual.nombre_completo = nombreCompleto;
                    this.form_individual.correo = userData.EMAIL || '';
                    this.form_individual.telefono = userData.TELEFONO || '';
                    this.form_individual.organizacion = userData.EMPRESA || '';

                    // Pre-llenar formulario EMPRESA (Contacto Principal)
                    this.form_empresa.contacto_principal.nombre = nombreCompleto;
                    this.form_empresa.contacto_principal.correo = userData.EMAIL || '';
                    this.form_empresa.contacto_principal.telefono = userData.TELEFONO || '';
                    this.form_empresa.nombre_empresa = userData.EMPRESA || '';
                } else {
                }

                // Bloquear scroll
                this.scroll_modal = window.scrollY;
                this.$nextTick(() => {
                    document.body.style.overflow = 'hidden';
                    const footer = document.getElementById('main-footer');
                    if (footer) footer.style.display = 'none';
                    const botonWhatsapp = document.querySelector('.whatsapp-float');
                    if (botonWhatsapp) botonWhatsapp.style.display = 'none';
                });
            },

            // Agregar participante a la lista
            agregar_participante: function () {
                this.form_empresa.participantes.push({
                    nombre: '',
                    correo: '',
                    telefono: ''
                });
            },

            // Eliminar participante de la lista
            eliminar_participante: function (index) {
                this.form_empresa.participantes.splice(index, 1);
            },

            // ===== MÉTODOS DEL FORMULARIO DE COTIZACIÓN =====

            // Opción 1: Solicitar cotización (abrir formulario)
            seleccionar_opcion_pago: async function () {
                this.modal_info_visible = false;
                this.modal_formulario = true;
                this.form.nombre_curso = this.curso_detalles?.NOMBRE_CURSO || '';
                this.form.id_curso = this.curso_detalles?.ID || '';

                // Cargar fechas disponibles
                this.cargarFechasDisponibles();

                // Si el usuario está logueado, pre-llenar sus datos
                if (typeof userData !== 'undefined' && userData && userData.ID) {
                    try {
                        // Hacer petición al backend para obtener datos actualizados del usuario
                        const response = await axios.post(
                            `${global_apiserver}/public/caler/editar-perfil/`,
                            {
                                nombre: `${userData.NOMBRE?.trim() || ''} ${userData.APELLIDOS?.trim() || ''}`,
                                apellidos: userData.APELLIDOS?.trim() || '',
                                usuario: userData.USUARIO?.trim() || '',
                                telefono: userData.TELEFONO || '',
                                empresa: userData.EMPRESA?.trim() || ''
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
                            // Pre-llenar los campos del formulario
                            this.form.nombre = user.nombre || '';
                            this.form.email = user.email || '';
                            this.form.telefono = user.telefono || '';
                            this.form.empresa = user.empresa || '';
                        } else {
                            console.warn("No se pudo cargar perfil:", response.data.message);
                        }
                    } catch (err) {
                        console.error("Error cargando perfil:", err);
                    }
                }
            },

            // Cargar fechas disponibles para el select
            cargarFechasDisponibles: function () {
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
            },

            // Cerrar modal de formulario
            cerrar_modal_formulario: function () {
                this.modal_formulario = false;
                this.modal_info_visible = true; // Volver al modal informativo
                this.limpiar_formulario();
            },

            // Enviar formulario
            enviar_formulario: function () {
                this.solicitar_curso();
                this.cerrar_modal_formulario();
                this.limpiar_formulario();
            },

            // Limpiar formulario
            limpiar_formulario: function () {
                this.form = {
                    nombre: "",
                    email: "",
                    telefono: "",
                    empresa: "",
                    modalidad: "",
                    participantes: 1,
                    pago_anticipado: "",
                    tipo_cliente: "Ambos",
                    nombre_curso: "",
                    id_curso: "",
                    id_fecha: ""
                };
            },

            // Solo números en teléfono
            soloNumeros: function () {
                this.form.telefono = this.form.telefono.replace(/\D/g, '').slice(0, 10);
            },

            // Formatear rango de fechas
            formatFechaRango: function (inicio, fin) {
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

            // ===== MÉTODOS DEL MODAL INFORMATIVO =====

            // Cerrar modal informativo
            cerrar_modal_info: function () {
                this.modal_info_visible = false;
                this.horario_seleccionado = null;
            },

            // Mostrar modal informativo
            mostrar_modal: function (horario) {
                // Usar el ID del horario como ID_FECHA directamente
                this.horario_seleccionado = {
                    ...horario,
                    ID_FECHA: horario.ID  // ← ID es ID_FECHA
                };

                // Mostrar modal informativo primero
                this.modal_info_visible = true;
            },

            // Método para cerrar el modal de registro
            modal_cancelar: function () {
                this.modal_visible = false;
                this.horario_seleccionado = null;
                document.body.style.overflow = '';
                const footer = document.getElementById('main-footer');
                if (footer) footer.style.display = '';
                const botonWhatsapp = document.querySelector('.whatsapp-float');
                if (botonWhatsapp) botonWhatsapp.style.display = '';
            },

            // Opción 2: Inscripción directa (abrir modal de registro)
            seleccionar_opcion_inscripcion: function () {
                this.modal_info_visible = false;
                this.modal_visible = true; // Abrir modal de registro
                this.tipo_registro = 'individual'; // Por defecto
                this.resetear_formularios();

                // Si el usuario está logueado, pre-llenar sus datos DIRECTAMENTE desde userData
                if (typeof userData !== 'undefined' && userData && userData.ID) {
                    const nombreCompleto = `${userData.NOMBRE?.trim() || ''} ${userData.APELLIDOS?.trim() || ''}`.trim();

                    // Pre-llenar formulario INDIVIDUAL
                    this.form_individual.nombre_completo = nombreCompleto;
                    this.form_individual.correo = userData.EMAIL || '';
                    this.form_individual.telefono = userData.TELEFONO || '';
                    this.form_individual.organizacion = userData.EMPRESA || '';

                    // Pre-llenar formulario EMPRESA (Contacto Principal)
                    this.form_empresa.contacto_principal.nombre = nombreCompleto;
                    this.form_empresa.contacto_principal.correo = userData.EMAIL || '';
                    this.form_empresa.contacto_principal.telefono = userData.TELEFONO || '';
                    this.form_empresa.nombre_empresa = userData.EMPRESA || '';
                }

                // Bloquear scroll
                this.scroll_modal = window.scrollY;
                this.$nextTick(() => {
                    document.body.style.overflow = 'hidden';
                    const footer = document.getElementById('main-footer');
                    if (footer) footer.style.display = 'none';
                    const botonWhatsapp = document.querySelector('.whatsapp-float');
                    if (botonWhatsapp) botonWhatsapp.style.display = 'none';
                });
            },

            // Formatear fechas simple para el modal informativo
            formatearFechasSimple: function (inicio, fin, tipo) {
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
                        month: "short",
                        year: "numeric",
                    });

                return f ? `${formato(i)} - ${formato(f)}` : formato(i);
            },

            // Método para formatear teléfono del contacto principal
            onTelefonoInputContacto(event) {
                const valorFormateado = this.formatearTelefono(event.target.value);
                event.target.value = valorFormateado;
                this.form_empresa.contacto_principal.telefono = valorFormateado;
            },

            agregar_participante: function () {
                this.form_empresa.participantes.push({
                    nombre: '',
                    correo: '',
                    telefono: ''
                });

                // Cuando se agrega el primer participante, el checkbox se habilita
                if (this.form_empresa.participantes.length === 1) {
                    // Por defecto, cuando hay participantes, el contacto principal NO participa
                    // pero el usuario puede cambiar esto
                    this.form_empresa.contacto_principal.participara = false;
                }
            },
        },

        watch:
        {
            horario_tipo(nuevo_valor) {
                if (this.curso_detalles?.ID) {
                    this.cargarHorariosPorTipo(this.curso_detalles.ID, nuevo_valor);
                }
            },

            modal_visible(val) {
                // Si actualizarBloqueo no existe, elimina esta línea o crea el método
                if (this.actualizarBloqueo && typeof this.actualizarBloqueo === 'function') {
                    this.actualizarBloqueo();
                }
            },

            // Watch para participantes: si no hay participantes, el contacto principal DEBE participar
            'form_empresa.participantes': {
                handler: function (newVal) {
                    if (!newVal || newVal.length === 0) {
                        // Si no hay participantes, forzar que el contacto principal participe
                        this.form_empresa.contacto_principal.participara = true;
                    }
                },
                deep: true
            }
        }
    });

window.app_curso_detalles = appinscripciones;