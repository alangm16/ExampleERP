axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        categoria: '',
        // id_pago : '',
        pago: {},
        pago2: {},
        tipo_curso: '',
        es_congreso: false,
        validarWhatsApp: false,
        whatsappWeb: "",
        whatsappQR: "",
        whatsapp: {},
        global_public_repo: "",
        showModal: false,
        id_webinar: 0,
    },

    async mounted()
    {
        if(id_pago) this.id_pago = id_pago;
        if(global_public_repo) this.global_public_repo = global_public_repo;
        await this.getValidar();
        this.getPago();
    },

    methods:
    {
        async getValidar()
        {
            const respPago = await axios.get(`${global_apiserver}/public/webinars/inscripcion/webinar-curso/?inscripcion=${this.id_pago}`)
            this.id_webinar = respPago.data.ID;
            await this.send_correo_bienvenida_congreso(this.id_webinar);
            if(respPago.data.ID_CURSO != null || respPago.data.ID_WEBINAR != null)
            {
                await this.esCongreso(respPago.data.ID_WEBINAR);
                await this.getPagoCurso();
                this.tipo_curso = this.es_congreso ? 'bienvenida-congreso' : 'bienvenida';
                let post_data = await {
                    NOMBRE_CURSO: this.pago.NOMBRE,
                };
                await this.getUsuarioPublico(post_data);
            }
            else
            {
                await this.getPago();
                this.tipo_curso = this.es_congreso ? 'bienvenida-congreso' : 'bienvenida';
                let post_data = {
                    NOMBRE_CURSO: this.pago.NOMBRE,
                    FECHA_INICIO: this.pago.FECHA_INICIO
                };
                await this.getUsuarioPublico(post_data);
            }

            this.send_meta_event();
        },

        async send_correo_bienvenida_congreso(id_curso)
        {
            const resp = await axios.post(`${global_apiserver}/public/webinars/correo_bienvenida_congreso/?id=${id_curso}`);
            this.es_congreso = resp.data.data;
        },

        async esCongreso(id_curso)
        {
            const resp = await axios.get(`${global_apiserver}/public/webinars/comprobar_congreso/?id=${id_curso}`);
            this.es_congreso = resp.data.data;
        },

        async getPagoCurso()
        {
            const respPago = await axios.get(`${global_apiserver}/public/webinars/inscripcion/curso-datos/?inscripcion=${this.id_pago}`);
            this.pago = respPago.data;
        },

        async getPago()
        {
            const respPago2 = await axios.get(`${global_apiserver}/public/webinars/inscripcion/usuario/?inscripcion=${this.id_pago}`)
            await this.esCongreso(respPago2.data.data.ID_WEBINAR);
            if(respPago2.data.response === 'success')
            {
                this.pago2 = respPago2.data.data;
            }
        },

        async getUsuarioPublico(post_data)
        {
            if(!this.pago.ID_USUARIO_PUBLICO)
            {
                //console.log('no tiene usuario publico');
                await this.insertUsuarioPublico();
            }
            //no hay necesidad?
            await this.sendEmailBienvenida(post_data);
        },

        async sendEmailBienvenida(post_data)
        {
            let respEmail = await axios.post(`${global_apiserver}/public/website/email_usuario_publico/?correo=${this.pago.EMAIL}&template=${this.tipo_curso}`, post_data);
            if(respEmail.data.response === 'success')
            {
                //console.log(respEmail);
                await this.showAlert(
                {
                    icon: 'success',
                    title: '¡Su inscripción al curso ha sido exitosa!',
                    text: 'Se ha enviado un correo de bienvenida'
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
                })
                .catch(function(error)
                {
                });
        },

        async send_meta_event()
        {
            if(window.location.hostname == 'alumnas.foodforlifeinstitute.com')
            {
                try
                {
                    const resUsuario = await axios.get(`${global_apiserver}/public/webinars/get_data_user_by_id/?email=${this.pago.EMAIL}`);
                    const usuario = resUsuario.data.data[0];
                    if(!usuario)
                    {
                        console.warn('Usuario no encontrado para enviar a Meta.');
                        return;
                    }
                    const evento = {
                        tipo_evento: "Purchase",
                        event_time: Math.floor(Date.now() / 1000),
                        nombre: usuario.NOMBRE || "",
                        apellido: usuario.APELLIDO || "",
                        email: usuario.EMAIL || "",
                        telefono: usuario.TELEFONO || "",
                        fecha_nacimiento: usuario.FECHA_NACIMIENTO || "",
                        url_origen: "https://alumnas.foodforlifeinstitute.com",
                        action_source: "Website",
                    };
                    const resMeta = await axios.post(`${global_apiserver}/public/webinars/send_meta_event/`, evento);
                }
                catch (error)
                {
                    console.error("Error en send_meta_event:", error);
                }
            }
        }
    }
});
