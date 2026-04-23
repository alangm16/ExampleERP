axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        infoUsr: [],
        vista: false,
        upData: [],
        validacion: null,

        birthdate: '',
        email: '',
        phone: '',
        sexo: {'M': 'Masculino', 'F': 'Femenino', 'S': 'No Especificado'},
        city: '',
        country: '',
        
        // birthdateTimeout: null,
        emailTimeout: null,
        phoneTimeout: null,

        birthdateConsole: '',
        emailConsole: '',
        phoneConsole: '',
        chkTerminosSelected: false,
    },
    watch: {
        birthdate: function (newVal, oldVal) {
            // // Limpiar cualquier temporizador previo
            // clearTimeout(this.birthdateTimeout);
            // // Configurar un nuevo temporizador
            // this.birthdateTimeout = setTimeout(() => {
            //     console.log(`El valor de birthdate ha cambiado de ${oldVal} a ${newVal}`);
            // }, 1000);
            const birthdate = new moment(newVal)
            const hoy = new moment().startOf('day')
            if (birthdate > hoy) {
                this.validacionesInputs('birthdate', 2, 0)
            } else {
                this.validacionesInputs('birthdate', 1, 0)
            }

            if (newVal == '' || newVal == null || !newVal) {
                this.validacionesInputs('birthdate', 0, 2)
            } else {
                this.validacionesInputs('birthdate', 0, 1)
            }
            // console.log(birthdate, hoy)
            // console.log(`El valor de birthdate ha cambiado de ${oldVal} a ${newVal}`);
        },
        email: function (newVal, oldVal) {
            // clearTimeout(this.emailTimeout)
            // this.emailTimeout = setTimeout(() => {
            //     const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            //     if (emailRegex.test(newVal)) {
            //         this.validacionesInputs('email', 1, 0)
            //     } else {
            //         this.validacionesInputs('email', 2, 0)
            //     } 

            //     if (newVal == '' || newVal == null || !newVal) {
            //         this.validacionesInputs('email', 0, 2)
            //     } else {
            //         this.validacionesInputs('email', 0, 1)
            //     }
            // }, 1000)

            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (emailRegex.test(newVal)) {
                this.validacionesInputs('email', 1, 0)
            } else {
                this.validacionesInputs('email', 2, 0)
            } 

            if (newVal == '' || newVal == null || !newVal) {
                this.validacionesInputs('email', 0, 2)
            } else {
                this.validacionesInputs('email', 0, 1)
            }
        },
        phone: function (newVal, oldVal) {
            // clearTimeout(this.phoneTimeout)
            // this.phoneTimeout = setTimeout(() => {
            //     if (newVal.length === 12) {
            //         this.validacionesInputs('phone', 1, 0)
            //     } else {
            //         this.validacionesInputs('phone', 2, 0)
            //     }
    
            //     if (newVal == '' || newVal == null || !newVal) {
            //         this.validacionesInputs('phone', 0, 2)
            //     } else {
            //         this.validacionesInputs('phone', 0, 1)
            //     }
            // }, 1000)
            if (newVal.length === 12) {
                this.validacionesInputs('phone', 1, 0)
            } else {
                this.validacionesInputs('phone', 2, 0)
            }

            if (newVal == '' || newVal == null || !newVal) {
                this.validacionesInputs('phone', 0, 2)
            } else {
                this.validacionesInputs('phone', 0, 1)
            }
        },
    },
    mounted: async function () {
        await this.getInformacionUsr(window.email_golfhub)

        $("#phone").CcPicker();
        $("#phone").CcPicker("setCountryByCode", "mx");

        this.city = this.infoUsr.CIUDAD == "null" ? '' : this.infoUsr.CIUDAD
        this.country = this.infoUsr.PAIS == "null" ? '' : this.infoUsr.PAIS
    },
    methods: {
        async getInformacionUsr(email) {
            const res = await axios.get(`${global_apiserver}/public/golfhub/usuario/?email=${email}`)
            this.infoUsr = res.data.data

            // console.log(this.infoUsr)

            this.birthdate = this.infoUsr.FECHA_NACIMIENTO
            this.email = this.infoUsr.EMAIL
            this.infoUsr.CIUDAD = this.infoUsr.CIUDAD == "null" ? '' : this.infoUsr.CIUDAD
            this.infoUsr.PAIS = this.infoUsr.PAIS == "null" ? '' : this.infoUsr.PAIS
            this.phone = this.infoUsr.WHATSAPP.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})$/, "$2 $3 $4")

            let birthdate = new moment(this.infoUsr.FECHA_NACIMIENTO)

            this.infoUsr.FECHA_EDIT = birthdate.format('DD/MM/YYYY')
            
            this.infoUsr.WHATSAPP = this.infoUsr.WHATSAPP.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})$/, "$2 $3 $4")

            // if (this.infoUsr.CIUDAD.length < 5 || null) {
            //     this.infoUsr.CIUDAD = ''
            // }
            // if (this.infoUsr.PAIS.length < 5 || null) {
            //     this.infoUsr.CIUDAD = ''
            // }
        },
        formatearTelefono() {
            // Eliminar caracteres no numéricos
            let valor = this.phone.replace(/\D/g, "");
      
            // Limitar a 10 dígitos
            valor = valor.slice(0, 10);
      
            // Agregar espacios después de cada grupo
            if (valor.length > 6) {
              valor = valor.replace(/(\d{3})(\d{3})(\d{4})/, "$1 $2 $3");
            } else if (valor.length > 3) {
              valor = valor.replace(/(\d{3})(\d{3})/, "$1 $2");
            }
      
            // Actualizar el valor del modelo con el formato
            this.phone = valor;
        },
        validacionesInputs(tipo, op1, op2) {
            // let validacion = true
            if (tipo == 'birthdate') {
                if (op1 == 1) {
                    this.birthdateConsole = ''
                    this.validacion = true
                } else if (op1 == 2) {
                    this.birthdateConsole = 'Fecha Invalida'
                    this.validacion = false
                }

                if (op2 == 2) {
                    this.birthdateConsole = ''
                    this.birthdateConsole = 'La fecha es un requisito'
                    this.validacion = false
                }
            }
            if (tipo == 'email') {
                if (op1 == 1) {
                    this.emailConsole = ''
                    this.validacion = true
                } else if (op1 == 2) {
                    this.emailConsole = 'Correo Invalido'
                    this.validacion = false
                }
                
                if (op2 == 2) {
                    this.emailConsole = ''
                    this.emailConsole = 'El correo es un requisito'
                    this.validacion = false
                }
            }
            if (tipo == 'phone') {
                if (op1 == 1) {
                    this.phoneConsole = ''
                    this.validacion = true
                } else if (op1 == 2) {
                    this.phoneConsole = 'Número Incorrecto'
                    this.validacion = false
                }

                if (op2 == 2) {
                    this.phoneConsole = ''
                    this.phoneConsole = 'El número es un requisito'
                    this.validacion = false
                }
            }
        },
        async upInfoUsr() {
            if (!this.validacion) {
                await this.showAlert({
                    icon: 'warning',
                    title: 'Revise que todos los campos esten llenos',
                    text: 'Los campos marcados como necesarios son requisito para actuzalizar su información',
                    // confirmButtonText:"Ok", 
                    // confirmButtonColor:"#C55751"
                });
            } else {

                // console.log(this.infoUsr.CIUDAD, this.infoUsr.PAIS)
                // console.log($('#phone_phoneCode').val() + this.phone.replace(/ /g, ""))

                this.upData = {
                    ID: window.id_golfhub,
                    FECHA_NACIMIENTO: this.birthdate,
                    EMAIL: this.email,
                    WHATSAPP: $('#phone_phoneCode').val() + this.phone.replace(/ /g, ""),
                    SEXO: this.infoUsr.SEXO,
                    CIUDAD: this.infoUsr.CIUDAD,
                    PAIS: this.infoUsr.PAIS
                };

                try {
                    const upInfo = await axios.put(`${global_apiserver}/public/golfhub/actualizar/usuario/`, this.upData)
                    
                    if (upInfo.data.response === 'success'){
                        const terminosData = {
                            id_cliente: window.id_golfhub,
                            id_reserva: null,
                            origen: "configuracion"
                        };

                        const registroTerminos = await axios.post(`${global_apiserver}/public/golfhub/reserva/TyC/`, terminosData);
                        if (registroTerminos.data.response === 'success') {
                            await this.showAlert({
                                icon: 'success',
                                title: upInfo.data.message,
                            });
        
                            window.location = '';
                        } else {
                            await this.showAlert({
                                icon: 'error',
                                title: 'Error al registrar términos y condiciones',
                                text: registroTerminos.data.message,
                            });
                        }
                    }else{
                        await this.showAlert({
                            icon: 'error',
                            title: 'Se ha producido un error',
                            text: upInfo.data.message,
                        });        
                    }
                }catch (error){
                    console.error('Error en la actualización:', error);
                    await this.showAlert({
                        icon: 'error',
                        title: 'Error en la actualización',
                        text: 'Hubo un problema al procesar su solicitud. Por favor, intente nuevamente.',
                    });
                }
            }
        },
        canEdit() {
            this.infoUsr.CIUDAD = this.city
            this.infoUsr.PAIS = this.country
        },
        changePass() {
            window.location = './cambiar-password'
        },
        async showAlert(opts) {
            await Swal.fire({
                ...opts,
                timer : 2000
            });
        },
    },
});