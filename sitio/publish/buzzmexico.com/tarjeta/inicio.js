axios.defaults.headers.common['token'] = global_token; // for all requests

const appInicio = new Vue({
    el: '#vue-content',
    data: {
        permalink: '',
        user: {},
        nombre:'',
        password:'',
        correo:'',
        password_confirm:'',
        messages_error: {
            email: '',
            password: '',
            password_confirm: '',
        }
    },
    methods: {
          validateInputs() {
            const validations = {name: false, email: false, password: false, password_confirm: false};
            const emailRex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            const passwordRex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/;
            validations.email = emailRex.test(this.correo);
            validations.password = passwordRex.test(this.password);
            validations.password_confirm = this.password_confirm === this.password ? true: false;
            validations.name = this.nombre ? true : false;
            this.messages_error.nombre = validations.name ? '' : "Escribe tu nombre";
            this.messages_error.email = validations.email ? '' : 'Ingresa un email válido';

            if(!validations.password) {
                const message_error = 'Al menos una mayúscula y un número';
                this.messages_error.password = message_error;
                this.messages_error.password = this.password.length >= 8 ? message_error : 'Al menos 8 carácteres';
            } else {
                this.messages_error.password = '';
            }

            this.messages_error.password_confirm = validations.password_confirm ? '' : 'Las contraseñas deben coincidir'

            return validations;
        },
        async registerUser() {
             const validate = this.validateInputs();
             this.user=validate;
            if(validate.email && validate.password && validate.name && validate.password_confirm){
            let permalink = this.nombre.trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'');
            let permalink_profile = this.nombre.trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'') + '-profile';
            const url = `${global_apiserver}/public/buzzmexico/usuario/`;
            const post_data = {
                NOMBRE: this.nombre,
                PERMALINK: permalink,
                PERMALINK_PROFILE: permalink_profile,
                EMAIL: this.correo,
                PASSWORD: this.password,
            };
            const resPostUser = await axios.post(url, post_data);
            if( resPostUser.data.response === "success" ) {
                //console.log(resPostUser.data);
                this.showAlert({icon: 'success', title: 'Te has registro con éxito', text: 'Ahora serás redirigido para que puedas iniciar sesión'}).then(result => {
                                if (result.isConfirmed) {
                                    window.location = "./login/access";
                                }else{
                                }
                            });

            } else {
                 //console.log(resPostUser.data);
                this.showAlert({icon: 'error', title: 'Algo salió mal', text: resPostUser.data.message ? resPostUser.data.message : 'No hemos podido registrarte, intentalo más tarde'});
            }}
        },
         async showAlert(opts) {
            return await Swal.fire(opts);
        }
    }
});