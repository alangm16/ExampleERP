axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content', 
    data: {
        bundleId: 0,
        bundle: {},
        allBundles: [],
        cursos: [],
        response_cupon: {},
        cupon: {},
        usuario: {},
        pago:"",
        precio: [],
        paga_con:null,
        cambio: null,
        costo:"",
        folio:"",
        banco:"",
        cuenta:"",
        referencia:"",
        tipo:"",
        tipo_pago:"",
        validacion_usuario: false,
    },
    watch: {
        usuario: {
            handler() {
                this.validarUsuario();
            },
            deep: true,
        }
    },
    mounted:function(){
        console.log("Ok Vue.js");
        this.obtener_bundles ();
        if(bundleId) {
            this.bundleId = bundleId;
            this.obtener_bundle_seleccionado();
        }
    },

    methods: {
        cursoInscrito: async function(cursoId, isCourse) {
            try {
                const url = isCourse ? '/private/cursos/validar_compra_repetida/?usuario=' + this.usuario.ID + '&curso=' + cursoId
                    : '/private/webinars/validar_compra_repetida/?usuario=' + this.usuario.ID + '&webinar=' + cursoId;
                const response = await axios.get(GLOBAL_APISERVER + url);
                const enrolled = response.data.response === 'success';
                return enrolled;
            } catch (error) {
                console.error(error);
            }
        },
         
        // buscar_cupon: function(){
            
        //     this.precio.TOTAL =this.precio.COSTO;
        //     axios
        //     .get(GLOBAL_APISERVER + '/private/cursos/cupon_by_name/?cupon='+this.cupon.NOMBRE)
        //     .then(response => {
        //        /*  console.log(response); */
        //         if(response.data.response === "success"){
        //             this.cupon= {};
        //             this.response_cupon = {};
                
        //         this.cupon = response.data.data;
        //         this.cupon.VALIDAR=true;
        //         if(parseInt(this.precio.TOTAL) > this.cupon.MINIMO_COMPRA){
        //         if(this.cupon.TIPO == 'cantidad' ){
        //         this.precio.TOTAL = this.precio.TOTAL-this.cupon.VALOR;
        //         this.precio.porcentaje= parseFloat(this.cupon.VALOR).toFixed(2);
        //         this.precio.TOTAL=parseFloat(this.precio.TOTAL).toFixed(2);
        //          if(this.precio.TOTAL == 0) {this.pago="5"; this.obtener_tipo()}
        //         }else{
        //             this.precio.porcentaje =  (this.precio.TOTAL*this.cupon.VALOR)/100;
                    
        //             this.precio.TOTAL  = this.precio.TOTAL-this.precio.porcentaje;
        //             this.precio.porcentaje= parseFloat(this.precio.porcentaje).toFixed(2);
        //             this.precio.TOTAL=parseFloat(this.precio.TOTAL).toFixed(2);
        //             if(this.precio.TOTAL == 0) {this.pago='5'; this.obtener_tipo();}
        //         }
        //     }else{
        //         this.cupon= {};
        //         this.cupon.VALIDAR=false;
        //         this.cupon.TEXTO="no se cumple mínimo de compra";
        //      }

        //     }else{
        //         this.cupon= {};
        //         this.cupon.VALIDAR=false;
        //         if(response.data.response === "warning") {
        //             this.response_cupon.response = "warning";
        //             this.response_cupon.message = response.data.message;
        //         }
        //      }
        //     })
        //     .catch(function (error) {
        //         console.log(error);
                
        //     })


        // },
        
        obtener_bundles: function() {
            axios
            .get(GLOBAL_APISERVER + '/private/webinars/buscar/bundles/')
            .then(response => {
                this.allBundles = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },

        obtener_bundle_seleccionado: function() {
            this.bundle = this.allBundles.find(b => b.ID === this.bundleId);
            const precio = Number(this.bundle.PRECIO);
            this.precio.PRECIO = precio;
            this.precio.CAMBIO = 0;
            this.precio.TOTAL = precio;
            this.costo= "$ " + precio;
            axios
            .get(GLOBAL_APISERVER + '/private/webinars/buscar/bundle/cursos/?ID=' + this.bundleId)
            .then(response => {
                this.cursos = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },

        obtener_cambio: function() {
            this.cambio=this.paga_con-this.precio.TOTAL;
            this.cambio=parseFloat(this.cambio).toFixed(2);
        },

        obtener_tipo: function() {
            
            if(this.pago=="1")
            {
                this.tipo="Efectivo"
                this.tipo_pago=""
                
            }
            if(this.pago=="2")
            {
                this.tipo="Tarjeta"
                this.tipo_pago="Debito"
                
            }
            if(this.pago=="3")
            {
                this.tipo="Tarjeta"
                this.tipo_pago="Credito"
            }
            if(this.pago=="4")
            {
                this.tipo="Transferencia"
                this.tipo_pago=""
            }
            if(this.pago=="5")
            {
                this.tipo="Cupon"
                this.tipo_pago=""
            }
            
        },

        gestion_registro: async function(){
            //no hay usuario de webinar, guárdalo,
            if(!this.usuario.ID) {
                await this.guardar_usuario();
            //el usuario de webinar no tiene un id de usuario público
            } else if(!this.usuario.ID_USUARIO_PUBLICO) {
                await this.guardarUsuarioPublico(this.usuario);
            }
            Promise.all(
                this.cursos.map(c => this.cursoInscrito(c.ID, c.isCourse))
            )
            .then(isInscrito => {
                let cursosInscritos = [];
                this.cursos.forEach((curso, i) => {
                    if (isInscrito[i])
                        cursosInscritos.push(curso.NOMBRE);
                });
                if (cursosInscritos.length === 0)
                    this.insertar_pago();
                else
                    Swal.fire({
                        title: '¡Atención!',
                        html: `Este usuario ya esta inscrito a los siguientes cursos:<br>${cursosInscritos.join('<br>')}`,
                        icon: 'warning',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                    });
            })
            .catch(error => {
                console.log(error);
            });
        },

        guardar_usuario: async function() {
            let post_data = {
                NOMBRE: this.usuario.NOMBRE,
                APELLIDOS: '',
                EMAIL: this.usuario.EMAIL,
                TELEFONO: this.usuario.TELEFONO,
            }

            const respUsuario = await axios.post(GLOBAL_APISERVER + '/public/webinars/cliente/', post_data)
            //console.log("usuario webinar",respUsuario);
            if(respUsuario.data.response === 'success') {
                this.usuario.ID = respUsuario.data.id;
                await this.guardarUsuarioPublico(this.usuario)
            }
        },

        async guardarUsuarioPublico (usuario) {
            const post_data = {
                NOMBRE: usuario.NOMBRE,
                EMAIL: usuario.EMAIL,
                TELEFONO: usuario.TELEFONO,
            };
            //console.log(post_data);
            //ya maneja la inserción de un usuario público, o la actualización del usuario de webinar
            const respUsuarioPublico = await axios.post(
                `${GLOBAL_APISERVER}/public/webinars/post/usuario_publico_webinar/`,
            post_data);
            //console.log("usuario publico", respUsuarioPublico);
            this.restablecerContraseña_nuevo();
        },

        obtener_usuario_by_email: async function() {
            this.usuario.ID= null;
            this.usuario.ID_USUARIO_PUBLICO = null;
            const respGetUsuario = await axios.get(
                GLOBAL_APISERVER + '/private/webinars/cliente_val/?email='+this.usuario.EMAIL
            );
            if(respGetUsuario.data.response === 'success') {
                this.usuario = respGetUsuario.data.data;
            }
        },

        // uso_cupon:async function(id){
        //     let th = this;
        //     let put_data = {
        //         ID: id
        //     }
        //     await axios.put(`${GLOBAL_APISERVER}/private/cursos/cupon_uso/`,
        //     put_data) .then(function(response) {

        //     })
        //     .catch(function(error){
        //         console.log(error);
        //     });
        // },

        insertar_pago: async function() {
            let cupon = null;
            // if (this.cupon.ID) {
            //     cupon = {};
            //     cupon.CUPON = this.cupon.CUPON;
            //     cupon.TIPO = this.cupon.TIPO;
            //     cupon.VALOR = this.cupon.VALOR;
            //     await this.uso_cupon(this.cupon.ID);
            //     cupon = JSON.stringify(cupon);
            // }

            let post_data = {
                ID_BUNDLE: this.bundleId,
                ID_USUARIO: this.usuario.ID,
                TIPO_DE_PAGO: this.tipo,
                TOTAL: this.precio.TOTAL,
                PAGA_CON: this.paga_con,
                CAMBIO: this.cambio,
                TIPO_TARJETA: this.tipo_pago,
                FOLIO_BAUCHER: this.folio,
                BANCO: this.banco,
                CUENTA: this.cuenta,
                REFERENCIA: this.referencia,
                CUPON: cupon,
                LUGAR_INSCRIPCION: "panel"
            }

            const respPago = await axios.post(GLOBAL_APISERVER + '/private/webinars/inscribir/bundle/', post_data);
            console.log(respPago);
            if (respPago.data.response === 'success') {
                await this.showAlert({icon: 'success', title: '¡Excelente!', text: 'Usuario inscrito'});
                await this.sendEmailBienvenida();
                location.reload(true);
            } else if(respPago.data.response === 'warning') {
                await this.showAlert({icon: 'warning', title: 'Algo salió mal', text: respPago.data.message});
            } else {
                await this.showAlert({icon: 'error', title: 'Algo salió mal', text: respPago.data.message});
            }
        },

        async showAlert(opts) {
            return await Swal.fire(opts);
        },

        async sendEmailBienvenida() {
            const post_data = {
                NOMBRE_CURSO: this.bundle.NOMBRE,
            };
            const respEmail = await axios.post(
                `${GLOBAL_APISERVER}/public/website/email_usuario_publico/?correo=${this.usuario.EMAIL}&template=bienvenida-curso`,
            post_data);
            console.log(respEmail);
            if(respEmail.data.response === 'success') {
                await this.showAlert({
                    icon: 'success',
                    title: '¡Correo enviado!',
                    text: 'La inscripción fue exitosa, se ha enviado un email de bienvenida'
                });
            }
        },

        validarUsuario() {
            const emailRex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

            const validarEmail = emailRex.test(this.usuario.EMAIL);

            this.validacion_usuario = validarEmail &&
                                        this.usuario.TELEFONO?.length > 0 &&
                                        this.usuario.NOMBRE?.length > 0;
        },

        async restablecerContraseña() {
            if(!this.usuario.ID) {
                await this.guardar_usuario();
            } else if(!this.usuario.ID_USUARIO) {
                await this.guardarUsuarioPublico(this.usuario);
            }

            const url = `${GLOBAL_APISERVER}/public/usuarios/get/usuario/?email=${this.usuario.EMAIL}`;
            const resResetPassword = await axios.get(url);
            if(resResetPassword.data.response === 'success') {
                const data = resResetPassword.data.data;
                const sendMailPassword = await this.sendEmailRecuperarPassword(data);
                if(sendMailPassword.data.response === 'success') {
                    await this.showAlert({
                        icon: 'success',
                        title: 'Se ha enviado el correo',
                        text: 'Le hemos envíado un correo para recuperar su contraseña'
                    });
                } else {
                    await this.showAlert({
                        icon: 'error',
                        title: 'Algo salió mal',
                        text: 'No se ha envíado el correo, intente más tarde'
                    });
                }
            }
        },

        async restablecerContraseña_nuevo() {
            const url = `${GLOBAL_APISERVER}/public/usuarios/get/usuario/?email=${this.usuario.EMAIL}`;
            const resResetPassword = await axios.get(url);
            if(resResetPassword.data.response === 'success') {
                const data = resResetPassword.data.data;
                const sendMailPassword = await this.sendEmailRecuperarPassword(data);
            }
        },

        async sendEmailRecuperarPassword(data) {
            let url = `${GLOBAL_APISERVER}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.usuario.EMAIL}`
            console.log(data);
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3372685&einstancia=${data.EMAIL_INSTANCIA}&tipo=asignacion`;
            const resSendEmail = await axios.get(url);
            return resSendEmail;
        }
    }
});