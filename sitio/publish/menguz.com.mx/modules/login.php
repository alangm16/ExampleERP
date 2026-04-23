<?php

if ($_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
    echo '<script> window.location = "./login";</script>';
    die();
} 
if($_SESSION["logged_in"] == "true"){
    echo '<script> window.location = "./inicio";</script>';
    die();
}

$errores = [];

if($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = filter_var( $_POST['email'], FILTER_VALIDATE_EMAIL);
  $password = $_POST['password'];

  if(!$email) {
    $errores[] = "El email es obligatorio o el email ingresado no es válido.";
  }

  if(!$password) {
    $errores[] = "La contraseña es obligatoria.";
  }

  if(empty($errores)) {
    //verificar si existe usuario
    $_SESSION["token"] = $token;
     // var_dump($_SESSION["token"]);
      $opts = [
          "http" => [
              "method" => "GET",
              "header" => 
                  "token: ".$_SESSION["token"]." \r\n"
          ]
      ];
      $context = stream_context_create($opts);
      $response = file_get_contents($global_apiserver.'/public/usuarios/login/usuarios/publicos/?email='.$email.'&pass='.$password, false, $context);
      $usuario = json_decode($response);
      if($usuario!=null){
        if( $usuario->response == "success" ){
            $_SESSION["logged_in"] = "true";
            $_SESSION["email"] = $usuario->data->EMAIL;
            $_SESSION["nombre"] = $usuario->data->NOMBRE;
            $_SESSION["sesion"] = $usuario->data->HASH;
            //var_dump($_SESSION);
           echo '<script> window.location = "./inicio";</script>';
        }
        else{
            $errores[] = $usuario->message;         
        }
      }
      else{
        $errores[] = "Acceso incorrecto, error no controlado.";
      }
  }

}

?>


  <section class="login-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-6 col-md-6 p-0">
          <div class="log-in-bg"></div>
        </div>
        <div class="col-lg-6 col-md-6 p-0">
          <div class="login-form">
            <h3>Accede a tu cuenta</h3>
            <form method="POST" action="">
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Correo</label>
                    <input type="email" name="email" class="form-control" placeholder="Email Address" style="text-align:left" >
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" style="text-align:left" >
                  </div>
                </div>
                <div class="col-md-6 offset-md-3">
                  <input type="submit" value="Acceder" class="btn default-btn">
                </div>
                <div class="col-lg-12">
                  <p>
                    <a href="<?=$ref_rel?>reset-password">¿Olvidaste tu contraseña?</a><br><br>
                    <p>
                      ¿No tienes una cuenta?
                      <a href="<?=$ref_rel?>signup">¡Registrate!</a>
                    </p>
                  </p>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

<script>
  <?php if(!empty($errores)): ?>       
    var alerta = {
        titulo: "¡Atención!",
        texto: "<?php echo implode("<br>",$errores) ?>",
        icono: "error",
        completar: function(result) {}
    };
  <?php endif; ?>
  window.onload = function () { 
  Swal.fire({
      title: alerta.titulo,
      html: alerta.texto,
      icon: alerta.icono,
      // comfirmButtonText: "Ok"
  }).then(alerta.completar);
  }
</script>