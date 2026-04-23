axios.defaults.headers.common['token'] = global_token; // for all requests
var app = new Vue({
    el: "#vue-app",
    data: {
        mensaje: "Hellouw Alan",
        formData:{
            nombre: '',
            apellido: '',
            email: '',
            celular: '',
            mensaje: ''
        },
        mensajeEnviado: false
    },
    mounted: function(){
        console.log(this.mensaje);
    },
    methods:{
        enviarCorreo: function(){
            if(this.mensajeEnviado){
                return
            }
            if(this.formData.nombre == ''){
                Swal.fire('¡Error!', 'Ingresa tu nombre(s)', 'error');
                return;
            }
            if(this.formData.apellido == ''){
                Swal.fire('¡Error!', 'Por favor ingresa tu apellido', 'error');
                return;
            }
            if(this.formData.email == ''){
                Swal.fire('¡Error!', 'Ingresa tu correo electronico', 'error');
                return;
            }
            if(this.formData.celular == ''){
                Swal.fire('¡Error!', 'Ingresa tu numero celular', 'error');
                return;
            }
            if(this.formData.mensaje == ''){
                Swal.fire('¡Error!', 'Escribenos tu mensaje', 'error');
                return;
            }
            axios.get(global_apiserver + "/public/website/sendmail/" + 
            "?" + "nombre=" + this.formData.nombre +
            "&" + "apellidos=" + this.formData.apellido +
            "&" + "correo=" + this.formData.email +
            "&" + "celular=" + this.formData.celular +
            "&" + "mensaje=" + this.formData.mensaje.replace(/\n/g, "<br/>"));
            try {
                this.mensajeEnviado = true;
                Swal.fire({
                    title: '¡Muy bien!',
                    text: 'Se ha enviado tu mensaje',
                    icon: 'success',
                    timer: 3000,
                })
                this.formData.nombre = '';
                this.formData.apellido = '';
                this.formData.email = '';
                this.formData.celular = '';
                this.formData.mensaje = '';
            } catch (error) {
                Swal.fire('¡Error!', 'No se ha podido enviar tu mensaje', 'error');
            }
        },
    },
})