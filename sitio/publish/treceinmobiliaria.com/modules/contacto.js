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
			// console.log("Hola Vue :)");
		},
		enviar_mensaje: function(){
			var params = "?";
            if ($("#txtNombre").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#txtApellidos").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#txtEmail").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#txtNumero").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            if ($("#ccomment").val() == "") { return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
            params = params + "nombre=" + $("#txtNombre").val();
            params = params + "&apellidos=" +$("#txtApellidos").val();
            params = params + "&celular=" +$("#txtNumero").val();
            params = params + "&correo=" + $("#txtEmail").val();
            params = params + "&mensaje=" + $("#ccomment").val().replace(/\n/g, "<br/>");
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
                    $("#ccomment").val("");
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
		}
	}
})

document.getElementById('vue-content').addEventListener('submit', (ev)=>{
    ev.preventDefault();
})

