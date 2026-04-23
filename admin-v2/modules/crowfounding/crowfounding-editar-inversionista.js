axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevoInversionista: true,
    	ubicacion: 1,
    	accesos_directos: [],
        id_inversionista: "",
        nombre: "",
        inversionista: "",
        email:"",
        contraseña: "",
        contraseña2: "",
        activo:false,
         link_token:"",
        email_instancia:"",
        id_template:"",
        titulo:""
    },
    mounted: function() {
        $('#user-password:input[type=password]').keyup(function() {
            var pswd = $(this).val();
                // valida longitud
                if ( pswd.length < 8 ) {
                    $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                    num=false;
                } else {
                    $('#valida-longitud').removeClass('invalid-feedback').addClass('valid-feedback');
                    num=true;
                }
                // valida mayúscula
                if ( pswd.match(/[A-Z]/) == null) {
                    $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                    mayus=false;

                } else {
                    $('#valida-mayuscula').removeClass('invalid-feedback').addClass('valid-feedback');
                    mayus=true;
                }
                //valida numero
                if ( pswd.match(/\d/) == null) {
                    $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                    letras=false;
                } else {
                    $('#valida-numero').removeClass('invalid-feedback').addClass('valid-feedback');
                    letras=true;
                }
                //valida passwords
                if(letras&&mayus&&num){
                  $('#user-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
              }
              else{
                  $('#user-password').removeClass('is-valid').addClass('is-invalid');
              }
          });
        $('#confirma-password:input[type=password]').keyup(function() {
            var pswd = $(this).val();
            var first_pswd = $("#user-password").val();
               // pass_cumple_condiciones = true;
               if ( pswd != first_pswd) {
                $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                match=false;
            } else {
                $('#valida-pass').removeClass('invalid-feedback').addClass('valid-feedback');
                match=true;
            }
                //valida passwords
                if(match){
                  $('#confirma-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
              }
              else{
                  $('#confirma-password').removeClass('is-valid').addClass('is-invalid');
              }
                // valida longitud
                if ( pswd.length < 8 ) {
                    $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                    num=false;
                } else {
                    $('#valida-longitud').removeClass('invalid-feedback').addClass('valid-feedback');
                    num=true;
                }
                // valida mayúscula
                if ( pswd.match(/[A-Z]/) == null) {
                    $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                    mayus=false;

                } else {
                    $('#valida-mayuscula').removeClass('invalid-feedback').addClass('valid-feedback');
                    mayus=true;
                }
                //valida numero
                if ( pswd.match(/\d/) == null) {
                    $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                    letras=false;
                } else {
                    $('#valida-numero').removeClass('invalid-feedback').addClass('valid-feedback');
                    letras=true;
                }

                //valida passwords
                if(letras&&mayus&&num){
                  $('#user-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
              }
              else{
                  $('#user-password').removeClass('is-valid').addClass('is-invalid');
              }
          });


        let th = this;

        // Valida si hay un Id
        if(id) {
            // console.log("Hola");
            this.id_inversionista = id;
            this.vistaNuevoInversionista = false;
            this.obtener_inversionista();
        }
        
    },
    methods: {
        obtener_inversionista: function() {
        	let th = this;
        	axios
        	.get(
             GLOBAL_APISERVER + '/private/usuarios/get/usuario/?id='+this.id_inversionista
             )
        	.then(response => {
        		let inversionista = response.data.data;
                console.log(response);
                this.nombre = inversionista.NOMBRE;
                this.inversionista = inversionista.USUARIO;
                this.email = inversionista.EMAIL;
                this.contraseña = inversionista.PASSWORD;
                this.activo = inversionista.ACTIVO;
                this.link_token=inversionista.LINK_TOKEN;
                this.email_instancia=inversionista.EMAIL_INSTANCIA;
                this.id_template=inversionista.ID_TEMPLATE_MAILJET;
                this.titulo=inversionista.TITULO;
                if(this.activo=="0")
                {
                    this.activo=false;
                }
            })
        	.catch(function (error) {
        		console.log(error);
        	});
        },
        
        guardar_inversionista:async function(opcion) {
            if(this.activo==false)
                {
                    this.activo="0";
                }else
                {
                    this.activo="1";
                }
            let th = this;
            let correo_validacion = new RegExp(/\S+@\S+\.\S+/);
            let correo = correo_validacion.test(th.email);
            if(!correo) return toastr.warning("Escribe una dirección de correo valida");
            let post_data = {
            	NOMBRE: this.nombre,
                USUARIO: this.inversionista,
                EMAIL: this.email,
                PASSWORD: this.contraseña,
                ACTIVO: this.activo
            }
            await axios.post(GLOBAL_APISERVER + '/private/usuarios/insert/usuario/', post_data
            	).then(function(response) {
            		if (response.data.response == "success") {
                        axios
                        .get(
                         GLOBAL_APISERVER + '/private/usuarios/get/usuario/?nombre='+th.nombre
                         )
                        .then(response => {
                            let post_data = {
                                NOMBRE: th.nombre,
                                ID_USUARIO_PUBLICO: response.data.data.ID
                            }
                            axios.post(GLOBAL_APISERVER + '/private/crowfounding/inversionista/', post_data
                                ).then(function(response) {
                                    if (response.data.response == "success") {
                                        Swal.fire("¡Excelente!", "Inversionista guardado", "success");
                                        th.opciones(opcion);
                                    }
                                    else{
                                        toastr.error(response.data.message);
                                    }
                                })
                                .catch(function(error){
                                    console.log(error);
                                });
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
            		}
            		else{
            			toastr.error(response.data.message);
            		}
            	})
            	.catch(function(error){
            		console.log(error);
            	});
            },
            editar_inversionista: async function(opcion) {
                let th = this;
                let correo_validacion = new RegExp(/\S+@\S+\.\S+/);
                let correo = correo_validacion.test(th.email);
                if(!correo) return toastr.warning("Escribe una dirección de correo valida");
                let put_data = {
                    ID: this.id_inversionista,
                    NOMBRE: this.nombre,
                    USUARIO: this.inversionista,
                    EMAIL: this.email,
                      //  PASSWORD: this.contraseña,
                      ACTIVO: this.activo
                  }
                  await axios.put(GLOBAL_APISERVER + '/private/usuarios/update/usuario/', put_data
                    ).then(function(response) {
                        if(response.data.response === "success"){
                            let put_data = {
                                ID_USUARIO_PUBLICO: th.id_inversionista,
                                NOMBRE: th.nombre
                            }
                            axios.put(GLOBAL_APISERVER + '/private/crowfounding/inversionista/', put_data
                                ).then(function(response) {
                                    if(response.data.response === "success"){
                                        Swal.fire("¡Excelente!", "Inversionista actualizado", "success");
                                        th.opciones(opcion);
                                    }
                                    else {
                                        toastr.error(response.data.message);
                                    }
                                })
                                .catch(function(error){
                                    console.log(error);
                                });
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                    });
                },
                opciones(opcion){
    		//Actualizar y Seguir
            if(opcion === 1) { return location.href ="./?view=crowfounding-editar-inversionista&menu=crowfounding-editar-inversionista&id=" + this.id_inversionista; }

    		//Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=crowfounding-editar-inversionista&menu=crowfounding-editar-inversionista"; }

    		//Guardar/Actualizar y Salir
            if(opcion === 3) {return location.href ="./?view=crowfounding-inversionistas&menu=crowfounding-inversionistas"; }

        },
        recuperar_contraseña:function()
        {
            let th = this;
            let correo_validacion = new RegExp(/\S+@\S+\.\S+/);
            let correo = correo_validacion.test(th.email);
            if(!correo) return toastr.warning("Escribe una dirección de correo valida");
            axios
            .get(
             GLOBAL_APISERVER + '/public/usuarios/recuperapass/usuarios/publicos/?email='+this.email+'&link='+this.link_token
              +'&titulo='+this.titulo+'&template='+this.id_template+
             '&einstancia='+this.email_instancia
             )
            .then(function(response) {
                if (response.data.response == "success") {
                Swal.fire({
                            title: "¡Excelente!",
                            text: "Se te ha enviado un correo para recuperar tu contraseña",
                            icon: "success",
                            comfirmButtonText: "Ok"
                })}else if (response.data.response == "error"){
                    Swal.fire({
                            title: "¡Error!",
                            text: "Inversionista no encontrado",
                            icon: "error",
                            comfirmButtonText: "Ok"
                })
                }
            })
            .catch(function (error) {
                console.log(error);
            });

        }
    }
});