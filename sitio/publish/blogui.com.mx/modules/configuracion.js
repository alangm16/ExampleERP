axios.defaults.headers.common['token'] = global_token; // for all requests

let appConfig = new Vue({
    el: '#appConfiguracion',
    data: {
        seccionActiva: '',
        modalVisible: false
    },
    mounted: async function() {
        // Verificar si las variables de sesión ya están disponibles
        if (window.isBloguiSessionReady()) {
            console.log('se inició el vue');
            const urlParams = new URLSearchParams(window.location.search);
            const seccion = urlParams.get('seccion');
            if (seccion && ['perfil', 'idioma', 'politicas', 'contacto', 'eliminados', 'bloqueados', 'preferencias', 'actividad'].includes(seccion)) {
                this.seccionActiva = seccion;
            }
        } else {
            // Esperar a que las variables de sesión estén disponibles
            window.waitForBloguiSession(() => {
                const urlParams = new URLSearchParams(window.location.search);
                const seccion = urlParams.get('seccion');
                if (seccion && ['perfil', 'idioma', 'politicas', 'contacto', 'eliminados', 'bloqueados', 'preferencias', 'actividad'].includes(seccion)) {
                    this.seccionActiva = seccion;
                }
            });
        }
    },
    methods: {
        volverMenu() {
            this.seccionActiva = '';
            history.pushState({}, document.title, window.location.pathname);
        },
        abrirModal() {
            this.modalVisible = true;
            document.body.style.overflow = 'hidden';
        },
        cerrarModal() {
            this.modalVisible = false;
            document.body.style.overflow = 'auto';
        },
        irABloqueados() {
            window.location.href = 'bloqueados';
        },
        irASoporte() {
            window.location.href = 'soporte';
        },
        irAPerfil() {
            window.location.href = 'confi-perfil';
            },
        Eliminados(){
            window.location.href = 'eliminados';
        },
            Politicas() {
            window.location.href = 'politicas';
        },
        
    }
});