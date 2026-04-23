axios.defaults.headers.common['token'] = global_token; // for all requests

var appEmailSend = new Vue({
  el: "#form-cotizar",
  data: {
    message: "Hello from vue"
  },
  mounted: function () {
    this.init();
  },
  methods: {
    init: function () {
      console.log("Hola Vue :)");
    },
    enviar_mensaje: function () {
      var params = "?";
      if ($("#txtNombre").val() == "") { $("#form-cotizar").modal("hide"); return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
      if ($("#txtEmail").val() == "") { $("#form-cotizar").modal("hide"); return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
      if ($("#txtMensaje").val() == "") { $("#form-cotizar").modal("hide"); return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error'); }
      if (!$("#checkForm").prop("checked")) { $("#form-cotizar").modal("hide"); return Swal.fire('¡Error!', 'Debes aceptar los <span class="tc-text">Términos y Condiciones</span> de uso', 'error'); }

      params = params + "nombre=" + $("#txtNombre").val();
      params = params + "&apellidos=" + $("#txtApellidos").val();
      params = params + "&celular=" + $("#txtNumero").val();
      params = params + "&correo=" + $("#txtEmail").val();
      params = params + "&mensaje=" + $("#txtMensaje").val().replace(/\n/g, "<br/>");
      axios
        .get(
          global_apiserver + "/public/website/sendmail/" + params
        )
        .then(response => {
          console.log(response.data.data);
          if (response.data.response == "ok") {
            $("#txtNombre").val("");
            $("#txtApellidos").val("");
            $("#txtNumero").val("");
            $("#txtEmail").val("");
            $("#txtMensaje").val("");
            $("#form-cotizar").modal("hide");
            return Swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success');
          }
        })
        .catch(function (error) {
          console.log(error);
        })
    }
  }
})
