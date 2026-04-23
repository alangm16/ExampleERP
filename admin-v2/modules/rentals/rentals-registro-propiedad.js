axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaPropiedad: true,
        id_propiedad: null,
        propiedad: {}
    },
    mounted: function () {
        // init
        let th = this;
        //Métodos
        // Valida si hay un Id
        if (id_propiedad) {
            this.id_propiedad = id_propiedad;
            this.vistaNuevaPropiedad = false;
            this.obtener_propiedad();
        }
    },
    methods: {
        obtener_propiedad: function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER +
                    '/private/rentals/propiedad/?id=' + this.id_propiedad
                )
                .then((response) => {
                    this.propiedad = response.data.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        guardar_propiedad: async function (opcion) {
            let th = this;
            let post_data = {
                NOMBRE_INQUILINO: this.propiedad.NOMBRE_INQUILINO,
                EMAIL: this.propiedad.EMAIL,
                TELEFONO: this.propiedad.TELEFONO,
                NOMBRE_PROPIEDAD: this.propiedad.NOMBRE_PROPIEDAD,
                CALLE: this.propiedad.CALLE,
                NUMERO: this.propiedad.NUMERO,
                COLONIA: this.propiedad.COLONIA,
                ESTADO: this.propiedad.ESTADO,
                CODIGO_POSTAL: this.propiedad.CODIGO_POSTAL,
            }
            console.log(post_data);
            await axios
                .post(GLOBAL_APISERVER + '/private/rentals/propiedad/', post_data)
                .then(function (response) {
                    console.log(response);
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Propiedad Guardada", "success");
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
        editar_propiedad: async function (opcion) {
            let th = this;
            let put_data = {
                ID: this.propiedad.ID,
                NOMBRE_INQUILINO: this.propiedad.NOMBRE_INQUILINO,
                EMAIL: this.propiedad.EMAIL,
                TELEFONO: this.propiedad.TELEFONO,
                NOMBRE_PROPIEDAD: this.propiedad.NOMBRE_PROPIEDAD,
                CALLE: this.propiedad.CALLE,
                NUMERO: this.propiedad.NUMERO,
                COLONIA: this.propiedad.COLONIA,
                ESTADO: this.propiedad.ESTADO,
                CODIGO_POSTAL: this.propiedad.CODIGO_POSTAL,
            }
            console.log(put_data);
            await axios
                .put(GLOBAL_APISERVER + '/private/rentals/propiedad/', put_data)
                .then(function (response) {
                    console.log(response)
                    if (response.data.response === "success") {
                        $("#imagen").css({
                            'background-image': ''
                        });
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Propiedad Actualizada",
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
            this.propiedad = {};
        },
        opciones(opcion) {
            //Actualizar y Seguir
            if (opcion === 1) {
                return this.obtener_propiedad();
            }

            //Guardar/Actualizar y Agregar Nuevo
            if (opcion === 2) {
                return location.href = "./?view=rentals-registro-propiedad&menu=rentals-registro-propiedad";
            }

            //Guardar/Actualizar y Salir
            if (opcion === 3) {
                location.href = "./?view=rentals-registro-propiedades&menu=rentals-registro-propiedades";
            }
        },
    }
});