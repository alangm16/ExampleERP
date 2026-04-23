axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        form: '',
        name: '',
        email: '',
        whatsapp: '',
        fechaNacimiento: '',
        usuario: {},
        comoNosConociste: '',
        estasInscrito: '',
        terminosCondiciones: false,
        politicaPrivacidad: false,
        error_msg: '',
        campo_vacio_msg: '',
        save_msg: '',
        type_eye_input: false,
        password: '',
        maxDate: "",
        showRulesPassword: false,
        isDissabledForEmail: true,
        isDissabledForData: true,
        debounceTimer: null,
        whatsappCode: null,
        errors: {
            name: '',
            email: '',
            whatsapp: '',
            fechaNacimiento: '',
            password: '',
            terminosCondiciones: '',
            politicaPrivacidad: '',
        }
    },
    watch: {
        name(value) {
            if(!value){
                this.errors.name = 'Por favor, introduce tu nombre';
                this.isDissabledForData = true;
            }else{
                this.errors.name = '';
                this.isDissabledForData = this.getData();
            }
            
        },
        email(value) {
            const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!value) {
                this.errors.email = 'Por favor, introduce tu e-mail';
                this.isDissabledForData = true;
            } else if (!regexCorreo.test(value)) {
                this.errors.email = 'Introduce un correo electrónico válido';
                this.isDissabledForData = true;
            } else {
                this.errors.email = '';
                this.isDissabledForData = this.getData();
            }
        },
        whatsapp(value) {
            if(!value){
                this.errors.whatsapp ='Por favor, introduce tu Whatsapp';
                this.isDissabledForData = true;
            }else{
                this.errors.whatsapp ='';
                this.isDissabledForData = this.getData();
            }
        },
        fechaNacimiento(value) {
            if (!value) {
                this.errors.fechaNacimiento = 'Por favor, introduce tu fecha de nacimiento';
                this.isDissabledForData = true;
            } else {
                const regexFecha = /^\d{4}-\d{2}-\d{2}$/;
                this.errors.fechaNacimiento = regexFecha.test(value)
                    ? ''
                    : 'Por favor, introduce una fecha válida';
                this.isDissabledForData = this.getData();
            }
        },
        password(value) {
            if (!value) {
                this.errors.password = 'Por favor, introduce tu contraseña';
                this.isDissabledForData = true;
                return;
            }
        
            if (this.debounceTimer) clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                const regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[?!@#$%^&*_\-+=]).{8,}$/;
                this.errors.password = regex.test(value)
                    ? ''    
                    : 'La contraseña debe seguir las reglas establecidas';
        
                this.isDissabledForData = this.getData();
            }, 1000);
        },
        terminosCondiciones(value) {
            if (!value) {
                this.errors.terminosCondiciones = 'Debes aceptar los Términos y Condiciones';
                this.isDissabledForData = true;
            } else {
                this.errors.terminosCondiciones = '';
                this.isDissabledForData = this.getData();
            }
        },
        politicaPrivacidad(value) {
            if (!value) {
                this.errors.politicaPrivacidad = 'Debes aceptar las Políticas de Privacidad';
                this.isDissabledForData = true;
            } else {
                this.errors.politicaPrivacidad = '';
                this.isDissabledForData = this.getData();
            }
        },
    },
    mounted() {

        const today = new Date();

        const maxDate = new Date(today);
        maxDate.setDate(today.getDate() - 2);

        this.maxDate = maxDate.toISOString().split('T')[0];

        this.save_msg = $('#save-msg');
        this.pais = "México";

        this.save_msg.hide();

        document.querySelector("#txtFechaNacimiento").max = new Date().toISOString().split("T")[0];
        $("#txtWhatsapp").CcPicker();
        $("#txtWhatsapp").CcPicker("setCountryByCode", "mx");
        //$("#seccion_cp").hide();
        $("#seccion_country").hide();

        window.login_golfhub
        window.email_golfhub
        window.id_golfhub
        window.user_golfhub 

        if (window.golfhub_register == "error") {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Se ha producido un error. Por favor, intenta de nuevo más tarde.'
              });

        } else if (window.golfhub_register == "success") {
            Swal.fire({
                icon: 'success',
                title: '¡Registro exitoso!',
                confirmButtonText:"Ok",
                confirmButtonColor: "#22655E"
              }).then(() => {
                sessionStorage.setItem('registroExitoso', 'true');

                // Redirigir a la página Pagar o a cualquier otra página
                // window.history.back();
              })
            this.clearData();
        } else if (window.golfhub_register == "not data") {
            Swal.fire({
                icon: 'error',
                title: 'Campos faltantes',
                text: 'Por favor, llena los campos faltantes.'
              });
        } 

    },
    methods: {
        registrar() {
           
            this.save_msg.hide();
            if (!this.getData()) return '';
            let data;
            // if (this.pais != "México") {
                data = {
                    name: this.name,
                    email: this.email,
                    whatsapp: this.whatsapp,
                    fechaNacimiento: this.fechaNacimiento,
                    password: this.password,
                    // sexo: this.sexo,
                    // pais: this.pais,
                    // ciudad: this.ciudad,
                    estasInscrito: this.estasInscrito,
                    comoNosConociste: this.comoNosConociste,
                    terminosCondiciones: this.terminosCondiciones,
                    politicaPrivacidad: this.politicaPrivacidad
                };
            // } else {
            //     data = {
            //         name: this.name,
            //         email: this.email,
            //         whatsapp: this.whatsapp,
            //         fechaNacimiento: this.fechaNacimiento,
            //         sexo: this.sexo,
            //         pais: this.pais,
            //         ciudad: this.ciudad,
            //         cp: this.cp,
            //         estasInscrito: this.estasInscrito,
            //         comoNosConociste: this.comoNosConociste,
            //         terminosCondiciones: this.terminosCondiciones,
            //         politicaPrivacidad: this.politicaPrivacidad
            //     };
            // }
            axios
                .post(global_apiserver + '/public/golfhub/clientes/', data)
                .then(response => {
                    if (response.data.response == "error") {
                        $('#error-msg').text(response.data.message);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Se ha producido un error. Por favor, intenta de nuevo más tarde.'
                          });

                    }
                    if (response.data.response == "success") {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Registro exitoso!',
                            ConfirmButtonText:"Ok",
                            confirmButtonColor: "#22655E"
                          }).then(() => {
                            sessionStorage.setItem('registroExitoso', 'true');
        
                            // Redirigir a la página Pagar o a cualquier otra página
                            window.history.back();
                          })
                        this.clearData();
                        // location.href = "#form";
                    }
                })
                .catch(function (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Se ha producido un error. Por favor, intenta de nuevo más tarde.'
                      });
                })
        },
        Compro_email() {
            axios
                .get(global_apiserver + "/public/golfhub/usuario/?email=" + this.email)

                .then(response => {
                    // console.log(response);
                    if (response.data.response === "success") {
                        this.isDissabledForEmail = true;
                        this.errors.email = "Este correo electrónico ya está registrado";
                        let { ID, NOMBRE, WHATSAPP } = response.data.data;
                        this.usuario.ID = ID;
                        this.usuario.NOMBRE = NOMBRE;
                        $("#whatsapp").val(WHATSAPP);
                    } else {
                        this.isDissabledForEmail = false;
                        this.errors.email = "";
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },
        getData() {
            // console.log(this.isDissabledForEmail);
            this.name = $('#txtName').val();
            this.email = $('#txtEmail').val();
            this.whatsapp= $('#txtWhatsapp').val();
            this.fechaNacimiento = $('#txtFechaNacimiento').val();
            this.password = $('#txtPassword').val();

            // this.vsexo = $('input[name="sexo"]').is(':checked');
            // this.sexo = $('input[name="sexo"]:checked').val();
            // if (document.getElementById("cbxEresMexicanoExtranjero").value == "2") {
            //     this.pais_selected = document.getElementById("cbxPais").value;
            // }
            
            this.ciudad = 'null';
            this.cp = 'null'; 
            this.estasInscrito = 'null';
            this.comoNosConociste = 'null';
            this.terminosCondiciones = $('#chkTerminos').is(':checked');
            this.politicaPrivacidad = $('#chkPrivacidad').is(':checked');
            
            // if (this.pais_selected != "") {
            //     this.pais = this.pais_selected;

            // }
            // if (this.pais != "México") {
                if (this.name == false) {
                    return true;
                }
                if (this.email == false) {
                    return true;
                }
                if(this.password == false){
                    return true;
                }

                const regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[?!@#$%^&*_\-+=]).{8,}$/;
        
                if(!regex.test(this.password)) {
                    return true;
                }

                if (this.whatsapp== false) {
                    return true;
                }

                if (this.fechaNacimiento == false) {
                    return true;
                }
                // if (this.vsexo == false) {
                //     Swal.fire({
                //         icon: 'warning',
                //         title: 'Campo vacio...',
                //         text: 'Por favor, selecciona tu género',
                //         ConfirmButtonText:"Ok",
                //         confirmButtonColor: "#C55751"
                //       });
                //     location.href = "#form";
                //     return true;
                // }
                // if (document.getElementById("cbxPais").value==false) {
                //     Swal.fire({
                //         icon: 'warning',
                //         title: 'Campo vacio...',
                //         text: 'Por favor, selecciona tu pais',
                //         ConfirmButtonText:"Ok",
                //         confirmButtonColor: "#C55751"
                //       });
                //     location.href = "#form";
                //     return true;
                // }
                // if (document.getElementById("cbxPais").value ==="-- seleccionar --") {
                //     Swal.fire({
                //         icon: 'warning',
                //         title: 'Campo vacio...',
                //         text: 'Por favor, selecciona tu pais',
                //         ConfirmButtonText:"Ok",
                //         confirmButtonColor: "#C55751"
                //       });
                //     location.href = "#form";
                //     return true;
                // }
               
                
                if (this.terminosCondiciones == false) {
                    return true;
                }
                if (this.politicaPrivacidad == false) {
                    return true;
                }
            // } else {
            //     if (this.name == false) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'Campo vacio...',
            //             text: 'Por favor, introduce tu nombre',
            //             ConfirmButtonText:"Ok",
            //             confirmButtonColor: "#C55751"
            //           });
            //         location.href = "#form";
            //         return '';
            //     }
            //     if (this.email == false) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'Campo vacio...',
            //             text: 'Por favor, introduce tu e-mail',
            //             ConfirmButtonText:"Ok",
            //             confirmButtonColor: "#C55751"
            //           });
            //         location.href = "#form";
            //         return '';
            //     }

            //     if (this.numwhatsapp== false) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'Campo vacio...',
            //             text: 'Por favor, introduce tu Whatsapp',
            //             ConfirmButtonText:"Ok",
            //             confirmButtonColor: "#C55751"
            //           });
            //         location.href = "#form";
            //         return '';
            //     }

            //     if (this.fechaNacimiento == false) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'Campo vacio...',
            //             text: 'Por favor, introduce tu fecha de nacimiento',
            //             ConfirmButtonText:"Ok",
            //             confirmButtonColor: "#C55751"
            //           });
            //         location.href = "#form";
            //         return '';
            //     }
            //     if (this.vsexo == false) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'Campo vacio...',
            //             text: 'Por favor, selecciona tu género',
            //             ConfirmButtonText:"Ok",
            //             confirmButtonColor: "#C55751"
            //           });
            //         location.href = "#form";
            //         return '';
            //     }
            //     if (document.getElementById("cbxEresMexicanoExtranjero").value == "") {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'Campo vacio...',
            //             text: 'Por favor, selecciona tu pais',
            //             ConfirmButtonText:"Ok",
            //             confirmButtonColor: "#C55751"
            //           });
            //         location.href = "#form";
            //         return '';
            //     }
                
            //     if (this.terminosCondiciones == false) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'Campo vacio...',
            //             text: 'Por favor acepta nuestros terminos y condiciones para poder continuar.',
            //             ConfirmButtonText:"Ok",
            //             confirmButtonColor: "#C55751"
            //           });
            //         location.href = "#form";
            //         return '';
            //     }
            //     if (this.politicaPrivacidad == false) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'Campo vacio...',
            //             text: 'Por favor acepta nuestras politicas de privacidad para poder continuar.',
            //             ConfirmButtonText:"Ok",
            //             confirmButtonColor: "#C55751"
            //           });
            //         location.href = "#form";
            //         return '';
            //     }
            // }

            $('#txtWhatsappCode').val($('#txtWhatsapp_phoneCode').val() + '' + this.whatsapp);
            this.whatsappCode = $('#txtWhatsappCode').val();

            return false;
        },
        clearData() {
            $('#form').trigger('reset');
        },
       /**  seccion_form(opcion) {

            //Mexicano
            if (opcion === 1) {
                $("#seccion_cp").show();
                $("#seccion_country").hide();
            }

            //Extranjero
            if (opcion === 2) {
                $("#seccion_cp").hide();
                $("#seccion_country").show();
            }


        }, */
        mostrarContraseña(){
            return this.type_eye_input = !this.type_eye_input
        },
        handleFocus() {
            this.showRulesPassword = true;
            // console.log("El input tiene el foco.");
        },
        handleBlur() {
        this.showRulesPassword = false;
        // console.log("El input ha perdido el foco.");
        }
    }
});
