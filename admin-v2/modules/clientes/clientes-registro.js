axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevacliente: true,
        id: null,
        cliente: {TIPO: ""}
    },
    mounted: function () {
        // init
        let th = this;
        //Métodos
        // Valida si hay un Id
        if (id) {
            this.id = id;
            this.vistaNuevacliente = false;
            this.obtener_cliente();
        }
    },
    methods: {
        obtener_cliente: function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER +
                    '/private/crm/cliente/?id=' + this.id
                )
                .then((response) => {
                    console.log(response);
                    this.cliente = response.data.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        guardar_cliente: async function (opcion) {
            let th = this;
            let post_data = {
                NOMBRE: this.cliente.NOMBRE,
                EMAIL: this.cliente.EMAIL,
                TELEFONO: this.cliente.TELEFONO,
               TIPO:this.cliente.TIPO
            }
            
            await axios
                .post(GLOBAL_APISERVER + '/private/crm/cliente/', post_data)
                .then(function (response) {
                    console.log(response);
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Cliente Guardado", "success");
                        $("#imagen").css({
                            'background-image': ''
                        });
                        th.opciones(opcion);
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        editar_cliente: async function (opcion) {
            let th = this;
            let put_data = {
                ID: this.cliente.ID,
                NOMBRE: this.cliente.NOMBRE,
                EMAIL: this.cliente.EMAIL,
                TELEFONO: this.cliente.TELEFONO,
               TIPO:this.cliente.TIPO
            }
            console.log(put_data);
            await axios
                .put(GLOBAL_APISERVER + '/private/crm/cliente/', put_data)
                .then(function (response) {
                    console.log(response)
                    if (response.data.response === "success") {
                        $("#imagen").css({
                            'background-image': ''
                        });
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Cliente Actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            } else {
                                th.opciones(opcion);
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        limpiar_campos: function () {
            $('[data-action="cancel"]').click();
            this.cliente = {};
        },
        opciones(opcion) {
            //Actualizar y Seguir
            if (opcion === 1) {
                return this.obtener_cliente();
            }

            //Guardar/Actualizar y Agregar Nuevo
            if (opcion === 2) {
                return location.href = "./?view=rentals-registro-cliente&menu=rentals-registro-cliente";
            }

            //Guardar/Actualizar y Salir
            if (opcion === 3) {
                location.href = "./?view=rentals-registro-clientees&menu=rentals-registro-clientees";
            }
        },
    }
});