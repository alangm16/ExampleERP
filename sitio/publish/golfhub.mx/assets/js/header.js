

var app = new Vue({
    el: "#app-header",
    data: {
        user: "",
        withSession: false,
        showModalOptions: false,
        showLogin: false,
        email: '',
    },
    mounted () {

        // console.log(window.login_golfhub)
        // console.log(window.email_golfhub)
        // console.log(window.id_golfhub)
        // console.log(window.user_golfhub)

        if(window.login_golfhub == "wrong credentials") {
            Swal.fire({
                allowOutsideClick:false,
                title: "Las credenciales ingresadas son incorrectas",
                text: "Intente de nuevo para su validación de acceso",
                icon: "warning",
            })
        }

        if(window.login_golfhub == "with session") {
            this.user = window.user_golfhub
            this.email = window.email_golfhub
            this.showModalOptions = false;
            this.withSession = true;
        }

        if(window.login_golfhub == "not password") {
            console.log("Sin credenciales");
            this.showModalPass = true;
            this.id = window.id_golfhub;

            console.log(window.id_golfhub);
        }

        if (this.withSession) {
            this.showLogin = true;
            console.log('Hay secion')
        } else {
            this.showLogin = false;
            console.log('No hay secion')
        }


        // console.log("Vue header se cargó correctamente");
    },
    methods: {
        toggleModalOptions() {
            console.log("session" + this.withSession);
            console.log("modal" + this.showModalOptions);
        
            this.showModalOptions = !this.showModalOptions;
        
            if (this.showModalOptions) {
                // console.log("Modal abierto");
                
                setTimeout(() => {
                    this.showModalOptions = false;
                    // console.log("Modal cerrado automáticamente después de 15 segundos");
                }, 5000);
            }
        
            // console.log("Hola");
        },
        toMyPrifile(email) {
            window.location.href = './mi-perfil'
        }
        
    }
});