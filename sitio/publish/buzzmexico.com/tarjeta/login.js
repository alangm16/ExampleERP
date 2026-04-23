axios.defaults.headers.common['token'] = global_token; // for all requests


const appLogin = new Vue({
  el: '#vue-content',
  data: {
    language: "es",
    text: {},
    permalink_stripe: '',
    customer: {},
    cliente: {},
    status: status || 'access',
    token_reset_request: '',
    userByToken: {},
    data_status: {},
    auth: {
      email: '',
      password: '',
      password_confirm: '',
    },
    messages_error: {
      email: '',
      password: '',
      password_confirm: '',
    },
    clickLogin: false,
    login_response: null,
    permalinkReferido: "",
  },
  watch: {
    status (value, old){
      this.changeStatusLogin();
      this.messages_error; /*= {
        name:'',
        email: '',
        password: '',
        password_confirm: '',
      };*/
      this.auth; /*= {
        name:'',
        email: '',
        password: '',
        password_confirm: '',
      };*/
      this.clickLogin = false;
    },
    auth: {
      handler: function(value, old) {
        if(this.clickLogin) {
          this.validateInputs();
        }
      },
      deep: true,
    } 
  },
  async mounted() {
    this.Trans();
    this.changeStatusLogin();
    this.token_reset_request = token_reset_request;
    this.login_response = login_response;
        
    if(this.login_response === 'warning') {
      this.showAlert({
        icon: 'error',
        title: this.text.TextBadData,
        text: this.text.TextIncorrectData,
      });
    } else if(this.login_response === 'success') {
      const emailPermalink = login_user_access || '';
      const resPermalink = await axios(`${global_apiserver}/public/buzzmexico/usuario/byemail/?email=${emailPermalink}`);

      const permalink = resPermalink.data.data.PERMALINK
      window.location = `../buzz-private/${permalink}`;
    }
        
    if (this.status=== 'reset-password' && this.userByToken === 'invalid-token') {
      await this.showAlert({title: 'Error', icon: 'error', text: 'Token invalido, vuelva a solicitar un cambio de contraseña'});
      this.status = 'forget-password';  
    }

  },
  methods: {
    changeStatusLogin() {
      if(this.status === 'forget-password') {
        const params = new URLSearchParams(window.location.search);
        const emailFromURL = params.get('email');

        if (emailFromURL) {
            this.auth.email = emailFromURL;
        }
        this.data_status = {
          text: 'Recuperar cuenta',
          icon: 'Azul.png',
          button: 'Generar contraseña',
          aux: this.text.TextLogin

        };
      } else if(this.status === 'reset-password') {
        this.data_status = {
          text: 'Reestablecer contraseña',
          icon: 'Azul.png',
          button: 'Guardar',
          aux: this.text.TextLogin
        };
        if(userByToken) {
          this.userByToken = userByToken || 'invalid-token';
        }

      } else if(this.status === 'register') {
        this.obtenerPermalink();
        this.data_status = {
          text: this.text.TextRegister,
          icon: 'Azul.png',
          button: this.text.TextRegister,
          aux: this.text.TextLogin
        };
      } else if (this.status === 'access'){
        this.data_status = {
          text: this.text.TextSignIn,
          icon: 'Azul.png',
          button: this.text.TextLogin,
          aux: this.text.TextQuestionOne
        };
      }
      if (this.status !== 'reset-password'){
        history.pushState(null, "", this.status);
      }
    },
    async login(event) {
      event.preventDefault();
      console.log('Login');
      console.log(this.status);
      this.clickLogin = true;
      const validate = this.validateInputs();
      if (this.status === 'access') {
        console.log('Hola mundo');
        console.log('access');

        if(!validate.email || this.auth.password.length === 0) {
          return;
        }
        document.querySelector('#form').submit();
                
      } else if(this.status === 'forget-password') {
        const params = new URLSearchParams(window.location.search);
        const emailFromURL = params.get('email');

        // Asignar el correo electrónico extraído a this.auth.email
        if (emailFromURL) {
            this.auth.email = emailFromURL;
        }
        if(!validate.email) return;
        console.log('forget-password');
        await this.getResetPassword();
            
      } else if(this.status === 'reset-password') {
        if(!validate.password || !validate.password_confirm) return;
        await this.resetPassword();
      } else if(this.status === 'register') {
        if(!validate.email || !validate.password || !validate.name) return;
        await this.registerUser();
      }
    },
    validateInputs() {
      const validations = {name: false, email: false, password: false, password_confirm: false};
      const emailRex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      const passwordRex  = /^(?!.*[\s])(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{8,15}/;

      validations.email = emailRex.test(this.auth.email);
      validations.password = passwordRex.test(this.auth.password);
      validations.password_confirm = this.auth.password_confirm === this.auth.password;
      validations.name = this.auth.name ? true : false;
      this.messages_error.name = validations.name ? '' : this.text.WriteYourName;
      this.messages_error.email = validations.email ? '' : this.text.TextValidEmail;

      if(!validations.password) {
        const message_error = this.text.TextWarningTwo;
        this.messages_error.password = message_error;
        this.messages_error.password = this.auth.password.length >= 8 ? message_error : this.text.TextWarningOne;
      } else {
        this.messages_error.password = '';
      }
      this.messages_error.password_confirm = validations.password_confirm ? '' : 'Las contraseñas deben coincidir'
      return validations;
    },
    async accessLogin() {
      let url = `${global_apiserver}/public/usuarios/login/usuarios/publicos/?`;
      url += `email=${this.auth.email}&pass=${this.auth.password}`;

      const resLogin = await axios.get(url);
      return resLogin;
    },
    async resetPassword() {
      const url = `${global_apiserver}/public/usuarios/password/usuarios/publico/`;
      const put_data = {
        TOKEN: this.token_reset_request,
        PASSWORD: this.auth.password,
      };

      const resPutPassword = await axios.put(url, put_data);
      if( resPutPassword.data.response ) {
        this.showAlert({icon: 'success', title: 'Contraseña actualizada', text: 'Tu contraseña ha sido actualizada'});
      } else {
        this.showAlert({icon: 'error', title: 'Algo salió mal', text: 'No se ha actualizado tu contraseña, intenta más tarde'});
      }
      this.auth = {email: '', password: '', password_confirm: ''};
      this.status = 'access';
    },
    async getResetPassword() {
      const url = `${global_apiserver}/public/usuarios/get/usuario/?email=${this.auth.email}`;
      const resResetPassword = await axios.get(url);
      console.log(resResetPassword);
      if(resResetPassword.data.response === 'success') {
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
      let url = `${global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.auth.email}`
      url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=${data.ID_TEMPLATE_MAILJET}&einstancia=${data.EMAIL_INSTANCIA}`;

      const resSendEmail = await axios.get(url);

      return resSendEmail;
    },
    async crearCliente() {
      if(!this.permalink_stripe) return;
			await axios
				.get(global_apiserver + "/public/buzzmexico/stripe/cliente/?usuario=" + this.permalink_stripe)
				.then(response => {
          this.customer = response.data.data;
          this.obtenerSuscripcion();
				})
				.catch(error => {
					console.log(error);
				});
    },
    async obtenerSuscripcion() {
      if(!this.permalink_stripe) return;
			await axios
				.get(global_apiserver + "/public/buzzmexico/stripe/suscripciones/?usuario=" + this.permalink_stripe + "&customer=" + this.customer)
        .then(response => {
          // console.log("Listo obtener Suscripción");
					this.cliente.secretvalor = response.data.data.clientSecret;
				})
				.catch(error => {
					console.log(error);
				});
    },
    async registerUser() {
      let permalink = this.auth.name.trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'');
      let permalink_profile = this.auth.name.trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi, '') + '-profile';
      this.permalink_stripe = permalink;
      const url = `${global_apiserver}/public/buzzmexico/usuario/`;
      const post_data = {
        NOMBRE: this.auth.name,
        PERMALINK: permalink,
        PERMALINK_PROFILE: permalink_profile,
        EMAIL: this.auth.email,
        PASSWORD: this.auth.password,
        PERMALINK_REFIERE: this.permalinkReferido,
      }; /email_usuario_publico_buzz/
      const resPostUser = await axios.post(url, post_data);
      console.log(resPostUser);
      if (resPostUser.data.response === "success") {
        await this.crearCliente();
        axios.post(global_apiserver+'/public/buzzmexico/email_usuario_publico_buzz/?correo='+this.auth.email+'&nombre='+this.auth.name).then(response => {console.log(response)})
        this.showAlert({icon: 'success', title: 'Te has registro con éxito', text: 'Ahora serás redirigido para que puedas iniciar sesión'});
        this.auth = {name: '', email: '', password: '', password_confirm: ''};
        this.status = 'access';
      } else {
        this.showAlert({icon: 'error', title: 'Algo salió mal', text: resPostUser.data.message ? resPostUser.data.message : 'No hemos podido registrarte, intentalo más tarde'});
      }
    },
    async showAlert(opts) {
      return await Swal.fire(opts);
    },
    obtenerPermalink(){
      const params = window.location.search;
      const paramPermalink = new URLSearchParams(params);
      var permalink = paramPermalink.get('permalink');
      console.log(permalink);
      this.permalinkReferido = permalink;
    },
    setCookieLang(lang) {
      
      
      var date = new Date();
      date.setTime(date.getTime() + 90 * 24 * 60 * 60 * 1000);
      console.log("Setting lang cookie to: " + lang); // Debug statement
      document.cookie = "Lang=" + lang + "; expires=" + date.toUTCString() + ";path=/";
    },
    getCookiesLang(){
      var lang = "";
      document.cookie.split('; ').forEach(
          function(cookie) {
              if (cookie == "Lang=es" || cookie == "Lang=en" || cookie == "Lang=de") {
                lang = cookie;
              }
          }
      );

      if (lang == "" ) {
        lang = "Lang=es";
        this.setCookieLang("es");
      }

      return lang;
    },
    getNewTransLink() {
      var lang = this.getCookiesLang();
      if (lang == "Lang=es") {
          this.language = "es";
          console.log(global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json");
          return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json";
          //return "./text_spanish.json";
      } else if (lang == "Lang=en") {
          this.language = "en";
          return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_english.json";
      } else if (lang == "Lang=de") {
          this.language = "de";
          return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_german.json";
      }
    },
    ChangeTrans() {
        console.log(this.language);
        this.setCookieLang(this.language);
        this.Trans();
    },
    Trans() {
        var file = this.getNewTransLink();
        axios.get(file)
        .then(response => {
            console.log(response.data);
            if (response.status == 200) {
                this.text = response.data;
                this.text = this.text[0]
                if(this.status === 'forget-password') {
                  this.data_status = {
                    text: 'Recuperar cuenta',
                    icon: 'Azul.png',
                    button: 'Generar contraseña',
                    aux: this.text.TextLogin
          
                  };
                } else if(this.status === 'reset-password') {
                  this.data_status = {
                    text: 'Reestablecer contraseña',
                    icon: 'Azul.png',
                    button: 'Guardar',
                    aux: this.text.TextLogin
                  };
                } else if(this.status === 'register') {
                  this.data_status = {
                    text: this.text.TextRegister,
                    icon: 'Azul.png',
                    button: this.text.TextRegister,
                    aux: this.text.TextLogin
                  };
                } else if (this.status === 'access'){
                  this.data_status = {
                    text: this.text.TextSignIn,
                    icon: 'Azul.png',
                    button: this.text.TextLogin,
                    aux: this.text.TextQuestionOne
                  };
                }
            }
        })
        .catch(error => {
            console.log(error);
        })
    }
  }
});