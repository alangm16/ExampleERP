axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaBahia: true,
        ubicacion: 1,
        button_quitar_imagen: false,
        id_bahia: null,
        imagen: null,
        nombre: "",
        notas: null,
        publica: true,
        pisos: {},
        piso: "",
        precio: "",
    },
    mounted: function () {
        // init
        let th = this;
        this.obtener_pisos();
        let imagen_bahia = new KTImageInput('imagen');
        imagen_bahia.on('change', function (imageInput) {
            $("#imagen").css({
                'background-image': ''
            });
            $("#image-wrapper").css("background-position", `center`);
        });
        //Métodos
        // Valida si hay un Id
        if (id_bahia) {
            this.id_bahia = id_bahia;
            this.vistaNuevaBahia = false;
            this.obtener_bahia();
        }
    },
    methods: {
        obtener_bahia: function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER +
                    '/private/golfhub/bahia/?ubi=' + this.ubicacion + '&id=' + this.id_bahia
                )
                .then((response) => {
                    let bahia = response.data.data;
                    this.imagen = bahia.IMAGEN;
                    if (this.imagen !== null) {
                        $("#imagen").css({
                            'background-image': ``
                        });
                        $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)
                            .css("background-position", `center`);
                    }
                    this.nombre = bahia.NOMBRE;
                    this.notas = bahia.NOTAS;
                    this.publica = bahia.PUBLICA == 1;
                    this.precio = bahia.PRECIO;
                    this.piso = bahia.ID_PISO;
                   
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_pisos: function(){
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER +
                    '/private/golfhub/pisos/'
                )
                .then((response) => {
                   this.pisos=response.data.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
          },
        
        guardar_bahia: async function (opcion) {
            let th = this;
            await this.subir_imagen();
            let post_data = {
                IMAGEN: this.imagen,
                NOMBRE: this.nombre,
                PRECIO: this.precio,
                ID_PISO: this.piso,
                NOTAS: this.notas,
            }
            console.log(post_data);
            await axios
                .post(GLOBAL_APISERVER + '/private/golfhub/bahia/', post_data)
                .then(function (response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Bahia Guardada", "success");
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
        editar_bahia: async function (opcion) {
            let th = this;
            if (this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0) {
                this.imagen = null;
            } else {
                await this.subir_imagen();
            }
            let put_data = {
                ID: this.id_bahia,
                IMAGEN: this.imagen,
                NOMBRE: this.nombre,
                PRECIO: this.precio,
                ID_PISO: this.piso,
                NOTAS: this.notas
                

                
            }
            console.log(put_data);
            await axios
                .put(GLOBAL_APISERVER + '/private/golfhub/bahia/', put_data)
                .then(function (response) {
                    
                    if (response.data.response === "success") {
                        $("#imagen").css({
                            'background-image': ''
                        });
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Bahia Actualizada",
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
        subir_imagen: function () {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_bahia = document.querySelector('[name="imagen"]').files;
            if (imagen_bahia.length > 0) {
                formData.append('myFile', imagen_bahia[0]);
            }

            return axios
                .post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                })
                .then(function (response) {
                    if (response.data.response === "ok") {
                        th.imagen = response.data.filename;
                        //console.log(th.imagen);
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        limpiar_campos: function () {
            $('[data-action="cancel"]').click();
            this.imagen = null;
            this.nombre = "";
            this.notas = null;
            
        },
        opciones(opcion) {
            //Actualizar y Seguir
            if (opcion === 1) {
                return this.obtener_bahia();
            }

            //Guardar/Actualizar y Agregar Nuevo
            if (opcion === 2) {
                return location.href = "./?view=golfhub-gestor-bahia&menu=golfhub-gestor-bahia";
            }

            //Guardar/Actualizar y Salir
            if (opcion === 3) {
                location.href = "./?view=golfhub-gestor-bahias&menu=golfhub-gestor-bahias";
            }
        },
        async cambiarEstadoBahía() {
            const put_data = {
                PUBLICA: this.publica ? 1 : 0
            };
            let opts = {};
            if(this.publica) {
                opts = {
                    title: 'Se ha publicado su bahía',
                    text: 'Su bahía ahora se muestra en el proceso para reservar'
                };
            } else {
                opts = {
                    title: 'Se ha ocultado su bahía',
                    text: 'Su bahía ahora no se muestra en el proceso para reservar'
                };
            }
            const title = this.publica ? 'Se ha públicado su bahía' : '';

            const respPublish = await axios.put(
                GLOBAL_APISERVER + `/private/golfhub/bahia/update_publica/?id=${this.id_bahia}`,
                put_data);

            if(respPublish.data.response === "success") {
                await this.showAlert({icon: 'info', ...opts})
            }
        },
        async showAlert(opts) {
            return await Swal.fire(opts);
        }
    }
});