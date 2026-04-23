axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        //Variables requeridas para cualquier formulario
        vistaIsNuevo: true,
        id: null,
        base: GLOBAL_PUBLIC_REPO + "/",
        //Variables de acuerdo con el formaulario
        textNombre: "",
        textMarca: "",
        textModelo: "",
        imagen_equipo: ""
    },
    mounted: async function () {
        let th = this;        
        this.id = id; 
        
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');

        // Se activa el flujo para actualizar un registro exsitente
        if (id) {
            this.vistaIsNuevo = false;
            await this.obtener_equipo();
        }
        // se activa el flujo para insertar un nuevo registro
        else {
            this.vistaIsNuevo = true;
        }        

    },
    methods: {
        cancel: async function () {
            this.vistaIsNuevo = true,
                this.id = null,
                this.errors_inputs = [],
                //Variables de acuerdo con el formaulario
                this.selectEquipoSeleccionado = "",
                this.textMarca = "",
                this.textModelo = "",
                this.textNumSerie = "",
                this.textFechaFabricacion = "",
                this.textFechaCompra = "",
                this.band_fecha_fabri = false,
                this.band_fecha_compra = false,
                this.band_fecha_cadu = false,
                this.band_periocidad = false,
                this.band_fecha_insp = false,
                this.band_parque = false,
                this.parques = [],
                this.parque = ""
        },
        obtener_equipo: function () {
        let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/zonaepi/equipo_proteccion_catalogo/?id=' + this.id
            )
            .then(response => {
                let equipo = response.data.data;

                if (equipo.APOYO_VISUAL){
                    $("#image-wrapper-producto").css("background-image",`url('${GLOBAL_REPOSERVER}/public/${equipo.APOYO_VISUAL}')`);
                }

                this.textNombre = equipo.DESCRIPCION_GENERAL;
                this.textMarca = equipo.MARCA_REFERENCIA;
                this.textModelo = equipo.MODELO;
                this.imagen_equipo = equipo.APOYO_VISUAL;
                
            })
            .catch(function (error) {
                console.log(error);
            });

        }, 
        subir_imagen: async function(_imagen)
        {
            let th = this;
            let formulario_imagen = new FormData();
            if(document.querySelector(`[name="${_imagen}"]`).files.length === 0)
            {
                return;
            }
            //Conversión tipo imagenes a webp
            let imagen = document.querySelector(`[name="${_imagen}"]`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let nuevo_nombre = arrname.join('.');
            imagen[0].name == nuevo_nombre;
            var nuevo_archivo = new File([imagen[0]], nuevo_nombre, {type: "image/webp", lastModified: imagen[0].lastModified});
            if (imagen.length > 0)
            {
                formulario_imagen.append('myFile', nuevo_archivo);
            }

            //Subimos la imagen al repositorio y nos regresa el nombre de la imagen
            await axios.post(GLOBAL_APISERVER + `/private/zonaepi/upload_by_name/`, formulario_imagen, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response){
                if(response.data.response === "success")
                {
                    th.imagen_equipo = response.data.data;
                }
                else
                {
                    th.imagen_equipo = null;
                }
            }).catch(function(error){
                th.imagen_equipo = null;
                toastr.error("Error al intentar subir la imagen: " + error.message);
            });
        },    
        guardar: async function () {            
            let th = this;

            await this.subir_imagen("input_imagen_producto");

            if(th.textNombre == '' || th.textNombre == undefined) return toastr.error("Ingrese el nombre del equipo");
            if(th.textMarca == '' || th.textMarca == undefined) return toastr.error("Ingrese la marca del equipo");
            if(th.textModelo == '' || th.textModelo == undefined) return toastr.error("Ingrese el modelo del equipo");

            let send_data = {
                ID: th.id,
                NOMBRE: this.textNombre,
                MARCA: this.textMarca,
                MODELO: this.textModelo,
                IMAGEN: this.imagen_equipo,
            };

            // Si es nuevo, se inserta
            if (this.vistaIsNuevo) { //Voy a insertar
                axios.post(GLOBAL_APISERVER + '/private/zonaepi/equipo_proteccion_catalogo/', send_data
                ).then(function (response) {
                    console.log(response)
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Registro insertado",
                            icon: "success",                            
                            comfirmButtonText: "aceptar",
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        let { message, errors } = response.data;

                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                    .catch(function (error) {
                        console.log(error);
                    });
            }
            //Si no es nuevo, es por qué ya existe y se actualiza
            else { //Voy a actualizar
                axios.put(GLOBAL_APISERVER + '/private/zonaepi/equipo_proteccion_catalogo/', send_data
                ).then(function (response) {
                    console.log(response)
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Registro actualizado",
                            icon: "success",
                            comfirmButtonText: "aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        let { message, errors } = response.data;

                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                    .catch(function (error) {
                        console.log(error);
                    });
            }

        },

    },
});