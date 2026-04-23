axios.defaults.headers.common['token'] = global_token; 
let reset= new Vue({
    el: '#vue-app-reset',
    data: {
        auth: {
            password: '',
            confirm_password: ''
        },
        input_errors: {
            password: '',
            confirm_password: ''
        },
        password_requirements: {
            length: false,
            uppercase: false,
            lowercase: false,
            number: false
        },
        token: '',
        url_success:'',
        visible_password: false,
        visible_confirm_password: false,
        isButtonDisabled: true,
        isPasswordTyping: false,
        isPasswordConfirm: false,
    },
    watch:{
        "auth.password": function(newValue){
            this.validarPasswordRequisitos(newValue);
            this.isPasswordTyping = newValue.length > 0;
        },
        "auth.confirm_password": function(newValue){
            if (this.auth.confirm_password.length == 0 || newValue === this.auth.password){
                this.input_errors.confirm_password = "";
                this.isPasswordConfirm = false;
            } else {
                this.isPasswordConfirm = true;
            }
        },
        auth:{
            deep: true,
            handler: function(){return;}
        }
    },
    mounted: function() {
        console.log("Listo")
        this.getQueryParams() 
    },
    methods:{
        getQueryParams: async function(){
            let search = window.location.search;
            let queries =new URLSearchParams(search);
            this.token = queries.get('t');
            this.url_success = window.location.toString().replace(/\/reset\?{0,1}.*/,'');
            if(!this.token || this.token == ''){
                Swal.fire({
                    icon: 'error', 
                    title: 'Token no válido',
                    text: 'El token no es válido o ha expirado',  
                    timer: 1500,
                    timerProgressBar: true, 
                })
                .then(() => {
                    window.location.href = this.url_success;
                });
            }
        },
        recuperaPassword: async function(e){
            e.preventDefault();
            this.validarInputs(async () => {
                const url = `${global_apiserver}/public/blogui/password/usuarios/blogui/`;
                const put_data = {
                    TOKEN: this.token,
                    PASSWORD: this.auth.password,
                };

                if (this.isButtonDisabled) {
                    if(this.auth.confirm_password != this.auth.password){
                        mensajeError = '<p class="swal-tamano-texto">Las contraseñas no coinciden</p>';
                    }
                    if(!this.validarPasswordRequisitosTotales()){
                        mensajeError = '<p class="swal-tamano-texto">La contraseña no cumple con los requisitos</p>';
                    }
                    this.auth.confirm_password = '';
                    await Swal.fire({
                        title:'<strong>¡Error!</strong>',
                        html: mensajeError,
                        icon: 'error', 
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: { 
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-content',
                            confirmButton: 'swal2-custom-button',
                        },
                        timerProgressBar: true,
                        background: '#F1928D',
                        color: '#ffffff'
                    })
                    return;
                }
                const response = await axios.put(url, put_data);
                if(response.data.response == 'error'){
                    Swal.fire({
                        icon: 'error',
                        title: '¡Error!',
                        text: 'Este enlace ha caducado o ya ha sido utilizado',
                        timer: 2000,
                        timerProgressBar: true,
                    }).then(() => {
                        window.location.href = this.url_success;
                    });
                }
                if(response.data.response == 'success' ) {
                    Swal.fire({
                        icon: 'success', 
                        title: 'Contraseña actualizada', 
                        text: 'Tu contraseña ha sido actualizada',  
                        timer: 1500,
                        timerProgressBar: true, 
                    }).then(() => {
                        window.location.href = this.url_success;
                    });
                }
            });
        },
        validarPasswordRequisitos(password) {
            this.password_requirements.length = password.length >= 8;
            this.password_requirements.uppercase = /[A-Z]/.test(password);
            this.password_requirements.lowercase = /[a-z]/.test(password);
            this.password_requirements.number = /\d/.test(password);
        },
        validarInputs: function(callback){
            if(this.auth.confirm_password == ''){
                this.input_errors.confirm_password = "El campo confirmar password es obligatorio";
            } 
            if(this.auth.password == ''){
                this.input_errors.password = "El campo password es obligatorio";
            }
            if(this.auth.confirm_password === this.auth.password && this.validarPasswordRequisitosTotales()){
                this.isButtonDisabled = false;
            }
            
            if(this.auth.password && this.auth.confirm_password){
                callback();
                return;
            }
        },
        validarPasswordRequisitosTotales: function() {
            let requirements = this.password_requirements;
            let allRequirementsMet = Object.values(requirements).every(value => value === true);

            return allRequirementsMet;
        },
        mostrarPasswordRequisitos() {
            this.isPasswordTyping = true;
            this.isPasswordConfirm = false;
            this.input_errors.password = "";
            this.input_errors.confirm_password = "";
        },
        ocultarPasswordRequisitos() {
            if (this.auth.confirm_password.length > 0){
                this.checkPasswordConfirm(this.auth.password);
            } else {
                this.isPasswordConfirm = false;
            }
            setTimeout(() => {
                this.isPasswordTyping = false;
            }, 100);
        },
        checkPasswordConfirm(newValue){
            if(newValue !== this.auth.confirm_password){
                this.isPasswordConfirm = true;
            }else{
                this.isPasswordConfirm = false;
            }
        },
        toggleVisiblePassword: function(){
            this.visible_password = !this.visible_password;
        },
        toggleVisibleConfirmPassword: function(){
            this.visible_confirm_password = !this.visible_confirm_password;
        }
    },
})
