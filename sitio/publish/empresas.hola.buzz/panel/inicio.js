axios.defaults.headers.common['token'] = global_token;

const App = new Vue({
    el: '#vue-inicio',
    data: {
        permalink: '',
        colorEmpresa: window.colorEmpresa,
        idEmpresa: window.localStorage.getItem('idEmpresa'),
        num_usuarios: '',
    },
    computed: {
        rgbaColorEmpresa() {
            return this.convertHexToRgba(this.colorEmpresa, 0.2); // 0.2 es el nivel de transparencia
        }
    },
    async mounted() {
        await this.getUsuariosEmpresa();
        this.permalink = this.getPermalinkFromURL();
        if (!localStorage.getItem('permalinkUsuario')) {
            localStorage.setItem('permalinkUsuario', this.permalink);
        }
    },
    methods: {
        //Cuenta los usuario de la empresa
        async getUsuariosEmpresa() {
            try {
                let resGetUsuariosEmpresa = await axios.get(`${global_apiserver}/public/buzzmexico/usuarios/por_empresa/?idEmpresa=${this.idEmpresa}`);
                this.num_usuarios = resGetUsuariosEmpresa.data.TOTAL_USUARIOS
            } catch (error) {
                console.error('Error al obtener los datos de la empresa:', error);
            }
        },
        getPermalinkFromURL() {
            const url = window.location.href;
            const permalink = url.split('/').pop(); // Extrae el permalink de la URL
            return permalink;
        },
        convertHexToRgba(hex, alpha) {
            let r = parseInt(hex.slice(1, 3), 16);
            let g = parseInt(hex.slice(3, 5), 16);
            let b = parseInt(hex.slice(5, 7), 16);
            return `rgba(${r}, ${g}, ${b}, ${alpha})`;
        }
    }
});
