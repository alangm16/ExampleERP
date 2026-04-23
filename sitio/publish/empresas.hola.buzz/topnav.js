axios.defaults.headers.common['token'] = global_token;

const topnavApp = new Vue({
    el: '#vue-topnav',
    data: {
        nombreUsuario: '',
        fotoProfile: '',
        permalink: '',
        idEmpresa: '',
        colorEmpresa: window.colorEmpresa,
        permalinkEmpresa: window.permalinkEmpresa,
        colorSecundario: window.colorSecundario,
        logoEmpresa: '',
        id_usuario: null,
        permalinkProfile : ""
    },
    computed: {
        rgbaColorEmpresa() {
            return this.convertHexToRgba(this.colorEmpresa, 0.7); // 0.7 es el nivel de transparencia
        }
    },
    async mounted() {
        this.permalink = localStorage.getItem('permalinkUsuario') ;
        // Si no hay permalink en el localstorage lo saca de la url
        if(!this.permalink){
            const url = window.location.href;
            const partesUrl = url.split("/");
            this.permalink = partesUrl[partesUrl.length - 1];
        }
        await this.getUser();
    },
    methods: {
        //Informacion del usuario
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            this.nombreUsuario = resUser.data.data.NOMBRE
            this.fotoProfile = resUser.data.data.FOTO
            this.idEmpresa = resUser.data.data.EMPRESA_ID
            this.id_usuario = resUser.data.data.ID
            this.permalinkProfile = resUser.data.data.PERMALINK_PROFILE
            localStorage.setItem("ID_USUARIO", this.id_usuario);
            if (this.fotoProfile) {
                $(".img-profile").attr("src", `${global_public_repo}/${this.fotoProfile}`);
            }else{
                $(".img-profile").attr("src",'../assets/images/profile/no-profile.png')
            }
            this.logoEmpresa = resUser.data.data.LOGO_EMPRESA
            if (this.logoEmpresa) {
                $(".logo-empresa").attr("src", `${global_public_repo}/${this.logoEmpresa}`);
            }

            // Guardar datos en localStorage
            localStorage.setItem('logoEmpresa', this.logoEmpresa);
            // localStorage.setItem('idEmpresa', this.idEmpresa);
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
        },
        //aplicar color de la empresa al pasar sobre el boton
        applyHoverColor(event) {
            event.target.style.color = '#3674f5';
        },
        removeHoverColor(event) {
            event.target.style.color = '';
        },
        openSidebar() {
            const mainWrapper = document.querySelector('#main-wrapper');
            mainWrapper.classList.add('show-sidebar');
        },
        logout(){
            window.localStorage.removeItem('permalinkUsuario')
            window.location.href = '../login/' + this.permalinkEmpresa + '?logout=true'
        }
    }
});
