axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
	data: {
		estado: "",
		origen_estado: "",
		ciudad: "",
		origen_ciudad: "",
		destino_estados: "",
		estados_destino: "",
		destino_ciudad: "",
		ciudad_destino: "",
		response_data: [],
        origen: "",
        toneladas:"",
        cotizacion: "",
        nombre:"",
        apellidos:"",
        correo:"",
        celular:"",

	},

    mounted: async function () {
		let th = this;
        this.obtener_estado_origen();
        this.cotizacion = "0.0";
    },
    methods: {
		obtener_estado_origen: function(){
			axios
                .get(global_apiserver + "/public/website/ardenes/estado_origen/")
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.origen_estado =  response.data.data;
                })
                .catch(error => {
                    console.log(error);
                });
		},
        obtener_ciudad_origen: function(){
			axios
                .get(global_apiserver + "/public/website/ardenes/ciudad_origen/?estado=" + this.estado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.origen_ciudad =  response.data.data;
                })
                .catch(error => {
                    console.log(error);
                });
		},
        obtener_estado_destino: function(){
            axios
                .get(global_apiserver + "/public/website/ardenes/estado_destino/?estado=" + this.estado + "&ciudad=" +this.ciudad)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.estados_destino = response.data.data;
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_ciudad_destino: function(){
            axios
                .get(global_apiserver + "/public/website/ardenes/ciudad_destino/?estado=" + this.estado + "&ciudad=" +this.ciudad + "&destino_estados=" +this.destino_estados)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.ciudad_destino = response.data.data;
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_cotizacion: function(){
            if (this.estado == "") {
                let mensaje = "Es necesario llenar el campo estado de origen.";
                this.advertecias(mensaje);
            }else if (this.ciudad == "") {
                let mensaje = "Es necesario llenar el campo ciudad de origen.";
                this.advertecias(mensaje);
            }else if (this.destino_estados == "") {
                let mensaje = "Es necesario llenar el campo estado de destino.";
                this.advertecias(mensaje);
            }else if (this.destino_ciudad =="") {
                let mensaje = "Es necesario llenar el campo ciudad de destino.";
                this.advertecias(mensaje);
            }else if (this.toneladas=="") {
                let mensaje = "Es necesario llenar el campo toneladas";
                this.advertecias(mensaje);
            }else{
                axios
                .get(global_apiserver + "/public/website/ardenes/cotizacion/?estado=" + this.estado + "&ciudad=" +this.ciudad + "&destino_estados=" +this.destino_estados +"&destino_ciudad=" +this.destino_ciudad +"&toneladas=" +this.toneladas)
                .then(response =>{
                    if (response.data.response == "error") {
                        this.cotizacion = response.data.data;
                        this.mostrar_modal_enviar_coti();
                    }else{
                        this.cotizacion = response.data.data;
                        this.mostrar_modal_enviar_coti();
                    }
                        
                })
                .catch(error => {
                    console.log(error);
                })
            }
            
        },funcionhola: function(){
            console.log("entro");

        },enviar_cotizacion: function(){
            let th = this;
                if (this.nombre =="") {
                let mensaje = "Es necesario llenar el campo Nombre.";
                this.advertecias(mensaje);
            }else if (this.apellidos == "") {
                let mensaje = "Es necesario llenar el campo Apellido.";
                this.advertecias(mensaje);
            }else if (this.correo == ""){
                let mensaje = "Es necesario llenar el campo Email.";
                this.advertecias(mensaje);
            }else if (this.celular ==""){
                let mensaje = "Es necesario llenar el campo Telefono.";
                this.advertecias(mensaje);
            }else{
                grecaptcha.ready(function() {
                    grecaptcha.execute('6LdlAEohAAAAAGf5mbsYvejtpkINspCuYaE_EVfQ', {action: 'submit'}).then(function(token) {
                        axios
                            .get(global_apiserver + "/public/website/captcha/verificar/?token=" +token + "&action=validarenvio")
                            .then(datos=>{
                                if (datos.data.message == "CAPTCHA VALIDO") {
                                    document.getElementById('g-recaptcha-error').innerHTML = '';
                                      th.send_mail_to_ardenes(th.cotizacion);
                                      th.send_mail_to_cliente(th.cotizacion);
                                      $('#modal_envio').modal('hide');
                                }else{
                                    document.getElementById('g-recaptcha-error').innerHTML = '<div class="alert alert-danger" role="alert">Invalid captcha</div>';
                                }
                            })
                    })
                  })
            }         
        },advertecias:function(mensaje){
            Swal.fire({
                title: "Advertencia",
                text: mensaje,
                icon: "warning",
                showCancelButton: false,
                confirmButtonText: "Aceptar",
                confirmButtonColor: "2B78C0",
            })
        },
        mostrar_modal_enviar_coti: function() {
            $('#modal_envio').modal('show');
        },
        send_mail_to_ardenes: function(resultado_cotizacion) {
            let mensaje = "El cliente ha solicitado una cotización de " + this.estado + " - " + this.ciudad +" a "+ this.destino_estados +" - "+this.destino_ciudad+ " con un valor de $" + resultado_cotizacion + "mxn";
            axios
            .get(global_apiserver + "/public/website/sendmail/?nombre="+ this.nombre+ "&apellidos="+this.apellidos+"&correo="+this.correo+"&celular="+this.celular+"&mensaje="+ mensaje+"&notas="+ mensaje)
            .then(response => {
                if(response) { 
                if (response.data.response == "ok") {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Se ha generado tu cotización. Nos pondrémos en contacto contigo para dar seguimiento a tu cotización",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result =>{
                        this.nombre = "";
                        this.apellidos="";
                        this.correo ="";
                        this.celular="";
                        this.toneladas="";
                        this.estado ="";
                        this.ciudad = "";
                        this.destino_estados= "";
                        this.destino_ciudad ="";
                        this.cotizacion= "0.0";
                    })
                } else if (respose.data.resultado == "invalido") {
                    Swal.fire({
                        title: "Advertencia",
                        text: response.data.mensaje,
                        icon: "warning",
                        comfirmButtonText: "Ok",
                        
                    })
                    console.log(response.data);
                }
            }else{
                console.log("No hubo respuesta");
            }
            },function(response){
                console.log("Error al generar petición: " + response);
            })
        },
        send_mail_to_cliente: function(resultado_cotizacion){
            console.log("Entrar a envio");
            axios
            .get(global_apiserver + "/public/website/ardenes/sendcotizacion/?nombre=" + this.nombre+"&correo="+this.correo+"&origen="+this.estado+"&edo_destino="+ this.destino_ciudad+"&cd_destino="+ this.destino_estados+"&cd_origen="+this.ciudad+"&costo="+ resultado_cotizacion)
            .then(response => {
                if (response) {
                    if(response.data.response == "ok"){
                        console.log("Mensaje enviado al cliente");
                    }else if (response.data.resultado == "invalido") {
                        Swal.fire({
                            title: "Advertencia",
                            text: response.data.mensaje,
                            icon: "warning",
                            comfirmButtonText: "Ok"
                        })
                    }
                    else if (response.data.resultado == "error") {
                        Swal.fire({
                            title: "Error",
                            text: response.data.mensaje,
                            icon: "error",
                            comfirmButtonText: "Ok"
                        })
                    }
                } else{
                    console.log("No hubo respuesta");
                }
            },function(response){
                console.log("Error al generar petición: " + response);
            })
        },

        
	}
});