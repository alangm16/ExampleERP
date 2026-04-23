<footer class="footer-area-two custom-footer" id="contacto">
  <!-- <div class="container">
    <div class="newsleter-section-two">
      <div class="row align-items-center">
        <div class="col-lg-7 pe-0">
          <div class="newsleter-area">
            <h2>Don't Miss Our Update Use This Subscription</h2>
            <form class="newsletter-form" data-toggle="validator" method="POST">
              <input type="email" class="form-control" placeholder="Enter Your Email" name="EMAIL" required="" autocomplete="off">
              <button class="subscribe-btn" type="submit">SUBSCRIBE NOW</button>
              <div id="validator-newsletter" class="form-result"></div>
            </form>
          </div>
        </div>
        <div class="col-lg-5 ps-0">
          <div class="newsleter-right newsleter-bg">
            <h3>Get Free Consultancy or Support from us</h3>
            <a href="tel:+4(654)1234567432">+4 (654) 123 456 7432</a>
            <div class="newsleter-right-icon"><i class='bx bx-phone-call'></i></div>
          </div>
        </div>
      </div>
    </div>
  </div> -->
  <div class="footer-middle-two">
    <div class="container">
      <div class="row">
        <div class="col-xl-3 col-lg-4 col-sm-12 col-md-12">
          <div class="row footer-content-row">
            <div class="col-xl-12 col-lg-12 col-md-6 col-sm-12 footer-top-card">
              <i class="flaticon-calendar mt-2 footer-icon"></i>
              <span class="footer-days">Lunes a Viernes</span>
              <h3 class="footer-hours">9:00 a.m. a 7:00 p.m.</h3>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-6 col-sm-12 footer-top-card">
              <i class="flaticon-alarm-clock mt-2 footer-icon"></i>
              <span class="footer-days">Sábado</span>
              <h3 class="footer-hours">9:00 a.m. a 2:00 p.m.</h3>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-6 col-sm-12 footer-top-card">
              <i class="flaticon-padlock mt-2 footer-icon"></i>
              <span class="footer-days">Domingo</span>
              <h3 class="footer-hours">Cerrado</h3>
            </div>
          </div>
        </div>
        <div class="col-xl-5 col-lg-3 col-sm-12 col-md-12 d-flex justify-content-center" id="form-cotizarF">
          <div class="footer-content-row footer-content-form">
            <a id="verform" onclick="mostrarFormulario()">Formulario de contacto</a>
          </div>
          <div class="modal-dialog modal-dialog-centered formulario-contacto" id="formulario-contacto">
            <div class="modal-content">
              <div class="modal-header modal-header-custom d-flex flex-column pt-3">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="cerrarForm" onclick="cerrarFormulario()"></button>
                <h5 class="modal-title" id="staticBackdropLabel">Formulario de contacto</h5>
              </div>
              <div class="modal-body modal-body-custom">
                <div class="custom-form">
                  <form action="" class="formulario">
                    <div class="row">
                      <div class="col-12 custom-input">
                        <input type="text" id="txtEmailF" placeholder="Email">
                      </div>
                      <div class="col-12 custom-input">
                        <input type="text" id="txtNombreF" placeholder="Nombre">
                      </div>
                      <div class="col-12 custom-input">
                        <input type="text" id="txtApellidosF" placeholder="Apellidos">
                      </div>
                      <div class="col-12 custom-input">
                        <input type="text" id="txtNumeroF" placeholder="Teléfono">
                      </div>
                      <div class="col-12 custom-textarea">
                        <textarea name="" id="txtMensajeF" placeholder="Mensaje"></textarea>
                      </div>
                      <div class="col-12 text-center custom-text">
                        <p class="info-basica">Información básica sobre Protección de Datos</p>
                        <p>Los datos proporcionados serán tratados por Monde Pool con la finalidad de gestionar, tramitar y dar respuesta a esta solicitud de información. Para ello necesitamos que marques la siguiente casilla para otorgar tu consentimiento.</p>
                      </div>
                      <div class="col-12 custom-input-checkbox ">
                        <div class="row d-flex justify-content-center">
                          <div class="col-1 text-right"><input type="checkbox" name="" id="checkFormF"></div>
                          <div class="col-9"><label for="" class="tc-label">Aceptar <span class="tc-text">Términos y Condiciones</span> de uso</label></div>
                        </div>
                      </div>
                      <div class="col-12 text-center custom-text">
                        <p>Recuerda que en cualquier momento puedes ejerces tus derechos de acceso, rectificación y eliminación de estos datos.</p>
                      </div>
                      <div class="col-12 custom-btn">
                        <button type="button" @click="enviar_mensaje()">Enviar</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <!-- </div> -->
        </div>
        <div class="col-xl-4 col-lg-5 col-sm-12 col-md-12 footer-contactanos">
          <h3 class="text-center mt-2 mb-3">CONTACTANOS</h3>
          <div class="footer-content contactanos-info">
            <div class="d-flex mb-4">
              <i class='bx bx-map contacto-icono'></i>
              <h3 class="contacto-texto">Boulevard Bosques de Africa No. 71 Col. Bosques de Aragon, CP. 57170</h3>
            </div>
            <div class="d-flex align-items-center mb-4">
              <i class='bx bx-envelope contacto-icono'></i>
              <h3 class="contacto-texto"><?php echo $SECCIONES["LANDING"]["email"][0]; ?></h3>
            </div>
            <div class="d-flex align-items-center mb-4">
              <i class='bx bx-phone-call contacto-icono'></i>
              <h3 class="contacto-texto"><?php echo $SECCIONES["LANDING"]["telefono"][0]; ?></h3>
            </div>
            <div class="d-flex align-items-center mb-4">
              <i class='bx bx-world contacto-icono'></i>
              <h3 class="contacto-texto"><a href="<?php echo json_decode($SECCIONES["LANDING"]["pagina"][0], true)["link"]; ?>" target="_blank" class="text-light"><?php echo json_decode($SECCIONES["LANDING"]["pagina"][0], true)["texto"]; ?></a></h3>
            </div>
            <div class="d-flex align-items-center mb-4 ps-4">
              <h3 class="contacto-texto ms-4 ps-2">Equipos de bombeo</h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom" style="background: #0089ef;">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-md-4">
        </div>
        <div class="col-lg-5 col-md-4">
        </div>
        <div class="col-lg-4 col-md-8 d-flex">
          <div class="bottom-text">
            <div class="bottom-social-link">
              <ul>
                <li>
                  <a class="color-blue" href="<?php echo $SECCIONES["LANDING"]["facebook"][0]; ?>" target="_blank"><i class='bx bxl-facebook'></i></a>
                </li>
                <li>
                  <a class="color-pink" href="<?php echo $SECCIONES["LANDING"]["instagram"][0]; ?>" target="_blank"><i class='bx bxl-instagram'></i></a>
                </li>
                <li>
                  <a class="color-dark-red" href="<?php echo $SECCIONES["LANDING"]["youtube"][0]; ?>" target="_blank"><i class='bx bxl-tiktok'></i></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<script>
  const formulario = document.getElementById("formulario-contacto");

  function cerrarFormulario() {
  const formulario = document.getElementById("formulario-contacto");
  formulario.style.display = "none";
}

