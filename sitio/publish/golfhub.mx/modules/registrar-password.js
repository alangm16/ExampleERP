axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        type_eye_input: false,
        password: '',
        confirmPassword: '',
        showRulesPassword: false,
        id: '',
        viewPassword: false,
        viewConfirmPassword: false,
        debounceTimer: null,
        isDisabledPassword: true
    },
    watch: {
        'confirmPassword': {
            handler(value){
                clearTimeout(this.debounceTimer);

                if (value === '') {
                    this.isDisabledPassword = true;
                    return;
                }

                this.debounceTimer = setTimeout(() => {
                    if(this.password != ''){
                        if(this.password  == this.confirmPassword){
                            this.isDisabledPassword = false;
                            return;
                        }
                    } 

                    Swal.fire({
                        allowOutsideClick: false,
                        title: "Contraseña incorrecta",
                        text: 'Las contraseñas ingresadas no coinciden',
                        icon: "warning",
                    })

                    }, 2000); 
            }
        }, 
        'password': {
            handler(value){
                
                clearTimeout(this.debounceTimer);

                this.debounceTimer = setTimeout(() => {

                    if(this.password == '') {
                        return ''
                    }

                    const regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[?!@#$%^&*_\-+=]).{8,}$/;

                    if(!regex.test(this.password)) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Contraseña incorrecta',
                            text: 'La contraseña debe seguir las reglas establecidas'
                            });
                        location.href = "#form";
                        return '';
                    }
    
                    this.isDisabledPassword = true;


                }, 2000)

            }
        }
    },
    mounted() {
        const params = new URLSearchParams(window.location.search);
        this.id = params.get('id');

        console.log("ID del usuario:", this.id);
    },
    methods: {
        handleFocus() {
            this.showRulesPassword = true;
            console.log("El input tiene el foco.");
        },
        handleBlur() {
        this.showRulesPassword = false;
        console.log("El input ha perdido el foco.");
        },
        showPassword(){
            this.viewPassword = !this.viewPassword;
        },
        showConfirmPassword(){
            this.viewConfirmPassword =  !this.viewConfirmPassword;
        }
    }
});
