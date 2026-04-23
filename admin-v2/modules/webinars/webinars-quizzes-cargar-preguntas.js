axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        preguntas: [],
        cargando: true,
        filtro: '',
        total_de_resultados: 0,
        quizInfo: null,
    },

    mounted: function()
    {
        const params = new URLSearchParams(window.location.search);
        const idQuizz = params.get('ID_QUIZZ');
        this.obtener_info_quiz(idQuizz);
        this.obtener_preguntas(idQuizz);
    },

    methods:
    {
        obtener_info_quiz: function(idQuizz)
        {
            axios.get(`${GLOBAL_APISERVER}/private/webinars/obtener_quizz_por_id/`, { params: { ID: idQuizz } })
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.quizInfo = response.data.data;
                        appSubheader.quizInfo = response.data.data;
                    }
                })
                .catch(error =>
                {
                    console.error("Error al cargar información del quiz:", error);
                });
        },
        obtener_preguntas: function(idQuizz)
        {
            axios.get(`${GLOBAL_APISERVER}/private/webinars/obtener_preguntas_por_quizz/`, { params: { ID_QUIZZ: idQuizz } })
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.preguntas = response.data.data.map(pregunta => (
                        {
                            ...pregunta,
                            respuestas: []
                        }));
                        this.total_de_resultados = this.preguntas.length;
                        appSubheader.total_de_resultados = this.total_de_resultados;
                        this.preguntas.forEach(pregunta =>
                        {
                            this.obtener_respuestas(pregunta.ID);
                        });
                    }
                    else
                    {
                        this.total_de_resultados = 0;
                        appSubheader.total_de_resultados = 0;
                    }
                })
                .catch(error =>
                {
                    this.total_de_resultados = 0;
                    appSubheader.total_de_resultados = 0;
                    toastr.error("Error al cargar las preguntas");
                })
                .finally(() =>
                {
                    this.cargando = false;
                });
        },

        obtener_respuestas: function(idPregunta)
        {
            axios.get(`${GLOBAL_APISERVER}/private/webinars/obtener_respuestas_por_pregunta/`, { params: { ID_PREGUNTA: idPregunta } })
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        const pregunta = this.preguntas.find(p => p.ID === idPregunta);
                        if(pregunta)
                        {
                            pregunta.respuestas = response.data.data;
                        }
                    }
                    else
                    {
                        toastr.error("Error al obtener respuestas");
                    }
                })
                .catch(error =>
                {
                    toastr.error("Error al consultar respuestas");
                });
        },

        eliminar_pregunta: function(_id)
        {
            let th = this;
            Swal.fire(
            {
                title: "¿Estás seguro qué deseas eliminar esta pregunta?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarla"
            }).then(function(result)
            {
                if(result.value)
                {
                    axios.delete(GLOBAL_APISERVER + '/private/webinars/eliminar_pregunta/?id=' + _id).then(function(response) {})
                        .catch(function(error) {});
                    axios.delete(GLOBAL_APISERVER + '/private/webinars/eliminar_respuestas/?id=' + _id).then(function(response)
                        {
                            Swal.fire(
                                "¡Eliminado!",
                                "la pregunta se ha eliminado",
                                "success"
                            );
                            const params = new URLSearchParams(window.location.search);
                            const idQuizz = params.get('ID_QUIZZ');
                            th.obtener_preguntas(idQuizz);
                        })
                        .catch(function(error) {});
                }
            });
        },

        show_modal_editar: function(_id)
        {
            appPreguntas.opcion = "editar"
            appPreguntas.idPregunta = _id
            appPreguntas.modalTitulo = "Editar pregunta"
            appPreguntas.tipoPreguntaDeshabilitado = true
            appPreguntas.cargarPregunta(_id)
            $('#vue-modal-insertar-editar').modal('show');
        },

        show_modal_insertar: function()
        {
            appPreguntas.opcion = "insertar";
            appPreguntas.idPregunta = null;
            appPreguntas.modalTitulo = "Nueva pregunta";
            appPreguntas.tipoPreguntaDeshabilitado = false;
            appPreguntas.mostrarError = false;
            appPreguntas.nuevaPregunta = {
                tipo: "",
                pregunta: "",
                respuestaAbierta: "",
                respuestas: [
                {
                    texto: "",
                    correcta: false
                },
                {
                    texto: "",
                    correcta: false
                },
                {
                    texto: "",
                    correcta: false
                },
                {
                    texto: "",
                    correcta: false
                }],
            };
            $('#vue-modal-insertar-editar').modal('show');
        },

        aplicar_filtro: function()
        {
            this.filtro = appSubheader.filtro;
            const params = new URLSearchParams(window.location.search);
            const idQuizz = params.get('ID_QUIZZ');
            this.obtener_preguntas(idQuizz);
        },
    }
});

