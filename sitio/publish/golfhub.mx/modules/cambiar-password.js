axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
  el: '#vue-content',
  data: {
    actPass: '',
    newPass: '',
    confPass: '',
    showRulesPassword1: false,
    showRulesPassword2: false,
    viewPassword: false,
    viewConfirmPassword: false,
    correctPassword: false,
    newPassTimeout: null,
    confPassTimeout: null,
  },
  watch: {    
    confPass: function(oldVal, newVal) {
      clearTimeout(this.confPassTimeout)
      this.confPassTimeout = setTimeout(() => {
        const regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[?!@#$%^&*_\-+=])[A-Za-z\d?!@#$%^&*_\-+=]{8,}$/;
        const validacion = regex.test(newVal)
        if (this.newPass !== newVal && validacion) {
          console.log('THE MATCH')
          this.correctPassword = true
        } else {
          console.log("NOOOO!!!")
          this.correctPassword = false
        }
      }, 1000)
    },
  },
  mounted: async function () {
  },
  methods: {
    async changePass() {
      console.log('Smn')
      if (this.correctPassword) {
        const data = {
          ID: window.id_golfhub,
          PASSWORD_USR: this.actPass,
          NEW_PASSWORD: this.newPass
        }
        const change = await axios.put(`${global_apiserver}/public/golfhub/changepassword/`, data)
        if (change.data.response === 'success') {
          await this.showAlert({
            icon: 'success',
            title: change.data.message,
          });
          window.location = './mi-perfil'
        } else {
          await this.showAlert({
            icon: 'error',
            title: 'Se ha producido un error',
            text: change.data.message,
          });
          window.location = ''
        }
      } else {
        await this.showAlert({
          icon: 'error',
          title: 'Las contraseñas no son correctas',
        });
        window.location = ''
      }
    },
    handleFocus(op) {
      this.showRulesPassword1 = true ? op === 1 : false
      this.showRulesPassword2 = true ? op === 2 : false
    },
    handleBlur(op) {
      this.showRulesPassword1 = false ? op === 1 : false
      this.showRulesPassword2 = false ? op === 2 : false
    },
    showPassword(){
      this.viewPassword = !this.viewPassword;
    },
    showConfirmPassword(){
      this.viewConfirmPassword =  !this.viewConfirmPassword;
    },
    async showAlert(opts) {
      await Swal.fire({
        ...opts,
        timer : 2000
      });
    },
  },
});