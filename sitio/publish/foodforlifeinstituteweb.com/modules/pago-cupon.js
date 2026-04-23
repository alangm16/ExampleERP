axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        categoria: '',
        // id_pago = '',
        validarWhatsApp: false,
        whatsappWeb: false,
        whatsappQR: false,
        showModal: false,
        pago: {},
        repo: '',
        whatsapp: {}
    },

    async mounted()
    {
        if(id_pago) this.id_pago = id_pago;
        await this.getPago();
        await this.getUsuarioPublico();
        this.repo = repo;
    },

    methods:
    {
        async getPago()
        {
            let respPago = await axios.get(`${global_apiserver}/public/cursos/inscripcion/usuario/?inscripcion=${this.id_pago}`)
            if(respPago.data.response === 'success' && respPago.data.data)
            {
                this.pago = respPago.data.data;
            }
            else
            {
                respPago = await axios.get(`${global_apiserver}/public/webinars/inscripcion/usuario/?inscripcion=${this.id_pago}`)
                if(respPago.data.response === 'success')
                {
                    this.pago = respPago.data.data;
                }
            }
        },

        async getUsuarioPublico()
        {
            if(!this.pago.ID_USUARIO_PUBLICO)
            {
                console.log('no tiene usuario publico');
                await this.insertUsuarioPublico();
            }
            //no hay necesidad?
            console.log('enviar email');
            await this.sendEmailBienvenida();
        },

        async sendEmailBienvenida()
        {
            const post_data = {
                NOMBRE_CURSO: this.pago.NOMBRE,
                FECHA_INICIO: this.pago.FECHA_INICIO
            };
            const respEmail = await axios.post(`${global_apiserver}/public/website/email_usuario_publico/?correo=${this.pago.EMAIL}&template=bienvenida`, post_data);
            if(respEmail.data.response === 'success')
            {
                await this.showAlert(
                {
                    icon: 'success',
                    title: '¡Su inscripción al curso ha sido exitosa!',
                    text: 'Se ha enviado un correo de bienvenida, y en caso de ser un nuevo usuario un correo para verificar su cuenta y establecer su contraseña.'
                });
            }
        },

        async insertUsuarioPublico()
        {
            const post_data = {
                NOMBRE: this.pago.USUARIO,
                EMAIL: this.pago.EMAIL,
                TELEFONO: this.pago.TELEFONO,
                APELLIDOS: this.pago.APELLIDO
            };
            console.log(post_data);
            const respUsuarioPublico = await axios.post(`${global_apiserver}/public/webinars/post/usuario_publico_webinar/`, post_data);
        },

        async showAlert(opts)
        {
            await Swal.fire(opts);
        },

        async actualizarWhatsapp()
        {
            this.whatsapp.GRUPO_WHATSAPP = "1";
            this.whatsapp.ID = this.id_pago;
            await axios.put(global_apiserver + '/public/webinars/inscripcion/grupo_whatsapp/', this.whatsapp).then(function(response)
                {
                    console.log(response);
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        }
    }
});
