<?php
    require '../../functions/apicalls.php';  
    session_start();
    $token = '1a6940b793fa0c35c2c9a81c2b70a1b41fe';
   
    if ($_REQUEST["logout"] == "true") {
      session_unset();
      session_destroy();
      header("Location: ./");
    } 
    if($_SESSION["logged_in"] == "true"){
      echo '<script> window.location = "./inicio";</script>';
  }
    if (isset($_REQUEST["login"])) {
      $email = $_REQUEST["email"];
      $password = $_REQUEST["pass"];
      $mensaje_error = "";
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
      $response = file_get_contents($global_apiserver.'/public/usuarios/login/usuarios/publicos/vindgroup/?email='.$email.'&pass='.$password, false, $context);
      //var_dump($response);
      $usuario = json_decode($response);
      //var_dump($usuario);
    if($usuario!=null){
      if( $usuario->response == "success" ){
          $_SESSION["logged_in"] = "true";
          $_SESSION["usuario"] = $usuario->data->EMAIL;
          $_SESSION["nombre"] = $usuario->data->NOMBRE;
          $_SESSION["sesion"] = $usuario->data->HASH;
          $_SESSION["ID"] = $usuario->data->ID_USUARIO;
          $_SESSION["IMAGEN"] = $usuario->data->IMAGEN;
          $email=$usuario->data->EMAIL;
          //var_dump($_SESSION);
         echo '<script> window.location = "./inicio";</script>';
      }
      else{
          $mensaje_error = $usuario->message;     
          echo '<script language="javascript">alert("Error de autentificación");</script>';       
      }
    }
    else{
      $mensaje_error = "Acceso incorrecto, error no controlado";
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>vindgroup</title>
  <link rel="stylesheet" href="assets/css/vindgroup-login.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
<!-- 	<link rel="stylesheet" href="assets/css/main.css" id="color-switcher-link"> -->
	<link rel="stylesheet" href="assets/css/animations.css">
	<link rel="stylesheet" href="assets/css/fonts.css">
	<script src="assets/js/vendor/modernizr-2.6.2.min.js"></script>
  <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
</head>
<body>
<div class="preloader">
        <div class="preloader_image"></div>
    </div>
<div class="parent clearfix">
    <div class="bg-illustration">
      <!-- <img src="https://i.ibb.co/Pcg0Pk1/logo.png" alt="logo"> -->
    </div>
    
    <div class="login">
      <div class="container">
        <h1>Inicia sesión <br> para acceder</h1>
    
        <div class="login-form">
          <form class="contact__form form-row " id="contactForm" method="POST">
                <label for="email">Ingresa tu correo:</label>
                <input type="email" placeholder="Correo" id="email" name="email" required>
                <label for="password">Ingresa tu contraseña:</label>
                <input type="password" placeholder="Password"id="pass" name="pass" required>
                <div style="text-align: right;">
                  <button class="btn btn-primary" name="login" value="login"  type="submit">Iniciar sesión</button>
                </div>
          </form>
        </div>
          <h5>Es necesario iniciar sesión para tener acceso al sitio</h5>
          <h5><a href="./correo-contraseña">¿Has olvidado tu contraseña?</a></h5>
      </div>
      </div>
  </div>
  <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/compressed.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>