axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        supervisor: true,
        respuestas: [],
        info_alumno: [],
        info_clase: [],
        comentarios: [],
        comentario: '',
        total_de_paginas: null,
        resultados_por_pagina: 50,
        total_de_resultados: 0,
        pagina_actual: global_pagina,
        global_repo: "",
        id: 0,
        archivo_preview: null,
        tipo_preview: null
    },

    mounted: async function()
    {
        await this.get_info_alumno();
        await this.get_entregas_by_alumno();
        let th = this;
        this.global_repo = GLOBAL_PUBLIC_REPO;
    },

    methods:
    {
        get_entregas_by_alumno: async function()
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/detalles_entrega_alumno_by_clase/?ID_QUIZZ=' + id_clase + '&ID_ALUMNO=' + id_alumno)
            th.respuestas = response.data.data;
            th.info_clase = response.data.clase;
            th.total_de_resultados = response.data.total;
            th.total_de_paginas = Math.ceil(th.total_de_resultados / th.resultados_por_pagina);
            let respuesta = await axios.get(GLOBAL_APISERVER + '/private/elearning/supervisor/?EMAIL=' + email)
            th.supervisor = (respuesta.data.response == 'success') ? true : false
        },

        get_info_alumno: async function()
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/info_general_alumno/?id_alumno=' + id_alumno)
            th.info_alumno = response.data.data;
        },

        alertEntrega: async function()
        {
            Swal.fire(
            {
                title: "¿Aprobar esta entrega?",
                html: "<p class='text-muted'>Estás a punto de aprobar la evidencia del alumno <strong>" + this.info_alumno[0].NOMBRE + "</strong></p><p class='text-muted'>Esta acción cambiará el estado de la entrega a <span class='badge badge-success'>APROBADA</span></p>",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check mr-2"></i>Sí, aprobar',
                cancelButtonText: '<i class="fas fa-times mr-2"></i>Cancelar',
                confirmButtonColor: '#1BC5BD',
                cancelButtonColor: '#E4E6EF',
                reverseButtons: true,
                customClass:
                {
                    confirmButton: 'btn btn-success font-weight-bold',
                    cancelButton: 'btn btn-light-primary font-weight-bold'
                }
            }).then(result =>
            {
                if(result.isConfirmed)
                {
                    this.validarEntrega();
                }
            })
        },

        validarEntrega: async function()
        {
            let response = await axios.post(`${GLOBAL_APISERVER}/private/cursos/entrega_aprobada_by_alumno/?id_alumno=${id_alumno}&id_clase=${id_clase}`);
            if(response.data.response === 'success')
            {
                Swal.fire(
                {
                    icon: 'success',
                    title: '¡Entrega aprobada!',
                    html: 'La evidencia ha sido aprobada exitosamente',
                    confirmButtonText: '<i class="fas fa-check mr-2"></i>Aceptar',
                    customClass:
                    {
                        confirmButton: 'btn btn-success font-weight-bold'
                    }
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.href = "./?view=entregas-buzon-evidencias&menu=entregas-buzon-evidencias";
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: response.data.title,
                    html: response.data.message,
                    confirmButtonText: 'Aceptar'
                });
            }
        },

        alertRechazar: async function()
        {
            Swal.fire(
            {
                title: "¿Rechazar esta entrega?",
                html: "<p class='text-muted'>Estás a punto de rechazar la evidencia del alumno <strong>" + this.info_alumno[0].NOMBRE + "</strong></p><p class='text-warning'><i class='fas fa-exclamation-triangle mr-2'></i>El alumno deberá volver a entregar su evidencia</p>",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-times-circle mr-2"></i>Sí, rechazar',
                cancelButtonText: '<i class="fas fa-arrow-left mr-2"></i>Cancelar',
                confirmButtonColor: '#F64E60',
                cancelButtonColor: '#E4E6EF',
                reverseButtons: true,
                customClass:
                {
                    confirmButton: 'btn btn-danger font-weight-bold',
                    cancelButton: 'btn btn-light-primary font-weight-bold'
                }
            }).then(result =>
            {
                if(result.isConfirmed)
                {
                    this.rechazarEntrega();
                }
            })
        },

        rechazarEntrega: async function()
        {
            let response = await axios.post(`${GLOBAL_APISERVER}/private/cursos/entrega_rechazada_by_alumno/?id_alumno=${id_alumno}&id_clase=${id_clase}`);
            if(response.data.response === 'success')
            {
                Swal.fire(
                {
                    icon: 'info',
                    title: 'Entrega rechazada',
                    html: 'La evidencia ha sido rechazada. El alumno podrá volver a entregarla.',
                    confirmButtonText: '<i class="fas fa-check mr-2"></i>Aceptar',
                    customClass:
                    {
                        confirmButton: 'btn btn-primary font-weight-bold'
                    }
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.reload();
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: response.data.title,
                    html: response.data.message,
                    confirmButtonText: 'Aceptar'
                });
            }
        },

        modalComentario: async function()
        {
            await this.get_comentarios_previos();
            $("#modal-agregar-comentario").modal("show");
        },

        agregarComentario: async function()
        {
            if(!this.comentario || this.comentario.trim() === '')
            {
                toastr.warning('Por favor escribe un comentario antes de enviar');
                return;
            }
            if(this.comentario.trim().length < 10)
            {
                toastr.warning('El comentario debe tener al menos 10 caracteres');
                return;
            }
            if(this.comentario.length > 500)
            {
                toastr.warning('El comentario no puede exceder los 500 caracteres');
                return;
            }
            let send_data = {
                COMENTARIOS: this.comentario.trim(),
                ID_CLASE: id_clase,
                ID_USUARIO: id_alumno
            }
            let response = await axios.post(`${GLOBAL_APISERVER}/private/cursos/comentario_entrega/`, send_data);
            if(response.data.response === 'success')
            {
                $('#modal-agregar-comentario').modal('hide');
                Swal.fire(
                {
                    icon: 'success',
                    title: '¡Comentario enviado!',
                    html: 'Tu retroalimentación ha sido registrada correctamente',
                    confirmButtonText: '<i class="fas fa-check mr-2"></i>Entendido',
                    customClass:
                    {
                        confirmButton: 'btn btn-primary font-weight-bold'
                    }
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.reload();
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: response.data.title,
                    html: response.data.message,
                    confirmButtonText: 'Aceptar'
                });
            }
        },

        get_comentarios_previos: async function()
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + `/private/cursos/comentarios_previos_evidencia/?id_alumno=${id_alumno}&id_clase=${id_clase}`)
            th.comentarios = response.data.data;
        },

        mover_pagina: function(_p)
        {
            var _url = new URL(window.location.href);
            _url.searchParams.set('p', _p);
            window.location.href = _url;
        },

        format_date(_f)
        {
            if(_f)
            {
                return moment(String(_f)).format('DD/MM/YYYY')
            }
        },

        format_date_time(_f)
        {
            if(_f)
            {
                return moment(String(_f)).format('DD/MM/YYYY HH:mm')
            }
        },

        get_extension(filename)
        {
            if(!filename) return '';
            return filename.split('.').pop().toLowerCase();
        },

        get_file_type(filename)
        {
            const ext = this.get_extension(filename);
            const image_exts = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];
            const video_exts = ['mp4', 'webm', 'ogg', 'avi', 'mov'];
            const audio_exts = ['mp3', 'wav', 'ogg', 'aac', 'm4a'];
            const pdf_exts = ['pdf'];
            const excel_exts = ['xls', 'xlsx', 'csv'];
            const word_exts = ['doc', 'docx'];
            const powerpoint_exts = ['ppt', 'pptx'];
            const zip_exts = ['zip', 'rar', '7z', 'tar', 'gz'];
            if(image_exts.includes(ext)) return 'image';
            if(video_exts.includes(ext)) return 'video';
            if(audio_exts.includes(ext)) return 'audio';
            if(pdf_exts.includes(ext)) return 'pdf';
            if(excel_exts.includes(ext)) return 'excel';
            if(word_exts.includes(ext)) return 'word';
            if(powerpoint_exts.includes(ext)) return 'powerpoint';
            if(zip_exts.includes(ext)) return 'zip';
            return 'download';
        },

        get_file_icon(filename)
        {
            const tipo = this.get_file_type(filename);
            const icons = {
                'pdf': 'pdf.svg',
                'excel': 'csv.svg',
                'word': 'doc.svg',
                'powerpoint': 'doc.svg',
                'zip': 'zip.svg',
                'download': 'doc.svg'
            };
            return icons[tipo] || 'doc.svg';
        },

        get_file_label(filename)
        {
            const tipo = this.get_file_type(filename);
            const labels = {
                'excel': 'Ver Excel',
                'word': 'Ver documento',
                'powerpoint': 'Ver presentación',
                'zip': 'Descargar',
                'download': 'Descargar'
            };
            return labels[tipo] || 'Ver archivo';
        },

        preview_file(archivo, tipo)
        {
            this.archivo_preview = archivo;
            this.tipo_preview = tipo;
            $('#modal-preview-archivo').modal('show');
        },

        cerrar_preview()
        {
            $('#modal-preview-archivo').modal('hide');
            // Limpiar las variables para forzar recarga
            setTimeout(() => {
                this.archivo_preview = null;
                this.tipo_preview = null;
            }, 300); // Esperar a que se cierre el modal
        },

        format_date_time(fecha)
        {
            if(!fecha) return '';
            return moment(fecha).format('DD/MM/YYYY HH:mm');
        },
    },
});
