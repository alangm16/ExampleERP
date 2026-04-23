axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

Vue.filter('checkEmpty', function(value)
{
    if(!value)
    {
        return "-";
    }
    return value;
});

Vue.directive('select2-app-alumno-entrega',
{
    inserted: function(el, binding, vnode)
    {
        $(el).select2();
        $(el).on('change', function(_elemento)
        {
            app.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            app.$forceUpdate();
        });
    },

    unbind: function(el)
    {
        $(el).select2('destroy');
    }
});

Vue.directive('select2-app-alumno-entrega',
{
    inserted: function(el, binding, vnode)
    {
        $(el).select2();
        $(el).on('change', function(_elemento)
        {
            app.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            app.$forceUpdate();
        });
    },

    unbind: function(el)
    {
        $(el).select2('destroy');
    }
});

var app = new Vue(
{
    el: '#vue-content-clase',
    data:
    {
        contenidos: [] = [false, false, false, false, false, false, false, true, false, false],
        asistencias: [],
        id_curso: null,
        nombre: null,
        clases: [],
        tareas: [],
        documentos: [],
        documentos_curso: [],
        fechas: [],
        alumnos: [],
        clase_a_editar: {},

        tarea_a_editar: {},
        documento_a_editar: {},
        documento_curso_a_editar: {},
        fecha_a_editar: {},
        certificado_a_editar: {},
        grabacion_a_editar: {},
        grabacion_a_eliminar: {},
        dropzone_doc: "",
        dropzone_doc_adj: "",
        documento_pdf: null,
        nombre_documento_pdf: null,
        clase_relevancia: "Seleccione la relevancia",
        clase_filtro: "Todas las clases",
        clase_filtro_doc: "Todas las clases",
        clase_filtro_rec: "Todas las clases",
        fecha_min: null,
        fecha_max: null,
        tabla_tareas: '',
        visualizar_tareas: false,
        entregas: [],
        entregas_quiz: [],
        respuestas_usuario_quiz: [],
        usuario_quiz_info: {},
        quiz_info_modal: {},
        calificacion_quiz_modal: {},
        calificacion: false,
        calificacion_tarea: 0,
        comentarios_tarea: '',
        comentarios_quiz: '',
        calificacion_quiz: 0,
        disponible: null,
        desc: "",
        link_whatsapp: "",
        manual_pdf: "",
        presentacion_pdf: "",
        qrcode: {},
        link_zoom: "",
        dropzone_manual: "",
        dropzone_presentacion: "",
        dropzone_doc_tarea: "",
        qr: null,
        fecha_tarea: "",
        alumno_elegido: "",
        id_tarea: "",
        id_quiz: "",
        visualizar_entregas_quiz: false,
        grabaciones: [],
        filtro_grabaciones: "",
        quizzes_clases: [],
        quizzes_disponibles: [],
        clase_filtro_quiz: "Todas las clases",
        quiz_a_editar: {},
        total_preguntas: 0,
        total_entregas: 0,
        global_reposerver: window.global_reposerver
    },

    mounted: async function()
    {
        let th = this;
        this.qrcode.init = new QRCode(document.getElementById("qr"),
        {
            width: 120,
            height: 120
        });
        if(id_curso)
        {
            this.clase_a_editar = {
                ID_WEBINAR_DETALLES: id_curso,
                TITULO: null,
                DESCRIPCION: null,
                ETIQUETA: null,
                ARCHIVADO: 0,
                FECHA_CLASE: null,
                ENLACE: null
            }
            this.tarea_a_editar = {
                ID_WEBINAR_CLASE: "",
                TITULO: null,
                DESCRIPCION: null,
                FECHA_ENTREGA: null,
                HORA_ENTREGA: null,
                DOCUMENTO_ADJUNTO: null,
                NOMBRE_DOCUMENTO: null,
                ARCHIVADO: 0,
            }
            this.documento_a_editar = {
                ID_WEBINAR_CLASE: "",
                TITULO: null,
                DESCRIPCION: null,
                ENLACE: null,
                ARCHIVADO: 0,
                DOCUMENTO_ADJUNTO: null,
                NOMBRE_DOCUMENTO: null
            }
            this.documento_curso_a_editar = {
                TITULO: null,
                DESCRIPCION: null,
                DOCUMENTO_ADJUNTO: null,
                ARCHIVADO: 0,
            }
            this.fecha_a_editar = {
                ID_CURSO_DETALLE: null,
                FECHA: null,
                DESCRIPCION: null,
                ARCHIVADO: 0,
                RELEVANCIA: null
            }
            this.certificado_a_editar = {
                ID: id_curso,
                CERTIFICADO: null
            }
            this.grabacion_a_editar = {
                ID: null,
                ID_WEBINAR_CLASE: "",
                TITULO: null,
                DESCRIPCION: null,
                ENLACE: null
            }
            this.grabacion_a_eliminar = {
                ID: null
            }
            this.quiz_a_editar = {
                ID_WEBINAR: id_curso,
                ID_CLASE: "",
                ID_QUIZZ: "",
                ORDEN: 1,
                OBLIGATORIO: 1,
                FECHA_INICIO: null,
                FECHA_FIN: null
            }
            this.manual_pdf = "";
            this.presentacion_pdf = "";
            await this.get_datos_generales();
            await this.get_clases();
            await this.get_documentos_fecha();
            await this.get_fechas_importantes();
            await this.get_alumnos_by_curso();
            await this.get_lista_asistencia();
            await this.isCertificadoDisponible();
            await this.getGrabaciones();
            await this.getQuizzesClases();
            await this.getQuizzesDisponibles();
            if(this.clases)
            {
                await this.get_tareas(0);
                await this.get_documentos(0);
            }
            this.dropzone_doc = new Dropzone('#doc_dropzone',
            {
                url: GLOBAL_APISERVER + '/public/repository/upload/',
                paramName: "myFile",
                maxFiles: 1,
                maxFilesize: 800,
                addRemoveLinks: true,
                headers:
                {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },

                acceptedFiles: "application/pdf,.psd",
                success: function(file, response)
                {
                    if(response.response === "ok")
                    {
                        th.documento_pdf = response.filename;
                        th.nombre_documento_pdf = response.originName;
                    }
                    else
                    {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_doc_adj = new Dropzone('#doc_dropzone_adj',
            {
                url: GLOBAL_APISERVER + '/public/repository/upload/',
                paramName: "myFile",
                maxFiles: 1,
                maxFilesize: 800,
                addRemoveLinks: true,
                headers:
                {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },

                acceptedFiles: "application/pdf,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png",
                success: function(file, response)
                {
                    if(response.response === "ok")
                    {
                        th.documento_pdf = response.filename;
                        th.nombre_documento_pdf = response.originName;
                    }
                    else
                    {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_doc_adj_curso = new Dropzone('#doc_dropzone_adj_curso',
            {
                url: GLOBAL_APISERVER + '/public/repository/upload/',
                paramName: "myFile",
                maxFiles: 1,
                maxFilesize: 800,
                addRemoveLinks: true,
                headers:
                {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },

                acceptedFiles: "application/pdf,.psd",
                success: function(file, response)
                {
                    if(response.response === "ok")
                    {
                        th.documento_pdf = response.filename;
                        th.nombre_documento_pdf = response.originName;
                    }
                    else
                    {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_doc_tarea = new Dropzone('#dropzone_doc_tarea',
            {
                url: GLOBAL_APISERVER + '/public/repository/upload/',
                paramName: "myFile",
                maxFiles: 1,
                maxFilesize: 800,
                addRemoveLinks: true,
                headers:
                {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },

                acceptedFiles: "application/pdf,.psd",
                success: function(file, response)
                {
                    if(response.response === "ok")
                    {
                        th.documento_pdf = response.filename;
                        th.nombre_documento_pdf = response.originName;
                    }
                    else
                    {
                        toastr.error(response.message);
                    }
                }
            });
        }
        this.dropzone_manual = new Dropzone('#manual',
        {
            url: GLOBAL_APISERVER + '/public/repository/upload/',
            paramName: "myFile",
            maxFiles: 1,
            maxFilesize: 800,
            addRemoveLinks: true,
            headers:
            {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },

            acceptedFiles: "application/pdf,.psd",
            success: function(file, response)
            {
                if(response.response === "ok")
                {
                    th.manual_pdf = response.filename;
                }
                else
                {
                    toastr.error(response.message);
                }
            }
        });
        this.dropzone_presentacion = new Dropzone('#presentacion',
        {
            url: GLOBAL_APISERVER + '/public/repository/upload/',
            paramName: "myFile",
            maxFiles: 1,
            maxFilesize: 800,
            addRemoveLinks: true,
            headers:
            {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },

            acceptedFiles: "application/pdf,.psd",
            success: function(file, response)
            {
                if(response.response === "ok")
                {
                    th.presentacion_pdf = response.filename;
                }
                else
                {
                    toastr.error(response.message);
                }
            }
        });
    },

    methods:
    {
        mostar_entregas: async function(id_tarea)
        {
            this.id_tarea = id_tarea;
            this.visualizar_tareas = true;
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/entregas_by_tarea/?id_tarea=' + id_tarea)
                .then(
                    response =>
                    {
                        if(response.data.response === "success")
                        {
                            this.entregas = response.data.data;
                            this.calificacion = (response.data.calificacion == '1');
                        }
                    }
                ).catch(
                    error =>
                    {
                        console.log("error", error);
                    }
                );
        },
        ver_archivo_tarea: function (tarea) {
            if(!tarea.DOCUMENTO_ADJUNTO) return;

            const url = `${global_reposerver}/${tarea.DOCUMENTO_ADJUNTO}`;

            const modalOverlay = document.createElement('div');
            modalOverlay.id = 'custom-pdf-modal';
            modalOverlay.innerHTML = `
                <div class="pdf-modal-content">
                    <div class="pdf-modal-header">
                        <span>${tarea.NOMBRE_DOCUMENTO || 'Previsualización'}</span>
                        <button onclick="document.getElementById('custom-pdf-modal').remove()">X</button>
                    </div>
                    <iframe src="${url}#view=FitH" frameborder="0"></iframe>
                </div>
            `;

            document.body.appendChild(modalOverlay);
        },
        mostrar_entregas_quiz: async function(id_quiz)
        {
            this.id_quiz = id_quiz;
            this.visualizar_entregas_quiz = true;
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/entregas_by_quiz/?id_quiz=' + id_quiz)
                .then(
                    response =>
                    {
                        if(response.data.response === "success")
                        {
                            this.entregas_quiz = response.data.data;
                            this.total_preguntas = response.data.total_preguntas;
                            this.total_entregas = response.data.total_entregas;
                        }
                    }
                ).catch(
                    error =>
                    {
                        toastr.error("Error al obtener entregas del quiz");
                    }
                );
        },

        mostrar_respuestas_usuario: async function(id_quiz, id_usuario)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/respuestas_usuario_quiz/?id_quiz=' + id_quiz + '&id_usuario=' + id_usuario)
                .then(
                    response =>
                    {
                        if(response.data.response === "success")
                        {
                            this.respuestas_usuario_quiz = response.data.data.respuestas;
                            this.usuario_quiz_info = response.data.data.usuario_info;
                            this.quiz_info_modal = response.data.data.quiz_info;
                            this.calificacion_quiz_modal = response.data.data.calificacion_info || {};
                            this.comentarios_quiz = this.calificacion_quiz_modal.COMENTARIOS || '';
                            this.calificacion_quiz = this.calificacion_quiz_modal.CALIFICACION || 0;

                            this.respuestas_usuario_quiz.forEach(item => 
                            {
                                if(item.pregunta.ES_ABIERTA == 1) {
                                    item.revisar_manual = false;
                                }
                            });

                            $("#modal-respuestas-quiz").modal('show');
                        }
                    }
                ).catch(
                    error =>
                    {
                        toastr.error("Error al obtener respuestas del usuario");
                    }
                );
        },

        guardar_comentario_quiz: async function()
        {
            let calificacion_calculada = 0;
            this.respuestas_usuario_quiz.forEach((item, index) => {
                if(item.pregunta.ES_ABIERTA == 1 && item.revisar_manual) {
                    calificacion_calculada++;
                } else if(item.respuesta_usuario && item.respuesta_usuario.ES_CORRECTA == 1) {
                    calificacion_calculada++;
                }
            });

            const calificacion_final = this.calificacion_quiz || calificacion_calculada;

            if(calificacion_final > this.respuestas_usuario_quiz.length)
            {
                toastr.error(`La calificación no puede ser mayor a ${this.respuestas_usuario_quiz.length}`);
                return;
            }
            
            if(calificacion_final < 0)
            {
                toastr.error("La calificación no puede ser negativa");
                return;
            }

            const correcciones_manuales = [];
            this.respuestas_usuario_quiz.forEach((item, index) => {
                if(item.pregunta.ES_ABIERTA == 1 && item.revisar_manual) {
                    correcciones_manuales.push({
                        id_pregunta: item.pregunta.ID,
                        es_correcta: 1
                    });
                }
            });

            const data = {
                id_quiz: this.quiz_info_modal.ID,
                id_usuario: this.usuario_quiz_info.ID,
                comentarios: this.comentarios_quiz,
                calificacion: calificacion_final,
                correcciones_manuales: correcciones_manuales
            };

            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/actualizar_comentario_quiz/', data)
                .then(
                    response =>
                    {
                        if(response.data.response === "success")
                        {
                            Swal.fire(
                            {
                                title: "¡Excelente!",
                                text: "Comentario guardado correctamente",
                                icon: "success",
                                confirmButtonText: "Aceptar"
                            }).then(result =>
                            {
                                if(result.isConfirmed)
                                {
                                    $("#modal-respuestas-quiz").modal('hide');
                                    this.mostrar_entregas_quiz(this.id_quiz);
                                }
                            });
                        }
                        else
                        {
                            // AGREGAR MANEJO DE ERRORES
                            Swal.fire({
                                title: "Error al actualizar",
                                text: response.data.message || "No se pudo actualizar la calificación",
                                icon: "error",
                                confirmButtonText: "Entendido"
                            });
                        }
                    }
                ).catch(
                    error =>
                    {
                        toastr.error("Error al guardar el comentario");
                    }
                );
        },

        mostrar_vista(opcion)
        {
            const active = document.querySelector(".nav-link.tabsmenu.active");
            if(active)
            {
                active.classList.remove("active");
            }
            if(opcion == 1)
            {
                this.contenidos = [true, false, false, false, false, false, false, false, false, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion1").classList.add("active");
            }
            else if(opcion == 2)
            {
                this.contenidos = [false, true, false, false, false, false, false, false, false, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion2").classList.add("active");
            }
            else if(opcion == 3)
            {
                this.contenidos = [false, false, true, false, false, false, false, false, false, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion3").classList.add("active");
            }
            else if(opcion == 4)
            {
                this.contenidos = [false, false, false, true, false, false, false, false, false, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion4").classList.add("active");
            }
            else if(opcion == 5)
            {
                this.contenidos = [false, false, false, false, true, false, false, false, false, false];
                this.visualizar_entregas_quiz = false;
                this.$nextTick(() =>
                {
                    document.getElementById("opcion5").classList.add("active");
                });
            }
            else if(opcion == 6)
            {
                this.contenidos = [false, false, false, false, false, true, false, false, false, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion6").classList.add("active");
            }
            else if(opcion == 7)
            {
                this.contenidos = [false, false, false, false, false, false, true, false, false, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion7").classList.add("active");
            }
            else if(opcion == 9)
            {
                this.contenidos = [false, false, false, false, false, false, false, false, true, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion9").classList.add("active");
            }
            else if(opcion === 8)
            {
                this.contenidos = [false, false, false, false, false, false, false, true, false, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion8").classList.add("active");
            }
            else if(opcion === 10)
            {
                this.contenidos = [false, false, false, false, false, false, false, false, false, true];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = false;
                document.getElementById("opcion10").classList.add("active");
            }
            else if(opcion === 11)
            {
                this.contenidos = [false, false, false, false, false, false, false, false, false, false];
                this.visualizar_tareas = false;
                this.visualizar_entregas_quiz = true;
                this.$nextTick(() =>
                {
                    document.getElementById("opcion11").classList.add("active");
                });
            }
        },

        async getGrabaciones()
        {
            let url = GLOBAL_APISERVER + "/private/webinars/cursos/clases/grabaciones/ver2/";
            url += "?id_curso=" + id_curso;
            if(this.filtro_grabaciones)
            {
                url += "&id_webinar_clase=" + this.filtro_grabaciones;
            }
            axios.get(url)
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.grabaciones = response.data.data;
                    }
                })
                .catch(error =>
                {
                    console.error("Error al obtener grabaciones:", error);
                });
        },

        async getQuizzesClases(id_clase = 0)
        {
            let url = `${GLOBAL_APISERVER}/private/webinars/cursos/clases/quizzes/?id_curso=${id_curso}`;
            if(id_clase !== 0)
            {
                url += `&id_clase=${id_clase}`;
            }
            
            axios.get(url)
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.quizzes_clases = response.data.data;
                    }
                })
                .catch(error =>
                {
                    toastr.error("Error al obtener quizzes de clases");
                });
        },

        asignar_clase_filtro_quiz(id, titulo)
        {
            this.clase_filtro_quiz = titulo;
            this.getQuizzesClases(id);
        },

        async getQuizzesDisponibles()
        {
            axios.get(`${GLOBAL_APISERVER}/private/webinars/quizzes_disponibles_por_webinar/?id_webinar=${id_curso}`)
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.quizzes_disponibles = response.data.data;
                    }
                })
                .catch(error =>
                {
                    toastr.error("Error al obtener quizzes disponibles");
                });
        },

        async get_clases()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/?id_curso=' + id_curso)
                .then(
                    response =>
                    {
                        if(response.data.response === "success")
                        {
                            response.data.data.clases ? this.clases = response.data.data.clases : this.clases = [];
                            response.data.data.webinar.NOMBRE ? this.nombre = response.data.data.webinar.NOMBRE : this.nombre = null;
                            response.data.data.webinar.FECHA_INICIO ? this.fecha_min = response.data.data.webinar.FECHA_INICIO : this.fecha_min = null;
                            response.data.data.webinar.FECHA_FINAL ? this.fecha_max = response.data.data.webinar.FECHA_FINAL : this.fecha_max = null;
                        }
                    }
                ).catch(
                    error =>
                    {
                        console.log("error", error);
                    }
                );
        },

        async get_tareas(id_clase)
        {
            if(id_clase == 0)
            {
                let tareas_acum = [];
                this.clases.forEach(async (clase) =>
                {
                    await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/tareas/?id_clase=' + clase.ID)
                        .then(
                            response =>
                            {
                                tareas_acum.push(...response.data.data);
                            }
                        ).catch(
                            error =>
                            {
                                console.log("error", error);
                            }
                        );
                });
                this.tareas = tareas_acum;
            }
            else
            {
                await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/tareas/?id_clase=' + id_clase)
                    .then(
                        response =>
                        {
                            this.tareas = response.data.data;
                        }
                    ).catch(
                        error =>
                        {
                            console.log("error", error);
                        }
                    );
            }
        },

        async get_documentos_fecha()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/curso/documentos/?id_curso=' + id_curso)
                .then(
                    response =>
                    {
                        this.documentos_curso = response.data.data;
                    }
                ).catch(
                    error =>
                    {
                        console.log("error", error);
                    }
                );
        },

        async get_documentos(id_clase)
        {
            if(id_clase == 0)
            {
                let docs_acum = [];
                this.clases.forEach((clase) =>
                {
                    axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/documentos/?id_clase=' + clase.ID)
                        .then(
                            response =>
                            {
                                docs_acum.push(...response.data.data);
                            }
                        ).catch(
                            error =>
                            {
                                console.log("error", error);
                            }
                        );
                });
                this.documentos = docs_acum;
            }
            else
            {
                await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/documentos/?id_clase=' + id_clase)
                    .then(
                        response =>
                        {
                            this.documentos = response.data.data;
                        }
                    ).catch(
                        error =>
                        {
                            console.log("error", error);
                        }
                    );
            }
        },

        async get_fechas_importantes()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/fechas/?id_clase=' + id_curso)
                .then(
                    response =>
                    {
                        this.fechas = response.data.data;
                    }
                ).catch(
                    error =>
                    {
                        console.log("error", error);
                    }
                );
        },

        async get_alumnos_by_curso()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/alumnos/?id_curso=' + id_curso)
                .then(
                    response =>
                    {
                        this.alumnos = response.data.data;
                    }
                ).catch(
                    error =>
                    {
                        console.log("error", error);
                    }
                )
        },

        async get_datos_generales()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/curso/clase/datos-generales/?id_curso=' + id_curso)
                .then(
                    response =>
                    {
                        let datos_generales = response.data.data;
                        this.desc = datos_generales.DESCRIPCION
                        this.link_whatsapp = datos_generales.LINK_WHATSAPP;
                        this.link_zoom = datos_generales.LINK_ZOOM;
                        this.manual_pdf = datos_generales.MANUAL_PDF;
                        this.presentacion_pdf = datos_generales.PRESENTACION_PDF;
                        this.generar_qr(this.link_whatsapp);
                    }
                )
                .catch(
                    error =>
                    {
                        console.log("error", error);
                    }
                )
        },

        opciones(opcion)
        {
            if(opcion === 1)
            {
                return this.obtener_curso();
            }
            if(opcion === 2)
            {
                return location.href = "./?view=webinars-curso&menu=webinars-curso";
            }
            if(opcion === 3)
            {
                location.href = "./?view=webinars-cursos&menu=webinars-cursos";
            }
        },

        up(idx)
        {
            this.clases.splice(idx, 0, this.clases.splice(idx - 1, 1)[0]);
        },

        down(idx)
        {
            this.clases.splice(idx, 0, this.clases.splice(idx + 1, 1)[0]);
        },

        async generar_qr(link_whatsapp)
        {
            this.qrcode.init.makeCode(link_whatsapp);
            this.qrcode.link = link_whatsapp;
        },

        async gestion_de_guardado()
        {
            this.clases.forEach(async (clase, idx) =>
            {
                clase.ORDEN = idx + 1;
                await this.guardar_orden(clase)
            });
        },

        async guardar_orden(clase)
        {
            let put_data = {
                ID: clase.ID,
                ORDEN: clase.ORDEN
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/orden_clase/', put_data).then(function(response)
                {
                    Swal.fire("¡Excelente!", "Orden guardado", "success");
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async guardar_lista_asistencia()
        {
            let asistencias = [];
            this.alumnos.forEach(alumno =>
            {
                this.clases.forEach(clase =>
                {
                    let checkbox = document.querySelector(`#checkbox-${alumno.ID_USUARIO}-${clase.ID}`);
                    asistencias.push(
                    {
                        id_usuario: alumno.ID_USUARIO,
                        id_clase: clase.ID,
                        archivado: checkbox.checked ? 0 : 1
                    });
                });
            });
            await axios.post(GLOBAL_APISERVER + '/private/webinars/cursos/clases/lista_asistencia/', { asistencias: asistencias })
                .then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: response.data.message,
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(error =>
                {
                    console.log("error", error);
                });
        },

        isAsistenciaChecked(id_usuario, id_clase)
        {
            let asistencia = this.asistencias.find(a => a.ID_USUARIO === id_usuario && a.ID_CLASE === id_clase);
            if(asistencia)
            {
                if(asistencia.ARCHIVADO == 0)
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
            return false;
        },

        async isCertificadoDisponible()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/curso/certificado/?id_curso=' + id_curso)
                .then(response =>
                {
                    if(response.data.response === 'success')
                    {
                        this.certificado_a_editar = response.data.data;
                        if(this.certificado_a_editar.CERTIFICADO == 0)
                        {
                            this.disponible = false;
                        }
                        else
                        {
                            this.disponible = true;
                        }
                    }
                    else
                    {
                        toastr.error(response.data.message);
                        console.log(response.data.message);
                    }
                });
        },

        async get_lista_asistencia()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/get_lista_asistencia/')
                .then(
                    response =>
                    {
                        if(response.data.response === "success")
                        {
                            this.asistencias = response.data.data;
                        }
                    }
                ).catch(
                    error =>
                    {
                        console.log("error", error);
                    }
                );
        },

        show_modal_nueva_clase(_op, _id)
        {
            if(_op == "insertar")
            {
                $("#modal-nueva-clase-label").html("Agregar clase");
                this.vaciar_campos();
            }
            else if(_op == "editar")
            {
                $("#modal-nueva-clase-label").html("Editar clase");
                this.get_clase(_id);
            }
            else if(_op == "duplicar")
            {
                $("#modal-nueva-clase-label").html("Agregar clase duplicada");
                this.get_clase(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-clase").modal("show");
        },

        show_modal_nueva_tarea(_op, _id)
        {
            if(_op == "insertar")
            {
                $("#modal-nueva-tarea-label").html("Agregar tarea");
                this.vaciar_campos();
            }
            else if(_op == "editar")
            {
                $("#modal-nueva-tarea-label").html("Editar tarea");
                this.get_tarea(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-tarea").modal("show");
        },

        show_modal_nuevo_documento(_op, _id)
        {
            if(_op == "insertar")
            {
                $("#modal-nuevo-documento-label").html("Agregar documento");
                this.vaciar_campos();
            }
            else if(_op == "editar")
            {
                $("#modal-nuevo-documento-label").html("Editar documento");
                this.get_documento(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-documento").modal("show");
        },

        show_modal_nueva_grabacion(_op, _id)
        {
            if(_op == "insertar")
            {
                $("#modal-nueva-grabacion-label").html("Agregar grabacion");
                this.vaciar_campos();
            }
            else if(_op == "editar")
            {
                $("#modal-nueva-grabacion-label").html("Editar grabacion");
                this.get_grabacion(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-grabacion").modal("show");
        },

        show_modal_nuevo_quiz(_op, _id)
        {
            if(_op == "insertar")
            {
                $("#modal-nuevo-quiz-label").html("Asignar quiz a clase");
                this.vaciar_campos_quiz();
            }
            else if(_op == "editar")
            {
                $("#modal-nuevo-quiz-label").html("Editar asignación de quiz");
                this.get_quiz_clase(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-quiz").modal("show");
        },

        show_modal_carga_tarea(_op, _id)
        {
            $("#modal-tarea-alumno-label").html("Cargar entrega de alumno");
            $("#modal-tarea-alumno").modal("show");
        },

        show_modal_nuevo_documento_curso(_op, _id)
        {
            if(_op == "insertar")
            {
                $("#modal-nuevo-documento-curso-label").html("Agregar documento");
                this.vaciar_campos();
            }
            else if(_op == "editar")
            {
                $("#modal-nuevo-documento-curso-label").html("Editar documento");
                this.get_documento_curso(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-documento-curso").modal("show");
        },

        show_modal_nueva_fecha(_op, _id)
        {
            if(_op == "insertar")
            {
                $("#modal-nueva-fecha-label").html("Agregar fecha");
                this.vaciar_campos();
            }
            else if(_op == "editar")
            {
                $("#modal-nueva-fecha-label").html("Editar fecha");
                this.get_fecha(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-fecha").modal("show");
        },

        show_modal_calificar_tarea(_id)
        {
            this.id_tarea_calificacion = _id;
            this.get_calificacion(_id);
            $("#modal-asignar-calificacion").modal("show");
        },

        asignar_clase_filtro(id, titulo)
        {
            this.clase_filtro = titulo;
            this.get_tareas(id);
        },

        asignar_clase_filtro_doc(id, titulo)
        {
            this.clase_filtro_doc = titulo;
            this.get_documentos(id);
        },

        asignar_clase_filtro_rec(id, titulo)
        {
            this.clase_filtro_rec = titulo;
            this.filtro_grabaciones = id;
            this.getGrabaciones();
        },

        asignar_clase_fecha_importante(titulo)
        {
            this.fecha_a_editar.ID_CURSO_DETALLE = id_curso;
            this.fecha_a_editar.RELEVANCIA = titulo;
            this.clase_relevancia = titulo;
        },

        async get_clase(_id)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/?id_clase=' + _id).then(
                response =>
                {
                    if(response.data.response === "success")
                    {
                        this.clase_a_editar = response.data.data;
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            )
        },

        async get_grabacion(_id)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/grabaciones/individual/?ID=' + _id).then(
                response =>
                {
                    if(response.data.response === "success")
                    {
                        this.grabacion_a_editar = response.data.data;
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            )
        },

        async get_fecha(_id)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/fecha/?id_fecha=' + _id).then(
                response =>
                {
                    if(response.data.response === "success")
                    {
                        this.fecha_a_editar = response.data.data;
                        this.clase_relevancia = this.fecha_a_editar.RELEVANCIA;
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            )
        },

        async get_tarea(_id)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/tarea/?id_tarea=' + _id).then(
                async response =>
                {
                    if(response.data.response === "success")
                    {
                        this.tarea_a_editar = response.data.data;
                        this.tarea_a_editar.DOCUMENTO_ADJUNTO ? this.documento_pdf = this.tarea_a_editar.DOCUMENTO_ADJUNTO : this.documento_pdf = null;
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            );
        },

        async get_documento(_id)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/documento/?id_documento=' + _id).then(
                async response =>
                {
                    if(response.data.response === "success")
                    {
                        this.documento_a_editar = response.data.data;
                        this.documento_a_editar.DOCUMENTO_ADJUNTO ? this.documento_pdf = this.documento_a_editar.DOCUMENTO_ADJUNTO : this.documento_pdf = null;
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            );
        },

        async get_documento_curso(_id)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/curso/documento/?id_documento=' + _id).then(
                async response =>
                {
                    if(response.data.response === "success")
                    {
                        this.documento_curso_a_editar = response.data.data;
                        this.documento_curso_a_editar.DOCUMENTO_ADJUNTO ? this.documento_pdf = this.documento_curso_a_editar.DOCUMENTO_ADJUNTO : this.documento_pdf = null;
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            );
        },

        async get_calificacion(_id)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/calificacion/?id_tarea=' + _id).then(
                response =>
                {
                    if(response.data.response === "success")
                    {
                        this.calificacion_tarea = response.data.data.CALIFICACION;
                        this.comentarios_tarea = response.data.data.COMENTARIO;
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            )
        },

        async get_quiz_clase(_id)
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/clases/quiz/?id_quiz_clase=' + _id).then(
                response =>
                {
                    if(response.data.response === "success")
                    {
                        this.quiz_a_editar = response.data.data;
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            )
        },

        vaciar_campos()
        {
            this.clase_a_editar = {
                ID_WEBINAR_DETALLES: id_curso,
                TITULO: null,
                DESCRIPCION: null,
                ETIQUETA: null,
                ARCHIVADO: 0,
                FECHA_CLASE: null,
                ENLACE: null
            }
            this.tarea_a_editar = {
                ID_WEBINAR_CLASE: "",
                TITULO: null,
                DESCRIPCION: null,
                FECHA_ENTREGA: null,
                HORA_ENTREGA: null,
                DOCUMENTO_ADJUNTO: null,
                ARCHIVADO: 0,
            }
            this.documento_a_editar = {
                ID_WEBINAR_CLASE: "",
                TITULO: null,
                ENLACE: null,
                DESCRIPCION: null,
                DOCUMENTO_ADJUNTO: null,
                ARCHIVADO: 0,
            }
            this.documento_curso_a_editar = {
                TITULO: null,
                DESCRIPCION: null,
                DOCUMENTO_ADJUNTO: null,
                ARCHIVADO: 0,
            }
            this.fecha_a_editar = {
                ID_CURSO_DETALLE: null,
                FECHA: null,
                DESCRIPCION: null,
                ARCHIVADO: 0,
                RELEVANCIA: null
            }
            this.grabacion_a_editar = {
                ID: null,
                ID_WEBINAR_CLASE: "",
                TITULO: null,
                DESCRIPCION: null,
                ENLACE: null
            }
            this.documento_pdf = null;
            this.nombre_documento_pdf = null;
            this.clase_relevancia = "Seleccione la relevancia";
        },

        vaciar_campos_quiz()
        {
            this.quiz_a_editar = {
                ID_WEBINAR: id_curso,
                ID_CLASE: "",
                ID_QUIZZ: "",
                ORDEN: 1,
                OBLIGATORIO: 1,
                FECHA_INICIO: null,
                FECHA_FIN: null
            }
        },

        guardar_clase()
        {
            if(this.clase_a_editar.TITULO == null || this.clase_a_editar.TITULO == "")
            {
                toastr.error("Debe agregar un titulo");
                return;
            }
            if(this.clase_a_editar.DESCRIPCION == null || this.clase_a_editar.DESCRIPCION == "")
            {
                toastr.error("Debe agregar una descripción");
                return;
            }
            if(this.clase_a_editar.FECHA_CLASE == null)
            {
                toastr.error("Debe agregar una fecha");
                return;
            }
            if(this.opcion_guardado == "insertar")
            {
                this.insertar_clase();
            }
            else if(this.opcion_guardado == "editar")
            {
                this.editar_clase();
            }
        },

        guardar_fecha()
        {
            if(this.fecha_a_editar.RELEVANCIA == null || this.fecha_a_editar.RELEVANCIA == "")
            {
                toastr.error("Debe agregar una relevancia");
                return;
            }
            if(this.fecha_a_editar.FECHA == null || this.fecha_a_editar.FECHA == "")
            {
                toastr.error("Debe agregar una fecha");
                return;
            }
            if(this.fecha_a_editar.DESCRIPCION == null || this.fecha_a_editar.DESCRIPCION == "")
            {
                toastr.error("Debe agregar una descripción");
                return;
            }
            if(this.opcion_guardado == "insertar")
            {
                this.insertar_fecha();
            }
            else if(this.opcion_guardado == "editar")
            {
                this.editar_fecha();
            }
        },

        guardar_tarea()
        {
            if(!this.tarea_a_editar.ID_WEBINAR_CLASE || this.tarea_a_editar.ID_WEBINAR_CLASE === "")
            {
                toastr.error("Debe seleccionar una clase");
                return;
            }
            if(this.tarea_a_editar.TITULO == null || this.tarea_a_editar.TITULO == "")
            {
                toastr.error("Debe agregar un titulo");
                return;
            }
            if(this.tarea_a_editar.DESCRIPCION == null || this.tarea_a_editar.DESCRIPCION == "")
            {
                toastr.error("Debe agregar una descripción");
                return;
            }
            if(this.tarea_a_editar.FECHA_ENTREGA == null)
            {
                toastr.error("Debe agregar una fecha");
                return;
            }
            if(this.tarea_a_editar.FECHA_ENTREGA < this.fecha_min || this.tarea_a_editar.FECHA_ENTREGA > this.fecha_max)
            {
                toastr.error("Fecha fuera de rango");
                return;
            }
            if(this.tarea_a_editar.HORA_ENTREGA == null)
            {
                toastr.error("Debe agregar una hora");
                return;
            }
            this.tarea_a_editar.DOCUMENTO_ADJUNTO = this.documento_pdf;
            this.tarea_a_editar.NOMBRE_DOCUMENTO = this.nombre_documento_pdf;
            if(this.opcion_guardado == "insertar")
            {
                this.insertar_tarea();
            }
            else if(this.opcion_guardado == "editar")
            {
                this.editar_tarea();
            }
        },

        guardar_documento()
        {
            if(!this.documento_a_editar.ID_WEBINAR_CLASE || this.documento_a_editar.ID_WEBINAR_CLASE === "")
            {
                toastr.error("Debe seleccionar una clase");
                return;
            }
            if(this.documento_a_editar.TITULO == null || this.documento_a_editar.TITULO == "")
            {
                toastr.error("Debe agregar un titulo");
                return;
            }
            if(this.documento_a_editar.DESCRIPCION == null || this.documento_a_editar.DESCRIPCION == "")
            {
                toastr.error("Debe agregar una descripción");
                return;
            }
            if(this.documento_pdf == null && (this.documento_a_editar.ENLACE == null || this.documento_a_editar.ENLACE == ''))
            {
                toastr.error("Debe agregar un archivo");
                return;
            }
            if(this.documento_a_editar.ENLACE == null || this.documento_a_editar.ENLACE == '')
            {
                this.documento_a_editar.DOCUMENTO_ADJUNTO = this.documento_pdf;
                this.documento_a_editar.NOMBRE_DOCUMENTO = this.nombre_documento_pdf;
            }
            else
            {
                this.documento_a_editar.DOCUMENTO_ADJUNTO = this.documento_a_editar.ENLACE;
                this.documento_a_editar.NOMBRE_DOCUMENTO = this.documento_a_editar.TITULO;
            }
            if(this.opcion_guardado == "insertar")
            {
                this.insertar_documento();
            }
            else if(this.opcion_guardado == "editar")
            {
                this.editar_documento();
            }
        },

        guardar_documento_curso()
        {
            if(this.documento_curso_a_editar.TITULO == null || this.documento_curso_a_editar.TITULO == "")
            {
                toastr.error("Debe agregar un titulo");
                return;
            }
            if(this.documento_pdf == null)
            {
                toastr.error("Debe agregar un archivo");
                return;
            }
            this.documento_curso_a_editar.ID_CURSO = id_curso;
            this.documento_curso_a_editar.DOCUMENTO_ADJUNTO = this.documento_pdf;
            this.documento_curso_a_editar.NOMBRE_DOCUMENTO = this.nombre_documento_pdf;
            if(this.opcion_guardado == "insertar")
            {
                this.insertar_documento_curso();
            }
            else if(this.opcion_guardado == "editar")
            {
                this.editar_documento_curso();
            }
        },

        guardar_calificacion: async function()
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/asignar_calificacion_tarea/?cal=' + this.calificacion_tarea + '&id_tarea=' + this.id_tarea_calificacion + '&com=' + this.comentarios_tarea).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Calificación asignada y alumno notificado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            $("#modal-asignar-calificacion").modal("hide");
                            app.mostar_entregas(app.id_tarea);
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        guardar_certificado()
        {
            this.certificado_a_editar = {
                CERTIFICADO: this.disponible,
                ID: id_curso
            }
            this.editar_disponibilidad_certificado();
        },

        guardar_grabacion()
        {
            if(!this.grabacion_a_editar.ID_WEBINAR_CLASE || this.grabacion_a_editar.ID_WEBINAR_CLASE === "")
            {
                toastr.error("Debe seleccionar una clase");
                return;
            }
            if(this.grabacion_a_editar.TITULO == null || this.grabacion_a_editar.TITULO.trim() === "")
            {
                toastr.error("Debe agregar un título");
                return;
            }
            if(this.grabacion_a_editar.DESCRIPCION == null || this.grabacion_a_editar.DESCRIPCION.trim() === "")
            {
                toastr.error("Debe agregar una descripción");
                return;
            }
            if(this.grabacion_a_editar.ENLACE == null || this.grabacion_a_editar.ENLACE.trim() === "")
            {
                toastr.error("Debe agregar un enlace");
                return;
            }
            this.grabacion_a_editar.ENLACE = this.grabacion_a_editar.ENLACE.trim();
            const zoomUrlPattern = /^https:\/\/([\w-]+\.)?zoom\.us\/rec\/share\/[\w-]+(\.[\w-]+)?(\?.*)?$/;
            if(!zoomUrlPattern.test(this.grabacion_a_editar.ENLACE))
            {
                toastr.error("El enlace proporcionado no parece ser una grabación válida de Zoom");
                return;
            }
            if(this.opcion_guardado === "insertar")
            {
                this.insertar_grabacion();
            }
            else if(this.opcion_guardado === "editar")
            {
                this.editar_grabacion();
            }
        },

        async guardar_datos_generales()
        {
            if(this.link_whatsapp)
            {
                await this.subir_qr()
            }
            let put_data = {
                ID_CURSO: id_curso,
                LINK_WHATSAPP: this.link_whatsapp,
                QR_WHATSAPP: this.qr,
                LINK_ZOOM: this.link_zoom,
                MANUAL_PDF: this.manual_pdf,
                PRESENTACION_PDF: this.presentacion_pdf
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/clase/guardar-datos/', put_data)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Datos generales guardados", "success")
                            .then(result =>
                            {
                                if(result.isConfirmed)
                                {
                                    app.getQuizzesClases();
                                }
                            });
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                })
        },

        async guardar_entrega_alumno()
        {
            if(this.alumno_elegido == '' || this.alumno_elegido == null)
            {
                toastr.error("Debe seleccionar un alumno");
                return;
            }
            if(this.fecha_tarea == null || this.fecha_tarea == "")
            {
                toastr.error("Debe indicar una fecha de entrega");
                return;
            }
            let put_data = {
                ID_CURSO: id_curso,
                ID_TAREA: this.id_tarea,
                ID_USUARIO: this.alumno_elegido,
                FECHA_ENTREGA: this.fecha_tarea,
                CALIFICACION: this.calificacion_tarea,
                COMENTARIO: this.comentarios_tarea,
                DOCUMENTO_ADJUNTO: this.documento_pdf,
                NOMBRE_DOCUMENTO: this.nombre_documento_pdf
            }
            await axios.post(GLOBAL_APISERVER + '/private/webinars/clase/entrega_tarea_alumno/', put_data)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Entrega de alumno exitosa.", "success")
                            .then(result =>
                            {
                                if(result.isConfirmed)
                                {
                                    app.getQuizzesClases();
                                }
                            });
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                })
        },

        async subir_qr()
        {
            let formData = new FormData();
            let th = this;
            let qrCanvas = document.querySelector('#qr canvas');
            return new Promise((resolve, reject) =>
            {
                qrCanvas.toBlob(function(blob)
                {
                    formData.append('myFile', blob, 'qr.png');
                    axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, { headers: { 'Content-Type': 'multipart/form-data' } }).then(function(response)
                    {
                        if(response.data.response === "ok")
                        {
                            th.qr = response.data.filename;
                            resolve(response.data.filename);
                        }
                    }).catch(function(error)
                    {
                        console.log(error);
                        reject(error);
                    });
                }, 'image/png');
            });
        },

        confirmar_archivado(id_clase)
        {
            Swal.fire(
            {
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Si, eliminar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.archivar_clase(id_clase);
                }
            })
        },

        confirmar_archivado_tarea(id_tarea)
        {
            Swal.fire(
            {
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Si, eliminar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.archivar_tarea(id_tarea);
                }
            })
        },

        confirmar_archivado_documento(id_documento)
        {
            Swal.fire(
            {
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Si, eliminar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.archivar_documento(id_documento);
                }
            })
        },

        confirmar_archivado_documento_curso(id_documento)
        {
            Swal.fire(
            {
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Si, eliminar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.archivar_documento_curso(id_documento);
                }
            })
        },

        confirmar_archivado_fecha(id_fecha)
        {
            Swal.fire(
            {
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Si, eliminar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.archivar_fecha(id_fecha);
                }
            })
        },

        confirmar_archivado_grabacion(id_grabacion)
        {
            Swal.fire(
            {
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Si, eliminar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.grabacion_a_eliminar.ID = id_grabacion;
                    this.archivar_grabacion();
                }
            })
        },

        guardar_quiz()
        {
            if(!this.quiz_a_editar.ID_QUIZZ || this.quiz_a_editar.ID_QUIZZ === "")
            {
                toastr.error("Debe seleccionar un quiz");
                return;
            }
            if(!this.quiz_a_editar.ID_CLASE || this.quiz_a_editar.ID_CLASE === "")
            {
                toastr.error("Debe seleccionar una clase");
                return;
            }
            if(this.opcion_guardado == "insertar")
            {
                this.insertar_quiz();
            }
            else if(this.opcion_guardado == "editar")
            {
                this.editar_quiz();
            }
        },

        confirmar_archivado_quiz(id_quiz)
        {
            Swal.fire(
            {
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Si, archivar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.archivar_quiz(id_quiz);
                }
            })
        },

        confirmar_disponibilidad_certificado()
        {
            let text = '';
            if(this.disponible)
            {
                text = '¿Desea inhabilitar la descarga del certificado?';
            }
            else
            {
                text = '¿Desea habilitar la descarga del certificado?';
            }
            Swal.fire(
            {
                title: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Sí'
            }).then(result =>
            {
                if(result.isConfirmed)
                {
                    if(this.disponible == false)
                    {
                        this.disponible = true;
                    }
                    else
                    {
                        this.disponible = false;
                    }
                    this.guardar_certificado();
                }
            });
        },

        async archivar_clase(id_clase)
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/archivar/?id_clase=' + id_clase).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Clase eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async archivar_tarea(id_tarea)
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/tarea/archivar/?id_tarea=' + id_tarea).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Tarea eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async archivar_documento(id_documento)
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/documento/archivar/?id_documento=' + id_documento).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Documento eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async archivar_documento_curso(id_documento)
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/documento_delete/?id_documento=' + id_documento).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Documento eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async archivar_fecha(id_fecha)
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/fecha/archivar/?id_fecha=' + id_fecha).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Fecha eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async archivar_grabacion()
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/grabaciones/archivar/', this.grabacion_a_eliminar).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Grabación eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async insertar_clase()
        {
            await axios.post(GLOBAL_APISERVER + '/private/webinars/cursos/clases/', this.clase_a_editar)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Clase agregada", "success");
                        location.reload();
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async insertar_fecha()
        {
            await axios.post(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/fechas/', this.fecha_a_editar)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Fecha agregada", "success");
                        location.reload();
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async insertar_tarea()
        {
            await axios.post(GLOBAL_APISERVER + '/private/webinars/cursos/clases/tarea/', this.tarea_a_editar)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Tarea agregada", "success");
                        location.reload();
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
        },

        async insertar_documento()
        {
            await axios.post(GLOBAL_APISERVER + '/private/webinars/cursos/clases/documento/', this.documento_a_editar)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Documento adjunto agregado", "success");
                        location.reload();
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
        },

        async insertar_quiz()
        {
            await axios.post(GLOBAL_APISERVER + '/private/webinars/cursos/clases/quiz/', this.quiz_a_editar)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Quiz asignado a la clase", "success");
                        $("#modal-nuevo-quiz").modal("hide");
                        app.getQuizzesClases();
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    toastr.error("Error al asignar quiz");
                });
        },

        async editar_quiz()
        {
            const quiz_data = {
                ID: this.quiz_a_editar.ID,
                ID_WEBINAR: this.quiz_a_editar.ID_WEBINAR,
                ID_CLASE: this.quiz_a_editar.ID_CLASE,
                ID_QUIZZ: this.quiz_a_editar.ID_QUIZZ,
                ORDEN: this.quiz_a_editar.ORDEN,
                OBLIGATORIO: this.quiz_a_editar.OBLIGATORIO,
                FECHA_INICIO: this.quiz_a_editar.FECHA_INICIO,
                FECHA_FIN: this.quiz_a_editar.FECHA_FIN
            };
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/quiz/', quiz_data).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        $("#modal-nuevo-quiz").modal("hide");
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Quiz actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            app.getQuizzesClases();
                        });
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    toastr.error("Error al actualizar quiz");
                });
        },

        async archivar_quiz(id_quiz)
        {
            await axios.delete(GLOBAL_APISERVER + '/private/webinars/cursos/clases/quiz/?id=' + id_quiz).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Quiz archivado correctamente",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    toastr.error("Error al archivar quiz");
                });
        },

        async insertar_grabacion()
        {
            let
            {
                ID,
                ...send_data
            } = this.grabacion_a_editar;
            await axios.post(GLOBAL_APISERVER + '/private/webinars/cursos/clases/grabaciones/', send_data)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Grabacion agregada", "success");
                        location.reload();
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
        },

        async insertar_documento_curso()
        {
            await axios.post(GLOBAL_APISERVER + '/private/webinars/curso/documento/', this.documento_curso_a_editar)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Documento adjunto agregado", "success");
                        location.reload();
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
        },

        async editar_clase()
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/editar-clase/', this.clase_a_editar).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Clase actualizada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async editar_tarea()
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/editar-tarea/', this.tarea_a_editar).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Tarea actualizada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async editar_documento()
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/editar-documento/', this.documento_a_editar).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Documento actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async editar_grabacion()
        {
            let
            {
                ID_WEBINAR_CLASE,
                ...send_data
            } = this.grabacion_a_editar;
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/grabaciones/', send_data).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Grabacion actualizada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async editar_documento_curso()
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/documento_editar/', this.documento_curso_a_editar).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Documento actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async editar_fecha()
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/cursos/clases/clase/fechas/', this.fecha_a_editar).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Fecha actualizada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        async editar_disponibilidad_certificado()
        {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/habilitar-certificado/', this.certificado_a_editar).then(
                function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: '¡Excelente!',
                            text: 'Se modificó la disponibildad del certficado',
                            icon: 'success',
                            confirmButtonText: 'Ok'
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                app.getQuizzesClases();
                            }
                            else
                            {
                                app.getQuizzesClases();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            ).catch(function(error)
            {
                console.log(error);
            });
        },

        vaciarDropzone: async function()
        {
            this.documento_pdf = null;
            this.dropzone_doc.removeAllFiles(true);
            this.dropzone_doc_adj.removeAllFiles(true);
            this.dropzone_doc_adj_curso.removeAllFiles(true);
        },

        getOpcionTexto: function(opciones, respuestaUsuario)
        {
            if(!opciones || !respuestaUsuario) return 'Sin respuesta';

            const opcion = opciones.find(op => op.RESPUESTA == respuestaUsuario || op.RESPUESTA === respuestaUsuario || String(op.RESPUESTA) == String(respuestaUsuario));

            if(opcion)
            {
                return opcion.RESPUESTA;
            }

            return respuestaUsuario;
        }
    }
});
