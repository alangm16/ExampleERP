axios.defaults.headers.common['token'] = global_token;
//axios.defaults.headers.common['idioma'] = global_idioma;
var app = new Vue({
    el: '#app',
    props :["value"] ,
    data:{
        idioma: '',
        idiomas: [],
        nombre_vista: '',
        nombre_producto:'',
        global_repo: "",
        selected:'',
    },
    mounted:function(){
        this.nombre_vista = (new String(window.location).substring(global_link_home.length + 1,new String(window.location).length)).split('/')[0];
        this.nombre_producto = ((new String(window.location).substring(global_link_home.length + 1,new String(window.location).length)).split('/')[1]).split('&')[0];
        console.log(`producto: ${this.nombre_producto}`)
        console.log(`vista: ${this.nombre_vista}`)
        this.obtener_idiomas();
    },
    methods:{
        obtener_idiomas: function () {
            axios
                .get( global_apiserver + "/public/intermodal/idiomas/")
                .then(response => {
                    if(response.data.response === "error") return;
                    this.idiomas = response.data.idiomas;
                })
                .catch(error => {
                    console.log(error);
                });

            
        },
        cambiar_idioma(idioma) {
            this.idioma=idioma
            window.location.href = `${global_link_home}/${this.nombre_vista}/${this.nombre_producto}&idiomasec=${this.idioma}`;// se hizo de esta forma para tratar de tener mas control de la generacion del url  en dev o live
        },
        cambioVista(vista){
            window.location.href = `${global_link_home}/${vista}&idiomasec=${global_idioma}`;
        },
    }
});


const cotizador = new Vue({
    el: '#cotizador',
    data:{
        nombre:"",
        apellidos:"",
        correo:"",
        ciudad:"",
        estado:"",
        celular:"",
        compania:"",
        tamano_chasis:"",
        type_chasis:[{type:"40’ Gooseneck Chassis"}, {type:"20’ 40’ Standard Chassis"}],
        descripcion:"",
        cotizacion: "",
    },
    mounted:function(){
        console.log('Hola desde el app del cotizador');
        this.cotizacion = "0.0";
    },
    methods:{
        enviar_cotizacion(){
            console.log(`nombre: ${this.nombre}, apellidos: ${this.apellidos}, correo:${this.correo},ciudad:${this.ciudad}, estado:${this.estado}, tamano:${this.tamano_chasis}, descripcion:${this.descripcion}`);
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
        }else if (this.ciudad ==""){
            let mensaje = "Es necesario llenar el campo Ciudad.";
            this.advertecias(mensaje);
        }else if (this.estado ==""){
            let mensaje = "Es necesario llenar el campo Estado.";
            this.advertecias(mensaje);
        }else if (this.tamano_chasis ==""){
            let mensaje = 'Es necesario llenar el campo "Choose the size of the chassis".';
            this.advertecias(mensaje);
        }else if (this.descripcion ==""){
            let mensaje = 'Es necesario que introduscas una Descripcion.';
            this.advertecias(mensaje);
        }else if (this.celular ==""){
            let mensaje = 'Es necesario que introduscas tu telefono de contacto.';
            this.advertecias(mensaje);
        }else if (this.compania ==""){
            let mensaje = 'Es necesario que introduscas el nombre de tu empesa.';
            this.advertecias(mensaje);
        }else{
            grecaptcha.ready(function() {
                grecaptcha.execute('6LdlAEohAAAAAGf5mbsYvejtpkINspCuYaE_EVfQ', {action: 'submit'}).then(function(token) {
                    axios
                        .get(global_apiserver + "/public/website/captcha/verificar/?token=" +token + "&action=validarenvio")
                        .then(datos=>{
                            if (datos.data.message == "CAPTCHA VALIDO") {
                                //document.getElementById('g-recaptcha-error').innerHTML = '';
                                  th.send_mail_to_intermodal();
                                  th.send_mail_to_cliente();
                                  //$('#modal_envio').modal('hide');
                            }else{
                                //document.getElementById('g-recaptcha-error').innerHTML = '<div class="alert alert-danger" role="alert">Invalid captcha</div>';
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
        send_mail_to_intermodal: function() {
            console.log("Exitooooooooooooooooo");
            let mensaje = `El cliente de la compañia: "${this.compania}" ha solicitado una cotización desde ${this.ciudad}, ${this.estado}. Solicita el chasis: ${this.tamano_chasis}, con las siguitene descripcion: ${this.descripcion}.`;
            axios
            .get(global_apiserver + "/public/website/sendmail/?nombre="+ this.nombre+ "&apellidos="+this.apellidos+"&correo="+this.correo+"&celular="+this.celular+"&mensaje="+ mensaje+"&notas="+ mensaje)
            .then(response => {
                console.log("Exitooooooooooooooooo1");
                if(response) { 
                    console.log("Exitooooooooooooooooo2");
                    console.log(response.data);
                if (response.data.response == "ok") {
                    console.log("Exitooooooooooooooooo3");
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Se ha generado tu cotización. Nos pondrémos en contacto contigo para dar seguimiento a tu cotización",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result =>{
                        this.nombre = "";
                        this.apellidos="";
                        this.correo ="";
                        this.estado ="";
                        this.ciudad = "";
                        this.celular="";
                        this.compania="";
                        this.tamano_chasis="";
                        this.descripcion="";
                        this.cotizacion= "0.0";
                    })
                } else if (response.data.resultado == "invalido") {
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
        send_mail_to_cliente: function(){
            console.log("Entrar a envio");
            axios
            .post(global_apiserver + "/public/intermodal/send-cotizacion/?nombre=" + this.nombre+"&correo="+this.correo+"&cd_origen="+this.ciudad+"&edo_origen="+ this.estado+"&compania="+ this.compania)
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