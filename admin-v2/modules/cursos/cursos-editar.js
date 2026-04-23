axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        vistaNuevoCurso: true,
        vistaNuevoArchivos: true,
        repo: GLOBAL_REPOSERVER,
        button_quitar_imagen: false,
        curso:
        {
            EDITOR_DESCRICION: "",
            PORCENTAJE_DESCUENTO: 0,
            COSTO: null
        },
        id_curso: null,
        opcion: "",
        modulo: {},
        modulos: [],
        clases: [
        {
            NOMBRE: "",
            PUNTOS: null
        }],
        clases_eliminados: [],
        id_modulo: null,
        modulos_eliminados: [],
        guardar_mensaje: false,
        id_recurso: null,
        nombre: "",
        tarea: "",
        descripcion: "",
        creditos: 0,
        link: "",
        archivo: null,
        opcion_guardado: "",
        id_archivo: null,
        table_alumnos_inscritos: "",
        alumnos_inscritos: [],
        table_evidencias: "",
        evidencias: [],
        video_clase: null,
        clase_seleccionada: "",
        clase_index: "",

        filtros_status: ['creada', 'pagada'],
        sel_filtros_status: "",
        datos_completos: [],
        manual: [
        {
            MANUAL_PDF: "",
            NAME_MANUAL_PDF: ""
        }],
        nombremanual: "",
        archivomanual: null,
        dropzone_archivo_clase: null,
        dropzone_archivo_clase_video: null,
        clase_info: [],
        blogs: []
    },
    computed:
    {
        porcentaje_descuento: function()
        {
            if(!this.curso || this.curso.PORCENTAJE_DESCUENTO === undefined || this.curso.PORCENTAJE_DESCUENTO === null)
            {
                return 0;
            }
            let valor = parseFloat(this.curso.PORCENTAJE_DESCUENTO);
            if(isNaN(valor))
            {
                return 0;
            }
            return valor;
        },

        precio_con_descuento: function()
        {
            let costo = this.obtener_numero(this.curso ? this.curso.COSTO : null);
            if(costo === null)
            {
                return "0.00";
            }
            return this.formatear_precio(costo);
        },

        precio_original: function()
        {
            let costo = this.obtener_numero(this.curso ? this.curso.COSTO : null);
            if(costo === null)
            {
                return "0.00";
            }
            let descuento = this.porcentaje_descuento;
            if(descuento > 0 && descuento < 100)
            {
                let original = costo / (1 - (descuento / 100));
                return this.formatear_precio(original);
            }
            return this.formatear_precio(costo);
        }
    },

    watch:
    {
        sel_filtros_status:
        {
            handler(newValue, _oldValue)
            {
                this.filtrar();
            },
        }
    },

    mounted: async function()
    {
        let th = this;
        this.id_curso = id_curso;
        this.dropzone_video = new Dropzone('#dropzone_video',
        {
            url: GLOBAL_APISERVER + '/public/repository/upload/',
            paramName: "myFile",
            maxFiles: 1,
            addRemoveLinks: true,
            maxFilesize: 10000000000,
            timeout: 0,
            headers:
            {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },

            acceptedFiles: ".mp4, .webm, .ogg",
            success: function(file, response)
            {
                if(response.response === "ok")
                {
                    if(th.clase_index >= 0)
                    {
                        th.clases[th.clase_index].LINK = response.filename;
                    }
                    else
                    {
                        toastr.error('Algo salio mal');
                    }
                }
                else
                {
                    toastr.error('Algo salio mal');
                }
            }
        });
        let imagen_curso = new KTImageInput('imagen');
        imagen_curso.on('change', function(imageInput)
        {
            $("#imagen").css(
            {
                'background-image': ''
            });
            $("#image-wrapper").css("background-position", `center`);
        });

        let text_area_desc = $('#textarea_descripcion');
        autosize(text_area_desc);
        BalloonEditor
            .create(document.querySelector('#textarea_descripcion'))
            .then(editor =>
            {

                this.curso.EDITOR_DESCRICION = editor;
            })
            .catch(error =>
            {
                console.error(error);
            });
        BalloonEditor
            .create(document.querySelector('#textarea_que_aprenderas'))
            .then(editor =>
            {

                this.curso.QUE_APRENDERAS = editor;
            })
            .catch(error =>
            {
                console.error(error);
            });
        BalloonEditor
            .create(document.querySelector('#textarea_para_quien'))
            .then(editor =>
            {

                this.curso.PARA_QUIEN = editor;
            })
            .catch(error =>
            {
                console.error(error);
            });
        BalloonEditor
            .create(document.querySelector('#textarea_porque_tomarlo'))
            .then(editor =>
            {

                this.curso.PORQUE_TOMARLO = editor;
            })
            .catch(error =>
            {
                console.error(error);
            });
        BalloonEditor
            .create(document.querySelector('#textarea_requisitos'))
            .then(editor =>
            {

                this.curso.REQUISITOS = editor;
            })
            .catch(error =>
            {
                console.error(error);
            });
        var tag_control = document.querySelector('#input_etiquetas');
        this.curso.ETIQUETAS = new Tagify(tag_control);


        if(id_curso)
        {
            this.id_curso = id_curso
            this.vistaNuevoCurso = false;
            await this.obtener_curso();
            await this.obtener_modulos();
            await this.obtener_alumnos_inscritos();
        }
        $("#datatable-archivos").on("click", ".nuevo-documento", function()
        {
            let self_input = $(this);
            let lote = $(this)[0];
            let id_recurso = $(lote).attr("key");
            th.id_recurso = id_recurso;
            th.show_modal_nuevo_documento('editar', id_recurso);
        });
        $("#datatable-archivos").on("click", ".eliminar-archivo", function()
        {

            let archivo = $(this)[0];
            let id_archivo = $(archivo).attr("key");
            Swal.fire(
            {
                title: "¿Estás seguro de eliminarlo?",
                text: "El archivo ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    th.eliminar_archivo(id_archivo);
                }
            });
        });

        this.dropzone_archivo = new Dropzone('#archivo',
        {
            url: GLOBAL_APISERVER + '/public/repository/upload/',
            paramName: "myFile",
            maxFiles: 1,
            addRemoveLinks: true,
            headers:
            {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },

            success: function(file, response)
            {
                if(response.response === "ok")
                {
                    th.archivo = response.filename;
                }
                else
                {
                    toastr.error(response.message);
                }
            }
        });
        this.dropzone_archivo_clase = new Dropzone('#dropzone_archivo_clase',
        {
            url: GLOBAL_APISERVER + '/public/repository/upload/',
            paramName: "myFile",
            maxFiles: 1,
            addRemoveLinks: true,
            headers:
            {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },

            success: function(file, response)
            {
                if(response.response === "ok")
                {
                    th.archivo = response.filename;
                }
                else
                {
                    toastr.error(response.message);
                }
            }
        });
        this.dropzone_archivo_clase_video = new Dropzone('#dropzone_archivo_clase_video',
        {
            url: GLOBAL_APISERVER + '/public/repository/upload/',
            paramName: "myFile",
            maxFiles: 1,
            addRemoveLinks: true,
            headers:
            {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },

            success: function(file, response)
            {
                if(response.response === "ok")
                {
                    th.archivo = response.filename;
                }
                else
                {
                    toastr.error(response.message);
                }
            }
        });
        $('[data-toggle="tooltip"]').tooltip();
        $('#datatable-existencias').on('draw.dt', function()
        {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $('#datatable-existencias').on("click", ".editar-existencia", function()
        {
            let existencia = $(this)[0];
            let id = $(existencia).attr("key");
            th.show_modal_existencia('editar', id);
        });
        $('a[data-toggle="tab"][href="#existencias"]').on('shown.bs.tab', function(e)
        {
            $('#datatable-existencias').DataTable().columns.adjust().responsive.recalc();
        });
        $("#clevercloud-loading").hide();
        $("#datatable-alumnos-inscritos").on("click", ".eliminar-alumno", function()
        {

            let usuario = $(this)[0];
            let id_pago = $(usuario).attr("key");
            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "El alumno se archivará del curso",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    th.eliminar_usuario(id_pago);
                }
            });
        });
        await this.get_manual();
        await this.tab_datos_generales();
        await this.obtener_blogs();
    },

    methods:
    {
        obtener_numero: function(_valor)
        {
            if(_valor === undefined || _valor === null || _valor === "")
            {
                return null;
            }
            let texto = _valor.toString().replace(/[^0-9.,]/g, "");
            texto = texto.replace(/,/g, "");
            let numero = parseFloat(texto);
            if(isNaN(numero))
            {
                return null;
            }
            return numero;
        },

        formatear_precio: function(_valor)
        {
            let numero = this.obtener_numero(_valor);
            if(numero === null)
            {
                return "0.00";
            }
            return numero.toLocaleString('es-MX',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        crear_permalink()
        {
            let nombre = this.curso.NOMBRE;
            this.curso.PERMALINK = nombre.replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi, '')
        },

        tabla_archivos: async function(_id, _opc)
        {
            this.id_archivo = _id;
            let th = this;
            if(_opc == undefined && this.table)
            {
                this.table.clear();
                this.table.destroy();
            }
            axios

                .get(GLOBAL_APISERVER + '/private/cursos/archivos/no_borrados/?id=' + _id)
                .then(response =>
                {
                    if(response.response === "error") return toastr.error("Algo salio mal");
                    recursos = response.data.data;
                    recursos == undefined ? this.vistaNuevoArchivos = false : this.vistaNuevoArchivos = true;
                    this.table = $('#datatable-archivos').DataTable(
                    {
                        dom: ' <"d-flex justify-content-between"fl>rt<"d-flex justify-content-between"ip>',
                        responsive: true,
                        data: recursos,
                        columns: [
                        {
                            data: 'NOMBRE'
                        },
                        {
                            data: 'DESCRIPCION'
                        },
                        {
                            data: 'LINK'
                        },
                        {
                            data: 'ID'
                        }],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                            [3, "DESC"]
                        ],
                        language:
                        {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron recursos",
                            infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                            infoPostFix: "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords: "No se encontraron recursos",
                            emptyTable: "No se encontraron recursos",
                            aria:
                            {
                                sortAscending: ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },

                        columnDefs: [
                        {
                            targets: 3,
                            orderable: false,
                            render: function(data, type, full, meta)
                            {
                                return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 nuevo-documento" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar recurso">
                            <i class="fas fa-edit"></i>
                            </a>
                            </a>
                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-archivo"
                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar archivo">
                            <i class="fas fa-trash"></i>
                            </a>
                            `;
                            },
                        }]
                    });
                    $("#datatable-archivos_filter,label:first, input:first").css("width", "150px");
                })
                .catch(function(error)
                {
                    console.log(error);
                })
        },

        async get_manual()
        {
            try
            {
                const response = await axios.get(GLOBAL_APISERVER + '/private/cursos/curso-manual/?id=' + this.id_curso);
                this.manual = response.data.data;
                this.archivomanual = this.manual[0].MANUAL_PDF;
                this.nombremanual = this.manual[0].NAME_MANUAL_PDF;
            }
            catch (error)
            {
                console.error(error);
            }
        },

        guardar_recurso: function()
        {
            if(this.opcion_guardado == "insertar")
            {
                this.insertar_recurso();
            }
            else if(this.opcion_guardado == "editar")
            {
                this.editar_recurso();
            }
            else if(this.opcion_guardado == "manual")
            {
                this.insertar_manual();
            }
        },

        insertar_recurso: function()
        {
            let th = this;
            let post_data = {
                ID_MODULO: this.id_modulo,
                NOMBRE: this.nombre,
                DESCRIPCION: this.descripcion,
                ARCHIVO: this.archivo
            }
            axios.post(GLOBAL_APISERVER + '/private/cursos/archivos/', post_data).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Recurso insertado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                location.reload();
                                th.actualiza_tabla();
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

        insertar_manual: function()
        {
            th = this;
            let put_data = {
                ID: this.id_curso,
                MANUAL_PDF: this.archivo,
                NAME_MANUAL_PDF: this.nombre
            }
            if(put_data.MANUAL_PDF)
            {
                axios.put(GLOBAL_APISERVER + '/private/cursos/agregar-manual/', put_data).then(function(response)
                    {
                        if(response.data.response === "success")
                        {
                            $("#imagen").css(
                            {
                                'background-image': ''
                            });
                            Swal.fire(
                            {
                                title: "¡Excelente!",
                                text: "Manual Insertado",
                                icon: "success",
                                confirmButtonText: "Ok"
                            }).then(result =>
                            {
                                if(result.isConfirmed)
                                {
                                    location.reload();
                                }
                                else
                                {
                                    location.reload();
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
                        console.log("error", error);
                    });
            }
            else
            {
                toastr.error("Debe adjuntar un archivo");
            }
        },

        guardar_manual: function()
        {
            th = this;
            let put_data = {
                ID: this.id_curso,
                MANUAL_PDF: this.archivo,
                NAME_MANUAL_PDF: this.nombremanual
            };
            if(put_data.MANUAL_PDF)
            {
                axios.put(GLOBAL_APISERVER + '/private/cursos/agregar-manual/', put_data).then(function(response)
                    {
                        if(response.data.response === "success")
                        {
                            $("#imagen").css(
                            {
                                'background-image': ''
                            });
                            Swal.fire(
                            {
                                title: "¡Excelente!",
                                text: "Manual Modificado",
                                icon: "success",
                                confirmButtonText: "Ok"
                            }).then(result =>
                            {
                                if(result.isConfirmed)
                                {
                                    location.reload();
                                }
                                else
                                {
                                    location.reload();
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
                        console.log("error", error);
                    });
            }
            else
            {
                toastr.error("Debe adjuntar un archivo");
            }
        },

        actualiza_tabla: async function()
        {
            $("#modal-nuevo-documento").modal("hide");
            this.table.destroy();
            this.tabla_archivos(this.id_archivo, true);
        },

        limpiar_campos: function()
        {
            this.nombre = "";
            this.descripcion = "";
            this.link = "";
            this.archivo = null;
            this.clase_info = [];
            $("#modal-upload-video-clase").modal("hide");
            $("#modal-upload-documento-clase").modal("hide");
            $("#modal-upload-youtube-clase").modal("hide");
        },

        editar_recurso: function()
        {
            let put_data = {
                ID: this.id_recurso,
                NOMBRE: this.nombre,
                DESCRIPCION: this.descripcion,
                ARCHIVO: this.archivo,
                LINK: this.link
            }

            let th = this;
            axios.put(GLOBAL_APISERVER + '/private/cursos/recurso/', put_data).then(function(response)
                {

                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Recurso actualizado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            location.reload();
                            th.actualiza_tabla();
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

        obtener_recurso: function()
        {
            axios.get(GLOBAL_APISERVER + '/private/cursos/archivo/detalle/?id=' + this.id_recurso)
                .then(response =>
                {

                    this.nombre = response.data.data.NOMBRE;
                    this.descripcion = response.data.data.DESCRIPCION;
                    this.archivo = response.data.data.ARCHIVO;
                    this.link = response.data.data.LINK;
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        obtener_modulos: function()
        {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/cursos/modulos/no_borrados/?&id=' + this.id_curso)
                .then(response =>
                {

                    if(response.data.data != null)
                    {
                        this.modulos = response.data.data;
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        obtener_modulo: function(_id)
        {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/cursos/modulo/?&id=' + _id)
                .then(response =>
                {

                    if(response.data.response == "success")
                    {
                        this.modulo = response.data.data;
                        this.clases = this.modulo.CLASES;
                        if(this.clases.length == 0)
                        {
                            this.clases = [
                            {
                                NOMBRE: "",
                                CATEGORIA: "",
                                TIEMPO_HORAS: 0,
                                TIEMPO_MINUTOS: 0,
                                TIEMPO_SEGUNDOS: 0,
                                PUNTOS: null
                            }]
                        }
                        else
                        {
                            this.clases.forEach(clase =>
                            {
                                if(clase.TIEMPO_VISUALIZACION !== undefined && clase.TIEMPO_VISUALIZACION !== null)
                                {
                                    let tiempo = this.convertir_segundos_a_tiempo(clase.TIEMPO_VISUALIZACION);
                                    clase.TIEMPO_HORAS = tiempo.TIEMPO_HORAS;
                                    clase.TIEMPO_MINUTOS = tiempo.TIEMPO_MINUTOS;
                                    clase.TIEMPO_SEGUNDOS = tiempo.TIEMPO_SEGUNDOS;
                                }
                                else
                                {
                                    clase.TIEMPO_HORAS = 0;
                                    clase.TIEMPO_MINUTOS = 0;
                                    clase.TIEMPO_SEGUNDOS = 0;
                                }
                                if(clase.PUNTOS === undefined || clase.PUNTOS === null)
                                {
                                    clase.PUNTOS = null;
                                }
                            });
                        }
                    }
                    else
                    {
                        this.modulo = [];
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        guardar_curso: async function()
        {
            let th = this;
            if(this.creditos < 0) return toastr.error("Escribe la cantidad de créditos del curso con nÚmeros POSITIVOS");
            let descuento = this.curso.PORCENTAJE_DESCUENTO;
            if(descuento === "" || descuento === null || isNaN(descuento))
            {
                descuento = 0;
            }
            descuento = parseFloat(descuento);
            if(descuento < 0 || descuento > 100)
            {
                return toastr.error("El descuento debe estar entre 0 y 100.");
            }
            this.curso.PORCENTAJE_DESCUENTO = descuento;
            await this.subir_imagen();
            await this.insertar_modulo();
            let post_data = {
                IMAGEN: this.imagen,
                NOMBRE: this.curso.NOMBRE,
                RESUMEN: this.curso.RESUMEN,
                COSTO: this.curso.COSTO,
                COSTO_ALTERNATIVO: this.curso.COSTO_ALTERNATIVO,
                PORCENTAJE_DESCUENTO: descuento,
                VALIDO_CERTIFICACION: this.curso.VALIDO_CERTIFICACION ? 1 : 0,
                DURACION: this.curso.DURACION,
                DESCRIPCION: this.curso.EDITOR_DESCRICION.getData() !== "" ? this.curso.EDITOR_DESCRICION.getData() : null,
                PERMALINK: this.curso.PERMALINK,
                ETIQUETAS: th.curso.ETIQUETAS.value.map(function(elem)
                {
                    return elem.value;
                }).join(","),

                PARA_QUIEN: this.curso.PARA_QUIEN.getData() !== "" ? this.curso.PARA_QUIEN.getData() : null,
                PORQUE_TOMARLO: this.curso.PORQUE_TOMARLO.getData() !== "" ? this.curso.PORQUE_TOMARLO.getData() : null,
                QUE_APRENDERAS: this.curso.QUE_APRENDERAS.getData() !== "" ? this.curso.QUE_APRENDERAS.getData() : null,
                REQUISITOS: this.curso.REQUISITOS.getData() !== "" ? this.curso.REQUISITOS.getData() : null,
                CREDITOS: this.creditos,
                EVIDENCIAS: this.curso.EVIDENCIAS ? 1 : 0,
            }

            await axios.post(GLOBAL_APISERVER + '/private/cursos/curso/', post_data).then(function(response)
                {

                    if(response.data.response == "success")
                    {
                        Swal.fire("¡Excelente!", "Curso Guardado", "success");
                        $("#imagen").css(
                        {
                            'background-image': ''
                        });
                        window.location = "./?view=cursos-editar&menu=cursos-editar&id_curso=" + response.data.id;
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

        subir_imagen: function()
        {
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0)
            {

                return;
            }
            let imagen_curso = document.querySelector('[name="imagen"]').files;
            if(imagen_curso.length > 0)
            {
                formData.append('myFile', imagen_curso[0]);
            }
            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, { headers: { 'Content-Type': 'multipart/form-data' } }).then(function(response)
                {
                    if(response.data.response === "ok")
                    {
                        th.imagen = response.data.filename;

                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        obtener_curso: function()
        {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/cursos/curso/?&id=' + this.id_curso)
                .then(response =>
                {
                    let data = response.data.data;
                    this.curso.EDITOR_DESCRICION.setData(data.DESCRIPCION);
                    this.imagen = data.IMAGEN;
                    if(this.imagen !== null)
                    {
                        $("#imagen").css(
                        {
                            'background-image': ``
                        });
                        $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)
                            .css("background-position", `center`);
                    }
                    console.log(response.data.data)
                    this.curso.NOMBRE = data.NOMBRE;
                    this.curso.RESUMEN = data.RESUMEN;
                    this.curso.IMAGEN = data.IMAGEN;
                    this.curso.DURACION = data.DURACION;
                    this.curso.COSTO = data.COSTO;
                    this.curso.COSTO_ALTERNATIVO = data.COSTO_ALTERNATIVO;
                    this.curso.PORCENTAJE_DESCUENTO = data.PORCENTAJE_DESCUENTO !== null ? parseFloat(data.PORCENTAJE_DESCUENTO) : 0;
                    this.curso.VALIDO_CERTIFICACION = parseInt(data.VALIDO_CERTIFICACION) ? true : false;
                    this.curso.PERMALINK = data.PERMALINK;
                    if(data.ETIQUETAS !== null)
                    {
                        this.curso.ETIQUETAS.addTags(data.ETIQUETAS.split(","));
                    }
                    if(data.QUE_APRENDERAS !== null)
                    {
                        this.curso.QUE_APRENDERAS.setData(data.QUE_APRENDERAS);
                    }
                    if(data.PARA_QUIEN !== null)
                    {
                        this.curso.PARA_QUIEN.setData(data.PARA_QUIEN);
                    }
                    if(data.PORQUE_TOMARLO !== null)
                    {
                        this.curso.PORQUE_TOMARLO.setData(data.PORQUE_TOMARLO);
                    }
                    if(data.REQUISITOS !== null)
                    {
                        this.curso.REQUISITOS.setData(data.REQUISITOS);
                    }
                    this.creditos = data.CREDITOS;
                    this.curso.EVIDENCIAS = parseInt(data.EVIDENCIAS) ? true : false;
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        editar_curso: async function(_op)
        {
            if(this.creditos < 0) return toastr.error("Escribe la cantidad de créditos del curso con nÚmeros POSITIVOS");
            let descuento = this.curso.PORCENTAJE_DESCUENTO;
            if(descuento === "" || descuento === null || isNaN(descuento))
            {
                descuento = 0;
            }
            descuento = parseFloat(descuento);
            if(descuento < 0 || descuento > 100)
            {
                return toastr.error("El descuento debe estar entre 0 y 100.");
            }
            this.curso.PORCENTAJE_DESCUENTO = descuento;
            if(this.modulos && this.modulos.length > 0)
            {
                await this.gestionarModulos();
            }
            if(this.id_modulo !== null && this.id_modulo !== undefined)
            {
                await this.editar_modulo();
            }
            if(_op == "true")
            {
                this.guardar_mensaje = true;
            }
            else
            {
                this.guardar_mensaje = false;
            }
            let th = this;
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0)
            {
                this.imagen = null;
            }
            else
            {
                await this.subir_imagen();
            }
            let put_data = {
                ID: this.id_curso,
                IMAGEN: this.imagen,
                NOMBRE: this.curso.NOMBRE,
                COSTO: this.curso.COSTO,
                COSTO_ALTERNATIVO: this.curso.COSTO_ALTERNATIVO,
                PORCENTAJE_DESCUENTO: descuento,
                VALIDO_CERTIFICACION: this.curso.VALIDO_CERTIFICACION ? 1 : 0,
                RESUMEN: this.curso.RESUMEN,
                DURACION: this.curso.DURACION,
                DESCRIPCION: this.curso.EDITOR_DESCRICION.getData() !== "" ? this.curso.EDITOR_DESCRICION.getData() : null,
                PERMALINK: this.curso.PERMALINK,
                ETIQUETAS: th.curso.ETIQUETAS.value.map(function(elem)
                {
                    return elem.value;
                }).join(","),

                PARA_QUIEN: this.curso.PARA_QUIEN.getData() !== "" ? this.curso.PARA_QUIEN.getData() : null,
                PORQUE_TOMARLO: this.curso.PORQUE_TOMARLO.getData() !== "" ? this.curso.PORQUE_TOMARLO.getData() : null,
                QUE_APRENDERAS: this.curso.QUE_APRENDERAS.getData() !== "" ? this.curso.QUE_APRENDERAS.getData() : null,
                REQUISITOS: this.curso.REQUISITOS.getData() !== "" ? this.curso.REQUISITOS.getData() : null,
                CREDITOS: this.creditos,
                EVIDENCIAS: this.curso.EVIDENCIAS ? 1 : 0,
            }

            await axios.put(GLOBAL_APISERVER + '/private/cursos/curso/', put_data).then(function(response)
                {

                    if(response.data.response === "success")
                    {
                        if(th.guardar_mensaje == true)
                        {
                            $("#imagen").css(
                            {
                                'background-image': ''
                            });
                            Swal.fire(
                            {
                                title: "¡Excelente!",
                                text: "Curso Actualizado",
                                icon: "success",
                                confirmButtonText: "Ok"
                            }).then(result =>
                            {
                                if(result.isConfirmed)
                                {
                                    location.reload();
                                }
                                else
                                {
                                    location.reload();
                                }
                            })
                        }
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

        tab_clases: function(_op, _id)
        {
            console.log(_op, _id);
            this.gestionarModulos();
            this.modulo = {};
            this.id_modulo = null;
            this.clases = [
            {
                NOMBRE: "",
                TIEMPO_HORAS: 0,
                TIEMPO_MINUTOS: 0,
                TIEMPO_SEGUNDOS: 0,
                PUNTOS: null
            }];
            this.id_modulo = null;
            $('#clases').tab('show')
            $("#modulos").hide();
            $("#clases").show();
            if(_op == "insertar")
            {
                this.opcion = "insertar";
            }
            else
            {
                this.opcion = "editar";
                this.id_modulo = _id;
                this.obtener_modulo(_id);
            }
        },

        tab_archivos: function(_id)
        {
            this.id_modulo = null;
            this.id_modulo = _id;
            $('#archivos').tab('show')
            $("#modulos").hide();
            $("#archivos").show();
            this.tabla_archivos(_id);
        },

        guardar_modulo: async function()
        {
            if(this.opcion == "editar")
            {
                await this.editar_modulo();
            }
            else
            {
                await this.insertar_modulo();
            }
        },

        gestionarModulos: async function()
        {
            if(!this.modulos || this.modulos.length === 0)
            {
                return;
            }
            if(this.modulos_eliminados.length > 0)
            {
                await this.eliminarmodulosDB();
            }
            this.modulos.forEach(async (modulo, idx) =>
            {
                modulo.ORDEN = idx + 1;
                await this.modificarOrden(modulo);
            })
        },

        modificarOrden: async function(modulo)
        {
            if(!modulo.ID || modulo.ID === null || modulo.ID === undefined)
            {
                return;
            }
            let put_data = {
                ID: modulo.ID,
                ORDEN: modulo.ORDEN
            }

            await axios.put(GLOBAL_APISERVER + '/private/cursos/modulo_orden/', put_data).then(function(response) {})
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        validar_clase: function(clase)
        {
            if(clase.PUNTOS !== null && clase.PUNTOS !== undefined && parseInt(clase.PUNTOS) < 0)
            {
                toastr.error("Los puntos no pueden ser negativos");
                return false;
            }
            if(clase.TIEMPO_HORAS !== null && clase.TIEMPO_HORAS !== undefined && parseInt(clase.TIEMPO_HORAS) < 0)
            {
                toastr.error("Las horas no pueden ser negativas");
                return false;
            }
            if(clase.TIEMPO_MINUTOS !== null && clase.TIEMPO_MINUTOS !== undefined && parseInt(clase.TIEMPO_MINUTOS) < 0)
            {
                toastr.error("Los minutos no pueden ser negativos");
                return false;
            }
            if(clase.TIEMPO_SEGUNDOS !== null && clase.TIEMPO_SEGUNDOS !== undefined && parseInt(clase.TIEMPO_SEGUNDOS) < 0)
            {
                toastr.error("Los segundos no pueden ser negativos");
                return false;
            }
            return true;
        },

        gestionarClases: async function()
        {
            if(!this.id_modulo || this.id_modulo === null || this.id_modulo === undefined)
            {
                return;
            }
            if(this.clases_eliminados.length > 0)
            {
                await this.eliminarClasesDB();
            }
            let clases_eliminados_ids = this.clases_eliminados.map(c => c.ID).filter(id => id !== null && id !== undefined);
            for(let idx = 0; idx < this.clases.length; idx++)
            {
                let clase = this.clases[idx];
                if(clases_eliminados_ids.includes(clase.ID))
                {
                    continue;
                }
                if(!this.validar_clase(clase))
                {
                    return false;
                }
                clase.ORDEN = idx + 1;
                if(clase.ID)
                {
                    await this.modificarClase(clase);
                }
                else
                {
                    await this.insertarClase(clase);
                }
            }
            return true;
        },

        modificarClase: async function(clase)
        {
            if(!clase.ID || clase.ID === null || clase.ID === undefined)
            {
                return;
            }
            if(!this.validar_clase(clase))
            {
                return false;
            }
            let tiempo_segundos = this.convertir_tiempo_a_segundos(clase);
            let put_data = {
                ID: clase.ID,
                NOMBRE: clase.NOMBRE,
                INSTRUCCIONES: clase.INSTRUCCIONES,
                CATEGORIA: clase.CATEGORIA,
                TAREA: clase.TAREA,
                LINK: clase.LINK,
                ORDEN: clase.ORDEN,
                TIEMPO_VISUALIZACION: tiempo_segundos,
                PUNTOS: clase.PUNTOS !== null && clase.PUNTOS !== undefined ? parseInt(clase.PUNTOS) : null
            }

            await axios.put(GLOBAL_APISERVER + '/private/cursos/clase/', put_data).then(function(response)
                {

                })
                .catch(function(error)
                {
                    if(error.response && error.response.data && error.response.data.message)
                    {
                        let error_message = error.response.data.message.toLowerCase();
                        if(error_message.includes("no existe una clase") || error_message.includes("registro no encontrado"))
                        {
                            return;
                        }
                    }
                });
        },

        insertarClase: async function(clase)
        {
            if(!this.id_modulo || this.id_modulo === null || this.id_modulo === undefined)
            {
                return;
            }
            if(!this.validar_clase(clase))
            {
                return false;
            }
            let tiempo_segundos = this.convertir_tiempo_a_segundos(clase);
            let post_data = {
                ID_MODULO: this.id_modulo,
                NOMBRE: clase.NOMBRE,
                INSTRUCCIONES: clase.INSTRUCCIONES,
                CATEGORIA: clase.CATEGORIA,
                TAREA: clase.TAREA,
                LINK: clase.LINK,
                ORDEN: clase.ORDEN,
                TIEMPO_VISUALIZACION: tiempo_segundos,
                PUNTOS: clase.PUNTOS !== null && clase.PUNTOS !== undefined ? parseInt(clase.PUNTOS) : null
            }
            await axios.post(GLOBAL_APISERVER + '/private/cursos/clase/', post_data).then(function(response)
                {

                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        eliminarClasesDB: async function()
        {
            this.clases_eliminados.forEach(async (clase) =>
            {
                await axios.delete(`${GLOBAL_APISERVER}/private/cursos/clase/?clase_id=${clase.ID}`);
            });
        },

        eliminarmodulosDB: async function()
        {
            this.modulos_eliminados.forEach(async (modulo) =>
            {
                await axios.delete(`${GLOBAL_APISERVER}/private/cursos/modulo/?modulo_id=${modulo.ID}`);
            });
        },

        insertar_modulo: async function()
        {
            let th = this;
            let orden = this.modulos.length + 1;
            let post_data = {
                ID_CURSO: this.id_curso,
                NOMBRE: this.modulo.NOMBRE,
                TAREA: this.modulo.TAREA,
                DESCRIPCION: this.modulo.DESCRIPCION,
                ORDEN: orden
            }

            await axios.post(GLOBAL_APISERVER + '/private/cursos/modulo/', post_data).then(async function(response)
                {

                    if(response.data.response == "success")
                    {
                        th.id_modulo = response.data.id;
                        let clases_validadas = await th.gestionarClases();
                        if(clases_validadas !== false)
                        {
                            Swal.fire(
                            {
                                title: '¡Excelente!',
                                text: "Modulo insertado",
                                icon: 'success',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'Ok'
                            }).then((result) =>
                            {
                                th.tab_modulo();
                                th.obtener_modulos();
                            })
                        }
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

        editar_modulo: async function()
        {
            if(!this.id_modulo || this.id_modulo === null || this.id_modulo === undefined)
            {
                return;
            }
            let th = this;
            let put_data = {
                ID: this.id_modulo,
                NOMBRE: this.modulo.NOMBRE,
                TAREA: this.modulo.TAREA,
                DESCRIPCION: this.modulo.DESCRIPCION,
            }

            await axios.put(GLOBAL_APISERVER + '/private/cursos/modulo/', put_data).then(async function(response)
                {
                    if(th.id_modulo !== null && th.id_modulo !== undefined && th.clases && th.clases.length > 0)
                    {
                        let clases_validadas = await th.gestionarClases();
                        if(clases_validadas === false)
                        {
                            return;
                        }
                    }

                    if(response.data.response == "success")
                    {
                        Swal.fire(
                        {
                            title: '¡Excelente!',
                            text: "Modulo modificado",
                            icon: 'success',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Ok'
                        }).then((result) =>
                        {
                            th.tab_modulo();

                            th.obtener_modulos();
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

        tab_modulo: function()
        {
            $("#modulos").show();
            $("#clases").hide();
            $("#datos_generales").hide();
            $("#archivos").hide();
            $("#alumnos-inscritos").hide();
        },

        tab_datos_generales: function()
        {
            $("#datos_generales").show();
            $("#alumnos-inscritos").hide();
            $("#modulos").hide();
            $("#clases").hide();
            $("#archivos").hide();
        },

        tab_alumnos_inscritos: function()
        {
            $("#alumnos-inscritos").show();
            $("#datos_generales").hide();
            $("#modulos").hide();
            $("#clases").hide();
            $("#archivos").hide();
        },

        show_modal_nuevo_documento: function(_op, _id)
        {
            this.limpiar_campos();
            if(_op == "insertar")
            {
                this.icono_a_editar = {};
                $("#modal-nuevo-documento-label").html("Agregar recurso");
            }
            else if(_op == "editar")
            {
                $("#modal-nuevo-documento-label").html("Editar recurso");
                this.obtener_recurso();
            }
            else if(_op == "editar-manual")
            {
                $("#modal-nuevo-documento-label").html("Editar manual");
                this.archivo = this.archivomanual;
            }
            else if(_op == "manual")
            {
                this.icono_a_editar = {};
                $("#modal-nuevo-documento-label").html("Agregar manual");
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-documento").modal("show");
        },

        down_array: function(idx)
        {
            this.clases.splice(idx, 0, this.clases.splice(idx + 1, 1)[0]);
        },

        up_array: function(idx)
        {
            this.clases.splice(idx, 0, this.clases.splice(idx - 1, 1)[0]);
        },

        down: function(idx)
        {
            this.modulos.splice(idx, 0, this.modulos.splice(idx + 1, 1)[0]);
        },

        up: function(idx)
        {
            this.modulos.splice(idx, 0, this.modulos.splice(idx - 1, 1)[0]);
        },

        eliminarClase: function(clase, idx)
        {
            if(clase.ID == null)
            {
                this.clases.splice(idx, 1);
            }
            else
            {
                this.clases_eliminados.push(clase);
                this.clases.splice(idx, 1);
            }
        },

        eliminarModulo: async function(modulo, idx)
        {
            let th = this;
            Swal.fire(
            {
                title: "¿Estás seguro de eliminarlo?",
                text: "El módulo y todas sus clases serán archivados",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "#2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    await axios.delete(`${GLOBAL_APISERVER}/private/cursos/modulo/?modulo_id=${modulo.ID}`)
                        .then(function(response)
                        {
                            if(response.data.response === "success")
                            {
                                Swal.fire(
                                {
                                    title: "¡Excelente!",
                                    text: "Módulo eliminado correctamente",
                                    icon: "success",
                                    confirmButtonText: "Ok"
                                }).then((result) =>
                                {
                                    th.obtener_modulos();
                                });
                            }
                            else
                            {
                                toastr.error(response.data.message || "Error al eliminar el módulo");
                            }
                        })
                        .catch(function(error)
                        {
                            if(error.response && error.response.data && error.response.data.message)
                            {
                                toastr.error(error.response.data.message);
                            }
                            else
                            {
                                toastr.error("Error al eliminar el módulo");
                            }
                        });
                }
            });
        },

        convertir_tiempo_a_segundos: function(clase)
        {
            let horas = clase.TIEMPO_HORAS || 0;
            let minutos = clase.TIEMPO_MINUTOS || 0;
            let segundos = clase.TIEMPO_SEGUNDOS || 0;
            return (horas * 3600) + (minutos * 60) + segundos;
        },

        convertir_segundos_a_tiempo: function(segundos)
        {
            if(!segundos || segundos === 0)
            {
                return {
                    TIEMPO_HORAS: 0,
                    TIEMPO_MINUTOS: 0,
                    TIEMPO_SEGUNDOS: 0
                };
            }
            let horas = Math.floor(segundos / 3600);
            let minutos = Math.floor((segundos % 3600) / 60);
            let seg = segundos % 60;
            return {
                TIEMPO_HORAS: horas,
                TIEMPO_MINUTOS: minutos,
                TIEMPO_SEGUNDOS: seg
            };
        },

        agregarClase: function()
        {
            this.clases.push(
            {
                NOMBRE: "",
                CATEGORIA: "",
                TIEMPO_HORAS: 0,
                TIEMPO_MINUTOS: 0,
                TIEMPO_SEGUNDOS: 0,
                PUNTOS: null
            }, )
        },

        obtener_alumnos_inscritos: async function()
        {
            try
            {
                let params = {
                    curso: this.id_curso
                };
                let response = await axios.get(`${GLOBAL_APISERVER}/private/cursos/curso/alumnos_inscritos/`, { params });
                let
                {
                    data: alumnos_inscritos = []
                } = response.data;
                this.alumnos_inscritos = alumnos_inscritos;
                console.log(this.alumnos_inscritos);
                this.alumnos_inscritos.forEach(alumno =>
                {
                    if(alumno.CUPON !== null && alumno.CUPON != "")
                    {
                        let cuponJSON = JSON.parse(alumno.CUPON);

                        alumno.CUPON = cuponJSON;
                    }
                    else
                    {
                        alumno.CUPON = {
                            CUPON: "-",
                            TIPO: "-",
                            VALOR: 0
                        };
                    }
                    if(alumno.LUGAR_INSCRIPCION == "")
                    {
                        alumno.LUGAR_INSCRIPCION = "-";
                    }
                });
                await this.crear_tabla_alumnos_inscritos();
            }
            catch (error)
            {
                console.log(error);
            }
        },

        crear_tabla_alumnos_inscritos: function()
        {
            let th = this;
            this.table_alumnos_inscritos = $('#datatable-alumnos-inscritos').DataTable(
            {
                dom: ' <"d-flex justify-content-between"fl>rt<"d-flex justify-content-between"ip>',
                responsive: true,
                data: this.alumnos_inscritos,
                columns: [
                {
                    data: 'NOMBRE'
                },
                {
                    data: 'TELEFONO'
                },
                {
                    data: 'EMAIL'
                },
                {
                    data: 'STATUS'
                },
                {
                    data: 'TIPO_DE_PAGO'
                },
                {
                    data: 'CUPON.CUPON'
                },
                {
                    data: 'CUPON.VALOR'
                },
                {
                    data: 'TOTAL'
                },
                {
                    data: 'ID_PAGO'
                },
                {
                    data: 'LUGAR_INSCRIPCION'
                },
                {
                    data: 'FECHA_ACTUALIZACION',
                    className: "dt-center",
                    render: function(data, type, row, meta)
                    {
                        return moment(data).format('MM/DD/YYYY HH:mm:ss');
                    }
                },
                {
                    data: 'ID',
                    width: "5%"
                }, ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                pageLength: 50,
                language:
                {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron recursos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron recursos",
                    emptyTable: "No se encontraron recursos",
                    aria:
                    {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },

                columnDefs: [
                {
                    targets: -1,
                    orderable: false,
                    render: function(data, type, full, meta)
                    {
                        return `
                                <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-alumno"
                                key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar alumno">
                                <i class="fas fa-trash"></i>
                                </a>`;
                    }
                }]
            });
            $('#export_excel').on('click', function(e)
            {
                e.preventDefault();
                th.table_alumnos_inscritos.button(2).trigger();
            });
            this.datos_completos = this.table_alumnos_inscritos.data();
        },

        limpiar_dropzone_video: function()
        {
            this.video_clase = null;
            this.dropzone_video.removeAllFiles(true);
        },

        eliminar_archivo: async function(id)
        {
            let th = this;
            let put_data = {
                ID: id,
                ARCHIVADO: 1
            }
            await axios.put(GLOBAL_APISERVER + '/private/cursos/archivos/eliminar/', put_data).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Archivo eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) =>
                        {
                            if(result.isConfirmed)
                                location.reload();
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

        show_modal_evidencias: function(id)
        {
            $("#modal-evidencias").modal("show");
            axios.get(GLOBAL_APISERVER + '/public/cursos/obterner_evidencias/?id_clase=' + id).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        if(JSON.stringify(response.data.data) == "[]")
                        {
                            document.getElementById("evidencia").style.display = "block";
                            document.getElementById("subido").style.display = "none";
                        }
                        else
                        {
                            document.getElementById("evidencia").style.display = "none";
                            document.getElementById("subido").style.display = "block";
                            let
                            {
                                data: evidencias = []
                            } = response.data;
                            this.evidencias = evidencias;
                            console.log(this.evidencias.ARCHIVO);
                            this.table_evidencias = $('#datatable-evidencias').DataTable(
                            {
                                destroy: true,
                                dom: '<"d-flex">',
                                responsive: true,
                                data: this.evidencias,
                                columns: [
                                {
                                    data: 'NOMBRE'
                                },
                                {
                                    data: 'FECHA_CREACION'
                                },
                                {
                                    data: 'ARCHIVO',
                                    render: function(data)
                                    {
                                        return `<a class="btn btn-primary mr-2" href="${GLOBAL_PUBLIC_REPO}/${data}" target="_blank"> Visualizar </a>`;
                                    }
                                }],
                                buttons: [
                                    'print',
                                    'copyHtml5',
                                    'excelHtml5',
                                    'csvHtml5',
                                    'pdfHtml5',
                                ],
                                order: [],
                                language:
                                {
                                    processing: "Procesando...",
                                    search: "Buscar",
                                    lengthMenu: "Mostar _MENU_ registros",
                                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                                    infoEmpty: "No se encontraron recursos",
                                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                                    infoPostFix: "",
                                    loadingRecords: "Cargando Registros",
                                    zeroRecords: "No se encontraron recursos",
                                    emptyTable: "No se encontraron recursos",
                                    aria:
                                    {
                                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                                    }
                                },
                            });
                        }
                    }
                    else
                    {}
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        show_modal_borrar_manual: function(id)
        {
            $("#modal-borrar-manual").modal("show");
        },

        borrar_manual: function()
        {
            let th = this;
            let put_data = {
                ID: this.id_curso,
                MANUAL_PDF: null,
                NAME_MANUAL_PDF: null
            };
            console.log("put para borrar manual", put_data);
            axios.put(GLOBAL_APISERVER + '/private/cursos/agregar-manual/', put_data)
                .then(function(response)
                {
                    console.log(response);
                    if(response.data.response === "success")
                    {
                        $("#imagen").css(
                        {
                            'background-image': ''
                        });
                        Swal.fire(
                        {
                            title: "¡Manual borrado!",
                            text: "El manual se ha borrado correctamente.",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                location.reload();
                            }
                            else
                            {
                                location.reload();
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
                    console.log("error", error);
                });
        },

        descargar_evidencia: function()
        {
            console.log("hola:)");
        },

        filtrar()
        {
            this.table_alumnos_inscritos.clear();
            this.table_alumnos_inscritos.rows.add(this.datos_completos);
            let filtro = this.table_alumnos_inscritos.data().filter((item, index) =>
            {
                console.log(this.sel_filtros_status, item.STATUS);

                if(this.sel_filtros_status !== '')
                {
                    if(this.sel_filtros_status == "pagada")
                    {
                        if(item.STATUS !== "pagado" && item.STATUS !== "pagada")
                        {
                            return false;
                        }
                    }
                    else
                    {
                        if(item.STATUS !== this.sel_filtros_status)
                        {
                            return false;
                        }
                    }
                }
                return true;
            });
            this.table_alumnos_inscritos.clear();
            this.table_alumnos_inscritos.rows.add(filtro).draw();

        },

        eliminar_usuario: async function(id)
        {
            let th = this;

            await axios.put(GLOBAL_APISERVER + '/private/cursos/usuarios/eliminar/?id=' + id).then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        th.errors_inputs = [];
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Usuario eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                location.reload();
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

        show_modal_upload_video: function(clase, index, link, info)
        {
            this.clase_index = index;
            this.video_clase = link
            this.clase_info = info;
            this.nombre = info.NOMBRE_DOCUMENTO;
            this.archivo = info.DOCUMENTO;
            this.dropzone_video.removeAllFiles(true);
            $("#modal-upload-video-clase").modal("show");
        },

        subir_video: async function()
        {
            let th = this;
            let post_data = {
                ID_CLASE: this.clase_info.ID,
                ID_MODULO: this.clase_info.ID_MODULO,
                LINK: this.clase_info.LINK,
                ARCHIVO: this.archivo,
                NOMBRE: this.nombre
            }
            console.log(post_data);
            axios.put(GLOBAL_APISERVER + '/private/cursos/video_clase/', post_data).then((response) =>
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Recurso insertado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then((result) =>
                        {
                            if(result.isConfirmed)
                            {
                                this.tab_clases('editar', this.clase_info.ID_MODULO);
                                $("#modal-upload-video-clase").modal("hide");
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
                });
        },

        show_modal_upload_documento: function(clase, index, link, info)
        {
            this.clase_info = info;
            this.nombre = info.NOMBRE_DOCUMENTO;
            this.archivo = info.DOCUMENTO;
            this.dropzone_video.removeAllFiles(true);
            $("#modal-upload-documento-clase-label").html("Agregar documento");
            $("#modal-upload-documento-clase").modal("show");
        },

        insertar_documento_clase: function()
        {
            let th = this;
            let post_data = {
                ID_CLASE: this.clase_info.ID,
                ID_MODULO: this.clase_info.ID_MODULO,
                ARCHIVO: this.archivo,
                NOMBRE: this.nombre
            }
            axios.put(GLOBAL_APISERVER + '/private/cursos/archivo_clase/', post_data)
                .then((response) =>
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Recurso insertado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then((result) =>
                        {
                            if(result.isConfirmed)
                            {
                                this.tab_clases('editar', this.clase_info.ID_MODULO);
                                $("#modal-upload-documento-clase").modal("hide");
                            }
                        });
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch((error) =>
                {
                    console.log(error);
                });
        },

        show_modal_upload_youtube: function(clase, index, link, info)
        {
            this.clase_info = info;
            this.nombre = info.NOMBRE_YOUTUBE;
            this.descripcion = info.YOUTUBE;
            $("#modal-upload-youtube-clase-label").html("Agregar documento");
            $("#modal-upload-youtube-clase").modal("show");
        },

        insertar_youtube_clase: function()
        {
            let th = this;
            let post_data = {
                ID_CLASE: this.clase_info.ID,
                ID_MODULO: this.clase_info.ID_MODULO,
                NOMBRE_YOUTUBE: this.nombre,
                YOUTUBE: this.descripcion
            }
            axios.put(GLOBAL_APISERVER + '/private/cursos/youtube_clase/', post_data)
                .then((response) =>
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Recurso insertado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                this.tab_clases('editar', this.clase_info.ID_MODULO);
                                $("#modal-upload-youtube-clase").modal("hide");
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch((error) =>
                {
                    console.log(error);
                });
        },

        show_modal_upload_blog: function(clase, index, link, info)
        {
            this.clase_info = info;
            this.descripcion = info.ID_BLOG;
            $("#modal-upload-blog-clase-label").html("Agregar blog");
            $("#modal-upload-blog-clase").modal("show");
        },

        insertar_blog_clase: function()
        {
            let th = this;
            let post_data = {
                ID_CLASE: this.clase_info.ID,
                ID_MODULO: this.clase_info.ID_MODULO,
                ID_BLOG: this.descripcion
            }
            axios.put(GLOBAL_APISERVER + '/private/cursos/blog_clase/', post_data)
                .then((response) =>
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire(
                        {
                            title: "¡Excelente!",
                            text: "Recurso insertado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                this.tab_clases('editar', this.clase_info.ID_MODULO);
                                $("#modal-upload-blog-clase").modal("hide");
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch((error) =>
                {
                    console.log(error);
                });
        },

        obtener_blogs: function()
        {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/blog/articulos/')
                .then(response =>
                {

                    if(response.data.data != null)
                    {
                        this.blogs = response.data.data;
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },
    },
});
