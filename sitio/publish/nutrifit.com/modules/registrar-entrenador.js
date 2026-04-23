axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#registrar',
    data: {
      entrenador: { NOMBRE: '', EMAIL: '', GENERO: '', FECHA_DE_NACIMIENTO: '', PASSWORD: '' },
      entrenadores: [],
      entrenador_seleccionado: 0,
      sinEntrenadores: false,
    },
  watch: {
      entrenador_seleccionado: {
      handler(val) {
          console.log(val);
          this.entrenador.EMAIL = val;
          const buscarInstructor = this.entrenadores.find(
            (entrenador) => entrenador.EMAIL === val
          );
          if (!buscarInstructor) {
            toastr.warning(`No hay ningun entrenador que esté registrado con el correo ${val}`);
            return;
          }
          // console.log(buscarInstructor.NOMBRE);
          this.entrenador.NOMBRE = buscarInstructor.NOMBRE;
      },
      deep: true
    },
    },
    mounted: function() {
      this.obtener_entrenadores();
    },
    methods: {
        async registrarUsuario() {
            if ($("#selectEntrenador").val() == null) {
                toastr.warning("Por favor selecciona un entrenador");
                return;
            }

            if (this.entrenador.FECHA_DE_NACIMIENTO == "") {
                toastr.warning("Por favor selecciona una fecha de nacimiento");
                return;
            }

            if ($("#selectGenero2").val() == null) {
                toastr.warning("Por favor selecciona alguna opción de género");
                return;
            }

            if (this.entrenador.PASSWORD == "") {
                toastr.warning("Por favor rellena el campo de Contraseña");
                return;
            }

            this.entrenador.GENERO = $("#selectGenero2").val();
            let post_data = {
                NOMBRE: this.entrenador.NOMBRE,
                EMAIL: this.entrenador.EMAIL,
                GENERO: this.entrenador.GENERO,
                FECHA_DE_NACIMIENTO: this.entrenador.FECHA_DE_NACIMIENTO,
                PASSWORD: this.entrenador.PASSWORD,
        };
        console.log(post_data);

            let resPostCliente = await axios.post(`${global_apiserver}/public/nutrifit/entrenador/`, post_data);
      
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
      async obtener_entrenadores() {
        // entrenadores que aún no están registrados en Nutrifit
      await axios
        .get(`${global_apiserver}/public/nutrifit/entrenadores_sin_registro/`)
        .then(async response => {
          console.log(response.data.data);
          if (response.data.data.length === 0) {
            await toastr.warning("Parece que no hay ningún entrenador sin una cuenta en este momento.");
            this.sinEntrenadores = true;
            return;
          }
          this.entrenadores = await response.data.data;
          console.log(this.entrenadores.length);
        });
      }
    },
});