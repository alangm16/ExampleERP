axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevoUsuario: true,
    	ubicacion: 1,
    	accesos_directos: [],
        id_usuario: "",
        nombre: "",
        usuario: "",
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
            this.id_usuario = id;
            this.vistaNuevoUsuario = false;
            this.obtener_usuario();
        }
        
    },
    methods: {
        obtener_usuario: function() {
        	let th = this;
        	axios
        	.get(
             GLOBAL_APISERVER + '/private/usuarios/get/usuario/?id='+this.id_usuario
             )
        	.then(response => {
        		let usuario = response.data.data;
                console.log(response);
                this.nombre = usuario.NOMBRE;
                this.usuario = usuario.USUARIO;
                this.email = usuario.EMAIL;
                this.contraseña = usuario.PASSWORD;
                this.activo = usuario.ACTIVO;
                this.link_token=usuario.LINK_TOKEN;
                this.email_instancia=usuario.EMAIL_INSTANCIA;
                this.id_template=usuario.ID_TEMPLATE_MAILJET;
                this.titulo=usuario.TITULO;
                if(this.activo=="0")
                {
                    this.activo=false;
                }
            })
        	.catch(function (error) {
        		console.log(error);
        	});
        },
        
        guardar_usuario:async function(opcion) {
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
                USUARIO: this.usuario,
                EMAIL: this.email,
                PASSWORD: this.contraseña,
                ACTIVO: this.activo
            }
            await axios.post(GLOBAL_APISERVER + '/private/usuarios/insert/usuario/', post_data
            	).then(function(response) {
            		if (response.data.response == "success") {
            			Swal.fire("¡Excelente!", "Usuario guardado", "success");
            			th.opciones(opcion);
            		}
            		else{
            			toastr.error(response.data.message);
            		}
            	})
            	.catch(function(error){
            		console.log(error);
            	});
            },
            editar_usuario: async function(opcion) {
                let th = this;
                let correo_validacion = new RegExp(/\S+@\S+\.\S+/);
                let correo = correo_validacion.test(th.email);
                if(!correo) return toastr.warning("Escribe una dirección de correo valida");
                let put_data = {
                    ID: this.id_usuario,
                    NOMBRE: this.nombre,
                    USUARIO: this.usuario,
                    EMAIL: this.email,
                      //  PASSWORD: this.contraseña,
                      ACTIVO: this.activo
                  }
                  await axios.put(GLOBAL_APISERVER + '/private/usuarios/update/usuario/', put_data
                    ).then(function(response) {
                        if(response.data.response === "success"){
                          Swal.fire("¡Excelente!", "Usuario actualizado", "success");
                            th.opciones(opcion);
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
            if(opcion === 1) { return location.href ="./?view=webinars-usuarios-conf-usuario&menu=webinars-usuarios-conf-usuario&id=" + this.id_usuario; }

    		//Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=webinars-usuarios-conf-usuario&menu=webinars-usuarios-conf-usuario"; }

    		//Guardar/Actualizar y Salir
            if(opcion === 3) {return location.href ="./?view=webinars-usuarios-administrar&menu=webinars-usuarios-administrar"; }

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
                            text: "Usuario no encontrado",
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