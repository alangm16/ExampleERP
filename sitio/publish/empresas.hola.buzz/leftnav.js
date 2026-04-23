axios.defaults.headers.common['token'] = global_token;

const leftnavApp = new Vue({
    el: '#vue-leftnav',
    data: {
        permalink: '',
        permalinkUsuario: '',
        logoEmpresa: '',
        colorEmpresa: window.colorEmpresa,
        logoNullCompara: '',
    },
    async mounted() {
        this.permalink = this.getPermalinkFromURL();
        this.permalinkUsuario = localStorage.getItem('permalinkUsuario');
        await this.getLogoEmpresa();
    },
    methods: {
        //Trae el logo de la empresa
        async getLogoEmpresa() {
            try {
                let resGetEmpresa = await axios.get(`${global_apiserver}/public/buzzmexico/empresa/?permalink=${permalink}`);
                if (resGetEmpresa.data.response === 'success') {
                    this.logoEmpresa = `${global_reposerver}/public/${resGetEmpresa.data.data.LOGO_EMPRESA_PERFIL}`;
                    this.logoNullCompara = `${global_reposerver}/public/null`;
                }
            } catch (error) {
                console.error('Error al obtener los datos de la empresa:', error);
            }
        },        
        getPermalinkFromURL() {
            const url = window.location.href;
            const permalink = url.split('/').pop(); // Extrae el permalink de la URL
            return permalink;
        },
        applyHoverColor(event) {
            event.target.style.color = '#3674f5';
        },
        removeHoverColor(event) {
            event.target.style.color = '';
        },
        removeSidebar() {
            const mainWrapper = document.querySelector('#main-wrapper');
            mainWrapper.classList.remove('show-sidebar');
        }
    }
});
