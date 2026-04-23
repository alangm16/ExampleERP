axios.defaults.headers.common['token'] = global_token;


let app = new Vue({

    el: '#vue-content',
    data: {
        nombre: '',
        email: '',
        telefono: '',
        comments: '',
        acordeon_abierto: false,
        nombre_zip: '',
        files: [] // Array para almacenar los archivos seleccionados
    },
    mounted() {
        const dropzone = document.getElementById('kt_dropzone');
        if (dropzone) {
            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('dropzone-active');
            });
            
            dropzone.addEventListener('dragleave', (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('dropzone-active');
            });
            
            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('dropzone-active');
                
                if (this.files.length >= 8) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Límite de archivos',
                        text: 'Solo puedes subir un máximo de 8 archivos.'
                    });
                    return;
                }
                if (e.dataTransfer.files.length) {
                    
                    const remainingSlots = 8 - this.files.length;
                    if (e.dataTransfer.files.length > remainingSlots) {
                        
                        const selectedFiles = Array.from(e.dataTransfer.files).slice(0, remainingSlots);
                        const dataTransfer = new DataTransfer();

                        selectedFiles.forEach(file => dataTransfer.items.add(file));
                        this.handleFileSelection({ target: { files: dataTransfer.files } });
                        Swal.fire({
                            icon: 'info',
                            title: 'Límite de archivos',
                            text: `Solo se procesaron ${remainingSlots} archivos para no exceder el límite de 8.`
                        });
                    } else {
                        this.handleFileSelection({ target: { files: e.dataTransfer.files } });
                    }
                }
            });
        }
    },
    methods: {
        toggle_acordion: function ()
        {
            this.acordeon_abierto = !this.acordeon_abierto
        },
        openFileDialog() {
            //console.log("Abriendo diálogo de archivos");
            if (this.files.length >= 8) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Límite alcanzado',
                    text: 'Solo puedes subir un máximo de 8 archivos.'
                });
                return;
            }
            if (this.$refs.fileInput) {
                this.$refs.fileInput.click();
            } else {
                const fileInput = document.getElementById('fileInput');
                if (fileInput) {
                    fileInput.click();
                }
            }
        },
        handleFileSelection(event) {
            //console.log("Archivos seleccionados:", event.target.files);
            if (!event.target.files || event.target.files.length === 0) {
                return;
            }
            
            const newFiles = Array.from(event.target.files);
            const remainingSlots = 8 - this.files.length;
            
            const filesToProcess = newFiles.slice(0, remainingSlots);
            
            if (newFiles.length > remainingSlots) {
                Swal.fire({
                    icon: 'info',
                    title: 'Límite de archivos',
                    text: `Solo puedes subir ${remainingSlots} archivos más.`
                });
            }
            
            for (let i = 0; i < filesToProcess.length; i++) {
                const file = filesToProcess[i];
                const extension = file.name.split('.').pop().toLowerCase();
                
                if (!['pdf', 'docx', 'doc', 'xlsx', 'xls', 'jpg', 'jpeg'].includes(extension)) {
                    file.error = 'Solo se permiten archivos PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG';
                } else if (file.size > 5 * 1024 * 1024) {
                    file.error = 'El archivo excede el límite de 5MB';
                } else {
                    file.progress = 0;
                    this.simulateUpload(this.files.length + i);
                }
                
                this.files.push(file);
            }
            
            event.target.value = '';
        },
        
        simulateUpload(index) {
            const interval = setInterval(() => {
                if (this.files[index] && this.files[index].progress < 100) {
                    this.files[index].progress += 10;
                } else {
                    clearInterval(interval);
                }
            }, 300);
        },
        
        removeFile(index) {
            this.files.splice(index, 1);
        },

        formatFileSizeShort(size) {
            if (size < 1024) {
                return size + ' B';
            } else if (size < 1024 * 1024) {
                return (size / 1024).toFixed(1) + ' KB';
            } else {
                return (size / (1024 * 1024)).toFixed(1) + ' MB';
            }
        },
        
        // Obtener nombre corto
        getShortFileName(filename) {
            if (filename.length > 15) {
                const extension = filename.split('.').pop();
                const basename = filename.substring(0, filename.lastIndexOf('.'));
                return basename.substring(0, 7) + '...' + '.' + extension;
            }
            return filename;
        },
        
        getFileIcon(filename) {
            const extension = filename.split('.').pop().toLowerCase();
            
            if (extension === 'pdf') {
                return 'fas fa-file-pdf';
            } else if (extension === 'doc' || extension === 'docx') {
                return 'fas fa-file-word';
            } else if (extension === 'xls' || extension === 'xlsx') {
                return 'fas fa-file-excel';
            } else if (['jpg', 'jpeg'].includes(extension)) {
                return 'fas fa-file-image';
            } else {
                return 'fas fa-file';
            }
        },
        // Metodo para generar un nombre aleatorio para el archivo ZIP 20 caracteres random
        generarNombreAleatorio: function() {
            const caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let resultado = '';
            for (let i = 0; i < 20; i++) {
                resultado += caracteres.charAt(Math.floor(Math.random() * caracteres.length));
            }
            // Agregar un timestamp para garantizar unicidad
            const timestamp = Date.now().toString(); // Marca de tiempo en milisegundos
            return `${resultado}_${timestamp}`;
        },
        enviar: async function() 
        {
            if(this.nombre == '' || this.email == '' || this.telefono == '' || this.comments == '' || this.files.length == 0) 
            {
                Swal.fire({
                    icon: 'info',
                    title: '¡Atención!',
                    text: 'Por favor llene todos los campos.'
                });
                return;
            }

            bloquear_pagina('#000', 0.2, 'Por favor espere estamos enviando su mensaje...');
            try {
                const formData = new FormData();
                formData.append('nombre', this.nombre);
                formData.append('email', this.email);
                formData.append('telefono', this.telefono);
                formData.append('comentario', this.comments);

                const zipFile = new JSZip();
                const nombreBaseZip = this.generarNombreAleatorio(); // Genera un nombre aleatorio para el ZIP

                // Lee los archivos y los añade al ZIP
                const promises = this.files.map(file => {
                    return new Promise((resolve) => {
                        const reader = new FileReader();
                        reader.onload = (event) => {
                            zipFile.file(file.name, event.target.result);
                            resolve();
                        };
                        reader.readAsArrayBuffer(file);
                    });
                });

                await Promise.all(promises); // Espera a que todos los archivos se lean

                const zipBlob = await zipFile.generateAsync({ type: "blob" });

                // Primera petición: enviar el archivo ZIP al repositorio
                const formDataRepositorio = new FormData();
                const nombre_zip = nombreBaseZip + '.zip';
                formDataRepositorio.append('myFile', zipBlob, nombre_zip); // 'myFile' es el nombre del campo esperado por API de repositorio
                
                const responseRepositorio = await axios.post(`${global_apiserver}/public/repository/upload/`, formDataRepositorio, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });

                if (responseRepositorio.data.response == "ok") {
                    this.nombre_zip = responseRepositorio.data.filename;

                    formData.append('nombre_zip', this.nombre_zip);

                    // Segunda petición: enviar datos de contacto y nombre del ZIP
                    const response = await axios.post(`${global_apiserver}/public/nodum/solicitar_acceso_user_medicinas/`, formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    });

                    if (response.data.response == "success") {
                        this.limpiar();
                        Swal.fire({
                            icon: 'success',
                            title: '¡Mensaje y documentos enviados!',
                            text: 'En breve nos pondremos en contacto contigo.'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: '¡Algo salió mal con el mensaje!',
                            html: response.data.message
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Error al subir documentos!',
                        html: responseRepositorio.data.message || 'Ocurrió un error al guardar los documentos.'
                    });
                }
        
            } catch (error) {
                console.error("Error al enviar el formulario:", error);
                Swal.fire({
                    icon: 'error',
                    title: '¡Error!',
                    text: 'Ocurrió un error al enviar el mensaje. Por favor intenta nuevamente.'
                });
            } finally {
                desbloquear_pagina();
            }
            
        },
        limpiar: function() {
            this.nombre = '';
            this.email = '';
            this.telefono = '';
            this.comments = '';
            this.files = [];
        },
        obtener_ruta_archivo: async function() {
            const response = await axios.get(`${global_apiserver}/public/nodum/configuraciones/general/all_variables/`);
            return response.data.data.RUTAS_ARCHIVOS[0];
        },
        mostrar_modal_requisitos: async function(_title_modal)
        {
            let contenido_modal = '';
            let url_archivo = ''; // URL del archivo a descargar
            let boton_descarga = ''; // Variable para el botón de descarga

            if (_title_modal === 'Formato de solicitud') 
            {
                const archivos = await this.obtener_ruta_archivo();
                contenido_modal = "Firmar con tinta azul";
                url_archivo = archivos.FORMATO_SOLICITUD;
            } 
            else if (_title_modal === 'Aviso de funcionamiento') 
            {
                contenido_modal = "Trámite completo";
            } 
            else if (_title_modal === 'Políticas Comerciales') 
            {
                const archivos = await this.obtener_ruta_archivo();
                contenido_modal = "Firmar con tinta azul";
                url_archivo = archivos.FORMATO_POLITICAS_COMERCIALES;
            } 
            else if (_title_modal === 'Comprobante de domicilio fiscal') 
            {
                contenido_modal = "Recibo CFE no mayor a 3 meses";
            } 
            else if (_title_modal === 'Constancia de Situación Fiscal') 
            {
                contenido_modal = "Actualizada (del año en curso)";
            } 
            else if (_title_modal === 'Responsable sanitario') 
            {
                contenido_modal = "De requerirlo";
            } 
            else if (_title_modal === 'Identificación Oficial') 
            {
                contenido_modal = "INE vigente del representante legal";
            } 
            else if (_title_modal === 'Acta constitutiva') 
            {
                contenido_modal = "Solo aplica para personas morales";
            }

            // Si hay un archivo para descargar, agregamos un botón dinámico
            if (url_archivo !== '') {
                boton_descarga = `<br><a href="${url_archivo}" download class="btn btn-primary mt-2" target="_blank">Descargar Archivo</a>`;
            }

            // Agregar título y contenido al modal
            $('#title-modal').html(_title_modal);
            $('#requisito_info').html(contenido_modal + boton_descarga);

            global_mostrar_modal('vue-modal-requisitos');
        }
}
});

let appModalRequisitos = new Vue({

    el: '#vue-modal-requisitos',
    data: {
    
    },
    methods: {

    }
});