function mostrarFormulario() {
  const formulario = document.getElementById("formulario-contacto");
  formulario.style.display = "block";
}

  var appEmailSendFooter = new Vue({
    el: "#form-cotizarF",
    data: {
      message: "Hello from vue"
    },
    mounted: function() {
      this.init();
    },
    methods: {
      init: function() {
        console.log("Hola Vue :)");
      },
      enviar_mensaje: function() {
        var params = "?";
        if ($("#txtNombreF").val() == "") {
          return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error');
        }
        if ($("#txtEmailF").val() == "") {
          return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error');
        }
        if ($("#txtMensajeF").val() == "") {
          return Swal.fire('¡Error!', 'Debes de llenar todos los campos', 'error');
        }
        if (!$("#checkFormF").prop("checked")) {
          return Swal.fire('¡Error!', 'Debes aceptar los <span class="tc-text">Términos y Condiciones</span> de uso', 'error');
        }

        params = params + "nombre=" + $("#txtNombreF").val();
        params = params + "&apellidos=" + $("#txtApellidosF").val();
        params = params + "&celular=" + $("#txtNumeroF").val();
        params = params + "&correo=" + $("#txtEmailF").val();
        params = params + "&mensaje=" + $("#txtMensajeF").val().replace(/\n/g, "<br/>");
        axios
          .get(
            global_apiserver + "/public/website/sendmail/" + params
          )
          .then(response => {
            console.log(response.data.data);
            if (response.data.response == "ok") {
              Swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success');
              $("#txtNombreF").val("");
              $("#txtApellidosF").val("");
              $("#txtNumeroF").val("");
              $("#txtEmailF").val("");
              $("#txtMensajeF").val("");
            }
          })
          .catch(function(error) {
            console.log(error);
          })
      }
    }
  })
</script>