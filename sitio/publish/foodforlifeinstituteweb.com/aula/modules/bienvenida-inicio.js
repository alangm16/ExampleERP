axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_usuario: "",
        id_curso: "",
        creditos: 0,
        porcentaje_barra: 0,
        porcentaje_barra2: 80,
        total: 0,
        LINK: '',
        modulos: [],
        cursos: [],
        cursos_activos: [],
        cursos_pasados: [],
        recursos: [],
        cursos_linea: {},
        talleres: [],
        congresos: [],
        diplomados: [],
        notificaciones: [],
        repo: "",
        fecha_text: "",
        mostrar_cursos: false,
        etiqueta1: "",
        etiqueta2: "",
        etiqueta3: "",
        etiqueta4: "",
        permalink1: "",
        permalink2: "",
        permalink3: "",
        permalink4: "",
        etiquetaWeb1: "",
        etiquetaWeb2: "",
        etiquetaWeb3: "",
        etiquetaWeb4: "",
        idWeb1: "",
        idWeb2: "",
        idWeb3: "",
        idWeb4: "",
        recomenCursos: {},
        recomenWebinars: {},
        mostrar_cursos_recomendados: false,
        calendario: null,
        respuestasEnc: "",
        mostrar_webinars_recomendados: false,
        contestado: "",
        actualizado: "",
        tareas_pendientes: [],
        tareas_entregadas: [],
        tareas_atrasadas: [],
        cursos_todos: [],
        tareas_todas: [],
        filtroSeleccionado: 'todos',
        mostrarFiltro: true,
        categoriasDisponibles: [],
        indiceTareasInicio: 0,
        tareasPorPagina: 3,
        busquedaCursos: "",
    },

    async mounted()
    {
        //this.id_usuario=id_usuario;
        let th = this;
        let date = new Date();
        this.fecha_text = this.date = date.getFullYear() + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + ("0" + (date.getDate())).slice(-2) + " ";
        /* this.obtener_id_web_usuario(); */
        await this.verificarEncuesta();
        await this.get_all_cursos();
        await this.obtener_notificaciones();
        await this.obtener_tareas();
        await this.obtener_cursos_linea_recomendaciones();
        await this.obtener_webinars_recomendaciones();
        this.repo = global_public_repo;
        this.getCreditosUsuario(this.id_usuario).then(creditos =>
        {
            if(creditos == null)
            {
                th.creditos = 0;
            }
            else
            {
                th.creditos = creditos;
                th.porcentaje_barra = th.creditos / 30 * 100;
                th.porcentaje_barra = th.porcentaje_barra.toFixed(2) + '%';
            }
        });
        if(document.getElementById("activos") != null)
        {
            if(document.getElementById("activos").classList.contains("show"))
            {
                this.mostrar_webinars_recomendados = true;
            }
        }
        if(document.getElementById("cursos") != null)
        {
            if(document.getElementById("cursos").classList.contains("show"))
            {
                this.mostrar_cursos_recomendados = true;
            }
        }
        jQuery(document).ready(function()
        {
            app.calendarioInit();
        });
        $(this.$el).foundation();
    },

    computed:
    {
        cursosFiltrados: function()
        {
            if(!this.cursos_todos || this.cursos_todos.length === 0)
            {
                return [];
            }
            let cursos = this.cursos_todos;
            // Aplicar filtro de búsqueda
            if(this.busquedaCursos.trim() !== "")
            {
                const busqueda = this.busquedaCursos.toLowerCase().trim();
                cursos = cursos.filter(curso =>
                    (curso.NOMBRE && curso.NOMBRE.toLowerCase().includes(busqueda)) ||
                    (curso.DESCRIPCION && curso.DESCRIPCION.toLowerCase().includes(busqueda)) ||
                    (curso.CATEGORIA && curso.CATEGORIA.toLowerCase().includes(busqueda))
                );
            }
            // Aplicar filtro de categoría
            if(this.filtroSeleccionado !== 'todos')
            {
                if(this.filtroSeleccionado === 'otros')
                {
                    // Para "otros", mostrar cursos sin categoría o con categoría vacía
                    cursos = cursos.filter(curso => !curso.CATEGORIA || curso.CATEGORIA === '');
                }
                else
                {
                    // Para otras categorías, filtrar exactamente
                    cursos = cursos.filter(curso => curso.CATEGORIA === this.filtroSeleccionado);
                }
            }
            return cursos;
        },

        tareasVisibles: function()
        {
            if(!this.tareas_todas || this.tareas_todas.length === 0)
            {
                return [];
            }
            return this.tareas_todas.slice(this.indiceTareasInicio, this.indiceTareasInicio + this.tareasPorPagina);
        },

        puedeNavegarArriba: function()
        {
            return this.indiceTareasInicio > 0;
        },

        puedeNavegarAbajo: function()
        {
            return this.indiceTareasInicio + this.tareasPorPagina < this.tareas_todas.length;
        }
    },

    methods:
    {
        navegarTareas(direccion)
        {
            if(direccion === 'arriba' && this.puedeNavegarArriba)
            {
                this.indiceTareasInicio = Math.max(0, this.indiceTareasInicio - 1);
            }
            else if(direccion === 'abajo' && this.puedeNavegarAbajo)
            {
                this.indiceTareasInicio = Math.min(
                    this.tareas_todas.length - this.tareasPorPagina,
                    this.indiceTareasInicio + 1
                );
            }
        },

        convertir_fecha_texto(fecha)
        {
            let fechaLocal;
            if(typeof fecha === 'string')
            {
                const partes = fecha.split('-');
                if(partes.length === 3)
                {
                    fechaLocal = new Date(parseInt(partes[0]), parseInt(partes[1]) - 1, parseInt(partes[2]));
                }
                else
                {
                    fechaLocal = new Date(fecha);
                }
            }
            else
            {
                fechaLocal = new Date(fecha);
            }
            const opciones = {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                timeZone: 'America/Mexico_City'
            };
            const fechaTexto = fechaLocal.toLocaleDateString('es-ES', opciones);
            return fechaTexto;
        },

        convertir_fecha_hora_texto(fecha_hora)
        {
            let fechaLocal;
            if(typeof fecha_hora === 'string')
            {
                if(fecha_hora.includes('T'))
                {
                    fechaLocal = new Date(fecha_hora);
                }
                else
                {
                    const partes = fecha_hora.split(' ');
                    if(partes.length >= 1)
                    {
                        const fechaPartes = partes[0].split('-');
                        if(fechaPartes.length === 3)
                        {
                            const horaPartes = partes.length > 1 ? partes[1].split(':') : [0, 0, 0];
                            fechaLocal = new Date(
                                parseInt(fechaPartes[0]),
                                parseInt(fechaPartes[1]) - 1,
                                parseInt(fechaPartes[2]),
                                parseInt(horaPartes[0]) || 0,
                                parseInt(horaPartes[1]) || 0,
                                parseInt(horaPartes[2]) || 0
                            );
                        }
                        else
                        {
                            fechaLocal = new Date(fecha_hora);
                        }
                    }
                    else
                    {
                        fechaLocal = new Date(fecha_hora);
                    }
                }
            }
            else
            {
                fechaLocal = new Date(fecha_hora);
            }
            const opciones = {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                timeZone: 'America/Mexico_City'
            };
            const fechaHoraTexto = fechaLocal.toLocaleDateString('es-ES', opciones);
            return fechaHoraTexto;
        },

        formatearHora(hora)
        {
            // Asumiendo que hora viene como "hh:mm:ss"
            return hora.substring(0, 5); // toma los primeros 5 caracteres "hh:mm"
        },

        async get_all_cursos()
        {
            const allCursos = await axios.get(global_apiserver + "/public/cursos/obtener_cursos_webinars_usuario/?id_usuario=" + this.id_usuario);
            if(allCursos.data.response === 'success')
            {
                this.cursos_todos = allCursos.data.data.WEBINARS.concat(allCursos.data.data.CURSOS);
                this.cursos_todos.forEach(curso =>
                {
                    if(curso.CATEGORIA && ['Talleres', 'Congreso', 'Diplomados'].includes(curso.CATEGORIA))
                    {
                        curso.PROGRESO = null;
                        curso.ES_WEBINAR = true;
                        curso.TIPO_CURSO = 'webinar';
                    }
                    else if(curso.CATEGORIA === 'Curso')
                    {
                        curso.ES_WEBINAR = false;
                        curso.TIPO_CURSO = 'curso';
                        if(typeof curso.PROGRESO !== 'number' || isNaN(curso.PROGRESO))
                        {
                            curso.PROGRESO = 0;
                        }
                    }
                });
                const categorias = {
                    Talleres: [],
                    Congreso: [],
                    Diplomados: []
                };
                this.cursos_todos.forEach(curso =>
                {
                    if(curso.CATEGORIA in categorias)
                    {
                        categorias[curso.CATEGORIA].push(curso);
                    }
                });
                this.talleres = categorias.Talleres;
                this.congresos = categorias.Congreso;
                this.diplomados = categorias.Diplomados;
                this.cursos = this.talleres.concat(this.congresos).concat(this.diplomados);
                this.cursos_activos = this.cursos;
                this.procesar_etiquetas_para_recomendaciones();
                this.actualizarCategorias();
            }
        },

        mostrar_recomendaciones(seccion)
        {
            if(seccion == "cursos")
            {
                this.mostrar_cursos_recomendados = true;
                this.mostrar_webinars_recomendados = false;
            }
            else if(seccion == "webinars")
            {
                this.mostrar_cursos_recomendados = false;
                this.mostrar_webinars_recomendados = true;
            }
            else
            {
                this.mostrar_cursos_recomendados = false;
                this.mostrar_webinars_recomendados = false;
            }
        },

        async obtener_id_web_usuario()
        {
            const resId = await axios.get(global_apiserver + "/public/webinars/usuario_by_email/?email=" + email);
            if(resId.data.response === 'success')
            {
                this.id_usuario = resId.data.data.ID;
            }
            if(resId.data.data.ACTUALIZADO == "0")
            {
                Swal.fire(
                {
                    title: "¡Aviso Importante!",
                    text: "Verifica tus datos personales sean los correctos para una mejor experiencia",
                    icon: "success",
                    confirmButtonText: "De acuerdo",
                }).then(function(result)
                {
                    if(result.isConfirmed)
                    {
                        window.location = "./editar-usuario";
                    }
                })
            }
        },

        async getCreditosUsuario(usuario_id)
        {
            let response = await axios.get(global_apiserver + '/public/cursos/creditos-usuario/?id_usuario=' + usuario_id);
            let creditos = response.data.data;
            return creditos;
        },

        async obtener_cursos()
        {
            const resCursos = await axios.get(global_apiserver + "/public/webinars/cursos/usuario/?id=" + this.id_usuario);
            let etiquetasWebinars = [];
            let idWebinars = [];
            if(resCursos.data.response === 'success')
            {
                this.cursos = resCursos.data.data;
                this.cursos_activos = this.cursos;
                this.cursos_todos = resCursos.data.data;
                const categorias = {
                    Talleres: [],
                    Congreso: [],
                    Diplomados: []
                };
                resCursos.data.data.forEach(curso =>
                {
                    if(curso.CATEGORIA in categorias)
                    {
                        categorias[curso.CATEGORIA].push(curso);
                    }
                });
                this.talleres = categorias.Talleres;
                this.congresos = categorias.Congreso;
                this.diplomados = categorias.Diplomados;
                //Se obtienen etiquetas e id's de webinars inscritos
                for(let i = 0; i < this.cursos.length; i++)
                {
                    etiquetasWebinars[i] = this.cursos[i].ETIQUETAS;
                    idWebinars[i] = this.cursos[i].ID;
                }
            }
            //Asignación etiquetas webinars
            etiquetasWebinars[0] !== undefined ? this.etiquetaWeb1 = etiquetasWebinars[0] : this.etiquetaWeb1 = '-';
            etiquetasWebinars[1] !== undefined ? this.etiquetaWeb2 = etiquetasWebinars[1] : this.etiquetaWeb2 = '-';
            etiquetasWebinars[2] !== undefined ? this.etiquetaWeb3 = etiquetasWebinars[2] : this.etiquetaWeb3 = '-';
            etiquetasWebinars[3] !== undefined ? this.etiquetaWeb4 = etiquetasWebinars[3] : this.etiquetaWeb4 = '-';
            //Asignación id's webinars
            idWebinars[0] !== undefined ? this.idWeb1 = idWebinars[0] : this.idWeb1 = '-';
            idWebinars[1] !== undefined ? this.idWeb2 = idWebinars[1] : this.idWeb2 = '-';
            idWebinars[2] !== undefined ? this.idWeb3 = idWebinars[2] : this.idWeb3 = '-';
            idWebinars[3] !== undefined ? this.idWeb4 = idWebinars[3] : this.idWeb4 = '-';
        },

        async obtener_cursos_en_linea()
        {
            const resLinea = await axios.get(global_apiserver + "/public/cursos/cursos_linea/usuario/?id=" + this.id_usuario);
            let etiquetasUsuario = [];
            let permalinkCurso = [];
            this.cursos_todos = this.cursos_todos.concat(resLinea.data.data);
            if(resLinea.data.response === 'success')
            {
                this.cursos_linea = resLinea.data.data;
                //Se obtienen etiquetas y permalinks de cursos inscritos
                for(let i = 0; i < this.cursos_linea.length; i++)
                {
                    etiquetasUsuario[i] = this.cursos_linea[i].ETIQUETAS;
                    permalinkCurso[i] = this.cursos_linea[i].PERMALINK;
                }
                if(this.cursos_linea.length > 0)
                {
                    this.mostrar_cursos = true;
                }
            }
            //Asignacion etiquetas cursos
            etiquetasUsuario[0] !== undefined ? this.etiqueta1 = etiquetasUsuario[0] : this.etiqueta1 = "-";
            etiquetasUsuario[1] !== undefined ? this.etiqueta2 = etiquetasUsuario[1] : this.etiqueta2 = "-";
            etiquetasUsuario[2] !== undefined ? this.etiqueta3 = etiquetasUsuario[2] : this.etiqueta3 = "-";
            etiquetasUsuario[3] !== undefined ? this.etiqueta4 = etiquetasUsuario[3] : this.etiqueta4 = "-";
            //Asignacion permalink cursos
            permalinkCurso[0] !== undefined ? this.permalink1 = permalinkCurso[0] : this.permalink1 = "-";
            permalinkCurso[1] !== undefined ? this.permalink2 = permalinkCurso[1] : this.permalink2 = "-";
            permalinkCurso[2] !== undefined ? this.permalink3 = permalinkCurso[2] : this.permalink3 = "-";
            permalinkCurso[3] !== undefined ? this.permalink4 = permalinkCurso[3] : this.permalink4 = "-";
            // Actualizar categorías después de agregar cursos en línea
            this.actualizarCategorias();
        },

        async obtener_tareas()
        {
            const res = await axios.get(global_apiserver + "/public/cursos/obtener_tareas_pendientes_atrasadas/?id_usuario=" + this.id_usuario);
            if(res.data.response === 'success')
            {
                this.tareas_atrasadas = res.data.data.TAREAS_ATRASADAS;
                this.tareas_pendientes = res.data.data.TAREAS_PENDIENTES;
            }
            this.tareas_todas = this.tareas_atrasadas.concat(this.tareas_pendientes);
        },

        async obtener_cursos_linea_recomendaciones()
        {
            const resReco = await axios.get(global_apiserver + "/public/cursos/cursos_linea/recomendaciones/?permalink1=" + this.permalink1 + "&permalink2=" + this.permalink2 + "&permalink3=" + this.permalink3 + "&permalink4=" + this.permalink4 + "&etiqueta1=" + this.etiqueta1 + "&etiqueta2=" + this.etiqueta2 + "&etiqueta3=" + this.etiqueta3 + "&etiqueta4=" + this.etiqueta4);
            if(resReco.data.response === 'success')
            {
                this.recomenCursos = resReco.data.data;
            }
        },

        async obtener_webinars_recomendaciones()
        {
            const resRecoWebinars = await axios.get(global_apiserver + "/public/webinars/cursos_reco/usuario/?etiquetaWeb1=" + this.etiquetaWeb1 + "&etiquetaWeb2=" + this.etiquetaWeb2 + "&etiquetaWeb3=" + this.etiquetaWeb3 + "&etiquetaWeb4=" + this.etiquetaWeb4 + "&idWeb1=" + this.idWeb1 + "&idWeb2=" + this.idWeb2 + "&idWeb3=" + this.idWeb3 + "&idWeb4=" + this.idWeb4);
            if(resRecoWebinars.data.response === 'success')
            {
                this.recomenWebinars = resRecoWebinars.data.data;
            }
        },

        async obtener_recursos()
        {
            for(curso of this.cursos)
            {
                const resRecursos = await axios.get(global_apiserver + "/public/webinars/curso/recursos/?curso=" + curso.ID);
                if(resRecursos.data.response === 'success')
                {
                    curso.RECURSOS = resRecursos.data.data;
                    this.recursos.push(...curso.RECURSOS);
                }
                else
                {
                    curso.RECURSOS = [];
                }
            }
        },

        filtrar_recursos(id_curso)
        {
            return this.recursos.filter(recurso => recurso.ID_CURSO === id_curso);
        },

        calendarioInit: function()
        {
            var calendarEl = document.getElementById('calendarioEl');
            app.calendario = new FullCalendar.Calendar(calendarEl,
            {
                themeSystem: 'bootstrap',
                headerToolbar:
                {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },

                locale: 'es',
                nowIndicator: true,
                initialView: 'dayGridMonth',
                now: new Date(Date.now()),
                editable: false,
                dayMaxEventRows: 3,
                navLinks: true,
                eventClick: function(info)
                {
                    $("#myModal").modal("show");
                    const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                    const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                    const numeroDia = dias[new Date(info.event.start).getDay()];
                    const formatoFecha = (current_datetime) =>
                    {
                        let formatted_date = dias[new Date(info.event.start).getDay()] + " " + ('0' + current_datetime.getDate()).slice(-2).toString() + " de " + (meses[current_datetime.getMonth()]) + " del " + current_datetime.getFullYear();
                        return formatted_date;
                    }
                    const formatoHora = (current_datetime) =>
                    {
                        let formatted_date = ('0' + current_datetime.getHours()).slice(-2).toString() + ":" + ('0' + current_datetime.getMinutes()).slice(-2).toString() + ":" + ('0' + current_datetime.getSeconds()).slice(-2).toString();
                        return formatted_date;
                    }
                    const formatoFechaGoogle = (current_datetime) =>
                    {
                        let formatted_date = current_datetime.getFullYear() + "" +
                            ('0' + current_datetime.getMonth()).slice(-2).toString() + "" +
                            ('0' + current_datetime.getDate()).slice(-2).toString() + "T" +
                            ('0' + current_datetime.getHours()).slice(-2).toString() + "" +
                            ('0' + current_datetime.getMinutes()).slice(-2).toString() + "" +
                            ('0' + current_datetime.getSeconds()).slice(-2).toString();
                        return formatted_date;
                    }
                    document.getElementById('evento').innerHTML = info.event.title;
                    document.getElementById('fecha').innerHTML = formatoFecha(info.event.start);
                    document.getElementById('hora').innerHTML = formatoHora(info.event.start) + " - " + formatoHora(info.event.end);
                    document.getElementById("google").href = "https://calendar.google.com/calendar/u/0/r/eventedit?text=" +
                        encodeURIComponent(info.event.title) + "&dates=" +
                        formatoFechaGoogle(info.event.start) + "/" +
                        formatoFechaGoogle(info.event.end) + "&details=&location=Plataforma%20Food%20For%20Life&trp=false&sprop=&sprop=name:";
                },

                eventDidMount: async function(info)
                {
                    tippy(info.el,
                    {
                        content: info.event.title
                    });
                },
                //recupera los eventos desde la BD
                events: async function(info, successCallback, failureCallback)
                {
                    let start = info.start.toISOString().slice(0, 19).replace('T', ' ');
                    let end = info.end.toISOString().slice(0, 19).replace('T', ' ');
                    eventosDB = await app.getEventosRango(start, end);
                    if(eventosDB)
                    {
                        let eventosAll = eventosDB.map(element =>
                        {
                            let inicio = app.convierteZonaHoraria(`${element.FECHA_INICIO}Z`);
                            //si fin es nulo, la duración por defecto es una hora
                            let fin = element.FECHA_FIN ? app.convierteZonaHoraria(`${element.FECHA_FIN}Z`) : moment(inicio).add(1, 'h').toDate();
                            let todoElDia = fin - inicio >= 24 * 3600 * 1000 ? true : false;
                            return {
                                id: element.ID,
                                title: element.TITULO,
                                start: inicio,
                                end: fin,
                                className: "fc-event-light fc-event-solid-primary",
                                allDay: todoElDia
                            }
                        });
                        successCallback(eventosAll);
                    }
                    else failureCallback();
                },
            });
            app.calendario.render();
        },

        getEventosRango: async function(start, end)
        {
            const response = await axios.get(global_apiserver + `/public/webinars/eventos/no_borrados/rango/?start=${start}&end=${end}`);
            if(response.data.response === "success")
                return response.data.data;
            else return [];
        },
        //recibe string en UTC, devuelve la fecha en la zona horaria actual
        convierteZonaHoraria(fechaStr)
        {
            const zona = Intl.DateTimeFormat().resolvedOptions().timeZone;
            return new Date(new Date(fechaStr).toLocaleString("en-US",
            {
                timeZone: zona
            }));
        },

        formatear_fecha: function(fecha)
        {
            return moment(fecha).format('DD-MM-YYYY');
        },

        diferencia_fecha_cursos_activos: function(fecha_i)
        {
            let fecha_inicio = moment(fecha_i);
            let fecha_actual = moment();
            let dif = fecha_inicio.diff(fecha_actual, 'days', true);
            let dias = Math.ceil(dif);
            if(dif > 0)
            {
                return `Faltan ${dias} día(s) para que inicie el curso`;
            }
            else if(parseInt(dif) === 0)
            {
                return `¡El curso inicia hoy!`;
            }
            else
            {
                return `El curso inició hace ${Math.abs(dias)} día(s)`;
            }
        },

        async verificarEncuesta()
        {
            await this.obtener_id_web_usuario();
            //Verificamos si ya ha contestado el usuario
            const validarEncuesta = await axios.get(global_apiserver + "/public/webinars/check_contestado_encuesta/?id=" + this.id_usuario);
            if(validarEncuesta.data.response === "success")
            {
                this.contestado = 0;
            }
            else
            {
                this.contestado = 1;
            }
        },

        mostrarEncuesta()
        {
            this.verificarEncuesta();
            let aleat1 = Math.round(Math.random() * 5);
            let aleat2 = Math.round(Math.random() * 5);
            if(aleat1 == aleat2 && this.contestado == 0)
            {
                return (true)
            }
            else
            {
                return (false);
            }
        },

        guardarRespuestas()
        {
            //Almacenan respuestas
            var res1, res2, res3, res4, res5;
            document.getElementById("answer-1").value == "" ? res1 = "Sin respuesta" : res1 = document.getElementById("answer-1").value;
            document.getElementById("answer-2").value == "" ? res2 = "Sin respuesta" : res2 = document.getElementById("answer-2").value;
            document.getElementById("answer-3").value == "" ? res3 = "Sin respuesta" : res3 = document.getElementById("answer-3").value;
            document.getElementById("answer-4").value == "" ? res4 = "Sin respuesta" : res4 = document.getElementById("answer-4").value;
            document.getElementById("answer-5").value == "" ? res5 = "Sin respuesta" : res5 = document.getElementById("answer-5").value;
            let answers = res1 + "@" + res2 + "@" + res3 + "@" + res4 + "@" + res5;
            this.respuestasEnc = answers;
            this.enviarRespuestas();
        },

        async obtener_notificaciones()
        {
            const resNotificaciones = await axios.get(global_apiserver + "/public/webinars/notificaciones/?user=" + this.id_usuario);
            this.notificaciones = resNotificaciones.data.data;
        },

        async enviarRespuestas()
        {
            //Enviar respuestas a la BD
            let post_data = {
                ID_USUARIO: this.id_usuario,
                RESPUESTAS: this.respuestasEnc,
                CONTESTADO: 1
            }
            const resEncuesta = await axios.post(global_apiserver + '/public/webinars/encuesta/', post_data).catch(function(error)
            {
                console.log(error);
            });
            if(resEncuesta.data.response === 'success')
            {
                Swal.fire(
                {
                    title: "¡Excelente!",
                    text: "Tus respuestas se han enviado correctamente",
                    icon: "success"
                })
            }
            else
            {
                Swal.fire(
                {
                    title: "Error",
                    text: "Algo salió mal",
                    icon: "error"
                })
            }
        },

        redirigir_tarea(tarea)
        {
            localStorage.setItem("tarea", JSON.stringify(tarea));
            if(tarea.TIPO_CURSO === 'Webinar')
            {
                location.href = 'clases-activas?id_clase=' + tarea.ID_CLASE + '&id_fecha=' + tarea.ID_WEBINAR_DETALLE + '&titulo_clase=' + tarea.TITULO_CLASE;
            }
            else if(tarea.TIPO_CURSO === 'Curso')
            {
                location.href = 'clase/' + tarea.ID;
            }
        },

        redirigir_curso_linea(link)
        {
            location.href = 'online/' + link
        },

        actualizarCategorias()
        {
            const categorias = new Set();
            let cursosSinCategoria = 0;
            this.cursos_todos.forEach(curso =>
            {
                if(curso.CATEGORIA)
                {
                    categorias.add(curso.CATEGORIA);
                }
                else
                {
                    cursosSinCategoria++;
                }
            });
            // Convertir Set a Array y mapear a objetos con valor y etiqueta
            this.categoriasDisponibles = Array.from(categorias).map(categoria => (
            {
                valor: categoria,
                etiqueta: this.obtenerEtiquetaCategoria(categoria)
            }));
            // Si hay cursos sin categoría, agregar opción "Otros cursos"
            if(cursosSinCategoria > 0)
            {
                this.categoriasDisponibles.push(
                {
                    valor: 'otros',
                    etiqueta: 'Otros cursos'
                });
            }
            this.mostrarFiltro = categorias.size > 1 || cursosSinCategoria > 0;
        },

        obtenerEtiquetaCategoria(categoria)
        {
            const etiquetas = {
                'Talleres': 'Drop Ins',
                'Diplomados': 'Diplomados',
                'Congreso': 'Congreso',
                'Curso': 'Cursos',
                'otros': 'Otros cursos'
            };
            return etiquetas[categoria] || categoria;
        },

        getCursoUrl(curso)
        {
            if(curso.ES_WEBINAR === true || curso.TIPO_CURSO === 'webinar' ||
                curso.PROGRESO === null || curso.PROGRESO === undefined)
            {
                return `cursos-activos&curso=${curso.PERMALINK}&fecha=${curso.ID_FECHA}`;
            }
            else if(curso.TIPO_CURSO === 'curso' || curso.CATEGORIA === 'Curso')
            {
                return `online/${curso.PERMALINK}`;
            }
            else
            {
                return `cursos-activos&curso=${curso.PERMALINK}&fecha=${curso.ID_FECHA}`;
            }
        },

        procesar_etiquetas_para_recomendaciones()
        {
            let etiquetas_webinars = [];
            let id_webinars = [];
            let etiquetas_usuarios = [];
            let permalink_cursos = [];
            this.cursos_todos.forEach(curso =>
            {
                if(curso.CATEGORIA && ['Talleres', 'Congreso', 'Diplomados'].includes(curso.CATEGORIA))
                {
                    etiquetas_webinars.push(curso.ETIQUETAS);
                    id_webinars.push(curso.ID);
                }
            });
            this.cursos_todos.forEach(curso =>
            {
                if(curso.CATEGORIA === 'Curso')
                {
                    etiquetas_usuarios.push(curso.ETIQUETAS);
                    permalink_cursos.push(curso.PERMALINK);
                }
            });
            // Asignación etiquetas webinars
            etiquetas_webinars[0] !== undefined ? this.etiquetaWeb1 = etiquetas_webinars[0] : this.etiquetaWeb1 = '-';
            etiquetas_webinars[1] !== undefined ? this.etiquetaWeb2 = etiquetas_webinars[1] : this.etiquetaWeb2 = '-';
            etiquetas_webinars[2] !== undefined ? this.etiquetaWeb3 = etiquetas_webinars[2] : this.etiquetaWeb3 = '-';
            etiquetas_webinars[3] !== undefined ? this.etiquetaWeb4 = etiquetas_webinars[3] : this.etiquetaWeb4 = '-';
            // Asignación id's webinars
            id_webinars[0] !== undefined ? this.idWeb1 = id_webinars[0] : this.idWeb1 = '-';
            id_webinars[1] !== undefined ? this.idWeb2 = id_webinars[1] : this.idWeb2 = '-';
            id_webinars[2] !== undefined ? this.idWeb3 = id_webinars[2] : this.idWeb3 = '-';
            id_webinars[3] !== undefined ? this.idWeb4 = id_webinars[3] : this.idWeb4 = '-';
            // Asignación etiquetas cursos
            etiquetas_usuarios[0] !== undefined ? this.etiqueta1 = etiquetas_usuarios[0] : this.etiqueta1 = "-";
            etiquetas_usuarios[1] !== undefined ? this.etiqueta2 = etiquetas_usuarios[1] : this.etiqueta2 = "-";
            etiquetas_usuarios[2] !== undefined ? this.etiqueta3 = etiquetas_usuarios[2] : this.etiqueta3 = "-";
            etiquetas_usuarios[3] !== undefined ? this.etiqueta4 = etiquetas_usuarios[3] : this.etiqueta4 = "-";
            // Asignación permalink cursos
            permalink_cursos[0] !== undefined ? this.permalink1 = permalink_cursos[0] : this.permalink1 = "-";
            permalink_cursos[1] !== undefined ? this.permalink2 = permalink_cursos[1] : this.permalink2 = "-";
            permalink_cursos[2] !== undefined ? this.permalink3 = permalink_cursos[2] : this.permalink3 = "-";
            permalink_cursos[3] !== undefined ? this.permalink4 = permalink_cursos[3] : this.permalink4 = "-";
            if(etiquetas_usuarios.length > 0)
            {
                this.mostrar_cursos = true;
            }
        }
    }
});
