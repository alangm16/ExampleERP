axios.defaults.headers.common['token'] = global_token; // token global

let sharedState = {
    isMobile: window.innerWidth <= 884 ? 1 : 0,
};

// Instancia principal para soporte
document.addEventListener('DOMContentLoaded', () => {
let appSoporte = new Vue({
    el: '#vue-soporte',
    data: {
        global_apiserver: window.global_apiserver || '/api', 
        global_reposerver: window.global_reposerver || '', 
        sharedState: sharedState,
        tipos: [
            'Soporte técnico',
            'Sugerencia',
            'Reporte de bugs',
            'Consulta general',
            'Feedback',
            'Otros'
        ],
        selectedTipo: '',
        showModal: false,
        asunto: '',
        detalles: '',
        archivo: null,
        archivoNombre: '',
        message: '',
        error: false,
        submitting: false,
        subirArchivo: true,
        esUsuarioActivo: true,
        usuarioReporte: {},
        reportes: [],
        cargando: false,
        seccionActiva: 'New',
        mostrarAdjunto:false,
        imagen_usuario:'',
    },
    computed: {
        placeholderText() {
            switch (this.selectedTipo) {
            case 'Soporte técnico':
                this.subirArchivo = true;
                return 'Describe tu problema, puedes subir una imagen como evidencia.';
            case 'Sugerencia':
                this.subirArchivo = false;
                return 'Mandanos tu sugerencia para tomarla en cuenta.';
            case 'Reporte de bugs':
                this.subirArchivo = true;
                return 'Explica el bug que encontraste y los pasos para reproducirlo, si puedes, adjunta una captura.';
            case 'Consulta general':
                this.subirArchivo = false;
                return 'Escribe tu consulta y te responderemos lo antes posible.';
            case 'Feedback':
                this.subirArchivo = false;
                return 'Dinos tu opinión o experiencia en Blogui.';
            case 'Otros':
                this.subirArchivo = false;
                return 'Describe tu situación o necesidad.';
            default:
                this.subirArchivo = false;
                return 'Creo que no debería ser posible que estés leyendo este texto.';
            }
        }
    },
    mounted: async function () {
        await this.getUser();
        this.cambiarSeccion(this.seccionActiva);
    },
    methods: {
        async getUser(){
            if (!window.isUserAuthenticated()) {
                console.error('Usuario no autenticado');
                return;
            }
            let usuario = {
                ID: window.BLOGUI_USER_ID,
                EMAIL: window.BLOGUI_USER_EMAIL,
            };
            const response = await axios.get(`${this.global_apiserver}/public/blogui/usuario/?EMAIL=${usuario.EMAIL}`);
            this.usuarioReporte = response.data.data;
            this.esUsuarioActivo=response.data.data.ACTIVO==1 ?? true;
            this.imagen_usuario=response.data.data.FOTO_PERFIL ?? '';
            if(this.imagen_usuario && !this.imagen_usuario.startsWith('http')){
                this.imagen_usuario=this.global_reposerver+'/public/'+this.imagen_usuario;
            }
            if(!this.esUsuarioActivo){
                window.location.href = './404';
            }
        },
        // Abrir modal tras seleccionar tipo
        nextStep() {
            if (!this.selectedTipo) {
                this.message = '¡Selecciona un tipo antes de continuar!';
                this.error = true;
                return;
            }
            this.showModal = true;
            this.message = '';
            this.error = false;
        },
        volverMenu(){
            window.location.href = './configuracion';
        },
        // Cerrar modal
        closeModal() {
            this.showModal = false;
            this.reporteSeleccionado = null;
            this.soloLectura = false;
            this.mostrarAdjunto = false;
            this.reporteSeleccionado = '';
        },
        // Resetear todo
        reset() {
            this.selectedTipo = '';
            this.asunto = '';
            this.detalles = '';
            this.archivo = null;
            this.archivoNombre = '';
            this.message = '';
            this.error = false;
            this.showModal = false;
        },
        cambiarSeccion(seccion) {
            if (seccion === 'View') {
                this.cargarReportes();
            }
            else{
                seccion = 'New';
            }
            this.seccionActiva = seccion;
            this.cambiarColor('#f77b7b', seccion);
        },
        async cambiarColor(color, id) {
            // Resetear colores de todos los botones
            const botones = document.querySelectorAll('.tc-tab');
            botones.forEach(boton => {
                boton.style.backgroundColor = ''; // Quita el color sin hacer transparente
                boton.style.color = '';           // Restablece el color del texto
            });
        
            // Colorear el botón seleccionado
            const enlace = document.getElementById(id);
            if (enlace) {
                enlace.style.backgroundColor = color;
                enlace.style.color = "#ffffff";
            }
        
            // Actualizar el botón activo
            this.botonSeleccionado = id;
        },
        async cargarReportes() {
            if (!this.usuarioReporte?.ID) {
                this.message = "No se encontró el usuario.";
                this.error = true;
                return;
            }

            this.cargando = true;
            this.error = false;
            this.message = "Cargando reportes...";

            try {
                const resp = await axios.get(
                    `${this.global_apiserver}/public/blogui/soporte/reportes`,
                    {
                        params: { id_usuario: this.usuarioReporte.ID },
                        headers: { "Content-Type": "application/json" }
                    }
                );

                if (resp.data && resp.data.response === "success") {
                    // Funciones helpers
                    const tiempoRelativo = fecha => {
                        const diff = (Date.now() - new Date(fecha)) / 1000; // en segundos

                        const format = (value, unit) => `Hace ${value} ${unit}${value === 1 ? '' : 's'}`;

                        if (diff < 60) return format(Math.floor(diff), 'segundo');
                        if (diff < 3600) return format(Math.floor(diff / 60), 'minuto');
                        if (diff < 86400) return format(Math.floor(diff / 3600), 'hora');
                        if (diff < 2592000) return format(Math.floor(diff / 86400), 'día');
                        if (diff < 31536000) return format(Math.floor(diff / 2592000), 'mes');
                        return format(Math.floor(diff / 31536000), 'año');
                    };

                    const fechaLarga = fecha => {
                        const d = new Date(fecha);
                        const opcionesFecha = { day: "numeric", month: "long", year: "numeric" };
                        const opcionesHora = { hour: "numeric", minute: "2-digit", hour12: true };
                        const fechaStr = d.toLocaleDateString("es-MX", opcionesFecha);
                        const horaStr = d.toLocaleTimeString("es-MX", opcionesHora);
                        return `Creado el ${fechaStr} a las ${horaStr}`;
                    };

                    // Mapear resultados con campos extra
                    this.reportes = resp.data.reportes.map(r => {
                        const fechaCreacion = r.FECHA_CREACION;
                        return {
                            id: r.ID,
                            asunto: r.ASUNTO,
                            tipo: r.TIPO,
                            estado: r.STATUS,
                            detalles: r.DETALLES,
                            archivo: r.ARCHIVO_ADJUNTO,
                            creado: r.FECHA_CREACION,
                            actualizado: r.FECHA_ACTUALIZACION,
                            creadoRelativo: tiempoRelativo(fechaCreacion),
                            creadoLargo: fechaLarga(fechaCreacion)
                        };
                    });
                    this.message = `Se cargaron ${this.reportes.length} reportes.`;
                    this.error = false;
                } else {
                    this.message = resp.data?.message || "No se pudieron obtener los reportes.";
                    this.error = true;
                }
            } catch (err) {
                console.error("Error al cargar reportes:", err);
                this.message = "Error al conectar con el servidor :(";
                this.error = true;
            } finally {
                this.cargando = false;
            }
        },
        verDetalles(reporte) {
            this.reporteSeleccionado = reporte;
            if (this.reporteSeleccionado.archivo && !this.reporteSeleccionado.archivo.startsWith("http")) {
                this.reporteSeleccionado.archivo = global_reposerver + "/public/" + this.reporteSeleccionado.archivo;
                console.log(this.reporteSeleccionado.archivo);
                console.log(global_reposerver);
            }
            this.soloLectura = true;
            this.showModal = true;
        },
        // Capturar archivo
        onFileChange(e) {
            const f = e.target.files[0];
            if (!f) return;

            // Validar que sea imagen o video
            if (!(f.type.startsWith('image/') || f.type.startsWith('video/'))) {
                this.message = 'Solo se permiten imágenes o videos.';
                this.error = true;
                e.target.value = null;
                return;
            }

            // Tamaño máximo 10MB
            if (f.size > 10 * 1024 * 1024) {
                this.message = 'Archivo demasiado grande (máx 10MB).';
                this.error = true;
                e.target.value = null;
                return;
            }

            this.archivo = f;
            this.archivoNombre = f.name;
            this.message = '';
            this.error = false;
        },
        // Enviar reporte 
        async submit() {
            if (!this.asunto || !this.detalles) {
                this.message = 'Asunto y detalles son obligatorios.';
                this.error = true;
                return;
            }

            this.submitting = true;
            this.message = 'Enviando...';
            this.error = false;

            let archivoNombreFinal = null;

            // ========== Subir archivo adjunto al repositorio ==========
            if (this.archivo) {
                try {
                    const formData = new FormData();
                    let archivoFinal = this.archivo;

                    if (archivoFinal.size > 500000 && typeof this.comprimirImg === "function") {
                        archivoFinal = await this.comprimirImg(archivoFinal);
                    }

                    formData.append("myFile", archivoFinal);

                    const uploadResponse = await axios.post(
                        this.global_apiserver + "/public/repository/upload/",
                        formData,
                        { headers: { "Content-Type": "multipart/form-data" } }
                    );

                    if (uploadResponse.data.response === "ok") {
                        archivoNombreFinal = uploadResponse.data.filename;
                        console.log("Archivo subido correctamente:", archivoNombreFinal);
                    } else {
                        throw new Error("Error en respuesta del servidor de upload");
                    }
                } catch (error) {
                    console.error("Error al subir el archivo adjunto:", error);
                    this.message = "Error al subir el archivo adjunto.";
                    this.error = true;
                    this.submitting = false;
                    return;
                }
            }

            // ========== Payload JSON con campos esperados ==========
            const payload = {
                ID_USUARIO: this.usuarioReporte?.ID || null,
                ASUNTO: this.asunto,
                TIPO: this.selectedTipo || "Otros",
                DETALLES: this.detalles,
                ARCHIVO_ADJUNTO: archivoNombreFinal,
                USUARIO_CREACION: this.usuario?.NOMBRE || "sys"
            };

            try {
                const resp = await axios.post(
                    `${this.global_apiserver}/public/blogui/soporte/reporte`,
                    payload,
                    { headers: { "Content-Type": "application/json" } }
                );

                if (resp.data && resp.data.response === "success") {
                    this.message = "Reporte enviado correctamente.";
                    this.error = false;
                    let id_reporte = resp.data.id_reporte;
                    //Llamar notificación al usuario
                    await this.notificarUsuario(id_reporte, payload.ID_USUARIO);

                    setTimeout(() => { this.reset(); }, 1200);
                } else {
                    this.message = resp.data?.message || "No se pudo enviar el reporte.";
                    this.error = true;
                }

                Swal.fire({
                    title: this.error ? "Error" : "Éxito",
                    text: this.message,
                    icon: this.error ? "error" : "success",
                    showConfirmButton: this.error,
                    toast: true,
                    position: 'top-right',
                    timer: 7000,
                    customClass: {
                        popup: 'swal2-toast',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                });

            } catch (err) {
                console.error(err);
                this.message = "Error al conectar con el servidor :(";
                this.error = true;
            } finally {
                this.submitting = false;
            }
        },
        generarUrl() {
            const protocol = window.location.protocol;
            const host = window.location.host;
            const pathParts = window.location.pathname.split('/');

            const basePathIndex = pathParts.findIndex(part => part === 'blogui.com.mx');
            if (basePathIndex !== -1) {
                const basePath = pathParts.slice(0, basePathIndex + 1).join('/');
                const baseUrl = `${protocol}//${host}${basePath}/soporte`;

                const finalUrl = `${baseUrl}`;
                return finalUrl;
            } else {
                const baseUrl = `${protocol}//${host}/soporte`;

                const finalUrl = `${baseUrl}`;
                return finalUrl;
            }
        },
        // ========== Nueva función para notificar ==========
        async notificarUsuario(idReporte, idUsuario) {
            const payload = {
                id_usuario: idUsuario,
                id_reporte: idReporte,
                imagen_circular: this.imagen_usuario || '',
                mensaje: 'Tu reporte ha sido recibido con éxito. Nuestro equipo de soporte lo revisará pronto.',
                link: this.generarUrl()
            };
            try {
                const resp = await axios.post(
                    `${this.global_apiserver}/public/blogui/soporte/notificar_usuario`,
                    payload,
                    { headers: { "Content-Type": "application/json" } }
                );

                if (resp.data && resp.data.response === "success") {
                    console.log("Notificación enviada:", resp.data);
                } else {
                    console.warn("No se pudo enviar notificación:", resp.data?.message);
                }
            } catch (err) {
                console.error("Error al notificar usuario:", err);
            }
        },
        // Eliminar reporte (archivar)
        async eliminarReporte(reporte) {
            if (!reporte?.id) return;
            const result = await Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción eliminará tu reporte, no podrá revisarlo el equipo de soporte y no podrá verse en tu historial.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f1928D',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, archivar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true,
            });

            if (result.isConfirmed) {
                this.submitting = true;
                this.message = 'Archivando reporte...';
                this.error = false;

                try {
                    const payload = {
                        ID: reporte.id,
                        ID_USUARIO: this.usuarioReporte?.ID
                    };

                    const resp = await axios.post(
                        `${this.global_apiserver}/public/blogui/soporte/archivar`,
                        payload,
                        { headers: { "Content-Type": "application/json" } }
                    );

                    if (resp.data && resp.data.response === 'success') {
                        // Opcional: eliminar de la lista local
                        this.reportes = this.reportes.filter(r => r.id !== reporte.id);

                        this.message = 'Reporte archivado correctamente.';
                        this.error = false;
                    } else {
                        this.message = resp.data?.message || 'No se pudo archivar el reporte.';
                        this.error = true;
                    }

                    Swal.fire({
                        title: this.error ? "Error" : "Éxito",
                        text: this.message,
                        icon: this.error ? "error" : "success",
                        showConfirmButton: this.error,
                        toast: true,
                        position: 'top-right',
                        timer: 5000,
                        customClass: {
                            popup: 'swal2-toast',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                    });

                } catch (err) {
                    console.error(err);
                    this.message = 'Error al conectar con el servidor :(';
                    this.error = true;
                } finally {
                    this.submitting = false;
                }
            }
        },
    }
});
});