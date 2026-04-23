<style>
.page_header_wrapper{
  height: 0px !important;
}
.page_copyright{
  height: 0px !important;
}
.copyright{
  height: 0px !important;
  display: none !important;
}
.recuperar{
  display: grid !important;
}
.recuinput{
  font-size: 16px !important;
    font-weight: normal !important;
    background: rgba(57, 57, 57, 0.07) !important;
    margin: 12.5px 0 !important;
    height: 68px !important;
    border: none !important;
    padding: 0 30px !important;
    border-radius: 10px !important;
}
</style>

<script src="../../functions/sweetalert2.all.js"></script>
<?php 
require "../../functions/apiserver.php";
$validart=$_REQUEST["t"];
$token="1a6940b793fa0c35c2c9a81c2b70a1b41fe ";
if($validart)
{
  $opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts);
  $response = file_get_contents($global_apiserver.'/public/usuarios/getbytoken/usuario/publico/?t='.$validart, false, $context);
    //var_dump($response);
  $usuario = json_decode($response);
//var_dump($usuario);
  if($usuario!=null){
    if( $usuario->response == "success" ){

      }
      else{
        $mensaje_error = $usuario->message;    
      //  var_dump($mensaje_error);
      }
    }
    else{
      $mensaje_error = "Acceso incorrecto, error no controlado";
    }
  }else
  {
    ?>
    <script type="text/javascript"> Swal.fire("Atención", "Tú código ya no es válido", "error");
  </script>
<?php }?>
<?php 
if($mensaje_error != ""): ?>
  <script type="text/javascript"> Swal.fire("Atención", "<?php echo $mensaje_error; ?>", "error");
</script>
<?php endif;?>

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
<div class="parent clearfix" id="vue-content" >
    <div class="bg-illustration">
      <!-- <img src="https://i.ibb.co/Pcg0Pk1/logo.png" alt="logo"> -->
    </div>
    
    <div class="login">
      <div class="container">
        <h1>Reestablecer <br> contraseña</h1>    
        <div class="login-form">
          <div class="recuperar">
                <label for="password1">Ingresa la nueva contraseña:</label>
                <input class="recuinput" type="password" placeholder="Contraseña" v-model="contraseñas.PASS1">
                <label for="password2">Repite la nueva contraseña:</label>
                <input class="recuinput" type="password" placeholder="Contraseña" v-model="contraseñas.PASS2">
                <div style="text-align: right;">
                  <button class="btn btn-primary" @click="validar()">Reestablecer</button>
                </div>
          </div>
        </div>    
      </div>
      </div>
  </div>
  <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/compressed.js"></script>
  <script src="assets/js/main.js"></script>
  <script type="text/javascript">
  <?php
  echo "var token_email = '" . $validart . "'; ";
   echo "var global_apiserver = '" . $global_apiserver . "'; ";
    echo "var token = '" . $token . "'; ";
  ?>
  
</script>
<?= $_REQUEST['tipo'] ? '<script>var tipo = "'.$_REQUEST['tipo'].'"</script>' : '<script>var tipo = null </script>'?>
</body>
</html>



