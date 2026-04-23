axios.defaults.headers.common['token'] = global_token;

//axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
//console.log(global_token);
//console.log(global_apiserver);
//console.log(GLOBAL_SESION);
/*const options = {
  token: global_token
};

axios.post('/public/website/subscriptor_mail/', {
  EMAIL: 'test-6',
  NOMBRE: 'Williams'
  NOTAS: 'test-eldesastre'
},options)
.then((response) => {
  console.log(response);
}, (error) => {
  console.log(error);
});*/
let app = new Vue({
  el: '#vue-container',
  data: {
      //products,
      notifications: [],
      notifKey: 0
  },
  mounted() {
      //console.log("Hallo vue");
      bus.$on('added-to-carrito', async producto => {
          console.log("nvo prod", producto);
          this.pushNotifCarrito(producto);
      });

      bus.$on('producto-repetido', () => {
          Swal.fire({
              icon: 'warning',
              title: '¡Atención!',
              text: 'Este producto ya fue agregado previamente a tu carrito'
          });
      });
  },
  watch: {
      notifications: {
          handler(newValue) {
              if (newValue.length > 0) {
                  setTimeout(() => {
                      this.notifications.splice(0,1);
                    }, 2000);
              }
          }
      }
  },
  methods: {
      pushNotifCarrito: function(producto) {
          this.notifications.push({
              key: this.notifKey, 
              msg: `${producto.NOMBRE} fue añadido a tu carrito`, 
              boton: "Ver carrito", 
              botonLink:`${ref_rel}carrito`});
          this.notifKey++;
      },
      addToCarrito: function(id) {
          let producto = {ID: id, CANTIDAD: 1};
          bus.$emit('add-to-carrito',producto);
      },
  }
      
});
function buttonSuscribete() {
  event.preventDefault();
  var email_eldesastre = document.querySelector("#input_email").value;
  //console.log(email_eldesastre);
  if (/^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i.test(email_eldesastre)){
      axios.post(global_apiserver+'/public/website/subscriptor_mail/', {
      EMAIL: email_eldesastre,
      NOTAS: 'Se suscribió a través del formulario del sitio'
    })
    .then((response) => {
      //console.log(response);
      document.querySelector("#alert_email").innerHTML="<div class='alert alert-primary mt-3' role='alert'>Ahora estas suscrito al desastre</div>";
    }, (error) => {
      document.querySelector("#alert_email").innerHTML="<div class='alert alert-danger mt-3' role='alert'>Hay un error al registrar el correo, por favor verifica que sea un correo valido</div>";
    });
  }
  else{
    document.querySelector("#alert_email").innerHTML="<div class='alert alert-danger mt-3' role='alert'>Hay un error al registrar el correo, por favor verifica que sea un correo valido</div>";
  }
	
}