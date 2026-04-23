axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#registrar',
    data: {
        cliente: {NOMBRE: '', EMAIL: '', TELEFONO: '', GENERO: '', FECHA_DE_NACIMIENTO: '', PASSWORD: ''},
    },
    mounted: function() {
        
    },
    methods: {
        async registrarUsuario() {
            if (this.cliente.NOMBRE == "") {
                toastr.warning("Por favor rellena el campo de Nombre");
                return;
            }

            if (this.cliente.FECHA_DE_NACIMIENTO == "") {
                toastr.warning("Por favor selecciona una fecha de nacimiento");
                return;
            }

            if ($("#selectGenero2").val() == null) {
                toastr.warning("Por favor selecciona alguna opción de género");
                return;
            }

            if (this.cliente.EMAIL == "") {
                toastr.warning("Por favor rellena el campo de Email");
                return;
            }
            if (this.cliente.TELEFONO == "") {
                toastr.warning("Por favor rellena el campo de Teléfono");
                return;
            }

            if (this.cliente.PASSWORD == "") {
                toastr.warning("Por favor rellena el campo de Contraseña");
                return;
            }

            this.cliente.GENERO = $("#selectGenero2").val();
            let post_data = {
                NOMBRE: this.cliente.NOMBRE,
                EMAIL: this.cliente.EMAIL,
                TELEFONO: this.cliente.TELEFONO,
                GENERO: this.cliente.GENERO,
                FECHA_DE_NACIMIENTO: this.cliente.FECHA_DE_NACIMIENTO,
                PASSWORD: this.cliente.PASSWORD,
            };

            let resPostCliente = await axios.post(`${global_apiserver}/public/nutrifit/cliente/`, post_data);
            console.log(resPostCliente)
            if (resPostCliente.data.response === "success") {
                Swal.fire({
                    title: "Registro exitoso",
                    text: "Se ha registrado el usuario exitosamente",
                    icon: "success",
                    showCancelButton: false,
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "2B78C0",
                }).then(function(result) {
                    if (result.value) {
                        window.location.href = './login';
                    }
                });
            } else if (resPostCliente.data.response === "error") {
                Swal.fire({
                    title: "Registro fallido",
                    text: resPostCliente.data.message,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "2B78C0",
                }).then(function(result) {
                    
                });
            } else {
                Swal.fire({
                    title: "Registro fallido",
                    text: "No se ha podigo registrar al usuario, intentelo de nuevo",
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "2B78C0",
                }).then(function(result) {
                    if (result.value) {
                        
                    }
                });
            }
        },
    },
});