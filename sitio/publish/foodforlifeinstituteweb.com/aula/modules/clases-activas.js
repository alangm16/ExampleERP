// Configurar headers de axios
if(typeof axios !== 'undefined' && typeof global_token !== 'undefined')
{
    axios.defaults.headers.common['token'] = global_token;
    axios.defaults.headers.common['global_reposerver'] = global_reposerver;
    axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
}

var app = new Vue(
{
    el: '#vue-clasesactivas',
    data:
    {
        id_clase: '',
        id_fecha: '',
        titulo_clase: '',
        titulo_curso: '',
        categoria_curso: '',
        tareas: [],
        documentos: [],
        documentoSeleccionado: '',
        documentoSeleccionadoUrl: '',
        documentoSeleccionadoOffice: '',
        documentoSeleccionadoTitulo: '',
        documentoSeleccionadoDescripcion: '',
        documentoSeleccionadoPaginas: '',
        documentoSeleccionadoPeso: '',
        tareaSeleccionada: {},

        activeTab: 'documentos',
        documento_pdf: null,
        pdfs_cargados: [],
        nombre_documento_pdf: null,
        archivo_pdf: null,
        mostrarPreview: false,
        sessionData: {},
        tarjetaSeleccionada: null,
        tarjetaTareaSeleccionada: null,
        videos: [],
        tarjetaVideoSeleccionado: null,
        videoSeleccionadoUrl: '',
        videoSeleccionadoTitulo: '',
        videoSeleccionadoDuracion: '',
        videoSeleccionadoFecha: '',
        docLoadError: false,
        tareaSeleccionado: '',
        grabacionSeleccionado: '',
        quizzes: [],
        quizSeleccionado: '',
        quizSeleccionadoInfo: null,
        preguntasQuiz: [],
        respuestasQuiz: {},
        quizEnProgreso: false,
        quizCompletado: false,
        // Estados de carga
        cargandoDatos: false,
        errorCarga: false,
        maxIntentos: 50,
        intentosActuales: 0,
        respuestas_update_counter: 0,
        preguntaActualIndex: 0,
        totalPreguntasQuiz: 0,
        revisandoRespuestas: false,
        respuestasUsuario: {},
    },

    computed: {
        progreso_quiz() {
            this.respuestas_update_counter;
            
            if (!this.preguntasQuiz || this.preguntasQuiz.length === 0) {
                return { completadas: 0, total: 0 };
            }

            let completadas = 0;
            this.preguntasQuiz.forEach(pregunta => {
                const respuesta = this.respuestasQuiz[pregunta.ID];

                if (pregunta.TIPO === 'abierta') {
                    if (respuesta && respuesta.respuesta && respuesta.respuesta.trim() !== '') {
                        completadas++;
                    }
                } else {
                    if (respuesta && respuesta.id_respuesta) {
                        completadas++;
                    }
                }
            });

            return {
                completadas: completadas,
                total: this.preguntasQuiz.length
            };
        },
        preguntaActual() 
        {
            if(this.preguntasQuiz && this.preguntasQuiz.length > 0)
            {
                return this.preguntasQuiz[this.preguntaActualIndex];
            }
            return null;
        },
        pdfPreviewUrl() {
          return this.archivo_pdf
            ? URL.createObjectURL(this.archivo_pdf)
            : null;
        }
    },

    created()
    {
        this.checkSessionData();
    },

    mounted: async function()
    {
        // Obtener parámetros URL
        const url_params = new URLSearchParams(window.location.search);
        this.id_clase = url_params.get('id_clase');
        this.id_fecha = url_params.get('id_fecha');
        this.titulo_clase = url_params.get('titulo_clase');
        this.titulo_curso = url_params.get('curso');
        // Verificar dependencias críticas
        if(!this.verificarDependenciasCriticas())
        {
            return;
        }
        this.verificarConfiguracion();
    },

    methods:
    {
        verificarDependenciasCriticas()
        {
            const dependencias = {
                'jQuery ($)': typeof $ !== 'undefined',
                'axios': typeof axios !== 'undefined',
                'global_apiserver': typeof global_apiserver !== 'undefined',
                'global_token': typeof global_token !== 'undefined'
            };
            const faltantes = Object.entries(dependencias)
                .filter(([nombre, disponible]) => !disponible)
                .map(([nombre]) => nombre);
            if(faltantes.length > 0)
            {
                this.mostrarErrorDependencias(faltantes);
                return false;
            }
            return true;
        },
        mostrarErrorDependencias(faltantes)
        {
            const mensaje = `Dependencias faltantes: ${faltantes.join(', ')}`;
            if(typeof Swal !== 'undefined')
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error crítico',
                    text: mensaje,
                    footer: 'La página no puede funcionar sin estas dependencias'
                });
            }
            else
            {
                toastr('ERROR CRÍTICO: ' + mensaje);
            }
        },

        checkSessionData: async function()
        {
            if(window.sessionData && typeof window.sessionData === 'object' && window.sessionData.usuario)
            {
                this.sessionData = window.sessionData;
                if(!this.verificarConfiguracion())
                {
                    return;
                }
                try
                {
                    this.cargandoDatos = true;
                    await Promise.all([
                        this.obtener_tareas_documentos(),
                        this.obtener_grabaciones(),
                        this.obtener_quizzes_clase()
                    ]);
                    this.cargandoDatos = false;
                    await this.go_to_selected_item();
                }
                catch (error)
                {
                    this.cargandoDatos = false;
                    this.errorCarga = true;
                    this.mostrarErrorCarga(error);
                }
            }
            else
            {
                this.intentosActuales++;
                if(this.intentosActuales >= this.maxIntentos)
                {
                    this.mostrarErrorSessionTimeout();
                    return;
                }
                // Reintentar después de 100ms
                setTimeout(() => this.checkSessionData(), 100);
            }
        },

        mostrarErrorSessionTimeout()
        {
            if(typeof Swal !== 'undefined')
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error de sesión',
                    text: 'No se pudieron cargar los datos de sesión. Por favor, recarga la página o inicia sesión nuevamente.',
                    confirmButtonText: 'Recargar página',
                    allowOutsideClick: false
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        location.reload();
                    }
                });
            }
            else
            {
                if(confirm('Error de sesión. ¿Deseas recargar la página?'))
                {
                    location.reload();
                }
            }
        },

        async obtener_tareas_documentos()
        {
            try
            {
                if(!this.id_clase || !this.sessionData.usuario?.ID_USUARIO)
                {
                    throw new Error('Datos incompletos: id_clase o ID_USUARIO faltante');
                }
                const url = `${global_apiserver}/public/webinars/cursos/clases/tareas_documentos/?id_clase=${this.id_clase}&id_alumno=${this.sessionData.usuario.ID_USUARIO}`;
                const res_cursos = await axios.get(url);
                if(res_cursos.data && res_cursos.data.response === 'success')
                {
                    const datos = res_cursos.data.data ||
                    {};
                    const tareas_nuevas = datos.tareas || [];
                    const documentos_nuevos = datos.documentos || [];

                    if(datos.info_curso && datos.info_curso.length > 0)
                    {
                        this.categoria_curso = datos.info_curso[0].CATEGORIA || 'Taller';
                        this.titulo_curso = datos.info_curso[0].CURSO_NOMBRE || this.titulo_curso;
                    }

                    this.tareas = tareas_nuevas;
                    this.documentos = documentos_nuevos;
                    // Forzar reactividad de Vue
                    this.$forceUpdate();
                    // Precargar documentos si existen
                    if(this.documentos.length > 0)
                    {
                        this.precargar_documentos();
                    }
                    // Procesar fechas de tareas si existen
                    if(this.tareas.length > 0)
                    {
                        this.procesarFechasTareas();
                    }
                }
                else
                {
                    this.tareas = [];
                    this.documentos = [];
                    if(res_cursos.data?.message && !res_cursos.data.message.includes('No se encontraron'))
                    {
                        this.mostrarErrorCarga(new Error(res_cursos.data.message));
                    }
                }
            }
            catch (error)
            {
                this.tareas = [];
                this.documentos = [];
                this.mostrarErrorCarga(error);
            }
        },

        async obtener_grabaciones()
        {
            try
            {
                if(!this.id_clase)
                {
                    throw new Error('id_clase requerido para obtener grabaciones');
                }
                const url = `${global_apiserver}/public/webinars/cursos/grabaciones/?id_clase=${this.id_clase}`;
                const recursos_videos = await axios.get(url);
                if(recursos_videos.data && recursos_videos.data.data)
                {
                    this.videos = recursos_videos.data.data || [];
                }
                else
                {
                    this.videos = [];
                }
            }
            catch (error)
            {
                this.videos = [];
            }
        },

        async obtener_quizzes_clase()
        {
            try
            {
                if(!this.id_clase || !this.id_fecha || !this.sessionData.usuario?.ID_USUARIO)
                {
                    throw new Error('id_clase, id_fecha e ID_USUARIO requeridos para obtener quizzes');
                }
                const url = `${global_apiserver}/public/webinars/cursos/clases/quizzes_por_clase/?id_webinar=${this.id_fecha}&id_clase=${this.id_clase}&id_usuario=${this.sessionData.usuario.ID_USUARIO}`;
                const recursos_quizzes = await axios.get(url);
                if(recursos_quizzes.data && recursos_quizzes.data.response === 'success')
                {
                    this.quizzes = recursos_quizzes.data.data || [];
                    // Procesar fechas de quizzes si existen
                    if(this.quizzes.length > 0)
                    {
                        this.procesarFechasQuizzes();
                    }
                }
                else
                {
                    this.quizzes = [];
                }
            }
            catch (error)
            {
                this.quizzes = [];
            }
        },

        procesarFechasQuizzes()
        {
            if(!this.quizzes || this.quizzes.length === 0) return;
            this.quizzes.forEach((quiz, index) =>
            {
                try
                {
                    // Formatear fecha de entrega si existe
                    if(quiz.FECHA_ENTREGA)
                    {
                        let fecha = new Date(quiz.FECHA_ENTREGA);
                        const meses = [
                            "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                        ];
                        let dia = fecha.getDate();
                        let nombre_mes = meses[fecha.getMonth()];
                        let año = fecha.getFullYear();
                        quiz.FECHA_ENTREGA_FORMATEADA = `${dia} de ${nombre_mes} de ${año}`;
                    }

                    // Formatear fecha de fin si existe para mostrar vencimiento
                    if(quiz.FECHA_FIN)
                    {
                        let fecha = new Date(quiz.FECHA_FIN);
                        const meses = [
                            "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                        ];
                        let dia = fecha.getDate();
                        let nombre_mes = meses[fecha.getMonth()];
                        let año = fecha.getFullYear();
                        quiz.FECHA_FIN_FORMATEADA = `${dia} de ${nombre_mes} de ${año}`;
                        
                        // Verificar si está vencido
                        let now = new Date();
                        if(now > fecha && !quiz.ENTREGADO)
                        {
                            quiz.VENCIDO = true;
                        }
                        else
                        {
                            quiz.VENCIDO = false;
                        }
                    }
                }
                catch (error)
                {
                    // Error procesando fecha de quiz
                }
            });
        },
        // Limpiar solo el input de archivo
        vaciarInput()
        {
            try
            {
                if(this.$refs.fileInput && this.$refs.fileInput.value !== undefined)
                {
                    this.$refs.fileInput.value = '';
                }
            }
            catch (error)
            {
                // Error silencioso
            }
        },

        verificarConfiguracion()
        {
            const configuracion = {
                global_apiserver: typeof global_apiserver !== 'undefined' ? global_apiserver : null,
                global_token: typeof global_token !== 'undefined' ? global_token : null,
                global_reposerver: typeof global_reposerver !== 'undefined' ? global_reposerver : null,
                GLOBAL_SESION: typeof GLOBAL_SESION !== 'undefined' ? GLOBAL_SESION : null,
                axios: typeof axios !== 'undefined' ? 'Disponible' : 'No disponible'
            };
            const elementos_faltantes = [];
            if(!configuracion.global_apiserver) elementos_faltantes.push('global_apiserver');
            if(!configuracion.global_token) elementos_faltantes.push('global_token');
            if(configuracion.axios === 'No disponible') elementos_faltantes.push('axios');
            if(elementos_faltantes.length > 0)
            {
                this.mostrarErrorConfiguracion(elementos_faltantes);
                return false;
            }
            return true;
        },

        mostrarErrorConfiguracion(elementosFaltantes)
        {
            const mensaje = `Faltan elementos críticos: ${elementosFaltantes.join(', ')}`;
            if(typeof Swal !== 'undefined')
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error de configuración',
                    text: mensaje,
                    footer: 'Verifica la configuración del ambiente de testing'
                });
            }
            else
            {
                toastr('ERROR DE CONFIGURACIÓN: ' + mensaje);
            }
        },

        visualizar_documento: async function(index, document)
        {
            var extension = document.toLowerCase();
            var es_documento_office = /\.(docx|pptx|xlsx)$/i.test(extension);
            var es_pdf = /\.pdf$/i.test(extension);
            var es_imagen = /\.(png|jpg|jpeg)$/i.test(extension);
            var es_enlace_externo = /^https?:\/\//i.test(extension);
            // Abrir enlaces externos
            if(es_enlace_externo)
            {
                window.open(document);
                return;
            }
            if(this.tarjetaSeleccionada === index)
            {
                // Deseleccionar documento actual
                this.tarjetaSeleccionada = null;
                this.documentoSeleccionado = '';
                this.documentoSeleccionadoOffice = '';
                this.documentoSeleccionadoTitulo = '';
                this.documentoSeleccionadoDescripcion = '';
            }
            else
            {
                // Seleccionar nuevo documento
                this.tarjetaSeleccionada = index;
                const doc_actual = this.documentos[index];
                if(doc_actual)
                {
                    this.documentoSeleccionadoTitulo = doc_actual.TITULO || 'Documento sin título';
                    this.documentoSeleccionadoDescripcion = doc_actual.DESCRIPCION || '';
                    this.documentoSeleccionadoPaginas = doc_actual.PAGINAS || 'N/A';
                    this.documentoSeleccionadoPeso = doc_actual.PESO || 'N/A';
                }
                // Configurar visualización según tipo de documento
                if(es_documento_office)
                {
                    this.documentoSeleccionado = '';
                    this.documentoSeleccionadoOffice = `https://view.officeapps.live.com/op/embed.aspx?src=${global_reposerver}/public/${document}`;
                    this.documentoSeleccionadoUrl = `${global_reposerver}/public/${document}`;
                }
                else if(es_pdf)
                {
                    this.documentoSeleccionadoOffice = '';
                    const idx = this.pdfs_cargados.findIndex((element) => element.DOC == document);
                    if(idx !== -1)
                    {
                        this.documentoSeleccionado = this.pdfs_cargados[idx].SRC;
                    }
                    else
                    {
                        this.documentoSeleccionado = `${global_reposerver}/public/${document}`;
                    }
                    this.documentoSeleccionadoUrl = `${global_reposerver}/public/${document}`;
                }
                else if(es_imagen)
                {
                    this.documentoSeleccionadoOffice = '';
                    this.documentoSeleccionado = `${global_reposerver}/public/${document}`;
                    this.documentoSeleccionadoUrl = this.documentoSeleccionado;
                }
            }
            this.vaciarInput();
        },

        procesarFechasTareas()
        {
            if(!this.tareas || this.tareas.length === 0) return;
            let conteo_pendientes = 0;
            this.tareas.forEach((tarea, index) =>
            {
                try
                {
                    let fecha = new Date(tarea.FECHA_ENTREGA);
                    const meses = [
                        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                    ];
                    let dia = fecha.getDate();
                    let nombre_mes = meses[fecha.getMonth()];
                    let año = fecha.getFullYear();
                    fecha = `${dia + 1} de ${nombre_mes} de ${año}`;
                    tarea.FECHA_ENTREGA = fecha;
                    let now = new Date();
                    let dia_1 = now.getDate();
                    let nombre_mes1 = meses[now.getMonth()];
                    let año1 = now.getFullYear();
                    now = `${dia_1} de ${nombre_mes1} de ${año1}`;
                    // Verificar urgencia de tarea
                    if((now == fecha || now > fecha) && !tarea.ENTREGADA)
                    {
                        tarea.URGENCIA = true;
                        conteo_pendientes++;
                    }
                    else
                    {
                        tarea.URGENCIA = false;
                    }
                    // Formatear hora de entrega
                    if(tarea.HORA_ENTREGA)
                    {
                        let hora = tarea.HORA_ENTREGA;
                        let [horaCompleta, minutos] = hora.split(':');
                        tarea.HORA_ENTREGA = horaCompleta + ':' + minutos;
                    }
                }
                catch (error)
                {
                    // Error procesando fecha de tarea
                }
            });
            // Notificar tareas pendientes
            if(conteo_pendientes > 0 && typeof Swal !== 'undefined')
            {
                Swal.fire("¡Que no se te pase!", "Tienes " + conteo_pendientes + " tarea(s) pendiente(s) por entregar.", "warning");
            }
        },

        mostrarErrorCarga(error)
        {
            const mensaje = error.response?.data?.message || error.message || 'Error desconocido';
            if(typeof Swal !== 'undefined')
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error al cargar datos',
                    text: mensaje,
                    footer: 'Verifica tu conexión e intenta nuevamente'
                });
            }
            else
            {
                toastr('Error al cargar datos: ' + mensaje);
            }
        },

        visualizar_grabaciones: async function(index, video)
        {
            if(this.tarjetaVideoSeleccionado == index)
            {
                // Deseleccionar video
                this.tarjetaVideoSeleccionado = null;
                this.videoSeleccionadoUrl = '';
                this.videoSeleccionadoTitulo = '';
                this.videoSeleccionadoDuracion = '';
                this.videoSeleccionadoFecha = '';
            }
            else
            {
                // Seleccionar nuevo video
                this.tarjetaVideoSeleccionado = index;
                this.videoSeleccionadoUrl = video.ENLACE;
                this.videoSeleccionadoTitulo = video.TITULO || 'Video sin título';
                this.videoSeleccionadoDuracion = video.DURACION || 'N/A';
                this.videoSeleccionadoFecha = video.FECHA || 'N/A';
            }
            this.vaciarInput();
        },

        visualizar_tarea: async function(index, tarea)
        {
            if(this.tarjetaTareaSeleccionada === index)
            {
                // Deseleccionar tarea
                this.tarjetaTareaSeleccionada = null;
                this.tareaSeleccionada = {};
            }
            else
            {
                // Seleccionar nueva tarea
                this.tarjetaTareaSeleccionada = index;
                this.tareaSeleccionada = tarea;
            }
            this.vaciarInput();
        },

        iniciar_quiz()
        {
            if(this.quizSeleccionadoInfo && !this.quizSeleccionadoInfo.ENTREGADO)
            {
                this.quizEnProgreso = true;
                this.preguntaActualIndex = 0;
                this.totalPreguntasQuiz = this.preguntasQuiz.length;
            }
        },

        pregunta_anterior()
        {
            if(this.preguntaActualIndex > 0)
            {
                this.preguntaActualIndex--;
            }
        },

        pregunta_siguiente()
        {
            if(this.preguntaActualIndex < this.preguntasQuiz.length - 1)
            {
                this.preguntaActualIndex++;
            }
        },

        visualizar_quiz: async function(index, quiz)
        {
            if(this.quizSeleccionado === index)
            {
                this.deseleccionar_quiz();
            }
            else
            {
                this.quizSeleccionado = index;
                this.quizSeleccionadoInfo = quiz;
                this.preguntasQuiz = [];
                this.respuestasQuiz = {};
                this.quizEnProgreso = false;
                this.quizCompletado = false;
                this.preguntaActualIndex = 0;
                this.revisandoRespuestas = false;

                await this.cargar_preguntas_quiz(quiz.ID_QUIZZ);
            }
            this.vaciarInput();
        },

        deseleccionar_quiz()
        {
            this.quizSeleccionado = null;
            this.quizSeleccionadoInfo = null;
            this.preguntasQuiz = [];
            this.respuestasQuiz = {};
            this.quizEnProgreso = false;
            this.quizCompletado = false;
        },

        async cargar_preguntas_quiz(id_quiz)
        {
            const url = `${global_apiserver}/public/webinars/cursos/clases/quiz_preguntas/?id_quiz=${id_quiz}`;
            const response = await axios.get(url);

            if(response.data && response.data.response === 'success')
            {
                this.preguntasQuiz = response.data.data || [];
                this.totalPreguntasQuiz = this.preguntasQuiz.length;
                this.inicializar_respuestas();
            }
            else
            {
                this.preguntasQuiz = [];
                this.totalPreguntasQuiz = 0;
            }
        },

        inicializar_respuestas()
        {
            this.respuestasQuiz = {};
            this.respuestas_update_counter = 0;
            if(this.preguntasQuiz && this.preguntasQuiz.length > 0)
            {
                this.preguntasQuiz.forEach((pregunta, index) =>
                {
                    this.respuestasQuiz[pregunta.ID] = {
                        id_pregunta: pregunta.ID,
                        respuesta: '',
                        id_respuesta: null,
                        tipo: pregunta.TIPO || 'opcion_multiple'
                    };
                });
            }
        },


        seleccionar_respuesta(id_pregunta, id_respuesta, texto_respuesta)
        {
            if(this.respuestasQuiz[id_pregunta])
            {
                const nueva_respuesta = {
                    id_pregunta: id_pregunta,
                    respuesta: texto_respuesta,
                    id_respuesta: id_respuesta,
                    tipo: this.respuestasQuiz[id_pregunta].tipo || 'opcion_multiple'
                };

                this.$set(this.respuestasQuiz, id_pregunta, nueva_respuesta);
                this.respuestas_update_counter++;
            }
        },

        // Método para manejar respuestas de preguntas abiertas
        actualizar_respuesta_abierta(id_pregunta, texto_respuesta)
        {
            if(this.respuestasQuiz[id_pregunta])
            {
                const nueva_respuesta = {
                    id_pregunta: id_pregunta,
                    respuesta: texto_respuesta,
                    id_respuesta: null,
                    tipo: this.respuestasQuiz[id_pregunta].tipo || 'abierta'
                };
                
                this.$set(this.respuestasQuiz, id_pregunta, nueva_respuesta);
                this.respuestas_update_counter++;
            }
        },

        async enviar_quiz()
        {
            if(!this.quizSeleccionadoInfo)
            {
                Swal.fire('Error', 'No hay un quiz seleccionado', 'error');
                return;
            }

            if(!this.sessionData || !this.sessionData.usuario || !this.sessionData.usuario.ID_USUARIO)
            {
                Swal.fire('Error', 'No se encontró información del usuario', 'error');
                return;
            }

            const preguntas_sin_responder = this.preguntasQuiz.filter(pregunta => {
                const respuesta = this.respuestasQuiz[pregunta.ID];

                if(pregunta.TIPO === 'abierta')
                {
                    const sin_respuesta = !respuesta || !respuesta.respuesta || respuesta.respuesta.trim() === '';
                    return sin_respuesta;
                }
                else
                {
                    const sin_respuesta = !respuesta || !respuesta.id_respuesta;
                    return sin_respuesta;
                }
            });

            if(preguntas_sin_responder.length > 0)
            {
                Swal.fire('Quiz incompleto', `Tienes ${preguntas_sin_responder.length} pregunta(s) sin responder`, 'warning');
                return;
            }

            // Confirmar envío
            const result = await Swal.fire({
                title: '¿Enviar quiz?',
                text: 'Una vez enviado, no podrás modificar tus respuestas',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, enviar',
                cancelButtonText: 'Cancelar'
            });

            if(!result.isConfirmed)
            {
                return;
            }

            try
            {
                const respuestas_array = Object.values(this.respuestasQuiz);
                
                const data = {
                    id_quiz: this.quizSeleccionadoInfo.ID_QUIZZ,
                    id_usuario: this.sessionData.usuario.ID_USUARIO,
                    respuestas: respuestas_array
                };

                const response = await axios.post(`${global_apiserver}/public/webinars/cursos/clases/quiz_respuestas/`, data);
                
                if(response.data && response.data.response === 'success')
                {
                    this.quizCompletado = true;
                    this.quizEnProgreso = false; // Marcar como completado
                    
                    Swal.fire({
                        title: '¡Quiz completado!',
                        html: `Tu calificación es: <strong>${response.data.data.calificacion}%</strong><br>
                               Respuestas correctas: ${response.data.data.respuestas_correctas}/${response.data.data.total_preguntas}`,
                        icon: 'success',
                        confirmButtonText: 'Entendido'
                    });

                    // Actualizar la información del quiz seleccionado
                    this.quizSeleccionadoInfo.ENTREGADO = 1;
                    this.quizSeleccionadoInfo.CALIFICACION = response.data.data.respuestas_correctas;
                    this.quizSeleccionadoInfo.FECHA_ENTREGA = new Date().toISOString();
                    this.quizSeleccionadoInfo.FECHA_ENTREGA_FORMATEADA = this.formatearFecha(new Date().toISOString());

                    // Actualizar la lista de quizzes
                    const quizIndex = this.quizzes.findIndex(q => q.ID_QUIZZ === this.quizSeleccionadoInfo.ID_QUIZZ);
                    if(quizIndex !== -1)
                    {
                        this.quizzes[quizIndex] = { ...this.quizSeleccionadoInfo };
                    }
                }
                else
                {
                    Swal.fire('Error', 'No se pudo enviar el quiz. Inténtalo de nuevo.', 'error');
                }
            }
            catch (error)
            {
                let errorMessage = 'Error al enviar el quiz';
                if(error.response && error.response.data && error.response.data.message)
                {
                    errorMessage = error.response.data.message;
                }
                else if(error.message)
                {
                    errorMessage = error.message;
                }
                
                Swal.fire('Error', errorMessage, 'error');
            }
        },

        cancelar_quiz()
        {
            if(!this.quizSeleccionadoInfo)
            {
                return;
            }
            
            this.quizEnProgreso = false;
            this.quizCompletado = false;
            this.respuestasQuiz = {};
            this.inicializar_respuestas();
        },

        // Método para verificar si el botón de envío debe estar habilitado
        puedeEnviarQuiz()
        {
            const progreso = this.progreso_quiz;
            return progreso.completadas >= progreso.total && progreso.total > 0;
        },

        ver_mis_respuestas() 
        {
            this.revisandoRespuestas = true;
            this.preguntaActualIndex = 0;

            if(this.preguntasQuiz.length === 0)
            {
                this.cargar_preguntas_quiz(this.quizSeleccionadoInfo.ID_QUIZZ);
            }
            this.cargar_respuestas_usuario();
        },

        async cargar_respuestas_usuario()
        {
            const url = `${global_apiserver}/public/webinars/cursos/clases/quiz_respuestas_usuario/?id_quiz=${this.quizSeleccionadoInfo.ID_QUIZZ}&id_usuario=${this.sessionData.usuario.ID_USUARIO}`;
            const response = await axios.get(url);
        
            if(response.data && response.data.response === 'success')
            {
                this.respuestasUsuario = response.data.data || {};
            }
            else
            {
                this.respuestasUsuario = {};
            }
        },
        
        cerrar_revision()
        {
            this.revisandoRespuestas = false;
            this.preguntaActualIndex = 0;
        },
        
        calcularPorcentaje(calificacion, total) 
        {
            if (!calificacion || !total || total === 0) return 0;

            let correctas;
            if(typeof calificacion === 'string' && calificacion.includes('/'))
            {
                correctas = parseInt(calificacion.split('/')[0]);
            }
            else
            {
                correctas = parseInt(calificacion);
            }

            return Math.round((correctas / total) * 100);
        },

        obtenerCorrectas(calificacion)
        {
            if(!calificacion) return '0';
            if(typeof calificacion === 'string' && calificacion.includes('/'))
            {
                return calificacion.split('/')[0];
            }
            return calificacion.toString();
        },

        esRespuestaCorrecta(preguntaId)
        {
            const respuestaUsuario = this.respuestasUsuario[preguntaId];
            if(!respuestaUsuario) return false;
            return respuestaUsuario.es_correcta == 1;
        },
        
        obtenerRespuestaCorrecta(preguntaId)
        {
            const pregunta = this.preguntasQuiz.find(p => p.ID === preguntaId);
            if(pregunta && pregunta.TIPO === 'abierta')
            {
                const respuestaCorrecta = pregunta.RESPUESTAS?.find(r => r.CORRECTA == 1);
                return respuestaCorrecta ? respuestaCorrecta.RESPUESTA : 'No disponible';
            }
            return 'No disponible';
        },
        
        /*getAnswerClass(respuestaId, preguntaId) {
            const respuestaUsuario = this.respuestasUsuario[preguntaId];
            const pregunta = this.preguntasQuiz.find(p => p.ID === preguntaId);
            const respuesta = pregunta?.RESPUESTAS?.find(r => r.ID === respuestaId);
            const esCorrecta = respuesta?.CORRECTA == 1;
            const esUsuario = respuestaUsuario && this.esRespuestaUsuario(respuestaId, preguntaId);
            
            if (esCorrecta && esUsuario) {
                return 'correct-user-answer';
            } else if (esCorrecta) {
                return 'correct-answer';
            } else if (esUsuario) {
                return 'incorrect-user-answer';
            }
            return '';
        },*/
        
        esRespuestaUsuario(respuestaId, preguntaId)
        {
            const respuestaUsuario = this.respuestasUsuario[preguntaId];
            if(!respuestaUsuario) return false;
            const pregunta = this.preguntasQuiz.find(p => p.ID === preguntaId);
            if(pregunta && pregunta.TIPO === 'opcion_multiple')
            {
                const respuestaCoincide = pregunta.RESPUESTAS?.find(r =>
                    r.ID === respuestaId && r.RESPUESTA === respuestaUsuario.respuesta
                );
                return !!respuestaCoincide;
            }

            return pregunta && pregunta.TIPO === 'abierta';
        },
        
        obtenerRespuestaUsuario(preguntaId)
        {
            const respuestaUsuario = this.respuestasUsuario[preguntaId];
            return respuestaUsuario ? respuestaUsuario.respuesta : '';
        },

        get_quiz_status_class(quiz)
        {
            if(quiz.ENTREGADO)
            {
                return 'contenedor-quiz-estado-completado';
            }
            else if(quiz.VENCIDO)
            {
                return 'contenedor-quiz-estado-atrasada';
            }
            else
            {
                return 'contenedor-quiz-estado-pendiente';
            }
        },

        get_quiz_status_icon(quiz)
        {
            if(quiz.ENTREGADO)
            {
                return 'icon-circle-check-big';
            }
            else if(quiz.VENCIDO)
            {
                return 'icon-circle-alert';
            }
            else
            {
                return 'icon-clock';
            }
        },

        get_quiz_status_text(quiz)
        {
            if(quiz.ENTREGADO)
            {
                return 'Completado';
            }
            else if(quiz.VENCIDO)
            {
                return 'Atrasado';
            }
            else
            {
                return 'Pendiente';
            }
        },

        get_quiz_status_icon_class(quiz)
        {
            if(quiz.ENTREGADO)
            {
                return 'contenedor-quiz-icono-completado';
            }
            else if(quiz.VENCIDO)
            {
                return 'contenedor-quiz-icono-atrasada';
            }
            else
            {
                return 'contenedor-quiz-icono-pendiente';
            }
        },

        getUserAnswerClass(preguntaId)
        {
            if(this.esRespuestaCorrecta(preguntaId))
            {
                return 'correct-user-answer';
            }
            else
            {
                return 'incorrect-user-answer';
            }
        },

        obtenerRespuestasCorrectas(preguntaId)
        {
            const pregunta = this.preguntasQuiz.find(p => p.ID === preguntaId);
            if(pregunta && pregunta.TIPO === 'opcion_multiple')
            {
                return pregunta.RESPUESTAS?.filter(r => r.CORRECTA == 1) || [];
            }
            return [];
        },

        get_quiz_icono_contenedor_class(quiz)
        {
            if(quiz.ENTREGADO)
            {
                return 'quiz-icono-contenedor-completado';
            }
            else if(quiz.VENCIDO)
            {
                return 'quiz-icono-contenedor-atrasado';
            }
            else
            {
                return 'quiz-icono-contenedor-pendiente';
            }
        },

        get_quiz_card_class(quiz)
        {
            if(quiz.ENTREGADO)
            {
                return 'quiz-card-completado';
            }
            else if(quiz.VENCIDO)
            {
                return 'quiz-card-atrasado';
            }
            else
            {
                return 'quiz-card-pendiente';
            }
        },

        formatearFecha: function(fecha)
        {
            if(!fecha) return '';
            try
            {
                const fecha_obj = new Date(fecha);
                const meses = [
                    "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                    "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                ];
                const dia = fecha_obj.getDate();
                const mes = meses[fecha_obj.getMonth()];
                const año = fecha_obj.getFullYear();
                return `${dia} de ${mes} de ${año}`;
            }
            catch (error)
            {
                return fecha;
            }
        },
        // Precargar documentos PDF para visualización
        precargar_documentos: function()
        {
            this.pdfs_cargados = this.documentos.map((doc, index) =>
            {
                if(/\.pdf$/i.test(doc.DOCUMENTO_ADJUNTO))
                {
                    const id = `documento_${index}`;
                    return {
                        ID: id,
                        SRC: `https://docs.google.com/gview?url=${global_reposerver}/public/${doc.DOCUMENTO_ADJUNTO}&embedded=true`,
                        DOC: doc.DOCUMENTO_ADJUNTO
                    };
                }
                return null;
            }).filter(item => item !== null);
        },

        abrir_documento: async function(document)
        {
            window.open(`${global_reposerver}/public/${document}`);
        },

        cargarDocumento(event)
        {
            const file = event.target.files[0];

            this.archivo_pdf = file;
            this.mostrarPreview = false;
            if(file)
            {
                if(typeof Swal !== 'undefined')
                {
                    Swal.fire(
                    {
                        title: 'Subiendo archivo...',
                        text: 'Por favor espera mientras se carga tu documento.',
                        allowOutsideClick: false,
                        heightAuto: false,
                        scrollbarPadding: false,
                        didOpen: () =>
                        {
                            Swal.showLoading();
                        }
                    });
                }
                const form_data = new FormData();
                form_data.append('myFile', file);
                axios.post(`${global_apiserver}/public/repository/upload/`, form_data, { headers: { 'token': global_token, 'sesion': GLOBAL_SESION } })
                    .then(response => response.data)
                    .then(data =>
                    {
                        if(data.response === 'ok')
                        {
                            this.documento_pdf = data.filename;
                            this.nombre_documento_pdf = data.originName;
                            if(typeof Swal !== 'undefined')
                            {
                                Swal.fire(
                                {
                                    icon: 'success',
                                    title: '¡Excelente!',
                                    text: 'Documento subido con éxito, ya puedes entregar tu tarea',
                                    confirmButtonText: 'OK',
                                    timer: 4000,
                                    timerProgressBar: true,
                                    heightAuto: false,
                                    scrollbarPadding: false
                                });
                            }
                        }
                        else
                        {
                            if(typeof Swal !== 'undefined')
                            {
                                Swal.fire("¡Error!", data.message, "error");
                            }
                        }
                    })
                    .catch(error =>
                    {
                        if(typeof Swal !== 'undefined')
                        {
                            Swal.fire("¡Error!", "Error al subir el archivo", "error");
                        }
                    });
            }
        },
        entregar_tarea: async function(tarea)
        {
            // Validar si la tarea requiere entrega
            if((tarea.CALIFICACION == '1' || tarea.CALIFICACION == 1) && this.documento_pdf == null && this.nombre_documento_pdf == null)
            {
                if(typeof Swal !== 'undefined')
                {
                    return Swal.fire(
                    {
                        icon: 'warning',
                        title: '¡Entrega vacía!',
                        text: 'Esta tarea requiere de una entrega.'
                    });
                }
            }
            let send_data = {
                ID_TAREA: tarea.ID,
                DOCUMENTO_ADJUNTO: this.documento_pdf,
                NOMBRE_DOCUMENTO: this.nombre_documento_pdf,
                ID_USUARIO: this.sessionData.usuario.ID_USUARIO
            };
            try
            {
                const response = await axios.post(`${global_apiserver}/public/webinars/cursos/clases/post_tarea/`, send_data);
                if(response.data.response == "success")
                {
                    if(typeof Swal !== 'undefined')
                    {
                        Swal.fire("¡Excelente!", "Tarea entregada con éxito", "success")
                            .then((result) =>
                            {
                                if(result.isConfirmed)
                                {
                                    location.reload();
                                }
                            });
                    }
                }
                else
                {
                    if(typeof Swal !== 'undefined')
                    {
                        Swal.fire("¡Error!", "Error al entregar la tarea, por favor intente de nuevo", "error");
                    }
                }
            }
            catch (error)
            {
                if(typeof Swal !== 'undefined')
                {
                    Swal.fire("¡Error!", "Error al entregar la tarea", "error");
                }
            }
        },
        remplazar_archivo_tarea: async function(tarea)
        {
            const { value: file } = await Swal.fire({
                title: 'Remplazar archivo',
                text: 'Selecciona el nuevo archivo para tu tarea',
                input: 'file',
                inputAttributes: {
                    'accept': 'application/pdf,.pdf',
                    'aria-label': 'Sube tu nuevo archivo'
                },
                showCancelButton: true,
                confirmButtonText: 'Subir',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#3B82F6'
            });
            if(file)
            {
                Swal.fire({
                    title: 'Subiendo archivo...',
                    text: 'Por favor espera mientras se carga tu documento.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                const form_data = new FormData();
                form_data.append('myFile', file);
                try
                {
                    const response = await axios.post(`${global_apiserver}/public/repository/upload/`, form_data, { 
                        headers: { 'token': global_token, 'sesion': GLOBAL_SESION } 
                    });
                    if(response.data.response === 'ok')
                    {
                        let send_data = {
                            ID_TAREA: tarea.ID,
                            DOCUMENTO_ADJUNTO: response.data.filename,
                            NOMBRE_DOCUMENTO: response.data.originName,
                            ID_USUARIO: this.sessionData.usuario.ID_USUARIO
                        };
                        const update_response = await axios.post(`${global_apiserver}/public/webinars/cursos/clases/post_tarea/`, send_data);
                        if(update_response.data.response == "success")
                        {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Archivo remplazado!',
                                text: 'Tu archivo ha sido actualizado correctamente',
                                confirmButtonColor: '#3B82F6'
                            }).then(() => {
                                location.reload();
                            });
                        }
                        else
                        {
                            Swal.fire("¡Error!", "Error al actualizar la tarea", "error");
                        }
                    }
                    else
                    {
                        Swal.fire("¡Error!", response.data.message, "error");
                    }
                }
                catch(error)
                {
                    Swal.fire("¡Error!", "Error al subir el archivo", "error");
                }
            }
        },
        ver_archivo_tarea: function(tarea)
        {
            if(tarea.DOCUMENTO_TAREA)
            {
                const url = `${global_reposerver}/public/${tarea.DOCUMENTO_TAREA}`;
                const nombreArchivo = tarea.NOMBRE_DOCUMENTO_TAREA || tarea.NOMBRE_DOCUMENTO_TAREA.split('/').pop();
                Swal.fire({
                    title: nombreArchivo,
                    html: `<iframe src="${url}" style="width: 100%; height: 70vh; border: none;"></iframe>`,
                    width: '80%',
                    showCloseButton: true,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'swal-wide'
                    }
                });
            }
            else
            {
                Swal.fire({
                    icon: 'info',
                    title: 'Sin archivo',
                    text: 'No hay archivo entregado para esta tarea',
                    confirmButtonColor: '#22C55E'
                });
            }
        },
        async eliminar_entrega_tarea()
        {
            if (!this.tareaSeleccionada) return;
            if(typeof Swal !== 'undefined')
            {
                const confirmacion = await Swal.fire({
                    title: "¿Eliminar entrega?",
                    text: "¡No podrás revertir esto!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "Cancelar"
                });

                if(!confirmacion.isConfirmed)
                {
                    return;
                }
            }
            try
            {
                const send_data = {
                    ID_USUARIO: this.sessionData.usuario.ID_USUARIO,
                    ID_TAREA: this.tareaSeleccionada.ID
                };

                const response = await axios.post(`${global_apiserver}/public/webinars/cursos/clases/eliminar_tarea_entrega/`, send_data);

                if(response.data.response === "success")
                {
                    if(typeof Swal !== 'undefined')
                    {
                        await Swal.fire(
                            "¡Eliminada!",
                            "La entrega de la tarea fue eliminada correctamente.",
                            "success"
                        );
                    }
                    this.tareaSeleccionada.ENTREGADA = false;
                    this.tareaSeleccionada.DOCUMENTO_TAREA = null;
                    this.tareaSeleccionada.NOMBRE_DOCUMENTO_TAREA = null;
                }
                else
                {
                    if(typeof Swal !== 'undefined')
                    {
                        Swal.fire(
                            "¡Error!",
                            "No se pudo eliminar la entrega de la tarea.",
                            "error"
                        );
                    }
                }
            }
            catch (error)
            {
                console.error(error);
                if(typeof Swal !== 'undefined')
                {
                    Swal.fire(
                        "¡Error!",
                        "Error al eliminar la entrega de la tarea.",
                        "error"
                    );
                }
            }
        },
        async go_to_selected_item()
        {
            try
            {
                // Navegar a tarea desde localStorage si existe
                if(localStorage.getItem("tarea"))
                {
                    let tarea = JSON.parse(localStorage.getItem("tarea"));
                    this.activeTab = 'tareas';
                    const tarea_index = this.tareas.findIndex(t => t.ID == tarea.ID);
                    if(tarea_index !== -1)
                    {
                        this.visualizar_tarea(tarea_index, this.tareas[tarea_index]);
                    }
                    localStorage.removeItem("tarea");
                }

                // Navegar a quiz desde localStorage si existe
                if(localStorage.getItem("quiz"))
                {
                    let quiz = JSON.parse(localStorage.getItem("quiz"));
                    this.activeTab = 'quizzes';
                    const quiz_index = this.quizzes.findIndex(q => q.ID_QUIZZ == quiz.ID_QUIZZ);
                    if(quiz_index !== -1)
                    {
                        this.visualizar_quiz(quiz_index, this.quizzes[quiz_index]);
                    }
                    localStorage.removeItem("quiz");
                }
            }
            catch (error)
            {
                // Error silencioso
            }
        },

        go_back()
        {
            window.history.back();
        }
    }
});
