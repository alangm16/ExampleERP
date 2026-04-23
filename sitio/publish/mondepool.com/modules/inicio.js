axios.defaults.headers.common['token'] = global_token; // for all requests

var appEmailSend = new Vue({
	el: "#vue-content",
	data: {
		message: "Hello from Vue"
	},
	mounted:function(){
		this.init();
	},
	methods:{
		init:function(){
			console.log("Hola Vue :)");
		},
		enviar_mensaje: function(){
			var params = "?";
            if ($("#txtNombre").val() == "") { return; }
            if ($("#txtEmail").val() == "") { return; }
            if ($("#txtMensaje").val() == "") { return; }
            params = params + "nombre=" + $("#txtNombre").val();
            params = params + "&apellidos=" +$("#txtApellidos").val();
            params = params + "&celular=" +$("#txtNumero").val();
            params = params + "&correo=" + $("#txtEmail").val();
            params = params + "&mensaje=" + $("#txtMensaje").val().replace(/\n/g, "<br/>");
            axios
                .get(
                    global_apiserver + "/public/website/sendmail/"+params
                )
                .then(response => {
                  console.log(response.data.data);
                  if (response.data.response == "ok"){
                    Swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success');
                    $("#txtNombre").val("");
                     $("#txtApellidos").val("");
                    $("#txtNumero").val("");
                    $("#txtEmail").val("");
                    $("#txtMensaje").val("");
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
		}
	}
})

$(document).ready(function(){
	$(".owl-carousel").owlCarousel({
		loop:true,
		nav:true,
		items:1,
		autoplay:true,
		autoplayTimeout:5000,
		autoplayHoverPause:true,
	});
});

document.getElementById('vue-content').addEventListener('submit', (ev)=>{
    ev.preventDefault();
})

var swiper = new Swiper(".mySwiper", {
  effect: "cube",
  loop: true,
  speed: 1200,

  autoplay: {
    delay: 5000,
    disableOnInteraction: false,
  },

  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },

  cubeEffect: {
    shadow: false,
    slideShadows: false,
    shadowOffset: 0,
    shadowScale: 0,
  },

  breakpoints: {
    320: {
      allowTouchMove: false,
    },
    768: {
      allowTouchMove: false,
    },
    1024: {
      allowTouchMove: true,
    },
  },
});

setInterval(() => {
  swiper.changeDirection();
  swiper.slideNext(1200,true)
}, 12400);