var appSubheader = new Vue(
{
    el: '#vue-app-subheader',
    data:
    {
        filtro: '',
        total_de_resultados: 0,
        quizInfo: null,
    },
    methods:
    {
        show_modal_insertar: function()
        {
            app.show_modal_insertar();
        },

        aplicar_filtro: function()
        {
            app.filtro = this.filtro;
            app.aplicar_filtro();
        },
    }
});

var appPreguntas = new Vue(
{
    el: '#vue-modal-insertar-editar',
    data()
    {
        return {
            nuevaPregunta:
            {
                tipo: "",
                pregunta: "",
                respuestaAbierta: "",
                respuestas: [
                {
                    texto: "",
                    correcta: false
                },
                {
                    texto: "",
                    correcta: false
                },
                {
                    texto: "",
                    correcta: false
                },
                {
                    texto: "",
                    correcta: false
                }, ],
            },

            idQuizz: null,
            idPregunta: null,
            mostrarError: false,
            opcion: "",
            tipoPreguntaDeshabilitado: false,
            modalTitulo: "Nueva Pregunta",
        };
    },
    methods:
    {
        async cargarPregunta(idPregunta)
        {
            try
            {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/webinars/obtener_pregunta_con_respuestas/`, { params: { ID_PREGUNTA: idPregunta } });
                if(response.data.response === "success")
                {
                    const
                    {
                        pregunta,
                        respuestas
                    } = response.data.data;
                    this.nuevaPregunta.pregunta = pregunta.PREGUNTA;
                    this.nuevaPregunta.tipo = (pregunta.ES_ABIERTA == 1 || pregunta.ES_ABIERTA === '1') ? "abierta" : "multiple";
                    if(this.nuevaPregunta.tipo === "abierta")
                    {
                        this.nuevaPregunta.respuestaAbierta = respuestas.length > 0 ? respuestas[0].RESPUESTA : "";
                        this.nuevaPregunta.respuestas = [
                        {
                            texto: "",
                            correcta: false
                        },
                        {
                            texto: "",
                            correcta: false
                        },
                        {
                            texto: "",
                            correcta: false
                        },
                        {
                            texto: "",
                            correcta: false
                        }];
                    }
                    else
                    {
                        this.nuevaPregunta.respuestaAbierta = "";
                        let respuestasFormateadas = respuestas.map(respuesta => (
                        {
                            texto: respuesta.RESPUESTA,
                            correcta: respuesta.CORRECTA == 1 || respuesta.CORRECTA === '1'
                        }));
                        while(respuestasFormateadas.length < 4)
                        {
                            respuestasFormateadas.push(
                            {
                                texto: "",
                                correcta: false
                            });
                        }
                        this.nuevaPregunta.respuestas = respuestasFormateadas;
                    }
                    this.tipoPreguntaDeshabilitado = true;
                }
                else
                {
                    toastr.error("Error al cargar la pregunta: " + response.data.message);
                }
            }
            catch (error)
            {
                toastr.error("Error al cargar la pregunta");
            }
        },

        async guardarPregunta()
        {
            if(this.opcion === "insertar")
            {
                if(!this.nuevaPregunta.pregunta.trim())
                {
                    toastr.error("La pregunta es obligatoria.");
                    return;
                }
                if(!this.nuevaPregunta.tipo)
                {
                    toastr.error("Debe seleccionar un tipo de pregunta.");
                    return;
                }
                if(this.nuevaPregunta.tipo === "abierta")
                {
                    if(!this.nuevaPregunta.respuestaAbierta.trim())
                    {
                        toastr.error("La respuesta para la pregunta abierta es obligatoria.");
                        return;
                    }
                }
                else if(this.nuevaPregunta.tipo === "multiple")
                {
                    const respuestasValidas = this.nuevaPregunta.respuestas.filter(
                        (respuesta) => respuesta.texto.trim()
                    );
                    const algunaCorrecta = respuestasValidas.some(
                        (respuesta) => respuesta.correcta
                    );
                    if(respuestasValidas.length === 0)
                    {
                        toastr.error("Debe agregar al menos una respuesta.");
                        return;
                    }
                    if(!algunaCorrecta)
                    {
                        this.mostrarError = true;
                        toastr.error("Debe seleccionar al menos una respuesta como correcta.");
                        return;
                    }
                }
                const params = new URLSearchParams(window.location.search);
                this.idQuizz = params.get('ID_QUIZZ');
                const preguntaResponse = await axios.post(`${GLOBAL_APISERVER}/private/webinars/insert_pregunta/`, { ID_QUIZZ: this.idQuizz, PREGUNTA: this.nuevaPregunta.pregunta, ES_ABIERTA: this.nuevaPregunta.tipo === "abierta" ? 1 : 0 });
                const preguntaResult = preguntaResponse.data;
                if(preguntaResult.response !== "success")
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Error al guardar la pregunta: " + (preguntaResult.message || "Error desconocido"),
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
                let idPregunta = null;
                if(preguntaResult.data && preguntaResult.data.id)
                {
                    idPregunta = preguntaResult.data.id;
                }
                else if(preguntaResult.id)
                {
                    idPregunta = preguntaResult.id;
                }
                if(!idPregunta)
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "No se pudo obtener el ID de la pregunta creada",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
                if(this.nuevaPregunta.tipo === "abierta")
                {
                    const respuestaAbierta = {
                        ID_PREGUNTA: idPregunta,
                        RESPUESTA: this.nuevaPregunta.respuestaAbierta.trim(),
                        ORDEN: 1,
                        CORRECTA: 1,
                    };
                    const respuestaResponse = await axios.post(`${GLOBAL_APISERVER}/private/webinars/insert_respuesta/`, [respuestaAbierta]);
                    const respuestaResult = respuestaResponse.data;
                    if(respuestaResult.response !== "success")
                    {
                        Swal.fire(
                        {
                            title: "Error",
                            text: "Error al guardar la respuesta: " + (respuestaResult.message || "Error desconocido"),
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                        return;
                    }
                }
                else if(this.nuevaPregunta.tipo === "multiple")
                {
                    const respuestas = this.nuevaPregunta.respuestas
                        .map((respuesta, index) => (
                        {
                            ID_PREGUNTA: idPregunta,
                            RESPUESTA: respuesta.texto.trim(),
                            ORDEN: index + 1,
                            CORRECTA: respuesta.correcta ? 1 : 0,
                        }))
                        .filter((respuesta) => respuesta.RESPUESTA);
                    if(respuestas.length > 0)
                    {
                        const respuestasResponse = await axios.post(`${GLOBAL_APISERVER}/private/webinars/insert_respuesta/`, respuestas);
                        const respuestasResult = respuestasResponse.data;
                        if(respuestasResult.response !== "success")
                        {
                            Swal.fire(
                            {
                                title: "Error",
                                text: "Error al guardar las respuestas: " + (respuestasResult.message || "Error desconocido"),
                                icon: "error",
                                confirmButtonText: "Aceptar"
                            });
                            return;
                        }
                    }
                }
                this.nuevaPregunta = {
                    tipo: "",
                    pregunta: "",
                    respuestaAbierta: "",
                    respuestas: [
                    {
                        texto: "",
                        correcta: false
                    },
                    {
                        texto: "",
                        correcta: false
                    },
                    {
                        texto: "",
                        correcta: false
                    },
                    {
                        texto: "",
                        correcta: false
                    }],
                };
                Swal.fire(
                {
                    title: "¡Excelente!",
                    text: "Pregunta y respuestas guardadas correctamente",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then(result =>
                {
                    if(result.isConfirmed)
                    {
                        $("#vue-modal-insertar-editar").modal('hide');
                        const params = new URLSearchParams(window.location.search);
                        const idQuizz = params.get('ID_QUIZZ');
                        app.obtener_preguntas(idQuizz);
                    }
                });
            }
            else if(this.opcion === "editar")
            {
                if(!this.nuevaPregunta.pregunta.trim())
                {
                    toastr.error("La pregunta es obligatoria.");
                    return;
                }
                if(!this.nuevaPregunta.tipo)
                {
                    toastr.error("Debe seleccionar un tipo de pregunta.");
                    return;
                }
                if(this.nuevaPregunta.tipo === "abierta" && !this.nuevaPregunta.respuestaAbierta.trim())
                {
                    toastr.error("La respuesta para la pregunta abierta es obligatoria.");
                    return;
                }
                if(this.nuevaPregunta.tipo === "multiple")
                {
                    const respuestasValidas = this.nuevaPregunta.respuestas.filter(
                        (respuesta) => respuesta.texto.trim()
                    );
                    const algunaCorrecta = respuestasValidas.some(
                        (respuesta) => respuesta.correcta
                    );
                    if(respuestasValidas.length === 0)
                    {
                        toastr.error("Debe agregar al menos una respuesta.");
                        return;
                    }
                    if(!algunaCorrecta)
                    {
                        this.mostrarError = true;
                        toastr.error("Debe seleccionar al menos una respuesta como correcta.");
                        return;
                    }
                }
                const preguntaResponse = await axios.put(`${GLOBAL_APISERVER}/private/webinars/update_pregunta/`, { ID: this.idPregunta, PREGUNTA: this.nuevaPregunta.pregunta, ES_ABIERTA: this.nuevaPregunta.tipo === "abierta" ? 1 : 0 });
                const preguntaResult = preguntaResponse.data;
                if(preguntaResult.response == "success")
                {
                    Swal.fire(
                    {
                        title: "¡Excelente!",
                        text: "Pregunta actualizada",
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    });
                }
                else
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: "Error al guardar la pregunta: " + preguntaResult.message,
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
                const respuestas = this.nuevaPregunta.tipo === "abierta" ? [
                    {
                        ID_PREGUNTA: this.idPregunta,
                        RESPUESTA: this.nuevaPregunta.respuestaAbierta.trim(),
                        ORDEN: 1,
                        CORRECTA: 1,
                    }] :
                    this.nuevaPregunta.respuestas.map((respuesta, index) => (
                    {
                        ID_PREGUNTA: this.idPregunta,
                        RESPUESTA: respuesta.texto.trim(),
                        ORDEN: index + 1,
                        CORRECTA: respuesta.correcta ? 1 : 0,
                    })).filter(respuesta => respuesta.RESPUESTA.trim());
                const respuestasResponse = await axios.post(`${GLOBAL_APISERVER}/private/webinars/oizm_update_respuestas/`, respuestas);
                const respuestasResult = respuestasResponse.data;
                if(respuestasResult.response !== "success")
                {
                    toastr.error("Error al guardar las respuestas: " + respuestasResult.message);
                    return;
                }
                this.nuevaPregunta = {
                    pregunta: "",
                    respuestas: [
                    {
                        texto: "",
                        correcta: false
                    },
                    {
                        texto: "",
                        correcta: false
                    },
                    {
                        texto: "",
                        correcta: false
                    },
                    {
                        texto: "",
                        correcta: false
                    }, ],
                };
                Swal.fire(
                {
                    title: "¡Excelente!",
                    text: "Pregunta actualizada",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then(result =>
                {
                    if(result.isConfirmed)
                    {
                        $("#vue-modal-insertar-editar").modal('hide');
                        const params = new URLSearchParams(window.location.search);
                        const idQuizz = params.get('ID_QUIZZ');
                        app.obtener_preguntas(idQuizz);
                    }
                });
            }
        },
    },

    created()
    {
        const urlParams = new URLSearchParams(window.location.search);
        this.idQuizz = urlParams.get("idQuizz");
        const urlParamsPregunta = new URLSearchParams(window.location.search);
        const idPregunta = urlParamsPregunta.get("idPregunta");
        if(idPregunta)
        {
            this.cargarPregunta(idPregunta);
        }
    },
});
