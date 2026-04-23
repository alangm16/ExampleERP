axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        clases: [],
        video_id: '',
        documentos: [],
        permalink: '',
        nombre: '',
        ARCHIVO: null,
        NOMBRE_ARCHIVO: '',
        evidencia_nombre: '',
        clase: null,
        permite_evidencias: false,
        evidencia_subida: false,
        tareas_subidas: [],
        isUploading: false,
        isSaving: false,
        instrucciones: ''
    },

    mounted: async function()
    {
        let th = this;
        //this.id_usuario=id_usuario;
        await this.obtener_id_web_usuario()
        this.repo = global_public_repo;
        this.instrucciones = typeof instrucciones !== 'undefined' ? instrucciones: '';
        this.actulizar_clase();
        this.obtener_documentos();
        this.obtener_permalink();
        this.obtener_evidencia();
        this.validar_evidencias_permitidas();
        document.querySelector("#myfile").addEventListener("change", (event) =>
        {
            let inputImg = document.querySelector("#myfile").files[0];
            document.querySelector("#imageName").innerText = inputImg.name;
            this.evidencia_nombre = inputImg.name;
        });
    },

    methods:
    {
        obtener_id_web_usuario: async function()
        {
            const resId = await axios.get(global_apiserver + "/public/webinars/usuario_by_email/?email=" + email);
            if(resId.data.response === 'success')
            {
                this.id_usuario = resId.data.data.ID;
            }
        },

        actulizar_clase: async function()
        {
            const res = await axios.get(global_apiserver + "/public/cursos/clase_vista/?id_clase=" + permalink + "&id_usuario=" + this.id_usuario);
        },

        obtener_permalink: async function()
        {
            const res = await axios.get(global_apiserver + "/public/cursos/permalink/?id_modulo=" + modulo);
            this.permalink = res.data.data.PERMALINK;
            this.nombre = res.data.data.NOMBRE;
            this.tarea = res.data.data.TAREA;
        },

        obtener_documentos: async function()
        {
            const doc = await axios.get(global_apiserver + "/public/cursos/documentos/?id_modulo=" + modulo);
            this.documentos = doc.data;
        },

        descargar_pdf(_archivo, _nombre)
        {
            var link = document.createElement('a');
            link.href = global_public_repo + '/' + _archivo;
            link.download = _nombre;
            link.dispatchEvent(new MouseEvent('click'));
        },

        obtener_evidencia: async function()
        {
            await axios.get(global_apiserver + "/public/cursos/obterner_evidencia/?id_clase=" + permalink + "&id_usuario=" + this.id_usuario)
                .then((response) =>
                {
                    if(response.data.response == "success")
                    {
                        this.tareas_subidas = response.data.data.filter(item => item.ARCHIVO !== null);
                        this.evidencia_subida = this.tareas_subidas.length > 0;
                        if(this.evidencia_subida)
                        {
                            document.getElementById("evidencia").style.display = "none";
                            document.getElementById("subido").style.display = "block";
                        }
                        else
                        {
                            document.getElementById("evidencia").style.display = "block";
                            document.getElementById("subido").style.display = "none";
                        }
                    }
                })
        },

        ruta_tarea(fileName)
        {
            let rutaBase = "/demo/clevercloud/repo/public/" + fileName;
            if(window.location.hostname === 'clevercloudapp.com')
            {
                return `https://demo.clevercloudapp.com${rutaBase.replace('/demo/clevercloud', '')}`;
            }
            else if(window.location.hostname === 'demo.clevercloudapp.com')
            {
                return `https://demo.clevercloudapp.com${rutaBase.replace('/demo/clevercloud', '')}`;
            }
            else if(window.location.hostname === 'testing.clevercloudapp.com')
            {
                return `https://demo.clevercloudapp.com${rutaBase.replace('/demo/clevercloud', '')}`;
            }
            else
            {
                return `${window.location.origin}${rutaBase}`;
            }
        },

        icono_tarea(fileName)
        {
            const ext = fileName.split('.').pop().toLowerCase();
            switch(ext)
            {
                case 'pdf':
                    return 'fa fa-file-pdf text-danger';
                case 'doc':
                case 'docx':
                    return 'fa fa-file-word text-primary';
                case 'xls':
                case 'xlsx':
                    return 'fa fa-file-excel text-success';
                case 'ppt':
                case 'pptx':
                    return 'fa fa-file-powerpoint text-warning';
                case 'txt':
                    return 'fa fa-file-alt text-secondary';
                case 'zip':
                case 'rar':
                    return 'fa fa-file-archive text-muted';
                case 'jpg':
                case 'jpeg':
                case 'png':
                case 'gif':
                case 'svg':
                    return 'fa fa-file-image text-info';
                case 'mp3':
                case 'wav':
                    return 'fa fa-file-audio text-success';
                case 'mp4':
                case 'avi':
                case 'mov':
                case 'mkv':
                    return 'fa fa-file-video text-warning';
                case 'js':
                case 'py':
                case 'html':
                case 'css':
                case 'java':
                case 'c':
                case 'cpp':
                case 'php':
                    return 'fa fa-file-code text-primary';
                default:
                    return 'fa fa-file text-secondary';
            }
        },

        async validar_evidencias_permitidas()
        {
            const res = await axios.get(global_apiserver + "/public/cursos/evidencias_permitidas/?clase=" + permalink);
            this.permite_evidencias = parseInt(res.data.data[0].EVIDENCIAS);
        },

         cargarDocumentoEvidencia(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            if (this.isUploading) return;
            this.isUploading = true;

            if
            (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Subiendo archivo...',
                text: 'Por favor espera mientras se carga tu documento.',
                allowOutsideClick: false,
                 allowOutsideClick: false,
                heightAuto: false,
                scrollbarPadding: false,
                didOpen: () => Swal.showLoading()
            });
            }

            const formData = new FormData();
            formData.append('myFile', file);

            axios.post(
            `${global_apiserver}/public/repository/upload/`,
            formData,
            {
                headers: {
                token: (typeof global_token !== 'undefined' ? global_token : ''),
                sesion: (typeof GLOBAL_SESION !== 'undefined' ? GLOBAL_SESION : '')
                }
            }
            )
            .then(({ data }) => {
            if (typeof Swal !== 'undefined') { try { Swal.close(); } catch (e) {} }

            if
            ((data && data.filename) && (data.response === 'ok' || !data.response)) {
                this.ARCHIVO = data.filename;
                this.NOMBRE_ARCHIVO = data.originName || file.name;
                this.evidencia_nombre = this.NOMBRE_ARCHIVO;

                event.target.value = '';
            }
            else
                {
                const msg = (data && data.message) ? data.message : 'Respuesta inválida del servidor.';
                if (typeof Swal !== 'undefined') Swal.fire('¡Error!', msg, 'error');
                }
            })
            .catch((err) => {
            if (typeof Swal !== 'undefined') { try { Swal.close(); } catch (e) {} }
            if (typeof Swal !== 'undefined') Swal.fire('¡Error!', 'Error al subir el archivo', 'error');
            })
            .finally(() => {
            this.isUploading = false;
            });
        },

        guardar_evidencia: async function () {
            if (this.isSaving) return;

            let file = $('#myfile').prop('files')[0];
            // Caso 1: ya esta precargado (ARCHIVO listo) → saltamos upload
            // Caso 2: no hay precarga → necesitamos un file para subirlo
            if
            (!this.ARCHIVO && !file) {
            return Swal.fire({
                icon: 'warning',
                title: 'Archivo no seleccionado',
                text: 'Por favor selecciona un archivo para subir',
                confirmButtonText: 'Aceptar',
                heightAuto: false,
                scrollbarPadding: false
            });
            }

            this.isSaving = true;

            // Si NO hay ARCHIVO (no se precargó), hacemos el upload aquí (el flujo anteriormente puesto aca)
            if
            (!this.ARCHIVO && file) {
                Swal.fire({
                    title: 'Subiendo archivo...',
                    text: 'Por favor espera mientras se sube el archivo.',
                    allowOutsideClick: false,
                    heightAuto: false,
                    scrollbarPadding: false,
                    didOpen: () => { Swal.showLoading(); }
                });

            try
            {
                const formData = new FormData();
                formData.append('myFile', file);
                const res = await axios.post(`${global_apiserver}/public/repository/upload/`, formData);
                this.ARCHIVO = res.data.filename;
                this.NOMBRE_ARCHIVO = file.name;
                this.evidencia_nombre = this.NOMBRE_ARCHIVO;
            }
            catch (error)
            {
                Swal.close();
                this.isSaving = false;
                return Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al subir el archivo. Intenta nuevamente.',
                confirmButtonText: 'Aceptar',
                heightAuto: false,
                scrollbarPadding: false
                });
            } finally
            {
                Swal.close();
            }
            }

            // Guardar la evidencia
            Swal.fire({
            title: 'Guardando entrega...',
            text: 'Por favor espera.',
            allowOutsideClick: false,
            heightAuto: false,
            scrollbarPadding: false,
            didOpen: () => Swal.showLoading()
            });

            try {
                const post_data = {
                ID_USUARIO: this.id_usuario,
                ARCHIVO: this.ARCHIVO,
                NOMBRE_ARCHIVO: this.NOMBRE_ARCHIVO,
                ID_CLASE: permalink
            };

            const respuesta = await axios.post(`${global_apiserver}/public/cursos/evidencia/`, post_data);
            Swal.close();

            if
            (respuesta.data.response === 'success') {
                if
                (window.location.hostname == 'alumnas.foodforlifeinstitute.com') {
                try {
                    const datosUsuario = await axios.get(`${global_apiserver}/public/webinars/get_data_user_by_id/?id=${this.id_usuario}`);
                    const usuario = datosUsuario.data.data[0];
                    const evento = {
                    tipo_evento: "Envio Evidencia",
                    event_time: Math.floor(Date.now() / 1000),
                    nombre: usuario.NOMBRE || "",
                    apellido: usuario.APELLIDO || "",
                    email: usuario.EMAIL || "",
                    telefono: usuario.TELEFONO || "",
                    fecha_nacimiento: usuario.FECHA_NACIMIENTO || "",
                    url_origen: "https://alumnas.foodforlifeinstitute.com",
                    action_source: "Website",
                    };
                    await axios.post(`${global_apiserver}/public/webinars/send_meta_event/`, evento);
                } catch (e) {
                    console.warn('Error al enviar evento Meta:', e);
                }
                }

                Swal.fire({
                icon: 'success',
                title: 'Evidencia guardada',
                text: respuesta.data.message,
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                heightAuto: false,
                scrollbarPadding: false
                }).then(() => {
                window.location.reload();
                });
            }
            else
                {
                const msg = respuesta.data.message || 'Error al guardar la evidencia.';
                Swal.fire({ icon: 'error', title: 'Error', text: msg, heightAuto: false, scrollbarPadding: false });
                }
            } catch (error) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al guardar la evidencia. Intenta nuevamente.',
                    confirmButtonText: 'Aceptar',
                    heightAuto: false,
                    scrollbarPadding: false
                });
                console.error(error);
            } finally {
                this.isSaving = false;
            }
        },

        go_back()
        {
            window.history.back();
        },

        go_home()
        {
            window.location.href = '../';
        },
    }
});
