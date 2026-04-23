axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        alumnos: [],
        progreso_grupal: {},
        imagenes_reporte: [],
        total_de_paginas: null,
        resultados_por_pagina: 25,
        total_de_resultados: 0,
        pagina_actual: global_pagina,
        global_repo: "",
        id: 0,
        usuarios_con_evidencias: [],
        usuarios_preguntas: [],
        cupones: [],
        paso: 0,
        cupon_seleccionado: [],
        action: '',
        doc_url: '',
        filtro: "",
        feedback: '- Inicializando... -',
        terminado: true,
        cancelar: false,
        mostrar_filtros: false,
        filtro_estatus: null,
        filtro_cupon: null,
        filtro_estado_publico: null,
        filtro_estado: 0,
        cupones_disponibles: ['BUAP10M      R2', 'UNAM10', 'PRUEBA1', 'MARIPA'],
        estadosMexico: [
            "Aguascalientes", "Baja California", "Baja California Sur", "Campeche",
            "Chiapas", "Chihuahua", "Ciudad de México", "Coahuila", "Colima",
            "Durango", "Estado de México", "Guanajuato", "Guerrero", "Hidalgo",
            "Jalisco", "Michoacán", "Morelos", "Nayarit", "Nuevo León", "Oaxaca",
            "Puebla", "Querétaro", "Quintana Roo", "San Luis Potosí", "Sinaloa",
            "Sonora", "Tabasco", "Tamaulipas", "Tlaxcala", "Veracruz", "Yucatán",
            "Zacatecas"
        ],
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 25,
        convertible: null,
        isLoading: false,
        debounceTimer: null,
        minCharsToSearch: 2,
        alumnoModal: null,
        cuponesAlumno: [],
        cuponNuevo: null,
        buscarcupon: "",
        CONFIG: {}
    },

    mounted: function()
    {
        let th = this;
        this.get_all_alumnos();
        this.get_all_cupones();
        this.get_all_imagenes();
        this.global_repo = GLOBAL_PUBLIC_REPO;

        // Pausar/resetear video al cerrar el modal (colócalo dentro de mounted() o al final del archivo)
        $('#modal-preview-archivo').on('hidden.bs.modal', function ()
        {
            const videoEl = document.querySelector('#modal-preview-archivo video');
            if (videoEl)
            {
                try {
                    videoEl.pause();
                    videoEl.currentTime = 0;
                    // opcional: quitar src de <source> si quieres liberar memoria
                    // $(videoEl).find('source').attr('src', '');
                    // videoEl.load();
                } catch (e) {
                    console.warn('Error al pausar/resetear video al cerrar modal:', e);
                }
            }
        });
    },

    computed:
    {
        alumnos_filtrados()
        {
            return this.alumnos;
        },

        cuponesFiltrados()
        {
            if(!this.buscarcupon || this.buscarcupon.trim() === "")
            {
                return this.cuponesAlumno || [];
            }
            const busqueda = this.buscarcupon.toLowerCase().trim();
            return (this.cuponesAlumno || []).filter(c =>
            {
                const cupon = (c.CUPON || "").toLowerCase();
                return cupon.includes(busqueda);
            });
        }
    },

    watch:
    {
        filtro: function(newValue, oldValue)
        {
            clearTimeout(this.debounceTimer);
            if(newValue.length >= this.minCharsToSearch || newValue.length === 0)
            {
                this.debounceTimer = setTimeout(() =>
                {
                    this.pagina_actual = 1;
                    this.get_all_alumnos();
                }, 300);
            }
        },

        filtro_estado: function()
        {
            this.pagina_actual = 1;
            this.get_all_alumnos();
        },

        filtro_estado_publico: function()
        {
            this.pagina_actual = 1;
            this.get_all_alumnos();
        },

        filtro_cupon: function()
        {
            this.pagina_actual = 1;
            this.get_all_alumnos();
        }
    },
    methods:
    {
        limpiar_filtros: function()
        {
            this.filtro = "";
            this.filtro_estado = 0;
            this.filtro_cupon = null;
            this.filtro_estado_publico = null;
            this.convertible = null;
            this.ejecutar_busqueda();
        },

        cambiar_cantidad_registros: function()
        {
            this.resultados_por_pagina = this.cantidad_registros_elegida;
            this.pagina_actual = 1;
            this.get_all_alumnos();
        },

        ejecutar_busqueda: function()
        {
            this.pagina_actual = 1;
            this.get_all_alumnos();
        },

        abrir_modal_wizard: function()
        {
            $("#vue-modal-wizard").modal('show');
            this.$nextTick(() =>
            {
                if(!this.wizard)
                {
                    this.init();
                }
            });
        },

        init: function()
        {
            const th = this
            th.wizard = new KTWizard('kt_wizard',
            {
                startStep: 1,
                clickableSteps: false
            })
            th.wizard.on('beforeNext', function(wizard)
            {
                const paso = wizard.getStep()
                if(paso == 2 && (!(th.action) || !(th.cupon_seleccionado)))
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: "Error de procesamiento."
                    })
                }
            })
            th.wizard.on('change', function(wizard)
            {
                const paso = wizard.getStep()
                if(paso == 3 && th.action == 'reporte')
                {
                    console.log('Paso 3')
                    th.cola_pdf()
                }
                if(paso == 2)
                {
                    document.getElementById('reporteGrupalIframe').src = "";
                    document.getElementById('reporteGrupalIframe').display = "none";
                    document.getElementById('anim').style.display = "";
                    document.getElementById('btn_descarga').style.display = "none";
                }
            });
        },

        temporizador: async function(tiempo)
        {
            return new Promise(resolve =>
            {
                setTimeout(resolve, tiempo);
            });
        },

        cola_pdf: async function()
        {
            const th = this;
            while(!this.terminado)
            {
                this.feedback = '- Cancelando PDF anterior... -';
                await th.temporizador(500);
            }
            if(th.cupon_seleccionado && th.cupon_seleccionado.CUPON)
            {
                th.obtener_progreso_grupal(th.cupon_seleccionado.CUPON);
            }
        },

        dar_baja_alta: async function(cupon, accion)
        {
            let response = await axios.put(GLOBAL_APISERVER + '/private/webinars/usuarios-baja-alta-cupon/', null, { params: { CUPON: cupon, ACCION: accion } });
            if(response['data']['response'] == "success")
            {
                const accion_texto = accion == 0 ? 'alta' : 'baja';
                if(document.getElementById('anim'))
                {
                    document.getElementById('anim').style.display = "none";
                }
                Swal.fire(
                {
                    icon: "success",
                    title: "¡Éxito!",
                    text: `Usuarios de ${cupon} dados de ${accion_texto} exitosamente`,
                    timerProgressBar: true
                }).then(() =>
                {
                    const prevBtn = document.querySelector('[data-wizard-type="action-prev"]');
                    if(prevBtn) prevBtn.click();
                });
            }
        },

        descarga: function()
        {
            const th = this
            let a = document.createElement('a')
            a.href = th.doc_url
            a.download = th.cupon_seleccionado.CUPON
            document.body.appendChild(a)
            a.click()
            document.body.removeChild(a)
        },

        get_all_alumnos: async function()
        {
            let th = this;
            th.isLoading = true;
            let params = {
                page: th.pagina_actual,
                pageSize: th.resultados_por_pagina
            };
            if(th.filtro_estado !== null)
            {
                params.estado = th.filtro_estado;
            }
            if(th.filtro_estado_publico)
            {
                params.estado_publico = th.filtro_estado_publico;
            }
            if(th.filtro && th.filtro.length >= th.minCharsToSearch)
            {
                params.query = th.filtro;
            }
            if(th.filtro_cupon)
            {
                params.cupon = th.filtro_cupon;
            }
            if(global_busqueda == null)
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/alumnos_by_curso/', { params: params });
                if(response.data && response.data.response === "success")
                {
                    th.alumnos = response.data.data;
                    th.total_de_resultados = response.data.total;
                    th.total_de_paginas = Math.ceil(th.total_de_resultados / th.resultados_por_pagina);
                }
                else
                {
                    th.alumnos = [];
                    th.total_de_resultados = 0;
                    th.total_de_paginas = 0;
                }
            }
            th.isLoading = false;
        },

        get_all_cupones: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/webinars/cupones/');
            if(response.data && response.data.response === "success")
            {
                this.cupones = response.data.data;
            }
            else
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "Error al obtener los cupones."
                });
            }
        },

        get_all_imagenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/webinars/reporte_imagenes/');
            if(response.data && response.data.response === "success")
            {
                this.imagenes_reporte = response.data.data;
            }
            else
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "Error al obtener respuesta de la base de datos."
                });
            }
        },

        generar_archivo_zip: async function(id_usuario, nombre_usuario)
        {
            let cerrarSwalLoading = true;
            bloquear_elemento("body");
            try
            {
                const createProgressHTML = (message, progress = 0) =>
                {
                    return `
                            <div class="text-center">
                                <div class="mb-3">
                                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                                        <span class="sr-only">Cargando...</span>
                                    </div>
                                </div>
                                <p class="mb-3">${message}</p>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                        role="progressbar"
                                        style="width: ${progress}%"
                                        aria-valuenow="${progress}"
                                        aria-valuemin="0"
                                        aria-valuemax="100">
                                        ${progress}%
                                    </div>
                                </div>
                            </div>
                        `;
                };
                const updateProgress = (message, progress) =>
                {
                    Swal.update(
                    {
                        html: createProgressHTML(message, progress)
                    });
                };
                Swal.fire(
                {
                    title: "Generando ZIP",
                    html: createProgressHTML("Preparando archivos del alumno...", 5),
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    showConfirmButton: false,
                    showCancelButton: false,
                    showCloseButton: false,
                    icon: null,
                    customClass:
                    {
                        popup: 'swal-wide'
                    }
                });
                let baseUrl = GLOBAL_REPOSERVER + "/public/";
                updateProgress("Obteniendo respuestas de quizzes...", 10);
                let responsePreguntas = await axios.get(GLOBAL_APISERVER + "/private/cursos/preguntas_respuestas_usuario/", { params: { ID_ALUMNO: id_usuario } });
                let preguntasAprobadas = [];
                if(responsePreguntas.data.success)
                {
                    preguntasAprobadas = responsePreguntas.data.data.filter(p => ["text", "sortable", "drag"].includes(p.TIPO) && p.RESPUESTA !== null && p.STATUS === "APROBADA");
                }
                updateProgress("Obteniendo archivos de evidencias...", 20);
                let responseArchivos = await axios.get(GLOBAL_APISERVER + '/private/cursos/evidencias-alumno/', { params: { id_usuario: id_usuario } });
                let archivosValidos = [];
                if(responseArchivos.data.response === "success")
                {
                    archivosValidos = responseArchivos.data.data.filter(archivo => archivo.ARCHIVO && archivo.ARCHIVO.trim() !== "" && archivo.STATUS.trim().toLowerCase() === "aprobada");
                }
                updateProgress("Validando contenido disponible...", 25);
                if(preguntasAprobadas.length === 0 && archivosValidos.length === 0)
                {
                    cerrarSwalLoading = false;
                    Swal.close();
                    Swal.fire(
                    {
                        icon: "warning",
                        title: "Sin entregas aprobadas",
                        text: "No hay entregas aprobadas para este usuario."
                    });
                    desbloquear_elemento("body");
                    return;
                }
                async function getImageBase64(url)
                {
                    try
                    {
                        let response = await fetch(url);
                        let blob = await response.blob();
                        return new Promise((resolve, reject) =>
                        {
                            let reader = new FileReader();
                            reader.onloadend = () => resolve(reader.result);
                            reader.onerror = reject;
                            reader.readAsDataURL(blob);
                        });
                    }
                    catch (error)
                    {
                        return null;
                    }
                }
                let archivo_pdf_info = null;
                if(preguntasAprobadas.length > 0)
                {
                    updateProgress("Generando PDF de respuestas...", 30);
                    let logoBase64 = await getImageBase64(baseUrl + "20240918193012d7c8d058c952c6455eb50b204c46aade.jpeg");
                    updateProgress("Procesando contenido del PDF...", 35);
                    let contenido = [
                    {
                        columns: [
                        {
                            text: "Respuestas de Quizzes",
                            style: "header",
                            width: "60%"
                        }, ...(logoBase64 ? [
                        {
                            image: logoBase64,
                            width: 160,
                            alignment: "right"
                        }] : [])]
                    },
                    {
                        text: `Alumno: ${nombre_usuario}\n\n`,
                        style: "subheader"
                    }];
                    let ultimo_quizz = null;
                    let totalPreguntas = preguntasAprobadas.length;
                    let preguntasProcesadas = 0;
                    for(let pregunta of preguntasAprobadas)
                    {
                        if(pregunta.ID_QUIZZ !== ultimo_quizz)
                        {
                            contenido.push(
                            {
                                text: `Módulo: ${pregunta.MODULO}`,
                                style: "module"
                            },
                            {
                                text: `Clase: ${pregunta.CLASE}\n\n`,
                                style: "class"
                            });
                            ultimo_quizz = pregunta.ID_QUIZZ;
                        }
                        let imageUrl = pregunta.IMAGEN ? baseUrl + pregunta.IMAGEN : null;
                        let base64Image = imageUrl ? await getImageBase64(imageUrl) : null;
                        contenido.push(
                        {
                            columns: [base64Image ?
                            {
                                image: base64Image,
                                width: 90,
                                margin: [0, 5, 10, 5]
                            } :
                            {},
                            {
                                text: pregunta.PREGUNTA || "",
                                style: "question",
                                width: base64Image ? "70%" : "100%"
                            }]
                        });
                        contenido.push(
                        {
                            text: pregunta.RESPUESTA + "\n\n",
                            style: "answer"
                        });
                        preguntasProcesadas++;
                        let progressPregunta = 35 + Math.round((preguntasProcesadas / totalPreguntas) * 20);
                        updateProgress(`Procesando pregunta ${preguntasProcesadas} de ${totalPreguntas}...`, progressPregunta);
                    }
                    let docDefinition = {
                        content: contenido,
                        styles:
                        {
                            header:
                            {
                                fontSize: 22,
                                bold: true,
                                color: "#1E3A8A",
                                margin: [0, 10, 0, 10]
                            },

                            subheader:
                            {
                                fontSize: 16,
                                italics: true,
                                margin: [0, 0, 0, 10]
                            },
                            module:
                            {
                                fontSize: 14,
                                bold: true,
                                color: "#2563EB",
                                margin: [0, 10, 0, 5]
                            },
                            class:
                            {
                                fontSize: 12,
                                italics: true,
                                color: "#6B7280",
                                margin: [0, 0, 0, 10]
                            },
                            question:
                            {
                                fontSize: 12,
                                margin: [0, 0, 0, 5],
                                color: "#374151"
                            },
                            answer:
                            {
                                fontSize: 12,
                                margin: [0, 0, 0, 15],
                                color: "#1F2937"
                            }
                        }
                    };
                    updateProgress("Compilando PDF...", 60);
                    let pdfDoc = pdfMake.createPdf(docDefinition);
                    const pdfBlob = await new Promise(resolve => pdfDoc.getBlob(resolve));
                    updateProgress("Optimizando PDF...", 65);
                    let fileName = `quizz_respuestas_${nombre_usuario}_${Date.now()}.pdf`;
                    let userFolderName = `${id_usuario}_${nombre_usuario}`.trim().replace(/\s+/g, "_");
                    const formData = new FormData();
                    formData.append('pdf', pdfBlob, fileName);
                    formData.append('user_folder', userFolderName);
                    formData.append('id_usuario', id_usuario);
                    updateProgress("Subiendo PDF al servidor...", 70);
                    let uploadResponse = await axios.post(GLOBAL_APISERVER + '/private/cursos/upload_temp_pdf_alumno/', formData, { headers: { 'Content-Type': 'multipart/form-data' } });
                    if(uploadResponse.data.response === 'success')
                    {
                        archivo_pdf_info = {
                            id_usuario: id_usuario,
                            user_folder: userFolderName,
                            filename: uploadResponse.data.filename,
                            original_name: `quizz_respuestas_${nombre_usuario}.pdf`
                        };
                    }
                    else
                    {}
                }
                updateProgress("Preparando archivo ZIP...", 75);
                const zipResponse = await axios.post(GLOBAL_APISERVER + '/private/cursos/generar_zip_alumno/', { id_usuario: id_usuario, nombre_usuario: nombre_usuario, archivo_pdf: archivo_pdf_info, incluir_evidencias: archivosValidos.length > 0 }, { responseType: 'blob' });
                updateProgress("Finalizando ZIP...", 90);
                const zipBlob = new Blob([zipResponse.data],
                {
                    type: 'application/zip'
                });
                const nombreArchivoZip = `${nombre_usuario.replace(/\s+/g, '_')}_evidencias.zip`;
                updateProgress("Descargando archivo...", 95);
                if(typeof saveAs !== 'undefined')
                {
                    saveAs(zipBlob, nombreArchivoZip);
                }
                else
                {
                    const link = document.createElement("a");
                    link.href = URL.createObjectURL(zipBlob);
                    link.download = nombreArchivoZip;
                    link.click();
                }
                updateProgress("¡Completado!", 100);
                setTimeout(() =>
                {
                    cerrarSwalLoading = false;
                    Swal.fire(
                    {
                        icon: "success",
                        title: "¡Éxito!",
                        text: `Archivo ZIP generado y descargado: ${nombreArchivoZip}`,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }, 500);
            }
            catch (error)
            {
                cerrarSwalLoading = false;
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "Ocurrió un error al generar el archivo ZIP."
                });
            }
            finally
            {
                desbloquear_elemento("body");
            }
        },

        obtener_datos_alumno: async function(_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/webinars/detalle_alumno_y_modulos/', { params: { id_alumno: _id } });
            if(response.data.response === "success")
            {
                const alumno = response.data.data.alumno;
                return {
                    nombre: alumno.NOMBRE,
                    email: alumno.EMAIL,
                    telefono: alumno.TELEFONO,
                    instituto: alumno.INSTITUTO
                };
            }
            else
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: response.data.message || "Error al obtener datos del alumno."
                });
                return null;
            }
        },

        generar_zip_cupon_v3: async function(cuponSeleccionado)
        {
            let cerrarSwalLoading = true;
            bloquear_elemento("body");
            document.getElementById('anim').style.display = "none";
            try
            {
                const createProgressHTML = (message, progress = 0) =>
                {
                    return `
                            <div class="text-center">
                                <div class="mb-3">
                                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                                        <span class="sr-only">Cargando...</span>
                                    </div>
                                </div>
                                <p class="mb-3">${message}</p>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                        role="progressbar"
                                        style="width: ${progress}%"
                                        aria-valuenow="${progress}"
                                        aria-valuemin="0"
                                        aria-valuemax="100">
                                        ${progress}%
                                    </div>
                                </div>
                            </div>
                        `;
                };
                const updateProgress = (message, progress) =>
                {
                    Swal.update(
                    {
                        html: createProgressHTML(message, progress)
                    });
                };
                Swal.fire(
                {
                    title: "Generando ZIP del Cupón",
                    html: createProgressHTML("Preparando generación de archivos...", 5),
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    showConfirmButton: false,
                    showCancelButton: false,
                    showCloseButton: false,
                    icon: null,
                    customClass:
                    {
                        popup: 'swal-wide'
                    }
                });
                updateProgress("Obteniendo datos de usuarios...", 10);
                const imageCache = {};
                let responsePreguntas = await axios.get(GLOBAL_APISERVER + '/private/webinars/usuarios/get_webinars_preguntas_respuestas_completo/?cupon=' + cuponSeleccionado);
                let baseUrl = GLOBAL_REPOSERVER + "/public/";
                this.usuarios_preguntas = responsePreguntas.data?.data || [];
                const usuariosFiltrados = this.usuarios_preguntas;
                async function getImageBase64(url)
                {
                    if(imageCache[url])
                    {
                        return imageCache[url];
                    }
                    try
                    {
                        let response = await fetch(url);
                        let blob = await response.blob();
                        let base64 = await new Promise((resolve, reject) =>
                        {
                            let reader = new FileReader();
                            reader.onloadend = () => resolve(reader.result);
                            reader.onerror = reject;
                            reader.readAsDataURL(blob);
                        });
                        imageCache[url] = base64;
                        return base64;
                    }
                    catch (error)
                    {
                        return null;
                    }
                }
                let usuariosConRespuestas = usuariosFiltrados.filter(usuario => usuario.PREGUNTAS_RESPUESTAS.some(pr => pr.STATUS === "APROBADA" && pr.RESPUESTA?.trim()));
                if(usuariosConRespuestas.length === 0)
                {
                    desbloquear_elemento("body");
                    cerrarSwalLoading = false;
                    Swal.close();
                    Swal.fire(
                    {
                        icon: "info",
                        title: "Sin respuestas",
                        text: "No se encontraron respuestas aprobadas para generar el ZIP."
                    }).then(() =>
                    {
                        this.manejarFinalizacionZip(false);
                    });
                    return;
                }
                updateProgress("Cargando recursos...", 18);
                let logoBase64 = await getImageBase64(baseUrl + "20240918193012d7c8d058c952c6455eb50b204c46aade.jpeg");
                let archivosPDF = [];
                let contadorPDFs = 0;
                let totalUsuarios = usuariosConRespuestas.length;
                for(let usuario of usuariosFiltrados)
                {
                    let tieneRespuestasAprobadas = usuario.PREGUNTAS_RESPUESTAS.some(pr => pr.STATUS === "APROBADA" && pr.RESPUESTA?.trim());
                    if(!tieneRespuestasAprobadas)
                    {
                        continue;
                    }
                    contadorPDFs++;
                    let progressUsuario = 20 + Math.round((contadorPDFs / totalUsuarios) * 45);
                    updateProgress(`Generando PDF ${contadorPDFs} de ${totalUsuarios} - ${usuario.USUARIO_NOMBRE}`, progressUsuario);
                    let contenidoPDF = [
                    {
                        columns: [
                        {
                            text: "Respuestas de Quizzes",
                            style: "header",
                            width: "60%"
                        },
                        {
                            image: logoBase64,
                            width: 160,
                            alignment: "right"
                        }]
                    },
                    {
                        text: `Usuario: ${usuario.USUARIO_NOMBRE}\n\n`,
                        style: "subheader"
                    }];
                    let ultimo_modulo = null;
                    let respuestasDelUsuario = usuario.PREGUNTAS_RESPUESTAS.filter(pr => pr.STATUS === "APROBADA" && pr.RESPUESTA?.trim());
                    for(let i = 0; i < respuestasDelUsuario.length; i++)
                    {
                        let preguntaRespuesta = respuestasDelUsuario[i];
                        if(respuestasDelUsuario.length > 10 && i % 5 === 0)
                        {
                            let subProgress = progressUsuario + Math.round((i / respuestasDelUsuario.length) * 2);
                            updateProgress(`Procesando respuestas de ${usuario.USUARIO_NOMBRE} (${i + 1}/${respuestasDelUsuario.length})`, subProgress);
                        }
                        let base64Image = preguntaRespuesta.IMAGEN ? await getImageBase64(baseUrl + preguntaRespuesta.IMAGEN) : null;
                        if(preguntaRespuesta.MODULO !== ultimo_modulo)
                        {
                            contenidoPDF.push(
                            {
                                text: `Módulo: ${preguntaRespuesta.MODULO}`,
                                style: "module"
                            },
                            {
                                text: `Clase: ${preguntaRespuesta.CLASE}\n\n`,
                                style: "class"
                            });
                            ultimo_modulo = preguntaRespuesta.MODULO;
                        }
                        contenidoPDF.push(
                        {
                            columns: [base64Image ?
                            {
                                image: base64Image,
                                width: 90,
                                margin: [0, 5, 10, 5]
                            } :
                            {},
                            {
                                text: preguntaRespuesta.PREGUNTA || "",
                                style: "question",
                                width: "100%"
                            }]
                        });
                        contenidoPDF.push(
                        {
                            text: preguntaRespuesta.RESPUESTA + "\n\n",
                            style: "answer"
                        });
                    }
                    let docDefinition = {
                        content: contenidoPDF,
                        styles:
                        {
                            header:
                            {
                                fontSize: 22,
                                bold: true,
                                color: "#1E3A8A",
                                margin: [0, 10, 0, 10]
                            },

                            subheader:
                            {
                                fontSize: 16,
                                italics: true,
                                margin: [0, 0, 0, 10]
                            },
                            module:
                            {
                                fontSize: 14,
                                bold: true,
                                color: "#2563EB",
                                margin: [0, 10, 0, 5]
                            },
                            class:
                            {
                                fontSize: 12,
                                italics: true,
                                color: "#6B7280",
                                margin: [0, 0, 0, 10]
                            },
                            question:
                            {
                                fontSize: 12,
                                margin: [0, 0, 0, 5],
                                color: "#374151"
                            },
                            answer:
                            {
                                fontSize: 12,
                                margin: [0, 0, 0, 15],
                                color: "#1F2937"
                            }
                        }
                    };
                    let pdfDoc = pdfMake.createPdf(docDefinition);
                    const pdfBlob = await new Promise(resolve => pdfDoc.getBlob(resolve));
                    let progressUpload = 65 + Math.round((contadorPDFs / totalUsuarios) * 10);
                    updateProgress(`Subiendo PDF ${contadorPDFs} de ${totalUsuarios}...`, progressUpload);
                    let userFolderName = `${usuario.ID_USUARIO}_${usuario.USUARIO_NOMBRE} ${usuario.APELLIDO}`.trim().replace(/\s+/g, "_");
                    let fileName = `quizz_respuestas_${usuario.USUARIO_NOMBRE}_${Date.now()}.pdf`;
                    const formData = new FormData();
                    formData.append('pdf', pdfBlob, fileName);
                    formData.append('user_folder', userFolderName);
                    formData.append('cupon', cuponSeleccionado);
                    let uploadResponse = await axios.post(GLOBAL_APISERVER + '/private/webinars/usuarios/upload_temp_pdf/', formData, { headers: { 'Content-Type': 'multipart/form-data' } });
                    if(uploadResponse.data.response === 'success')
                    {
                        archivosPDF.push(
                        {
                            id_usuario: usuario.ID_USUARIO,
                            user_folder: userFolderName,
                            filename: uploadResponse.data.filename,
                            original_name: `quizz_respuestas_${usuario.USUARIO_NOMBRE}.pdf`
                        });
                    }
                    else
                    {}
                }
                if(archivosPDF.length === 0)
                {
                    cerrarSwalLoading = false;
                    Swal.close();
                    Swal.fire(
                    {
                        icon: "warning",
                        title: "Sin PDFs generados",
                        text: "No se pudieron generar PDFs para ningún usuario."
                    }).then(() =>
                    {
                        this.manejarFinalizacionZip(false);
                    });
                    return;
                }
                updateProgress("Compilando archivo ZIP...", 80);
                const zipResponse = await axios.post(GLOBAL_APISERVER + '/private/webinars/usuarios/generar_zip_evidencias_v2/', { cupon: cuponSeleccionado, archivos_pdf: archivosPDF }, { responseType: 'blob' });
                updateProgress("Preparando descarga...", 90);
                const zipBlob = new Blob([zipResponse.data],
                {
                    type: 'application/zip'
                });
                const zipFileName = `Evidencias_${cuponSeleccionado}.zip`;
                updateProgress("Descargando archivo...", 95);
                saveAs(zipBlob, zipFileName);
                updateProgress("¡Proceso completado!", 100);
                setTimeout(() =>
                {
                    cerrarSwalLoading = false;
                    Swal.fire(
                    {
                        icon: "success",
                        title: "¡Éxito!",
                        text: "Archivo ZIP generado y descargado correctamente.",
                        timer: 3000,
                        timerProgressBar: true
                    }).then(() =>
                    {
                        this.manejarFinalizacionZip(true);
                    });
                }, 500);
                desbloquear_elemento("body");
            }
            catch (error)
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "No se pudo generar el archivo ZIP. Inténtalo más tarde."
                }).then(() =>
                {
                    this.manejarFinalizacionZip(false);
                });
            }
        },

        manejarFinalizacionZip: function(exito)
        {
            const anim = document.getElementById('anim');
            const frame = document.getElementById('paso-3-frame');
            const zipDone = document.getElementById('zip_done');
            anim.style.display = "none";
            if(exito)
            {
                const botonRegresar = document.querySelector('[data-wizard-type="action-prev"]');
                if(botonRegresar)
                {
                    botonRegresar.style.display = "none";
                }
                const contenedorBoton = botonRegresar?.closest('.mr-2');
                if(contenedorBoton)
                {
                    contenedorBoton.style.display = "none";
                }
                frame.innerHTML = `
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fa fa-check-circle text-success" style="font-size: 8rem;"></i>
                            </div>
                            <h4 class="text-success">¡ZIP Generado Exitosamente!</h4>
                            <p class="text-muted">El archivo se ha descargado correctamente.</p>
                            <button class="btn btn-primary mt-3" onclick="location.reload()">
                                Generar Otro ZIP
                            </button>
                        </div>
                    `;
                if(zipDone)
                {
                    zipDone.style.display = "block";
                    zipDone.innerHTML = '<div class="alert alert-success">¡ZIP Generado Exitosamente!</div>';
                }
            }
            else
            {
                frame.innerHTML = `
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fa fa-times-circle text-danger" style="font-size: 8rem;"></i>
                            </div>
                            <h4 class="text-danger">Error al Generar ZIP</h4>
                            <p class="text-black">Hubo un problema durante la generación del archivo.</p>
                        </div>`;
            }
        },

        obtener_modulos_y_clases: async function(_id)
        {
            try
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/webinars/modulos_y_clases/', { params: { id_alumno: _id } });
                if(response.data.response === "success" && Array.isArray(response.data.modulos))
                {
                    return {
                        modulos: response.data.modulos,
                        progreso: response.data.progreso
                    };
                }
                else
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: response.data.message || "Error al obtener módulos y clases."
                    });
                    return {
                        modulos: [],
                        progreso: 0
                    };
                }
            }
            catch (error)
            {
                return {
                    modulos: [],
                    progreso: 0
                };
            }
        },

        obtener_progreso_grupal: async function(cupon)
        {
            this.feedback = '- Obteniendo datos del cupón... -'
            this.cancelar = false
            this.terminado = false
            const response = await axios.get(GLOBAL_APISERVER + '/private/elearning/progreso_alumnos_curso/');
            const cupon_elegido = cupon
            let mapa_cupones = new Map()
            if(response.data.response === "success")
            {
                this.progreso_grupal = {}
                for(let i in response.data.data)
                {
                    if(response.data.data[i]['CUPON'] !== '')
                    {
                        if(JSON.parse(response.data.data[i]['CUPON']).CUPON == cupon_elegido)
                        {
                            const key = response.data.data[i]['ID_USUARIO'];
                            this.progreso_grupal[key] = response.data.data[i];
                            this.progreso_grupal[key]['RESPUESTAS'] = (await axios.get(GLOBAL_APISERVER + '/private/cursos/preguntas_respuestas_usuario/', { params: { ID_ALUMNO: response.data.data[i]['ID_USUARIO'] } })).data.data.filter(
                                r => r['CLASE'] == "Encuesta de satisfacción" && ['63', '64', '65', '72'].includes(r['ID_PREGUNTA'])
                            );
                        }
                        mapa_cupones.set(response.data.data[i]['CUPON'], (mapa_cupones.get(response.data.data[i]['CUPON']) || 0) + 1)
                    }
                }
                this.cupon_info = {}
                for(let i in this.cupones)
                {
                    if(this.cupones[i]["CUPON"] == cupon_elegido)
                    {
                        this.cupon_info["fecha_inicio"] = this.cupones[i]["FECHA_CREACION"]
                        this.cupon_info["fecha_final"] = this.cupones[i]["FECHA_ACTUALIZACION"]
                    }
                }
            }
            else
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: response.data.message || "Error al obtener progreso grupal."
                });
                return null;
            }
            if(!this.cancelar)
            {
                await this.generar_reporte_grupal(cupon_elegido);
                this.terminado = true
                console.log('terminado')
                console.log(this.terminado)
                return true
            }
            else
            {
                this.terminado = true
                console.log(this.cancelar)
                console.log("cancelado")
                return false
            }
        },

        reporte_progreso: function(_id, nombre, email, telefono, instituto, modulos)
        {
            if(!nombre || !modulos)
            {
                alert("Faltan datos para generar el reporte.");
                return;
            }
            let totalClases = 0;
            let clasesListas = 0;
            modulos.forEach((modulo) =>
            {
                modulo.CLASES.forEach((clase) =>
                {
                    totalClases++;
                    if(clase.ESTADO === "LISTO")
                    {
                        clasesListas++;
                    }
                });
            });
            const progreso = totalClases > 0 ? ((clasesListas / totalClases) * 100).toFixed(2) : "0.00";
            const modalHTML = `
                    <div id="modalReporteProgreso"
                        style="position: fixed; top: 10%; left: 10%; width: 80%; height: 80%; background: white; border-radius: 8px; border: 1px solid rgba(0, 0, 0, 0.2); z-index: 1000; box-shadow: 0 8px 16px rgba(0,0,0,0.3); padding: 15px; overflow: hidden; display: flex; flex-direction: column;">
                        <!-- Contenedor del encabezado -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="font-size: 18px; font-weight: bold; text-align: center;">
                                Reporte de ${nombre}
                            </span>
                            <button
                                style="background: #0048bc; color: white; border: none; border-radius: 4px; padding: 8px 15px; font-size: 14px; cursor: pointer; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);">
                                Cerrar
                            </button>
                        </div>
                        <iframe id="reporteProgresoIframe"
                            style="width: 100%; height: calc(100% - 60px); border: none; flex-grow: 1; border-radius: 4px; overflow: hidden;">
                        </iframe>
                    </div>
                `;
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            const modulosContenido = modulos.map((modulo, index) =>
            {
                const clases = modulo.CLASES.map((clase) => (
                {
                    columns: [
                    {
                        width: '70%',
                        text: clase.NOMBRE,
                        fontSize: 12,
                        margin: [20, 0, 0, 5],
                    },
                    {
                        width: '30%',
                        text: clase.ESTADO,
                        fontSize: 12,
                        bold: true,
                        alignment: 'right',
                        margin: [0, 0, 20, 5],
                    }, ],
                }));
                return [
                {
                    text: `Módulo ${index + 1}: ${modulo.NOMBRE}`,
                    bold: true,
                    fontSize: 13,
                    margin: [0, 10, 0, 5],
                }, ...clases, ];
            }).flat();
            const pdfContent = {
                pageSize:
                {
                    width: 600,
                    height: 800
                },

                pageMargins: [40, 60, 5, 60],
                content: [
                {
                    columns: [
                    {
                        width: '*',
                        text: 'REPORTE DE PROGRESO',
                        alignment: 'center',
                        bold: true,
                        fontSize: 15,
                        margin: [170, 10, 0, 0],
                    },
                    {
                        width: '*',
                        image: th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Logo')['ARCHIVO'],
                        width: 200,
                        height: 120,
                        margin: [0, -50, 0, 0],
                    }, ],
                    columnGap: 10,
                    margin: [0, 0, 0, 20],
                },
                {
                    text: [
                    {
                        text: 'ALUMNO: ',
                        bold: true
                    }, nombre + '\n\n',
                    {
                        text: 'EMAIL: ',
                        bold: true
                    }, email + '\n\n',
                    {
                        text: 'TELÉFONO: ',
                        bold: true
                    }, telefono + '\n\n',
                    {
                        text: 'INSTITUTO: ',
                        bold: true
                    }, instituto + '\n\n', ],
                    fontSize: 13,
                    margin: [0, -20, 0, 20],
                },
                {
                    text: 'Detalles de los Módulos y Clases:',
                    bold: true,
                    fontSize: 14,
                    margin: [0, 20, 0, 10],
                }, ...modulosContenido,
                {
                    text: `Progreso: ${progreso}%`,
                    alignment: 'left',
                    bold: true,
                    fontSize: 12,
                    margin: [0, 10, 0, 20],
                }, ],
                defaultStyle:
                {
                    fontSize: 11,
                },
            };
            pdfMake.createPdf(pdfContent).getBlob((blob) =>
            {
                const dataUrl = URL.createObjectURL(blob);
                document.getElementById('reporteProgresoIframe').src = dataUrl;
            });
            document.querySelector('#modalReporteProgreso button').addEventListener('click', () =>
            {
                document.getElementById('modalReporteProgreso').remove();
            });
        },

        generar_reporte_grupal: async function(cupon)
        {
            this.feedback = '- Procesando datos... -';
            const colores = ['#d44a98', '#00adb8', '#f7a119', '#d44a98', '#f7a119', '#00adb8', '#d44a98', '#f7a119', '#00adb8'];
            const imgs = {};
            const th = this;
            const ctx = document.getElementById('chart1');
            let graficas = {}
            let docentes_masc = 0
            let docentes_fem = 0
            let edad_min = 0
            let edad_max = 0
            let clases_vistas_grupal = 0
            let clases_total_grupal = 0
            let clases_total_general = 0
            let entregas_listas = 0
            let entregas_pendientes = 0
            let entregas_totales_grupal = 0
            let entregas_totales_general = 0
            let evidencias_a = 0
            let evidencias_b = 0
            let evidencias_c = 0
            let evidencias_d = 0
            let evidencias_max = 0
            let evidencias_total = 0
            let split_temp = 0
            let ser = 0;
            let ensenar = 0;
            let liderar = 0;
            let ser_total = 0;
            let ensenar_total = 0;
            let liderar_total = 0;
            let ser_total_general = 0;
            let ensenar_total_general = 0;
            let liderar_total_general = 0;
            let fecha_inicio = ''
            let fecha_final = ''
            let supervisores = new Map()
            let supervisores_homogeneidad = true
            let insti = ''
            let estados = new Map()
            let colegios_mapa = new Map();
            let progreso_by_estado = new Map();
            let encuesta_1_a = 0;
            let encuesta_1_b = 0;
            let encuesta_1_c = 0;
            let encuesta_1_d = 0;
            let encuesta_1_e = 0;
            let encuesta_2_a = 0;
            let encuesta_2_b = 0;
            let encuesta_2_c = 0;
            let encuesta_2_d = 0;
            let encuesta_2_e = 0;
            let encuesta_3_a = 0;
            let encuesta_3_b = 0;
            let encuesta_3_c = 0;
            let encuesta_3_d = 0;
            let encuesta_3_e = 0;
            let encuesta_4_a = 0;
            let encuesta_4_b = 0;
            let encuesta_4_c = 0;
            let encuesta_4_d = 0;
            let encuesta_4_e = 0;
            let cupones_resaltados = ['PROED', 'DIF', 'SER', 'MOVIMIENTO']
            let cupon_base_encontrado = cupones_resaltados.find(a => cupon.includes(a) || a.includes(cupon))
            let cupon_nombre_opcional = cupon_base_encontrado ?? ''
            for(let i in th.progreso_grupal)
            {
                if(this.cancelar)
                {
                    console.log("cancelado")
                    return false
                }
                /* Periodo */
                let fecha_primera_tarea = th.progreso_grupal[i]['FECHA_INICIO']
                if(fecha_inicio == '')
                {
                    fecha_inicio = fecha_primera_tarea
                }
                else if(new Date(fecha_primera_tarea) < new Date(fecha_inicio) && fecha_primera_tarea != null)
                {
                    fecha_inicio = fecha_primera_tarea
                }
                let fecha_entrega_final = th.progreso_grupal[i]['FECHA_FINAL']
                if(fecha_final == '')
                {
                    fecha_final = fecha_entrega_final
                }
                else if(new Date(fecha_entrega_final) > new Date(fecha_final) && fecha_entrega_final != null)
                {
                    fecha_final = fecha_entrega_final
                }
                /* Institutos */
                let instituto = th.progreso_grupal[i]['INFO_ALUMNO']['INSTITUTO']
                const nombre = th.progreso_grupal[i]['INFO_ALUMNO']['NOMBRE'];
                colegios_mapa.set(instituto, (colegios_mapa.get(instituto) || 0) + 1);
                /* Género */
                if(th.progreso_grupal[i]['INFO_ALUMNO']['SEXO'] == 'Masculino')
                {
                    docentes_masc++;
                }
                else
                {
                    docentes_fem++;
                }
                /* Edades */
                year_nacimiento = parseInt(th.progreso_grupal[i]['INFO_ALUMNO']['FECHA_NACIMIENTO'].slice(0, 4));
                if(edad_max == 0)
                {
                    edad_max = year_nacimiento
                    edad_min = year_nacimiento
                }
                else if(year_nacimiento < edad_min)
                {
                    edad_min = year_nacimiento;
                }
                else if(year_nacimiento > edad_max)
                {
                    edad_max = year_nacimiento;
                }
                if(year_nacimiento == 0)
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: response.data.message || 'El usuario ' + nombre + ' tiene como fecha de nacimiento: ' + th.progreso_grupal[i]['INFO_ALUMNO']['FECHA_NACIMIENTO']
                    });
                }
                /* Estado */
                const estado = th.progreso_grupal[i]['INFO_ALUMNO']['ESTADO']
                estados.set(estado, (estados.get(estado) || 0) + 1)
                /* Supervisores */
                const supervisor = th.progreso_grupal[i]['SUPERVISOR']
                supervisores.set(supervisor, (supervisores.get(supervisor) || 0) + 1)
                if(th.progreso_grupal[i]['SUPERVISOR'] != 'ninguno')
                {}
                /* Progreso entregas - gráfica estática y graficas individuales dinámicas */
                let clases_vistas = th.progreso_grupal[i]['PROGRESO_CLASES']
                const clases_total = th.progreso_grupal[i]['TOTAL_CLASES']
                clases_vistas_grupal += clases_vistas
                clases_total_grupal += clases_total
                if(clases_total_general == 0)
                {
                    clases_total_general = clases_total
                }
                else if(clases_total_general < clases_total)
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: "El número de clases totales no es consistente entre alumnos."
                    });
                    return
                }
                /* Progreso entregas - gráfica estática y graficas individuales dinámicas */
                let vistas = th.progreso_grupal[i]['PROGRESO_ENTREGAS']
                const total = th.progreso_grupal[i]['TOTAL_ENTREGAS']
                if(vistas > 22)
                {
                    vistas = 22
                }
                graficas[nombre] = ['pie', ['Entregado', 'No entregado'], 'Entregas', [vistas / total * 100, (total - vistas) / total * 100], 'label completa', false, 'Entregas de ' + nombre]
                await charts(graficas, ctx);
                Object.keys(graficas).forEach(key => delete graficas[key]);
                entregas_listas += vistas
                entregas_pendientes += total - vistas
                entregas_totales_grupal += total
                if(entregas_totales_general == 0)
                {
                    entregas_totales_general = total
                }
                else if(entregas_totales_general < total)
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: "El número de clases totales no es consistente entre alumnos."
                    });
                    return
                }
                /* Encuesta de satisfacción */
                switch(th.progreso_grupal[i]['RESPUESTAS'][0]['RESPUESTA'])
                {
                    case ('Muy buena'):
                        encuesta_1_a++;
                        break;
                    case ('Buena'):
                        encuesta_1_b++;
                        break;
                    case ('Aceptable'):
                        encuesta_1_c++;
                        break;
                    case ('Regular'):
                        encuesta_1_d++;
                        break;
                    case ('Mala'):
                        encuesta_1_e++;
                        break;
                }
                switch(th.progreso_grupal[i]['RESPUESTAS'][1]['RESPUESTA'])
                {
                    case ('Totalmente de acuerdo'):
                        encuesta_2_a++;
                        break;
                    case ('De acuerdo'):
                        encuesta_2_b++;
                        break;
                    case ('Ni de acuerdo ni en desacuerdo'):
                        encuesta_2_c++;
                        break;
                    case ('En desacuerdo'):
                        encuesta_2_d++;
                        break;
                    case ('Totalmente en desacuerdo'):
                        encuesta_2_e++;
                        break;
                }
                switch(th.progreso_grupal[i]['RESPUESTAS'][2]['RESPUESTA'])
                {
                    case ('Totalmente de acuerdo'):
                        encuesta_3_a++;
                        break;
                    case ('De acuerdo'):
                        encuesta_3_b++;
                        break;
                    case ('Ni de acuerdo ni en desacuerdo'):
                        encuesta_3_c++;
                        break;
                    case ('En desacuerdo'):
                        encuesta_3_d++;
                        break;
                    case ('Totalmente en desacuerdo'):
                        encuesta_3_e++;
                        break;
                }
                switch(th.progreso_grupal[i]['RESPUESTAS'][3]['RESPUESTA'])
                {
                    case ('5 - Excelente'):
                        encuesta_4_a++;
                        break;
                    case ('4 - Bueno'):
                        encuesta_4_b++;
                        break;
                    case ('3 - Aceptable'):
                        encuesta_4_c++;
                        break;
                    case ('2 - Deficiente'):
                        encuesta_4_d++;
                        break;
                    case ('1 - Muy deficiente'):
                        encuesta_4_e++;
                        break;
                }
                /* Progreso evidencias */
                let progreso = th.progreso_grupal[i]['PROGRESO_ENTREGAS']
                split_temp = Math.ceil((entregas_totales_general % 4) / 4)
                switch(true)
                {
                    case (progreso <= split_temp):
                        evidencias_a++;
                        break;
                    case (split_temp < progreso && progreso <= split_temp * 2):
                        evidencias_b++;
                        break;
                    case (split_temp * 2 < progreso && progreso <= split_temp * 3):
                        evidencias_c++;
                        break;
                    case (split_temp * 3 < progreso && progreso <= split_temp * 4):
                        evidencias_d++;
                        break;
                    case (split_temp * 4 < progreso):
                        evidencias_max++;
                        break;
                }
                ser += th.progreso_grupal[i]['PROGRESO_SER']
                ensenar += th.progreso_grupal[i]["PROGRESO_ENSENAR"]
                liderar += th.progreso_grupal[i]["PROGRESO_LIDERAR"]
                ser_total += th.progreso_grupal[i]["PROGRESO_SER_TOTAL"]
                ensenar_total += th.progreso_grupal[i]["PROGRESO_ENSENAR_TOTAL"]
                liderar_total += th.progreso_grupal[i]["PROGRESO_LIDERAR_TOTAL"]
                if(ser_total_general == 0)
                {
                    ser_total_general = th.progreso_grupal[i]["PROGRESO_SER_TOTAL"]
                    ensenar_total_general = th.progreso_grupal[i]["PROGRESO_ENSENAR_TOTAL"]
                    liderar_total_general = th.progreso_grupal[i]["PROGRESO_LIDERAR_TOTAL"]
                }
                else if(ser_total_general != th.progreso_grupal[i]["PROGRESO_SER_TOTAL"] || ensenar_total_general != th.progreso_grupal[i]["PROGRESO_ENSENAR_TOTAL"] || liderar_total_general != th.progreso_grupal[i]["PROGRESO_LIDERAR_TOTAL"])
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: "El número de entregas por eje totales no es consistente entre alumnos."
                    });
                    return
                }
                const evidencias = th.progreso_grupal[i]['PROGRESO_ENTREGAS'];
                if(instituto.length > 23)
                {
                    instituto = instituto.slice(0, 23) + '...'
                }
                if(progreso_by_estado.has(estado))
                {
                    const objeto = progreso_by_estado.get(estado).elementos
                    objeto[2].columns[1].table.body.push([nombre, instituto, String(evidencias), th.progreso_grupal[i]['PROGRESO_SER'], th.progreso_grupal[i]['PROGRESO_ENSENAR'], th.progreso_grupal[i]['PROGRESO_LIDERAR'], ])
                    contador = progreso_by_estado.get(estado).contador
                    let pointer = 4 + (Math.floor(contador / 2) * 2)
                    if(contador % 2 == 0 && contador || 0)
                    {
                        objeto.push(
                        {
                            pageBreak: 'before',
                            text: 'Detalles de avance',
                            color: '#FFFFFF',
                            fontSize: 22,
                            alignment: 'left',
                            margin: [40, -60, 0 / 2, 0 / 2],
                        }, )
                        objeto.push(
                        {
                            alignment: 'center',
                            margin: [30 / 2, 80 / 2, 0 / 2, 30 / 2],
                            columns: []
                        })
                    }
                    objeto[pointer].columns.push(
                    {
                        fontSize: 16,
                        lineHeight: 1.2,
                        color: '#675f56',
                        stack: [
                        {
                            text: nombre
                        }, /* Nombre */
                        {
                            text: instituto
                        }, /* ? */
                        {
                            text: estado
                        }, /* Estado */
                        {
                            margin: [0 / 2, 20 / 2, 0 / 2, 10 / 2],
                            image: imgs[nombre],
                            width: 200,
                        },
                        {
                            text: '\n' + String(vistas) + ' Entregas de ' + String(total) + '.',
                            bold: true
                        }],
                    })
                    progreso_by_estado.get(estado).contador++;
                }
                else
                {
                    progreso_by_estado.set(estado,
                    {
                        elementos: [
                        {
                            pageBreak: 'before',
                            text: 'Progreso por Estado',
                            color: '#FFFFFF',
                            fontSize: 22,
                            alignment: 'left',
                            margin: [40, -60, 0 / 2, 0 / 2],
                        },
                        {
                            margin: [0 / 2, 40 / 2, 0 / 2, 40 / 2],
                            text: estado,
                            color: '#675f56',
                            fontSize: 48,
                            alignment: 'center'
                        },
                        {
                            width: 'auto',
                            columns: [
                            {
                                width: '*',
                                text: ''
                            },
                            {
                                width: 'auto',
                                fontSize: 13,
                                table:
                                {
                                    headerRows: 1,
                                    widths: [230, 155, 65, 50, 55, 50],
                                    body: [
                                        ['Nombre', 'Escuela', 'Evidencias', 'SER', 'Enseñar', 'Liderar'],
                                        [nombre, instituto, String(evidencias), th.progreso_grupal[i]['PROGRESO_SER'], th.progreso_grupal[i]['PROGRESO_ENSENAR'], th.progreso_grupal[i]['PROGRESO_LIDERAR'], ]
                                    ]
                                }
                            },
                            {
                                width: '*',
                                text: ''
                            }]
                        },
                        {
                            pageBreak: 'before',
                            text: 'Detalles de avance',
                            color: '#FFFFFF',
                            fontSize: 22,
                            alignment: 'left',
                            margin: [40, -60, 0 / 2, 0 / 2],
                        },
                        {
                            alignment: 'center',
                            margin: [30 / 2, 80 / 2, 0 / 2, 30 / 2],
                            columns: [
                            {
                                fontSize: 16,
                                lineHeight: 1.2,
                                color: '#675f56',
                                stack: [
                                {
                                    text: nombre
                                }, /* Nombre */
                                {
                                    text: instituto
                                }, /* ? */
                                {
                                    text: estado
                                }, /* Estado */
                                {
                                    margin: [0 / 2, 20 / 2, 0 / 2, 0 / 2],
                                    image: imgs[nombre],
                                    width: 200,
                                },
                                {
                                    text: String(vistas) + ' entregas de ' + String(total) + '.',
                                    bold: true
                                }],
                            }, ]
                        }],
                        contador: 1
                    })
                }
            }
            for(let i in th.progreso_grupal)
            {
                if(th.cupon_seleccionado.CUPON.slice(0, 3) == th.progreso_grupal[i]['SUPERVISOR_INSTITUTO'].slice(0, 3) && supervisores_homogeneidad)
                {
                    if(th.progreso_grupal[i]['SUPERVISOR_INSTITUTO'] != 'ninguno')
                    {
                        insti = th.progreso_grupal[i]['SUPERVISOR_INSTITUTO'].slice(0, 3);
                    }
                }
                else
                {
                    supervisores_homogeneidad = false
                    insti = ''
                }
            }
            if(this.cancelar)
            {
                console.log("cancelado")
                return false
            }
            const rango_edades = String(edad_min) + ' - ' + String(edad_max)
            /* Objeto de gráficas */
            let estados_array = Array.from(estados.keys())
            const estados_pag = {
                margin: [-20, 60 / 2, 0 / 2, 20 / 2],
                lineHeight: 1.5,
                fontSize: 22,
                color: '#675f56',
                alignment: 'center',
            }
            if(estados_array.length > 10)
            {
                let size_columna = Math.ceil(estados_array.length / 2);
                const columna_estados1 = estados_array.slice(0, size_columna);
                const columna_estados2 = estados_array.slice(size_columna);
                estados_pag.columns = [
                {
                    stack: columna_estados1.map(hola => (
                    {
                        text: hola
                    }))
                },
                {
                    stack: columna_estados2.map(hola => (
                    {
                        text: hola
                    }))
                }]
            }
            else
            {
                estados_pag.stack = [estados_array.map(hola => (
                {
                    text: hola
                }))]
            }
            if(this.cancelar)
            {
                console.log("cancelado")
                return false
            }
            let colegios = Array.from(colegios_mapa);
            size_columna = Math.ceil(colegios.length / 2);
            const columna_colegios1 = colegios.slice(0, size_columna);
            const columna_colegios2 = colegios.slice(size_columna);
            const colegios_pag = {
                margin: [45, 40, 0 / 2, 0 / 2],
                lineHeight: 1.5,
                color: '#675f56',
                alignment: 'left',
                columns: [
                {
                    stack: columna_colegios1.map(hola => (
                    {
                        text: [
                        {
                            text: hola[0] + ' '
                        },
                        {
                            text: hola[1],
                            color: colores[hola[1] - 1]
                        }]
                    })),
                },
                {
                    stack: columna_colegios2.map(hola => (
                    {
                        text: [
                        {
                            text: hola[0] + ' '
                        },
                        {
                            text: hola[1],
                            color: colores[hola[1] - 1]
                        }]
                    })),
                }, ],
                columnGap: 30
            }
            if(this.cancelar)
            {
                console.log("cancelado")
                return false
            }
            this.feedback = '- Generando gráficas... -'
            graficas.sexos = ['doughnut', ['Fem', 'Masc'], 'Personas', [docentes_fem, docentes_masc], 'label simple', true, /* Decide la propiedad de Legend/Display */ ]
            graficas.unidades_completadas = ['doughnut', ['Unidades Completadas', 'Unidades Restantes'], 'Unidades', [((100 / clases_total_grupal) * clases_vistas_grupal), ((100 / clases_total_grupal) * (clases_total_grupal - clases_vistas_grupal))], 'label porcentaje', true, 'Unidades completadas']
            let total_alumnos = Object.keys(th.progreso_grupal).length
            graficas.evidencias = ['doughnut', ['22 entregas', 'De 16 a 21', 'De 11 a 15', 'De 6 a 10', 'De 0 a 5'],
                ['Entregas'],
                [((100 / total_alumnos) * evidencias_max), ((100 / total_alumnos) * evidencias_d), ((100 / total_alumnos) * evidencias_c), ((100 / total_alumnos) * evidencias_b), ((100 / total_alumnos) * evidencias_a)], 'label porcentaje evidencias', false, 'Evidencias entregadas', 'end', 'black',
                {
                    padding:
                    {
                        top: 40,
                        right: 40,
                        bottom: 80,
                        left: 40
                    }
                }
            ]
            graficas.encuesta_pregunta_1 = ['pie', ['Mala', 'Regular', 'Aceptable', 'Muy buena', 'Buena'], 'usuarios', [encuesta_1_e, encuesta_1_d, encuesta_1_c, encuesta_1_b, encuesta_1_a], 'label simple', false, '¿Cómo calificarías la estructura general del curso?', 'end', 'black',
            {
                padding:
                {
                    top: 40,
                    right: 40,
                    bottom: 80,
                    left: 40
                }
            }, 20]
            graficas.encuesta_pregunta_2 = ['pie', ['Totalmente en desacuerdo', 'En desacuerdo', 'Aceptable', 'De acuerdo', 'Totalmente\n de acuerdo'], 'usuarios', [encuesta_2_e, encuesta_2_d, encuesta_2_c, encuesta_2_b, encuesta_2_a], 'label simple', false, '¿Consideras que el contenido del curso fue relevante para tu práctica docente?', 'end', 'black',
            {
                padding:
                {
                    top: 40,
                    right: 40,
                    bottom: 80,
                    left: 40
                }
            }, 20]
            graficas.encuesta_pregunta_3 = ['pie', ['Totalmente en desacuerdo', 'En desacuerdo', 'Aceptable', 'De acuerdo', 'Totalmente\n de acuerdo'], 'usuarios', [encuesta_3_e, encuesta_3_d, encuesta_3_c, encuesta_3_b, encuesta_3_a], 'label simple', false, '¿El curso logró cubrir las expectativas que tenías sobre el desarrollo emocional como herramienta pedagógica?', 'end', 'black',
            {
                padding:
                {
                    top: 40,
                    right: 40,
                    bottom: 80,
                    left: 40
                }
            }, 20]
            graficas.encuesta_pregunta_4 = ['pie', ['Mala', 'Regular', 'Aceptable', 'Muy buena', 'Buena'], 'usuarios', [encuesta_4_e, encuesta_4_d, encuesta_4_c, encuesta_4_b, encuesta_4_a], 'label simple', false, 'En una escala del 1 al 5, ¿cómo calificarías el curso en general?', 'end', 'black',
            {
                padding:
                {
                    top: 40,
                    right: 40,
                    bottom: 80,
                    left: 40
                }
            }, 20]
            if(this.cancelar)
            {
                console.log("cancelado")
                return false
            }
            async function charts(graficas, ctx)
            {
                for(let i in (graficas))
                {
                    const config = graficas[i]
                    const img = await new Promise((resolve) =>
                    {
                        const grafica = new Chart(ctx,
                        {
                            type: config[0],
                            data:
                            {
                                labels: config[1],
                                datasets: [
                                {
                                    label: config[2],
                                    data: config[3],
                                    borderWidth: 1
                                }]
                            },

                            plugins: [ChartDataLabels],
                            options:
                            {
                                display: true,
                                responsive: false,
                                layout: config[9] ??
                                {
                                    padding:
                                    {
                                        top: 0,
                                        right: 0,
                                        bottom: 0,
                                        left: 0
                                    }
                                },
                                animation:
                                {
                                    duration: 50,
                                    onComplete: function()
                                    {
                                        const base64 = grafica.toBase64Image();
                                        grafica.destroy();
                                        resolve(base64);
                                    }
                                },

                                plugins:
                                {
                                    legend:
                                    {
                                        display: config[5],
                                        labels:
                                        {
                                            font:
                                            {
                                                size: 20,
                                                weight: 'bold'
                                            }
                                        },
                                    },
                                    tooltip:
                                    {
                                        enabled: false
                                    },
                                    datalabels:
                                    {
                                        display: (context) => context.dataset.data[context.dataIndex] !== 0,
                                        color: () => config[8] ?? '#ffffff',
                                        font:
                                        {
                                            size: config[10] ?? 16
                                        },
                                        textAlign: 'center',
                                        anchor: () => config[7] ?? 'center',
                                        align: () => config[7] ?? 'center',
                                        formatter: (value, context) =>
                                        {
                                            const label = context.chart.data.labels[context.dataIndex];
                                            const valores = context.chart.data.datasets[context.datasetIndex].data
                                            const indice_actual = context.dataIndex
                                            if(config[4] == 'label completa')
                                            {
                                                return label + '\n' + value.toFixed(2) + "%";
                                            }
                                            else if(config[4] == 'label simple')
                                            {
                                                return label + '\n' + value;
                                            }
                                            else if(config[4] == 'label porcentaje')
                                            {
                                                return value.toFixed(2) + "%";
                                            }
                                            else if(config[4] == 'label porcentaje evidencias')
                                            {
                                                if(value < 10 && ((valores[indice_actual - 1] ?? 16) < 10 || (valores[indice_actual + 1] ?? 16) < 10))
                                                {
                                                    return value.toFixed(2) + "%"
                                                }
                                                else
                                                {
                                                    return value.toFixed(2) + "%" + '\n' + label;
                                                }
                                            }
                                            else
                                            {
                                                return value;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    });
                    imgs[i] = img;
                }
            }
            let fondo_portada = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo portada')['ARCHIVO']
            let fondo_logo = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo logo')['ARCHIVO']
            let fondo_general = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo general')['ARCHIVO']
            let fondo_3_leyenda = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo 3 (leyenda)')['ARCHIVO']
            let fondo_4_SER = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo 4 (SER)')['ARCHIVO']
            let fondo_5_ENSENAR = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo 5 (ENSEÑAR)')['ARCHIVO']
            let fondo_6_LIDERAR = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo 6 (LIDERAR)')['ARCHIVO']
            let fondo_7_LIDERAR = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo 7 (comunicación)')['ARCHIVO']
            let encuesta_satisaccion_1 = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Leyenda (Encuesta de satisfacción 1)')['ARCHIVO']
            let encuesta_satisaccion_2 = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Leyenda (Encuesta de satisfacción 2)')['ARCHIVO']
            let fondo_final = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Fondo final')['ARCHIVO']
            async function generar()
            {
                await charts(graficas, ctx);
                if(this.cancelar)
                {
                    console.log("cancelado")
                    return false
                }
                fecha_inicio = new Date(th.cupon_info["fecha_inicio"]).toLocaleDateString('es-ES',
                {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                fecha_final = new Date(th.cupon_info["fecha_final"]).toLocaleDateString('es-ES',
                {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                if(this.cancelar)
                {
                    console.log("cancelado")
                    return false
                }
                this.feedback = '- Generando PDF... -'
                const pdf_content = {
                    pageSize:
                    {
                        width: 754,
                        height: 582
                    },

                    pageMargins: [-20, 80, 0, 60],
                    defaultStyle:
                    {
                        fontSize: 18,
                    },
                    background:
                    {
                        width: 754,
                        image: fondo_general
                    },
                    content: [
                    {
                        stack: [
                        {
                            image: fondo_portada,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        },
                        {
                            text: [
                            {
                                text: 'REPORTE DE \n PLATAFORMA \n EDUCATIVA \n'
                            },
                            {
                                text: 'En Cuentos \n Te Encuentro',
                                bold: true
                            }],
                            lineHeight: 0.8,
                            color: '#FFFFFF',
                            fontSize: 80,
                            alignment: 'left',
                            margin: [40, 0 / 2, 0 / 2, 0 / 2],
                        }]
                    },
                    {
                        pageBreak: 'before',
                        stack: [
                        {
                            image: fondo_logo,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        },
                        {
                            text: [
                            {
                                text: insti,
                                bold: true,
                                color: 'blue'
                            },
                            {
                                text: '\nReporte final\n\n' + cupon_nombre_opcional,
                                color: 'black'
                            }],
                            color: '#675f56',
                            lineHeight: 0.8,
                            fontSize: 60,
                            alignment: 'center',
                            margin: [40 / 2, 15, 0 / 2, 0 / 2],
                        }]
                    },
                    {
                        pageBreak: 'before',
                        stack: [
                        {
                            image: fondo_portada,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        },
                        {
                            text: [
                            {
                                text: 'Somos una plataforma educativa 100% en línea que ofrece a nuestros alumnos un curso digital de alta calidad y disponible a cualquier hora y en cualquier lugar en el que se encuentren.\n'
                            },
                            {
                                text: 'Con este curso buscamos '
                            },
                            {
                                text: 'el despliegue completo de las potencialidades de la persona, de sus valores, de sus principios como individuo miembro de una familia y de una sociedad.',
                                bold: true
                            }],
                            color: 'white',
                            lineHeight: 1,
                            fontSize: 25,
                            alignment: 'left',
                            margin: [40, 15, 20, 0 / 2],
                        }]
                    },
                    {
                        pageBreak: 'before',
                        text: 'REPORTE DE PROGRESO',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0, 0],
                    },
                    {
                        lineHeight: 0.1,
                        stack: [
                        {
                            text: 'TOTAL DE DOCENTES: '
                        },
                        {
                            text: Object.keys(th.progreso_grupal).length,
                            bold: true,
                            fontSize: 320,
                            color: '#675f56'
                        }, ],
                        alignment: 'center',
                        margin: [10, 60, 0 / 2, 0 / 2],
                    },
                    {
                        pageBreak: 'before',
                        text: 'REPORTE DE PROGRESO',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        margin: [20, 80 / 2, 0 / 2, 0 / 2],
                        color: '#675f56',
                        lineHeight: 0.4,
                        columns: [
                        {
                            stack: [
                            {
                                text: 'Docentes',
                                alignment: 'center'
                            },
                            {
                                text: Object.keys(th.progreso_grupal).length,
                                bold: true,
                                fontSize: 250,
                                alignment: 'center'
                            }],
                        },
                        {
                            stack: [
                            {
                                text: 'Asesores',
                                alignment: 'center'
                            },
                            {
                                text: String(Array.from(supervisores).length - 1),
                                bold: true,
                                fontSize: 250,
                                alignment: 'center'
                            }],
                        }, ]
                    },
                    {
                        pageBreak: 'before',
                        text: 'PERIODO DE ACTIVIDADES',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        alignment: 'center',
                        margin: [0, 60, 0 / 2, 0 / 2],
                        fontSize: 28,
                        text: [
                        {
                            text: 'Fecha de inicio',
                            bold: true,
                            color: '#72c057'
                        }, '\n',
                        {
                            text: fecha_inicio,
                            bold: false,
                            color: '#72c057'
                        }, '\n\n\n\n\n\n',
                        {
                            text: 'Fecha de finalización',
                            bold: true,
                            color: '#72c057'
                        }, '\n',
                        {
                            text: fecha_final,
                            bold: false,
                            color: '#72c057'
                        }, ]
                    },
                    {
                        pageBreak: 'before',
                        text: 'Número de Docentes por Colegio',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    }, colegios_pag,
                    {
                        pageBreak: 'before',
                        text: 'Rango de edades',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        margin: [80 / 2, 140, 80 / 2, 80 / 2],
                        alignment: 'center',
                        stack: [
                        {
                            text: rango_edades,
                            bold: true,
                            fontSize: 110,
                            color: '#675f56',
                            alignment: 'center'
                        },
                        {
                            color: '#00b4bc',
                            fontSize: 30,
                            bold: true,
                            columns: [
                            {
                                text: String(2025 - edad_min) + ' años',
                                alignment: 'center'
                            },
                            {
                                text: String(2025 - edad_max) + ' años',
                                alignment: 'center'
                            }, ],
                        }]
                    },
                    {
                        pageBreak: 'before',
                        text: 'Número de Docentes por Sexo',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        image: imgs['sexos'],
                        width: 450,
                        margin: [152, 30, 227, 0]
                    },
                    {
                        pageBreak: 'before',
                        text: 'Estados participantes',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    }, estados_pag,
                    {
                        pageBreak: 'before',
                        text: 'Porcentaje de avance general en unidades de aprendizaje',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        margin: [152, 30, 227, 0],
                        image: imgs['unidades_completadas'],
                        width: 450,
                    },
                    {
                        text: [
                        {
                            text: (String(((100 / clases_total_grupal) * clases_vistas_grupal))).slice(0, 4) + '%',
                            bold: true,
                            fontSize: 58,
                            color: '#675f56',
                            alignment: 'center'
                        }, '\n',
                        {
                            text: 'El curso cuenta con ' + String(clases_total_general) + ' unidades de aprendizaje en total que incluyen Manual, ' + '\n' + ' Diario emocional, videos, infografías, artículos, reels y evidencias.',
                            alignment: 'center',
                            color: '#7c8182'
                        }, '\n', ]
                    },
                    {
                        pageBreak: 'before',
                        color: '#7c8182',
                        fontSize: 30,
                        stack: [
                        {
                            image: fondo_3_leyenda,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        },
                        {
                            margin: [0 / 2, -20 / 2, 0 / 2, 0 / 2],
                            text: [
                            {
                                text: String(entregas_totales_general) + ' Evidencias',
                                fontSize: 48,
                                color: '#675f56',
                                alignment: 'center',
                                bold: true
                            }, '\n',
                            {
                                text: 'Cada docente debe realizar ' + String(entregas_totales_general) + ' evidencias para completar el curso en su totalidad.',
                                alignment: 'center',
                                color: '#7c8182',
                                fontSize: 20
                            }, '\n', ]
                        },
                        {
                            margin: [162, 30, 227, 0],
                            image: imgs['evidencias'],
                            width: 450,
                        }]
                    },
                    {
                        pageBreak: 'before',
                        alignment: 'center',
                        color: '#7c8182',
                        fontSize: 20,
                        margin: [60 / 2, 20 / 2, 60 / 2, 0 / 2],
                        text: [
                        {
                            text: [
                            {
                                text: 'Los ejes '
                            },
                            {
                                text: 'SER, ENSEÑAR Y LIDERAR',
                                bold: true
                            },
                            {
                                text: ' forman una guía integral para el desarrollo emocional y educativo del docente. \n\n'
                            }]
                        },
                        {
                            text: [
                            {
                                text: 'SER ',
                                bold: true
                            },
                            {
                                text: ' fortalece el autoconocimiento, '
                            },
                            {
                                text: 'ENSEÑAR',
                                bold: true
                            },
                            {
                                text: ' promueve competencias en los alumnos, y '
                            },
                            {
                                text: 'LIDERAR',
                                bold: true
                            },
                            {
                                text: ' proyecta ese impacto hacia la comunidad, posicionando al maestro como líder emocional y agente de cambio bajo el modelo MATEA\n\n'
                            }]
                        },
                        {
                            text: 'El curso cuenta con 22 evidencias a entregar divididas en 3 ejes'
                        }]
                    },
                    {
                        pageBreak: 'before',
                        color: '#7c8182',
                        fontSize: 30,
                        stack: [
                        {
                            image: fondo_4_SER,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        },
                        {
                            text: 'El eje SER está diseñado como una herramienta educativa y emocional que guía a los maestros en el desarrollo de competencias fundamentales tanto para el desarrollo personal como para fortalecer habilidades socioemocionales esenciales en contextos educativos, familiares y comunitarios.',
                            color: '#675f56',
                            fontSize: 19,
                            alignment: 'center',
                            margin: [40 / 2, 200, 40 / 2, 0 / 2],
                        },
                        {
                            text: String(((100 / ser_total) * ser)).slice(0, 5) + '%',
                            alignment: 'center',
                            margin: [0 / 2, 40 / 2, 0 / 2, 0 / 2]
                        },
                        {
                            text: String(ser) + ' de ' + String(ser_total),
                            bold: true,
                            color: '#675f56',
                            alignment: 'center'
                        }, ]
                    },
                    {
                        pageBreak: 'before',
                        text: 'Evidencias y Ejes',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        alignment: 'left',
                        color: '#7c8182',
                        fontSize: 16,
                        margin: [40, 30, 60 / 2, 0 / 2],
                        columns: [
                        {
                            stack: [
                            {
                                text: '1. Habilidades Cognitivas\n\n',
                                bold: true
                            },
                            {
                                text: 'Reflexión crítica'
                            },
                            {
                                text: 'Pensamiento crítico'
                            },
                            {
                                text: 'Toma de decisiones'
                            },
                            {
                                text: 'Toma de decisiones conscientes Memoria emocional\n\n'
                            },
                            {
                                text: '4. Habilidades Interpersonales\n\n',
                                bold: true
                            },
                            {
                                text: 'Comunicación intrapersonal'
                            },
                            {
                                text: 'Comunicación emocional'
                            },
                            {
                                text: 'Comunicación asertiva'
                            },
                            {
                                text: 'Comunicación afectiva'
                            },
                            {
                                text: 'Empatía'
                            },
                            {
                                text: 'Conciencia de vínculos afectivos'
                            },
                            {
                                text: 'Responsabilidad emocional Responsabilidad social'
                            }, ],
                            margin: [0 / 2, 0 / 2, 10 / 2, 0 / 2]
                        },
                        {
                            stack: [
                            {
                                text: '2. Habilidades Emocionales\n\n',
                                bold: true
                            },
                            {
                                text: 'Autoconciencia'
                            },
                            {
                                text: 'Nombramiento emocional'
                            },
                            {
                                text: 'Expresión emocional'
                            },
                            {
                                text: 'Expresión emocional consciente'
                            },
                            {
                                text: 'Reconocimiento'
                            },
                            {
                                text: 'emocional'
                            },
                            {
                                text: 'Validación interna'
                            },
                            {
                                text: 'Integración emocional Autorregulación emocional'
                            },
                            {
                                text: 'Gestión emocional'
                            },
                            {
                                text: 'Gestión de energía emocional'
                            },
                            {
                                text: 'Conciencia emocional'
                            },
                            {
                                text: 'Reflexión emocional'
                            },
                            {
                                text: 'Inteligencia emocional'
                            },
                            {
                                text: 'Inteligencia emocional positiva Autoconocimiento emocional'
                            },
                            {
                                text: 'Gratitud'
                            },
                            {
                                text: 'Memoria emocional'
                            }, ],
                            margin: [0 / 2, 0 / 2, 10 / 2, 0 / 2]
                        },
                        {
                            stack: [
                            {
                                text: '3. Habilidades\n\n',
                                bold: true
                            },
                            {
                                text: 'Intrapersonales'
                            },
                            {
                                text: 'Introspección'
                            },
                            {
                                text: 'Autoconocimiento Autoconocimiento aplicado'
                            },
                            {
                                text: 'Autoaceptación'
                            },
                            {
                                text: 'Autoestima'
                            },
                            {
                                text: 'Conciencia corporal'
                            },
                            {
                                text: 'Identidad y propósito personal'
                            },
                            {
                                text: 'Cultivo del bienestar'
                            },
                            {
                                text: 'Validación interna\n\n'
                            },
                            {
                                text: '5. Habilidades de Resiliencia y Fortaleza Personal\n\n',
                                bold: true
                            },
                            {
                                text: 'Resiliencia'
                            }, ]
                        }]
                    },
                    {
                        pageBreak: 'before',
                        color: '#7c8182',
                        fontSize: 30,
                        stack: [
                        {
                            image: fondo_5_ENSENAR,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        },
                        {
                            text: 'El eje ENSEÑAR está diseñado para trabajar una emoción o valor específico en los alumnos, fomentando el desarrollo de competencia socioemocionales, lingüísticas, cognitivas y motrices.',
                            color: '#675f56',
                            fontSize: 19,
                            alignment: 'center',
                            margin: [40 / 2, 200, 40 / 2, 0 / 2],
                        },
                        {
                            text: String(((100 / ensenar_total) * ensenar)).slice(0, 5) + '%',
                            alignment: 'center',
                            margin: [0 / 2, 40 / 2, 0 / 2, 0 / 2]
                        },
                        {
                            text: String(ensenar) + ' de ' + String(ensenar_total),
                            bold: true,
                            color: '#675f56',
                            alignment: 'center'
                        }, ]
                    },
                    {
                        pageBreak: 'before',
                        text: 'Evidencias y Ejes',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        alignment: 'left',
                        color: '#7c8182',
                        fontSize: 15,
                        margin: [50, 40 / 2, 0, 0 / 2],
                        stack: [
                        {
                            text: '1. Desarrollo Emocional\n\n',
                            bold: true,
                            alignment: 'center'
                        },
                        {
                            text: 'Reconocer e identificar emociones básicas (miedo, alegría, tristeza, enojo, afecto).\nIdentificar y valorar la individualidad y autenticidad.\nReforzar la autoestima al aceptar las propias cualidades.\nFavorecer la autoobservación emocional.\nIdentificar la tristeza como emoción válida y transitoria.\nAprender a convivir con emociones desagradables sin reprimirlas.\nReconocer miedos personales y estrategias para enfrentarlos.\nReconocer y canalizar el enojo de manera saludable.\nTolerar la frustración y controlar impulsos.\nAprender estrategias de autorregulación emocional\nFortalecer la autoestima positiva.\nAceptarse a sí mismo y desarrollar una autoestima positiva.'
                        },
                        {
                            text: '\n2. Desarrollo Social e Interpersonal\n\n',
                            bold: true,
                            alignment: 'center'
                        },
                        {
                            text: 'Desarrollar empatía al comprender y respetar emociones propias y ajenas.\nMejora de la convivencia y relaciones interpersonales.\nFomento del trabajo en equipo y la colaboración.\nDesarrollo de la empatía y la comunicación asertiva.\nPrevenir el acoso escolar fomentando el respeto a las diferencias.\nComprender la pertenencia y respeto a uno mismo.\nReconocer la importancia del consentimiento y la expresión de preferencias.\nRespetar las diferencias personales sin comparaciones.'
                        }]
                    },
                    {
                        pageBreak: 'before',
                        text: 'Evidencias y Ejes',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        alignment: 'left',
                        color: '#7c8182',
                        fontSize: 16,
                        margin: [50, 40 / 2, 60 / 2, 0 / 2],
                        stack: [
                        {
                            text: '3. Desarrollo Cognitivo\n\n',
                            bold: true,
                            alignment: 'center'
                        },
                        {
                            text: 'Valorar la identidad personal a través del nombre propio.\nIniciarse en la lectoescritura al identificar y escribir su nombre.\nDesarrollar el pensamiento crítico sobre conductas repetitivas.\nEstablecimiento de un vínculo emocional con el conocimiento.\nEstablecer rutinas saludables sin caer en obsesiones.\nDesarrollar sentido de pertenencia y afirmación personal Identificar talentos y gustos personales.'
                        },
                        {
                            text: '\n4. Desarrollo Artístico y Creativo\n\n',
                            bold: true,
                            alignment: 'center'
                        },
                        {
                            text: 'Fortalecer la comunicación emocional no verbal mediante el uso de collares de colores.\nFomentar el trabajo colaborativo y la motricidad fina al realizar manualidades.\nFomentar la expresión emocional a través del dibujo y el juego simbólico.\nFomentar la expresión creativa y la motricidad fina.\nEstimulación de la creatividad para proponer actividades que generen alegría.\nDesarrollar habilidades de expresión artística y motricidad fina.\nFortalecer la creatividad como vía de expresión emocional.'
                        },
                        {
                            text: '\n5. Actitud y Bienestar Personal\n\n',
                            bold: true,
                            alignment: 'center'
                        },
                        {
                            text: 'Promoción de una actitud positiva hacia el aprendizaje.'
                        }]
                    },
                    {
                        pageBreak: 'before',
                        color: '#7c8182',
                        fontSize: 30,
                        stack: [
                        {
                            image: fondo_6_LIDERAR,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        },
                        {
                            text: 'El eje LIDERAR contiene actividades prácticas enfocadas en liderar procesos de educación emocional con la comunidad, bajo el marco del modelo MATEA con impacto tanto personal como social posicionando al maestro como líder emocional y agente de cambio, no solo trabajando en sí mismo sino impactando positivamente a su comunidad.',
                            color: '#675f56',
                            fontSize: 19,
                            alignment: 'center',
                            margin: [40 / 2, 200, 40 / 2, 0 / 2],
                        },
                        {
                            text: String(((100 / liderar_total) * liderar)).slice(0, 5) + '%',
                            alignment: 'center',
                            margin: [0 / 2, 40 / 2, 0 / 2, 0 / 2]
                        },
                        {
                            text: String(liderar) + ' de ' + String(liderar_total),
                            bold: true,
                            color: '#675f56',
                            alignment: 'center'
                        }]
                    },
                    {
                        pageBreak: 'before',
                        text: 'Evidencias y Ejes',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        alignment: 'left',
                        color: '#7c8182',
                        fontSize: 16,
                        margin: [50, 40 / 2, 60 / 2, 0 / 2],
                        stack: [
                        {
                            columns: [
                            {
                                text: [
                                {
                                    text: '1. Habilidades Emocionales\n',
                                    bold: true
                                },
                                {
                                    text: 'Inteligencia emocional\nAutorregulación emocional\nValidación emocional\nReencuadre emocional\nPensamiento optimista\nAlfabetización emocional\nDesestigmatización emocional\nFomento de la gratitud\nLiderazgo emocional\nAplicación práctica de herramientas socioemocionales'
                                },
                                {
                                    text: '\n\n3. Habilidades Cognitivas\n',
                                    bold: true
                                },
                                {
                                    text: 'Pensamiento crítico\nSíntesis de información\nPensamiento visual\nCreatividad\nAutoeficacia\nAlfabetización científica y emocional'
                                }]
                            },
                            {
                                text: [
                                {
                                    text: '2. Habilidades Comunicativas\n',
                                    bold: true
                                },
                                {
                                    text: 'Comunicación asertiva\nComunicación interpersonal\nComunicación visual\nExpresión oral\nExpresión afectiva\nEscucha activa\nClaridad conceptual\nEmpatía'
                                },
                                {
                                    text: '\n\n4. Habilidades Sociales e Interpersonales\n',
                                    bold: true
                                },
                                {
                                    text: 'Empatía comunitaria\nEmpatía pública\nDesarrollo del vínculo interpersonal\nResolución de conflictos\nTrabajo colaborativo\nPromoción de relaciones positivas\nIniciativa social\nIdentidad cultural'
                                }]
                            }, ]
                        },
                        {
                            text: [
                            {
                                text: '\n5. Habilidades de Facilitación y Liderazgo\n',
                                bold: true
                            },
                            {
                                text: 'Facilitación de procesos'
                            }],
                            alignment: 'center'
                        }]
                    },
                    {
                        pageBreak: 'before',
                        stack: [
                        {
                            image: fondo_7_LIDERAR,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        }]
                    }, ...Array.from(progreso_by_estado.values()).map(estadoObj => estadoObj.elementos).flat(),
                    {
                        pageBreak: 'before',
                        text: 'Respuestas de la encuesta de satisfacción',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        margin: [20 / 2, 40 / 2, 0 / 2, 0 / 2],
                        color: '#675f56',
                        alignment: 'center',
                        columns: [
                        {
                            stack: [
                            {
                                text: '¿Consideras que el contenido del curso fue relevante para tu práctica docente?\n '
                            },
                            {
                                margin: [0 / 2, 50 / 2, 0 / 2, 10 / 2],
                                image: imgs['encuesta_pregunta_2'],
                                width: 325,
                            }, ]
                        },
                        {
                            stack: [
                            {
                                text: '¿El curso logró cubrir las expectativas que tenías sobre el desarrollo emocional como herramienta pedagógica?'
                            },
                            {
                                margin: [0 / 2, 50 / 2, 0 / 2, 10 / 2],
                                image: imgs['encuesta_pregunta_3'],
                                width: 325,
                            }, ]
                        }]
                    },
                    {
                        margin: [60, 20, 227, 0],
                        image: encuesta_satisaccion_1,
                        width: 650,
                    },
                    {
                        pageBreak: 'before',
                        text: 'Respuestas de la encuesta de satisfacción',
                        color: '#FFFFFF',
                        fontSize: 22,
                        alignment: 'left',
                        margin: [40, -60, 0 / 2, 0 / 2],
                    },
                    {
                        margin: [20 / 2, 40 / 2, 0 / 2, 0 / 2],
                        color: '#675f56',
                        alignment: 'center',
                        columns: [
                        {
                            stack: [
                            {
                                text: '¿Cómo calificarías la estructura general del curso?'
                            },
                            {
                                margin: [0 / 2, 40 / 2, 0 / 2, 10 / 2],
                                image: imgs['encuesta_pregunta_1'],
                                width: 325,
                            }, ]
                        },
                        {
                            stack: [
                            {
                                text: '¿Cómo calificarías el curso en general?'
                            },
                            {
                                margin: [0 / 2, 60 / 2, 0 / 2, 10 / 2],
                                image: imgs['encuesta_pregunta_4'],
                                width: 325,
                            }, ]
                        }]
                    },
                    {
                        margin: [115, 50, 227, 0],
                        image: encuesta_satisaccion_2,
                        width: 550,
                    },
                    {
                        pageBreak: 'before',
                        stack: [
                        {
                            image: fondo_final,
                            width: 754,
                            height: 582,
                            absolutePosition:
                            {
                                x: 0,
                                y: 0
                            }
                        }]
                    }]
                }
                if(this.cancelar)
                {
                    console.log("cancelado")
                    return false
                }
                else
                {
                    pdfMake.createPdf(pdf_content).getBlob((blob) =>
                    {
                        const dataUrl = URL.createObjectURL(blob);
                        document.getElementById('reporteGrupalIframe').src = "block";
                        document.getElementById('reporteGrupalIframe').src = dataUrl;
                        th.doc_url = dataUrl;
                        document.getElementById('anim').style.display = "none";
                        document.getElementById('btn_descarga').style.display = "";
                        /* document.querySelector('#modalReporteGrupal button').addEventListener('click', () => {
                            document.getElementById('modalReporteGrupal').remove();
                        }); */
                    })
                }
            }
            generar()
        },

        generar_encuesta_satisfaccion: async function(id_usuario, nombre)
        {
            try
            {
                bloquear_elemento("body");
                let response = await axios.get(GLOBAL_APISERVER + "/private/cursos/preguntas_respuestas_usuario/", { params: { ID_ALUMNO: id_usuario } });
                if(!response.data || !response.data.data)
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: "No se pudieron obtener los datos del alumno"
                    });
                    desbloquear_elemento("body");
                    return;
                }
                let data = response.data.data;
                if(!this.imagenes_reporte || this.imagenes_reporte.length === 0)
                {
                    await this.get_all_imagenes();
                }
                if(!this.imagenes_reporte || this.imagenes_reporte.length === 0)
                {
                    desbloquear_elemento("body");
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: "No se pudieron cargar las imágenes del reporte. Por favor, recarga la página."
                    });
                    return;
                }
                let logoObj = this.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Logo');
                if(!logoObj || !logoObj['ARCHIVO'])
                {
                    desbloquear_elemento("body");
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: "No se encontró la imagen del logo. Por favor, verifica la configuración."
                    });
                    return;
                }
                let logoBase64 = logoObj['ARCHIVO'];
                let contenido = [
                {
                    columns: [
                    {
                        text: [
                        {
                            text: "Encuesta de satisfacción" + '\n'
                        },
                        {
                            text: nombre,
                            bold: true,
                            color: 'black'
                        }],
                        style: "header",
                        width: "60%"
                    }, ...(logoBase64 ? [
                    {
                        image: logoBase64,
                        width: 160,
                        alignment: "right"
                    }] : [])]
                },
                {
                    margin: [0, 10, 0, 0],
                    lineHeight: 1.4,
                    stack: []
                }];
                let encuestaRespuestas = data.filter(i => i['CLASE'] === "Encuesta de satisfacción" && i['RESPUESTA'] !== null && i['STATUS'] === "APROBADA");
                if(encuestaRespuestas.length === 0)
                {
                    desbloquear_elemento("body");
                    Swal.fire(
                    {
                        icon: "info",
                        title: "Sin material",
                        text: "El alumno no ha completado la encuesta de satisfacción o sus respuestas aún no han sido aprobadas"
                    });
                    return;
                }
                for(let i = 0; i < encuestaRespuestas.length; i++)
                {
                    let respuesta = encuestaRespuestas[i]['RESPUESTA'] || 'Sin respuesta';
                    contenido[1]['stack'].push(
                    {
                        text: encuestaRespuestas[i]['PREGUNTA'],
                        bold: true
                    });
                    contenido[1]['stack'].push(
                    {
                        text: respuesta + '\n\n'
                    });
                }
                const pdfContent = {
                    pageSize:
                    {
                        width: 600,
                        height: 800
                    },

                    pageMargins: [40, 60, 5, 60],
                    styles:
                    {
                        header:
                        {
                            fontSize: 22,
                            bold: true,
                            color: "#1E3A8A",
                            margin: [0, 10, 0, 10]
                        },
                    },
                    content: contenido
                };
                desbloquear_elemento("body");
                pdfMake.createPdf(pdfContent).download('Encuesta_satisfaccion_' + nombre.replace(/\s+/g, '_') + '.pdf');
                toastr.success("Encuesta descargada correctamente");
            }
            catch (error)
            {
                desbloquear_elemento("body");
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "Ocurrió un error al generar la encuesta de satisfacción " + error
                });
            }
        },
        generar_encuestas_satisfaccion_cupon: async function(cuponSeleccionado)
{
    const th = this;
    bloquear_elemento("body");
    try
    {
        const resp = await axios.get(GLOBAL_APISERVER + '/private/webinars/usuarios/get_webinars_preguntas_respuestas_completo/',
        {
            params: { cupon: cuponSeleccionado }
        });

        if(!resp.data || !resp.data.success)
        {
            desbloquear_elemento("body");
            Swal.fire({ icon: "info", title: "Sin datos", text: "No se encontraron usuarios para este cupón." }).then(() =>
            {
                const prevBtn = document.querySelector('[data-wizard-type="action-prev"]');
                if(prevBtn) prevBtn.click();
            });
            return;
        }

        const usuarios = resp.data.data || [];

        // COMPROBACIÓN TEMPRANA: existe al menos una encuesta aprobada para el cupón?
        const existeEncuesta = usuarios.some(u =>
            Array.isArray(u.PREGUNTAS_RESPUESTAS) &&
            u.PREGUNTAS_RESPUESTAS.some(pr =>
                pr.CLASE === "Encuesta de satisfacción" &&
                pr.STATUS === "APROBADA" &&
                pr.RESPUESTA && pr.RESPUESTA.trim()
            )
        );

        if(!existeEncuesta)
        {
            // Manejo cuando no existe ninguna encuesta aprobada
            desbloquear_elemento("body");
            th.isLoading = false;
            this.cancelar = true;
            this.terminado = true;
            try { Swal.close(); } catch(e) {}
            const animEl = document.getElementById('anim');
            if(animEl) { animEl.style.display = "none"; }
            this.feedback = "- Cancelado: no hay encuestas aprobadas para este cupón -";
            this.terminado = true;
            toastr.info("No hay usuarios con encuestas aprobadas para este cupón.");
            setTimeout(() =>
            {
                const prevBtn = document.querySelector('[data-wizard-type="action-prev"]');
                if(prevBtn) prevBtn.click();
            }, 250);
            return;
        }

        // continuar generando PDFs para usuarios con encuestas aprobadas
        const logoObj = th.imagenes_reporte.find(obj => obj['NOMBRE'] == 'PDF: Logo');
        const logoBase64 = logoObj ? logoObj['ARCHIVO'] : null;
        const baseUrl = GLOBAL_REPOSERVER + "/public/";

        async function getImageBase64(url)
        {
            try
            {
                const r = await axios.get(url, { responseType: 'arraybuffer' });
                const mime = r.headers['content-type'] || 'image/jpeg';
                const b64 = btoa(String.fromCharCode.apply(null, new Uint8Array(r.data)));
                return 'data:' + mime + ';base64,' + b64;
            }
            catch(e)
            {
                return null;
            }
        }

        const usuariosConEncuestas = usuarios.filter(u =>
            u.PREGUNTAS_RESPUESTAS && u.PREGUNTAS_RESPUESTAS.some(pr =>
                pr.CLASE === "Encuesta de satisfacción" && pr.STATUS === "APROBADA" && pr.RESPUESTA && pr.RESPUESTA.trim()
            )
        );

        if(usuariosConEncuestas.length === 0)
        {
            desbloquear_elemento("body");
            try { Swal.close(); } catch(e) {}
            const animEl = document.getElementById('anim');
            if(animEl) { animEl.style.display = "none"; }
            this.feedback = "- Cancelado: no hay usuarios con encuestas aprobadas -";
            this.terminado = true;
            toastr.info("No hay usuarios con encuestas aprobadas para este cupón.");
            setTimeout(() =>
            {
                const prevBtn = document.querySelector('[data-wizard-type="action-prev"]');
                if(prevBtn) prevBtn.click();
            }, 250);
            return;
        }

        const archivosPDF = [];
        let contador = 0;
        const total = usuariosConEncuestas.length;

        for(const usuario of usuariosConEncuestas)
        {
            contador++;
            th.feedback = `Generando encuesta ${contador}/${total} - ${usuario.USUARIO_NOMBRE || usuario.NOMBRE || usuario.ID_USUARIO}`;

            const respuestasEncuesta = usuario.PREGUNTAS_RESPUESTAS.filter(pr =>
                pr.CLASE === "Encuesta de satisfacción" &&
                pr.STATUS === "APROBADA" &&
                pr.RESPUESTA && pr.RESPUESTA.trim()
            );

            let contenido = [
            {
                columns: [
                {
                    text: "Encuesta de satisfacción",
                    style: "header",
                    width: "60%"
                },
                {
                    image: logoBase64,
                    width: 160,
                    alignment: "right"
                }]
            },
            {
                text: `CUPÓN: ${cuponSeleccionado}`,
                style: "subheader",
                margin: [0, 4, 0, 6]
            },
            {
                text: `Alumno: ${usuario.USUARIO_NOMBRE || usuario.NOMBRE || ''} ${usuario.APELLIDO || ''}\n\n`,
                style: "subheader"
            }];

            let ultimoModulo = null;
            for(let pr of respuestasEncuesta)
            {
                const base64Img = pr.IMAGEN ? await getImageBase64(baseUrl + pr.IMAGEN) : null;

                if(pr.MODULO && pr.MODULO !== ultimoModulo)
                {
                    contenido.push({ text: `Módulo: ${pr.MODULO}`, style: "module" });
                    contenido.push({ text: `Clase: ${pr.CLASE}\n\n`, style: "class" });
                    ultimoModulo = pr.MODULO;
                }

                contenido.push(
                {
                    columns: [
                        base64Img ? { image: base64Img, width: 90, margin: [0,5,10,5] } : {},
                        { text: pr.PREGUNTA || "", style: "question", width: "100%" }
                    ]
                });
                contenido.push({ text: (pr.RESPUESTA || '') + "\n\n", style: "answer" });
            }

            const docDefinition = {
                content: contenido,
                styles:
                {
                    header: { fontSize: 20, bold: true, color: "#1E3A8A", margin: [0,10,0,10] },
                    subheader: { fontSize: 14, italics: true, margin: [0,0,0,10] },
                    module: { fontSize: 13, bold: true, color: "#2563EB", margin: [0,10,0,5] },
                    class: { fontSize: 12, italics: true, color: "#6B7280", margin: [0,0,0,8] },
                    question: { fontSize: 12, margin: [0,0,0,5] },
                    answer: { fontSize: 12, margin: [0,0,0,12] }
                }
            };

            const pdfDoc = pdfMake.createPdf(docDefinition);
            const pdfBlob = await new Promise(resolve => pdfDoc.getBlob(resolve));

            const userFolder = `${usuario.ID_USUARIO || usuario.ID}_${(usuario.USUARIO_NOMBRE || usuario.NOMBRE || 'user')}_${(usuario.APELLIDO||'')}`.trim().replace(/\s+/g,'_');
            const fileName = `encuesta_${(usuario.USUARIO_NOMBRE||usuario.NOMBRE||usuario.ID_USUARIO)}_${Date.now()}.pdf`;

            const fd = new FormData();
            fd.append('pdf', pdfBlob, fileName);
            fd.append('user_folder', userFolder);
            fd.append('cupon', cuponSeleccionado);

            const uploadResp = await axios.post(GLOBAL_APISERVER + '/private/webinars/usuarios/upload_temp_pdf/', fd,
            {
                headers: { 'Content-Type': 'multipart/form-data' }
            });

            if(uploadResp.data && uploadResp.data.response === 'success')
            {
                archivosPDF.push(
                {
                    id_usuario: usuario.ID_USUARIO || usuario.ID,
                    user_folder: userFolder,
                    filename: uploadResp.data.filename,
                    original_name: `encuesta_${usuario.ID_USUARIO || usuario.ID}.pdf`
                });
            }
            else
            {
                console.warn('No se subió PDF para', userFolder, uploadResp.data);
            }
        }

        if(archivosPDF.length === 0)
        {
            desbloquear_elemento("body");
            try { Swal.close(); } catch(e) {}
            const animEl = document.getElementById('anim');
            if(animEl) { animEl.style.display = "none"; }
            this.feedback = "- Cancelado: no se generaron PDFs de encuestas -";
            this.terminado = true;
            toastr.info("No se generaron PDFs de encuestas para este cupón.");
            setTimeout(() =>
            {
                const prevBtn = document.querySelector('[data-wizard-type="action-prev"]');
                if(prevBtn) prevBtn.click();
            }, 250);
            return;
        }

        const zipResp = await axios.post(GLOBAL_APISERVER + '/private/webinars/usuarios/generar_zip_encuestas_flat/',
        {
            cupon: cuponSeleccionado,
            archivos_pdf: archivosPDF
        }, { responseType: 'blob' });

        const zipBlob = new Blob([zipResp.data], { type: 'application/zip' });
        const zipName = `Encuestas_${cuponSeleccionado}.zip`;

        // Descargar el ZIP
        if(typeof saveAs !== 'undefined')
        {
            saveAs(zipBlob, zipName);
        }
        else
        {
            const link = document.createElement("a");
            link.href = URL.createObjectURL(zipBlob);
            link.download = zipName;
            link.click();
        }

        // Ocultar el spinner
        const animEl = document.getElementById('anim');
        if(animEl)
        {
            animEl.style.display = "none";
        }

        // Mostrar mensaje de éxito en el frame del paso 3
        const frame = document.getElementById('paso-3-frame');
        if(frame)
        {
            frame.innerHTML = `
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fa fa-check-circle text-success" style="font-size: 8rem;"></i>
                    </div>
                    <h4 class="text-success">¡ZIP de Encuestas Generado Exitosamente!</h4>
                    <p class="text-muted">El archivo ${zipName} se ha descargado correctamente.</p>
                    <p class="text-muted">Se generaron ${archivosPDF.length} encuestas de satisfacción.</p>
                    <button class="btn btn-primary mt-3" onclick="location.reload()">
                        Generar Otro Archivo
                    </button>
                </div>
            `;
        }

        // Mostrar toastr de éxito
        toastr.success(`ZIP generado exitosamente: ${zipName}`);
    }
    catch(error)
    {
        console.error(error);
        
        // Ocultar spinner en caso de error
        const animEl = document.getElementById('anim');
        if(animEl)
        {
            animEl.style.display = "none";
        }

        // Mostrar mensaje de error en el frame
        const frame = document.getElementById('paso-3-frame');
        if(frame)
        {
            frame.innerHTML = `
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fa fa-times-circle text-danger" style="font-size: 8rem;"></i>
                    </div>
                    <h4 class="text-danger">Error al Generar ZIP de Encuestas</h4>
                    <p class="text-muted">Hubo un problema durante la generación del archivo.</p>
                    <p class="text-muted">${error.message || 'Error desconocido'}</p>
                </div>
            `;
        }

        Swal.fire({ icon: "error", title: "Error", text: "No se pudo generar el ZIP de encuestas." });
        
        // Permitir regresar al paso anterior
        setTimeout(() =>
        {
            const prevBtn = document.querySelector('[data-wizard-type="action-prev"]');
            if(prevBtn) prevBtn.click();
        }, 2000);
    }
    finally
    {
        desbloquear_elemento("body");
    }
},

        async abrirModalCupones(alumno)
        {
            if(!alumno || !alumno.ID_PAGO)
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "No se pudo obtener la información del alumno."
                });
                return;
            }
            try
            {
                const cuponActual = alumno.CUPON ? (JSON.parse(alumno.CUPON).CUPON || '') : '';
                this.alumnoModal = {
                    id: alumno.ID_PAGO,
                    nombre: alumno.NOMBRE,
                    email: alumno.EMAIL,
                    telefono: alumno.TELEFONO,
                    cuponActual: cuponActual
                };
                bloquear_elemento("body");
                const cuponesResp = await axios.get(GLOBAL_APISERVER + '/private/webinars/cupones/');
                if(cuponesResp.data && cuponesResp.data.response === "success")
                {
                    this.cuponesAlumno = cuponesResp.data.data || [];
                }
                else
                {
                    this.cuponesAlumno = [];
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: "No se pudieron obtener los cupones."
                    });
                }
                desbloquear_elemento("body");
                this.cuponNuevo = null;
                this.buscarcupon = "";
                this.$nextTick(() =>
                {
                    setTimeout(() =>
                    {
                        const modal = $("#vue-modal-cupones");
                        if(modal.length)
                        {
                            modal.modal('show');
                            modal.off('hidden.bs.modal').on('hidden.bs.modal', () =>
                            {
                                this.alumnoModal = null;
                                this.cuponNuevo = null;
                                this.buscarcupon = "";
                            });
                        }
                        else
                        {
                            console.error("Modal no encontrado en el DOM");
                        }
                    }, 100);
                });
            }
            catch (e)
            {
                desbloquear_elemento("body");
                this.cuponesAlumno = [];
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "Error de red al obtener cupones."
                });
            }
        },

        seleccionarCupon(c)
        {
            this.cuponNuevo = c;
        },

        cerrarModalCupones()
        {
            const modal = $("#vue-modal-cupones");
            if(modal.length)
            {
                modal.modal('hide');
            }
            this.alumnoModal = null;
            this.cuponNuevo = null;
            this.buscarcupon = "";
        },

        onBuscarCupon()
        {},
        etiquetaDescuento(c)
        {
            try
            {
                const tipo = (c.TIPO || '').toUpperCase();
                const valor = c.VALOR ?? '';
                if(tipo === 'PORCENTAJE') return `${valor}% descuento`;
                if(tipo === 'MONTO') return `$${valor} descuento`;
                return tipo || 'Cupón';
            }
            catch
            {
                return 'Cupón';
            }
        },

        fechaExpiracion(c)
        {
            const f = c.FECHA_ACTUALIZACION || c.FECHA_CADUCIDAD || '';
            if(!f) return 'N/A';
            const d = new Date(f);
            if(isNaN(d.getTime())) return f;
            return d.toLocaleDateString('es-MX',
            {
                year: 'numeric',
                month: 'short',
                day: '2-digit'
            });
        },

        async guardarCupon()
        {
            if(!this.alumnoModal || !this.alumnoModal.id) return;
            if(!this.cuponNuevo)
            {
                Swal.fire(
                {
                    icon: "info",
                    title: "Selecciona un cupón",
                    text: "Debes seleccionar un cupón para asignar."
                });
                return;
            }
            try
            {
                bloquear_elemento("body");
                const resp = await axios.post(GLOBAL_APISERVER + '/private/webinars/asignar_cupon/', { id_pago: this.alumnoModal.id, id_cupon: this.cuponNuevo.ID });
                if(resp.data && resp.data.response === 'success')
                {
                    Swal.fire(
                    {
                        icon: "success",
                        title: "¡Asignado!",
                        text: "El cupón fue asignado correctamente."
                    });
                    await this.get_all_alumnos();
                    const modal = $("#vue-modal-cupones");
                    if(modal.length)
                    {
                        modal.modal('hide');
                    }
                    this.alumnoModal = null;
                }
                else
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: resp.data?.message || "No se pudo asignar el cupón."
                    });
                }
            }
            catch (e)
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "Error de red al asignar cupón."
                });
            }
            finally
            {
                desbloquear_elemento("body");
            }
        },

        async quitarCupon()
        {
            if(!this.alumnoModal || !this.alumnoModal.id) return;
            if(!this.alumnoModal.cuponActual)
            {
                Swal.fire(
                {
                    icon: "info",
                    title: "Sin cupón",
                    text: "Este alumno no tiene cupón asignado."
                });
                return;
            }
            const confirmar = await Swal.fire(
            {
                icon: "warning",
                title: "Quitar cupón",
                text: "¿Deseas quitar el cupón del alumno?",
                showCancelButton: true,
                confirmButtonText: "Sí, quitar",
                cancelButtonText: "Cancelar"
            });
            if(!confirmar.isConfirmed) return;
            try
            {
                bloquear_elemento("body");
                const resp = await axios.post(GLOBAL_APISERVER + '/private/webinars/asignar_cupon/', { id_pago: this.alumnoModal.id, id_cupon: null });
                if(resp.data && resp.data.response === 'success')
                {
                    Swal.fire(
                    {
                        icon: "success",
                        title: "Cupón eliminado",
                        text: "Se quitó el cupón del alumno."
                    });
                    await this.get_all_alumnos();
                    const modal = $("#vue-modal-cupones");
                    if(modal.length)
                    {
                        modal.modal('hide');
                    }
                    this.alumnoModal = null;
                }
                else
                {
                    Swal.fire(
                    {
                        icon: "error",
                        title: "Error",
                        text: resp.data?.message || "No se pudo quitar el cupón."
                    });
                }
            }
            catch (e)
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "Error",
                    text: "Error de red al quitar cupón."
                });
            }
            finally
            {
                desbloquear_elemento("body");
            }
        },

        entregas_alumno: async function(_id)
        {
            window.location.href = "./?view=entregas-alumnos-evidencias&menu=entregas-alumnos-evidencias&id_alumno=" + _id;
        },

        mover_pagina: function(_p)
        {
            if(_p < 1 || _p > this.total_de_paginas) return;
            this.pagina_actual = _p;
            this.get_all_alumnos();
        },
        preview_file(archivo, tipo)
        {
            this.archivo_preview = archivo;
            this.tipo_preview = tipo;

            // Aseguramos que Vue aplique cambios al DOM antes de abrir el modal
            this.$nextTick(() =>
            {
                // Abrir modal
                $('#modal-preview-archivo').modal('show');

                // Si es video, forzamos recarga del <video> para que tome la nueva src
                if (tipo === 'video')
                {
                    // Espera un tick más para que el modal y sus elementos estén renderizados
                    setTimeout(() =>
                    {
                        const videoEl = document.querySelector('#modal-preview-archivo video');
                        if (videoEl)
                        {
                            try
                            {
                                // Pausar y resetear antes de recargar
                                videoEl.pause();
                                videoEl.currentTime = 0;
                                // Fuerza que el <video> relea los <source> actualizados
                                videoEl.load();
                            }
                            catch (e)
                            {
                                console.warn('No se pudo recargar el video:', e);
                            }
                        }
                    }, 50);
                }
            });
        },
    },
});

function bloquear_elemento(_obj, _overlayColor, _opacity, _state, _message)
{
    let block_options = {};
    if(_overlayColor)
    {
        block_options.overlayColor = _overlayColor;
    }
    if(_opacity)
    {
        block_options.opacity = _opacity;
    }
    if(_state)
    {
        block_options.state = _state;
    }
    if(_message)
    {
        block_options.message = _message;
    }
    KTApp.block(_obj, block_options);
};

function desbloquear_elemento(_obj)
{
    KTApp.unblock(_obj);
};
