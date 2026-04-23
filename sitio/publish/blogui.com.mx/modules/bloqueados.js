axios.defaults.headers.common['token'] = global_token;
if (typeof window.GLOBAL_SESION !== 'undefined') {
    axios.defaults.headers.common['sesion'] = window.GLOBAL_SESION;
}

function initAppBloq(){
if (!document.getElementById('appBloqueados')) return;
window.appBloq = new Vue({
    el: '#appBloqueados',
    data: {
        global_apiserver: window.global_apiserver || '/api',
        global_reposerver: window.global_reposerver || '',
        busqueda: '',
        mostrarResultados: false,
        resultadosBusqueda: [],
        seleccionado: null,
        bloqueados: [],
        cargando: false,
    },
    methods: {
        notifySuccess: function(msg){
            if (window.toastr && typeof window.toastr.success === 'function') {
                window.toastr.success(msg);
            } else {
                Swal.fire({
                    title: '<strong>Correcto</strong>',
                    html: `<p>${msg}</p>`,
                    icon: 'success',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 2500,
                    background: '#F1928D',
                    color: '#ffffff'
                });
            }
        },
        notifyError: function(msg){
            if (window.toastr && typeof window.toastr.error === 'function') {
                window.toastr.error(msg);
            } else {
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: `<p>${msg}</p>`,
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 2500,
                    background: '#F1928D',
                    color: '#ffffff'
                });
            }
        },
        volverMenu: function() {
            window.location.href = './configuracion';
        },

        formatFecha: function (fecha) {
            if(!fecha) return '';
            var d = new Date(fecha.replace(' ', 'T'));
            var dd = String(d.getDate()).padStart(2, '0');
            var mm = String(d.getMonth()+1).padStart(2, '0');
            var yyyy = d.getFullYear();
            return dd + '/' + mm + '/' + yyyy;
        },

        buscarUsuarios: async function() {
            this.mostrarResultados = false;
            this.resultadosBusqueda = [];
            
            // Si se borra el texto, limpiar la selección
            if(!this.busqueda || this.busqueda.trim().length < 2) {
                this.seleccionado = null;
                return;
            }

            // Reusar el mismo endpoint de búsqueda general del header
            let searchTerm = this.busqueda.trim();
            if (searchTerm.startsWith('#')) searchTerm = searchTerm.substring(1);

            let usuario_id = null;
            if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                usuario_id = window.BLOGUI_USER_ID;
            }

            const url = `${this.global_apiserver}/public/blogui/buscar?s=${encodeURIComponent(searchTerm)}${usuario_id?`&usuario_id=${usuario_id}`:''}`;
            const resp = await axios.get(url);
            
            if(resp.data) {
                // Tomar únicamente autores/usuarios como en header
                let autores = resp.data.autores || [];
                
                // Asegurar que autores sea un array
                if (!Array.isArray(autores)) {
                    // Si es un objeto, convertir a array
                    if (typeof autores === 'object' && autores !== null) {
                        autores = Object.values(autores);
                    } else {
                        autores = [];
                    }
                }
                
                // Excluirme de los resultados
                if (window.BLOGUI_USER_ID) {
                    autores = autores.filter(a => a.ID != window.BLOGUI_USER_ID);
                }
                this.resultadosBusqueda = autores.map(a => ({
                    ID: a.ID,
                    NOMBRE: a.NOMBRE,
                    USUARIO: a.USUARIO,
                    FOTO_PERFIL: a.FOTO_PERFIL,
                    SEGUIDORES: a.SEGUIDORES || 0,
                    INSIGNIA: a.INSIGNIA || '0'
                })).slice(0, 10);
                this.mostrarResultados = this.resultadosBusqueda.length > 0;
            }
        },

        seleccionarUsuario: function(user) {
            if (window.BLOGUI_USER_ID && user && user.ID == window.BLOGUI_USER_ID) {
                this.notifyError('No puedes bloquearte a ti mismo');
                return;
            }
            this.seleccionado = user;
            this.busqueda = '@' + user.USUARIO;
            this.mostrarResultados = false;
            
            // Highlight the selected text
            this.$nextTick(() => {
                const input = this.$refs.inputBusqueda;
                if (input) {
                    input.focus();
                    input.select();
                }
            });
        },

        bloquearSeleccion: async function() {
            if(!this.seleccionado || !window.BLOGUI_USER_ID) {
                this.notifyError('Por favor selecciona un usuario para bloquear');
                return;
            }
            
            if (this.seleccionado.ID == window.BLOGUI_USER_ID) {
                this.notifyError('No puedes bloquearte a ti mismo');
                return;
            }

            // Verificar si el usuario ya está bloqueado
            const yaBloqueado = this.bloqueados.find(b => b.USUARIO_ID == this.seleccionado.ID);
            if (yaBloqueado) {
                this.notifyError('Este usuario ya está bloqueado');
                return;
            }

            const result = await Swal.fire({
                title: '<strong>¿Bloquear usuario?</strong>',
                html: `<p>¿Estás seguro de que quieres bloquear a <strong>@${this.seleccionado.USUARIO}</strong>?</p><p>El usuario no podrá ver tu contenido ni interactuar contigo.</p><p><small>También se eliminarán las relaciones de seguimiento mutuo.</small></p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F1928D',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, bloquear',
                cancelButtonText: 'Cancelar'
            });

            if(result.isConfirmed) {
                await this.bloquearUsuario();
            }
        },

        bloquearUsuario: async function() {
            const payload = {
                ID_USUARIO_QUE_BLOQUEA: window.BLOGUI_USER_ID,
                ID_USUARIO_BLOQUEADO: this.seleccionado.ID
            };
            const url = `${this.global_apiserver}/public/blogui/bloquear_usuario/`;
            const resp = await axios.post(url, payload);
            if(resp.data && resp.data.response === 'success') {
                this.notifySuccess('Usuario bloqueado y relaciones de seguimiento eliminadas');
                this.seleccionado = null;
                this.busqueda = '';
                this.cargarBloqueados();
            } else {
                const errorMsg = resp.data && resp.data.message ? resp.data.message : 'No se pudo bloquear';
                this.notifyError(errorMsg);
            }
        },

        confirmarDesbloqueo: async function(row) {
            const result = await Swal.fire({
                title: '¿Estás Seguro?',
                text: '¿Quieres desbloquear a este usuario?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F1928D',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, desbloquear',
                cancelButtonText: 'Cancelar'
            });

            if(result.isConfirmed) {
                await this.desbloquear(row);
            }
        },

        desbloquear: async function(row) {
            const payload = {
                ID: row.ID,
                ID_USUARIO_QUE_BLOQUEA: window.BLOGUI_USER_ID,
                ID_USUARIO_BLOQUEADO: row.USUARIO_ID
            };
            const url = `${this.global_apiserver}/public/blogui/desbloquear_usuario/`;
            const resp = await axios.put(url, payload);
            if(resp.data && resp.data.response === 'success') {
                this.notifySuccess('Usuario desbloqueado');
                this.cargarBloqueados();
            } else {
                this.notifyError('No se pudo desbloquear');
            }
        },

        cargarBloqueados: async function() {
            if(!window.BLOGUI_USER_ID) return;
            const url = `${this.global_apiserver}/public/blogui/usuarios_bloqueados/?ID_USUARIO=${window.BLOGUI_USER_ID}`;
            const resp = await axios.get(url);
            if(resp.data && resp.data.response === 'success') {
                this.bloqueados = (resp.data.data || []).map(x => ({
                    ID: x.ID,
                    FECHA_CREACION: x.FECHA_CREACION,
                    FECHA_ACTUALIZACION: x.FECHA_ACTUALIZACION,
                    USUARIO_ID: x.USUARIO_ID,
                    NOMBRE: x.NOMBRE,
                    USUARIO: x.USUARIO,
                    FOTO_PERFIL: x.FOTO_PERFIL
                }));
            } else {
                this.bloqueados = [];
            }
        }
    },
    mounted: async function() {
        await this.cargarBloqueados();
        document.addEventListener('click', (e) => {
            const container = this.$el.querySelector('.search-wrapper');
            if(container && !container.contains(e.target)) this.mostrarResultados = false;
        });
    }
});
}

if (window.Vue) {
    initAppBloq();
} else {
    document.addEventListener('DOMContentLoaded', initAppBloq);
}


