
axios.defaults.headers.common['token'] = global_token; // for all requests
var app = new Vue({
  el: "#vue-app",
  data: {
    mensaje: "Hellouw vue",
    formData: {
      nombre: '',
      empresa: '',
      email: '',
      celular: '',
      mensaje: ''
    },
    mensajeEnviado: false,
  },
  mounted: function () {
    console.log(this.mensaje);
  },
  methods: {
    enviarCorreo: function () {
      // console.log('Enviando correo...')
      // console.log(this.formData)
      if (this.mensajeEnviado) {
        return
      }
      if (this.formData.nombre == '') {
        Swal.fire('¡Error!', 'Ingresa tu nombre(s)', 'error');
               
                
      }
      if (this.formData.empresa == '') {
        Swal.fire('¡Error!', 'Por favor ingresa una empresa', 'error');
                
      }
      if (this.formData.email == '') {
        Swal.fire('¡Error!', 'Ingresa tu correo electronico', 'error');
                
      }
      if (this.formData.celular == '') {
        Swal.fire('¡Error!', 'Ingresa tu numero celular', 'error');
                
      }
      if (this.formData.mensaje == '') {
        Swal.fire('¡Error!', 'Escribenos tu mensaje', 'error');
                
      }
      axios.get(global_apiserver + "/public/website/sendmail/" +
        "?" + "nombre=" + this.formData.nombre +
        "&" + "empresa=" + this.formData.empresa +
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
        console.log('Enviando correo...')
        console.log('El correo se envio correctamente');
        this.formData.nombre = '';
        this.formData.empresa = '';
        this.formData.email = '';
        this.formData.celular = '';
        this.formData.mensaje = '';
      } catch (error) {
        Swal.fire('¡Error!', 'No se ha podido enviar tu mensaje', 'error');
      }
    },
  },
});
// var app2 = new Vue({
//     el: "#vue-app2",
//     data: {
//         formData2:{
//             nombre: '',
//             empresa: '',
//             email: '',
//             celular: '',
//             mensaje: ''
//         },
//         mensajeEnviado: false,
//     },
//     mounted: function(){},
//     methods: {
//         enviarCorreo: function () {
//             axios.get(global_apiserver + "/public/website/sendmail/" + 
//               "?" + "nombre=" + this.formData2.nombre +
//               "&" + "empresa=" + this.formData2.empresa +
//               "&" + "correo=" + this.formData2.email +
//               "&" + "celular=" + this.formData2.celular +
//               "&" + "mensaje=" + this.formData2.mensaje.replace(/\n/g, "<br/>"));
//             try {
//                 this.mensajeEnviado = true;
//                 Swal.fire({
//                     title: '¡Muy bien!',
//                     text: 'Tu mensaje ha sido enviado',
//                     icon: 'success',
//                     timer: 3000,
//                 })
//                 console.log('Enviando correo...')
//                 console.log('El correo se envio correctamente');
//                 this.formData2.nombre = '';
//                 this.formData2.empresa = '';
//                 this.formData2.email = '';
//                 this.formData2.celular = '';
//                 this.formData2.mensaje = '';
//             } catch (error) {
//               Swal.fire('¡Error!', 'No se ha podido enviar tu mensaje', 'error');
//             }
//         },
//         validarCorreo: function(){
//             if(this.mensajeEnviado){
//                 return
//             }
//             if(this.formData2.nombre == ''){
//               Swal.fire('¡Error!', 'Ingresa tu nombre(s)', 'error');
//               return;
//             }
//             if(this.formData2.empresa == ''){
//               Swal.fire('¡Error!', 'Por favor ingresa una empresa', 'error');
//               return;
//             }
//             if(this.formData2.email == ''){
//               Swal.fire('¡Error!', 'Ingresa tu correo electronico', 'error');
//               return;
//             }
//             if(this.formData2.celular == ''){
//               Swal.fire('¡Error!', 'Por favor ingresa tu numero de teléfono', 'error');
//               return;
//             }
//             if(this.formData2.mensaje == ''){
//               Swal.fire('¡Error!', 'Escribenos tu mensaje', 'error');
//               return;
//             }
//             this.enviarCorreo();
//         },
//     },
// })