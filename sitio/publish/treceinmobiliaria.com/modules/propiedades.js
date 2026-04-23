axios.defaults.headers.common['token'] = global_token; // for all requests
var appEmailSend = new Vue({
	el: "#vue-content",
	data: {
		message: "Hello from Vue"
	},
	methods:{
		enviar_mensaje: function(){
			var params = "?";
            if ($("#fname").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#Lname").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#emailid").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#pnumber").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#ccomment").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            params = params + "nombre=" + $("#fname").val();
            params = params + "&apellidos=" +$("#Lname").val();
            params = params + "&celular=" +$("#pnumber").val();
            params = params + "&correo=" + $("#emailid").val();
            params = params + "&mensaje=" + $("#ccomment").val().replace(/\n/g, "<br/>");
            axios
                .get(
                    global_apiserver + "/public/website/sendmail/"+params
                )
                .then(response => {
                  console.log(response.data.data);
                  if (response.data.response == "ok"){
                    Swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success');
                    $("#fname").val("");
                    $("#Lname").val("");
                    $("#pnumber").val("");
                    $("#emailid").val("");
                    $("#ccomment").val("");
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
		}
	}
})
var app = new Vue({
  el: "#vue-propiedades",
  data: {
    message: "Hello from Vue",
    propiedades: [],
    repo: global_reposerver + "/public/"
    
  },
  mounted() {
    console.log("mounted");
    console.log(this.message);
    this.getPropiedadesRecientes();
    console.log(this.repo);
  },
  methods: {
    
    getPropiedadesRecientes: async function(){
      const response = await axios.get(global_apiserver + "/public/bienes-raices/propiedades/recientes/");
      try {
        if(response){
          this.propiedades = response.data.data;
          console.log(this.propiedades);
        }
      } catch (error) {
        console.log(error);
        console.log("la petion no se pudo realizar");
      }
    }
  }
});

document.getElementById('vue-content').addEventListener('submit', (ev)=>{
    ev.preventDefault();
})
