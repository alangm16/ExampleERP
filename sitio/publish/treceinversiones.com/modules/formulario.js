axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#formulario',
    data: {
        inversionista: {},
        registro: "nuevo",
        mail_usu:""
    },
    watch: {
        'inversionista.CP': {
            handler(value) {
                console.log('el codigo postal introducido')
                this.usar_codigop(value);

            }
        }

    },
    mounted: function() {
        if (id) {
            this.inversionista.ID = id;
            // this.obtener_etapa(id);
        }
        this.obtener_etapa(id);
        // console.log(this.mail_usu);
    },
    methods: {
        obtener_etapa: function(id) {
            axios
                .get(global_apiserver + "/public/crowfounding/etapa/inversionista/?id=" + id)
                .then(response => {
                    this.registro = response.data.data.ETAPA;
                    this.mail_usu = response.data.data.EMAIL;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        contraseñas: function() {
            if (this.inversionista.CONTRASEÑA != this.inversionista.REPCONTRASEÑA) {
                Swal.fire('Error', 'Las contraseñas no coinciden', 'warning');
            }
        },
        guardar_nuevo: function() {
           
            if (!this.inversionista.NOMBRE) return Swal.fire("Error!", "Escribe tu nombre", "warning");
            if (!this.inversionista.APELLIDOS) return Swal.fire("Error!", "Escribe tus apellidos", "warning");
            if (!this.inversionista.CORREO) return Swal.fire("Error!", "Escribe un correo", "warning");
            if (!this.inversionista.CONTRASEÑA) return Swal.fire("Error!", "Escribe una contraseña", "warning");
            if (!this.inversionista.REPCONTRASEÑA) return Swal.fire("Error!", "Repite la contraseña", "warning");
            let post_data = {
                NOMBRE: this.inversionista.NOMBRE,
                APELLIDOS: this.inversionista.APELLIDOS,
                EMAIL: this.inversionista.CORREO,
                CONTRASEÑA: this.inversionista.CONTRASEÑA,
            }
            axios
                .post(global_apiserver + "/public/crowfounding/insert/inversionista/", post_data)
                .then(response => {
                    console.log(response);
                    if (response.data.message == "Inversionista existente pero no coincide la contraseña registrada") {
                        Swal.fire('Error', response.data.message, 'warning');                        
                    }else if (response.data.message == "Inversionista registrado") {
                        Swal.fire('Error', "Inversionista existente con registro completo", 'warning');                        
                    }else if (response.data.message == "Inversionista existente") {
                        Swal.fire({
                            title: "¡Atención!",
                            text: "Ya tienes un registro previo sin completar, ¿Deseas seguir con tu registro?",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonText: "Si",
                            confirmButtonColor: "2B78C0",
                            cancelButtonText: "No",
                            cancelButtonColor: "#C82333",
                        }).then(function(result) {
                            if (result.value) {
                                if (response.data.data.ETAPA == "verificar_correo") {
                                    window.location = "./verificacion?id=" + response.data.data.ID;
                                } else if (response.data.data.ETAPA == "subir_identificacion") {
                                    window.location = "./subir-archivos?id=" + response.data.data.ID;
                                } else {
                                    window.location = "./formulario?id=" + response.data.data.ID;
                                }
                            }
                        });
                    } else if (response.data.message == "Datos registrados correctamente") {
                        Swal.fire({
                            title: "Excelente!",
                            text: "Datos guardados correctamente",
                            icon: "success",
                            timer: 3000,
                            buttons: false,
                            showConfirmButton: false
                        }).then(() => {
                                window.location = "./verificacion?id=" + response.data.data;
                        });                        
                    }
                }).catch(error => {
                    console.log(error);
                });
        },
        guardar_datos: function(registro) {
            // console.log(`El mail del usuario es: ${this.mail_usu}`);
            let direccionamiento = "";
            let put_data = "";
            if (registro == "generales") {
                if (!this.inversionista.GENERO) return Swal.fire("Error!", "Selecciona tu género", "warning");
                if (!this.inversionista.FECHA) return Swal.fire("Error!", "Selecciona tu fecha de nacimiento", "warning");
                if (!this.inversionista.ESTADO) return Swal.fire("Error!", "Escribe tu estado de nacimiento", "warning");
                if (!this.inversionista.NACIONALIDAD) return Swal.fire("Error!", "Escribe tu país de nacimiento", "warning");
                if (!this.inversionista.NUMERO) return Swal.fire("Error!", "Escribe tu número teléfonico", "warning");
                direccionamiento = "subir-archivos";
                put_data = {
                    ID: this.inversionista.ID,
                    GENERO: this.inversionista.GENERO,
                    FECHA_DE_NACIMIENTO: this.inversionista.FECHA,
                    ESTADO_NACIMIENTO: this.inversionista.ESTADO,
                    NACIONALIDAD: this.inversionista.NACIONALIDAD,
                    TELEFONO: this.inversionista.NUMERO,
                    ACTUALIZAR: registro
                }
            }
            if (registro == "perfil") {
                if (!this.inversionista.INVERSION) return Swal.fire("Error!", "Selecciona el monto de inversión", "warning");
                if (!this.inversionista.PROPIETARIO) return Swal.fire("Error!", "Falta una pregunta por responder", "warning");
                if (!this.inversionista.REPRESENTANTE_LEGAL) return Swal.fire("Error!", "Falta una pregunta por responder", "warning");
                direccionamiento = "formulario";
                put_data = {
                    ID: this.inversionista.ID,
                    INVERSION: this.inversionista.INVERSION,
                    PROPIETARIO: this.inversionista.PROPIETARIO,
                    REPRESENTANTE_LEGAL: this.inversionista.REPRESENTANTE_LEGAL,
                    ACTUALIZAR: registro
                }
            }
            if (registro == "domicilio") {
                // (!this.inversionista.VIA) return Swal.fire("Error!", "Escribe la vía", "warning");
                if (!this.inversionista.CALLE) return Swal.fire("Error!", "Escribe la calle", "warning");
                if (!this.inversionista.NUM_EXTERIOR) return Swal.fire("Error!", "Escribe el número exterior", "warning");
                if (!this.inversionista.CP) return Swal.fire("Error!", "Escribe el código postal", "warning");
                if (!this.inversionista.COLONIA) return Swal.fire("Error!", "Escribe la colonia", "warning");
                if (!this.inversionista.MUNICIPIO) return Swal.fire("Error!", "Escribe el municipio", "warning");
                if (!this.inversionista.ESTADO_DOMICILIO) return Swal.fire("Error!", "Escribe el estado", "warning");
                if (!this.inversionista.PAIS_DOMICILIO) return Swal.fire("Error!", "Escribe el país", "warning");
                let domicilio = '[{"CALLE":"' + this.inversionista.CALLE + '","NUM_EXTERIOR":"' + this.inversionista.NUM_EXTERIOR + '","NUM_INTERIOR":"' + this.inversionista.NUM_INTERIOR + '","CP":"' + this.inversionista.CP + '","COLONIA":"' + this.inversionista.COLONIA + '","MUNICIPIO":"' + this.inversionista.MUNICIPIO + '","ESTADO_DOMICILIO":"' + this.inversionista.ESTADO_DOMICLIO + '","PAIS_DOMICILIO":"' + this.inversionista.PAIS_DOMICILIO + '"}]';
                direccionamiento = "login";
                put_data = {
                    ID: this.inversionista.ID,
                    DOMICILIO: domicilio,
                    ACTUALIZAR: registro
                }
            }
            axios
                .put(global_apiserver + "/public/crowfounding/actualizar/datos/inversionista/", put_data)
                .then(response => {
                    console.log(response);
                    if (response.data.response == "error") {
                        Swal.fire('Error', response.data.message, 'warning');
                    } else if (response.data.response == "success") {
                        if(registro == "domicilio"){
                            Swal.fire({
                                    title: 'Registro exitoso!',
                                    icon: "success",
                                    html: `<div class="">
                                    <form id="contactForm" method="POST">
                                        <p>Has finalizado tu registro, deseas dirigirte a tu panel administrativo?</p>
                                        <div class="conact-form-item"> 
                                            <div class="row">
                                                <div class="col-lg-2 col-md-6"></div>
                                                <div class="col-lg-8 col-md-6" hidden>
                                                    <div class="input-box mt-20">
                                                        <input type="text" placeholder="Email" id="email" name="email" value="`+ this.mail_usu +`">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="input-box mt-20 text-center">
                                                        <button class="main-btn" type="submit" name="login" value="login">Entrar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <?php 
                               if($mensaje_error != ""): ?>
                                <script type="text/javascript">                    
                                     Swal.fire({
                                                title: "Atención!",
                                                text: "<?php echo $mensaje_error; ?>",
                                                icon: "error",
                                                comfirmButtonText: "Ok"
                                            }).then(result => {
                                                if (result.isConfirmed) {
                                                     window.location = "./login";
                                                }else{
                                                }
                                            })
                                 </script>
                              <?php endif; ?>
                                </div>`,
                                    confirmButtonText: 'Salir',
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location = "./login";
                                      }
                                });
                        }else{
                            Swal.fire({
                                title: "Excelente!",
                                text: "Datos guardados correctamente",
                                icon: "success",
                                timer: 3000,
                                buttons: false,
                                showConfirmButton: false
                            }).then(() => {
                                if (direccionamiento == "login") {
                                    window.location = "./login";
                                } else {
                                    window.location = "./" + direccionamiento + "?id=" + response.data.data;
                                }
                            }); 
                        }
                        // Swal.fire({
                        //     title: "Excelente!",
                        //     text: "Datos guardados correctamente",
                        //     icon: "success",
                        //     timer: 3000,
                        //     buttons: false,
                        //     showConfirmButton: false
                        // }).then(() => {
                        //     if (direccionamiento == "login") {
                        //         //window.location = "./login";
                        //     } else {
                        //         window.location = "./" + direccionamiento + "?id=" + response.data.data;
                        //     }
                        // });
                    }
                }).catch(error => {
                    console.log(error);
                });
        },
        usar_codigop: function(codigo) {
            console.log('Entando a la funcion de codigo postal');
            const options = {
                method: 'GET',
                url: 'https://codigo-postales-mexico-gratis.p.rapidapi.com/code_postal/consulta/cp.php',
                params: { cp: codigo },
                headers: {
                    'X-RapidAPI-Key': '2372b50a5bmsha10fc10fa18c99dp10a1e2jsn45b76bf4ae93',
                    'X-RapidAPI-Host': 'codigo-postales-mexico-gratis.p.rapidapi.com'
                }
            };

            axios.request(options)
                .then(response => {
                    this.inversionista.MUNICIPIO = response.data.response.municipio;
                    this.inversionista.ESTADO_DOMICILIO = response.data.response.estado;
                    this.inversionista.PAIS_DOMICILIO = response.data.response.estado ? "Mexico" : '';
                    console.log(response.data);
                    console.log(response.data.response.estado);
                    console.log(response.data.response.municipio);
                }).catch(error => {
                    console.error(error);
                });
        },
        saludar: function (){
            console.log('Hola que hace');
        }
    },
});

