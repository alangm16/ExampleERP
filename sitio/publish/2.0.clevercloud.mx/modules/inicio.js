axios.defaults.headers.common['token'] = global_token

let app = new Vue({
    el: '#app',
    data: {
        global_public_repo,
        projects: null,
        project: {},
        current_project: 0,
        name: '',
        email: '',
        phone: '',
        message: '',
        lead: {txtNombreCompleto: '',}
    },
    mounted() {
        this.projects = global_projects;
    },
    methods: {
        changeValues(index) {
            if (index < 0)
                index = this.projects.length - 1
            if (index > this.projects.length - 1)
                index = 0
            this.project = this.projects[index]
            this.current_project = index
        },
        openModal(index) {
            this.changeValues(index)
            document.querySelector('.custom-modal').classList.add('custom-modal-open')
            const topScroll = window.pageYOffset || document.documentElement.scrollTop
            const leftScroll = window.pageXOffset || document.documentElement.scrollLeft
            window.onscroll = () => {
                window.scrollTo(leftScroll, topScroll)
            }
        },
        closeModal() {
            document.querySelector('.custom-modal').classList.remove('custom-modal-open')
            window.onscroll = () => {}
        },
        sendMessage() {
            let params = '?'
            params += 'nombre=' + this.name
            params += '&apellidos=' + ''
            params += '&celular=' + this.phone
            params += '&correo=' + this.email
            params += '&mensaje=' + this.message.replace(/\n/g, '<br/>')
            axios.get(`${global_apiserver}/public/website/sendmail/${params}`)
                .then(response => {
                    if (response.data.response == 'ok') {
                        Swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success')
                        this.name = ''
                        this.email = ''
                        this.phone = ''
                        this.message = ''
                    }
                })
                .catch(error => {
                    console.error(error)
                })
        },
        sendLead() {
            //alert(this.lead.txtNombreCompleto);
            let params = '?'
            params += 'nombre=' + this.lead.txtNombreCompleto
            params += '&apellidos=' + ''
            params += '&celular=' + this.lead.txtWhatsapp
            params += '&correo=' + this.lead.txtEmail
            params += '&mensaje=' + this.lead.txtEmpresa + "<br>%0A" + this.lead.txtRol
            axios.get(`${global_apiserver}/public/website/sendmail/${params}`)
                .then(response => {
                    if (response.data.response == 'ok') {
                        Swal.fire('¡Gracias!', 'En breve nos pondremos en conctacto con', 'success').then(function() {
                            window.location = "./gracias-por-tu-mensaje";
                        });
                    }
                })
                .catch(error => {
                    console.error(error)
                })
        },
    },
})
