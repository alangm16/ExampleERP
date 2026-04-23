axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#myTabContent',
  data: {
    ID: null,
    reservacionCanjeada: {}
    },
    computed: {
    },
    mounted: async function () {
        // let th = this;
        this.ID=id;
        // console.log(this.id);
        
        //  await this.obtener_bahias();
    },
    methods: {
         cancelar_reserva: function () {
            Swal.fire({
                title: "¿Seguro que no quieres realizar la compra?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar!",
                confirmButtonColor: "#fe5642",
                cancelButtonText: "No",
                cancelButtonColor: "#CCC",
            }).then((result) => {
              if (result.isConfirmed) {
                const STATUS = "cancelada";
                axios
                .get(`${global_apiserver}/public/nutrifit/update_status_consulta/?status=${STATUS}&id=${this.ID}`)
                .then(response => {
                  console.log(response);
                  window.location.href = "./inicio";
                })
                .catch(error => {
                  console.log(error);
                })
                    
                }
            });
      },
      pagarCupon(e) {
        e.preventDefault();
        
        const reservacionCupon = encodeURIComponent(e.target.dataset.reservacionCupon);
        const STATUS = "pagada";
        if (reservacionCupon === "Canjeado") {
          return;
        }
        axios
                .get(`${global_apiserver}/public/nutrifit/cupon/update_status_consulta/?status=${STATUS}&cupon=${reservacionCupon}`)
                .then(response => {
                  console.log(response);
                  // this.$set(this.reservacionPagada, reservacionCupon, true);
                  if (response.data.response === "success") {
                    e.target.innerHTML = "Pagado";
                    e.target.classList.add("disabled");
                    Swal.fire({
                      title: "La reservación ha sido pagada.",
                      icon: "success",
                      showConfirmButton: false,
                      position: "top-end",
                      toast: true,
                      timer: 2000, // Duración en milisegundos (3 segundos en este ejemplo)
                      timerProgressBar: true,
                    });
                    return;
                }
                Swal.fire({
                title: "Ocurrio un error. Intente nuevamente.",
                icon: "error",
                showConfirmButton: false,
                position: "top-end",
                toast: true,
                timer: 2000, // Duración en milisegundos (3 segundos en este ejemplo)
                timerProgressBar: true,
              })
                })
                .catch(error => {
                  console.log(error);
                })
      },
      finalizarPago(e) {
        e.preventDefault();
          Swal.fire({
                title: "Inicie sesión para ver sus reservaciones en su perfil.",
                icon: "success",
                showCancelButton: false,
                confirmButtonText: "Aceptar!",
                confirmButtonColor: "#fe5642",
            }).then((result) => {
              if (result.isConfirmed) {
                localStorage.removeItem("NUTRIFIT_IDS");
                window.location.href = "./login";
                    
                }
            });
      }
    }
});