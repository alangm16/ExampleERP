axios.defaults.headers.common['token'] = global_token;

const appLogin = new Vue({
    el: '#login-empresa',
    data: {
        empresa: "mi-empresa",
        dataEmpresa: {},
        logoFormulario: '',
        tamanoLogo: '',
        colores_degradado: [],
        status: status || 'access',
        email: '',
        permalinkEmpresa: '',
        colorSecundario: '',
        colorEmpresa: '',
        idEmpresa : 0,
    },
    async mounted() {
        await this.getEmpresa();
    },
    watch: {
        status(newStatus) {
            this.changeStatusLogin(newStatus);
        }
    },
    methods: {
        //Cambia el status de formulario
        toggleStatus() {
            this.status = (this.status === 'access') ? 'forget-password' : 'access';
        },
        changeStatusLogin(newStatus) {
            if (newStatus === 'forget-password') {

            } else if (newStatus === 'access') {

            }
        },
        async login(e) {
            try {
                e.preventDefault();
                if (this.status === "forget-password") {
                    this.recuperaPassword();
                } else {
                    document.querySelector('form').submit();
                }
            } catch (err) {
                console.log(err);
            }
        },
        async recuperaPassword() {
            // Lógica para recuperar contraseña
            const url = `${global_apiserver}/public/usuarios/get/usuario/?email=${this.email}`;
            const resResetPassword = await axios.get(url);
            console.log(resResetPassword);
            if (resResetPassword.data.response === 'success') {
                const data = resResetPassword.data.data;
                const sendEmail = await this.sendEmail(data);

                if (sendEmail.data.response === 'success') {
                    await this.showAlert({
                        icon: 'success',
                        title: 'Correo enviado',
                        text: 'Hemos enviado un correo para recuperar tu contraseña',
                    });
                }
            } else {
                await this.showAlert({
                    icon: 'error',
                    title: 'Correo invalido',
                    text: 'Revisa que tu correo sea valido',
                });
            }
        },
        async sendEmail(data) {
            let url = `${global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.email}`
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=${data.ID_TEMPLATE_MAILJET}&einstancia=${data.EMAIL_INSTANCIA}`;

            const resSendEmail = await axios.get(url);

            return resSendEmail;
        },
        //Informacio de la empresa
        async getEmpresa() {
            try {
                let resGetEmpresa = await axios.get(`${global_apiserver}/public/buzzmexico/empresa/?permalink=${permalink}`);
                if (resGetEmpresa.data.response === 'success') {
                    this.dataEmpresa = resGetEmpresa.data.data;
                    //Busca el logo de la empresa
                    this.logoFormulario = `${global_reposerver}/public/${this.dataEmpresa.LOGO_FORMULARIO}`;
                    this.tamanoLogo = this.dataEmpresa.TAMANO_LOGO || 100;
                    this.colores_degradado = JSON.parse(this.dataEmpresa.COLORES_DEGRADADO || '[]');
                    this.coloresFondo();
                    this.colorSecundario = resGetEmpresa.data.data.COLOR_SECUNDARIO;
                    this.permalinkEmpresa = resGetEmpresa.data.data.PERMALINK;
                    this.colorEmpresa = resGetEmpresa.data.data.COLOR;
                    this.idEmpresa = resGetEmpresa.data.data.ID;
        
                    // Guardar datos en localStorage
                    localStorage.setItem('colorSecundario', this.colorSecundario);
                    localStorage.setItem('permalinkEmpresa', this.permalinkEmpresa);
                    localStorage.setItem('colorEmpresa', this.colorEmpresa);
                    localStorage.setItem('logoFormulario', this.logoFormulario);
                    localStorage.setItem('permalink', permalink);
                    localStorage.setItem('idEmpresa', this.idEmpresa);
                }
            } catch (error) {
                console.error('Error al obtener los datos de la empresa:', error);
            }
        },
        //Colorea el fondo del login con los colores de la empresa
        coloresFondo() {
            if (this.colores_degradado.length >= 6) {
                const style = document.createElement('style');
                style.innerHTML = `
                     #login-empresa{
                         background:  rgb(236, 243, 253)
                    }
                `;
                document.head.appendChild(style);
            }
            console.log(this.colores_degradado)
        },
        async showAlert(opts) {
            return await Swal.fire(opts);
        },
    }
});