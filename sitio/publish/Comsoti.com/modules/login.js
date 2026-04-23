axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#app-solicitar-user',
    data: {
        user: {
            ID_EXTERNO: "1",
            NOMBRE: "",
            RAZON_SOCIAL: "",
            DIRECCION: "",
            EMAIL: "",
            TELEFONO_1: "",
            RFC: ""
        },
        dropzone_pdf: null,
        docPDF: "",
        hola: 'mensaje prueba'
    },
    mounted: function()
    {
        let vuePoint = this;
        this.dropzone_pdf = new Dropzone ("#dropzoneUser",
        {
            url: global_apiserver + "/public/repository/upload/",
            paramName: "myFile",
            maxFiles: 1,
            maxFilesize: 200,
            acceptedFiles: ".pdf",
            addRemoveLinks: true,
            dictRemoveFile: "Eliminar",
            dictCancelUpload: "Cancelar",
            dictUploadCanceled: "Cancelado.",
            headers: {
                'token': global_token
            },
            dictCancelUploadConfirmation: "¿Estás seguro de que deseas cancelar?",
            dictDefaultMessage: "Arrastra tu permiso de COFEPRIS aquí o haz clic para subirlo.",
            dictInvalidFileType: "Solo puedes subir archivos PDF.",
            dictFileTooBig: "El archivo es demasiado grande.",

            success: function (file, response)
            {
                if (response.response === "ok")
                {
                    vuePoint.docPDF = response.filename;
                    file.storedName = response.filename;
                    global_crear_swalfire_sin_accion("¡Archivo subido!", "Tu archivo ha sido subido correctamente.", "success", "Ok");
                }
                else
                {
                    global_crear_swalfire_sin_accion("¡Error!", "Algo salió mal al subir tu archivo.", "error", "Ok");
                    toastr.error('Algo salió mal');
                }
            },

            removedfile: function (file)
            {
                if(vuePoint.docPDF === file.storedName)
                {
                    vuePoint.docPDF = "";
                    console.log('archivo eliminado.');
                }

                if (file.previewElement) {
                    file.previewElement.remove();
                }
            },

            maxfilesexceeded: function (file)
            {
                this.removeFile(file);
                toastr.warning('Solo puedes subir un archivo.');
            }
        });

        const params = new URLSearchParams(window.location.search);
        if (params.get("solicitar_usuario") === "1")
        {
            const modal = document.getElementById('modal-solicitar-usuario');

            modal.classList.add('show');
            modal.style.display = 'block';
            modal.removeAttribute('aria-hidden');
            modal.setAttribute('aria-modal', 'true');
            document.body.classList.add('modal-open');

            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            document.body.appendChild(backdrop);

            const cleanUrl = window.location.origin + window.location.pathname;
            window.history.replaceState({}, document.title, cleanUrl);
        }

        function cerrarModalSolicitarUsuario()
        {
            const modal = document.getElementById('modal-solicitar-usuario');
            const backdrop = document.querySelector('.modal-backdrop');
            modal.classList.remove('show');
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            modal.removeAttribute('aria-modal');
            document.body.classList.remove('modal-open');
            if(backdrop)
            {
                backdrop.remove();
            }
        }

        document.addEventListener('click', function(e)
        {
            if(
                e.target.matches('[data-dismiss="modal"]') ||
                e.target.closest('[data-dismiss="modal"]') ||
                e.target.matches('.modal .close')
            )
            {
                cerrarModalSolicitarUsuario();
            }
        });

        document.addEventListener('keydown', function(e)
        {
            if(e.key === 'Escape')
            {
                cerrarModalSolicitarUsuario();
            }
        });

    },
    methods:
    {
        solicitar_acceso_usuario: async function ()
        {

            if(this.user.NOMBRE == "" || this.user.RAZON_SOCIAL == "" || this.user.EMAIL == "" || this.user.TELEFONO == "" || this.user.RFC == "" || this.user.DIRECCION == "" || this.docPDF == "")
            {
                toastr.error("Debes llenar todos los campos");
                return;
            }

            let send_data = {
                CLIENTE_NUEVO: this.user,
                DOCUMENTO: this.docPDF
            };

            axios.post(global_apiserver + "/public/nodum/solicitar_acceso_user/", send_data).then(function(response)
            {
                if(response.data.response === "success")
                {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Tus datos han sido registrados, pronto nos pondremos en contacto contigo.",
                        icon: "success",
                        confirmButtonText: "Continuar",
                        allowOutsideClick: true,
                    }).then(() =>
                    {
                        document.location.reload(true);
                    });
                }
                else
                {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
                }
            });
        }
    },
});