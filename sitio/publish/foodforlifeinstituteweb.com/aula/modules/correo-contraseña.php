<script src="../../../functions/sweetalert2.all.js"></script>
<script src="https://demo.clevercloudapp.com/sitio/functions/angular.min.js"></script>
<script src="https://demo.clevercloudapp.com/sitio/functions/angular-app.js"></script>
<?php
require "../../../functions/apiserver.php";
$token = "8878cbce19174eec416685e1fbb147cb";
?>

<div ng-controller="correo_contrasenia_controller" ng-init="init();">
  <div class="recuperar-pass-container">
      <div class="recuperar-pass-floating-shapes">
          <div class="recuperar-pass-shape"></div>
          <div class="recuperar-pass-shape"></div>
          <div class="recuperar-pass-shape"></div>
      </div>
      
      <div class="recuperar-pass-card">
          <div class="recuperar-pass-header">
              <div class="recuperar-pass-logo">
                  <i class="fas fa-key"></i>
              </div>
              <h1 class="recuperar-pass-title">¡Recupera tu acceso!</h1>
              <p class="recuperar-pass-subtitle">Ingresa tu correo para recuperar tu contraseña</p>
          </div>
          
          <div style="padding: 0 40px 40px 40px;">
              <form id="contactForm">
                  <div class="recuperar-pass-form-group">
                      <input type="email" ng-model="correo" id="correo" name="correo" class="recuperar-pass-form-control" placeholder="Tu correo electrónico" required>
                  </div>
                  
                  <button ng-click="verificar()" name="login" value="login" class="recuperar-pass-btn" type="submit">
                      <i class="fas fa-paper-plane"></i> Envío de correo
                  </button>
                  
                  <div class="recuperar-pass-links">
                      <a href="./login">
                          <i class="fas fa-arrow-left"></i> Volver a iniciar sesión
                      </a>
                  </div>
              </form>
          </div>
      </div>
  </div>
</div>

<script type="text/javascript">
    <?php
    echo "var global_apiserver = '" . $global_apiserver . "'; ";
    echo "var token = '" . $token . "'; ";
    ?>
</script>