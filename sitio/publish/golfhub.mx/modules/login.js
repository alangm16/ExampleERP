axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        type_eye_input: false,
        password: '',
        showRulesPassword: false
    },
    mounted() {

        const params = new URLSearchParams(window.location.search);
        this.reservacion = params.get('id');

        console.log("ID de la reservacion", this.reservacion);
        
        console.log(window.login_golfhub)
        console.log(window.email_golfhub)
        console.log(window.id_golfhub)
        console.log(window.user_golfhub)

        if(window.login_golfhub == "wrong credentials") {
            Swal.fire({
                allowOutsideClick: false,
                title: "Las credenciales ingresadas son incorrectas",
                text: "Intente de nuevo para su validación de acceso",
                icon: "warning",
                timer: 3000
            })
        }

        if(window.login_golfhub == "not password") {
            Swal.fire({
                allowOutsideClick:false,
                title: "No hay contraseña",
                text: 'Si desea continuar debe registrar una contraseña para su cuenta',
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Registrar",
                confirmButtonColor: "#22655E",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C55751",
            }).then((result) => {
                if (result.isConfirmed) {
                    const id = window.id_golfhub;
                    window.location.href = `./registrar-password?id=${id}`;
                }else{
                    // window.location.href = "./inicio";
                }
            });
        }

        if(window.login_golfhub == "not account") {
            Swal.fire({
                allowOutsideClick:false,
                title: "Correo no registrado",
                text: 'Si desea continuar necesita registrarse',
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Registrarme",
                confirmButtonColor: "#22655E",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C55751",
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "./nuevo-cliente";
                }else{
                    // window.location.href = "./inicio";
                }
            });
        }



        console.log("Vue header se cargó correctamente");
    },
    methods: {
        mostrarContraseña(){
            return this.type_eye_input = !this.type_eye_input
        }
    }
});