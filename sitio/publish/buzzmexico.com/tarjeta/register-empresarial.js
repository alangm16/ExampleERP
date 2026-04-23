axios.defaults.headers.common['token'] = global_token; // for all requests

let appRegistroEmpresarial = new Vue({
  el: '#vue-content',
  data: {
    dataEmpresa: { LOGO_FORMULARIO: '../tarjeta/assets/img/Holabuzz.svg', COLOR: '#71b6f9' },
    nombreUsuario: '',
    emailUsuario: '',
    passwordUsuario: '',
    logoFormulario: '',
    tamanoLogo: '',
    colores_degradado: [],
    status: 'access',
    data_status: {},
    text: {},
    language: "es",
    auth: {
      name: '',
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
    color:'',
    color_secundario:'',
  },
  watch: {
    status(value, old) {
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
      handler: function (value, old) {
        if (this.clickLogin) {
          this.validateInputs();
        }
      },
      deep: true,
    }
  },
  async mounted() {
    this.Trans();
    this.changeStatusLogin();
    this.obtenerEmpresa();

    this.token_reset_request = token_reset_request;
    this.login_response = login_response;

    if (this.login_response === 'warning') {
      this.showAlert({
        icon: 'error',
        title: this.text.TextBadData,
        text: this.text.TextIncorrectData,
      });
    } else if (this.login_response === 'success') {
      const emailPermalink = login_user_access || '';
      const resPermalink = await axios(`${global_apiserver}/public/buzzmexico/usuario/byemail/?email=${emailPermalink}`);

      const permalink = resPermalink.data.data.PERMALINK
      window.location = `../buzz-private/${permalink}`;
    }

    if (this.status === 'reset-password' && this.userByToken === 'invalid-token') {
      await this.showAlert({ title: 'Error', icon: 'error', text: 'Token invalido, vuelva a solicitar un cambio de contraseña' });
      this.status = 'forget-password';
    }
  },
  methods: {
    async obtenerEmpresa() {
      let resGetEmpresa = await axios.get(`${global_apiserver}/public/buzzmexico/empresa/?permalink=${permalink}`);
      this.permaEmo = permalink;
      console.log("DAYAN", this.permaEmo)
      if (resGetEmpresa.data.response === 'success') {
        this.dataEmpresa = resGetEmpresa.data.data;
        this.logoFormulario = `${global_reposerver}/public/${this.dataEmpresa.LOGO_FORMULARIO}`;
        if (!this.dataEmpresa.TAMANO_LOGO || this.dataEmpresa.TAMANO_LOGO == 0) this.tamanoLogo = 100;
        this.tamanoLogo = this.dataEmpresa.TAMANO_LOGO;
        this.colores_degradado = JSON.parse(this.dataEmpresa.COLORES_DEGRADADO);

        if(this.dataEmpresa.COLOR === 'Amarillo'){
          this.color = '#EDB44C';
        }else if(this.dataEmpresa.COLOR === 'Azul'){
          this.color = '#75AAFF';
        }else if(this.dataEmpresa.COLOR === 'Morado'){
          this.color = '#A65BEE';
        }else if(this.dataEmpresa.COLOR === 'Rojo'){
          this.color = '#CC4757'
        }else if(this.dataEmpresa.COLOR === 'Rosa'){
          this.color = '#EEA3C8';
        }else if(this.dataEmpresa.COLOR === 'Verde'){
          this.color = '#57B770';
        }else if(this.dataEmpresa.COLOR === 'Negro'){
          this.color = '#000000';
        }else{
          this.color = this.dataEmpresa.COLOR;
        }

        if(this.dataEmpresa.COLOR_SECUNDARIO === 'Amarillo'){
          this.color_secundario = '#EDB44C';
        }else if(this.dataEmpresa.COLOR_SECUNDARIO === 'Azul'){
          this.color_secundario = '#75AAFF';
        }else if(this.dataEmpresa.COLOR_SECUNDARIO === 'Morado'){
          this.color_secundario = '#A65BEE';
        }else if(this.dataEmpresa.COLOR_SECUNDARIO === 'Rojo'){
          this.color_secundario = '#CC4757'
        }else if(this.dataEmpresa.COLOR_SECUNDARIO === 'Rosa'){
          this.color_secundario = '#EEA3C8';
        }else if(this.dataEmpresa.COLOR_SECUNDARIO === 'Verde'){
          this.color_secundario = '#57B770';
        }else if(this.dataEmpresa.COLOR_SECUNDARIO === 'Negro'){
          this.color_secundario = '#000000';
        }else{
          this.color_secundario = this.dataEmpresa.COLOR_SECUNDARIO;
        }

        this.colorearFondo();
      } else {
        location.href = 'https://my.hola.buzz/404';
      }
    },
    async registrarUsuario() {
      let empresa = this.dataEmpresa;
      const post_data = {
        EMPRESA_ID: empresa.ID,
        NOMBRE: this.auth.name,
        TIPO: empresa.PREMIUM_ACTIVO == 1 ? "premium" : "freemium",
        PERMALINK: this.auth.name.trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[0-9`´~!@#$%^&*()_|+=?;:'",.<>{}[\]\\\/]/gi, '') + '-' + empresa.TERMINACION_PERMALINK,
        PERMALINK_PROFILE: this.auth.name.trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[0-9`´~!@#$%^&*()_|+=?;:'",.<>{}[\]\\\/]/gi, '') + '-' + empresa.TERMINACION_PERMALINK,
        EMAIL: this.auth.email,
        NOMBRE_EMPRESA: empresa.NOMBRE,
        HASHTAG_EMPRESA: empresa.HASHTAG,
        FOTO_PRESENTACION: empresa.FOTO_PRESENTACION,
        FOTO_PUBLICO: empresa.FOTO_PUBLICO,
        LOGO_FORMULARIO: empresa.LOGO_FORMULARIO,
        TAMANO_LOGO: empresa.TAMANO_LOGO_EMPRESA,
        COLOR_EMPRESA: empresa.COLOR,
        PORTADA_PRESENTACION: empresa.PORTADA_PRESENTACION,
        PORTADA_PUBLICO: empresa.PORTADA_PUBLICO,
        BOTON_CUSTOM_EMPRESA: '{' +
          '"texto": "' + empresa.BUTTON_CUSTOM_TEXT + '",' +
          '"link": "' + empresa.URL_CUSTOM_BUTTON + '"' +
          '}',
        FOTO_PRESENTACION_ACTIVA: empresa.FOTO_PRESENTACION_ACTIVA,
        PORTADA_PRESENTACION_ACTIVA: empresa.PORTADA_PRESENTACION_ACTIVA,
        REDES_ACTIVAS: empresa.REDES_ACTIVAS,
        FOTO_PUBLICO_ACTIVA: empresa.FOTO_PUBLICO_ACTIVA,
        PORTADA_PUBLICO_ACTIVA: empresa.PORTADA_PUBLICO_ACTIVA,
        PASSWORD: this.auth.password,
        PERMALINK_EMPRESA: empresa.PERMALINK,
        VERIFICADO: empresa.PERFILES_VERIFICADOS,
        HABILITAR_PERFIL_PUBLICO: empresa.HABILITAR_PERFIL_PUBLICO
      }
      let respInsertedUser = await axios.post(`${global_apiserver}/public/buzzmexico/empresa/registrar_usuario/`, post_data);
      respInsertedUser = respInsertedUser.data;
      console.log(respInsertedUser);

      if (respInsertedUser.response === 'success') {
        await axios.post(global_apiserver + '/public/buzzmexico/email_usuario_publico_buzz/?correo=' + this.emailUsuario + '&nombre=' + this.auth.name).then(response => { console.log(response) })

        Swal.fire({
          icon: 'success',
          title: '¡Registro realizado existosamente!',
          html: 'Serás redirigido al Login',
          timer: 1500,
          timerProgressBar: true,
          allowOutsideClick: false,
        }).then((result) => {
          this.auth = { name: '', email: '', password: '', password_confirm: '' };
          this.status = 'access';
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error de registro',
          text: respInsertedUser.error,
          footer: '<p> Informe a su administrador si continúa presentando el problema </p>'
        });
      }
    },
    colorearFondo() {
      const todosIguales = this.colores_degradado.every((valor, indice, arreglo) => valor === arreglo[0]);
      
      if (todosIguales) {
        // Si todos los colores son iguales, establece el fondo con un solo color
        $('head').append(`<style>.custom-background-enterprise { background: ${this.colores_degradado[0]}; }</style>`);
      } else {
        // Si hay diferentes colores, aplica el gradiente
        $('head').append(`<style>
                          .custom-background-enterprise {
                              background: 
                                  linear-gradient(180deg, ${this.colores_degradado[0]} 0%,${this.colores_degradado[1]} 100%),
                                  radial-gradient(50.91% 100% at 50% 0%, ${this.colores_degradado[2]} 0%,${this.colores_degradado[3]} 100%),
                                  linear-gradient(238.72deg, ${this.colores_degradado[4]} 0%, ${this.colores_degradado[5]} 100%),
                                  linear-gradient(127.43deg, #00FFFF 0%, #FF4444 100%),
                                  radial-gradient(100.22% 100% at 70.57% 0%, #FF0000 0%,#00FFE0 100%),
                                  linear-gradient(127.43deg, #B7D500 0%, #3300FF 100%) !important;
                              background-blend-mode: screen, overlay, hard-light, color-burn, color-dodge, normal !important;
                          }
                          </style>`);
      }
    },
    changeStatusLogin() {
      if (this.status === 'forget-password') {
        const params = new URLSearchParams(window.location.search);
        const emailFromURL = params.get('email');

        if (emailFromURL) {
          this.auth.email = emailFromURL;
        }
        this.data_status = {
          text: 'Recuperar cuenta',
          button: 'Generar contraseña',
          aux: this.text.TextLogin

        };
      } else if (this.status === 'reset-password') {
        this.data_status = {
          text: 'Reestablecer contraseña',
          button: 'Guardar',
          aux: this.text.TextLogin
        };
        if (userByToken) {
          this.userByToken = userByToken || 'invalid-token';
        }

      } else if (this.status === 'register') {
        this.data_status = {
          text: this.text.TextRegister,
          button: this.text.TextRegister,
          aux: this.text.TextLogin
        };
      } else if (this.status === 'access') {
        this.data_status = {
          text: this.text.TextSignIn,
          button: this.text.TextLogin,
          aux: this.text.TextQuestionOne
        };
      }
      if (this.status !== 'reset-password') {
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

        if (!validate.email || this.auth.password.length === 0) {
          return;
        }
        document.querySelector('#form').submit();

      } else if (this.status === 'forget-password') {
        const params = new URLSearchParams(window.location.search);
        const emailFromURL = params.get('email');

        // Asignar el correo electrónico extraído a this.auth.email
        if (emailFromURL) {
          this.auth.email = emailFromURL;
        }
        if (!validate.email) return;
        console.log('forget-password');
        await this.getResetPassword();

      } else if (this.status === 'reset-password') {
        if (!validate.password || !validate.password_confirm) return;
        await this.resetPassword();
      } else if (this.status === 'register') {
        if (!validate.email || !validate.password || !validate.name) return;
        await this.registrarUsuario();
      }
    },
    validateInputs() {
      const validations = { name: false, email: false, password: false, password_confirm: false };
      const emailRex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      const passwordRex = /^(?!.*[\s])(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{8,15}/;

      validations.email = emailRex.test(this.auth.email);
      validations.password = passwordRex.test(this.auth.password);
      validations.password_confirm = this.auth.password_confirm === this.auth.password;
      validations.name = this.auth.name ? true : false;
      this.messages_error.name = validations.name ? '' : this.text.WriteYourName;
      this.messages_error.email = validations.email ? '' : this.text.TextValidEmail;

      if (!validations.password) {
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
      if (resPutPassword.data.response) {
        this.showAlert({ icon: 'success', title: 'Contraseña actualizada', text: 'Tu contraseña ha sido actualizada' });
      } else {
        this.showAlert({ icon: 'error', title: 'Algo salió mal', text: 'No se ha actualizado tu contraseña, intenta más tarde' });
      }
      this.status = 'access';
    },
    async getResetPassword() {
      const url = `${global_apiserver}/public/usuarios/get/usuario/?email=${this.auth.email}`;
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
      let url = `${global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.auth.email}`
      url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=${data.ID_TEMPLATE_MAILJET}&einstancia=${data.EMAIL_INSTANCIA}`;

      const resSendEmail = await axios.get(url);

      return resSendEmail;
    },
    async showAlert(opts) {
      return await Swal.fire(opts);
    },
    setCookieLang(lang) {

      var date = new Date();
      date.setTime(date.getTime() + 90 * 24 * 60 * 60 * 1000);
      console.log("Setting lang cookie to: " + lang); // Debug statement
      document.cookie = "Lang=" + lang + "; expires=" + date.toUTCString() + ";path=/";
    },
    getCookiesLang() {
      var lang = "";
      document.cookie.split('; ').forEach(
        function (cookie) {
          if (cookie == "Lang=es" || cookie == "Lang=en" || cookie == "Lang=de") {
            lang = cookie;
          }
        }
      );

      if (lang == "") {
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
            if (this.status === 'forget-password') {
              this.data_status = {
                text: 'Recuperar cuenta',
                icon: 'Azul.png',
                button: 'Generar contraseña',
                aux: this.text.TextLogin

              };
            } else if (this.status === 'reset-password') {
              this.data_status = {
                text: 'Reestablecer contraseña',
                icon: 'Azul.png',
                button: 'Guardar',
                aux: this.text.TextLogin
              };
            } else if (this.status === 'register') {
              this.data_status = {
                text: this.text.TextRegister,
                icon: 'Azul.png',
                button: this.text.TextRegister,
                aux: this.text.TextLogin
              };
            } else if (this.status === 'access') {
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
    },
    obtenerColor() {
      const color = this.color;
  
      function calcularDistancia(color1, color2) {
          const lab1 = chroma(color1).lab();
          const lab2 = chroma(color2).lab();
  
          return chroma.deltaE(lab1, lab2);
      }
  
      for (const c of this.colores_degradado) {
          if (color === c || calcularDistancia(color, c) < 20) {
              return this.color_secundario;
          }
      }
      return color;
    },  
  }
});
