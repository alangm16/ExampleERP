<style>
 #ul-header-page {
        visibility: hidden;
    }

.recuperar{
  display: grid !important;
}
.recuinput{
    font-size: 16px !important;
    font-weight: normal !important;
    background: rgba(57, 57, 57, 0.07) !important;
    margin:center !important;
    margin-left: 295px !important;
    width:560px !important; 
    height: 68px !important;
    border: none !important;
    padding: 0 30px !important;

}
.login .container h1 {
    text-align: center;
    margin-top: 200px !important;
    font-size: 35px !important;
    font-weight: bolder !important;
}

.login .container{
    text-align: center;

}
</style>


<script src="../../functions/sweetalert2.all.js"></script>
<?php 
require "../../functions/apiserver.php";
$validart=$_REQUEST["t"];
$token="71f624bbe763821187d0fa24694efe25cf7 ";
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


<body>
<div class="preloader">
        <div class="preloader_image"></div>
    </div>
<div class="parent clearfix" id="vue-content" >
    <div class="bg-illustration">
      <!-- <img src="https://i.ibb.co/Pcg0Pk1/logo.png" alt="logo"> -->
    </div>
            <!--====== PAGE TITLE PART START ======-->
    
            <section class="page-title-area bg_cover" style="background-image: url(assets/images/page-title-bg.jpg); padding: 50px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-content">
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== PAGE TITLE PART ENDS ======-->
    <div class="login">
      <div class="container">
        <h1>Reestablecer contraseña</h1>    
        <div class="login-form">
          <div class="recuperar">
                <label for="password1" class="text-center">Ingresa la nueva contraseña:</label>
                <input class="recuinput" type="password" placeholder="Contraseña" v-model="contraseñas.PASS1">
                <label for="password2" class="text-center">Repite la nueva contraseña:</label>
                <input class="recuinput"  style="margin-bottom: 25px;" type="password" placeholder="Contraseña" v-model="contraseñas.PASS2">
                <div style="margin-bottom: 25px;">
                <div class="col-md-12 text-center" style="margin-bottom: 125px;">
                  <button  class="main-btn" type="submit" @click="validar()">Reestablecer</button>
                </div>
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


