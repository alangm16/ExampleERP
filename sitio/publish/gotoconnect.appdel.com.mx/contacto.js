axios.defaults.headers.common["token"] = global_token; // for all requests

var app = new Vue({
  el: "#vue-content",
  data: {
    message: "Hola Vue!",
    busqueda: "",
  },
  mounted: function () {
    this.init(); //init will execute at pageload
  },
  methods: {
    init: function () {
      console.log("ok VUE");
    },
    enviar_mensaje: function () {
      var params = "?";
      if ($("#txtNombre").val() == "") {
        return;
      }
      if ($("#txtEmpresa").val() == "") {
        return;
      }
      if ($("#txtEmail").val() == "") {
        return;
      }
      if ($("#txtTelefono").val() == "") {
        return;
      }
      if ($("#txtMensaje").val() == "") {
        return;
      }

      params += "&nombre=" + $("#txtNombre").val();
      params += "&apellidos=" + $("#txtApellidos").val();
      params += "&empresa=" + $("#txtEmpresa").val();
      params += "&correo=" + $("#txtEmail").val();
      params += "&celular=" + $("#txtTelefono").val();
      params += "&recaptcha=" + $("#recaptcha").val();
      params += "&mensaje=Empresa: " + $("#txtEmpresa").val() + "<br>" + $("#txtMensaje").val().replace(/\n/g, "<br/>");
      console.log(params);
      axios
        .get(global_apiserver + "/public/website/sendmail/" + params)
        .then((response) => {
          console.log(response.data.data);
          if (response.data.response == "ok") {
            Swal.fire(
              "¡Gracias por contactarnos!",
              "Nos pondremos en contacto lo más pronto posible",
              "success"
            );
            $("#txtNombre").val("");
            $("#txtEmpresa").val("");
            $("#txtEmail").val("");
            $("#txtTelefono").val("");
            $("#txtMensaje").val("");
          }
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
});