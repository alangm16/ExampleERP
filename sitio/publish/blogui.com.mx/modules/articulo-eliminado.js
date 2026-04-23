var appVerEliminado = new Vue({
    
    el: '#appVerEliminado',
    data: {
        articulo: {},
        author: {},
        descripcionRecortada: '',
        notifications: [],
        global_reposerver:global_reposerver
    },
    mounted: function() {
        this.agregarEstilosSwal();
        this.obtenerArticulo();
    },
    methods: {
        // Agregar estilos personalizados para SweetAlert
        agregarEstilosSwal: function() {
            const css = `
                .swal2-confirm-restore,
                .swal2-cancel-button-default {
                    border-radius: 4px;
                    padding: 4px 12px;
                    font-size: 12px;
                    border: none;
                    cursor: pointer;
                    min-width: 80px;
                }

                .swal2-confirm-restore {
                    background-color: #EB8583;
                    color: white;
                }

                .swal2-cancel-button-default {
                    background-color: #fff;
                    color: #EB8583;
                    border: 1px solid #EB8583;
                }

                .swal2-actions button {
                    margin: 0 4px;
                }

                .swal2-popup {
                    font-size: 13px;
                }

                .swal2-html-container {
                    font-size: 13px;
                    line-height: 1.3;
                }

                .swal2-html-container strong {
                    color: #EB8583;
                    font-size: 13px;
                }
            `;
            const style = document.createElement('style');
            style.type = 'text/css';
            style.appendChild(document.createTextNode(css));
            document.head.appendChild(style);
        },

        showNotification(message, type = 'success', duration = 3000) {
            this.notifications.push({ message, type });
            setTimeout(() => { this.notifications.shift(); }, duration);
        },

        async obtenerArticulo() {
            try {
                const urlParams = new URLSearchParams(window.location.search);
                const articuloId = urlParams.get('id');

                if (!articuloId) {
                    this.showNotification("No se encontró ID del artículo", "error");
                    return;
                }

                let response = await axios.get(`${global_apiserver}/public/blogui/get_articulo_eliminado?id=${articuloId}&ID_USUARIO=${window.BLOGUI_USER_ID}`);

                if (response.data && response.data.response === 'success') {
                    this.articulo = response.data.data.articulo;
                    this.author = response.data.data.author || {};
                    this.descripcionRecortada = this.recortarDescripcion(this.articulo.DESCRIPCION || '');

                    if (this.articulo.FECHA_MODIFICACION) {
                        const fechaActualizacion = new Date(this.articulo.FECHA_MODIFICACION.replace(' ', 'T'));
                        const fechaHoy = new Date();
                        const diferenciaDias = (fechaHoy - fechaActualizacion) / (1000 * 60 * 60 * 24);
                        if (diferenciaDias > 30) {
                            window.location.href = '/';
                            return;
                        }
                    }
                } else {
                    this.showNotification(response.data.message || "Error al obtener el artículo", "error");
                }
            } catch (err) {
                console.error(err);
                this.showNotification("Ocurrió un error al cargar el artículo", "error");
            }
        },

        async restaurarArticulo() {
            if (!this.articulo.ID) {
                this.showNotification("No hay artículo seleccionado para restaurar", "error");
                return;
            }

            try {
                const result = await Swal.fire({
                    title: '¿Estás seguro?',
                    html: `¿Quieres <strong>restaurar</strong> el blogui <strong>${this.articulo.TITULO}</strong>?`,
                    showCancelButton: true,
                    confirmButtonText: 'Sí, restaurar',
                    cancelButtonText: 'Cancelar',
                    allowOutsideClick: false,
                    customClass: {
                        confirmButton: 'swal2-confirm-restore',
                        cancelButton: 'swal2-cancel-button-default'
                    },
                    buttonsStyling: false
                });

                if (result.isConfirmed) {
                    const response = await axios.post(`${global_apiserver}/public/blogui/restaurar_articulo`, {
                        id: this.articulo.ID
                    }, {
                        params: { ID_USUARIO: window.BLOGUI_USER_ID }
                    });

                    if (response.data.response === "success") {
                        Swal.fire({
                            title: '¡Éxito!',
                            text: 'Blogui restaurado correctamente',
                            icon: 'success',
                            toast: true,
                            position: 'top-right',
                            showConfirmButton: false,
                            timer: 2000,
                            background: '#F1928D',
                            color: '#fff',
                        });

                        setTimeout(() => {
                            window.location.href = `articulo?id=${this.articulo.ID}`;
                        }, 1500);
                    } else {
                        Swal.fire({
                            title: 'Error',
                            html: response.data.message || 'Error al restaurar artículo',
                            icon: 'error',
                            toast: true,
                            position: 'top-right',
                            showConfirmButton: false,
                            timer: 3000,
                            background: '#F1928D',
                            color: '#fff'
                        });
                    }
                }
            } catch (err) {
                console.error(err);
                Swal.fire({
                    title: 'Error',
                    text: 'Ocurrió un problema al restaurar el artículo',
                    icon: 'error'
                });
            }
        },

        recortarDescripcion(texto, limite = 150) {
            if (!texto) return '';
            return texto.length > limite ? texto.substring(0, limite) + '...' : texto;
        },

        splitTags(etiquetas) {
            if (!etiquetas) return [];
            return etiquetas.split(',').map(e => e.trim());
        },

        perfilURL(articulo) {
            if (articulo && articulo.AUTHOR) {
                window.location.href = `perfil?id=${articulo.AUTHOR}`;
            }
        },

        buscarPorTag(tag) {
            window.location.href = `/busqueda?tag=${encodeURIComponent(tag)}`;
        },

        volver() {
            window.location.href = 'configuracion';
        }
    }
});
