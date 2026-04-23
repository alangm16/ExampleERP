
var app = new Vue({
    el: '#appEliminados',
    data: {
        articulosEliminados: [],
        notifications: [] 
    },
    mounted: function() {
        this.agregarEstilosSwal();
        
        if (!window.isUserAuthenticated()) {
            Swal.fire({
                title: '¡Acceso restringido!',
                text: 'Necesitas iniciar sesión para acceder a esta página',
                icon: 'warning',
                confirmButtonText: 'Iniciar sesión'
            }).then(() => {
                window.location.href = './login';
            });
            return;
        }
        
        this.obtenerEliminados();
    },
    methods: {
        agregarEstilosSwal: function() {
            const css = `
                .swal2-confirm-restore,
                .swal2-confirm-delete,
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
                .swal2-confirm-delete {
                    background-color: #EB8583;
                    color: #fff;
                    border: 1px solid #fff;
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

            setTimeout(() => {
                this.notifications.shift();
            }, duration);
        },

        obtenerEliminados: async function() {
            if (!window.isUserAuthenticated()) {
                this.showNotification("Debes iniciar sesión para ver tus artículos eliminados", "error");
                return;
            }
            
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/eliminados?ID_USUARIO=${window.BLOGUI_USER_ID}`);
                if (response.data && response.data.response === 'success') {
                    this.articulosEliminados = response.data.data;
                } else {
                    this.articulosEliminados = [];
                    console.error("Error al obtener artículos:", response.data.message);
                }
            } catch (err) {
                console.error(err);
            }
        },

        confirmarAccionSwal: async function(articulo, accion) {
            if (!window.isUserAuthenticated()) {
                Swal.fire({
                    title: '¡Debes iniciar sesión!',
                    text: 'Necesitas iniciar sesión para realizar esta acción',
                    icon: 'warning',
                    confirmButtonText: 'Iniciar sesión'
                }).then(() => {
                    window.location.href = './login';
                });
                return;
            }
            
            try {
                const result = await Swal.fire({
                    title: '¿Estás seguro?',
                    html: `¿Quieres <strong>${accion}</strong> el blogui <strong>${articulo.titulo}</strong>?`,
                    showCancelButton: true,
                    confirmButtonText: accion === 'restaurar' ? 'Sí, restaurar' : 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    allowOutsideClick: false,
                    customClass: {
                        confirmButton: accion === 'restaurar' 
                            ? 'swal2-confirm-restore' 
                            : 'swal2-confirm-delete',
                        cancelButton: 'swal2-cancel-button-default'
                    },
                    buttonsStyling: false
                });

                if (result.isConfirmed) {
                    let url = accion === 'restaurar'
                        ? `${global_apiserver}/public/blogui/restaurar_articulo`
                        : `${global_apiserver}/public/blogui/eliminar_articulo`;

                    let articuloId = articulo.ID || articulo.id || articulo.Id;
                    let response = await axios.post(url, { id: articuloId }, {
                        params: { ID_USUARIO: window.BLOGUI_USER_ID }
                    });

                    if (response.data.response === 'success') {
                        this.articulosEliminados = this.articulosEliminados.filter(
                            a => (a.ID || a.id || a.Id) !== articuloId
                        );

                        Swal.fire({
                            title: '¡Éxito!',
                            text: accion === 'restaurar' 
                                ? 'Blogui restaurado exitosamente'
                                : 'Blogui eliminado exitosamente',
                            icon: 'success',
                            toast: true,
                            position: 'top-right',
                            showConfirmButton: false,
                            timer: 2000,
                            background: '#F1928D',
                            color: '#fff',
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            html: response.data.message || 'Ocurrió un error',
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
                    text: 'Ocurrió un problema al procesar la acción',
                    icon: 'error'
                });
            }
        },

        eliminarDefinitivo: function(articuloId) {
            let articulo = this.articulosEliminados.find(a => (a.ID || a.id || a.Id) === articuloId);
            if (articulo) {
                this.confirmarAccionSwal(articulo, 'eliminar');
            }
        },

        restaurarArticulo: function(articulo) {
            this.confirmarAccionSwal(articulo, 'restaurar');
        },

        volver() {
            window.location.href = 'configuracion';
        },

        redirect(articulo) {
            const articuloId = articulo.ID || articulo.id || articulo.Id;
            if (!articuloId) {
                this.showNotification("No se encontró ID del artículo", "error");
                return;
            }
            const url = `articulo-eliminado?id=${articuloId}`;
            window.location.href = url;
        },
        vaciar: async function() {
            if (!window.isUserAuthenticated()) {
                Swal.fire({
                    title: '¡Debes iniciar sesión!',
                    text: 'Necesitas iniciar sesión para vaciar la papelera',
                    icon: 'warning',
                    confirmButtonText: 'Iniciar sesión'
                }).then(() => {
                    window.location.href = './login';
                });
                return;
            }
            
            try {
                const result = await Swal.fire({
                    title: '¿Vaciar Papelera?',
                    html: 'Esto eliminará <strong>definitivamente</strong> todos los bloguis de la papelera (últimos 30 días).',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, vaciar',
                    cancelButtonText: 'Cancelar',
                    allowOutsideClick: false,
                    customClass: {
                        confirmButton: 'swal2-confirm-delete',
                        cancelButton: 'swal2-cancel-button-default'
                    },
                    buttonsStyling: false
                });

                if (result.isConfirmed) {
                    let response = await axios.post(`${global_apiserver}/public/blogui/vaciar_papelera?ID_USUARIO=${window.BLOGUI_USER_ID}`);

                    if (response.data.response === 'success') {
                        this.articulosEliminados = []; // limpiar tabla
                        Swal.fire({
                            title: '¡Éxito!',
                            text: 'La papelera fue vaciada correctamente',
                            icon: 'success',
                            toast: true,
                            position: 'top-right',
                            showConfirmButton: false,
                            timer: 2000,
                            background: '#F1928D',
                            color: '#fff',
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            html: response.data.message || 'No se pudo vaciar la papelera',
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
                    text: 'Ocurrió un problema al vaciar la papelera',
                    icon: 'error'
                });
            }
        }

    }
});
