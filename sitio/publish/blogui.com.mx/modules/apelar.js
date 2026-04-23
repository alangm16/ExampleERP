axios.defaults.headers.common['token'] = global_token; // for all requests 

const APPEAL_STORAGE_KEY = 'pendingAppeal';

function savePendingAppeal({ id_reporte, accion }) {
  sessionStorage.setItem(
    APPEAL_STORAGE_KEY,
    JSON.stringify({
      id_reporte: Number(id_reporte) || 0,
      accion: accion || 'apelar',
      ts: Date.now(),
    })
  );
}

function consumePendingAppeal() {
  const raw = sessionStorage.getItem(APPEAL_STORAGE_KEY);
  if (!raw) return null;
  sessionStorage.removeItem(APPEAL_STORAGE_KEY);
  try { return JSON.parse(raw); } catch { return null; }
}

function appealKey(id) { return `blogui.appeal.submitted.${id}`; }
function markAppealSubmitted(id) { try { localStorage.setItem(appealKey(id), '1'); } catch {} }
function isAppealSubmitted(id) { try { return localStorage.getItem(appealKey(id)) === '1'; } catch { return false; } }

// Esperar a que el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM cargado, inicializando Vue...");
    
    let app = new Vue({
        el: '#apelar-app',
        data: {
            mostrarModalApelacion: false,
            idReporteApelacion: null,
            textoApelacion: '',
            estadoApelacion: 'inicial', 
            mensajeErrorApelacion: 'No pudimos procesar tu solicitud. Por favor, inténtalo más tarde.',
            esUsuarioActivo: true,
            idReporteDesdeUrl: null,
        },

        mounted: async function () {
            try {
                console.log("✅ Vue inicializado correctamente");
            
            // Procesar apelación pendiente de sessionStorage
            const pending = consumePendingAppeal();
            if (pending && pending.id_reporte > 0) {
                const idNum = Number(pending.id_reporte);
                this.idReporteDesdeUrl = idNum;
                this.idReporteApelacion = idNum;
                // Limpiar parámetros de URL
                this.limpiarParametrosUrl();
                return;
            }

            // Procesar parámetros de URL - Guardar el ID sin procesar automáticamente
            const urlParamsApelacion = new URLSearchParams(window.location.search);
            const idReporteParam = urlParamsApelacion.get('id_reporte');

            // Solo procesar si hay un id_reporte válido
            if (idReporteParam) {
                const idNum = parseInt(idReporteParam, 10);
                if (!isNaN(idNum) && idNum > 0) {
                    this.idReporteDesdeUrl = idNum;
                    this.idReporteApelacion = idNum;
                    // Limpiar parámetros de URL
                    this.limpiarParametrosUrl();
                } else {
                    // ID inválido
                    this.mensajeErrorApelacion = 'Enlace de apelación inválido. Por favor, usa el enlace que te enviamos por correo electrónico.';
                    this.estadoApelacion = 'error';
                }
            }

            setTimeout(() => {
                const loader = document.getElementById('contenido-loader');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                // El contenido ya se muestra con la clase 'show' en mounted
                document.body.classList.remove('no-scroll');
            }, 1000);

        } catch (error) {
            console.error('Error al cargar datos:', error);
            setTimeout(() => {
                const loader = document.getElementById('contenido-loader');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                // El contenido ya se muestra con la clase 'show' en mounted
                document.body.classList.remove('no-scroll');
            }, 500);
        }
    },

    computed: {
        puedeEnviarApelacion() {
            const t = (this.textoApelacion || '').trim();
            return (
                this.mostrarModalApelacion === true &&
                Number.isInteger(this.idReporteApelacion) &&
                this.idReporteApelacion > 0 &&
                t.length >= 20 &&
                this.estadoApelacion !== 'cargando' &&
                this.estadoApelacion !== 'ya_enviada' &&
                this.estadoApelacion !== 'error' &&
                !isAppealSubmitted(this.idReporteApelacion)   
            );
        }
    },

    methods: {
        volverMenu() {
            window.location.href = 'inicio';
        },

        limpiarParametrosUrl() {
            // Limpiar parámetros de la URL sin recargar la página
            const url = new URL(window.location);
            url.searchParams.delete('id_reporte');
            window.history.replaceState({}, document.title, url.pathname);
        },

        async abrirModalApelacion() {
            // Si hay un ID de reporte desde la URL, procesarlo primero
            if (this.idReporteDesdeUrl) {
                await this.procesarApelacion(this.idReporteDesdeUrl);
                return;
            }
            
            // Si no hay ID de reporte, mostrar error
            Swal.fire({
                title: 'Sin reporte para apelar',
                text: 'No hay un reporte asociado para apelar. Por favor, accede directamente desde el enlace que te enviamos por correo electrónico.',
                icon: 'warning',
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                toast: true
            });
        },

        cerrarModalApelacion() {
            this.mostrarModalApelacion = false;
            this.estadoApelacion = 'inicial';
            this.textoApelacion = '';
        },

        abrirModalApelacionConId(idNum) {
            this.idReporteApelacion = idNum;
            this.mostrarModalApelacion = true;
        },

        async procesarApelacion(idReporte) {
            try {
                // Primero obtener información del reporte para determinar el tipo
                console.log('Procesando apelación para ID:', idReporte);
                const response = await axios.get(`${global_apiserver}/public/blogui/reporte-info/?id_reporte=${idReporte}`);
                console.log('Información del reporte:', response.data);
                if (response.data.response !== 'success') {
                    console.error('Error al obtener información del reporte:', response.data.message);
                    this.mensajeErrorApelacion = `Error: ${response.data.message || 'No se pudo obtener la información del reporte.'}`;
                    this.estadoApelacion = 'error';
                    this.mostrarModalApelacion = true;
                    return;
                }

                const reporteInfo = response.data.data;
                const tipoReporte = reporteInfo.tipo_reporte;

                // Validación de ventana de 48 horas para poder apelar
                const tsReporte = this.obtenerTimestampReporte(reporteInfo);
                if (tsReporte && Number.isFinite(tsReporte))
                {
                    const horasTranscurridas = (Date.now() - tsReporte) / 3600000;
                    if (horasTranscurridas > 48)
                    {
                        Swal.fire({
                            title: 'Fuera de tiempo para apelar',
                            text: 'Solo puedes apelar dentro de las primeras 48 horas desde el reporte.',
                            icon: 'info',
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 4500,
                            toast: true
                        });
                        return;
                    }
                }

                // Verificar si ya se envió una apelación
                if (isAppealSubmitted(idReporte)) {
                    console.log('Apelación ya enviada para ID:', idReporte);
                    this.estadoApelacion = 'ya_enviada';
                    this.abrirModalApelacionConId(idReporte);
                    return;
                }

                // Lógica según el tipo de contenido
                if (tipoReporte === 'usuario') {
                    // Para usuarios: No requiere login (cuenta eliminada)
                    this.abrirModalApelacionConId(idReporte);
                    
                } else if (tipoReporte === 'comentario' || tipoReporte === 'articulo') {
                    // Para comentarios y artículos: Requiere login + verificación de autoría
                    console.log('Verificando autoría para ID:', idReporte);
                    // Verificar si el usuario está logueado
                    if (window.isUserAuthenticated && !window.isUserAuthenticated()) {
                        savePendingAppeal({ id_reporte: idReporte, accion: 'apelar' });
                        Swal.fire({
                            title: 'Debes iniciar sesión para apelar este contenido.',
                            html: '<p>Por favor, inicia sesión para continuar.</p>',
                            icon: 'warning',
                            timer: 3000,
                            toast: true,
                            timerProgressBar: true,
                            position: 'top-right',
                            showConfirmButton: false,
                        }).then(() => {
                            window.location.href = './login';
                        });

                        return;
                    }

                    // Verificar si el usuario logueado es el autor del contenido
                    if (!window.BLOGUI_USER_EMAIL) {
                        this.mensajeErrorApelacion = 'Debes iniciar sesión para apelar este contenido.';
                        this.estadoApelacion = 'error';
                        this.mostrarModalApelacion = true;
                        return;
                    }

                    // Obtener información del usuario logueado
                    const userResponse = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                    
                    if (userResponse.data.response !== 'success' || !userResponse.data.data.ACTIVO) {
                        this.mensajeErrorApelacion = 'Tu cuenta no está activa. Contacta al soporte.';
                        this.estadoApelacion = 'error';
                        this.mostrarModalApelacion = true;
                        return;
                    }

                    const userId = parseInt(userResponse.data.data.ID, 10);
                    
                    // Verificar autoría
                    if (tipoReporte === 'comentario') {
                        if (parseInt(reporteInfo.id_autor_comentario, 10) !== userId) {
                            this.mensajeErrorApelacion = 'No puedes apelar este comentario porque no eres su autor.';
                            this.estadoApelacion = 'error';
                            this.mostrarModalApelacion = true;
                            return;
                        }
                    } else if (tipoReporte === 'articulo') {
                        if (parseInt(reporteInfo.id_autor_articulo, 10) !== userId) {
                            this.mensajeErrorApelacion = 'No puedes apelar este artículo porque no eres su autor.';
                            this.estadoApelacion = 'error';
                            this.mostrarModalApelacion = true;
                            return;
                        }
                    }

                    // Si llegamos aquí, todo está correcto
                    this.abrirModalApelacionConId(idReporte);
                    
                } else {
                    this.mensajeErrorApelacion = 'Tipo de reporte no válido.';
                    this.estadoApelacion = 'error';
                    this.mostrarModalApelacion = true;
                }

            } catch (error) {
                console.error('Error al procesar apelación:', error);
                this.mensajeErrorApelacion = 'Error al verificar la información del reporte.';
                this.estadoApelacion = 'error';
                this.mostrarModalApelacion = true;
            }
        },

        // Obtiene un timestamp (ms) del objeto de reporte usando exclusivamente FECHA_ACTUALIZACION
        obtenerTimestampReporte(reporteInfo)
        {
            if (!reporteInfo || typeof reporteInfo !== 'object') return null;
            const valorFecha = reporteInfo['FECHA_ACTUALIZACION'] || reporteInfo['fecha_actualizacion'] || null;
            if (!valorFecha) return null;
            // Normalizar y parsear fecha
            try
            {
                // Soporta formatos ISO o 'YYYY-MM-DD HH:mm:ss'
                const d = new Date(valorFecha);
                if (!isNaN(d.getTime())) return d.getTime();
                // Intentar reemplazar espacio por 'T' para ISO-like
                const d2 = new Date(String(valorFecha).replace(' ', 'T'));
                if (!isNaN(d2.getTime())) return d2.getTime();
            }
            catch {}
            return null;
        },

        abrirModalApelacionConId(idNum) {
            this.idReporteApelacion = idNum;
            this.mostrarModalApelacion = true;
            // No modificar la URL para mantener la seguridad
        },

        cerrarModalApelacion: function() {
            this.mostrarModalApelacion = false;
            this.estadoApelacion = 'inicial';
            this.textoApelacion = '';
            this.mensajeErrorApelacion = 'No pudimos procesar tu solicitud. Por favor, inténtalo más tarde.';

            sessionStorage.removeItem(APPEAL_STORAGE_KEY);
            // No limpiar la URL para mantener la seguridad
        },

        enviarApelacion() {
            if (this.estadoApelacion === 'cargando') return;
            if (isAppealSubmitted(this.idReporteApelacion)) {
                this.estadoApelacion = 'ya_enviada';
                return;
            }

            const texto = (this.textoApelacion || '').trim();
            if (!Number.isInteger(this.idReporteApelacion) || this.idReporteApelacion <= 0) {
                this.mensajeErrorApelacion = 'Reporte no válido. Abre de nuevo el enlace del correo.';
                this.estadoApelacion = 'error';
                return;
            }
            if (texto.length < 20) {
                this.mensajeErrorApelacion = 'Tu apelación necesita al menos 20 caracteres.';
                this.estadoApelacion = 'error';
                return;
            }

            this.estadoApelacion = 'cargando';

            axios.post(`${global_apiserver}/public/blogui/comentario/crear-apelacion`, {
                id_reporte: this.idReporteApelacion,
                texto_apelacion: texto
            })
            .then((resp) => {
                const d = resp.data || {};

                if (d.response === 'success') {
                    if (d.already_exists) {
                        this.estadoApelacion = 'ya_enviada';
                        markAppealSubmitted(this.idReporteApelacion); 
                    } else {
                        this.estadoApelacion = 'exito';
                        markAppealSubmitted(this.idReporteApelacion);
                        this.textoApelacion = '';
                    }
                    // No modificar la URL para mantener la seguridad

                } else {
                    const msg = (d.message || '').toLowerCase();
                    if (msg.includes('ya se ha enviado una apelación')) {
                        this.estadoApelacion = 'ya_enviada';
                        markAppealSubmitted(this.idReporteApelacion);
                    } else {
                        this.mensajeErrorApelacion = d.message || 'No pudimos registrar tu apelación.';
                        this.estadoApelacion = 'error';
                    }
                }
            })
            .catch((err) => {
                console.error('Error al enviar apelación:', err);
                this.mensajeErrorApelacion = 'No se pudo conectar con el servidor. Intenta más tarde.';
                this.estadoApelacion = 'error';
            });
        }
    }
    });
    
    console.log("Vue app creada:", app);
});
