
<?php 

require "../../functions/apiserver.php";

session_start();
$token="71f624bbe763821187d0fa24694efe25cf7";
if ($_REQUEST["logout"] == "true") {
  session_unset();
  session_destroy();
  echo 'logout';
  echo '<script> window.location = "./login";</script>';
}
// var_dump($_REQUEST["email"]);
// var_dump($_REQUEST["pass"]);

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
    $response = file_get_contents($global_apiserver.'/public/usuarios/login/usuarios/publicos/?email='.$email.'&pass='.$password, false, $context);
    $reponse2 = file_get_contents($global_apiserver.'/public/crowfounding/proyectos_activos/', false, $context);

    $usuario = json_decode($response);

  if($usuario!=null){
    if( $usuario->response == "success" ){
        $_SESSION["logged_in"] = "true";
        $_SESSION["usuario"] = $usuario->data;
        $_SESSION["sesion"] = $usuario->data->HASH;
        $email=$usuario->data->EMAIL;
        //var_dump($_SESSION);
        echo '<script> window.location = "./panel-inversionista-propiedades-disponibles&email='.$email.'";</script>';
    }
    if( $usuario->response2 == "success" ){
        $_SESSION["logged_in"] = "true";
        $_SESSION["usuario"] = $usuario->data;
        $_SESSION["sesion"] = $usuario->data->HASH;
        $email=$usuario->data->EMAIL;
        //var_dump($_SESSION);
        echo $logged_inversionista["ID"] ? '<script>let inversionista = ' . json_encode($logged_inversionista) . '</script>' : '<script>let inversionista = null </script>';
        echo '<script> window.location = "./panel-proyectos-user&email='.$email.'";</script>';
    }

    else{
        $mensaje_error = $usuario->message;    
      //  var_dump($mensaje_error);
    }
  }
  else{
    $mensaje_error = "Acceso incorrecto, error no controlado";
  }
}
?>
<style type="text/css">
    #ul-header-page {
        visibility: hidden;
    }
    #toogle-mobile-nav {
        display: none !important;
    }

</style>
<script src="../../functions/sweetalert2.all.js"></script>
    <!--====== PAGE TITLE PART START ======-->
    
    <section class="page-title-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LOGIN"]["imagen-banner-principal"][0]; ?>); padding: 50px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-content">
                       <!-- <h3 class="title">Bienvenido</h3>-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== PAGE TITLE PART ENDS ======-->

    <!--====== CONTACT FORM PART START ======-->
    
    <section class="contact-form-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center">
                        <h3 class="title poppins-medium">¡Bienvenido!</h3>
                       <!-- <span>Entra para revisar proyectos</span>-->
                        <h3 style="color: #B79F5B;"class="title poppins-bold">Inicia sesión</h3>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form id="contactForm" method="POST">
                        <div class="conact-form-item"> 
                            <div class="row">
                                <div class="col-lg-2 col-md-6"></div>
                                <div class="col-lg-8 col-md-6">
                                    <div class="input-box mt-20">
                                        <input class="poppins-light" style="border-radius: 30px;" type="text" placeholder="Usuario" id="email" name="email">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6"></div>
                                <div class="col-lg-2 col-md-6"></div>
                                <div class="col-lg-8 col-md-6">
                                    <div class="input-box mt-20">
                                        <input class="poppins-light" style="border-radius: 30px;" type="password" placeholder="Contraseña" id="pass" name="pass">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6"></div>
                                <div class="col-lg-12">
                                    <div class="input-box mt-20 text-center">
                                    
                                    <a class="poppins-medium" href="./correo-contraseña"><b> Recuperar contraseña </b></a><br><br>
                                  
                                    <button class="main-btn poppins-medium" type="submit" name="login" value="login">Inicia sesión</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <?php 
               if($mensaje_error != ""): ?>
                <script type="text/javascript">                    
                     Swal.fire({
                                title: "Atención!",
                                text: "<?php echo $mensaje_error; ?>",
                                icon: "error",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                     window.location = "./login";
                                }else{
                                }
                            })
                 </script>
              <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!--====== CONTACT FORM PART ENDS ======-->